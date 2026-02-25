<?php

namespace App\Models\Admin\Observation;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StatusMain extends Model
{
    use  HasFactory;
    protected $table = OBS_MAN_STUS;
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
