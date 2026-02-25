<?php

namespace App\Models\Machinery_Management;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Mach_Images extends Model
{
    protected $table = MACH_IMG;
    protected $primaryKey = 'mac_att_id';
    protected $fillable = [
        'fk_mac_main_id',
        'fk_ca_log_id',
        'mac_assigner_id',
        'mac_file_type',
        'mac_filename',
        'mac_filetype',
        'mac_file_ext',
        'mac_file_size',
        'mac_file_path',
        'mac_attach_status',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',
        'trash'
    ];

    protected $attributes = [
        'mac_attach_status' => 1,
        'trash' => 'NO',
    ];

    public function store_image($id,$fileName, $fileExt, $fileSize, $filePath,$fileType)
        {
        $request = request();

        $insertCertidet = [
            'fk_mac_main_id' => $id,
            'mac_file_type' => 1,
            'mac_filename' => $fileName,
            'mac_file_path' => $filePath,
            'mac_file_ext' => $fileExt,
            'mac_file_size' => $fileSize,
            'mac_filetype' =>$fileType,
            'created_by' => Auth::id()
        ];
        return $this->create($insertCertidet);
    }
public function updates($id, $mac_att_ids, $fileName, $fileExt, $fileSize, $filePath, $fileType)
{
    if (!$id || !$mac_att_ids) {
        return false;
    }
    $update_array = [
        'mac_filename'  => $fileName,
        'mac_file_path' => $filePath,
        'mac_file_ext'  => $fileExt,
        'mac_file_size' => $fileSize,
        'mac_filetype'  => $fileType,
        'updated_by'    => Auth::id(),
        'updated_at'    => now(),
    ];
    $updated = $this->where('mac_file_path', $mac_att_ids)
        ->where('fk_mac_main_id', $id)
        ->update($update_array);
    return $updated ? true : false;
}


public function view($id)
{
    $image = $this->where([
        ['fk_mac_main_id', '=', $id],
        ['mac_attach_status', '=', '1'],
        ['mac_file_type', '=', '1']
    ])->get();
    return $image ;
}

}
