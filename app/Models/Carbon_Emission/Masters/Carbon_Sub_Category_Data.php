<?php

namespace App\Models\Carbon_Emission\Masters;

use Illuminate\Database\Eloquent\Model;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Log;
use Exception;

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
        'updated_at'
    ];
    protected $attributes = [
        'status' => '1',
        'trash' => 'NO',
    ];
   public function list()
    { 
        CAR_CAT_MAS .'as cat'
        $request = request();
        $query = $this->select('cat.category', 'master_insp_subcategory.id', 'master_insp_subcategory.created_at', 'master_insp_subcategory.subcategory as subcategory', DB::raw('GROUP_CONCAT(master_insp_subcategorydata.subcategorydata ORDER BY master_insp_subcategorydata.subcategorydata ASC) as subcategorydata'));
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
        if ($request->length != -1) {
            $query->offset($request->start)->limit($request->length);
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
        $insert_array = array(
            'category' => $request->category,
            'created_by' => Auth::id()
        );
        return $this->create($insert_array);
    }
    public function updates($id)
    {
        $request = request();
        $update_array = array(
            'category' => $request->edit_category,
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
            $query = $this->select('*');
            if (!empty($request->search)) {
                $search = $request->search;
                $query->where(function ($query) use ($search) {
                    $query
                        ->orWhere('category', 'LIKE', '%' . $search . '%')
                        ->orWhere('created_at', 'LIKE', '%' . $search . '%');
                });
            }
            $query->orderBy('id', 'DESC');
            return $query->get();
        } catch (Exception $e) {
            Log::error('Error in exportdata method: ' . $e->getMessage());
            return collect([]);
        }
    }
    public function UniqueCheck($data)
    {
        return $this->where('category',  $data)->get();
    }

    public function ExistuniqueCheck($data, $id)
    {
        return $this->where('category',  $data)
            ->where('id', '!=', $id)
            ->get();
    }
    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(CAR_CAT_MAS));
    }
}
