<?php
namespace App\Http\Controllers\Policy_Management;
use Illuminate\Support\Carbon;
use App\Models\Policy_Management\Masters\Policy_Category_Master;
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
class Policy_Category_Controller extends Controller
{
    private $poli_cat;
    public function __construct()
    {
        $this->poli_cat = new Policy_Category_Master;
    }
      public function index(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data = $this->poli_cat->list();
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
                                $btn .= '<a href="javascript:void(0);" class="recordDelete1" data-id="' . encryptId($row->id) . '" title="Delete">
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
                    return response()->json(['status' => 'error', 'msg' => __('policy.try_after_some_time')], 406);
                }
            }
            $data = array(
                'delete_url' =>  admin_url('policy/category/delete')
            );
        }
        return view('policy_management.master.category.list', $data);
    }
    public function Store(Request $request)
    {
        try {
            $rules = [
                'category' => 'required',
            ];
            $messages = [
                'category' => __('policy.enter_category'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $categorydata = $this->poli_cat->store();
                Session::flash('success', __('policy.create_success'));
            } catch (Exception $ex) {
                dd($ex);
                report($ex);
                Session::flash('error', __('policy.something_wrong'));
            }
            return redirect(admin_url('policy/category'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', __('policy.something_wrong'));
            return redirect(admin_url('policy/category'));
        }
    }
    public function edit($id)
    {
        $type_id = $id;
        $data = $this->poli_cat->where('id', '=', $type_id)->first();
        if ($data) {
            $encrypted_id = encryptId($data->id);
            return response()->json(['success' => true, 'data' => $data, 'encrypted_id' => $encrypted_id]);
        } else {
            return response()->json(['success' => false, 'message' => 'Data not found']);
        }
    }
    public function update(Request $request)
    {
        try {
            $id = decryptId($request->edit_id);
            $rules = [
                'edit_category' => 'required',
            ];
            $messages = [
                'edit_category.required' => __('policy.enter_category'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            $this->poli_cat->updates($id);
            Session::flash('success',  __('policy.update_success'));
            return redirect(admin_url('policy/category'));
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
            Session::flash('error', __('policy.something_wrong'));
            return redirect(admin_url('policy/category'));
        }
    }
    public function Delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->poli_cat->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => __('policy.delete_category')], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => __('policy.try_after_some_time')], 406);
        }
    }
    public function exportPdf(Request $request)
    {
        try {
            $allData = $this->poli_cat->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('policy.no_data_found'));
            }
            $header = [
                __("common.sno"),
                __('policy.category'),
                __("common.created_date"),
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => __('policy.category_details'),
            );
            $property = [
                'tempDir' => public_path('pdf/temp/'),
                'mode' => 'utf-8',
                'format' => 'A4',
                'default_font' => 'dejavusans',
                'directionality' => app()->getLocale() == 'ar' ? 'rtl' : 'ltr'
            ];
            $mpdf = new \Mpdf\Mpdf($property);
            $mpdf = \App\Services\Pdf\PdfService::make([
                'directionality' => app()->getLocale() == 'ar' ? 'rtl' : 'ltr',
            ]);
            $mpdf->setAutoTopMargin = 'stretch';
            $mpdf->SetWatermarkText("NEOEHS", 0.2, 45);
            $mpdf->showWatermarkText = true;
            $view = view('policy_management.master.category.export_pdf', $data);
            $html = $view->render();
            $mpdf->autoScriptToLang = true;
            $mpdf->autoLangToFont = true;
            $mpdf->WriteHTML($html);
             $filename = __('policy.category') . '.pdf';
            $mpdf->Output($filename, 'I');
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function ExportExcel(Request $request)
    {
        try {
            $allData = $this->poli_cat->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('policy.no_data_found'));
            }
            $header = [
                __("common.sno"),
                __('policy.category'),
                __("common.created_date")
            ];
              if (app()->getLocale() == 'ar') {
                $header = array_reverse($header);
            }
            $i = 1;
            foreach ($allData as $data) {
                $export = [];
                $export[] =  $i;
                $export[] =  $data->category;
                $export[] =  Displaydateformat($data->created_at);
                 if (app()->getLocale() == 'ar') {
                    $export = array_reverse($export);
                }
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload(__('policy.category') . '.xlsx')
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
            $category = $request->category;
            $id = $request->id;
            if ($id == '') {
                $record = $this->poli_cat->uniqueCheck($category);
            } else {
                $id = decryptId($id);
                $record = $this->poli_cat->ExistuniqueCheck($category, $id);
            }
            if ($record->count()) {
                return Response::json(false);
            }
            return Response::json(true);
        }
    }
}
