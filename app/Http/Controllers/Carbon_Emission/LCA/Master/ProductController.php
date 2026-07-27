<?php
namespace App\Http\Controllers\Carbon_Emission\LCA\Master;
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
class ProductController extends Controller
{
    private $carbon_lca_uom;
    private $product;
    public function __construct()
    {
        $this->carbon_lca_uom = new Carbon_Lca_Uom_Model;
        $this->product = new Carbon_Lca_Product_Model();
    }
    public function index(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data =  $this->product->list();
                    $datatables = Datatables::of($data['data'])
                        ->addIndexColumn()
                        ->addColumn('created_at', function ($row) {
                            return Displaydateformat($row->created_at);
                        })
                        ->addColumn('action', function ($row) {
                            $btn = '';
                            if (CheckUserPermission('edit')) {
                                $btn .= '<a href="' . admin_url('carbon/lca/product/edit/' . encryptId($row->id)) . '" class=" " title="' . __('common.edit') . '"><i class="fa-solid fa-pen-to-square text-info"></i> ';
                            }
                            if (CheckUserPermission('delete')) {
                                $btn .= '<a href="javascript:void(0);"  data-id="' . encryptId($row->id) . '"  data-login_id="' . encryptId($row->login_id) . '" class="recordDelete1" title="' . __('common.delete') . '"><i class="fa-solid fa-trash text-danger" ></i></i></a> ';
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
                    return response()->json(['status' => 'error', 'msg' => __('common.tryafter')], 406);
                }
            }
        }
        $uomList  = $this->carbon_lca_uom->where('status', '1')->get();
        $data = array(
            'uomList' => $uomList,
            'delete_url'=> admin_url('carbon/lca/product/delete')
        );
        return view('carbon_emission.lca.product.list', $data);
    }
    public function Add(Request $request)
    {
        try {
            $uomList  = $this->carbon_lca_uom->select('id', 'uom')->where('status', '1')->get();
            $data = array(
                'uomList' => $uomList
            );
            return view('carbon_emission.lca.product.add', $data);
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function Store(Request $request)
    {
        try {
            $rules = [
                'uom_id' => 'required',
                'product' => 'required',
            ];
            $messages = [
                'uom_id.required' => __('carbon.please_enter_uom_name'),
                'product.required' => __('carbon.please_enter_product_name'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $this->product->store();
                Session::flash('success', __('common.created_success_msg'));
            } catch (Exception $ex) {
                report($ex);
                Session::flash('error', __('common.something_went_wrong'));
            }
            return redirect(admin_url('carbon/lca/product/list'));
        } catch (Exception $ex) {
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('carbon/lca/product/list'));
        }
    }
    public function Edit(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $uomList  = $this->carbon_lca_uom->select('id', 'uom')->where('status', '1')->get();
            $product = $this->product->find($id);
            $data = array(
                'uomList' => $uomList,
                'product' => $product,
            );
            return view('carbon_emission.lca.product.edit', $data);
        } catch (Exception $error) {
            report($error->getMessage());
        }
    }
    public function Update(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $rules = [
                'uom_id' => 'required',
                'product' => 'required',
            ];
            $messages = [
                'uom_id.required' => __('carbon.please_enter_uom_name'),
                'product.required' => __('carbon.please_enter_product_name'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            $this->product->updates($id);
            Session::flash('success', __('common.updated_success_msg'));
            return redirect(admin_url('carbon/lca/product/list'));
        } catch (Exception $ex) {
            report($ex);
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('carbon/lca/product/list'));
        }
    }
    public function Delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->product->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => __('carbon.lca_product_deleted_success')], 200);
        } catch (Exception $ex) {
            report($ex);
            return response()->json(['status' => 'error', 'msg' => __('common.tryafter')], 406);
        }
    }
    public function ExportExcel(Request $request)
    {
        try {
            $allData = $this->product->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __('carbon.uom'),
                __('carbon.product'),
                __("common.created_date"),
            ];
            $i = 1;
            foreach ($allData as $data) {
                $export = [];
                $export[] =  $i;
                $export[] =  $data->uom;
                $export[] =  $data->product;
                $export[] =  Displaydateformat($data->created_at);
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload(__('carbon.lca_product_master_excel_filename'))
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
            $allData = $this->product->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                 __("common.sno"),
                __('carbon.uom'),
                __('carbon.product'),
                __("common.created_date"),
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => __('carbon.lca_product_pdf_details_title'),
            );
            $mpdf = \App\Services\Pdf\PdfService::make([
                'directionality' => app()->getLocale() == 'ar' ? 'rtl' : 'ltr',
            ]);
            $mpdf->setAutoTopMargin = 'stretch';
            $view = view('carbon_emission.lca.product.pdf', $data);
            $html = $view->render();
            $mpdf->WriteHTML($html);
            $filename = __('carbon.lca_product_master_pdf_filename');
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
        }
    }
  public function list(Request $request, $uomId)
    {
        $uomId = decryptId($uomId);
        $id = decryptId($request->id);
        $product = $this->product->ajaxList($uomId, $id);
        return response()->json($product);
    }
    public function Uniquecheck(Request $request)
    {
        if ($request->ajax()) {
            $product = $request->product;
            $uom_id = decryptId($request->uom_id);
            $id = $request->id;
            if ($id == '') {
                $record = $this->product->uniqueCheck($product, $uom_id);
            } else {
                $id = decryptId($id);
                $record = $this->product->ExistuniqueCheck($product, $uom_id, $id);
            }
            if ($record->count()) {
                return Response::json(false);
            }
            return Response::json(true);
        }
    }
}
