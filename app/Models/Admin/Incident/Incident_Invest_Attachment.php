<?php
namespace App\Models\Admin\Incident;

use Illuminate\Database\Eloquent\Model;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;



class Incident_Invest_Attachment extends Model
{
    use  HasFactory;
    protected $table = INS_ATT;
    protected $primaryKey = 'invest_attachment_id';
    protected $fillable = [
        'inc_invest_id',
        'invest_doc_type',
        'file_path',
        'file_org_filename',
        'file_name',
        'file_size',
        'file_ext',
        'description',
        'attachment_status',
        'created_by',
        'updated_by',
        'trash',
    ];
    protected $attributes = [
        'attachment_status' => '1',
        'trash' => 'NO',
    ];

    public function getattachments($id)
    {
        $auditope = $this->where([
            ['inc_invest_id', '=', $id],
        ])->get();
        return $auditope ;
    }
    public function getattdetails($id)
    {
        $docType = 'ATTACHDOC';
        $data = $this->where('attachment_status', 1)->where('inc_invest_id', $id)->where('invest_doc_type', $docType)
                    ->get();
        return $data;
    }
    public function deleteonerecord($id)
    {
        $update_data = array(
            'trash' => 'YES',
            'attachment_status' => '0',
        );
       return $this->where('inc_circumstance_info', $id)->update($update_data);

    }
    public function getrootdetails($id)
    {
        $docType1 = 'ROOTDOC';
        $data = $this->where('inc_invest_id', $id)->where('invest_doc_type', $docType1)
                    ->get();
        return $data;
    }
}
