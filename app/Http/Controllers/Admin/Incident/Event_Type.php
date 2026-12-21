<?php

namespace App\Http\Controllers\Admin\Incident;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin\Incident\Masters\Incident_Event_Type;
use Illuminate\Support\Facades\Validator;
use Spatie\SimpleExcel\SimpleExcelWriter;
use Illuminate\Support\Facades\Session;
use Exception;
use DataTables;


class Event_Type extends Controller
{
    private $event_type;
    public function __construct()
    {
        $this->event_type = new Incident_Event_Type();

    }
    public function index(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data =  $this->event_type->list();
                    $datatables = Datatables::of($data['data'])
                        ->addIndexColumn()
                        ->addColumn('created_at', function ($row) {
                            return Displaydateformat($row->created_at);
                        })
                        ->addColumn('action', function ($row) {
                            $btn = '';
                                $btn .= '<a href="#" class="edit-btn" data-id="' . $row->event_type_id . '" data-bs-toggle="modal" data-bs-target="#editModal">
                                        <i class="fa-solid fa-pen-to-square text-info"></i>
                                    </a>';
                                $btn .= '<a href="javascript:void(0);" class="recordDelete1" data-id="' . encryptId($row->event_type_id) . '" data-login_id="' . encryptId($row->login_id) . '" title="Delete">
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
                    return response()->json(['status' => 'error', 'msg' => __('incident.try_after_some_time')], 406);
                }
            }
        }
        $data = array(
            'delete_url' => admin_url('incident/event_type/delete'),
        );
        return view('admin.incident.masters.event_type.list',$data);
    }
    public function Store(Request $request)
    {
        try {
            $rules = [
                'event_type' => 'required',
            ];
            $messages = [
                'event_type.required' => __('incident.event_type_required'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            if ($this->event_type->checkUnique(trim((string) $request->event_type))) {
                return redirect()->back()->withErrors(['event_type' => __('validation.unique', ['attribute' => __('incident.inc_event_type')])])->withInput();
            }
            try {
                $eventtypedata = $this->event_type->store();
                Session::flash('success', __('incident.created_success'));
            } catch (Exception $ex) {
                dd($ex);
                report($ex);
                Session::flash('error', __('incident.something_wrong'));
            }
            return redirect(admin_url('incident/event_type/list'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', __('incident.something_wrong'));
            return redirect(admin_url('incident/event_type/list'));
        }
    }
    public function edit($id)
    {
        $audt_id = $id;
        $data = $this->event_type->where('event_type_id', '=', $audt_id)->first();
        if ($data) {
            $encrypted_id = encryptId($data->event_type_id);
            return response()->json(['success' => true, 'data' => $data, 'encrypted_id' => $encrypted_id]);
        } else {
            return response()->json(['success' => false, 'message' => __('incident.data_not_found')]);
        }
    }
    public function update(Request $request)
    {
        try {
            $id = decryptId($request->event_type_id);
            $rules = [
                'event_type' => 'required',
            ];
            $messages = [
                'event_type.required' => __('incident.event_type_required'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            if ($this->event_type->checkUnique(trim((string) $request->event_type), $id)) {
                return redirect()->back()->withErrors(['event_type' => __('validation.unique', ['attribute' => __('incident.inc_event_type')])])->withInput();
            }
            $this->event_type->updates($id);
            Session::flash('success', __('incident.updated_success'));
            return redirect(admin_url('incident/event_type/list'));
        } catch (Exception $ex) {
            report($ex);
            Session::flash('error', __('incident.something_wrong'));
            return redirect(admin_url('incident/event_type/list'));
        }
    }
    public function Delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->event_type->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => __('incident.event_type_deleted')], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => __('incident.try_after_some_time')], 406);
        }
    }
    public function ExportPdf(Request $request)
    {
        try {
            $allData = $this->event_type->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('incident.no_data_found'));
            }
            $header = [
                __("common.sno"),
               __("incident.inc_event_type"),
                __("common.created_date"),
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => __('incident.event_type_details'),
            );
            $mpdf = \App\Services\Pdf\PdfService::make([
                'directionality' => app()->getLocale() == 'ar' ? 'rtl' : 'ltr',
            ]);
            $mpdf->setAutoTopMargin = 'stretch';
            $mpdf->SetWatermarkText("KBL", 0.2, 45);
            $mpdf->showWatermarkText = true;
            $view = view('admin.incident.masters.event_type.pdf', $data);
            $html = $view->render();
            $mpdf->autoScriptToLang = true;
            $mpdf->autoLangToFont = true;
            $mpdf->WriteHTML($html);
              $filename = __('incident.event_type') . '.pdf';
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function ExportExcel(Request $request)
    {
        try {
            $allData = $this->event_type->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('incident.no_data_found'));
            }
            $header = [
                __("common.sno"),
                __("incident.inc_event_type"),
                __("common.created_date"),
            ];
            if (app()->getLocale() == 'ar') {
                $header = array_reverse($header);
            }
            $i = 1;
            foreach ($allData as $data) {
                $export = [];
                $export[] =  $i;
                $export[] =  $data->event_type_name;
                $export[] =  Displaydateformat($data->created_at);
                if (app()->getLocale() == 'ar') {
                    $export = array_reverse($export);
                }
                $exportData[] = $export;

                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload(__('incident.event_type') . '.xlsx')
                ->addHeader($header)
                ->addRows(
                    $exportData
                );
        } catch (Exception $ex) {
            report($ex);
        }
    }

    public function checkUnique(Request $request)
    {
        $exists = $this->event_type->checkUnique($request->event_type, decryptId($request->edit_id));

        if ($exists) {
            return response()->json(false);
        } else {
            return response()->json(true);
        }
    }

}
