<?php
namespace App\Http\Controllers\Policy_Management;
use Illuminate\Support\Carbon;
use App\Models\Policy_Management\Masters\Policy_Category_Master;
use App\Models\Policy_Management\Masters\Policy_Type_Master;
use App\Models\Policy_Management\Masters\Policy_Version_Master;
use App\Models\Policy_Management\Policy\Policy_Main_Model;
use App\Models\Policy_Management\Policy\Poli_Ref_Upl;
use App\Models\Policy_Management\Policy\Poli_Vers_Upl;
use App\Models\Policy_Management\Policy\Poli_Schedule_Approval_Log;
use App\Models\Policy_Management\Policy\Policy_Assign_Model;
use App\Models\Admin\Master\Company;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Spatie\SimpleExcel\SimpleExcelWriter;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Session;
use Exception;
use DataTables;
use Response;
use App\Mail\Policy\AssignStoreAndUpdateEmail;
use App\Mail\Policy\CronExpireEmail;
use Illuminate\Support\Facades\Mail;
class Policy_Assign_Controller extends Controller
{
    private $poli_cat;
    private $poli_type;
    private $version;
    private $company;
    private $policymain;
    private $policyrefupl;
    private $polyverupl;
    private $polyapplog;
    private $polyassign;
    public function __construct()
    {
        $this->poli_cat = new Policy_Category_Master;
        $this->poli_type = new Policy_Type_Master;
        $this->company = new Company();
        $this->version = new Policy_Version_Master();
        $this->policymain = new Policy_Main_Model();
        $this->policyrefupl = new Poli_Ref_Upl();
        $this->polyverupl = new Poli_Vers_Upl();
        $this->polyapplog = new Poli_Schedule_Approval_Log();
        $this->polyassign = new Policy_Assign_Model();
    }
    public function index(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data = $this->polyassign->list();
                    $datatables = Datatables::of($data['data'])
                        ->addIndexColumn()
                        ->addColumn('created_date', function ($row) {
                            return Displaydateformat($row->created_at);
                        })
                        ->editColumn('status_text', function ($row) {
                            return $row->status_text;
                        })
                        ->addColumn('action', function ($row) {
                            $Permission = PERMIS;
                            $user_id = Auth::id();
                            $user_type = Auth::user()->role;
                            $isOwner = ($row->reported_by == $user_id);
                            $isSuperAdmin = in_array($user_type, $Permission['view_supadmin']);
                            $btn = '';
                            if (
                                CheckUserPermission('edit') &&
                                $row->operational_status == 2 &&
                                ($isOwner || $isSuperAdmin)
                            ) {
                                $btn .= '<a href="' . admin_url('policy/assignpolicy/edit/' . encryptId($row->assign_auto_id)) . '"
                                    title="Edit">
                                    <i class="fa-solid fa-pen-to-square text-info"></i>
                                    </a>';
                            }
                            if (CheckUserPermission('view')) {
                                $btn .= '<a href="' . admin_url('policy/assignpolicy/view/' . encryptId($row->assign_auto_id)) . '" class=" " title="View"><i class="fa-solid fa-eye text-info"></i> ';
                            }
                            if (CheckUserPermission('delete')) {
                                $btn .= '<a href="javascript:void(0);"  data-id="' . encryptId($row->assign_auto_id) .  '" class="recordDelete1" title="Delete"><i class="fa-solid fa-trash text-danger" ></i></i></a> ';
                            }
                            return $btn;
                        })
                        ->rawColumns(['action', 'created_date','status_text'])
                        ->setFilteredRecords($data['filter_records'])
                        ->setTotalRecords($data['total_records'])
                        ->skipPaging()
                        ->make(true);
                    return $datatables;
                } catch (Exception $ex) {
                    dd($ex);
                    return response()->json(['status' => 'error', 'msg' => __('policy.try_after_some_time')], 406);
                }
            }
        }
        $companyList  = $this->company->CompanyList();
        $data = array(
            'companyList' => $companyList,
            'company' => $request->get('company'),
            'location' => $request->get('location'),
            'unit' => $request->get('unit'),
            'department' => $request->get('department'),
            'start_date' => $request->get('start_date'),
            'end_date' => $request->get('end_date'),
            'month' => $request->get('month'),
            'opertional_status' => $request->get('opertional_status'),
            'delete_url' =>admin_url('policy/assignpolicy/delete')
        );
        return view('policy_management.assign.list', $data);
    }
    public function Add()
    {
        try {
            $companyList  = $this->company->select('id', 'company_name')->where('status', '1')->get();
            $PolicyList  = $this->poli_type->select('id', 'policy_type')->where('status', '1')->get();
            $PolicyName = $this->policymain
            ->select('id', 'policy_name')
            ->where('operational_status', 2)
            ->where('status', 1)
            ->get();
            $PolicyCat  = $this->poli_cat->select('id', 'category')->where('status', '1')->get();
            $user_id = Auth::id();
            $currentDateTime = Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');
            $username = getUserRoleName($user_id);
            $data = array(
                'companyList' => $companyList,
                'user_id' => $user_id,
                'currentDateTime' => $currentDateTime,
                'username' => $username,
                'PolicyList' => $PolicyList,
                'PolicyCat' => $PolicyCat,
                'PolicyName' => $PolicyName,
            );
            return view('policy_management.assign.add', $data);
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function Store(Request $request)
    {
        try {
            $rules = [
                'cont_company' => 'required',
                'cont_location' => 'required',
                'cont_unit' => 'required',
                'cont_dept' => 'required',
                'policyname' => 'required',
                'policy_type' => 'required',
                'category' => 'required',
                'start_date' => 'required',
                'end_date' => 'required',
            ];
          $messages = [
                'cont_company.required' => __('policy.company_required'),
                'cont_location.required' => __('policy.location_required'),
                'cont_unit.required' => __('policy.unit_required'),
                'cont_dept.required' => __('policy.department_required'),
                'category.required' => __('policy.policy_category_required'),
                'policyname.required' => __('policy.policy_name_required'),
                'policy_type.required' => __('policy.policy_type_required'),
                'start_date.required' => __('policy.start_date_required'),
                'end_date.required' => __('policy.end_date_required'),
                 ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $assigndata = $this->polyassign->store();
                  $details = [
                    'assign_auto_id' => $assigndata['assign_auto_id'],
                    'company_id' => $assigndata['company_id'],
                    'location_id' => $assigndata['location_id'],
                    'unit_id' => $assigndata['unit_id'],
                    'department_id' => $assigndata['department_id'],
                    'policy_name' => $assigndata['policy_name'],
                    'policy_cat' => $assigndata['policy_cat'],
                    'policy_type' => $assigndata['policy_type'],
                    'start_date' => $assigndata['start_date'],
                    'end_date' => $assigndata['end_date'],
                    'reported_by' => $assigndata['reported_by'],
                    'reported_date' => $assigndata['reported_date'],
                    'departments' => $assigndata['departments'],
                    'employees' => $assigndata['employees'],
                    'UpdateorCreate' => 1,
                ];
                $reporter = (array) $assigndata['reported_by'];
                $emplist  = is_array($assigndata['employees'])
                    ? $assigndata['employees']
                    : explode(',', $assigndata['employees']); // convert string to array if CSV
                $assignedUsers = array_unique(array_merge($reporter, $emplist));
                $officer_email = getUseremail($assignedUsers);
                if (!is_array($officer_email)) {
                    $officer_email = explode(',', $officer_email);
                }
                $officer_email = array_unique(array_map('trim', $officer_email));
                Mail::to($officer_email)->queue(
                    new AssignStoreAndUpdateEmail($details)
                );
                $notfid = $assigndata['assign_auto_id'];
                $message = __('policy.assigned_title');
                $img = asset('assets/images/notifcation.png');
                $notificationData = array(
                    'notification_type' => 1,
                    'module_type' => 12,
                    'notification_message' => $message,
                    'mobile_notification' => json_encode(value: array(
                        'title' => $message,
                       'message' => __('policy.assigned_message', [ 'user' => getUsername($assigndata['reported_by']), 'date' => displaydateformat($assigndata['reported_date']), ]),
                        'icon' => $img,
                        'module' => 1,
                        'style' => 'font-size: 1rem;'
                    )),
                    'web_link' => admin_url('policy/assignpolicy/view/' . encryptId($notfid)),
                    'assigned_user' => implode(',', [$assigndata['reported_by'], $assigndata['employees']]),
                    'created_by' => Auth::id(),
                );
                notificationSave($notificationData);
                Session::flash('success', __('policy.create_success'));
            } catch (Exception $ex) {
                dd($ex);
                Session::flash('error', __('policy.something_wrong'));
            }
            return redirect(admin_url('policy/assignpolicy'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', __('policy.something_wrong'));
            return redirect(admin_url('policy/assignpolicy'));
        }
    }
    public function Delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->polyassign->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => __('policy.assign_delete_success')], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => __('policy.try_after_some_time')], 406);
        }
    }
    public function Edit(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $AssignPolicyData  = $this->polyassign->select('*')->where('status', '1')
            ->where('assign_auto_id', $id)
            ->first();
             $PolicyData  = $this->policymain->select('*')->where('status', '1')
                ->where('id', $AssignPolicyData->policy_name)
                ->get();
            $PolicyCat  = $this->poli_cat->select('id', 'category')->where('status', '1')->get();
            $companyList  = $this->company->select('id', 'company_name')->where('status', '1')->get();
            $user_id = Auth::id();
            $currentDateTime = Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');
            $selectedcompany = $AssignPolicyData->company_id;
            $selectedLocation = $AssignPolicyData->location_id;
            $selecteddepartment = $AssignPolicyData->department_id;
            $selectedEmployee = explode(',', $AssignPolicyData->employees);
            $selectedDepartment = explode(',', $AssignPolicyData->departments);
            $decryptedDepartments = array_map('encryptId', $selectedDepartment);
            $username = getUserRoleName($user_id);
            $data = array(
                'AssignPolicyData' => $AssignPolicyData,
                'selectedcompany' => $selectedcompany,
                'selectedlocation' => $selectedLocation,
                'selecteddepartment' => $selecteddepartment,
                'selectedEmployee' => $selectedEmployee,
                'decryptedDepartments' => $decryptedDepartments,
                'PolicyCat' => $PolicyCat,
                'companyList' => $companyList,
                'PolicyData' => $PolicyData,
                'user_id' => $user_id,
                'currentDateTime' => $currentDateTime,
                'username' => $username,
            );
            return view('policy_management.assign.edit', $data);
        } catch (Exception $error) {
            dd($error);
            report($error->getMessage());
        }
    }
    public function update(Request $request)
    {
        try {
            $id = decryptId($request->assignmainid);
            $rules = [
                'cont_company' => 'required',
                'cont_location' => 'required',
                'cont_unit' => 'required',
                'cont_dept' => 'required',
                'policyname' => 'required',
                'policy_type' => 'required',
                'category' => 'required',
                'start_date' => 'required',
                'end_date' => 'required',
            ];
             $messages = [
                'cont_company.required' => __('policy.company_required'),
                'cont_location.required' => __('policy.location_required'),
                'cont_unit.required' => __('policy.unit_required'),
                'cont_dept.required' => __('policy.department_required'),
                'category.required' => __('policy.policy_category_required'),
                'policyname.required' => __('policy.policy_name_required'),
                'policy_type.required' => __('policy.policy_type_required'),
                'start_date.required' => __('policy.start_date_required'),
                'end_date.required' => __('policy.end_date_required'),
                 ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            $this->polyassign->updates($id);
            $assigndata= $this->polyassign->select('*')->where('status', '1')
                            ->where('assign_auto_id', $id)
                            ->first();
                    $details = [
                    'assign_auto_id' => $assigndata['assign_auto_id'],
                    'company_id' => $assigndata['company_id'],
                    'location_id' => $assigndata['location_id'],
                    'unit_id' => $assigndata['unit_id'],
                    'department_id' => $assigndata['department_id'],
                    'policy_name' => $assigndata['policy_name'],
                    'policy_cat' => $assigndata['policy_cat'],
                    'policy_type' => $assigndata['policy_type'],
                    'start_date' => $assigndata['start_date'],
                    'end_date' => $assigndata['end_date'],
                    'reported_by' => $assigndata['reported_by'],
                    'reported_date' => $assigndata['reported_date'],
                    'departments' => $assigndata['departments'],
                    'employees' => $assigndata['employees'],
                ];
                $reporter = (array) $assigndata['reported_by'];
                $emplist  = is_array($assigndata['employees'])
                    ? $assigndata['employees']
                    : explode(',', $assigndata['employees']); // convert string to array if CSV
                $assignedUsers = array_unique(array_merge($reporter, $emplist));
                $officer_email = getUseremail($assignedUsers);
                if (!is_array($officer_email)) {
                    $officer_email = explode(',', $officer_email);
                }
                $officer_email = array_unique(array_map('trim', $officer_email));
                Mail::to($officer_email)->queue(
                    new AssignStoreAndUpdateEmail($details)
                );
                $notfid = $assigndata['assign_auto_id'];
                $message = __('policy.updated_title');
                $img = asset('assets/images/notifcation.png');
                $notificationData = array(
                    'notification_type' => 1,
                    'module_type' => 12,
                    'notification_message' => $message,
                    'mobile_notification' => json_encode(value: array(
                        'title' => $message,
                       'message' => __('policy.updated_message', [ 'user' => getUsername($assigndata['reported_by']), 'date' => displaydateformat($assigndata['reported_date']), ]),
                        'icon' => $img,
                        'module' => 1,
                        'style' => 'font-size: 1rem;'
                    )),
                    'web_link' => admin_url('policy/assignpolicy/view/' . encryptId($notfid)),
                    'assigned_user' => implode(',', [$assigndata['reported_by'], $assigndata['employees']]),
                    'created_by' => Auth::id(),
                );
                notificationSave($notificationData);
            Session::flash('success', __('policy.update_success'));
            return redirect(admin_url('policy/assignpolicy'));
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
            Session::flash('error', __('policy.something_wrong'));
            return redirect(admin_url('policy/assignpolicy'));
        }
    }
    public function exportPdf(Request $request)
    {
        try {
            $allData = $this->polyassign->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('policy.no_data_found'));
            }
            $header = [
                __("common.sno"),
               __('policy.policy_name'),
                __('policy.policy_type'),
                __('common.company_name'),
                __('common.loc_name'),
                __('common.unit_name'),
                __('common.dept_name'),
                __('common.status'),
                __("common.created_date"),
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => __('policy.assign_policy'),
            );
            $property = [
                'tempDir' => public_path('pdf/temp/'),
                'mode' => 'utf-8',
                'format' => 'A4',
                'default_font' => 'dejavusans',
                'directionality' => app()->getLocale() == 'ar' ? 'rtl' : 'ltr'
            ];
            $mpdf = new \Mpdf\Mpdf($property);
            $mpdf = \App\Services\Pdf\PdfService::make([
                'directionality' => app()->getLocale() == 'ar' ? 'rtl' : 'ltr',
            ]);
            $mpdf->setAutoTopMargin = 'stretch';
            $mpdf->SetWatermarkText("NEOEHS", 0.2, 45);
            $mpdf->showWatermarkText = true;
            $view = view('policy_management.assign.export_pdf', $data);
            $html = $view->render();
            $mpdf->autoScriptToLang = true;
            $mpdf->autoLangToFont = true;
            $mpdf->WriteHTML($html);
            $filename = __('policy.assign_policy') . '.pdf';
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function ExportExcel(Request $request)
    {
        try {
            $allData = $this->polyassign->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('policy.no_data_found'));
            }
            $header = [
                 __("common.sno"),
                __('policy.policy_name'),
                __('policy.policy_type'),
                __('common.company_name'),
                __('common.loc_name'),
                __('common.unit_name'),
                __('common.dept_name'),
                __('common.status'),
                __("common.created_date"),
            ];
              if (app()->getLocale() == 'ar') {
                $header = array_reverse($header);
            }
            $i = 1;
            foreach ($allData as $data) {
                $export = [];
                $export[] =  $i;
                $export[] =  $data->policy_name;
                $export[] =  $data->policy_type;
                $export[] =  $data->company_name;
                $export[] =  $data->location_name;
                $export[] =  $data->unit_name;
                $export[] =  $data->department_name;
                $export[] =  strip_tags($data->status_text);
                $export[] =  Displaydateformat($data->created_at);
                 if (app()->getLocale() == 'ar') {
                    $export = array_reverse($export);
                }
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload(__('policy.assign_policy') . '.xlsx')
                ->addHeader($header)
                ->addRows(
                    $exportData
                );
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
        }
    }
    public function view(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $AssignPolicyData  = $this->polyassign->select('*')->where('status', '1')
                ->where('assign_auto_id', $id)
                ->first();
            $data = array(
                'AssignPolicyData' => $AssignPolicyData,
            );
            return view('policy_management.assign.view', $data);
        } catch (Exception $error) {
            dd($error);
            report($error->getMessage());
        }
    }
