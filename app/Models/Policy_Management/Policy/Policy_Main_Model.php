<?php

namespace App\Models\Policy_Management\Policy;

use Illuminate\Database\Eloquent\Model;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use Exception;

class Policy_Main_Model extends Model
{
    use  HasFactory;
    protected $table = POLI_MAIN;
    protected $primaryKey = 'id';
    protected $fillable = [
        'unique_id',
        'company_id',
        'location_id',
        'unit_id',
        'department_id',
        'policy_name',
        'category',
        'policy_type',
        'policy_date',
        'policy_des',
        'newpolicy',
        'reported_by',
        'reported_date',
        'status',
        'trash',
        'operational_status',
        'created_by',
        'updated_by',
    ];
    protected $attributes = [
        'status' => '1',
        'trash' => 'NO',
    ];
    public function list()
    {

        $request = request();
        // dd(    $request);
        $user = Auth::user();
        $user_type = $user->role;
        $user_clid = $user->company_id;
        $search = '';
        $userid = $user->id;
        $PolicyPermission = PERMIS;
        $query = $this->select(
            POLI_MAIN . '.*',
            DB::raw("CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
            DB::raw("CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END AS location_name"),
            DB::raw("CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END AS unit_name"),
            DB::raw("CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END AS department_name"),
            DB::raw("CASE WHEN " . POLI_TYP . ".status = '0' THEN NULL ELSE " . POLI_TYP . ".policy_type END AS policy_type"),
        );
        $query = $query->leftJoin(COMP, POLI_MAIN . '.company_id', '=', COMP . '.id');
        $query = $query->leftJoin(LOC, POLI_MAIN . '.location_id', '=', LOC . '.id');
        $query = $query->leftJoin(DEPT, POLI_MAIN . '.department_id', '=', DEPT . '.id');
        $query = $query->leftJoin(UNT, POLI_MAIN . '.unit_id', '=', UNT . '.id');
        $query = $query->leftJoin(POLI_TYP, POLI_MAIN . '.policy_type', '=', POLI_TYP . '.id');

        // Permission-based filters
        $today = date('Y-m-d');
        // if (in_array((int)$user_type, $PolicyPermission['approve'], true)) {
        //     $query->where(POLI_MAIN . '.status', '1');
        // } elseif (in_array((int)$user_type, $PolicyPermission['view_supadmin'], true)) {

        //     $query->where(POLI_MAIN . '.status', '1');
        // } elseif (in_array((int)$user_type, $PolicyPermission['view_ad'], true)) {

        //     $query->where(POLI_MAIN . '.status', '1');
        //     $query->where(POLI_MAIN . '.company_id', $user_clid);
        // } else {

        //     $query->leftJoin(POLI_ASSIGN . ' as assign', 'assign.policy_name', '=', POLI_MAIN . '.id')
        //         ->whereRaw("FIND_IN_SET(?, assign.employees)", [$userid])
        //         ->whereDate('assign.end_date', '>=', $today);
        // }

        if (in_array((int)$user_type, $PolicyPermission['approve'], true)) {

            // Approve → see all active
            $query->where(POLI_MAIN . '.status', '1');
        } elseif (in_array((int)$user_type, $PolicyPermission['view_supadmin'], true)) {

            $query->where(POLI_MAIN . '.status', '1');
        } elseif (in_array((int)$user_type, $PolicyPermission['view_ad'], true)) {

            $query->where(POLI_MAIN . '.status', '1')
                ->where(POLI_MAIN . '.company_id', $user_clid);
        } else {

            // Normal user → reported OR assigned
            $query->leftJoin(POLI_ASSIGN . ' as assign', 'assign.policy_name', '=', POLI_MAIN . '.id')
                ->where(POLI_MAIN . '.status', '1')
                ->where(function ($q) use ($userid, $today) {

                    $q->where(POLI_MAIN . '.reported_by', $userid)

                        ->orWhere(function ($sub) use ($userid, $today) {
                            $sub->whereRaw("FIND_IN_SET(?, assign.employees)", [$userid])
                                ->whereDate('assign.end_date', '>=', $today);
                        });
                });
        }
        // Search
        if ($request->search['value'] != null || $request->search['value'] != '') {
            $search = $request->search['value'];
            $query->where(function ($query) use ($search) {
                $query->orWhere(POLI_MAIN . '.unique_id', 'LIKE', '%' . $search . '%')
                    ->orWhere(COMP . '.company_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(LOC . '.location_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(UNT . '.unit_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(DEPT . '.department_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(POLI_MAIN . '.policy_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(POLI_TYP . '.policy_type', 'LIKE', '%' . $search . '%');
            });
            $query->orWhereDate(POLI_MAIN . '.created_at', DBdatetimeformat($search));
        }
        // Filters
        if ($request->has('cont_company') && $request->cont_company) {
            $query->where(POLI_MAIN . '.company_id', decryptId($request->cont_company));
        }
        if ($request->has('cont_location') && $request->cont_location) {
            $query->where(POLI_MAIN . '.location_id', decryptId($request->cont_location));
        }
        if ($request->has('cont_unit') && $request->cont_unit) {
            $query->where(POLI_MAIN . '.unit_id', decryptId($request->cont_unit));
        }
        if ($request->has('cont_dept') && $request->cont_dept) {
            $query->where(POLI_MAIN . '.department_id', decryptId($request->cont_dept));
        }
        //dashboard filters
        if ($request->has('dashboard_comp') && $request->dashboard_comp) {
            $query = $query->where(POLI_MAIN . '.company_id', decryptId($request->dashboard_comp));
        }
        if ($request->has('dashboard_loc') && $request->dashboard_loc) {
            $query = $query->where(POLI_MAIN . '.location_id', decryptId($request->dashboard_loc));
        }
        if ($request->has('dashboard_unit') && $request->dashboard_unit) {
            $query = $query->where(POLI_MAIN . '.unit_id', decryptId($request->dashboard_unit));
        }
        if ($request->has('dashboard_department') && $request->dashboard_department) {
            $query = $query->where(POLI_MAIN . '.department_id', decryptId($request->dashboard_department));
        }
        if ($request->has('dashboard_status') && $request->dashboard_status) {
            $query = $query->where(POLI_MAIN . '.operational_status', $request->dashboard_status);
        }
        if ($request->has('dashboard_month') && $request->dashboard_month) {

            $query->whereMonth(
                POLI_MAIN . '.created_at',
                (int)$request->dashboard_month
            );
        }
        if ($request->has('dashboard_start_date') && !empty($request->dashboard_start_date)) {
            $startDate = Carbon::parse($request->dashboard_start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(POLI_MAIN . '.created_at', '>=', $startDate);
        }

        if ($request->has('dashboard_end_date') && !empty($request->dashboard_end_date)) {
            $endDate = Carbon::parse($request->dashboard_end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(POLI_MAIN . '.created_at', '<=', $endDate);
        }

        $org_total_counts = $query->count();
        $query->orderBy(POLI_MAIN . '.id', 'DESC');
        if ($request->length != -1) {
            $query->offset($request->start)->limit($request->length);
        }
        $data = $query->get();
        foreach ($data as $row) {
            $row->status_text = getPolicyStatus($row->operational_status);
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
        $insert_array = array(
            'unique_id' => $request->unique_id,
            'company_id' => decryptId($request->cont_company),
            'location_id' => decryptId($request->cont_location),
            'unit_id' => decryptId($request->cont_unit),
            'department_id' => decryptId($request->cont_dept),
            'policy_name' => $request->policy_name,
            'category' => decryptId($request->category),
            'policy_type' => decryptId($request->policy_type),
            'policy_date' => $request->policy_date,
            'policy_des' => $request->policy_des,
            'newpolicy' => $request->newpolicy,
            'reported_by' => $request->reported_by,
            'reported_date' => DBdateformat($request->reported_date),
            'operational_status' => 1,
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
        return $this->where('id', $id)->update($update_data);
    }
    public function updates($id)
    {
        $request = request();
        $update_array = array(
            'company_id' => decryptId($request->cont_company),
            'location_id' => decryptId($request->cont_location),
            'unit_id' => decryptId($request->cont_unit),
            'department_id' => decryptId($request->cont_dept),
            'policy_name' => $request->policy_name,
            'category' => decryptId($request->category),
            'policy_type' => decryptId($request->policy_type),
            'policy_date' => $request->policy_date,
            'policy_des' => $request->policy_des,
            'newpolicy' => $request->newpolicy,
            'reported_by' => $request->reported_by,
            'reported_date' => DBdateformat($request->reported_date),
            'operational_status' => 1,
            'updated_by' => Auth::id()
        );
        return $this->where('id', $id)->update($update_array);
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
            POLI_MAIN . '.*',
            DB::raw("CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
            DB::raw("CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END AS location_name"),
            DB::raw("CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END AS unit_name"),
            DB::raw("CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END AS department_name"),
            DB::raw("CASE WHEN " . POLI_TYP . ".status = '0' THEN NULL ELSE " . POLI_TYP . ".policy_type END AS policy_type"),
        );
        $query = $query->leftJoin(COMP, POLI_MAIN . '.company_id', '=', COMP . '.id');
        $query = $query->leftJoin(LOC, POLI_MAIN . '.location_id', '=', LOC . '.id');
        $query = $query->leftJoin(DEPT, POLI_MAIN . '.department_id', '=', DEPT . '.id');
        $query = $query->leftJoin(UNT, POLI_MAIN . '.unit_id', '=', UNT . '.id');
        $query = $query->leftJoin(POLI_TYP, POLI_MAIN . '.policy_type', '=', POLI_TYP . '.id');
        $today = date('Y-m-d');
        // Permission-based filters
        if (in_array((int)$user_type, $PolicyPermission['approve'], true)) {

            // Approve → see all active
            $query->where(POLI_MAIN . '.status', '1');
        } elseif (in_array((int)$user_type, $PolicyPermission['view_supadmin'], true)) {

            $query->where(POLI_MAIN . '.status', '1');
        } elseif (in_array((int)$user_type, $PolicyPermission['view_ad'], true)) {

            $query->where(POLI_MAIN . '.status', '1')
                ->where(POLI_MAIN . '.company_id', $user_clid);
        } else {

            // Normal user → reported OR assigned
            $query->leftJoin(POLI_ASSIGN . ' as assign', 'assign.policy_name', '=', POLI_MAIN . '.id')
                ->where(POLI_MAIN . '.status', '1')
                ->where(function ($q) use ($userid, $today) {

                    $q->where(POLI_MAIN . '.reported_by', $userid)

                        ->orWhere(function ($sub) use ($userid, $today) {
                            $sub->whereRaw("FIND_IN_SET(?, assign.employees)", [$userid])
                                ->whereDate('assign.end_date', '>=', $today);
                        });
                });
        }
        // Search
        if (!empty($request->search)) {
            $search = $request->search;
            $query->where(function ($query) use ($search) {
                $query->orWhere(POLI_MAIN . '.unique_id', 'LIKE', '%' . $search . '%')
                    ->orWhere(COMP . '.company_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(LOC . '.location_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(UNT . '.unit_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(DEPT . '.department_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(POLI_MAIN . '.policy_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(POLI_TYP . '.policy_type', 'LIKE', '%' . $search . '%');
            });
            $query->orWhereDate(POLI_MAIN . '.created_at', DBdatetimeformat($search));
        }
        // Filters
        if ($request->has('cont_company') && $request->cont_company) {
            $query->where(POLI_MAIN . '.company_id', decryptId($request->cont_company));
        }
        if ($request->has('cont_location') && $request->cont_location) {
            $query->where(POLI_MAIN . '.location_id', decryptId($request->cont_location));
        }
        if ($request->has('cont_unit') && $request->cont_unit) {
            $query->where(POLI_MAIN . '.unit_id', decryptId($request->cont_unit));
        }
        if ($request->has('cont_dept') && $request->cont_dept) {
            $query->where(POLI_MAIN . '.department_id', decryptId($request->cont_dept));
        }
        //dashboard filters
        if ($request->has('dashboard_comp') && $request->dashboard_comp) {
            $query = $query->where(POLI_MAIN . '.company_id', decryptId($request->dashboard_comp));
        }
        if ($request->has('dashboard_loc') && $request->dashboard_loc) {
            $query = $query->where(POLI_MAIN . '.location_id', decryptId($request->dashboard_loc));
        }
        if ($request->has('dashboard_unit') && $request->dashboard_unit) {
            $query = $query->where(POLI_MAIN . '.unit_id', decryptId($request->dashboard_unit));
        }
        if ($request->has('dashboard_department') && $request->dashboard_department) {
            $query = $query->where(POLI_MAIN . '.department_id', decryptId($request->dashboard_department));
        }
        if ($request->has('dashboard_status') && $request->dashboard_status) {
            $query = $query->where(POLI_MAIN . '.operational_status', $request->dashboard_status);
        }
        if ($request->has('dashboard_month') && $request->dashboard_month) {

            $query->whereMonth(
                POLI_MAIN . '.created_at',
                (int)$request->dashboard_month
            );
        }
        if ($request->has('dashboard_start_date') && !empty($request->dashboard_start_date)) {
            $startDate = Carbon::parse($request->dashboard_start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(POLI_MAIN . '.created_at', '>=', $startDate);
        }

        if ($request->has('dashboard_end_date') && !empty($request->dashboard_end_date)) {
            $endDate = Carbon::parse($request->dashboard_end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(POLI_MAIN . '.created_at', '<=', $endDate);
        }

        $query->orderBy(POLI_MAIN . '.id', 'DESC');
        $data = $query->get();
        foreach ($data as $row) {
            $row->status_text = getPolicyStatus($row->operational_status);
        }
        return $data;
    }
    public function statusupdate()
    {
        $request = request();
        $id = $request->mainid;
        $isApprove = ($request->approve === 'Approve');
        $data = [
            'operational_status' => $isApprove ? 2 : 3,   // 2-approve, 3-reject
            'updated_by' => Auth::id()
        ];
        $this->where('id', $id)->update($data);
        return response()->json(['status' => 'success']);
    }

    public static function getPolicyCardStatus($company_id = null, $location_id = null, $unit_id = null, $department_id = null, $start_date = null, $end_date = null)
    {
        $query = self::query();
        if (!empty($company_id)) {
            $query->where(POLI_MAIN . '.company_id', decryptId($company_id));
        }

        if (!empty($location_id)) {
            $query->where(POLI_MAIN . '.location_id', decryptId($location_id));
        }

        if (!empty($unit_id)) {
            $query->where(POLI_MAIN . '.unit_id', decryptId($unit_id));
        }

        if (!empty($department_id)) {
            $query->where(POLI_MAIN . '.department_id', decryptId($department_id));
        }

        if (!empty($start_date)) {
            $startDate = Carbon::parse($start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(POLI_MAIN . '.created_at', '>=', $startDate);
        }

        if (!empty($end_date)) {
            $endDate = Carbon::parse($end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(POLI_MAIN . '.created_at', '<=', $endDate);
        }


        $baseQuery = (clone $query)
            ->where(POLI_MAIN . '.status', 1);

        $PolicyTotal = (clone $baseQuery)->count();
        $closingCount = (clone $baseQuery)
            ->where(POLI_MAIN . '.operational_status', 2)
            ->count();
        $closingPercentage = $PolicyTotal > 0
            ? round(($closingCount / $PolicyTotal) * 100, 2)
            : 0;
        return [
            'policy_total' => $PolicyTotal,
            'policy_closing_count' => $closingCount,
            'policy_closing_percentage' => $closingPercentage
        ];
    }

    public function getpolicymonthwise($company_id = null, $location_id = null, $unit_id = null, $department_id = null, $start_date = null, $end_date = null)
    {

        $query = self::query()
            ->where(POLI_MAIN . '.status', '!=', 0);

        if (!empty($company_id)) {
            $query->where(POLI_MAIN . '.company_id', decryptId($company_id));
        }

        if (!empty($location_id)) {
            $query->where(POLI_MAIN . '.location_id', decryptId($location_id));
        }

        if (!empty($unit_id)) {
            $query->where(POLI_MAIN . '.unit_id', decryptId($unit_id));
        }

        if (!empty($department_id)) {
            $query->where(POLI_MAIN . '.department_id', decryptId($department_id));
        }

        if (!empty($start_date)) {
            $startDate = Carbon::parse($start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(POLI_MAIN . '.created_at', '>=', $startDate);
        }

        if (!empty($end_date)) {
            $endDate = Carbon::parse($end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(POLI_MAIN . '.created_at', '<=', $endDate);
        }

        return $query->select(
            DB::raw('MONTH(' . POLI_MAIN . '.created_at) as month'),
            DB::raw('COUNT(*) as count')
        )
            ->groupBy(DB::raw('MONTH(' . POLI_MAIN . '.created_at)'))
            ->orderBy(DB::raw('MONTH(' . POLI_MAIN . '.created_at)'))
            ->get();
    }

    public function getPolicyStatusCount($company_id = null, $location_id = null, $unit_id = null, $department_id = null, $start_date = null, $end_date = null)
    {
        $query = self::query()
            ->where(POLI_MAIN . '.status', '!=', 0);

        // Filters

        if (!empty($company_id)) {
            $query->where(POLI_MAIN . '.company_id', decryptId($company_id));
        }

        if (!empty($location_id)) {
            $query->where(POLI_MAIN . '.location_id', decryptId($location_id));
        }

        if (!empty($unit_id)) {
            $query->where(POLI_MAIN . '.unit_id', decryptId($unit_id));
        }

        if (!empty($department_id)) {
            $query->where(POLI_MAIN . '.department_id', decryptId($department_id));
        }

        if (!empty($start_date)) {
            $startDate = Carbon::parse($start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(POLI_MAIN . '.created_at', '>=', $startDate);
        }

        if (!empty($end_date)) {
            $endDate = Carbon::parse($end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(POLI_MAIN . '.created_at', '<=', $endDate);
        }

        $results = $query
            ->select(
                POLI_MAIN . '.operational_status',
                DB::raw('COUNT(*) as total')
            )
            ->groupBy(POLI_MAIN . '.operational_status')
            ->pluck('total', 'operational_status')
            ->toArray();

        $statusList = [
            1 => 'Waiting For Approval',
            2 => 'Approved',
            3 => 'Rejected',
            4 => 'Expired',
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
        static::addGlobalScope(new TrashScope(POLI_MAIN));
    }
}
