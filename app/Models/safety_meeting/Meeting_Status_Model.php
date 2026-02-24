<?php

namespace App\Models\safety_meeting;

use App\Models\Employee\Employee;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;


use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Log;

class Meeting_Status_Model extends Model
{
    use  HasFactory;
    protected $table = TRA_STAS;
    protected $primaryKey = 'status_id';
    protected $fillable = [
        'status_text',
        'flag',
        'created_at',
        'updated_at',
    ];

    protected $attributes = [
        'status' => '1',
        'trash' => 'NO',
    ];


    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(TRA_STAS));
    }
}
