<?php
namespace App\Http\Controllers\Inspection;
use App\Http\Controllers\Controller;
use App\Models\Inspection\Inspection_SubCategoryData_Model;
use App\Models\Inspection\Inspection_SubCategory_Model;
use App\Models\Inspection\Inspection_Category_Model;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Spatie\SimpleExcel\SimpleExcelWriter;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Exception;
use DataTables;
use Response;
class Inspection_SubCategoryData extends Controller
{
    private $inspection_category;
    private $inspection_subcategory;
    private $inspection_subcategorydata;
    public function __construct()
    {
        $this->inspection_category = new Inspection_Category_Model();
        $this->inspection_subcategory = new Inspection_SubCategory_Model();
        $this->inspection_subcategorydata = new Inspection_SubCategoryData_Model();
    }
    public function index(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data =  $this->inspection_subcategorydata->list();
                    $datatables = Datatables::of($data['data'])
                        ->addIndexColumn()
                        ->addColumn('created_at', function ($row) {
                            return Displaydateformat($row->created_at);
                        })
                        ->addColumn('action', function ($row) {
                            $btn = '';
                            if (CheckUserPermission('edit')) {
                                $btn .= '<a href="' . admin_url('inspection_subcategorydata/edit/' . encryptId($row->id)) . '" class=" " title="Edit"><i class="fa-solid fa-pen-to-square text-info"></i> ';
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
                    return response()->json(['status' => 'error', 'msg' => __('common.tryafter')], 406);
                }
            }
        }
        $data = array(
            'delete_url' => admin_url('inspection_subcategorydata/delete'),
        );
        return view('inspection_subcategorydata.list',$data);
    }
    public function Add()
    {
        try {
            $categoryList  = $this->inspection_category->select('id', 'category')->where('category_status', '1')->get();
            $data = array(
                'categoryList' => $categoryList,
            );
            return view('inspection_subcategorydata.add', $data);
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function Store(Request $request)
    {
        try {
            $rules = [
                'category' => 'required',
                'subcategory' => 'required',
                'subcategorydata' => 'required|array|min:1',
                'subcategorydata.*' => 'required|string|max:255',
            ];
            $messages = [
                'category.required' => __('safety_inspection_management.please_select_category'),
                'subcategory.required' => __('safety_inspection_management.select_sub_category'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $subcategorydata = $this->inspection_subcategorydata->store();
                Session::flash('success', __('common.created_success_msg'));
            } catch (Exception $ex) {
                dd($ex);
                report($ex);
                Session::flash('error', __('common.something_went_wrong'));
            }
            return redirect(admin_url('inspection_subcategorydata/list'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('inspection_subcategorydata/list'));
        }
    }
    public function Delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->inspection_subcategorydata->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => __('safety_inspection_management.subcategorydata_deleted')], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => __('common.tryafter')], 406);
        }
    }
    public function Delete_subcategorydata(Request $request)
    {
        try {
            $id = $request->id;
            $this->inspection_subcategorydata->deletesinglerecord($id);
            return response()->json(['status' => 'success', 'msg' => __('safety_inspection_management.subcategorydata_deleted')], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => __('common.tryafter')], 406);
        }
    }
    public function Edit(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $subcategorydatas = $this->inspection_subcategorydata->find($id);
            $categoryList  = $this->inspection_category->select('id', 'category')->where('category_status', '1')->get();
            $data = [
                'categoryList' => $categoryList,
                'subcategorydatas' => $subcategorydatas,
            ];
            return view('inspection_subcategorydata.edit', $data);
        } catch (Exception $error) {
            report($error->getMessage());
        }
    }
    public function Update(Request $request)
    {
        try {
            $rules = [
                'category' => 'required',
                'subcategory' => 'required',
                'subcategorydata' => 'required|array|min:1',
                'subcategorydata.*' => 'required|string|max:255',
            ];
            $messages = [
                'category.required' => __('safety_inspection_management.please_select_category'),
                'subcategory.required' => __('safety_inspection_management.select_sub_category'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $subcategorydata = $this->inspection_subcategorydata->updates();
                Session::flash('success', __('common.updated_success_msg'));
            } catch (Exception $ex) {
                dd($ex);
                report($ex);
                Session::flash('error', __('common.something_went_wrong'));
            }
            return redirect(admin_url('inspection_subcategorydata/list'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('inspection_subcategorydata/list'));
        }
    }
    public function exportPdf(Request $request)
    {
        try {
            $allData = $this->inspection_subcategorydata->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __('safety_inspection_management.category'),
                __('safety_inspection_management.sub_category'),
                __('safety_inspection_management.sub_category_data'),
                __("common.created_date"),
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => __('safety_inspection_management.pagetitle_subcategorydata'),
            );
            $mpdf = \App\Services\Pdf\PdfService::make([
                'directionality' => app()->getLocale() == 'ar' ? 'rtl' : 'ltr',
            ]);
            $mpdf->setAutoTopMargin = 'stretch';
            $mpdf->SetWatermarkText("KBL", 0.2, 45);
            $mpdf->showWatermarkText = true;
            $view = view('inspection_subcategorydata.pdf', $data);
            $html = $view->render();
            $mpdf->autoScriptToLang = true;
            $mpdf->autoLangToFont = true;
            $mpdf->WriteHTML($html);
            $filename = __("safety_inspection_management.filename_subcategorydata_pdf");
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function ExportExcel(Request $request)
    {
        try {
            $allData = $this->inspection_subcategorydata->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __('safety_inspection_management.category'),
                __('safety_inspection_management.sub_category'),
                __('safety_inspection_management.sub_category_data'),
                __("common.created_date"),
            ];
            if (app()->getLocale() == 'ar') {
                $header = array_reverse($header);
            }
            $i = 1;
            foreach ($allData as $data) {
                $export = [];
                $export[] =  $i;
                $export[] =  $data->category;
                $export[] =  $data->subcategory;
                $export[] =  $data->subcategorydata;
                $export[] =  Displaydateformat($data->created_at);
                if (app()->getLocale() == 'ar') {
                    $export = array_reverse($export);
                }
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload(__('safety_inspection_management.filename_subcategorydata_xlsx'))
                ->addHeader($header)
                ->addRows(
                    $exportData
                );
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function SubDataUnique(Request $request)
    {
        if ($request->ajax()) {
            $subcategorydata = trim($request->subcategorydata);
            $cat = decryptId($request->category);
            $subcat = $request->subcategory;
            $data_id = $request->data_id;
            $query = $this->inspection_subcategorydata
                ->whereRaw('LOWER(subcategorydata) = ?', [strtolower($subcategorydata)])
                ->where('fk_category_id', $cat)
                ->where('fk_subcategory_id', $subcat);
            if (!empty($data_id)) {
                $query->where('id', '!=', $data_id);
            }
            $exists = $query->exists();
            return response()->json(!$exists);
        }
    }
}
