<?php

namespace App\Http\Controllers\Admin\LegalRegister;

use Str;
use Exception;
use Carbon\Carbon;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Response;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Font;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Spatie\SimpleExcel\SimpleExcelWriter;
use PhpOffice\PhpSpreadsheet\Style\Border;
use App\Models\Admin\LegalRegister\ActMaster;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use App\Models\Admin\LegalRegister\LegalRegister;
use App\Models\Admin\Master\BusinessUnitManagement;
use App\Models\Admin\LegalRegister\LegalRegisterAct;
use App\Mail\Admin\LegalRegister\legalRegisterActMail;
use App\Models\Admin\LegalRegister\legalRegisterUploads;
use App\Models\Admin\LegalRegister\LegalregisterStatusLog;

class LegalRegisterActController extends Controller
{
    private $legalregisteract;
    private $legalregister;
    private $legalregisterUploads;
    private $users;
    private $actmaster;
    private $status_log;


    public function __construct()
    {
        $this->legalregisteract = new LegalRegisterAct();
        $this->legalregister = new LegalRegister();
        $this->actmaster = new ActMaster();
        $this->legalregisterUploads = new legalRegisterUploads();
        $this->users = new User();
        $this->status_log = new LegalregisterStatusLog();
    }
    public function index(Request $request)
    {

        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data =  $this->legalregisteract->list();
                    $datatables = DataTables::of($data['data'])
                        ->addIndexColumn()

                        ->addColumn('created_at', function ($row) {
                            return Displaydatetimeformat($row->created_at);
                        })
                        ->addColumn('status', function ($row) {
                            return DisplayLegalregisterStatus($row->act_status);
                        })
                        ->addColumn('created_by', function ($row) {
                            return getUsername($row->created_by);
                        })
                        ->addColumn('action', function ($row) {
                            $filters = '';
                            if (request()->has('legal_overall_status')) {
                                $filters .= '&legal_overall_status=' . request()->input('legal_overall_status');
                            }
                            if (request()->has('bu_id')) {
                                $filters .= '&bu_id=' . request()->input('bu_id');
                            }
                            if (request()->has('line_id')) {
                                $filters .= '&line_id=' . request()->input('line_id');
                            }
                            if (request()->has('location_id')) {
                                $filters .= '&location_id=' . request()->input('location_id');
                            }
                            if (request()->has('type_id')) {
                                $filters .= '&type_id=' . request()->input('type_id');
                            }

                            $btn = '';
                            $btn .= '<a href="' . admin_url('legal-register/legal-register-form/list/' . encryptId($row->id)) . '?' . ltrim($filters, '&') . '" title="View"><i class="fa-solid fa-eye"></i></a> ';
                            $btn .= '<a href="' . admin_url('legal-register/legal-register-act/export/excel/' . encryptId($row->id)) . '" class="aclassremove" title="PDF"><i class="fa-solid fa-file-pdf"></i> ';

                            if (CheckUserRole(ROLE_SUPERADMIN) && ($row->act_status == LEGAL_EVALUATED_PENDING)) {
                                $btn .= '<a href="' . admin_url('legal-register/legal-register-act/approval/' . encryptId($row->id) . '/' . encryptId('evaluatedapproval')) . '" title="Evaluated Approval"><i class="fa-solid fa-check-to-slot me-1"></i></a>';
                            }
                            if (CheckUserRole(ROLE_SUPERADMIN) && ($row->act_status == LEGAL_EVALUATED_APPROVED)) {
                                $btn .= '<a href="' . admin_url('legal-register/legal-register-act/approval/' . encryptId($row->id) . '/' . encryptId('recomenderapproval')) . '" title="Recomender Approval"><i class="fa-solid fa-check-to-slot me-1"></i></a>';
                            }
                            if (CheckUserRole(ROLE_SUPERADMIN) && ($row->act_status == LEGAL_RECOMMENDED_APPROVED)) {
                                $btn .= '<a href="' . admin_url('legal-register/legal-register-act/approval/' . encryptId($row->id) . '/' . encryptId('approversubmit')) . '" title="Recomender Approval"><i class="fa-solid fa-check-to-slot me-1"></i></a>';
                            }

                            $btn .= '<a href="javascript:void(0);"  data-id="' . encryptId($row->id) . '"  class="recordDelete" title="' . __('common.delete') . '"><i class="fa-solid fa-trash text-danger" ></i></a> ';
                            $btn .= '<a href="' . admin_url('legal-register/legal-register-act/approval-log/' . encryptId($row->id)) . '" title="Approval Log"><i class="fa-solid fa-clipboard-list me-2" style="color: 4b65fb"></i></a>';
                            return $btn;
                        })
                        ->rawColumns(['action', 'created_date', 'created_by', 'status'])
                        ->setFilteredRecords($data['filter_records'])
                        ->setTotalRecords($data['total_records'])
                        ->skipPaging()
                        ->make(true);
                    return $datatables;
                } catch (Exception $ex) {
                    report($ex);
                    return response()->json(['status' => 'error', 'msg' => 'Please try after some time'], 406);
                }
            }
        }

        $inspection_status = $request->inspection_status;
        $form_status = $request->form_status;
        $legal_overall_status = $request->legal_overall_status;
        $actmaster = $this->actmaster->getAllActName();
        $datepickersearch = $request->datepickersearch;
        $enddatepickersearch = $request->enddatepickersearch;
        $bu_id = $request->bu_id;
        $act_line_id = $request->line_id;
        $location_id = $request->location_id;
        $type_id = $request->type_id;
        $act_id = $request->act_id;
        $month = $request->month;


        $data = array(
            'inspection_status' => $inspection_status,
            'legal_overall_status' => $legal_overall_status,
            'actmaster' => $actmaster,
            'bu_id' => $bu_id,
            'act_line_id' => $act_line_id,
            'location_id' => $location_id,
            'type_id' => $type_id,
            'act_id' => $act_id,
            'datepickersearch' => $datepickersearch,
            'enddatepickersearch' => $enddatepickersearch,
            'form_status' => $form_status,
            'month' => $month,
        );

        return view('admin.legal_register.legal_register_act.list', $data);
    }

    public function Delete(Request $request)
    {
        try {
            $id = decryptId($request->id);

            $this->legalregisteract->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => 'Legal Register List deleted successfully'], 200);
        } catch (Exception $ex) {

            return response()->json(['status' => 'error', 'msg' => 'Please try after some time'], 406);
        }
    }

    public function StatusChange(Request $request)
    {

        try {
            $id = decryptId($request->id);

            $this->legalregisteract->statuschange($id);
            return response()->json(['status' => 'success', 'msg' => 'Act Master Details status changed'], 200);
        } catch (Exception $ex) {

            return response()->json(['status' => 'error', 'msg' => 'Please try after some time'], 406);
        }
    }

    public function logView(Request $request)
    {
        $id = decryptId($request->id);
        $statusLogs = $this->status_log->getLogs($id);
        $data = [
            'status_logs' => $statusLogs,
        ];

        return view('admin.legal_register.legal_register_act.log', $data);
    }

    public function approvalview(Request $request)
    {
        $id = decryptId($request->id);
        $type = decryptId($request->approval_type);
        $legalregisteract = $this->legalregisteract->selectOne($id);
        $legalregisterform = $this->legalregister->getAllLegalregisterForm($id);
        $data = [
            'legalregisterform' => $legalregisterform,
            'legalregisteracts' => $legalregisteract,
            'type' => $type,
        ];
        return view('admin.legal_register.legal_register_act.approval', $data);
    }

    public function evaluatedSubmit(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $action = $request->action;

            if ($action == "approve") {
                $status = LEGAL_EVALUATED_APPROVED;
                $this->status_log->updateStatus($id, LEGAL_EVALUATED_APPROVED, $request->reason);
                $notify_action = 'Approve';
            } else {
                $status = LEGAL_EVALUATED_REJECTED;
                $this->status_log->updateStatus($id, LEGAL_EVALUATED_REJECTED, $request->reason);
                $notify_action = 'Reject';
            }

            $update_array = [
                'act_status' => $status,
                'updated_by' => Auth::id(),
                'updated_at' => Carbon::now(),
            ];
            $this->legalregisteract->actstatuschange($update_array, $id);
            $legalregiste_det = $this->legalregisteract->selectOne($id);

            $emails = array_to_string($this->users->getNotificationUsersByRole(ROLE_LEGAL_RECOMMENDED));
            $mail_content = getUsername(Auth::id()) . ' has ' . $notify_action . ' a Legal Form at ' . displaydateformat($legalregiste_det->created_at);
            $details = ([
                'title' =>  $notify_action,
                'mail_content' => $mail_content,
                'approved_by' => Auth::id(),
                'web_link' => admin_url('legal-register/legal-register-form/approval/' . encryptId($id))
            ]);

            if (!empty($emails)) {
                $email = $this->users->getEmailUsingId($emails);
                Mail::to($email)->queue(new legalRegisterActMail($details));
            }


            $img = admin_url('public/assets/images/favicon.png');
            $notificationData = array(
                'notification_type' => LEGAL_REGISTER_NOTIFICATION_TYPE,
                'module_type' => MODULE_TYPE_LEGAL_ACT,
                'notification_message' => 'Register Act Approved',
                'mobile_notification' => json_encode(array(
                    'module_id' => $id,
                    'title' =>  $notify_action,
                    'message' => getUsername(Auth::id()) . ' has ' . $notify_action . ' a Legal Form at ',
                    'icon' => $img,
                    'module' => 1,
                    'style' => 'font-size: 1rem;'
                )),
                'web_link' => admin_url('legal-register/legal-register-form/approval/' . encryptId($id)),
                'assigned_user' => Auth::id(),
                'created_by' => Auth::id(),
            );

            notificationSave($notificationData);



            Session::flash('success', 'Your data has been updated Successfully');
            return redirect(admin_url('legal-register/legal-register-act/list'));
        } catch (Exception $ex) {
            Session::flash('error', 'Something went wrong');
            return redirect(admin_url('legal-register/legal-register-act/list'));
        }
    }
    public function recomendersubmit(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $action = $request->action;

            if ($action == "approve") {
                $status = LEGAL_RECOMMENDED_APPROVED;
                $this->status_log->updateStatus($id, LEGAL_RECOMMENDED_APPROVED, $request->reason);
                $notify_action = 'Approve';
            } else {
                $status = LEGAL_RECOMMENDED_REJECTED;
                $this->status_log->updateStatus($id, LEGAL_RECOMMENDED_REJECTED, $request->reason);
                $notify_action = 'Reject';
            }

            $update_array = [
                'act_status' => $status,
                'updated_by' => Auth::id(),
                'updated_at' => Carbon::now(),
            ];
            $this->legalregisteract->actstatuschange($update_array, $id);
            $legalregiste_det = $this->legalregisteract->selectOne($id);

            $emails = array_to_string($this->users->getNotificationUsersByRole(ROLE_LEGAL_APPROVER_COO));
            $mail_content = getUsername(Auth::id()) . ' has ' . $notify_action . ' the Legal Recomender at ' . displaydateformat($legalregiste_det->created_at);
            $details = ([
                'title' =>  $notify_action,
                'mail_content' => $mail_content,
                'approved_by' => Auth::id(),
                'web_link' => admin_url('legal-register/legal-register-form/approval/' . encryptId($id))
            ]);

            if (!empty($emails)) {
                $email = $this->users->getEmailUsingId($emails);
                Mail::to($email)->queue(new legalRegisterActMail($details));
            }


            $img = admin_url('public/assets/images/favicon.png');
            $notificationData = array(
                'notification_type' => LEGAL_REGISTER_NOTIFICATION_TYPE,
                'module_type' => MODULE_TYPE_LEGAL_ACT,
                'notification_message' => 'Register Act Approved',
                'mobile_notification' => json_encode(array(
                    'module_id' => $id,
                    'title' =>  $notify_action,
                    'message' => getUsername(Auth::id()) . ' has ' . $notify_action . ' the Legal Recomender ',
                    'icon' => $img,
                    'module' => 1,
                    'style' => 'font-size: 1rem;'
                )),
                'web_link' => admin_url('legal-register/legal-register-form/approval/' . encryptId($id)),
                'assigned_user' => Auth::id(),
                'created_by' => Auth::id(),
            );

            notificationSave($notificationData);

            Session::flash('success', 'Your data has been updated Successfully');
            return redirect(admin_url('legal-register/legal-register-act/list'));
        } catch (Exception $ex) {
            Session::flash('error', 'Something went wrong');
            return redirect(admin_url('legal-register/legal-register-act/list'));
        }
    }
    public function approversubmit(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $action = $request->action;

            if ($action == "approve") {
                $status = LEGAL_APPROVER_APPROVED;
                $this->status_log->updateStatus($id, LEGAL_APPROVER_APPROVED, $request->reason);
                $form_status = ACT_CLOSED;
                $notify_action = 'Approve';
            } else {
                $status = LEGAL_APPROVER_REJECTED;
                $this->status_log->updateStatus($id, LEGAL_APPROVER_REJECTED, $request->reason);
                $form_status = ACT_PENDING;
                $notify_action = 'Reject';
            }

            $update_array = [
                'act_status' => $status,
                'form_status' => $form_status,
                'updated_by' => Auth::id(),
                'updated_at' => Carbon::now(),
                'last_approved_at' => Carbon::now(),
            ];
            $this->legalregisteract->actstatuschange($update_array, $id);
            $legalregiste_det = $this->legalregisteract->selectOne($id);

            $emails = $legalregiste_det->created_by;
            $mail_content = getUsername(Auth::id()) . ' has ' . $notify_action . ' the Legal Approval at ' . displaydateformat($legalregiste_det->created_at);
            $details = ([
                'title' =>  $notify_action,
                'mail_content' => $mail_content,
                'approved_by' => Auth::id(),
                'web_link' => admin_url('legal-register/legal-register-form/approval/' . encryptId($id))
            ]);

            if (!empty($emails)) {
                $email = $this->users->getEmailUsingId($emails);
                Mail::to($email)->queue(new legalRegisterActMail($details));
            }

            $img = admin_url('public/assets/images/favicon.png');
            $notificationData = array(
                'notification_type' => LEGAL_REGISTER_NOTIFICATION_TYPE,
                'module_type' => MODULE_TYPE_LEGAL_ACT,
                'notification_message' => 'Legal Approval Approved',
                'mobile_notification' => json_encode(array(
                    'module_id' => $id,
                    'title' =>  $notify_action,
                    'message' => getUsername(Auth::id()) . ' has ' . $notify_action . ' the Legal Recomender ',
                    'icon' => $img,
                    'module' => 1,
                    'style' => 'font-size: 1rem;'
                )),
                'web_link' => admin_url('legal-register/legal-register-form/approval/' . encryptId($id)),
                'assigned_user' => Auth::id(),
                'created_by' => Auth::id(),
            );

            notificationSave($notificationData);


            Session::flash('success', 'Your data has been updated Successfully');
            return redirect(admin_url('legal-register/legal-register-act/list'));
        } catch (Exception $ex) {
            Session::flash('error', 'Something went wrong');
            return redirect(admin_url('legal-register/legal-register-act/list'));
        }
    }

    public function ExportExcel(Request $request)
    {

        try {

            $allData = $this->legalregisteract->exportdata();
            if ($allData->isEmpty()) {
                Session::flash('error', 'No data found!');
                return redirect()->back();
            }

            $header = [
                __("common.sno"),
                'Act Auto Id',
                'Act Name List',
                __("common.status"),
                __("common.created_by"),
                __("common.created_date"),
            ];

            $i = 1;
            foreach ($allData as $data) {

                $export = [];
                $export[] =  $i;
                $export[] =  $data->act_id;
                $export[] =  $data->act_form_name;
                $export[] =  $data->status == 1 ? 'Active' : 'In-Active';
                $export[] =  getusername($data->created_by);
                $export[] =  Displaydateformat($data->created_at);

                $exportData[] = $export;

                $i++;
            }

            $writer = SimpleExcelWriter::streamDownload('Act List.xlsx')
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

            $allData = $this->legalregisteract->exportdata();
            if ($allData->isEmpty()) {
                Session::flash('error', 'No data found!');
                return redirect()->back();
            }

            $header = [
                __("common.sno"),
                'Act Auto Id',
                'Act Name List',
                __("common.status"),
                __("common.created_by"),
                __("common.created_date"),

            ];

            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => "Act List Details",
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

            $view = view('admin.legal_register.legal_register_act.pdf', $data);
            $html = $view->render();


            $mpdf->WriteHTML($html);

            $filename = "Act List.pdf";
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {

            report($ex);
        }
    }

    public function ExportExcelReport(Request $request)
    {
        try {
            $id = decryptId($request->id);

            $legalregisteract = $this->legalregisteract->selectOne($id);

            $legalregisters = $this->legalregister->find_foreignkey($legalregisteract->id);


            if (empty($legalregisteract) || $legalregisters->isEmpty()) {
                Session::flash('error', 'No data found!');
                return redirect()->back();
            }

            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            // === Title ===
            $sheet->mergeCells('A1:G1');
            $sheet->setCellValue('A1', strtoupper(($legalregisteract->act_form_name) ?? 'LEGAL REGISTER REPORT'));
            $sheet->getStyle('A1')->applyFromArray([
                'font' => ['bold' => true, 'size' => 14],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            ]);
            $sheet->getRowDimension('1')->setRowHeight(30);

            // === Headers ===
            $headers = ['PART', 'SECTION/REGULATION', 'SUMMARY ITEM', 'APPLICATION', 'COMPLIANCE (YES/NO/NA)', 'DOCUMENTS/RECORDS', 'REMARK'];
            $col = 'A';
            foreach ($headers as $header) {
                $sheet->setCellValue($col . '2', $header);
                $sheet->getColumnDimension($col)->setAutoSize(false);
                $sheet->getColumnDimension($col)->setWidth(25);
                $sheet->getStyle($col . '2')->applyFromArray([
                    'font' => ['bold' => true],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
                    'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFD9D9D9']],
                ]);
                $col++;
            }

            $sheet->getRowDimension('2')->setRowHeight(35);

            // === Data Rows ===
            $row = 3;
            foreach ($legalregisters as $data) {
                $sheet->setCellValue("A{$row}", $data->part ?? '-');
                $sheet->setCellValue("B{$row}", $data->section ?? '-');
                $sheet->setCellValue("C{$row}", $data->summery_item ?? '-');
                $sheet->setCellValue("D{$row}", getApplicationName($data->department) ?? '-');
                $sheet->setCellValue("E{$row}", DisplayCompliance($data->compliances) ?? '-');
                //uploads
                $docList = '-';
                $uploads = legalactfiles($data->id);

                if ($uploads && $uploads->count() > 0) {
                    $docList = implode("\n", $uploads->map(function ($upload) {
                        $url = asset('storage/uploads/legal_register/' . $upload->file_name);
                        $name = $upload->file_original_name ?? 'Download File';
                        return "=HYPERLINK(\"$url\", \"$name\")";
                    })->toArray());
                }



                $sheet->setCellValue("F{$row}", $docList);

                $sheet->setCellValue("G{$row}", $data->remark ?? '-');

                // Wrap text and border styling for all cells in row
                foreach (range('A', 'G') as $col) {
                    $sheet->getStyle($col . $row)->applyFromArray([
                        'alignment' => ['wrapText' => true, 'vertical' => Alignment::VERTICAL_TOP],
                        'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
                    ]);
                }

                $sheet->getRowDimension($row)->setRowHeight(-1); // Auto-adjust height
                $row++;
            }

            // === Output ===
            $fileName = 'Legal_Register_Report.xlsx';
            $writer = new Xlsx($spreadsheet);
            $tempPath = storage_path("app/public/{$fileName}");
            $writer->save($tempPath);

            return response()->download($tempPath)->deleteFileAfterSend(true);
        } catch (\Exception $ex) {
            report($ex);
            Session::flash('error', 'Something went wrong while exporting!');
            return redirect()->back();
        }
    }
}
