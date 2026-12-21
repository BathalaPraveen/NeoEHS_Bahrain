<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Carbon;
use Exception;
use App\Models\Machinery_Management\Mach_Machinery_Model;
use App\Models\Machinery_Management\Mach_Schedule_Model;
use App\Models\Machinery_Management\Mach_Schedule_Report;
use App\Models\Machinery_Management\Maintenance_Type_Model;
use App\Models\Machinery_Management\Mach_Supplier_Model;
use App\Models\Machinery_Management\Spare_Parts_Model;
use App\Models\Admin\Master\Company;
use App\Models\Admin\Master\Location;
use App\Models\Admin\Master\Unit;
use App\Models\Admin\Master\Department;
use App\Models\Admin\EmployeeManagement\Employee;

class MachineryApiController extends Controller
{
    private $machine;
    private $schedule;
    private $scheduleReport;
    private $maintenanceType;
    private $supplier;
    private $spareParts;
    private $company;
    private $location;
    private $unit;
    private $department;
    private $employee;

    public function __construct()
    {
        $this->machine = new Mach_Machinery_Model();
        $this->schedule = new Mach_Schedule_Model();
        $this->scheduleReport = new Mach_Schedule_Report();
        $this->maintenanceType = new Maintenance_Type_Model();
        $this->supplier = new Mach_Supplier_Model();
        $this->spareParts = new Spare_Parts_Model();
        $this->company = new Company();
        $this->location = new Location();
        $this->unit = new Unit();
        $this->department = new Department();
        $this->employee = new Employee();
    }

    // ==================== MASTERS ====================

    public function masterData()
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            return response()->json([
                'status' => true,
                'message' => 'Machinery master data fetched successfully',
                'data' => [
                    'maintenance_types' => $this->maintenanceType->where('trash', 'NO')->get(),
                    'suppliers' => $this->supplier->where('trash', 'NO')->get(),
                    'spare_parts' => $this->spareParts->where('trash', 'NO')->get(),
                ]
            ], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    // ==================== MACHINERY ====================

    public function machineAdd()
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            return response()->json([
                'status' => true,
                'message' => 'Machinery form data fetched successfully',
                'data' => [
                    'companyList' => $this->company->select('id', 'company_name')->where('status', '1')->get(),
                    'locationList' => $this->location->select('id', 'location_name')->where('status', '1')->get(),
                    'unitList' => $this->unit->select('id', 'unit_name')->where('status', '1')->get(),
                    'departmentList' => $this->department->select('id', 'department_name')->where('status', '1')->get(),
                    'suppliers' => $this->supplier->where('trash', 'NO')->get(),
                ]
            ], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function machineList(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $query = $this->machine->where('trash', 'NO')->orderBy('id', 'DESC');
            if ($request->filled('company_id')) {
                $query->where('company_id', $request->company_id);
            }
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('mach_unique_id', 'LIKE', "%{$search}%")
                        ->orWhere('machine_name', 'LIKE', "%{$search}%")
                        ->orWhere('machine_no', 'LIKE', "%{$search}%");
                });
            }
            $list = $query->get();

