<?php

namespace App\Models\Admin\Hira_management;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Hira_atar_flow extends Model
{
    use  HasFactory;
    protected $table = ATAR_FLOW_HIRA;
    protected $primaryKey = 'atar_auto_id';
   protected $fillable = [
    'fk_hira_id',
    'atar_id',
    'ATAR_TYPE_ID',
    'ATAR_LANG',
    'atar_reporter_type_id',
    'atar_reporter_id',
    'atar_reporter_desig_id',
    'atar_company_id',
    'atar_unit_id',
    'atar_location_id',
    'atar_department_id',
    'atar_report_datetime',
    'atar_recommended',
    'ATAR_USEE_WHAT_RECCO',
    'atar_hsse_type_id',
    'atar_hsse_id',
    'atar_hsse_descr',
    'atar_hsse_date',
    'atar_assign_unit_id',
    'atar_assign_hod_type_id',
    'atar_assign_hod_id',
    'atar_assign_hod_date',
    'atar_assign_hod_desc',
    'atar_assign_hsse_desc',
    'atar_reject_hsse_desc',
    'atar_main_hira_id',
    'atar_fk_risk_id',
    'ATAR_INSP_SUBCAT_ID',
    'atar_final_tar_date_time',
    'cron_sent_data',
    'cron_sent_times',
    'atar_app_status',
    'atar_status',
    'trash',
    'created_on',
    'updated_on',
];


    protected $attributes = [
        'atar_status' => '1',
        'trash' => 'NO',
    ];


