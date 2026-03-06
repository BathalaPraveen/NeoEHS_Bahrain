<?php

namespace App\Models\Ptw\Permit;

use App\Scopes\TrashScope;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Ptw_Lifting_Item_Modal extends Model
{
    use HasFactory;

    protected $table = PTW_LIFTING_ITEMS;

    protected $primaryKey = 'id';

    public $timestamps = true; // created_at & updated_at exist

    protected $fillable = [
        'fk_ptw_id',
        'fk_precaution_id',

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
        'ptw_pre_remarks',
        'ptw_pre_status',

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
        'is_closed'   => 0,
    ];

    public function store($ptw_id)
    {
        $request = request();
        $user = Auth::user();
        $precautionIds     = $request->item['precaution_id'] ?? [];
        $precautionStatus  = $request->item['precaution_status'] ?? [];
        $remarks           = $request->item['remarks'] ?? [];

        $itemIdsByPrecaution = [];
        
        foreach ($precautionIds as $key => $precautionId) {

            $status = $precautionStatus[$key] ?? null;
            $remark  = trim($remarks[$key] ?? '');

            if ($status == '2' || $status == '3' || !empty($remark)) {

                $itemInsertData = [
                    'fk_ptw_id' => $ptw_id,
                    'fk_precaution_id' => $precautionId,

                    'ptw_pre_reporter_type_id' => $user->user_type,
                    'ptw_pre_reporter_id'      => $request->user_id,
                    'ptw_pre_reporter_desg_id' => $request->designation_id,

                    'ptw_pre_comp_id'   => decryptId($request->cont_company),
                    'pre_ptw_loc_id'    => decryptId($request->cont_location),
                    'pre_ptw_unit_id'   => decryptId($request->cont_unit),
                    'pre_ptw_dept_id'   => decryptId($request->cont_dept),
                    'ptw_pre_project_id'=> decryptId($request->project_id),

                    'ptw_pre_report_datetime' => date('Y-m-d H:i:s'),
                    'ptw_pre_date'            => DBdateformat($request->ptw_date),
                    'ptw_pre_remarks'         => $remark ?: '',
                    'ptw_pre_status'          => $status,
                    'ptw_pre_app_status'      => $request->action_type,
                    'created_by'            => Auth::id(),
                ];
                $insertedItem = $this->create($itemInsertData);
                $itemIdsByPrecaution[$precautionId] = $insertedItem->id;
            }else{
                $itemIdsByPrecaution = [];
            }
        }
        return $itemIdsByPrecaution;
    }

    public function updateItems(int $ptw_id)
    {
        $request = request();
        $user = Auth::user();

        $precautionIds    = $request->item['precaution_id'] ?? [];
        $statuses         = $request->item['precaution_status'] ?? [];
        $remarks          = $request->item['remarks'] ?? [];

        $itemIdsByPrecaution = [];

        foreach ($precautionIds as $key => $precautionId) {

            $status = $statuses[$key] ?? null;
            $remark = trim($remarks[$key] ?? '');

            if ($status == '2' || $status == '3' || !empty($remark)) {

                $item = $this->where([
                    'fk_ptw_id' => $ptw_id,
                    'fk_precaution_id' => $precautionId
                ])->first();

                $data = [
                    'ptw_pre_status'   => $status,
                    'ptw_pre_remarks'  => $remark,
                    'ptw_pre_app_status' => $request->action_type,
                    'updated_by' => Auth::id(),
                ];

                if ($item) {
                    $item->update($data);
                    $itemIdsByPrecaution[$precautionId] = $item->id;
                } else {
                    $data += [
                        'fk_ptw_id' => $ptw_id,
                        'fk_precaution_id' => $precautionId,
                        'ptw_pre_reporter_id' => $request->user_id,
                        'ptw_pre_reporter_desg_id' => $request->designation_id,
                        'created_by' => Auth::id(),
                    ];
                    $newItem = $this->create($data);
                    $itemIdsByPrecaution[$precautionId] = $newItem->id;
                }
            }else{
                $itemIdsByPrecaution = [];
            }
        }

        return $itemIdsByPrecaution;
    }



    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(PTW_LIFTING_ITEMS));
    }
}
