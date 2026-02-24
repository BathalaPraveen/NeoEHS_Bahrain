<?php

namespace App\Models\Document_management;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AssignStatus extends Model
{
    use  HasFactory;
    protected $table = DOC_ASS_STUS;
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
