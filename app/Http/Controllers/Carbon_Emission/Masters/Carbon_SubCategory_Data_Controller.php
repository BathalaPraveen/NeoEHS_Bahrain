<?php
namespace App\Http\Controllers\Carbon_Emission\Masters;
use Illuminate\Support\Carbon;
use App\Models\Carbon_Emission\Masters\Carbon_Sub_Category_Data;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Spatie\SimpleExcel\SimpleExcelWriter;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use App\Models\Carbon_Emission\Masters\Carbon_Category_Master;
use App\Models\Carbon_Emission\Masters\Carbon_Subcat_Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Session;
use Exception;
use DataTables;
use Response;
class Carbon_SubCategory_Data_Controller extends Controller
{
    private $carbon_subcatdata;
    private $carbon_cat;
    private $Carbon_Subcat;
    public function __construct(Carbon_Sub_Category_Data $carbon_subcatdata, Carbon_Category_Master $carbon_cat, Carbon_Subcat_Model $Carbon_Subcat)
    {
        $this->carbon_subcatdata = $carbon_subcatdata;
        $this->carbon_cat = $carbon_cat;
        $this->Carbon_Subcat = $Carbon_Subcat;
    }
    public function index(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data =  $this->carbon_subcatdata->list();
                    $datatables = Datatables::of($data['data'])
                        ->addIndexColumn()
                        ->addColumn('created_at', function ($row) {
                            return Displaydateformat($row->created_at);
                        })
                        ->addColumn('action', function ($row) {
                            $btn = '';
                            if (CheckUserPermission('edit')) {
                                $btn .= '<a href="' . admin_url('carbon/subcatdata/edit/' . encryptId($row->id)) . '" class=" " title="' . __('common.edit') . '"><i class="fa-solid fa-pen-to-square text-info"></i> ';
                            }
                            if (CheckUserPermission('delete')) {
                                $btn .= '<a href="javascript:void(0);" class="recordDelete1" data-id="' . encryptId($row->id) . '" title="' . __('common.delete') . '">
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
            'delete_url' => admin_url('carbon/subcatdata/delete'),
        );
        return view('carbon_emission.master.subcategorydata.list', $data);
    }
    public function Add()
    {
        try {
            $categoryList  = $this->carbon_cat->select('id', 'category')->where('status', '1')->get();
            $data = array(
                'categoryList' => $categoryList,
            );
            return view('carbon_emission.master.subcategorydata.add', $data);
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
        }
    }
    public function getSubcategories($category_id): JsonResponse
    {
        try {
            $id = decryptId($category_id);
            $subcategoryList = $this->Carbon_Subcat
                ->select('id', 'subcategory')
                ->where('subcategory_status', '1')
                ->where('fk_cat_id', $id)
                ->get();
            return response()->json([
                'status' => true,
                'subcategoryList' => $subcategoryList
            ]);
        } catch (Exception $error) {
            dd($error);
            report($error);
            return response()->json([
                'status' => false,
                'message' => __('common.something_went_wrong')
            ], 500);
        }
    }
    public function Store(Request $request)
    {
        try {
            $rules = [
                'category' => 'required',
                'subcategory' => 'required',
                'subcategorydata' => 'required|array|min:1',
                'subcategorydata.*' => 'required',
            ];
            $messages = [
                'category.required' => __('carbon.category_required'),
                'subcategory.required' => __('carbon.subcategory_required'),
                'subcategorydata.required' => __('carbon.subcategory_data_required'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $subcategorydata = $this->carbon_subcatdata->store();
                Session::flash('success', __('common.created_success_msg'));
            } catch (Exception $ex) {
                dd($ex);
                report($ex);
                Session::flash('error', __('common.something_went_wrong'));
            }
            return redirect(admin_url('carbon/subcatdata/list'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('carbon/subcatdata/list'));
        }
    }
    public function Uniquecheck(Request $request)
    {
        if ($request->ajax()) {
            $subcategorydata = ($request->subcategorydata);
            $category = decryptId($request->category);
            $subcategory = decryptId($request->subcategory);
            $id = $request->id ?? null;
            if (!$id) {
                $exists = $this->carbon_subcatdata->where('subcategorydata', $subcategorydata)
                    ->where('fk_category_id', $category)
                    ->where('fk_subcategory_id', $subcategory)
                    ->exists();
            } else {
                $exists = $this->carbon_subcatdata->where('subcategorydata', $subcategorydata)
                    ->where('fk_category_id', $category)
                    ->where('fk_subcategory_id', $subcategory)
                    ->where('id', '!=', decryptId($id))
                    ->exists();
            }
            return response()->json(!$exists);
        }
    }
    public function Edit(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $subcategorydatas = $this->carbon_subcatdata->edit($id);
            $categoryList  = $this->carbon_cat->select('id', 'category')->where('status', '1')->get();
            $data = [
                'categoryList' => $categoryList,
                'subcategorydatas' => $subcategorydatas,
            ];
            return view('carbon_emission.master.subcategorydata.edit', $data);
        } catch (Exception $error) {
            dd($error);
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
                'subcategorydata.*' => 'required',
            ];
            $messages = [
                'category.required' => __('carbon.category_required'),
                'subcategory.required' => __('carbon.subcategory_required'),
                'subcategorydata.required' => __('carbon.subcategory_data_required'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $subcategorydata = $this->carbon_subcatdata->updates();
                Session::flash('success', __('common.updated_success_msg'));
            } catch (Exception $ex) {
                dd($ex);
                report($ex);
                Session::flash('error', __('common.something_went_wrong'));
            }
            return redirect(admin_url('carbon/subcatdata/list'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('carbon/subcatdata/list'));
        }
    }
    public function Delete_subcategorydata(Request $request)
    {
        try {
            $id = $request->id;
            $this->carbon_subcatdata->deletesinglerecord($id);
            return response()->json(['status' => 'success', 'msg' => __('carbon.subcategory_data_deleted_success')], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => __('common.tryafter')], 406);
        }
    }
    public function Delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->carbon_subcatdata->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => __('carbon.subcategory_data_deleted_success')], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => __('common.tryafter')], 406);
        }
    }
    public function exportPdf(Request $request)
    {
        try {
            $allData = $this->carbon_subcatdata->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.no_data_found'));
            }
            $header = [
                __("common.sno"),
                __('carbon.category'),
                __('carbon.subcategory'),
                __('carbon.subcategory_data'),
                __("common.created_date"),
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => __('carbon.subcategory_data_details'),
            );
            $mpdf = \App\Services\Pdf\PdfService::make([
                'directionality' => app()->getLocale() == 'ar' ? 'rtl' : 'ltr',
            ]);
            $mpdf->setAutoTopMargin = 'stretch';
            $mpdf->SetWatermarkText("NEOEHS", 0.2, 45);
            $view = view('carbon_emission.master.subcategorydata.pdf', $data);
            $html = $view->render();
            $mpdf->WriteHTML($html);
            $filename = __('carbon.subcategory_data_pdf') . ".pdf";
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function ExportExcel(Request $request)
    {
        try {
            $allData = $this->carbon_subcatdata->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.no_data_found'));
            }
            $header = [
                __("common.sno"),
                __('carbon.category'),
                __('carbon.subcategory'),
                __('carbon.subcategory_data'),
                __("common.created_date"),
            ];
            $i = 1;
            foreach ($allData as $data) {
                $export = [];
                $export[] =  $i;
                $export[] =  $data->category;
                $export[] =  $data->subcategory;
                $export[] =  $data->subcategorydata;
                $export[] =  Displaydateformat($data->created_at);
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload(__('carbon.subcategory_data_excel') . '.xlsx')
                ->addHeader($header)
                ->addRows(
                    $exportData
                );
        } catch (Exception $ex) {
            report($ex);
        }
    }
}
