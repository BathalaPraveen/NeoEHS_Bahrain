<?php
namespace App\Models\Admin\Incident\Notification;

use Illuminate\Database\Eloquent\Model;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Log;
use App\Models\Admin\Incident\Incident_Active_Audits;


class Incident_Notif_Person extends Model
{
    private $inc_notf_attach;
    public function __construct()
    {
        $this->inc_notf_attach = new Incident_Active_Audits();
    }
    use  HasFactory;
    protected $table = INS_NOTIF_PERS;
    protected $primaryKey = 'incident_notify_person_id';
    protected $fillable = [
        'incident_notify_id',
        'emp_id',
        'emp_name',
        'job_title',
        'phone',
        'interviewed_detail_status',
        'trash',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',
    ];
    protected $attributes = [
        'interviewed_detail_status' => '1',
        'trash' => 'NO',
    ];
    public function store($request,$incdata)
    {
        $personDatas = $request->input('personDatas', []);
        foreach ($personDatas as $person) {
            if (empty($person['perEmployeeId'])) {
                continue;
            }
            $result = [
                'emp_name'           => $person['perEmployeeName'] ?? null,
                'emp_id'             => $person['perEmployeeId'],
                'job_title'          => $person['personJobTitleId'] ?? null,
                'phone'              => $person['personMobile'] ?? null,
                'incident_notify_id' => $incdata['incident_id'],
                'created_by'         => Auth::id(),
            ];
            $this->create($result);
            $getss  = $incdata['incident_id'];
            $getsss = encrypt($incdata['incident_notify_id']);

            $user_data = [
                'user_id'                     => $request->obs_reporter_id,
                'incident_notify_id_decrypt'  => $getsss,
                'id'                          => $request->obs_reporter,
                'incident_notify_id'          => $getss,
                'module'                      => 'Incident Reporting',
                'process'                     => 'Insert',
                'value'                       => "Incident/Accident Investigation Insert: " . serialize($result),
                'created_by'                  => Auth::id(),
            ];

            $this->inc_notf_attach->create($user_data);
        }
    }
    public function inc_emp_update($request, $incdata)
    {
        $personDatas = $request->input('personDatas', []);

        foreach ($personDatas as $person) {

            if (empty($person['perEmployeeId'])) {
                continue;
            }

            $result = [
                'emp_name'           => $person['perEmployeeName'] ?? null,
                'emp_id'             => $person['perEmployeeId'],
                'job_title'          => $person['personJobTitleId'] ?? null,
                'phone'              => $person['personMobile'] ?? null,
                'incident_notify_id' => $incdata['incId'],
            ];

            if (!empty($person['incident_notify_person_id'])) {

                $result['updated_by'] = Auth::id();

                $this->where('incident_notify_person_id', $person['incident_notify_person_id'])
                    ->update($result);

                $process = 'Update';

            } else {

                $result['created_by'] = Auth::id();

                $this->create($result);

                $process = 'Insert';
            }

            $user_data = [
                'user_id'                    => $request->obs_reporter_id,
                'incident_notify_id_decrypt' => $incdata['incId'],
                'id'                         => $request->obs_reporter,
                'incident_notify_id'         => encrypt($incdata['incident_notify_id']),
                'module'                     => 'Incident Reporting',
                'process'                    => $process,
                'value'                      => "Incident/Accident Investigation {$process}: " . serialize($result),
                'created_by'                 => Auth::id(),
            ];

            $this->inc_notf_attach->create($user_data);
        }
    }


    public function getpersondetails($id)
    {
        $auditope = $this->where([
            ['incident_notify_id', '=', $id],
        ])->get();
        return $auditope ;
    }

}
