<?php

namespace App\Models\Admin\Hira_management;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Hira_risk_flow extends Model
{
    use  HasFactory;
    protected $table = HIRA_RISK;
    protected $primaryKey = 'rp_auto_id';
    protected $fillable = [
        'fk_hirarc_main_id',
        'hira_sub_num',
        'aps_details',
        'fk_haz_type_id',
        'fk_dept_id',
        'severity',
        'likelihood',
        'fk_risk_rate',
        'fk_risk_level_col_code',
        'recommened_control',
        'recommened_control_text',
        'risk_pro_end_status',
        'is_rejected',
        'risk_pro_status',
        'created_by',
        'updated_by',
        'trash',
        'created_on',
        'updated_on',
    ];


    protected $attributes = [
        'risk_pro_status' => '1',
        'trash' => 'NO',
    ];



    public function deleterecord($id)
    {
        $update_data = array(
            'risk_pro_status' => '0',
            'trash' => 'YES',
        );
        return $this->where('obs_auto_id', $id)->update($update_data);
    }
    public function store()
    {
        $request = request();
        // dd($request);
        $projNameThreeLetters = 'HIRA';
        $areaShortName = getLocationname(decryptId($request->cont_location));
        $areaShortTwoLetters = strtoupper(substr($areaShortName, 0, 2));
        $building_block_dirName = getDepartment(decryptId($request->cont_dept));
        $build_block_dirFirstLetter = strtoupper(substr($building_block_dirName, 0, 1));
        $lastId = $this->max('main_auto_id');
        $newId = $lastId ? $lastId + 1 : 1;
        $formattedId = str_pad($newId, 4, 0, STR_PAD_LEFT);
        $uniqueObsNumber = $projNameThreeLetters . ' - ' . $areaShortTwoLetters . ' - ' . $build_block_dirFirstLetter . $formattedId;

        $action = $request->action_type;



        $insert_array = array(
            'hirarc_unique_id' => $uniqueObsNumber,
            'reporter_id' => $request->reporter_id,
            'reporter' => $request->reporter,
            'reporter_role_id' => $request->reporter_role_id,
            'reporter_designation_id' => $request->user_desgination_id,
            'reporter_designation' => $request->DES_NAME,
            'reported_datetime' => DBdatetimeformat($request->obs_report_datetime),
            'fk_company_id' => decryptId($request->cont_company),
            'fk_location_id' => decryptId($request->cont_location),
            'fk_unit_id' => decryptId($request->cont_unit),
            'fk_department_id' => decryptId($request->cont_dept),
            'fk_project_id' => decryptId($request->obs_project_id),
            'review_by' => $request->review_by ? decryptId($request->review_by) : null,
            'activity_details' => $request->activity_details ? $request->activity_details : null,
            'hira_issue_no' => $request->issue_no ? $request->issue_no : null,
            'hira_revision_no' => $request->revision_no ? decryptId($request->revision_no) : null,
            'hira_revision_date' => $request->revision_date ? DBdateformat($request->revision_date) : null,
            'hira_issue_date' => $request->issue_date ? DBdateformat($request->issue_date) : null,
            'hirarc_flow_status' => ($action == 1) ? '2' : '0',
            'created_by' => Auth::id()
        );
        // dd($insert_array);
        return $this->create($insert_array);
    }

    // Dashboard


