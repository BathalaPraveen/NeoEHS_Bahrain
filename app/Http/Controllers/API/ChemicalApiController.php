<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Admin\EmployeeManagement\Employee;
use App\Models\Admin\Master\Company;
use App\Models\Admin\Master\Department;
use App\Models\Admin\Master\Location;
use App\Models\Admin\Master\Unit;
use App\Models\Chemical_Model\Chem_Chemical_Model;
use App\Models\Chemical_Model\Chem_Eq_Details_Model;
use App\Models\Chemical_Model\Chem_Issue_Model;
use App\Models\Chemical_Model\Chem_Master_Model;
use App\Models\Chemical_Model\Chem_Return_Model;
use App\Models\Chemical_Model\Chem_Stock_Model;
use App\Models\Chemical_Model\Chem_Subcat_Model;
use App\Models\Chemical_Model\Chem_Supplier_Model;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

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

    private function resolveId($value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }
        $str = trim((string) $value);
        if (is_numeric($str)) {
            return $str;
        }
        $decoded = decryptId($str);
        return ($decoded !== false && $decoded !== null && $decoded !== '') ? (string) $decoded : $str;
    }

    private function parseDate($value): ?string
    {
        if ($value === null || trim((string) $value) === '') {
            return null;
        }
        $raw = trim((string) $value);
        try {
            if (preg_match('/^\d{2}-\d{2}-\d{4}$/', $raw)) {
                return Carbon::createFromFormat('d-m-Y', $raw)->format('Y-m-d');
            }
            return Carbon::parse($raw)->format('Y-m-d');
        } catch (Exception $e) {
            return date('Y-m-d', strtotime($raw));
        }
    }

    private function parseDateTime($value): string
    {
        if ($value === null || trim((string) $value) === '') {
            return Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');
        }
        $raw = trim((string) $value);
        try {
            return Carbon::parse($raw)->format('Y-m-d H:i:s');
        } catch (Exception $e) {
            return Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');
        }
    }

    private function formLookups(): array
    {
        return [
            'companyList' => $this->company->select('id', 'company_name')->where('status', '1')->where('trash', 'NO')->get(),
            'locationList' => $this->location->select('id', 'location_name')->where('status', '1')->where('trash', 'NO')->get(),
            'unitList' => $this->unit->select('id', 'unit_name')->where('status', '1')->where('trash', 'NO')->get(),
            'departmentList' => $this->department->select('id', 'department_name')->where('status', '1')->where('trash', 'NO')->get(),
            'suppliers' => $this->supplier->select('id', 'supplier_un_id', 'company_name')->where('supplier_status', '1')->where('trash', 'NO')->get(),
            'categories' => $this->category->select('id', 'category')->where('category_status', '1')->where('trash', 'NO')->get(),
            'subcategories' => $this->subcat->select('id', 'fk_cat_id', 'subcategory')->where('subcategory_status', '1')->where('trash', 'NO')->get(),
            'chemicals' => $this->chemical->select('id', 'fk_cat_id', 'fk_subcat_id', 'chemical')->where('chemical_status', '1')->where('trash', 'NO')->get(),
            'employees' => $this->employee->select('user_id', 'emp_name', 'department')->where('trash', 'NO')->get(),
        ];
    }

    private function extractStockItems(Request $request): array
    {
        if (is_array($request->items) && !empty($request->items)) {
            $rows = [];
            foreach ($request->items as $row) {
                $rows[] = [
                    'chem_detail_id' => $row['chem_detail_id'] ?? $row['id'] ?? null,
                    'cat_id' => $this->resolveId($row['fk_cat_id'] ?? $row['category'] ?? null),
                    'subcat_id' => $this->resolveId($row['fk_subcat_id'] ?? $row['subcategory'] ?? null),
                    'chem_id' => $this->resolveId($row['fk_chem_id'] ?? $row['chemical'] ?? null),
                    'quantity' => $row['total_quantity'] ?? $row['quantity'] ?? null,
                    'purchase_date' => $this->parseDate($row['purchase_date'] ?? null),
                    'expiry_date' => $this->parseDate($row['expiry_date'] ?? null),
                ];
            }
            return $rows;
        }

        $categories = (array) $request->input('category', []);
        $subcategories = (array) $request->input('subcategory', []);
        $chemicals = (array) $request->input('chemical', []);
        $quantities = (array) $request->input('quantity', []);
        $purchaseDates = (array) $request->input('purchase_date', []);
        $expiryDates = (array) $request->input('expiry_date', []);
        $chemDetailIds = (array) $request->input('chem_detail_id', []);

        if (empty($categories) && ($request->filled('fk_cat_id') || $request->filled('fk_chem_id'))) {
            return [[
                'chem_detail_id' => $request->input('chem_detail_id'),
                'cat_id' => $this->resolveId($request->input('fk_cat_id')),
                'subcat_id' => $this->resolveId($request->input('fk_subcat_id')),
                'chem_id' => $this->resolveId($request->input('fk_chem_id')),
                'quantity' => $request->input('total_quantity') ?? $request->input('quantity'),
                'purchase_date' => $this->parseDate($request->input('purchase_date')),
                'expiry_date' => $this->parseDate($request->input('expiry_date')),
            ]];
        }

        $rows = [];
        foreach ($categories as $idx => $cat) {
            $rows[] = [
                'chem_detail_id' => $chemDetailIds[$idx] ?? null,
                'cat_id' => $this->resolveId($cat),
                'subcat_id' => $this->resolveId($subcategories[$idx] ?? null),
                'chem_id' => $this->resolveId($chemicals[$idx] ?? null),
                'quantity' => $quantities[$idx] ?? null,
                'purchase_date' => $this->parseDate($purchaseDates[$idx] ?? null),
                'expiry_date' => $this->parseDate($expiryDates[$idx] ?? null),
            ];
        }
        return $rows;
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
                'data' => array_merge([
                    'user_id' => $user->id,
                    'username' => getUsername($user->id),
                    'Designation' => getUserdesignation($user->id),
                    'currentDateTime' => Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
                    'stockuniq' => getsequence('chem_stock'),
                ], $this->formLookups())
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

            $query = DB::table(STK_DETAILS)
                ->select(
                    STK_DETAILS . '.*',
                    DB::raw("CASE WHEN " . CHE_SUP . ".supplier_status = '0' THEN NULL ELSE " . CHE_SUP . ".supplier_un_id END AS supplier_un_id"),
                    DB::raw("CASE WHEN " . CHE_SUP . ".supplier_status = '0' THEN NULL ELSE " . CHE_SUP . ".company_name END AS supplier_name"),
                    DB::raw("CASE WHEN " . CHE_SUP . ".supplier_status = '0' THEN NULL ELSE " . CHE_SUP . ".phone_number END AS supplier_phone"),
                    DB::raw("CASE WHEN " . CHE_SUP . ".supplier_status = '0' THEN NULL ELSE " . CHE_SUP . ".email_id END AS supplier_email"),
                    DB::raw("CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
                    DB::raw("CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END AS location_name"),
                    DB::raw("CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END AS unit_name"),
                    DB::raw("CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END AS department_name")
                )
                ->leftJoin(CHE_SUP, STK_DETAILS . '.fk_supplier_id', '=', CHE_SUP . '.id')
                ->leftJoin(COMP, STK_DETAILS . '.company_id', '=', COMP . '.id')
                ->leftJoin(LOC, STK_DETAILS . '.location', '=', LOC . '.id')
                ->leftJoin(UNT, STK_DETAILS . '.plant', '=', UNT . '.id')
                ->leftJoin(DEPT, STK_DETAILS . '.department', '=', DEPT . '.id')
                ->where(STK_DETAILS . '.stock_status', '1')
                ->where(STK_DETAILS . '.trash', 'NO');

            $compId = $this->resolveId($request->input('company_id') ?? $request->input('company') ?? $request->input('cont_company'));
            $locId = $this->resolveId($request->input('location') ?? $request->input('cont_location'));
            $unitId = $this->resolveId($request->input('plant') ?? $request->input('cont_unit'));
            $deptId = $this->resolveId($request->input('department') ?? $request->input('cont_dept'));
            $supId = $this->resolveId($request->input('fk_supplier_id') ?? $request->input('supplier_data'));

            if ($compId !== null && $compId !== '') {
                $query->where(STK_DETAILS . '.company_id', $compId);
            }
            if ($locId !== null && $locId !== '') {
                $query->where(STK_DETAILS . '.location', $locId);
            }
            if ($unitId !== null && $unitId !== '') {
                $query->where(STK_DETAILS . '.plant', $unitId);
            }
            if ($deptId !== null && $deptId !== '') {
                $query->where(STK_DETAILS . '.department', $deptId);
            }
            if ($supId !== null && $supId !== '') {
                $query->where(STK_DETAILS . '.fk_supplier_id', $supId);
            }

            if ($request->filled('start_date')) {
                $query->where(STK_DETAILS . '.created_at', '>=', Carbon::parse($request->start_date)->startOfDay()->format('Y-m-d H:i:s'));
            }
            if ($request->filled('end_date')) {
                $query->where(STK_DETAILS . '.created_at', '<=', Carbon::parse($request->end_date)->endOfDay()->format('Y-m-d H:i:s'));
            }

            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where(STK_DETAILS . '.unique_id', 'LIKE', "%{$search}%")
                        ->orWhere(CHE_SUP . '.supplier_un_id', 'LIKE', "%{$search}%")
                        ->orWhere(CHE_SUP . '.company_name', 'LIKE', "%{$search}%")
                        ->orWhere(COMP . '.company_name', 'LIKE', "%{$search}%")
                        ->orWhere(LOC . '.location_name', 'LIKE', "%{$search}%")
                        ->orWhere(UNT . '.unit_name', 'LIKE', "%{$search}%")
                        ->orWhere(DEPT . '.department_name', 'LIKE', "%{$search}%");
                });
            }

            $total = (clone $query)->count();
            $query->orderBy(STK_DETAILS . '.id', 'DESC');
            if ($request->filled('length') && (int) $request->length > 0) {
                $query->offset((int) $request->input('start', 0))->limit((int) $request->length);
            }

            return response()->json([
                'status' => true,
                'message' => 'Chemical stock list fetched successfully',
                'count' => $total,
                'data' => $query->get(),
            ], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function chemList(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $query = DB::table(CHE_DETAILS)
                ->select(
                    CHE_DETAILS . '.*',
                    STK_DETAILS . '.unique_id as stock_unique_id',
                    STK_DETAILS . '.company_id',
                    STK_DETAILS . '.location',
                    STK_DETAILS . '.plant',
                    STK_DETAILS . '.department',
                    DB::raw("CASE WHEN " . CHE_CAT . ".category_status = '0' THEN NULL ELSE " . CHE_CAT . ".category END AS category"),
                    DB::raw("CASE WHEN " . CHE_SUBCAT . ".subcategory_status = '0' THEN NULL ELSE " . CHE_SUBCAT . ".subcategory END AS subcategory"),
                    DB::raw("CASE WHEN " . CHE_SUP . ".supplier_status = '0' THEN NULL ELSE " . CHE_SUP . ".company_name END AS supplier_name"),
                    DB::raw("CASE WHEN " . CHE_CHEM . ".chemical_status = '0' THEN NULL ELSE " . CHE_CHEM . ".chemical END AS chemical")
                )
                ->leftJoin(CHE_CAT, CHE_DETAILS . '.fk_cat_id', '=', CHE_CAT . '.id')
                ->leftJoin(CHE_SUBCAT, CHE_DETAILS . '.fk_subcat_id', '=', CHE_SUBCAT . '.id')
                ->leftJoin(CHE_CHEM, CHE_DETAILS . '.fk_chem_id', '=', CHE_CHEM . '.id')
                ->leftJoin(CHE_SUP, CHE_DETAILS . '.fk_supplier_id', '=', CHE_SUP . '.id')
                ->leftJoin(STK_DETAILS, CHE_DETAILS . '.fk_stock_id', '=', STK_DETAILS . '.id')
                ->where(CHE_DETAILS . '.chemical_status', '1')
                ->where(CHE_DETAILS . '.trash', 'NO');

            $compId = $this->resolveId($request->input('company_id') ?? $request->input('company') ?? $request->input('cont_company'));
            $locId = $this->resolveId($request->input('location') ?? $request->input('cont_location'));
            $unitId = $this->resolveId($request->input('plant') ?? $request->input('cont_unit'));
            $deptId = $this->resolveId($request->input('department') ?? $request->input('cont_dept'));

            if ($compId !== null && $compId !== '') {
                $query->where(STK_DETAILS . '.company_id', $compId);
            }
            if ($locId !== null && $locId !== '') {
                $query->where(STK_DETAILS . '.location', $locId);
            }
            if ($unitId !== null && $unitId !== '') {
                $query->where(STK_DETAILS . '.plant', $unitId);
            }
            if ($deptId !== null && $deptId !== '') {
                $query->where(STK_DETAILS . '.department', $deptId);
            }
            if ($request->filled('category')) {
                $query->where(CHE_DETAILS . '.fk_cat_id', $this->resolveId($request->category));
            }
            if ($request->filled('subcategory')) {
                $query->where(CHE_DETAILS . '.fk_subcat_id', $this->resolveId($request->subcategory));
            }
            if ($request->filled('chemical')) {
                $query->where(CHE_DETAILS . '.fk_chem_id', $this->resolveId($request->chemical));
            }
            if ($request->filled('supplier_data')) {
                $query->where(CHE_DETAILS . '.fk_supplier_id', $this->resolveId($request->supplier_data));
            }
            if ($request->filled('start_date')) {
                $query->where(CHE_DETAILS . '.purchase_date', $this->parseDate($request->start_date));
            }
            if ($request->filled('end_date')) {
                $query->where(CHE_DETAILS . '.expiry_date', $this->parseDate($request->end_date));
            }
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where(CHE_CAT . '.category', 'LIKE', "%{$search}%")
                        ->orWhere(CHE_SUBCAT . '.subcategory', 'LIKE', "%{$search}%")
                        ->orWhere(CHE_CHEM . '.chemical', 'LIKE', "%{$search}%")
                        ->orWhere(CHE_SUP . '.company_name', 'LIKE', "%{$search}%");
                });
            }

            $total = (clone $query)->count();
            $query->orderBy(CHE_DETAILS . '.id', 'DESC');
            if ($request->filled('length') && (int) $request->length > 0) {
                $query->offset((int) $request->input('start', 0))->limit((int) $request->length);
            }

            return response()->json([
                'status' => true,
                'message' => 'Chemical inventory list fetched successfully',
                'count' => $total,
                'data' => $query->get(),
            ], 200);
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

            $items = $this->extractStockItems($request);
            $merged = [
                'fk_supplier_id' => $this->resolveId($request->input('fk_supplier_id') ?? $request->input('supplier')),
                'company_id' => $this->resolveId($request->input('company_id') ?? $request->input('company') ?? $request->input('cont_company')),
                'location' => $this->resolveId($request->input('location') ?? $request->input('cont_location')),
                'plant' => $this->resolveId($request->input('plant') ?? $request->input('cont_unit')),
                'department' => $this->resolveId($request->input('department') ?? $request->input('cont_dept')),
                'items' => $items,
            ];

            $validator = Validator::make($merged, [
                'fk_supplier_id' => 'required|integer',
                'company_id' => 'required',
                'location' => 'required',
                'plant' => 'required',
                'department' => 'required',
                'items' => 'required|array|min:1',
                'items.*.cat_id' => 'required|integer',
                'items.*.subcat_id' => 'required|integer',
                'items.*.chem_id' => 'required|integer',
                'items.*.quantity' => 'required|numeric|min:1',
                'items.*.purchase_date' => 'required|date',
                'items.*.expiry_date' => 'required|date',
            ]);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $existingStock = $this->stock->where('fk_supplier_id', $merged['fk_supplier_id'])
                ->where('company_id', $merged['company_id'])
                ->where('plant', $merged['plant'])
                ->where('location', $merged['location'])
                ->where('department', $merged['department'])
                ->where('stock_status', '1')
                ->where('trash', 'NO')
                ->first();

            if ($existingStock) {
                $existingStock->update([
                    'updated_by' => $user->id,
                ]);
                $stock = $existingStock->fresh();
            } else {
                $stock = $this->stock->create([
                    'unique_id' => $request->input('unique_id') ?? $request->input('stock_id') ?? getsequence('chem_stock'),
                    'fk_supplier_id' => $merged['fk_supplier_id'],
                    'company_id' => $merged['company_id'],
                    'plant' => $merged['plant'],
                    'location' => $merged['location'],
                    'department' => $merged['department'],
                    'reported_by' => $request->input('reported_by') ?? $user->id,
                    'reported_at' => $this->parseDate($request->input('reported_at') ?? $request->input('reported_date')) ?? todayDbdate(),
                    'created_by' => $user->id,
                    'trash' => 'NO',
                ]);
            }

            $createdDetails = [];
            foreach ($items as $item) {
                $createdDetails[] = $this->chemDetails->create([
                    'fk_stock_id' => $stock->id,
                    'fk_supplier_id' => $merged['fk_supplier_id'],
                    'fk_cat_id' => $item['cat_id'],
                    'fk_subcat_id' => $item['subcat_id'],
                    'fk_chem_id' => $item['chem_id'],
                    'total_quantity' => $item['quantity'],
                    'balance_quantity' => $item['quantity'],
                    'purchase_date' => $item['purchase_date'],
                    'expiry_date' => $item['expiry_date'],
                    'created_by' => $user->id,
                ]);
            }

            return response()->json([
                'status' => true,
                'message' => __('common.created_success_msg'),
                'data' => [
                    'stock' => $stock,
                    'details' => $createdDetails,
                ]
            ], 200);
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

            $resolvedId = $this->resolveId($id);
            $stock = DB::table(STK_DETAILS)
                ->select(
                    STK_DETAILS . '.*',
                    CHE_SUP . '.supplier_un_id',
                    CHE_SUP . '.company_name as supplier_name',
                    CHE_SUP . '.email_id as supplier_email',
                    CHE_SUP . '.phone_number as supplier_phone',
                    COMP . '.company_name',
                    LOC . '.location_name',
                    UNT . '.unit_name',
                    DEPT . '.department_name'
                )
                ->leftJoin(CHE_SUP, STK_DETAILS . '.fk_supplier_id', '=', CHE_SUP . '.id')
                ->leftJoin(COMP, STK_DETAILS . '.company_id', '=', COMP . '.id')
                ->leftJoin(LOC, STK_DETAILS . '.location', '=', LOC . '.id')
                ->leftJoin(UNT, STK_DETAILS . '.plant', '=', UNT . '.id')
                ->leftJoin(DEPT, STK_DETAILS . '.department', '=', DEPT . '.id')
                ->where(STK_DETAILS . '.id', $resolvedId)
                ->where(STK_DETAILS . '.stock_status', '1')
                ->where(STK_DETAILS . '.trash', 'NO')
                ->first();

            if (!$stock) {
                return response()->json(['status' => false, 'message' => 'Chemical stock not found'], 404);
            }

            $details = DB::table(CHE_DETAILS)
                ->select(
                    CHE_DETAILS . '.*',
                    CHE_CAT . '.category as category_name',
                    CHE_SUBCAT . '.subcategory as subcategory_name',
                    CHE_CHEM . '.chemical as chemical_name'
                )
                ->leftJoin(CHE_CAT, CHE_DETAILS . '.fk_cat_id', '=', CHE_CAT . '.id')
                ->leftJoin(CHE_SUBCAT, CHE_DETAILS . '.fk_subcat_id', '=', CHE_SUBCAT . '.id')
                ->leftJoin(CHE_CHEM, CHE_DETAILS . '.fk_chem_id', '=', CHE_CHEM . '.id')
                ->where(CHE_DETAILS . '.fk_stock_id', $resolvedId)
                ->where(CHE_DETAILS . '.chemical_status', '1')
                ->where(CHE_DETAILS . '.trash', 'NO')
                ->get();

            return response()->json([
                'status' => true,
                'message' => 'Chemical stock details fetched successfully',
                'data' => [
                    'stock' => $stock,
                    'details' => $details,
                ]
            ], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function stockEdit($id)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $resolvedId = $this->resolveId($id);
            $stock = $this->stock->where('id', $resolvedId)
                ->where('stock_status', '1')
                ->where('trash', 'NO')
                ->first();

            if (!$stock) {
                return response()->json(['status' => false, 'message' => 'Chemical stock not found'], 404);
            }

            $details = $this->chemDetails->where('fk_stock_id', $resolvedId)
                ->where('chemical_status', '1')
                ->where('trash', 'NO')
                ->get();

            return response()->json([
                'status' => true,
                'message' => 'Chemical stock edit data fetched successfully',
                'data' => array_merge([
                    'stock' => $stock,
                    'details' => $details,
                ], $this->formLookups())
            ], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function stockUpdate(Request $request, $id)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $resolvedId = $this->resolveId($id);
            $stock = $this->stock->where('id', $resolvedId)
                ->where('stock_status', '1')
                ->where('trash', 'NO')
                ->first();

            if (!$stock) {
                return response()->json(['status' => false, 'message' => 'Chemical stock not found'], 404);
            }

            $items = $this->extractStockItems($request);
            $merged = [
                'fk_supplier_id' => $this->resolveId($request->input('fk_supplier_id') ?? $request->input('supplier_id') ?? $request->input('supplier') ?? $stock->fk_supplier_id),
                'company_id' => $this->resolveId($request->input('company_id') ?? $request->input('company') ?? $request->input('cont_company') ?? $stock->company_id),
                'location' => $this->resolveId($request->input('location') ?? $request->input('cont_location') ?? $stock->location),
                'plant' => $this->resolveId($request->input('plant') ?? $request->input('cont_unit') ?? $stock->plant),
                'department' => $this->resolveId($request->input('department') ?? $request->input('cont_dept') ?? $stock->department),
                'items' => $items,
            ];

            $validator = Validator::make($merged, [
                'fk_supplier_id' => 'required|integer',
                'company_id' => 'required',
                'location' => 'required',
                'plant' => 'required',
                'department' => 'required',
                'items' => 'required|array|min:1',
                'items.*.cat_id' => 'required|integer',
                'items.*.subcat_id' => 'required|integer',
                'items.*.chem_id' => 'required|integer',
                'items.*.quantity' => 'required|numeric|min:1',
                'items.*.purchase_date' => 'required|date',
                'items.*.expiry_date' => 'required|date',
            ]);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $stock->update([
                'fk_supplier_id' => $merged['fk_supplier_id'],
                'company_id' => $merged['company_id'],
                'location' => $merged['location'],
                'plant' => $merged['plant'],
                'department' => $merged['department'],
                'updated_by' => $user->id,
            ]);

            if (is_array($request->deleted_detail_ids) && !empty($request->deleted_detail_ids)) {
                $this->chemDetails->where('fk_stock_id', $resolvedId)
                    ->whereIn('id', $request->deleted_detail_ids)
                    ->update(['chemical_status' => '0', 'trash' => 'YES', 'updated_by' => $user->id]);
            }

            foreach ($items as $item) {
                $payload = [
                    'fk_stock_id' => $resolvedId,
                    'fk_supplier_id' => $merged['fk_supplier_id'],
                    'fk_cat_id' => $item['cat_id'],
                    'fk_subcat_id' => $item['subcat_id'],
                    'fk_chem_id' => $item['chem_id'],
                    'total_quantity' => $item['quantity'],
                    'balance_quantity' => $item['quantity'],
                    'purchase_date' => $item['purchase_date'],
                    'expiry_date' => $item['expiry_date'],
                ];
                if (!empty($item['chem_detail_id'])) {
                    $this->chemDetails->where('fk_stock_id', $resolvedId)
                        ->where('id', $item['chem_detail_id'])
                        ->update($payload + ['updated_by' => $user->id]);
                } else {
                    $this->chemDetails->create($payload + ['created_by' => $user->id]);
                }
            }

            return response()->json([
                'status' => true,
                'message' => __('common.updated_success_msg'),
                'data' => [
                    'stock' => $this->stock->find($resolvedId),
                    'details' => $this->chemDetails->where('fk_stock_id', $resolvedId)->where('chemical_status', '1')->where('trash', 'NO')->get(),
                ]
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

            $id = $this->resolveId($request->id);
            $validator = Validator::make(['id' => $id], ['id' => 'required|integer']);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $stock = $this->stock->where('id', $id)->where('trash', 'NO')->first();
            if (!$stock) {
                return response()->json(['status' => false, 'message' => 'Chemical stock not found'], 404);
            }

            $this->stock->where('id', $id)->update(['trash' => 'YES', 'stock_status' => '0', 'updated_by' => $user->id]);
            $this->chemDetails->where('fk_stock_id', $id)->update(['chemical_status' => '0', 'trash' => 'YES', 'updated_by' => $user->id]);

            return response()->json(['status' => true, 'message' => __('chemical.chem_stock_delete_succ')], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    // ==================== HANDLING: ISSUE ====================

    public function issueAdd()
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $availableStock = DB::table(CHE_DETAILS)
                ->select(
                    CHE_DETAILS . '.*',
                    CHE_CHEM . '.chemical',
                    CHE_CAT . '.category',
                    CHE_SUBCAT . '.subcategory',
                    CHE_SUP . '.company_name as supplier_name'
                )
                ->leftJoin(CHE_SUP, CHE_DETAILS . '.fk_supplier_id', '=', CHE_SUP . '.id')
                ->leftJoin(CHE_CAT, CHE_DETAILS . '.fk_cat_id', '=', CHE_CAT . '.id')
                ->leftJoin(CHE_SUBCAT, CHE_DETAILS . '.fk_subcat_id', '=', CHE_SUBCAT . '.id')
                ->leftJoin(CHE_CHEM, CHE_DETAILS . '.fk_chem_id', '=', CHE_CHEM . '.id')
                ->where(CHE_DETAILS . '.chemical_status', '1')
                ->where(CHE_DETAILS . '.trash', 'NO')
                ->where(CHE_DETAILS . '.balance_quantity', '>', 0)
                ->get();

            return response()->json([
                'status' => true,
                'message' => 'Chemical issue form data fetched successfully',
                'data' => array_merge([
                    'user_id' => $user->id,
                    'username' => getUsername($user->id),
                    'Designation' => getUserdesignation($user->id),
                    'currentDateTime' => Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
                    'availableStock' => $availableStock,
                ], $this->formLookups())
            ], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function issueList(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $Permission = PERMIS;
            $userType = $user->role;

            $query = DB::table(CHE_ISSUE_DETAILS)
                ->select(
                    CHE_ISSUE_DETAILS . '.*',
                    MAS_EMP . '.emp_name as employee_name',
                    DB::raw("CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
                    DB::raw("CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END AS location_name"),
                    DB::raw("CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END AS unit_name"),
                    DB::raw("CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END AS department_name"),
                    DB::raw("CASE WHEN " . CHE_CAT . ".category_status = '0' THEN NULL ELSE " . CHE_CAT . ".category END AS category_name"),
                    DB::raw("CASE WHEN " . CHE_SUBCAT . ".subcategory_status = '0' THEN NULL ELSE " . CHE_SUBCAT . ".subcategory END AS subcategory_name"),
                    DB::raw("CASE WHEN " . CHE_CHEM . ".chemical_status = '0' THEN NULL ELSE " . CHE_CHEM . ".chemical END AS chemical_name"),
                    DB::raw("CASE WHEN " . CHE_SUP . ".supplier_status = '0' THEN NULL ELSE " . CHE_SUP . ".company_name END AS supplier_name"),
                    DB::raw("(COALESCE(" . CHE_ISSUE_DETAILS . ".quantity_issued, 0) - COALESCE(" . CHE_ISSUE_DETAILS . ".qty_returned, 0)) AS returnable_quantity")
                )
                ->leftJoin(CHE_CAT, CHE_ISSUE_DETAILS . '.cat_id', '=', CHE_CAT . '.id')
                ->leftJoin(CHE_SUBCAT, CHE_ISSUE_DETAILS . '.subcat_id', '=', CHE_SUBCAT . '.id')
                ->leftJoin(CHE_CHEM, CHE_ISSUE_DETAILS . '.chem_id', '=', CHE_CHEM . '.id')
                ->leftJoin(CHE_SUP, CHE_ISSUE_DETAILS . '.fk_supplier_id', '=', CHE_SUP . '.id')
                ->leftJoin(MAS_EMP, CHE_ISSUE_DETAILS . '.emp_id', '=', MAS_EMP . '.user_id')
                ->leftJoin(COMP, CHE_ISSUE_DETAILS . '.company_id', '=', COMP . '.id')
                ->leftJoin(LOC, CHE_ISSUE_DETAILS . '.location', '=', LOC . '.id')
                ->leftJoin(UNT, CHE_ISSUE_DETAILS . '.plant', '=', UNT . '.id')
                ->leftJoin(DEPT, CHE_ISSUE_DETAILS . '.department', '=', DEPT . '.id')
                ->where(CHE_ISSUE_DETAILS . '.issue_status', '1')
                ->where(CHE_ISSUE_DETAILS . '.trash', 'NO');

            if (in_array($userType, $Permission['view_supadmin'])) {
                // Super admin sees all
            } elseif (in_array($userType, $Permission['view_ad'])) {
                $query->where(CHE_ISSUE_DETAILS . '.department', $user->department_id);
            } else {
                $query->where(CHE_ISSUE_DETAILS . '.emp_id', $user->id);
            }

            $compId = $this->resolveId($request->input('company_id') ?? $request->input('company') ?? $request->input('cont_company'));
            $locId = $this->resolveId($request->input('location') ?? $request->input('cont_location'));
            $unitId = $this->resolveId($request->input('plant') ?? $request->input('cont_unit'));
            $deptId = $this->resolveId($request->input('department') ?? $request->input('cont_dept'));

            if ($compId !== null && $compId !== '') {
                $query->where(CHE_ISSUE_DETAILS . '.company_id', $compId);
            }
            if ($locId !== null && $locId !== '') {
                $query->where(CHE_ISSUE_DETAILS . '.location', $locId);
            }
            if ($unitId !== null && $unitId !== '') {
                $query->where(CHE_ISSUE_DETAILS . '.plant', $unitId);
            }
            if ($deptId !== null && $deptId !== '') {
                $query->where(CHE_ISSUE_DETAILS . '.department', $deptId);
            }
            if ($request->filled('emp_id') || $request->filled('employee')) {
                $query->where(CHE_ISSUE_DETAILS . '.emp_id', $this->resolveId($request->input('emp_id') ?? $request->input('employee')));
            }
            if ($request->filled('category') || $request->filled('cat_id')) {
                $query->where(CHE_ISSUE_DETAILS . '.cat_id', $this->resolveId($request->input('cat_id') ?? $request->input('category')));
            }
            if ($request->filled('subcategory') || $request->filled('subcat_id')) {
                $query->where(CHE_ISSUE_DETAILS . '.subcat_id', $this->resolveId($request->input('subcat_id') ?? $request->input('subcategory')));
            }
            if ($request->filled('chemical') || $request->filled('chem_id')) {
                $query->where(CHE_ISSUE_DETAILS . '.chem_id', $this->resolveId($request->input('chem_id') ?? $request->input('chemical')));
            }
            if ($request->filled('start_date')) {
                $query->where(CHE_ISSUE_DETAILS . '.created_at', '>=', Carbon::parse($request->start_date)->startOfDay()->format('Y-m-d H:i:s'));
            }
            if ($request->filled('end_date')) {
                $query->where(CHE_ISSUE_DETAILS . '.created_at', '<=', Carbon::parse($request->end_date)->endOfDay()->format('Y-m-d H:i:s'));
            }
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where(MAS_EMP . '.emp_name', 'LIKE', "%{$search}%")
                        ->orWhere(COMP . '.company_name', 'LIKE', "%{$search}%")
                        ->orWhere(LOC . '.location_name', 'LIKE', "%{$search}%")
                        ->orWhere(UNT . '.unit_name', 'LIKE', "%{$search}%")
                        ->orWhere(DEPT . '.department_name', 'LIKE', "%{$search}%")
                        ->orWhere(CHE_CAT . '.category', 'LIKE', "%{$search}%")
                        ->orWhere(CHE_SUBCAT . '.subcategory', 'LIKE', "%{$search}%")
                        ->orWhere(CHE_CHEM . '.chemical', 'LIKE', "%{$search}%");
                });
            }

            $total = (clone $query)->count();
            $query->orderBy(CHE_ISSUE_DETAILS . '.id', 'DESC');
            if ($request->filled('length') && (int) $request->length > 0) {
                $query->offset((int) $request->input('start', 0))->limit((int) $request->length);
            }

            return response()->json([
                'status' => true,
                'message' => 'Chemical issue list fetched successfully',
                'count' => $total,
                'data' => $query->get(),
            ], 200);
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

            $empId = $this->resolveId($request->input('emp_id') ?? $request->input('employee'));
            $compId = $this->resolveId($request->input('company_id') ?? $request->input('company') ?? $request->input('cont_company'));
            $locId = $this->resolveId($request->input('location') ?? $request->input('cont_location'));
            $unitId = $this->resolveId($request->input('plant') ?? $request->input('cont_unit'));
            $deptId = $this->resolveId($request->input('department') ?? $request->input('cont_dept'));
            $catId = $this->resolveId($request->input('cat_id') ?? $request->input('category'));
            $subcatId = $this->resolveId($request->input('subcat_id') ?? $request->input('subcategory'));

            $stockRows = [];
            if (is_array($request->stock) && !empty($request->stock)) {
                foreach ($request->stock as $item) {
                    $qty = (int) ($item['chem_quantity'] ?? $item['quantity_issued'] ?? 0);
                    if ($qty > 0) {
                        $stockRows[] = [
                            'fk_chemdetails_id' => $item['auto_id'] ?? $item['fk_chemdetails_id'] ?? null,
                            'fk_supplier_id' => $item['fk_supplier_id'] ?? $request->input('fk_supplier_id'),
                            'chem_id' => $item['fk_chem_id'] ?? $item['chem_id'] ?? $request->input('chem_id'),
                            'cat_id' => $item['cat_id'] ?? $catId,
                            'subcat_id' => $item['subcat_id'] ?? $subcatId,
                            'quantity_issued' => $qty,
                        ];
                    }
                }
            } else {
                $stockRows[] = [
                    'fk_chemdetails_id' => $request->input('fk_chemdetails_id'),
                    'fk_supplier_id' => $request->input('fk_supplier_id'),
                    'chem_id' => $this->resolveId($request->input('chem_id') ?? $request->input('chemical')),
                    'cat_id' => $catId,
                    'subcat_id' => $subcatId,
                    'quantity_issued' => $request->input('quantity_issued'),
                ];
            }

            $validator = Validator::make([
                'emp_id' => $empId,
                'company_id' => $compId,
                'location' => $locId,
                'plant' => $unitId,
                'department' => $deptId,
                'items' => $stockRows,
            ], [
                'emp_id' => 'required|integer',
                'company_id' => 'required',
                'location' => 'required',
                'plant' => 'required',
                'department' => 'required',
                'items' => 'required|array|min:1',
                'items.*.fk_chemdetails_id' => 'required|integer',
                'items.*.quantity_issued' => 'required|numeric|min:1',
            ]);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $created = [];
            foreach ($stockRows as $row) {
                $chemDetail = $this->chemDetails->where('id', $row['fk_chemdetails_id'])
                    ->where('chemical_status', '1')
                    ->where('trash', 'NO')
                    ->first();

                if (!$chemDetail) {
                    return response()->json(['status' => false, 'message' => 'Chemical stock detail not found'], 404);
                }
                if ((int) $chemDetail->balance_quantity < (int) $row['quantity_issued']) {
                    return response()->json([
                        'status' => false,
                        'message' => 'Issued quantity exceeds available stock balance (' . $chemDetail->balance_quantity . ')',
                    ], 422);
                }

                $newBalance = max(((int) $chemDetail->balance_quantity) - ((int) $row['quantity_issued']), 0);
                $chemDetail->update([
                    'balance_quantity' => $newBalance,
                    'updated_by' => $user->id,
                ]);

                $created[] = $this->issue->create([
                    'fk_chemdetails_id' => $chemDetail->id,
                    'fk_supplier_id' => $row['fk_supplier_id'] ?? $chemDetail->fk_supplier_id,
                    'chem_id' => $row['chem_id'] ?? $chemDetail->fk_chem_id,
                    'cat_id' => $row['cat_id'] ?? $chemDetail->fk_cat_id,
                    'subcat_id' => $row['subcat_id'] ?? $chemDetail->fk_subcat_id,
                    'quantity_issued' => $row['quantity_issued'],
                    'qty_returned' => 0,
                    'emp_id' => $empId,
                    'signature' => $request->input('signature') ?? $user->id,
                    'company_id' => $compId,
                    'plant' => $unitId,
                    'location' => $locId,
                    'department' => $deptId,
                    'reported_by' => $request->input('reported_by') ?? $user->id,
                    'reported_at' => $this->parseDate($request->input('reported_at') ?? $request->input('reported_date')) ?? todayDbdate(),
                    'created_by' => $user->id,
                ]);
            }

            return response()->json([
                'status' => true,
                'message' => __('common.created_success_msg'),
                'data' => count($created) === 1 ? $created[0] : $created,
            ], 200);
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

            $resolvedId = $this->resolveId($id);
            $record = DB::table(CHE_ISSUE_DETAILS)
                ->select(
                    CHE_ISSUE_DETAILS . '.*',
                    MAS_EMP . '.emp_name as employee_name',
                    COMP . '.company_name',
                    LOC . '.location_name',
                    UNT . '.unit_name',
                    DEPT . '.department_name',
                    CHE_CAT . '.category as category_name',
                    CHE_SUBCAT . '.subcategory as subcategory_name',
                    CHE_CHEM . '.chemical as chemical_name',
                    CHE_SUP . '.company_name as supplier_name'
                )
                ->leftJoin(MAS_EMP, CHE_ISSUE_DETAILS . '.emp_id', '=', MAS_EMP . '.user_id')
                ->leftJoin(COMP, CHE_ISSUE_DETAILS . '.company_id', '=', COMP . '.id')
                ->leftJoin(LOC, CHE_ISSUE_DETAILS . '.location', '=', LOC . '.id')
                ->leftJoin(UNT, CHE_ISSUE_DETAILS . '.plant', '=', UNT . '.id')
                ->leftJoin(DEPT, CHE_ISSUE_DETAILS . '.department', '=', DEPT . '.id')
                ->leftJoin(CHE_CAT, CHE_ISSUE_DETAILS . '.cat_id', '=', CHE_CAT . '.id')
                ->leftJoin(CHE_SUBCAT, CHE_ISSUE_DETAILS . '.subcat_id', '=', CHE_SUBCAT . '.id')
                ->leftJoin(CHE_CHEM, CHE_ISSUE_DETAILS . '.chem_id', '=', CHE_CHEM . '.id')
                ->leftJoin(CHE_SUP, CHE_ISSUE_DETAILS . '.fk_supplier_id', '=', CHE_SUP . '.id')
                ->where(CHE_ISSUE_DETAILS . '.id', $resolvedId)
                ->where(CHE_ISSUE_DETAILS . '.issue_status', '1')
                ->where(CHE_ISSUE_DETAILS . '.trash', 'NO')
                ->first();

            if (!$record) {
                return response()->json(['status' => false, 'message' => 'Chemical issue record not found'], 404);
            }

            $employeeItems = DB::table(CHE_ISSUE_DETAILS)
                ->select(
                    CHE_ISSUE_DETAILS . '.*',
                    CHE_CHEM . '.chemical',
                    CHE_CHEM . '.chemical_filepath'
                )
                ->leftJoin(CHE_CHEM, CHE_ISSUE_DETAILS . '.chem_id', '=', CHE_CHEM . '.id')
                ->where(CHE_ISSUE_DETAILS . '.emp_id', $record->emp_id)
                ->where(CHE_ISSUE_DETAILS . '.issue_status', '1')
                ->where(CHE_ISSUE_DETAILS . '.trash', 'NO')
                ->get();

            return response()->json([
                'status' => true,
                'message' => 'Chemical issue details fetched successfully',
                'data' => [
                    'issue' => $record,
                    'employee_chemicals' => $employeeItems,
                ]
            ], 200);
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

            $id = $this->resolveId($request->id);
            $validator = Validator::make(['id' => $id], ['id' => 'required|integer']);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $record = $this->issue->where('id', $id)->where('trash', 'NO')->first();
            if (!$record) {
                return response()->json(['status' => false, 'message' => 'Chemical issue record not found'], 404);
            }

            $this->issue->where('id', $id)->update(['trash' => 'YES', 'issue_status' => '0', 'updated_by' => $user->id]);

            return response()->json(['status' => true, 'message' => 'Chemical issue deleted successfully'], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    // ==================== HANDLING: RETURN & UNUSABLE ====================

    public function returnAdd(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $issuedQuery = DB::table(CHE_ISSUE_DETAILS . ' as I')
                ->select(
                    'I.*',
                    DB::raw('(COALESCE(I.quantity_issued, 0) - COALESCE(I.qty_returned, 0)) AS quantity_issued_balance'),
                    'ch.chemical',
                    's.company_name as supplier_name',
                    'e.emp_name as employee_name'
                )
                ->leftJoin(CHE_CHEM . ' as ch', 'ch.id', '=', 'I.chem_id')
                ->leftJoin(CHE_SUP . ' as s', 's.id', '=', 'I.fk_supplier_id')
                ->leftJoin(MAS_EMP . ' as e', 'e.user_id', '=', 'I.emp_id')
                ->where('I.issue_status', '1')
                ->where('I.trash', 'NO')
                ->whereRaw('(COALESCE(I.quantity_issued, 0) - COALESCE(I.qty_returned, 0)) > 0');

            if ($request->filled('emp_id')) {
                $issuedQuery->where('I.emp_id', $this->resolveId($request->emp_id));
            }
            if ($request->filled('subcat_id')) {
                $issuedQuery->where('I.subcat_id', $this->resolveId($request->subcat_id));
            }

            return response()->json([
                'status' => true,
                'message' => 'Chemical return form data fetched successfully',
                'data' => array_merge([
                    'user_id' => $user->id,
                    'username' => getUsername($user->id),
                    'Designation' => getUserdesignation($user->id),
                    'currentDateTime' => Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
                    'returnableIssues' => $issuedQuery->get(),
                ], $this->formLookups())
            ], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function returnList(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $Permission = PERMIS;
            $userType = $user->role;

            $query = DB::table(CHE_RETURN_DETAILS)
                ->select(
                    CHE_RETURN_DETAILS . '.*',
                    MAS_EMP . '.emp_name as employee_name',
                    DB::raw("CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
                    DB::raw("CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END AS location_name"),
                    DB::raw("CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END AS unit_name"),
                    DB::raw("CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END AS department_name"),
                    DB::raw("CASE WHEN " . CHE_CAT . ".category_status = '0' THEN NULL ELSE " . CHE_CAT . ".category END AS category_name"),
                    DB::raw("CASE WHEN " . CHE_SUBCAT . ".subcategory_status = '0' THEN NULL ELSE " . CHE_SUBCAT . ".subcategory END AS subcategory_name"),
                    DB::raw("CASE WHEN " . CHE_CHEM . ".chemical_status = '0' THEN NULL ELSE " . CHE_CHEM . ".chemical END AS chemical_name"),
                    DB::raw("CASE WHEN " . CHE_SUP . ".supplier_status = '0' THEN NULL ELSE " . CHE_SUP . ".company_name END AS supplier_name")
                )
                ->leftJoin(CHE_CAT, CHE_RETURN_DETAILS . '.cat_id', '=', CHE_CAT . '.id')
                ->leftJoin(CHE_SUBCAT, CHE_RETURN_DETAILS . '.subcat_id', '=', CHE_SUBCAT . '.id')
                ->leftJoin(CHE_CHEM, CHE_RETURN_DETAILS . '.chem_id', '=', CHE_CHEM . '.id')
                ->leftJoin(CHE_SUP, CHE_RETURN_DETAILS . '.supplier_id', '=', CHE_SUP . '.id')
                ->leftJoin(MAS_EMP, CHE_RETURN_DETAILS . '.emp_id', '=', MAS_EMP . '.user_id')
                ->leftJoin(COMP, CHE_RETURN_DETAILS . '.fk_company_id', '=', COMP . '.id')
                ->leftJoin(LOC, CHE_RETURN_DETAILS . '.fk_location_id', '=', LOC . '.id')
                ->leftJoin(UNT, CHE_RETURN_DETAILS . '.fk_plant_id', '=', UNT . '.id')
                ->leftJoin(DEPT, CHE_RETURN_DETAILS . '.fk_department_id', '=', DEPT . '.id')
                ->where(CHE_RETURN_DETAILS . '.return_status', '1')
                ->where(CHE_RETURN_DETAILS . '.trash', 'NO');

            if (in_array($userType, $Permission['view_supadmin'])) {
                // Super admin sees all
            } elseif (in_array($userType, $Permission['view_ad'])) {
                $query->where(CHE_RETURN_DETAILS . '.fk_department_id', $user->department_id);
            } else {
                $query->where(CHE_RETURN_DETAILS . '.emp_id', $user->id);
            }

            $compId = $this->resolveId($request->input('fk_company_id') ?? $request->input('company_id') ?? $request->input('company') ?? $request->input('cont_company'));
            $locId = $this->resolveId($request->input('fk_location_id') ?? $request->input('location') ?? $request->input('cont_location'));
            $unitId = $this->resolveId($request->input('fk_plant_id') ?? $request->input('plant') ?? $request->input('cont_unit'));
            $deptId = $this->resolveId($request->input('fk_department_id') ?? $request->input('department') ?? $request->input('cont_dept'));

            if ($compId !== null && $compId !== '') {
                $query->where(CHE_RETURN_DETAILS . '.fk_company_id', $compId);
            }
            if ($locId !== null && $locId !== '') {
                $query->where(CHE_RETURN_DETAILS . '.fk_location_id', $locId);
            }
            if ($unitId !== null && $unitId !== '') {
                $query->where(CHE_RETURN_DETAILS . '.fk_plant_id', $unitId);
            }
            if ($deptId !== null && $deptId !== '') {
                $query->where(CHE_RETURN_DETAILS . '.fk_department_id', $deptId);
            }
            if ($request->filled('emp_id') || $request->filled('employee')) {
                $query->where(CHE_RETURN_DETAILS . '.emp_id', $this->resolveId($request->input('emp_id') ?? $request->input('employee')));
            }
            if ($request->filled('category') || $request->filled('cat_id')) {
                $query->where(CHE_RETURN_DETAILS . '.cat_id', $this->resolveId($request->input('cat_id') ?? $request->input('category')));
            }
            if ($request->filled('subcategory') || $request->filled('subcat_id')) {
                $query->where(CHE_RETURN_DETAILS . '.subcat_id', $this->resolveId($request->input('subcat_id') ?? $request->input('subcategory')));
            }
            if ($request->filled('chemical') || $request->filled('chem_id')) {
                $query->where(CHE_RETURN_DETAILS . '.chem_id', $this->resolveId($request->input('chem_id') ?? $request->input('chemical')));
            }
            if ($request->filled('start_date')) {
                $query->where(CHE_RETURN_DETAILS . '.created_at', '>=', Carbon::parse($request->start_date)->startOfDay()->format('Y-m-d H:i:s'));
            }
            if ($request->filled('end_date')) {
                $query->where(CHE_RETURN_DETAILS . '.created_at', '<=', Carbon::parse($request->end_date)->endOfDay()->format('Y-m-d H:i:s'));
            }
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where(MAS_EMP . '.emp_name', 'LIKE', "%{$search}%")
                        ->orWhere(COMP . '.company_name', 'LIKE', "%{$search}%")
                        ->orWhere(LOC . '.location_name', 'LIKE', "%{$search}%")
                        ->orWhere(UNT . '.unit_name', 'LIKE', "%{$search}%")
                        ->orWhere(DEPT . '.department_name', 'LIKE', "%{$search}%")
                        ->orWhere(CHE_CAT . '.category', 'LIKE', "%{$search}%")
                        ->orWhere(CHE_SUBCAT . '.subcategory', 'LIKE', "%{$search}%")
                        ->orWhere(CHE_CHEM . '.chemical', 'LIKE', "%{$search}%");
                });
            }

            $total = (clone $query)->count();
            $query->orderBy(CHE_RETURN_DETAILS . '.id', 'DESC');
            if ($request->filled('length') && (int) $request->length > 0) {
                $query->offset((int) $request->input('start', 0))->limit((int) $request->length);
            }

            return response()->json([
                'status' => true,
                'message' => 'Chemical return list fetched successfully',
                'count' => $total,
                'data' => $query->get(),
            ], 200);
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

            $returnRows = [];
            if (is_array($request->stock) && !empty($request->stock)) {
                foreach ($request->stock as $item) {
                    $qty = (int) ($item['return_quantity'] ?? 0);
                    if ($qty > 0) {
                        $returnRows[] = [
                            'issue_id' => $item['issue_id'] ?? null,
                            'return_quantity' => $qty,
                            'isdamage' => (int) ($item['is_damage'] ?? $item['isdamage'] ?? 0),
                            'isusable' => (int) ($item['damage_status'] ?? $item['isusable'] ?? 1),
                            'supplier_id' => $item['fk_supplier_id'] ?? $item['supplier_id'] ?? null,
                            'chem_id' => $item['fk_chem_id'] ?? $item['chem_id'] ?? null,
                        ];
                    }
                }
            } else {
                $returnRows[] = [
                    'issue_id' => $this->resolveId($request->input('issue_id')),
                    'return_quantity' => $request->input('return_quantity'),
                    'isdamage' => (int) ($request->input('isdamage') ?? $request->input('is_damage') ?? 0),
                    'isusable' => (int) ($request->input('isusable') ?? $request->input('damage_status') ?? 1),
                    'supplier_id' => $request->input('supplier_id'),
                    'chem_id' => $request->input('chem_id'),
                ];
            }

            $validator = Validator::make(['items' => $returnRows], [
                'items' => 'required|array|min:1',
                'items.*.issue_id' => 'required|integer',
                'items.*.return_quantity' => 'required|numeric|min:1',
            ]);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $compId = $this->resolveId($request->input('fk_company_id') ?? $request->input('cont_company'));
            $unitId = $this->resolveId($request->input('fk_plant_id') ?? $request->input('cont_unit'));
            $locId = $this->resolveId($request->input('fk_location_id') ?? $request->input('cont_location'));
            $deptId = $this->resolveId($request->input('fk_department_id') ?? $request->input('cont_dept'));
            $empId = $this->resolveId($request->input('emp_id') ?? $request->input('employee'));
            $catId = $this->resolveId($request->input('cat_id') ?? $request->input('category'));
            $subcatId = $this->resolveId($request->input('subcat_id') ?? $request->input('subcategory'));

            $created = [];
            foreach ($returnRows as $row) {
                $issue = $this->issue->where('id', $row['issue_id'])
                    ->where('issue_status', '1')
                    ->where('trash', 'NO')
                    ->first();

                if (!$issue) {
                    return response()->json(['status' => false, 'message' => 'Chemical issue record not found'], 404);
                }

                $remaining = ((int) $issue->quantity_issued) - ((int) ($issue->qty_returned ?? 0));
                if ((int) $row['return_quantity'] > $remaining) {
                    return response()->json([
                        'status' => false,
                        'message' => 'Return quantity exceeds remaining issued quantity (' . $remaining . ')',
                    ], 422);
                }

                $record = $this->returnModel->create([
                    'returned_by' => $request->input('returned_by') ?? $request->input('return_reporter_id') ?? $user->id,
                    'returned_date' => $this->parseDateTime($request->input('returned_date') ?? $request->input('reported_date')),
                    'fk_company_id' => $compId ?? $issue->company_id,
                    'fk_plant_id' => $unitId ?? $issue->plant,
                    'fk_location_id' => $locId ?? $issue->location,
                    'fk_department_id' => $deptId ?? $issue->department,
                    'issue_id' => $issue->id,
                    'emp_id' => $empId ?? $issue->emp_id,
                    'cat_id' => $catId ?? $issue->cat_id,
                    'subcat_id' => $subcatId ?? $issue->subcat_id,
                    'chem_id' => $row['chem_id'] ?? $issue->chem_id,
                    'supplier_id' => $row['supplier_id'] ?? $issue->fk_supplier_id,
                    'return_quantity' => $row['return_quantity'],
                    'isdamage' => $row['isdamage'],
                    'isusable' => $row['isusable'],
                    'return_signature' => $request->input('return_signature') ?? $request->input('return_reporter_id') ?? $user->id,
                    'created_by' => $user->id,
                ]);

                $issue->update([
                    'qty_returned' => ((int) ($issue->qty_returned ?? 0)) + ((int) $row['return_quantity']),
                    'updated_by' => $user->id,
                ]);

                if ((int) $row['isusable'] === 1 && $issue->fk_chemdetails_id) {
                    $chemDetail = $this->chemDetails->where('id', $issue->fk_chemdetails_id)->first();
                    if ($chemDetail) {
                        $chemDetail->update([
                            'balance_quantity' => ((int) $chemDetail->balance_quantity) + ((int) $row['return_quantity']),
                            'updated_by' => $user->id,
                        ]);
                    }
                }

                $created[] = $record;
            }

            return response()->json([
                'status' => true,
                'message' => __('common.created_success_msg'),
                'data' => count($created) === 1 ? $created[0] : $created,
            ], 200);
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

            $resolvedId = $this->resolveId($id);
            $record = DB::table(CHE_RETURN_DETAILS)
                ->select(
                    CHE_RETURN_DETAILS . '.*',
                    MAS_EMP . '.emp_name as employee_name',
                    COMP . '.company_name',
                    LOC . '.location_name',
                    UNT . '.unit_name',
                    DEPT . '.department_name',
                    CHE_CAT . '.category as category_name',
                    CHE_SUBCAT . '.subcategory as subcategory_name',
                    CHE_CHEM . '.chemical as chemical_name',
                    CHE_SUP . '.company_name as supplier_name'
                )
                ->leftJoin(MAS_EMP, CHE_RETURN_DETAILS . '.emp_id', '=', MAS_EMP . '.user_id')
                ->leftJoin(COMP, CHE_RETURN_DETAILS . '.fk_company_id', '=', COMP . '.id')
                ->leftJoin(LOC, CHE_RETURN_DETAILS . '.fk_location_id', '=', LOC . '.id')
                ->leftJoin(UNT, CHE_RETURN_DETAILS . '.fk_plant_id', '=', UNT . '.id')
                ->leftJoin(DEPT, CHE_RETURN_DETAILS . '.fk_department_id', '=', DEPT . '.id')
                ->leftJoin(CHE_CAT, CHE_RETURN_DETAILS . '.cat_id', '=', CHE_CAT . '.id')
                ->leftJoin(CHE_SUBCAT, CHE_RETURN_DETAILS . '.subcat_id', '=', CHE_SUBCAT . '.id')
                ->leftJoin(CHE_CHEM, CHE_RETURN_DETAILS . '.chem_id', '=', CHE_CHEM . '.id')
                ->leftJoin(CHE_SUP, CHE_RETURN_DETAILS . '.supplier_id', '=', CHE_SUP . '.id')
                ->where(CHE_RETURN_DETAILS . '.id', $resolvedId)
                ->where(CHE_RETURN_DETAILS . '.return_status', '1')
                ->where(CHE_RETURN_DETAILS . '.trash', 'NO')
                ->first();

            if (!$record) {
                return response()->json(['status' => false, 'message' => 'Chemical return record not found'], 404);
            }

            $employeeReturns = DB::table(CHE_RETURN_DETAILS)
                ->select(
                    CHE_RETURN_DETAILS . '.*',
                    CHE_CHEM . '.chemical',
                    CHE_CHEM . '.chemical_filepath'
                )
                ->leftJoin(CHE_CHEM, CHE_RETURN_DETAILS . '.chem_id', '=', CHE_CHEM . '.id')
                ->where(CHE_RETURN_DETAILS . '.emp_id', $record->emp_id)
                ->where(CHE_RETURN_DETAILS . '.return_status', '1')
                ->where(CHE_RETURN_DETAILS . '.trash', 'NO')
                ->get();

            return response()->json([
                'status' => true,
                'message' => 'Chemical return details fetched successfully',
                'data' => [
                    'return' => $record,
                    'employee_returns' => $employeeReturns,
                ]
            ], 200);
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

            $id = $this->resolveId($request->id);
            $validator = Validator::make(['id' => $id], ['id' => 'required|integer']);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $record = $this->returnModel->where('id', $id)->where('trash', 'NO')->first();
            if (!$record) {
                return response()->json(['status' => false, 'message' => 'Chemical return record not found'], 404);
            }

            $this->returnModel->where('id', $id)->update(['trash' => 'YES', 'return_status' => '0', 'updated_by' => $user->id]);

            return response()->json(['status' => true, 'message' => 'Chemical return deleted successfully'], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function unusableList(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $Permission = PERMIS;
            $userType = $user->role;

            $query = DB::table(CHE_RETURN_DETAILS)
                ->select(
                    CHE_RETURN_DETAILS . '.emp_id',
                    MAS_EMP . '.emp_name as employee_name',
                    DB::raw("MAX(CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END) AS company_name"),
                    DB::raw("MAX(CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END) AS location_name"),
                    DB::raw("MAX(CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END) AS unit_name"),
                    DB::raw("MAX(CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END) AS department_name"),
                    DB::raw("GROUP_CONCAT(DISTINCT CASE WHEN " . CHE_CAT . ".category_status = '1' THEN " . CHE_CAT . ".category END SEPARATOR ', ') AS categories"),
                    DB::raw("GROUP_CONCAT(DISTINCT CASE WHEN " . CHE_SUBCAT . ".subcategory_status = '1' THEN " . CHE_SUBCAT . ".subcategory END SEPARATOR ', ') AS subcategories"),
                    DB::raw("GROUP_CONCAT(DISTINCT CASE WHEN " . CHE_CHEM . ".chemical_status = '1' THEN " . CHE_CHEM . ".chemical END SEPARATOR ', ') AS chemicals"),
                    DB::raw("SUM(" . CHE_RETURN_DETAILS . ".return_quantity) as total_unusable_qty"),
                    DB::raw("MAX(" . CHE_RETURN_DETAILS . ".created_at) as latest_created")
                )
                ->leftJoin(CHE_CAT, CHE_RETURN_DETAILS . '.cat_id', '=', CHE_CAT . '.id')
                ->leftJoin(CHE_SUBCAT, CHE_RETURN_DETAILS . '.subcat_id', '=', CHE_SUBCAT . '.id')
                ->leftJoin(CHE_CHEM, CHE_RETURN_DETAILS . '.chem_id', '=', CHE_CHEM . '.id')
                ->leftJoin(MAS_EMP, CHE_RETURN_DETAILS . '.emp_id', '=', MAS_EMP . '.user_id')
                ->leftJoin(COMP, CHE_RETURN_DETAILS . '.fk_company_id', '=', COMP . '.id')
                ->leftJoin(LOC, CHE_RETURN_DETAILS . '.fk_location_id', '=', LOC . '.id')
                ->leftJoin(DEPT, CHE_RETURN_DETAILS . '.fk_department_id', '=', DEPT . '.id')
                ->leftJoin(UNT, CHE_RETURN_DETAILS . '.fk_plant_id', '=', UNT . '.id')
                ->where(CHE_RETURN_DETAILS . '.return_status', '1')
                ->where(CHE_RETURN_DETAILS . '.isusable', '0')
                ->where(CHE_RETURN_DETAILS . '.trash', 'NO')
                ->groupBy(
                    CHE_RETURN_DETAILS . '.emp_id',
                    MAS_EMP . '.emp_name',
                    COMP . '.company_name',
                    LOC . '.location_name',
                    UNT . '.unit_name',
                    DEPT . '.department_name'
                );

            if (in_array($userType, $Permission['view_supadmin'])) {
                // Super admin sees all
            } elseif (in_array($userType, $Permission['view_ad'])) {
                $query->where(CHE_RETURN_DETAILS . '.fk_department_id', $user->department_id);
            } else {
                $query->where(CHE_RETURN_DETAILS . '.emp_id', $user->id);
            }

            if ($request->filled('company_id') || $request->filled('company') || $request->filled('cont_company')) {
                $query->where(CHE_RETURN_DETAILS . '.fk_company_id', $this->resolveId($request->input('company_id') ?? $request->input('company') ?? $request->input('cont_company')));
            }
            if ($request->filled('location') || $request->filled('cont_location')) {
                $query->where(CHE_RETURN_DETAILS . '.fk_location_id', $this->resolveId($request->input('location') ?? $request->input('cont_location')));
            }
            if ($request->filled('plant') || $request->filled('cont_unit')) {
                $query->where(CHE_RETURN_DETAILS . '.fk_plant_id', $this->resolveId($request->input('plant') ?? $request->input('cont_unit')));
            }
            if ($request->filled('department') || $request->filled('cont_dept')) {
                $query->where(CHE_RETURN_DETAILS . '.fk_department_id', $this->resolveId($request->input('department') ?? $request->input('cont_dept')));
            }
            if ($request->filled('emp_id') || $request->filled('employee')) {
                $query->where(CHE_RETURN_DETAILS . '.emp_id', $this->resolveId($request->input('emp_id') ?? $request->input('employee')));
            }
            if ($request->filled('start_date')) {
                $query->where(CHE_RETURN_DETAILS . '.created_at', '>=', Carbon::parse($request->start_date)->startOfDay()->format('Y-m-d H:i:s'));
            }
            if ($request->filled('end_date')) {
                $query->where(CHE_RETURN_DETAILS . '.created_at', '<=', Carbon::parse($request->end_date)->endOfDay()->format('Y-m-d H:i:s'));
            }

            $list = $query->orderBy(CHE_RETURN_DETAILS . '.emp_id', 'DESC')->get();

            return response()->json([
                'status' => true,
                'message' => 'Unusable chemical list fetched successfully',
                'count' => $list->count(),
                'data' => $list,
            ], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function unusableView($emp_id)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $resolvedEmpId = $this->resolveId($emp_id);
            $items = DB::table(CHE_RETURN_DETAILS)
                ->select(
                    CHE_RETURN_DETAILS . '.*',
                    MAS_EMP . '.emp_name as employee_name',
                    CHE_CAT . '.category as category_name',
                    CHE_SUBCAT . '.subcategory as subcategory_name',
                    CHE_CHEM . '.chemical as chemical_name',
                    CHE_SUP . '.company_name as supplier_name'
                )
                ->leftJoin(MAS_EMP, CHE_RETURN_DETAILS . '.emp_id', '=', MAS_EMP . '.user_id')
                ->leftJoin(CHE_CAT, CHE_RETURN_DETAILS . '.cat_id', '=', CHE_CAT . '.id')
                ->leftJoin(CHE_SUBCAT, CHE_RETURN_DETAILS . '.subcat_id', '=', CHE_SUBCAT . '.id')
                ->leftJoin(CHE_CHEM, CHE_RETURN_DETAILS . '.chem_id', '=', CHE_CHEM . '.id')
                ->leftJoin(CHE_SUP, CHE_RETURN_DETAILS . '.supplier_id', '=', CHE_SUP . '.id')
                ->where(CHE_RETURN_DETAILS . '.emp_id', $resolvedEmpId)
                ->where(CHE_RETURN_DETAILS . '.return_status', '1')
                ->where(CHE_RETURN_DETAILS . '.isusable', '0')
                ->where(CHE_RETURN_DETAILS . '.trash', 'NO')
                ->get();

            if ($items->isEmpty()) {
                return response()->json(['status' => false, 'message' => 'Unusable chemical records not found'], 404);
            }

            return response()->json([
                'status' => true,
                'message' => 'Unusable chemical details fetched successfully',
                'data' => $items,
            ], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }
}
