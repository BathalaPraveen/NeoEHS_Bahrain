<?php

namespace App\Models\Ptw\Permit;

use App\Scopes\TrashScope;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Ptw_Excavation_Img_App extends Model
{
    use HasFactory;

    protected $table = PTW_EXCAVATION_IMG_APP;

    protected $primaryKey = 'id ';

    public $timestamps = true; // created_at & updated_at exist

    protected $fillable = [
        'fk_ptw_id',
        'fk_ca_log_id',
        'ptw_pre_assigner_id',

        'ptw_pre_file_type',
        'ptw_pre_filename',
        'ptw_pre_filetype',
        'ptw_pre_file_ext',
        'ptw_pre_file_size',
        'ptw_pre_file_path',

        'ptw_pre_attach_status',
        'trash',

        'created_by',
        'updated_by',
    ];




    protected $attributes = [
        'ptw_pre_attach_status' => '1',
        'trash'       => 'NO',
    ];

    public function storeRevAppDoc($logId, $ptw_id, $ptw_pre_assigner_id)
    {
        $request = request();

        if (!$request->File('perm_reviewer_doc')) {
            return null;
        }

        $files = $request->file('perm_reviewer_doc');
        $file = $files[0];

        if (!$file->isValid()) {
            return null;
        }

        $destinationPath = storage_path('app/public/ptw/excavation/approval_images');

        if (!File::exists($destinationPath)) {
            File::makeDirectory($destinationPath, 0777, true);
        }
        $fileExt  = $file->getClientOriginalExtension();
        $fileSize = $file->getSize();
        $fileType = $file->getClientMimeType();
        $fileName = Str::uuid() . '.' . $file->getClientOriginalExtension();

        $file->move($destinationPath, $fileName);

        $filePath = 'storage/ptw/excavation/approval_images/' . $fileName;

        $insertData = [
            'fk_ptw_id'             => $ptw_id,
            'ptw_pre_assigner_id'   => $ptw_pre_assigner_id,
            'ptw_pre_file_type'     => 1, // Type 1: review doc imsge
            'ptw_pre_filename'      => $fileName,
            'ptw_pre_file_path'     => $filePath,
            'ptw_pre_file_ext'      => $fileExt,
            'ptw_pre_file_size'     => $fileSize,
            'ptw_pre_filetype'      => $fileType,
            'fk_ca_log_id'          => $logId,
            'created_by'            => Auth::id(),
        ];
        $doc = $this->create($insertData);
        return $doc->id;
    }

    public function storeAppDoc($logId, $ptw_id, $ptw_pre_assigner_id)
    {
        $request = request();

        if (!$request->File('perm_approver_doc')) {
            return null;
        }

        $files = $request->file('perm_approver_doc');
        $file = $files[0];

        if (!$file->isValid()) {
            return null;
        }

        $destinationPath = storage_path('app/public/ptw/excavation/approval_images');

        if (!File::exists($destinationPath)) {
            File::makeDirectory($destinationPath, 0777, true);
        }
        $fileExt  = $file->getClientOriginalExtension();
        $fileSize = $file->getSize();
        $fileType = $file->getClientMimeType();
        $fileName = Str::uuid() . '.' . $file->getClientOriginalExtension();

        $file->move($destinationPath, $fileName);

        $filePath = 'storage/ptw/excavation/approval_images/' . $fileName;

        $insertData = [
            'fk_ptw_id'             => $ptw_id,
            'ptw_pre_assigner_id'   => $ptw_pre_assigner_id,
            'ptw_pre_file_type'     => 2, // Type 2: verify doc imsge
            'ptw_pre_filename'      => $fileName,
            'ptw_pre_file_path'     => $filePath,
            'ptw_pre_file_ext'      => $fileExt,
            'ptw_pre_file_size'     => $fileSize,
            'ptw_pre_filetype'      => $fileType,
            'fk_ca_log_id'          => $logId,
            'created_by'            => Auth::id(),
        ];
        $doc = $this->create($insertData);
        return $doc->id;
    }

    public function storeFinalDoc($logId, $ptw_id, $ptw_pre_assigner_id)
    {
        $request = request();

        if (!$request->File('perm_closer_doc')) {
            return null;
        }

        $files = $request->file('perm_closer_doc');
        $file = $files[0];

        if (!$file->isValid()) {
            return null;
        }

        $destinationPath = storage_path('app/public/ptw/excavation/approval_images');

        if (!File::exists($destinationPath)) {
            File::makeDirectory($destinationPath, 0777, true);
        }
        $fileExt  = $file->getClientOriginalExtension();
        $fileSize = $file->getSize();
        $fileType = $file->getClientMimeType();
        $fileName = Str::uuid() . '.' . $file->getClientOriginalExtension();

        $file->move($destinationPath, $fileName);

        $filePath = 'storage/ptw/excavation/approval_images/' . $fileName;

        $insertData = [
            'fk_ptw_id'             => $ptw_id,
            'ptw_pre_assigner_id'   => $ptw_pre_assigner_id,
            'ptw_pre_file_type'     => 3, // Type 2: Final doc imsge
            'ptw_pre_filename'      => $fileName,
            'ptw_pre_file_path'     => $filePath,
            'ptw_pre_file_ext'      => $fileExt,
            'ptw_pre_file_size'     => $fileSize,
            'ptw_pre_filetype'      => $fileType,
            'fk_ca_log_id'          => $logId,
            'created_by'            => Auth::id(),
        ];
        $doc = $this->create($insertData);
        return $doc->id;
    }

    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(PTW_EXCAVATION_IMG_APP));
    }
}
