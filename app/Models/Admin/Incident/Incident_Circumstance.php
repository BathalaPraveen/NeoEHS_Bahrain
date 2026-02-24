<?php
namespace App\Models\Admin\Incident;

use Illuminate\Database\Eloquent\Model;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Log;


class Incident_Circumstance extends Model
{
    use  HasFactory;
    protected $table = INS_CIR;
    protected $primaryKey = 'inc_circumstance_info';
    protected $fillable = [
        'inc_invest_id',
        'circumstance_desc',
        'circumstance_desc_two',
        'circumstance_desc_three',
        'circumstance_desc_four',
        'circumstance_desc_five',
        'count_column',
        'circumstance_status',
        'created_by',
        'updated_by',
        'trash',
        'created_at',
        'updated_at',
    ];
    protected $attributes = [
        'circumstance_status' => '1',
        'trash' => 'NO',
    ];

    public function CreateandUpdate($saveData,$actionPlanId)
    {
        if (!empty($actionPlanId)) {
            $this->where('action_plan_id', $actionPlanId)->update($saveData);
        } else {
            $this->create($saveData);
        }
    }
    public function getcirdetails($id)
    {
        $data = $this->where('circumstance_status', 1)
                    ->where('inc_invest_id', $id)
                    ->get();
        return $data ;
    }
    public function deleteonerecord($id)
    {
        $update_data = array(
            'trash' => 'YES',
            'circumstance_status' => '0',
        );
       return $this->where('inc_circumstance_info', $id)->update($update_data);

    }

}
