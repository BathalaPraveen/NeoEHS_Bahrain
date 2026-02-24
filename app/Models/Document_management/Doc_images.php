<?php

namespace App\Models\Document_management;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Doc_images extends Model
{
    protected $table = DOC_IMG_UPLD;
    protected $primaryKey = 'document_att_id';
    protected $fillable = [
        'fk_document_main_id',
        'document_file_type',
        'document_filename',
        'document_filetype',
        'document_file_ext',
        'document_file_size',
        'document_file_path',
        'document_attach_status',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',
        'trash'
    ];

    protected $attributes = [
        'document_attach_status' => 1,
        'trash' => 'NO',
    ];

    public function store_image($id,$fileName, $fileExt, $fileSize, $filePath,$fileType)
        {
        $request = request();
        $insertCertidet = [
            'fk_document_main_id' => $id,
            // 'document_file_type' => 1,
            'document_filename' => $fileName,
            'document_file_path' => $filePath,
            'document_file_ext' => $fileExt,
            'document_file_size' => $fileSize,
            'document_filetype' =>$fileType,
            'created_by' => Auth::id()
        ];
        return $this->create($insertCertidet);
    }
    public function updates($id, $doc_att_ids, $fileName, $fileExt, $fileSize, $filePath, $fileType)
    {
        if (!$id || !$doc_att_ids) {
            return false;
        }
        $update_array = [
            'document_filename'  => $fileName,
            'document_file_path' => $filePath,
            'document_file_ext'  => $fileExt,
            'document_file_size' => $fileSize,
            'document_filetype'  => $fileType,
            'updated_by'    => Auth::id(),
            'updated_at'    => now(),
        ];
        $updated = $this->where('document_file_path', $doc_att_ids)
            ->where('fk_document_main_id', $id)
            ->update($update_array);
        return $updated ? true : false;
    }
    public function view($id)
    {
        $image = $this->where([
            ['fk_document_main_id', '=', $id],
            ['document_attach_status', '=', '1'],
            // ['document_file_type', '=', '1']
        ])->get();
        return $image ;
    }

    public function actionimg($id)
    {
        $image = $this->where([
            ['fk_document_main_id', '=', $id],
            // ['document_file_type', '=', '3'],
        ])->get();
        return $image ;
    }


    public function store_action($id,$fileName, $fileExt, $fileSize, $filePath,$fileType)
    {
        $request = request();
        $insertCertidet = [
            'fk_document_main_id' => $id,
            // 'document_file_type' => '3',
            'document_filename' => $fileName,
            'document_file_path' => $filePath,
            'document_file_ext' => $fileExt,
            'document_file_size' => $fileSize,
            'document_filetype' =>$fileType,
            'created_by' => Auth::id()
        ];
        return $this->create($insertCertidet);
    }
}
