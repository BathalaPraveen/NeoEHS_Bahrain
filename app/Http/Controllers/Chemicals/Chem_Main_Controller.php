<?php
namespace App\Http\Controllers\Chemicals;
use Illuminate\Support\Facades\Session;
use DateTime;
use Response;
use DataTables;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Spatie\SimpleExcel\SimpleExcelWriter;
use App\Models\Admin\Master\Department;
use App\Models\Chemical_Model\Chem_Master_Model;
use App\Models\Chemical_Model\Chem_Stock_Model;
use App\Models\Chemical_Model\Chem_Supplier_Model;
use App\Models\Chemical_Model\Chem_Subcat_Model;
use App\Models\Chemical_Model\Chem_Chemical_Model;
use App\Models\Chemical_Model\Chem_Eq_Details_Model;
use App\Models\Admin\Master\Unit;
use App\Models\Admin\Master\Location;
use App\Models\Admin\Master\Company;
use Exception;
class Chem_Main_Controller extends Controller
{
    private $stock;
    private $location;
    private $unit;
    private $department;
    private $supplier;
    private $category;
    private $subcategory;
    private $chemical;
    private $chem_details;
    private $company;
    public function __construct()
    {
        $this->company = new Company();
        $this->stock = new Chem_Stock_Model();
        $this->unit = new Unit();
        $this->location = new Location();
        $this->department = new Department();
        $this->supplier = new Chem_Supplier_Model();
        $this->category = new Chem_Master_Model();
        $this->subcategory = new Chem_Subcat_Model();
        $this->chemical = new Chem_Chemical_Model();
        $this->chem_details = new Chem_Eq_Details_Model();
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
                        ->addColumn('phone_number', function ($row) {
                            return ($row->phone_number ?: '-');
                        })
                        ->addColumn('action', function ($row) {
                            $btn = '';
                            if (CheckUserPermission('edit')) {
                                $btn .= '<a href="' . admin_url('chemical/stock/edit/' . encryptId($row->stock_id)) . '" class=" " title="Edit"><i class="fa-solid fa-pen-to-square text-info"></i> ';
                            }
                            if (CheckUserPermission('view')) {
                                $btn .= ' <a href="' . admin_url('chemical/stock/view/' . encryptId($row->stock_id)) . '" class="" title="View">
                                <i class="fa-solid fa-eye"></i>
                                </a>';
                            }
                            if (CheckUserPermission('delete')) {
                                $btn .= '<a href="javascript:void(0);"  data-id="' . encryptId($row->stock_id) .  '" class="recordDelete1" title="Delete"><i class="fa-solid fa-trash text-danger" ></i></i></a> ';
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
                    return response()->json(['status' => 'error', 'msg' => 'Please try after some time'], 406);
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
                'month' => $request->get('month'),
                'company' => $request->get('company'),
                'location' => $request->get('location'),
                'unit' => $request->get('unit'),
                'department' => $request->get('department'),
                'start_date' => $request->get('start_date'),
                'end_date' => $request->get('end_date'),
                'supplier' => $supplier,
                'dashboard_obsstatus' => $request->get('dashboard_obsstatus'),
                'dashboardriskrating' => $request->get('dashboardriskrating'),
                'delete_url' => admin_url('chemical/stock/delete'),
            );
        }
        return view('chemical.stock.list', $data);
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
            $chemical = $this->chemical->select('id', 'chemical')->where('chemical_status', '1')->get();
            $currentDateTime = Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');
            $stockuniq = getsequence('chem_stock');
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
                'chemical' => $chemical,
            );
            return view('chemical.stock.add', $data);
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
    public function getechemdata(Request $request)
    {
        $id = $request->subcatId;
        $chemical = $this->chemical
            ->select('id', 'chemical')
            ->where('chemical_status', '1')
            ->where('fk_subcat_id', $id)
            ->get();
        return response()->json($chemical);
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
                'chemical.*' => 'required',
                'category.*' => 'required',
                'subcategory.*' => 'required',
                'quantity.*' => 'required',
                'purchase_date.*' => 'required|date',
                'expiry_date.*' => 'required|date'
            ];
            $messages = [
                'cont_company.required' => 'company is required.',
                'cont_unit.required' => 'Unit is required.',
                'cont_location.required' => 'Location is required.',
                'cont_dept.required' => 'Department is required.',
                'chemical.*.required' => 'Equipment is required.',
                'category.*.required' => 'Category is required.',
                'subcategory.*.required' => 'Subcategory is required.',
                'quantity.*.required' => 'Quantity is required.',
                'purchase_date.*.required' => 'Purchase date is required.',
                'expiry_date.*.required' => 'Expiry date is required.',
                'waste.quantity_to_dispose.required' => 'Quantity to dispose is required.',
                'waste.vendor_name.required' => 'Vendor Name is required.',
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $storedata = $this->stock->store();
                $stock_id = $storedata->id;
                $chem_storedata = $this->chem_details->store($stock_id);
                Session::flash('success', 'Your data has been created successfully!');
            } catch (Exception $ex) {
                dd($ex);
                report($ex);
                Session::flash('error', 'Something went wrong, Please try after sometimes!');
            }
            return redirect(admin_url('chemical/stock'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', 'Something went wrong, Please try after sometimes!');
            return redirect(admin_url('chemical/stock'));
        }
    }
    public function stock_edit(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $stockData = $this->stock->find($id);
            $chemDetails = $this->chem_details->where('chemical_status', '1')
                ->where('fk_stock_id', $id)
                ->get();
            $selectedcompany = $stockData->company_id;
            $selectedplant = $stockData->plant;
            $selectedlocation = $stockData->location;
            $selecteddepartment = $stockData->department;
            $selectedSupplier = $stockData->fk_supplier_id;
            $stockautoid = $stockData->id;
            $companyList  = $this->company->select('id', 'company_name')->where('status', '1')->get();
            $locationList  = $this->location->select('id', 'location_name')->where('status', '1')->get();
            $departments  = $this->department->select('id', 'department_name')->where('status', '1')->get();
            $unitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
            $supplier = $this->supplier->select('id', 'company_name')->where('supplier_status', '1')->get();
            $category = $this->category->select('id', 'category')->where('category_status', '1')->get();
            $subcategory = $this->subcategory->select('id', 'subcategory')->where('subcategory_status', '1')->get();
            $chemical = $this->chemical->select('id', 'chemical')->where('chemical_status', '1')->get();
            $user_id = Auth::id();
            $user = Auth::user();
            $username = getUserRoleName($user_id);
            $currentDateTime = Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');
            $data = [
                'companyList' => $companyList,
                'locationList' => $locationList,
                'departments' => $departments,
                'unitList' => $unitList,
                'username' => $username,
                'user_id' => $user_id,
                'user' => $user,
                'currentDateTime' => $currentDateTime,
                'stockData' => $stockData,
                'chemDetails' => $chemDetails,
                'category' => $category,
                'subcategory' => $subcategory,
                'chemical' => $chemical,
                'selectedcompany' => $selectedcompany,
                'selectedplant' => $selectedplant,
                'selectedlocation' => $selectedlocation,
                'selecteddepartment' => $selecteddepartment,
                'supplier' => $supplier,
                'selectedSupplier' => $selectedSupplier,
                'stockautoid' => $stockautoid,
            ];
            return view('chemical.stock.edit', $data);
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
            $chemicalList = $request->input('chemical');
            $quantityList = $request->input('quantity');
            $purchaseDates = $request->input('purchase_date');
            $expiryDates = $request->input('expiry_date');
            $chemDetailIds = $request->input('chem_detail_id');
            foreach ($categoryList as $index => $cat) {
                $subcategory = $subcategoryList[$index] ?? 0;
                $chemical = $chemicalList[$index] ?? 0;
                $quantity = $quantityList[$index] ?? 0;
                $purchase_date_raw = $purchaseDates[$index] ?? null;
                $expiry_date_raw = $expiryDates[$index] ?? null;
                $chem_detail_id = $chemDetailIds[$index] ?? null;
                $purchase_date = $purchase_date_raw ? DBdateformat($purchase_date_raw) : null;
                $expiry_date = $expiry_date_raw ? DBdateformat($expiry_date_raw) : null;
                $this->chem_details->updates(
                    $chem_detail_id,
                    $cat,
                    $subcategory,
                    $chemical,
                    $quantity,
                    $purchase_date,
                    $expiry_date,
                    $stock_id,
                    $supplier_id
                );
            }
            Session::flash('success', 'Your data has been updated successfully!');
            return redirect(admin_url('chemical/stock'));
        } catch (Exception $ex) {
            report($ex);
            dd($ex);
            Session::flash('error', 'Something went wrong, Please try again later!');
            return redirect(admin_url('chemical/stock'));
        }
    }
    public function update_delete(Request $request)
    {
        try {
            $id = $request->id;
            $this->chem_details->deletee($id);
            return response()->json(['status' => 'success', 'msg' => 'chemical deleted successfully'], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => 'Please try after some time'], 406);
        }
    }
     public function view_stock(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $stockData = $this->stock->find($id);
            $chemDetails = $this->chem_details->where('chemical_status', '1')
                ->where('fk_stock_id', $id)
                ->get();
            $selectedcompany = $stockData->company_id;
            $selectedplant = $stockData->plant;
            $selectedlocation = $stockData->location;
            $selecteddepartment = $stockData->department;
            $selectedSupplier = $stockData->fk_supplier_id;
            $stockautoid = $stockData->id;
            $locationList = $this->location->select('id', 'location_name')->where('status', '1')->get();
            $unitList = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
            $department = $this->department->select('id', 'department_name')->where('status', '1')->get();
            $supplier = $this->supplier->select('id', 'company_name')->where('supplier_status', '1')->get();
            $category = $this->category->select('id', 'category')->where('category_status', '1')->get();
            $subcategory = $this->subcategory->select('id', 'subcategory')->where('subcategory_status', '1')->get();
            $chemical = $this->chemical->select('id', 'chemical')->where('chemical_status', '1')->get();
            $user_id = Auth::id();
            $user = Auth::user();
            $username = getUserRoleName($user_id);
            $currentDateTime = Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');
            $data = [
                'locationList' => $locationList,
                'unitList' => $unitList,
                'username' => $username,
                'user_id' => $user_id,
                'user' => $user,
                'currentDateTime' => $currentDateTime,
                'stockData' => $stockData,
                'chemDetails' => $chemDetails,
                'category' => $category,
                'subcategory' => $subcategory,
                'chemical' => $chemical,
                'selectedcompany' => $selectedcompany,
                'selectedplant' => $selectedplant,
                'selectedlocation' => $selectedlocation,
                'selecteddepartment' => $selecteddepartment,
                'supplier' => $supplier,
                'selectedSupplier' => $selectedSupplier,
                'stockautoid' => $stockautoid,
                'department' => $department,
            ];
            return view('chemical.stock.view', $data);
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
            $this->chem_details->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => 'Chemical Stock  deleted successfully'], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => 'Please try after some time'], 406);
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
                __("common.sno"),
                __("chemical.supplier_id"),
                __("chemical.supplier_comp_name"),
                __("chemical.email_id"),
                __("chemical.phone_no"),
                __("common.company_name"),
                __("common.loc_name"),
                __("common.unit_name"),
                __("common.dept_name"),
                __("common.created_date"),
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => __("chemical.chem_mang_report"),
            );
            $mpdf = \App\Services\Pdf\PdfService::make([
                'directionality' => app()->getLocale() == 'ar' ? 'rtl' : 'ltr',
            ]);
            $mpdf->setAutoTopMargin = 'stretch';
            $mpdf->SetWatermarkText("NEOEHS", 0.2, 45);
            $mpdf->showWatermarkText = true;
            $view = view('chemical.stock.stock_export_pdf', $data);
            $html = $view->render();
            $mpdf->WriteHTML($html);
            $filename = __('chemical.chem_mang_report').".pdf";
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
                __("common.sno"),
                __("chemical.supplier_id"),
                __("chemical.supplier_comp_name"),
                __("chemical.email_id"),
                __("chemical.phone_no"),
                __('common.company_name'),
                __("common.loc_name"),
                __("common.unit_name"),
                __("common.dept_name"),
                __("common.created_date"),
            ];
            $i = 1;
            foreach ($allData as $data) {
                $export = [];
                $export[] =  $i;
                $export[] =  $data->supplier_un_id;
                $export[] =  $data->company_name;
                $export[] =  $data->email_id ? : '-';
                $export[] =  $data->phone_number ? : '-';
                $export[] =   $data->mas_company_name;
                $export[] =   $data->unit_name;
                $export[] =   $data->location_name;
                $export[] =  $data->department_name;
                $export[] =  Displaydateformat($data->created_at);
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload(__('chemical.chem_mang_report').'.xlsx')
                ->addHeader($header)
                ->addRows(
                    $exportData
                );
        } catch (Exception $ex) {
            report($ex);
        }
    }
     public function chem_list(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data = $this->chem_details->chem_list();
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
                                $btn .= '<a href="' . admin_url('chemical/stock/edit/' . encryptId($row->id)) . '" class=" " title="Edit"><i class="fa-solid fa-pen-to-square text-info"></i> ';
                            }
                            if (CheckUserPermission('view')) {
                                $btn .= ' <a href="' . admin_url('chemical/stock/view/' . encryptId($row->id)) . '" class="" title="View">
                                <i class="fa-solid fa-eye"></i>
                                </a>';
                            }
                            if (CheckUserPermission('delete')) {
                                $btn .= '<a href="javascript:void(0);"  data-id="' . encryptId($row->id) .  '" class="recordDelete3" title="Delete"><i class="fa-solid fa-trash text-danger" ></i></i></a> ';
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
                    return response()->json(['status' => 'error', 'msg' => 'Please try after some time'], 406);
                }
            }
            $companyList  = $this->company->select('id', 'company_name')->where('status', '1')->get();
            $locationList  = $this->location->select('id', 'location_name')->where('status', '1')->get();
            $unitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
            $supplier = $this->supplier->select('id', 'company_name')->where('supplier_status', '1')->get();
            $category = $this->category->select('id', 'category')->where('category_status', '1')->get();
            $subcategory = $this->subcategory->select('id', 'subcategory')->where('subcategory_status', '1')->get();
            $chemical = $this->chemical->select('id', 'chemical')->where('chemical_status', '1')->get();
            $data = array(
                'companyList' => $companyList,
                'locationList' => $locationList,
                'unitList' => $unitList,
                'category' => $request->get('category'),
                'sub_category' => $request->get('Subcategory_id'),
                'month' => $request->get('month'),
                'company' => $request->get('company'),
                'location' => $request->get('location'),
                'unit' => $request->get('unit'),
                'department' => $request->get('department'),
                'start_date' => $request->get('start_date'),
                'end_date' => $request->get('end_date'),
                'supplier' => $supplier,
                'categories' => $category,
                'subcategory' => $subcategory,
                'chemical' => $chemical,
                'dashboard_obsstatus' => $request->get('dashboard_obsstatus'),
                'dashboardriskrating' => $request->get('dashboardriskrating'),
            );
        }
        return view('chemical.stock.chem_list', $data);
    }
    public function chem_ExportExcel(Request $request)
    {
        try {
            $allData = $this->chem_details->chem_exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __("chemical.supplier_comp_name"),
                __("chemical.cat"),
                __("chemical.subcat"),
                __("chemical.chemical"),
                __("chemical.total_quantity"),
                __("chemical.purchase_date"),
                __("chemical.expiry_date"),
            ];
            $i = 1;
            foreach ($allData as $data) {
                $export = [];
                $export[] =  $i;
                $export[] =  $data->company_name;
                $export[] =  $data->category;
                $export[] =  $data->subcategory;
                $export[] =  $data->chemical;
                $export[] =  $data->total_quantity;
                $export[] =  Displaydateformat($data->purchase_date);
                $export[] =  Displaydateformat($data->expiry_date);
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload('Chemical.xlsx')
                ->addHeader($header)
                ->addRows(
                    $exportData
                );
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function chem_exportPdf(Request $request)
    {
        try {
            $allData = $this->chem_details->chem_exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error',  __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __("chemical.supplier_comp_name"),
                __("chemical.cat"),
                __("chemical.subcat"),
                __("chemical.chemical"),
                __("chemical.total_quantity"),
                __("chemical.purchase_date"),
                __("chemical.expiry_date"),
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => __("chemical.chem_mang_report"),
            );
            $mpdf = \App\Services\Pdf\PdfService::make([
                'directionality' => app()->getLocale() == 'ar' ? 'rtl' : 'ltr',
            ]);
            $mpdf->setAutoTopMargin = 'stretch';
            $mpdf->SetWatermarkText("NEOEHS", 0.2, 45);
            $mpdf->showWatermarkText = true;
            $view = view('chemical.stock.export_pdf', $data);
            $html = $view->render();
            $mpdf->WriteHTML($html);
            $filename =__("chemical.chem_mang_report"). ".pdf";
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
        }
    }
}
