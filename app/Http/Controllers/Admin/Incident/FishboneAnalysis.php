<?php

namespace App\Http\Controllers\Admin\Incident;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin\Incident\Fishbone\Incident_Fishbone_Analysis;
use Illuminate\Support\Facades\Validator;
use Spatie\SimpleExcel\SimpleExcelWriter;
use Illuminate\Support\Facades\Session;
use Exception;
use DataTables;


class FishboneAnalysis extends Controller
{
    private $fishbone;
    public function __construct()
    {
        $this->fishbone = new Incident_Fishbone_Analysis();
    }

 public function fishbonepage(Request $request)
    {
        try {
            // $companyList  = $this->company->select('id', 'company_name')->where('status', '1')->get();
            // $locationList  = $this->location->select('id', 'location_name')->where('status', '1')->get();
            // $unitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
            // $user_id = Auth::id();
            // $user = Auth::user();
            // $username = getUserRoleName($user_id);
            // $Designation = getUserdesignation($user_id);
            // $Desig_id = getdesignationid($user_id);
            // $currentDateTime = Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');
            // $event_related = $this->event_related->select('incident_event_id', 'incident_event_name')->where('incident_event_status', '1')->get();
            // $event_type = $this->event_type->select('event_type_id', 'event_type_name')->where('event_type_status', '1')->get();
            // $employee  = $this->employee->emp_with_des();
            // $data = array(
            //     'companyList' => $companyList,
            //     'locationList' => $locationList,
            //     'unitList' => $unitList,
            //     'username' => $username,
            //     'user_id' => $user_id,
            //     'user' => $user,
            //     'currentDateTime' => $currentDateTime,
            //     'Designation' => $Designation,
            //     'Desig_id' => $Desig_id,
            //     'event_related' => $event_related,
            //     'event_type' => $event_type,
            //     'employee' => $employee,
            // );
            return view('admin.incident.fishbone.analysis');
        } catch (Exception $ex) {
            report($ex);
        }

    }

    public function index(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data =  $this->event_related->list();
                    $datatables = Datatables::of($data['data'])
                        ->addIndexColumn()
                        ->addColumn('created_at', function ($row) {
                            return Displaydateformat($row->created_at);
                        })
                        ->addColumn('action', function ($row) {
                            $btn = '';
                            $btn .= '<a href="#" class="edit-btn" data-id="' . $row->incident_event_id . '" data-bs-toggle="modal" data-bs-target="#editModal">
                                        <i class="fa-solid fa-pen-to-square text-info"></i>
                                    </a>';

                            $btn .= '<a href="javascript:void(0);" class="recordDelete" data-id="' . encryptId($row->incident_event_id) . '" data-login_id="' . encryptId($row->login_id) . '" title="Delete">
                                        <i class="fa-solid fa-trash text-danger"></i>
                                     </a>';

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
        }
        return view('admin.incident.masters.event_relate.list');
    }

    public function Store(Request $request)
    {

        $fishboan = $request->input('fishboan');
            // dd($fishboan);
        try {
            // $rules = [

            // ];
            // $messages = [

            // ];
            // $validator = Validator::make($request->all(), $rules, $messages);
            // if ($validator->fails()) {
            //     return redirect()->back()->withErrors($validator)->withInput();
            // }
            try {
                $data = $this->fishbone->store( $request);
                Session::flash('success', 'Your data has been created successfully!');
            } catch (Exception $ex) {
                dd($ex);
                report($ex);
                Session::flash('error', 'Something went wrong, Please try after sometimes!');
            }
            return redirect(admin_url('incident/fishbone'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', 'Something went wrong, Please try after sometimes!');
            return redirect(admin_url('incident/fishbone'));
        }
    }
    public function edit($id)
    {
        $incident_event_id = $id;
        $data = $this->event_related->where('incident_event_id', '=', $incident_event_id)->first();
        if ($data) {
            $encrypted_id = encryptId($data->incident_event_id);
            return response()->json(['success' => true, 'data' => $data, 'encrypted_id' => $encrypted_id]);
        } else {
            return response()->json(['success' => false, 'message' => 'Data not found']);
        }
    }
    public function update(Request $request)
    {
        try {
            $id = decryptId($request->incident_event_id);
            $rules = [
                'event_name' => 'required',
            ];
            $messages = [
                'event_name.required' => 'Please enter Event name',
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            $this->event_related->updates($id);
            Session::flash('success', 'Your data has been updated successfully!');
            return redirect(admin_url('incident/event_relate/list'));
        } catch (Exception $ex) {
            report($ex);
            Session::flash('error', 'Something went wrong, Please try after sometimes!');
            return redirect(admin_url('incident/event_relate/list'));
        }
    }
    public function Delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->event_related->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => 'Incident Event Name deleted successfully'], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => 'Please try after some time'], 406);
        }
    }
    public function ExportExcel(Request $request)
    {
        try {
            $allData = $this->event_related->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', 'No data found');
            }
            $header = [
                __("common.sno"),
                'Event Name',
                __("common.created_date"),
            ];
            $i = 1;
            foreach ($allData as $data) {
                $export = [];
                $export[] =  $i;
                $export[] =  $data->incident_event_name;
                $export[] =  Displaydateformat($data->created_at);
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload('Incident Event Name.xlsx')
                ->addHeader($header)
                ->addRows(
                    $exportData
                );
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function ExportPdf(Request $request)
    {
        try {
            $allData = $this->event_related->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', 'No data found');
            }
            $header = [
                __("common.sno"),
                'Event Name',
                __("common.created_date"),
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => "Incident Event Name Details",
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
            $view = view('admin.incident.masters/event_relate.pdf', $data);
            $html = $view->render();
            $mpdf->WriteHTML($html);
            $filename = "Incident Event Name.pdf";
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
        }
    }
}
