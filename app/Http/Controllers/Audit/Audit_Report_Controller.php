<?php

namespace App\Http\Controllers\Audit;

use Illuminate\Support\Facades\Session;
use Exception;
use DataTables;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Audit\Audit_Plan_Model;
use App\Models\Audit\Audit_report\Audit_Report_Model;
use App\Models\Audit\Audit_type_model;
use App\Models\Audit\Audit_report\Audit_Plan_Status;
use App\Models\Audit\Audit_report\Audit_Approval_Log;
use App\Models\Audit\Audit_report\Audit_Reschedule_Log;
use App\Models\Audit\Audit_report\Audit_Report_Escalation_log;
use App\Models\Audit\Audit_CA_Model;
use App\Models\Audit\Audit_report\Audit_Other_Details;
use App\Models\Admin\Master\Unit;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Spatie\SimpleExcel\SimpleExcelWriter;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use App\Models\Admin\EmployeeManagement\Employee;
use Illuminate\Support\Facades\Mail;
use App\Mail\Audit\AuditDeptHeadApproval;
use App\Mail\Audit\AuditReshedule;
use App\Mail\Audit\AuditResheduleReject;
use App\Mail\Audit\Auditshedulerequest;
use App\Mail\Audit\AuditAtarEmail;
use App\Mail\Audit\AuditHodApproval;
use App\Mail\Audit\AuditPlantHeadApproval;
use App\Models\Admin\Master\Company;
use Spatie\Permission\Models\Permission;

