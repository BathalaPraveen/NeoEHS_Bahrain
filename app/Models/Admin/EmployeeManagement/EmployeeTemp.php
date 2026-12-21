<?php

namespace App\Models\Admin\EmployeeManagement;

use App\Models\Admin\EmployeeFieldname;
use App\Models\Admin\EmployeeFieldValue;
use Carbon\Carbon;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Log;

class EmployeeTemp extends Model
{
    use  HasFactory;


    protected $table = 'master_employee_temp';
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
        'upload_status',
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

    public function UniqueCheck($data)
    {

        return $this->where($data['param'],  $data['value'])->get();
    }

    public function ExistuniqueCheck($data)
    {
        return $this->where($data['param'],  $data['value'])
            ->where('id', '!=', decryptId($data['id']))
            ->get();
    }

    protected function getFieldValueId($fieldKey, $value)
    {
        if (empty($value)) return null;

        // Map field keys to actual field names in your database
        $fieldNameMap = [
            'employee_group' => 'Employee Group',
            'employee_sub_group' => 'Employee Sub Group',
            'personal_area' => 'Personal Area',
            'personal_sub_area' => 'Personal Sub Area',
            'organizational_unit' => 'Organizational Unit',
            'group' => 'Group',
            'unit' => 'Unit',
            'sub_unit' => 'Sub Unit',
            'designation' => 'Designation',
            'section' => 'Section'
        ];

        if (!isset($fieldNameMap[$fieldKey])) {
            return null; // Unknown field key
        }

        // Get field name ID
        $fieldNameRecord = EmployeeFieldname::where('field_name', $fieldNameMap[$fieldKey])
            ->where('status', 1)
            ->first();

        if (!$fieldNameRecord) return null;

        // Get field value ID
        $fieldValue = EmployeeFieldValue::where('field_name_id', $fieldNameRecord->id)
            ->where('field_value', $value)
            ->where('status', 1)
            ->first();

        return $fieldValue->id ?? null;
    }

    public function truncate_data()
    {
        DB::table('master_employee_temp')->truncate();
        return;
    }

