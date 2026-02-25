<?php

namespace App\Http\Controllers\Admin\LegalRegister;

use App\Http\Controllers\Controller;
use App\Mail\Admin\LegalRegister\legalCarNotificationMail;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Yajra\DataTables\Facades\DataTables;
use Spatie\SimpleExcel\SimpleExcelWriter;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Exceptions\Exception;

use App\Models\User;
use App\Models\Admin\Master\Location;
use App\Models\Admin\Master\Department;
use App\Models\Admin\Master\SubLocation;
use App\Models\Admin\LegalRegister\ActMaster;
use App\Models\Admin\LegalRegister\LegalRegister;
use App\Models\Admin\LegalRegister\legalCarUploads;
use App\Models\Admin\Master\BusinessUnitManagement;
use App\Models\Admin\LegalRegister\Legalregistercar;
use App\Models\Admin\LegalRegister\legalCarApprovalLog;

class LegalRegisterCarController extends Controller
{
    private $users;
    private $location;
    private $legal_car;
    private $status_log;
    private $department;
    private $LegalRegister;
    private $business_unit;
    private $legal_car_uploads;
    private $sub_location;
    private $actmaster;


    public function __construct()
    {
        $this->users = new User();
        $this->location = new Location();
        $this->department = new Department();
        $this->legal_car = new Legalregistercar();
        $this->LegalRegister = new LegalRegister();
        $this->status_log = new legalCarApprovalLog();
        $this->legal_car_uploads = new legalCarUploads();
        $this->business_unit = new BusinessUnitManagement();
        $this->sub_location = new SubLocation();
        $this->actmaster = new ActMaster();
    }



    public function index(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {

                try {

                    $data =  $this->legal_car->list();


                    $datatables = Datatables::of($data['data'])
                        ->addIndexColumn()
                        ->addColumn('act_issued_by', function ($row) {
                            return getUsername($row->act_issued_by);
                        })
                        ->addColumn('legal_act_name_id', function ($row) {
                            return getActname($row->legal_act_name_id);
                        })
                        ->addColumn('bu_id', function ($row) {
                            return getBusinessname($row->bu_id);
                        })
                        ->addColumn('act_issue_date', function ($row) {
                            return Displaydateformat($row->act_issue_date);
                        })
                        ->addColumn('legal_targeted_date', function ($row) {
                            return Displaydateformat($row->legal_targeted_date);
                        })
                        ->addColumn('created_at', function ($row) {
                            return Displaydatetimeformat($row->created_at);
                        })
                        ->addColumn('created_by', function ($row) {
                            return getUsername($row->created_by);
                        })
                        ->addColumn('act_issued_by', function ($row) {
                            return getUsername($row->act_issued_by);
                        })
                        ->addColumn('legal_car_status', function ($row) {
                            return DisplayLegalCARStatus($row->legal_car_status);
                        })

                        ->addColumn('action', function ($row) {
                            $btn = '';

                            $btn .= '<a href="' . admin_url('legal-register/legal-register-car/view/' . encryptId($row->legal_car_id)) . '"   class="" title="View"><i class="fa-solid fa-eye"></i></a> ';

                            $authId = Auth::id();
                            $roleCheck = CheckUserRole(ROLE_SUPERADMIN) || CheckUserRole(ROLE_LEGAL_CAR_APPROVER);
                            $picCheck = $row->pic == $authId || CheckUserRole(ROLE_SUPERADMIN);

                            $status = $row->legal_car_status;

                            $canShowApproval =
                                (in_array($status, [LEGAL_CAR_PENDING, LEGAL_CAR_FINAL_APPROVAL_PENDING]) && $roleCheck) ||
                                (in_array($status, [LEGAL_CAR_RES_ACTION_PENDING, LEGAL_CAR_FINAL_APPROVAL_REJECTED, LEGAL_CAR_RES_ACCEPT]) && $picCheck);

                            if ($canShowApproval) {
                                $btn .= '<a href="' . admin_url('legal-register/legal-register-car/approval/' . encryptId($row->legal_car_id)) . '" class="aclassremove" title="Approvals">
                                            <i class="fa-solid fa-check-to-slot"></i>
                                        </a>';
                            }
                            if (($row->form_status != LEGAL_FORM_CLOSED) && (CheckUserRole(ROLE_SUPERADMIN)
                                || (CheckUserRole(ROLE_LEGAL_CAR_APPROVER) && $row->pic != Auth::id()))) {

                                $btn .= '<a href="' . admin_url('legal-register/legal-register-car/reassign/' . encryptId($row->legal_car_id)) . '" class="aclassremove" title="Reassign"><i class="fa-solid fa-arrows-rotate"></i> ';
                            }

                            // if ($row->created_by == Auth::id() || CheckUserRole(ROLE_SUPERADMIN)) {
                            //     $btn .= '<a href="javascript:void(0);"  data-id="' . encryptId($row->id) . '"  data-login_id="' . encryptId($row->login_id) . '" class="recordDelete" title="Delete"><i class="fa-solid fa-trash text-danger" ></i></i></a> ';
                            // }

                            $btn .= '<a href="' . admin_url('legal-register/legal-register-car/legal-car-single-pdf/' . encryptId($row->legal_car_id)) . '" class="aclassremove" title="PDF"><i class="fa-solid fa-file-pdf"></i> ';


                            return $btn;
                        })
                        ->rawColumns(['action', 'created_date', 'created_by', 'legal_car_status'])
                        ->setFilteredRecords($data['filter_records'])
                        ->setTotalRecords($data['total_records'])
                        ->skipPaging()
                        ->make(true);
                    return $datatables;
                } catch (Exception $ex) {

                    return response()->json(['status' => 'error', 'msg' => 'Please try after some time'], 406);
                }
            }
        }
        $business_unit = $this->business_unit->getAllBusinessUnit();
        $locations = $this->location->getAllLocations();
        $departments = $this->department->getAllDepartment();
        $users = $this->users->getallemployees();
        $sub_location = $this->sub_location->getAllSubLocations();
        $actmaster = $this->actmaster->getAllActName();

        $legal_overall_status =  $request->legal_overall_status;
        $chart_type = $request->chart_type;
        $month = $request->month;
        $legal_act_bu_id = $request->legal_act_bu_id;
        $legal_car_status_wise = $request->legal_car_status_wise;
        $legal_form_open_close = $request->legal_form_open_close;
        $legal_car_aging_status = $request->legal_car_aging_status;

