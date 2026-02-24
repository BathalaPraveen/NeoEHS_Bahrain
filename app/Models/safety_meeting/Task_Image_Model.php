<?php

namespace App\Models\safety_meeting;
use Illuminate\Database\Eloquent\Model;
use App\Scopes\TrashScope;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Auth;

class Task_Image_Model extends Model
{
    use  HasFactory;

    protected $table = MEET_TASK_IMAGE;
    protected $primaryKey = 'task_att_id';
    protected $fillable = [
        'fk_task_main_id',
        'task_ca_log_id',
        'task_file_type',
        'task_filename',
        'task_filetype',
        'task_file_ext',
        'task_file_size',
        'task_file_path',
        'task_attach_status',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',
        'trash',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at'
    ];
    protected $attributes = [
        'task_attach_status' => '1',
        'trash' => 'NO',
    ];

       public function store_image($id,$data,$fileName, $fileExt, $fileSize, $filePath,$fileType)
    {
        $insertCertidet = [
            'task_ca_log_id' => $id,
            'fk_task_main_id' => $data,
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
                ['task_ca_log_id', '=', $id],
            ])
            ->get();
        return $data;
    }
    public function actionimg($id)
    {
        $image = $this->where([
            ['fk_task_main_id', '=', $id],
            ['task_file_type', '=', '1'],
        ])->get();
        return $image ;
    }
    public function updateAtarUploadDetail($data)
    {
        $model = $this->create($data);
        return $model;
    }
}
