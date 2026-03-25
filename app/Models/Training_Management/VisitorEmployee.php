<?php

namespace App\Models\Training_Management;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;



use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class VisitorEmployee extends Model
{
    use  HasFactory;
    protected $table = TRNG_VST_EMP;
    protected $primaryKey = 'id';
    protected $fillable = [
        'fk_visitor_id',
        'name',
        'signature_uploaded',
        'extra_ppe',
        'is_allowed',
        'remarks',
        'status',
        'score',
        'questions',
        'main_status',
        'created_by',
        'updated_by',
        'trash',
    ];
    protected $attributes = [
        'status' => '1',
        'trash' => 'NO',
    ];

    public function deleterecord($id)
    {
        $update_data = array(
            'status' => '0',
            'trash' => 'YES',
        );
        return $this->where('fk_visitor_id', $id)->update($update_data);
    }

    public function list($id)
    {
        $request = request();
        $user = Auth::user();
        $user_type = $user->role;
        $user_clid = $user->company_id;
        $user_unit = $user->unit_id;

        $search = '';
        $userid = $user->id;
        $trPermission = PERMIS;

        $query = $this->from(TRNG_VST_EMP)->select(
            TRNG_VST_EMP . '.*',
            DB::raw("CASE WHEN main_flow.vst_status = '0' THEN NULL ELSE main_flow.vst_uni_id END AS vst_uni_id"),
            DB::raw("CASE WHEN " . "extra_ppe_mas.ppe_status = '0' THEN NULL ELSE "  . "extra_ppe_mas.ppe END AS ppe")

        );

        $query->leftJoin(
            TRNG_VISITOR_FLOW_SEE . ' as main_flow',
            TRNG_VST_EMP . '.fk_visitor_id',
            '=',
            'main_flow.vst_auto_id'
        );
        $query->leftJoin(
            TRNG_PPE_MAS . ' as extra_ppe_mas',
            'extra_ppe_mas.id',
            '=',
            TRNG_VST_EMP . '.extra_ppe'
        );
        $query->where(
            TRNG_VST_EMP . '.fk_visitor_id',
            $id
        );
        if (in_array($user_type, $trPermission['view_supadmin'])) {

            $query->where('vst_status', 1);
        } elseif (in_array($user_type, $trPermission['view_ad'])) {

            $query->where('vst_status', 1)
                ->where('vst_unit_id', $user_unit);
        } else {
            $query->where('vst_status', 1)
                ->where('vst_reporter_id', $userid);
        }


        if (
            $request->has('search') &&
            isset($request->search['value']) &&
            $request->search['value'] !== ''
        ) {
            $search = $request->search['value'];


            if ($request->search['value'] != null || $request->search['value'] != '') {

                $search = strtolower($request->search['value']);

                $query->where(function ($query) use ($search) {

                    $query->orWhere('main_flow.vst_uni_id', 'LIKE', "%{$search}%")
                        ->orWhere(TRNG_VST_EMP . '.name', 'LIKE', "%{$search}%")
                        ->orWhere('extra_ppe_mas.ppe', 'LIKE', "%{$search}%")
                        ->orWhere(TRNG_VST_EMP . '.remarks', 'LIKE', "%{$search}%");

                    if ($search == 'allowed') {
                        $query->orWhere(TRNG_VST_EMP . '.is_allowed', 1);
                    }

                    if ($search == 'not allowed') {
                        $query->orWhere(TRNG_VST_EMP . '.is_allowed', 0);
                    }
                });
            }
        }
        $totalQuery = clone $query;
        $org_total_counts = $totalQuery->count();
        $query->orderBy(TRNG_VST_EMP . '.id', 'DESC');
        if (
            $request->filled('length') &&
            (int) $request->length > 0
        ) {
            $query->limit((int) $request->length)
                ->offset((int) ($request->start ?? 0));
        }
        $data = $query->get();
        foreach ($data as $row) {
            $row->status_text = getObsStatus($row->obs_app_status);
        }
        return [
            'data' => $data,
            'total_records' => $org_total_counts,
            'filter_records' => $org_total_counts,
        ];
    }


    public function exportdata()
    {

        $request = request();
        $user = Auth::user();
        $user_type = $user->role;
        $user_clid = $user->company_id;
        $user_unit = $user->unit_id;
        $search = '';
        $userid = $user->id;
        $trPermission = PERMIS;
        $id = decryptId($request->visitor_id);

        $query = $this->from(TRNG_VST_EMP)->select(
            TRNG_VST_EMP . '.*',
            DB::raw("CASE WHEN main_flow.vst_status = '0' THEN NULL ELSE main_flow.vst_uni_id END AS vst_uni_id"),
            DB::raw("CASE WHEN " . "extra_ppe_mas.ppe_status = '0' THEN NULL ELSE "  . "extra_ppe_mas.ppe END AS ppe")

        );

        $query->leftJoin(
            TRNG_VISITOR_FLOW_SEE . ' as main_flow',
            TRNG_VST_EMP . '.fk_visitor_id',
            '=',
            'main_flow.vst_auto_id'
        );
        $query->leftJoin(
            TRNG_PPE_MAS . ' as extra_ppe_mas',
            'extra_ppe_mas.id',
            '=',
            TRNG_VST_EMP . '.extra_ppe'
        );
        $query->where(
            TRNG_VST_EMP . '.fk_visitor_id',
            $id
        );
        if (in_array($user_type, $trPermission['view_supadmin'])) {

            $query->where('vst_status', 1);
        } elseif (in_array($user_type, $trPermission['view_ad'])) {

            $query->where('vst_status', 1)
                ->where('vst_unit_id', $user_unit);
        } else {
            $query->where('vst_status', 1)
                ->where('vst_reporter_id', $userid);
        }




        $search = $request->input('search');
        if (!empty($search)) {

            $search = strtolower($search);

            $query->where(function ($query) use ($search) {

                $query->orWhere('main_flow.vst_uni_id', 'LIKE', "%{$search}%")
                    ->orWhere(TRNG_VST_EMP . '.name', 'LIKE', "%{$search}%")
                    ->orWhere('extra_ppe_mas.ppe', 'LIKE', "%{$search}%")
                    ->orWhere(TRNG_VST_EMP . '.remarks', 'LIKE', "%{$search}%");

                if ($search == 'allowed') {
                    $query->orWhere(TRNG_VST_EMP . '.is_allowed', 1);
                }

                if ($search == 'not allowed') {
                    $query->orWhere(TRNG_VST_EMP . '.is_allowed', 0);
                }
            });
        }




        $query->orderBy(TRNG_VST_EMP . '.fk_visitor_id', 'DESC');
        $data = $query->get();
        return $data;
    }
    public function assignee_exportdata()
    {


        $request = request();
        $user = Auth::user();
        $user_type = $user->role;
        $user_clid = $user->company_id;
        $user_unit = $user->unit_id;
        $search = '';
        $userid = $user->id;
        $trPermission = PERMIS;
        $id = decryptId($request->visitor_id);

        $query = $this->from(TRNG_VST_EMP)->select(
            TRNG_VST_EMP . '.*',
            DB::raw("CASE WHEN main_flow.vst_status = '0' THEN NULL ELSE main_flow.vst_uni_id END AS vst_uni_id"),
            DB::raw("CASE WHEN " . "extra_ppe_mas.ppe_status = '0' THEN NULL ELSE "  . "extra_ppe_mas.ppe END AS ppe")

        );

        $query->leftJoin(
            TRNG_VISITOR_FLOW_SEE . ' as main_flow',
            TRNG_VST_EMP . '.fk_visitor_id',
            '=',
            'main_flow.vst_auto_id'
        );
        $query->leftJoin(
            TRNG_PPE_MAS . ' as extra_ppe_mas',
            'extra_ppe_mas.id',
            '=',
            TRNG_VST_EMP . '.extra_ppe'
        );

        if (in_array($user_type, $trPermission['view_supadmin'])) {

            $query->where('vst_status', 1);
        } elseif (in_array($user_type, $trPermission['view_ad'])) {

            $query->where('vst_status', 1)
                ->where('vst_unit_id', $user_unit);
        } else {
            $query->where('vst_status', 1)
                ->where('vst_reporter_id', $userid);
        }
        if ($request->has('cont_company') && $request->cont_company) {
            $query->where('main_flow.vst_comp_id', decryptId($request->cont_company));
        }

        if ($request->has('cont_location') && $request->cont_location) {
            $query->where('main_flow.vst_area_id', decryptId($request->cont_location));
        }
        if ($request->has('cont_unit') && $request->cont_unit) {
            $query->where('main_flow.vst_unit_id', decryptId($request->cont_unit));
        }
        if ($request->has('cont_dept') && $request->cont_dept) {
            $query->where('main_flow.vst_dept_id', decryptId($request->cont_dept));
        }

        if ($request->has('draft') && $request->draft) {
            $query = $query->where('main_flow.vst_app_status', 1);
        }


        // Date filters
        if ($request->has('start_date') && !empty($request->start_date)) {
            $startDate = Carbon::parse($request->start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where('main_flow.created_at', '>=', $startDate);
        }

        if ($request->has('end_date') && !empty($request->end_date)) {
            $endDate = Carbon::parse($request->end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where('main_flow.created_at', '<=', $endDate);
        }


        $search = $request->input('search');

        if (!empty($search)) {

            $search = strtolower($search);

            $query->where(function ($query) use ($search) {

                $query->orWhere('main_flow.vst_uni_id', 'LIKE', "%{$search}%")
                    ->orWhere(TRNG_VST_EMP . '.name', 'LIKE', "%{$search}%")
                    ->orWhere('extra_ppe_mas.ppe', 'LIKE', "%{$search}%")
                    ->orWhere(TRNG_VST_EMP . '.remarks', 'LIKE', "%{$search}%");

                if ($search == 'allowed') {
                    $query->orWhere(TRNG_VST_EMP . '.is_allowed', 1);
                }

                if ($search == 'not allowed') {
                    $query->orWhere(TRNG_VST_EMP . '.is_allowed', 0);
                }
            });
        }
        if ($request->has('dashboard_comp') && $request->dashboard_comp) {
            $query->where('main_flow.vst_comp_id', decryptId($request->dashboard_comp));
        }
        if ($request->has('dashboard_loc') && $request->dashboard_loc) {
            $query->where('main_flow.vst_area_id', decryptId($request->dashboard_loc));
        }
        if ($request->has('dashboard_unit') && $request->dashboard_unit) {
            $query->where('main_flow.vst_unit_id', decryptId($request->dashboard_unit));
        }
        if ($request->has('dashboard_dept') && $request->dashboard_dept) {
            $query->where('main_flow.vst_dept_id', decryptId($request->dashboard_dept));
        }

        if ($request->filled('dashboard_start_date')) {

            $startDate = Carbon::createFromFormat('d-m-Y', $request->dashboard_start_date)
                ->startOfDay();

            $query->where('main_flow.created_at', '>=', $startDate);
        }
        if ($request->filled('dashboard_end_date')) {

            $endDate = Carbon::createFromFormat('d-m-Y', $request->dashboard_end_date)
                ->endOfDay();

            $query->where('main_flow.created_at', '<=', $endDate);
        }





        $query->orderBy(TRNG_VST_EMP . '.fk_visitor_id', 'DESC');
        $data = $query->get();
        return $data;
    }

    public function store($visitorId)
    {
        $request = request();

        $visitorNames = $request->input('vst_name', []);
        $PPEs         = $request->input('ppe', []);
        $is_allowed   = $request->input('is_allowed', []);
        $remarks      = $request->input('remarks', []);
        $signatures   = $request->file('signatureUploaded', []);

        $createdRows = [];

        foreach ($visitorNames as $index => $name) {

            $data = [
                'fk_visitor_id' => $visitorId,
                'name'          => $name,
                'extra_ppe'     => isset($PPEs[$index]) ? implode(',', $PPEs[$index]) : null,
                'is_allowed'    => $is_allowed[$index] ?? null,
                'remarks'       => (($is_allowed[$index] ?? null) == '2') ? ($remarks[$index] ?? null) : null,
                'main_status'   => 2,
                'created_by'    => Auth::id(),
                'updated_by'    => Auth::id(),
            ];

            if (isset($signatures[$index]) && $signatures[$index]->isValid()) {

                $file = $signatures[$index];
                $fileName = Str::uuid() . '.' . $file->getClientOriginalExtension();

                $path = $file->storeAs(
                    'visitor/signatures',
                    $fileName,
                    'public'
                );

                $data['signature_uploaded'] = $path;
            }

            $createdRows[] = $this->create($data);
        }

        return $createdRows;
    }

    public function updateDetails($visitorId)
    {
        $request = request();

        $visitorNames = $request->input('vst_name', []);
        $PPEs         = $request->input('ppe', []);
        $is_allowed   = $request->input('is_allowed', []);
        $remarks      = $request->input('remarks', []);
        $signatures   = $request->file('signatureUploaded', []);
        $detailIds    = $request->input('visitor_detail_id', []);

        if ($request->has('deletedId')) {
            $this->whereIn('id', $request->deletedId)
                ->update([
                    'status'     => 0,
                    'trash' => "YES",
                    'updated_by' => Auth::id()
                ]);
        }


        foreach ($visitorNames as $index => $name) {

            $data = [
                'fk_visitor_id' => $visitorId,
                'name'          => $name,
                'extra_ppe'     => isset($PPEs[$index]) ? implode(',', $PPEs[$index]) : null,
                'is_allowed'    => $is_allowed[$index] ?? null,
                'remarks'       => (($is_allowed[$index] ?? null) == 2) ? ($remarks[$index] ?? null) : null,
                'updated_by'    => Auth::id(),
            ];


            if (isset($detailIds[$index])) {
                $visitorDetail = $this->find($detailIds[$index]);

                if (isset($signatures[$index]) && $signatures[$index]->isValid()) {

                    if (
                        $visitorDetail->signature_uploaded &&
                        Storage::disk('public')->exists($visitorDetail->signature_uploaded)
                    ) {
                        Storage::disk('public')->delete($visitorDetail->signature_uploaded);
                    }

                    $file = $signatures[$index];
                    $fileName = Str::uuid() . '.' . $file->getClientOriginalExtension();

                    $path = $file->storeAs(
                        'visitor/signatures',
                        $fileName,
                        'public'
                    );

                    $data['signature_uploaded'] = $path;
                }

                $visitorDetail->update($data);
            } else {
                if (isset($signatures[$index]) && $signatures[$index]->isValid()) {
                    $file = $signatures[$index];
                    $fileName = Str::uuid() . '.' . $file->getClientOriginalExtension();

                    $path = $file->storeAs(
                        'visitor/signatures',
                        $fileName,
                        'public'
                    );

                    $data['signature_uploaded'] = $path;
                }

                $data['created_by'] = Auth::id();
                $data['main_status'] = 2;

                $this->create($data);
            }
        }
    }

    public function assignee_list()
    {
        $request = request();
        $user = Auth::user();
        $user_type = $user->role;
        $user_clid = $user->company_id;
        $user_unit = $user->unit_id;
        $search = '';
        $userid = $user->id;
        $trPermission = PERMIS;

        $query = $this->from(TRNG_VST_EMP)->select(
            TRNG_VST_EMP . '.*',
            DB::raw("CASE WHEN main_flow.vst_status = '0' THEN NULL ELSE main_flow.vst_uni_id END AS vst_uni_id"),
            DB::raw("CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
            DB::raw("CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END AS location_name"),
            DB::raw("CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END AS unit_name"),
            DB::raw("CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END AS department_name"),
            DB::raw("CASE WHEN " . "extra_ppe_mas.ppe_status = '0' THEN NULL ELSE "  . "extra_ppe_mas.ppe END AS ppe")
        );



        $query->leftJoin(
            TRNG_VISITOR_FLOW_SEE . ' as main_flow',
            TRNG_VST_EMP . '.fk_visitor_id',
            '=',
            'main_flow.vst_auto_id'
        );

        $query->leftJoin(
            TRNG_PPE_MAS . ' as extra_ppe_mas',
            'extra_ppe_mas.id',
            '=',
            TRNG_VST_EMP . '.extra_ppe'
        );
        $query->leftJoin(COMP, 'main_flow.vst_comp_id', '=', COMP . '.id');
        $query->leftJoin(LOC, 'main_flow.vst_area_id', '=', LOC . '.id');
        $query->leftJoin(DEPT, 'main_flow.vst_dept_id', '=', DEPT . '.id');
        $query->leftJoin(UNT, 'main_flow.vst_unit_id', '=', UNT . '.id');

        // Permission-based filters


        if (in_array($user_type, $trPermission['view_supadmin'])) {

            $query->where('vst_status', 1);
        } elseif (in_array($user_type, $trPermission['view_ad'])) {

            $query->where('vst_status', 1)
                ->where('vst_unit_id', $user_unit);
        } else {
            $query->where('vst_status', 1)
                ->where('vst_reporter_id', $userid);
        }

        if ($request->has('cont_company') && $request->cont_company) {
            $query->where('main_flow.vst_comp_id', decryptId($request->cont_company));
        }

        if ($request->has('cont_location') && $request->cont_location) {
            $query->where('main_flow.vst_area_id', decryptId($request->cont_location));
        }
        if ($request->has('cont_unit') && $request->cont_unit) {
            $query->where('main_flow.vst_unit_id', decryptId($request->cont_unit));
        }
        if ($request->has('cont_dept') && $request->cont_dept) {
            $query->where('main_flow.vst_dept_id', decryptId($request->cont_dept));
        }
        if ($request->has('draft') && $request->draft) {
            $query = $query->where('main_flow.vst_app_status', 1);
        }



        // Date filters
        if ($request->has('start_date') && !empty($request->start_date)) {
            $startDate = Carbon::parse($request->start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where('main_flow.created_at', '>=', $startDate);
        }

        if ($request->has('end_date') && !empty($request->end_date)) {
            $endDate = Carbon::parse($request->end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where('main_flow.created_at', '<=', $endDate);
        }

        if ($request->search['value'] != null || $request->search['value'] != '') {

            $search = strtolower($request->search['value']);

            $query->where(function ($query) use ($search) {

                $query->orWhere('main_flow.vst_uni_id', 'LIKE', "%{$search}%")
                    ->orWhere(TRNG_VST_EMP . '.name', 'LIKE', "%{$search}%")
                    ->orWhere('extra_ppe_mas.ppe', 'LIKE', "%{$search}%")
                    ->orWhere(TRNG_VST_EMP . '.remarks', 'LIKE', "%{$search}%");

                if ($search == 'allowed') {
                    $query->orWhere(TRNG_VST_EMP . '.is_allowed', 1);
                }

                if ($search == 'not allowed') {
                    $query->orWhere(TRNG_VST_EMP . '.is_allowed', 0);
                }
            });
        }

        if ($request->has('dashboard_comp') && $request->dashboard_comp) {
            $query->where('main_flow.vst_comp_id', decryptId($request->dashboard_comp));
        }
        if ($request->has('dashboard_loc') && $request->dashboard_loc) {
            $query->where('main_flow.vst_area_id', decryptId($request->dashboard_loc));
        }
        if ($request->has('dashboard_unit') && $request->dashboard_unit) {
            $query->where('main_flow.vst_unit_id', decryptId($request->dashboard_unit));
        }
        if ($request->has('dashboard_dept') && $request->dashboard_dept) {
            $query->where('main_flow.vst_dept_id', decryptId($request->dashboard_dept));
        }
        if ($request->filled('dashboard_start_date')) {

            $startDate = Carbon::createFromFormat('d-m-Y', $request->dashboard_start_date)
                ->startOfDay();

            $query->where('main_flow.created_at', '>=', $startDate);
        }
        if ($request->filled('dashboard_end_date')) {

            $endDate = Carbon::createFromFormat('d-m-Y', $request->dashboard_end_date)
                ->endOfDay();

            $query->where('main_flow.created_at', '<=', $endDate);
        }




        $totalQuery = clone $query;
        $org_total_counts = $totalQuery->count();
        $query->orderBy(TRNG_VST_EMP . '.id', 'DESC');
        if ($request->length != -1) {
            $query->offset($request->start)->limit($request->length);
        }

        $data = $query->get();
        foreach ($data as $row) {
            $row->status_text = getObsStatus($row->obs_app_status);
        }
        return [
            'data' => $data,
            'total_records' => $org_total_counts,
            'filter_records' => $org_total_counts,
        ];
    }

    public static function getVstAssigneeCount($company_id = null, $location_id = null, $unit_id = null, $department_id = null, $start_date = null, $end_date = null)
    {
        $query = self::query()
            ->leftJoin(
                TRNG_VISITOR_FLOW_SEE,
                TRNG_VST_EMP . '.fk_visitor_id',
                '=',
                TRNG_VISITOR_FLOW_SEE . '.vst_auto_id'
            );

        if ($company_id) {
            $query->where(TRNG_VISITOR_FLOW_SEE . '.vst_comp_id', decryptId($company_id));
        }

        if ($location_id) {
            $query->where(TRNG_VISITOR_FLOW_SEE . '.vst_area_id', decryptId($location_id));
        }

        if ($unit_id) {
            $query->where(TRNG_VISITOR_FLOW_SEE . '.vst_unit_id', decryptId($unit_id));
        }

        if ($department_id) {
            $query->where(TRNG_VISITOR_FLOW_SEE . '.vst_dept_id', decryptId($department_id));
        }
        if (!empty($start_date)) {
            $startDate = Carbon::parse($start_date)
                ->startOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(TRNG_VISITOR_FLOW_SEE . '.created_at', '>=', $startDate);
        }

        if (!empty($end_date)) {
            $endDate = Carbon::parse($end_date)
                ->endOfDay()
                ->format('Y-m-d H:i:s');

            $query->where(TRNG_VISITOR_FLOW_SEE . '.created_at', '<=', $endDate);
        }
        $query->where(TRNG_VISITOR_FLOW_SEE . '.vst_app_status', '!=', 0);


        $baseQuery = (clone $query)
            ->where(TRNG_VISITOR_FLOW_SEE . '.vst_status', 1);

        $total = (clone $baseQuery)
            ->distinct(TRNG_VST_EMP . '.id')
            ->count(TRNG_VST_EMP . '.id');

        $activecount = (clone $baseQuery)
            ->where(TRNG_VST_EMP . '.status', 1)
            ->distinct(TRNG_VST_EMP . '.id')
            ->count(TRNG_VST_EMP . '.id');

        $percentage = $total > 0
            ? round(($activecount / $total) * 100, 2)
            : 0;

        return [
            'visitor_assignee_total' => $total,
            'visitor_assignee_percentage' => $percentage,
        ];
    }
    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(TRNG_VST_EMP));
    }
}
