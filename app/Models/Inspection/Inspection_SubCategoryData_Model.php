<?php

namespace App\Models\Inspection;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Exception;
class Inspection_SubCategoryData_Model extends Model
{
    use HasFactory;
    protected $table = MAS_INS_SUBCAT;
    protected $fillable = [
        'id',
        'fk_category_id',
        'fk_subcategory_id',
        'subcategorydata',
        'subcategorydata_status',
        'trash',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at'
    ];

    protected $attributes = [
        'subcategorydata_status' => '1',
        'trash' => 'NO'
    ];

    public function list()
    {
        $request = request();
        $query = $this->select('master_insp_category.category', 'master_insp_subcategory.id', 'master_insp_subcategory.created_at', 'master_insp_subcategory.subcategory as subcategory', DB::raw('GROUP_CONCAT(master_insp_subcategorydata.subcategorydata ORDER BY master_insp_subcategorydata.subcategorydata ASC) as subcategorydata'));
        $query->leftJoin('master_insp_category', 'master_insp_subcategorydata.fk_category_id', '=', 'master_insp_category.id');
        $query->leftJoin('master_insp_subcategory', 'master_insp_subcategorydata.fk_subcategory_id', '=', 'master_insp_subcategory.id');
        $query->groupBy(
            'master_insp_subcategorydata.fk_subcategory_id',
            'master_insp_subcategory.subcategory',
            'master_insp_subcategory.id',
            'master_insp_subcategory.created_at',
            'master_insp_category.category'
        );
        $query->orderBy('master_insp_subcategory.id', 'DESC');
        $query->where('master_insp_subcategory.trash', 'NO');
        $query->where('master_insp_category.trash', 'NO');
        if ($request->filled('length') && $request->length != -1 && is_numeric($request->length)) {
            $query->offset((int)$request->start)->limit((int)$request->length);
        }

        $data = $query->get();
        $org_total_counts = $data->count();
        $total_records = $data->count();
        $datas = array(
            'data' => $data,
            'total_records' => $org_total_counts,
            'filter_records' => $total_records,
        );
        return $datas;
    }
    public function store()
    {
        $request = request();
        $category = decryptId($request->category);
        $subcategory = $request->subcategory;
        $subcategorydatas = $request->subcategorydata;
        foreach ($subcategorydatas as $subcategorydata) {
            if (!empty($subcategorydata)) {
                $insert_array = array(
                    'fk_category_id' => $category,
                    'fk_subcategory_id' => $subcategory,
                    'subcategorydata' => $subcategorydata,
                    'created_by' => Auth::id(),
                );
                $this->create($insert_array);
            }
        }
        return true;
    }

    public function updates()
    {
        $request = request();
        $category = decryptId($request->category);
        $subcategory = $request->subcategory;
        $subcategorydatas = $request->subcategorydata;
        $subcategorydata_ids = $request->subcategorydata_id;
        foreach ($subcategorydatas as $index => $subcategorydata) {
            if (!empty($subcategorydata)) {
                $insert_array = array(
                    'fk_category_id' => $category,
                    'fk_subcategory_id' => $subcategory,
                    'subcategorydata' => $subcategorydata,
                );
                $edit_id = $subcategorydata_ids[$index];
                if (!empty($edit_id)) {
                    $insert_array['updated_by'] =  Auth::id();
                    $this->where('id', $edit_id)->update($insert_array);
                } else {
                    $insert_array['created_by'] =  Auth::id();
                    $this->create($insert_array);
                }
            }
        }
        return true;
    }

    public function deleterecord($id)
    {
        $update_data = array(
            'subcategorydata_status' => '0',
            'trash' => 'YES',
        );
        return $this->where('fk_subcategory_id', $id)->update($update_data);
    }

    public function deletesinglerecord($id)
    {
        $update_data = array(
            'subcategorydata_status' => '0',
            'trash' => 'YES',
        );
        return $this->where('id', $id)->update($update_data);
    }
    public function find($subcategory_id)
    {
        try {
            $query = $this->select('*')
                ->where('fk_subcategory_id', '=', $subcategory_id)
                ->get();
            return $query;
        } catch (Exception $e) {
            Log::error('Error in find method: ' . $e->getMessage());
            return collect([]);
        }
    }

    public function exportdata()
    {
        try {
            $query = $this->select('master_insp_category.category', 'master_insp_subcategory.id', 'master_insp_subcategory.created_at', 'master_insp_subcategory.subcategory as subcategory', DB::raw('GROUP_CONCAT(master_insp_subcategorydata.subcategorydata ORDER BY master_insp_subcategorydata.subcategorydata ASC) as subcategorydata'));
            $query->leftJoin('master_insp_category', 'master_insp_subcategorydata.fk_category_id', '=', 'master_insp_category.id');
            $query->leftJoin('master_insp_subcategory', 'master_insp_subcategorydata.fk_subcategory_id', '=', 'master_insp_subcategory.id');
            $query->groupBy(
                'master_insp_subcategorydata.fk_subcategory_id',
                'master_insp_subcategory.subcategory',
                'master_insp_subcategory.id',
                'master_insp_subcategory.created_at',
                'master_insp_category.category'
            );
            $query->orderBy('master_insp_subcategory.id', 'DESC');
            $query->where('master_insp_subcategory.trash', 'NO');
            $query->where('master_insp_category.trash', 'NO');

            return $query->get();
        } catch (Exception $e) {
            Log::error('Error in exportdata method: ' . $e->getMessage());
            return collect([]);
        }
    }
    public function selectUsingSubID($catid)
    {
        return $this->where('fk_category_id', $catid);
    }
    public function selectUsingSubCatDataID($subcatdataid)
    {
        return $this->select('*')
        ->where('id', '=', $subcatdataid)
        ->first();
    }

    public function getsubcatdata($category)
    {
        return $this->select('master_insp_subcategorydata.subcategorydata', 'master_insp_subcategorydata.id', 'master_insp_category.category','master_insp_subcategory.subcategory')
        ->leftJoin('master_insp_category', 'master_insp_subcategorydata.fk_category_id', '=', 'master_insp_category.id')
        ->leftJoin('master_insp_subcategory', 'master_insp_subcategorydata.fk_subcategory_id', '=', 'master_insp_subcategory.id')
        ->where('master_insp_subcategory.trash', 'NO')
        ->where('master_insp_category.trash', 'NO')
        ->where('master_insp_subcategorydata.fk_category_id', '=', $category)
        ->get();
    }
    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(MAS_INS_SUBCAT));
    }
}
