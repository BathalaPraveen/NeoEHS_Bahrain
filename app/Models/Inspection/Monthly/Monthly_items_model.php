<?php

namespace App\Models\Inspection\Monthly;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Monthly_items_model extends Model
{
    use  HasFactory;
    protected $table = INS_MON_ITEMS;
    protected $primaryKey = 'insp_item_auto_id';
    protected $fillable = [
        'insp_item_auto_id',
        'insp_atar_uni_id',
        'fk_insp_main_auto_id',
        'fk_item_cat_id',
        'fk_item_subcat_id',
        'fk_item_subcatdata_id',
        'insp_reporter_type_id',
        'insp_reporter_id',
        'insp_reporter_desg_id',
        'insp_owner_id',
        'insp_owner_eng',
        'insp_epc_id',
        'insp_comp_id',
        'insp_area_id',
        'insp_building_id',
        'insp_project_id',
        'insp_dept_id',
        'insp_report_datetime',
        'insp_cat_id',
        'insp_date',
        'insp_desc',
        'insp_item_condition',
        'send_to_atar',
        'insp_status',
        'insp_app_status',
        'closed_date',
        'is_closed',
        'created_at',
        'updated_at',
        'insp_owner_eng',
        'insp_supervisor_id',
        'insp_supervisor_type_id',
        'insp_supervisor_risk_id',
        'insp_supervisor_desc',
        'insp_supervisor_date',
        'insp_assigner_target_date',
        'insp_hsse_es_appr_rej_date',
        'insp_assigner_type_id',
        'insp_assigner_id',
        'insp_final_tar_date_time',
        'cron_sent_date',
        'trash',
    ];
    protected $attributes = [
        'insp_status' => '1',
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
        $userid =   $user->id;
        $inspPermission = PERMIS;

        $query = $this->select(
            INS_MON_ITEMS . '.*',
            DB::raw("CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
            DB::raw("CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END AS location_name"),
            DB::raw("CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END AS unit_name"),
            DB::raw("CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END AS department_name"),
            DB::raw("CASE WHEN " . INS_CAT . ".category_status = '0' THEN NULL ELSE " . INS_CAT . ".category END AS category"),
            DB::raw("CASE WHEN " . PRO . ".status = '0' THEN NULL ELSE " . PRO . ".project_name END AS project_name")
        );

        $query = $query->leftJoin(COMP, INS_MON_ITEMS . '.insp_comp_id', '=', COMP . '.id');
        $query = $query->leftJoin(LOC, INS_MON_ITEMS . '.insp_area_id', '=', LOC . '.id');
        $query = $query->leftJoin(DEPT, INS_MON_ITEMS . '.insp_dept_id', '=', DEPT . '.id');
        $query = $query->leftJoin(UNT, INS_MON_ITEMS . '.insp_building_id', '=', UNT . '.id');
        $query = $query->leftJoin(INS_CAT, INS_MON_ITEMS . '.fk_item_cat_id', '=', INS_CAT . '.id');
        $query = $query->leftJoin(PRO, INS_MON_ITEMS . '.insp_project_id', '=', PRO . '.id');

        if (in_array($user_type, $inspPermission['view_supadmin'])) {
            $query->where(INS_MON_ITEMS . '.insp_status', '1');
        } elseif (in_array($user_type, $inspPermission['view_ad'])) {
            $query->where(INS_MON_ITEMS . '.insp_status', '1');
            $query->where(INS_MON_ITEMS . '.insp_comp_id', $user_clid);
        } elseif (in_array($user_type, $inspPermission['view_assigner'])) {
            $query->where(INS_MON_ITEMS . '.insp_status', '1');
        } elseif (in_array($user_type, $inspPermission['fix'])) {
            $query->where(INS_MON_ITEMS . '.insp_status', '1')
                ->where(function ($query) use ($userid) {
                    $query->orWhere(INS_MON_ITEMS . '.insp_assigner_id', $userid)
                        ->orWhere(INS_MON_ITEMS . '.insp_reporter_id', $userid);
                });
        } elseif (in_array($user_type, $inspPermission['approve'])) {
            $query->where(INS_MON_ITEMS . '.insp_status', '1');
        } elseif (in_array($user_type, $inspPermission['approve_final'])) {
            $query->where(INS_MON_ITEMS . '.insp_status', '1');
        }  else {
            $query->where(INS_MON_ITEMS . '.insp_status', '1')
                 ->where(function ($q) use ($userid) {
            $q->where(INS_MON_ITEMS . '.insp_reporter_id', $userid)
              ->orWhere(INS_MON_ITEMS . '.insp_assigner_id', $userid);
            });
        }

        $query->where(INS_MON_ITEMS . '.insp_app_status', '!=', '0');
        $query->where(INS_MON_ITEMS . '.send_to_atar', '1');

        if (!empty($request->search['value'])) {
            $search = $request->search['value'];
            $query->where(function ($query) use ($search) {
                $query
                    ->orWhere(INS_MON_ITEMS . '.insp_atar_uni_id', 'LIKE', '%' . $search . '%')
                    ->orWhere(COMP . '.company_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(LOC . '.location_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(UNT . '.unit_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(DEPT . '.department_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(PRO . '.project_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(INS_MON_ITEMS . '.insp_report_datetime', DBdatetimeformat($search))
                    ->orWhere(INS_CAT . '.category', 'LIKE', '%' . $search . '%');
            });
        }

        if ($request->has('cont_company') && $request->cont_company) {
            $query->where(INS_MON_ITEMS . '.insp_comp_id', decryptId($request->cont_company));
        }
        if ($request->has('cont_location') && $request->cont_location) {
            $query->where(INS_MON_ITEMS . '.insp_area_id', decryptId($request->cont_location));
        }
        if ($request->has('cont_unit') && $request->cont_unit) {
            $query->where(INS_MON_ITEMS . '.insp_building_id', decryptId($request->cont_unit));
        }
        if ($request->has('cont_dept') && $request->cont_dept) {
            $query->where(INS_MON_ITEMS . '.insp_dept_id', decryptId($request->cont_dept));
        }
        if ($request->has('insp_project_id') && $request->insp_project_id) {
            $query->where(INS_MON_ITEMS . '.insp_project_id', decryptId($request->insp_project_id));
        }
        if ($request->has('insp_cat_id') && $request->insp_cat_id) {
            $query->where(INS_MON_ITEMS . '.fk_item_cat_id', decryptId($request->insp_cat_id));
        }
        if ($request->has('insp_risk_id') && $request->insp_risk_id) {
            $query->where(INS_MON_ITEMS . '.insp_supervisor_risk_id', decryptId($request->insp_risk_id));
        }

        if ($request->filled('start_date')) {
            $startDate = Carbon::createFromFormat('d-m-Y', $request->start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');
            $query->where(INS_MON_ITEMS . '.created_at', '>=', $startDate);
        }

        if ($request->filled('end_date')) {
            $endDate = Carbon::createFromFormat('d-m-Y', $request->end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');
            $query->where(INS_MON_ITEMS . '.created_at', '<=', $endDate);
        }

        if ($request->has('insp_app_status') && ($request->insp_app_status != '')) {
            $query->where(INS_MON_ITEMS . '.insp_app_status', $request->insp_app_status);
        }
        if ($request->has('main_status') && ($request->main_status != '')) {
            $query->where(INS_MON_ITEMS . '.is_closed', $request->main_status);
        }

        //Dasboard Filter

        if ($request->has('dashboard_comp') && $request->dashboard_comp) {
            $query->where(INS_MON_ITEMS . '.insp_comp_id', decryptId($request->dashboard_comp));
        }
        if ($request->has('dashboard_unit') && $request->dashboard_unit) {
            $query->where(INS_MON_ITEMS . '.insp_building_id', decryptId($request->dashboard_unit));
        }
        if ($request->has('dashboard_loc') && $request->dashboard_loc) {
            $query->where(INS_MON_ITEMS . '.insp_area_id', decryptId($request->dashboard_loc));
        }
        if ($request->has('dashboard_dept') && $request->dashboard_dept) {
            $query->where(INS_MON_ITEMS . '.insp_dept_id', decryptId($request->dashboard_dept));
        }
         if ($request->filled('dashboard_start_date')) {
            $startDate = Carbon::createFromFormat('d-m-Y', $request->dashboard_start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');
            $query->where(INS_MON_ITEMS . '.created_at', '>=', $startDate);
        }

        if ($request->filled('dashboard_end_date')) {
            $endDate = Carbon::createFromFormat('d-m-Y', $request->dashboard_end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');
            $query->where(INS_MON_ITEMS . '.created_at', '<=', $endDate);
        }
        if ($request->has('dashboard_month') && $request->dashboard_month) {
            $month = date('m', strtotime($request->dashboard_month));
            $query->whereMonth(INS_MON_ITEMS . '.created_at', $month);
        }
       if ($request->has('dashboard_is_closed') && !is_null($request->dashboard_is_closed)) {
            $query->where(INS_MON_ITEMS . '.is_closed', $request->dashboard_is_closed);
        }

        if ($request->has('dashboard_insp_supervisor_risk_id') && !is_null($request->dashboard_insp_supervisor_risk_id)) {
            $query->where(INS_MON_ITEMS . '.insp_supervisor_risk_id', $request->dashboard_insp_supervisor_risk_id);
        }

        if ($request->has('dashboard_risktype') && $request->dashboard_risktype) {
            $query->where(INS_MON_ITEMS . '.insp_type_id', $request->dashboard_risktype);
        }

        if ($request->has('dashboardriskrating') && ($request->dashboardriskrating != '')) {
            $query->where(INS_MON_ITEMS . '.insp_supervisor_risk_id', $request->dashboardriskrating);
        }

        if ($request->has('ins_app_status') && $request->ins_app_status) {
            $query->where(INS_MON_ITEMS . '.insp_app_status', $request->ins_app_status);
        }

        $org_total_counts = $query->count();

        $query->orderBy('insp_item_auto_id', 'DESC');
        if ($request->length != -1) {
            $query->offset($request->start)->limit($request->length);
        }
        $data = $query->get();

        foreach ($data as $row) {
            $row->status_text = getInspStatus($row->insp_app_status);
        }

        $datas = array(
            'data' => $data,
            'total_records' => $org_total_counts,
            'filter_records' => $org_total_counts,
        );
        return $datas;
    }

    public function getitems($ins_auto_id)
    {
        return $this->select('*')
            ->where('fk_insp_main_auto_id', '=', $ins_auto_id)
            ->get();
    }

    public function deleterecord($id)
    {
        $update_data = array(
            'insp_status' => '0',
            'trash' => 'YES',
        );
        return $this->where('insp_item_auto_id', $id)->update($update_data);
    }
    public function itemstore($data)
    {
        $request = request();
        // dd($request);
        $uniqueinspNumber = null;
        if ($data['is_checked'] == 1) {
            $projNameThreeLetters = 'INS';
            $areaShortName = getLocationname(decryptId($request->cont_location));
            $areaShortTwoLetters = strtoupper(substr($areaShortName, 0, 2));
            $building_block_dirName = getUnitname(decryptId($request->cont_unit));
            $blockFirstLetter = strtoupper(substr($building_block_dirName, 0, 1));

            $lastRow = DB::table(INS_MON_ITEMS)
                ->where('send_to_atar', '1')
                ->orderBy('insp_item_auto_id', 'desc')
                ->first();

            $maxid = $lastRow ? $lastRow->insp_item_auto_id : 0;
            $maxid = $maxid + 1;
            $returnId = str_pad($maxid, 4, '0', STR_PAD_LEFT);
            $uniqueinspNumber = $projNameThreeLetters . '-' . 'ATAR' . '-' . $areaShortTwoLetters . $blockFirstLetter . '-' . $returnId;
        }

        $insert_array = array(
            'insp_atar_uni_id' => $data['is_checked'] == 1 ? $uniqueinspNumber : null,
            'insp_reporter_id' => $request->ins_reporter_id,
            'insp_reporter_type_id' => $request->ins_reporter_role_id,
            'insp_reporter_desg_id' => $request->user_desgination_id,
            'insp_report_datetime' => DBdatetimeformat($request->ins_report_datetime),
            'insp_owner_id' => $request->owner ?? null,
            'insp_owner_eng' => $request->ins_owner_eng ?? null,
            'insp_epc_id' => $request->ins_epc_id ?? null,
            'insp_comp_id' => decryptId($request->cont_company) ?? null,
            'insp_area_id' => decryptId($request->cont_location) ?? null,
            'insp_building_id' => decryptId($request->cont_unit) ?? null,
            'insp_dept_id' => decryptId($request->cont_dept) ?? null,
            'insp_project_id' => decryptId($request->ins_project_id) ?? null,
            'fk_item_cat_id' => $request->ins_cat_id ?? null,
            'insp_date' => $request->ins_date ? DBdateformat($request->ins_date) : null,
            'insp_desc' => $data['notes'],
            'fk_insp_main_auto_id' => $data['inspection_id'],
            'fk_item_subcat_id' => $data['sub_category_id'],
            'fk_item_subcatdata_id' => $data['sub_category_data_id'],
            'insp_item_condition' => $data['selection'],
            'send_to_atar' => $data['is_checked'],
            'insp_app_status' => $request->action_type,
        );
        // dd($insert_array);
        return $this->create($insert_array);
    }



    public function itemupdate($insp_item_auto_id, $data)
    {
        $request = request();

        $update_array = [

            'insp_reporter_id' => $request->ins_reporter_id,
            'insp_reporter_desg_id' => $request->ins_reporter_desg_id,
            'insp_report_datetime' => DBdatetimeformat($request->insp_report_datetime),
            'insp_date' => DBdateformat($request->ins_date),
            'insp_desc' => $data['notes'],
            'fk_insp_main_auto_id' => $data['inspection_id'],
            'fk_item_subcat_id' => $data['sub_category_id'],
            'fk_item_subcatdata_id' => $data['sub_category_data_id'],
            'insp_item_condition' => $data['selection'],
            'send_to_atar' => $data['is_checked'],
            'insp_app_status' => $request->action_type,
        ];
        return $this->where('insp_item_auto_id', $insp_item_auto_id)->update($update_array);
    }



    public function monthlyaction($id)
    {
        $request = request();
        $cronDate = todayDbdate();
        $update_array = array(
            "insp_assigner_ca_submitted_date" => $cronDate,
            'insp_app_status' => 5,
            'insp_assigner_desc' => $request->insp_assigner_desc,
        );
        return $this->where('insp_item_auto_id', $id)->update($update_array);
    }
    public function monthlyapprove($id)
    {
        $request = request();
        if ($request->approve == "Approve") {
            $update_array = array(
                'insp_app_status' => 3,
                'insp_hsse_es_id' => $request->fk_insp_so_login_id,
                'insp_hsse_es_type_id' => $request->fk_insp_so_role_id,
                'insp_hsse_es_appr_rej_desc' => $request->insp_hsse_es_type_id,
                'insp_hsse_es_appr_rej_date' => now(),
                'is_closed' => '1',
            );
        } elseif ($request->reject == "Reject") {
            $update_array = array(
                'insp_app_status' => 7,
                'insp_hsse_es_id' => $request->fk_insp_so_login_id,
                'insp_hsse_es_type_id' => $request->fk_insp_so_role_id,
                'insp_hsse_es_appr_rej_desc' => $request->insp_hsse_es_type_id,
                'insp_hsse_es_appr_rej_date' => now(),

            );
        }
        $createdRecord = $this->where('insp_item_auto_id', $id)->update($update_array);
        return $createdRecord;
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
        $inspPermission = PERMIS;
        $query = $this->select(
            INS_MON_ITEMS . '.*',
            DB::raw("CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
            DB::raw("CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END AS location_name"),
            DB::raw("CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END AS unit_name"),
            DB::raw("CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END AS department_name"),
            DB::raw("CASE WHEN " . INS_CAT . ".category_status = 'N' THEN NULL ELSE " . INS_CAT . ".category END AS category"),
            DB::raw("CASE WHEN " . PRO . ".status = '0' THEN NULL ELSE " . PRO . ".project_name END AS project_name")
        );

        $query = $query->leftJoin(COMP, INS_MON_ITEMS . '.insp_comp_id', '=', COMP . '.id')
            ->leftJoin(LOC, INS_MON_ITEMS . '.insp_area_id', '=', LOC . '.id')
            ->leftJoin(DEPT, INS_MON_ITEMS . '.insp_dept_id', '=', DEPT . '.id')
            ->leftJoin(UNT, INS_MON_ITEMS . '.insp_building_id', '=', UNT . '.id')
            ->leftJoin(INS_CAT, INS_MON_ITEMS . '.fk_item_cat_id', '=', INS_CAT . '.id')
            ->leftJoin(PRO, INS_MON_ITEMS . '.insp_project_id', '=', PRO . '.project_id');

        if (in_array($user_type, $inspPermission['view_supadmin'])) {
            $query->where(INS_MON_ITEMS . '.insp_status', '1');
        } elseif (in_array($user_type, $inspPermission['view_ad'])) {
            $query->where(INS_MON_ITEMS . '.insp_status', '1');
            $query->where(INS_MON_ITEMS . '.insp_comp_id', $user_clid);
        } elseif (in_array($user_type, $inspPermission['view_assigner'])) {
            $query->where(INS_MON_ITEMS . '.insp_status', '1');
        } elseif (in_array($user_type, $inspPermission['fix'])) {
            $query->where(INS_MON_ITEMS . '.insp_status', '1')
                ->where(function ($query) use ($userid) {
                    $query->orWhere(INS_MON_ITEMS . '.insp_assigner_id', $userid)
                        ->orWhere(INS_MON_ITEMS . '.insp_reporter_id', $userid);
                });
        } elseif (in_array($user_type, $inspPermission['approve'])) {
            $query->where(INS_MON_ITEMS . '.insp_status', '1');
        } elseif (in_array($user_type, $inspPermission['approve_final'])) {
            $query->where(INS_MON_ITEMS . '.insp_status', '1');
        }  else {
            $query->where(INS_MON_ITEMS . '.insp_status', '1')
                 ->where(function ($q) use ($userid) {
            $q->where(INS_MON_ITEMS . '.insp_reporter_id', $userid)
              ->orWhere(INS_MON_ITEMS . '.insp_assigner_id', $userid);
            });
        }
        $query->where(INS_MON_ITEMS . '.insp_app_status', '!=', '0');
        $query->where(INS_MON_ITEMS . '.send_to_atar', '1');

        if (!empty($request->search)) {
            $search = $request->search;
            $query->where(function ($query) use ($search) {
                $query
                    ->orWhere(INS_MON_ITEMS . '.insp_atar_uni_id', 'LIKE', '%' . $search . '%')
                    ->orWhere(COMP . '.company_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(LOC . '.location_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(UNT . '.unit_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(DEPT . '.department_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(PRO . '.project_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(INS_MON_ITEMS . '.insp_report_datetime', DBdatetimeformat($search))
                    ->orWhere(INS_CAT . '.category', 'LIKE', '%' . $search . '%');
            });
        }
        if ($request->has('cont_company') && $request->cont_company) {
            $query->where(INS_MON_ITEMS . '.insp_comp_id', decryptId($request->cont_company));
        }
        if ($request->has('cont_location') && $request->cont_location) {
            $query->where(INS_MON_ITEMS . '.insp_area_id', decryptId($request->cont_location));
        }
        if ($request->has('cont_unit') && $request->cont_unit) {
            $query->where(INS_MON_ITEMS . '.insp_building_id', decryptId($request->cont_unit));
        }
        if ($request->has('cont_dept') && $request->cont_dept) {
            $query->where(INS_MON_ITEMS . '.insp_dept_id', decryptId($request->cont_dept));
        }
        if ($request->has('insp_project_id') && $request->insp_project_id) {
            $query->where(INS_MON_ITEMS . '.insp_project_id', decryptId($request->insp_project_id));
        }
        if ($request->has('insp_cat_id') && $request->insp_cat_id) {
            $query->where(INS_MON_ITEMS . '.fk_item_cat_id', decryptId($request->insp_cat_id));
        }
        if ($request->has('insp_risk_id') && $request->insp_risk_id) {
            $query->where(INS_MON_ITEMS . '.insp_supervisor_risk_id', decryptId($request->insp_risk_id));
        }
        if ($request->filled('start_date')) {
            $startDate = Carbon::createFromFormat('d-m-Y', $request->start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');
            $query->where(INS_MON_ITEMS . '.created_at', '>=', $startDate);
        }
        if ($request->filled('end_date')) {
            $endDate = Carbon::createFromFormat('d-m-Y', $request->end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');
            $query->where(INS_MON_ITEMS . '.created_at', '<=', $endDate);
        }
        if ($request->has('insp_app_status') && ($request->insp_app_status != '')) {
            $query->where(INS_MON_ITEMS . '.insp_app_status', $request->insp_app_status);
        }
        if ($request->has('main_status') && ($request->main_status != '')) {
            $query->where(INS_MON_ITEMS . '.is_closed', $request->main_status);
        }

        //Dasboard Filter
        if ($request->has('dashboard_comp') && $request->dashboard_comp) {
            $query->where(INS_MON_ITEMS . '.insp_comp_id', decryptId($request->dashboard_comp));
        }
        if ($request->has('dashboard_unit') && $request->dashboard_unit) {
            $query->where(INS_MON_ITEMS . '.insp_building_id', decryptId($request->dashboard_unit));
        }
        if ($request->has('dashboard_loc') && $request->dashboard_loc) {
            $query->where(INS_MON_ITEMS . '.insp_area_id', decryptId($request->dashboard_loc));
        }
        if ($request->has('dashboard_dept') && $request->dashboard_dept) {
            $query->where(INS_MON_ITEMS . '.insp_dept_id', decryptId($request->dashboard_dept));
        }
         if ($request->filled('dashboard_start_date')) {
            $startDate = Carbon::createFromFormat('d-m-Y', $request->dashboard_start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');
            $query->where(INS_MON_ITEMS . '.created_at', '>=', $startDate);
        }

        if ($request->filled('dashboard_end_date')) {
            $endDate = Carbon::createFromFormat('d-m-Y', $request->dashboard_end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');
            $query->where(INS_MON_ITEMS . '.created_at', '<=', $endDate);
        }
        if ($request->has('dashboard_month') && $request->dashboard_month) {
            $month = date('m', strtotime($request->dashboard_month));
            $query->whereMonth(INS_MON_ITEMS . '.created_at', $month);
        }
       if ($request->has('dashboard_is_closed') && !is_null($request->dashboard_is_closed)) {
            $query->where(INS_MON_ITEMS . '.is_closed', $request->dashboard_is_closed);
        }

        if ($request->has('dashboard_insp_supervisor_risk_id') && !is_null($request->dashboard_insp_supervisor_risk_id)) {
            $query->where(INS_MON_ITEMS . '.insp_supervisor_risk_id', $request->dashboard_insp_supervisor_risk_id);
        }

        if ($request->has('dashboard_risktype') && $request->dashboard_risktype) {
            $query->where(INS_MON_ITEMS . '.insp_type_id', $request->dashboard_risktype);
        }

        if ($request->has('dashboardriskrating') && ($request->dashboardriskrating != '')) {
            $query->where(INS_MON_ITEMS . '.insp_supervisor_risk_id', $request->dashboardriskrating);
        }

        if ($request->has('dashboard_status') && $request->dashboard_status) {
            $query->where(INS_MON_ITEMS . '.insp_app_status', $request->dashboard_status);
        }

        $query->orderBy(INS_MON_ITEMS . '.insp_item_auto_id', 'DESC');
        $data = $query->get();

        foreach ($data as $row) {
            $row->status_text = getInspStatus($row->insp_app_status);
        }

        return $data;
    }


    public function monthlyitemstatus($id)
    {
        $request = request();
        $givenDate = DBdateformat($request->insp_assigner_target_date);
        $currenttime = currenttime();
        $currentdate = todayDbdate();
        $timestamp1 = strtotime($givenDate);
        $timestamp2 = strtotime($currentdate);

        $update_array = array(

            'insp_supervisor_id' =>  $request->supperviser_reporter_id,
            'insp_supervisor_type_id' => $request->insp_reporter_id,
            'insp_supervisor_risk_id' => $request->insp_risk_id,
            'insp_supervisor_desc' => $request->assigner_desc,
            'insp_supervisor_date' => $currentdate,
            'insp_assigner_target_date' => $givenDate,
            'insp_assigner_type_id' => $request->assigner_type_id,
            'insp_assigner_id' => decryptId($request->insp_assigner_id),
            "insp_final_tar_date_time" => DBdateformat($givenDate),
            "insp_app_status" => '4',
        );
        return $this->where('insp_item_auto_id', $id)->update($update_array);
    }

    public function selectOne($ins_auto_id)
    {
        $data = $this->select(INS_MON_ITEMS . '.*')
            ->where(INS_MON_ITEMS . '.fk_insp_main_auto_id', $ins_auto_id)
            ->get();
        return $data;
    }


    public function monthlyInspectionRiskwise()
    {
        return $this->select(
            'insp_supervisor_risk_id',
            DB::raw('COUNT(*) as count')
        )
            ->where('insp_status', '!=', 0)
            ->groupBy('insp_supervisor_risk_id')
            ->get()
            ->map(function ($riskitem) {
                $riskNames = [
                    1 => 'Low',
                    2 => 'Medium',
                    3 => 'High'
                ];


                $riskitem->risk_name = $riskNames[$riskitem->insp_supervisor_risk_id] ?? 'Others';
                return $riskitem;
            });
    }


    public function monthlyStatusCount()
    {
        $insp = $this->selectRaw("
                    SUM(CASE WHEN is_closed = '1' THEN 1 ELSE 0 END) as Closed,
                    SUM(CASE WHEN is_closed = '0' THEN 1 ELSE 0 END) as Open
                ")
            ->where('insp_status', '!=', 'N')
            ->first(); // use first() instead of get() for single row

        if (empty($insp->Closed) && empty($insp->Open)) {
            $insp_status = [];
        } else {
            $insp_status = [
                ['status' => 'Open',   'value' => !empty($insp->Open) ? (int)$insp->Open : 0],
                ['status' => 'Closed', 'value' => !empty($insp->Closed) ? (int)$insp->Closed : 0],
            ];
        }

        return $insp_status;
    }

    public function inspectionataropenclosedStatusCount(
            $company_id = null,
            $location_id = null,
            $unit_id = null,
            $department_id = null,
            $start_date = null,
            $end_date = null
        ) {

            $query = self::query()
                ->where(INS_MON_ITEMS . '.trash', 'NO')
                ->where(INS_MON_ITEMS . '.insp_status', '1') // match list()
                ->where(INS_MON_ITEMS . '.insp_app_status', '!=', '0') // ADD THIS
                ->where(INS_MON_ITEMS . '.send_to_atar', '1'); // ADD THIS

            // Company Filter
            if (!empty($company_id)) {
                $query->where(INS_MON_ITEMS . '.insp_comp_id', decryptId($company_id));
            }

            // Department Filter
            if (!empty($department_id)) {
                $query->where(INS_MON_ITEMS . '.insp_dept_id', decryptId($department_id));
            }

            // Date Filters
            if (!empty($start_date)) {
                $query->where(
                    INS_MON_ITEMS . '.created_at',
                    '>=',
                    Carbon::parse($start_date)->startOfDay()
                );
            }

            if (!empty($end_date)) {
                $query->where(
                    INS_MON_ITEMS . '.created_at',
                    '<=',
                    Carbon::parse($end_date)->endOfDay()
                );
            }

            $results = $query
                ->select(
                    INS_MON_ITEMS . '.is_closed',
                    DB::raw('COUNT(*) as total')
                )
                ->groupBy(INS_MON_ITEMS . '.is_closed')
                ->pluck('total', 'is_closed')
                ->toArray();

            return [
                [
                    'status' => 'Open',
                    'count'  => $results['0'] ?? 0
                ],
                [
                    'status' => 'Closed',
                    'count'  => $results['1'] ?? 0
                ]
            ];
        }


    public function inspectionriskratingStatusCount(
        $company_id = null,
        $location_id = null,
        $unit_id = null,
        $department_id = null,
        $start_date = null,
        $end_date = null
    ) {

        $query = self::query()
            ->where(INS_MON_ITEMS . '.trash', 'NO')
            ->where(INS_MON_ITEMS . '.insp_status', '!=', 0);

        // Company Filter
        if (!empty($company_id)) {
            $query->where(INS_MON_ITEMS . '.insp_comp_id', decryptId($company_id));
        }

        // Department Filter
        if (!empty($department_id)) {
            $query->where(INS_MON_ITEMS . '.insp_dept_id', decryptId($department_id));
        }

        // Date Filters
        if (!empty($start_date)) {
            $query->where(
                INS_MON_ITEMS . '.created_at',
                '>=',
                Carbon::parse($start_date)->startOfDay()
            );
        }

        if (!empty($end_date)) {
            $query->where(
                INS_MON_ITEMS . '.created_at',
                '<=',
                Carbon::parse($end_date)->endOfDay()
            );
        }

        $results = $query
            ->select(
                INS_MON_ITEMS . '.insp_supervisor_risk_id',
                DB::raw('COUNT(*) as total')
            )
            ->groupBy(INS_MON_ITEMS . '.insp_supervisor_risk_id')
            ->pluck('total', 'insp_supervisor_risk_id')
            ->toArray();

        return [
            [
                'status' => 'Low',
                'count'  => $results[1] ?? 0
            ],
            [
                'status' => 'Medium',
                'count'  => $results[2] ?? 0
            ],
            [
                'status' => 'High',
                'count'  => $results[3] ?? 0
            ]
        ];
    }


   public function inspectionatarStatusCount(
    $company_id = null,
    $location_id = null,
    $unit_id = null,
    $department_id = null,
    $start_date = null,
    $end_date = null
) {

    $query = self::query()
        ->where(INS_MON_ITEMS . '.trash', 'NO')
        ->where(INS_MON_ITEMS . '.insp_status', '!=', 0);

    // Company Filter
    if (!empty($company_id)) {
        $query->where(INS_MON_ITEMS . '.insp_comp_id', decryptId($company_id));
    }

    // Department Filter
    if (!empty($department_id)) {
        $query->where(INS_MON_ITEMS . '.insp_dept_id', decryptId($department_id));
    }

    // Date Filters
    if (!empty($start_date)) {
        $query->where(
            INS_MON_ITEMS . '.created_at',
            '>=',
            Carbon::parse($start_date)->startOfDay()
        );
    }

    if (!empty($end_date)) {
        $query->where(
            INS_MON_ITEMS . '.created_at',
            '<=',
            Carbon::parse($end_date)->endOfDay()
        );
    }

    $results = $query
        ->select(
            INS_MON_ITEMS . '.insp_app_status',
            DB::raw('COUNT(*) as total')
        )
        ->groupBy(INS_MON_ITEMS . '.insp_app_status')
        ->pluck('total', 'insp_app_status')
        ->toArray();

    return [
        [
            'status' => 'Waiting for CA Assign',
            'count'  => $results[1] ?? 0
        ],
        [
            'status' => 'Inspection Closed',
            'count'  => $results[3] ?? 0
        ],
        [
            'status' => 'CA Pending',
            'count'  => $results[4] ?? 0
        ],
        [
            'status' => 'Waiting for Approval',
            'count'  => $results[5] ?? 0
        ],
        [
            'status' => 'CA Rejected',
            'count'  => $results[7] ?? 0
        ],
        [
            'status' => 'Overdue',
            'count'  => $results[8] ?? 0
        ]
    ];
}




    public function getInspAppStatusCounts()
    {
        return $this->select(
            DB::raw('MONTH(created_at) as month'),
            DB::raw('insp_app_status'),
            DB::raw('COUNT(*) as count')
        )
            ->where('insp_status', '!=', '0')
            ->groupBy('month', 'insp_app_status')
            ->get()
            ->map(function ($item) {
                $statuses = [
                    1 => 'Waiting for CA Assign',
                    3 => 'Inspection Closed',
                    4 => 'CA Pending',
                    5 => 'Waiting for Approval',
                    7 => 'CA Rejected',
                    8 => 'Overdue'
                ];
                $item->status_name = $statuses[$item->insp_app_status] ?? 'Unknown';
                return [
                    'status' => $item->status_name,
                    'value' => (int) $item->count,
                ];
            });
    }

    public function cronststus($taskDetails)
    {
        $currentDate = todayDbdate();
        $incid = $taskDetails['insp_item_auto_id'];
        $status_log = [
            "insp_app_status" => '8',
            'cron_sent_date' => $currentDate,
        ];
        return $this->where('insp_item_auto_id', $incid)->update($status_log);
    }

    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(INS_MON_ITEMS));
    }
}
