<?php

namespace App\Models\Carbon_Emission\Masters;

use App\Scopes\TrashScope;
use Exception;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;


class Carbon_Particular_Model extends Model
{
    use  HasFactory;
    protected $table = CAR_PAT_MAS;
    protected $primaryKey = 'id';
    protected $fillable = [
        'category_id',
        'subcategory_id',
        'subcategorydata_id',
        'country_id',
        'state_id',
        'particular',
        'uom',
        'ef_value',
        'ch_ef_value',
        'n_ef_value',
        'mt_value',
        'gj_value',
        'usd_value',
        'db_value',
        'activity_value',
        'description',
        'status',
        'created_by',
        'updated_by',
    ];
    protected $attributes = [
        'status' => '1',
        'trash' => 'NO',
    ];
    public function list()
    {
        $request = request();

        $query = $this->from(CAR_PAT_MAS . ' as a')
            ->select(
                'a.*',
                'cat.category',
                'subcat.subcategory',
                'subcatdata.subcategorydata',
                'country.country',
                'state.location'
            )
            ->leftJoin(CAR_CAT_MAS . ' as cat', 'cat.id', '=', 'a.category_id')
            ->leftJoin(CAR_SUBCAT_MAS . ' as subcat', 'subcat.id', '=', 'a.subcategory_id')
            ->leftJoin(CAR_SUBDATA_MAS . ' as subcatdata', 'subcatdata.id', '=', 'a.subcategorydata_id')
            ->leftJoin(CAR_CONTR_MAS . ' as country', 'country.id', '=', 'a.country_id')
            ->leftJoin(CAR_LOC_MAS . ' as state', 'state.id', '=', 'a.state_id')
            ->where('a.status', '!=', '0')
            ->orderBy('a.id', 'DESC');



        $data = $query->get();

        $datas = [
            'data' => $data,
            'total_records' => $data->count(),
            'filter_records' => $data->count(),
        ];

        return $datas;
    }

    public function store()
    {
        $request = request();

        $insert_array = [
            'category_id'        => decryptId($request->category),
            'subcategory_id'     => $request->subcategory,
            'subcategorydata_id' => $request->subcategorydata,
            'country_id'         => decryptId($request->country),
            'state_id'           => $request->location,

            'particular'            => $request->particular,
            'uom'                 => decryptId($request->uom),

            'ef_value'              => $request->ef_value,
            'ch_ef_value'           => $request->ch_ef_value,
            'n_ef_value'            => $request->n_ef_value,
            'db_value'              => $request->db_value,
            'activity_value'        => $request->activity_value,
            'description'           => $request->description,
            'mt_value' =>  $request->mt_value,
            'gj_value' =>  $request->gj_value,
            'usd_value' =>  $request->usd_value,
            'created_by'            => Auth::id(),
        ];


        $this->create($insert_array);

        return true;
    }

    public function edit($subcategory_id)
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


