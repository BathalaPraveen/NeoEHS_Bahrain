<?php

namespace App\Models\Carbon_Emission\Lca\Master;

use Carbon\Carbon;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Carbon_Lca_Report_Model extends Model
{
    use  HasFactory;
    protected $table = CAR_LCA_REP;
    protected $primaryKey = 'id';
    protected $fillable = [
        'product',
        'uom',
        'footprint',
        'reported',
        'date',
        'year',
        'revision',
        'status',
        'trash',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at'
    ];

    protected $attributes = [
        'status' => 1,
        'trash' => 'NO',
    ];

 public function list()
    {
        $request = request();
        $search = '';
        $query = $this->select(
            CAR_LCA_REP . '.*',
            DB::raw("CASE WHEN " . CAR_LCA_PRO_MAS . ".status = '0' THEN NULL ELSE " . CAR_LCA_PRO_MAS . ".product END AS product"),
            DB::raw("CASE WHEN " . CAR_LCA_UOM_MAS . ".status = '0' THEN NULL ELSE " . CAR_LCA_UOM_MAS . ".uom END AS uom"),
        );
        $query = $query->leftJoin(CAR_LCA_PRO_MAS, CAR_LCA_REP . '.product', '=', CAR_LCA_PRO_MAS . '.id');
        $query = $query->leftJoin(CAR_LCA_UOM_MAS, CAR_LCA_REP . '.uom', '=', CAR_LCA_UOM_MAS . '.id');
        // Search
        if ($request->search['value'] != null || $request->search['value'] != '') {
            $search = $request->search['value'];
            $query->where(function ($query) use ($search) {
                $query->orWhere(CAR_LCA_PRO_MAS . '.product', 'LIKE', '%' . $search . '%')
                    ->orWhere(CAR_LCA_UOM_MAS . '.uom', 'LIKE', '%' . $search . '%')
                    ->orWhere(CAR_LCA_REP . '.footprint', 'LIKE', '%' . $search . '%')
                   ->orWhere(CAR_LCA_REP . '.year', (int) filter_var($search, FILTER_SANITIZE_NUMBER_INT));
            });
            $query->orWhereDate(CAR_LCA_REP . '.created_at', DBdatetimeformat($search));
        }
        $org_total_counts = $query->count();
        $query->orderBy(CAR_LCA_REP . '.id', 'DESC');
        if (isset($request->length) && $request->length != -1) {
            $query->offset($request->start ?? 0)->limit($request->length);
        }
        $data = $query->get();
        return [
            'data' => $data,
            'total_records' => $org_total_counts,
            'filter_records' => $org_total_counts,
        ];
    }

    public function store()
    {
        $request = request();
        $insert_array = array(
            'uom' => decryptId($request->uom),
            'product' =>decryptId($request->product),
            'revision' =>$request->revision,
            'footprint' =>$request->footprint,
            'year' =>$request->year,
            'date' => !empty($request->reported_date) ? DBdatetimeformat($request->reported_date) : now(),
            'reported' =>$request->reported_id,
            'created_by' => Auth::id()
        );
        return $this->create($insert_array);
    }

    public function updates($id)
    {
        $request = request();
        $update_array = array(
            'uom' => decryptId($request->uom),
            'product' =>decryptId($request->product),
            'revision' =>$request->revision,
            'footprint' =>$request->footprint,
            'year' =>$request->year,
            'date' => !empty($request->reported_date) ? DBdatetimeformat($request->reported_date) : now(),
            'reported' =>$request->reported_id,
            'updated_by' => Auth::id()
        );
        return $this->where('id', $id)->update($update_array);
    }
    public function deleterecord($id)
    {
        $update_data = array(
            'status' => 0,
            'trash' => 'YES',
        );
        return $this->where('id', $id)->update($update_data);
    }

    public function exportdata()
    {
        $request = request();
        $search = '';
         $query = $this->select(
            CAR_LCA_REP . '.*',
            DB::raw("CASE WHEN " . CAR_LCA_PRO_MAS . ".status = '0' THEN NULL ELSE " . CAR_LCA_PRO_MAS . ".product END AS product"),
            DB::raw("CASE WHEN " . CAR_LCA_UOM_MAS . ".status = '0' THEN NULL ELSE " . CAR_LCA_UOM_MAS . ".uom END AS uom"),
        );
        $query = $query->leftJoin(CAR_LCA_PRO_MAS, CAR_LCA_REP . '.product', '=', CAR_LCA_PRO_MAS . '.id');
        $query = $query->leftJoin(CAR_LCA_UOM_MAS, CAR_LCA_REP . '.uom', '=', CAR_LCA_UOM_MAS . '.id');
        if ($request->search != null || $request->search != '') {
            $search = $request->search;
            $query->where(function ($query) use ($search) {
              $query->orWhere(CAR_LCA_PRO_MAS . '.product', 'LIKE', '%' . $search . '%')
                    ->orWhere(CAR_LCA_UOM_MAS . '.uom', 'LIKE', '%' . $search . '%')
                    ->orWhere(CAR_LCA_REP . '.footprint', 'LIKE', '%' . $search . '%')
                   ->orWhere(CAR_LCA_REP . '.year', (int) filter_var($search, FILTER_SANITIZE_NUMBER_INT));
            });
            $query->orWhereDate(CAR_LCA_REP . '.created_at', DBdatetimeformat($search));
        }
        $query->orderBy('id', 'DESC');
        return  $query->get();
    }
    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(CAR_LCA_REP));
    }
}
