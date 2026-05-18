<?php

namespace App\Http\Controllers\Safety_Management;

use Illuminate\Support\Facades\Session;
use DateTime;
use Response;
use Exception;
use DataTables;
use App\Models\Admin\Master\Unit;
use Illuminate\Http\Request;
use App\Models\Admin\Master\Company;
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
use App\Models\Safety_Models\Safety_Ppe_Supplier_Model;
use App\Models\Safety_Models\Safety_Ppe_Equipment_Model;
use App\Models\Safety_Models\Safety_Ppe_Eq_Details_Model;
use App\Models\Safety_Models\Safety_Ppe_Issue_Model;

class Safety_Ppe_Issue_Controller extends Controller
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
    private $issue_details;
    private $employee;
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
        $this->issue_details = new Safety_Ppe_Issue_Model();
        $this->employee = new Employee();
        $this->company = new Company();
    }

    public function issue_list(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data = $this->issue_details->list();
                    $datatables = Datatables::of($data['data'])
                        ->addIndexColumn()
                        ->addColumn('latest_created', function ($row) {
                            return Displaydateformat($row->latest_created);
                        })
                        ->addColumn('action', function ($row) {
                            $btn = '';
                            if (CheckUserPermission('view')) {
                                $btn .= '<a href="' . admin_url('safety/issue/view/' . encryptId($row->emp_id)) . '" class=" " title="View"><i class="fa-solid fa-eye text-info"></i> ';
                            }
                            $btn .= '<a href="' . admin_url('safety/issue/pdf/' . encryptId($row->emp_id)) . '" class=" " title="PDF"><i class="fas fa-file-pdf text-info"></i> ';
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
            $locationList  = $this->location->select('id', 'location_name')->where('status', '1')->get();
            $unitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
            $supplier = $this->supplier->select('id', 'company_name')->where('supplier_status', '1')->get();
            $category = $this->category->select('id', 'category')->where('category_status', '1')->get();
            $employeeList  = $this->employee->select('id', 'emp_name', 'user_role')->where('status', '2')->get();

            $data = array(
                'companyList' => $companyList,
                'locationList' => $locationList,
                'employeeList'=>$employeeList,
                'unitList' => $unitList,
                'categories' => $category,
                'company' => $request->get('company'),
                'unit' => $request->get('unit'),
                'location' => $request->get('location'),
                'department' => $request->get('department'),
                'start_date' => $request->get('start_date'),
                'end_date' => $request->get('end_date'),
            );
        }
        return view('safety.issue.list', $data);
    }

    public function issue_Add()
    {
        try {
            $companyList  = $this->company->select('id', 'company_name')->where('status', '1')->get();
            $locationList = $this->location->select('id', 'location_name')->where('status', '1')->get();
            $unitList = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
            $department = $this->department->select('id', 'department_name')->where('status', '1')->get();
            $supplier = $this->supplier->select('id', 'company_name')->where('supplier_status', '1')->get();
            $category = $this->category->select('id', 'category')->where('category_status', '1')->get();
            $subcategory = $this->subcategory->select('id', 'subcategory')->where('subcategory_status', '1')->get();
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
            return view('safety.issue.add', $data);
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
            ->leftJoin(PPE_SUP . ' as s',  EQ_DETAILS.'.fk_supplier_id', '=', 's.id')
            ->leftJoin(PPE_EQUIP . ' as eq',  EQ_DETAILS.'.fk_equipment_id', '=', 'eq.id')
            ->where( EQ_DETAILS.'.equipment_status', '1')
            ->where( EQ_DETAILS.'.fk_subcat_id', $id)
            ->get();
        return response()->json($equipment);
    }

    public function  issue_store(Request $request)
    {
        $user = Auth::user();
        try {
            $rules = [
                'equipment.*' => 'required',
                'category.*' => 'required',
                'subcategory.*' => 'required',
            ];
            $messages = [
                'equipment.*.required' => 'Equipment is required.',
                'category.*.required' => 'Category is required.',
                'subcategory.*.required' => 'Subcategory is required.',
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $storedata = $this->issue_details->store();
                Session::flash('success', 'Your data has been created successfully!');
            } catch (Exception $ex) {
                dd($ex);
                report($ex);
                Session::flash('error', 'Something went wrong, Please try after sometimes!');
            }
            return redirect(admin_url('safety/issue/list'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', 'Something went wrong, Please try after sometimes!');
            return redirect(admin_url('safety/issue/list'));
        }
    }

    public function ExportExcel(Request $request)
    {
        try {
            $allData = $this->issue_details->exportdata();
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
            $writer = SimpleExcelWriter::streamDownload('Equipment Issue Details.xlsx')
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
            // dd($request);
            $allData = $this->issue_details->exportdata();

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
                'pagetitle' => "Equipment Issue Details",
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
            $view = view('safety.issue.export_pdf', $data);
            $html = $view->render();
            $mpdf->WriteHTML($html);
            $filename = "Equipment_Issue_Details.pdf";
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
        }
    }
    public function getEmployee(Request $request)
    {
        $deptId = $request->empId;
        $employeeList = $this->employee
            ->select('user_id', 'emp_name')
            ->where('department', decryptId($deptId))
            ->where('trash', 'NO')
            ->get();
        return response()->json($employeeList);
    }
    public function view(Request $request)
    {
        try {
            $emp_id = decryptId($request->emp_id);
            $listissuedata = $this->issue_details->getissuedata($emp_id);
            $catname= $this->category->getcatdata($listissuedata[0]->cat_id);
            $subcatname= $this->subcategory->getsubcatdata($listissuedata[0]->subcat_id);
            $viewequipdata = $this->issue_details->getEquipments($emp_id);
            $data = array(
                'listissuedata' => $listissuedata,
                'viewequipdata' => $viewequipdata,
                'catname' => $catname,
                'subcatname' => $subcatname,
            );
            return view('safety.issue.view', $data);
        } catch (Exception $error) {
            dd($error);
            report($error->getMessage());
        }
    }


    public function Pdf(Request $request)
    {
        try {
            $emp_id = decryptId($request->emp_id);
            $listissuedata = $this->issue_details->getissuedata($emp_id);
            $catname= $this->category->getcatdata($listissuedata[0]->cat_id);
            $subcatname= $this->subcategory->getsubcatdata($listissuedata[0]->subcat_id);
            $viewequipdata = $this->issue_details->getEquipments($emp_id);
            $data = array(
                'listissuedata' => $listissuedata,
                'viewequipdata' => $viewequipdata,
                'catname' => $catname,
                'subcatname' => $subcatname,
                'pagetitle' => 'Issued Equipment Details',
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
            $view = view('safety.issue.action_pdf', $data);
            $html = $view->render();
            $mpdf->WriteHTML($html);
            $filename = "Issued_Equipment_Details.pdf";
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
            dd($ex);
        }
    }
}
