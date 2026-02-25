<?php

namespace App\Models\Ptw\Permit;

use App\Scopes\TrashScope;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Ptw_Excavation_ImageUpload extends Model
{
    use HasFactory;

    protected $table = PTW_EXCAVATION_IMG;

    protected $primaryKey = 'id';

    public $timestamps = true; // created_at & updated_at exist

    protected $fillable = [
        'fk_ptw_id',
        'fk_img_pre_auto_id',
        'fk_img_precaution_id',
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

    public function imag_store(int $ptw_id)
    {
        $request = request();
        if (!$request->File('images')) {
            return true;
        }
        foreach ($request->File('images') as $precautionId => $files) {


            foreach ($files as $file) {

                if (!$file->isValid()) {
                    continue;
                }

                /* ========= FILE UPLOAD ========= */

                $destinationPath = storage_path('app/public/ptw/excavation/evidence');

                if (!File::exists($destinationPath)) {
                    File::makeDirectory($destinationPath, 0777, true);
                }
                $fileExt  = $file->getClientOriginalExtension();
                $fileSize = $file->getSize();
                $fileType = $file->getClientMimeType();
                $fileName = Str::uuid() . '.' . $file->getClientOriginalExtension();

                $file->move($destinationPath, $fileName);

                $filePath = 'storage/ptw/excavation/evidence/' . $fileName;

                /* ========= DB INSERT ========= */

                $image_data = [
                    'fk_ptw_id'              => $ptw_id,
                    'fk_img_precaution_id'  => $precautionId,
                    'ptw_pre_file_type'     => 1,
                    'ptw_pre_filename'      => $fileName,
                    'ptw_pre_filetype'      => $fileType,
                    'ptw_pre_file_ext'      => $fileExt,
                    'ptw_pre_file_size'     => $fileSize,
                    'ptw_pre_file_path'     => $filePath,
                    'ptw_pre_attach_status' => 1,
                    'created_by'             => Auth::id(),
                ];
                $this->create($image_data);
            }
        }
        return true;
    }

    public function updateEvidence(int $ptw_id)
    {
        $request = request();

        if (!$request->File('images')) {
            return true;
        }

        $filesByPrecaution   = $request->file('images');
        $existingImagesInput = $request->input('existing_images', []);

        $destinationPath = storage_path('app/public/ptw/excavation/evidence');
        File::ensureDirectoryExists($destinationPath);

        foreach ($filesByPrecaution as $precautionId => $files) {
            $existingIds = $existingImagesInput[$precautionId] ?? [];
            foreach ($files as $index => $file) {
                if (!$file || !$file->isValid()) {
                    continue;
                }

                $fileName = Str::uuid() . '.' . $file->getClientOriginalExtension();
                $fileExt  = $file->getClientOriginalExtension();
                $fileSize = $file->getSize();
                $fileType = $file->getClientMimeType();
                $file->move($destinationPath, $fileName);

                $filePath = 'storage/ptw/excavation/evidence/' . $fileName;
                if (!empty($existingIds[$index])) {

                    $imageId = (int) $existingIds[$index];
                    $oldImg  = $this->find($imageId);

                    if ($oldImg) {
                        $oldFile = storage_path(
                            'app/public/' . str_replace('storage/', '', $oldImg->ptw_pre_file_path)
                        );

                        if (file_exists($oldFile)) {
                            unlink($oldFile);
                        }
                        $oldImg->update([
                            'ptw_pre_filename'  => $fileName,
                            'ptw_pre_file_path' => $filePath,
                            'ptw_pre_file_ext'  => $fileExt,
                            'ptw_pre_file_size' => $fileSize,
                            'ptw_pre_filetype'  => $fileType,
                            'updated_by'        => Auth::id(),
                            'updated_at'        => now(),
                        ]);
                    }
                }
                else {

                    $this->create([
                        'fk_ptw_id'            => $ptw_id,
                        'fk_img_precaution_id' => $precautionId,
                        'ptw_pre_file_type'    => 1,
                        'ptw_pre_filename'     => $fileName,
                        'ptw_pre_file_path'    => $filePath,
                        'ptw_pre_file_ext'     => $fileExt,
                        'ptw_pre_file_size'    => $fileSize,
                        'ptw_pre_filetype'     => $fileType,
                        'created_by'           => Auth::id(),
                    ]);
                }
            }
        }

        return true;
    }





    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(PTW_EXCAVATION_IMG));
    }
}
