<?php

namespace App\Models\Admin;

use Exception;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\DB;

class Employee extends Model
{
    use  HasFactory;


    protected $table = 'master_employee';
    protected $primaryKey = 'id';

    protected $fillable = [
        'emp_id',
        'login_id',
        'name',
        'employee_group',
        'employee_sub_group',
        'personal_area',
        'personal_sub_area',
        'organizational_unit',
        'organizational_id',
        'group',
        'division_id',
        'department_id',
        'section',
        'designation',
        'unit',
        'sub_unit',
        'position_id',
        'job_grade',
        'entry_date',
        'leaving_date',
        'seniority_date',
        'user_role',
        'email',
        'phone_number',
        'employee_status',
        'error_status',
        'error_remarks',
        'created_by',
        'updated_by',
        'status',
        'trash'
    ];


    protected $attributes = [
        'status' => 1,
        'trash' => 'NO',
    ];

    public function list()
    {
        $request = request();

        $query = $this->select('master_employee.*', 'users.*', 'master_employee.id as master_emp_id')
            ->leftJoin('users', 'master_employee.login_id', '=', 'users.id');


        $org_total =  $query;
        $org_total_counts = $org_total->count();

        if ($request->has('emp_id') && $request->emp_id) {
            $query = $query->where('master_employee.emp_id', 'LIKE', '%' . $request->emp_id . '%');
        }
        if ($request->has('name') && $request->name) {
            $query = $query->where('master_employee.name', 'LIKE', '%' . $request->name . '%');
        }
        if ($request->has('employee_group') && $request->employee_group) {
            $query = $query->where('master_employee.employee_group', decryptId($request->employee_group));
        }
        if ($request->has('department_id') && $request->department_id) {
            $query = $query->where('master_employee.department_id', decryptId($request->department_id));
        }
        if ($request->has('status') && $request->status) {

            $query = $query->where('master_employee.status', decryptId($request->status));
        }
        if ($request->has('user_role') && $request->user_role) {
            $query->whereRaw("FIND_IN_SET(?, master_employee.user_role)", decryptId($request->user_role));
        }

        if ($request->has('datepickersearch') && !empty($request->datepickersearch)) {
            $datepickersearch = DBdateformat($request->datepickersearch);

            $query->where(function ($query) use ($datepickersearch) {
                $query->whereDate('master_employee.created_at', '>=', $datepickersearch);
            });
        }
        if ($request->has('enddatepickersearch') && !empty($request->enddatepickersearch)) {
            $enddatepickersearch = DBdateformat($request->enddatepickersearch);

            $query->where(function ($query) use ($enddatepickersearch) {
                $query->whereDate('master_employee.created_at', '<=', $enddatepickersearch);
            });
        }


        $data_count = $query;
        $total_records = $data_count->count();

        $query->orderBy('master_employee.id', 'DESC');

        if (isset($request->length) && $request->length != -1) {
            $query->offset($request->start ?? 0)->limit($request->length);
        }

        $data = $query->get();

        $datas = array(
            'data' => $data,
            'total_records' => $org_total_counts,
            'filter_records' => $total_records,
        );

        return $datas;
    }

    public function uniqueCheckemail($email)
    {
        return $this->where('email', $email)->get();
    }

    public function uniqueCheckempid($emp_id)
    {
        return $this->where('emp_id', $emp_id)->get();
    }

    public function ExistuniqueCheckEmail($email, $id)
    {
        return $this->where('email', $email)->where('id', '!=', $id)->get();
    }

    public function ExistuniqueCheckEmpId($emp_id, $id)
    {
        return $this->where('emp_id', $emp_id)->where('id', '!=', $id)->get();
    }

