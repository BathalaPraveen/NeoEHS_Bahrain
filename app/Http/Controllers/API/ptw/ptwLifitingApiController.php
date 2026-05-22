<?php

namespace App\Http\Controllers\API\ptw;

use Illuminate\Support\Facades\DB;

use Exception;
use DataTables;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Models\Admin\Master\Unit;
use App\Http\Controllers\Controller;
use App\Models\Admin\Master\Company;
use App\Models\Admin\Master\Project;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Models\Admin\Master\Location;
use App\Models\Admin\Master\Department;
use Illuminate\Support\Facades\Session;
use App\Models\Ptw\Masters\PTW_LWT_Model;
use App\Models\Ptw\Permit\Ptw_Lifting_Item_Modal;
use Illuminate\Support\Facades\Validator;
use Spatie\SimpleExcel\SimpleExcelWriter;
use App\Models\Ptw\Masters\Ptw_Hira_Modal;
use App\Models\Ptw\Permit\Ptw_Lifting_App_Log;
use App\Models\Ptw\Permit\Ptw_Lifting_Img_App;
use App\Models\Ptw\Permit\Ptw_Lifting_Image_Oth;
use App\Models\Ptw\Permit\Ptw_Lifting_Permit_Modal;

use App\Models\Ptw\Permit\Ptw_Lifting_ImageUpload;
use App\Models\Admin\EmployeeManagement\Employee;
use App\Mail\PTW\Lifting\LiftingStoreAndUpdateEmail;
use App\Mail\PTW\Lifting\LiftingReviewerApp;
use App\Mail\PTW\Lifting\LiftingApproverApp;
use App\Mail\PTW\Lifting\LiftingFinalApp;



class ptwLifitingApiController extends Controller
{
    private $ptw_lifting_permit;
    private $ptw_lifting_Item;
    private $ptw_lifting_img;
    private $ptw_lifting_img_app;
    private $ptw_lifting_img_oth;
    private $ptw_lifting_app;
    private $ptw_lwt_mas;
    private $location;
    private $unit;
    private $department;
    private $company;
    private $employee;
    private $Project;
    private $ptw_hira;


    public function __construct()
    {
        $this->unit = new Unit();
        $this->department = new Department();
        $this->location = new Location();
        $this->employee = new Employee();
        $this->company = new Company();
        $this->ptw_lifting_img = new Ptw_Lifting_ImageUpload();
        $this->ptw_lifting_permit = new Ptw_Lifting_Permit_Modal();
        $this->ptw_lifting_app = new Ptw_Lifting_App_Log();
        $this->ptw_lifting_Item = new Ptw_Lifting_Item_Modal();
        $this->Project = new Project();
        $this->ptw_lwt_mas = new PTW_LWT_Model();
        $this->ptw_lifting_img_oth = new Ptw_Lifting_Image_Oth();
        $this->ptw_hira = new Ptw_Hira_Modal();
        $this->ptw_lifting_img_app = new Ptw_Lifting_Img_App();
    }

