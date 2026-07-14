<?php

namespace App\Http\Controllers\Emergency;

use App\Http\Controllers\Controller;
use App\Mail\Emergency\EmergencyStoreAndUpdateEmail;
use App\Mail\Project\ProjectTaskAssEmail;
use App\Models\Admin\EmployeeManagement\Employee;
use App\Models\Admin\Master\Company;
use App\Models\Admin\Master\Location;
use App\Models\Admin\Master\Unit;
use App\Models\Emergency\Emergency_Alert_Model;
use App\Models\Emergency\Masters\Emer_Typdisaster_Master;
use App\Models\Emergency\Masters\Emer_Pro_Equ_Master;
use App\Models\Emergency\Masters\Emer_Steps_Using_Equ;
use App\Models\Emergency\Masters\Emer_Procedure_to_Follow;
use App\Models\Emergency\Masters\Emer_Contact_Master;
use DataTables;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Spatie\SimpleExcel\SimpleExcelWriter;

class Emergency_Alert_Controller extends Controller
{
    private $emergency_alert;
    private $location;
    private $unit;
    private $employee;
    private $company;
    private $typ_disaster;
    private $protective_equipment;
    private $equipment_steps;
    private $disaster_procedures;
    private $emgcy_contact;


    public function __construct()
    {

        $this->emergency_alert = new Emergency_Alert_Model();
        $this->unit = new Unit();
        $this->location = new Location();
        $this->employee = new Employee();
        $this->company = new Company();
        $this->typ_disaster = new Emer_Typdisaster_Master;
        $this->protective_equipment = new Emer_Pro_Equ_Master;
        $this->equipment_steps = new Emer_Steps_Using_Equ;
        $this->disaster_procedures = new Emer_Procedure_to_Follow;
        $this->emgcy_contact = new Emer_Contact_Master;
    }
    public function index(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $user = Auth::user();
                    $data = $this->emergency_alert->list();
                    $datatables = Datatables::of($data['data'])
                        ->addIndexColumn()
                        ->addColumn('created_date_time', function ($row) {
                            return Displaydateformat($row->created_date_time);
                        })
                        ->addColumn('action', function ($row) use ($user) {
                            $btn = '';
                            $currentDate = date("Y-m-d");
                            $user_role = $user->role;
                            $empId = $user->id;
                            // $user_type = $user->role;
                            if (CheckUserPermission('edit')) {
                                $btn .= '<a href="' . admin_url('emergency/alert/edit/' . encryptId($row->emgcy_alert_id)) . '" class=" " title="' . __('common.edit') . '"><i class="fa-solid fa-pen-to-square text-info"></i> ';
                            }
                            if (CheckUserPermission('view')) {
                                $btn .= ' <a href="' . admin_url('emergency/alert/view/' . encryptId($row->emgcy_alert_id)) . '" class="" title="' . __('common.view') . '">
                                <i class="fa-solid fa-eye"></i>
                                </a>';
                            }
                            // if (CheckUserPermission('pdf')) {
                            $btn .= '<a href="' . admin_url('emergency/alert/pdf/' . encryptId($row->emgcy_alert_id)) . '" title="' . __('common.pdf') . '"><i class="fas fa-file-pdf text-info"></i> ';
                            // }

                            if (($user_role == ROLE_SUPERADMIN || $user_role == ROLE_ADMIN) && CheckUserPermission('delete')) {
                                $btn .= '<a href="javascript:void(0);"  data-id="' . encryptId($row->emgcy_alert_id) .  '" class="recordDelete1" title="' . __('common.delete') . '"><i class="fa-solid fa-trash text-danger" ></i></i></a> ';
                            }

                            return $btn;
                        })
                        ->rawColumns(['action', 'created_date_time'])
                        ->setFilteredRecords($data['total_records'])
                        ->setTotalRecords($data['total_records'])
                        ->skipPaging()
                        ->make(true);

                    return $datatables;
                } catch (Exception $ex) {
                    dd($ex);
                    return response()->json([
                        'status' => 'error',
                        'msg' => __('common.tryafter')
                    ], 406);
                }
            }
            $companyList  = $this->company->select('id', 'company_name')->where('status', '1')->get();
            $locationList  = $this->location->select('id', 'location_name')->where('status', '1')->get();
            $unitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
            $typ_disaster  = $this->typ_disaster->select('id', 'typeof_disasters')->where('status', '1')->get();
            $data = array(
                'companyList' => $companyList,
                'locationList' => $locationList,
                'unitList' => $unitList,
                'typ_disaster' =>  $typ_disaster,
                'company' => $request->get('company'),
                'unit' => $request->get('unit'),
                'location' => $request->get('location'),
                'department' => $request->get('department'),
                'start_date' => $request->get('start_date'),
                'end_date' => $request->get('end_date'),
                'dashboard_month' => $request->get('dashboard_month'),
                'disaster_type' => $request->get('disaster_type'),
                'delete_url' => admin_url('emergency/alert/delete'),

            );
            return view('emergency.alert.list', $data);
        }
    }


    public function Add()
    {
        try {
            $companyList  = $this->company->select('id', 'company_name')->where('status', '1')->get();
            $unitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
            $currentDateTime = Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');
            $user_id = Auth::id();
            $user = Auth::user();
            $user_type = $user->designation_id;
            $username = getUserRoleName($user_id);
            $Designation = getUserdesignation($user_type);
            $typ_disaster  = $this->typ_disaster->select('id', 'typeof_disasters')->where('status', '1')->get();
            $data = array(
                'companyList' => $companyList,
                'unitList' => $unitList,
                'user' => $user,
                'username' => $username,
                'currentDateTime' => $currentDateTime,
                'Designation' => $Designation,
                'user_id' => $user_id,
                'typ_disaster' => $typ_disaster,
            );
            return view('emergency.alert.add', $data);
        } catch (Exception $ex) {
            report($ex);
            dd($ex);
        }
    }
    public function getMultEmp(Request $request)
    {
        $encryptedIds = $request->empIds;
        $result = getEmployees($encryptedIds);
        return response()->json([
            'result' => $result
        ]);
    }

    public function Store(Request $request)
    {
        try {
            $rules = [
                'cont_company' => 'required',
                'cont_unit' => 'required',
                'cont_location' => 'required',
                'cont_dept' => 'required',
                'disaster' => 'required',
                'description' => 'required',
            ];

            $messages = [
                'cont_company.required' => "{{ __('administration.compname_req') }}",
                'cont_unit.required' => "{{ __('administration.unitname_req') }}",
                'cont_location.required' => "{{ __('administration.location_name_req') }}",
                'cont_dept.required' => "{{ __('administration.department_name_req') }}",
                'disaster.required' => "{{ __('emergency.dis_typ_req') }}",
                'description.required' => "{{ __('administration.description_req') }}",

            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $emergency = $this->emergency_alert->store();

                $details = [
                    'emgcy_alert_id' => $emergency['emgcy_alert_id'],
                    'alert_unique_id' => $emergency['alert_unique_id'],
                    'reporter_id' => $emergency['reporter_id'],
                    'reporter_designation_id' => $emergency['reporter_designation_id'],
                    'created_date_time' => $emergency['created_date_time'],
                    'company_id' => $emergency['company_id'],
                    'unit_id' => $emergency['unit_id'],
                    'location_id' => $emergency['location_id'],
                    'department_id' => $emergency['department_id'],
                    'disaster_type_id' => $emergency['disaster_type_id'],
                    'department_group' => $emergency['department_groups'],
                    'employess' => $emergency['employess'],
                    'UpdateorCreate' => 1,
                ];
                // $reporter = (array) $emergency['reporter_id'];
                $emplist  = is_array($emergency['employess'])
                    ? $emergency['employess']
                    : explode(',', $emergency['employess']); // convert string to array if CSV
                $assignedUsers = array_unique(array_merge($emplist));
                $officer_email = getUseremail($assignedUsers);
                if (!is_array($officer_email)) {
                    $officer_email = explode(',', $officer_email);
                }
                $officer_email = array_unique(array_map('trim', $officer_email));
                Mail::to($officer_email)->queue(
                    new EmergencyStoreAndUpdateEmail($details)
                );
                $notfid = $emergency['emgcy_alert_id'];
                $message = __('emergency.emg_notf_cre_message');
                $img = asset('assets/images/notifcation.png');
                $notificationData = array(
                    'notification_type' => 1,
                    'module_type' => 14,
                    'notification_message' => $message,
                    'mobile_notification' => json_encode(value: array(
                        'title' => $message,
                        'message' => __('emergency.emg_created_by', [
                            'user' => getUsername($emergency['reporter_id']),
                            'date' => displaydateformat($emergency['created_at']),
                            'datetime' => Displaydatetimeformat($emergency['created_date_time']),
                        ]),
                        'icon' => $img,
                        'module' => 14,
                        'style' => 'font-size: 1rem;'
                    )),
                    'web_link' => admin_url('emergency/alert/view/' . encryptId($notfid)),
                    'assigned_user' => implode(',', $assignedUsers),
                    'created_by' => Auth::id(),
                );
                notificationSave($notificationData);
                Session::flash('success', __('common.updated_success_msg'));
            } catch (Exception $ex) {
                dd($ex);
                report($ex);
                Session::flash('error', __('common.something_went_wrong'));
            }
            return redirect(admin_url('emergency/alert'));
        } catch (Exception $ex) {
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('emergency/alert'));
        }
    }

    public function edit(Request $request, $emgcy_alert_id)
    {
        try {

            $user_id = Auth::id();
            $user = Auth::user();
            $user_type = $user->designation_id;
            $username = getUserRoleName($user_id);
            $Designation = getUserdesignation($user_type);
            $action = $request->query('action');
            $id = decryptId($emgcy_alert_id);
            $EmergencyData = $this->emergency_alert->find($id);
            $selectedcompany = $EmergencyData->company_id;
            $selectedplant = $EmergencyData->unit_id;
            $selectedLocation = $EmergencyData->location_id;
            $selecteddepartment = $EmergencyData->department_id;
            $selectedEmployee = explode(',', $EmergencyData->employess);
            $selectedDepartment = explode(',', $EmergencyData->department_groups);
            $decryptedDepartments = array_map('encryptId', $selectedDepartment);
            $companyList  = $this->company->select('id', 'company_name')->where('status', '1')->get();
            $unitList = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
            $currentDateTime = Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');
            $user_id = Auth::id();
            $user = Auth::user();
            $username = getUserRoleName($user_id);
            $Designation = getUserdesignation($user_id);
            $currentDateTime = Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');
            $typ_disaster  = $this->typ_disaster->select('id', 'typeof_disasters')->where('status', '1')->get();
            $data = [
                'companyList' => $companyList,
                'unitList' => $unitList,
                'username' => $username,
                'user_id' => $user_id,
                'user' => $user,
                'currentDateTime' => $currentDateTime,
                'selectedplant' => $selectedplant,
                'EmergencyData' => $EmergencyData,
                'Designation' => $Designation,
                'selectedcompany' => $selectedcompany,
                'selectedlocation' => $selectedLocation,
                'selecteddepartment' => $selecteddepartment,
                'selectedEmployee' => $selectedEmployee,
                'decryptedDepartments' => $decryptedDepartments,
                'typ_disaster' => $typ_disaster,
                'action' => $action,
            ];

            return view('emergency.alert.edit', $data);
        } catch (Exception $error) {
            dd($error);
            report($error->getMessage());
        }
    }



    public function update(Request $request)
    {
        try {
            $rules = [
                'cont_company' => 'required',
                'cont_unit' => 'required',
                'cont_location' => 'required',
                'cont_dept' => 'required',
                'disaster' => 'required',
                'description' => 'required',
            ];

            $messages = [
                'cont_company.required' => "{{ __('administration.compname_req') }}",
                'cont_unit.required' => "{{ __('administration.unitname_req') }}",
                'cont_location.required' => "{{ __('administration.location_name_req') }}",
                'cont_dept.required' => "{{ __('administration.department_name_req') }}",
                'disaster.required' => "{{ __('emergency.dis_typ_req') }}",
                'description.required' => "{{ __('administration.description_req') }}",

            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            $project = $this->emergency_alert->updates();
            $emergency = $project->toArray();
            $details = [
                'emgcy_alert_id' => $emergency['emgcy_alert_id'],
                'alert_unique_id' => $emergency['alert_unique_id'],
                'reporter_id' => $emergency['reporter_id'],
                'reporter_designation_id' => $emergency['reporter_designation_id'],
                'created_date_time' => $emergency['created_date_time'],
                'company_id' => $emergency['company_id'],
                'unit_id' => $emergency['unit_id'],
                'location_id' => $emergency['location_id'],
                'department_id' => $emergency['department_id'],
                'disaster_type_id' => $emergency['disaster_type_id'],
                'department_group' => $emergency['department_groups'],
                'employess' => $emergency['employess'],
                'UpdateorCreate' => 1,
            ];
            // $reporter = (array) $emergency['reporter_id'];
            $emplist  = is_array($emergency['employess'])
                ? $emergency['employess']
                : explode(',', $emergency['employess']); // convert string to array if CSV
            $assignedUsers = array_unique(array_merge($emplist));
            $officer_email = getUseremail($assignedUsers);
            if (!is_array($officer_email)) {
                $officer_email = explode(',', $officer_email);
            }
            $officer_email = array_unique(array_map('trim', $officer_email));
            Mail::to($officer_email)->queue(
                new EmergencyStoreAndUpdateEmail($details)
            );
            $notfid = $emergency['emgcy_alert_id'];
            $message = __('emergency.emg_notf_update_message');
            $img = asset('assets/images/notifcation.png');
            $notificationData = array(
                'notification_type' => 1,
                'module_type' => 14,
                'notification_message' => $message,
                'mobile_notification' => json_encode(value: array(
                    'title' => $message,
                    'message' => __('emergency.emg_updated_by', [
                        'user' => getUsername($emergency['updated_by']),
                        'date' => displaydateformat($emergency['updated_at']),
                        'datetime' => Displaydatetimeformat($emergency['created_date_time']),
                    ]),
                    'icon' => $img,
                    'module' => 7,
                    'style' => 'font-size: 1rem;'
                )),
                'web_link' => admin_url('emergency/alert/view/' . encryptId($notfid)),
                'assigned_user' => implode(',', $assignedUsers),
                'created_by' => Auth::id(),
            );
            notificationSave($notificationData);
            Session::flash('success', __('common.updated_success_msg'));
            return redirect(admin_url('emergency/alert'));
        } catch (Exception $ex) {
            report($ex);
            dd($ex);
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('emergency/alert'));
        }
    }

    public function view($emgcy_alert_id)
    {
        $id = decryptId($emgcy_alert_id);
        $EmergencyData = $this->emergency_alert->find($id);
        $equipment = $this->protective_equipment->getEqumentsDisasterBased($EmergencyData->disaster_type_id);
        $equipmentIds = $equipment->pluck('id')->toArray();
        $equipmentUsage = $this->equipment_steps->getEqumentsUsages($equipmentIds);
        $procedures = $this->disaster_procedures->getprocedures($EmergencyData->disaster_type_id);
        $contacts = $this->emgcy_contact->getcontacts($EmergencyData->disaster_type_id);
        $data = [
            'EmergencyData' => $EmergencyData,
            'equipmentUsage' => $equipmentUsage,
            'procedures' => $procedures,
            'contacts' => $contacts,

        ];
        return view('emergency.alert.view', $data);
    }

     public function pdf($emgcy_alert_id)
    {
        try {
            $id = decryptId($emgcy_alert_id);
            $EmergencyData = $this->emergency_alert->find($id);
            $equipment = $this->protective_equipment->getEqumentsDisasterBased($EmergencyData->disaster_type_id);
            $equipmentIds = $equipment->pluck('id')->toArray();
            $equipmentUsage = $this->equipment_steps->getEqumentsUsages($equipmentIds);
            $procedures = $this->disaster_procedures->getprocedures($EmergencyData->disaster_type_id);
            $contacts = $this->emgcy_contact->getcontacts($EmergencyData->disaster_type_id);
            $data = [
                'EmergencyData' => $EmergencyData,
                'equipmentUsage' => $equipmentUsage,
                'procedures' => $procedures,
                'contacts' => $contacts,
                'pagetitle' => __('emergency.emg_alert')
            ];
            $property = [
                'tempDir' => public_path('pdf/temp/'),
                'mode' => 'utf-8',
                'format' => 'A4',
                'default_font' => 'dejavusans',
                'directionality' => app()->getLocale() == 'ar' ? 'rtl' : 'ltr'
            ];
            $mpdf = new \Mpdf\Mpdf($property);
            $mpdf->setAutoTopMargin = 'stretch';
            $view = view('emergency.alert.pdf', $data);
            $html = $view->render();
            $mpdf->autoScriptToLang = true;
            $mpdf->autoLangToFont = true;
            $mpdf->WriteHTML($html);
            $filename = __('emergency.emg_pdf_act_file_name');
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
            dd($ex);
        }
    }
    public function getEmployee(Request $request)
    {
        $plantId = $request->companyId;
        $employeeList = $this->employee
            ->select('emp_id', 'emp_name')
            ->where('unit', decryptId($plantId))
            ->where('trash', 'NO')
            ->get();
        return response()->json($employeeList);
    }

    public function getDisasterDetails(Request $request)
    {
        $disasterId = decryptId($request->disaster_id);
        $equipment = $this->protective_equipment->getEqumentsDisasterBased($disasterId);
        $equipmentIds = $equipment->pluck('id')->toArray();
        $equipmentUsage = $this->equipment_steps->getEqumentsUsages($equipmentIds);
        $procedures = $this->disaster_procedures->getprocedures($disasterId);
        $contacts = $this->emgcy_contact->getcontacts($disasterId);

        return response()->json([
            'equipment' => $equipment,
            'equipmentUsage' => $equipmentUsage,
            'procedures' => $procedures,
            'contacts' => $contacts
        ]);
    }

   public function emergency_exportPdf(Request $request)
    {
        try {
            $allData = $this->emergency_alert->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __('emergency.emg_alert_id'),
                __('emergency.disater_typ'),
                __('common.company_name'),
                __('common.loc_name'),
                __('common.unit_name'),
                __('common.dept_name'),
                __('common.created_date'),
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => __('emergency.emg_alert'),
            );
            $property = [
                'tempDir' => public_path('pdf/temp/'),
                'mode' => 'utf-8',
                'format' => 'A4',
                'default_font' => 'dejavusans',
                'directionality' => app()->getLocale() == 'ar' ? 'rtl' : 'ltr'
            ];
            $mpdf = new \Mpdf\Mpdf($property);
            $mpdf->setAutoTopMargin = 'stretch';
            $mpdf->SetWatermarkText("NEOEHS", 0.2, 45);
            $mpdf->showWatermarkText = true;
            $view = view('emergency.alert.export_pdf', $data);
            $html = $view->render();
            $mpdf->autoScriptToLang = true;
            $mpdf->autoLangToFont = true;
            $mpdf->WriteHTML($html);
            $filename = __('emergency.emg_pdf_file_name');
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
        }
    }

    public function emergency_ExportExcel(Request $request)
    {
        try {
            $allData = $this->emergency_alert->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __('emergency.emg_alert_id'),
                __('emergency.disater_typ'),
                __('common.company_name'),
                __('common.loc_name'),
                __('common.unit_name'),
                __('common.dept_name'),
                __('common.created_date'),
            ];
            if (app()->getLocale() == 'ar') {
                $header = array_reverse($header);
            }
            $exportData = [];
            $i = 1;
            foreach ($allData as $data) {
                $export = [];
                $export[] =  $i;
                $export[] =  $data->alert_unique_id ?: '-';
                $export[] =  $data->typeof_disasters ?: '-';
                $export[] =  $data->company_name ?: '-';
                $export[] =  $data->location_name ?: '-';
                $export[] =  $data->unit_name ?: '-';
                $export[] =  $data->department_name ?: '-';
                $export[] = Displaydateformat($data->created_date_time);
                if (app()->getLocale() == 'ar') {
                    $export = array_reverse($export);
                }
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload(__('emergency.emg_excel_file_name') . '.xlsx')
                ->addHeader($header)
                ->addRows(
                    $exportData
                );
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
        }
    }


    public function emergency_delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->emergency_alert->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => __('emergency.emg_alert_delete')], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => __('common.tryafter')], 406);
        }
    }
}
