<?php

namespace App\Http\Controllers\Admin\Incident;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin\Incident\Masters\Incident_Event_Relate;
use Illuminate\Support\Facades\Validator;
use Spatie\SimpleExcel\SimpleExcelWriter;
use Illuminate\Support\Facades\Session;
use Exception;
use DataTables;


class Event_Relate extends Controller
{
    private $event_related;
    public function __construct()
    {
        $this->event_related = new Incident_Event_Relate();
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

                            $btn .= '<a href="javascript:void(0);" class="recordDelete1" data-id="' . encryptId($row->incident_event_id) . '" data-login_id="' . encryptId($row->login_id) . '" title="Delete">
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
            'delete_url' => admin_url('incident/event_relate/delete'),
        );
        return view('admin.incident.masters.event_relate.list',$data);
    }

    public function Store(Request $request)
    {
        try {
            $rules = [
                'event_name' => 'required',
            ];
            $messages = [
                'event_name.required' => __('incident.event_name_required'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            if ($this->event_related->checkUnique(trim((string) $request->event_name))) {
                return redirect()->back()->withErrors(['event_name' => __('validation.unique', ['attribute' => __('incident.event_name')])])->withInput();
            }
            try {
                $eventdata = $this->event_related->store();
                Session::flash('success', __('incident.created_success'));
            } catch (Exception $ex) {
                dd($ex);
                report($ex);
                Session::flash('error', __('incident.something_wrong'));
            }
            return redirect(admin_url('incident/event_relate/list'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', __('incident.something_wrong'));
            return redirect(admin_url('incident/event_relate/list'));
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
            return response()->json(['success' => false, 'message' => __('incident.data_not_found')]);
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
                'event_name.required' => __('incident.event_name_required'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            if ($this->event_related->checkUnique(trim((string) $request->event_name), $id)) {
                return redirect()->back()->withErrors(['event_name' => __('validation.unique', ['attribute' => __('incident.event_name')])])->withInput();
            }
            $this->event_related->updates($id);
            Session::flash('success', __('incident.updated_success'));
            return redirect(admin_url('incident/event_relate/list'));
        } catch (Exception $ex) {
            report($ex);
            Session::flash('error', __('incident.something_wrong'));
            return redirect(admin_url('incident/event_relate/list'));
        }
    }
    public function Delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->event_related->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => __('incident.event_name_deleted')], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => __('incident.try_after_some_time')], 406);
        }
    }
    public function ExportExcel(Request $request)
    {
        try {
            $allData = $this->event_related->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('incident.no_data_found'));
            }
            $header = [
                __("common.sno"),
                __("incident.event_name"),
                __("common.created_date"),
            ];
                           if (app()->getLocale() == 'ar') {
                $header = array_reverse($header);
            }
            $i = 1;
            foreach ($allData as $data) {
                $export = [];
                $export[] =  $i;
                $export[] =  $data->incident_event_name;
                $export[] =  Displaydateformat($data->created_at);
                  if (app()->getLocale() == 'ar') {
                    $export = array_reverse($export);
                }
                $exportData[] = $export;

                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload(__('incident.incident_event_name') . '.xlsx')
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
                return redirect()->back()->with('error', __('incident.no_data_found'));
            }
            $header = [
                __("common.sno"),
                __("incident.event_name"),
                __("common.created_date"),
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => __('incident.incident_event_name_details'),
            );
            $mpdf = \App\Services\Pdf\PdfService::make([
                'directionality' => app()->getLocale() == 'ar' ? 'rtl' : 'ltr',
            ]);
            $mpdf->setAutoTopMargin = 'stretch';
            $mpdf->SetWatermarkText("KBL", 0.2, 45);
            $mpdf->showWatermarkText = true;
            $view = view('admin.incident.masters/event_relate.pdf', $data);
            $html = $view->render();
            $mpdf->autoScriptToLang = true;
            $mpdf->autoLangToFont = true;
            $mpdf->WriteHTML($html);
           $filename = __('incident.incident_event_name') . '.pdf';
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
        }
    }

    public function checkUnique(Request $request)
    {
        $exists = $this->event_related->checkUnique($request->event_name, decryptId($request->edit_id));

        if ($exists) {
            return response()->json(false);
        } else {
            return response()->json(true);
        }
    }
}
