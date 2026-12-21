<?php

namespace App\Models\Carbon_Emission\Masters;

use Illuminate\Database\Eloquent\Model;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Log;
use Exception;

class Carbon_Subcat_Model extends Model
{
    use  HasFactory;
    protected $table = CAR_SUBCAT_MAS;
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
        $query = DB::table(CAR_SUBCAT_MAS)
            ->leftJoin(CAR_CAT_MAS, CAR_SUBCAT_MAS . '.fk_cat_id', '=', CAR_CAT_MAS . '.id')
            ->where(CAR_SUBCAT_MAS . '.subcategory_status', '=', '1')
            ->select(
                DB::raw("CASE WHEN " . CAR_CAT_MAS . ".status = '0' THEN NULL ELSE " . CAR_CAT_MAS . ".category END AS category"),
                DB::raw("GROUP_CONCAT(" . CAR_SUBCAT_MAS . ".subcategory ORDER BY " . CAR_SUBCAT_MAS . ".id SEPARATOR ', ') as subcategories"),
                DB::raw("MAX(" . CAR_SUBCAT_MAS . ".created_at) as created_at"),
                DB::raw(CAR_CAT_MAS . ".id as id")
            )
            ->groupBy(CAR_CAT_MAS . '.category', CAR_CAT_MAS . '.id', CAR_CAT_MAS . '.status')
            ->orderBy(CAR_CAT_MAS . '.id', 'DESC');

        if (isset($request->length) && $request->length != -1) {
            $query->offset($request->start ?? 0)->limit($request->length);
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
            $query = DB::table(CAR_SUBCAT_MAS)
                ->leftJoin(CAR_CAT_MAS, CAR_SUBCAT_MAS . '.fk_cat_id', '=', CAR_CAT_MAS . '.id')
                ->where(CAR_SUBCAT_MAS . '.subcategory_status', '=', '1')
                ->select(
                    DB::raw("CASE WHEN " . CAR_CAT_MAS . ".status = '0' THEN NULL ELSE " . CAR_CAT_MAS . ".category END AS category"),
                    DB::raw("GROUP_CONCAT(" . CAR_SUBCAT_MAS . ".subcategory ORDER BY " . CAR_SUBCAT_MAS . ".id SEPARATOR ', ') as subcategories"),
                    DB::raw("MAX(" . CAR_SUBCAT_MAS . ".created_at) as created_at"),
                    DB::raw(CAR_CAT_MAS . ".id as id")
                )
                ->groupBy(CAR_CAT_MAS . '.category', CAR_CAT_MAS . '.id', CAR_CAT_MAS . '.status');

            if (!empty($request->search)) {
                $search = $request->search;
                $query->where(function ($query) use ($search) {
                    $query
                        ->orWhere(CAR_CAT_MAS . '.category', 'LIKE', '%' . $search . '%')
                        ->orWhere(CAR_SUBCAT_MAS . '.subcategory', 'LIKE', '%' . $search . '%')
                        ->orWhere(CAR_SUBCAT_MAS . '.created_at', 'LIKE', '%' . $search . '%');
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
        static::addGlobalScope(new TrashScope(CAR_SUBCAT_MAS));
    }
}
