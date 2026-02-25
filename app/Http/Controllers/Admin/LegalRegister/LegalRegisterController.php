<?php

namespace App\Http\Controllers\Admin\LegalRegister;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Yajra\DataTables\Facades\DataTables;
use Spatie\SimpleExcel\SimpleExcelWriter;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Exceptions\Exception;

use App\Models\User;
use App\Models\Nonconformance;
use App\Models\Admin\Master\Line;
use App\Models\Admin\Master\Type;
use Illuminate\Support\Facades\Mail;
use App\Models\Admin\Master\Location;
use App\Models\Admin\Master\Department;
use App\Models\Admin\Master\SubLocation;
use App\Models\Admin\LegalRegister\LegalRegister;
use App\Models\Admin\LegalRegister\Legalregistercar;
use App\Mail\Admin\LegalRegister\legalregisterfromMail;
use App\Models\Admin\LegalRegister\LegalRegisterAct;
use App\Models\Admin\LegalRegister\legalRegisterUploads;
use App\Models\Admin\LegalRegister\LegalregisterStatusLog;
use App\Models\Admin\Master\BusinessUnitManagement;

class LegalRegisterController extends Controller
{
    private $line;
    private $type;
    private $users;
    private $location;
    private $legal_car;
    private $status_log;
    private $department;
    private $sublocation;
    private $LegalRegister;
    private $nonconformance;
    private $legalregisterUploads;
    private $sub_location;
    private $business_unit;
    private $legalregisteract;

    public function __construct()
    {

        $this->line = new Line();
        $this->type = new Type();
        $this->users = new User();
        $this->location = new Location();
        $this->department = new Department();
        $this->sublocation = new SubLocation();
        $this->legal_car = new Legalregistercar();
        $this->LegalRegister = new LegalRegister();
        $this->nonconformance = new Nonconformance();
        $this->status_log = new LegalregisterStatusLog();
        $this->legalregisterUploads = new legalRegisterUploads();
        $this->sub_location = new SubLocation();
        $this->business_unit = new BusinessUnitManagement();
        $this->legalregisteract = new LegalRegisterAct();
    }

    public function index(Request $request)
    {

        $id = ($request->id);
        $is_dashboard = decryptId($request->id)  == "dashboard" ? true : false;
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data =  $this->LegalRegister->list();
                    $datatables = Datatables::of($data['data'])
                        ->addIndexColumn()
                        ->addColumn('legal_register_act_id', function ($row) {
                            return getActname($row->legal_register_act_id);
                        })
                        ->addColumn('created_at', function ($row) {
                            return Displaydatetimeformat($row->created_at);
                        })
                        ->addColumn('created_by', function ($row) {
                            return getUsername($row->created_by);
                        })
                        ->addColumn('bu', function ($row) {
                            return getBusinessUnit($row->bu);
                        })
                        ->addColumn('main_bu_id', function ($row) {
                            return getBusinessUnit($row->main_bu_id);
                        })

                        ->addColumn('compliances', function ($row) {
                            return DisplayCompliance($row->compliances);
                        })

                        ->addColumn('location', function ($row) {
                            return getLocationName($row->location_id);
                        })
                        ->addColumn('legal_status', function ($row) {
                            return DisplayLegalregisterStatus($row->legal_status);
                        })
                        ->addColumn('action', function ($row) use ($is_dashboard) {
                            $btn = '';
                            $target_attr = $is_dashboard ? ' target="_blank"' : '';
                            $btn = '<a href="' . admin_url('legal-register/legal-register-form/view/' . encryptId($row->id)) . '"' . $target_attr . ' class="aclassremove" title="View"><i class="fa-solid fa-eye"></i></a>';
                            if (
                                ((CheckUserRole(ROLE_SUPERADMIN)
                                    || $row->created_by == Auth::id()))
                            ) {
                                $btn .= '<a href="' . admin_url('legal-register/legal-register-form/edit/' . encryptId($row->id)) . '"' . $target_attr . ' class="aclassremove" title="Edit"><i class="fa-solid fa-pen-to-square"></i> ';
                            }
                            $btn .= '<a href="' . admin_url('legal-register/legal-register-form/single_pdf/' . encryptId($row->id)) . '"' . $target_attr . ' class="aclassremove" title="PDF"><i class="fa-solid fa-file-pdf"></i> ';

                            if (CheckUserRole(ROLE_SUPERADMIN)) {
                                $btn .= '<a href="javascript:void(0);"  data-id="' . encryptId($row->id) . '"  class="recordDelete" title="' . __('common.delete') . '"><i class="fa-solid fa-trash text-danger" ></i></a> ';
                            }
                            return $btn;
                        })
                        ->rawColumns(['action', 'created_date', 'created_by', 'legal_status'])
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

        $departments = $this->department->getAllDepartment();
        $legal_overall_status = $request->legal_overall_status;
        $form_status = $request->form_status;
        $month = $request->month;
        $chart_type = $request->chart_type;

        $datepickersearch = $request->datepickersearch;
        $enddatepickersearch = $request->enddatepickersearch;
        $bu_id = $request->bu_id;
        $line_id = $request->line_id;
        $act_loc_id = $request->location_id;
        $type_id = $request->type_id;
        $sub_location = $this->sub_location->getAllSubLocations();
        $business_unit = $this->business_unit->getAllBusinessUnit();
        $legal_act_id  = $request->legal_act_bu_id;

        $data = array(

            'departments' => $departments,
            'id' => $id,
            'legal_overall_status' => $legal_overall_status,
            'month' => $month,
            'chart_type' => $chart_type,
            'bu_id' => $bu_id,
            'line_id' => $line_id,
            'act_loc_id' => $act_loc_id,
            'type_id' => $type_id,
            'datepickersearch' => $datepickersearch,
            'enddatepickersearch' => $enddatepickersearch,
            'sub_location' => $sub_location,
            'business_unit' => $business_unit,
            'is_dashboard' => $is_dashboard,
            'form_status' => $form_status,
            'legal_act_id' => $legal_act_id,

        );


        return view('admin.legal_register.legal_form.list', $data);
    }

