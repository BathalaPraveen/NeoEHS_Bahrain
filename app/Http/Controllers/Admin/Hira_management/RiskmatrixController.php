<?php

namespace App\Http\Controllers\Admin\Hira_management;
use App\Models\Admin\Hira_management\Risk_Master_Model;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Spatie\SimpleExcel\SimpleExcelWriter;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Exception;
use DataTables;
use Response;

class RiskmatrixController extends Controller
{
    private $risk_master;
    public function __construct()
    {
        $this->risk_master = new Risk_Master_Model();
    }
    public function index(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data =  $this->risk_master->list();
                    $datatables = Datatables::of($data['data'])
                        ->addIndexColumn()
                        ->addColumn('created_at', function ($row) {
                            return Displaydateformat($row->created_at);
                        })
                        ->addColumn('action', function ($row) {
                            $btn = '';
                            if (CheckUserPermission('edit')) {
                                $btn .= '<a href="#" class="edit-btn" data-id="' . $row->risk_rate_auto_id  . '" data-bs-toggle="modal" data-bs-target="#editModal">
                                        <i class="fa-solid fa-pen-to-square text-info"></i>
                                    </a>';
                            }
                            if (CheckUserPermission('delete')) {
                                $btn .= '<a href="javascript:void(0);" class="recordDelete1" data-id="' . encryptId($row->risk_rate_auto_id ) . '" data-login_id="' . encryptId($row->login_id) . '" title="' . __('common.delete') . '">
                                        <i class="fa-solid fa-trash text-danger"></i>
                                     </a>';
                            }

                            return $btn;
                        })
                        ->rawColumns(['action', 'created_date'])
                        ->setFilteredRecords($data['total_records'])
                        ->setTotalRecords($data['total_records'])
                        ->skipPaging()
                        ->make(true);
                    return $datatables;
                } catch (Exception $ex) {
                    dd($ex);
                    return response()->json(['status' => 'error', 'msg' =>  __('common.tryafter')], 406);
                }
            }
        }

        $severity = ['' => __('hira.label_select_severity'), '1' => '1', '2' => '2', '3' => '3', '4' => '4', '5' => '5'];
        $likelihood = ['' => __('hira.label_select_likelihood'), '1' => '1', '2' => '2', '3' => '3', '4' => '4', '5' => '5'];

         $data = array(
            'severity' => $severity,
            'likelihood' => $likelihood,
            'delete_url' => admin_url('risk_matrix/delete'),
        );
        return view('admin.hira_management.risk_master.list',$data);
    }
    public function Store(Request $request)
    {
        try {
            $rules = [
                'severity' => 'required',
                'likelihood' => 'required',
            ];
            $messages = [
                'severity.required' => __('hira.val_severity_required'),
                'likelihood.required' => __('hira.val_likelihood_required'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $doctypedata = $this->risk_master->store();
                Session::flash('success', __('common.created_success_msg'));
            } catch (Exception $ex) {
                dd($ex);
                report($ex);
                Session::flash('error', __('hira.something_went_wrong_retry'));
            }
            return redirect(admin_url('risk_matrix/list'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', __('hira.something_went_wrong_retry'));
            return redirect(admin_url('risk_matrix/list'));
        }
    }
    public function edit($id)
    {
        $hse_id = $id;
        $data = $this->risk_master->where('risk_rate_auto_id', '=', $hse_id)->first();
        if ($data) {
            $encrypted_id = encryptId($data->risk_rate_auto_id);
            return response()->json(['success' => true, 'data' => $data, 'encrypted_id' => $encrypted_id]);
        } else {
            return response()->json(['success' => false, 'message' => __('hira.data_not_found')]);
        }
    }
    public function update(Request $request)
    {
        try {
            $id = decryptId($request->risk_rate_auto_id);
             $rules = [
                'severity' => 'required',
                'likelihood' => 'required',
            ];
            $messages = [
                'severity.required' => __('hira.val_severity_required'),
                'likelihood.required' => __('hira.val_likelihood_required'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            $this->risk_master->updates($id);
            Session::flash('success', __('common.updated_success_msg'));
            return redirect(admin_url('risk_matrix/list'));
        } catch (Exception $ex) {
            report($ex);
            Session::flash('error', __('hira.something_went_wrong_retry'));
            return redirect(admin_url('risk_matrix/list'));
        }
    }
    public function Delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->risk_master->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => __('hira.risk_matrix_deleted_successfully')], 200);
        } catch (Exception $ex) {

            return response()->json(['status' => 'error', 'msg' =>  __('common.tryafter')], 406);
        }
    }
    public function exportPdf(Request $request)
    {
        try {
            $allData = $this->risk_master->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __('hira.severity_rating'),
                __('hira.likelihood_rating'),
                __('hira.risk_rating'),
                __("common.created_date"),
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => __('hira.risk_details'),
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
            $mpdf->SetWatermarkText("KBL", 0.2, 45);
            $mpdf->showWatermarkText = true;
            $view = view('admin.hira_management.risk_master.exportpdf', $data);
            $html = $view->render();
            $mpdf->WriteHTML($html);
            $filename = __('hira.risk_matrix_pdf_filename');
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);

        }
    }
    public function ExportExcel(Request $request)
    {
        try {
            $allData = $this->risk_master->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
               $header = [
                __("common.sno"),
                __('hira.severity_rating'),
                __('hira.likelihood_rating'),
                __('hira.risk_rating'),
                __("common.created_date"),
            ];
              if (app()->getLocale() == 'ar') {
                $header = array_reverse($header);
            }
            $exportData = [];
            $i = 1;
            foreach ($allData as $data) {
                $export = [];
                $export[] =  $i;
                $export[] =  $data->severity;
                $export[] =  $data->likelihood;
                $export[] =  $data->risk_rate;
                $export[] =  Displaydateformat($data->created_at);
                 if (app()->getLocale() == 'ar') {
                    $export = array_reverse($export);
                }
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload(__('hira.risk_matrix') . '.xlsx')
                ->addHeader($header)
                ->addRows(
                    $exportData
                );
        } catch (Exception $ex) {
            report($ex);
        }
    }

    public function uniqueCheck(Request $request)
    {
        if ($request->ajax()) {

            $severity   = $request->severity;
            $likelihood = $request->likelihood;
            $id         = $request->id;

            $query =$this->risk_master->where('severity', $severity)->where('likelihood', $likelihood);

            if (!empty($id)) {
                $id = decryptId($id);
                $query->where('risk_rate_auto_id', '!=', $id);
            }

            if ($query->exists()) {
                return response()->json(false);
            }

            return response()->json(true);
        }
    }

}