class Audit_Report_Controller extends Controller
{
    private $audit_plan;
    private $audit_report;
    private $audit_type;
    private $auditreport_status;
    private $auditapproval_log;
    private $auditreschedule_log;
    private $auditescalation_log;
    private $atar;
    private $atar_other;
    private $unit;
    private $employee;
    private $company;
    public function __construct()
    {
        $this->audit_plan = new Audit_Plan_Model();
        $this->audit_report = new Audit_Report_Model();
        $this->audit_type = new Audit_type_model();
        $this->auditreport_status = new Audit_Plan_Status();
        $this->auditapproval_log = new Audit_Approval_Log();
        $this->auditreschedule_log = new Audit_Reschedule_Log();
        $this->auditescalation_log = new Audit_Report_Escalation_log();
        $this->atar = new Audit_CA_Model();
        $this->atar_other = new Audit_Other_Details();
        $this->unit = new Unit();
        $this->employee = new Employee();
        $this->company = new Company();
    }
    public function index(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data =  $this->audit_report->list();
                    // dd(  $data);
                    $datatables = Datatables::of($data['data'])
                        ->addIndexColumn()
                        ->addColumn('start_date', function ($row) {
                            return Displaydateformat($row->start_date);
                        })
                        ->addColumn('audit_reference', function ($row) {
                            return 'AUDIT-REF-' . str_pad($row->audit_plan_auto_id, 5, '0', STR_PAD_LEFT);
                        })
                        ->addColumn('end_date', function ($row) {
                            return Displaydateformat($row->end_date);
                        })
                        ->editColumn('status_text', function ($row) {
                            return $row->status_text;
                        })
                        ->addColumn('action', function ($row) {
                            $user = Auth::user();
                            $user_id = Auth::id();
                            $empId = $user->id;
                            $user_type = $user->role;
                            $auditors = explode(',', $row->auditor);
                            $auditees = explode(',', $row->auditee);
                            $btn = '';
                            $btn .= ' <a href="' . admin_url('audit/report/' . encryptId($row->audit_plan_auto_id)) . '" class="" title="Edit">
                            <i class="fa-solid fa-square-check"></i>
                            </a>';
                            if (
                                $row->audit_plan_app_status == 6 &&
                                (
                                    $user_type == ROLE_SUPERADMIN ||
                                    $user_type == ROLE_ADMIN ||
                                    in_array($empId, $auditors) || in_array($empId, $auditees)
                                )
                            ) {
                                $btn .= ' <a href="' . admin_url('audit/ca_report/' . encryptId($row->audit_plan_auto_id)) . '" class="" title="Edit">
                                            <i class="fa-solid  fa-clipboard-list text-orange"></i>
                                        </a>';
                            }
                            if (($row->audit_plan_app_status == 10 || $row->audit_plan_app_status == 7) && (in_array($empId, $auditors) || in_array($empId, $auditees) || $user_type == ROLE_SUPERADMIN || $user_type == ROLE_ADMIN) ) {
                                $btn .= ' <a href="' . admin_url('audit/ca_report_edit/' . encryptId($row->audit_plan_auto_id)) . '" class="" title="Edit">
                                <i class="fa-solid fa-clipboard-list text-orange"></i>
                                </a>';
                            }
                            if (CheckUserPermission('delete')) {
                                $btn .= '<a href="javascript:void(0);" class="recordDelete1" data-id="' . encryptId($row->audit_plan_auto_id) . '" data-login_id="' . encryptId($row->login_id) . '" title="Delete">
                                        <i class="fa-solid fa-trash text-danger"></i>
                                     </a>';
                            }
                            // if (CheckUserPermission('pdf') ) {
                            $btn .= ' <a href="' . admin_url('audit/report/pdf/' . encryptId($row->audit_plan_auto_id)) . '" class="" title="PDF">
                                <i class="fas fa-file-pdf"></i>
                                </a>';
                            // }
                            return $btn;
                        })
                        ->rawColumns(['action', 'start_date', 'status_text', 'audit_reference'])
                        ->setFilteredRecords($data['total_records'])
                        ->setTotalRecords($data['total_records'])
                        ->skipPaging()
                        ->make(true);
                    return $datatables;
                } catch (Exception $ex) {
                    dd($ex);
                    return response()->json(['status' => 'error', 'msg' => 'Please try after some time'], 406);
                }
            }
        }
        $companyList  = $this->company->select('id', 'company_name')->where('status', '1')->get();
        $unitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
        $AuditStatus  = $this->auditreport_status
            ->select('status_id', 'status_text')
            ->where('status', '1')
            ->get()
            ->map(function ($item) {
                $item->status_text = strip_tags($item->status_text);
                return $item;
            });
        $audit_type  = $this->audit_type->select('audit_id', 'audit_type')->where('audit_type_status', '1')->get();
        $data = array(
            'companyList' => $companyList,
            'unitList' => $unitList,
            'audit_type' => $audit_type,
            'AuditStatus' => $AuditStatus,
            'month' => $request->get('month'),
            'audit_plan_app_status' => $request->get('audit_plan_app_status'),
            'company' => $request->get('company'),
            'location' => $request->get('location'),
            'unit' => $request->get('unit'),
            'start_date' => $request->get('start_date'),
            'end_date' => $request->get('end_date'),
            'delete_url' => admin_url('audit/audit_report/delete'),
        );
        return view('audit_management.audit_report.list', $data);
    }
    public function Delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->audit_report->deletereport($id);
            return response()->json(['status' => 'success', 'msg' => 'Audit Report  deleted successfully'], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => 'Please try after some time'], 406);
        }
    }
    public function ExportExcel(Request $request)
    {
        try {
            $allData = $this->audit_report->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', 'No data found');
            }
            $header = [
                __("common.sno"),
                'Audit ID',
                'Audit Report ID',
                __("common.company_name"),
                __("common.loc_name"),
                __("common.unit_name"),
                __("common.dept_name"),
                __("common.start_date"),
                __("common.end_date"),
                'Status',
            ];
            $i = 1;
            foreach ($allData as $data) {
                $export = [];
                $export[] =  $i;
                $export[] =  $data->audit_plan_id;
                $export[] =  'AUDIT-REF-' . str_pad($data->audit_plan_auto_id, 5, '0', STR_PAD_LEFT);
                $export[] =   $data->company_name;
                $export[] =   $data->location_name;
                $export[] =   $data->unit_name;
                $export[] =  $data->department_name;
                $export[] =  Displaydateformat($data->start_date);
                $export[] =  Displaydateformat($data->end_date);
                $export[] = strip_tags($data->status_text);
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload('Audit Report.xlsx')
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
            $allData = $this->audit_report->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', 'No data found');
            }
            $header = [
                __("common.sno"),
                'Audit ID',
                'Audit Report ID',
                __("common.company_name"),
                __("common.loc_name"),
                __("common.unit_name"),
                __("common.dept_name"),
                __("common.start_date"),
                __("common.end_date"),
                'Status',
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => "Audit Report Details",
            );
            $property = [
                'tempDir' => 'public/pdf/temp/',
                'mode' => 'c',
                'margin_left' => 10,
                'margin_right' => 10,
                'margin_top' => 10,
            ];
            $mpdf = new \Mpdf\Mpdf($property);
            $mpdf->setAutoTopMargin = 'stretch';
            $mpdf->SetWatermarkText("NEOEHS", 0.2, 45);
            $mpdf->showWatermarkText = true;
            $view = view('audit_management.audit_report.pdf', $data);
            $html = $view->render();
            $mpdf->WriteHTML($html);
            $filename = "Audit Report.pdf";
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
            dd($ex);
        }
    }
    public function ReportApprovals(Request $request)
    {
        try {
            $user = Auth::user();
            $user_type = $user->role;
            $audit_plan_auto_id = decryptId($request->audit_plan_auto_id);
            $AuditReportData = $this->audit_report->find($audit_plan_auto_id);
            $Permission=PERMIS;
            $verifierrole = $Permission['verifier'];
            $verifiers = getVerifiers($verifierrole);// returns array of objects or IDs

            $verifier_ids = array_map(function ($verifiers) {
                    return is_object($verifiers) ? $verifiers->user_id : $verifiers;
                }, $verifiers);
            $dept_head_role = ROLE_DEPT_HEAD;
            $dept_id = $AuditReportData->audit_dept_id;
            $heads = getDeptHead($dept_id, $dept_head_role); // returns array of objects or IDs
            $Department_head_ids = array_map(function ($head) {
                return is_object($head) ? $head->user_id : $head;
            }, $heads);
            $Auditfkid = $AuditReportData->audit_fk_id;
            $AuditPlanData = $this->audit_plan->find($Auditfkid);
            $approverrole = $Permission['approve'];
            $approvers = getApprovers($approverrole);
            $approver_ids = array_map(function ($approvers) {
                return $approvers->user_id;
            }, $approvers);
            $Aupprovar_type_id = $AuditPlanData->audit_reporter_type_id ?? '';
            $AuditorApprovalDetails = $this->auditapproval_log->getapprovaldata($audit_plan_auto_id);
            $CaDetails = $this->atar->getplanautodata($audit_plan_auto_id);
            $DeptapprovalDetails = $this->auditescalation_log->getdeptapprovdata($audit_plan_auto_id);
            $PlantapprovalDetails = $this->auditescalation_log->getplantapprovdata($audit_plan_auto_id);
            $audit_ca = $this->atar->getdata($audit_plan_auto_id);
            $audit_other_recom_rep = $this->atar_other->recom_rep_getdata($audit_plan_auto_id);
            $audit_other_folow_rep = $this->atar_other->folow_rep_getdata($audit_plan_auto_id);
            $user_id = Auth::id();
            $user = Auth::user();
            $username = getUserRoleName($user_id);
            $Designation = getUserdesignation($user_id);
            $lead_auditor = $AuditReportData->lead_auditor;
            $lead_auditee = $AuditReportData->lead_auditee;
            $data = array(
                'AuditPlanData' => $AuditPlanData,
                'AuditReportData' => $AuditReportData,
                'Aupprovar_type_id' => $Aupprovar_type_id,
                'user_id' => $user_id,
                'user' => $user,
                'username' => $username,
                'Designation' => $Designation,
                'AuditorApprovalDetails' => $AuditorApprovalDetails,
                'CaDetails' => $CaDetails,
                'DeptapprovalDetails' => $DeptapprovalDetails,
                'PlantapprovalDetails' => $PlantapprovalDetails,
                'audit_ca' => $audit_ca,
                'audit_other_recom_rep' => $audit_other_recom_rep,
                'audit_other_folow_rep' => $audit_other_folow_rep,
                'user_type' => $user_type,
                'lead_auditor' => $lead_auditor,
                'lead_auditee' => $lead_auditee,
                'verifier_ids' => $verifier_ids,
                'approver_ids' => $approver_ids,
                'Department_head_ids' => $Department_head_ids,
            );
            return view('audit_management.audit_report.audit_report_approval', $data);
        } catch (Exception $error) {
            dd($error);
            report($error->getMessage());
        }
    }
    public function CaReport(Request $request)
    {
        try {
            $audit_plan_auto_id = decryptId($request->audit_plan_auto_id);
            $AuditReportData = $this->audit_report->find($audit_plan_auto_id);
            $Auditfkid = $AuditReportData->audit_fk_id;
            $AuditPlanData = $this->audit_plan->find($Auditfkid);
            // $employee  = $this->employee->select('user_id', 'emp_name')->where('status', '2')->get();
            $employee  = $this->employee->getEmployeesByRole();
            $user_id = Auth::id();
            $Designation = getUserdesignation($user_id);
            $data = array(
                'AuditPlanData' => $AuditPlanData,
                'audit_plan_auto_id' => $audit_plan_auto_id,
                'auditfkid' => $Auditfkid,
                'Designation' => $Designation,
                'employee' => $employee,
                'AuditReportData' => $AuditReportData,
            );
            return view('audit_management.audit_report.audit_report_ca', $data);
        } catch (Exception $error) {
            dd($error);
            report($error->getMessage());
        }
    }
    public function CaReport_edit(Request $request)
    {
        try {
            $audit_plan_auto_id = decryptId($request->audit_plan_auto_id);
            $AuditReportData = $this->audit_report->find($audit_plan_auto_id);
            $Auditfkid = $AuditReportData->audit_fk_id;
            $AuditPlanData = $this->audit_plan->find($Auditfkid);
            $employee  = $this->employee->getEmployeesByRole();
            $audit_ca = $this->atar->getdata($audit_plan_auto_id);
            $audit_other_recom_rep = $this->atar_other->recom_rep_getdata($audit_plan_auto_id);
            $audit_other_folow_rep = $this->atar_other->folow_rep_getdata($audit_plan_auto_id);
            $user_id = Auth::id();
            $Designation = getUserdesignation($user_id);
            $data = array(
                'AuditPlanData' => $AuditPlanData,
                'AuditReportData' => $AuditReportData,
                'audit_plan_auto_id' => $audit_plan_auto_id,
                'auditfkid' => $Auditfkid,
                'Designation' => $Designation,
                'employee' => $employee,
                'audit_ca' => $audit_ca,
                'audit_other_recom_rep' => $audit_other_recom_rep,
                'audit_other_folow_rep' => $audit_other_folow_rep,
            );
            // dd( $data );
            return view('audit_management.audit_report.audit_report_ca_reject', $data);
        } catch (Exception $error) {
            dd($error);
            report($error->getMessage());
        }
    }
    public function ca_deleteone(Request $request)
    {
        try {
            $id = $request->input('nc_id');
            if ($id) {
                $this->atar->deleteonerecord($id);
                return response()->json(['status' => 'success', 'msg' => 'Contractor deleted successfully'], 200);
            } else {
                return response()->json(['status' => 'error', 'msg' => 'Contractor not found'], 404);
            }
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => 'An error occurred. Please try again later.'], 500);
        }
    }
    public function recmd_deleteone(Request $request)
    {
        try {
            $id = $request->input('nc_oth_details_id');
            if ($id) {
                $this->atar_other->deleteonerecord($id);
                return response()->json(['status' => 'success', 'msg' => 'Contractor deleted successfully'], 200);
            } else {
                return response()->json(['status' => 'error', 'msg' => 'Contractor not found'], 404);
            }
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => 'An error occurred. Please try again later.'], 500);
        }
    }
    public function getAuditreport(Request $request)
    {
        try {
            $user_id = Auth::id();
            $Permission=PERMIS;
            $user_role = Auth::user()->role_id;
            $req_ca = $request->input('checkaccOptin', '2');
            $planId = $request->input('audit_plan_auto_id'); // Get the ID from the request
            $AuditPlanData = $this->audit_report->find($planId)->update([
                'req_ca' => $req_ca
            ]);

            if ($req_ca == 1) {
                $ca_ids = $this->atar->corrective_preventive($request);
            }
            $this->atar_other->store($request);
            $destinationPath = storage_path('app/public/audit/capa');
            $uploadedFiles = $request->file('imgUpload_inj');
            $uploadedPaths = [];
            if (!File::exists($destinationPath)) {
                File::makeDirectory($destinationPath, 0777, true);
            }
            if (is_array($uploadedFiles)) {
                foreach ($uploadedFiles as $file) {
                    if ($file) {
                        $fileName = Str::uuid()->toString() . '.' . $file->getClientOriginalExtension();
                        $file->move($destinationPath, $fileName);
                        $uploadedPaths[] = 'storage/app/public/audit/capa/' . $fileName;
                    }
                }
            }
            $allPaths =  $uploadedPaths;
            $imgpath = implode(',', $allPaths);
            $auditOverl = [
                'nc_overall_cmd' => $request->input('overall.desc'),
                'nc_overall_image_upload' => $imgpath,
            ];
            $this->audit_report->find($planId)->update($auditOverl);
            //Notification And Mail
            $actionItems = $request->input('corrective_preventive', []);
            foreach ($actionItems as $key => $item) {
                if (!empty($item['action_by'])) {
                    $actionItems[$key]['action_by'] = decryptId($item['action_by']);
                }
            }
            // overwrite request data
            $request->merge([
                'corrective_preventive' => $actionItems
            ]);
            if ($request->action_type == '2') {
                $auditNcFormUpdateData = [
                    'audit_plan_app_status' => 8,
                    'report_form_submited_by' => $user_id,
                    'report_form_submited_role' => $user_role,
                    'updated_by' => Auth::id(),
                ];


                    $verifierrole = $Permission['verifier'];
                    $verifiers = getVerifiers($verifierrole); // returns array of objects or IDs
                    $verifier_ids = array_map(function ($verifiers) {
                        return is_object($verifiers) ? $verifiers->user_id : $verifiers;
                    }, $verifiers);
                    $assignedUsers = getUseremail(array_merge((array)$verifier_ids));

                    $officer_email = array_unique((array)$assignedUsers);
                    Mail::to($officer_email)->queue(new AuditAtarEmail($item));
                    $message = 'Waiting for Verifier Approval, Details Are Follows:';
                    $img = asset('assets/images/notifcation.png');
                    $notificationData = [
                        'notification_type' => 1,
                        'module_type' => 6,
                        'notification_message' => $message,
                        'mobile_notification' => json_encode([
                            'title' => $message,
                            'message' => 'Waiting for Verifier Approval and Audit Form Submitted',
                            'icon' => $img,
                            'module' => 1,
                            'style' => 'font-size: 1rem;',
                        ]),
                        'web_link' => admin_url('audit/report/' . encryptId($planId)),
                        'assigned_user' => implode(',', array_merge((array)$verifier_ids)),
                        'created_by' => Auth::id(),
                    ];
                    notificationSave($notificationData);
                    foreach ($actionItems as $item) {
                        $actionby_id = $item['action_by'] ?? null;
                        $actiontakenby = decryptId($actionby_id);
                        $target_date = $item['target_date'] ?? null;
                        $nc_id = $ca_ids[$key] ?? null;
                        if (!$actionby_id || !$target_date) {
                            continue;
                        }
                        $assignedUsers = getUseremail(array_merge((array)$actiontakenby));
                        $officer_email = array_unique((array)$assignedUsers);
                        Mail::to($officer_email)->queue(new AuditAtarEmail($item));
                        $message = 'CA has been Created, Details Are Follows:';
                        $img = asset('assets/images/notifcation.png');
                        $notificationData = [
                            'notification_type' => 1,
                            'module_type' => 6,
                            'notification_message' => $message,
                            'mobile_notification' => json_encode([
                                'title' => $message,
                                'message' => 'CA has been Created. ' . Displaydateformat($target_date) . ' is the Target Date.',
                                'icon' => $img,
                                'module' => 1,
                                'style' => 'font-size: 1rem;',
                            ]),
                            'web_link' => $nc_id ? admin_url('audit/atar/report/' . encryptId($nc_id)) : '',
                            'assigned_user' => implode(',', array_merge((array)$actiontakenby)),
                            'created_by' => Auth::id(),
                        ];
                        notificationSave($notificationData);
                    }
                $data = $this->audit_report->find($planId)->update($auditNcFormUpdateData);
                Session::flash('success', 'Success! Audit Plan CA Created Successfully.');
                return redirect(admin_url('audit/audit_report/list'));
            } else if ($request->action_type == '1') {
                $auditNcFormUpdateData = [
                    'audit_plan_app_status' => 7,
                    'report_form_submited_by' => $user_id,
                    'report_form_submited_role' => $user_role,
                    'updated_by' => Auth::id(),
                ];
                $this->audit_report->find($planId)->update($auditNcFormUpdateData);
                Session::flash('success', 'Success! Audit Plan CA Drafted Successfully.');
                return redirect(admin_url('audit/audit_report/list'));
            } else {
                Session::flash('success', 'Warning! Audit Report CA Not Created.');
                return redirect(admin_url('audit/audit_report/list'));
            }
        } catch (Exception $error) {
            dd($error);
            Session::flash('error', 'Something went wrong, Please try after sometimes!');
            return redirect(admin_url('audit/audit_report/list'));
        }
    }
     public function getAuditreport_edit(Request $request)
    {
        try {
            $req_ca = $request->input('checkaccOptin', '2');
            $planId = $request->input('audit_plan_auto_id');
            $Permission=PERMIS;
            $AuditPlanData = $this->audit_report->find($planId)->update([
                'req_ca' => $req_ca
            ]);
            $nc_ids = $this->atar->corrective_preventive_update($request);
            $this->atar_other->details_update($request);
            $destinationPath = storage_path('app/public/audit/capa');
            $uploadedFiles = $request->file('imgUpload_inj');
            $uploadedPaths = [];
            if (!File::exists($destinationPath)) {
                File::makeDirectory($destinationPath, 0777, true);
            }
            if (is_array($uploadedFiles)) {
                foreach ($uploadedFiles as $file) {
                    if ($file) {
                        $fileName = Str::uuid()->toString() . '.' . $file->getClientOriginalExtension();
                        $file->move($destinationPath, $fileName);
                        $uploadedPaths[] = 'storage/audit/capa/' . $fileName;
                    }
                }
            }
            $existingImgPaths = $request->input('imgup_inj', []);
            $allImgPaths = array_merge((array)$existingImgPaths, $uploadedPaths);
            $imgpath = implode(',', $allImgPaths);
            $auditOverl = [
                'nc_overall_cmd' => $request->input('overall.desc'),
                'nc_overall_image_upload' => $imgpath,
            ];
            $this->audit_report->find($planId)->update($auditOverl);
            $user_id = Auth::id();
            $user_role = Auth::user()->role_id;
            // if ($req_ca == 1) {
            //     $caid = $this->atar->corrective_preventive($request);
            // }
            $actionItems = $request->input('corrective_preventive', []);
            foreach ($actionItems as $key => $item) {
                if (!empty($item['action_by'])) {
                    $actionItems[$key]['action_by'] = decryptId($item['action_by']);
                }
            }
            // overwrite request data
            $request->merge([
                'corrective_preventive' => $actionItems
            ]);
            if ($request->action_type == '2') {
                $auditNcFormUpdateData = [
                    'audit_plan_app_status' => 8,
                    'report_form_submited_by' => $user_id,
                    'report_form_submited_role' => $user_role,
                ];
                $verifierrole = $Permission['verifier'];
                // dd($verifierrole);
                // $dept_id = $request['audit_dept_id'];
                $verifiers = getVerifiers($verifierrole); // returns array of objects or IDs
                $verifier_ids = array_map(function ($verifiers) {
                    return is_object($verifiers) ? $verifiers->user_id : $verifiers;
                }, $verifiers);
                $assignedUsers = getUseremail(array_merge((array)$verifier_ids));
                $officer_email = array_unique((array)$assignedUsers);
                Mail::to($officer_email)->queue(new AuditAtarEmail($item));
                $message = 'Audit - Waiting for Approval, Details Are Follows:';
                $img = asset('assets/images/notifcation.png');
                $notificationData = [
                    'notification_type' => 1,
                    'module_type' => 6,
                    'notification_message' => $message,
                    'mobile_notification' => json_encode([
                        'title' => $message,
                        'message' => 'Waiting for Approval and Audit Form Updated',
                        'icon' => $img,
                        'module' => 1,
                        'style' => 'font-size: 1rem;',
                    ]),
                    'web_link' => admin_url('audit/report/' . encryptId($planId)),
                    'assigned_user' => implode(',', array_merge((array)$verifier_ids)),
                    'created_by' => Auth::id(),
                ];
                notificationSave($notificationData);
                foreach ($actionItems as $item) {

                    $actionby_id = $item['action_by'] ?? null;
                    $actiontakenby = decryptId($actionby_id);
                    $target_date = $item['target_date'] ?? null;
                    $nc_id = $nc_ids[$key] ?? ($item['nc_id'] ?? null);

                    if (!$actionby_id || !$target_date) {
                        continue;
                    }

                    $assignedUsers = getUseremail(array_merge((array)$actiontakenby));

                    $officer_email = array_unique((array)$assignedUsers);

                    Mail::to($officer_email)->queue(new AuditAtarEmail($item));

                    $message = 'CA has been Updated, Details Are Follows:';
                    $img = asset('assets/images/notifcation.png');

                    $notificationData = [
                        'notification_type' => 1,
                        'module_type' => 6,
                        'notification_message' => $message,
                        'mobile_notification' => json_encode([
                            'title' => $message,
                            'message' => 'CA has been Updated. ' . Displaydateformat($target_date) . ' is the Target Date.',
                            'icon' => $img,
                            'module' => 1,
                            'style' => 'font-size: 1rem;',
                        ]),
                        'web_link' => admin_url('audit/atar/report/' . encryptId($nc_id)),
                        'assigned_user' => implode(',', array_merge((array)$actiontakenby)),
                        'created_by' => Auth::id(),
                    ];
                    notificationSave($notificationData);
                }
                $data = $this->audit_report->find($planId)->update($auditNcFormUpdateData);
                Session::flash('success', 'Success! Audit Plan CA Created Successfully.');
                return redirect(admin_url('audit/audit_report/list'));
            } else if ($request->action_type == '1') {
                $auditNcFormUpdateData = [
                    'audit_plan_app_status' => 7,
                    'report_form_submited_by' => $user_id,
                    'report_form_submited_role' => $user_role,
                    'updated_by' => Auth::id(),
                ];
                $this->audit_report->find($planId)->update($auditNcFormUpdateData);
                Session::flash('success', 'Success! Audit Plan CA Drafted Successfully.');
                return redirect(admin_url('audit/audit_report/list'));
            } else {
                Session::flash('success', 'Warning! Audit Report CA Not Created.');
                return redirect(admin_url('audit/audit_report/list'));
            }
        } catch (Exception $error) {
            dd($error);
            Session::flash('error', 'Something went wrong, Please try after sometimes!');
            return redirect(admin_url('audit/audit_report/list'));
        }
    }
    public function saveStatus(Request $request)
    {
        $id = $request->audit_plan_auto_id;

        $audit_fk_id = $request->audit_fk_id;
        try {
            $rules = [
                'audit_plan_approve_res' => 'required|string|max:255',
            ];
            $messages = [
                'audit_plan_approve_res.required' => 'Remarks is required.',
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $data = $this->auditapproval_log->reportapproval($id);
                $dataReport = $this->audit_report->reportappstatus($id);
                $autormaindata = $this->audit_report->auditopedata($audit_fk_id);
                $dataPlanstatus = $this->audit_plan->planappstatus($audit_fk_id, $autormaindata);
                $details = [
                    'fk_audit_id' => $data->fk_audit_id,
                    'fk_audit_plan_id' => $data->fk_audit_plan_id,
                    'approval_type_id' => $data->approval_type_id,
                    'audit_type_id' => $data->audit_type_id,
                    'fk_uh_login_id' => $data->fk_uh_login_id,
                    'fk_uh_role_id' => $data->fk_uh_role_id,
                    'fk_uh_app_desc' => $data->fk_uh_app_desc,
                    'audit_app_auto_id' => $data->audit_app_auto_id,
                    'fk_uh_datetime' => $data->fk_uh_datetime,
                    'reporter_id' => $request->reporter_id,
                    'audit_com_id' => $request->audit_com_id,
                    'audit_spec_loc_id' => $request->audit_spec_loc_id,
                    'audit_loc_id' => $request->audit_loc_id,
                    'audit_fk_id' => $request->audit_fk_id,
                ];
                // Notification
                $getnextapprover = $this->audit_report->find($details['fk_audit_plan_id']);
                // dd($request);
                $notfid = $details['audit_fk_id'];
                if ($details['approval_type_id'] == 1) {
                    $message = 'Audit Plan "Approved"  and is Waiting for "Auditor Approval / Reschedule Request"';
                    // $Assigner = array([$getnextapprover['auditor'], $getnextapprover['auditee']]);
                    $Assigner = [$getnextapprover['auditor'], $getnextapprover['auditee']];
                    $assignedUsers = array_unique(
                        array_merge($Assigner)
                    );
                     $webLink = admin_url('audit/report/' . encryptId(value: $id));
                } else {
                    $message = 'Audit Plan has "Rejected"';
                    $Assigner = array($request->reporter_id);
                    $assignedUsers = array_unique(
                        array_merge($Assigner)
                    );
                     $webLink = admin_url('audit/edit_reject/' . encryptId(value: $notfid));
                }
                $officer_email = getUseremail($assignedUsers);
                Mail::to($officer_email)->queue(new AuditDeptHeadApproval($details));
                $img = asset('assets/images/notifcation.png');
                $notificationMessage = getUsername($details['fk_uh_login_id']) . ' has ';
                if ($details['approval_type_id'] == 1) {
                    $notificationMessage .= 'Approved and is Waiting for Auditor Approval / Reschedule Request';
                } else {
                    $notificationMessage .= 'Rejected';
                }
                $notificationData = [
                    'notification_type' => 1,
                    'module_type' => 5,
                    'notification_message' => $message,
                    'mobile_notification' => json_encode([
                        'title' => $message,
                        'message' => $notificationMessage,
                        'icon' => $img,
                        'module' => 1,
                        'style' => 'font-size: 1rem;',
                    ]),
                    'web_link' => $webLink,
                    'assigned_user' => implode(',', $assignedUsers),
                    'updated_by' => Auth::id(),
                ];
                notificationSave($notificationData);
                Session::flash('success', 'Your data has been Updated successfully!');
            } catch (Exception $ex) {
                dd($ex);
                Session::flash('error', 'Something went wrong, Please try after sometimes!');
            }
            return redirect(admin_url('audit/audit_report/list'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', 'Something went wrong, Please try after sometimes!');
            return redirect(admin_url('audit/audit_report/list'));
        }
    }
    public function approveRechedule(Request $request)
    {
        $id = $request->audit_plan_auto_id;
        $audit_fk_id = $request->audit_fk_id;
        try {
            $rules = [
                'audit_sched_approve_res' => 'required|string|max:255',
            ];
            $messages = [
                'audit_sched_approve_res.required' => 'Remarks is required.',
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $data = $this->auditreschedule_log->reschedulestatus($id);
                $dataReport = $this->audit_report->reschedulestatus($id);
                $notifyto = $this->audit_report->find($data->fk_audit_plan_id);
                $details = [
                    'fk_audit_plan_id' => $data->fk_audit_plan_id,
                    'audit_type_id' => $data->audit_type_id,
                    'fk_uh_login_id' => $data->fk_uh_login_id,
                    'fk_uh_role_id' => $data->fk_uh_role_id,
                    'fk_uh_datetime' => $data->fk_uh_datetime,
                    'fk_uh_des_id' => $data->fk_uh_des_id,
                    'created_by' => $notifyto->created_by,
                ];
                // Notification
                $getnextapprover = $this->audit_report->find($details['fk_audit_plan_id']);
                $notfid = $details['fk_audit_plan_id'];
                if ($details['audit_type_id'] == 2) {
                    $message = 'Audit Plan has been "Approved by the Lead Auditor/Auditee" Details are as follows:';
                } else {
                    $message = 'Request for Audit Reschedule, Details are as follows:';
                }
                $officer_email = getsingleUseremail($details['created_by']);
                Mail::to($officer_email)->queue(new Auditshedulerequest($details));
                $img = asset('assets/images/notifcation.png');
                $notificationMessage = getUsername($details['fk_uh_login_id']);
                if ($details['audit_type_id'] == 2) {
                    $notificationMessage .= 'Audit Plan has been "Approved by the Lead Auditor/Auditee"';
                    $assigned_user = implode(',', [$notifyto->auditor, $notifyto->auditee]);
                } else {
                    $notificationMessage .= 'Request for Audit Reschedule';
                    $assigned_user = $notifyto->created_by;
                }
                $notificationData = [
                    'notification_type' => 1,
                    'module_type' => 5,
                    'notification_message' => $message,
                    'mobile_notification' => json_encode([
                        'title' => $message,
                        'message' => $notificationMessage,
                        'icon' => $img,
                        'module' => 1,
                        'style' => 'font-size: 1rem;',
                    ]),
                    'web_link' => admin_url('audit/report/' . encryptId($notfid)),
                    'assigned_user' => $assigned_user,
                    'updated_by' => Auth::id(),
                ];
                notificationSave($notificationData);
                Session::flash('success', 'Your data has been Updated successfully!');
            } catch (Exception $ex) {
                dd($ex);
                Session::flash('error', 'Something went wrong, Please try after sometimes!');
            }
            return redirect(admin_url('audit/audit_report/list'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', 'Something went wrong, Please try after sometimes!');
            return redirect(admin_url('audit/audit_report/list'));
        }
    }
    public function recheduling_reject(Request $request)
    {
        $id = $request->audit_plan_auto_id;
        $audit_fk_id = $request->audit_fk_id;
        try {
            $rules = [
                'sched_approve_res' => 'required|string|max:255',
            ];
            $messages = [
                'sched_approve_res.required' => 'Remarks is required.',
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $data = $this->auditreschedule_log->rescheduleupdate($id);
                $dataReport = $this->audit_report->rescheduleupdatestatus($id);
                $approveAction = $request->input('audit.reject');
                $rescheduleAction = $request->input('audit.reschedule');
                $details = [
                    'fk_audit_plan_id' => $request->audit_plan_auto_id,
                    'fk_uh_login_id' => $request->user_id,
                    'fk_uh_role_id' => $request->role_id,
                    'fk_uh_datetime' => $request->datetime,
                    'user_id' => $request->role_id,
                    'designation_id' => $request->designation_id,
                    'start_date' => $request->start_date,
                    'end_date' => $request->end_date,
                    'pre_start_date' => $request->pre_start_date,
                    'pre_end_date' => $request->pre_end_date,
                ];
                $notifyto = $this->audit_report->find($id);
                // Notification
                $notfid = $details['fk_audit_plan_id'];
                if ($rescheduleAction === "Reschedule") {
                    $message = 'Audit Plan has been "Rescheduled" Details are as follows:';
                    $officer_email = getUseremail([$notifyto['auditor'], $notifyto['auditee']]);
                    Mail::to($officer_email)->queue(new AuditReshedule($details));
                } else {
                    $message = 'Rejected for Rescheduling';
                    $officer_email = getUseremail([$notifyto['auditor'], $notifyto['auditee']]);
                    Mail::to($officer_email)->queue(new AuditResheduleReject($details));
                }
                $img = asset('assets/images/notifcation.png');
                $notificationMessage = getUsername($details['fk_uh_login_id']);
                if ($rescheduleAction === "Reschedule") {
                    $notificationMessage .= 'Audit Plan has been "Rescheduled" from start date ' . $request->pre_start_date . ' to ' . $request->start_date . ' and end date ' .  $request->pre_end_date  .  ' to ' .  $request->end_date;
                } else {
                    $notificationMessage .= 'Rejected for Rescheduling';
                }
                $notificationData = [
                    'notification_type' => 1,
                    'module_type' => 5,
                    'notification_message' => $message,
                    'mobile_notification' => json_encode([
                        'title' => $message,
                        'message' => $notificationMessage,
                        'icon' => $img,
                        'module' => 1,
                        'style' => 'font-size: 1rem;',
                    ]),
                    'web_link' => admin_url('audit/report/' . encryptId($notfid)),
                    'assigned_user' => implode(',', [$notifyto['auditor'], $notifyto['auditee']]),
                    'updated_by' => Auth::id(),
                ];
                notificationSave($notificationData);
                Session::flash('success', 'Your data has been Updated successfully!');
            } catch (Exception $ex) {
                dd($ex);
                Session::flash('error', 'Something went wrong, Please try after sometimes!');
            }
            return redirect(admin_url('audit/audit_report/list'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', 'Something went wrong, Please try after sometimes!');
            return redirect(admin_url('audit/audit_report/list'));
        }
    }
    public function saveDeptHeadDetails(Request $request)
    {
        $id = $request->audit_plan_auto_id;
        $audit_fk_id = $request->audit_fk_id;
        $Permission=PERMIS;
        try {
            $rules = [
                'audit_hod_approve_res' => 'required|string|max:255',
            ];
            $messages = [
                'audit_hod_approve_res.required' => 'Remarks is required.',
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $data = $this->auditescalation_log->hodapproval($id);
                $dataReport = $this->audit_report->hodappr_rejstatus($id);
                // Notification
                $details = [
                    'fk_audit_plan_id' => $request->audit_plan_auto_id,
                    'fk_uh_login_id' => $request->user_id,
                    'fk_uh_role_id' => $request->role_id,
                    'fk_uh_datetime' => $request->datetime,
                    'approval_type_id' => $data->approval_type_id,
                    'approver_des_id' => $data->approver_des_id,
                    'fk_assigner_datetime' => $data->fk_assigner_datetime,
                ];
                $notifyto = $this->audit_report->find($id);
                $auditplandata = $this->audit_plan->getplandata($audit_fk_id);

                $verifierrole = $Permission['approve'];
                $approvers = getApprovers($verifierrole);
                $approver_ids = array_map(function ($approvers) {
                    return $approvers->user_id;
                }, $approvers);


                $notid = $details['fk_audit_plan_id'];
                if ($request->approve == "Approve") {
                    $message = 'Audit plan has been Approved by the Verifier, Waiting For Approver  Approval. Details are as follows:';
                    $assigned_user = implode(',', $approver_ids);
                } else {
                    $message = 'Audit Plan has been Rejected by the Verifier, Details are as follows:';
                    $assigned_user = implode(',', [$notifyto['auditor'], $notifyto['auditee']]);
                }
                $officer_email = getUseremail([$assigned_user]);
                Mail::to($officer_email)->queue(new AuditHodApproval($details));
                $img = asset('assets/images/notifcation.png');
                $notificationMessage = getUsername($details['fk_uh_login_id']);
                if ($request->approve == "Approve") {
                    $notificationMessage .= ' Audit plan has been Approved by the Verifier';
                } else {
                    $notificationMessage .= ' Audit Plan has been Rejected by the Verifier';
                }
                $notificationData = [
                    'notification_type' => 1,
                    'module_type' => 5,
                    'notification_message' => $message,
                    'mobile_notification' => json_encode([
                        'title' => $message,
                        'message' => $notificationMessage,
                        'icon' => $img,
                        'module' => 1,
                        'style' => 'font-size: 1rem;',
                    ]),
                    'web_link' => admin_url('audit/report/' . encryptId($notid)),
                    'assigned_user' => $assigned_user,
                    'updated_by' => Auth::id(),
                ];
                notificationSave($notificationData);
                Session::flash('success', 'Your data has been Updated successfully!');
            } catch (Exception $ex) {
                dd($ex);
                Session::flash('error', 'Something went wrong, Please try after sometimes!');
            }
            return redirect(admin_url('audit/audit_report/list'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', 'Something went wrong, Please try after sometimes!');
            return redirect(admin_url('audit/audit_report/list'));
        }
    }
   public function savePlantHeadApprove(Request $request)
    {
        $id = $request->audit_plan_auto_id;
        $audit_fk_id = $request->audit_fk_id;
        $Permission=PERMIS;
        try {
            $rules = [
                'audit_plant_hd_approve_res' => 'required|string|max:255',
            ];
            $messages = [
                'audit_plant_hd_approve_res.required' => 'Remarks is required.',
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $data = $this->auditescalation_log->plantheadapproval($id);
                $dataReport = $this->audit_report->plantheadappr_rejstatus($id);
                // Notification
                $details = [
                    'fk_audit_plan_id' => $request->audit_plan_auto_id,
                    'fk_uh_login_id' => $request->user_id,
                    'fk_uh_role_id' => $request->role_id,
                    'fk_uh_datetime' => $request->datetime,
                    'approval_type_id' => $data->approval_type_id,
                    'approver_des_id' => $data->approver_des_id,
                    'fk_approver_app_desc' => $data->fk_approver_app_desc,
                    'fk_assigner_datetime' => $data->fk_assigner_datetime,
                ];
                $notifyto = $this->audit_report->find($id);

                $verifierrole = $Permission['verifier'];
                $verifiers = getVerifiers($verifierrole); // returns array of objects or IDs
                $verifier_ids = array_map(function ($verifiers) {
                    return is_object($verifiers) ? $verifiers->user_id : $verifiers;
                }, $verifiers);
                $notid = $details['fk_audit_plan_id'];
                if ($request->approve == "Approve") {
                    $message = 'Audit plan has been Approved by the Approver. Details are as follows:';
                    $assigned_user = implode(',', [$notifyto['auditor'], $notifyto['auditee']]);
                } else {
                    $message = 'Audit Plan has been Rejected by the Approver, Details are as follows:';
                    $assigned_user = implode(',', $verifier_ids);
                }
                $officer_email = getUseremail([$assigned_user]);
                Mail::to($officer_email)->queue(new AuditPlantHeadApproval($details));
                $img = asset('assets/images/notifcation.png');
                $notificationMessage = getUsername($details['fk_uh_login_id']);
                if ($request->approve == "Approve") {
                    $notificationMessage .= 'Audit plan has been Approved by the Approver';
                } else {
                    $notificationMessage .= 'Audit Plan has been Rejected by the Approver';
                }
                $notificationData = [
                    'notification_type' => 1,
                    'module_type' => 5,
                    'notification_message' => $message,
                    'mobile_notification' => json_encode([
                        'title' => $message,
                        'message' => $notificationMessage,
                        'icon' => $img,
                        'module' => 1,
                        'style' => 'font-size: 1rem;',
                    ]),
                    'web_link' => admin_url('audit/report/' . encryptId($notid)),
                    'assigned_user' => $assigned_user,
                    'updated_by' => Auth::id(),
                ];
                notificationSave($notificationData);
                Session::flash('success', 'Your data has been Updated successfully!');
            } catch (Exception $ex) {
                dd($ex);
                Session::flash('error', 'Something went wrong, Please try after sometimes!');
            }
            return redirect(admin_url('audit/audit_report/list'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', 'Something went wrong, Please try after sometimes!');
            return redirect(admin_url('audit/audit_report/list'));
        }
    }
    public function Pdf(Request $request)
    {
        try {
            $audit_plan_auto_id = decryptId($request->audit_plan_auto_id);
            $AuditReportData = $this->audit_report->find($audit_plan_auto_id);
            $Auditfkid = $AuditReportData->audit_fk_id;
            $AuditPlanData = $this->audit_plan->find($Auditfkid);
            $AuditorApprovalDetails = $this->auditapproval_log->getapprovaldata($audit_plan_auto_id);
            $CaDetails = $this->atar->find($audit_plan_auto_id);
            $DeptapprovalDetails = $this->auditescalation_log->getdeptapprovdata($audit_plan_auto_id);
            $PlantapprovalDetails = $this->auditescalation_log->getplantapprovdata($audit_plan_auto_id);
            $audit_ca = $this->atar->getdata($audit_plan_auto_id);
            $audit_other_recom_rep = $this->atar_other->recom_rep_getdata($audit_plan_auto_id);
            $audit_other_folow_rep = $this->atar_other->folow_rep_getdata($audit_plan_auto_id);
            $user_id = Auth::id();
            $user = Auth::user();
            $username = getUserRoleName($user_id);
            $Designation = getUserdesignation($user_id);
            $data = array(
                'AuditPlanData' => $AuditPlanData,
                'AuditReportData' => $AuditReportData,
                'user_id' => $user_id,
                'user' => $user,
                'username' => $username,
                'Designation' => $Designation,
                'AuditorApprovalDetails' => $AuditorApprovalDetails,
                'CaDetails' => $CaDetails,
                'DeptapprovalDetails' => $DeptapprovalDetails,
                'PlantapprovalDetails' => $PlantapprovalDetails,
                'audit_ca' => $audit_ca,
                'audit_other_recom_rep' => $audit_other_recom_rep,
                'audit_other_folow_rep' => $audit_other_folow_rep,
                'pagetitle' => "Audit Report",
            );
            $property = [
                'tempDir' => 'public/pdf/temp/',
                'mode' => 'c',
                'margin_left' => 10,
                'margin_right' => 10,
                'margin_top' => 10,
            ];
            $mpdf = new \Mpdf\Mpdf($property);
            $mpdf->setAutoTopMargin = 'stretch';
            $view = view('audit_management.audit_report.action_pdf', $data);
            $html = $view->render();
            $mpdf->WriteHTML($html);
            $filename = "Audit Report.pdf";
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
            dd($ex);
        }
    }
}
