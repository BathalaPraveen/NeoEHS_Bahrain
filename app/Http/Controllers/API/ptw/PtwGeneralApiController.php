<?php

namespace App\Http\Controllers\API\ptw;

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
use App\Models\Ptw\Masters\PTW_GWP_Model;
use App\Models\Ptw\Permit\Ptw_Item_Modal;
use Illuminate\Support\Facades\Validator;
use Spatie\SimpleExcel\SimpleExcelWriter;
use App\Models\Ptw\Masters\Ptw_Hira_Modal;
use App\Models\Ptw\Permit\Ptw_Gen_App_Log;
use App\Models\Ptw\Permit\Ptw_Gen_Img_App;
use App\Models\Ptw\Permit\Ptw_Gen_Image_Oth;
use App\Models\Ptw\Permit\Ptw_General_Permit;

use App\Models\Ptw\Permit\Ptw_Gen_ImageUpload;
use App\Models\Admin\EmployeeManagement\Employee;
use App\Mail\PTW\general\GeneralStoreAndUpdateEmail;
use App\Mail\PTW\general\GeneralReviewerApp;
use App\Mail\PTW\general\GeneralApproverApp;
use App\Mail\PTW\general\GeneralFinalApp;



class PtwGeneralApiController extends Controller
{
    private $ptw_general_permit;
    private $ptw_Item;
    private $ptw_gen_img;
    private $ptw_gen_img_app;
    private $ptw_gen_img_oth;
    private $ptw_gen_app;
    private $location;
    private $unit;
    private $department;
    private $company;
    private $employee;
    private $Project;
    private $ptw_gwp_mas;
    private $ptw_hira;


    public function __construct()
    {
        $this->unit = new Unit();
        $this->department = new Department();
        $this->location = new Location();
        $this->employee = new Employee();
        $this->company = new Company();
        $this->ptw_general_permit = new Ptw_General_Permit();
        $this->ptw_gen_img = new Ptw_Gen_ImageUpload();
        $this->ptw_gen_app = new Ptw_Gen_App_Log();
        $this->ptw_Item = new Ptw_Item_Modal();
        $this->Project = new Project();
        $this->ptw_gwp_mas = new PTW_GWP_Model();
        $this->ptw_gen_img_oth = new Ptw_Gen_Image_Oth();
        $this->ptw_hira = new Ptw_Hira_Modal();
        $this->ptw_gen_img_app = new Ptw_Gen_Img_App();
    }
    public function index(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $user = Auth::user();
                    $data = $this->ptw_general_permit->list();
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
                                $btn .= '<a href="' . admin_url('ptw/general/edit/' . encryptId($row->id)) . '?action=edit" title="Edit"><i class="fa-solid fa-pen-to-square text-info"></i></a>';
                            }

                            if (CheckUserPermission('view')) {
                                $btn .= ' <a href="' . admin_url('ptw/general/view/' . encryptId($row->id)) . '" class="" title="View">
                                <i class="fa-solid fa-eye"></i>
                                </a>';
                            }

                            $btn .= '<a href="' . admin_url('ptw/general/pdf/' . encryptId($row->id)) . '" title="PDF"><i class="fas fa-file-pdf text-info"></i> ';

                            if (CheckUserPermission('delete') && ($user_type == ROLE_SUPERADMIN || $user_type == ROLE_ADMIN)) {
                                $btn .= '<a href="javascript:void(0);"  data-id="' . encryptId($row->id) .  '" class="recordDelete1" title="Delete"><i class="fa-solid fa-trash text-danger" ></i></i></a> ';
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
                    return response()->json(['status' => 'error', 'msg' => 'Please try after some time'], 406);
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
                'delete_url' =>  admin_url('ptw/general/general_delete')

            );

