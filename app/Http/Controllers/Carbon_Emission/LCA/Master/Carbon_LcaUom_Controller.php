<?php
namespace App\Http\Controllers\Carbon_Emission\LCA\Master;
use Illuminate\Support\Carbon;
use App\Models\Carbon_Emission\Lca\Master\Carbon_Lca_Uom_Model;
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
class Carbon_LcaUom_Controller extends Controller
{
    private $carbon_lca_uom;
    public function __construct()
    {
        $this->carbon_lca_uom = new Carbon_Lca_Uom_Model;
    }
      public function index(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data = $this->carbon_lca_uom->list();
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
                    return response()->json(['status' => 'error', 'msg' => 'Please try after some time'], 406);
                }
            }
            $data = array(
                'delete_url' =>  admin_url('carbon/lca/uom/delete')
            );
        }
        return view('carbon_emission.lca.uom.list', $data);
    }
    public function Store(Request $request)
    {
        try {
            $rules = [
                'uom' => 'required',
            ];
            $messages = [
                'uom' => 'Please enter the UOM',
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $uomdata = $this->carbon_lca_uom->store();
                Session::flash('success', 'Your data has been created successfully!');
            } catch (Exception $ex) {
                dd($ex);
                report($ex);
                Session::flash('error', 'Something went wrong, Please try after sometimes!');
            }
            return redirect(admin_url('carbon/lca/uom/list'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', 'Something went wrong, Please try after sometimes!');
            return redirect(admin_url('carbon/lca/uom/list'));
        }
    }
    public function edit($id)
    {
        $type_id = $id;
        $data = $this->carbon_lca_uom->where('id', '=', $type_id)->first();
        if ($data) {
            $encrypted_id = encryptId($data->id);
            return response()->json(['success' => true, 'data' => $data, 'encrypted_id' => $encrypted_id]);
        } else {
            return response()->json(['success' => false, 'message' => 'Data not found']);
        }
    }
    public function update(Request $request)
    {
        try {
            $id = decryptId($request->edit_id);
            $rules = [
                'edit_uom' => 'required',
            ];
            $messages = [
                'edit_uom.required' => 'Please enter UOM',
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            $this->carbon_lca_uom->updates($id);
            Session::flash('success', 'Your data has been updated successfully!');
            return redirect(admin_url('carbon/lca/uom/list'));
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
            Session::flash('error', 'Something went wrong, Please try after sometimes!');
            return redirect(admin_url('carbon/lca/uom/list'));
        }
    }
    public function Delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->carbon_lca_uom->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => 'UOM deleted successfully'], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => 'Please try after some time'], 406);
        }
    }
    public function exportPdf(Request $request)
    {
        try {
            $allData = $this->carbon_lca_uom->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', 'No data found');
            }
            $header = [
                __("common.sno"),
                 'UOM',
                __("common.created_date"),
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => "LCA UOM Details",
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
            $view = view('carbon_emission.lca.uom.export_pdf', $data);
            $html = $view->render();
            $mpdf->WriteHTML($html);
            $filename = "LCA UOM.pdf";
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function ExportExcel(Request $request)
    {
        try {
            $allData = $this->carbon_lca_uom->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', 'No data found');
            }
            $header = [
                __("common.sno"),
                'UOM',
                __("common.created_date")
            ];
            $i = 1;
            foreach ($allData as $data) {
                $export = [];
                $export[] =  $i;
                $export[] =  $data->uom;
                $export[] =  Displaydateformat($data->created_at);
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload('LCA UOM.xlsx')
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
            $uom = $request->uom;
            $id = $request->id;
            if ($id == '') {
                $record = $this->carbon_lca_uom->uniqueCheck($uom);
            } else {
                $id = decryptId($id);
                $record = $this->carbon_lca_uom->ExistuniqueCheck($uom, $id);
            }
            if ($record->count()) {
                return Response::json(false);
            }
            return Response::json(true);
        }
    }
}
