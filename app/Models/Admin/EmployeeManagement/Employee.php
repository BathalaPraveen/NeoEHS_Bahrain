<?php

namespace App\Models\Admin\EmployeeManagement;

use App\Models\User;
use App\Scopes\TrashScope;
use Illuminate\Support\Carbon;
use App\Models\Master\Location;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Employee extends Model
{
    use  HasFactory;

    protected $table = MAS_EMP;
    protected $primaryKey = 'id';
    protected $fillable = [
        'emp_id',
        'user_id',
        'emp_name',
        'gender',
        'nationality',
        'user_role',
        'id_type',
        'id_number',
        'dob',
        'experience',
        'joining_date',
        'mobile_no',
        'company',
        'location',
        'login_id',
        'email',
        'unit',
        'department',
        'project',
        'designation',
        'employee_type',
        'reporting_manager',
        'status',
        'trash',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at'

    ];

    protected $attributes = [
        'status' => 1,
        'trash' => 'NO',
    ];

    public function list()
    {
        $request = request();

        $search = '';
        $query = $this->select(
            MAS_EMP . '.*',
            DB::raw("CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
            DB::raw("CASE WHEN " . PRO . ".status = '0' THEN NULL ELSE " . PRO . ".project_name END AS project_name"),
            DB::raw("CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END AS location_name"),
            DB::raw("CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END AS unit_name"),
            DB::raw("CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END AS department_name"),
            DB::raw("CASE WHEN " . USR_ROLE . ".status = '0' THEN NULL ELSE " . USR_ROLE . ".role_name END AS role_name"),
            DB::raw("CASE WHEN " . DES . ".status = '0' THEN NULL ELSE " . DES . ".designation_name END AS designation_name"),
        );
        $query = $query->leftJoin(COMP, MAS_EMP . '.company', '=', COMP . '.id');
        $query = $query->leftJoin(PRO, MAS_EMP . '.project', '=', PRO . '.id');
        $query = $query->leftJoin(LOC, MAS_EMP . '.location', '=', LOC . '.id');
        $query = $query->leftJoin(DEPT, MAS_EMP . '.department', '=', DEPT . '.id');
        $query = $query->leftJoin(UNT, MAS_EMP . '.unit', '=', UNT . '.id');
        $query = $query->leftJoin(USR_ROLE, MAS_EMP . '.user_role', '=', USR_ROLE . '.id');
        $query = $query->leftJoin(DES, MAS_EMP . '.designation', '=', DES . '.id');

        $org_total =  $query;
        $org_total_counts = $org_total->count();
        if ($request->search['value'] != null || $request->search['value'] != '') {
            $search = $request->search['value'];
            $query->where(function ($query) use ($search) {
                $query
                    ->orWhere(MAS_EMP . '.emp_id', 'LIKE', '%' . $search . '%')
                    ->orWhere(MAS_EMP . '.emp_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(COMP . '.company_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(PRO . '.project_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(LOC . '.location_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(UNT . '.unit_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(DEPT . '.department_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(USR_ROLE . '.role_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(DES . '.designation_name', 'LIKE', '%' . $search . '%');
            });
        }
        // if ($request->has('emp_id') && $request->emp_id) {
        //     $query = $query->where(MAS_EMP .'.emp_id', 'LIKE', '%' . $request->emp_id . '%');
        // }
        // if ($request->has('emp_name') && $request->emp_name) {
        //     $query = $query->where(MAS_EMP .'.emp_name', 'LIKE', '%' . $request->emp_name . '%');
        // }
        if ($request->has('company') && $request->company) {
            $query = $query->where(MAS_EMP . '.company', decryptId($request->company));
        }
        if ($request->has('project') && $request->project) {
            $query = $query->where(MAS_EMP . '.project', decryptId($request->project));
        }
        if ($request->has('location') && $request->location) {
            $query = $query->where(MAS_EMP . '.location', decryptId($request->location));
        }
        if ($request->has('unit') && $request->unit) {
            $query = $query->where(MAS_EMP . '.unit', decryptId($request->unit));
        }
        if ($request->has('department') && $request->department) {
            $query = $query->where(MAS_EMP . '.department', decryptId($request->department));
        }
        if ($request->has('role') && $request->role) {
            $query = $query->where(MAS_EMP . '.user_role', decryptId($request->role));
        }
        if ($request->has('designation') && $request->designation) {
            $query = $query->where(MAS_EMP . '.designation', decryptId($request->designation));
        }
        if ($request->has('status') && $request->status) {
            $query = $query->where(MAS_EMP . '.status', decryptId($request->status));
        }
        if ($request->has('start_date') && !empty($request->start_date)) {
            $startDate = Carbon::createFromFormat('Y-m-d', $request->start_date)->startOfDay()->format('Y-m-d H:i:s');
            $query->where(MAS_EMP . '.created_at', '>=', $startDate);
        }
        if ($request->has('end_date') && !empty($request->end_date)) {
            $endDate = Carbon::createFromFormat('Y-m-d', $request->end_date)->endOfDay()->format('Y-m-d H:i:s');
            $query->where(MAS_EMP . '.created_at', '<=', $endDate);
        }
        if ($request->has('start_date') && !empty($request->start_date) && $request->has('end_date') && !empty($request->end_date)) {
            $startDate = Carbon::createFromFormat('Y-m-d', $request->start_date)->startOfDay()->format('Y-m-d H:i:s');
            $endDate = Carbon::createFromFormat('Y-m-d', $request->end_date)->endOfDay()->format('Y-m-d H:i:s');
            $query->whereBetween(MAS_EMP . '.created_at', [$startDate, $endDate]);
        }

           //dashboard Filters
        if ($request->has('dashboard_comp') && $request->dashboard_comp) {
            $query = $query->where(MAS_EMP .'.company', decryptId($request->dashboard_comp));
        }
        if ($request->has('dashboard_loc') && $request->dashboard_loc) {
            $query = $query->where(MAS_EMP .'.location', decryptId($request->dashboard_loc));
        }
         if ($request->has('dashboard_unit') && $request->dashboard_unit) {
            $query = $query->where(MAS_EMP .'.unit', decryptId($request->dashboard_unit));
        }
        if ($request->has('dashboard_department') && $request->dashboard_department) {
            $query = $query->where(MAS_EMP .'.department', decryptId($request->dashboard_department));
        }
        if ($request->has('dashboard_start_date') && !empty($request->dashboard_start_date)) {
            $startDate = Carbon::parse( $request->dashboard_start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(MAS_EMP . '.created_at', '>=', $startDate);
        }

        if ($request->has('dashboard_end_date') && !empty($request->dashboard_end_date)) {
            $endDate = Carbon::parse( $request->dashboard_end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(MAS_EMP . '.created_at', '<=', $endDate);
        }
        $data_count = $query;
        $total_records = $data_count->count();
        $query->orderBy('id', 'DESC');
        if ($request->length != -1) {
            $query->offset($request->start)->limit($request->length);
        }
        $data = $query->get();
        $datas = array(
            'data' => $data,
            'total_records' => $org_total_counts,
            'filter_records' => $total_records,
        );
        return $datas;
    }
    public function UniqueCheck($data, $email)
    {
        if ($data) {
            return $this->where('emp_id',  $data)->get();
        }
        if ($email) {
            return $this->where('email', $email)->get();
        }
    }

    public function ExistuniqueCheck($data, $id, $email)
    {
        if ($data) {
            return $this->where('emp_id',  $data)->where('user_id', '!=', $id)->get();
        }
        if ($email) {
            return $this->where('email',  $email)->where('user_id', '!=', $id)->get();
        }
    }

    public function store($id)
    {
        $request = request();
        // dd($request);
        $insert_array = array(
            'emp_id' => $request->emp_id,
            'user_id' => $id,
            'emp_name' => $request->emp_name,
            'employee_type' => decryptId($request->employee_type),
            'gender' => $request->gender,
            'email' => $request->email,
            'dob' => $request->dob,
            'joining_date' => $request->joining_date,
            'experience' => $request->experience,
            'mobile_no' => $request->phone_number,
            'nationality' => $request->nationality,
            'user_role' => decryptId($request->role),
            'designation' => decryptId($request->designation),
            'company' => decryptId($request->company_id),
            'project' => decryptId($request->project_id),
            'location' => decryptId($request->location_id),
            'unit' => decryptId($request->unit_id),
            'department' => decryptId($request->department_name),
            'status' => 1,
            'error_status' => 0,
            'error_remarks' => null,
            'created_by' => Auth::id(),
        );
        // DB::enableQueryLog();

        return  $this->create($insert_array);

        // dd(DB::getQueryLog());
    }

    public function updates($id)
    {
        $request = request();
        $update_array = [
            'emp_id' => $request->emp_id,
            'emp_name' => $request->emp_name,
            'employee_type' => decryptId($request->employee_type),
            'gender' => $request->gender,
            'email' => $request->email,
            'dob' => DBdatetimeformat($request->dob),
            'joining_date' => DBdatetimeformat($request->joining_date),
            'experience' => $request->experience,
            'mobile_no' => $request->phone_number,
            'nationality' => $request->nationality,
            'user_role' => decryptId($request->role),
            'designation' => decryptId($request->designation),
            'company' => decryptId($request->company),
            'project' => decryptId($request->project),
            'location' => decryptId($request->location),
            'unit' => decryptId($request->unit),
            'department' => decryptId($request->department),
            'updated_by' => Auth::id(),
            'updated_at' => now(),
        ];

        return $this->where('user_id', $id)->update($update_array);
    }

    public function employeeActivate($id)
    {
        $update_data = array(
            'status' => 2,
        );
        return $this->where('emp_id', $id)->update($update_data);
    }
    public function employeedeActivate($id)
    {
        $update_data = array(
            'status' => 3,
        );
        return $this->where('emp_id', $id)->update($update_data);
    }

    public function deleterecord($id)
    {
        $update_data = array(
            'status' => 0,
            'trash' => 'YES',
        );

        return $this->where('user_id', $id)->update($update_data);
    }

    public function exportdata()
    {
        $request = request();
        // dd( $request);
        $query = $this->select(
            MAS_EMP . '.*',
            DB::raw("CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
            DB::raw("CASE WHEN " . PRO . ".status = '0' THEN NULL ELSE " . PRO . ".project_name END AS project_name"),
            DB::raw("CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END AS location_name"),
            DB::raw("CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END AS unit_name"),
            DB::raw("CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END AS department_name"),
            DB::raw("CASE WHEN " . USR_ROLE . ".status = '0' THEN NULL ELSE " . USR_ROLE . ".role_name END AS role_name"),
            DB::raw("CASE WHEN " . DES . ".status = '0' THEN NULL ELSE " . DES . ".designation_name END AS designation_name"),
        );
        $query = $query->leftJoin(COMP, MAS_EMP . '.company', '=', COMP . '.id');
        $query = $query->leftJoin(PRO, MAS_EMP . '.project', '=', PRO . '.id');
        $query = $query->leftJoin(DEPT, MAS_EMP . '.department', '=', DEPT . '.id');
        $query = $query->leftJoin(UNT, MAS_EMP . '.unit', '=', UNT . '.id');
        $query = $query->leftJoin(LOC, MAS_EMP . '.location', '=', LOC . '.id');
        $query = $query->leftJoin(USR_ROLE, MAS_EMP . '.user_role', '=', USR_ROLE . '.id');
        $query = $query->leftJoin(DES, MAS_EMP . '.designation', '=',  DES . '.id');
        if (!empty($request->search)) {
            $search = $request->search;
            $query->where(function ($query) use ($search) {
                $query
                    ->orWhere(MAS_EMP . '.emp_id', 'LIKE', '%' . $search . '%')
                    ->orWhere(MAS_EMP . '.emp_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(COMP . '.company_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(PRO . '.project_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(LOC . '.location_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(UNT . '.unit_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(DEPT . '.department_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(USR_ROLE . '.role_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(DES . '.designation_name', 'LIKE', '%' . $search . '%');
            });
        }
        // if ($request->has('emp_id') && $request->emp_id) {
        //     $query = $query->where(MAS_EMP .'.emp_id', 'LIKE', '%' . $request->emp_id . '%');
        // }
        // if ($request->has('emp_name') && $request->emp_name) {
        //     $query = $query->where(MAS_EMP .'.emp_name', 'LIKE', '%' . $request->emp_name . '%');
        // }
        if ($request->has('company') && $request->company) {
            $query = $query->where(MAS_EMP . '.company', decryptId($request->company));
        }
        if ($request->has('project') && $request->project) {
            $query = $query->where(MAS_EMP . '.project', decryptId($request->project));
        }
        if ($request->has('location') && $request->location) {
            $query = $query->where(MAS_EMP . '.location', decryptId($request->location));
        }
        if ($request->has('unit') && $request->unit) {
            $query = $query->where(MAS_EMP . '.unit', decryptId($request->unit));
        }
        if ($request->has('department') && $request->department) {
            $query = $query->where(MAS_EMP . '.department', decryptId($request->department));
        }
        if ($request->has('role') && $request->role) {
            $query = $query->where(MAS_EMP . '.user_role', decryptId($request->role));
        }
        if ($request->has('designation') && $request->designation) {
            $query = $query->where(MAS_EMP . '.designation', decryptId($request->designation));
        }
        if ($request->has('status') && $request->status) {
            $query = $query->where(MAS_EMP . '.status', decryptId($request->status));
        }
        if ($request->has('start_date') && !empty($request->start_date)) {
            $startDate = Carbon::createFromFormat('Y-m-d', $request->start_date)->startOfDay()->format('Y-m-d H:i:s');
            $query->where(MAS_EMP . '.created_at', '>=', $startDate);
        }
        if ($request->has('end_date') && !empty($request->end_date)) {
            $endDate = Carbon::createFromFormat('Y-m-d', $request->end_date)->endOfDay()->format('Y-m-d H:i:s');
            $query->where(MAS_EMP . '.created_at', '<=', $endDate);
        }
        if ($request->has('start_date') && !empty($request->start_date) && $request->has('end_date') && !empty($request->end_date)) {
            $startDate = Carbon::createFromFormat('Y-m-d', $request->start_date)->startOfDay()->format('Y-m-d H:i:s');
            $endDate = Carbon::createFromFormat('Y-m-d', $request->end_date)->endOfDay()->format('Y-m-d H:i:s');
            $query->whereBetween(MAS_EMP . '.created_at', [$startDate, $endDate]);
        }
        if ($request->has('role') && $request->role) {
            $query = $query->where(MAS_EMP . '.user_role', decryptId($request->role));
        }
        if ($request->has('designation') && $request->designation) {
            $query = $query->where(MAS_EMP . '.designation', decryptId($request->designation));
        }
            //dashboard Filters
        if ($request->has('dashboard_comp') && $request->dashboard_comp) {
            $query = $query->where(MAS_EMP .'.company', decryptId($request->dashboard_comp));
        }
        if ($request->has('dashboard_loc') && $request->dashboard_loc) {
            $query = $query->where(MAS_EMP .'.location', decryptId($request->dashboard_loc));
        }
         if ($request->has('dashboard_unit') && $request->dashboard_unit) {
            $query = $query->where(MAS_EMP .'.unit', decryptId($request->dashboard_unit));
        }
        if ($request->has('dashboard_department') && $request->dashboard_department) {
            $query = $query->where(MAS_EMP .'.department', decryptId($request->dashboard_department));
        }
        if ($request->has('dashboard_start_date') && !empty($request->dashboard_start_date)) {
            $startDate = Carbon::parse( $request->dashboard_start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(MAS_EMP . '.created_at', '>=', $startDate);
        }

        if ($request->has('dashboard_end_date') && !empty($request->dashboard_end_date)) {
            $endDate = Carbon::parse( $request->dashboard_end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(MAS_EMP . '.created_at', '<=', $endDate);
        }
        $query->orderBy('id', 'DESC');
        $data = $query->get();
        return $data;
    }

    public function selectOne($id)
    {
        $data = $this->select(MAS_EMP . '.*', COMP . '.company_name', DEPT . '.department_name', UNT . '.unit_name', USR_ROLE . '.role_name', PRO . '.project_name')
            ->leftJoin(COMP, MAS_EMP . '.company', '=', COMP . '.id')
            ->leftJoin(DEPT, MAS_EMP . '.department', '=', DEPT . '.id')
            ->leftJoin(PRO, MAS_EMP . '.project', '=', PRO . '.id')
            ->leftJoin(UNT, MAS_EMP . '.unit', '=', UNT  . '.id')
            ->leftJoin(USR_ROLE, MAS_EMP . '.user_role', '=', USR_ROLE . '.id')
            ->where(MAS_EMP . '.id', $id)
            ->first();
        return $data;
    }

    public function ajaxList($where, $whereIn = [])
    {
        $query = $this->select('login_id', 'emp_name')->where('status', 1);
        if (count($where) > 0) {
            $query = $query->where($where);
        }
        if (count($whereIn) > 0) {
            $query = $query->whereRaw('FIND_IN_SET(?, role_id)', [$whereIn]);
        }
        $datas = $query->get();
        $list = [];
        foreach ($datas as $data) {
            $listvalue = [];
            $listvalue['id'] = encryptId($data->login_id);
            $listvalue['name'] = $data->emp_name;
            $list[] = $listvalue;
        }
        return $list;
    }
    public function DepartHeadDetails_project()
    {
        $specificDepartment = $this->input->post('eventDept');

        $getInsptypedata = $this->getDeptHead_project($specificDepartment);

        $output = '';
        $output .= '<option  value="">Select Department Head</option>';
        foreach ($getInsptypedata as $sp) {

            $output .= '<option  value="'  . $sp['LOGIN_ID'] . '">' . $sp['EMP_NAME'] . '</option>';
        }
        $output .= '</select></div>';
        echo $output;
        exit();
    }
    // public function emp_with_des()
    // {
    //     $employee = DB::table(MAS_EMP . ' as e')
    //         ->join(DES . ' as d', 'e.designation', '=', 'd.id')
    //         ->select(
    //             'e.id',
    //             'e.user_id',
    //             'e.emp_name',
    //             'e.emp_id',
    //             'e.mobile_no',
    //             'd.id as designation_id',
    //             'd.designation_name',
    //             'e.user_role'
    //         )
    //         ->where('e.status', 2)
    //         ->get();

    //     return $employee;
    // }
    // public function emp_with_dept()
    // {
    //     $employeedept = DB::table(MAS_EMP . ' as e')
    //         ->join(DEPT . ' as d', 'e.department', '=', 'd.id')
    //         ->join(DES . ' as des', 'e.designation', '=', 'des.id')
    //         ->select(
    //             'e.id',
    //             'e.user_id',
    //             'e.emp_name',
    //             'e.emp_id',
    //             'd.id as department_id',
    //             'd.department_name',
    //             'des.id as designation_id',
    //             'des.designation_name'
    //         )
    //         ->where('e.status', 2)
    //         ->get();

    //     return $employeedept;
    // }
    // public function emp_depthead()
    // {
    //     $dept_head_role = ROLE_DEPT_HEAD;
    //     // dd($dept_head_role);
    //     $employee = DB::table(MAS_EMP . ' as e')
    //         ->join(DEPT . ' as dept', 'e.department', '=', 'dept.id')
    //         ->select(
    //             'e.id',
    //             'e.user_id',
    //             'e.emp_name',
    //             'e.emp_id',
    //             'dept.id as department_id',
    //             'dept.department_name',
    //             'e.user_role'
    //         )
    //         ->where('e.status', 2)
    //         ->where('e.user_role', $dept_head_role)
    //         ->groupBy([
    //             'e.id',
    //             'e.user_id',
    //             'e.emp_name',
    //             'e.emp_id',
    //             'dept.id',
    //             'dept.department_name',
    //             'e.user_role'
    //         ])
    //         ->get();
    //     // dd($employee);
    //     return $employee;
    // }

       public function emp_with_des($company_id = null)
{
    $ROLE_SUPERADMIN = ROLE_SUPERADMIN;
    $ROLE_ADMIN = ROLE_ADMIN;
    $userRole = Auth::user()->role;
    $query = DB::table(MAS_EMP . ' as e')
        ->join(DES . ' as d', 'e.designation', '=', 'd.id')
        ->select(
            'e.id',
            'e.user_id',
            'e.emp_name',
            'e.emp_id',
            'e.mobile_no',
            'd.id as designation_id',
            'd.designation_name',
            'e.user_role'
        )
        ->where('e.status', 2);

    // If NOT admin or superadmin filter by company
    if ($userRole != $ROLE_SUPERADMIN && $userRole != $ROLE_ADMIN) {
        $query->where('e.company', $company_id);
    }

    return $query->get();
}
   public function emp_with_dept($company_id = null)
{
    $ROLE_SUPERADMIN = ROLE_SUPERADMIN;
    $ROLE_ADMIN = ROLE_ADMIN;
    $userRole = Auth::user()->role;

    $query = DB::table(MAS_EMP . ' as e')
        ->join(DEPT . ' as d', 'e.department', '=', 'd.id')
        ->join(DES . ' as des', 'e.designation', '=', 'des.id')
        ->select(
            'e.id',
            'e.user_id',
            'e.emp_name',
            'e.emp_id',
            'd.id as department_id',
            'd.department_name',
            'des.id as designation_id',
            'des.designation_name'
        )
        ->where('e.status', 2);

    if (!in_array($userRole, [$ROLE_SUPERADMIN, $ROLE_ADMIN])) {
        $query->where('e.company', $company_id);
    }

    $employeedept = $query->get();

    return $employeedept;
}

       public function emp_depthead($company_id = null)
{
    $dept_head_role = ROLE_DEPT_HEAD;
    $ROLE_SUPERADMIN = ROLE_SUPERADMIN;
    $ROLE_ADMIN = ROLE_ADMIN;

    $userRole = Auth::user()->role;

    $query = DB::table(MAS_EMP . ' as e')
        ->join(DEPT . ' as dept', 'e.department', '=', 'dept.id')
        ->select(
            'e.id',
            'e.user_id',
            'e.emp_name',
            'e.emp_id',
            'dept.id as department_id',
            'dept.department_name',
            'e.user_role'
        )
        ->where('e.status', 2)
        ->where('e.user_role', $dept_head_role);

    // Apply company filter only for non-admin roles
    if (!in_array($userRole, [$ROLE_SUPERADMIN, $ROLE_ADMIN])) {
        $query->where('e.company', $company_id);
    }

    $employee = $query->get();

    return $employee;
}





public static function getEmployeesByRole()
{
    $ROLE_SUPERADMIN = ROLE_SUPERADMIN;
    $ROLE_ADMIN = ROLE_ADMIN;

    $userRole = Auth::user()->role;
    $user = Auth::user();
    $company_id = $user->company_id;

    $query = DB::table(MAS_EMP)
    ->select('user_id', 'emp_name','user_role')
        ->where('status', '2');

    // If NOT admin or superadmin → restrict by company
    if (!in_array($userRole, [$ROLE_SUPERADMIN, $ROLE_ADMIN])) {
        $query->where('company', $company_id);
    }

    return $query->orderBy('emp_name','DESC')->get();
}
    public function getEmployeefulldata()
    {
        return Employee::all();
    }

        public static function getEmployeeCardStatus($company_id = null,$location_id=null,$unit_id =null,$department_id=null,$start_date=null,$end_date=null)
    {
        $query = self::query();
        if (!empty($company_id)) {
            $query->where(MAS_EMP . '.company', decryptId($company_id));
        }
         if (!empty($location_id)) {
            $query->where(MAS_EMP . '.location', decryptId($location_id));
        }
        if (!empty($unit_id)) {
            $query->where(MAS_EMP . '.unit', decryptId($unit_id));
        }
         if (!empty($department_id)) {
            $query->where(MAS_EMP . '.department', decryptId($department_id));
        }
         if (!empty($start_date)) {
            $startDate = Carbon::parse($start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(MAS_EMP . '.created_at', '>=', $startDate);
        }

        if (!empty($end_date)) {
            $endDate = Carbon::parse($end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(MAS_EMP . '.created_at', '<=', $endDate);
        }


    $baseQuery = (clone $query)
        ->whereIn(MAS_EMP . '.status', [1,2,3]);

    $EmployeeTotal = (clone $baseQuery)->count();

    return [
        'employee_total' => $EmployeeTotal
    ];
    }



    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(MAS_EMP));
    }
}
