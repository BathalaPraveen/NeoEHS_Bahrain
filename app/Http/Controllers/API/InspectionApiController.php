<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Exception;
use DataTables;
use App\Models\Admin\Master\Unit;

use App\Models\Admin\Master\Company;
use Illuminate\Support\Carbon;
use App\Models\Admin\Master\Location;
use App\Models\UserRole;
use App\Models\Contractor\Competency;
use App\Models\Contractor\Contractor;
use App\Models\Admin\Master\Designation;
use App\Models\Admin\EmployeeManagement\EmployeeType;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Inspection\Inspection_Model;
use App\Models\Inspection\Monthly\Monthly_items_model;
use App\Models\Inspection\Monthly\Monthly_images;
use Illuminate\Support\Facades\Validator;
use Spatie\SimpleExcel\SimpleExcelWriter;
use App\Models\Admin\Master\Project;
use App\Models\Inspection\Inspection_Category_Model;
use App\Models\Inspection\Inspection_SubCategory_Model;
use App\Models\Inspection\Inspection_SubCategoryData_Model;
use App\Models\Admin\Observation\Obs_images;
use App\Models\Admin\Observation\Observation_Activities_Model;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use App\Models\Admin\EmployeeManagement\Employee;
use App\Models\Inspection\Monthly\MonthlyRisk_log;
use App\Models\Inspection\Monthly\MonthlyEscalation_log;
use App\Models\Inspection\Monthly\MonthlyAction_log;
use App\Models\Inspection\Monthly\MonthlyApproval_log;
use App\Models\Admin\Observation\StatusMain;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

use App\Mail\Inspection\InspectionSupervisoremail;
use App\Mail\Inspection\InspectionEmail;
use App\Mail\Inspection\InspectionCAemail;
use App\Mail\Inspection\InspectionApprovalmail;
use App\Mail\Inspection\CronInspectionatarEmail;