public function task_expire_status_update()
{
    try {
        $currentDate = todayDbdate();
        $task_data = $this->polyassign
            ->where('end_date', '<',  $currentDate)
            ->whereIn('operational_status', [1])
            ->where(function ($query) use ($currentDate) {
                $query->whereNull('cron_sent_data')
                      ->orWhere('cron_sent_data', '!=', $currentDate);
            })
            ->get();
        if (!$task_data->isEmpty()) {
            foreach ($task_data as $task) {
                $taskDetails = [
                    'assign_auto_id' => $task->assign_auto_id,
                    'company_id' => $task->company_id,
                    'location_id' => $task->location_id,
                    'unit_id' => $task->unit_id,
                    'department_id' => $task->department_id,
                    'reported_by' => $task->reported_by,
                    'start_date' => $task->start_date,
                    'end_date' => $task->end_date,
                    'employees' => $task->employees,
                ];
                $officer_email = getUseremail($taskDetails['reported_by']);
                Mail::to($officer_email)->queue(new CronExpireEmail($taskDetails));
                // Send notification
                $message = 'The Assigned Policy is Expired. Please update the End date.';
                $img = asset('assets/images/notifcation.png');
                $notificationData = [
                    'notification_type' => 1,
                    'module_type' => 12,
                    'notification_message' => $message,
                    'mobile_notification' => json_encode([
                        'title' => $message,
                        'message' => 'An Assigned Policy reported by ' . getUsername($task['reported_by'])  . '. The previous End date was ' . Displaydateformat($task['end_date']) . '. Please update the End date and reassign the employee.',
                        'icon' => $img,
                        'module' => 1,
                        'style' => 'font-size: 1rem;'
                    ]),
                    'web_link' => admin_url('policy/assignpolicy/edit/' . encryptId($task->assign_auto_id)),
                    'assigned_user' => $task['reported_by'],
                    'created_by' => Auth::id(),
                ];
                notificationSave($notificationData);
                $this->polyapplog->cronstore(
                    $taskDetails,
                    $officer_email,
                );
                $taskdataupdate = $this->polyassign->cronststus($taskDetails);
            }
        }
        Session::flash('success', __('policy.cron_success'));
    } catch (Exception $ex) {
        report($ex);
        Session::flash('error', __('policy.something_wrong'));
    }
    return redirect(admin_url('policy/assignpolicy'));
}
}
