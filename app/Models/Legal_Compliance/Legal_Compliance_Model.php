<?php

namespace App\Models\Legal_Compliance;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Legal_Compliance_Model extends Model
{
    use  HasFactory;
    protected $table = LEG_MAIN_FLOW;
    protected $primaryKey = 'atar_auto_id';
    protected $fillable = [
        'atar_id',
        'atar_reporter_type_id',
        'atar_reporter_id',
        'atar_reporter_desg_id',
        'atar_comp_id',
        'atar_loc_id',
        'atar_spec_loc_id',
        'atar_dept_id',
        'atar_report_datetime',
        'next_report_date',
        'cron_create_from_id',
        'cron_send',
        'atar_proj_name',
        'atar_proj_id',
        'atar_hsse_date',
        'atar_hsse_type_id',
        'atar_hsse_id',
        'atar_hsse_type_desc',
        'atar_hsse_desc',
        'atar_imp_id',
        'atar_pro_dh_id',
        'atar_imp_desc',
        'atar_assign_unit_id',
        'atar_assign_hod_type_id',
        'atar_assign_hod_id',
        'atar_assign_hod_desc',
        'atar_assign_hod_date',
        'approval_status',
        'mul_dep',
        'mul_emp',
        'atar_assign_target_date',
        'atar_set_gl_date_time',
        'cron_sent_status',
        'atar_app_status',
        'cron_sent_times',
        'cron_sent_data',
        'atar_status',
        'created_at',
        'updated_at',
        'updated_by',
        'trash',
    ];

    protected $attributes = [
        'atar_status' => '1',
    ];

