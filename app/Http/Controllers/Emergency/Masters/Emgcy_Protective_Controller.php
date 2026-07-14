<?php

namespace App\Http\Controllers\Emergency\Masters;

use App\Http\Controllers\Controller;
use App\Models\Emergency\Masters\Emer_equipmenttype_Master;
use App\Models\Emergency\Masters\Emer_Pro_Equ_Master;
use App\Models\Emergency\Masters\Emer_Typdisaster_Master;
use DataTables;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Response;
use Spatie\SimpleExcel\SimpleExcelWriter;

class Emgcy_Protective_Controller extends Controller
{
    private $protective_equipment;
    private $typ_disaster;
    private $equipment_type;
    public function __construct()
    {
        $this->protective_equipment = new Emer_Pro_Equ_Master;
        $this->typ_disaster = new Emer_Typdisaster_Master;
        $this->equipment_type = new Emer_equipmenttype_Master;
    }
    public function index(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data = $this->protective_equipment->list();
                    $datatables = Datatables::of($data['data'])
                        ->addIndexColumn()
                        ->addColumn('created_date', function ($row) {
                            return Displaydateformat($row->created_at);
                        })
                        ->addColumn('action', function ($row) {
                            $btn = '';
                            if (CheckUserPermission('edit')) {
                                $btn .= '<a href="#" class="edit-btn" data-id="' . $row->pro_id . '" data-bs-toggle="modal" data-bs-target="#editModal">
                                        <i class="fa-solid fa-pen-to-square text-info"></i>
                                    </a>';
                            }
                            if (CheckUserPermission('delete')) {
                                $btn .= '<a href="javascript:void(0);" class="recordDelete1" data-id="' . encryptId($row->pro_id) . '" title="' . __('common.delete') . '">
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
            $typ_disaster  = $this->typ_disaster->select('id', 'typeof_disasters')->where('status', '1')->get();
            $data = array(
                'delete_url' =>  admin_url('emergency/protective_equipment/delete'),
                'equipment_type' =>  $equipment_type,
                'typ_disaster' =>  $typ_disaster,
            );
        }
        return view('emergency.master.protective_equipment.list', $data);
    }
    public function Store(Request $request)
    {
        try {
            $rules = [
                'typ_disaster_id' => 'required',
                'equipment_type_id' => 'required|array',
                'equipment_type_id.*' => 'required',
            ];
            $messages = [
                'typ_disaster_id.required' => __('emergency.select_disast_typ'),
                'equipment_type_id.required' => __('emergency.select_equ_typ'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $disaster_id = decryptId($request->typ_disaster_id);

                $new_equipment_ids = [];

                foreach ($request->equipment_type_id as $equipment) {
                    $new_equipment_ids[] = decryptId($equipment);
                }

                // FIND EXISTING RECORD
                $existing_record = $this->protective_equipment
                    ->where('typeof_disasters_id', $disaster_id)
                    ->where('status', 1)
                    ->first();

                if ($existing_record) {

                    // OLD IDS
                    $old_equipment_ids = explode(
                        ',',
                        $existing_record->equipment_type_id
                    );

                    // MERGE OLD + NEW
                    $merged_ids = array_merge(
                        $old_equipment_ids,
                        $new_equipment_ids
                    );

                    // REMOVE DUPLICATES
                    $merged_ids = array_unique($merged_ids);

                    // SORT
                    sort($merged_ids);

                    // UPDATE EXISTING
                    $existing_record->update([
                        'equipment_type_id' => implode(',', $merged_ids),
                        'updated_by' => Auth::id(),
                    ]);
                } else {

                    sort($new_equipment_ids);

                    // CREATE NEW
                    $insert_array = [
                        'typeof_disasters_id' => $disaster_id,

                        'equipment_type_id' =>
                        implode(',', $new_equipment_ids),

                        'created_by' => Auth::id(),
                    ];

                    $this->protective_equipment->create($insert_array);
                }
                Session::flash('success', __('common.created_success_msg'));
            } catch (Exception $ex) {
                dd($ex);
                report($ex);
                Session::flash('error', __('common.something_went_wrong'));
            }
            return redirect(admin_url('emergency/protective_equipment'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('emergency/protective_equipment'));
        }
    }
    public function edit($id)
    {
        $data = $this->protective_equipment
            ->where('id', $id)
            ->first();

        if ($data) {

            $equipment_ids = explode(',', $data->equipment_type_id);

            $encrypted_equipment_ids = [];

            foreach ($equipment_ids as $equipment_id) {
                $encrypted_equipment_ids[] = encryptId($equipment_id);
            }

            return response()->json([
                'success' => true,
                'encrypted_id' => encryptId($data->id),
                'encrypted_typeof_disasters_id' =>
                encryptId($data->typeof_disasters_id),

                'encrypted_equipment_type_ids' =>
                $encrypted_equipment_ids,
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Data not found'
        ]);
    }
    public function update(Request $request)
    {
        try {

            $rules = [
                'edit_typ_disaster_id' => 'required',
                'edit_equipment_type_id' => 'required|array',
                'edit_equipment_type_id.*' => 'required',
            ];

            $messages = [
                'edit_typ_disaster_id.required' => __('emergency.select_disast_typ'),
                'edit_equipment_type_id.required' => __('emergency.select_equ_typ')
            ];

            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            $id = decryptId($request->edit_id);

            $equipment_ids = [];

            foreach ($request->edit_equipment_type_id as $equipment) {
                $equipment_ids[] = decryptId($equipment);
            }

            // REMOVE DUPLICATES
            $equipment_ids = array_unique($equipment_ids);

            // SORT
            sort($equipment_ids);

            $update_array = [

                'typeof_disasters_id' =>
                decryptId($request->edit_typ_disaster_id),

                'equipment_type_id' =>
                implode(',', $equipment_ids),

                'updated_by' => Auth::id(),
            ];

            $this->protective_equipment
                ->where('id', $id)
                ->update($update_array);
            Session::flash('success', __('common.updated_success_msg'));

            return redirect(
                admin_url('emergency/protective_equipment')
            );
        } catch (Exception $ex) {

            dd($ex);

            report($ex);

            Session::flash(
                'error',
                __('common.something_went_wrong')
            );

            return redirect(
                admin_url('emergency/protective_equipment')
            );
        }
    }
    public function Delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->protective_equipment->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => __('emergency.pro_equ_deletemsg')], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => __('common.tryafter')], 406);
        }
    }
   public function exportPdf(Request $request)
    {
        try {
            $allData = $this->protective_equipment->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __("emergency.disater_typ"),
                __("emergency.equ_typ"),
                __("common.created_date"),
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => __('emergency.pro_equ_details'),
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
            $view = view('emergency.master.protective_equipment.export_pdf', $data);
            $html = $view->render();
            $mpdf->autoScriptToLang = true;
            $mpdf->autoLangToFont = true;
            $mpdf->WriteHTML($html);
            $filename = __('emergency.pro_equ') . ".pdf";
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function ExportExcel(Request $request)
    {
        try {
            $allData = $this->protective_equipment->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __("emergency.disater_typ"),
                __("emergency.equ_typ"),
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
                $export[] =  $data->equipment_type;
                $export[] =  Displaydateformat($data->created_at);
                if (app()->getLocale() == 'ar') {
                    $export = array_reverse($export);
                }
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload(__('emergency.pro_equ') . '.xlsx')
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
            $typ_disaster_id = decryptId($request->typ_disaster_id);
            $equipment_type_id = decryptId($request->equipment_type_id);
            $id = $request->id;
            if ($id == '') {
                $record = $this->protective_equipment
                    ->UniqueCheck($typ_disaster_id, $equipment_type_id);
            } else {
                $id = decryptId($id);
                $record = $this->protective_equipment
                    ->ExistuniqueCheck(
                        $typ_disaster_id,
                        $equipment_type_id,
                        $id
                    );
            }
            if ($record->count()) {
                return Response::json(false);
            }
            return Response::json(true);
        }
    }
}
