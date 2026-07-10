<?php

namespace App\Http\Controllers\Ptw\Masters;

use App\Http\Controllers\Controller;
use App\Models\Ptw\Masters\PTW_HIRA_Model;
use App\Models\Ptw\Masters\HiraApproval_log;
// use App\Models\Ptw\Masters\PTWApproval_log;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Exception;
use DataTables;
use Spatie\SimpleExcel\SimpleExcelWriter;

//Email
use Illuminate\Support\Facades\Mail;
use App\Mail\PTW\Hira\HiraEmail;
use App\Mail\PTW\Hira\HiraApprovalLogEmail;

class Ptw_Hira extends Controller
{
    private $ptw;

    private $hiraApprovalLog;

    public function __construct()
    {
        $this->ptw = new PTW_HIRA_Model();

        $this->hiraApprovalLog = new HiraApproval_log();
    }

    /*
     =========================
       LIST
    =========================
    */

    public function index(Request $request)
    {


        if ($request->ajax()) {

            $data = $this->ptw->list();
            $user = Auth::user();

            $userid    = $user->id;
            $user_type = $user->role;

            return DataTables::of($data['data'])
                ->addIndexColumn()

                ->editColumn('permit', function ($row) {
                    return ALL_PERMIT_DROP[$row->permit] ?? '-';
                })
                ->editColumn('approve_status', function ($row) {
                    return match ((int)$row->approve_status) {
                        1 => '<span class="badge bg-success">'.__('ptw.hira_approved').'</span>',
                        2 => '<span class="badge bg-danger">'.__('ptw.hira_rejected').'</span>',
                        default => '<span class="badge bg-warning">'.__('ptw.approval_pending').'</span>',
                    };
                })
                ->rawColumns(['approve_status'])

                ->editColumn('created_at', function ($row) {
                    return Displaydateformat($row->created_at);
                })

                ->addColumn('action', function ($row) use ($userid, $user_type) {

                    $btn = '';

                    // View
                    if (CheckUserPermission('view')) {
                        $btn .= '<a href="' . admin_url('ptw/hira_view/' . encryptId($row->id)) . '" title="' . __('ptw.btn_view') . '">
                                    <i class="fa-solid fa-eye"></i>
                                </a> ';
                    }

                    if (
                        $row->approve_status == 2
                        && (
                            in_array($user_type, PTWMASTPERMIS['view_supadmin'])
                            || in_array($user_type, PTWMASTPERMIS['view_ad'])
                            || $userid == $row->ptw_reporter_id
                        )
                    ) {
                        $btn .= '<a href="' . admin_url('ptw/hira_edit/' . encryptId($row->id)) . '" title="' . __('ptw.btn_edit') . '">
                                    <i class="fa-solid fa-pen-to-square text-info"></i>
                                </a> ';
                    }

                    // Delete
                    if (CheckUserPermission('delete') || $userid == $row->ptw_reporter_id) {
                        $btn .= '<a href="javascript:void(0);"
                                    class="recordDelete1"
                                    data-id="' . encryptId($row->id) . '"
                                    title="' . __('ptw.btn_delete') . '">
                                    <i class="fa-solid fa-trash text-danger"></i>
                                </a>';
                    }

                    return $btn;
                })

                ->rawColumns(['approve_status', 'action'])
                ->setFilteredRecords($data['total_records'])
                ->setTotalRecords($data['total_records'])
                ->skipPaging()
                ->make(true);
        }


        $data = array(
            'delete_url' => admin_url('ptw/hira_delete'),
        );

        return view('ptw.master.hira.list',$data);
    }

    /* =========================
       ADD
    ========================= */
    public function add()
    {
        return view('ptw.master.hira.add');
    }

