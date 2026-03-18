<?php

namespace App\Http\Controllers\Safety_Management;

use Session;
use DateTime;
use Response;
use Exception;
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
use App\Models\Admin\EmployeeManagement\Employee;
use App\Models\Admin\Master\Department;
use App\Models\Safety_Models\Safety_Ppe_Master_Model;
use App\Models\Safety_Models\Safety_Ppe_Stock_Model;
use App\Models\Safety_Models\Safety_Ppe_Subcat_Model;
use App\Models\Safety_Models\Safety_Ppe_Equipment_Model;
use App\Models\Safety_Models\Safety_Ppe_Eq_Details_Model;
use App\Models\Safety_Models\Safety_Ppe_Return_Model;
use App\Models\Safety_Models\Safety_Ppe_Issue_Model;
use App\Models\Safety_Models\Safety_Ppe_Supplier_Model;
use Illuminate\Support\Facades\DB;


class Safety_Ppe_Return_Controller extends Controller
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
    private $employee;
    private $issue_details;
    private $return_details;
    private $company;



    public function __construct()
    {

        $this->stock = new Safety_Ppe_Stock_Model();
        $this->unit = new Unit();
        $this->location = new Location();
        $this->department = new Department();
        $this->supplier = new Safety_Ppe_Supplier_Model();
        $this->category = new Safety_Ppe_Master_Model();
        $this->subcategory = new Safety_Ppe_Subcat_Model();
        $this->equipment = new Safety_Ppe_Equipment_Model();
        $this->equip_details = new Safety_Ppe_Eq_Details_Model();
        $this->return_details = new Safety_Ppe_Return_Model();
        $this->issue_details = new Safety_Ppe_Issue_Model();
        $this->employee = new Employee();
        $this->company = new Company();
    }

    public function return_list(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data = $this->return_details->list();
                    $datatables = Datatables::of($data['data'])
                        ->addIndexColumn()
                        ->addColumn('latest_created', function ($row) {
                            return Displaydateformat($row->latest_created);
                        })
                        ->addColumn('action', function ($row) {
                            $btn = '';
                            if (CheckUserPermission('view')) {
                                $btn .= '<a href="' . admin_url('safety/return/view/' . encryptId($row->emp_id)) . '" class=" " title="View"><i class="fa-solid fa-eye text-info"></i> ';
                            }
                            // if (CheckUserPermission('pdf')) {
                                $btn .= '<a href="' . admin_url('safety/return/pdf/' . encryptId($row->emp_id)) . '" class=" " title="PDF"><i class="fas fa-file-pdf text-info"></i> ';
                            // }
                            return $btn;
                        })
                        ->rawColumns(['action', 'latest_created'])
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
        }
        $companyList  = $this->company->select('id', 'company_name')->where('status', '1')->get();
        $employeeList  = $this->employee->select('id', 'emp_name', 'user_role')->where('status', '2')->get();
        $category = $this->category->select('id', 'category')->where('category_status', '1')->get();
        $unitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
        $data = array(
            'companyList' => $companyList,
            'employeeList' => $employeeList,
            'unitList' => $unitList,
            'categories' => $category,
            'company' => $request->get('company'),
            'unit' => $request->get('unit'),
            'location' => $request->get('location'),
            'department' => $request->get('department'),
            'start_date' => $request->get('start_date'),
            'end_date' => $request->get('end_date')
        );
        return view('safety.return.list', $data);
    }

    public function return_Add()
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
            $employeeList  = $this->employee->select('id', 'emp_name', 'user_role')->where('status', '2')->get();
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
                'supplier' => $supplier,
                'employeeList' => $employeeList,
                'category' => $category,
                'equipment' => $equipment,
            );

            return view('safety.return.add', $data);
        } catch (Exception $ex) {
            report($ex);
            dd($ex);
        }
    }

    public function getequipdataall(Request $request)
    {
        $id = $request->subcatId;
        $equipment = $this->equip_details
            ->select(
                 EQ_DETAILS.'.*',
                'eq.equipment',
                'eq.equipment_filepath',
                's.company_name'
            )
            ->leftJoin(PPE_SUP .' as s',  EQ_DETAILS.'.fk_supplier_id', '=', 's.id')
            ->leftJoin(PPE_EQUIP . ' as eq',  EQ_DETAILS.'.fk_equipment_id', '=', 'eq.id')
            ->where( EQ_DETAILS.'.equipment_status', '1')
            ->where( EQ_DETAILS.'.fk_subcat_id', $id)
            ->get();
        return response()->json($equipment);
    }

    public function getReturnData(Request $request)
    {
        $subcat_Id = $request->input('subcatId');
        $employeeId = $request->input('employee_id');
        $results = DB::table(ISSUE_DETAILS .' as I')
            ->select(
                'I.*',
                DB::raw('(I.quantity_issued - I.qty_returned) AS quantity_issued_balance'),
                'eq.equipment',
                'eq.equipment_filepath',
                's.company_name'
            )
            ->leftJoin(PPE_EQUIP .' as eq', 'eq.id', '=', 'I.equip_id')
            ->leftJoin(PPE_SUP .' as s', 's.id', '=', 'I.fk_supplier_id')
            ->where([
                'I.issue_status' => '1',
                'I.subcat_id' => $subcat_Id,
                'I.emp_id' => $employeeId,
            ])
            ->get();
        return response()->json($results);
    }




    public function getEmployee(Request $request)
    {
        $user_id = Auth::id();
        $departmentId = $request->departmentId;
        if(in_array(ROLE_SUPERADMIN, getUserRoleId($user_id)) ||in_array(ROLE_ADMIN, getUserRoleId($user_id)))
        {
            $employeeList = $this->employee
                ->select('user_id', 'emp_name')
                ->where('department', decryptId($departmentId))
                ->where('trash', 'NO')
                ->get();
        }else{
            $employeeList = $this->employee
                ->select('user_id', 'emp_name')
                ->where('department',  decryptId($departmentId))
                ->where('user_id', $user_id)
                ->where('trash', 'NO')
                ->get();
        }
        return response()->json($employeeList);
    }

    public function return_store(Request $request)
    {
        try {
            $rules = [
                'cont_company' => 'required',
                'cont_unit' => 'required',
                'cont_location' => 'required',
                'cont_dept' => 'required',
            ];
            $messages = [
                'cont_company.required' => 'Company Name is required.',
                'cont_location.required' => 'Location Name is required.',
                'cont_unit.required' => 'Unit Name is required.',
                'cont_dept.required' => 'Department Name is required.',
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            $processedItems = $this->return_details->store($request);
             if (!empty($processedItems)) {
                foreach ($processedItems as $item) {
                    $issue_id = $item['issue_id'];
                    $return_quantity = $item['processed_return_quantity'];
                    $is_usable = $item['is_usable'];
                    $existing = $this->issue_details->select('qty_returned', 'fk_eqdetails_id')->where('id', $issue_id)->first();
                    if ($existing) {
                        $existingQtyReturned = $existing->qty_returned;
                        $extingEqId = $existing->fk_eqdetails_id;
                        $newQtyReturned = $existingQtyReturned + $return_quantity;
                        $eqData = $this->equip_details->select('balance_quantity')->where('id', $extingEqId)->first();
                        if ($eqData) {
                            $balance = $eqData->balance_quantity;
                            $updated_balance = $is_usable == 1 ? ($balance + $return_quantity) : $balance;
                            $this->equip_details->where('id', $extingEqId)->update(['balance_quantity' => $updated_balance]);
                            $this->issue_details->where('id', $issue_id)->update(['qty_returned' => $newQtyReturned]);
                        }
                    }
                }
            }
            return redirect(admin_url('safety/return/list'))->with('success', 'Your data has been created successfully!');
        } catch (Exception $ex) {
            report($ex);
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }

  public function view(Request $request)
    {
        try {
            $emp_id = decryptId($request->emp_id);
            $listreturndata = $this->return_details->getreturndata($emp_id);
            $viewequipdata = $this->return_details->getEquipments($emp_id);
            $catIds = $listreturndata->pluck('cat_id')->unique()->toArray();
            $subcatIds = $listreturndata->pluck('subcat_id')->unique()->toArray();
            $catname = $this->category->getcatdata($catIds);
            $subcatname = $this->subcategory->getsubcatdata($subcatIds);
            $data = array(
                'listreturndata' => $listreturndata,
                'viewequipdata' => $viewequipdata,
                'category_name' => $catname ?? null,
                'subcategory_name' => $subcatname ?? null,
            );
            return view('safety.return.view', $data);
        } catch (Exception $error) {
            dd($error);
            report($error->getMessage());
        }
    }

    public function Pdf(Request $request)
    {

        try {
            $emp_id = decryptId($request->emp_id);
            $listreturndata = $this->return_details->getreturndata($emp_id);
            $viewequipdata = $this->return_details->getEquipments($emp_id);
            $catIds = $listreturndata->pluck('cat_id')->unique()->toArray();
            $subcatIds = $listreturndata->pluck('subcat_id')->unique()->toArray();
            $catname = $this->category->getcatdata($catIds);
            $subcatname = $this->subcategory->getsubcatdata($subcatIds);
            $data = array(
                'listreturndata' => $listreturndata,
                'viewequipdata' => $viewequipdata,
                'category_name' => $catname ?? null,
                'subcategory_name' => $subcatname ?? null,
                'pagetitle' => 'Returned Equipment Details',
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
            $view = view('safety.return.action_pdf', $data);
            $html = $view->render();
            $mpdf->WriteHTML($html);
            $filename = "Returned_Equipment_Details.pdf";
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
            dd($ex);
        }
    }


    public function ExportExcel(Request $request)
    {
        try {
            $allData = $this->return_details->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', 'No data found');
            }
            $header = [
                __("common.sno"),
                'Employee Name',
                __('common.company_name'),
                __('common.loc_name'),
                __('common.unit_name'),
                __('common.dept_name'),
                'Category',
                "Sub Category",
                "Equipment Name",
                "Created Date",
            ];
            $i = 1;
            foreach ($allData as $data) {
                $export = [];
                $export[] =  $i;
                $export[] =  $data->employee_name;
                $export[] =  $data->company_name;
                $export[] =  $data->location_name;
                $export[] =  $data->unit_name;
                $export[] =  $data->department_name;
                $export[] =  $data->categories;
                $export[] =  $data->subcategories;
                $export[] =  $data->equipments;
                $export[] =  Displaydateformat($data->latest_created);
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload('Equipment Return Details.xlsx')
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
            $allData = $this->return_details->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', 'No data found');
            }
            $header = [
                __("common.sno"),
                'Employee Name',
                __('common.company_name'),
                __('common.loc_name'),
                __('common.unit_name'),
                __('common.dept_name'),
                'Category',
                "Sub Category",
                "Equipment Name",
                "Created Date",
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => "Equipment Return Details",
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
            $view = view('safety.return.export_pdf', $data);
            $html = $view->render();
            $mpdf->WriteHTML($html);
            $filename = "Equipment_Return_Details.pdf";
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
        }
    }

    public function usable_list(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data = $this->return_details->usable_list();
                    $datatables = Datatables::of($data['data'])
                        ->addIndexColumn()
                        ->addColumn('latest_created', function ($row) {
                            return Displaydateformat($row->latest_created);
                        })
                        ->addColumn('action', function ($row) {
                            $btn = '';
                            if (CheckUserPermission('view')) {
                                $btn .= '<a href="' . admin_url('safety/return/usable_view/' . encryptId($row->emp_id)) . '" class=" " title="View"><i class="fa-solid fa-eye text-info"></i> ';
                            }
                            // if (CheckUserPermission('pdf')) {
                                $btn .= '<a href="' . admin_url('safety/return/usable_pdf/' . encryptId($row->emp_id)) . '" class=" " title="PDF"><i class="fas fa-file-pdf text-info"></i> ';
                            // }
                            return $btn;
                        })
                        ->rawColumns(['action', 'latest_created'])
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
            $employeeList  = $this->employee->select('id', 'emp_name', 'user_role')->where('status', '2')->get();
            $category = $this->category->select('id', 'category')->where('category_status', '1')->get();
            $unitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
            $data = array(
                'employeeList' => $employeeList,
                'companyList' => $companyList,
                'unitList' => $unitList,
                'categories' => $category,
                'company' => $request->get('company'),
                'unit' => $request->get('unit'),
                'location' => $request->get('location'),
                'department' => $request->get('department'),
                'start_date' => $request->get('start_date'),
                'end_date' => $request->get('end_date')

            );
        }
        return view('safety.return.unusable_list',$data);
    }

      public function usable_view(Request $request)
    {
        try {
            $emp_id = decryptId($request->emp_id);
            $listunusabledata = $this->return_details->getunusabledata($emp_id);
            $viewequipdata = $this->return_details->usable_getEquipments($emp_id);
            $catIds = $listunusabledata->pluck('cat_id')->unique()->toArray();
            $subcatIds = $listunusabledata->pluck('subcat_id')->unique()->toArray();
            $catname = $this->category->getcatdata($catIds);
            $subcatname = $this->subcategory->getsubcatdata($subcatIds);
            $data = array(
                'listunusabledata' => $listunusabledata,
                'viewequipdata' => $viewequipdata,
                'category_name' => $catname ?? null,
                'subcategory_name' => $subcatname ?? null,
            );
            return view('safety.return.unusable_view', $data);
        } catch (Exception $error) {
            dd($error);
            report($error->getMessage());
        }
    }

    public function usable_pdf(Request $request)
    {

        try {
            $emp_id = decryptId($request->emp_id);
            $listunusabledata = $this->return_details->getunusabledata($emp_id);
            $viewequipdata = $this->return_details->usable_getEquipments($emp_id);
            $catIds = $listunusabledata->pluck('cat_id')->unique()->toArray();
            $subcatIds = $listunusabledata->pluck('subcat_id')->unique()->toArray();
            $catname = $this->category->getcatdata($catIds);
            $subcatname = $this->subcategory->getsubcatdata($subcatIds);
            $data = array(
                'listunusabledata' => $listunusabledata,
                'viewequipdata' => $viewequipdata,
                'category_name' => $catname ?? null,
                'subcategory_name' => $subcatname ?? null,
                'pagetitle' => 'Unusable Equipment Details',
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
            $view = view('safety.return.unusable_pdf', $data);
            $html = $view->render();
            $mpdf->WriteHTML($html);
            $filename = "Unusable_Equipment_Details.pdf";
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
            dd($ex);
        }
    }

    public function unusable_ExportExcel(Request $request)
    {
        try {
            $allData = $this->return_details->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', 'No data found');
            }
            $header = [
                __("common.sno"),
                'Employee Name',
                __('common.company_name'),
                __('common.loc_name'),
                __('common.unit_name'),
                __('common.dept_name'),
                'Category',
                "Sub Category",
                "Equipment Name",
                "Created Date",
            ];
            $i = 1;
            foreach ($allData as $data) {
                $export = [];
                $export[] =  $i;
                $export[] =  $data->employee_name;
                $export[] =  $data->company_name;
                $export[] =  $data->location_name;
                $export[] =  $data->unit_name;
                $export[] =  $data->department_name;
                $export[] =  $data->categories;
                $export[] =  $data->subcategories;
                $export[] =  $data->equipments;
                $export[] =  Displaydateformat($data->latest_created);
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload('Unusable Equipment Details.xlsx')
                ->addHeader($header)
                ->addRows(
                    $exportData
                );
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
        }
    }

    public function unusable_exportPdf(Request $request)
    {
        try {
            $allData = $this->return_details->usable_exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', 'No data found');
            }
            $header = [
                __("common.sno"),
                'Employee Name',
                __('common.company_name'),
                __('common.loc_name'),
                __('common.unit_name'),
                __('common.dept_name'),
                'Category',
                "Sub Category",
                "Equipment Name",
                "Created Date",
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => " Unusable Equipment Details",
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
            $view = view('safety.return.usable_export_pdf',$data);
            $html = $view->render();
            $mpdf->WriteHTML($html);
            $filename = "Unusable_Equipment_Details.pdf";
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
        }
    }
}
