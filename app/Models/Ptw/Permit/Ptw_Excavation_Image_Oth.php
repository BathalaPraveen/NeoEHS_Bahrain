<?php

namespace App\Models\Ptw\Permit;

use App\Scopes\TrashScope;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Ptw_Excavation_Image_Oth extends Model
{
    use HasFactory;

    protected $table = PTW_EXCAVATION_IMG_OTH;

    protected $primaryKey = 'id';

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

    public function storeWorkLocationDoc(int $ptwId)
    {
        $request = request();

        if (!$request->File('work_loc_doc')) {
            return null;
        }

        $files = $request->file('work_loc_doc');
        $file = $files[0];

        if (!$file->isValid()) {
            return null;
        }

        $destinationPath = storage_path('app/public/ptw/excavation/work_location');

        if (!File::exists($destinationPath)) {
            File::makeDirectory($destinationPath, 0777, true);
        }
        $fileExt  = $file->getClientOriginalExtension();
        $fileSize = $file->getSize();
        $fileType = $file->getClientMimeType();
        $fileName = Str::uuid() . '.' . $file->getClientOriginalExtension();

        $file->move($destinationPath, $fileName);

        $filePath = 'storage/ptw/excavation/work_location/' . $fileName;

        $insertData = [
            'fk_ptw_id'             => $ptwId,
            'ptw_pre_file_type'     => 2, // ✅ 2 = Work Location
            'ptw_pre_filename'      => $fileName,
            'ptw_pre_file_path'     => $filePath,
            'ptw_pre_file_ext'      => $fileExt,
            'ptw_pre_file_size'     => $fileSize,
            'ptw_pre_filetype'      => $fileType,
            'created_by'            => Auth::id(),
        ];
        $doc = $this->create($insertData);
        return $doc->id;
    }

    public function storeOtherAfterFix(int $ptwId)
    {
        $request = request();

        if (!$request->File('other_doc')) {
            return [];
        }

        $files = $request->file('other_doc');

        $destinationPath = storage_path('app/public/ptw/excavation/others');

        if (!File::exists($destinationPath)) {
            File::makeDirectory($destinationPath, 0777, true);
        }

        $storedIds = [];

        foreach ($files as $index => $file) {

            if (!$file || !$file->isValid()) {
                continue;
            }

            $fileName = Str::uuid() . '.' . $file->getClientOriginalExtension();
            $fileExt  = $file->getClientOriginalExtension();
            $fileSize = $file->getSize();
            $fileType = $file->getClientMimeType();

            $file->move($destinationPath, $fileName);

            $filePath = 'storage/ptw/excavation/others/' . $fileName;

            $insertData = [
                'fk_ptw_id'             => $ptwId,
                'ptw_pre_file_type'     => 1, // ✅ 1 = PTW Others
                'ptw_pre_filename'      => $fileName,
                'ptw_pre_file_path'     => $filePath,
                'ptw_pre_file_ext'      => $fileExt,
                'ptw_pre_file_size'     => $fileSize,
                'ptw_pre_filetype'      => $fileType,
                'created_by'            => Auth::id(),
            ];
            $doc = $this->create($insertData);

            $storedIds[] = $doc->id;
        }

        return $storedIds; // ✅ return inserted IDs array
    }

    public function updateWorkLocationDoc(int $ptw_id)
    {
        $request = request();

        if (!$request->file('work_loc_doc')) {
            return;
        }

        $file = $request->file('work_loc_doc')[0];
        if (!$file || !$file->isValid()) {
            return;
        }

        $fileName = Str::uuid() . '.' . $file->getClientOriginalExtension();
        $path = storage_path('app/public/ptw/excavation/work_location');

        File::ensureDirectoryExists($path);
        $file->move($path, $fileName);

        $fileData = [
            'ptw_pre_filename'   => $fileName,
            'ptw_pre_file_path'  => 'storage/ptw/excavation/work_location/' . $fileName,
            'updated_by'         => Auth::id(),
        ];

        // 🔥 Check existing record
        $existing = $this->where([
            'fk_ptw_id' => $ptw_id,
            'ptw_pre_file_type' => 2
        ])->first();

        if ($existing) {

            // ✅ UPDATE
            $existing->update($fileData);

        } else {

            // ✅ INSERT
            $fileData += [
                'fk_ptw_id'        => $ptw_id,
                'ptw_pre_file_type'=> 2, // Work Location File
                'created_by'       => Auth::id(),
            ];

            $this->create($fileData);
        }
    }


    public function updateOtherDocs(int $ptw_id)
    {
        $request = request();

        if (!$request->file('other_doc')) {
            return [];
        }

        $files = $request->file('other_doc');
        $existingIds = $request->input('other_doc_id', []); // 👈 key line

        $destinationPath = storage_path('app/public/ptw/excavation/others');
        File::ensureDirectoryExists($destinationPath);

        $affectedIds = [];

        foreach ($files as $index => $file) {

            if (!$file || !$file->isValid()) {
                continue;
            }

            $fileName = Str::uuid() . '.' . $file->getClientOriginalExtension();
            $fileExt  = $file->getClientOriginalExtension();
            $fileSize = $file->getSize();
            $fileType = $file->getClientMimeType();

            $file->move($destinationPath, $fileName);

            $filePath = 'storage/ptw/excavation/others/' . $fileName;

            /* =====================================
            CASE 1️⃣ UPDATE EXISTING DOCUMENT
            ===================================== */
            if (isset($existingIds[$index]) && !empty($existingIds[$index])) {

                $docId = $existingIds[$index];

                $this->where('id', $docId)->update([
                    'ptw_pre_filename'  => $fileName,
                    'ptw_pre_file_path' => $filePath,
                    'ptw_pre_file_ext'  => $fileExt,
                    'ptw_pre_file_size' => $fileSize,
                    'ptw_pre_filetype'  => $fileType,
                    'updated_by'        => Auth::id(),
                    'updated_at'        => now(),
                ]);

                $affectedIds[] = $docId;
            }

            /* =====================================
            CASE 2️⃣ INSERT NEW DOCUMENT
            ===================================== */
            else {
                $doc = $this->create([
                    'fk_ptw_id'         => $ptw_id,
                    'ptw_pre_file_type' => 1, // Other docs
                    'ptw_pre_filename'  => $fileName,
                    'ptw_pre_file_path' => $filePath,
                    'ptw_pre_file_ext'  => $fileExt,
                    'ptw_pre_file_size' => $fileSize,
                    'ptw_pre_filetype'  => $fileType,
                    'created_by'        => Auth::id(),
                ]);

                $affectedIds[] = $doc->id;
            }
        }

        return $affectedIds;
    }





    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(PTW_EXCAVATION_IMG_OTH));
    }
}
