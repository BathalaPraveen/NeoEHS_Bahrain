<?php

namespace App\Http\Controllers\Emergency\Masters;

use Illuminate\Support\Carbon;
use App\Models\Emergency\Masters\Emer_equipmenttype_Master;
use App\Models\Emergency\Masters\Emer_Steps_Using_Equ;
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

class Emer_Steps_Using_Equ_Controller extends Controller
{
    private $equipment_type;
    private $equipment_steps;
    public function __construct()
    {
        $this->equipment_type = new Emer_equipmenttype_Master;
        $this->equipment_steps = new Emer_Steps_Using_Equ;
    }
    public function index(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data = $this->equipment_steps->list();
                    $datatables = Datatables::of($data['data'])
                        ->addIndexColumn()
                        ->addColumn('created_date', function ($row) {
                            return Displaydateformat($row->created_at);
                        })
                        ->addColumn('action', function ($row) {
                            $btn = '';
                            if (CheckUserPermission('edit')) {
                                $btn .= '<a href="' . admin_url('emergency/steps_equipment/edit/' . encryptId($row->id)) . '" class=" " title="' . __('common.edit') . '"><i class="fa-solid fa-pen-to-square text-info"></i> ';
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
            $equipment_type  = $this->equipment_type->select('id', 'equipment_type')->where('status', '1')->get();
            $data = array(
                'delete_url' =>  admin_url('emergency/steps_equipment/delete'),
                'equipment_type' =>  $equipment_type,
            );
        }
        return view('emergency.master.equipment_steps.list', $data);
    }
    public function Add()
    {
        try {
            $equipment_type  = $this->equipment_type->select('id', 'equipment_type')->where('status', '1')->get();
            $data = array(
                'equipment_type' =>  $equipment_type,
            );
            return view('emergency.master.equipment_steps.add', $data);
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function Store(Request $request)
    {
        try {
            $rules = [
                'equipment_type' => 'required',
                'equipment_steps' => 'required',
            ];
            $messages = [
                'equipment_type' =>  __('emergency.enter_equ_typ'),
                'equipment_steps' => __('emergency.enter_usg_equ'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $this->equipment_steps->store();
                Session::flash('success', __('common.created_success_msg'));
            } catch (Exception $ex) {
                dd($ex);
                report($ex);
                Session::flash('error', __('common.something_went_wrong'));
            }
            return redirect(admin_url('emergency/steps_equipment'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('emergency/steps_equipment'));
        }
    }
    public function edit(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $equipment_type  = $this->equipment_type->select('id', 'equipment_type')->where('status', '1')->get();
            $equipment_steps  = $this->equipment_steps->select('id', 'equipment_steps')->where('status', '1')
                ->where('equipment_type', $id)
                ->get();
            $data = array(
                'equipment_type' => $equipment_type,
                'equipment_steps' => $equipment_steps,
                'selected_id' => $id,
            );
            return view('emergency.master.equipment_steps.edit', $data);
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
                'equipment_type' => 'required',
                'equipment_steps' => 'required',
            ];
            $messages = [
                'equipment_type' => 'Please enter the Equipment Type',
                'equipment_steps' => 'Please enter the Usage of Equipment',
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            $this->equipment_steps->updates($id);
            Session::flash('success', 'Your data has been updated successfully!');
            return redirect(admin_url('emergency/steps_equipment'));
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('emergency/steps_equipment'));
        }
    }
    public function Delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->equipment_steps->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => __('emergency.deletescc_usg_equ')], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => __('common.tryafter')], 406);
        }
    }
 public function exportPdf(Request $request)
    {
        try {
            $allData = $this->equipment_steps->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __("emergency.equ_typ"),
                __("emergency.step_to_follow"),
                __("common.created_date"),
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => __("emergency.usg_equ_details"),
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
            $view = view('emergency.master.equipment_steps.export_pdf', $data);
            $html = $view->render();
            $mpdf->autoScriptToLang = true;
            $mpdf->autoLangToFont = true;
            $mpdf->WriteHTML($html);
            $filename = __('emergency.usg_equ') . ".pdf";
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function ExportExcel(Request $request)
    {
        try {
            $allData = $this->equipment_steps->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __("emergency.equ_typ"),
                __("emergency.step_to_follow"),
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
                $export[] =  $data->equipment_type;
                $export[] =  $data->equipment_steps;
                $export[] =  Displaydateformat($data->created_at);
                if (app()->getLocale() == 'ar') {
                    $export = array_reverse($export);
                }
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload(__('emergency.usg_equ') . '.xlsx')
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
            $equipment_steps = trim($request->equipment_steps);
            $equipment_type = decryptId($request->equipment_type);
            $id = $request->id ?? null;
            if (!$id) {
                $exists = $this->equipment_steps->where('equipment_steps', $equipment_steps)
                    ->where('equipment_type', $equipment_type)
                    ->exists();
            } else {
                $exists = $this->equipment_steps->where('equipment_steps', $equipment_steps)
                    ->where('equipment_type', $equipment_type)
                    ->where('id', '!=', decryptId($id))
                    ->exists();
            }
            // dd($exists);
            return response()->json(!$exists);
        }
    }
}