    public function list()
    {
        $request = request();
        // dd($request);
        $user = Auth::user();
        $user_type = $user->role;
        $user_clid = $user->company_id;
        $search = '';
        $userid = $user->id;
        $Permission = PERMIS;
        $Hira_atar_status = Hira_atar_status;

        $query = $this->select(
            ATAR_FLOW_HIRA . '.atar_auto_id',
            ATAR_FLOW_HIRA . '.atar_id',
            ATAR_FLOW_HIRA . '.atar_company_id',
            ATAR_FLOW_HIRA . '.atar_location_id',
            ATAR_FLOW_HIRA . '.atar_unit_id',
            ATAR_FLOW_HIRA . '.atar_department_id',
            ATAR_FLOW_HIRA . '.atar_report_datetime',
            ATAR_FLOW_HIRA . '.atar_final_tar_date_time',
            ATAR_FLOW_HIRA . '.atar_app_status',
            ATAR_FLOW_HIRA . '.atar_assign_hod_date',
            ATAR_FLOW_HIRA . '.atar_hsse_date',
            DB::raw("CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
            DB::raw("CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END AS location_name"),
            DB::raw("CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END AS unit_name"),
            DB::raw("CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END AS department_name"),
            DB::raw("CASE WHEN " . MAS_EMP .".status = '0' THEN NULL ELSE " . MAS_EMP .".emp_name END AS responsibe_person_name"),
        );

        $query = $query->leftJoin(COMP, ATAR_FLOW_HIRA . '.atar_company_id', '=', COMP . '.id');
        $query = $query->leftJoin(LOC, ATAR_FLOW_HIRA . '.atar_location_id', '=', LOC . '.id');
        $query = $query->leftJoin(DEPT, ATAR_FLOW_HIRA . '.atar_department_id', '=', DEPT . '.id');
        $query = $query->leftJoin(UNT, ATAR_FLOW_HIRA . '.atar_unit_id', '=', UNT . '.id');
        $query = $query->leftJoin(MAS_EMP, ATAR_FLOW_HIRA . '.atar_assign_hod_id', '=', MAS_EMP . '.user_id');


        // Permission-based filters
          if (in_array($user_type, $Permission['view_supadmin'])) {
            $query->where(ATAR_FLOW_HIRA . '.atar_status', '1');
        } elseif (in_array($user_type, $Permission['view_ad'])) {
            $query->where(ATAR_FLOW_HIRA . '.atar_status', '1');
            $query->where(ATAR_FLOW_HIRA . '.atar_company_id', $user_clid);
        } elseif (in_array($user_type, $Permission['reviewer'])) {
            $query->where(ATAR_FLOW_HIRA . '.atar_status', '1');
            $query->where(ATAR_FLOW_HIRA . '.atar_company_id', $user_clid);
        } elseif (in_array($user_type, $Permission['verifier'])) {
            $query->where(ATAR_FLOW_HIRA . '.atar_status', '1');
            $query->where(ATAR_FLOW_HIRA . '.atar_company_id', $user_clid);
        } else {
                     $query->where(ATAR_FLOW_HIRA . '.atar_status', '1')
                           ->where(function ($q) use ($userid) {
                            $q->where(ATAR_FLOW_HIRA . '.atar_reporter_id', $userid)
                            ->orWhere(ATAR_FLOW_HIRA . '.atar_assign_hod_id', $userid);
           });
        }

        // Search
        if (!empty($request->search['value'])) {
            $search = $request->search['value'];
            $query->where(function ($query) use ($search) {
                $query->orWhere(ATAR_FLOW_HIRA . '.atar_id', 'LIKE', '%' . $search . '%')
                    ->orWhere(COMP . '.company_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(LOC . '.location_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(UNT . '.unit_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(DEPT . '.department_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(MAS_EMP . '.emp_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(ATAR_FLOW_HIRA . '.atar_report_datetime', DBdateformat($search))
                    ->orWhereDate(ATAR_FLOW_HIRA . '.created_at', DBdatetimeformat($search));

            });
        }


        // Filters

        if ($request->has('cont_company') && $request->cont_company) {
            $query->where(ATAR_FLOW_HIRA . '.atar_company_id', decryptId($request->cont_company));
        }

        if ($request->has('cont_location') && $request->cont_location) {
            $query->where(ATAR_FLOW_HIRA . '.atar_location_id', decryptId($request->cont_location));
        }
        if ($request->has('cont_unit') && $request->cont_unit) {
            $query->where(ATAR_FLOW_HIRA . '.atar_unit_id', decryptId($request->cont_unit));
        }
        if ($request->has('cont_dept') && $request->cont_dept) {
            $query->where(ATAR_FLOW_HIRA . '.atar_department_id', decryptId($request->cont_dept));
        }
        if ($request->has('fk_project_id') && $request->fk_project_id) {
            $query->where(ATAR_FLOW_HIRA . '.fk_project_id', decryptId($request->fk_project_id));
        }
        if ($request->has('hira_assigner_id') && $request->hira_assigner_id) {
            $query->where(ATAR_FLOW_HIRA . '.atar_assign_hod_id', decryptId($request->hira_assigner_id));
        }


        // Date filters
        if ($request->has('start_date') && !empty($request->start_date)) {
            $startDate = Carbon::parse($request->start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(ATAR_FLOW_HIRA . '.created_at', '>=', $startDate);
        }

        if ($request->has('end_date') && !empty($request->end_date)) {
            $endDate = Carbon::parse($request->end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(ATAR_FLOW_HIRA . '.created_at', '<=', $endDate);
        }

        // Status filters
        if ($request->has('atar_app_status') && ($request->atar_app_status || $request->atar_app_status == '0')) {
            $query->where(ATAR_FLOW_HIRA . '.atar_app_status', decryptId($request->atar_app_status));
        }



        //  Dashboard Filter
        if ($request->has('dashboard_comp') && $request->dashboard_comp) {
            $query = $query->where(ATAR_FLOW_HIRA .'.atar_company_id', decryptId($request->dashboard_comp));
        }
         if ($request->has('dashboard_loc') && $request->dashboard_loc) {
            $query = $query->where(ATAR_FLOW_HIRA .'.atar_location_id', decryptId($request->dashboard_loc));
        }
        if ($request->has('dashboard_unit') && $request->dashboard_unit) {
            $query = $query->where(ATAR_FLOW_HIRA .'.atar_unit_id', decryptId($request->dashboard_unit));
        }

        if ($request->has('dashboard_department') && $request->dashboard_department) {
            $query = $query->where(ATAR_FLOW_HIRA .'.atar_department_id', decryptId($request->dashboard_department));
        }

        if ($request->has('dashboard_status') && $request->dashboard_status) {
            $query = $query->where(ATAR_FLOW_HIRA .'.atar_app_status', $request->dashboard_status);
        }

         if ($request->has('dashboard_month') && $request->dashboard_month) {

            $query->whereMonth(
                ATAR_FLOW_HIRA . '.created_at',
                (int)$request->dashboard_month
            );
        }
        if ($request->has('dashboard_start_date') && !empty($request->dashboard_start_date)) {
            $startDate = Carbon::parse( $request->dashboard_start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(ATAR_FLOW_HIRA . '.created_at', '>=', $startDate);
        }

        if ($request->has('dashboard_end_date') && !empty($request->dashboard_end_date)) {
            $endDate = Carbon::parse( $request->dashboard_end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(ATAR_FLOW_HIRA . '.created_at', '<=', $endDate);
        }


        $org_total_counts = $query->count();

        $query->orderBy(ATAR_FLOW_HIRA . '.atar_auto_id', 'DESC');
        if ($request->length != -1) {
            $query->offset($request->start)->limit($request->length);
        }

        $data = $query->get();

        foreach ($data as $row) {
            $row->status_text = $Hira_atar_status[$row->atar_app_status];
        }
        return [
            'data' => $data,
            'total_records' => $org_total_counts,
            'filter_records' => $org_total_counts,
        ];
    }



    public function exportdata()
    {
          $request = request();
        // dd($request);
        $user = Auth::user();
        $user_type = $user->role;
        $user_clid = $user->company_id;
        $search = '';
        $userid = $user->id;
        $Permission = PERMIS;
        $Hira_atar_status = Hira_atar_status;

        $query = $this->select(
            ATAR_FLOW_HIRA . '.atar_auto_id',
            ATAR_FLOW_HIRA . '.atar_id',
            ATAR_FLOW_HIRA . '.atar_company_id',
            ATAR_FLOW_HIRA . '.atar_location_id',
            ATAR_FLOW_HIRA . '.atar_unit_id',
            ATAR_FLOW_HIRA . '.atar_department_id',
            ATAR_FLOW_HIRA . '.atar_report_datetime',
            ATAR_FLOW_HIRA . '.atar_final_tar_date_time',
            ATAR_FLOW_HIRA . '.atar_app_status',
            ATAR_FLOW_HIRA . '.atar_assign_hod_id',
            ATAR_FLOW_HIRA . '.atar_assign_hod_date',
            DB::raw("CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
            DB::raw("CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END AS location_name"),
            DB::raw("CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END AS unit_name"),
            DB::raw("CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END AS department_name"),
            DB::raw("CASE WHEN " . MAS_EMP .".status = '0' THEN NULL ELSE " . MAS_EMP .".emp_name END AS responsibe_person_name"),
        );

        $query = $query->leftJoin(COMP, ATAR_FLOW_HIRA . '.atar_company_id', '=', COMP . '.id');
        $query = $query->leftJoin(LOC, ATAR_FLOW_HIRA . '.atar_location_id', '=', LOC . '.id');
        $query = $query->leftJoin(DEPT, ATAR_FLOW_HIRA . '.atar_department_id', '=', DEPT . '.id');
        $query = $query->leftJoin(UNT, ATAR_FLOW_HIRA . '.atar_unit_id', '=', UNT . '.id');
        $query = $query->leftJoin(MAS_EMP, ATAR_FLOW_HIRA . '.atar_assign_hod_id', '=', MAS_EMP . '.user_id');


        // Permission-based filters
        if (in_array($user_type, $Permission['view_supadmin'])) {
            $query->where(ATAR_FLOW_HIRA . '.atar_status', '1');
        } elseif (in_array($user_type, $Permission['view_ad'])) {
            $query->where(ATAR_FLOW_HIRA . '.atar_status', '1');
            $query->where(ATAR_FLOW_HIRA . '.fk_company_id', $user_clid);
        } elseif (in_array($user_type, $Permission['reviewer'])) {
            $query->where(ATAR_FLOW_HIRA . '.atar_status', '1');
            $query->where(ATAR_FLOW_HIRA . '.fk_company_id', $user_clid);
        } elseif (in_array($user_type, $Permission['verifier'])) {
            $query->where(ATAR_FLOW_HIRA . '.atar_status', '1');
            $query->where(ATAR_FLOW_HIRA . '.fk_company_id', $user_clid);
        } else {
          $query->where(ATAR_FLOW_HIRA . '.atar_status', '1')
                ->where(function ($q) use ($userid) {
                    $q->where(ATAR_FLOW_HIRA . '.atar_reporter_id', $userid)
                        ->orWhere(ATAR_FLOW_HIRA . '.atar_assign_hod_id', $userid);
           });

        }

        // Search
        if (!empty($request->search)) {
                $search = $request->search;
                $query->where(function ($query) use ($search) {
                $query->orWhere(ATAR_FLOW_HIRA . '.atar_id', 'LIKE', '%' . $search . '%')
                    ->orWhere(COMP . '.company_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(LOC . '.location_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(UNT . '.unit_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(MAS_EMP . '.emp_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(DEPT . '.department_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(ATAR_FLOW_HIRA . '.atar_report_datetime', DBdateformat($search))
                    ->orWhereDate(ATAR_FLOW_HIRA . '.created_at', DBdatetimeformat($search));

            });
        }


        // Filters

        if ($request->has('cont_company') && $request->cont_company) {
            $query->where(ATAR_FLOW_HIRA . '.atar_company_id', decryptId($request->cont_company));
        }

        if ($request->has('cont_location') && $request->cont_location) {
            $query->where(ATAR_FLOW_HIRA . '.atar_location_id', decryptId($request->cont_location));
        }
        if ($request->has('cont_unit') && $request->cont_unit) {
            $query->where(ATAR_FLOW_HIRA . '.atar_unit_id', decryptId($request->cont_unit));
        }
        if ($request->has('cont_dept') && $request->cont_dept) {
            $query->where(ATAR_FLOW_HIRA . '.atar_department_id', decryptId($request->cont_dept));
        }

        if ($request->has('hira_assigner_id') && $request->hira_assigner_id) {
            $query->where(ATAR_FLOW_HIRA . '.atar_assign_hod_id', decryptId($request->hira_assigner_id));
        }


        // Date filters
        if ($request->has('start_date') && !empty($request->start_date)) {
            $startDate = Carbon::parse($request->start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(ATAR_FLOW_HIRA . '.created_at', '>=', $startDate);
        }

        if ($request->has('end_date') && !empty($request->end_date)) {
            $endDate = Carbon::parse($request->end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(ATAR_FLOW_HIRA . '.created_at', '<=', $endDate);
        }

        // Status filters
        if ($request->has('atar_app_status') && ($request->atar_app_status || $request->atar_app_status == '0')) {
            $query->where(ATAR_FLOW_HIRA . '.atar_app_status', decryptId($request->atar_app_status));        }


        //  Dashboard Filter
        if ($request->has('dashboard_comp') && $request->dashboard_comp) {
            $query = $query->where(ATAR_FLOW_HIRA .'.atar_company_id', decryptId($request->dashboard_comp));
        }
         if ($request->has('dashboard_loc') && $request->dashboard_loc) {
            $query = $query->where(ATAR_FLOW_HIRA .'.atar_location_id', decryptId($request->dashboard_loc));
        }
        if ($request->has('dashboard_unit') && $request->dashboard_unit) {
            $query = $query->where(ATAR_FLOW_HIRA .'.atar_unit_id', decryptId($request->dashboard_unit));
        }

        if ($request->has('dashboard_department') && $request->dashboard_department) {
            $query = $query->where(ATAR_FLOW_HIRA .'.atar_department_id', decryptId($request->dashboard_department));
        }

        if ($request->has('dashboard_status') && $request->dashboard_status) {
            $query = $query->where(ATAR_FLOW_HIRA .'.atar_app_status', $request->dashboard_status);
        }

          if ($request->has('dashboard_month') && $request->dashboard_month) {

            $query->whereMonth(
                ATAR_FLOW_HIRA . '.created_at',
                (int)$request->dashboard_month
            );
        }
        if ($request->has('dashboard_start_date') && !empty($request->dashboard_start_date)) {
            $startDate = Carbon::parse($request->dashboard_start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(ATAR_FLOW_HIRA . '.created_at', '>=', $startDate);
        }

        if ($request->has('dashboard_end_date') && !empty($request->dashboard_end_date)) {
            $endDate = Carbon::parse( $request->dashboard_end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(ATAR_FLOW_HIRA . '.created_at', '<=', $endDate);
        }




        $org_total_counts = $query->count();

        $query->orderBy(ATAR_FLOW_HIRA . '.atar_auto_id', 'DESC');

        $data = $query->get();

        //  dd(last_query());
        return $data;
    }





    public function deleterecord($id)
    {
        $update_data = array(
            'atar_status' => '0',
            'trash' => 'YES',
        );
        return $this->where('atar_auto_id', $id)->update($update_data);
    }



 public function hirastatus($id)
 {
    $request = request();
    // dd(   $request );
    $user_id = Auth::id();
    $atar_hsse_type_id = getUserRoleId($user_id)[0] ?? null;
    $atar_hsse_id      = $user_id;
    $unitDatasId       = $request->atar_assign_unit_id;
    $hodDatasGroupId   = getUserRoleId($unitDatasId)[0] ?? null;
    $givenDate = !empty($request->atar_hsse_date)
        ? date("Y-m-d", strtotime($request->atar_hsse_date))
        : null;

    $currenttime = date("H:i:s");

    $finalTargetDateTime = null; // default

    if (!empty($givenDate)) {

        $timestamp1 = strtotime($givenDate);
        $timestamp2 = strtotime(date("Y-m-d"));

        if ($timestamp1 === $timestamp2) {
            $finalTargetDateTime = $givenDate . " 23:59:00";
        } else {
            $finalTargetDateTime = $givenDate . " " . $currenttime;
        }
    }

    $id=$request->atar_auto_id;
    $cronSentData    = DB::table(ATAR_FLOW_HIRA)->select('cron_sent_times')->where('atar_auto_id', $id)->first();
    $cron_sent_times = $cronSentData?->cron_sent_times ?? 0;

    if ($cron_sent_times < cronTo_PlantHead_Escalation_Times) {
        $sentCnt = $cron_sent_times + 1;
    } else {
        $sentCnt = $cron_sent_times;
    }

    if ($sentCnt == 1) {
        $stat = $request->atar_app_statusS;
    } else {
        $stat = '4';
    }

    $update_array = array(
        'atar_hsse_type_id'         => $atar_hsse_type_id ?? null,
        'atar_hsse_id'              => $atar_hsse_id ?? null,
        'atar_hsse_descr'           => $request->assigner_desc ?? null,
        'atar_hsse_date'            => $request->atar_assigner_target_date ? DBdateformat($request->atar_assigner_target_date) : null,
        'atar_app_status'           => $stat ?? null,
        'atar_assign_hod_type_id'   => $hodDatasGroupId ?? null,
        'atar_assign_hod_id'        => $unitDatasId ?? null,
        'atar_assign_unit_id'       => $unitDatasId ?? null,
        'atar_final_tar_date_time' => $finalTargetDateTime ?? null,
        'updated_by'                => Auth::id()
    );

        return $this->where('atar_auto_id', $id)->update($update_array);
    }
    public function hiraaction($id)
    {
        $request = request();
        $cronDate = todayDbdate();
            $update_array = array(
                'atar_assign_hod_date' => $cronDate,
                'atar_app_status' => 5,
                'atar_assign_hod_desc' =>$request->atar_assigner_desc,
                'updated_by' => Auth::id()
            );

        return $this->where('atar_auto_id', $id)->update($update_array);
    }


    public function hirafinalapprove($id)
    {
        $request = request();
        if($request->approve == "Approve")
        {
            $update_array = array(
                'atar_app_status' => 3,
                'atar_assign_hsse_desc' =>$request->atar_assign_hsse_desc,
                'updated_by' => Auth::id()
            );
        }
        elseif($request->reject == "Reject")
        {
            $update_array = array(
                'atar_app_status' => 7,
                'atar_assign_hsse_desc' =>$request->atar_assign_hsse_desc,
                'updated_by' => Auth::id()
            );
        }
         $createdRecord = $this->where('atar_auto_id', $id)->update($update_array);
        return $createdRecord;
    }


        // Dashboard


     public static function getHiraAtarCardStatus($company_id = null, $location_id = null, $unit_id = null, $department_id = null,$start_date=null,$end_date=null)
    {

        $query = self::query();
        if (!empty($company_id)) {
            $query->where(ATAR_FLOW_HIRA . '.atar_company_id', decryptId($company_id));
        }

        if (!empty($location_id)) {
            $query->where(ATAR_FLOW_HIRA . '.atar_location_id', decryptId($location_id));
        }

        if (!empty($unit_id)) {
            $query->where(ATAR_FLOW_HIRA . '.atar_unit_id', decryptId($unit_id));
        }
        if (!empty($department_id)) {
            $query->where(ATAR_FLOW_HIRA . '.atar_department_id', decryptId($department_id));
        }

        if (!empty($start_date)) {
            $startDate = Carbon::parse($start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(ATAR_FLOW_HIRA . '.created_at', '>=', $startDate);
        }

        if (!empty($end_date)) {
            $endDate = Carbon::parse($end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(ATAR_FLOW_HIRA . '.created_at', '<=', $endDate);
        }

        $baseQuery = (clone $query)
            ->where(ATAR_FLOW_HIRA . '.atar_status', 1);

        $hiraTotal = (clone $baseQuery)->count();
        $closingCount = (clone $baseQuery)
            ->whereIn(ATAR_FLOW_HIRA . '.atar_app_status', [3, 9])
            ->count();
        $closingPercentage = $hiraTotal > 0
            ? round(($closingCount / $hiraTotal) * 100, 2)
            : 0;
        return [
            'hira_atar_total' => $hiraTotal,
            'hira_atar_closing_count' => $closingCount,
            'hira_atar_closing_percentage' => $closingPercentage
        ];

    }




       public function getatarmonthwise( $company_id = null, $location_id = null,$unit_id = null,  $department_id = null,$fk_project_id = null,$start_date= null,$end_date= null) {

        $currentYear = Carbon::now()->year;

        $query = self::query()
            ->whereYear(ATAR_FLOW_HIRA . '.created_at', $currentYear)
            ->where(ATAR_FLOW_HIRA . '.atar_status', '!=', 0);

        if (!empty($company_id)) {
            $query->where(ATAR_FLOW_HIRA . '.atar_company_id', decryptId($company_id));
        }

        if (!empty($location_id)) {
            $query->where(ATAR_FLOW_HIRA . '.atar_location_id', decryptId($location_id));
        }

        if (!empty($unit_id)) {
            $query->where(ATAR_FLOW_HIRA . '.atar_unit_id', decryptId($unit_id));
        }
        if (!empty($department_id)) {
            $query->where(ATAR_FLOW_HIRA . '.atar_department_id', decryptId($department_id));
        }

        if (!empty($start_date)) {
            $startDate = Carbon::parse($start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(ATAR_FLOW_HIRA . '.created_at', '>=', $startDate);
        }

        if (!empty($end_date)) {
            $endDate = Carbon::parse($end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(ATAR_FLOW_HIRA . '.created_at', '<=', $endDate);
        }
        return $query->select(
        DB::raw('MONTH(' . ATAR_FLOW_HIRA . '.created_at) as month'),
        DB::raw('COUNT(*) as count')
        )
        ->groupBy(DB::raw('MONTH(' . ATAR_FLOW_HIRA . '.created_at)'))
        ->orderBy(DB::raw('MONTH(' . ATAR_FLOW_HIRA . '.created_at)'))
        ->get();
    }


     public function AtarStatusCount($company_id = null, $location_id = null,$unit_id = null,  $department_id = null,$fk_project_id = null,$start_date= null,$end_date= null)
        {
            $query = self::query()
                ->where(ATAR_FLOW_HIRA . '.atar_status', 1);

            // Filters

            if (!empty($company_id)) {
                $query->where(ATAR_FLOW_HIRA . '.atar_company_id', decryptId($company_id));
            }

            if (!empty($location_id)) {
                $query->where(ATAR_FLOW_HIRA . '.atar_location_id', decryptId($location_id));
            }

            if (!empty($unit_id)) {
                $query->where(ATAR_FLOW_HIRA . '.atar_unit_id', decryptId($unit_id));
            }
            if (!empty($department_id)) {
                $query->where(ATAR_FLOW_HIRA . '.atar_department_id', decryptId($department_id));
            }

            if (!empty($start_date)) {
                $startDate = Carbon::parse($start_date)
                    ->startOfDay()
                    ->format('Y-m-d H:i:s');

                $query->where(ATAR_FLOW_HIRA . '.created_at', '>=', $startDate);
            }

            if (!empty($end_date)) {
                $endDate = Carbon::parse($end_date)
                    ->endOfDay()
                    ->format('Y-m-d H:i:s');

                $query->where(ATAR_FLOW_HIRA . '.created_at', '<=', $endDate);
            }
            $results = $query
                ->select(
                    ATAR_FLOW_HIRA . '.atar_app_status',
                    DB::raw('COUNT(*) as total')
                )
                ->groupBy(ATAR_FLOW_HIRA . '.atar_app_status')
                ->pluck('total', 'atar_app_status')
                ->toArray();

            return [
                [
                    'status' => 'Pending',
                    'count'  => $results[1] ?? 0
                ],
                [
                    'status' => 'Irrelevant',
                    'count'  => $results[2] ?? 0
                ],
                [
                    'status' => 'Approved & Closed',
                    'count'  => $results[3] ?? 0
                ],
                [
                    'status' => 'CA Pending',
                    'count'  => $results[4] ?? 0
                ],
                [
                    'status' => 'Waiting For Approval',
                    'count'  => $results[5] ?? 0
                ],
                [
                    'status' => 'Rejected',
                    'count'  => $results[7] ?? 0
                ],
                [
                    'status' => 'Overdue',
                    'count'  => $results[8] ?? 0
                ],
                [
                    'status' => 'Closed',
                    'count'  => $results[9] ?? 0
                ],
            ];
        }


 public function cronstatus($taskDetails)
    {
        $currentDate = todayDbdate();
        $caid = $taskDetails['atar_auto_id'];
        $status_log = [
            "audit_app_status" => '8',
            'cron_sent_data' => $currentDate,
            'updated_by' => Auth::id()
        ];
        return $this->where('nc_id', $caid)->update($status_log);
    }


    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(ATAR_FLOW_HIRA));
    }
}
