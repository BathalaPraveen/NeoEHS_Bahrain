<?php

namespace App\Models\Admin\Incident;

use Illuminate\Database\Eloquent\Model;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Log;


class Incident_Emp_Details extends Model
{
    use  HasFactory;
    protected $table = INS_EMP_TOE;
    protected $primaryKey = 'id';
    protected $fillable = [
        'inc_id',
        'emp_name',
        'emp_id',
        'designation',
        'department',
        'dept_head',
        'remarks',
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
    public function store()
    {
        $request = request();
        if (!empty($request->injDatas)) {
            foreach ($request->injDatas as $personData) {
                $employeeData = [
                    'inc_id' => $request->acc_prim_id,
                    'emp_name' => $personData['perEmployeeName'] ?? null,
                    'emp_id' => $personData['perEmployeeId'] ?? null,
                    'designation' => $personData['perEmployeedesigid'] ?? null,
                    'department' => $personData['perEmployeeDeptid'] ?? null,
                    'dept_head' => $personData['perEmployeeDepthodid'] ?? null,
                    'created_by' => Auth::id(),
                ];
                $this->create($employeeData);
            }
        }

    }

    public function inc_emp_update($request, $incdata)
    {
        $personDatas = $request->input('personDatas', []);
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
                if (!empty($person['incident_notify_person_id'])) {
                    $this->where('incident_notify_person_id', $person['incident_notify_person_id'])
                        ->update($result);
                } else {
                    // Create new record
                    $this->create($result);
                }

                // Audit Trail
                $user_data = [
                    'user_id' => $request->obs_reporter_id,
                    'incident_notify_id_decrypt' => encrypt($incdata['incident_notify_id']),
                    'id' => $request->obs_reporter,
                    'incident_notify_id' => $incdata['incId'],
                    'module' => 'Incident Reporting',
                    'process' => isset($person['incident_notify_person_id']) ? 'Update' : 'Insert',
                    'value' => "Incident/Accident Investigation " . (isset($person['incident_notify_person_id']) ? 'Update' : 'Insert') . ": " . serialize($result),
                    'created_by' => Auth::id(),
                ];

                $this->inc_notf_attach->create($user_data);
            }
        }
    }

    public function getempdetails($id)
    {
        $data = $this ->where('inc_id', $id)
                    ->get();
        return $data ;
    }
}
