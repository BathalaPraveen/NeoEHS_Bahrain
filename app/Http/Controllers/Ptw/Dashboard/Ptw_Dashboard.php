<?php

namespace App\Http\Controllers\Ptw\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Admin\Master\Company;
use App\Models\Admin\Master\Location;
use App\Models\Admin\Master\Unit;
use App\Models\Ptw\Permit\Ptw_General_Permit;
use App\Models\Ptw\Permit\Ptw_Height_Permit_Modal;
use App\Models\Ptw\Permit\Ptw_Hot_Permit_Modal;
use App\Models\Ptw\Permit\Ptw_Lifting_Permit_Modal;
use App\Models\Ptw\Permit\Ptw_Night_Permit_Modal;
use App\Models\Ptw\Permit\Ptw_Excavation_Permit_Modal;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class Ptw_Dashboard extends Controller
{
    private $unit;
    private $location;
    private $company;
    private $ptw_general_permit;
    private $ptw_hot_permit;
    private $ptw_height_permit;
    private $ptw_lifting_permit;
    private $ptw_night_permit;
    private $ptw_excavation_permit;
    public function __construct()
    {
        $this->unit = new Unit();
        $this->ptw_general_permit = new Ptw_General_Permit();
        $this->ptw_hot_permit = new Ptw_Hot_Permit_Modal();
        $this->ptw_height_permit = new Ptw_Height_Permit_Modal();
        $this->ptw_lifting_permit = new Ptw_Lifting_Permit_Modal();
        $this->ptw_night_permit = new Ptw_Night_Permit_Modal();
        $this->ptw_excavation_permit = new Ptw_Excavation_Permit_Modal();
        $this->company = new Company();
        $this->location = new Location();
    }
    public function index(Request $request)
    {
        if (Auth::check()) {
            $user = Auth::user();
            $data = [];
            if (
                in_array(ROLE_SUPERADMIN, getUserRoleId(Auth::id())) ||
                in_array(ROLE_ADMIN, getUserRoleId(Auth::id())) ||
                in_array(ROLE_NORMALUSER, getUserRoleId(Auth::id())) ||
                in_array(ROLE_VERIFIER, getUserRoleId(Auth::id())) ||
                in_array(ROLE_APPROVAL, getUserRoleId(Auth::id()))
            ) {
                $masterLink = [
                    [
                        'link' => 'ptw/general_work_permit_list',
                        'name' => __('ptw.general_permit_list'),
                        'count' => gettotalCount('general'),
                        'icon' => 'bx bx-message-square-detail',
                        'icon_color' => 'text-primary',
                    ],
                    [
                        'link' => 'ptw/hot_work_permit_list',
                        'name' => __('ptw.hot_permit_list'),
                        'count' => gettotalCount('hot'),
                        'icon' => 'bx bx-message-square-detail',
                        'icon_color' => 'text-primary',
                    ],
                    [
                        'link' => 'ptw/height_work_permit_list',
                        'name' => __('ptw.height_permit_list'),
                        'count' => gettotalCount('height'),
                        'icon' => 'bx bx-message-square-detail',
                        'icon_color' => 'text-primary',
                    ],
                    [
                        'link' => 'ptw/lifting_work_permit_list',
                        'name' => __('ptw.lifting_permit_list'),
                        'count' => gettotalCount('lifting'),
                        'icon' => 'bx bx-message-square-detail',
                        'icon_color' => 'text-primary',
                    ],
                    [
                        'link' => 'ptw/night_work_permit_list',
                        'name' => __('ptw.night_permit_list'),
                        'count' => gettotalCount('night'),
                        'icon' => 'bx bx-message-square-detail',
                        'icon_color' => 'text-primary',
                    ],
                    [
                        'link' => 'ptw/excavation_work_permit_list',
                        'name' => __('ptw.excavation_permit_list'),
                        'count' => gettotalCount('excavation'),
                        'icon' => 'bx bx-message-square-detail',
                        'icon_color' => 'text-primary',
                    ],
                ];
                $companyList  = $this->company->select('id', 'company_name')->where('status', '1')->get();
                $locationList  = $this->location->select('id', 'location_name')->where('status', '1')->get();
                $unitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
                $data = [
                    'companyList' => $companyList,
                    'locationList' => $locationList,
                    'unitList' => $unitList,
                    'masterLink' => $masterLink,
                ];
            }
            return view('ptw.dashboard.dashboard', $data);
        }
    }
    public function GeneralDisplayCardDashboard(Request $request)
    {
        try {
            $company_id    = $request->input('company_id');
            $location_id   = $request->input('location_id');
            $unit_id       = $request->input('unit_id');
            $department_id = $request->input('department_id');
            $start_date      = $request->input('start_date');
            $end_date = $request->input('end_date');
            $GeneralStatus = $this->ptw_general_permit->getGeneralCardStatus(
                $company_id,
                $location_id,
                $unit_id,
                $department_id,
                $start_date,
                $end_date
            );
            return response()->json([
                'GeneralStatus' => $GeneralStatus,
            ]);
        } catch (\Exception $ex) {
            report($ex);
            return response()->json(['error' => __('ptw.something_went_wrong_short')], 500);
        }
    }
    public function HotDisplayCardDashboard(Request $request)
    {
        try {
            $company_id    = $request->input('company_id');
            $location_id   = $request->input('location_id');
            $unit_id       = $request->input('unit_id');
            $department_id = $request->input('department_id');
            $start_date      = $request->input('start_date');
            $end_date = $request->input('end_date');
            $HotStatus = $this->ptw_hot_permit->getHotCardStatus(
                $company_id,
                $location_id,
                $unit_id,
                $department_id,
                $start_date,
                $end_date
            );
            return response()->json([
                'HotStatus' => $HotStatus,
            ]);
        } catch (\Exception $ex) {
            report($ex);
            return response()->json(['error' => __('ptw.something_went_wrong_short')], 500);
        }
    }
    public function HeightDisplayCardDashboard(Request $request)
    {
        try {
            $company_id    = $request->input('company_id');
            $location_id   = $request->input('location_id');
            $unit_id       = $request->input('unit_id');
            $department_id = $request->input('department_id');
            $start_date      = $request->input('start_date');
            $end_date = $request->input('end_date');
            $HeightStatus = $this->ptw_height_permit->getHeightCardStatus(
                $company_id,
                $location_id,
                $unit_id,
                $department_id,
                $start_date,
                $end_date
            );
            return response()->json([
                'HeightStatus' => $HeightStatus,
            ]);
        } catch (\Exception $ex) {
            report($ex);
            return response()->json(['error' => __('ptw.something_went_wrong_short')], 500);
        }
    }
    public function LiftingDisplayCardDashboard(Request $request)
    {
        try {
            $company_id    = $request->input('company_id');
            $location_id   = $request->input('location_id');
            $unit_id       = $request->input('unit_id');
            $department_id = $request->input('department_id');
            $start_date      = $request->input('start_date');
            $end_date = $request->input('end_date');
            $LiftingStatus = $this->ptw_lifting_permit->getHeightCardStatus(
                $company_id,
                $location_id,
                $unit_id,
                $department_id,
                $start_date,
                $end_date
            );
            return response()->json([
                'LiftingStatus' => $LiftingStatus,
            ]);
        } catch (\Exception $ex) {
            report($ex);
            return response()->json(['error' => __('ptw.something_went_wrong_short')], 500);
        }
    }
    public function NightDisplayCardDashboard(Request $request)
    {
        try {
            $company_id    = $request->input('company_id');
            $location_id   = $request->input('location_id');
            $unit_id       = $request->input('unit_id');
            $department_id = $request->input('department_id');
            $start_date      = $request->input('start_date');
            $end_date = $request->input('end_date');
            $NightStatus = $this->ptw_night_permit->getNightCardStatus(
                $company_id,
                $location_id,
                $unit_id,
                $department_id,
                $start_date,
                $end_date
            );
            return response()->json([
                'NightStatus' => $NightStatus,
            ]);
        } catch (\Exception $ex) {
            report($ex);
            return response()->json(['error' => __('ptw.something_went_wrong_short')], 500);
        }
    }
    public function ExcavationDisplayCardDashboard(Request $request)
    {
        try {
            $company_id    = $request->input('company_id');
            $location_id   = $request->input('location_id');
            $unit_id       = $request->input('unit_id');
            $department_id = $request->input('department_id');
            $start_date      = $request->input('start_date');
            $end_date = $request->input('end_date');
            $ExcavationStatus = $this->ptw_excavation_permit->getExcavationStatus(
                $company_id,
                $location_id,
                $unit_id,
                $department_id,
                $start_date,
                $end_date
            );
            return response()->json([
                'ExcavationStatus' => $ExcavationStatus,
            ]);
        } catch (\Exception $ex) {
            report($ex);
            return response()->json(['error' => __('ptw.something_went_wrong_short')], 500);
        }
    }
    public function GeneralPermitMonth(Request $request)
    {
        try {
            $company_id    = $request->input('company_id');
            $location_id   = $request->input('location_id');
            $unit_id       = $request->input('unit_id');
            $department_id = $request->input('department_id');
            $start_date      = $request->input('start_date');
            $end_date = $request->input('end_date');
            $rows = $this->ptw_general_permit->Generalmonthwise($company_id, $location_id, $unit_id, $department_id, $start_date, $end_date)
                ->keyBy('month'); // important
            $categories = [];
            $data = [];
            $months = [];
            for ($m = 1; $m <= 12; $m++) {
                $categories[] = Carbon::create()->month($m)->format('F');
                $months[] = $m;
                $data[] = isset($rows[$m]) ? (int) $rows[$m]->count : 0;
            }
            return response()->json([
                'categories' => $categories,
                'series' => [
                    [
                        'name' => __('ptw.general_permit_list'),
                        'data' => $data
                    ]
                ],
                'months' => $months
            ]);
        } catch (\Exception $ex) {
            dd($ex);
            return response()->json(['error' => __('ptw.something_went_wrong_short')], 500);
        }
    }
    public function GeneralStatusCount(Request $request)
    {
        try {
            $company_id    = $request->input('company_id');
            $location_id   = $request->input('location_id');
            $unit_id       = $request->input('unit_id');
            $department_id = $request->input('department_id');
            $start_date      = $request->input('start_date');
            $end_date = $request->input('end_date');
            $statusData = $this->ptw_general_permit->generalStatusCount($company_id, $location_id, $unit_id, $department_id, $start_date, $end_date);
            // dd(  $request);
            return response()->json([
                'status_data' => $statusData
            ]);
        } catch (\Exception $ex) {
            dd($ex);
            return response()->json(['error' => __('ptw.something_went_wrong_short')], 500);
        }
    }
    public function HotPermitMonth(Request $request)
    {
        try {
            $company_id    = $request->input('company_id');
            $location_id   = $request->input('location_id');
            $unit_id       = $request->input('unit_id');
            $department_id = $request->input('department_id');
            $start_date      = $request->input('start_date');
            $end_date = $request->input('end_date');
            $rows = $this->ptw_hot_permit->HotMonthwise($company_id, $location_id, $unit_id, $department_id, $start_date, $end_date)
                ->keyBy('month'); // important
            $categories = [];
            $data = [];
            $months = [];
            for ($m = 1; $m <= 12; $m++) {
                $categories[] = Carbon::create()->month($m)->format('F');
                $months[] = $m;
                $data[] = isset($rows[$m]) ? (int) $rows[$m]->count : 0;
            }
            return response()->json([
                'categories' => $categories,
                'series' => [
                    [
                        'name' => __('ptw.hot_permit_list'),
                        'data' => $data
                    ]
                ],
                'months' => $months
            ]);
        } catch (\Exception $ex) {
            dd($ex);
            return response()->json(['error' => __('ptw.something_went_wrong_short')], 500);
        }
    }
    public function HotStatusCount(Request $request)
    {
        try {
            $company_id    = $request->input('company_id');
            $location_id   = $request->input('location_id');
            $unit_id       = $request->input('unit_id');
            $department_id = $request->input('department_id');
            $start_date      = $request->input('start_date');
            $end_date = $request->input('end_date');
            $statusData = $this->ptw_hot_permit->HotStatusCount($company_id, $location_id, $unit_id, $department_id, $start_date, $end_date);
            // dd(  $request);
            return response()->json([
                'status_data' => $statusData
            ]);
        } catch (\Exception $ex) {
            dd($ex);
            return response()->json(['error' => __('ptw.something_went_wrong_short')], 500);
        }
    }
    public function HeightPermitMonth(Request $request)
    {
        try {
            $company_id    = $request->input('company_id');
            $location_id   = $request->input('location_id');
            $unit_id       = $request->input('unit_id');
            $department_id = $request->input('department_id');
            $start_date      = $request->input('start_date');
            $end_date = $request->input('end_date');
            $rows = $this->ptw_height_permit->HeightMonthwise($company_id, $location_id, $unit_id, $department_id, $start_date, $end_date)
                ->keyBy('month'); // important
            $categories = [];
            $data = [];
            $months = [];
            for ($m = 1; $m <= 12; $m++) {
                $categories[] = Carbon::create()->month($m)->format('F');
                $months[] = $m;
                $data[] = isset($rows[$m]) ? (int) $rows[$m]->count : 0;
            }
            return response()->json([
                'categories' => $categories,
                'series' => [
                    [
                        'name' => __('ptw.height_permit_list'),
                        'data' => $data
                    ]
                ],
                'months' => $months
            ]);
        } catch (\Exception $ex) {
            dd($ex);
            return response()->json(['error' => __('ptw.something_went_wrong_short')], 500);
        }
    }
    public function HeightStatusCount(Request $request)
    {
        try {
            $company_id    = $request->input('company_id');
            $location_id   = $request->input('location_id');
            $unit_id       = $request->input('unit_id');
            $department_id = $request->input('department_id');
            $start_date      = $request->input('start_date');
            $end_date = $request->input('end_date');
            $statusData = $this->ptw_height_permit->HeightStatusCount($company_id, $location_id, $unit_id, $department_id, $start_date, $end_date);
            // dd(  $request);
            return response()->json([
                'status_data' => $statusData
            ]);
        } catch (\Exception $ex) {
            dd($ex);
            return response()->json(['error' => __('ptw.something_went_wrong_short')], 500);
        }
    }
    public function LiftingPermitMonth(Request $request)
    {
        try {
            $company_id    = $request->input('company_id');
            $location_id   = $request->input('location_id');
            $unit_id       = $request->input('unit_id');
            $department_id = $request->input('department_id');
            $start_date      = $request->input('start_date');
            $end_date = $request->input('end_date');
            $rows = $this->ptw_lifting_permit->LiftingMonthwise($company_id, $location_id, $unit_id, $department_id, $start_date, $end_date)
                ->keyBy('month'); // important
            $categories = [];
            $data = [];
            $months = [];
            for ($m = 1; $m <= 12; $m++) {
                $categories[] = Carbon::create()->month($m)->format('F');
                $months[] = $m;
                $data[] = isset($rows[$m]) ? (int) $rows[$m]->count : 0;
            }
            return response()->json([
                'categories' => $categories,
                'series' => [
                    [
                        'name' => __('ptw.lifting_permit_list'),
                        'data' => $data
                    ]
                ],
                'months' => $months
            ]);
        } catch (\Exception $ex) {
            dd($ex);
            return response()->json(['error' => __('ptw.something_went_wrong_short')], 500);
        }
    }
    public function LiftingStatusCount(Request $request)
    {
        try {
            $company_id    = $request->input('company_id');
            $location_id   = $request->input('location_id');
            $unit_id       = $request->input('unit_id');
            $department_id = $request->input('department_id');
            $start_date      = $request->input('start_date');
            $end_date = $request->input('end_date');
            $statusData = $this->ptw_lifting_permit->LiftingStatusCount($company_id, $location_id, $unit_id, $department_id, $start_date, $end_date);
            // dd(  $request);
            return response()->json([
                'status_data' => $statusData
            ]);
        } catch (\Exception $ex) {
            dd($ex);
            return response()->json(['error' => __('ptw.something_went_wrong_short')], 500);
        }
    }
    public function NightPermitMonth(Request $request)
    {
        try {
            $company_id    = $request->input('company_id');
            $location_id   = $request->input('location_id');
            $unit_id       = $request->input('unit_id');
            $department_id = $request->input('department_id');
            $start_date      = $request->input('start_date');
            $end_date = $request->input('end_date');
            $rows = $this->ptw_night_permit->NightMonthwise($company_id, $location_id, $unit_id, $department_id, $start_date, $end_date)
                ->keyBy('month'); // important
            $categories = [];
            $data = [];
            $months = [];
            for ($m = 1; $m <= 12; $m++) {
                $categories[] = Carbon::create()->month($m)->format('F');
                $months[] = $m;
                $data[] = isset($rows[$m]) ? (int) $rows[$m]->count : 0;
            }
            return response()->json([
                'categories' => $categories,
                'series' => [
                    [
                        'name' => __('ptw.night_permit_list'),
                        'data' => $data
                    ]
                ],
                'months' => $months
            ]);
        } catch (\Exception $ex) {
            dd($ex);
            return response()->json(['error' => __('ptw.something_went_wrong_short')], 500);
        }
    }
    public function NightStatusCount(Request $request)
    {
        try {
            $company_id    = $request->input('company_id');
            $location_id   = $request->input('location_id');
            $unit_id       = $request->input('unit_id');
            $department_id = $request->input('department_id');
            $start_date      = $request->input('start_date');
            $end_date = $request->input('end_date');
            $statusData = $this->ptw_night_permit->NightStatusCount($company_id, $location_id, $unit_id, $department_id, $start_date, $end_date);
            // dd(  $request);
            return response()->json([
                'status_data' => $statusData
            ]);
        } catch (\Exception $ex) {
            dd($ex);
            return response()->json(['error' => __('ptw.something_went_wrong_short')], 500);
        }
    }
    public function ExcavationPermitMonth(Request $request)
    {
        try {
            $company_id    = $request->input('company_id');
            $location_id   = $request->input('location_id');
            $unit_id       = $request->input('unit_id');
            $department_id = $request->input('department_id');
            $start_date      = $request->input('start_date');
            $end_date = $request->input('end_date');
            $rows = $this->ptw_excavation_permit->ExcavationMonthwise($company_id, $location_id, $unit_id, $department_id, $start_date, $end_date)
                ->keyBy('month'); // important
            $categories = [];
            $data = [];
            $months = [];
            for ($m = 1; $m <= 12; $m++) {
                $categories[] = Carbon::create()->month($m)->format('F');
                $months[] = $m;
                $data[] = isset($rows[$m]) ? (int) $rows[$m]->count : 0;
            }
            return response()->json([
                'categories' => $categories,
                'series' => [
                    [
                        'name' => __('ptw.excavation_permit_list'),
                        'data' => $data
                    ]
                ],
                'months' => $months
            ]);
        } catch (\Exception $ex) {
            dd($ex);
            return response()->json(['error' => __('ptw.something_went_wrong_short')], 500);
        }
    }
    public function ExcavationStatusCount(Request $request)
    {
        try {
            $company_id    = $request->input('company_id');
            $location_id   = $request->input('location_id');
            $unit_id       = $request->input('unit_id');
            $department_id = $request->input('department_id');
            $start_date      = $request->input('start_date');
            $end_date = $request->input('end_date');
            $statusData = $this->ptw_excavation_permit->ExcavationStatusCount($company_id, $location_id, $unit_id, $department_id, $start_date, $end_date);
            // dd(  $request);
            return response()->json([
                'status_data' => $statusData
            ]);
        } catch (\Exception $ex) {
            dd($ex);
            return response()->json(['error' => __('ptw.something_went_wrong_short')], 500);
        }
    }
    public function filter(Request $request) {}
}
