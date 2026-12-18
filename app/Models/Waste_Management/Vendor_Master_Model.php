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


class Vendor_Master_Model extends Model
{
        use  HasFactory;
        protected $table = WAS_VEN_MAIN_FLOW;
        protected $primaryKey = 'vendor_auto_id';
        protected $fillable = [
            'vendor_un_id',
            'vendor_reporter_type_id',
            'vendor_reporter_id',
            'vendor_reporter_desg_id',
            'vendor_comp_id',
            'vendor_loc_id',
            'vendor_spec_loc_id',
            'vendor_spec_loc_other',
            'vendor_dept_id',
            'vendor_report_datetime',
            'vendor_name',
            'vendor_category_id',
            'vendor_category',
            'vendor_contact_person',
            'vendor_tel_num',
            'vendor_addr1',
            'vendor_addr2',
            'vendor_city',
            'vendor_state',
            'vendor_country',
            'vendor_zipcode',
            'cron_sent_data',
            'cron_sent_times',
            'vendor_status',
            'trash',
            'created_by',
            'updated_by',
            'created_at',
            'updated_at'
        ];
        protected $attributes = [
            'vendor_status' => '1',
            'trash' => 'NO',
        ];
        public function list()
        {
            $request = request();
            $query = $this->select(
            WAS_VEN_MAIN_FLOW .'.*',
            DB::raw("CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
            DB::raw("CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END AS location_name"),
            DB::raw("CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END AS unit_name"),
            DB::raw("CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END AS department_name"),
            DB::raw("CASE WHEN " . WAS_CAT_MAS . ".was_main_cat_status = '0' THEN NULL ELSE " . WAS_CAT_MAS . ".was_main_cat_name END AS category_name"),
            DB::raw("CASE WHEN " . USRS . ".status = '0' THEN NULL ELSE  " . USRS . ".name END AS reported_person_name"),
           );
            $query->leftJoin(COMP, WAS_VEN_MAIN_FLOW .'.vendor_comp_id', '=', COMP .'.id');
            $query->leftJoin(LOC, WAS_VEN_MAIN_FLOW .'.vendor_spec_loc_id', '=', LOC .'.id');
            $query->leftJoin(DEPT, WAS_VEN_MAIN_FLOW .'.vendor_dept_id', '=', DEPT .'.id');
            $query->leftJoin(UNT, WAS_VEN_MAIN_FLOW .'.vendor_loc_id', '=', UNT .'.id');
            $query->leftJoin(USRS, WAS_VEN_MAIN_FLOW .'.vendor_reporter_id', '=', USRS .'.id');
            $query->leftJoin(WAS_CAT_MAS, WAS_VEN_MAIN_FLOW .'.vendor_category_id', '=', WAS_CAT_MAS .'.was_main_cat_id');
            if (!empty($request->cont_company)) {
                $query->where(WAS_VEN_MAIN_FLOW .'.vendor_comp_id', decryptId($request->cont_company));
            }
            if (!empty($request->cont_unit)) {
                $query->where(WAS_VEN_MAIN_FLOW .'.vendor_loc_id', decryptId($request->cont_unit));
            }
            if (!empty($request->cont_location)) {
                $query->where(WAS_VEN_MAIN_FLOW .'.vendor_spec_loc_id', decryptId($request->cont_location));
            }
            if (!empty($request->cont_dept)) {
                $query->where(WAS_VEN_MAIN_FLOW .'.vendor_dept_id', decryptId($request->cont_dept));
            }
            // Date filter
            if ($request->has('start_date') && !empty($request->start_date)) {
                $startDate = Carbon::parse( $request->start_date)
                    ->startOfDay()
                    ->format('Y-m-d H:i:s');
                $query->where(WAS_VEN_MAIN_FLOW . '.created_at', '>=', $startDate);
            }
            if ($request->has('end_date') && !empty($request->end_date)) {
                $endDate = Carbon::parse( $request->end_date)
                    ->endOfDay()
                    ->format('Y-m-d H:i:s');
                $query->where(WAS_VEN_MAIN_FLOW . '.created_at', '<=', $endDate);
            }
            $org_total =  $query;
            $org_total_counts = $org_total->count();
            $data_count = $query;
            $total_records = $data_count->count();
            $query->orderBy('vendor_auto_id', 'DESC');
            if ($request->filled('length') && $request->length != -1 && is_numeric($request->length)) {
                $query->offset((int)$request->start)->limit((int)$request->length);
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
            $inspidUniq = getsequence('waste_vendor');
            $request = request();
            $insert_array = array(
                'vendor_un_id' =>$inspidUniq,
                'vendor_reporter_id' =>$request->atar_report_id,
                'vendor_reporter_desg_id'=>$request->atar_desg_id,
                'vendor_comp_id'=>decryptId($request->cont_company),
                'vendor_loc_id'=>decryptId($request->cont_unit),
                'vendor_spec_loc_id'=>decryptId($request->cont_location),
                'vendor_dept_id'=>decryptId($request->cont_dept),
                'vendor_category_id'=>$request->main_category_id,
                'vendor_contact_person'=>$request->contact_person,
                'vendor_name'=>$request->vendor_name,
                'vendor_tel_num'=>$request->telephone,
                'vendor_addr1'=>$request->address_1,
                'vendor_addr2'=>$request->address_2,
                'vendor_city'=>$request->city,
                'vendor_state'=>$request->state,
                'vendor_country'=>$request->country,
                'vendor_zipcode'=>$request->zipcode,
                'vendor_report_datetime' => $request->atar_report_datetime,
                'created_by' => Auth::id()
            );
            return $this->create($insert_array);
        }
        public function updates($vendor_auto_id)
        {
            $request = request();

            $update_array = array(
                'vendor_reporter_id' =>$request->atar_report_id,
                'vendor_reporter_desg_id'=>$request->atar_desg_id,
                'vendor_comp_id'=>decryptId($request->cont_company),
                'vendor_loc_id'=>decryptId($request->cont_unit),
                'vendor_spec_loc_id'=>decryptId($request->cont_location),
                'vendor_dept_id'=>decryptId($request->cont_dept),
                'vendor_category_id'=>$request->main_category_id,
                'vendor_contact_person'=>$request->contact_person,
                'vendor_name'=>$request->vendor_name,
                'vendor_tel_num'=>$request->telephone,
                'vendor_addr1'=>$request->address_1,
                'vendor_addr2'=>$request->address_2,
                'vendor_city'=>$request->city,
                'vendor_state'=>$request->state,
                'vendor_country'=>$request->country,
                'vendor_zipcode'=>$request->zipcode,
                'vendor_report_datetime' => $request->vendor_report_datetime,
                'updated_by' => Auth::id()
            );
            return $this->where('vendor_auto_id', $vendor_auto_id)->update($update_array);
        }
        public function deleterecord($id)
        {
            $update_data = array(
                'vendor_status' => '0',
                'trash' => 'YES',
            );
            return $this->where('vendor_auto_id', $id)->update($update_data);
        }
        public function exportdata()
        {
            $search = '';
            try {
            $request = request();
            $query = $this->select(
                WAS_VEN_MAIN_FLOW .'.*',
                DB::raw("CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
                DB::raw("CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END AS location_name"),
                DB::raw("CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END AS unit_name"),
                DB::raw("CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END AS department_name"),
                DB::raw("CASE WHEN " . WAS_CAT_MAS . ".was_main_cat_status = '0' THEN NULL ELSE " . WAS_CAT_MAS . ".was_main_cat_name END AS category_name"),
                DB::raw("CASE WHEN  " . USRS . ".status = '0' THEN NULL ELSE  " . USRS . ".name END AS reported_person_name"),
            );
            $query->leftJoin(COMP, WAS_VEN_MAIN_FLOW .'.vendor_comp_id', '=', COMP .'.id');
            $query->leftJoin(LOC, WAS_VEN_MAIN_FLOW .'.vendor_spec_loc_id', '=', LOC .'.id');
            $query->leftJoin(DEPT, WAS_VEN_MAIN_FLOW .'.vendor_dept_id', '=', DEPT .'.id');
            $query->leftJoin(UNT, WAS_VEN_MAIN_FLOW .'.vendor_loc_id', '=', UNT .'.id');
            $query->leftJoin(USRS, WAS_VEN_MAIN_FLOW .'.vendor_reporter_id', '=', USRS .'.id');
            $query->leftJoin(WAS_CAT_MAS, WAS_VEN_MAIN_FLOW .'.vendor_category_id', '=', WAS_CAT_MAS .'.was_main_cat_id');
            if (!empty($request->cont_company)) {
                $query->where(WAS_VEN_MAIN_FLOW .'.vendor_comp_id', decryptId($request->cont_company));
            }
            if (!empty($request->cont_unit)) {
                $query->where(WAS_VEN_MAIN_FLOW .'.vendor_loc_id', decryptId($request->cont_unit));
            }
            if (!empty($request->cont_location)) {
                $query->where(WAS_VEN_MAIN_FLOW .'.vendor_spec_loc_id', decryptId($request->cont_location));
            }

            if (!empty($request->cont_dept)) {
                $query->where(WAS_VEN_MAIN_FLOW .'.vendor_dept_id', decryptId($request->cont_dept));
            }

            // Date filter
             if ($request->has('start_date') && !empty($request->start_date)) {
                $startDate = Carbon::parse( $request->start_date)
                    ->startOfDay()
                    ->format('Y-m-d H:i:s');
                $query->where(WAS_VEN_MAIN_FLOW . '.created_at', '>=', $startDate);
            }
            if ($request->has('end_date') && !empty($request->end_date)) {
                $endDate = Carbon::parse( $request->end_date)
                    ->endOfDay()
                    ->format('Y-m-d H:i:s');
                $query->where(WAS_VEN_MAIN_FLOW . '.created_at', '<=', $endDate);
            }
            if (!empty($request->search)) {
                $search = $request->search;
                $query->where(function ($query) use ($search) {
                    $query
                        ->orWhere('vendor_un_id', 'LIKE', '%' . $search . '%')
                        ->orWhere('company_name', 'LIKE', '%' . $search . '%')
                        ->orWhere('location_name', 'LIKE', '%' . $search . '%')
                        ->orWhere('unit_name', 'LIKE', '%' . $search . '%')
                        ->orWhere('department_name', 'LIKE', '%' . $search . '%')
                        ->orWhere('vendor_name', 'LIKE', '%' . $search . '%')
                        ->orWhere('category_name', 'LIKE', '%' . $search . '%')
                        ->orWhere('vendor_contact_person', 'LIKE', '%' . $search . '%');
                });
            }
            $query->orderBy('vendor_auto_id', 'DESC');
            return $query->get();
            } catch (Exception $e) {
                Log::error('Error in exportdata method: ' . $e->getMessage());
                return collect([]);
            }
        }
        protected static function booted()
        {
            static::addGlobalScope(new TrashScope(WAS_VEN_MAIN_FLOW));
            static::created(function ($model) {
                $uniqueId = 'WAS-VEN' . str_pad($model->vendor_auto_id, 5, '0', STR_PAD_LEFT);
                $model->update(['vendor_un_id' => $uniqueId]);
            });
        }
}