    public function view($id)
    {


        $hiraId = decryptId($id);
        $gethirafinalApproval = $this->hiraApprovalLog->actionViewData($hiraId);

        $hira = $this->ptw->find($hiraId);
        $data = array(
            'hira' => $hira,
            'gethirafinalApproval' => $gethirafinalApproval,
        );

        return view('ptw.master.hira.view', $data);
    }
    public function store(Request $request)
    {
        $Permission = PTWMASTPERMIS;
        $user = Auth::user();
        $userid    = $user->id;
        try {

            /* =========================
           VALIDATION
        ========================= */
            $validator = Validator::make($request->all(), [
                'permit'     => 'required',
                'hira'       => 'required',
                'desc'       => 'required',
                'hira_image' => 'required|file|mimes:png,jpg,jpeg,pdf,xlsx,doc'
            ]);

            if ($validator->fails()) {
                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput();
            }

            $hira = $this->ptw->store();

            /* =========================
           FILE UPLOAD (SINGLE FILE)
           ========================= */
            $filePath = null;

            if ($request->hasFile('hira_image')) {

                $file = $request->file('hira_image');

                $destinationPath = storage_path('app/public/ptw/masters/hira');

                if (!File::exists($destinationPath)) {
                    File::makeDirectory($destinationPath, 0777, true, true);
                }

                if ($file->isValid()) {

                    $fileName = Str::uuid()->toString() . '.' . $file->getClientOriginalExtension();
                    $file->move($destinationPath, $fileName);

                    // Path saved in DB
                    $filePath = 'storage/ptw/masters/hira/' . $fileName;
                }
            }

            /* =========================
           UPDATE IMAGE PATH IN SAME TABLE
        ========================= */
            if ($filePath) {
                $this->ptw->where('id', $hira->id)->update([
                    'hira_image' => $filePath
                ]);
            }


            // Notification


            $project_id = getEmployeeprojectid($userid);

            $approver_project = getHiraEmpIds($Permission['approve'], $project_id);
            // dd($approver_project);
            $assignedUser = is_array($approver_project) ? implode(',', $approver_project) : $approver_project;
            $approver_project_email = getUseremail($approver_project);
            //  dd($approver_project_email);
             $ptw_hira = $this->ptw->find($hira->id);

            $details = [
                'id'                     => $ptw_hira->id,
                'permit'                 => $ptw_hira->permit,
                'hira'                   => $ptw_hira->hira,

                'ptw_report_datetime'    => $ptw_hira->ptw_report_datetime,
                'ptw_reporter_id'        => $ptw_hira->ptw_reporter_id,
                'ptw_reporter_type_id'   => $ptw_hira->ptw_reporter_type_id,
                'ptw_reporter_desg_id'   => $ptw_hira->ptw_reporter_desg_id,
                'ptw_reporter_proj_id'   => $ptw_hira->ptw_reporter_proj_id,

                'desc'                   => $ptw_hira->desc,
                'hira_image'             => $ptw_hira->hira_image,

                'approver_id'            => $ptw_hira->approver_id,
                'approver_role_id'       => $ptw_hira->approver_role_id,
                'approver_des_id'        => $ptw_hira->approver_des_id,
                'approve_desc'           => $ptw_hira->approve_desc,
                'approve_date'           => $ptw_hira->approve_date,
                'approve_status'         => $ptw_hira->approve_status,

                'hira_status'            => $ptw_hira->hira_status,
                'created_by'             => $ptw_hira->created_by,
                'updated_by'             => $ptw_hira->updated_by,
                'created_at'             => $ptw_hira->created_at,
                'updated_at'             => $ptw_hira->updated_at,
            ];
//  dd($approver_project_email);
            Mail::to($approver_project_email)->queue(new HiraEmail($details));
            $notfid = $details['id'];
            $message = __('ptw.hira_created_notification');
            $img = asset('assets/images/notifcation.png');
            $notificationData = array(
                'notification_type' => 1,
                'module_type' => 11,
                'notification_message' => $message,
                'mobile_notification' => json_encode(value: array(
                    'title' => $message,
                    'message' => __('ptw.hira_created_by', [
                        'user' => getUsername($details['ptw_reporter_id']),
                        'date' => displaydateformat($details['created_at']),
                        'datetime' => Displaydatetimeformat($details['ptw_report_datetime']),
                    ]),
                    'icon' => $img,
                    'module' => 1,
                    'style' => 'font-size: 1rem;'
                )),
                'web_link' => admin_url('ptw/hira_view/' . encryptId($notfid)),
                'assigned_user' => $assignedUser,
                'created_by' => Auth::id(),
            );
            notificationSave($notificationData);

            Session::flash('success', __('ptw.permit_created'));
            return redirect(admin_url('ptw/hira_list'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', __('ptw.something_went_wrong_short'));
            return redirect()->back();
        }
    }


    public function saveFinalApproveDetails(Request $request)
    {
        $id = $request->hira_id;



        $validator = Validator::make($request->all(), [
            'ptw_hsse_es_type_id' => 'required',
        ], [
            'ptw_hsse_es_type_id.required' => __('ptw.val_reason_required'),
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }



        try {
            // 1️⃣ Update HIRA master
            $this->ptw->hiraFinalApprove($id);

            // 2️⃣ Insert approval log
            $logId = $this->hiraApprovalLog->hiraFinalApprove($id);


            // 3️⃣ Fetch updated HIRA
            $hira = $this->ptw->findOrFail($id);

            $reporter_id = $hira->ptw_reporter_id;

            // dd($hira);
            // 4️⃣ Fetch log
            $log = $this->hiraApprovalLog->findOrFail($logId);

            // 5️⃣ Notification
            $statusText = $hira->approve_status == 1
                            ? __('ptw.badge_approved')
                            : __('ptw.badge_rejected');


            $officer_email = getUseremail($reporter_id);

            // dd($hira);

              $ptw_hira = $this->ptw->find($hira->id);

            $details = [
                'id'                     => $ptw_hira->id,
                'permit'                 => $ptw_hira->permit,
                'hira'                   => $ptw_hira->hira,

                'ptw_report_datetime'    => $ptw_hira->ptw_report_datetime,
                'ptw_reporter_id'        => $ptw_hira->ptw_reporter_id,
                'ptw_reporter_type_id'   => $ptw_hira->ptw_reporter_type_id,
                'ptw_reporter_desg_id'   => $ptw_hira->ptw_reporter_desg_id,
                'ptw_reporter_proj_id'   => $ptw_hira->ptw_reporter_proj_id,

                'desc'                   => $ptw_hira->desc,
                'hira_image'             => $ptw_hira->hira_image,

                'approver_id'            => $ptw_hira->approver_id,
                'approver_role_id'       => $ptw_hira->approver_role_id,
                'approver_des_id'        => $ptw_hira->approver_des_id,
                'approve_desc'           => $ptw_hira->approve_desc,
                'approve_date'           => $ptw_hira->approve_date,
                'approve_status'         => $ptw_hira->approve_status,

                'hira_status'            => $ptw_hira->hira_status,
                'created_by'             => $ptw_hira->created_by,
                'updated_by'             => $ptw_hira->updated_by,
                'created_at'             => $ptw_hira->created_at,
                'updated_at'             => $ptw_hira->updated_at,
            ];

            // dd($officer_email);
            Mail::to($officer_email)->queue(new HiraApprovalLogEmail($details));
            $notificationMessage = __('ptw.hira_status_by', [
                'user' => getUsername($log->approver_login_id),
                'status' => $statusText,
                'datetime' => Displaydatetimeformat($log->created_at),
            ]);

            notificationSave([
                'notification_type' => 1,
                'module_type' => 11,
                'notification_message' => "HIRA {$statusText}",
                'mobile_notification' => json_encode([
                    'title' => "HIRA {$statusText}",
                    'message' => $notificationMessage,
                    'icon' => asset('assets/images/notifcation.png'),
                    'module' => 1,
                ]),
                'web_link' => admin_url('ptw/hira_view/' . encryptId($id)),
                'assigned_user' => $hira->ptw_reporter_id,
                'updated_by' => Auth::id(),
            ]);


            Session::flash('success', __('ptw.hira_status_success', ['status' => $statusText]));
            return redirect(admin_url('ptw/hira_list'));
        } catch (Exception $e) {

            dd($e);
            Session::flash('error', __('ptw.something_went_wrong_short'));
            return back();
        }
    }

    /* =========================
       EDIT
    ========================= */
    public function edit($id)
    {
        $id = decryptId($id);
        $data = $this->ptw->findOrFail($id);
        return view('ptw.master.hira.edit', compact('data'));
    }

    /* =========================
       UPDATE
    ========================= */
    public function update(Request $request)
    {
        $Permission = PTWMASTPERMIS;
        $user = Auth::user();
        $userid    = $user->id;

        try {

            $id = decryptId($request->hira_id);
            $hira = $this->ptw->findOrFail($id);

            /* =========================
           UPDATE BASIC FIELDS
        ========================= */
            $user = Auth::user();

            $userid         = $user->id;
            $project_id     = getEmployeeprojectid($userid);
            $user_type      = $user->role;
            $designation_id = $user->designation_id;

            $this->ptw->where('id', $id)->update([
                'permit'     => $request->permit,
                'hira'       => $request->hira,
                'desc'       => $request->desc,
                'ptw_reporter_type_id'  => $user_type,
                'ptw_reporter_desg_id'  => $designation_id,
                'ptw_reporter_proj_id'  => $project_id,
                'ptw_report_datetime'   => now(),
                'approve_status' => 0,
                'updated_by' => Auth::id(),
                'updated_at' => now()
            ]);

            /* =========================
           HANDLE FILE REPLACE (SINGLE)
        ========================= */
            if ($request->hasFile('hira_image')) {

                if (!empty($hira->hira_image)) {
                    $oldPath = public_path($hira->hira_image);
                    if (File::exists($oldPath)) {
                        File::delete($oldPath);
                    }
                }

                // 🔵 UPLOAD NEW FILE
                $file = $request->file('hira_image');

                $destinationPath = storage_path('app/public/ptw/masters/hira');
                if (!File::exists($destinationPath)) {
                    File::makeDirectory($destinationPath, 0777, true, true);
                }

                if ($file->isValid()) {

                    $fileName = Str::uuid()->toString() . '.' . $file->getClientOriginalExtension();
                    $file->move($destinationPath, $fileName);

                    $filePath = 'storage/ptw/masters/hira/' . $fileName;

                    // 🔵 UPDATE IMAGE PATH IN SAME TABLE
                    $this->ptw->where('id', $id)->update([
                        'hira_image' => $filePath
                    ]);
                }
            }


            // Notification


              $project_id = getEmployeeprojectid($userid);

            $approver_project = getHiraEmpIds($Permission['approve'], $project_id);
            // dd($approver_project);
            $assignedUser = is_array($approver_project) ? implode(',', $approver_project) : $approver_project;
            $approver_project_email = getUseremail($approver_project);
            //  dd($approver_project_email);
             $ptw_hira = $this->ptw->find($id);

            $details = [
                'id'                     => $ptw_hira->id,
                'permit'                 => $ptw_hira->permit,
                'hira'                   => $ptw_hira->hira,

                'ptw_report_datetime'    => $ptw_hira->ptw_report_datetime,
                'ptw_reporter_id'        => $ptw_hira->ptw_reporter_id,
                'ptw_reporter_type_id'   => $ptw_hira->ptw_reporter_type_id,
                'ptw_reporter_desg_id'   => $ptw_hira->ptw_reporter_desg_id,
                'ptw_reporter_proj_id'   => $ptw_hira->ptw_reporter_proj_id,

                'desc'                   => $ptw_hira->desc,
                'hira_image'             => $ptw_hira->hira_image,

                'approver_id'            => $ptw_hira->approver_id,
                'approver_role_id'       => $ptw_hira->approver_role_id,
                'approver_des_id'        => $ptw_hira->approver_des_id,
                'approve_desc'           => $ptw_hira->approve_desc,
                'approve_date'           => $ptw_hira->approve_date,
                'approve_status'         => $ptw_hira->approve_status,

                'hira_status'            => $ptw_hira->hira_status,
                'created_by'             => $ptw_hira->created_by,
                'updated_by'             => $ptw_hira->updated_by,
                'created_at'             => $ptw_hira->created_at,
                'updated_at'             => $ptw_hira->updated_at,
            ];

            Mail::to($approver_project_email)->queue(new HiraEmail($details));
            $notfid = $details['id'];
            $message = __('ptw.hira_updated_notification');
            $img = asset('assets/images/notifcation.png');
            $notificationData = array(
                'notification_type' => 1,
                'module_type' => 11,
                'notification_message' => $message,
                'mobile_notification' => json_encode(value: array(
                    'title' => $message,
                    'message' => __('ptw.hira_updated_by', [
                        'user' => getUsername($details['ptw_reporter_id']),
                        'date' => displaydateformat($details['created_at']),
                        'datetime' => Displaydatetimeformat($details['ptw_report_datetime']),
                    ]),
                    'icon' => $img,
                    'module' => 1,
                    'style' => 'font-size: 1rem;'
                )),
                'web_link' => admin_url('ptw/hira_view/' . encryptId($notfid)),
                'assigned_user' => $assignedUser,
                'created_by' => Auth::id(),
            );
            notificationSave($notificationData);

            Session::flash('success', __('ptw.permit_updated'));
            return redirect(admin_url('ptw/hira_list'));
        } catch (Exception $ex) {
            report($ex);
            Session::flash('error', __('ptw.something_went_wrong_short'));
            return redirect()->back();
        }
    }


    /* =========================
       DELETE (TRASH)
    ========================= */
    public function delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->ptw->deleterecord($id);

            return response()->json([
                'status' => 'success',
                'msg' => __('ptw.hira_deleted')
            ]);
        } catch (Exception $ex) {
            report($ex);
            return response()->json(['status' => 'error'], 500);
        }
    }

   public function ExportExcel()
{
    $data = $this->ptw->exportdata();

    if ($data->isEmpty()) {
        return back()->with('error', __('common.nodata'));
    }

    $header = [
        __('common.sno'),
        __('ptw.col_permit_type'),
        __('ptw.col_hira_number'),
        __('ptw.col_approval_status'),
        __('common.created_date')
    ];

    // Reverse header for Arabic
    if (app()->getLocale() == 'ar') {
        $header = array_reverse($header);
    }

    $rows = [];
    $i = 1;

    foreach ($data as $row) {

        // Approval status logic
        if ($row->approve_status == 1) {
            $status = 'HIRA Approved';
        } elseif ($row->approve_status == 2) {
            $status = 'HIRA Rejected';
        } else {
            $status = 'Approval Pending';
        }

        $export = [
            $i++,
            ALL_PERMIT_DROP[$row->permit] ?? '-',
            $row->hira,
            $status,
            Displaydateformat($row->created_at)
        ];

        // Reverse row for Arabic
        if (app()->getLocale() == 'ar') {
            $export = array_reverse($export);
        }

        $rows[] = $export;
    }

    SimpleExcelWriter::streamDownload(__('ptw.hira_master') . '.xlsx')
        ->addHeader($header)
        ->addRows($rows);
}


    public function exportPdf(Request $request)
    {
        try {

            $data = $this->ptw->exportdata();

            if ($data->isEmpty()) {
                return back()->with('error', __('common.nodata'));
            }

            $viewData = [
                'header' => [
                    __('common.sno'),
                    __('ptw.col_permit_type'),
                    __('ptw.col_hira_number'),
                    __('ptw.col_approval_status'),
                    __('common.created_date')
                    ],
                'content'   => $data,
                'pagetitle' => __('ptw.hira_report'),
            ];

            $property = [
                'tempDir' => public_path('pdf/temp/'),
                'mode' => 'utf-8',
                'format' => 'A4',
                'default_font' => 'dejavusans'
            ];

            $mpdf = new \Mpdf\Mpdf($property);

            // Auto margin
            $mpdf->setAutoTopMargin = 'stretch';

            $mpdf->SetWatermarkText("KBL", 0.2, 45);
            $mpdf->showWatermarkText = true;

            $html = view('ptw.master.hira.export_pdf', $viewData)->render();
            $mpdf->autoScriptToLang = true;
            $mpdf->autoLangToFont = true;
            $mpdf->WriteHTML($html);

            $filename = __('ptw.hira_master') . '.pdf';
            $mpdf->Output($filename, 'D');
        } catch (\Exception $ex) {
            report($ex);
            return back()->with('error', __('ptw.unable_generate_pdf'));
        }
    }
}