    public function updates()
    {
        $request = request();
        $id = decryptId($request->id);
        $update_array = [
            'category_id'        => decryptId($request->category),
            'subcategory_id'     => $request->subcategory,
            'subcategorydata_id' => $request->subcategorydata,
            'country_id'         => decryptId($request->country),
            'state_id'           => $request->location,

            'particular'            => $request->particular,
            'uom'                => decryptId($request->uom),

            'ef_value'              => $request->ef_value,
            'ch_ef_value'           => $request->ch_ef_value,
            'n_ef_value'            => $request->n_ef_value,

            'db_value'              => $request->db_value,
            'activity_value'        => $request->activity_value,
            'description'           => $request->description,
            'mt_value' =>  $request->mt_value,
            'gj_value' =>  $request->gj_value,
            'usd_value' =>  $request->usd_value,

            'created_by'            => Auth::id(),
        ];

        $data = $this->where('id', $id)->update($update_array);
        return $data;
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

            $query = $this->from(CAR_PAT_MAS . ' as a')
                ->select(
                    'a.*',
                    'cat.category',
                    'subcat.subcategory',
                    'subcatdata.subcategorydata',
                    'country.country',
                    'state.location'
                )
                ->leftJoin(CAR_CAT_MAS . ' as cat', 'cat.id', '=', 'a.category_id')
                ->leftJoin(CAR_SUBCAT_MAS . ' as subcat', 'subcat.id', '=', 'a.subcategory_id')
                ->leftJoin(CAR_SUBDATA_MAS . ' as subcatdata', 'subcatdata.id', '=', 'a.subcategorydata_id')
                ->leftJoin(CAR_CONTR_MAS . ' as country', 'country.id', '=', 'a.country_id')
                ->leftJoin(CAR_LOC_MAS . ' as state', 'state.id', '=', 'a.state_id')
                ->where('a.status', '!=', '0')
                ->orderBy('a.id', 'DESC');
            return $query->get();
        } catch (Exception $e) {
            Log::error('Error in exportdata method: ' . $e->getMessage());
            return collect([]);
        }
    }

    protected static function booted()
    {
        static::addGlobalScope('trash', function ($builder) {
            $from = $builder->getQuery()->from;
            if (strpos($from, ' as ') !== false) {
                $parts = explode(' as ', $from);
                $alias = trim($parts[1]);
                $builder->where($alias . '.trash', 'NO');
            } else {
                $builder->where(CAR_PAT_MAS . '.trash', 'NO');
            }
        });
    }

    // Monthly Report Data
    public function getscope1data()
    {
        try {
            $request = request();

            $country_id = $request->country;
            $state_value = $request->location;
            $start_date = $request->start_date;

            $state_id = ($state_value == 'all') ? '' : $state_value;

            $from_date_sql = null;
            $to_date_sql = null;

            if (!empty($start_date)) {
                $from_date_sql = \DateTime::createFromFormat('Y', $start_date)->format('Y-04-01');
                $end_date = $start_date + 1;
                $to_date_sql = \DateTime::createFromFormat('Y', $end_date)->format('Y-03-31');
            }

            $query = $this->from(CAR_PAT_MAS . ' as p')
                ->select(
                    'p.id',
                    'p.particular',
                    'b.category',
                    'c.subcategory',
                    'd.subcategorydata',
                    'e.country',
                    'f.location',
                    'a.overall_result'
                )
                ->selectRaw('
                CASE 
                    WHEN a.from_date IS NOT NULL AND a.from_date != "" 
                    THEN MONTH(STR_TO_DATE(SUBSTRING_INDEX(a.from_date, " to ", 1), "%Y-%m-%d"))
                    ELSE NULL
                END as month
            ')
                ->leftJoin(USAGE . ' as a', function ($join) use ($country_id, $state_id, $from_date_sql, $to_date_sql) {
                    $join->on('p.id', '=', 'a.particular')
                        ->where('a.category_id', '=', 1)
                        ->where('a.trash', '=', 'NO')
                        ->where('a.status', '=', 1);

                    if (!empty($country_id)) {
                        $join->where('a.country_id', '=', $country_id);
                    }

                    if (!empty($state_id)) {
                        $join->where('a.state_id', '=', $state_id);
                    }

                    if (!empty($from_date_sql) && !empty($to_date_sql)) {
                        $join->whereRaw(
                            'STR_TO_DATE(SUBSTRING_INDEX(a.from_date, " to ", 1), "%Y-%m-%d") >= ?',
                            [$from_date_sql]
                        );

                        $join->whereRaw(
                            'STR_TO_DATE(SUBSTRING_INDEX(a.from_date, " to ", -1), "%Y-%m-%d") <= ?',
                            [$to_date_sql]
                        );
                    }
                })
                ->leftJoin(CAR_CAT_MAS . ' as b', function ($join) {
                    $join->on('b.id', '=', 'p.category_id')
                        ->where('b.trash', '=', 'NO')
                        ->where('b.status', '=', 1);
                })
                ->leftJoin(CAR_SUBCAT_MAS . ' as c', function ($join) {
                    $join->on('c.fk_cat_id', '=', 'p.category_id')
                        ->on('c.id', '=', 'p.subcategory_id')
                        ->where('c.trash', '=', 'NO')
                        ->where('c.subcategory_status', '=', 1);
                })
                ->leftJoin(CAR_SUBDATA_MAS . ' as d', function ($join) {
                    $join->on('d.id', '=', 'p.subcategorydata_id')
                        ->where('d.trash', '=', 'NO')
                        ->where('d.subcategorydata_status', '=', 1);
                })
                ->leftJoin(CAR_CONTR_MAS . ' as e', function ($join) {
                    $join->on('e.id', '=', 'p.country_id')
                        ->where('e.trash', '=', 'NO')
                        ->where('e.status', '=', 1);
                })
                ->leftJoin(CAR_LOC_MAS . ' as f', function ($join) {
                    $join->on('f.id', '=', 'p.state_id')
                        ->where('f.trash', '=', 'NO')
                        ->where('f.status', '=', 1);
                })
                ->where('p.category_id', '=', 1)
                ->where('p.status', '=', 1)
                ->where('p.trash', '=', 'NO');

            if (!empty($country_id)) {
                $query->where('p.country_id', '=', $country_id);
            }

            if (!empty($state_id)) {
                $query->where('p.state_id', '=', $state_id);
            }

            $data = $query->get();

            $usageBySubcategory = $data
                ->groupBy(function ($item) {
                    return $item->category ?? 'Unknown Category';
                })
                ->map(function ($categoryGroup) {
                    return $categoryGroup
                        ->groupBy(function ($item) {
                            return $item->subcategory ?? 'Unknown Subcategory';
                        })
                        ->map(function ($subcategoryGroup) {
                            return $subcategoryGroup
                                ->groupBy(function ($item) {
                                    return $item->subcategorydata ?? 'Unknown Subcategory Data';
                                })
                                ->map(function ($subcategoryDataGroup) {
                                    return $subcategoryDataGroup
                                        ->groupBy('particular')
                                        ->map(function ($particularGroup) {
                                            $months = array_fill(1, 12, 0);

                                            foreach ($particularGroup as $item) {
                                                if (!empty($item->month) && isset($months[$item->month])) {
                                                    $months[$item->month] += round($item->overall_result ?? 0, 2);
                                                }
                                            }

                                            return $months;
                                        });
                                });
                        });
                })
                ->toArray();

            return $usageBySubcategory;
        } catch (\Exception $e) {
            \Log::error('Error in getscope1data method: ' . $e->getMessage());
            return [];
        }
    }
    public function generate_report()
    {
        try {
            $request = request();

            $country_id = $request->country;
            $state_value = $request->location;
            $start_date = $request->start_date;

            $state_id = ($state_value == 'all') ? '' : $state_value;

            $from_date_sql = null;
            $to_date_sql = null;

            if (!empty($start_date)) {
                $from_date_sql = \DateTime::createFromFormat('Y', $start_date)->format('Y-04-01');
                $end_date = $start_date + 1;
                $to_date_sql = \DateTime::createFromFormat('Y', $end_date)->format('Y-03-31');
            }

            $query = $this->from(CAR_PAT_MAS . ' as p')
                ->select(
                    'p.id',
                    'p.particular',
                    'b.category',
                    'c.subcategory',
                    'd.subcategorydata',
                    'e.country',
                    'f.location',
                    'a.overall_result'
                )
                ->selectRaw('
                CASE 
                    WHEN a.from_date IS NOT NULL AND a.from_date != "" 
                    THEN MONTH(STR_TO_DATE(SUBSTRING_INDEX(a.from_date, " to ", 1), "%Y-%m-%d"))
                    ELSE NULL
                END as month
            ')
                ->leftJoin(USAGE . ' as a', function ($join) use ($country_id, $state_id, $from_date_sql, $to_date_sql) {
                    $join->on('p.id', '=', 'a.particular')
                        ->where('a.category_id', '=', 1)
                        ->where('a.trash', '=', 'NO')
                        ->where('a.status', '=', 1);

                    if (!empty($country_id)) {
                        $join->where('a.country_id', '=', $country_id);
                    }

                    if (!empty($state_id)) {
                        $join->where('a.state_id', '=', $state_id);
                    }

                    if (!empty($from_date_sql) && !empty($to_date_sql)) {
                        $join->whereRaw(
                            'STR_TO_DATE(SUBSTRING_INDEX(a.from_date, " to ", 1), "%Y-%m-%d") >= ?',
                            [$from_date_sql]
                        );

                        $join->whereRaw(
                            'STR_TO_DATE(SUBSTRING_INDEX(a.from_date, " to ", -1), "%Y-%m-%d") <= ?',
                            [$to_date_sql]
                        );
                    }
                })
                ->leftJoin(CAR_CAT_MAS . ' as b', function ($join) {
                    $join->on('b.id', '=', 'p.category_id')
                        ->where('b.trash', '=', 'NO')
                        ->where('b.status', '=', 1);
                })
                ->leftJoin(CAR_SUBCAT_MAS . ' as c', function ($join) {
                    $join->on('c.fk_cat_id', '=', 'p.category_id')
                        ->on('c.id', '=', 'p.subcategory_id')
                        ->where('c.trash', '=', 'NO')
                        ->where('c.subcategory_status', '=', 1);
                })
                ->leftJoin(CAR_SUBDATA_MAS . ' as d', function ($join) {
                    $join->on('d.id', '=', 'p.subcategorydata_id')
                        ->where('d.trash', '=', 'NO')
                        ->where('d.subcategorydata_status', '=', 1);
                })
                ->leftJoin(CAR_CONTR_MAS . ' as e', function ($join) {
                    $join->on('e.id', '=', 'p.country_id')
                        ->where('e.trash', '=', 'NO')
                        ->where('e.status', '=', 1);
                })
                ->leftJoin(CAR_LOC_MAS . ' as f', function ($join) {
                    $join->on('f.id', '=', 'p.state_id')
                        ->where('f.trash', '=', 'NO')
                        ->where('f.status', '=', 1);
                })
                ->where('p.category_id', '=', 1)
                ->where('p.status', '=', 1)
                ->where('p.trash', '=', 'NO');

            if (!empty($country_id)) {
                $query->where('p.country_id', '=', $country_id);
            }

            if (!empty($state_id)) {
                $query->where('p.state_id', '=', $state_id);
            }

            $data = $query->get();
            $usageBySubcategory = $data
                ->groupBy('category')
                ->map(function ($categoryGroup) {
                    return $categoryGroup
                        ->groupBy('subcategory')
                        ->map(function ($subcategoryGroup) {
                            return $subcategoryGroup
                                ->groupBy('subcategorydata')
                                ->map(function ($subcategoryDataGroup) {
                                    return $subcategoryDataGroup
                                        ->groupBy('particular')
                                        ->map(function ($particularGroup) {
                                            $months = array_fill(1, 12, 0);

                                            foreach ($particularGroup as $item) {
                                                if (!empty($item->month)) {
                                                    $months[$item->month] += round($item->overall_result ?? 0);
                                                }
                                            }

                                            return $months;
                                        });
                                });
                        });
                })
                ->toArray();
            return $usageBySubcategory;
        } catch (\Exception $e) {
            \Log::error('Error in getscope1data method: ' . $e->getMessage());
            return [];
        }
    }

    // scope2


    public function getscope2data()
    {
        try {
            $request = request();
            $country_id = $request->country;
            $state_value = $request->location;
            $start_date = $request->start_date;

            $state_id = ($state_value == 'all') ? '' : $state_value;

            $from_date_sql = null;
            $to_date_sql = null;

            if (!empty($start_date)) {
                $from_date_sql = \DateTime::createFromFormat('Y', $start_date)->format('Y-04-01');
                $end_date = $start_date + 1;
                $to_date_sql = \DateTime::createFromFormat('Y', $end_date)->format('Y-03-31');
            }

            $query = $this->from(CAR_PAT_MAS . ' as p')
                ->select(
                    'p.id',
                    'p.particular',
                    'b.category',
                    'c.subcategory',
                    'd.subcategorydata',
                    'e.country',
                    'f.location',
                    'a.overall_result'
                )
                ->selectRaw('
                CASE 
                    WHEN a.from_date IS NOT NULL AND a.from_date != "" 
                    THEN MONTH(STR_TO_DATE(SUBSTRING_INDEX(a.from_date, " to ", 1), "%Y-%m-%d"))
                    ELSE NULL
                END as month
            ')
                ->leftJoin(USAGE . ' as a', function ($join) use ($country_id, $state_id, $from_date_sql, $to_date_sql) {
                    $join->on('p.id', '=', 'a.particular')
                        ->where('a.category_id', '=', 2)
                        ->where('a.trash', '=', 'NO')
                        ->where('a.status', '=', 1);

                    if (!empty($country_id)) {
                        $join->where('a.country_id', '=', $country_id);
                    }

                    if (!empty($state_id)) {
                        $join->where('a.state_id', '=', $state_id);
                    }

                    if (!empty($from_date_sql) && !empty($to_date_sql)) {
                        $join->whereRaw(
                            'STR_TO_DATE(SUBSTRING_INDEX(a.from_date, " to ", 1), "%Y-%m-%d") >= ?',
                            [$from_date_sql]
                        );

                        $join->whereRaw(
                            'STR_TO_DATE(SUBSTRING_INDEX(a.from_date, " to ", -1), "%Y-%m-%d") <= ?',
                            [$to_date_sql]
                        );
                    }
                })
                ->leftJoin(CAR_CAT_MAS . ' as b', function ($join) {
                    $join->on('b.id', '=', 'p.category_id')
                        ->where('b.trash', '=', 'NO')
                        ->where('b.status', '=', 1);
                })
                ->leftJoin(CAR_SUBCAT_MAS . ' as c', function ($join) {
                    $join->on('c.fk_cat_id', '=', 'p.category_id')
                        ->on('c.id', '=', 'p.subcategory_id')
                        ->where('c.trash', '=', 'NO')
                        ->where('c.subcategory_status', '=', 1);
                })
                ->leftJoin(CAR_SUBDATA_MAS . ' as d', function ($join) {
                    $join->on('d.id', '=', 'p.subcategorydata_id')
                        ->where('d.trash', '=', 'NO')
                        ->where('d.subcategorydata_status', '=', 1);
                })
                ->leftJoin(CAR_CONTR_MAS . ' as e', function ($join) {
                    $join->on('e.id', '=', 'p.country_id')
                        ->where('e.trash', '=', 'NO')
                        ->where('e.status', '=', 1);
                })
                ->leftJoin(CAR_LOC_MAS . ' as f', function ($join) {
                    $join->on('f.id', '=', 'p.state_id')
                        ->where('f.trash', '=', 'NO')
                        ->where('f.status', '=', 1);
                })
                ->where('p.category_id', '=', 2)
                ->where('p.status', '=', 1)
                ->where('p.trash', '=', 'NO');

            if (!empty($country_id)) {
                $query->where('p.country_id', '=', $country_id);
            }

            if (!empty($state_id)) {
                $query->where('p.state_id', '=', $state_id);
            }
            $data = $query->get();

            $usageBySubcategory = $data
                ->groupBy(function ($item) {
                    return $item->category ?? 'Unknown Category';
                })
                ->map(function ($categoryGroup) {
                    return $categoryGroup
                        ->groupBy(function ($item) {
                            return $item->subcategory ?? 'Unknown Subcategory';
                        })
                        ->map(function ($subcategoryGroup) {
                            return $subcategoryGroup
                                ->groupBy(function ($item) {
                                    return $item->subcategorydata ?? 'Unknown Subcategory Data';
                                })
                                ->map(function ($subcategoryDataGroup) {
                                    return $subcategoryDataGroup
                                        ->groupBy('particular')
                                        ->map(function ($particularGroup) {
                                            $months = array_fill(1, 12, 0);

                                            foreach ($particularGroup as $item) {
                                                if (!empty($item->month) && isset($months[$item->month])) {
                                                    $months[$item->month] += round($item->overall_result ?? 0, 2);
                                                }
                                            }

                                            return $months;
                                        });
                                });
                        });
                })
                ->toArray();

            return $usageBySubcategory;
        } catch (\Exception $e) {
            \Log::error('Error in getscope2data method: ' . $e->getMessage());
            return [];
        }
    }

    public function scope2_generate_report()
    {
        try {
            $request = request();

            $country_id = $request->country;
            $state_value = $request->location;
            $start_date = $request->start_date;

            $state_id = ($state_value == 'all') ? '' : $state_value;

            $from_date_sql = null;
            $to_date_sql = null;

            if (!empty($start_date)) {
                $from_date_sql = \DateTime::createFromFormat('Y', $start_date)->format('Y-04-01');
                $end_date = $start_date + 1;
                $to_date_sql = \DateTime::createFromFormat('Y', $end_date)->format('Y-03-31');
            }

            $query = $this->from(CAR_PAT_MAS . ' as p')
                ->select(
                    'p.id',
                    'p.particular',
                    'b.category',
                    'c.subcategory',
                    'd.subcategorydata',
                    'e.country',
                    'f.location',
                    'a.overall_result'
                )
                ->selectRaw('
                CASE 
                    WHEN a.from_date IS NOT NULL AND a.from_date != "" 
                    THEN MONTH(STR_TO_DATE(SUBSTRING_INDEX(a.from_date, " to ", 1), "%Y-%m-%d"))
                    ELSE NULL
                END as month
            ')
                ->leftJoin(USAGE . ' as a', function ($join) use ($country_id, $state_id, $from_date_sql, $to_date_sql) {
                    $join->on('p.id', '=', 'a.particular')
                        ->where('a.category_id', '=', 2)
                        ->where('a.trash', '=', 'NO')
                        ->where('a.status', '=', 1);

                    if (!empty($country_id)) {
                        $join->where('a.country_id', '=', $country_id);
                    }

                    if (!empty($state_id)) {
                        $join->where('a.state_id', '=', $state_id);
                    }

                    if (!empty($from_date_sql) && !empty($to_date_sql)) {
                        $join->whereRaw(
                            'STR_TO_DATE(SUBSTRING_INDEX(a.from_date, " to ", 1), "%Y-%m-%d") >= ?',
                            [$from_date_sql]
                        );

                        $join->whereRaw(
                            'STR_TO_DATE(SUBSTRING_INDEX(a.from_date, " to ", -1), "%Y-%m-%d") <= ?',
                            [$to_date_sql]
                        );
                    }
                })
                ->leftJoin(CAR_CAT_MAS . ' as b', function ($join) {
                    $join->on('b.id', '=', 'p.category_id')
                        ->where('b.trash', '=', 'NO')
                        ->where('b.status', '=', 1);
                })
                ->leftJoin(CAR_SUBCAT_MAS . ' as c', function ($join) {
                    $join->on('c.fk_cat_id', '=', 'p.category_id')
                        ->on('c.id', '=', 'p.subcategory_id')
                        ->where('c.trash', '=', 'NO')
                        ->where('c.subcategory_status', '=', 1);
                })
                ->leftJoin(CAR_SUBDATA_MAS . ' as d', function ($join) {
                    $join->on('d.id', '=', 'p.subcategorydata_id')
                        ->where('d.trash', '=', 'NO')
                        ->where('d.subcategorydata_status', '=', 1);
                })
                ->leftJoin(CAR_CONTR_MAS . ' as e', function ($join) {
                    $join->on('e.id', '=', 'p.country_id')
                        ->where('e.trash', '=', 'NO')
                        ->where('e.status', '=', 1);
                })
                ->leftJoin(CAR_LOC_MAS . ' as f', function ($join) {
                    $join->on('f.id', '=', 'p.state_id')
                        ->where('f.trash', '=', 'NO')
                        ->where('f.status', '=', 1);
                })
                ->where('p.category_id', '=', 2)
                ->where('p.status', '=', 1)
                ->where('p.trash', '=', 'NO');

            if (!empty($country_id)) {
                $query->where('p.country_id', '=', $country_id);
            }

            if (!empty($state_id)) {
                $query->where('p.state_id', '=', $state_id);
            }

            $data = $query->get();
            $usageBySubcategory = $data
                ->groupBy('category')
                ->map(function ($categoryGroup) {
                    return $categoryGroup
                        ->groupBy('subcategory')
                        ->map(function ($subcategoryGroup) {
                            return $subcategoryGroup
                                ->groupBy('subcategorydata')
                                ->map(function ($subcategoryDataGroup) {
                                    return $subcategoryDataGroup
                                        ->groupBy('particular')
                                        ->map(function ($particularGroup) {
                                            $months = array_fill(1, 12, 0);

                                            foreach ($particularGroup as $item) {
                                                if (!empty($item->month)) {
                                                    $months[$item->month] += round($item->overall_result ?? 0);
                                                }
                                            }

                                            return $months;
                                        });
                                });
                        });
                })
                ->toArray();
            return $usageBySubcategory;
        } catch (\Exception $e) {
            \Log::error('Error in getscope12ta method: ' . $e->getMessage());
            return [];
        }
    }


    // scope3

    public function getscope3data()
    {
        try {
            $request = request();
            $country_id = $request->country;
            $state_value = $request->location;
            $start_date = $request->start_date;

            $state_id = ($state_value == 'all') ? '' : $state_value;

            $from_date_sql = null;
            $to_date_sql = null;

            if (!empty($start_date)) {
                $from_date_sql = \DateTime::createFromFormat('Y', $start_date)->format('Y-04-01');
                $end_date = $start_date + 1;
                $to_date_sql = \DateTime::createFromFormat('Y', $end_date)->format('Y-03-31');
            }

            $query = $this->from(CAR_PAT_MAS . ' as p')
                ->select(
                    'p.id',
                    'p.particular',
                    'b.category',
                    'c.subcategory',
                    'd.subcategorydata',
                    'e.country',
                    'f.location',
                    'a.overall_result'
                )
                ->selectRaw('
                CASE 
                    WHEN a.from_date IS NOT NULL AND a.from_date != "" 
                    THEN MONTH(STR_TO_DATE(SUBSTRING_INDEX(a.from_date, " to ", 1), "%Y-%m-%d"))
                    ELSE NULL
                END as month
            ')
                ->leftJoin(USAGE . ' as a', function ($join) use ($country_id, $state_id, $from_date_sql, $to_date_sql) {
                    $join->on('p.id', '=', 'a.particular')
                        ->where('a.category_id', '=', 3)
                        ->where('a.trash', '=', 'NO')
                        ->where('a.status', '=', 1);

                    if (!empty($country_id)) {
                        $join->where('a.country_id', '=', $country_id);
                    }

                    if (!empty($state_id)) {
                        $join->where('a.state_id', '=', $state_id);
                    }

                    if (!empty($from_date_sql) && !empty($to_date_sql)) {
                        $join->whereRaw(
                            'STR_TO_DATE(SUBSTRING_INDEX(a.from_date, " to ", 1), "%Y-%m-%d") >= ?',
                            [$from_date_sql]
                        );

                        $join->whereRaw(
                            'STR_TO_DATE(SUBSTRING_INDEX(a.from_date, " to ", -1), "%Y-%m-%d") <= ?',
                            [$to_date_sql]
                        );
                    }
                })
                ->leftJoin(CAR_CAT_MAS . ' as b', function ($join) {
                    $join->on('b.id', '=', 'p.category_id')
                        ->where('b.trash', '=', 'NO')
                        ->where('b.status', '=', 1);
                })
                ->leftJoin(CAR_SUBCAT_MAS . ' as c', function ($join) {
                    $join->on('c.fk_cat_id', '=', 'p.category_id')
                        ->on('c.id', '=', 'p.subcategory_id')
                        ->where('c.trash', '=', 'NO')
                        ->where('c.subcategory_status', '=', 1);
                })
                ->leftJoin(CAR_SUBDATA_MAS . ' as d', function ($join) {
                    $join->on('d.id', '=', 'p.subcategorydata_id')
                        ->where('d.trash', '=', 'NO')
                        ->where('d.subcategorydata_status', '=', 1);
                })
                ->leftJoin(CAR_CONTR_MAS . ' as e', function ($join) {
                    $join->on('e.id', '=', 'p.country_id')
                        ->where('e.trash', '=', 'NO')
                        ->where('e.status', '=', 1);
                })
                ->leftJoin(CAR_LOC_MAS . ' as f', function ($join) {
                    $join->on('f.id', '=', 'p.state_id')
                        ->where('f.trash', '=', 'NO')
                        ->where('f.status', '=', 1);
                })
                ->where('p.category_id', '=', 3)
                ->where('p.status', '=', 1)
                ->where('p.trash', '=', 'NO');

            if (!empty($country_id)) {
                $query->where('p.country_id', '=', $country_id);
            }

            if (!empty($state_id)) {
                $query->where('p.state_id', '=', $state_id);
            }
            $data = $query->get();

            $usageBySubcategory = $data
                ->groupBy(function ($item) {
                    return $item->category ?? 'Unknown Category';
                })
                ->map(function ($categoryGroup) {
                    return $categoryGroup
                        ->groupBy(function ($item) {
                            return $item->subcategory ?? 'Unknown Subcategory';
                        })
                        ->map(function ($subcategoryGroup) {
                            return $subcategoryGroup
                                ->groupBy(function ($item) {
                                    return $item->subcategorydata ?? 'Unknown Subcategory Data';
                                })
                                ->map(function ($subcategoryDataGroup) {
                                    return $subcategoryDataGroup
                                        ->groupBy('particular')
                                        ->map(function ($particularGroup) {
                                            $months = array_fill(1, 12, 0);

                                            foreach ($particularGroup as $item) {
                                                if (!empty($item->month) && isset($months[$item->month])) {
                                                    $months[$item->month] += round($item->overall_result ?? 0, 2);
                                                }
                                            }

                                            return $months;
                                        });
                                });
                        });
                })
                ->toArray();

            return $usageBySubcategory;
        } catch (\Exception $e) {
            \Log::error('Error in getscope3data method: ' . $e->getMessage());
            return [];
        }
    }

    public function scope3_generate_report()
    {
        try {
            $request = request();

            $country_id = $request->country;
            $state_value = $request->location;
            $start_date = $request->start_date;

            $state_id = ($state_value == 'all') ? '' : $state_value;

            $from_date_sql = null;
            $to_date_sql = null;

            if (!empty($start_date)) {
                $from_date_sql = \DateTime::createFromFormat('Y', $start_date)->format('Y-04-01');
                $end_date = $start_date + 1;
                $to_date_sql = \DateTime::createFromFormat('Y', $end_date)->format('Y-03-31');
            }

            $query = $this->from(CAR_PAT_MAS . ' as p')
                ->select(
                    'p.id',
                    'p.particular',
                    'b.category',
                    'c.subcategory',
                    'd.subcategorydata',
                    'e.country',
                    'f.location',
                    'a.overall_result'
                )
                ->selectRaw('
                CASE 
                    WHEN a.from_date IS NOT NULL AND a.from_date != "" 
                    THEN MONTH(STR_TO_DATE(SUBSTRING_INDEX(a.from_date, " to ", 1), "%Y-%m-%d"))
                    ELSE NULL
                END as month
            ')
                ->leftJoin(USAGE . ' as a', function ($join) use ($country_id, $state_id, $from_date_sql, $to_date_sql) {
                    $join->on('p.id', '=', 'a.particular')
                        ->where('a.category_id', '=', 3)
                        ->where('a.trash', '=', 'NO')
                        ->where('a.status', '=', 1);

                    if (!empty($country_id)) {
                        $join->where('a.country_id', '=', $country_id);
                    }

                    if (!empty($state_id)) {
                        $join->where('a.state_id', '=', $state_id);
                    }

                    if (!empty($from_date_sql) && !empty($to_date_sql)) {
                        $join->whereRaw(
                            'STR_TO_DATE(SUBSTRING_INDEX(a.from_date, " to ", 1), "%Y-%m-%d") >= ?',
                            [$from_date_sql]
                        );

                        $join->whereRaw(
                            'STR_TO_DATE(SUBSTRING_INDEX(a.from_date, " to ", -1), "%Y-%m-%d") <= ?',
                            [$to_date_sql]
                        );
                    }
                })
                ->leftJoin(CAR_CAT_MAS . ' as b', function ($join) {
                    $join->on('b.id', '=', 'p.category_id')
                        ->where('b.trash', '=', 'NO')
                        ->where('b.status', '=', 1);
                })
                ->leftJoin(CAR_SUBCAT_MAS . ' as c', function ($join) {
                    $join->on('c.fk_cat_id', '=', 'p.category_id')
                        ->on('c.id', '=', 'p.subcategory_id')
                        ->where('c.trash', '=', 'NO')
                        ->where('c.subcategory_status', '=', 1);
                })
                ->leftJoin(CAR_SUBDATA_MAS . ' as d', function ($join) {
                    $join->on('d.id', '=', 'p.subcategorydata_id')
                        ->where('d.trash', '=', 'NO')
                        ->where('d.subcategorydata_status', '=', 1);
                })
                ->leftJoin(CAR_CONTR_MAS . ' as e', function ($join) {
                    $join->on('e.id', '=', 'p.country_id')
                        ->where('e.trash', '=', 'NO')
                        ->where('e.status', '=', 1);
                })
                ->leftJoin(CAR_LOC_MAS . ' as f', function ($join) {
                    $join->on('f.id', '=', 'p.state_id')
                        ->where('f.trash', '=', 'NO')
                        ->where('f.status', '=', 1);
                })
                ->where('p.category_id', '=', 3)
                ->where('p.status', '=', 1)
                ->where('p.trash', '=', 'NO');

            if (!empty($country_id)) {
                $query->where('p.country_id', '=', $country_id);
            }

            if (!empty($state_id)) {
                $query->where('p.state_id', '=', $state_id);
            }

            $data = $query->get();
            $usageBySubcategory = $data
                ->groupBy('category')
                ->map(function ($categoryGroup) {
                    return $categoryGroup
                        ->groupBy('subcategory')
                        ->map(function ($subcategoryGroup) {
                            return $subcategoryGroup
                                ->groupBy('subcategorydata')
                                ->map(function ($subcategoryDataGroup) {
                                    return $subcategoryDataGroup
                                        ->groupBy('particular')
                                        ->map(function ($particularGroup) {
                                            $months = array_fill(1, 12, 0);

                                            foreach ($particularGroup as $item) {
                                                if (!empty($item->month)) {
                                                    $months[$item->month] += round($item->overall_result ?? 0);
                                                }
                                            }

                                            return $months;
                                        });
                                });
                        });
                })
                ->toArray();
            return $usageBySubcategory;
        } catch (\Exception $e) {
            \Log::error('Error in getscope12ta method: ' . $e->getMessage());
            return [];
        }
    }


    public function getOverallEmissionReport($request)
    {
        try {

            // 🔹 Inputs
            $category_id        = $request->category_id;
            $subcategory_id     = $request->subcategory_id;
            $subcategorydata_id = $request->subcategorydata_id;
            $particular_id      = $request->particular_id;
            $country_id         = $request->country_id;
            $state_value        = $request->state_id;
            $year               = $request->year;

            // 🔹 State handling
            $state_id = ($state_value == 'all') ? null : $state_value;

            // 🔹 Financial Year Dates
            $from_date_sql = null;
            $to_date_sql   = null;

            if (!empty($year)) {
                $from_date_sql = Carbon::createFromFormat('Y', $year)->setMonth(4)->setDay(1)->format('Y-m-d');
                $to_date_sql   = Carbon::createFromFormat('Y', $year + 1)->setMonth(3)->setDay(31)->format('Y-m-d');
            }

            // 🔹 Query (USAGE table)
            $query = $this->setTable(USAGE)
                ->from(USAGE . ' as a')
                ->selectRaw("
                    CASE 
                        WHEN MONTH(STR_TO_DATE(SUBSTRING_INDEX(a.from_date, ' to ', 1), '%d-%m-%Y')) >= 4 
                        THEN CONCAT(
                            YEAR(STR_TO_DATE(SUBSTRING_INDEX(a.from_date, ' to ', 1), '%d-%m-%Y')),
                            '-', 
                            YEAR(STR_TO_DATE(SUBSTRING_INDEX(a.from_date, ' to ', 1), '%d-%m-%Y')) + 1
                        )
                        ELSE CONCAT(
                            YEAR(STR_TO_DATE(SUBSTRING_INDEX(a.from_date, ' to ', 1), '%d-%m-%Y')) - 1,
                            '-', 
                            YEAR(STR_TO_DATE(SUBSTRING_INDEX(a.from_date, ' to ', 1), '%d-%m-%Y'))
                        )
                    END AS fiscal_year,
                    SUM(a.usage_number) as total_usage,
                    SUM(a.overall_result) as total_result
                ");

            // 🔹 Filters
            if (!empty($category_id)) {
                is_array($category_id)
                    ? $query->whereIn('a.category_id', $category_id)
                    : $query->where('a.category_id', $category_id);
            }

            if (!empty($subcategory_id)) {
                $query->where('a.subcategory_id', $subcategory_id);
            }

            if (!empty($subcategorydata_id)) {
                $query->where('a.subcategorydata_id', $subcategorydata_id);
            }

            if (!empty($particular_id)) {
                $query->where('a.particular', $particular_id);
            }

            if (!empty($country_id)) {
                $query->where('a.country_id', $country_id);
            }

            if (!empty($state_id)) {
                $query->where('a.state_id', $state_id);
            }

            // 🔹 Date Filters
            if (!empty($from_date_sql)) {
                $query->whereRaw(
                    'STR_TO_DATE(SUBSTRING_INDEX(a.from_date, " to ", 1), "%d-%m-%Y") >= ?',
                    [$from_date_sql]
                );
            }

            if (!empty($to_date_sql)) {
                $query->whereRaw(
                    'STR_TO_DATE(SUBSTRING_INDEX(a.from_date, " to ", -1), "%d-%m-%Y") <= ?',
                    [$to_date_sql]
                );
            }

            // 🔹 Status
            $query->where('a.status', 1);

            // 🔹 Execute
            $usageData = $query
                ->groupBy('fiscal_year')
                ->orderBy('fiscal_year', 'ASC')
                ->get();

            // =========================================
            // 🔥 Production Query (NO DB::table)
            // =========================================

            $productionQuery = $this->newQuery()->setTable(CAR_PAT_MAS);

            if ($state_value == 'all') {

                if ((is_array($category_id) && in_array(3, $category_id)) || $category_id == 3) {

                    $production = $productionQuery
                        ->selectRaw('SUM(total_production) as total_production')
                        ->where('year', $year)
                        ->where('state_id', '!=', 3)
                        ->first();

                } else {

                    $production = $productionQuery
                        ->selectRaw('SUM(total_production) as total_production')
                        ->where('year', $year)
                        ->whereIn('state_id', [1, 2])
                        ->first();
                }

            } else {

                $production = $productionQuery
                    ->select('total_production')
                    ->where('year', $year)
                    ->where('state_id', $state_value)
                    ->first();
            }

            // 🔹 Final Output
            return [
                'usage'        => $usageData,
                'production'   => $production,
                'net_emission' => null
            ];

        } catch (\Exception $e) {
            \Log::error('Error in getOverallEmissionReport: ' . $e->getMessage());
            return [];
        }
    }
}
