<?php

namespace App\Models\Admin\Incident\Atar;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Atar_Incident_Status extends Model
{
    use  HasFactory;
    protected $table = ATAR_STAT;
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
