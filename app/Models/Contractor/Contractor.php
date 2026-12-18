<?php

namespace App\Models\Contractor;

use App\Scopes\TrashScope;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
class Contractor extends Model
{
    protected $table = CONTOR;
    protected $primaryKey = 'id';
    protected $fillable = [
        'cont_id',
        'user_id',
        'cont_name',
        'cont_gender',
        'cont_dob',
        'cont_email_id',
        'cont_phone_no',
        'cont_special',
        'cont_designation',
        'cont_id_type',
        'cont_id_number',
        'cont_address',
        'cont_city',
        'cont_country',
        'cont_postal_code',
        'cont_nationality',
        'cont_company',
        'cont_location',
        'cont_unit',
        'cont_dept',
        'cert_start_date',
        'cert_end_date',
        'cert_status',
        'created_by',
        'updated_by',
        'status',
        'trash',
        'created_at',
        'updated_at',
    ];

    protected $attributes = [
        'status' => 1,
        'trash' => 'NO',
    ];
    public function list()
    {
        $request = request();
        // dd($request);
        $search = '';
        $query = $this->select(
            CONTOR . '.*',
            DB::raw("CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
            DB::raw("CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END AS location_name"),
            DB::raw("CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END AS unit_name"),
            DB::raw("CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END AS department_name")
        );
        $query = $query->leftJoin(COMP, CONTOR . '.cont_company', '=', COMP . '.id');
        $query = $query->leftJoin(LOC, CONTOR . '.cont_location', '=', LOC . '.id');
        $query = $query->leftJoin(DEPT, CONTOR . '.cont_dept', '=', DEPT . '.id');
        $query = $query->leftJoin(UNT, CONTOR . '.cont_unit', '=', UNT . '.id');
        $org_total =  $query;
        $org_total_counts = $org_total->count();
        if ($request->search['value'] != null || $request->search['value'] != '') {
            $search = $request->search['value'];
            $query->where(function ($query) use ($search) {
                $query
                    ->orWhere(CONTOR . '.cont_id', 'LIKE', '%' . $search . '%')
                    ->orWhere(CONTOR . '.cont_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(COMP . '.company_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(LOC . '.location_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(UNT . '.unit_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(DEPT . '.department_name', 'LIKE', '%' . $search . '%');
            });
        }
        if ($request->has('cont_company') && $request->cont_company) {
            $query = $query->where(CONTOR . '.cont_company', decryptId($request->cont_company));
        }
        if ($request->has('cont_location') && $request->cont_location) {
            $query = $query->where(CONTOR . '.cont_location', decryptId($request->cont_location));
        }
        if ($request->has('cont_unit') && $request->cont_unit) {
            $query = $query->where(CONTOR . '.cont_unit', decryptId($request->cont_unit));
        }
        if ($request->has('cont_dept') && $request->cont_dept) {
            $query = $query->where(CONTOR . '.cont_dept', decryptId($request->cont_dept));
        }
        if ($request->has('start_date') && !empty($request->start_date)) {
            $startDate = Carbon::createFromFormat('d-m-Y', $request->start_date)->startOfDay()->format('Y-m-d H:i:s');
            $query->where(CONTOR . '.created_at', '>=', $startDate);
        }
        if ($request->has('end_date') && !empty($request->end_date)) {
            $endDate = Carbon::createFromFormat('d-m-Y', $request->end_date)->endOfDay()->format('Y-m-d H:i:s');
            $query->where(CONTOR . '.created_at', '<=', $endDate);
        }
        if ($request->has('start_date') && !empty($request->start_date) && $request->has('end_date') && !empty($request->end_date)) {
            $startDate = Carbon::createFromFormat('d-m-Y', $request->start_date)->startOfDay()->format('d-m-Y H:i:s');
            $endDate = Carbon::createFromFormat('d-m-Y', $request->end_date)->endOfDay()->format('Y-m-d H:i:s');
            $query->whereBetween(CONTOR . '.created_at', [$startDate, $endDate]);
        }

            //dashboard Filters
        if ($request->has('dashboard_comp') && $request->dashboard_comp) {
            $query = $query->where(CONTOR .'.cont_company', decryptId($request->dashboard_comp));
        }
        if ($request->has('dashboard_loc') && $request->dashboard_loc) {
            $query = $query->where(CONTOR .'.cont_location', decryptId($request->dashboard_loc));
        }
         if ($request->has('dashboard_unit') && $request->dashboard_unit) {
            $query = $query->where(CONTOR .'.cont_unit', decryptId($request->dashboard_unit));
        }
        if ($request->has('dashboard_department') && $request->dashboard_department) {
            $query = $query->where(CONTOR .'.cont_dept', decryptId($request->dashboard_department));
        }
        if ($request->has('dashboard_start_date') && !empty($request->dashboard_start_date)) {
            $startDate = Carbon::parse( $request->dashboard_start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(CONTOR . '.created_at', '>=', $startDate);
        }

        if ($request->has('dashboard_end_date') && !empty($request->dashboard_end_date)) {
            $endDate = Carbon::parse( $request->dashboard_end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(CONTOR . '.created_at', '<=', $endDate);
        }
        $data_count = $query;
        $total_records = $data_count->count();
        $query->orderBy('id', 'DESC');
        if (isset($request->length) && $request->length != -1) {
            $query->offset($request->start ?? 0)->limit($request->length);
        }
        $data = $query->get();
        $datas = array(
            'data' => $data,
            'total_records' => $org_total_counts,
            'filter_records' => $total_records,
        );
        return $datas;
    }
    public function store( $id)
    {
        $request = request();
        $nationality = $request->cont_nationality == 'Other'
            ? $request->other_nationality
            : $request->cont_nationality;
        $insert_array = array(
            'cont_id' => $request->cont_id,
            'user_id' => $id,
            'cont_name' => $request->cont_name,
            'cont_gender' => $request->cont_gender,
            'cont_dob' => $request->cont_dob,
            'cont_email_id' => $request->cont_email_id,
            'cont_phone_no' => $request->cont_phone_no,
            'cont_special' => $request->cont_special,
            'cont_designation' => $request->cont_designation,
            'cont_id_type' => $request->cont_id_type,
            'cont_id_number' => $request->cont_id_number,
            'cont_address' => $request->cont_address,
            'cont_city' => $request->cont_city,
            'cont_country' => $request->cont_country,
            'cont_postal_code' => $request->cont_postal_code,
            'cont_nationality' =>  $nationality,
            'cont_company' => decryptId($request->cont_company),
            'cont_location' => decryptId($request->cont_location),
            'cont_unit' => decryptId($request->cont_unit),
            'cont_dept' => decryptId($request->cont_dept),
            'created_by' => Auth::id()
        );
        $createdRecord = $this->create($insert_array);
        return $createdRecord;
    }

    public function UniqueCheck($data, $cont_email_id)
    {
        if ($data) {
            return $this->where('cont_id', $data)->get();
        }
        if ($cont_email_id) {
            return $this->where('cont_email_id', $cont_email_id)->get();
        }
    }

    public function ExistuniqueCheck($cont_id, $cont_email_id, $id)
    {
        if ($cont_id) {
            return $this->where('cont_id',  $cont_id)->where('id', '!=', $id)->get();
        }
        if ($cont_email_id) {
            return $this->where('cont_email_id',  $cont_email_id)->where('id', '!=', $id)->get();
        }
    }
    public function updatecontractor($id)
    {
        $request = request();
        $nationality = $request->cont_nationality == 'Other'
            ? $request->other_nationality
            : $request->cont_nationality;
        $update_array = [
            'cont_id' => $request->cont_id,
            'cont_name' => $request->cont_name,
            'cont_gender' => $request->cont_gender,
            'cont_dob' => $request->cont_dob,
            'cont_email_id' => $request->cont_email_id,
            'cont_phone_no' => $request->cont_phone_no,
            'cont_special' => $request->cont_special,
            'cont_designation' => $request->cont_designation,
            'cont_id_type' => $request->cont_id_type,
            'cont_id_number' => $request->cont_id_number,
            'cont_address' => $request->cont_address,
            'cont_city' => $request->cont_city,
            'cont_country' => $request->cont_country,
            'cont_postal_code' => $request->cont_postal_code,
            'cont_nationality' =>  $nationality,
            'cont_company' => decryptId($request->cont_company),
            'cont_location' => decryptId($request->cont_location),
            'cont_unit' => decryptId($request->cont_unit),
            'cont_dept' => decryptId($request->cont_dept),
            'updated_by' => Auth::id()

        ];
        $updatedRecord = $this->where('id', $id)->update($update_array);
    }
    public function deleteallrecord($id)
    {
        $update_data = array(
            'trash' => 'YES',
            'status' => '0',
        );
        return $this->where('id', $id)->update($update_data);
    }
    public function exportdata()
    {
        $request = request();
        $query = $this->select(
            CONTOR . '.*',
            DB::raw("CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
            DB::raw("CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END AS location_name"),
            DB::raw("CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END AS unit_name"),
            DB::raw("CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END AS department_name")
        );
        $query = $query->leftJoin(COMP, CONTOR . '.cont_company', '=', COMP . '.id');
        $query = $query->leftJoin(LOC, CONTOR . '.cont_location', '=', LOC . '.id');
        $query = $query->leftJoin(DEPT, CONTOR . '.cont_dept', '=', DEPT . '.id');
        $query = $query->leftJoin(UNT, CONTOR . '.cont_unit', '=', UNT . '.id');
        $query = $query->where(CONTOR . '.trash', 'NO');
        if (!empty($request->search)) {
            $search = $request->search;
            $query->where(function ($query) use ($search) {
                $query
                    ->orWhere(CONTOR . '.cont_id', 'LIKE', '%' . $search . '%')
                    ->orWhere(CONTOR . '.cont_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(COMP . '.company_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(LOC . '.location_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(UNT . '.unit_name', 'LIKE', '%' . $search . '%')
                    ->orWhere(DEPT . '.department_name', 'LIKE', '%' . $search . '%');
            });
        }
        if ($request->has('cont_company') && $request->cont_company) {
            $query->where(CONTOR . '.cont_company', decryptId($request->cont_company));
        }
        if ($request->has('cont_location') && $request->cont_location) {
            $query->where(CONTOR . '.cont_location', decryptId($request->cont_location));
        }
        if ($request->has('cont_unit') && $request->cont_unit) {
            $query->where(CONTOR . '.cont_unit', decryptId($request->cont_unit));
        }
        if ($request->has('cont_dept') && $request->cont_dept) {
            $query->where(CONTOR . '.cont_dept', decryptId($request->cont_dept));
        }
        if ($request->has('start_date') && !empty($request->start_date)) {
            $startDate = Carbon::createFromFormat('Y-m-d', $request->start_date)->startOfDay()->format('Y-m-d H:i:s');
            $query->where(CONTOR . '.created_at', '>=', $startDate);
        }
        if ($request->has('end_date') && !empty($request->end_date)) {
            $endDate = Carbon::createFromFormat('Y-m-d', $request->end_date)->endOfDay()->format('Y-m-d H:i:s');
            $query->where(CONTOR . '.created_at', '<=', $endDate);
        }
        if ($request->has('start_date') && !empty($request->start_date) && $request->has('end_date') && !empty($request->end_date)) {
            $startDate = Carbon::createFromFormat('Y-m-d', $request->start_date)->startOfDay()->format('Y-m-d H:i:s');
            $endDate = Carbon::createFromFormat('Y-m-d', $request->end_date)->endOfDay()->format('Y-m-d H:i:s');
            $query->whereBetween(CONTOR . '.created_at', [$startDate, $endDate]);
        }
              //dashboard Filters
        if ($request->has('dashboard_comp') && $request->dashboard_comp) {
            $query = $query->where(CONTOR .'.cont_company', decryptId($request->dashboard_comp));
        }
        if ($request->has('dashboard_loc') && $request->dashboard_loc) {
            $query = $query->where(CONTOR .'.cont_location', decryptId($request->dashboard_loc));
        }
         if ($request->has('dashboard_unit') && $request->dashboard_unit) {
            $query = $query->where(CONTOR .'.cont_unit', decryptId($request->dashboard_unit));
        }
        if ($request->has('dashboard_department') && $request->dashboard_department) {
            $query = $query->where(CONTOR .'.cont_dept', decryptId($request->dashboard_department));
        }
        if ($request->has('dashboard_start_date') && !empty($request->dashboard_start_date)) {
            $startDate = Carbon::parse( $request->dashboard_start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(CONTOR . '.created_at', '>=', $startDate);
        }

        if ($request->has('dashboard_end_date') && !empty($request->dashboard_end_date)) {
            $endDate = Carbon::parse( $request->dashboard_end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(CONTOR . '.created_at', '<=', $endDate);
        }
        $query->orderBy('id', 'DESC');
        $data = $query->get();
        return $data;
    }
    public function selectOne($id)
    {
        $data = $this->select(
            CONTOR . '.*',
            COMP . '.company_name',
            DEPT . '.department_name',
            LOC . '.location_name',
            UNT . '.unit_name',
        )
            ->leftJoin(COMP, CONTOR . '.cont_company', '=', COMP . '.id')
            ->leftJoin(LOC, CONTOR . '.cont_location', '=', LOC . '.id')
            ->leftJoin(DEPT, CONTOR . '.cont_dept', '=', DEPT . '.id')
            ->leftJoin(UNT, CONTOR . '.cont_unit', '=', UNT . '.id')
            ->where(CONTOR . '.id', $id)
            ->first();

        return $data;
    }
         public static function getContractorCardStatus($company_id = null,$location_id=null,$unit_id =null,$department_id=null,$start_date=null,$end_date=null)
    {
        $query = self::query();
        if (!empty($company_id)) {
            $query->where(CONTOR . '.cont_company', decryptId($company_id));
        }
         if (!empty($location_id)) {
            $query->where(CONTOR . '.cont_location', decryptId($location_id));
        }
        if (!empty($unit_id)) {
            $query->where(CONTOR . '.cont_unit', decryptId($unit_id));
        }
         if (!empty($department_id)) {
            $query->where(CONTOR . '.cont_dept', decryptId($department_id));
        }
         if (!empty($start_date)) {
            $startDate = Carbon::parse($start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(CONTOR . '.created_at', '>=', $startDate);
        }

        if (!empty($end_date)) {
            $endDate = Carbon::parse($end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(CONTOR . '.created_at', '<=', $endDate);
        }


    $baseQuery = (clone $query)
        ->where(CONTOR . '.trash', 'NO');

    $ContractorTotal = (clone $baseQuery)->count();

    return [
        'contractor_total' => $ContractorTotal
    ];
    }

   public function ContractorActivate($id)
    {
        $update_data = array(
            'status' => 2,
        );
        return $this->where('user_id', $id)->update($update_data);
    }
      public function ContractorDeActivate($id)
    {
        $update_data = array(
            'status' => 3,
        );
        return $this->where('user_id', $id)->update($update_data);
    }
    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(CONTOR));
    }
}
