<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Carbon;
use Exception;
use App\Models\Carbon_Emission\Carbon_Usage_Model;
use App\Models\Carbon_Emission\Masters\Carbon_Category_Master;
use App\Models\Carbon_Emission\Masters\Carbon_Subcat_Model;
use App\Models\Carbon_Emission\Masters\Carbon_Sub_Category_Data;
use App\Models\Carbon_Emission\Masters\Carbon_Country_Model;
use App\Models\Carbon_Emission\Masters\Carbon_Location_Model;
use App\Models\Carbon_Emission\Masters\Carbon_Uom_Model;
use App\Models\Carbon_Emission\Masters\Carbon_Particular_Model;
use App\Models\Carbon_Emission\Masters\Carbon_Production_Model;
use App\Models\Carbon_Emission\Lca\Master\Carbon_Lca_Uom_Model;
use App\Models\Carbon_Emission\Lca\Master\Carbon_Lca_Product_Model;
use App\Models\Carbon_Emission\Lca\Master\Carbon_Lca_Report_Model;

class CarbonApiController extends Controller
{
    private $usage;
    private $category;
    private $subcat;
    private $subcatData;
    private $country;
    private $location;
    private $uom;
    private $particular;
    private $production;
    private $lcaUom;
    private $lcaProduct;
    private $lcaReport;

    public function __construct()
    {
        $this->usage = new Carbon_Usage_Model();
        $this->category = new Carbon_Category_Master();
        $this->subcat = new Carbon_Subcat_Model();
        $this->subcatData = new Carbon_Sub_Category_Data();
        $this->country = new Carbon_Country_Model();
        $this->location = new Carbon_Location_Model();
        $this->uom = new Carbon_Uom_Model();
        $this->particular = new Carbon_Particular_Model();
        $this->production = new Carbon_Production_Model();
        $this->lcaUom = new Carbon_Lca_Uom_Model();
        $this->lcaProduct = new Carbon_Lca_Product_Model();
        $this->lcaReport = new Carbon_Lca_Report_Model();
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
                'message' => 'Carbon footprint master data fetched successfully',
                'data' => [
                    'categories' => $this->category->where('trash', 'NO')->get(),
                    'subcategories' => $this->subcat->where('trash', 'NO')->get(),
                    'subcategory_data' => $this->subcatData->where('trash', 'NO')->get(),
                    'countries' => $this->country->where('trash', 'NO')->get(),
                    'locations' => $this->location->where('trash', 'NO')->get(),
                    'uoms' => $this->uom->where('trash', 'NO')->get(),
                    'particulars' => $this->particular->where('trash', 'NO')->get(),
                    'productions' => $this->production->where('trash', 'NO')->get(),
                    'lca_uoms' => $this->lcaUom->where('trash', 'NO')->get(),
                    'lca_products' => $this->lcaProduct->where('trash', 'NO')->get(),
                ]
            ], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    // ==================== CARBON USAGE / EMISSION ====================

