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
   
}
