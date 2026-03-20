<?php

namespace App\Models\Audit;

use Carbon\Carbon;
use App\Scopes\TrashScope;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Audit_Img_Upl extends Model
{
    use  HasFactory;
    protected $table = ATAR_IMG_UPL;
    protected $primaryKey = 'audit_att_id';
    protected $fillable = [
        'fk_audit_main_id',
        'audit_ca_log_id',
        'audit_file_type',
        'audit_filename',
        'audit_filetype',
        'audit_file_ext',
        'audit_file_size',
        'audit_file_path',
        'audit_attach_status',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',
        'trash',
    ];
    protected $attributes = [
        'audit_attach_status' => '1',
        'trash' => 'NO',
    ];
    public function store_image($id,$data,$fileName, $fileExt, $fileSize, $filePath,$fileType)
    {
        $request = request();
        $insertCertidet = [
            'audit_ca_log_id' => $id,
            'fk_audit_main_id' => $data,//rowid
            'audit_file_type' => 1,
            'audit_filename' => $fileName,
            'audit_file_path' => $filePath,
            'audit_file_ext' => $fileExt,
            'audit_file_size' => $fileSize,
            'audit_filetype' =>$fileType,
            'created_by' => Auth::id()
        ];
        return $this->create($insertCertidet);
    }
    public function imageget($id)
    {
        $data = $this->where([
                ['fk_audit_main_id', '=', $id],
            ])
            ->get();

        return $data;
    }

}
