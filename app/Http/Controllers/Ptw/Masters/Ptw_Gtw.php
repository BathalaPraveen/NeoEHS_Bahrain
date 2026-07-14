<?php

namespace App\Http\Controllers\Ptw\Masters;

use App\Http\Controllers\Controller;
use App\Models\Ptw\Masters\PTW_GWP_Model;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Spatie\SimpleExcel\SimpleExcelWriter;

use Illuminate\Support\Facades\Session;
use Exception;
use DataTables;

class Ptw_Gtw extends Controller
{
    private $ptw;

    public function __construct()
    {
        $this->ptw = new PTW_GWP_Model();
    }

    public function index(Request $request)
    {

        if ($request->ajax()) {
            try {

                $data = $this->ptw->list();


                return DataTables::of($data['data'])
                    ->addIndexColumn()
                    ->addColumn('created_at', function ($row) {
                        return Displaydateformat($row->created_at);
                    })
                    ->addColumn('action', function ($row) {
                        $btn = '';

                        $btn .= '<a href="' . admin_url('ptw/gwt_edit/' . encryptId($row->id)) . '" class=" " title="' . __('ptw.btn_edit') . '"><i class="fa-solid fa-pen-to-square text-info"></i> ';

                        $btn .= '<a href="javascript:void(0);" class="recordDelete1" data-id="' . encryptId($row->id) . '" title="' . __('ptw.btn_delete') . '">
                                        <i class="fa-solid fa-trash text-danger"></i>
                                     </a>';
                        return $btn;
                    })
                    ->rawColumns(['action'])
                    ->setTotalRecords($data['total_records'])
                    ->setFilteredRecords($data['filter_records'])
                    // ->skipPaging()
                    ->make(true);
            } catch (Exception $ex) {
                // dd($ex);
                return response()->json(['status' => 'error'], 500);
            }
        }

        $data = array(
            'delete_url' => admin_url('ptw/gwt_delete'),
        );

        return view('ptw.master.gwp.list', $data);
    }

    public function add()
    {
        return view('ptw.master.gwp.add');
    }


    /* =========================
       STORE
    ========================= */
    public function store(Request $request)
    {
        $rules = [
            'precaution'       => 'required',
            'required_status'  => 'required'
        ];

        $messages = [
            'precaution.required'      => __('ptw.val_enter_precaution'),
            'required_status.required' => __('ptw.val_select_required_status')
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // ✅ Prepare data for insert
        $data = [
            'precaution'      => $request->precaution,
            'required_status' => $request->required_status,
            'created_by'      => Auth::id(),
            'created_at'      => now(),
            'updated_by'      => Auth::id(),
            'trash'           => 'NO'
        ];

        // ✅ Save
        $this->ptw->store($data);

        return redirect(admin_url('ptw/gwt_list'))
            ->with('success', __('ptw.gwp_created_success'));
    }


    public function edit($id)
    {
        $id = decryptId($id);

        $data = $this->ptw->where('id', $id)->first();

        if (!$data) {
            abort(404);
        }

        return view('ptw.master.gwp.edit', compact('data'));
    }



    public function ExportExcel(Request $request)
    {
        try {
            $allData = $this->ptw->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __('ptw.col_risk_control_measures'),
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
                $export[] =  trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($data->precaution))));
                $export[] =  Displaydateformat($data->created_at);
                if (app()->getLocale() == 'ar') {
                    $export = array_reverse($export);
                }
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload(__('ptw.gwp') . '.xlsx')
                ->addHeader($header)
                ->addRows(
                    $exportData
                );
        } catch (Exception $ex) {
            report($ex);
        }
    }

  public function exportPdf(Request $request)
    {
        try {
            $allData = $this->ptw->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __('ptw.col_risk_control_measures'),
                __("common.created_date"),
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => __('ptw.gwp_list'),
            );
            $property = [
                'tempDir' => public_path('pdf/temp/'),
                'mode' => 'utf-8',
                'format' => 'A4',
                'default_font' => 'dejavusans',
                'directionality' => app()->getLocale() == 'ar' ? 'rtl' : 'ltr',
            ];
            $mpdf = new \Mpdf\Mpdf($property);
            $mpdf->setAutoTopMargin = 'stretch';
            $mpdf->SetWatermarkText("NEOEHS", 0.2, 45);
            $mpdf->showWatermarkText = true;
            $view = view('ptw.master.gwp.export_pdf', $data);
            $html = $view->render();
            $mpdf->autoScriptToLang = true;
            $mpdf->autoLangToFont = true;
            $mpdf->WriteHTML($html);
            $filename = __('ptw.gwp') . '.pdf';
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
        }
    }

    /* =========================
       UPDATE
    ========================= */
    public function update(Request $request)
    {
        $id = decryptId($request->gwt_id);

        $request->validate([
            'precaution'      => 'required',
            'required_status' => 'required'
        ]);

        $this->ptw->where('id', $id)->update([
            'precaution'      => $request->precaution,
            'required_status' => $request->required_status,
            'updated_by'      => Auth::id(),
            'updated_at'      => now()
        ]);

        return redirect(admin_url('ptw/gwt_list'))
            ->with('success', __('ptw.gwp_updated_success'));
    }

    /* =========================
       DELETE (trash)
    ========================= */
    public function delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->ptw->deleterecord($id);

            return response()->json([
                'status' => 'success',
                'msg' => __('ptw.record_deleted')
            ]);
        } catch (Exception $ex) {
            return response()->json([
                'status' => 'error'
            ], 500);
        }
    }

    /* =========================
       UNIQUE CHECK
    ========================= */
    public function checkUnique(Request $request)
    {
        $exists = $this->ptw->checkUnique(
            $request->precaution,
            decryptId($request->id)
        );

        return response()->json(!$exists);
    }
}
