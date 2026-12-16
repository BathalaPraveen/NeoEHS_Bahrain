<?php

namespace App\Http\Controllers\Admin\Incident;

use App\Http\Controllers\Controller;


use Exception;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

use App\Models\Admin\Master\Unit;
use App\Models\User;
use App\Models\Admin\Master\Company;
use App\Models\Admin\Master\Location;
use Illuminate\Support\Facades\Crypt;

use App\Models\Admin\Incident\Notification\Incident_Notification;
use App\Models\Admin\Incident\Atar\Atar_Incident_Model;
use App\Models\Admin\Incident\Incident_Body_Parts;
use App\Models\Admin\Incident\Body_Parts;


class Incident_Dashboard extends Controller
{
    private $User;
    private $company;
    private $location;

    private $inc_notif;
    private $unit;
    private $atar_incident;
    private $inc_body_parts;
    private $body_parts;

    public function __construct()
    {
        $this->User = new User();
        $this->company = new Company();
        $this->location = new Location();
        $this->inc_notif = new Incident_Notification();
        $this->unit = new Unit();
        $this->atar_incident = new Atar_Incident_Model();
        $this->inc_body_parts = new Incident_Body_Parts();
        $this->body_parts = new Body_Parts();
    }
    public function index(Request $request)
    {
        if (Auth::check()) {
            $User = Auth::user();
            $data = [];
            if (
                in_array(ROLE_SUPERADMIN, getUserRoleId(Auth::id())) ||
                in_array(ROLE_ADMIN, getUserRoleId(Auth::id())) ||
                in_array(ROLE_NORMALUSER, getUserRoleId(Auth::id())) ||
                in_array(ROLE_VERIFIER, getUserRoleId(Auth::id())) ||
                in_array(ROLE_REVIEWER, getUserRoleId(Auth::id())) ||
                in_array(ROLE_APPROVAL, getUserRoleId(Auth::id())) ||
                in_array(ROLE_DEPT_HEAD, getUserRoleId(Auth::id()))

            ) {
                $masterLink = [
                    [
                        'link' => 'incident/reporting/list',
                        'name' => 'Monthly Incident',
                        'count' => gettotalCount('Monthly Incident'),
                        'icon' => 'bx bx-message-square-detail',
                        'icon_color' => 'text-primary',
                    ],
                ];


                $risk_color_code = [
                    '#00FF00',
                    '#FFFF00',
                    '#FF0000'
                ];


                $injuryBodypartsData = $this->inc_body_parts->getDashboardInjBodyParts();
                $ALLBodyparts = $this->body_parts->getAllBodyParts();

                $companyList  = $this->company->select('id', 'company_name')->where('status', '1')->get();
                $locationList  = $this->location->select('id', 'location_name')->where('status', '1')->get();
                $unitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
                $data = [
                    'masterLink' => $masterLink,
                    'risk_color_code' => $risk_color_code,
                    'companyList' => $companyList,
                    'locationList' => $locationList,
                    'unitList' => $unitList,
                    'injuryBodypartsData' => $injuryBodypartsData,
                    'ALLBodyparts' => $ALLBodyparts,
                ];
            }
            return view('admin.incident.dashboard.dashboard', $data);
        }
    }


    // incidentdashboard

    public function incidentCount(Request $request)//5
    {
        try {
            $company_id = $request->input('company_id');
            $location_id = $request->input('location_id');
            $unit_id = $request->input('unit_id');
            $department_id = $request->input('department_id');
            $start_date      = $request->input('start_date');
            $end_date = $request->input('end_date');

            $IncidentStatus = $this->inc_notif->getIncidentCardStatus($company_id, $location_id, $unit_id, $department_id,$start_date,$end_date);


            return response()->json(['Incident_status' => $IncidentStatus]);
        } catch (\Exception $ex) {
            report($ex);
            return response()->json(['error' => __('messages.something_wrong_short')], 500);
        }
    }

    public function incidentMonthCount(Request $request) //1
    {
        // dd($request);
        try {
            $company_id    = $request->company_id;
            $location_id   = $request->location_id;
            $unit_id       = $request->unit_id;
            $department_id = $request->department_id;
            $start_date      = $request->start_date;
            $end_date = $request->end_date;


            // Fetch DB data
            $rows = $this->inc_notif->incident_totalmonthwise($company_id, $location_id, $unit_id, $department_id,$start_date,$end_date)
                ->keyBy('month'); // important

            $categories = [];
            $data = [];
            $months = [];

            for ($m = 1; $m <= 12; $m++) {
                $categories[] = Carbon::create()->month($m)->format('F');
                $months[] = $m;

                $data[] = isset($rows[$m]) ? (int) $rows[$m]->count : 0;
            }
            // dd($data);

            return response()->json([
                'categories' => $categories,
                'series' => [
                    [
                        'name' => __('admin_dashboard.incident'),
                        'data' => $data
                    ]
                ],
                'months' => $months
            ]);
        } catch (\Exception $ex) {
            report($ex);
            return response()->json(['error' => __('messages.something_wrong_short')], 500);
        }
    }

