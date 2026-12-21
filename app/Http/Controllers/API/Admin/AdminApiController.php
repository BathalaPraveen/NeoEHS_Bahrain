<?php

namespace App\Http\Controllers\API\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Exception;
use App\Models\Admin\EmployeeManagement\Employee;
use App\Models\Admin\EmployeeManagement\EmployeeType;
use App\Models\Contractor\Contractor;
use App\Models\Admin\Master\Company;
use App\Models\Admin\Master\Location;
use App\Models\Admin\Master\Unit;
use App\Models\Admin\Master\Department;
use App\Models\Admin\Master\Designation;
use App\Models\Admin\Master\Project;
use App\Models\UserRole;
use App\Models\Notification;

class AdminApiController extends Controller
{
    private $employee;
    private $employeeType;
    private $contractor;
    private $company;
    private $location;
    private $unit;
    private $department;
    private $designation;
    private $project;
    private $userRole;
    private $notification;

    public function __construct()
    {
        $this->employee = new Employee();
        $this->employeeType = new EmployeeType();
        $this->contractor = new Contractor();
        $this->company = new Company();
        $this->location = new Location();
        $this->unit = new Unit();
        $this->department = new Department();
        $this->designation = new Designation();
        $this->project = new Project();
        $this->userRole = new UserRole();
        $this->notification = new Notification();
    }

    // ==================== EMPLOYEES ====================

    public function employeeAdd()
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            return response()->json([
                'status' => true,
                'message' => 'Employee form data fetched successfully',
                'data' => [
                    'companyList' => $this->company->select('id', 'company_name')->where('status', '1')->get(),
                    'locationList' => $this->location->select('id', 'location_name')->where('status', '1')->get(),
                    'unitList' => $this->unit->select('id', 'unit_name')->where('status', '1')->get(),
                    'departmentList' => $this->department->select('id', 'department_name')->where('status', '1')->get(),
                    'designationList' => $this->designation->select('id', 'designation_name')->where('status', '1')->get(),
                    'employeeTypeList' => $this->employeeType->select('id', 'employee_type')->where('status', '1')->get(),
                    'projectList' => $this->project->select('id', 'project_name')->where('status', '1')->get(),
                    'roleList' => $this->userRole->select('id', 'role_name')->where('status', '1')->get(),
                ]
            ], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function employeeList(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $query = $this->employee->where('trash', 'NO')->orderBy('id', 'DESC');
            if ($request->filled('company')) {
                $query->where('company', $request->company);
            }
            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('emp_id', 'LIKE', "%{$search}%")
                        ->orWhere('emp_name', 'LIKE', "%{$search}%")
                        ->orWhere('email', 'LIKE', "%{$search}%");
                });
            }
            $list = $query->get();

            return response()->json(['status' => true, 'message' => 'Employee list fetched successfully', 'count' => $list->count(), 'data' => $list], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function employeeStore(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $validator = Validator::make($request->all(), [
                'emp_name' => 'required|string',
                'email' => 'required|email',
                'company' => 'required',
            ]);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $emp = $this->employee->store();

            return response()->json(['status' => true, 'message' => 'Employee created successfully', 'data' => $emp], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function employeeView($id)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $emp = $this->employee->where('id', $id)->where('trash', 'NO')->first();
            if (!$emp) {
                return response()->json(['status' => false, 'message' => 'Employee not found'], 404);
            }

            return response()->json(['status' => true, 'message' => 'Employee details fetched successfully', 'data' => $emp], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function employeeUpdate(Request $request, $id)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $validator = Validator::make($request->all(), [
                'emp_name' => 'required|string',
            ]);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $this->employee->updates($id);

            return response()->json(['status' => true, 'message' => 'Employee updated successfully', 'data' => $this->employee->find($id)], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function employeeDelete(Request $request)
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

            $this->employee->where('id', $request->id)->update(['trash' => 'YES', 'status' => 0, 'updated_by' => $user->id]);

            return response()->json(['status' => true, 'message' => 'Employee deleted successfully'], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    // ==================== CONTRACTORS ====================

    public function contractorList(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $query = $this->contractor->where('trash', 'NO')->orderBy('id', 'DESC');
            if ($request->filled('company')) {
                $query->where('cont_company', $request->company);
            }
            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('cont_id', 'LIKE', "%{$search}%")
                        ->orWhere('cont_name', 'LIKE', "%{$search}%")
                        ->orWhere('cont_email_id', 'LIKE', "%{$search}%");
                });
            }
            $list = $query->get();

            return response()->json(['status' => true, 'message' => 'Contractor list fetched successfully', 'count' => $list->count(), 'data' => $list], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function contractorStore(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $validator = Validator::make($request->all(), [
                'cont_name' => 'required|string',
                'cont_email_id' => 'required|email',
            ]);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $contractor = $this->contractor->store();

            return response()->json(['status' => true, 'message' => 'Contractor created successfully', 'data' => $contractor], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function contractorView($id)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $contractor = $this->contractor->where('id', $id)->where('trash', 'NO')->first();
            if (!$contractor) {
                return response()->json(['status' => false, 'message' => 'Contractor not found'], 404);
            }

            return response()->json(['status' => true, 'message' => 'Contractor details fetched successfully', 'data' => $contractor], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function contractorUpdate(Request $request, $id)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $validator = Validator::make($request->all(), [
                'cont_name' => 'required|string',
            ]);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $this->contractor->updates($id);

            return response()->json(['status' => true, 'message' => 'Contractor updated successfully', 'data' => $this->contractor->find($id)], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function contractorDelete(Request $request)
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

            $this->contractor->where('id', $request->id)->update(['trash' => 'YES', 'status' => 0, 'updated_by' => $user->id]);

            return response()->json(['status' => true, 'message' => 'Contractor deleted successfully'], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    // ==================== ROLES & NOTIFICATIONS ====================

    public function roleList()
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $roles = $this->userRole->where('status', '1')->get();

            return response()->json(['status' => true, 'message' => 'Role list fetched successfully', 'data' => $roles], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function notificationList()
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $notifications = $this->notification
                ->where('user_id', $user->id)
                ->orderBy('id', 'DESC')
                ->limit(50)
                ->get();

            return response()->json(['status' => true, 'message' => 'Notifications fetched successfully', 'data' => $notifications], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }
}
