<?php
namespace App\Http\Controllers\Policy_Management;
use Illuminate\Support\Carbon;
use App\Models\Policy_Management\Masters\Policy_Version_Master;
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
class Policy_Version_Controller extends Controller
{
    private $poli_version;
    public function __construct()
    {
        $this->poli_version = new Policy_Version_Master;
    }
      public function index(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data = $this->poli_version->list();
                    $datatables = Datatables::of($data['data'])
                        ->addIndexColumn()
                        ->addColumn('created_date', function ($row) {
                            return Displaydateformat($row->created_at);
                        })
                        ->addColumn('action', function ($row) {
                            $btn = '';
                            if (CheckUserPermission('edit')) {
                                $btn .= '<a href="#" class="edit-btn" data-id="' . $row->id . '" data-bs-toggle="modal" data-bs-target="#editModal">
                                        <i class="fa-solid fa-pen-to-square text-info"></i>
                                    </a>';
                            }
                            if (CheckUserPermission('delete')) {
                                $btn .= '<a href="javascript:void(0);" class="recordDelete1" data-id="' . encryptId($row->id) . '" title="Delete">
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
                    return response()->json([
                        'status' => 'error',
                        'msg' => __('policy.try_after_some_time')
                    ], 406);
                }
            }
            $data = array(
                'delete_url' =>admin_url('policy/version/delete')
            );
        }
        return view('policy_management.master.version.list', $data);
    }
    public function Store(Request $request)
    {
        try {
            $rules = [
                'version' => 'required',
            ];
            $messages = [
                'version.required' => __('policy.enter_version'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $versiondata = $this->poli_version->store();
                Session::flash('success', __('policy.create_success'));
            } catch (Exception $ex) {
                dd($ex);
                report($ex);
               Session::flash('error', __('policy.something_wrong'));
            }
            return redirect(admin_url('policy/version'));
        } catch (Exception $ex) {
            dd($ex);
           Session::flash('error', __('policy.something_wrong'));
            return redirect(admin_url('policy/version'));
        }
    }
    public function edit($id)
    {
        $type_id = $id;
        $data = $this->poli_version->where('id', '=', $type_id)->first();
        if ($data) {
            $encrypted_id = encryptId($data->id);
            return response()->json(['success' => true, 'data' => $data, 'encrypted_id' => $encrypted_id]);
        } else {
            return response()->json([
                'success' => false,
                'message' => __('policy.data_not_found')
            ]);
        }
    }
    public function update(Request $request)
    {
        try {
            $id = decryptId($request->edit_id);
            $rules = [
                'edit_version' => 'required',
            ];
            $messages = [
                'edit_version.required' => __('policy_version.enter_version'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            $this->poli_version->updates($id);
            Session::flash('success', __('policy.update_success'));
            return redirect(admin_url('policy/version'));
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
           Session::flash('error', __('policy.something_wrong'));
            return redirect(admin_url('policy/version'));
        }
    }
    public function Delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->poli_version->deleterecord($id);
            return response()->json([
            'status' => 'success',
            'msg' => __('policy.delete_success')
        ], 200);
        } catch (Exception $ex) {
            return response()->json([
            'status' => 'error',
            'msg' => __('policy.try_after_some_time')
        ], 406);
        }
    }
    public function exportPdf(Request $request)
    {
        try {
            $allData = $this->poli_version->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('policy_version.no_data_found'));
            }
            $header = [
                __("common.sno"),
                 __('policy.version'),
                __("common.created_date"),
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => __('policy.version_details'),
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
            $view = view('policy_management.master.version.export_pdf', $data);
            $html = $view->render();
            $mpdf->autoScriptToLang = true;
            $mpdf->autoLangToFont = true;
            $mpdf->WriteHTML($html);
            $filename = __('policy.version') . '.pdf';
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function ExportExcel(Request $request)
    {
        try {
            $allData = $this->poli_version->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('policy_version.no_data_found'));
            }
            $header = [
                __("common.sno"),
                __('policy.version'),
                __("common.created_date")
            ];
              if (app()->getLocale() == 'ar') {
                $header = array_reverse($header);
            }
            $i = 1;
            foreach ($allData as $data) {
                $export = [];
                $export[] =  $i;
                $export[] =  $data->version;
                $export[] =  Displaydateformat($data->created_at);
                 if (app()->getLocale() == 'ar') {
                    $export = array_reverse($export);
                }
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload(__('policy_version.version') . '.xlsx')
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
            $version = $request->version;
            $id = $request->id;
            if ($id == '') {
                $record = $this->poli_version->uniqueCheck($version);
            } else {
                $id = decryptId($id);
                $record = $this->poli_version->ExistuniqueCheck($version, $id);
            }
            if ($record->count()) {
                return Response::json(false);
            }
            return Response::json(true);
        }
    }
}
