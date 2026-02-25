<?php

namespace App\Models\Project_Management;

use Illuminate\Database\Eloquent\Model;
use App\Scopes\TrashScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Project_Status_Model extends Model
{
    use  HasFactory;
    protected $table = PROJECT_STATUS;
    protected $primaryKey = 'status_id';
    protected $fillable = [
        'status_text',
        'created_on',
        'trash',
        'status',
        'updated_on',
    ];

    protected $attributes = [
        'status' => '1',
        'trash' => 'NO',
    ];


    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(PROJECT_STATUS));
    }
}
