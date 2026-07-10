<?php

namespace App\Http\Controllers\Project_Management;

use Illuminate\Support\Facades\Session;
use DataTables;

use App\Models\Admin\Master\Unit;
use App\Models\Admin\Master\Location;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Spatie\SimpleExcel\SimpleExcelWriter;
use App\Models\Admin\EmployeeManagement\Employee;
use App\Models\Admin\Master\Company;
use App\Models\Admin\Master\Department;
use App\Models\Project_Management\Project_Employee_model;
use App\Models\Project_Management\Project_Model;
use App\Models\Project_Management\Project_Task_Model;
use App\Models\Project_Management\Project_Status_Model;
use App\Models\Admin\Master\Project;

use Illuminate\Support\Facades\DB;
use Exception;
use Illuminate\Support\Facades\Mail;
use App\Mail\Project\ProjectStoreAndUpdateEmail;
use App\Mail\Project\ProjectTaskAssEmail;

class Project_Controller extends Controller
{
    private $project;
    private $location;
    private $unit;
    private $department;
    private $employee;
    private $project_employee;
    private $task_project;
    private $pro_status;
    private $company;
    private $Project_MAS;


    public function __construct()
    {

        $this->project = new Project_Model();
        $this->task_project = new Project_Task_Model();
        $this->unit = new Unit();
        $this->department = new Department();
        $this->location = new Location();
        $this->employee = new Employee();
        $this->project_employee = new Project_Employee_model();
        $this->pro_status = new Project_Status_Model();
        $this->company = new Company();
        $this->Project_MAS = new Project();
    }
    public function index(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $user = Auth::user();
                    $data = $this->project->list();
                    $datatables = Datatables::of($data['data'])
                        ->addIndexColumn()
                        ->addColumn('sdate', function ($row) {
                            return Displaydateformat($row->sdate);
                        })
                        ->addColumn('edate', function ($row) {
                            return Displaydateformat($row->edate);
                        })
                        ->addColumn('action', function ($row) use ($user) {
                            $btn = '';
                            $currentDate = date("Y-m-d");
                            $theoryStart = $row->sdate;
                            $theoryEnd = $row->edate;
                            $attendanceStatus = $row->attendance_status ?? null;
                            $empListArray = explode(',', $row->team_members);
                            $user_role = $user->role;
                            $empId = $user->id;
                            // $user_type = $user->role;
                            if (
                                CheckUserPermission('edit') && ($user_role == ROLE_SUPERADMIN || $user_role == ROLE_ADMIN) &&
                                !(($theoryStart < $currentDate && $theoryEnd < $currentDate) && $attendanceStatus === null)
                            ) {
                                $btn .= '<a href="' . admin_url('project_management/edit/' . encryptId($row->project_id)) . '?action=edit" title="' . __('common.edit') . '"><i class="fa-solid fa-pen-to-square text-info"></i></a>';
                            }
                            if (
                                ($user_role == ROLE_SUPERADMIN || $user_role == ROLE_ADMIN) &&
                                ($theoryStart < $currentDate && $theoryEnd < $currentDate) &&
                                $attendanceStatus === null
                            ) {
                                $btn .= '<a href="' . admin_url('project_management/edit/' . encryptId($row->project_id)) . '?action=reassign"  title="' . __('project.reassign') . '"><i class="fa-solid fa-exchange-alt"></i></a>';
                            }
                            if (CheckUserPermission('view')) {
                                $btn .= ' <a href="' . admin_url('project_management/view/' . encryptId($row->project_id)) . '" class="" title="' . __('common.view') . '">
                                <i class="fa-solid fa-eye"></i>
                                </a>';
                            }
                            // if (CheckUserPermission('pdf')) {
                            $btn .= '<a href="' . admin_url('project_management/pdf/' . encryptId($row->project_id)) . '" title="' . __('common.pdf') . '"><i class="fas fa-file-pdf text-info"></i> ';
                            // }

                            if (($user_role == ROLE_SUPERADMIN || $user_role == ROLE_ADMIN) && CheckUserPermission('delete')) {
                                $btn .= '<a href="javascript:void(0);"  data-id="' . encryptId($row->project_id) .  '" class="recordDelete1" title="' . __('common.delete') . '"><i class="fa-solid fa-trash text-danger" ></i></i></a> ';
                            }
                            if (
                                ($user_role == ROLE_SUPERADMIN || $user_role == ROLE_ADMIN) &&
                                !(($theoryStart < $currentDate && $theoryEnd < $currentDate) && $attendanceStatus === null)
                            ) {
                                $btn .= ' <a href="' . admin_url('project_management/assigntask/' . encryptId($row->project_id)) . '" title="' . __('project.assign_task') . '"<i class="fas fa-tasks"></i></a>';
                            }

                            return $btn;
                        })
                        ->addColumn('titileStat1', function ($row) {
                            date_default_timezone_set('Asia/Kolkata');
                            $currentDate = date("Y-m-d");
                            $TRA_TH_START_DATE_TIME = $row->sdate;
                            $TRA_TH_END_DATE_TIME = $row->edate;
                            if (($currentDate >= $TRA_TH_START_DATE_TIME) && ($currentDate <= $TRA_TH_END_DATE_TIME)) {
                                return '<label class="btn btn-xs btn-warning">In Progress</label>';
                            } else if ($TRA_TH_START_DATE_TIME > $currentDate) {
                                return '<label class="btn btn-xs btn-warning">Scheduled</label>';
                            } else if ($TRA_TH_START_DATE_TIME < $currentDate && $TRA_TH_END_DATE_TIME < $currentDate) {
                                return '<label class="btn btn-xs btn-success">Completed</label>';
                            }
                            return '';
                        })
                        ->rawColumns(['action', 'sdate', 'edate', 'titileStat1'])
                        ->setFilteredRecords($data['total_records'])
                        ->setTotalRecords($data['total_records'])
                        ->skipPaging()
                        ->make(true);

                    return $datatables;
                } catch (Exception $ex) {
                    dd($ex);
                    return response()->json(['status' => 'error', 'msg' => __('common.tryafter')], 406);
                }
            }
            $companyList  = $this->company->select('id', 'company_name')->where('status', '1')->get();
            $locationList  = $this->location->select('id', 'location_name')->where('status', '1')->get();
            $unitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
            $ListSatus  = $this->pro_status->select('status_id', 'status_text')->get();
            $data = array(
                'companyList' => $companyList,
                'locationList' => $locationList,
                'unitList' => $unitList,
                'ListSatus' => $ListSatus,
                'company' => $request->get('company'),
                'unit' => $request->get('unit'),
                'location' => $request->get('location'),
                'department' => $request->get('department'),
                'start_date' => $request->get('start_date'),
                'end_date' => $request->get('end_date'),
                'month' => $request->get('month'),
                'selectedStatus' => $request->get('project_status'),
                'calendar_date' => $request->get('calendar_date'),
                'delete_url' => admin_url('project_management/delete'),

            );
            return view('project_management.projectviews.list', $data);
        }
    }


    public function Add_Project()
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
            $projectList  = $this->Project_MAS->select('id', 'project_name')->where('status', '1')->get();
            $data = array(
                'companyList' => $companyList,
                'unitList' => $unitList,
                'user' => $user,
                'username' => $username,
                'currentDateTime' => $currentDateTime,
                'Designation' => $Designation,
                'user_id' => $user_id,
                'projectList' => $projectList,
            );
            return view('project_management.projectviews.add', $data);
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
                'project_title' => 'required',
                'start_date' => 'required',
                'end_date' => 'required',
            ];

            $messages = [
                'cont_company.required' => "{{ __('administration.compname_req') }}",
                'cont_unit.required' => "{{ __('administration.unitname_req') }}",
                'cont_location.required' => "{{ __('administration.location_name_req') }}",
                'cont_dept.required' => "{{ __('administration.department_name_req') }}",
                'start_date.required' => "{{ __('administration.startdate_req') }}",
                'end_date.required' => "{{ __('administration.enddate_req') }}",

            ];

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $project_data = $this->project->store();


                $details = [
                    'project_id' => $project_data['project_id'],
                    'project_unique_id' => $project_data['project_unique_id'],
                    'reporter_id' => $project_data['reporter_id'],
                    'designation' => $project_data['designation'],
                    'created_date_time' => $project_data['created_date_time'],
                    'company_id' => $project_data['company_id'],
                    'plant_id' => $project_data['plant_id'],
                    'location_id' => $project_data['location_id'],
                    'department' => $project_data['department'],
                    'project_title' => $project_data['project_title'],
                    'sdate' => $project_data['sdate'],
                    'edate' => $project_data['edate'],
                    'department_group' => $project_data['department_group'],
                    'team_members' => $project_data['team_members'],
                    'UpdateorCreate' => 1,
                ];
                // $reporter = (array) $project_data['reporter_id'];
                $emplist  = is_array($project_data['team_members'])
                    ? $project_data['team_members']
                    : explode(',', $project_data['team_members']); // convert string to array if CSV
                $assignedUsers = array_unique(array_merge($emplist));
                $officer_email = getUseremail($assignedUsers);
                if (!is_array($officer_email)) {
                    $officer_email = explode(',', $officer_email);
                }
                $officer_email = array_unique(array_map('trim', $officer_email));
                Mail::to($officer_email)->queue(
                    new ProjectStoreAndUpdateEmail($details)
                );
                $notfid = $project_data['project_id'];
                $message = __('project.pro_notf_cre_message');
                $img = asset('assets/images/notifcation.png');
                $notificationData = array(
                    'notification_type' => 1,
                    'module_type' => 7,
                    'notification_message' => $message,
                    'mobile_notification' => json_encode(value: array(
                        'title' => $message,
                        'message' => __('project.project_created_by', [
                            'user' => getUsername($project_data['reporter_id']),
                            'date' => displaydateformat($project_data['created_at']),
                            'datetime' => Displaydatetimeformat($project_data['created_date_time']),
                        ]),
                        'icon' => $img,
                        'module' => 7,
                        'style' => 'font-size: 1rem;'
                    )),
                    'web_link' => admin_url('project_management/view/' . encryptId($notfid)),
                    'assigned_user' => implode(',', $assignedUsers),
                    'created_by' => Auth::id(),
                );
                notificationSave($notificationData);
                Session::flash('success',  __('common.updated_success_msg'));
            } catch (Exception $ex) {
                dd($ex);
                report($ex);
                Session::flash('error',  __('common.something_went_wrong'));
            }
            return redirect(admin_url('project_management/project/list'));
        } catch (Exception $ex) {
            Session::flash('error',  __('common.something_went_wrong'));
            return redirect(admin_url('project_management/project/list'));
        }
    }

    public function edit(Request $request, $project_id)
    {
        try {

            $user_id = Auth::id();
            $user = Auth::user();
            $user_type = $user->designation_id;
            $username = getUserRoleName($user_id);
            $Designation = getUserdesignation($user_type);
            $action = $request->query('action');
            $id = decryptId($project_id);
            $ProjectData = $this->project->find($id);
            $selectedcompany = $ProjectData->company_id;
            $selectedplant = $ProjectData->plant_id;
            $selectedLocation = $ProjectData->location_id;
            $selecteddepartment = $ProjectData->department;
            $selectedEmployee = explode(',', $ProjectData->team_members);
            $selectedDepartment = explode(',', $ProjectData->department_groups);
            $decryptedDepartments = array_map('encryptId', $selectedDepartment);
            $companyList  = $this->company->select('id', 'company_name')->where('status', '1')->get();
            $unitList = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
            $currentDateTime = Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');
            $user_id = Auth::id();
            $user = Auth::user();
            $username = getUserRoleName($user_id);
            $Designation = getUserdesignation($user_id);
            $currentDateTime = Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');
            $projectList  = $this->Project_MAS->select('id', 'project_name')->where('status', '1')->get();
            $data = [
                'companyList' => $companyList,
                'unitList' => $unitList,
                'username' => $username,
                'user_id' => $user_id,
                'user' => $user,
                'currentDateTime' => $currentDateTime,
                'selectedplant' => $selectedplant,
                'ProjectData' => $ProjectData,
                'Designation' => $Designation,
                'selectedcompany' => $selectedcompany,
                'selectedlocation' => $selectedLocation,
                'selecteddepartment' => $selecteddepartment,
                'selectedEmployee' => $selectedEmployee,
                'decryptedDepartments' => $decryptedDepartments,
                'projectList' => $projectList,
                'action' => $action,
            ];

            return view('project_management.projectviews.edit', $data);
        } catch (Exception $error) {
            dd($error);
            report($error->getMessage());
        }
    }



    public function update(Request $request)
    {
        try {
            $project = $this->project->updates();
            $project_data = $project->toArray();
            $details = [
                'project_id' => $project_data['project_id'],
                'project_unique_id' => $project_data['project_unique_id'],
                'reporter_id' => $project_data['reporter_id'],
                'designation' => $project_data['designation'],
                'created_date_time' => $project_data['created_date_time'],
                'company_id' => $project_data['company_id'],
                'plant_id' => $project_data['plant_id'],
                'location_id' => $project_data['location_id'],
                'department' => $project_data['department'],
                'project_title' => $project_data['project_title'],
                'sdate' => $project_data['sdate'],
                'edate' => $project_data['edate'],
                'team_members' => $project_data['team_members'],
                'UpdateorCreate' => 2,
            ];
            // $reporter = (array) $project_data['reporter_id'];
            $emplist  = is_array($project_data['team_members'])
                ? $project_data['team_members']
                : explode(',', $project_data['team_members']); // convert string to array if CSV
            $assignedUsers = array_unique(array_merge($emplist));
            $officer_email = getUseremail($assignedUsers);
            if (!is_array($officer_email)) {
                $officer_email = explode(',', $officer_email);
            }
            $officer_email = array_unique(array_map('trim', $officer_email));
            Mail::to($officer_email)->queue(
                new ProjectStoreAndUpdateEmail($details)
            );
            $notfid = $project_data['project_id'];
            $message = __('project.pro_notf_update_message');
            $img = asset('assets/images/notifcation.png');
            $notificationData = array(
                'notification_type' => 1,
                'module_type' => 7,
                'notification_message' => $message,
                'mobile_notification' => json_encode(value: array(
                    'title' => $message,
                    'message' => __('project.project_updated_by', [
                        'user' => getUsername($project_data['reporter_id']),
                        'date' => displaydateformat($project_data['created_at']),
                        'datetime' => Displaydatetimeformat($project_data['created_date_time']),
                    ]),
                    'icon' => $img,
                    'module' => 7,
                    'style' => 'font-size: 1rem;'
                )),
                'web_link' => admin_url('project_management/view/' . encryptId($notfid)),
                'assigned_user' => implode(',', $assignedUsers),
                'created_by' => Auth::id(),
            );
            notificationSave($notificationData);
            Session::flash('success',  __('common.updated_success_msg'));
            return redirect(admin_url('project_management/project/list'));
        } catch (Exception $ex) {
            report($ex);
            dd($ex);
            Session::flash('error',  __('common.something_went_wrong'));
            return redirect(admin_url('project_management/project/list'));
        }
    }

    public function view(Request $request)
    {
        $id = decryptId($request->project_id);
        $ProjectData = $this->project->find($id);
        $data = [
            'ProjectData' => $ProjectData,
        ];
        return view('project_management.projectviews.view', $data);
    }

    public function pdf(Request $request)
    {
        try {
            $id = decryptId($request->project_id);
            $ProjectData = $this->project->find($id);
            $data = [
                'ProjectData' => $ProjectData,
                'pagetitle' => __('project.pro_page_title')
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
            $view = view('project_management.projectviews.pdf', $data);
            $html = $view->render();
            $mpdf->autoScriptToLang = true;
            $mpdf->autoLangToFont = true;
            $mpdf->WriteHTML($html);
            $filename = __('project.pro_act_pdf_file');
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

    public function project_exportPdf(Request $request)
    {
        try {
            $allData = $this->project->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __('project.project_id'),
                __('common.company_name'),
                __('common.loc_name'),
                __('common.unit_name'),
                __('common.dept_name'),
                __('project.project'),
                __('common.start_date'),
                __('common.end_date'),
                __('common.status'),
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => __('project.pro_pdf_tit')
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
            $view = view('project_management.projectviews.export_pdf', $data);
            $html = $view->render();
            $mpdf->autoScriptToLang = true;
            $mpdf->autoLangToFont = true;
            $mpdf->WriteHTML($html);
            $filename = __('project.pro_pdf_file');
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
        }
    }


    public function project_ExportExcel(Request $request)
    {
        try {
            $allData = $this->project->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __('project.project_id'),
                __('common.company_name'),
                __('common.loc_name'),
                __('common.unit_name'),
                __('common.dept_name'),
                __('project.project'),
                __('common.start_date'),
                __('common.end_date'),
                __('common.status'),
            ];
            if (app()->getLocale() == 'ar') {
                $header = array_reverse($header);
            }
            $exportData = [];
            $i = 1;
            foreach ($allData as $data) {
                $currentDate = date("Y-m-d");
                $TRA_TH_START_DATE_TIME = ($data->sdate);
                $TRA_TH_END_DATE_TIME = ($data->edate);

                if (
                    $currentDate >= $TRA_TH_START_DATE_TIME &&
                    $currentDate <= $TRA_TH_END_DATE_TIME
                ) {
                    $titileStat1 = 'In Progress';
                } elseif ($TRA_TH_START_DATE_TIME > $currentDate) {
                    $titileStat1 = 'Scheduled';
                } elseif (
                    $TRA_TH_START_DATE_TIME < $currentDate &&
                    $TRA_TH_END_DATE_TIME < $currentDate
                ) {
                    $titileStat1 = 'Completed';
                } else {
                    $titileStat1 = 'Unknown';
                }
                $export = [];
                $export[] =  $i;
                $export[] =  $data->project_unique_id ?: '-';
                $export[] =  $data->company_name ?: '-';
                $export[] =  $data->location_name ?: '-';
                $export[] =  $data->unit_name ?: '-';
                $export[] =  $data->department_name ?: '-';
                $export[] =  getProjectname($data->project_title) ?: '-';
                $export[] =  Displaydateformat($data->sdate);
                $export[] =  Displaydateformat($data->edate);
                $export[] =  $titileStat1;
                if (app()->getLocale() == 'ar') {
                    $export = array_reverse($export);
                }
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload(__('project.pro_excel_file_name') . '.xlsx')
                ->addHeader($header)
                ->addRows(
                    $exportData
                );
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
        }
    }


    public function project_delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->project->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => __('project.pro_del_suc')], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => __('common.tryafter')], 406);
        }
    }

    // task details
    public function assigntask(Request $request)
    {
        try {
            $id = decryptId($request->project_id);
            $ProjectData = $this->project->find($id);
            $taskData = $this->task_project->select('*')->where('status', [1, 8])->where('fk_project_id', $id)->get();
            $allemployee = $this->employee->select('user_id', 'emp_name')->whereIn('user_id', explode(',', $ProjectData->team_members))->where('status', 2)->get();
            $data = [
                'ProjectData' => $ProjectData,
                'allemployee' => $allemployee,
                'taskData' => $taskData,
            ];
            return view('project_management.projectviews.task', $data);
        } catch (Exception $ex) {
            report($ex);
            dd($ex);
        }
    }
    public function task_store(Request $request)
    {
        try {
            $task_data = $this->task_project->store();
            foreach ($task_data as $task) {
                $task_find = $this->task_project->find($task['task_id']);
                $details = [
                    'task_id' => $task['task_id'],
                    'task_unique_id' => $task_find->task_unique_id,
                    'task_reporter_id' => $task['task_reporter_id'],
                    'task_reporter_desg_id' => $task['task_reporter_desg_id'],
                    'task_reporter_datetime' => $task['task_reporter_datetime'],
                    'company_id' => $task['task_com_id'],
                    'plant_id' => $task['task_loc_id'],
                    'location_id' => $task['task_spec_loc_id'],
                    'department' => $task['task_dept_id'],
                    'task_title' => $task['task_title'],
                    'task_description' => $task['task_description'],
                    'target_date' => $task['target_date'],
                    'assigned_to' => $task['assigned_to'],
                ];
                // $reporter = (array) $task['task_reporter_id'];
                $emplist  = is_array($task['assigned_to'])
                    ? $task['assigned_to']
                    : explode(',', $task['assigned_to']);

                $assignedUsers = array_unique(array_merge($emplist));
                $officer_email = getUseremail($assignedUsers);
                if (!is_array($officer_email)) {
                    $officer_email = explode(',', $officer_email);
                }
                $officer_email = array_unique(array_map('trim', $officer_email));
                Mail::to($officer_email)->queue(
                    new ProjectTaskAssEmail($details)
                );
                $notfid = $task['task_id'];
                $message = __('project.task_ass_mess');
                $img = asset('assets/images/notifcation.png');
                $notificationData = array(
                    'notification_type' => 1,
                    'module_type' => 7,
                    'notification_message' => $message,
                    'mobile_notification' => json_encode(value: array(
                        'title' => $message,
                        'message' => __('project.task_assigned_to', [
                            'user' => getUsername($task['task_reporter_id']),
                            'assignee' => getEmpUsername($task['assigned_to']),
                            'date' => Displaydatetimeformat($task['target_date']),
                        ]),
                        'icon' => $img,
                        'module' => 7,
                        'style' => 'font-size: 1rem;'
                    )),
                    'web_link' => admin_url('project_management/task/view/' . encryptId($notfid)),
                    'assigned_user' => implode(',', $assignedUsers),
                    'created_by' => Auth::id(),
                );
                notificationSave($notificationData);
            }

            Session::flash('success', __('common.updated_success_msg'));
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
            Session::flash('error', __('common.something_went_wrong'));
        }
        return redirect(admin_url('project_management/project/list'));
    }
    public function taskdata_delete(Request $request)
    {
        try {
            $id = $request->id;
            $this->task_project->deletee($id);
            return response()->json(['status' => 'success', 'msg' => __('project.task_data_del')], 200);
        } catch (Exception $ex) {
            dd($ex);
            return response()->json(['status' => 'error', 'msg' => __('common.tryafter')], 406);
        }
    }
}
