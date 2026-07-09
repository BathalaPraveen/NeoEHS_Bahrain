<?php

namespace App\Http\Controllers\Emergency\Masters;

use App\Http\Controllers\Controller;
use App\Models\Emergency\Masters\Emer_Typdisaster_Master;
use App\Models\Emergency\Masters\Emer_Contact_Master;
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

class Emgcy_Contact_Controller extends Controller
{
    private $typ_disaster;
    private $emgcy_contact;

    public function __construct()
    {
        $this->typ_disaster = new Emer_Typdisaster_Master;
        $this->emgcy_contact = new Emer_Contact_Master;
    }
    public function index(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data = $this->emgcy_contact->list();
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
            $typ_disaster  = $this->typ_disaster->select('id', 'typeof_disasters')->where('status', '1')->get();
            $data = array(
                'delete_url' =>  admin_url('emergency/emergency_contact/delete'),
                'typ_disaster' =>  $typ_disaster,
            );
        }
        return view('emergency.master.emergency_contact.list', $data);
    }
    public function Store(Request $request)
    {
        try {
            $rules = [
                'emp_name' => 'required',
                'contact_no' => 'required',
                'disaster_type' => 'required',
            ];
            $messages = [
                'emp_name' => __('emergency.emp_name_req'),
                'contact_no' => __('emergency.emg_contact_req'),
                'disaster_type' => __('emergency.enter_dis_typ'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            $insert_array = [
                'emp_name' => $request->emp_name,
                'contact_no' => $request->contact_no,
                'disaster_type' => decryptId($request->disaster_type),
                'created_by' => Auth::id()
            ];
            $this->emgcy_contact->create($insert_array);
            Session::flash('success', __('common.created_success_msg'));
            return redirect(admin_url('emergency/emergency_contact'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('emergency/emergency_contact'));
        }
    }
    public function edit($id)
    {
        $id = decryptId($id);
        $data = $this->emgcy_contact
            ->where('id', $id)
            ->first();

        return response()->json([
            'success' => true,
            'encrypted_id' => encryptId($data->id),
            'edit_disaster_type' =>
            encryptId($data->disaster_type),
            'emp_name' => $data->emp_name,
            'contact_no' => $data->contact_no,
        ]);
    }
    public function update(Request $request)
    {
        try {
            $rules = [
                'edit_emp_name' => 'required',
                'edit_contact_no' => 'required',
                'edit_disaster_type' => 'required',
            ];

            $messages = [
                'edit_emp_name' =>  __('emergency.emp_name_req'),
                'edit_contact_no' => __('emergency.emg_contact_req'),
                'edit_disaster_type' => __('emergency.enter_dis_typ'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            $id = decryptId($request->edit_id);
            $update_array = [
                'emp_name' => $request->edit_emp_name,
                'contact_no' => $request->edit_contact_no,
                'disaster_type' => decryptId($request->edit_disaster_type),
                'created_by' => Auth::id()
            ];
            $this->emgcy_contact->where('id', $id)->update($update_array);
            Session::flash(
                'success',
                __('common.updated_success_msg')
            );

            return redirect(
                admin_url('emergency/emergency_contact')
            );
        } catch (Exception $ex) {

            dd($ex);

            report($ex);

            Session::flash(
                'error',
                __('common.something_went_wrong')
            );

            return redirect(
                admin_url('emergency/emergency_contact')
            );
        }
    }
    public function Delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->emgcy_contact->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => __('emergency.emg_cont_delete_success')], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => __('common.tryafter')], 406);
        }
    }
  public function exportPdf(Request $request)
    {
        try {
            $allData = $this->emgcy_contact->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __("common.emp_name"),
                __("common.contact_no"),
                __("emergency.disater_typ"),
                __("common.created_date"),
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => __("emergency.emg_contact_details"),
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
            $view = view('emergency.master.emergency_contact.export_pdf', $data);
            $html = $view->render();
            $mpdf->autoScriptToLang = true;
            $mpdf->autoLangToFont = true;
            $mpdf->WriteHTML($html);
            $filename = __('emergency.emg_contact') . ".pdf";
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function ExportExcel(Request $request)
    {
        try {
            $allData = $this->emgcy_contact->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __("common.emp_name"),
                __("common.contact_no"),
                __("emergency.disater_typ"),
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
                $export[] =  $data->emp_name;
                $export[] =  $data->contact_no;
                $export[] =  $data->typeof_disasters;
                $export[] =  Displaydateformat($data->created_at);
                if (app()->getLocale() == 'ar') {
                    $export = array_reverse($export);
                }
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload(__('emergency.emg_contact') . '.xlsx')
                ->addHeader($header)
                ->addRows(
                    $exportData
                );
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
        }
    }
    public function Uniquecheck(Request $request)
    {
        if ($request->ajax()) {
            $contact = trim($request->contact_no);
            $query = $this->emgcy_contact->where('contact_no', $contact);
            // EDIT MODE
            if (!empty($request->id)) {
                $id = decryptId($request->id);
                $query->where('id', '!=', $id);
            }
            $exists = $query->exists();
            return response()->json(!$exists);
        }
    }
}
