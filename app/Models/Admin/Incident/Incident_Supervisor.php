<?php
namespace App\Models\Admin\Incident;

use Illuminate\Database\Eloquent\Model;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Log;


class Incident_Supervisor extends Model
{
    use  HasFactory;
    protected $table = INS_SUP;
    protected $primaryKey = 'incident_sup_id';
    protected $fillable = [
        'inc_invest_id',
        'emp_id',
        'user_ref_id',
        'name',
        'phone',
        'present',
        'created_at',
        'updated_at',
        'sup_status',
        'created_by',
        'updated_by',
        'trash',
    ];

    protected $attributes = [
        'sup_status' => '1',
        'trash' => 'NO',
    ];
    public function getempdetails($id)
    {
        $data = $this->where('sup_status', 1)
                    ->where('inc_invest_id', $id)
                    ->get();
        return $data ;
    }
    public function deleteonerecord($id)
    {
        $update_data = array(
            'trash' => 'YES',
            'sup_status' => '0',
        );
       return $this->where('incident_sup_id', $id)->update($update_data);

    }

}
