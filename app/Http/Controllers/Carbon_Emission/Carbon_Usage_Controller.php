<?php
namespace App\Http\Controllers\Carbon_Emission;
use Illuminate\Support\Carbon;
use App\Models\Carbon_Emission\Masters\Carbon_Country_Model;
use App\Models\Carbon_Emission\Masters\Carbon_Location_Model;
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
    private $carbon_location;
    private $carbon_production;
    private $carbon_cat;
    private $carbon_usage;
    public function __construct()
    {
        $this->carbon_country = new Carbon_Country_Model;
        $this->carbon_location = new Carbon_Location_Model;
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
                    // dd( $data );
                    $datatables = Datatables::of($data['data'])
                       ->addIndexColumn()
                        ->addColumn('created_date', function ($row) {
                            return Displaydateformat($row->created_at);
                        })
                        ->addColumn('action', function ($row) {
                            $btn = '';
                            if (CheckUserPermission('edit')) {
                                $btn .= '<a href="' . admin_url('carbon/production/edit/' . encryptId($row->id)) . '" class=" " title="Edit"><i class="fa-solid fa-pen-to-square text-info"></i> ';
                            }
                            if (CheckUserPermission('delete')) {
                                $btn .= '<a href="javascript:void(0);"  data-id="' . encryptId($row->id) .  '" class="recordDelete1" title="Delete"><i class="fa-solid fa-trash text-danger" ></i></i></a> ';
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
            $country  = $this->carbon_country->select('id', 'country')->where('status', '1')->get();
            $data = array(
                'delete_url' =>  admin_url('carbon/production/delete'),
                'countries' =>  $country,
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
                'monthPicker.required' => 'Month is required',
                'category.required' => 'Category is required',
                'subcategory.required' => 'Sub Category is required',
                'subcategorydata.required' => 'Sub Category Data is required',
                'country.required' => 'Country is required',
                'carbon_location.required' => 'Location is required',
                'carbon_particular.required' => 'Particular is required',
                'usage_qty.required' => 'Usage Quantity is required',
                'usage_qty.numeric' => 'Usage Quantity must be a number',
                'usage_qty.min' => 'Usage Quantity cannot be negative',

            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $this->carbon_usage->store();
                Session::flash('success', 'Your data has been created successfully!');
            } catch (Exception $ex) {
                dd($ex);
                report($ex);
                Session::flash('error', 'Something went wrong, Please try after sometimes!');
            }
            return redirect(admin_url('carbon/usage/list'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', 'Something went wrong, Please try after sometimes!');
            return redirect(admin_url('carbon/usage/list'));
        }
    }

    public function Production_Edit(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $country  = $this->carbon_country->select('id', 'country')->where('status', '1')->get();
            $production_data  = $this->carbon_production->find($id);
            $data = array(
                'country' => $country,
                'production_data' => $production_data,
            );
            return view('carbon_emission.master.production.edit', $data);
        } catch (Exception $error) {
            dd($error);
            report($error->getMessage());
        }
    }

    public function Production_Update(Request $request)
    {
        try {
            $rules = [
                'country' => 'required',
                'carbon_location' => 'required',
                'year' => 'required',
                'production' => 'required',
            ];
            $messages = [
                'country' => 'Please enter the Country',
                'carbon_location' => 'Please enter the Location',
                'year' => 'Please enter the Year',
                'production' => 'Please enter the Production'
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $this->carbon_production->updates();
                Session::flash('success', 'Your data has been updated successfully!');
            } catch (Exception $ex) {
                dd($ex);
                report($ex);
                Session::flash('error', 'Something went wrong, Please try after sometimes!');
            }
            return redirect(admin_url('carbon/production/list'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', 'Something went wrong, Please try after sometimes!');
            return redirect(admin_url('carbon/production/list'));
        }
    }

    public function Production_Delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->carbon_production->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => 'Production deleted successfully'], 200);
        } catch (Exception $ex) {
            dd($ex);
            return response()->json(['status' => 'error', 'msg' => 'Please try after some time'], 406);
        }
    }

    public function Production_ExportPdf(Request $request)
    {
        try {
            $allData = $this->carbon_production->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', 'No data found');
            }
            $header = [
                __("common.sno"),
                'Country',
                'Location',
                'Year',
                'Total Production',
                __("common.created_date"),
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => "Carbon Production Details",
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
            $view = view('carbon_emission.master.production.export_pdf', $data);
            $html = $view->render();
            $mpdf->WriteHTML($html);
            $filename = "Carbon Production.pdf";
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
        }
    }
    public function Production_ExportExcel(Request $request)
    {
        try {
            $allData = $this->carbon_production->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', 'No data found');
            }
            $header = [
                __("common.sno"),
                'Country',
                'Location',
                'Year',
                'Total Production',
                __("common.created_date")
            ];
            $i = 1;
            foreach ($allData as $data) {
                $export = [];
                $export[] =  $i;
                $export[] =  $data->country;
                $export[] =  $data->location;
                $export[] =  $data->year;
                $export[] =  $data->production;
                $export[] =  Displaydateformat($data->created_at);
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload('Carbon Production.xlsx')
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
