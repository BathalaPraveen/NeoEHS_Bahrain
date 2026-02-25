<?php

namespace App\Models\Admin\Observation;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Obs_images extends Model
{
    protected $table = OBS_IMG;
    protected $primaryKey = 'obs_att_id';
    protected $fillable = [
        'fk_obs_main_id',
        'fk_ca_log_id',
        'obs_assigner_id',
        'obs_file_type',
        'obs_filename',
        'obs_filetype',
        'obs_file_ext',
        'obs_file_size',
        'obs_file_path',
        'obs_attach_status',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',
        'trash'
    ];

    protected $attributes = [
        'obs_attach_status' => 1,
        'trash' => 'NO',
    ];

    public function store_image($id,$fileName, $fileExt, $fileSize, $filePath,$fileType)
        {
        $request = request();
        $insertCertidet = [
            'fk_obs_main_id' => $id,
            'obs_file_type' => 1,
            'obs_filename' => $fileName,
            'obs_file_path' => $filePath,
            'obs_file_ext' => $fileExt,
            'obs_file_size' => $fileSize,
            'obs_filetype' =>$fileType,
            'created_by' => Auth::id()
        ];
        return $this->create($insertCertidet);
    }
public function updates($id, $obs_att_ids, $fileName, $fileExt, $fileSize, $filePath, $fileType)
{
    if (!$id || !$obs_att_ids) {
        return false;
    }
    $update_array = [
        'obs_filename'  => $fileName,
        'obs_file_path' => $filePath,
        'obs_file_ext'  => $fileExt,
        'obs_file_size' => $fileSize,
        'obs_filetype'  => $fileType,
        'updated_by'    => Auth::id(),
        'updated_at'    => now(),
    ];
    $updated = $this->where('obs_file_path', $obs_att_ids)
        ->where('fk_obs_main_id', $id)
        ->update($update_array);
    return $updated ? true : false;
}
public function view($id)
{
    $image = $this->where([
        ['fk_obs_main_id', '=', $id],
        ['obs_attach_status', '=', '1'],
        ['obs_file_type', '=', '1']
    ])->get();
    return $image ;
}

public function actionimg($id)
{
    $image = $this->where([
        ['fk_obs_main_id', '=', $id],
        ['obs_file_type', '=', '3'],
    ])->get();
    return $image ;
}


public function store_action($id,$ca_log_id,$fileName, $fileExt, $fileSize, $filePath,$fileType)
{
    $request = request();
    $insertCertidet = [
        'fk_obs_main_id' => $id,
        'obs_file_type' => '3',
        'fk_ca_log_id' => $ca_log_id,
        'obs_assigner_id' => $request->supperviser_reporter_id,
        'obs_filename' => $fileName,
        'obs_file_path' => $filePath,
        'obs_file_ext' => $fileExt,
        'obs_file_size' => $fileSize,
        'obs_filetype' =>$fileType,
        'created_by' => Auth::id()
    ];
    return $this->create($insertCertidet);
}
}
