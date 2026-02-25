<?php
namespace App\Models\Policy_Management\Policy;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
class Poli_Vers_Upl extends Model
{
    protected $table = POLI_VER_UPL;
    protected $primaryKey = 'policy_versi_att_id';
    protected $fillable = [
        'fk_policy_versi_main_id',
        'policy_versi_file_type',
        'policy_versi_filename',
        'policy_versi_filetype',
        'policy_versi_file_ext',
        'policy_versi_file_size',
        'policy_versi_file_path',
        'policy_versi_attach_status',
        'version',
        'version_desc',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',
        'trash'
    ];
    protected $attributes = [
        'policy_versi_attach_status' => 1,
        'trash' => 'NO',
    ];
   public function store_version_image(
    $policyMainId,
    $version,
    $versionDesc,
    $fileName,
    $fileExt,
    $fileSize,
    $filePath,
    $fileType
) {
    $request = request();
    $insertVersionData = [
        'fk_policy_versi_main_id'    => $policyMainId,
        'policy_versi_file_type'     => 1, // 1 = policy version
        'version'                    => $version,
        'version_desc'               => $versionDesc,
        'policy_versi_filename'      => $fileName,
        'policy_versi_file_path'     => $filePath,
        'policy_versi_file_ext'      => $fileExt,
        'policy_versi_file_size'     => $fileSize,
        'policy_versi_filetype'      => $fileType,
        'created_by'                 => Auth::id(),
    ];
    return $this->create($insertVersionData);
}
public function view($id)
{
    $image = $this->where([
        ['fk_policy_versi_main_id', '=', $id],
        ['policy_versi_attach_status', '=', '1'],
        ['policy_versi_file_type', '=', '1']
    ])->get();
    return $image ;
}
public function updates($id, $policy_versi_att_ids, $versionDesc, $version, $fileName, $fileExt, $fileSize, $filePath, $fileType)
{
    if (!$id || !$policy_versi_att_ids) {
        return false;
    }
    $update_array = [
        'policy_versi_filename'  => $fileName,
        'policy_versi_file_path' => $filePath,
        'policy_versi_file_ext'  => $fileExt,
        'policy_versi_file_size' => $fileSize,
        'policy_versi_filetype'  => $fileType,
        'version'                    => $version,
        'version_desc'               => $versionDesc,
        'updated_by'    => Auth::id(),
        'updated_at'    => now(),
    ];
    $updated = $this->where('policy_versi_file_path', $policy_versi_att_ids)
        ->where('fk_policy_versi_main_id', $id)
        ->update($update_array);
    return $updated ? true : false;
}
}
