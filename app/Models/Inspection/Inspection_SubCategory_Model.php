<?php

namespace App\Models\Inspection;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Exception;
class Inspection_SubCategory_Model extends Model
{
    use HasFactory;
    protected $table = INS_SUB_CAT;
    protected $fillable = [
        'id',
        'fk_category_id',
        'subcategory',
        'subcategory_status',
        'trash',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at'
    ];

    protected $attributes = [
        'subcategory_status' => '1',
        'trash' => 'NO'
    ];

      public function list()
    {
        $request = request();
        $query = DB::table(INS_SUB_CAT)
        ->select(
            'master_insp_subcategory.fk_category_id as id', // Add this
            'master_insp_category.category',
            DB::raw('MAX(master_insp_subcategory.created_at) as created_at'),
            DB::raw('GROUP_CONCAT(master_insp_subcategory.subcategory ORDER BY master_insp_subcategory.id SEPARATOR ", ") as subcategories')
        )
        ->leftJoin('master_insp_category', 'master_insp_subcategory.fk_category_id', '=', 'master_insp_category.id')
        ->where('master_insp_subcategory.trash', 'NO')
        ->groupBy('master_insp_subcategory.fk_category_id', 'master_insp_category.category');

        $query->orderBy('master_insp_subcategory.fk_category_id', 'DESC');
        if ($request->filled('length') && $request->length != -1 && is_numeric($request->length)) {
            $query->offset((int)$request->start)->limit((int)$request->length);
        }
        $data = $query->get();
        $org_total_counts = $data->count();
        $total_records = $data->count();
        return [
            'data' => $data,
            'total_records' => $org_total_counts,
            'filter_records' => $total_records,
        ];
    }



    public function store()
    {
        $request = request();
        $category = decryptId($request->category);
        $subcategories = $request->subcategory;
        foreach($subcategories as $subcategory){
            if(!empty($subcategory)){
                $insert_array = array(
                    'fk_category_id' => $category,
                    'subcategory' => $subcategory,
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
        $subcategories = $request->subcategory;
        $subcategory_ids = $request->subcategory_id;
        foreach($subcategories as $index => $subcategory){
            if(!empty($subcategory)){
                $insert_array = array(
                    'fk_category_id' => $category,
                    'subcategory' => $subcategory,
                );
                $edit_id = $subcategory_ids[$index];
                if(!empty($edit_id)){
                    $insert_array['updated_by'] =  Auth::id();
                    $this->where('id', $edit_id)->update($insert_array);
                }else{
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
            'subcategory_status' => '0',
            'trash' => 'YES',
        );
        return $this->where('fk_category_id', $id)->update($update_data);
    }

    public function deletesinglerecord($id)
    {
        $update_data = array(
            'subcategory_status' => '0',
            'trash' => 'YES',
        );
        return $this->where('id', $id)->update($update_data);
    }


    public function find($category_id)
    {
        try {
            $query = $this->select('*')
            ->where('fk_category_id', '=', $category_id)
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
            $request = request();

            $query = $this->select(
                'master_insp_category.id',
                'master_insp_category.created_at',
                'master_insp_category.category as category',
                DB::raw('GROUP_CONCAT(master_insp_subcategory.subcategory ORDER BY master_insp_subcategory.subcategory ASC) as subcategories')
            );

            $query->leftJoin('master_insp_category', 'master_insp_subcategory.fk_category_id', '=', 'master_insp_category.id');
            $query->where('master_insp_category.trash', 'NO');
            $query->where('master_insp_subcategory.trash', 'NO');
            $query->groupBy(
                'master_insp_category.id',
                'master_insp_category.created_at',
                'master_insp_category.category'
            );
            $query->orderBy('master_insp_category.id', 'DESC');

            return $query->get();
        } catch (Exception $e) {
            dd($e);
            Log::error('Error in exportdata method: ' . $e->getMessage());
            return collect([]);
        }
    }


    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(INS_SUB_CAT));
    }


}
