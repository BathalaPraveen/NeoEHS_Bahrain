<?php

namespace App\Models\Admin\Hira_management;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Log;


class Risk_Master_Model extends Model
{
        use  HasFactory;
        protected $table = HIRA_RISK_RATE;
        protected $primaryKey = 'risk_rate_auto_id';
        protected $fillable = [
            'severity',
            'likelihood',
            'risk_rate',
            'risk_level_col_code',
            'risk_rate_status',
            'trash',
            'created_by',
            'updated_by',
            'created_at',
            'updated_at'
        ];
        protected $attributes = [
            'risk_rate_status' => '1',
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
            $query->orderBy('risk_rate_auto_id', 'DESC');
            if ($request->filled('length') && (int) $request->length !== -1) {
                $query->offset((int) ($request->start ?? 0))->limit((int) $request->length);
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

            $request = request();
            $insert_array = array(
                'severity' => $request->severity,
                'likelihood' => $request->likelihood,
                'risk_rate' => $request->risk_rate,
                'risk_level_col_code' => $request->risk_level_col_code,
                'created_by' => Auth::id()
            );
            return $this->create($insert_array);
        }
        public function updates($hse_id)
        {
            $request = request();
            $update_array = array(
                'severity' => $request->severity,
                'likelihood' => $request->likelihood,
                'risk_rate' => $request->risk_rate,
                'risk_level_col_code' => $request->risk_level_col_code,
                'updated_by' => Auth::id()
            );
            return $this->where('risk_rate_auto_id', $hse_id)->update($update_array);
        }
        public function deleterecord($id)
        {
            $update_data = array(
                'risk_rate_status' => '0',
                'trash' => 'YES',
            );
            return $this->where('risk_rate_auto_id', $id)->update($update_data);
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
                            ->orWhere('severity', 'LIKE', '%' . $search . '%')
                            ->orWhere('likelihood', 'LIKE', '%' . $search . '%')
                            ->orWhere('created_at', 'LIKE', '%' . $search . '%');
                    });
                }
                $query->orderBy('risk_rate_auto_id', 'DESC');
                return $query->get();
            } catch (\Exception $e) {
                Log::error('Error in exportdata method: ' . $e->getMessage());
                return collect([]);
            }
        }
        protected static function booted()
        {
            static::addGlobalScope(new TrashScope(HIRA_RISK_RATE));
        }
}

