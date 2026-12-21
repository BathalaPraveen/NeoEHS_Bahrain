<?php

namespace App\Models\Waste_Management;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Log;
use Exception;


class Waste_Type_Master_Model extends Model
{
        use  HasFactory;
        protected $table = WAS_TYP_MAS;
        protected $primaryKey = 'was_waste_type_id';
        protected $fillable = [
            'was_waste_un_id',
            'was_waste_type_category',
            'was_waste_type_subcategory',
            'was_waste_type_name',
            'was_waste_type_status',
            'trash',
            'created_by',
            'updated_by',
            'created_at',
            'updated_at'
        ];
        protected $attributes = [
            'was_waste_type_status' => '1',
            'trash' => 'NO',
        ];
        public function list()
        {
            $request = request();
            $query = DB::table(WAS_TYP_MAS)
                ->select(
                    WAS_TYP_MAS . '.was_waste_type_category',
                    WAS_TYP_MAS . '.was_waste_type_subcategory',
                    DB::raw("
                        MAX(CASE
                            WHEN " . WAS_CAT_MAS . ".was_main_cat_status = '0'
                            THEN NULL
                            ELSE " . WAS_CAT_MAS . ".was_main_cat_name
                        END) AS was_main_cat_name
                    "),
                    DB::raw("
                        MAX(CASE
                            WHEN " . WAS_SUB_CAT_MAS . ".was_sub_cat_status = '0'
                            THEN NULL
                            ELSE " . WAS_SUB_CAT_MAS . ".was_sub_cat_name
                        END) AS was_sub_cat_name
                    "),
                    DB::raw('MAX(' . WAS_TYP_MAS . '.created_at) as created_at'),
                    DB::raw('GROUP_CONCAT(' . WAS_TYP_MAS . '.was_waste_type_name
                            ORDER BY ' . WAS_TYP_MAS . '.was_waste_type_id SEPARATOR ", ") as was_waste_type_name')
                )
                ->leftJoin(WAS_CAT_MAS, WAS_CAT_MAS . '.was_main_cat_id', '=', WAS_TYP_MAS . '.was_waste_type_category')
                ->leftJoin(WAS_SUB_CAT_MAS, WAS_SUB_CAT_MAS . '.was_sub_cat_id', '=', WAS_TYP_MAS . '.was_waste_type_subcategory')
                ->where(WAS_TYP_MAS . '.trash', 'NO')
                ->groupBy(
                    WAS_TYP_MAS . '.was_waste_type_category',
                    WAS_TYP_MAS . '.was_waste_type_subcategory'
                );

            $query->orderBy(WAS_TYP_MAS .'.was_waste_type_category', 'DESC');
            if ($request->filled('length') && $request->length != -1 && is_numeric($request->length)) {
                $query->offset((int)$request->start)->limit((int)$request->length);
            }
            $data = $query->get();

            $org_total = clone $query;
            $org_total_counts = $data->count();
            $data_count = clone $query;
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
                $subCategoryId = $request->sub_category_id;
                $wasteTypes = $request->waste_type;
                $createdBy = Auth::id();
                foreach ($wasteTypes as $type) {
                    $wasteName = $type['name'];
                    $inspidUniq = getsequence('was_waste_type_master');
                    $insert_array = [
                        'was_waste_un_id' => $inspidUniq,
                        'was_waste_type_category' => $mainCategoryId,
                        'was_waste_type_subcategory' => $subCategoryId,
                        'was_waste_type_name' => $wasteName,
                        'created_by'=>$createdBy
                    ];
                    $this->create($insert_array);
                }
                return redirect()->back()->with('success', 'Waste types inserted successfully.');
        }
     public function updates($id)
        {
            try {
                $request = request();
                $mainCategoryId = decryptId($request->main_category_id);
                $subCategoryId = $request->sub_category_id; // Decrypt if needed
                $wasteTypes = $request->waste_type;
                $createdBy = Auth::id();
                foreach ($wasteTypes as $type) {
                    $wasteName = trim($type['name']);
                    if (empty($wasteName)) {
                        continue;
                    }
                    $existing = $this->where('was_waste_type_name', $wasteName)
                        ->where(function($query) use ($mainCategoryId, $subCategoryId) {
                            $query->where('was_waste_type_category', '!=', $mainCategoryId)
                                ->orWhere('was_waste_type_subcategory', '!=', $subCategoryId);
                        })
                        ->first();
                    if ($existing) {
                        // Name exists in different category - skip or handle differently
                        continue;
                    }
                    $insert_array = [
                        'was_waste_un_id' => getsequence('was_waste_type_master'),
                        'was_waste_type_category' => $mainCategoryId,
                        'was_waste_type_subcategory' => $subCategoryId,
                        'was_waste_type_name' => $wasteName,
                        'created_by' => $createdBy,
                        'updated_at' => now() // Track update time
                    ];

                    // If ID exists in request, update that record
                    if (!empty($type['id'])) {
                        $id = decryptId($type['id']);
                        $this->where('was_waste_type_id', $id)->update($insert_array);
                    } else {
                        // Otherwise create new record
                        $this->create($insert_array);
                    }
                }
                return redirect()->back()->with('success', 'Waste types updated successfully.');
            } catch (Exception $e) {
                return redirect()->back()->with('error', 'Failed to update waste types. Please try again.');
            }
        }
        public function deleterecord($category_id,$subcategory_id)
        {
            $update_data = array(
                'was_waste_type_status' => '0',
                'trash' => 'YES',
            );
            return $this->where('was_waste_type_category', $category_id)->where('was_waste_type_subcategory', $subcategory_id)->update($update_data);
        }
        public function exportdata()
        {
            try {
            $request = request();
            $query = DB::table(WAS_TYP_MAS)
                ->select(
                    WAS_TYP_MAS . '.was_waste_type_category',
                    WAS_TYP_MAS . '.was_waste_type_subcategory',
                    DB::raw("
                        MAX(CASE
                            WHEN " . WAS_CAT_MAS . ".was_main_cat_status = '0'
                            THEN NULL
                            ELSE " . WAS_CAT_MAS . ".was_main_cat_name
                        END) AS was_main_cat_name
                    "),
                    DB::raw("
                        MAX(CASE
                            WHEN " . WAS_SUB_CAT_MAS . ".was_sub_cat_status = '0'
                            THEN NULL
                            ELSE " . WAS_SUB_CAT_MAS . ".was_sub_cat_name
                        END) AS was_sub_cat_name
                    "),
                    DB::raw('MAX(' . WAS_TYP_MAS . '.created_at) as created_at'),
                    DB::raw('GROUP_CONCAT(' . WAS_TYP_MAS . '.was_waste_type_name
                            ORDER BY ' . WAS_TYP_MAS . '.was_waste_type_id SEPARATOR ", ") as was_waste_type_name')
                )
                ->leftJoin(WAS_CAT_MAS, WAS_CAT_MAS . '.was_main_cat_id', '=', WAS_TYP_MAS . '.was_waste_type_category')
                ->leftJoin(WAS_SUB_CAT_MAS, WAS_SUB_CAT_MAS . '.was_sub_cat_id', '=', WAS_TYP_MAS . '.was_waste_type_subcategory')
                ->where(WAS_TYP_MAS . '.trash', 'NO')
                ->groupBy(
                    WAS_TYP_MAS . '.was_waste_type_category',
                    WAS_TYP_MAS . '.was_waste_type_subcategory'
                );

            $org_total = clone $query;
            $org_total_counts = $org_total->count();
            $data_count = clone $query;
            $total_records = $data_count->count();

            $query->orderBy(WAS_TYP_MAS .'.was_waste_type_category', 'DESC');
            return $query->get();
            } catch (Exception $e) {
                Log::error('Error in exportdata method: ' . $e->getMessage());
                return collect([]);
            }
        }
        public function deleterecordtype($id)
        {
            $update_data = array(
                'was_waste_type_status' => '0',
                'trash' => 'YES',
            );
            return $this->where('was_waste_type_id', $id)->update($update_data);
        }
        protected static function booted()
        {
            static::addGlobalScope(new TrashScope(WAS_TYP_MAS));
            static::created(function ($model) {
                $uniqueId = 'WAS-TYPE' . str_pad($model->was_sub_cat_id, 5, '0', STR_PAD_LEFT);
                $model->update(['was_sub_un_id' => $uniqueId]);
            });
        }
}