    public function Add(Request $request)
    {
        try {

            $data = array();
            $id = decryptId($request->id);

            $location = $this->location->getAllLocations();
            $line = $this->line->getAllLine();
            $departments = $this->department->getAllDepartment();
            $nonconformance = $this->nonconformance->getnonconformanceName();
            $business_unit = $this->business_unit->getAllBusinessUnit();
            $bu_id = getBusinessname(Auth::user()->bu_id);

            $data = array(

                'lineData' => $line,
                'departments' => $departments,
                'nonconformance' => $nonconformance,
                'id' => $id,
                'location' => $location,
                'bu_id' => $bu_id,
                'business_unit' => $business_unit,

            );

            return view('admin.legal_register.legal_form.add', $data);
        } catch (Exception $ex) {
            report($ex);
        }
    }

    public function Store(Request $request)
    {

        $id = decryptId($request->legal_register_act_id);
        $legalact = new LegalRegisterAct();
        $legalregisteracts = $legalact->selectActId($id);

        try {
            $rules = [
                'part' => 'required|string',
                'section' => 'required|string',
                'summery_item' => 'required|string',
                'department' => 'required',
                'main_bu_id' => 'required',
                'compliances' => 'required|in:1,2',
                'non_conformance' => 'required_if:compliances,2',
                'remark' => 'required_if:compliances,2',
                'targeted_date' => 'required_if:compliances,2',
                'remarks' => 'required|string',
            ];

            $messages = [
                'part.required' => 'Please enter part.',
                'main_bu_id.required' => 'Please select business id.',
                'section.required' => 'Invalid date format.',
                'summery_item.required' => 'Please enter summery Item.',
                'compliances.in' => 'Invalid compliances value.',
                'non_conformance.required_if' => 'Please select a non conformance.',
                'remark.required_if' => 'Please enter remark.',
                'targeted_date.required_if' => 'Targeted date is required when compliance is No.',
                'targeted_date.date' => 'Invalid date format for targeted date.',
                'remarks.required' => 'Please enter remarks.',
            ];

            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            try {

                $legalregister = $this->LegalRegister->store($legalregisteracts->id);
                $legalregisterUploads = $this->legalregisterUploads->store($legalregister->id);
                $legalregisteract = $this->legalregisteract->statusUpdate($legalregisteracts->id);
                if ($request->compliances == 2 || strtolower($request->compliances) == 'No') {
                    $this->legal_car->store($legalregister->id);
                }

                $legalregisterUploads = $this->legalregisterUploads->find_foreignkey($legalregister->id);

                //notification
                $message = 'Legal Register Form Created';
                $mail_content = getUsername($legalregister->created_by) . ' has Created a Legal Form ' . displaydateformat($legalregister->created_at);

                $subject = 'created by ';
                $assigned_user =  $this->users->getNotificationUsersByRole(ROLE_LEGAL_EVALUATED);
                $emails = $this->users->getEmailUsingId($assigned_user);
                $details = ([
                    'title' => 'Legal Register Form',
                    'action_taken' => $mail_content,
                    'actname' => getActname($legalregister->legal_register_act_id),
                    'message' => $message,
                    'subject' => $subject,
                    'created_by' => getUsername($legalregister->created_by),
                    'action_taken_by' => Auth::id(),
                    'part' => $legalregister->part,
                    'section' => $legalregister->section,
                    'summery' => $legalregister->summery_item,
                    'department' => getApplicationName($legalregister->department),
                    'compliances' => DisplayCompliance($legalregister->compliances),
                    'bu' => getBusinessname($legalregister->bu),
                    'location_id' => getLocationName($legalregister->location_id),
                    'line_id' => getLineNamebyId($legalregister->line_id),
                    'type_id' => getTypeNamebyId($legalregister->type_id),
                    'sub_location_id' => getSubLocationName($legalregister->sub_location_id),
                    'send_department' => getDepartmentName($legalregister->send_to_department),
                    'conformance' => getNonConformanceName($legalregister->non_conformance),
                    'remark' => $legalregister->remark,
                    'remarks' => $legalregister->remarks,
                    'issued_by' => getusername($legalregister->issued_by_id),
                    'issue_date' => displaydateformat($legalregister->issue_date),
                    'trageted_date' => displaydateformat($legalregister->targeted_date),
                    'legalregisterUploads' => $legalregisterUploads,
                    'form_status' => DisplayLegalregisterFormStatus($legalregister->legal_status),
                ]);
                $emails = array_filter($emails);
                if (!empty($emails)) {
                    Mail::to($emails)->queue(new legalregisterfromMail($details));
                }
                $img = ('assets/admin/images/brand-logos/favicon.png');
                $notificationData = array(
                    'notification_type' => LEGAL_REGISTER_NOTIFICATION_TYPE,
                    'module_type' => MODULE_TYPE_LEGAL_REGISTER,
                    'notification_message' => $message,
                    'mobile_notification' => json_encode(array(
                        'module_id' => $id,
                        'title' => $message,
                        'message' => getUsername($legalregister->created_by) . ' has Created a Legal Register ' . displaydateformat($legalregister->created_at),
                        'icon' => $img,
                        'module' => MODULE_TYPE_LEGAL_REGISTER,
                        'style' => 'font-size: 1rem;'
                    )),
                    'web_link' => ('legal-register/legal-register-form/approval/' . encryptId($legalregister->id)),
                    'assigned_user' => array_to_string($assigned_user),
                    'created_by' => Auth::id(),
                );
                notificationSave($notificationData);

                //end notification

                Session::flash('success', 'Your data has been created successfully!');
            } catch (Exception $ex) {
                report($ex);
                Session::flash('error', 'Something went wrong, Please try after sometimes!');
            }
            return redirect(admin_url('legal-register/legal-register-form/list/' . encryptId($id)));
        } catch (Exception $ex) {


            Session::flash('error', 'Something went wrong, Please try after sometimes!');
            return redirect(admin_url('legal-register/legal-register-form/list/' . encryptId($id)));
        }
    }