    public function list()
    {
        $request = request();
        // dd( $request);
        $user = Auth::user();
        $user_type = $user->role;
        $user_clid = $user->company_id;
        $search = '';
        $userid =   $user->id;
        $Permission = PERMIS;
        $query = $this->select(
            LEG_MAIN_FLOW . '.*',
            DB::raw("CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
            DB::raw("CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END AS location_name"),
            DB::raw("CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END AS unit_name"),
            DB::raw("CASE WHEN " . DEPT .".status = '0' THEN NULL ELSE " . DEPT .".department_name END AS department_name"),
            DB::raw("CASE WHEN " . MAS_EMP .".status = '0' THEN NULL ELSE " . MAS_EMP .".emp_name END AS reported_person_name"),
            DB::raw("CASE WHEN " . LEG_TYP_MAS . " .haz_type_status = '0' THEN NULL ELSE " . LEG_TYP_MAS . ".haz_type_name END AS legal_compliance_typename"),
        );
        // Joins
        $query->leftJoin(COMP, LEG_MAIN_FLOW . '.atar_comp_id', '=', COMP . '.id');
        $query->leftJoin(LOC, LEG_MAIN_FLOW . '.atar_spec_loc_id', '=', LOC . '.id');
        $query->leftJoin(DEPT, LEG_MAIN_FLOW . '.atar_dept_id', '=', DEPT . '.id');
        $query->leftJoin(UNT, LEG_MAIN_FLOW . '.atar_loc_id', '=', UNT . '.id');
        $query->leftJoin(MAS_EMP, LEG_MAIN_FLOW . '.atar_assign_hod_id', '=', MAS_EMP . '.user_id');
        $query->leftJoin(LEG_TYP_MAS, LEG_MAIN_FLOW . '.atar_imp_id', '=', LEG_TYP_MAS .'.haz_type_auto_id');

        // User type-based filtering
        if (in_array($user_type, $Permission['view_supadmin'])) {
            $query->where(LEG_MAIN_FLOW . '.atar_status', '1');
        } elseif (in_array($user_type, $Permission['view_ad'])) {
            $query->where(LEG_MAIN_FLOW . '.atar_status', '1');
        }elseif (in_array($user_type, $Permission['dept_head'])) {
            $query->where(LEG_MAIN_FLOW . '.atar_status', '1')
            ->where(LEG_MAIN_FLOW . '.atar_assign_hod_id', $userid);
        }elseif (in_array($user_type, $Permission['plant_head'])) {
            $query->where(LEG_MAIN_FLOW . '.atar_status', '1')
            ->where(LEG_MAIN_FLOW . '.atar_comp_id', $user_clid);
        } else {
            $query->where(LEG_MAIN_FLOW . '.atar_status', '1')
                ->where(LEG_MAIN_FLOW . '.atar_reporter_id', $userid);
        }

        // Search filter
         if (!empty($request->search['value'])) {

            $search = trim($request->search['value']);

            $query->where(function ($query) use ($search) {
                $query->orWhere(LEG_MAIN_FLOW . '.atar_id', 'LIKE', "%$search%")
                    ->orWhere(COMP . '.company_name', 'LIKE', "%$search%")
                    ->orWhere(LOC . '.location_name', 'LIKE', "%$search%")
                    ->orWhere(UNT . '.unit_name', 'LIKE', "%$search%")
                    ->orWhere(DEPT . '.department_name', 'LIKE', "%$search%")
                    ->orWhere(MAS_EMP . '.emp_name', 'LIKE', "%{$search}%")
                    ->orWhere(LEG_TYP_MAS . '.haz_type_name', 'LIKE', "%{$search}%")
                    ->orWhere(LEG_MAIN_FLOW . '.atar_proj_name', 'LIKE', "%{$search}%")
                    ->orWhere(LEG_MAIN_FLOW . '.atar_hsse_date', DBdateformat($search))
                    ->orWhere(LEG_MAIN_FLOW . '.atar_report_datetime','LIKE','%' . DBdatetimeformat($search) . '%' );

            });
        }
        if ($request->has('cont_company') && $request->cont_company) {
            $query->where(LEG_MAIN_FLOW . '.atar_comp_id', decryptId($request->cont_company));
        }
        if ($request->has('cont_unit') && $request->cont_unit) {
            $query->where(LEG_MAIN_FLOW . '.atar_loc_id', decryptId($request->cont_unit));
        }
        if ($request->has('cont_location') && $request->cont_location) {
            $query->where(LEG_MAIN_FLOW . '.atar_spec_loc_id', decryptId($request->cont_location));
        }
        if ($request->has('cont_dept') && $request->cont_dept) {
            $query->where(LEG_MAIN_FLOW . '.atar_dept_id', decryptId($request->cont_dept));
        }
        if ($request->has('cont_resp') && $request->cont_resp) {
            // dd($request->cont_resp);
            $query->where(LEG_MAIN_FLOW . '.atar_assign_hod_id', decryptId($request->cont_resp));
        }
        if ($request->has('atar_hsse_id') && $request->atar_hsse_id) {
            $query->where(LEG_MAIN_FLOW . '.atar_hsse_id', decryptId($request->atar_hsse_id));
        }
        if ($request->has('atar_hsse_type_id') && $request->atar_hsse_type_id) {
            $query->where(LEG_MAIN_FLOW . '.atar_hsse_type_id', decryptId($request->atar_hsse_type_id));
        }

        // Date filter

        if ($request->has('start_date') && !empty($request->start_date)) {
            $startDate = Carbon::parse( $request->start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(LEG_MAIN_FLOW . '.created_at', '>=', $startDate);
        }

        if ($request->has('end_date') && !empty($request->end_date)) {
            $endDate = Carbon::parse( $request->end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(LEG_MAIN_FLOW . '.created_at', '<=', $endDate);

        }

        // Application Status
        if ($request->has('atar_app_status') && ($request->atar_app_status || $request->atar_app_status == '0')) {
            $query->where(LEG_MAIN_FLOW . '.atar_app_status', $request->atar_app_status);
        }

        // Closed Status
        if ($request->has('main_status') && ($request->main_status || $request->main_status == '0')) {
            $query->where(LEG_MAIN_FLOW . '.cron_sent_status', $request->main_status);
        }
        //dashboard Filters
        if ($request->has('dashboard_comp') && $request->dashboard_comp) {
            $query = $query->where(LEG_MAIN_FLOW .'.atar_comp_id', decryptId($request->dashboard_comp));
        }
        if ($request->has('dashboard_loc') && $request->dashboard_loc) {
            $query = $query->where(LEG_MAIN_FLOW .'.atar_spec_loc_id', decryptId($request->dashboard_loc));
        }
         if ($request->has('dashboard_unit') && $request->dashboard_unit) {
            $query = $query->where(LEG_MAIN_FLOW .'.atar_loc_id', decryptId($request->dashboard_unit));
        }
        if ($request->has('dashboard_department') && $request->dashboard_department) {
            $query = $query->where(LEG_MAIN_FLOW .'.atar_dept_id', decryptId($request->dashboard_department));
        }
        if ($request->has('dashboard_status') && ($request->dashboard_status || $request->dashboard_status == '0')) {
            $query = $query->where(LEG_MAIN_FLOW .'.atar_app_status', $request->dashboard_status);
        }
        if ($request->has('dashboard_month') && $request->dashboard_month) {

            $query->whereMonth(
                LEG_MAIN_FLOW . '.created_at',
                (int)$request->dashboard_month
            );
        }
        if ($request->has('dashboard_start_date') && !empty($request->dashboard_start_date)) {
            $startDate = Carbon::parse( $request->dashboard_start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(LEG_MAIN_FLOW . '.created_at', '>=', $startDate);
        }

        if ($request->has('dashboard_end_date') && !empty($request->dashboard_end_date)) {
            $endDate = Carbon::parse( $request->dashboard_end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(LEG_MAIN_FLOW . '.created_at', '<=', $endDate);
        }

        $org_total_counts = $query->count();

        // Order and Pagination
        $query->orderBy('atar_auto_id', 'DESC');
        if ($request->length != -1) {
            $query->offset($request->start)->limit($request->length);
        }

        $data = $query->get();
        foreach ($data as $row) {
            $row->status_text = getAtarStatus($row->atar_app_status);
        }

        $datas = array(
            'data' => $data,
            'total_records' => $org_total_counts,
            'filter_records' => $org_total_counts,
        );
        return $datas;
    }


    public function deleterecord($id)
    {
        $update_data = array(
            'atar_status' => '0',
            'trash' => 'YES',
        );
        return $this->where('atar_auto_id', $id)->update($update_data);
    }
        public function store()
        {
        $request = request();
        $projNameThreeLetters = 'LEGAL';
        $areaShortName = getLocationname(decryptId($request->cont_location));
        $areaShortTwoLetters = strtoupper(substr($areaShortName, 0, 2));
        $building_block_dirName = getUnitname(decryptId($request->cont_unit));
        $build_block_dirFirstLetter = strtoupper(substr($building_block_dirName, 0, 1));
        $lastId = $this->max('atar_auto_id');
        $newId = $lastId ? $lastId + 1 : 1;
        $formattedId = str_pad($newId, 4, 0, STR_PAD_LEFT);
        $uniqueatarNumber = $projNameThreeLetters . $areaShortTwoLetters . $build_block_dirFirstLetter . $formattedId;
        $freq_id=$request->legal_comp_freq;
        $date_time=$request->atar_report_datetime;
        $atar_report_datetime = Carbon::parse($date_time)->format('Y-m-d H:i:s');
        $next_report_date = Carbon::parse($atar_report_datetime); // Ensure it's a Carbon instance

        switch ($freq_id) {
            case 1: // Monthly
                $next_report_date->addMonth();
                break;
            case 2: // Half Yearly
                $next_report_date->addMonths(6);
                break;
            case 3: // Bi-monthly
                $next_report_date->addMonths(2);
                break;
            case 4: // Yearly
                $next_report_date->addYear();
                break;
            case 5: // Quarterly
                $next_report_date->addMonths(4);
                break;
            case 6: // Weekly
                $next_report_date->addWeek();
                break;
            case 7: // Bi-Yearly
                $next_report_date->addYears(2);
                break;
            case 8: // 5 Years
                $next_report_date->addYears(5);
                break;
            case 9: // Daily
                $next_report_date->addDay();
                break;
        }

        $next_report_date = $next_report_date->format('Y-m-d');
         $user = Auth::user();
         $userid =   $user->id;
        $insert_array = array(
            'atar_id' => $uniqueatarNumber,
            'atar_reporter_id' => $userid,
            'atar_reporter_type_id' => $request->atar_reporter_role_id,
            'atar_reporter_desg_id' => $request->user_desgination_id ,
            'atar_report_datetime' => DBdatetimeformat ($request->atar_report_datetime),
            'atar_comp_id' => decryptId($request->cont_company),
            'atar_loc_id' => decryptId($request->cont_unit),
            'atar_spec_loc_id' => decryptId($request->cont_location),
            'atar_dept_id' => decryptId($request->cont_dept),
            'atar_pro_dh_id' => $request->legal_comp_freq,
            'atar_proj_name' => $request->legal_comp_title,
            'atar_imp_id' => $request->legal_comp_type,
            'atar_type_id' =>$request->atar_type_id ,
            'atar_imp_desc' => $request->atar_desc,
            'atar_app_status' => $request->action_type,
            'next_report_date' =>$next_report_date,
            'created_by' => Auth::id(),
            'updated_by' => Auth::id()
        );
        //  dd($insert_array);
        return $this->create($insert_array);

    }


  public function exportdata()
    {
        $request = request();
        $user = Auth::user();
        $user_type = $user->role;
        $user_clid = $user->company_id;
        $search = '';
        $userid =   $user->id;
        $Permission = PERMIS;
        $query = $this->select(
            LEG_MAIN_FLOW .'.*',
            DB::raw("CASE WHEN " . COMP . " .status = '0' THEN NULL ELSE " . COMP . " .company_name END AS company_name"),
            DB::raw("CASE WHEN " . LOC . " .status = '0' THEN NULL ELSE " . LOC . " .location_name END AS location_name"),
            DB::raw("CASE WHEN " . UNT . " .status = '0' THEN NULL ELSE " . UNT . " .unit_name END AS unit_name"),
            DB::raw("CASE WHEN " . DEPT . " .status = '0' THEN NULL ELSE " . DEPT . " .department_name END AS department_name"),
            DB::raw("CASE WHEN " . USRS .".status = '0' THEN NULL ELSE " . USRS .".name END AS reported_person_name"),
            DB::raw("CASE WHEN " . LEG_TYP_MAS . ".haz_type_status = '0' THEN NULL ELSE " . LEG_TYP_MAS . ".haz_type_name END AS legal_compliance_typename"),
        );
        $query->leftJoin(COMP, LEG_MAIN_FLOW . '.atar_comp_id', '=', COMP . '.id');
        $query->leftJoin(LOC, LEG_MAIN_FLOW . '.atar_spec_loc_id', '=', LOC . '.id');
        $query->leftJoin(DEPT, LEG_MAIN_FLOW . '.atar_dept_id', '=', DEPT . '.id');
        $query->leftJoin(UNT, LEG_MAIN_FLOW . '.atar_loc_id', '=', UNT . '.id');
        $query->leftJoin(USRS, LEG_MAIN_FLOW . '.atar_assign_hod_id', '=', USRS . '.id');
        $query->leftJoin(LEG_TYP_MAS, LEG_MAIN_FLOW . '.atar_imp_id', '=', LEG_TYP_MAS .'.haz_type_auto_id');

        // Permission-based filters
          if (in_array($user_type, $Permission['view_supadmin'])) {
            $query->where(LEG_MAIN_FLOW . '.atar_status', '1');
        } elseif (in_array($user_type, $Permission['view_ad'])) {
            $query->where(LEG_MAIN_FLOW . '.atar_status', '1');
        }elseif (in_array($user_type, $Permission['dept_head'])) {
            $query->where(LEG_MAIN_FLOW . '.atar_status', '1')
            ->where(LEG_MAIN_FLOW . '.atar_assign_hod_id', $userid);
        }elseif (in_array($user_type, $Permission['plant_head'])) {
            $query->where(LEG_MAIN_FLOW . '.atar_status', '1')
            ->where(LEG_MAIN_FLOW . '.atar_comp_id', $user_clid);
        } else {
            $query->where(LEG_MAIN_FLOW . '.atar_status', '1')
                ->where(LEG_MAIN_FLOW . '.atar_reporter_id', $userid);
        }
        // Search
        if (!empty($request->search)) {
                $search = $request->search;
                $query->where(function ($query) use ($search) {
                $query->orWhere(LEG_MAIN_FLOW . '.atar_id', 'LIKE', "%$search%")
                    ->orWhere(COMP . '.company_name', 'LIKE', "%$search%")
                    ->orWhere(LOC . '.location_name', 'LIKE', "%$search%")
                    ->orWhere(UNT . '.unit_name', 'LIKE', "%$search%")
                    ->orWhere(DEPT . '.department_name', 'LIKE', "%$search%")
                    ->orWhere(USRS . '.name', 'LIKE', "%{$search}%")
                    ->orWhere(LEG_TYP_MAS . '.haz_type_name', 'LIKE', "%{$search}%")
                    ->orWhere(LEG_MAIN_FLOW . '.atar_proj_name', 'LIKE', "%{$search}%")
                    ->orWhere(LEG_MAIN_FLOW . '.atar_hsse_date', DBdateformat($search))
                    ->orWhere(LEG_MAIN_FLOW . '.atar_report_datetime','LIKE','%' . DBdatetimeformat($search) . '%' );
            });
        }
        // Filters
        if ($request->has('cont_company') && $request->cont_company) {
            $query->where(LEG_MAIN_FLOW . '.atar_comp_id', decryptId($request->cont_company));
        }
        if ($request->has('cont_location') && $request->cont_location) {
            $query->where(LEG_MAIN_FLOW . '.atar_spec_loc_id', decryptId($request->cont_location));
        }
        if ($request->has('cont_unit') && $request->cont_unit) {
            $query->where(LEG_MAIN_FLOW . '.atar_loc_id', decryptId($request->cont_unit));
        }
        if ($request->has('cont_dept') && $request->cont_dept) {
            $query->where(LEG_MAIN_FLOW . '.atar_dept_id', decryptId($request->cont_dept));
        }
        if ($request->has('cont_resp') && $request->cont_resp) {
            // dd($request->cont_resp);
            $query->where(LEG_MAIN_FLOW . '.atar_assign_hod_id', decryptId($request->cont_resp));
        }

        // Date filter
        if ($request->has('start_date') && !empty($request->start_date)) {
            $startDate = Carbon::parse( $request->start_date)->startOfDay()->format('Y-m-d H:i:s');
            $query->where(LEG_MAIN_FLOW . '.created_at', '>=', $startDate);
        }
        if ($request->has('end_date') && !empty($request->end_date)) {
            $endDate = Carbon::parse( $request->end_date)->endOfDay()->format('Y-m-d H:i:s');
            $query->where(LEG_MAIN_FLOW . '.created_at', '<=', $endDate);
        }
        if ($request->has('start_date') && $request->has('end_date') && !empty($request->start_date) && !empty($request->end_date)) {
            $startDate = Carbon::parse( $request->start_date)->startOfDay()->format('Y-m-d H:i:s');
            $endDate = Carbon::parse( $request->end_date)->endOfDay()->format('Y-m-d H:i:s');
            $query->whereBetween(LEG_MAIN_FLOW . '.created_at', [$startDate, $endDate]);
        }

        // Application Status
        if ($request->has('atar_app_status') && ($request->atar_app_status || $request->atar_app_status == '0')) {
            $query->where(LEG_MAIN_FLOW . '.atar_app_status', $request->atar_app_status);
        }

        // Closed Status
        if ($request->has('main_status') && ($request->main_status || $request->main_status == '0')) {
            $query->where(LEG_MAIN_FLOW . '.cron_sent_status', $request->main_status);
        }

        //dashboard Filters
        if ($request->has('dashboard_comp') && $request->dashboard_comp) {
            $query = $query->where(LEG_MAIN_FLOW .'.atar_comp_id', decryptId($request->dashboard_comp));
        }
        if ($request->has('dashboard_loc') && $request->dashboard_loc) {
            $query = $query->where(LEG_MAIN_FLOW .'.atar_spec_loc_id', decryptId($request->dashboard_loc));
        }
         if ($request->has('dashboard_unit') && $request->dashboard_unit) {
            $query = $query->where(LEG_MAIN_FLOW .'.atar_loc_id', decryptId($request->dashboard_unit));
        }
        if ($request->has('dashboard_department') && $request->dashboard_department) {
            $query = $query->where(LEG_MAIN_FLOW .'.atar_dept_id', decryptId($request->dashboard_department));
        }
        if ($request->has('dashboard_status') && ($request->dashboard_status || $request->dashboard_status == '0')) {
            $query = $query->where(LEG_MAIN_FLOW .'.atar_app_status', $request->dashboard_status);
        }
        if ($request->has('dashboard_month') && $request->dashboard_month) {

            $query->whereMonth(
                LEG_MAIN_FLOW . '.created_at',
                (int)$request->dashboard_month
            );
        }
        if ($request->has('dashboard_start_date') && !empty($request->dashboard_start_date)) {
            $startDate = Carbon::parse( $request->dashboard_start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(LEG_MAIN_FLOW . '.created_at', '>=', $startDate);
        }

        if ($request->has('dashboard_end_date') && !empty($request->dashboard_end_date)) {
            $endDate = Carbon::parse( $request->dashboard_end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(LEG_MAIN_FLOW . '.created_at', '<=', $endDate);
        }
       $query->orderBy(LEG_MAIN_FLOW . '.atar_auto_id', 'DESC');
        $data = $query->get();
        foreach ($data as $row) {
           $row->status_text = getAtarStatus($row->atar_app_status);
        }
        return $data;
    }
    public function updatelegalcompliance($id)
    {
        $request = request();
        $update_array = array(
            'atar_reporter_id' => $request->atar_report_id,
            'atar_reporter_type_id' => $request->atar_reporter_role_id,
            'atar_reporter_desg_id' => $request->user_desgination_id,
            'atar_report_datetime' => $request->atar_report_datetime,
            'atar_comp_id' => decryptId($request->cont_company),
            'atar_loc_id' => decryptId($request->cont_unit),
            'atar_spec_loc_id' => decryptId($request->cont_location),
            'atar_dept_id' => decryptId($request->cont_dept),
            'atar_pro_dh_id' => $request->legal_comp_freq,
            'atar_proj_name' => $request->legal_comp_title,
            'atar_imp_id' => $request->legal_comp_type,
            'atar_imp_desc' => $request->atar_desc,
            'atar_app_status' => $request->action_type,
            // 'updated_by' => Auth::id(),
        );
        return $this->where('atar_auto_id', $id)->update($update_array);
    }


//  public function legalstatus($id)
//  {
//     $request = request();
//     $user_id = Auth::id();
//     $atar_hsse_type_id = getUserRoleId($user_id)[0] ?? null;
//     $atar_hsse_id      = $user_id;
//     $unitDatasId       = $request->atar_assign_unit_id;
//     $hodDatasGroupId   = getUserRoleId($unitDatasId)[0] ?? null;
//     $givenDate   = date("Y-m-d", strtotime($request->atar_assigner_target_date));
//     $currenttime = date("H:i:s");

//     $finalTargetDateTime = null; // default

//     if (!empty($givenDate)) {

//         $timestamp1 = strtotime($givenDate);
//         $timestamp2 = strtotime(date("Y-m-d"));

//         if ($timestamp1 === $timestamp2) {
//             $finalTargetDateTime = $givenDate . " 23:59:00";
//         } else {
//             $finalTargetDateTime = $givenDate . " " . $currenttime;
//         }
//     }
//     $id=$request->atar_auto_id;
//     $cronSentData    = DB::table(LEG_MAIN_FLOW)->select('cron_sent_times')->where('atar_auto_id', $id)->first();
//     $cron_sent_times = $cronSentData?->cron_sent_times ?? 0;

//     if ($cron_sent_times < cronTo_PlantHead_Escalation_Times) {
//         $sentCnt = $cron_sent_times + 1;
//     } else {
//         $sentCnt = $cron_sent_times;
//     }

//     if ($sentCnt == 1) {
//         $stat = $request->atar_app_statusS;
//     } else {
//         $stat = '4';
//     }

//     $update_array = array(
//         'atar_hsse_type_id'         => $atar_hsse_type_id ?? null,
//         'atar_hsse_id'              => $atar_hsse_id ?? null,
//         'atar_hsse_descr'           => $request->assigner_desc ?? null,
//         'atar_hsse_date'            => $request->atar_assigner_target_date ? DBdateformat($request->atar_assigner_target_date) : null,
//         'atar_app_status'           => $stat ?? null,
//         'atar_assign_hod_type_id'   => $hodDatasGroupId ?? null,
//         'atar_assign_hod_id'        => $unitDatasId ?? null,
//         'atar_assign_unit_id'       => $unitDatasId ?? null,
//         'atar_final_tar_date_time' => $finalTargetDateTime ?? null,
//         'updated_by'                => Auth::id()
//     );

//         return $this->where('atar_auto_id', $id)->update($update_array);
// }

    public function legalstatus($id)
    {
        $request = request();
        $user_id = Auth::id();
        $atar_hsse_type_id = getUserRoleId($user_id)[0] ?? null;
        $atar_hsse_id      = $user_id;
        $givenDate   = date("Y-m-d", strtotime($request->atar_assigner_target_date));
        $currenttime = date("H:i:s");

        $employeeList = $request->employee;
        $employeeString = implode(',', $employeeList);
        $departmentList = $request->department;
        $decryptedIds = array_map('decryptId', $departmentList);
        $departmentString = implode(',', $decryptedIds);

        $finalTargetDateTime = null;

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
        $stat = $request->atar_app_statusS;
        $update_array = array(
            'atar_hsse_type_id'         => $atar_hsse_type_id ?? null,
            'atar_hsse_id'              => $atar_hsse_id ?? null,
            'atar_hsse_descr'           => $request->assigner_desc ?? null,
            'atar_hsse_date'            => $request->atar_assigner_target_date ? DBdateformat($request->atar_assigner_target_date) : null,
            'atar_app_status'           => $stat ?? null,
            'approval_status'           => $stat ?? null,
            'mul_emp'                   => $employeeString ?? null,
            'mul_dep'                   => $departmentString ?? null,
            'atar_final_tar_date_time'  => $finalTargetDateTime ?? null,
            'updated_by'                => Auth::id()
        );

        return $this->where('atar_auto_id', $id)->update($update_array);
    }

    public function legalaction($id)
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


    public function legalcompliancefinalapprove($id)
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

    public function cronststus($taskDetails)
    {
        $currentDate =todayDbdate();
        $legid = $taskDetails['atar_auto_id'];
        $status_log = [
            "atar_app_status" => '8',
            'cron_sent_data' => $currentDate,
            'updated_by' => Auth::id()
        ];
        return $this->where('atar_auto_id', $legid)->update($status_log);
    }
     public static function getLegalCardStatus($company_id = null, $location_id = null, $unit_id = null, $department_id = null,$start_date=null,$end_date=null)
    {
        $query = self::query();
        if (!empty($company_id)) {
            $query->where(LEG_MAIN_FLOW . '.atar_comp_id', decryptId($company_id));
        }

        if (!empty($location_id)) {
            $query->where(LEG_MAIN_FLOW . '.atar_spec_loc_id', decryptId($location_id));
        }

        if (!empty($unit_id)) {
            $query->where(LEG_MAIN_FLOW . '.atar_loc_id', decryptId($unit_id));
        }

        if (!empty($department_id)) {
            $query->where(LEG_MAIN_FLOW . '.atar_dept_id', decryptId($department_id));
        }

         if (!empty($start_date)) {
            $startDate = Carbon::parse($start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(LEG_MAIN_FLOW . '.created_at', '>=', $startDate);
        }

        if (!empty($end_date)) {
            $endDate = Carbon::parse($end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(LEG_MAIN_FLOW . '.created_at', '<=', $endDate);
        }


    $baseQuery = (clone $query)
        ->where(LEG_MAIN_FLOW . '.atar_status', 1);

    $LegalTotal = (clone $baseQuery)->count();
    $closingCount = (clone $baseQuery)
    ->whereIn(LEG_MAIN_FLOW . '.atar_app_status', [3, 9])
    ->count();

    $closingPercentage = $LegalTotal > 0
        ? round(($closingCount / $LegalTotal) * 100, 2)
        : 0;
    return [
        'legal_total' => $LegalTotal,
        'legal_closing_count' => $closingCount,
        'legal_closing_percentage' => $closingPercentage
    ];

    }


      public function getlegalmonthwise( $company_id = null, $location_id = null,$unit_id = null,$department_id=null,$start_date= null,$end_date= null) {

        $query = self::query()
            ->where(LEG_MAIN_FLOW . '.atar_status', '!=', 0);

        if (!empty($company_id)) {
            $query->where(LEG_MAIN_FLOW . '.atar_comp_id', decryptId($company_id));
        }

        if (!empty($location_id)) {
            $query->where(LEG_MAIN_FLOW . '.atar_spec_loc_id', decryptId($location_id));
        }

        if (!empty($unit_id)) {
            $query->where(LEG_MAIN_FLOW . '.atar_loc_id', decryptId($unit_id));
        }

        if (!empty($department_id)) {
            $query->where(LEG_MAIN_FLOW . '.atar_dept_id', decryptId($department_id));
        }

         if (!empty($start_date)) {
            $startDate = Carbon::parse($start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(LEG_MAIN_FLOW . '.created_at', '>=', $startDate);
        }

        if (!empty($end_date)) {
            $endDate = Carbon::parse($end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(LEG_MAIN_FLOW . '.created_at', '<=', $endDate);
        }

        return $query->select(
        DB::raw('MONTH(' . LEG_MAIN_FLOW . '.created_at) as month'),
        DB::raw('COUNT(*) as count')
        )
        ->groupBy(DB::raw('MONTH(' . LEG_MAIN_FLOW . '.created_at)'))
        ->orderBy(DB::raw('MONTH(' . LEG_MAIN_FLOW . '.created_at)'))
        ->get();
    }


    public function getLegalStatusCount($company_id = null, $location_id = null, $unit_id = null, $department_id = null, $start_date = null, $end_date = null)
{
     $query = self::query()
            ->where(LEG_MAIN_FLOW . '.atar_status', '!=', 0);

    // Filters

    if (!empty($company_id)) {
        $query->where(LEG_MAIN_FLOW . '.atar_comp_id', decryptId($company_id));
    }

    if (!empty($location_id)) {
        $query->where(LEG_MAIN_FLOW . '.atar_spec_loc_id', decryptId($location_id));
    }

    if (!empty($unit_id)) {
        $query->where(LEG_MAIN_FLOW . '.atar_loc_id', decryptId($unit_id));
    }

    if (!empty($department_id)) {
        $query->where(LEG_MAIN_FLOW . '.atar_dept_id', decryptId($department_id));
    }

    if (!empty($start_date)) {
        $startDate = Carbon::parse($start_date)
            ->startOfDay()
            ->format('Y-m-d H:i:s');

        $query->where(LEG_MAIN_FLOW . '.created_at', '>=', $startDate);
    }

    if (!empty($end_date)) {
        $endDate = Carbon::parse($end_date)
            ->endOfDay()
            ->format('Y-m-d H:i:s');

        $query->where(LEG_MAIN_FLOW . '.created_at', '<=', $endDate);
    }

   $results = $query
    ->select(
        LEG_MAIN_FLOW . '.atar_app_status',
        DB::raw('COUNT(*) as total')
    )
    ->groupBy(LEG_MAIN_FLOW . '.atar_app_status')
    ->pluck('total', 'atar_app_status')
    ->toArray();
$statusList = [
    0 => 'Drafted',
    1 => 'Pending',
    2 => 'Irrelevant',
    3 => 'Approved & Closed',
    4 => 'CA Pending',
    5 => 'Waiting For Approval',
    6 => 'Approved',
    7 => 'Rejected',
    8 => 'Overdue',
    9 => 'Closed',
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
            static::addGlobalScope(new TrashScope(LEG_MAIN_FLOW));
        }
    }
