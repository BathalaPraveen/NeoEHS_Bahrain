<?php
namespace App\Http\Controllers\API;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Exception;
use DataTables;
use App\Models\Admin\Master\Company;
use App\Models\Admin\Master\Unit;
use Illuminate\Support\Carbon;
use App\Models\Admin\Master\Designation;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin\Employee;
use App\Models\Admin\Master\Location;
use App\Models\Admin\Master\Department;
use Illuminate\Support\Facades\Validator;
use App\Models\Training_Management\Training;
use App\Models\Training_Management\HSEInduction;
use App\Models\Training_Management\ToolBox;
use App\Models\Training_Management\Visitor;
use App\Models\Training_Management\OtherEmployee;
class TrainingApiController extends Controller
{
    private $company;
    private $unit;
    private $Designation;
    private $location;
    private $department;
    private $training;
    private $hse_induction;
    private $toolbox;
    private $visitor;
    private $trng_employee;
    private $employee;
    public function __construct()
    {
        $this->company = new Company();
        $this->unit = new Unit();
        $this->Designation = new Designation();
        $this->employee = new Employee();
        $this->location = new Location();
        $this->department = new Department();
        $this->training = new Training();
        $this->hse_induction = new HSEInduction();
        $this->toolbox = new ToolBox();
        $this->visitor = new Visitor();
        $this->trng_employee = new OtherEmployee();
    }
    public function view($tr_auto_id)
    {
        try {
            $id = $tr_auto_id;
            $trData = $this->training->find($id);
            if (!$trData) {
                return response()->json([
                    'status' => false,
                    'message' => 'Certificate data not found'
                ], 404);
            }
            $companyList = $this->company->CompanyList();
            $empunitList = $this->unit
                ->select('id', 'unit_name')
                ->where('status', '1')
                ->get();
            $empdesList = $this->Designation
                ->select('id', 'designation_name')
                ->where('status', '1')
                ->get();
            $otherList = $this->trng_employee
                ->where([
                    'fk_tr_main_auto_id' => $id,
                    'employee_type' => 2,
                    'tr_ev_status' => 1
                ])
                ->get();
            $user_id = Auth::id();
            $user = Auth::user();
            $username = getUsername($user_id);
            $Designation = getUserdesignation($user_id);
            $currentDateTime = Carbon::now()
                ->setTimezone('Asia/Kolkata')
                ->format('Y-m-d H:i:s');
            $unitOptions = [];
            $desOptions = [];
            foreach ($empunitList as $row) {
                $unitOptions[$row->id] = $row->unit_name;
            }
            foreach ($empdesList as $row) {
                $desOptions[$row->id] = $row->designation_name;
            }
            $selectedEmpUnits = $trData->tr_emp_unit_id
                ? explode(',', $trData->tr_emp_unit_id)
                : [];
            $selectedEmpDesigs = $trData->tr_emp_desig_id
                ? explode(',', $trData->tr_emp_desig_id)
                : [];
            $selectedEmpIds = $trData->tr_emp_ids
                ? explode(',', $trData->tr_emp_ids)
                : [];
            $viewUnits = $this->unit
                ->whereIn('id', $selectedEmpUnits)
                ->pluck('unit_name')
                ->toArray();
            $viewDesignations = $this->Designation
                ->whereIn('id', $selectedEmpDesigs)
                ->pluck('designation_name')
                ->toArray();
            $viewEmployees = $this->employee
                ->whereIn('user_id', $selectedEmpIds)
                ->pluck('emp_name')
                ->toArray();
            return response()->json([
                'status' => true,
                'message' => 'Certificate view data fetched successfully',
                'data' => [
                    'companyList' => $companyList,
                    'username' => $username,
                    'user_id' => $user_id,
                    'user' => $user,
                    'unit' => $unitOptions,
                    'designation' => $desOptions,
                    'currentDateTime' => $currentDateTime,
                    'Designation' => $Designation,
                    'trData' => $trData,
                    'viewUnits' => $viewUnits,
                    'viewDesignations' => $viewDesignations,
                    'viewEmployees' => $viewEmployees,
                    'otherList' => $otherList,
                ]
            ], 200);
        } catch (Exception $error) {
            return response()->json([
                'status' => false,
                'message' => $error->getMessage(),
                'line' => $error->getLine(),
                'file' => $error->getFile()
            ], 500);
        }
    }

    // ==================== TRAINING ====================

