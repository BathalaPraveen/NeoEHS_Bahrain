<?php

namespace App\Http\Controllers\Training_Management;


use Exception;
use DataTables;
use Session;
use DateTime;
use Response;

use App\Models\Admin\Master\Unit;
use Illuminate\Http\Request;
use App\Models\Admin\Master\Company;
use Illuminate\Support\Carbon;
use App\Models\Admin\Master\Location;
use App\Models\Training_Management\Master\ppe;
use App\Models\UserRole;
use App\Models\Training_Management\Visitor;
use App\Models\Admin\Master\Designation;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Spatie\SimpleExcel\SimpleExcelWriter;
use App\Models\Admin\Employee;
use App\Models\Training_Management\VisitorEmployee;

class VisitorController extends Controller
{
    private $company;
    private $location;
    private $unit;
    private $UserRole;
    private $Designation;
    private $employee;
    private $visitor;
    private $visitor_details;

    private $ppe;


    public function __construct()
    {

        $this->company = new Company();
        $this->unit = new Unit();
        $this->location = new Location();
        $this->UserRole = new UserRole();
        $this->Designation = new Designation();
        $this->employee = new Employee();
        $this->visitor = new Visitor();
        $this->ppe = new PPE();
        $this->visitor_details = new VisitorEmployee();
    }
    public function index(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data =  $this->visitor->list($request);
                    $datatables = Datatables::of($data['data'])
                        ->addIndexColumn()
                        ->addColumn('vst_report_datetime', function ($row) {
                            return Displaydatetimeformat($row->vst_report_datetime);
                        })
                        ->addColumn('vst_start_date', function ($row) {
                            return Displaydateformat($row->vst_start_date);
                        })
                        ->addColumn('vst_end_date', function ($row) {
                            return Displaydateformat($row->vst_end_date);
                        })


                        ->addColumn('status', function ($row) {

                            $visitor_status = config('visitor_status');

                            $current_date = now()->toDateString();
                            $start_date   = $row->vst_start_date;
                            $end_date     = $row->vst_end_date;
                            $is_edit = 1;

                            $stat = $row->vst_app_status;

                            if ($stat == 0) {
                                $status = $visitor_status[0];
                            } elseif ($start_date && $start_date > $current_date) {
                                $status = $visitor_status[1];
                            } elseif ($start_date && $end_date && $current_date >= $start_date && $current_date <= $end_date) {
                                $status = $visitor_status[4];
                            } elseif ($end_date && $current_date > $end_date) {
                                $status = $visitor_status[3];
                                $is_edit = 0;
                            } else {
                                $status = $visitor_status[2];
                            }

                            return $status;
                        })

                        ->addColumn('action', function ($row) {
                            $visitor_status = config('visitor_status');

                            $current_date = now()->toDateString();
                            $start_date   = $row->vst_start_date;
                            $end_date     = $row->vst_end_date;
                            $is_edit = 1;

                            $stat = $row->vst_app_status;

                            if ($stat == 0) {
                                $status = $visitor_status[0];
                            } elseif ($start_date && $start_date > $current_date) {
                                $status = $visitor_status[1];
                            } elseif ($start_date && $end_date && $current_date >= $start_date && $current_date <= $end_date) {
                                $status = $visitor_status[4];
                            } elseif ($end_date && $current_date > $end_date) {
                                $status = $visitor_status[3];
                                $is_edit = 0;
                            } else {
                                $status = $visitor_status[2];
                            }


                            $btn = '';
                            if (CheckUserPermission('view')) {
                                $btn .= ' <a href="' . admin_url('trng/visitor/view/' . encryptId($row->vst_auto_id)) . '" class="" title="View">
                                <i class="fa-solid fa-eye"></i>
                                </a>';
                            }
                            if (CheckUserPermission('edit') && ($is_edit == 1)) {
                                $btn .= '<a href="' . admin_url('trng/visitor/edit/' . encryptId($row->vst_auto_id)) . '" class=" " title="Edit"><i class="fa-solid fa-pen-to-square text-info"></i> ';
                            }
                            if (CheckUserPermission('delete')) {
                                $btn .= '<a href="javascript:void(0);" class="recordDelete1" data-id="' . encryptId($row->vst_auto_id) . '" data-login_id="' . encryptId($row->login_id) . '" title="Delete">
                                        <i class="fa-solid fa-trash text-danger"></i>
                                     </a>';
                            }

                            $btn .= ' <a href="' . admin_url('trng/visitor/pdf/' . encryptId($row->vst_auto_id)) . '" class="" title="PDF">
                                <i class="fas fa-file-pdf text-info"></i>
                                </a>';

                            $btn .= ' <a href="' . admin_url('trng/visitor/assignview/' . encryptId($row->vst_auto_id)) . '" class="" title="assignview">
                                <i class="fas fa-user text-info"></i>
                                </a>';
                            return $btn;
                        })
                        ->rawColumns(['action', 'vst_report_datetime', 'status', 'vst_start_date', 'vst_end_date'])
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
        $companyList  = $this->company->CompanyList();
        $locationList  = $this->location->select('id', 'location_name')->where('status', '1')->get();
        $unitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();


        $visitor_status = config('visitor_status');

        $employeeList  = $this->employee->select('id', 'emp_name', 'user_role')->where('status', '2')->get();
        $data = array(
            'companyList' => $companyList,
            'locationList' => $locationList,
            'unitList' => $unitList,
            'employeeList' => $employeeList,
            'delete_url' => admin_url('trng/visitor/delete'),


        );
        return view('trng.visitor.list', $data);
    }
    public function Add()
    {
        try {
            $companyList  = $this->company->CompanyList();
            $locationList  = $this->location->select('id', 'location_name')->where('status', '1')->get();
            $unitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
            $ppe  = $this->ppe->select('id', 'ppe')->where('ppe_status', '1')->get();
            $user_id = Auth::id();
            $user = Auth::user();
            $visitor_allowance = config('visitor_allowance');
            $userRole = getUserRoleName($user_id);
            $username = getUsername($user_id);
            $Designation = getUserdesignation($user_id);
            $currentDateTime = Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');
            $ppeOptions = [];

            foreach ($ppe as $row) {
                $ppeOptions[$row->id] = $row->ppe;
            }


            $data = array(
                'companyList' => $companyList,
                'locationList' => $locationList,
                'unitList' => $unitList,
                'username' => $username,
                'user_id' => $user_id,
                'user' => $user,
                'ppe' => $ppeOptions,
                'visitor_allowance' => $visitor_allowance,
                'currentDateTime' => $currentDateTime,
                'Designation' => $Designation,
            );

            return view('trng.visitor.add', $data);
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function Store(Request $request)
    {
        $Permission = PERMIS;
        try {
            if ($request->action_type != 0) {

                $rules = [
                    'cont_company' => 'required',
                    'cont_location' => 'required',
                    'cont_unit' => 'required',
                    'cont_dept' => 'required',
                    'vst_conducted_by' => 'required',
                    'vst_venue_desc' => 'required',
                    'vst_induction_desc' => 'required',
                ];
                $messages = [
                    'cont_company.required' => 'Company Name is required.',
                    'cont_location.required' => 'Location Name is required.',
                    'cont_unit.required' => 'Unit Name is required.',
                    'cont_dept.required' => 'Department Name is required.',
                    'vst_conducted_by.required' => 'Induction Conducted By is required.',
                    'vst_venue_desc.required' => 'Venue Description is required.',
                    'vst_induction_desc.required' => 'Induction Description is required.',

                ];
            } else {
                $rules = [
                    'cont_company' => 'required',
                    'cont_location' => 'required',
                    'cont_unit' => 'required',
                    'cont_dept' => 'required',

                ];
                $messages = [
                    'cont_company.required' => 'Company Name is required.',
                    'cont_location.required' => 'Location Name is required.',
                    'cont_unit.required' => 'Unit Name is required.',
                    'cont_dept.required' => 'Department Name is required.',
                ];
            }
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $id = $this->visitor->store();
                $vst_emp = $this->visitor_details->store($id->vst_auto_id);
                Session::flash('success', 'Your data has been created successfully!');
            } catch (Exception $ex) {
                dd($ex);
                Session::flash('error', 'Something went wrong, Please try after sometimes!');
            }
            return redirect(admin_url('trng/visitor/list'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', 'Something went wrong, Please try after sometimes!');
            return redirect(admin_url('trng/visitor/list'));
        }
    }
    public function Edit(Request $request)
    {
        try {
            $id = decryptId($request->vst_auto_id);
            $visitorData = $this->visitor->find($id);
            $visitorDetails  = $this->visitor_details->where('fk_visitor_id', $id)->get();
            $companyList  = $this->company->CompanyList();

            $locationList  = $this->location->select('id', 'location_name')->where('status', '1')->get();

            $unitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
            $ppe  = $this->ppe->select('id', 'ppe')->where('ppe_status', '1')->get();
            $user_id = Auth::id();
            $user = Auth::user();
            $visitor_allowance = config('visitor_allowance');
            $userRole = getUserRoleName($user_id);
            $username = getUsername($user_id);
            $Designation = getUserdesignation($user_id);
            $currentDateTime = Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');
            $ppeOptions = [];

            foreach ($ppe as $row) {
                $ppeOptions[$row->id] = $row->ppe;
            }

            $data = array(
                'companyList' => $companyList,
                'locationList' => $locationList,
                'unitList' => $unitList,
                'username' => $username,
                'user_id' => $user_id,
                'user' => $user,
                'ppe' => $ppeOptions,
                'visitor_allowance' => $visitor_allowance,
                'currentDateTime' => $currentDateTime,
                'Designation' => $Designation,
                'visitorData' => $visitorData,
                'visitorDetails' => $visitorDetails,
            );
            return view('trng.visitor.edit', $data);
        } catch (Exception $error) {
            dd($error);
            report($error->getMessage());
        }
    }
    public function Update(Request $request)
    {
        $Permission = PERMIS;
        try {
            $id = decryptId($request->id);
            if ($request->action_type != 0) {

                $rules = [
                    'cont_company' => 'required',
                    'cont_location' => 'required',
                    'cont_unit' => 'required',
                    'cont_dept' => 'required',
                    'vst_conducted_by' => 'required',
                    'vst_venue_desc' => 'required',
                    'vst_induction_desc' => 'required',
                ];
                $messages = [
                    'cont_company.required' => 'Company Name is required.',
                    'cont_location.required' => 'Location Name is required.',
                    'cont_unit.required' => 'Unit Name is required.',
                    'cont_dept.required' => 'Department Name is required.',
                    'vst_conducted_by.required' => 'Induction Conducted By is required.',
                    'vst_venue_desc.required' => 'Venue Description is required.',
                    'vst_induction_desc.required' => 'Induction Description is required.',

                ];
            } else {
                $rules = [
                    'cont_company' => 'required',
                    'cont_location' => 'required',
                    'cont_unit' => 'required',
                    'cont_dept' => 'required',

                ];
                $messages = [
                    'cont_company.required' => 'Company Name is required.',
                    'cont_location.required' => 'Location Name is required.',
                    'cont_unit.required' => 'Unit Name is required.',
                    'cont_dept.required' => 'Department Name is required.',
                ];
            }
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            $this->visitor->updateVisitor($id);
            $this->visitor_details->updateDetails($id);

            Session::flash('success', 'Your data has been updated successfully!');
            return redirect(admin_url('trng/visitor/list'));
        } catch (Exception $ex) {
            report($ex);
            dd($ex);
            Session::flash('error', 'Something went wrong. Please try again later.');
            return redirect(admin_url('trng/visitor/list'));
        }
    }
    public function view(Request $request)
    {
        try {
            $user = Auth::user();
            $user_id = Auth::id();
            $user_type = $user->role;
            $vst_auto_id = decryptId($request->vst_auto_id);

            $id = decryptId($request->vst_auto_id);
            $visitorData = $this->visitor->find($id);
            $visitorDetails  = $this->visitor_details->where('fk_visitor_id', $id)->get();
            $companyList  = $this->company->CompanyList();

            $locationList  = $this->location->select('id', 'location_name')->where('status', '1')->get();

            $unitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
            $ppe  = $this->ppe->select('id', 'ppe')->where('ppe_status', '1')->get();
            $user_id = Auth::id();
            $user = Auth::user();
            $visitor_allowance = config('visitor_allowance');
            $userRole = getUserRoleName($user_id);
            $username = getUsername($user_id);
            $Designation = getUserdesignation($user_id);
            $currentDateTime = Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');
            $ppeOptions = [];

            foreach ($ppe as $row) {
                $ppeOptions[$row->id] = $row->ppe;
            }
            $data = array(
                'companyList' => $companyList,
                'locationList' => $locationList,
                'unitList' => $unitList,
                'username' => $username,
                'user_id' => $user_id,
                'user' => $user,
                'visitor_allowance' => $visitor_allowance,
                'currentDateTime' => $currentDateTime,
                'Designation' => $Designation,
                'visitorData' => $visitorData,
                'visitorDetails' => $visitorDetails,
                'ppe' => $ppeOptions,

            );
            // dd($employeeList);
            return view('trng/visitor/view', $data);
        } catch (Exception $error) {
            dd($error);
            report($error->getMessage());
        }
    }

    public function Pdf(Request $request)
    {
        try {
            $user = Auth::user();
            $user_id = Auth::id();
            $user_type = $user->role;
            $vst_auto_id = decryptId($request->vst_auto_id);

            $id = decryptId($request->vst_auto_id);
            $visitorData = $this->visitor->find($id);
            $visitorDetails  = $this->visitor_details->where('fk_visitor_id', $id)->get();
            $companyList  = $this->company->CompanyList();

            $locationList  = $this->location->select('id', 'location_name')->where('status', '1')->get();

            $unitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
            $ppe  = $this->ppe->select('id', 'ppe')->where('ppe_status', '1')->get();
            $user_id = Auth::id();
            $user = Auth::user();
            $visitor_allowance = config('visitor_allowance');
            $userRole = getUserRoleName($user_id);
            $username = getUsername($user_id);
            $Designation = getUserdesignation($user_id);
            $currentDateTime = Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');
            $ppeOptions = [];

            foreach ($ppe as $row) {
                $ppeOptions[$row->id] = $row->ppe;
            }
            $data = array(
                'companyList' => $companyList,
                'locationList' => $locationList,
                'unitList' => $unitList,
                'username' => $username,
                'user_id' => $user_id,
                'user' => $user,
                'visitor_allowance' => $visitor_allowance,
                'currentDateTime' => $currentDateTime,
                'Designation' => $Designation,
                'visitorData' => $visitorData,
                'visitorDetails' => $visitorDetails,
                'ppe' => $ppeOptions,
                'pagetitle' => 'Visitor Induction PDF',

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
            $view = view('trng.visitor.pdf', $data);
            $html = $view->render();
            $mpdf->WriteHTML($html);
            $filename = "Visitor Induction.pdf";
            $mpdf->Output($filename, 'I');
        } catch (Exception $ex) {
            report($ex);
            dd($ex);
        }
    }
    public function Delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->visitor->deleterecord($id);
            $this->visitor_details->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => 'Visitor Induction deleted successfully'], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => 'Please try after some time'], 406);
        }
    }
    public function ExportExcel(Request $request)
    {
        try {
            $allData = $this->visitor->exportdata();
            // dd($allData);
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', 'No data found');
            }
            $header = [
                __("common.sno"),
                'Induction ID',
                __("common.company_name"),
                __("common.loc_name"),
                __("common.unit_name"),
                __("common.dept_name"),
                __("common.start_date"),
                __("common.end_date"),
                'Reported Date & Time',
                'Status'
            ];

            $i = 1;
            foreach ($allData as $data) {

                $visitor_status = config('visitor_status');

                $current_date = now()->toDateString();
                $start_date = $data->vst_start_date;
                $end_date = $data->vst_end_date;

                $stat = $data->vst_app_status;

                if ($stat == 0) {
                    $status = $visitor_status[0]; // Drafted
                } elseif ($start_date && $start_date > $current_date) {
                    $status = $visitor_status[1]; // Scheduled
                } elseif ($start_date && $end_date && $current_date >= $start_date && $current_date <= $end_date) {
                    $status = $visitor_status[4]; // In Progress
                } elseif ($end_date && $current_date > $end_date) {
                    $status = $visitor_status[3]; // Completed
                } else {
                    $status = $visitor_status[2]; // Irrelevant
                }
                $export = [];
                $export[] =  $i;
                $export[] =  $data->vst_uni_id;
                $export[] =  getCompanyname($data->vst_comp_id);
                $export[] =  getLocationname($data->vst_area_id);
                $export[] =  getUnitname($data->vst_unit_id);
                $export[] =  getDepartment($data->vst_dept_id);
                $export[] =  Displaydateformat($data->vst_start_date);
                $export[] =  Displaydateformat($data->vst_end_date);
                $export[] =  Displaydatetimeformat($data->vst_report_datetime);
                $export[] = strip_tags($status);
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload('Visitor.xlsx')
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
            $allData = $this->visitor->exportdata();
            // dd($allData);
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', 'No data found');
            }
            $header = [
                __("common.sno"),
                'Induction ID',
                __("common.company_name"),
                __("common.loc_name"),
                __("common.unit_name"),
                __("common.dept_name"),
                __("common.start_date"),
                __("common.end_date"),
                'Reported Date & Time',
                'Status'
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => "Visitor Details",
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
            $view = view('trng.visitor.import_pdf', $data);
            $html = $view->render();
            $mpdf->WriteHTML($html);
            $filename = "Visitor.pdf";
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
        }
    }
    public function UniqueAssignee_ExportExcel(Request $request)
    {
        try {
            $allData = $this->visitor_details->exportdata();
            // dd($allData);
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', 'No data found');
            }
            $header = [
                __("common.sno"),
                'Induction ID',
                'Visitor Name',
                'Signature Uploaded',
                'PPE',
                'Allowed / Not Allowed',
                'Remarks',
            ];
            $i = 1;
            foreach ($allData as $data) {


                $export = [];
                $export[] =  $i;
                $export[] =  $data->vst_uni_id;
                $export[] =  $data->name;
                $export[] = !empty($data->signature_uploaded)
                    ? '=HYPERLINK("' . asset('storage/' . $data->signature_uploaded) . '", "View Image")'
                    : '-';
                $export[] = getPpe($data->extra_ppe);
                $export[] = $data->is_allowed == 1 ? 'Allowed' : 'Not Allowed';
                $export[] =  $data->remarks;
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload('Visitor.xlsx')
                ->addHeader($header)
                ->addRows(
                    $exportData
                );
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function UniqueAssignee_ExportPdf(Request $request)
    {
        try {
            $allData = $this->visitor_details->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', 'No data found');
            }
            $header = [
                __("common.sno"),
                'Induction ID',
                'Visitor Name',
                'Signature Uploaded',
                'PPE',
                'Allowed / Not Allowed',
                'Remarks',
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => "Visitor Employee Details",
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
            $view = view('trng.visitor.assignee_unique_import_pdf', $data);
            $html = $view->render();
            $mpdf->WriteHTML($html);
            $filename = "Visitor Employees.pdf";
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
        }
    }
    public function assignview(Request $request, $id)
    {
        if ($request->ajax()) {
            try {
                $did = decryptId($id);

                $data = $this->visitor_details->list($did);

                return Datatables::of($data['data'])
                    ->addIndexColumn()
                    ->addColumn('vst_image', function ($row) {
                        return $row->signature_uploaded
                            ? '<img src="' . asset('storage/' . $row->signature_uploaded) . '" width="60">'
                            : '-';
                    })
                    ->addColumn('is_allowed', function ($row) {
                        return $row->is_allowed == 1 ? 'Allowed' : 'Not Allowed';
                    })
                    ->addColumn('created_at', function ($row) {
                        return Displaydateformat($row->created_at);
                    })
                    ->addColumn('ppe', function ($row) {
                        return getPpe($row->extra_ppe);
                    })
                    ->rawColumns(['vst_image'])
                    ->setTotalRecords($data['total_records'])
                    ->setFilteredRecords($data['total_records'])
                    ->skipPaging()
                    ->make(true);
            } catch (\Exception $e) {
                return response()->json(['error' => true, 'msg' => $e->getMessage()], 500);
            }
        }
        $companyList  = $this->company->CompanyList();

        return view('trng.visitor.uniquassign_list', [
            'visitor_id'  => $id,
            'companyList' => $companyList,
        ]);
    }

    public function visitor_list(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data =  $this->visitor_details->assignee_list($request);
                    // dd($data);
                    $datatables = Datatables::of($data['data'])
                        ->addColumn('vst_image', function ($row) {
                            if ($row->signature_uploaded) {
                                return '<img src="' . asset('storage/' . $row->signature_uploaded) . '" width="60">';
                            }
                            return '-';
                        })
                        ->addColumn('is_allowed', function ($row) {
                            if ($row->is_allowed == 1) {
                                return 'Allowed';
                            } else {
                                return 'Not Allowed';
                            }
                        })
                        ->addColumn('created_at', function ($row) {
                            return Displaydateformat($row->created_at);
                        })

                        ->addColumn('ppe', function ($row) {
                            return getPpe($row->extra_ppe);
                        })
                        ->rawColumns(['vst_image', 'is_allowed', 'created_at', 'ppe'])
                        ->addIndexColumn()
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
        $companyList  = $this->company->CompanyList();
        $locationList  = $this->location->select('id', 'location_name')->where('status', '1')->get();
        $unitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();



        $employeeList  = $this->employee->select('id', 'emp_name', 'user_role')->where('status', '2')->get();
        $data = array(
            'companyList' => $companyList,
            'locationList' => $locationList,
            'unitList' => $unitList,
            'employeeList' => $employeeList,


        );
        return view('trng.visitor.assginee_list', $data);
    }

    public function Assignee_ExportExcel(Request $request)
    {
        try {
            $allData = $this->visitor_details->assignee_exportdata();
            // dd($allData);
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', 'No data found');
            }
            $header = [
                __("common.sno"),
                'Induction ID',
                'Visitor Name',
                'Signature Uploaded',
                'PPE',
                'Allowed / Not Allowed',
                'Remarks',
            ];
            $i = 1;
            foreach ($allData as $data) {


                $export = [];
                $export[] =  $i;
                $export[] =  $data->vst_uni_id;
                $export[] =  $data->name;
                $export[] = !empty($data->signature_uploaded)
                    ? '=HYPERLINK("' . asset('storage/' . $data->signature_uploaded) . '", "View Image")'
                    : '-';
                $export[] = getPpe($data->extra_ppe);
                $export[] = $data->is_allowed == 1 ? 'Allowed' : 'Not Allowed';
                $export[] =  $data->remarks;
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload('Visitor.xlsx')
                ->addHeader($header)
                ->addRows(
                    $exportData
                );
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function Assignee_ExportPdf(Request $request)
    {
        try {
            $allData = $this->visitor_details->assignee_exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', 'No data found');
            }
            $header = [
                __("common.sno"),
                'Induction ID',
                'Visitor Name',
                'Signature Uploaded',
                'PPE',
                'Allowed / Not Allowed',
                'Remarks',
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => "Visitor Employee Details",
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
            $view = view('trng.visitor.assignee_import_pdf', $data);
            $html = $view->render();
            $mpdf->WriteHTML($html);
            $filename = "Visitor Employees.pdf";
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
        }
    }
}
