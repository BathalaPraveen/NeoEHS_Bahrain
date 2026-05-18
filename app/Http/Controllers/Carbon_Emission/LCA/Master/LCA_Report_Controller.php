<?php

namespace App\Http\Controllers\Carbon_Emission\LCA\Master;
use Illuminate\Support\Carbon;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Spatie\SimpleExcel\SimpleExcelWriter;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Auth;
use Session;
use Exception;
use DataTables;
use Response;
use Str;
use App\Models\Carbon_Emission\Lca\Master\Carbon_Lca_Uom_Model;
use App\Models\Carbon_Emission\Lca\Master\Carbon_Lca_Product_Model;
use App\Models\Carbon_Emission\Lca\Master\Carbon_Lca_Report_Model;

class LCA_Report_Controller extends Controller
{

    private $carbon_lca_uom;
    private $product;
    private $report;

    public function __construct()
    {
        $this->carbon_lca_uom = new Carbon_Lca_Uom_Model;
        $this->product = new Carbon_Lca_Product_Model();
        $this->report = new Carbon_Lca_Report_Model();
    }
    public function index(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data =  $this->report->list();
                    $datatables = Datatables::of($data['data'])
                        ->addIndexColumn()
                        ->addColumn('created_at', function ($row) {
                            return Displaydateformat($row->created_at);
                        })
                        ->addColumn('year', function ($row) {
                            return getFinancialYear($row->year);
                        })
                        ->addColumn('action', function ($row) {
                            $btn = '';
                            if (CheckUserPermission('edit')) {
                                $btn .= '<a href="' . admin_url('carbon/lca/report/edit/' . encryptId($row->id)) . '" class=" " title="Edit"><i class="fa-solid fa-pen-to-square text-info"></i> ';
                            }
                            if (CheckUserPermission('delete')) {
                                $btn .= '<a href="javascript:void(0);"  data-id="' . encryptId($row->id) . '"  data-login_id="' . encryptId($row->login_id) . '" class="recordDelete1" title="Delete"><i class="fa-solid fa-trash text-danger" ></i></i></a> ';
                            }
                            $btn .= ' <a href="' . admin_url('carbon/lca/report/pdf/' . encryptId($row->id)) . '" class="" title="PDF">
                            <i class="fas fa-file-pdf"></i>
                            </a>';
                            return $btn;
                        })
                        ->rawColumns(['action', 'created_date','year'])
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
        }
        $uomList  = $this->carbon_lca_uom->where('status', '1')->get();
        $data = array(
            'uomList' => $uomList,
            'delete_url'=> admin_url('carbon/lca/report/delete')
        );
        return view('carbon_emission.lca.report.list', $data);
    }
        public function Add(Request $request)
    {
        try {
            $user_id = Auth::id();
            $currentDateTime = Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');
            $username = getUsername($user_id);
            $uomList  = $this->carbon_lca_uom->select('id', 'uom')->where('status', '1')->get();
            $data = array(
                'uomList' => $uomList,
                'currentDateTime' => $currentDateTime,
                'username' => $username,
                'user_id' => $user_id,
            );
            return view('carbon_emission.lca.report.add', $data);
        } catch (Exception $ex) {
            report($ex);
        }
    }
      public function Store(Request $request)
    {
        try {
            $rules = [
                'year' => 'required|integer',
                'uom' => 'required',
                'product' => 'required',
                'revision' => 'required|integer|min:1',
                'footprint' => 'required|numeric|min:0'
            ];
           $messages = [
                'year.required' => 'Year is required',
                'year.integer' => 'Year must be a number',
                'uom.required' => 'Please select UOM Name',
                'product.required' => 'Please select Product Name',
                'revision.required' => 'Revision is required',
                'revision.integer' => 'Revision must be a number',
                'revision.min' => 'Revision must be at least 1',
                'footprint.required' => 'Foot Print is required',
                'footprint.numeric' => 'Foot Print must be a number',
                'footprint.min' => 'Foot Print cannot be negative',
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $this->report->store();
                Session::flash('success', 'Your data has been created successfully!');
            } catch (Exception $ex) {
                report($ex);
                dd($ex);
                Session::flash('error', 'Something went wrong, Please try after sometimes!');
            }
            return redirect(admin_url('carbon/lca/report/list'));
        } catch (Exception $ex) {
            Session::flash('error', 'Something went wrong, Please try after sometimes!');
            return redirect(admin_url('carbon/lca/report/list'));
        }
    }
     public function Edit(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $user_id = Auth::id();
            $username = getUsername($user_id);
            $currentDateTime = Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');
            $uomList  = $this->carbon_lca_uom->select('id', 'uom')->where('status', '1')->get();
            $reportdata = $this->report->find($id);

            $data = array(
                'uomList' => $uomList,
                'reportdata' => $reportdata,
                'user_id' => $user_id,
                'username' => $username,
                'currentDateTime' => $currentDateTime,
            );
            return view('carbon_emission.lca.report.edit', $data);
        } catch (Exception $error) {
            report($error->getMessage());
        }
    }
      public function Update(Request $request)
    {
        try {
              $id = decryptId($request->id);
            $rules = [
                'year' => 'required|integer',
                'uom' => 'required',
                'product' => 'required',
                'revision' => 'required|integer|min:1',
                'footprint' => 'required|numeric|min:0'
            ];
            $messages = [
                'year.required' => 'Year is required',
                'year.integer' => 'Year must be a number',
                'uom.required' => 'Please select UOM Name',
                'product.required' => 'Please select Product Name',
                'revision.required' => 'Revision is required',
                'revision.integer' => 'Revision must be a number',
                'revision.min' => 'Revision must be at least 1',
                'footprint.required' => 'Foot Print is required',
                'footprint.numeric' => 'Foot Print must be a number',
                'footprint.min' => 'Foot Print cannot be negative',
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $this->report->updates($id);
                Session::flash('success', 'Your data has been updated successfully!');
            } catch (Exception $ex) {
                dd($ex);
                report($ex);
                Session::flash('error', 'Something went wrong, Please try after sometimes!');
            }
            return redirect(admin_url('carbon/lca/report/list'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', 'Something went wrong, Please try after sometimes!');
            return redirect(admin_url('carbon/lca/report/list'));
        }
    }
    public function Pdf(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $LcaReportData = $this->report->find($id);
            $data = array(
                'LcaReportData' => $LcaReportData,
                'pagetitle' => "Product Carbon Footprint",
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
            $view = view('carbon_emission.lca.report.action_pdf', $data);
            $html = $view->render();
            $mpdf->WriteHTML($html);
            $filename = "LCA Report.pdf";
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
            dd($ex);
        }
    }

    public function Delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->report->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => 'LCA Report deleted successfully'], 200);
        } catch (Exception $ex) {
            report($ex);
            dd($ex);
            return response()->json(['status' => 'error', 'msg' => 'Please try after some time'], 406);
        }
    }
 public function ExportExcel(Request $request)
    {
        try {
            $allData = $this->report->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', 'No data found');
            }
            $header = [
                __("common.sno"),
                'Product',
                'UOM',
                'Foot Print',
                'Year',
                __("common.created_date"),
            ];
            $i = 1;
            foreach ($allData as $data) {
                $export = [];
                $export[] =  $i;
                $export[] =  $data->product;
                $export[] =  $data->uom;
                $export[] =  $data->footprint;
                $export[] =  getFinancialYear($data->year);
                $export[] =  Displaydateformat($data->created_at);
                $exportData[] = $export;

                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload('LCA Report.xlsx')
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
            $allData = $this->report->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', 'No data found');
            }
            $header = [
                 __("common.sno"),
                'Product',
                'UOM',
                'Foot Print',
                'Year',
                __("common.created_date"),
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => "LCA Report Details",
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
            $view = view('carbon_emission.lca.report.pdf', $data);
            $html = $view->render();
            $mpdf->WriteHTML($html);
            $filename = "LCA Report.pdf";
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
        }
    }
}
