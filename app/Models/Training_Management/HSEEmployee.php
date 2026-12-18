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

class HSEEmployee extends Model
{
    use  HasFactory;
    protected $table = TRNG_IND_EMP_DETAILS;
    protected $primaryKey = 'id';
    protected $fillable = [
        'fk_training_id',
        'fk_employee_id',
        'att_reporter_login_id',
        'attendance_submit_date',
        'attendance_method',
        'tr_attendence_status',
        'questions',
        'score',
        'img_assessment_submit_method',
        'status',
        'main_status',
        'as_filename',
        'as_filetype',
        'as_file_ext',
        'as_file_size',
        'as_file_path',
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
        return $this->where('fk_training_id', $id)->update($update_data);
    }


    public function store($inductionData)
    {
        if (empty($inductionData->tr_emp_ids)) {
            return true;
        }

        $empIds = explode(',', $inductionData->tr_emp_ids);

        $insertData = [];

        foreach ($empIds as $empId) {
            $insertData[] = [
                'fk_training_id' => $inductionData->tr_auto_id,
                'fk_employee_id' => trim($empId),
                'created_by'     => Auth::id(),
                'updated_by'     => Auth::id(),
                'main_status' => 2,
                'created_at'     => now(),
                'updated_at'     => now(),
            ];
        }

        return $this->insert($insertData);
    }


