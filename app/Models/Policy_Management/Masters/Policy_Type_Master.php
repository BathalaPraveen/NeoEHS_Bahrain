<?php
namespace App\Models\Policy_Management\Masters;
use Illuminate\Database\Eloquent\Model;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Exception;
class Policy_Type_Master extends Model
{
    use  HasFactory;
    protected $table = POLI_TYP;
    protected $primaryKey = 'id';
    protected $fillable = [
        'category',
        'policy_type',
        'status',
        'trash',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at'
    ];
    protected $attributes = [
        'status' => '1',
        'trash' => 'NO',
    ];
     public function list()
    {
        $request = request();
        $search = '';
        $query = $this->select(
            POLI_TYP . '.*',
            DB::raw("CASE WHEN " . POLI_CAT . ".status = '0' THEN NULL ELSE " . POLI_CAT . ".category END AS category"),
        );
        $query = $query->leftJoin(POLI_CAT, POLI_TYP . '.category', '=', POLI_CAT . '.id');
        $org_total =  $query;
        $org_total_counts = $org_total->count();
         if (!empty($request->search['value'])) {
            $search = $request->search['value'];
            $query->where(function ($query) use ($search) {
                $query->orWhere(POLI_CAT . '.category', 'LIKE', '%' . $search . '%')
                    ->orWhere(POLI_TYP . '.policy_type', 'LIKE', '%' . $search . '%');
            });
        }
        if ($request->has('category') && $request->category) {
            $query->where(POLI_TYP . '.category', decryptId($request->category));
        }
        $data_count = $query;
        $total_records = $data_count->count();
        $query->orderBy('id', 'DESC');
        if ($request->length != -1) {
            $query->offset($request->start)->limit($request->length);
        }
        $data = $query->get();
        $datas = array(
            'data' => $data,
            'total_records' => $org_total_counts,
            'filter_records' => $total_records,
        );
        return $datas;
    }
    public function UniqueCheck($policy_type, $category)
    {
        return $this->where('policy_type',  $policy_type)->where('category', $category)->get();
    }
    public function ExistuniqueCheck($policy_type, $category, $id)
    {
         return $this->where('policy_type', $policy_type)
            ->where('category', $category)
            ->where('id','!=', $id)
            ->get();
    }
    public function store()
    {
        $request = request();
        $insert_array = array(
            'category' => decryptId($request->category),
            'policy_type' => $request->policy_type,
            'created_by' => Auth::id()
        );
        return $this->create($insert_array);
    }
       public function updates($id)
    {
        $request = request();
        $update_array = array(
            'category' => decryptId($request->edit_category),
            'policy_type' => $request->edit_policy_type,
            'updated_by' => Auth::id()
        );
        return $this->where('id', $id)->update($update_array);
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
        $search = '';
        $query = $this->select(
            POLI_TYP . '.*',
            DB::raw("CASE WHEN " . POLI_CAT . ".status = '0' THEN NULL ELSE " . POLI_CAT . ".category END AS category"),
        );
        $query = $query->leftJoin(POLI_CAT, POLI_TYP . '.category', '=', POLI_CAT . '.id');
        $org_total =  $query;
        $org_total_counts = $org_total->count();
         if (!empty($request->search['value'])) {
            $search = $request->search['value'];
            $query->where(function ($query) use ($search) {
                $query->orWhere(POLI_CAT . '.category', 'LIKE', '%' . $search . '%')
                    ->orWhere(POLI_TYP . '.policy_type', 'LIKE', '%' . $search . '%');
            });
        }
        if ($request->has('category') && $request->category) {
            $query->where(POLI_TYP . '.category', decryptId($request->category));
        }
            $query->orderBy('id', 'DESC');
            return $query->get();
        } catch (Exception $e) {
            Log::error('Error in exportdata method: ' . $e->getMessage());
            return collect([]);
        }
    }
     public function ajaxList($categoryId = '', $typeid)
    {
        $query = $this->select('id', 'policy_type')->where('status', 1);
        if ($categoryId != '') {
            $query->where('category', $categoryId);
        }
        if (!empty($categoryId) && !empty($typeid)) {
            $query = $query->where('category', $categoryId)->where('status', 1)->orWhere(function ($query) use ($typeid, $categoryId) {
                $query->where('category', $categoryId)->where('id', $typeid);
            });
        }
        $datas = $query->get();
        $list = [];
        foreach ($datas as $data) {
            $listvalue = [];
            $listvalue['id'] = encryptId($data->id);
            $listvalue['name'] = $data->policy_type;
            $list[] = $listvalue;
        }
        return $list;
    }
    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(POLI_TYP));
    }
}