    public function usageAdd()
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            return response()->json([
                'status' => true,
                'message' => 'Carbon usage form data fetched successfully',
                'data' => [
                    'categories' => $this->category->where('trash', 'NO')->where('status', '1')->get(),
                    'subcategories' => $this->subcat->where('trash', 'NO')->where('status', '1')->get(),
                    'subcategory_data' => $this->subcatData->where('trash', 'NO')->where('status', '1')->get(),
                    'countries' => $this->country->where('trash', 'NO')->where('status', '1')->get(),
                    'locations' => $this->location->where('trash', 'NO')->where('status', '1')->get(),
                    'uoms' => $this->uom->where('trash', 'NO')->where('status', '1')->get(),
                    'particulars' => $this->particular->where('trash', 'NO')->where('status', '1')->get(),
                ]
            ], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function usageList(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $query = $this->usage->where('trash', 'NO')->orderBy('id', 'DESC');
            if ($request->filled('category_id')) {
                $query->where('category_id', $request->category_id);
            }
            if ($request->filled('subcategory_id')) {
                $query->where('subcategory_id', $request->subcategory_id);
            }
            if ($request->filled('month')) {
                $query->where('month', $request->month);
            }
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('usage_number', 'LIKE', "%{$search}%")
                        ->orWhere('description', 'LIKE', "%{$search}%");
                });
            }
            $list = $query->get();

            return response()->json(['status' => true, 'message' => 'Carbon usage list fetched successfully', 'count' => $list->count(), 'data' => $list], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function usageStore(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $validator = Validator::make($request->all(), [
                'category_id' => 'required',
                'subcategory_id' => 'required',
                'activity_value' => 'required|numeric',
            ]);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $record = $this->usage->create(array_merge(
                $request->only([
                    'category_id', 'subcategory_id', 'subcategorydata_id', 'country_id', 'state_id',
                    'particular', 'month', 'uom', 'ef_value', 'mt_value', 'gj_value', 'usd_value',
                    'db_value', 'activity_value', 'description', 'usage_number', 'overall_result',
                    'co2_result', 'ch4_result', 'n2o_result', 'ch_ef_value', 'n_ef_value',
                    'date', 'from_date', 'to_date'
                ]),
                [
                    'reported' => $user->id,
                    'created_by' => $user->id,
                ]
            ));

            return response()->json(['status' => true, 'message' => 'Carbon usage created successfully', 'data' => $record], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function usageView($id)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $record = $this->usage->where('id', $id)->where('trash', 'NO')->first();
            if (!$record) {
                return response()->json(['status' => false, 'message' => 'Carbon usage record not found'], 404);
            }

            return response()->json(['status' => true, 'message' => 'Carbon usage details fetched successfully', 'data' => $record], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function usageUpdate(Request $request, $id)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $record = $this->usage->where('id', $id)->where('trash', 'NO')->first();
            if (!$record) {
                return response()->json(['status' => false, 'message' => 'Carbon usage record not found'], 404);
            }

            $this->usage->where('id', $id)->update(array_merge(
                $request->only([
                    'category_id', 'subcategory_id', 'subcategorydata_id', 'country_id', 'state_id',
                    'particular', 'month', 'uom', 'ef_value', 'mt_value', 'gj_value', 'usd_value',
                    'db_value', 'activity_value', 'description', 'overall_result',
                    'co2_result', 'ch4_result', 'n2o_result', 'ch_ef_value', 'n_ef_value',
                    'date', 'from_date', 'to_date', 'status'
                ]),
                ['updated_by' => $user->id]
            ));

            return response()->json(['status' => true, 'message' => 'Carbon usage updated successfully', 'data' => $this->usage->find($id)], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function usageDelete(Request $request)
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

            $this->usage->where('id', $request->id)->update(['trash' => 'YES', 'status' => '0', 'updated_by' => $user->id]);

            return response()->json(['status' => true, 'message' => 'Carbon usage deleted successfully'], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    // ==================== LCA REPORTS & SUMMARY ====================

    public function lcaReportList()
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $list = $this->lcaReport->where('trash', 'NO')->orderBy('id', 'DESC')->get();

            return response()->json(['status' => true, 'message' => 'LCA report list fetched successfully', 'count' => $list->count(), 'data' => $list], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function lcaReportStore(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $record = $this->lcaReport->create(array_merge($request->all(), ['created_by' => $user->id]));

            return response()->json(['status' => true, 'message' => 'LCA report created successfully', 'data' => $record], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function summary(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $query = $this->usage->where('trash', 'NO');
            if ($request->filled('from_date')) {
                $query->where('date', '>=', $request->from_date);
            }
            if ($request->filled('to_date')) {
                $query->where('date', '<=', $request->to_date);
            }

            $totals = [
                'total_records' => (clone $query)->count(),
                'total_overall_result' => (clone $query)->sum('overall_result'),
                'total_co2_result' => (clone $query)->sum('co2_result'),
                'total_ch4_result' => (clone $query)->sum('ch4_result'),
                'total_n2o_result' => (clone $query)->sum('n2o_result'),
            ];

            return response()->json(['status' => true, 'message' => 'Carbon footprint summary fetched successfully', 'data' => $totals], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }
}
