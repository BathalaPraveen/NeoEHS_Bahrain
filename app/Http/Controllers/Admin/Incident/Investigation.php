<?php

namespace App\Http\Controllers\Admin\Incident;

use Exception;
use DataTables;

use App\Models\Admin\Master\Unit;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\Admin\Master\Location;
use App\Models\Admin\Master\Company;
use App\Models\Admin\EmployeeManagement\Employee;
use App\Models\Admin\Master\Department;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Session;
use App\Models\Admin\Incident\Atar\Atar_Inc_Img_Upl;
use Illuminate\Support\Facades\Mail;
use App\Mail\Incident\InvestigationStoreEmail;
use App\Mail\Incident\InvestigationUpdateEmail;
use App\Mail\Incident\InvestigationApprovalsEmail;
use App\Mail\Incident\InvestigationAtarSend;



use App\Models\Admin\Incident\Incident_History;
use Illuminate\Support\Facades\Validator;
use Spatie\SimpleExcel\SimpleExcelWriter;
use App\Models\Admin\Incident\Atar\Atar_Incident_Model;
use App\Models\Admin\Incident\Masters\Incident_Event_Type;
use App\Models\Admin\Incident\Incident_Supervisor;
use App\Models\Admin\Incident\Incident_Action_Plan;
use App\Models\Admin\Incident\Incident_Circumstance;
use App\Models\Admin\Incident\Incident_Invest_Asset;
use App\Models\Admin\Incident\Notification\Incident_Notification;
use App\Models\Admin\Incident\Incident_Classfication;
use App\Models\Admin\Incident\Incident_Investigation;
use App\Models\Admin\Incident\Notification\Incident_Notif_Attachment;
use App\Models\Admin\Incident\Incident_Invest_Interviewed;
use App\Models\Admin\Incident\Incident_Investigation_Team;
use App\Models\Admin\Incident\Incident_Invest_InterviewedCon;
use App\Models\Admin\Incident\Incident_Notification_Status_Master;
use App\Models\Admin\Incident\Incident_Invest_Attachment;
use App\Models\Admin\Incident\Incident_Active_Audits;
use App\Models\Admin\Incident\Investigation_App_Log;
use App\Models\Admin\Incident\Incident_Investigation_Body_Parts;
use App\Models\Admin\Incident\Investigation_Emp_Details;
use App\Models\Admin\Incident\Investigation_Con_Details;


class Investigation extends Controller
{
    private $inc_notif;
    private $location;
    private $department;
    private $company;
    private $unit;
    private $event_type;
    private $inc_status;
    private $investigation;
    private $inc_class;
    private $employee;
    private $inv_tem;
    private $atar_main;
    private $inc_notf_attach;
    private $atar_img;
    private $inc_his;
    private $ins_sup;
    private $ins_ass;
    private $ins_int;
    private $ins_int_co;
    private $ins_act_pla;
    private $ins_cir;
    private $ins_att;
    private $inc_act_aud;
    private $inc_app_log;
    private $inc_inv_bdy_parts;
    private $invest_emp_det;
    private $invest_con_det;





