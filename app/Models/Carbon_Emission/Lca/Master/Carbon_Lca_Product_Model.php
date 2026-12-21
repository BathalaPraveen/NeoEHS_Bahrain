<?php

namespace App\Models\Carbon_Emission\Lca\Master;

use Carbon\Carbon;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Carbon_Lca_Product_Model extends Model
{
    use  HasFactory;
    protected $table = CAR_LCA_PRO_MAS;
    protected $primaryKey = 'id';
    protected $fillable = [
        'uom_id',
        'product',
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
            CAR_LCA_PRO_MAS. '.*',
            DB::raw("CASE WHEN " .CAR_LCA_UOM_MAS.".status = '0' THEN NULL ELSE ".CAR_LCA_UOM_MAS.".uom END AS uom")
        );
        $query = $query->leftJoin(CAR_LCA_UOM_MAS, CAR_LCA_PRO_MAS.'.uom_id', '=', CAR_LCA_UOM_MAS .'.id');
        $org_total =  $query;
        $org_total_counts = $org_total->count();
        if ($request->search['value'] != null || $request->search['value'] != '') {
            $search = $request->search['value'];
            $query->where(function ($query) use ($search) {
                $query
                    ->orWhere('product', 'LIKE', '%' . $search . '%')
                    ->orWhere(CAR_LCA_UOM_MAS . '.uom', 'LIKE', '%' . $search . '%');
            });
        }
        if ($request->has('uom_id') && $request->uom_id) {
            $query = $query->where(CAR_LCA_PRO_MAS . '.uom_id', decryptId($request->uom_id));
        }

        $data_count = $query;
        $total_records = $data_count->count();
        $query->orderBy('id', 'DESC');
        if (isset($request->length) && $request->length != -1) {
            $query->offset($request->start ?? 0)->limit($request->length);
        }
        $data = $query->get();
        $datas = array(
            'data' => $data,
            'total_records' => $org_total_counts,
            'filter_records' => $total_records,
        );
        return $datas;
    }
    public function UniqueCheck($product, $uom_id)
    {
        return $this->where('product',  $product)->where('uom_id', $uom_id)->get();
    }

    public function ExistuniqueCheck($product, $uom_id, $id)
    {
         return $this->where('product', $product)
            ->where('uom_id', $uom_id)
            ->where('id','!=', $id)
            ->get();
    }
    public function store()
    {
        $request = request();
        $insert_array = array(
            'uom_id' => decryptId($request->uom_id),
            'product' => $request->product,
            'created_by' => Auth::id()
        );
        return $this->create($insert_array);
    }

    public function updates($id)
    {
        $request = request();
        $update_array = array(
            'uom_id' => decryptId($request->uom_id),
            'product' => $request->product,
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
            CAR_LCA_PRO_MAS. '.*',
            DB::raw("CASE WHEN " .CAR_LCA_UOM_MAS.".status = '0' THEN NULL ELSE ".CAR_LCA_UOM_MAS.".uom END AS uom")
        );
         $query = $query->leftJoin(CAR_LCA_UOM_MAS, CAR_LCA_PRO_MAS.'.uom_id', '=', CAR_LCA_UOM_MAS .'.id');
        if ($request->search != null || $request->search != '') {
            $search = $request->search;
            $query->where(function ($query) use ($search) {
                $query
                   ->orWhere('product', 'LIKE', '%' . $search . '%')
                    ->orWhere(CAR_LCA_UOM_MAS . '.uom', 'LIKE', '%' . $search . '%');
            });
        }
        if ($request->has('uom_id') && $request->uom_id) {
            $query = $query->where(CAR_LCA_PRO_MAS . '.uom_id', decryptId($request->uom_id));
        }

        $query->orderBy('id', 'DESC');
        return  $query->get();
    }
       public function ajaxList($uomId = '', $typeid)
    {
        $query = $this->select('id', 'product')->where('status', 1);
        if ($uomId != '') {
            $query->where('uom_id', $uomId);
        }
        if (!empty($uomId) && !empty($typeid)) {
            $query = $query->where('uom_id', $uomId)->where('status', 1)->orWhere(function ($query) use ($typeid, $uomId) {
                $query->where('uom_id', $uomId)->where('id', $typeid);
            });
        }
        $datas = $query->get();
        $list = [];
        foreach ($datas as $data) {
            $listvalue = [];
            $listvalue['id'] = encryptId($data->id);
            $listvalue['name'] = $data->product;
            $list[] = $listvalue;
        }
        return $list;
    }
    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(CAR_LCA_PRO_MAS));
    }
}