            return view('ptw.permit.general.list', $data);
        }
    }
    public function Add_General()
    {
        try {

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

            $ptw_gwp_mas = $this->ptw_gwp_mas
                ->select('*')
                ->where('required_status', '1')
                ->get();

            $ptw_hira = $this->ptw_hira
                ->select('*')
                ->where('hira_status', '1')
                ->where('permit', '1')
                ->where('approve_status', '1')
                ->get();

            $currentDateTime = Carbon::now()
                ->setTimezone('Asia/Kolkata')
                ->format('Y-m-d H:i:s');

            $SHIFT_DROP = SHIFT_DROP;

            $precaution_status_drop = PRE_STATUS;

            $user_id = Auth::id();

            $user = Auth::user();

            $user_type = $user->designation_id;

            $username = getUsername($user_id);

            $Designation = getUserdesignation($user_type);

            $data = [
                'companyList' => $companyList,
                'unitList' => $unitList,
                'projectList' => $projectList,
                'ptw_gwp_mas' => $ptw_gwp_mas,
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
                'message' => 'PTW Add General Data',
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
                    'work_loc_doc.*'    => 'mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png|max:5120',

                ]);
            }

            $messages = [

                'cont_company.required'  => 'Company is required.',
                'cont_location.required' => 'Location is required.',
                'cont_unit.required'     => 'Unit is required.',
                'cont_dept.required'     => 'Department is required.',
                'project_id.required'    => 'Project is required.',
                'specific_area.required' => 'Specific area is required.',
                'approved_by.required'   => 'Approved By is required.',

                'ptw_date.required'      => 'Date of Permit is required.',
                'shift.required'         => 'Shift is required.',
                'fromtime.required'      => 'Valid From time is required.',
                'totime.required'        => 'Valid To time is required.',

                'work_loc_doc.required'  => 'Work Location Document is required.',
                'work_loc_doc.*.mimes'   => 'Allowed file types: PDF, DOC, DOCX, XLS, XLSX, JPG, JPEG, PNG.',
                'work_loc_doc.*.max'     => 'File size must be less than 5MB.',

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

            $ptw_id = $this->ptw_general_permit->store();

            $this->ptw_Item->store($ptw_id);

            $evidences =
                $this->ptw_gen_img->imag_store($ptw_id);

            $work_loc =
                $this->ptw_gen_img_oth
                ->storeWorkLocationDoc($ptw_id);

            $other_img =
                $this->ptw_gen_img_oth
                ->storeOtherAfterFix($ptw_id);

            $ptw_general_main =
                $this->ptw_general_permit
                ->find($ptw_id);

            $details = [

                'ptw_id' =>
                $ptw_general_main->id,

                'ptw_unique_id' =>
                $ptw_general_main->ptw_unique_id,

                'ptw_report_datetime' =>
                $ptw_general_main->ptw_report_datetime,

                'ptw_reporter_id' =>
                $ptw_general_main->ptw_reporter_id,

                'ptw_reporter_desg_id' =>
                $ptw_general_main->ptw_reporter_desg_id,

                'ptw_date' =>
                $ptw_general_main->ptw_date,

                'ptw_comp_id' =>
                $ptw_general_main->ptw_comp_id,

                'ptw_loc_id' =>
                $ptw_general_main->ptw_loc_id,

                'ptw_unit_id' =>
                $ptw_general_main->ptw_unit_id,

                'ptw_dept_id' =>
                $ptw_general_main->ptw_dept_id,

                'ptw_project_id' =>
                $ptw_general_main->ptw_project_id,

                'ptw_approved_by' =>
                $ptw_general_main->ptw_approved_by,

                'ptw_valid_to' =>
                $ptw_general_main->ptw_valid_to,

                'ptw_valid_from' =>
                $ptw_general_main->ptw_valid_from,

                'ptw_app_status' =>
                $ptw_general_main->ptw_app_status,

                'ptw_status' => 1,

            ];

            if ($details['ptw_app_status'] == 1) {

                $reporter =
                    (array) $ptw_general_main
                        ->ptw_reporter_id;

                $Permit_Permission = INCPERM;

                $reviewerIds =
                    getReviewersId(
                        $Permit_Permission['reviewer']
                    );

                $emplist =
                    is_array(
                        $ptw_general_main->ptw_approved_by
                    )
                    ? $ptw_general_main->ptw_approved_by
                    : explode(
                        ',',
                        $ptw_general_main->ptw_approved_by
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
                        explode(',', $officer_email);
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
                        new GeneralStoreAndUpdateEmail(
                            $details
                        )
                    );

                $notfid = $details['ptw_id'];

                $message =
                    'New General Permit has been created';

                $img =
                    asset(
                        'assets/images/notifcation.png'
                    );

                $notificationData = [

                    'notification_type' => 1,

                    'module_type' => 13,

                    'notification_message' =>
                    $message,

                    'mobile_notification' =>
                    json_encode([

                        'title' => $message,

                        'message' =>
                        getUsername(
                            $details['ptw_reporter_id']
                        ) .
                            ' has created a New General Permit',

                        'icon' => $img,

                        'module' => 1,

                        'style' => 'font-size: 1rem;'

                    ]),

                    'web_link' =>
                    admin_url(
                        'ptw/general/view/' .
                            encryptId($notfid)
                    ),

                    'assigned_user' =>
                    implode(',', $assignedUsers),

                    'created_by' =>
                    Auth::id(),

                ];

                notificationSave($notificationData);
            }

            DB::commit();

            return response()->json([

                'status' => true,

                'message' =>
                'Permit created successfully',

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
    public function Update(Request $request)
    {
        try {
            $actionType = $request->action_type; // 0 = Draft, 1 = Submit
            $rules = [
                // Operating Management Details (ALWAYS REQUIRED)
                'cont_company'   => 'required',
                'cont_location'  => 'required',
                'cont_unit'      => 'required',
                'cont_dept'      => 'required',
                'project_id'     => 'required',
                'specific_area'  => 'required',
                'approved_by'    => 'required|array',
            ];
            // ✅ EXTRA RULES ONLY FOR SUBMIT
            if ($actionType == 1) {
                $rules = array_merge($rules, [
                    'ptw_date'      => 'required|date',
                    'shift'         => 'required',
                    'fromtime'      => 'required',
                    'totime'        => 'required',
                    // Work Location Document (ONLY SUBMIT)
                ]);
            }
            $messages = [
                'cont_company.required'  => 'Company is required.',
                'cont_location.required' => 'Location is required.',
                'cont_unit.required'     => 'Unit is required.',
                'cont_dept.required'     => 'Department is required.',
                'project_id.required'    => 'Project is required.',
                'specific_area.required' => 'Specific area is required.',
                'approved_by.required'   => 'Approved By is required.',
                // Submit-only messages
                'ptw_date.required'      => 'Date of Permit is required.',
                'shift.required'         => 'Shift is required.',
                'fromtime.required'      => 'Valid From time is required.',
                'totime.required'        => 'Valid To time is required.',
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
                // dd($ptw_id);
                $this->ptw_general_permit->ptw_gen_update($ptw_id);
                $this->ptw_Item->updateItems($ptw_id);
                $this->ptw_gen_img->updateEvidence($ptw_id);
                $this->ptw_gen_img_oth->updateWorkLocationDoc($ptw_id);
                $this->ptw_gen_img_oth->updateOtherDocs($ptw_id);
                $ptw_general_permit = $this->ptw_general_permit->find($ptw_id);
                $details = [
                    'ptw_id' => $ptw_general_permit->id,
                    'ptw_unique_id' => $ptw_general_permit->ptw_unique_id,
                    'ptw_report_datetime' => $ptw_general_permit->ptw_report_datetime,
                    'ptw_reporter_id' => $ptw_general_permit->ptw_reporter_id,
                    'ptw_reporter_desg_id' => $ptw_general_permit->ptw_reporter_desg_id,
                    'ptw_date' => $ptw_general_permit->ptw_date,
                    'ptw_comp_id' => $ptw_general_permit->ptw_comp_id,
                    'ptw_loc_id' => $ptw_general_permit->ptw_loc_id,
                    'ptw_unit_id' => $ptw_general_permit->ptw_unit_id,
                    'ptw_dept_id' => $ptw_general_permit->ptw_dept_id,
                    'ptw_project_id' => $ptw_general_permit->ptw_project_id,
                    'ptw_approved_by' => $ptw_general_permit->ptw_approved_by,
                    'ptw_valid_to' => $ptw_general_permit->ptw_valid_to,
                    'ptw_valid_from' => $ptw_general_permit->ptw_valid_from,
                    'ptw_app_status' => $ptw_general_permit->ptw_app_status,
                    'ptw_status' => 2,
                ];
                if ($details['ptw_app_status'] == 1) {
                    $reporter = (array) $ptw_general_permit->ptw_reporter_id;
                    $Permit_Permission = INCPERM;
                    $reviewerIds = getReviewersId($Permit_Permission['reviewer']);
                    $emplist  = is_array($ptw_general_permit->ptw_approved_by)
                        ? $ptw_general_permit->ptw_approved_by
                        : explode(',', $ptw_general_permit->ptw_approved_by); // convert string to array if CSV
                    $assignedUsers = array_unique(array_merge($reporter, $emplist, $reviewerIds));
                    $officer_email = getMultiUseremail($assignedUsers);
                    if (!is_array($officer_email)) {
                        $officer_email = explode(',', $officer_email);
                    }
                    $officer_email = array_unique(array_map('trim', $officer_email));

                    Mail::to($officer_email)->queue(
                        new GeneralStoreAndUpdateEmail($details)
                    );
                    $notfid = $details['ptw_id'];
                    $message = 'General Permit has been Updated';
                    $img = asset('assets/images/notifcation.png');
                    $notificationData = array(
                        'notification_type' => 1,
                        'module_type' => 13,
                        'notification_message' => $message,
                        'mobile_notification' => json_encode(value: array(
                            'title' => $message,
                            'message' => (getUsername($details['ptw_reporter_id'])) . ' has update a General Permit and Date of Permit :  ' . displaydateformat($details['ptw_date']) . ' and Reported Date & Time' . Displaydatetimeformat($details['ptw_report_datetime']),
                            'icon' => $img,
                            'module' => 1,
                            'style' => 'font-size: 1rem;'
                        )),
                        'web_link' => admin_url('ptw/general/view/' . encryptId($notfid)),
                        'assigned_user' => implode(',', $assignedUsers),
                        'created_by' => Auth::id(),
                    );
                    notificationSave($notificationData);
                }
                Session::flash('success', 'Permit Updated successfully!');
            } catch (Exception $ex) {
                dd($ex);
                report($ex);
                Session::flash('error', 'Something went wrong, Please try after sometimes!');
            }
            return redirect(admin_url('ptw/general_work_permit_list'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', 'Something went wrong, Please try after sometimes!');
            return redirect(admin_url('ptw/general_work_permit_list'));
        }
    }

    public function Edit_General(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $companyList  = $this->company->select('id', 'company_name')->where('status', '1')->get();
            $unitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
            $projectList  = $this->Project->select('id', 'project_name')->where('status', '1')->get();
            $ptw_gwp_mas  = $this->ptw_gwp_mas->select('*')->where('required_status', '1')->get();
            $ptw_hira  = $this->ptw_hira->select('*')->where('hira_status', '1')->where('permit', '1')->where('approve_status', '1')->get();
            $currentDateTime = Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');
            $SHIFT_DROP = SHIFT_DROP;
            $precaution_status_drop = PRE_STATUS;
            $user_id = Auth::id();
            $user = Auth::user();
            $user_type = $user->designation_id;
            $username = getUsername($user_id);
            $Designation = getUserdesignation($user_type);

            $ptw_general_main = $this->ptw_general_permit->find($id);
            $items = $this->ptw_Item->where('fk_ptw_id', $id)->get()->keyBy('fk_precaution_id');
            $ptw_gen_evidences = $this->ptw_gen_img->where('fk_ptw_id', $id)->get()->groupBy('fk_img_precaution_id');
            $ptw_gen_img_work = $this->ptw_gen_img_oth->where('fk_ptw_id', $id)->where('ptw_pre_file_type', '2')->first();
            $ptw_gen_img_oth = $this->ptw_gen_img_oth->where('fk_ptw_id', $id)->where('ptw_pre_file_type', '1')->get();
            $selectedEmployee = explode(',', $ptw_general_main->ptw_approved_by);
            // dd($ptw_general_main->ptw_hira);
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
                'ptw_gwp_mas' => $ptw_gwp_mas,
                'ptw_hira' => $ptw_hira,

                'ptw_general_main' => $ptw_general_main,
                'itemsByPrecaution'     => $items,
                'imagesByPrecaution'    => $ptw_gen_evidences,
                'ptw_gen_img_work' => $ptw_gen_img_work,
                'ptw_gen_img_oth' => $ptw_gen_img_oth,
                'selectedEmployee' => $selectedEmployee,

            );
            return view('ptw.permit.general.edit', $data);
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
                return response()->json(['status' => false, 'msg' => 'Image not found'], 404);
            }
            $image = $this->ptw_gen_img->find($id);
            if ($image) {
                if ($image->ptw_pre_file_path && file_exists(public_path($image->ptw_pre_file_path))) {
                    unlink(public_path($image->ptw_pre_file_path));
                }
                $image->update([
                    'ptw_pre_attach_status' => '0',
                    'trash' => 'YES'
                ]);
                return response()->json(['status' => true, 'msg' => 'Evidence image deleted']);
            }
            return response()->json(['status' => false, 'msg' => 'Image not found'], 404);
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'msg' => 'Something went wrong'], 500);
        }
    }

    public function deleteOtherImage(Request $request)
    {
        try {
            $id = $request->id;
            if (!$id) {
                return response()->json(['status' => false, 'msg' => 'Document not found'], 404);
            }
            $doc = $this->ptw_gen_img_oth->find($id);
            if ($doc) {
                if ($doc->ptw_pre_file_path && file_exists(public_path($doc->ptw_pre_file_path))) {
                    unlink(public_path($doc->ptw_pre_file_path));
                }
                $doc->update([
                    'ptw_pre_attach_status' => '0',
                    'trash' => 'YES'
                ]);
                return response()->json(['status' => true, 'msg' => 'Document deleted']);
            }
            return response()->json(['status' => false, 'msg' => 'Document not found'], 404);
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'msg' => 'Something went wrong'], 500);
        }
    }

    public function general_delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->ptw_general_permit->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => 'General deleted successfully'], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => 'Please try after some time'], 406);
        }
    }
    public function View_General(Request $request)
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
            $getprecautiondatas  = $this->ptw_gwp_mas->select('*')->where('required_status', '1')->get();
            $ptw_hira  = $this->ptw_hira->select('*')->where('hira_status', '1')->where('permit', '1')->where('approve_status', '1')->get();
            $ptw_general_main = $this->ptw_general_permit->find($id);
            $items = $this->ptw_Item->where('fk_ptw_id', $id)->get()->keyBy('fk_precaution_id');
            $ptw_gen_evidences = $this->ptw_gen_img->where('fk_ptw_id', $id)->get()->groupBy('fk_img_precaution_id');
            $ptw_gen_img_work = $this->ptw_gen_img_oth->where('fk_ptw_id', $id)->where('ptw_pre_file_type', '2')->first();
            $ptw_gen_img_oth = $this->ptw_gen_img_oth->where('fk_ptw_id', $id)->where('ptw_pre_file_type', '1')->get();
            $selectedEmployee = explode(',', $ptw_general_main->ptw_approved_by);
            $selectedHiraIds = collect(explode(',', $ptw_general_main->ptw_hira))->filter()->map(fn($id) => (int)$id);

            $reviewer_log = $this->ptw_gen_app->where('fk_ptw_app_id', $id)->whereIn('approval_type_id', [1, 2])->get();
            $getreviewImage = $this->ptw_gen_img_app->where('ptw_pre_file_type', 1)->get();
            $approver_log = $this->ptw_gen_app->where('fk_ptw_app_id', $id)->whereIn('approval_type_id', [3, 4])->get();
            $getapproverImage = $this->ptw_gen_img_app->where('ptw_pre_file_type', 2)->get();
            $final_log = $this->ptw_gen_app->where('fk_ptw_app_id', $id)->whereIn('approval_type_id', [5, 6])->get();
            $getfinalImage = $this->ptw_gen_img_app->where('ptw_pre_file_type', 3)->get();
            // dd($reviewerIds);
            $data = array(
                'user' => $user,
                'username' => $username,
                'currentDateTime' => $currentDateTime,
                'Designation' => $Designation,
                'user_id' => $user_id,
                'precaution_status_drop' => $precaution_status_drop,

                'ptw_general_main' => $ptw_general_main,
                'itemsByPrecaution'     => $items,                // ✅ FIXED
                'imagesByPrecaution'    => $ptw_gen_evidences,
                'ptw_gen_img_work' => $ptw_gen_img_work,
                'ptw_gen_img_oth' => $ptw_gen_img_oth,
                'selectedEmployee' => $selectedEmployee,
                'selectedHiraIds' => $selectedHiraIds,
                'ptw_hira' => $ptw_hira,
                'Permit_Permission' => $Permit_Permission,
                'getprecautiondatas' => $getprecautiondatas,
                'reviewer_log' => $reviewer_log,
                'getreviewImage' => $getreviewImage,
                'approver_log' => $approver_log,
                'getapproverImage' => $getapproverImage,
                'final_log' => $final_log,
                'getfinalImage' => $getfinalImage,

            );
            return view('ptw.permit.general.view', $data);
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
            $getprecautiondatas  = $this->ptw_gwp_mas->select('*')->where('required_status', '1')->get();
            $ptw_hira  = $this->ptw_hira->select('*')->where('hira_status', '1')->where('permit', '1')->where('approve_status', '1')->get();
            $ptw_general_main = $this->ptw_general_permit->find($id);
            $items = $this->ptw_Item->where('fk_ptw_id', $id)->get()->keyBy('fk_precaution_id');
            $ptw_gen_evidences = $this->ptw_gen_img->where('fk_ptw_id', $id)->get()->groupBy('fk_img_precaution_id');
            $ptw_gen_img_work = $this->ptw_gen_img_oth->where('fk_ptw_id', $id)->where('ptw_pre_file_type', '2')->first();
            $ptw_gen_img_oth = $this->ptw_gen_img_oth->where('fk_ptw_id', $id)->where('ptw_pre_file_type', '1')->get();
            $selectedEmployee = explode(',', $ptw_general_main->ptw_approved_by);
            $selectedHiraIds = collect(explode(',', $ptw_general_main->ptw_hira))->filter()->map(fn($id) => (int)$id);

            $reviewer_log = $this->ptw_gen_app->where('fk_ptw_app_id', $id)->whereIn('approval_type_id', [1, 2])->get();
            $getreviewImage = $this->ptw_gen_img_app->where('ptw_pre_file_type', 1)->get();
            $approver_log = $this->ptw_gen_app->where('fk_ptw_app_id', $id)->whereIn('approval_type_id', [3, 4])->get();
            $getapproverImage = $this->ptw_gen_img_app->where('ptw_pre_file_type', 2)->get();
            $final_log = $this->ptw_gen_app->where('fk_ptw_app_id', $id)->whereIn('approval_type_id', [5, 6])->get();
            $getfinalImage = $this->ptw_gen_img_app->where('ptw_pre_file_type', 3)->get();
            $data = array(
                'user' => $user,
                'username' => $username,
                'currentDateTime' => $currentDateTime,
                'Designation' => $Designation,
                'user_id' => $user_id,
                'precaution_status_drop' => $precaution_status_drop,
                'ptw_general_main' => $ptw_general_main,
                'itemsByPrecaution'     => $items,
                'imagesByPrecaution'    => $ptw_gen_evidences,
                'ptw_gen_img_work' => $ptw_gen_img_work,
                'ptw_gen_img_oth' => $ptw_gen_img_oth,
                'selectedEmployee' => $selectedEmployee,
                'selectedHiraIds' => $selectedHiraIds,
                'ptw_hira' => $ptw_hira,
                'Permit_Permission' => $Permit_Permission,
                'getprecautiondatas' => $getprecautiondatas,
                'reviewer_log' => $reviewer_log,
                'getreviewImage' => $getreviewImage,
                'approver_log' => $approver_log,
                'getapproverImage' => $getapproverImage,
                'final_log' => $final_log,
                'getfinalImage' => $getfinalImage,
                'pagetitle' => 'PTW General'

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
            $view = view('ptw.permit.general.action_pdf', $data);
            $html = $view->render();
            $mpdf->WriteHTML($html);
            $filename = "PTW General.pdf";
            $mpdf->Output($filename, 'D');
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
                $ptw_general_main = $this->ptw_general_permit->find($ptw_id);
                $details = [
                    'ptw_id' => $ptw_general_main->id,
                    'ptw_unique_id' => $ptw_general_main->ptw_unique_id,
                    'ptw_report_datetime' => $ptw_general_main->ptw_report_datetime,
                    'ptw_reporter_id' => $ptw_general_main->ptw_reporter_id,
                    'ptw_reporter_desg_id' => $ptw_general_main->ptw_reporter_desg_id,
                    'ptw_date' => $ptw_general_main->ptw_date,
                    'ptw_comp_id' => $ptw_general_main->ptw_comp_id,
                    'ptw_loc_id' => $ptw_general_main->ptw_loc_id,
                    'ptw_unit_id' => $ptw_general_main->ptw_unit_id,
                    'ptw_dept_id' => $ptw_general_main->ptw_dept_id,
                    'ptw_project_id' => $ptw_general_main->ptw_project_id,
                    'ptw_approved_by' => $ptw_general_main->ptw_approved_by,
                    'ptw_valid_to' => $ptw_general_main->ptw_valid_to,
                    'ptw_valid_from' => $ptw_general_main->ptw_valid_from,
                    'ptw_app_status' => $ptw_general_main->ptw_app_status,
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
                        'fk_assigner_login_id'        => $ptw_general_main->ptw_reporter_id,
                        'fk_assigner_role_id'         => $ptw_general_main->ptw_reporter_type_id,
                        'fk_assigner_des_id'          => $ptw_general_main->ptw_reporter_desg_id,
                        'assigner_desc'               => $ptw_general_main->ptw_desc,
                        'approver_login_id'           => $user_id,
                        'approver_role_id'            => $user->user_type,
                        'approver_des_id'             => $user_des,
                        'fk_approver_app_desc'        => $request->reviewer_reason,
                        'approver_report_dt'          => date('Y-m-d H:i:s'),
                        'created_by'                  => Auth::id()
                    ];
                    $details['ptw_status'] = 1;
                    $details['reviewer_id'] = $user_id;
                    $reporter = (array) $ptw_general_main->ptw_reporter_id;
                    $emplist  = is_array($ptw_general_main->ptw_approved_by)
                        ? $ptw_general_main->ptw_approved_by
                        : explode(',', $ptw_general_main->ptw_approved_by); // convert string to array if CSV
                    $assignedUsers = array_unique(array_merge($reporter, $emplist));
                    $officer_email = getUseremail($assignedUsers);
                    if (!is_array($officer_email)) {
                        $officer_email = explode(',', $officer_email);
                    }
                    $officer_email = array_unique(array_map('trim', $officer_email));
                    Mail::to($officer_email)->queue(
                        new GeneralReviewerApp($details)
                    );
                    $notfid = $details['ptw_id'];
                    $message = 'General Permit Reviewer has been Approved';
                    $img = asset('assets/images/notifcation.png');
                    $notificationData = array(
                        'notification_type' => 1,
                        'module_type' => 13,
                        'notification_message' => $message,
                        'mobile_notification' => json_encode(value: array(
                            'title' => $message,
                            'message' => (getUsername($details['reviewer_id'])) . ' has Approved a General Permit and Date of Permit :  ' . displaydateformat($details['ptw_date']) . ' and Approved Date & Time' . Displaydatetimeformat(date('Y-m-d H:i:s')),
                            'icon' => $img,
                            'module' => 1,
                            'style' => 'font-size: 1rem;'
                        )),
                        'web_link' => admin_url('ptw/general/view/' . encryptId($notfid)),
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
                        'fk_assigner_login_id'        => $ptw_general_main->ptw_reporter_id,
                        'fk_assigner_role_id'         => $ptw_general_main->ptw_reporter_type_id,
                        'fk_assigner_des_id'          => $ptw_general_main->ptw_reporter_desg_id,
                        'assigner_desc'               => $ptw_general_main->ptw_desc,
                        'approver_login_id'           => $user_id,
                        'approver_role_id'            => $user->user_type,
                        'approver_des_id'             => $user_des,
                        'fk_approver_app_desc'        => $request->reviewer_reason,
                        'approver_report_dt'          => date('Y-m-d H:i:s'),
                        'created_by'                  => Auth::id()
                    ];
                    $details['ptw_status'] = 2;
                    $details['reviewer_id'] = $user_id;
                    $reporter = (array) $ptw_general_main->ptw_reporter_id;
                    $assignedUsers = array_unique(array_merge($reporter));
                    $officer_email = getUseremail($assignedUsers);
                    if (!is_array($officer_email)) {
                        $officer_email = explode(',', $officer_email);
                    }
                    $officer_email = array_unique(array_map('trim', $officer_email));
                    Mail::to($officer_email)->queue(
                        new GeneralReviewerApp($details)
                    );
                    $notfid = $details['ptw_id'];
                    $message = 'General Permit Reviewer has been Rejected';
                    $img = asset('assets/images/notifcation.png');
                    $notificationData = array(
                        'notification_type' => 1,
                        'module_type' => 13,
                        'notification_message' => $message,
                        'mobile_notification' => json_encode(value: array(
                            'title' => $message,
                            'message' => (getUsername($details['reviewer_id'])) . ' has Rejected a General Permit and Date of Permit :  ' . displaydateformat($details['ptw_date']) . ' and Rejected Date & Time' . Displaydatetimeformat(date('Y-m-d H:i:s')),
                            'icon' => $img,
                            'module' => 1,
                            'style' => 'font-size: 1rem;'
                        )),
                        'web_link' => admin_url('ptw/general/view/' . encryptId($notfid)),
                        'assigned_user' => implode(',', $assignedUsers),
                        'created_by' => Auth::id(),
                    );
                    notificationSave($notificationData);
                }
                $this->ptw_general_permit->where('id', $ptw_id)->update($useeApprove);
                $app_data = $this->ptw_gen_app->create($useeApproveNew);
                $this->ptw_gen_img_app->storeRevAppDoc($app_data->ptw_app_auto_id, $ptw_id, $ptw_general_main->ptw_reporter_id);
                Session::flash('success', 'Permit Updated successfully!');
            } catch (Exception $ex) {
                dd($ex);
                report($ex);
                Session::flash('error', 'Something went wrong, Please try after sometimes!');
            }
            return redirect(admin_url('ptw/general_work_permit_list'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', 'Something went wrong, Please try after sometimes!');
            return redirect(admin_url('ptw/general_work_permit_list'));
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
                $ptw_general_main = $this->ptw_general_permit->find($ptw_id);
                $details = [
                    'ptw_id' => $ptw_general_main->id,
                    'ptw_unique_id' => $ptw_general_main->ptw_unique_id,
                    'ptw_report_datetime' => $ptw_general_main->ptw_report_datetime,
                    'ptw_reporter_id' => $ptw_general_main->ptw_reporter_id,
                    'ptw_reporter_desg_id' => $ptw_general_main->ptw_reporter_desg_id,
                    'ptw_date' => $ptw_general_main->ptw_date,
                    'ptw_comp_id' => $ptw_general_main->ptw_comp_id,
                    'ptw_loc_id' => $ptw_general_main->ptw_loc_id,
                    'ptw_unit_id' => $ptw_general_main->ptw_unit_id,
                    'ptw_dept_id' => $ptw_general_main->ptw_dept_id,
                    'ptw_project_id' => $ptw_general_main->ptw_project_id,
                    'ptw_approved_by' => $ptw_general_main->ptw_approved_by,
                    'ptw_valid_to' => $ptw_general_main->ptw_valid_to,
                    'ptw_valid_from' => $ptw_general_main->ptw_valid_from,
                    'ptw_app_status' => $ptw_general_main->ptw_app_status,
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
                        'fk_assigner_login_id'        => $ptw_general_main->ptw_reporter_id,
                        'fk_assigner_role_id'         => $ptw_general_main->ptw_reporter_type_id,
                        'fk_assigner_des_id'          => $ptw_general_main->ptw_reporter_desg_id,
                        'assigner_desc'               => $ptw_general_main->ptw_desc,
                        'approver_login_id'           => $user_id,
                        'approver_role_id'            => $user->user_type,
                        'approver_des_id'             => $user_des,
                        'fk_approver_app_desc'        => $request->approver_reason,
                        'approver_report_dt'          => date('Y-m-d H:i:s'),
                        'created_by'                  => Auth::id()
                    ];
                    $details['ptw_status'] = 3;
                    $details['approver_id'] = $user_id;
                    $reporter = (array) $ptw_general_main->ptw_reporter_id;
                    $Permit_Permission = INCPERM;
                    $reviewerIds = getReviewersId($Permit_Permission['reviewer']);
                    $assignedUsers = array_unique(array_merge($reporter, $reviewerIds));
                    $officer_email = getUseremail($assignedUsers);
                    if (!is_array($officer_email)) {
                        $officer_email = explode(',', $officer_email);
                    }
                    $officer_email = array_unique(array_map('trim', $officer_email));
                    Mail::to($officer_email)->queue(
                        new GeneralApproverApp($details)
                    );
                    $notfid = $details['ptw_id'];
                    $message = 'General Permit Approver has been Approved';
                    $img = asset('assets/images/notifcation.png');
                    $notificationData = array(
                        'notification_type' => 1,
                        'module_type' => 13,
                        'notification_message' => $message,
                        'mobile_notification' => json_encode(value: array(
                            'title' => $message,
                            'message' => (getUsername($details['approver_id'])) . ' has Approved a General Permit and Date of Permit :  ' . displaydateformat($details['ptw_date']) . ' and Approved Date & Time' . Displaydatetimeformat(date('Y-m-d H:i:s')),
                            'icon' => $img,
                            'module' => 1,
                            'style' => 'font-size: 1rem;'
                        )),
                        'web_link' => admin_url('ptw/general/view/' . encryptId($notfid)),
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
                        'fk_assigner_login_id'        => $ptw_general_main->ptw_reporter_id,
                        'fk_assigner_role_id'         => $ptw_general_main->ptw_reporter_type_id,
                        'fk_assigner_des_id'          => $ptw_general_main->ptw_reporter_desg_id,
                        'assigner_desc'               => $ptw_general_main->ptw_desc,
                        'approver_login_id'           => $user_id,
                        'approver_role_id'            => $user->user_type,
                        'approver_des_id'             => $user_des,
                        'fk_approver_app_desc'        => $request->approver_reason,
                        'approver_report_dt'          => date('Y-m-d H:i:s'),
                        'created_by'                  => Auth::id()
                    ];
                    $details['ptw_status'] = 4;
                    $details['approver_id'] = $user_id;
                    $reporter = (array) $ptw_general_main->ptw_reporter_id;
                    $Permit_Permission = INCPERM;
                    $reviewerIds = getReviewersId($Permit_Permission['reviewer']);
                    $assignedUsers = array_unique(array_merge($reporter, $reviewerIds));
                    $officer_email = getUseremail($assignedUsers);
                    if (!is_array($officer_email)) {
                        $officer_email = explode(',', $officer_email);
                    }
                    $officer_email = array_unique(array_map('trim', $officer_email));
                    Mail::to($officer_email)->queue(
                        new GeneralApproverApp($details)
                    );
                    $notfid = $details['ptw_id'];
                    $message = 'General Permit Approver has been Rejected';
                    $img = asset('assets/images/notifcation.png');
                    $notificationData = array(
                        'notification_type' => 1,
                        'module_type' => 13,
                        'notification_message' => $message,
                        'mobile_notification' => json_encode(value: array(
                            'title' => $message,
                            'message' => (getUsername($details['approver_id'])) . ' has Rejected a General Permit and Date of Permit :  ' . displaydateformat($details['ptw_date']) . ' and Rejected Date & Time' . Displaydatetimeformat(date('Y-m-d H:i:s')),
                            'icon' => $img,
                            'module' => 1,
                            'style' => 'font-size: 1rem;'
                        )),
                        'web_link' => admin_url('ptw/general/view/' . encryptId($notfid)),
                        'assigned_user' => implode(',', $assignedUsers),
                        'created_by' => Auth::id(),
                    );
                    notificationSave($notificationData);
                }
                $this->ptw_general_permit->where('id', $ptw_id)->update($useeApprove);
                $app_data = $this->ptw_gen_app->create($useeApproveNew);
                $this->ptw_gen_img_app->storeAppDoc($app_data->ptw_app_auto_id, $ptw_id, $ptw_general_main->ptw_reporter_id);
                Session::flash('success', 'Permit Updated successfully!');
            } catch (Exception $ex) {
                dd($ex);
                report($ex);
                Session::flash('error', 'Something went wrong, Please try after sometimes!');
            }
            return redirect(admin_url('ptw/general_work_permit_list'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', 'Something went wrong, Please try after sometimes!');
            return redirect(admin_url('ptw/general_work_permit_list'));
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
                $ptw_general_main = $this->ptw_general_permit->find($ptw_id);
                $details = [
                    'ptw_id' => $ptw_general_main->id,
                    'ptw_unique_id' => $ptw_general_main->ptw_unique_id,
                    'ptw_report_datetime' => $ptw_general_main->ptw_report_datetime,
                    'ptw_reporter_id' => $ptw_general_main->ptw_reporter_id,
                    'ptw_reporter_desg_id' => $ptw_general_main->ptw_reporter_desg_id,
                    'ptw_date' => $ptw_general_main->ptw_date,
                    'ptw_comp_id' => $ptw_general_main->ptw_comp_id,
                    'ptw_loc_id' => $ptw_general_main->ptw_loc_id,
                    'ptw_unit_id' => $ptw_general_main->ptw_unit_id,
                    'ptw_dept_id' => $ptw_general_main->ptw_dept_id,
                    'ptw_project_id' => $ptw_general_main->ptw_project_id,
                    'ptw_approved_by' => $ptw_general_main->ptw_approved_by,
                    'ptw_valid_to' => $ptw_general_main->ptw_valid_to,
                    'ptw_valid_from' => $ptw_general_main->ptw_valid_from,
                    'ptw_app_status' => $ptw_general_main->ptw_app_status,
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
                        'fk_assigner_login_id'        => $ptw_general_main->ptw_reporter_id,
                        'fk_assigner_role_id'         => $ptw_general_main->ptw_reporter_type_id,
                        'fk_assigner_des_id'          => $ptw_general_main->ptw_reporter_desg_id,
                        'assigner_desc'               => $ptw_general_main->ptw_desc,
                        'approver_login_id'           => $user_id,
                        'approver_role_id'            => $user->user_type,
                        'approver_des_id'             => $user_des,
                        'fk_approver_app_desc'        => $request->closer_reason,
                        'approver_report_dt'          => date('Y-m-d H:i:s'),
                        'created_by'                  => Auth::id()
                    ];
                    $details['ptw_status'] = 5;
                    $details['approver_id'] = $user_id;
                    $reporter = (array) $ptw_general_main->ptw_reporter_id;
                    $Permit_Permission = INCPERM;
                    $reviewerIds = getReviewersId($Permit_Permission['reviewer']);
                    $emplist  = is_array($ptw_general_main->ptw_approved_by)
                        ? $ptw_general_main->ptw_approved_by
                        : explode(',', $ptw_general_main->ptw_approved_by);
                    $assignedUsers = array_unique(array_merge($reporter, $reviewerIds, $emplist));
                    $officer_email = getUseremail($assignedUsers);
                    if (!is_array($officer_email)) {
                        $officer_email = explode(',', $officer_email);
                    }
                    $officer_email = array_unique(array_map('trim', $officer_email));
                    Mail::to($officer_email)->queue(
                        new GeneralFinalApp($details)
                    );
                    $notfid = $details['ptw_id'];
                    $message = 'General Permit Final Approver has been Closed';
                    $img = asset('assets/images/notifcation.png');
                    $notificationData = array(
                        'notification_type' => 1,
                        'module_type' => 13,
                        'notification_message' => $message,
                        'mobile_notification' => json_encode(value: array(
                            'title' => $message,
                            'message' => (getUsername($details['approver_id'])) . ' has Closed a General Permit and Date of Permit :  ' . displaydateformat($details['ptw_date']) . ' and Closed Date & Time' . Displaydatetimeformat(date('Y-m-d H:i:s')),
                            'icon' => $img,
                            'module' => 1,
                            'style' => 'font-size: 1rem;'
                        )),
                        'web_link' => admin_url('ptw/general/view/' . encryptId($notfid)),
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
                        'fk_assigner_login_id'        => $ptw_general_main->ptw_reporter_id,
                        'fk_assigner_role_id'         => $ptw_general_main->ptw_reporter_type_id,
                        'fk_assigner_des_id'          => $ptw_general_main->ptw_reporter_desg_id,
                        'assigner_desc'               => $ptw_general_main->ptw_desc,
                        'approver_login_id'           => $user_id,
                        'approver_role_id'            => $user->user_type,
                        'approver_des_id'             => $user_des,
                        'fk_approver_app_desc'        => $request->closer_reason,
                        'approver_report_dt'          => date('Y-m-d H:i:s'),
                        'created_by'                  => Auth::id()
                    ];
                    $details['ptw_status'] = 6;
                    $details['approver_id'] = $user_id;
                    $reporter = (array) $ptw_general_main->ptw_reporter_id;
                    $Permit_Permission = INCPERM;
                    $reviewerIds = getReviewersId($Permit_Permission['reviewer']);
                    $emplist  = is_array($ptw_general_main->ptw_approved_by)
                        ? $ptw_general_main->ptw_approved_by
                        : explode(',', $ptw_general_main->ptw_approved_by);
                    $assignedUsers = array_unique(array_merge($reporter, $reviewerIds, $emplist));
                    $officer_email = getUseremail($assignedUsers);
                    if (!is_array($officer_email)) {
                        $officer_email = explode(',', $officer_email);
                    }
                    $officer_email = array_unique(array_map('trim', $officer_email));
                    Mail::to($officer_email)->queue(
                        new GeneralFinalApp($details)
                    );
                    $notfid = $details['ptw_id'];
                    $message = 'General Permit Final Approver has been Stopped Permit';
                    $img = asset('assets/images/notifcation.png');
                    $notificationData = array(
                        'notification_type' => 1,
                        'module_type' => 13,
                        'notification_message' => $message,
                        'mobile_notification' => json_encode(value: array(
                            'title' => $message,
                            'message' => (getUsername($details['approver_id'])) . ' has Stopped a General Permit and Date of Permit :  ' . displaydateformat($details['ptw_date']) . ' and Stopped Date & Time' . Displaydatetimeformat(date('Y-m-d H:i:s')),
                            'icon' => $img,
                            'module' => 1,
                            'style' => 'font-size: 1rem;'
                        )),
                        'web_link' => admin_url('ptw/general/view/' . encryptId($notfid)),
                        'assigned_user' => implode(',', $assignedUsers),
                        'created_by' => Auth::id(),
                    );
                    notificationSave($notificationData);
                }
                $this->ptw_general_permit->where('id', $ptw_id)->update($useeApprove);
                $app_data = $this->ptw_gen_app->create($useeApproveNew);
                $this->ptw_gen_img_app->storeFinalDoc($app_data->ptw_app_auto_id, $ptw_id, $ptw_general_main->ptw_reporter_id);
                Session::flash('success', 'Permit Updated successfully!');
            } catch (Exception $ex) {
                dd($ex);
                report($ex);
                Session::flash('error', 'Something went wrong, Please try after sometimes!');
            }
            return redirect(admin_url('ptw/general_work_permit_list'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', 'Something went wrong, Please try after sometimes!');
            return redirect(admin_url('ptw/general_work_permit_list'));
        }
    }

    public function ExportExcel(Request $request)
    {
        try {
            $allData = $this->ptw_general_permit->exportdata();
            $PTW_STATUS = PTW_STATUS;
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', 'No data found');
            }
            $header = [
                __("common.sno"),
                'Permit ID',
                'Project',
                'Applied By',
                'Applied Date & Time',
                'Reviewed By',
                'Reviewed Date & Time',
                'Approved By',
                "Approved Date & Time",
                __('common.status'),
            ];
            $i = 1;
            foreach ($allData as $data) {
                $export = [];
                $export[] =  $i;
                $export[] =  $data->ptw_unique_id;
                $export[] =  $data->project_name;
                $export[] =  $data->applied_by;
                $export[] =  Displaydatetimeformat($data->ptw_report_datetime);
                $export[] =  $data->reviewed_by;
                $export[] =  $data->ptw_review_datetime;
                $export[] =  $data->approved_by;
                $export[] =  Displaydatetimeformat($data->ptw_approve_datetime);
                $export[] =  strip_tags($PTW_STATUS[$data->ptw_app_status]);
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload('PTW General List.xlsx')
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
            // dd($request);
            $allData = $this->ptw_general_permit->exportdata();
            $PTW_STATUS = PTW_STATUS;
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', 'No data found');
            }
            $header = [
                __("common.sno"),
                'Permit ID',
                'Project',
                'Applied By',
                'Applied Date & Time',
                'Reviewed By',
                'Reviewed Date & Time',
                'Approved By',
                "Approved Date & Time",
                __('common.status'),
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'PTW_STATUS' => $PTW_STATUS,
                'pagetitle' => "PTW General List",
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
            $view = view('ptw.permit.general.pdf', $data);
            $html = $view->render();
            $mpdf->WriteHTML($html);
            $filename = "PTW General List.pdf";
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
        }
    }
}
