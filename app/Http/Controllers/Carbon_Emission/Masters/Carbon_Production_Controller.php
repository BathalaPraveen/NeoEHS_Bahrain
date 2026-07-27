<?php
namespace App\Http\Controllers\Carbon_Emission\Masters;
use Illuminate\Support\Carbon;
use App\Models\Carbon_Emission\Masters\Carbon_Country_Model;
use App\Models\Carbon_Emission\Masters\Carbon_Location_Model;
use App\Models\Carbon_Emission\Masters\Carbon_Production_Model;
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
class Carbon_Production_Controller extends Controller
{
    private $carbon_country;
    private $carbon_location;
    private $carbon_production;
    public function __construct()
    {
        $this->carbon_country = new Carbon_Country_Model;
        $this->carbon_location = new Carbon_Location_Model;
        $this->carbon_production = new Carbon_Production_Model;
    }
    public function index(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data = $this->carbon_production->list();
                    $datatables = Datatables::of($data['data'])
                       ->addIndexColumn()
                        ->addColumn('created_date', function ($row) {
                            return Displaydateformat($row->created_at);
                        })
                        ->addColumn('year', function ($row) {
                            return getFinancialYear($row->year);
                        })
                        ->addColumn('action', function ($row) {
                            $btn = '';
                            if (CheckUserPermission('edit')) {
                                $btn .= '<a href="' . admin_url('carbon/production/edit/' . encryptId($row->id)) . '" class=" " title="' . __('common.edit') . '"><i class="fa-solid fa-pen-to-square text-info"></i> ';
                            }
                            if (CheckUserPermission('delete')) {
                                $btn .= '<a href="javascript:void(0);"  data-id="' . encryptId($row->id) .  '" class="recordDelete1" title="' . __('common.delete') . '"><i class="fa-solid fa-trash text-danger" ></i></i></a> ';
                            }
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
                    return response()->json(['status' => 'error', 'msg' => __('common.tryafter')], 406);
                }
            }
            $country  = $this->carbon_country->select('id', 'country')->where('status', '1')->get();
            $data = array(
                'delete_url' =>  admin_url('carbon/production/delete'),
                'countries' =>  $country,
                'dashboardyear' => $request->get('year'),
            );
        }
        return view('carbon_emission.master.production.list', $data);
    }
    public function Production_Add()
    {
        try {
            $country  = $this->carbon_country->select('id', 'country')->where('status', '1')->get();
            $data = array(
                'country' => $country,
            );
            return view('carbon_emission.master.production.add', $data);
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function Production_Store(Request $request)
    {
        try {
            $rules = [
                'country' => 'required',
                'carbon_location' => 'required',
                'year' => 'required',
                'production' => 'required',
            ];
            $messages = [
                'country' => __('carbon.please_enter_the_country'),
                'carbon_location' => __('carbon.please_enter_the_location'),
                'year' => __('carbon.please_enter_the_year'),
                'production' => __('carbon.please_enter_the_production')
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $this->carbon_production->store();
                Session::flash('success', __('common.created_success_msg'));
            } catch (Exception $ex) {
                dd($ex);
                report($ex);
                Session::flash('error', __('common.something_went_wrong'));
            }
            return redirect(admin_url('carbon/production/list'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('carbon/production/list'));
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
                'country' => __('carbon.please_enter_the_country'),
                'carbon_location' => __('carbon.please_enter_the_location'),
                'year' => __('carbon.please_enter_the_year'),
                'production' => __('carbon.please_enter_the_production')
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $this->carbon_production->updates();
                Session::flash('success', __('common.updated_success_msg'));
            } catch (Exception $ex) {
                dd($ex);
                report($ex);
                Session::flash('error', __('common.something_went_wrong'));
            }
            return redirect(admin_url('carbon/production/list'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('carbon/production/list'));
        }
    }
    public function Production_Delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->carbon_production->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => __('carbon.production_deleted_success')], 200);
        } catch (Exception $ex) {
            dd($ex);
            return response()->json(['status' => 'error', 'msg' => __('common.tryafter')], 406);
        }
    }
    public function Production_ExportPdf(Request $request)
    {
        try {
            $allData = $this->carbon_production->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __('carbon.country'),
                __('common.loc'),
                __('carbon.year'),
                __('carbon.total_production'),
                __("common.created_date"),
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => __('carbon.carbon_production_pdf_details_title'),
            );
            $mpdf = \App\Services\Pdf\PdfService::make([
                'directionality' => app()->getLocale() == 'ar' ? 'rtl' : 'ltr',
            ]);
            $mpdf->setAutoTopMargin = 'stretch';
            $view = view('carbon_emission.master.production.export_pdf', $data);
            $html = $view->render();
            $mpdf->WriteHTML($html);
            $filename = __('carbon.carbon_production_pdf_filename');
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
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __('carbon.country'),
                __('common.loc'),
                __('carbon.year'),
                __('carbon.total_production'),
                __("common.created_date")
            ];
            $i = 1;
            foreach ($allData as $data) {
                $export = [];
                $export[] =  $i;
                $export[] =  $data->country;
                $export[] =  $data->location;
                $export[] =  getFinancialYear($data->year);
                $export[] =  $data->production;
                $export[] =  Displaydateformat($data->created_at);
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload(__('carbon.carbon_production_excel_filename'))
                ->addHeader($header)
                ->addRows(
                    $exportData
                );
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
        }
    }
    public function checkProductionUnique(Request $request)
    {
        if ($request->ajax()) {
            $country   = decryptId($request->country);
            $location  = $request->carbon_location;
            $year      = $request->year;
            $id        = $request->id ?? null;
            if (!$id) {
                $exists = $this->carbon_production
                    ->where('country_id', $country)
                    ->where('location_id', $location)
                    ->where('year', $year)
                    ->where('status', '1')
                    ->exists();
            } else {
                $exists = $this->carbon_production
                    ->where('country_id', $country)
                    ->where('location_id', $location)
                    ->where('year', $year)
                    ->where('status', '1')
                    ->where('id', '!=', $id)
                    ->exists();
            }
            return response()->json(!$exists);
        }
    }
}
