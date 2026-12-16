<?php
namespace App\Http\Controllers\Document_management;
use Exception;
use Carbon\Carbon;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Admin\Master\Company;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin\Master\Location;
use App\Models\Document_management\Document_Manage_Model;
use App\Models\Document_management\Document_Assign_Model;
class Document_Dashboard_Controller extends Controller
{
    private $User;
    private $unit;
    private $location;
    private $company;
    private $manage_document;
    private $assign_document;
    public function __construct()
    {
        $this->User = new User();
        $this->company = new Company();
        $this->location = new Location();
        $this->manage_document = new Document_Manage_Model();
        $this->assign_document = new Document_Assign_Model();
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
                in_array(ROLE_DEPT_HEAD, getUserRoleId(Auth::id())) ||
                in_array(ROLE_REVIEWER, getUserRoleId(Auth::id())) ||
                in_array(ROLE_VERIFIER, getUserRoleId(Auth::id())) ||
                in_array(ROLE_APPROVAL, getUserRoleId(Auth::id()))
            ) {
                $masterLink = [
                    [
                        'link' => 'manage_document/list',
                        'name' => __('document.document'),
                        'count' => gettotalCount('managedoc'),
                        'icon' => 'bx bx-message-square-detail',
                        'icon_color' => 'text-primary',
                    ],
                    [
                        'link' => 'assign_document/list',
                        'name' => __('document.assign_document'),
                        'count' => gettotalCount('assigndoc'),
                        'icon' => 'bx bx-message-square-detail',
                        'icon_color' => 'text-primary',
                    ]
                ];
                $companyList  = $this->company->select('id', 'company_name')->where('status', '1')->get();
                $data = [
                    'masterLink' => $masterLink,
                    'companyList' => $companyList,
                ];
            }
            return view('document_management.dashboard.dashboard', $data);
        }
    }
    public function DocumentDisplayCardDashboard(Request $request)
    {
        try {
            $company_id    = $request->input('company_id');
            $location_id   = $request->input('location_id');
            $unit_id       = $request->input('unit_id');
            $department_id = $request->input('department_id');
            $start_date = $request->input('start_date');
            $end_date = $request->input('end_date');
            $MangeDocCard = $this->manage_document->getManDocCardStatus(
                $company_id,
                $location_id,
                $unit_id,
                $department_id,
                $start_date,
                $end_date
            );
            $AssignDocCard = $this->assign_document->getAssignDocCardStatus(
                $company_id,
                $location_id,
                $unit_id,
                $department_id,
                $start_date,
                $end_date
            );
            return response()->json([
                'MangeDocCard' => $MangeDocCard,
                'AssignDocCard' => $AssignDocCard,
            ]);
        } catch (\Exception $ex) {
            report($ex);
            return response()->json(['error' => __('common.something_went_wrong')], 500);
        }
    }
    public function DocumentMonthchart(Request $request)
    {
        try {
            $company_id    = $request->company_id;
            $location_id   = $request->location_id;
            $unit_id       = $request->unit_id;
            $department_id       = $request->department_id;
            $start_date = $request->input('start_date');
            $end_date = $request->input('end_date');
            $rows = $this->manage_document->getpolicymonthwise($company_id, $location_id, $unit_id, $department_id, $start_date, $end_date)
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
                        'name' => __('document.document'),
                        'data' => $data
                    ]
                ],
                'months' => $months
            ]);
        } catch (\Exception $ex) {
            report($ex);
            return response()->json(['error' => __('common.something_went_wrong')], 500);
        }
    }
    public function DocumentStatus(Request $request)
    {
        try {
            $company_id    = $request->company_id;
            $location_id   = $request->location_id;
            $unit_id       = $request->unit_id;
            $department_id = $request->department_id;
            $start_date       = $request->start_date;
            $end_date       = $request->end_date;
            $statusData = $this->manage_document->getDocumentStatusCount(
                $company_id,
                $location_id,
                $unit_id,
                $department_id,
                $start_date,
                $end_date
            );
            return response()->json([
                'status_data' => $statusData
            ]);
        } catch (\Exception $ex) {
            report($ex);
            return response()->json([
                'error' => __('common.something_went_wrong')
            ], 500);
        }
    }
    public function AssignMonthCount(Request $request)
    {
        try {
            $company_id    = $request->company_id;
            $location_id   = $request->location_id;
            $unit_id       = $request->unit_id;
            $department_id = $request->department_id;
            $start_date       = $request->start_date;
            $end_date       = $request->end_date;
            $rows = $this->assign_document
                ->getassigndocByMonth($company_id, $location_id, $unit_id, $department_id, $start_date, $end_date)
                ->keyBy('month');
            $categories = [];
            $data = [];
            $months = [];
            for ($m = 1; $m <= 12; $m++) {
                $categories[] = Carbon::create()->month($m)->format('F');
                $months[] = $m;
                $data[] = isset($rows[$m]) ? (int)$rows[$m]->count : 0;
            }
            return response()->json([
                'categories' => $categories,
                'series' => [
                    [
                        'name' => __('document.assign_document'),
                        'data' => $data
                    ]
                ],
                'months' => $months
            ]);
        } catch (\Exception $e) {
            report($e);
            return response()->json(['error' => __('common.something_went_wrong')], 500);
        }
    }
    public function AssignStatus(Request $request)
    {
        try {
            $company_id    = $request->company_id;
            $location_id   = $request->location_id;
            $unit_id       = $request->unit_id;
            $department_id = $request->department_id;
            $start_date       = $request->start_date;
            $end_date       = $request->end_date;
            $statusData = $this->assign_document->getAssignStatusCount(
                $company_id,
                $location_id,
                $unit_id,
                $department_id,
                $start_date,
                $end_date
            );
            return response()->json([
                'status_data' => $statusData
            ]);
        } catch (\Exception $ex) {
            report($ex);
            return response()->json([
                'error' => __('common.something_went_wrong')
            ], 500);
        }
    }
}