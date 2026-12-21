<?php

namespace App\Models\Document_management;

use Illuminate\Database\Eloquent\Model;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Document_Manage_App_Model extends Model
{
    use  HasFactory;
    protected $table = DOC_APPR_LOG;
    protected $primaryKey = 'doc_app_id';
    protected $fillable = [
        'doc_app_fk_id',
        'approval_type_id',
        'doc_appr_desc',
        'approver_log_id',
        'created_at',
        'updated_at',
        'status',
        'trash',
    ];
    protected $attributes = [
        'status' => '1',
        'trash' => 'NO',
    ];
    /**
     * Records a workflow stage approval or rejection entry in doc_approval_log.
     */
    public function addStageLog($documentId, $approvalTypeId, $remarks)
    {
        return $this->create([
            'doc_app_fk_id' => $documentId,
            'approval_type_id' => $approvalTypeId,
            'doc_appr_desc' => $remarks,
            'approver_log_id' => Auth::id(),
        ]);
    }

    public function ManageDocumentapproval($id)
    {
        $request = request();
        $isApprove = ($request->approve == "Approve" || strtolower((string) $request->approve) === DOC_ACTION['APPROVE']);
        return $this->addStageLog(
            $id,
            $isApprove ? DOC_LOG_TYPE['APPROVER_APPROVED'] : DOC_LOG_TYPE['APPROVER_REJECTED'],
            $request->doc_appr_desc
        );
    }

    public function Documentapproval_data($id)
    {
        return $this->where('doc_app_fk_id', $id)
            ->orderBy('doc_app_id', 'asc')
            ->get();
    }

    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(DOC_APPR_LOG));
    }
}
