<?php

namespace App\Models\Training_Management;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;



use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ToolEmployee extends Model
{
    use  HasFactory;
    protected $table = TRNG_TOOLBOX_EMP;
    protected $primaryKey = 'id';
    protected $fillable = [
        'fk_tool_auto_id',
        'employee_type',
        'fk_employee_id',
        'signature_uploaded',
        'other_employee_name',
        'other_phone_number',
        'other_remarks',
        'main_status',
        'att_reporter_login_id',
        'attendance_submit_date',
        'attendance_method',
        'tr_attendence_status',
        'status',
        'trash',
        'created_by',
        'updated_by',
    ];


    protected $attributes = [
        'status' => '1',
        'trash' => 'NO',
    ];

    public function deleterecord($id)
    {
        $update_data = array(
            'status' => '0',
            'trash' => 'YES',
        );
        return $this->where('fk_visitor_id', $id)->update($update_data);
    }


    public function store($training)
    {
        $request = request();

        $employees  = $request->employee ?? [];
        $signatures = $request->file('signatureUploaded', []);

        foreach ($employees as $index => $empId) {

            if (empty($empId)) {
                continue;
            }

            $empData = [
                'fk_tool_auto_id' => $training->tr_auto_id,
                'employee_type'   => 1,
                'fk_employee_id'  => decryptId($empId),
                'main_status'     => 2,
                'created_by'      => Auth::id(),
                'updated_by'      => Auth::id()
            ];

            if (isset($signatures[$index])) {
                $empData['signature_uploaded'] =
                    $signatures[$index]->store('toolbox', 'public');
            }

            $this->create($empData);
        }

        $names   = $request->vst_name ?? [];
        $phones  = $request->phone_number ?? [];
        $remarks = $request->remarks ?? [];

        foreach ($names as $index => $name) {

            if (empty($name)) {
                continue;
            }

            $this->create([
                'fk_tool_auto_id'     => $training->tr_auto_id,
                'employee_type'       => 2,
                'other_employee_name' => $name,
                'other_phone_number'  => $phones[$index] ?? null,
                'other_remarks'       => $remarks[$index] ?? null,
                'main_status'         => 2,
                'created_by'          => Auth::id(),
                'updated_by'          => Auth::id()
            ]);
        }

        return true;
    }



    public function updateTrainingEmployees($training)
    {
        $request = request();

        $submittedInternalIds = $request->internal_id ?? [];
        $submittedEmployees   = $request->employee ?? [];
        $signatures           = $request->file('signatureUploaded', []);


        $existingIds = $this->where([
            'fk_tool_auto_id' => $training->tr_auto_id,
            'employee_type'   => 1,
            'main_status'     => 2
        ])
            ->pluck('id')
            ->toArray();

        $removedIds = array_diff($existingIds, $submittedInternalIds ?? []);

        if (!empty($removedIds)) {
            $this->whereIn('id', $removedIds)
                ->update([
                    'status' => 0,
                    'trash'       => 'YES',
                    'updated_by'  => Auth::id()
                ]);
        }



        foreach ($submittedEmployees as $index => $empId) {

            if (empty($empId)) continue;

            $data = [
                'fk_tool_auto_id' => $training->tr_auto_id,
                'employee_type'   => 1,
                'fk_employee_id'  => decryptId($empId),
                'main_status'     => 2,
                'updated_by'      => Auth::id(),
            ];

            if (isset($signatures[$index])) {
                $data['signature_uploaded'] =
                    $signatures[$index]->store('toolbox', 'public');
            }

            if (!empty($submittedInternalIds[$index])) {
                $this->where('id', $submittedInternalIds[$index])->update($data);
            } else {
                $this->create($data + ['created_by' => Auth::id()]);
            }
        }




        $existingOtherIds = $this->where([
            'fk_tool_auto_id' => $training->tr_auto_id,
            'employee_type'   => 2,
            'main_status'     => 2
        ])
            ->pluck('id')
            ->toArray();



        $submittedOtherIds = $request->other_id ?? [];


        $removedOtherIds = array_diff($existingOtherIds, $submittedOtherIds ?? []);

        if (!empty($removedOtherIds)) {
            $this->whereIn('id', $removedOtherIds)
                ->update([
                    'status' => 0,
                    'trash'       => 'YES',
                    'updated_by'  => Auth::id()
                ]);
        }


        $names   = $request->vst_name ?? [];
        $phones  = $request->phone_number ?? [];
        $remarks = $request->remarks ?? [];

        foreach ($names as $index => $name) {

            if (empty($name)) continue;

            $data = [
                'fk_tool_auto_id'     => $training->tr_auto_id,
                'employee_type'       => 2,
                'other_employee_name' => $name,
                'other_phone_number'  => $phones[$index] ?? null,
                'other_remarks'       => $remarks[$index] ?? null,
                'main_status'         => 2,
                'updated_by'          => Auth::id(),
            ];

            if (!empty($submittedOtherIds[$index])) {

                $this->where('id', $submittedOtherIds[$index])
                    ->update($data);
            } else {

                $this->create($data + [
                    'created_by' => Auth::id()
                ]);
            }
        }
        return true;
    }


    public function getAttendenceData($id)
    {
        $base = DB::table(TRNG_TOOLBOX_EMP)
            ->select([
                TRNG_TOOLBOX_FLOW_SEE . '.tr_auto_id',
                MAS_EMP . '.emp_name',
                MAS_EMP . '.user_id',
                MAS_EMP . '.emp_id',
                DES . '.designation_name as design_name',

                DB::raw("
                CASE 
                    WHEN " . UNT . ".status = '0' 
                    THEN NULL 
                    ELSE " . UNT . ".unit_name 
                END AS unit_name
            "),

                TRNG_TOOLBOX_EMP . '.*',


            ])
            ->leftJoin(
                TRNG_TOOLBOX_FLOW_SEE,
                TRNG_TOOLBOX_EMP . '.fk_tool_auto_id',
                '=',
                TRNG_TOOLBOX_FLOW_SEE . '.tr_auto_id'
            )
            ->leftJoin(
                MAS_EMP,
                TRNG_TOOLBOX_EMP . '.fk_employee_id',
                '=',
                MAS_EMP . '.user_id'
            )
            ->leftJoin(
                DES,
                MAS_EMP . '.designation',
                '=',
                DES . '.id'
            )
            ->leftJoin(
                UNT,
                TRNG_TOOLBOX_FLOW_SEE . '.tr_unit_id',
                '=',
                UNT . '.id'
            )
            ->where(TRNG_TOOLBOX_EMP . '.fk_tool_auto_id', $id)
            ->where(TRNG_TOOLBOX_EMP . '.status', 1);

        $type1 = (clone $base)
            ->where(TRNG_TOOLBOX_EMP . '.employee_type', 1)
            ->get();

        $type2 = (clone $base)
            ->where(TRNG_TOOLBOX_EMP . '.employee_type', 2)
            ->get();

        return [
            'type1' => $type1,
            'type2' => $type2,
        ];
    }


    public function updateemployee($trainingId)
    {
        $request = request();

        $newEmpIds = $request->has('tr_emp_ids')
            ? array_map('trim', (array) $request->tr_emp_ids)
            : [];

        $existingEmpIds = $this->where('fk_tool_auto_id', $trainingId)
            ->pluck('fk_employee_id')
            ->toArray();


        foreach ($newEmpIds as $empId) {

            $exists = $this->where([
                'fk_tool_auto_id' => $trainingId,
                'fk_employee_id' => $empId
            ])->first();

            if ($exists) {
                $exists->update([
                    'status'     => 1,
                    'updated_by' => Auth::id(),
                ]);
            } else {
                $this->create([
                    'fk_tool_auto_id' => $trainingId,
                    'fk_employee_id' => $empId,
                    'status'         => 1,
                    'main_status' => 2,
                    'updated_by'     => Auth::id(),
                ]);
            }
        }


        $removedEmpIds = array_diff($existingEmpIds, $newEmpIds);

        if (!empty($removedEmpIds)) {
            $this->where('fk_tool_auto_id', $trainingId)
                ->whereIn('fk_employee_id', $removedEmpIds)
                ->update([
                    'status'     => 0,
                    'trash'      => 'YES',
                    'updated_by' => Auth::id(),
                ]);
        }

        return true;
    }
    public function assignee_list($did)
    {
        $request = request();
        $user = Auth::user();
        $user_type = $user->role;
        $user_clid = $user->company_id;
        $user_unit = $user->unit_id;

        $search = '';
        $userid = $user->id;
        $trPermission = PERMIS;
        $query = $this->from(TRNG_TOOLBOX_EMP)
            ->select([
                TRNG_TOOLBOX_FLOW_SEE . '.tr_auto_id',
                TRNG_TOOLBOX_FLOW_SEE . '.tr_uni_id',
                TRNG_TOOLBOX_FLOW_SEE . '.tr_comp_id',
                TRNG_TOOLBOX_FLOW_SEE . '.img_attendance_submit_method',

                MAS_EMP . '.emp_name',
                MAS_EMP . '.emp_id',

                TRNG_TOOLBOX_EMP . '.*',

            ])->where(TRNG_TOOLBOX_EMP . '.fk_tool_auto_id', $did)
            ->where(TRNG_TOOLBOX_EMP . '.employee_type', 1);




        $query->leftJoin(
            TRNG_TOOLBOX_FLOW_SEE,
            TRNG_TOOLBOX_EMP . '.fk_tool_auto_id',
            '=',
            TRNG_TOOLBOX_FLOW_SEE . '.tr_auto_id'
        );

        $query->leftJoin(
            MAS_EMP,
            TRNG_TOOLBOX_EMP . '.fk_employee_id',
            '=',
            MAS_EMP . '.user_id'
        );



        if (in_array($user_type, $trPermission['view_supadmin'])) {

            $query->where('tr_status', 1);
        } elseif (in_array($user_type, $trPermission['view_ad'])) {

            $query->where('tr_status', 1)
                ->where('tr_unit_id', $user_unit);
        } else {
            $query->where('tr_status', 1)
                ->where('tr_reporter_id', $userid);
        }
       if ($request->search['value'] != null || $request->search['value'] != '') {
            $search = $request->search['value'];
            $search = strtolower($search);

            $query->where(function ($query) use ($search) {
                $query->orWhere(TRNG_TOOLBOX_FLOW_SEE . '.tr_uni_id', 'LIKE', '%' . $search . '%')
                    ->orWhere(MAS_EMP . '.emp_id', 'LIKE', '%' . $search . '%')
                    ->orWhere(MAS_EMP . '.emp_name', 'LIKE', '%' . $search . '%');
                if ($search == 'present') {
                    $query->orWhere(TRNG_TOOLBOX_EMP . '.tr_attendence_status', 1);
                }

                if ($search == 'absent') {
                    $query->orWhere(TRNG_TOOLBOX_EMP . '.tr_attendence_status', 0);
                }

                if ($search == 'pending') {
                    $query->orWhereNull(TRNG_TOOLBOX_FLOW_SEE . '.img_attendance_submit_method');
                }
            });
        }

        $totalQuery = clone $query;
        $org_total_counts = $totalQuery->count();
        $query->orderBy(TRNG_TOOLBOX_EMP . '.id', 'DESC');
        if ($request->filled('length') && $request->length != -1 && is_numeric($request->length)) {
            $query->offset((int)$request->start)->limit((int)$request->length);
        }

        // \DB::enableQueryLog();

        $data = $query->get();

        // $queries = \DB::getQueryLog();
        // dd($queries);

        return [
            'data' => $data,
            'total_records' => $org_total_counts,
            'filter_records' => $org_total_counts,
        ];
    }

    public function uniqueassigneeexportdata($id)
    {
        $request = request();
        $user = Auth::user();
        $user_type = $user->role;
        $user_clid = $user->company_id;
        $user_unit = $user->unit_id;

        $search = '';
        $userid = $user->id;
        $trPermission = PERMIS;
        $query = $this->from(TRNG_TOOLBOX_EMP)
            ->select([
                TRNG_TOOLBOX_FLOW_SEE . '.tr_auto_id',
                TRNG_TOOLBOX_FLOW_SEE . '.tr_uni_id',
                TRNG_TOOLBOX_FLOW_SEE . '.tr_comp_id',
                TRNG_TOOLBOX_FLOW_SEE . '.img_attendance_submit_method',

                MAS_EMP . '.emp_name',
                MAS_EMP . '.emp_id',

                TRNG_TOOLBOX_EMP . '.*',

            ])->where(TRNG_TOOLBOX_EMP . '.fk_tool_auto_id', $id)
            ->where(TRNG_TOOLBOX_EMP . '.employee_type', 1);




        $query->leftJoin(
            TRNG_TOOLBOX_FLOW_SEE,
            TRNG_TOOLBOX_EMP . '.fk_tool_auto_id',
            '=',
            TRNG_TOOLBOX_FLOW_SEE . '.tr_auto_id'
        );

        $query->leftJoin(
            MAS_EMP,
            TRNG_TOOLBOX_EMP . '.fk_employee_id',
            '=',
            MAS_EMP . '.user_id'
        );


        if (in_array($user_type, $trPermission['view_supadmin'])) {

            $query->where('tr_status', 1);
        } elseif (in_array($user_type, $trPermission['view_ad'])) {

            $query->where('tr_status', 1)
                ->where('tr_unit_id', $user_unit);
        } else {
            $query->where('tr_status', 1)
                ->where('tr_reporter_id', $userid);
        }
        // Search
          $search = $request->input('search');
        if (!empty($search)) {
            $search = strtolower($search);
            $query->where(function ($query) use ($search) {
                $query->orWhere(TRNG_TOOLBOX_FLOW_SEE . '.tr_uni_id', 'LIKE', '%' . $search . '%')
                    ->orWhere(MAS_EMP . '.emp_id', 'LIKE', '%' . $search . '%')
                    ->orWhere(MAS_EMP . '.emp_name', 'LIKE', '%' . $search . '%');
                if ($search == 'present') {
                    $query->orWhere(TRNG_TOOLBOX_EMP . '.tr_attendence_status', 1);
                }

                if ($search == 'absent') {
                    $query->orWhere(TRNG_TOOLBOX_EMP . '.tr_attendence_status', 0);
                }

                if ($search == 'pending') {
                    $query->orWhereNull(TRNG_TOOLBOX_FLOW_SEE . '.img_attendance_submit_method');
                }
            });
        }

        $query->orderBy(TRNG_TOOLBOX_EMP . '.fk_tool_auto_id', 'DESC');
        $data = $query->get();
        return $data;
    }

    public function assigneeexportdata()
    {
        $request = request();
        $user = Auth::user();
        $user_type = $user->role;
        $user_clid = $user->company_id;
        $user_unit = $user->unit_id;

        $search = '';
        $userid = $user->id;
        $trPermission = PERMIS;
        $query = $this->from(TRNG_TOOLBOX_EMP)
            ->select([
                TRNG_TOOLBOX_FLOW_SEE . '.tr_auto_id',
                TRNG_TOOLBOX_FLOW_SEE . '.tr_uni_id',
                TRNG_TOOLBOX_FLOW_SEE . '.tr_comp_id',
                TRNG_TOOLBOX_FLOW_SEE . '.img_attendance_submit_method',

                MAS_EMP . '.emp_name',
                MAS_EMP . '.emp_id',

                TRNG_TOOLBOX_EMP . '.*',

            ])->where(TRNG_TOOLBOX_EMP . '.employee_type', 1);




        $query->leftJoin(
            TRNG_TOOLBOX_FLOW_SEE,
            TRNG_TOOLBOX_EMP . '.fk_tool_auto_id',
            '=',
            TRNG_TOOLBOX_FLOW_SEE . '.tr_auto_id'
        );

        $query->leftJoin(
            MAS_EMP,
            TRNG_TOOLBOX_EMP . '.fk_employee_id',
            '=',
            MAS_EMP . '.user_id'
        );



        if (in_array($user_type, $trPermission['view_supadmin'])) {

            $query->where('tr_status', 1);
        } elseif (in_array($user_type, $trPermission['view_ad'])) {

            $query->where('tr_status', 1)
                ->where('tr_unit_id', $user_unit);
        } else {
            $query->where('tr_status', 1)
                ->where('tr_reporter_id', $userid);
        }
        // Search
       if (!empty($search)) {
            $search = strtolower($search);
            $query->where(function ($query) use ($search) {
                $query->orWhere(TRNG_TOOLBOX_FLOW_SEE . '.tr_uni_id', 'LIKE', '%' . $search . '%')
                    ->orWhere(MAS_EMP . '.emp_id', 'LIKE', '%' . $search . '%')
                    ->orWhere(MAS_EMP . '.emp_name', 'LIKE', '%' . $search . '%');
                if ($search == 'present') {
                    $query->orWhere(TRNG_TOOLBOX_EMP . '.tr_attendence_status', 1);
                }

                if ($search == 'absent') {
                    $query->orWhere(TRNG_TOOLBOX_EMP . '.tr_attendence_status', 0);
                }

                if ($search == 'pending') {
                    $query->orWhereNull(TRNG_TOOLBOX_FLOW_SEE . '.img_attendance_submit_method');
                }
            });
        }


        if ($request->has('dashboard_comp') && $request->dashboard_comp) {
            $query->where(TRNG_TOOLBOX_FLOW_SEE . '.tr_comp_id', decryptId($request->dashboard_comp));
        }
        if ($request->has('dashboard_loc') && $request->dashboard_loc) {
            $query->where(TRNG_TOOLBOX_FLOW_SEE . '.tr_area_id', decryptId($request->dashboard_loc));
        }
        if ($request->has('dashboard_unit') && $request->dashboard_unit) {
            $query->where(TRNG_TOOLBOX_FLOW_SEE . '.tr_unit_id', decryptId($request->dashboard_unit));
        }
        if ($request->has('dashboard_dept') && $request->dashboard_dept) {
            $query->where(TRNG_TOOLBOX_FLOW_SEE . '.tr_dept_id', decryptId($request->dashboard_dept));
        }
        if ($request->filled('dashboard_start_date')) {

            $startDate = Carbon::createFromFormat('d-m-Y', $request->dashboard_start_date)
                ->startOfDay();

            $query->where(TRNG_TOOLBOX_FLOW_SEE . '.created_at', '>=', $startDate);
        }
        if ($request->filled('dashboard_end_date')) {

            $endDate = Carbon::createFromFormat('d-m-Y', $request->dashboard_end_date)
                ->endOfDay();

            $query->where(TRNG_TOOLBOX_FLOW_SEE . '.created_at', '<=', $endDate);
        }
        $query->orderBy(TRNG_TOOLBOX_EMP . '.fk_tool_auto_id', 'DESC');
        $data = $query->get();
        return $data;
    }
    public function otheremp_list($did)
    {
        $request = request();
        $user = Auth::user();
        $user_type = $user->role;
        $user_clid = $user->company_id;
        $user_unit = $user->unit_id;

        $search = '';
        $userid = $user->id;
        $trPermission = PERMIS;
        $query = $this->from(TRNG_TOOLBOX_EMP)
            ->select([
                TRNG_TOOLBOX_FLOW_SEE . '.tr_auto_id',
                TRNG_TOOLBOX_FLOW_SEE . '.tr_uni_id',
                TRNG_TOOLBOX_FLOW_SEE . '.tr_comp_id',
                TRNG_TOOLBOX_FLOW_SEE . '.img_attendance_submit_method',

                MAS_EMP . '.emp_name',
                MAS_EMP . '.emp_id',



                TRNG_TOOLBOX_EMP . '.*',

            ])->where(TRNG_TOOLBOX_EMP . '.fk_tool_auto_id', $did)
            ->where(TRNG_TOOLBOX_EMP . '.employee_type', 2);




        $query->leftJoin(
            TRNG_TOOLBOX_FLOW_SEE,
            TRNG_TOOLBOX_EMP . '.fk_tool_auto_id',
            '=',
            TRNG_TOOLBOX_FLOW_SEE . '.tr_auto_id'
        );

        $query->leftJoin(
            MAS_EMP,
            TRNG_TOOLBOX_EMP . '.fk_employee_id',
            '=',
            MAS_EMP . '.user_id'
        );

        $query->leftJoin(
            DES,
            MAS_EMP . '.designation',
            '=',
            DES . '.id'
        );


        if (in_array($user_type, $trPermission['view_supadmin'])) {

            $query->where('tr_status', 1);
        } elseif (in_array($user_type, $trPermission['view_ad'])) {

            $query->where('tr_status', 1)
                ->where('tr_unit_id', $user_unit);
        } else {
            $query->where('tr_status', 1)
                ->where('tr_reporter_id', $userid);
        }
        // Search
         $search = $request->input('search');
        if ($request->search['value'] != null || $request->search['value'] != '') {
            $search = $request->search['value'];
            $search = strtolower($search);
            $query->where(function ($query) use ($search) {

                $query->orWhere(TRNG_TOOLBOX_FLOW_SEE . '.tr_uni_id', 'LIKE', '%' . $search . '%')
                    ->orWhere(TRNG_TOOLBOX_EMP . '.other_employee_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(TRNG_TOOLBOX_EMP . '.other_phone_number', 'LIKE', '%' . $search . '%')
                    ->orWhere(TRNG_TOOLBOX_EMP . '.other_remarks', 'LIKE', '%' . $search . '%');

                if ($search == 'present') {
                    $query->orWhere(TRNG_TOOLBOX_EMP . '.tr_attendence_status', 1);
                }

                if ($search == 'absent') {
                    $query->orWhere(TRNG_TOOLBOX_EMP . '.tr_attendence_status', 0);
                }

                if ($search == 'pending') {
                    $query->orWhereNull(TRNG_TOOLBOX_FLOW_SEE . '.img_attendance_submit_method');
                }
            });
        }

        $totalQuery = clone $query;
        $org_total_counts = $totalQuery->count();
        $query->orderBy(TRNG_TOOLBOX_EMP . '.id', 'DESC');
        if ($request->filled('length') && $request->length != -1 && is_numeric($request->length)) {
            $query->offset((int)$request->start)->limit((int)$request->length);
        }

        // \DB::enableQueryLog();

        $data = $query->get();

        // $queries = \DB::getQueryLog();
        // dd($queries);

        return [
            'data' => $data,
            'total_records' => $org_total_counts,
            'filter_records' => $org_total_counts,
        ];
    }

    public function other_exportdata($id)
    {
        $request = request();
        $user = Auth::user();
        $user_type = $user->role;
        $user_clid = $user->company_id;
        $user_unit = $user->unit_id;

        $search = '';
        $userid = $user->id;
        $trPermission = PERMIS;
        $query = $this->from(TRNG_TOOLBOX_EMP)
            ->select([
                TRNG_TOOLBOX_FLOW_SEE . '.tr_auto_id',
                TRNG_TOOLBOX_FLOW_SEE . '.tr_uni_id',
                TRNG_TOOLBOX_FLOW_SEE . '.tr_comp_id',
                TRNG_TOOLBOX_FLOW_SEE . '.img_attendance_submit_method',




                TRNG_TOOLBOX_EMP . '.*',

            ])->where(TRNG_TOOLBOX_EMP . '.fk_tool_auto_id', $id)
            ->where(TRNG_TOOLBOX_EMP . '.employee_type', 2);




        $query->leftJoin(
            TRNG_TOOLBOX_FLOW_SEE,
            TRNG_TOOLBOX_EMP . '.fk_tool_auto_id',
            '=',
            TRNG_TOOLBOX_FLOW_SEE . '.tr_auto_id'
        );

        if (in_array($user_type, $trPermission['view_supadmin'])) {

            $query->where('tr_status', 1);
        } elseif (in_array($user_type, $trPermission['view_ad'])) {

            $query->where('tr_status', 1)
                ->where('tr_unit_id', $user_unit);
        } else {
            $query->where('tr_status', 1)
                ->where('tr_reporter_id', $userid);
        }
        // Search
       $search = strtolower($request->input('search'));
        if (!empty($search)) {


            $query->where(function ($query) use ($search) {
                $query->orWhere(TRNG_TOOLBOX_FLOW_SEE . '.tr_uni_id', 'LIKE', '%' . $search . '%')
                    ->orWhere(TRNG_TOOLBOX_EMP . '.other_employee_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(TRNG_TOOLBOX_EMP . '.other_phone_number', 'LIKE', '%' . $search . '%')
                    ->orWhere(TRNG_TOOLBOX_EMP . '.other_remarks', 'LIKE', '%' . $search . '%');

                if ($search == 'present') {
                    $query->orWhere(TRNG_TOOLBOX_EMP . '.tr_attendence_status', 1);
                }

                if ($search == 'absent') {
                    $query->orWhere(TRNG_TOOLBOX_EMP . '.tr_attendence_status', 0);
                }

                if ($search == 'pending') {
                    $query->orWhereNull(TRNG_TOOLBOX_FLOW_SEE . '.img_attendance_submit_method');
                }
            });
        }


        $query->orderBy(TRNG_TOOLBOX_EMP . '.fk_tool_auto_id', 'DESC');
        $data = $query->get();
        return $data;
    }
    public function AssigneeList()
    {
        $request = request();
        $user = Auth::user();
        $user_type = $user->role;
        $user_clid = $user->company_id;
        $user_unit = $user->unit_id;

        $search = '';
        $userid = $user->id;
        $trPermission = PERMIS;
        $query = $this->from(TRNG_TOOLBOX_EMP)
            ->select([
                TRNG_TOOLBOX_FLOW_SEE . '.tr_auto_id',
                TRNG_TOOLBOX_FLOW_SEE . '.tr_uni_id',
                TRNG_TOOLBOX_FLOW_SEE . '.tr_comp_id',
                TRNG_TOOLBOX_FLOW_SEE . '.img_attendance_submit_method',
                TRNG_TOOLBOX_FLOW_SEE . '.tr_status',

                MAS_EMP . '.emp_name',
                MAS_EMP . '.emp_id',

                TRNG_TOOLBOX_EMP . '.*',

            ])
            ->where(TRNG_TOOLBOX_EMP . '.employee_type', 1)
            ->where(TRNG_TOOLBOX_FLOW_SEE . '.tr_status', 1);





        $query->leftJoin(
            TRNG_TOOLBOX_FLOW_SEE,
            TRNG_TOOLBOX_EMP . '.fk_tool_auto_id',
            '=',
            TRNG_TOOLBOX_FLOW_SEE . '.tr_auto_id'
        );

        $query->leftJoin(
            MAS_EMP,
            TRNG_TOOLBOX_EMP . '.fk_employee_id',
            '=',
            MAS_EMP . '.user_id'
        );


        if (in_array($user_type, $trPermission['view_supadmin'])) {

            $query->where('tr_status', 1);
        } elseif (in_array($user_type, $trPermission['view_ad'])) {

            $query->where('tr_status', 1)
                ->where('tr_unit_id', $user_unit);
        } else {
            $query->where('tr_status', 1)
                ->where('tr_reporter_id', $userid);
        }
        // Search
        if ($request->search['value'] != null || $request->search['value'] != '') {
            $search = $request->search['value'];
            $search = strtolower($search);

            $query->where(function ($query) use ($search) {
                $query->orWhere(TRNG_TOOLBOX_FLOW_SEE . '.tr_uni_id', 'LIKE', '%' . $search . '%')
                    ->orWhere(MAS_EMP . '.emp_id', 'LIKE', '%' . $search . '%')
                    ->orWhere(MAS_EMP . '.emp_name', 'LIKE', '%' . $search . '%');
                if ($search == 'present') {
                    $query->orWhere(TRNG_TOOLBOX_EMP . '.tr_attendence_status', 1);
                }

                if ($search == 'absent') {
                    $query->orWhere(TRNG_TOOLBOX_EMP . '.tr_attendence_status', 0);
                }

                if ($search == 'pending') {
                    $query->orWhereNull(TRNG_TOOLBOX_FLOW_SEE . '.img_attendance_submit_method');
                }
            });
        }
        if ($request->has('dashboard_comp') && $request->dashboard_comp) {
            $query->where(TRNG_TOOLBOX_FLOW_SEE . '.tr_comp_id', decryptId($request->dashboard_comp));
        }
        if ($request->has('dashboard_loc') && $request->dashboard_loc) {
            $query->where(TRNG_TOOLBOX_FLOW_SEE . '.tr_area_id', decryptId($request->dashboard_loc));
        }
        if ($request->has('dashboard_unit') && $request->dashboard_unit) {
            $query->where(TRNG_TOOLBOX_FLOW_SEE . '.tr_unit_id', decryptId($request->dashboard_unit));
        }
        if ($request->has('dashboard_dept') && $request->dashboard_dept) {
            $query->where(TRNG_TOOLBOX_FLOW_SEE . '.tr_dept_id', decryptId($request->dashboard_dept));
        }
        if ($request->filled('dashboard_start_date')) {

            $startDate = Carbon::createFromFormat('d-m-Y', $request->dashboard_start_date)
                ->startOfDay();

            $query->where(TRNG_TOOLBOX_FLOW_SEE . '.created_at', '>=', $startDate);
        }
        if ($request->filled('dashboard_end_date')) {

            $endDate = Carbon::createFromFormat('d-m-Y', $request->dashboard_end_date)
                ->endOfDay();

            $query->where(TRNG_TOOLBOX_FLOW_SEE . '.created_at', '<=', $endDate);
        }
        $totalQuery = clone $query;
        $org_total_counts = $totalQuery->count();
        $query->orderBy(TRNG_TOOLBOX_EMP . '.id', 'DESC');
        if ($request->filled('length') && $request->length != -1 && is_numeric($request->length)) {
            $query->offset((int)$request->start)->limit((int)$request->length);
        }

        // \DB::enableQueryLog();

        $data = $query->get();

        // $queries = \DB::getQueryLog();
        // dd($queries);

        return [
            'data' => $data,
            'total_records' => $org_total_counts,
            'filter_records' => $org_total_counts,
        ];
    }

    public function saveSystemAttendance()
    {
        $request = request();

        $trainingId = $request->main_id;
        $attendanceMethod = $request->attendance_method;
        $trainerLoginId = Auth::id();
        $todayDate = now()->format('Y-m-d');

        DB::table(TRNG_TOOLBOX_FLOW_SEE)
            ->where('tr_auto_id', $trainingId)
            ->update([
                'img_att_reporter_login_id'     => $trainerLoginId,
                'img_attendance_submit_date'    => $todayDate,
                'img_attendance_submit_method'  => $attendanceMethod,
            ]);


        $nom1 = (array) $request->input('nom1', []);

        foreach ($nom1 as $row) {
            if (empty($row['fk_employee_id'])) continue;

            DB::table(TRNG_TOOLBOX_EMP)
                ->where('fk_tool_auto_id', $trainingId)
                ->where('employee_type', 1)
                ->where('fk_employee_id', $row['fk_employee_id'])
                ->update([
                    'att_reporter_login_id'    => $trainerLoginId,
                    'attendance_submit_date'   => $todayDate,
                    'attendance_method'        => 1,
                    'tr_attendence_status'     => $row['attendance'] ?? 0,
                    'updated_at'               => now(),
                ]);
        }


        $nom2 = (array) $request->input('nom2', []);

        foreach ($nom2 as $row) {
            if (empty($row['id'])) continue;

            DB::table(TRNG_TOOLBOX_EMP)
                ->where('fk_tool_auto_id', $trainingId)
                ->where('employee_type', 2)
                ->where('id', $row['id'])
                ->update([
                    'att_reporter_login_id'    => $trainerLoginId,
                    'attendance_submit_date'   => $todayDate,
                    'attendance_method'        => 1,
                    'tr_attendence_status'     => $row['attendance'] ?? 0,
                    'updated_at'               => now(),
                ]);
        }

        return true;
    }

    public function saveManualAttendance()
    {
        $request = request();

        if ($request->hasFile('attendance_file')) {

            $file = $request->file('attendance_file');
            $path = $file->store('tool_attendence', 'public');
            $trainingId = $request->main_id;
            $id = $request->id;
            $attendanceMethod = $request->attendance_method;
            $trainerLoginId   = auth::id();
            $todayDate        = now()->format('Y-m-d');


            DB::table(TRNG_TOOLBOX_FLOW_SEE)
                ->where('tr_auto_id', $trainingId)
                ->update([
                    'img_att_reporter_login_id' => $trainerLoginId,
                    'img_attendance_submit_date' => $todayDate,
                    'tr_filename' => $file->getClientOriginalName(),
                    'tr_filetype' => $file->getMimeType(),
                    'tr_file_ext' => $file->getClientOriginalExtension(),
                    'tr_file_size' => $file->getSize(),
                    'tr_file_path' => $path,
                    'img_attendance_submit_method' => 2,
                    'updated_at' => now()
                ]);

            DB::table(TRNG_TOOLBOX_EMP)
                ->where('fk_tool_auto_id', $trainingId, 'id', $id)
                ->update([
                    'att_reporter_login_id' => $trainerLoginId,
                    'attendance_submit_date' => $todayDate,
                    'attendance_method' => 2,
                    'updated_at' => now()
                ]);
        }
    }

    public function addAssessmentImage($training_id, $employee_id)
    {
        // \DB::enableQueryLog();

        $employeeData = DB::table(TRNG_TOOLBOX_EMP)
            ->leftJoin(TRNG_TOOLBOX_FLOW_SEE, TRNG_TOOLBOX_FLOW_SEE . '.tr_auto_id', '=', TRNG_TOOLBOX_EMP . '.fk_tool_auto_id')
            ->leftJoin(MAS_EMP, MAS_EMP . '.user_id', '=', TRNG_TOOLBOX_EMP . '.fk_employee_id')
            ->leftJoin(DES, DES . '.id', '=', MAS_EMP . '.designation')
            ->leftJoin(UNT, TRNG_TOOLBOX_FLOW_SEE . '.tr_unit_id', '=', UNT . '.id')
            ->select(
                TRNG_TOOLBOX_EMP . '.*',
                MAS_EMP . '.emp_name',
                DES . '.designation_name as design_name',
                DB::raw("CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END AS unit_name")
            )
            ->where(TRNG_TOOLBOX_EMP . '.fk_tool_auto_id', $training_id)
            ->where(TRNG_TOOLBOX_EMP . '.id', $employee_id)
            ->where(TRNG_TOOLBOX_EMP . '.status', '1')
            ->first();
        // dd(\DB::getQueryLog());
        return $employeeData;
    }
    public function SaveAssessmentImage(array $data)
    {
        if (!isset($data['filename'])) {
            return false;
        }

        return self::where('id', $data['employee_id'])
            ->update([
                'as_filename'  => $data['filename'],
                'as_filetype'  => $data['filetype'],
                'as_file_ext'  => $data['file_ext'],
                'as_file_size' => $data['file_size'],
                'as_file_path' => $data['file_path'],
                'updated_at'   => now(),
            ]);
    }

    public function addFeedbackImage($training_id, $employee_id)
    {
        // \DB::enableQueryLog();

        $employeeData = DB::table(TRNG_TOOLBOX_EMP)
            ->leftJoin(TRNG_TOOLBOX_FLOW_SEE, TRNG_TOOLBOX_FLOW_SEE . '.tr_auto_id', '=', TRNG_TOOLBOX_EMP . '.fk_tool_auto_id')
            ->leftJoin(MAS_EMP, MAS_EMP . '.user_id', '=', TRNG_TOOLBOX_EMP . '.fk_employee_id')
            ->leftJoin(DES, DES . '.id', '=', MAS_EMP . '.designation')
            ->leftJoin(UNT, TRNG_TOOLBOX_FLOW_SEE . '.tr_unit_id', '=', UNT . '.id')
            ->select(
                TRNG_TOOLBOX_EMP . '.*',
                MAS_EMP . '.emp_name',
                DES . '.designation_name as design_name',
                DB::raw("CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END AS unit_name")
            )
            ->where(TRNG_TOOLBOX_EMP . '.fk_tool_auto_id', $training_id)
            ->where(TRNG_TOOLBOX_EMP . '.id', $employee_id)
            ->where(TRNG_TOOLBOX_EMP . '.status', '1')
            ->first();
        return $employeeData;
        // dd(\DB::getQueryLog());

    }


    public function SaveFeedbackImage(array $data)
    {
        $trainingId = $data['training_id'] ?? null;
        $employeeId = $data['employee_id'] ?? null;

        if (!$trainingId || !$employeeId) {
            throw new \Exception("Training ID / Employee ID missing");
        }

        $updateData = [
            'feedback_type' => 2,
            'updated_by'    => Auth::id(),
        ];

        if (!empty($data['filename'])) {
            $updateData = array_merge($updateData, [
                'fb_filename'  => $data['filename'],
                'fb_filetype'  => $data['filetype'],
                'fb_file_ext'  => $data['file_ext'],
                'fb_file_size' => $data['file_size'],
                'fb_file_path' => $data['file_path'],
            ]);
        }

        return $this->update(
            [
                'fk_tool_auto_id' => $trainingId,
                'id'      => $employeeId,
            ],
            $updateData
        );
    }


    public function saveFeedback(
        $trEvAutoId,
        $trainingId,
        array $feedback,
        $overallRating,
        $learnings,
        $comments,
        $performedBy
    ) {
        $this->where('id', $trEvAutoId)
            ->update([
                'tr_overall_rating' => $overallRating,
                'tr_learnings_desc' => $learnings,
                'other_comments'    => $comments,
                'feedback_type' => 1,
                'updated_at'        => now(),
            ]);

        foreach ($feedback as $row) {

            if (empty($row['question_id']) || empty($row['rating'])) {
                continue;
            }

            $exists = DB::table(TRNG_FB_FORM)
                ->where('fk_tr_ev_id', $trEvAutoId)
                ->where('question_id', $row['question_id'])
                ->first();

            if ($exists) {
                DB::table(TRNG_FB_FORM)
                    ->where('id', $exists->id)
                    ->update([
                        'qual_check' => $row['rating'],
                        'remarks'    => $row['remarks'] ?? null,
                        'updated_at' => now(),
                    ]);
            } else {
                DB::table(TRNG_FB_FORM)
                    ->insert([
                        'fk_tr_ev_id'   => $trEvAutoId,
                        'question_id'   => $row['question_id'],
                        'qual_check'    => $row['rating'],
                        'performed_by'  => $performedBy,
                        'created_by'  => $performedBy,
                        'status'        => '1',
                        'created_at'    => now(),
                    ]);
            }
        }
    }

    public static function getToolAssigneeCount($company_id = null, $location_id = null, $unit_id = null, $department_id = null, $start_date = null, $end_date = null)
    {
        $query = self::query()
            ->leftJoin(
                TRNG_TOOLBOX_FLOW_SEE,
                TRNG_TOOLBOX_EMP . '.fk_tool_auto_id',
                '=',
                TRNG_TOOLBOX_FLOW_SEE . '.tr_auto_id'
            );

        if ($company_id) {
            $query->where(TRNG_TOOLBOX_FLOW_SEE . '.tr_comp_id', decryptId($company_id));
        }

        if ($location_id) {
            $query->where(TRNG_TOOLBOX_FLOW_SEE . '.tr_area_id', decryptId($location_id));
        }

        if ($unit_id) {
            $query->where(TRNG_TOOLBOX_FLOW_SEE . '.tr_unit_id', decryptId($unit_id));
        }

        if ($department_id) {
            $query->where(TRNG_TOOLBOX_FLOW_SEE . '.tr_dept_id', decryptId($department_id));
        }

        if (!empty($start_date)) {
            $startDate = Carbon::parse($start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(TRNG_TOOLBOX_FLOW_SEE . '.created_at', '>=', $startDate);
        }

        if (!empty($end_date)) {
            $endDate = Carbon::parse($end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(TRNG_TOOLBOX_FLOW_SEE . '.created_at', '<=', $endDate);
        }
        $baseQuery = (clone $query)
            ->where(TRNG_TOOLBOX_FLOW_SEE . '.tr_status', 1)
            ->where(TRNG_TOOLBOX_EMP . '.employee_type', 1);

        $total = (clone $baseQuery)
            ->distinct(TRNG_TOOLBOX_EMP . '.id')
            ->count(TRNG_TOOLBOX_EMP . '.id');

        $activecount = (clone $baseQuery)
            ->where(TRNG_TOOLBOX_EMP . '.status', 1)
            ->distinct(TRNG_TOOLBOX_EMP . '.id')
            ->count(TRNG_TOOLBOX_EMP . '.id');

        $percentage = $total > 0
            ? round(($activecount / $total) * 100, 2)
            : 0;


        return [
            'tool_assignee_total' => $total,
            'tool_assignee_percentage' => $percentage,
        ];
    }




    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(TRNG_TOOLBOX_EMP));
    }
}
