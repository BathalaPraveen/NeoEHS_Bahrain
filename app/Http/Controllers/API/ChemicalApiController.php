<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Carbon;
use Exception;
use App\Models\Chemical_Model\Chem_Master_Model;
use App\Models\Chemical_Model\Chem_Subcat_Model;
use App\Models\Chemical_Model\Chem_Chemical_Model;
use App\Models\Chemical_Model\Chem_Supplier_Model;
use App\Models\Chemical_Model\Chem_Stock_Model;
use App\Models\Chemical_Model\Chem_Eq_Details_Model;
use App\Models\Chemical_Model\Chem_Issue_Model;
use App\Models\Chemical_Model\Chem_Return_Model;
use App\Models\Admin\Master\Company;
use App\Models\Admin\Master\Location;
use App\Models\Admin\Master\Unit;
use App\Models\Admin\Master\Department;
use App\Models\Admin\EmployeeManagement\Employee;

class ChemicalApiController extends Controller
{
    private $category;
    private $subcat;
    private $chemical;
    private $supplier;
    private $stock;
    private $chemDetails;
    private $issue;
    private $returnModel;
    private $company;
    private $location;
    private $unit;
    private $department;
    private $employee;

    public function __construct()
    {
        $this->category = new Chem_Master_Model();
        $this->subcat = new Chem_Subcat_Model();
        $this->chemical = new Chem_Chemical_Model();
        $this->supplier = new Chem_Supplier_Model();
        $this->stock = new Chem_Stock_Model();
        $this->chemDetails = new Chem_Eq_Details_Model();
        $this->issue = new Chem_Issue_Model();
        $this->returnModel = new Chem_Return_Model();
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
                'message' => 'Chemical master data fetched successfully',
                'data' => [
                    'categories' => $this->category->where('trash', 'NO')->get(),
                    'subcategories' => $this->subcat->where('trash', 'NO')->get(),
                    'chemicals' => $this->chemical->where('trash', 'NO')->get(),
                    'suppliers' => $this->supplier->where('trash', 'NO')->get(),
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

            $validator = Validator::make($request->all(), ['category' => 'required|string']);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $record = $this->category->create([
                'category' => $request->category,
                'category_status' => '1',
                'trash' => 'NO',
                'created_by' => $user->id,
            ]);

            return response()->json(['status' => true, 'message' => 'Chemical category created successfully', 'data' => $record], 200);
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
                'fk_cat_id' => 'required|integer',
                'subcategory' => 'required|string',
            ]);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $record = $this->subcat->create([
                'fk_cat_id' => $request->fk_cat_id,
                'subcategory' => $request->subcategory,
                'subcategory_status' => '1',
                'trash' => 'NO',
                'created_by' => $user->id,
            ]);

