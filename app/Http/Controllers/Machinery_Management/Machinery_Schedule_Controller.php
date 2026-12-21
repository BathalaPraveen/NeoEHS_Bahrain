<?php
namespace App\Http\Controllers\Machinery_Management;
use App\Http\Controllers\Controller;
use App\Mail\Audit\CronAtarEmail;
use App\Mail\Machinary_Management\CronScheEmail;
use App\Mail\Machinary_Management\ScheApprovalEmail;
use App\Mail\Machinary_Management\ScheduleApproverEmail;
use App\Mail\Machinary_Management\ScheduleRejectEmail;
use App\Mail\Machinary_Management\ScheduleReportEmail;
use App\Mail\Machinary_Management\ScheduleReviewerEmail;
use App\Mail\Machinary_Management\ScheduleStoreAndUpdateEmail;
use App\Mail\Machinary_Management\ScheduleVerifierEmail;
use App\Models\Admin\EmployeeManagement\Employee;
use App\Models\Admin\Master\Company;
use App\Models\Admin\Master\Department;
use App\Models\Admin\Master\Location;
use App\Models\Admin\Master\Unit;
use App\Models\Machinery_Management\Mach_Images;
use App\Models\Machinery_Management\Mach_Machinery_Model;
use App\Models\Machinery_Management\Mach_Schedule_Approval_Log;
use App\Models\Machinery_Management\Mach_Schedule_Model;
use App\Models\Machinery_Management\Mach_Schedule_Report;
use App\Models\Machinery_Management\Mach_Supplier_Model;
use App\Models\Machinery_Management\Maintenance_Type_Model;
use App\Models\Machinery_Management\ScheduleStatus;
use App\Models\Machinery_Management\Spare_Parts_Model;
use DataTables;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Response;
use Spatie\SimpleExcel\SimpleExcelWriter;
class Machinery_Schedule_Controller extends Controller
{
    private $maintenance_type;
    private $sparepart;
    private $supplier;
    private $company;
    private $location;
    private $unit;
    private $department;
    private $machine;
    private $machimgs;
    private $employee;
    private $schedule;
    private $schedulereport;
    private $schedulestatus;
    private $approvallog;
    public function __construct()
    {
        $this->maintenance_type = new Maintenance_Type_Model;
        $this->sparepart = new Spare_Parts_Model;
        $this->supplier = new Mach_Supplier_Model;
        $this->company = new Company();
        $this->location = new Location();
        $this->unit = new Unit();
        $this->department = new Department();
        $this->machine = new Mach_Machinery_Model();
        $this->machimgs = new Mach_Images();
        $this->employee = new Employee();
        $this->schedule = new Mach_Schedule_Model();
        $this->schedulereport = new Mach_Schedule_Report();
        $this->schedulestatus = new ScheduleStatus();
        $this->approvallog = new Mach_Schedule_Approval_Log();
    }
    public function index(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data = $this->schedule->list();
                    //  dd( $data );
                    $datatables = Datatables::of($data['data'])
                        ->addIndexColumn()
                        ->addColumn('created_date', function ($row) {
                            return Displaydateformat($row->created_at);
                        })
                        ->addColumn('maintenance_date', function ($row) {
                            return Displaydateformat($row->maintenance_date);
                        })
                        ->addColumn('engineer_name', function ($row) {
                            return getUsername($row->engineer_name);
                        })
                        ->editColumn('status_text', function ($row) {
                            return $row->status_text;
                        })
                        ->addColumn('action', function ($row) {
                            $btn = '';
                            if (CheckUserPermission('edit') && (int) $row->opertional_status === MACH_SCHE_STATUS['OVERDUE']) {
                                $btn .= '<a href="' . admin_url('machinary/schedule/edit/' . encryptId($row->id)) . '"
                                    title="' . __('common.edit') . '">
                                    <i class="fa-solid fa-pen-to-square text-info"></i>
                                </a>';
                            }
                            if (CheckUserPermission('view')) {
                                $btn .= '<a href="' . admin_url('machinary/schedule/view/' . encryptId($row->id)) . '" class=" " title="' . __('common.view') . '"><i class="fa-solid fa-eye text-info"></i> ';
                            }
                            if (CheckUserPermission('delete')) {
                                $btn .= '<a href="javascript:void(0);"  data-id="' . encryptId($row->id) .  '" class="recordDelete1" title="' . __('common.delete') . '"><i class="fa-solid fa-trash text-danger" ></i></i></a> ';
                            }
                            $btn .= '<a href="' . admin_url('machinary/schedule/pdf/' . encryptId($row->id)) . '" class="" title="' . __('common.pdf') . '"><i class="fas fa-file-pdf"></i></a>';
                            return $btn;
                        })
                        ->rawColumns(['action', 'created_date', 'maintenance_date', 'engineer_name', 'status_text'])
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
        $MachineList  = $this->machine->select('id', 'machine_name')->where('status', '1')->get();
        $EmployeeList  =  $this->employee->getEmployeesByRole();
        $MantenacetypeList  = $this->maintenance_type->select('id', 'maintenance_type')->where('maintenance_status', '1')->get();
        $schedule_status  = $this->schedulestatus
            ->select('status_id', 'status_text')
            ->where('status', '1')
            ->get()
            ->map(function ($item) {
                $item->status_text = strip_tags($item->status_text);
                return $item;
            });
        $reviewerEmployees = $this->stageEmployees('reviewer');
        $verifierEmployees = $this->stageEmployees('verifier');
        $approverEmployees = $this->stageEmployees('approver');
        $data = array(
            'MachineList' => $MachineList,
            'EmployeeList' => $EmployeeList,
            'MantenacetypeList' => $MantenacetypeList,
            'schedule_status' => $schedule_status,
            'reviewerEmployees' => $reviewerEmployees,
            'verifierEmployees' => $verifierEmployees,
            'approverEmployees' => $approverEmployees,
            'company' => $request->get('company'),
            'location' => $request->get('location'),
            'unit' => $request->get('unit'),
            'department' => $request->get('department'),
            'start_date' => $request->get('start_date'),
            'end_date' => $request->get('end_date'),
            'month' => $request->get('month'),
            'opertional_status' => $request->get('opertional_status'),
            'delete_url' => admin_url('machinary/schedule/delete'),
        );
        return view('machinery_management.schedule.list', $data);
    }
    public function Add()
    {
        try {
            $MachineList  = $this->machine->select('id', 'machine_name')->where('status', '1')->get();
            $MantenacetypeList  = $this->maintenance_type->select('id', 'maintenance_type')->where('maintenance_status', '1')->get();
            $EmployeeList  =  $this->employee->getEmployeesByRole();
            $scheduleuniq = getsequence('schedule');
            $user_id = Auth::id();
            $currentDateTime = Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');
            $username = getUserRoleName($user_id);
            $data = array(
                'scheduleuniq' => $scheduleuniq,
                'user_id' => $user_id,
                'currentDateTime' => $currentDateTime,
                'username' => $username,
                'MachineList' => $MachineList,
                'MantenacetypeList' => $MantenacetypeList,
                'EmployeeList' => $EmployeeList,
            );
            return view('machinery_management.schedule.add', $data);
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function Store(Request $request)
    {
        try {
            $rules = [
                'engineer_name' => 'required|string|max:255',
                'machine_name' => 'required|string|max:255',
            ];
            $messages = [
                'engineer_name.required' => __('machinery.engineer_name_required'),
                'machine_name.required' => __('machinery.machine_name_required'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $id = $this->schedule->store();
                $notfid = $id['id'];
                $details = [
                    'id' => $id->id,
                    'schedule_un_id' => $id->schedule_un_id,
                    'reported_by' => $id->reported_by,
                    'machine_name' => $id->machine_name,
                    'maintenance_type' => $id->maintenance_type,
                    'maintenance_date' => $id->maintenance_date,
                    'schedule_desc' => $id->schedule_desc,
                    'created_at' => $id->created_at,
                    'UpdateorCreate' => 1,
                    'web_link' => admin_url('machinary/schedule/view/' . encryptId($notfid)),
                ];
                $officer_email = getUseremail($id->engineer_name);
                Mail::to($officer_email)->queue(new ScheduleStoreAndUpdateEmail($details));
                // Notification
                $message = __('machinery.schedule_created_notif');
                $img = asset('assets/images/notifcation.png');
                $notificationData = array(
                    'notification_type' => 1,
                    'module_type' => 11,
                    'notification_message' => $message,
                    'mobile_notification' => json_encode(value: array(
                        'title' => $message,
                        'message' => getUsername($details['reported_by']) . __('machinery.scheduled_on_text') . displaydateformat($details['created_at']) . __('machinery.and_maintenance_date_text') . Displaydateformat($details['maintenance_date']),
                        'icon' => $img,
                        'module' => 1,
                        'style' => 'font-size: 1rem;'
                    )),
                    'web_link' => ('machinary/schedule/view/' . encryptId($notfid)),
                    'assigned_user' => $id->engineer_name,
                    'created_by' => Auth::id(),
                );
                notificationSave($notificationData);
                Session::flash('success', __('common.created_success_msg'));
            } catch (Exception $ex) {
                dd($ex);
                Session::flash('error', __('common.something_went_wrong'));
            }
            return redirect(admin_url('machinary/schedule'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('machinary/schedule'));
        }
    }
    public function edit($id)
    {
        try {
            $type_id = decryptId($id);
            $scheduledata = $this->schedule->where('id', '=', $type_id)->first();
            $MachineList  = $this->machine->select('id', 'machine_name')->where('status', '1')->get();
            $MantenacetypeList  = $this->maintenance_type->select('id', 'maintenance_type')->where('maintenance_status', '1')->get();
            $EmployeeList  =  $this->employee->getEmployeesByRole();
            $scheduleuniq = getsequence('schedule');
            $user_id = Auth::id();
            $currentDateTime = Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');
            $username = getUserRoleName($user_id);
            //  dd( $scheduledata );
            $data = array(
                'scheduledata' => $scheduledata,
                'scheduleuniq' => $scheduleuniq,
                'user_id' => $user_id,
                'currentDateTime' => $currentDateTime,
                'username' => $username,
                'MachineList' => $MachineList,
                'MantenacetypeList' => $MantenacetypeList,
                'EmployeeList' => $EmployeeList,
            );
            return view('machinery_management.schedule.edit', $data);
        } catch (Exception $error) {
            dd($error);
            report($error->getMessage());
        }
    }
    public function update(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $rules = [
                'engineer_name' => 'required|string|max:255',
                'machine_name' => 'required|string|max:255',
            ];
            $messages = [
                'engineer_name.required' => __('machinery.engineer_name_required'),
                'machine_name.required' => __('machinery.machine_name_required'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            $this->schedule->updates();
            $notfid = $request->main_id;
            $updatedSchedule = $this->schedule->getscheduledata($notfid);
            $details = [
                'id' => $request->main_id,
                'schedule_un_id' => $updatedSchedule->schedule_un_id ?? $request->schedule_un_id,
                'reported_by' => $updatedSchedule->reported_by ?? $request->reported_by,
                'machine_name' => $updatedSchedule->machine_name ?? decryptId($request->machine_name),
                'maintenance_type' => $updatedSchedule->maintenance_type ?? decryptId($request->maintenance_type),
                'maintenance_date' => $updatedSchedule->maintenance_date ?? DBdateformat($request->maintenance_date),
                'schedule_desc' => $request->schedule_desc,
                'UpdateorCreate' => 2,
                'web_link' => admin_url('machinary/schedule/view/' . encryptId($notfid)),
            ];
            $officer_email = getUseremail($updatedSchedule->engineer_name ?? decryptId($request->engineer_name));
            Mail::to($officer_email)->queue(new ScheduleStoreAndUpdateEmail($details));
            // Notification
            $message = __('machinery.schedule_updated_notif');
            $img = asset('assets/images/notifcation.png');
            $notificationData = array(
                'notification_type' => 1,
                'module_type' => 11,
                'notification_message' => $message,
                'mobile_notification' => json_encode(value: array(
                    'title' => $message,
                    'message' => getUsername($details['reported_by']) . __('machinery.updated_scheduled_text') . __('machinery.and_the_maintenance_date_text') . Displaydateformat($details['maintenance_date']),
                    'icon' => $img,
                    'module' => 1,
                    'style' => 'font-size: 1rem;'
                )),
                'web_link' => ('machinary/schedule/view/' . encryptId($notfid)),
                'assigned_user' => $updatedSchedule->engineer_name ?? decryptId($request->engineer_name),
                'created_by' => Auth::id(),
            );
            notificationSave($notificationData);
            Session::flash('success', __('common.updated_success_msg'));
            return redirect(admin_url('machinary/schedule'));
        } catch (Exception $ex) {
            report($ex);
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('machinary/schedule'));
        }
    }
    /**
     * Generates and downloads a detailed PDF report for a single machinery schedule row.
     */
    public function Pdf($id)
    {
        try {
            $scheduleId = decryptId($id);
            $listScheduledata = $this->schedule->getscheduledata($scheduleId);
            if (!$listScheduledata) {
                return redirect()->back()->with('error', __('common.data_not_found'));
            }
            $ScheduleReportdata = $this->schedulereport->getschedulereportdata($scheduleId);
            $ApprovalLogData = $this->approvallog->approvelogdata($scheduleId);
            [$reviewerLogs, $verifierLogs, $approverLogs] = $this->splitStageLogs($ApprovalLogData);
            $warrantyTypes = [
                1 => __('machinery.days'),
                2 => __('machinery.week'),
                3 => __('machinery.month'),
                4 => __('machinery.year'),
            ];
            $AlertFormate = [
                1 => __('machinery.e_mail'),
                2 => __('machinery.sms'),
            ];
            $data = [
                'listScheduledata' => $listScheduledata,
                'ScheduleReportdata' => $ScheduleReportdata,
                'reviewerLogs' => $reviewerLogs,
                'verifierLogs' => $verifierLogs,
                'approverLogs' => $approverLogs,
                'warrantyTypes' => $warrantyTypes,
                'AlertFormate' => $AlertFormate,
                'pagetitle' => __('machinery.schedule_details'),
            ];
            $mpdf = \App\Services\Pdf\PdfService::make([
                'directionality' => app()->getLocale() == 'ar' ? 'rtl' : 'ltr',
            ]);
            $mpdf->setAutoTopMargin = 'stretch';
            $view = view('machinery_management.schedule.action_pdf', $data);
            $html = $view->render();
            $mpdf->autoScriptToLang = true;
            $mpdf->autoLangToFont = true;
            $mpdf->WriteHTML($html);
            $filename = ($listScheduledata->schedule_un_id ?: __('machinery.schedule')) . '.pdf';
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
            return redirect()->back()->with('error', __('common.tryafter'));
        }
    }

    public function exportPdf(Request $request)
    {
        try {
            $allData = $this->schedule->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __("machinery.schedule_id"),
                __("machinery.machine_name"),
                __("machinery.engineer_name"),
                __("machinery.maintenance_date"),
                __("machinery.maintenance_type"),
                __("common.reviewer"),
                __("machinery.reviewed_date_time"),
                __("common.verifier"),
                __("machinery.verified_date_time"),
                __("common.approver"),
                __("machinery.approved_date_time"),
                __("common.status"),
                __("common.created_date")
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => __("machinery.schedule_details"),
            );
            $mpdf = \App\Services\Pdf\PdfService::make([
                'directionality' => app()->getLocale() == 'ar' ? 'rtl' : 'ltr',
            ]);
            $mpdf->setAutoTopMargin = 'stretch';
            $mpdf->SetWatermarkText("NEOEHS", 0.2, 45);
            $mpdf->showWatermarkText = true;
            // dd($header);
            $view = view('machinery_management.schedule.export_pdf', $data);
            $html = $view->render();
            if (app()->getLocale() != 'ar') {
                $mpdf->autoScriptToLang = true;
                $mpdf->autoLangToFont = true;
            }
            $mpdf->WriteHTML($html);
            $filename = __('machinery.schedule') . ".pdf";
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function ExportExcel(Request $request)
    {
        try {
            $allData = $this->schedule->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __("machinery.schedule_id"),
                __("machinery.machine_name"),
                __("machinery.engineer_name"),
                __("machinery.maintenance_date"),
                __("machinery.maintenance_type"),
                __("common.reviewer"),
                __("machinery.reviewed_date_time"),
                __("common.verifier"),
                __("machinery.verified_date_time"),
                __("common.approver"),
                __("machinery.approved_date_time"),
                __("common.status"),
                __("common.created_date")
            ];
            $i = 1;
            foreach ($allData as $data) {
                $export = [];
                $export[] =  $i;
                $export[] = $data->schedule_un_id ?? '-';
                $export[] = $data->machine_name ?? '-';
                $export[] = getUsername($data->engineer_name) ?? '-';
                $export[] = $data->maintenance_date ? Displaydateformat($data->maintenance_date) : '-';
                $export[] = $data->maintenance_type ?? '-';
                $export[] = $data->reviewed_by ?? '-';
                $export[] = $data->review_datetime ?? '-';
                $export[] = $data->verified_by ?? '-';
                $export[] = $data->verifier_datetime ?? '-';
                $export[] = $data->approved_by ?? '-';
                $export[] = $data->approve_datetime ?? '-';
                $export[] = strip_tags(getMachScheStatus($data->opertional_status) ?? '-');
                $export[] = $data->created_at ? Displaydateformat($data->created_at) : '-';
                if (app()->getLocale() == 'ar') {
                    $export = array_reverse($export);
                }
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload(__('machinery.schedule') . '.xlsx')
                ->addHeader($header)
                ->addRows(
                    $exportData
                );
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->schedule->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => __('machinery.schedule_deleted_success')], 200);
        } catch (Exception $ex) {
            dd($ex);
            return response()->json(['status' => 'error', 'msg' => __('common.tryafter')], 406);
        }
    }
    public function view(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $listScheduledata = $this->schedule->getscheduledata($id);
            $SparepartList  = $this->sparepart->select('id', 'sparepart_name')->where('status', '1')->get();
            $user_id = Auth::id();
            $user = Auth::user();
            $user_type = $user->role;
            $ScheduleReportdata = $this->schedulereport->getschedulereportdata($id);
            $ApprovalLogData = $this->approvallog->approvelogdata($id);
            [$reviewerLogs, $verifierLogs, $approverLogs] = $this->splitStageLogs($ApprovalLogData);
            $stageAccess = $this->stageAccess($listScheduledata->opertional_status ?? null);
            $warrantyTypes = [
                1 => __('machinery.days'),
                2 => __('machinery.week'),
                3 => __('machinery.month'),
                4 => __('machinery.year'),
            ];
            $AlertFormate = [
                1 => __('machinery.e_mail'),
                2 => __('machinery.sms'),
            ];
            $data = array(
                'listScheduledata' => $listScheduledata,
                'warrantyTypes' => $warrantyTypes,
                'AlertFormate' => $AlertFormate,
                'SparepartList' => $SparepartList,
                'user_id' => $user_id,
                'user' => $user,
                'user_type' => $user_type,
                'ApprovalLogData' => $ApprovalLogData,
                'reviewerLogs' => $reviewerLogs,
                'verifierLogs' => $verifierLogs,
                'approverLogs' => $approverLogs,
                'stageAccess' => $stageAccess,
                'ScheduleReportdata' => $ScheduleReportdata,
            );
            return view('machinery_management.schedule.view', $data);
        } catch (Exception $error) {
            dd($error);
            report($error->getMessage());
        }
    }

    /**
     * Submits initial spare parts report; transitions to In Progress or Waiting For Reviewer Approval.
     */
    public function Report(Request $request)
    {
        return $this->submitSparePartsReport($request, false);
    }

    /**
     * Updates spare parts report on an In Progress or Reviewer-Rejected schedule.
     */
    public function ReportUpdate(Request $request)
    {
        return $this->submitSparePartsReport($request, true);
    }

    /**
     * Shared handler for Engineer spare parts submission / resubmission.
     */
    private function submitSparePartsReport(Request $request, $isUpdate)
    {
        try {
            $rules = [
                'spare_part'   => 'required|array',
                'spare_part.*' => 'required',
                'status'       => 'required|in:' . MACH_SCHE_STATUS['IN_PROGRESS'] . ',' . MACH_SCHE_STATUS['WAITING_REVIEWER'],
            ];
            $messages = [
                'spare_part.required' => __('machinery.spare_part_required'),
                'status.required'     => __('machinery.status_required'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            $scheduleId = $request->sche_main_id;
            $schedule = $this->schedule->getscheduledata($scheduleId);
            if (!$schedule) {
                Session::flash('error', __('common.data_not_found'));
                return redirect(admin_url('machinary/schedule'));
            }
            $allowedReportStatuses = [
                MACH_SCHE_STATUS['SCHEDULED'],
                MACH_SCHE_STATUS['IN_PROGRESS'],
                MACH_SCHE_STATUS['REVIEWER_REJECTED'],
            ];
            $userRoleIds = getUserRoleId(Auth::id());
            $isEngineerOrSuper = (int) $schedule->engineer_name === (int) Auth::id()
                || !empty(array_intersect($userRoleIds, PERMIS['view_supadmin'] ?? []));
            if (!$isEngineerOrSuper || !in_array((int) $schedule->opertional_status, $allowedReportStatuses, true)) {
                Session::flash('error', __('master.unauthorized'));
                return redirect(admin_url('machinary/schedule'));
            }

            DB::transaction(function () use ($isUpdate) {
                $this->schedule->statusupdate();
                if ($isUpdate && $this->schedulereport->getschedulereportdata(request()->sche_main_id)) {
                    $this->schedulereport->reportupdate();
                } else {
                    $this->schedulereport->store();
                }
            });

            $spareParts = array_map('decryptId', $request->spare_part ?? []);
            $sparePartCsv = implode(',', $spareParts);
            $updatedSchedule = $this->schedule->getscheduledata($scheduleId);
            $webLink = admin_url('machinary/schedule/view/' . encryptId($scheduleId));

            if ((int) $request->status === MACH_SCHE_STATUS['WAITING_REVIEWER']) {
                $recipients = $this->stageRecipients('reviewer');
                $details = $this->buildStageMailDetails($updatedSchedule, $sparePartCsv, 'reviewer', $request->schedule_desc ?? '');
                $body = ($updatedSchedule->schedule_un_id ?? '') . ' - ' . __('machinery.waiting_for_reviewer_approval') . ' (' . getUsername(Auth::id()) . ')';
                $this->sendMachineryNotification(
                    $recipients,
                    new ScheduleReviewerEmail($details),
                    __('machinery.notif_waiting_reviewer_approval'),
                    $body,
                    $webLink
                );
            } else {
                $details = [
                    'id' => $scheduleId,
                    'reported_by' => $request->reported_by,
                    'spare_part' => $sparePartCsv,
                    'scheduled_by' => $request->scheduled_by,
                    'status' => $request->status,
                    'schedule_desc' => $request->schedule_desc,
                    'UpdateorCreate' => $isUpdate ? 2 : 1,
                    'web_link' => $webLink,
                ];
                $this->sendMachineryNotification(
                    [$schedule->reported_by],
                    new ScheduleReportEmail($details),
                    __('machinery.spare_part_listed_notif'),
                    getUsername($request->reported_by) . __('machinery.listed_spare_parts_text'),
                    $webLink
                );
            }
            Session::flash('success', $isUpdate ? __('common.updated_success_msg') : __('common.created_success_msg'));
            return redirect(admin_url('machinary/schedule'));
        } catch (Exception $ex) {
            report($ex);
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('machinary/schedule'));
        }
    }

    public function Approve(Request $request)
    {
        $schedule = $this->schedule->getscheduledata($request->sche_main_id);
        $status = $schedule ? (int) $schedule->opertional_status : 0;
        if (in_array($status, MACH_SCHE_FLOW['reviewer']['statuses'], true)) {
            return $this->handleStageApproval($request, 'reviewer');
        }
        if (in_array($status, MACH_SCHE_FLOW['verifier']['statuses'], true)) {
            return $this->handleStageApproval($request, 'verifier');
        }
        return $this->handleStageApproval($request, 'approver');
    }

    public function saveReviewerApprove(Request $request)
    {
        return $this->handleStageApproval($request, 'reviewer');
    }

    public function saveVerifierApprove(Request $request)
    {
        return $this->handleStageApproval($request, 'verifier');
    }

    public function saveApproverApprove(Request $request)
    {
        return $this->handleStageApproval($request, 'approver');
    }

    /**
     * Groups schedule approval logs into [reviewerLogs, verifierLogs, approverLogs].
     */
    private function splitStageLogs($logs)
    {
        $type = MACH_SCHE_LOG_TYPE;
        $groups = [
            [$type['REVIEWER_APPROVED'], $type['REVIEWER_REJECTED']],
            [$type['VERIFIER_APPROVED'], $type['VERIFIER_REJECTED']],
            [$type['APPROVER_APPROVED'], $type['APPROVER_REJECTED']],
        ];
        return array_map(function ($types) use ($logs) {
            return $logs->filter(fn ($log) => in_array((int) $log->approval_type_id, $types, true))->values();
        }, $groups);
    }

    /**
     * Stage => whether the logged in user can act on the schedule right now.
     */
    private function stageAccess($status)
    {
        $access = [];
        foreach (array_keys(MACH_SCHE_STAGE) as $stage) {
            $access[$stage] = Mach_Schedule_Model::canActOnStage($stage, $status);
        }
        return $access;
    }

    /**
     * Active employees holding a stage role in PERMIS for the list filter dropdowns.
     */
    private function stageEmployees($stage)
    {
        $roles = (array) (PERMIS[MACH_SCHE_STAGE[$stage]['role']] ?? []);
        return $this->employee->select('user_id', 'emp_name', 'user_role')->where('status', '2')->get()
            ->filter(function ($emp) use ($roles) {
                return !empty(array_intersect(array_map('trim', explode(',', (string) $emp->user_role)), $roles));
            })->values();
    }

    /**
     * Employees to notify for a workflow stage (active role holders in PERMIS).
     */
    private function stageRecipients($stage)
    {
        return getMulEmpIds((array) (PERMIS[MACH_SCHE_STAGE[$stage]['role']] ?? []));
    }

    /**
     * Queues email and saves web/mobile notifications for target employees.
     */
    private function sendMachineryNotification(array $userIds, $mailable, $message, $body, $webLink)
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
            'module_type' => 11,
            'notification_message' => $message,
            'mobile_notification' => json_encode([
                'title' => $message,
                'message' => $body,
                'icon' => asset('assets/images/notifcation.png'),
                'module' => 1,
                'style' => 'font-size: 1rem;',
            ]),
            'web_link' => $webLink,
            'assigned_user' => implode(',', $userIds),
            'created_by' => Auth::id(),
        ]);
    }

