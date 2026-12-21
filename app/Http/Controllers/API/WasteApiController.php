<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Carbon;
use Exception;
use App\Models\Waste_Management\Waste_Management_Model;
use App\Models\Waste_Management\Waste_Management_Report_Model;
use App\Models\Waste_Management\Main_Category_Master_Model;
use App\Models\Waste_Management\Sub_Category_Master_Model;
use App\Models\Waste_Management\Waste_Type_Master_Model;
use App\Models\Waste_Management\UOM_Master_Model;
use App\Models\Waste_Management\Vendor_Master_Model;
use App\Models\Admin\Master\Company;
use App\Models\Admin\Master\Location;
use App\Models\Admin\Master\Unit;
use App\Models\Admin\Master\Department;

class WasteApiController extends Controller
{
    private $waste;
    private $wasteReport;
    private $category;
    private $subcategory;
    private $wasteType;
    private $uom;
    private $vendor;
    private $company;
    private $location;
    private $unit;
    private $department;

    public function __construct()
    {
        $this->waste = new Waste_Management_Model();
        $this->wasteReport = new Waste_Management_Report_Model();
        $this->category = new Main_Category_Master_Model();
        $this->subcategory = new Sub_Category_Master_Model();
        $this->wasteType = new Waste_Type_Master_Model();
        $this->uom = new UOM_Master_Model();
        $this->vendor = new Vendor_Master_Model();
        $this->company = new Company();
        $this->location = new Location();
        $this->unit = new Unit();
        $this->department = new Department();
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
                'message' => 'Waste master data fetched successfully',
                'data' => [
                    'categories' => $this->category->where('trash', 'NO')->get(),
                    'subcategories' => $this->subcategory->where('trash', 'NO')->get(),
                    'waste_types' => $this->wasteType->where('trash', 'NO')->get(),
                    'uoms' => $this->uom->where('trash', 'NO')->get(),
                    'vendors' => $this->vendor->where('trash', 'NO')->get(),
                ]
            ], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function categoryStore(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $validator = Validator::make($request->all(), ['was_main_cat_name' => 'required|string']);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $record = $this->category->create([
                'was_main_cat_name' => $request->was_main_cat_name,
                'was_main_cat_status' => '1',
                'trash' => 'NO',
                'created_by' => $user->id,
            ]);

            return response()->json(['status' => true, 'message' => 'Waste category created successfully', 'data' => $record], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function subcategoryStore(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $validator = Validator::make($request->all(), [
                'fk_was_main_cat_id' => 'required|integer',
                'was_sub_cat_name' => 'required|string',
            ]);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $record = $this->subcategory->create([
                'fk_was_main_cat_id' => $request->fk_was_main_cat_id,
                'was_sub_cat_name' => $request->was_sub_cat_name,
                'was_sub_cat_status' => '1',
                'trash' => 'NO',
                'created_by' => $user->id,
            ]);

            return response()->json(['status' => true, 'message' => 'Waste subcategory created successfully', 'data' => $record], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function wasteTypeStore(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $validator = Validator::make($request->all(), ['was_type_name' => 'required|string']);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $record = $this->wasteType->create(array_merge($request->all(), ['created_by' => $user->id]));

            return response()->json(['status' => true, 'message' => 'Waste type created successfully', 'data' => $record], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function uomStore(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $validator = Validator::make($request->all(), ['was_uom_name' => 'required|string']);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $record = $this->uom->create(array_merge($request->all(), ['created_by' => $user->id]));

            return response()->json(['status' => true, 'message' => 'Waste UOM created successfully', 'data' => $record], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function vendorStore(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $validator = Validator::make($request->all(), ['was_vendor_name' => 'required|string']);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $record = $this->vendor->create(array_merge($request->all(), ['created_by' => $user->id]));

            return response()->json(['status' => true, 'message' => 'Waste vendor created successfully', 'data' => $record], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    // ==================== WASTE DISPOSAL ====================

    public function add()
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            return response()->json([
                'status' => true,
                'message' => 'Waste disposal form data fetched successfully',
                'data' => [
                    'companyList' => $this->company->select('id', 'company_name')->where('status', '1')->get(),
                    'locationList' => $this->location->select('id', 'location_name')->where('status', '1')->get(),
                    'unitList' => $this->unit->select('id', 'unit_name')->where('status', '1')->get(),
                    'departmentList' => $this->department->select('id', 'department_name')->where('status', '1')->get(),
                    'categories' => $this->category->where('trash', 'NO')->get(),
                    'subcategories' => $this->subcategory->where('trash', 'NO')->get(),
                    'waste_types' => $this->wasteType->where('trash', 'NO')->get(),
                    'uoms' => $this->uom->where('trash', 'NO')->get(),
                    'vendors' => $this->vendor->where('trash', 'NO')->get(),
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

            $query = $this->waste->where('trash', 'NO')->orderBy('disposal_auto_id', 'DESC');
            if ($request->filled('disposal_comp_id')) {
                $query->where('disposal_comp_id', $request->disposal_comp_id);
            }
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where('disposal_id', 'LIKE', "%{$search}%");
            }
            $list = $query->get();

            return response()->json(['status' => true, 'message' => 'Waste disposal list fetched successfully', 'count' => $list->count(), 'data' => $list], 200);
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
                'disposal_comp_id' => 'required',
                'disposal_category' => 'required',
                'disposal_quantity' => 'required|numeric',
            ]);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $record = $this->waste->create(array_merge(
                $request->only([
                    'disposal_id', 'disposal_comp_id', 'disposal_loc_id', 'disposal_spec_loc_id',
                    'disposal_dept_id', 'disposal_unit', 'disposal_category', 'disposal_sub_category',
                    'disposal_type', 'disposal_quantity', 'disposal_uom', 'disposed_date'
                ]),
                [
                    'disposal_reporter_id' => $user->id,
                    'disposal_reporter_type_id' => $user->role,
                    'disposal_reporter_desg_id' => $user->designation_id,
                    'disposal_report_datetime' => Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
                    'created_by' => $user->id,
                ]
            ));

            return response()->json(['status' => true, 'message' => 'Waste disposal created successfully', 'data' => $record], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function view($id)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $record = $this->waste->where('disposal_auto_id', $id)->where('trash', 'NO')->first();
            if (!$record) {
                return response()->json(['status' => false, 'message' => 'Waste disposal record not found'], 404);
            }

            return response()->json(['status' => true, 'message' => 'Waste disposal details fetched successfully', 'data' => $record], 200);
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

            $record = $this->waste->where('disposal_auto_id', $id)->where('trash', 'NO')->first();
            if (!$record) {
                return response()->json(['status' => false, 'message' => 'Waste disposal record not found'], 404);
            }

            $this->waste->where('disposal_auto_id', $id)->update(array_merge(
                $request->only([
                    'disposal_comp_id', 'disposal_loc_id', 'disposal_spec_loc_id',
                    'disposal_dept_id', 'disposal_unit', 'disposal_category', 'disposal_sub_category',
                    'disposal_type', 'disposal_quantity', 'disposal_uom', 'disposed_date', 'disposal_status'
                ]),
                ['updated_by' => $user->id]
            ));

            return response()->json(['status' => true, 'message' => 'Waste disposal updated successfully', 'data' => $this->waste->find($id)], 200);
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

            $this->waste->where('disposal_auto_id', $request->id)->update(['trash' => 'YES', 'disposal_status' => '0', 'updated_by' => $user->id]);

            return response()->json(['status' => true, 'message' => 'Waste disposal deleted successfully'], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    // ==================== WASTE REPORT ====================

    public function reportList(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $list = $this->wasteReport->where('trash', 'NO')->orderBy('disposal_report_auto_id', 'DESC')->get();

            return response()->json(['status' => true, 'message' => 'Waste report list fetched successfully', 'count' => $list->count(), 'data' => $list], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function reportStore(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $validator = Validator::make($request->all(), [
                'disposal_report_comp_id' => 'required',
                'disposal_report_quantity' => 'required|numeric',
            ]);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $record = $this->wasteReport->create(array_merge(
                $request->only([
                    'disposal_report_id', 'disposal_report_comp_id', 'disposal_report_spec_loc_id',
                    'disposal_report_loc_id', 'disposal_report_dept_id', 'disposal_report_category',
                    'disposal_report_sub_category', 'disposal_report_type', 'disposal_report_quantity',
                    'disposal_report_vendor_name', 'disposal_report_disposed_date', 'disposal_report_uom'
                ]),
                ['created_by' => $user->id]
            ));

            return response()->json(['status' => true, 'message' => 'Waste report created successfully', 'data' => $record], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function reportDelete(Request $request)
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

            $this->wasteReport->where('disposal_report_auto_id', $request->id)->update(['trash' => 'YES', 'disposal_report_status' => '0', 'updated_by' => $user->id]);

            return response()->json(['status' => true, 'message' => 'Waste report deleted successfully'], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }
}