    public function store($item)
    {
        try {
            // Only validate employee_no as absolutely required field
            if (empty($item['employee_no'])) {
                Log::warning('Skipping employee record - missing employee_no', ['data' => $item]);
                return false;
            }

            // Set default values for all fields
            $data = [
                'emp_id' => $item['employee_no'],
                'name' => $item['complete_name'] ?? null,
                'phone_number' => $item['mobile_no'] ?? null,
                'email' => $item['email'] ?? null,
                'entry_date' => isset($item['entry_date']) ? DBdateformat($item['entry_date']) : null,
                'leaving_date' => isset($item['leaving_date']) ? DBdateformat($item['leaving_date']) : null,
                'seniority_date' => isset($item['seniority_date']) ? DBdateformat($item['seniority_date']) : null,
                'job_grade' => $item['job_grade'] ?? null,
                'organizational_id' => $item['organisation_no'] ?? null,
                'department_id' => null,
                'division_id' => null,
                'position_id' => null,
                'status' => isset($item['status']) && $item['status'] === 'Active' ? 1 : 0,
                'employee_group' => null,
                'employee_sub_group' => null,
                'personal_area' => null,
                'personal_sub_area' => null,
                'organizational_unit' => null,
                'group' => null,
                'unit' => null,
                'sub_unit' => null,
                'designation' => null,
                'section' => null,
                'upload_status' => 0,
                'error_status' => 0,
                'error_remarks' => null,
                'created_at' => now(),
                'updated_at' => now(),
                'user_role' => 3,
            ];

            // Try to get relational data if available
            // if (isset($item['department'])) {
            //     $dept = DB::table('master_department_management')
            //         ->where('department_name', $item['department'])
            //         ->first();
            //     $data['department_id'] = $dept->id ?? null;
            // }

            if (isset($item['department'])) {
                $departmentName = $item['department'];
                $dept = DB::table('master_department_management')
                    ->where('department_name', $departmentName)
                    ->first();

                if ($dept) {
                    $data['department_id'] = $dept->id;
                } else {
                    // Insert new department and get its ID
                    $data['department_id'] = DB::table('master_department_management')->insertGetId([
                        'department_auto_id' => getsequence('department'),
                        'department_name' => $departmentName,
                        'created_by' => 1,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }


            // if (isset($item['division'])) {
            //     $div = DB::table('master_division_management')
            //         ->where('division_name', $item['division'])
            //         ->first();
            //     $data['division_id'] = $div->id ?? null;
            // }

            // if (isset($item['position'])) {
            //     $pos = DB::table('master_position')
            //         ->where('position_name', $item['position'])
            //         ->first();
            //     $data['position_id'] = $pos->id ?? null;
            // }

            if (isset($item['division'])) {
                $divisionName = $item['division'];
                $div = DB::table('master_division_management')
                    ->where('division_name', $divisionName)
                    ->first();

                if ($div) {
                    $data['division_id'] = $div->id;
                } else {
                    $data['division_id'] = DB::table('master_division_management')->insertGetId([
                        'division_auto_id' => getsequence('division'),
                        'division_name' => $divisionName,
                        'created_by' => 1,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }

            if (isset($item['position'])) {
                $positionName = $item['position'];
                $pos = DB::table('master_position')
                    ->where('position_name', $positionName)
                    ->first();

                if ($pos) {
                    $data['position_id'] = $pos->id;
                } else {
                    $data['position_id'] = DB::table('master_position')->insertGetId([
                        'position_auto_id' => getsequence('PositionAutoGenId'),
                        'position_name' => $positionName,
                        'created_by' => 1,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }

            // Set field value IDs if data exists
            $fieldMappings = [
                'employee_group' => $item['employee_group'] ?? null,
                'employee_sub_group' => $item['employee_subgroup'] ?? null,
                'personal_area' => $item['personal_area'] ?? null,
                'personal_sub_area' => $item['personal_subarea'] ?? null,
                'organizational_unit' => $item['organisation'] ?? null,
                'group' => $item['group'] ?? null,
                'unit' => $item['unit'] ?? null,
                'sub_unit' => $item['sub_unit'] ?? null,
                'section' => $item['section'] ?? null,
                'designation' => $item['job_designation'] ?? null,
            ];

            foreach ($fieldMappings as $field => $value) {
                if ($value !== null) {
                    $data[$field] = $this->getFieldValueId($field, $value);
                }
            }

            // Create new record
            $this->create($data);

            // // Check for duplicate email
            // if (!empty($item['email'])) {
            //     $emailExists = $this->where('email', $item['email'])
            //         ->where('emp_id', '!=', $item['employee_no'])
            //         ->where('status', $data['status'])
            //         ->exists();

            //     if ($emailExists) {
            //         $this->updateErrorStatus($item['employee_no'], "Email already exists");
            //     }
            // }

            return true;
        } catch (\Exception $e) {
            Log::error('Error storing employee record', [
                'employee_no' => $item['employee_no'] ?? 'unknown',
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    // public function store($item)
    // {
    //     // Validate required fields
    //     if (empty($item['employee_no']) || empty($item['complete_name'])) {
    //         Log::warning('Skipping invalid employee record', $item);
    //         return;
    //     }

    //     // Get field value IDs
    //     $employeeGroupId = $this->getFieldValueId('employee_group', $item['employee_group'] ?? null);
    //     $employeeSubGroupId = $this->getFieldValueId('employee_sub_group', $item['employee_subgroup'] ?? null);
    //     $personalAreaId = $this->getFieldValueId('personal_area', $item['personal_area'] ?? null);
    //     $personalSubAreaId = $this->getFieldValueId('personal_sub_area', $item['personal_subarea'] ?? null);
    //     $organizationalUnitId = $this->getFieldValueId('organizational_unit', $item['organisation'] ?? null);
    //     $groupId = $this->getFieldValueId('group', $item['group'] ?? null);
    //     $unitId = $this->getFieldValueId('unit', $item['unit'] ?? null);
    //     $subUnitId = $this->getFieldValueId('sub_unit', $item['sub_unit'] ?? null);
    //     $sectionId = $this->getFieldValueId('section', $item['section'] ?? null);
    //     $designationId = $this->getFieldValueId('designation', $item['job_designation'] ?? null);

    //     // Get department/division/position IDs
    //     $getDepartmentID = DB::table('master_department_management')
    //         ->where('department_name', $item['department'] ?? null)
    //         ->first();

    //     $getDivisionID = DB::table('master_division_management')
    //         ->where('division_name', $item['division'] ?? null)
    //         ->first();

    //     $getPositionID = DB::table('master_position')
    //         ->where('position_name', $item['position'] ?? null)
    //         ->first();

    //     $status = ($item['status'] === 'Active') ? 1 : 0;

    //     $valuesToInsertOrUpdate = [
    //         'emp_id' => $item['employee_no'],
    //         'name' => $item['complete_name'],
    //         'phone_number' => $item['mobile_no'] ?? null,
    //         'email' => $item['email'] ?? null,
    //         'entry_date' => DBdateformat($item['entry_date']) ?? null,
    //         'leaving_date' => DBdateformat($item['leaving_date']) ?? null,
    //         'seniority_date' => DBdateformat($item['seniority_date']) ?? null,
    //         'job_grade' => $item['job_grade'] ?? null,
    //         'organizational_id' => $item['organisation_no'] ?? null,
    //         'department_id' => $getDepartmentID->id ?? null,
    //         'division_id' => $getDivisionID->id ?? null,
    //         'position_id' => $getPositionID->id ?? null,
    //         'status' => $status,
    //         'employee_group' => $employeeGroupId ?? null,
    //         'employee_sub_group' => $employeeSubGroupId ?? null,
    //         'personal_area' => $personalAreaId ?? null,
    //         'personal_sub_area' => $personalSubAreaId ?? null,
    //         'organizational_unit' => $organizationalUnitId ?? null,
    //         'group' => $groupId ?? null,
    //         'unit' => $unitId ?? null,
    //         'sub_unit' => $subUnitId ?? null,
    //         'designation' => $designationId ?? null,
    //         'section' => $sectionId ?? null,
    //         'upload_status' => 0,
    //         'error_status' => 0,
    //         'error_remarks' => null,
    //     ];

    //     // Check if record exists
    //     $exists = $this->where('emp_id', $item['employee_no'])->exists();

    //     if ($exists) {
    //         $valuesToInsertOrUpdate['updated_at'] = now();
    //     } else {
    //         $valuesToInsertOrUpdate['created_at'] = now();
    //         $valuesToInsertOrUpdate['user_role'] = 3;
    //     }

    //     // Perform update or insert
    //     $this->updateOrInsert(
    //         ['emp_id' => $item['employee_no']],
    //         $valuesToInsertOrUpdate
    //     );

    //     // Email validation
    //     if (empty($item['email'])) {
    //         // $this->updateErrorStatus($item['employee_no'], "Email is empty");
    //     } else {
    //         $emailExists = $this->where('email', $item['email'])
    //             ->where('emp_id', '!=', $item['employee_no'])
    //             ->where('status', $status)
    //             ->exists();

    //         if ($emailExists) {
    //             $this->updateErrorStatus($item['employee_no'], "Email already exists");
    //         }
    //     }
    // }

    public function updates($empid)
    {

        // dd($workid);
        $request = request();
        $update_data = array(
            'upload_status' => 1,
            'error_status' => 0,
        );
        return $this->where('emp_id', $empid)->update($update_data);
    }
    public function updateErrorStatus($emp_id, $errorMessage)
    {
        $update_data = [
            'error_status' => 1,
            'error_remarks' => $errorMessage,
        ];

        return $this->where('emp_id', $emp_id)->update($update_data);
    }
    public function updateAllErrorStatus()
    {

        $result = $this->where('error_status', '!=', 1)->update(['error_status' => 1]);
        return $result;
    }


    public function list()
    {
        $request = request();
        $search = '';

        $query = $this->select('masters_employee_temp.*');
        $query = $this->where('error_status', 1);
        // $query = $this->where('status', 1);


        if ($request->search['value'] != null || $request->search['value'] != '') {
            $search = $request->search['value'];

            $query->where(function ($query) use ($search) {
                $query->orWhere('emp_id', 'LIKE', '%' . $search . '%')
                    ->orWhere('emp_name', 'LIKE', '%' . $search . '%');
            });
        }

        $data_count = $query;
        $total_records = $data_count->count();

        $query->orderBy('id', 'DESC');


        if (isset($request->length) && $request->length != -1) {
            $query->offset($request->start ?? 0)->limit($request->length);
        }

        $data = $query->get();

        $datas = [
            'data' => $data,
            'total_records' => $total_records
        ];

        return $datas;
    }


    protected static function booted()
    {
        static::addGlobalScope(new TrashScope('master_employee_temp'));
    }
}
