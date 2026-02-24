<?php

namespace App\Models\Ptw\Permit;

use App\Scopes\TrashScope;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Ptw_Excavation_App_Log extends Model
{
    use HasFactory;

    protected $table = PTW_EXCAVATION_APP;

    protected $primaryKey = 'ptw_app_auto_id';

    public $timestamps = true; // created_at & updated_at exist

    protected $fillable = [
        'fk_ptw_app_id',
        'approval_type_id',

        'approver_login_id',
        'approver_role_id',
        'approver_des_id',
        'approver_report_dt',

        'assigner_desc',
        'assigned_target_date',

        'fk_assigner_login_id',
        'fk_assigner_role_id',
        'fk_assigner_des_id',
        'fk_assigner_datetime',

        'fk_approver_app_desc',
        'fk_approver_rej_desc',

        'ptw_app_main_status',
        'trash',

        'created_by',
        'updated_by',
    ];





    protected $attributes = [
        'ptw_app_main_status' => '1',
        'trash'       => 'NO',
    ];


    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(PTW_EXCAVATION_APP));
    }
}
