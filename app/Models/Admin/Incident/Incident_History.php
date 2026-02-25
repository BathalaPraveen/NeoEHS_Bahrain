<?php
namespace App\Models\Admin\Incident;

use Illuminate\Database\Eloquent\Model;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
class Incident_History extends Model
{
    use  HasFactory;
    protected $table = INS_HIS;
    protected $primaryKey = 'incident_notification_details_history_id';
    protected $fillable = [
        'incident_id',
        'incident_investigation_id',
        'incident_notify_id',
        'event_date',
        'event_time',
        'location_id',
        'specific_location_id',
        'specific_location_other',
        'incident_work_related',
        'activity',
        'emp_cont',
        'inc_classification',
        'inc_authority_involved',
        'authority_involved_detail',
        'injured_person',
        'injured_person_cont',
        'asset_details',
        'competency_records',
        'immediate_causes',
        'possible_root_causes',
        'contribute_causal_factor',
        'hazard_risk_identify',
        'accitent_avoidable',
        'invest_proposed_action',
        'investigation_status',
        'reviewed_remark',
        'reviewed_by',
        'reviewed_status',
        'verified_remark',
        'verified_by',
        'verified_status',
        'approved_remark',
        'approved_by',
        'approved_status',
        'prepared_by',
        'changes_place',
        'created_by',
        'updated_by',
        'status',
        'trash',
        'created_at',
        'updated_at'
    ];
    protected $attributes = [
        'status' => '1',
        'trash' => 'NO',
    ];

}