    /**
     * Builds email payload details for Machinery schedule stage & decision emails.
     */
    private function buildStageMailDetails($schedule, $sparePartCsv, $stage, $remarks = '')
    {
        return [
            'schedule_un_id' => $schedule->schedule_un_id ?? '',
            'machine_id' => $schedule->machine_name ?? null,
            'maintenance_id' => $schedule->maintenance_type ?? null,
            'maintenance_date' => $schedule->maintenance_date ?? null,
            'engineer_id' => $schedule->engineer_name ?? null,
            'scheduled_by' => $schedule->reported_by ?? null,
            'spare_part' => $sparePartCsv,
            'status_label' => strip_tags(getMachScheStatus($schedule->opertional_status ?? null)),
            'stage_label' => __('common.' . $stage),
            'action_by' => Auth::id(),
            'action_datetime' => now(),
            'remarks' => $remarks,
            'approve' => strtolower((string) request()->approve),
        ];
    }

    /**
     * Unified 3-level stage decision handler (Reviewer -> Verifier -> Approver).
     */
    private function handleStageApproval(Request $request, $stage)
    {
        $redirect = admin_url('machinary/schedule');
        try {
            $id = $request->sche_main_id;
            $schedule = $this->schedule->getscheduledata($id);
            if (!$schedule) {
                Session::flash('error', __('common.data_not_found'));
                return redirect($redirect);
            }
            if (!Mach_Schedule_Model::canActOnStage($stage, $schedule->opertional_status)) {
                Session::flash('error', __('master.unauthorized'));
                return redirect($redirect);
            }

            $remarksField = $request->has('sche_' . $stage . '_res') ? ('sche_' . $stage . '_res') : 'approve_des';
            $actionValue = strtolower((string) $request->approve);
            if ($actionValue === '' && strtolower((string) $request->reject) === MACH_SCHE_ACTION['REJECT']) {
                $actionValue = MACH_SCHE_ACTION['REJECT'];
            }
            $request->merge(['approve' => $actionValue]);

            $validator = Validator::make(
                $request->all(),
                [
                    'approve' => 'required|in:' . MACH_SCHE_ACTION['APPROVE'] . ',' . MACH_SCHE_ACTION['REJECT'],
                    $remarksField => 'required|string|min:3|max:255',
                ],
                [$remarksField . '.required' => __('machinery.remarks_required')]
            );
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            $isApproved = ($actionValue === MACH_SCHE_ACTION['APPROVE']);
            $remarks = $request->input($remarksField);
            $logTypeId = MACH_SCHE_FLOW[$stage][$isApproved ? 'approve_log' : 'reject_log'];

            DB::transaction(function () use ($id, $stage, $logTypeId, $remarks, $isApproved) {
                $this->approvallog->addStageLog($id, $logTypeId, $remarks);
                $this->schedule->applyApprovalAction($id, $stage, $isApproved);
            });

            $this->notifyStageDecision($this->schedule->getscheduledata($id), $stage, $isApproved, $remarks);
            Session::flash('success', __('common.updated_success_msg'));
        } catch (Exception $ex) {
            report($ex);
            Session::flash('error', __('common.something_went_wrong'));
        }
        return redirect($redirect);
    }

