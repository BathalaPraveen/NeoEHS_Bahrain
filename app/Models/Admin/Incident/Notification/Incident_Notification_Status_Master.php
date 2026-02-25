<?php
namespace App\Models\Admin\Incident\Notification;

use Illuminate\Database\Eloquent\Model;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Log;


class Incident_Notification_Status_Master extends Model
{
    use  HasFactory;
    protected $table = INS_NOTIF_STA;
    protected $primaryKey = 'inc_notify_status_id';
    protected $fillable = [
        'inc_form_status_name',
        'inc_notify_user_types',
        'status',
        'trash',
        'created_at',
        'updated_at',
    ];
    protected $attributes = [
        'status' => '1',
        'trash' => 'NO',
    ];
}
