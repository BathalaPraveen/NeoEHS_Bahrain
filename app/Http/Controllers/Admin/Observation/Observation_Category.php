<?php
namespace App\Http\Controllers\Admin\Observation;
use App\Models\Admin\Observation\Observation_Category_Model;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Spatie\SimpleExcel\SimpleExcelWriter;
use Illuminate\Support\Facades\Auth;
use Session;
use Exception;
use DataTables;
use Response;
class Observation_Category extends Controller
{
    private $observation_category;
    public function __construct()
    {
        $this->observation_category = new Observation_Category_Model();
    }
    public function index(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data       = $this->observation_category->list();
                    $datatables = Datatables::of($data['data'])
                        ->addIndexColumn()
                        ->addColumn('created_at', function ($row) {
                            return Displaydateformat($row->created_at);
                        })
                        ->addColumn('action', function ($row) {
                            $btn  = '';
                            $btn .= '<a href="#" class="edit-btn" data-id="' . $row->hse_id . '" data-bs-toggle="modal" data-bs-target="#editModal">
                                        <i class="fa-solid fa-pen-to-square text-info"></i>
                                     </a>';
                            $btn .= '<a href="javascript:void(0);" class="recordDelete1" data-id="' . encryptId($row->hse_id) . '" data-login_id="' . encryptId($row->login_id) . '" title="' . __('common.delete') . '">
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
                    return response()->json([
                        'status' => 'error',
                        'msg'    => __('common.tryafter'),
                    ], 406);
                }
            }
        }
        $data = [
            'delete_url' => admin_url('observation_category/delete'),
        ];
        return view('admin.observation.observation_category.list', $data);
    }
    public function Store(Request $request)
    {
        try {
            $rules    = ['hse_cat' => 'required'];
            $messages = ['hse_cat.required' => __('observation.hse_req')];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $this->observation_category->store();
                Session::flash('success', __('common.created_success_msg'));
            } catch (Exception $ex) {
                dd($ex);
                report($ex);
                Session::flash('error', __('common.something_went_wrong'));
            }
            return redirect(admin_url('observation_category/list'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('observation_category/list'));
        }
    }
    public function edit($id)
    {
        $data = $this->observation_category->where('hse_id', '=', $id)->first();
        if ($data) {
            $encrypted_id = encryptId($data->hse_id);
            return response()->json([
                'success'      => true,
                'data'         => $data,
                'encrypted_id' => $encrypted_id,
            ]);
        }
        return response()->json([
            'success' => false,
            'message' => __('common.data_not_found'),
        ]);
    }
    public function update(Request $request)
    {
        try {
            $id       = decryptId($request->hse_id);
            $rules    = ['hse_cat' => 'required'];
            // Fixed: was hardcoded 'Please enter Observation Type'
            $messages = ['hse_cat.required' => __('observation.hse_req')];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            $this->observation_category->updates($id);
            Session::flash('success', __('common.updated_success_msg'));
            return redirect(admin_url('observation_category/list'));
        } catch (Exception $ex) {
            report($ex);
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('observation_category/list'));
        }
    }
    public function Delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->observation_category->deleterecord($id);
            return response()->json([
                'status' => 'success',
                'msg'    => __('observation.bbs_hse_deletemsg'),
            ], 200);
        } catch (Exception $ex) {
            return response()->json([
                'status' => 'error',
                'msg'    => __('common.tryafter'),
            ], 406);
        }
    }
    public function exportPdf(Request $request)
    {
        try {
            $allData = $this->observation_category->exportdata();
            if ($allData->isEmpty()) {
                // Fixed: was hardcoded 'No data found'
                return redirect()->back()->with('error', __('observation.no_data_found'));
            }
            $header = [
                __('common.sno'),
                __('observation.hse_cat_id'),
                __('observation.hse_cat'),
                __('common.created_date'),
            ];
            $data = [
                'header'    => $header,
                'content'   => $allData,
                'pagetitle' => __('observation.hse_details'),
            ];
            $property = [
                'tempDir' => public_path('pdf/temp/'),
                'mode' => 'utf-8',
                'format' => 'A4',
                'default_font' => 'dejavusans',
                'directionality' => app()->getLocale() == 'ar' ? 'rtl' : 'ltr',
            ];
            $mpdf = new \Mpdf\Mpdf($property);
            $mpdf->setAutoTopMargin = 'stretch';
            $mpdf->SetWatermarkText('NEOEHS', 0.2, 45);
            $mpdf->showWatermarkText = true;
            $view = view('admin.observation.observation_category.pdf', $data);
            $html = $view->render();
            $mpdf->autoScriptToLang = true;
            $mpdf->autoLangToFont = true;
            $mpdf->WriteHTML($html);
            // Fixed: was __('common.hse_cat') — key belongs in observation file
            $filename = __('observation.hse_cat');
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function ExportExcel(Request $request)
    {
        try {
            $allData = $this->observation_category->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.data_not_found'));
            }
            $header = [
                __('common.sno'),
                __('observation.hse_cat_id'),
                __('observation.hse_cat'),
                __('common.created_date'),
            ];
            if (app()->getLocale() == 'ar') {
                $header = array_reverse($header);
            }
            $exportData = [];
            $i          = 1;
            $exportData = [];
            foreach ($allData as $data) {
                $export   = [];
                $export[] = $i;
                $export[] = $data->hse_un_id;
                $export[] = $data->hse_cat;
                $export[] = Displaydateformat($data->created_at);
                if (app()->getLocale() == 'ar') {
                    $export = array_reverse($export);
                }
                $exportData[] = $export;
                $i++;
            }
            // Fixed: was __('common.hse_cat') — key belongs in observation file
            $writer = SimpleExcelWriter::streamDownload(__('observation.hse_cat') . '.xlsx')
                ->addHeader($header)
                ->addRows($exportData);
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function Uniquecheck(Request $request)
    {
        if ($request->ajax()) {
            $hse_cat      = trim($request->hse_cat);
            $edit_hse_cat = trim($request->edit_hse_cat);
            $editId       = $request->edit_id;
            if (empty($editId)) {
                $exists = $this->observation_category->where('hse_cat', $hse_cat)->exists();
            } else {
                $id     = decryptId($editId);
                $exists = $this->observation_category
                    ->where('hse_cat', $edit_hse_cat)
                    ->where('hse_id', '!=', $id)
                    ->exists();
            }
            return response()->json(!$exists);
        }
    }
}
