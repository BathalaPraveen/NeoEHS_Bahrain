<?php

namespace App\Http\Controllers\API\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Exception;
use App\Models\Admin\Master\Company;
use App\Models\Admin\Master\Location;
use App\Models\Admin\Master\Unit;
use App\Models\Admin\Master\Department;
use App\Models\Admin\Master\Designation;
use App\Models\Admin\Master\Project;

class MasterApiController extends Controller
{
    private $company;
    private $location;
    private $unit;
    private $department;
    private $designation;
    private $project;

    public function __construct()
    {
        $this->company = new Company();
        $this->location = new Location();
        $this->unit = new Unit();
        $this->department = new Department();
        $this->designation = new Designation();
        $this->project = new Project();
    }

    // ==================== COMPANY ====================

    public function companyList(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $query = $this->company->where('trash', 'NO')->orderBy('id', 'DESC');
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('company_id', 'LIKE', "%{$search}%")
                        ->orWhere('company_name', 'LIKE', "%{$search}%")
                        ->orWhere('short_name', 'LIKE', "%{$search}%");
                });
            }
            $list = $query->get();

            return response()->json([
                'status' => true,
                'message' => 'Company list fetched successfully',
                'count' => $list->count(),
                'data' => $list
            ], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function companyStore(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $validator = Validator::make($request->all(), [
                'company_name' => 'required|string',
                'short_name' => 'required|string',
            ]);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $company = $this->company->store();

            return response()->json([
                'status' => true,
                'message' => 'Company created successfully',
                'data' => $company
            ], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function companyView($id)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $company = $this->company->where('id', $id)->where('trash', 'NO')->first();
            if (!$company) {
                return response()->json(['status' => false, 'message' => 'Company not found'], 404);
            }

            return response()->json(['status' => true, 'message' => 'Company details fetched successfully', 'data' => $company], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function companyUpdate(Request $request, $id)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $validator = Validator::make($request->all(), [
                'company_name' => 'required|string',
                'short_name' => 'required|string',
            ]);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $this->company->updates($id);
            $updated = $this->company->find($id);

            return response()->json(['status' => true, 'message' => 'Company updated successfully', 'data' => $updated], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function companyDelete(Request $request)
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

            $this->company->where('id', $request->id)->update(['trash' => 'YES', 'status' => 0, 'updated_by' => $user->id]);

            return response()->json(['status' => true, 'message' => 'Company deleted successfully'], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    // ==================== LOCATION ====================

    public function locationList(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $query = $this->location->select(
                'masters_location.*',
                'company_management.company_name'
            )
                ->leftJoin('company_management', 'masters_location.company_id', '=', 'company_management.id')
                ->where('masters_location.trash', 'NO')
                ->orderBy('masters_location.id', 'DESC');

            if ($request->filled('company_id')) {
                $query->where('masters_location.company_id', $request->company_id);
            }
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('masters_location.location_id', 'LIKE', "%{$search}%")
                        ->orWhere('masters_location.location_name', 'LIKE', "%{$search}%");
                });
            }
            $list = $query->get();

            return response()->json(['status' => true, 'message' => 'Location list fetched successfully', 'count' => $list->count(), 'data' => $list], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function locationStore(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $validator = Validator::make($request->all(), [
                'company_id' => 'required|integer',
                'location_name' => 'required|string',
            ]);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $location = $this->location->create([
                'location_id' => $request->location_id,
                'company_id' => $request->company_id,
                'location_name' => $request->location_name,
                'created_by' => $user->id,
            ]);

            return response()->json(['status' => true, 'message' => 'Location created successfully', 'data' => $location], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function locationView($id)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $location = $this->location->where('id', $id)->where('trash', 'NO')->first();
            if (!$location) {
                return response()->json(['status' => false, 'message' => 'Location not found'], 404);
            }

            return response()->json(['status' => true, 'message' => 'Location details fetched successfully', 'data' => $location], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function locationUpdate(Request $request, $id)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $validator = Validator::make($request->all(), [
                'company_id' => 'required|integer',
                'location_name' => 'required|string',
            ]);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $this->location->where('id', $id)->update([
                'location_id' => $request->location_id,
                'company_id' => $request->company_id,
                'location_name' => $request->location_name,
                'updated_by' => $user->id,
            ]);

            return response()->json(['status' => true, 'message' => 'Location updated successfully', 'data' => $this->location->find($id)], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function locationDelete(Request $request)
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

            $this->location->where('id', $request->id)->update(['trash' => 'YES', 'status' => 0, 'updated_by' => $user->id]);

            return response()->json(['status' => true, 'message' => 'Location deleted successfully'], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    // ==================== UNIT ====================

    public function unitList(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $query = $this->unit->select(
                'masters_unit.*',
                'company_management.company_name',
                'masters_location.location_name'
            )
                ->leftJoin('company_management', 'masters_unit.company_id', '=', 'company_management.id')
                ->leftJoin('masters_location', 'masters_unit.location_id', '=', 'masters_location.id')
                ->where('masters_unit.trash', 'NO')
                ->orderBy('masters_unit.id', 'DESC');

            if ($request->filled('company_id')) {
                $query->where('masters_unit.company_id', $request->company_id);
            }
            if ($request->filled('location_id')) {
                $query->where('masters_unit.location_id', $request->location_id);
            }
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('masters_unit.unit_id', 'LIKE', "%{$search}%")
                        ->orWhere('masters_unit.unit_name', 'LIKE', "%{$search}%");
                });
            }
            $list = $query->get();

            return response()->json(['status' => true, 'message' => 'Unit list fetched successfully', 'count' => $list->count(), 'data' => $list], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function unitStore(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $validator = Validator::make($request->all(), [
                'company_id' => 'required|integer',
                'location_id' => 'required|integer',
                'unit_name' => 'required|string',
            ]);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $unit = $this->unit->create([
                'unit_id' => $request->unit_id,
                'company_id' => $request->company_id,
                'location_id' => $request->location_id,
                'unit_name' => $request->unit_name,
                'created_by' => $user->id,
            ]);

            return response()->json(['status' => true, 'message' => 'Unit created successfully', 'data' => $unit], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function unitView($id)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $unit = $this->unit->where('id', $id)->where('trash', 'NO')->first();
            if (!$unit) {
                return response()->json(['status' => false, 'message' => 'Unit not found'], 404);
            }

            return response()->json(['status' => true, 'message' => 'Unit details fetched successfully', 'data' => $unit], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function unitUpdate(Request $request, $id)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $validator = Validator::make($request->all(), [
                'company_id' => 'required|integer',
                'location_id' => 'required|integer',
                'unit_name' => 'required|string',
            ]);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $this->unit->where('id', $id)->update([
                'unit_id' => $request->unit_id,
                'company_id' => $request->company_id,
                'location_id' => $request->location_id,
                'unit_name' => $request->unit_name,
                'updated_by' => $user->id,
            ]);

            return response()->json(['status' => true, 'message' => 'Unit updated successfully', 'data' => $this->unit->find($id)], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function unitDelete(Request $request)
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

            $this->unit->where('id', $request->id)->update(['trash' => 'YES', 'status' => 0, 'updated_by' => $user->id]);

            return response()->json(['status' => true, 'message' => 'Unit deleted successfully'], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    // ==================== DEPARTMENT ====================

    public function departmentList(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $query = $this->department->select(
                'masters_department.*',
                'company_management.company_name',
                'masters_location.location_name',
                'masters_unit.unit_name'
            )
                ->leftJoin('company_management', 'masters_department.company_id', '=', 'company_management.id')
                ->leftJoin('masters_location', 'masters_department.location_id', '=', 'masters_location.id')
                ->leftJoin('masters_unit', 'masters_department.unit_id', '=', 'masters_unit.id')
                ->where('masters_department.trash', 'NO')
                ->orderBy('masters_department.id', 'DESC');

            if ($request->filled('company_id')) {
                $query->where('masters_department.company_id', $request->company_id);
            }
            if ($request->filled('unit_id')) {
                $query->where('masters_department.unit_id', $request->unit_id);
            }
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('masters_department.department_id', 'LIKE', "%{$search}%")
                        ->orWhere('masters_department.department_name', 'LIKE', "%{$search}%");
                });
            }
            $list = $query->get();

            return response()->json(['status' => true, 'message' => 'Department list fetched successfully', 'count' => $list->count(), 'data' => $list], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function departmentStore(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $validator = Validator::make($request->all(), [
                'company_id' => 'required|integer',
                'location_id' => 'required|integer',
                'unit_id' => 'required|integer',
                'department_name' => 'required|string',
            ]);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $department = $this->department->create([
                'department_id' => $request->department_id,
                'company_id' => $request->company_id,
                'location_id' => $request->location_id,
                'unit_id' => $request->unit_id,
                'department_name' => $request->department_name,
                'created_by' => $user->id,
            ]);

            return response()->json(['status' => true, 'message' => 'Department created successfully', 'data' => $department], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function departmentView($id)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $department = $this->department->where('id', $id)->where('trash', 'NO')->first();
            if (!$department) {
                return response()->json(['status' => false, 'message' => 'Department not found'], 404);
            }

            return response()->json(['status' => true, 'message' => 'Department details fetched successfully', 'data' => $department], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function departmentUpdate(Request $request, $id)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $validator = Validator::make($request->all(), [
                'company_id' => 'required|integer',
                'location_id' => 'required|integer',
                'unit_id' => 'required|integer',
                'department_name' => 'required|string',
            ]);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $this->department->where('id', $id)->update([
                'department_id' => $request->department_id,
                'company_id' => $request->company_id,
                'location_id' => $request->location_id,
                'unit_id' => $request->unit_id,
                'department_name' => $request->department_name,
                'updated_by' => $user->id,
            ]);

            return response()->json(['status' => true, 'message' => 'Department updated successfully', 'data' => $this->department->find($id)], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function departmentDelete(Request $request)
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

            $this->department->where('id', $request->id)->update(['trash' => 'YES', 'status' => 0, 'updated_by' => $user->id]);

            return response()->json(['status' => true, 'message' => 'Department deleted successfully'], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    // ==================== DESIGNATION ====================

    public function designationList(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $query = $this->designation->select('masters_designation.*', 'template_user_role.role_name')
                ->leftJoin('template_user_role', 'masters_designation.role', '=', 'template_user_role.id')
                ->where('masters_designation.trash', 'NO')
                ->orderBy('masters_designation.id', 'DESC');

            if ($request->filled('search')) {
                $search = $request->search;
                $query->where('masters_designation.designation_name', 'LIKE', "%{$search}%");
            }
            $list = $query->get();

            return response()->json(['status' => true, 'message' => 'Designation list fetched successfully', 'count' => $list->count(), 'data' => $list], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function designationStore(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $validator = Validator::make($request->all(), [
                'designation_name' => 'required|string',
                'role' => 'nullable|integer',
            ]);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $designation = $this->designation->create([
                'designation_id' => $request->designation_id,
                'designation_name' => $request->designation_name,
                'role' => $request->role,
                'created_by' => $user->id,
            ]);

            return response()->json(['status' => true, 'message' => 'Designation created successfully', 'data' => $designation], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function designationView($id)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $designation = $this->designation->where('id', $id)->where('trash', 'NO')->first();
            if (!$designation) {
                return response()->json(['status' => false, 'message' => 'Designation not found'], 404);
            }

            return response()->json(['status' => true, 'message' => 'Designation details fetched successfully', 'data' => $designation], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function designationUpdate(Request $request, $id)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $validator = Validator::make($request->all(), [
                'designation_name' => 'required|string',
            ]);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $this->designation->where('id', $id)->update([
                'designation_id' => $request->designation_id,
                'designation_name' => $request->designation_name,
                'role' => $request->role,
                'updated_by' => $user->id,
            ]);

            return response()->json(['status' => true, 'message' => 'Designation updated successfully', 'data' => $this->designation->find($id)], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function designationDelete(Request $request)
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

            $this->designation->where('id', $request->id)->update(['trash' => 'YES', 'status' => 0, 'updated_by' => $user->id]);

            return response()->json(['status' => true, 'message' => 'Designation deleted successfully'], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    // ==================== PROJECT MASTER ====================

    public function projectList(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $query = $this->project->where('trash', 'NO')->orderBy('id', 'DESC');
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where('project_name', 'LIKE', "%{$search}%");
            }
            $list = $query->get();

            return response()->json(['status' => true, 'message' => 'Project master list fetched successfully', 'count' => $list->count(), 'data' => $list], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function projectStore(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $validator = Validator::make($request->all(), [
                'project_name' => 'required|string',
            ]);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $project = $this->project->store();

            return response()->json(['status' => true, 'message' => 'Project master created successfully', 'data' => $project], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function projectView($id)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $project = $this->project->where('id', $id)->where('trash', 'NO')->first();
            if (!$project) {
                return response()->json(['status' => false, 'message' => 'Project master not found'], 404);
            }

            return response()->json(['status' => true, 'message' => 'Project master details fetched successfully', 'data' => $project], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function projectUpdate(Request $request, $id)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $validator = Validator::make($request->all(), [
                'project_name' => 'required|string',
            ]);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $this->project->updates($id);

            return response()->json(['status' => true, 'message' => 'Project master updated successfully', 'data' => $this->project->find($id)], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function projectDelete(Request $request)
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

            $this->project->where('id', $request->id)->update(['trash' => 'YES', 'status' => 0, 'updated_by' => $user->id]);

            return response()->json(['status' => true, 'message' => 'Project master deleted successfully'], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }
}
