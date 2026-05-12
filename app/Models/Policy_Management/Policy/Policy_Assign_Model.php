<?php
namespace App\Models\Policy_Management\Policy;
use App\Scopes\TrashScope;
use Exception;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class Policy_Assign_Model extends Model
{
    use  HasFactory;
    protected $table = POLI_ASSIGN;
    protected $primaryKey = 'assign_auto_id';
    protected $fillable = [
        'company_id',
        'location_id',
        'unit_id',
        'department_id',
        'reported_by',
        'reported_date',
        'policy_cat',
        'policy_type',
        'policy_name',
        'start_date',
        'end_date',
        'departments',
        'employees',
        'operational_status',
        'cron_sent_data',
        'status',
        'trash',
        'created_by',
        'updated_by',
        'created_at',
    ];
    protected $attributes = [
        'status' => '1',
        'trash' => 'NO',
    ];
   public function list()
    {
        $request = request();
        $user = Auth::user();
        $user_type = $user->role;
        $user_clid = $user->company_id;
        $search = '';
        $userid = $user->id;
        $PolicyPermission = PERMIS;
        $query = $this->select(
            POLI_ASSIGN . '.*',
            DB::raw("CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
            DB::raw("CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END AS location_name"),
            DB::raw("CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END AS unit_name"),
            DB::raw("CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END AS department_name"),
            DB::raw("CASE WHEN " . POLI_TYP . ".status = '0' THEN NULL ELSE " . POLI_TYP . ".policy_type END AS policy_type"),
            DB::raw("CASE WHEN " . POLI_MAIN . ".status = '0' THEN NULL ELSE " . POLI_MAIN . ".policy_name END AS policy_name"),
        );
        $query = $query->leftJoin(COMP, POLI_ASSIGN . '.company_id', '=', COMP . '.id');
        $query = $query->leftJoin(LOC, POLI_ASSIGN . '.location_id', '=', LOC . '.id');
        $query = $query->leftJoin(DEPT, POLI_ASSIGN . '.department_id', '=', DEPT . '.id');
        $query = $query->leftJoin(UNT, POLI_ASSIGN . '.unit_id', '=', UNT . '.id');
        $query = $query->leftJoin(POLI_TYP, POLI_ASSIGN . '.policy_type', '=', POLI_TYP . '.id');
        $query = $query->leftJoin(POLI_MAIN, POLI_ASSIGN . '.policy_name', '=', POLI_MAIN . '.id');
        // Permission-based filters
        if (in_array($user_type, $PolicyPermission['view_supadmin'])) {
            $query->where(POLI_ASSIGN . '.status', '1');
        } elseif (in_array($user_type, $PolicyPermission['view_ad'])) {
            $query->where(POLI_ASSIGN . '.status', '1');
            $query->where(POLI_ASSIGN . '.company_id', $user_clid);
        }  else {
            $query->where(POLI_ASSIGN . '.status', '1')
                ->where(POLI_ASSIGN . '.reported_by', $userid);
        }
        // Search
        if ($request->search['value'] != null || $request->search['value'] != '') {
            $search = $request->search['value'];
            $query->where(function ($query) use ($search) {
                $query ->orWhere(COMP . '.company_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(LOC . '.location_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(UNT . '.unit_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(DEPT . '.department_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(POLI_TYP . '.policy_type', 'LIKE', '%' . $search . '%')
                    ->orWhere(POLI_MAIN . '.policy_name', 'LIKE', '%' . $search . '%')
                    ->orWhereDate(POLI_ASSIGN . '.created_at', DBdatetimeformat($search));
            });
             
        }
        // Filters
        if ($request->has('cont_company') && $request->cont_company) {
            $query->where(POLI_ASSIGN . '.company_id', decryptId($request->cont_company));
        }
        if ($request->has('cont_location') && $request->cont_location) {
            $query->where(POLI_ASSIGN . '.location_id', decryptId($request->cont_location));
        }
        if ($request->has('cont_unit') && $request->cont_unit) {
            $query->where(POLI_ASSIGN . '.unit_id', decryptId($request->cont_unit));
        }
        if ($request->has('cont_dept') && $request->cont_dept) {
            $query->where(POLI_ASSIGN . '.department_id', decryptId($request->cont_dept));
        }
         //dashboard filters
        if ($request->has('dashboard_comp') && $request->dashboard_comp) {
            $query = $query->where(POLI_ASSIGN .'.company_id', decryptId($request->dashboard_comp));
        }
        if ($request->has('dashboard_loc') && $request->dashboard_loc) {
            $query = $query->where(POLI_ASSIGN .'.location_id', decryptId($request->dashboard_loc));
        }
         if ($request->has('dashboard_unit') && $request->dashboard_unit) {
            $query = $query->where(POLI_ASSIGN .'.unit_id', decryptId($request->dashboard_unit));
        }
        if ($request->has('dashboard_department') && $request->dashboard_department) {
            $query = $query->where(POLI_ASSIGN .'.department_id', decryptId($request->dashboard_department));
        }
        if ($request->has('dashboard_status') && $request->dashboard_status) {
            $query = $query->where(POLI_ASSIGN .'.operational_status', $request->dashboard_status);
        }
        if ($request->has('dashboard_month') && $request->dashboard_month) {

            $query->whereMonth(
                POLI_ASSIGN . '.created_at',
                (int)$request->dashboard_month
            );
        }
        if ($request->has('dashboard_start_date') && !empty($request->dashboard_start_date)) {
            $startDate = Carbon::parse( $request->dashboard_start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(POLI_ASSIGN . '.created_at', '>=', $startDate);
        }

        if ($request->has('dashboard_end_date') && !empty($request->dashboard_end_date)) {
            $endDate = Carbon::parse( $request->dashboard_end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(POLI_ASSIGN . '.created_at', '<=', $endDate);
        }
        $org_total_counts = $query->count();
        
        $query->orderBy(POLI_ASSIGN . '.assign_auto_id', 'DESC');
        if ($request->length != -1) {
            $query->offset($request->start)->limit($request->length);
        }
        $data = $query->get();
        foreach ($data as $row) {
            $row->status_text = getAssStatus($row->operational_status);
        }
        return [
            'data' => $data,
            'total_records' => $org_total_counts,
            'filter_records' => $org_total_counts,
        ];
    }
 public function store()
    {
        $request = request();
        $employeeList = $request->employee;
        $employeeString = implode(',', $employeeList);
        $departmentList = $request->department;
        $decryptedIds = array_map('decryptId', $departmentList);
        $departmentString = implode(',', $decryptedIds);
        $insert_array = array(
            'company_id' => decryptId($request->cont_company),
            'location_id' => decryptId($request->cont_location),
            'unit_id' => decryptId($request->cont_unit),
            'department_id' => decryptId($request->cont_dept),
            'policy_name' => decryptId($request->policyname),
            'policy_cat' => decryptId($request->category),
            'policy_type' => decryptId($request->policy_type),
            'start_date' => DBdateformat($request->start_date),
            'end_date' => DBdateformat($request->end_date),
            'reported_by' => $request->reported_by,
            'reported_date' => DBdateformat($request->reported_date),
            'departments'     => $departmentString,
            'employees'          => $employeeString,
            'operational_status'          => 1,
            'created_by' => Auth::id()
        );
        return $this->create($insert_array);
    }
    public function deleterecord($id)
    {
        $update_data = array(
            'status' => '0',
            'trash' => 'YES',
        );
        return $this->where('assign_auto_id', $id)->update($update_data);
    }
        public function updates($id)
    {
        $request = request();
        $employeeList = $request->employee;
        $employeeString = implode(',', $employeeList);
        $departmentList = $request->department;
        $decryptedIds = array_map('decryptId', $departmentList);
        $departmentString = implode(',', $decryptedIds);
        $update_array = array(
            'company_id' => decryptId($request->cont_company),
            'location_id' => decryptId($request->cont_location),
            'unit_id' => decryptId($request->cont_unit),
            'department_id' => decryptId($request->cont_dept),
            'policy_name' => decryptId($request->policyname),
            'policy_cat' => decryptId($request->category),
            'policy_type' => decryptId($request->policy_type),
            'start_date' => DBdateformat($request->start_date),
            'end_date' => DBdateformat($request->end_date),
            'reported_by' => $request->reported_by,
            'reported_date' => DBdateformat($request->reported_date),
            'departments'     => $departmentString,
            'employees'          => $employeeString,
            'operational_status'          => 1,
            'updated_by' => Auth::id()
        );
        return $this->where('assign_auto_id', $id)->update($update_array);
    }
     public function exportdata()
    {
        $request = request();
        $user = Auth::user();
        $user_type = $user->role;
        $user_clid = $user->company_id;
        $search = '';
        $userid =   $user->id;
        $PolicyPermission = PERMIS;
        $query = $this->select(
            POLI_ASSIGN . '.*',
            DB::raw("CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
            DB::raw("CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END AS location_name"),
            DB::raw("CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END AS unit_name"),
            DB::raw("CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END AS department_name"),
            DB::raw("CASE WHEN " . POLI_TYP . ".status = '0' THEN NULL ELSE " . POLI_TYP . ".policy_type END AS policy_type"),
            DB::raw("CASE WHEN " . POLI_MAIN . ".status = '0' THEN NULL ELSE " . POLI_MAIN . ".policy_name END AS policy_name"),
        );
        $query = $query->leftJoin(COMP, POLI_ASSIGN . '.company_id', '=', COMP . '.id');
        $query = $query->leftJoin(LOC, POLI_ASSIGN . '.location_id', '=', LOC . '.id');
        $query = $query->leftJoin(DEPT, POLI_ASSIGN . '.department_id', '=', DEPT . '.id');
        $query = $query->leftJoin(UNT, POLI_ASSIGN . '.unit_id', '=', UNT . '.id');
        $query = $query->leftJoin(POLI_TYP, POLI_ASSIGN . '.policy_type', '=', POLI_TYP . '.id');
        $query = $query->leftJoin(POLI_MAIN, POLI_ASSIGN . '.policy_name', '=', POLI_MAIN . '.id');
        // Permission-based filters
        if (in_array($user_type, $PolicyPermission['view_supadmin'])) {
            $query->where(POLI_ASSIGN . '.status', '1');
        } elseif (in_array($user_type, $PolicyPermission['view_ad'])) {
            $query->where(POLI_ASSIGN . '.status', '1');
            $query->where(POLI_ASSIGN . '.company_id', $user_clid);
        }  else {
            $query->where(POLI_ASSIGN . '.status', '1')
                ->where(POLI_ASSIGN . '.reported_by', $userid);
        }
        // Search
        if (!empty($request->search)) {
                $search = $request->search;
                $query->where(function ($query) use ($search) {
                  $query ->orWhere(COMP . '.company_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(LOC . '.location_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(UNT . '.unit_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(DEPT . '.department_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(POLI_TYP . '.policy_type', 'LIKE', '%' . $search . '%')
                    ->orWhere(POLI_MAIN . '.policy_name', 'LIKE', '%' . $search . '%')
                    ->orWhereDate(POLI_ASSIGN . '.created_at', DBdatetimeformat($search));
            });
        }
        // Filters
           if ($request->has('cont_company') && $request->cont_company) {
            $query->where(POLI_ASSIGN . '.company_id', decryptId($request->cont_company));
        }
        if ($request->has('cont_location') && $request->cont_location) {
            $query->where(POLI_ASSIGN . '.location_id', decryptId($request->cont_location));
        }
        if ($request->has('cont_unit') && $request->cont_unit) {
            $query->where(POLI_ASSIGN . '.unit_id', decryptId($request->cont_unit));
        }
        if ($request->has('cont_dept') && $request->cont_dept) {
            $query->where(POLI_ASSIGN . '.department_id', decryptId($request->cont_dept));
        }
           //dashboard filters
        if ($request->has('dashboard_comp') && $request->dashboard_comp) {
            $query = $query->where(POLI_ASSIGN .'.company_id', decryptId($request->dashboard_comp));
        }
        if ($request->has('dashboard_loc') && $request->dashboard_loc) {
            $query = $query->where(POLI_ASSIGN .'.location_id', decryptId($request->dashboard_loc));
        }
         if ($request->has('dashboard_unit') && $request->dashboard_unit) {
            $query = $query->where(POLI_ASSIGN .'.unit_id', decryptId($request->dashboard_unit));
        }
        if ($request->has('dashboard_department') && $request->dashboard_department) {
            $query = $query->where(POLI_ASSIGN .'.department_id', decryptId($request->dashboard_department));
        }
        if ($request->has('dashboard_status') && $request->dashboard_status) {
            $query = $query->where(POLI_ASSIGN .'.operational_status', $request->dashboard_status);
        }
        if ($request->has('dashboard_month') && $request->dashboard_month) {

            $query->whereMonth(
                POLI_ASSIGN . '.created_at',
                (int)$request->dashboard_month
            );
        }
        if ($request->has('dashboard_start_date') && !empty($request->dashboard_start_date)) {
            $startDate = Carbon::parse( $request->dashboard_start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(POLI_ASSIGN . '.created_at', '>=', $startDate);
        }

        if ($request->has('dashboard_end_date') && !empty($request->dashboard_end_date)) {
            $endDate = Carbon::parse( $request->dashboard_end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(POLI_ASSIGN . '.created_at', '<=', $endDate);
        }
        $query->orderBy(POLI_ASSIGN . '.assign_auto_id', 'DESC');
        $data = $query->get();
        foreach ($data as $row) {
            $row->status_text = getAssStatus($row->operational_status);
        }
        return $data;
    }
    public function cronststus($taskDetails)
    {
        $currentDate =todayDbdate();
        $caid = $taskDetails['assign_auto_id'];
        $status_log = [
            "operational_status" => 2,
            'cron_sent_data' => $currentDate,
        ];
        return $this->where('assign_auto_id', $caid)->update($status_log);
    }

     public static function getAssignPolicyCardStatus($company_id = null, $location_id = null, $unit_id = null, $department_id = null,$start_date=null,$end_date=null)
    {
        $query = self::query();
        if (!empty($company_id)) {
            $query->where(POLI_ASSIGN . '.company_id', decryptId($company_id));
        }

        if (!empty($location_id)) {
            $query->where(POLI_ASSIGN . '.location_id', decryptId($location_id));
        }

        if (!empty($unit_id)) {
            $query->where(POLI_ASSIGN . '.unit_id', decryptId($unit_id));
        }

        if (!empty($department_id)) {
            $query->where(POLI_ASSIGN . '.department_id', decryptId($department_id));
        }

         if (!empty($start_date)) {
            $startDate = Carbon::parse($start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(POLI_ASSIGN . '.created_at', '>=', $startDate);
        }

        if (!empty($end_date)) {
            $endDate = Carbon::parse($end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(POLI_ASSIGN . '.created_at', '<=', $endDate);
        }


    $baseQuery = (clone $query)
        ->where(POLI_ASSIGN . '.status', 1);

    $AssgnPolicyTotal = (clone $baseQuery)->count();
    $closingCount = (clone $baseQuery)
        ->where(POLI_ASSIGN . '.operational_status', 2)
        ->count();
    $closingPercentage = $AssgnPolicyTotal > 0
        ? round(($closingCount / $AssgnPolicyTotal) * 100, 2)
        : 0;
    return [
        'assign_total' => $AssgnPolicyTotal,
        'assign_closing_count' => $closingCount,
        'assign_closing_percentage' => $closingPercentage
    ];

    }

public function getassignpolicyByMonth($company = null, $location = null, $unit = null, $department = null, $start_date = null, $end_date = null)
{
    $query = self::query()
        ->where(POLI_ASSIGN . '.status', 1); // ✅ Important

    if (!empty($company)) {
        $query->where(POLI_ASSIGN . '.company_id', decryptId($company));
    }

    if (!empty($location)) {
        $query->where(POLI_ASSIGN . '.location_id', decryptId($location));
    }

    if (!empty($unit)) {
        $query->where(POLI_ASSIGN . '.unit_id', decryptId($unit));
    }

    if (!empty($department)) {
        $query->where(POLI_ASSIGN . '.department_id', decryptId($department));
    }

    if (!empty($start_date)) {
        $query->where(POLI_ASSIGN . '.created_at', '>=',
            Carbon::parse($start_date)->startOfDay()
        );
    }

    if (!empty($end_date)) {
        $query->where(POLI_ASSIGN . '.created_at', '<=',
            Carbon::parse($end_date)->endOfDay()
        );
    }

    return $query->select(
        DB::raw('MONTH(' . POLI_ASSIGN . '.created_at) as month'),
        DB::raw('COUNT(*) as count')
    )
    ->groupBy(DB::raw('MONTH(' . POLI_ASSIGN . '.created_at)'))
    ->orderBy(DB::raw('MONTH(' . POLI_ASSIGN . '.created_at)'))
    ->get();
}
public function getAssignStatusCount($company_id = null, $location_id = null, $unit_id = null, $department_id = null, $start_date = null, $end_date = null)
{
    $query = self::query()
        ->where(POLI_ASSIGN . '.status', 1);

    // Filters

    if (!empty($company_id)) {
        $query->where(POLI_ASSIGN . '.company_id', decryptId($company_id));
    }

    if (!empty($location_id)) {
        $query->where(POLI_ASSIGN . '.location_id', decryptId($location_id));
    }

    if (!empty($unit_id)) {
        $query->where(POLI_ASSIGN . '.unit_id', decryptId($unit_id));
    }

    if (!empty($department_id)) {
        $query->where(POLI_ASSIGN . '.department_id', decryptId($department_id));
    }

    if (!empty($start_date)) {
        $startDate = Carbon::parse($start_date)
            ->startOfDay()
            ->format('Y-m-d H:i:s');

        $query->where(POLI_ASSIGN . '.created_at', '>=', $startDate);
    }

    if (!empty($end_date)) {
        $endDate = Carbon::parse($end_date)
            ->endOfDay()
            ->format('Y-m-d H:i:s');

        $query->where(POLI_ASSIGN . '.created_at', '<=', $endDate);
    }

    $results = $query
        ->select(
            POLI_ASSIGN . '.operational_status',
            DB::raw('COUNT(*) as total')
        )
        ->groupBy(POLI_ASSIGN . '.operational_status')
        ->pluck('total', 'operational_status')
        ->toArray();


    $statusList = [
        1 => 'Submitted',
        2 => 'Expired',
    ];


    $data = [];

    foreach ($statusList as $key => $label) {
        $data[] = [
            'status' => $label,
            'count'  => $results[$key] ?? 0
        ];
    }

    return $data;
}


    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(POLI_ASSIGN));
    }
}
