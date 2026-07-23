<?php
namespace App\Http\Controllers\Carbon_Emission;
use Illuminate\Support\Carbon;
use App\Models\Carbon_Emission\Masters\Carbon_Country_Model;
use App\Models\Carbon_Emission\Masters\Carbon_Production_Model;
use App\Models\Carbon_Emission\Masters\Carbon_Category_Master;
use App\Models\Carbon_Emission\Carbon_Usage_Model;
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
class Carbon_Usage_Controller extends Controller
{
    private $carbon_country;
    private $carbon_production;
    private $carbon_cat;
    private $carbon_usage;
    public function __construct()
    {
        $this->carbon_country = new Carbon_Country_Model;
        $this->carbon_production = new Carbon_Production_Model;
        $this->carbon_cat = new Carbon_Category_Master;
        $this->carbon_usage = new Carbon_Usage_Model;
    }
    public function index(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data = $this->carbon_usage->list();
                    $datatables = Datatables::of($data['data'])
                       ->addIndexColumn()
                        ->addColumn('created_date', function ($row) {
                            return Displaydateformat($row->created_at);
                        })
                        ->addColumn('reported_by', function ($row) {
                            return getUsername($row->reported);
                        })
                         ->addColumn('action', function ($row) {
                            $btn = '';
                            if (CheckUserPermission('edit')) {
                                $btn .= '<a href="' . admin_url('carbon/usage/edit/' . encryptId($row->id)) . '" class=" " title="' . __('common.edit') . '"><i class="fa-solid fa-pen-to-square text-info"></i> ';
                            }
                            if (CheckUserPermission('view')) {
                                $btn .= '<a href="' . admin_url('carbon/usage/view/' . encryptId($row->id)) . '" class=" " title="' . __('common.view') . '"><i class="fa-solid fa-eye text-info"></i> ';
                            }
                            if (CheckUserPermission('delete')) {
                                $btn .= '<a href="javascript:void(0);" class="recordDelete1" data-id="' . encryptId($row->id) . '" title="' . __('common.delete') . '">
                                        <i class="fa-solid fa-trash text-danger"></i>
                                     </a>';
                            }
                            return $btn;
                        })
                        ->rawColumns(['action', 'created_date','reported_by'])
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
            $country  = $this->carbon_country->select('id', 'country')->where('status', '1')->get();
            $categoryList  = $this->carbon_cat->select('id', 'category')->where('status', '1')->get();
            $data = array(
                'country' =>  $country,
                'categoryList' =>  $categoryList,
                'dashboardyear' => $request->get('year'),
                'dashboardcategory' => $request->get('category_id'),
                'dashboardlocation' => $request->get('state_id'),
                'delete_url' => admin_url('carbon/usage/delete'),
            );
        }
        return view('carbon_emission.usage.list', $data);
    }
    public function Add()
    {
        try {
            $country  = $this->carbon_country->select('id', 'country')->where('status', '1')->get();
            $user_id = Auth::id();
            $currentDateTime = Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');
            $username = getUsername($user_id);
            $categoryList  = $this->carbon_cat->select('id', 'category')->where('status', '1')->get();
            $data = array(
                'country' => $country,
                'currentDateTime' => $currentDateTime,
                'username' => $username,
                'user_id' => $user_id,
                'categoryList' => $categoryList,
            );
            return view('carbon_emission.usage.add', $data);
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function Store(Request $request)
    {
        try {
            $rules = [
                'monthPicker' => 'required',
                'category' => 'required|integer',
                'subcategory' => 'required|integer',
                'subcategorydata' => 'required|integer',
                'country' => 'required',
                'carbon_location' => 'required',
                'carbon_particular' => 'required|integer',
                'usage_qty' => 'required|numeric|min:0',
                'ef_value' => 'nullable|numeric',
                'ch_ef_value' => 'nullable|numeric',
                'n_ef_value' => 'nullable|numeric',
                'mt_value' => 'nullable|numeric',
                'gj_value' => 'nullable|numeric',
                'usd_value' => 'nullable|numeric',
            ];
            $messages = [
                'monthPicker.required' => __('carbon.month_required'),
                'category.required' => __('carbon.category_field_required'),
                'subcategory.required' => __('carbon.subcategory_field_required'),
                'subcategorydata.required' => __('carbon.subcategory_data_required'),
                'country.required' => __('carbon.country_required'),
                'carbon_location.required' => __('carbon.location_required'),
                'carbon_particular.required' => __('carbon.particular_required'),
                'usage_qty.required' => __('carbon.usage_qty_required'),
                'usage_qty.numeric' => __('carbon.usage_qty_must_be_number'),
                'usage_qty.min' => __('carbon.usage_qty_cannot_be_negative'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $this->carbon_usage->store();
                Session::flash('success', __('common.created_success_msg'));
            } catch (Exception $ex) {
                dd($ex);
                report($ex);
                Session::flash('error', __('common.something_went_wrong'));
            }
            return redirect(admin_url('carbon/usage/list'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('carbon/usage/list'));
        }
    }
  public function Edit(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $carbonusagedatas = $this->carbon_usage->find($id);
            $country  = $this->carbon_country->select('id', 'country')->where('status', '1')->get();
            $user_id = Auth::id();
            $currentDateTime = Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');
            $username = getUsername($user_id);
            $categoryList  = $this->carbon_cat->select('id', 'category')->where('status', '1')->get();
            $data = array(
               'country' => $country,
                'currentDateTime' => $currentDateTime,
                'username' => $username,
                'user_id' => $user_id,
                'categoryList' => $categoryList,
                'carbonusagedatas' => $carbonusagedatas,
            );
            return view('carbon_emission.usage.edit', $data);
        } catch (Exception $error) {
            dd($error);
            report($error->getMessage());
        }
    }
       public function Update(Request $request)
    {
        // dd( $request);
        try {
           $rules = [
                'monthPicker' => 'required',
                'category' => 'required',
                'subcategory' => 'required',
                'subcategorydata' => 'required',
                'country' => 'required',
                'carbon_location' => 'required',
                'carbon_particular' => 'required',
                'usage_qty' => 'required|numeric|min:0',
                'ef_value' => 'nullable|numeric',
                'ch_ef_value' => 'nullable|numeric',
                'n_ef_value' => 'nullable|numeric',
                'mt_value' => 'nullable|numeric',
                'gj_value' => 'nullable|numeric',
                'usd_value' => 'nullable|numeric',
            ];
            $messages = [
                'monthPicker.required' => __('carbon.month_required'),
                'category.required' => __('carbon.category_field_required'),
                'subcategory.required' => __('carbon.subcategory_field_required'),
                'subcategorydata.required' => __('carbon.subcategory_data_required'),
                'country.required' => __('carbon.country_required'),
                'carbon_location.required' => __('carbon.location_required'),
                'carbon_particular.required' => __('carbon.particular_required'),
                'usage_qty.required' => __('carbon.usage_qty_required'),
                'usage_qty.numeric' => __('carbon.usage_qty_must_be_number'),
                'usage_qty.min' => __('carbon.usage_qty_cannot_be_negative'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $this->carbon_usage->updates();
                Session::flash('success', __('common.updated_success_msg'));
            } catch (Exception $ex) {
                dd($ex);
                report($ex);
                Session::flash('error', __('carbon.something_went_wrong_sometime'));
            }
            return redirect(admin_url('carbon/usage/list'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('carbon/usage/list'));
        }
    }
     public function view(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $carbonusagedatas = $this->carbon_usage->usagedata($id);
            $data = array(
                'carbonusagedatas' => $carbonusagedatas,
            );
            return view('carbon_emission.usage.view', $data);
        } catch (Exception $error) {
            dd($error);
            report($error->getMessage());
        }
    }
   public function Delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->carbon_usage->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => __('carbon.usage_deleted_success')], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => __('common.tryafter')], 406);
        }
    }
    public function ExportPdf(Request $request)
    {
        try {
            $allData = $this->carbon_usage->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __('carbon.category'),
                __('carbon.sub_category'),
                __('carbon.subcategory_data'),
                __('carbon.country'),
                __('common.loc'),
                __('carbon.particular'),
                __('carbon.usage_quantity'),
                __('carbon.emission_factor_usage'),
                __('carbon.overall_result'),
                __('carbon.year'),
                __('carbon.reported_by'),
                __("common.created_date"),
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => __('carbon.carbon_usage_pdf_details_title'),
            );
            $mpdf = \App\Services\Pdf\PdfService::make([
                'directionality' => app()->getLocale() == 'ar' ? 'rtl' : 'ltr',
            ]);
            $mpdf->setAutoTopMargin = 'stretch';
            $view = view('carbon_emission.usage.export_pdf', $data);
            $html = $view->render();
            $mpdf->WriteHTML($html);
            $filename = __('carbon.carbon_usage_pdf_filename');
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
        }
    }
    public function ExportExcel(Request $request)
    {
        try {
            $allData = $this->carbon_usage->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                 __("common.sno"),
                __('carbon.category'),
                __('carbon.sub_category'),
                __('carbon.subcategory_data'),
                __('carbon.country'),
                __('common.loc'),
                __('carbon.particular'),
                __('carbon.usage_quantity'),
                __('carbon.emission_factor_usage'),
                __('carbon.overall_result'),
                __('carbon.year'),
                __('carbon.reported_by'),
                __("common.created_date"),
            ];
            $i = 1;
            foreach ($allData as $data) {
                $export = [];
                $export[] =  $i;
                $export[] =  $data->category;
                $export[] =  $data->subcategory;
                $export[] =  $data->subcategorydata;
                $export[] =  $data->country;
                $export[] =  $data->location;
                $export[] =  $data->particular;
                $export[] =  $data->usage_number;
                $export[] =  $data->ef_value;
                $export[] =  $data->overall_result;
                $export[] =  $data->month;
                $export[] = getUsername($data->reported);
                $export[] =  Displaydateformat($data->created_at);
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload(__('carbon.carbon_usage_excel_filename'))
                ->addHeader($header)
                ->addRows(
                    $exportData
                );
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
        }
    }
}