    public function __construct()
    {
        $this->inc_notif = new Incident_Notification();
        $this->unit = new Unit();
        $this->location = new Location();
        $this->company = new Company();
        $this->department = new Department();
        $this->event_type = new Incident_Event_Type();
        $this->inc_status = new Incident_Notification_Status_Master();
        $this->inc_class = new Incident_Classfication();
        $this->employee = new Employee();
        $this->inv_tem = new Incident_Investigation_Team();
        $this->atar_main = new Atar_Incident_Model();
        $this->investigation = new Incident_Investigation();
        $this->inc_notf_attach = new Incident_Notif_Attachment();
        $this->atar_img = new Atar_Inc_Img_Upl();
        $this->inc_his = new Incident_History();
        $this->ins_sup = new Incident_Supervisor();
        $this->ins_ass = new Incident_Invest_Asset();
        $this->ins_int = new Incident_Invest_Interviewed();
        $this->ins_int_co = new Incident_Invest_InterviewedCon();
        $this->ins_act_pla = new Incident_Action_Plan();
        $this->ins_cir = new Incident_Circumstance();
        $this->ins_att = new Incident_Invest_Attachment();
        $this->inc_act_aud = new Incident_Active_Audits();
        $this->inc_app_log = new Investigation_App_Log();
        $this->inc_inv_bdy_parts = new Incident_Investigation_Body_Parts();
        $this->invest_emp_det = new Investigation_Emp_Details();
        $this->invest_con_det = new Investigation_Con_Details();
    }
    public function index(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data =  $this->investigation->list();

                    // dd($data);

                    $datatables = Datatables::of($data['data'])
                        ->addIndexColumn()
                        ->addColumn('event_datetime', function ($row) {
                            if (isset($row->event_date) && isset($row->event_time)) {
                                $datetime = $row->event_date . ' ' . $row->event_time;
                                return Displaydatetimeformat($datetime);
                            }
                        })
                        ->addColumn('reviewed_by', function ($row) {
                            if (!empty($row->log_reviewed_by)) {
                                return $row->log_reviewed_by;
                            }
                            return ($row->reviewed_status ?? '') === 'A' && !empty($row->reviewed_by) ? getUsername($row->reviewed_by) : '-';
                        })
                        ->addColumn('reviewed_date', function ($row) {
                            $dt = !empty($row->log_review_datetime)
                                ? $row->log_review_datetime
                                : (($row->reviewed_status ?? '') === 'A' ? $row->reviewed_date : null);
                            return !empty($dt) ? Displaydatetimeformat($dt) : '-';
                        })
                        ->addColumn('verified_by', function ($row) {
                            if (!empty($row->log_verified_by)) {
                                return $row->log_verified_by;
                            }
                            return ($row->verified_status ?? '') === 'A' && !empty($row->verified_by) ? getUsername($row->verified_by) : '-';
                        })
                        ->addColumn('verified_date', function ($row) {
                            $dt = !empty($row->log_verifier_datetime)
                                ? $row->log_verifier_datetime
                                : (($row->verified_status ?? '') === 'A' ? $row->verified_date : null);
                            return !empty($dt) ? Displaydatetimeformat($dt) : '-';
                        })
                        ->addColumn('approved_by', function ($row) {
                            if (!empty($row->log_approved_by)) {
                                return $row->log_approved_by;
                            }
                            return ($row->approved_status ?? '') === 'A' && !empty($row->approved_by) ? getUsername($row->approved_by) : '-';
                        })
                        ->addColumn('approved_date', function ($row) {
                            $dt = !empty($row->log_approve_datetime)
                                ? $row->log_approve_datetime
                                : (($row->approved_status ?? '') === 'A' ? $row->approved_date : null);
                            return !empty($dt) ? Displaydatetimeformat($dt) : '-';
                        })
                        ->editColumn('status_text', function ($row) {
                            return $row->status_text;
                        })
                        ->addColumn('action', function ($row) {
                            $btn = '';
                            $user_id = Auth::id();
                            $userRoles = getUserRoleId($user_id);
                            $IncidentPermission = INCPERM;
                            $isSupAdmin = !empty(array_intersect($userRoles, $IncidentPermission['view_supadmin'] ?? []));
                            $status = $row->ins_app_status;
                            $url = '';
                            $canAct = false;
                            if (in_array($status, [4, 5, 7]) && ($isSupAdmin || $row->lead_investigator_id == $user_id)) {
                                $canAct = true;
                            }
                            elseif (in_array($status, [13, 9]) && ($isSupAdmin || !empty(array_intersect($userRoles, $IncidentPermission['reviewer'] ?? [])))) {
                                $canAct = true;
                            }
                            elseif (in_array($status, [6, 11]) && ($isSupAdmin || !empty(array_intersect($userRoles, $IncidentPermission['verifier'] ?? [])))) {
                                $canAct = true;
                            }
                            elseif (in_array($status, [8]) && ($isSupAdmin || !empty(array_intersect($userRoles, array_merge($IncidentPermission['approve'] ?? [], $IncidentPermission['approve_final'] ?? []))))) {
                                $canAct = true;
                            }
                            if ($canAct) {
                                if ($status == 4) {
                                    $url = admin_url('incident/investigation/investigate/' . encryptId($row->incident_investigation_id));
                                } else {
                                    $url = admin_url('incident/investigation/investigate_approve/' . encryptId($row->incident_investigation_id));
                                }
                                $btn .= '<a href="' . $url . '" title="Take Action">
                                    <i class="fa fa-search" style="color:blue !important; font-size:14px;"></i>
                                </a>';
                            }
                            if (CheckUserPermission('view')) {
                                $btn .= ' <a href="' . admin_url('incident/investigation/view/' . encryptId($row->incident_investigation_id)) . '" class="" title="View">
                                <i class="fa-solid fa-eye"></i>
                                </a>';
                            }
                            if (CheckUserPermission('view')) {
                                $btn .= ' <a href="' . admin_url('incident/investigation/pdf/' . encryptId($row->incident_investigation_id)) . '" class="" title="PDF">
                                <i class="fas fa-file-pdf"></i>
                                </a>';
                            }
                            return $btn;
                        })
                        ->rawColumns(['action', 'created_date', 'status_text', 'event_datetime'])
                        ->setFilteredRecords($data['total_records'])
                        ->setTotalRecords($data['total_records'])
                        ->skipPaging()
                        ->make(true);
                    return $datatables;
                } catch (Exception $ex) {
                    dd($ex);
                    return response()->json(['status' => 'error', 'msg' => __('incident.try_after_some_time')], 406);
                }
            }
        }
        $companyList  = $this->company->CompanyList();
        $locationList  = $this->location->select('id', 'location_name')->where('status', '1')->get();
        $unitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
        $incidenttype  = $this->event_type->select('event_type_id', 'event_type_name')->where('event_type_status', '1')->get();
        $incidentStatus  = $this->inc_status
            ->select('inc_notify_status_id', 'inc_form_status_name')
            ->where('status', '1')
            ->get()
            ->map(function ($item) {
                $item->inc_form_status_name = strip_tags($item->inc_form_status_name);
                return $item;
            });
        $IncidentPermission = INCPERM;
        $reviewerEmployees = [];
        foreach ($IncidentPermission['reviewer'] ?? [] as $rRole) {
            $reviewerEmployees = array_merge($reviewerEmployees, getReviewers($rRole));
        }
        $verifierEmployees = [];
        foreach ($IncidentPermission['verifier'] ?? [] as $vRole) {
            $verifierEmployees = array_merge($verifierEmployees, getVerifiers($vRole));
        }
        $approverEmployees = [];
        foreach (array_unique(array_merge($IncidentPermission['approve'] ?? [], $IncidentPermission['approve_final'] ?? [])) as $aRole) {
            $approverEmployees = array_merge($approverEmployees, getApprovers($aRole));
        }
        $data = array(
            'companyList' => $companyList,
            'locationList' => $locationList,
            'unitList' => $unitList,
            'incidenttype' => $incidenttype,
            'incidentStatus' => $incidentStatus,
            'reviewerEmployees' => $reviewerEmployees,
            'verifierEmployees' => $verifierEmployees,
            'approverEmployees' => $approverEmployees,
        );
        return view('admin.incident.investigation.list', $data);
    }
    public function View(Request $request)
    {
        try {
            $locationList  = $this->location->select('id', 'location_name')->where('status', '1')->get();
            $unitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
            $user_id = Auth::id();
            $user = Auth::user();
            $username = getUserRoleName($user_id);
            $Designation = getUserdesignation($user_id);
            $Desig_id = getdesignationid($user_id);
            $incident_investigation_id = decryptId($request->incident_investigation_id);
            $investigation_data = $this->investigation->find($incident_investigation_id);
            $investigation_emp = $this->inv_tem->getempdetails($incident_investigation_id);
            $inc_class = $this->inc_class->select('classfication_mst_id', 'classfication_name')->get()->toArray();
            $employee  = $this->employee->emp_with_des();
            $incident_id = $investigation_data->incident_notify_id;
            $inc_nodif_data = $this->inc_notif->find($incident_id);
            $details['IncidentInvestigationData'] = $this->investigation->find($incident_investigation_id);
            $details['superiorAllDetails'] = $this->ins_sup->getempdetails($incident_investigation_id);
            $details['incidentTeamSummary'] = $this->inv_tem->getsumdetails($incident_investigation_id);
            $details['AssetAllDetails'] = $this->ins_ass->getassdetails($incident_investigation_id);
            $details['personInterviewd'] = $this->ins_int->getintdetails($incident_investigation_id);
            $details['personconInterviewd'] = $this->ins_int_co->getint_codetails($incident_investigation_id);
            $details['activePlanAllDetails'] = $this->ins_act_pla->getiactdetails($incident_investigation_id);
            $details['circumstanceDetails'] = $this->ins_cir->getcirdetails($incident_investigation_id);
            $details['attachAllDetail'] = $this->ins_att->getattdetails($incident_investigation_id);
            $details['rootUpload'] = $this->ins_att->getrootdetails($incident_investigation_id)->first();
            $review_data = $this->inc_app_log->getrevdetails($incident_investigation_id);
            $verified_data = $this->inc_app_log->getverdetails($incident_investigation_id);
            $approved_data = $this->inc_app_log->getappdetails($incident_investigation_id);
            $incClassification = $details['IncidentInvestigationData']['inc_classification'] ?? null;
            $checkClassify = $incClassification ? explode(',', $incClassification) : [];
            $details['personconInterdetailviewd'] = $this->invest_con_det->getint_condetailss($incident_investigation_id);
            $details['personemptoiInterdetailviewd'] = $this->invest_emp_det->getint_emptoidetailss($incident_investigation_id);
            // dd($details['rootUpload']->description);

            $data = array(
                'locationList' => $locationList,
                'unitList' => $unitList,
                'username' => $username,
                'user_id' => $user_id,
                'user' => $user,
                'Designation' => $Designation,
                'Desig_id' => $Desig_id,
                'employee' => $employee,
                'incident_id' => $incident_id,
                'incident_investigation_id' => $incident_investigation_id,
                'inc_nodif_data' => $inc_nodif_data,
                'inc_class' => $inc_class,
                'investigation_emp' => $investigation_emp,
                'details' => $details,
                'review_data' => $review_data,
                'verified_data' => $verified_data,
                'approved_data' => $approved_data,
                'checkClassify' => $checkClassify,

            );
            return view('admin.incident.investigation.view', $data);
        } catch (Exception $error) {
            dd($error);
            report($error->getMessage());
        }
    }
    public function Pdf(Request $request)
    {
        try {
            $locationList  = $this->location->select('id', 'location_name')->where('status', '1')->get();
            $unitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
            $user_id = Auth::id();
            $user = Auth::user();
            $username = getUserRoleName($user_id);
            $Designation = getUserdesignation($user_id);
            $Desig_id = getdesignationid($user_id);
            $incident_investigation_id = decryptId($request->incident_investigation_id);
            $investigation_data = $this->investigation->find($incident_investigation_id);
            $investigation_emp = $this->inv_tem->getempdetails($incident_investigation_id);
            $inc_class = $this->inc_class->select('classfication_mst_id', 'classfication_name')->get()->toArray();
            $employee  = $this->employee->emp_with_des();
            $incident_id = $investigation_data->incident_notify_id;
            $inc_nodif_data = $this->inc_notif->find($incident_id);
            $details['IncidentInvestigationData'] = $this->investigation->find($incident_investigation_id);
            $details['superiorAllDetails'] = $this->ins_sup->getempdetails($incident_investigation_id);
            $details['incidentTeamSummary'] = $this->inv_tem->getsumdetails($incident_investigation_id);
            $details['AssetAllDetails'] = $this->ins_ass->getassdetails($incident_investigation_id);
            $details['personInterviewd'] = $this->ins_int->getintdetails($incident_investigation_id);
            $details['personconInterviewd'] = $this->ins_int_co->getint_codetails($incident_investigation_id);
            $details['activePlanAllDetails'] = $this->ins_act_pla->getiactdetails($incident_investigation_id);
            $details['circumstanceDetails'] = $this->ins_cir->getcirdetails($incident_investigation_id);
            $details['attachAllDetail'] = $this->ins_att->getattdetails($incident_investigation_id);
            $details['rootUpload'] = $this->ins_att->getrootdetails($incident_investigation_id)->first();
            $review_data = $this->inc_app_log->getrevdetails($incident_investigation_id);
            $verified_data = $this->inc_app_log->getverdetails($incident_investigation_id);
            $approved_data = $this->inc_app_log->getappdetails($incident_investigation_id);
            $incClassification = $details['IncidentInvestigationData']['inc_classification'] ?? null;
            $checkClassify = $incClassification ? explode(',', $incClassification) : [];
            $details['personconInterdetailviewd'] = $this->invest_con_det->getint_condetailss($incident_investigation_id);
            $details['personemptoiInterdetailviewd'] = $this->invest_emp_det->getint_emptoidetailss($incident_investigation_id);
            // dd($details['rootUpload']->description);


            $data = array(
                'locationList' => $locationList,
                'unitList' => $unitList,
                'username' => $username,
                'user_id' => $user_id,
                'user' => $user,
                'Designation' => $Designation,
                'Desig_id' => $Desig_id,
                'employee' => $employee,
                'incident_id' => $incident_id,
                'incident_investigation_id' => $incident_investigation_id,
                'inc_nodif_data' => $inc_nodif_data,
                'inc_class' => $inc_class,
                'investigation_emp' => $investigation_emp,
                'details' => $details,
                'review_data' => $review_data,
                'verified_data' => $verified_data,
                'approved_data' => $approved_data,
                'checkClassify' => $checkClassify,
                'pagetitle' =>  __("incident.incident_investigation_report"),

            );
            $mpdf = \App\Services\Pdf\PdfService::make([
                'directionality' => app()->getLocale() == 'ar' ? 'rtl' : 'ltr',
            ]);
            $mpdf->setAutoTopMargin = 'stretch';
            $view = view('admin.incident.investigation.inc_invest_pdf', $data);
            $html = $view->render();
            $mpdf->autoScriptToLang = true;
            $mpdf->autoLangToFont = true;
            $mpdf->WriteHTML($html);
            $filename = __('incident.investigation') . '.pdf';
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
            dd($ex);
        }
    }
    public function ExportExcel(Request $request)
    {
        try {
            $allData = $this->investigation->exportdata();
            // dd($allData);
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('incident.no_data_found'));
            }
            $header = [
                __("common.sno"),
                __("incident.incident_id"),
                __("common.unit_name"),
                __("common.loc_name"),
                __("common.dept_name"),
                __("incident.inc_type"),
                __("incident.inc_date_time"),
                __("incident.reported_by"),
                __("incident.reviewed_by"),
                __("incident.reviewed_date_time"),
                __("incident.verified_by"),
                __("incident.verified_date_time"),
                __("incident.approved_by"),
                __("incident.approved_date_time"),
                __("common.status"),
            ];

               if (app()->getLocale() == 'ar') {
                $header = array_reverse($header);
            }
            $i = 1;
            foreach ($allData as $data) {
                $export = [];
                $eventDateTime = $data->event_date . ' ' . $data->event_time;
                $revName = !empty($data->log_reviewed_by) ? $data->log_reviewed_by : (($data->reviewed_status ?? '') === 'A' && !empty($data->reviewed_by) ? getUsername($data->reviewed_by) : '-');
                $revDate = !empty($data->log_review_datetime) ? Displaydatetimeformat($data->log_review_datetime) : (($data->reviewed_status ?? '') === 'A' && !empty($data->reviewed_date) ? Displaydatetimeformat($data->reviewed_date) : '-');
                $verName = !empty($data->log_verified_by) ? $data->log_verified_by : (($data->verified_status ?? '') === 'A' && !empty($data->verified_by) ? getUsername($data->verified_by) : '-');
                $verDate = !empty($data->log_verifier_datetime) ? Displaydatetimeformat($data->log_verifier_datetime) : (($data->verified_status ?? '') === 'A' && !empty($data->verified_date) ? Displaydatetimeformat($data->verified_date) : '-');
                $appName = !empty($data->log_approved_by) ? $data->log_approved_by : (($data->approved_status ?? '') === 'A' && !empty($data->approved_by) ? getUsername($data->approved_by) : '-');
                $appDate = !empty($data->log_approve_datetime) ? Displaydatetimeformat($data->log_approve_datetime) : (($data->approved_status ?? '') === 'A' && !empty($data->approved_date) ? Displaydatetimeformat($data->approved_date) : '-');

                $export[] =  $i;
                $export[] =  $data->incident_notify_id;
                $export[] =  $data->unit_name;
                $export[] =  $data->location_name;
                $export[] =  $data->department_name;
                $export[] =  $data->event_type_names;
                $export[] =  Displaydatetimeformat($eventDateTime);
                $export[] =  $data->event_report_name;
                $export[] =  $revName;
                $export[] =  $revDate;
                $export[] =  $verName;
                $export[] =  $verDate;
                $export[] =  $appName;
                $export[] =  $appDate;
                $export[] = strip_tags($data->inc_form_status_name);
                if (app()->getLocale() == 'ar') {
                    $export = array_reverse($export);
                }
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload(__('incident.investigation') . '.xlsx')
                ->addHeader($header)
                ->addRows(
                    $exportData
                );
        } catch (Exception $ex) {
            report($ex);
            dd($ex);
        }
    }
    public function exportPdf(Request $request)
    {
        try {
            $allData = $this->investigation->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('incident.no_data_found'));
            }
            $header = [
                __("common.sno"),
                __("incident.incident_id"),
                __("common.unit_name"),
                __("common.loc_name"),
                __("common.dept_name"),
                __("incident.inc_type"),
                __("incident.inc_date_time"),
                __("incident.reported_by"),
                __("incident.reviewed_by"),
                __("incident.reviewed_date_time"),
                __("incident.verified_by"),
                __("incident.verified_date_time"),
                __("incident.approved_by"),
                __("incident.approved_date_time"),
                __("common.status"),
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => __('incident.investigation_details'),
            );
            $mpdf = \App\Services\Pdf\PdfService::make([
                'directionality' => app()->getLocale() == 'ar' ? 'rtl' : 'ltr',
            ]);
            $mpdf->setAutoTopMargin = 'stretch';
            $mpdf->SetWatermarkText("KBL", 0.2, 45);
            $mpdf->showWatermarkText = true;
            $view = view('admin.incident.investigation.pdf', $data);
            $html = $view->render();
            $mpdf->autoScriptToLang = true;
            $mpdf->autoLangToFont = true;
            $mpdf->WriteHTML($html);
            $filename = __('incident.investigation') . '.pdf';
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
            dd($ex);
        }
    }
    public function investigate(Request $request)
    {
        try {
            $companyList  = $this->company->select('id', 'company_name')->where('status', '1')->get();
            $locationList  = $this->location->select('id', 'location_name')->where('status', '1')->get();
            $unitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
            $user_id = Auth::id();
            $user = Auth::user();
            $username = getUserRoleName($user_id);
            $Designation = getUserdesignation($user->designation_id);
            $Desig_id = $user->designation_id;
            $incident_investigation_id = decryptId($request->incident_investigation_id);
            $investigation_data = $this->investigation->find($incident_investigation_id);
            $incident_id = $investigation_data->incident_notify_id;
            $inc_nodif_data = $this->inc_notif->find($incident_id);
            $investigation_emp = $this->inv_tem->getempdetails($incident_id);
            $inc_class = $this->inc_class->select('classfication_mst_id', 'classfication_name')->get()->toArray();
            $employee  = $this->employee->emp_with_des($inc_nodif_data->company_id);

            $Empdetailswithdept = $this->employee->emp_with_dept($inc_nodif_data->company_id);
            $Empdepthead  = $this->employee->emp_depthead($inc_nodif_data->company_id);
            $data = array(
                'companyList' => $companyList,
                'locationList' => $locationList,
                'unitList' => $unitList,
                'username' => $username,
                'user_id' => $user_id,
                'user' => $user,
                'Designation' => $Designation,
                'Desig_id' => $Desig_id,
                'employee' => $employee,
                'incident_id' => $incident_id,
                'incident_investigation_id' => $incident_investigation_id,
                'inc_nodif_data' => $inc_nodif_data,
                'inc_class' => $inc_class,
                'investigation_emp' => $investigation_emp,
                'Empdetailswithdept' => $Empdetailswithdept,
                'Empdepthead' => $Empdepthead,
            );
            return view('admin.incident.investigation.investigate', $data);
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
        }
    }
    public function investigate_approve(Request $request)
    {

        try {
            $companyList  = $this->company->select('id', 'company_name')->where('status', '1')->get();
            $locationList  = $this->location->select('id', 'location_name')->where('status', '1')->get();
            $unitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
            $user_id = Auth::id();
            $user = Auth::user();
            $username = getUserRoleName($user_id);
            $Designation = getUserdesignation($user->designation_id);
            $Desig_id = $user->designation_id;

            $incident_investigation_id = decryptId($request->incident_investigation_id);
            $investigation_data = $this->investigation->find($incident_investigation_id);
            $incident_id = $investigation_data->incident_notify_id;
            $inc_nodif_data = $this->inc_notif->find($incident_id);
            $investigation_emp = $this->inv_tem->getempdetails($incident_investigation_id);
            $inc_class = $this->inc_class->select('classfication_mst_id', 'classfication_name')->get()->toArray();
            $employee  = $this->employee->emp_with_des($inc_nodif_data->company_id);

            $details['IncidentInvestigationData'] = $this->investigation->find($incident_investigation_id);
            $details['superiorAllDetails'] = $this->ins_sup->getempdetails($incident_investigation_id);
            $details['incidentTeamSummary'] = $this->inv_tem->getsumdetails($incident_investigation_id);
            $details['AssetAllDetails'] = $this->ins_ass->getassdetails($incident_investigation_id);
            $details['personInterviewd'] = $this->ins_int->getintdetails($incident_investigation_id);
            $details['personconInterviewd'] = $this->ins_int_co->getint_codetails($incident_investigation_id);
            $details['activePlanAllDetails'] = $this->ins_act_pla->getiactdetails($incident_investigation_id);
            $details['circumstanceDetails'] = $this->ins_cir->getcirdetails($incident_investigation_id);
            $details['attachAllDetail'] = $this->ins_att->getattdetails($incident_investigation_id);
            $details['rootUpload'] = $this->ins_att->getrootdetails($incident_investigation_id)->first();
            $incClassification = $details['IncidentInvestigationData']['inc_classification'] ?? null;
            $checkClassify = $incClassification ? explode(',', $incClassification) : [];
            $Empdetailswithdept = $this->employee->emp_with_dept($inc_nodif_data->company_id);
            $Empdepthead  = $this->employee->emp_depthead($inc_nodif_data->company_id);
            $details['injempDetails'] = $this->invest_emp_det->getempdetails($incident_investigation_id);
            $details['injcontDetails'] = $this->invest_con_det->getempdetails($incident_investigation_id);
            $IncidentPermission = INCPERM;
            $user_type = $user->role;
            $userRoles = getUserRoleId($user_id);

            $review_data = $this->inc_app_log->getrevdetails($incident_investigation_id);
            $verified_data = $this->inc_app_log->getverdetails($incident_investigation_id);
            $approved_data = $this->inc_app_log->getappdetails($incident_investigation_id);

            $data = array(
                'companyList' => $companyList,
                'locationList' => $locationList,
                'unitList' => $unitList,
                'username' => $username,
                'user_id' => $user_id,
                'user' => $user,
                'Designation' => $Designation,
                'Desig_id' => $Desig_id,
                'employee' => $employee,
                'incident_id' => $incident_id,
                'incident_investigation_id' => $incident_investigation_id,
                'inc_nodif_data' => $inc_nodif_data,
                'inc_class' => $inc_class,
                'investigation_emp' => $investigation_emp,
                'details' => $details,
                'checkClassify' => $checkClassify,
                'Empdetailswithdept' => $Empdetailswithdept,
                'Empdepthead' => $Empdepthead,
                'user_type' => $user_type,
                'userRoles' => $userRoles,
                'IncidentPermission' => $IncidentPermission,
                'review_data' => $review_data,
                'verified_data' => $verified_data,
                'approved_data' => $approved_data,
            );
            return view('admin.incident.investigation.investigate_approve', $data);
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
        }
    }
    public function SendToATARDetails(Request $request)
    {
        try {
            $invest_id = $request['investId'];
            $active_preventive = $request['activePreventive'];
            $attr_r = $request['attr_r'];
            $attr_oldcapa = $request['attr_oldcapa'];

            $get_locat_details = $this->inc_notif->find($invest_id);
            $user = Auth::user();
            $data = [];
            $data['atar_type_id'] = '4';
            $data['inc_fk_id'] = $get_locat_details['incident_id'];
            $data['inc_uni_id'] = $get_locat_details['incident_notify_id'];
            $data['atar_reporter_type_id'] = $user->role;
            $data['atar_reporter_id'] = Auth::id();
            $data['atar_reporter_desig_id'] = $user->designation_id;
            $data['atar_com_id'] = $get_locat_details['company_id'];
            $data['atar_loc_id'] = $get_locat_details['location_id'];
            $data['atar_spec_loc_id'] = $get_locat_details['specific_location_id'];
            $data['atar_dept_id'] = $get_locat_details['dept_id'];
            $data['atar_insp_inc_id'] = $invest_id ?: null;

            if ($data['atar_spec_loc_id'] == '-1') {
                $data['atar_spec_loc_other'] = $get_locat_details['specific_location_other'];
            }
            $data['atar_app_status'] = '1';
            $data['atar_inc_desc_finding'] = $get_locat_details['event_desc'];
            $data['atar_usee_what_reccom'] = $get_locat_details['not_required_reason'] ?? $active_preventive;
            $data['atar_report_datetime'] = date('Y-m-d H:i:s');

            $location = getLocationname($get_locat_details['specific_location_id']);
            $loc_short = Str::substr($location, 0, 4);
            // $atarID = $this->atar_main->generateAtarNumber('INC', $loc_short, $get_locat_details['specific_location_id']);
            $atarID = getsequence('incidentatar');
            $data['atar_id'] = $atarID;
            $incident_id = $get_locat_details['incident_id'];
            $prim_update_id = $this->atar_main->updatePrimaryId($attr_oldcapa, $attr_r);
            if (!$prim_update_id) {
                $atar_main_id = $this->atar_main->insertAttrMainDetails($data);
            } else {
                $atar_main_id = $this->atar_main->updateAttrMainDetails($data, $attr_r);
            }
        } catch (Exception $ex) {
            dd(vars: $ex);
            report($ex);
        }
    }
    public function investSave(Request $request)
    {
        try {

            $incident_id = $request->input('incident_id');
            $result = array();
            $result['inc_authority_involved'] = $request->input('authorityInvol') ?? null;
            $result['authority_involved_detail'] = $request->input('authorityInvolved') ?? null;
            $result['injured_person'] = $request->input('hasInjuredPersons') ?? null;
            $result['competency_records'] = $request->input('description') ?? null;
            $result['immediate_causes'] = $request->input('immuediateCause') ?? null;
            $result['possible_root_causes'] = $request->input('possibleCause') ?? null;
            $result['contribute_causal_factor'] = $request->input('contributingCause') ?? null;
            $result['hazard_risk_identify'] = $request->input('hazardRisk') ?? null;
            $result['accitent_avoidable'] = $request->input('accidentAvoidab') ?? null;
            $result['accitent_avoidable_des'] = $request->input('accidentAvoidabdes') ?? null;
            $result['invest_proposed_action'] = $request->input('recommendation') ?? null;
            $result['incident_notify_id'] = $incident_id ?? null;
            $result['incident_work_related'] = $request->input('workrelated') ?? null;
            $result['activity'] = $request->input('activity') ?? null;

            $classficationMstId = $request->input('CLASSFICATION_MST_ID') ?? null;
            if (isset($classficationMstId)) {
                $result['inc_classification'] = implode(',', $classficationMstId);
            }

            $result['injured_person'] = $request->input('hasInjuredPersons') ?? null;
            $result['injured_person_cont'] = $request->input('hasInjuredContractors') ?? null;
            $result['asset_details'] = $request->input('assetDetails') ?? null;
            $result['sumbit_process'] = $request->input('SUMBIT_PROCESS') ?? null;
            $result['reviewed_by'] = '0';
            $result['reviewed_date'] = null;
            $result['reviewed_remark'] = null;
            $result['reviewed_status'] = 'R';
            $result['verified_by'] = '0';
            $result['verified_date'] = null;
            $result['verified_remark'] = null;
            $result['verified_status'] = 'R';
            $result['approved_status'] = 'R';
            $result['approved_by'] = '0';
            $result['approved_date'] = null;
            $result['approved_remark'] = null;
            $result['incident_investigation_id'] = $request->input('incident_investigation_id') ?? null;

            $inc_nodif_data = $this->inc_notif->select('prepared_by', 'prepared_date')->find($incident_id);

            $result['prepared_by'] = $inc_nodif_data->prepared_by ?? null;
            $result['prepared_date'] = $inc_nodif_data->prepared_date ?? null;
            $inv_data = $this->investigation->updateOrInsert($result);
            $notifyDetail = $this->investigation->getNotifyTableData($incident_id);
            $data = [];

            $data['incident_id'] = $notifyDetail->incident_id ?? null;

            $data['incident_notify_id'] = $notifyDetail->incident_notify_id;
            $data['event_date'] = $notifyDetail->event_date;
            $data['event_time'] = $notifyDetail->event_time;
            $data['location_id'] = $notifyDetail->location_id;
            $data['specific_location_id'] = $notifyDetail->specific_location_id;
            $data['specific_location_other'] = $notifyDetail->specific_location_other;
            $data['incident_investigation_id'] = $notifyDetail->incident_investigation_id;
            $data['prepared_by'] = Auth::id(); // Using Laravel's auth instead of $_SESSION
            $data['inc_authority_involved'] = $notifyDetail->inc_authority_involved;
            $data['authority_involved_detail'] = $notifyDetail->authority_involved_detail;
            $data['injured_person'] = $notifyDetail->injured_person;
            $data['competency_records'] = $notifyDetail->competency_records;
            $data['immediate_causes'] = $notifyDetail->immediate_causes;
            $data['possible_root_causes'] = $notifyDetail->possible_root_causes;
            $data['contribute_causal_factor'] = $notifyDetail->contribute_causal_factor;
            $data['hazard_risk_identify'] = $notifyDetail->hazard_risk_identify;
            $data['accitent_avoidable'] = $notifyDetail->accitent_avoidable;
            $data['invest_proposed_action'] = $notifyDetail->invest_proposed_action;
            $data['incident_work_related'] = $notifyDetail->incident_work_related;
            $data['activity'] = $notifyDetail->activity;
            $data['emp_cont'] = $notifyDetail->emp_cont;
            $data['inc_classification'] = $notifyDetail->inc_classification;
            $data['asset_details'] = $notifyDetail->asset_details;

            $data['changes_place'] = request('SUMBIT_PROCESS') == '0' ? '0' : '1';

            $data['reviewed_by'] = 0;
            $data['reviewed_remark'] = null;
            $data['reviewed_status'] = 'R';
            $data['verified_by'] = 0;
            $data['verified_remark'] = null;
            $data['verified_status'] = 'R';
            $data['approved_status'] = 'R';
            $data['approved_by'] = 0;
            $data['approved_remark'] = null;
            $insertHistory = $this->inc_his->create($data);
            if ($request->filled('STATUS_PROCESS')) {
                $status['ins_app_status'] = $request->input('STATUS_PROCESS');
                $this->inc_notif->where('incident_id', $incident_id)->update($status);
            }
            $superiorDatas = $request->input('superiorDatas', []);

            foreach ($superiorDatas as $row) {

                if (!empty($row['supEmployeeId'])) {

                    $data = [
                        'emp_id' => $row['supEmployeeId'],
                        'name' => $row['supEmployeeName'] ?? null,
                        'phone' => $row['mobile'] ?? null,
                        'present' => $row['present'] ?? null,
                        'incident_sup_id' => null,
                        'user_ref_id' => Auth::id(),
                        'inc_invest_id' => $notifyDetail->incident_investigation_id,
                    ];

                    $this->ins_sup->create($data);
                }
            }
            $invesData = $request->input('invesEmployeeInform', []);
            $n = count($invesData) > 0 ? max(array_keys($invesData)) : 0;
            for ($i = 0; $i <= $n; $i++) {
                if (!empty($invesData[$i])) {
                    $employeeName = $invesData[$i]['employeeInvesName'] ?? '';
                    if ($employeeName !== '0' && $employeeName !== '') {

                        $result = [
                            'emp_name'                  => $employeeName,
                            'emp_id'                    => $invesData[$i]['invesEmployeeid'] ?? null,
                            'designation_id'            => $invesData[$i]['InvpersonJobTitleId'] ?? null,
                            'phone_no'                  => $invesData[$i]['empMobile'] ?? null,
                            'investigation_team_summary' => $request->input('innvesticationSum'),
                            'inc_invest_id'             => $notifyDetail->incident_investigation_id,
                            'investigation_team_status' => 1,
                            'inc_investigation_team_id' => $invesData[$i]['inc_investigation_team_id'] ?? null,
                        ];
                        $inv_tem_data = $this->inv_tem->updateInvestigationTeam($result);
                    }
                }
            }

            $injuredDatas = $request->input('injDatas', []);
            $incidentId = $incident_id;
            $investigationId = $notifyDetail->incident_investigation_id;

            $maxIndex = !empty($injuredDatas) ? max(array_keys($injuredDatas)) : 0;
            for ($i = 0; $i <= $maxIndex; $i++) {
                if (!empty($injuredDatas[$i]['perEmployeeName'])) {
                    $current = $injuredDatas[$i];

                    $injured = [
                        'inc_id' => $incidentId,
                        'inc_inv_id' => $investigationId,
                        'emp_name' => $current['perEmployeeName'] ?? '',
                        'emp_id' => $current['perEmployeeId'] ?? '',
                        'designation' => $current['perEmployeedesigid'] ?? null,
                        'department' => $current['perEmployeeDeptid'] ?? null,
                        'dept_head' => $current['perEmployeeDepthodid'] ?? null,
                        'created_by' => Auth::id(),
                    ];

                    $injuredPersonId = $current['inc_invest_injured_person_info_id'] ?? null;
                    if ($injuredPersonId) {
                        $this->invest_emp_det
                            ->where('id', $injuredPersonId)
                            ->update($injured);
                    } else {
                        $injuredPerson = $this->invest_emp_det->create($injured);
                        $injuredPersonId = $injuredPerson->id;
                    }
                }
            }

            $contractorDatas = $request->input('contractorDatas', []);
            $incidentId = $incident_id;
            $investigationId = $notifyDetail->incident_investigation_id;
            $maxIndex = !empty($contractorDatas) ? max(array_keys($contractorDatas)) : 0;
            for ($i = 0; $i <= $maxIndex; $i++) {
                if (!empty($contractorDatas[$i]['contractorName'])) {
                    $current = $contractorDatas[$i];

                    $data = [
                        'inc_id' => $incidentId,
                        'inc_inv_id' => $investigationId,
                        'con_name' => $current['contractorName'],
                        'phone_number' => $current['contractorPhone'] ?? null,
                        'contract_designation' => $current['contractorDesignation'] ?? null,
                        'remarks' => $current['contractorRemark'] ?? null,
                        'created_by' => Auth::id(),
                    ];
                    $contractorId = $current['contractor_id'] ?? null;
                    if ($contractorId) {
                        $this->invest_con_det->where('id', $contractorId)->update($data);
                    } else {
                        $contractor = $this->invest_con_det->create($data);
                        $contractorId = $contractor->id;
                    }
                }
            }


            $assets = $request->input('assetDatas', []);
            $n = count($assets) > 0 ? max(array_keys($assets)) : 0;

            for ($i = 0; $i <= $n; $i++) {

                $row = $assets[$i] ?? [];

                if (!empty(array_filter($row))) {

                    $data = [
                        'description'                     => $row['assetDescription'] ?? null,
                        'name_of_operator_driver_master'  => $row['assetNameOfOperator'] ?? null,
                        'phone_no'                        => $row['assetPhone'] ?? null,
                        'owner_comp_name'                 => $row['assetOwner'] ?? null,
                        'plate_no'                        => $row['assetPlate'] ?? null,
                        'est_cost_of_damage'              => $row['assetEstimate'] ?? null,
                        'incident_invest_id'              => $notifyDetail->incident_investigation_id,
                        'created_by'                      => Auth::id(),
                    ];

                    $this->ins_ass->create($data);
                }
            }
            $persons = $request->input('personDatas', []);
            foreach ($persons as $person) {

                if (!empty($person['perEmployeeId'])) {

                    $personDatas = [
                        'emp_name' => $person['perEmployeeName'] ?? null,
                        'emp_id' => $person['perEmployeeId'],
                        'job_title' => $person['personJobTitleId'] ?? null,
                        'phone' => $person['personMobile'] ?? null,
                        'inc_invest_id' => $notifyDetail->incident_investigation_id,
                        'created_by' => Auth::id(),
                    ];

                    $this->ins_int->create($personDatas);
                }
            }
            $data = $request->input('personconDatas', []);
            foreach ($data as $entry) {
                if (!empty(array_filter($entry))) {

                    $con_data = [
                        'inc_invest_id' => $notifyDetail->incident_investigation_id,
                        'con_name' => $entry['con_name'] ?? null,
                        'job_title' => $entry['DESIGNATION_NAME'] ?? null,
                        'phone' => $entry['personMobile'] ?? null,
                        'remark' => $entry['remarks'] ?? null,
                        'created_by' => Auth::id(),
                    ];

                    $this->ins_int_co->create($con_data);
                }
            }
            $n = isset($request->activePlanDatas) ? max(array_keys($request->activePlanDatas)) : 0;
            if (isset($request->activePlanDatas)) {

                for ($i = 0; $i <= $n; $i++) {

                    $data = $request->activePlanDatas[$i] ?? null;

                    if (!empty($data['activeResponName'])) {

                        $actionPlanId = $data['ACTION_PLAN_ID'] ?? null;

                        $saveData = [
                            'ca_pa_desc'       => $data['activePreventive'] ?? null,
                            'resposibility_id' => decryptId($data['activeResponName']),
                            'date_by_when'     => isset($data['activeDate']) ? date('Y-m-d', strtotime($data['activeDate'])) : null,
                            'inc_invest_id'    => $notifyDetail->incident_investigation_id ?? null,
                            'created_by'       => Auth::id(),
                        ];

                        $this->ins_act_pla->CreateandUpdate($saveData, $actionPlanId);
                    }
                }
            }
            $incidentInvestId = $request->input('incident_investigation_id');
            $circumstanceDatas = $request->input('circumstanceDatas', []);

            foreach ($circumstanceDatas as $data) {

                if (!empty(array_filter($data))) {

                    $circums_data = [
                        'inc_invest_id'            => $incidentInvestId,
                        'circumstance_desc'        => trim($data['circumDescrOne'] ?? ''),
                        'circumstance_desc_two'    => $data['circumDescrTwo'] ?? null,
                        'circumstance_desc_three'  => $data['circumDescrThree'] ?? null,
                        'circumstance_desc_four'   => $data['circumDescrFour'] ?? null,
                        'circumstance_desc_five'   => $data['circumDescrFive'] ?? null,
                        'count_column'             => $data['COUNT_COLUMN'] ?? null,
                        'created_by'               => Auth::id(),
                    ];

                    $this->ins_cir->create($circums_data);
                }
            }
            $attachDatas = $request->input('attachments', []);
            $files = $request->file('attachments');
            $destinationPath = storage_path('app/public/incident/UploadDocument/' . $incidentInvestId . '/');
            if (!File::exists($destinationPath)) {
                File::makeDirectory($destinationPath, 0777, true, true);
            }
            foreach ($attachDatas as $i => $data) {
                if (isset($files)) {
                    $file = $files[$i]['file'];
                    $ext = $file->getClientOriginalExtension();
                    $originalName = $file->getClientOriginalName();
                    $size = $file->getSize();
                    $mime = $file->getMimeType();
                    $uniqueName = Str::uuid()->toString() . '.' . $ext;
                    $file->move($destinationPath, $uniqueName);
                    $fileMeta = [
                        'file_org_filename' => $originalName,
                        'file_name'         => $uniqueName,
                        'file_size'         => $size,
                        'file_ext'          => $ext,
                        'file_path' => 'storage/incident/UploadDocument/' . $incidentInvestId,
                        'file_type'         => $mime,
                    ];
                    $attachmentData = [
                        'inc_invest_id'       => $incidentInvestId,
                        'invest_doc_type'     => 'ATTACHDOC',
                        'file_path'           => $fileMeta['file_path'],
                        'file_org_filename'   => $fileMeta['file_org_filename'],
                        'file_name'           => $fileMeta['file_name'],
                        'file_size'           => $fileMeta['file_size'],
                        'file_ext'            => $fileMeta['file_ext'],
                        'description'         => $data['description'] ?? null,
                        'created_by'          => Auth::id(),
                    ];
                    $this->ins_att->create($attachmentData);
                }
            }
            if ($request->filled('userfile')) {
                $result = [
                    'description'         => $request->input('userfile'),
                    'inc_invest_id'       => $incidentInvestId,
                    'attachment_status'   => 1,
                    'invest_doc_type'     => 'ROOTDOC',
                ];
                $this->ins_att->create($result);
                $userData = [
                    'user_id'                  => Auth::id(),
                    'incident_notify_id'       => encryptId($incident_id),
                    'incident_notify_id_decrypt' => $incident_id,
                    'module'                   => 'Incident Investigation',
                    'process'                  => 'Insert',
                    'value'                    => 'Incident Investigation Insert: ' . json_encode($result),
                ];
                $audit = $this->inc_act_aud->create($userData);
            }
            $incident_Data = $this->inc_notif->find($incident_id);
            if ($request->SUMBIT_PROCESS != 0) {
                $details = [
                    'incident_id' => $incident_id,
                    'incident_notify_id' => $incident_Data->incident_notify_id, //NOI-2025001
                    'location_id' => $notifyDetail->location_id,
                    'specific_location_id' => $notifyDetail->specific_location_id,
                    'dept_id' => $notifyDetail->dept_id,
                    'event_reported_by' => $notifyDetail->event_reported_by,
                ];
                $dept_head_role = ROLE_DEPT_HEAD;
                $reviewer_role = ROLE_REVIEWER;
                $dept_heads = [];
                $reviewers = [];
                //dept_head
                $dept_id = $details['dept_id'];
                $heads = getDeptHead($dept_id, $dept_head_role);
                $head_ids = array_map(function ($head) {
                    return is_object($head) ? $head->user_id : $head;
                }, $heads);
                $dept_heads = array_merge($dept_heads, $head_ids);
                //reviewer
                $reviewers_data = getReviewers($reviewer_role);
                $reviewer_ids = array_map(function ($reviewer) {
                    return is_object($reviewer) ? $reviewer->user_id : $reviewer;
                }, $reviewers_data);
                $reviewers = array_merge($reviewer_ids);
                $allUserIds = array_unique(array_merge($reviewers, $dept_heads));
                $officer_email = getUseremail($allUserIds);
                Mail::to($officer_email)->queue(new InvestigationStoreEmail($details));
                $investigation_id = $notifyDetail->incident_investigation_id;
                $message = __('incident.investigation_done_waiting_review');
                $img = asset('assets/images/notifcation.png');
                $notificationData = array(
                    'notification_type' => 1,
                    'module_type' => 8,
                    'notification_message' => $message,
                    'mobile_notification' => json_encode(value: array(
                        'title' => $message,
                        'message' => __('incident.new_investigation_created_notification', ['user' => getUsername($details['event_reported_by'])]),
                        'icon' => $img,
                        'module' => 8,
                        'style' => 'font-size: 1rem;'
                    )),
                    'web_link' => admin_url('incident/investigation/investigate_approve/' . encryptId($investigation_id)),
                    'assigned_user' => implode(',', $allUserIds),
                    'created_by' => Auth::id(),
                );
                notificationSave($notificationData);

                // $ins_act_Data = $this->ins_act_pla->where('inc_invest_id', $notifyDetail->incident_investigation_id)->get();
                // if ($ins_act_Data->isNotEmpty()) {
                //     $responsibilityIds = $ins_act_Data->pluck('resposibility_id')->unique();

                //     foreach ($responsibilityIds as $resId) {
                //         $message = 'ATAR has been assigned';
                //         $img = asset('assets/images/notifcation.png');
                //         $plan = $ins_act_Data->where('resposibility_id', $resId)->first();

                //         $notificationData = [
                //             'notification_type' => 1,
                //             'module_type' => 8,
                //             'notification_message' => $message,
                //             'mobile_notification' => json_encode([
                //                 'title' => $message,
                //                 'message' => getUsername($details['event_reported_by']) .
                //                     ' has been assigned ATAR to ' . getUsername($resId) .
                //                     ' and ATAR assigned Date : ' . Displaydateformat($plan->date_by_when),
                //                 'icon' => $img,
                //                 'module' => 8,
                //                 'style' => 'font-size: 1rem;'
                //             ]),
                //             'web_link' => admin_url('incident/atar/list'),
                //             'assigned_user' => $resId,
                //             'created_by' => Auth::id(),
                //         ];
                //         notificationSave($notificationData);

                //         $details = [
                //             'incident_id' => $incident_id,
                //             'incident_notify_id' => $incident_Data->incident_notify_id, //NOI-2025001
                //             'company_id' => $notifyDetail->company_id,
                //             'location_id' => $notifyDetail->location_id,
                //             'specific_location_id' => $notifyDetail->specific_location_id,
                //             'dept_id' => $notifyDetail->dept_id,
                //             'event_reported_by' => $notifyDetail->event_reported_by,
                //             'resposibility_id' => $resId,
                //             'assigned_date' => $plan->date_by_when,
                //         ];

                //         $officer_email = getsingleUseremail($resId);
                //         Mail::to($officer_email)->queue(new InvestigationAtarSend($details));
                //     }
                // }
            }
            Session::flash('success', __('incident.investigation_report_updated_success'));
            return redirect(admin_url('incident/investigation/list'));
        } catch (Exception $ex) {
            dd($ex);
            Log::error('Error in Investication: ' . $ex->getMessage());
            Session::flash('error', __('incident.something_wrong_later'));
            return redirect(admin_url('incident/investigation/list'));
        }
    }
    public function investUpdate(Request $request)
    {
        try {
            $incident_id = $request->input('incident_id');
            $result = array();
            $result['inc_authority_involved'] = $request->input('authorityInvol') ?? null;
            $result['authority_involved_detail'] = $request->input('authorityInvolved') ?? null;
            $result['injured_person'] = $request->input('InjuredPer') ?? null;
            $result['competency_records'] = $request->input('description') ?? null;
            $result['immediate_causes'] = $request->input('immuediateCause') ?? null;
            $result['possible_root_causes'] = $request->input('possibleCause') ?? null;
            $result['contribute_causal_factor'] = $request->input('contributingCause') ?? null;
            $result['hazard_risk_identify'] = $request->input('hazardRisk') ?? null;
            $result['accitent_avoidable'] = $request->input('accidentAvoidab') ?? null;
            $result['accitent_avoidable_des'] = $request->input('accidentAvoidabdes') ?? null;
            $result['invest_proposed_action'] = $request->input('recommendation') ?? null;
            $result['incident_notify_id'] = $incident_id ?? null;
            $result['incident_work_related'] = $request->input('workrelated') ?? null;
            $result['activity'] = $request->input('activity') ?? null;

            $classficationMstId = $request->input('CLASSFICATION_MST_ID') ?? null;
            if (isset($classficationMstId)) {
                $result['inc_classification'] = implode(',', $classficationMstId);
            }

            $result['injured_person'] = $request->input('hasInjuredPersons') ?? null;
            $result['injured_person_cont'] = $request->input('hasInjuredContractors') ?? null;
            $result['asset_details'] = $request->input('assetDetails') ?? null;
            $result['sumbit_process'] = $request->input('SUMBIT_PROCESS') ?? null;
            $result['reviewed_by'] = '0';
            $result['reviewed_date'] = null;
            $result['reviewed_remark'] = null;
            $result['reviewed_status'] = 'R';
            $result['verified_by'] = '0';
            $result['verified_date'] = null;
            $result['verified_remark'] = null;
            $result['verified_status'] = 'R';
            $result['approved_status'] = 'R';
            $result['approved_by'] = '0';
            $result['approved_date'] = null;
            $result['approved_remark'] = null;
            $result['incident_investigation_id'] = $request->input('incident_investigation_id') ?? null;
            $inc_nodif_data = $this->inc_notif->select('prepared_by', 'prepared_date')->find($incident_id);
            $result['prepared_by'] = $inc_nodif_data->prepared_by ?? null;
            $result['prepared_date'] = $inc_nodif_data->prepared_date ?? null;
            $inv_data = $this->investigation->updateOrInsert($result);
            $notifyDetail = $this->investigation->getNotifyTableData($incident_id);
            $data = [];

            $data['incident_id'] = $notifyDetail->incident_id ?? null;

            $data['incident_notify_id'] = $notifyDetail->incident_notify_id;
            $data['event_date'] = $notifyDetail->event_date;
            $data['event_time'] = $notifyDetail->event_time;
            $data['location_id'] = $notifyDetail->location_id;
            $data['specific_location_id'] = $notifyDetail->specific_location_id;
            $data['specific_location_other'] = $notifyDetail->specific_location_other;
            $data['incident_investigation_id'] = $notifyDetail->incident_investigation_id;
            $data['prepared_by'] = Auth::id();
            $data['inc_authority_involved'] = $notifyDetail->inc_authority_involved;
            $data['authority_involved_detail'] = $notifyDetail->authority_involved_detail;
            $data['injured_person'] = $notifyDetail->injured_person;
            $data['competency_records'] = $notifyDetail->competency_records;
            $data['immediate_causes'] = $notifyDetail->immediate_causes;
            $data['possible_root_causes'] = $notifyDetail->possible_root_causes;
            $data['contribute_causal_factor'] = $notifyDetail->contribute_causal_factor;
            $data['hazard_risk_identify'] = $notifyDetail->hazard_risk_identify;
            $data['accitent_avoidable'] = $notifyDetail->accitent_avoidable;
            $data['invest_proposed_action'] = $notifyDetail->invest_proposed_action;
            $data['incident_work_related'] = $notifyDetail->incident_work_related;
            $data['activity'] = $notifyDetail->activity;
            $data['emp_cont'] = $notifyDetail->emp_cont;
            $data['inc_classification'] = $notifyDetail->inc_classification;
            $data['asset_details'] = $notifyDetail->asset_details;

            $data['changes_place'] = request('SUMBIT_PROCESS') == '0' ? '0' : '1';

            $data['reviewed_by'] = 0;
            $data['reviewed_remark'] = null;
            $data['reviewed_status'] = 'R';
            $data['verified_by'] = 0;
            $data['verified_remark'] = null;
            $data['verified_status'] = 'R';
            $data['approved_status'] = 'R';
            $data['approved_by'] = 0;
            $data['approved_remark'] = null;
            $insertHistory = $this->inc_his->create($data);
            if ($request->filled('STATUS_PROCESS')) {
                $status['ins_app_status'] = $request->input('STATUS_PROCESS');
                $this->inc_notif->where('incident_id', $incident_id)->update($status);
            }
            $superiorDatas = $request->input('superiorDatas', []);
            foreach ($superiorDatas as $supData) {
                $incidentSupId = $supData['incident_sup_id'] ?? null;
                $empId = $supData['supEmployeeId'] ?? null;

                if (empty($empId)) {
                    continue;
                }
                $data = [
                    'emp_id'        => $empId,
                    'name'          => $supData['supEmployeeName'] ?? null,
                    'phone'         => $supData['mobile'] ?? null,
                    'present'       => $supData['present'] ?? null,
                    'user_ref_id'   => Auth::id(),
                    'inc_invest_id' => $notifyDetail->incident_investigation_id,
                ];

                if (!empty($incidentSupId)) {

                    $data['updated_by'] = Auth::id();

                    $this->ins_sup
                        ->where('incident_sup_id', $incidentSupId)
                        ->update($data);

                } else {

                    $this->ins_sup->create($data);

                }
            }
            $invesData = $request->input('invesEmployeeInform', []);
            $n = count($invesData) > 0 ? max(array_keys($invesData)) : 0;
            foreach ($invesData as $index => $data) {
                if (!empty($data)) {
                    $employeeName = $data['employeeInvesName'] ?? '';
                    if ($employeeName !== '0' && $employeeName !== '') {
                        $teamId = $data['inc_investigation_team_id'] ?? null;

                        $record = [
                            'emp_name'                   => $employeeName,
                            'emp_id'                     => $data['invesEmployeeid'] ?? null,
                            'designation_id'             => $data['InvpersonJobTitleId'] ?? null,
                            'phone_no'                   => $data['empMobile'] ?? null,
                            'investigation_team_summary' => $request->input('innvesticationSum'),
                            'inc_invest_id'              => $notifyDetail->incident_investigation_id,
                            'investigation_team_status'  => 1,
                        ];

                        if ($teamId) {
                            $record['updated_by'] = Auth::id();
                            $this->inv_tem->where('inc_investigation_team_id', $teamId)->update($record);
                        } else {
                            $this->inv_tem->create($record);
                        }
                    }
                }
            }
            $injuredDatas = $request->input('injDatas', []);
            $incidentId = $incident_id;
            $investigationId = $notifyDetail->incident_investigation_id;
            foreach ($injuredDatas as $current) {
                if (!empty($current['perEmployeeName'])) {

                    $injured = [
                        'inc_id'       => $incidentId,
                        'inc_inv_id'   => $investigationId,
                        'emp_name'     => $current['perEmployeeName'] ?? '',
                        'emp_id'       => $current['perEmployeeId'] ?? '',
                        'designation'  => $current['perEmployeedesigid'] ?? null,
                        'department'   => $current['perEmployeeDeptid'] ?? null,
                        'dept_head'    => $current['perEmployeeDepthodid'] ?? null,
                        'created_by'   => Auth::id(),
                    ];

                    $injuredPersonId = $current['id'] ?? null;
                    if ($injuredPersonId) {
                        $injured['updated_by'] = Auth::id();
                        $this->invest_emp_det
                            ->where('id', $injuredPersonId)
                            ->update($injured);
                    } else {
                        $injuredPerson = $this->invest_emp_det->create($injured);
                        $injuredPersonId = $injuredPerson->id;
                    }
                }
            }
            $contractorDatas = $request->input('contractorDatas', []);
            $incidentId = $incident_id;
            $investigationId = $notifyDetail->incident_investigation_id;
            foreach ($contractorDatas as $current) {
                if (!empty($current['contractorName'])) {
                    $data = [
                        'inc_id'               => $incidentId,
                        'inc_inv_id'           => $investigationId,
                        'con_name'             => $current['contractorName'],
                        'phone_number'         => $current['contractorPhone'] ?? null,
                        'contract_designation' => $current['contractorDesignation'] ?? null,
                        'remarks'              => $current['contractorRemark'] ?? null,
                        'created_by'           => Auth::id(),
                    ];
                    $contractorId = $current['id'] ?? null;
                    if ($contractorId) {
                        $data['updated_by'] = Auth::id();
                        $this->invest_con_det->where('id', $contractorId)->update($data);
                    } else {
                        $contractor = $this->invest_con_det->create($data);
                    }
                }
            }
            $assets = $request->input('assetDatas', []);
            foreach ($assets as $asset) {
                if (!empty(array_filter($asset))) {
                    $assetId = $asset['inc_asset_detail_id'] ?? null;
                    $data = [
                        'description'                      => $asset['assetDescription'] ?? null,
                        'name_of_operator_driver_master'   => $asset['assetNameOfOperator'] ?? null,
                        'phone_no'                         => $asset['assetPhone'] ?? null,
                        'owner_comp_name'                  => $asset['assetOwner'] ?? null,
                        'plate_no'                         => $asset['assetPlate'] ?? null,
                        'est_cost_of_damage'               => $asset['assetEstimate'] ?? null,
                        'incident_invest_id'               => $notifyDetail->incident_investigation_id,
                    ];
                    if (!empty($assetId)) {

                        $data['updated_by'] = Auth::id();

                        $this->ins_ass
                            ->where('inc_asset_detail_id', $assetId)
                            ->update($data);
                    } else {

                        $data['created_by'] = Auth::id();

                        $this->ins_ass->create($data);

                    }
                }
            }
            $persons = $request->input('personDatas', []);
            foreach ($persons as $person) {

                $personId = $person['invest_interviewed_detail_id'] ?? null;
                $empId = $person['perEmployeeId'] ?? null;

                if (empty($empId)) {
                    continue;
                }

                $personDatas = [
                    'emp_name'      => $person['perEmployeeName'] ?? null,
                    'emp_id'        => $empId,
                    'job_title'     => $person['personJobTitleId'] ?? null,
                    'phone'         => $person['personMobile'] ?? null,
                    'inc_invest_id' => $notifyDetail->incident_investigation_id,
                ];

                if (!empty($personId)) {

                    $personDatas['updated_by'] = Auth::id();

                    $this->ins_int
                        ->where('invest_interviewed_detail_id', $personId)
                        ->update($personDatas);

                } else {

                    $personDatas['created_by'] = Auth::id();

                    $this->ins_int->create($personDatas);
                }
            }
            $personconDatas = $request->input('personconDatas', []);
            foreach ($personconDatas as $entry) {
                if (empty(array_filter($entry))) {
                    continue;
                }
                $interviewedDetailId = $entry['invest_interviewed_detail_id'] ?? null;

                $con_data = [
                    'inc_invest_id' => $notifyDetail->incident_investigation_id,
                    'con_name'      => $entry['con_name'] ?? null,
                    'job_title'     => $entry['DESIGNATION_NAME'] ?? null,
                    'phone'         => $entry['personMobile'] ?? null,
                    'remark'        => $entry['remarks'] ?? null,
                ];
                if (!empty($interviewedDetailId)) {
                    $con_data['updated_by'] = Auth::id();

                    $this->ins_int_co
                        ->where('invest_interviewed_detail_id', $interviewedDetailId)
                        ->update($con_data);
                } else {
                    $con_data['created_by'] = Auth::id();
                    $this->ins_int_co->create($con_data);
                }
            }
            $activePlans = $request->input('activePlanDatas', []);
            foreach ($activePlans as $data) {
                if (empty($data['activeResponName'])) {
                    continue;
                }
                $actionPlanId = $data['action_plan_id'] ?? $data['ACTION_PLAN_ID'] ?? null;
                $saveData = [
                    'ca_pa_desc'       => $data['activePreventive'] ?? null,
                    'resposibility_id' => decryptId($data['activeResponName']),
                    'date_by_when'     => isset($data['activeDate']) ? date('Y-m-d', strtotime($data['activeDate'])) : null,
                    'inc_invest_id'    => $notifyDetail->incident_investigation_id ?? null,
                ];
                if (!empty($actionPlanId)) {

                    $saveData['updated_by'] = Auth::id();

                    $this->ins_act_pla
                        ->where('action_plan_id', $actionPlanId)
                        ->update($saveData);
                } else {
                    $saveData['created_by'] = Auth::id();
                    $this->ins_act_pla->create($saveData);
                }
            }
            $incidentInvestId = $request->input('incident_investigation_id');
            $circumstanceDatas = $request->input('circumstanceDatas', []);
            foreach ($circumstanceDatas as $data) {
                if (empty(array_filter($data))) {
                    continue;
                }
                $circumstanceId = $data['inc_circumstance_info'] ?? null;
                $circums_data = [
                    'inc_invest_id'            => $incidentInvestId,
                    'circumstance_desc'        => trim($data['circumDescrOne'] ?? ''),
                    'circumstance_desc_two'    => $data['circumDescrTwo'] ?? null,
                    'circumstance_desc_three'  => $data['circumDescrThree'] ?? null,
                    'circumstance_desc_four'   => $data['circumDescrFour'] ?? null,
                    'circumstance_desc_five'   => $data['circumDescrFive'] ?? null,
                    'count_column'             => $data['count_column'] ?? $data['COUNT_COLUMN'] ?? null,
                ];
                if (!empty($circumstanceId)) {

                    $circums_data['updated_by'] = Auth::id();
                    $this->ins_cir
                        ->where('inc_circumstance_info', $circumstanceId)
                        ->update($circums_data);

                } else {
                    $circums_data['created_by'] = Auth::id();
                    $this->ins_cir->create($circums_data);
                }
            }
            $attachDatas = $request->input('attachments', []);
            $files = $request->file('attachments');
            $destinationPath = storage_path('app/public/incident/UploadDocument/' . $incidentInvestId . '/');
            if (!File::exists($destinationPath)) {
                File::makeDirectory($destinationPath, 0777, true, true);
            }
            foreach ($attachDatas as $i => $data) {
                $file = $files[$i]['file'] ?? null;
                $attachId = $data['invest_attachment_id'] ?? null;
                if ($file) {
                    $ext = $file->getClientOriginalExtension();
                    $originalName = $file->getClientOriginalName();
                    $size = $file->getSize();
                    $mime = $file->getMimeType();
                    $uniqueName = Str::uuid()->toString() . '.' . $ext;
                    $file->move($destinationPath, $uniqueName);
                    $fileMeta = [
                        'file_org_filename' => $originalName,
                        'file_name'         => $uniqueName,
                        'file_size'         => $size,
                        'file_ext'          => $ext,
                        'file_path'         => 'storage/incident/UploadDocument/' . $incidentInvestId,
                        'file_type'         => $mime,
                    ];
                    $attachmentData = [
                        'inc_invest_id'       => $incidentInvestId,
                        'invest_doc_type'     => 'ATTACHDOC',
                        'file_path'           => $fileMeta['file_path'],
                        'file_org_filename'   => $fileMeta['file_org_filename'],
                        'file_name'           => $fileMeta['file_name'],
                        'file_size'           => $fileMeta['file_size'],
                        'file_ext'            => $fileMeta['file_ext'],
                        'description'         => $data['description'] ?? null,
                        'created_by'          => Auth::id(),
                    ];
                    if ($attachId) {
                        $attachmentData['updated_by'] = Auth::id();
                        $this->ins_att->where('invest_attachment_id', $attachId)->update($attachmentData);
                    } else {
                        $this->ins_att->create($attachmentData);
                    }
                } elseif ($attachId) {
                    $this->ins_att->where('invest_attachment_id', $attachId)->update([
                        'description' => $data['description'] ?? null,
                        'updated_by'  => Auth::id(),
                    ]);
                } elseif (!empty($data['description'])) {
                    $this->ins_att->create([
                        'inc_invest_id'     => $incidentInvestId,
                        'invest_doc_type'   => 'ATTACHDOC',
                        'description'       => $data['description'],
                        'created_by'        => Auth::id(),
                    ]);
                }
            }
            if ($request->filled('userfile')) {
                $description = $request->input('userfile');
                $attachmentId = $request->input('invest_attachment_id');
                $data = [
                    'description'       => $description,
                    'inc_invest_id'     => $incidentInvestId,
                    'invest_doc_type'   => 'ROOTDOC',
                    'updated_by'        => Auth::id(),
                ];
                if ($attachmentId) {
                    $this->ins_att->where('invest_attachment_id', $attachmentId)->update($data);
                } else {
                    $data['created_by'] = Auth::id();
                    $this->ins_att->create($data);
                }
                $userData = [
                    'user_id'                  => Auth::id(),
                    'incident_notify_id'       => encryptId($incident_id), // Assuming `id` is encrypted
                    'incident_notify_id_decrypt' => $incident_id,
                    'module'                   => 'Incident Investigation',
                    'process'                  => 'Updated',
                    'value'                    => 'Incident Investigation Updated: ' . json_encode($result),
                ];
                $audit = $this->inc_act_aud->create($userData);
            }
            $incident_Data = $this->inc_notif->find($incident_id);
            if ($request->SUMBIT_PROCESS != 0) {
                $details = [
                    'incident_id' => $incident_id,
                    'incident_notify_id' => $incident_Data->incident_notify_id, //NOI-2025001
                    'location_id' => $notifyDetail->location_id,
                    'specific_location_id' => $notifyDetail->specific_location_id,
                    'dept_id' => $notifyDetail->dept_id,
                    'event_reported_by' => $notifyDetail->event_reported_by,
                ];
                $dept_head_role = ROLE_DEPT_HEAD;
                $reviewer_role = ROLE_REVIEWER;
                $dept_heads = [];
                $reviewers = [];
                //dept_head
                $dept_id = $details['dept_id'];
                $heads = getDeptHead($dept_id, $dept_head_role);
                $head_ids = array_map(function ($head) {
                    return is_object($head) ? $head->user_id : $head;
                }, $heads);
                $dept_heads = array_merge($dept_heads, $head_ids);
                //reviewer
                $reviewers_data = getReviewers($reviewer_role);
                $reviewer_ids = array_map(function ($reviewer) {
                    return is_object($reviewer) ? $reviewer->user_id : $reviewer;
                }, $reviewers_data);
                $reviewers = array_merge($reviewer_ids);
                $allUserIds = array_unique(array_merge($reviewers, $dept_heads));
                $officer_email = getUseremail($allUserIds);
                // dd($officer_email);
                Mail::to($officer_email)->queue(new InvestigationUpdateEmail($details));
                $investigation_id = $notifyDetail->incident_investigation_id;
                $message = __('incident.investigation_updated_waiting_review');
                $img = asset('assets/images/notifcation.png');
                $notificationData = array(
                    'notification_type' => 1,
                    'module_type' => 8,
                    'notification_message' => $message,
                    'mobile_notification' => json_encode(value: array(
                        'title' => $message,
                        'message' => __('incident.investigation_updated_notification', ['user' => getUsername($details['event_reported_by'])]),
                        'icon' => $img,
                        'module' => 8,
                        'style' => 'font-size: 1rem;'
                    )),
                    'web_link' => admin_url('incident/investigation/investigate_approve/' . encryptId($investigation_id)),
                    'assigned_user' => implode(',', $allUserIds),
                    'created_by' => Auth::id(),
                );
                notificationSave($notificationData);
            }
            Session::flash('success', __('incident.investigation_report_updated_success'));
            return redirect(admin_url('incident/investigation/list'));
        } catch (Exception $ex) {
            dd($ex);
            Log::error('Error in Investication: ' . $ex->getMessage());
            Session::flash('error', __('incident.something_wrong_later'));
            return redirect(admin_url('incident/investigation/list'));
        }
    }
    public function investSaveReview(Request $request)
    {
        try {
            $incident_id = $request->input('incident_id');
            $investigation_id = $request->input('incident_investigation_id');
            $incident_Data = $this->inc_notif->find($incident_id);
            $investigation_Data = $this->investigation->find($investigation_id);

            if (!$incident_Data || !$investigation_Data) {
                Session::flash('error', __('incident.something_wrong_later'));
                return redirect(admin_url('incident/investigation/list'));
            }

            if ($request->has('ReviewAcpRej')) {
                if (!in_array((int)$incident_Data->ins_app_status, [13, 9])) {
                    Session::flash('info', __('incident.review_action_already_completed'));
                    return redirect(admin_url('incident/investigation/investigate_approve/' . encryptId($investigation_id)));
                }
            } elseif ($request->has('VerifiedAcpRej')) {
                if (!in_array((int)$incident_Data->ins_app_status, [6, 11])) {
                    Session::flash('info', __('incident.verification_action_already_completed'));
                    return redirect(admin_url('incident/investigation/investigate_approve/' . encryptId($investigation_id)));
                }
            } elseif ($request->has('ApprovedAcpRej')) {
                if ((int)$incident_Data->ins_app_status !== 8) {
                    Session::flash('info', __('incident.approval_action_already_completed'));
                    return redirect(admin_url('incident/investigation/investigate_approve/' . encryptId($investigation_id)));
                }
            } else {
                return redirect(admin_url('incident/investigation/investigate_approve/' . encryptId($investigation_id)));
            }

            $IncidentPermission = INCPERM;
            $userRoles = getUserRoleId(Auth::id());
            $isSupAdmin = !empty(array_intersect($userRoles, $IncidentPermission['view_supadmin'] ?? []));
            $investigationUpdate = [];
            if ($request->has('ReviewAcpRej')) {
                if (!$isSupAdmin && empty(array_intersect($userRoles, $IncidentPermission['reviewer'] ?? []))) {
                    Session::flash('error', __('incident.something_wrong_later'));
                    return redirect(admin_url('incident/investigation/list'));
                }
                $validator = Validator::make($request->all(), [
                    'ReviewAcpRej' => 'required|in:A,R',
                    'reviewdBy' => 'required|string',
                ], [
                    'reviewdBy.required' => __('incident.reviewer_remarks_required'),
                ]);
                if ($validator->fails()) {
                    return redirect()->back()->withErrors($validator)->withInput();
                }
                if ($request->input('ReviewAcpRej') === 'R') {
                    $status = '7';
                    $approval_type_id = 2;
                    $investigationUpdate['reviewed_status'] = 'R';
                } else {
                    $status = '6';
                    $approval_type_id = 1;
                    $investigationUpdate['reviewed_status'] = 'A';
                }
                $investigationUpdate['reviewed_by'] = Auth::id();
                $investigationUpdate['reviewed_date'] = date('Y-m-d H:i:s');
                $investigationUpdate['reviewed_remark'] = $request->reviewdBy ?? null;
            }
            if ($request->has('VerifiedAcpRej')) {
                if (!$isSupAdmin && empty(array_intersect($userRoles, $IncidentPermission['verifier'] ?? []))) {
                    Session::flash('error', __('incident.something_wrong_later'));
                    return redirect(admin_url('incident/investigation/list'));
                }
                $validator = Validator::make($request->all(), [
                    'VerifiedAcpRej' => 'required|in:A,R',
                    'verifiedBy' => 'required|string',
                ], [
                    'verifiedBy.required' => __('incident.remarks_required'),
                ]);
                if ($validator->fails()) {
                    return redirect()->back()->withErrors($validator)->withInput();
                }
                if ($request->input('VerifiedAcpRej') === 'R') {
                    $status = '9';
                    $approval_type_id = 4;
                    $investigationUpdate['verified_status'] = 'R';
                } else {
                    $status = '8';
                    $approval_type_id = 3;
                    $investigationUpdate['verified_status'] = 'A';
                }
                $investigationUpdate['verified_by'] = Auth::id();
                $investigationUpdate['verified_date'] = date('Y-m-d H:i:s');
                $investigationUpdate['verified_remark'] = $request->verifiedBy ?? null;
            }
            if ($request->has('ApprovedAcpRej')) {
                if (!$isSupAdmin && empty(array_intersect($userRoles, array_merge($IncidentPermission['approve'] ?? [], $IncidentPermission['approve_final'] ?? [])))) {
                    Session::flash('error', __('incident.something_wrong_later'));
                    return redirect(admin_url('incident/investigation/list'));
                }
                $validator = Validator::make($request->all(), [
                    'ApprovedAcpRej' => 'required|in:A,R',
                    'approvedBy' => 'required|string',
                ], [
                    'approvedBy.required' => __('incident.remarks_required'),
                ]);
                if ($validator->fails()) {
                    return redirect()->back()->withErrors($validator)->withInput();
                }
                if ($request->input('ApprovedAcpRej') === 'R') {
                    $status = '11';
                    $approval_type_id = 6;
                    $investigationUpdate['approved_status'] = 'R';
                } else {
                    $status = '12';
                    $approval_type_id = 5;
                    $investigationUpdate['approved_status'] = 'A';
                }
                $investigationUpdate['approved_by'] = Auth::id();
                $investigationUpdate['approved_date'] = date('Y-m-d H:i:s');
                $investigationUpdate['approved_remark'] = $request->approvedBy ?? null;
            }
            $inv_log = $this->inc_app_log->approval($incident_id, $investigation_id, $request, $approval_type_id);
            $status_data['ins_app_status'] = $status;
            $this->inc_notif->where('incident_id', $incident_id)->update($status_data);
            if (!empty($investigationUpdate)) {
                $this->investigation->where('incident_investigation_id', $investigation_id)->update($investigationUpdate);
            }

            //notification and mail
            $details = [
                'incident_id' => $incident_id,
                'incident_notify_id' => $incident_Data->incident_notify_id, //NOI-2025001
                'location_id' => $incident_Data->location_id,
                'specific_location_id' => $incident_Data->specific_location_id,
                'dept_id' => $incident_Data->dept_id,
                'event_reported_by' => $incident_Data->event_reported_by,
            ];
            $sending_ids = [];
            if ($request->has('ReviewAcpRej')) {
                if ($request->input('ReviewAcpRej') === 'R') {
                    $Investigation_creater_id = $incident_Data->lead_investigator_id ?: $investigation_Data->created_by;
                    $sending_ids = array_filter([$Investigation_creater_id]);
                    $details['approval_stage'] = 'reviewer_reject';
                    $details['approval_content'] = __('incident.reviewer_rejected');
                    $message = __('incident.investigation_rejected_by_reviewer');
                    $message_text = __('incident.investigation_review_rejected_notification', ['user' => getUsername($inv_log->approver_log_id)]);
                } elseif ($request->input('ReviewAcpRej') === 'A') {
                    $verifier_ids = [];
                    foreach ($IncidentPermission['verifier'] ?? [] as $vRole) {
                        foreach (getVerifiers($vRole) as $verifier) {
                            $verifier_ids[] = is_object($verifier) ? $verifier->user_id : $verifier;
                        }
                    }
                    $sending_ids = array_values(array_unique(array_filter($verifier_ids)));
                    $details['approval_stage'] = 'reviewer_approval';
                    $details['approval_content'] = __('incident.reviewer_approval');
                    $message = __('incident.investigation_approved_by_reviewer');
                    $message_text = __('incident.investigation_review_approved_notification', ['user' => getUsername($inv_log->approver_log_id)]);
                }
            }
            if ($request->has('VerifiedAcpRej')) {
                if ($request->input('VerifiedAcpRej') === 'R') {
                    $reviewer_ids = [];
                    foreach ($IncidentPermission['reviewer'] ?? [] as $rRole) {
                        foreach (getReviewers($rRole) as $reviewer) {
                            $reviewer_ids[] = is_object($reviewer) ? $reviewer->user_id : $reviewer;
                        }
                    }
                    $sending_ids = array_values(array_unique(array_filter($reviewer_ids)));
                    $details['approval_stage'] = 'verifier_reject';
                    $details['approval_content'] = __('incident.verifier_rejected');
                    $message = __('incident.investigation_rejected_by_verifier');
                    $message_text = __('incident.investigation_verification_rejected_notification', ['user' => getUsername($inv_log->approver_log_id)]);
                } elseif ($request->input('VerifiedAcpRej') === 'A') {
                    $approver_ids = [];
                    foreach (array_unique(array_merge($IncidentPermission['approve'] ?? [], $IncidentPermission['approve_final'] ?? [])) as $aRole) {
                        foreach (getApprovers($aRole) as $approver) {
                            $approver_ids[] = is_object($approver) ? $approver->user_id : $approver;
                        }
                    }
                    $sending_ids = array_values(array_unique(array_filter($approver_ids)));
                    $details['approval_stage'] = 'verifier_approval';
                    $details['approval_content'] = __('incident.verifier_approval');
                    $message = __('incident.investigation_approved_by_verifier');
                    $message_text = __('incident.investigation_verification_approved_notification', ['user' => getUsername($inv_log->approver_log_id)]);
                }
            }
            if ($request->has('ApprovedAcpRej')) {
                if ($request->input('ApprovedAcpRej') === 'R') {
                    $verifier_ids = [];
                    foreach ($IncidentPermission['verifier'] ?? [] as $vRole) {
                        foreach (getVerifiers($vRole) as $verifier) {
                            $verifier_ids[] = is_object($verifier) ? $verifier->user_id : $verifier;
                        }
                    }
                    $sending_ids = array_values(array_unique(array_filter($verifier_ids)));
                    $details['approval_stage'] = 'approver_reject';
                    $details['approval_content'] = __('incident.approver_rejected');
                    $message = __('incident.investigation_rejected_by_approver');
                    $message_text = __('incident.investigation_final_approval_rejected_notification', ['user' => getUsername($inv_log->approver_log_id)]);
                } elseif ($request->input('ApprovedAcpRej') === 'A') {
                    $Investigation_creater_id = $investigation_Data->created_by;
                    $Incident_creater_id = $incident_Data->event_reported_by;
                    $sending_ids = array_values(array_filter(array_unique([
                        $Investigation_creater_id,
                        $Incident_creater_id,
                        $incident_Data->lead_investigator_id
                    ])));
                    $details['approval_stage'] = 'approver_approval';
                    $details['approval_content'] = __('incident.approver_approval');
                    $message = __('incident.investigation_approved_by_approver');
                    $message_text = __('incident.investigation_final_approval_approved_notification', ['user' => getUsername($inv_log->approver_log_id)]);
                }
            }
            $dept_head_role = ROLE_DEPT_HEAD;
            $dept_heads = [];
            $dept_id = $details['dept_id'];
            $heads = getDeptHead($dept_id, $dept_head_role);
            $head_ids = array_map(function ($head) {
                return is_object($head) ? $head->user_id : $head;
            }, $heads);
            $dept_heads = array_merge($dept_heads, $head_ids);
            $allUserIds = array_values(array_filter(array_unique(array_merge($sending_ids, $dept_heads))));
            $officer_email = !empty($allUserIds) ? getUseremail($allUserIds) : [];
            if (!empty($officer_email)) {
                Mail::to($officer_email)->queue(new InvestigationApprovalsEmail($details));
            }
            $investigation_id = $investigation_id;
            $img = asset('assets/images/notifcation.png');
            $notificationData = array(
                'notification_type' => 1,
                'module_type' => 8,
                'notification_message' => $message,
                'mobile_notification' => json_encode(value: array(
                    'title' => $message,
                    'message' => $message_text,
                    'icon' => $img,
                    'module' => 8,
                    'style' => 'font-size: 1rem;'
                )),
                'web_link' => admin_url('incident/investigation/investigate_approve/' . encryptId($investigation_id)),
                'assigned_user' => implode(',', $allUserIds),
                'created_by' => Auth::id(),
            );
            notificationSave($notificationData);
            Session::flash('success', __('incident.investigation_report_updated_success'));
            return redirect(admin_url('incident/investigation/list'));
        } catch (Exception $ex) {
            dd($ex);
            Log::error('Error in Investication: ' . $ex->getMessage());
            Session::flash('error', __('incident.something_wrong_later'));
            return redirect(admin_url('incident/investigation/list'));
        }
    }
    public function sup_deleteone(Request $request)
    {
        try {
            $id = $request->input('id');
            if ($id) {
                $this->ins_sup->deleteonerecord($id);
                return response()->json(['status' => 'success', 'msg' => __('incident.contractor_deleted')], 200);
            } else {
                return response()->json(['status' => 'error', 'msg' => __('incident.contractor_not_found')], 404);
            }
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => __('incident.error_occurred_try_later')], 500);
        }
    }
    public function inv_deleteone(Request $request)
    {
        try {
            $id = $request->input('id');
            if ($id) {
                $this->inv_tem->deleteonerecord($id);
                return response()->json(['status' => 'success', 'msg' => __('incident.contractor_deleted')], 200);
            } else {
                return response()->json(['status' => 'error', 'msg' => __('incident.contractor_not_found')], 404);
            }
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => __('incident.error_occurred_try_later')], 500);
        }
    }
    public function ass_deleteone(Request $request)
    {
        try {
            $id = $request->input('id');
            if ($id) {
                $this->ins_ass->deleteonerecord($id);
                return response()->json(['status' => 'success', 'msg' => __('incident.contractor_deleted')], 200);
            } else {
                return response()->json(['status' => 'error', 'msg' => __('incident.contractor_not_found')], 404);
            }
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => __('incident.error_occurred_try_later')], 500);
        }
    }
    public function per_emp_deleteone(Request $request)
    {
        try {
            $id = $request->input('id');
            if ($id) {
                $this->ins_int->deleteonerecord($id);
                return response()->json(['status' => 'success', 'msg' => __('incident.contractor_deleted')], 200);
            } else {
                return response()->json(['status' => 'error', 'msg' => __('incident.contractor_not_found')], 404);
            }
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => __('incident.error_occurred_try_later')], 500);
        }
    }
    public function per_con_deleteone(Request $request)
    {
        try {
            $id = $request->input('id');
            if ($id) {
                $this->ins_int_co->deleteonerecord($id);
                return response()->json(['status' => 'success', 'msg' => __('incident.contractor_deleted')], 200);
            } else {
                return response()->json(['status' => 'error', 'msg' => __('incident.contractor_not_found')], 404);
            }
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => __('incident.error_occurred_try_later')], 500);
        }
    }
    public function cir_deleteone(Request $request)
    {
        try {
            $id = $request->input('id');
            if ($id) {
                $this->ins_cir->deleteonerecord($id);
                return response()->json(['status' => 'success', 'msg' => __('incident.contractor_deleted')], 200);
            } else {
                return response()->json(['status' => 'error', 'msg' => __('incident.contractor_not_found')], 404);
            }
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => __('incident.error_occurred_try_later')], 500);
        }
    }
    public function act_deleteone(Request $request)
    {
        try {
            $id = $request->input('id');
            if ($id) {
                $this->ins_act_pla->deleteonerecord($id);
                return response()->json(['status' => 'success', 'msg' => __('incident.contractor_deleted')], 200);
            } else {
                return response()->json(['status' => 'error', 'msg' => __('incident.contractor_not_found')], 404);
            }
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => __('incident.error_occurred_try_later')], 500);
        }
    }
    public function attach_deleteone(Request $request)
    {
        try {
            $id = $request->input('id');
            if ($id) {
                $this->ins_att->deleteonerecord($id);
                return response()->json(['status' => 'success', 'msg' => __('incident.contractor_deleted')], 200);
            } else {
                return response()->json(['status' => 'error', 'msg' => __('incident.contractor_not_found')], 404);
            }
        } catch (Exception $ex) {
            dd($ex);
            return response()->json(['status' => 'error', 'msg' => __('incident.error_occurred_try_later')], 500);
        }
    }

    public function addInjury(Request $request)
    {
        try {
            $addInjury = $this->inc_inv_bdy_parts->addInjury();
            return $addInjury;
        } catch (Exception $ex) {
            dd($ex);
            return response()->json(['status' => 'error', 'msg' => __('incident.try_after_some_time')], 406);
        }
    }

    public function getEmpdetails(Request $request)
    {
        try {
            $getEmpdetails = $this->inc_inv_bdy_parts->getEmpdetails();
            return $getEmpdetails;
        } catch (Exception $ex) {
            dd($ex);
            return response()->json(['status' => 'error', 'msg' => __('incident.try_after_some_time')], 406);
        }
    }
}
