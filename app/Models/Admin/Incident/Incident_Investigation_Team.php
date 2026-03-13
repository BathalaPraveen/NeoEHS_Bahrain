<?php
namespace App\Models\Admin\Incident;

use Illuminate\Database\Eloquent\Model;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;

class Incident_Investigation_Team extends Model
{
    use  HasFactory;
    protected $table = INS_INVES_TEAM;
    protected $primaryKey = 'inc_investigation_team_id';
    protected $fillable = [
        'inc_invest_id',
        'emp_id',
        'emp_name',
        'team_lead',
        'designation_id',
        'phone_no',
        'investigation_team_status',
        'investigation_team_summary',
        'file_path',
        'file_name',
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
    public function updateInvestigationTeam(array $data)
    {
        if (!empty($data['inc_investigation_team_id'])) {
            $this->where('inc_investigation_team_id', $data['inc_investigation_team_id'])
                ->update($data);
        } else {
            $this->create($data);
        }
    }

    public function getsumdetails($id)
    {
        $data = $this->select('investigation_team_summary', 'file_path', 'file_name')
                    ->where('inc_invest_id', $id)
                    ->get();
        return $data;
    }

    public function getempdetails($id)
    {
        $data = $this->where('status', 1)
                    ->where('inc_invest_id', $id)
                    ->get();
        return $data ;
    }
    public function deleteonerecord($id)
    {
        $update_data = array(
            'trash' => 'YES',
            'status' => '0',
        );
       return $this->where('inc_investigation_team_id', $id)->update($update_data);

    }

    public function store(Request $request)
    {
        foreach ($request->personDatas ?? [] as $personData) {

            if (empty($personData['perEmployeeId'])) {
                continue;
            }

            $data = [
                'team_lead'      => $request->lead_personDatas,
                'inc_invest_id'  => $request->acc_prim_id,
                'emp_name'       => $personData['perEmployeeName'] ?? null,
                'emp_id'         => $personData['perEmployeeId'],
                'designation_id' => $personData['personJobTitleId'] ?? null,
                'phone_no'       => $personData['personMobile'] ?? null,
                'created_by'     => Auth::id(),
            ];

            $created = $this->create($data);
        }
    }
}
