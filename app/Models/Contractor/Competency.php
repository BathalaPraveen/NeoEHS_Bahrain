<?php

namespace App\Models\Contractor;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use App\Scopes\TrashScope;

class Competency extends Model
{
    protected $table = COM_CERT;
    protected $primaryKey = 'comp_cert_id';
    protected $fillable = [
        'cert_user_type',
        'cert_user_id',
        'cert_type',
        'cert_name',
        'cert_file_name',
        'cert_path',
        'cert_ext',
        'cert_size',
        'cert_start_date',
        'cert_end_date',
        'cert_status',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',
        'status',
        'trash',
    ];

    protected $attributes = [
        'status' => 1,
        'trash' => 'NO',
    ];
    public function store_certident($contractor_id,$fileName, $fileExt, $fileSize, $filePath)
    {
        $request = request();
        $insertCertidet = [
            'cert_user_id' => $contractor_id,
            'cert_user_type' => 'CONT',
            'cert_type' => 'MAIN',
            'cert_name' => $request->cert_name,
            'cert_status' => $request->cert_status,
            'cert_start_date' =>DBdatetimeformat($request->cert_start_date),
            'cert_end_date' =>DBdatetimeformat($request->cert_end_date),
            'cert_file_name' => $fileName,
            'cert_path' => $filePath,
            'cert_ext' => $fileExt,
            'cert_size' => $fileSize,
            'created_by' => Auth::id()
        ];
        return $this->create($insertCertidet);
    }
    public function store_othercertident($contractor_id,$index,$fileName, $fileExt, $fileSize, $filePath)
    {
        $request = request();
        $insertCertidet = [
            'cert_user_id' => $contractor_id,
            'cert_user_type' => 'CONT',
            'cert_type' => 'OTHER',
            'cert_name' => $request->other_cert_name[$index] ?? null,
            'cert_start_date' => isset($request->other_cert_start_date[$index])? DBdatetimeformat($request->other_cert_start_date[$index]): null,
            'cert_end_date' => isset($request->other_cert_end_date[$index])? DBdatetimeformat($request->other_cert_end_date[$index]): null,
            'cert_file_name' => $fileName,
            'cert_path' => $filePath,
            'cert_ext' => $fileExt,
            'cert_size' => $fileSize,
        ];
        return $this->create($insertCertidet);
    }
    public function get_competency($id)
    {
        $competencyCertificates = $this->where([['cert_user_type', '=', 'EMP'],['cert_type', '=', 'MAIN'],['cert_user_id', '=', $id],])
            ->get();
        if($competencyCertificates != ''){
            $competencyCertificates = $this->where([['cert_user_type', '=', 'CONT'],['cert_type', '=', 'MAIN'],['cert_user_id', '=', $id],['status','1']],)
            ->get();
        }
        $otherCertificates = $this->where([['cert_user_type', '=', 'CONT'],['cert_type', '=', 'OTHER'],['cert_user_id', '=', $id],['status','1']],)
            ->get();
        $data = array(
                'competencyCertificates'=>$competencyCertificates,
                'otherCertificates'=>$otherCertificates,
        );
        return $data ;
    }
    public function update_certident($contractor_id,$fileName, $fileExt, $fileSize, $filePath)
    {
        $request = request();
        $insertCertidet = [
            'cert_user_id' => $contractor_id,
            'cert_user_type' => 'CONT',
            'cert_type' => 'MAIN',
            'cert_name' => $request->cert_name,
            'cert_status' => $request->cert_status,
            'cert_start_date' => DBdatetimeformat($request->cert_start_date),
            'cert_end_date' => DBdatetimeformat($request->cert_end_date),
            'cert_file_name' => $fileName,
            'cert_path' => $filePath,
            'cert_ext' => $fileExt,
            'cert_size' => $fileSize,
            'updated_by' => Auth::id()

        ];
        $certiWhere = [
            'cert_user_id' => $contractor_id,
            'cert_type' => 'MAIN',
            'cert_user_type' => 'CONT',
        ];
        return $this->where($certiWhere)->update($insertCertidet);
    }
    public function updatecertident_dataonly($contractor_id)
    {
        $request = request();
        $insertCertidet = [
            'cert_user_id' => $contractor_id,
            'cert_user_type' => 'CONT',
            'cert_type' => 'MAIN',
            'cert_name' => $request->cert_name,
            'cert_status' => $request->cert_status,
            'cert_start_date' => DBdatetimeformat($request->cert_start_date),
            'cert_end_date' => DBdatetimeformat($request->cert_end_date),
        ];
        $certiWhere = [
            'cert_user_id' => $contractor_id,
            'cert_type' => 'MAIN',
            'cert_user_type' => 'CONT',
        ];
        return $this->where($certiWhere)->update($insertCertidet);
    }
    public function update_othercertident($contractor_id,$index,$compCertId,$certName,$fileName, $fileExt, $fileSize, $filePath,$startDates,$endDates)
    {
        $insertCertidet = [
            'cert_user_id' => $contractor_id,
            'cert_user_type' => 'CONT',
            'cert_type' => 'OTHER',
            'cert_name' => $certName,
            'cert_start_date' => isset($startDates[$index]) ? DBdatetimeformat($startDates[$index]) : null,
            'cert_end_date' => isset($endDates[$index]) ? DBdatetimeformat($endDates[$index]) : null,
        ];
        if (!empty($filePath)) {
            $insertCertidet['cert_file_name'] = $fileName;
            $insertCertidet['cert_path'] = $filePath;
            $insertCertidet['cert_ext'] = $fileExt;
            $insertCertidet['cert_size'] = $fileSize;
        }
        $certiWhere = [
            'comp_cert_id' => $compCertId,
            'cert_user_id' => $contractor_id,
            'cert_type' => 'OTHER',
            'cert_user_type' => 'CONT',
        ];
        return $this->where($certiWhere)->update($insertCertidet);
    }

    public function deleteonerecord($id)
    {
        $update_data = array(
            'trash' => 'YES',
            'status' => '0',
        );
       return $this->where('comp_cert_id', $id)->update($update_data);

    }
    public function deleteallrecord($id)
    {
        $update_data = array(
            'status' => '0',
            'trash' => 'YES',
        );
       return $this->where('cert_user_id', $id)->update($update_data);
    }
    public function view($id)
    {
        $competencyCertificates = $this->where([['cert_user_type', '=', 'EMP'],['cert_type', '=', 'MAIN'],['cert_user_id', '=', $id],])
            ->get();
        if($competencyCertificates != ''){
            $competencyCertificates = $this->where([['cert_user_type', '=', 'CONT'],['cert_type', '=', 'MAIN'],['cert_user_id', '=', $id],['status','1']],)
            ->get();
        }
        $otherCertificates = $this->where([['cert_user_type', '=', 'CONT'],['cert_type', '=', 'OTHER'],['cert_user_id', '=', $id],['status','1']],)
            ->get();
        $data = array(
                'competencyCertificates'=>$competencyCertificates,
                'otherCertificates'=>$otherCertificates,
        );
        return $data ;
    }
}