    public function updateDetails($trainingId)
    {
        $request = request();

        $newEmpIds = $request->has('tr_emp_ids')
            ? array_map('trim', (array) $request->tr_emp_ids)
            : [];

        $existingEmpIds = $this->where('fk_training_id', $trainingId)
            ->pluck('fk_employee_id')
            ->toArray();


        foreach ($newEmpIds as $empId) {

            $exists = $this->where([
                'fk_training_id' => $trainingId,
                'fk_employee_id' => $empId
            ])->first();

            if ($exists) {
                $exists->update([
                    'status'     => 1,
                    'updated_by' => Auth::id(),
                ]);
            } else {
                $this->create([
                    'fk_training_id' => $trainingId,
                    'fk_employee_id' => $empId,
                    'status'         => 1,
                    'main_status' => 2,
                    'updated_by'     => Auth::id(),
                ]);
            }
        }


        $removedEmpIds = array_diff($existingEmpIds, $newEmpIds);

        if (!empty($removedEmpIds)) {
            $this->where('fk_training_id', $trainingId)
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
        $user_unit = $user->unit_id;
        $search = '';
        $userid = $user->id;
        $trPermission = PERMIS;
        $query = $this->from(TRNG_IND_EMP_DETAILS)
            ->select([
                TRNG_EMP_FLOW_SEE . '.tr_auto_id',
                TRNG_EMP_FLOW_SEE . '.tr_uni_id',
                TRNG_EMP_FLOW_SEE . '.tr_comp_id',
                TRNG_EMP_FLOW_SEE . '.img_attendance_submit_method',

                TRNG_IND_EMP_MAS . '.employee_name',
                TRNG_IND_EMP_MAS . '.passport_number',
                TRNG_IND_EMP_MAS . '.id as emp_id',

                TRNG_EMP_DESIG_MAS . '.designation as design_name',

                DB::raw(
                    "CASE 
                WHEN " . UNT . ".status = '0' 
                THEN NULL 
                ELSE " . UNT . ".unit_name 
            END AS unit_name"
                ),

                TRNG_IND_EMP_DETAILS . '.main_status',
                TRNG_IND_EMP_DETAILS . '.as_file_path',
                TRNG_IND_EMP_DETAILS . '.fk_employee_id',
                TRNG_IND_EMP_DETAILS . '.tr_attendence_status',
                TRNG_IND_EMP_DETAILS . '.img_assessment_submit_method',
            ])->where(TRNG_IND_EMP_DETAILS . '.fk_training_id', $did);




        $query->leftJoin(
            TRNG_EMP_FLOW_SEE,
            TRNG_IND_EMP_DETAILS . '.fk_training_id',
            '=',
            TRNG_EMP_FLOW_SEE . '.tr_auto_id'
        );

        $query->leftJoin(
            TRNG_IND_EMP_MAS,
            TRNG_IND_EMP_DETAILS . '.fk_employee_id',
            '=',
            TRNG_IND_EMP_MAS . '.id'
        );

        $query->leftJoin(
            TRNG_EMP_DESIG_MAS,
            TRNG_IND_EMP_MAS . '.designation',
            '=',
            TRNG_EMP_DESIG_MAS . '.id'
        );

        $query->leftJoin(
            UNT,
            TRNG_EMP_FLOW_SEE . '.tr_unit_id',
            '=',
            UNT . '.id'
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
            $query->where(function ($query) use ($search) {

                $search = strtolower($search);

                $query->orWhere(TRNG_EMP_FLOW_SEE . '.tr_uni_id', 'LIKE', '%' . $search . '%')
                    ->orWhere(TRNG_IND_EMP_MAS . '.employee_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(UNT . '.unit_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(TRNG_EMP_DESIG_MAS . '.designation', 'LIKE', '%' . $search . '%');

                if ($search == 'present') {
                    $query->orWhere(TRNG_IND_EMP_DETAILS . '.tr_attendence_status', 1);
                }

                if ($search == 'absent') {
                    $query->orWhere(TRNG_IND_EMP_DETAILS . '.tr_attendence_status', 0);
                }

                if ($search == 'pending') {
                    $query->orWhereNull(TRNG_EMP_FLOW_SEE . '.img_attendance_submit_method');
                }
            });
        }

        $totalQuery = clone $query;
        $org_total_counts = $totalQuery->count();
        $query->orderBy(TRNG_IND_EMP_DETAILS . '.id', 'DESC');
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
    public function induction_list()
    {
        $request = request();
        $user = Auth::user();
        $user_type = $user->role;
        $user_unit = $user->unit;
        $search = '';
        $userid = $user->id;
        $trPermission = PERMIS;
        $query = $this->from(TRNG_IND_EMP_DETAILS)
            ->select([
                TRNG_EMP_FLOW_SEE . '.tr_auto_id',
                TRNG_EMP_FLOW_SEE . '.tr_uni_id',
                TRNG_EMP_FLOW_SEE . '.tr_comp_id',
                TRNG_EMP_FLOW_SEE . '.img_attendance_submit_method',

                TRNG_IND_EMP_MAS . '.employee_name',
                TRNG_IND_EMP_MAS . '.passport_number',
                TRNG_IND_EMP_MAS . '.id as emp_id',

                TRNG_EMP_DESIG_MAS . '.designation as design_name',

                DB::raw(
                    "CASE 
                WHEN " . UNT . ".status = '0' 
                THEN NULL 
                ELSE " . UNT . ".unit_name 
            END AS unit_name"
                ),

                TRNG_IND_EMP_DETAILS . '.main_status',
                TRNG_IND_EMP_DETAILS . '.as_file_path',
                TRNG_IND_EMP_DETAILS . '.fk_employee_id',
                TRNG_IND_EMP_DETAILS . '.tr_attendence_status',
                TRNG_IND_EMP_DETAILS . '.img_assessment_submit_method',
            ])->where(TRNG_EMP_FLOW_SEE . '.tr_status', 1);



        $query->leftJoin(
            TRNG_EMP_FLOW_SEE,
            TRNG_IND_EMP_DETAILS . '.fk_training_id',
            '=',
            TRNG_EMP_FLOW_SEE . '.tr_auto_id'
        );

        $query->leftJoin(
            TRNG_IND_EMP_MAS,
            TRNG_IND_EMP_DETAILS . '.fk_employee_id',
            '=',
            TRNG_IND_EMP_MAS . '.id'
        );

        $query->leftJoin(
            TRNG_EMP_DESIG_MAS,
            TRNG_IND_EMP_MAS . '.designation',
            '=',
            TRNG_EMP_DESIG_MAS . '.id'
        );

        $query->leftJoin(
            UNT,
            TRNG_EMP_FLOW_SEE . '.tr_unit_id',
            '=',
            UNT . '.id'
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
            $query->where(function ($query) use ($search) {

                $search = strtolower($search);

                $query->orWhere(TRNG_EMP_FLOW_SEE . '.tr_uni_id', 'LIKE', '%' . $search . '%')
                    ->orWhere(TRNG_IND_EMP_MAS . '.employee_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(UNT . '.unit_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(TRNG_EMP_DESIG_MAS . '.designation', 'LIKE', '%' . $search . '%');

                if ($search == 'present') {
                    $query->orWhere(TRNG_IND_EMP_DETAILS . '.tr_attendence_status', 1);
                }

                if ($search == 'absent') {
                    $query->orWhere(TRNG_IND_EMP_DETAILS . '.tr_attendence_status', 0);
                }

                if ($search == 'pending') {
                    $query->orWhereNull(TRNG_EMP_FLOW_SEE . '.img_attendance_submit_method');
                }
            });
        }

        if ($request->has('dashboard_comp') && $request->dashboard_comp) {
            $query->where(TRNG_EMP_FLOW_SEE . '.tr_comp_id', decryptId($request->dashboard_comp));
        }
        if ($request->has('dashboard_loc') && $request->dashboard_loc) {
            $query->where(TRNG_EMP_FLOW_SEE . '.tr_area_id', decryptId($request->dashboard_loc));
        }
        if ($request->has('dashboard_unit') && $request->dashboard_unit) {
            $query->where(TRNG_EMP_FLOW_SEE . '.tr_unit_id', decryptId($request->dashboard_unit));
        }
        if ($request->has('dashboard_dept') && $request->dashboard_dept) {
            $query->where(TRNG_EMP_FLOW_SEE . '.tr_dept_id', decryptId($request->dashboard_dept));
        }

        if ($request->filled('dashboard_start_date')) {

            $startDate = Carbon::createFromFormat('d-m-Y', $request->dashboard_start_date)
                ->startOfDay();

            $query->where(TRNG_EMP_FLOW_SEE . '.created_at', '>=', $startDate);
        }
        if ($request->filled('dashboard_end_date')) {

            $endDate = Carbon::createFromFormat('d-m-Y', $request->dashboard_end_date)
                ->endOfDay();

            $query->where(TRNG_EMP_FLOW_SEE . '.created_at', '<=', $endDate);
        }



        $totalQuery = clone $query;
        $org_total_counts = $totalQuery->count();
        $query->orderBy(TRNG_IND_EMP_DETAILS . '.id', 'DESC');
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
    public function getAttendenceData($id)
    {
        $data = DB::table(TRNG_IND_EMP_DETAILS)
            ->select([
                TRNG_EMP_FLOW_SEE . '.tr_auto_id',
                TRNG_IND_EMP_MAS . '.employee_name',
                TRNG_IND_EMP_MAS . '.id',
                TRNG_EMP_DESIG_MAS . '.designation as design_name',

                DB::raw("
                CASE 
                    WHEN " . UNT . ".status = '0' 
                    THEN NULL 
                    ELSE " . UNT . ".unit_name 
                END AS unit_name
            "),

                TRNG_IND_EMP_DETAILS . '.fk_employee_id',
                TRNG_IND_EMP_DETAILS . '.tr_attendence_status',
                TRNG_IND_EMP_DETAILS . '.img_assessment_submit_method',
            ])

            ->leftJoin(
                TRNG_EMP_FLOW_SEE,
                TRNG_IND_EMP_DETAILS . '.fk_training_id',
                '=',
                TRNG_EMP_FLOW_SEE . '.tr_auto_id'
            )

            ->leftJoin(
                TRNG_IND_EMP_MAS,
                TRNG_IND_EMP_DETAILS . '.fk_employee_id',
                '=',
                TRNG_IND_EMP_MAS . '.id'
            )

            ->leftJoin(
                TRNG_EMP_DESIG_MAS,
                TRNG_IND_EMP_MAS . '.designation',
                '=',
                TRNG_EMP_DESIG_MAS . '.id'
            )

            ->leftJoin(
                UNT,
                TRNG_EMP_FLOW_SEE . '.tr_unit_id',
                '=',
                UNT . '.id'
            )

            ->where(TRNG_IND_EMP_DETAILS . '.fk_training_id', $id)
            ->where(TRNG_IND_EMP_DETAILS . '.status', 1)
            ->get();

        return $data;
    }

    public function saveSystemAttendance()
    {
        $request = request();
        $nomData = $request->nom;
        $trainingId = $request->main_id;
        $attendanceMethod = $request->attendance_method;
        $trainerLoginId   = auth::id();
        $todayDate        = now()->format('Y-m-d');

        foreach ($nomData as $row) {

            DB::table(TRNG_IND_EMP_DETAILS)
                ->where('fk_training_id', $trainingId)
                ->where('fk_employee_id', $row['fk_tr_emp_id'])
                ->update([
                    'att_reporter_login_id' => $trainerLoginId,
                    'attendance_submit_date' => $todayDate,
                    'attendance_method' => $attendanceMethod,
                    'tr_attendence_status' => $row['attendance'],
                    'updated_at' => now()
                ]);
        }

          DB::table(TRNG_EMP_FLOW_SEE)
                ->where('tr_auto_id', $trainingId)
                ->update([
                    'img_att_reporter_login_id' => $trainerLoginId,
                    'img_attendance_submit_date' => date('Y-m-d'),
                    'img_attendance_submit_method' => 1,
                ]);
    }

    public function saveManualAttendance()
    {
        $request = request();

        if ($request->hasFile('attendance_file')) {

            $file = $request->file('attendance_file');
            $path = $file->store('attendence', 'public');
            $trainingId = $request->main_id;
            $id = $request->id;
            $attendanceMethod = $request->attendance_method;
            $trainerLoginId   = auth::id();
            $todayDate        = now()->format('Y-m-d');


            DB::table(TRNG_EMP_FLOW_SEE)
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

            DB::table(TRNG_IND_EMP_DETAILS)
                ->where('fk_training_id', $trainingId, 'id', $id)
                ->update([
                    'att_reporter_login_id' => $trainerLoginId,
                    'attendance_submit_date' => $todayDate,
                    'attendance_method' => 2,
                    'updated_at' => now()
                ]);
        }
    }

    public function addAssessmentImage($employee_id, $training_id)
    {
        $employeeData = DB::table(TRNG_IND_EMP_DETAILS)
            ->leftJoin(TRNG_EMP_FLOW_SEE, TRNG_EMP_FLOW_SEE . '.tr_auto_id', '=', TRNG_IND_EMP_DETAILS . '.fk_training_id')
            ->leftJoin(TRNG_IND_EMP_MAS, TRNG_IND_EMP_MAS . '.id', '=', TRNG_IND_EMP_DETAILS . '.fk_employee_id')
            ->leftJoin(TRNG_EMP_DESIG_MAS, TRNG_EMP_DESIG_MAS . '.id', '=', TRNG_IND_EMP_MAS . '.designation')
            ->leftJoin(UNT, TRNG_EMP_FLOW_SEE . '.tr_unit_id', '=', UNT . '.id')
            ->select(
                TRNG_IND_EMP_DETAILS . '.*',
                TRNG_IND_EMP_MAS . '.employee_name',
                TRNG_EMP_DESIG_MAS . '.designation as design_name',
                DB::raw("CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END AS unit_name")
            )
            ->where(TRNG_IND_EMP_DETAILS . '.fk_training_id', $training_id)
            ->where(TRNG_IND_EMP_DETAILS . '.fk_employee_id', $employee_id)
            ->where(TRNG_IND_EMP_DETAILS . '.status', '1')
            ->first();

        return $employeeData;
    }

    public function SaveAssessmentImage(array $data)
    {

        $updateData = [
            'img_assessment_submit_method' => 2,
            'main_status' => 6,
            'status' => 1,
            'updated_by' => Auth::id(),
        ];

        if (isset($data['filename'])) {
            $updateData = array_merge($updateData, [
                'as_filename'  => $data['filename'],
                'as_filetype'  => $data['filetype'],
                'as_file_ext'  => $data['file_ext'],
                'as_file_size' => $data['file_size'],
                'as_file_path' => $data['file_path'],
            ]);
        }

        $this->updateOrCreate(
            [
                'fk_training_id' => $data['training_id'],
                'fk_employee_id' => $data['employee_id'],
            ],
            $updateData
        );
    }

    public function exportdata($id)
    {
        $request = request();
        $user = Auth::user();
        $user_type = $user->role;
        $user_unit = $user->unit_id;
        $userid = $user->id;



        $search = '';

        $trPermission = PERMIS;
        $query = $this->from(TRNG_IND_EMP_DETAILS)
            ->select([
                TRNG_EMP_FLOW_SEE . '.tr_auto_id',
                TRNG_EMP_FLOW_SEE . '.tr_uni_id',
                TRNG_EMP_FLOW_SEE . '.tr_comp_id',
                TRNG_EMP_FLOW_SEE . '.img_attendance_submit_method',
                TRNG_IND_EMP_MAS . '.employee_name',
                TRNG_IND_EMP_MAS . '.passport_number',
                TRNG_IND_EMP_MAS . '.id as emp_id',
                TRNG_EMP_DESIG_MAS . '.designation as design_name',

                DB::raw(
                    "CASE 
                WHEN " . UNT . ".status = '0' 
                THEN NULL 
                ELSE " . UNT . ".unit_name 
            END AS unit_name"
                ),

                TRNG_IND_EMP_DETAILS . '.main_status',
                TRNG_IND_EMP_DETAILS . '.as_file_path',
                TRNG_IND_EMP_DETAILS . '.fk_employee_id',
                TRNG_IND_EMP_DETAILS . '.tr_attendence_status',
                TRNG_IND_EMP_DETAILS . '.img_assessment_submit_method',
            ])->where(TRNG_IND_EMP_DETAILS . '.fk_training_id', $id);




        $query->leftJoin(
            TRNG_EMP_FLOW_SEE,
            TRNG_IND_EMP_DETAILS . '.fk_training_id',
            '=',
            TRNG_EMP_FLOW_SEE . '.tr_auto_id'
        );

        $query->leftJoin(
            TRNG_IND_EMP_MAS,
            TRNG_IND_EMP_DETAILS . '.fk_employee_id',
            '=',
            TRNG_IND_EMP_MAS . '.id'
        );

        $query->leftJoin(
            TRNG_EMP_DESIG_MAS,
            TRNG_IND_EMP_MAS . '.designation',
            '=',
            TRNG_EMP_DESIG_MAS . '.id'
        );

        $query->leftJoin(
            UNT,
            TRNG_EMP_FLOW_SEE . '.tr_unit_id',
            '=',
            UNT . '.id'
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

                $query->orWhere(TRNG_EMP_FLOW_SEE . '.tr_uni_id', 'LIKE', '%' . $search . '%')
                    ->orWhere(TRNG_IND_EMP_MAS . '.employee_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(UNT . '.unit_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(TRNG_EMP_DESIG_MAS . '.designation', 'LIKE', '%' . $search . '%');

                if ($search == 'present') {
                    $query->orWhere(TRNG_IND_EMP_DETAILS . '.tr_attendence_status', 1);
                }

                if ($search == 'absent') {
                    $query->orWhere(TRNG_IND_EMP_DETAILS . '.tr_attendence_status', 0);
                }

                if ($search == 'pending') {
                    $query->orWhereNull(TRNG_EMP_FLOW_SEE . '.img_attendance_submit_method');
                }
            });
        }


        $query->orderBy(TRNG_IND_EMP_DETAILS . '.fk_training_id', 'DESC');
        $data = $query->get();
        return $data;
    }
    public function assignee_exportdata()
    {


        $request = request();
        $user = Auth::user();
        $search = '';
        $user_type = $user->role;
        $user_unit = $user->unit_id;
        $userid = $user->id;


        $trPermission = PERMIS;
        $query = $this->from(TRNG_IND_EMP_DETAILS)
            ->select([
                TRNG_EMP_FLOW_SEE . '.tr_auto_id',
                TRNG_EMP_FLOW_SEE . '.tr_uni_id',
                TRNG_EMP_FLOW_SEE . '.tr_comp_id',
                TRNG_EMP_FLOW_SEE . '.img_attendance_submit_method',
                TRNG_IND_EMP_MAS . '.employee_name',
                TRNG_IND_EMP_MAS . '.passport_number',
                TRNG_IND_EMP_MAS . '.id as emp_id',
                TRNG_EMP_DESIG_MAS . '.designation as design_name',

                DB::raw(
                    "CASE 
                WHEN " . UNT . ".status = '0' 
                THEN NULL 
                ELSE " . UNT . ".unit_name 
            END AS unit_name"
                ),

                TRNG_IND_EMP_DETAILS . '.main_status',
                TRNG_IND_EMP_DETAILS . '.as_file_path',
                TRNG_IND_EMP_DETAILS . '.fk_employee_id',
                TRNG_IND_EMP_DETAILS . '.tr_attendence_status',
                TRNG_IND_EMP_DETAILS . '.img_assessment_submit_method',
            ]);




        $query->leftJoin(
            TRNG_EMP_FLOW_SEE,
            TRNG_IND_EMP_DETAILS . '.fk_training_id',
            '=',
            TRNG_EMP_FLOW_SEE . '.tr_auto_id'
        );

        $query->leftJoin(
            TRNG_IND_EMP_MAS,
            TRNG_IND_EMP_DETAILS . '.fk_employee_id',
            '=',
            TRNG_IND_EMP_MAS . '.id'
        );

        $query->leftJoin(
            TRNG_EMP_DESIG_MAS,
            TRNG_IND_EMP_MAS . '.designation',
            '=',
            TRNG_EMP_DESIG_MAS . '.id'
        );

        $query->leftJoin(
            UNT,
            TRNG_EMP_FLOW_SEE . '.tr_unit_id',
            '=',
            UNT . '.id'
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

                $query->orWhere(TRNG_EMP_FLOW_SEE . '.tr_uni_id', 'LIKE', '%' . $search . '%')
                    ->orWhere(TRNG_IND_EMP_MAS . '.employee_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(UNT . '.unit_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(TRNG_EMP_DESIG_MAS . '.designation', 'LIKE', '%' . $search . '%');

                if ($search == 'present') {
                    $query->orWhere(TRNG_IND_EMP_DETAILS . '.tr_attendence_status', 1);
                }

                if ($search == 'absent') {
                    $query->orWhere(TRNG_IND_EMP_DETAILS . '.tr_attendence_status', 0);
                }

                if ($search == 'pending') {
                    $query->orWhereNull(TRNG_EMP_FLOW_SEE . '.img_attendance_submit_method');
                }
            });
        }
        if ($request->has('dashboard_comp') && $request->dashboard_comp) {
            $query->where(TRNG_EMP_FLOW_SEE . '.tr_comp_id', decryptId($request->dashboard_comp));
        }
        if ($request->has('dashboard_loc') && $request->dashboard_loc) {
            $query->where(TRNG_EMP_FLOW_SEE . '.tr_area_id', decryptId($request->dashboard_loc));
        }
        if ($request->has('dashboard_unit') && $request->dashboard_unit) {
            $query->where(TRNG_EMP_FLOW_SEE . '.tr_unit_id', decryptId($request->dashboard_unit));
        }
        if ($request->has('dashboard_dept') && $request->dashboard_dept) {
            $query->where(TRNG_EMP_FLOW_SEE . '.tr_dept_id', decryptId($request->dashboard_dept));
        }

        if ($request->filled('dashboard_start_date')) {

            $startDate = Carbon::createFromFormat('d-m-Y', $request->dashboard_start_date)
                ->startOfDay();

            $query->where(TRNG_EMP_FLOW_SEE . '.created_at', '>=', $startDate);
        }
        if ($request->filled('dashboard_end_date')) {

            $endDate = Carbon::createFromFormat('d-m-Y', $request->dashboard_end_date)
                ->endOfDay();

            $query->where(TRNG_EMP_FLOW_SEE . '.created_at', '<=', $endDate);
        }

        $query->orderBy(TRNG_IND_EMP_DETAILS . '.fk_training_id', 'DESC');
        $data = $query->get();
        return $data;
    }
    public static function getHseAssigneeCount($company_id = null, $location_id = null, $unit_id = null, $department_id = null, $start_date = null, $end_date = null)
    {
        $query = self::query()
            ->leftJoin(
                TRNG_EMP_FLOW_SEE,
                TRNG_IND_EMP_DETAILS . '.fk_training_id',
                '=',
                TRNG_EMP_FLOW_SEE . '.tr_auto_id'
            );

        if ($company_id) {
            $query->where(TRNG_EMP_FLOW_SEE . '.tr_comp_id', decryptId($company_id));
        }

        if ($location_id) {
            $query->where(TRNG_EMP_FLOW_SEE . '.tr_area_id', decryptId($location_id));
        }

        if ($unit_id) {
            $query->where(TRNG_EMP_FLOW_SEE . '.tr_unit_id', decryptId($unit_id));
        }

        if ($department_id) {
            $query->where(TRNG_EMP_FLOW_SEE . '.tr_dept_id', decryptId($department_id));
        }
        if (!empty($start_date)) {
            $startDate = Carbon::parse($start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(TRNG_EMP_FLOW_SEE . '.created_at', '>=', $startDate);
        }

        if (!empty($end_date)) {
            $endDate = Carbon::parse($end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(TRNG_EMP_FLOW_SEE . '.created_at', '<=', $endDate);
        }


        $baseQuery = (clone $query)
            ->where(TRNG_EMP_FLOW_SEE . '.tr_status', 1);

        $total = (clone $baseQuery)
            ->distinct(TRNG_IND_EMP_DETAILS . '.id')
            ->count(TRNG_IND_EMP_DETAILS . '.id');

        $activecount = (clone $baseQuery)
            ->where(TRNG_IND_EMP_DETAILS . '.status', 1)
            ->distinct(TRNG_IND_EMP_DETAILS . '.id')
            ->count(TRNG_IND_EMP_DETAILS . '.id');

        $percentage = $total > 0
            ? round(($activecount / $total) * 100, 2)
            : 0;

        return [
            'induction_assignee_total' => $total,
            'induction_assignee_percentage' => $percentage,
        ];
    }


    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(TRNG_IND_EMP_DETAILS));
    }
}
