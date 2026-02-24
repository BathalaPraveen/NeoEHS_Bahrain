<?php

namespace App\Models\Machinery_Management;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ScheduleStatus extends Model
{
    use  HasFactory;
    protected $table = MACH_SCHE_STS;
    protected $primaryKey = 'status_id';
    protected $fillable = [
        'status_text',
        'created_at',
        'updated_at',
        'status',
        'trash',
    ];
    protected $attributes = [
        'status' => '1',
        'trash' => 'NO',
    ];

}