    public function hiraReportLikelihood($company = null, $location = null, $unit = null,$department_id = null,$fk_project_id = null,$start_date= null,$end_date= null)
        {
             $query = self::query()
                        ->leftJoin(
                            HIRA_MAIN,
                            HIRA_RISK . '.fk_hirarc_main_id',
                            '=',
                            HIRA_MAIN . '.main_auto_id'
                        )
                        ->where(HIRA_RISK . '.risk_pro_status', '!=', 0);

            // Filters
            if (!empty($company)) {
                $query->where(HIRA_MAIN . '.fk_company_id', decryptId($company));
            }

            if (!empty($location)) {
                $query->where(HIRA_MAIN . '.fk_location_id', decryptId($location));
            }
            if (!empty($unit)) {
                $query->where(HIRA_MAIN . '.fk_unit_id', decryptId($unit));
            }
            if (!empty($department_id)) {
                $query->where(HIRA_MAIN . '.fk_department_id', decryptId($department_id));
            }
            if (!empty($fk_project_id)) {
                $query->where(HIRA_MAIN . '.fk_project_id', decryptId($fk_project_id));
            }
            if (!empty($start_date)) {
                $startDate = Carbon::parse($start_date)
                    ->startOfDay()
                    ->format('Y-m-d H:i:s');

                $query->where(HIRA_RISK . '.created_at', '>=', $startDate);
            }

            if (!empty($end_date)) {
                $endDate = Carbon::parse($end_date)
                    ->endOfDay()
                    ->format('Y-m-d H:i:s');

                $query->where(HIRA_RISK . '.created_at', '<=', $endDate);
            }
            $results = $query
                ->select(
                    HIRA_RISK . '.likelihood',
                    DB::raw('COUNT(*) as total')
                )
                ->groupBy(HIRA_RISK . '.likelihood')
                ->pluck('total', 'likelihood')
                ->toArray();

            return [

                [
                    'status' => '1',
                    'count'  => $results[1] ?? 0
                ],
                [
                    'status' => '2',
                    'count'  => $results[2] ?? 0
                ],
                [
                    'status' => '3',
                    'count'  => $results[3] ?? 0
                ],
                [
                    'status' => '4',
                    'count'  => $results[4] ?? 0
                ],
                [
                    'status' => '5',
                    'count'  => $results[5] ?? 0
                ]
            ];
    }
    public function hiraReportSeverity($company = null, $location = null, $unit = null,$department_id = null,$fk_project_id = null,$start_date= null,$end_date= null)
        {
             $query = self::query()
                        ->leftJoin(
                            HIRA_MAIN,
                            HIRA_RISK . '.fk_hirarc_main_id',
                            '=',
                            HIRA_MAIN . '.main_auto_id'
                        )
                        ->where(HIRA_RISK . '.risk_pro_status', '!=', 0);

            // Filters
            if (!empty($company)) {
                $query->where(HIRA_MAIN . '.fk_company_id', decryptId($company));
            }

            if (!empty($location)) {
                $query->where(HIRA_MAIN . '.fk_location_id', decryptId($location));
            }
            if (!empty($unit)) {
                $query->where(HIRA_MAIN . '.fk_unit_id', decryptId($unit));
            }
            if (!empty($department_id)) {
                $query->where(HIRA_MAIN . '.fk_department_id', decryptId($department_id));
            }
            if (!empty($fk_project_id)) {
                $query->where(HIRA_MAIN . '.fk_project_id', decryptId($fk_project_id));
            }
            if (!empty($start_date)) {
                $startDate = Carbon::parse($start_date)
                    ->startOfDay()
                    ->format('Y-m-d H:i:s');

                $query->where(HIRA_RISK . '.created_at', '>=', $startDate);
            }

            if (!empty($end_date)) {
                $endDate = Carbon::parse($end_date)
                    ->endOfDay()
                    ->format('Y-m-d H:i:s');

                $query->where(HIRA_RISK . '.created_at', '<=', $endDate);
            }
            $results = $query
                ->select(
                    HIRA_RISK . '.severity',
                    DB::raw('COUNT(*) as total')
                )
                ->groupBy(HIRA_RISK . '.severity')
                ->pluck('total', 'severity')
                ->toArray();

            return [

                [
                    'status' => '1',
                    'count'  => $results[1] ?? 0
                ],
                [
                    'status' => '2',
                    'count'  => $results[2] ?? 0
                ],
                [
                    'status' => '3',
                    'count'  => $results[3] ?? 0
                ],
                [
                    'status' => '4',
                    'count'  => $results[4] ?? 0
                ],
                [
                    'status' => '5',
                    'count'  => $results[5] ?? 0
                ]
            ];
    }


    public function hiraRiskMatrix($company=null,$location=null,$unit=null,$department_id=null,$fk_project_id=null,$start_date=null,$end_date=null)
    {
        $query = self::query()
            ->leftJoin(HIRA_MAIN, HIRA_RISK.'.fk_hirarc_main_id', '=', HIRA_MAIN.'.main_auto_id')
            ->where(HIRA_RISK.'.risk_pro_status', '!=', 0);

        // Filters
        if (!empty($company))        $query->where(HIRA_MAIN.'.fk_company_id', decryptId($company));
        if (!empty($location))       $query->where(HIRA_MAIN.'.fk_location_id', decryptId($location));
        if (!empty($unit))           $query->where(HIRA_MAIN.'.fk_unit_id', decryptId($unit));
        if (!empty($department_id))  $query->where(HIRA_MAIN.'.fk_department_id', decryptId($department_id));
        if (!empty($fk_project_id))  $query->where(HIRA_MAIN.'.fk_project_id', decryptId($fk_project_id));

        if (!empty($start_date)) {
            $startDate = Carbon::parse($start_date)->startOfDay()->format('Y-m-d H:i:s');
            $query->where(HIRA_RISK.'.created_at', '>=', $startDate);
        }

        if (!empty($end_date)) {
            $endDate = Carbon::parse($end_date)->endOfDay()->format('Y-m-d H:i:s');
            $query->where(HIRA_RISK.'.created_at', '<=', $endDate);
        }

        // ✅ Group by likelihood + fk_haz_type_id (severity)
        $rows = $query->select(
                HIRA_RISK.'.likelihood',
                HIRA_RISK.'.fk_haz_type_id',
                DB::raw('COUNT(*) as total')
            )
            ->groupBy(HIRA_RISK.'.likelihood', HIRA_RISK.'.fk_haz_type_id')
            ->get();

            // ✅ Your fixed order (match chart)
            $likelihoodMap = [
                1 => '1',
                2 => '2',
                3 => '3',
                4 => '4',
                5 => '5',
            ];

        // fk_haz_type_id => column headers
        $severityMap = [
            1 => 'Low',
            2 => 'Moderate',
            3 => 'High'
        ];

        // Build matrix with default 0
        $matrix = [];
        foreach ($likelihoodMap as $lKey => $lLabel) {
            foreach ($severityMap as $sKey => $sLabel) {
                $matrix[$lKey][$sKey] = 0;
            }
        }

        // Fill actual counts
        foreach ($rows as $r) {
            $l = (int) $r->likelihood;
            $s = (int) $r->fk_haz_type_id;
            if (isset($matrix[$l][$s])) {
                $matrix[$l][$s] = (int) $r->total;
            }
        }

        // Convert to ApexCharts series format
        $series = [];
        foreach ($likelihoodMap as $lKey => $lLabel) {
            $data = [];
            foreach ($severityMap as $sKey => $sLabel) {
                $data[] = $matrix[$lKey][$sKey];
            }
            $series[] = [
                'name' => $lLabel,
                'data' => $data
            ];
        }

        return [
            'xaxis'  => array_values($severityMap),   // columns
            'series' => $series                       // rows
        ];
    }




    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(HIRA_RISK));
    }
}
