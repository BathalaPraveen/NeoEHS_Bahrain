<?php

namespace App\Models\Audit;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Audit_Atar_Status extends Model
{
    use  HasFactory;
    protected $table = AUD_ATAR_STAUS;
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
