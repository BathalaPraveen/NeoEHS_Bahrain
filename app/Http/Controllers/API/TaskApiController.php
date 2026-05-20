<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Project_Management\Project_Task_Model;
use App\Models\Admin\EmployeeManagement\Employee;
use App\Models\Admin\Master\Project;
use App\Models\Admin\Master\Company;
use App\Models\Admin\Master\Department;
use App\Models\Admin\Master\Unit;
use App\Models\Admin\Master\Location;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;
use App\Mail\Project\ProjectTaskAssEmail;
use Illuminate\Support\Facades\Mail;
class TaskApiController extends Controller
{
    private $employee;
    private $task_project;
    private $Project_MAS;
    private $company;
     private $location;
    private $unit;
    private $department;
    public function __construct()
    {
        $this->task_project = new Project_Task_Model();
        $this->employee = new Employee();
        $this->Project_MAS = new Project();
        $this->company = new Company();
        $this->unit = new Unit();
        $this->department = new Department();
        $this->location = new Location();
    }
 public function assigntask()
{
    try {
        $user = Auth::user();
        $companyList = $this->company
            ->select('id', 'company_name')
            ->where('status', 1)
            ->get();
        $unitList = $this->unit
            ->select('id', 'unit_name')
            ->where('status', 1)
            ->get();
        $projectList = $this->Project_MAS
            ->select('id', 'project_name')
            ->where('status', 1)
            ->get();
        $allemployee = $this->employee
            ->select('user_id', 'emp_name')
            ->where('status', 2)
            ->get();
        return response()->json([
            'status' => true,
            'message' => 'Assign task data fetched successfully',
            'data' => [
                'ProjectList' => $projectList,
                'allemployee' => $allemployee,
                'companyList' => $companyList,
                'unitList' => $unitList,
                'user_id' => $user->id,
                'user_type' => $user->designation_id,
                'username' => getUserRoleName($user->id),
                'Designation' => getUserdesignation($user->id),
                'currentDateTime' => Carbon::now()
                    ->setTimezone('Asia/Kolkata')
                    ->format('Y-m-d H:i:s'),
            ]
        ], 200);
    } catch (Exception $ex) {
        return response()->json([
            'status' => false,
            'message' => $ex->getMessage(),
            'line' => $ex->getLine(),
            'file' => $ex->getFile()
        ], 500);
    }
}
public function task_store(Request $request)
{
    try {
        $user = Auth::guard('api')->user();
        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthenticated'
            ], 401);
        }
        // Store Tasks
        $tasks = $this->task_project->store();
        if (empty($tasks)) {
            return response()->json([
                'status' => false,
                'message' => 'Task not created'
            ], 400);
        }
        foreach ($tasks as $task) {
            $task_find = $this->task_project
                ->find($task['task_id']);
            $details = [
                'task_id' =>
                    $task['task_id'],
                'task_unique_id' =>
                    $task_find->task_unique_id,
                'task_reporter_id' =>
                    $task['task_reporter_id'],
                'task_reporter_desg_id' =>
                    $task['task_reporter_desg_id'],
                'task_reporter_datetime' =>
                    $task['task_reporter_datetime'],
                'company_id' =>
                    $task['task_com_id'],
                'plant_id' =>
                    $task['task_loc_id'],
                'location_id' =>
                    $task['task_spec_loc_id'],
                'department' =>
                    $task['task_dept_id'],
                'task_title' =>
                    $task['task_title'],
                'task_description' =>
                    $task['task_description'],
                'target_date' =>
                    $task['target_date'],
                'assigned_to' =>
                    $task['assigned_to'],
            ];
            // Assigned Users
            $emplist = [];
            if (!empty($task['assigned_to'])) {
                $emplist = is_array($task['assigned_to'])
                    ? $task['assigned_to']
                    : explode(',', $task['assigned_to']);
            }
            $assignedUsers = array_unique($emplist);
            // Email
            $officer_email =
                getUseremail($assignedUsers);
            if (!is_array($officer_email)) {
                $officer_email =
                    explode(',', $officer_email);
            }
            $officer_email = array_unique(
                array_map('trim', $officer_email)
            );
            if (!empty($officer_email)) {
                Mail::to($officer_email)
                    ->queue(
                        new ProjectTaskAssEmail($details)
                    );
            }
            // Notification
            $notfid = $task['task_id'];
            $message =
                'Activity of the CA has been assigned';
            $img = asset(
                'assets/images/notifcation.png'
            );
            $notificationMessage =
                getUsername(
                    $task['task_reporter_id']
                ) .
                ' has been assigned CA to ' .
                getEmpUsername(
                    $task['assigned_to']
                ) .
                ' and Target Date to complete CA ' .
                Displaydatetimeformat(
                    $task['target_date']
                );
            $notificationData = [
                'notification_type' => 1,
                'module_type' => 7,
                'notification_message' =>
                    $message,
                'mobile_notification' =>
                    json_encode([
                        'title' =>
                            $message,
                        'message' =>
                            $notificationMessage,
                        'icon' =>
                            $img,
                        'module' => 7,
                        'style' =>
                            'font-size: 1rem;'
                    ]),
                'web_link' =>
                    admin_url(
                        'project_management/task/view/' .
                        encryptId($notfid)
                    ),
                'assigned_user' =>
                    implode(',', $assignedUsers),
                'created_by' =>
                    Auth::id(),
            ];
            notificationSave($notificationData);
            // Mobile Push Notification
            $mobileData = [
                'title' =>
                    $message,
                'message' =>
                    $notificationMessage,
                'icon' =>
                    $img,
                'module' => 7,
                'style' =>
                    'font-size: 1rem;'
            ];
            if (!empty($assignedUsers)) {
                foreach ($assignedUsers as $userId) {
                    mobilePushNotification(
                        $userId,
                        $mobileData
                    );
                }
            }
        }
        return response()->json([
            'status' => true,
            'message' =>
                'Task created successfully',
            'data' => $tasks
        ], 200);
    } catch (\Exception $ex) {
        return response()->json([
            'status' => false,
            'message' =>
                $ex->getMessage(),
            'line' =>
                $ex->getLine(),
            'file' =>
                $ex->getFile()
        ], 500);
    }
}
}
