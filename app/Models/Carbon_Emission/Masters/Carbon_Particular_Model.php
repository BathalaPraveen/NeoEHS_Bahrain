<?php

namespace App\Models\Carbon_Emission\Masters;

use Illuminate\Database\Eloquent\Model;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Log;
use Exception;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;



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
                ->leftJoin(CAR_USA_MAIN . ' as a', function ($join) use ($country_id, $state_id, $from_date_sql, $to_date_sql) {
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
                            'STR_TO_DATE(SUBSTRING_INDEX(a.from_date, " to ", 1), "%d-%m-%Y") >= ?',
                            [$from_date_sql]
                        );

                        $join->whereRaw(
                            'STR_TO_DATE(SUBSTRING_INDEX(a.from_date, " to ", -1), "%d-%m-%Y") <= ?',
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
                        ->where('c.subcategory_status', '=', '1');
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
                        ->where('f.status', '=', '1');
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
            // dd($query->toSql(), $query->getBindings());
            // dd($data);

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
            // dd($usageBySubcategory);

            return $usageBySubcategory;
        } catch (\Exception $e) {
            dd($e);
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
                ->leftJoin(CAR_USA_MAIN . ' as a', function ($join) use ($country_id, $state_id, $from_date_sql, $to_date_sql) {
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
                            'STR_TO_DATE(SUBSTRING_INDEX(a.from_date, " to ", 1), "%d-%m-%Y") >= ?',
                            [$from_date_sql]
                        );

                        $join->whereRaw(
                            'STR_TO_DATE(SUBSTRING_INDEX(a.from_date, " to ", -1), "%d-%m-%Y") <= ?',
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
                        ->where('c.subcategory_status', '=', '1');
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
                        ->where('f.status', '=', '1');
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
                ->leftJoin(CAR_USA_MAIN . ' as a', function ($join) use ($country_id, $state_id, $from_date_sql, $to_date_sql) {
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
                            'STR_TO_DATE(SUBSTRING_INDEX(a.from_date, " to ", 1), "%d-%m-%Y") >= ?',
                            [$from_date_sql]
                        );

                        $join->whereRaw(
                            'STR_TO_DATE(SUBSTRING_INDEX(a.from_date, " to ", -1), "%d-%m-%Y") <= ?',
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
                        ->where('c.subcategory_status', '=', '1');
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
                        ->where('f.status', '=', '1');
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
                ->leftJoin(CAR_USA_MAIN . ' as a', function ($join) use ($country_id, $state_id, $from_date_sql, $to_date_sql) {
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
                            'STR_TO_DATE(SUBSTRING_INDEX(a.from_date, " to ", 1), "%d-%m-%Y") >= ?',
                            [$from_date_sql]
                        );

                        $join->whereRaw(
                            'STR_TO_DATE(SUBSTRING_INDEX(a.from_date, " to ", -1), "%d-%m-%Y") <= ?',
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
                        ->where('c.subcategory_status', '=', '1');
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
                        ->where('f.status', '=', '1');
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
                                                    $months[$item->month] += round($item->overall_result ?? 0,2);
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
                ->leftJoin(CAR_USA_MAIN . ' as a', function ($join) use ($country_id, $state_id, $from_date_sql, $to_date_sql) {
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
                            'STR_TO_DATE(SUBSTRING_INDEX(a.from_date, " to ", 1),"%d-%m-%Y") >= ?',
                            [$from_date_sql]
                        );

                        $join->whereRaw(
                            'STR_TO_DATE(SUBSTRING_INDEX(a.from_date, " to ", -1),"%d-%m-%Y") <= ?',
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
                        ->where('c.subcategory_status', '=', '1');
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
                        ->where('f.status', '=', '1');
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
                ->leftJoin(CAR_USA_MAIN . ' as a', function ($join) use ($country_id, $state_id, $from_date_sql, $to_date_sql) {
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
                            'STR_TO_DATE(SUBSTRING_INDEX(a.from_date, " to ", 1), "%d-%m-%Y") >= ?',
                            [$from_date_sql]
                        );

                        $join->whereRaw(
                            'STR_TO_DATE(SUBSTRING_INDEX(a.from_date, " to ", -1), "%d-%m-%Y") <= ?',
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
                        ->where('c.subcategory_status', '=', '1');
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
                        ->where('f.status', '=', '1');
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
                                                    $months[$item->month] += round($item->overall_result ?? 0,2);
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


    // yearly Report

    public function overallscope1data()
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
                $from_date_sql = $start_date . '-04-01';
                $end_date = $start_date + 1;
                $to_date_sql = $end_date . '-03-31';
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
                    THEN 
                        CASE 
                            WHEN MONTH(STR_TO_DATE(a.from_date, "%Y-%m-%d")) >= 4 
                            THEN CONCAT(
                                YEAR(STR_TO_DATE(a.from_date, "%Y-%m-%d")),
                                "-",
                                YEAR(STR_TO_DATE(a.from_date, "%Y-%m-%d")) + 1
                            )
                            ELSE CONCAT(
                                YEAR(STR_TO_DATE(a.from_date, "%Y-%m-%d")) - 1,
                                "-",
                                YEAR(STR_TO_DATE(a.from_date, "%Y-%m-%d"))
                            )
                        END
                    ELSE NULL
                END as financial_year
            ')
                ->leftJoin(CAR_USA_MAIN . ' as a', function ($join) use ($country_id, $state_id, $from_date_sql, $to_date_sql) {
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
                            'STR_TO_DATE(a.from_date, "%d-%m-%Y") >= ?',
                            [$from_date_sql]
                        );

                        $join->whereRaw(
                            'STR_TO_DATE(a.from_date, "%d-%m-%Y") <= ?',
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
                        ->where('c.subcategory_status', '=', '1');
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
                        ->where('f.status', '=', '1');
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
            // dd($query->toSql(), $query->getBindings());
            $data = $query->get();
            // dd($data);

            $usageBySubcategory = $data
                ->groupBy(function ($item) {
                    return $item->category ?: '';
                })
                ->map(function ($categoryGroup) {
                    return $categoryGroup
                        ->groupBy(function ($item) {
                            return $item->subcategory ?: '';
                        })
                        ->map(function ($subcategoryGroup) {
                            return $subcategoryGroup
                                ->groupBy(function ($item) {
                                    return $item->subcategorydata ?: '';
                                })
                                ->map(function ($subcategoryDataGroup) {
                                    return $subcategoryDataGroup
                                        ->groupBy('particular')
                                        ->map(function ($particularGroup) {
                                            $yearData = [];

                                            foreach ($particularGroup as $item) {
                                                if (!empty($item->financial_year)) {
                                                    if (!isset($yearData[$item->financial_year])) {
                                                        $yearData[$item->financial_year] = 0;
                                                    }

                                                    $yearData[$item->financial_year] += (float) $item->overall_result;
                                                }
                                            }

                                            foreach ($yearData as $year => $value) {
                                                $yearData[$year] = round($value, 2);
                                            }

                                            return $yearData;
                                        });
                                });
                        });
                })
                ->toArray();

            return $usageBySubcategory;
        } catch (\Exception $e) {
            dd($e);
            \Log::error('Error in getscope1data method: ' . $e->getMessage());
            return [];
        }
    }

    public function overallscope1_generate_report()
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
                $from_date_sql = $start_date . '-04-01';
                $end_date = $start_date + 1;
                $to_date_sql = $end_date . '-03-31';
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
                    THEN 
                        CASE 
                            WHEN MONTH(STR_TO_DATE(a.from_date, "%Y-%m-%d")) >= 4 
                            THEN CONCAT(
                                YEAR(STR_TO_DATE(a.from_date, "%Y-%m-%d")),
                                "-",
                                YEAR(STR_TO_DATE(a.from_date, "%Y-%m-%d")) + 1
                            )
                            ELSE CONCAT(
                                YEAR(STR_TO_DATE(a.from_date, "%Y-%m-%d")) - 1,
                                "-",
                                YEAR(STR_TO_DATE(a.from_date, "%Y-%m-%d"))
                            )
                        END
                    ELSE NULL
                END as financial_year
            ')
                ->leftJoin(CAR_USA_MAIN . ' as a', function ($join) use ($country_id, $state_id, $from_date_sql, $to_date_sql) {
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
                            'STR_TO_DATE(a.from_date, "%d-%m-%Y") >= ?',
                            [$from_date_sql]
                        );

                        $join->whereRaw(
                            'STR_TO_DATE(a.from_date, "%d-%m-%Y") <= ?',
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
                        ->where('c.subcategory_status', '=', '1');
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
                        ->where('f.status', '=', '1');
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
            // dd($query->toSql(), $query->getBindings());
            $data = $query->get();
            // dd($data);

            $usageBySubcategory = $data
                ->groupBy(function ($item) {
                    return $item->category ?: '';
                })
                ->map(function ($categoryGroup) {
                    return $categoryGroup
                        ->groupBy(function ($item) {
                            return $item->subcategory ?: '';
                        })
                        ->map(function ($subcategoryGroup) {
                            return $subcategoryGroup
                                ->groupBy(function ($item) {
                                    return $item->subcategorydata ?: '';
                                })
                                ->map(function ($subcategoryDataGroup) {
                                    return $subcategoryDataGroup
                                        ->groupBy('particular')
                                        ->map(function ($particularGroup) {
                                            $yearData = [];

                                            foreach ($particularGroup as $item) {
                                                if (!empty($item->financial_year)) {
                                                    if (!isset($yearData[$item->financial_year])) {
                                                        $yearData[$item->financial_year] = 0;
                                                    }

                                                    $yearData[$item->financial_year] += (float) $item->overall_result;
                                                }
                                            }

                                            foreach ($yearData as $year => $value) {
                                                $yearData[$year] = round($value, 2);
                                            }

                                            return $yearData;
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

    // scope 2
    public function overallscope2data()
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
                $from_date_sql = $start_date . '-04-01';
                $end_date = $start_date + 1;
                $to_date_sql = $end_date . '-03-31';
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
                    THEN 
                        CASE 
                            WHEN MONTH(STR_TO_DATE(a.from_date, "%Y-%m-%d")) >= 4 
                            THEN CONCAT(
                                YEAR(STR_TO_DATE(a.from_date, "%Y-%m-%d")),
                                "-",
                                YEAR(STR_TO_DATE(a.from_date, "%Y-%m-%d")) + 1
                            )
                            ELSE CONCAT(
                                YEAR(STR_TO_DATE(a.from_date, "%Y-%m-%d")) - 1,
                                "-",
                                YEAR(STR_TO_DATE(a.from_date, "%Y-%m-%d"))
                            )
                        END
                    ELSE NULL
                END as financial_year
            ')
                ->leftJoin(CAR_USA_MAIN . ' as a', function ($join) use ($country_id, $state_id, $from_date_sql, $to_date_sql) {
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
                            'STR_TO_DATE(a.from_date,"%d-%m-%Y") >= ?',
                            [$from_date_sql]
                        );

                        $join->whereRaw(
                            'STR_TO_DATE(a.from_date,"%d-%m-%Y") <= ?',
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
                        ->where('c.subcategory_status', '=', '1');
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
                        ->where('f.status', '=', '1');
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
            // dd($query->toSql(), $query->getBindings());
            $data = $query->get();
            // dd($data);

            $usageBySubcategory = $data
                ->groupBy(function ($item) {
                    return $item->category ?: '';
                })
                ->map(function ($categoryGroup) {
                    return $categoryGroup
                        ->groupBy(function ($item) {
                            return $item->subcategory ?: '';
                        })
                        ->map(function ($subcategoryGroup) {
                            return $subcategoryGroup
                                ->groupBy(function ($item) {
                                    return $item->subcategorydata ?: '';
                                })
                                ->map(function ($subcategoryDataGroup) {
                                    return $subcategoryDataGroup
                                        ->groupBy('particular')
                                        ->map(function ($particularGroup) {
                                            $yearData = [];

                                            foreach ($particularGroup as $item) {
                                                if (!empty($item->financial_year)) {
                                                    if (!isset($yearData[$item->financial_year])) {
                                                        $yearData[$item->financial_year] = 0;
                                                    }

                                                    $yearData[$item->financial_year] += (float) $item->overall_result;
                                                }
                                            }

                                            foreach ($yearData as $year => $value) {
                                                $yearData[$year] = round($value, 2);
                                            }

                                            return $yearData;
                                        });
                                });
                        });
                })
                ->toArray();

            return $usageBySubcategory;
        } catch (\Exception $e) {
            dd($e);
            \Log::error('Error in getscope2data method: ' . $e->getMessage());
            return [];
        }
    }

    public function overallscope2_generate_report()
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
                $from_date_sql = $start_date . '-04-01';
                $end_date = $start_date + 1;
                $to_date_sql = $end_date . '-03-31';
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
                    THEN 
                        CASE 
                            WHEN MONTH(STR_TO_DATE(a.from_date, "%Y-%m-%d")) >= 4 
                            THEN CONCAT(
                                YEAR(STR_TO_DATE(a.from_date, "%Y-%m-%d")),
                                "-",
                                YEAR(STR_TO_DATE(a.from_date, "%Y-%m-%d")) + 1
                            )
                            ELSE CONCAT(
                                YEAR(STR_TO_DATE(a.from_date, "%Y-%m-%d")) - 1,
                                "-",
                                YEAR(STR_TO_DATE(a.from_date, "%Y-%m-%d"))
                            )
                        END
                    ELSE NULL
                END as financial_year
            ')
                ->leftJoin(CAR_USA_MAIN . ' as a', function ($join) use ($country_id, $state_id, $from_date_sql, $to_date_sql) {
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
                            'STR_TO_DATE(a.from_date, "%d-%m-%Y") >= ?',
                            [$from_date_sql]
                        );

                        $join->whereRaw(
                            'STR_TO_DATE(a.from_date, "%d-%m-%Y") <= ?',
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
                        ->where('c.subcategory_status', '=', '1');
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
                        ->where('f.status', '=', '1');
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
            // dd($query->toSql(), $query->getBindings());
            $data = $query->get();
            // dd($data);

            $usageBySubcategory = $data
                ->groupBy(function ($item) {
                    return $item->category ?: '';
                })
                ->map(function ($categoryGroup) {
                    return $categoryGroup
                        ->groupBy(function ($item) {
                            return $item->subcategory ?: '';
                        })
                        ->map(function ($subcategoryGroup) {
                            return $subcategoryGroup
                                ->groupBy(function ($item) {
                                    return $item->subcategorydata ?: '';
                                })
                                ->map(function ($subcategoryDataGroup) {
                                    return $subcategoryDataGroup
                                        ->groupBy('particular')
                                        ->map(function ($particularGroup) {
                                            $yearData = [];

                                            foreach ($particularGroup as $item) {
                                                if (!empty($item->financial_year)) {
                                                    if (!isset($yearData[$item->financial_year])) {
                                                        $yearData[$item->financial_year] = 0;
                                                    }

                                                    $yearData[$item->financial_year] += (float) $item->overall_result;
                                                }
                                            }

                                            foreach ($yearData as $year => $value) {
                                                $yearData[$year] = round($value, 2);
                                            }

                                            return $yearData;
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

    // scope3
    public function overallscope3data()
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
                $from_date_sql = $start_date . '-04-01';
                $end_date = $start_date + 1;
                $to_date_sql = $end_date . '-03-31';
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
                    THEN 
                        CASE 
                            WHEN MONTH(STR_TO_DATE(a.from_date, "%Y-%m-%d")) >= 4 
                            THEN CONCAT(
                                YEAR(STR_TO_DATE(a.from_date, "%Y-%m-%d")),
                                "-",
                                YEAR(STR_TO_DATE(a.from_date, "%Y-%m-%d")) + 1
                            )
                            ELSE CONCAT(
                                YEAR(STR_TO_DATE(a.from_date, "%Y-%m-%d")) - 1,
                                "-",
                                YEAR(STR_TO_DATE(a.from_date, "%Y-%m-%d"))
                            )
                        END
                    ELSE NULL
                END as financial_year
            ')
                ->leftJoin(CAR_USA_MAIN . ' as a', function ($join) use ($country_id, $state_id, $from_date_sql, $to_date_sql) {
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
                            'STR_TO_DATE(a.from_date, "%d-%m-%Y") >= ?',
                            [$from_date_sql]
                        );

                        $join->whereRaw(
                            'STR_TO_DATE(a.from_date, "%d-%m-%Y") <= ?',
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
                        ->where('c.subcategory_status', '=', '1');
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
                        ->where('f.status', '=', '1');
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
            // dd($query->toSql(), $query->getBindings());
            $data = $query->get();
            // dd($data);

            $usageBySubcategory = $data
                ->groupBy(function ($item) {
                    return $item->category ?: '';
                })
                ->map(function ($categoryGroup) {
                    return $categoryGroup
                        ->groupBy(function ($item) {
                            return $item->subcategory ?: '';
                        })
                        ->map(function ($subcategoryGroup) {
                            return $subcategoryGroup
                                ->groupBy(function ($item) {
                                    return $item->subcategorydata ?: '';
                                })
                                ->map(function ($subcategoryDataGroup) {
                                    return $subcategoryDataGroup
                                        ->groupBy('particular')
                                        ->map(function ($particularGroup) {
                                            $yearData = [];

                                            foreach ($particularGroup as $item) {
                                                if (!empty($item->financial_year)) {
                                                    if (!isset($yearData[$item->financial_year])) {
                                                        $yearData[$item->financial_year] = 0;
                                                    }

                                                    $yearData[$item->financial_year] += (float) $item->overall_result;
                                                }
                                            }

                                            foreach ($yearData as $year => $value) {
                                                $yearData[$year] = round($value, 2);
                                            }

                                            return $yearData;
                                        });
                                });
                        });
                })
                ->toArray();

            return $usageBySubcategory;
        } catch (\Exception $e) {
            dd($e);
            \Log::error('Error in getscope3data method: ' . $e->getMessage());
            return [];
        }
    }

    public function overallscope3_generate_report()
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
                $from_date_sql = $start_date . '-04-01';
                $end_date = $start_date + 1;
                $to_date_sql = $end_date . '-03-31';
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
                    THEN 
                        CASE 
                            WHEN MONTH(STR_TO_DATE(a.from_date, "%Y-%m-%d")) >= 4 
                            THEN CONCAT(
                                YEAR(STR_TO_DATE(a.from_date, "%Y-%m-%d")),
                                "-",
                                YEAR(STR_TO_DATE(a.from_date, "%Y-%m-%d")) + 1
                            )
                            ELSE CONCAT(
                                YEAR(STR_TO_DATE(a.from_date, "%Y-%m-%d")) - 1,
                                "-",
                                YEAR(STR_TO_DATE(a.from_date, "%Y-%m-%d"))
                            )
                        END
                    ELSE NULL
                END as financial_year
            ')
                ->leftJoin(CAR_USA_MAIN . ' as a', function ($join) use ($country_id, $state_id, $from_date_sql, $to_date_sql) {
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
                            'STR_TO_DATE(a.from_date, "%d-%m-%Y") >= ?',
                            [$from_date_sql]
                        );

                        $join->whereRaw(
                            'STR_TO_DATE(a.from_date, "%d-%m-%Y") <= ?',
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
                        ->where('c.subcategory_status', '=', '1');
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
                        ->where('f.status', '=', '1');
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
            // dd($query->toSql(), $query->getBindings());
            $data = $query->get();
            // dd($data);

            $usageBySubcategory = $data
                ->groupBy(function ($item) {
                    return $item->category ?: '';
                })
                ->map(function ($categoryGroup) {
                    return $categoryGroup
                        ->groupBy(function ($item) {
                            return $item->subcategory ?: '';
                        })
                        ->map(function ($subcategoryGroup) {
                            return $subcategoryGroup
                                ->groupBy(function ($item) {
                                    return $item->subcategorydata ?: '';
                                })
                                ->map(function ($subcategoryDataGroup) {
                                    return $subcategoryDataGroup
                                        ->groupBy('particular')
                                        ->map(function ($particularGroup) {
                                            $yearData = [];

                                            foreach ($particularGroup as $item) {
                                                if (!empty($item->financial_year)) {
                                                    if (!isset($yearData[$item->financial_year])) {
                                                        $yearData[$item->financial_year] = 0;
                                                    }

                                                    $yearData[$item->financial_year] += (float) $item->overall_result;
                                                }
                                            }

                                            foreach ($yearData as $year => $value) {
                                                $yearData[$year] = round($value, 2);
                                            }

                                            return $yearData;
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

    // summary
    public function summarydata()
    {
        $data = DB::table(CAR_PAT_MAS . ' as p')
            ->select([
                'p.id',
                'p.particular as particular_name',
                'a.usage_number',
                DB::raw('(IFNULL(a.overall_result, 0) + IFNULL(a.ch4_result, 0) + IFNULL(a.n2o_result, 0)) AS overall_result'),
                'a.date',
                'a.from_date',
                'a.category_id',
                'a.subcategory_id',
                'a.subcategorydata_id',
                'b.category',
                'c.subcategory',
                'd.subcategorydata',
                'e.country',
                'f.location',
            ])
            ->leftJoin(CAR_USA_MAIN . ' as a', function ($join) {
                $join->on('a.particular', '=', 'p.id')
                    ->where('a.category_id', 1)
                    ->where('a.status', 1);
            })
            ->leftJoin(CAR_CAT_MAS . ' as b', function ($join) {
                $join->on('b.id', '=', 'p.category_id')
                    ->where('b.status', 1);
            })
            ->leftJoin(CAR_SUBCAT_MAS . ' as c', function ($join) {
                $join->on('c.id', '=', 'p.subcategory_id')
                    ->where('c.subcategory_status', '1');
            })
            ->leftJoin(CAR_SUBDATA_MAS . ' as d', function ($join) {
                $join->on('d.id', '=', 'p.subcategorydata_id')
                    ->where('d.subcategorydata_status', 1);
            })
            ->leftJoin(CAR_CONTR_MAS . ' as e', function ($join) {
                $join->on('e.id', '=', 'p.country_id')
                    ->where('e.status', 1);
            })
            ->leftJoin(CAR_LOC_MAS . ' as f', function ($join) {
                $join->on('f.id', '=', 'p.state_id')
                    ->where('f.status', '1');
            })
            ->where('p.status', 1)
            ->where('p.category_id', 1)
            ->orderBy('c.subcategory')
            ->orderBy('d.subcategorydata')
            ->orderBy('p.particular')
            ->get();


        foreach ($data as $item) {
            $item->fiscal_year = null;

            if (!empty($item->from_date)) {
                try {
                    $startDate = trim(explode(' to ', $item->from_date)[0]);

                    $date = Carbon::createFromFormat('d-m-Y', $startDate);

                    $year = $date->year;
                    $month = $date->month;

                    if ($month >= 4) {
                        $item->fiscal_year = $year . '-' . ($year + 1);
                    } else {
                        $item->fiscal_year = ($year - 1) . '-' . $year;
                    }
                } catch (\Exception $e) {
                    $item->fiscal_year = null;
                }
            }
        }

        $years = collect($data)
            ->pluck('fiscal_year')
            ->filter()
            ->unique()
            ->sort()
            ->values()
            ->toArray();


        if (empty($years)) {
            $years = ['2025-2026'];
        }

        $allParticulars = DB::table(CAR_PAT_MAS . ' as p')
            ->leftJoin(CAR_SUBCAT_MAS . ' as c', function ($join) {
                $join->on('c.id', '=', 'p.subcategory_id')
                    ->where('c.subcategory_status', '1');
            })
            ->leftJoin(CAR_SUBDATA_MAS . ' as d', function ($join) {
                $join->on('d.id', '=', 'p.subcategorydata_id')
                    ->where('d.subcategorydata_status', 1);
            })
            ->where('p.status', 1)
            ->where('p.category_id', 1)
            ->orderBy('c.subcategory')
            ->orderBy('d.subcategorydata')
            ->orderBy('p.particular')
            ->select([
                'p.id',
                'p.particular as particular_name',
                'c.subcategory',
                'd.subcategorydata'
            ])
            ->get();


        $scope1 = [];

        foreach ($allParticulars as $particularItem) {
            $subcategory = $particularItem->subcategory ?? 'N/A';
            $subcategorydata = $particularItem->subcategorydata ?? 'N/A';
            $particular = $particularItem->particular_name ?? 'N/A';

            if (!isset($scope1[$subcategory])) {
                $scope1[$subcategory] = [];
            }

            if (!isset($scope1[$subcategory][$subcategorydata])) {
                $scope1[$subcategory][$subcategorydata] = [];
            }

            if (!isset($scope1[$subcategory][$subcategorydata][$particular])) {
                foreach ($years as $yr) {
                    $scope1[$subcategory][$subcategorydata][$particular][$yr] = 0;
                }
            }
        }

        foreach ($data as $item) {
            $subcategory = $item->subcategory ?? 'N/A';
            $subcategorydata = $item->subcategorydata ?? 'N/A';
            $particular = $item->particular_name ?? 'N/A';
            $year = $item->fiscal_year;
            $value = round($item->overall_result ?? 0, 2);

            if (!empty($year) && isset($scope1[$subcategory][$subcategorydata][$particular][$year])) {
                $scope1[$subcategory][$subcategorydata][$particular][$year] += $value;
            }
        }


        $scope1_location_wise = [];

        foreach ($data as $item) {
            $location = $item->location ?? 'N/A';
            $year = $item->fiscal_year;
            $value = round($item->overall_result ?? 0, 2);

            if (!isset($scope1_location_wise[$location])) {
                foreach ($years as $yr) {
                    $scope1_location_wise[$location][$yr] = 0;
                }
            }

            if (!empty($year) && isset($scope1_location_wise[$location][$year])) {
                $scope1_location_wise[$location][$year] += $value;
            }
        }

        // =========================
        // SCOPE 2
        // =========================

        $data2 = DB::table(CAR_PAT_MAS . ' as p')
            ->select([
                'p.id',
                'p.particular as particular_name',
                'a.usage_number',
                DB::raw('(IFNULL(a.overall_result, 0) + IFNULL(a.ch4_result, 0) + IFNULL(a.n2o_result, 0)) AS overall_result'),
                'a.date',
                'a.from_date',
                'a.category_id',
                'a.subcategory_id',
                'a.subcategorydata_id',
                'b.category',
                'c.subcategory',
                'd.subcategorydata',
                'e.country',
                'f.location',
            ])
            ->leftJoin(CAR_USA_MAIN . ' as a', function ($join) {
                $join->on('a.particular', '=', 'p.id')
                    ->where('a.category_id', 2)
                    ->where('a.status', 1);
            })
            ->leftJoin(CAR_CAT_MAS . ' as b', function ($join) {
                $join->on('b.id', '=', 'p.category_id')
                    ->where('b.status', 1);
            })
            ->leftJoin(CAR_SUBCAT_MAS . ' as c', function ($join) {
                $join->on('c.id', '=', 'p.subcategory_id')
                    ->where('c.subcategory_status', '1');
            })
            ->leftJoin(CAR_SUBDATA_MAS . ' as d', function ($join) {
                $join->on('d.id', '=', 'p.subcategorydata_id')
                    ->where('d.subcategorydata_status', 1);
            })
            ->leftJoin(CAR_CONTR_MAS . ' as e', function ($join) {
                $join->on('e.id', '=', 'p.country_id')
                    ->where('e.status', 1);
            })
            ->leftJoin(CAR_LOC_MAS . ' as f', function ($join) {
                $join->on('f.id', '=', 'p.state_id')
                    ->where('f.status', '1');
            })
            ->where('p.status', 1)
            ->where('p.category_id', 2)
            ->orderBy('c.subcategory')
            ->orderBy('d.subcategorydata')
            ->orderBy('p.particular')
            ->get();


        foreach ($data2 as $item) {
            $item->fiscal_year = null;

            if (!empty($item->from_date)) {
                try {
                    $startDate = trim(explode(' to ', $item->from_date)[0]);

                    $date = Carbon::createFromFormat('d-m-Y', $startDate);

                    $year = $date->year;
                    $month = $date->month;

                    if ($month >= 4) {
                        $item->fiscal_year = $year . '-' . ($year + 1);
                    } else {
                        $item->fiscal_year = ($year - 1) . '-' . $year;
                    }
                } catch (\Exception $e) {
                    $item->fiscal_year = null;
                }
            }
        }

        $years2 = collect($data2)
            ->pluck('fiscal_year')
            ->filter()
            ->unique()
            ->sort()
            ->values()
            ->toArray();

        if (empty($years2)) {
            $years2 = ['2025-2026'];
        }


        $allParticulars2 = DB::table(CAR_PAT_MAS . ' as p')
            ->leftJoin(CAR_SUBCAT_MAS . ' as c', function ($join) {
                $join->on('c.id', '=', 'p.subcategory_id')
                    ->where('c.subcategory_status', '1');
            })
            ->leftJoin(CAR_SUBDATA_MAS . ' as d', function ($join) {
                $join->on('d.id', '=', 'p.subcategorydata_id')
                    ->where('d.subcategorydata_status', 1);
            })
            ->where('p.status', 1)
            ->where('p.category_id', 2)
            ->orderBy('c.subcategory')
            ->orderBy('d.subcategorydata')
            ->orderBy('p.particular')
            ->select([
                'p.id',
                'p.particular as particular_name',
                'c.subcategory',
                'd.subcategorydata'
            ])
            ->get();


        $scope2 = [];

        foreach ($allParticulars2 as $particularItem) {
            $subcategory = $particularItem->subcategory ?? 'N/A';
            $subcategorydata = $particularItem->subcategorydata ?? 'N/A';
            $particular = $particularItem->particular_name ?? 'N/A';

            if (!isset($scope2[$subcategory])) {
                $scope2[$subcategory] = [];
            }

            if (!isset($scope2[$subcategory][$subcategorydata])) {
                $scope2[$subcategory][$subcategorydata] = [];
            }

            if (!isset($scope2[$subcategory][$subcategorydata][$particular])) {
                foreach ($years2 as $yr) {
                    $scope2[$subcategory][$subcategorydata][$particular][$yr] = 0;
                }
            }
        }

        foreach ($data2 as $item) {
            $subcategory = $item->subcategory ?? 'N/A';
            $subcategorydata = $item->subcategorydata ?? 'N/A';
            $particular = $item->particular_name ?? 'N/A';
            $year = $item->fiscal_year;
            $value = round($item->overall_result ?? 0, 2);

            if (!empty($year) && isset($scope2[$subcategory][$subcategorydata][$particular][$year])) {
                $scope2[$subcategory][$subcategorydata][$particular][$year] += $value;
            }
        }

        $scope2_location_wise = [];

        foreach ($data2 as $item) {
            $location = $item->location ?? 'N/A';
            $year = $item->fiscal_year;
            $value = round($item->overall_result ?? 0, 2);

            if (!isset($scope2_location_wise[$location])) {
                foreach ($years2 as $yr) {
                    $scope2_location_wise[$location][$yr] = 0;
                }
            }

            if (!empty($year) && isset($scope2_location_wise[$location][$year])) {
                $scope2_location_wise[$location][$year] += $value;
            }
        }
        // =========================
        // Scope 3
        // =========================
        $data3 = DB::table(CAR_PAT_MAS . ' as p')
            ->select([
                'p.id',
                'p.particular as particular_name',
                'a.usage_number',
                'a.overall_result',
                'a.date',
                'a.from_date',
                'a.category_id',
                'a.subcategory_id',
                'a.subcategorydata_id',
                'b.category',
                'c.subcategory',
                'd.subcategorydata',
                'e.country',
                'f.location',
            ])
            ->leftJoin(CAR_USA_MAIN . ' as a', function ($join) {
                $join->on('a.particular', '=', 'p.id')
                    ->where('a.category_id', 3)
                    ->where('a.status', 1);
            })
            ->leftJoin(CAR_CAT_MAS . ' as b', function ($join) {
                $join->on('b.id', '=', 'p.category_id')
                    ->where('b.status', 1);
            })
            ->leftJoin(CAR_SUBCAT_MAS . ' as c', function ($join) {
                $join->on('c.id', '=', 'p.subcategory_id')
                    ->where('c.subcategory_status', '1');
            })
            ->leftJoin(CAR_SUBDATA_MAS . ' as d', function ($join) {
                $join->on('d.id', '=', 'p.subcategorydata_id')
                    ->where('d.subcategorydata_status', 1);
            })
            ->leftJoin(CAR_CONTR_MAS . ' as e', function ($join) {
                $join->on('e.id', '=', 'p.country_id')
                    ->where('e.status', 1);
            })
            ->leftJoin(CAR_LOC_MAS . ' as f', function ($join) {
                $join->on('f.id', '=', 'p.state_id')
                    ->where('f.status', '1');
            })
            ->where('p.status', 1)
            ->where('p.category_id', 3)
            ->orderBy('c.subcategory')
            ->orderBy('p.particular')
            ->get();
        foreach ($data3 as $item) {
            $item->fiscal_year = null;

            if (!empty($item->from_date)) {
                try {
                    $startDate = trim(explode(' to ', $item->from_date)[0]);
                    $date = Carbon::createFromFormat('d-m-Y', $startDate);

                    $year = $date->year;
                    $month = $date->month;

                    if ($month >= 4) {
                        $item->fiscal_year = $year . '-' . ($year + 1);
                    } else {
                        $item->fiscal_year = ($year - 1) . '-' . $year;
                    }
                } catch (\Exception $e) {
                    $item->fiscal_year = null;
                }
            }
        }

       
        $scope3Years = collect($data3)
            ->pluck('fiscal_year')
            ->filter()
            ->unique()
            ->sort()
            ->values()
            ->toArray();

        $years = collect(array_merge($years ?? [], $scope3Years))
            ->filter()
            ->unique()
            ->sort()
            ->values()
            ->toArray();

        if (empty($scope3Years)) {
            $scope3Years = ['2025-2026'];
        }


        $allScope3Subcategories = DB::table(CAR_PAT_MAS . ' as p')
            ->leftJoin(CAR_SUBCAT_MAS . ' as c', function ($join) {
                $join->on('c.id', '=', 'p.subcategory_id')
                    ->where('c.subcategory_status', '1');
            })
            ->where('p.status', 1)
            ->where('p.category_id', 3)
            ->orderBy('c.subcategory')
            ->select([
                'c.subcategory'
            ])
            ->distinct()
            ->get();



        $scope3 = [];

        foreach ($allScope3Subcategories as $subcatItem) {
            $subcategory = $subcatItem->subcategory ?? 'N/A';

            if (!isset($scope3[$subcategory])) {
                foreach ($years as $yr) {
                    $scope3[$subcategory][$yr] = 0;
                }
            }
        }

        foreach ($data3 as $item) {
            $subcategory = $item->subcategory ?? 'N/A';
            $year = $item->fiscal_year;
            $value = round($item->overall_result ?? 0, 2);

            if (!empty($year) && isset($scope3[$subcategory][$year])) {
                $scope3[$subcategory][$year] += $value;
            }
        }


        uksort($scope3, function ($a, $b) {
            preg_match('/CATEGORY (\d+)/', $a, $matchesA);
            preg_match('/CATEGORY (\d+)/', $b, $matchesB);

            $numA = isset($matchesA[1]) ? (int)$matchesA[1] : 0;
            $numB = isset($matchesB[1]) ? (int)$matchesB[1] : 0;

            if ($numA == $numB) {
                return 0;
            }

            return ($numA < $numB) ? -1 : 1;
        });



        $scope3_location_wise = [];

        foreach ($data3 as $item) {
            $location = $item->location ?? 'N/A';
            $year = $item->fiscal_year;
            $value = round($item->overall_result ?? 0, 2);

            if (!isset($scope3_location_wise[$location])) {
                foreach ($years as $yr) {
                    $scope3_location_wise[$location][$yr] = 0;
                }
            }

            if (!empty($year) && isset($scope3_location_wise[$location][$year])) {
                $scope3_location_wise[$location][$year] += $value;
            }
        }

        // =========================
        // OVERALL SECTION
        // =========================

        $overallData = collect($data)
            ->merge($data2)
            ->merge($data3);

        
        $overallYears = collect(array_merge($years ?? [], $years2 ?? [], $scope3Years ?? []))
            ->filter()
            ->unique()
            ->sort()
            ->values()
            ->toArray();

        if (empty($overallYears)) {
            $overallYears = ['2025-2026'];
        }

 
        $overall_location_wise = [];

        foreach ($overallData as $item) {
            $location = $item->location ?? 'N/A';
            $year = $item->fiscal_year;
            $value = round($item->overall_result ?? 0, 2);

            if (!isset($overall_location_wise[$location])) {
                foreach ($overallYears as $yr) {
                    $overall_location_wise[$location][$yr] = 0;
                }
            }

            if (!empty($year) && isset($overall_location_wise[$location][$year])) {
                $overall_location_wise[$location][$year] += $value;
            }
        }

        // -------------------------
        // OVERALL EMISSIONS
        // -------------------------
        $overall_emissions = [
            'S1S2' => [],
            'S3' => [],
            'S1S2S3' => [],
        ];

        foreach ($overallYears as $yr) {
            $overall_emissions['S1S2'][$yr] = 0;
            $overall_emissions['S3'][$yr] = 0;
            $overall_emissions['S1S2S3'][$yr] = 0;
        }

        foreach ($overallData as $item) {
            $year = $item->fiscal_year;
            $value = round($item->overall_result ?? 0, 2);
            $category = $item->category_id;

            if (empty($year)) {
                continue;
            }

            // Scope 1 + Scope 2
            if ($category == 1 || $category == 2) {
                $overall_emissions['S1S2'][$year] += $value;
            }

            // Scope 3
            if ($category == 3) {
                $overall_emissions['S3'][$year] += $value;
            }

            // Scope 1 + Scope 2 + Scope 3
            $overall_emissions['S1S2S3'][$year] += $value;
        }

  
        $total_emission = [];

        foreach ($overallYears as $yr) {
            $total_emission[$yr] = 0;
        }

        foreach ($overallData as $item) {
            $year = $item->fiscal_year;
            $value = round($item->overall_result ?? 0, 2);

            if (!empty($year) && isset($total_emission[$year])) {
                $total_emission[$year] += $value;
            }
        }

        // =========================
        // PRODUCTION
        // =========================
        $productionData = DB::table(CAR_PRO_MAS . ' as p')
            ->select([
                's.location as location',
                'p.year',
                'p.total_production',
                'p.location_id',
            ])
            ->leftJoin(CAR_LOC_MAS . ' as s', function ($join) {
                $join->on('s.id', '=', 'p.location_id')
                    ->where('s.status', '1');
            })
            ->where('p.status', '1')
            ->orderBy('s.location')
            ->orderBy('p.year')
            ->get();


        $production_years = collect($productionData)
            ->pluck('year')
            ->filter()
            ->map(function ($year) {
                return $year . '-' . ($year + 1);
            })
            ->unique()
            ->sort()
            ->values()
            ->toArray();

        if (empty($production_years)) {
            $production_years = ['2025-2026'];
        }

        $location_wise_production = [];

        foreach ($productionData as $item) {
            $location = $item->location ?? 'N/A';

            if (!isset($location_wise_production[$location])) {
                foreach ($production_years as $yr) {
                    $location_wise_production[$location][$yr] = 0;
                }
            }
        }

        foreach ($productionData as $item) {
            $location = $item->location ?? 'N/A';
            $year = !empty($item->year) ? $item->year . '-' . ($item->year + 1) : null;
            $value = round($item->total_production ?? 0, 2);

            if (!empty($year) && isset($location_wise_production[$location][$year])) {
                $location_wise_production[$location][$year] += $value;
            }
        }
       
        $all_productions = [];

        foreach ($overallYears as $yr) {
            $all_productions[$yr] = 0;
        }

        foreach ($location_wise_production as $location => $yearData) {
            foreach ($overallYears as $yr) {
                $all_productions[$yr] += $yearData[$yr] ?? 0;
            }
        }

        // =========================
        // EMISSION INTENSITY RATIO
        // =========================
        $emission_intensity_ratio = [
            'S1S2' => [],
            'S3' => [],
            'S1S2S3' => [],
        ];

        // Scope 1 + Scope 2
        foreach ($all_productions as $year => $prodValue) {
            if ($prodValue != 0) {
                $emissionValue = $overall_emissions['S1S2'][$year] ?? 0;
              
                $emission_intensity_ratio['S1S2'][$year] = round($emissionValue / $prodValue, 2);
            } else {
                $emission_intensity_ratio['S1S2'][$year] = 0;
            }
        }

        // Scope 3
        foreach ($all_productions as $year => $prodValue) {
            if ($prodValue != 0) {
                $emissionValue = $overall_emissions['S3'][$year] ?? 0;
                $emission_intensity_ratio['S3'][$year] = round($emissionValue / $prodValue, 2);
            } else {
                $emission_intensity_ratio['S3'][$year] = 0;
            }
        }

        // Scope 1 + Scope 2 + Scope 3
        foreach ($all_productions as $year => $prodValue) {
            if ($prodValue != 0) {
                $emissionValue = $overall_emissions['S1S2S3'][$year] ?? 0;
                $emission_intensity_ratio['S1S2S3'][$year] = round($emissionValue / $prodValue, 2);
            } else {
                $emission_intensity_ratio['S1S2S3'][$year] = 0;
            }
        }

        return [
            'scope1' => $scope1,
            'scope1_location_wise' => $scope1_location_wise,

            'scope2' => $scope2,
            'scope2_location_wise' => $scope2_location_wise,

            'scope3' => $scope3,
            'scope3_location_wise' => $scope3_location_wise,

            'years' => $years,
            'years2' => $years2,
            'years3' => $scope3Years,

            'overall_location_wise' => $overall_location_wise,
            'overall_emissions' => $overall_emissions,
            'total_emission' => $total_emission,
            'overallYears' => $overallYears,

            'location_wise_production' => $location_wise_production,
            'production_years' => $production_years,
            'all_productions' => $all_productions,
            'emission_intensity_ratio' => $emission_intensity_ratio,
        ];
    }
    
}
