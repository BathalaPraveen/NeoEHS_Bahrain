<?php

namespace App\Models\Admin;

use App\Scopes\TrashScope;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LoginPageImages extends Model
{
    use  HasFactory;


    protected $table = 'admin_login_slide_img';
    protected $primaryKey = 'id';

    protected $fillable = [
        'file_path',
        'file_extension',
        'file_name',
        'file_original_name',
        'status',
        'trash',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at'

    ];

    protected $attributes = [
        'status' => 1,
        'trash' => 'NO',
    ];

    public function store()
    {

        $request = request();
        $upload_path = 'assets/login/slider/uploads';
        if ($request->has('photos') && is_array($request->photos)) {
            foreach ($request->photos as $photos) {
                if ($photos) {
                    if (!File::exists(public_path($upload_path))) {
                        File::makeDirectory(public_path($upload_path), 0777, true, true);
                    }

                    $file_name = time() . Str::random(10) . '.' . $photos->getClientOriginalExtension();
                    $photos->move(public_path($upload_path), $file_name);

                    $url = $upload_path . '/' . $file_name;


                    $OriginalfileName = $photos->getClientOriginalName();
                    $fileExt = $photos->getClientOriginalExtension();

                    $insert_array = array(
                        'file_path' => $url,
                        'file_name' => $file_name,
                        'file_original_name' => $OriginalfileName,
                        'file_extension' => $fileExt,
                        'created_by' => Auth::id()
                    );

                    $this->create($insert_array);
                }
            }
        }
    }

    public function updates($id)
    {
        $request = request();

        $upload_path = 'assets/login/slider/uploads';

        $upload_details = $this->where('common_id', $id)->get();

        $old_upload_details = $upload_details->pluck('id')->toArray();

        $new_upload_details = $request->upload_id ?? [];
        foreach ($old_upload_details as $old_upload) {
            if (!in_array($old_upload, $new_upload_details)) {
                $this->where('id', $old_upload)->update([
                    'trash' => 'YES',
                    'status' => 0,
                ]);
            }
        }


        $new_insert_details = $request->photos;
        if (isset($new_insert_details) && is_array($new_insert_details)) {
            foreach ($new_insert_details as $key => $photo) {
                if ($request->hasFile("photos.$key") && $photo->isValid()) {
                    if (!File::exists(public_path($upload_path))) {
                        File::makeDirectory(public_path($upload_path), 0777, true, true);
                    }
                    $file_name = time() . Str::random(10) . '.' . $photo->getClientOriginalExtension();
                    $photo->move(public_path($upload_path), $file_name);

                    $url = $upload_path . '/' . $file_name;

                    $update_data = [
                        // 'uauc_id' => $id,
                        'file_path' => $url,
                        'file_name' => $file_name,
                        'file_original_name' => $photo->getClientOriginalName(),
                        'file_extension' => $photo->getClientOriginalExtension(),
                    ];

                    if (isset($new_upload_details[$key])) {
                        $update_data['updated_by'] = Auth::id();
                        $this->where('id', $new_upload_details[$key])->update($update_data);
                    } else {
                        $update_data['created_by'] = Auth::id();
                        $this->create($update_data);
                    }
                } else {
                    Log::error("File upload error: " . ($photo->getErrorMessage() ?? "Invalid file."));
                }
            }
        }
    }

    public function deleterecord($id)
    {

        $update_data = array(
            'status' => 0,
            'trash' => 'YES',
        );

        return $this->where('id', $id)->update($update_data);
    }

    public function getAllImg()
    {
        $data = $this->get();

        return $data;
    }

    public function find_foreignkey($id)
    {
        $data = $this->where('uauc_id', $id)->get();

        return $data;
    }

    protected static function booted()
    {
        static::addGlobalScope(new TrashScope('admin_login_slide_img'));
    }
}
