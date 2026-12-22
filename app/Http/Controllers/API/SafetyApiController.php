<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Admin\EmployeeManagement\Employee;
use App\Models\Admin\Master\Company;
use App\Models\Admin\Master\Department;
use App\Models\Admin\Master\Location;
use App\Models\Admin\Master\Unit;
use App\Models\Safety_Models\Safety_Ppe_Eq_Details_Model;
use App\Models\Safety_Models\Safety_Ppe_Equipment_Model;
use App\Models\Safety_Models\Safety_Ppe_Issue_Model;
use App\Models\Safety_Models\Safety_Ppe_Master_Model;
use App\Models\Safety_Models\Safety_Ppe_Return_Model;
use App\Models\Safety_Models\Safety_Ppe_Stock_Model;
use App\Models\Safety_Models\Safety_Ppe_Subcat_Model;
use App\Models\Safety_Models\Safety_Ppe_Supplier_Model;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class SafetyApiController extends Controller
{
    private $category;
    private $subcat;
    private $equipment;
    private $supplier;
    private $stock;
    private $eqDetails;
    private $issue;
    private $returnModel;
    private $company;
    private $location;
    private $unit;
    private $department;
    private $employee;

    public function __construct()
    {
        $this->category = new Safety_Ppe_Master_Model();
        $this->subcat = new Safety_Ppe_Subcat_Model();
        $this->equipment = new Safety_Ppe_Equipment_Model();
        $this->supplier = new Safety_Ppe_Supplier_Model();
        $this->stock = new Safety_Ppe_Stock_Model();
        $this->eqDetails = new Safety_Ppe_Eq_Details_Model();
        $this->issue = new Safety_Ppe_Issue_Model();
        $this->returnModel = new Safety_Ppe_Return_Model();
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
            if (preg_match('/^\d{2}-\d{2}-\d{4}/', $raw)) {
                return Carbon::parse($raw)->format('Y-m-d H:i:s');
            }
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
            'equipments' => $this->equipment->select('id', 'fk_cat_id', 'fk_subcat_id', 'equipment')->where('equipment_status', '1')->where('trash', 'NO')->get(),
            'employees' => $this->employee->select('user_id', 'emp_name', 'department')->where('trash', 'NO')->get(),
        ];
    }

    private function extractStockItems(Request $request): array
    {
        if (is_array($request->items) && !empty($request->items)) {
            $rows = [];
            foreach ($request->items as $row) {
                $rows[] = [
                    'eq_detail_id' => $row['eq_detail_id'] ?? $row['id'] ?? null,
                    'cat_id' => $this->resolveId($row['fk_cat_id'] ?? $row['category'] ?? null),
                    'subcat_id' => $this->resolveId($row['fk_subcat_id'] ?? $row['subcategory'] ?? null),
                    'equipment_id' => $this->resolveId($row['fk_equipment_id'] ?? $row['equipment'] ?? null),
                    'quantity' => $row['total_quantity'] ?? $row['quantity'] ?? null,
                    'purchase_date' => $this->parseDate($row['purchase_date'] ?? null),
                    'expiry_date' => $this->parseDate($row['expiry_date'] ?? null),
                ];
            }
            return $rows;
        }

        $categories = (array) $request->input('category', []);
        $subcategories = (array) $request->input('subcategory', []);
        $equipments = (array) $request->input('equipment', []);
        $quantities = (array) $request->input('quantity', []);
        $purchaseDates = (array) $request->input('purchase_date', []);
        $expiryDates = (array) $request->input('expiry_date', []);
        $eqDetailIds = (array) $request->input('eq_detail_id', []);

        if (empty($categories) && ($request->filled('fk_cat_id') || $request->filled('fk_equipment_id'))) {
            return [[
                'eq_detail_id' => $request->input('eq_detail_id'),
                'cat_id' => $this->resolveId($request->input('fk_cat_id')),
                'subcat_id' => $this->resolveId($request->input('fk_subcat_id')),
                'equipment_id' => $this->resolveId($request->input('fk_equipment_id')),
                'quantity' => $request->input('total_quantity') ?? $request->input('quantity'),
                'purchase_date' => $this->parseDate($request->input('purchase_date')),
                'expiry_date' => $this->parseDate($request->input('expiry_date')),
            ]];
        }

        $rows = [];
        foreach ($categories as $idx => $cat) {
            $rows[] = [
                'eq_detail_id' => $eqDetailIds[$idx] ?? null,
                'cat_id' => $this->resolveId($cat),
                'subcat_id' => $this->resolveId($subcategories[$idx] ?? null),
                'equipment_id' => $this->resolveId($equipments[$idx] ?? null),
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
                'message' => 'Equipment stock form data fetched successfully',
                'data' => array_merge([
                    'user_id' => $user->id,
                    'username' => getUsername($user->id),
                    'Designation' => getUserdesignation($user->id),
                    'currentDateTime' => Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
                    'stockuniq' => getsequence('stock'),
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

            $query = DB::table(STOCK_DETAILS)
                ->select(
                    STOCK_DETAILS . '.*',
                    DB::raw("CASE WHEN " . PPE_SUP . ".supplier_status = '0' THEN NULL ELSE " . PPE_SUP . ".supplier_un_id END AS supplier_un_id"),
                    DB::raw("CASE WHEN " . PPE_SUP . ".supplier_status = '0' THEN NULL ELSE " . PPE_SUP . ".company_name END AS supplier_name"),
                    DB::raw("CASE WHEN " . PPE_SUP . ".supplier_status = '0' THEN NULL ELSE " . PPE_SUP . ".phone_number END AS supplier_phone"),
                    DB::raw("CASE WHEN " . PPE_SUP . ".supplier_status = '0' THEN NULL ELSE " . PPE_SUP . ".email_id END AS supplier_email"),
                    DB::raw("CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
                    DB::raw("CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END AS location_name"),
                    DB::raw("CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END AS unit_name"),
                    DB::raw("CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END AS department_name")
                )
                ->leftJoin(PPE_SUP, STOCK_DETAILS . '.fk_supplier_id', '=', PPE_SUP . '.id')
                ->leftJoin(COMP, STOCK_DETAILS . '.company', '=', COMP . '.id')
                ->leftJoin(LOC, STOCK_DETAILS . '.location', '=', LOC . '.id')
                ->leftJoin(UNT, STOCK_DETAILS . '.plant', '=', UNT . '.id')
                ->leftJoin(DEPT, STOCK_DETAILS . '.department', '=', DEPT . '.id')
                ->where(STOCK_DETAILS . '.stock_status', '1')
                ->where(STOCK_DETAILS . '.trash', 'NO');

            $compId = $this->resolveId($request->input('company') ?? $request->input('cont_company'));
            $locId = $this->resolveId($request->input('location') ?? $request->input('cont_location'));
            $unitId = $this->resolveId($request->input('plant') ?? $request->input('cont_unit'));
            $deptId = $this->resolveId($request->input('department') ?? $request->input('cont_dept'));
            $supId = $this->resolveId($request->input('fk_supplier_id') ?? $request->input('supplier_data'));

            if ($compId !== null && $compId !== '') {
                $query->where(STOCK_DETAILS . '.company', $compId);
            }
            if ($locId !== null && $locId !== '') {
                $query->where(STOCK_DETAILS . '.location', $locId);
            }
            if ($unitId !== null && $unitId !== '') {
                $query->where(STOCK_DETAILS . '.plant', $unitId);
            }
            if ($deptId !== null && $deptId !== '') {
                $query->where(STOCK_DETAILS . '.department', $deptId);
            }
            if ($supId !== null && $supId !== '') {
                $query->where(STOCK_DETAILS . '.fk_supplier_id', $supId);
            }

            if ($request->filled('start_date')) {
                $query->where(STOCK_DETAILS . '.created_at', '>=', Carbon::parse($request->start_date)->startOfDay()->format('Y-m-d H:i:s'));
            }
            if ($request->filled('end_date')) {
                $query->where(STOCK_DETAILS . '.created_at', '<=', Carbon::parse($request->end_date)->endOfDay()->format('Y-m-d H:i:s'));
            }

            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where(STOCK_DETAILS . '.unique_id', 'LIKE', "%{$search}%")
                        ->orWhere(PPE_SUP . '.supplier_un_id', 'LIKE', "%{$search}%")
                        ->orWhere(PPE_SUP . '.company_name', 'LIKE', "%{$search}%")
                        ->orWhere(COMP . '.company_name', 'LIKE', "%{$search}%")
                        ->orWhere(LOC . '.location_name', 'LIKE', "%{$search}%")
                        ->orWhere(UNT . '.unit_name', 'LIKE', "%{$search}%")
                        ->orWhere(DEPT . '.department_name', 'LIKE', "%{$search}%");
                });
            }

            $total = (clone $query)->count();
            $query->orderBy(STOCK_DETAILS . '.id', 'DESC');
            if ($request->filled('length') && (int) $request->length > 0) {
                $query->offset((int) $request->input('start', 0))->limit((int) $request->length);
            }
            $list = $query->get();

            return response()->json([
                'status' => true,
                'message' => 'Equipment stock list fetched successfully',
                'count' => $total,
                'data' => $list,
            ], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function equipList(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $query = DB::table(EQ_DETAILS)
                ->select(
                    EQ_DETAILS . '.*',
                    STOCK_DETAILS . '.unique_id as stock_unique_id',
                    STOCK_DETAILS . '.company',
                    STOCK_DETAILS . '.location',
                    STOCK_DETAILS . '.plant',
                    STOCK_DETAILS . '.department',
                    DB::raw("CASE WHEN " . PPE_CAT . ".category_status = '0' THEN NULL ELSE " . PPE_CAT . ".category END AS category"),
                    DB::raw("CASE WHEN " . PPE_SUBCAT . ".subcategory_status = '0' THEN NULL ELSE " . PPE_SUBCAT . ".subcategory END AS subcategory"),
                    DB::raw("CASE WHEN " . PPE_SUP . ".supplier_status = '0' THEN NULL ELSE " . PPE_SUP . ".company_name END AS supplier_name"),
                    DB::raw("CASE WHEN " . PPE_EQUIP . ".equipment_status = '0' THEN NULL ELSE " . PPE_EQUIP . ".equipment END AS equipment")
                )
                ->leftJoin(PPE_CAT, EQ_DETAILS . '.fk_cat_id', '=', PPE_CAT . '.id')
                ->leftJoin(PPE_SUBCAT, EQ_DETAILS . '.fk_subcat_id', '=', PPE_SUBCAT . '.id')
                ->leftJoin(PPE_EQUIP, EQ_DETAILS . '.fk_equipment_id', '=', PPE_EQUIP . '.id')
                ->leftJoin(PPE_SUP, EQ_DETAILS . '.fk_supplier_id', '=', PPE_SUP . '.id')
                ->leftJoin(STOCK_DETAILS, EQ_DETAILS . '.fk_stock_id', '=', STOCK_DETAILS . '.id')
                ->where(EQ_DETAILS . '.equipment_status', '1')
                ->where(EQ_DETAILS . '.trash', 'NO');

            $compId = $this->resolveId($request->input('company') ?? $request->input('cont_company'));
            $locId = $this->resolveId($request->input('location') ?? $request->input('cont_location'));
            $unitId = $this->resolveId($request->input('plant') ?? $request->input('cont_unit'));
            $deptId = $this->resolveId($request->input('department') ?? $request->input('cont_dept'));

            if ($compId !== null && $compId !== '') {
                $query->where(STOCK_DETAILS . '.company', $compId);
            }
            if ($locId !== null && $locId !== '') {
                $query->where(STOCK_DETAILS . '.location', $locId);
            }
            if ($unitId !== null && $unitId !== '') {
                $query->where(STOCK_DETAILS . '.plant', $unitId);
            }
            if ($deptId !== null && $deptId !== '') {
                $query->where(STOCK_DETAILS . '.department', $deptId);
            }
            if ($request->filled('category')) {
                $query->where(EQ_DETAILS . '.fk_cat_id', $this->resolveId($request->category));
            }
            if ($request->filled('subcategory')) {
                $query->where(EQ_DETAILS . '.fk_subcat_id', $this->resolveId($request->subcategory));
            }
            if ($request->filled('equipment')) {
                $query->where(EQ_DETAILS . '.fk_equipment_id', $this->resolveId($request->equipment));
            }
            if ($request->filled('supplier_data')) {
                $query->where(EQ_DETAILS . '.fk_supplier_id', $this->resolveId($request->supplier_data));
            }
            if ($request->filled('start_date')) {
                $query->where(EQ_DETAILS . '.purchase_date', $this->parseDate($request->start_date));
            }
            if ($request->filled('end_date')) {
                $query->where(EQ_DETAILS . '.expiry_date', $this->parseDate($request->end_date));
            }
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where(PPE_CAT . '.category', 'LIKE', "%{$search}%")
                        ->orWhere(PPE_SUBCAT . '.subcategory', 'LIKE', "%{$search}%")
                        ->orWhere(PPE_EQUIP . '.equipment', 'LIKE', "%{$search}%")
                        ->orWhere(PPE_SUP . '.company_name', 'LIKE', "%{$search}%");
                });
            }

            $total = (clone $query)->count();
            $query->orderBy(EQ_DETAILS . '.id', 'DESC');
            if ($request->filled('length') && (int) $request->length > 0) {
                $query->offset((int) $request->input('start', 0))->limit((int) $request->length);
            }

            return response()->json([
                'status' => true,
                'message' => 'Equipment inventory list fetched successfully',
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
                'company' => $this->resolveId($request->input('company') ?? $request->input('cont_company')),
                'location' => $this->resolveId($request->input('location') ?? $request->input('cont_location')),
                'plant' => $this->resolveId($request->input('plant') ?? $request->input('cont_unit')),
                'department' => $this->resolveId($request->input('department') ?? $request->input('cont_dept')),
                'items' => $items,
            ];

            $validator = Validator::make($merged, [
                'fk_supplier_id' => 'required|integer',
                'company' => 'required',
                'location' => 'required',
                'plant' => 'required',
                'department' => 'required',
                'items' => 'required|array|min:1',
                'items.*.cat_id' => 'required|integer',
                'items.*.subcat_id' => 'required|integer',
                'items.*.equipment_id' => 'required|integer',
                'items.*.quantity' => 'required|numeric|min:1',
                'items.*.purchase_date' => 'required|date',
                'items.*.expiry_date' => 'required|date',
            ]);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $existingStock = $this->stock->where('fk_supplier_id', $merged['fk_supplier_id'])
                ->where('company', $merged['company'])
                ->where('plant', $merged['plant'])
                ->where('location', $merged['location'])
                ->where('department', $merged['department'])
                ->where('stock_status', '1')
                ->first();

            if ($existingStock) {
                $existingStock->update([
                    'updated_by' => $user->id,
                ]);
                $stock = $existingStock->fresh();
            } else {
                $stock = $this->stock->create([
                    'unique_id' => $request->input('unique_id') ?? $request->input('stock_id') ?? getsequence('stock'),
                    'fk_supplier_id' => $merged['fk_supplier_id'],
                    'company' => $merged['company'],
                    'plant' => $merged['plant'],
                    'location' => $merged['location'],
                    'department' => $merged['department'],
                    'reported_by' => $request->input('reported_by') ?? $request->input('stock_report_id') ?? $user->id,
                    'reported_at' => $this->parseDate($request->input('reported_at') ?? $request->input('reported_date')) ?? todayDbdate(),
                    'created_by' => $user->id,
                    'trash' => 'NO',
                ]);
            }

            $createdDetails = [];
            foreach ($items as $item) {
                $createdDetails[] = $this->eqDetails->create([
                    'fk_stock_id' => $stock->id,
                    'fk_supplier_id' => $merged['fk_supplier_id'],
                    'fk_cat_id' => $item['cat_id'],
                    'fk_subcat_id' => $item['subcat_id'],
                    'fk_equipment_id' => $item['equipment_id'],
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
            $stock = DB::table(STOCK_DETAILS)
                ->select(
                    STOCK_DETAILS . '.*',
                    PPE_SUP . '.supplier_un_id',
                    PPE_SUP . '.company_name as supplier_name',
                    PPE_SUP . '.email_id as supplier_email',
                    PPE_SUP . '.phone_number as supplier_phone',
                    COMP . '.company_name',
                    LOC . '.location_name',
                    UNT . '.unit_name',
                    DEPT . '.department_name'
                )
                ->leftJoin(PPE_SUP, STOCK_DETAILS . '.fk_supplier_id', '=', PPE_SUP . '.id')
                ->leftJoin(COMP, STOCK_DETAILS . '.company', '=', COMP . '.id')
                ->leftJoin(LOC, STOCK_DETAILS . '.location', '=', LOC . '.id')
                ->leftJoin(UNT, STOCK_DETAILS . '.plant', '=', UNT . '.id')
                ->leftJoin(DEPT, STOCK_DETAILS . '.department', '=', DEPT . '.id')
                ->where(STOCK_DETAILS . '.id', $resolvedId)
                ->where(STOCK_DETAILS . '.stock_status', '1')
                ->where(STOCK_DETAILS . '.trash', 'NO')
                ->first();

            if (!$stock) {
                return response()->json(['status' => false, 'message' => 'Equipment stock not found'], 404);
            }

            $details = DB::table(EQ_DETAILS)
                ->select(
                    EQ_DETAILS . '.*',
                    PPE_CAT . '.category as category_name',
                    PPE_SUBCAT . '.subcategory as subcategory_name',
                    PPE_EQUIP . '.equipment as equipment_name'
                )
                ->leftJoin(PPE_CAT, EQ_DETAILS . '.fk_cat_id', '=', PPE_CAT . '.id')
                ->leftJoin(PPE_SUBCAT, EQ_DETAILS . '.fk_subcat_id', '=', PPE_SUBCAT . '.id')
                ->leftJoin(PPE_EQUIP, EQ_DETAILS . '.fk_equipment_id', '=', PPE_EQUIP . '.id')
                ->where(EQ_DETAILS . '.fk_stock_id', $resolvedId)
                ->where(EQ_DETAILS . '.equipment_status', '1')
                ->where(EQ_DETAILS . '.trash', 'NO')
                ->get();

            return response()->json([
                'status' => true,
                'message' => 'Equipment stock details fetched successfully',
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
                return response()->json(['status' => false, 'message' => 'Equipment stock not found'], 404);
            }

            $details = $this->eqDetails->where('fk_stock_id', $resolvedId)
                ->where('equipment_status', '1')
                ->where('trash', 'NO')
                ->get();

            return response()->json([
                'status' => true,
                'message' => 'Equipment stock edit data fetched successfully',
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
                return response()->json(['status' => false, 'message' => 'Equipment stock not found'], 404);
            }

            $items = $this->extractStockItems($request);
            $merged = [
                'fk_supplier_id' => $this->resolveId($request->input('fk_supplier_id') ?? $request->input('supplier_id') ?? $request->input('supplier') ?? $stock->fk_supplier_id),
                'company' => $this->resolveId($request->input('company') ?? $request->input('cont_company') ?? $stock->company),
                'location' => $this->resolveId($request->input('location') ?? $request->input('cont_location') ?? $stock->location),
                'plant' => $this->resolveId($request->input('plant') ?? $request->input('cont_unit') ?? $stock->plant),
                'department' => $this->resolveId($request->input('department') ?? $request->input('cont_dept') ?? $stock->department),
                'items' => $items,
            ];

            $validator = Validator::make($merged, [
                'fk_supplier_id' => 'required|integer',
                'company' => 'required',
                'location' => 'required',
                'plant' => 'required',
                'department' => 'required',
                'items' => 'required|array|min:1',
                'items.*.cat_id' => 'required|integer',
                'items.*.subcat_id' => 'required|integer',
                'items.*.equipment_id' => 'required|integer',
                'items.*.quantity' => 'required|numeric|min:1',
                'items.*.purchase_date' => 'required|date',
                'items.*.expiry_date' => 'required|date',
            ]);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $stock->update([
                'fk_supplier_id' => $merged['fk_supplier_id'],
                'company' => $merged['company'],
                'location' => $merged['location'],
                'plant' => $merged['plant'],
                'department' => $merged['department'],
                'updated_by' => $user->id,
            ]);

            if (is_array($request->deleted_detail_ids) && !empty($request->deleted_detail_ids)) {
                $this->eqDetails->where('fk_stock_id', $resolvedId)
                    ->whereIn('id', $request->deleted_detail_ids)
                    ->update(['equipment_status' => '0', 'trash' => 'YES', 'updated_by' => $user->id]);
            }

            foreach ($items as $item) {
                $payload = [
                    'fk_stock_id' => $resolvedId,
                    'fk_supplier_id' => $merged['fk_supplier_id'],
                    'fk_cat_id' => $item['cat_id'],
                    'fk_subcat_id' => $item['subcat_id'],
                    'fk_equipment_id' => $item['equipment_id'],
                    'total_quantity' => $item['quantity'],
                    'balance_quantity' => $item['quantity'],
                    'purchase_date' => $item['purchase_date'],
                    'expiry_date' => $item['expiry_date'],
                ];
                if (!empty($item['eq_detail_id'])) {
                    $this->eqDetails->where('fk_stock_id', $resolvedId)
                        ->where('id', $item['eq_detail_id'])
                        ->update($payload + ['updated_by' => $user->id]);
                } else {
                    $this->eqDetails->create($payload + ['created_by' => $user->id]);
                }
            }

            return response()->json([
                'status' => true,
                'message' => __('common.updated_success_msg'),
                'data' => [
                    'stock' => $this->stock->find($resolvedId),
                    'details' => $this->eqDetails->where('fk_stock_id', $resolvedId)->where('equipment_status', '1')->where('trash', 'NO')->get(),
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
                return response()->json(['status' => false, 'message' => 'Equipment stock not found'], 404);
            }

            $this->stock->where('id', $id)->update(['trash' => 'YES', 'stock_status' => '0', 'updated_by' => $user->id]);
            $this->eqDetails->where('fk_stock_id', $id)->update(['equipment_status' => '0', 'trash' => 'YES', 'updated_by' => $user->id]);

            return response()->json(['status' => true, 'message' => __('safety_ppe.safety_equipment_deleted_success')], 200);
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

            $availableStock = DB::table(EQ_DETAILS)
                ->select(
                    EQ_DETAILS . '.*',
                    PPE_EQUIP . '.equipment',
                    PPE_CAT . '.category',
                    PPE_SUBCAT . '.subcategory',
                    PPE_SUP . '.company_name as supplier_name'
                )
                ->leftJoin(PPE_SUP, EQ_DETAILS . '.fk_supplier_id', '=', PPE_SUP . '.id')
                ->leftJoin(PPE_CAT, EQ_DETAILS . '.fk_cat_id', '=', PPE_CAT . '.id')
                ->leftJoin(PPE_SUBCAT, EQ_DETAILS . '.fk_subcat_id', '=', PPE_SUBCAT . '.id')
                ->leftJoin(PPE_EQUIP, EQ_DETAILS . '.fk_equipment_id', '=', PPE_EQUIP . '.id')
                ->where(EQ_DETAILS . '.equipment_status', '1')
                ->where(EQ_DETAILS . '.trash', 'NO')
                ->where(EQ_DETAILS . '.balance_quantity', '>', 0)
                ->get();

            return response()->json([
                'status' => true,
                'message' => 'Equipment issue form data fetched successfully',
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

            $query = DB::table(ISSUE_DETAILS)
                ->select(
                    ISSUE_DETAILS . '.*',
                    MAS_EMP . '.emp_name as employee_name',
                    DB::raw("CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
                    DB::raw("CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END AS location_name"),
                    DB::raw("CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END AS unit_name"),
                    DB::raw("CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END AS department_name"),
                    DB::raw("CASE WHEN " . PPE_CAT . ".category_status = '0' THEN NULL ELSE " . PPE_CAT . ".category END AS category_name"),
                    DB::raw("CASE WHEN " . PPE_SUBCAT . ".subcategory_status = '0' THEN NULL ELSE " . PPE_SUBCAT . ".subcategory END AS subcategory_name"),
                    DB::raw("CASE WHEN " . PPE_EQUIP . ".equipment_status = '0' THEN NULL ELSE " . PPE_EQUIP . ".equipment END AS equipment_name"),
                    DB::raw("CASE WHEN " . PPE_SUP . ".supplier_status = '0' THEN NULL ELSE " . PPE_SUP . ".company_name END AS supplier_name"),
                    DB::raw("(COALESCE(" . ISSUE_DETAILS . ".quantity_issued, 0) - COALESCE(" . ISSUE_DETAILS . ".qty_returned, 0)) AS returnable_quantity")
                )
                ->leftJoin(PPE_CAT, ISSUE_DETAILS . '.cat_id', '=', PPE_CAT . '.id')
                ->leftJoin(PPE_SUBCAT, ISSUE_DETAILS . '.subcat_id', '=', PPE_SUBCAT . '.id')
                ->leftJoin(PPE_EQUIP, ISSUE_DETAILS . '.equip_id', '=', PPE_EQUIP . '.id')
                ->leftJoin(PPE_SUP, ISSUE_DETAILS . '.fk_supplier_id', '=', PPE_SUP . '.id')
                ->leftJoin(MAS_EMP, ISSUE_DETAILS . '.emp_id', '=', MAS_EMP . '.user_id')
                ->leftJoin(COMP, ISSUE_DETAILS . '.company', '=', COMP . '.id')
                ->leftJoin(LOC, ISSUE_DETAILS . '.location', '=', LOC . '.id')
                ->leftJoin(UNT, ISSUE_DETAILS . '.plant', '=', UNT . '.id')
                ->leftJoin(DEPT, ISSUE_DETAILS . '.department', '=', DEPT . '.id')
                ->where(ISSUE_DETAILS . '.issue_status', '1')
                ->where(ISSUE_DETAILS . '.trash', 'NO');

            if (in_array($userType, $Permission['view_supadmin'])) {
                // Super admin sees all
            } elseif (in_array($userType, $Permission['view_ad'])) {
                $query->where(ISSUE_DETAILS . '.department', $user->department_id);
            } else {
                $query->where(ISSUE_DETAILS . '.emp_id', $user->id);
            }

            $compId = $this->resolveId($request->input('company') ?? $request->input('cont_company'));
            $locId = $this->resolveId($request->input('location') ?? $request->input('cont_location'));
            $unitId = $this->resolveId($request->input('plant') ?? $request->input('cont_unit'));
            $deptId = $this->resolveId($request->input('department') ?? $request->input('cont_dept'));

            if ($compId !== null && $compId !== '') {
                $query->where(ISSUE_DETAILS . '.company', $compId);
            }
            if ($locId !== null && $locId !== '') {
                $query->where(ISSUE_DETAILS . '.location', $locId);
            }
            if ($unitId !== null && $unitId !== '') {
                $query->where(ISSUE_DETAILS . '.plant', $unitId);
            }
            if ($deptId !== null && $deptId !== '') {
                $query->where(ISSUE_DETAILS . '.department', $deptId);
            }
            if ($request->filled('emp_id') || $request->filled('employee')) {
                $query->where(ISSUE_DETAILS . '.emp_id', $this->resolveId($request->input('emp_id') ?? $request->input('employee')));
            }
            if ($request->filled('category') || $request->filled('cat_id')) {
                $query->where(ISSUE_DETAILS . '.cat_id', $this->resolveId($request->input('cat_id') ?? $request->input('category')));
            }
            if ($request->filled('subcategory') || $request->filled('subcat_id')) {
                $query->where(ISSUE_DETAILS . '.subcat_id', $this->resolveId($request->input('subcat_id') ?? $request->input('subcategory')));
            }
            if ($request->filled('equipment') || $request->filled('equip_id')) {
                $query->where(ISSUE_DETAILS . '.equip_id', $this->resolveId($request->input('equip_id') ?? $request->input('equipment')));
            }
            if ($request->filled('start_date')) {
                $query->where(ISSUE_DETAILS . '.created_at', '>=', Carbon::parse($request->start_date)->startOfDay()->format('Y-m-d H:i:s'));
            }
            if ($request->filled('end_date')) {
                $query->where(ISSUE_DETAILS . '.created_at', '<=', Carbon::parse($request->end_date)->endOfDay()->format('Y-m-d H:i:s'));
            }
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where(MAS_EMP . '.emp_name', 'LIKE', "%{$search}%")
                        ->orWhere(COMP . '.company_name', 'LIKE', "%{$search}%")
                        ->orWhere(LOC . '.location_name', 'LIKE', "%{$search}%")
                        ->orWhere(UNT . '.unit_name', 'LIKE', "%{$search}%")
                        ->orWhere(DEPT . '.department_name', 'LIKE', "%{$search}%")
                        ->orWhere(PPE_CAT . '.category', 'LIKE', "%{$search}%")
                        ->orWhere(PPE_SUBCAT . '.subcategory', 'LIKE', "%{$search}%")
                        ->orWhere(PPE_EQUIP . '.equipment', 'LIKE', "%{$search}%");
                });
            }

            $total = (clone $query)->count();
            $query->orderBy(ISSUE_DETAILS . '.id', 'DESC');
            if ($request->filled('length') && (int) $request->length > 0) {
                $query->offset((int) $request->input('start', 0))->limit((int) $request->length);
            }

            return response()->json([
                'status' => true,
                'message' => 'Equipment issue list fetched successfully',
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
            $compId = $this->resolveId($request->input('company') ?? $request->input('cont_company'));
            $locId = $this->resolveId($request->input('location') ?? $request->input('cont_location'));
            $unitId = $this->resolveId($request->input('plant') ?? $request->input('cont_unit'));
            $deptId = $this->resolveId($request->input('department') ?? $request->input('cont_dept'));
            $catId = $this->resolveId($request->input('cat_id') ?? $request->input('category'));
            $subcatId = $this->resolveId($request->input('subcat_id') ?? $request->input('subcategory'));

            // Normalize both multi-item `stock[]` and single flat item payloads
            $stockRows = [];
            if (is_array($request->stock) && !empty($request->stock)) {
                foreach ($request->stock as $item) {
                    $qty = (int) ($item['equip_quantity'] ?? $item['quantity_issued'] ?? 0);
                    if ($qty > 0) {
                        $stockRows[] = [
                            'fk_eqdetails_id' => $item['auto_id'] ?? $item['fk_eqdetails_id'] ?? null,
                            'fk_supplier_id' => $item['fk_supplier_id'] ?? $request->input('fk_supplier_id'),
                            'equip_id' => $item['fk_equipment_id'] ?? $item['equip_id'] ?? $request->input('equip_id'),
                            'cat_id' => $item['cat_id'] ?? $catId,
                            'subcat_id' => $item['subcat_id'] ?? $subcatId,
                            'quantity_issued' => $qty,
                        ];
                    }
                }
            } else {
                $stockRows[] = [
                    'fk_eqdetails_id' => $request->input('fk_eqdetails_id'),
                    'fk_supplier_id' => $request->input('fk_supplier_id'),
                    'equip_id' => $this->resolveId($request->input('equip_id') ?? $request->input('equipment')),
                    'cat_id' => $catId,
                    'subcat_id' => $subcatId,
                    'quantity_issued' => $request->input('quantity_issued'),
                ];
            }

            $validator = Validator::make([
                'emp_id' => $empId,
                'company' => $compId,
                'location' => $locId,
                'plant' => $unitId,
                'department' => $deptId,
                'items' => $stockRows,
            ], [
                'emp_id' => 'required|integer',
                'company' => 'required',
                'location' => 'required',
                'plant' => 'required',
                'department' => 'required',
                'items' => 'required|array|min:1',
                'items.*.fk_eqdetails_id' => 'required|integer',
                'items.*.quantity_issued' => 'required|numeric|min:1',
            ]);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $created = [];
            foreach ($stockRows as $row) {
                $eqDetail = $this->eqDetails->where('id', $row['fk_eqdetails_id'])
                    ->where('equipment_status', '1')
                    ->where('trash', 'NO')
                    ->first();

                if (!$eqDetail) {
                    return response()->json(['status' => false, 'message' => 'Equipment stock detail not found'], 404);
                }
                if ((int) $eqDetail->balance_quantity < (int) $row['quantity_issued']) {
                    return response()->json([
                        'status' => false,
                        'message' => 'Issued quantity exceeds available stock balance (' . $eqDetail->balance_quantity . ')',
                    ], 422);
                }

                $newBalance = max(((int) $eqDetail->balance_quantity) - ((int) $row['quantity_issued']), 0);
                $eqDetail->update([
                    'balance_quantity' => $newBalance,
                    'updated_by' => $user->id,
                ]);

                $created[] = $this->issue->create([
                    'fk_eqdetails_id' => $eqDetail->id,
                    'fk_supplier_id' => $row['fk_supplier_id'] ?? $eqDetail->fk_supplier_id,
                    'equip_id' => $row['equip_id'] ?? $eqDetail->fk_equipment_id,
                    'cat_id' => $row['cat_id'] ?? $eqDetail->fk_cat_id,
                    'subcat_id' => $row['subcat_id'] ?? $eqDetail->fk_subcat_id,
                    'quantity_issued' => $row['quantity_issued'],
                    'qty_returned' => 0,
                    'emp_id' => $empId,
                    'signature' => $request->input('signature') ?? $user->id,
                    'company' => $compId,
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
            $record = DB::table(ISSUE_DETAILS)
                ->select(
                    ISSUE_DETAILS . '.*',
                    MAS_EMP . '.emp_name as employee_name',
                    COMP . '.company_name',
                    LOC . '.location_name',
                    UNT . '.unit_name',
                    DEPT . '.department_name',
                    PPE_CAT . '.category as category_name',
                    PPE_SUBCAT . '.subcategory as subcategory_name',
                    PPE_EQUIP . '.equipment as equipment_name',
                    PPE_SUP . '.company_name as supplier_name'
                )
                ->leftJoin(MAS_EMP, ISSUE_DETAILS . '.emp_id', '=', MAS_EMP . '.user_id')
                ->leftJoin(COMP, ISSUE_DETAILS . '.company', '=', COMP . '.id')
                ->leftJoin(LOC, ISSUE_DETAILS . '.location', '=', LOC . '.id')
                ->leftJoin(UNT, ISSUE_DETAILS . '.plant', '=', UNT . '.id')
                ->leftJoin(DEPT, ISSUE_DETAILS . '.department', '=', DEPT . '.id')
                ->leftJoin(PPE_CAT, ISSUE_DETAILS . '.cat_id', '=', PPE_CAT . '.id')
                ->leftJoin(PPE_SUBCAT, ISSUE_DETAILS . '.subcat_id', '=', PPE_SUBCAT . '.id')
                ->leftJoin(PPE_EQUIP, ISSUE_DETAILS . '.equip_id', '=', PPE_EQUIP . '.id')
                ->leftJoin(PPE_SUP, ISSUE_DETAILS . '.fk_supplier_id', '=', PPE_SUP . '.id')
                ->where(ISSUE_DETAILS . '.id', $resolvedId)
                ->where(ISSUE_DETAILS . '.issue_status', '1')
                ->where(ISSUE_DETAILS . '.trash', 'NO')
                ->first();

            if (!$record) {
                return response()->json(['status' => false, 'message' => 'Equipment issue record not found'], 404);
            }

            $employeeItems = $this->issue->getEquipments($record->emp_id);

            return response()->json([
                'status' => true,
                'message' => 'Equipment issue details fetched successfully',
                'data' => [
                    'issue' => $record,
                    'employee_equipments' => $employeeItems,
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
                return response()->json(['status' => false, 'message' => 'Equipment issue record not found'], 404);
            }

            $this->issue->where('id', $id)->update(['trash' => 'YES', 'issue_status' => '0', 'updated_by' => $user->id]);

            return response()->json(['status' => true, 'message' => 'Equipment issue deleted successfully'], 200);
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

            $issuedQuery = DB::table(ISSUE_DETAILS . ' as I')
                ->select(
                    'I.*',
                    DB::raw('(COALESCE(I.quantity_issued, 0) - COALESCE(I.qty_returned, 0)) AS quantity_issued_balance'),
                    'eq.equipment',
                    's.company_name as supplier_name',
                    'e.emp_name as employee_name'
                )
                ->leftJoin(PPE_EQUIP . ' as eq', 'eq.id', '=', 'I.equip_id')
                ->leftJoin(PPE_SUP . ' as s', 's.id', '=', 'I.fk_supplier_id')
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
                'message' => 'Equipment return form data fetched successfully',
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

            $query = DB::table(RETURN_DETAILS)
                ->select(
                    RETURN_DETAILS . '.*',
                    MAS_EMP . '.emp_name as employee_name',
                    DB::raw("CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
                    DB::raw("CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END AS location_name"),
                    DB::raw("CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END AS unit_name"),
                    DB::raw("CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END AS department_name"),
                    DB::raw("CASE WHEN " . PPE_CAT . ".category_status = '0' THEN NULL ELSE " . PPE_CAT . ".category END AS category_name"),
                    DB::raw("CASE WHEN " . PPE_SUBCAT . ".subcategory_status = '0' THEN NULL ELSE " . PPE_SUBCAT . ".subcategory END AS subcategory_name"),
                    DB::raw("CASE WHEN " . PPE_EQUIP . ".equipment_status = '0' THEN NULL ELSE " . PPE_EQUIP . ".equipment END AS equipment_name"),
                    DB::raw("CASE WHEN " . PPE_SUP . ".supplier_status = '0' THEN NULL ELSE " . PPE_SUP . ".company_name END AS supplier_name")
                )
                ->leftJoin(PPE_CAT, RETURN_DETAILS . '.cat_id', '=', PPE_CAT . '.id')
                ->leftJoin(PPE_SUBCAT, RETURN_DETAILS . '.subcat_id', '=', PPE_SUBCAT . '.id')
                ->leftJoin(PPE_EQUIP, RETURN_DETAILS . '.equipment_id', '=', PPE_EQUIP . '.id')
                ->leftJoin(PPE_SUP, RETURN_DETAILS . '.supplier_id', '=', PPE_SUP . '.id')
                ->leftJoin(MAS_EMP, RETURN_DETAILS . '.emp_id', '=', MAS_EMP . '.user_id')
                ->leftJoin(COMP, RETURN_DETAILS . '.fk_company_id', '=', COMP . '.id')
                ->leftJoin(LOC, RETURN_DETAILS . '.fk_location_id', '=', LOC . '.id')
                ->leftJoin(UNT, RETURN_DETAILS . '.fk_plant_id', '=', UNT . '.id')
                ->leftJoin(DEPT, RETURN_DETAILS . '.fk_department_id', '=', DEPT . '.id')
                ->where(RETURN_DETAILS . '.return_status', '1')
                ->where(RETURN_DETAILS . '.trash', 'NO');

            if (in_array($userType, $Permission['view_supadmin'])) {
                // Super admin sees all
            } elseif (in_array($userType, $Permission['view_ad'])) {
                $query->where(RETURN_DETAILS . '.fk_department_id', $user->department_id);
            } else {
                $query->where(RETURN_DETAILS . '.emp_id', $user->id);
            }

            $compId = $this->resolveId($request->input('fk_company_id') ?? $request->input('company') ?? $request->input('cont_company'));
            $locId = $this->resolveId($request->input('fk_location_id') ?? $request->input('location') ?? $request->input('cont_location'));
            $unitId = $this->resolveId($request->input('fk_plant_id') ?? $request->input('plant') ?? $request->input('cont_unit'));
            $deptId = $this->resolveId($request->input('fk_department_id') ?? $request->input('department') ?? $request->input('cont_dept'));

            if ($compId !== null && $compId !== '') {
                $query->where(RETURN_DETAILS . '.fk_company_id', $compId);
            }
            if ($locId !== null && $locId !== '') {
                $query->where(RETURN_DETAILS . '.fk_location_id', $locId);
            }
            if ($unitId !== null && $unitId !== '') {
                $query->where(RETURN_DETAILS . '.fk_plant_id', $unitId);
            }
            if ($deptId !== null && $deptId !== '') {
                $query->where(RETURN_DETAILS . '.fk_department_id', $deptId);
            }
            if ($request->filled('emp_id') || $request->filled('employee')) {
                $query->where(RETURN_DETAILS . '.emp_id', $this->resolveId($request->input('emp_id') ?? $request->input('employee')));
            }
            if ($request->filled('category') || $request->filled('cat_id')) {
                $query->where(RETURN_DETAILS . '.cat_id', $this->resolveId($request->input('cat_id') ?? $request->input('category')));
            }
            if ($request->filled('subcategory') || $request->filled('subcat_id')) {
                $query->where(RETURN_DETAILS . '.subcat_id', $this->resolveId($request->input('subcat_id') ?? $request->input('subcategory')));
            }
            if ($request->filled('equipment') || $request->filled('equipment_id')) {
                $query->where(RETURN_DETAILS . '.equipment_id', $this->resolveId($request->input('equipment_id') ?? $request->input('equipment')));
            }
            if ($request->filled('start_date')) {
                $query->where(RETURN_DETAILS . '.created_at', '>=', Carbon::parse($request->start_date)->startOfDay()->format('Y-m-d H:i:s'));
            }
            if ($request->filled('end_date')) {
                $query->where(RETURN_DETAILS . '.created_at', '<=', Carbon::parse($request->end_date)->endOfDay()->format('Y-m-d H:i:s'));
            }
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where(MAS_EMP . '.emp_name', 'LIKE', "%{$search}%")
                        ->orWhere(COMP . '.company_name', 'LIKE', "%{$search}%")
                        ->orWhere(LOC . '.location_name', 'LIKE', "%{$search}%")
                        ->orWhere(UNT . '.unit_name', 'LIKE', "%{$search}%")
                        ->orWhere(DEPT . '.department_name', 'LIKE', "%{$search}%")
                        ->orWhere(PPE_CAT . '.category', 'LIKE', "%{$search}%")
                        ->orWhere(PPE_SUBCAT . '.subcategory', 'LIKE', "%{$search}%")
                        ->orWhere(PPE_EQUIP . '.equipment', 'LIKE', "%{$search}%");
                });
            }

            $total = (clone $query)->count();
            $query->orderBy(RETURN_DETAILS . '.id', 'DESC');
            if ($request->filled('length') && (int) $request->length > 0) {
                $query->offset((int) $request->input('start', 0))->limit((int) $request->length);
            }

            return response()->json([
                'status' => true,
                'message' => 'Equipment return list fetched successfully',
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
                            'equipment_id' => $item['fk_equipment_id'] ?? $item['equipment_id'] ?? null,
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
                    'equipment_id' => $request->input('equipment_id'),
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
                    return response()->json(['status' => false, 'message' => 'Equipment issue record not found'], 404);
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
                    'fk_company_id' => $compId ?? $issue->company,
                    'fk_plant_id' => $unitId ?? $issue->plant,
                    'fk_location_id' => $locId ?? $issue->location,
                    'fk_department_id' => $deptId ?? $issue->department,
                    'issue_id' => $issue->id,
                    'emp_id' => $empId ?? $issue->emp_id,
                    'cat_id' => $catId ?? $issue->cat_id,
                    'subcat_id' => $subcatId ?? $issue->subcat_id,
                    'equipment_id' => $row['equipment_id'] ?? $issue->equip_id,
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

                if ((int) $row['isusable'] === 1 && $issue->fk_eqdetails_id) {
                    $eqDetail = $this->eqDetails->where('id', $issue->fk_eqdetails_id)->first();
                    if ($eqDetail) {
                        $eqDetail->update([
                            'balance_quantity' => ((int) $eqDetail->balance_quantity) + ((int) $row['return_quantity']),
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
            $record = DB::table(RETURN_DETAILS)
                ->select(
                    RETURN_DETAILS . '.*',
                    MAS_EMP . '.emp_name as employee_name',
                    COMP . '.company_name',
                    LOC . '.location_name',
                    UNT . '.unit_name',
                    DEPT . '.department_name',
                    PPE_CAT . '.category as category_name',
                    PPE_SUBCAT . '.subcategory as subcategory_name',
                    PPE_EQUIP . '.equipment as equipment_name',
                    PPE_SUP . '.company_name as supplier_name'
                )
                ->leftJoin(MAS_EMP, RETURN_DETAILS . '.emp_id', '=', MAS_EMP . '.user_id')
                ->leftJoin(COMP, RETURN_DETAILS . '.fk_company_id', '=', COMP . '.id')
                ->leftJoin(LOC, RETURN_DETAILS . '.fk_location_id', '=', LOC . '.id')
                ->leftJoin(UNT, RETURN_DETAILS . '.fk_plant_id', '=', UNT . '.id')
                ->leftJoin(DEPT, RETURN_DETAILS . '.fk_department_id', '=', DEPT . '.id')
                ->leftJoin(PPE_CAT, RETURN_DETAILS . '.cat_id', '=', PPE_CAT . '.id')
                ->leftJoin(PPE_SUBCAT, RETURN_DETAILS . '.subcat_id', '=', PPE_SUBCAT . '.id')
                ->leftJoin(PPE_EQUIP, RETURN_DETAILS . '.equipment_id', '=', PPE_EQUIP . '.id')
                ->leftJoin(PPE_SUP, RETURN_DETAILS . '.supplier_id', '=', PPE_SUP . '.id')
                ->where(RETURN_DETAILS . '.id', $resolvedId)
                ->where(RETURN_DETAILS . '.return_status', '1')
                ->where(RETURN_DETAILS . '.trash', 'NO')
                ->first();

            if (!$record) {
                return response()->json(['status' => false, 'message' => 'Equipment return record not found'], 404);
            }

            $employeeReturns = $this->returnModel->getEquipments($record->emp_id);

            return response()->json([
                'status' => true,
                'message' => 'Equipment return details fetched successfully',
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
                return response()->json(['status' => false, 'message' => 'Equipment return record not found'], 404);
            }

            $this->returnModel->where('id', $id)->update(['trash' => 'YES', 'return_status' => '0', 'updated_by' => $user->id]);

            return response()->json(['status' => true, 'message' => 'Equipment return deleted successfully'], 200);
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

            $query = DB::table(RETURN_DETAILS)
                ->select(
                    RETURN_DETAILS . '.emp_id',
                    MAS_EMP . '.emp_name as employee_name',
                    DB::raw("MAX(CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END) AS company_name"),
                    DB::raw("MAX(CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END) AS location_name"),
                    DB::raw("MAX(CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END) AS unit_name"),
                    DB::raw("MAX(CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END) AS department_name"),
                    DB::raw("GROUP_CONCAT(DISTINCT CASE WHEN " . PPE_CAT . ".category_status = '1' THEN " . PPE_CAT . ".category END SEPARATOR ', ') AS categories"),
                    DB::raw("GROUP_CONCAT(DISTINCT CASE WHEN " . PPE_SUBCAT . ".subcategory_status = '1' THEN " . PPE_SUBCAT . ".subcategory END SEPARATOR ', ') AS subcategories"),
                    DB::raw("GROUP_CONCAT(DISTINCT CASE WHEN " . PPE_EQUIP . ".equipment_status = '1' THEN " . PPE_EQUIP . ".equipment END SEPARATOR ', ') AS equipments"),
                    DB::raw("SUM(" . RETURN_DETAILS . ".return_quantity) as total_unusable_qty"),
                    DB::raw("MAX(" . RETURN_DETAILS . ".created_at) as latest_created")
                )
                ->leftJoin(PPE_CAT, RETURN_DETAILS . '.cat_id', '=', PPE_CAT . '.id')
                ->leftJoin(PPE_SUBCAT, RETURN_DETAILS . '.subcat_id', '=', PPE_SUBCAT . '.id')
                ->leftJoin(PPE_EQUIP, RETURN_DETAILS . '.equipment_id', '=', PPE_EQUIP . '.id')
                ->leftJoin(MAS_EMP, RETURN_DETAILS . '.emp_id', '=', MAS_EMP . '.user_id')
                ->leftJoin(COMP, RETURN_DETAILS . '.fk_company_id', '=', COMP . '.id')
                ->leftJoin(LOC, RETURN_DETAILS . '.fk_location_id', '=', LOC . '.id')
                ->leftJoin(DEPT, RETURN_DETAILS . '.fk_department_id', '=', DEPT . '.id')
                ->leftJoin(UNT, RETURN_DETAILS . '.fk_plant_id', '=', UNT . '.id')
                ->where(RETURN_DETAILS . '.return_status', '1')
                ->where(RETURN_DETAILS . '.isusable', '0')
                ->where(RETURN_DETAILS . '.trash', 'NO')
                ->groupBy(
                    RETURN_DETAILS . '.emp_id',
                    MAS_EMP . '.emp_name',
                    COMP . '.company_name',
                    LOC . '.location_name',
                    UNT . '.unit_name',
                    DEPT . '.department_name'
                );

            if (in_array($userType, $Permission['view_supadmin'])) {
                // Super admin sees all
            } elseif (in_array($userType, $Permission['view_ad'])) {
                $query->where(RETURN_DETAILS . '.fk_department_id', $user->department_id);
            } else {
                $query->where(RETURN_DETAILS . '.emp_id', $user->id);
            }

            if ($request->filled('company') || $request->filled('cont_company')) {
                $query->where(RETURN_DETAILS . '.fk_company_id', $this->resolveId($request->input('company') ?? $request->input('cont_company')));
            }
            if ($request->filled('location') || $request->filled('cont_location')) {
                $query->where(RETURN_DETAILS . '.fk_location_id', $this->resolveId($request->input('location') ?? $request->input('cont_location')));
            }
            if ($request->filled('plant') || $request->filled('cont_unit')) {
                $query->where(RETURN_DETAILS . '.fk_plant_id', $this->resolveId($request->input('plant') ?? $request->input('cont_unit')));
            }
            if ($request->filled('department') || $request->filled('cont_dept')) {
                $query->where(RETURN_DETAILS . '.fk_department_id', $this->resolveId($request->input('department') ?? $request->input('cont_dept')));
            }
            if ($request->filled('emp_id') || $request->filled('employee')) {
                $query->where(RETURN_DETAILS . '.emp_id', $this->resolveId($request->input('emp_id') ?? $request->input('employee')));
            }
            if ($request->filled('start_date')) {
                $query->where(RETURN_DETAILS . '.created_at', '>=', Carbon::parse($request->start_date)->startOfDay()->format('Y-m-d H:i:s'));
            }
            if ($request->filled('end_date')) {
                $query->where(RETURN_DETAILS . '.created_at', '<=', Carbon::parse($request->end_date)->endOfDay()->format('Y-m-d H:i:s'));
            }

            $list = $query->orderBy(RETURN_DETAILS . '.emp_id', 'DESC')->get();

            return response()->json([
                'status' => true,
                'message' => 'Unusable equipment list fetched successfully',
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
            $items = DB::table(RETURN_DETAILS)
                ->select(
                    RETURN_DETAILS . '.*',
                    MAS_EMP . '.emp_name as employee_name',
                    PPE_CAT . '.category as category_name',
                    PPE_SUBCAT . '.subcategory as subcategory_name',
                    PPE_EQUIP . '.equipment as equipment_name',
                    PPE_SUP . '.company_name as supplier_name'
                )
                ->leftJoin(MAS_EMP, RETURN_DETAILS . '.emp_id', '=', MAS_EMP . '.user_id')
                ->leftJoin(PPE_CAT, RETURN_DETAILS . '.cat_id', '=', PPE_CAT . '.id')
                ->leftJoin(PPE_SUBCAT, RETURN_DETAILS . '.subcat_id', '=', PPE_SUBCAT . '.id')
                ->leftJoin(PPE_EQUIP, RETURN_DETAILS . '.equipment_id', '=', PPE_EQUIP . '.id')
                ->leftJoin(PPE_SUP, RETURN_DETAILS . '.supplier_id', '=', PPE_SUP . '.id')
                ->where(RETURN_DETAILS . '.emp_id', $resolvedEmpId)
                ->where(RETURN_DETAILS . '.return_status', '1')
                ->where(RETURN_DETAILS . '.isusable', '0')
                ->where(RETURN_DETAILS . '.trash', 'NO')
                ->get();

            if ($items->isEmpty()) {
                return response()->json(['status' => false, 'message' => 'Unusable equipment records not found'], 404);
            }

            return response()->json([
                'status' => true,
                'message' => 'Unusable equipment details fetched successfully',
                'data' => $items,
            ], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }
}
