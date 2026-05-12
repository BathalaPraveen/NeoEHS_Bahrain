<?php

namespace App\Models\Audit;

use Carbon\Carbon;
use App\Scopes\TrashScope;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Audit_CA_Model extends Model
{
    use  HasFactory;
    protected $table = AUD_CA;
    protected $primaryKey = 'nc_id';
    protected $fillable = [
        'ca_reference_no',
        'audit_plan_id',
        'audit_plan_loc_id',
        'nc_type',
        'nc_image',
        'nc_description',
        'action_by',
        'dept_id',
        'sub_dept_id',
        'target_date',
        'nc_comment',
        'nc_root_cause',
        'nc_completed_date',
        'nc_image_upload',
        'nc_rejected_comment',
        'nc_ca_root_cause',
        'nc_ca_desc',
        'nc_form_status',
        'nc_draft_status',
        'send_atar',
        'nc_status',
        'nc_final_appr_description',
        'nc_approved_by',
        'audit_ca_approved_role_by',
        'nc_created_by',
        'nc_created_role_by',
        'cron_sent_data',
        'auditplan_status',
        'audit_app_status',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',
        'trash',
    ];
    protected $attributes = [
        'auditplan_status' => '1',
        'trash' => 'NO',
    ];


    public function list()
    {
        $request = request();
        // dd( $request);
        $user = Auth::user();
        $user_type = $user->role;
        $user_clid = $user->company_id;
        $search = '';
        $userid = $user->id;
        $AuditPermission = AUDITPERM;
        $query = $this->select(
            AUD_CA . '.*',
            DB::raw("CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
            DB::raw("CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END AS unit_name"),
            DB::raw("CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END AS location_name"),

        );
        $query->addSelect([
            AUD_CA . '.audit_plan_id',
            AUD_MAIN_FLOW . '.audit_auto_id',
            AUD_MAIN_FLOW . '.audit_loc_id',
            AUD_MAIN_FLOW . '.audit_spec_loc_id',
            AUD_MAIN_FLOW . '.audit_id',


        ]);
        $query->where(AUD_CA . '.auditplan_status', '!=', 0);
        $query = $query->leftJoin(AUD_MAIN_FLOW, AUD_CA . '.audit_plan_id', '=', AUD_MAIN_FLOW . '.audit_auto_id');
        $query = $query->leftJoin(COMP, AUD_MAIN_FLOW . '.audit_com_id', '=', COMP . '.id');
        $query = $query->leftJoin(UNT, AUD_MAIN_FLOW . '.audit_loc_id', '=', UNT . '.id');
        $query = $query->leftJoin(LOC, AUD_MAIN_FLOW . '.audit_spec_loc_id', '=', LOC . '.id');



        // Permission-based filters

        if (in_array($user_type, $AuditPermission['view_supadmin'])) {
            $query->where(AUD_CA . '.auditplan_status', '1');
        } elseif (in_array($user_type, $AuditPermission['view_ad'])) {
            $query->where(AUD_CA . '.auditplan_status', '1');
            $query->where(AUD_MAIN_FLOW . '.audit_com_id', $user_clid);
        } elseif (in_array($user_type, $AuditPermission['approve'])) {
            $query->where(AUD_CA . '.auditplan_status', '1');
        } else {
            $query->where(AUD_CA . '.auditplan_status', '1')
                ->where(AUD_CA . '.action_by', $userid);
        }

        // Search
        if ($request->search['value'] != null || $request->search['value'] != '') {
            $search = $request->search['value'];
            $query->where(function ($query) use ($search) {
                $query->orWhere(AUD_MAIN_FLOW . '.audit_id', 'LIKE', '%' . $search . '%')
                    ->orWhere(AUD_CA . '.ca_reference_no', 'LIKE', '%' . $search . '%')
                    ->orWhere(COMP . '.company_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(UNT . '.unit_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(LOC . '.location_name', 'LIKE', '%' . $search . '%');
                    if (strtolower($search) == 'critical') {
                        $query->orWhere(AUD_CA . '.nc_type', 0);
                    } elseif (strtolower($search) == 'major') {
                        $query->orWhere(AUD_CA . '.nc_type', 1);
                    } elseif (strtolower($search) == 'minor') {
                        $query->orWhere(AUD_CA . '.nc_type', 2);
                    }
            });
        }

        // Filters
        if ($request->has('cont_company') && $request->cont_company) {
            $query->where(AUD_MAIN_FLOW . '.audit_com_id', decryptId($request->cont_company));
        }
        if ($request->has('cont_unit') && $request->cont_unit) {
            $query->where(AUD_MAIN_FLOW . '.audit_loc_id', decryptId($request->cont_unit));
        }
        if ($request->has('cont_location') && $request->cont_location) {
            $query->where(AUD_MAIN_FLOW . '.audit_spec_loc_id', decryptId($request->cont_location));
        }
        if ($request->has('conformity_type') && $request->conformity_type || $request->conformity_type == '0') {
            $query->where(AUD_CA . '.nc_type', $request->conformity_type);
        }
        if ($request->has('atar_status') && ($request->atar_status)) {
            $query->where(AUD_CA . '.audit_app_status', decryptId($request->atar_status));
        }
        if ($request->has('start_date') && !empty($request->start_date)) {
            $startDate = Carbon::parse($request->start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(AUD_CA . '.created_at', '>=', $startDate);
        }

        if ($request->has('end_date') && !empty($request->end_date)) {
            $endDate = Carbon::parse($request->end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(AUD_CA . '.created_at', '<=', $endDate);
        }


         //dashboard filters
        if ($request->has('dashboard_comp') && $request->dashboard_comp) {
            $query = $query->where(AUD_MAIN_FLOW .'.audit_com_id', decryptId($request->dashboard_comp));
        }
        if ($request->has('dashboard_unit') && $request->dashboard_unit) {
            $query = $query->where(AUD_MAIN_FLOW .'.audit_loc_id', decryptId($request->dashboard_unit));
        }
        if ($request->has('dashboard_loc') && $request->dashboard_loc) {
            $query = $query->where(AUD_MAIN_FLOW .'.audit_spec_loc_id', decryptId($request->dashboard_loc));
        }
        if ($request->has('dashboard_status') && $request->dashboard_status) {
            $query = $query->where(AUD_CA .'.audit_app_status', $request->dashboard_status);
        }

        if ($request->has('dashboard_month') && $request->dashboard_month) {

            $query->whereMonth(
                AUD_CA . '.created_at',
                (int)$request->dashboard_month
            );
        }
        if ($request->has('dashboard_start_date') && !empty($request->dashboard_start_date)) {
            $startDate = Carbon::parse( $request->dashboard_start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(AUD_CA . '.created_at', '>=', $startDate);
        }

        if ($request->has('dashboard_end_date') && !empty($request->dashboard_end_date)) {
            $endDate = Carbon::parse( $request->dashboard_end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(AUD_CA . '.created_at', '<=', $endDate);
        }
        $org_total_counts = $query->count();

        $query->orderBy(AUD_CA . '.nc_id', 'DESC');
        if ($request->length != -1) {
            $query->offset($request->start)->limit($request->length);
        }
        $data = $query->get();
        foreach ($data as $row) {
            $row->status_text = getAuditAtarStatus($row->audit_app_status);
        }
        // dd($data);
        return [
            'data' => $data,
            'total_records' => $org_total_counts,
            'filter_records' => $org_total_counts,
        ];
    }
    public function exportdata()
    {
        $request = request();
        $user = Auth::user();
        $user_type = $user->role;
        $user_clid = $user->company_id;
        $search = '';
        $userid = $user->id;
        $AuditPermission = AUDITPERM;
        // dd($request);
        $query = $this->select(
            AUD_CA . '.*',
            DB::raw("CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
            DB::raw("CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END AS unit_name"),
            DB::raw("CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END AS location_name"),

        );

        $query->addSelect([
            AUD_CA . '.audit_plan_id',
            AUD_MAIN_FLOW . '.audit_auto_id',
            AUD_MAIN_FLOW . '.audit_loc_id',
            AUD_MAIN_FLOW . '.audit_spec_loc_id',
            AUD_MAIN_FLOW . '.audit_id',


        ]);
        $query->where(AUD_CA . '.auditplan_status', '!=', 0);
        $query = $query->leftJoin(AUD_MAIN_FLOW, AUD_CA . '.audit_plan_id', '=', AUD_MAIN_FLOW . '.audit_auto_id');
        $query = $query->leftJoin(COMP, AUD_MAIN_FLOW . '.audit_com_id', '=', COMP . '.id');
        $query = $query->leftJoin(UNT, AUD_MAIN_FLOW . '.audit_loc_id', '=', UNT . '.id');
        $query = $query->leftJoin(LOC, AUD_MAIN_FLOW . '.audit_spec_loc_id', '=', LOC . '.id');

        if (in_array($user_type, $AuditPermission['view_supadmin'])) {
            $query->where(AUD_CA . '.auditplan_status', '1');
        } elseif (in_array($user_type, $AuditPermission['view_ad'])) {
            $query->where(AUD_CA . '.auditplan_status', '1');
             $query->where(AUD_MAIN_FLOW . '.audit_com_id', $user_clid);
        } elseif (in_array($user_type, $AuditPermission['approve'])) {
            $query->where(AUD_CA . '.auditplan_status', '1');
           
        } else {
            $query->where(AUD_CA . '.auditplan_status', '1')
                ->where(AUD_CA . '.action_by', $userid);
        }
        if (!empty($request->search)) {
            $search = $request->search;
            $query->where(function ($query) use ($search) {
                $query->orWhere(AUD_MAIN_FLOW . '.audit_id', 'LIKE', '%' . $search . '%')
                    ->orWhere(AUD_CA . '.ca_reference_no', 'LIKE', '%' . $search . '%')
                    ->orWhere(COMP . '.company_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(UNT . '.unit_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(LOC . '.location_name', 'LIKE', '%' . $search . '%');
                    if (strtolower($search) == 'critical') {
                        $query->orWhere(AUD_CA . '.nc_type', 0);
                    } elseif (strtolower($search) == 'major') {
                        $query->orWhere(AUD_CA . '.nc_type', 1);
                    } elseif (strtolower($search) == 'minor') {
                        $query->orWhere(AUD_CA . '.nc_type', 2);
                    }
            });
        }
        if ($request->has('cont_company') && $request->cont_company) {
            $query->where(AUD_MAIN_FLOW . '.audit_com_id', decryptId($request->cont_company));
        }
        if ($request->has('cont_unit') && $request->cont_unit) {
            $query->where(AUD_MAIN_FLOW . '.audit_loc_id', decryptId($request->cont_unit));
        }
        if ($request->has('cont_location') && $request->cont_location) {
            $query->where(AUD_MAIN_FLOW . '.audit_spec_loc_id', decryptId($request->cont_location));
        }
        if ($request->has('audit_type') && $request->conformity_type) {
            $query->where(AUD_MAIN_FLOW . '.audit_type', decryptId($request->conformity_type));
        }
        if ($request->has('atar_status') && ($request->atar_status || $request->atar_status == '0')) {
            $query->where(AUD_CA . '.audit_app_status', decryptId($request->atar_status));
        }
        if ($request->has('start_date') && !empty($request->start_date)) {
            $startDate = Carbon::parse($request->start_date)->startOfDay()->format('Y-m-d H:i:s');
            $query->where(AUD_CA . '.created_at', '>=', $startDate);
        }
        if ($request->has('end_date') && !empty($request->end_date)) {
            $endDate = Carbon::parse($request->end_date)->endOfDay()->format('Y-m-d H:i:s');
            $query->where(AUD_CA . '.created_at', '<=', $endDate);
        }

          //dashboard filters
        if ($request->has('dashboard_comp') && $request->dashboard_comp) {
            $query = $query->where(AUD_MAIN_FLOW .'.audit_com_id', decryptId($request->dashboard_comp));
        }
        if ($request->has('dashboard_unit') && $request->dashboard_unit) {
            $query = $query->where(AUD_MAIN_FLOW .'.audit_loc_id', decryptId($request->dashboard_unit));
        }
        if ($request->has('dashboard_loc') && $request->dashboard_loc) {
            $query = $query->where(AUD_MAIN_FLOW .'.audit_spec_loc_id', decryptId($request->dashboard_loc));
        }
        if ($request->has('dashboard_status') && $request->dashboard_status) {
            $query = $query->where(AUD_CA .'.audit_app_status', $request->dashboard_status);
        }

        if ($request->has('dashboard_month') && $request->dashboard_month) {

            $query->whereMonth(
                AUD_CA . '.created_at',
                (int)$request->dashboard_month
            );
        }
        if ($request->has('dashboard_start_date') && !empty($request->dashboard_start_date)) {
            $startDate = Carbon::parse( $request->dashboard_start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(AUD_CA . '.created_at', '>=', $startDate);
        }

        if ($request->has('dashboard_end_date') && !empty($request->dashboard_end_date)) {
            $endDate = Carbon::parse( $request->dashboard_end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(AUD_CA . '.created_at', '<=', $endDate);
        }
        $query->orderBy(AUD_CA . '.nc_id', 'DESC');
        return $query->get();
    }


    public function corrective_preventive($request)
    {
        $capa = $request->input('corrective_preventive', []);
        $auditPlanId = $request->input('auditfkid');
        $auditPlanLocId = $request->input('audit_plan_auto_id');
        $audReport = $request->input('action_type');
        $req_ca = $request->input('checkaccOptin', '2');
        $files = $request->file('corrective_preventive');
        $upload_data = [];
        $destinationPath = storage_path('app/public/audit/capa');
        if (!File::exists($destinationPath)) {
            File::makeDirectory($destinationPath, 0777, true);
        }

        if ($request->file('corrective_preventive')) {
            foreach ($files as $index => $group) {
                if (isset($group['image'])) {
                    $file = $group['image'];
                    $fileName = Str::uuid()->toString() . '.' . $file->getClientOriginalExtension();
                    $file->move($destinationPath, $fileName);
                    $upload_data[$index] = 'storage/audit/capa/' . $fileName;
                } else {
                    $upload_data[$index] = '';
                }
            }
        }

        $ca_ids = [];
        if (!empty($capa)) {
            foreach ($capa as $index => $cval) {
                if (!empty($cval['desc']) && !empty($cval['action_by'])) {
                    $uniqueRefId = 'CA-' . strtoupper(uniqid());

                    $data = [
                        'ca_reference_no'     => $uniqueRefId,
                        'audit_plan_id'       => $auditPlanId, //maintable
                        'audit_plan_loc_id'   => $auditPlanLocId, //reporttable
                        'nc_image' => $upload_data[$index] ?? null,
                        'nc_type'             => $cval['non_con'] ?? '',
                        'nc_description'      => $cval['desc'],
                        'action_by'           => decryptId($cval['action_by']),
                        'send_atar'           => $cval['send_atar'] ?? '',
                        'target_date'         => DBdateformat($cval['target_date'])??'',
                        'nc_draft_status'     => $audReport,
                        'nc_created_by'       => Auth::id(),
                        'nc_created_role_by'  => Auth::user()->role,
                        'nc_status'           => $req_ca == '2' ? "0" : "1",
                        'created_by'       => Auth::id(),
                    ];
                    $created = $this->create($data);
                    $ca_ids[$index] = $created->nc_id;
                }
            }
        }
        return $ca_ids;
    }

    public function corrective_preventive_update($request)
    {
        $capa = $request->input('corrective_preventive', []);
        $auditPlanId = $request->input('auditfkid');
        $auditPlanLocId = $request->input('audit_plan_auto_id');
        $audReport = $request->input('action_type');
        $req_ca = $request->input('checkaccOptin', '2');
        $files = $request->file('corrective_preventive');
        $upload_data = [];
        $destinationPath = storage_path('app/public/audit/capa');
        if (!File::exists($destinationPath)) {
            File::makeDirectory($destinationPath, 0777, true);
        }
        if ($request->file('corrective_preventive')) {
            foreach ($files as $index => $group) {
                if (isset($group['image'])) {
                    $file = $group['image'];
                    $fileName = Str::uuid()->toString() . '.' . $file->getClientOriginalExtension();
                    $file->move($destinationPath, $fileName);
                    $upload_data[$index] = 'storage/audit/capa/' . $fileName;
                } else {
                    $upload_data[$index] = '';
                }
            }
        }
        $nc_ids = [];
        if (!empty($capa)) {
            foreach ($capa as $index => $cval) {
                if (!empty($cval['desc']) && !empty($cval['action_by'])) {
                    $nc_id = $cval['nc_id'] ?? null;

                    $data = [
                        'audit_plan_id'       => $auditPlanId,
                        'audit_plan_loc_id'   => $auditPlanLocId,
                        'nc_image'            => $upload_data[$index] ?? null,
                        'nc_type'             => $cval['non_con'] ?? '',
                        'nc_description'      => $cval['desc'],
                        'action_by'           => decryptId($cval['action_by']),
                        'send_atar'           => $cval['send_atar'] ?? '',
                        'target_date'         => DBdateformat($cval['target_date']),
                        'nc_draft_status'     => $audReport,
                        'nc_created_by'       => Auth::id(),
                        'nc_created_role_by'  => Auth::user()->role,
                        'nc_status'           => $req_ca == '2' ? "0" : "1",
                        'updated_by'       => Auth::id(),
                    ];
                    if ($nc_id) {
                        $filteredData = array_filter($data, function ($value) {
                            return !is_null($value);
                        });
                        $this->where('nc_id', $nc_id)->update($filteredData);
                        $nc_ids[$index] = $nc_id;
                    } else {
                        $data['ca_reference_no'] = 'CA-' . strtoupper(uniqid());
                        $created = $this->create($data);
                        $nc_ids[$index] = $created->nc_id; // 👈 capture new id
                    }
                }
            }
        }
        return $nc_ids;
    }

    public function getdata($audit_plan_auto_id)
    {
        $data = $this->where([
            ['auditplan_status', '=', 1],
            ['audit_plan_loc_id', '=', $audit_plan_auto_id],
        ])
            ->orderBy('nc_id', 'asc')
            ->get();

        return $data;
    }
    public function deleteonerecord($id)
    {
        $update_data = array(
            'trash' => 'YES',
            'auditplan_status' => '0',
        );
        return $this->where('nc_id', $id)->update($update_data);
    }



    public function actstatusupdate()
    {
        $request = request();
        $id = $request->ca_id;
        $status_log = [
            "audit_app_status" => '2',
            'nc_ca_desc' => $request->assigner_desc,
            'updated_by' => Auth::id()
        ];
        return $this->where('nc_id', $id)->update($status_log);
    }


    public function getplanautodata($id)
    {
        $auditope = $this->where([
            ['audit_plan_loc_id', '=', $id],
        ])->first();
        return $auditope;
    }


    public function plantheadappr_rejstatus($id)
    {
        $request = request();
        $id = $request->ca_id;
        if ($request->approve == "Approve") {
            $approval_log = [
                "audit_app_status" => '3',
                'audit_ca_approved_role_by' =>  $request->role_id,
                'nc_final_appr_description' => $request->atar_plant_hd_approve_res,
                'audit_ca_appr_rej_date' => DBdatetimeformat($request->datetime),
                'updated_by' => Auth::id()
            ];
        } elseif ($request->reject == "Reject") {
            $approval_log = [
                "audit_app_status" => '4',
                'audit_ca_approved_role_by' =>  $request->role_id,
                'nc_final_appr_description' => $request->atar_plant_hd_approve_res,
                'audit_ca_appr_rej_date' => DBdatetimeformat($request->datetime),
                'updated_by' => Auth::id()
            ];
        }
        return $this->where('nc_id', $id)->update($approval_log);
    }
    public function overdue_update($request)
    {
        $data = [
            'nc_type'             => $request->non_con,
            'nc_description'      => $request->desc,
            'action_by'           => decryptId($request->action_by),
            'target_date'         => DBdateformat($request->target_date),
            'audit_app_status'    => '1',
            'updated_by'       => Auth::id(),
        ];
        $this->where('nc_id', $request->nc_id)->update($data);
        return true;
    }

    public function cronststus($taskDetails)
    {
        $currentDate = todayDbdate();
        $caid = $taskDetails['nc_id'];
        $status_log = [
            "audit_app_status" => '5',
            'cron_sent_data' => $currentDate,
            'updated_by' => Auth::id()
        ];
        return $this->where('nc_id', $caid)->update($status_log);
    }
    public function getatarmonthwise($company = null, $location = null, $unit = null, $start_date = null, $end_date = null)
    {

        $query = self::query()
            ->leftJoin(
                AUD_MAIN_FLOW,
                AUD_CA . '.audit_plan_id',
                '=',
                AUD_MAIN_FLOW . '.audit_auto_id'
            )
            ->where(AUD_CA . '.auditplan_status', '!=', 0);

        if (!empty($company)) {
            $query->where(AUD_MAIN_FLOW . '.audit_com_id', decryptId($company));
        }

        if (!empty($location)) {
            $query->where(AUD_MAIN_FLOW . '.audit_spec_loc_id', decryptId($location));
        }

        if (!empty($unit)) {
            $query->where(AUD_MAIN_FLOW . '.audit_loc_id', decryptId($unit));
        }

        if (!empty($start_date)) {
            $startDate = Carbon::parse($start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(AUD_CA . '.created_at', '>=', $startDate);
        }

        if (!empty($end_date)) {
            $endDate = Carbon::parse($end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(AUD_CA . '.created_at', '<=', $endDate);
        }

        return $query->select(
            DB::raw('MONTH(' . AUD_CA . '.created_at) as month'),
            DB::raw('COUNT(' . AUD_CA . '.nc_id) as count')
        )
            ->groupBy(DB::raw('MONTH(' . AUD_CA . '.created_at)'))
            ->orderBy(DB::raw('MONTH(' . AUD_CA . '.created_at)'))
            ->get();
    }
public function getAtarStatusCount(
    $company = null,
    $location = null,
    $unit = null,
    $start_date = null,
    $end_date = null
) {

    $query = self::query()
        ->leftJoin(
            AUD_MAIN_FLOW,
            AUD_CA . '.audit_plan_id',
            '=',
            AUD_MAIN_FLOW . '.audit_auto_id'
        )
        ->where(AUD_CA . '.auditplan_status', '!=', 0);

    // Company filter
    if (!empty($company)) {
        $query->where(AUD_MAIN_FLOW . '.audit_com_id', decryptId($company));
    }

    // Location filter
    if (!empty($location)) {
        $query->where(AUD_MAIN_FLOW . '.audit_spec_loc_id', decryptId($location));
    }

    // Unit filter
    if (!empty($unit)) {
        $query->where(AUD_MAIN_FLOW . '.audit_loc_id', decryptId($unit));
    }

    // Start Date
    if (!empty($start_date)) {
        $startDate = Carbon::parse($start_date)
            ->startOfDay()
            ->format('Y-m-d H:i:s');

        $query->where(AUD_CA . '.created_at', '>=', $startDate);
    }

    // End Date
    if (!empty($end_date)) {
        $endDate = Carbon::parse($end_date)
            ->endOfDay()
            ->format('Y-m-d H:i:s');

        $query->where(AUD_CA . '.created_at', '<=', $endDate);
    }

    $results = $query
        ->select(
            AUD_CA . '.audit_app_status',
            DB::raw('COUNT(*) as total')
        )
        ->groupBy(AUD_CA . '.audit_app_status')
        ->pluck('total', 'audit_app_status')
        ->toArray();

    return [
        [
            'status' => 'CA Pending',
            'count'  => $results[1] ?? 0
        ],
        [
            'status' => 'Waiting For Approval',
            'count'  => $results[2] ?? 0
        ],
        [
            'status' => 'CA Closed',
            'count'  => $results[3] ?? 0
        ],
        [
            'status' => 'CA Rejected',
            'count'  => $results[4] ?? 0
        ],
        [
            'status' => 'Overdue',
            'count'  => $results[5] ?? 0
        ]
    ];
}
public static function getAuditAtarCardStatus($company_id = null, $location_id = null, $unit_id = null, $department_id = null,$start_date=null,$end_date=null)
    {

        $query = self::query()
        ->leftJoin(
            AUD_MAIN_FLOW,
            AUD_CA . '.audit_plan_id',
            '=',
            AUD_MAIN_FLOW . '.audit_auto_id'
        )
        ->where(AUD_CA . '.auditplan_status', '!=', 0);

        if (!empty($company_id)) {
            $query->where(AUD_MAIN_FLOW . '.audit_com_id', decryptId($company_id));
        }

        if (!empty($location_id)) {
            $query->where(AUD_MAIN_FLOW . '.audit_spec_loc_id', decryptId($location_id));
        }

        if (!empty($unit_id)) {
            $query->where(AUD_MAIN_FLOW . '.audit_loc_id', decryptId($unit_id));
        }
        if (!empty($start_date)) {
            $startDate = Carbon::parse($start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(AUD_CA . '.created_at', '>=', $startDate);
        }

        if (!empty($end_date)) {
            $endDate = Carbon::parse($end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(AUD_CA . '.created_at', '<=', $endDate);
        }

    $baseQuery = (clone $query)
        ->where(AUD_CA . '.auditplan_status', 1);

    $AuditAtarTotal = (clone $baseQuery)->count();
    $closingCount = (clone $baseQuery)
        ->where(AUD_CA . '.audit_app_status', 3)
        ->count();
    $closingPercentage = $AuditAtarTotal > 0
        ? round(($closingCount / $AuditAtarTotal) * 100, 2)
        : 0;
    return [
        'auditatar_total' => $AuditAtarTotal,
        'auditatar_closing_count' => $closingCount,
        'auditatar_closing_percentage' => $closingPercentage
    ];

    }

    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(AUD_CA));
    }
}
