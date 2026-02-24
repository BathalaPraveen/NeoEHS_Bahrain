<?php

namespace App\Models\Policy_Management\Policy;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Poli_Ref_Upl extends Model
{
    protected $table = POLI_REF_UPL;
    protected $primaryKey = 'policy_ref_att_id';
    protected $fillable = [
        'fk_policy_ref_main_id',
        'fk_ca_log_id',
        'policy_ref_assigner_id',
        'policy_ref_file_type',
        'policy_ref_filename',
        'policy_ref_filetype',
        'policy_ref_file_ext',
        'policy_ref_file_size',
        'policy_ref_file_path',
        'policy_ref_attach_status',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',
        'trash'
    ];

    protected $attributes = [
        'policy_ref_attach_status' => 1,
        'trash' => 'NO',
    ];

    public function store_image($id,$fileName, $fileExt, $fileSize, $filePath,$fileType)
        {
        $request = request();

        $insertCertidet = [
            'fk_policy_ref_main_id' => $id,
            'policy_ref_file_type' => 1,
            'policy_ref_filename' => $fileName,
            'policy_ref_file_path' => $filePath,
            'policy_ref_file_ext' => $fileExt,
            'policy_ref_file_size' => $fileSize,
            'policy_ref_filetype' =>$fileType,
            'created_by' => Auth::id()
        ];
        return $this->create($insertCertidet);
    }


public function view($id)
{
    $image = $this->where([
        ['fk_policy_ref_main_id', '=', $id],
        ['policy_ref_attach_status', '=', '1'],
        ['policy_ref_file_type', '=', '1']
    ])->get();
    return $image ;
}
public function updates($id, $policy_ref_att_ids, $fileName, $fileExt, $fileSize, $filePath, $fileType)
{
    if (!$id || !$policy_ref_att_ids) {
        return false;
    }
    $update_array = [
        'policy_ref_filename'  => $fileName,
        'policy_ref_file_path' => $filePath,
        'policy_ref_file_ext'  => $fileExt,
        'policy_ref_file_size' => $fileSize,
        'policy_ref_filetype'  => $fileType,
        'updated_by'    => Auth::id(),
        'updated_at'    => now(),
    ];

    $updated = $this->where('policy_ref_file_path', $policy_ref_att_ids)
        ->where('fk_policy_ref_main_id', $id)
        ->update($update_array);
    return $updated ? true : false;
}
}
