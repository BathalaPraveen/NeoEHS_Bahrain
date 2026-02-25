<?php

namespace App\Models\Admin\Incident\Atar;

use Carbon\Carbon;
use App\Scopes\TrashScope;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Atar_Inc_Img_Upl extends Model
{
    use  HasFactory;
    protected $table = ATAR_IMG;
    protected $primaryKey = 'atar_att_id';
    protected $fillable = [
        'fk_atar_main_id',
        'atar_ca_log_id',
        'atar_file_type',
        'atar_filename',
        'atar_filetype',
        'atar_file_ext',
        'atar_file_size',
        'atar_file_path',
        'atar_attach_status',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',
        'trash',
    ];
    protected $attributes = [
        'atar_attach_status' => '1',
        'trash' => 'NO',
    ];
    public function store_image($id,$data,$fileName, $fileExt, $fileSize, $filePath,$fileType)
    {
        $request = request();
        $insertCertidet = [
            'atar_ca_log_id' => $id,
            'fk_atar_main_id' => $data,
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
    public function imageget($id)
    {
        $data = $this->where([
                ['atar_ca_log_id', '=', $id],
            ])
            ->get();
        return $data;
    }
    public function actionimg($id)
    {
        $image = $this->where([
            ['fk_atar_main_id', '=', $id],
            ['atar_file_type', '=', '1'],
        ])->get();
        return $image ;
    }
    public function updateAtarUploadDetail($data)
    {
        $model = $this->create($data);
        return $model;
    }

}
