<?php

namespace App\Models\Admin\Observation;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Observation_Model extends Model
{
    use  HasFactory;
    protected $table = OBS_MAIN;
    protected $primaryKey = 'obs_auto_id';
    protected $fillable = [
        'obs_id',
        'obs_reporter_type_id',
        'obs_reporter_id',
        'obs_reporter_desg_id',
        'obs_owner_id',
        'obs_owner_eng',
        'obs_epc_id',
        'obs_comp_id',
        'obs_area_id',
        'obs_building_id',
        'obs_project_id',
        'obs_dept_id',
        'obs_report_datetime',
        'obs_cat_id',
        'obs_date',
        'obs_type_id',
        'obs_risk_id',
        'obs_desc',
        'obs_status',
        'obs_app_status',
        'closed_date',
        'is_closed',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',
        'obs_owner_eng',
        'obs_supervisor_id',
        'obs_supervisor_type_id',
        'obs_supervisor_risk_id',
        'obs_supervisor_desc',
        'obs_supervisor_date',
        'obs_assigner_target_date',
        'obs_hsse_es_appr_rej_date',
        'obs_assigner_type_id',
        'obs_assigner_id',
        'obs_final_tar_date_time',
        'cron_sent_date',
        'trash',
    ];
    protected $attributes = [
        'obs_status' => '1',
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
        $obsPermission = PERMIS;

        $query = $this->select(
            OBS_MAIN . '.*',
            DB::raw("CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
            DB::raw("CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END AS location_name"),
            DB::raw("CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END AS unit_name"),
            DB::raw("CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END AS department_name"),
            DB::raw("CASE WHEN " . PRO . ".status = '0' THEN NULL ELSE " . PRO . ".project_name END AS project_name"),
            DB::raw("CASE WHEN " . MAS_HSE_CAT . ".hse_status = '0' THEN NULL ELSE " . MAS_HSE_CAT . ".hse_cat END AS hse_cat"),
            DB::raw("CASE WHEN " . MAS_HSE . ".hse_type_status = '0' THEN NULL ELSE " . MAS_HSE . ".hse_type END AS hse_type")
        );

        $query = $query->leftJoin(COMP, OBS_MAIN . '.obs_comp_id', '=', COMP . '.id');
        $query = $query->leftJoin(LOC, OBS_MAIN . '.obs_area_id', '=', LOC . '.id');
        $query = $query->leftJoin(DEPT, OBS_MAIN . '.obs_dept_id', '=', DEPT . '.id');
        $query = $query->leftJoin(UNT, OBS_MAIN . '.obs_building_id', '=', UNT . '.id');
        $query = $query->leftJoin(PRO, OBS_MAIN . '.obs_project_id', '=', PRO . '.id');
        $query = $query->leftJoin(MAS_HSE_CAT, OBS_MAIN . '.obs_cat_id', '=',  MAS_HSE_CAT . '.hse_id');
        $query = $query->leftJoin(MAS_HSE, OBS_MAIN . '.obs_type_id', '=',  MAS_HSE . '.hse_id');


        // Permission-based filters
        if (in_array($user_type, $obsPermission['view_supadmin'])) {
            $query->where(OBS_MAIN . '.obs_status', '1');
        } elseif (in_array($user_type, $obsPermission['view_ad'])) {
            $query->where(OBS_MAIN . '.obs_status', '1');
            $query->where(OBS_MAIN . '.obs_comp_id', $user_clid);
        } elseif (in_array($user_type, $obsPermission['view_assigner'])) {
            $query->where(OBS_MAIN . '.obs_status', '1');
        } elseif (in_array($user_type, $obsPermission['fix'])) {
            $query->where(OBS_MAIN . '.obs_status', '1')
                ->where(function ($query) use ($userid) {
                    $query->orWhere(OBS_MAIN . '.obs_assigner_id', $userid)
                        ->orWhere(OBS_MAIN . '.obs_reporter_id', $userid);
                });
        } elseif (in_array($user_type, $obsPermission['verifier'])) {
            $query->where(OBS_MAIN . '.obs_status', 1)
                ->orWhere(OBS_MAIN . '.obs_assigner_id', $userid)->whereIn(OBS_MAIN . '.obs_app_status', [5, 9, 10, 7]);
        } elseif (in_array($user_type, $obsPermission['approve'])) {
            $query->where(OBS_MAIN . '.obs_status', 1)
                ->orWhere(OBS_MAIN . '.obs_assigner_id', $userid)
                ->whereIn(OBS_MAIN . '.obs_app_status', [9, 10,]);
        } else {
            $query->where(OBS_MAIN . '.obs_status', '1')
                ->where(OBS_MAIN . '.obs_reporter_id', $userid);
        }

        // Search
        if ($request->search['value'] != null || $request->search['value'] != '') {
            $search = $request->search['value'];
            $query->where(function ($query) use ($search) {
                $query->orWhere(OBS_MAIN . '.obs_id', 'LIKE', '%' . $search . '%')
                    ->orWhere(COMP . '.company_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(LOC . '.location_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(UNT . '.unit_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(DEPT . '.department_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(MAS_HSE_CAT . '.hse_cat', 'LIKE', '%' . $search . '%')
                    ->orWhere(MAS_HSE . '.hse_type', 'LIKE', '%' . $search . '%');
            });
        }


        // Filters


        if ($request->has('dashboard_obsstatus') && $request->dashboard_obsstatus) {
            $query->where(OBS_MAIN . '.obs_app_status', $request->dashboard_obsstatus);
        }
        if ($request->has('cont_company') && $request->cont_company) {
            $query->where(OBS_MAIN . '.obs_comp_id', decryptId($request->cont_company));
        }

        if ($request->has('cont_location') && $request->cont_location) {
            $query->where(OBS_MAIN . '.obs_area_id', decryptId($request->cont_location));
        }
        if ($request->has('cont_unit') && $request->cont_unit) {
            $query->where(OBS_MAIN . '.obs_building_id', decryptId($request->cont_unit));
        }
        if ($request->has('cont_dept') && $request->cont_dept) {
            $query->where(OBS_MAIN . '.obs_dept_id', decryptId($request->cont_dept));
        }
        if ($request->has('obs_project_id') && $request->obs_project_id) {
            $query->where(OBS_MAIN . '.obs_project_id', decryptId($request->obs_project_id));
        }
        if ($request->has('obs_assigner_id') && $request->obs_assigner_id) {
            $query->where(OBS_MAIN . '.obs_assigner_id', decryptId($request->obs_assigner_id));
        }
        if ($request->has('obs_cat_id') && $request->obs_cat_id) {
            $query->where(OBS_MAIN . '.obs_cat_id', decryptId($request->obs_cat_id));
        }
        if ($request->has('obs_type_id') && $request->obs_type_id) {
            $query->where(OBS_MAIN . '.obs_type_id', decryptId($request->obs_type_id));
        }
        if ($request->has('obs_risk_id') && $request->obs_risk_id) {
            $query->where(OBS_MAIN . '.obs_risk_id', decryptId($request->obs_risk_id));
        }

        // Date filters
        if ($request->has('start_date') && !empty($request->start_date)) {
            $startDate = Carbon::parse($request->start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(OBS_MAIN . '.created_at', '>=', $startDate);
        }

        if ($request->has('end_date') && !empty($request->end_date)) {
            $endDate = Carbon::parse($request->end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(OBS_MAIN . '.created_at', '<=', $endDate);
        }

        // Status filters
        if ($request->has('obs_app_status') && ($request->obs_app_status || $request->obs_app_status == '0')) {
            $query->where(OBS_MAIN . '.obs_app_status', decryptId($request->obs_app_status));
        }
        if ($request->has('main_status') && ($request->main_status || $request->main_status == '0')) {
            $query->where(OBS_MAIN . '.is_closed', decryptId($request->main_status));
        }

        // Dashboard filters
        if ($request->has('dashboard_comp') && $request->dashboard_comp) {
            $query = $query->where(OBS_MAIN . '.obs_comp_id', decryptId($request->dashboard_comp));
        }
        if ($request->has('dashboard_unit') && $request->dashboard_unit) {
            $query = $query->where(OBS_MAIN . '.obs_building_id', decryptId($request->dashboard_unit));
        }

        if ($request->has('dashboard_loc') && $request->dashboard_loc) {
            $query = $query->where(OBS_MAIN . '.obs_area_id', decryptId($request->dashboard_loc));
        }

        if ($request->has('dashboard_dept') && $request->dashboard_dept) {
            $query = $query->where(OBS_MAIN . '.obs_dept_id', decryptId($request->dashboard_dept));
        }
        if ($request->has('dashboard_category') && $request->dashboard_category) {
            $query = $query->where(OBS_MAIN . '.obs_cat_id', decryptId($request->dashboard_category));
        }
        if ($request->has('dashboard_month') && $request->dashboard_month) {
            $month = (int) $request->dashboard_month;
            $query = $query->whereMonth(OBS_MAIN . '.created_at', $month);
        }
        if ($request->dashboard_app_status || $request->dashboard_app_status == '0') {
            $query->where(OBS_MAIN . '.obs_app_status', $request->dashboard_app_status);
        }
        if ($request->filled('dashboard_start_date')) {

            $startDate = Carbon::createFromFormat('d-m-Y', $request->dashboard_start_date)
                ->startOfDay();   // 2026-02-11 00:00:00

            $query->where(OBS_MAIN . '.created_at', '>=', $startDate);
        }
        if ($request->filled('dashboard_end_date')) {

            $endDate = Carbon::createFromFormat('d-m-Y', $request->dashboard_end_date)
                ->endOfDay();     // 2026-02-12 23:59:59

            $query->where(OBS_MAIN . '.created_at', '<=', $endDate);
        }

        $org_total_counts = $query->count();

        $query->orderBy(OBS_MAIN . '.obs_auto_id', 'DESC');
        if ($request->length != -1) {
            $query->offset($request->start)->limit($request->length);
        }
        $data = $query->get();
        foreach ($data as $row) {
            $row->status_text = getObsStatus($row->obs_app_status);
        }
        return [
            'data' => $data,
            'total_records' => $org_total_counts,
            'filter_records' => $org_total_counts,
        ];
    }

    public function apilist()
    {
        $request = request();
        $query = $this->select(
            OBS_MAIN . '.*',
            DB::raw("CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
            DB::raw("CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END AS location_name"),
            DB::raw("CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END AS unit_name"),
            DB::raw("CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END AS department_name"),
            DB::raw("CASE WHEN " . PRO . ".status = '0' THEN NULL ELSE " . PRO . ".project_name END AS project_name"),
            DB::raw("CASE WHEN " . MAS_HSE_CAT . ".hse_status = '0' THEN NULL ELSE " . MAS_HSE_CAT . ".hse_cat END AS hse_cat"),
            DB::raw("CASE WHEN " . MAS_HSE . ".hse_type_status = '0' THEN NULL ELSE " . MAS_HSE . ".hse_type END AS hse_type")
        );
        $query = $query->leftJoin(COMP, OBS_MAIN . '.obs_comp_id', '=', COMP . '.id');
        $query = $query->leftJoin(LOC, OBS_MAIN . '.obs_area_id', '=', LOC . '.id');
        $query = $query->leftJoin(DEPT, OBS_MAIN . '.obs_dept_id', '=', DEPT . '.id');
        $query = $query->leftJoin(UNT, OBS_MAIN . '.obs_building_id', '=', UNT . '.id');
        $query = $query->leftJoin(PRO, OBS_MAIN . '.obs_project_id', '=', PRO . '.id');
        $query = $query->leftJoin(MAS_HSE_CAT, OBS_MAIN . '.obs_cat_id', '=',  MAS_HSE_CAT . '.hse_id');
        $query = $query->leftJoin(MAS_HSE, OBS_MAIN . '.obs_type_id', '=',  MAS_HSE . '.hse_id');

        $query->orderBy(OBS_MAIN . '.obs_auto_id', 'DESC');
        $data = $query->get();
        foreach ($data as $row) {
            $row->status_text = getObsStatus($row->obs_app_status);
        }
        return [
            'status' => true,
            'message' => 'Observation List',
            'data' => $data
        ];
    }


    public function deleterecord($id)
    {
        $update_data = array(
            'obs_status' => '0',
            'trash' => 'YES',
        );
        return $this->where('obs_auto_id', $id)->update($update_data);
    }
    public function store()
    {
        $request = request();
        // dd($request);
        $projNameThreeLetters = 'OBS';
        $areaShortName = getLocationname(decryptId($request->cont_location));
        $areaShortTwoLetters = strtoupper(substr($areaShortName, 0, 2));
        $building_block_dirName = getUnitname(decryptId($request->cont_unit));
        $build_block_dirFirstLetter = strtoupper(substr($building_block_dirName, 0, 1));
        $lastId = $this->max('obs_auto_id');
        $newId = $lastId ? $lastId + 1 : 1;
        $formattedId = str_pad($newId, 4, 0, STR_PAD_LEFT);
        $uniqueObsNumber = $projNameThreeLetters . ' - ' . $areaShortTwoLetters . ' - ' . $build_block_dirFirstLetter . $formattedId;

        $obs_type_id = $request->obs_type_id ? $request->obs_type_id : null;
        $obs_app_status = $request->action_type;
        if ($obs_type_id == SAFE_OBS && $obs_app_status) {
            $obs_app_status = HSSE_APPR;
        }


        $insert_array = array(
            'obs_id' => $uniqueObsNumber,
            'obs_reporter_id' => $request->obs_reporter_id,
            'obs_reporter_type_id' => $request->obs_reporter_role_id,
            'obs_reporter_desg_id' => $request->user_desgination_id,
            'obs_report_datetime' => DBdatetimeformat($request->obs_report_datetime),
            'obs_comp_id' => decryptId($request->cont_company),
            'obs_area_id' => decryptId($request->cont_location),
            'obs_building_id' => decryptId($request->cont_unit),
            'obs_dept_id' => decryptId($request->cont_dept),
            'obs_project_id' => decryptId($request->obs_project_id),
            'obs_cat_id' => $request->obs_cat_id ? decryptId($request->obs_cat_id) : null,
            'obs_date' => $request->obs_date ? DBdateformat($request->obs_date) : null,
            'obs_type_id' => $request->obs_type_id ? $request->obs_type_id : null,
            'obs_risk_id' => $request->obs_risk_id ? decryptId($request->obs_risk_id) : null,
            'obs_desc' => $request->obs_desc,
            'obs_app_status' => $obs_app_status,
            'created_by' => Auth::id()
        );
        // dd($insert_array);
        return $this->create($insert_array);
    }

    public function observationstatus($id)
    {
        $request = request();
        // dd($request);
        // dd($request->supperviser_reporter_id);

        $givenDate = DBdateformat($request->obs_assigner_target_date);
        $currenttime = currenttime();
        $currentdate = todayDbdate();
        $timestamp1 = strtotime($givenDate);
        $timestamp2 = strtotime($currentdate);
        if ($timestamp1 === $timestamp2) {
            $finalTargetDateTime = $givenDate . " 23:59:00";
        } else {
            $finalTargetDateTime = $givenDate . " " . $currenttime;
        }
        $cronDate = todayDbdate();
        $update_array = array(
            'obs_risk_id' => $request->obs_risk_id,
            'obs_supervisor_id' => $request->supperviser_reporter_id,
            'obs_supervisor_type_id' => $request->supperviser_role_id,
            'obs_supervisor_risk_id' => $request->obs_risk_id,
            'obs_supervisor_desc' => $request->assigner_desc,
            'obs_supervisor_date' => $currentdate,
            'obs_assigner_target_date' => $givenDate,
            'obs_assigner_type_id' => $request->assigner_type_id,
            'obs_assigner_id' => decryptId($request->obs_assigner_id),
            'obs_app_status' => $request->obs_app_statusS,
            "obs_final_tar_date_time" => DBdateformat($finalTargetDateTime),
            "cron_sent_date" => $cronDate,
            'updated_by' => Auth::id()
        );
        return $this->where('obs_auto_id', $id)->update($update_array);
    }
    public function observationaction($id)
    {
        $request = request();
        $cronDate = todayDbdate();
        $update_array = array(
            "obs_assigner_ca_submitted_date" => $cronDate,
            'obs_app_status' => 5,
            'obs_assigner_desc' => $request->obs_assigner_desc,
            'updated_by' => Auth::id()
        );
        return $this->where('obs_auto_id', $id)->update($update_array);
    }
    public function observatioapprove($id)
    {
        $request = request();

        if ($request->approve == "Approve") {
            $update_array = array(
                'obs_app_status' => 9,
                'obs_hsse_es_id' => $request->fk_obs_so_login_id,
                'obs_hsse_es_type_id' => $request->fk_obs_so_role_id,
                'obs_hsse_es_appr_rej_desc' => $request->obs_hsse_es_type_id,
                'obs_hsse_es_appr_rej_date' => now(),
                'updated_by' => Auth::id()
            );
        } elseif ($request->reject == "Reject") {
            $update_array = array(
                'obs_app_status' => 7,
                'obs_hsse_es_id' => $request->fk_obs_so_login_id,
                'obs_hsse_es_type_id' => $request->fk_obs_so_role_id,
                'obs_hsse_es_appr_rej_desc' => $request->obs_hsse_es_type_id,
                'obs_hsse_es_appr_rej_date' => now(),
                'updated_by' => Auth::id()
            );
        }
        $createdRecord = $this->where('obs_auto_id', $id)->update($update_array);
        return $createdRecord;
    }
    public function observatiofinalapprove($id)
    {
        $request = request();
        if ($request->approve == "Approve") {
            $update_array = array(
                'obs_app_status' => 3,
                'is_closed' => 1,
                'closed_date' => now(),
                'obs_hsse_id' => $request->fk_obs_so_login_id,
                'obs_hsse_type_id' => $request->fk_obs_so_role_id,
                'obs_hsse_appr_rej_desc' => $request->obs_hsse_type_id,
                'updated_by' => Auth::id()
            );
        } elseif ($request->reject == "Reject") {
            $update_array = array(
                'obs_app_status' => 10,
                'closed_date' => now(),
                'obs_hsse_id' => $request->fk_obs_so_login_id,
                'obs_hsse_type_id' => $request->fk_obs_so_role_id,
                'obs_hsse_appr_rej_desc' => $request->obs_hsse_type_id,
                'updated_by' => Auth::id()
            );
        }
        $createdRecord = $this->where('obs_auto_id', $id)->update($update_array);
        return $createdRecord;
    }
    public function updateobservation($id)
    {
        $request = request();
        $update_array = array(
            'obs_dept_id' => decryptId($request->cont_dept),
            'obs_cat_id' => decryptId($request->obs_cat_id),
            'obs_date' => DBdateformat($request->obs_date),
            'obs_type_id' => decryptId($request->obs_type_id),
            'obs_risk_id' => decryptId($request->obs_risk_id),
            'obs_desc' => $request->obs_desc,
            'obs_app_status' => $request->action_type,
            'updated_by' => Auth::id(),
            'created_by' => $request->created_by,
        );

        return $this->where('obs_auto_id', $id)->update($update_array);
    }
    public function exportdata()
    {
        $request = request();
        $user = Auth::user();
        $user_type = $user->role;
        $user_clid = $user->company_id;
        $search = '';
        $userid =   $user->id;
        $obsPermission = PERMIS;


        $query = $this->select(
            OBS_MAIN . '.*',
            DB::raw("CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
            DB::raw("CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END AS location_name"),
            DB::raw("CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END AS unit_name"),
            DB::raw("CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END AS department_name"),
            DB::raw("CASE WHEN " . PRO . ".status = '0' THEN NULL ELSE " . PRO . ".project_name END AS project_name"),
            DB::raw("CASE WHEN " . MAS_HSE_CAT . ".hse_status = '0' THEN NULL ELSE " . MAS_HSE_CAT . ".hse_cat END AS hse_cat"),
            DB::raw("CASE WHEN " . MAS_HSE . ".hse_type_status = '0' THEN NULL ELSE " . MAS_HSE . ".hse_type END AS hse_type")
        );

        $query = $query->leftJoin(COMP, OBS_MAIN . '.obs_comp_id', '=', COMP . '.id');
        $query = $query->leftJoin(LOC, OBS_MAIN . '.obs_area_id', '=', LOC . '.id');
        $query = $query->leftJoin(DEPT, OBS_MAIN . '.obs_dept_id', '=', DEPT . '.id');
        $query = $query->leftJoin(UNT, OBS_MAIN . '.obs_building_id', '=', UNT . '.id');
        $query = $query->leftJoin(PRO, OBS_MAIN . '.obs_project_id', '=', PRO . '.id');
        $query = $query->leftJoin(MAS_HSE_CAT, OBS_MAIN . '.obs_cat_id', '=',  MAS_HSE_CAT . '.hse_id');
        $query = $query->leftJoin(MAS_HSE, OBS_MAIN . '.obs_type_id', '=',  MAS_HSE . '.hse_id');


        // Permission-based filters
        if (in_array($user_type, $obsPermission['view_supadmin'])) {
            $query->where(OBS_MAIN . '.obs_status', '1');
        } elseif (in_array($user_type, $obsPermission['view_ad'])) {
            $query->where(OBS_MAIN . '.obs_status', '1');
            $query->where(OBS_MAIN . '.obs_comp_id', $user_clid);
        } elseif (in_array($user_type, $obsPermission['view_assigner'])) {
            $query->where(OBS_MAIN . '.obs_status', '1');
        } elseif (in_array($user_type, $obsPermission['plant_head'])) {
            $query->where(OBS_MAIN . '.obs_status', '1');
        } elseif (in_array($user_type, $obsPermission['fix'])) {
            $query->where(OBS_MAIN . '.obs_status', '1')
                ->where(function ($query) use ($userid) {
                    $query->orWhere(OBS_MAIN . '.obs_assigner_id', $userid)
                        ->orWhere(OBS_MAIN . '.obs_reporter_id', $userid);
                });
        } elseif (in_array($user_type, $obsPermission['approve'])) {
            $query->where(OBS_MAIN . '.obs_status', '1');
            $query->where(OBS_MAIN . '.obs_app_status', '5');
        } elseif (in_array($user_type, $obsPermission['approve_final'])) {
            $query->where(OBS_MAIN . '.obs_status', '1');
            $query->where(OBS_MAIN . '.obs_app_status', '9');
        } else {
            $query->where(OBS_MAIN . '.obs_status', '1')
                ->where(OBS_MAIN . '.obs_reporter_id', $userid);
        }

        // Search
        if (!empty($request->search['value'])) {
            $search = $request->search['value'];
            $query->where(function ($query) use ($search) {
                $query->orWhere(OBS_MAIN . '.obs_id', 'LIKE', '%' . $search . '%')
                    ->orWhere(COMP . '.company_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(LOC . '.location_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(UNT . '.unit_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(DEPT . '.department_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(MAS_HSE_CAT . '.hse_cat', 'LIKE', '%' . $search . '%')
                    ->orWhere(MAS_HSE . '.hse_type', 'LIKE', '%' . $search . '%');
            });
        }

        // Filters

        if ($request->has('company_id') && $request->company_id) {
            $query->where(OBS_MAIN . '.obs_comp_id', decryptId($request->company_id));
        }
        if ($request->has('location_id') && $request->location_id) {
            $query->where(OBS_MAIN . '.obs_area_id', decryptId($request->location_id));
        }
        if ($request->has('unit_id') && $request->unit_id) {
            $query->where(OBS_MAIN . '.obs_building_id', decryptId($request->unit_id));
        }
        if ($request->has('department_id') && $request->department_id) {
            $query->where(OBS_MAIN . '.obs_dept_id', decryptId($request->department_id));
        }

        if ($request->has('cont_company') && $request->cont_company) {
            $query->where(OBS_MAIN . '.obs_comp_id', decryptId($request->cont_company));
        }
        if ($request->has('cont_location') && $request->cont_location) {
            $query->where(OBS_MAIN . '.obs_area_id', decryptId($request->cont_location));
        }
        if ($request->has('cont_unit') && $request->cont_unit) {
            $query->where(OBS_MAIN . '.obs_building_id', decryptId($request->cont_unit));
        }
        if ($request->has('cont_dept') && $request->cont_dept) {
            $query->where(OBS_MAIN . '.obs_dept_id', decryptId($request->cont_dept));
        }
        if ($request->has('obs_project_id') && $request->obs_project_id) {
            $query->where(OBS_MAIN . '.obs_project_id', decryptId($request->obs_project_id));
        }
        if ($request->has('obs_assigner_id') && $request->obs_assigner_id) {
            $query->where(OBS_MAIN . '.obs_assigner_id', decryptId($request->obs_assigner_id));
        }
        if ($request->has('obs_cat_id') && $request->obs_cat_id) {
            $query->where(OBS_MAIN . '.obs_cat_id', decryptId($request->obs_cat_id));
        }
        if ($request->has('obs_type_id') && $request->obs_type_id) {
            $query->where(OBS_MAIN . '.obs_type_id', decryptId($request->obs_type_id));
        }
        if ($request->has('obs_risk_id') && $request->obs_risk_id) {
            $query->where(OBS_MAIN . '.obs_risk_id', decryptId($request->obs_risk_id));
        }

        // Dashboard filters
        if ($request->has('dashboard_comp') && $request->dashboard_comp) {
            $query = $query->where(OBS_MAIN . '.obs_comp_id', decryptId($request->dashboard_comp));
        }
        if ($request->has('dashboard_unit') && $request->dashboard_unit) {
            $query = $query->where(OBS_MAIN . '.obs_building_id', decryptId($request->dashboard_unit));
        }

        if ($request->has('dashboard_loc') && $request->dashboard_loc) {
            $query = $query->where(OBS_MAIN . '.obs_area_id', decryptId($request->dashboard_loc));
        }

        if ($request->has('dashboard_dept') && $request->dashboard_dept) {
            $query = $query->where(OBS_MAIN . '.obs_dept_id', decryptId($request->dashboard_dept));
        }
        if ($request->has('dashboard_category') && $request->dashboard_category) {
            $query = $query->where(OBS_MAIN . '.obs_cat_id', decryptId($request->dashboard_category));
        }
        if ($request->has('dashboard_month') && $request->dashboard_month) {
            $month = (int) $request->dashboard_month;
            $query = $query->whereMonth(OBS_MAIN . '.created_at', $month);
        }
        if ($request->dashboard_app_status || $request->dashboard_app_status == '0') {
            $query->where(OBS_MAIN . '.obs_app_status', $request->dashboard_app_status);
        }
        if ($request->filled('dashboard_start_date')) {

            $startDate = Carbon::createFromFormat('d-m-Y', $request->dashboard_start_date)
                ->startOfDay();   // 2026-02-11 00:00:00

            $query->where(OBS_MAIN . '.created_at', '>=', $startDate);
        }
        if ($request->filled('dashboard_end_date')) {

            $endDate = Carbon::createFromFormat('d-m-Y', $request->dashboard_end_date)
                ->endOfDay();     // 2026-02-12 23:59:59

            $query->where(OBS_MAIN . '.created_at', '<=', $endDate);
        }

        // Date filters
        if ($request->has('start_date') && !empty($request->start_date)) {
            $startDate = Carbon::parse($request->start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(OBS_MAIN . '.created_at', '>=', $startDate);
        }

        if ($request->has('end_date') && !empty($request->end_date)) {
            $endDate = Carbon::parse($request->end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(OBS_MAIN . '.created_at', '<=', $endDate);
        }

        // Status filters

        if ($request->has('main_status') && ($request->main_status || $request->main_status == '0')) {
            $query->where(OBS_MAIN . '.is_closed', decryptId($request->main_status));
        }


        $query->orderBy(OBS_MAIN . '.obs_auto_id', 'DESC');
        // DB::enableQueryLog();
        $data = $query->get();
        //  dd(last_query());
        return $data;
    }

    public function getObservationByType()
    {
        return $this->select(
            DB::raw('obs_type_id'),
            DB::raw('COUNT(*) as count')
        )
            ->where('obs_status', '!=', 0)
            ->where('obs_app_status', '!=', 0)
            ->groupBy('obs_type_id')
            ->get()
            ->map(function ($item) {
                $types = [
                    1 => 'Unsafe Act',
                    2 => 'Unsafe Condition',
                    3 => 'Others(Positive)'
                ];
                $item->status_name = $types[$item->obs_type_id] ?? 'Unknown';
                return $item;
            });
    }

    public function getObservationByMonthAndStatus()
    {
        return $this->select(
            DB::raw('MONTH(created_at) as month'),
            DB::raw('obs_app_status'),
            DB::raw('COUNT(*) as count')
        )
            ->where('obs_status', '!=', 0)
            ->where('obs_app_status', '!=', 0)
            ->groupBy('month', 'obs_app_status')
            ->orderBy('month')
            ->get()
            ->map(function ($item) {
                $statuses = [
                    0 => 'Drafted',
                    1 => 'Waiting for Supervisor Action',
                    3 => 'Observation Closed',
                    4 => 'CA Pending',
                    5 => 'EPC E&S Manager Approval',
                    7 => 'EPC E&S Manager Rejected',
                    8 => 'Overdue',
                    9 => 'PC/OE - HSSE Manager Approval',
                    10 => 'PC/OE - HSSE Manager Rejected'
                ];
                $item->status_name = $statuses[$item->obs_app_status] ?? 'Unknown';
                $item->month_name = Carbon::create()->month($item->month)->format('F');
                return $item;
            });
    }
    public function getObservationByRisk()
    {
        return $this->select(
            'obs_risk_id',
            DB::raw('COUNT(*) as count')
        )
            ->where('obs_status', '!=', 0)
            ->where('obs_app_status', '!=', 0)
            ->groupBy('obs_risk_id')
            ->get()
            ->map(function ($riskitem) {
                $riskNames = [
                    1 => 'Low',
                    2 => 'Medium',
                    3 => 'High'
                ];
                $riskitem->risk_name = $riskNames[$riskitem->obs_risk_id] ?? 'Others';
                return $riskitem;
            });
    }
    public function cronststus($taskDetails)
    {
        $currentDate = todayDbdate();
        $obsid = $taskDetails['obs_auto_id'];

        $status_log = [
            "obs_app_status" => '8',
            'cron_sent_date' => $currentDate,
        ];
        return $this->where('obs_auto_id', $obsid)->update($status_log);
    }

    // dashboard
    public static function getObservationCardStatus($company_id = null, $location_id = null, $unit_id = null, $department_id = null)
    {
        $request = request();
        $query = self::query();


        $company = $request->company_id;
        $location = $request->location_id;
        $unit = $request->unit_id;
        $department = $request->department_id;



        if ($company) {
            $decryptedId = decryptId($company);
            $query->where(OBS_MAIN . '.obs_comp_id', $decryptedId);
        }

        if ($location) {
            $decryptedId = decryptId($location);
            $query->where(OBS_MAIN . '.obs_area_id', $decryptedId);
        }

        if ($unit) {
            $decryptedId = decryptId($unit);
            $query->where(OBS_MAIN . '.obs_building_id', $decryptedId);
        }

        if ($department) {
            $decryptedId = decryptId($department);
            $query->where(OBS_MAIN . '.obs_dept_id', $decryptedId);
        }


        return [
            'Observation_total' => $query->clone()->where('obs_status', 1)->count(),
            'Observation_pending_count' => $query->where('obs_app_status', 2)->count(),
        ];
    }
    public function getObservationByMonth(
        $company = null,
        $location = null,
        $unit = null,
        $department = null
    ) {
        $currentYear = Carbon::now()->year;

        $query = self::query()
            ->whereYear(OBS_MAIN . '.created_at', $currentYear)
            ->where(OBS_MAIN . '.obs_status', '!=', 0)
            ->where(OBS_MAIN . '.obs_app_status', '!=', 0);

        if (!empty($company)) {
            $query->where(OBS_MAIN . '.obs_comp_id', decryptId($company));
        }

        if (!empty($location)) {
            $query->where(OBS_MAIN . '.obs_area_id', decryptId($location));
        }

        if (!empty($unit)) {
            $query->where(OBS_MAIN . '.obs_building_id', decryptId($unit));
        }

        if (!empty($department)) {
            $query->where(OBS_MAIN . '.obs_dept_id', decryptId($department));
        }
        // \DB::enableQueryLog();

        return $query->select(
            DB::raw('MONTH(' . OBS_MAIN . '.created_at) as month'),
            DB::raw('COUNT(*) as count')
        )
            ->groupBy(DB::raw('MONTH(' . OBS_MAIN . '.created_at)'))
            ->orderBy(DB::raw('MONTH(' . OBS_MAIN . '.created_at)'))
            ->get();
    }

    public function observationStatusWise($company = null, $location = null, $unit = null, $department = null)
    {

        // dd($request);
        $query = $this->newQuery()
            ->select('obs_app_status', DB::raw('COUNT(*) as count'))
            ->whereNotNull('obs_app_status');


        if ($company) {
            $query->where(OBS_MAIN . '.obs_comp_id', decryptId($company));
        }


        if ($location) {
            $query->where(OBS_MAIN . '.obs_area_id', decryptId($location));
        }

        if ($unit) {
            $query->where(OBS_MAIN . '.obs_building_id', decryptId($unit));
        }

        if ($department) {
            $query->where(OBS_MAIN . '.obs_dept_id', decryptId($department));
        }
        //  \DB::enableQueryLog();

        $results = $query->groupBy('obs_app_status')->pluck('count', 'obs_app_status');
        // dd(\DB::getQueryLog());


        $statusLabels = [
            0  => 'Drafted',
            1  => 'Waiting For Supervisor Action',
            3  => 'Observation Closed',
            4  => 'CA Pending',
            5  => 'EPC E&S Manager Approval',
            7  => 'EPC E&S Manager Rejected',
            8  => 'Overdue',
            9  => 'PC/OE - HSSE Manager Approval',
            10 => 'PC/OE - HSSE Manager Rejected',
            11 => 'PC/OE - HSSE Manager Rejected - Positive/Good Obs',
        ];

        $finalData = [];

        foreach ($statusLabels as $status => $label) {
            $finalData[] = [
                'status' => $status,
                'label'  => $label,
                'count'  => $results->get($status, 0),
            ];
        }

        return $finalData;
    }


    public static function getObservationcount($company_id = null, $location_id = null, $unit_id = null, $department_id = null, $start_date = null, $end_date = null)
    {
        $query = self::query();
        if (!empty($company_id)) {
            $query->where(OBS_MAIN . '.obs_comp_id', decryptId($company_id));
        }

        if (!empty($location_id)) {
            $query->where(OBS_MAIN . '.obs_area_id', decryptId($location_id));
        }

        if (!empty($unit_id)) {
            $query->where(OBS_MAIN . '.obs_building_id', decryptId($unit_id));
        }
        if (!empty($department_id)) {
            $query->where(OBS_MAIN . '.obs_dept_id', decryptId($department_id));
        }

        if (!empty($start_date)) {
            $startDate = Carbon::parse($start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(OBS_MAIN . '.created_at', '>=', $startDate);
        }

        if (!empty($end_date)) {
            $endDate = Carbon::parse($end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(OBS_MAIN . '.created_at', '<=', $endDate);
        }

        $currentDate = date('Y-m-d');

        $baseQuery = (clone $query)
            ->where(OBS_MAIN . '.obs_status', 1);

        $ObservationTotal = (clone $baseQuery)->count();

        $closingCount = (clone $baseQuery)
            ->where(OBS_MAIN . '.obs_app_status', 3)
            ->count();

        $closingPercentage = $ObservationTotal > 0
            ? round(($closingCount / $ObservationTotal) * 100, 2)
            : 0;

        return [
            'observation_total' => $ObservationTotal,
            'observation_closing_count' => $closingCount,
            'observation_closing_percentage' => $closingPercentage
        ];
    }

    public function Observationmonthwise($company_id = null, $location_id = null, $unit_id = null, $department_id = null, $start_date = null, $end_date = null)
    {
        $query = self::query()
            ->where(OBS_MAIN . '.obs_status', '!=', 0);

        if (!empty($company_id)) {
            $query->where(OBS_MAIN . '.obs_comp_id', decryptId($company_id));
        }

        if (!empty($location_id)) {
            $query->where(OBS_MAIN . '.obs_area_id', decryptId($location_id));
        }
        if (!empty($unit_id)) {
            $query->where(OBS_MAIN . '.obs_building_id', decryptId($unit_id));
        }
        if (!empty($department_id)) {
            $query->where(OBS_MAIN . '.obs_dept_id', decryptId($department_id));
        }
        if (!empty($start_date)) {
            $startDate = Carbon::parse($start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(OBS_MAIN . '.created_at', '>=', $startDate);
        }

        if (!empty($end_date)) {
            $endDate = Carbon::parse($end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(OBS_MAIN . '.created_at', '<=', $endDate);
        }
        return $query->select(
            DB::raw('MONTH(' . OBS_MAIN . '.created_at) as month'),
            DB::raw('COUNT(*) as count')
        )
            ->groupBy(DB::raw('MONTH(' . OBS_MAIN . '.created_at)'))
            ->orderBy(DB::raw('MONTH(' . OBS_MAIN . '.created_at)'))
            ->get();
    }


    public function ObservationStatusCount($company_id = null, $location_id = null, $unit_id = null, $department_id = null, $start_date = null, $end_date = null)
    {
        $query = self::query()
            ->where(OBS_MAIN . '.obs_status', 1);
        // Filters
        if (!empty($company_id)) {
            $query->where(OBS_MAIN . '.obs_comp_id', decryptId($company_id));
        }

        if (!empty($location_id)) {
            $query->where(OBS_MAIN . '.obs_area_id', decryptId($location_id));
        }
        if (!empty($unit_id)) {
            $query->where(OBS_MAIN . '.obs_building_id', decryptId($unit_id));
        }
        if (!empty($department_id)) {
            $query->where(OBS_MAIN . '.obs_dept_id', decryptId($department_id));
        }
        if (!empty($start_date)) {
            $startDate = Carbon::parse($start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(OBS_MAIN . '.created_at', '>=', $startDate);
        }

        if (!empty($end_date)) {
            $endDate = Carbon::parse($end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(OBS_MAIN . '.created_at', '<=', $endDate);
        }
        $results = $query
            ->select(
                OBS_MAIN . '.obs_app_status',
                DB::raw('COUNT(*) as total')
            )
            ->groupBy(OBS_MAIN . '.obs_app_status')
            ->pluck('total', 'obs_app_status')
            ->toArray();

        return [
            [
                'status_id' => 0,
                'status' => 'Drafted',
                'count'  => $results[0] ?? 0
            ],
            [
                'status_id' => 1,
                'status' => 'Waiting for Supervisor Action',
                'count'  => $results[1] ?? 0
            ],
            [
                'status_id' => 3,
                'status' => 'Observation Closed',
                'count'  => $results[3] ?? 0
            ],
            [
                'status_id' => 4,
                'status' => 'Pending',
                'count'  => $results[4] ?? 0
            ],
            [
                'status_id' => 5,
                'status' => 'EPC E&S Manager Approval',
                'count'  => $results[5] ?? 0
            ],
            [
                'status_id' => 7,
                'status' => 'EPC E&S Manager Rejected',
                'count'  => $results[7] ?? 0
            ],
            [
                'status_id' => 8,
                'status' => 'Overdue',
                'count'  => $results[8] ?? 0
            ],
            [
                'status_id' => 9,
                'status' => 'PC/OE - HSSE Manager Approval',
                'count'  => $results[9] ?? 0
            ],
            [
                'status_id' => 10,
                'status' => 'PC/OE - HSSE Manager Rejected',
                'count'  => $results[10] ?? 0
            ],
        ];
    }


    public function ObservationCategoryMonthChart($company = null, $location = null, $unit = null, $department_id = null, $start_date = null, $end_date = null)
    {
        $query = DB::table(OBS_MAIN . ' as o')
            ->leftJoin(MAS_HSE_CAT . ' as c', 'c.hse_id', '=', 'o.obs_cat_id')
            ->where('o.trash', 'NO')
            ->where('c.trash', 'NO');

        // 🔹 Filters
        if (!empty($company)) {
            $query->where('o.obs_comp_id', decryptId($company));
        }

        if (!empty($location)) {
            $query->where('o.obs_area_id', decryptId($location));
        }

        if (!empty($unit)) {
            $query->where('o.obs_project_id', decryptId($unit));
        }

        if (!empty($department_id)) {
            $query->where('o.obs_dept_id', decryptId($department_id));
        }

        if (!empty($start_date)) {
            $startDate = Carbon::parse($start_date)->startOfDay();
            $query->where('o.created_at', '>=', $startDate);
        }

        if (!empty($end_date)) {
            $endDate = Carbon::parse($end_date)->endOfDay();
            $query->where('o.created_at', '<=', $endDate);
        }

        $results = $query
            ->select(
                DB::raw('MONTH(o.created_at) as month'),
                DB::raw('MONTHNAME(o.created_at) as month_name'),
                'c.hse_id as category_id',
                'c.hse_cat_desc as category_name',
                DB::raw('COUNT(o.obs_auto_id) as total')
            )
            ->groupBy(
                DB::raw('MONTH(o.created_at)'),
                DB::raw('MONTHNAME(o.created_at)'),
                'c.hse_id',
                'c.hse_cat_desc'
            )
            ->orderBy(DB::raw('MONTH(o.created_at)'))
            ->get();

        $allCategories = DB::table(MAS_HSE_CAT)
            ->where('trash', 'NO')
            ->pluck('hse_cat', 'hse_id');

        $months = [
            1 => "January",
            2 => "February",
            3 => "March",
            4 => "April",
            5 => "May",
            6 => "June",
            7 => "July",
            8 => "August",
            9 => "September",
            10 => "October",
            11 => "November",
            12 => "December"
        ];

        $seriesData = [];

        foreach ($allCategories as $catId => $catName) {

            $data = [];

            foreach ($months as $monthNumber => $monthName) {

                $record = $results->first(function ($item) use ($monthNumber, $catId) {
                    return $item->month == $monthNumber && $item->category_id == $catId;
                });

                $data[] = $record ? (int)$record->total : 0;
            }

            $seriesData[] = [
                'name' => $catName,
                'category_id' => (int) $catId,
                'data' => $data
            ];
        }

        return [
            'categories' => array_values($months),
            'series' => $seriesData
        ];
    }

    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(OBS_MAIN));
    }
}
