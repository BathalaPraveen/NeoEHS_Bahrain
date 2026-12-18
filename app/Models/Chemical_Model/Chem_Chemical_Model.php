<?php

namespace App\Models\Chemical_Model;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Log;
use Exception;

class Chem_Chemical_Model extends Model
{
    use  HasFactory;
    protected $table = CHE_CHEM;
    protected $primaryKey = 'id';
    protected $fillable = [
        'fk_cat_id',
        'fk_subcat_id',
        'chemical',
        'chemical_filepath',
        'chemical_filename',
        'chemical_filetype',
        'trash',
        'chemical_status',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at'
    ];
    protected $attributes = [
        'chemical_status' => '1',
        'trash' => 'NO',
    ];
    public function list()
    {
        $request = request();
        $query = DB::table(CHE_CHEM)
            ->join(CHE_CAT, CHE_CHEM . '.fk_cat_id', '=', CHE_CAT . '.id')
            ->join(CHE_SUBCAT, CHE_CHEM . '.fk_subcat_id', '=', CHE_SUBCAT . '.id')
            ->where(CHE_CHEM . '.chemical_status', '=', '1')
            ->select(
                CHE_CAT . '.id as cat_id',
                DB::raw("CASE WHEN " . CHE_CAT . ".category_status = '0' THEN NULL ELSE " . CHE_CAT . ".category END AS category"),
                CHE_SUBCAT . '.id as subcat_id',
                DB::raw("CASE WHEN " . CHE_SUBCAT . ".subcategory_status = '0' THEN NULL ELSE " . CHE_SUBCAT . ".subcategory END AS subcategory"),
                DB::raw("GROUP_CONCAT(" . CHE_CHEM . ".chemical ORDER BY " . CHE_CHEM . ".id SEPARATOR ', ') as chemicals"),
                DB::raw("MAX(" . CHE_CHEM . ".created_at) as created_at")
            )
            ->groupBy(
                CHE_CAT . '.id',
                CHE_CAT . '.category_status',
                CHE_CAT . '.category',
                CHE_SUBCAT . '.id',
                CHE_SUBCAT . '.subcategory_status',
                CHE_SUBCAT . '.subcategory'
            )
            ->orderBy(CHE_SUBCAT . '.id', 'DESC');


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
    public function store($cat_id, $subcat_id, $chemName, $fileName, $filePath, $fileType)
    {
        $insert_array = [
            'fk_cat_id'   => $cat_id,
            'fk_subcat_id'   => $subcat_id,
            'chemical' => $chemName,
        ];
        if ($fileName && $filePath && $fileType) {
            $insert_array['chemical_filename']  = $fileName;
            $insert_array['chemical_filepath']  = $filePath;
            $insert_array['chemical_filetype']  = $fileType;
        }
        $this->create($insert_array);
    }

    public function updates($chemId, $cat_id, $subcat_id, $chemical, $fileName = null, $filePath = null, $fileType = null)
    {
        $data = [
            'fk_cat_id'     => $cat_id,
            'fk_subcat_id'  => $subcat_id,
            'chemical'     => $chemical,
        ];
        if ($fileName && $filePath && $fileType) {
            $data['chemical_filename']  = $fileName;
            $data['chemical_filepath']  = $filePath;
            $data['chemical_filetype']  = $fileType;
        }
        if ($chemId != null && $chemId != '') {
            $this->where('id', $chemId)->update($data);
        } else {
            $this->create($data);
        }
        return true;
    }
    public function deletechem($id)
    {
        $update_data = array(
            'chemical_status' => '0',
            'trash' => 'YES',
        );

        return $this->where('fk_subcat_id', $id)->update($update_data);
    }
    public function deletee($id)
    {
        $update_data = array(
            'chemical_status' => '0',
            'trash' => 'YES',
        );
        return $this->where('id', $id)->update($update_data);
    }
    public function exportdata()
    {
        try {
            $request = request();

            $query = DB::table(CHE_CHEM)
            ->join(CHE_CAT, CHE_CHEM . '.fk_cat_id', '=', CHE_CAT . '.id')
            ->join(CHE_SUBCAT, CHE_CHEM . '.fk_subcat_id', '=', CHE_SUBCAT . '.id')
            ->where(CHE_CHEM . '.chemical_status', '=', '1')
            ->select(
                CHE_CAT . '.id as cat_id',
                DB::raw("CASE WHEN " . CHE_CAT . ".category_status = '0' THEN NULL ELSE " . CHE_CAT . ".category END AS category"),
                CHE_SUBCAT . '.id as subcat_id',
                DB::raw("CASE WHEN " . CHE_SUBCAT . ".subcategory_status = '0' THEN NULL ELSE " . CHE_SUBCAT . ".subcategory END AS subcategory"),
                DB::raw("GROUP_CONCAT(" . CHE_CHEM . ".chemical ORDER BY " . CHE_CHEM . ".id SEPARATOR ', ') as chemicals"),
                DB::raw("MAX(" . CHE_CHEM . ".created_at) as created_at")
            )
            ->groupBy(
                CHE_CAT . '.id',
                CHE_CAT . '.category_status',
                CHE_CAT . '.category',
                CHE_SUBCAT . '.id',
                CHE_SUBCAT . '.subcategory_status',
                CHE_SUBCAT . '.subcategory'
            );
            if (!empty($request->search)) {
                $search = $request->search;
                $query->where(function ($query) use ($search) {
                    $query
                        ->orWhere(CHE_CHEM . '.chemical', 'LIKE', '%' . $search . '%')
                        ->orWhere(CHE_SUBCAT . '.subcategory', 'LIKE', '%' . $search . '%')
                        ->orWhere(CHE_CAT . '.category', 'LIKE', '%' . $search . '%')
                        ->orWhere(CHE_CHEM . '.created_at', 'LIKE', '%' . $search . '%');
                });
            }
            $query->orderBy(CHE_SUBCAT . '.id', 'DESC');
            return $query->get();
        } catch (Exception $e) {
            dd($e);
            Log::error('Error in exportdata method: ' . $e->getMessage());
            return collect([]);
        }
    }

    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(CHE_CHEM));
    }
}
