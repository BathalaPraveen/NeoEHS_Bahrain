<?php

namespace App\Models\Admin\Hira_management;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Hira_atar_images extends Model
{
    protected $table = HIRA_ATAR_IMG_SEE;
    protected $primaryKey = 'atar_att_id';
    protected $fillable = [
        'fk_atar_main_id',
        'fk_ca_log_id',
        'atar_assigner_id',
        'atar_file_type',
        'atar_filename',
        'atar_filetype',
        'atar_file_ext',
        'atar_file_size',
        'atar_file_path',
        'atar_attach_status',
        'created_by',
        'updated_by',
        'log_created_date',
        'created_at',
        'updated_at',
        'trash'
    ];

    protected $attributes = [
        'atar_attach_status' => 1,
        'trash' => 'NO',
    ];

    public function store_image($id,$fileName, $fileExt, $fileSize, $filePath,$fileType)
        {
        $request = request();
        $insertCertidet = [
            'fk_atar_main_id' => $id,
            'atar_file_type' => 1,
            'atar_filename' => $fileName,
            'atar_file_path' => $filePath,
            'atar_file_ext' => $fileExt,
            'atar_file_size' => $fileSize,
            'atar_filetype' =>$fileType,
            'created_by' => Auth::id()
        ];
        return $this->create($insertCertidet);
    }
public function updates($id, $atar_att_ids, $fileName, $fileExt, $fileSize, $filePath, $fileType)
{
    if (!$id || !$atar_att_ids) {
        return false;
    }
    $update_array = [
        'atar_filename'  => $fileName,
        'atar_file_path' => $filePath,
        'atar_file_ext'  => $fileExt,
        'atar_file_size' => $fileSize,
        'atar_filetype'  => $fileType,
        'updated_by'    => Auth::id(),
        'updated_at'    => now(),
    ];
    $updated = $this->where('atar_file_path', $atar_att_ids)
        ->where('fk_atar_main_id', $id)
        ->update($update_array);
    return $updated ? true : false;
}
public function view($id)
{
    $image = $this->where([
        ['fk_atar_main_id', '=', $id],
        ['atar_attach_status', '=', 'y'],
        ['atar_file_type', '=', '1']
    ])->get();
    return $image ;
}

public function actionimg($id)
{
    // dd()
    $image = $this->where([
        ['fk_atar_main_id', '=', $id],
        ['atar_file_type', '=', '1'],
    ])->get();
    // dd($image);
    return $image ;
}


public function store_action($id,$ca_log_id,$fileName, $fileExt, $fileSize, $filePath,$fileType)
{
    $insertCertidet = [
        'fk_atar_main_id' => $id,
        'atar_file_type' => '1',
        'atar_filename' => $fileName,
        'atar_file_path' => $filePath,
        'atar_file_ext' => $fileExt,
        'atar_file_size' => $fileSize,
        'atar_filetype' =>$fileType,
        'fk_ca_log_id' => $ca_log_id,
        'created_by' => Auth::id()
    ];
    // dd($insertCertidet);
    return $this->create($insertCertidet);
}
}
