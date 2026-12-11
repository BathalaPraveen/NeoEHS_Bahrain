<?php

namespace App\Models\Admin\Incident\Notification;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Incident_Reviewer_Log extends Model
{
    use HasFactory;

    protected $table = 'incident_reviewer_approval_log';
    protected $primaryKey = 'id';

    protected $fillable = [
        'incident_id',
        'incident_notify_id',
        'incident_type',
        'reviewer_status',
        'reviewer_id',
        'reviewer_role_id',
        'reviewer_remarks',
        'reviewed_at',
        'status',
        'trash',
        'created_by',
        'updated_by',
    ];

    protected $attributes = [
        'status' => 1,
        'trash' => 'NO',
    ];
}
