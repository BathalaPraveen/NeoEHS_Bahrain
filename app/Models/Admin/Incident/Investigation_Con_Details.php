<?php

namespace App\Models\Admin\Incident;

use Illuminate\Database\Eloquent\Model;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Log;


class Investigation_Con_Details extends Model
{
    use  HasFactory;
    protected $table = INVIST_CON_TOE;
    protected $primaryKey = 'id';
    protected $fillable = [
        'inc_id',
        'inc_inv_id',
        'con_name',
        'phone_number',
        'contract_designation',
        'remarks',
        'status',
        'trash',
        'created_by',
        'updated_by',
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
    public function getint_condetailss($id)
    {
        $data = $this->where('status', 1)
        ->where('inc_inv_id', $id)
        ->get();
        return $data ;
    }

}
