<?php
namespace App\Http\Controllers\Carbon_Emission\Masters;
use App\Models\Carbon_Emission\Masters\Carbon_Sub_Category_Data;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Spatie\SimpleExcel\SimpleExcelWriter;
use Illuminate\Support\Facades\Auth;
use App\Models\Carbon_Emission\Masters\Carbon_Category_Master;
use App\Models\Carbon_Emission\Masters\Carbon_Subcat_Model;
use App\Models\Carbon_Emission\Masters\Carbon_Particular_Model;
use App\Models\Carbon_Emission\Masters\Carbon_Country_Model;
use App\Models\Carbon_Emission\Masters\Carbon_Location_Model;
use App\Models\Carbon_Emission\Masters\Carbon_Uom_Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Session;
use Exception;
use DataTables;
class Carbon_Particulars_Controller extends Controller
{
    private $carbon_subcatdata;
    private $carbon_cat;
    private $Carbon_Subcat;
    private $particular;
    private $carbon_country;
    private $carbon_location;
    private $carbon_uom;
    public function __construct(
        Carbon_Sub_Category_Data $carbon_subcatdata,
        Carbon_Category_Master $carbon_cat,
        Carbon_Subcat_Model $Carbon_Subcat,
        Carbon_Particular_Model $particular,
        Carbon_Country_Model $carbon_country,
        Carbon_Location_Model $carbon_location,
        Carbon_Uom_Model $carbon_uom
    ) {
        $this->carbon_subcatdata = $carbon_subcatdata;
        $this->carbon_cat = $carbon_cat;
        $this->Carbon_Subcat = $Carbon_Subcat;
        $this->particular = $particular;
        $this->carbon_country = $carbon_country;
        $this->carbon_location = $carbon_location;
        $this->carbon_uom = $carbon_uom;
    }
    public function index(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data =  $this->particular->list();
                    $datatables = Datatables::of($data['data'])
                        ->addIndexColumn()
                        ->addColumn('created_at', function ($row) {
                            return Displaydateformat($row->created_at);
                        })
                        ->addColumn('action', function ($row) {
                            $btn = '';
                            if (CheckUserPermission('edit')) {
                                $btn .= '<a href="' . admin_url('carbon/particulars/edit/' . encryptId($row->id)) . '" class=" " title="' . __('common.edit') . '"><i class="fa-solid fa-pen-to-square text-info"></i> ';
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
            'delete_url' => admin_url('carbon/particulars/delete'),
        );
        return view('carbon_emission.master.particular.list', $data);
    }
    public function Add()
    {
        try {
            $categoryList  = $this->carbon_cat->select('id', 'category')->where('status', '1')->get();
            $countryList  = $this->carbon_country->select('id', 'country')->where('status', '1')->get();
            $uomList  = $this->carbon_uom->select('id', 'uom')->where('status', '1')->get();
            $data = array(
                'categoryList' => $categoryList,
                'countryList' => $countryList,
                'uomList' => $uomList,
            );
            return view('carbon_emission.master.particular.add', $data);
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
        }
    }
    public function getSubcategories($category_id): JsonResponse
    {
        try {
            $id = ($category_id);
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
                'message' => __('carbon.something_went_wrong_fetching_subcategories')
            ], 500);
        }
    }
    public function getSubcategoriesdata($subcategoryId): JsonResponse
    {
        try {
            $id = $subcategoryId;
            $subcategorydataList = $this->carbon_subcatdata
                ->select('id', 'subcategorydata')
                ->where('subcategorydata_status', '1')
                ->where('fk_subcategory_id', $id)
                ->get();
            return response()->json([
                'status' => true,
                'subcategorydataList' => $subcategorydataList
            ]);
        } catch (Exception $error) {
            dd($error);
            report($error);
            return response()->json([
                'status' => false,
                'message' => __('carbon.something_went_wrong_fetching_subcategories_data')
            ], 500);
        }
    }
    public function getparticulardata($carbonlocationId, $subcategorydataId): JsonResponse
    {
        try {
            $locationId = decryptId($carbonlocationId);
            $carbon_particularList = $this->particular
                ->select('id', 'particular')
                ->where('status', '1')
                ->where('state_id', $locationId)
                ->where('subcategorydata_id', $subcategorydataId)
                ->get();
            return response()->json([
                'status' => true,
                'carbon_particularList' => $carbon_particularList
            ]);
        } catch (Exception $error) {
            report($error);
            return response()->json([
                'status' => false,
                'message' => __('common.something_went_wrong_short')
            ], 500);
        }
    }
    public function getparticulardetails($id): JsonResponse
    {
        try {
            $data = $this->particular
                ->where('id', $id)
                ->where('status', '1')
                ->first();
            if ($data) {
                $data->uom_id = $data->uom;
                $data->uom_name = getCarbonUomname($data->uom);
            }
            return response()->json([
                'status' => true,
                'data' => $data
            ]);
        } catch (Exception $e) {
            return response()->json(['status' => false], 500);
        }
    }
    public function getstatelocation($country): JsonResponse
    {
        try {
            $id = decryptId($country);
            $countryList = $this->carbon_location
                ->select('id', 'location')
                ->where('status', '1')
                ->where('fk_country_id', $id)
                ->get();
            return response()->json([
                'status' => true,
                'countryList' => $countryList
            ]);
        } catch (Exception $ex) {
            report($ex);
            return response()->json([
                'status' => false,
                'message' => __('carbon.something_went_wrong_fetching_location')
            ], 500);
        }
    }
    public function Store(Request $request)
    {
        try {
            $rules = [
                'category' => 'required',
                'subcategory' => 'required',
                'subcategorydata' => 'required',
                'country' => 'required',
                'location' => 'required',
                'particular' => 'required|min:3|max:50',
                'uom' => 'required',
                'ef_value' => 'required',
                'ch_ef_value' => 'required',
                'n_ef_value' => 'required',
                'db_value' => 'required',
                'activity_value' => 'required',
                'description' => 'required'
            ];
            $messages = [
                'category.required' => __('carbon.please_select_category'),
                'subcategory.required' => __('carbon.please_select_subcategory'),
                'subcategorydata.required' => __('carbon.please_select_subcategory_data'),
                'country.required' => __('carbon.please_select_country'),
                'location.required' => __('carbon.please_select_location'),
                'particular.required' => __('carbon.please_enter_particular'),
                'particular.min' => __('common.minchar'),
                'particular.max' => __('carbon.max_char_50'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $this->particular->store();
                Session::flash('success', __('common.created_success_msg'));
            } catch (Exception $ex) {
                dd($ex);
                report($ex);
                Session::flash('error', __('carbon.something_went_wrong_sometime'));
            }
            return redirect(admin_url('carbon/particulars/list'));
        } catch (Exception $ex) {
            report($ex);
            Session::flash('error', __('common.went_wrong'));
            return redirect(admin_url('carbon/particulars/list'));
        }
    }
    public function Update(Request $request)
    {
        try {
            $rules = [
                'category' => 'required',
                'subcategory' => 'required',
                'subcategorydata' => 'required',
                'country' => 'required',
                'location' => 'required',
                'particular' => 'required|min:3|max:50',
                'uom' => 'required',
                'ef_value' => 'required',
                'ch_ef_value' => 'required',
                'n_ef_value' => 'required',
                'db_value' => 'required',
                'activity_value' => 'required',
                'description' => 'required'
            ];
            $messages = [
                'category.required' => __('carbon.please_select_category'),
                'subcategory.required' => __('carbon.please_select_subcategory'),
                'subcategorydata.required' => __('carbon.please_select_subcategory_data'),
                'country.required' => __('carbon.please_select_country'),
                'location.required' => __('carbon.please_select_location'),
                'particular.required' => __('carbon.please_enter_particular'),
                'particular.min' => __('common.minchar'),
                'particular.max' => __('carbon.max_char_50'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $this->particular->updates();
                Session::flash('success', __('common.updated_success_msg'));
            } catch (Exception $ex) {
                dd($ex);
                report($ex);
                Session::flash('error', __('carbon.something_went_wrong_sometime'));
            }
            return redirect(admin_url('carbon/particulars/list'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('carbon/particulars/list'));
        }
    }
    public function Edit(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $particulardatas = $this->particular->find($id);
            $categoryList  = $this->carbon_cat->select('id', 'category')->where('status', '1')->get();
            $countryList  = $this->carbon_country->select('id', 'country')->where('status', '1')->get();
            $uomList  = $this->carbon_uom->select('id', 'uom')->where('status', '1')->get();
            $data = array(
                'categoryList' => $categoryList,
                'countryList' => $countryList,
                'uomList' => $uomList,
                'particulardatas' => $particulardatas,
            );
            return view('carbon_emission.master.particular.edit', $data);
        } catch (Exception $error) {
            dd($error);
            report($error->getMessage());
        }
    }
    public function Delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->particular->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => __('carbon.particulars_deleted_success')], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => __('common.tryafter')], 406);
        }
    }
    public function exportPdf(Request $request)
    {
        try {
            $allData = $this->particular->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __('carbon.category'),
                __('carbon.sub_category'),
                __('carbon.subcategory_data'),
                __('carbon.particular'),
                __('carbon.country'),
                __('common.loc'),
                __('carbon.emission_factor'),
                __('carbon.db_details'),
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => __('carbon.particulars_pdf_details_title'),
            );
            $mpdf = \App\Services\Pdf\PdfService::make([
                'directionality' => app()->getLocale() == 'ar' ? 'rtl' : 'ltr',
            ]);
            $mpdf->setAutoTopMargin = 'stretch';
            $mpdf->SetWatermarkText("NEOEHS", 0.2, 45);
            $view = view('carbon_emission.master.particular.pdf', $data);
            $html = $view->render();
            $mpdf->WriteHTML($html);
            $filename = __('carbon.particulars_pdf_filename');
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
        }
    }
    public function ExportExcel(Request $request)
    {
        try {
            $allData = $this->particular->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __('carbon.category'),
                __('carbon.sub_category'),
                __('carbon.subcategory_data'),
                __('carbon.particular'),
                __('carbon.country'),
                __('common.loc'),
                __('carbon.emission_factor'),
                __('carbon.db_details'),
            ];
            $i = 1;
            foreach ($allData as $data) {
                $export = [];
                $export[] =  $i;
                $export[] =  $data->category;
                $export[] =  $data->subcategory;
                $export[] =  $data->subcategorydata;
                $export[] =  $data->particular;
                $export[] =  $data->country;
                $export[] =  $data->location;
                $export[] =  $data->ef_value;
                $export[] =  $data->db_value;
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload(__('carbon.particulars_excel_filename'))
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
            $subcategorydata = ($request->subcategorydata);
            $category = decryptId($request->category);
            $subcategory = decryptId($request->subcategory);
            $particular = decryptId($request->particular);
            $id = $request->id ?? null;
            if (!$id) {
                $exists = $this->particular->where('particular', $particular)
                    ->where('category_id', $category)
                    ->where('subcategory_id', $subcategory)
                    ->where('subcategorydata_id', $subcategorydata)
                    ->exists();
            } else {
                $exists = $this->particular->where('particular', $particular)
                    ->where('category_id', $category)
                    ->where('subcategory_id', $subcategory)
                    ->where('subcategorydata_id', $subcategorydata)
                    ->where('id', '!=', decryptId($id))
                    ->exists();
            }
            return response()->json(!$exists);
        }
    }
}
