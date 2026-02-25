<?php

namespace App\Models\Admin\Incident;

use Illuminate\Database\Eloquent\Model;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Log;


class Investigation_Emp_Details extends Model
{
    use  HasFactory;
    protected $table = INVIST_EMP_TOE;
    protected $primaryKey = 'id';
    protected $fillable = [
        'inc_id',
        'inc_inv_id',
        'emp_name',
        'emp_id',
        'designation',
        'department',
        'dept_head',
        'remarks',
        'status',
        'trash',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',
    ];
    protected $attributes = [
        'status' => '1',
        'trash' => 'NO',
    ];


    public function getempdetails($id)
    {
        $data = $this ->where('inc_inv_id', $id)
        ->where('status', '1')
        ->get();
        return $data ;
    }
    public function getint_emptoidetailss($id)
    {
        $data = $this->where('status', 1)
        ->where('inc_inv_id', $id)
        ->get();
        return $data ;
    }
}
