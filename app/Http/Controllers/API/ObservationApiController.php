<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin\Master\Unit;
use App\Models\Admin\Master\Company;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use App\Models\Admin\Master\Location;
use App\Models\Admin\Master\Project;
use App\Models\UserRole;
use App\Mail\ObservationEmail;
use App\Models\Admin\Master\Designation;
use App\Models\Admin\EmployeeManagement\EmployeeType;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin\Observation\Observation_Model;
use Illuminate\Support\Facades\Validator;
use Spatie\SimpleExcel\SimpleExcelWriter;
use App\Models\Admin\Observation\Observation_Category_Model;
use App\Models\Admin\Observation\Obs_images;
use App\Models\Admin\Observation\Observation_Activities_Model;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use App\Models\Admin\EmployeeManagement\Employee;
use App\Models\Admin\Observation\ObsRisk_log;
use App\Models\Admin\Observation\ObsEscalation_log;
use App\Models\Admin\Observation\ObsAction_log;
use App\Models\Admin\Observation\ObsApproval_log;
use App\Models\Admin\Observation\StatusMain;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\Admin\Observation\ObservationUpdateEmail;
use App\Mail\ObservationCaEmail;
use App\Mail\observationEPCApproval;
use App\Mail\observationPCApproval;
use App\Mail\Observation\CronObsEmail;
use App\Mail\observationSupervisoremail;

class ObservationApiController extends Controller
{

    private $observation;
    private $company;
    private $location;
    private $project;
    private $unit;
    private $UserRole;
    private $Designation;
    private $EmployeeType;
    private $observation_category;
    private $observation_activities;
    private $Obs_images;
    private $employee;
    private $ObsRisk_log;
    private $ObsEscalation_log;
    private $ObsAction_log;
    private $ObsApproval_log;
    private $StatusMain;
    public function __construct()
    {

        $this->observation = new Observation_Model();
        $this->company = new Company();
        $this->unit = new Unit();
        $this->location = new Location();
        $this->project = new Project();

        $this->UserRole = new UserRole();
        $this->Designation = new Designation();
        $this->EmployeeType = new EmployeeType();
        $this->observation_category = new Observation_Category_Model();
        $this->observation_activities = new Observation_Activities_Model();
        $this->Obs_images = new Obs_images();
        $this->employee = new Employee();
        $this->ObsRisk_log = new ObsRisk_log();
        $this->ObsEscalation_log = new ObsEscalation_log();
        $this->ObsAction_log = new ObsAction_log();
        $this->ObsApproval_log = new ObsApproval_log();
        $this->StatusMain = new StatusMain();
    }


