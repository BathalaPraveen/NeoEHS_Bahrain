<?php
namespace App\Http\Controllers\Carbon_Emission\Masters;
use Illuminate\Support\Carbon;
use App\Models\Carbon_Emission\Masters\Carbon_Country_Model;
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
class Carbon_Country_Controller extends Controller
{
    private $carbon_country;
    public function __construct()
    {
        $this->carbon_country = new Carbon_Country_Model;
    }
      public function index(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data = $this->carbon_country->list();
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
            $data = array(
                'delete_url' =>  admin_url('carbon/country/delete')
            );
        }
        return view('carbon_emission.master.country.list', $data);
    }
    public function Store(Request $request)
    {
        try {
            $rules = [
                'country' => 'required',
            ];
            $messages = [
                'country' => __('carbon.please_enter_the_category'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $categorydata = $this->carbon_country->store();
                Session::flash('success', __('common.created_success_msg'));
            } catch (Exception $ex) {
                dd($ex);
                report($ex);
                Session::flash('error', __('common.something_went_wrong'));
            }
            return redirect(admin_url('carbon/country/list'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('carbon/country/list'));
        }
    }
    public function edit($id)
    {
        $type_id = $id;
        $data = $this->carbon_country->where('id', '=', $type_id)->first();
        if ($data) {
            $encrypted_id = encryptId($data->id);
            return response()->json(['success' => true, 'data' => $data, 'encrypted_id' => $encrypted_id]);
        } else {
            return response()->json(['success' => false, 'message' => __('common.data_not_found')]);
        }
    }
    public function update(Request $request)
    {
        try {
            $id = decryptId($request->edit_id);
            $rules = [
                'edit_country' => 'required',
            ];
            $messages = [
                'edit_country.required' => __('carbon.please_enter_country'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            $this->carbon_country->updates($id);
            Session::flash('success', __('common.updated_success_msg'));
            return redirect(admin_url('carbon/country/list'));
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('carbon/country/list'));
        }
    }
    public function Delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->carbon_country->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => __('carbon.country_deleted_success')], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => __('common.tryafter')], 406);
        }
    }
    public function exportPdf(Request $request)
    {
        try {
            $allData = $this->carbon_country->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                 __('carbon.country'),
                __("common.created_date"),
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => __('carbon.country_pdf_details_title'),
            );
            $mpdf = \App\Services\Pdf\PdfService::make([
                'directionality' => app()->getLocale() == 'ar' ? 'rtl' : 'ltr',
            ]);
            $mpdf->setAutoTopMargin = 'stretch';
            $mpdf->SetWatermarkText("NEOEHS", 0.2, 45);
            $mpdf->showWatermarkText = true;
            $view = view('carbon_emission.master.country.export_pdf', $data);
            $html = $view->render();
            $mpdf->WriteHTML($html);
            $filename = __('carbon.country_pdf_filename');
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function ExportExcel(Request $request)
    {
        try {
            $allData = $this->carbon_country->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __('carbon.country'),
                __("common.created_date")
            ];
            $i = 1;
            foreach ($allData as $data) {
                $export = [];
                $export[] =  $i;
                $export[] =  $data->country;
                $export[] =  Displaydateformat($data->created_at);
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload(__('carbon.country_excel_filename'))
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
            $country = $request->country;
            $id = $request->id;
            if ($id == '') {
                $record = $this->carbon_country->uniqueCheck($country);
            } else {
                $id = decryptId($id);
                $record = $this->carbon_country->ExistuniqueCheck($country, $id);
            }
            if ($record->count()) {
                return Response::json(false);
            }
            return Response::json(true);
        }
    }
}
