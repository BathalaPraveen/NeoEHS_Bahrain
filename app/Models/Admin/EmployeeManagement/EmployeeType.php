<?php

namespace App\Models\Admin\EmployeeManagement;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EmployeeType extends Model
{
    use  HasFactory;
    protected $table = EMP_TYP;
    protected $primaryKey = 'id';
    protected $fillable = [
        'employee_type',
        'status',
        'trash',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at'
    ];
    protected $attributes = [
        'status' => 1,
        'trash' => 'NO',
    ];
}
