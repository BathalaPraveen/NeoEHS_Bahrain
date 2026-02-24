<?php
namespace App\Models\Admin\Incident;

use Illuminate\Database\Eloquent\Model;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Log;


class Incident_Invest_Asset extends Model
{
    use  HasFactory;
    protected $table = INS_ASS;
    protected $primaryKey = 'inc_asset_detail_id';
    protected $fillable = [
        'incident_invest_id',
        'description',
        'name_of_operator_driver_master',
        'phone_no',
        'owner_comp_name',
        'plate_no',
        'est_cost_of_damage',
        'created_at',
        'updated_at',
        'asset_detail_status',
        'created_by',
        'updated_by',
        'trash',
    ];
    protected $attributes = [
        'asset_detail_status' => '1',
        'trash' => 'NO',
    ];

    public function getassdetails($id)
    {
        $data = $this->where('asset_detail_status', 1)
                    ->where('incident_invest_id', $id)
                    ->get();
        return $data ;
    }
    public function deleteonerecord($id)
    {
        $update_data = array(
            'trash' => 'YES',
            'asset_detail_status' => '0',
        );
       return $this->where('inc_asset_detail_id', $id)->update($update_data);

    }

}
