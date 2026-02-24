<?php

namespace App\Models\Project_Management;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Project_Task_upload extends Model
{
    use  HasFactory;
    protected $table = PRO_TAS_UPL;
    protected $primaryKey = 'task_att_id';
    protected $fillable = [
        'fk_task_id',
        'fk_task_log_id',
        'task_file_type',
        'task_filename',
        'task_filetype',
        'task_file_ext',
        'task_file_size',
        'task_file_path',
        'task_attach_status',
        'trash',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',
    ];
    protected $attributes = [
        'task_attach_status' => '1',
        'trash' => 'NO',
    ];

    public function store_image($id,$data,$fileName, $fileExt, $fileSize, $filePath,$fileType)
    {
        $insertCertidet = [
            'fk_task_id' => $id,
            'fk_task_log_id' => $data,
            'task_file_type' => 1,
            'task_filename' => $fileName,
            'task_file_path' => $filePath,
            'task_file_ext' => $fileExt,
            'task_file_size' => $fileSize,
            'task_filetype' =>$fileType,
            'created_by' => Auth::id()
        ];
        return $this->create($insertCertidet);
    }

    public function imageget($id)
    {
        $data = $this->where([
                ['fk_task_id', '=', $id],
            ])
            ->get();
        return $data;
    }

}