    public function Add()
    {
        try {
            $companyList = $this->company->CompanyList();
            $locationList = $this->location
                ->select('id', 'location_name')
                ->where('status', '1')
                ->get();
            $unitList = $this->unit
                ->select('id', 'unit_name')
                ->where('status', '1')
                ->get();
            $ProjectList = $this->project->ProjectList();
            $observation_category = $this->observation_category
                ->select('hse_id', 'hse_cat')
                ->where('hse_status', '1')
                ->get();
            $observation_activities = $this->observation_activities
                ->select('hse_id', 'hse_type')
                ->where('hse_type_status', '1')
                ->get();
            $user_id = Auth::id();
            $user = Auth::user();
            $userRole = getUserRoleName($user_id);
            $username = getUsername($user_id);
            $Designation = getUserdesignation($user->designation_id);
            $currentDateTime = Displaydatetimeformat(Carbon::now()
                ->setTimezone('Asia/Kolkata')
                ->format('Y-m-d H:i:s'));
            $risk_rating = [
                '1' => 'Low',
                '2' => 'Medium',
                '3' => 'High',
            ];
            $data = [
                'companyList' => $companyList,
                'locationList' => $locationList,
                'unitList' => $unitList,
                'ProjectList' => $ProjectList,
                'username' => $username,
                'user_id' => $user_id,
                'user' => $user,
                'userRole' => $userRole,
                'risk_rating' => $risk_rating,
                'currentDateTime' => $currentDateTime,
                'Designation' => $Designation,
                'observation_category' => $observation_category,
                'observation_activities' => $observation_activities,
            ];
            return response()->json([
                'status' => true,
                'message' => 'Observation Add Data',
                'data' => $data
            ], 200);
        } catch (\Exception $ex) {
            return response()->json([
                'status' => false,
                'message' => $ex->getMessage(),
                'line' => $ex->getLine(),
                'file' => $ex->getFile(),
                'trace' => $ex->getTraceAsString()
            ], 500);
        }
    }

// public function store(Request $request)
// {

//     try {
//         $obsData = $this->observation->store();
//         $this->ObsRisk_log->store(
//             $obsData->obs_auto_id
//         );
//         if ($request->hasFile('useeafterfix')) {
//             foreach ($request->file('useeafterfix') as $file) {
//                 $fileName = time().'_'.$file->getClientOriginalName();
//                 $fileExt = $file->getClientOriginalExtension();
//                 $fileSize = $file->getSize();
//                 $fileType = $file->getMimeType();
//                 $filePath = 'uploads/observation/';
//                 $file->move(
//                     public_path($filePath),
//                     $fileName
//                 );
//                 $this->Obs_images->store_image(
//                     $obsData->obs_auto_id,
//                     $fileName,
//                     $fileExt,
//                     $fileSize,
//                     $filePath,
//                     $fileType
//                 );
//             }
//         }
//         return response()->json([
//             'status' => true,
//             'message' => 'Observation Added Successfully',
//             'data' => $obsData
//         ]);
//     } catch (\Exception $ex) {
//         return response()->json([
//             'status' => false,
//             'message' => $ex->getMessage(),
//             'line' => $ex->getLine(),
//             'file' => $ex->getFile()
//         ], 500);
//     }
// }


public function store(Request $request)
{

    try {
        $obsData = $this->observation->store();
        $this->ObsRisk_log->store(
            $obsData->obs_auto_id
        );

        if ($request->hasFile('useeafterfix')) {

            foreach ($request->file('useeafterfix') as $file) {

                $fileName =
                    time().'_'.$file->getClientOriginalName();

                $fileExt =
                    $file->getClientOriginalExtension();

                $fileSize =
                    $file->getSize();

                $fileType =
                    $file->getMimeType();

                $filePath =
                    'uploads/observation/';

                $file->move(
                    public_path($filePath),
                    $fileName
                );

                $this->Obs_images->store_image(

                    $obsData->obs_auto_id,

                    $fileName,

                    $fileExt,

                    $fileSize,

                    $filePath,

                    $fileType
                );
            }
        }

        if ($request->action_type != 0) {

            $observation_category =
                $this->observation_category
                    ->find(
                        decryptId($request->obs_cat_id)
                    );

            // $hse_type =
            //     getObservationTypeName(
            //         $request->obs_type_id
            //     );

            // $obs_risk_id =
            //     getRiskratingname(
            //         decryptId($request->obs_risk_id)
            //     );

            $notfid = $obsData->obs_auto_id;
            $details = [
                'obs_id' => $obsData->obs_id,
                'obs_reporter_id' =>
                    $obsData->obs_reporter_id,
                'obs_reporter_desg_id' =>
                    $obsData->obs_reporter_desg_id,
                'obs_report_datetime' =>
                    $obsData->obs_report_datetime,
                'obs_comp_id' =>
                    $obsData->obs_comp_id,
                'obs_area_id' =>
                    $obsData->obs_area_id,
                'obs_building_id' =>
                    $obsData->obs_building_id,
                'obs_dept_id' =>
                    $obsData->obs_dept_id,
                'obs_project_id' =>
                    $obsData->obs_project_id,
                'obs_cat_id' =>
                    $observation_category->hse_cat,
                // 'obs_type_id' =>
                //     $hse_type,

                // 'obs_risk_id' =>
                //     $obs_risk_id,
                'created_at' =>
                    $obsData->created_at,
                'web_link' =>
                    admin_url(
                        'observation/view/' .
                        encryptId($notfid)
                    ),
            ];


            $Permission =PERMIS;
            $employeeData =
                getMulEmpIds(
                    $Permission['view_ad']
                );
            $assignedUsers =
                array_unique($employeeData);
            $officer_email =
                getUseremail(
                    $assignedUsers
                );
            Mail::to($officer_email)
                ->queue(
                    new ObservationEmail(
                        $details
                    )
                );

            /*
            |--------------------------------------------------------------------------
            | NOTIFICATION MESSAGE
            |--------------------------------------------------------------------------
            */

            $message =
                'New Observation has been created';

            $img =
                asset(
                    'assets/images/notifcation.png'
                );

            $mobileData = [
                'title' => $message,
                'message' =>
                    getUsername(
                        $details['obs_reporter_id']
                    ) .
                    ' has created a New Observation on ' .
                    displaydateformat(
                        $details['created_at']
                    ) .
                    ' and Reported Date & Time ' .
                    Displaydatetimeformat(
                        $details['obs_report_datetime']
                    ),
                'icon' => $img,
                'module' => 1,
                'style' => 'font-size: 1rem;'
            ];
            /*
            |--------------------------------------------------------------------------
            | SAVE NOTIFICATION
            |--------------------------------------------------------------------------
            */
            $notificationData = [
                'notification_type' => 1,
                'module_type' => 1,
                'notification_message' =>
                    $message,
                'mobile_notification' =>
                    json_encode($mobileData),
                'web_link' =>
                    'observation/view/' .
                    encryptId($notfid),
                'assigned_user' =>
                    implode(
                        ',',
                        $assignedUsers
                    ),
                'created_by' =>
                    Auth::id(),
            ];
            notificationSave(
                $notificationData
            );
            /*
            |--------------------------------------------------------------------------
            | MOBILE PUSH NOTIFICATION
            |--------------------------------------------------------------------------
            */

            foreach (
                $assignedUsers as $userId
            ) {

                mobilePushNotification(
                    $userId,
                    $mobileData
                );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | COMMIT
        |--------------------------------------------------------------------------
        */

        DB::commit();

        return response()->json([

            'status' => true,

            'message' =>
                'Observation Added Successfully',

            'data' => $obsData

        ], 200);

    } catch (\Exception $ex) {

        DB::rollback();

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


public function observationList(Request $request)
{
    try {
        $user = Auth::guard('api')->user();
        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthenticated'
            ], 401);
        }
        $observationList =
            $this->observation
                ->apilist();
        return response()->json([
            'status' => true,
            'message' => 'Observation List',
            'count' => count($observationList),
            'data' => $observationList
        ], 200);

    } catch (\Exception $ex) {
        return response()->json([
            'status' => false,
            'message' => $ex->getMessage(),
            'line' => $ex->getLine(),
            'file' => $ex->getFile()
        ], 500);
    }
}

public function deleteObservation(Request $request)
{
    try {
        $user = Auth::guard('api')->user();
        if (!$user) {

            return response()->json([
                'status' => false,
                'message' => 'Unauthenticated'
            ], 401);
        }
        if (empty($request->id)) {
            return response()->json([
                'status' => false,
                'message' => 'Observation ID is required'
            ], 400);

        }
        $id = $request->id;
        $delete = $this->observation->deleterecord($id);
        if ($delete) {
            return response()->json([
                'status' => true,
                'message' => 'Observation deleted successfully'
            ], 200);
        }
        return response()->json([
            'status' => false,
            'message' => 'Observation not found'
        ], 404);

    } catch (\Exception $ex) {
        return response()->json([
            'status' => false,
            'message' => $ex->getMessage(),
            'line' => $ex->getLine()
        ], 500);

    }
}
public function viewObservation($id)
{
    try {

        $user = Auth::guard('api')->user();

        if (!$user) {

            return response()->json([
                'status' => false,
                'message' => 'Unauthenticated'
            ], 401);

        }

        $obs_auto_id = $id;

        $observationData = $this->observation->find($obs_auto_id);

        if (!$observationData) {

            return response()->json([
                'status' => false,
                'message' => 'Observation not found'
            ], 404);

        }

        $observation_category = $this->observation_category
            ->find($observationData->obs_cat_id);

        $hse_type = $this->observation_activities
            ->where('hse_id', $observationData->obs_type_id)
            ->pluck('hse_type')
            ->first();

        $image = $this->Obs_images->view($obs_auto_id);

        $risk_rating = [
            '1' => 'Low',
            '2' => 'Medium',
            '3' => 'High',
            '' => ''
        ];

        $risk_name = $risk_rating[$observationData->obs_risk_id] ?? 'Unknown';

        $employeeList = $this->employee->getEmployeesByRole();

        $obslogstatus = $this->ObsEscalation_log
            ->selectData($obs_auto_id);

        $obscastatus = $this->ObsAction_log
            ->selectOne($obs_auto_id);

        $actionimage = $this->Obs_images
            ->actionimg($obs_auto_id);

        $getObsApproval = $this->ObsApproval_log
            ->actionviewdata($obs_auto_id);

        $getObsfinalApproval = $this->ObsApproval_log
            ->finalactionviewdata($obs_auto_id);

        return response()->json([

            'status' => true,
            'message' => 'Observation View',

            'data' => [

                'observationData' => $observationData,
                'risk_rating' => $risk_name,
                'observationtype' => $hse_type,
                'image' => $image,
                'observationcat' => $observation_category->hse_cat ?? '',
                'employeeList' => $employeeList,
                'obslogstatus' => $obslogstatus,
                'actionimage' => $actionimage,
                'getObsApproval' => $getObsApproval,
                'obscastatus' => $obscastatus,
                'getObsfinalApproval' => $getObsfinalApproval,
                'user_type' => $user->role,
                'user_id' => $user->id,
                'obsPermission' => PERMIS,

            ]

        ], 200);

    } catch (\Exception $error) {

        return response()->json([
            'status' => false,
            'message' => $error->getMessage(),
            'line' => $error->getLine()
        ], 500);

    }
}
}

