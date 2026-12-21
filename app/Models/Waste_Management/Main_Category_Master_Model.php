<?php

namespace App\Models\Waste_Management;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Log;


class Main_Category_Master_Model extends Model
{
        use  HasFactory;
        protected $table = WAS_CAT_MAS;
        protected $primaryKey = 'was_main_cat_id';
        protected $fillable = [
            'was_main_un_id',
            'was_main_cat_name',
            'was_main_cat_status',
            'trash',
            'created_by',
            'updated_by',
            'created_at',
            'updated_at'
        ];
        protected $attributes = [
            'was_main_cat_status' => '1',
            'trash' => 'NO',
        ];
        public function list()
        {
            $request = request();
            $query = $this->select('*');
            $org_total =  $query;
            $org_total_counts = $org_total->count();
            $data_count = $query;
            $total_records = $data_count->count();
            $query->orderBy('was_main_cat_id', 'DESC');
            if ($request->filled('length') && $request->length != -1 && is_numeric($request->length)) {
                $query->offset((int)$request->start)->limit((int)$request->length);
            }
            $data = $query->get();
            $datas = array(
                'data' => $data,
                'total_records' => $org_total_counts,
                'filter_records' => $total_records,
            );
            return $datas;
        }
        public function store()
        {
            $inspidUniq = getsequence('waste_category');
            $request = request();
            $insert_array = array(
                'was_main_un_id' =>$inspidUniq,
                'was_main_cat_name' => $request->was_main_cat_name,
                'created_by' => Auth::id()
            );
            return $this->create($insert_array);
        }
        public function updates($was_main_cat_id)
        {
            $request = request();
            $update_array = array(
                'was_main_cat_name' => $request->was_main_cat_name,
                'updated_by' => Auth::id()
            );
            return $this->where('was_main_cat_id', $was_main_cat_id)->update($update_array);
        }
        public function deleterecord($id)
        {
            $update_data = array(
                'was_main_cat_status' => '0',
                'trash' => 'YES',
            );
            return $this->where('was_main_cat_id', $id)->update($update_data);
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
                            ->orWhere('was_main_un_id', 'LIKE', '%' . $search . '%')
                            ->orWhere('was_main_cat_name', 'LIKE', '%' . $search . '%')
                            ->orWhere('created_at', 'LIKE', '%' . $search . '%');
                    });
                }
                $query->orderBy('was_main_cat_id', 'DESC');
                return $query->get();
            } catch (\Exception $e) {
                Log::error('Error in exportdata method: ' . $e->getMessage());
                return collect([]);
            }
        }
        public function UniqueCheck($data)
        {
            if($data)
            {
                return $this->where('was_main_cat_name', $data)->get();
            }
        }
        public function ExistuniqueCheck($data,$id)
        {
            return $this->where('was_main_cat_name',  $data)->where('was_main_cat_id', '!=', $id)->get();
        }
        protected static function booted()
        {
            static::addGlobalScope(new TrashScope(WAS_CAT_MAS));
            static::created(function ($model) {
                $uniqueId = 'WAS-' . str_pad($model->was_main_cat_id, 5, '0', STR_PAD_LEFT);
                $model->update(['was_main_un_id' => $uniqueId]);
            });
        }        
}

