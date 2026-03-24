<?php

namespace App\Models\Machinery_Management;

use App\Scopes\TrashScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
class Mach_Machinery_Model extends Model
{
    protected $table = MACH_MACHINE;
    protected $primaryKey = 'id';
    protected $fillable = [
        'mach_unique_id',
        'company_id',
        'location_id',
        'unit_id',
        'department_id',
        'machine_name',
        'model_name',
        'machine_no',
        'supplier',
        'manufacturer_name',
        'machine_date',
        'insurance_date',
        'warrenty_period',
        'warrenty_type',
        'machine_desc',
        'reported_date',
        'reported_by',
        'status',
        'trash',
        'created_by',
        'updated_by',
    ];


    protected $attributes = [
        'status' => 1,
        'trash' => 'NO',
    ];

public function list()
    {
        $request = request();
        // dd($request);
        $user = Auth::user();
        $user_type = $user->role;
        $user_clid = $user->company_id;
        $search = '';
        $userid = $user->id;
        $MachinePermission = PERMIS;

        $query = $this->select(
            MACH_MACHINE . '.*',
            DB::raw("CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
            DB::raw("CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END AS location_name"),
            DB::raw("CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END AS unit_name"),
            DB::raw("CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END AS department_name"),
            DB::raw("CASE WHEN " . MACH_SUP_MAS . ".supplier_status = '0' THEN NULL ELSE " . MACH_SUP_MAS . ".company_name END AS supplier_name"),
        );

        $query = $query->leftJoin(COMP, MACH_MACHINE . '.company_id', '=', COMP . '.id');
        $query = $query->leftJoin(LOC, MACH_MACHINE . '.location_id', '=', LOC . '.id');
        $query = $query->leftJoin(DEPT, MACH_MACHINE . '.department_id', '=', DEPT . '.id');
        $query = $query->leftJoin(UNT, MACH_MACHINE . '.unit_id', '=', UNT . '.id');
        $query = $query->leftJoin(MACH_SUP_MAS, MACH_MACHINE . '.supplier', '=', MACH_SUP_MAS . '.id');

        // Permission-based filters
        if (in_array($user_type, $MachinePermission['view_supadmin'])) {
            $query->where(MACH_MACHINE . '.status', '1');
        } elseif (in_array($user_type, $MachinePermission['view_ad'])) {
            $query->where(MACH_MACHINE . '.status', '1');
            $query->where(MACH_MACHINE . '.company_id', $user_clid);
        } elseif (in_array($user_type, $MachinePermission['view_assigner'])) {
            $query->where(MACH_MACHINE . '.status', '1');
        } elseif (in_array($user_type, $MachinePermission['plant_head'])) {
            $query->where(MACH_MACHINE . '.status', '1');
        }  else {
            $query->where(MACH_MACHINE . '.status', '1')
                ->where(MACH_MACHINE . '.reported_by', $userid);
        }

        // Search
        if ($request->search['value'] != null || $request->search['value'] != '') {
            $search = $request->search['value'];
            $query->where(function ($query) use ($search) {
                $query->orWhere(MACH_MACHINE . '.mach_unique_id', 'LIKE', '%' . $search . '%')
                    ->orWhere(MACH_MACHINE . '.machine_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(COMP . '.company_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(LOC . '.location_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(UNT . '.unit_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(DEPT . '.department_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(MACH_MACHINE . '.created_at', 'LIKE', '%' . $search . '%')
                    ->orWhere(MACH_SUP_MAS . '.company_name', 'LIKE', '%' . $search . '%');

            });
        }


        // Filters

        if ($request->has('cont_company') && $request->cont_company) {
            $query->where(MACH_MACHINE . '.company_id', decryptId($request->cont_company));
        }

        if ($request->has('cont_location') && $request->cont_location) {
            $query->where(MACH_MACHINE . '.location_id', decryptId($request->cont_location));
        }
        if ($request->has('cont_unit') && $request->cont_unit) {
            $query->where(MACH_MACHINE . '.unit_id', decryptId($request->cont_unit));
        }
        if ($request->has('cont_dept') && $request->cont_dept) {
            $query->where(MACH_MACHINE . '.department_id', decryptId($request->cont_dept));
        }
        //dashboard filters
        if ($request->has('dashboard_comp') && $request->dashboard_comp) {
            $query = $query->where(MACH_MACHINE .'.company_id', decryptId($request->dashboard_comp));
        }
        if ($request->has('dashboard_loc') && $request->dashboard_loc) {
            $query = $query->where(MACH_MACHINE .'.location_id', decryptId($request->dashboard_loc));
        }
         if ($request->has('dashboard_unit') && $request->dashboard_unit) {
            $query = $query->where(MACH_MACHINE .'.unit_id', decryptId($request->dashboard_unit));
        }
        if ($request->has('dashboard_department') && $request->dashboard_department) {
            $query = $query->where(MACH_MACHINE .'.department_id', decryptId($request->dashboard_department));
        }


        if ($request->has('dashboard_month') && $request->dashboard_month) {

            $query->whereMonth(
                MACH_MACHINE . '.created_at',
                (int)$request->dashboard_month
            );
        }
        if ($request->has('dashboard_start_date') && !empty($request->dashboard_start_date)) {
            $startDate = Carbon::parse( $request->dashboard_start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(MACH_MACHINE . '.created_at', '>=', $startDate);
        }

        if ($request->has('dashboard_end_date') && !empty($request->dashboard_end_date)) {
            $endDate = Carbon::parse( $request->dashboard_end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(MACH_MACHINE . '.created_at', '<=', $endDate);
        }


        $org_total_counts = $query->count();

        $query->orderBy(MACH_MACHINE . '.id', 'DESC');
        if ($request->length != -1) {
            $query->offset($request->start)->limit($request->length);
        }
        $data = $query->get();
        // foreach ($data as $row) {
        //     $row->status_text = getObsStatus($row->obs_app_status);
        // }
        return [
            'data' => $data,
            'total_records' => $org_total_counts,
            'filter_records' => $org_total_counts,
        ];
    }


 public function store()
    {
        $request = request();
        $insert_array = array(
            'mach_unique_id'   => $request->unique_id ?? null,
            'company_id'       => !empty($request->cont_company) ? decryptId($request->cont_company) : null,
            'location_id'      => !empty($request->cont_location) ? decryptId($request->cont_location) : null,
            'unit_id'          => !empty($request->cont_unit) ? decryptId($request->cont_unit) : null,
            'department_id'    => !empty($request->cont_dept) ? decryptId($request->cont_dept) : null,
            'machine_name'     => $request->machine_name ?? null,
            'model_name'       => $request->model_name ?? null,
            'machine_no'       => $request->machine_no ?? null,
            'supplier'         => !empty($request->supplier) ? decryptId($request->supplier) : null,
            'manufacturer_name'=> $request->manufacturer_name ?? null,
            'warrenty_period'  => $request->warrenty_period ?? null,
            'warrenty_type'    => $request->warrenty_type ?? null,
            'machine_desc'     => $request->machine_desc ?? null,
            'machine_date'     => !empty($request->machine_date) ? DBdateformat($request->machine_date) : null,
            'insurance_date'   => !empty($request->insurance_date) ? DBdateformat($request->insurance_date) : null,
            'reported_date'    => !empty($request->reported_date) ? DBdatetimeformat($request->reported_date) : null,
            'reported_by'      => $request->reported_by ?? null,
            'created_by'       => Auth::id()
        );
        return $this->create($insert_array);
    }
     public function exportdata()
    {
        $request = request();
        $user = Auth::user();
        $user_type = $user->role;
        $user_clid = $user->company_id;
        $search = '';
        $userid =   $user->id;
        $MachinePermission = PERMIS;


        $query = $this->select(
            MACH_MACHINE . '.*',
            DB::raw("CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
            DB::raw("CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END AS location_name"),
            DB::raw("CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END AS unit_name"),
            DB::raw("CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END AS department_name"),
            DB::raw("CASE WHEN " . MACH_SUP_MAS . ".supplier_status = '0' THEN NULL ELSE " . MACH_SUP_MAS . ".company_name END AS supplier_name"),
        );

        $query = $query->leftJoin(COMP, MACH_MACHINE . '.company_id', '=', COMP . '.id');
        $query = $query->leftJoin(LOC, MACH_MACHINE . '.location_id', '=', LOC . '.id');
        $query = $query->leftJoin(DEPT, MACH_MACHINE . '.department_id', '=', DEPT . '.id');
        $query = $query->leftJoin(UNT, MACH_MACHINE . '.unit_id', '=', UNT . '.id');
        $query = $query->leftJoin(MACH_SUP_MAS, MACH_MACHINE . '.supplier', '=', MACH_SUP_MAS . '.id');


        // Permission-based filters
          if (in_array($user_type, $MachinePermission['view_supadmin'])) {
            $query->where(MACH_MACHINE . '.status', '1');
        } elseif (in_array($user_type, $MachinePermission['view_ad'])) {
            $query->where(MACH_MACHINE . '.status', '1');
            $query->where(MACH_MACHINE . '.company_id', $user_clid);
        } elseif (in_array($user_type, $MachinePermission['view_assigner'])) {
            $query->where(MACH_MACHINE . '.status', '1');
        } elseif (in_array($user_type, $MachinePermission['plant_head'])) {
            $query->where(MACH_MACHINE . '.status', '1');
        }  else {
            $query->where(MACH_MACHINE . '.status', '1')
                ->where(MACH_MACHINE . '.reported_by', $userid);
        }


        // Search
        if (!empty($request->search)) {
                $search = $request->search;
                $query->where(function ($query) use ($search) {
                $query->orWhere(MACH_MACHINE . '.mach_unique_id', 'LIKE', '%' . $search . '%')
                    ->orWhere(MACH_MACHINE . '.machine_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(COMP . '.company_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(LOC . '.location_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(UNT . '.unit_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(DEPT . '.department_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(MACH_MACHINE . '.created_at', 'LIKE', '%' . $search . '%')
                    ->orWhere(MACH_SUP_MAS . '.company_name', 'LIKE', '%' . $search . '%');
            });
        }

        // Filters
         if ($request->has('cont_company') && $request->cont_company) {
            $query->where(MACH_MACHINE . '.company_id', decryptId($request->cont_company));
        }

        if ($request->has('cont_location') && $request->cont_location) {
            $query->where(MACH_MACHINE . '.location_id', decryptId($request->cont_location));
        }
        if ($request->has('cont_unit') && $request->cont_unit) {
            $query->where(MACH_MACHINE . '.unit_id', decryptId($request->cont_unit));
        }
        if ($request->has('cont_dept') && $request->cont_dept) {
            $query->where(MACH_MACHINE . '.department_id', decryptId($request->cont_dept));
        }

         //dashboard filters
        if ($request->has('dashboard_comp') && $request->dashboard_comp) {
            $query = $query->where(MACH_MACHINE .'.company_id', decryptId($request->dashboard_comp));
        }
        if ($request->has('dashboard_loc') && $request->dashboard_loc) {
            $query = $query->where(MACH_MACHINE .'.location_id', decryptId($request->dashboard_loc));
        }
         if ($request->has('dashboard_unit') && $request->dashboard_unit) {
            $query = $query->where(MACH_MACHINE .'.unit_id', decryptId($request->dashboard_unit));
        }
        if ($request->has('dashboard_department') && $request->dashboard_department) {
            $query = $query->where(MACH_MACHINE .'.department_id', decryptId($request->dashboard_department));
        }

        if ($request->has('dashboard_month') && $request->dashboard_month) {

            $query->whereMonth(
                MACH_MACHINE . '.created_at',
                (int)$request->dashboard_month
            );
        }
        if ($request->has('dashboard_start_date') && !empty($request->dashboard_start_date)) {
            $startDate = Carbon::parse( $request->dashboard_start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(MACH_MACHINE . '.created_at', '>=', $startDate);
        }

        if ($request->has('dashboard_end_date') && !empty($request->dashboard_end_date)) {
            $endDate = Carbon::parse( $request->dashboard_end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(MACH_MACHINE . '.created_at', '<=', $endDate);
        }


        $query->orderBy(MACH_MACHINE . '.id', 'DESC');
        $data = $query->get();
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
    public function getmachinedata($id)
    {
        $supdata = $this->where(column: [
            ['id', '=', $id],
        ])->first();
        return $supdata ;
    }

      public function updates()
    {
        $request = request();
        $id = $request->id;
          $data = [
            'mach_unique_id'    => $request->unique_id ?? null,

            'company_id'        => !empty($request->cont_company) ? decryptId($request->cont_company) : null,
            'location_id'       => !empty($request->cont_location) ? decryptId($request->cont_location) : null,
            'unit_id'           => !empty($request->cont_unit) ? decryptId($request->cont_unit) : null,
            'department_id'     => !empty($request->cont_dept) ? decryptId($request->cont_dept) : null,

            'machine_name'      => !empty($request->machine_name) ? $request->machine_name : null,
            'model_name'        => !empty($request->model_name) ? $request->model_name : null,
            'machine_no'        => !empty($request->machine_no) ? $request->machine_no : null,

            'supplier'          => !empty($request->supplier) ? decryptId($request->supplier) : null,

            'manufacturer_name' => !empty($request->manufacturer_name) ? $request->manufacturer_name : null,
            'warrenty_period'   => !empty($request->warrenty_period) ? $request->warrenty_period : null,
            'warrenty_type'     => !empty($request->warrenty_type) ? $request->warrenty_type : null,
            'machine_desc'      => !empty($request->machine_desc) ? $request->machine_desc : null,

            'machine_date'      => !empty($request->machine_date) ? DBdateformat($request->machine_date) : null,
            'insurance_date'    => !empty($request->insurance_date) ? DBdateformat($request->insurance_date) : null,
            'reported_date'     => !empty($request->reported_date) ? DBdatetimeformat($request->reported_date) : null,

            'reported_by'       => !empty($request->reported_by) ? $request->reported_by : null,

            'updated_by'        => Auth::id()
        ];

        $this->where('id', $id)->update($data);
        return response()->json(['status' => 'success']);
    }

      public static function getscheCardStatus($company_id = null, $location_id = null, $unit_id = null, $department_id = null,$start_date=null,$end_date=null)
    {

        $query = self::query();
        if (!empty($company_id)) {
            $query->where(MACH_MACHINE . '.company_id', decryptId($company_id));
        }

        if (!empty($location_id)) {
            $query->where(MACH_MACHINE . '.location_id', decryptId($location_id));
        }

        if (!empty($unit_id)) {
            $query->where(MACH_MACHINE . '.unit_id', decryptId($unit_id));
        }
        if (!empty($department_id)) {
            $query->where(MACH_MACHINE . '.department_id', decryptId($department_id));
        }
        if (!empty($start_date)) {
            $startDate = Carbon::parse($start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(MACH_MACHINE . '.created_at', '>=', $startDate);
        }

        if (!empty($end_date)) {
            $endDate = Carbon::parse($end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(MACH_MACHINE . '.created_at', '<=', $endDate);
        }

    $baseQuery = (clone $query)
        ->where(MACH_MACHINE . '.status', 1);

    $machinetotal = (clone $baseQuery)->count();

    return [
        'machine_total' => $machinetotal

    ];

    }


     public function getmachinemonthwise( $company_id = null, $location_id = null,$unit_id = null,$department_id=null,$start_date= null,$end_date= null) {

        $query = self::query()
            ->where(MACH_MACHINE . '.status', '!=', 0);

        if (!empty($company_id)) {
            $query->where(MACH_MACHINE . '.company_id', decryptId($company_id));
        }

        if (!empty($location_id)) {
            $query->where(MACH_MACHINE . '.location_id', decryptId($location_id));
        }
        if (!empty($unit_id)) {
            $query->where(MACH_MACHINE . '.unit_id', decryptId($unit_id));
        }
        if (!empty($department_id)) {
            $query->where(MACH_MACHINE . '.department_id', decryptId($department_id));
        }
        if (!empty($start_date)) {
            $startDate = Carbon::parse($start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(MACH_MACHINE . '.created_at', '>=', $startDate);
        }

        if (!empty($end_date)) {
            $endDate = Carbon::parse($end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(MACH_MACHINE . '.created_at', '<=', $endDate);
        }
        return $query->select(
        DB::raw('MONTH(' . MACH_MACHINE . '.created_at) as month'),
        DB::raw('COUNT(*) as count')
        )
        ->groupBy(DB::raw('MONTH(' . MACH_MACHINE . '.created_at)'))
        ->orderBy(DB::raw('MONTH(' . MACH_MACHINE . '.created_at)'))
        ->get();
    }
    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(MACH_MACHINE));
    }
}
