<?php

namespace App\Models\Project_Management;

use Illuminate\Database\Eloquent\Model;
use App\Scopes\TrashScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Task_Status_Model extends Model
{
    use  HasFactory;
    protected $table = TASK_STUS;
    protected $primaryKey = 'status_id';
    protected $fillable = [
        'status_text',
        'created_at',
        'updated_at',
    ];

    protected $attributes = [
        'status' => '1',
        'trash' => 'NO',
    ];


    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(TASK_STUS));
    }
}