    public function AddLifting()
    {
        try {

            $user = Auth::guard('api')->user();

            if (!$user) {

                return response()->json([
                    'status' => false,
                    'message' => 'Unauthenticated'
                ], 401);
            }

            $companyList = $this->company
                ->select('id', 'company_name')
                ->where('status', '1')
                ->get();

            $unitList = $this->unit
                ->select('id', 'unit_name')
                ->where('status', '1')
                ->get();

            $projectList = $this->Project
                ->select('id', 'project_name')
                ->where('status', '1')
                ->get();

            $ptw_lwt_mas = $this->ptw_lwt_mas
                ->select('*')
                ->where('required_status', '1')
                ->get();

            $ptw_hira = $this->ptw_hira
                ->select('*')
                ->where('hira_status', '1')
                ->where('permit', '4')
                ->where('approve_status', '1')
                ->get();

            $currentDateTime = Carbon::now()
                ->setTimezone('Asia/Kolkata')
                ->format('Y-m-d H:i:s');

            $SHIFT_DROP = SHIFT_DROP;

            $precaution_status_drop = PRE_STATUS;

            $user_id = $user->id;

            $user_type = $user->designation_id;

            $username = getUsername($user_id);

            $Designation = getUserdesignation($user_type);

            $data = [

                'companyList' => $companyList,

                'unitList' => $unitList,

                'projectList' => $projectList,

                'ptw_lwt_mas' => $ptw_lwt_mas,

                'ptw_hira' => $ptw_hira,

                'currentDateTime' => $currentDateTime,

                'SHIFT_DROP' => $SHIFT_DROP,

                'precaution_status_drop' => $precaution_status_drop,

                'user_id' => $user_id,

                'user' => $user,

                'username' => $username,

                'Designation' => $Designation,
            ];

            return response()->json([
                'status' => true,
                'message' => 'PTW Add Lifting Permit Data',
                'data' => $data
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
    public function store(Request $request)
    {
        DB::beginTransaction();

        try {

            $user = Auth::guard('api')->user();

            if (!$user) {

                return response()->json([
                    'status' => false,
                    'message' => 'Unauthenticated'
                ], 401);
            }

            $actionType = $request->action_type;

            $rules = [

                'cont_company'   => 'required',
                'cont_location'  => 'required',
                'cont_unit'      => 'required',
                'cont_dept'      => 'required',
                'project_id'     => 'required',
                'specific_area'  => 'required',
                'approved_by'    => 'required|array',
            ];

            if ($actionType == 1) {

                $rules = array_merge($rules, [

                    'ptw_date'      => 'required|date',
                    'shift'         => 'required',
                    'fromtime'      => 'required',
                    'totime'        => 'required',

                    'work_loc_doc'      => 'required',

                    'work_loc_doc.*' =>
                    'mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png|max:5120',
                ]);
            }

            $messages = [

                'cont_company.required' =>
                'Company is required.',

                'cont_location.required' =>
                'Location is required.',

                'cont_unit.required' =>
                'Unit is required.',

                'cont_dept.required' =>
                'Department is required.',

                'project_id.required' =>
                'Project is required.',

                'specific_area.required' =>
                'Specific area is required.',

                'approved_by.required' =>
                'Approved By is required.',

                'ptw_date.required' =>
                'Date of Permit is required.',

                'shift.required' =>
                'Shift is required.',

                'fromtime.required' =>
                'Valid From time is required.',

                'totime.required' =>
                'Valid To time is required.',

                'work_loc_doc.required' =>
                'Work Location Document is required.',

                'work_loc_doc.*.mimes' =>
                'Allowed file types: PDF, DOC, DOCX, XLS, XLSX, JPG, JPEG, PNG.',

                'work_loc_doc.*.max' =>
                'File size must be less than 5MB.',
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

            $ptw_id = $this->ptw_lifting_permit->store();

            $this->ptw_lifting_Item->store($ptw_id);

            $evidences =
                $this->ptw_lifting_img->imag_store($ptw_id);

            $work_loc =
                $this->ptw_lifting_img_oth
                ->storeWorkLocationDoc($ptw_id);

            $other_img =
                $this->ptw_lifting_img_oth
                ->storeOtherAfterFix($ptw_id);

            $ptw_lifting_permit =
                $this->ptw_lifting_permit
                ->find($ptw_id);

            $details = [

                'ptw_id' =>
                $ptw_lifting_permit->id,

                'ptw_unique_id' =>
                $ptw_lifting_permit->ptw_unique_id,

                'ptw_report_datetime' =>
                $ptw_lifting_permit->ptw_report_datetime,

                'ptw_reporter_id' =>
                $ptw_lifting_permit->ptw_reporter_id,

                'ptw_reporter_desg_id' =>
                $ptw_lifting_permit->ptw_reporter_desg_id,

                'ptw_date' =>
                $ptw_lifting_permit->ptw_date,

                'ptw_comp_id' =>
                $ptw_lifting_permit->ptw_comp_id,

                'ptw_loc_id' =>
                $ptw_lifting_permit->ptw_loc_id,

                'ptw_unit_id' =>
                $ptw_lifting_permit->ptw_unit_id,

                'ptw_dept_id' =>
                $ptw_lifting_permit->ptw_dept_id,

                'ptw_project_id' =>
                $ptw_lifting_permit->ptw_project_id,

                'ptw_approved_by' =>
                $ptw_lifting_permit->ptw_approved_by,

                'ptw_valid_to' =>
                $ptw_lifting_permit->ptw_valid_to,

                'ptw_valid_from' =>
                $ptw_lifting_permit->ptw_valid_from,

                'ptw_app_status' =>
                $ptw_lifting_permit->ptw_app_status,

                'ptw_status' => 1,

                'web_link' =>
                'ptw/lifting/view/' .
                    encryptId($ptw_lifting_permit->id),
            ];

            if ($details['ptw_app_status'] == 1) {

                $reporter =
                    (array) $ptw_lifting_permit
                        ->ptw_reporter_id;

                $Permit_Permission = INCPERM;

                $reviewerIds =
                    getReviewersId(
                        $Permit_Permission['reviewer']
                    );

                $emplist =
                    is_array(
                        $ptw_lifting_permit
                            ->ptw_approved_by
                    )
                    ? $ptw_lifting_permit
                    ->ptw_approved_by
                    : explode(
                        ',',
                        $ptw_lifting_permit
                            ->ptw_approved_by
                    );

                $assignedUsers =
                    array_unique(
                        array_merge(
                            $reporter,
                            $emplist,
                            $reviewerIds
                        )
                    );

                $officer_email =
                    getMultiUseremail(
                        $assignedUsers
                    );

                if (!is_array($officer_email)) {

                    $officer_email =
                        explode(
                            ',',
                            $officer_email
                        );
                }

                $officer_email =
                    array_unique(
                        array_map(
                            'trim',
                            $officer_email
                        )
                    );

                Mail::to($officer_email)
                    ->queue(
                        new LiftingStoreAndUpdateEmail(
                            $details
                        )
                    );

                $message =
                    'New Lifting Permit has been created';

                $img =
                    asset(
                        'assets/images/notifcation.png'
                    );

                $mobileData = [

                    'title' => $message,

                    'message' =>
                    getUsername(
                        $details['ptw_reporter_id']
                    ) .
                        ' has created a New Lifting Permit and Date of Permit : ' .
                        displaydateformat(
                            $details['ptw_date']
                        ) .
                        ' and Reported Date & Time ' .
                        Displaydatetimeformat(
                            $details['ptw_report_datetime']
                        ),

                    'icon' => $img,

                    'module' => 13,

                    'style' => 'font-size: 1rem;'
                ];

                $notificationData = [

                    'notification_type' => 1,

                    'module_type' => 13,

                    'notification_message' =>
                    $message,

                    'mobile_notification' =>
                    json_encode($mobileData),

                    'web_link' =>
                    'ptw/lifting/view/' .
                        encryptId($ptw_id),

                    'assigned_user' =>
                    implode(
                        ',',
                        $assignedUsers
                    ),

                    'created_by' =>
                    $user->id,

                    'updated_by' =>
                    $user->id,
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

            DB::commit();

            return response()->json([

                'status' => true,

                'message' =>
                $actionType == 1
                    ? 'Lifting Permit Submitted Successfully'
                    : 'Lifting Permit Saved as Draft Successfully',

                'data' => $details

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
    public function liftingList(Request $request)
    {
        try {

            $user = Auth::guard('api')->user();

            if (!$user) {

                return response()->json([

                    'status' => false,
                    'message' => 'Unauthenticated'

                ], 401);
            }

            $data = $this->ptw_lifting_permit->apilist();

            return response()->json([

                'status' => true,

                'message' => 'Lifting Permit List',

                'count' => count($data['data']),

                'data' => $data['data']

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
    public function edit($id)
    {
        try {

            $user = Auth::guard('api')->user();

            if (!$user) {

                return response()->json([

                    'status' => false,
                    'message' => 'Unauthenticated'

                ], 401);
            }

            $id = decryptId($id);

            $ptw_lifting_main =
                $this->ptw_lifting_permit
                ->find($id);

            if (!$ptw_lifting_main) {

                return response()->json([

                    'status' => false,
                    'message' => 'Lifting Permit not found'

                ], 404);
            }

            $companyList = $this->company
                ->select('id', 'company_name')
                ->where('status', '1')
                ->get();

            $unitList = $this->unit
                ->select('id', 'unit_name')
                ->where('status', '1')
                ->get();

            $projectList = $this->Project
                ->select('id', 'project_name')
                ->where('status', '1')
                ->get();

            $ptw_lwt_mas = $this->ptw_lwt_mas
                ->select('*')
                ->where('required_status', '1')
                ->get();

            $ptw_hira = $this->ptw_hira
                ->select('*')
                ->where('hira_status', '1')
                ->where('permit', '4')
                ->where('approve_status', '1')
                ->get();

            $items = $this->ptw_lifting_Item
                ->where('fk_ptw_id', $id)
                ->get()
                ->keyBy('fk_precaution_id');

            $ptw_lifting_evidences = $this->ptw_lifting_img
                ->where('fk_ptw_id', $id)
                ->get()
                ->groupBy('fk_img_precaution_id');

            $ptw_lifting_img_work = $this->ptw_lifting_img_oth
                ->where('fk_ptw_id', $id)
                ->where('ptw_pre_file_type', '2')
                ->first();

            $ptw_lifting_img_oth = $this->ptw_lifting_img_oth
                ->where('fk_ptw_id', $id)
                ->where('ptw_pre_file_type', '1')
                ->get();

            $selectedEmployee = explode(
                ',',
                $ptw_lifting_main->ptw_approved_by
            );

            $SHIFT_DROP = SHIFT_DROP;

            $precaution_status_drop = PRE_STATUS;

            $Designation = getUserdesignation(
                $user->designation_id
            );

            $currentDateTime = Carbon::now()
                ->setTimezone('Asia/Kolkata')
                ->format('Y-m-d H:i:s');

            $data = [

                'ptw_lifting_main' =>
                $ptw_lifting_main,

                'companyList' =>
                $companyList,

                'unitList' =>
                $unitList,

                'projectList' =>
                $projectList,

                'ptw_lwt_mas' =>
                $ptw_lwt_mas,

                'ptw_hira' =>
                $ptw_hira,

                'itemsByPrecaution' =>
                $items,

                'imagesByPrecaution' =>
                $ptw_lifting_evidences,

                'ptw_lifting_img_work' =>
                $ptw_lifting_img_work,

                'ptw_lifting_img_oth' =>
                $ptw_lifting_img_oth,

                'selectedEmployee' =>
                $selectedEmployee,

                'SHIFT_DROP' =>
                $SHIFT_DROP,

                'precaution_status_drop' =>
                $precaution_status_drop,

                'Designation' =>
                $Designation,

                'currentDateTime' =>
                $currentDateTime,

                'user_id' =>
                $user->id,

                'username' =>
                getUsername($user->id),

                'user' =>
                $user
            ];

            return response()->json([

                'status' => true,

                'message' =>
                'Lifting Permit Edit Data',

                'data' => $data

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

    public function update(Request $request, $id)
    {
        DB::beginTransaction();

        try {

            $user = Auth::guard('api')->user();

            if (!$user) {

                return response()->json([

                    'status' => false,

                    'message' => 'Unauthenticated'

                ], 401);
            }

            $ptw_id = $id;

            $ptw_lifting_main =
                $this->ptw_lifting_permit
                ->find($ptw_id);

            if (!$ptw_lifting_main) {

                return response()->json([

                    'status' => false,

                    'message' => 'Lifting Permit not found'

                ], 404);
            }

            $actionType = $request->action_type;

            $rules = [

                'cont_company'   => 'required',
                'cont_location'  => 'required',
                'cont_unit'      => 'required',
                'cont_dept'      => 'required',
                'project_id'     => 'required',
                'specific_area'  => 'required',
                'approved_by'    => 'required|array',
            ];

            if ($actionType == 1) {

                $rules = array_merge($rules, [

                    'ptw_date'  => 'required|date',
                    'shift'     => 'required',
                    'fromtime'  => 'required',
                    'totime'    => 'required',
                ]);
            }

            $messages = [

                'cont_company.required' =>
                'Company is required.',

                'cont_location.required' =>
                'Location is required.',

                'cont_unit.required' =>
                'Unit is required.',

                'cont_dept.required' =>
                'Department is required.',

                'project_id.required' =>
                'Project is required.',

                'specific_area.required' =>
                'Specific area is required.',

                'approved_by.required' =>
                'Approved By is required.',

                'ptw_date.required' =>
                'Date of Permit is required.',

                'shift.required' =>
                'Shift is required.',

                'fromtime.required' =>
                'Valid From time is required.',

                'totime.required' =>
                'Valid To time is required.',
            ];

            $validator = Validator::make(
                $request->all(),
                $rules,
                $messages
            );

            if ($validator->fails()) {

                return response()->json([

                    'status' => false,

                    'message' => 'Validation Error',

                    'errors' => $validator->errors()

                ], 422);
            }

            $this->ptw_lifting_permit
                ->ptw_lifting_update($ptw_id);

            $this->ptw_lifting_Item
                ->updateItems($ptw_id);

            $this->ptw_lifting_img
                ->updateEvidence($ptw_id);

            $this->ptw_lifting_img_oth
                ->updateWorkLocationDoc($ptw_id);

            $this->ptw_lifting_img_oth
                ->updateOtherDocs($ptw_id);

            $ptw_lifting_permit =
                $this->ptw_lifting_permit
                ->find($ptw_id);

            $details = [

                'ptw_id' =>
                $ptw_lifting_permit->id,

                'ptw_unique_id' =>
                $ptw_lifting_permit->ptw_unique_id,

                'ptw_report_datetime' =>
                $ptw_lifting_permit->ptw_report_datetime,

                'ptw_reporter_id' =>
                $ptw_lifting_permit->ptw_reporter_id,

                'ptw_reporter_desg_id' =>
                $ptw_lifting_permit->ptw_reporter_desg_id,

                'ptw_date' =>
                $ptw_lifting_permit->ptw_date,

                'ptw_comp_id' =>
                $ptw_lifting_permit->ptw_comp_id,

                'ptw_loc_id' =>
                $ptw_lifting_permit->ptw_loc_id,

                'ptw_unit_id' =>
                $ptw_lifting_permit->ptw_unit_id,

                'ptw_dept_id' =>
                $ptw_lifting_permit->ptw_dept_id,

                'ptw_project_id' =>
                $ptw_lifting_permit->ptw_project_id,

                'ptw_approved_by' =>
                $ptw_lifting_permit->ptw_approved_by,

                'ptw_valid_to' =>
                $ptw_lifting_permit->ptw_valid_to,

                'ptw_valid_from' =>
                $ptw_lifting_permit->ptw_valid_from,

                'ptw_app_status' =>
                $ptw_lifting_permit->ptw_app_status,

                'ptw_status' => 2,
            ];

            // Notification & Mail
            if ($details['ptw_app_status'] == 1) {

                $reporter =
                    (array) $ptw_lifting_permit
                        ->ptw_reporter_id;

                $Permit_Permission = INCPERM;

                $reviewerIds =
                    getReviewersId(
                        $Permit_Permission['reviewer']
                    );

                $emplist =
                    is_array(
                        $ptw_lifting_permit
                            ->ptw_approved_by
                    )
                    ? $ptw_lifting_permit
                    ->ptw_approved_by
                    : explode(
                        ',',
                        $ptw_lifting_permit
                            ->ptw_approved_by
                    );

                $assignedUsers =
                    array_unique(
                        array_merge(
                            $reporter,
                            $emplist,
                            $reviewerIds
                        )
                    );

                // Mail
                $officer_email =
                    getMultiUseremail(
                        $assignedUsers
                    );

                if (!is_array($officer_email)) {

                    $officer_email =
                        explode(
                            ',',
                            $officer_email
                        );
                }

                $officer_email =
                    array_unique(
                        array_map(
                            'trim',
                            $officer_email
                        )
                    );

                Mail::to($officer_email)
                    ->queue(
                        new LiftingStoreAndUpdateEmail(
                            $details
                        )
                    );

                $message =
                    'Lifting Permit has been Updated';

                $img =
                    asset(
                        'assets/images/notifcation.png'
                    );

                $mobileData = [

                    'title' => $message,

                    'message' =>
                    getUsername(
                        $details['ptw_reporter_id']
                    ) .
                        ' has updated a Lifting Permit and Date of Permit : ' .
                        displaydateformat(
                            $details['ptw_date']
                        ) .
                        ' and Reported Date & Time ' .
                        Displaydatetimeformat(
                            $details['ptw_report_datetime']
                        ),

                    'icon' => $img,

                    'module' => 1,

                    'style' => 'font-size: 1rem;'
                ];

                $notificationData = [

                    'notification_type' => 1,

                    'module_type' => 13,

                    'notification_message' =>
                    $message,

                    'mobile_notification' =>
                    json_encode($mobileData),

                    'web_link' =>
                    admin_url(
                        'ptw/lifting/view/' .
                            encryptId($ptw_id)
                    ),

                    'assigned_user' =>
                    implode(
                        ',',
                        $assignedUsers
                    ),

                    'created_by' =>
                    Auth::id(),

                    'updated_by' =>
                    Auth::id(),
                ];

                notificationSave(
                    $notificationData
                );

                foreach ($assignedUsers as $userId) {

                    mobilePushNotification(
                        $userId,
                        $mobileData
                    );
                }
            }

            DB::commit();

            return response()->json([

                'status' => true,

                'message' =>
                'Lifting Permit updated successfully',

                'data' => $details

            ], 200);
        } catch (\Exception $error) {

            DB::rollBack();

            return response()->json([

                'status' => false,

                'message' =>
                $error->getMessage(),

                'line' =>
                $error->getLine(),

                'file' =>
                $error->getFile(),

            ], 500);
        }
    }

    public function deleteLiftingPermit(Request $request)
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

                    'message' => 'PTW ID is required'

                ], 400);
            }

            $id = $request->id;

            $permit = $this->ptw_lifting_permit->find($id);

            if (!$permit) {

                return response()->json([

                    'status' => false,

                    'message' => 'Lifting Permit not found'

                ], 404);
            }

            $delete =
                $this->ptw_lifting_permit
                ->deleterecord($id);

            if ($delete) {

                return response()->json([

                    'status' => true,

                    'message' =>
                    'Lifting Permit deleted successfully'

                ], 200);
            }

            return response()->json([

                'status' => false,

                'message' => 'Delete failed'

            ], 500);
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

    public function permitReviewApproval(Request $request)
    {
        DB::beginTransaction();

        try {

            $user = Auth::guard('api')->user();

            if (!$user) {

                return response()->json([

                    'status' => false,

                    'message' => 'Unauthenticated'

                ], 401);
            }

            $rules = [

                'ptw_id' => 'required',

                'action' => 'required|in:APPROVE,REJECT',

                'reason' => 'nullable'
            ];

            $messages = [

                'ptw_id.required' =>
                'PTW ID is required.',

                'action.required' =>
                'Action is required.',

                'action.in' =>
                'Action must be APPROVE or REJECT.'
            ];

            $validator = Validator::make(
                $request->all(),
                $rules,
                $messages
            );

            if ($validator->fails()) {

                return response()->json([

                    'status' => false,

                    'message' =>
                    $validator->errors()->first(),

                    'errors' =>
                    $validator->errors()

                ], 422);
            }

            $ptw_id = $request->ptw_id;

            $action = strtoupper($request->action);

            $ptw_lifting_permit =
                $this->ptw_lifting_permit
                ->find($ptw_id);

            if (!$ptw_lifting_permit) {

                return response()->json([

                    'status' => false,

                    'message' =>
                    'Lifting Permit not found'

                ], 404);
            }

            $user_id = $user->id;

            $user_des =
                $user->designation_id;

            $now =
                date('Y-m-d H:i:s');

            $details = [

                'ptw_id' =>
                $ptw_lifting_permit->id,

                'ptw_unique_id' =>
                $ptw_lifting_permit->ptw_unique_id,

                'ptw_report_datetime' =>
                $ptw_lifting_permit->ptw_report_datetime,

                'ptw_reporter_id' =>
                $ptw_lifting_permit->ptw_reporter_id,

                'ptw_reporter_desg_id' =>
                $ptw_lifting_permit->ptw_reporter_desg_id,

                'ptw_date' =>
                $ptw_lifting_permit->ptw_date,

                'ptw_comp_id' =>
                $ptw_lifting_permit->ptw_comp_id,

                'ptw_loc_id' =>
                $ptw_lifting_permit->ptw_loc_id,

                'ptw_unit_id' =>
                $ptw_lifting_permit->ptw_unit_id,

                'ptw_dept_id' =>
                $ptw_lifting_permit->ptw_dept_id,

                'ptw_project_id' =>
                $ptw_lifting_permit->ptw_project_id,

                'ptw_approved_by' =>
                $ptw_lifting_permit->ptw_approved_by,

                'ptw_valid_to' =>
                $ptw_lifting_permit->ptw_valid_to,

                'ptw_valid_from' =>
                $ptw_lifting_permit->ptw_valid_from,

                'ptw_app_status' =>
                $ptw_lifting_permit->ptw_app_status,
            ];

            if ($action == 'APPROVE') {

                $updateData = [

                    'ptw_app_status' =>
                    4,

                    'ptw_hsse_es_id' =>
                    $user_id,

                    'ptw_hsse_es_type_id' =>
                    $user->user_type,

                    'ptw_hsse_es_appr_rej_desc' =>
                    $request->reason,

                    'ptw_review_datetime' =>
                    $now,

                    'updated_by' =>
                    $user_id
                ];

                $logData = [

                    'fk_ptw_app_id' =>
                    $ptw_id,

                    'approval_type_id' =>
                    1,

                    'fk_assigner_login_id' =>
                    $ptw_lifting_permit->ptw_reporter_id,

                    'fk_assigner_role_id' =>
                    $ptw_lifting_permit->ptw_reporter_type_id,

                    'fk_assigner_des_id' =>
                    $ptw_lifting_permit->ptw_reporter_desg_id,

                    'assigner_desc' =>
                    $ptw_lifting_permit->ptw_desc,

                    'approver_login_id' =>
                    $user_id,

                    'approver_role_id' =>
                    $user->user_type,

                    'approver_des_id' =>
                    $user_des,

                    'fk_approver_app_desc' =>
                    $request->reason,

                    'approver_report_dt' =>
                    $now,

                    'created_by' =>
                    $user_id
                ];

                $details['ptw_status'] = 1;

                $details['reviewer_id'] =
                    $user_id;

                $reporter =
                    (array) $ptw_lifting_permit
                        ->ptw_reporter_id;

                $emplist =
                    is_array(
                        $ptw_lifting_permit
                            ->ptw_approved_by
                    )
                    ? $ptw_lifting_permit
                    ->ptw_approved_by
                    : explode(
                        ',',
                        $ptw_lifting_permit
                            ->ptw_approved_by
                    );

                $assignedUsers =
                    array_unique(
                        array_merge(
                            $reporter,
                            $emplist
                        )
                    );

                $officer_email =
                    getUseremail(
                        $assignedUsers
                    );

                if (!is_array($officer_email)) {

                    $officer_email =
                        explode(
                            ',',
                            $officer_email
                        );
                }

                $officer_email =
                    array_unique(
                        array_map(
                            'trim',
                            $officer_email
                        )
                    );

                if (!empty($officer_email)) {

                    Mail::to($officer_email)
                        ->queue(
                            new LiftingReviewerApp(
                                $details
                            )
                        );
                }

                $message =
                    'Lifting Permit Reviewer has been Approved';

                $notificationMessage =
                    getUsername(
                        $details['reviewer_id']
                    ) .
                    ' has Approved a Lifting Permit and Date of Permit : ' .
                    displaydateformat(
                        $details['ptw_date']
                    ) .
                    ' and Approved Date & Time ' .
                    Displaydatetimeformat(
                        $now
                    );
            } else {

                $updateData = [

                    'ptw_app_status' =>
                    5,

                    'ptw_hsse_es_id' =>
                    $user_id,

                    'ptw_hsse_es_type_id' =>
                    $user->user_type,

                    'ptw_hsse_es_appr_rej_desc' =>
                    $request->reason,

                    'ptw_review_datetime' =>
                    $now,

                    'updated_by' =>
                    $user_id
                ];

                $logData = [

                    'fk_ptw_app_id' =>
                    $ptw_id,

                    'approval_type_id' =>
                    2,

                    'fk_assigner_login_id' =>
                    $ptw_lifting_permit->ptw_reporter_id,

                    'fk_assigner_role_id' =>
                    $ptw_lifting_permit->ptw_reporter_type_id,

                    'fk_assigner_des_id' =>
                    $ptw_lifting_permit->ptw_reporter_desg_id,

                    'assigner_desc' =>
                    $ptw_lifting_permit->ptw_desc,

                    'approver_login_id' =>
                    $user_id,

                    'approver_role_id' =>
                    $user->user_type,

                    'approver_des_id' =>
                    $user_des,

                    'fk_approver_app_desc' =>
                    $request->reason,

                    'approver_report_dt' =>
                    $now,

                    'created_by' =>
                    $user_id
                ];

                $details['ptw_status'] = 2;

                $details['reviewer_id'] =
                    $user_id;

                $reporter =
                    (array) $ptw_lifting_permit
                        ->ptw_reporter_id;

                $assignedUsers =
                    array_unique($reporter);

                $officer_email =
                    getUseremail(
                        $assignedUsers
                    );

                if (!is_array($officer_email)) {

                    $officer_email =
                        explode(
                            ',',
                            $officer_email
                        );
                }

                $officer_email =
                    array_unique(
                        array_map(
                            'trim',
                            $officer_email
                        )
                    );

                if (!empty($officer_email)) {

                    Mail::to($officer_email)
                        ->queue(
                            new LiftingReviewerApp(
                                $details
                            )
                        );
                }

                $message =
                    'Lifting Permit Reviewer has been Rejected';

                $notificationMessage =
                    getUsername(
                        $details['reviewer_id']
                    ) .
                    ' has Rejected a Lifting Permit and Date of Permit : ' .
                    displaydateformat(
                        $details['ptw_date']
                    ) .
                    ' and Rejected Date & Time ' .
                    Displaydatetimeformat(
                        $now
                    );
            }

            $this->ptw_lifting_permit
                ->where('id', $ptw_id)
                ->update($updateData);

            $app_data =
                $this->ptw_lifting_app
                ->create($logData);

            if ($app_data) {

                $this->ptw_lifting_img_app
                    ->storeRevAppDoc(
                        $app_data->ptw_app_auto_id,
                        $ptw_id,
                        $ptw_lifting_permit->ptw_reporter_id
                    );
            }

            $img =
                asset(
                    'assets/images/notifcation.png'
                );

            $mobileData = [

                'title' => $message,

                'message' =>
                $notificationMessage,

                'icon' => $img,

                'module' => 13,

                'style' => 'font-size: 1rem;'
            ];

            $notificationData = [

                'notification_type' => 1,

                'module_type' => 13,

                'notification_message' =>
                $message,

                'mobile_notification' =>
                json_encode($mobileData),

                'web_link' =>
                admin_url(
                    'ptw/lifting/view/' .
                        encryptId($ptw_id)
                ),

                'assigned_user' =>
                implode(
                    ',',
                    $assignedUsers
                ),

                'created_by' =>
                $user_id,

                'updated_by' =>
                $user_id
            ];

            notificationSave(
                $notificationData
            );

            // Push Notification
            foreach (
                $assignedUsers as $assignUser
            ) {

                mobilePushNotification(
                    $assignUser,
                    $mobileData
                );
            }

            DB::commit();

            return response()->json([

                'status' => true,

                'message' =>
                'Permit Review Updated Successfully',

                'data' => $details

            ], 200);
        } catch (\Exception $ex) {

            DB::rollBack();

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
    public function permitVerifierApproval(Request $request)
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

                'ptw_id' => 'required',

                'action' => 'required|in:APPROVE,REJECT',

                'reason' => 'nullable'
            ];

            $messages = [

                'ptw_id.required' =>
                'PTW ID is required.',

                'action.required' =>
                'Action is required.',

                'action.in' =>
                'Action must be APPROVE or REJECT.'
            ];

            $validator = Validator::make(
                $request->all(),
                $rules,
                $messages
            );

            if ($validator->fails()) {

                return response()->json([

                    'status' => false,

                    'message' =>
                    $validator->errors()->first(),

                    'errors' =>
                    $validator->errors()

                ], 422);
            }

            $ptw_id = $request->ptw_id;

            $action = strtoupper($request->action);

            $ptw_lifting_permit =
                $this->ptw_lifting_permit
                ->find($ptw_id);

            if (!$ptw_lifting_permit) {

                return response()->json([

                    'status' => false,

                    'message' =>
                    'Lifting Permit not found'

                ], 404);
            }

            $user_id = $user->id;

            $user_des =
                $user->designation_id;

            $now =
                date('Y-m-d H:i:s');

            $details = [

                'ptw_id' =>
                $ptw_lifting_permit->id,

                'ptw_unique_id' =>
                $ptw_lifting_permit->ptw_unique_id,

                'ptw_report_datetime' =>
                $ptw_lifting_permit->ptw_report_datetime,

                'ptw_reporter_id' =>
                $ptw_lifting_permit->ptw_reporter_id,

                'ptw_reporter_desg_id' =>
                $ptw_lifting_permit->ptw_reporter_desg_id,

                'ptw_date' =>
                $ptw_lifting_permit->ptw_date,

                'ptw_comp_id' =>
                $ptw_lifting_permit->ptw_comp_id,

                'ptw_loc_id' =>
                $ptw_lifting_permit->ptw_loc_id,

                'ptw_unit_id' =>
                $ptw_lifting_permit->ptw_unit_id,

                'ptw_dept_id' =>
                $ptw_lifting_permit->ptw_dept_id,

                'ptw_project_id' =>
                $ptw_lifting_permit->ptw_project_id,

                'ptw_approved_by' =>
                $ptw_lifting_permit->ptw_approved_by,

                'ptw_valid_to' =>
                $ptw_lifting_permit->ptw_valid_to,

                'ptw_valid_from' =>
                $ptw_lifting_permit->ptw_valid_from,

                'ptw_app_status' =>
                $ptw_lifting_permit->ptw_app_status,
            ];

            if ($action == 'APPROVE') {

                $updateData = [

                    'ptw_app_status' =>
                    6,

                    'ptw_hsse_id' =>
                    $user_id,

                    'ptw_hsse_type_id' =>
                    $user->user_type,

                    'ptw_hsse_appr_rej_desc' =>
                    $request->reason,

                    'ptw_approve_datetime' =>
                    $now,

                    'updated_by' =>
                    $user_id
                ];

                $logData = [

                    'fk_ptw_app_id' =>
                    $ptw_id,

                    'approval_type_id' =>
                    3,

                    'fk_assigner_login_id' =>
                    $ptw_lifting_permit->ptw_reporter_id,

                    'fk_assigner_role_id' =>
                    $ptw_lifting_permit->ptw_reporter_type_id,

                    'fk_assigner_des_id' =>
                    $ptw_lifting_permit->ptw_reporter_desg_id,

                    'assigner_desc' =>
                    $ptw_lifting_permit->ptw_desc,

                    'approver_login_id' =>
                    $user_id,

                    'approver_role_id' =>
                    $user->user_type,

                    'approver_des_id' =>
                    $user_des,

                    'fk_approver_app_desc' =>
                    $request->reason,

                    'approver_report_dt' =>
                    $now,

                    'created_by' =>
                    $user_id
                ];

                $details['ptw_status'] = 3;

                $details['approver_id'] =
                    $user_id;

                $reporter =
                    (array) $ptw_lifting_permit
                        ->ptw_reporter_id;

                $Permit_Permission = INCPERM;

                $reviewerIds =
                    getReviewersId(
                        $Permit_Permission['reviewer']
                    );

                $assignedUsers =
                    array_unique(
                        array_merge(
                            $reporter,
                            $reviewerIds
                        )
                    );

                $officer_email =
                    getUseremail(
                        $assignedUsers
                    );

                if (!is_array($officer_email)) {

                    $officer_email =
                        explode(
                            ',',
                            $officer_email
                        );
                }

                $officer_email =
                    array_unique(
                        array_map(
                            'trim',
                            $officer_email
                        )
                    );

                if (!empty($officer_email)) {

                    Mail::to($officer_email)
                        ->queue(
                            new LiftingApproverApp(
                                $details
                            )
                        );
                }

                $message =
                    'Lifting Permit Approver has been Approved';

                $notificationMessage =
                    getUsername(
                        $details['approver_id']
                    ) .
                    ' has Approved a Lifting Permit and Date of Permit : ' .
                    displaydateformat(
                        $details['ptw_date']
                    ) .
                    ' and Approved Date & Time ' .
                    Displaydatetimeformat(
                        $now
                    );
            } else {

                $updateData = [

                    'ptw_app_status' =>
                    7,

                    'ptw_hsse_id' =>
                    $user_id,

                    'ptw_hsse_type_id' =>
                    $user->user_type,

                    'ptw_hsse_appr_rej_desc' =>
                    $request->reason,

                    'ptw_approve_datetime' =>
                    $now,

                    'updated_by' =>
                    $user_id
                ];

                $logData = [

                    'fk_ptw_app_id' =>
                    $ptw_id,

                    'approval_type_id' =>
                    4,

                    'fk_assigner_login_id' =>
                    $ptw_lifting_permit->ptw_reporter_id,

                    'fk_assigner_role_id' =>
                    $ptw_lifting_permit->ptw_reporter_type_id,

                    'fk_assigner_des_id' =>
                    $ptw_lifting_permit->ptw_reporter_desg_id,

                    'assigner_desc' =>
                    $ptw_lifting_permit->ptw_desc,

                    'approver_login_id' =>
                    $user_id,

                    'approver_role_id' =>
                    $user->user_type,

                    'approver_des_id' =>
                    $user_des,

                    'fk_approver_app_desc' =>
                    $request->reason,

                    'approver_report_dt' =>
                    $now,

                    'created_by' =>
                    $user_id
                ];

                $details['ptw_status'] = 4;

                $details['approver_id'] =
                    $user_id;

                $reporter =
                    (array) $ptw_lifting_permit
                        ->ptw_reporter_id;

                $Permit_Permission = INCPERM;

                $reviewerIds =
                    getReviewersId(
                        $Permit_Permission['reviewer']
                    );

                $assignedUsers =
                    array_unique(
                        array_merge(
                            $reporter,
                            $reviewerIds
                        )
                    );

                $officer_email =
                    getUseremail(
                        $assignedUsers
                    );

                if (!is_array($officer_email)) {

                    $officer_email =
                        explode(
                            ',',
                            $officer_email
                        );
                }

                $officer_email =
                    array_unique(
                        array_map(
                            'trim',
                            $officer_email
                        )
                    );

                if (!empty($officer_email)) {

                    Mail::to($officer_email)
                        ->queue(
                            new LiftingApproverApp(
                                $details
                            )
                        );
                }

                $message =
                    'Lifting Permit Approver has been Rejected';

                $notificationMessage =
                    getUsername(
                        $details['approver_id']
                    ) .
                    ' has Rejected a Lifting Permit and Date of Permit : ' .
                    displaydateformat(
                        $details['ptw_date']
                    ) .
                    ' and Rejected Date & Time ' .
                    Displaydatetimeformat(
                        $now
                    );
            }

            $this->ptw_lifting_permit
                ->where('id', $ptw_id)
                ->update($updateData);

            $app_data =
                $this->ptw_lifting_app
                ->create($logData);

            if ($app_data) {

                $this->ptw_lifting_img_app
                    ->storeAppDoc(
                        $app_data->ptw_app_auto_id,
                        $ptw_id,
                        $ptw_lifting_permit->ptw_reporter_id
                    );
            }

            $img =
                asset(
                    'assets/images/notifcation.png'
                );

            $mobileData = [

                'title' => $message,

                'message' =>
                $notificationMessage,

                'icon' => $img,

                'module' => 13,

                'style' => 'font-size: 1rem;'
            ];

            $notificationData = [

                'notification_type' => 1,

                'module_type' => 13,

                'notification_message' =>
                $message,

                'mobile_notification' =>
                json_encode($mobileData),

                'web_link' =>
                admin_url(
                    'ptw/lifting/view/' .
                        encryptId($ptw_id)
                ),

                'assigned_user' =>
                implode(
                    ',',
                    $assignedUsers
                ),

                'created_by' =>
                $user_id,

                'updated_by' =>
                $user_id
            ];

            notificationSave(
                $notificationData
            );

            foreach (
                $assignedUsers as $assignUser
            ) {

                mobilePushNotification(
                    $assignUser,
                    $mobileData
                );
            }

            return response()->json([

                'status' => true,

                'message' =>
                'Permit Verifier Updated Successfully',

                'data' => $details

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

    public function permitFinalApproval(Request $request)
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

                'ptw_id' => 'required',

                'action' => 'required|in:CLOSE,STOP',

                'reason' => 'nullable'
            ];

            $messages = [

                'ptw_id.required' =>
                'PTW ID is required.',

                'action.required' =>
                'Action is required.',

                'action.in' =>
                'Action must be CLOSE or STOP.'
            ];

            $validator = Validator::make(
                $request->all(),
                $rules,
                $messages
            );

            if ($validator->fails()) {

                return response()->json([

                    'status' => false,

                    'message' =>
                    $validator->errors()->first(),

                    'errors' =>
                    $validator->errors()

                ], 422);
            }

            $ptw_id = $request->ptw_id;

            $action = strtoupper($request->action);

            $user_id = $user->id;

            $user_des = $user->designation_id;

            $now = date('Y-m-d H:i:s');

            $ptw_lifting_permit =
                $this->ptw_lifting_permit
                ->find($ptw_id);

            if (!$ptw_lifting_permit) {

                return response()->json([

                    'status' => false,

                    'message' =>
                    'Lifting Permit not found'

                ], 404);
            }

            $details = [

                'ptw_id' =>
                $ptw_lifting_permit->id,

                'ptw_unique_id' =>
                $ptw_lifting_permit->ptw_unique_id,

                'ptw_report_datetime' =>
                $ptw_lifting_permit->ptw_report_datetime,

                'ptw_reporter_id' =>
                $ptw_lifting_permit->ptw_reporter_id,

                'ptw_reporter_desg_id' =>
                $ptw_lifting_permit->ptw_reporter_desg_id,

                'ptw_date' =>
                $ptw_lifting_permit->ptw_date,

                'ptw_comp_id' =>
                $ptw_lifting_permit->ptw_comp_id,

                'ptw_loc_id' =>
                $ptw_lifting_permit->ptw_loc_id,

                'ptw_unit_id' =>
                $ptw_lifting_permit->ptw_unit_id,

                'ptw_dept_id' =>
                $ptw_lifting_permit->ptw_dept_id,

                'ptw_project_id' =>
                $ptw_lifting_permit->ptw_project_id,

                'ptw_approved_by' =>
                $ptw_lifting_permit->ptw_approved_by,

                'ptw_valid_to' =>
                $ptw_lifting_permit->ptw_valid_to,

                'ptw_valid_from' =>
                $ptw_lifting_permit->ptw_valid_from,

                'ptw_app_status' =>
                $ptw_lifting_permit->ptw_app_status,
            ];

            if ($action == 'CLOSE') {

                $useeApprove = [

                    'ptw_app_status' =>
                    3,

                    'ptw_hsse_fin_id' =>
                    $user_id,

                    'ptw_hsse_fin_type_id' =>
                    $user->user_type,

                    'ptw_hsse_fin_appr_rej_desc' =>
                    $request->reason,

                    'updated_by' =>
                    $user_id
                ];

                $useeApproveNew = [

                    'fk_ptw_app_id' =>
                    $ptw_id,

                    'approval_type_id' =>
                    5,

                    'fk_assigner_login_id' =>
                    $ptw_lifting_permit->ptw_reporter_id,

                    'fk_assigner_role_id' =>
                    $ptw_lifting_permit->ptw_reporter_type_id,

                    'fk_assigner_des_id' =>
                    $ptw_lifting_permit->ptw_reporter_desg_id,

                    'assigner_desc' =>
                    $ptw_lifting_permit->ptw_desc,

                    'approver_login_id' =>
                    $user_id,

                    'approver_role_id' =>
                    $user->user_type,

                    'approver_des_id' =>
                    $user_des,

                    'fk_approver_app_desc' =>
                    $request->reason,

                    'approver_report_dt' =>
                    $now,

                    'created_by' =>
                    $user_id
                ];

                $details['ptw_status'] = 5;

                $details['approver_id'] = $user_id;

                $message =
                    'Lifting Permit Final Approver has been Closed';

                $statusText =
                    'Closed';
            } elseif ($action == 'STOP') {

                $useeApprove = [

                    'ptw_app_status' =>
                    2,

                    'ptw_hsse_id' =>
                    $user_id,

                    'ptw_hsse_type_id' =>
                    $user->user_type,

                    'ptw_hsse_appr_rej_desc' =>
                    $request->reason,

                    'ptw_approve_datetime' =>
                    $now,

                    'updated_by' =>
                    $user_id
                ];

                $useeApproveNew = [

                    'fk_ptw_app_id' =>
                    $ptw_id,

                    'approval_type_id' =>
                    6,

                    'fk_assigner_login_id' =>
                    $ptw_lifting_permit->ptw_reporter_id,

                    'fk_assigner_role_id' =>
                    $ptw_lifting_permit->ptw_reporter_type_id,

                    'fk_assigner_des_id' =>
                    $ptw_lifting_permit->ptw_reporter_desg_id,

                    'assigner_desc' =>
                    $ptw_lifting_permit->ptw_desc,

                    'approver_login_id' =>
                    $user_id,

                    'approver_role_id' =>
                    $user->user_type,

                    'approver_des_id' =>
                    $user_des,

                    'fk_approver_app_desc' =>
                    $request->reason,

                    'approver_report_dt' =>
                    $now,

                    'created_by' =>
                    $user_id
                ];

                $details['ptw_status'] = 6;

                $details['approver_id'] = $user_id;

                $message =
                    'Lifting Permit Final Approver has been Stopped Permit';

                $statusText =
                    'Stopped';
            } else {

                return response()->json([

                    'status' => false,

                    'message' =>
                    'Invalid action type'

                ], 400);
            }

            $this->ptw_lifting_permit
                ->where('id', $ptw_id)
                ->update($useeApprove);

            $app_data =
                $this->ptw_lifting_app
                ->create($useeApproveNew);

            if ($app_data) {

                $this->ptw_lifting_img_app
                    ->storeFinalDoc(

                        $app_data->ptw_app_auto_id,

                        $ptw_id,

                        $ptw_lifting_permit
                            ->ptw_reporter_id
                    );
            }

            $reporter =
                (array)
                $ptw_lifting_permit
                    ->ptw_reporter_id;

            $Permit_Permission =
                INCPERM;

            $reviewerIds =
                getReviewersId(
                    $Permit_Permission['reviewer']
                );

            $emplist =
                is_array(
                    $ptw_lifting_permit
                        ->ptw_approved_by
                )
                ? $ptw_lifting_permit
                ->ptw_approved_by
                : explode(
                    ',',
                    $ptw_lifting_permit
                        ->ptw_approved_by
                );

            $assignedUsers =
                array_unique(
                    array_merge(
                        $reporter,
                        $reviewerIds,
                        $emplist
                    )
                );

            $officer_email =
                getUseremail(
                    $assignedUsers
                );

            if (!empty($officer_email)) {

                if (!is_array($officer_email)) {

                    $officer_email =
                        explode(
                            ',',
                            $officer_email
                        );
                }

                $officer_email =
                    array_unique(
                        array_map(
                            'trim',
                            $officer_email
                        )
                    );

                Mail::to($officer_email)
                    ->queue(
                        new LiftingFinalApp(
                            $details
                        )
                    );
            }

            $img =
                asset(
                    'assets/images/notifcation.png'
                );

            $notificationMessage =
                (getUsername($user_id) ?? 'User')
                . ' has '
                . $statusText
                . ' a Lifting Permit and Date of Permit : '
                . displaydateformat(
                    $details['ptw_date']
                )
                . ' and '
                . $statusText
                . ' Date & Time '
                . Displaydatetimeformat($now);

            $mobileData = [

                'title' => $message,

                'message' => $notificationMessage,

                'icon' => $img,

                'module' => 13,

                'style' => 'font-size: 1rem;'
            ];

            $notificationData = [

                'notification_type' =>
                1,

                'module_type' =>
                13,

                'notification_message' =>
                $message,

                'mobile_notification' =>
                json_encode($mobileData),

                'web_link' =>
                admin_url(
                    'ptw/lifting/view/' .
                        encryptId($ptw_id)
                ),

                'assigned_user' =>
                implode(
                    ',',
                    $assignedUsers
                ),

                'created_by' =>
                $user_id,

                'updated_by' =>
                $user_id
            ];

            notificationSave(
                $notificationData
            );

            foreach (
                $assignedUsers as $assignUser
            ) {

                mobilePushNotification(
                    $assignUser,
                    $mobileData
                );
            }

            return response()->json([

                'status' => true,

                'message' =>
                "Permit {$statusText} successfully",

                'data' => $details

            ], 200);
        } catch (\Exception $ex) {

            return response()->json([

                'status' => false,

                'message' =>
                $ex->getMessage(),

                'line' =>
                $ex->getLine()

            ], 500);
        }
    }
    public function deleteEvidence(Request $request)
    {
        try {

            $user = Auth::guard('api')->user();

            if (!$user) {

                return response()->json([
                    'status' => false,
                    'message' => 'Unauthenticated'
                ], 401);
            }

            $validator = Validator::make(
                $request->all(),
                [
                    'id' => 'required'
                ],
                [
                    'id.required' => 'Evidence ID is required'
                ]
            );

            if ($validator->fails()) {

                return response()->json([
                    'status' => false,
                    'message' => $validator->errors()->first(),
                    'errors' => $validator->errors()
                ], 422);
            }

            $id = $request->id;

            $image = $this->ptw_lifting_img->find($id);

            if (!$image) {

                return response()->json([
                    'status' => false,
                    'message' => 'Evidence image not found'
                ], 404);
            }

            if (
                $image->ptw_pre_file_path &&
                file_exists(public_path($image->ptw_pre_file_path))
            ) {

                unlink(public_path($image->ptw_pre_file_path));
            }

            $image->update([
                'ptw_pre_attach_status' => '0',
                'trash' => 'YES',
                'updated_by' => $user->id
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Evidence image deleted successfully'
            ], 200);
        } catch (\Exception $e) {

            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
                'line' => $e->getLine()
            ], 500);
        }
    }

    public function deleteOtherImage(Request $request)
    {
        try {

            $user = Auth::guard('api')->user();

            if (!$user) {

                return response()->json([
                    'status' => false,
                    'message' => 'Unauthenticated'
                ], 401);
            }

            $validator = Validator::make(
                $request->all(),
                [
                    'id' => 'required'
                ],
                [
                    'id.required' => 'Document ID is required'
                ]
            );

            if ($validator->fails()) {

                return response()->json([
                    'status' => false,
                    'message' => $validator->errors()->first(),
                    'errors' => $validator->errors()
                ], 422);
            }

            $id = $request->id;

            $doc = $this->ptw_lifting_img_oth->find($id);

            if (!$doc) {

                return response()->json([
                    'status' => false,
                    'message' => 'Document not found'
                ], 404);
            }

            if (
                $doc->ptw_pre_file_path &&
                file_exists(public_path($doc->ptw_pre_file_path))
            ) {

                unlink(public_path($doc->ptw_pre_file_path));
            }

            $doc->update([
                'ptw_pre_attach_status' => '0',
                'trash' => 'YES',
                'updated_by' => $user->id
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Document deleted successfully'
            ], 200);
        } catch (\Exception $e) {

            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
                'line' => $e->getLine()
            ], 500);
        }
    }

    public function viewLiftingPermit($id)
    {
        try {

            $user = Auth::guard('api')->user();

            if (!$user) {

                return response()->json([
                    'status' => false,
                    'message' => 'Unauthenticated'
                ], 401);
            }

            $ptw_id = $id;

            $currentDateTime = Carbon::now()
                ->setTimezone('Asia/Kolkata')
                ->format('Y-m-d H:i:s');

            $precaution_status_drop = PRE_STATUS;

            $Permit_Permission = INCPERM;

            $user_id = $user->id;

            $username = getUsername($user_id);

            $Designation = getUserdesignation(
                $user->designation_id
            );

            $ptw_lifting_main = $this->ptw_lifting_permit
                ->find($ptw_id);

            if (!$ptw_lifting_main) {

                return response()->json([
                    'status' => false,
                    'message' => 'Lifting Permit not found'
                ], 404);
            }

            $getprecautiondatas = $this->ptw_lwt_mas
                ->select('*')
                ->where('required_status', '1')
                ->get();

            $ptw_hira = $this->ptw_hira
                ->select('*')
                ->where('hira_status', '1')
                ->where('permit', '4')
                ->where('approve_status', '1')
                ->get();

            $items = $this->ptw_lifting_Item
                ->where('fk_ptw_id', $ptw_id)
                ->get()
                ->keyBy('fk_precaution_id');

            $ptw_lifting_evidences = $this->ptw_lifting_img
                ->where('fk_ptw_id', $ptw_id)
                ->get()
                ->groupBy('fk_img_precaution_id');

            $ptw_lifting_img_work = $this->ptw_lifting_img_oth
                ->where('fk_ptw_id', $ptw_id)
                ->where('ptw_pre_file_type', '2')
                ->first();

            $ptw_lifting_img_oth = $this->ptw_lifting_img_oth
                ->where('fk_ptw_id', $ptw_id)
                ->where('ptw_pre_file_type', '1')
                ->get();

            $selectedEmployee = explode(
                ',',
                $ptw_lifting_main->ptw_approved_by
            );

            $selectedHiraIds = collect(
                explode(',', $ptw_lifting_main->ptw_hira)
            )
                ->filter()
                ->map(fn($id) => (int) $id)
                ->values();

            // Reviewer Logs
            $reviewer_log = $this->ptw_lifting_app
                ->where('fk_ptw_app_id', $ptw_id)
                ->whereIn('approval_type_id', [1, 2])
                ->get();

            $getreviewImage = $this->ptw_lifting_img_app
                ->where('fk_ptw_id', $ptw_id)
                ->where('ptw_pre_file_type', 1)
                ->get();

            // Approver Logs
            $approver_log = $this->ptw_lifting_app
                ->where('fk_ptw_app_id', $ptw_id)
                ->whereIn('approval_type_id', [3, 4])
                ->get();

            $getapproverImage = $this->ptw_lifting_img_app
                ->where('fk_ptw_id', $ptw_id)
                ->where('ptw_pre_file_type', 2)
                ->get();

            // Final Logs
            $final_log = $this->ptw_lifting_app
                ->where('fk_ptw_app_id', $ptw_id)
                ->whereIn('approval_type_id', [5, 6])
                ->get();

            $getfinalImage = $this->ptw_lifting_img_app
                ->where('fk_ptw_id', $ptw_id)
                ->where('ptw_pre_file_type', 3)
                ->get();

            return response()->json([

                'status' => true,

                'message' => 'Lifting Permit View',

                'data' => [

                    'user' => $user,

                    'user_id' => $user_id,

                    'username' => $username,

                    'designation' => $Designation,

                    'currentDateTime' => $currentDateTime,

                    'precaution_status_drop' => $precaution_status_drop,

                    'permit_permission' => $Permit_Permission,

                    'ptw_lifting_main' => $ptw_lifting_main,

                    'getprecautiondatas' => $getprecautiondatas,

                    'itemsByPrecaution' => $items,

                    'imagesByPrecaution' => $ptw_lifting_evidences,

                    'ptw_lifting_img_work' => $ptw_lifting_img_work,

                    'ptw_lifting_img_oth' => $ptw_lifting_img_oth,

                    'selectedEmployee' => $selectedEmployee,

                    'selectedHiraIds' => $selectedHiraIds,

                    'ptw_hira' => $ptw_hira,

                    'reviewer_log' => $reviewer_log,

                    'getreviewImage' => $getreviewImage,

                    'approver_log' => $approver_log,

                    'getapproverImage' => $getapproverImage,

                    'final_log' => $final_log,

                    'getfinalImage' => $getfinalImage,
                ]

            ], 200);
        } catch (\Exception $ex) {

            return response()->json([
                'status' => false,
                'message' => $ex->getMessage(),
                'line' => $ex->getLine()
            ], 500);
        }
    }
}