            return response()->json(['status' => true, 'message' => 'Chemical subcategory created successfully', 'data' => $record], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function chemicalStore(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $validator = Validator::make($request->all(), [
                'fk_cat_id' => 'required|integer',
                'fk_subcat_id' => 'required|integer',
                'chemical' => 'required|string',
            ]);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $record = $this->chemical->create([
                'fk_cat_id' => $request->fk_cat_id,
                'fk_subcat_id' => $request->fk_subcat_id,
                'chemical' => $request->chemical,
                'created_by' => $user->id,
            ]);

            return response()->json(['status' => true, 'message' => 'Chemical created successfully', 'data' => $record], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function supplierStore(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $validator = Validator::make($request->all(), ['supplier' => 'required|string']);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $record = $this->supplier->create(array_merge(
                $request->all(),
                ['created_by' => $user->id]
            ));

            return response()->json(['status' => true, 'message' => 'Chemical supplier created successfully', 'data' => $record], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    // ==================== STOCK ====================

    public function stockAdd()
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            return response()->json([
                'status' => true,
                'message' => 'Chemical stock form data fetched successfully',
                'data' => [
                    'companyList' => $this->company->select('id', 'company_name')->where('status', '1')->get(),
                    'locationList' => $this->location->select('id', 'location_name')->where('status', '1')->get(),
                    'unitList' => $this->unit->select('id', 'unit_name')->where('status', '1')->get(),
                    'departmentList' => $this->department->select('id', 'department_name')->where('status', '1')->get(),
                    'suppliers' => $this->supplier->where('trash', 'NO')->get(),
                    'categories' => $this->category->where('trash', 'NO')->get(),
                    'subcategories' => $this->subcat->where('trash', 'NO')->get(),
                    'chemicals' => $this->chemical->where('trash', 'NO')->get(),
                    'employees' => $this->employee->select('user_id', 'emp_name')->where('status', '2')->get(),
                ]
            ], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function stockList(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $query = $this->stock->where('trash', 'NO')->orderBy('id', 'DESC');
            if ($request->filled('company_id')) {
                $query->where('company_id', $request->company_id);
            }
            $list = $query->get();

            return response()->json(['status' => true, 'message' => 'Chemical stock list fetched successfully', 'count' => $list->count(), 'data' => $list], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function stockStore(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $validator = Validator::make($request->all(), [
                'fk_supplier_id' => 'required|integer',
                'company_id' => 'required',
            ]);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $record = $this->stock->create([
                'unique_id' => $request->unique_id,
                'fk_supplier_id' => $request->fk_supplier_id,
                'company_id' => $request->company_id,
                'plant' => $request->plant,
                'location' => $request->location,
                'department' => $request->department,
                'reported_by' => $request->reported_by ?? $user->id,
                'reported_at' => $request->reported_at ?? Carbon::now()->format('Y-m-d'),
                'trash' => 'NO',
                'created_by' => $user->id,
            ]);

            return response()->json(['status' => true, 'message' => 'Chemical stock created successfully', 'data' => $record], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function stockView($id)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $stock = $this->stock->where('id', $id)->where('trash', 'NO')->first();
            if (!$stock) {
                return response()->json(['status' => false, 'message' => 'Chemical stock not found'], 404);
            }

            $details = $this->chemDetails->where('fk_stock_id', $id)->get();

            return response()->json([
                'status' => true,
                'message' => 'Chemical stock details fetched successfully',
                'data' => ['stock' => $stock, 'details' => $details]
            ], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function stockDelete(Request $request)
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

            $this->stock->where('id', $request->id)->update(['trash' => 'YES', 'stock_status' => '0', 'updated_by' => $user->id]);

            return response()->json(['status' => true, 'message' => 'Chemical stock deleted successfully'], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    // ==================== ISSUE ====================

    public function issueList(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $query = $this->issue->where('trash', 'NO')->orderBy('id', 'DESC');
            if ($request->filled('emp_id')) {
                $query->where('emp_id', $request->emp_id);
            }
            $list = $query->get();

            return response()->json(['status' => true, 'message' => 'Chemical issue list fetched successfully', 'count' => $list->count(), 'data' => $list], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function issueStore(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $validator = Validator::make($request->all(), [
                'emp_id' => 'required',
                'chem_id' => 'required',
                'quantity_issued' => 'required|numeric|min:1',
            ]);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $record = $this->issue->create(array_merge(
                $request->only([
                    'fk_chemdetails_id', 'emp_id', 'cat_id', 'subcat_id', 'chem_id',
                    'fk_supplier_id', 'quantity_issued', 'qty_returned', 'signature',
                    'company_id', 'plant', 'location', 'department', 'reported_at'
                ]),
                [
                    'reported_by' => $request->reported_by ?? $user->id,
                    'created_by' => $user->id,
                ]
            ));

            return response()->json(['status' => true, 'message' => 'Chemical issued successfully', 'data' => $record], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function issueView($id)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $record = $this->issue->where('id', $id)->where('trash', 'NO')->first();
            if (!$record) {
                return response()->json(['status' => false, 'message' => 'Chemical issue record not found'], 404);
            }

            return response()->json(['status' => true, 'message' => 'Chemical issue details fetched successfully', 'data' => $record], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function issueDelete(Request $request)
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

            $this->issue->where('id', $request->id)->update(['trash' => 'YES', 'issue_status' => '0', 'updated_by' => $user->id]);

            return response()->json(['status' => true, 'message' => 'Chemical issue deleted successfully'], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    // ==================== RETURN ====================

    public function returnList(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $query = $this->returnModel->where('trash', 'NO')->orderBy('id', 'DESC');
            if ($request->filled('emp_id')) {
                $query->where('emp_id', $request->emp_id);
            }
            $list = $query->get();

            return response()->json(['status' => true, 'message' => 'Chemical return list fetched successfully', 'count' => $list->count(), 'data' => $list], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function returnStore(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $validator = Validator::make($request->all(), [
                'issue_id' => 'required|integer',
                'return_quantity' => 'required|numeric|min:1',
            ]);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $record = $this->returnModel->create(array_merge(
                $request->only([
                    'returned_by', 'returned_date', 'fk_company_id', 'fk_plant_id',
                    'fk_location_id', 'fk_department_id', 'issue_id', 'return_id',
                    'emp_id', 'cat_id', 'subcat_id', 'chem_id', 'supplier_id',
                    'return_quantity', 'isdamage', 'isusable', 'return_signature'
                ]),
                ['created_by' => $user->id]
            ));

            return response()->json(['status' => true, 'message' => 'Chemical returned successfully', 'data' => $record], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function returnView($id)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $record = $this->returnModel->where('id', $id)->where('trash', 'NO')->first();
            if (!$record) {
                return response()->json(['status' => false, 'message' => 'Chemical return record not found'], 404);
            }

            return response()->json(['status' => true, 'message' => 'Chemical return details fetched successfully', 'data' => $record], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function returnDelete(Request $request)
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

            $this->returnModel->where('id', $request->id)->update(['trash' => 'YES', 'return_status' => '0', 'updated_by' => $user->id]);

            return response()->json(['status' => true, 'message' => 'Chemical return deleted successfully'], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }
}
