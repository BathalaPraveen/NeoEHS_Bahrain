<?php

namespace App\Models\Inspection\Monthly;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Monthly_images extends Model
{
    protected $table = INS_MON_IMG_UPL;
    protected $primaryKey = 'insp_att_id';
    protected $fillable = [
        'insp_att_id',
        'fk_insp_main_id',
        'fk_img_item_id',
        'fk_img_cat_id',
        'fk_img_subcat_id',
        'fk_img_subcatdata_id',
        'fk_ca_log_id',
        'insp_assigner_id',
        'insp_file_type',
        'insp_filename',
        'insp_filetype',
        'insp_file_ext',
        'insp_file_size',
        'insp_file_path',
        'insp_attach_status',
        'created_at',
        'updated_at',
        'trash'
    ];

    protected $attributes = [
        'insp_attach_status' =>'Y' ,
        'trash' => 'NO',
    ];

    public function store_image($data)
   {
        $request = request();
        $insertCertidet = [
            'insp_file_type' => 1,
            'fk_insp_main_id' => $data['inspection_id'],
            'fk_img_item_id' => $data['fk_img_item_id'],
            'fk_img_cat_id' => $request->ins_cat_id,
            'fk_img_subcatdata_id' => $data['sub_cat_data_id'],
            'fk_img_subcat_id' => $data['fk_img_subcat_id'],
            'insp_filename' => $data['file_name'],
            'insp_filetype' => $data['file_type'],
            'insp_file_ext' => $data['file_ext'],
            'insp_file_size' => $data['file_size'],
            'insp_file_path' => $data['file_path'],
        ];
        return $this->create($insertCertidet);
    }


    public function delete_image($id)
    {
        $update_data = array(
            'insp_attach_status' => 'N',
            'trash' => 'YES',
        );
        return $this->where('insp_att_id', $id)->update($update_data);
    }

public function update_image($inspAttId, array $data)
{
    if (!$inspAttId || empty($data)) {
        return false;
    }

    $updateData = [
        'fk_insp_main_id'  => $data['inspection_id'],
        'fk_img_item_id'  => $data['fk_img_item_id'],
        'fk_img_cat_id'   => $data['fk_img_cat_id'],
        'fk_img_subcat_id'=> $data['fk_img_subcat_id'],
        // 'sub_cat_data_id' => $data['sub_cat_data_id'],
        'insp_filename'   => $data['file_name'],
        'insp_filetype'   => $data['file_type'],
        'insp_file_ext'   => $data['file_ext'],
        'insp_file_size'  => $data['file_size'],
        'insp_file_path'  => $data['file_path'],
        'updated_at'      => now(),
    ];

    return $this->where('insp_att_id', $inspAttId)
                ->update($updateData);
}


public function view($id)
{
    $image = $this->where([
        ['fk_insp_main_id', '=', $id],
        ['insp_attach_status', '=', 'Y'],
        ['insp_file_type', '=', '1']
    ])->get();
    return $image ;
}

public function evidenceimg($id,$fk_img_subcatdata_id)
{

    $image = $this->where([
        ['fk_insp_main_id', '=', $id],
        ['fk_img_subcatdata_id', '=', $fk_img_subcatdata_id],
        ['insp_file_type', '=', '1'],
    ])->get();

    return $image ;
}

public function actionimg($id)
{
        // dd($id);
    $image = $this->where([
        ['fk_insp_main_id', '=', $id],
        ['insp_file_type', '=', '3'],
    ])->get();
        // dd($image);
    return $image ;
}


public function store_action($id,$ca_log_id,$fileName, $fileExt, $fileSize, $filePath,$fileType)
{

    $request = request();

    $insertCertidet = [
        'fk_insp_main_id' => $id,
        'insp_file_type' => '3',
        'fk_ca_log_id' => $ca_log_id,
        'insp_assigner_id' => $request->supperviser_reporter_id,
        'insp_filename' => $fileName,
        'insp_file_path' => $filePath,
        'insp_file_ext' => $fileExt,
        'insp_file_size' => $fileSize,
        'insp_filetype' =>$fileType,
    ];
    // dd($insertCertidet);
    return $this->create($insertCertidet);
}
}
