<?php
namespace App\Models\Admin\Incident;

use Illuminate\Database\Eloquent\Model;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Log;
class Incident_Action_Plan extends Model
{
    use  HasFactory;
    protected $table = INS_ACT_PLA;
    protected $primaryKey = 'action_plan_id';
    protected $fillable = [
        'ca_pa_desc',
        'resposibility_id',
        'date_by_when',
        'inc_invest_id',
        'action_plan_status',
        'created_by',
        'updated_by',
        'trash',
        'created_at',
        'updated_at',
    ];
    protected $attributes = [
        'action_plan_status' => '1',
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
    public function getiactdetails($id)
    {
        $data = $this->where('action_plan_status', 1)
                    ->where('inc_invest_id', $id)
                    ->get();
        return $data ;
    }
    public function deleteonerecord($id)
    {
        $update_data = array(
            'trash' => 'YES',
            'action_plan_status' => '0',
        );
       return $this->where('action_plan_id', $id)->update($update_data);

    }


}
