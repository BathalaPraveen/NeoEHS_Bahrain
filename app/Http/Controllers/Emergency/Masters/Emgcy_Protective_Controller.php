<?php
namespace App\Http\Controllers\Emergency\Masters;
use Illuminate\Support\Carbon;
use App\Models\Emergency\Masters\Emer_Pro_Equ_Master;
use App\Models\Emergency\Masters\Emer_Typdisaster_Master;
use App\Models\Emergency\Masters\Emer_equipmenttype_Master;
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
                                $btn .= '<a href="javascript:void(0);" class="recordDelete1" data-id="' . encryptId($row->pro_id) . '" title="Delete">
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
                    return response()->json(['status' => 'error', 'msg' => 'Please try after some time'], 406);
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
                'equipment_type_id' => 'required',
                'typ_disaster_id' => 'required',
            ];
            $messages = [
                'equipment_type_id' => 'Please enter the Equipment Type',
                'typ_disaster_id' => 'Please enter the Disaster Type',
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $protective_equipment = $this->protective_equipment->store();
                Session::flash('success', 'Your data has been created successfully!');
            } catch (Exception $ex) {
                dd($ex);
                report($ex);
                Session::flash('error', 'Something went wrong, Please try after sometimes!');
            }
            return redirect(admin_url('emergency/protective_equipment'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', 'Something went wrong, Please try after sometimes!');
            return redirect(admin_url('emergency/protective_equipment'));
        }
    }
    public function edit($id)
    {
        $type_id = $id;
        $data = $this->protective_equipment
            ->where('id', $type_id)
            ->first();
        if ($data) {
            return response()->json([
                'success' => true,
                'data' => $data,
                'encrypted_id' => encryptId($data->id),
                'encrypted_typeof_disasters_id' =>
                    encryptId($data->typeof_disasters_id),
                'encrypted_equipment_type_id' =>
                    encryptId($data->equipment_type_id),
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Data not found'
            ]);
        }
    }
    public function update(Request $request)
    {
        try {
            $id = decryptId($request->edit_id);
            $rules = [
                'edit_equipment_type_id' => 'required',
                'edit_typ_disaster_id' => 'required',
            ];
            $messages = [
                'edit_equipment_type_id' => 'Please enter the Equipment Type',
                'edit_typ_disaster_id' => 'Please enter the Disaster Type',
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            $this->protective_equipment->updates($id);
            Session::flash('success', 'Your data has been updated successfully!');
            return redirect(admin_url('emergency/protective_equipment'));
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
            Session::flash('error', 'Something went wrong, Please try after sometimes!');
            return redirect(admin_url('emergency/protective_equipment'));
        }
    }
    public function Delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->protective_equipment->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => 'Protective Equipment deleted successfully'], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => 'Please try after some time'], 406);
        }
    }
    public function exportPdf(Request $request)
    {
        try {
            $allData = $this->protective_equipment->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', 'No data found');
            }
            $header = [
                __("common.sno"),
                'Disaster Type',
                'Equipment',
                __("common.created_date"),
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => "Protective Equipment Details",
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
            $mpdf->SetWatermarkText("NEOEHS", 0.2, 45);
            $mpdf->showWatermarkText = true;
            $view = view('emergency.master.protective_equipment.export_pdf', $data);
            $html = $view->render();
            $mpdf->WriteHTML($html);
            $filename = "Protective Equipment.pdf";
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
                return redirect()->back()->with('error', 'No data found');
            }
            $header = [
                __("common.sno"),
                'Disaster Type',
                'Equipment',
                __("common.created_date"),
            ];
            $i = 1;
            foreach ($allData as $data) {
                $export = [];
                $export[] =  $i;
                $export[] =  $data->typeof_disasters;
                $export[] =  $data->equipment_type;
                $export[] =  Displaydateformat($data->created_at);
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload('Protective Equipment.xlsx')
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
