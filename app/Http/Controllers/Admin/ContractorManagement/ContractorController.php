<?php

namespace App\Http\Controllers\Admin\ContractorManagement;

use Response;
use Exception;
use App\Models\Admin\Master\Unit;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Mail\ContractorEmail;
use App\Models\Admin\Master\Company;
use App\Models\Admin\Master\Location;
use App\Models\UserRole;
use App\Models\Admin\Master\Designation;

use App\Models\Admin\EmployeeManagement\EmployeeType;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;
use App\Models\Contractor\Competency;
use App\Models\Contractor\Contractor;
use Illuminate\Support\Facades\Session;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;
use Spatie\SimpleExcel\SimpleExcelWriter;
use App\Models\User;
use App\Mail\ContractorActivationEmail;
class ContractorController extends Controller
{
    private $company;
    private $location;
    private $unit;
    private $contractor;
    private $competency;
    private $UserRole;
    private $Designation;
    private $EmployeeType;
    private $User;

    public function __construct()
    {
        $this->company = new Company();
        $this->unit = new Unit();
        $this->location = new Location();
        $this->contractor = new Contractor();
        $this->competency = new Competency();
        $this->UserRole = new UserRole();
        $this->Designation = new Designation();
        $this->EmployeeType = new EmployeeType();
        $this->User = new User();
    }
    public function index(Request $request)
    {
        $id = decryptId($request->id);
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data =  $this->contractor->list();
                    $datatables = Datatables::of($data['data'])
                        ->addIndexColumn()
                         ->addColumn('created_at', function ($row) {
                            return Displaydateformat($row->created_at);
                        })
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
                        ->addColumn('action', function ($row) {
                            $btn = '';
                            if (CheckUserPermission('view')) {
                                $btn = '<a href="' . admin_url('contractor/view/' . encryptId($row->id)) . '"   class="" title="View"><i class="fa-solid fa-eye"></i></a> ';
                            }
                            if (CheckUserPermission('edit')) {
                                $btn .= '<a href="' . admin_url('contractor/edit/' . encryptId($row->id)) . '" class=" " title="Edit"><i class="fa-solid fa-pen-to-square text-info"></i> ';
                            }
                              $btn .= '<a href="' . admin_url('contractor/list/' . encryptId($row->id)) . '" class="emplStatus">
                                        <i class="fa-solid fa-user-check" style="color:green;"></i>
                                        </a>';
                            if (CheckUserPermission('delete')) {
                                $btn .= '<a href="javascript:void(0);"  data-id="' . encryptId($row->id) . '"  data-login_id="' . encryptId($row->login_id) . '" class="recordDelete1" title="Delete"><i class="fa-solid fa-trash text-danger" ></i></i></a> ';
                                return $btn;
                            }

                        })
                        ->rawColumns(['action','created_at','status'])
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
        $companyList  = $this->company->where('status', '1')->get();
        $data = array(
            'companyList' => $companyList,
            'company' => $request->get('company'),
            'location' => $request->get('location'),
            'unit' => $request->get('unit'),
            'department' => $request->get('department'),
            'start_date' => $request->get('start_date'),
            'end_date' => $request->get('end_date'),
            'delete_url' =>  admin_url('contractor/deleteall')
        );
        return view('contractor.list', $data);
    }
    public function Add()
    {
        try {
            $roleList  = $this->UserRole->select('id', 'role_name')->where('status', '1')->get();
            $designationList  = $this->Designation->select('id', 'designation_name')->where('status', '1')->get();
            $companyList  = $this->company->select('id', 'company_name')->where('status', '1')->get();
            $locationList  = $this->location->select('id', 'location_name')->where('status', '1')->get();
            $unitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
            $employeetype  = $this->EmployeeType->select('id', 'employee_type')->where('status', '1')->get();
            $data = array(
                'roleList' => $roleList,
                'designationList' => $designationList,
                'companyList' => $companyList,
                'locationList' => $locationList,
                'unitList' => $unitList,
                'employeetype' => $employeetype,
            );
            return view('contractor.add', $data);
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function Store(Request $request)
    {
        try {
            $rules = [
                'cont_id' => 'required|numeric',
                'cont_name' => 'required|string|max:255',
                'cont_gender' => 'required|in:Male,Female,Other',
                'cont_dob' => 'required|date',
                'cont_email_id' => 'required|email|max:255',
                'cont_phone_no' => 'required|digits_between:10,15',
                'cont_special' => 'required|string|max:255',
                'cont_designation' => 'required|string|max:255',
                'cont_id_type' => 'required|string|max:255',
                'cont_id_number' => 'required|string|max:255',
                'cont_address' => 'required|string|max:255',
                'cont_city' => 'required|string|max:255',
                'cont_country' => 'required|string|max:255',
                'cont_postal_code' => 'required|string|max:10',
                'cont_nationality' => 'required|string|max:255',
                'cont_company' => 'required|string|max:255',
                'cont_location' => 'required|string|max:255',
                'cont_unit' => 'required|string|max:255',
                'cont_dept' => 'required|string|max:255',
                'cert_name' => 'required|string|max:255',
                'cert_start_date' => 'required|date',
                'cert_end_date' => 'required|date|after_or_equal:cert_start_date',
                'cert_status' => 'required|in:Y,N',
                'competency_certi' => 'required|array',
                'competency_certi.*' => 'mimes:jpg,jpeg,png,pdf|max:2048',
            ];
            $messages = [
                'cont_id.required' => 'Contractor ID is required.',
                'cont_name.required' => 'Contractor name is required.',
                'cont_gender.required' => 'Please select the gender.',
                'cont_dob.required' => 'Please provide the date of birth.',
                'cont_email_id.required' => 'Email ID is required.',
                'cont_phone_no.required' => 'Phone number is required.',
                'cont_phone_no.digits_between' => 'Phone number must be between 10 and 15 digits.',
                'cont_special.required' => 'Specialization is required.',
                'cont_designation.required' => 'Designation is required.',
                'cont_id_type.required' => 'ID type is required.',
                'cont_id_number.required' => 'ID number is required.',
                'cont_address.required' => 'Address is required.',
                'cont_city.required' => 'City is required.',
                'cont_country.required' => 'Country is required.',
                'cont_postal_code.required' => 'Postal code is required.',
                'cont_nationality.required' => 'Nationality is required.',
                'cont_company.required' => 'Company is required.',
                'cont_location.required' => 'Location is required.',
                'cont_unit.required' => 'Unit is required.',
                'cont_dept.required' => 'Department is required.',
                'cert_name.required' => 'Competency Certificate Name is required.',
                'cert_start_date.required' => 'Start Date is required.',
                'cert_end_date.required' => 'End Date is required.',
                'cert_end_date.after_or_equal' => 'End Date must be on or after the Start Date.',
                'cert_status.required' => 'Please select the status.',
                'competency_certi.required' => 'Please upload at least one competency certificate.',
                'competency_certi.*.mimes' => 'Only JPG, JPEG, PNG, and PDF files are allowed.',
                'competency_certi.*.max' => 'Each file must not exceed 2MB.',
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $newUser = $this->User->contactorstore();
                $contractor = $this->contractor->store($newUser->id);
                $contractor_id = $contractor->id;
                $file = $request->file('competency_certi');
                $file2 = $request->file('other_competency_certi');
                $destinationPath = storage_path('app/public/contractors');
                if (!File::exists($destinationPath)) {
                    File::makeDirectory($destinationPath, 0777, true);
                }

                // Loop 1
                if ($file && is_array($file)) {
                    foreach ($file as $files) {
                        $fileName = Str::uuid()->toString() . '.' . $files->getClientOriginalExtension();
                        $fileExt  = $files->getClientOriginalExtension();
                        $fileSize = $files->getSize();
                        $files->move($destinationPath, $fileName);
                        $filePath = 'storage/contractors/' . $fileName;
                        $this->competency->store_certident($contractor_id, $fileName, $fileExt, $fileSize, $filePath);
                    }
                }

                // Loop 2
                if ($file2 && is_array($file2)) {
                    foreach ($file2 as $index => $files2) {
                        $fileName = Str::uuid()->toString() . '.' . $files2->getClientOriginalExtension();
                        $fileExt  = $files2->getClientOriginalExtension();
                        $fileSize = $files2->getSize();
                        $files2->move($destinationPath, $fileName);
                        $filePath = 'storage/contractors/' . $fileName;
                        $this->competency->store_othercertident($contractor_id, $index, $fileName, $fileExt, $fileSize, $filePath);
                    }
                }

                // mail
                $details = [
                    'id' => $contractor->id,
                    'cont_name' => $contractor->cont_name,
                    'cont_company' => $contractor->cont_company,
                    'cont_location' => $contractor->cont_location,
                    'cont_unit' => $contractor->cont_unit,
                    'cont_dept' => $contractor->cont_dept,
                    'created_by' => $contractor->created_by,
                    'created_at' => $contractor->created_at,
                ];
                $officer_email = getcontractoremail($details['id']);
                // dd($officer_email);
                Mail::to($officer_email)->queue(new ContractorEmail($details));
                // Notification
                $notfid = $details['id'];
                $message = 'New Contractor has been created';
                $img = asset('assets/images/notifcation.png');
                $notificationData = array(
                    'notification_type' => 2,
                    'module_type' => 2,
                    'notification_message' => $message,
                    'mobile_notification' => json_encode(value: array(
                        'title' => $message,
                        'message' => getUsername($details['created_by']) . ' has created a New Contractor on ' . displaydateformat($details['created_at']),
                        'icon' => $img,
                        'module' => 2,
                        'style' => 'font-size: 1rem;'
                    )),
                    'web_link' => admin_url('contractor/edit/' . encryptId($notfid)),
                    'assigned_user' =>  Auth::id(),
                    'created_by' => Auth::id(),
                );
                notificationSave($notificationData);
                if (!$file && !$file2) {
                    throw new Exception("No competency certificate files uploaded.");
                }
                Session::flash('success', 'Your data has been created successfully!');
            } catch (Exception $ex) {
                dd($ex);
                Session::flash('error', 'Something went wrong, Please try after sometimes!');
            }
            return redirect(admin_url('contractor/list'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', 'Something went wrong, Please try after sometimes!');
            return redirect(admin_url('contractor/list'));
        }
    }
    public function Uniquecheck(Request $request)
    {
        if ($request->ajax()) {
            $cont_id = $request->cont_id;
            $cont_email_id = $request->cont_email_id;
            $id = $request->id;
            if ($id == '') {
                $record = $this->contractor->uniqueCheck($cont_id, $cont_email_id);
            } else {
                $id = decryptId($id);
                $record = $this->contractor->ExistuniqueCheck($cont_id, $cont_email_id, $id);
            }
            if ($record->count()) {
                return Response::json(false);
            }

            return response()->json(true);
        }
    }

    public function Edit(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $contractor = $this->contractor->find($id);
            $certificates = $this->competency->get_competency($id);
            $companyList  = $this->company->select('id', 'company_name')->where('status', '1')->get();
            $data = [
                'companyList' => $companyList,
                'contractor' => $contractor,
                'competencyCertificates' => $certificates['competencyCertificates'],
                'otherCertificates' => $certificates['otherCertificates'],
            ];

            return view('contractor.edit', $data);
        } catch (Exception $error) {
            report($error->getMessage());
        }
    }
    public function Update(Request $request)
    {
        // dd($request);
        // dd($request->all(), $request->file('competency_certi'));

        try {
            $contractor_id = decryptId($request->contractor_id);
            $user_id = $request->user_id;
            $rules = [
                'cont_id' => 'required|numeric',
                'cont_name' => 'required|string|max:255',
                'cont_gender' => 'required|in:Male,Female,Other',
                'cont_dob' => 'required|date',
                'cont_email_id' => 'required|email|max:255',
                'cont_phone_no' => 'required|digits_between:10,15',
                'cont_special' => 'required|string|max:255',
                'cont_designation' => 'required|string|max:255',
                'cont_id_type' => 'required|string|max:255',
                'cont_id_number' => 'required|string|max:255',
                'cont_address' => 'required|string|max:255',
                'cont_city' => 'required|string|max:255',
                'cont_country' => 'required|string|max:255',
                'cont_postal_code' => 'required|string|max:10',
                'cont_nationality' => 'required|string|max:255',
                'cont_company' => 'required|string|max:255',
                'cont_location' => 'required|string|max:255',
                'cont_unit' => 'required|string|max:255',
                'cont_dept' => 'required|string|max:255',
            ];
            $messages = [
                'cont_id.required' => 'Contractor ID is required.',
                'cont_name.required' => 'Contractor name is required.',
                'cont_gender.required' => 'Please select the gender.',
                'cont_dob.required' => 'Please provide the date of birth.',
                'cont_email_id.required' => 'Email ID is required.',
                'cont_phone_no.required' => 'Phone number is required.',
                'cont_phone_no.digits_between' => 'Phone number must be between 10 and 15 digits.',
                'cont_special.required' => 'Specialization is required.',
                'cont_designation.required' => 'Designation is required.',
                'cont_id_type.required' => 'ID type is required.',
                'cont_id_number.required' => 'ID number is required.',
                'cont_address.required' => 'Address is required.',
                'cont_city.required' => 'City is required.',
                'cont_country.required' => 'Country is required.',
                'cont_postal_code.required' => 'Postal code is required.',
                'cont_nationality.required' => 'Nationality is required.',
                'cont_company.required' => 'Company is required.',
                'cont_location.required' => 'Location is required.',
                'cont_unit.required' => 'Unit is required.',
                'cont_dept.required' => 'Department is required.',
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            $userdataUpdate =  $this->User->contactorUpdate($user_id);
            $this->contractor->updatecontractor($contractor_id);
            $file = $request->file('competency_certi');
            // dd($request->file('competency_certi'));
            $destinationPath = storage_path('app/public/contractors');
            if (!File::exists($destinationPath)) {
                File::makeDirectory($destinationPath, 0777, true);
            }
            if ($file) {
                foreach ($file as $files) {
                    $fileName = Str::uuid()->toString() . '.' . $files->getClientOriginalExtension();
                    $fileExt = $files->getClientOriginalExtension();
                    $fileSize = $files->getSize();
                    $files->move($destinationPath, $fileName);
                    $filePath = 'storage/contractors/' . $fileName;
                    $this->competency->update_certident($contractor_id, $fileName, $fileExt, $fileSize, $filePath);
                }
            } else {
                $this->competency->updatecertident_dataonly($contractor_id);
            }
            $otherCerts = $request->only(['id', 'other_cert_name', 'other_cert_start_date', 'other_cert_end_date', 'other_competency_certi']);
            $otherFiles = $request->file('other_competency_certi');
            $certNames = $otherCerts['other_cert_name'] ?? [];
            $startDates = $otherCerts['other_cert_start_date'] ?? [];
            $endDates = $otherCerts['other_cert_end_date'] ?? [];
            $certIds = $otherCerts['id'] ?? [];
            foreach ($certNames as $index => $certName) {
                $fileName = $filePath = $fileExt = $fileSize = null;
                if (isset($otherFiles[$index])) {
                    $file = $otherFiles[$index];
                    $fileName = Str::uuid() . '.' . $file->getClientOriginalExtension();
                    $fileExt = $file->getClientOriginalExtension();
                    $fileSize = $file->getSize();
                    $file->move($destinationPath, $fileName);
                    $filePath = 'storage/contractors/' . $fileName;
                }
                $compCertId = $certIds[$index] ?? null;
                if (!empty($compCertId)) {
                    $this->competency->update_othercertident($contractor_id, $index, $compCertId, $certName, $fileName, $fileExt, $fileSize, $filePath, $startDates, $endDates);
                } else {
                    $this->competency->store_othercertident($contractor_id, $index, $fileName, $fileExt, $fileSize, $filePath);
                }
            }
            // $delete_ids = $request->input('delete_ids');
            // if (!empty($delete_ids)) {
            //     foreach ($delete_ids as $id) {
            //         $this->competency->deleteonerecord($id); // Call the delete function for each ID
            //     }
            // }
            Session::flash('success', 'Your data has been updated successfully!');
            return redirect(admin_url('contractor/list'));
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
            Session::flash('error', 'Something went wrong, Please try after sometimes!');
            return redirect(admin_url('contractor/list'));
        }
    }
    public function view(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $contractor = $this->contractor->selectOne($id);
            $certificates = $this->competency->view($id);
            $data = array(
                'contractor' => $contractor,
                'competencyCertificates' => $certificates['competencyCertificates'],
                'otherCertificates' => $certificates['otherCertificates'],
            );
            // dd($certificates['competencyCertificates']);
            return view('contractor.view', $data);
        } catch (Exception $error) {
            report($error->getMessage());
        }
    }
    public function deleteone(Request $request)
    {
        try {

            $id = $request->input('id');
            if ($id) {
                $this->competency->deleteonerecord($id);
                return response()->json(['status' => 'success', 'msg' => 'Contractor deleted successfully'], 200);
            } else {
                return response()->json(['status' => 'error', 'msg' => 'Contractor not found'], 404);
            }
        } catch (\Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => 'An error occurred. Please try again later.'], 500);
        }
    }
    public function deleteall(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $Contractor=$this->contractor->find($id);
            $this->User->ContractorDeActivate($Contractor->user_id);
            $this->contractor->deleteallrecord($id);
            $this->competency->deleteallrecord($id);
            return response()->json(['status' => 'success', 'msg' => 'Contractor deleted successfully'], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => 'Please try after some time'], 406);
        }
    }
    public function ExportExcel(Request $request)
    {
        try {
            $allData = $this->contractor->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', 'No data found');
            }
            $header = [
                __("common.sno"),
                __("common.contract_name"),
                __("common.contract_id"),
                __("common.company_name"),
                __("common.loc_name"),
                __("common.unit_name"),
                __("common.dept_name"),
                __("common.status"),
                __("common.created_date"),
            ];

            $i = 1;
            foreach ($allData as $data) {
                $export = [];
                $export[] =  $i;
                $export[] =  $data->cont_id;
                $export[] =  $data->cont_name;
                $export[] =  getCompanyname($data->cont_company);
                $export[] =  getLocationname($data->cont_location);
                $export[] =  getUnitname($data->cont_unit);
                $export[] =  getDepartment($data->cont_dept);
                $export[] = $data->status == 1 ? 'Pending' : ($data->status == 2 ? 'Active' : ($data->status == 3 ? 'De-Active' : 'Unknown'));
                $export[] =  Displaydateformat($data->created_at);
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload('Contractor.xlsx')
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
            $allData = $this->contractor->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', 'No data found');
            }
            $header = [
                __("common.sno"),
                'Contractor Id',
                'Contractor Name',
                __("common.company_name"),
                __("common.loc_name"),
                __("common.unit_name"),
                __("common.dept_name"),
                __("common.status"),
                __("common.created_date"),
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => "Contractor Details",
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
            $view = view('contractor.pdf', $data);
            $html = $view->render();
            $mpdf->WriteHTML($html);
            $filename = "Contractor Data.pdf";
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
            dd($ex);
        }
    }

      public function getContractor(Request $request)
    {
        $contractorList = $this->contractor
            ->where('id', decryptId($request->id))
            ->where('trash', 'NO')
            ->first();
        return response()->json($contractorList);
    }
     public function contractorActivate(Request $request)
    {
        $id = $request->login_id;
        try {
            $this->contractor->ContractorActivate($id);
            $this->User->contractoractivatepassword($id);
            $Contractordata = $this->User->where('id', $id)->first();
            $details = [
                'username' => $Contractordata->username,
                'emp_id' => $Contractordata->emp_id,
                'user_id' => $request->login_id,
                'created_at' => $Contractordata->created_at,
                'email' => $Contractordata->email,
                'password_text' =>$Contractordata->password_text,
            ];
            $Registration_email = getUseremail([$details['user_id']]);
            Mail::to($Registration_email)
                ->queue(new ContractorActivationEmail($details));
            return response()->json(['status' => 'success', 'msg' => 'Contractor Activated'], 200);
        } catch (Exception $ex) {
            dd($ex);
            return response()->json(['status' => 'error', 'msg' => 'Please try after some time'], 406);
        }
    }

        public function contractorDeActivate(Request $request)
    {
        $id = $request->login_id;
        try {
            $this->contractor->ContractorDeActivate($id);
            $this->User->ContractorDeActivate($id);
            return response()->json(['status' => 'success', 'msg' => 'Contractor De-Activated'], 200);
        } catch (Exception $ex) {
            dd( $ex);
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
                $newUser = $this->User->contractorpasswordupdate($id);
                Session::flash('success', 'Your data has been Upadated successfully!');
                return redirect(admin_url('contractor/list'));
            } catch (Exception $ex) {
                report($ex);
                Session::flash('error', 'Something went wrong, Please try after sometimes!');
            }
            return redirect(admin_url('contractor/list'));
        } catch (Exception $ex) {
            Session::flash('error', 'Something went wrong, Please try after sometimes!');
            return redirect(admin_url('contractor/list'));
        }
    }
}
