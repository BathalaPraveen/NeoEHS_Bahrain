<?php
namespace App\Models\Admin\Incident;

use Illuminate\Database\Eloquent\Model;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Log;


class Incident_Invest_InterviewedCon extends Model
{
    use  HasFactory;
    protected $table = INS_INT_CO;
    protected $primaryKey = 'invest_interviewed_detail_id';
    protected $fillable = [
        'inc_invest_id',
        'con_name',
        'job_title',
        'phone',
        'remark',
        'interviewed_detail_status',
        'created_by',
        'updated_by',
        'trash',
    ];
    protected $attributes = [
        'interviewed_detail_status' => '1',
        'trash' => 'NO',
    ];

    public function getint_codetails($id)
    {
        $data = $this->where('interviewed_detail_status', 1)
                    ->where('inc_invest_id', $id)
                    ->get();
        return $data ;
    }
    public function deleteonerecord($id)
    {
        $update_data = array(
            'trash' => 'YES',
            'interviewed_detail_status' => '0',
        );
       return $this->where('invest_interviewed_detail_id', $id)->update($update_data);

    }



}
