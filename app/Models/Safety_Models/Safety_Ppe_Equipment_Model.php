<?php

namespace App\Models\Safety_Models;

use Illuminate\Database\Eloquent\Model;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Log;
use Exception;
use Illuminate\Support\Facades\Auth;

class Safety_Ppe_Equipment_Model extends Model
{
    use  HasFactory;
    protected $table = PPE_EQUIP;
    protected $primaryKey = 'id';
    protected $fillable = [
        'fk_cat_id',
        'fk_subcat_id',
        'equipment',
        'equipment_filepath',
        'equipment_filename',
        'equipment_filetype',
        'trash',
        'equipment_status',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at'
    ];
    protected $attributes = [
        'equipment_status' => '1',
        'trash' => 'NO',
    ];
     public function list()
    {
        $request = request();
        $query = DB::table(PPE_EQUIP)
            ->join(PPE_CAT, PPE_EQUIP. '.fk_cat_id', '=', PPE_CAT .'.id')
            ->join(PPE_SUBCAT, PPE_EQUIP.'.fk_subcat_id', '=', PPE_SUBCAT . '.id')
            ->where(PPE_SUBCAT . '.subcategory_status', '=', '1')
            ->where(PPE_CAT .'.category_status', '=', '1')
            ->where(PPE_EQUIP. '.equipment_status', '=', '1')
            ->select(
                    PPE_CAT .'.id as cat_id',
                    DB::raw("CASE WHEN " . PPE_CAT . ".category_status = '0' THEN NULL ELSE " . PPE_CAT . ".category END AS category"),
                    PPE_SUBCAT . '.id as subcat_id',
                    DB::raw("CASE WHEN " . PPE_SUBCAT . ".subcategory_status = '0' THEN NULL ELSE " . PPE_SUBCAT . ".subcategory END AS subcategory"),
                    DB::raw("GROUP_CONCAT(". PPE_EQUIP .".equipment ORDER BY ". PPE_EQUIP .".id SEPARATOR ', ') as equipments"),
                    DB::raw("MAX(". PPE_EQUIP .".created_at) as created_at")
                )
                ->groupBy(PPE_CAT .'.id', PPE_CAT . '.category_status', PPE_CAT .'.category', PPE_SUBCAT . '.subcategory', PPE_SUBCAT . '.id', PPE_SUBCAT . '.subcategory_status')
                ->orderBy(PPE_SUBCAT . '.id', 'DESC');
        if ($request->filled('length') && $request->length != -1 && is_numeric($request->length)) {
            $query->offset((int)$request->start)->limit((int)$request->length);
        }
        $data = $query->get();
        $count = $data->count();

        $datas = array(
            'data' => $data,
            'total_records' => $count,
            'filter_records' => $count,
        );
        return $datas;
    }
  public function store($cat_id, $subcat_id, $equipName, $fileName, $filePath, $fileType)
    {
        $insert_array = [
            'fk_cat_id'   => $cat_id,
            'fk_subcat_id'   => $subcat_id,
            'equipment' => $equipName,
            'created_by' => Auth::id(),
        ];
        if ($fileName && $filePath && $fileType) {
            $insert_array['equipment_filename']  = $fileName;
            $insert_array['equipment_filepath']  = $filePath;
            $insert_array['equipment_filetype']  = $fileType;
        }
        $this->create($insert_array);
    }

   public function updates($equipId, $cat_id, $subcat_id, $equipment, $fileName = null, $filePath = null, $fileType = null)
    {
        $data = [
            'fk_cat_id'     => $cat_id,
            'fk_subcat_id'  => $subcat_id,
            'equipment'     => $equipment,
            'updated_by' => Auth::id(),
        ];
        if ($fileName && $filePath && $fileType) {
            $data['equipment_filename']  = $fileName;
            $data['equipment_filepath']  = $filePath;
            $data['equipment_filetype']  = $fileType;
        }
        if ($equipId != null && $equipId != '') {
            $this->where('id', $equipId)->update($data);
        } else {
            $this->create($data);
        }
        return true;
    }

    public function deleteeqip($id)
    {
        $update_data = array(
            'equipment_status' => '0',
            'trash' => 'YES',
        );
        return $this->where('fk_subcat_id', $id)->update($update_data);
    }
    public function deletee($id)
    {
        $update_data = array(
            'equipment_status' => '0',
            'trash' => 'YES',
        );
        return $this->where('id', $id)->update($update_data);
    }
     public function exportdata()
    {
        try {
            $request = request();
            $query = DB::table(PPE_EQUIP)
                ->join(PPE_CAT, PPE_EQUIP . '.fk_cat_id', '=', PPE_CAT . '.id')
                ->join(PPE_SUBCAT, PPE_EQUIP . '.fk_subcat_id', '=', PPE_SUBCAT . '.id')
                ->where(PPE_SUBCAT . '.subcategory_status', '=', '1')
                ->where(PPE_CAT . '.category_status', '=', '1')
                ->where(PPE_EQUIP . '.equipment_status', '=', '1')

                ->select(
                    PPE_CAT . '.id as cat_id',
                    DB::raw("CASE WHEN " . PPE_CAT . ".category_status = '0' THEN NULL ELSE " . PPE_CAT . ".category END AS category"),
                    PPE_SUBCAT . '.id as subcat_id',
                    DB::raw("CASE WHEN " . PPE_SUBCAT . ".subcategory_status = '0' THEN NULL ELSE " . PPE_SUBCAT . ".subcategory END AS subcategory"),
                    DB::raw("GROUP_CONCAT(" . PPE_EQUIP . ".equipment ORDER BY " . PPE_EQUIP . ".id SEPARATOR ', ') as equipments"),
                    DB::raw("MAX(" . PPE_EQUIP . ".created_at) as created_at")
                )
                ->groupBy(PPE_CAT . '.id', PPE_CAT . '.category_status', PPE_CAT . '.category', PPE_SUBCAT . '.subcategory', PPE_SUBCAT . '.id', PPE_SUBCAT . '.subcategory_status');
            if (!empty($request->search)) {
                $search = $request->search;
                $query->where(function ($query) use ($search) {
                    $query
                        ->orWhere(PPE_EQUIP. '.equipment', 'LIKE', '%' . $search . '%')
                        ->orWhere(PPE_SUBCAT . '.subcategory', 'LIKE', '%' . $search . '%')
                        ->orWhere(PPE_CAT .'.category', 'LIKE', '%' . $search . '%')
                        ->orWhere(PPE_EQUIP. '.created_at', 'LIKE', '%' . $search . '%');
                });
            }
            $query->orderBy(PPE_SUBCAT . '.id', 'DESC');
            return $query->get();
        } catch (Exception $e) {
            Log::error('Error in exportdata method: ' . $e->getMessage());
            return collect([]);
        }
    }
    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(PPE_EQUIP));
    }
}
