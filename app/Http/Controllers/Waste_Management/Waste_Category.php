<?php
namespace App\Http\Controllers\Waste_Management;
use App\Models\Waste_Management\Main_Category_Master_Model;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Spatie\SimpleExcel\SimpleExcelWriter;
use Illuminate\Support\Facades\Auth;
use Session;
use Exception;
use DataTables;
use Response;
class Waste_Category extends Controller
{
    private $waste_category;
    public function __construct()
    {
        $this->waste_category = new Main_Category_Master_Model();
    }
    public function index(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data =  $this->waste_category->list();
                    $datatables = Datatables::of($data['data'])
                        ->addIndexColumn()
                        ->addColumn('created_at', function ($row) {
                            return Displaydateformat($row->created_at);
                        })
                        ->addColumn('action', function ($row) {
                            $btn = '';
                            $btn .= '<a href="#" class="edit-btn" data-id="' . $row->was_main_cat_id . '" data-bs-toggle="modal" data-bs-target="#editModal">
                                        <i class="fa-solid fa-pen-to-square text-info"></i>
                                    </a>';
                            $btn .= '<a href="javascript:void(0);" class="recordDelete1" data-id="' . encryptId($row->was_main_cat_id) . '" data-login_id="' . encryptId($row->login_id) . '" title="' . __('common.delete') . '">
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
                    return response()->json(['status' => 'error', 'msg' => __('common.tryafter')], 406);
                }
            }
        }
        $data = array(
            'delete_url' => admin_url('waste_category/delete'),
        );
        return view('waste_management.waste_category.list',$data);
    }
    public function Store(Request $request)
    {
        try {
            $rules = [
                'was_main_cat_name' => 'required',
            ];
            $messages = [
                'was_main_cat_name.required' => __('waste_management.please_enter_waste_category_name'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $designation = $this->waste_category->store();
                Session::flash('success', __('common.created_success_msg'));
            } catch (Exception $ex) {
                dd($ex);
                report($ex);
                Session::flash('error', __('common.message_error'));
            }
            return redirect(admin_url('waste_category/list'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', __('common.message_error'));
            return redirect(admin_url('waste_category/list'));
        }
    }
    public function edit($id)
    {
        $was_main_cat_id = $id;
        $data = $this->waste_category->where('was_main_cat_id', '=', $was_main_cat_id)->first();
        if ($data) {
            $encrypted_id = encryptId($data->was_main_cat_id);
            return response()->json(['success' => true, 'data' => $data, 'encrypted_id' => $encrypted_id]);
        } else {
            return response()->json(['success' => false, 'message' => __('common.data_not_found')]);
        }
    }
    public function update(Request $request)
    {
        try {
            $id = decryptId($request->was_main_cat_id);
            $rules = [
                'was_main_cat_name' => 'required',
            ];
            $messages = [
                'was_main_cat_name.required' => __('waste_management.please_enter_category_name'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            $this->waste_category->updates($id);
            Session::flash('success', __('common.updated_success_msg'));
            return redirect(admin_url('waste_category/list'));
        } catch (Exception $ex) {
            report($ex);
            Session::flash('error', __('common.message_error'));
            return redirect(admin_url('waste_managementwaste_category/list'));
        }
    }
    public function Delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->waste_category->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => __('waste_management.category_deleted_success')], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => __('common.tryafter')], 406);
        }
    }
    public function exportPdf(Request $request)
    {
        try {
            $allData = $this->waste_category->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __('waste_management.waste_category_id_col'),
                __('waste_management.waste_category_col'),
                __("common.created_date"),
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => __('waste_management.waste_category_pdf_details_title'),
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
            $view = view('waste_management.waste_category.pdf', $data);
            $html = $view->render();
            $mpdf->WriteHTML($html);
            $filename = __('waste_management.waste_category_pdf_filename');
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function ExportExcel(Request $request)
    {
        try {
            $allData = $this->waste_category->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __('waste_management.waste_category_id_col'),
                __('waste_management.waste_category_col'),
                __("common.created_date"),
            ];
            $i = 1;
            foreach ($allData as $data) {
                $export = [];
                $export[] =  $i;
                $export[] =  $data->was_main_un_id;
                $export[] =  $data->was_main_cat_name;
                $export[] =  Displaydateformat($data->created_at);
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload(__('waste_management.waste_category_excel_filename'))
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
            $name = $request->was_main_cat_name;
            $id = $request->id;
            if (empty($id)) {
                $exists = $this->waste_category
                    ->where('was_main_cat_name', $name)
                    ->exists();
            } else {
                $id = decryptId($id);
                $exists = $this->waste_category
                    ->where('was_main_cat_name', $name)
                    ->where('was_main_cat_id', '!=', $id)
                    ->exists();
            }
            return response()->json(!$exists);
        }
    }
}
