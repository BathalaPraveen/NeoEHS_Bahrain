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
    public function ManageDocumentapproval($id)
    {
        $request = request();
        if ($request->approve == "Approve") {
            $update_array = array(
                'doc_app_fk_id' => $id,
                'approval_type_id' => 2,
                'doc_appr_desc' => $request->doc_appr_desc,
                'approver_log_id' => Auth::id()
            );
        } elseif ($request->reject == "Reject") {
            $update_array = array(
                'doc_app_fk_id' => $id,
                'approval_type_id' => 3,
                'doc_appr_desc' => $request->doc_appr_desc,
                'approver_log_id' => Auth::id()
            );
        }
        // dd($update_array);
        $createdRecord = $this->create($update_array);
        return $createdRecord;
    }
    public function Documentapproval_data($id)
    {
        $records = $this->where('doc_app_fk_id', $id)->get();
        return $records;
    }

    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(DOC_APPR_LOG));
    }
}
