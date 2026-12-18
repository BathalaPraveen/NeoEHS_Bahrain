<?php
namespace App\Http\Controllers\Safety_Management;
use App\Models\Safety_Models\Safety_Ppe_Master_Model;
use App\Models\Safety_Models\Safety_Ppe_Subcat_Model;
use App\Models\Safety_Models\Safety_Ppe_Equipment_Model;
use App\Models\Safety_Models\Safety_Ppe_Supplier_Model;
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
class Safety_Ppe_Master_Controller extends Controller
{
    private $category;
    private $subcat;
    private $equipment;
    private $supplier;
    public function __construct()
    {
        $this->category = new Safety_Ppe_Master_Model();
        $this->subcat = new Safety_Ppe_Subcat_Model;
        $this->equipment = new Safety_Ppe_Equipment_Model;
        $this->supplier = new Safety_Ppe_Supplier_Model;
    }
    public function index(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data = $this->category->list();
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
                                $btn .= '<a href="javascript:void(0);" class="recordDelete1" data-id="' . encryptId($row->id) . '" title="' . __('common.delete') . '">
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
                    return response()->json(['status' => 'error', 'msg' => __('common.tryafter')], 406);
                }
            }
        }
          $data = array(
            'delete_url' => admin_url('safety/ppe/cat/delete'),
        );
        return view('safety.category.list_category',$data);
    }
    public function Store(Request $request)
    {
        try {
            $rules = [
                'category' => 'required',
            ];
            $messages = [
                'category' => __('safety_ppe.please_enter_the_category'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $CategoryData = $this->category->store();
                Session::flash('success', __('common.created_success_msg'));
            } catch (Exception $ex) {
                dd($ex);
                report($ex);
                Session::flash('error', __('common.something_went_wrong'));
            }
            return redirect(admin_url('safety/ppe/cat'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('safety/ppe/cat'));
        }
    }
    public function edit($id)
    {
        $cat_id = $id;
        $data = $this->category->where('id', '=', $cat_id)->first();
        if ($data) {
            $encrypted_id = encryptId(value: $data->id);
            return response()->json(['success' => true, 'data' => $data, 'encrypted_id' => $encrypted_id]);
        } else {
            return response()->json(['success' => false, 'message' => __('common.data_not_found')]);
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
                'edit_category.required' => __('safety_ppe.please_enter_category'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            $this->category->updates($id);
            Session::flash('success', __('common.updated_success_msg'));
            return redirect(admin_url('safety/ppe/cat'));
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('safety/ppe/cat'));
        }
    }
    public function Delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->category->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => __('safety_ppe.category_deleted_success')], 200);
        } catch (Exception $ex) {
            dd($ex);
            return response()->json(['status' => 'error', 'msg' => __('common.tryafter')], 406);
        }
    }
    public function exportPdf(Request $request)
    {
        try {
            $allData = $this->category->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __('safety_ppe.category'),
                __("common.created_date"),
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => __('safety_ppe.category_pdf_details_title'),
            );
            $mpdf = \App\Services\Pdf\PdfService::make([
                'directionality' => app()->getLocale() == 'ar' ? 'rtl' : 'ltr',
            ]);
            $mpdf->setAutoTopMargin = 'stretch';
            $view = view('safety.category.export_pdf', $data);
            $html = $view->render();
            $mpdf->WriteHTML($html);
            $filename = __('safety_ppe.category_pdf_filename');
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function ExportExcel(Request $request)
    {
        try {
            $allData = $this->category->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __('safety_ppe.category'),
                __("common.created_date")
            ];
            $i = 1;
            foreach ($allData as $data) {
                $export = [];
                $export[] =  $i;
                $export[] =  $data->category;
                $export[] =  Displaydateformat($data->created_at);
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload(__('safety_ppe.category_excel_filename'))
                ->addHeader($header)
                ->addRows(
                    $exportData
                );
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
        }
    }
    // Sub Category
    public function subcat_list(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $subdata = $this->subcat->list();
                    $datatables = Datatables::of($subdata['data'])
                        ->addIndexColumn()
                        ->addColumn('created_date', function ($row) {
                            return Displaydateformat($row->created_at);
                        })
                        ->addColumn('action', function ($row) {
                            $btn = '';
                            if (CheckUserPermission('edit')) {
                                $btn .= '<a href="' . admin_url('safety/ppe/subcat/edit/' . encryptId($row->id)) . '" class=" " title="' . __('common.edit') . '"><i class="fa-solid fa-pen-to-square text-info"></i> ';
                            }
                            if (CheckUserPermission('delete')) {
                                $btn .= '<a href="javascript:void(0);"  data-id="' . encryptId($row->id) .  '" class="recordDelete1" title="' . __('common.delete') . '"><i class="fa-solid fa-trash text-danger" ></i></i></a> ';
                            }
                            return $btn;
                        })
                        ->rawColumns(['action', 'created_date'])
                        ->setFilteredRecords($subdata['total_records'])
                        ->setTotalRecords($subdata['total_records'])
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
            'delete_url' => admin_url('safety/ppe/subcat/delete'),
        );
        return view('safety.subcategory.list',$data);
    }
    public function sub_exportPdf(Request $request)
    {
        try {
            $allData = $this->subcat->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __('safety_ppe.category'),
                __('safety_ppe.sub_category'),
                __("common.created_date"),
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => __('safety_ppe.subcategory_pdf_details_title'),
            );
            $mpdf = \App\Services\Pdf\PdfService::make([
                'directionality' => app()->getLocale() == 'ar' ? 'rtl' : 'ltr',
            ]);
            $mpdf->setAutoTopMargin = 'stretch';
            $view = view('safety.subcategory.export_pdf', $data);
            $html = $view->render();
            $mpdf->WriteHTML($html);
            $filename = __('safety_ppe.subcategory_pdf_filename');
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
        }
    }
    public function sub_ExportExcel(Request $request)
    {
        try {
            $allData = $this->subcat->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __('safety_ppe.category'),
                __('safety_ppe.sub_category'),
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
            $writer = SimpleExcelWriter::streamDownload(__('safety_ppe.subcategory_excel_filename'))
                ->addHeader($header)
                ->addRows(
                    $exportData
                );
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
        }
    }
    public function Sub_Add()
    {
        try {
            $category  = $this->category->select('id', 'category')->where('category_status', '1')->get();
            $data = array(
                'category' => $category,
            );
            return view('safety.subcategory.add', $data);
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function sub_store(Request $request)
    {
        try {
            $rules = [
                'cat_id'    => 'required',
                'sub_cat'   => 'required|array|min:1',
                'sub_cat.*' => 'required|string|max:255',
            ];
            $messages = [
                'cat_id' => __('safety_ppe.please_enter_the_category'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $subcategory = $this->subcat->store();
                Session::flash('success', __('common.created_success_msg'));
            } catch (Exception $ex) {
                dd($ex);
                report($ex);
                Session::flash('error', __('common.something_went_wrong'));
            }
            return redirect(admin_url('safety/ppe/subcat'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('safety/ppe/subcat'));
        }
    }
    public function sub_delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->subcat->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => __('safety_ppe.subcategory_deleted_success')], 200);
        } catch (Exception $ex) {
            dd($ex);
            return response()->json(['status' => 'error', 'msg' => __('common.tryafter')], 406);
        }
    }
    public function subcat_delete(Request $request)
    {
        try {
            $id = $request->id;
            $this->subcat->deletee($id);
            return response()->json(['status' => 'success', 'msg' => __('safety_ppe.subcategory_deleted_success')], 200);
        } catch (Exception $ex) {
            dd($ex);
            return response()->json(['status' => 'error', 'msg' => __('common.tryafter')], 406);
        }
    }
    public function sub_edit(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $category  = $this->category->select('id', 'category')->where('category_status', '1')->get();
            $subcategory  = $this->subcat->select('id', 'subcategory')->where('subcategory_status', '1')
                ->where('fk_cat_id', $id)
                ->get();
            $data = array(
                'category' => $category,
                'subcategory' => $subcategory,
                'selected_cat_id' => $id,
            );
            return view('safety.subcategory.edit', $data);
        } catch (Exception $error) {
            report($error->getMessage());
        }
    }
    public function sub_update(Request $request)
    {
        try {
            $rules = [
                'cat_id'    => 'required',
                'sub_cat'   => 'required|array|min:1',
                'sub_cat.*' => 'required|string|max:255',
            ];
            $messages = [
                'cat_id.required' => __('safety_ppe.enter_the_category'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            $this->subcat->updates();
            Session::flash('success', __('common.updated_success_msg'));
            return redirect(admin_url('safety/ppe/subcat'));
        } catch (Exception $ex) {
            report($ex);
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('safety/ppe/subcat'));
        }
    }
    // equipments start here
    public function equipment_list(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $equipment = $this->equipment->list();
                    $datatables = Datatables::of($equipment['data'])
                        ->addIndexColumn()
                        ->addColumn('created_date', function ($row) {
                            return Displaydateformat($row->created_at);
                        })
                        ->addColumn('action', function ($row) {
                            $btn = '';
                            if (CheckUserPermission('edit')) {
                                $btn .= '<a href="' . admin_url('safety/ppe/equipment/edit/' . encryptId($row->subcat_id)) . '" class=" " title="' . __('common.edit') . '"><i class="fa-solid fa-pen-to-square text-info"></i> ';
                            }
                            if (CheckUserPermission('delete')) {
                                $btn .= '<a href="javascript:void(0);"  data-id="' . encryptId($row->subcat_id) .  '" class="recordDelete1" title="' . __('common.delete') . '"><i class="fa-solid fa-trash text-danger" ></i></i></a> ';
                            }
                            return $btn;
                        })
                        ->rawColumns(['action', 'created_date'])
                        ->setFilteredRecords($equipment['total_records'])
                        ->setTotalRecords($equipment['total_records'])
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
            'delete_url' => admin_url('safety/ppe/equipment/delete'),
        );
        return view('safety.equipment.list',$data);
    }
    public function equipment_delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->equipment->deleteeqip($id);
            return response()->json(['status' => 'success', 'msg' => __('safety_ppe.equipment_deleted_success')], 200);
        } catch (Exception $ex) {
            dd($ex);
            return response()->json(['status' => 'error', 'msg' => __('common.tryafter')], 406);
        }
    }
   public function equipment_exportPdf(Request $request)
    {
        try {
            $allData = $this->equipment->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __('safety_ppe.category'),
                __('safety_ppe.sub_category'),
                __('safety_ppe.equipments'),
                __("common.created_date"),
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => __('safety_ppe.equipment_pdf_details_title'),
            );
            $mpdf = \App\Services\Pdf\PdfService::make([
                'directionality' => app()->getLocale() == 'ar' ? 'rtl' : 'ltr',
            ]);
            $mpdf->setAutoTopMargin = 'stretch';
            $view = view('safety.equipment.export_pdf', $data);
            $html = $view->render();
            $mpdf->WriteHTML($html);
            $filename = __('safety_ppe.equipment_pdf_filename');
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
        }
    }
     public function  equipment_ExportExcel(Request $request)
    {
        try {
            $allData = $this->equipment->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __('safety_ppe.category'),
                __('safety_ppe.sub_category'),
                __('safety_ppe.equipments'),
                __("common.created_date")
            ];
            $i = 1;
            foreach ($allData as $data) {
                $export = [];
                $export[] =  $i;
                $export[] =  $data->category;
                $export[] =  $data->subcategory;
                $export[] =  $data->equipments;
                $export[] =  Displaydateformat($data->created_at);
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload(__('safety_ppe.equipment_excel_filename'))
                ->addHeader($header)
                ->addRows(
                    $exportData
                );
        } catch (Exception $ex) {
            report($ex);
        }
    }
  public function equipment_Add()
    {
        try {
            $category  = $this->category->select('id', 'category')->where('category_status', '1')->get();
            $data = array(
                'category' => $category,
            );
            return view('safety.equipment.add', $data);
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
        }
    }
    public function getsubcatdata(Request $request)
    {
        $id = decryptId($request->catId);
        $subcategory = $this->subcat
            ->select('id', 'subcategory')
            ->where('subcategory_status', '1')
            ->where('fk_cat_id', $id)
            ->get();
        return response()->json($subcategory);
    }
    public function equipment_store(Request $request)
    {
        try {
            $rules = [
                'cat_id'      => 'required',
                'subcat_id'   => 'required',
                'equipment'   => 'required|array|min:1',
                'equipment.*' => 'required|string|max:255',
            ];
            $messages = [
                'cat_id.required'      => __('safety_ppe.category_required'),
                'subcat_id.required'   => __('safety_ppe.subcategory_required'),
                'equipment.*.required' => __('safety_ppe.equipment_required'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            $files = $request->file('useeafterfix');
            $cat_id = decryptId($request->cat_id);
            $subcat_id = $request->subcat_id;
            $equipmentInputs = $request->equipment;
            $destinationPath = storage_path('app/public/equipment_master');
            if (!File::exists($destinationPath)) {
                File::makeDirectory($destinationPath, 0777, true, true);
            }
            foreach ($equipmentInputs as $index => $equipName) {
                $file = $files[$index] ?? null;
                $fileName = null;
                $filePath = null;
                $fileType = null;
                if ($file) {
                    $fileName = Str::uuid()->toString() . '.' . $file->getClientOriginalExtension();
                    $filePath = 'storage/equipment_master/' . $fileName;
                    $fileType = $file->getMimeType();
                    $file->move($destinationPath, $fileName);
                }
                $this->equipment->store($cat_id,$subcat_id,$equipName,$fileName,$filePath,$fileType);
            }
            Session::flash('success', __('common.created_success_msg'));
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
            Session::flash('error', __('common.something_went_wrong'));
        }
        return redirect(admin_url('safety/ppe/equipment'));
    }
    public function equipment_edit(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $category  = $this->category->select('id', 'category')->where('category_status', '1')->get();
            $subcategory  = $this->subcat->select('id', 'subcategory')->where('subcategory_status', '1')
                ->where('fk_cat_id', $id)
                ->get();
            $equipment  = $this->equipment->select('*')->where('equipment_status', '1')
                ->where('fk_subcat_id', $id)
                ->get();
            $selecetedcat = $equipment[0]->fk_cat_id;
            $selecetedsubcat = $equipment[0]->fk_subcat_id;
            $data = array(
                'category' => $category,
                'subcategory' => $subcategory,
                'selecetedcat' => $selecetedcat,
                'selecetedsubcat' => $selecetedsubcat,
                'equipments' => $equipment
            );
            return view('safety.equipment.edit', $data);
        } catch (Exception $error) {
            report($error->getMessage());
        }
    }
    public function equipment_update(Request $request)
    {
        try {
            $cat_id = decryptId($request->cat_id);
            $subcat_id = $request->subcat_id;
            $equipmentInputs = $request->input('equipment');
            $equipIds = $request->input('equip_id');
            $files = $request->file('useeafterfix');
            $rules = [
                'cat_id' => 'required',
                'subcat_id' => 'required',
            ];
            $messages = [
                'cat_id.required' => __('safety_ppe.enter_the_category'),
                'subcat_id.required' => __('safety_ppe.enter_the_subcategory'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            $destinationPath = storage_path('app/public/equipment_master');
            if (!File::exists($destinationPath)) {
                File::makeDirectory($destinationPath, 0777, true, true);
            }
            foreach ($equipmentInputs as $index => $equipName) {
                $file = $files[$index] ?? null;
                $equipId = $equipIds[$index] ?? null;
                $fileName = null;
                $filePath = null;
                $fileType = null;
                if ($file) {
                    $fileName = Str::uuid()->toString() . '.' . $file->getClientOriginalExtension();
                    $filePath = 'storage/equipment_master/' . $fileName;
                    $fileType = $file->getMimeType();
                    $file->move($destinationPath, $fileName);
                }
                $this->equipment->updates($equipId,$cat_id,$subcat_id,$equipName,$fileName,$filePath,$fileType);
            }
            Session::flash('success', __('common.updated_success_msg'));
            return redirect(admin_url('safety/ppe/equipment'));
        } catch (Exception $ex) {
            report($ex);
            Session::flash('error', __('safety_ppe.something_went_wrong_try_again'));
            return redirect(admin_url('safety/ppe/equipment'));
        }
    }
     public function Uniquecheck(Request $request)
    {
        if ($request->ajax()) {
            $company_name = $request->company_name;
            $id = $request->id;
            if (empty($id)) {
                // Add mode
                $exists = $this->supplier
                    ->where('company_name', $company_name)
                    ->exists();
            } else {
                // Edit mode
                $id = decryptId($id);
                $exists = $this->supplier
                    ->where('company_name', $company_name)
                    ->where('id', '!=', $id)
                    ->exists();
            }
            return response()->json(!$exists);
        }
    }
    public function update_delete(Request $request)
    {
        try {
            $id = $request->id;
            $this->equipment->deletee($id);
            return response()->json(['status' => 'success', 'msg' => __('safety_ppe.equipment_deleted_success')], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => __('common.tryafter')], 406);
        }
    }
    // supplier
    public function supplier_list(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data = $this->supplier->list();
                    $datatables = Datatables::of($data['data'])
                        ->addIndexColumn()
                        ->addColumn('created_date', function ($row) {
                            return Displaydateformat($row->created_at);
                        })
                        ->addColumn('contact_person', function ($row) {
                            return ($row->contact_person ?: '-');
                        })
                        ->addColumn('email_id', function ($row) {
                            return ($row->email_id ?: '-');
                        })
                        ->addColumn('action', function ($row) {
                            $btn = '';
                            if (CheckUserPermission('edit')) {
                                $btn .= '<a href="' . admin_url('safety/ppe/supplier/edit/' . encryptId($row->id)) . '" class=" " title="' . __('common.edit') . '"><i class="fa-solid fa-pen-to-square text-info"></i> ';
                            }
                            if (CheckUserPermission('view')) {
                                $btn .= '<a href="' . admin_url('safety/ppe/supplier/view/' . encryptId($row->id)) . '" class=" " title="' . __('common.view') . '"><i class="fa-solid fa-eye text-info"></i> ';
                            }
                            if (CheckUserPermission('delete')) {
                                $btn .= '<a href="javascript:void(0);"  data-id="' . encryptId($row->id) .  '" class="recordDelete1" title="' . __('common.delete') . '"><i class="fa-solid fa-trash text-danger" ></i></i></a> ';
                            }
                            return $btn;
                        })
                        ->rawColumns(['action', 'created_date','contact_person','email_id'])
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
            'delete_url' => admin_url('safety/ppe/supplier/delete'),
        );
        return view('safety.supplier.list',$data);
    }
     public function supplier_Add()
    {
        try {
            return view('safety.supplier.add');
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function supplier_store(Request $request)
    {
        try {
            $rules = [
                'company_name' => 'required', //Supplier
            ];
            $messages = [
                'company_name' => __('safety_ppe.please_enter_supplier_company_name'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $this->supplier->store();
                Session::flash('success', __('common.created_success_msg'));
            } catch (Exception $ex) {
                dd($ex);
                report($ex);
                Session::flash('error', __('common.something_went_wrong'));
            }
            return redirect(admin_url('safety/ppe/supplier'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('safety/ppe/supplier'));
        }
    }
    public function supplier_edit(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $supplier  = $this->supplier->select('*')->where('supplier_status', '1')
                ->where('id', $id)
                ->first();
            $data = array(
                'supplier' => $supplier,
            );
            return view('safety.supplier.edit', $data);
        } catch (Exception $error) {
            report($error->getMessage());
        }
    }
    public function supplier_update(Request $request)
    {
        try {
            $id = $request->id;
            $rules = [
                'company_name' => 'required',
            ];
            $messages = [
                'company_name.required' => __('safety_ppe.enter_supplier_company_name'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            $this->supplier->updates($id);
            Session::flash('success', __('common.updated_success_msg'));
            return redirect(admin_url('safety/ppe/supplier'));
        } catch (Exception $ex) {
            report($ex);
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('safety/ppe/supplier'));
        }
    }
  public function supplier_delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->supplier->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => __('safety_ppe.supplier_deleted_success')], 200);
        } catch (Exception $ex) {
            dd($ex);
            return response()->json(['status' => 'error', 'msg' => __('common.tryafter')], 406);
        }
    }
    public function supplier_exportPdf(Request $request)
    {
        try {
            $allData = $this->supplier->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __('safety_ppe.supplier_id'),
                __('safety_ppe.supplier_company_name'),
                __('safety_ppe.contact_person'),
                __('safety_ppe.email_id'),
                __('common.created_date')
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => __('safety_ppe.supplier_pdf_details_title'),
            );
            $mpdf = \App\Services\Pdf\PdfService::make([
                'directionality' => app()->getLocale() == 'ar' ? 'rtl' : 'ltr',
            ]);
            $mpdf->setAutoTopMargin = 'stretch';
            $view = view('safety.supplier.export_pdf', $data);
            $html = $view->render();
            $mpdf->WriteHTML($html);
            $filename = __('safety_ppe.supplier_pdf_filename');
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function  supplier_ExportExcel(Request $request)
    {
        try {
            $allData = $this->supplier->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __('safety_ppe.supplier_id'),
                __('safety_ppe.supplier_company_name'),
                __('safety_ppe.contact_person'),
                __('safety_ppe.email_id'),
                __('common.created_date')
            ];
            $i = 1;
            foreach ($allData as $data) {
                $export = [];
                $export[] =  $i;
                $export[] = $data->supplier_un_id;
                $export[] = $data->company_name;
                $export[] = $data->contact_person ?? '-';
                $export[] = $data->email_id ?? '-';
                $export[] =  Displaydateformat($data->created_at);
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload(__('safety_ppe.supplier_excel_filename'))
                ->addHeader($header)
                ->addRows(
                    $exportData
                );
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function supplier_view(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $listSupplierdata = $this->supplier->view($id);
            $data = array(
                'listSupplierdata' => $listSupplierdata,
            );
            return view('safety.supplier.view', $data);
        } catch (Exception $error) {
            dd($error);
            report($error->getMessage());
        }
    }
     public function CatUniquecheck(Request $request)
    {
        if ($request->ajax()) {
            $category = $request->category;
            $id = $request->id;
            if ($id == '') {
                $record = $this->category->uniqueCheck($category);
            } else {
                $id = decryptId($id);
                $record = $this->category->ExistuniqueCheck($category, $id);
            }
            if ($record->count()) {
                return Response::json(false);
            }
            return Response::json(true);
        }
    }
    public function SubuniqueCheck(Request $request)
    {
        if ($request->ajax()) {
            $sub_cat = trim($request->sub_cat);
            $category = decryptId($request->cat_id);
            $id = $request->id ?? null;
            if (!$id) {
                $exists = $this->subcat->where('subcategory', $sub_cat)
                    ->where('fk_cat_id', $category)
                    ->exists();
            } else {
                $exists = $this->subcat->where('subcategory', $sub_cat)
                    ->where('fk_cat_id', $category)
                    ->where('id', '!=', decryptId($id))
                    ->exists();
            }
            // dd($exists);
            return response()->json(!$exists);
        }
    }
    public function EquipuniqueCheck(Request $request)
    {
        if ($request->ajax()) {
            $equipment = trim($request->equipment);
            $catId = decryptId($request->cat_id);
            $subcatId = decryptId($request->subcat_id);
            $id = $request->id ?? null;
            $query = $this->equipment
                ->where('equipment', $equipment)
                ->where('fk_cat_id', $catId)
                ->where('fk_subcat_id', $subcatId);
            if ($id) {
                $query->where('id', '!=', $id);
            }
            return response()->json(!$query->exists());
        }
    }
}