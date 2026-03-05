<?php

namespace App\Models\Document_management;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Document_Assign_Model extends Model
{
    use  HasFactory;
    protected $table = DOC_MAIN_FLOW;
    protected $primaryKey = 'doc_assign_auto_id';
    protected $fillable = [
        'doc_assign_id',
        'doc_assign_reporter_type_id',
        'doc_assign_reporter_id',
        'doc_assign_reporter_desg_id',
        'doc_assign_start_date',
        'doc_assign_end_date',
        'doc_assign_comp_id',
        'doc_assign_plant_id',
        'doc_assign_spec_loc_id',
        'doc_assign_dept_id',
        'doc_assign_doctype_id',
        'doc_assign_docname_id',
        'doc_assign_emp_id',
        'doc_assign_report_datetime',
        'doc_assign_compliance_status',
        'doc_reporter_email_id',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',
        'cron_sent_date',
        'doc_assign_app_status',
        'doc_assign_status',
        'trash',
    ];
    protected $attributes = [
        'doc_assign_status' => '1',
        'trash' => 'NO',
    ];

    public function list()
    {
        $request = request();
        //    dd(  $request);
        $user = Auth::user();
        $user_type = $user->role;
        $user_clid = $user->company_id;
        $search = '';
        $userid =   $user->id;
        $DocPermission = PERMIS;
        $query = $this->select(
            DOC_MAIN_FLOW . '.*',
            DB::raw("CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
            DB::raw("CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END AS location_name"),
            DB::raw("CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END AS unit_name"),
            DB::raw("CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END AS department_name"),
            DB::raw("CASE WHEN " . DOC_TYP_MAS . ".doc_document_status = '0' THEN NULL ELSE " . DOC_TYP_MAS . ".doc_document_type END AS doc_document_type"),
            DB::raw("CASE WHEN " . MAS_EMP . ".status = '0' THEN NULL ELSE  " . MAS_EMP . ".emp_name END AS emp_name"),
            DB::raw("CASE WHEN " . DOCMT_MAIN_FLOW . ".document_status = '0' THEN NULL ELSE " . DOCMT_MAIN_FLOW . ".document_doc_name END AS doc_name"),
        );
        $query = $query->leftJoin(MAS_EMP, DOC_MAIN_FLOW . '.doc_assign_reporter_id', '=', MAS_EMP . '.id');
        $query = $query->leftJoin(COMP, DOC_MAIN_FLOW . '.doc_assign_comp_id', '=', COMP . '.id');
        $query = $query->leftJoin(LOC, DOC_MAIN_FLOW . '.doc_assign_spec_loc_id', '=', LOC . '.id');
        $query = $query->leftJoin(DEPT, DOC_MAIN_FLOW . '.doc_assign_dept_id', '=', DEPT . '.id');
        $query = $query->leftJoin(UNT, DOC_MAIN_FLOW . '.doc_assign_plant_id', '=', UNT . '.id');
        $query = $query->leftJoin(DOC_TYP_MAS, DOC_MAIN_FLOW . '.doc_assign_doctype_id', '=', DOC_TYP_MAS . '.doc_document_id');
        $query = $query->leftJoin(DOCMT_MAIN_FLOW, DOC_MAIN_FLOW . '.doc_assign_docname_id', '=', DOCMT_MAIN_FLOW . '.document_auto_id');

        $today = date('Y-m-d');
        if (in_array($user_type, $DocPermission['view_supadmin'])) {
            $query->where(DOC_MAIN_FLOW . '.doc_assign_status', '1');
        } elseif (in_array($user_type, $DocPermission['view_ad'])) {
            $query->where(DOC_MAIN_FLOW . '.doc_assign_status', '1');
        } elseif (in_array($user_type, $DocPermission['view_assigner'])) {
            $query->where(DOC_MAIN_FLOW . '.doc_assign_status', '1');
        } elseif (in_array($user_type, $DocPermission['approve'])) {
            $query->where(DOC_MAIN_FLOW . '.doc_assign_status', '1');
            $query->where(DOC_MAIN_FLOW . '.document_app_status', '5');
        } elseif (in_array($user_type, $DocPermission['approve_final'])) {
            $query->where(DOC_MAIN_FLOW . '.doc_assign_status', '1');
            $query->where(DOC_MAIN_FLOW . '.document_app_status', '9');
        } else {
            $query->where(DOC_MAIN_FLOW . '.doc_assign_status', '1')
                ->whereRaw("FIND_IN_SET(?, " . DOC_MAIN_FLOW . ".doc_assign_emp_id)", [$userid])
                ->whereDate(DOC_MAIN_FLOW . '.doc_assign_end_date', '>=', $today);
        }
        if ($request->search['value'] != null || $request->search['value'] != '') {
            $search = $request->search['value'];
            $query->where(function ($query) use ($search) {
                $query
                    ->orWhere(DOC_MAIN_FLOW . '.doc_assign_id', 'LIKE', '%' . $search . '%')
                    ->orWhere(COMP . '.company_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(LOC . '.location_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(UNT . '.unit_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(DEPT . '.department_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(MAS_EMP . '.emp_name', 'LIKE', "%{$search}%")
                    ->orWhere(DOC_MAIN_FLOW . '.doc_assign_report_datetime', 'LIKE', '%' . DBdatetimeformat($search) . '%');
            });
        }
        if ($request->has('cont_company') && $request->cont_company) {
            $query = $query->where(DOC_MAIN_FLOW . '.doc_assign_comp_id', decryptId($request->cont_company));
        }
        if ($request->has('cont_location') && $request->cont_location) {
            $query = $query->where(DOC_MAIN_FLOW . '.doc_assign_spec_loc_id', decryptId($request->cont_location));
        }
        if ($request->has('cont_unit') && $request->cont_unit) {
            $query = $query->where(DOC_MAIN_FLOW . '.doc_assign_plant_id', decryptId($request->cont_unit));
        }
        if ($request->has('cont_dept') && $request->cont_dept) {
            $query = $query->where(DOC_MAIN_FLOW . '.doc_assign_dept_id', decryptId($request->cont_dept));
        }
        if ($request->has('document_doc_type') && $request->document_doc_type) {
            $query = $query->where(DOC_MAIN_FLOW . '.doc_assign_doctype_id', decryptId($request->document_doc_type));
        }
        if ($request->has('start_date') && !empty($request->start_date)) {
            $startDate = Carbon::parse($request->start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(DOC_MAIN_FLOW . '.created_at', '>=', $startDate);
        }

        if ($request->has('end_date') && !empty($request->end_date)) {
            $endDate = Carbon::parse($request->end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(DOC_MAIN_FLOW . '.created_at', '<=', $endDate);
        }

        $today = date('Y-m-d');
        if ($request->filled('doc_assign_app_status') || $request->doc_assign_app_status === '0') {
            $status = $request->doc_assign_app_status;
            // Pending
            if ($status === '0') {
                $query->where(DOC_MAIN_FLOW . '.doc_assign_app_status', 0);
            }
            // Active (Approved & NOT expired)
            elseif ($status === '1') {
                $query->where(DOC_MAIN_FLOW . '.doc_assign_app_status', 1)
                    ->whereDate(DOC_MAIN_FLOW . '.doc_assign_end_date', '>=', $today);
            }
            // Expired (Approved BUT end date passed)
            elseif ($status === '2') {
                $query->where(DOC_MAIN_FLOW . '.doc_assign_app_status', 1)
                    ->whereDate(DOC_MAIN_FLOW . '.doc_assign_end_date', '<', $today);
            }
        }


        //dashboard filters
        if ($request->has('dashboard_comp') && $request->dashboard_comp) {
            $query = $query->where(DOC_MAIN_FLOW . '.doc_assign_comp_id', decryptId($request->dashboard_comp));
        }
        if ($request->has('dashboard_loc') && $request->dashboard_loc) {
            $query = $query->where(DOC_MAIN_FLOW . '.doc_assign_spec_loc_id', decryptId($request->dashboard_loc));
        }
        if ($request->has('dashboard_unit') && $request->dashboard_unit) {
            $query = $query->where(DOC_MAIN_FLOW . '.doc_assign_plant_id', decryptId($request->dashboard_unit));
        }
        if ($request->has('dashboard_department') && $request->dashboard_department) {
            $query = $query->where(DOC_MAIN_FLOW . '.doc_assign_dept_id', decryptId($request->dashboard_department));
        }
        if ($request->has('dashboard_status') && $request->dashboard_status !== null && $request->dashboard_status !== '') {

            $today = date('Y-m-d');

            // Drafted
            if ($request->dashboard_status == 0) {
                $query->where(DOC_MAIN_FLOW . '.doc_assign_app_status', 0);
            }

            // Submitted (Approved & NOT expired)
            elseif ($request->dashboard_status == 1) {
                $query->where(DOC_MAIN_FLOW . '.doc_assign_app_status', 1)
                    ->whereDate(DOC_MAIN_FLOW . '.doc_assign_end_date', '>=', $today);
            }

            // Expired (Approved BUT end date passed)
            elseif ($request->dashboard_status == 2) {
                $query->where(DOC_MAIN_FLOW . '.doc_assign_app_status', 1)
                    ->whereDate(DOC_MAIN_FLOW . '.doc_assign_end_date', '<', $today);
            }
        }

        if ($request->has('dashboard_month') && $request->dashboard_month) {

            $query->whereMonth(
                DOC_MAIN_FLOW . '.created_at',
                (int)$request->dashboard_month
            );
        }
        if ($request->has('dashboard_start_date') && !empty($request->dashboard_start_date)) {
            $startDate = Carbon::parse($request->dashboard_start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(DOC_MAIN_FLOW . '.created_at', '>=', $startDate);
        }

        if ($request->has('dashboard_end_date') && !empty($request->dashboard_end_date)) {
            $endDate = Carbon::parse($request->dashboard_end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(DOC_MAIN_FLOW . '.created_at', '<=', $endDate);
        }

        $org_total_counts = $query->count();

        $query->orderBy('doc_assign_auto_id', 'DESC');
        if ($request->length != -1) {
            $query->offset($request->start)->limit($request->length);
        }
        $data = $query->get();
        // dd($query->toSql($data));
        foreach ($data as $row) {
            $row->status_text = getAssStatus($row->doc_assign_app_status);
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
            'doc_assign_status' => '0',
            'trash' => 'YES',
        );
        return $this->where('doc_assign_auto_id', $id)->update($update_data);
    }
    public function store()
    {
        $request = request();
        // $user = Auth::user();
        $projNameThreeLetters = 'DOC-ASS';
        $areaShortName = getLocationname(decryptId($request->cont_location));
        $areaShortTwoLetters = strtoupper(substr($areaShortName, 0, 2));
        $building_block_dirName = getUnitname(decryptId($request->cont_unit));
        $build_block_dirFirstLetter = strtoupper(substr($building_block_dirName, 0, 1));
        $lastId = $this->max('doc_assign_auto_id');
        $newId = $lastId ? $lastId + 1 : 1;
        $formattedId = str_pad($newId, 4, 0, STR_PAD_LEFT);
        $uniqueObsNumber = $projNameThreeLetters . $areaShortTwoLetters . $build_block_dirFirstLetter . $formattedId;

        // $decryptedRoleIds = [];
        // if ($request->has('doc_assign_emp_id')) {
        //     $decryptedRoleIds = array_map(function ($encryptedId) {
        //         return decryptId($encryptedId);
        //     },
        //     $request->doc_assign_emp_id);
        // }
        $employeeList = $request->employee;
        $employeeString = !empty($employeeList)
        ? (is_array($employeeList) ? implode(',', $employeeList) : $employeeList)
        : '';
        $insert_array = array(
            'doc_assign_id' => $uniqueObsNumber,
            // 'doc_assign_reporter_id' => $request->doc_assign_reporter_id,
            'doc_assign_reporter_id' => $request->user_id,
            'doc_assign_reporter_type_id' => $request->doc_assign_reporter_type_id,
            'doc_assign_reporter_desg_id' => $request->designation_id,
            'doc_assign_report_datetime' => DBdatetimeformat($request->reported_date),
            'doc_assign_comp_id' => decryptId($request->cont_company),
            'doc_assign_plant_id' => decryptId($request->cont_unit),
            'doc_assign_spec_loc_id' => decryptId($request->cont_location),
            'doc_assign_dept_id' => decryptId($request->cont_dept),
            'doc_assign_doctype_id' => $request->doc_assign_doctype_id ? decryptId($request->doc_assign_doctype_id) : null,
            'doc_assign_docname_id' => decryptId($request->doc_assign_docname_id),
            'doc_assign_emp_id' => $employeeString,
            // 'doc_assign_start_date' => $request->doc_assign_start_date ? DBdateformat($request->doc_assign_start_date) : null,
            'doc_assign_start_date' => DBdateformat($request->doc_assign_start_date),
            // 'doc_assign_end_date' => $request->doc_assign_end_date ? DBdateformat($request->doc_assign_end_date) : null,
            'doc_assign_end_date' => DBdateformat($request->doc_assign_end_date),
            'doc_assign_app_status' => $request->action_type,
            'created_by' => Auth::id()
        );
        // dd($insert_array);
        return $this->create($insert_array);
    }

    public function updateAssigndoc($id)
    {
        $request = request();
        $employeeList = $request->employee;
        $employeeString = implode(',', $employeeList);
        $update_array = array(
            'doc_assign_reporter_id' => $request->user_id,
            'doc_assign_reporter_type_id' => $request->doc_assign_reporter_type_id,
            'doc_assign_reporter_desg_id' => $request->designation_id,
            'doc_assign_report_datetime' => DBdatetimeformat($request->reported_date),
            'doc_assign_comp_id'       => decryptId($request->cont_company),
            'doc_assign_plant_id'      => decryptId($request->cont_unit),
            'doc_assign_spec_loc_id'   => decryptId($request->cont_location),
            'doc_assign_dept_id'       => decryptId($request->cont_dept),
            'doc_assign_doctype_id'    => decryptId($request->doc_assign_doctype_id),
            'doc_assign_start_date'    => DBdateformat($request->doc_assign_start_date),
            'doc_assign_end_date'      => DBdateformat($request->doc_assign_end_date),
            'doc_assign_docname_id'    => decryptId($request->doc_assign_docname_id),
            'doc_assign_emp_id'        => $employeeString,
            'doc_assign_app_status'    => $request->action_type,
            'updated_by'               => Auth::id(),
        );
        // dd($update_array);
        return $this->where('doc_assign_auto_id', $id)->update($update_array);
    }
    public function exportdata()
    {
        $request = request();

        $user = Auth::user();
        $user_type = $user->role;
        $user_clid = $user->company_id;
        $search = '';
        $userid =   $user->id;
        $DocPermission = PERMIS;
        $query = $this->select(
            DOC_MAIN_FLOW . '.*',
            DB::raw("CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
            DB::raw("CASE WHEN " . LOC . " .status = '0' THEN NULL ELSE " . LOC . " .location_name END AS location_name"),
            DB::raw("CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END AS unit_name"),
            DB::raw("CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END AS department_name"),
            DB::raw("CASE WHEN " . DOC_TYP_MAS . ".doc_document_status = '0' THEN NULL ELSE " . DOC_TYP_MAS . ".doc_document_type END AS doc_document_type"),
            DB::raw("CASE WHEN " . MAS_EMP . ".status = '0' THEN NULL ELSE " . MAS_EMP . ".emp_name END AS emp_name"),
            DB::raw("CASE WHEN " . DOCMT_MAIN_FLOW . ".document_status = '0' THEN NULL ELSE " . DOCMT_MAIN_FLOW . ".document_doc_name END AS doc_name"),
        );
        $query = $query->leftJoin(MAS_EMP, DOC_MAIN_FLOW . '.doc_assign_reporter_id', '=', MAS_EMP . '.id');
        $query = $query->leftJoin(COMP, DOC_MAIN_FLOW . '.doc_assign_comp_id', '=', COMP . '.id');
        $query = $query->leftJoin(LOC, DOC_MAIN_FLOW . '.doc_assign_plant_id', '=', LOC . '.id');
        $query = $query->leftJoin(DEPT, DOC_MAIN_FLOW . '.doc_assign_dept_id', '=', DEPT . '.id');
        $query = $query->leftJoin(UNT, DOC_MAIN_FLOW . '.doc_assign_spec_loc_id', '=', UNT . '.id');
        $query = $query->leftJoin(DOC_TYP_MAS, DOC_MAIN_FLOW . '.doc_assign_doctype_id', '=', DOC_TYP_MAS . '.doc_document_id');
        $query = $query->leftJoin(DOCMT_MAIN_FLOW, DOC_MAIN_FLOW . '.doc_assign_docname_id', '=', DOCMT_MAIN_FLOW . '.document_auto_id');

        $today = date('Y-m-d');
        if (in_array($user_type, $DocPermission['view_supadmin'])) {
            $query->where(DOC_MAIN_FLOW . '.doc_assign_status', '1');
        } elseif (in_array($user_type, $DocPermission['view_ad'])) {
            $query->where(DOC_MAIN_FLOW . '.doc_assign_status', '1');
        } elseif (in_array($user_type, $DocPermission['view_assigner'])) {
            $query->where(DOC_MAIN_FLOW . '.doc_assign_status', '1');
        } elseif (in_array($user_type, $DocPermission['approve'])) {
            $query->where(DOC_MAIN_FLOW . '.doc_assign_status', '1');
            $query->where(DOC_MAIN_FLOW . '.document_app_status', '5');
        } elseif (in_array($user_type, $DocPermission['approve_final'])) {
            $query->where(DOC_MAIN_FLOW . '.doc_assign_status', '1');
            $query->where(DOC_MAIN_FLOW . '.document_app_status', '9');
        } else {
            $query->where(DOC_MAIN_FLOW . '.doc_assign_status', '1')
                ->whereRaw("FIND_IN_SET(?, " . DOC_MAIN_FLOW . ".doc_assign_emp_id)", [$userid])
                ->whereDate(DOC_MAIN_FLOW . '.doc_assign_end_date', '>=', $today);
        }
        if (!empty($request->search)) {
            $search = $request->search;
            $query->where(function ($query) use ($search) {
                $query
                    ->orWhere(DOC_MAIN_FLOW . '.doc_assign_id', 'LIKE', '%' . $search . '%')
                    ->orWhere(COMP . '.company_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(LOC . '.location_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(UNT . '.unit_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(DEPT . '.department_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(MAS_EMP . '.emp_name', 'LIKE', "%{$search}%")
                    ->orWhere(DOC_MAIN_FLOW . '.doc_assign_report_datetime', 'LIKE', '%' . DBdatetimeformat($search) . '%');
            });
        }
        if ($request->has('cont_company') && $request->cont_company) {
            $query = $query->where(DOC_MAIN_FLOW . '.doc_assign_comp_id', decryptId($request->cont_company));
        }
        if ($request->has('cont_location') && $request->cont_location) {
            $query = $query->where(DOC_MAIN_FLOW . '.doc_assign_spec_loc_id', decryptId($request->cont_location));
        }
        if ($request->has('cont_unit') && $request->cont_unit) {
            $query = $query->where(DOC_MAIN_FLOW . '.doc_assign_plant_id', decryptId($request->cont_unit));
        }
        if ($request->has('cont_dept') && $request->cont_dept) {
            $query = $query->where(DOC_MAIN_FLOW . '.doc_assign_dept_id', decryptId($request->cont_dept));
        }
        if ($request->has('document_doc_type') && $request->document_doc_type) {
            $query = $query->where(DOC_MAIN_FLOW . '.doc_assign_doctype_id', decryptId($request->document_doc_type));
        }
        if ($request->has('start_date') && !empty($request->start_date)) {
            $startDate = Carbon::parse($request->start_date)->startOfDay()->format('Y-m-d H:i:s');
            $query->where(DOC_MAIN_FLOW . '.created_at', '>=', $startDate);
        }
        if ($request->has('end_date') && !empty($request->end_date)) {
            $endDate = Carbon::parse($request->end_date)->endOfDay()->format('Y-m-d H:i:s');
            $query->where(DOC_MAIN_FLOW . '.created_at', '<=', $endDate);
        }

        $today = date('Y-m-d');
        if ($request->filled('doc_assign_app_status') || $request->doc_assign_app_status === '0') {
            $status = $request->doc_assign_app_status;
            // Pending
            if ($status === '0') {
                $query->where(DOC_MAIN_FLOW . '.doc_assign_app_status', 0);
            }
            // Active (Approved & NOT expired)
            elseif ($status === '1') {
                $query->where(DOC_MAIN_FLOW . '.doc_assign_app_status', 1)
                    ->whereDate(DOC_MAIN_FLOW . '.doc_assign_end_date', '>=', $today);
            }
            // Expired (Approved BUT end date passed)
            elseif ($status === '2') {
                $query->where(DOC_MAIN_FLOW . '.doc_assign_app_status', 1)
                    ->whereDate(DOC_MAIN_FLOW . '.doc_assign_end_date', '<', $today);
            }
        }

        //dashboard filters
        if ($request->has('dashboard_comp') && $request->dashboard_comp) {
            $query = $query->where(DOC_MAIN_FLOW . '.doc_assign_comp_id', decryptId($request->dashboard_comp));
        }
        if ($request->has('dashboard_loc') && $request->dashboard_loc) {
            $query = $query->where(DOC_MAIN_FLOW . '.doc_assign_spec_loc_id', decryptId($request->dashboard_loc));
        }
        if ($request->has('dashboard_unit') && $request->dashboard_unit) {
            $query = $query->where(DOC_MAIN_FLOW . '.doc_assign_plant_id', decryptId($request->dashboard_unit));
        }
        if ($request->has('dashboard_department') && $request->dashboard_department) {
            $query = $query->where(DOC_MAIN_FLOW . '.doc_assign_dept_id', decryptId($request->dashboard_department));
        }
        if ($request->has('dashboard_status') && $request->dashboard_status !== null && $request->dashboard_status !== '') {

            $today = date('Y-m-d');

            // Drafted
            if ($request->dashboard_status == 0) {
                $query->where(DOC_MAIN_FLOW . '.doc_assign_app_status', 0);
            }

            // Submitted (Approved & NOT expired)
            elseif ($request->dashboard_status == 1) {
                $query->where(DOC_MAIN_FLOW . '.doc_assign_app_status', 1)
                    ->whereDate(DOC_MAIN_FLOW . '.doc_assign_end_date', '>=', $today);
            }

            // Expired (Approved BUT end date passed)
            elseif ($request->dashboard_status == 2) {
                $query->where(DOC_MAIN_FLOW . '.doc_assign_app_status', 1)
                    ->whereDate(DOC_MAIN_FLOW . '.doc_assign_end_date', '<', $today);
            }
        }
        if ($request->has('dashboard_month') && $request->dashboard_month) {

            $query->whereMonth(
                DOC_MAIN_FLOW . '.created_at',
                (int)$request->dashboard_month
            );
        }
        if ($request->has('dashboard_start_date') && !empty($request->dashboard_start_date)) {
            $startDate = Carbon::parse($request->dashboard_start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(DOC_MAIN_FLOW . '.created_at', '>=', $startDate);
        }

        if ($request->has('dashboard_end_date') && !empty($request->dashboard_end_date)) {
            $endDate = Carbon::parse($request->dashboard_end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(DOC_MAIN_FLOW . '.created_at', '<=', $endDate);
        }

        $query->orderBy(DOC_MAIN_FLOW . '.doc_assign_auto_id', 'DESC');
        $data = $query->get();
        return $data;
    }

    public static function getAssignDocCardStatus(
        $company_id = null,
        $location_id = null,
        $unit_id = null,
        $department_id = null,
        $start_date = null,
        $end_date = null
    ) {
        $query = self::query();

        if (!empty($company_id)) {
            $query->where(DOC_MAIN_FLOW . '.doc_assign_comp_id', decryptId($company_id));
        }

        if (!empty($location_id)) {
            $query->where(DOC_MAIN_FLOW . '.doc_assign_spec_loc_id', decryptId($location_id));
        }

        if (!empty($unit_id)) {
            $query->where(DOC_MAIN_FLOW . '.doc_assign_plant_id', decryptId($unit_id));
        }

        if (!empty($department_id)) {
            $query->where(DOC_MAIN_FLOW . '.doc_assign_dept_id', decryptId($department_id));
        }

        if (!empty($start_date)) {
            $query->where(
                DOC_MAIN_FLOW . '.created_at',
                '>=',
                Carbon::parse($start_date)->startOfDay()
            );
        }

        if (!empty($end_date)) {
            $query->where(
                DOC_MAIN_FLOW . '.created_at',
                '<=',
                Carbon::parse($end_date)->endOfDay()
            );
        }

        $baseQuery = (clone $query)
            ->where(DOC_MAIN_FLOW . '.doc_assign_status', 1);

        $today = date('Y-m-d');

        $AssgnDocTotal = (clone $baseQuery)->count();

        // Closing = ONLY Expired
        $closingCount = (clone $baseQuery)
            ->where(DOC_MAIN_FLOW . '.doc_assign_app_status', 1)
            ->whereDate(DOC_MAIN_FLOW . '.doc_assign_end_date', '<', $today)
            ->count();

        $closingPercentage = $AssgnDocTotal > 0
            ? round(($closingCount / $AssgnDocTotal) * 100, 2)
            : 0;

        return [
            'assign_total' => $AssgnDocTotal,
            'assign_closing_count' => $closingCount,
            'assign_closing_percentage' => $closingPercentage
        ];
    }


    public function getassigndocByMonth($company = null, $location = null, $unit = null, $department = null, $start_date = null, $end_date = null)
    {
        $query = self::query()
            ->where(DOC_MAIN_FLOW . '.doc_assign_status', 1);

        if (!empty($company)) {
            $query->where(DOC_MAIN_FLOW . '.doc_assign_comp_id', decryptId($company));
        }

        if (!empty($location)) {
            $query->where(DOC_MAIN_FLOW . '.doc_assign_spec_loc_id', decryptId($location));
        }

        if (!empty($unit)) {
            $query->where(DOC_MAIN_FLOW . '.doc_assign_plant_id', decryptId($unit));
        }

        if (!empty($department)) {
            $query->where(DOC_MAIN_FLOW . '.doc_assign_dept_id', decryptId($department));
        }

        if (!empty($start_date)) {
            $query->where(
                DOC_MAIN_FLOW . '.created_at',
                '>=',
                Carbon::parse($start_date)->startOfDay()
            );
        }

        if (!empty($end_date)) {
            $query->where(
                DOC_MAIN_FLOW . '.created_at',
                '<=',
                Carbon::parse($end_date)->endOfDay()
            );
        }

        return $query->select(
            DB::raw('MONTH(' . DOC_MAIN_FLOW . '.created_at) as month'),
            DB::raw('COUNT(*) as count')
        )
            ->groupBy(DB::raw('MONTH(' . DOC_MAIN_FLOW . '.created_at)'))
            ->orderBy(DB::raw('MONTH(' . DOC_MAIN_FLOW . '.created_at)'))
            ->get();
    }

    public function getAssignStatusCount(
        $company_id = null,
        $location_id = null,
        $unit_id = null,
        $department_id = null,
        $start_date = null,
        $end_date = null
    ) {
        $today = Carbon::today()->toDateString();

        $query = self::query()
            ->where(DOC_MAIN_FLOW . '.doc_assign_status', 1);

        // Filters
        if (!empty($company_id)) {
            $query->where(DOC_MAIN_FLOW . '.doc_assign_comp_id', decryptId($company_id));
        }

        if (!empty($location_id)) {
            $query->where(DOC_MAIN_FLOW . '.doc_assign_spec_loc_id', decryptId($location_id));
        }

        if (!empty($unit_id)) {
            $query->where(DOC_MAIN_FLOW . '.doc_assign_plant_id', decryptId($unit_id));
        }

        if (!empty($department_id)) {
            $query->where(DOC_MAIN_FLOW . '.doc_assign_dept_id', decryptId($department_id));
        }

        if (!empty($start_date)) {
            $query->where(
                DOC_MAIN_FLOW . '.created_at',
                '>=',
                Carbon::parse($start_date)->startOfDay()
            );
        }

        if (!empty($end_date)) {
            $query->where(
                DOC_MAIN_FLOW . '.created_at',
                '<=',
                Carbon::parse($end_date)->endOfDay()
            );
        }

        // ✅ CONDITIONAL COUNTS
        $result = $query->selectRaw("
        SUM(CASE
            WHEN doc_assign_app_status = 0 THEN 1
            ELSE 0
        END) AS drafted,

        SUM(CASE
            WHEN doc_assign_app_status = 1
             AND DATE(doc_assign_end_date) >= ?
            THEN 1
            ELSE 0
        END) AS submitted,

        SUM(CASE
            WHEN doc_assign_app_status = 1
             AND DATE(doc_assign_end_date) < ?
            THEN 1
            ELSE 0
        END) AS expired
    ", [$today, $today])->first();

        return [
            [
                'status' => 'Drafted',
                'count'  => (int) $result->drafted
            ],
            [
                'status' => 'Submitted',
                'count'  => (int) $result->submitted
            ],
            [
                'status' => 'Expired',
                'count'  => (int) $result->expired
            ]
        ];
    }

    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(DOC_MAIN_FLOW));
    }
}
