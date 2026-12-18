<?php

namespace App\Http\Controllers\Project_Management;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin\Master\Unit;
use App\Models\Admin\Master\Location;
use App\Models\Admin\EmployeeManagement\Employee;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use App\Models\Project_Management\Project_Task_Model;
use App\Models\Project_Management\Project_Model;
use App\Models\Project_Management\Tast_Ca_Act_Log;
use App\Models\Project_Management\Project_Task_upload;
use App\Models\Project_Management\Task_Status_Model;

use App\Models\Admin\Master\Company;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Session;
use Spatie\SimpleExcel\SimpleExcelWriter;
use DataTables;
use Exception;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use App\Mail\Project\CronProjectTaskEmail;
use App\Mail\Project\ProjectTaskCaEmail;
use Illuminate\Support\Facades\Log;
use App\Mail\Project\ProjectAppEmail;
use App\Mail\Project\ProjectReviewerEmail;
use App\Mail\Project\ProjectVerifierEmail;
use App\Mail\Project\ProjectApproverEmail;
use Grpc\Status;
use Illuminate\Console\View\Components\Task;

class Project_Task extends Controller
{

    private $location;
    private $unit;
    private $employee;
    private $pro_task;
    private $projects;
    private $Task_Status_Model;
    private $Task_log;
    private $Task_attach;
    private $company;


    public function __construct()
    {
        $this->location = new Location();
        $this->unit = new Unit();
        $this->employee = new Employee();
        $this->pro_task = new Project_Task_Model();
        $this->Task_Status_Model = new Task_Status_Model();
        $this->projects = new Project_Model();
        $this->Task_log = new Tast_Ca_Act_Log();
        $this->Task_attach = new Project_Task_upload();
        $this->company = new Company();
    }
    public function index(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data =  $this->pro_task->list();
                    // dd($data);
                    $datatables = Datatables::of($data['data'])
                        ->addIndexColumn()
                        ->addColumn('target_date', function ($row) {
                            return Displaydateformat($row->target_date);
                        })
                        ->editColumn('task_status', function ($row) {
                            return $row->task_status;
                        })
                        ->addColumn('reviewed_by', function ($row) {
                            return $row->reviewed_by;
                        })
                        ->addColumn('review_datetime', function ($row) {
                            return $row->review_datetime;
                        })
                        ->addColumn('verified_by', function ($row) {
                            return $row->verified_by;
                        })
                        ->addColumn('verifier_datetime', function ($row) {
                            return $row->verifier_datetime;
                        })
                        ->addColumn('approved_by', function ($row) {
                            return $row->approved_by;
                        })
                        ->addColumn('approve_datetime', function ($row) {
                            return $row->approve_datetime;
                        })
                        ->addColumn('action', function ($row) {
                            $btn = '';
                            $empListArray = !empty($row->team_members) ? explode(',', $row->team_members) : [];
                            $user_id = Auth::id();
                            $userRoleIds = getUserRoleId($user_id);
                            $atarPerm = PERMIS;
                            $isSuperOrAdmin = !empty(array_intersect($userRoleIds, $atarPerm['view_supadmin'])) || !empty(array_intersect($userRoleIds, $atarPerm['view_ad']));
                            if (CheckUserPermission('view')) {
                                $btn .= ' <a href="' . admin_url('project_management/task/view/' . encryptId($row->task_id)) . '" class="" title="' . __('common.view') . '">
                                <i class="fa-solid fa-eye"></i>
                                </a>';
                            }
                            if (CheckUserPermission('delete') && $isSuperOrAdmin) {
                                $btn .= '<a href="javascript:void(0);"  data-id="' . encryptId($row->task_id) .  '" class="recordDelete1" title="' . __('common.delete') . '"><i class="fa-solid fa-trash text-danger" ></i></i></a> ';
                            }
                            // if (CheckUserPermission('pdf')) {
                            $btn .= ' <a href="' . admin_url('project_management/task/pdf/' . encryptId($row->task_id)) . '" class="" title="' . __('common.pdf') . '">
                                <i class="fas fa-file-pdf"></i>
                                </a>';
                            // }
                            if (CheckUserPermission('view')) {
                                $rawStatus = isset($row->raw_task_status) ? $row->raw_task_status : $row->task_status;
                                if ($rawStatus == 8) {
                                    if ($isSuperOrAdmin || in_array($user_id, $empListArray)) {
                                        $btn .= '<a href="' . admin_url('project_management/task/view/' . encryptId($row->task_id)) . '" class=" " title="' . __('project.reassign') . '"><i class="fa fa-exchange-alt"></i></a>';
                                    }
                                }
                            }
                            return $btn;
                        })
                        ->rawColumns(['action', 'task_status', 'target_date', 'reviewed_by', 'review_datetime', 'verified_by', 'verifier_datetime', 'approved_by', 'approve_datetime'])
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
        }


