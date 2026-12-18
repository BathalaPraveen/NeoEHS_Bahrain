<?php
namespace App\Http\Controllers\Waste_Management;
use Session;
use Exception;
use DataTables;
use App\Models\Admin\Master\Unit;
use App\Models\Admin\Master\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Models\Admin\Master\Location;
use App\Models\Admin\Master\Company;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Waste_Management\Waste_Management_Model;
use App\Models\Waste_Management\Waste_Management_Report_Model;
use App\Models\Waste_Management\Main_Category_Master_Model;
use App\Models\Waste_Management\Sub_Category_Master_Model;
use App\Models\Waste_Management\Waste_Type_Master_Model;
use App\Models\Waste_Management\UOM_Master_Model;
use App\Models\Waste_Management\Vendor_Master_Model;
use Illuminate\Support\Facades\Validator;
use Spatie\SimpleExcel\SimpleExcelWriter;
use App\Models\Admin\EmployeeManagement\Employee;
class Waste_Management_Controller extends Controller
{
    private $waste_management;
    private $waste_management_report;
    private $location;
    private $unit;
    private $employee;
    private $vendor;
    private $uom;
    private $category;
    private $subcategory;
    private $type;
    private $dept;
    private $waste_category;
    private $company;
    public function __construct()
    {
        $this->waste_management = new Waste_Management_Model();
        $this->waste_management_report = new Waste_Management_Report_Model();
        $this->type = new Waste_Type_Master_Model();
        $this->uom = new UOM_Master_Model();
        $this->unit = new Unit();
        $this->location = new Location();
        $this->dept = new Department();
        $this->category = new Main_Category_Master_Model();
        $this->subcategory = new Sub_Category_Master_Model();
        $this->vendor = new Vendor_Master_Model();
        $this->waste_category = new Main_Category_Master_Model();
        $this->employee = new Employee();
        $this->company = new Company();
    }
    public function index(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data =  $this->waste_management->list();
                    $datatables = Datatables::of($data['data'])
                        ->addIndexColumn()
                        ->addColumn('disposed_date', function ($row) {
                            return Displaydateformat($row->disposed_date);
                        })
                        ->addColumn('action', function ($row) {
                            $btn = '';
                            // if (CheckUserPermission('view')) {
                                $btn .= '<button type="button" class="btn btn-danger btn-sm dispose-btn" title="' . __('common.view') . '"  data-id="' . encryptId($row->disposal_auto_id) . '">
                                    ' . __('waste_management.dispose_btn') . ' </button>';
                            // }
                            return $btn;
                        })
                        // ->rawColumns(['action','atar_report_datetime','atar_risk_id','status_text','fk_atar_new_target_datetime'])
                        ->rawColumns(['action', 'disposed_date',])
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
        $companyList  = $this->company->select('id', 'company_name')->where('status', '1')->get();
        $locationList  = $this->location->select('id', 'location_name')->where('status', '1')->get();
        $unitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
        $category = $this->category->select('was_main_cat_id', 'was_main_cat_name')->where('was_main_cat_status', '1')->get();
        $vendor_name = $this->vendor->select('vendor_auto_id', 'vendor_name')->where('vendor_status', 'Y')->get();
        $employeeList  =  $this->employee->getEmployeesByRole();
        $currentDateTime = Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');
        $user_id = Auth::id();
        $data = array(
            'id' => '1',
            'user_id' => $user_id,
            'companyList' => $companyList,
            'currentDateTime' => $currentDateTime,
            'locationList' => $locationList,
            'unitList' => $unitList,
            'employeeList' => $employeeList,
            'vendor_name' => $vendor_name,
            'categories' => $category,
            'company' => $request->get('company'),
            'location' => $request->get('location'),
            'unit' => $request->get('unit'),
            'department' => $request->get('department'),
            'start_date' => $request->get('start_date'),
            'end_date' => $request->get('end_date'),
            'month' => $request->get('month'),
        );
        return view('waste_management.waste_management.list', $data);
    }
    public function getsubcategory($cat_id)
    {
        $subcategory = $this->subcategory
            ->select('was_sub_cat_id as id', 'was_sub_cat_name as name')
            ->where('was_sub_cat_status', '1')
            ->where('was_cat_id', $cat_id)
            ->get();
        return response()->json($subcategory, 200);
    }
    public function getwastetype($cat_id, $subcat_id)
    {
        $wastetype = $this->type
            ->select('was_waste_type_id as id', 'was_waste_type_name as name')
            ->where('was_waste_type_status', '1')
            ->where('was_waste_type_category', $cat_id)
            ->where('was_waste_type_subcategory', $subcat_id)
            ->get();
        return response()->json($wastetype, 200);
    }
    public function getwastetypes(Request $request)
    {
        $mainCategoryId = decryptId($request->input('main_category_id'));
        $subCategoryId = $request->input('sub_category_id');
        $query = $this->type
            ->select('was_waste_type_id as id', 'was_waste_type_name as name')
            ->where('was_waste_type_status', '1');
        if ($mainCategoryId) {
            $query->where('was_waste_type_category', $mainCategoryId);
        }
        if ($subCategoryId) {
            $query->where('was_waste_type_subcategory', $subCategoryId);
        }
        $wasteTypes = $query->get();
        return response()->json($wasteTypes, 200);
    }
    public function report_list(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $report_data =  $this->waste_management_report->list();
                    $datatables = Datatables::of($report_data['data'])
                        ->addIndexColumn()
                        ->addColumn('disposal_report_disposed_date', function ($row) {
                            return Displaydateformat($row->disposal_report_disposed_date);
                        })
                        ->addColumn('created_at', function ($row) {
                            return Displaydateformat($row->created_at);
                        })
                        // ->rawColumns(['action','atar_report_datetime','atar_risk_id','status_text','fk_atar_new_target_datetime'])
                        ->rawColumns(['action', 'disposal_report_disposed_date',])
                        ->setFilteredRecords($report_data['total_records'])
                        ->setTotalRecords($report_data['total_records'])
                        ->skipPaging()
                        ->make(true);
                    return $datatables;
                } catch (Exception $ex) {
                    dd($ex);
                    return response()->json(['status' => 'error', 'msg' => __('common.tryafter')], 406);
                }
            }
        }
        $companyList  = $this->company->select('id', 'company_name')->where('status', '1')->get();
        $locationList  = $this->location->select('id', 'location_name')->where('status', '1')->get();
        $unitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
        $category = $this->category->select('was_main_cat_id', 'was_main_cat_name')->where('was_main_cat_status', '1')->get();
        $employeeList  = $this->employee->getEmployeesByRole();
        $data = array(
            'companyList' => $companyList,
            'locationList' => $locationList,
            'unitList' => $unitList,
            'employeeList' => $employeeList,
            'month' => $request->get('month'),
            'location' => $request->get('location'),
            'unit' => $request->get('unit'),
            'categories' => $category,
            'department' => $request->get('department'),
            'company' => $request->get('company'),
            'location' => $request->get('location'),
            'unit' => $request->get('unit'),
            'department' => $request->get('department'),
            'start_date' => $request->get('start_date'),
            'end_date' => $request->get('end_date'),
            'month' => $request->get('month'),
        );
        return view('waste_management.waste_management.reportlist', $data);
    }
    public function Add()
    {
        try {
            $companyList  = $this->company->select('id', 'company_name')->where('status', '1')->get();
            $locationList  = $this->location->select('id', 'location_name')->where('status', '1')->get();
            $unitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
            $categoryList  = $this->waste_category->select('was_main_cat_id', 'was_main_cat_name')->where('was_main_cat_status', '1')->get();
            $uomList  = $this->uom->select('was_uom_id', 'was_uom_name')->where('was_uom_status', '1')->get();
            $user_id = Auth::id();
            $user = Auth::user();
            $username = getUserRoleName($user_id);
            $Designation = getUserdesignation($user_id);
            $Desig_id = getdesignationid($user_id);
            $currentDateTime = Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');
            $data = array(
                'uomList' => $uomList,
                'companyList' => $companyList,
                'mainCategories' => $categoryList,
                'locationList' => $locationList,
                'unitList' => $unitList,
                'username' => $username,
                'user_id' => $user_id,
                'user' => $user,
                'currentDateTime' => $currentDateTime,
                'Designation' => $Designation,
                'Desig_id' => $Desig_id
            );
            return view('waste_management.waste_management.add', $data);
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function Store(Request $request)
    {
        try {
            $rules = [
                'main_category_id' => 'required',
                'sub_category_id' => 'required',
                'was_type_id' => 'required',
                'quantity' => 'required',
                'UOM' => 'required',
            ];
            $messages = [
                'main_category_id.required' => __('waste_management.please_enter_category_name'),
                'sub_category_id.required' => __('waste_management.please_enter_waste_subcategory_name'),
                'was_type_id.required' => __('waste_management.please_enter_waste_type'),
                'quantity' => __('waste_management.please_enter_quantity'),
                'UOM' => __('waste_management.please_enter_uom'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $this->waste_management->store();
                Session::flash('success', __('common.created_success_msg'));
            } catch (Exception $ex) {
                dd($ex);
                report($ex);
                Session::flash('error', __('common.message_error'));
            }
            return redirect(admin_url('waste_management/disposal'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', __('common.message_error'));
            return redirect(admin_url('waste_management/disposal'));
        }
    }
    public function Disreport_store(Request $request)
    {
        try {
            try {
                $this->waste_management_report->store();
                Session::flash('success', __('common.created_success_msg'));
            } catch (Exception $ex) {
                dd($ex);
                report($ex);
                Session::flash('error', __('common.message_error'));
            }
            return redirect(admin_url('waste_management/report'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', __('common.message_error'));
            return redirect(admin_url('waste_management/report'));
        }
    }
    public function Edit(Request $request)
    {
        try {
            $id = decryptId($request->disposal_auto_id);
            $user_id = Auth::id();
            $user = Auth::user();
            $username = getUserRoleName($user_id);
            $DisposalData = $this->waste_management->find($id);
            $id =  $DisposalData->disposal_auto_id;
           $companys  = $this->company->select('id', 'company_name')->where('status', '1')
                ->where('id', $DisposalData->disposal_comp_id)
                ->get();
            $locations  = $this->location->select('id', 'location_name')->where('status', '1')
                ->where('id', $DisposalData->disposal_spec_loc_id)
                ->first();
            $units = $this->unit->select(['id', 'unit_name'])->where('status', '1')
                ->where('id', $DisposalData->disposal_loc_id)
                ->first();
            $depart_name  = $this->dept->select('id', 'department_name')->where('status', '1')
                ->where('id', $DisposalData->disposal_dept_id)
                ->first();
            $category_name  = $this->category->select('was_main_cat_id', 'was_main_cat_name')->where('was_main_cat_status', '1')
                ->where('was_main_cat_id', $DisposalData->disposal_category)
                ->first();
            $subcategory_name = $this->subcategory->select('was_sub_cat_id', 'was_sub_cat_name')->where('was_sub_cat_status', '1')
                ->where('was_sub_cat_id', $DisposalData->disposal_sub_category)
                ->first();
            $type_name = $this->type->select('was_waste_type_id', 'was_waste_type_name')->where('was_waste_type_status', '1')
                ->where('was_waste_type_id', $DisposalData->disposal_type)
                ->first();
            $Uom_name = $this->uom->select('was_uom_id', 'was_uom_name')->where('was_uom_status', '1')
                ->where('was_uom_id', $DisposalData->disposal_uom)
                ->first();
            $vendor_name = $this->vendor->select('vendor_auto_id', 'vendor_name')->where('vendor_status', 'Y')
                ->get();
            $currentDateTime = Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');
            $quantity = $DisposalData->disposal_quantity;
            $data = array(
                'companys' => $companys,
                'location' => $locations,
                'unit' => $units,
                'dept' => $depart_name,
                'quantity' => $quantity,
                'username' => $username,
                'user_id' => $user_id,
                'user' => $user,
                'currentDateTime' => $currentDateTime,
                'Uom_name' => $Uom_name,
                'category_name' => $category_name,
                'subcategory_name' => $subcategory_name,
                'type_name' => $type_name,
                'vendor_name' => $vendor_name,
                'id' => $id
            );
            return response()->json(['status' => true, 'data' => $data]);
        } catch (Exception $error) {
            dd($error);
            report($error->getMessage());
        }
    }
    public function Update(Request $request)
    {
        try {
            $id = decryptId($request->disposal_id);
            $complianceData = $this->waste_management->find($id);
            $disposed = (int) $complianceData->disposal_quantity - (int) $request->waste['quantity_to_dispose'];
            $user = Auth::user();
            $user_id = Auth::id();
            $desg_id = $user->designation_id;
            // $rules = [
            //     'waste[quantity_to_dispose]' => 'required|integer|max:999999999',
            //     'waste[vendor_name]' => 'required|string|max:255',
            // ];
            // $messages = [
            //     'waste[quantity_to_dispose].required' => 'Quantity to dispose is required.',
            //     'waste[vendor_name].required' => 'Vendor Name is required.',
            // ];
            // $validator = Validator::make($request->all(), $rules, $messages);
            // if ($validator->fails()) {
            //     return redirect()->back()->withErrors($validator)->withInput();
            // }
            $userdataUpdate =  $this->waste_management->updatewaste($id, $disposed);
            $details = [
                'disposal_id' => $complianceData->disposal_id,
                'disposal_reporter_type_id' => $complianceData->disposal_reporter_type_id,
                'disposal_reporter_desg_id' => $complianceData->disposal_reporter_desg_id,
                'disposal_report_datetime' => $complianceData->disposal_report_datetime,
                'disposal_dept_id' => $complianceData->disposal_dept_id,
                'disposal_reporter_id' => $complianceData->disposal_reporter_id,
                'updated_at' => $complianceData->updated_at,
            ];
            // Notification
            // $notfid = $id;
            // $message = __('waste_management.waste_management_updated_notification');
            // $img = url('public/assets/images/logo-img.png');
            // $notificationData = array(
            //     'notification_type' => 1,
            //     'module_type' => 4,
            //     'notification_message' => $message,
            //     'mobile_notification' => json_encode(value: array(
            //         'title' => $message,
            //         'message' => __('waste_management.waste_management_updated_by', [
            //             'user' => getUsername($details['disposal_reporter_id']),
            //             'date' => displaydateformat($details['updated_at']),
            //             'datetime' => Displaydatetimeformat($details['disposal_report_datetime']),
            //         ]),
            //         'icon' => $img,
            //         'module' => 1,
            //         'style' => 'font-size: 1rem;'
            //     )),
            //     'web_link' => admin_url('waste_management/edit/' . encryptId($notfid)),
            //     'assigned_user' =>  Auth::id(),
            //     'updated_by' => Auth::id(),
            // );
            // notificationSave($notificationData);
            Session::flash('success', __('common.updated_success_msg'));
            return redirect(admin_url('waste_management/disposal'));
        } catch (Exception $ex) {
            report($ex);
            dd($ex);
            Session::flash('error', __('waste_management.update_error_try_later'));
            return redirect(admin_url('waste_management/disposal'));
        }
    }
    public function ExportExcel(Request $request)
    {
        try {
            $allData = $this->waste_management->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __('waste_management.disposal_entry_id_col'),
                __('waste_management.category_name_col'),
                __('waste_management.sub_category_name_col'),
                __('waste_management.waste_type_name_col'),
                __('waste_management.quantity'),
                __('waste_management.disposed_date_col'),
                __('common.created_date')
            ];
            $i = 1;
            foreach ($allData as $data) {
                $export = [];
                $export[] =  $i;
                $export[] =  $data->disposal_id;
                $export[] =  $data->cat_name;
                $export[] =  $data->subcat_name;
                $export[] =  $data->waste_type_name;
                $export[] =  $data->disposal_quantity;
                $export[] =  Displaydateformat($data->disposed_date);
                $export[] =  Displaydateformat($data->created_at);
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload(__('waste_management.waste_management_excel_filename'))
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
            $allData = $this->waste_management->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __('waste_management.disposal_entry_id_col'),
                __('waste_management.category_name_col'),
                __('waste_management.sub_category_name_col'),
                __('waste_management.waste_type_name_col'),
                __('waste_management.quantity'),
                __('waste_management.disposed_date_col'),
                __('common.created_date')
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => __('waste_management.waste_management_report'),
            );
            $mpdf = \App\Services\Pdf\PdfService::make([
                'directionality' => app()->getLocale() == 'ar' ? 'rtl' : 'ltr',
            ]);
            $mpdf->setAutoTopMargin = 'stretch';
            $mpdf->SetWatermarkText("NEOEHS", 0.2, 45);
            $mpdf->showWatermarkText = true;
            $view = view('waste_management.waste_management.exportpdf', $data);
            $html = $view->render();
            $mpdf->WriteHTML($html);
            $filename = __('waste_management.waste_management_pdf_filename');
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
        }
    }
    public function report_exportExcel(Request $request)
    {
        try {
            $allData = $this->waste_management_report->exportdata();
            // dd($allData);
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __('waste_management.disposal_entry_id_col'),
                __('waste_management.category_name_col'),
                __('waste_management.sub_category_name_col'),
                __('waste_management.waste_type_name_col'),
                __('waste_management.quantity'),
                __('waste_management.vendor_name_col'),
                __('waste_management.disposed_date_col'),
                __('common.created_date')
            ];
            $i = 1;
            foreach ($allData as $data) {
                $export = [];
                $export[] =  $i;
                $export[] =  $data->disposal_report_id;
                $export[] =  $data->cat_name;
                $export[] =  $data->subcat_name;
                $export[] =  $data->waste_type_name;
                $export[] =  $data->disposal_report_quantity;
                $export[] =  $data->vendor_name;
                $export[] = $data->disposal_report_disposed_date;
                $export[] =  Displaydateformat($data->created_at);
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload(__('waste_management.waste_management_report_excel_filename'))
                ->addHeader($header)
                ->addRows(
                    $exportData
                );
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function report_exportPdf(Request $request)
    {
        try {
            $allData = $this->waste_management_report->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __('waste_management.disposal_entry_id_col'),
                __('waste_management.category_name_col'),
                __('waste_management.sub_category_name_col'),
                __('waste_management.waste_type_name_col'),
                __('waste_management.quantity'),
                __('waste_management.vendor_name_col'),
                __('waste_management.disposed_date_col'),
                __('common.created_date')
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => __('waste_management.waste_management_report'),
            );
            $mpdf = \App\Services\Pdf\PdfService::make([
                'directionality' => app()->getLocale() == 'ar' ? 'rtl' : 'ltr',
            ]);
            $mpdf->setAutoTopMargin = 'stretch';
            $mpdf->SetWatermarkText("NEOEHS", 0.2, 45);
            $mpdf->showWatermarkText = true;
            $view = view('waste_management.waste_management.report_exportpdf', $data);
            $html = $view->render();
            $mpdf->WriteHTML($html);
            $filename = __('waste_management.waste_management_report_pdf_filename');
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
        }
    }

    public function delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->waste_management->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => __('common.deleted_success_msg')], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => __('common.tryafter')], 406);
        }
    }
}