class InspectionApiController extends Controller
{
    private $inspection;
    private $monthly_items;
    private $company;
    private $location;
    private $unit;
    private $contractor;
    private $competency;
    private $UserRole;
    private $Designation;
    private $EmployeeType;
    private $inspection_category;
    private $observation_activities;
    private $Obs_images;
    private $employee;
    private $MonthlyRisk_log;
    private $MonthlyEscalation_log;
    private $MonthlyAction_log;
    private $MonthlyApproval_log;
    private $StatusMain;
    private $category;
    private $Project;
    private $sub_category;
    private $sub_category_data;
    private $Monthly_images;
    public function __construct()
    {
        $this->inspection = new Inspection_Model();
        $this->sub_category = new Inspection_SubCategory_Model();
        $this->sub_category_data = new Inspection_SubCategoryData_Model();
        $this->category = new Inspection_Category_Model();
        $this->monthly_items = new Monthly_items_model();
        $this->Monthly_images = new Monthly_images();
        $this->company = new Company();
        $this->unit = new Unit();
        $this->location = new Location();
        $this->contractor = new Contractor();
        $this->competency = new Competency();
        $this->UserRole = new UserRole();
        $this->Designation = new Designation();
        $this->EmployeeType = new EmployeeType();
        $this->inspection_category = new Inspection_Category_Model();
        $this->observation_activities = new Observation_Activities_Model();
        $this->Obs_images = new Obs_images();
        $this->Project = new Project();
        $this->employee = new Employee();
        $this->MonthlyRisk_log = new MonthlyRisk_log();
        $this->MonthlyEscalation_log = new MonthlyEscalation_log();
        $this->MonthlyAction_log = new MonthlyAction_log();
        $this->MonthlyApproval_log = new MonthlyApproval_log();
        $this->StatusMain = new StatusMain();
    }
    public function Add()
    {
        try {
            $companyList  = $this->company->select('id', 'company_name')->where('status', '1')->get();
            $locationList  = $this->location->select('id', 'location_name')->where('status', '1')->get();
            $unitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
            $employeetype  = $this->EmployeeType->select('id', 'employee_type')->where('status', '1')->get();
            $inspection_category  = $this->inspection_category->select('id', 'category')->where('trash', 'NO')->get();
            $projectList  = $this->Project->select('id', 'project_name')->where('status', '1')->get();
            $user_id = Auth::id();
            $user = Auth::user();
            $username = getUsername($user_id);
            $Designation = getUserdesignation($user_id);
            $currentDateTime = Displaydatetimeformat(Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'));
            $owner_list = [
                '' => 'Select Owner',
                '1' => 'Owner Sana Taibah',
            ];
            $owner_engineer_list = [
                '' => 'Select Owner Engineer Name',
                '1' => 'Owner Engineer OCA Global',
            ];
            $EPC_list = [
                '' => 'Select Owner Engineer Name',
                '1' => 'EPC Power China',
            ];
            $risk_rating = [
                '1' => 'Low',
                '2' => 'Medium',
                '3' => 'High',
            ];
            $editOwner_id = array_key_exists('', $owner_list) ? '1' : key($owner_list);
            $data = array(
                'companyList' => $companyList,
                'locationList' => $locationList,
                'unitList' => $unitList,
                'employeetype' => $employeetype,
                'username' => $username,
                'user_id' => $user_id,
                'user' => $user,
                'owner_list' => $owner_list,
                'owner_engineer_list' => $owner_engineer_list,
                'EPC_list' => $EPC_list,
                'risk_rating' => $risk_rating,
                'editOwner_id' => $editOwner_id,
                'currentDateTime' => $currentDateTime,
                'Designation' => $Designation,
                'projectList' => $projectList,
                'inspection_category' => $inspection_category,
                'getItemdatas' => '',
                'isatar' => false,
                'dropmonthlystatus' => MONTH_STATUS,
            );
            return response()->json([
                'status' => true,
                'message' => 'Inspection Add Data',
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


    public function storeInspection(Request $request)
    {
        try {

            $user = Auth::guard('api')->user();

            if (!$user) {

                return response()->json([
                    'status' => false,
                    'message' => 'Unauthenticated'
                ], 401);
            }

            $action_type = $request->input('action_type');

            $itemsChecked = $request->input('item');

            $is_checked = data_get(
                $itemsChecked,
                'is_checked',
                []
            );

            if ($action_type == 0) {

                $is_closed = 2;
            } elseif (empty($is_checked)) {

                $is_closed = 1;
            } else {

                $is_closed = 0;
            }

            // Validation Rules
            $rules = [

                'cont_company' => 'required',
                'cont_location' => 'required',
                'cont_unit' => 'required',
                'cont_dept' => 'required',

            ];

            if ($action_type != 0) {

                $rules['ins_project_id'] = 'required';
                $rules['ins_cat_id'] = 'required';
                $rules['ins_date'] = 'required|date';
            }

            $messages = [

                'cont_company.required' =>
                'Company Name is required.',

                'cont_location.required' =>
                'Location Name is required.',

                'cont_unit.required' =>
                'Unit Name is required.',

                'cont_dept.required' =>
                'Department Name is required.',

                'ins_project_id.required' =>
                'Project is required.',

                'ins_cat_id.required' =>
                'HSE Category is required.',

                'ins_date.required' =>
                'Date of Inspection is required.',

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

            // Store Inspection
            $inspection = $this->inspection->store();

            // Items
            $subCatDataIds =
                $request->input(
                    'item.sub_cat_data_id',
                    []
                );

            $subCatIds =
                $request->input(
                    'item.ins_sub_id',
                    []
                );

            $selections =
                $request->input(
                    'item.selection',
                    []
                );

            $notes =
                $request->input(
                    'item.notes',
                    []
                );

            $is_checked =
                $request->input(
                    'item.is_checked',
                    []
                );

            foreach ($subCatDataIds as $key => $subCatDataId) {

                $selection =
                    $selections[$key] ?? null;

                $note =
                    trim($notes[$key] ?? '');

                $checked =
                    $is_checked[$key] ?? 0;

                $subCatId =
                    $subCatIds[$key] ?? null;

                if ($checked == 1 || $note != '') {

                    $data = [

                        'inspection_id' =>
                        $inspection->ins_auto_id,

                        'sub_category_id' =>
                        $subCatId,

                        'sub_category_data_id' =>
                        $subCatDataId,

                        'selection' =>
                        $selection,

                        'notes' =>
                        $note,

                        'is_checked' =>
                        $checked,

                    ];

                    $this->monthly_items
                        ->itemstore($data);
                }
            }

            // File Upload
            $files = $request->file('images');

            if (!empty($files)) {

                $destinationPath =
                    storage_path(
                        'app/public/inspection/evidence'
                    );

                if (!File::exists($destinationPath)) {

                    File::makeDirectory(
                        $destinationPath,
                        0777,
                        true,
                        true
                    );
                }

                foreach ($files as $subcatdataId => $fileGroup) {

                    foreach ($fileGroup as $file) {

                        if ($file && $file->isValid()) {

                            $fileName =
                                Str::uuid()->toString()
                                . '.'
                                . $file->getClientOriginalExtension();

                            $fileExt =
                                $file->getClientOriginalExtension();

                            $fileSize =
                                $file->getSize();

                            $fileType =
                                $file->getMimeType();

                            $file->move(
                                $destinationPath,
                                $fileName
                            );

                            $filePath =
                                'storage/inspection/evidence/'
                                . $fileName;

                            $this->Monthly_images
                                ->store_image([

                                    'inspection_id' =>
                                    $inspection->ins_auto_id,

                                    'sub_cat_data_id' =>
                                    $subcatdataId,

                                    'file_path' =>
                                    $filePath,

                                    'file_name' =>
                                    $fileName,

                                    'original_name' =>
                                    $file->getClientOriginalName(),

                                    'file_type' =>
                                    $fileType,

                                    'file_ext' =>
                                    $fileExt,

                                    'file_size' =>
                                    $fileSize,

                                ]);
                        }
                    }
                }
            }

            // Notification Logic
            $itemsData = $this->monthly_items
                ->where(
                    'fk_insp_main_auto_id',
                    $inspection->ins_auto_id
                )
                ->where('send_to_atar', 1)
                ->where('send_notify', 0)
                ->where('insp_app_status', 1)
                ->get();

            foreach ($itemsData as $item) {

                $inspection_category =
                    $this->inspection_category
                    ->find($item->fk_item_cat_id);

                $details = [

                    'insp_atar_uni_id' =>
                    $item->insp_atar_uni_id,

                    'insp_reporter_id' =>
                    $item->insp_reporter_id,

                    'insp_report_datetime' =>
                    $item->insp_report_datetime,

                    'fk_item_cat_id' =>
                    $inspection_category->category
                        ?? null,

                    'created_at' =>
                    $item->created_at,

                ];

                if ($action_type != 0) {

                    $reporter_email =
                        getsingleUseremail(
                            $item->insp_reporter_id
                        );

                    if (!empty($reporter_email)) {

                        Mail::to($reporter_email)
                            ->queue(
                                new InspectionEmail($details)
                            );
                    }

                    // Notification
                    $message =
                        'New Inspection ATAR has been created';

                    $img = asset(
                        'assets/images/notifcation.png'
                    );

                    $notificationData = [

                        'notification_type' => 1,

                        'module_type' => 10,

                        'notification_message' =>
                        $message,

                        'mobile_notification' =>
                        json_encode([

                            'title' => $message,

                            'message' =>
                            getUsername(
                                $item->insp_reporter_id
                            )
                                . ' has created a New Inspection ATAR',

                            'icon' => $img,

                            'module' => 2,

                            'style' =>
                            'font-size: 1rem;'

                        ]),

                        'assigned_user' =>
                        $item->insp_reporter_id,

                        'created_by' =>
                        $user->id,

                    ];

                    notificationSave($notificationData);
                }

                $this->monthly_items
                    ->where(
                        'insp_item_auto_id',
                        $item->insp_item_auto_id
                    )
                    ->update([
                        'send_notify' => 1
                    ]);
            }

            return response()->json([

                'status' => true,

                'message' =>
                'Inspection created successfully',

                'inspection_id' =>
                $inspection->ins_auto_id

            ], 200);
        } catch (\Exception $e) {

            return response()->json([

                'status' => false,

                'message' => $e->getMessage(),

                'line' => $e->getLine()

            ], 500);
        }
    }
    public function InspectionList(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json([
                    'status' => false,
                    'message' => 'Unauthenticated'
                ], 401);
            }
            $InspectionList =
                $this->inspection
                ->apilist();
            return response()->json([
                'status' => true,
                'message' => 'Inspection List',
                'count' => count($InspectionList),
                'data' => $InspectionList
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
    public function deleteInspection(Request $request)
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
                    'message' => 'Inspection ID is required'
                ], 400);
            }
            $id = $request->id;
            $delete = $this->inspection->deleterecord($id);
            if ($delete) {
                return response()->json([
                    'status' => true,
                    'message' => 'Inspection deleted successfully'
                ], 200);
            }
            return response()->json([
                'status' => false,
                'message' => 'Inspection not found'
            ], 404);
        } catch (\Exception $ex) {
            return response()->json([
                'status' => false,
                'message' => $ex->getMessage(),
                'line' => $ex->getLine()
            ], 500);
        }
    }
    public function edit($ins_auto_id)
    {
        try {

            $user = Auth::guard('api')->user();
            $id = $ins_auto_id;
            $currentDateTime = Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');
            $inspectionData = $this->inspection->find($id);
            $getItemdatas = $this->monthly_items->where('fk_insp_main_auto_id', $id)->get();
            $getItemdatas = $getItemdatas->toArray();
            $owner_list = [
                '' => 'Select Owner',
                '1' => 'Owner Sana Taibah',
            ];
            $owner_engineer_list = [
                '' => 'Select Owner Engineer Name',
                '1' => 'Owner Engineer OCA Global',
            ];
            $EPC_list = [
                '' => 'Select Owner Engineer Name',
                '1' => 'EPC Power China',
            ];
            $risk_rating = [
                '1' => 'Low',
                '2' => 'Medium',
                '3' => 'High',
            ];
            $companyList  = $this->company->select('id', 'company_name')->where('status', '1')->get();
            $inspection_category  = $this->inspection_category->select('id', 'category')->where('trash', 'NO')->get();
            $editOwner_id = array_key_exists('', $owner_list) ? '1' : key($owner_list);
            $projectList  = $this->Project->select('id', 'project_name')->where('status', '1')->get();
            $data = array(
                'inspectionData' => $inspectionData,
                'companyList' => $companyList,
                'owner_list' => $owner_list,
                'editOwner_id' => $editOwner_id,
                'owner_engineer_list' => $owner_engineer_list,
                'EPC_list' => $EPC_list,
                'risk_rating' => $risk_rating,
                'projectList' => $projectList,
                'inspection_category' => $inspection_category,
                'dropmonthlystatus' => MONTH_STATUS,
                'getItemdatas' => $getItemdatas,
                'currentDateTime' => $currentDateTime,
                'isatar' => true,
            );

            return response()->json([
                'status' => true,
                'message' => 'Inspection edit data fetched successfully',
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

    public function update(Request $request, $ins_auto_id)
    {

        try {

            $user = Auth::guard('api')->user();
            $inspectionId =  $ins_auto_id;
            $action_type = $request->input('action_type');
            $itemsChecked = $request->input('item');
            $is_checked = data_get($itemsChecked, 'is_checked', []);
            if ($action_type == 0) {
                $is_closed = 2;
            } elseif (empty($is_checked)) {
                $is_closed = 1;
            } else {
                $is_closed = 0;
            }
            $userdataUpdate =  $this->inspection->updateinspection($inspectionId);
            $subCatDataIds = $request->input('item.sub_cat_data_id', []);
            $subCatIds = $request->input('item.ins_sub_id') ?? [];
            $selections = $request->input('item.selection', []);
            $notes = $request->input('item.notes', []);
            $ins_item_id = $request->input('item.ins_item_id', []);
            $is_checked = $request->input('item.is_checked', []);
            $ins_item_uni_id = $request->input('item.ins_item_uni_id', []);
            foreach ($subCatDataIds as $key => $subCatDataId) {
                $selection = $selections[$key] ?? null;
                $note = trim($notes[$key] ?? '');
                $checked = $is_checked[$key] ?? 0;
                $subCatId = $subCatIds[$key] ?? null;
                $data = [
                    'inspection_id' => $inspectionId,
                    'sub_category_id' => $subCatId,
                    'sub_category_data_id' => $subCatDataId,
                    'selection' => $selection,
                    'notes' => $note,
                    'is_checked' => $checked,
                ];
                if (!empty($ins_item_id[$key])) {
                    $this->monthly_items->itemupdate($ins_item_id[$key], $data);
                } elseif ($checked == 1 || $note !== '') {
                    $this->monthly_items->itemstore($data);
                }
            }
            //  Handle images
            $files = $request->file('images');
            $existingImages = $request->input('existing_image', []);
            $imageIds = $request->input('image_id', []);
            $catIds = $request->input('cat_id', []);
            if (!empty($files)) {

                // 🔹 Destination folder
                $destinationPath = storage_path('app/public/inspection/evidence');

                // 🔹 Create directory if not exists
                if (!File::exists($destinationPath)) {
                    // dd($destinationPath);
                    File::makeDirectory($destinationPath, 0777, true, true);
                }

                foreach ($files as $subcatdataId => $fileGroup) {

                    foreach ($fileGroup as $key => $file) {

                        if ($file && $file->isValid()) {

                            $imageId  = $imageIds[$subcatdataId][$key] ?? null;
                            $catId    = $catIds[$subcatdataId][$key] ?? null;
                            $subcatId = $subCatIds[$subcatdataId] ?? null;

                            // 🔹 File details
                            $fileName = Str::uuid()->toString() . '.' . $file->getClientOriginalExtension();
                            $fileExt  = $file->getClientOriginalExtension();
                            $fileSize = $file->getSize();
                            $fileType = $file->getMimeType();

                            // 🔹 Move file
                            $file->move($destinationPath, $fileName);

                            // 🔹 DB path (PUBLIC)
                            $filePath = 'storage/inspection/evidence/' . $fileName;

                            /* ================= UPDATE EXISTING IMAGE ================= */
                            if (!empty($imageId) && !empty($existingImages[$subcatdataId][$key])) {

                                $oldFilePath = public_path($existingImages[$subcatdataId][$key]);

                                if (File::exists($oldFilePath)) {
                                    File::delete($oldFilePath);
                                }

                                $this->Monthly_images->update_image($imageId, [
                                    'inspection_id'    => $inspectionId,
                                    'fk_img_item_id'   => $imageId,
                                    'fk_img_cat_id'    => $catId,
                                    'fk_img_subcat_id' => $subcatId,
                                    'sub_cat_data_id'  => $subcatdataId,
                                    'file_path'        => $filePath,
                                    'file_name'        => $fileName,
                                    'original_name'    => $file->getClientOriginalName(),
                                    'file_type'        => $fileType,
                                    'file_ext'         => $fileExt,
                                    'file_size'        => $fileSize,
                                ]);
                            }
                            /* ================= INSERT NEW IMAGE ================= */ else {

                                $this->Monthly_images->store_image([
                                    'inspection_id'    => $inspectionId,
                                    'fk_img_item_id'   => null,
                                    'fk_img_subcat_id' => $subcatId,
                                    'sub_cat_data_id'  => $subcatdataId,
                                    'file_path'        => $filePath,
                                    'file_name'        => $fileName,
                                    'original_name'    => $file->getClientOriginalName(),
                                    'file_type'        => $fileType,
                                    'file_ext'         => $fileExt,
                                    'file_size'        => $fileSize,
                                ]);
                            }
                        }
                    }
                }
            }
            $itemsData = $this->monthly_items
                ->where('fk_insp_main_auto_id', $inspectionId)
                ->where('send_to_atar', 1)
                ->where('send_notify', 0)
                ->where('insp_app_status', 1)
                ->get();
            $allDetails = [];
            foreach ($itemsData as $item) {
                $inspection_category = $this->inspection_category->find($item->fk_item_cat_id);
                $details = [
                    'insp_atar_uni_id' => $item->insp_atar_uni_id,
                    'insp_reporter_id' => $item->insp_reporter_id,
                    'insp_reporter_desg_id' => $item->insp_reporter_desg_id,
                    'insp_report_datetime' => $item->insp_report_datetime,
                    'insp_epc_id' => $item->insp_epc_id,
                    'insp_comp_id' => $item->insp_comp_id,
                    'insp_area_id' => $item->insp_area_id,
                    'insp_building_id' => $item->insp_building_id,
                    'insp_dept_id' => $item->insp_dept_id,
                    'insp_project_id' => $item->insp_project_id,
                    'fk_item_cat_id' => $inspection_category->category ?? null,
                    'created_at' => $item->created_at,
                ];

                $allDetails[] = $details;
                if ($action_type != 0) {
                    $reporter_email = getsingleUseremail($item->insp_reporter_id);
                    Mail::to($reporter_email)->queue(new InspectionEmail($details));

                    // notification
                    $notfid = $item->insp_item_auto_id;
                    $message = 'New Inspection ATAR has been created';
                    $img = asset('assets/images/notifcation.png');
                    $notificationData = array(
                        'notification_type' => 1,
                        'module_type' => 10,
                        'notification_message' => $message,
                        'mobile_notification' => json_encode(value: array(
                            'title' => $message,
                            'message' => getUsername($item->insp_reporter_id) . ' has created a New Inspection ATAR on ' . displaydateformat($item->created_at) . ' and Reported Date & Time' . Displaydatetimeformat($item->insp_report_datetime),
                            'icon' => $img,
                            'module' => 2,
                            'style' => 'font-size: 1rem;'
                        )),
                        'web_link' => admin_url('monthly_inspection/atar_view/' . encryptId($notfid)),
                        'assigned_user' => $item->insp_reporter_id,
                        'created_by' => Auth::id(),
                    );
                    notificationSave($notificationData);
                }
                $updated =  $this->monthly_items->where('insp_item_auto_id', $notfid)->update([
                    'send_notify' => 1,
                ]);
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

    public function inspectionView($id)
    {
        try {

            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json([
                    'status' => false,
                    'message' => 'Unauthenticated'
                ], 401);
            }
            $ins_auto_id = $id;
            $inspectionData =
                $this->inspection
                ->where('ins_auto_id', $ins_auto_id)
                ->first();

            if (!$inspectionData) {
                return response()->json([
                    'status' => false,
                    'message' => 'Inspection not found'
                ], 404);
            }
            $itemsData = $this->monthly_items->getitems($ins_auto_id);
            $inspection_category = $this->inspection_category->find($inspectionData->ins_cat_id);
            $inspection_subcategorydata = $this->sub_category_data->getsubcatdata($inspectionData->ins_cat_id);
            $getEvidencedatas = $this->Monthly_images->view($ins_auto_id);
            $monthly_status = [
                '0' => 'Yes',
                '1' => 'No',
            ];
            $employeeList = $this->employee->select('user_id', 'emp_name', 'user_role')->where('status', '2')->get();
            return response()->json([
                'status' => true,
                'message' =>
                'Inspection View',
                'data' => [
                    'inspectionData' =>
                    $inspectionData,
                    'itemData' =>
                    $itemsData,
                    'subcategorydata' =>
                    $inspection_subcategorydata,
                    'inspcat' =>
                    $inspection_category->category
                        ?? null,
                    'employeeList' =>
                    $employeeList,
                    'evidenceData' =>
                    $getEvidencedatas,
                    'monthly_status' =>
                    $monthly_status,
                ]
            ], 200);
        } catch (\Exception $error) {
            return response()->json([
                'status' => false,
                'message' =>
                $error->getMessage(),
                'line' =>
                $error->getLine()
            ], 500);
        }
    }
}