    public function add()
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            return response()->json([
                'status' => true,
                'message' => 'Certificate form data fetched successfully',
                'data' => [
                    'companyList' => $this->company->select('id', 'company_name')->where('status', '1')->get(),
                    'locationList' => $this->location->select('id', 'location_name')->where('status', '1')->get(),
                    'unitList' => $this->unit->select('id', 'unit_name')->where('status', '1')->get(),
                    'departmentList' => $this->department->select('id', 'department_name')->where('status', '1')->get(),
                    'designationList' => $this->Designation->select('id', 'designation_name')->where('status', '1')->get(),
                    'employeeList' => $this->employee->select('user_id', 'emp_name')->where('status', '2')->get(),
                ]
            ], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function list(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $query = $this->training->where('trash', 'NO')->orderBy('tr_auto_id', 'DESC');
            if ($request->filled('tr_comp_id')) {
                $query->where('tr_comp_id', $request->tr_comp_id);
            }
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('tr_uni_id', 'LIKE', "%{$search}%")
                        ->orWhere('tr_title', 'LIKE', "%{$search}%");
                });
            }
            $list = $query->get();

            return response()->json(['status' => true, 'message' => 'Certificate list fetched successfully', 'count' => $list->count(), 'data' => $list], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $validator = Validator::make($request->all(), [
                'tr_title' => 'required|string',
                'tr_comp_id' => 'required',
            ]);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $training = $this->training->create(array_merge(
                $request->only([
                    'tr_uni_id', 'tr_comp_id', 'tr_area_id', 'tr_unit_id', 'tr_dept_id',
                    'tr_date', 'tr_start_date', 'tr_end_date', 'tr_venue_desc',
                    'tr_conducted_by', 'tr_title', 'tr_emp_unit_id', 'tr_emp_desig_id',
                    'tr_emp_ids', 'tr_start_time', 'tr_end_time', 'tr_app_status'
                ]),
                [
                    'tr_reporter_id' => $user->id,
                    'tr_reporter_type_id' => $user->role,
                    'tr_reporter_desg_id' => $user->designation_id,
                    'tr_report_datetime' => Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
                    'created_by' => $user->id,
                ]
            ));

            return response()->json(['status' => true, 'message' => 'Certificate created successfully', 'data' => $training], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $training = $this->training->where('tr_auto_id', $id)->where('trash', 'NO')->first();
            if (!$training) {
                return response()->json(['status' => false, 'message' => 'Certificate data not found'], 404);
            }

            $this->training->where('tr_auto_id', $id)->update(array_merge(
                $request->only([
                    'tr_comp_id', 'tr_area_id', 'tr_unit_id', 'tr_dept_id',
                    'tr_date', 'tr_start_date', 'tr_end_date', 'tr_venue_desc',
                    'tr_conducted_by', 'tr_title', 'tr_emp_unit_id', 'tr_emp_desig_id',
                    'tr_emp_ids', 'tr_start_time', 'tr_end_time', 'tr_app_status', 'tr_status'
                ]),
                ['updated_by' => $user->id]
            ));

            return response()->json(['status' => true, 'message' => 'Certificate updated successfully', 'data' => $this->training->find($id)], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function delete(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $validator = Validator::make($request->all(), ['id' => 'required|integer']);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $this->training->where('tr_auto_id', $request->id)->update(['trash' => 'YES', 'tr_status' => '0', 'updated_by' => $user->id]);

            return response()->json(['status' => true, 'message' => 'Certificate deleted successfully'], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    // ==================== HSE INDUCTION ====================

    public function inductionList(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $query = $this->hse_induction->where('trash', 'NO')->orderBy('tr_auto_id', 'DESC');
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where('tr_title', 'LIKE', "%{$search}%");
            }
            $list = $query->get();

            return response()->json(['status' => true, 'message' => 'HSE Induction list fetched successfully', 'count' => $list->count(), 'data' => $list], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function inductionStore(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $validator = Validator::make($request->all(), ['tr_title' => 'required|string', 'tr_comp_id' => 'required']);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $record = $this->hse_induction->create(array_merge(
                $request->only([
                    'tr_uni_id', 'tr_comp_id', 'tr_area_id', 'tr_unit_id', 'tr_dept_id',
                    'tr_date', 'tr_start_date', 'tr_end_date', 'tr_venue_desc',
                    'tr_conducted_by', 'tr_title', 'tr_emp_unit_id', 'tr_emp_desig_id',
                    'tr_emp_ids', 'tr_start_time', 'tr_end_time'
                ]),
                [
                    'tr_reporter_id' => $user->id,
                    'tr_reporter_type_id' => $user->role,
                    'tr_reporter_desg_id' => $user->designation_id,
                    'tr_report_datetime' => Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
                    'created_by' => $user->id,
                ]
            ));

            return response()->json(['status' => true, 'message' => 'HSE Induction created successfully', 'data' => $record], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function inductionView($id)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $record = $this->hse_induction->where('tr_auto_id', $id)->where('trash', 'NO')->first();
            if (!$record) {
                return response()->json(['status' => false, 'message' => 'HSE Induction not found'], 404);
            }

            return response()->json(['status' => true, 'message' => 'HSE Induction fetched successfully', 'data' => $record], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function inductionDelete(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $validator = Validator::make($request->all(), ['id' => 'required|integer']);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $this->hse_induction->where('tr_auto_id', $request->id)->update(['trash' => 'YES', 'tr_status' => '0', 'updated_by' => $user->id]);

            return response()->json(['status' => true, 'message' => 'HSE Induction deleted successfully'], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    // ==================== TOOLBOX TALK ====================

    public function toolboxList(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $query = $this->toolbox->where('trash', 'NO')->orderBy('tr_auto_id', 'DESC');
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where('tr_title', 'LIKE', "%{$search}%");
            }
            $list = $query->get();

            return response()->json(['status' => true, 'message' => 'Toolbox talk list fetched successfully', 'count' => $list->count(), 'data' => $list], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function toolboxStore(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $validator = Validator::make($request->all(), ['tr_title' => 'required|string', 'tr_comp_id' => 'required']);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $record = $this->toolbox->create(array_merge(
                $request->only([
                    'tr_uni_id', 'tr_comp_id', 'tr_area_id', 'tr_unit_id', 'tr_dept_id',
                    'tr_venue', 'tr_title', 'tr_conducted_by', 'tr_start_date', 'tr_end_date',
                    'tr_start_time', 'tr_end_time'
                ]),
                [
                    'tr_reporter_id' => $user->id,
                    'tr_reporter_type_id' => $user->role,
                    'tr_reporter_desg_id' => $user->designation_id,
                    'tr_report_datetime' => Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
                    'created_by' => $user->id,
                ]
            ));

            return response()->json(['status' => true, 'message' => 'Toolbox talk created successfully', 'data' => $record], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function toolboxView($id)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $record = $this->toolbox->where('tr_auto_id', $id)->where('trash', 'NO')->first();
            if (!$record) {
                return response()->json(['status' => false, 'message' => 'Toolbox talk not found'], 404);
            }

            return response()->json(['status' => true, 'message' => 'Toolbox talk fetched successfully', 'data' => $record], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function toolboxDelete(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $validator = Validator::make($request->all(), ['id' => 'required|integer']);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $this->toolbox->where('tr_auto_id', $request->id)->update(['trash' => 'YES', 'tr_status' => '0', 'updated_by' => $user->id]);

            return response()->json(['status' => true, 'message' => 'Toolbox talk deleted successfully'], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    // ==================== VISITOR INDUCTION ====================

    public function visitorList(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $query = $this->visitor->where('trash', 'NO')->orderBy('vst_auto_id', 'DESC');
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where('vst_induction_desc', 'LIKE', "%{$search}%");
            }
            $list = $query->get();

            return response()->json(['status' => true, 'message' => 'Visitor induction list fetched successfully', 'count' => $list->count(), 'data' => $list], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function visitorStore(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $validator = Validator::make($request->all(), ['vst_comp_id' => 'required', 'vst_induction_desc' => 'required|string']);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $record = $this->visitor->create(array_merge(
                $request->only([
                    'vst_uni_id', 'vst_comp_id', 'vst_area_id', 'vst_unit_id', 'vst_dept_id',
                    'vst_venue_desc', 'vst_induction_desc', 'vst_conducted_by', 'induction_date',
                    'vst_start_date', 'vst_end_date', 'vst_start_time', 'vst_end_time'
                ]),
                [
                    'vst_reporter_id' => $user->id,
                    'vst_reporter_type_id' => $user->role,
                    'vst_reporter_desg_id' => $user->designation_id,
                    'vst_report_datetime' => Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
                    'created_by' => $user->id,
                ]
            ));

            return response()->json(['status' => true, 'message' => 'Visitor induction created successfully', 'data' => $record], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function visitorView($id)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $record = $this->visitor->where('vst_auto_id', $id)->where('trash', 'NO')->first();
            if (!$record) {
                return response()->json(['status' => false, 'message' => 'Visitor induction not found'], 404);
            }

            return response()->json(['status' => true, 'message' => 'Visitor induction fetched successfully', 'data' => $record], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function visitorDelete(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $validator = Validator::make($request->all(), ['id' => 'required|integer']);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $this->visitor->where('vst_auto_id', $request->id)->update(['trash' => 'YES', 'vst_status' => '0', 'updated_by' => $user->id]);

            return response()->json(['status' => true, 'message' => 'Visitor induction deleted successfully'], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }
}