    public function storeSingle(array $employee)
    {
        if (empty($employee['emp_id'])) {
            throw new \Exception("Missing employee ID");
        }

        //$isNew = !$this->where('emp_id', $employee['emp_id'])->exists();

        $isNew = !$this->withoutGlobalScope(TrashScope::class)
            ->where('emp_id', $employee['emp_id'])
            ->exists();


        if ($isNew) {

            $data = [
                'emp_id' => $employee['emp_id'],
                'name' => $employee['name'] ?? null,
                'phone_number' => $employee['phone_number'] ?? null,
                'email' => $employee['email'] ?? null,
                'job_grade' => $employee['job_grade'] ?? null,
                'entry_date' => $employee['entry_date'] ?? null,
                'leaving_date' => $employee['leaving_date'] ?? null,
                'seniority_date' => $employee['seniority_date'] ?? null,
                'employee_group' => $employee['employee_group'] ?? null,
                'employee_sub_group' => $employee['employee_sub_group'] ?? null,
                'personal_area' => $employee['personal_area'] ?? null,
                'personal_sub_area' => $employee['personal_sub_area'] ?? null,
                'organizational_unit' => $employee['organizational_unit'] ?? null,
                'organizational_id' => $employee['organizational_id'] ?? null,
                'group' => $employee['group'] ?? null,
                'division_id' => $employee['division_id'] ?? null,
                'department_id' => $employee['department_id'] ?? null,
                'unit' => $employee['unit'] ?? null,
                'sub_unit' => $employee['sub_unit'] ?? null,
                'designation' => $employee['designation'] ?? null,
                'section' => $employee['section'] ?? null,
                'position_id' => $employee['position_id'] ?? null,
                'status' => $employee['status'] ?? 1,
                'updated_at' => now(),
                'created_at' => now(),
                'created_by' => 1,
                'user_role' => '3,4',
            ];
            return $this->create($data);
        } else {
            $data = [
                'emp_id' => $employee['emp_id'],
                'name' => $employee['name'] ?? null,
                'phone_number' => $employee['phone_number'] ?? null,
                'email' => $employee['email'] ?? null,
                'job_grade' => $employee['job_grade'] ?? null,
                'entry_date' => $employee['entry_date'] ?? null,
                'leaving_date' => $employee['leaving_date'] ?? null,
                'seniority_date' => $employee['seniority_date'] ?? null,
                'employee_group' => $employee['employee_group'] ?? null,
                'employee_sub_group' => $employee['employee_sub_group'] ?? null,
                'personal_area' => $employee['personal_area'] ?? null,
                'personal_sub_area' => $employee['personal_sub_area'] ?? null,
                'organizational_unit' => $employee['organizational_unit'] ?? null,
                'organizational_id' => $employee['organizational_id'] ?? null,
                'group' => $employee['group'] ?? null,
                'division_id' => $employee['division_id'] ?? null,
                'department_id' => $employee['department_id'] ?? null,
                'unit' => $employee['unit'] ?? null,
                'sub_unit' => $employee['sub_unit'] ?? null,
                'designation' => $employee['designation'] ?? null,
                'section' => $employee['section'] ?? null,
                'position_id' => $employee['position_id'] ?? null,
                'status' => $employee['status'] ?? 1,
                'updated_at' => now(),
                'created_at' => now(),
                'user_role' => '3,4',
                'status' => 1,
                'trash' => 'NO'
            ];

            return $this->withoutGlobalScope(TrashScope::class)
                ->where('emp_id', $employee['emp_id'])
                ->update($data);
        }
    }

    // public function store($emptemp)
    // {
    //     if (empty($emptemp)) {
    //         return [];
    //     }

    //     $now = now();
    //     $records = [];
    //     $inputEmpIds = collect($emptemp)->pluck('emp_id')->filter()->unique()->toArray();

    //     // Get existing employees to preserve certain fields
    //     $existingEmployees = static::whereIn('emp_id', $inputEmpIds)
    //         ->get()
    //         ->keyBy('emp_id');

    //     foreach ($emptemp as $item) {
    //         $empId = $item->emp_id ?? null;

    //         if (empty($empId)) {
    //             continue; // Skip records without emp_id
    //         }

    //         $isNew = !isset($existingEmployees[$empId]);

    //         $record = [
    //             'emp_id'               => $empId,
    //             'name'                 => $item->name ?? null,
    //             'phone_number'         => $item->phone_number ?? null,
    //             'email'                => $item->email ?? null,
    //             'job_grade'            => $item->job_grade ?? null,
    //             'entry_date'           => $item->entry_date ?? null,
    //             'leaving_date'         => $item->leaving_date ?? null,
    //             'seniority_date'      => $item->seniority_date ?? null,
    //             'employee_group'       => $item->employee_group ?? null,
    //             'employee_sub_group'  => $item->employee_sub_group ?? null,
    //             'personal_area'        => $item->personal_area ?? null,
    //             'personal_sub_area'   => $item->personal_sub_area ?? null,
    //             'organizational_unit'  => $item->organizational_unit ?? null,
    //             'organizational_id'    => $item->organizational_id ?? null,
    //             'group'                => $item->group ?? null,
    //             'division_id'          => $item->division_id ?? null,
    //             'department_id'        => $item->department_id ?? null,
    //             'unit'                 => $item->unit ?? null,
    //             'sub_unit'             => $item->sub_unit ?? null,
    //             'designation'          => $item->designation ?? null,
    //             'section'              => $item->section ?? null,
    //             'position_id'          => $item->position_id ?? null,
    //             'status'               => $item->status ?? 1,
    //             'error_status'         => 0,
    //             'error_remarks'        => null,
    //             'updated_at'           => $now,
    //         ];

    //         if ($isNew) {
    //             $record['created_at'] = $now;
    //             $record['created_by'] = 1;
    //             $record['user_role'] = 3;
    //         } else {
    //             // Preserve existing values for these fields
    //             $existing = $existingEmployees[$empId];
    //             $record['created_at'] = $existing->created_at;
    //             $record['created_by'] = $existing->created_by;
    //             $record['user_role'] = $existing->user_role;
    //         }


