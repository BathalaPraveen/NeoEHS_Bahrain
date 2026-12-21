<?php

namespace App\Models\Waste_Management;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\Exceptions\Exception;


class Sub_Category_Master_Model extends Model
{
        use  HasFactory;
        protected $table = WAS_SUB_CAT_MAS;
        protected $primaryKey = 'was_sub_cat_id';
        protected $fillable = [
            'was_sub_un_id',
            'was_cat_id',
            'was_sub_cat_name',
            'was_sub_cat_status',
            'trash',
            'created_by',
            'updated_by',
            'created_at',
            'updated_at'
        ];
        protected $attributes = [
            'was_sub_cat_status' => '1',
            'trash' => 'NO',
        ];
        public function list()
        {
            $request = request();
            $query = DB::table(WAS_SUB_CAT_MAS)
            ->select(
                WAS_SUB_CAT_MAS . '.was_cat_id',
                DB::raw("MAX(CASE WHEN " . WAS_CAT_MAS . ".was_main_cat_status = '0'THEN NULL ELSE " . WAS_CAT_MAS . ".was_main_cat_name END) AS was_main_cat_name"),
                DB::raw('MAX(' . WAS_SUB_CAT_MAS . '.created_at) as created_at'),
                DB::raw('GROUP_CONCAT(DISTINCT ' . WAS_SUB_CAT_MAS . '.was_sub_cat_name
                        ORDER BY ' . WAS_SUB_CAT_MAS . '.was_sub_cat_id SEPARATOR ", ") as subcategories')
            )
            ->leftJoin(WAS_CAT_MAS, WAS_SUB_CAT_MAS . '.was_cat_id', '=', WAS_CAT_MAS . '.was_main_cat_id')
            ->where(WAS_SUB_CAT_MAS . '.trash', 'NO')
            ->groupBy(WAS_SUB_CAT_MAS . '.was_cat_id')
            ->orderByDesc(WAS_SUB_CAT_MAS . '.was_cat_id');

            $query->orderBy(WAS_SUB_CAT_MAS .'.was_cat_id', 'DESC');

            if ($request->filled('length') && $request->length != -1 && is_numeric($request->length)) {
                $query->offset((int)$request->start)->limit((int)$request->length);
            }

            $data = $query->get();
            // dd($query->toRawSql());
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
            $mainCategoryId = decryptId($request->main_category_id);
            $inspidUniq = getsequence('waste_subcategory');
            $createdSubcategories = [];

            foreach ($request->sub_categories as $subCategory) {
                $insert_array = [
                    'was_sub_un_id' => $inspidUniq,
                    'was_cat_id' => $mainCategoryId,
                    'was_sub_cat_name' => $subCategory['name'],
                    'created_by' => Auth::id()
                ];

                $createdSubcategories[] = $this->create($insert_array);
                $inspidUniq = getsequence('waste_subcategory'); // Get new sequence for next record
            }

            return $createdSubcategories;
        }


        public function updates($was_sub_cat_id)
        {
            $request = request();
            try {
            DB::beginTransaction();
            $mainCategoryId = decryptId($request->main_category_id);
            $inspidUniq = getsequence('waste_subcategory');
            $createdSubcategories = [];
            $updatedSubcategories = [];
            foreach ($request->sub_categories as $subCategory) {
                $data = [
                    'was_sub_un_id' => $inspidUniq,
                    'was_cat_id' => $mainCategoryId,
                    'was_sub_cat_name' => $subCategory['name'],
                    'created_by' => Auth::id()
                ];
                // Check if this is an update (has ID) or new record
                if (!empty($subCategory['id'])) {
                    $subCategoryId = $subCategory['id'];
                    $updated = $this->find($subCategoryId)->update($data);
                    $updatedSubcategories[] = $updated;
                } else {
                    $createdSubcategories[] = $this->create($data);
                }
                $inspidUniq = getsequence('waste_subcategory');
            }
            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'Subcategories processed successfully',
                'created' => $createdSubcategories,
                'updated' => $updatedSubcategories
            ]);
            } catch (Exception $e) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Error processing subcategories',
                    'error' => $e->getMessage()
                ], 500);
        }
        }
        public function deleterecord($id)
        {
            $update_data = array(
                'was_sub_cat_status' => '0',
                'trash' => 'YES',
            );
            return $this->where('was_cat_id', $id)->update($update_data);
        }
        public function deleterecordsub($id)
        {
            $update_data = array(
                'was_sub_cat_status' => '0',
                'trash' => 'YES',
            );
            return $this->where('was_sub_cat_id', $id)->update($update_data);
        }
        public function exportdata()
        {
            try {
                $request = request();
                $search = $request->search ?? '';
            $query = DB::table(WAS_SUB_CAT_MAS)
                ->select(
                    WAS_SUB_CAT_MAS . '.was_cat_id',
                    DB::raw("MAX(CASE WHEN " . WAS_CAT_MAS . ".was_main_cat_status = '0'THEN NULL ELSE " . WAS_CAT_MAS . ".was_main_cat_name END) AS was_main_cat_name"),
                    DB::raw('MAX(' . WAS_SUB_CAT_MAS . '.created_at) as created_at'),
                    DB::raw('GROUP_CONCAT(DISTINCT ' . WAS_SUB_CAT_MAS . '.was_sub_cat_name
                                ORDER BY ' . WAS_SUB_CAT_MAS . '.was_sub_cat_id SEPARATOR ", ") as subcategories')
                )
                ->leftJoin(WAS_CAT_MAS, WAS_SUB_CAT_MAS . '.was_cat_id', '=', WAS_CAT_MAS . '.was_main_cat_id')
                ->where(WAS_SUB_CAT_MAS . '.trash', 'NO');

                if (!empty($search)) {
                    $query->where(function($q) use ($search) {
                        $q->where(WAS_SUB_CAT_MAS .'.was_sub_un_id', 'LIKE', '%'.$search.'%')
                          ->orWhere(WAS_SUB_CAT_MAS .'.was_sub_cat_name', 'LIKE', '%'.$search.'%')
                          ->orWhere(WAS_SUB_CAT_MAS .'.created_at', 'LIKE', '%'.$search.'%');
                    });
                }

                $query->groupBy(WAS_SUB_CAT_MAS . '.was_cat_id')
                ->orderByDesc(WAS_SUB_CAT_MAS . '.was_cat_id');

                return $query->get();
            }
            catch (Exception $e) {
                Log::error('Error in exportdata method: ' . $e->getMessage());
                return collect([]);
            }
        }
        protected static function booted()
        {
            static::addGlobalScope(new TrashScope(WAS_SUB_CAT_MAS));
            static::created(function ($model) {
                $uniqueId = 'WAS-SUB' . str_pad($model->was_sub_cat_id, 5, '0', STR_PAD_LEFT);
                $model->update(['was_sub_un_id' => $uniqueId]);
            });
        }
}

