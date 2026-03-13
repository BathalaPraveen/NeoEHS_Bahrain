<?php
namespace App\Models\Admin\Incident\Notification;

use Illuminate\Database\Eloquent\Model;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Log;


class Incident_Notif_Contractor extends Model
{
    use  HasFactory;
    protected $table = INS_NOTY_CONTR;
    protected $primaryKey = 'incident_notify_person_id';
    protected $fillable = [
        'incident_notify_id',
        'emp_id',
        'con_name',
        'job_title',
        'phone',
        'remark',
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

    public function storeContractorData($request,$incdata)
    {
        $personconDatas = $request->input('personconDatas', []);

        foreach ($personconDatas as $data) {

            if (empty(array_filter($data))) {
                continue;
            }

            $contractor = [
                'con_name'            => $data['con_name'] ?? null,
                'job_title'           => $data['DESIGNATION_NAME'] ?? null,
                'phone'               => $data['personMobile'] ?? null,
                'remark'              => $data['remarks'] ?? null,
                'incident_notify_id'  => $incdata['incident_id'],
                'created_by'          => Auth::id(),
            ];

            $this->create($contractor);
        }
    }
    public function UpdateContractorData($request, $incdata)
    {
        $personconDatas = $request->input('personconDatas', []);
        foreach ($personconDatas as $data) {

            if (empty(array_filter($data))) {
                continue;
            }

            $contractorData = [
                'con_name'           => $data['con_name'] ?? null,
                'job_title'          => $data['DESIGNATION_NAME'] ?? null,
                'phone'              => $data['personMobile'] ?? null,
                'remark'             => $data['remarks'] ?? null,
                'incident_notify_id' => $incdata['incId'],
            ];

            if (!empty($data['incident_notify_person_id'])) {

                $contractorData['updated_by'] = Auth::id();

                $this->where('incident_notify_person_id', $data['incident_notify_person_id'])
                    ->update($contractorData);

            } else {

                $contractorData['created_by'] = Auth::id();

                $this->create($contractorData);
            }
        }
    }


    public function getcontdetails($id)
    {
        $auditope = $this->where([
            ['incident_notify_id', '=', $id],
        ])->get();
        return $auditope ;
    }

}