    public function View(Request $request)
    {
        $is_dashboard = $request->query('is_dashboard', 0);

        try {
            $id = decryptId($request->id);
            $dashboard = encryptId('dashboard');
            if (Auth::check()) {

                $legalregister = $this->LegalRegister->selectOne($id);
                $legalregisterUploads = $this->legalregisterUploads->find_foreignkey($id);
                $status_log = $this->status_log->getStatusLog($id);


                $data = array(
                    'legalregister' => $legalregister,
                    'legalregisterUploads' => $legalregisterUploads,
                    'status_log' => $status_log,
                    'is_dashboard' => $is_dashboard,
                    'dashboard'  => $dashboard,
                );
            }
            return view('admin.legal_register.legal_form.view', $data);
        } catch (Exception $ex) {
            report($ex);
        }
    }

    public function Edit(Request $request)
    {
        try {
            $id = decryptId($request->id);

            $legalregister = $this->LegalRegister->selectOne($id);
            $departments = $this->department->getAllDepartment();
            $nonconformance = $this->nonconformance->getnonconformanceName();
            $legalregisterUploads = $this->legalregisterUploads->find_foreignkey($id);
            $line = $this->line->getAllLine();
            $locations = $this->location->getLocationsData($legalregister->bu);
            $business_unit = $this->business_unit->getAllBusinessUnit();
            $bu_id = getBusinessname(Auth::user()->bu_id);


            $data = array(
                'legalregister' => $legalregister,
                'departments' => $departments,
                'nonconformance' => $nonconformance,
                'legalregisterUploads' => $legalregisterUploads,
                'lineData' => $line,
                'locations' => $locations,
                'business_unit' => $business_unit,
                'bu_id' => $bu_id,

            );
            return view('admin.legal_register.legal_form.edit', $data);
        } catch (Exception $error) {
            report($error->getMessage());
        }
    }

