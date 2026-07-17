<?php
namespace App\Http\Controllers\Waste_Management;
use App\Models\Waste_Management\Sub_Category_Master_Model;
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
class Waste_SubCategory extends Controller
{
    private $waste_subcategory;
    private $waste_category;
    public function __construct()
    {
        $this->waste_subcategory = new Sub_Category_Master_Model();
        $this->waste_category = new Main_Category_Master_Model();
    }
    public function index(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data =  $this->waste_subcategory->list();
                    $datatables = Datatables::of($data['data'])
                        ->addIndexColumn()
                        ->addColumn('created_at', function ($row) {
                            return Displaydateformat($row->created_at);
                        })
                        ->addColumn('action', function ($row) {
                            $btn = '';
                            $btn .= '<a href="' . admin_url('waste_subcategory/edit/' . encryptId($row->was_cat_id)) . '" class=" " title="' . __('common.edit') . '"><i class="fa-solid fa-pen-to-square text-info"></i> ';
                            $btn .= '<a href="javascript:void(0);" class="recordDelete1" data-id="' . encryptId($row->was_cat_id) . '"  title="' . __('common.delete') . '">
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
            'delete_url' => admin_url('waste_subcategory/delete'),
        );
        return view('waste_management.waste_subcategory.list',$data);
    }
    public function Add(Request $request)
    {
        try {
            $categoryList  = $this->waste_category->select('was_main_cat_id', 'was_main_cat_name')->where('was_main_cat_status', '1')->get();
            $data = array(
                'mainCategories'=> $categoryList
            );
            return view('waste_management.waste_subcategory.add', $data);
        } catch (Exception $ex) {
            dd($ex->getMessage());
        }
    }
    public function Edit(Request $request)
    {
        try {
            $id = decryptId($request->was_sub_cat_id);
            $query = $this->waste_subcategory
            ->select('was_sub_cat_id', 'was_sub_cat_name')
            ->where('was_sub_cat_status', '1');
            if ($id) {
            $query->where('was_cat_id', $id);
            }
            $waste_subcategory = $query->get();
            $categoryList  = $this->waste_category->select('was_main_cat_id', 'was_main_cat_name')->where('was_main_cat_status', '1')->get();
            $data = array(
                'was_cat_id'=>$id,
                'waste_subcategory'=>$waste_subcategory,
                'mainCategories'=> $categoryList
            );
            return view('waste_management.waste_subcategory.edit', $data);
        } catch (Exception $error) {
            report($error->getMessage());
        }
    }
    public function Store(Request $request)
    {
        try {
            $rules = [
                'main_category_id' => 'required',
                'sub_categories' => 'required',
            ];
            $messages = [
                'main_category_id.required' => __('waste_management.please_enter_waste_category_name'),
                'sub_categories.required' => __('waste_management.please_enter_waste_subcategory_name'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $designation = $this->waste_subcategory->store();
                Session::flash('success', __('common.created_success_msg'));
            } catch (Exception $ex) {
                dd($ex);
                report($ex);
                Session::flash('error', __('common.message_error'));
            }
            return redirect(admin_url('waste_subcategory/list'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', __('common.message_error'));
            return redirect(admin_url('waste_subcategory/list'));
        }
    }
    public function update(Request $request)
    {
        try {
            $id = decryptId($request->was_sub_cat_id);
            $rules = [
                'main_category_id' => 'required',
                'sub_categories' => 'required',
            ];
            $messages = [
                'main_category_id.required' => __('waste_management.please_enter_waste_category_name'),
                'sub_categories.required' => __('waste_management.please_enter_waste_subcategory_name'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            $this->waste_subcategory->updates($id);
            Session::flash('success', __('common.updated_success_msg'));
            return redirect(admin_url('waste_subcategory/list'));
        } catch (Exception $ex) {
            report($ex);
            Session::flash('error', __('common.message_error'));
            return redirect(admin_url('waste_subcategory/list'));
        }
    }
    public function Delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->waste_subcategory->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => __('waste_management.subcategory_deleted_success')], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => __('common.tryafter')], 406);
        }
    }
    public function Delete_sub(Request $request)
    {
        try {
            $id = $request->id;
            $this->waste_subcategory->deleterecordsub($id);
            return response()->json(['status' => 'success', 'msg' => __('waste_management.subcategory_deleted_success')], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => __('common.tryafter')], 406);
        }
    }
    public function exportPdf(Request $request)
    {
        try {
            $allData = $this->waste_subcategory->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __('waste_management.waste_category_col'),
                __('waste_management.waste_subcategory_col'),
                __("common.created_date"),
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => __('waste_management.waste_subcategory_pdf_details_title'),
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
            $view = view('waste_management.waste_subcategory.pdf', $data);
            $html = $view->render();
            $mpdf->WriteHTML($html);
            $filename = __('waste_management.waste_subcategory_pdf_filename');
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function ExportExcel(Request $request)
    {
        try {
            $allData = $this->waste_subcategory->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __('waste_management.waste_category_col'),
                __('waste_management.waste_subcategory_col'),
                __("common.created_date"),
            ];
            $i = 1;
            foreach ($allData as $data) {
                $export = [];
                $export[] =  $i;
                $export[] =  $data->was_main_cat_name;
                $export[] =  $data->subcategories;
                $export[] =  Displaydateformat($data->created_at);
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload(__('waste_management.waste_subcategory_excel_filename'))
                ->addHeader($header)
                ->addRows(
                    $exportData
                );
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function SubCategoryUniqueCheck(Request $request)
    {
        if ($request->ajax()) {
            $name = trim($request->name);
            $mainCategoryId = decryptId($request->main_category_id);
            $id = $request->id ?? null;
            $query = $this->waste_subcategory
                ->whereRaw('LOWER(was_sub_cat_name) = ?', [strtolower($name)])
                ->where('was_cat_id', $mainCategoryId);
            if ($id) {
                $query->where('was_sub_cat_id', '!=', $id);
            }
            return response()->json(!$query->exists());
        }
    }
}