        $datepickersearch = $request->datepickersearch;
        $enddatepickersearch = $request->enddatepickersearch;
        $bu_id = $request->bu_id;
        $line_id = $request->line_id;
        $location_id = $request->location_id;
        $type_id = $request->type_id;
        $act_id = $request->act_id;

        $data = array(
            'business_unit' => $business_unit,
            'locations' => $locations,
            'departments' => $departments,
            'users' => $users,
            'sub_location' => $sub_location,
            'actmaster' => $actmaster,
            'legal_overall_status' => $legal_overall_status,
            'chart_type' => $chart_type,
            'month' => $month,
            'legal_act_bu_id' => $legal_act_bu_id,
            'legal_car_status_wise' => $legal_car_status_wise,
            'legal_form_open_close' => $legal_form_open_close,
            'legal_car_aging_status' => $legal_car_aging_status,

            'datepickersearch' => $datepickersearch,
            'enddatepickersearch' => $enddatepickersearch,
            'bu_id' => $bu_id,
            'line_id' => $line_id,
            'type_id' => $type_id,
            'act_id' => $act_id,
            'location_id' => $location_id,
        );

        return view('admin.legal_register.legal_car.list', $data);
    }


    public function View(Request $request)
    {
        try {
            if (Auth::check()) {
                $id = decryptId($request->id);
                $legal_car = $this->legal_car->find($id);

                $legal_car_evidance = $this->legal_car_uploads->find_foreignkey($legal_car->id, LEGAL_CAR_EVIDANCE);
                $legal_car_resAction = $this->legal_car_uploads->find_foreignkey($legal_car->id, LEGAL_CAR_RESACTION);

                $status_log = $this->status_log->getStatusLog($id);

                $data = array(
                    'legal_car' => $legal_car,
                    'legal_car_evidance' => $legal_car_evidance,
                    'legal_car_resAction' => $legal_car_resAction,
                    'status_log' => $status_log,
                );
            }

            return view('admin.legal_register.legal_car.view', $data);
        } catch (Exception $ex) {
            report($ex);
        }
    }

    public function Delete(Request $request)
    {
        try {
            $id = decryptId($request->id);

            $this->legal_car->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => 'Your data has been removed successfully'], 200);
        } catch (Exception $ex) {

            return response()->json(['status' => 'error', 'msg' => 'Please try after some time'], 406);
        }
    }

    public function ExportExcel(Request $request)
    {
        try {

            $allData = $this->legal_car->exportdata();
            if ($allData->isEmpty()) {
                Session::flash('error', 'No data found!');
                return redirect()->back();
            }

            $header = [
                __("common.sno"),
                'CAR ID',
                'Legal Form ID',
                'Act Name',
                'Business Unit',
                'Issued By',
                'Issued Data',
                'Targeted Data',
                'Status',
                'Created By',
                'Created Date',
            ];

            $i = 1;
            foreach ($allData as $data) {

                $export = [];
                $export[] =  $i;
                $export[] =  $data->auto_id;
                $export[] =  $data->legal_form_auto_id;
                $export[] =  getActname($data->legal_act_name_id);
                $export[] =  getBusinessname($data->bu_id);
                $export[] =  getusername($data->act_issued_by);
                $export[] =  Displaydateformat($data->act_issue_date);
                $export[] =  Displaydateformat($data->legal_targeted_date);
                $export[] =  strip_tags(DisplayLegalCARStatus($data->legal_car_status));
                $export[] =  getusername($data->created_by);
                $export[] =  Displaydateformat($data->created_at);

                $exportData[] = $export;

                $i++;
            }

            $writer = SimpleExcelWriter::streamDownload('Legal CAR Details.xlsx')
                ->addHeader($header)
                ->addRows(
                    $exportData
                );
        } catch (Exception $ex) {

            report($ex);
        }
    }

    public function ExportPdf(Request $request)
    {
        try {

            $allData = $this->legal_car->exportdata();
            if ($allData->isEmpty()) {
                Session::flash('error', 'No data found!');
                return redirect()->back();
            }

            $header = [
                __("common.sno"),
                'CAR ID',
                'Legal Form ID',
                'Act Name',
                'Business Unit',
                'Issued By',
                'Issued Data',
                'Targeted Data',
                'Status',
                'Created By',
                'Created Date',
            ];

            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => "Legal Car Details",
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

            $view = view('admin.legal_register.legal_car.pdf', $data);
            $html = $view->render();


            $mpdf->WriteHTML($html);

            $filename = "Legal Register Car Details.pdf";
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {

            report($ex);
        }
    }

    public function Approval(Request $request)
    {
        try {
            if (Auth::check()) {
                $id = decryptId($request->id);
                $legal_car = $this->legal_car->find($id);

                $legal_car_evidance = $this->legal_car_uploads->find_foreignkey($legal_car->id, LEGAL_CAR_RESACTION);
                $legal_car_resAction = $this->legal_car_uploads->find_foreignkey($legal_car->id, LEGAL_CAR_RESACTION);
                $status_log = $this->status_log->getStatusLog($id);

                $employee_list = $this->users->getEmployeeBasedBu($legal_car->bu_id);

                $data = array(
                    'legal_car' => $legal_car,
                    'employee_list' => $employee_list,
                    'legal_car_evidance' => $legal_car_evidance,
                    'legal_car_resAction' => $legal_car_resAction,
                    'status_log' => $status_log,
                );
            }

            return view('admin.legal_register.legal_car.approval', $data);
        } catch (Exception $ex) {
            report($ex);
        }
    }

    public function approvalSubmit(Request $request)
    {
        try {

            $rules = [
                'accept_status' => 'required',
                'remarks' => 'required',
            ];
            $messages = [
                'accept_status.required' => 'Please select the Status',
                'remarks.required' => 'Please Enter Remarks',
            ];

            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            try {
                $id = decryptId($request->id);
                $legal_car = $this->legal_car->initialStatusApproval($id);
                $legal_car_evidance = $this->legal_car_uploads->store($id);
                $acceptStatus = decryptId($request->accept_status);

                $legal_car = $this->legal_car->selectOne($id);
                $legal_car_evidance = $this->legal_car_uploads->find_foreignkey($legal_car->id, LEGAL_CAR_RESACTION);
                $legal_car_resAction = $this->legal_car_uploads->find_foreignkey($legal_car->id, LEGAL_CAR_RESACTION);

                if ($acceptStatus == CARS_ACCEPT) {

                    $message = 'Legal Car Accept';
                    $mail_content = getUsername(Auth::id()) . ' has Accept a Legal Car at ' . displaydateformat(Carbon::now());

                    $subject = 'Legal Car Accept ';
                    $assigned_user =  $legal_car->pic;
                    $emails = $this->users->getEmailUsingId($assigned_user);

                    $details = ([

                        'title' => 'Legal Car Form',
                        'action_taken' => $mail_content,
                        'message' => $message,
                        'action_taken_by' => Auth::id(),
                        'created_by' => getUsername($legal_car->created_by),
                        'created_at' => $legal_car->created_at,
                        'auto_id' => $legal_car->auto_id,
                        'bu_id' => getBusinessUnit($legal_car->bu_id),
                        'is_rapid_rail' => $legal_car->bu_id == RAPID_RAIL,
                        'line_id' => getLineNamebyId($legal_car->line_id),
                        'type_id' => getTypeNamebyId($legal_car->type_id),
                        'sub_location_id' => getSubLocationName($legal_car->sub_location_id),
                        'location_id' => getLocationName($legal_car->location_id),
                        'department_id' => getDepartmentname($legal_car->department_id),
                        'legal_nonConformance_id' => getNonConformanceName($legal_car->legal_nonConformance_id),
                        'legal_remarks' => $legal_car->legal_remarks,
                        'act_issued_by' => getUsername($legal_car->act_issued_by),
                        'act_issue_date' => Displaydateformat($legal_car->act_issue_date),
                        'legal_targeted_date' => Displaydateformat($legal_car->legal_targeted_date),
                        'accept_status' => getAcceptStatus($legal_car->accept_status),
                        'pic' => getUserName($legal_car->pic),
                        'pic_targeted_date' => Displaydateformat($legal_car->pic_targeted_date),
                        'remarks' => $legal_car->remarks,
                        'legal_car_status' => DisplaylegalCARReportStatus($legal_car->legal_car_status),
                        'status' => $legal_car->legal_car_status === 1 ? 'HOD REPORTED' : null,
                        'subject' => $subject,
                        'web_link' => ('legal-register/legal-register-car/approval/' . encryptId($id)),

                    ]);

                    $emails = array_filter($emails);
                    if (!empty($emails)) {
                        Mail::to($emails)->queue(new legalCarNotificationMail($details));
                    }

                    $img = ('assets/admin/images/brand-logos/favicon.png');
                    $notificationData = array(
                        'notification_type' => LEGAL_REGISTER_NOTIFICATION_TYPE,
                        'module_type' => MODULE_TYPE_LEGAL_CAR,
                        'notification_message' => $message,
                        'mobile_notification' => json_encode(array(
                            'module_id' => $id,
                            'title' => $message,
                            'message' => $mail_content,
                            'icon' => $img,
                            'module' => MODULE_TYPE_LEGAL_CAR,
                            'style' => 'font-size: 1rem;'
                        )),
                        'web_link' => ('legal-register/legal-register-car/approval/' . encryptId($id)),
                        'assigned_user' => $legal_car->pic,
                        'created_by' => Auth::id(),
                    );

                    notificationSave($notificationData);
                } else {

                    if ($legal_car->legal_car == CARS_IRRELEVENT) {
                        $title = 'CAR - Irrelevent Closed';
                    } else {
                        $title = 'CAR - Duplicate Closed';
                    }
                    $message = 'CAR has been closed ';
                    $subject = 'CAR Closed ';
                    $taken_action = "action taken ";
                    $mail_content = getUsername(Auth::id()) . ' has Approved a Legal CAR at ' . displaydateformat(Carbon::now());
                    $url = ('legal-register/legal-register-car/view/' . encryptId($id));
                    $assigned_user = $legal_car->created_by;
                    $emails = $this->users->getEmailUsingId($assigned_user);

                    $details = ([

                        'title' => 'Legal Car Form',
                        'action_taken' => $mail_content,
                        'message' => $message,
                        'action_taken_by' => Auth::id(),
                        'created_by' => $legal_car->created_by,
                        'created_at' => $legal_car->created_at,
                        'auto_id' => $legal_car->auto_id,
                        'bu_id' => getBusinessUnit($legal_car->bu_id),
                        'is_rapid_rail' => $legal_car->bu_id == RAPID_RAIL,
                        'line_id' => getLineNamebyId($legal_car->line_id),
                        'type_id' => getTypeNamebyId($legal_car->type_id),
                        'sub_location_id' => getSubLocationName($legal_car->sub_location_id),
                        'location_id' => getLocationName($legal_car->location_id),
                        'department_id' => getDepartmentname($legal_car->department_id),
                        'legal_nonConformance_id' => getNonConformanceName($legal_car->legal_nonConformance_id),
                        'legal_remarks' => $legal_car->legal_remarks,
                        'act_issued_by' => getUsername($legal_car->act_issued_by),
                        'act_issue_date' => Displaydateformat($legal_car->act_issue_date),
                        'legal_targeted_date' => Displaydateformat($legal_car->legal_targeted_date),
                        'accept_status' => getAcceptStatus($legal_car->accept_status),
                        'pic' => getUserName($legal_car->pic),
                        'pic_targeted_date' => Displaydateformat($legal_car->pic_targeted_date),
                        'remarks' => $legal_car->remarks,
                        'legal_car_evidance' => $legal_car_evidance,
                        'legal_car_status' => DisplaylegalCARReportStatus($legal_car->legal_car_status),
                        'name' => $legal_car->name,
                        'subject' => $subject,
                        'web_link' => ('legal-register/legal-register-car/approval/' . encryptId($id)),


                    ]);

                    $emails = array_filter($emails);
                    if (!empty($emails)) {
                        Mail::to($emails)->queue(new legalCarNotificationMail($details));
                    }

                    $img = ('assets/admin/images/brand-logos/favicon.png');
                    $notificationData = array(
                        'notification_type' => LEGAL_REGISTER_NOTIFICATION_TYPE,
                        'module_type' => MODULE_TYPE_LEGAL_CAR,
                        'notification_message' => $message,
                        'mobile_notification' => json_encode(array(
                            'module_id' => $id,
                            'title' => $message,
                            'message' => getUsername(Auth::id()) . ' has ' . $taken_action . ' a ' . $title . ' on ' . displaydateformat(Carbon::now()),
                            'icon' => $img,
                            'module' => MODULE_TYPE_LEGAL_CAR,
                            'style' => 'font-size: 1rem;'
                        )),
                        'web_link' => $url,
                        'assigned_user' => $legal_car->created_by,
                        'created_by' => Auth::id(),
                    );

                    notificationSave($notificationData);
                }

                Session::flash('success', 'First Level Approval has been Successfully Done!');
            } catch (Exception $ex) {
                report($ex);
                Session::flash('error', 'Something went wrong, Please try after sometimes!');
            }
            return redirect(admin_url('legal-register/legal-register-car/list'));
        } catch (Exception $ex) {
            report($ex);
            Session::flash('error', 'Something went wrong, Please try after sometimes!');
            return redirect(admin_url('legal-register/legal-register-car/list'));
        }
    }

    public function resActionSubmit(Request $request)
    {
        try {

            $rules = [
                'res_action' => 'required',
                'res_action_remarks' => 'required',
            ];
            $messages = [
                'res_action.required' => 'Please select the Action',
                'res_action_remarks.required' => 'Please Enter Remarks',
            ];

            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            try {
                $id = decryptId($request->id);
                $legal_car = $this->legal_car->resActionSubmit($id);
                $legal_car = $this->legal_car->find($id);

                if ($legal_car->res_action == CAR_RES_ACCEPT) {
                    $message = 'Responsible Person Action Submited';
                    $title = 'Legal - CAR Responsible Persons Action';
                    $url = 'legal-register/legal-register-car/view/' . encryptId($id);
                    $subject = 'Responsible Persons Action ';
                    $taken_action = "Accepted ";

                    $assigned_user = $this->users->getNotificationUsersByRole(ROLE_LEGAL_CAR_APPROVER);
                    $mail_content = getUsername(Auth::id()) . ' has Approved a Legal CAR at' . displaydateformat(Carbon::now());
                    $emails = $this->users->getEmailUsingId($assigned_user);

                    $details = [
                        'title' => 'Legal Car Form',
                        'action_taken' => $mail_content,
                        'message' => $message,
                        'action_taken_by' => Auth::id(),
                        'created_by' => getUsername($legal_car->created_by),
                        'created_at' => $legal_car->created_at,
                        'auto_id' => $legal_car->auto_id,
                        'bu_id' => getBusinessUnit($legal_car->bu_id),
                        'is_rapid_rail' => $legal_car->bu_id == RAPID_RAIL,
                        'line_id' => getLineNamebyId($legal_car->line_id),
                        'type_id' => getTypeNamebyId($legal_car->type_id),
                        'sub_location_id' => getSubLocationName($legal_car->sub_location_id),
                        'location_id' => getLocationName($legal_car->location_id),
                        'department_id' => getDepartmentname($legal_car->department_id),
                        'legal_nonConformance_id' => getNonConformanceName($legal_car->legal_nonConformance_id),
                        'legal_remarks' => $legal_car->legal_remarks,
                        'act_issued_by' => getUsername($legal_car->act_issued_by),
                        'act_issue_date' => Displaydateformat($legal_car->act_issue_date),
                        'legal_targeted_date' => Displaydateformat($legal_car->legal_targeted_date),
                        'accept_status' => getAcceptStatus($legal_car->accept_status),
                        'pic' => getUserName($legal_car->pic),
                        'pic_targeted_date' => Displaydateformat($legal_car->pic_targeted_date),
                        'legal_car_status' => DisplaylegalCARReportStatus($legal_car->legal_car_status),
                        'remarks' => $legal_car->remarks,
                        'res_action_remarks' => $legal_car->res_action_remarks,
                        'res_action' => $legal_car->res_action,
                        'subject' => $subject,
                        'web_link' => ('legal-register/legal-register-car/approval/' . encryptId($id)),
                    ];

                    $emails = array_filter($emails);
                    if (!empty($emails)) {
                        Mail::to($emails)->queue(new legalCarNotificationMail($details));
                    }

                    $img = asset('assets/admin/images/brand-logos/favicon.png');
                    $notificationData = [
                        'notification_type' => LEGAL_REGISTER_NOTIFICATION_TYPE,
                        'module_type' => MODULE_TYPE_LEGAL_CAR,
                        'notification_message' => $message,
                        'mobile_notification' => json_encode([
                            'module_id' => $id,
                            'title' => $message,
                            'message' => getUsername(Auth::id()) . ' has ' . $taken_action . ' a ' . $title . ' on ' . displaydateformat(Carbon::now()),
                            'icon' => $img,
                            'module' => MODULE_TYPE_LEGAL_CAR,
                            'style' => 'font-size: 1rem;',
                        ]),
                        'web_link' => $url,
                        'assigned_user' => array_to_string($assigned_user),
                        'created_by' => Auth::id(),
                    ];

                    notificationSave($notificationData);
                } elseif ($legal_car->res_action == CAR_RES_REJECTED) {
                    $message = 'Responsible Person Action Submited';
                    $title = 'Legal - CAR Responsible Persons Action';
                    $url = 'legal-register/legal-register-car/approval/' . encryptId($id);
                    $subject = 'Responsible Persons Action ';
                    $taken_action = "Rejected ";

                    $assigned_user = $this->users->getNotificationUsersByRole(ROLE_LEGAL_CAR_APPROVER);
                    $mail_content =  getUsername(Auth::id()) . ' has Rejected a Legal CAR at ' . displaydateformat(Carbon::now());
                    $emails = $this->users->getEmailUsingId($assigned_user);

                    $details = [
                        'title' => 'Legal Car Form',
                        'action_taken' => $mail_content,
                        'message' => $message,
                        'action_taken_by' => Auth::id(),
                        'created_by' => getUsername($legal_car->created_by),
                        'created_at' => $legal_car->created_at,
                        'auto_id' => $legal_car->auto_id,
                        'bu_id' => getBusinessUnit($legal_car->bu_id),
                        'is_rapid_rail' => $legal_car->bu_id == RAPID_RAIL,
                        'line_id' => getLineNamebyId($legal_car->line_id),
                        'type_id' => getTypeNamebyId($legal_car->type_id),
                        'sub_location_id' => getSubLocationName($legal_car->sub_location_id),
                        'location_id' => getLocationName($legal_car->location_id),
                        'department_id' => getDepartmentname($legal_car->department_id),
                        'legal_nonConformance_id' => getNonConformanceName($legal_car->legal_nonConformance_id),
                        'legal_remarks' => $legal_car->legal_remarks,
                        'act_issued_by' => getUsername($legal_car->act_issued_by),
                        'act_issue_date' => Displaydateformat($legal_car->act_issue_date),
                        'legal_targeted_date' => Displaydateformat($legal_car->legal_targeted_date),
                        'accept_status' => getAcceptStatus($legal_car->accept_status),
                        'pic' => getUserName($legal_car->pic),
                        'pic_targeted_date' => Displaydateformat($legal_car->pic_targeted_date),
                        'legal_car_status' => DisplaylegalCARReportStatus($legal_car->legal_car_status),
                        'remarks' => $legal_car->remarks,
                        'res_action_remarks' => $legal_car->res_action_remarks,
                        'res_action' => $legal_car->res_action,
                        'subject' => $subject,
                        'web_link' => ('legal-register/legal-register-car/approval/' . encryptId($id)),
                    ];

                    $emails = array_filter($emails);
                    if (!empty($emails)) {
                        Mail::to($emails)->queue(new legalCarNotificationMail($details));
                    }

                    $img = asset('assets/admin/images/brand-logos/favicon.png');
                    $notificationData = [
                        'notification_type' => LEGAL_REGISTER_NOTIFICATION_TYPE,
                        'module_type' => MODULE_TYPE_LEGAL_CAR,
                        'notification_message' => $message,
                        'mobile_notification' => json_encode([
                            'module_id' => $id,
                            'title' => $message,
                            'message' => getUsername(Auth::id()) . ' has ' . $taken_action . ' a ' . $title . ' on ' . displaydateformat(Carbon::now()),
                            'icon' => $img,
                            'module' => MODULE_TYPE_LEGAL_CAR,
                            'style' => 'font-size: 1rem;',
                        ]),
                        'web_link' => $url,
                        'assigned_user' => array_to_string($assigned_user),
                        'created_by' => Auth::id(),
                    ];

                    notificationSave($notificationData);
                }

                Session::flash('success', 'Responsible Person Action has been Successfully Done!');
            } catch (Exception $ex) {
                report($ex);
                Session::flash('error', 'Something went wrong, Please try after sometimes!');
            }
            return redirect(admin_url('legal-register/legal-register-car/list'));
        } catch (Exception $ex) {
            report($ex);
            Session::flash('error', 'Something went wrong, Please try after sometimes!');
            return redirect(admin_url('legal-register/legal-register-car/list'));
        }
    }

    public function resFeedbackSubmit(Request $request)
    {
        try {

            $rules = [
                'res_feedback_remarks' => 'required',
            ];
            $messages = [
                'res_feedback_remarks.required' => 'Please Enter Remarks',
            ];

            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            try {
                $id = decryptId($request->id);
                $legal_car = $this->legal_car->resFeedbackSubmit($id);
                $legal_car_resAction = $this->legal_car_uploads->store($id);
                $legal_car = $this->legal_car->find($id);

                $legal_car_evidance = $this->legal_car_uploads->find_foreignkey($legal_car->id, LEGAL_CAR_RESACTION);
                $legal_car_resAction = $this->legal_car_uploads->find_foreignkey($legal_car->id, LEGAL_CAR_RESACTION);

                $message = 'Responsible Persons Feedback Submitted';
                $title = 'Legal - CAR';
                $url = 'legal-register/legal-register-car/approval/' . encryptId($id);
                $subject = 'Responsible Persons Feedback ';

                $taken_action = "Submitted a Feedback";
                $assigned_user = $this->users->getNotificationUsersByRole(ROLE_LEGAL_CAR_APPROVER);
                $mail_content = getUsername(Auth::id()) . ' has Submited a Legal CAR Feedback at ' . displaydateformat(Carbon::now());

                $emails = $this->users->getEmailUsingId($assigned_user);
                $details = [
                    'title' => 'Legal Car Form',
                    'action_taken' => $mail_content,
                    'message' => $message,
                    'action_taken_by' => Auth::id(),
                    'created_by' => getUsername($legal_car->created_by),
                    'created_at' => $legal_car->created_at,
                    'auto_id' => $legal_car->auto_id,
                    'bu_id' => getBusinessUnit($legal_car->bu_id),
                    'is_rapid_rail' => $legal_car->bu_id == RAPID_RAIL,
                    'line_id' => getLineNamebyId($legal_car->line_id),
                    'type_id' => getTypeNamebyId($legal_car->type_id),
                    'sub_location_id' => getSubLocationName($legal_car->sub_location_id),
                    'location_id' => getLocationName($legal_car->location_id),
                    'department_id' => getDepartmentname($legal_car->department_id),
                    'legal_nonConformance_id' => getNonConformanceName($legal_car->legal_nonConformance_id),
                    'legal_remarks' => $legal_car->legal_remarks,
                    'act_issued_by' => getUsername($legal_car->act_issued_by),
                    'act_issue_date' => Displaydateformat($legal_car->act_issue_date),
                    'legal_targeted_date' => Displaydateformat($legal_car->legal_targeted_date),
                    'accept_status' => getAcceptStatus($legal_car->accept_status),
                    'pic' => getUserName($legal_car->pic),
                    'pic_targeted_date' => Displaydateformat($legal_car->pic_targeted_date),
                    'legal_car_status' => DisplaylegalCARReportStatus($legal_car->legal_car_status),
                    'remarks' => $legal_car->remarks,
                    'res_action_remarks' => $legal_car->res_action_remarks,
                    'res_action' => $legal_car->res_action,
                    'legal_car_resAction' => $legal_car_resAction,
                    'res_feedback_remarks' => $legal_car->res_feedback_remarks,
                    'subject' => $subject,
                    'web_link' => ('legal-register/legal-register-car/approval/' . encryptId($id)),
                ];

                $emails = array_filter($emails);
                if (!empty($emails)) {
                    Mail::to($emails)->queue(new legalCarNotificationMail($details));
                }

                $img = asset('assets/admin/images/brand-logos/favicon.png');
                $notificationData = [
                    'notification_type' => LEGAL_REGISTER_NOTIFICATION_TYPE,
                    'module_type' => MODULE_TYPE_LEGAL_CAR,
                    'notification_message' => $message,
                    'mobile_notification' => json_encode(array(
                        'module_id' => $id,
                        'title' => $message,
                        'message' => getUsername(Auth::id()) . ' has ' . $taken_action . ' a ' . $title . ' on ' . displaydateformat(Carbon::now()),
                        'icon' => $img,
                        'module' => MODULE_TYPE_LEGAL_CAR,
                        'style' => 'font-size: 1rem;',
                    )),
                    'web_link' => $url,
                    'assigned_user' => array_to_string($assigned_user),
                    'created_by' => Auth::id(),
                ];

                notificationSave($notificationData);

                Session::flash('success', 'Responsible Person Action has been Successfully Done!');
            } catch (Exception $ex) {
                report($ex);
                Session::flash('error', 'Something went wrong, Please try after sometimes!');
            }
            return redirect(admin_url('legal-register/legal-register-car/list'));
        } catch (Exception $ex) {
            report($ex);
            Session::flash('error', 'Something went wrong, Please try after sometimes!');
            return redirect(admin_url('legal-register/legal-register-car/list'));
        }
    }

    public function finalapprovalSubmit(Request $request)
    {
        try {

            $rules = [
                'final_remarks' => 'required',
            ];
            $messages = [
                'final_remarks.required' => 'Please Enter Remarks',
            ];

            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            try {
                $id = decryptId($request->id);
                $action = $request->action;

                $legal_car = $this->legal_car->finalapprovalSubmit($id);
                $legal_car_resAction = $this->legal_car_uploads->store($id);
                $legal_car = $this->legal_car->find($id);

                $legal_car_evidance = $this->legal_car_uploads->find_foreignkey($legal_car->id, LEGAL_CAR_RESACTION);
                $legal_car_resAction = $this->legal_car_uploads->find_foreignkey($legal_car->id, LEGAL_CAR_RESACTION);


                if ($action === "approve") {
                    $status = LEGAL_CAR_FINAL_APPROVAL_APPROVED;

                    $message = 'CAR has been Approved';
                    $title = 'Legal - CAR Approval';
                    $url = 'legal-register/legal-register-car/view/' . encryptId($id);
                    $subject = 'approved by ';

                    $taken_action = "approved";
                    $assigned_user = $legal_car->created_by;
                    $mail_content = getUsername(Auth::id()) . ' has Approved a Lagal CAR at ' . displaydateformat(Carbon::now());

                    $emails = $this->users->getEmailUsingId($assigned_user);
                    $details = ([
                        'title' => 'Legal Car Form',
                        'action_taken' => $mail_content,
                        'message' => $message,
                        'action_taken_by' => Auth::id(),
                        'created_by' => getUsername($legal_car->created_by),
                        'created_at' => $legal_car->created_at,
                        'auto_id' => $legal_car->auto_id,
                        'bu_id' => getBusinessUnit($legal_car->bu_id),
                        'is_rapid_rail' => $legal_car->bu_id == RAPID_RAIL,
                        'line_id' => getLineNamebyId($legal_car->line_id),
                        'type_id' => getTypeNamebyId($legal_car->type_id),
                        'sub_location_id' => getSubLocationName($legal_car->sub_location_id),
                        'location_id' => getLocationName($legal_car->location_id),
                        'department_id' => getDepartmentname($legal_car->department_id),
                        'legal_nonConformance_id' => getNonConformanceName($legal_car->legal_nonConformance_id),
                        'legal_remarks' => $legal_car->legal_remarks,
                        'act_issued_by' => getUsername($legal_car->act_issued_by),
                        'act_issue_date' => Displaydateformat($legal_car->act_issue_date),
                        'legal_targeted_date' => Displaydateformat($legal_car->legal_targeted_date),
                        'accept_status' => getAcceptStatus($legal_car->accept_status),
                        'pic' => getUserName($legal_car->pic),
                        'pic_targeted_date' => Displaydateformat($legal_car->pic_targeted_date),
                        'legal_car_status' => DisplaylegalCARReportStatus($legal_car->legal_car_status),
                        'remarks' => $legal_car->remarks,
                        'res_action_remarks' => $legal_car->res_action_remarks,
                        'res_action' => $legal_car->res_action,
                        'legal_car_resAction' => $legal_car_resAction,
                        'res_feedback_remarks' => $legal_car->res_feedback_remarks,
                        'final_remarks' => $legal_car->final_remarks,
                        'subject' => $subject,
                        'web_link' => ('legal-register/legal-register-car/approval/' . encryptId($id)),
                    ]);

                    $emails = array_filter($emails);
                    if (!empty($emails)) {
                        Mail::to($emails)->queue(new legalCarNotificationMail($details));
                    }

                    $img = asset('assets/admin/images/brand-logos/favicon.png');
                    $notificationData = [
                        'notification_type' => LEGAL_REGISTER_NOTIFICATION_TYPE,
                        'module_type' => MODULE_TYPE_LEGAL_CAR,
                        'notification_message' => $message,
                        'mobile_notification' => json_encode(array(
                            'module_id' => $id,
                            'title' => $message,
                            'message' => getUsername(Auth::id()) . ' has ' . $taken_action . ' a ' . $title . ' on ' . displaydateformat(Carbon::now()),
                            'icon' => $img,
                            'module' => MODULE_TYPE_LEGAL_CAR,
                            'style' => 'font-size: 1rem;',
                        )),
                        'web_link' => $url,
                        'assigned_user' => $legal_car->created_by,
                        'created_by' => Auth::id(),
                    ];

                    notificationSave($notificationData);
                } elseif ($action === "reject") {
                    $status = LEGAL_CAR_FINAL_APPROVAL_REJECTED;

                    $message = 'CAR has been rejected';
                    $title = 'Legal - CAR Approval';
                    $url = 'legal-register/legal-register-car/approval/' . encryptId($id);
                    $subject = 'Rejected by ';


                    $taken_action = "Rejected";
                    $assigned_user = $legal_car->pic;;
                    $mail_content = getUsername(Auth::id()) . ' has Rejected a Legal CAR at ' . displaydateformat(Carbon::now());


                    $emails = $this->users->getEmailUsingId($assigned_user);
                    $details = ([

                        'title' => 'Legal Car Form',
                        'action_taken' => $mail_content,
                        'message' => $message,
                        'action_taken_by' => Auth::id(),
                        'created_by' => getUsername($legal_car->created_by),
                        'created_at' => $legal_car->created_at,
                        'auto_id' => $legal_car->auto_id,
                        'bu_id' => getBusinessUnit($legal_car->bu_id),
                        'is_rapid_rail' => $legal_car->bu_id == RAPID_RAIL,
                        'line_id' => getLineNamebyId($legal_car->line_id),
                        'type_id' => getTypeNamebyId($legal_car->type_id),
                        'sub_location_id' => getSubLocationName($legal_car->sub_location_id),
                        'location_id' => getLocationName($legal_car->location_id),
                        'department_id' => getDepartmentname($legal_car->department_id),
                        'legal_nonConformance_id' => getNonConformanceName($legal_car->legal_nonConformance_id),
                        'legal_remarks' => $legal_car->legal_remarks,
                        'act_issued_by' => getUsername($legal_car->act_issued_by),
                        'act_issue_date' => Displaydateformat($legal_car->act_issue_date),
                        'legal_targeted_date' => Displaydateformat($legal_car->legal_targeted_date),
                        'accept_status' => getAcceptStatus($legal_car->accept_status),
                        'pic' => getUserName($legal_car->pic),
                        'pic_targeted_date' => Displaydateformat($legal_car->pic_targeted_date),
                        'legal_car_status' => DisplaylegalCARReportStatus($legal_car->legal_car_status),
                        'remarks' => $legal_car->remarks,
                        'res_action_remarks' => $legal_car->res_action_remarks,
                        'res_action' => $legal_car->res_action,
                        'legal_car_resAction' => $legal_car_resAction,
                        'res_feedback_remarks' => $legal_car->res_feedback_remarks,
                        'final_remarks' => $legal_car->final_remarks,
                        'subject' => $subject,
                        'web_link' => ('legal-register/legal-register-car/approval/' . encryptId($id)),
                    ]);

                    $emails = array_filter($emails);
                    if (!empty($emails)) {
                        Mail::to($emails)->queue(new legalCarNotificationMail($details));
                    }

                    $img = asset('assets/admin/images/brand-logos/favicon.png');
                    $notificationData = [
                        'notification_type' => LEGAL_REGISTER_NOTIFICATION_TYPE,
                        'module_type' => MODULE_TYPE_LEGAL_CAR,
                        'notification_message' => $message,
                        'mobile_notification' => json_encode(array(
                            'module_id' => $id,
                            'title' => $message,
                            'message' => getUsername($legal_car->created_by) . ' has ' . $taken_action . ' a ' . $title . ' on ' . displaydateformat($legal_car->created_at),
                            'icon' => $img,
                            'module' => MODULE_TYPE_LEGAL_CAR,
                            'style' => 'font-size: 1rem;',
                        )),
                        'web_link' => $url,
                        'assigned_user' => $legal_car->pic,
                        'created_by' => Auth::id(),
                    ];


                    notificationSave($notificationData);
                }
                $this->status_log->updateStatus($id, $status, $request->final_remarks);

                Session::flash('success', 'Responsible Person Action has been Successfully Done!');
            } catch (Exception $ex) {
                report($ex);
                Session::flash('error', 'Something went wrong, Please try after sometimes!');
            }
            return redirect(admin_url('legal-register/legal-register-car/list'));
        } catch (Exception $ex) {
            report($ex);
            Session::flash('error', 'Something went wrong, Please try after sometimes!');
            return redirect(admin_url('legal-register/legal-register-car/list'));
        }
    }

    public function reassign(Request $request)
    {
        try {
            if (Auth::check()) {
                $id = decryptId($request->id);
                $legal_car = $this->legal_car->find($id);

                $legal_car_evidance = $this->legal_car_uploads->find_foreignkey($legal_car->id, LEGAL_CAR_EVIDANCE);
                $legal_car_resAction = $this->legal_car_uploads->find_foreignkey($legal_car->id, LEGAL_CAR_RESACTION);

                $employee_list = $this->users->getEmployeeBasedBu($legal_car->bu_id);

                $data = array(
                    'legal_car' => $legal_car,
                    'employee_list' => $employee_list,
                    'legal_car_evidance' => $legal_car_evidance,
                    'legal_car_resAction' => $legal_car_resAction,
                );
            }

            return view('admin.legal_register.legal_car/reassign', $data);
        } catch (Exception $ex) {
            report($ex);
        }
    }

    public function reAssignSubmit(Request $request)
    {
        try {

            $rules = [
                'accept_status' => 'required',
                'remarks' => 'required',
            ];
            $messages = [
                'accept_status.required' => 'Please select the Status',
                'remarks.required' => 'Please Enter Remarks',
            ];

            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            try {
                $id = decryptId($request->id);
                $legal_car = $this->legal_car->initialStatusApproval($id);
                $legal_car_evidance = $this->legal_car_uploads->store($id);

                $acceptStatus = decryptId($request->accept_status);

                $legal_car = $this->legal_car->selectOne($id);
                $legal_car_evidance = $this->legal_car_uploads->find_foreignkey($legal_car->id, LEGAL_CAR_RESACTION);
                $legal_car_resAction = $this->legal_car_uploads->find_foreignkey($legal_car->id, LEGAL_CAR_RESACTION);


                if ($acceptStatus == CARS_ACCEPT) {

                    $message = 'Legal Car Accept';
                    $mail_content = getUsername(Auth::id()) . ' has Accept a Legal CAR at ' . displaydateformat(Carbon::now());

                    $subject = 'Legal Car Accept ';
                    $assigned_user = $legal_car->pic;
                    $emails = $this->users->getEmailUsingId($assigned_user);

                    $details = ([

                        'title' => 'Legal Car Form',
                        'action_taken' => $mail_content,
                        'message' => $message,
                        'action_taken_by' => Auth::id(),
                        'created_by' => getUsername($legal_car->created_by),
                        'created_at' => $legal_car->created_at,
                        'auto_id' => $legal_car->auto_id,
                        'bu_id' => getBusinessUnit($legal_car->bu_id),
                        'is_rapid_rail' => $legal_car->bu_id == RAPID_RAIL,
                        'line_id' => getLineNamebyId($legal_car->line_id),
                        'type_id' => getTypeNamebyId($legal_car->type_id),
                        'sub_location_id' => getSubLocationName($legal_car->sub_location_id),
                        'location_id' => getLocationName($legal_car->location_id),
                        'department_id' => getDepartmentname($legal_car->department_id),
                        'legal_nonConformance_id' => getNonConformanceName($legal_car->legal_nonConformance_id),
                        'legal_remarks' => $legal_car->legal_remarks,
                        'act_issued_by' => getUsername($legal_car->act_issued_by),
                        'act_issue_date' => Displaydateformat($legal_car->act_issue_date),
                        'legal_targeted_date' => Displaydateformat($legal_car->legal_targeted_date),
                        'accept_status' => getAcceptStatus($legal_car->accept_status),
                        'pic' => getUserName($legal_car->pic),
                        'pic_targeted_date' => Displaydateformat($legal_car->pic_targeted_date),
                        'remarks' => $legal_car->remarks,
                        'legal_car_status' => DisplaylegalCARReportStatus($legal_car->legal_car_status),
                        'subject' => $subject,
                        'web_link' => ('legal-register/legal-register-car/approval/' . encryptId($id)),

                    ]);


                    $emails = array_filter($emails);
                    if (!empty($emails)) {
                        Mail::to($emails)->queue(new legalCarNotificationMail($details));
                    }

                    $img = ('assets/admin/images/brand-logos/favicon.png');
                    $notificationData = array(
                        'notification_type' => LEGAL_REGISTER_NOTIFICATION_TYPE,
                        'module_type' => MODULE_TYPE_LEGAL_CAR,
                        'notification_message' => $message,
                        'mobile_notification' => json_encode(array(
                            'module_id' => $id,
                            'title' => $message,
                            'message' => $mail_content,
                            'icon' => $img,
                            'module' => MODULE_TYPE_LEGAL_CAR,
                            'style' => 'font-size: 1rem;'
                        )),
                        'web_link' => ('legal-register/legal-register-car/approval/' . encryptId($id)),
                        'assigned_user' => $legal_car->pic,
                        'created_by' => Auth::id(),
                    );

                    notificationSave($notificationData);
                } else {

                    if ($legal_car->legal_car == CARS_IRRELEVENT) {
                        $title = 'CAR - Irrelevent Closed';
                    } else {
                        $title = 'CAR - Duplicate Closed';
                    }

                    $message = 'CAR has been closed ';
                    $subject = 'CAR Closed ';
                    $taken_action = "action taken ";
                    $mail_content = getUsername(Auth::id()) . ' has Approved a Legal CAR at ' . displaydateformat(Carbon::now());
                    $url = ('legal-register/legal-register-car/view/' . encryptId($id));
                    $assigned_user = $legal_car->created_by;
                    $emails = $this->users->getEmailUsingId($assigned_user);

                    $details = ([

                        'title' => 'Legal Car Form',
                        'action_taken' => $mail_content,
                        'message' => $message,
                        'action_taken_by' => Auth::id(),
                        'created_by' => $legal_car->created_by,
                        'created_at' => $legal_car->created_at,
                        'auto_id' => $legal_car->auto_id,
                        'bu_id' => getBusinessUnit($legal_car->bu_id),
                        'is_rapid_rail' => $legal_car->bu_id == RAPID_RAIL,
                        'line_id' => getLineNamebyId($legal_car->line_id),
                        'type_id' => getTypeNamebyId($legal_car->type_id),
                        'sub_location_id' => getSubLocationName($legal_car->sub_location_id),
                        'location_id' => getLocationName($legal_car->location_id),
                        'department_id' => getDepartmentname($legal_car->department_id),
                        'legal_nonConformance_id' => getNonConformanceName($legal_car->legal_nonConformance_id),
                        'legal_remarks' => $legal_car->legal_remarks,
                        'act_issued_by' => getUsername($legal_car->act_issued_by),
                        'act_issue_date' => Displaydateformat($legal_car->act_issue_date),
                        'legal_targeted_date' => Displaydateformat($legal_car->legal_targeted_date),
                        'accept_status' => getAcceptStatus($legal_car->accept_status),
                        'pic' => getUserName($legal_car->pic),
                        'pic_targeted_date' => Displaydateformat($legal_car->pic_targeted_date),
                        'remarks' => $legal_car->remarks,
                        'legal_car_evidance' => $legal_car_evidance,
                        'legal_car_status' => DisplaylegalCARReportStatus($legal_car->legal_car_status),
                        'name' => $legal_car->name,
                        'subject' => $subject,
                        'web_link' => ('legal-register/legal-register-car/approval/' . encryptId($id)),


                    ]);

                    $emails = array_filter($emails);
                    if (!empty($emails)) {
                        Mail::to($emails)->queue(new legalCarNotificationMail($details));
                    }

                    $img = ('assets/admin/images/brand-logos/favicon.png');
                    $notificationData = array(
                        'notification_type' => LEGAL_REGISTER_NOTIFICATION_TYPE,
                        'module_type' => MODULE_TYPE_LEGAL_CAR,
                        'notification_message' => $message,
                        'mobile_notification' => json_encode(array(
                            'module_id' => $id,
                            'title' => $message,
                            'message' => getUsername(Auth::id()) . ' has ' . $taken_action . ' a ' . $title . ' on ' . displaydateformat(Carbon::now()),
                            'icon' => $img,
                            'module' => MODULE_TYPE_LEGAL_CAR,
                            'style' => 'font-size: 1rem;'
                        )),
                        'web_link' => $url,
                        'assigned_user' => $legal_car->created_by,
                        'created_by' => Auth::id(),
                    );

                    notificationSave($notificationData);
                }
                Session::flash('success', 'Re-Assign has been Successfully Done!');
            } catch (Exception $ex) {
                report($ex);
                Session::flash('error', 'Something went wrong, Please try after sometimes!');
            }
            return redirect(admin_url('legal-register/legal-register-car/list'));
        } catch (Exception $ex) {
            report($ex);
            Session::flash('error', 'Something went wrong, Please try after sometimes!');
            return redirect(admin_url('legal-register/legal-register-car/list'));
        }
    }

    public function fetchemployeename(Request $request)
    {
        $search = $request->input('search');

        Log::info('AJAX Fetch Employees', [
            'search' => $search,
        ]);

        $query = User::query();

        if ($search) {
            $query->where('name', 'like', '%' . $search . '%');
        }

        $employees = $query->get();

        $results = $employees->map(function ($employee) {
            return [
                'id' => $employee->id,
                'text' => $employee->name
            ];
        });

        return response()->json($results);
    }


    public function legal_car_single_pdf(Request $request)
    {
        try {
            if (Auth::check()) {
                $id = decryptId($request->id);
                $legal_car = $this->legal_car->find($id);

                $legal_car_evidance = $this->legal_car_uploads->find_foreignkey($legal_car->id, LEGAL_CAR_EVIDANCE);
                $legal_car_resAction = $this->legal_car_uploads->find_foreignkey($legal_car->id, LEGAL_CAR_RESACTION);

                $status_log = $this->status_log->getStatusLog($id);

                $data = array(
                    'legal_car' => $legal_car,
                    'legal_car_evidance' => $legal_car_evidance,
                    'legal_car_resAction' => $legal_car_resAction,
                    'status_log' => $status_log,
                );
            }
            $property = [
                'tempDir' => 'public/pdf/temp/',
                'mode' => 'c',
                'margin_left' => 10,
                'margin_right' => 10,
                'margin_top' => 10,

            ];

            $mpdf = new \Mpdf\Mpdf($property);
            $mpdf->setAutoTopMargin = 'stretch';

            $view = view('admin.legal_register.legal_car.legal_car_single_pdf', $data);
            $html = $view->render();

            $mpdf->WriteHTML($html);

            $filename = "Legal_CAR.pdf";
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {

            report($ex);
        }
    }
}