            return response()->json(['status' => true, 'message' => 'Machinery list fetched successfully', 'count' => $list->count(), 'data' => $list], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function machineStore(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $validator = Validator::make($request->all(), [
                'company_id' => 'required',
                'machine_name' => 'required|string',
            ]);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $record = $this->machine->create(array_merge(
                $request->only([
                    'mach_unique_id', 'company_id', 'location_id', 'unit_id', 'department_id',
                    'machine_name', 'model_name', 'machine_no', 'supplier', 'manufacturer_name',
                    'machine_date', 'insurance_date', 'warrenty_period', 'warrenty_type', 'machine_desc'
                ]),
                [
                    'reported_date' => $request->reported_date ?? Carbon::now()->format('Y-m-d'),
                    'reported_by' => $user->id,
                    'created_by' => $user->id,
                ]
            ));

            return response()->json(['status' => true, 'message' => 'Machinery created successfully', 'data' => $record], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function machineView($id)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $record = $this->machine->where('id', $id)->where('trash', 'NO')->first();
            if (!$record) {
                return response()->json(['status' => false, 'message' => 'Machinery not found'], 404);
            }

            return response()->json(['status' => true, 'message' => 'Machinery details fetched successfully', 'data' => $record], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function machineUpdate(Request $request, $id)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $record = $this->machine->where('id', $id)->where('trash', 'NO')->first();
            if (!$record) {
                return response()->json(['status' => false, 'message' => 'Machinery not found'], 404);
            }

            $this->machine->where('id', $id)->update(array_merge(
                $request->only([
                    'company_id', 'location_id', 'unit_id', 'department_id',
                    'machine_name', 'model_name', 'machine_no', 'supplier', 'manufacturer_name',
                    'machine_date', 'insurance_date', 'warrenty_period', 'warrenty_type',
                    'machine_desc', 'status'
                ]),
                ['updated_by' => $user->id]
            ));

            return response()->json(['status' => true, 'message' => 'Machinery updated successfully', 'data' => $this->machine->find($id)], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function machineDelete(Request $request)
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

            $this->machine->where('id', $request->id)->update(['trash' => 'YES', 'status' => 0, 'updated_by' => $user->id]);

            return response()->json(['status' => true, 'message' => 'Machinery deleted successfully'], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    // ==================== MAINTENANCE SCHEDULE ====================

    public function scheduleAdd()
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            return response()->json([
                'status' => true,
                'message' => 'Schedule form data fetched successfully',
                'data' => [
                    'machines' => $this->machine->where('trash', 'NO')->where('status', 1)->get(),
                    'maintenance_types' => $this->maintenanceType->where('trash', 'NO')->get(),
                    'employees' => $this->employee->select('user_id', 'emp_name')->where('status', '2')->get(),
                ]
            ], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function scheduleList(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $query = $this->schedule->where('trash', 'NO')->orderBy('id', 'DESC');
            if ($request->filled('machine_name')) {
                $query->where('machine_name', $request->machine_name);
            }
            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }
            $list = $query->get();

            return response()->json(['status' => true, 'message' => 'Maintenance schedule list fetched successfully', 'count' => $list->count(), 'data' => $list], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function scheduleStore(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $validator = Validator::make($request->all(), [
                'machine_name' => 'required',
                'maintenance_type' => 'required',
                'maintenance_date' => 'required',
            ]);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $record = $this->schedule->create(array_merge(
                $request->only([
                    'schedule_un_id', 'machine_name', 'maintenance_type', 'maintenance_date',
                    'engineer_name', 'alert_before', 'alert_before_type', 'alert_interval',
                    'alert_interval_type', 'alert_format', 'schedule_desc', 'opertional_status'
                ]),
                [
                    'reported_by' => $user->id,
                    'created_by' => $user->id,
                ]
            ));

            return response()->json(['status' => true, 'message' => 'Maintenance schedule created successfully', 'data' => $record], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function scheduleView($id)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $record = $this->schedule->where('id', $id)->where('trash', 'NO')->first();
            if (!$record) {
                return response()->json(['status' => false, 'message' => 'Maintenance schedule not found'], 404);
            }

            $reports = $this->scheduleReport->where('fk_schedule_id', $id)->get();

            return response()->json([
                'status' => true,
                'message' => 'Maintenance schedule details fetched successfully',
                'data' => ['schedule' => $record, 'reports' => $reports]
            ], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function scheduleUpdate(Request $request, $id)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $record = $this->schedule->where('id', $id)->where('trash', 'NO')->first();
            if (!$record) {
                return response()->json(['status' => false, 'message' => 'Maintenance schedule not found'], 404);
            }

            $this->schedule->where('id', $id)->update(array_merge(
                $request->only([
                    'machine_name', 'maintenance_type', 'maintenance_date', 'engineer_name',
                    'alert_before', 'alert_before_type', 'alert_interval', 'alert_interval_type',
                    'alert_format', 'schedule_desc', 'opertional_status', 'status'
                ]),
                ['updated_by' => $user->id]
            ));

            return response()->json(['status' => true, 'message' => 'Maintenance schedule updated successfully', 'data' => $this->schedule->find($id)], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function scheduleDelete(Request $request)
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

            $this->schedule->where('id', $request->id)->update(['trash' => 'YES', 'status' => 0, 'updated_by' => $user->id]);

            return response()->json(['status' => true, 'message' => 'Maintenance schedule deleted successfully'], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }
}