    public function incidentatarstatus(Request $request)//2
    {
        try {
            $company_id    = $request->company_id;
            $location_id   = $request->location_id;
            $unit_id       = $request->unit_id;
            $department_id = $request->department_id;
            $start_date      = $request->start_date;
            $end_date = $request->end_date;


            $statusData = $this->atar_incident->getInsAppStatusCounts($company_id, $location_id, $unit_id, $department_id,$start_date,$end_date);

            $formattedData = [
                'labels' => array_column($statusData, 'label'),
                'series' => array_column($statusData, 'count'),
                'status' => array_column($statusData, 'status'),
            ];
            // dd($formattedData);

            return response()->json($formattedData);
        } catch (Exception $ex) {
            dd($ex);
            // report($ex);
            return response()->json(['error' => __('messages.something_wrong_short')], 500);
        }
    }

    public function incidentmonthstatus(Request $request)//3
    {
        try {
            $company_id    = $request->company_id;
            $location_id   = $request->location_id;
            $unit_id       = $request->unit_id;
            $department_id = $request->department_id;
            $start_date      = $request->start_date;
            $end_date = $request->end_date;


            $rows = $this->inc_notif
                ->getIncidentByMonthAndStatus($company_id, $location_id, $unit_id, $department_id,$start_date,$end_date);

            $statusLabels = [
                1  => __('incident.new_incident_reported'),
                2  => __('incident.incident_notification_closed'),
                3  => __('incident.detailed_investigation_not_required'),
                4  => __('incident.detailed_investigation_required'),
                5  => __('incident.investigation_pending'),
                6  => __('incident.waiting_for_verifier_approval'),
                7  => __('incident.reviewer_rejected'),
                8  => __('incident.waiting_for_final_approval'),
                9  => __('incident.verifier_rejected'),
                10 => __('incident.approver_approved'),
                11 => __('incident.approver_rejected'),
                12 => __('incident.approved_and_investigation_closed'),
                13 => __('incident.investigation_review_pending'),
                14 => __('incident.waiting_for_reviewer'),
                15 => __('incident.reviewer_rejected'),
                16 => __('incident.reviewer_approved'),
                17 => __('incident.non_critical_incident'),
            ];

            // Prepare months
            $categories = [];
            $months = [];
            for ($m = 1; $m <= 12; $m++) {
                $categories[] = Carbon::create()->month($m)->format('F');
                $months[] = $m;
            }

            // Initialize data [status][month] = 0
            $matrix = [];
            foreach ($statusLabels as $status => $label) {
                for ($m = 1; $m <= 12; $m++) {
                    $matrix[$status][$m] = 0;
                }
            }

            // Fill real data
            foreach ($rows as $row) {
                $matrix[$row->ins_app_status][$row->month] = (int) $row->count;
            }

            // Build series for ApexCharts
            $series = [];
            foreach ($statusLabels as $status => $label) {
                $data = [];
                for ($m = 1; $m <= 12; $m++) {
                    $data[] = $matrix[$status][$m];
                }

                $series[] = [
                    'name'        => $label,
                    'status_code' => $status,
                    'data'        => $data
                ];
            }

            return response()->json([
                'categories' => $categories,
                'months'     => $months,
                'series'     => $series
            ]);
        } catch (\Exception $ex) {
            report($ex);
            // dd($ex);
            return response()->json(['error' => __('messages.something_wrong_short')], 500);
        }
    }

    public function incidentEventCount(Request $request)//4
    {
        try {
            $company_id    = $request->company_id;
            $location_id   = $request->location_id;
            $unit_id       = $request->unit_id;
            $department_id = $request->department_id;
            $start_date      = $request->start_date;
            $end_date = $request->end_date;


            // Get raw data from model
            $rows = $this->inc_notif->getIncidentByMonthAndEvent($company_id, $location_id, $unit_id, $department_id,$start_date,$end_date);

            // Prepare months
            $categories = [];
            $months = [];
            for ($m = 1; $m <= 12; $m++) {
                $categories[] = Carbon::create()->month($m)->format('F');
                $months[] = $m;
            }

            // Collect all unique event types
            $eventTypes = [];
            foreach ($rows as $row) {
                $eventTypes[$row->event_type_id] = $row->label;
            }

            // Initialize matrix [event][month] = 0
            $matrix = [];
            foreach ($eventTypes as $eventId => $label) {
                for ($m = 1; $m <= 12; $m++) {
                    $matrix[$eventId][$m] = 0;
                }
            }

            // Fill real counts
            foreach ($rows as $row) {
                $matrix[$row->event_type_id][$row->month] = (int) $row->count;
            }

            // Build ApexCharts series
            $series = [];
            foreach ($eventTypes as $eventId => $label) {
                $data = [];
                for ($m = 1; $m <= 12; $m++) {
                    $data[] = $matrix[$eventId][$m];
                }

                $series[] = [
                    'name' => $label,
                    'event_id' => $eventId,
                    'data' => $data
                ];
            }

            return response()->json([
                'categories' => $categories,
                'months'     => $months,
                'series'     => $series
            ]);
        } catch (\Exception $ex) {
            dd($ex);
            return response()->json(['error' => __('messages.something_wrong_short')], 500);
        }
    }
}