    public function Update(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $legalregisterId = $this->LegalRegister->find($id);

            $rules = [
                'part' => 'required|string',
                'section' => 'required|string',
                'summery_item' => 'required|string',
                'department' => 'required',
                'remarks' => 'required|string',
                'main_bu_id' => 'required',
                // 'compliances' => 'required|in:1,2',
                'non_conformance' => 'required_if:compliances,2',
                'remark' => 'required_if:compliances,2',
                'targeted_date' => 'required_if:compliances,2',
            ];

            $messages = [
                'part.required' => 'Please enter Inspection Date.',
                'section.date' => 'Invalid date format.',
                'summery_item.required' => 'Please enter Inspected By.',
                'department.required' => 'Please select a Department.',
                'remarks.required' => 'Please enter remarks.',
                'main_bu_id.required' => 'Please select a business Unit Name.',
                'compliances.in' => 'Invalid compliances value.',
                'non_conformance.required_if' => 'Please select a non conformance.',
                'remark.required_if' => 'Please enter remark.',
                'targeted_date.required_if' => 'Targeted date is required when compliance is No.',
                'targeted_date.date' => 'Invalid date format for targeted date.',
            ];

            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            $legalregister = $this->LegalRegister->updates($id);
            $legalregisterUploads = $this->legalregisterUploads->updates($id);



            //Update legal act status

            $legalregisteract = $this->legalregisteract->find($legalregisterId->legal_register_act_id);
            $status = $legalregisteract->act_status;
            if ($status == LEGAL_EVALUATED_REJECTED || $status == LEGAL_RECOMMENDED_REJECTED || $status == LEGAL_APPROVER_REJECTED) {
                $reason = 'Edited';
                $this->status_log->updateStatus($legalregisterId->legal_register_act_id, LEGAL_EVALUATED_PENDING, $reason);
            }
            $legalregisteract = $this->legalregisteract->updateLegalRegiserActStatus($legalregisterId->legal_register_act_id);

            $assigned_user =  $this->users->getNotificationUsersByRole(ROLE_LEGAL_EVALUATED);
            $legalregister = $this->LegalRegister->find($id);
            $legalregisterUploads = $this->legalregisterUploads->find_foreignkey($legalregister->id);

            //Car Updates
            if (isset($legalregister->compliances) && $legalregister->compliances == 2) {
                $legal_car = $this->legal_car->updates($legalregister->id);
            }


            //notification

            $message = 'Legal Register Form Updated';
            $mail_content = getUsername($legalregister->created_by) . ' has Upadated a Legal Form ' . displaydateformat($legalregister->created_at);

            $subject = ' Updated by ';
            $assigned_user =  $this->users->getNotificationUsersByRole(ROLE_LEGAL_EVALUATED);
            $emails = $this->users->getEmailUsingId($assigned_user);

            $details = ([

                'title' => 'Legal Register Form',
                'actname' => getActname($legalregister->legal_register_act_id),
                'action_taken' => $mail_content,
                'message' => $message,
                'subject' => $subject,
                'created_by' => getUsername($legalregister->created_by),
                'action_taken_by' => Auth::id(),
                'part' => $legalregister->part,
                'section' => $legalregister->section,
                'summery' => $legalregister->summery_item,
                'department' => getApplicationName($legalregister->department),
                'compliances' => DisplayCompliance($legalregister->compliances),
                'bu' => getBusinessname($legalregister->bu),
                'location_id' => getLocationName($legalregister->location_id),
                'line_id' => getLineNamebyId($legalregister->line_id),
                'type_id' => getTypeNamebyId($legalregister->type_id),
                'sub_location_id' => getSubLocationName($legalregister->sub_location_id),
                'send_department' => getDepartmentName($legalregister->send_to_department),
                'conformance' => getNonConformanceName($legalregister->non_conformance),
                'remark' => $legalregister->remark,
                'remarks' => $legalregister->remarks,
                'issued_by' => getusername($legalregister->issued_by_id),
                'issue_date' => displaydateformat($legalregister->issue_date),
                'trageted_date' => displaydateformat($legalregister->targeted_date),
                'legalregisterUploads' => $legalregisterUploads,
                'form_status' => DisplayLegalregisterFormStatus($legalregister->legal_status),
            ]);
            $emails = array_filter($emails);
            if (!empty($emails)) {
                Mail::to($emails)->queue(new legalregisterfromMail($details));
            }

            $img = ('assets/admin/images/brand-logos/favicon.png');
            $notificationData = array(
                'notification_type' => LEGAL_REGISTER_NOTIFICATION_TYPE,
                'module_type' => MODULE_TYPE_LEGAL_REGISTER,
                'notification_message' => $message,
                'mobile_notification' => json_encode(array(
                    'module_id' => $id,
                    'title' => $message,
                    'message' => getUsername($legalregister->created_by) . ' has Created a Legal Register ' . displaydateformat($legalregister->created_at),
                    'icon' => $img,
                    'module' => MODULE_TYPE_LEGAL_REGISTER,
                    'style' => 'font-size: 1rem;'
                )),
                'web_link' => ('legal-register/legal-register-form/approval/' . encryptId($legalregister->id)),
                'assigned_user' => array_to_string($assigned_user),
                'created_by' => Auth::id(),
            );

            notificationSave($notificationData);

            //end notification

            Session::flash('success', 'Your data has been updated successfully!');
            return redirect(admin_url('legal-register/legal-register-form/list/' . encryptId($legalregisterId->legal_register_act_id)));
        } catch (Exception $ex) {
            report($ex);
            Session::flash('error', 'Something went wrong, Please try after sometimes!');
            return redirect(admin_url('legal-register/legal-register-form/list/' . encryptId($legalregisterId->legal_register_act_id)));
        }
    }

    public function Delete(Request $request)
    {
        try {
            $id = decryptId($request->id);

            $this->LegalRegister->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => 'Legal Register List deleted successfully'], 200);
        } catch (Exception $ex) {

            return response()->json(['status' => 'error', 'msg' => 'Please try after some time'], 406);
        }
    }

    public function ExportExcel(Request $request)
    {

        try {

            $allData = $this->LegalRegister->exportdata();
            if ($allData->isEmpty()) {
                Session::flash('error', 'No data found!');
                return redirect()->back();
            }

            $header = [
                __("common.sno"),
                'Legal Act Auto Id',
                'Act',
                'Business Unit',
                'Part',
                'Section',
                'Compliances',
                'Created By',
                'Status',
                'Created Date',
            ];

            $i = 1;
            foreach ($allData as $data) {

                $export = [];
                $export[] =  $i;
                $export[] =  $data->act_form_auto_id;
                $export[] =  getActname($data->legal_register_act_id);
                $export[] =  getBusinessUnit($data->main_bu_id);
                $export[] =  $data->part;
                $export[] =  $data->section;
                $export[] =  DisplayCompliance($data->compliances);
                $export[] =  getusername($data->created_by);
                $export[] =  strip_tags(DisplayLegalregisterStatus($data->legal_status));
                $export[] =  Displaydateformat($data->created_at);

                $exportData[] = $export;

                $i++;
            }

            $writer = SimpleExcelWriter::streamDownload('Legal Register.xlsx')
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
            $allData = $this->LegalRegister->exportdata();
            if ($allData->isEmpty()) {
                Session::flash('error', 'No data found!');
                return redirect()->back();
            }

            $header = [
                __("common.sno"),
                'Legal Act Auto Id',
                'Act',
                'Business Unit',
                'Part',
                'Section',
                'Compliances',
                'Created By',
                'Created Date',
                'Status',
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => "Legal Register Details",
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

            $view = view('admin.legal_register.legal_form.pdf', $data);
            $html = $view->render();

            $mpdf->WriteHTML($html);

            $filename = "Legal Register.pdf";
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
        }
    }

    public function Approval(Request $request)
    {
        try {
            $id = decryptId($request->id);
            if (Auth::check()) {
                $id = decryptId($request->id);

                $legalregister = $this->LegalRegister->find($id);
                $legalregisterUploads = $this->legalregisterUploads->find_foreignkey($legalregister->id);
                $status_log = $this->status_log->getStatusLog($id);

                $data = array(
                    'legalregister' => $legalregister,
                    'legalregisterUploads' => $legalregisterUploads,
                    'status_log' => $status_log,
                );
            }

            return view('admin.legal_register.legal_form.approval', $data);
        } catch (Exception $ex) {
            report($ex);
        }
    }

    public function evaluation(Request $request)
    {
        try {

            $id = decryptId($request->id);
            $action = $request->input('action');
            $legalregisterId = $this->LegalRegister->find($id);
            $legalregister = $this->LegalRegister->find($id);
            $legalregisterUploads = $this->legalregisterUploads->find_foreignkey($legalregister->id);
            $status_log = $this->status_log->getStatusLog($id);

            $rules = [
                'evaluated_remarks' => 'required',
            ];
            $messages = [
                'evaluated_remarks.required' => 'Please enter Remarks.',
            ];

            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            // First level approver
            if ($action == 'approve') {
                $this->LegalRegister->statusChange(LEGAL_EVALUATED_APPROVED, $id);
                $this->status_log->updateStatus($id, LEGAL_EVALUATED_APPROVED, $request->evaluated_remarks);
                $web_link = ('legal-register/legal-register-form/approval/' . encryptId($legalregister->id));
                $assigned_user = array_to_string($this->users->getNotificationUsersByRole(ROLE_LEGAL_RECOMMENDED));
                $mail_content = getUsername($assigned_user) . ' has Approved a Legal Form ' . displaydateformat($legalregister->created_at);
                $subject = ' Approved by ';
            }

            //First level reject
            elseif ($action == 'reject') {
                $this->LegalRegister->statusChange(LEGAL_EVALUATED_REJECTED, $id);
                $this->status_log->updateStatus($id, LEGAL_EVALUATED_REJECTED, $request->evaluated_remarks);
                $web_link = ('legal-register/legal-register-form/approval/' . encryptId($legalregister->id));
                $assigned_user = $legalregister->created_by;
                $mail_content = getUsername($assigned_user) . ' has Created a Legal Form ' . displaydateformat($legalregister->created_at);
                $subject = ' Rejected by ';
            }

            $legalregisters = $this->LegalRegister->find($id);
            $legalregisterUploads = $this->legalregisterUploads->find_foreignkey($legalregister->id);

            //notification

            $message = 'Legal Evaluated Updated ';
            $emails = $this->users->getEmailUsingId($assigned_user);
            $created_by = ' Evaluated ';
            $details = ([

                'title' => 'Legal Evaluated Updated',
                'actname' => getActname($legalregister->legal_register_act_id),
                'action_taken' => $mail_content,
                'message' => $message,
                'subject' => $subject,
                'created_by' => $created_by,
                'action_taken_by' => Auth::id(),
                'part' => $legalregister->part,
                'section' => $legalregister->section,
                'summery' => $legalregister->summery_item,
                'department' => getApplicationName($legalregister->department),
                'compliances' => DisplayCompliance($legalregister->compliances),
                'bu' => getBusinessname($legalregister->bu),
                'location_id' => getLocationName($legalregister->location_id),
                'line_id' => getLineNamebyId($legalregister->line_id),
                'type_id' => getTypeNamebyId($legalregister->type_id),
                'sub_location_id' => getSubLocationName($legalregister->sub_location_id),
                'send_department' => getDepartmentName($legalregister->send_to_department),
                'conformance' => getNonConformanceName($legalregister->non_conformance),
                'remark' => $legalregister->remark,
                'remarks' => $legalregister->remarks,
                'issued_by' => getusername($legalregister->issued_by_id),
                'issue_date' => displaydateformat($legalregister->issue_date),
                'trageted_date' => displaydateformat($legalregister->targeted_date),
                'legalregisterUploads' => $legalregisterUploads,
                'form_status' => DisplayLegalregisterFormStatus($legalregisters->legal_status),
                'web_link' => $web_link,
                'evaluated_remarks' => $legalregister->evaluated_remarks,

            ]);
            $emails = array_filter($emails);
            if (!empty($emails)) {
                Mail::to($emails)->queue(new legalregisterfromMail($details));
            }

            $img = ('assets/admin/images/brand-logos/favicon.png');
            $notificationData = array(
                'notification_type' => LEGAL_REGISTER_NOTIFICATION_TYPE,
                'module_type' => MODULE_TYPE_LEGAL_REGISTER,
                'notification_message' => $message,
                'mobile_notification' => json_encode(array(
                    'module_id' => $id,
                    'title' => $message,
                    'message' => getUsername($legalregister->created_by) . ' has Evaluated Updated a Legal  Form ' . displaydateformat($legalregister->created_at),
                    'icon' => $img,
                    'module' => MODULE_TYPE_LEGAL_REGISTER,
                    'style' => 'font-size: 1rem;'
                )),
                'web_link' => $web_link,
                'assigned_user' => $assigned_user,
                'created_by' => Auth::id(),
            );

            notificationSave($notificationData);

            //end notification
            Session::flash('success', 'Evaluated Approval Action successfully done!');
            return redirect(admin_url('legal-register/legal-register-form/list/' . encryptId($legalregisterId->legal_register_act_id)));
        } catch (Exception $ex) {
            report($ex);
            Session::flash('error', 'Something went wrong, Please try after sometimes!');
            return redirect(admin_url('legal-register/legal-register-form/list/' . encryptId($legalregisterId->legal_register_act_id)));
        }
    }

    public function recommended(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $action = $request->input('action');
            $legalregisterId = $this->LegalRegister->find($id);
            $legalregister = $this->LegalRegister->find($id);
            $legalregisterUploads = $this->legalregisterUploads->find_foreignkey($legalregister->id);
            $status_log = $this->status_log->getStatusLog($id);

            $rules = [
                'recommended_remarks' => 'required',
            ];

            $messages = [
                'recommended_remarks.required' => 'Please enter Remarks.',
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            // recommended Approve
            if ($action == 'approve') {
                $this->LegalRegister->statusChange(LEGAL_RECOMMENDED_APPROVED, $id);
                $this->status_log->updateStatus($id, LEGAL_RECOMMENDED_APPROVED, $request->recommended_remarks);
                $web_link = ('legal-register/legal-register-form/approval/' . encryptId($legalregister->id));
                $assigned_user = array_to_string($this->users->getNotificationUsersByRole(ROLE_LEGAL_APPROVER_COO));
                $mail_content = getUsername($assigned_user) . ' has Approved a Legal Form ' . displaydateformat($legalregister->created_at);
                $subject = ' Approved by ';
            }
            // recommended Reject
            elseif ($action == 'reject') {
                $this->LegalRegister->statusChange(LEGAL_RECOMMENDED_REJECTED, $id);
                $this->status_log->updateStatus($id, LEGAL_RECOMMENDED_REJECTED, $request->recommended_remarks);
                $web_link = ('legal-register/legal-register-form/approval/' . encryptId($legalregister->id));
                $assigned_user = $legalregister->created_by;
                $mail_content = getUsername($assigned_user) . ' has Rejected a Legal Form ' . displaydateformat($legalregister->created_at);
                $subject = ' Rejected by ';
            }

            $legalregisters = $this->LegalRegister->find($id);
            $legalregisterUploads = $this->legalregisterUploads->find_foreignkey($legalregister->id);

            //notification

            $message = 'Legal Recommended Updated ';
            $created_by = ' Recommended ';
            $emails = $this->users->getEmailUsingId($assigned_user);

            $details = ([

                'title' => 'Legal Recommended Updated',
                'actname' => getActname($legalregister->legal_register_act_id),
                'action_taken' => $mail_content,
                'message' => $message,
                'subject' => $subject,
                'created_by' => $created_by,
                'action_taken_by' => Auth::id(),
                'part' => $legalregister->part,
                'section' => $legalregister->section,
                'summery' => $legalregister->summery_item,
                'department' => getApplicationName($legalregister->department),
                'compliances' => DisplayCompliance($legalregister->compliances),
                'bu' => getBusinessname($legalregister->bu),
                'location_id' => getLocationName($legalregister->location_id),
                'line_id' => getLineNamebyId($legalregister->line_id),
                'type_id' => getTypeNamebyId($legalregister->type_id),
                'sub_location_id' => getSubLocationName($legalregister->sub_location_id),
                'send_department' => getDepartmentName($legalregister->send_to_department),
                'conformance' => getNonConformanceName($legalregister->non_conformance),
                'remark' => $legalregister->remark,
                'remarks' => $legalregister->remarks,
                'issued_by' => getusername($legalregister->issued_by_id),
                'issue_date' => displaydateformat($legalregister->issue_date),
                'trageted_date' => displaydateformat($legalregister->targeted_date),
                'legalregisterUploads' => $legalregisterUploads,
                'form_status' => DisplayLegalregisterFormStatus($legalregisters->legal_status),
                'web_link' => $web_link,
                'evaluated_remarks' => $legalregister->evaluated_remarks,
                'recommended_remarks' => $legalregister->recommended_remarks,
            ]);
            $emails = array_filter($emails);
            if (!empty($emails)) {
                Mail::to($emails)->queue(new legalregisterfromMail($details));
            }

            $img = ('assets/admin/images/brand-logos/favicon.png');
            $notificationData = array(
                'notification_type' => LEGAL_REGISTER_NOTIFICATION_TYPE,
                'module_type' => MODULE_TYPE_LEGAL_REGISTER,
                'notification_message' => $message,
                'mobile_notification' => json_encode(array(
                    'module_id' => $id,
                    'title' => $message,
                    'message' => getUsername($legalregister->created_by) . ' has recommended Update a Legal  Form ' . displaydateformat($legalregister->created_at),
                    'icon' => $img,
                    'module' => MODULE_TYPE_LEGAL_REGISTER,
                    'style' => 'font-size: 1rem;'
                )),
                'web_link' => $web_link,
                'assigned_user' => $assigned_user,
                'created_by' => Auth::id(),
            );

            notificationSave($notificationData);

            //end notification

            Session::flash('success', 'recommended Approval Action successfully done!');
            return redirect(admin_url('legal-register/legal-register-form/list/' . encryptId($legalregisterId->legal_register_act_id)));
        } catch (Exception $ex) {
            report($ex);
            Session::flash('error', 'Something went wrong, Please try after sometimes!');
            return redirect(admin_url('legal-register/legal-register-form/list/' . encryptId($legalregisterId->legal_register_act_id)));
        }
    }

    public function finalApproval(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $action = $request->input('action');
            $legalregisterId = $this->LegalRegister->find($id);
            $legalregister = $this->LegalRegister->find($id);
            $legalregisterUploads = $this->legalregisterUploads->find_foreignkey($legalregister->id);
            $status_log = $this->status_log->getStatusLog($id);
            $rules = [
                'approval_remarks' => 'required',
            ];

            $messages = [
                'approval_remarks.required' => 'Please enter Remarks.',
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            // final Approve
            if ($action == 'approve') {
                $this->LegalRegister->statusChange(LEGAL_APPROVER_APPROVED, $id);
                $this->status_log->updateStatus($id, LEGAL_APPROVER_APPROVED, $request->approval_remarks);
                $web_link = ('legal-register/legal-register-form/approval/' . encryptId($legalregister->id));
                $assigned_user = $legalregister->created_by;
                $mail_content = getUsername($assigned_user) . ' has Approved a Legal Form ' . displaydateformat($legalregister->created_at);
                $subject = ' Approved by ';
            }
            // final Reject
            elseif ($action == 'reject') {
                $this->LegalRegister->statusChange(LEGAL_APPROVER_REJECTED, $id);
                $this->status_log->updateStatus($id, LEGAL_APPROVER_REJECTED, $request->approval_remarks);
                $web_link = ('legal-register/legal-register-form/approval/' . encryptId($legalregister->id));
                $assigned_user = $legalregister->created_by;
                $mail_content = getUsername($assigned_user) . ' has Rejected a Legal Form ' . displaydateformat($legalregister->created_at);
                $subject = ' Rejected by ';
            }
            $legalregisters = $this->LegalRegister->find($id);
            $legalregisterUploads = $this->legalregisterUploads->find_foreignkey($legalregister->id);

            //notification

            $message = 'Legal Register Form ';
            $created_by = ' Approver ';
            $emails = $this->users->getEmailUsingId($assigned_user);

            $details = ([

                'title' => 'Legal Register Form',
                'actname' => getActname($legalregister->legal_register_act_id),
                'action_taken' => $mail_content,
                'message' => $message,
                'subject' => $subject,
                'created_by' => $created_by,
                'action_taken_by' => Auth::id(),
                'part' => $legalregister->part,
                'section' => $legalregister->section,
                'summery' => $legalregister->summery_item,
                'department' => getApplicationName($legalregister->department),
                'compliances' => DisplayCompliance($legalregister->compliances),
                'bu' => getBusinessname($legalregister->bu),
                'location_id' => getLocationName($legalregister->location_id),
                'line_id' => getLineNamebyId($legalregister->line_id),
                'type_id' => getTypeNamebyId($legalregister->type_id),
                'sub_location_id' => getSubLocationName($legalregister->sub_location_id),
                'send_department' => getDepartmentName($legalregister->send_to_department),
                'conformance' => getNonConformanceName($legalregister->non_conformance),
                'remark' => $legalregister->remark,
                'remarks' => $legalregister->remarks,
                'issued_by' => getusername($legalregister->issued_by_id),
                'issue_date' => displaydateformat($legalregister->issue_date),
                'trageted_date' => displaydateformat($legalregister->targeted_date),
                'legalregisterUploads' => $legalregisterUploads,
                'form_status' => DisplayLegalregisterFormStatus($legalregisters->legal_status),
                'web_link' => $web_link,
                'evaluated_remarks' => $legalregister->evaluated_remarks,
                'recommended_remarks' => $legalregister->recommended_remarks,
                'approval_remarks' => $legalregister->approval_remarks,

            ]);

            $emails = array_filter($emails);
            if (!empty($emails)) {
                Mail::to($emails)->queue(new legalregisterfromMail($details));
            }

            $img = ('assets/admin/images/brand-logos/favicon.png');
            $notificationData = array(
                'notification_type' => LEGAL_REGISTER_NOTIFICATION_TYPE,
                'module_type' => MODULE_TYPE_LEGAL_REGISTER,
                'notification_message' => $message,
                'mobile_notification' => json_encode(array(
                    'module_id' => $id,
                    'title' => $message,
                    'message' => getUsername($legalregister->created_by) . ' has COO Update a Legal  Form ' . displaydateformat($legalregister->created_at),
                    'icon' => $img,
                    'module' => MODULE_TYPE_LEGAL_REGISTER,
                    'style' => 'font-size: 1rem;'
                )),
                'web_link' => $web_link,
                'assigned_user' => $assigned_user,
                'created_by' => Auth::id(),
            );

            notificationSave($notificationData);

            //end notification

            Session::flash('success', 'Final Approval Action successfully done!');
            return redirect(admin_url('legal-register/legal-register-form/list/' . encryptId($legalregisterId->legal_register_act_id)));
        } catch (Exception $ex) {
            report($ex);
            Session::flash('error', 'Something went wrong, Please try after sometimes!');
            return redirect(admin_url('legal-register/legal-register-form/list/' . encryptId($legalregisterId->legal_register_act_id)));
        }
    }

    public function getLocation(Request $request)
    {
        $locations = $this->location->getLocationData($request->bu_id);
        return response()->json([
            'locations' => $locations
        ]);
    }

    public function getMainLocation(Request $request)
    {
        $Mainlocations = $this->location->getLocationData($request->main_bu_id);
        return response()->json([
            'Mainlocations' => $Mainlocations
        ]);
    }


    public function getTypeByLineId(Request $request, $lineId)
    {
        $lind_id = $this->type->getTypeLists(decryptId($lineId));

        $line_data = collect($lind_id)->map(function ($item) {
            return [
                'id' => encryptId($item['id']),
                'name' => $item['name']
            ];
        });

        return response()->json($line_data);
    }

    public function getLocationByType(Request $request, $type_id)
    {
        $locationName = $this->sublocation->getSubLocationList(null, decryptId($type_id));
        return response()->json($locationName);
    }

    public function single_pdf(Request $request)
    {
        try {
            $id = decryptId($request->id);

            $legalregister = $this->LegalRegister->find($id);
            $legalregisterUploads = $this->legalregisterUploads->find_foreignkey($legalregister->id);


            $data = array(
                'legalregister' => $legalregister,
                'legalregisterUploads' => $legalregisterUploads,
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

            $view = view('admin.legal_register.legal_form.single_pdf', $data);
            $html = $view->render();

            $mpdf->WriteHTML($html);

            $filename = "LegalregisterList.pdf";
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {

            report($ex);
        }
    }
}
