<?php

namespace App\Http\Controllers\Ptw\Permit;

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
use App\Models\Ptw\Masters\Ptw_Category_Model;
use App\Models\Ptw\Masters\Ptw_Check_Points_Model;
use App\Models\Ptw\Permit\Ptw_Excavation_Item_Modal;
use Illuminate\Support\Facades\Validator;
use Spatie\SimpleExcel\SimpleExcelWriter;
use App\Models\Ptw\Masters\Ptw_Hira_Modal;
use App\Models\Ptw\Permit\Ptw_Excavation_App_Log;
use App\Models\Ptw\Permit\Ptw_Excavation_Img_App;
use App\Models\Ptw\Permit\Ptw_Excavation_Image_Oth;
use App\Models\Ptw\Permit\Ptw_Excavation_Permit_Modal;

use App\Models\Ptw\Permit\Ptw_Excavation_ImageUpload;
use App\Models\Admin\EmployeeManagement\Employee;
use App\Mail\PTW\Excavation\ExcavationStoreAndUpdateEmail;
use App\Mail\PTW\Excavation\ExcavationReviewerApp;
use App\Mail\PTW\Excavation\ExcavationApproverApp;
use App\Mail\PTW\Excavation\ExcavationFinalApp;



class Ptw_Excavation_Permit extends Controller
{
    private $ptw_excavation_permit;
    private $ptw_excavation_Item;
    private $ptw_excavation_img;
    private $ptw_excavation_img_app;
    private $ptw_excavation_img_oth;
    private $ptw_excavation_app;


    private $ptw_ewp_cat_mas;

    private $ptw_ewp_check_mas;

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
        $this->ptw_excavation_img = new Ptw_Excavation_ImageUpload();
        $this->ptw_excavation_permit = new Ptw_Excavation_Permit_Modal();
        $this->ptw_excavation_app = new Ptw_Excavation_App_Log();
        $this->ptw_excavation_Item = new Ptw_Excavation_Item_Modal();
        $this->Project = new Project();
        $this->ptw_ewp_cat_mas = new Ptw_Category_Model();
        $this->ptw_ewp_check_mas = new Ptw_Check_Points_Model();

