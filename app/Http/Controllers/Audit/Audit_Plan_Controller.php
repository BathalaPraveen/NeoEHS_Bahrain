<?php

namespace App\Http\Controllers\Audit;

use Illuminate\Support\Facades\Session;
use Exception;
use DataTables;
use Illuminate\Http\Request;
use App\Models\Audit\Audit_Plan_Model;
use App\Models\Audit\Audit_type_model;
use App\Models\Audit\Audit_report\Audit_Report_Model;
use App\Models\Admin\EmployeeManagement\Employee;
use App\Models\Admin\EmployeeManagement\EmployeeType;
use App\Models\Audit\Audit_Status;
use App\Models\Admin\Master\Unit;
use App\Models\Admin\Master\Location;
use App\Models\Admin\Master\Company;
use App\Models\Admin\Master\Department;
use Illuminate\Support\Carbon;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Spatie\SimpleExcel\SimpleExcelWriter;
use Illuminate\Support\Facades\Mail;
use App\Mail\Audit\AuditPlanStoreEmail;
use App\Mail\Audit\AuditPlanUpdateEmail;


class Audit_Plan_Controller extends Controller
{
    private $audit_plan;
    private $audit_report;
    private $audit_type;
    private $StatusMain;
    private $company;
    private $location;
    private $department;
    private $unit;
    private $EmployeeType;
    private $employee;

    public function __construct()
    {
        $this->audit_plan = new Audit_Plan_Model();
        $this->audit_report = new Audit_Report_Model();
        $this->audit_type = new Audit_type_model();
        $this->StatusMain = new Audit_Status();
        $this->company = new Company();
        $this->unit = new Unit();
        $this->location = new Location();
        $this->department = new Department();
        $this->EmployeeType = new EmployeeType();
        $this->employee = new Employee();
    }
    public function index(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data =  $this->audit_plan->list();
                    $datatables = Datatables::of($data['data'])
                        ->addIndexColumn()
                        ->addColumn('audit_report_datetime', function ($row) {
                            return Displaydatetimeformat($row->audit_report_datetime);
                        })
                        ->editColumn('status_text', function ($row) {
                            return $row->status_text;
                        })
                        ->addColumn('action', function ($row) {
                            $btn = '';
                            if (CheckUserPermission('view')) {
                                $btn .= ' <a href="' . admin_url('audit/view/' . encryptId($row->audit_auto_id)) . '" class="" title="View">
                                <i class="fa-solid fa-eye"></i>
                                </a>';
                            }
                            if (CheckUserPermission('edit') && ($row->audit_app_status == 1 || $row->audit_app_status == 0)) {
                                $btn .= '<a href="' . admin_url('audit/edit/' . encryptId($row->audit_auto_id)) . '" class=" " title="Edit"><i class="fa-solid fa-pen-to-square text-info"></i> ';
                            }
                            if (CheckUserPermission('edit') && ($row->audit_app_status == 3)) {
                                $btn .= '<a href="' . admin_url('audit/edit_reject/' . encryptId($row->audit_auto_id)) . '" class=" " title="Edit"><i class="fa-solid fa-pen-to-square text-info"></i> ';
                            }
                            if (CheckUserPermission('delete')) {
                                $btn .= '<a href="javascript:void(0);" class="recordDelete1" data-id="' . encryptId($row->audit_auto_id) . '" data-login_id="' . encryptId($row->login_id) . '" title="Delete">
                                        <i class="fa-solid fa-trash text-danger"></i>
                                     </a>';
                            }
                            // if (CheckUserPermission('pdf')) {
                                $btn .= ' <a href="' . admin_url('audit/pdf/' . encryptId($row->audit_auto_id)) . '" class="" title="PDF">
                                <i class="fas fa-file-pdf"></i>
                                </a>';
                            // }
                            return $btn;
                        })
                        ->rawColumns(['action', 'audit_report_datetime', 'status_text'])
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
        $auditList  = $this->audit_type->select('audit_id', 'audit_type')->where('audit_type_status', '1')->get();
        $AuditStatus  = $this->StatusMain
            ->select('status_id', 'status_text')
            ->where('status', '1')
            ->get()
            ->map(function ($item) {
                $item->status_text = strip_tags($item->status_text);
                return $item;
            });
        $data = array(
            'companyList' => $companyList,
            'unitList' => $unitList,
            'auditList' => $auditList,
            'AuditPlanStatus' => $AuditStatus,
            'month' => $request->get('month'),
            'audit_plan_app_status' => $request->get('audit_plan_app_status'),
            'company' => $request->get('company'),
            'location' => $request->get('location'),
            'unit' => $request->get('unit'),
            'start_date' => $request->get('start_date'),
            'end_date' => $request->get('end_date'),
            'delete_url' => admin_url('audit/delete'),
        );
        return view('audit_management.audit.list', $data);
    }