        $companyList  = $this->company->select('id', 'company_name')->where('status', '1')->get();
        $locationList  = $this->location->select('id', 'location_name')->where('status', '1')->get();
        $unitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
        $employeeList  = $this->employee->select('user_id', 'emp_name', 'user_role')->where('status', '2')->get();
        $Permission = PERMIS;
        $reviewerEmployees = $employeeList->filter(function ($emp) use ($Permission) {
            $roles = array_map('trim', explode(',', (string)$emp->user_role));
            return !empty(array_intersect($roles, (array)($Permission['reviewer'] ?? [])));
        })->values();
        $verifierEmployees = $employeeList->filter(function ($emp) use ($Permission) {
            $roles = array_map('trim', explode(',', (string)$emp->user_role));
            return !empty(array_intersect($roles, (array)($Permission['verifier'] ?? [])));
        })->values();
        $approverEmployees = $employeeList->filter(function ($emp) use ($Permission) {
            $roles = array_map('trim', explode(',', (string)$emp->user_role));
            return !empty(array_intersect($roles, (array)($Permission['approve'] ?? [])));
        })->values();
        $AtarStatus  = $this->Task_Status_Model
            ->select('status_id', 'status_text')
            ->where('trash', 'NO')
            ->get()
            ->map(function ($item) {
                $item->status_text = strip_tags($item->status_text);
                return $item;
            });
        $data = array(
            'companyList' => $companyList,
            'locationList' => $locationList,
            'unitList' => $unitList,
            'AtarStatus' => $AtarStatus,
            'employeeList' => $employeeList,
            'reviewerEmployees' => $reviewerEmployees,
            'verifierEmployees' => $verifierEmployees,
            'approverEmployees' => $approverEmployees,
            'month' => $request->get('month'),
            'company' => $request->get('company') ?? $request->get('company_id'),
            'unit' => $request->get('unit') ?? $request->get('unit_id'),
            'location' => $request->get('location') ?? $request->get('location_id'),
            'department' => $request->get('department') ?? $request->get('department_id'),
            'start_date' => $request->get('start_date'),
            'end_date' => $request->get('end_date'),
            'selectedStatus' => $request->get('task_status'),
            'delete_url' => admin_url('project_management/task/delete'),
        );
        return view('project_management.task.list', $data);
    }

    public function view(Request $request)
    {
        try {
            $task_id = decryptId($request->task_id);
            $Task_data = $this->pro_task->find($task_id);
            $fk_project_id = $Task_data->fk_project_id;
            $Project_data = $this->projects->find($fk_project_id);
            $log_data = $this->Task_log->CaActionget($task_id);
            $image = $this->Task_attach->imageget($task_id);
            $final_log = $this->Task_log->finalAppget($task_id);
            $verifier_log = $this->Task_log->verifierAppget($task_id);
            $approver_log = $this->Task_log->approverAppget($task_id);
            $atarPermission = PERMIS;
            $user_id = Auth::id();
            $user = Auth::user();
            $user_type = $user->role;
            $userRoleId = getUserRoleId($user_id);
            $username = getUserRoleName($user_id);
            $Designation = getUserdesignation($user_id);
            $allemployee = $this->employee->select('user_id', 'emp_name')->where('status', 2)->get();

            $data = array(
                'Task_data' => $Task_data,
                'allemployee' => $allemployee,
                'Project_data' => $Project_data,
                'user_id' => $user_id,
                'user' => $user,
                'username' => $username,
                'Designation' => $Designation,
                'user_type' => $user_type,
                'userRoleId' => $userRoleId,
                'atarPermission' => $atarPermission,
                'log_data' => $log_data,
                'image' => $image,
                'final_log' => $final_log,
                'verifier_log' => $verifier_log,
                'approver_log' => $approver_log,

            );
            return view('project_management.task.view', $data);
        } catch (Exception $error) {
            dd($error);
            report($error->getMessage());
        }
    }

    public function saveCADetails(Request $request)
    {
        try {
            $task = $this->pro_task->find($request->task_id);
            if (!$task || !in_array((int) $task->task_status, [4, 7], true)) {
                Session::flash('error', __('common.something_went_wrong'));
                return redirect(admin_url('project_management/task/list'));
            }
            $rules = [
                'assigner_desc' => 'required',
            ];
            $messages = [
                'assigner_desc.required' => __('project.des_req'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            $data = $this->Task_log->CaActionSave();
            $ca_statusupd = $this->pro_task->actstatusupdate();

            $files = $request->file('useeafterfix');
            if (!empty($files)) {
                $destinationPath = storage_path('app/public/project/task');
                if (!File::exists($destinationPath)) {
                    File::makeDirectory($destinationPath, 0777, true, true);
                }
                if ($files && is_array($files)) {
                    foreach ($files as $file) {
                        $fileName = Str::uuid()->toString() . '.' . $file->getClientOriginalExtension();
                        $fileExt = $file->getClientOriginalExtension();
                        $fileSize = $file->getSize();
                        $fileType = $file->getMimeType();
                        $file->move($destinationPath, $fileName);
                        $filePath = 'storage/project/task/' . $fileName;
                        $this->Task_attach->store_image((int) $request->task_id, (int) $data, $fileName, $fileExt, $fileSize, $filePath, $fileType);
                    }
                }
                if (!$files) {
                    throw new Exception(__('project.task_no_img'));
                }
            }
            $notifyto = $this->projects->find($request->project_id);
            $task_data = $this->pro_task->find($request->task_id);
            $details = [
                'task_id'               => $task_data->task_id,
                'task_unique_id'        => $task_data->task_unique_id,
                'task_reporter_id'      => $task_data->task_reporter_id,
                'task_reporter_desg_id' => $task_data->task_reporter_desg_id,
                'task_reporter_datetime' => $task_data->task_reporter_datetime,
                'company_id'            => $task_data->task_com_id,
                'plant_id'              => $task_data->task_loc_id,
                'location_id'           => $task_data->task_spec_loc_id,
                'department'            => $task_data->task_dept_id,
                'task_title'            => $task_data->task_title,
                'task_description'      => $task_data->task_description,
                'target_date'           => $task_data->target_date,
                'assigned_to'           => $task_data->assigned_to,
            ];
            $atarPermission = PERMIS;
            $ids = getMulEmpIds($atarPermission['reviewer']);
            if (empty($ids)) {
                $plant_id = $notifyto->plant_id;
                $plantheads = getPlantHead($plant_id, ROLE_APPROVAL);
                $ids = array_map(function ($item) {
                    return $item->user_id;
                }, $plantheads);
            }
            $notid = $request['task_id'];
            $message =  __('project.task_ca_mess_tiltle');
            $assigned_user = implode(',', $ids);
            $img = asset('assets/images/notifcation.png');
            $assignedUsers = array_unique($ids);
            $officer_email = getMultiUseremail($assignedUsers);
            if (!is_array($officer_email)) {
                $officer_email = explode(',', $officer_email);
            }
            $officer_email = array_unique(array_filter(array_map('trim', $officer_email)));
            if (!empty($officer_email)) {
                Mail::to($officer_email)->queue(
                    new ProjectTaskCaEmail($details)
                );
            }
            $notificationMessage = __('project.task_ca_notf_mess');
            $notificationData = [
                'notification_type' => 1,
                'module_type' => 7,
                'notification_message' => $message,
                'mobile_notification' => json_encode([
                    'title' => $message,
                    'message' => $notificationMessage,
                    'icon' => $img,
                    'module' => 7,
                    'style' => 'font-size: 1rem;',
                ]),
                'web_link' => admin_url('project_management/task/view/' . encryptId($notid)),
                'assigned_user' => $assigned_user,
                'created_by' => Auth::id(),
            ];
            notificationSave($notificationData);
            Session::flash('success', __('common.updated_success_msg'));
            return redirect(admin_url('project_management/task/list'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', __('common.tryafter'));
            return redirect(admin_url('project_management/task/list'));
        }
    }

    public function saveReviewerApprove(Request $request)
    {
        $id = $request->task_id;
        $atarPermission = PERMIS;
        $userRoleId = getUserRoleId(Auth::id());
        if (
            !array_intersect($userRoleId, $atarPermission['reviewer']) &&
            !array_intersect($userRoleId, $atarPermission['view_supadmin'])
        ) {
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('project_management/task/list'));
        }
        $existingTask = $this->pro_task->find($id);
        if (!$existingTask || !in_array((int) $existingTask->task_status, [5, 10], true)) {
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('project_management/task/list'));
        }
        if ($request->approve !== 'Approve' && $request->reject !== 'Reject' && $request->approve !== 'Reject') {
            Session::flash('error', __('common.something_went_wrong'));
            return redirect()->back()->withInput();
        }
        try {
            $rules = [
                'task_plant_hd_approve_res' => 'required|string|max:255',
            ];
            $messages = [
                'task_plant_hd_approve_res.required' => __('common.res_req'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $this->Task_log->reviewerapproval($id);
                $this->pro_task->reviewerapprove($id);
                $getCaData = $this->pro_task->find($id);
                $notid = $id;
                $actorId = $request->input('user_id') ?: Auth::id();
                if ($request->approve == "Approve") {
                    $message = __('project.waiting_verifier_approval');
                    $assignedUsers = getMulEmpIds($atarPermission['verifier']);
                    if (empty($assignedUsers)) {
                        $assignedUsers = [$getCaData['assigned_to']];
                    }
                    $notificationMessage = getUsername($actorId) . ' Was ' . __('project.reviewer_approved_msg');
                } else {
                    $message = __('project.task_ca_rej_det_mess');
                    $assignedUsers = [$getCaData['assigned_to']];
                    $notificationMessage = getUsername($actorId) . ' Was ' . __('project.task_ca_rej');
                }
                $assignedUsers = array_unique(array_filter($assignedUsers));
                $assigned_user = implode(',', $assignedUsers);
                $img = asset('assets/images/notifcation.png');
                $details = [
                    'task_id' => $getCaData['task_id'],
                    'task_unique_id' => $getCaData['task_unique_id'],
                    'task_reporter_id' => $getCaData['task_reporter_id'],
                    'task_reporter_desg_id' => $getCaData['task_reporter_desg_id'],
                    'task_reporter_datetime' => $getCaData['task_reporter_datetime'],
                    'company_id' => $getCaData['task_com_id'],
                    'plant_id' => $getCaData['task_loc_id'],
                    'location_id' => $getCaData['task_spec_loc_id'],
                    'department' => $getCaData['task_dept_id'],
                    'task_title' => $getCaData['task_title'],
                    'task_description' => $getCaData['task_description'],
                    'target_date' => $getCaData['target_date'],
                    'assigned_to' => $getCaData['assigned_to'],
                    'status' => $getCaData['task_status'],
                    'action_by_id' => $actorId,
                    'action_datetime' => now(),
                    'remarks' => $request->task_plant_hd_approve_res,
                ];
                $officer_email = getMultiUseremail($assignedUsers);
                if (!is_array($officer_email)) {
                    $officer_email = explode(',', $officer_email);
                }
                $officer_email = array_unique(array_filter(array_map('trim', $officer_email)));
                if (!empty($officer_email)) {
                    Mail::to($officer_email)->queue(new ProjectReviewerEmail($details));
                }
                $notificationData = [
                    'notification_type' => 1,
                    'module_type' => 7,
                    'notification_message' => $message,
                    'mobile_notification' => json_encode([
                        'title' => $message,
                        'message' => $notificationMessage,
                        'icon' => $img,
                        'module' => 7,
                        'style' => 'font-size: 1rem;',
                    ]),
                    'web_link' => admin_url('project_management/task/view/' . encryptId($notid)),
                    'assigned_user' => $assigned_user,
                    'created_by' => Auth::id(),
                ];
                notificationSave($notificationData);
                Session::flash('success', __('common.updated_success_msg'));
            } catch (Exception $ex) {
                report($ex);
                Session::flash('error', __('common.something_went_wrong'));
            }
            return redirect(admin_url('project_management/task/list'));
        } catch (Exception $ex) {
            report($ex);
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('project_management/task/list'));
        }
    }

    public function saveVerifierApprove(Request $request)
    {
        $id = $request->task_id;
        $atarPermission = PERMIS;
        $userRoleId = getUserRoleId(Auth::id());
        if (
            !array_intersect($userRoleId, $atarPermission['verifier']) &&
            !array_intersect($userRoleId, $atarPermission['view_supadmin'])
        ) {
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('project_management/task/list'));
        }
        $existingTask = $this->pro_task->find($id);
        if (!$existingTask || !in_array((int) $existingTask->task_status, [6, 12], true)) {
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('project_management/task/list'));
        }
        if ($request->approve !== 'Approve' && $request->reject !== 'Reject' && $request->approve !== 'Reject') {
            Session::flash('error', __('common.something_went_wrong'));
            return redirect()->back()->withInput();
        }
        try {
            $rules = [
                'task_plant_hd_approve_res' => 'required|string|max:255',
            ];
            $messages = [
                'task_plant_hd_approve_res.required' => __('common.res_req'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $this->Task_log->verifierapproval($id);
                $this->pro_task->verifierapprove($id);
                $getCaData = $this->pro_task->find($id);
                $notid = $id;
                $actorId = $request->input('user_id') ?: Auth::id();
                if ($request->approve == "Approve") {
                    $message = __('project.waiting_approver_approval');
                    $assignedUsers = getMulEmpIds($atarPermission['approve']);
                    if (empty($assignedUsers)) {
                        $assignedUsers = [$getCaData['assigned_to']];
                    }
                    $notificationMessage = getUsername($actorId) . ' Was ' . __('project.verifier_approved_msg');
                } else {
                    $message = __('project.task_ca_rej_det_mess');
                    $assignedUsers = getMulEmpIds($atarPermission['reviewer']);
                    if (empty($assignedUsers)) {
                        $assignedUsers = [$getCaData['assigned_to']];
                    }
                    $notificationMessage = getUsername($actorId) . ' Was ' . __('project.task_ca_rej');
                }
                $assignedUsers = array_unique(array_filter($assignedUsers));
                $assigned_user = implode(',', $assignedUsers);
                $img = asset('assets/images/notifcation.png');
                $details = [
                    'task_id' => $getCaData['task_id'],
                    'task_unique_id' => $getCaData['task_unique_id'],
                    'task_reporter_id' => $getCaData['task_reporter_id'],
                    'task_reporter_desg_id' => $getCaData['task_reporter_desg_id'],
                    'task_reporter_datetime' => $getCaData['task_reporter_datetime'],
                    'company_id' => $getCaData['task_com_id'],
                    'plant_id' => $getCaData['task_loc_id'],
                    'location_id' => $getCaData['task_spec_loc_id'],
                    'department' => $getCaData['task_dept_id'],
                    'task_title' => $getCaData['task_title'],
                    'task_description' => $getCaData['task_description'],
                    'target_date' => $getCaData['target_date'],
                    'assigned_to' => $getCaData['assigned_to'],
                    'status' => $getCaData['task_status'],
                    'action_by_id' => $actorId,
                    'action_datetime' => now(),
                    'remarks' => $request->task_plant_hd_approve_res,
                ];
                $officer_email = getMultiUseremail($assignedUsers);
                if (!is_array($officer_email)) {
                    $officer_email = explode(',', $officer_email);
                }
                $officer_email = array_unique(array_filter(array_map('trim', $officer_email)));
                if (!empty($officer_email)) {
                    Mail::to($officer_email)->queue(new ProjectVerifierEmail($details));
                }
                $notificationData = [
                    'notification_type' => 1,
                    'module_type' => 7,
                    'notification_message' => $message,
                    'mobile_notification' => json_encode([
                        'title' => $message,
                        'message' => $notificationMessage,
                        'icon' => $img,
                        'module' => 7,
                        'style' => 'font-size: 1rem;',
                    ]),
                    'web_link' => admin_url('project_management/task/view/' . encryptId($notid)),
                    'assigned_user' => $assigned_user,
                    'created_by' => Auth::id(),
                ];
                notificationSave($notificationData);
                Session::flash('success', __('common.updated_success_msg'));
            } catch (Exception $ex) {
                report($ex);
                Session::flash('error', __('common.something_went_wrong'));
            }
            return redirect(admin_url('project_management/task/list'));
        } catch (Exception $ex) {
            report($ex);
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('project_management/task/list'));
        }
    }

    public function saveApproverApprove(Request $request)
    {
        $id = $request->task_id;
        $atarPermission = PERMIS;
        $userRoleId = getUserRoleId(Auth::id());
        if (
            !array_intersect($userRoleId, $atarPermission['approve']) &&
            !array_intersect($userRoleId, $atarPermission['view_supadmin'])
        ) {
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('project_management/task/list'));
        }
        $existingTask = $this->pro_task->find($id);
        if (!$existingTask || (int) $existingTask->task_status !== 11) {
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('project_management/task/list'));
        }
        if ($request->approve !== 'Approve' && $request->reject !== 'Reject' && $request->approve !== 'Reject') {
            Session::flash('error', __('common.something_went_wrong'));
            return redirect()->back()->withInput();
        }
        try {
            $rules = [
                'task_plant_hd_approve_res' => 'required|string|max:255',
            ];
            $messages = [
                'task_plant_hd_approve_res.required' => __('common.res_req'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $this->Task_log->approverapproval($id);
                $this->pro_task->approverapprove($id);
                $getCaData = $this->pro_task->find($id);
                $notid = $id;
                $actorId = $request->input('user_id') ?: Auth::id();
                if ($request->approve == "Approve") {
                    $message = __('project.task_ca_app_det_mess');
                    $assignedUsers = [$getCaData['assigned_to']];
                    $notificationMessage = getUsername($actorId) . ' Was ' . __('project.task_ca_closed');
                } else {
                    $message = __('project.task_ca_rej_det_mess');
                    $assignedUsers = getMulEmpIds($atarPermission['verifier']);
                    if (empty($assignedUsers)) {
                        $assignedUsers = [$getCaData['assigned_to']];
                    }
                    $notificationMessage = getUsername($actorId) . ' Was ' . __('project.task_ca_rej');
                }
                $assignedUsers = array_unique(array_filter($assignedUsers));
                $assigned_user = implode(',', $assignedUsers);
                $img = asset('assets/images/notifcation.png');
                $details = [
                    'task_id' => $getCaData['task_id'],
                    'task_unique_id' => $getCaData['task_unique_id'],
                    'task_reporter_id' => $getCaData['task_reporter_id'],
                    'task_reporter_desg_id' => $getCaData['task_reporter_desg_id'],
                    'task_reporter_datetime' => $getCaData['task_reporter_datetime'],
                    'company_id' => $getCaData['task_com_id'],
                    'plant_id' => $getCaData['task_loc_id'],
                    'location_id' => $getCaData['task_spec_loc_id'],
                    'department' => $getCaData['task_dept_id'],
                    'task_title' => $getCaData['task_title'],
                    'task_description' => $getCaData['task_description'],
                    'target_date' => $getCaData['target_date'],
                    'assigned_to' => $getCaData['assigned_to'],
                    'status' => $getCaData['task_status'],
                    'action_by_id' => $actorId,
                    'action_datetime' => now(),
                    'remarks' => $request->task_plant_hd_approve_res,
                ];
                $officer_email = getMultiUseremail($assignedUsers);
                if (!is_array($officer_email)) {
                    $officer_email = explode(',', $officer_email);
                }
                $officer_email = array_unique(array_filter(array_map('trim', $officer_email)));
                if (!empty($officer_email)) {
                    Mail::to($officer_email)->queue(new ProjectApproverEmail($details));
                }
                $notificationData = [
                    'notification_type' => 1,
                    'module_type' => 7,
                    'notification_message' => $message,
                    'mobile_notification' => json_encode([
                        'title' => $message,
                        'message' => $notificationMessage,
                        'icon' => $img,
                        'module' => 7,
                        'style' => 'font-size: 1rem;',
                    ]),
                    'web_link' => admin_url('project_management/task/view/' . encryptId($notid)),
                    'assigned_user' => $assigned_user,
                    'created_by' => Auth::id(),
                ];
                notificationSave($notificationData);
                Session::flash('success', __('common.updated_success_msg'));
            } catch (Exception $ex) {
                report($ex);
                Session::flash('error', __('common.something_went_wrong'));
            }
            return redirect(admin_url('project_management/task/list'));
        } catch (Exception $ex) {
            report($ex);
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('project_management/task/list'));
        }
    }

    public function savePlantHeadApprove(Request $request)
    {
        $id = $request->task_id;
        try {
            $rules = [
                'task_plant_hd_approve_res' => 'required|string|max:255',
            ];
            $messages = [
                'task_plant_hd_approve_res.required' => __('common.res_req'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $this->Task_log->plantheadapproval($id);
                $this->pro_task->finalapprove($id);
                $getCaData = $this->pro_task->find($id);
                $notid = $id;
                if ($request->approve == "Approve") {
                    $message = __('project.task_ca_app_det_mess');
                    $assigned_user = $getCaData['assigned_to'];
                    $assigned_user_email = [$getCaData['assigned_to']];
                } else {
                    $message = __('project.task_ca_rej_det_mess');
                    $assigned_user = $getCaData['assigned_to'];
                    $assigned_user_email = [$getCaData['assigned_to']];
                }
                $img = asset('assets/images/notifcation.png');
                $notificationMessage = getUsername($request['user_id']) . ' Was ';
                if ($request->approve == "Approve") {
                    $notificationMessage .= __('project.task_ca_closed');
                } else {
                    $notificationMessage .= __('project.task_ca_rej');
                }
                $details = [
                    'task_id' => $getCaData['task_id'],
                    'task_unique_id' => $getCaData['task_unique_id'],
                    'task_reporter_id' => $getCaData['task_reporter_id'],
                    'task_reporter_desg_id' => $getCaData['task_reporter_desg_id'],
                    'task_reporter_datetime' => $getCaData['task_reporter_datetime'],
                    'company_id' => $getCaData['task_com_id'],
                    'plant_id' => $getCaData['task_loc_id'],
                    'location_id' => $getCaData['task_spec_loc_id'],
                    'department' => $getCaData['task_dept_id'],
                    'task_title' => $getCaData['task_title'],
                    'task_description' => $getCaData['task_description'],
                    'target_date' => $getCaData['target_date'],
                    'assigned_to' => $getCaData['assigned_to'],
                    'status' => $getCaData['task_status'],
                ];
                $assignedUsers = array_unique($assigned_user_email);
                $officer_email = getMultiUseremail($assignedUsers);
                if (!is_array($officer_email)) {
                    $officer_email = explode(',', $officer_email);
                }
                $officer_email = array_unique(array_map('trim', $officer_email));
                Mail::to($officer_email)->queue(new ProjectAppEmail($details));
                $notificationData = [
                    'notification_type' => 1,
                    'module_type' => 7,
                    'notification_message' => $message,
                    'mobile_notification' => json_encode([
                        'title' => $message,
                        'message' => $notificationMessage,
                        'icon' => $img,
                        'module' => 7,
                        'style' => 'font-size: 1rem;',
                    ]),
                    'web_link' => admin_url('project_management/task/view/' . encryptId($notid)),
                    'assigned_user' => $assigned_user,
                    'created_by' => Auth::id(),
                ];
                notificationSave($notificationData);
                Session::flash('success', __('common.updated_success_msg'));
            } catch (Exception $ex) {
                report($ex);
                Session::flash('error', __('common.something_went_wrong'));
            }
            return redirect(admin_url('project_management/task/list'));
        } catch (Exception $ex) {
            report($ex);
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('project_management/task/list'));
        }
    }

    public function ExportExcel(Request $request)
    {
        try {
            $allData = $this->pro_task->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __('project.project_id'),
                __('project.task_id'),
                __('common.company_name'),
                __('common.loc_name'),
                __('common.unit_name'),
                __('common.dept_name'),
                __('project.task_title'),
                __('project.ass_per'),
                __('project.targetdate'),
                __('project.col_reviewed_by'),
                __('project.col_reviewed_date_time'),
                __('project.col_verifier_by'),
                __('project.col_verified_date_time'),
                __('project.col_approved_by'),
                __('project.col_approved_date_time'),
                __('common.status'),
            ];
            if (app()->getLocale() == 'ar') {
                $header = array_reverse($header);
            }
            $exportData = [];
            $i = 1;
            foreach ($allData as $data) {
                $export = [];
                $export[] =  $i;
                $export[] =  $data->project_unique_id;
                $export[] =  $data->task_unique_id;
                $export[] =  $data->company_name ?: '-';
                $export[] =  $data->location_name ?: '-';
                $export[] =  $data->unit_name ?: '-';
                $export[] =  $data->department_name ?: '-';
                $export[] =  $data->task_title;
                $export[] =  getEmployeename($data->assigned_to);
                $export[] =  Displaydateformat($data->target_date);
                $export[] =  $data->reviewed_by;
                $export[] =  $data->review_datetime;
                $export[] =  $data->verified_by;
                $export[] =  $data->verifier_datetime;
                $export[] =  $data->approved_by;
                $export[] =  $data->approve_datetime;
                $export[] =  strip_tags(getAtarIncStatus($data->task_status));
                if (app()->getLocale() == 'ar') {
                    $export = array_reverse($export);
                }
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload(__('project.task_excel_file_name') . '.xlsx')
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
            $allData = $this->pro_task->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __('project.project_id'),
                __('project.task_id'),
                __('common.company_name'),
                __('common.loc_name'),
                __('common.unit_name'),
                __('common.dept_name'),
                __('project.task_title'),
                __('project.ass_per'),
                __('project.targetdate'),
                __('project.col_reviewed_by'),
                __('project.col_reviewed_date_time'),
                __('project.col_verifier_by'),
                __('project.col_verified_date_time'),
                __('project.col_approved_by'),
                __('project.col_approved_date_time'),
                __('common.status'),
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => __('project.task_det'),
            );
            $mpdf = \App\Services\Pdf\PdfService::make([
                'directionality' => app()->getLocale() == 'ar' ? 'rtl' : 'ltr',
            ]);
            $mpdf->setAutoTopMargin = 'stretch';
            $mpdf->SetWatermarkText("NEOEHS", 0.2, 45);
            $mpdf->showWatermarkText = true;
            $view = view('project_management.task.pdf', $data);
            $html = $view->render();
            $mpdf->autoScriptToLang = true;
            $mpdf->autoLangToFont = true;
            $mpdf->WriteHTML($html);
            $filename = __('project.task_pdf_file');
            if (!str_ends_with(strtolower($filename), '.pdf')) {
                $filename .= '.pdf';
            }
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function Delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->pro_task->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => __('project.task_del_suc')], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => __('common.tryafter')], 406);
        }
    }
    public function Pdf(Request $request)
    {
        try {
            $task_id = decryptId($request->task_id);
            $Task_data = $this->pro_task->find($task_id);
            $project_id = $Task_data->fk_project_id;
            $Project_data = $this->projects->find($project_id);
            $log_data = $this->Task_log->CaActionget($task_id);
            $image = $this->Task_attach->imageget($task_id);
            $final_log = $this->Task_log->finalAppget($task_id);
            $verifier_log = $this->Task_log->verifierAppget($task_id);
            $approver_log = $this->Task_log->approverAppget($task_id);
            $atarPermission = PERMIS;
            $user_id = Auth::id();
            $user = Auth::user();
            $user_type = $user->role;
            $userRoleId = getUserRoleId($user_id);
            $username = getUserRoleName($user_id);
            $Designation = getUserdesignation($user_id);
            $selectedEmployee = array_filter(explode(',', (string) $Project_data->team_members));
            $employeelist2 = $this->employee
                ->select('emp_id', 'emp_name', 'user_id')
                ->where('status', 2)
                ->whereIn('user_id', $selectedEmployee)
                ->get();
            $data = array(
                'Task_data' => $Task_data,
                'Project_data' => $Project_data,
                'user_id' => $user_id,
                'user' => $user,
                'username' => $username,
                'Designation' => $Designation,
                'user_type' => $user_type,
                'employeelist2' => $employeelist2,
                'atarPermission' => $atarPermission,
                'log_data' => $log_data,
                'image' => $image,
                'final_log' => $final_log,
                'verifier_log' => $verifier_log,
                'approver_log' => $approver_log,
                'pagetitle' => __('project.pro_task'),
            );
            $mpdf = \App\Services\Pdf\PdfService::make([
                'directionality' => app()->getLocale() == 'ar' ? 'rtl' : 'ltr',
            ]);
            $mpdf->setAutoTopMargin = 'stretch';
            $view = view('project_management.task.task_pdf', $data);
            $html = $view->render();
            $mpdf->autoScriptToLang = true;
            $mpdf->autoLangToFont = true;
            $mpdf->WriteHTML($html);
            $filename = __('project.task_act_pdf_file');
            if (!str_ends_with(strtolower($filename), '.pdf')) {
                $filename .= '.pdf';
            }
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
            dd($ex);
        }
    }

    public function saveReassignDetails(Request $request)
    {
        try {
            $task_data = $this->pro_task->Reassignupdate();
            $notfid = $task_data['task_id'];
            $message = __('project.task_reass_mess');
            $img = asset('assets/images/notifcation.png');
            $notificationData = array(
                'notification_type' => 1,
                'module_type' => 7,
                'notification_message' => $message,
                'mobile_notification' => json_encode(value: array(
                    'title' => $message,
                    'message' => __('project.task_reassign_message', [
                        'user' => getUsername($task_data['task_reporter_id']),
                        'assignee' => getUsername($task_data['assigned_to']),
                        'date' => Displaydatetimeformat($task_data['target_date']),
                    ]),
                    'icon' => $img,
                    'module' => 1,
                    'style' => 'font-size: 1rem;'
                )),
                'web_link' => admin_url('project_management/task/view/' . encryptId($notfid)),
                'assigned_user' => implode(',', [$task_data['task_reporter_id'], $task_data['assigned_to']]),
                'created_by' => Auth::id(),
            );
            notificationSave($notificationData);
            Session::flash('success', __('common.updated_success_msg'));
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
            Session::flash('error', __('common.something_went_wrong'));
        }
        return redirect(admin_url('project_management/task/list'));
    }
    public function task_overdue_status_update()
    {
        try {
            $Permission = PERMIS;
            $currentDate = todayDbdate();
            $task_data = $this->pro_task
                ->where('target_date', '<',  $currentDate)
                ->whereIn('task_status', [4, 7])
                ->where(function ($query) use ($currentDate) {
                    $query->whereNull('cron_sent_data')
                        ->orWhere('cron_sent_data', '!=', $currentDate);
                })
                ->get();
            if (!$task_data->isEmpty()) {
                foreach ($task_data as $task) {
                    $taskDetails = [
                        'task_id' => $task->task_id,
                        'task_unique_id' => $task->task_unique_id,
                        'fk_project_id' => $task->fk_project_id,
                        'task_comp_id' => $task->task_comp_id,
                        'task_spec_loc_id' => $task->task_spec_loc_id,
                        'task_loc_id' => $task->task_loc_id,
                        'task_dept_id' => $task->task_dept_id,
                        'task_reporter_id' => $task->task_reporter_id,
                        'target_date' => $task->target_date,
                        'assigned_to' => $task->assigned_to,
                    ];
                    $officer_email = array_unique(array_filter(array_map('trim', (array) getMultiUseremail((array) $Permission['view_supadmin']))));
                    // Send email
                    if (!empty($officer_email)) {
                        Mail::to($officer_email)->queue(new CronProjectTaskEmail($taskDetails));
                    }
                    // Send notification
                    $message = __('project.task_over_due_mess');
                    $img = asset('assets/images/notifcation.png');
                    $notificationData = [
                        'notification_type' => 1,
                        'module_type' => 7,
                        'notification_message' => $message,
                        'mobile_notification' => json_encode([
                            'title' => $message,
                            'message' => __('project.task_overdue_notification', [
                                'reporter' => getUsername($task['task_reporter_id']),
                                'assignee' => getUsername($task['assigned_to']),
                                'date' => Displaydatetimeformat($task['target_date']),
                            ]),
                            'icon' => $img,
                            'module' => 1,
                            'style' => 'font-size: 1rem;'
                        ]),
                        'web_link' => admin_url('project_management/task/view/' . encryptId($task->task_id)),
                        'assigned_user' => implode(',', (array) $Permission['view_supadmin']),
                        'created_by' => Auth::id(),
                    ];
                    notificationSave($notificationData);
                    $this->Task_log->cronstore(
                        $taskDetails,
                        implode(',', $officer_email),
                    );
                    $taskdataupdate = $this->pro_task->cronststus($taskDetails);
                }
            }
            Session::flash('success', __('common.task_over_due_succ'));
        } catch (Exception $ex) {
            report($ex);
            Session::flash('error', __('common.tryafter'));
        }
        return redirect(admin_url('project_management/task/list'));
    }
}
