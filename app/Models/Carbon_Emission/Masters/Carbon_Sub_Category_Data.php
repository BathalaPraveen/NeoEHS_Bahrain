<?php

namespace App\Models\Carbon_Emission\Masters;

use Illuminate\Database\Eloquent\Model;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Log;
use Exception;
use Illuminate\Support\Facades\DB;


class Carbon_Sub_Category_Data extends Model
{
    use  HasFactory;
    protected $table = CAR_SUBDATA_MAS;
    protected $primaryKey = 'id';
    protected $fillable = [
        'fk_category_id',
        'fk_subcategory_id',
        'subcategorydata',
        'subcategorydata_status',
        'trash',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',
    ];
    protected $attributes = [
        'subcategorydata_status' => '1',
        'trash' => 'NO',
    ];
    public function list()
    {
        $request = request();

        $query = $this->from(CAR_SUBDATA_MAS . ' as subcatdata')
            ->select(
                'cat.category',
                'subcat.id',
                'subcat.created_at',
                'subcat.subcategory',
                DB::raw('GROUP_CONCAT(subcatdata.subcategorydata ORDER BY subcatdata.subcategorydata ASC) as subcategorydata')
            )
            ->leftJoin(CAR_CAT_MAS . ' as cat', 'subcatdata.fk_category_id', '=', 'cat.id')
            ->leftJoin(CAR_SUBCAT_MAS . ' as subcat', 'subcatdata.fk_subcategory_id', '=', 'subcat.id')
            ->where('subcat.trash', 'NO')
            ->where('cat.trash', 'NO')
            ->groupBy(
                'subcatdata.fk_subcategory_id',
                'subcat.subcategory',
                'subcat.id',
                'subcat.created_at',
                'cat.category'
            )
            ->orderBy('subcat.id', 'DESC');

        if ($request->length != -1) {
            $query->offset($request->start)->limit($request->length);
        }

        $data = $query->get();

        $datas = [
            'data' => $data,
            'total_records' => $data->count(),
            'filter_records' => $data->count(),
        ];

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

    public function edit($subcategory_id)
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

    public function deletesinglerecord($id)
    {
        $update_data = array(
            'subcategorydata_status' => '0',
            'trash' => 'YES',
        );
        return $this->where('id', $id)->update($update_data);
    }

    public function deleterecord($id)
    {
        $update_data = array(
            'subcategorydata_status' => '0',
            'trash' => 'YES',
        );
        return $this->where('fk_subcategory_id', $id)->update($update_data);
    }

    public function exportdata()
    {
        try {
            $query = $this->select('master_insp_category.category', 'master_insp_subcategory.id', 'master_insp_subcategory.created_at', 'master_insp_subcategory.subcategory as subcategory', DB::raw('GROUP_CONCAT(master_insp_subcategorydata.subcategorydata ORDER BY master_insp_subcategorydata.subcategorydata ASC) as subcategorydata'));
            $request = request();

            $query = $this->from(CAR_SUBDATA_MAS . ' as subcatdata')
                ->select(
                    'cat.category',
                    'subcat.id',
                    'subcat.created_at',
                    'subcat.subcategory',
                    DB::raw('GROUP_CONCAT(subcatdata.subcategorydata ORDER BY subcatdata.subcategorydata ASC) as subcategorydata')
                )
                ->leftJoin(CAR_CAT_MAS . ' as cat', 'subcatdata.fk_category_id', '=', 'cat.id')
                ->leftJoin(CAR_SUBCAT_MAS . ' as subcat', 'subcatdata.fk_subcategory_id', '=', 'subcat.id')
                ->where('subcat.trash', 'NO')
                ->where('cat.trash', 'NO')
                ->groupBy(
                    'subcatdata.fk_subcategory_id',
                    'subcat.subcategory',
                    'subcat.id',
                    'subcat.created_at',
                    'cat.category'
                )
                ->orderBy('subcat.id', 'DESC');
            return $query->get();
        } catch (Exception $e) {
            Log::error('Error in exportdata method: ' . $e->getMessage());
            return collect([]);
        }
    }


public function uniqueCheck($subcategorydata, $category, $subcategory)
{
    // DB::enableQueryLog(); // Start logging

    $result = $this->whereIn('subcategorydata', $subcategorydata)
                   ->where('fk_category_id', $category)
                   ->where('fk_subcategory_id', $subcategory)
                   ->get();

    // Print last query
    // dd(DB::getQueryLog());

    return $result;
}

    public function ExistuniqueCheck($subcategorydata, $category, $subcategory, $id)
    {

        $data = $this->where('subcategorydata', $subcategorydata)
            ->where('designation', $category)
            ->where('unit', $subcategory)
            ->where('id', '!=', $id)
            ->get();

        return $data;
    }

    protected static function booted()
    {
        static::addGlobalScope('trash', function ($builder) {
            $from = $builder->getQuery()->from;
            if (strpos($from, ' as ') !== false) {
                $parts = explode(' as ', $from);
                $alias = trim($parts[1]);
                $builder->where($alias . '.trash', 'NO');
            } else {
                $builder->where(CAR_SUBDATA_MAS . '.trash', 'NO');
            }
        });
    }
}
