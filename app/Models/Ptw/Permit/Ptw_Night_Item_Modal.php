<?php

namespace App\Models\Ptw\Permit;

use App\Scopes\TrashScope;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Ptw_Night_Item_Modal extends Model
{
    use HasFactory;

    protected $table = PTW_NIGHT_ITEMS;

    protected $primaryKey = 'id';

    public $timestamps = true; // created_at & updated_at exist

    protected $fillable = [
        'fk_ptw_id',

        'ptw_pre_reporter_type_id',
        'ptw_pre_reporter_id',
        'ptw_pre_reporter_desg_id',

        'ptw_pre_comp_id',
        'pre_ptw_country_id',
        'pre_ptw_loc_id',
        'pre_ptw_unit_id',
        'pre_ptw_dept_id',
        'ptw_pre_area_id',
        'ptw_pre_project_id',
        'ptw_pre_building_id',

        'ptw_pre_report_datetime',
        'ptw_pre_date',

        'ptw_work_activity',
        'ptw_skilled_workers',
        'ptw_unskilled_workers',
        'ptw_foreman_name',

        'ptw_pre_supervisor_type_id',
        'ptw_pre_supervisor_id',
        'ptw_pre_supervisor_risk_id',
        'ptw_pre_supervisor_desc',
        'ptw_pre_supervisor_date',

        'ptw_pre_assigner_target_date',
        'ptw_pre_assigner_type_id',
        'ptw_pre_assigner_id',
        'ptw_pre_assigner_desc',
        'ptw_pre_assigner_ca_submitted_date',

        'ptw_pre_hsse_es_type_id',
        'ptw_pre_hsse_es_id',
        'ptw_pre_hsse_es_appr_rej_date',
        'ptw_pre_hsse_es_appr_rej_desc',

        'ptw_pre_hsse_type_id',
        'ptw_pre_hsse_id',
        'ptw_pre_hsse_appr_rej_date',
        'ptw_pre_hsse_appr_rej_desc',

        'ptw_pre_final_tar_date_time',
        'cron_sent_date',
        'cron_sent_times',

        'ptw_pre_app_status',
        'item_status',
        'trash',

        'created_by',
        'updated_by',
        'is_closed',
        'closed_date',
    ];




    protected $attributes = [
        'item_status' => '1',
        'trash'       => 'NO',
    ];

    public function store($ptw_id)
    {
        $request = request();
        $user = Auth::user();
        $workDatas     = $request->work;
        foreach ($workDatas as $key => $work) {

            $itemInsertData = [
                'fk_ptw_id' => $ptw_id,

                'ptw_pre_reporter_type_id' => $user->user_type,
                'ptw_pre_reporter_id'      => $request->user_id,
                'ptw_pre_reporter_desg_id' => $request->designation_id,

                'ptw_pre_comp_id'   => decryptId($request->cont_company),
                'pre_ptw_loc_id'    => decryptId($request->cont_location),
                'pre_ptw_unit_id'   => decryptId($request->cont_unit),
                'pre_ptw_dept_id'   => decryptId($request->cont_dept),
                'ptw_pre_project_id' => decryptId($request->project_id),

                'ptw_pre_report_datetime' => date('Y-m-d H:i:s'),
                'ptw_pre_date'            => DBdateformat($request->ptw_date),

                // ✅ FIX HERE
                'ptw_work_activity'    => $work['work_activity'],
                'ptw_skilled_workers'  => $work['skilled_workers'],
                'ptw_unskilled_workers' => $work['unskilled_workers'],
                'ptw_foreman_name'     => $work['foreman_name'],

                'ptw_pre_app_status' => $request->action_type,
                'created_by'         => Auth::id(),
            ];

            $this->create($itemInsertData);
        }

        return true;
    }

    public function updateItems($ptw_id)
    {
        $request = request();
        $user = Auth::user();
        $workDatas = $request->work;

        foreach ($workDatas as $key => $work) {

            $itemData = [
                'fk_ptw_id' => $ptw_id,

                'ptw_pre_reporter_type_id' => $user->user_type,
                'ptw_pre_reporter_id'      => $request->user_id,
                'ptw_pre_reporter_desg_id' => $request->designation_id,

                'ptw_pre_comp_id'   => decryptId($request->cont_company),
                'pre_ptw_loc_id'    => decryptId($request->cont_location),
                'pre_ptw_unit_id'   => decryptId($request->cont_unit),
                'pre_ptw_dept_id'   => decryptId($request->cont_dept),
                'ptw_pre_project_id' => decryptId($request->project_id),

                'ptw_pre_report_datetime' => date('Y-m-d H:i:s'),
                'ptw_pre_date'            => DBdateformat($request->ptw_date),

                'ptw_work_activity'     => $work['work_activity'],
                'ptw_skilled_workers'   => $work['skilled_workers'],
                'ptw_unskilled_workers' => $work['unskilled_workers'],
                'ptw_foreman_name'      => $work['foreman_name'],

                'ptw_pre_app_status' => $request->action_type,
            ];
            if (!empty($work['work_edit_id'])) {
                $itemData['updated_by'] = Auth::id();
                $this->where('id', $work['work_edit_id'])
                    ->update($itemData);
            } else {
                $itemData['created_by'] = Auth::id();
                $this->create($itemData);
            }
        }
        return true;
    }




    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(PTW_NIGHT_ITEMS));
    }
}
