<?php

namespace App\Models\Admin\Incident;

use Illuminate\Database\Eloquent\Model;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Log;


class Incident_Contractor_Details extends Model
{
    use  HasFactory;
    protected $table = INS_CONTR_TOE;
    protected $primaryKey = 'id';
    protected $fillable = [
        'inc_id',
        'con_name',
        'phone_number',
        'contract_designation',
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
        if (!empty($request->contractorDatas)) {
            foreach ($request->contractorDatas as $personData) {
                $contractorData = [
                    'inc_id' => $request->acc_prim_id,
                    'con_name' => $personData['contractorName'] ?? null,
                    'phone_number' => $personData['contractorPhone'] ?? null,
                    'contract_designation' => $personData['contractorDesignation'] ?? null,
                    'remarks' => $personData['contractorRemark'] ?? null,
                    'created_by' => Auth::id(),
                ];
                $this->create($contractorData);
            }
        }
    }
}
