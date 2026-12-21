<?php
namespace App\Http\Controllers\Carbon_Emission\Masters;
use Illuminate\Support\Carbon;
use App\Models\Carbon_Emission\Masters\Carbon_Subcat_Model;
use App\Models\Carbon_Emission\Masters\Carbon_Category_Master;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Spatie\SimpleExcel\SimpleExcelWriter;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Exception;
use DataTables;
use Response;
class Carbon_SubCategory_Controller extends Controller
{
    private $Carbon_Subcat;
    private $carbon_cat;
    public function __construct()
    {
        $this->Carbon_Subcat = new Carbon_Subcat_Model;
        $this->carbon_cat = new Carbon_Category_Master;
    }
    public function index(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data = $this->Carbon_Subcat->list();
                    $datatables = Datatables::of($data['data'])
                        ->addIndexColumn()
                        ->addColumn('created_date', function ($row) {
                            return Displaydateformat($row->created_at);
                        })
                        ->addColumn('action', function ($row) {
                            $btn = '';
                            if (CheckUserPermission('edit')) {
                                $btn .= '<a href="' . admin_url('carbon/subcat/edit/' . encryptId($row->id)) . '" class=" " title="' . __('common.edit') . '"><i class="fa-solid fa-pen-to-square text-info"></i> ';
                            }
                            if (CheckUserPermission('delete')) {
                                $btn .= '<a href="javascript:void(0);"  data-id="' . encryptId($row->id) .  '" class="recordDelete1" title="' . __('common.delete') . '"><i class="fa-solid fa-trash text-danger" ></i></i></a> ';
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
            $data = array(
                'delete_url' =>  admin_url('carbon/subcat/row_delete')
            );
        }
        return view('carbon_emission.master.subcategory.list', $data);
    }
    public function Sub_Add()
    {
        try {
            $category  = $this->carbon_cat->select('id', 'category')->where('status', '1')->get();
            $data = array(
                'category' => $category,
            );
            return view('carbon_emission.master.subcategory.add', $data);
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function Sub_Store(Request $request)
    {
        try {
            $rules = [
                'cat_id' => 'required',
                'sub_cat' => 'required|array|min:1',
                'sub_cat.*' => 'required',
            ];
            $messages = [
                'cat_id.required' => __('carbon.category_required'),
                'sub_cat.required' => __('carbon.subcategory_required'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $subcategory = $this->Carbon_Subcat->store();
                Session::flash('success', __('common.created_success_msg'));
            } catch (Exception $ex) {
                dd($ex);
                report($ex);
                Session::flash('error', __('common.something_went_wrong'));
            }
            return redirect(admin_url('carbon/subcat/list'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('carbon/subcat/list'));
        }
    }
    public function Sub_Edit(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $category  = $this->carbon_cat->select('id', 'category')->where('status', '1')->get();
            $subcategory  = $this->Carbon_Subcat->select('id', 'subcategory')->where('subcategory_status', '1')
                ->where('fk_cat_id', $id)
                ->get();
            $data = array(
                'category' => $category,
                'subcategory' => $subcategory,
                'selected_cat_id' => $id,
            );
            return view('carbon_emission.master.subcategory.edit', $data);
        } catch (Exception $error) {
            report($error->getMessage());
        }
    }
    public function Sub_Update(Request $request)
    {
        try {
            $rules = [
                'cat_id' => 'required',
                'sub_cat' => 'required|array|min:1',
                'sub_cat.*' => 'required',
            ];
            $messages = [
                'cat_id.required' => __('carbon.category_required'),
                'sub_cat.required' => __('carbon.subcategory_required'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            $this->Carbon_Subcat->updates();
            Session::flash('success', __('common.updated_success_msg'));
            return redirect(admin_url('carbon/subcat/list'));
        } catch (Exception $ex) {
            report($ex);
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('carbon/subcat/list'));
        }
    }
    public function Sub_Delete(Request $request)
    {
        try {
            $id = $request->id;
            $this->Carbon_Subcat->deletee($id);
            return response()->json(['status' => 'success', 'msg' => __('carbon.subcategory_deleted_success')], 200);
        } catch (Exception $ex) {
            dd($ex);
            return response()->json(['status' => 'error', 'msg' => __('common.tryafter')], 406);
        }
    }
    public function SubRow_Delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->Carbon_Subcat->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => __('carbon.subcategory_deleted_success')], 200);
        } catch (Exception $ex) {
            dd($ex);
            return response()->json(['status' => 'error', 'msg' => __('common.tryafter')], 406);
        }
    }
    public function SubuniqueCheck(Request $request)
    {
        if ($request->ajax()) {
            $sub_cat = trim($request->sub_cat);
            $category = decryptId($request->cat_id);
            $id = $request->id ?? null;
            if (!$id) {
                $exists = $this->Carbon_Subcat->where('subcategory', $sub_cat)
                    ->where('fk_cat_id', $category)
                    ->exists();
            } else {
                $exists = $this->Carbon_Subcat->where('subcategory', $sub_cat)
                    ->where('fk_cat_id', $category)
                    ->where('id', '!=', decryptId($id))
                    ->exists();
            }
            return response()->json(!$exists);
        }
    }
    public function Sub_ExportPdf(Request $request)
    {
        try {
            $allData = $this->Carbon_Subcat->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.no_data_found'));
            }
            $header = [
                __("common.sno"),
                __('carbon.category'),
                __('carbon.subcategory'),
                __("common.created_date"),
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => __('carbon.subcategory_details'),
            );
            $mpdf = \App\Services\Pdf\PdfService::make([
                'directionality' => app()->getLocale() == 'ar' ? 'rtl' : 'ltr',
            ]);
            $mpdf->setAutoTopMargin = 'stretch';
            $view = view('carbon_emission.master.subcategory.export_pdf', $data);
            $html = $view->render();
            $mpdf->WriteHTML($html);
            $filename = __('carbon.subcategory_pdf') . ".pdf";
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
        }
    }
    public function Sub_ExportExcel(Request $request)
    {
        try {
            $allData = $this->Carbon_Subcat->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.no_data_found'));
            }
            $header = [
                __("common.sno"),
                __('carbon.category'),
                __('carbon.subcategory'),
                __("common.created_date")
            ];
            $i = 1;
            foreach ($allData as $data) {
                $export = [];
                $export[] =  $i;
                $export[] =  $data->category;
                $export[] =  $data->subcategories;
                $export[] =  Displaydateformat($data->created_at);
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload(__('carbon.subcategory_excel') . '.xlsx')
                ->addHeader($header)
                ->addRows(
                    $exportData
                );
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
        }
    }
}
