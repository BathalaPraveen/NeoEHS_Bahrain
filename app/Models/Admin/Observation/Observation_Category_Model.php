<?php

namespace App\Models\Admin\Observation;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Log;


class Observation_Category_Model extends Model
{
        use  HasFactory;
        protected $table = MAS_HSE_CAT;
        protected $primaryKey = 'hse_id';
        protected $fillable = [
            'hse_un_id',
            'hse_cat',
            'hse_cat_desc',
            'hse_status',
            'trash',
            'created_by',
            'updated_by',
            'created_at',
            'updated_at'
        ];
        protected $attributes = [
            'hse_status' => '1',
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
            $query->orderBy('hse_id', 'DESC');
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
        public function store()
        {
            $inspidUniq = getsequence('observation_category');
            $request = request();
            $insert_array = array(
                'hse_un_id' =>$inspidUniq,
                'hse_cat' => $request->hse_cat,
                'hse_cat_desc' => $request->hse_cat_desc,
                'created_by' => Auth::id()
            );
            return $this->create($insert_array);
        }
        public function updates($hse_id)
        {
            $request = request();
            $update_array = array(
                'hse_cat' => $request->hse_cat,
                'hse_cat_desc' => $request->hse_cat_desc,
                'updated_by' => Auth::id()
            );
            return $this->where('hse_id', $hse_id)->update($update_array);
        }
        public function deleterecord($id)
        {
            $update_data = array(
                'hse_status' => '0',
                'trash' => 'YES',
            );
            return $this->where('hse_id', $id)->update($update_data);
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
                            ->orWhere('hse_un_id', 'LIKE', '%' . $search . '%')
                            ->orWhere('hse_cat', 'LIKE', '%' . $search . '%')
                            ->orWhere('created_at', 'LIKE', '%' . $search . '%');
                    });
                }
                $query->orderBy('hse_id', 'DESC');
                return $query->get();
            } catch (\Exception $e) {
                Log::error('Error in exportdata method: ' . $e->getMessage());
                return collect([]);
            }
        }
        protected static function booted()
        {
            static::addGlobalScope(new TrashScope(MAS_HSE_CAT));
            static::created(function ($model) {
                $uniqueId = 'HSE-' . str_pad($model->hse_id, 5, '0', STR_PAD_LEFT);
                $model->update(['hse_un_id' => $uniqueId]);
            });
        }
}

