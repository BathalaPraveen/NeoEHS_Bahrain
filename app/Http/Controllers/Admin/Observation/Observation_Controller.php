<?php
namespace App\Http\Controllers\Admin\Observation;
use Session;
use DateTime;
use Response;
use Exception;
use DataTables;
use App\Models\Admin\Master\Unit;
use Illuminate\Http\Request;
use App\Models\Admin\Master\Company;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use App\Models\Admin\Master\Location;
use App\Models\Admin\Master\Project;
use App\Models\UserRole;
use App\Mail\ObservationEmail;
use App\Models\Admin\Master\Designation;
use App\Models\Admin\EmployeeManagement\EmployeeType;
use App\Http\Controllers\Controller;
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
class Observation_Controller extends Controller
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
        $this->observation            = new Observation_Model();
        $this->company                = new Company();
        $this->unit                   = new Unit();
        $this->location               = new Location();
        $this->project                = new Project();
        $this->UserRole               = new UserRole();
        $this->Designation            = new Designation();
        $this->EmployeeType           = new EmployeeType();
        $this->observation_category   = new Observation_Category_Model();
        $this->observation_activities = new Observation_Activities_Model();
        $this->Obs_images             = new Obs_images();
        $this->employee               = new Employee();
        $this->ObsRisk_log            = new ObsRisk_log();
        $this->ObsEscalation_log      = new ObsEscalation_log();
        $this->ObsAction_log          = new ObsAction_log();
        $this->ObsApproval_log        = new ObsApproval_log();
        $this->StatusMain             = new StatusMain();
    }
    public function index(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data       = $this->observation->list($request);
                    $datatables = Datatables::of($data['data'])
                        ->addIndexColumn()
                        ->addColumn('obs_report_datetime', function ($row) {
                            return Displaydatetimeformat($row->obs_report_datetime);
                        })
                        ->editColumn('obs_assigner_target_date', function ($row) {
                            return $row->obs_assigner_target_date
                                ? Displaydateformat($row->obs_assigner_target_date)
                                : '-';
                        })
                        ->editColumn('status_text', function ($row) {
                            return $row->status_text;
                        })
                        ->addColumn('obs_risk_id', function ($row) {
                            $text = '';
                            if ($row->obs_risk_id == 1) {
                                $text = "<span style='color:black;background-color:green;padding:5px 10px;cursor:pointer' data-id='" . encryptId($row->id) . "' data-type='1'>" . __('observation.risk_low') . "</span>";
                            } elseif ($row->obs_risk_id == 2) {
                                $text = "<span style='color:white;background-color:yellow;padding:5px 10px;cursor:pointer' data-id='" . encryptId($row->id) . "' data-type='0'>" . __('observation.risk_medium') . "</span>";
                            } elseif ($row->obs_risk_id == 3) {
                                $text = "<span style='color:white;background-color:red;padding:5px 10px;cursor:pointer' data-id='" . encryptId($row->id) . "' data-type='0'>" . __('observation.risk_high') . "</span>";
                            } else {
                                $text = "<span style='color:black;padding:5px 10px;cursor:pointer' data-id='" . encryptId($row->id) . "' data-type='0'>-</span>";
                            }
                            return $text;
                        })
                        ->addColumn('action', function ($row) {
                            $btn = '';
                            if (CheckUserPermission('view') && $row->obs_app_status !== 0) {
                                $btn .= '<a href="' . admin_url('observation/view/' . encryptId($row->obs_auto_id)) . '" title="' . __('common.view') . '">
                                            <i class="fa-solid fa-eye"></i>
                                         </a>';
                            }
                            if (CheckUserPermission('edit') && ($row->obs_app_status == 1 || $row->obs_app_status == 0 || $row->obs_app_status == 11)) {
                                $btn .= '<a href="' . admin_url('observation/edit/' . encryptId($row->obs_auto_id)) . '" title="' . __('common.edit') . '">
                                            <i class="fa-solid fa-pen-to-square text-info"></i>
                                         </a>';
                            }
                            if (CheckUserPermission('delete')) {
                                $btn .= '<a href="javascript:void(0);" class="recordDelete1" data-id="' . encryptId($row->obs_auto_id) . '" data-login_id="' . encryptId($row->login_id) . '" title="' . __('common.delete') . '">
                                            <i class="fa-solid fa-trash text-danger"></i>
                                         </a>';
                            }
                            if (CheckUserPermission('export') && $row->obs_app_status !== 0) {
                                $btn .= '<a href="' . admin_url('observation/pdf/' . encryptId($row->obs_auto_id)) . '" title="' . __('common.pdf') . '">
                                            <i class="fas fa-file-pdf"></i>
                                         </a>';
                            }
                            return $btn;
                        })
                        ->rawColumns(['action', 'obs_report_datetime', 'obs_risk_id', 'status_text', 'fk_obs_new_target_datetime'])
                        ->setFilteredRecords($data['total_records'])
                        ->setTotalRecords($data['total_records'])
                        ->skipPaging()
                        ->make(true);
                    return $datatables;
                } catch (Exception $ex) {
                    dd($ex);
                    return response()->json([
                        'status' => 'error',
                        'msg'    => __('observation.please_try_later'),
                    ], 406);
                }
            }
        }
        $companyList            = $this->company->CompanyList();
        $locationList           = $this->location->select('id', 'location_name')->where('status', '1')->get();
        $unitList               = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
        $ProjectList            = $this->project->ProjectList();
        $observation_category   = $this->observation_category->select('hse_id', 'hse_cat')->where('hse_status', '1')->get();
        $observation_activities = $this->observation_activities->select('hse_id', 'hse_type')->where('hse_type_status', '1')->get();
        $obs_status = $this->StatusMain
            ->select('status_id', 'status_text')
            ->where('status', '1')
            ->get()
            ->map(function ($item) {
                $item->status_text = strip_tags($item->status_text);
                return $item;
            });
        $risk_rating = [
            '1' => __('observation.risk_low'),
            '2' => __('observation.risk_medium'),
            '3' => __('observation.risk_high'),
        ];
        $main_status = [
            '0' => __('common.open'),
            '1' => __('common.closed'),
        ];
        $employeeList = $this->employee->getEmployeesByRole();
        $data = [
            'companyList'            => $companyList,
            'locationList'           => $locationList,
            'obs_status'             => $obs_status,
            'unitList'               => $unitList,
            'ProjectList'            => $ProjectList,
            'main_status'            => $main_status,
            'observation_category'   => $observation_category,
            'observation_activities' => $observation_activities,
            'risk_rating'            => $risk_rating,
            'employeeList'           => $employeeList,
            'month'                  => $request->get('dashboard_month'),
            'company'                => $request->get('company'),
            'location'               => $request->get('location'),
            'unit'                   => $request->get('unit'),
            'department'             => $request->get('department'),
            'dashboard_category'     => $request->get('dashboard_category'),
            'start_date'             => $request->get('start_date'),
            'end_date'               => $request->get('end_date'),
            'app_status'             => $request->get('app_status'),
            'risktype'               => $request->get('risktype'),
            'delete_url'             => admin_url('observation/delete'),
        ];
        return view('admin.observation.list', $data);
    }
    public function Add()
    {
        try {
            $companyList            = $this->company->CompanyList();
            $locationList           = $this->location->select('id', 'location_name')->where('status', '1')->get();
            $unitList               = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
            $ProjectList            = $this->project->ProjectList();
            $observation_category   = $this->observation_category->select('hse_id', 'hse_cat')->where('hse_status', '1')->get();
            $observation_activities = $this->observation_activities->select('hse_id', 'hse_type')->where('hse_type_status', '1')->get();
            $user_id         = Auth::id();
            $user            = Auth::user();
            $userRole        = getUserRoleName($user_id);
            $username        = getUsername($user_id);
            $Designation     = getUserdesignation($user->designation_id);
            $currentDateTime = Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');
            $risk_rating = [
                '1' => __('observation.risk_low'),
                '2' => __('observation.risk_medium'),
                '3' => __('observation.risk_high'),
            ];
            $data = [
                'companyList'            => $companyList,
                'locationList'           => $locationList,
                'unitList'               => $unitList,
                'ProjectList'            => $ProjectList,
                'username'               => $username,
                'user_id'                => $user_id,
                'user'                   => $user,
                'risk_rating'            => $risk_rating,
                'currentDateTime'        => $currentDateTime,
                'Designation'            => $Designation,
                'observation_category'   => $observation_category,
                'observation_activities' => $observation_activities,
            ];
            return view('admin.observation.add', $data);
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function Store(Request $request)
    {
        $Permission = PERMIS;
        try {
            if ($request->action_type != 0) {
                $rules = [
                    'cont_company'    => 'required|string|max:255',
                    'cont_location'   => 'required|string|max:255',
                    'cont_unit'       => 'required|string|max:255',
                    'cont_dept'       => 'required|string|max:255',
                    'obs_project_id'  => 'required|string|max:255',
                    'obs_cat_id'      => 'required|string|max:255',
                    'obs_date'        => 'required|date',
                    'obs_type_id'     => 'required|string|max:255',
                    'obs_desc'        => 'required|string|min:5|max:1000',
                ];
                $messages = [
                    'cont_company.required'   => __('observation.val_company_req'),
                    'cont_location.required'  => __('observation.val_location_req'),
                    'cont_unit.required'      => __('observation.val_unit_req'),
                    'cont_dept.required'      => __('observation.val_dept_req'),
                    'obs_project_id.required' => __('observation.val_project_req'),
                    'obs_cat_id.required'     => __('observation.val_hse_cat_req'),
                    'obs_date.required'       => __('observation.val_obs_date_req'),
                    'obs_type_id.required'    => __('observation.val_obs_type_req'),
                    'obs_desc.required'       => __('observation.val_obs_desc_req'),
                    'obs_desc.max'            => __('observation.val_obs_desc_max'),
                    'obs_desc.min'            => __('observation.val_obs_desc_min'),
                ];
            } else {
                $rules = [
                    'cont_company'   => 'required|string|max:255',
                    'cont_location'  => 'required|string|max:255',
                    'cont_unit'      => 'required|string|max:255',
                    'cont_dept'      => 'required|string|max:255',
                    'obs_project_id' => 'required|string|max:255',
                ];
                $messages = [
                    'cont_company.required'   => __('observation.val_company_req'),
                    'cont_location.required'  => __('observation.val_location_req'),
                    'cont_unit.required'      => __('observation.val_unit_req'),
                    'cont_dept.required'      => __('observation.val_dept_req'),
                    'obs_project_id.required' => __('observation.val_project_req'),
                ];
            }
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $id       = $this->observation->store();
                $risk_log = $this->ObsRisk_log->store($id->obs_auto_id);
                $files = $request->file('useeafterfix');
                if (!empty($files)) {
                    $destinationPath = public_path('storage/observations');
                    if (!File::exists($destinationPath)) {
                        File::makeDirectory($destinationPath, 0777, true, true);
                    }
                    if ($files && is_array($files)) {
                        foreach ($files as $file) {
                            $fileName = Str::uuid()->toString() . '.' . $file->getClientOriginalExtension();
                            $fileExt  = $file->getClientOriginalExtension();
                            $fileSize = $file->getSize();
                            $fileType = $file->getMimeType();
                            $file->move($destinationPath, $fileName);
                            $filePath = 'storage/observations/' . $fileName;
                            $this->Obs_images->store_image((int) $id->obs_auto_id, $fileName, $fileExt, $fileSize, $filePath, $fileType);
                        }
                    }
                    if (!$files) {
                        throw new Exception(__('observation.no_images_uploaded'));
                    }
                }
                $risk_rating = [
                    '1' => __('observation.risk_low'),
                    '2' => __('observation.risk_medium'),
                    '3' => __('observation.risk_high'),
                ];
                $obs_risk_id          = $risk_rating[$id['obs_risk_id']] ?? __('observation.risk_unknown');
                $notfid               = $id['obs_auto_id'];
                $observation_category = $this->observation_category->find($id->obs_cat_id);
                $hse_type             = $this->observation_activities->where('hse_id', $id->obs_type_id)->pluck('hse_type')->first();
                if ($request->action_type != 0) {
                    $details = [
                        'obs_id'               => $id->obs_id,
                        'obs_reporter_id'      => $id->obs_reporter_id,
                        'obs_reporter_desg_id' => $id->obs_reporter_desg_id,
                        'obs_report_datetime'  => $id->obs_report_datetime,
                        'obs_comp_id'          => $id->obs_comp_id,
                        'obs_area_id'          => $id->obs_area_id,
                        'obs_building_id'      => $id->obs_building_id,
                        'obs_dept_id'          => $id->obs_dept_id,
                        'obs_project_id'       => $id->obs_project_id,
                        'obs_cat_id'           => $observation_category->hse_cat,
                        'obs_type_id'          => $hse_type,
                        'obs_risk_id'          => $obs_risk_id,
                        'created_at'           => $observation_category->created_at,
                        'web_link'             => admin_url('observation/view/' . encryptId($notfid)),
                    ];
                    $employeeData   = getMulEmpIds($Permission['view_ad']);
                    $assignedUsers  = array_unique($employeeData);
                    $officer_email  = getUseremail($assignedUsers);
                    Mail::to($officer_email)->queue(new ObservationEmail($details));
                    // Notification
                    $message          = __('observation.notif_bbs_created');
                    $img              = asset('assets/images/notifcation.png');
                    $notificationData = [
                        'notification_type'    => 1,
                        'module_type'          => 1,
                        'notification_message' => $message,
                        'mobile_notification'  => json_encode([
                            'title'   => $message,
                            'message' => getUsername($details['obs_reporter_id'])
                                . __('observation.new_bbs_created')
                                . displaydateformat($details['created_at'])
                                . __('observation.reported_datetime_msg')
                                . Displaydatetimeformat($details['obs_report_datetime']),
                            'icon'    => $img,
                            'module'  => 1,
                            'style'   => 'font-size: 1rem;',
                        ]),
                        'web_link'      => 'observation/view/' . encryptId($notfid),
                        'assigned_user' => implode(',', $assignedUsers),
                        'created_by'    => Auth::id(),
                    ];
                    notificationSave($notificationData);
                }
                Session::flash('success', __('common.created_success_msg'));
            } catch (Exception $ex) {
                dd($ex);
                Session::flash('error', __('observation.something_went_wrong'));
            }
            return redirect(admin_url('observation/list'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', __('observation.something_went_wrong'));
            return redirect(admin_url('observation/list'));
        }
    }
    public function Edit(Request $request)
    {
        try {
            $user            = Auth::user();
            $id              = decryptId($request->obs_auto_id);
            $observationData = $this->observation->find($id);
            if (isset($observationData['obs_date']) && (
                $observationData['obs_date'] === '1970-01-01' ||
                $observationData['obs_date'] === '0000-00-00' ||
                empty($observationData['obs_date'])
            )) {
                $observationData['obs_date'] = null;
            }
            $risk_rating = [
                '1' => __('observation.risk_low'),
                '2' => __('observation.risk_medium'),
                '3' => __('observation.risk_high'),
            ];
            $companyList      = $this->company->select('id', 'company_name')->where('status', '1')->get();
            $observationtype  = $this->observation_activities->select('hse_id', 'hse_type')->where('hse_type_status', '1')->get();
            $observationcat   = $this->observation_category->select('hse_id', 'hse_cat')->where('hse_status', '1')->get();
            $ProjectList      = $this->project->select('id', 'project_name')->where('status', '1')->get();
            $observationimage = $this->Obs_images->where('fk_obs_main_id', $id)->get(['obs_att_id', 'obs_file_path']);
            $Designation      = getUserdesignation($user->designation_id);
            $data = [
                'observationData'  => $observationData,
                'companyList'      => $companyList,
                'risk_rating'      => $risk_rating,
                'observationtype'  => $observationtype,
                'ProjectList'      => $ProjectList,
                'Designation'      => $Designation,
                'observationcat'   => $observationcat,
                'observationimage' => $observationimage,
            ];
            return view('admin.observation.edit', $data);
        } catch (Exception $error) {
            dd($error);
            report($error->getMessage());
        }
    }
    public function Update(Request $request)
    {
        $Permission = PERMIS;
        try {
            $id = decryptId($request->id);
            if ($request->action_type != 0) {
                $rules = [
                    'cont_dept'  => 'required|string|max:255',
                    'obs_cat_id' => 'required|string|max:255',
                    'obs_date'   => 'required|date',
                    'obs_type_id' => 'required|string|max:255',
                    'obs_desc'   => 'required|string|min:5|max:1000',
                ];
                $messages = [
                    'cont_dept.required'   => __('observation.val_dept_req'),
                    'obs_cat_id.required'  => __('observation.val_hse_cat_req'),
                    'obs_date.required'    => __('observation.val_obs_date_req'),
                    'obs_type_id.required' => __('observation.val_obs_type_req'),
                    'obs_desc.required'    => __('observation.val_obs_desc_req'),
                    'obs_desc.max'         => __('observation.val_obs_desc_max'),
                    'obs_desc.min'         => __('observation.val_obs_desc_min'),
                ];
            } else {
                $rules    = ['cont_dept' => 'required|string|max:255'];
                $messages = ['cont_dept.required' => __('observation.val_dept_req')];
            }
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            $userdataUpdate = $this->observation->updateobservation($id);
            $userdataUpdate = $this->ObsRisk_log->updateobservation($userdataUpdate);
            $files          = $request->file('useeafterfix') ?? [];
            $destinationPath = public_path('storage/observations');
            $obs_att_ids    = $request->obs_att_id ? array_map('decryptId', $request->obs_att_id) : [];
            $obs_file_paths = $request->obs_file_paths ?? [];
            foreach ($files as $index => $file) {
                if ($file) {
                    $fileName = Str::uuid() . '.' . $file->getClientOriginalExtension();
                    $fileExt  = $file->getClientOriginalExtension();
                    $fileSize = $file->getSize();
                    $fileType = $file->getMimeType();
                    $file->move($destinationPath, $fileName);
                    $filePath = 'storage/observations/' . $fileName;
                    if (!empty($obs_file_paths[$index])) {
                        $obs_att_ids = $obs_file_paths[$index];
                        $this->Obs_images->updates($id, $obs_att_ids, $fileName, $fileExt, $fileSize, $filePath, $fileType);
                    } else {
                        $this->Obs_images->store_image($id, $fileName, $fileExt, $fileSize, $filePath, $fileType);
                    }
                }
            }
            $observationdata      = $this->observation->find($id);
            $risk_rating = [
                '1' => __('observation.risk_low'),
                '2' => __('observation.risk_medium'),
                '3' => __('observation.risk_high'),
            ];
            $obs_risk_id          = $risk_rating[$observationdata['obs_risk_id']] ?? '';
            $observation_category = $this->observation_category->find($observationdata->obs_cat_id);
            $hse_type             = $this->observation_activities->where('hse_id', $observationdata->obs_type_id)->pluck('hse_type')->first();
            if ($request->action_type != 0) {
                $details = [
                    'obs_id'               => $observationdata->obs_id,
                    'created_by'           => $observationdata->created_by,
                    'obs_reporter_id'      => $observationdata->obs_reporter_id,
                    'obs_reporter_desg_id' => $observationdata->obs_reporter_desg_id,
                    'obs_report_datetime'  => $observationdata->obs_report_datetime,
                    'obs_comp_id'          => $observationdata->obs_comp_id,
                    'obs_area_id'          => $observationdata->obs_area_id,
                    'obs_building_id'      => $observationdata->obs_building_id,
                    'obs_dept_id'          => $observationdata->obs_dept_id,
                    'obs_project_id'       => $observationdata->obs_project_id,
                    'obs_cat_id'           => $observation_category->hse_cat,
                    'obs_type_id'          => $hse_type,
                    'obs_risk_id'          => $obs_risk_id,
                    'updated_at'           => $observation_category->updated_at,
                ];
                $employeeData  = getMulEmpIds($Permission['view_ad']);
                $assignedUsers = array_unique($employeeData);
                $officer_email = getUseremail($assignedUsers);
                // Mail::to($officer_email)->queue(new ObservationUpdateEmail($details));
                // Notification
                $notfid           = $id;
                $message          = __('observation.notif_bbs_updated');
                $img              = asset('assets/images/notifcation.png');
                $notificationData = [
                    'notification_type'    => 1,
                    'module_type'          => 1,
                    'notification_message' => $message,
                    'mobile_notification'  => json_encode([
                        'title'   => $message,
                        'message' => getUsername($details['obs_reporter_id'])
                            . __('observation.bbs_updated_text')
                            . displaydateformat($details['updated_at'])
                            . __('observation.reported_datetime_text')
                            . Displaydatetimeformat($details['obs_report_datetime']),
                        'icon'    => $img,
                        'module'  => 1,
                        'style'   => 'font-size: 1rem;',
                    ]),
                    'web_link'      => admin_url('observation/view/' . encryptId($notfid)),
                    'assigned_user' => implode(',', $assignedUsers),
                    'created_by'    => Auth::id(),
                    'updated_by'    => Auth::id(),
                ];
                notificationSave($notificationData);
            }
            Session::flash('success', __('common.updated_success_msg'));
            return redirect(admin_url('observation/list'));
        } catch (Exception $ex) {
            report($ex);
            dd($ex);
            Session::flash('error', __('observation.something_went_wrong_later'));
            return redirect(admin_url('observation/list'));
        }
    }
    public function view(Request $request)
    {
        try {
            $obsPermission = PERMIS;
            $user          = Auth::user();
            $user_id       = Auth::id();
            $user_type     = $user->role;
            $obs_auto_id   = decryptId($request->obs_auto_id);
            $observationData      = $this->observation->find($obs_auto_id);
            $observation_category = $this->observation_category->find($observationData->obs_cat_id);
            $hse_type             = $this->observation_activities->where('hse_id', $observationData->obs_type_id)->pluck('hse_type')->first();
            $image                = $this->Obs_images->view($obs_auto_id);
            $risk_rating = [
                '1' => __('observation.risk_low'),
                '2' => __('observation.risk_medium'),
                '3' => __('observation.risk_high'),
                ''  => '',
            ];
            $risk_ratingdropdown = $risk_rating;
            $risk_name           = $risk_rating[$observationData->obs_risk_id] ?? __('observation.risk_unknown');
            $employeeList        = $this->employee->getEmployeesByRole();
            $obslogstatus        = $this->ObsEscalation_log->selectData($obs_auto_id);
            $obscastatus         = $this->ObsAction_log->selectOne($obs_auto_id);
            $actionimage         = $this->Obs_images->actionimg($obs_auto_id);
            $getObsApproval      = $this->ObsApproval_log->actionviewdata($obs_auto_id);
            $getObsfinalApproval = $this->ObsApproval_log->finalactionviewdata($obs_auto_id);
            $data = [
                'observationData'     => $observationData,
                'risk_rating'         => $risk_name,
                'risk_ratingdropdown' => $risk_ratingdropdown,
                'observationtype'     => $hse_type,
                'image'               => $image,
                'observationcat'      => $observation_category->hse_cat ?? '',
                'employeeList'        => $employeeList,
                'obslogstatus'        => $obslogstatus,
                'actionimage'         => $actionimage,
                'getObsApproval'      => $getObsApproval,
                'obscastatus'         => $obscastatus,
                'getObsfinalApproval' => $getObsfinalApproval,
                'user_type'           => $user_type,
                'user_id'             => $user_id,
                'obsPermission'       => $obsPermission,
            ];
            return view('admin/observation.view', $data);
        } catch (Exception $error) {
            dd($error);
            report($error->getMessage());
        }
    }
    public function Delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->observation->deleterecord($id);
            return response()->json([
                'status' => 'success',
                'msg'    => __('observation.bbs_deleted_success'),
            ], 200);
        } catch (Exception $ex) {
            return response()->json([
                'status' => 'error',
                'msg'    => __('observation.please_try_later'),
            ], 406);
        }
    }
    public function ExportExcel(Request $request)
    {
        try {
            $allData = $this->observation->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('observation.no_data_found'));
            }
            $header = [
                __('common.sno'),
                __('observation.obs_id'),
                __('common.company_name'),
                __('common.loc_name'),
                __('common.unit_name'),
                __('common.dept_name'),
                __('observation.project_name'),
                __('observation.hse_cat'),
                __('observation.bbs_typ'),
                __('observation.risk_rating'),
                __('observation.reported_date_time_col'),
                __('common.created_date'),
            ];
            if (app()->getLocale() == 'ar') {
                $header = array_reverse($header);
            }
            $exportData = [];
            $i          = 1;
            $exportData = [];
            foreach ($allData as $data) {
                $export   = [];
                $export[] = $i;
                $export[] = $data->obs_id;
                $export[] = getCompanyname($data->obs_comp_id);
                $export[] = getLocationname($data->obs_area_id);
                $export[] = getUnitname($data->obs_building_id);
                $export[] = getDepartment($data->obs_dept_id);
                $export[] = getProjectname($data->obs_project_id);
                $export[] = $data->hse_cat;
                $export[] = $data->hse_type;
                $export[] = $data->obs_risk_id == 1
                    ? __('observation.risk_low')
                    : ($data->obs_risk_id == 2
                        ? __('observation.risk_medium')
                        : ($data->obs_risk_id == 3
                            ? __('observation.risk_high')
                            : __('observation.risk_unknown')));
                $export[] = Displaydatetimeformat($data->obs_report_datetime);
                $export[] = Displaydateformat($data->created_at);
                if (app()->getLocale() == 'ar') {
                    $export = array_reverse($export);
                }
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload(__('observation.filename_bbs') . '.xlsx')
                ->addHeader($header)
                ->addRows($exportData);
        } catch (Exception $ex) {
            report($ex);
        }
    }
   public function exportPdf(Request $request)
    {
        try {
            $allData = $this->observation->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('observation.no_data_found'));
            }
            $header = [
                __('common.sno'),
                __('observation.obs_id'),
                __('common.company_name'),
                __('common.loc_name'),
                __('common.unit_name'),
                __('common.dept_name'),
                __('common.project_name'),
                __('observation.hse_cat'),
                __('observation.bbs_typ'),
                __('observation.risk_rating'),
                __('observation.reported_date_time_col'),
                __('common.created_date'),
            ];
            $data = [
                'header'    => $header,
                'content'   => $allData,
                'pagetitle' => __('observation.bbs_details_title'),
            ];
            $property = [
                'tempDir' => public_path('pdf/temp/'),
                'mode' => 'utf-8',
                'format' => 'A4',
                'default_font' => 'dejavusans',
                'directionality' => app()->getLocale() == 'ar' ? 'rtl' : 'ltr',
            ];
            $mpdf = new \Mpdf\Mpdf($property);
            $mpdf->setAutoTopMargin = 'stretch';
            $mpdf->SetWatermarkText('NEOEHS', 0.2, 45);
            $mpdf->showWatermarkText = true;
            $view     = view('admin.observation.import_pdf', $data);
            $html     = $view->render();
            $mpdf->autoScriptToLang = true;
            $mpdf->autoLangToFont = true;
            $mpdf->WriteHTML($html);
            $filename = __('observation.filename_bbs') . '.pdf';
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
        }
    }
    public function saveStatus(Request $request)
    {
        $Permission = PERMIS;
        $id         = $request->obs_auto_id;
        try {
            $rules = [
                'obs_risk_id'              => 'required',
                'obs_assigner_id'          => 'required|string|max:255',
                'obs_assigner_target_date' => 'required|string|max:255',
                'assigner_desc'            => 'required|string|max:255',
            ];
            $messages = [
                'obs_risk_id.required'              => __('observation.val_risk_req'),
                'obs_assigner_id.required'          => __('observation.val_assignee_req'),
                'obs_assigner_target_date.required' => __('observation.val_target_date_req'),
                'assigner_desc.required'            => __('observation.val_remarks_req'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $data        = $this->observation->observationstatus($id);
                $details_log = $this->ObsEscalation_log->observationstatus($id);
                $Riskdetails = $this->ObsRisk_log->observationstatus($id);
                $observationdata      = $this->observation->find($id);
                $risk_rating = [
                    '1' => __('observation.risk_low'),
                    '2' => __('observation.risk_medium'),
                    '3' => __('observation.risk_high'),
                ];
                $notfid               = $id;
                $obs_risk_id          = $risk_rating[$observationdata['obs_risk_id']] ?? __('observation.risk_unknown');
                $observation_category = $this->observation_category->find($observationdata->obs_cat_id);
                $hse_type             = $this->observation_activities->where('hse_id', $observationdata->obs_type_id)->pluck('hse_type')->first();
                $details = [
                    'obs_id'                  => $observationdata->obs_id,
                    'obs_reporter_id'         => $observationdata->obs_reporter_id,
                    'obs_reporter_desg_id'    => $observationdata->obs_reporter_desg_id,
                    'obs_report_datetime'     => $observationdata->obs_report_datetime,
                    'obs_comp_id'             => $observationdata->obs_comp_id,
                    'obs_area_id'             => $observationdata->obs_area_id,
                    'obs_building_id'         => $observationdata->obs_building_id,
                    'obs_dept_id'             => $observationdata->obs_dept_id,
                    'obs_project_id'          => $observationdata->obs_project_id,
                    'obs_cat_id'              => $observation_category->hse_cat,
                    'obs_type_id'             => $hse_type,
                    'obs_risk_id'             => $obs_risk_id,
                    'obs_final_tar_date_time' => $observationdata->obs_final_tar_date_time,
                    'obs_assigner_id'         => $observationdata->obs_assigner_id,
                    'obs_assigner_desc'       => $observationdata->obs_assigner_desc,
                    'supperviser_reporter_id' => $observationdata->obs_supervisor_id,
                    'web_link'                => admin_url('observation/view/' . encryptId($notfid)),
                ];
                $officer_email = getUseremail([$details['obs_assigner_id']]);
                Mail::to($officer_email)->queue(new observationSupervisoremail($details));
                // Notification
                $message          = __('observation.notif_ca_assigned');
                $img              = asset('assets/images/notifcation.png');
                $notificationData = [
                    'notification_type'    => 1,
                    'module_type'          => 1,
                    'notification_message' => $message,
                    'mobile_notification'  => json_encode([
                        'title'   => $message,
                        'message' => getUsername($details['supperviser_reporter_id'])
                            . __('observation.ca_assigned_text')
                            . getUsername($details['obs_assigner_id'])
                            . __('observation.ca_target_date_text')
                            . Displaydatetimeformat($details['obs_final_tar_date_time']),
                        'icon'    => $img,
                        'module'  => 1,
                        'style'   => 'font-size: 1rem;',
                    ]),
                    'web_link'      => admin_url('observation/view/' . encryptId($notfid)),
                    'assigned_user' => implode(',', [$details['obs_assigner_id']]),
                    'updated_by'    => Auth::id(),
                    'created_by'    => Auth::id(),
                ];
                notificationSave($notificationData);
                Session::flash('success', __('observation.bbs_status_updated'));
            } catch (Exception $ex) {
                dd($ex);
                Session::flash('error', __('observation.something_went_wrong'));
            }
            return redirect(admin_url('observation/list'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', __('observation.something_went_wrong'));
            return redirect(admin_url('observation/list'));
        }
    }
    public function saveCADetails(Request $request)
    {
        $Permission = PERMIS;
        $id         = $request->obs_auto_id;
        try {
            $rules    = ['obs_assigner_desc' => 'required'];
            $messages = ['obs_assigner_desc.required' => __('observation.val_ca_desc_req')];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            $data      = $this->observation->observationaction($id);
            $ca_log_id = $this->ObsAction_log->observationstatus($id);
            $files = $request->file('useeafterfix');
            if (!empty($files)) {
                $destinationPath = public_path('uploads/observations/');
                if (!File::exists($destinationPath)) {
                    File::makeDirectory($destinationPath, 0777, true, true);
                }
                if (is_array($files)) {
                    foreach ($files as $file) {
                        $fileName = Str::uuid()->toString() . '.' . $file->getClientOriginalExtension();
                        $fileExt  = $file->getClientOriginalExtension();
                        $fileSize = $file->getSize();
                        $fileType = $file->getMimeType();
                        $file->move($destinationPath, $fileName);
                        $filePath = 'uploads/observations/' . $fileName;
                        $this->Obs_images->store_action($id, $ca_log_id, $fileName, $fileExt, $fileSize, $filePath, $fileType);
                    }
                }
            }
            $observationdata      = $this->observation->find($id);
            $risk_rating = [
                '1' => __('observation.risk_low'),
                '2' => __('observation.risk_medium'),
                '3' => __('observation.risk_high'),
            ];
            $notfid               = $id;
            $obs_risk_id          = $risk_rating[$observationdata['obs_risk_id']] ?? __('observation.risk_unknown');
            $observation_category = $this->observation_category->find($observationdata->obs_cat_id);
            $hse_type             = $this->observation_activities->where('hse_id', $observationdata->obs_type_id)->pluck('hse_type')->first();
            $details = [
                'obs_id'                  => $observationdata->obs_id,
                'obs_reporter_id'         => $observationdata->obs_reporter_id,
                'obs_reporter_desg_id'    => $observationdata->obs_reporter_desg_id,
                'obs_report_datetime'     => $observationdata->obs_report_datetime,
                'obs_comp_id'             => $observationdata->obs_comp_id,
                'obs_area_id'             => $observationdata->obs_area_id,
                'obs_building_id'         => $observationdata->obs_building_id,
                'obs_dept_id'             => $observationdata->obs_dept_id,
                'obs_project_id'          => $observationdata->obs_project_id,
                'obs_cat_id'              => $observation_category->hse_cat,
                'obs_type_id'             => $hse_type,
                'obs_risk_id'             => $obs_risk_id,
                'obs_final_tar_date_time' => $observationdata->obs_final_tar_date_time,
                'obs_assigner_id'         => $observationdata->obs_assigner_id,
                'obs_assigner_desc'       => $observationdata->obs_assigner_desc,
                'web_link'                => admin_url('observation/view/' . encryptId($notfid)),
            ];
            $verifier      = getMulEmpIds($Permission['verifier']);
            $assignedUsers = array_unique($verifier);
            $officer_email = getUseremail($assignedUsers);
            Mail::to($officer_email)->queue(new observationCaemail($details));
            // Notification
            $message          = __('observation.notif_waiting_verifier');
            $img              = asset('assets/images/notifcation.png');
            $notificationData = [
                'notification_type'    => 1,
                'module_type'          => 1,
                'notification_message' => $message,
                'mobile_notification'  => json_encode([
                    'title'   => $message,
                    'message' => getUsername($details['obs_reporter_id'])
                        . __('observation.ca_assigned_text')
                        . getUsername($details['obs_assigner_id'])
                        . __('observation.ca_target_date_text')
                        . Displaydatetimeformat($details['obs_final_tar_date_time'])
                        . __('observation.verifier_waiting_text'),
                    'icon'    => $img,
                    'module'  => 1,
                    'style'   => 'font-size: 1rem;',
                ]),
                'web_link'      => admin_url('observation/view/' . encryptId($notfid)),
                'assigned_user' => implode(',', $assignedUsers),
                'updated_by'    => Auth::id(),
                'created_by'    => Auth::id(),
            ];
            notificationSave($notificationData);
            Session::flash('success', __('observation.bbs_ca_updated'));
            return redirect(admin_url('observation/list'));
        } catch (Exception $ex) {
            dd($ex);
            Log::error('Error in saveCADetails: ' . $ex->getMessage());
            Session::flash('error', __('observation.something_went_wrong_ca'));
            return redirect(admin_url('observation/list'));
        }
    }
    public function saveApproveDetails(Request $request)
    {
        $Permission = PERMIS;
        $id         = $request->obs_auto_id;
        try {
            $rules    = ['obs_hsse_es_type_id' => 'required'];
            $messages = ['obs_hsse_es_type_id.required' => __('observation.val_approve_desc_req')];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $data      = $this->observation->observatioapprove($id);
                $ca_log_id = $this->ObsApproval_log->observatioapprove($id);
                $observationdata      = $this->observation->find($id);
                $observation_category = $this->observation_category->find($observationdata->obs_cat_id);
                $hse_type             = $this->observation_activities->where('hse_id', $observationdata->obs_type_id)->pluck('hse_type')->first();
                $risk_rating = [
                    '1' => __('observation.risk_low'),
                    '2' => __('observation.risk_medium'),
                    '3' => __('observation.risk_high'),
                ];
                $obs_risk_id = $risk_rating[$observationdata['obs_risk_id']] ?? __('observation.risk_unknown');
                $notfid      = $id;
                $details = [
                    'obs_id'                    => $observationdata->obs_id,
                    'obs_reporter_id'           => $observationdata->obs_reporter_id,
                    'obs_reporter_desg_id'      => $observationdata->obs_reporter_desg_id,
                    'obs_report_datetime'       => $observationdata->obs_report_datetime,
                    'obs_comp_id'               => $observationdata->obs_comp_id,
                    'obs_area_id'               => $observationdata->obs_area_id,
                    'obs_building_id'           => $observationdata->obs_building_id,
                    'obs_dept_id'               => $observationdata->obs_dept_id,
                    'obs_project_id'            => $observationdata->obs_project_id,
                    'obs_cat_id'                => $observation_category->hse_cat,
                    'obs_type_id'               => $hse_type,
                    'obs_risk_id'               => $obs_risk_id,
                    'obs_final_tar_date_time'   => $observationdata->obs_final_tar_date_time,
                    'obs_assigner_id'           => $observationdata->obs_assigner_id,
                    'obs_assigner_desc'         => $observationdata->obs_assigner_desc,
                    'obs_hsse_es_appr_rej_desc' => $observationdata->obs_hsse_es_appr_rej_desc,
                    'obs_app_status'            => $observationdata->obs_app_status,
                    'web_link'                  => admin_url('observation/view/' . encryptId($notfid)),
                ];
                // Notification
                $approvaldata = $this->ObsApproval_log->selectOne($id);
                if ($details['obs_app_status'] == 9) {
                    $message = __('observation.notif_verifier_approved');
                } else {
                    $message = __('observation.notif_verifier_rejected');
                }
                $img                 = asset('assets/images/notifcation.png');
                $notificationMessage = getUsername($approvaldata->approver_login_id) . ' has ';
                if ($details['obs_app_status'] == 9) {
                    $notificationMessage .= __('observation.notif_verifier_approved_suffix');
                    $approver      = getMulEmpIds($Permission['approve']);
                    $assignedUsers = array_unique($approver);
                } else {
                    $notificationMessage .= __('observation.notif_verifier_rejected_suffix');
                    $assignedUsers = [$details['obs_assigner_id']];
                }
                $officer_email = getUseremail($assignedUsers);
                Mail::to($officer_email)->queue(new observationEPCApproval($details));
                $notificationData = [
                    'notification_type'    => 1,
                    'module_type'          => 1,
                    'notification_message' => $message,
                    'mobile_notification'  => json_encode([
                        'title'   => $message,
                        'message' => $notificationMessage,
                        'icon'    => $img,
                        'module'  => 1,
                        'style'   => 'font-size: 1rem;',
                    ]),
                    'web_link'      => admin_url('observation/view/' . encryptId($notfid)),
                    'assigned_user' => implode(',', $assignedUsers),
                    'updated_by'    => Auth::id(),
                    'created_by'    => Auth::id(),
                ];
                notificationSave($notificationData);
                Session::flash('success', __('observation.bbs_status_updated'));
            } catch (Exception $ex) {
                dd($ex);
                Session::flash('error', __('observation.something_went_wrong'));
            }
            return redirect(admin_url('observation/list'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', __('observation.something_went_wrong'));
            return redirect(admin_url('observation/list'));
        }
    }
    public function saveFinalApproveDetails(Request $request)
    {
        $Permission = PERMIS;
        $id         = $request->obs_auto_id;
        try {
            $rules    = ['obs_hsse_type_id' => 'required'];
            $messages = ['obs_hsse_type_id.required' => __('observation.val_approve_desc_req')];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $data      = $this->observation->observatiofinalapprove($id);
                $ca_log_id = $this->ObsApproval_log->observatiofinalapprove($id);
                $observationdata = $this->observation->find($id);
                $risk_rating = [
                    '1' => __('observation.risk_low'),
                    '2' => __('observation.risk_medium'),
                    '3' => __('observation.risk_high'),
                ];
                $obs_risk_id          = $risk_rating[$observationdata['obs_risk_id']] ?? __('observation.risk_unknown');
                $notfid               = $id;
                $observation_category = $this->observation_category->find($observationdata->obs_cat_id);
                $hse_type             = $this->observation_activities->where('hse_id', $observationdata->obs_type_id)->pluck('hse_type')->first();
                $details = [
                    'obs_id'                    => $observationdata->obs_id,
                    'obs_reporter_id'           => $observationdata->obs_reporter_id,
                    'obs_reporter_desg_id'      => $observationdata->obs_reporter_desg_id,
                    'obs_report_datetime'       => $observationdata->obs_report_datetime,
                    'obs_comp_id'               => $observationdata->obs_comp_id,
                    'obs_area_id'               => $observationdata->obs_area_id,
                    'obs_building_id'           => $observationdata->obs_building_id,
                    'obs_dept_id'               => $observationdata->obs_dept_id,
                    'obs_project_id'            => $observationdata->obs_project_id,
                    'obs_cat_id'                => $observation_category->hse_cat,
                    'obs_type_id'               => $hse_type,
                    'obs_risk_id'               => $obs_risk_id,
                    'obs_final_tar_date_time'   => $observationdata->obs_final_tar_date_time,
                    'obs_assigner_id'           => $observationdata->obs_assigner_id,
                    'obs_assigner_desc'         => $observationdata->obs_assigner_desc,
                    'obs_hsse_es_appr_rej_desc' => $observationdata->obs_hsse_es_appr_rej_desc,
                    'obs_app_status'            => $observationdata->obs_app_status,
                    'web_link'                  => admin_url('observation/view/' . encryptId($notfid)),
                ];
                // Notification
                $approvaldata = $this->ObsApproval_log->find($ca_log_id);
                if ($details['obs_app_status'] == 3) {
                    $message = __('observation.notif_approver_approved');
                } else {
                    $message = __('observation.notif_approver_rejected');
                }
                $img                 = asset('assets/images/notifcation.png');
                $notificationMessage = getUsername($approvaldata->approver_login_id) . ' has ';
                if ($details['obs_app_status'] == 3) {
                    $notificationMessage .= __('observation.notif_approver_approved_suffix');
                    $assignedUsers = [$details['obs_assigner_id']];
                } else {
                    $notificationMessage .= __('observation.notif_approver_rejected_suffix');
                    $verifier      = getMulEmpIds($Permission['verifier']);
                    $assignedUsers = array_unique($verifier);
                }
                $officer_email = getUseremail($assignedUsers);
                Mail::to($officer_email)->queue(new observationPCApproval($details));
                $notificationData = [
                    'notification_type'    => 1,
                    'module_type'          => 1,
                    'notification_message' => $message,
                    'mobile_notification'  => json_encode([
                        'title'   => $message,
                        'message' => $notificationMessage,
                        'icon'    => $img,
                        'module'  => 1,
                        'style'   => 'font-size: 1rem;',
                    ]),
                    'web_link'      => admin_url('observation/view/' . encryptId($notfid)),
                    'assigned_user' => implode(',', $assignedUsers),
                    'updated_by'    => Auth::id(),
                    'created_by'    => Auth::id(),
                ];
                notificationSave($notificationData);
                Session::flash('success', __('observation.bbs_status_updated'));
            } catch (Exception $ex) {
                dd($ex);
                Session::flash('error', __('observation.something_went_wrong'));
            }
            return redirect(admin_url('observation/list'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', __('observation.something_went_wrong'));
            return redirect(admin_url('observation/list'));
        }
    }
   public function Pdf(Request $request)
    {
        try {
            $obs_auto_id          = decryptId($request->obs_auto_id);
            $observationData      = $this->observation->find($obs_auto_id);
            $observation_category = $this->observation_category->find($observationData->obs_cat_id);
            $hse_type             = $this->observation_activities->where('hse_id', $observationData->obs_type_id)->pluck('hse_type')->first();
            $image                = $this->Obs_images->view($obs_auto_id);
            $risk_rating = [
                '1' => __('observation.risk_low'),
                '2' => __('observation.risk_medium'),
                '3' => __('observation.risk_high'),
                ''  => '',
            ];
            $risk_ratingdropdown = $risk_rating;
            $risk_name           = $risk_rating[$observationData->obs_risk_id] ?? __('observation.risk_unknown');
            $employeeList        = $this->employee->getEmployeesByRole();
            $obslogstatus        = $this->ObsEscalation_log->selectData($obs_auto_id);
            $obscastatus         = $this->ObsAction_log->selectOne($obs_auto_id);
            $actionimage         = $this->Obs_images->actionimg($obs_auto_id);
            $getObsApproval      = $this->ObsApproval_log->actionviewdata($obs_auto_id);
            $getObsfinalApproval = $this->ObsApproval_log->finalactionviewdata($obs_auto_id);
            $data = [
                'observationData'     => $observationData,
                'risk_rating'         => $risk_name,
                'risk_ratingdropdown' => $risk_ratingdropdown,
                'observationtype'     => $hse_type,
                'image'               => $image,
                'observationcat'      => $observation_category->hse_cat ?? '',
                'employeeList'        => $employeeList,
                'obslogstatus'        => $obslogstatus,
                'actionimage'         => $actionimage,
                'getObsApproval'      => $getObsApproval,
                'obscastatus'         => $obscastatus,
                'getObsfinalApproval' => $getObsfinalApproval,
                'pagetitle'           => __('observation.bbs_report_title'),
            ];
            $property = [
                'tempDir' => public_path('pdf/temp/'),
                'mode' => 'utf-8',
                'format' => 'A4',
                'default_font' => 'dejavusans',
                'directionality' => app()->getLocale() == 'ar' ? 'rtl' : 'ltr',
            ];
            $mpdf = new \Mpdf\Mpdf($property);
            $mpdf->setAutoTopMargin = 'stretch';
            $view = view('admin.observation.action_pdf', $data);
            $html = $view->render();
            $mpdf->autoScriptToLang = true;
            $mpdf->autoLangToFont = true;
            $mpdf->WriteHTML($html);
            $filename = __('observation.filename_obs') . '.pdf';
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
            dd($ex);
        }
    }
    public function task_overdue_status_update()
    {
        try {
            $currentDate = todayDbdate();
            $task_data   = $this->observation
                ->where('obs_assigner_target_date', '<', $currentDate)
                ->whereIn('obs_app_status', [4, 7])
                ->where(function ($query) use ($currentDate) {
                    $query->whereNull('cron_sent_date')
                        ->orWhere('cron_sent_date', '!=', $currentDate);
                })
                ->get();
            if (!$task_data->isEmpty()) {
                foreach ($task_data as $task) {
                    $taskDetails = [
                        'obs_auto_id'    => $task->obs_auto_id,
                        'obs_id'         => $task->obs_id,
                        'obs_reporter_id' => $task->obs_reporter_id,
                        'target_date'    => $task->target_date,
                        'obs_assigner_id' => $task->obs_assigner_id,
                    ];
                    $officer_email = getsingleUseremail($taskDetails['obs_reporter_id']);
                    Mail::to($officer_email)->queue(new CronObsEmail($taskDetails));
                    // Notification
                    $message          = __('observation.notif_bbs_overdue');
                    $img              = asset('assets/images/notifcation.png');
                    $notificationData = [
                        'notification_type'    => 1,
                        'module_type'          => 1,
                        'notification_message' => $message,
                        'mobile_notification'  => json_encode([
                            'title'   => $message,
                            'message' => __('observation.overdue_bbs_text')
                                . getUsername($task['obs_reporter_id'])
                                . __('observation.assigned_to_text')
                                . getUsername($task['obs_assigner_id'])
                                . __('observation.previous_target_date_text')
                                . Displaydatetimeformat($task['obs_assigner_target_date'])
                                . __('observation.update_target_date_text'),
                            'icon'    => $img,
                            'module'  => 1,
                            'style'   => 'font-size: 1rem;',
                        ]),
                        'web_link'      => admin_url('observation/view/' . encryptId($task->obs_auto_id)),
                        'assigned_user' => $task['obs_reporter_id'],
                        'created_by'    => Auth::id(),
                    ];
                    notificationSave($notificationData);
                    $this->ObsEscalation_log->cronstore($taskDetails, $officer_email);
                    $this->observation->cronststus($taskDetails);
                }
            }
            Session::flash('success', __('observation.bbs_overdue_processed'));
        } catch (Exception $ex) {
            report($ex);
            Session::flash('error', __('observation.something_went_wrong_retry'));
        }
        return redirect(admin_url('observation/list'));
    }
}