    //         $records[] = $record;
    //     }
    //     if (!empty($records)) {
    //         try {
    //             DB::transaction(function () use ($records) {
    //                 $inputEmpIds = [];
    //                 // Use updateOrCreate for each record
    //                 foreach ($records as $record) {
    //                     $inputEmpIds[] = $record['emp_id'];
    //                     static::updateOrCreate(
    //                         ['emp_id' => $record['emp_id']],
    //                         $record
    //                     );
    //                 }
    //             });
    //         } catch (\Exception $e) {
    //             dd($e);
    //             throw $e;
    //         }
    //     }


    //     return $records;
    // }

    public function id_check($empTemps)
    {
        // Get unique emp_ids and include 'SUP0001'
        $empIds = collect($empTemps)
            ->pluck('emp_id')
            ->filter()
            ->unique()
            ->unique()
            ->toArray();

        if (!empty($empIds)) {
            static::whereNotIn('emp_id', $empIds)
                ->update([
                    'status'     => 0,
                    'trash'      => 'YES',
                    'updated_at' => now(),
                ]);
        }
    }


    public function updates($id)
    {
        $request = request();

        $update_array = array(
            'emp_id' => $request->emp_id,
            'name' => $request->first_name,
            'phone_number' => $request->phone_number,
            'email' => $request->email,
            'job_grade' => $request->job_grade,
            'entry_date' => $request->entry_date ? DBdateformat($request->entry_date) : null,
            'leaving_date' => $request->leaving_date ? DBdateformat($request->leaving_date) : null,
            'seniority_date' => $request->seniority_date ? DBdateformat($request->seniority_date) : null,
            'status' => $request->status,
            'employee_group' => decryptId($request->Employee_Group),
            'employee_sub_group' => decryptId($request->Employee_Sub_Group),
            'personal_area' => decryptId($request->Personal_Area),
            'personal_sub_area' => decryptId($request->Personal_Sub_Area),
            'organizational_unit' => decryptId($request->Organizational_Unit),
            'organizational_id' => decryptId($request->organizational_id),
            'group' => decryptId($request->Group),
            'division_id' => decryptId($request->division_id),
            'department_id' => decryptId($request->department_id),
            'section' => decryptId($request->Section),
            'unit' => decryptId($request->Unit),
            'sub_unit' => decryptId($request->Sub_Unit),
            'designation' => decryptId($request->Designation),
            'position_id' => decryptId($request->position_id),
            'user_role' => array_to_string(arrayDecrypt($request->user_role)),
            'updated_by' => Auth::id()
        );

        return $this->where('id', $id)->update($update_array);
    }

    public function statuschange($id)
    {
        $request = request();

        $type = $request->types;
        if ($type == 1) {
            $update_data = array(
                'status' => 0,
            );
        } else {
            $update_data = array(
                'status' => 1,
            );
        }

        return $this->where('id', $id)->update($update_data);
    }
    public function updateUserId($emp_id, $login_id)
    {
        $update_data = [
            'login_id' => $login_id,
        ];

        return $this->where('emp_id', $emp_id)->update($update_data);
    }
    public function deleterecord($id)
    {

        $update_data = array(
            'status' => 0,
            'trash' => 'YES',
        );

        return $this->where('id', $id)->update($update_data);
    }

    public function exportdata()
    {
        $request = request();
        $query = $this->select('master_employee.*');
        if ($request->has('emp_id') && $request->emp_id) {
            $query = $query->where('emp_id', 'LIKE', '%' . $request->emp_id . '%');
        }
        if ($request->has('name') && $request->name) {
            $query = $query->where('name', 'LIKE', '%' . $request->name . '%');
        }
        if ($request->has('employee_group') && $request->employee_group) {
            $query = $query->where('employee_group', decryptId($request->employee_group));
        }
        if ($request->has('department_id') && $request->department_id) {
            $query = $query->where('department_id', decryptId($request->department_id));
        }
        if ($request->has('status') && $request->status) {

            $query = $query->where('status', decryptId($request->status));
        }
        if ($request->has('datepickersearch') && !empty($request->datepickersearch)) {
            $datepickersearch = DBdateformat($request->datepickersearch);

            $query->where(function ($query) use ($datepickersearch) {
                $query->whereDate('created_at', '>=', $datepickersearch);
            });
        }
        if ($request->has('enddatepickersearch') && !empty($request->enddatepickersearch)) {
            $enddatepickersearch = DBdateformat($request->enddatepickersearch);

            $query->where(function ($query) use ($enddatepickersearch) {
                $query->whereDate('created_at', '<=', $enddatepickersearch);
            });
        }
        $query->orderBy('id', 'DESC');

        return  $query->get();
    }

    public function selectOne($id)
    {
        $data = $this->select(
            'master_employee.*'
        )
            ->where('master_employee.id', $id)
            ->first();

        return $data;
    }

    protected static function booted()
    {
        static::addGlobalScope(new TrashScope('master_employee'));
    }
}