    public function Add()
    {
        try {
            $companyList  = $this->company->select('id', 'company_name')->where('status', '1')->get();
            $locationList  = $this->location->select('id', 'location_name')->where('status', '1')->get();
            $unitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
            $employeetype  = $this->EmployeeType->select('id', 'employee_type')->where('status', '1')->get();
            $employee  = $this->employee->select('user_id', 'emp_name')->where('status', '2')->get();
            $audit_types = $this->audit_type->select('audit_id', 'audit_type')->where('audit_type_status', '1')->get();
            $user_id = Auth::id();
            $user = Auth::user();
            $username = getUsername($user_id);
            $Designation = getUserdesignation($user_id);
            $currentDateTime = Carbon::now()->setTimezone('Asia/Kolkata')->format('d-m-Y H:i:s');
            $data = array(
                'companyList' => $companyList,
                'locationList' => $locationList,
                'unitList' => $unitList,
                'employeetype' => $employeetype,
                'username' => $username,
                'user_id' => $user_id,
                'user' => $user,
                'currentDateTime' => $currentDateTime,
                'Designation' => $Designation,
                'audit_types' => $audit_types,
                'employee' => $employee,
            );
            return view('audit_management.audit.add', $data);
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function Delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->audit_plan->deleterecord($id);
            $this->audit_report->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => 'Audit Plan deleted successfully'], 200);
        } catch (Exception $ex) {
            dd($ex);
            return response()->json(['status' => 'error', 'msg' => 'Please try after some time'], 406);
        }
    }
    public function view(Request $request)
    {
        try {
            $audit_auto_id = decryptId($request->audit_auto_id);
            $AuditPlanData = $this->audit_plan->find($audit_auto_id);
            $AuditOpertionalData = $this->audit_report->auditopedata($audit_auto_id);
            $data = array(
                'AuditPlanData' => $AuditPlanData,
                'AuditOpertionalData' => $AuditOpertionalData,
            );
            return view('audit_management.audit.view', $data);
        } catch (Exception $error) {
            dd($error);
            report($error->getMessage());
        }
    }
    public function Pdf(Request $request)
    {
        try {
            $audit_auto_id = decryptId($request->audit_auto_id);
            $AuditPlanData = $this->audit_plan->find($audit_auto_id);
            $AuditOpertionalData = $this->audit_report->auditopedata($audit_auto_id);
            $data = array(
                'AuditPlanData' => $AuditPlanData,
                'AuditOpertionalData' => $AuditOpertionalData,
                'pagetitle' => "Audit Plan Report",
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
            $view = view('audit_management.audit.audit_plan_pdf', $data);
            $html = $view->render();
            $mpdf->WriteHTML($html);
            $filename = "Audit Plan.pdf";
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
            dd($ex);
        }
    }
    public function Store(Request $request)
    {
        try {
           $rules = [
                'cont_company' => 'required',
                'cont_unit' => 'required|string|max:255',
                'cont_location' => 'required|string|max:255',
            ];

            $messages = [
                'cont_company.required' => 'company is required.',
                'cont_unit.required' => 'Select Unit.',
                'cont_location.required' => 'Select Location.',
            ];

            if ($request->input('action_type') != 0) {
                $rules = array_merge($rules, [
                    'audit_type' => 'required|string|max:255',
                    'standards' => 'required|string|max:255',
                    'auditplans.0.department' => 'required|string|max:255',
                    'auditplans.0.start_date' => 'required|date',
                    'auditplans.0.end_date' => [
                        'required',
                        'date',
                        'after:auditplans.0.start_date'
                    ],
                    'auditplans.0.auditor' => 'required|array|min:1',
                    'auditplans.0.lead_auditor' => 'required|string|max:255',
                    'auditplans.0.auditee' => 'required|array|min:1',
                    'auditplans.0.lead_auditee' => 'required|string|max:255',
                ]);

                $messages = array_merge($messages, [
                    'audit_type.required' => 'Please select an audit type.',
                    'standards.required' => 'Please enter standards.',
                    'auditplans.0.department.required' => 'Please select a department.',
                    'auditplans.0.start_date.required' => 'Please select start date.',
                    'auditplans.0.start_date.date' => 'Start date must be a valid date.',
                    'auditplans.0.end_date.required' => 'Please select end date.',
                    'auditplans.0.end_date.date' => 'End date must be a valid date.',
                    'auditplans.0.end_date.after' => 'End date must be after start date.',
                    'auditplans.0.auditor.required' => 'Please select at least one auditor.',
                    'auditplans.0.auditor.min' => 'Please select at least one auditor.',
                    'auditplans.0.lead_auditor.required' => 'Please select a lead auditor.',
                    'auditplans.0.auditee.required' => 'Please select at least one auditee.',
                    'auditplans.0.auditee.min' => 'Please select at least one auditee.',
                    'auditplans.0.lead_auditee.required' => 'Please select a lead auditee.',
                ]);
            }

            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            $data = $this->audit_plan->store();

            $audit_report=  $this->audit_report->store($data);
            // Notification
            if ($audit_report->audit_plan_app_status != 0) {

                $auditreportdata = $this->audit_report->auditopedata($data);
                // dd($data);
                $details = [];
                foreach ($auditreportdata as $report) {
                    $details[] = [
                        'audit_plan_id' => $report->audit_plan_id,
                        'audit_fk_id' => $report->audit_fk_id,
                        'audit_plan_auto_id' => $report->audit_plan_auto_id,
                        'audit_dept_id' => $report->audit_dept_id,
                        'start_date' => $report->start_date,
                        'end_date' => $report->end_date,
                        'time' => $report->time,
                        'audit_com_id' => $data['audit_com_id'],
                        'audit_spec_loc_id' => $data['audit_spec_loc_id'],
                        'audit_loc_id' => $data['audit_loc_id'],
                        'audit_reporter_id' => $data['audit_reporter_id'],
                        'audit_reporter_desg_id' => $data['audit_reporter_desg_id'],
                    ];
                }
                $dept_head_role = ROLE_DEPT_HEAD;
                $dept_heads = [];

                foreach ($details as $item) {

                    $dept_id = $item['audit_dept_id']; // just one department per item
                    $heads = getDeptHead($dept_id, $dept_head_role); // returns array of objects or IDs

                    $head_ids = array_map(function ($head) {
                        return is_object($head) ? $head->id : $head;
                    }, $heads);

                    $officer_email = getUseremail($head_ids);

                    Mail::to($officer_email)->queue(new AuditPlanStoreEmail($item));

                    // Merge into main array
                    $dept_heads = array_merge($dept_heads, $head_ids);

                    $message = 'Waiting For Audit Plan Approval';
                    $img = asset('assets/images/notifcation.png');

                    $notificationData = [
                        'notification_type' => 1,
                        'module_type' => 5,
                        'notification_message' => $message,
                        'mobile_notification' => json_encode([
                            'title' => $message,
                            'message' => $item['audit_plan_id'] . ' Audit has been Created From the Department ' .
                                getDepartment($item['audit_dept_id']) . ' and Start Date ' .
                                Displaydateformat($item['start_date']) . ' To End Date ' . Displaydateformat($item['end_date']),
                            'icon' => $img,
                            'module' => 1,
                            'style' => 'font-size: 1rem;',
                        ]),
                        'web_link' => admin_url('audit/report/' . encryptId($item['audit_plan_auto_id'])),
                        'assigned_user' => implode(',', $head_ids), // now safe!
                        'updated_by' => Auth::id(),
                    ];
                    notificationSave($notificationData);
                }
            }

            Session::flash('success', 'Your data has been created successfully!');
            return redirect(admin_url('audit/audit_plan/list'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', 'Something went wrong, please try again later!');
            return redirect(admin_url('audit/audit_plan/list'));
        }
    }
   public function Edit(Request $request)
    {
        try {
            $id = decryptId($request->audit_auto_id);
            $companyList  = $this->company->select('id', 'company_name')->where('status', '1')->get();
            $locationList  = $this->location->select('id', 'location_name')->where('status', '1')->get();
            $departments  = $this->department->select('id', 'department_name')->where('status', '1')->get();
            $unitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
            $employeetype  = $this->EmployeeType->select('id', 'employee_type')->where('status', '1')->get();
            $employee  = $this->employee->select('user_id', 'emp_name')->where('status', '2')->get();
            $audit_types = $this->audit_type->select('audit_id', 'audit_type')->where('audit_type_status', '1')->get();
            $user_id = Auth::id();
            $user = Auth::user();
            $username = getUsername($user_id);
            $Designation = getUserdesignation($user_id);
            $currentDateTime = Carbon::now()->setTimezone('Asia/Kolkata')->format('d-m-Y H:i:s');

            $audit_plan_data = $this->audit_plan->find($id);
            $audit_report_data = $this->audit_report->get_audit_report($id);

            $data = array(
                'companyList' => $companyList,
                'locationList' => $locationList,
                'departments' => $departments,
                'unitList' => $unitList,
                'employeetype' => $employeetype,
                'username' => $username,
                'user_id' => $user_id,
                'user' => $user,
                'currentDateTime' => $currentDateTime,
                'Designation' => $Designation,
                'audit_types' => $audit_types,
                'employee' => $employee,
                'audit_plan_data' => $audit_plan_data,
                'audit_report_data' => $audit_report_data,
            );

            return view('audit_management.audit.edit', $data);
        } catch (Exception $error) {
            dd($error);
            report($error->getMessage());
        }
    }

    public function edit_reject(Request $request)
    {
        try {
            $id = decryptId($request->audit_auto_id);
            $companyList  = $this->company->select('id', 'company_name')->where('status', '1')->get();
            $locationList  = $this->location->select('id', 'location_name')->where('status', '1')->get();
            $departments  = $this->department->select('id', 'department_name')->where('status', '1')->get();
            $unitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
            $employeetype  = $this->EmployeeType->select('id', 'employee_type')->where('status', '1')->get();
            $employee  = $this->employee->select('user_id', 'emp_name')->where('status', '2')->get();
            $audit_types = $this->audit_type->select('audit_id', 'audit_type')->where('audit_type_status', '1')->get();
            $user_id = Auth::id();
            $user = Auth::user();
            $username = getUsername($user_id);
            $Designation = getUserdesignation($user_id);
            $currentDateTime = Carbon::now()->setTimezone('Asia/Kolkata')->format('d-m-Y H:i:s');
            $audit_plan_data = $this->audit_plan->find($id);
            $audit_report_data = $this->audit_report->get_audit_report($id);
            $data = array(
                'companyList' => $companyList,
                'locationList' => $locationList,
                'departments' => $departments,
                'unitList' => $unitList,
                'employeetype' => $employeetype,
                'username' => $username,
                'user_id' => $user_id,
                'user' => $user,
                'currentDateTime' => $currentDateTime,
                'Designation' => $Designation,
                'audit_types' => $audit_types,
                'employee' => $employee,
                'audit_plan_data' => $audit_plan_data,
                'audit_report_data' => $audit_report_data,
            );

            return view('audit_management.audit.edit_reject', $data);
        } catch (Exception $error) {
            dd($error);
            report($error->getMessage());
        }
    }
    public function Update(Request $request)
    {
        try {
            $rules = [
                'cont_unit' => 'required|string|max:255',
                'cont_location' => 'required|string|max:255',
            ];
            $messages = [
                'cont_unit.required' => 'Select Unit.',
                'cont_location.required' => 'Select Location.',
            ];
            if ($request->input('action_type') != 0) {
                $rules = array_merge($rules, [
                    'audit_type' => 'required|string|max:255',
                    'standards' => 'required|string|max:255',
                ]);
                $messages = array_merge($messages, [
                    'audit_type.required' => 'Please select an audit type.',
                    'standards.required' => 'Please enter standards.',
                ]);
            }
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            $id = $request->audit_auto_id;
            $audit_data = $this->audit_plan->audit_update($id);
            $audit_report = $this->audit_report->plan_update($id, $audit_data);
            // Notification
            if ($request->action_type != 0) {
                $auditreportdata = $this->audit_report->auditopedata($id);

                $details = [];
                foreach ($auditreportdata as $report) {
                    $details[] = [
                        'audit_plan_id' => $report->audit_plan_id,
                        'audit_fk_id' => $report->audit_fk_id,
                        'audit_plan_auto_id' => $report->audit_plan_auto_id,
                        'audit_dept_id' => $report->audit_dept_id,
                        'start_date' => $report->start_date,
                        'end_date' => $report->end_date,
                        'time' => $report->time,
                    ];
                }
                $dept_head_role = ROLE_DEPT_HEAD;
                $dept_heads = [];
                foreach ($details as $item) {
                    $dept_id = $item['audit_dept_id'];
                    $heads = getDeptHead($dept_id, $dept_head_role);

                    $head_ids = array_map(function ($head) {
                        return is_object($head) ? $head->id : $head;
                    }, $heads);

                    $officer_email = getUseremail($head_ids);

                    Mail::to($officer_email)->queue(new AuditPlanUpdateEmail($item));
                    // Merge into main array
                    $dept_heads = array_merge($dept_heads, $head_ids);
                    $message = 'Waiting For Audit Plan Approval';
                    $img = asset('assets/images/notifcation.png');
                    $notificationData = [
                        'notification_type' => 1,
                        'module_type' => 5,
                        'notification_message' => $message,
                        'mobile_notification' => json_encode([
                            'title' => $message,
                            'message' => $item['audit_plan_id'] . ' Audit has been Updated From the Department ' .
                                getDepartment($item['audit_dept_id']) . ' and Start Date ' .
                                Displaydateformat($item['start_date']) . ' To End Date ' . Displaydateformat($item['end_date']),
                            'icon' => $img,
                            'module' => 1,
                            'style' => 'font-size: 1rem;',
                        ]),
                        'web_link' => admin_url('audit/report/' . encryptId($item['audit_plan_auto_id'])),
                        'assigned_user' => implode(',', $head_ids), // now safe!
                        'updated_by' => Auth::id(),
                    ];
                    notificationSave($notificationData);
                }
            }
            Session::flash('success', 'Your data has been updated successfully!');
            return redirect(admin_url('audit/audit_plan/list'));
        } catch (Exception $ex) {
            report($ex);
            dd($ex);
            Session::flash('error', 'Something went wrong. Please try again later.');
            return redirect(admin_url('audit/audit_plan/list'));
        }
    }
    public function deleteone(Request $request)
    {
        try {
            $id = $request->input('id');
            if ($id) {
                $this->audit_report->deleteonerecord($id);
                return response()->json(['status' => 'success', 'msg' => 'Contractor deleted successfully'], 200);
            } else {
                return response()->json(['status' => 'error', 'msg' => 'Contractor not found'], 404);
            }
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => 'An error occurred. Please try again later.'], 500);
        }
    }

    public function ExportExcel(Request $request)
    {
        try {
            $allData = $this->audit_plan->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', 'No data found');
            }
            $header = [
                __("common.sno"),
                'Audit Plan ID',
                __("common.company_name"),
                __("common.loc_name"),
                __("common.unit_name"),
                'Audit Type',
                'Reported Date & Time',
                'Status',
            ];
            $i = 1;
            foreach ($allData as $data) {
                $export = [];
                $export[] =  $i;
                $export[] =  $data->audit_id;
                $export[] =   $data->company_name;
                $export[] =   $data->location_name;
                $export[] =   $data->unit_name;
                $export[] =   $data->audit_type;
                $export[] =   Displaydatetimeformat($data->audit_report_datetime);
                $export[] =   strip_tags($data->status_text);
                $exportData[] = $export;
                $i++;
            }
            SimpleExcelWriter::streamDownload('AuditPlan Report.xlsx')
                ->addHeader($header)
                ->addRows($exportData);
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
            return redirect()->back()->with('error', 'An error occurred while generating the report.');
        }
    }

    public function exportPdf(Request $request)
    {
        try {
            $allData = $this->audit_plan->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', 'No data found');
            }
            $header = [
                __("common.sno"),
                'Audit Plan ID',
                __("common.company_name"),
                __("common.loc_name"),
                __("common.unit_name"),
                'Audit Type',
                'Reported Date & Time',
                'Status',
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => "Audit Plan Details",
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
            $view = view('audit_management.audit.pdf', $data);
            $html = $view->render();
            $mpdf->WriteHTML($html);
            $filename = "Auditplan Report.pdf";
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
        }
    }


}
