<?php
namespace App\Models\Admin\Incident\Notification;

use Illuminate\Database\Eloquent\Model;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;



class Incident_Notif_Attachment extends Model
{
    use  HasFactory;
    protected $table = INS_NOTIF_ATTAC;
    protected $primaryKey = 'inc_notify_attach_id';
    protected $fillable = [
        'inc_notify_id',
        'file_path',
        'file_type',
        'file_org_filename',
        'file_name',
        'interviewed_detail_status',
        'file_size',
        'file_ext',
        'description',
        'attachment_status',
        'trash',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',
    ];
    protected $attributes = [
        'attachment_status' => '1',
        'trash' => 'NO',
    ];

    public function getattachments($id)
    {
        $auditope = $this->where([
            ['inc_notify_id', '=', $id],
        ])->get();
        return $auditope ;
    }
    public function storeIncidentPhotos($request,$incdata)
    {
        $files = $request->file('photos');
        $destinationPath = ('uploads/incident/' . $incdata['incident_id'] . '/');

        if (!File::exists($destinationPath)) {
            File::makeDirectory($destinationPath, 0777, true);
        }
        if (!empty($files)) {
            foreach ($files as $index => $file) {
                if ($file && $file->isValid()) {
                    $fileExt = $file->getClientOriginalExtension();
                    $fileSize = $file->getSize();
                    $fileMime = $file->getMimeType();
                    $fileOrg = $file->getClientOriginalName();

                    $fileName = Str::uuid()->toString() . '.' . $fileExt;
                    $filePath = 'uploads/incident/' . $incdata['incident_id'] . '/' . $fileName;

                    // Move the file after retrieving metadata
                    $file->move($destinationPath, $fileName);

                    $insert = [
                        'inc_notify_id'       => $incdata['incident_id'],
                        'file_name'           => $fileName,
                        'file_path'           => $filePath,
                        'file_ext'            => $fileExt,
                        'file_size'           => $fileSize,
                        'file_type'           => $fileMime,
                        'file_org_filename'   => $fileOrg,
                        'created_by'          => Auth::id(),
                    ];
                    // dd($insert);

                    $this->create($insert);
                }
            }
        }
    }
    public function updateIncidentPhotos($request, $incdata)
    {
        $files = $request->file('photos') ?? [];
        $files_id = $request->input('inc_notify_attach_id') ?? [];

        $destinationPath = ('uploads/incident/'  . $incdata['incId'] . '/');

        if (!File::exists($destinationPath)) {
            File::makeDirectory($destinationPath, 0777, true);
        }

        foreach ($files as $index => $file) {
            if (isset($files[$index])) {
                $file = $files[$index];
                $fileExt = $file->getClientOriginalExtension();
                $fileSize = $file->getSize();
                $fileMime = $file->getMimeType();
                $fileOrg = $file->getClientOriginalName();

                $fileName = Str::uuid()->toString() . '.' . $fileExt;
                $filePath = 'uploads/incident/' . $incdata['incId'] . '/' . $fileName;

                $file->move($destinationPath, $fileName);

                $compCertId = $files_id[$index] ?? null;

                $fileData = [
                    'inc_notify_id'       => $incdata['incId'],
                    'file_name'           => $fileName,
                    'file_path'           => $filePath,
                    'file_ext'            => $fileExt,
                    'file_size'           => $fileSize,
                    'file_type'           => $fileMime,
                    'file_org_filename'   => $fileOrg,
                    'updated_by'          => Auth::id(),
                ];

                if (!empty($compCertId)) {
                    // dd($compCertId);
                    $this->where(['inc_notify_attach_id' => $compCertId])->update($fileData);
                } else {
                    $fileData['created_by'] = Auth::id();
                    $this->create($fileData);
                }
            }
        }
    }

    public function getIncidentPhotos($id)
    {
        $IncidentPhotos = $this->where([
            ['inc_notify_id', '=', $id],
        ])->get();
        return $IncidentPhotos ;
    }

}
