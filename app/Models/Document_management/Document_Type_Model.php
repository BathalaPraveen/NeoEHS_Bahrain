<?php

namespace App\Models\Document_management;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Log;


class Document_Type_Model extends Model
{
        use  HasFactory;
        protected $table = DOC_TYP_MAS;
        protected $primaryKey = 'doc_document_id';
        protected $fillable = [
            'doc_un_id',
            'doc_document_type',
            'doc_document_status',
            'trash',
            'created_by',
            'updated_by',
            'created_at',
            'updated_at'
        ];
        protected $attributes = [
            'doc_document_status' => '1',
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
            $query->orderBy('doc_document_id', 'DESC');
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
            $inspidUniq = getsequence('document_type');
            $request = request();
            $insert_array = array(
                'doc_un_id' =>$inspidUniq,
                'doc_document_type' => $request->doc_document_type,
                'created_by' => Auth::id()
            );
            return $this->create($insert_array);
        }
        public function updates($hse_id)
        {
            $request = request();
            $update_array = array(
                'doc_document_type' => $request->doc_document_type,
                'updated_by' => Auth::id()
            );
            return $this->where('doc_document_id', $hse_id)->update($update_array);
        }
        public function deleterecord($id)
        {
            $update_data = array(
                'doc_document_status' => '0',
                'trash' => 'YES',
            );
            return $this->where('doc_document_id', $id)->update($update_data);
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
                            ->orWhere('doc_un_id', 'LIKE', '%' . $search . '%')
                            ->orWhere('doc_document_type', 'LIKE', '%' . $search . '%')
                            ->orWhere('created_at', 'LIKE', '%' . $search . '%');
                    });
                }
                $query->orderBy('doc_document_id', 'DESC');
                return $query->get();
            } catch (\Exception $e) {
                Log::error('Error in exportdata method: ' . $e->getMessage());
                return collect([]);
            }
        }
         public function UniqueCheck($data)
    {
        return $this->where('doc_document_type',  $data)->get();
    }

    public function ExistuniqueCheck($data, $id)
    {
        return $this->where('doc_document_type',  $data)
            ->where('doc_document_id', '!=', $id)
            ->get();
    }
        protected static function booted()
        {
            static::addGlobalScope(new TrashScope(DOC_TYP_MAS));
            static::created(function ($model) {
                $uniqueId = 'DOC-' . str_pad($model->doc_document_id, 5, '0', STR_PAD_LEFT);
                $model->update(['doc_un_id' => $uniqueId]);
            });
        }
}

