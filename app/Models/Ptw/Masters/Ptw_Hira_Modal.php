<?php

namespace App\Models\Ptw\Masters;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Exception;

class Ptw_Hira_Modal extends Model
{
    use HasFactory;
    protected $table = PTW_HIRA;
    protected $fillable = [
        'id',
        'permit',
        'hira',
        'ptw_reporter_id',
        'ptw_reporter_type_id',
        'ptw_reporter_desg_id',
        'ptw_reporter_proj_id',
        'ptw_report_datetime',
        'desc',
        'hira_image',
        'approver_id',
        'approver_role_id',
        'approver_des_id',
        'approve_desc',
        'approve_date',
        'approve_status',
        'hira_status',
        'trash',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at'
    ];

    protected $attributes = [
        'hira_status' => '1',
        'trash' => 'NO'
    ];


    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(PTW_HIRA));
    }
}