    /**
     * Dispatches next-stage approval email, final completion email, or previous-stage rejection email.
     */
    private function notifyStageDecision($schedule, $stage, $isApproved, $remarks)
    {
        $next = MACH_SCHE_STAGE[$stage]['next'];
        $prev = MACH_SCHE_STAGE[$stage]['prev'];
        $report = $this->schedulereport->getschedulereportdata($schedule->id);
        $sparePartCsv = $report->spare_part ?? '';
        $details = $this->buildStageMailDetails($schedule, $sparePartCsv, $stage, $remarks);
        $webLink = admin_url('machinary/schedule/view/' . encryptId($schedule->id));
        $statusText = strip_tags(getMachScheStatus($schedule->opertional_status));
        $body = ($schedule->schedule_un_id ?? '') . ' - ' . $statusText . ' (' . getUsername(Auth::id()) . ')';

        if ($isApproved && $next) {
            $recipients = $this->stageRecipients($next);
            $mailable = $next === 'verifier' ? new ScheduleVerifierEmail($details) : new ScheduleApproverEmail($details);
            $this->sendMachineryNotification(
                $recipients,
                $mailable,
                __('machinery.notif_waiting_' . $next . '_approval'),
                $body,
                $webLink
            );
            return;
        }

        if ($isApproved) {
            // Final approval: notify both the Scheduler and the assigned Engineer
            $details['approve'] = 'Approve';
            $this->sendMachineryNotification(
                [$schedule->reported_by, $schedule->engineer_name],
                new ScheApprovalEmail($details),
                __('machinery.schedule_approved_closed_notif'),
                $body,
                $webLink
            );
            return;
        }

        // Rejection rolls back one stage (to the assigned Engineer on Reviewer reject)
        $recipients = $prev
            ? $this->stageRecipients($prev)
            : [$schedule->engineer_name];
        $this->sendMachineryNotification(
            $recipients,
            new ScheduleRejectEmail($details),
            __('machinery.notif_' . $stage . '_rejected'),
            $body,
            $webLink
        );
    }
    public function taskOverdueStatusCron()
    {
        try {
            $currentDate = todayDbdate(); // YYYY-MM-DD
            $currentTs   = Carbon::parse($currentDate)->startOfDay()->timestamp;
            $taskData = $this->schedule
                ->whereIn('opertional_status', [1, 6])
                ->whereNotNull('alert_before')
                ->whereNotNull('alert_interval')
                ->get();
            foreach ($taskData as $task) {
                $maintenanceTs = Carbon::parse($task->maintenance_date)
                    ->startOfDay()->timestamp;
                /* =====================================================
                CASE 1: OVERDUE → REPORTED PERSON
            ===================================================== */
                if ($currentTs >= $maintenanceTs) {
                    if ($task->cron_sent_data === $currentDate) {
                        continue;
                    }
                    $message = __('machinery.schedule_overdue_notif');
                    $img = asset('assets/images/notifcation.png');
                    // 📧 Email
                    $reportedEmail = getUseremail($task->reported_by);
                    Mail::to($reportedEmail)->queue(new CronScheEmail($task));
                    // 🔔 Notification
                    notificationSave([
                        'notification_type'    => 1,
                        'module_type'          => 11,
                        'notification_message' => $message,
                        'mobile_notification'  => json_encode([
                            'title'   => $message,
                            'message' => __('machinery.overdue_reported_by_text')
                                . getUsername($task->reported_by)
                                . __('machinery.was_assigned_to_text')
                                . getUsername($task->engineer_name)
                                . __('machinery.previous_maintenance_date_text')
                                . Displaydatetimeformat($task->maintenance_date)
                                . __('machinery.please_update_reassign_text'),
                            'icon'    => $img,
                            'module'  => 1,
                            'style'   => 'font-size:1rem;'
                        ]),
                        'web_link'      => admin_url('machinary/schedule/view/' . encryptId($task->id)),
                        'assigned_user' => $task->reported_by,
                        'created_by'    => 1,
                    ]);
                    $this->schedule->cronststus($task->id, $currentDate);
                    $this->approvallog->Overdue($task, $reportedEmail);
                    continue;
                }
                /* =====================================================
                CASE 2: BEFORE ALERT → ENGINEER
            ===================================================== */
                $beforeDays = $task->alert_before * alertUnitDays($task->alert_before_type);
                $intervalDays = $task->alert_interval * alertUnitDays($task->alert_interval_type);
                if ($beforeDays <= 0 || $intervalDays <= 0) {
                    continue;
                }
                $alertStartTs = Carbon::parse($task->maintenance_date)
                    ->subDays($beforeDays)
                    ->startOfDay()
                    ->timestamp;
                if ($currentTs < $alertStartTs) {
                    continue;
                }
                $daysFromStart = (int)(($currentTs - $alertStartTs) / 86400);
                if ($daysFromStart % $intervalDays !== 0) {
                    continue;
                }
                if ($task->cron_sent_data === $currentDate) {
                    continue;
                }
                $message = __('machinery.upcoming_maintenance_alert_notif');
                $img = asset('assets/images/notifcation.png');
                // Email
                $engineerEmail = getUseremail($task->engineer_name);
                Mail::to($engineerEmail)->queue(new CronScheEmail($task));
                // Notification
                notificationSave([
                    'notification_type'    => 1,
                    'module_type'          => 11,
                    'notification_message' => $message,
                    'mobile_notification'  => json_encode([
                        'title'   => $message,
                        'message' => __('machinery.maintenance_scheduled_on_text')
                            . Displaydatetimeformat($task->maintenance_date)
                            . __('machinery.please_ensure_timely_text'),
                        'icon'    => $img,
                        'module'  => 1,
                        'style'   => 'font-size:1rem;'
                    ]),
                    'web_link'      => admin_url('machinary/schedule/view/' . encryptId($task->id)),
                    'assigned_user' => $task->engineer_name,
                    'created_by'    => 1,
                ]);
                $this->schedule->alertstus($task->id, $currentDate);
                $this->approvallog->AlertCron($task, $engineerEmail);
            }
        } catch (\Exception $e) {
            \Log::error('Schedule Alert Cron Failed', [
                'error' => $e->getMessage()
            ]);
        }
    }
    public function reportlist(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data = $this->schedule->reportlist();
                    $datatables = Datatables::of($data['data'])
                        ->addIndexColumn()
                        ->addColumn('created_date', function ($row) {
                            return Displaydateformat($row->created_at);
                        })
                        ->addColumn('maintenance_date', function ($row) {
                            return Displaydateformat($row->maintenance_date);
                        })
                        ->addColumn('engineer_name', function ($row) {
                            return getUsername($row->engineer_name);
                        })
                        ->rawColumns(['created_date', 'maintenance_date', 'engineer_name'])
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
        return view('machinery_management.report.list');
    }
    public function reportexportPdf(Request $request)
    {
        try {
            $allData = $this->schedule->reportexportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __("machinery.schedule_id"),
                __("machinery.machine_name"),
                __("machinery.engineer_name"),
                __("machinery.maintenance_date"),
                __("machinery.maintenance_type"),
                __("machinery.spare_parts"),
                __("common.created_date")
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => __("machinery.schedule_report_details"),
            );
            $mpdf = \App\Services\Pdf\PdfService::make([
                'directionality' => app()->getLocale() == 'ar' ? 'rtl' : 'ltr',
            ]);
            $mpdf->setAutoTopMargin = 'stretch';
            $mpdf->SetWatermarkText("NEOEHS", 0.2, 45);
            $mpdf->showWatermarkText = true;
            $view = view('machinery_management.report.export_pdf', $data);
            $html = $view->render();
            if (app()->getLocale() != 'ar') {
                $mpdf->autoScriptToLang = true;
                $mpdf->autoLangToFont = true;
            }
            $mpdf->WriteHTML($html);
            $filename = __('machinery.schedule_report') . ".pdf";
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function reportExportExcel(Request $request)
    {
        try {
            $allData = $this->schedule->reportexportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __("machinery.schedule_id"),
                __("machinery.machine_name"),
                __("machinery.engineer_name"),
                __("machinery.maintenance_date"),
                __("machinery.maintenance_type"),
                __("machinery.spare_parts"),
                __("common.created_date")
            ];
            $i = 1;
            foreach ($allData as $data) {
                $export = [];
                $export[] =  $i;
                $export[] = $data->schedule_un_id ?? '-';
                $export[] = $data->machine_name ?? '-';
                $export[] = getUsername($data->engineer_name) ?? '-';
                $export[] = $data->maintenance_date ? Displaydateformat($data->maintenance_date) : '-';
                $export[] = $data->maintenance_type ?? '-';
                $export[] = $data->spare_parts ?? '-';
                $export[] = $data->created_at ? Displaydateformat($data->created_at) : '-';
                if (app()->getLocale() == 'ar') {
                    $export = array_reverse($export);
                }
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload(__('machinery.schedule_report') . '.xlsx')
                ->addHeader($header)
                ->addRows(
                    $exportData
                );
        } catch (Exception $ex) {
            report($ex);
        }
    }
}
