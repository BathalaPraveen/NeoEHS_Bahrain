<?php

namespace App\Models\Safety_Models;

use Illuminate\Database\Eloquent\Model;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Log;
use Exception;

class Safety_Ppe_Subcat_Model extends Model
{
    use  HasFactory;
    protected $table = PPE_SUBCAT;
    protected $primaryKey = 'id';
    protected $fillable = [
        'subcat_un_id',
        'fk_cat_id',
        'subcategory',
        'trash',
        'subcategory_status',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at'
    ];
    protected $attributes = [
        'subcategory_status' => '1',
        'trash' => 'NO',
    ];
    public function list()
    {
        $request = request();
        $query = DB::table(PPE_SUBCAT)
            ->leftJoin(PPE_CAT, PPE_SUBCAT . '.fk_cat_id', '=', PPE_CAT . '.id')
            ->where(PPE_SUBCAT . '.subcategory_status', '=', '1')
            ->select(
                DB::raw("CASE WHEN " . PPE_CAT . ".category_status = '0' THEN NULL ELSE " . PPE_CAT . ".category END AS category"),
                DB::raw("GROUP_CONCAT(" . PPE_SUBCAT . ".subcategory ORDER BY " . PPE_SUBCAT . ".id SEPARATOR ', ') as subcategories"),
                DB::raw("MAX(" . PPE_SUBCAT . ".created_at) as created_at"),
                DB::raw(PPE_CAT . ".id as id")
            )
            ->groupBy(PPE_CAT . '.category', PPE_CAT . '.id', PPE_CAT . '.category_status')
            ->orderBy(PPE_CAT . '.id', 'DESC');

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
        $cat_id = decryptId($request->cat_id);
        foreach ($request->sub_cat as $subcat) {
            $insert_array = [
                'fk_cat_id'   => $cat_id,
                'subcategory' => $subcat,
                'created_by'  => Auth::id(),
            ];
            $this->create($insert_array);
        }
    }
    public function updates()
    {
        $request = request();
        $cat_id = decryptId($request->cat_id);
        $subcategories = $request->sub_cat;
        $sub_cat_ids = $request->sub_cat_id;
        foreach ($subcategories as $key => $subcat) {
            $sub_cat_id = $sub_cat_ids[$key] ?? null;
            if (!empty($sub_cat_id)) {
                $data = [
                    'fk_cat_id'=>$cat_id,
                    'id' => $sub_cat_id,
                    'subcategory' => $subcat,
                    'updated_by'  => Auth::id(),
                ];
                $this->where('id', $sub_cat_id)->update($data);
            } else {
                $insert_array = [
                    'fk_cat_id' => $cat_id,
                    'subcategory' => $subcat
                ];
                $this->create($insert_array);
            }
        }
        return response()->json(['status' => 'success']);
    }

    public function deleterecord($id)
    {
        $update_data = array(
            'subcategory_status' => '0',
            'trash' => 'YES',
        );
        return $this->where('fk_cat_id', $id)->update($update_data);
    }
    public function deletee($id)
    {
        $update_data = array(
            'subcategory_status' => '0',
            'trash' => 'YES',
        );
        return $this->where('id', $id)->update($update_data);
    }
    public function exportdata()
    {
        try {
            $request = request();
            $search = '';
            $query = DB::table(PPE_SUBCAT)
                ->leftJoin(PPE_CAT, PPE_SUBCAT . '.fk_cat_id', '=', PPE_CAT . '.id')
                ->where(PPE_SUBCAT . '.subcategory_status', '=', '1')
                ->select(
                    DB::raw("CASE WHEN " . PPE_CAT . ".category_status = '0' THEN NULL ELSE " . PPE_CAT . ".category END AS category"),
                    DB::raw("GROUP_CONCAT(" . PPE_SUBCAT . ".subcategory ORDER BY " . PPE_SUBCAT . ".id SEPARATOR ', ') as subcategories"),
                    DB::raw("MAX(" . PPE_SUBCAT . ".created_at) as created_at"),
                    DB::raw(PPE_CAT . ".id as id")
                )
                ->groupBy(PPE_CAT . '.category', PPE_CAT . '.id', PPE_CAT . '.category_status');

            if (!empty($request->search)) {
                $search = $request->search;
                $query->where(function ($query) use ($search) {
                    $query
                        ->orWhere(PPE_CAT . '.category', 'LIKE', '%' . $search . '%')
                        ->orWhere(PPE_SUBCAT . '.subcategory', 'LIKE', '%' . $search . '%')
                        ->orWhere(PPE_SUBCAT . '.created_at', 'LIKE', '%' . $search . '%');
                });
            }
            $query->orderBy('id', 'DESC');
            return $query->get();
        } catch (Exception $e) {
            Log::error('Error in exportdata method: ' . $e->getMessage());
            return collect([]);
        }
    }
 public function getsubcatdata($subcat_id)
    {
        $subcatid = is_array($subcat_id) ? $subcat_id : [$subcat_id];
        return $this->whereIn('id', $subcatid)
                ->pluck('subcategory')
                ->unique()
                ->implode(', ');
    }
    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(PPE_SUBCAT));
    }
}
