<?php
namespace App\Http\Controllers\Carbon_Emission\Masters;
use Illuminate\Support\Carbon;
use App\Models\Carbon_Emission\Masters\Carbon_Country_Model;
use App\Models\Carbon_Emission\Masters\Carbon_Location_Model;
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
class Carbon_Location_Controller extends Controller
{
    private $carbon_country;
    private $carbon_location;
    public function __construct()
    {
        $this->carbon_country = new Carbon_Country_Model;
        $this->carbon_location = new Carbon_Location_Model;
    }
    public function index(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data = $this->carbon_location->list();
                    $datatables = Datatables::of($data['data'])
                       ->addIndexColumn()
                        ->addColumn('created_date', function ($row) {
                            return Displaydateformat($row->created_at);
                        })
                        ->addColumn('action', function ($row) {
                            $btn = '';
                            if (CheckUserPermission('edit')) {
                                $btn .= '<a href="' . admin_url('carbon/location/edit/' . encryptId($row->id)) . '" class=" " title="Edit"><i class="fa-solid fa-pen-to-square text-info"></i> ';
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
            $data = array(
                'delete_url' =>  admin_url('carbon/location/delete')
            );
        }
        return view('carbon_emission.master.location.list', $data);
    }

    public function Location_Add()
    {
        try {
            $country  = $this->carbon_country->select('id', 'country')->where('status', '1')->get();
            $data = array(
                'country' => $country,
            );
            return view('carbon_emission.master.location.add', $data);
        } catch (Exception $ex) {
            report($ex);
        }
    }

    public function SubuniqueCheck(Request $request)
    {
        if ($request->ajax()) {

            $location = trim($request->location);
            $country = decryptId($request->country);
            $id = $request->id ?? null;
            if (!$id) {
                $exists = $this->carbon_location->where('location', $location)
                    ->where('fk_country_id', $country)
                    ->exists();
            } else {
                $exists = $this->carbon_location->where('location', $location)
                    ->where('fk_country_id', $country)
                    ->where('id', '!=', decryptId($id))
                    ->exists();
            }
            return response()->json(!$exists);
        }
    }

    public function Location_Store(Request $request)
    {
        try {
            $rules = [
                'country' => 'required',
            ];
            $messages = [
                'country' => 'Please enter the Country',
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $this->carbon_location->store();
                Session::flash('success', 'Your data has been created successfully!');
            } catch (Exception $ex) {
                dd($ex);
                report($ex);
                Session::flash('error', 'Something went wrong, Please try after sometimes!');
            }
            return redirect(admin_url('carbon/location/list'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', 'Something went wrong, Please try after sometimes!');
            return redirect(admin_url('carbon/location/list'));
        }
    }

    public function Location_Edit(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $country  = $this->carbon_country->select('id', 'country')->where('status', '1')->get();
            $location_data  = $this->carbon_location->find($id);
            // dd($location_data);
            $data = array(
                'country' => $country,
                'location_data' => $location_data,
            );
            return view('carbon_emission.master.location.edit', $data);
        } catch (Exception $error) {
            report($error->getMessage());
        }
    }

    public function Location_Update(Request $request)
    {
        try {
            $rules = [
                'country' => 'required',
            ];
            $messages = [
                'country' => 'Please enter the Country',
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $this->carbon_location->updates();
                Session::flash('success', 'Your data has been updated successfully!');
            } catch (Exception $ex) {
                dd($ex);
                report($ex);
                Session::flash('error', 'Something went wrong, Please try after sometimes!');
            }
            return redirect(admin_url('carbon/location/list'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', 'Something went wrong, Please try after sometimes!');
            return redirect(admin_url('carbon/location/list'));
        }
    }

    public function Location_Delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->carbon_location->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => 'Location deleted successfully'], 200);
        } catch (Exception $ex) {
            dd($ex);
            return response()->json(['status' => 'error', 'msg' => 'Please try after some time'], 406);
        }
    }

    public function Location_ExportPdf(Request $request)
    {
        try {
            $allData = $this->carbon_location->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', 'No data found');
            }
            $header = [
                __("common.sno"),
                'Country',
                'Location',
                __("common.created_date"),
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => "Carbon Location Details",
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
            $view = view('carbon_emission.master.location.export_pdf', $data);
            $html = $view->render();
            $mpdf->WriteHTML($html);
            $filename = "Carbon Location.pdf";
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
        }
    }
    public function Location_ExportExcel(Request $request)
    {
        try {
            $allData = $this->carbon_location->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', 'No data found');
            }
            $header = [
                __("common.sno"),
                'Country',
                'Location',
                __("common.created_date")
            ];
            $i = 1;
            foreach ($allData as $data) {
                $export = [];
                $export[] =  $i;
                $export[] =  $data->country;
                $export[] =  $data->location;
                $export[] =  Displaydateformat($data->created_at);
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload('Carbon Location.xlsx')
                ->addHeader($header)
                ->addRows(
                    $exportData
                );
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
        }
    }

    public function list(Request $request, $country_id)
    {
        $country_id = decryptId($country_id);
        $id = decryptId($request->id);
        $locations = $this->carbon_location->ajaxList($country_id, $id);
        // dd(   $locations);
        return response()->json($locations);
    }
}
