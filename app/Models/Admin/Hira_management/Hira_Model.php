<?php

namespace App\Models\Admin\Hira_management;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Hira_Model extends Model
{
    use  HasFactory;
    protected $table = HIRA_MAIN;
    protected $primaryKey = 'main_auto_id';
   protected $fillable = [
    'hirarc_unique_id',
    'hira_no',
    'fk_company_id',
    'fk_location_id',
    'fk_unit_id',
    'fk_department_id',
    'fk_project_id',
    'reporter_id',
    'reporter_role_id',
    'reporter',
    'reporter_designation',
    'reporter_designation_id',
    'reported_datetime',
    'review_by',
    'activity_details',
    'hira_issue_no',
    'hira_issue_date',
    'hira_revision_no',
    'hira_revision_date',
    'reported_hod_id',
    'hod_reason',
    'hod_reported_datetime',
    'reported_hsse_id',
    'hsse_reason',
    'hsse_reported_datetime',
    'hirarc_flow_status',
    'hirarc_status',
    'is_rejected',
    'trash',
];

    protected $attributes = [
        'hirarc_status' => '1',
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
        $Hira_status = Hira_status;

        $query = $this->select(
            HIRA_MAIN . '.*',
            DB::raw("CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
            DB::raw("CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END AS location_name"),
            DB::raw("CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END AS unit_name"),
            DB::raw("CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END AS department_name"),
            DB::raw("CASE WHEN " . PRO . ".status = '0' THEN NULL ELSE " . PRO . ".project_name END AS project_name"),
        );

        $query = $query->leftJoin(COMP, HIRA_MAIN . '.fk_company_id', '=', COMP . '.id');
        $query = $query->leftJoin(LOC, HIRA_MAIN . '.fk_location_id', '=', LOC . '.id');
        $query = $query->leftJoin(DEPT, HIRA_MAIN . '.fk_department_id', '=', DEPT . '.id');
        $query = $query->leftJoin(UNT, HIRA_MAIN . '.fk_unit_id', '=', UNT . '.id');
        $query = $query->leftJoin(PRO, HIRA_MAIN . '.fk_project_id', '=', PRO . '.id');
        $query->leftJoin(HIRA_RISK . ' as hr', function ($join) {
            $join->on(HIRA_MAIN . '.main_auto_id', '=', 'hr.fk_hirarc_main_id')
                ->whereRaw('hr.rp_auto_id = (
                    SELECT MAX(x.rp_auto_id)
                    FROM ' . HIRA_RISK . ' x
                    WHERE x.fk_hirarc_main_id = ' . HIRA_MAIN . '.main_auto_id
                )');
        });


        // Permission-based filters
        if (in_array($user_type, $Permission['view_supadmin'])) {
            $query->where(HIRA_MAIN . '.hirarc_status', '1');
        } elseif (in_array($user_type, $Permission['view_ad'])) {
            $query->where(HIRA_MAIN . '.hirarc_status', '1');
            $query->where(HIRA_MAIN . '.fk_company_id', $user_clid);
        } elseif (in_array($user_type, $Permission['reviewer'])) {
            $query->where(HIRA_MAIN . '.hirarc_status', '1');
            $query->where(HIRA_MAIN . '.fk_company_id', $user_clid);
        } elseif (in_array($user_type, $Permission['verifier'])) {
            $query->where(HIRA_MAIN . '.hirarc_status', '1');
            $query->where(HIRA_MAIN . '.fk_company_id', $user_clid);
        } else {
            $query->where(HIRA_MAIN . '.hirarc_status', '1')
                ->where(HIRA_MAIN . '.reporter_id', $userid);
        }

        // Search
      if (!empty($request->search['value'])) {
            $search = $request->search['value'];
            $query->where(function ($query) use ($search) {
                $query->orWhere(HIRA_MAIN . '.hirarc_unique_id', 'LIKE', '%' . $search . '%')
                    ->orWhere(COMP . '.company_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(LOC . '.location_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(UNT . '.unit_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(DEPT . '.department_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(HIRA_MAIN . '.hira_no', 'LIKE', '%' . $search . '%');
            });
        }


        // Filters

        if ($request->has('cont_company') && $request->cont_company) {
            $query->where(HIRA_MAIN . '.fk_company_id', decryptId($request->cont_company));
        }

        if ($request->has('cont_location') && $request->cont_location) {
            $query->where(HIRA_MAIN . '.fk_location_id', decryptId($request->cont_location));
        }
        if ($request->has('cont_unit') && $request->cont_unit) {
            $query->where(HIRA_MAIN . '.fk_unit_id', decryptId($request->cont_unit));
        }
        if ($request->has('cont_dept') && $request->cont_dept) {
            $query->where(HIRA_MAIN . '.fk_department_id', decryptId($request->cont_dept));
        }
        if ($request->has('fk_project_id') && $request->fk_project_id) {
            $query->where(HIRA_MAIN . '.fk_project_id', decryptId($request->fk_project_id));
        }


        // Date filters
        if ($request->has('start_date') && !empty($request->start_date)) {
            $startDate = Carbon::parse($request->start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(HIRA_MAIN . '.created_at', '>=', $startDate);
        }

        if ($request->has('end_date') && !empty($request->end_date)) {
            $endDate = Carbon::parse($request->end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(HIRA_MAIN . '.created_at', '<=', $endDate);
        }

        // Status filters
        if ($request->has('hirarc_flow_status') && ($request->hirarc_flow_status || $request->hirarc_flow_status == '0')) {
            $query->where(HIRA_MAIN . '.hirarc_flow_status', decryptId($request->hirarc_flow_status));
        }


         //dashboard filters
        if ($request->has('dashboard_comp') && $request->dashboard_comp) {
            $query = $query->where(HIRA_MAIN .'.fk_company_id', decryptId($request->dashboard_comp));
        }
         if ($request->has('dashboard_loc') && $request->dashboard_loc) {
            $query = $query->where(HIRA_MAIN .'.fk_location_id', decryptId($request->dashboard_loc));
        }
        if ($request->has('dashboard_unit') && $request->dashboard_unit) {
            $query = $query->where(HIRA_MAIN .'.fk_unit_id', decryptId($request->dashboard_unit));
        }

        if ($request->has('dashboard_department') && $request->dashboard_department) {
            $query = $query->where(HIRA_MAIN .'.fk_department_id', decryptId($request->dashboard_department));
        }
        if ($request->has('dashboard_project') && $request->dashboard_project) {
            $query = $query->where(HIRA_MAIN .'.fk_project_id', decryptId($request->dashboard_project));
        }
        if ($request->has('dashboard_status') && $request->dashboard_status) {
            $query = $query->where(HIRA_MAIN .'.hirarc_flow_status', $request->dashboard_status);
        }

        if ($request->has('dashboard_likelihood') && $request->dashboard_likelihood) {
            $query->where('hr.likelihood', $request->dashboard_likelihood);
        }

        if ($request->has('dashboard_severity') && $request->dashboard_severity) {
            $query->where('hr.severity', $request->dashboard_severity);
        }

        if ($request->has('dashboard_risk') && $request->dashboard_risk) {
            $query->where('hr.fk_haz_type_id', $request->dashboard_risk);
        }

        if ($request->has('dashboard_month') && $request->dashboard_month) {

            $query->whereMonth(
                HIRA_MAIN . '.created_at',
                (int)$request->dashboard_month
            );
        }
        if ($request->has('dashboard_start_date') && !empty($request->dashboard_start_date)) {
            $startDate = Carbon::parse( $request->dashboard_start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(HIRA_MAIN . '.created_at', '>=', $startDate);
        }

        if ($request->has('dashboard_end_date') && !empty($request->dashboard_end_date)) {
            $endDate = Carbon::parse( $request->dashboard_end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(HIRA_MAIN . '.created_at', '<=', $endDate);
        }

        $org_total_counts = $query->count();

        $query->orderBy(HIRA_MAIN . '.main_auto_id', 'DESC');
        if ($request->length != -1) {
            $query->offset($request->start)->limit($request->length);
        }

        $data = $query->get();


        foreach ($data as $row) {
            $row->status_text = $Hira_status[$row->hirarc_flow_status];
        }
        return [
            'data' => $data,
            'total_records' => $org_total_counts,
            'filter_records' => $org_total_counts,
        ];
    }


    public function deleterecord($id)
    {
        $update_data = array(
            'hirarc_status' => '0',
            'trash' => 'YES',
        );
        return $this->where('main_auto_id', $id)->update($update_data);
    }
    public function store()
    {
        $request = request();
        // dd($request);
        $projNameThreeLetters = 'HIRA';
        $areaShortName = getLocationname(decryptId($request->cont_location));
        $areaShortTwoLetters = strtoupper(substr($areaShortName, 0, 2));
        $building_block_dirName = getDepartment(decryptId($request->cont_dept));
        $build_block_dirFirstLetter = strtoupper(substr($building_block_dirName, 0, 1));
        $lastId = $this->max('main_auto_id');
        $newId = $lastId ? $lastId + 1 : 1;
        $formattedId = str_pad($newId, 4, 0, STR_PAD_LEFT);
        $uniqueObsNumber = $projNameThreeLetters . ' - ' . $areaShortTwoLetters . ' - ' . $build_block_dirFirstLetter . $formattedId;

        $action = $request->action_type;



        $insert_array = array(
            'hirarc_unique_id' => $uniqueObsNumber,
            'reporter_id' => $request->reporter_id,
            'reporter' => $request->reporter,
            'reporter_role_id' => $request->reporter_role_id,
            'reporter_designation_id' => $request->user_desgination_id,
            'reporter_designation' => $request->DES_NAME,
            'reported_datetime' => DBdatetimeformat($request->report_datetime),
            'fk_company_id' => decryptId($request->cont_company),
            'fk_location_id' => decryptId($request->cont_location),
            'fk_unit_id' => decryptId($request->cont_unit),
            'fk_department_id' => decryptId($request->cont_dept),
            'fk_project_id' => decryptId($request->fk_project_id),
            'review_by' => $request->review_by ? decryptId($request->review_by) : null,
            'hira_no' => $request->doc_no ? $request->doc_no : null,
            'activity_details' => $request->activity_details ? $request->activity_details : null,
            'hira_issue_no' => $request->issue_no ? $request->issue_no : null,
            'hira_revision_no' => $request->revision_no ? decryptId($request->revision_no) : null,
            'hira_revision_date' => $request->revision_date ? DBdateformat($request->revision_date) : null,
            'hira_issue_date' => $request->issue_date ? DBdateformat($request->issue_date) : null,
            'hirarc_flow_status' => ($action == 1) ? '2' : '0',
            'created_by' => Auth::id()
        );
        // dd($insert_array);
        return $this->create($insert_array);
    }


  public function updateHira($id)
{
    $request = request();
    $action = $request->action_type;
    $update_array = [
        'reporter_id' => $request->reporter_id,
        'reporter' => $request->reporter,
        'reporter_role_id' => $request->reporter_role_id,
        'reporter_designation_id' => $request->user_desgination_id,
        'reporter_designation' => $request->DES_NAME,
        'reported_datetime' => DBdatetimeformat($request->report_datetime),
        'review_by' => $request->review_by ? decryptId($request->review_by) : null,
        'hira_no' => $request->doc_no ?: null,
        'activity_details' => $request->activity_details ?: null,
        'hira_issue_no' => $request->issue_no ?: null,
        'hira_revision_no' => $request->revision_no ? decryptId($request->revision_no) : null,
        'hira_revision_date' => $request->revision_date ? DBdateformat($request->revision_date) : null,
        'hira_issue_date' => $request->issue_date ? DBdateformat($request->issue_date) : null,
        'hirarc_flow_status' => ($action == 1) ? 2 : 0,
        'updated_by' => Auth::id(),
        'updated_at' => now(),
    ];

    return $this->where('main_auto_id', $id)->update($update_array);
}

    public function exportdata()
    {
       $request = request();
        $user = Auth::user();
        $user_type = $user->role;
        $user_clid = $user->company_id;
        $search = '';
        $userid = $user->id;
        $Permission = PERMIS;
        $Hira_status = Hira_status;

        $query = $this->select(
            HIRA_MAIN . '.*',
            DB::raw("CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
            DB::raw("CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END AS location_name"),
            DB::raw("CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END AS unit_name"),
            DB::raw("CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END AS department_name"),
            DB::raw("CASE WHEN " . PRO . ".status = '0' THEN NULL ELSE " . PRO . ".project_name END AS project_name"),
        );

        $query = $query->leftJoin(COMP, HIRA_MAIN . '.fk_company_id', '=', COMP . '.id');
        $query = $query->leftJoin(LOC, HIRA_MAIN . '.fk_location_id', '=', LOC . '.id');
        $query = $query->leftJoin(DEPT, HIRA_MAIN . '.fk_department_id', '=', DEPT . '.id');
        $query = $query->leftJoin(UNT, HIRA_MAIN . '.fk_unit_id', '=', UNT . '.id');
        $query = $query->leftJoin(PRO, HIRA_MAIN . '.fk_project_id', '=', PRO . '.id');
        $query->leftJoin(HIRA_RISK . ' as hr', function ($join) {
        $join->on(HIRA_MAIN . '.main_auto_id', '=', 'hr.fk_hirarc_main_id')
            ->whereRaw('hr.rp_auto_id = (
                SELECT MAX(x.rp_auto_id)
                FROM ' . HIRA_RISK . ' x
                WHERE x.fk_hirarc_main_id = ' . HIRA_MAIN . '.main_auto_id
            )');
    });


        // Permission-based filters
        if (in_array($user_type, $Permission['view_supadmin'])) {
            $query->where(HIRA_MAIN . '.hirarc_status', '1');
        } elseif (in_array($user_type, $Permission['view_ad'])) {
            $query->where(HIRA_MAIN . '.hirarc_status', '1');
            $query->where(HIRA_MAIN . '.fk_company_id', $user_clid);
        } elseif (in_array($user_type, $Permission['view_assigner'])) {
            $query->where(HIRA_MAIN . '.hirarc_status', '1');
            $query->where(HIRA_MAIN . '.fk_company_id', $user_clid);
        } elseif (in_array($user_type, $Permission['plant_head'])) {
            $query->where(HIRA_MAIN . '.hirarc_status', '1');
            $query->where(HIRA_MAIN . '.fk_company_id', $user_clid);
        } else {
            $query->where(HIRA_MAIN . '.hirarc_status', '1')
                ->where(HIRA_MAIN . '.reporter_id', $userid);
        }

        // Search

       if (!empty($request->search)) {
                $search = $request->search;
                $query->where(function ($query) use ($search) {
                $query->orWhere(HIRA_MAIN . '.hirarc_unique_id', 'LIKE', '%' . $search . '%')
                    ->orWhere(COMP . '.company_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(LOC . '.location_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(UNT . '.unit_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(DEPT . '.department_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(HIRA_MAIN . '.hira_no', 'LIKE', '%' . $search . '%');

            });
        }


        // Filters

        if ($request->has('cont_company') && $request->cont_company) {
            $query->where(HIRA_MAIN . '.fk_company_id', decryptId($request->cont_company));
        }

        if ($request->has('cont_location') && $request->cont_location) {
            $query->where(HIRA_MAIN . '.fk_location_id', decryptId($request->cont_location));
        }
        if ($request->has('cont_unit') && $request->cont_unit) {
            $query->where(HIRA_MAIN . '.fk_unit_id', decryptId($request->cont_unit));
        }
        if ($request->has('cont_dept') && $request->cont_dept) {
            $query->where(HIRA_MAIN . '.fk_department_id', decryptId($request->cont_dept));
        }
        if ($request->has('fk_project_id') && $request->obs_project_id) {
            $query->where(HIRA_MAIN . '.fk_project_id', decryptId($request->obs_project_id));
        }


        // Date filters
        if ($request->has('start_date') && !empty($request->start_date)) {
            $startDate = Carbon::parse($request->start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(HIRA_MAIN . '.created_at', '>=', $startDate);
        }

        if ($request->has('end_date') && !empty($request->end_date)) {
            $endDate = Carbon::parse($request->end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(HIRA_MAIN . '.created_at', '<=', $endDate);
        }

        // Status filters
        if ($request->has('hirarc_flow_status') && ($request->hirarc_flow_status || $request->hirarc_flow_status == '0')) {
            $query->where(HIRA_MAIN . '.hirarc_flow_status', decryptId($request->hirarc_flow_status));
        }


           if ($request->has('dashboard_comp') && $request->dashboard_comp) {
            $query = $query->where(HIRA_MAIN .'.fk_company_id', decryptId($request->dashboard_comp));
        }
         if ($request->has('dashboard_loc') && $request->dashboard_loc) {
            $query = $query->where(HIRA_MAIN .'.fk_location_id', decryptId($request->dashboard_loc));
        }
        if ($request->has('dashboard_unit') && $request->dashboard_unit) {
            $query = $query->where(HIRA_MAIN .'.fk_unit_id', decryptId($request->dashboard_unit));
        }

        if ($request->has('dashboard_department') && $request->dashboard_department) {
            $query = $query->where(HIRA_MAIN .'.fk_department_id', decryptId($request->dashboard_department));
        }
        if ($request->has('dashboard_project') && $request->dashboard_project) {
            $query = $query->where(HIRA_MAIN .'.fk_project_id', decryptId($request->dashboard_project));
        }
        if ($request->has('dashboard_status') && $request->dashboard_status) {
            $query = $query->where(HIRA_MAIN .'.hirarc_flow_status', $request->dashboard_status);
        }

        if ($request->has('dashboard_likelihood') && $request->dashboard_likelihood) {
            $query->where('hr.likelihood', $request->dashboard_likelihood);
        }

        if ($request->has('dashboard_severity') && $request->dashboard_severity) {
            $query->where('hr.severity', $request->dashboard_severity);
        }

        if ($request->has('dashboard_risk') && $request->dashboard_risk) {
            $query->where('hr.fk_haz_type_id', $request->dashboard_risk);
        }

        if ($request->has('dashboard_month') && $request->dashboard_month) {

            $query->whereMonth(
                HIRA_MAIN . '.created_at',
                (int)$request->dashboard_month
            );
        }
        if ($request->has('dashboard_start_date') && !empty($request->dashboard_start_date)) {
            $startDate = Carbon::parse( $request->dashboard_start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(HIRA_MAIN . '.created_at', '>=', $startDate);
        }

        if ($request->has('dashboard_end_date') && !empty($request->dashboard_end_date)) {
            $endDate = Carbon::parse( $request->dashboard_end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(HIRA_MAIN . '.created_at', '<=', $endDate);
        }


        $org_total_counts = $query->count();

        $query->orderBy(HIRA_MAIN . '.main_auto_id', 'DESC');


        $data = $query->get();

        //  dd(last_query());
        return $data;
    }




       public function hiraApprove($id)
    {
        $request = request();

        if ($request->approve == "Approve") {
            $update_array = array(
                'reported_hod_id' => $request->fk_hira_so_login_id,
                'hod_reason' => $request->hira_approval_reason,
                'hod_reported_datetime' => now(),
                'hirarc_flow_status' => 3,
            );
        } elseif ($request->reject == "Reject") {
            $update_array = array(
                'reported_hod_id' =>$request->fk_hira_so_login_id,
                'hod_reason' => $request->hira_approval_reason,
                'hirarc_flow_status' => -3,
            );
        }
        $createdRecord = $this->where('main_auto_id', $id)->update($update_array);
        return $createdRecord;
    }
       public function hiraFinalApprove($id)
    {
        $request = request();

        if ($request->approve == "Approve") {
            $update_array = array(
                'reported_hsse_id' => $request->fk_hira_so_login_id,
                'hsse_reason' => $request->hira_approval_reason,
                'hsse_reported_datetime' => now(),
                'hirarc_flow_status' => 4,
            );
        } elseif ($request->reject == "Reject") {
            $update_array = array(
                'reported_hsse_id' =>$request->fk_hira_so_login_id,
                'hsse_reason' => $request->hira_approval_reason,
                'is_rejected' => 2,
                'hsse_reported_datetime' => now(),
                'hirarc_flow_status' => -4,
            );
        }
        $createdRecord = $this->where('main_auto_id', $id)->update($update_array);
        return $createdRecord;
    }


    // Dashboard

     public static function getHiraCardStatus($company_id = null, $location_id = null, $unit_id = null, $department_id = null,$fk_project_id = null,$start_date=null,$end_date=null)
    {

        $query = self::query();
        if (!empty($company_id)) {
            $query->where(HIRA_MAIN . '.fk_company_id', decryptId($company_id));
        }

        if (!empty($location_id)) {
            $query->where(HIRA_MAIN . '.fk_location_id', decryptId($location_id));
        }

        if (!empty($unit_id)) {
            $query->where(HIRA_MAIN . '.fk_unit_id', decryptId($unit_id));
        }
        if (!empty($department_id)) {
            $query->where(HIRA_MAIN . '.fk_department_id', decryptId($department_id));
        }
        if (!empty($fk_project_id)) {
            $query->where(HIRA_MAIN . '.fk_project_id', decryptId($fk_project_id));
        }

        if (!empty($start_date)) {
            $startDate = Carbon::parse($start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(HIRA_MAIN . '.created_at', '>=', $startDate);
        }

        if (!empty($end_date)) {
            $endDate = Carbon::parse($end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(HIRA_MAIN . '.created_at', '<=', $endDate);
        }

        $baseQuery = (clone $query)
            ->where(HIRA_MAIN . '.hirarc_status', 1);

        $hiraTotal = (clone $baseQuery)->count();
        $closingCount = (clone $baseQuery)
            ->where(HIRA_MAIN . '.hirarc_flow_status', 4)
            ->count();
        $closingPercentage = $hiraTotal > 0
            ? round(($closingCount / $hiraTotal) * 100, 2)
            : 0;
        return [
            'hira_total' => $hiraTotal,
            'hira_closing_count' => $closingCount,
            'hira_closing_percentage' => $closingPercentage
        ];

    }


       public function gethiramonthwise( $company = null, $location = null,$unit = null,  $department_id = null,$fk_project_id = null,$start_date= null,$end_date= null) {

        $currentYear = Carbon::now()->year;

        $query = self::query()
            ->whereYear(HIRA_MAIN . '.created_at', $currentYear)
            ->where(HIRA_MAIN . '.hirarc_status', '!=', 0);

        if (!empty($company)) {
            $query->where(HIRA_MAIN . '.fk_company_id', decryptId($company));
        }

        if (!empty($location)) {
            $query->where(HIRA_MAIN . '.fk_location_id', decryptId($location));
        }
        if (!empty($unit)) {
            $query->where(HIRA_MAIN . '.fk_unit_id', decryptId($unit));
        }
          if (!empty($department_id)) {
            $query->where(HIRA_MAIN . '.fk_department_id', decryptId($department_id));
        }
          if (!empty($fk_project_id)) {
                $query->where(HIRA_MAIN . '.fk_project_id', decryptId($fk_project_id));
            }
        if (!empty($start_date)) {
            $startDate = Carbon::parse($start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(HIRA_MAIN . '.created_at', '>=', $startDate);
        }

        if (!empty($end_date)) {
            $endDate = Carbon::parse($end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(HIRA_MAIN . '.created_at', '<=', $endDate);
        }
        return $query->select(
        DB::raw('MONTH(' . HIRA_MAIN . '.created_at) as month'),
        DB::raw('COUNT(*) as count')
        )
        ->groupBy(DB::raw('MONTH(' . HIRA_MAIN . '.created_at)'))
        ->orderBy(DB::raw('MONTH(' . HIRA_MAIN . '.created_at)'))
        ->get();
    }


    public function HiraStatusCount($company = null, $location = null, $unit = null,$department_id = null,$fk_project_id = null,$start_date= null,$end_date= null)
        {
            $query = self::query()
                ->where(HIRA_MAIN . '.hirarc_status', 1);

            // Filters
            if (!empty($company)) {
                $query->where(HIRA_MAIN . '.fk_company_id', decryptId($company));
            }

            if (!empty($location)) {
                $query->where(HIRA_MAIN . '.fk_location_id', decryptId($location));
            }
            if (!empty($unit)) {
                $query->where(HIRA_MAIN . '.fk_unit_id', decryptId($unit));
            }
            if (!empty($department_id)) {
                $query->where(HIRA_MAIN . '.fk_department_id', decryptId($department_id));
            }
            if (!empty($fk_project_id)) {
                $query->where(HIRA_MAIN . '.fk_project_id', decryptId($fk_project_id));
            }
            if (!empty($start_date)) {
                $startDate = Carbon::parse($start_date)
                    ->startOfDay()
                    ->format('Y-m-d H:i:s');

                $query->where(HIRA_MAIN . '.created_at', '>=', $startDate);
            }

            if (!empty($end_date)) {
                $endDate = Carbon::parse($end_date)
                    ->endOfDay()
                    ->format('Y-m-d H:i:s');

                $query->where(HIRA_MAIN . '.created_at', '<=', $endDate);
            }
            $results = $query
                ->select(
                    HIRA_MAIN . '.hirarc_flow_status',
                    DB::raw('COUNT(*) as total')
                )
                ->groupBy(HIRA_MAIN . '.hirarc_flow_status')
                ->pluck('total', 'hirarc_flow_status')
                ->toArray();

            return [
                [
                    'status' => 'Waiting to perform HIRA',
                    'count'  => $results[1] ?? 0
                ],
                [
                    'status' => 'Waiting for Reviewer Approval',
                    'count'  => $results[2] ?? 0
                ],
                [
                    'status' => 'Reviewer Approved',
                    'count'  => $results[3] ?? 0
                ],
                [
                    'status' => 'HIRA Completed',
                    'count'  => $results[4] ?? 0
                ],
                [
                    'status' => 'Reviewer Rejected',
                    'count'  => $results[-3] ?? 0
                ],
                [
                    'status' => 'HIRA Rejected',
                    'count'  => $results[-4] ?? 0
                ],
            ];
        }

    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(HIRA_MAIN));
    }
}
