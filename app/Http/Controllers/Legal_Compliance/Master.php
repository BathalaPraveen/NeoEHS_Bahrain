<?php
namespace App\Http\Controllers\Legal_Compliance;
use App\Models\Legal_Compliance\Master\Legal_Compliance_Model;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Spatie\SimpleExcel\SimpleExcelWriter;
use Illuminate\Support\Facades\Auth;
use Session;
use Exception;
use DataTables;
use Response;
class Master extends Controller
{
    private $typeof_compliance;
    public function __construct()
    {
        $this->typeof_compliance = new Legal_Compliance_Model();
    }
    public function index(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data = $this->typeof_compliance->list();
                    $datatables = Datatables::of($data['data'])
                        ->addIndexColumn()
                        ->addColumn('created_at', function ($row) {
                            return Displaydateformat($row->created_at);
                        })
                        ->addColumn('action', function ($row) {
                            $btn = '';
                            if (CheckUserPermission('edit')) {
                                $btn .= '<a href="#" class="edit-btn" data-id="' . $row->haz_type_auto_id . '" data-bs-toggle="modal" data-bs-target="#editModal">
                                        <i class="fa-solid fa-pen-to-square text-info"></i>
                                    </a>';
                            }
                            if (CheckUserPermission('delete')) {
                                $btn .= '<a href="javascript:void(0);" class="recordDelete1" data-id="' . encryptId($row->haz_type_auto_id) . '" title="Delete">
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
                    return response()->json(['status' => 'error', 'msg' => 'Please try after some time'], 406);
                }
            }
            $data = array(
                'delete_url' => admin_url('legal/master/delete')
            );
        }
        return view('legal_compliance.master.list', $data);
    }
    public function Store(Request $request)
    {
        try {
            $rules = [
                'type_com' => 'required',
            ];
            $messages = [
                'type_com.required' => __('legal.type_com_required'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $Typeofcomp = $this->typeof_compliance->store();
                Session::flash('success', __('common.created_success_msg'));
            } catch (Exception $ex) {
                dd($ex);
                report($ex);
                Session::flash('error', __('common.something_went_wrong'));
            }
            return redirect(admin_url('legal/master'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('legal/master'));
        }
    }
    public function edit($id)
    {
        $type_id = $id;
        $data = $this->typeof_compliance->where('haz_type_auto_id', '=', $type_id)->first();
        if ($data) {
            $encrypted_id = encryptId($data->haz_type_auto_id);
            return response()->json(['success' => true, 'data' => $data, 'encrypted_id' => $encrypted_id]);
        } else {
            return response()->json(['success' => false, 'message' => __('common.data_not_found')]);
        }
    }
    public function update(Request $request)
    {
        try {
            $id = decryptId($request->haz_type_auto_id);
            $rules = [
                'edit_type_com' => 'required',
            ];
            $messages = [
                'edit_type_com.required' => __('legal.type_com_required'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            $this->typeof_compliance->updates($id);
            Session::flash('success', __('common.updated_success_msg'));
            return redirect(admin_url('legal/master'));
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('legal/master'));
        }
    }
    public function Delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->typeof_compliance->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => __('legal.type_of_legal_compliance_deleted_success')], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => __('common.tryafter')], 406);
        }
    }
    public function exportPdf(Request $request)
    {
        try {
            $allData = $this->typeof_compliance->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __('legal.type_of_legal_compliance'),
                __("common.created_date"),
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => __('legal.type_of_legal_compliance_details'),
            );
             $property = [
                'tempDir' => public_path('pdf/temp/'),
                'mode' => 'utf-8',
                'format' => 'A4',
                'default_font' => 'dejavusans',
            ];
            $mpdf = new \Mpdf\Mpdf($property);
            $mpdf->setAutoTopMargin = 'stretch';
            $mpdf->SetWatermarkText("NEOEHS", 0.2, 45);
            $view = view('legal_compliance.master.export_pdf',$data);
            $html = $view->render();
             if (app()->getLocale() != 'ar') {
                $mpdf->autoScriptToLang = true;
                $mpdf->autoLangToFont = true;
            }
            $mpdf->WriteHTML($html);
            $filename = __('legal.type_of_legal_compliance') . ".pdf";
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function ExportExcel(Request $request)
    {
        try {
            $allData = $this->typeof_compliance->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __('legal.type_of_legal_compliance'),
                __("common.created_date")
            ];
            $i = 1;
            foreach ($allData as $data) {
                $export = [];
                $export[] =  $i;
                $export[] =  $data->haz_type_name;
                $export[] =  Displaydateformat($data->created_at);
                  if (app()->getLocale() == 'ar') {
                    $export = array_reverse($export);
                }
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload(__('legal.type_of_legal_compliance') . '.xlsx')
                ->addHeader($header)
                ->addRows(
                    $exportData
                );
        } catch (Exception $ex) {
            report($ex);
        }
    }
     public function Uniquecheck(Request $request)
    {
        if ($request->ajax()) {
            $typeof_compliance = $request->typeof_compliance;
            $id = $request->id;
            if ($id == '') {
                $record = $this->typeof_compliance->uniqueCheck($typeof_compliance);
            } else {
                $id = decryptId($id);
                $record = $this->typeof_compliance->ExistuniqueCheck($typeof_compliance, $id);
            }
            if ($record->count()) {
                return Response::json(false);
            }
            return Response::json(true);
        }
    }
}
