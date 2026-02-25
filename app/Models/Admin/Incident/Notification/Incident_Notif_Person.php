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
                // dd($personDatas);

        foreach ($personDatas as $index => $person) {
            if (!empty($person)) {
                $result = [
                    'emp_name' => $person['perEmployeeName'],
                    'emp_id' => $person['perEmployeeId'],
                    'job_title' => $person['personJobTitleId'],
                    'phone' => $person['personMobile'],
                    'incident_notify_id' => $incdata['incident_id'],
                    'created_by' => Auth::id(),
                ];
                // dd($result);

                // Insert person data (only adding, no editing)
                $this->create($result);
                $getss = $incdata['incident_id'];
                $getsss = encrypt($incdata['incident_notify_id']);
                // Optional: Audit Trail
                $user_data = [
                    'user_id' =>$request->obs_reporter_id,
                    'incident_notify_id_decrypt' => $getsss,
                    'id' => $request->obs_reporter,
                    'incident_notify_id' => $getss,
                    'module' => 'Incident Reporting',
                    'process' => 'Insert',
                    'value' => "Incident/Accident Investigation Insert: " . serialize($result),
                    'created_by' => Auth::id(),
                ];
                                // dd($user_data);

                $this->inc_notf_attach->create($user_data);
            }
        }
    }
    public function inc_emp_update($request, $incdata)
    {
        $personDatas = $request->input('personDatas', []);
        // dd($personDatas);

        foreach ($personDatas as $index => $person) {
            if (!empty($person)) {
                $result = [
                    'emp_name' => $person['perEmployeeName'],
                    'emp_id' => $person['perEmployeeId'],
                    'job_title' => $person['personJobTitleId'],
                    'phone' => $person['personMobile'],
                    'incident_notify_id' => $incdata['incId'],
                    'created_by' => Auth::id(),
                ];
// dd($result);
                // Check if this is an update or create
                if (!empty($person['incident_notify_person_id'])) {
                    // ✅ Update existing record
                    $this->where('incident_notify_person_id', $person['incident_notify_person_id'])
                        ->update($result);
                } else {
                    // ✅ Create new record
                    $this->create($result);
                }

                // Audit Trail
                $user_data = [
                    'user_id' => $request->obs_reporter_id,
                    'incident_notify_id_decrypt' => $incdata['incId'],
                    'id' => $request->obs_reporter,
                    'incident_notify_id' => encrypt($incdata['incident_notify_id']),
                    'module' => 'Incident Reporting',
                    'process' => isset($person['incident_notify_person_id']) ? 'Update' : 'Insert',
                    'value' => "Incident/Accident Investigation " . (isset($person['incident_notify_person_id']) ? 'Update' : 'Insert') . ": " . serialize($result),
                    'created_by' => Auth::id(),
                ];

                $this->inc_notf_attach->create($user_data);
            }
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
