<?php

namespace App\Http\Controllers\Admin\EmployeeManagement;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Spatie\SimpleExcel\SimpleExcelWriter;
use Illuminate\Support\Facades\Auth;
use Session;
use Exception;
use DataTables;
use Response;
use App\Models\Admin\EmployeeManagement\Employee;
use App\Models\User;
use App\Models\UploadLog;
use App\Models\UserRole;
use App\Models\Admin\Master\Company;
use App\Models\Admin\Master\Department;
use App\Models\Admin\Master\Location;
use App\Models\Admin\Master\Designation;
use App\Models\Admin\Master\Project;
use App\Models\Admin\Master\Unit;
use App\Models\Admin\EmployeeManagement\EmployeeType;
use Illuminate\Support\Facades\Mail;
use App\Mail\EmployeeRegisterEmail;



class EmployeeController extends Controller
{

    private $company;
    private $User;
    private $department;
    private $location;
    private $unit;
    private $uploadlog;
    private $employee;
    private $UserRole;
    private $Designation;
    private $EmployeeType;
    private $project;


    public function __construct()
    {
        $this->company = new Company();
        $this->project = new Project();
        $this->User = new User();
        $this->unit = new Unit();
        $this->location = new Location();
        $this->department = new Department();
        $this->uploadlog = new UploadLog();
        $this->employee = new Employee();
        $this->UserRole = new UserRole();
        $this->Designation = new Designation();
        $this->EmployeeType = new EmployeeType();
    }
    public function index(Request $request)
    {
        if (Auth::check()) {

            if ($request->ajax()) {
                try {
                    $data =  $this->employee->list();
                    // dd($data);
                    $datatables = Datatables::of($data['data'])
                        ->addIndexColumn()
                        ->addColumn('status', function ($row) {
                            if ($row->status == 1) {
                                $text = "<span style='color:black;background-color:orange;padding:5px 10px;cursor:pointer'  data-id='" . encryptId($row->id) . "' data-type='1'>Pending</span>";
                            } else if ($row->status == 2) {
                                $text = "<span style='color:white;background-color:green;padding:5px 10px;cursor:pointer' data-id='" . encryptId($row->id) . "' data-type = '0' >Activated<span>";
                            } else if ($row->status == 3) {
                                $text = "<span style='color:white;background-color:red;padding:5px 10px;cursor:pointer' data-id='" . encryptId($row->id) . "' data-type = '0' >De-Activated<span>";
                            }

                            return $text;
                        })
                        ->addColumn('created_at', function ($row) {
                            return Displaydateformat($row->created_at);
                        })
                        ->addColumn('action', function ($row) {
                            $btn = '';
                            if (CheckUserPermission('view')) {
                            $btn = '<a href="' . admin_url('employee/view/' . encryptId($row->id)) . '"   class="" title="View"><i class="fa-solid fa-eye"></i></a> ';
                            }
                            if (CheckUserPermission('edit')) {
                            $btn .= '<a href="' . admin_url('employee/edit/' . encryptId($row->id)) . '" class=" " title="Edit"><i class="fa-solid fa-pen-to-square text-info"></i> ';
                            }
                            $btn .= '<a href="' . admin_url('employee/list/' . encryptId($row->id)) . '" class="emplStatus">
                                        <i class="fa-solid fa-user-check" style="color:green;"></i>
                                        </a>';
                            if (CheckUserPermission('delete')) {
                            $btn .= '<a href="javascript:void(0);"  data-id="' . encryptId($row->user_id) . '"  data-login_id="' . encryptId($row->login_id) . '" class="recordDelete1" title="Delete"><i class="fa-solid fa-trash text-danger" ></i></i></a> ';
                            return $btn;
                            }
                        })
                        ->rawColumns(['action', 'created_date', 'created_by', 'status'])
                        ->setFilteredRecords($data['filter_records'])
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
        $roleList  = $this->UserRole->select('id', 'role_name')->where('status', '1')->get();
        $companyList  = $this->company->where('status', '1')->get();
        $projectList  = $this->project->where('status', '1')->get();
        $designationList  = $this->Designation->select('id', 'designation_name')->where('status', '1')->get();
        $data = array(
            'companyList' => $companyList,
            'projectList' => $projectList,
            'roleList' => $roleList,
            'designationList' => $designationList,
            'company' => $request->get('company'),
            'location' => $request->get('location'),
            'unit' => $request->get('unit'),
            'department' => $request->get('department'),
            'start_date' => $request->get('start_date'),
            'end_date' => $request->get('end_date'),
            'delete_url' => admin_url('employee/delete')
        );
        return view('admin.employee.list', $data);
    }

    public function Add(Request $request)
    {
        try {
            $roleList  = $this->UserRole->select('id', 'role_name')->where('status', '1')->get();
            $designationList  = $this->Designation->select('id', 'designation_name')->where('status', '1')->get();
            $companyList  = $this->company->select('id', 'company_name')->where('status', '1')->get();
            $projectList  = $this->project->select('id', 'project_name')->where('status', '1')->get();
            $locationList  = $this->location->select('id', 'location_name')->where('status', '1')->get();
            $unitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
            $employeetype  = $this->EmployeeType->select('id', 'employee_type')->where('status', '1')->get();
            $data = array(
                'roleList' => $roleList,
                'designationList' => $designationList,
                'companyList' => $companyList,
                'projectList' => $projectList,
                'locationList' => $locationList,
                'unitList' => $unitList,
                'employeetype' => $employeetype,
            );
            return view('admin.employee.add', $data);
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function Store(Request $request)
    {
        try {
            $rules = [
                'emp_id' => 'required',
                'emp_name' => 'required|string|max:255',
                'employee_type' => 'required',
                'gender' => 'required',
                'email' => 'required|email|max:255',
                'dob' => 'required',
                'joining_date' => 'required',
                'experience' => 'required',
                'phone_number' => 'required|digits:10',
                'nationality' => 'required',
                'role' => 'required',
                'designation' => 'required',
                'company_id' => 'required',
                'project_id' => 'required',
                'location_id' => 'required',
                'unit_id' => 'required',
                'department_name' => 'required',
            ];
            $messages = [
                'emp_id.required' => 'Please Enter Employee ID',
                'emp_name.required' => 'Please Enter Employee Name ',
                'emp_name.string' => 'Employee name must be a string.',
                'employee_type.required' => 'Please Select Employee Typ ',
                'gender.required' => 'Please Select Gender',
                'email.required' => 'Please Enter Email',
                'email.email' => 'Email must be a valid email address.',
                'dob.required' => 'Please Enter Date of Birth',
                'joining_date.required' => 'Please Enter Joining Date',
                'experience.required' => 'Please Enter Experience',
                'phone_number.required' => 'Please Enter Phone Number',
                'phone_number.digits' => 'Phone number must be exactly 10 digits.',
                'nationality.required' => 'Please Select Nationality',
                'role.required' => 'Please Select Role',
                'designation.required' => 'Please Select Designation',
                'company_id.required' => 'Please Select Company',
                'project_id.required' => 'Please Select Project',
                'location_id.required' => 'Please Select Location',
                'unit_id.required' => 'Please Select Unit',
                'department_name.required' => 'Please Enter Department Name',
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {

                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $newUser = $this->User->store();

                $employee = $this->employee->store($newUser->id);
                // dd($employee);
                Session::flash('success', 'Your data has been created successfully!');
            } catch (Exception $ex) {
                dd($ex);
                report($ex);
                Session::flash('error', 'Something went wrong, Please try after sometimes!');
            }
            return redirect(admin_url('employee/list'));
        } catch (Exception $ex) {
            Session::flash('error', 'Something went wrong, Please try after sometimes!');
            return redirect(admin_url('employee/list'));
        }
    }
    public function Delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->User->deleterecord($id);
            $this->employee->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => 'Emplopyee deleted successfully'], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => 'Please try after some time'], 406);
        }
    }
    public function list(Request $request, $departmentId)
    {
        $departmentId = decryptId($departmentId);
        $id = decryptId($request->id);
        $department = $this->department->ajaxList($departmentId, $id);

        return response()->json($department);
    }
    public function View(Request $request)
    {
        try {
            $id = decryptId($request->id);
            if (Auth::check()) {
                $employee = $this->employee->selectOne($id);
                $data = array(
                    'employee' => $employee,
                );
            }
            return view('admin.employee.view', $data);
        } catch (Exception $ex) {
            report($ex);
        }
    }

    public function Edit(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $employee = $this->employee->find($id);
            $companyList  = $this->company->select('id', 'company_name')->where('status', '1')->get();
            $projectList  = $this->project->select('id', 'project_name')->where('status', '1')->get();
            $userrole  = $this->UserRole->select('id', 'role_name')->where('status', '1')->get();
            $designation = $this->Designation->select('id', 'designation_name')->where('status', '1')->get();
            $employeetype = $this->EmployeeType->select('id', 'employee_type')->where('status', '1')->get();
            $data = array(
                'companyList' => $companyList,
                'projectList' => $projectList,
                'employee' => $employee,
                'userrole' => $userrole,
                'designation' => $designation,
                'employeetype' => $employeetype,
            );
            return view('admin.employee.edit', $data);
        } catch (Exception $error) {
            report($error->getMessage());
        }
    }
    public function Update(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $rules = [
                'emp_id' => 'required',
                'emp_name' => 'required|string|max:255',
                'employee_type' => 'required',
                'gender' => 'required',
                'email' => 'required|email|max:255',
                'dob' => 'required',
                'joining_date' => 'required',
                'experience' => 'required',
                'phone_number' => 'required|digits:10',
                'nationality' => 'required',
                'role' => 'required',
                'designation' => 'required',
                'company' => 'required',
                'location' => 'required',
                'unit' => 'required',
                'department' => 'required',
                'project' => 'required',
            ];
            $messages = [
                'emp_id.required' => 'Please Enter Employee ID',
                'emp_name.required' => 'Please Enter Employee Name ',
                'emp_name.string' => 'Employee name must be a string.',
                'employee_type.required' => 'Please Select Employee Typ ',
                'gender.required' => 'Please Select Gender',
                'email.required' => 'Please Enter Email',
                'email.email' => 'Email must be a valid email address.',
                'dob.required' => 'Please Enter Date of Birth',
                'joining_date.required' => 'Please Enter Joining Date',
                'experience.required' => 'Please Enter Experience',
                'phone_number.required' => 'Please Enter Phone Number',
                'phone_number.digits' => 'Phone number must be exactly 10 digits.',
                'nationality.required' => 'Please Select Nationality',
                'role.required' => 'Please Select Role',
                'designation.required' => 'Please Select Designation',
                'company.required' => 'Please Select Company',
                'project.required' => 'Please Select Project',
                'location.required' => 'Please Select Location',
                'unit.required' => 'Please Select Unit',
                'department.required' => 'Please Enter Department Name',
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            $userdataUpdate =  $this->User->userUpdate($id);
            $employee =  $this->employee->updates($id);
            Session::flash('success', 'Your data has been updated successfully!');
            return redirect(admin_url('employee/list'));
        } catch (Exception $ex) {
            report($ex);
            Session::flash('error', 'Something went wrong, Please try after sometimes!');
            return redirect(admin_url('employee/list'));
        }
    }
    public function ExportExcel(Request $request)
    {
        try {
            $allData = $this->employee->exportdata();
            // dd($allData);
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', 'No data found');
            }
            $header = [
                __("common.sno"),
                'Employee Id',
                'Employee Name',
                __("common.company_name"),
                __("common.loc_name"),
                __("common.unit_name"),
                __("common.dept_name"),
                'Project Name',
                'User Role',
                'Designation',
                __("common.status"),
                __("common.created_date"),
            ];
            $i = 1;
            foreach ($allData as $data) {
                $export = [];
                $export[] =  $i;
                $export[] =  $data->emp_id;
                $export[] =  $data->emp_name;
                $export[] =  $data->company_name;
                $export[] =  $data->location_name;
                $export[] =  $data->unit_name;
                $export[] =  $data->department_name;
                $export[] =   $data->project_name;
                $export[] =   $data->role_name;
                $export[] =   $data->designation_name;
                $export[] = $data->status == 1 ? 'Pending' : ($data->status == 2 ? 'Active' : ($data->status == 3 ? 'De-Active' : 'Unknown'));
                $export[] =  Displaydateformat($data->created_at);
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload('Employee Master.xlsx')
                ->addHeader($header)
                ->addRows(
                    $exportData
                );
        } catch (Exception $ex) {

            report($ex);
        }
    }
    public function ExportPdf(Request $request)
    {
        try {


            $allData = $this->employee->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', 'No data found');
            }
              $header = [
                __("common.sno"),
                'Employee Id',
                'Employee Name',
                __("common.company_name"),
                __("common.loc_name"),
                __("common.unit_name"),
                __("common.dept_name"),
                'Project Name',
                'User Role',
                'Designation',
                __("common.status"),
                __("common.created_date"),
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => "Employee Details",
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
            // $mpdf->SetWatermarkImage(public_path('assets/images/logo-img.png'), 0.2, [100, 100], 'F');
            // $mpdf->showWatermarkImage = true;
            $mpdf->SetWatermarkText("NEOEHS", 0.2, 45);
            $mpdf->showWatermarkText = true;
            $view = view('admin.employee.pdf', $data);
            $html = $view->render();
            $mpdf->WriteHTML($html);
            $filename = "Employee Master.pdf";
            $mpdf->Output($filename, 'I');
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function Uniquecheck(Request $request)
    {
        if ($request->ajax()) {
            $emp_id = $request->emp_id;
            $id = $request->id;
            $email = $request->email;
            if ($id == '') {
                $record = $this->employee->uniqueCheck($emp_id, $email);
            } else {
                $id = decryptId($id);
                $record = $this->employee->ExistuniqueCheck($emp_id, $id, $email);
            }
            if ($record->count()) {
                return Response::json(false);
            }
            return response()->json(true);
        }
    }

    public function getEmployee(Request $request)
    {
        $employeeList = $this->employee
            ->where('id', decryptId($request->id))
            ->where('trash', 'NO')
            ->first();
        $employeeType = getEmployeetype($employeeList->employee_type);
        $employeeDesignation = getUserdesignation($employeeList->designation);
        $employeeList->employee_type  = $employeeType;
        $employeeList->designation  = $employeeDesignation;

        return response()->json($employeeList);
    }

    public function getDeptHead(Request $request)
    {
        // dd('hi');
        $employeeList = $this->employee
            ->where('user_role', '14')
            ->where('department', $request->id)
            ->where('status', '2')
            ->where('trash', 'NO')
            ->get();
        // dd($employeeList);
        return response()->json($employeeList);
    }

    public function getReviewer(Request $request)
    {
        // dd('hi');
        $employeeList = $this->employee
            ->where('user_role', '15')
            ->where('company', decryptId($request->id))
            ->where('status', '2')
            ->where('trash', 'NO')
            ->get();
        // dd($employeeList);
        return response()->json($employeeList);
    }
    public function employeeActivate(Request $request)
    {
        $id = $request->id;

        try {
            $this->employee->employeeActivate($id);
            $this->User->activatepassword($id);
            $employeedata = $this->User->where('emp_id', $id)->first();
            // dd($employeedata);
            $details = [
                'username' => $employeedata->username,
                'emp_id' => $employeedata->emp_id,
                'created_at' => $employeedata->created_at,
                'email' => $employeedata->email,
                'password_text' =>$employeedata->password_text,
            ];
            $Registration_email = getUsertableemail([$details['emp_id']]);
            // dd($Registration_email);
            Mail::to($Registration_email[0])
                ->queue(new EmployeeRegisterEmail($details));            // Mail::to($Registration_email)
            // ->queue((new EmployeeRegisterEmail($details))->onQueue('high'));
            // Mail::to($Registration_email)
            // ->queue((new EmployeeRegisterEmail($details))->onQueue('email'));
            // dd("dfgdf");
            return response()->json(['status' => 'success', 'msg' => 'Employee Activated'], 200);
        } catch (Exception $ex) {
            dd($ex);
            // return response()->json(['status' => 'error', 'msg' => 'Please try after some time'], 406);
        }
    }
    public function employeedeActivate(Request $request)
    {
        $id = $request->id;
        // dd( $id);
        try {
            $this->employee->employeedeActivate($id);

            $this->User->userActivate($id);

            return response()->json(['status' => 'success', 'msg' => 'Employee De-Activated'], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => 'Please try after some time'], 406);
        }
    }
    public function passwordstore(Request $request)
    {
        try {
            $id = $request->id;
            $rules = [
                'password' => 'required',
                'confirm_password' => 'required',
            ];
            $messages = [
                'password.required' => 'Please Enter Password',
                'confirm_password.required' => 'Please Enter Confirm Password',
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $newUser = $this->User->passwordstore($id);
                Session::flash('success', 'Your data has been Upadated successfully!');
                return redirect(admin_url('employee/list'));
            } catch (Exception $ex) {
                report($ex);
                Session::flash('error', 'Something went wrong, Please try after sometimes!');
            }
            return redirect(admin_url('employee/list'));
        } catch (Exception $ex) {
            Session::flash('error', 'Something went wrong, Please try after sometimes!');
            return redirect(admin_url('employee/list'));
        }
    }
}
