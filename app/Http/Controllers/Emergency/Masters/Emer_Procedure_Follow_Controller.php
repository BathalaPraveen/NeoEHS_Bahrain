<?php

namespace App\Http\Controllers\Emergency\Masters;

use Illuminate\Support\Carbon;
use App\Models\Emergency\Masters\Emer_Typdisaster_Master;
use App\Models\Emergency\Masters\Emer_Procedure_to_Follow;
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

class Emer_Procedure_Follow_Controller extends Controller
{
    private $typ_disaster;
    private $disaster_procedures;
    public function __construct()
    {
        $this->typ_disaster = new Emer_Typdisaster_Master;
        $this->disaster_procedures = new Emer_Procedure_to_Follow;
    }
    public function index(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data = $this->disaster_procedures->list();
                    $datatables = Datatables::of($data['data'])
                        ->addIndexColumn()
                        ->addColumn('created_date', function ($row) {
                            return Displaydateformat($row->created_at);
                        })
                        ->addColumn('action', function ($row) {
                            $btn = '';
                            if (CheckUserPermission('edit')) {
                                $btn .= '<a href="' . admin_url('emergency/proceduretofollow/edit/' . encryptId($row->id)) . '" class=" " title="' . __('common.edit') . '"><i class="fa-solid fa-pen-to-square text-info"></i> ';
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
            $typ_disaster  = $this->typ_disaster->select('id', 'typeof_disasters')->where('status', '1')->get();
            $data = array(
                'delete_url' =>  admin_url('emergency/proceduretofollow/delete'),
                'typ_disaster' =>  $typ_disaster,
            );
        }
        return view('emergency.master.disaster_procedures.list', $data);
    }
    public function Add()
    {
        try {
            $typ_disaster  = $this->typ_disaster->select('id', 'typeof_disasters')->where('status', '1')->get();
            $data = array(
                'typ_disaster' =>  $typ_disaster,
            );
            return view('emergency.master.disaster_procedures.add', $data);
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function Store(Request $request)
    {
        try {
            $rules = [
                'disaster_type' => 'required',
                'procedures' => 'required',
            ];
            $messages = [
                'disaster_type' => "{{ __('emergency.dis_typ_req) }}",
                'procedures' => "{{__('emergency.pro_to_follow_req')}}",
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $this->disaster_procedures->store();
                Session::flash('success', __('common.created_success_msg'));
            } catch (Exception $ex) {
                dd($ex);
                report($ex);
                Session::flash('error', __('common.something_went_wrong'));
            }
            return redirect(admin_url('emergency/proceduretofollow'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('emergency/proceduretofollow'));
        }
    }
    public function edit(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $typ_disaster  = $this->typ_disaster->select('id', 'typeof_disasters')->where('status', '1')->get();
            $disaster_procedures  = $this->disaster_procedures->select('id', 'procedures')->where('status', '1')
                ->where('disaster_type', $id)
                ->get();
            $data = array(
                'typ_disaster' => $typ_disaster,
                'disaster_procedures' => $disaster_procedures,
                'selected_id' => $id,
            );
            return view('emergency.master.disaster_procedures.edit', $data);
        } catch (Exception $error) {
            dd($error);
            report($error->getMessage());
        }
    }
    public function update(Request $request)
    {
        try {
            $id = decryptId($request->edit_id);
            $rules = [
                'disaster_type' => 'required',
                'procedures' => 'required',
            ];
            $messages = [
                'disaster_type' => "{{ __('emergency.dis_typ_req) }}",
                'procedures' => "{{__('emergency.pro_to_follow_req')}}",
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            $this->disaster_procedures->updates($id);
            Session::flash('success', __('common.updated_success_msg'));
            return redirect(admin_url('emergency/proceduretofollow'));
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('emergency/proceduretofollow'));
        }
    }
    public function Delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->disaster_procedures->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => __('emergency.pro_to_follow_deletesucc')], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => __('common.tryafter')], 406);
        }
    }
   public function exportPdf(Request $request)
    {
        try {
            $allData = $this->disaster_procedures->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __("emergency.disater_typ"),
                __("emergency.pro_to_follow"),
                __("common.created_date"),
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => __("emergency.pro_to_follow_details"),
            );
            $property = [
                'tempDir' => public_path('pdf/temp/'),
                'mode' => 'utf-8',
                'format' => 'A4',
                'default_font' => 'dejavusans',
                'directionality' => app()->getLocale() == 'ar' ? 'rtl' : 'ltr'
            ];
            $mpdf = new \Mpdf\Mpdf($property);
            $mpdf->setAutoTopMargin = 'stretch';
            $mpdf->SetWatermarkText("NEOEHS", 0.2, 45);
            $mpdf->showWatermarkText = true;
            $view = view('emergency.master.disaster_procedures.export_pdf', $data);
            $html = $view->render();
            $mpdf->autoScriptToLang = true;
            $mpdf->autoLangToFont = true;
            $mpdf->WriteHTML($html);
            $filename = __('emergency.pro_to_follow') . ".pdf";
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function ExportExcel(Request $request)
    {
        try {
            $allData = $this->disaster_procedures->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __("emergency.disater_typ"),
                __("emergency.pro_to_follow"),
                __("common.created_date"),
            ];
            if (app()->getLocale() == 'ar') {
                $header = array_reverse($header);
            }
            $exportData = [];
            $i = 1;
            foreach ($allData as $data) {
                $export = [];
                $export[] =  $i;
                $export[] =  $data->typeof_disasters;
                $export[] =  $data->procedures;
                $export[] =  Displaydateformat($data->created_at);
                if (app()->getLocale() == 'ar') {
                    $export = array_reverse($export);
                }
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload(__('emergency.pro_to_follow') . '.xlsx')
                ->addHeader($header)
                ->addRows(
                    $exportData
                );
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function UniqueCheck(Request $request)
    {
        if ($request->ajax()) {
            // dd($request);
            $procedures = trim($request->procedures);
            $disaster_type = decryptId($request->disaster_type);
            $id = $request->id ?? null;
            if (!$id) {
                $exists = $this->disaster_procedures->where('procedures', $procedures)
                    ->where('disaster_type', $disaster_type)
                    ->exists();
            } else {
                $exists = $this->disaster_procedures->where('procedures', $procedures)
                    ->where('disaster_type', $disaster_type)
                    ->where('id', '!=', decryptId($id))
                    ->exists();
            }
            // dd($exists);
            return response()->json(!$exists);
        }
    }
}
