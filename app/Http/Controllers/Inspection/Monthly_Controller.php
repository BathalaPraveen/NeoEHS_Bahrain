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
use App\Models\Admin\EmployeeManagement\EmployeeType;
use App\Http\Controllers\Controller;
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
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use App\Models\Admin\EmployeeManagement\Employee;
use App\Models\Inspection\Monthly\MonthlyRisk_log;
use App\Models\Inspection\Monthly\MonthlyEscalation_log;
use App\Models\Inspection\Monthly\MonthlyAction_log;
use App\Models\Inspection\Monthly\MonthlyApproval_log;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

use App\Mail\Inspection\InspectionSupervisoremail;
use App\Mail\Inspection\InspectionEmail;
use App\Mail\Inspection\InspectionCAemail;
use App\Mail\Inspection\InspectionApprovalmail;
use App\Mail\Inspection\CronInspectionatarEmail;
use App\Mail\Inspection\InspectionReviewerEmail;
use App\Mail\Inspection\InspectionVerifierEmail;
use App\Mail\Inspection\InspectionApproverEmail;
use App\Mail\Inspection\InspectionAtarVerifierEmail;
use App\Mail\Inspection\InspectionAtarApproverEmail;
use App\Mail\Inspection\InspectionAtarApprovalEmail;
use App\Mail\Inspection\InspectionStageDecisionEmail;
use Illuminate\Support\Facades\DB;
use App\Models\Inspection\Monthly\Monthly_Main_Approval_Log;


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
    private $employee;
    private $MonthlyRisk_log;
    private $MonthlyEscalation_log;
    private $MonthlyAction_log;
    private $MonthlyApproval_log;
    private $Monthly_Main_Approval_Log;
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
        $this->Project = new Project();
        $this->employee = new Employee();
        $this->MonthlyRisk_log = new MonthlyRisk_log();
        $this->MonthlyEscalation_log = new MonthlyEscalation_log();
        $this->MonthlyAction_log = new MonthlyAction_log();
        $this->MonthlyApproval_log = new MonthlyApproval_log();
        $this->Monthly_Main_Approval_Log = new Monthly_Main_Approval_Log();
    }
    public function index(Request $request)
    {
        if (Auth::check()) {

            if ($request->ajax()) {

                try {
                    $data =  $this->inspection->list();
                    // dd( $data );
                    $datatables = Datatables::of($data['data'])
                        ->addIndexColumn()
                        ->addColumn('ins_report_datetime', function ($row) {
                            return Displaydatetimeformat($row->ins_report_datetime);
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
                            $user_id = Auth::id();
                            if (CheckUserPermission('view')) {
                                $btn .= ' <a href="' . admin_url('monthly_inspection/view/' . encryptId($row->ins_auto_id)) . '" class="" title="' . __('common.view') . '">
                                <i class="fa-solid fa-eye"></i>
                                </a>';
                            }
                            if (CheckUserPermission('edit') && in_array((int)$row->ins_app_status, [INSP_STATUS['DRAFT'], INSP_STATUS['REVIEWER_REJECTED']], true)) {
                                $btn .= '<a href="' . admin_url('monthly_inspection/edit/' . encryptId($row->ins_auto_id)) . '" class=" " title="' . __('common.edit') . '"><i class="fa-solid fa-pen-to-square text-info"></i></a> ';
                            }
                            if (CheckUserPermission('delete') && $this->isSuperOrAdmin()) {
                                $btn .= '<a href="javascript:void(0);" class="recordDelete1" data-id="' . encryptId($row->ins_auto_id) . '" data-login_id="' . encryptId($row->login_id) . '" title="' . __('common.delete') . '">
                                        <i class="fa-solid fa-trash text-danger"></i>
                                     </a>';
                            }
                            // if (CheckUserPermission('pdf')) {
                            $btn .= ' <a href="' . admin_url('monthly_inspection/pdf/' . encryptId($row->ins_auto_id)) . '" class="" title="' . __('common.pdf') . '">
                                <i class="fas fa-file-pdf"></i>
                                </a>';
                            // }
                            return $btn;
                        })
                        ->rawColumns(['action', 'ins_report_datetime', 'status_text', 'atar_status_text', 'reviewed_by', 'review_datetime', 'verified_by', 'verifier_datetime', 'approved_by', 'approve_datetime'])
                        ->setFilteredRecords($data['total_records'])
                        ->setTotalRecords($data['total_records'])
                        ->skipPaging()
                        ->make(true);
                    return $datatables;
                } catch (Exception $ex) {
                    report($ex);
                    return response()->json(['status' => 'error', 'msg' => __('common.tryafter')], 406);
                }
            }
        }
        $companyList  = $this->company->select('id', 'company_name')->where('status', '1')->get();
        $locationList  = $this->location->select('id', 'location_name')->where('status', '1')->get();
        $unitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
        $projectList  = $this->Project->select('id', 'project_name')->where('status', '1')->get();
        $inspection_category  = $this->inspection_category->select('id', 'category')->where('category_status', '1')->get();
        $risk_rating = [
            '1' => __('safety_inspection_management.risk_low'),
            '2' => __('safety_inspection_management.risk_medium'),
            '3' => __('safety_inspection_management.risk_high'),
        ];
        $insp_status_drop = [
            '' => __('safety_inspection_management.select_status'),
            INSP_STATUS['DRAFT'] => __('safety_inspection_management.status_drafted'),
            INSP_STATUS['SUBMITTED'] => __('safety_inspection_management.status_submitted'),
            INSP_STATUS['WAITING_REVIEWER'] => __('safety_inspection_management.waiting_for_reviewer_approval'),
            INSP_STATUS['WAITING_VERIFIER'] => __('safety_inspection_management.waiting_for_verifier_approval'),
            INSP_STATUS['REVIEWER_REJECTED'] => __('safety_inspection_management.reviewer_rejected'),
            INSP_STATUS['VERIFIER_REJECTED'] => __('safety_inspection_management.verifier_rejected'),
            INSP_STATUS['WAITING_APPROVER'] => __('safety_inspection_management.waiting_for_approver_approval'),
            INSP_STATUS['APPROVER_REJECTED'] => __('safety_inspection_management.approver_rejected'),
            INSP_STATUS['APPROVED_CLOSED'] => __('safety_inspection_management.approved_closed'),
            INSP_STATUS['INSPECTION_CLOSED'] => __('safety_inspection_management.inspection_closed'),
        ];
        $main_status_drop  = [
            '' => __('safety_inspection_management.select_atar_status'),
            '0' => __('safety_inspection_management.open'),
            '1' => __('safety_inspection_management.closed'),
        ];
        $employeeList = $this->employee->select('user_id', 'emp_name', 'user_role')->where('status', '2')->get();
        $reviewerEmployees = $this->stageEmployees('reviewer');
        $verifierEmployees = $this->stageEmployees('verifier');
        $approverEmployees = $this->stageEmployees('approver');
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
            'reviewerEmployees' => $reviewerEmployees,
            'verifierEmployees' => $verifierEmployees,
            'approverEmployees' => $approverEmployees,
            'month' => $request->get('month'),
            'company' => $request->get('company'),
            'unit' => $request->get('unit'),
            'location' => $request->get('location'),
            'department' => $request->get('department'),
            'start_date' => $request->get('start_date'),
            'end_date' => $request->get('end_date'),
            'app_status' => $request->get('app_status'),
            'insp_app_status' => $request->get('insp_app_status'),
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
            $projectList  = $this->Project->select('id', 'project_name')->where('status', '1')->get();
            $user_id = Auth::id();
            $user = Auth::user();
            $username = getUsername($user_id);
            $Designation = getUserdesignation($user_id);
            $currentDateTime = Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');
           $owner_list = [
                '' => __('safety_inspection_management.select_owner'),
                '1' => __('safety_inspection_management.owner_sana_taibah'),
            ];
            $owner_engineer_list = [
                '' => __('safety_inspection_management.select_owner_engineer_name'),
                '1' => __('safety_inspection_management.owner_engineer_oca_global'),
            ];
            $EPC_list = [
                '' => __('safety_inspection_management.select_owner_engineer_name'),
                '1' => __('safety_inspection_management.epc_power_china'),
            ];
            $risk_rating = [
                '1' => __('safety_inspection_management.risk_low'),
                '2' => __('safety_inspection_management.risk_medium'),
                '3' => __('safety_inspection_management.risk_high'),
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
            return view('inspection.monthly_inspection.add', $data);
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
        }
    }



    public function Store(Request $request)
    {
        try {
            // dd( $request);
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
            $rules = [
                'cont_company' => 'required|string|max:255',
                'cont_location' => 'required|string|max:255',
                'cont_unit' => 'required|string|max:255',
                'cont_dept' => 'required|string|max:255',
            ];

            if ($action_type != 0) {
                $rules['ins_project_id'] = 'required|string|max:255';
                $rules['ins_cat_id'] = 'required|string|max:255';
                $rules['ins_date'] = 'required|date';
            }

            $messages = [
                'cont_company.required' => __('safety_inspection_management.select_company_msg'),
                'cont_location.required' => __('safety_inspection_management.select_location_msg'),
                'cont_unit.required' => __('safety_inspection_management.select_unit_msg'),
                'cont_dept.required' => __('safety_inspection_management.select_department_msg'),
                'ins_project_id.required' => __('safety_inspection_management.select_project_msg'),
                'ins_cat_id.required' => __('safety_inspection_management.select_category_msg'),
                'ins_date.required' => __('safety_inspection_management.date_of_inspection_required'),
                'ins_type_id.required' => __('safety_inspection_management.inspection_type_required'),
            ];

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            $inspection = $this->inspection->store(true);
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

                // Destination folder
                $destinationPath = storage_path('app/public/inspection/evidence');

                // Create directory if not exists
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

                            // File details
                            $fileName = Str::uuid()->toString() . '.' . $file->getClientOriginalExtension();
                            $fileExt  = $file->getClientOriginalExtension();
                            $fileSize = $file->getSize();
                            $fileType = $file->getMimeType();

                            // Move file
                            $file->move($destinationPath, $fileName);

                            // DB path (PUBLIC)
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
            // Check if any items are sent to ATAR and sync status
            $this->inspection->syncAtarStatus($inspection->ins_auto_id);

            // Notify the employees selected as Reviewer
            $this->notifyMainReviewers($this->inspection->find($inspection->ins_auto_id));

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
                    $message = __('safety_inspection_management.notif_atar_created');
                    $img = asset('assets/images/notifcation.png');
                    $notificationData = array(
                        'notification_type' => 1,
                        'module_type' => 10,
                        'notification_message' => $message,
                        'mobile_notification' => json_encode(value: array(
                            'title' => $message,
                            'message' => str_replace(
                                ['{name}', '{date}', '{datetime}'],
                                [getUsername($item->insp_reporter_id), displaydateformat($item->created_at), Displaydatetimeformat($item->insp_report_datetime)],
                                __('safety_inspection_management.notif_atar_created_body')
                            ),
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

                $updated =  $this->monthly_items->where('insp_item_auto_id', $item->insp_item_auto_id)->update([
                    'send_notify' => 1,
                ]);
            }
            Session::flash('success', __('common.created_success_msg'));
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => __('safety_inspection_management.error_prefix') . $e->getMessage(),
            ], 500);
        }
        return redirect(admin_url('monthly_inspection/list'));
    }
    public function Delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->inspection->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => __('safety_inspection_management.inspection_deleted')], 200);
        } catch (Exception $ex) {
            dd($ex);
            return response()->json(['status' => 'error', 'msg' => __('common.tryafter')], 406);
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
                '' => __('safety_inspection_management.select_owner'),
                '1' => __('safety_inspection_management.owner_sana_taibah'),
            ];
            $owner_engineer_list = [
                '' => __('safety_inspection_management.select_owner_engineer_name'),
                '1' => __('safety_inspection_management.owner_engineer_oca_global'),
            ];
            $EPC_list = [
                '' => __('safety_inspection_management.select_owner_engineer_name'),
                '1' => __('safety_inspection_management.epc_power_china'),
            ];
            $risk_rating = [
                '1' => __('safety_inspection_management.risk_low'),
                '2' => __('safety_inspection_management.risk_medium'),
                '3' => __('safety_inspection_management.risk_high'),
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
            // Only drafts and inspections returned by the Reviewer can be edited
            $existing = $this->inspection->find($inspectionId);
            if (!$existing || !in_array((int) $existing->ins_app_status, [INSP_STATUS['DRAFT'], INSP_STATUS['REVIEWER_REJECTED']], true)) {
                Session::flash('error', __('master.unauthorized'));
                return redirect(admin_url('monthly_inspection/list'));
            }
            $itemsChecked = $request->input('item');
            $is_checked = data_get($itemsChecked, 'is_checked', []);
            if ($action_type == 0) {
                $is_closed = 2;
            } elseif (empty($is_checked)) {
                $is_closed = 1;
            } else {
                $is_closed = 0;
            }
            $userdataUpdate =  $this->inspection->updateinspection($inspectionId, true);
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
                    $existingItem = $this->monthly_items->find($ins_item_id[$key]);
                    if ($existingItem && (int)$existingItem->send_to_atar === 1 && (int)$existingItem->insp_app_status !== 0) {
                        // Already submitted and active in ATAR workflow: preserve existing ATAR record and do not alter
                        continue;
                    }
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

                // Destination folder
                $destinationPath = storage_path('app/public/inspection/evidence');

                // Create directory if not exists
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

                            // File details
                            $fileName = Str::uuid()->toString() . '.' . $file->getClientOriginalExtension();
                            $fileExt  = $file->getClientOriginalExtension();
                            $fileSize = $file->getSize();
                            $fileType = $file->getMimeType();

                            // Move file
                            $file->move($destinationPath, $fileName);

                            // DB path (PUBLIC)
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
                    $message = __('safety_inspection_management.notif_atar_created');
                    $img = asset('assets/images/notifcation.png');
                    $notificationData = array(
                        'notification_type' => 1,
                        'module_type' => 10,
                        'notification_message' => $message,
                        'mobile_notification' => json_encode(value: array(
                            'title' => $message,
                            'message' => str_replace(
                                ['{name}', '{date}', '{datetime}'],
                                [getUsername($item->insp_reporter_id), displaydateformat($item->created_at), Displaydatetimeformat($item->insp_report_datetime)],
                                __('safety_inspection_management.notif_atar_created_body')
                            ),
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
                $updated =  $this->monthly_items->where('insp_item_auto_id', $item->insp_item_auto_id)->update([
                    'send_notify' => 1,
                ]);
            }

            // Sync ATAR status (is_closed) on main inspection
            $this->inspection->syncAtarStatus($inspectionId);

            // Notify the employees selected as Reviewer when (re)submitted
            $this->notifyMainReviewers($this->inspection->find($inspectionId));

            Session::flash('success', __('common.updated_success_msg'));
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => __('safety_inspection_management.error_prefix') . $e->getMessage(),
            ], 500);
        }

        return redirect(admin_url('monthly_inspection/list'));
    }

    public function saveStatus(Request $request)
    {
        if (!$this->isSuperOrAdmin()) {
            Session::flash('error', __('master.unauthorized'));
            return redirect()->back();
        }
        $id = $request->insp_item_auto_id;
        try {
            $rules = [
                'insp_risk_id' => 'required',
                'insp_assigner_id' => 'required|string|max:255',
                'insp_assigner_target_date' => 'required|string|max:255',
                'assigner_desc' => 'required|string|max:255',
            ];
            $messages = [
                'insp_risk_id.required' => __('safety_inspection_management.select_risk_rating_msg'),
                'insp_assigner_id.required' => __('safety_inspection_management.select_assignee_msg'),
                'insp_assigner_target_date.required' => __('safety_inspection_management.target_date'),
                'assigner_desc.required' => __('safety_inspection_management.remarks_required'),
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
                    '1' => __('safety_inspection_management.risk_low'),
                    '2' => __('safety_inspection_management.risk_medium'),
                    '3' => __('safety_inspection_management.risk_high'),
                ];
                $insp_risk_id = $risk_rating[$inspectiondata->insp_supervisor_risk_id] ?? __('common.unknown');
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
                    'insp_cat_id' => $inspection_category->category ?? '',
                    'insp_risk_id' => $insp_risk_id,
                    'insp_final_tar_date_time' => $inspectiondata->insp_final_tar_date_time,
                    'insp_assigner_id' => $inspectiondata->insp_assigner_id,
                    'insp_assigner_desc' => $inspectiondata->insp_assigner_desc,
                ];
                $officer_email = getUseremail( $details['insp_assigner_id']);
                Mail::to($officer_email)->queue(new InspectionSupervisoremail($details));
                // Notification
                $notfid = $id;
                $message = __('safety_inspection_management.notif_ca_assigned');
                $img = asset('assets/images/notifcation.png');
                $notificationData = array(
                    'notification_type' => 1,
                    'module_type' => 10,
                    'notification_message' => $message,
                    'mobile_notification' => json_encode(value: array(
                        'title' => $message,
                        'message' => str_replace(
                            ['{reporter}', '{assigner}', '{datetime}'],
                            [getUsername($details['insp_reporter_id']), getUsername($details['insp_assigner_id']), Displaydatetimeformat($details['insp_final_tar_date_time'])],
                            __('safety_inspection_management.notif_ca_assigned_body')
                        ),
                        'icon' => $img,
                        'module' => 1,
                        'style' => 'font-size: 1rem;'
                    )),
                    'web_link' => admin_url('monthly_inspection/atar_view/' . encryptId($notfid)),
                    'assigned_user' => $details['insp_assigner_id'],
                    'created_by' => Auth::id(),
                );
                notificationSave($notificationData);
                Session::flash('success', __('common.updated_success_msg'));
            } catch (Exception $ex) {
                dd($ex);
                Session::flash('error', __('common.something_went_wrong'));
            }
            return redirect(admin_url('monthly_inspection/atar'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', __('common.something_went_wrong'));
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
                'insp_assigner_desc.required' => __('safety_inspection_management.description_required'),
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
                '1' => __('safety_inspection_management.risk_low'),
                '2' => __('safety_inspection_management.risk_medium'),
                '3' => __('safety_inspection_management.risk_high'),
            ];
            $insp_risk_id = $risk_rating[$inspectiondata->insp_supervisor_risk_id] ?? __('common.unknown');
            $inspection_category = $this->inspection_category->find($inspectiondata->fk_item_cat_id);

            // Every employee holding the Reviewer role (PERMIS), as in Project Management
            $reviewer_ids = $this->stageRecipients('reviewer');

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
            $assigned_user = implode(',', (array)$reviewer_ids);
            $officer_email = !empty($reviewer_ids) ? getMultiUseremail((array)$reviewer_ids) : [];
            if (!empty($officer_email)) {
                Mail::to($officer_email)->queue(new InspectionCAemail($details));
            }
            // Notification
            $notfid = $id;
            $message = __('safety_inspection_management.notif_waiting_reviewer_approval');
            $img = asset('assets/images/notifcation.png');
            $notificationData = array(
                'notification_type' => 1,
                'module_type' => 10,
                'notification_message' => $message,
                'mobile_notification' => json_encode(value: array(
                    'title' => $message,
                    'message' => str_replace(
                    '{assigner}',
                    getUsername($details['insp_assigner_id']),
                    __('safety_inspection_management.notif_ca_done_body')
                ),
                    'icon' => $img,
                    'module' => 2,
                    'style' => 'font-size: 1rem;'
                )),
                'web_link' => admin_url('monthly_inspection/atar_view/' . encryptId($notfid)),
                'assigned_user' =>  $assigned_user,
                'created_by' => Auth::id(),
            );
            notificationSave($notificationData);
            Session::flash('success', __('common.updated_success_msg'));
            return redirect(admin_url('monthly_inspection/atar'));
        } catch (Exception $ex) {
            Log::error('Error in saveCADetails: ' . $ex->getMessage());
            dd($ex);
            Session::flash('error', __('common.something_went_wrong'));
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
                'insp_hsse_es_type_id.required' => __('safety_inspection_management.description_required'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $data = $this->monthly_items->monthlyapprove($id);
                if ($request->approve == __("safety_inspection_management.approve")) {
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
                    '1' => __('safety_inspection_management.risk_low'),
                    '2' => __('safety_inspection_management.risk_medium'),
                    '3' => __('safety_inspection_management.risk_high'),
                ];
                $insp_risk_id = $risk_rating[$inspectiondata->insp_supervisor_risk_id] ?? __('common.unknown');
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
                    'insp_cat_id' => $inspection_category->category ?? '',
                    'insp_risk_id' => $insp_risk_id,
                    'insp_final_tar_date_time' => $inspectiondata->insp_final_tar_date_time,
                    'insp_assigner_id' => $inspectiondata->insp_assigner_id,
                    'insp_assigner_desc' => $inspectiondata->insp_assigner_desc,
                    'insp_hsse_es_appr_rej_desc' => $inspectiondata->insp_hsse_es_appr_rej_desc,
                    'insp_app_status' => $inspectiondata->insp_app_status,
                ];
                $notifyUsers = array_values(array_filter([$details['insp_reporter_id'], $details['insp_assigner_id']]));
                $officer_email = !empty($notifyUsers) ? getMultiUseremail($notifyUsers) : [];
                if (!empty($officer_email)) {
                    Mail::to($officer_email)->queue(new InspectionApprovalmail($details));
                }
                // Notification
                $notfid = $id;
                if ($details['insp_app_status'] == 3) {
                    $message = __('safety_inspection_management.notif_approved_closed');
                } else {
                    $message = __('safety_inspection_management.notif_rejected');
                }
                $notificationMessage = __('safety_inspection_management.notif_atar_status') . ' ';
                if ($details['insp_app_status'] == 3) {
                    $notificationMessage .= __('safety_inspection_management.notif_approved_closed_suffix');
                } else {
                    $notificationMessage .= __('safety_inspection_management.notif_rejected_suffix');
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
                    'assigned_user' => implode(',', [$details['insp_reporter_id'], $details['insp_assigner_id']]),
                    'created_by' => Auth::id(),
                );
                notificationSave($notificationData);
                Session::flash('success', __('common.updated_success_msg'));
            } catch (Exception $ex) {
                dd($ex);
                Session::flash('error', __('common.something_went_wrong'));
            }
            return redirect(admin_url('monthly_inspection/atar'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('monthly_inspection/atar'));
        }
    }

    /*
    |--------------------------------------------------------------------------
    | 3-level approval (Reviewer -> Verifier -> Approver)
    |--------------------------------------------------------------------------
    | The main inspection and every ATAR item go through the same three stages.
    | Each stage is limited to its PERMIS role and to the employees selected for it;
    | approval selects the employees of the next stage and notifies only them,
    | rejection returns the record one stage back and notifies that stage.
    */

    public function saveMainReviewerApprove(Request $request)
    {
        return $this->handleMainApproval($request, 'reviewer');
    }

    public function saveMainVerifierApprove(Request $request)
    {
        return $this->handleMainApproval($request, 'verifier');
    }

    public function saveMainApproverApprove(Request $request)
    {
        return $this->handleMainApproval($request, 'approver');
    }

    public function saveAtarReviewerApprove(Request $request)
    {
        return $this->handleAtarApproval($request, 'reviewer');
    }

    public function saveAtarVerifierApprove(Request $request)
    {
        return $this->handleAtarApproval($request, 'verifier');
    }

    public function saveAtarApproverApprove(Request $request)
    {
        return $this->handleAtarApproval($request, 'approver');
    }

    /**
     * Super admin / admin (PERMIS view_supadmin, view_ad), as in Project Management.
     */
    private function isSuperOrAdmin()
    {
        $userRoleIds = getUserRoleId(Auth::id());
        return !empty(array_intersect($userRoleIds, PERMIS['view_supadmin'])) || !empty(array_intersect($userRoleIds, PERMIS['view_ad']));
    }

    /**
     * Approval logs grouped by stage: [reviewer, verifier, approver]. Legacy single-level
     * ATAR approvals are shown with the Approver stage.
     */
    private function splitStageLogs($logs, $includeLegacy = false)
    {
        $type = INSP_LOG_TYPE;
        $groups = [
            [$type['REVIEWER_APPROVED'], $type['REVIEWER_REJECTED']],
            [$type['VERIFIER_APPROVED'], $type['VERIFIER_REJECTED']],
            array_merge(
                [$type['APPROVER_APPROVED'], $type['APPROVER_REJECTED']],
                $includeLegacy ? [$type['LEGACY_APPROVED'], $type['LEGACY_REJECTED']] : []
            ),
        ];
        return array_map(function ($types) use ($logs) {
            return $logs->filter(fn ($log) => in_array((int) $log->approval_type_id, $types, true))->values();
        }, $groups);
    }

    /**
     * Stage => whether the logged in user can act on it now, for the approval forms.
     */
    private function stageAccess($status)
    {
        $access = [];
        foreach (array_keys(INSP_STAGE) as $stage) {
            $access[$stage] = Inspection_Model::canActOnStage($stage, $status);
        }
        return $access;
    }

    /**
     * Active employees holding the stage role (PERMIS), for the list filters (as in Project Management).
     */
    private function stageEmployees($stage)
    {
        $roles = (array) (PERMIS[INSP_STAGE_ROLE[$stage]] ?? []);
        return $this->employee->select('user_id', 'emp_name', 'user_role')->where('status', '2')->get()
            ->filter(function ($emp) use ($roles) {
                return !empty(array_intersect(array_map('trim', explode(',', (string) $emp->user_role)), $roles));
            })->values();
    }

    /**
     * Validates the stage decision form. Returns [isApproved, remarks] or a redirect.
     */
    private function validateStageDecision(Request $request, $stage, $prefix)
    {
        $remarksField = $prefix . '_' . $stage . '_res';

        $validator = Validator::make(
            $request->all(),
            [
                'approve' => 'required|in:' . INSP_ACTION['APPROVE'] . ',' . INSP_ACTION['REJECT'],
                $remarksField => 'required|string|max:1000',
            ],
            [$remarksField . '.required' => __('common.reason_req')]
        );
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
        $isApproved = strtolower((string) $request->approve) === INSP_ACTION['APPROVE'];
        return [$isApproved, $request->input($remarksField)];
    }

    private function handleMainApproval(Request $request, $stage)
    {
        $id = $request->ins_auto_id;
        $redirect = admin_url('monthly_inspection/list');
        try {
            $inspection = $this->inspection->find($id);
            if (!$inspection) {
                Session::flash('error', __('common.data_not_found'));
                return redirect($redirect);
            }
            $config = INSP_STAGE[$stage];
            if (!Inspection_Model::canActOnStage($stage, $inspection->ins_app_status)) {
                Session::flash('error', __('master.unauthorized'));
                return redirect($redirect);
            }
            $decision = $this->validateStageDecision($request, $stage, 'main');
            if (!is_array($decision)) {
                return $decision;
            }
            [$isApproved, $remarks] = $decision;

            DB::transaction(function () use ($id, $stage, $config, $isApproved, $remarks) {
                $this->Monthly_Main_Approval_Log->addLog($id, $isApproved ? $config['approve_log'] : $config['reject_log'], $remarks);
                $this->inspection->applyApprovalAction($id, $stage, $isApproved);
                $this->inspection->syncAtarStatus($id);
            });

            $this->notifyMainDecision($this->inspection->find($id), $stage, $isApproved, $remarks);
            Session::flash('success', __('common.updated_success_msg'));
        } catch (Exception $ex) {
            report($ex);
            Session::flash('error', __('common.something_went_wrong'));
        }
        return redirect($redirect);
    }

    private function handleAtarApproval(Request $request, $stage)
    {
        $id = $request->insp_item_auto_id;
        $redirect = admin_url('monthly_inspection/atar');
        try {
            $item = $this->monthly_items->find($id);
            if (!$item) {
                Session::flash('error', __('common.data_not_found'));
                return redirect($redirect);
            }
            $config = INSP_STAGE[$stage];
            if (!Inspection_Model::canActOnStage($stage, $item->insp_app_status)) {
                Session::flash('error', __('master.unauthorized'));
                return redirect($redirect);
            }
            $decision = $this->validateStageDecision($request, $stage, 'atar');
            if (!is_array($decision)) {
                return $decision;
            }
            [$isApproved, $remarks] = $decision;

            DB::transaction(function () use ($id, $item, $stage, $config, $isApproved, $remarks) {
                $this->MonthlyApproval_log->addLog($id, $isApproved ? $config['approve_log'] : $config['reject_log'], $remarks, $isApproved);
                $this->monthly_items->applyApprovalAction($id, $stage, $isApproved);
                $this->inspection->syncAtarStatus($item->fk_insp_main_auto_id);
            });

            $this->notifyAtarDecision($this->monthly_items->find($id), $stage, $isApproved, $remarks);
            Session::flash('success', __('common.updated_success_msg'));
        } catch (Exception $ex) {
            report($ex);
            Session::flash('error', __('common.something_went_wrong'));
        }
        return redirect($redirect);
    }

    /**
     * Employees to notify for a stage: every active holder of the stage role in PERMIS
     * (same as Project Management, getMulEmpIds).
     */
    private function stageRecipients($stage)
    {
        return getMulEmpIds((array) (PERMIS[INSP_STAGE_ROLE[$stage]] ?? []));
    }

    /**
     * Queues the mail and saves the web/mobile notification for the given employees only.
     */
    private function sendInspectionNotification(array $userIds, $mailable, $message, $body, $webLink)
    {
        $userIds = array_values(array_unique(array_filter(array_map('intval', $userIds))));
        if (empty($userIds)) {
            return;
        }
        $emails = array_values(array_unique(array_filter(getMultiUseremail($userIds))));
        if (!empty($emails) && $mailable) {
            Mail::to($emails)->queue($mailable);
        }
        notificationSave([
            'notification_type' => 1,
            'module_type' => 10,
            'notification_message' => $message,
            'mobile_notification' => json_encode([
                'title' => $message,
                'message' => $body,
                'icon' => asset('assets/images/notifcation.png'),
                'module' => 2,
                'style' => 'font-size: 1rem;',
            ]),
            'web_link' => $webLink,
            'assigned_user' => implode(',', $userIds),
            'created_by' => Auth::id(),
        ]);
    }

    /**
     * Details for the stage decision mail (rejection / final approval).
     */
    private function decisionMailDetails(array $record, $stage, $statusId, $remarks, $isAtar)
    {
        $stageLabel = __('safety_inspection_management.' . $stage);
        return array_merge($record, [
            'title' => __('safety_inspection_management.' . ($isAtar ? 'inspection_atar' : 'inspection_details')),
            'id_label' => __('safety_inspection_management.' . ($isAtar ? 'inspection_atar_id' : 'inspection_id')),
            'subject' => ($record['ref_no'] ?? '') . ' - ' . strip_tags(getInspStatus($statusId)),
            'stage_label' => $stageLabel,
            'status_label' => strip_tags(getInspStatus($statusId)),
            'action_by' => Auth::id(),
            'action_datetime' => now(),
            'remarks' => $remarks,
        ]);
    }

    private function notifyMainDecision($inspection, $stage, $isApproved, $remarks)
    {
        $next = INSP_STAGE[$stage]['next'];
        $prev = INSP_STAGE[$stage]['prev'];
        $refNo = $inspection->ins_id ?? '';
        $webLink = admin_url('monthly_inspection/view/' . encryptId($inspection->ins_auto_id));
        $details = [
            'ins_auto_id' => $inspection->ins_auto_id,
            'ins_id' => $inspection->ins_id,
            'ins_reporter_id' => $inspection->ins_reporter_id,
            'ins_reporter_desg_id' => $inspection->ins_reporter_desg_id,
            'ins_report_datetime' => $inspection->ins_report_datetime,
            'ins_date' => $inspection->ins_date,
            'ins_comp_id' => $inspection->ins_comp_id,
            'ins_area_id' => $inspection->ins_area_id,
            'ins_building_id' => $inspection->ins_building_id,
            'ins_dept_id' => $inspection->ins_dept_id,
            'ins_project_id' => $inspection->ins_project_id,
            'created_at' => $inspection->created_at,
            'remarks' => $remarks,
        ];
        $statusText = strip_tags(getInspStatus($inspection->ins_app_status));
        $body = $refNo . ' - ' . $statusText . ' (' . getUsername(Auth::id()) . ')';

        if ($isApproved && $next) {
            $recipients = $this->stageRecipients($next);
            $mailable = $next === 'verifier' ? new InspectionVerifierEmail($details) : new InspectionApproverEmail($details);
            $this->sendInspectionNotification($recipients, $mailable, __('safety_inspection_management.notif_waiting_' . $next . '_approval'), $body, $webLink);
            return;
        }

        // Final approval goes to the reporter; a rejection returns to the previous stage
        // (the reporter for a Reviewer rejection).
        $recipients = ($isApproved || !$prev)
            ? [$inspection->ins_reporter_id]
            : $this->stageRecipients($prev);
        $record = [
            'ref_no' => $refNo,
            'reporter_id' => $inspection->ins_reporter_id,
            'reporter_desg_id' => $inspection->ins_reporter_desg_id,
            'report_datetime' => $inspection->ins_report_datetime,
            'comp_id' => $inspection->ins_comp_id,
            'area_id' => $inspection->ins_area_id,
            'building_id' => $inspection->ins_building_id,
            'dept_id' => $inspection->ins_dept_id,
        ];
        $mailable = new InspectionStageDecisionEmail($this->decisionMailDetails($record, $stage, $inspection->ins_app_status, $remarks, false));
        $message = $isApproved
            ? __('safety_inspection_management.notif_approved_closed')
            : __('safety_inspection_management.notif_' . $stage . '_rejected');
        $this->sendInspectionNotification($recipients, $mailable, $message, $body, $webLink);
    }

    private function notifyAtarDecision($item, $stage, $isApproved, $remarks)
    {
        $next = INSP_STAGE[$stage]['next'];
        $prev = INSP_STAGE[$stage]['prev'];
        $refNo = $item->insp_atar_uni_id ?? '';
        $webLink = admin_url('monthly_inspection/atar_view/' . encryptId($item->insp_item_auto_id));
        $details = [
            'insp_id' => $refNo,
            'insp_reporter_id' => $item->insp_reporter_id,
            'insp_reporter_desg_id' => $item->insp_reporter_desg_id,
            'insp_assigner_id' => $item->insp_assigner_id,
            'insp_report_datetime' => $item->insp_report_datetime,
            'insp_comp_id' => $item->insp_comp_id,
            'insp_area_id' => $item->insp_area_id,
            'insp_building_id' => $item->insp_building_id,
            'insp_dept_id' => $item->insp_dept_id,
            'insp_project_id' => $item->insp_project_id,
            'insp_cat_id' => !empty($item->fk_item_cat_id) ? ($this->inspection_category->find($item->fk_item_cat_id)->category ?? '') : '',
            'insp_' . $stage . '_remarks' => $remarks,
        ];
        $statusText = strip_tags(getInspStatus($item->insp_app_status));
        $body = $refNo . ' - ' . $statusText . ' (' . getUsername(Auth::id()) . ')';

        if ($isApproved && $next) {
            $recipients = $this->stageRecipients($next);
            $mailable = $next === 'verifier' ? new InspectionAtarVerifierEmail($details) : new InspectionAtarApproverEmail($details);
            $this->sendInspectionNotification($recipients, $mailable, __('safety_inspection_management.notif_waiting_' . $next . '_approval'), $body, $webLink);
            return;
        }

        if ($isApproved) {
            // Final approval: the reporter and the CA assignee are informed
            $this->sendInspectionNotification(
                [$item->insp_reporter_id, $item->insp_assigner_id],
                new InspectionAtarApprovalEmail($details),
                __('safety_inspection_management.notif_approved_closed'),
                $body,
                $webLink
            );
            return;
        }

        // Rejection returns to the previous stage (the CA assignee for a Reviewer rejection)
        $recipients = $prev
            ? $this->stageRecipients($prev)
            : [$item->insp_assigner_id];
        $record = [
            'ref_no' => $refNo,
            'reporter_id' => $item->insp_reporter_id,
            'reporter_desg_id' => $item->insp_reporter_desg_id,
            'report_datetime' => $item->insp_report_datetime,
            'comp_id' => $item->insp_comp_id,
            'area_id' => $item->insp_area_id,
            'building_id' => $item->insp_building_id,
            'dept_id' => $item->insp_dept_id,
        ];
        $this->sendInspectionNotification(
            $recipients,
            new InspectionStageDecisionEmail($this->decisionMailDetails($record, $stage, $item->insp_app_status, $remarks, true)),
            __('safety_inspection_management.notif_' . $stage . '_rejected'),
            $body,
            $webLink
        );
    }

    /**
     * Notifies the Reviewer role holders (PERMIS) when an inspection is submitted for approval.
     */
    private function notifyMainReviewers($inspection)
    {
        if (!$inspection || (int) $inspection->ins_app_status !== INSP_STATUS['WAITING_REVIEWER']) {
            return;
        }
        $details = [
            'ins_auto_id' => $inspection->ins_auto_id,
            'ins_id' => $inspection->ins_id,
            'ins_reporter_id' => $inspection->ins_reporter_id,
            'ins_reporter_desg_id' => $inspection->ins_reporter_desg_id,
            'ins_report_datetime' => $inspection->ins_report_datetime,
            'ins_date' => $inspection->ins_date,
            'ins_comp_id' => $inspection->ins_comp_id,
            'ins_area_id' => $inspection->ins_area_id,
            'ins_building_id' => $inspection->ins_building_id,
            'ins_dept_id' => $inspection->ins_dept_id,
            'ins_project_id' => $inspection->ins_project_id,
            'created_at' => $inspection->created_at,
        ];
        $body = str_replace(
            ['{name}', '{date}'],
            [getUsername($inspection->ins_reporter_id), displaydateformat($inspection->ins_date)],
            __('safety_inspection_management.inspection_created_waiting_reviewer_approval_body')
        );
        $this->sendInspectionNotification(
            $this->stageRecipients('reviewer'),
            new InspectionReviewerEmail($details),
            __('safety_inspection_management.inspection_created_waiting_reviewer_approval'),
            $body,
            admin_url('monthly_inspection/view/' . encryptId($inspection->ins_auto_id))
        );
    }

    public function delete_evidence(Request $request)
    {
        try {
            $id = $request->delid;
            $this->Monthly_images->delete_image($id);
            return response()->json(['status' => 'success', 'msg' => __('safety_inspection_management.evidence_deleted')], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => __('common.tryafter')], 406);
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
                          return $text;
                        })
                        ->addColumn('insp_report_datetime', function ($row) {
                            return Displaydatetimeformat($row->insp_report_datetime);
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
                            $user_id = Auth::id();
                            if (CheckUserPermission('view')) {
                                $btn .= ' <a href="' . admin_url('monthly_inspection/atar_view/' . encryptId($row->insp_item_auto_id)) . '" class="" title="' . __('common.view') . '">
                                <i class="fa-solid fa-eye"></i>
                                </a>';
                            }

                            if (CheckUserPermission('delete') && $this->isSuperOrAdmin()) {
                                $btn .= '<a href="javascript:void(0);" class="recordDelete1" data-id="' . encryptId($row->insp_item_auto_id) . '" data-login_id="' . encryptId($row->login_id) . '" title="' . __('common.delete') . '">
                                        <i class="fa-solid fa-trash text-danger"></i>
                                     </a>';
                            }
                            // if (CheckUserPermission('pdf')) {
                            $btn .= ' <a href="' . admin_url('monthly_inspection/atar_pdf/' . encryptId($row->insp_item_auto_id)) . '" class="" title="' . __('common.pdf') . '">
                                <i class="fas fa-file-pdf"></i>
                                </a>';
                            // }
                            return $btn;
                        })
                        ->rawColumns(['action', 'ins_report_datetime', 'insp_supervisor_risk_id', 'status_text', 'reviewed_by', 'review_datetime', 'verified_by', 'verifier_datetime', 'approved_by', 'approve_datetime'])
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
        $projectList  = $this->Project->select('id', 'project_name')->where('status', '1')->get();
        $inspection_category  = $this->inspection_category->select('id', 'category')->where('category_status', '1')->get();
        $status_drop = [
            '' => __('safety_inspection_management.select_status'),
            INSP_STATUS['WAITING_CA_ASSIGN'] => __('safety_inspection_management.waiting_for_ca_assign'),
            INSP_STATUS['CA_PENDING'] => __('safety_inspection_management.ca_pending'),
            INSP_STATUS['WAITING_REVIEWER'] => __('safety_inspection_management.waiting_for_reviewer_approval'),
            INSP_STATUS['WAITING_VERIFIER'] => __('safety_inspection_management.waiting_for_verifier_approval'),
            INSP_STATUS['REVIEWER_REJECTED'] => __('safety_inspection_management.reviewer_rejected'),
            INSP_STATUS['VERIFIER_REJECTED'] => __('safety_inspection_management.verifier_rejected'),
            INSP_STATUS['WAITING_APPROVER'] => __('safety_inspection_management.waiting_for_approver_approval'),
            INSP_STATUS['APPROVER_REJECTED'] => __('safety_inspection_management.approver_rejected'),
            INSP_STATUS['APPROVED_CLOSED'] => __('safety_inspection_management.approved_closed'),
            INSP_STATUS['OVERDUE'] => __('safety_inspection_management.overdue'),
        ];

        $risk_rating = [
            '1' => __('safety_inspection_management.risk_low'),
            '2' => __('safety_inspection_management.risk_medium'),
            '3' => __('safety_inspection_management.risk_high'),
        ];
        $employeeList  = $this->employee->select('user_id', 'emp_name', 'user_role')->where('status', '2')->get();
        $reviewerEmployees = $this->stageEmployees('reviewer');
        $verifierEmployees = $this->stageEmployees('verifier');
        $approverEmployees = $this->stageEmployees('approver');
        $data = array(
            'companyList' => $companyList,
            'locationList' => $locationList,
            'unitList' => $unitList,
            'projectList' => $projectList,
            'inspection_category' => $inspection_category,
            'risk_rating' => $risk_rating,
            'employeeList' => $employeeList,
            'reviewerEmployees' => $reviewerEmployees,
            'verifierEmployees' => $verifierEmployees,
            'approverEmployees' => $approverEmployees,
            'status_drop' => $status_drop,
            'month' => $request->get('month'),
            'company' => $request->get('company'),
            'location' => $request->get('location'),
            'unit' => $request->get('unit'),
            'department' => $request->get('department'),
            'start_date' => $request->get('start_date'),
            'end_date' => $request->get('end_date'),
            'app_status' => $request->get('app_status'),
            'insp_app_status' => $request->get('insp_app_status'),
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
                '1' => __('safety_inspection_management.risk_low'),
                '2' => __('safety_inspection_management.risk_medium'),
                '3' => __('safety_inspection_management.risk_high'),
            ];
            $item_condition = [
                '0' => __('common.yes'),
                '1' => __('common.no'),
            ];
            $risk_ratingdropdown = $risk_rating;
            $risk_name = $risk_rating[$insAtarData->insp_supervisor_risk_id] ?? '';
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

            $atarApprovalLogs = $this->MonthlyApproval_log->actionviewdata($insp_item_auto_id);
            [$reviewerLogs, $verifierLogs, $approverLogs] = $this->splitStageLogs($atarApprovalLogs);
            $stageAccess = $this->stageAccess($insAtarData->insp_app_status);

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
                'user' => $user,
                'approver_ids' => $approver_ids,
                'atarApprovalLogs' => $atarApprovalLogs,
                'reviewerLogs' => $reviewerLogs,
                'verifierLogs' => $verifierLogs,
                'approverLogs' => $approverLogs,
                'stageAccess' => $stageAccess,
                'Permission' => $Permission,
                'atarPermission' => $Permission,
            );
            // dd($data);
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
                '0' => __('common.yes'),
                '1' => __('common.no'),
            ];
            $employeeList  = $this->employee->select('user_id', 'emp_name', 'user_role')->where('status', '2')->get();
            $Permission = PERMIS;
            $mainApprovalLogs = $this->Monthly_Main_Approval_Log->actionviewdata($ins_auto_id);
            [$reviewerLogs, $verifierLogs, $approverLogs] = $this->splitStageLogs($mainApprovalLogs);
            $stageAccess = $this->stageAccess($inspectionData->ins_app_status);

            $data = array(
                'inspectionData' => $inspectionData,
                'itemData' => $itemsData,
                'subcategorydata' => $inspection_subcategorydata,
                'inspcat' => $inspection_category->category ?? null,
                'employeeList' => $employeeList,
                'evidenceData' => $getEvidencedatas,
                'monthly_status' => $monthly_status,
                'mainApprovalLogs' => $mainApprovalLogs,
                'reviewerLogs' => $reviewerLogs,
                'verifierLogs' => $verifierLogs,
                'approverLogs' => $approverLogs,
                'stageAccess' => $stageAccess,
                'user_id' => Auth::id(),
                'user' => Auth::user(),
                'user_type' => Auth::user()->role ?? null,
                'Permission' => $Permission,
                'atarPermission' => $Permission,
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
                '' => __('safety_inspection_management.select_owner'),
                '1' => __('safety_inspection_management.owner_sana_taibah'),
            ];
            $owner_engineer_list = [
                '' => __('safety_inspection_management.select_owner_engineer_name'),
                '1' => __('safety_inspection_management.owner_engineer_oca_global'),
            ];
            $EPC_list = [
                '' => __('safety_inspection_management.select_owner_engineer_name'),
                '1' => __('safety_inspection_management.epc_power_china'),
            ];
            $monthly_status = [
                '0' => __('common.yes'),
                '1' => __('common.no'),
            ];
            $owner_list = $owner_list[$inspectionData->ins_owner_id] ?? __('common.unknown');
            $EPC_list = $EPC_list[$inspectionData->obs_epc_id] ?? __('common.unknown');
            $owner_engineer_list = $owner_engineer_list[$inspectionData->ins_owner_eng] ?? __('common.unknown');
            $employeeList  = $this->employee->select('user_id', 'emp_name', 'user_role')->where('status', '2')->get();
            $mainApprovalLogs = $this->Monthly_Main_Approval_Log->actionviewdata($ins_auto_id);
            [$reviewerLogs, $verifierLogs, $approverLogs] = $this->splitStageLogs($mainApprovalLogs);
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
                'mainApprovalLogs' => $mainApprovalLogs,
                'reviewerLogs' => $reviewerLogs,
                'verifierLogs' => $verifierLogs,
                'approverLogs' => $approverLogs,
                'pagetitle' => __('safety_inspection_management.pagetitle_inspection_report'),
            );
            $mpdf = \App\Services\Pdf\PdfService::make([
                'directionality' => app()->getLocale() == 'ar' ? 'rtl' : 'ltr',
            ]);
            $mpdf->setAutoTopMargin = 'stretch';
            $view = view('inspection.monthly_inspection.action_pdf', $data);
            $html = $view->render();
            $mpdf->autoScriptToLang = true;
            $mpdf->autoLangToFont = true;
            $mpdf->WriteHTML($html);
            $filename = __("safety_inspection_management.filename_inspection_report_pdf");

            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
            dd($ex);
        }
    }



    public function exportExcel(Request $request)
    {
        try {
            $allData = $this->inspection->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __('safety_inspection_management.inspection_id'),
                __("common.company_name"),
                __("common.loc_name"),
                __("common.unit_name"),
                __("common.dept_name"),
                __('safety_inspection_management.project'),
                __('safety_inspection_management.category'),
                __('safety_inspection_management.reported_date_time_col'),
                __('safety_inspection_management.col_reviewed_by'),
                __('safety_inspection_management.col_reviewed_date_time'),
                __('safety_inspection_management.col_verifier_by'),
                __('safety_inspection_management.col_verified_date_time'),
                __('safety_inspection_management.col_approved_by'),
                __('safety_inspection_management.col_approved_date_time'),
                __('common.status'),
                __('safety_inspection_management.atar_status'),
            ];
           if (app()->getLocale() == 'ar') {
                $header = array_reverse($header);
            }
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
                $export[] =  $data->reviewed_by;
                $export[] =  $data->review_datetime;
                $export[] =  $data->verified_by;
                $export[] =  $data->verifier_datetime;
                $export[] =  $data->approved_by;
                $export[] =  $data->approve_datetime;
                $export[] =  strip_tags($data->status_text);
                $export[] =  strip_tags($data->atar_status_text);
                if (app()->getLocale() == 'ar') {
                    $export = array_reverse($export);
                }
                $exportData[] = $export;
               
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload(__('safety_inspection_management.filename_inspection_xlsx'))
                ->addHeader($header)
                ->addRows(
                    $exportData
                );
        } catch (Exception $ex) {
            report($ex);
            return redirect()->back()->with('error', __('common.tryafter'));
        }
    }

    public function exportPdf(Request $request)
    {
        try {
            $allData = $this->inspection->exportdata();

            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __('safety_inspection_management.inspection_id'),
                __("common.company_name"),
                __("common.loc_name"),
                __("common.unit_name"),
                __("common.dept_name"),
                __('safety_inspection_management.project'),
                __('safety_inspection_management.category'),
                __('safety_inspection_management.reported_date_time_col'),
                __('safety_inspection_management.col_reviewed_by'),
                __('safety_inspection_management.col_reviewed_date_time'),
                __('safety_inspection_management.col_verifier_by'),
                __('safety_inspection_management.col_verified_date_time'),
                __('safety_inspection_management.col_approved_by'),
                __('safety_inspection_management.col_approved_date_time'),
                __('common.status'),
                __('safety_inspection_management.atar_status'),

            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => __('safety_inspection_management.pagetitle_inspection'),
            );
            $mpdf = \App\Services\Pdf\PdfService::make([
                'directionality' => app()->getLocale() == 'ar' ? 'rtl' : 'ltr',
            ]);
            $mpdf->setAutoTopMargin = 'stretch';
            $mpdf->SetWatermarkText("KBL", 0.2, 45);
            $mpdf->showWatermarkText = true;
            $view = view('inspection.monthly_inspection.pdf', $data);
            $html = $view->render();
            $mpdf->autoScriptToLang = true;
            $mpdf->autoLangToFont = true;
            $mpdf->WriteHTML($html);
            $filename = __("safety_inspection_management.filename_inspection_pdf");
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
            return redirect()->back()->with('error', __('common.tryafter'));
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
                '1' => __('safety_inspection_management.risk_low'),
                '2' => __('safety_inspection_management.risk_medium'),
                '3' => __('safety_inspection_management.risk_high'),
            ];
            $item_condition = [
                '0' => __('common.yes'),
                '1' => __('common.no'),
            ];
            $risk_ratingdropdown = $risk_rating;
            $risk_name = $risk_rating[$insAtarData->insp_supervisor_risk_id] ?? '';
            $employeeList  = $this->employee->select('id', 'emp_name', 'user_role')->where('status', '2')->get();
            $obslogstatus = $this->MonthlyEscalation_log->selectOne($insp_item_auto_id);

            $obscastatus = $this->MonthlyAction_log->selectOne($insp_item_auto_id);
            $evidenceimg = $this->Monthly_images->evidenceimg($insAtarData->fk_insp_main_auto_id, $insAtarData->fk_item_subcatdata_id);
            $actionimage = $this->Monthly_images->actionimg($insAtarData->insp_item_auto_id);
            $getObsApproval = $this->MonthlyApproval_log->actionviewdata($insp_item_auto_id);
            [$reviewerLogs, $verifierLogs, $approverLogs] = $this->splitStageLogs($getObsApproval);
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
                'reviewerLogs' => $reviewerLogs,
                'verifierLogs' => $verifierLogs,
                'approverLogs' => $approverLogs,
                'obscastatus' => $obscastatus,
                'pagetitle' => __('safety_inspection_management.pagetitle_atar_report'),
            );
            $mpdf = \App\Services\Pdf\PdfService::make([
                'directionality' => app()->getLocale() == 'ar' ? 'rtl' : 'ltr',
            ]);
            $mpdf->setAutoTopMargin = 'stretch';
            $view = view('inspection.monthly_inspection.action_atar_pdf', $data);
            $html = $view->render();
            $mpdf->autoScriptToLang = true;
            $mpdf->autoLangToFont = true;
            $mpdf->WriteHTML($html);
            $filename = __("safety_inspection_management.filename_atar_report_pdf");
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
            dd($ex);
        }
    }

    public function atar_exportExcel(Request $request)
    {
        $status_drop_atar = [
            '' => __('safety_inspection_management.select_status'),
            '1' => __('safety_inspection_management.waiting_for_supervisor_action'),
            '3' => __('safety_inspection_management.inspection_closed'),
            '4' => __('safety_inspection_management.ca_pending'),
            '5' => __('safety_inspection_management.epc_es_manager_approval'),
            '7' => __('safety_inspection_management.epc_es_manager_rejected'),
            '8' => __('safety_inspection_management.overdue'),
        ];
        $risk_level = [
            '1' => __('safety_inspection_management.risk_low'),
            '2' => __('safety_inspection_management.risk_medium'),
            '3' => __('safety_inspection_management.risk_high'),
        ];
        try {
            $allData = $this->monthly_items->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __('safety_inspection_management.atar_id'),
                __("common.company_name"),
                __("common.loc_name"),
                __("common.unit_name"),
                __("common.dept_name"),
                __('safety_inspection_management.project'),
                __('safety_inspection_management.category'),
                __('safety_inspection_management.risk_level'),
                __('safety_inspection_management.reported_date_time_col'),
                __('safety_inspection_management.reviewed_by'),
                __('safety_inspection_management.review_datetime'),
                __('safety_inspection_management.verifier_by'),
                __('safety_inspection_management.verifier_datetime'),
                __('safety_inspection_management.approver_by'),
                __('safety_inspection_management.approver_datetime'),
                __('common.status')
            ];
            if (app()->getLocale() == 'ar') {
                $header = array_reverse($header);
            }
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
                $export[] =  $data->reviewed_by;
                $export[] =  $data->review_datetime;
                $export[] =  $data->verified_by;
                $export[] =  $data->verifier_datetime;
                $export[] =  $data->approved_by;
                $export[] =  $data->approve_datetime;
                $export[] =  strip_tags($data->status_text);
                if (app()->getLocale() == 'ar') {
                    $export = array_reverse($export);
                }
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload(__('safety_inspection_management.filename_atar_xlsx'))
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
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __('safety_inspection_management.atar_id'),
                __("common.company_name"),
                __("common.loc_name"),
                __("common.unit_name"),
                __("common.dept_name"),
                __('safety_inspection_management.project'),
                __('safety_inspection_management.category'),
                __('safety_inspection_management.risk_level'),
                __('safety_inspection_management.reported_date_time_col'),
                __('safety_inspection_management.reviewed_by'),
                __('safety_inspection_management.review_datetime'),
                __('safety_inspection_management.verifier_by'),
                __('safety_inspection_management.verifier_datetime'),
                __('safety_inspection_management.approver_by'),
                __('safety_inspection_management.approver_datetime'),
                __('common.status')
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => __('safety_inspection_management.pagetitle_inspection_atar'),
            );
            $mpdf = \App\Services\Pdf\PdfService::make([
                'directionality' => app()->getLocale() == 'ar' ? 'rtl' : 'ltr',
            ]);
            $mpdf->setAutoTopMargin = 'stretch';
            $mpdf->SetWatermarkText("KBL", 0.2, 45);
            $mpdf->showWatermarkText = true;
            $view = view('inspection.monthly_inspection.atarpdf', $data);
            $html = $view->render();
            $mpdf->autoScriptToLang = true;
            $mpdf->autoLangToFont = true;
            $mpdf->WriteHTML($html);
            $filename = __("safety_inspection_management.filename_atar_pdf");
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
        }
    }

    public function Delete_atar(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $item = $this->monthly_items->find($id);
            $mainId = $item->fk_insp_main_auto_id ?? null;
            $this->monthly_items->deleterecord($id);
            if ($mainId) {
                $this->inspection->syncAtarStatus($mainId);
            }
            return response()->json(['status' => 'success', 'msg' => __('safety_inspection_management.inspection_atar_deleted')], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => __('common.tryafter')], 406);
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
                    $message = __('safety_inspection_management.notif_overdue');
                    $img = asset('assets/images/notifcation.png');
                    $notificationData = [
                        'notification_type' => 1,
                        'module_type' => 10,
                        'notification_message' => $message,
                        'mobile_notification' => json_encode([
                            'title' =>   $message,
                            'message' => str_replace(
                                ['{reporter}', '{assigner}', '{date}'],
                                [getUsername($task['insp_reporter_id']), getUsername($task['insp_assigner_id']), Displaydatetimeformat($task['insp_assigner_target_date'])],
                                __('safety_inspection_management.notif_overdue_body')
                            ),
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
            Session::flash('success', __('safety_inspection_management.overdue_processed'));
        } catch (Exception $ex) {
            report($ex);
            Session::flash('error', __('common.something_went_wrong'));
        }
        return redirect(admin_url('monthly_inspection/atar'));
    }
}