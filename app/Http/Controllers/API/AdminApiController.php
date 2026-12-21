<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Admin\EmployeeManagement\Employee;
use App\Models\Admin\Master\Company;
use App\Models\Admin\Master\Department;
use App\Models\Admin\Master\Designation;
use App\Models\Admin\Master\Location;
use App\Models\Admin\Master\Project;
use App\Models\Admin\Master\Unit;
use App\Models\Contractor\Contractor;
use App\Models\Notification;
use App\Models\NotificationLog;
use App\Models\User;
use App\Models\UserRole;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class AdminApiController extends Controller
{
    private function authUser()
    {
        return Auth::guard('api')->user();
    }

    // ==================== COMPANIES ====================
    public function companyList(Request $request)
    {
        try {
            $query = Company::where('trash', 'NO')->orderBy('id', 'DESC');
            if ($request->filled('search')) {
                $s = $request->search;
                $query->where(function ($q) use ($s) {
                    $q->where('company_name', 'LIKE', "%{$s}%")
                      ->orWhere('short_name', 'LIKE', "%{$s}%")
                      ->orWhere('company_id', 'LIKE', "%{$s}%");
                });
            }
            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }
            return response()->json(['status' => true, 'message' => 'Company list fetched successfully', 'data' => $query->get()], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage()], 500);
        }
    }

    public function companyStore(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'company_name' => 'required|string|max:255',
                'short_name' => 'required|string|max:50',
            ]);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation Error', 'errors' => $validator->errors()], 422);
            }
            $user = $this->authUser();
            $company = Company::create([
                'company_id' => $request->company_id ?? ('COMP-' . time()),
                'company_name' => $request->company_name,
                'short_name' => $request->short_name,
                'status' => $request->status ?? 1,
                'trash' => 'NO',
                'created_by' => $user ? $user->id : 1,
            ]);
            return response()->json(['status' => true, 'message' => 'Company created successfully', 'data' => $company], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage()], 500);
        }
    }

    public function companyUpdate(Request $request, $id)
    {
        try {
            $company = Company::where('trash', 'NO')->find($id);
            if (!$company) {
                return response()->json(['status' => false, 'message' => 'Company not found'], 404);
            }
            $user = $this->authUser();
            $company->update(array_filter([
                'company_name' => $request->company_name,
                'short_name' => $request->short_name,
                'status' => $request->status,
                'updated_by' => $user ? $user->id : $company->updated_by,
            ], fn ($v) => !is_null($v)));
            return response()->json(['status' => true, 'message' => 'Company updated successfully', 'data' => $company], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage()], 500);
        }
    }

    public function companyDelete($id)
    {
        try {
            $company = Company::where('trash', 'NO')->find($id);
            if (!$company) {
                return response()->json(['status' => false, 'message' => 'Company not found'], 404);
            }
            $company->update(['trash' => 'YES', 'status' => 0]);
            return response()->json(['status' => true, 'message' => 'Company deleted successfully'], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage()], 500);
        }
    }

    // ==================== LOCATIONS ====================
    public function locationList(Request $request)
    {
        try {
            $query = Location::where('trash', 'NO')->orderBy('id', 'DESC');
            if ($request->filled('company_id')) {
                $query->where('company_id', $request->company_id);
            }
            return response()->json(['status' => true, 'message' => 'Location list fetched successfully', 'data' => $query->get()], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage()], 500);
        }
    }

    public function locationStore(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'company_id' => 'required|integer',
                'location_name' => 'required|string|max:255',
            ]);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation Error', 'errors' => $validator->errors()], 422);
            }
            $user = $this->authUser();
            $location = Location::create([
                'location_id' => $request->location_id ?? ('LOC-' . time()),
                'company_id' => $request->company_id,
                'location_name' => $request->location_name,
                'status' => $request->status ?? 1,
                'trash' => 'NO',
                'created_by' => $user ? $user->id : 1,
            ]);
            return response()->json(['status' => true, 'message' => 'Location created successfully', 'data' => $location], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage()], 500);
        }
    }

    public function locationUpdate(Request $request, $id)
    {
        try {
            $location = Location::where('trash', 'NO')->find($id);
            if (!$location) {
                return response()->json(['status' => false, 'message' => 'Location not found'], 404);
            }
            $user = $this->authUser();
            $location->update(array_filter([
                'company_id' => $request->company_id,
                'location_name' => $request->location_name,
                'status' => $request->status,
                'updated_by' => $user ? $user->id : $location->updated_by,
            ], fn ($v) => !is_null($v)));
            return response()->json(['status' => true, 'message' => 'Location updated successfully', 'data' => $location], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage()], 500);
        }
    }

    public function locationDelete($id)
    {
        try {
            $location = Location::where('trash', 'NO')->find($id);
            if (!$location) {
                return response()->json(['status' => false, 'message' => 'Location not found'], 404);
            }
            $location->update(['trash' => 'YES', 'status' => 0]);
            return response()->json(['status' => true, 'message' => 'Location deleted successfully'], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage()], 500);
        }
    }

    // ==================== UNITS ====================
    public function unitList(Request $request)
    {
        try {
            $query = Unit::where('trash', 'NO')->orderBy('id', 'DESC');
            if ($request->filled('company_id')) {
                $query->where('company_id', $request->company_id);
            }
            if ($request->filled('location_id')) {
                $query->where('location_id', $request->location_id);
            }
            return response()->json(['status' => true, 'message' => 'Unit list fetched successfully', 'data' => $query->get()], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage()], 500);
        }
    }

    public function unitStore(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'company_id' => 'required|integer',
                'location_id' => 'required|integer',
                'unit_name' => 'required|string|max:255',
            ]);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation Error', 'errors' => $validator->errors()], 422);
            }
            $user = $this->authUser();
            $unit = Unit::create([
                'unit_id' => $request->unit_id ?? ('UNIT-' . time()),
                'company_id' => $request->company_id,
                'location_id' => $request->location_id,
                'unit_name' => $request->unit_name,
                'status' => $request->status ?? 1,
                'trash' => 'NO',
                'created_by' => $user ? $user->id : 1,
            ]);
            return response()->json(['status' => true, 'message' => 'Unit created successfully', 'data' => $unit], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage()], 500);
        }
    }

    public function unitUpdate(Request $request, $id)
    {
        try {
            $unit = Unit::where('trash', 'NO')->find($id);
            if (!$unit) {
                return response()->json(['status' => false, 'message' => 'Unit not found'], 404);
            }
            $user = $this->authUser();
            $unit->update(array_filter([
                'company_id' => $request->company_id,
                'location_id' => $request->location_id,
                'unit_name' => $request->unit_name,
                'status' => $request->status,
                'updated_by' => $user ? $user->id : $unit->updated_by,
            ], fn ($v) => !is_null($v)));
            return response()->json(['status' => true, 'message' => 'Unit updated successfully', 'data' => $unit], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage()], 500);
        }
    }

    public function unitDelete($id)
    {
        try {
            $unit = Unit::where('trash', 'NO')->find($id);
            if (!$unit) {
                return response()->json(['status' => false, 'message' => 'Unit not found'], 404);
            }
            $unit->update(['trash' => 'YES', 'status' => 0]);
            return response()->json(['status' => true, 'message' => 'Unit deleted successfully'], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage()], 500);
        }
    }

    // ==================== DEPARTMENTS ====================
    public function departmentList(Request $request)
    {
        try {
            $query = Department::where('trash', 'NO')->orderBy('id', 'DESC');
            if ($request->filled('company_id')) {
                $query->where('company_id', $request->company_id);
            }
            if ($request->filled('unit_id')) {
                $query->where('unit_id', $request->unit_id);
            }
            return response()->json(['status' => true, 'message' => 'Department list fetched successfully', 'data' => $query->get()], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage()], 500);
        }
    }

    public function departmentStore(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'company_id' => 'required|integer',
                'location_id' => 'required|integer',
                'unit_id' => 'required|integer',
                'department_name' => 'required|string|max:255',
            ]);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation Error', 'errors' => $validator->errors()], 422);
            }
            $user = $this->authUser();
            $dept = Department::create([
                'department_id' => $request->department_id ?? ('DEPT-' . time()),
                'company_id' => $request->company_id,
                'location_id' => $request->location_id,
                'unit_id' => $request->unit_id,
                'department_name' => $request->department_name,
                'status' => $request->status ?? 1,
                'trash' => 'NO',
                'created_by' => $user ? $user->id : 1,
            ]);
            return response()->json(['status' => true, 'message' => 'Department created successfully', 'data' => $dept], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage()], 500);
        }
    }

    public function departmentUpdate(Request $request, $id)
    {
        try {
            $dept = Department::where('trash', 'NO')->find($id);
            if (!$dept) {
                return response()->json(['status' => false, 'message' => 'Department not found'], 404);
            }
            $user = $this->authUser();
            $dept->update(array_filter([
                'company_id' => $request->company_id,
                'location_id' => $request->location_id,
                'unit_id' => $request->unit_id,
                'department_name' => $request->department_name,
                'status' => $request->status,
                'updated_by' => $user ? $user->id : $dept->updated_by,
            ], fn ($v) => !is_null($v)));
            return response()->json(['status' => true, 'message' => 'Department updated successfully', 'data' => $dept], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage()], 500);
        }
    }

    public function departmentDelete($id)
    {
        try {
            $dept = Department::where('trash', 'NO')->find($id);
            if (!$dept) {
                return response()->json(['status' => false, 'message' => 'Department not found'], 404);
            }
            $dept->update(['trash' => 'YES', 'status' => 0]);
            return response()->json(['status' => true, 'message' => 'Department deleted successfully'], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage()], 500);
        }
    }

    // ==================== DESIGNATIONS ====================
    public function designationList()
    {
        try {
            $data = Designation::where('trash', 'NO')->orderBy('id', 'DESC')->get();
            return response()->json(['status' => true, 'message' => 'Designation list fetched successfully', 'data' => $data], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage()], 500);
        }
    }

    public function designationStore(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'designation_name' => 'required|string|max:255',
                'role' => 'required',
            ]);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation Error', 'errors' => $validator->errors()], 422);
            }
            $user = $this->authUser();
            $des = Designation::create([
                'designation_id' => $request->designation_id ?? ('DES-' . time()),
                'designation_name' => $request->designation_name,
                'role' => $request->role,
                'status' => $request->status ?? 1,
                'trash' => 'NO',
                'created_by' => $user ? $user->id : 1,
            ]);
            return response()->json(['status' => true, 'message' => 'Designation created successfully', 'data' => $des], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage()], 500);
        }
    }

    public function designationUpdate(Request $request, $id)
    {
        try {
            $des = Designation::where('trash', 'NO')->find($id);
            if (!$des) {
                return response()->json(['status' => false, 'message' => 'Designation not found'], 404);
            }
            $user = $this->authUser();
            $des->update(array_filter([
                'designation_name' => $request->designation_name,
                'role' => $request->role,
                'status' => $request->status,
                'updated_by' => $user ? $user->id : $des->updated_by,
            ], fn ($v) => !is_null($v)));
            return response()->json(['status' => true, 'message' => 'Designation updated successfully', 'data' => $des], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage()], 500);
        }
    }

    public function designationDelete($id)
    {
        try {
            $des = Designation::where('trash', 'NO')->find($id);
            if (!$des) {
                return response()->json(['status' => false, 'message' => 'Designation not found'], 404);
            }
            $des->update(['trash' => 'YES', 'status' => 0]);
            return response()->json(['status' => true, 'message' => 'Designation deleted successfully'], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage()], 500);
        }
    }

    // ==================== MASTER PROJECTS ====================
    public function masterProjectList()
    {
        try {
            $data = Project::where('trash', 'NO')->orderBy('id', 'DESC')->get();
            return response()->json(['status' => true, 'message' => 'Project master list fetched successfully', 'data' => $data], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage()], 500);
        }
    }

    public function masterProjectStore(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'project_name' => 'required|string|max:255',
            ]);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation Error', 'errors' => $validator->errors()], 422);
            }
            $user = $this->authUser();
            $proj = Project::create([
                'project_id' => $request->project_id ?? ('PROJ-' . time()),
                'project_name' => $request->project_name,
                'status' => $request->status ?? 1,
                'trash' => 'NO',
                'created_by' => $user ? $user->id : 1,
            ]);
            return response()->json(['status' => true, 'message' => 'Project created successfully', 'data' => $proj], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage()], 500);
        }
    }

    public function masterProjectUpdate(Request $request, $id)
    {
        try {
            $proj = Project::where('trash', 'NO')->find($id);
            if (!$proj) {
                return response()->json(['status' => false, 'message' => 'Project not found'], 404);
            }
            $user = $this->authUser();
            $proj->update(array_filter([
                'project_name' => $request->project_name,
                'status' => $request->status,
                'updated_by' => $user ? $user->id : $proj->updated_by,
            ], fn ($v) => !is_null($v)));
            return response()->json(['status' => true, 'message' => 'Project updated successfully', 'data' => $proj], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage()], 500);
        }
    }

    public function masterProjectDelete($id)
    {
        try {
            $proj = Project::where('trash', 'NO')->find($id);
            if (!$proj) {
                return response()->json(['status' => false, 'message' => 'Project not found'], 404);
            }
            $proj->update(['trash' => 'YES', 'status' => 0]);
            return response()->json(['status' => true, 'message' => 'Project deleted successfully'], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage()], 500);
        }
    }

    // ==================== EMPLOYEES, CONTRACTORS, USERS, ROLES, NOTIFICATIONS ====================
    public function employeeList(Request $request)
    {
        try {
            $query = Employee::where('trash', 'NO')->orderBy('id', 'DESC');
            if ($request->filled('company_id')) {
                $query->where('emp_company', $request->company_id);
            }
            if ($request->filled('unit_id')) {
                $query->where('emp_unit', $request->unit_id);
            }
            return response()->json(['status' => true, 'message' => 'Employee list fetched successfully', 'data' => $query->get()], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage()], 500);
        }
    }

    public function employeeView($id)
    {
        try {
            $emp = Employee::where('trash', 'NO')->find($id);
            if (!$emp) {
                return response()->json(['status' => false, 'message' => 'Employee not found'], 404);
            }
            return response()->json(['status' => true, 'message' => 'Employee details fetched successfully', 'data' => $emp], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage()], 500);
        }
    }

    public function contractorList(Request $request)
    {
        try {
            $query = Contractor::where('trash', 'NO')->orderBy('id', 'DESC');
            if ($request->filled('company_id')) {
                $query->where('con_company', $request->company_id);
            }
            return response()->json(['status' => true, 'message' => 'Contractor list fetched successfully', 'data' => $query->get()], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage()], 500);
        }
    }

    public function contractorView($id)
    {
        try {
            $contractor = Contractor::where('trash', 'NO')->find($id);
            if (!$contractor) {
                return response()->json(['status' => false, 'message' => 'Contractor not found'], 404);
            }
            return response()->json(['status' => true, 'message' => 'Contractor details fetched successfully', 'data' => $contractor], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage()], 500);
        }
    }

    public function roleList()
    {
        try {
            $roles = UserRole::where('trash', 'NO')->orderBy('id', 'DESC')->get();
            return response()->json(['status' => true, 'message' => 'Role list fetched successfully', 'data' => $roles], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage()], 500);
        }
    }

    public function userList()
    {
        try {
            $users = User::select('id', 'name', 'username', 'email', 'designation_id', 'status', 'created_at')
                ->where('trash', 'NO')
                ->orderBy('id', 'DESC')
                ->get();
            return response()->json(['status' => true, 'message' => 'User list fetched successfully', 'data' => $users], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage()], 500);
        }
    }

    public function notificationList()
    {
        try {
            $user = $this->authUser();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }
            $notifications = Notification::whereRaw('FIND_IN_SET(?, assigned_user) > 0', [$user->id])
                ->orderBy('id', 'DESC')
                ->limit(100)
                ->get();
            $readIds = NotificationLog::where('user_id', $user->id)->pluck('notification_id')->toArray();
            return response()->json([
                'status' => true,
                'message' => 'Notifications fetched successfully',
                'data' => [
                    'notifications' => $notifications,
                    'read_notification_ids' => $readIds,
                ],
            ], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage()], 500);
        }
    }

    public function notificationMarkAllRead()
    {
        try {
            $user = $this->authUser();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }
            $viewed = NotificationLog::where('user_id', $user->id)->pluck('notification_id')->toArray();
            $unread = Notification::when(count($viewed) > 0, fn ($q) => $q->whereNotIn('id', $viewed))
                ->whereRaw('FIND_IN_SET(?, assigned_user) > 0', [$user->id])
                ->get();
            foreach ($unread as $item) {
                NotificationLog::create([
                    'notification_id' => $item->id,
                    'user_id' => $user->id,
                    'status' => 1,
                ]);
            }
            return response()->json(['status' => true, 'message' => 'All notifications marked as read'], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage()], 500);
        }
    }
}
