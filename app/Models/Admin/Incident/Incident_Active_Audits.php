<?php
namespace App\Models\Admin\Incident;

use Illuminate\Database\Eloquent\Model;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class Incident_Active_Audits extends Model
{
    use  HasFactory;
    protected $table = INS_ACT_AUD;
    protected $primaryKey = 'incident_active_audit_id';
    protected $fillable = [
        'user_id',
        'id',
        'incident_notify_id',
        'incident_notify_id_decrypt',
        'module',
        'process',
        'value',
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
    public function store($request,$incdata)
    {
        $personDatas = $request->input('personDatas', []);

        foreach ($personDatas as $index => $person) {
            if (!empty($person)) {
                $result = [
                    'emp_name' => $person['perEmployeeName'],
                    'emp_id' => $person['perEmployeeId'],
                    'job_title' => $person['personJobTitleId'],
                    'phone' => $person['personMobile'],
                    'incident_notify_id' => $incdata->incident_id,
                ];

                // Insert person data (only adding, no editing)
                $this->create($result);
                $getss = $incdata->incident_notify_id;
                $getsss = encrypt($incdata->incident_notify_id);
                // Optional: Audit Trail
                $user_data = [
                    'user_id' =>$request->obs_reporter_id,
                    'incident_notify_id_decrypt' => $getsss,
                    'id' => $request->obs_reporter,
                    'incident_notify_id' => $getss,
                    'module' => 'Incident Reporting',
                    'process' => 'Insert',
                    'value' => "Incident/Accident Investigation Insert: " . serialize($result),
                ];

                DB::table('user_audit_trails')->insert($user_data);
            }
        }

        return redirect()->back()->with('success', 'Persons added successfully.');
    }

}
