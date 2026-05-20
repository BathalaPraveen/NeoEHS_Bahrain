<?php
namespace App\Http\Controllers\API;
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
                        time() . '_' . $file->getClientOriginalName();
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
                $Permission = PERMIS;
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
                foreach (
                    $assignedUsers as $userId
                ) {
                    mobilePushNotification(
                        $userId,
                        $mobileData
                    );
                }
            }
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
    public function edit($obs_auto_id)
    {
        try {
            $user = Auth::guard('api')->user();
            $id = $obs_auto_id;
            $observationData = $this->observation->find($id);
            if (!$observationData) {
                return response()->json([
                    'status' => false,
                    'message' => 'Observation not found'
                ], 404);
            }
            // Fix invalid dates
            if (
                isset($observationData->obs_date) &&
                (
                    $observationData->obs_date == '1970-01-01' ||
                    $observationData->obs_date == '0000-00-00' ||
                    empty($observationData->obs_date)
                )
            ) {
                $observationData->obs_date = null;
            }
            $risk_rating = [
                '1' => 'Low',
                '2' => 'Medium',
                '3' => 'High',
            ];
            $companyList = $this->company
                ->select('id', 'company_name')
                ->where('status', '1')
                ->get();
            $observationtype = $this->observation_activities
                ->select('hse_id', 'hse_type')
                ->where('hse_type_status', '1')
                ->get();
            $observationcat = $this->observation_category
                ->select('hse_id', 'hse_cat')
                ->where('hse_status', '1')
                ->get();
            $ProjectList = $this->project
                ->select('id', 'project_name')
                ->where('status', '1')
                ->get();
            $observationimage = $this->Obs_images
                ->where('fk_obs_main_id', $id)
                ->get(['obs_att_id', 'obs_file_path']);
            $Designation = getUserdesignation($user->designation_id);
            $data = [
                'observationData' => $observationData,
                'companyList' => $companyList,
                'risk_rating' => $risk_rating,
                'observationtype' => $observationtype,
                'ProjectList' => $ProjectList,
                'Designation' => $Designation,
                'observationcat' => $observationcat,
                'observationimage' => $observationimage,
            ];
            return response()->json([
                'status' => true,
                'message' => 'Observation edit data fetched successfully',
                'data' => $data
            ], 200);
        } catch (\Exception $error) {
            return response()->json([
                'status' => false,
                'message' => $error->getMessage(),
                'line' => $error->getLine(),
                'file' => $error->getFile(),
            ], 500);
        }
    }
    public function update(Request $request, $obs_auto_id)
    {
        try {
            $user = Auth::guard('api')->user();
            $id = $obs_auto_id;
            $observation = $this->observation->find($id);
            if (!$observation) {
                return response()->json([
                    'status' => false,
                    'message' => 'Observation not found'
                ], 404);
            }
            $this->observation->updateobservation($id);
            $this->ObsRisk_log->updateobservation($id);
            if ($request->hasFile('obs_image')) {
                foreach ($request->file('obs_image') as $key => $file) {
                    $fileName = time() . '_' . $file->getClientOriginalName();
                    $fileExt  = $file->getClientOriginalExtension();
                    $fileSize = $file->getSize();
                    $fileType = $file->getMimeType();
                    $filePath = 'uploads/observation/' . $fileName;
                    $file->move(public_path('uploads/observation'), $fileName);
                    if (!empty($request->obs_att_id[$key])) {
                        $this->Obs_images->updates(
                            $id,
                            $request->obs_att_id[$key],
                            $fileName,
                            $fileExt,
                            $fileSize,
                            $filePath,
                            $fileType
                        );
                    } else {
                        $this->Obs_images->store_image(
                            $id,
                            $fileName,
                            $fileExt,
                            $fileSize,
                            $filePath,
                            $fileType
                        );
                    }
                }
            }
            $Permission = PERMIS;
            $observationdata = $this->observation->find($id);
            $risk_rating = [
                '1' => 'Low',
                '2' => 'Medium',
                '3' => 'High',
            ];
            $obs_risk_id = $risk_rating[$observationdata['obs_risk_id']] ?? '';
            $observation_category = $this->observation_category->find($observationdata->obs_cat_id);
            $hse_type = $this->observation_activities->where('hse_id', $observationdata->obs_type_id)->pluck('hse_type')->first();
            if ($request->action_type != 0) {
                $details = [
                    'obs_id' => $observationdata->obs_id,
                    'created_by' => $observationdata->created_by,
                    'obs_reporter_id' => $observationdata->obs_reporter_id,
                    'obs_reporter_desg_id' => $observationdata->obs_reporter_desg_id,
                    'obs_report_datetime' => $observationdata->obs_report_datetime,
                    'obs_comp_id' => $observationdata->obs_comp_id,
                    'obs_area_id' => $observationdata->obs_area_id,
                    'obs_building_id' => $observationdata->obs_building_id,
                    'obs_dept_id' => $observationdata->obs_dept_id,
                    'obs_project_id' => $observationdata->obs_project_id,
                    'obs_cat_id' => $observation_category->hse_cat ?? '',
                    'obs_type_id' => $hse_type,
                    'obs_risk_id' => $obs_risk_id,
                    'updated_at' => $observation_category->updated_at ?? '',
                ];
                $employeeData = getMulEmpIds($Permission['view_ad']);
                // $sup_admin = getMulEmpIds($Permission['view_supadmin']);
                $employeeIds = $employeeData;
                $assignedUsers = array_unique(
                    $employeeIds
                );
                $officer_email = getUseremail($assignedUsers);
                // Mail::to($officer_email)->queue(new ObservationUpdateEmail($details));
                // Notification
                $notfid = $id;
                $message = 'Observation has been updated';
                $img = asset('assets/images/notifcation.png');
                $notificationData = array(
                    'notification_type' => 1,
                    'module_type' => 1,
                    'notification_message' => $message,
                    'mobile_notification' => json_encode(value: array(
                        'title' => $message,
                        'message' => getUsername($details['obs_reporter_id']) . ' has updated a Observation on ' . displaydateformat($details['updated_at']) . ' and
                    Reported Date & Time ' .
                            Displaydatetimeformat($details['obs_report_datetime']),
                        'icon' => $img,
                        'module' => 1,
                        'style' => 'font-size: 1rem;'
                    )),
                    'web_link' => admin_url('observation/view/' . encryptId($notfid)),
                    'assigned_user' => implode(',', $assignedUsers),
                    'created_by' => Auth::id(),
                    'updated_by' => Auth::id(),
                );
                notificationSave($notificationData);
                $mobileData = [
                    'title' => $message,
                    'message' => getUsername($details['obs_reporter_id']) .
                        ' has updated a Observation on ' .
                        displaydateformat($details['updated_at']) .
                        ' and Reported Date & Time ' .
                        Displaydatetimeformat($details['obs_report_datetime']),
                    'icon' => $img,
                    'module' => 1,
                    'style' => 'font-size: 1rem;'
                ];
                foreach ($assignedUsers as $userId) {
                    mobilePushNotification($userId, $mobileData);
                }
            }
            return response()->json([
                'status' => true,
                'message' => 'Observation updated successfully'
            ], 200);
        } catch (\Exception $error) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'message' => $error->getMessage(),
                'line' => $error->getLine(),
                'file' => $error->getFile(),
            ], 500);
        }
    }
    public function saveStatus(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json([
                    'status' => false,
                    'message' => 'Unauthenticated'
                ], 401);
            }
            $rules = [
                'obs_auto_id' => 'required',
                'obs_risk_id' => 'required',
                'obs_assigner_id' => 'required',
                'obs_assigner_target_date' => 'required',
                'assigner_desc' => 'required',
            ];
            $messages = [
                'obs_auto_id.required' => 'Observation ID is required.',
                'obs_risk_id.required' => 'Risk Rating is required.',
                'obs_assigner_id.required' => 'Assignee is required.',
                'obs_assigner_target_date.required' => 'Target Date is required.',
                'assigner_desc.required' => 'Remarks is required.',
            ];
            $validator = Validator::make(
                $request->all(),
                $rules,
                $messages
            );
            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => $validator->errors()->first(),
                    'errors' => $validator->errors()
                ], 422);
            }
            $id = $request->obs_auto_id;
            // Update Observation
            $updateData = [
                'obs_risk_id' => $request->obs_risk_id,
                'obs_assigner_id' => $request->obs_assigner_id,
                'obs_final_tar_date_time' => $request->obs_assigner_target_date,
                'obs_assigner_desc' => $request->assigner_desc,
                'updated_by' => $user->id,
            ];
            $data = $this->observation->observationstatus($id);
            $details = $this->ObsEscalation_log->observationstatus($id);
            $Riskdetails = $this->ObsRisk_log->observationstatus($id);
            $observationdata = $this->observation->find($id);
            $this->observation
                ->where('obs_auto_id', $id)
                ->update($updateData);
            // Get Observation Data
            if (!$observationdata) {
                return response()->json([
                    'status' => false,
                    'message' => 'Observation not found'
                ], 404);
            }
            // Risk Rating
            $risk_rating = [
                '1' => 'Low',
                '2' => 'Medium',
                '3' => 'High',
            ];
            $obs_risk_id =
                $risk_rating[$observationdata->obs_risk_id] ?? 'Unknown';
            // Category
            $observation_category =
                $this->observation_category
                ->find($observationdata->obs_cat_id);
            // HSE Type
            $hse_type =
                $this->observation_activities
                ->where('hse_id', $observationdata->obs_type_id)
                ->value('hse_type');
            // Email & Notification Details
            $details = [
                'obs_id' => $observationdata->obs_id,
                'obs_reporter_id' => $observationdata->obs_reporter_id,
                'obs_reporter_desg_id' => $observationdata->obs_reporter_desg_id,
                'obs_report_datetime' => $observationdata->obs_report_datetime,
                'obs_comp_id' => $observationdata->obs_comp_id,
                'obs_area_id' => $observationdata->obs_area_id,
                'obs_building_id' => $observationdata->obs_building_id,
                'obs_dept_id' => $observationdata->obs_dept_id,
                'obs_project_id' => $observationdata->obs_project_id,
                'obs_cat_id' => $observation_category->hse_cat ?? '',
                'obs_type_id' => $hse_type,
                'obs_risk_id' => $obs_risk_id,
                'obs_final_tar_date_time' => $observationdata->obs_final_tar_date_time,
                'obs_assigner_id' => $observationdata->obs_assigner_id,
                'obs_assigner_desc' => $observationdata->obs_assigner_desc,
                'supperviser_reporter_id' => $observationdata->obs_supervisor_id,
            ];
            // Send Mail
            $officer_email =
                getUseremail([$details['obs_assigner_id']]);
            if (!empty($officer_email)) {
                Mail::to($officer_email)
                    ->queue(new observationSupervisoremail($details));
            }
            // Notification
            $message = 'Activity of the CA has been assigned';
            $img = asset('assets/images/notifcation.png');
            $notfid = $id;
            $notificationData = array(
                'notification_type' => 1,
                'module_type' => 1,
                'notification_message' => $message,
                'mobile_notification' => json_encode(value: array(
                    'title' => $message,
                    'message' => getUsername($details['supperviser_reporter_id']) . ' has been assigned CA to ' . getUsername($details['obs_assigner_id']) . ' and
                        Target Date to complete CA' .
                        Displaydatetimeformat($details['obs_final_tar_date_time']),
                    'icon' => $img,
                    'module' => 1,
                    'style' => 'font-size: 1rem;'
                )),
                'web_link' => admin_url('observation/view/' . $notfid),
                'assigned_user' => implode(',', [$details['obs_assigner_id']]),
                'updated_by' => Auth::id(),
                'created_by' => Auth::id(),
            );
            notificationSave($notificationData);
            $mobileData = [
                'title' => $message,
                'message' => getUsername($details['obs_reporter_id']) .
                    ' has updated a Observation on ' .
                    displaydateformat($details['updated_at']) .
                    ' and Reported Date & Time ' .
                    Displaydatetimeformat($details['obs_report_datetime']),
                'icon' => $img,
                'module' => 1,
                'style' => 'font-size: 1rem;'
            ];
            mobilePushNotification(
                $details['obs_assigner_id'],
                $mobileData
            );
            return response()->json([
                'status' => true,
                'message' => 'Observation status updated successfully'
            ], 200);
        } catch (\Exception $ex) {
            return response()->json([
                'status' => false,
                'message' => $ex->getMessage(),
                'line' => $ex->getLine()
            ], 500);
        }
    }
    public function saveCADetails(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json([
                    'status' => false,
                    'message' => 'Unauthenticated'
                ], 401);
            }
            // Validation
            $rules = [
                'obs_auto_id' => 'required',
                'obs_assigner_desc' => 'required',
            ];
            $messages = [
                'obs_auto_id.required' => 'Observation ID is required.',
                'obs_assigner_desc.required' => 'Description is required.',
            ];
            $validator = Validator::make(
                $request->all(),
                $rules,
                $messages
            );
            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => $validator->errors()->first(),
                    'errors' => $validator->errors()
                ], 422);
            }
            $Permission = PERMIS;
            $id = $request->obs_auto_id;
            // Observation Action
            $data = $this->observation->observationaction($id);
            // CA Log ID
            $ca_log_id = $this->ObsAction_log
                ->observationstatus($id);
            // Upload Images
            if ($request->hasFile('useeafterfix')) {
                $files = $request->file('useeafterfix');
                $destinationPath =
                    public_path('uploads/observations/');
                if (!File::exists($destinationPath)) {
                    File::makeDirectory(
                        $destinationPath,
                        0777,
                        true,
                        true
                    );
                }
                if (is_array($files)) {
                    foreach ($files as $file) {
                        $fileName =
                            Str::uuid()->toString() .
                            '.' .
                            $file->getClientOriginalExtension();
                        $fileExt =
                            $file->getClientOriginalExtension();
                        $fileSize = $file->getSize();
                        $fileType = $file->getMimeType();
                        $file->move(
                            $destinationPath,
                            $fileName
                        );
                        $filePath =
                            'uploads/observations/' .
                            $fileName;
                        $this->Obs_images->store_action(
                            $id,
                            $ca_log_id,
                            $fileName,
                            $fileExt,
                            $fileSize,
                            $filePath,
                            $fileType
                        );
                    }
                }
            }
            // Observation Data
            $observationdata = $this->observation
                ->where('obs_auto_id', $id)
                ->first();
            if (!$observationdata) {
                return response()->json([
                    'status' => false,
                    'message' => 'Observation not found'
                ], 404);
            }
            // Risk Rating
            $risk_rating = [
                '1' => 'Low',
                '2' => 'Medium',
                '3' => 'High',
            ];
            $obs_risk_id =
                $risk_rating[$observationdata->obs_risk_id]
                ?? 'Unknown';
            // Category
            $observation_category =
                $this->observation_category
                ->find($observationdata->obs_cat_id);
            // HSE Type
            $hse_type =
                $this->observation_activities
                ->where(
                    'hse_id',
                    $observationdata->obs_type_id
                )
                ->value('hse_type');
            // Details
            $details = [
                'obs_id' => $observationdata->obs_id,
                'obs_reporter_id' => $observationdata->obs_reporter_id,
                'obs_reporter_desg_id' => $observationdata->obs_reporter_desg_id,
                'obs_report_datetime' => $observationdata->obs_report_datetime,
                'obs_comp_id' => $observationdata->obs_comp_id,
                'obs_area_id' => $observationdata->obs_area_id,
                'obs_building_id' => $observationdata->obs_building_id,
                'obs_dept_id' => $observationdata->obs_dept_id,
                'obs_project_id' => $observationdata->obs_project_id,
                'obs_cat_id' => $observation_category->hse_cat ?? '',
                'obs_type_id' => $hse_type,
                'obs_risk_id' => $obs_risk_id,
                'obs_final_tar_date_time' => $observationdata->obs_final_tar_date_time,
                'obs_assigner_id' => $observationdata->obs_assigner_id,
                'obs_assigner_desc' => $observationdata->obs_assigner_desc,
            ];
            // Verifiers
            $verifier = getMulEmpIds(
                $Permission['verifier']
            );
            $assignedUsers = array_unique(
                array_merge($verifier)
            );
            // Mail
            $officer_email =
                getUseremail($assignedUsers);
            if (!empty($officer_email)) {
                Mail::to($officer_email)
                    ->queue(
                        new observationCaemail($details)
                    );
            }
            // Notification
            $message = 'Waiting for Verifier approve';
            $img = asset(
                'assets/images/notifcation.png'
            );
            $notificationData = [
                'notification_type' => 1,
                'module_type' => 1,
                'notification_message' => $message,
                'mobile_notification' => json_encode([
                    'title' => $message,
                    'message' =>
                    getUsername(
                        $details['obs_reporter_id']
                    ) .
                        ' has been assigned CA to ' .
                        getUsername(
                            $details['obs_assigner_id']
                        ) .
                        ' and Target Date to complete CA ' .
                        Displaydatetimeformat(
                            $details['obs_final_tar_date_time']
                        ) .
                        ' Verifier has been waiting to approve',
                    'icon' => $img,
                    'module' => 1,
                    'style' => 'font-size: 1rem;'
                ]),
                'assigned_user' =>
                implode(',', $assignedUsers),
                'updated_by' => $user->id,
                'created_by' => $user->id,
            ];
            notificationSave($notificationData);
            $mobileData = [
                'title' => $message,
                'message' =>
                    getUsername(
                        $details['obs_reporter_id']
                    ) .
                    ' has been assigned CA to ' .
                    getUsername(
                        $details['obs_assigner_id']
                    ) .
                    ' and Target Date to complete CA ' .
                    Displaydatetimeformat(
                        $details['obs_final_tar_date_time']
                    ) .
                    ' Verifier has been waiting to approve',
                'icon' => $img,
                'module' => 1,
                'style' => 'font-size: 1rem;'
            ];
            foreach ($assignedUsers as $userId) {
                mobilePushNotification(
                    $userId,
                    $mobileData
                );
            }
            return response()->json([
                'status' => true,
                'message' => 'CA Details updated successfully'
            ], 200);
        } catch (\Exception $ex) {
            Log::error(
                'Error in saveCADetails: ' .
                    $ex->getMessage()
            );
            return response()->json([
                'status' => false,
                'message' => $ex->getMessage(),
                'line' => $ex->getLine()
            ], 500);
        }
    }
    public function saveApproveDetails(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json([
                    'status' => false,
                    'message' => 'Unauthenticated'
                ], 401);
            }
            $rules = [
                'obs_auto_id' => 'required',
                'obs_hsse_es_type_id' => 'required',
            ];
            $messages = [
                'obs_auto_id.required' => 'Observation ID is required.',
                'obs_hsse_es_type_id.required' => 'Description is required.',
            ];
            $validator = Validator::make(
                $request->all(),
                $rules,
                $messages
            );
            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => $validator->errors()->first(),
                    'errors' => $validator->errors()
                ], 422);
            }
            $Permission = PERMIS;
            $id = $request->obs_auto_id;
            // Update Approval
            $data = $this->observation
                ->observatioapprove($id);
            // Approval Log
            $ca_log_id = $this->ObsApproval_log
                ->observatioapprove($id);
            // Observation Data
            $observationdata = $this->observation
                ->where('obs_auto_id', $id)
                ->first();
            if (!$observationdata) {
                return response()->json([
                    'status' => false,
                    'message' => 'Observation not found'
                ], 404);
            }
            // Category
            $observation_category =
                $this->observation_category
                ->find($observationdata->obs_cat_id);
            // HSE Type
            $hse_type =
                $this->observation_activities
                ->where(
                    'hse_id',
                    $observationdata->obs_type_id
                )
                ->value('hse_type');
            // Risk Rating
            $risk_rating = [
                '1' => 'Low',
                '2' => 'Medium',
                '3' => 'High',
            ];
            $obs_risk_id =
                $risk_rating[$observationdata->obs_risk_id]
                ?? 'Unknown';
            // Details
            $details = [
                'obs_id' => $observationdata->obs_id,
                'obs_reporter_id' => $observationdata->obs_reporter_id,
                'obs_reporter_desg_id' => $observationdata->obs_reporter_desg_id,
                'obs_report_datetime' => $observationdata->obs_report_datetime,
                'obs_comp_id' => $observationdata->obs_comp_id,
                'obs_area_id' => $observationdata->obs_area_id,
                'obs_building_id' => $observationdata->obs_building_id,
                'obs_dept_id' => $observationdata->obs_dept_id,
                'obs_project_id' => $observationdata->obs_project_id,
                'obs_cat_id' => $observation_category->hse_cat ?? '',
                'obs_type_id' => $hse_type,
                'obs_risk_id' => $obs_risk_id,
                'obs_final_tar_date_time' => $observationdata->obs_final_tar_date_time,
                'obs_assigner_id' => $observationdata->obs_assigner_id,
                'obs_assigner_desc' => $observationdata->obs_assigner_desc,
                'obs_hsse_es_appr_rej_desc' => $observationdata->obs_hsse_es_appr_rej_desc,
                'obs_app_status' => $observationdata->obs_app_status,
            ];
            // Approval Data
            $approvaldata =
                $this->ObsApproval_log
                ->selectOne($id);
            // Notification Message
            if ($details['obs_app_status'] == 9) {
                $message =
                    'Verifier has Approved and Waiting for Approver Approval';
            } else {
                $message =
                    'Verifier has Rejected';
            }
            $img = asset(
                'assets/images/notifcation.png'
            );
            $notificationMessage =
                getUsername($approvaldata->approver_login_id)
                . ' has ';
            if ($details['obs_app_status'] == 9) {
                $notificationMessage .=
                    'Approved and Waiting for Approver Approval';
                $approver =
                    getMulEmpIds($Permission['approve']);
                $assignedUsers = array_unique(
                    $approver
                );
            } else {
                $notificationMessage .= 'Rejected';
                $assigner =
                    $details['obs_assigner_id'];
                $assignedUsers = [$assigner];
            }
            // Mail
            $officer_email =
                getUseremail($assignedUsers);
            if (!empty($officer_email)) {
                Mail::to($officer_email)
                    ->queue(
                        new observationEPCApproval($details)
                    );
            }
            // Notification
            $notificationData = [
                'notification_type' => 1,
                'module_type' => 1,
                'notification_message' => $message,
                'mobile_notification' => json_encode([
                    'title' => $message,
                    'message' => $notificationMessage,
                    'icon' => $img,
                    'module' => 1,
                    'style' => 'font-size: 1rem;',
                ]),
                'assigned_user' => implode(',', $assignedUsers),
                'updated_by' => $user->id,
                'created_by' => $user->id,
            ];
            notificationSave($notificationData);
            $mobileData = [
                'title' => $message,
                'message' =>
                    getUsername(
                        $details['obs_reporter_id']
                    ) .
                    ' has been assigned CA to ' .
                    getUsername(
                        $details['obs_assigner_id']
                    ) .
                    ' and Target Date to complete CA ' .
                    Displaydatetimeformat(
                        $details['obs_final_tar_date_time']
                    ) .
                    ' Verifier has been waiting to approve',
                'icon' => $img,
                'module' => 1,
                'style' => 'font-size: 1rem;'
            ];
            foreach ($assignedUsers as $userId) {
                mobilePushNotification(
                    $userId,
                    $mobileData
                );
            }
            return response()->json([
                'status' => true,
                'message' => 'Approval updated successfully'
            ], 200);
        } catch (\Exception $ex) {
            return response()->json([
                'status' => false,
                'message' => $ex->getMessage(),
                'line' => $ex->getLine()
            ], 500);
        }
    }
    public function saveFinalApproveDetails(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json([
                    'status' => false,
                    'message' => 'Unauthenticated'
                ], 401);
            }
            $rules = [
                'obs_auto_id' => 'required',
                'obs_hsse_type_id' => 'required',
            ];
            $messages = [
                'obs_auto_id.required' => 'Observation ID is required.',
                'obs_hsse_type_id.required' => 'Description is required.',
            ];
            $validator = Validator::make(
                $request->all(),
                $rules,
                $messages
            );
            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => $validator->errors()->first(),
                    'errors' => $validator->errors()
                ], 422);
            }
            $Permission = PERMIS;
            $id = $request->obs_auto_id;
            // Final Approval Update
            $data = $this->observation
                ->observatiofinalapprove($id);
            // Approval Log
            $ca_log_id = $this->ObsApproval_log
                ->observatiofinalapprove($id);
            // Observation Data
            $observationdata = $this->observation
                ->where('obs_auto_id', $id)
                ->first();
            if (!$observationdata) {
                return response()->json([
                    'status' => false,
                    'message' => 'Observation not found'
                ], 404);
            }
            // Risk Rating
            $risk_rating = [
                '1' => 'Low',
                '2' => 'Medium',
                '3' => 'High',
            ];
            $obs_risk_id =
                $risk_rating[$observationdata->obs_risk_id]
                ?? 'Unknown';
            // Category
            $observation_category =
                $this->observation_category
                ->find($observationdata->obs_cat_id);
            // HSE Type
            $hse_type =
                $this->observation_activities
                ->where(
                    'hse_id',
                    $observationdata->obs_type_id
                )
                ->value('hse_type');
            // Details
            $details = [
                'obs_id' => $observationdata->obs_id,
                'obs_reporter_id' => $observationdata->obs_reporter_id,
                'obs_reporter_desg_id' => $observationdata->obs_reporter_desg_id,
                'obs_report_datetime' => $observationdata->obs_report_datetime,
                'obs_comp_id' => $observationdata->obs_comp_id,
                'obs_area_id' => $observationdata->obs_area_id,
                'obs_building_id' => $observationdata->obs_building_id,
                'obs_dept_id' => $observationdata->obs_dept_id,
                'obs_project_id' => $observationdata->obs_project_id,
                'obs_cat_id' => $observation_category->hse_cat ?? '',
                'obs_type_id' => $hse_type,
                'obs_risk_id' => $obs_risk_id,
                'obs_final_tar_date_time' => $observationdata->obs_final_tar_date_time,
                'obs_assigner_id' => $observationdata->obs_assigner_id,
                'obs_assigner_desc' => $observationdata->obs_assigner_desc,
                'obs_hsse_es_appr_rej_desc' => $observationdata->obs_hsse_es_appr_rej_desc,
                'obs_app_status' => $observationdata->obs_app_status,
            ];
            // Approval Data
            $approvaldata = $this->ObsApproval_log
                ->find($ca_log_id);
            // Notification Message
            if ($details['obs_app_status'] == 3) {
                $message =
                    'Approver has Approved and Closed the Observation';
            } else {
                $message =
                    'Approver has Rejected';
            }
            $img = asset(
                'assets/images/notifcation.png'
            );
            $notificationMessage =
                getUsername($approvaldata->approver_login_id)
                . ' has ';
            if ($details['obs_app_status'] == 3) {
                $notificationMessage .=
                    'Approved and Closed';
                $assignedUsers = [
                    $details['obs_assigner_id']
                ];
            } else {
                $notificationMessage .=
                    'Rejected';
                $verifier =
                    getMulEmpIds(
                        $Permission['verifier']
                    );
                $assignedUsers = array_unique(
                    $verifier
                );
            }
            // Mail
            $officer_email =
                getUseremail($assignedUsers);
            if (!empty($officer_email)) {
                Mail::to($officer_email)
                    ->queue(
                        new observationPCApproval($details)
                    );
            }
            // Notification
            $notificationData = [
                'notification_type' => 1,
                'module_type' => 1,
                'notification_message' => $message,
                'mobile_notification' => json_encode([
                    'title' => $message,
                    'message' => $notificationMessage,
                    'icon' => $img,
                    'module' => 1,
                    'style' => 'font-size: 1rem;',
                ]),
                'assigned_user' =>
                implode(',', $assignedUsers),
                'updated_by' => $user->id,
                'created_by' => $user->id,
            ];
            notificationSave($notificationData);
            $mobileData = [
                'title' => $message,
                'message' => $notificationMessage,
                'icon' => $img,
                'module' => 1,
                'style' => 'font-size: 1rem;',
            ];
            foreach ($assignedUsers as $userId) {
                mobilePushNotification(
                    $userId,
                    $mobileData
                );
            }
            return response()->json([
                'status' => true,
                'message' => 'Final approval updated successfully'
            ], 200);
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
