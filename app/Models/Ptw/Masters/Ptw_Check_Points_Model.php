<?php

namespace App\Models\Ptw\Masters;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Exception;

class Ptw_Check_Points_Model extends Model
{
    use HasFactory;
    protected $table = PTW_SUB_CAT;
    protected $fillable = [
        'id',
        'subcatdata_un_id',
        'fk_cat_id',
        'fk_subcat_id',
        'subcategorydata',
        'required_status',
        'subcategorydata_status',
        'trash',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at'
    ];

    protected $attributes = [
        'subcategorydata_status' => '1',
        'trash' => 'NO'
    ];

    public function list()
    {
        $request = request();

        $query = DB::table(PTW_SUB_CAT)
            ->leftJoin(PTW_CAT, PTW_SUB_CAT . '.fk_cat_id', '=', PTW_CAT . '.id')
            ->where(PTW_SUB_CAT . '.subcategorydata_status', '1')
            ->where(PTW_SUB_CAT . '.trash', 'NO')
            ->select(
                PTW_SUB_CAT . '.fk_cat_id as id',
                PTW_CAT . '.category',
                DB::raw(
                    'GROUP_CONCAT(
                        ' . PTW_SUB_CAT . '.subcategorydata
                        ORDER BY ' . PTW_SUB_CAT . '.id
                        SEPARATOR ", "
                    ) as check_points'
                ),
                DB::raw('MAX(' . PTW_SUB_CAT . '.created_at) as created_at')
            )
            ->groupBy(
                PTW_SUB_CAT . '.fk_cat_id',
                PTW_CAT . '.category'
            )
            ->orderBy(PTW_SUB_CAT . '.fk_cat_id', 'DESC');

        // Category filter (Search dropdown)
        if (!empty($request->category)) {
            $query->where(PTW_SUB_CAT . '.fk_cat_id', decryptId($request->category));
        }

        // Pagination (DataTables)
        if ($request->length != -1) {
            $query->offset($request->start)
                ->limit($request->length);
        }

        $data = $query->get();

        return [
            'data'            => $data,
            'total_records'   => $data->count(),
            'filter_records'  => $data->count(),
        ];
    }

    public function store()
    {
        $request = request();
        $categoryId = decryptId($request->category);
        $subcategorydatas = $request->subcategorydata;

        foreach ($subcategorydatas as $row) {
            // Generate unique subcat ID
            $subidUniq = uniqueIntRefId('SUBCATDATA', PTW_SUB_CAT, 'subcatdata_un_id');
            $insert_array = [
                'subcatdata_un_id'   => $subidUniq,
                'fk_cat_id'     => $categoryId,
                'subcategorydata'    => $row['text'],
                'required_status'    => $row['required'],
                'created_by'         => Auth::id(),
            ];
            $this->create($insert_array);
        }
        return true;
    }

    public function updates()
    {
        $request = request();
        $categoryId = decryptId($request->category);
        $rows = $request->subcategorydata ?? [];
        foreach ($rows as $row) {
            // EXISTING ROW → UPDATE
            if (!empty($row['id'])) {

                $id = decryptId($row['id']);
                $update_array = [
                    'subcategorydata' => $row['text'],
                    'required_status' => $row['required'],
                    'updated_by'      => Auth::id(),
                ];
                $this->where('id', $id)->update($update_array);
            }
            // NEW ROW → INSERT
            else {
                $subidUniq = uniqueIntRefId(
                    'SUBCATDATA',
                    PTW_SUB_CAT,
                    'subcatdata_un_id'
                );
                $insert_array = [
                    'subcatdata_un_id' => $subidUniq,
                    'fk_cat_id'        => $categoryId,
                    'subcategorydata'  => $row['text'],
                    'required_status'  => $row['required'],
                    'created_by'       => Auth::id(),
                ];
                $this->create($insert_array);
            }
        }
        return true;
    }

    public function deleterecord($id)
    {
        $update_data = array(
            'subcategorydata_status' => '0',
            'trash' => 'YES',
        );
        return $this->where('fk_cat_id', $id)->update($update_data);
    }

    public function deletesinglerecord($id)
    {
        $update_data = array(
            'subcategorydata_status' => '0',
            'trash' => 'YES',
        );
        return $this->where('id', $id)->update($update_data);
    }
    public function find($subcategory_id)
    {
        try {
            $query = $this->select('*')
                ->where('fk_subcategory_id', '=', $subcategory_id)
                ->get();
            return $query;
        } catch (Exception $e) {
            Log::error('Error in find method: ' . $e->getMessage());
            return collect([]);
        }
    }

    public function exportdata()
    {
        try {
            $request = request();
            $query = DB::table(PTW_SUB_CAT)
                ->leftJoin(PTW_CAT, PTW_SUB_CAT . '.fk_cat_id', '=', PTW_CAT . '.id')
                ->where(PTW_SUB_CAT . '.subcategorydata_status', '1')
                ->where(PTW_SUB_CAT . '.trash', 'NO')
                ->select(
                    PTW_SUB_CAT . '.fk_cat_id as id',
                    PTW_CAT . '.category',
                    DB::raw(
                        'GROUP_CONCAT(
                        ' . PTW_SUB_CAT . '.subcategorydata
                        ORDER BY ' . PTW_SUB_CAT . '.id
                        SEPARATOR ", "
                    ) as check_points'
                    ),
                    DB::raw('MAX(' . PTW_SUB_CAT . '.created_at) as created_at')
                )
                ->groupBy(
                    PTW_SUB_CAT . '.fk_cat_id',
                    PTW_CAT . '.category'
                )
                ->orderBy(PTW_SUB_CAT . '.fk_cat_id', 'DESC');

            // Category filter (Search dropdown)
            if (!empty($request->category)) {
                $query->where(PTW_SUB_CAT . '.fk_cat_id', decryptId($request->category));
            }

            return $query->get();
        } catch (Exception $e) {
            Log::error('Error in exportdata method: ' . $e->getMessage());
            return collect([]);
        }
    }

    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(PTW_SUB_CAT));
    }
}
