<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Admin\Master\Company;
use App\Models\Admin\Master\Department;
use App\Models\Admin\Master\Location;
use App\Models\Admin\Master\Unit;
use App\Models\Waste_Management\Main_Category_Master_Model;
use App\Models\Waste_Management\Sub_Category_Master_Model;
use App\Models\Waste_Management\UOM_Master_Model;
use App\Models\Waste_Management\Vendor_Master_Model;
use App\Models\Waste_Management\Waste_Management_Model;
use App\Models\Waste_Management\Waste_Management_Report_Model;
use App\Models\Waste_Management\Waste_Type_Master_Model;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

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

    private function resolveId($value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }
        $str = trim((string) $value);
        if (is_numeric($str)) {
            return $str;
        }
        if (function_exists('decryptId')) {
            $decoded = decryptId($str);
            if ($decoded !== false && $decoded !== null && $decoded !== '') {
                return (string) $decoded;
            }
        }
        return $str;
    }

    private function parseDateTime($value, string $format = 'Y-m-d H:i:s'): string
    {
        if ($value === null || trim((string) $value) === '') {
            return Carbon::now()->setTimezone('Asia/Kolkata')->format($format);
        }
        $raw = trim((string) $value);
        try {
            return Carbon::parse($raw)->format($format);
        } catch (Exception $e) {
            return Carbon::now()->setTimezone('Asia/Kolkata')->format($format);
        }
    }

    private function parseDateBoundary(?string $value, bool $endOfDay = false): ?string
    {
        if ($value === null || trim($value) === '') {
            return null;
        }
        try {
            $dt = Carbon::parse(trim($value));
            return ($endOfDay ? $dt->endOfDay() : $dt->startOfDay())->format('Y-m-d H:i:s');
        } catch (Exception $e) {
            return null;
        }
    }

    private function applyScope($query, $user, string $compCol, string $ownerCol): void
    {
        if (defined('PERMIS')) {
            if (in_array(PERMIS, ['view_supadmin'], true)) {
                return;
            }
            if (in_array(PERMIS, ['view_ad'], true)) {
                $query->where($compCol, $user->company_id);
                return;
            }
            $query->where($ownerCol, $user->id);
            return;
        }

        $role = (int) ($user->role ?? 0);
        if ($role === 1) {
            return;
        }
        if ($role === 2 && !empty($user->company_id)) {
            $query->where($compCol, $user->company_id);
            return;
        }
        $query->where($ownerCol, $user->id);
    }

    private function formLookups(?string $categoryId = null, ?string $subcategoryId = null): array
    {
        $subQuery = $this->subcategory
            ->where('trash', 'NO')
            ->where('was_sub_cat_status', '1');
        if ($categoryId !== null && $categoryId !== '') {
            $subQuery->where('was_cat_id', $categoryId);
        }

        $typeQuery = $this->wasteType
            ->where('trash', 'NO')
            ->where('was_waste_type_status', '1');
        if ($categoryId !== null && $categoryId !== '') {
            $typeQuery->where('was_waste_type_category', $categoryId);
        }
        if ($subcategoryId !== null && $subcategoryId !== '') {
            $typeQuery->where('was_waste_type_subcategory', $subcategoryId);
        }

        return [
            'companies' => $this->company->where('trash', 'NO')->where('status', 1)->get(['id', 'company_id', 'company_name']),
            'locations' => $this->location->where('trash', 'NO')->where('status', 1)->get(['id', 'location_id', 'company_id', 'location_name']),
            'units' => $this->unit->where('trash', 'NO')->where('status', 1)->get(['id', 'unit_id', 'company_id', 'location_id', 'unit_name']),
            'departments' => $this->department->where('trash', 'NO')->where('status', 1)->get(['id', 'department_id', 'company_id', 'location_id', 'unit_id', 'department_name']),
            'categories' => $this->category->where('trash', 'NO')->where('was_main_cat_status', '1')->get(['was_main_cat_id', 'was_main_un_id', 'was_main_cat_name']),
            'subcategories' => $subQuery->get(['was_sub_cat_id', 'was_sub_un_id', 'was_cat_id', 'was_sub_cat_name']),
            'waste_types' => $typeQuery->get(['was_waste_type_id', 'was_waste_un_id', 'was_waste_type_category', 'was_waste_type_subcategory', 'was_waste_type_name']),
            'uoms' => $this->uom->where('trash', 'NO')->where('was_uom_status', '1')->get(['was_uom_id', 'was_uom_un_id', 'was_uom_name']),
            'vendors' => $this->vendor->where('trash', 'NO')->where('vendor_status', 'Y')->get(['vendor_auto_id', 'vendor_un_id', 'vendor_name']),
        ];
    }

    private function baseDisposalQuery()
    {
        return DB::table(WAS_LIST_MAIN_FLOW)
            ->select(
                WAS_LIST_MAIN_FLOW . '.*',
                DB::raw("CASE WHEN " . COMP . ".status = 0 THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
                DB::raw("CASE WHEN " . LOC . ".status = 0 THEN NULL ELSE " . LOC . ".location_name END AS location_name"),
                DB::raw("CASE WHEN " . UNT . ".status = 0 THEN NULL ELSE " . UNT . ".unit_name END AS unit_name"),
                DB::raw("CASE WHEN " . DEPT . ".status = 0 THEN NULL ELSE " . DEPT . ".department_name END AS department_name"),
                DB::raw("CASE WHEN " . WAS_CAT_MAS . ".was_main_cat_status = '0' THEN NULL ELSE " . WAS_CAT_MAS . ".was_main_cat_name END AS category_name"),
                DB::raw("CASE WHEN " . WAS_SUB_CAT_MAS . ".was_sub_cat_status = '0' THEN NULL ELSE " . WAS_SUB_CAT_MAS . ".was_sub_cat_name END AS sub_category_name"),
                DB::raw("CASE WHEN " . WAS_TYP_MAS . ".was_waste_type_status = '0' THEN NULL ELSE " . WAS_TYP_MAS . ".was_waste_type_name END AS waste_type_name"),
                DB::raw("CASE WHEN " . WAS_UOM_MAS . ".was_uom_status = '0' THEN NULL ELSE " . WAS_UOM_MAS . ".was_uom_name END AS uom_name"),
                DB::raw("CONCAT_WS(' ', users.first_name, users.last_name) AS reporter_name")
            )
            ->leftJoin(COMP, WAS_LIST_MAIN_FLOW . '.disposal_comp_id', '=', COMP . '.id')
            ->leftJoin(UNT, WAS_LIST_MAIN_FLOW . '.disposal_loc_id', '=', UNT . '.id')
            ->leftJoin(LOC, WAS_LIST_MAIN_FLOW . '.disposal_spec_loc_id', '=', LOC . '.id')
            ->leftJoin(DEPT, WAS_LIST_MAIN_FLOW . '.disposal_dept_id', '=', DEPT . '.id')
            ->leftJoin(WAS_CAT_MAS, WAS_LIST_MAIN_FLOW . '.disposal_category', '=', WAS_CAT_MAS . '.was_main_cat_id')
            ->leftJoin(WAS_SUB_CAT_MAS, WAS_LIST_MAIN_FLOW . '.disposal_sub_category', '=', WAS_SUB_CAT_MAS . '.was_sub_cat_id')
            ->leftJoin(WAS_TYP_MAS, WAS_LIST_MAIN_FLOW . '.disposal_type', '=', WAS_TYP_MAS . '.was_waste_type_id')
            ->leftJoin(WAS_UOM_MAS, WAS_LIST_MAIN_FLOW . '.disposal_uom', '=', WAS_UOM_MAS . '.was_uom_id')
            ->leftJoin('users', WAS_LIST_MAIN_FLOW . '.disposal_reporter_id', '=', 'users.id')
            ->where(WAS_LIST_MAIN_FLOW . '.trash', 'NO')
            ->where(WAS_LIST_MAIN_FLOW . '.disposal_status', '1');
    }

    private function baseReportQuery()
    {
        return DB::table(WAS_REP_MAIN_FLOW)
            ->select(
                WAS_REP_MAIN_FLOW . '.*',
                DB::raw("CASE WHEN " . COMP . ".status = 0 THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
                DB::raw("CASE WHEN " . LOC . ".status = 0 THEN NULL ELSE " . LOC . ".location_name END AS location_name"),
                DB::raw("CASE WHEN " . UNT . ".status = 0 THEN NULL ELSE " . UNT . ".unit_name END AS unit_name"),
                DB::raw("CASE WHEN " . DEPT . ".status = 0 THEN NULL ELSE " . DEPT . ".department_name END AS department_name"),
                DB::raw("CASE WHEN " . WAS_CAT_MAS . ".was_main_cat_status = '0' THEN NULL ELSE " . WAS_CAT_MAS . ".was_main_cat_name END AS category_name"),
                DB::raw("CASE WHEN " . WAS_SUB_CAT_MAS . ".was_sub_cat_status = '0' THEN NULL ELSE " . WAS_SUB_CAT_MAS . ".was_sub_cat_name END AS sub_category_name"),
                DB::raw("CASE WHEN " . WAS_TYP_MAS . ".was_waste_type_status = '0' THEN NULL ELSE " . WAS_TYP_MAS . ".was_waste_type_name END AS waste_type_name"),
                DB::raw("CASE WHEN " . WAS_UOM_MAS . ".was_uom_status = '0' THEN NULL ELSE " . WAS_UOM_MAS . ".was_uom_name END AS uom_name"),
                DB::raw("CASE WHEN " . WAS_VEN_MAIN_FLOW . ".vendor_status = 'N' THEN NULL ELSE " . WAS_VEN_MAIN_FLOW . ".vendor_name END AS vendor_name")
            )
            ->leftJoin(COMP, WAS_REP_MAIN_FLOW . '.disposal_report_comp_id', '=', COMP . '.id')
            ->leftJoin(UNT, WAS_REP_MAIN_FLOW . '.disposal_report_loc_id', '=', UNT . '.id')
            ->leftJoin(LOC, WAS_REP_MAIN_FLOW . '.disposal_report_spec_loc_id', '=', LOC . '.id')
            ->leftJoin(DEPT, WAS_REP_MAIN_FLOW . '.disposal_report_dept_id', '=', DEPT . '.id')
            ->leftJoin(WAS_CAT_MAS, WAS_REP_MAIN_FLOW . '.disposal_report_category', '=', WAS_CAT_MAS . '.was_main_cat_id')
            ->leftJoin(WAS_SUB_CAT_MAS, WAS_REP_MAIN_FLOW . '.disposal_report_sub_category', '=', WAS_SUB_CAT_MAS . '.was_sub_cat_id')
            ->leftJoin(WAS_TYP_MAS, WAS_REP_MAIN_FLOW . '.disposal_report_type', '=', WAS_TYP_MAS . '.was_waste_type_id')
            ->leftJoin(WAS_UOM_MAS, WAS_REP_MAIN_FLOW . '.disposal_report_uom', '=', WAS_UOM_MAS . '.was_uom_id')
            ->leftJoin(WAS_VEN_MAIN_FLOW, WAS_REP_MAIN_FLOW . '.disposal_report_vendor_name', '=', WAS_VEN_MAIN_FLOW . '.vendor_auto_id')
            ->where(WAS_REP_MAIN_FLOW . '.trash', 'NO')
            ->where(WAS_REP_MAIN_FLOW . '.disposal_report_status', '1');
    }

    // ==================== WASTE DISPOSAL ====================

    public function add(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $categoryId = $this->resolveId($request->input('category_id') ?? $request->input('disposal_category'));
            $subcategoryId = $this->resolveId($request->input('subcategory_id') ?? $request->input('disposal_sub_category'));

            return response()->json([
                'status' => true,
                'message' => 'Waste disposal form data fetched successfully',
                'data' => array_merge([
                    'reporter_id' => $user->id,
                    'reporter_name' => function_exists('getUsername') ? getUsername($user->id) : trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? '')),
                    'reporter_designation' => function_exists('getUserdesignation') ? getUserdesignation($user->id) : null,
                    'currentDateTime' => Carbon::now()->setTimezone('Asia/Kolkata')->format('d-m-Y H:i:s'),
                    'disposal_id' => function_exists('getsequence') ? getsequence('waste_management_disposal') : null,
                ], $this->formLookups($categoryId, $subcategoryId)),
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

            $query = $this->baseDisposalQuery();
            $this->applyScope($query, $user, WAS_LIST_MAIN_FLOW . '.disposal_comp_id', WAS_LIST_MAIN_FLOW . '.disposal_reporter_id');

            $compId = $this->resolveId($request->input('disposal_comp_id') ?? $request->input('company_id'));
            $unitId = $this->resolveId($request->input('disposal_loc_id') ?? $request->input('unit_id'));
            $locId = $this->resolveId($request->input('disposal_spec_loc_id') ?? $request->input('location_id'));
            $deptId = $this->resolveId($request->input('disposal_dept_id') ?? $request->input('department_id'));
            $catId = $this->resolveId($request->input('disposal_category') ?? $request->input('category_id'));
            $subcatId = $this->resolveId($request->input('disposal_sub_category') ?? $request->input('sub_category_id'));
            $typeId = $this->resolveId($request->input('disposal_type') ?? $request->input('type_id'));
            $uomId = $this->resolveId($request->input('disposal_uom') ?? $request->input('uom_id'));

            if ($compId !== null && $compId !== '') {
                $query->where(WAS_LIST_MAIN_FLOW . '.disposal_comp_id', $compId);
            }
            if ($unitId !== null && $unitId !== '') {
                $query->where(WAS_LIST_MAIN_FLOW . '.disposal_loc_id', $unitId);
            }
            if ($locId !== null && $locId !== '') {
                $query->where(WAS_LIST_MAIN_FLOW . '.disposal_spec_loc_id', $locId);
            }
            if ($deptId !== null && $deptId !== '') {
                $query->where(WAS_LIST_MAIN_FLOW . '.disposal_dept_id', $deptId);
            }
            if ($catId !== null && $catId !== '') {
                $query->where(WAS_LIST_MAIN_FLOW . '.disposal_category', $catId);
            }
            if ($subcatId !== null && $subcatId !== '') {
                $query->where(WAS_LIST_MAIN_FLOW . '.disposal_sub_category', $subcatId);
            }
            if ($typeId !== null && $typeId !== '') {
                $query->where(WAS_LIST_MAIN_FLOW . '.disposal_type', $typeId);
            }
            if ($uomId !== null && $uomId !== '') {
                $query->where(WAS_LIST_MAIN_FLOW . '.disposal_uom', $uomId);
            }

            $fromDate = $this->parseDateBoundary($request->input('from_date'), false);
            $toDate = $this->parseDateBoundary($request->input('to_date'), true);
            if ($fromDate !== null && $toDate !== null) {
                $query->whereBetween(WAS_LIST_MAIN_FLOW . '.created_at', [$fromDate, $toDate]);
            } elseif ($fromDate !== null) {
                $query->where(WAS_LIST_MAIN_FLOW . '.created_at', '>=', $fromDate);
            } elseif ($toDate !== null) {
                $query->where(WAS_LIST_MAIN_FLOW . '.created_at', '<=', $toDate);
            }

            if ($request->filled('search')) {
                $search = trim((string) $request->input('search'));
                $query->where(function ($q) use ($search) {
                    $q->where(WAS_LIST_MAIN_FLOW . '.disposal_id', 'LIKE', "%{$search}%")
                        ->orWhere(COMP . '.company_name', 'LIKE', "%{$search}%")
                        ->orWhere(WAS_CAT_MAS . '.was_main_cat_name', 'LIKE', "%{$search}%")
                        ->orWhere(WAS_SUB_CAT_MAS . '.was_sub_cat_name', 'LIKE', "%{$search}%")
                        ->orWhere(WAS_TYP_MAS . '.was_waste_type_name', 'LIKE', "%{$search}%");
                });
            }

            $list = $query->orderBy(WAS_LIST_MAIN_FLOW . '.disposal_auto_id', 'DESC')->get();

            return response()->json([
                'status' => true,
                'message' => 'Waste disposal list fetched successfully',
                'count' => $list->count(),
                'data' => $list,
            ], 200);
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

            $wasteInput = $request->input('waste', []);
            if (!is_array($wasteInput)) {
                $wasteInput = [];
            }

            $compId = $this->resolveId($request->input('disposal_comp_id') ?? $request->input('company_id') ?? ($wasteInput['comp_id'] ?? null));
            $unitId = $this->resolveId($request->input('disposal_loc_id') ?? $request->input('unit_id') ?? ($wasteInput['unit_id'] ?? null));
            $specLocId = $this->resolveId($request->input('disposal_spec_loc_id') ?? $request->input('location_id') ?? ($wasteInput['spec_loc_id'] ?? null));
            $deptId = $this->resolveId($request->input('disposal_dept_id') ?? $request->input('department_id') ?? ($wasteInput['dept_id'] ?? null));
            $catId = $this->resolveId($request->input('disposal_category') ?? $request->input('category_id') ?? ($wasteInput['main_cat'] ?? null));
            $subcatId = $this->resolveId($request->input('disposal_sub_category') ?? $request->input('sub_category_id') ?? ($wasteInput['sub_cat'] ?? null));
            $typeId = $this->resolveId($request->input('disposal_type') ?? $request->input('type_id') ?? $request->input('waste_type_id') ?? ($wasteInput['waste_type'] ?? null));
            $uomId = $this->resolveId($request->input('disposal_uom') ?? $request->input('disposal_unit') ?? $request->input('uom_id') ?? ($wasteInput['uom'] ?? null));
            $quantity = $request->input('disposal_quantity') ?? $request->input('quantity') ?? ($wasteInput['quantity'] ?? null);

            $validator = Validator::make([
                'disposal_comp_id' => $compId,
                'disposal_category' => $catId,
                'disposal_quantity' => $quantity,
            ], [
                'disposal_comp_id' => 'required',
                'disposal_category' => 'required',
                'disposal_quantity' => 'required|numeric|gt:0',
            ]);

            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $disposalType = ($typeId === '-' || $typeId === '') ? null : $typeId;
            $disposedDateInput = $request->input('disposed_date') ?? ($wasteInput['rep_datetime'] ?? null);
            $reportDateInput = $request->input('disposal_report_datetime') ?? ($wasteInput['rep_datetime'] ?? null);

            $record = $this->waste->create([
                'disposal_id' => $request->input('disposal_id') ?: getsequence('waste_management_disposal'),
                'disposal_reporter_type_id' => $user->role,
                'disposal_reporter_id' => $user->id,
                'disposal_reporter_desg_id' => $user->designation_id,
                'disposal_comp_id' => $compId,
                'disposal_loc_id' => $unitId,
                'disposal_spec_loc_id' => $specLocId,
                'disposal_dept_id' => $deptId,
                'disposal_report_datetime' => $this->parseDateTime($reportDateInput, 'd-m-Y H:i:s'),
                'disposal_unit' => $uomId !== null ? (string) $uomId : null,
                'disposal_category' => $catId,
                'disposal_sub_category' => $subcatId,
                'disposal_type' => $disposalType,
                'disposal_quantity' => $quantity,
                'disposal_uom' => $uomId,
                'disposed_date' => $this->parseDateTime($disposedDateInput, 'Y-m-d H:i:s'),
                'disposal_status' => '1',
                'trash' => 'NO',
                'created_by' => $user->id,
            ]);

            $created = $this->baseDisposalQuery()
                ->where(WAS_LIST_MAIN_FLOW . '.disposal_auto_id', $record->disposal_auto_id)
                ->first();

            return response()->json([
                'status' => true,
                'message' => 'Waste disposal created successfully',
                'data' => $created ?? $record,
            ], 200);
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

            $resolvedId = $this->resolveId($id);
            $query = $this->baseDisposalQuery()
                ->where(WAS_LIST_MAIN_FLOW . '.disposal_auto_id', $resolvedId);
            $this->applyScope($query, $user, WAS_LIST_MAIN_FLOW . '.disposal_comp_id', WAS_LIST_MAIN_FLOW . '.disposal_reporter_id');
            $record = $query->first();

            if (!$record) {
                return response()->json(['status' => false, 'message' => 'Waste disposal record not found'], 404);
            }

            return response()->json([
                'status' => true,
                'message' => 'Waste disposal details fetched successfully',
                'data' => $record,
            ], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function edit($id)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $resolvedId = $this->resolveId($id);
            $query = $this->baseDisposalQuery()
                ->where(WAS_LIST_MAIN_FLOW . '.disposal_auto_id', $resolvedId);
            $this->applyScope($query, $user, WAS_LIST_MAIN_FLOW . '.disposal_comp_id', WAS_LIST_MAIN_FLOW . '.disposal_reporter_id');
            $record = $query->first();

            if (!$record) {
                return response()->json(['status' => false, 'message' => 'Waste disposal record not found'], 404);
            }

            return response()->json([
                'status' => true,
                'message' => 'Waste disposal edit data fetched successfully',
                'data' => array_merge(
                    ['record' => $record],
                    $this->formLookups(
                        $record->disposal_category !== null ? (string) $record->disposal_category : null,
                        $record->disposal_sub_category !== null ? (string) $record->disposal_sub_category : null
                    )
                ),
            ], 200);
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

            $resolvedId = $this->resolveId($id);
            $record = $this->waste
                ->where('disposal_auto_id', $resolvedId)
                ->where('trash', 'NO')
                ->where('disposal_status', '1')
                ->first();

            if (!$record) {
                return response()->json(['status' => false, 'message' => 'Waste disposal record not found'], 404);
            }

            $wasteInput = $request->input('waste', []);
            if (!is_array($wasteInput)) {
                $wasteInput = [];
            }

            $disposeQty = $request->input('quantity_to_dispose') ?? ($wasteInput['quantity_to_dispose'] ?? null);
            $vendorInput = $this->resolveId(
                $request->input('disposal_report_vendor_name')
                ?? $request->input('vendor_id')
                ?? $request->input('vendor_name')
                ?? ($wasteInput['vendor_name'] ?? null)
            );

            // Web "Dispose" modal flow when quantity_to_dispose is passed
            if ($disposeQty !== null && $disposeQty !== '') {
                $validator = Validator::make([
                    'quantity_to_dispose' => $disposeQty,
                    'vendor_id' => $vendorInput,
                ], [
                    'quantity_to_dispose' => 'required|numeric|gt:0',
                    'vendor_id' => 'required',
                ]);

                if ($validator->fails()) {
                    return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
                }

                $available = (float) ($record->disposal_quantity ?? 0);
                if ((float) $disposeQty > $available) {
                    return response()->json([
                        'status' => false,
                        'message' => "Disposed quantity cannot exceed available quantity ({$available})",
                    ], 422);
                }

                $disposedDate = $this->parseDateTime($request->input('disposed_date') ?? $request->input('disposal_report_disposed_date'), 'Y-m-d H:i:s');

                $createdReport = DB::transaction(function () use ($record, $disposeQty, $vendorInput, $disposedDate, $user) {
                    $remaining = (float) $record->disposal_quantity - (float) $disposeQty;

                    $this->waste->where('disposal_auto_id', $record->disposal_auto_id)->update([
                        'disposal_quantity' => $remaining,
                        'disposed_date' => $disposedDate,
                        'updated_by' => $user->id,
                    ]);

                    return $this->wasteReport->create([
                        'disposal_report_id' => $record->disposal_id,
                        'disposal_report_comp_id' => $record->disposal_comp_id,
                        'disposal_report_loc_id' => $record->disposal_loc_id,
                        'disposal_report_spec_loc_id' => $record->disposal_spec_loc_id,
                        'disposal_report_dept_id' => $record->disposal_dept_id,
                        'disposal_report_category' => $record->disposal_category,
                        'disposal_report_sub_category' => $record->disposal_sub_category,
                        'disposal_report_type' => ($record->disposal_type === '-' || empty($record->disposal_type)) ? null : $record->disposal_type,
                        'disposal_report_quantity' => $disposeQty,
                        'disposal_report_vendor_name' => (string) $vendorInput,
                        'disposal_report_disposed_date' => $disposedDate,
                        'disposal_report_uom' => $record->disposal_uom,
                        'disposal_report_status' => '1',
                        'trash' => 'NO',
                        'created_by' => $user->id,
                    ]);
                });

                $updatedRecord = $this->baseDisposalQuery()
                    ->where(WAS_LIST_MAIN_FLOW . '.disposal_auto_id', $record->disposal_auto_id)
                    ->first();
                $reportRecord = $this->baseReportQuery()
                    ->where(WAS_REP_MAIN_FLOW . '.disposal_report_auto_id', $createdReport->disposal_report_auto_id)
                    ->first();

                return response()->json([
                    'status' => true,
                    'message' => 'Waste disposed successfully',
                    'data' => $updatedRecord,
                    'report' => $reportRecord ?? $createdReport,
                ], 200);
            }

            if ($request->has('disposal_quantity')) {
                $qtyValidator = Validator::make($request->only(['disposal_quantity']), [
                    'disposal_quantity' => 'required|numeric|gte:0',
                ]);
                if ($qtyValidator->fails()) {
                    return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $qtyValidator->errors()], 422);
                }
            }

            $updateData = ['updated_by' => $user->id];
            $fieldMap = [
                'disposal_comp_id' => $request->input('disposal_comp_id') ?? $request->input('company_id'),
                'disposal_loc_id' => $request->input('disposal_loc_id') ?? $request->input('unit_id'),
                'disposal_spec_loc_id' => $request->input('disposal_spec_loc_id') ?? $request->input('location_id'),
                'disposal_dept_id' => $request->input('disposal_dept_id') ?? $request->input('department_id'),
                'disposal_category' => $request->input('disposal_category') ?? $request->input('category_id'),
                'disposal_sub_category' => $request->input('disposal_sub_category') ?? $request->input('sub_category_id'),
                'disposal_type' => $request->input('disposal_type') ?? $request->input('type_id'),
            ];

            foreach ($fieldMap as $col => $val) {
                if ($val !== null && $val !== '') {
                    $updateData[$col] = $this->resolveId($val);
                }
            }

            $uomInput = $this->resolveId($request->input('disposal_uom') ?? $request->input('disposal_unit') ?? $request->input('uom_id'));
            if ($uomInput !== null && $uomInput !== '') {
                $updateData['disposal_uom'] = $uomInput;
                $updateData['disposal_unit'] = (string) $uomInput;
            }

            if ($request->has('disposal_quantity')) {
                $updateData['disposal_quantity'] = $request->input('disposal_quantity');
            }
            if ($request->filled('disposed_date')) {
                $updateData['disposed_date'] = $this->parseDateTime($request->input('disposed_date'), 'Y-m-d H:i:s');
            }
            if ($request->filled('disposal_status')) {
                $updateData['disposal_status'] = $request->input('disposal_status');
            }

            $this->waste->where('disposal_auto_id', $resolvedId)->update($updateData);

            $updated = $this->baseDisposalQuery()
                ->where(WAS_LIST_MAIN_FLOW . '.disposal_auto_id', $resolvedId)
                ->first();

            return response()->json([
                'status' => true,
                'message' => 'Waste disposal updated successfully',
                'data' => $updated,
            ], 200);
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

            $resolvedId = $this->resolveId($request->input('id'));
            $validator = Validator::make(['id' => $resolvedId], ['id' => 'required|integer']);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $record = $this->waste->where('disposal_auto_id', $resolvedId)->where('trash', 'NO')->first();
            if (!$record) {
                return response()->json(['status' => false, 'message' => 'Waste disposal record not found'], 404);
            }

            $this->waste->where('disposal_auto_id', $resolvedId)->update([
                'trash' => 'YES',
                'disposal_status' => '0',
                'updated_by' => $user->id,
            ]);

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

            $query = $this->baseReportQuery();
            $this->applyScope($query, $user, WAS_REP_MAIN_FLOW . '.disposal_report_comp_id', WAS_REP_MAIN_FLOW . '.created_by');

            $compId = $this->resolveId($request->input('disposal_report_comp_id') ?? $request->input('company_id'));
            $unitId = $this->resolveId($request->input('disposal_report_loc_id') ?? $request->input('unit_id'));
            $locId = $this->resolveId($request->input('disposal_report_spec_loc_id') ?? $request->input('location_id'));
            $deptId = $this->resolveId($request->input('disposal_report_dept_id') ?? $request->input('department_id'));
            $catId = $this->resolveId($request->input('disposal_report_category') ?? $request->input('category_id'));
            $subcatId = $this->resolveId($request->input('disposal_report_sub_category') ?? $request->input('sub_category_id'));
            $typeId = $this->resolveId($request->input('disposal_report_type') ?? $request->input('type_id'));
            $vendorId = $this->resolveId($request->input('disposal_report_vendor_name') ?? $request->input('vendor_id'));

            if ($compId !== null && $compId !== '') {
                $query->where(WAS_REP_MAIN_FLOW . '.disposal_report_comp_id', $compId);
            }
            if ($unitId !== null && $unitId !== '') {
                $query->where(WAS_REP_MAIN_FLOW . '.disposal_report_loc_id', $unitId);
            }
            if ($locId !== null && $locId !== '') {
                $query->where(WAS_REP_MAIN_FLOW . '.disposal_report_spec_loc_id', $locId);
            }
            if ($deptId !== null && $deptId !== '') {
                $query->where(WAS_REP_MAIN_FLOW . '.disposal_report_dept_id', $deptId);
            }
            if ($catId !== null && $catId !== '') {
                $query->where(WAS_REP_MAIN_FLOW . '.disposal_report_category', $catId);
            }
            if ($subcatId !== null && $subcatId !== '') {
                $query->where(WAS_REP_MAIN_FLOW . '.disposal_report_sub_category', $subcatId);
            }
            if ($typeId !== null && $typeId !== '') {
                $query->where(WAS_REP_MAIN_FLOW . '.disposal_report_type', $typeId);
            }
            if ($vendorId !== null && $vendorId !== '') {
                $query->where(WAS_REP_MAIN_FLOW . '.disposal_report_vendor_name', $vendorId);
            }

            $fromDate = $this->parseDateBoundary($request->input('from_date'), false);
            $toDate = $this->parseDateBoundary($request->input('to_date'), true);
            if ($fromDate !== null && $toDate !== null) {
                $query->whereBetween(WAS_REP_MAIN_FLOW . '.created_at', [$fromDate, $toDate]);
            } elseif ($fromDate !== null) {
                $query->where(WAS_REP_MAIN_FLOW . '.created_at', '>=', $fromDate);
            } elseif ($toDate !== null) {
                $query->where(WAS_REP_MAIN_FLOW . '.created_at', '<=', $toDate);
            }

            if ($request->filled('search')) {
                $search = trim((string) $request->input('search'));
                $query->where(function ($q) use ($search) {
                    $q->where(WAS_REP_MAIN_FLOW . '.disposal_report_id', 'LIKE', "%{$search}%")
                        ->orWhere(COMP . '.company_name', 'LIKE', "%{$search}%")
                        ->orWhere(WAS_VEN_MAIN_FLOW . '.vendor_name', 'LIKE', "%{$search}%")
                        ->orWhere(WAS_CAT_MAS . '.was_main_cat_name', 'LIKE', "%{$search}%");
                });
            }

            $list = $query->orderBy(WAS_REP_MAIN_FLOW . '.disposal_report_auto_id', 'DESC')->get();

            return response()->json([
                'status' => true,
                'message' => 'Waste report list fetched successfully',
                'count' => $list->count(),
                'data' => $list,
            ], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function reportView($id)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $resolvedId = $this->resolveId($id);
            $query = $this->baseReportQuery()
                ->where(WAS_REP_MAIN_FLOW . '.disposal_report_auto_id', $resolvedId);
            $this->applyScope($query, $user, WAS_REP_MAIN_FLOW . '.disposal_report_comp_id', WAS_REP_MAIN_FLOW . '.created_by');
            $record = $query->first();

            if (!$record) {
                return response()->json(['status' => false, 'message' => 'Waste report not found'], 404);
            }

            return response()->json([
                'status' => true,
                'message' => 'Waste report details fetched successfully',
                'data' => $record,
            ], 200);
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

            $wasteInput = $request->input('waste', []);
            if (!is_array($wasteInput)) {
                $wasteInput = [];
            }

            $disposalAutoId = $this->resolveId(
                $request->input('disposal_auto_id')
                ?? ($wasteInput['disposal_id'] ?? null)
            );
            $qtyInput = $request->input('disposal_report_quantity')
                ?? $request->input('quantity_to_dispose')
                ?? $request->input('quantity')
                ?? ($wasteInput['quantity_to_dispose'] ?? null);
            $vendorInput = $this->resolveId(
                $request->input('disposal_report_vendor_name')
                ?? $request->input('vendor_id')
                ?? $request->input('vendor_auto_id')
                ?? ($wasteInput['vendor_name'] ?? null)
            );
            $disposedDate = $this->parseDateTime(
                $request->input('disposal_report_disposed_date') ?? $request->input('disposed_date'),
                'Y-m-d H:i:s'
            );

            // Linked Dispose flow matching Web Waste_Management_Report_Model::store
            if ($disposalAutoId !== null && $disposalAutoId !== '') {
                $parent = $this->waste
                    ->where('disposal_auto_id', $disposalAutoId)
                    ->where('trash', 'NO')
                    ->where('disposal_status', '1')
                    ->first();

                if (!$parent) {
                    return response()->json(['status' => false, 'message' => 'Waste disposal record not found'], 404);
                }

                $validator = Validator::make([
                    'disposal_report_quantity' => $qtyInput,
                    'disposal_report_vendor_name' => $vendorInput,
                ], [
                    'disposal_report_quantity' => 'required|numeric|gt:0',
                    'disposal_report_vendor_name' => 'required',
                ]);
                if ($validator->fails()) {
                    return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
                }

                $available = (float) ($parent->disposal_quantity ?? 0);
                if ((float) $qtyInput > $available) {
                    return response()->json([
                        'status' => false,
                        'message' => "Disposed quantity cannot exceed available waste quantity ({$available})",
                    ], 422);
                }

                $created = DB::transaction(function () use ($parent, $qtyInput, $vendorInput, $disposedDate, $user) {
                    $remaining = (float) $parent->disposal_quantity - (float) $qtyInput;

                    $this->waste->where('disposal_auto_id', $parent->disposal_auto_id)->update([
                        'disposal_quantity' => $remaining,
                        'disposed_date' => $disposedDate,
                        'updated_by' => $user->id,
                    ]);

                    return $this->wasteReport->create([
                        'disposal_report_id' => $parent->disposal_id,
                        'disposal_report_comp_id' => $parent->disposal_comp_id,
                        'disposal_report_loc_id' => $parent->disposal_loc_id,
                        'disposal_report_spec_loc_id' => $parent->disposal_spec_loc_id,
                        'disposal_report_dept_id' => $parent->disposal_dept_id,
                        'disposal_report_category' => $parent->disposal_category,
                        'disposal_report_sub_category' => $parent->disposal_sub_category,
                        'disposal_report_type' => ($parent->disposal_type === '-' || empty($parent->disposal_type)) ? null : $parent->disposal_type,
                        'disposal_report_quantity' => $qtyInput,
                        'disposal_report_vendor_name' => (string) $vendorInput,
                        'disposal_report_disposed_date' => $disposedDate,
                        'disposal_report_uom' => $parent->disposal_uom,
                        'disposal_report_status' => '1',
                        'trash' => 'NO',
                        'created_by' => $user->id,
                    ]);
                });

                $joined = $this->baseReportQuery()
                    ->where(WAS_REP_MAIN_FLOW . '.disposal_report_auto_id', $created->disposal_report_auto_id)
                    ->first();

                return response()->json([
                    'status' => true,
                    'message' => 'Waste report created successfully',
                    'data' => $joined ?? $created,
                    'remaining_disposal_quantity' => max(0, $available - (float) $qtyInput),
                ], 200);
            }

            // Direct manual report creation
            $compId = $this->resolveId($request->input('disposal_report_comp_id') ?? $request->input('company_id'));
            $validator = Validator::make([
                'disposal_report_comp_id' => $compId,
                'disposal_report_quantity' => $qtyInput,
            ], [
                'disposal_report_comp_id' => 'required',
                'disposal_report_quantity' => 'required|numeric|gt:0',
            ]);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $typeId = $this->resolveId($request->input('disposal_report_type'));
            $record = $this->wasteReport->create([
                'disposal_report_id' => $request->input('disposal_report_id') ?: getsequence('waste_management_disposal_report'),
                'disposal_report_comp_id' => $compId,
                'disposal_report_loc_id' => $this->resolveId($request->input('disposal_report_loc_id') ?? $request->input('unit_id')),
                'disposal_report_spec_loc_id' => $this->resolveId($request->input('disposal_report_spec_loc_id') ?? $request->input('location_id')),
                'disposal_report_dept_id' => $this->resolveId($request->input('disposal_report_dept_id') ?? $request->input('department_id')),
                'disposal_report_category' => $this->resolveId($request->input('disposal_report_category')),
                'disposal_report_sub_category' => $this->resolveId($request->input('disposal_report_sub_category')),
                'disposal_report_type' => ($typeId === '-' || $typeId === '') ? null : $typeId,
                'disposal_report_quantity' => $qtyInput,
                'disposal_report_vendor_name' => $vendorInput !== null ? (string) $vendorInput : null,
                'disposal_report_disposed_date' => $disposedDate,
                'disposal_report_uom' => $this->resolveId($request->input('disposal_report_uom')),
                'disposal_report_status' => '1',
                'trash' => 'NO',
                'created_by' => $user->id,
            ]);

            $joined = $this->baseReportQuery()
                ->where(WAS_REP_MAIN_FLOW . '.disposal_report_auto_id', $record->disposal_report_auto_id)
                ->first();

            return response()->json([
                'status' => true,
                'message' => 'Waste report created successfully',
                'data' => $joined ?? $record,
            ], 200);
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

            $resolvedId = $this->resolveId($request->input('id'));
            $validator = Validator::make(['id' => $resolvedId], ['id' => 'required|integer']);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $record = $this->wasteReport->where('disposal_report_auto_id', $resolvedId)->where('trash', 'NO')->first();
            if (!$record) {
                return response()->json(['status' => false, 'message' => 'Waste report not found'], 404);
            }

            $this->wasteReport->where('disposal_report_auto_id', $resolvedId)->update([
                'trash' => 'YES',
                'disposal_report_status' => '0',
                'updated_by' => $user->id,
            ]);

            return response()->json(['status' => true, 'message' => 'Waste report deleted successfully'], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }
}
