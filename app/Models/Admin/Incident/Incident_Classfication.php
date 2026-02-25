<?php

namespace App\Models\Admin\Incident;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Incident_Classfication extends Model
{
    use  HasFactory;
    protected $table = INS_CLS;
    protected $primaryKey = 'classfication_mst_id';
    protected $fillable = [
        'classfication_name',
        'classfication_status',
        'trash',
        'created_on',
        'updated_on',
    ];
    protected $attributes = [
        'classfication_status' => '1',
        'trash' => 'NO',
    ];

}
