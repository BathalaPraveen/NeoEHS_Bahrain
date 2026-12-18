<?php
namespace App\Http\Controllers\Audit;
use App\Models\Audit\Audit_type_model;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Spatie\SimpleExcel\SimpleExcelWriter;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Exception;
use DataTables;
use Response;
class Audit_type extends Controller
{
    private $audit_type;
    public function __construct()
    {
        $this->audit_type = new Audit_type_model();
    }
    public function index(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data =  $this->audit_type->list();
                    $datatables = Datatables::of($data['data'])
                        ->addIndexColumn()
                        ->addColumn('created_at', function ($row) {
                            return Displaydateformat($row->created_at);
                        })
                        ->addColumn('action', function ($row) {
                            $btn = '';
                            $btn .= '<a href="#" class="edit-btn" data-id="' . $row->audit_id . '" data-bs-toggle="modal" data-bs-target="#editModal">
                                        <i class="fa-solid fa-pen-to-square text-info"></i>
                                    </a>';
                            $btn .= '<a href="javascript:void(0);" class="recordDelete1" data-id="' . encryptId($row->audit_id) . '" data-login_id="' . encryptId($row->login_id) . '" title="' . __('common.delete') . '">
                                        <i class="fa-solid fa-trash text-danger"></i>
                                     </a>';
                            return $btn;
                        })
                        ->rawColumns(['action', 'created_at'])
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
        $data = array(
            'delete_url' => admin_url('audit_type/delete'),
        );
        return view('audit_management.audit_type.list', $data);
    }
    public function Store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'audit_type' => 'required|string|max:255',
            ], [
                'audit_type.required' => __('audit.audit_type_name_required'),
            ]);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            if ($this->audit_type->UniqueCheck(trim((string) $request->audit_type))->count()) {
                return redirect()->back()->withErrors(['audit_type' => __('validation.unique', ['attribute' => __('audit.audit_type')])])->withInput();
            }
            try {
                $designation = $this->audit_type->store();
                Session::flash('success', __('common.created_success_msg'));
            } catch (Exception $ex) {
                dd($ex);
                report($ex);
                Session::flash('error', __('common.something_went_wrong'));
            }
            return redirect(admin_url('audit_type/list'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('audit_type/list'));
        }
    }
    public function edit($id)
    {
        $audt_id = $id;
        $data = $this->audit_type->where('audit_id', '=', $audt_id)->first();
        if ($data) {
            $encrypted_id = encryptId($data->audit_id);
            return response()->json(['success' => true, 'data' => $data, 'encrypted_id' => $encrypted_id]);
        } else {
            return response()->json(['success' => false, 'message' => __('common.data_not_found')]);
        }
    }
    public function update(Request $request)
    {
        try {
            $id = decryptId($request->audit_id);
            $validator = Validator::make($request->all(), [
                'audit_type' => 'required|string|max:255',
            ], [
                'audit_type.required' => __('audit.audit_type_name_required'),
            ]);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            if ($this->audit_type->ExistuniqueCheck(trim((string) $request->audit_type), $id)->count()) {
                return redirect()->back()->withErrors(['audit_type' => __('validation.unique', ['attribute' => __('audit.audit_type')])])->withInput();
            }
            $this->audit_type->updates($id);
            Session::flash('success', __('common.updated_success_msg'));
            return redirect(admin_url('audit_type/list'));
        } catch (Exception $ex) {
            report($ex);
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('audit_type/list'));
        }
    }
    public function Delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->audit_type->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => __('audit.audit_type_deleted_success')], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => __('common.tryafter')], 406);
        }
    }
    public function ExportPdf(Request $request)
    {
        try {
            $allData = $this->audit_type->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __('audit.audit_type'),
                __("common.created_date"),
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => __('audit.audit_type_pdf_title'),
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
            $view = view('audit_management.audit_type.pdf', $data);
            $html = $view->render();
            $mpdf->autoScriptToLang = true;
            $mpdf->autoLangToFont = true;
            $mpdf->WriteHTML($html);
            $filename = __('audit.audit_type_pdf_filename');
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function ExportExcel(Request $request)
    {
        try {
            $allData = $this->audit_type->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __('audit.audit_type'),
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
                $export[] =  $data->audit_type;
                $export[] =  Displaydateformat($data->created_at);
                if (app()->getLocale() == 'ar') {
                    $export = array_reverse($export);
                }
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload(__('audit.audit_type_xlsx_filename'))
                ->addHeader($header)
                ->addRows(
                    $exportData
                );
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function CatUniquecheck(Request $request)
    {
        if ($request->ajax()) {
            $audit_type = $request->audit_type;
            $id = $request->id;
            if ($id == '') {
                $record = $this->audit_type->uniqueCheck($audit_type);
            } else {
                $id = decryptId($id);
                $record = $this->audit_type->ExistuniqueCheck($audit_type, $id);
            }
            if ($record->count()) {
                return Response::json(false);
            }
            return Response::json(true);
        }
    }
}