        $this->ptw_excavation_img_oth = new Ptw_Excavation_Image_Oth();
        $this->ptw_hira = new Ptw_Hira_Modal();
        $this->ptw_excavation_img_app = new Ptw_Excavation_Img_App();
    }
    public function index(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $user = Auth::user();
                    $data = $this->ptw_excavation_permit->list();
                    $datatables = Datatables::of($data['data'])
                        ->addIndexColumn()
                        ->addColumn('ptw_report_datetime', function ($row) {
                            return Displaydatetimeformat($row->ptw_report_datetime);
                        })
                        ->addColumn('ptw_review_datetime', function ($row) {
                            return Displaydatetimeformat($row->ptw_review_datetime);
                        })
                        ->addColumn('ptw_approve_datetime', function ($row) {
                            return Displaydatetimeformat($row->ptw_approve_datetime);
                        })
                        ->addColumn('action', function ($row) use ($user) {
                            $btn = '';
                            $currentDateandTime = now();
                            $user = Auth::user();
                            $user_id = Auth::id();
                            $empId = $user->id;
                            $user_type = $user->role;
                            if (
                                CheckUserPermission('edit') && ($user_type == ROLE_SUPERADMIN || $user_type == ROLE_ADMIN || $user_id == $row->ptw_reporter_id) && ($row->ptw_app_status == 0 || $row->ptw_app_status == 2 || $row->ptw_app_status == 5 || $row->ptw_app_status == 7 || $row->ptw_app_status == 8 || $row->ptw_app_status == 9)
                            ) {
                                $btn .= '<a href="' . admin_url('ptw/excavation/edit/' . encryptId($row->id)) . '?action=edit" title="' . __('ptw.btn_edit') . '"><i class="fa-solid fa-pen-to-square text-info"></i></a>';
                            }

                            if (CheckUserPermission('view')) {
                                $btn .= ' <a href="' . admin_url('ptw/excavation/view/' . encryptId($row->id)) . '" class="" title="' . __('ptw.btn_view') . '">
                                <i class="fa-solid fa-eye"></i>
                                </a>';
                            }

                            $btn .= '<a href="' . admin_url('ptw/excavation/pdf/' . encryptId($row->id)) . '" title="' . __('common.pdf') . '"><i class="fas fa-file-pdf text-info"></i> ';

                            if (CheckUserPermission('delete') && ($user_type == ROLE_SUPERADMIN || $user_type == ROLE_ADMIN)) {
                                $btn .= '<a href="javascript:void(0);"  data-id="' . encryptId($row->id) .  '" class="recordDelete1" title="' . __('ptw.btn_delete') . '"><i class="fa-solid fa-trash text-danger" ></i></i></a> ';
                            }
                            return $btn;
                        })
                        ->rawColumns(['action', 'ptw_report_datetime', 'ptw_review_datetime', 'ptw_approve_datetime', 'ptw_status'])
                        ->setFilteredRecords($data['total_records'])
                        ->setTotalRecords($data['total_records'])
                        ->skipPaging()
                        ->make(true);
                    return $datatables;
                } catch (Exception $ex) {
                    dd($ex);
                    return response()->json(['status' => 'error', 'msg' => __('ptw.please_try_later')], 406);
                }
            }
            $user_id = Auth::id();
            $companyList  = $this->company->select('id', 'company_name')->where('status', '1')->get();
            $unitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
            $projectList  = $this->Project->select('id', 'project_name')->where('status', '1')->get();
            $ptw_status = PTW_STATUS;
            $data = array(
                'user_id' => $user_id,
                'companyList' => $companyList,
                'unitList' => $unitList,
                'projectList' => $projectList,
                'ptw_status' => $ptw_status,
                'company' => $request->get('company'),
                'unit' => $request->get('unit'),
                'location' => $request->get('location'),
                'department' => $request->get('department'),
                'start_date' => $request->get('start_date'),
                'end_date' => $request->get('end_date'),
                'month' => $request->get('month'),
                'app_status' => $request->get('app_status'),
                'delete_url' => admin_url('ptw/excavation/excavation_delete'),

            );

            return view('ptw.permit.excavation.list', $data);
        }
    }

    public function Add_Excavation()
    {
        try {
            $companyList  = $this->company->select('id', 'company_name')->where('status', '1')->get();
            $unitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
            $projectList  = $this->Project->select('id', 'project_name')->where('status', '1')->get();
            $ptw_ewp_cat_mas  = $this->ptw_ewp_cat_mas->select('*')->where('category_status', '1')->get();
            $ptw_ewp_check_mas  = $this->ptw_ewp_check_mas->select('*')->where('required_status', '1')->get();
            $ptw_hira  = $this->ptw_hira->select('*')->where('hira_status', '1')->where('permit', '6')->where('approve_status', '1')->get();
            $currentDateTime = Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');
            $SHIFT_DROP = SHIFT_DROP;
            $precaution_status_drop = PRE_STATUS;
            $user_id = Auth::id();
            $user = Auth::user();
            $user_type = $user->designation_id;
            $username = getUsername($user_id);
            $Designation = getUserdesignation($user_type);
            // dd($ptw_ewp_check_mas);
            $data = array(
                'companyList' => $companyList,
                'unitList' => $unitList,
                'user' => $user,
                'username' => $username,
                'currentDateTime' => $currentDateTime,
                'Designation' => $Designation,
                'user_id' => $user_id,
                'projectList' => $projectList,
                'SHIFT_DROP' => $SHIFT_DROP,
                'precaution_status_drop' => $precaution_status_drop,
                'ptw_ewp_cat_mas' => $ptw_ewp_cat_mas,
                'ptw_ewp_check_mas' => $ptw_ewp_check_mas,
                'ptw_hira' => $ptw_hira,
            );
            return view('ptw.permit.excavation.add', $data);
        } catch (Exception $ex) {
            report($ex);
            dd($ex);
        }
    }

    public function Store(Request $request)
    {
        try {
            $actionType = $request->action_type; // 0 = Draft, 1 = Submit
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
                    'work_loc_doc.*'    => 'mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png|max:5120',
                ]);
            }
            $messages = [
                'cont_company.required'  => __('ptw.val_company_required'),
                'cont_location.required' => __('ptw.val_location_required'),
                'cont_unit.required'     => __('ptw.val_unit_required'),
                'cont_dept.required'     => __('ptw.val_department_required'),
                'project_id.required'    => __('ptw.val_project_required'),
                'specific_area.required' => __('ptw.val_specific_area_required'),
                'approved_by.required'   => __('ptw.val_approved_by_required'),
                // Submit-only messages
                'ptw_date.required'      => __('ptw.val_date_of_permit_required'),
                'shift.required'         => __('ptw.val_shift_required'),
                'fromtime.required'      => __('ptw.val_valid_from_required'),
                'totime.required'        => __('ptw.val_valid_to_required'),
                'work_loc_doc.required'  => __('ptw.val_work_location_doc_required'),
                'work_loc_doc.*.mimes' => __('ptw.val_allowed_file_types'),
                'work_loc_doc.*.max'   => __('ptw.val_file_size_limit'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()
                    ->back()
                    ->withErrors($validator)
                    ->withInput();
            }
            try {

                $ptw_id = $this->ptw_excavation_permit->store();

                $this->ptw_excavation_Item->store($ptw_id);
                $evidences = $this->ptw_excavation_img->imag_store($ptw_id);
                $work_loc = $this->ptw_excavation_img_oth->storeWorkLocationDoc($ptw_id);
                $other_img = $this->ptw_excavation_img_oth->storeOtherAfterFix($ptw_id);
                $ptw_excavation_permit = $this->ptw_excavation_permit->find($ptw_id);
                $details = [
                    'ptw_id' => $ptw_excavation_permit->id,
                    'ptw_unique_id' => $ptw_excavation_permit->ptw_unique_id,
                    'ptw_report_datetime' => $ptw_excavation_permit->ptw_report_datetime,
                    'ptw_reporter_id' => $ptw_excavation_permit->ptw_reporter_id,
                    'ptw_reporter_desg_id' => $ptw_excavation_permit->ptw_reporter_desg_id,
                    'ptw_date' => $ptw_excavation_permit->ptw_date,
                    'ptw_comp_id' => $ptw_excavation_permit->ptw_comp_id,
                    'ptw_loc_id' => $ptw_excavation_permit->ptw_loc_id,
                    'ptw_unit_id' => $ptw_excavation_permit->ptw_unit_id,
                    'ptw_dept_id' => $ptw_excavation_permit->ptw_dept_id,
                    'ptw_project_id' => $ptw_excavation_permit->ptw_project_id,
                    'ptw_approved_by' => $ptw_excavation_permit->ptw_approved_by,
                    'ptw_valid_to' => $ptw_excavation_permit->ptw_valid_to,
                    'ptw_valid_from' => $ptw_excavation_permit->ptw_valid_from,
                    'ptw_app_status' => $ptw_excavation_permit->ptw_app_status,
                    'ptw_status' => 1,
                ];
                // dd($details);
                if ($details['ptw_app_status'] == 1) {
                    $reporter = (array) $ptw_excavation_permit->ptw_reporter_id;
                    $Permit_Permission = INCPERM;
                    $reviewerIds = getReviewersId($Permit_Permission['reviewer']);
                    $emplist  = is_array($ptw_excavation_permit->ptw_approved_by)
                        ? $ptw_excavation_permit->ptw_approved_by
                        : explode(',', $ptw_excavation_permit->ptw_approved_by); // convert string to array if CSV
                    $assignedUsers = array_unique(array_merge($reporter, $emplist, $reviewerIds));
                    $officer_email = getMultiUseremail($assignedUsers);
                    if (!is_array($officer_email)) {
                        $officer_email = explode(',', $officer_email);
                    }
                    $officer_email = array_unique(array_map('trim', $officer_email));

                    Mail::to($officer_email)->queue(
                        new ExcavationStoreAndUpdateEmail($details)
                    );
                    $notfid = $details['ptw_id'];
                    $message = __('ptw.excavation_created_notification');
                    $img = asset('assets/images/notifcation.png');
                    $notificationData = array(
                        'notification_type' => 1,
                        'module_type' => 13,
                        'notification_message' => $message,
                        'mobile_notification' => json_encode(value: array(
                            'title' => $message,
                            'message' => __('ptw.excavation_created_by', [
                                'user' => getUsername($details['ptw_reporter_id']),
                                'date' => displaydateformat($details['ptw_date']),
                                'datetime' => Displaydatetimeformat($details['ptw_report_datetime']),
                            ]),
                            'icon' => $img,
                            'module' => 1,
                            'style' => 'font-size: 1rem;'
                        )),
                        'web_link' => admin_url('ptw/excavation/view/' . encryptId($notfid)),
                        'assigned_user' => implode(',', $assignedUsers),
                        'created_by' => Auth::id(),
                    );
                    notificationSave($notificationData);
                }
                Session::flash('success', __('ptw.permit_created'));
            } catch (Exception $ex) {
                dd($ex);
                report($ex);
                Session::flash('error', __('ptw.something_went_wrong'));
            }
            return redirect(admin_url('ptw/excavation_work_permit_list'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', __('ptw.something_went_wrong'));
            return redirect(admin_url('ptw/excavation_work_permit_list'));
        }
    }

    public function Update(Request $request)
    {
        try {
            $actionType = $request->action_type; // 0 = Draft, 1 = Submit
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
                ]);
            }
            $messages = [
                'cont_company.required'  => __('ptw.val_company_required'),
                'cont_location.required' => __('ptw.val_location_required'),
                'cont_unit.required'     => __('ptw.val_unit_required'),
                'cont_dept.required'     => __('ptw.val_department_required'),
                'project_id.required'    => __('ptw.val_project_required'),
                'specific_area.required' => __('ptw.val_specific_area_required'),
                'approved_by.required'   => __('ptw.val_approved_by_required'),
                // Submit-only messages
                'ptw_date.required'      => __('ptw.val_date_of_permit_required'),
                'shift.required'         => __('ptw.val_shift_required'),
                'fromtime.required'      => __('ptw.val_valid_from_required'),
                'totime.required'        => __('ptw.val_valid_to_required'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()
                    ->back()
                    ->withErrors($validator)
                    ->withInput();
            }
            try {
                $ptw_id = decryptId($request->ptw_id);
                $this->ptw_excavation_permit->ptw_excavation_update($ptw_id);
                $this->ptw_excavation_Item->updateItems($ptw_id);
                $this->ptw_excavation_img->updateEvidence($ptw_id,);
                $this->ptw_excavation_img_oth->updateWorkLocationDoc($ptw_id);
                $this->ptw_excavation_img_oth->updateOtherDocs($ptw_id);
                $ptw_excavation_permit = $this->ptw_excavation_permit->find($ptw_id);
                $details = [
                    'ptw_id' => $ptw_excavation_permit->id,
                    'ptw_unique_id' => $ptw_excavation_permit->ptw_unique_id,
                    'ptw_report_datetime' => $ptw_excavation_permit->ptw_report_datetime,
                    'ptw_reporter_id' => $ptw_excavation_permit->ptw_reporter_id,
                    'ptw_reporter_desg_id' => $ptw_excavation_permit->ptw_reporter_desg_id,
                    'ptw_date' => $ptw_excavation_permit->ptw_date,
                    'ptw_comp_id' => $ptw_excavation_permit->ptw_comp_id,
                    'ptw_loc_id' => $ptw_excavation_permit->ptw_loc_id,
                    'ptw_unit_id' => $ptw_excavation_permit->ptw_unit_id,
                    'ptw_dept_id' => $ptw_excavation_permit->ptw_dept_id,
                    'ptw_project_id' => $ptw_excavation_permit->ptw_project_id,
                    'ptw_approved_by' => $ptw_excavation_permit->ptw_approved_by,
                    'ptw_valid_to' => $ptw_excavation_permit->ptw_valid_to,
                    'ptw_valid_from' => $ptw_excavation_permit->ptw_valid_from,
                    'ptw_app_status' => $ptw_excavation_permit->ptw_app_status,
                    'ptw_status' => 2,
                ];
                if ($details['ptw_app_status'] == 1) {
                    $reporter = (array) $ptw_excavation_permit->ptw_reporter_id;
                    $Permit_Permission = INCPERM;
                    $reviewerIds = getReviewersId($Permit_Permission['reviewer']);
                    $emplist  = is_array($ptw_excavation_permit->ptw_approved_by)
                        ? $ptw_excavation_permit->ptw_approved_by
                        : explode(',', $ptw_excavation_permit->ptw_approved_by); // convert string to array if CSV
                    $assignedUsers = array_unique(array_merge($reporter, $emplist, $reviewerIds));
                    $officer_email = getMultiUseremail($assignedUsers);
                    if (!is_array($officer_email)) {
                        $officer_email = explode(',', $officer_email);
                    }
                    $officer_email = array_unique(array_map('trim', $officer_email));

                    Mail::to($officer_email)->queue(
                        new ExcavationStoreAndUpdateEmail($details)
                    );
                    $notfid = $details['ptw_id'];
                    $message = __('ptw.excavation_updated_notification');
                    $img = asset('assets/images/notifcation.png');
                    $notificationData = array(
                        'notification_type' => 1,
                        'module_type' => 13,
                        'notification_message' => $message,
                        'mobile_notification' => json_encode(value: array(
                            'title' => $message,
                            'message' => __('ptw.excavation_updated_by', [
                                'user' => getUsername($details['ptw_reporter_id']),
                                'date' => displaydateformat($details['ptw_date']),
                                'datetime' => Displaydatetimeformat($details['ptw_report_datetime']),
                            ]),
                            'icon' => $img,
                            'module' => 1,
                            'style' => 'font-size: 1rem;'
                        )),
                        'web_link' => admin_url('ptw/excavation/view/' . encryptId($notfid)),
                        'assigned_user' => implode(',', $assignedUsers),
                        'created_by' => Auth::id(),
                    );
                    notificationSave($notificationData);
                }
                Session::flash('success', __('ptw.permit_updated'));
            } catch (Exception $ex) {
                dd($ex);
                report($ex);
                Session::flash('error', __('ptw.something_went_wrong'));
            }
            return redirect(admin_url('ptw/excavation_work_permit_list'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', __('ptw.something_went_wrong'));
            return redirect(admin_url('ptw/excavation_work_permit_list'));
        }
    }

    public function Edit_Excavation(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $companyList  = $this->company->select('id', 'company_name')->where('status', '1')->get();
            $unitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
            $projectList  = $this->Project->select('id', 'project_name')->where('status', '1')->get();
            $ptw_ewp_cat_mas  = $this->ptw_ewp_cat_mas->select('*')->where('category_status', '1')->get();
            $ptw_ewp_check_mas  = $this->ptw_ewp_check_mas->select('*')->where('required_status', '1')->get();
            $ptw_hira  = $this->ptw_hira->select('*')->where('hira_status', '1')->where('permit', '6')->where('approve_status', '1')->get();
            $currentDateTime = Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');
            $SHIFT_DROP = SHIFT_DROP;
            $precaution_status_drop = PRE_STATUS;
            $user_id = Auth::id();
            $user = Auth::user();
            $user_type = $user->designation_id;
            $username = getUsername($user_id);
            $Designation = getUserdesignation($user_type);

            $ptw_excavation_main = $this->ptw_excavation_permit->find($id);
            $selectedEquipment = explode(',', $ptw_excavation_main->equip_ids);
            $selectedHazards   = explode(',', $ptw_excavation_main->probable_hazards);
            $items = $this->ptw_excavation_Item->where('fk_ptw_id', $id)->get()->keyBy('fk_precaution_id');
            $ptw_excavation_evidences = $this->ptw_excavation_img->where('fk_ptw_id', $id)->get()->groupBy('fk_img_precaution_id');
            $ptw_excavation_img_work = $this->ptw_excavation_img_oth->where('fk_ptw_id', $id)->where('ptw_pre_file_type', '2')->first();
            $ptw_excavation_img_oth = $this->ptw_excavation_img_oth->where('fk_ptw_id', $id)->where('ptw_pre_file_type', '1')->get();
            $selectedEmployee = explode(',', $ptw_excavation_main->ptw_approved_by);
            $data = array(
                'companyList' => $companyList,
                'unitList' => $unitList,
                'user' => $user,
                'username' => $username,
                'currentDateTime' => $currentDateTime,
                'Designation' => $Designation,
                'user_id' => $user_id,
                'projectList' => $projectList,
                'SHIFT_DROP' => $SHIFT_DROP,
                'precaution_status_drop' => $precaution_status_drop,
                'ptw_ewp_cat_mas' => $ptw_ewp_cat_mas,
                'ptw_ewp_check_mas' => $ptw_ewp_check_mas,
                'ptw_hira' => $ptw_hira,
                'selectedEquipment' => $selectedEquipment,
                'selectedHazards'   => $selectedHazards,
                'ptw_excavation_main' => $ptw_excavation_main,
                'itemsByPrecaution'     => $items,
                'imagesByPrecaution'    => $ptw_excavation_evidences,
                'ptw_excavation_img_work' => $ptw_excavation_img_work,
                'ptw_excavation_img_oth' => $ptw_excavation_img_oth,
                'selectedEmployee' => $selectedEmployee,

            );
            return view('ptw.permit.excavation.edit', $data);
        } catch (Exception $ex) {
            report($ex);
            dd($ex);
        }
    }

    public function deleteEvidence(Request $request)
    {
        try {
            $id = $request->id;
            if (!$id) {
                return response()->json(['status' => false, 'msg' => __('ptw.image_not_found')], 404);
            }
            $image = $this->ptw_excavation_img->find($id);
            if ($image) {
                if ($image->ptw_pre_file_path && file_exists(public_path($image->ptw_pre_file_path))) {
                    unlink(public_path($image->ptw_pre_file_path));
                }
                $image->update([
                    'ptw_pre_attach_status' => '0',
                    'trash' => 'YES'
                ]);
                return response()->json(['status' => true, 'msg' => __('ptw.evidence_image_deleted')]);
            }
            return response()->json(['status' => false, 'msg' => __('ptw.image_not_found')], 404);
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'msg' => __('ptw.something_went_wrong_short')], 500);
        }
    }

    public function deleteOtherImage(Request $request)
    {
        try {
            $id = $request->id;
            if (!$id) {
                return response()->json(['status' => false, 'msg' => __('ptw.document_not_found')], 404);
            }
            $doc = $this->ptw_excavation_img_oth->find($id);
            if ($doc) {
                if ($doc->ptw_pre_file_path && file_exists(public_path($doc->ptw_pre_file_path))) {
                    unlink(public_path($doc->ptw_pre_file_path));
                }
                $doc->update([
                    'ptw_pre_attach_status' => '0',
                    'trash' => 'YES'
                ]);
                return response()->json(['status' => true, 'msg' => __('ptw.document_deleted')]);
            }
            return response()->json(['status' => false, 'msg' => __('ptw.document_not_found')], 404);
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'msg' => __('ptw.something_went_wrong_short')], 500);
        }
    }

    public function excavation_delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->ptw_excavation_permit->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => __('ptw.excavation_deleted')], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => __('ptw.please_try_later')], 406);
        }
    }

    public function View_Excavation(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $currentDateTime = Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');
            $precaution_status_drop = PRE_STATUS;
            $Permit_Permission = INCPERM;
            $user_id = Auth::id();
            $user = Auth::user();
            $user_type = $user->designation_id;
            $username = getUsername($user_id);
            $Designation = getUserdesignation($user_type);
            // $getprecautiondatas  = $this->ptw_lwt_mas->select('*')->where('required_status', '1')->get();
            $ptw_hira  = $this->ptw_hira->select('*')->where('hira_status', '1')->where('permit', '6')->where('approve_status', '1')->get();
            $ptw_excavation_main = $this->ptw_excavation_permit->find($id);
            $items = $this->ptw_excavation_Item->where('fk_ptw_id', $id)->get()->keyBy('fk_precaution_id');
            $ptw_excavation_evidences = $this->ptw_excavation_img->where('fk_ptw_id', $id)->get()->groupBy('fk_img_precaution_id');
            $ptw_excavation_img_work = $this->ptw_excavation_img_oth->where('fk_ptw_id', $id)->where('ptw_pre_file_type', '2')->first();
            $ptw_excavation_img_oth = $this->ptw_excavation_img_oth->where('fk_ptw_id', $id)->where('ptw_pre_file_type', '1')->get();
            $selectedEmployee = explode(',', $ptw_excavation_main->ptw_approved_by);
            $selectedHiraIds = collect(explode(',', $ptw_excavation_main->ptw_hira))->filter()->map(fn($id) => (int)$id);
            $selectedEquipment = explode(',', $ptw_excavation_main->equip_ids);
            $selectedHazards   = explode(',', $ptw_excavation_main->probable_hazards);
            $ptw_ewp_cat_mas  = $this->ptw_ewp_cat_mas->select('*')->where('category_status', '1')->get();
            $ptw_ewp_check_mas  = $this->ptw_ewp_check_mas->select('*')->where('required_status', '1')->get();
            $reviewer_log = $this->ptw_excavation_app->where('fk_ptw_app_id', $id)->whereIn('approval_type_id', [1, 2])->get();
            $getreviewImage = $this->ptw_excavation_img_app->where('ptw_pre_file_type', 1)->get();
            $approver_log = $this->ptw_excavation_app->where('fk_ptw_app_id', $id)->whereIn('approval_type_id', [3, 4])->get();
            $getapproverImage = $this->ptw_excavation_img_app->where('ptw_pre_file_type', 2)->get();
            $final_log = $this->ptw_excavation_app->where('fk_ptw_app_id', $id)->whereIn('approval_type_id', [5, 6])->get();
            $getfinalImage = $this->ptw_excavation_img_app->where('ptw_pre_file_type', 3)->get();
            $data = array(
                'user' => $user,
                'username' => $username,
                'currentDateTime' => $currentDateTime,
                'Designation' => $Designation,
                'user_id' => $user_id,
                'precaution_status_drop' => $precaution_status_drop,

                'ptw_excavation_main' => $ptw_excavation_main,
                'itemsByPrecaution'     => $items,
                'imagesByPrecaution'    => $ptw_excavation_evidences,
                'ptw_excavation_img_work' => $ptw_excavation_img_work,
                'ptw_excavation_img_oth' => $ptw_excavation_img_oth,
                'selectedEmployee' => $selectedEmployee,
                'selectedHiraIds' => $selectedHiraIds,
                'ptw_hira' => $ptw_hira,
                'Permit_Permission' => $Permit_Permission,
                'ptw_ewp_cat_mas' => $ptw_ewp_cat_mas,
                'ptw_ewp_check_mas' => $ptw_ewp_check_mas,
                // 'getprecautiondatas' => $getprecautiondatas,
                'selectedHazards' => $selectedHazards,
                'selectedEquipment' => $selectedEquipment,
                'reviewer_log' => $reviewer_log,
                'getreviewImage' => $getreviewImage,
                'approver_log' => $approver_log,
                'getapproverImage' => $getapproverImage,
                'final_log' => $final_log,
                'getfinalImage' => $getfinalImage,

            );
            return view('ptw.permit.excavation.view', $data);
        } catch (Exception $ex) {
            report($ex);
            dd($ex);
        }
    }

    public function Pdf(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $currentDateTime = Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');
            $precaution_status_drop = PRE_STATUS;
            $Permit_Permission = INCPERM;
            $user_id = Auth::id();
            $user = Auth::user();
            $user_type = $user->designation_id;
            $username = getUsername($user_id);
            $Designation = getUserdesignation($user_type);
            $ptw_ewp_cat_mas  = $this->ptw_ewp_cat_mas->select('*')->where('category_status', '1')->get();
            $ptw_ewp_check_mas  = $this->ptw_ewp_check_mas->select('*')->where('required_status', '1')->get();
            $ptw_hira  = $this->ptw_hira->select('*')->where('hira_status', '1')->where('permit', '6')->where('approve_status', '1')->get();
            $ptw_excavation_main = $this->ptw_excavation_permit->find($id);
            $items = $this->ptw_excavation_Item->where('fk_ptw_id', $id)->get()->keyBy('fk_precaution_id');
            $ptw_excavation_evidences = $this->ptw_excavation_img->where('fk_ptw_id', $id)->get()->groupBy('fk_img_precaution_id');
            $ptw_excavation_img_work = $this->ptw_excavation_img_oth->where('fk_ptw_id', $id)->where('ptw_pre_file_type', '2')->first();
            $ptw_excavation_img_oth = $this->ptw_excavation_img_oth->where('fk_ptw_id', $id)->where('ptw_pre_file_type', '1')->get();
            $selectedEmployee = explode(',', $ptw_excavation_main->ptw_approved_by);
            $selectedHiraIds = collect(explode(',', $ptw_excavation_main->ptw_hira))->filter()->map(fn($id) => (int)$id);
            $selectedEquipment = explode(',', $ptw_excavation_main->equip_ids);
            $selectedHazards   = explode(',', $ptw_excavation_main->probable_hazards);
            $reviewer_log = $this->ptw_excavation_app->where('fk_ptw_app_id', $id)->whereIn('approval_type_id', [1, 2])->get();
            $getreviewImage = $this->ptw_excavation_img_app->where('ptw_pre_file_type', 1)->get();
            $approver_log = $this->ptw_excavation_app->where('fk_ptw_app_id', $id)->whereIn('approval_type_id', [3, 4])->get();
            $getapproverImage = $this->ptw_excavation_img_app->where('ptw_pre_file_type', 2)->get();
            $final_log = $this->ptw_excavation_app->where('fk_ptw_app_id', $id)->whereIn('approval_type_id', [5, 6])->get();
            $getfinalImage = $this->ptw_excavation_img_app->where('ptw_pre_file_type', 3)->get();
            $data = array(
                'user' => $user,
                'username' => $username,
                'currentDateTime' => $currentDateTime,
                'Designation' => $Designation,
                'user_id' => $user_id,
                'precaution_status_drop' => $precaution_status_drop,
                'ptw_excavation_main' => $ptw_excavation_main,
                'itemsByPrecaution'     => $items,
                'imagesByPrecaution'    => $ptw_excavation_evidences,
                'ptw_excavation_img_work' => $ptw_excavation_img_work,
                'ptw_excavation_img_oth' => $ptw_excavation_img_oth,
                'selectedEmployee' => $selectedEmployee,
                'selectedHiraIds' => $selectedHiraIds,
                'ptw_hira' => $ptw_hira,
                'Permit_Permission' => $Permit_Permission,
                'ptw_ewp_cat_mas' => $ptw_ewp_cat_mas,
                'selectedHazards' => $selectedHazards,
                'selectedEquipment' => $selectedEquipment,
                'ptw_ewp_check_mas' => $ptw_ewp_check_mas,
                'reviewer_log' => $reviewer_log,
                'getreviewImage' => $getreviewImage,
                'approver_log' => $approver_log,
                'getapproverImage' => $getapproverImage,
                'final_log' => $final_log,
                'getfinalImage' => $getfinalImage,
                'pagetitle' => __('ptw.ptw_excavation_pdf')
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
            $view = view('ptw.permit.excavation.action_pdf', $data);
            $html = $view->render();
            $mpdf->autoScriptToLang = true;
            $mpdf->autoLangToFont = true;
            $mpdf->WriteHTML($html);
            $filename = __('ptw.ptw_excavation_pdf') . '.pdf';
            $mpdf->Output($filename, 'I');
        } catch (Exception $ex) {
            report($ex);
            dd($ex);
        }
    }

    public function permit_review_approval(Request $request)
    {
        try {
            $ptw_id = $request->input('ptw_id');
            try {
                $user_id = Auth::id();
                $user = Auth::user();
                $user_des = $user->designation_id;
                $approve = $request->input('approve');
                $reject  = $request->input('reject');
                $ptw_excavation_permit = $this->ptw_excavation_permit->find($ptw_id);
                $details = [
                    'ptw_id' => $ptw_excavation_permit->id,
                    'ptw_unique_id' => $ptw_excavation_permit->ptw_unique_id,
                    'ptw_report_datetime' => $ptw_excavation_permit->ptw_report_datetime,
                    'ptw_reporter_id' => $ptw_excavation_permit->ptw_reporter_id,
                    'ptw_reporter_desg_id' => $ptw_excavation_permit->ptw_reporter_desg_id,
                    'ptw_date' => $ptw_excavation_permit->ptw_date,
                    'ptw_comp_id' => $ptw_excavation_permit->ptw_comp_id,
                    'ptw_loc_id' => $ptw_excavation_permit->ptw_loc_id,
                    'ptw_unit_id' => $ptw_excavation_permit->ptw_unit_id,
                    'ptw_dept_id' => $ptw_excavation_permit->ptw_dept_id,
                    'ptw_project_id' => $ptw_excavation_permit->ptw_project_id,
                    'ptw_approved_by' => $ptw_excavation_permit->ptw_approved_by,
                    'ptw_valid_to' => $ptw_excavation_permit->ptw_valid_to,
                    'ptw_valid_from' => $ptw_excavation_permit->ptw_valid_from,
                    'ptw_app_status' => $ptw_excavation_permit->ptw_app_status,
                ];

                if ($approve === "Approve") {
                    $useeApprove = [
                        'ptw_app_status'              => 4,
                        'ptw_hsse_es_id'              => $user_id,
                        'ptw_hsse_es_type_id'         => $user->user_type,
                        'ptw_hsse_es_appr_rej_desc'   => $request->reviewer_reason,
                        'ptw_review_datetime'         => date('Y-m-d H:i:s'),
                        'updated_by'                  => Auth::id()
                    ];
                    $useeApproveNew = [
                        'fk_ptw_app_id'               => $ptw_id,
                        'approval_type_id'            => 1, // APPROVE
                        'fk_assigner_login_id'        => $ptw_excavation_permit->ptw_reporter_id,
                        'fk_assigner_role_id'         => $ptw_excavation_permit->ptw_reporter_type_id,
                        'fk_assigner_des_id'          => $ptw_excavation_permit->ptw_reporter_desg_id,
                        'assigner_desc'               => $ptw_excavation_permit->ptw_desc,
                        'approver_login_id'           => $user_id,
                        'approver_role_id'            => $user->user_type,
                        'approver_des_id'             => $user_des,
                        'fk_approver_app_desc'        => $request->reviewer_reason,
                        'approver_report_dt'          => date('Y-m-d H:i:s'),
                        'created_by'                  => Auth::id()
                    ];
                    $details['ptw_status'] = 1;
                    $details['reviewer_id'] = $user_id;
                    $reporter = (array) $ptw_excavation_permit->ptw_reporter_id;
                    $emplist  = is_array($ptw_excavation_permit->ptw_approved_by)
                        ? $ptw_excavation_permit->ptw_approved_by
                        : explode(',', $ptw_excavation_permit->ptw_approved_by); // convert string to array if CSV
                    $assignedUsers = array_unique(array_merge($reporter, $emplist));
                    $officer_email = getUseremail($assignedUsers);
                    if (!is_array($officer_email)) {
                        $officer_email = explode(',', $officer_email);
                    }
                    $officer_email = array_unique(array_map('trim', $officer_email));
                    Mail::to($officer_email)->queue(
                        new ExcavationReviewerApp($details)
                    );
                    $notfid = $details['ptw_id'];
                    $message = __('ptw.excavation_reviewer_approved');
                    $img = asset('assets/images/notifcation.png');
                    $notificationData = array(
                        'notification_type' => 1,
                        'module_type' => 13,
                        'notification_message' => $message,
                        'mobile_notification' => json_encode(value: array(
                            'title' => $message,
                            'message' => __('ptw.excavation_reviewer_approved_by', [
                                'user' => getUsername($details['reviewer_id']),
                                'date' => displaydateformat($details['ptw_date']),
                                'datetime' => Displaydatetimeformat(date('Y-m-d H:i:s')),
                            ]),
                            'icon' => $img,
                            'module' => 1,
                            'style' => 'font-size: 1rem;'
                        )),
                        'web_link' => admin_url('ptw/excavation/view/' . encryptId($notfid)),
                        'assigned_user' => implode(',', $assignedUsers),
                        'created_by' => Auth::id(),
                    );
                    notificationSave($notificationData);
                } elseif ($reject === "Reject") {
                    $useeApprove = [
                        'ptw_app_status'              => 5,
                        'ptw_hsse_es_id'              => $user_id,
                        'ptw_hsse_es_type_id'         => $user->user_type,
                        'ptw_hsse_es_appr_rej_desc'   => $request->reviewer_reason,
                        'ptw_review_datetime'         => date('Y-m-d H:i:s'),
                        'updated_by'                  => Auth::id(),
                    ];
                    $useeApproveNew = [
                        'fk_ptw_app_id'               => $ptw_id,
                        'approval_type_id'            => 2, // REJECT
                        'fk_assigner_login_id'        => $ptw_excavation_permit->ptw_reporter_id,
                        'fk_assigner_role_id'         => $ptw_excavation_permit->ptw_reporter_type_id,
                        'fk_assigner_des_id'          => $ptw_excavation_permit->ptw_reporter_desg_id,
                        'assigner_desc'               => $ptw_excavation_permit->ptw_desc,
                        'approver_login_id'           => $user_id,
                        'approver_role_id'            => $user->user_type,
                        'approver_des_id'             => $user_des,
                        'fk_approver_app_desc'        => $request->reviewer_reason,
                        'approver_report_dt'          => date('Y-m-d H:i:s'),
                        'created_by'                  => Auth::id()
                    ];
                    $details['ptw_status'] = 2;
                    $details['reviewer_id'] = $user_id;
                    $reporter = (array) $ptw_excavation_permit->ptw_reporter_id;
                    $assignedUsers = array_unique(array_merge($reporter));
                    $officer_email = getUseremail($assignedUsers);
                    if (!is_array($officer_email)) {
                        $officer_email = explode(',', $officer_email);
                    }
                    $officer_email = array_unique(array_map('trim', $officer_email));
                    Mail::to($officer_email)->queue(
                        new ExcavationReviewerApp($details)
                    );
                    $notfid = $details['ptw_id'];
                    $message = __('ptw.excavation_reviewer_rejected');
                    $img = asset('assets/images/notifcation.png');
                    $notificationData = array(
                        'notification_type' => 1,
                        'module_type' => 13,
                        'notification_message' => $message,
                        'mobile_notification' => json_encode(value: array(
                            'title' => $message,
                            'message' => __('ptw.excavation_reviewer_rejected_by', [
                                'user' => getUsername($details['reviewer_id']),
                                'date' => displaydateformat($details['ptw_date']),
                                'datetime' => Displaydatetimeformat(date('Y-m-d H:i:s')),
                            ]),
                            'icon' => $img,
                            'module' => 1,
                            'style' => 'font-size: 1rem;'
                        )),
                        'web_link' => admin_url('ptw/excavation/view/' . encryptId($notfid)),
                        'assigned_user' => implode(',', $assignedUsers),
                        'created_by' => Auth::id(),
                    );
                    notificationSave($notificationData);
                }
                $this->ptw_excavation_permit->where('id', $ptw_id)->update($useeApprove);
                $app_data = $this->ptw_excavation_app->create($useeApproveNew);
                $this->ptw_excavation_img_app->storeRevAppDoc($app_data->ptw_app_auto_id, $ptw_id, $ptw_excavation_permit->ptw_reporter_id);
                Session::flash('success', __('ptw.permit_updated'));
            } catch (Exception $ex) {
                dd($ex);
                report($ex);
                Session::flash('error', __('ptw.something_went_wrong'));
            }
            return redirect(admin_url('ptw/excavation_work_permit_list'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', __('ptw.something_went_wrong'));
            return redirect(admin_url('ptw/excavation_work_permit_list'));
        }
    }

    public function permit_approver_approval(Request $request)
    {
        try {
            $ptw_id = $request->input('ptw_id');
            try {
                $user_id = Auth::id();
                $user = Auth::user();
                $user_des = $user->designation_id;
                $approve = $request->input('approve');
                $reject  = $request->input('reject');
                $ptw_excavation_permit = $this->ptw_excavation_permit->find($ptw_id);
                $details = [
                    'ptw_id' => $ptw_excavation_permit->id,
                    'ptw_unique_id' => $ptw_excavation_permit->ptw_unique_id,
                    'ptw_report_datetime' => $ptw_excavation_permit->ptw_report_datetime,
                    'ptw_reporter_id' => $ptw_excavation_permit->ptw_reporter_id,
                    'ptw_reporter_desg_id' => $ptw_excavation_permit->ptw_reporter_desg_id,
                    'ptw_date' => $ptw_excavation_permit->ptw_date,
                    'ptw_comp_id' => $ptw_excavation_permit->ptw_comp_id,
                    'ptw_loc_id' => $ptw_excavation_permit->ptw_loc_id,
                    'ptw_unit_id' => $ptw_excavation_permit->ptw_unit_id,
                    'ptw_dept_id' => $ptw_excavation_permit->ptw_dept_id,
                    'ptw_project_id' => $ptw_excavation_permit->ptw_project_id,
                    'ptw_approved_by' => $ptw_excavation_permit->ptw_approved_by,
                    'ptw_valid_to' => $ptw_excavation_permit->ptw_valid_to,
                    'ptw_valid_from' => $ptw_excavation_permit->ptw_valid_from,
                    'ptw_app_status' => $ptw_excavation_permit->ptw_app_status,
                ];
                if ($approve === "Approve") {
                    $useeApprove = [
                        'ptw_app_status'              => 6,
                        'ptw_hsse_id'              => $user_id,
                        'ptw_hsse_type_id'         => $user->user_type,
                        'ptw_hsse_appr_rej_desc'   => $request->approver_reason,
                        'ptw_approve_datetime'         => date('Y-m-d H:i:s'),
                        'updated_by'                  => Auth::id()
                    ];
                    $useeApproveNew = [
                        'fk_ptw_app_id'               => $ptw_id,
                        'approval_type_id'            => 3, // APPROVE
                        'fk_assigner_login_id'        => $ptw_excavation_permit->ptw_reporter_id,
                        'fk_assigner_role_id'         => $ptw_excavation_permit->ptw_reporter_type_id,
                        'fk_assigner_des_id'          => $ptw_excavation_permit->ptw_reporter_desg_id,
                        'assigner_desc'               => $ptw_excavation_permit->ptw_desc,
                        'approver_login_id'           => $user_id,
                        'approver_role_id'            => $user->user_type,
                        'approver_des_id'             => $user_des,
                        'fk_approver_app_desc'        => $request->approver_reason,
                        'approver_report_dt'          => date('Y-m-d H:i:s'),
                        'created_by'                  => Auth::id()
                    ];
                    $details['ptw_status'] = 3;
                    $details['approver_id'] = $user_id;
                    $reporter = (array) $ptw_excavation_permit->ptw_reporter_id;
                    $Permit_Permission = INCPERM;
                    $reviewerIds = getReviewersId($Permit_Permission['reviewer']);
                    $assignedUsers = array_unique(array_merge($reporter, $reviewerIds));
                    $officer_email = getUseremail($assignedUsers);
                    if (!is_array($officer_email)) {
                        $officer_email = explode(',', $officer_email);
                    }
                    $officer_email = array_unique(array_map('trim', $officer_email));
                    Mail::to($officer_email)->queue(
                        new ExcavationApproverApp($details)
                    );
                    $notfid = $details['ptw_id'];
                    $message = __('ptw.excavation_approver_approved');
                    $img = asset('assets/images/notifcation.png');
                    $notificationData = array(
                        'notification_type' => 1,
                        'module_type' => 13,
                        'notification_message' => $message,
                        'mobile_notification' => json_encode(value: array(
                            'title' => $message,
                            'message' => __('ptw.excavation_approver_approved_by', [
                                'user' => getUsername($details['approver_id']),
                                'date' => displaydateformat($details['ptw_date']),
                                'datetime' => Displaydatetimeformat(date('Y-m-d H:i:s')),
                            ]),
                            'icon' => $img,
                            'module' => 1,
                            'style' => 'font-size: 1rem;'
                        )),
                        'web_link' => admin_url('ptw/excavation/view/' . encryptId($notfid)),
                        'assigned_user' => implode(',', $assignedUsers),
                        'created_by' => Auth::id(),
                    );
                    notificationSave($notificationData);
                } elseif ($reject === "Reject") {
                    $useeApprove = [
                        'ptw_app_status'              => 7,
                        'ptw_hsse_id'              => $user_id,
                        'ptw_hsse_type_id'         => $user->user_type,
                        'ptw_hsse_appr_rej_desc'   => $request->approver_reason,
                        'ptw_approve_datetime'         => date('Y-m-d H:i:s'),
                        'updated_by'                  => Auth::id(),
                    ];
                    $useeApproveNew = [
                        'fk_ptw_app_id'               => $ptw_id,
                        'approval_type_id'            => 4, // REJECT
                        'fk_assigner_login_id'        => $ptw_excavation_permit->ptw_reporter_id,
                        'fk_assigner_role_id'         => $ptw_excavation_permit->ptw_reporter_type_id,
                        'fk_assigner_des_id'          => $ptw_excavation_permit->ptw_reporter_desg_id,
                        'assigner_desc'               => $ptw_excavation_permit->ptw_desc,
                        'approver_login_id'           => $user_id,
                        'approver_role_id'            => $user->user_type,
                        'approver_des_id'             => $user_des,
                        'fk_approver_app_desc'        => $request->approver_reason,
                        'approver_report_dt'          => date('Y-m-d H:i:s'),
                        'created_by'                  => Auth::id()
                    ];
                    $details['ptw_status'] = 4;
                    $details['approver_id'] = $user_id;
                    $reporter = (array) $ptw_excavation_permit->ptw_reporter_id;
                    $Permit_Permission = INCPERM;
                    $reviewerIds = getReviewersId($Permit_Permission['reviewer']);
                    $assignedUsers = array_unique(array_merge($reporter, $reviewerIds));
                    $officer_email = getUseremail($assignedUsers);
                    if (!is_array($officer_email)) {
                        $officer_email = explode(',', $officer_email);
                    }
                    $officer_email = array_unique(array_map('trim', $officer_email));
                    Mail::to($officer_email)->queue(
                        new ExcavationApproverApp($details)
                    );
                    $notfid = $details['ptw_id'];
                    $message = __('ptw.excavation_approver_rejected');
                    $img = asset('assets/images/notifcation.png');
                    $notificationData = array(
                        'notification_type' => 1,
                        'module_type' => 13,
                        'notification_message' => $message,
                        'mobile_notification' => json_encode(value: array(
                            'title' => $message,
                            'message' => __('ptw.excavation_approver_rejected_by', [
                                'user' => getUsername($details['approver_id']),
                                'date' => displaydateformat($details['ptw_date']),
                                'datetime' => Displaydatetimeformat(date('Y-m-d H:i:s')),
                            ]),
                            'icon' => $img,
                            'module' => 1,
                            'style' => 'font-size: 1rem;'
                        )),
                        'web_link' => admin_url('ptw/excavation/view/' . encryptId($notfid)),
                        'assigned_user' => implode(',', $assignedUsers),
                        'created_by' => Auth::id(),
                    );
                    notificationSave($notificationData);
                }
                $this->ptw_excavation_permit->where('id', $ptw_id)->update($useeApprove);
                $app_data = $this->ptw_excavation_app->create($useeApproveNew);
                $this->ptw_excavation_img_app->storeAppDoc($app_data->ptw_app_auto_id, $ptw_id, $ptw_excavation_permit->ptw_reporter_id);
                Session::flash('success', __('ptw.permit_updated'));
            } catch (Exception $ex) {
                dd($ex);
                report($ex);
                Session::flash('error', __('ptw.something_went_wrong'));
            }
            return redirect(admin_url('ptw/excavation_work_permit_list'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', __('ptw.something_went_wrong'));
            return redirect(admin_url('ptw/excavation_work_permit_list'));
        }
    }

    public function permit_final_approval(Request $request)
    {
        try {
            $ptw_id = $request->input('ptw_id');
            try {
                $user_id = Auth::id();
                $user = Auth::user();
                $user_des = $user->designation_id;
                $approve = $request->input('approve');
                $reject  = $request->input('reject');
                $ptw_excavation_permit = $this->ptw_excavation_permit->find($ptw_id);
                $details = [
                    'ptw_id' => $ptw_excavation_permit->id,
                    'ptw_unique_id' => $ptw_excavation_permit->ptw_unique_id,
                    'ptw_report_datetime' => $ptw_excavation_permit->ptw_report_datetime,
                    'ptw_reporter_id' => $ptw_excavation_permit->ptw_reporter_id,
                    'ptw_reporter_desg_id' => $ptw_excavation_permit->ptw_reporter_desg_id,
                    'ptw_date' => $ptw_excavation_permit->ptw_date,
                    'ptw_comp_id' => $ptw_excavation_permit->ptw_comp_id,
                    'ptw_loc_id' => $ptw_excavation_permit->ptw_loc_id,
                    'ptw_unit_id' => $ptw_excavation_permit->ptw_unit_id,
                    'ptw_dept_id' => $ptw_excavation_permit->ptw_dept_id,
                    'ptw_project_id' => $ptw_excavation_permit->ptw_project_id,
                    'ptw_approved_by' => $ptw_excavation_permit->ptw_approved_by,
                    'ptw_valid_to' => $ptw_excavation_permit->ptw_valid_to,
                    'ptw_valid_from' => $ptw_excavation_permit->ptw_valid_from,
                    'ptw_app_status' => $ptw_excavation_permit->ptw_app_status,
                ];
                if ($approve === "Close Permit") {
                    $useeApprove = [
                        'ptw_app_status'              => 3,
                        'ptw_hsse_fin_id'              => $user_id,
                        'ptw_hsse_fin_type_id'         => $user->user_type,
                        'ptw_hsse_fin_appr_rej_desc'   => $request->closer_reason,
                        'updated_by'                  => Auth::id()
                    ];
                    $useeApproveNew = [
                        'fk_ptw_app_id'               => $ptw_id,
                        'approval_type_id'            => 5, // Close
                        'fk_assigner_login_id'        => $ptw_excavation_permit->ptw_reporter_id,
                        'fk_assigner_role_id'         => $ptw_excavation_permit->ptw_reporter_type_id,
                        'fk_assigner_des_id'          => $ptw_excavation_permit->ptw_reporter_desg_id,
                        'assigner_desc'               => $ptw_excavation_permit->ptw_desc,
                        'approver_login_id'           => $user_id,
                        'approver_role_id'            => $user->user_type,
                        'approver_des_id'             => $user_des,
                        'fk_approver_app_desc'        => $request->closer_reason,
                        'approver_report_dt'          => date('Y-m-d H:i:s'),
                        'created_by'                  => Auth::id()
                    ];
                    $details['ptw_status'] = 5;
                    $details['approver_id'] = $user_id;
                    $reporter = (array) $ptw_excavation_permit->ptw_reporter_id;
                    $Permit_Permission = INCPERM;
                    $reviewerIds = getReviewersId($Permit_Permission['reviewer']);
                    $emplist  = is_array($ptw_excavation_permit->ptw_approved_by)
                        ? $ptw_excavation_permit->ptw_approved_by
                        : explode(',', $ptw_excavation_permit->ptw_approved_by);
                    $assignedUsers = array_unique(array_merge($reporter, $reviewerIds, $emplist));
                    $officer_email = getUseremail($assignedUsers);
                    if (!is_array($officer_email)) {
                        $officer_email = explode(',', $officer_email);
                    }
                    $officer_email = array_unique(array_map('trim', $officer_email));
                    Mail::to($officer_email)->queue(
                        new ExcavationFinalApp($details)
                    );
                    $notfid = $details['ptw_id'];
                    $message = __('ptw.excavation_final_closed');
                    $img = asset('assets/images/notifcation.png');
                    $notificationData = array(
                        'notification_type' => 1,
                        'module_type' => 13,
                        'notification_message' => $message,
                        'mobile_notification' => json_encode(value: array(
                            'title' => $message,
                            'message' => __('ptw.excavation_closed_by', [
                                'user' => getUsername(Auth::id()),
                                'date' => displaydateformat($details['ptw_date']),
                                'datetime' => Displaydatetimeformat(date('Y-m-d H:i:s')),
                            ]),
                            'icon' => $img,
                            'module' => 1,
                            'style' => 'font-size: 1rem;'
                        )),
                        'web_link' => admin_url('ptw/excavation/view/' . encryptId($notfid)),
                        'assigned_user' => implode(',', $assignedUsers),
                        'created_by' => Auth::id(),
                    );
                    notificationSave($notificationData);
                } elseif ($reject === "Stop Permit") {
                    $useeApprove = [
                        'ptw_app_status'              => 2,
                        'ptw_hsse_id'              => $user_id,
                        'ptw_hsse_type_id'         => $user->user_type,
                        'ptw_hsse_appr_rej_desc'   => $request->closer_reason,
                        'ptw_approve_datetime'         => date('Y-m-d H:i:s'),
                        'updated_by'                  => Auth::id(),
                    ];
                    $useeApproveNew = [
                        'fk_ptw_app_id'               => $ptw_id,
                        'approval_type_id'            => 6, // Stop
                        'fk_assigner_login_id'        => $ptw_excavation_permit->ptw_reporter_id,
                        'fk_assigner_role_id'         => $ptw_excavation_permit->ptw_reporter_type_id,
                        'fk_assigner_des_id'          => $ptw_excavation_permit->ptw_reporter_desg_id,
                        'assigner_desc'               => $ptw_excavation_permit->ptw_desc,
                        'approver_login_id'           => $user_id,
                        'approver_role_id'            => $user->user_type,
                        'approver_des_id'             => $user_des,
                        'fk_approver_app_desc'        => $request->closer_reason,
                        'approver_report_dt'          => date('Y-m-d H:i:s'),
                        'created_by'                  => Auth::id()
                    ];
                    $details['ptw_status'] = 6;
                    $details['approver_id'] = $user_id;
                    $reporter = (array) $ptw_excavation_permit->ptw_reporter_id;
                    $Permit_Permission = INCPERM;
                    $reviewerIds = getReviewersId($Permit_Permission['reviewer']);
                    $emplist  = is_array($ptw_excavation_permit->ptw_approved_by)
                        ? $ptw_excavation_permit->ptw_approved_by
                        : explode(',', $ptw_excavation_permit->ptw_approved_by);
                    $assignedUsers = array_unique(array_merge($reporter, $reviewerIds, $emplist));
                    $officer_email = getUseremail($assignedUsers);
                    if (!is_array($officer_email)) {
                        $officer_email = explode(',', $officer_email);
                    }
                    $officer_email = array_unique(array_map('trim', $officer_email));
                    Mail::to($officer_email)->queue(
                        new ExcavationFinalApp($details)
                    );
                    $notfid = $details['ptw_id'];
                    $message = __('ptw.excavation_final_stopped');
                    $img = asset('assets/images/notifcation.png');
                    $notificationData = array(
                        'notification_type' => 1,
                        'module_type' => 13,
                        'notification_message' => $message,
                        'mobile_notification' => json_encode(value: array(
                            'title' => $message,
                            'message' => __('ptw.excavation_stopped_by', [
                                'user' => getUsername(Auth::id()),
                                'date' => displaydateformat($details['ptw_date']),
                                'datetime' => Displaydatetimeformat(date('Y-m-d H:i:s')),
                            ]),
                            'icon' => $img,
                            'module' => 1,
                            'style' => 'font-size: 1rem;'
                        )),
                        'web_link' => admin_url('ptw/excavation/view/' . encryptId($notfid)),
                        'assigned_user' => implode(',', $assignedUsers),
                        'created_by' => Auth::id(),
                    );
                    notificationSave($notificationData);
                }
                $this->ptw_excavation_permit->where('id', $ptw_id)->update($useeApprove);
                $app_data = $this->ptw_excavation_app->create($useeApproveNew);
                $this->ptw_excavation_img_app->storeFinalDoc($app_data->ptw_app_auto_id, $ptw_id, $ptw_excavation_permit->ptw_reporter_id);
                Session::flash('success', __('ptw.permit_updated'));
            } catch (Exception $ex) {
                dd($ex);
                report($ex);
                Session::flash('error', __('ptw.something_went_wrong'));
            }
            return redirect(admin_url('ptw/excavation_work_permit_list'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', __('ptw.something_went_wrong'));
            return redirect(admin_url('ptw/excavation_work_permit_list'));
        }
    }

    public function ExportExcel(Request $request)
    {
        try {
            $allData = $this->ptw_excavation_permit->exportdata();
            $PTW_STATUS = PTW_STATUS;
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('ptw.no_data_found'));
            }
            $header = [
                __("common.sno"),
                __('ptw.col_permit_id'),
                __('ptw.col_project'),
                __('ptw.col_applied_by'),
                __('ptw.col_applied_date_time'),
                __('ptw.col_reviewed_by'),
                __('ptw.col_reviewed_date_time'),
                __('ptw.col_approved_by'),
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
                $export[] =  $data->ptw_unique_id;
                $export[] =  $data->project_name;
                $export[] =  $data->applied_by;
                $export[] =  $data->ptw_report_datetime;
                $export[] =  $data->reviewed_by;
                $export[] =  $data->ptw_review_datetime;
                $export[] =  $data->approved_by;
                $export[] =  Displaydatetimeformat($data->ptw_approve_datetime);
                $export[] =  strip_tags($PTW_STATUS[$data->ptw_app_status]);
                if (app()->getLocale() == 'ar') {
                    $export = array_reverse($export);
                }
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload(__('ptw.excavation_permit_list') . '.xlsx')
                ->addHeader($header)
                ->addRows(
                    $exportData
                );
        } catch (Exception $ex) {
            report($ex);
        }
    }

    public function ExportPdf(Request $request)
    {
        try {
            $allData = $this->ptw_excavation_permit->exportdata();
            $PTW_STATUS = PTW_STATUS;
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('ptw.no_data_found'));
            }
            $header = [
                __("common.sno"),
                __('ptw.col_permit_id'),
                __('ptw.col_project'),
                __('ptw.col_applied_by'),
                __('ptw.col_applied_date_time'),
                __('ptw.col_reviewed_by'),
                __('ptw.col_reviewed_date_time'),
                __('ptw.col_approved_by'),
                __('ptw.col_approved_date_time'),
                __('common.status'),
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'PTW_STATUS' => $PTW_STATUS,
                'pagetitle' => __('ptw.excavation_permit_list'),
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
            $view = view('ptw.permit.excavation.pdf', $data);
            $html = $view->render();
            $mpdf->autoScriptToLang = true;
            $mpdf->autoLangToFont = true;
            $mpdf->WriteHTML($html);
            $filename = __('ptw.excavation_permit_list') . '.pdf';
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
        }
    }
}
