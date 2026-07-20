<?php
namespace App\Http\Controllers\Safety_Management;
use Illuminate\Support\Facades\Session;
use DateTime;
use Response;
use DataTables;
use App\Models\Admin\Master\Unit;
use App\Models\Admin\Master\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Models\Admin\Master\Location;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Spatie\SimpleExcel\SimpleExcelWriter;
use App\Models\Admin\Master\Department;
use App\Models\Safety_Models\Safety_Ppe_Master_Model;
use App\Models\Safety_Models\Safety_Ppe_Stock_Model;
use App\Models\Safety_Models\Safety_Ppe_Subcat_Model;
use App\Models\Safety_Models\Safety_Ppe_Supplier_Model;
use App\Models\Safety_Models\Safety_Ppe_Equipment_Model;
use App\Models\Safety_Models\Safety_Ppe_Eq_Details_Model;
use Illuminate\Support\Facades\DB;
use Exception;
class Safety_Ppe_Main_Controller extends Controller
{
    private $stock;
    private $location;
    private $unit;
    private $department;
    private $supplier;
    private $category;
    private $subcategory;
    private $equipment;
    private $equip_details;
    private $company;
    public function __construct()
    {
        $this->stock = new Safety_Ppe_Stock_Model();
        $this->unit = new Unit();
        $this->company = new Company();
        $this->location = new Location();
        $this->department = new Department();
        $this->supplier = new Safety_Ppe_Supplier_Model();
        $this->category = new Safety_Ppe_Master_Model();
        $this->subcategory = new Safety_Ppe_Subcat_Model();
        $this->equipment = new Safety_Ppe_Equipment_Model();
        $this->equip_details = new Safety_Ppe_Eq_Details_Model();
    }
    public function stock_list(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data = $this->supplier->stock_list();
                    $datatables = Datatables::of($data['data'])
                        ->addIndexColumn()
                        ->addColumn('created_date', function ($row) {
                            return Displaydateformat($row->created_at);
                        })
                        ->addColumn('action', function ($row) {
                            $btn = '';
                            if (CheckUserPermission('edit')) {
                                $btn .= '<a href="' . admin_url('safety/ppe/stock/edit/' . encryptId($row->stock_id)) . '" class=" " title="' . __('common.edit') . '"><i class="fa-solid fa-pen-to-square text-info"></i> ';
                            }
                            if (CheckUserPermission('view')) {
                                $btn .= ' <a href="' . admin_url('safety/ppe/stock/view/' . encryptId($row->stock_id)) . '" class="" title="' . __('common.view') . '">
                                <i class="fa-solid fa-eye"></i>
                                </a>';
                            }
                            if (CheckUserPermission('delete')) {
                                $btn .= '<a href="javascript:void(0);"  data-id="' . encryptId($row->stock_id) .  '" class="recordDelete1" title="' . __('common.delete') . '"><i class="fa-solid fa-trash text-danger" ></i></i></a> ';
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
            $companyList  = $this->company->select('id', 'company_name')->where('status', '1')->get();
            $locationList  = $this->location->select('id', 'location_name')->where('status', '1')->get();
            $unitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
            $supplier = $this->supplier->select('id', 'company_name')->where('supplier_status', '1')->get();
            $data = array(
                'companyList' => $companyList,
                'locationList' => $locationList,
                'unitList' => $unitList,
                'company' => $request->get('company'),
                'unit' => $request->get('unit'),
                'location' => $request->get('location'),
                'department' => $request->get('department'),
                'start_date' => $request->get('start_date'),
                'end_date' => $request->get('end_date'),
                'month' => $request->get('month'),
                'supplier' => $supplier,
                'delete_url' => admin_url('safety/ppe/stock/delete'),
            );
        }
        return view('safety.stock.list', $data);
    }
      public function stock_add()
        {
        try {
            $companyList  = $this->company->select('id', 'company_name')->where('status', '1')->get();
            $locationList = $this->location->select('id', 'location_name')->where('status', '1')->get();
            $unitList = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
            $department = $this->department->select('id', 'department_name')->where('status', '1')->get();
            $supplier = $this->supplier->select('id', 'company_name')->where('supplier_status', '1')->get();
            $category = $this->category->select('id', 'category')->where('category_status', '1')->get();
            $equipment = $this->equipment->select('id', 'equipment')->where('equipment_status', '1')->get();
            $currentDateTime = Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');
            $stockuniq = getsequence('stock');
            $user_id = Auth::id();
            $user = Auth::user();
            $username = getUserRoleName($user_id);
            $Designation = getUserdesignation($user_id);
            $data = array(
                'companyList' => $companyList,
                'locationList' => $locationList,
                'unitList' => $unitList,
                'username' => $username,
                'user_id' => $user_id,
                'user' => $user,
                'currentDateTime' => $currentDateTime,
                'department' => $department,
                'Designation' => $Designation,
                'stockuniq' => $stockuniq,
                'supplier' => $supplier,
                'category' => $category,
                'equipment' => $equipment,
            );
            return view('safety.stock.add', $data);
        } catch (Exception $ex) {
            report($ex);
            dd($ex);
        }
    }
  public function getsubcatdata(Request $request)
    {
        $id = $request->catId;
        $subcategory = $this->subcategory
            ->select('id', 'subcategory')
            ->where('subcategory_status', '1')
            ->where('fk_cat_id', $id)
            ->get();
        return response()->json($subcategory);
    }
    public function getequipdata(Request $request)
    {
        $id = $request->subcatId;
        $equipment = $this->equipment
            ->select('id', 'equipment')
            ->where('equipment_status', '1')
            ->where('fk_subcat_id', $id)
            ->get();
        return response()->json($equipment);
    }
   public function stock_store(Request $request)
    {
        try {
            $rules = [
                'cont_company' => 'required',
                'cont_unit' => 'required',
                'cont_location' => 'required',
                'cont_dept' => 'required',
                'supplier' => 'required',
                'equipment.*' => 'required',
                'category.*' => 'required',
                'subcategory.*' => 'required',
                'quantity.*' => 'required',
                'purchase_date.*' => 'required|date',
                'expiry_date.*' => 'required|date'
            ];
            $messages = [
                'cont_company.required' => __('safety_ppe.company_name_required'),
                'cont_location.required' => __('safety_ppe.location_name_required'),
                'cont_unit.required' => __('safety_ppe.unit_name_required'),
                'cont_dept.required' => __('safety_ppe.department_name_required'),
                'supplier' => __('safety_ppe.supplier_required'),
                'equipment.*.required' => __('safety_ppe.equipment_required'),
                'category.*.required' => __('safety_ppe.category_required'),
                'subcategory.*.required' => __('safety_ppe.subcategory_required'),
                'quantity.*.required' => __('safety_ppe.quantity_required'),
                'purchase_date.*.required' => __('safety_ppe.purchase_date_required'),
                'expiry_date.*.required' => __('safety_ppe.expiry_date_required'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $storedata = $this->stock->store();
                $stock_id = $storedata->id;
                $eq_storedata = $this->equip_details->store($stock_id);
                Session::flash('success', __('common.created_success_msg'));
            } catch (Exception $ex) {
                dd($ex);
                report($ex);
                Session::flash('error', __('common.something_went_wrong'));
            }
            return redirect(admin_url('safety/ppe/stock'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('safety/ppe/stock'));
        }
    }
       public function stock_edit(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $stockData = $this->stock->find($id);
            $equipDetails = $this->equip_details->where('equipment_status', '1')
                ->where('fk_stock_id', $id)
                ->get();
            $selectedcompany = $stockData->company;
            $selectedplant = $stockData->plant;
            $selectedlocation = $stockData->location;
            $selecteddepartment = $stockData->department;
            $selectedSupplier = $stockData->fk_supplier_id;
            $stockautoid = $stockData->id;
            $companyList = $this->company->select('id', 'company_name')->where('status', '1')->get();
            $locationList = $this->location->select('id', 'location_name')->where('status', '1')->get();
            $unitList = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
            $department = $this->department->select('id', 'department_name')->where('status', '1')->get();
            $supplier = $this->supplier->select('id', 'company_name')->where('supplier_status', '1')->get();
            $category = $this->category->select('id', 'category')->where('category_status', '1')->get();
            $subcategory = $this->subcategory->select('id', 'subcategory')->where('subcategory_status', '1')->get();
            $equipment = $this->equipment->select('id', 'equipment')->where('equipment_status', '1')->get();
            $user_id = Auth::id();
            $user = Auth::user();
            $username = getUserRoleName($user_id);
            $currentDateTime = Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');
            $data = [
                'companyList' => $companyList,
                'locations' => $locationList,
                'unitList' => $unitList,
                'department' => $department,
                'username' => $username,
                'user_id' => $user_id,
                'user' => $user,
                'currentDateTime' => $currentDateTime,
                'stockData' => $stockData,
                'equipDetails' => $equipDetails,
                'category' => $category,
                'subcategory' => $subcategory,
                'equipment' => $equipment,
                'selectedcompany' => $selectedcompany,
                'selectedplant' => $selectedplant,
                'selectedlocation' => $selectedlocation,
                'selecteddepartment' => $selecteddepartment,
                'supplier' => $supplier,
                'selectedSupplier' => $selectedSupplier,
                'stockautoid' => $stockautoid,
            ];
            return view('safety.stock.edit', $data);
        } catch (Exception $error) {
            dd($error);
            report($error->getMessage());
        }
    }
    public function stock_update(Request $request)
    {
        try {
            $supplier_id = $request->supplier_id;
            $stock_id = $request->stock_id;
            $categoryList = $request->input('category');
            $subcategoryList = $request->input('subcategory');
            $equipmentList = $request->input('equipment');
            $quantityList = $request->input('quantity');
            $purchaseDates = $request->input('purchase_date');
            $expiryDates = $request->input('expiry_date');
            $eqDetailIds = $request->input('eq_detail_id');
            foreach ($categoryList as $index => $cat) {
                $subcategory = $subcategoryList[$index] ?? 0;
                $equipment = $equipmentList[$index] ?? 0;
                $quantity = $quantityList[$index] ?? 0;
                $purchase_date_raw = $purchaseDates[$index] ?? null;
                $expiry_date_raw = $expiryDates[$index] ?? null;
                $eq_detail_id = $eqDetailIds[$index] ?? null;
                $purchase_date = $purchase_date_raw ? DBdateformat($purchase_date_raw) : null;
                $expiry_date = $expiry_date_raw ? DBdateformat($expiry_date_raw) : null;
                $this->equip_details->updates(
                    $eq_detail_id,
                    $cat,
                    $subcategory,
                    $equipment,
                    $quantity,
                    $purchase_date,
                    $expiry_date,
                    $stock_id,
                    $supplier_id
                );
            }
            Session::flash('success', __('common.updated_success_msg'));
            return redirect(admin_url('safety/ppe/stock'));
        } catch (Exception $ex) {
            report($ex);
            dd($ex);
            Session::flash('error', __('safety_ppe.something_went_wrong_try_again'));
            return redirect(admin_url('safety/ppe/stock'));
        }
    }
  public function update_delete(Request $request)
    {
        try {
            $id = $request->id;
            $this->equip_details->deletee($id);
            return response()->json(['status' => 'success', 'msg' => __('safety_ppe.equipment_deleted_success')], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => __('common.tryafter')], 406);
        }
    }
    public function view_stock(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $stockData = $this->stock->find($id);
            $equipDetails = $this->equip_details->where('equipment_status', '1')
                ->where('fk_stock_id', $id)
                ->get();
            $selectedcompany = $stockData->company;
            $selectedplant = $stockData->plant;
            $selectedlocation = $stockData->location;
            $selecteddepartment = $stockData->department;
            $selectedSupplier = $stockData->fk_supplier_id;
            $stockautoid = $stockData->id;
            $department = $this->department->select('id', 'department_name')->where('status', '1')->get();
            $supplier = $this->supplier->select('id', 'company_name')->where('supplier_status', '1')->get();
            $category = $this->category->select('id', 'category')->where('category_status', '1')->get();
            $subcategory = $this->subcategory->select('id', 'subcategory')->where('subcategory_status', '1')->get();
            $equipment = $this->equipment->select('id', 'equipment')->where('equipment_status', '1')->get();
            $data = [
                'stockData' => $stockData,
                'equipDetails' => $equipDetails,
                'category' => $category,
                'subcategory' => $subcategory,
                'equipment' => $equipment,
                'selectedcompany' => $selectedcompany,
                'selectedplant' => $selectedplant,
                'selectedlocation' => $selectedlocation,
                'selecteddepartment' => $selecteddepartment,
                'supplier' => $supplier,
                'selectedSupplier' => $selectedSupplier,
                'stockautoid' => $stockautoid,
                'department' => $department,
            ];
            return view('safety.stock.view', $data);
        } catch (Exception $error) {
            dd($error);
            report($error->getMessage());
        }
    }
    public function stock_delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->stock->deleterecord($id);
            $this->equip_details->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => __('safety_ppe.safety_equipment_deleted_success')], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => __('common.tryafter')], 406);
        }
    }
  public function stock_exportPdf(Request $request)
    {
        try {
            $allData = $this->supplier->stock_exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __('common.sno'),
                __('safety_ppe.supplier_id'),
                __('common.company_name'),
                __("common.loc_name"),
                __("common.unit_name"),
                __("common.dept_name"),
                __('safety_ppe.supplier_name'),
                __('safety_ppe.email_id'),
                __('common.ph_num'),
                __('common.created_date'),
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => __('safety_ppe.equipment_report_pdf_title'),
            );
            $mpdf = \App\Services\Pdf\PdfService::make([
                'directionality' => app()->getLocale() == 'ar' ? 'rtl' : 'ltr',
            ]);
            $mpdf->setAutoTopMargin = 'stretch';
            $mpdf->SetWatermarkText("NEOEHS", 0.2, 45);
            $mpdf->showWatermarkText = true;
            $view = view('safety.stock.stock_export_pdf', $data);
            $html = $view->render();
            $mpdf->WriteHTML($html);
            $filename = __('safety_ppe.equipment_report_pdf_filename');
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
        }
    }
    public function stock_ExportExcel(Request $request)
    {
        try {
            $allData = $this->supplier->stock_exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __('common.sno'),
                __('safety_ppe.supplier_id'),
                __('common.company_name'),
                __("common.loc_name"),
                __("common.unit_name"),
                __("common.dept_name"),
                __('safety_ppe.supplier_name'),
                __('safety_ppe.email_id'),
                __('common.ph_num'),
                __('common.created_date'),
            ];
            $i = 1;
            foreach ($allData as $data) {
                $export = [];
                $export[] =  $i;
                $export[] =  $data->supplier_un_id;
                $export[] =  $data->mas_company_name;
                $export[] =  $data->location_name ?: '-';
                $export[] =  $data->unit_name ?: '-';
                $export[] =  $data->department_name ?: ' -';
                $export[] =  $data->company_name ?: '-';
                $export[] =  $data->email_id ?: '-';
                $export[] =  $data->phone_number ?: '-';
                $export[] =  Displaydateformat($data->created_at);
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload(__('safety_ppe.stock_excel_filename'))
                ->addHeader($header)
                ->addRows(
                    $exportData
                );
        } catch (Exception $ex) {
            report($ex);
        }
    }
    // list view equipment
   public function equip_list(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data = $this->equip_details->equip_list();
                    $datatables = Datatables::of($data['data'])
                        ->addIndexColumn()
                        ->addColumn('purchase_date', function ($row) {
                            return Displaydateformat($row->purchase_date);
                        })
                        ->addColumn('expiry_date', function ($row) {
                            return Displaydateformat($row->expiry_date);
                        })
                        ->addColumn('action', function ($row) {
                            $btn = '';
                            if (CheckUserPermission('edit')) {
                                $btn .= '<a href="' . admin_url('safety/ppe/stock/edit/' . encryptId($row->id)) . '" class=" " title="' . __('common.edit') . '"><i class="fa-solid fa-pen-to-square text-info"></i> ';
                            }
                            if (CheckUserPermission('view')) {
                                $btn .= ' <a href="' . admin_url('safety/ppe/stock/view/' . encryptId($row->id)) . '" class="" title="' . __('common.view') . '">
                                <i class="fa-solid fa-eye"></i>
                                </a>';
                            }
                            if (CheckUserPermission('delete')) {
                                $btn .= '<a href="javascript:void(0);"  data-id="' . encryptId($row->id) .  '" class="recordDelete3" title="' . __('common.delete') . '"><i class="fa-solid fa-trash text-danger" ></i></i></a> ';
                            }
                            return $btn;
                        })
                        ->rawColumns(['action', 'purchase_date','expiry_date'])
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
            $companyList  = $this->company->select('id', 'company_name')->where('status', '1')->get();
            $locationList  = $this->location->select('id', 'location_name')->where('status', '1')->get();
            $unitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
            $supplier = $this->supplier->select('id', 'company_name')->where('supplier_status', '1')->get();
            $category = $this->category->select('id', 'category')->where('category_status', '1')->get();
            $subcategory = $this->subcategory->select('id', 'subcategory')->where('subcategory_status', '1')->get();
            $equipment = $this->equipment->select('id', 'equipment')->where('equipment_status', '1')->get();
            $data = array(
                'companyList' => $companyList,
                'locationList' => $locationList,
                'unitList' => $unitList,
                'company' => $request->get('company_id'),
                'unit' => $request->get('unit_id'),
                'location' => $request->get('location_id'),
                'department' => $request->get('department_id'),
                'start_date' => $request->get('start_date'),
                'end_date' => $request->get('end_date'),
                'month' => $request->get('month'),
                'category' => $request->get('category'),
                'Subcategory_id' => $request->get('Subcategory_id'),
                'supplier' => $supplier,
                'categories' => $category,
                'subcategory' => $subcategory,
                'equipment' => $equipment,
            );
        }
        return view('safety.stock.equip_list', $data);
    }
    public function equip_ExportExcel(Request $request)
    {
        try {
            $allData = $this->equip_details->equip_exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __('common.sno'),
                __('safety_ppe.supplier_name'),
                __('safety_ppe.category'),
                __('safety_ppe.subcategory_name'),
                __('safety_ppe.equipment_name'),
                __('safety_ppe.total_quantity'),
                __('safety_ppe.purchase_date'),
                __('safety_ppe.expiry_date'),
            ];
            $i = 1;
            foreach ($allData as $data) {
                $export = [];
                $export[] =  $i;
                $export[] =  $data->company_name;
                $export[] =  $data->category;
                $export[] =  $data->subcategory;
                $export[] =  $data->equipment;
                $export[] =  $data->total_quantity;
                $export[] =  Displaydateformat($data->purchase_date);
                $export[] =  Displaydateformat($data->expiry_date);
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload(__('safety_ppe.stock_excel_filename'))
                ->addHeader($header)
                ->addRows(
                    $exportData
                );
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function equip_exportPdf(Request $request)
    {
        try {
            $allData = $this->equip_details->equip_exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __('common.sno'),
                __('safety_ppe.supplier_name'),
                __('safety_ppe.category'),
                __('safety_ppe.subcategory_name'),
                __('safety_ppe.equipment_name'),
                __('safety_ppe.total_quantity'),
                __('safety_ppe.purchase_date'),
                __('safety_ppe.expiry_date'),
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => __('safety_ppe.equipment_report_pdf_title'),
            );
            $mpdf = \App\Services\Pdf\PdfService::make([
                'directionality' => app()->getLocale() == 'ar' ? 'rtl' : 'ltr',
            ]);
            $mpdf->setAutoTopMargin = 'stretch';
            $mpdf->SetWatermarkText("NEOEHS", 0.2, 45);
            $mpdf->showWatermarkText = true;
            $view = view('safety.stock.export_pdf', $data);
            $html = $view->render();
            $mpdf->WriteHTML($html);
            $filename = __('safety_ppe.equipment_report_pdf_filename');
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
        }
    }
}