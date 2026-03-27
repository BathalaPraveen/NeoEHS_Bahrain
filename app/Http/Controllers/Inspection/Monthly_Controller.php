<?php

namespace App\Http\Controllers\Inspection;

use Illuminate\Support\Facades\Session;
use DateTime;
use Response;
use Exception;
use DataTables;
use App\Models\Admin\Master\Unit;
use Illuminate\Http\Request;
use App\Models\Admin\Master\Company;
use Illuminate\Support\Carbon;
use App\Models\Admin\Master\Location;
use App\Models\UserRole;
use App\Models\Contractor\Competency;
use App\Models\Contractor\Contractor;
use App\Models\Admin\Master\Designation;
use App\Models\Admin\Master\Project;
use App\Models\Admin\EmployeeManagement\EmployeeType;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Inspection\Inspection_Model;
use App\Models\Inspection\Monthly\Monthly_items_model;
use App\Models\Inspection\Monthly\Monthly_images;
use Illuminate\Support\Facades\Validator;
use Spatie\SimpleExcel\SimpleExcelWriter;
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


class Monthly_Controller extends Controller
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
    public function index(Request $request)
    {
        if (Auth::check()) {

            if ($request->ajax()) {

                try {
                    $data =  $this->inspection->list();
                    $datatables = Datatables::of($data['data'])
                        ->addIndexColumn()
                        ->addColumn('ins_report_datetime', function ($row) {
                            return Displaydatetimeformat($row->ins_report_datetime);
                        })
                        ->addColumn('action', function ($row) {
                            $btn = '';
                            $user_id = Auth::id();
                            if (CheckUserPermission('view')) {
                                $btn .= ' <a href="' . admin_url('monthly_inspection/view/' . encryptId($row->ins_auto_id)) . '" class="" title="View">
                                <i class="fa-solid fa-eye"></i>
                                </a>';
                            }
                            if (CheckUserPermission('edit') && ($row->ins_app_status == 0)) {
                                $btn .= '<a href="' . admin_url('monthly_inspection/edit/' . encryptId($row->ins_auto_id)) . '" class=" " title="Edit"><i class="fa-solid fa-pen-to-square text-info"></i> ';
                            }
                            if (CheckUserPermission('delete') && ($user_id == ROLE_SUPERADMIN || $user_id == ROLE_ADMIN)) {
                                $btn .= '<a href="javascript:void(0);" class="recordDelete1" data-id="' . encryptId($row->ins_auto_id) . '" data-login_id="' . encryptId($row->login_id) . '" title="Delete">
                                        <i class="fa-solid fa-trash text-danger"></i>
                                     </a>';
                            }
                            // if (CheckUserPermission('pdf')) {
                            $btn .= ' <a href="' . admin_url('monthly_inspection/pdf/' . encryptId($row->ins_auto_id)) . '" class="" title="PDF">
                                <i class="fas fa-file-pdf"></i>
                                </a>';
                            // }
                            return $btn;
                        })
                        ->rawColumns(['action', 'ins_report_datetime', 'status_text', 'atar_status_text'])
                        ->setFilteredRecords($data['total_records'])
                        ->setTotalRecords($data['total_records'])
                        ->skipPaging()
                        ->make(true);
                    return $datatables;
                } catch (Exception $ex) {
                    dd($ex);
                    return response()->json(['status' => 'error', 'msg' => 'Please try after some time'], 406);
                }
            }
        }
        $companyList  = $this->company->select('id', 'company_name')->where('status', '1')->get();
        $locationList  = $this->location->select('id', 'location_name')->where('status', '1')->get();
        $unitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
        $inspection_category  = $this->inspection_category->select('id', 'category')->where('category_status', '1')->get();
        $projectList  = $this->Project->select('id', 'project_name')->where('status', '1')->get();

        $risk_rating = [
            '1' => 'Low',
            '2' => 'Medium',
            '3' => 'High',
        ];
        $insp_status_drop = [
            '' => 'Select Status',
            '0' => "<label class='btn btn-xs btn-warning'>Drafted</label>",
            '1' => "<label class='btn btn-xs btn-success'>Submitted</label>",
        ];
        $main_status_drop  = [
            '' => 'Select Atar Status',
            '0' => "Open",
            '1' => "Closed",
        ];
        $employeeList  = $this->employee->select('user_id', 'emp_name', 'user_role')->where('status', '2')->get();
        $data = array(
            'companyList' => $companyList,
            'locationList' => $locationList,
            'unitList' => $unitList,
            'projectList' => $projectList,
            'inspection_category' => $inspection_category,
            'risk_rating' => $risk_rating,
            'insp_status_drop' => $insp_status_drop,
            'main_status_drop' => $main_status_drop,
            'employeeList' => $employeeList,
            'month' => $request->get('month'),
            'company' => $request->get('company'),
            'unit' => $request->get('unit'),
            'location' => $request->get('location'),
            'department' => $request->get('department'),
            'start_date' => $request->get('start_date'),
            'end_date' => $request->get('end_date'),
            'app_status' => $request->get('app_status'),
            'is_closed' => $request->get('is_closed'),
            'risktype' => $request->get('risktype'),
            'dashboard_insstatus' => $request->get('dashboard_insstatus'),
            'dashboardriskrating' => $request->get('dashboardriskrating'),
            'dashboard_status' => $request->get('dashboard_status'),
            'delete_url' => admin_url('monthly_inspection/delete'),
        );
        return view('inspection.monthly_inspection.list', $data);
    }
    public function Add()
    {
        try {
            $companyList  = $this->company->select('id', 'company_name')->where('status', '1')->get();
            $locationList  = $this->location->select('id', 'location_name')->where('status', '1')->get();
            $unitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
            $employeetype  = $this->EmployeeType->select('id', 'employee_type')->where('status', '1')->get();
            $inspection_category  = $this->inspection_category->select('id', 'category')->where('trash', 'NO')->get();
            $user_id = Auth::id();
            $user = Auth::user();
            $username = getUserRoleName($user_id);
            $Designation = getUserdesignation($user_id);
            $currentDateTime = Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');
            $projectList  = $this->Project->select('id', 'project_name')->where('status', '1')->get();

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
                'projectList' => $projectList,
                'owner_list' => $owner_list,
                'owner_engineer_list' => $owner_engineer_list,
                'EPC_list' => $EPC_list,
                'risk_rating' => $risk_rating,
                'editOwner_id' => $editOwner_id,
                'currentDateTime' => $currentDateTime,
                'Designation' => $Designation,
                'inspection_category' => $inspection_category,
                'getItemdatas' => '',
                'isatar' => false,
                'dropmonthlystatus' => MONTH_STATUS,
            );
            return view('inspection.monthly_inspection.add', $data);
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
        }
    }


    public function Store(Request $request)
    {
        try {
            $action_type = $request->input('action_type');
            $itemsChecked = $request->input('item');
            $is_checked = data_get($itemsChecked, 'is_checked', []);
            // dd($action_type);
            if ($action_type == 0) {
                $is_closed = 2;
            } elseif (empty($is_checked)) {
                $is_closed = 1;
            } else {
                $is_closed = 0;
            }
            $rules = [
                'cont_company' => 'required|string|max:255',
                'cont_location' => 'required|string|max:255',
                'cont_unit' => 'required|string|max:255',
                'cont_dept' => 'required|string|max:255',
                'ins_project_id' => 'required|string|max:255',
                'ins_cat_id' => 'required|string|max:255',
                'ins_date' => 'required|date',
            ];
            $messages = [
                'cont_company.required' => 'Company Name is required.',
                'cont_location.required' => 'Location Name is required.',
                'cont_unit.required' => 'Unit Name is required.',
                'cont_dept.required' => 'Department Name is required.',
                'ins_project_id.required' => 'Project is required.',
                'ins_cat_id.required' => 'HSE Category is required.',
                'ins_date.required' => 'Date of Inspection is required.',
                'ins_type_id.required' => 'Inspection Type is required.',

            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            $inspection = $this->inspection->store();
            // Insert / Update Inspection Items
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
                if ($checked == 1 || $note !== '') {
                    $data = [
                        'inspection_id' => $inspection->ins_auto_id,
                        'sub_category_id' => $subCatId,
                        'sub_category_data_id' => $subCatDataId,
                        'selection' => $selection,
                        'notes' => $note,
                        'is_checked' => $checked,
                    ];
                    $items = $this->monthly_items->itemstore($data);
                }
            }
            $uploadedData = [];
            $existingImages = $request->input('existing_image', []);
            $imageIds = $request->input('image_id', []);
            $catIds = $request->input('cat_id', []);
            $files = $request->file('images');
            // dd($files);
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
                                    'inspection_id'    => $inspection->ins_auto_id,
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
                                    'inspection_id'    => $inspection->ins_auto_id,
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
                ->where('fk_insp_main_auto_id', $inspection->ins_auto_id)
                ->where('send_to_atar', 1)
                ->where('send_notify', 0)
                ->where('insp_app_status', 1)
                ->get();

            // Initialize empty array outside the loop
            $allDetails = [];
            foreach ($itemsData as $item) {
                $inspection_category = $this->inspection_category->find($item->fk_item_cat_id);
                // Build details for this item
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
                $allDetails[] = $details; // Add to collection if needed later
                // dd($item->insp_reporter_id);
                if ($action_type != 0) {
                    $reporter_email = getsingleUseremail($item->insp_reporter_id);
                    // dd($reporter_email);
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
            Session::flash('success', 'Your data has been created successfully!');
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Error: ' . $e->getMessage(),
            ], 500);
        }
        return redirect(admin_url('monthly_inspection/list'));
    }

    public function Delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->inspection->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => 'Inspection deleted successfully'], 200);
        } catch (Exception $ex) {
            dd($ex);
            return response()->json(['status' => 'error', 'msg' => 'Please try after some time'], 406);
        }
    }

    public function Edit(Request $request)
    {
        try {
            $id = decryptId($request->ins_auto_id);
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
                'projectList' => $projectList,
                'risk_rating' => $risk_rating,
                'inspection_category' => $inspection_category,
                'dropmonthlystatus' => MONTH_STATUS,
                'getItemdatas' => $getItemdatas,
                'currentDateTime' => $currentDateTime,
                'isatar' => true,
            );
            return view('inspection.monthly_inspection.edit', $data);
        } catch (Exception $error) {
            dd($error);
            report($error->getMessage());
        }
    }


    public function update(Request $request)
    {
        try {
            $inspectionId = decryptId($request->input('id'));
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
            Session::flash('success', 'Your data has been updated successfully!');
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Error: ' . $e->getMessage(),
            ], 500);
        }

        return redirect(admin_url('monthly_inspection/list'));
    }

    public function saveStatus(Request $request)
    {
        $id = $request->insp_item_auto_id;
        try {
            $rules = [
                'insp_risk_id' => 'required',
                'insp_assigner_id' => 'required|string|max:255',
                'insp_assigner_target_date' => 'required|string|max:255',
                'assigner_desc' => 'required|string|max:255',
            ];
            $messages = [
                'insp_risk_id.required' => 'Risk Rating is required.',
                'insp_assigner_id.required' => 'Assignee is required.',
                'insp_assigner_target_date.required' => 'Target Date is required.',
                'assigner_desc.required' => 'Remarks is required.',
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $data = $this->monthly_items->monthlyitemstatus($id);
                $details = $this->MonthlyEscalation_log->monthlyitemstatus($id);
                $Riskdetails = $this->MonthlyRisk_log->monthlyitemstatus($id);
                $inspectiondata = $this->monthly_items->find($id);
                $risk_rating = [
                    '1' => 'Low',
                    '2' => 'Medium',
                    '3' => 'High',
                ];
                $insp_risk_id = $risk_rating[$inspectiondata->insp_supervisor_risk_id] ?? 'Unknown';
                $inspection_category = $this->inspection_category->find($inspectiondata->fk_item_cat_id);
                $details = [
                    'insp_id' => $inspectiondata->insp_atar_uni_id,
                    'insp_reporter_id' => $inspectiondata->insp_reporter_id,
                    'insp_reporter_desg_id' => $inspectiondata->insp_reporter_desg_id,
                    'insp_report_datetime' => $inspectiondata->insp_report_datetime,
                    'insp_comp_id' => $inspectiondata->insp_comp_id,
                    'insp_area_id' => $inspectiondata->insp_area_id,
                    'insp_building_id' => $inspectiondata->insp_building_id,
                    'insp_dept_id' => $inspectiondata->insp_dept_id,
                    'insp_project_id' => $inspectiondata->insp_project_id,
                    'insp_cat_id' => $inspection_category->category,
                    'insp_risk_id' => $insp_risk_id,
                    'insp_final_tar_date_time' => $inspectiondata->insp_final_tar_date_time,
                    'insp_assigner_id' => $inspectiondata->insp_assigner_id,
                    'insp_assigner_desc' => $inspectiondata->insp_assigner_desc,
                ];
                $officer_email = getUseremail( $details['insp_assigner_id']);
                Mail::to($officer_email)->queue(new InspectionSupervisoremail($details));
                // Notification
                $notfid = $id;
                $message = 'Activity of the CA has been assigned';
                $img = asset('assets/images/notifcation.png');
                $notificationData = array(
                    'notification_type' => 1,
                    'module_type' => 10,
                    'notification_message' => $message,
                    'mobile_notification' => json_encode(value: array(
                        'title' => $message,
                        'message' => getUsername($details['insp_reporter_id']) . ' has been assigned CA to ' . getUsername($details['insp_assigner_id']) . ' and
                        Target Date to complete CA' .
                            Displaydatetimeformat($details['insp_final_tar_date_time']),
                        'icon' => $img,
                        'module' => 1,
                        'style' => 'font-size: 1rem;'
                    )),
                    'web_link' => admin_url('monthly_inspection/atar_view/' . encryptId($notfid)),
                    'assigned_user' => $details['insp_assigner_id'],
                    'created_by' => Auth::id(),
                );
                notificationSave($notificationData);
                Session::flash('success', 'Your data has been Updated successfully!');
            } catch (Exception $ex) {
                dd($ex);
                Session::flash('error', 'Something went wrong, Please try after sometimes!');
            }
            return redirect(admin_url('monthly_inspection/atar'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', 'Something went wrong, Please try after sometimes!');
            return redirect(admin_url('monthly_inspection/atar'));
        }
    }
     public function saveCADetails(Request $request)
    {
        $id = $request->insp_item_auto_id;
        $Permission=PERMIS;
        try {
            $rules = [
                'insp_assigner_desc' => 'required',
            ];
            $messages = [
                'insp_assigner_desc.required' => ' is required.',
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            $data = $this->monthly_items->monthlyaction($id);
            $ca_log_id = $this->MonthlyAction_log->monthlyitemstatus($id);
            $files = $request->file('useeafterfix');
            if (!empty($files)) {
                $destinationPath = storage_path('app/public/inspection/action');
                if (!File::exists($destinationPath)) {
                    File::makeDirectory($destinationPath, 0777, true, true);
                }
                if (is_array($files)) {
                    foreach ($files as $file) {
                        $fileName = Str::uuid()->toString() . '.' . $file->getClientOriginalExtension();
                        $fileExt = $file->getClientOriginalExtension();
                        $fileSize = $file->getSize();
                        $fileType = $file->getMimeType();
                        $file->move($destinationPath, $fileName);
                        $filePath = 'inspection/action/' . $fileName;

                        $this->Monthly_images->store_action($id, $ca_log_id, $fileName, $fileExt, $fileSize, $filePath, $fileType);
                    }
                }
            }
            $inspectiondata = $this->monthly_items->find($id);
            $risk_rating = [
                '1' => 'Low',
                '2' => 'Medium',
                '3' => 'High',
            ];
            $insp_risk_id = $risk_rating[$inspectiondata->insp_supervisor_risk_id] ?? 'Unknown';
            $inspection_category = $this->inspection_category->find($inspectiondata->fk_item_cat_id);

            $approverrole = $Permission['approve'];
            $approvers = getApprovers($approverrole);
            $approver_ids = array_map(function ($approvers) {
                    return $approvers->user_id;
            }, $approvers);

            $details = [
                'insp_id' => $inspectiondata->insp_atar_uni_id,
                'insp_reporter_id' => $inspectiondata->insp_reporter_id,
                'insp_reporter_desg_id' => $inspectiondata->insp_reporter_desg_id,
                'insp_report_datetime' => $inspectiondata->insp_report_datetime,
                'insp_comp_id' => $inspectiondata->insp_comp_id,
                'insp_area_id' => $inspectiondata->insp_area_id,
                'insp_building_id' => $inspectiondata->insp_building_id,
                'insp_dept_id' => $inspectiondata->insp_dept_id,
                'insp_project_id' => $inspectiondata->insp_project_id,
                'insp_cat_id' => $inspection_category->category,
                'insp_risk_id' => $insp_risk_id,
                'insp_final_tar_date_time' => $inspectiondata->insp_final_tar_date_time,
                'insp_assigner_id' => $inspectiondata->insp_assigner_id,
                'insp_assigner_desc' => $inspectiondata->insp_assigner_desc,
            ];
            $assigned_user = implode(',', $approver_ids);
            $officer_email = getUseremail( $assigned_user);
            Mail::to($officer_email)->queue(new InspectionCAemail($details));
            // Notification
            $notfid = $id;
            $message = 'Inspector has been waiting to approve';
            $img = asset('assets/images/notifcation.png');
            $notificationData = array(
                'notification_type' => 1,
                'module_type' => 10,
                'notification_message' => $message,
                'mobile_notification' => json_encode(value: array(
                    'title' => $message,
                                      'message' => getUsername($details['insp_assigner_id']) . ' has been Done CA  and'  . 'ATAR has been Waiting For Approver approval',
                    'icon' => $img,
                    'module' => 2,
                    'style' => 'font-size: 1rem;'
                )),
                'web_link' => admin_url('monthly_inspection/atar_view/' . encryptId($notfid)),
                'assigned_user' =>  $assigned_user,
                'created_by' => Auth::id(),
            );
            notificationSave($notificationData);
            Session::flash('success', 'Your data has been updated successfully!');
            return redirect(admin_url('monthly_inspection/atar'));
        } catch (Exception $ex) {
            Log::error('Error in saveCADetails: ' . $ex->getMessage());
            dd($ex);
            Session::flash('error', 'Something went wrong, Please try again later!');
            return redirect(admin_url('monthly_inspection/atar'));
        }
    }
    public function saveApproveDetails(Request $request)
    {
        $id = $request->insp_item_auto_id;
        $mainid = $request->fk_insp_main_auto_id;
        try {
            $rules = [
                'insp_hsse_es_type_id' => 'required',
            ];
            $messages = [
                'insp_hsse_es_type_id.required' => 'Description is required.',
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $data = $this->monthly_items->monthlyapprove($id);
                if ($request->approve == "Approve") {
                    $getitemsstatus = $this->monthly_items->selectOne($mainid);
                    $all_approved = true;

                    foreach ($getitemsstatus as $item) {
                        if ($item->is_closed != 1) {
                            $all_approved = false;
                            break; // stop checking once we find one not closed
                        }
                    }

                    if ($all_approved) {
                        $this->inspection->statusupdate($mainid);
                    }
                }

                $ca_log_id = $this->MonthlyApproval_log->monthlyapprove($id);
                $inspectiondata = $this->monthly_items->find($id);
                $risk_rating = [
                    '1' => 'Low',
                    '2' => 'Medium',
                    '3' => 'High',
                ];
                $insp_risk_id = $risk_rating[$inspectiondata->insp_supervisor_risk_id] ?? 'Unknown';
                $inspection_category = $this->inspection_category->find($inspectiondata->fk_item_cat_id);
                $details = [
                    'insp_id' => $inspectiondata->insp_atar_uni_id,
                    'insp_reporter_id' => $inspectiondata->insp_reporter_id,
                    'insp_reporter_desg_id' => $inspectiondata->insp_reporter_desg_id,
                    'insp_report_datetime' => $inspectiondata->insp_report_datetime,
                    'insp_comp_id' => $inspectiondata->insp_comp_id,
                    'insp_area_id' => $inspectiondata->insp_area_id,
                    'insp_building_id' => $inspectiondata->insp_building_id,
                    'insp_dept_id' => $inspectiondata->insp_dept_id,
                    'insp_project_id' => $inspectiondata->insp_project_id,
                    'insp_cat_id' => $inspection_category->category,
                    'insp_risk_id' => $insp_risk_id,
                    'insp_final_tar_date_time' => $inspectiondata->insp_final_tar_date_time,
                    'insp_assigner_id' => $inspectiondata->insp_assigner_id,
                    'insp_assigner_desc' => $inspectiondata->insp_assigner_desc,
                    'insp_hsse_es_appr_rej_desc' => $inspectiondata->insp_hsse_es_appr_rej_desc,
                    'insp_app_status' => $inspectiondata->insp_app_status,
                ];
                $officer_email = getUseremail([$details['insp_reporter_id']]);
                Mail::to($officer_email)->queue(new InspectionApprovalmail($details));
                // Notification
                $notfid = $id;
                if ($details['insp_app_status'] == 3) {
                    $message = 'Inspector has been "Approved" the action item and "Closed" the Inspection';
                } else {
                    $message = 'Inspector has been "Rejected"';
                }
                $notificationMessage = getUsername($inspectiondata->insp_hsse_es_id) . ' has ';
                if ($details['insp_app_status'] == 3) {
                    $notificationMessage .= 'Approved and Closed';
                } else {
                    $notificationMessage .= 'Rejected';
                }
                $img = asset('assets/images/notifcation.png');
                $notificationData = array(
                    'notification_type' => 1,
                    'module_type' => 10,
                    'notification_message' => $message,
                    'mobile_notification' => json_encode(value: array(
                        'title' => $message,
                        'message' => $notificationMessage,
                        'icon' => $img,
                        'module' => 2,
                        'style' => 'font-size: 1rem;'
                    )),
                    'web_link' => admin_url('monthly_inspection/atar_view/' . encryptId($notfid)),
                    'assigned_user' =>[$details['insp_reporter_id']],
                    'created_by' => Auth::id(),
                );
                notificationSave($notificationData);
                Session::flash('success', 'Your data has been Updated successfully!');
            } catch (Exception $ex) {
                dd($ex);
                Session::flash('error', 'Something went wrong, Please try after sometimes!');
            }
            return redirect(admin_url('monthly_inspection/atar'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', 'Something went wrong, Please try after sometimes!');
            return redirect(admin_url('monthly_inspection/atar'));
        }
    }

    public function delete_evidence(Request $request)
    {
        try {
            $id = $request->delid;
            $this->Monthly_images->delete_image($id);
            return response()->json(['status' => 'success', 'msg' => 'Evidence Image deleted successfully'], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => 'Please try after some time'], 406);
        }
    }


    public function fetchCategoryDetails(Request $request)
    {
        $groupedData = [];
        $categoryId = $request->input('category_id');
        $insId = $request->input('ins_id');
        $item_id = $request->input('item_id');
        $subcatdata_id = $request->input('subcatdata_id');
        $insId = decryptId($insId);
        // dd($request);
        $evidenceQuery =  $this->Monthly_images->select('insp_att_id', 'fk_img_subcatdata_id', 'insp_file_path')
            ->where('fk_insp_main_id', $insId)
            ->where('insp_file_type', '1')
            ->where('insp_attach_status', 'Y');
            // dd($evidenceQuery);
        $evidenceImages = $evidenceQuery->get();
        $formattedData = [];
        foreach ($evidenceImages as $image) {
            $subcatId = $image->fk_img_subcatdata_id;
            if (!isset($formattedData[$subcatId])) {
                $formattedData[$subcatId] = [];
            }
            $formattedData[$subcatId][] = [
                'id' => $image->insp_att_id,
                'image_path' => $image->insp_file_path
            ];
        }
        $groupedData['evidence_images'] = $formattedData;
        $subcategories = $this->sub_category->select('master_insp_subcategory.*')
            ->leftJoin('master_insp_category', 'master_insp_category.id', '=', 'master_insp_subcategory.fk_category_id')
            ->where('master_insp_subcategory.fk_category_id', $categoryId)
            ->where('master_insp_subcategory.trash', 'NO')
            ->where('master_insp_category.trash', 'NO')
            ->get();
        $category_image =  $this->category->find($categoryId);
        $groupedData['image_path'] = $category_image->category_image ?? '';
        $subcategoryDataQuery =  $this->sub_category_data->selectUsingSubID($categoryId);
        $subcategoryData = $subcategoryDataQuery->get();
        foreach ($subcategories as $subcat) {
            $groupedData['subcategoriesdata'][$subcat->id] = [
                'subcategory' => $subcat->subcategory,
                'data' => $subcategoryData->filter(function ($data) use ($subcat) {
                    return $data->fk_subcategory_id == $subcat->id;
                })->values()->all()
            ];
        }
        return response()->json($groupedData);
    }
    // Atar List

    public function atar_list(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data =  $this->monthly_items->list();
                    $datatables = Datatables::of($data['data'])
                        ->addIndexColumn()
                        ->addColumn('insp_supervisor_risk_id', function ($row) {
                            $text = getInsRiskLevel($row->insp_supervisor_risk_id);
                            // if ($row->insp_supervisor_risk_id == 1) {
                            //     $text = "<span style='color:black;background-color:yellow;padding:5px 10px;cursor:pointer'  data-id='" . encryptId($row->id) . "' data-type='1'>Low</span>";
                            // } else if ($row->insp_supervisor_risk_id == 2) {
                            //     $text = "<span style='color:white;background-color:green;padding:5px 10px;cursor:pointer' data-id='" . encryptId($row->id) . "' data-type='0'>Medium</span>";
                            // } else if ($row->insp_supervisor_risk_id == 3) {
                            //     $text = "<span style='color:white;background-color:red;padding:5px 10px;cursor:pointer' data-id='" . encryptId($row->id) . "' data-type='0'>High</span>";
                            // } else {
                            //     $text = "<span style='color:black;padding:5px 10px;cursor:pointer' data-id='" . encryptId($row->id) . "' data-type='0'>-</span>";
                            // }
                            // return $text;
                          return $text;
                        })
                        ->addColumn('insp_report_datetime', function ($row) {
                            return Displaydatetimeformat($row->insp_report_datetime);
                        })
                        ->addColumn('action', function ($row) {
                            $btn = '';
                            $user_id = Auth::id();
                            if (CheckUserPermission('view')) {
                                $btn .= ' <a href="' . admin_url('monthly_inspection/atar_view/' . encryptId($row->insp_item_auto_id)) . '" class="" title="View">
                                <i class="fa-solid fa-eye"></i>
                                </a>';
                            }

                            if (CheckUserPermission('delete') && ($user_id == ROLE_SUPERADMIN || $user_id == ROLE_ADMIN)) {
                                $btn .= '<a href="javascript:void(0);" class="recordDelete1" data-id="' . encryptId($row->insp_item_auto_id) . '" data-login_id="' . encryptId($row->login_id) . '" title="Delete">
                                        <i class="fa-solid fa-trash text-danger"></i>
                                     </a>';
                            }
                            // if (CheckUserPermission('pdf')) {
                            $btn .= ' <a href="' . admin_url('monthly_inspection/atar_pdf/' . encryptId($row->insp_item_auto_id)) . '" class="" title="PDF">
                                <i class="fas fa-file-pdf"></i>
                                </a>';
                            // }
                            return $btn;
                        })
                        ->rawColumns(['action', 'ins_report_datetime', 'insp_supervisor_risk_id', 'status_text'])
                        ->setFilteredRecords($data['total_records'])
                        ->setTotalRecords($data['total_records'])
                        ->skipPaging()
                        ->make(true);
                    return $datatables;
                } catch (Exception $ex) {
                    dd($ex);
                    return response()->json(['status' => 'error', 'msg' => 'Please try after some time'], 406);
                }
            }
        }
        $companyList  = $this->company->select('id', 'company_name')->where('status', '1')->get();
        $locationList  = $this->location->select('id', 'location_name')->where('status', '1')->get();
        $unitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
        $inspection_category  = $this->inspection_category->select('id', 'category')->where('category_status', '1')->get();
        $projectList  = $this->Project->select('id', 'project_name')->where('status', '1')->get();
        $status_drop = [
            '' => 'Select Status',
            '1' => 'Waiting for CA Assign',
            '3' => 'Inspection Closed',
            '4' => 'CA Pending',
            '5' => 'Waiting for Approval',
            '7' => 'CA Rejected',
            '8' => 'Overdue',
        ];

        $risk_rating = [
            '1' => 'Low',
            '2' => 'Medium',
            '3' => 'High',
        ];
        $employeeList  = $this->employee->select('user_id', 'emp_name', 'user_role')->where('status', '2')->get();
        $data = array(
            'companyList' => $companyList,
            'locationList' => $locationList,
            'unitList' => $unitList,
            'projectList' => $projectList,
            'inspection_category' => $inspection_category,
            'risk_rating' => $risk_rating,
            'employeeList' => $employeeList,
            'status_drop ' => $status_drop,
            'month' => $request->get('month'),
            'company' => $request->get('company'),
            'location' => $request->get('location'),
            'unit' => $request->get('unit'),
            'department' => $request->get('department'),
            'start_date' => $request->get('start_date'),
            'end_date' => $request->get('end_date'),
            'app_status' => $request->get('app_status'),
            'is_closed' => $request->get('is_closed'),
            'risktype' => $request->get('risktype'),
            'dashboard_insstatus' => $request->get('dashboard_insstatus'),
            'dashboardriskrating' => $request->get('dashboardriskrating'),
            'insp_app_status' => $request->get('insp_app_status'),
            'dashboard_insp_supervisor_risk_id' => $request->get('dashboard_insp_supervisor_risk_id'),
            'delete_url' => admin_url('monthly_inspection/atar_delete'),
        );
        return view('inspection.monthly_inspection.atarlist', $data);
    }



    public function atar_view(Request $request)
    {
        try {
            $Permission=PERMIS;
            $insp_item_auto_id = decryptId($request->insp_item_auto_id);
            $insAtarData = $this->monthly_items->find($insp_item_auto_id);
            $inspection_category = $this->inspection_category->find($insAtarData->fk_item_cat_id);
            $sub_category_data = $this->sub_category_data->selectUsingSubCatDataID($insAtarData->fk_item_subcatdata_id);
            $sub_category_data_name = $sub_category_data->subcategorydata;
            $risk_rating = [
                '1' => 'Low',
                '2' => 'Medium',
                '3' => 'High',
            ];
            $item_condition = [
                '0' => 'Yes',
                '1' => 'No',
            ];
            // $projectList = [
            //     '1' => '1100MWac AHK Solar PV Independent Power Plant',
            // ];
            $risk_ratingdropdown = $risk_rating;
            $risk_name = $risk_rating[$insAtarData->insp_supervisor_risk_id] ?? '';
            // $insAtarData->insp_project_id = isset($projectList['1']) ? $projectList['1'] : '';
            $employeeList  = $this->employee->select('user_id', 'emp_name', 'user_role')->where('status', '2')->get();
            $obslogstatus = $this->MonthlyEscalation_log->selectOne($insp_item_auto_id);
            $obscastatus = $this->MonthlyAction_log->selectOne($insp_item_auto_id);

            $evidenceimg = $this->Monthly_images->evidenceimg($insAtarData->fk_insp_main_auto_id, $insAtarData->fk_item_subcatdata_id);
            $actionimage = $this->Monthly_images->actionimg($insAtarData->insp_item_auto_id);
            $getObsApproval = $this->MonthlyApproval_log->actionviewdata($insp_item_auto_id);
            $user_id = Auth::id();
            $user = Auth::user();
            $user_type = $user->role;
            $user_des = $user->designation_id;
            $approverrole = $Permission['approve'];
            $approvers = getApprovers($approverrole);
            $approver_ids = array_map(function ($approvers) {
                return $approvers->user_id;
            }, $approvers);
            $data = array(
                'insAtarData' => $insAtarData,
                'risk_rating' => $risk_name,
                'risk_ratingdropdown' => $risk_ratingdropdown,
                'inspectioncat' => $inspection_category->category ?? null,
                'sub_category_data_name' => $sub_category_data_name,
                'employeeList' => $employeeList,
                'item_condition' => $item_condition,
                'obslogstatus' => $obslogstatus,
                'actionimage' => $actionimage,
                'evidenceimg' => $evidenceimg,
                'getObsApproval' => $getObsApproval,
                'obscastatus' => $obscastatus,
                'user_id' => $user_id,
                'user_type' => $user_type,
                'user_des' => $user_des,
                'approver_ids' => $approver_ids,
            );
            return view('inspection.monthly_inspection.atarview', $data);
        } catch (Exception $error) {
            dd($error);
            report($error->getMessage());
        }
    }
    public function view(Request $request)
    {
        try {
            $ins_auto_id = decryptId($request->ins_auto_id);
            $itemsData = $this->monthly_items->getitems($ins_auto_id);
            $inspectionData = $this->inspection->find($ins_auto_id);
            $inspection_category = $this->inspection_category->find($inspectionData->ins_cat_id);
            $inspection_subcategorydata = $this->sub_category_data->getsubcatdata($inspectionData->ins_cat_id);
            $getEvidencedatas = $this->Monthly_images->view($ins_auto_id);
            $monthly_status = [
                '0' => 'Yes',
                '1' => 'No',
            ];
            $employeeList  = $this->employee->select('user_id', 'emp_name', 'user_role')->where('status', '2')->get();
            $data = array(
                'inspectionData' => $inspectionData,
                'itemData' => $itemsData,
                'subcategorydata' => $inspection_subcategorydata,
                'inspcat' => $inspection_category->category ?? null,
                'employeeList' => $employeeList,
                'evidenceData' => $getEvidencedatas,
                'monthly_status' => $monthly_status,

            );
            return view('inspection.monthly_inspection.view', $data);
        } catch (Exception $error) {
            dd($error);
            report($error->getMessage());
        }
    }


    public function Pdf(Request $request)
    {
        try {
            $ins_auto_id = decryptId($request->ins_auto_id);
            $itemsData = $this->monthly_items->getitems($ins_auto_id);
            $inspectionData = $this->inspection->find($ins_auto_id);
            $inspection_category = $this->inspection_category->find($inspectionData->ins_cat_id);
            $inspection_subcategorydata = $this->sub_category_data->getsubcatdata($inspectionData->ins_cat_id);
            $getEvidencedatas = $this->Monthly_images->view($ins_auto_id);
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
            $monthly_status = [
                '0' => 'Yes',
                '1' => 'No',
            ];
            $owner_list = $owner_list[$inspectionData->ins_owner_id] ?? 'Unknown';
            $EPC_list = $EPC_list[$inspectionData->obs_epc_id] ?? 'Unknown';
            $owner_engineer_list = $owner_engineer_list[$inspectionData->ins_owner_eng] ?? 'Unknown';
            $employeeList  = $this->employee->select('user_id', 'emp_name', 'user_role')->where('status', '2')->get();
            $data = array(
                'inspectionData' => $inspectionData,
                'itemData' => $itemsData,
                'subcategorydata' => $inspection_subcategorydata,
                'owner_list' => $owner_list,
                'EPC_list' => $EPC_list,
                'owner_engineer_list' => $owner_engineer_list,
                'inspcat' => $inspection_category->category ?? null,
                'employeeList' => $employeeList,
                'evidenceData' => $getEvidencedatas,
                'monthly_status' => $monthly_status,
                'pagetitle' => "Inspection Report",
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
            $view = view('inspection.monthly_inspection.action_pdf', $data);
            $html = $view->render();
            $mpdf->WriteHTML($html);
            $filename = "inspection_report.pdf";

            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
            dd($ex);
        }
    }



    public function exportExcel(Request $request)
    {
        try {
            $allData = $this->inspection->master_projectexportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', 'No data found');
            }
            $header = [
                __("common.sno"),
                'Inspection ID',
                __("common.company_name"),
                __("common.loc_name"),
                __("common.unit_name"),
                __("common.dept_name"),
                'Project',
                'Category',
                'Reported Date & Time',
                'Status',
                'Atar Status',
            ];
            $i = 1;
            foreach ($allData as $data) {
                $export = [];
                $export[] =  $i;
                $export[] =  $data->ins_id;
                $export[] =  getCompanyname($data->ins_comp_id);
                $export[] =  getLocationname($data->ins_area_id);
                $export[] =  getUnitname($data->ins_building_id);
                $export[] =  getDepartment($data->ins_dept_id);
                $export[] =  getProject($data->ins_project_id);
                $export[] =  $data->category;
                $export[] =  Displaydatetimeformat($data->ins_report_datetime);
                $export[] =  strip_tags($data->status_text);
                $export[] =  strip_tags($data->atar_status_text);
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload('Inspection List.xlsx')
                ->addHeader($header)
                ->addRows(
                    $exportData
                );
        } catch (Exception $ex) {
            report($ex);
        }
    }

    public function exportPdf(Request $request)
    {
        try {
            $allData = $this->inspection->master_projectexportdata();

            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', 'No data found');
            }
            $header = [
                __("common.sno"),
                'Inspection ID',
                __("common.company_name"),
                __("common.loc_name"),
                __("common.unit_name"),
                __("common.dept_name"),
                'Project',
                'Category',
                'Reported Date & Time',
                'Status',
                'Atar Status',

            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => "Inspection Details",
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
            $mpdf->SetWatermarkText("NEOEHS", 0.2, 45);
            $mpdf->showWatermarkText = true;
            $view = view('inspection.monthly_inspection.pdf', $data);
            $html = $view->render();
            $mpdf->WriteHTML($html);
            $filename = "Inspection List.pdf";
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            dd($ex);
        }
    }

    public function atar_pdf(Request $request)
    {
        try {
            $insp_item_auto_id = decryptId($request->insp_item_auto_id);
            $insAtarData = $this->monthly_items->find($insp_item_auto_id);
            $inspection_category = $this->inspection_category->find($insAtarData->fk_item_cat_id);
            $sub_category_data = $this->sub_category_data->selectUsingSubCatDataID($insAtarData->fk_item_subcatdata_id);
            $sub_category_data_name = $sub_category_data->subcategorydata;
            $risk_rating = [
                '1' => 'Low',
                '2' => 'Medium',
                '3' => 'High',
            ];
            $item_condition = [
                '0' => 'Yes',
                '1' => 'No',
            ];
            $risk_ratingdropdown = $risk_rating;
            $risk_name = $risk_rating[$insAtarData->insp_supervisor_risk_id] ?? '';
            $employeeList  = $this->employee->select('id', 'emp_name', 'user_role')->where('status', '2')->get();
            $obslogstatus = $this->MonthlyEscalation_log->selectOne($insp_item_auto_id);

            $obscastatus = $this->MonthlyAction_log->selectOne($insp_item_auto_id);
            $evidenceimg = $this->Monthly_images->evidenceimg($insAtarData->fk_insp_main_auto_id, $insAtarData->fk_item_subcatdata_id);
            $actionimage = $this->Monthly_images->actionimg($insAtarData->insp_item_auto_id);
            $getObsApproval = $this->MonthlyApproval_log->actionviewdata($insp_item_auto_id);
            $data = array(
                'insAtarData' => $insAtarData,
                'risk_rating' => $risk_name,
                'risk_ratingdropdown' => $risk_ratingdropdown,
                'inspectioncat' => $inspection_category->category ?? null,
                'sub_category_data_name' => $sub_category_data_name,
                'employeeList' => $employeeList,
                'item_condition' => $item_condition,
                'obslogstatus' => $obslogstatus,
                'actionimage' => $actionimage,
                'evidenceimg' => $evidenceimg,
                'getObsApproval' => $getObsApproval,
                'obscastatus' => $obscastatus,
                'pagetitle' => "Monthly Atar Inspection Report",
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
            $view = view('inspection.monthly_inspection.action_atar_pdf', $data);
            $html = $view->render();
            $mpdf->WriteHTML($html);
            $filename = "inspection_atar_report.pdf";
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
            dd($ex);
        }
    }

    public function atar_exportExcel(Request $request)
    {
        $status_drop_atar = [
            '' => 'Select Status',
            '1' => 'Waiting for Supervisor Action',
            '3' => 'Inspection Closed',
            '4' => 'CA Pending',
            '5' => 'EPC E&S Manager Approval',
            '7' => 'EPC E&S Manager Rejected',
            '8' => 'Overdue',
        ];
        $risk_level = [
            '1' => 'Low',
            '2' => 'Medium',
            '3' => 'High',
        ];
        try {
            $allData = $this->monthly_items->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', 'No data found');
            }
            $header = [
                __("common.sno"),
                'Atar ID',
                __("common.company_name"),
                __("common.loc_name"),
                __("common.unit_name"),
                __("common.dept_name"),
                'Project',
                'Category',
                'Risk Level',
                'Reported Date & Time',
                'Status'
            ];
            $i = 1;
            foreach ($allData as $data) {
                $export = [];
                $export[] =  $i;
                $export[] =  $data->insp_atar_uni_id;
                $export[] =  getCompanyname($data->insp_comp_id);
                $export[] =  getLocationname($data->insp_area_id);
                $export[] =  getUnitname($data->insp_building_id);
                $export[] =  getDepartment($data->insp_dept_id);
                $export[] =  getProject($data->insp_project_id);
                $export[] =  $data->category;
                $export[] =  (isset($risk_level[$data->insp_supervisor_risk_id])) ? $risk_level[$data->insp_supervisor_risk_id] : '-';
                $export[] =  Displaydatetimeformat($data->insp_report_datetime);
                $export[] =  strip_tags($data->status_text);
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload('Atar Inspection List.xlsx')
                ->addHeader($header)
                ->addRows(
                    $exportData
                );
        } catch (Exception $ex) {
            report($ex);
        }
    }

    public function atar_exportPdf(Request $request)
    {
        try {
            $allData = $this->monthly_items->exportdata();
            // dd($allData);
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', 'No data found');
            }
            $header = [
                __("common.sno"),
                'Atar ID',
                __("common.company_name"),
                __("common.loc_name"),
                __("common.unit_name"),
                __("common.dept_name"),
                'Project',
                'Category',
                'Risk Level',
                'Reported Date & Time',
                'Status'
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => "Inspection ATAR Details",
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
            $mpdf->SetWatermarkText("NEOEHS", 0.2, 45);
            $mpdf->showWatermarkText = true;
            $view = view('inspection.monthly_inspection.atarpdf', $data);
            $html = $view->render();
            $mpdf->WriteHTML($html);
            $filename = "Atar Inspection List.pdf";
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
        }
    }

    public function Delete_atar(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->monthly_items->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => 'Inspection ATAR deleted successfully'], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => 'Please try after some time'], 406);
        }
    }

    public function task_overdue_status_update()
    {
        try {
            $currentDate = todayDbdate();
            // dd($currentDate);
            $task_data = $this->monthly_items
                ->where('insp_assigner_target_date', '<',  $currentDate)
                ->whereIn('insp_app_status', [4, 7])
                ->where(function ($query) use ($currentDate) {
                    $query->whereNull('cron_sent_date')
                        ->orWhere('cron_sent_date', '!=', $currentDate);
                })
                ->get();

            // dd($task_data);
            if (!$task_data->isEmpty()) {
                foreach ($task_data as $task) {
                    $taskDetails = [
                        'insp_item_auto_id' => $task->insp_item_auto_id,
                        // 'fk_insp_main_auto_id' => $task->fk_insp_main_auto_id,
                        'insp_atar_uni_id' => $task->insp_atar_uni_id,
                        'insp_comp_id' => $task->insp_comp_id,
                        'insp_area_id' => $task->insp_area_id, //loc
                        'insp_building_id' => $task->insp_building_id, //unit
                        'insp_dept_id' => $task->insp_dept_id,
                        'insp_reporter_id' => $task->insp_reporter_id,
                        'insp_assigner_target_date' => $task->insp_assigner_target_date,
                        'insp_assigner_id' => $task->insp_assigner_id,
                        'insp_app_status' => $task->insp_app_status,
                    ];
                    // dd($taskDetails);
                    $officer_email = getsingleUseremail($taskDetails['insp_reporter_id']);
                    // dd($officer_email);
                    // Send email
                    Mail::to($officer_email)->queue(new CronInspectionatarEmail($taskDetails));
                    // Send notification
                    $message = 'The Inspection Atar is overdue. Please update the target date.';
                    $img = asset('assets/images/notifcation.png');
                    $notificationData = [
                        'notification_type' => 1,
                        'module_type' => 10,
                        'notification_message' => $message,
                        'mobile_notification' => json_encode([
                            'title' =>   $message,
                            'message' => 'An overdue Incident Atar reported by ' . getUsername($task['insp_reporter_id']) . ' was assigned to ' . getUsername($task['insp_assigner_id']) . '. The previous target date was ' . Displaydatetimeformat($task['insp_assigner_target_date']) . '. Please update the target date and reassign the employee.',
                            'icon' => $img,
                            'module' => 1,
                            'style' => 'font-size: 1rem;'
                        ]),
                        'web_link' => admin_url('monthly_inspection/atar_view/' . encryptId($task->insp_item_auto_id)),
                        'assigned_user' => $task['insp_reporter_id'],
                        'created_by' => Auth::id(),
                    ];
                    // dd($notificationData);
                    notificationSave($notificationData);
                    $this->MonthlyEscalation_log->cronstore(
                        $taskDetails,
                        $officer_email,
                    );
                    $taskdataupdate = $this->monthly_items->cronststus($taskDetails);
                }
            }
            Session::flash('success', 'Overdue Atar processed successfully!');
        } catch (Exception $ex) {
            report($ex);
            Session::flash('error', 'Something went wrong. Please try again.');
        }
        return redirect(admin_url('monthly_inspection/atar'));
    }
}
