<?php

namespace App\Models\Carbon_Emission\Masters;

use Illuminate\Database\Eloquent\Model;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Log;
use Exception;
use Illuminate\Support\Facades\DB;


class Carbon_Particular_Model extends Model
{
    use  HasFactory;
    protected $table = CAR_PAT_MAS;
    protected $primaryKey = 'id';
    protected $fillable = [
        'category_id',
        'subcategory_id',
        'subcategorydata_id',
        'country_id',
        'state_id',
        'particular',
        'uom',
        'ef_value',
        'ch_ef_value',
        'n_ef_value',
        'mt_value',
        'gj_value',
        'usd_value',
        'db_value',
        'activity_value',
        'description',
        'status',
        'created_by',
        'updated_by',
    ];
    protected $attributes = [
        'status' => '1',
        'trash' => 'NO',
    ];
    public function list()
    {
        $request = request();

        $query = $this->from(CAR_PAT_MAS . ' as a')
            ->select(
                'a.*',
                'cat.category',
                'subcat.subcategory',
                'subcatdata.subcategorydata',
                'country.country',
                'state.location'
            )
            ->leftJoin(CAR_CAT_MAS . ' as cat', 'cat.id', '=', 'a.category_id')
            ->leftJoin(CAR_SUBCAT_MAS . ' as subcat', 'subcat.id', '=', 'a.subcategory_id')
            ->leftJoin(CAR_SUBDATA_MAS . ' as subcatdata', 'subcatdata.id', '=', 'a.subcategorydata_id')
            ->leftJoin(CAR_CONTR_MAS . ' as country', 'country.id', '=', 'a.country_id')
            ->leftJoin(CAR_LOC_MAS . ' as state', 'state.id', '=', 'a.state_id')
            ->where('a.status', '!=', '0')
            ->orderBy('a.id', 'DESC');

        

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

        $insert_array = [
            'category_id'        => decryptId($request->category),
            'subcategory_id'     => $request->subcategory,
            'subcategorydata_id' => $request->subcategorydata,
            'country_id'         => decryptId($request->country),
            'state_id'           => $request->location,

            'particular'            => $request->particular,
            'uom'                => decryptId($request->uom),

            'ef_value'              => $request->ef_value,
            'ch_ef_value'           => $request->ch_ef_value,
            'n_ef_value'            => $request->n_ef_value,

            'db_value'              => $request->db_value,
            'activity_value'        => $request->activity_value,
            'description'           => $request->description,

            'created_by'            => Auth::id(),
        ];


        $this->create($insert_array);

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
        $id = decryptId($request->id);
        $update_array = [
            'category_id'        => decryptId($request->category),
            'subcategory_id'     => $request->subcategory,
            'subcategorydata_id' => $request->subcategorydata,
            'country_id'         => decryptId($request->country),
            'state_id'           => $request->location,

            'particular'            => $request->particular,
            'uom'                => decryptId($request->uom),

            'ef_value'              => $request->ef_value,
            'ch_ef_value'           => $request->ch_ef_value,
            'n_ef_value'            => $request->n_ef_value,

            'db_value'              => $request->db_value,
            'activity_value'        => $request->activity_value,
            'description'           => $request->description,

            'created_by'            => Auth::id(),
        ];

       $data = $this->where('id', $id)->update($update_array);
       return $data;
    }

    public function deleterecord($id)
    {
        $update_data = array(
            'status' => '0',
            'trash' => 'YES',
        );
        return $this->where('id', $id)->update($update_data);
    }
    public function exportdata()
    {
        try {
            $request = request();

        $query = $this->from(CAR_PAT_MAS . ' as a')
            ->select(
                'a.*',
                'cat.category',
                'subcat.subcategory',
                'subcatdata.subcategorydata',
                'country.country',
                'state.location'
            )
            ->leftJoin(CAR_CAT_MAS . ' as cat', 'cat.id', '=', 'a.category_id')
            ->leftJoin(CAR_SUBCAT_MAS . ' as subcat', 'subcat.id', '=', 'a.subcategory_id')
            ->leftJoin(CAR_SUBDATA_MAS . ' as subcatdata', 'subcatdata.id', '=', 'a.subcategorydata_id')
            ->leftJoin(CAR_CONTR_MAS . ' as country', 'country.id', '=', 'a.country_id')
            ->leftJoin(CAR_LOC_MAS . ' as state', 'state.id', '=', 'a.state_id')
            ->where('a.status', '!=', '0')
            ->orderBy('a.id', 'DESC');
            return $query->get();
        } catch (Exception $e) {
            Log::error('Error in exportdata method: ' . $e->getMessage());
            return collect([]);
        }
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
                $builder->where(CAR_PAT_MAS . '.trash', 'NO');
            }
        });
    }
}
