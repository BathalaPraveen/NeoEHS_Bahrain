<?php

namespace App\Http\Controllers\API\Emergency;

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

class EmergencyApiController extends Controller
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



    public function getDisasterDetails(Request $request)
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

                'disaster_id' => 'required'

            ];

            $messages = [

                'disaster_id.required' =>
                'Disaster ID is required.'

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

            $disasterId = $request->disaster_id;

            $equipment = $this->protective_equipment
                ->getEqumentsDisasterBased($disasterId);

            $equipmentIds = $equipment
                ->pluck('id')
                ->toArray();

            $equipmentUsage = $this->equipment_steps
                ->getEqumentsUsages($equipmentIds);

            $procedures = $this->disaster_procedures
                ->getprocedures($disasterId);

            $contacts = $this->emgcy_contact
                ->getcontacts($disasterId);

            return response()->json([

                'status' => true,

                'message' =>
                'Disaster Details',

                'data' => [

                    'equipment' =>
                    $equipment,

                    'equipmentUsage' =>
                    $equipmentUsage,

                    'procedures' =>
                    $procedures,

                    'contacts' =>
                    $contacts

                ]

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
    public function emergencyAlertList(Request $request)
    {
        try {

            $user = Auth::guard('api')->user();

            if (!$user) {
                return response()->json([
                    'status' => false,
                    'message' => 'Unauthenticated'
                ], 401);
            }

            $data = $this->emergency_alert->apilist();

            return response()->json([
                'status' => true,
                'message' => 'Emergency Alert List',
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
    public function addEmergencyAlert()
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

            $typ_disaster = $this->typ_disaster
                ->select('id', 'typeof_disasters')
                ->where('status', '1')
                ->get();

            $currentDateTime = Carbon::now()
                ->setTimezone('Asia/Kolkata')
                ->format('Y-m-d H:i:s');

            $user_id = $user->id;

            $user_type = $user->designation_id;

            $username = getUserRoleName($user_id);

            $Designation = getUserdesignation($user_type);

            $data = [

                'companyList' =>
                $companyList,

                'unitList' =>
                $unitList,

                'user' =>
                $user,

                'username' =>
                $username,

                'currentDateTime' =>
                $currentDateTime,

                'Designation' =>
                $Designation,

                'user_id' =>
                $user_id,

                'typ_disaster' =>
                $typ_disaster,

            ];

            return response()->json([

                'status' => true,

                'message' => 'Emergency Alert Add Data',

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

            $rules = [

                'cont_company' => 'required',

                'cont_unit' => 'required',

                'cont_location' => 'required',

                'cont_dept' => 'required',

                'disaster' => 'required',

                'description' => 'required',
            ];

            $messages = [

                'cont_company.required' => 'Company is required.',

                'cont_unit.required' => 'Unit is required.',

                'cont_location.required' => 'Location is required.',

                'cont_dept.required' => 'Department is required.',

                'disaster.required' => 'Disaster is required.',

                'description.required' => 'Description is required.',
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

            $emergency = $this->emergency_alert->store();

            $details = [

                'emgcy_alert_id' =>
                $emergency['emgcy_alert_id'],

                'alert_unique_id' =>
                $emergency['alert_unique_id'],

                'reporter_id' =>
                $emergency['reporter_id'],

                'reporter_designation_id' =>
                $emergency['reporter_designation_id'],

                'created_date_time' =>
                $emergency['created_date_time'],

                'company_id' =>
                $emergency['company_id'],

                'unit_id' =>
                $emergency['unit_id'],

                'location_id' =>
                $emergency['location_id'],

                'department_id' =>
                $emergency['department_id'],

                'disaster_type_id' =>
                $emergency['disaster_type_id'],

                'department_group' =>
                $emergency['department_groups'],

                'employess' =>
                $emergency['employess'],

                'UpdateorCreate' =>
                1,
            ];

            $emplist = is_array($emergency['employess'])
                ? $emergency['employess']
                : explode(',', $emergency['employess']);

            $assignedUsers = array_unique($emplist);

            $officer_email = getUseremail($assignedUsers);

            if (!is_array($officer_email)) {

                $officer_email = explode(
                    ',',
                    $officer_email
                );
            }

            $officer_email = array_unique(
                array_map(
                    'trim',
                    $officer_email
                )
            );

            if (!empty($officer_email)) {

                Mail::to($officer_email)->queue(
                    new EmergencyStoreAndUpdateEmail($details)
                );
            }

            $notfid =
                $emergency['emgcy_alert_id'];

            $message =
                'New Emergency Alert has been created';

            $img =
                asset(
                    'assets/images/notifcation.png'
                );

            $mobileData = [

                'title' =>
                $message,

                'message' =>
                getUsername(
                    $emergency['reporter_id']
                ) .
                    ' has created an Emergency Alert on ' .
                    displaydateformat(
                        $emergency['created_at']
                    ) .
                    ' and Reported Date & Time ' .
                    Displaydatetimeformat(
                        $emergency['created_date_time']
                    ),

                'icon' =>
                $img,

                'module' =>
                14,

                'style' =>
                'font-size: 1rem;'
            ];

            $notificationData = [

                'notification_type' =>
                1,

                'module_type' =>
                14,

                'notification_message' =>
                $message,

                'mobile_notification' =>
                json_encode($mobileData),

                'web_link' =>
                admin_url(
                    'emergency/alert/view/' .
                        ($notfid)
                ),

                'assigned_user' =>
                implode(
                    ',',
                    $assignedUsers
                ),

                'created_by' =>
                $user->id,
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

            DB::commit();

            return response()->json([

                'status' => true,

                'message' =>
                'Emergency Alert Created Successfully',

                'data' =>
                $details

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

    public function edit($emgcy_alert_id)
    {
        try {

            $user = Auth::guard('api')->user();

            if (!$user) {

                return response()->json([

                    'status' => false,

                    'message' => 'Unauthenticated'

                ], 401);
            }

            $id = decryptId($emgcy_alert_id);

            $EmergencyData = $this->emergency_alert->find($id);

            if (!$EmergencyData) {

                return response()->json([

                    'status' => false,

                    'message' => 'Emergency Alert Data Not Found'

                ], 404);
            }

            $selectedEmployee = !empty($EmergencyData->employess)
                ? explode(',', $EmergencyData->employess)
                : [];

            $selectedDepartment = !empty($EmergencyData->department_groups)
                ? explode(',', $EmergencyData->department_groups)
                : [];

            $companyList = $this->company
                ->select('id', 'company_name')
                ->where('status', '1')
                ->get();

            $unitList = $this->unit
                ->select('id', 'unit_name')
                ->where('status', '1')
                ->get();

            $typ_disaster = $this->typ_disaster
                ->select('id', 'typeof_disasters')
                ->where('status', '1')
                ->get();

            $currentDateTime = Carbon::now()
                ->setTimezone('Asia/Kolkata')
                ->format('Y-m-d H:i:s');

            $data = [

                'EmergencyData' =>
                $EmergencyData,

                'companyList' =>
                $companyList,

                'unitList' =>
                $unitList,

                'typ_disaster' =>
                $typ_disaster,

                'selectedcompany' =>
                $EmergencyData->company_id,

                'selectedplant' =>
                $EmergencyData->unit_id,

                'selectedlocation' =>
                $EmergencyData->location_id,

                'selecteddepartment' =>
                $EmergencyData->department_id,

                'selectedEmployee' =>
                $selectedEmployee,

                'selectedDepartment' =>
                $selectedDepartment,

                'currentDateTime' =>
                $currentDateTime,

                'user_id' =>
                $user->id,

                'username' =>
                getUserRoleName($user->id),

                'Designation' =>
                getUserdesignation($user->designation_id),

                'user' =>
                $user
            ];

            return response()->json([

                'status' => true,

                'message' => 'Emergency Alert Edit Data',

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

            $emergencyId = $id;

            $emergencyData = $this->emergency_alert
                ->find($emergencyId);

            if (!$emergencyData) {

                return response()->json([

                    'status' => false,

                    'message' => 'Emergency Alert Not Found'

                ], 404);
            }

            $rules = [

                'cont_company'  => 'required',
                'cont_unit'     => 'required',
                'cont_location' => 'required',
                'cont_dept'     => 'required',
                'disaster'      => 'required',
                'description'   => 'required',
            ];

            $messages = [

                'cont_company.required'  => 'Company is required.',
                'cont_unit.required'     => 'Unit is required.',
                'cont_location.required' => 'Location is required.',
                'cont_dept.required'     => 'Department is required.',
                'disaster.required'      => 'Disaster is required.',
                'description.required'   => 'Description is required.',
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

            $request->merge([

                'emgcy_alert_id' => $emergencyId

            ]);

            $project = $this->emergency_alert->updates();

            if (!$project) {

                DB::rollback();

                return response()->json([

                    'status' => false,

                    'message' => 'Emergency Alert Update Failed'

                ], 404);
            }

            $emergency = $project->toArray();

            $details = [

                'emgcy_alert_id' =>
                $emergency['emgcy_alert_id'],

                'alert_unique_id' =>
                $emergency['alert_unique_id'],

                'reporter_id' =>
                $emergency['reporter_id'],

                'reporter_designation_id' =>
                $emergency['reporter_designation_id'],

                'created_date_time' =>
                $emergency['created_date_time'],

                'company_id' =>
                $emergency['company_id'],

                'unit_id' =>
                $emergency['unit_id'],

                'location_id' =>
                $emergency['location_id'],

                'department_id' =>
                $emergency['department_id'],

                'disaster_type_id' =>
                $emergency['disaster_type_id'],

                'department_group' =>
                $emergency['department_groups'],

                'employess' =>
                $emergency['employess'],

                'UpdateorCreate' =>
                1,
            ];

            $emplist = is_array($emergency['employess'])
                ? $emergency['employess']
                : explode(',', $emergency['employess']);

            $assignedUsers = array_unique($emplist);

            $officer_email = getUseremail($assignedUsers);

            if (!is_array($officer_email)) {

                $officer_email = explode(',', $officer_email);
            }

            $officer_email = array_unique(
                array_map('trim', $officer_email)
            );

            if (!empty($officer_email)) {

                Mail::to($officer_email)->queue(
                    new EmergencyStoreAndUpdateEmail($details)
                );
            }

            $notfid = $emergency['emgcy_alert_id'];

            $message = 'The Emergency Alert has been Updated';

            $img = asset('assets/images/notifcation.png');

            $notificationData = [

                'notification_type' =>
                1,

                'module_type' =>
                14,

                'notification_message' =>
                $message,

                'mobile_notification' =>
                json_encode([

                    'title' =>
                    $message,

                    'message' => (getUsername($emergency['updated_by'])) .
                        ' has updated an Emergency Alert on ' .
                        displaydateformat($emergency['updated_at']) .
                        ' and Reported Date & Time ' .
                        Displaydatetimeformat(
                            $emergency['created_date_time']
                        ),

                    'icon' =>
                    $img,

                    'module' =>
                    7,

                    'style' =>
                    'font-size: 1rem;'
                ]),

                'web_link' =>
                'emergency/alert/view/' .
                    ($notfid),

                'assigned_user' =>
                implode(',', $assignedUsers),

                'created_by' =>
                $user->id,
            ];

            notificationSave($notificationData);

            DB::commit();

            return response()->json([

                'status' => true,

                'message' =>
                'Emergency Alert Updated Successfully',

                'data' => $project

            ], 200);
        } catch (\Exception $ex) {

            DB::rollback();

            return response()->json([

                'status' => false,

                'message' => $ex->getMessage(),

                'line' => $ex->getLine(),

                'file' => $ex->getFile()

            ], 500);
        }
    }

    public function emergency_delete(Request $request)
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

                    'message' => 'Emergency Alert ID is required'

                ], 400);
            }

            $id = $request->id;

            $emergency = $this->emergency_alert->find($id);

            if (!$emergency) {

                return response()->json([

                    'status' => false,

                    'message' => 'Emergency Alert not found'

                ], 404);
            }

            $delete = $this->emergency_alert->deleterecord($id);

            if ($delete) {

                return response()->json([

                    'status' => true,

                    'message' => 'Emergency Alert deleted successfully'

                ], 200);
            }

            return response()->json([

                'status' => false,

                'message' => 'Delete failed'

            ], 500);
        } catch (\Exception $ex) {

            return response()->json([

                'status' => false,

                'message' => $ex->getMessage(),

                'line' => $ex->getLine(),

                'file' => $ex->getFile()

            ], 500);
        }
    }

    public function view($id)
    {
        try {
            $user = Auth::guard('api')->user();

            if (!$user) {

                return response()->json([

                    'status' => false,

                    'message' => 'Unauthenticated'

                ], 401);
            }

            $emergencyId = $id;

            $EmergencyData = $this->emergency_alert->find($emergencyId);

            if (!$EmergencyData) {

                return response()->json([

                    'status' => false,

                    'message' => 'Emergency Alert Not Found'

                ], 404);
            }

            $equipment = $this->protective_equipment
                ->getEqumentsDisasterBased(
                    $EmergencyData->disaster_type_id
                );

            $equipmentIds = $equipment
                ->pluck('id')
                ->toArray();

            $equipmentUsage = $this->equipment_steps
                ->getEqumentsUsages($equipmentIds);

            $procedures = $this->disaster_procedures
                ->getprocedures(
                    $EmergencyData->disaster_type_id
                );

            $contacts = $this->emgcy_contact
                ->getcontacts(
                    $EmergencyData->disaster_type_id
                );

            $data = [

                'EmergencyData' =>
                $EmergencyData,

                'equipment' =>
                $equipment,

                'equipmentUsage' =>
                $equipmentUsage,

                'procedures' =>
                $procedures,

                'contacts' =>
                $contacts,
            ];

            return response()->json([

                'status' => true,

                'message' => 'Emergency Alert View Data',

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
}
