<?php
namespace App\Http\Controllers\Waste_Management;
use App\Models\Waste_Management\Sub_Category_Master_Model;
use App\Models\Waste_Management\Main_Category_Master_Model;
use App\Models\Waste_Management\Waste_Type_Master_Model;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Spatie\SimpleExcel\SimpleExcelWriter;
use Illuminate\Support\Facades\Auth;
use Session;
use Exception;
use DataTables;
use Response;
class Waste_Wastetype extends Controller
{
    private $waste_subcategory;
    private $waste_category;
    private $waste_wastetype;
    public function __construct()
    {
        $this->waste_subcategory = new Sub_Category_Master_Model();
        $this->waste_category = new Main_Category_Master_Model();
        $this->waste_wastetype = new Waste_Type_Master_Model();
    }
    public function index(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data =  $this->waste_wastetype->list();
// dd( $data);
                    $datatables = Datatables::of($data['data'])
                        ->addIndexColumn()
                        ->addColumn('created_at', function ($row) {
                            return Displaydateformat($row->created_at);
                        })
                        ->addColumn('action', function ($row) {
                            $btn = '';
                         $btn .= '<a href="' . admin_url('waste_was_type/edit/' . encryptId($row->was_waste_type_category) . '/' . encryptId($row->was_waste_type_subcategory)) . '" class="" title="' . __('common.edit') . '"><i class="fa-solid fa-pen-to-square text-info"></i></a>';
                          $btn .= '<a href="javascript:void(0);" class="recordDelete1"
                                    data-category ="' . encryptId($row->was_waste_type_category) . '"
                                    data-subcategory ="' . encryptId($row->was_waste_type_subcategory) . '"
                                    title="' . __('common.delete') . '">
                                        <i class="fa-solid fa-trash text-danger"></i>
                                    </a>';
                            return $btn;
                        })
                        ->rawColumns(['action', 'created_date'])
                        ->setFilteredRecords($data['total_records'])
                        ->setTotalRecords($data['total_records'])
                        ->skipPaging()
                        ->make(true);
                        // dd($datatables);
                    return $datatables;
                } catch (Exception $ex) {
                    dd($ex);
                    return response()->json(['status' => 'error', 'msg' => __('common.tryafter')], 406);
                }
            }
        }
        $data = array(
            'delete_url' => admin_url('waste_was_type/delete'),
        );
        return view('waste_management.waste_wastype.list',$data);
    }
    public function Add(Request $request)
    {
        try {
            $categoryList  = $this->waste_category->select('was_main_cat_id', 'was_main_cat_name')->where('was_main_cat_status', '1')->get();
            $data = array(
                'mainCategories'=> $categoryList
            );
            return view('waste_management.waste_wastype.add', $data);
        } catch (Exception $ex) {
            dd($ex->getMessage());
        }
    }
    public function get_dropdown(Request $request)
    {
        $id=$request->id;
        try {
            $decryptedId = decryptId($id);
            $subcategories =  $this->waste_subcategory ->select('was_sub_cat_name','was_sub_cat_id')
                ->where('was_cat_id', $decryptedId)
                ->where('trash', 'NO')
                ->get();
            return response()->json($subcategories);
        } catch (\Exception $e) {
            return response()->json([], 500);
        }
    }
    public function Edit(Request $request, $mainCatId, $subCatId)
    {
        try {
            $decryptedMainCatId = decryptId($mainCatId);
            $decryptedSubCatId = decryptId($subCatId);
            $query = $this->waste_wastetype
            ->select('was_waste_type_id','was_waste_type_subcategory','was_waste_type_name')
            ->where('trash', 'NO');
            if ($decryptedMainCatId) {
            $query->where('was_waste_type_category', $decryptedMainCatId);
            }
            if($decryptedSubCatId){
            $query->where('was_waste_type_subcategory', $decryptedSubCatId);
            }
            $waste_subcategorys = $query->get()->toArray();
            $categoryList  = $this->waste_category->select('was_main_cat_id', 'was_main_cat_name')->where('was_main_cat_status', '1')->get();
            $waste_subcategory=$waste_subcategorys[0]['was_waste_type_subcategory'];
            $data = array(
                'was_cat_id'=>$decryptedMainCatId,
                'waste_subcategory'=>$waste_subcategory,
                'waste_subcategorys'=>$waste_subcategorys,
                'mainCategories'=> $categoryList
            );
            return view('waste_management.waste_wastype.edit', $data);
        } catch (Exception $error) {
            report($error->getMessage());
        }
    }
    public function Store(Request $request)
    {
        try {
            $rules = [
                'main_category_id' => 'required',
                'sub_category_id' => 'required',
            ];
            $messages = [
                'main_category_id.required' => __('waste_management.please_enter_waste_category_name'),
                'sub_category_id.required' => __('waste_management.please_enter_waste_subcategory_name'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $designation = $this->waste_wastetype->store();
                Session::flash('success', __('common.created_success_msg'));
            } catch (Exception $ex) {
                dd($ex);
                report($ex);
                Session::flash('error', __('common.message_error'));
            }
            return redirect(admin_url('waste_was_type/list'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', __('common.message_error'));
            return redirect(admin_url('waste_was_type/list'));
        }
    }
    public function update(Request $request)
    {
        try {
            $id = decryptId($request->was_sub_cat_id);
            $rules = [
                'main_category_id' => 'required',
                'sub_category_id' => 'required',
            ];
            $messages = [
                'main_category_id.required' => __('waste_management.please_enter_waste_category_name'),
                'sub_category_id.required' => __('waste_management.please_enter_waste_subcategory_name'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            $this->waste_wastetype->updates($id);
            Session::flash('success', __('common.updated_success_msg'));
            return redirect(admin_url('waste_was_type/list'));
        } catch (Exception $ex) {
            report($ex);
            Session::flash('error', __('common.message_error'));
            return redirect(admin_url('waste_was_type/list'));
        }
    }
    public function Delete(Request $request)
    {
        try {
            $category_id = decryptId($request->category);
            $subcategory_id = decryptId($request->subcategory);
            $this->waste_wastetype->deleterecord($category_id,$subcategory_id);
            return response()->json(['status' => 'success', 'msg' => __('waste_management.waste_type_deleted_success_toast')], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => __('common.tryafter')], 406);
        }
    }
    public function exportPdf(Request $request)
    {
        try {
            $allData = $this->waste_wastetype->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __('waste_management.waste_category_col'),
                __('waste_management.waste_subcategory_col'),
                 __('waste_management.waste_type_name_col'),
                __("common.created_date"),
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => __('waste_management.waste_type_pdf_details_title'),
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
            $view = view('waste_management.waste_wastype.pdf', $data);
            $html = $view->render();
            $mpdf->WriteHTML($html);
            $filename = __('waste_management.waste_type_pdf_filename');
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function ExportExcel(Request $request)
    {
        try {
            $allData = $this->waste_wastetype->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __('waste_management.waste_category_col'),
                __('waste_management.waste_subcategory_col'),
                 __('waste_management.waste_type_name_col'),
                __("common.created_date"),
            ];
            $i = 1;
            foreach ($allData as $data) {
                $export = [];
                $export[] =  $i;
                $export[] =  $data->was_main_cat_name;
                $export[] =  $data->was_sub_cat_name;
                $export[] =  $data->was_waste_type_name;
                $export[] =  Displaydateformat($data->created_at);
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload(__('waste_management.waste_type_excel_filename'))
                ->addHeader($header)
                ->addRows(
                    $exportData
                );
        } catch (Exception $ex) {
            report($ex);
        }
    }
public function delete_wastetyp(Request $request)
    {
        try {
            $id = $request->id;
            $this->waste_wastetype->deleterecordtype($id);
            return response()->json(['status' => 'success', 'msg' => __('waste_management.waste_type_deleted_success_toast')], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => __('common.tryafter')], 406);
        }
    }
}
