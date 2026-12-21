<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Mail\ToolEmail;
use App\Mail\TrainingEmail;
use App\Models\Admin\EmployeeManagement\Employee;
use App\Models\Admin\Master\Company;
use App\Models\Admin\Master\Department;
use App\Models\Admin\Master\Designation;
use App\Models\Admin\Master\Location;
use App\Models\Admin\Master\Unit;
use App\Models\Training_Management\HSEEmployee;
use App\Models\Training_Management\HSEInduction;
use App\Models\Training_Management\Master\InductionDesignation;
use App\Models\Training_Management\Master\InductionEmployee;
use App\Models\Training_Management\Master\PPE;
use App\Models\Training_Management\OtherEmployee;
use App\Models\Training_Management\ToolBox;
use App\Models\Training_Management\ToolEmployee;
use App\Models\Training_Management\Visitor;
use App\Models\Training_Management\VisitorEmployee;
use App\Models\Training_Management\Training;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class TrainingApiController extends Controller
{
    private $company;
    private $unit;
    private $Designation;
    private $location;
    private $department;
    private $training;
    private $hse_induction;
    private $hse_employee;
    private $toolbox;
    private $tool_employee;
    private $visitor;
    private $visitor_details;
    private $trng_employee;
    private $employee;
    private $emp_designation;
    private $induction_employee;
    private $ppe;

    public function __construct()
    {
        $this->company = new Company();
        $this->unit = new Unit();
        $this->Designation = new Designation();
        $this->employee = new Employee();
        $this->location = new Location();
        $this->department = new Department();
        $this->training = new Training();
        $this->hse_induction = new HSEInduction();
        $this->hse_employee = new HSEEmployee();
        $this->toolbox = new ToolBox();
        $this->tool_employee = new ToolEmployee();
        $this->visitor = new Visitor();
        $this->visitor_details = new VisitorEmployee();
        $this->trng_employee = new OtherEmployee();
        $this->emp_designation = new InductionDesignation();
        $this->induction_employee = new InductionEmployee();
        $this->ppe = new PPE();
    }

    private function resolveId($value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }
        $str = trim((string) $value);
        if (is_numeric($str)) {
            return $str;
        }
        $decoded = decryptId($str);
        return ($decoded !== false && $decoded !== null && $decoded !== '') ? (string) $decoded : $str;
    }

    private function resolveIdList($value): array
    {
        if ($value === null || $value === '') {
            return [];
        }
        $items = is_array($value) ? $value : explode(',', (string) $value);
        $ids = [];
        foreach ($items as $item) {
            $resolved = $this->resolveId($item);
            if ($resolved !== null && $resolved !== '') {
                $ids[] = $resolved;
            }
        }
        return array_values(array_unique($ids));
    }

    private function parseDate($value): ?string
    {
        if ($value === null || trim((string) $value) === '') {
            return null;
        }
        $raw = trim((string) $value);
        try {
            if (preg_match('/^\d{2}-\d{2}-\d{4}$/', $raw)) {
                return Carbon::createFromFormat('d-m-Y', $raw)->format('Y-m-d');
            }
            return Carbon::parse($raw)->format('Y-m-d');
        } catch (Exception $e) {
            return date('Y-m-d', strtotime($raw));
        }
    }

    private function generateUniqueCode($model, string $primaryKey, string $codeSuffix, $unitId, bool $unitFirst = false): string
    {
        $unitName = $unitId ? (string) getUnitname((int) $unitId) : '';
        $unitCode = strtoupper(substr(preg_replace('/\s+/', '', $unitName), 0, 3));
        if ($unitCode === '') {
            $unitCode = 'UNI';
        }
        $lastId = $model->max($primaryKey);
        $newId = $lastId ? ((int) $lastId + 1) : 1;
        $formatted = str_pad((string) $newId, 4, '0', STR_PAD_LEFT);

        if ($unitFirst) {
            return $unitCode . ' - ' . $codeSuffix . $formatted;
        }
        return 'HSE-' . $unitCode . '-' . $codeSuffix . $formatted;
    }

    private function computeStatus($appStatus, ?string $startDate, ?string $endDate, $attendanceMethod = null, bool $withOverdue = false, string $configKey = 'trng_status_label'): array
    {
        $labels = config($configKey, config('trng_status_label', []));
        $currentDate = now()->toDateString();
        $stat = (int) ($appStatus ?? 1);
        $isEdit = 1;
        $code = 2;

        if ($stat === 0) {
            $code = 0;
        } elseif ($startDate && $startDate > $currentDate) {
            $code = 1;
        } elseif ($startDate && $endDate && $currentDate >= $startDate && $currentDate <= $endDate) {
            $code = 4;
        } elseif ($withOverdue && $endDate && $currentDate > $endDate && empty($attendanceMethod)) {
            $code = 8;
        } elseif ($endDate && $currentDate > $endDate && (!$withOverdue || !empty($attendanceMethod))) {
            $code = 3;
            $isEdit = 0;
        }

        $labelHtml = $labels[$code] ?? ($labels[2] ?? '');

        return [
            'status_code' => $code,
            'status_label' => $labelHtml,
            'status_text' => trim(strip_tags((string) $labelHtml)),
            'is_edit' => $isEdit,
        ];
    }

    private function applyOrgAndDateFilters($query, string $table, array $cols, $user, Request $request, bool $withOverdue = false): void
    {
        $trPermission = PERMIS;
        $userType = $user->role;

        $query->where($table . '.' . $cols['status'], '1')
            ->where($table . '.trash', 'NO');

        if (in_array($userType, $trPermission['view_supadmin'])) {
            // Super admin sees all active records
        } elseif (in_array($userType, $trPermission['view_ad'])) {
            $query->where($table . '.' . $cols['unit'], $user->unit_id);
        } else {
            $query->where($table . '.' . $cols['reporter'], $user->id);
        }

        $compId = $this->resolveId($request->input($cols['comp']) ?? $request->input('cont_company'));
        $locId = $this->resolveId($request->input($cols['area']) ?? $request->input('cont_location'));
        $unitId = $this->resolveId($request->input($cols['unit']) ?? $request->input('cont_unit'));
        $deptId = $this->resolveId($request->input($cols['dept']) ?? $request->input('cont_dept'));

        if ($compId !== null && $compId !== '') {
            $query->where($table . '.' . $cols['comp'], $compId);
        }
        if ($locId !== null && $locId !== '') {
            $query->where($table . '.' . $cols['area'], $locId);
        }
        if ($unitId !== null && $unitId !== '') {
            $query->where($table . '.' . $cols['unit'], $unitId);
        }
        if ($deptId !== null && $deptId !== '') {
            $query->where($table . '.' . $cols['dept'], $deptId);
        }

        if ($request->filled('start_date')) {
            $query->where($table . '.created_at', '>=', Carbon::parse($request->start_date)->startOfDay()->format('Y-m-d H:i:s'));
        }
        if ($request->filled('end_date')) {
            $query->where($table . '.created_at', '<=', Carbon::parse($request->end_date)->endOfDay()->format('Y-m-d H:i:s'));
        }

        $statusFilter = $request->input($cols['app_status']);
        if ($statusFilter !== null && $statusFilter !== '') {
            $currentDate = date('Y-m-d');
            if ((int) $statusFilter === 0) {
                $query->where($table . '.' . $cols['app_status'], 0);
            } elseif ((int) $statusFilter === 1) {
                $query->where($table . '.' . $cols['app_status'], 1)
                    ->whereDate($table . '.' . $cols['start_date'], '>', $currentDate);
            } elseif ((int) $statusFilter === 4) {
                $query->where($table . '.' . $cols['app_status'], 1)
                    ->whereDate($table . '.' . $cols['start_date'], '<=', $currentDate)
                    ->whereDate($table . '.' . $cols['end_date'], '>=', $currentDate);
            } elseif ($withOverdue && (int) $statusFilter === 8) {
                $query->where($table . '.' . $cols['app_status'], 1)
                    ->whereDate($table . '.' . $cols['end_date'], '<', $currentDate)
                    ->where(function ($q) use ($table) {
                        $q->whereNull($table . '.img_attendance_submit_method')
                            ->orWhere($table . '.img_attendance_submit_method', '');
                    });
            } elseif ((int) $statusFilter === 3) {
                $query->where($table . '.' . $cols['app_status'], 1)
                    ->whereDate($table . '.' . $cols['end_date'], '<', $currentDate);
                if ($withOverdue) {
                    $query->whereNotNull($table . '.img_attendance_submit_method')
                        ->where($table . '.img_attendance_submit_method', '!=', '');
                }
            }
        }
    }

    private function baseJoinedQuery($model, string $table, array $cols)
    {
        return $model->select(
            $table . '.*',
            DB::raw("CASE WHEN " . COMP . ".status = '0' THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
            DB::raw("CASE WHEN " . LOC . ".status = '0' THEN NULL ELSE " . LOC . ".location_name END AS location_name"),
            DB::raw("CASE WHEN " . UNT . ".status = '0' THEN NULL ELSE " . UNT . ".unit_name END AS unit_name"),
            DB::raw("CASE WHEN " . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . ".department_name END AS department_name")
        )
            ->leftJoin(COMP, $table . '.' . $cols['comp'], '=', COMP . '.id')
            ->leftJoin(LOC, $table . '.' . $cols['area'], '=', LOC . '.id')
            ->leftJoin(DEPT, $table . '.' . $cols['dept'], '=', DEPT . '.id')
            ->leftJoin(UNT, $table . '.' . $cols['unit'], '=', UNT . '.id');
    }

    /**
     * Send queued email + mobile push notifications only (no web notificationSave).
     */
    private function notifyMobileAndEmail(array $userIds, array $mobileData, $mailable = null): void
    {
        $cleanIds = array_values(array_unique(array_filter(array_map('strval', $userIds), fn($v) => trim($v) !== '')));
        if (empty($cleanIds)) {
            return;
        }

        if ($mailable !== null) {
            $emails = array_values(array_unique(array_filter((array) getUseremail($cleanIds))));
            if (!empty($emails)) {
                Mail::to($emails)->queue($mailable);
            }
        }

        foreach ($cleanIds as $uid) {
            mobilePushNotification($uid, $mobileData);
        }
    }

    private function trainingCols(): array
    {
        return [
            'comp' => 'tr_comp_id',
            'area' => 'tr_area_id',
            'unit' => 'tr_unit_id',
            'dept' => 'tr_dept_id',
            'reporter' => 'tr_reporter_id',
            'status' => 'tr_status',
            'app_status' => 'tr_app_status',
            'start_date' => 'tr_start_date',
            'end_date' => 'tr_end_date',
        ];
    }

    private function visitorCols(): array
    {
        return [
            'comp' => 'vst_comp_id',
            'area' => 'vst_area_id',
            'unit' => 'vst_unit_id',
            'dept' => 'vst_dept_id',
            'reporter' => 'vst_reporter_id',
            'status' => 'vst_status',
            'app_status' => 'vst_app_status',
            'start_date' => 'vst_start_date',
            'end_date' => 'vst_end_date',
        ];
    }

    private function syncTrainingEmployees(int $trainingId, int $userId, array $empIds, Request $request, bool $isUpdate = false): void
    {
        $now = now();
        if ($isUpdate) {
            $existingEmpIds = $this->trng_employee->where('fk_tr_main_auto_id', $trainingId)
                ->where('employee_type', 1)
                ->where('tr_ev_status', 1)
                ->pluck('fk_tr_emp_id')
                ->map(fn($v) => (string) $v)
                ->toArray();

            foreach ($empIds as $empId) {
                $exists = $this->trng_employee->where('fk_tr_main_auto_id', $trainingId)
                    ->where('employee_type', 1)
                    ->where('fk_tr_emp_id', $empId)
                    ->first();
                if ($exists) {
                    $exists->update([
                        'tr_ev_status' => 1,
                        'trash' => 'NO',
                        'updated_by' => $userId,
                        'updated_at' => $now,
                    ]);
                } else {
                    $this->trng_employee->create([
                        'fk_tr_main_auto_id' => $trainingId,
                        'employee_type' => 1,
                        'fk_tr_emp_id' => $empId,
                        'tr_ev_status' => 1,
                        'created_by' => $userId,
                        'updated_by' => $userId,
                    ]);
                }
            }

            $removed = array_diff($existingEmpIds, $empIds);
            if (!empty($removed)) {
                $this->trng_employee->where('fk_tr_main_auto_id', $trainingId)
                    ->where('employee_type', 1)
                    ->whereIn('fk_tr_emp_id', $removed)
                    ->update([
                        'tr_ev_status' => 0,
                        'trash' => 'YES',
                        'updated_by' => $userId,
                        'updated_at' => $now,
                    ]);
            }

            $deletedOtherIds = array_values(array_filter(array_map('trim', (array) $request->input('deleted_other_emp_ids', []))));
            if (!empty($deletedOtherIds)) {
                $this->trng_employee->where('fk_tr_main_auto_id', $trainingId)
                    ->where('employee_type', 2)
                    ->whereIn('tr_ev_auto_id', $deletedOtherIds)
                    ->update([
                        'tr_ev_status' => 0,
                        'trash' => 'YES',
                        'updated_by' => $userId,
                        'updated_at' => $now,
                    ]);
            }
        } else {
            foreach ($empIds as $empId) {
                $this->trng_employee->create([
                    'fk_tr_main_auto_id' => $trainingId,
                    'employee_type' => 1,
                    'fk_tr_emp_id' => $empId,
                    'tr_ev_status' => 1,
                    'created_by' => $userId,
                    'updated_by' => $userId,
                ]);
            }
        }

        // External attendees: accept either structured `other_employees` or parallel Web arrays
        $otherRows = [];
        if (is_array($request->other_employees)) {
            foreach ($request->other_employees as $row) {
                $name = trim((string) ($row['other_employee_name'] ?? $row['vst_name'] ?? $row['name'] ?? ''));
                if ($name === '') {
                    continue;
                }
                $otherRows[] = [
                    'edit_id' => $row['tr_ev_auto_id'] ?? $row['edit_other_emp_id'] ?? null,
                    'name' => $name,
                    'phone' => $row['other_phone_number'] ?? $row['phone_number'] ?? null,
                    'remarks' => $row['other_remarks'] ?? $row['remarks'] ?? null,
                ];
            }
        } else {
            $names = (array) $request->vst_name;
            $phones = (array) $request->phone_number;
            $remarks = (array) $request->remarks;
            $editIds = (array) $request->edit_other_emp_id;
            foreach ($names as $i => $name) {
                $clean = trim((string) $name);
                if ($clean === '') {
                    continue;
                }
                $otherRows[] = [
                    'edit_id' => $editIds[$i] ?? null,
                    'name' => $clean,
                    'phone' => $phones[$i] ?? null,
                    'remarks' => $remarks[$i] ?? null,
                ];
            }
        }

        foreach ($otherRows as $row) {
            if ($isUpdate && !empty($row['edit_id'])) {
                $this->trng_employee->where('fk_tr_main_auto_id', $trainingId)
                    ->where('employee_type', 2)
                    ->where('tr_ev_auto_id', $row['edit_id'])
                    ->update([
                        'other_employee_name' => $row['name'],
                        'other_phone_number' => $row['phone'],
                        'other_remarks' => $row['remarks'],
                        'tr_ev_status' => 1,
                        'trash' => 'NO',
                        'updated_by' => $userId,
                        'updated_at' => $now,
                    ]);
            } else {
                $this->trng_employee->create([
                    'fk_tr_main_auto_id' => $trainingId,
                    'employee_type' => 2,
                    'other_employee_name' => $row['name'],
                    'other_phone_number' => $row['phone'],
                    'other_remarks' => $row['remarks'],
                    'tr_ev_status' => 1,
                    'created_by' => $userId,
                    'updated_by' => $userId,
                ]);
            }
        }
    }

    private function sendTrainingNotifications($training, array $assignedUsers, bool $isUpdate = false): void
    {
        if ((int) $training->tr_app_status === 0 || empty($assignedUsers)) {
            return;
        }
        $details = [
            'tr_uni_id' => $training->tr_uni_id,
            'tr_reporter_id' => $training->tr_reporter_id,
            'tr_reporter_desg_id' => $training->tr_reporter_desg_id,
            'tr_report_datetime' => $training->tr_report_datetime,
            'tr_comp_id' => $training->tr_comp_id,
            'tr_area_id' => $training->tr_area_id,
            'tr_unit_id' => $training->tr_unit_id,
            'tr_dept_id' => $training->tr_dept_id,
            'created_at' => $training->created_at,
            'web_link' => admin_url('trng/training/view/' . encryptId($training->tr_auto_id)),
        ];

        $title = $isUpdate ? __('training.training_updated_notification') : __('training.training_created_notification');
        $mobileData = [
            'title' => $title,
            'message' => getUsername($training->tr_reporter_id) .
                ' has created Training ' . $training->tr_uni_id .
                ' on ' . displaydateformat($training->created_at) .
                ' and Reported Date & Time ' . Displaydatetimeformat($training->tr_report_datetime),
            'module' => 10,
            'tr_auto_id' => $training->tr_auto_id,
        ];

        $this->notifyMobileAndEmail($assignedUsers, $mobileData, new TrainingEmail($details));
    }

    // ==================== TRAINING (CERTIFICATE) ====================

    public function add()
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            return response()->json([
                'status' => true,
                'message' => 'Certificate form data fetched successfully',
                'data' => [
                    'user_id' => $user->id,
                    'username' => getUsername($user->id),
                    'Designation' => getUserdesignation($user->id),
                    'currentDateTime' => Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
                    'companyList' => $this->company->select('id', 'company_name')->where('status', '1')->where('trash', 'NO')->get(),
                    'locationList' => $this->location->select('id', 'location_name')->where('status', '1')->where('trash', 'NO')->get(),
                    'unitList' => $this->unit->select('id', 'unit_name')->where('status', '1')->where('trash', 'NO')->get(),
                    'departmentList' => $this->department->select('id', 'department_name')->where('status', '1')->where('trash', 'NO')->get(),
                    'designationList' => $this->Designation->select('id', 'designation_name')->where('status', '1')->where('trash', 'NO')->get(),
                    'employeeList' => $this->employee->select('user_id', 'emp_name', 'designation', 'unit')->where('status', '1')->where('trash', 'NO')->get(),
                    'status_labels' => config('trng_status_label'),
                ]
            ], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function list(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $cols = $this->trainingCols();
            $query = $this->baseJoinedQuery($this->training, TRNG_FLOW_SEE, $cols);
            $this->applyOrgAndDateFilters($query, TRNG_FLOW_SEE, $cols, $user, $request, true);

            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where(TRNG_FLOW_SEE . '.tr_uni_id', 'LIKE', "%{$search}%")
                        ->orWhere(TRNG_FLOW_SEE . '.tr_title', 'LIKE', "%{$search}%")
                        ->orWhere(COMP . '.company_name', 'LIKE', "%{$search}%")
                        ->orWhere(LOC . '.location_name', 'LIKE', "%{$search}%")
                        ->orWhere(UNT . '.unit_name', 'LIKE', "%{$search}%")
                        ->orWhere(DEPT . '.department_name', 'LIKE', "%{$search}%");
                });
            }

            $total = (clone $query)->count();
            $query->orderBy(TRNG_FLOW_SEE . '.tr_auto_id', 'DESC');
            if ($request->filled('length') && (int) $request->length > 0) {
                $query->offset((int) $request->input('start', 0))->limit((int) $request->length);
            }

            $list = $query->get()->map(function ($row) {
                $status = $this->computeStatus($row->tr_app_status, $row->tr_start_date, $row->tr_end_date, $row->img_attendance_submit_method, true);
                $row->status_code = $status['status_code'];
                $row->status_label = $status['status_label'];
                $row->status_text = $status['status_text'];
                $row->is_edit = $status['is_edit'];
                return $row;
            });

            return response()->json([
                'status' => true,
                'message' => 'Certificate list fetched successfully',
                'count' => $total,
                'data' => $list,
            ], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $appStatus = (int) ($request->input('action_type') ?? $request->input('tr_app_status') ?? 1);
            $merged = array_merge($request->all(), [
                'tr_comp_id' => $this->resolveId($request->input('tr_comp_id') ?? $request->input('cont_company')),
                'tr_area_id' => $this->resolveId($request->input('tr_area_id') ?? $request->input('cont_location')),
                'tr_unit_id' => $this->resolveId($request->input('tr_unit_id') ?? $request->input('cont_unit')),
                'tr_dept_id' => $this->resolveId($request->input('tr_dept_id') ?? $request->input('cont_dept')),
            ]);

            $rules = [
                'tr_comp_id' => 'required',
                'tr_area_id' => 'required',
                'tr_unit_id' => 'required',
                'tr_dept_id' => 'required',
            ];
            if ($appStatus !== 0) {
                $rules['tr_title'] = 'required|string';
                $rules['tr_venue_desc'] = 'required|string';
                $rules['tr_conducted_by'] = 'required|string';
            }

            $validator = Validator::make($merged, $rules);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $empUnitIds = $this->resolveIdList($request->input('tr_emp_unit_id') ?? $request->input('empunit'));
            $empDesigIds = $this->resolveIdList($request->input('tr_emp_desig_id') ?? $request->input('tr_emp_des'));
            $empIds = $this->resolveIdList($request->input('tr_emp_ids'));

            $uniqueId = $this->generateUniqueCode($this->training, 'tr_auto_id', 'TR', $merged['tr_unit_id']);

            $training = $this->training->create([
                'tr_uni_id' => $uniqueId,
                'tr_reporter_id' => $user->id,
                'tr_reporter_type_id' => $user->role,
                'tr_reporter_desg_id' => $user->designation_id,
                'tr_report_datetime' => !empty($request->tr_report_datetime) ? Carbon::parse($request->tr_report_datetime)->format('Y-m-d H:i:s') : Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
                'tr_comp_id' => $merged['tr_comp_id'],
                'tr_area_id' => $merged['tr_area_id'],
                'tr_unit_id' => $merged['tr_unit_id'],
                'tr_dept_id' => $merged['tr_dept_id'],
                'tr_start_date' => $this->parseDate($request->input('tr_start_date') ?? $request->input('start_date')),
                'tr_end_date' => $this->parseDate($request->input('tr_end_date') ?? $request->input('end_date')),
                'tr_start_time' => $request->input('tr_start_time') ?? $request->input('start_time'),
                'tr_end_time' => $request->input('tr_end_time') ?? $request->input('end_time'),
                'tr_conducted_by' => $request->tr_conducted_by,
                'tr_title' => $request->tr_title,
                'tr_venue_desc' => $request->tr_venue_desc,
                'tr_emp_unit_id' => !empty($empUnitIds) ? implode(',', $empUnitIds) : null,
                'tr_emp_desig_id' => !empty($empDesigIds) ? implode(',', $empDesigIds) : null,
                'tr_emp_ids' => !empty($empIds) ? implode(',', $empIds) : null,
                'tr_app_status' => $appStatus,
                'created_by' => $user->id,
                'updated_by' => $user->id,
            ]);

            $this->syncTrainingEmployees((int) $training->tr_auto_id, (int) $user->id, $empIds, $request, false);
            $this->sendTrainingNotifications($training, $empIds, false);

            return response()->json([
                'status' => true,
                'message' => __('common.created_success_msg'),
                'data' => $training,
            ], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function view($tr_auto_id)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $id = $this->resolveId($tr_auto_id);
            $trData = $this->baseJoinedQuery($this->training, TRNG_FLOW_SEE, $this->trainingCols())
                ->where(TRNG_FLOW_SEE . '.tr_auto_id', $id)
                ->where(TRNG_FLOW_SEE . '.tr_status', '1')
                ->where(TRNG_FLOW_SEE . '.trash', 'NO')
                ->first();

            if (!$trData) {
                return response()->json(['status' => false, 'message' => 'Certificate data not found'], 404);
            }

            $status = $this->computeStatus($trData->tr_app_status, $trData->tr_start_date, $trData->tr_end_date, $trData->img_attendance_submit_method, true);
            $trData->status_code = $status['status_code'];
            $trData->status_label = $status['status_label'];
            $trData->status_text = $status['status_text'];
            $trData->is_edit = $status['is_edit'];

            $otherList = $this->trng_employee->where([
                'fk_tr_main_auto_id' => $id,
                'employee_type' => 2,
                'tr_ev_status' => 1,
                'trash' => 'NO',
            ])->get();

            $selectedEmpUnits = $trData->tr_emp_unit_id ? explode(',', $trData->tr_emp_unit_id) : [];
            $selectedEmpDesigs = $trData->tr_emp_desig_id ? explode(',', $trData->tr_emp_desig_id) : [];
            $selectedEmpIds = $trData->tr_emp_ids ? explode(',', $trData->tr_emp_ids) : [];

            $viewUnits = !empty($selectedEmpUnits) ? $this->unit->whereIn('id', $selectedEmpUnits)->pluck('unit_name')->toArray() : [];
            $viewDesignations = !empty($selectedEmpDesigs) ? $this->Designation->whereIn('id', $selectedEmpDesigs)->pluck('designation_name')->toArray() : [];
            $viewEmployees = !empty($selectedEmpIds) ? $this->employee->whereIn('user_id', $selectedEmpIds)->pluck('emp_name')->toArray() : [];

            return response()->json([
                'status' => true,
                'message' => 'Certificate view data fetched successfully',
                'data' => [
                    'user_id' => $user->id,
                    'username' => getUsername($user->id),
                    'Designation' => getUserdesignation($user->id),
                    'currentDateTime' => Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
                    'trData' => $trData,
                    'reporter_name' => getUsername($trData->tr_reporter_id),
                    'reporter_designation' => getUserdesignation($trData->tr_reporter_id),
                    'viewUnits' => $viewUnits,
                    'viewDesignations' => $viewDesignations,
                    'viewEmployees' => $viewEmployees,
                    'otherList' => $otherList,
                ]
            ], 200);
        } catch (Exception $error) {
            return response()->json(['status' => false, 'message' => $error->getMessage(), 'line' => $error->getLine()], 500);
        }
    }

    public function edit($id)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $resolvedId = $this->resolveId($id);
            $trData = $this->training->where('tr_auto_id', $resolvedId)
                ->where('tr_status', '1')
                ->where('trash', 'NO')
                ->first();
            if (!$trData) {
                return response()->json(['status' => false, 'message' => 'Certificate data not found'], 404);
            }

            $otherList = $this->trng_employee->where([
                'fk_tr_main_auto_id' => $resolvedId,
                'employee_type' => 2,
                'tr_ev_status' => 1,
                'trash' => 'NO',
            ])->get();

            $status = $this->computeStatus($trData->tr_app_status, $trData->tr_start_date, $trData->tr_end_date, $trData->img_attendance_submit_method, true);

            return response()->json([
                'status' => true,
                'message' => 'Certificate edit data fetched successfully',
                'data' => [
                    'trData' => $trData,
                    'status_code' => $status['status_code'],
                    'status_text' => $status['status_text'],
                    'is_edit' => $status['is_edit'],
                    'selectedEmpUnits' => $trData->tr_emp_unit_id ? explode(',', $trData->tr_emp_unit_id) : [],
                    'selectedEmpDesigs' => $trData->tr_emp_desig_id ? explode(',', $trData->tr_emp_desig_id) : [],
                    'selectedEmpIds' => $trData->tr_emp_ids ? explode(',', $trData->tr_emp_ids) : [],
                    'otherList' => $otherList,
                    'companyList' => $this->company->select('id', 'company_name')->where('status', '1')->where('trash', 'NO')->get(),
                    'locationList' => $this->location->select('id', 'location_name')->where('status', '1')->where('trash', 'NO')->get(),
                    'unitList' => $this->unit->select('id', 'unit_name')->where('status', '1')->where('trash', 'NO')->get(),
                    'departmentList' => $this->department->select('id', 'department_name')->where('status', '1')->where('trash', 'NO')->get(),
                    'designationList' => $this->Designation->select('id', 'designation_name')->where('status', '1')->where('trash', 'NO')->get(),
                    'employeeList' => $this->employee->select('user_id', 'emp_name', 'designation', 'unit')->where('status', '1')->where('trash', 'NO')->get(),
                ]
            ], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $resolvedId = $this->resolveId($id);
            $training = $this->training->where('tr_auto_id', $resolvedId)
                ->where('tr_status', '1')
                ->where('trash', 'NO')
                ->first();
            if (!$training) {
                return response()->json(['status' => false, 'message' => 'Certificate data not found'], 404);
            }

            $currentStatus = $this->computeStatus($training->tr_app_status, $training->tr_start_date, $training->tr_end_date, $training->img_attendance_submit_method, true);
            if ($currentStatus['is_edit'] === 0) {
                return response()->json(['status' => false, 'message' => 'Completed training cannot be edited'], 422);
            }

            $appStatus = (int) ($request->input('action_type') ?? $request->input('tr_app_status') ?? $training->tr_app_status ?? 1);
            $merged = array_merge($request->all(), [
                'tr_comp_id' => $this->resolveId($request->input('tr_comp_id') ?? $request->input('cont_company') ?? $training->tr_comp_id),
                'tr_area_id' => $this->resolveId($request->input('tr_area_id') ?? $request->input('cont_location') ?? $training->tr_area_id),
                'tr_unit_id' => $this->resolveId($request->input('tr_unit_id') ?? $request->input('cont_unit') ?? $training->tr_unit_id),
                'tr_dept_id' => $this->resolveId($request->input('tr_dept_id') ?? $request->input('cont_dept') ?? $training->tr_dept_id),
                'tr_title' => $request->input('tr_title', $training->tr_title),
                'tr_venue_desc' => $request->input('tr_venue_desc', $training->tr_venue_desc),
                'tr_conducted_by' => $request->input('tr_conducted_by', $training->tr_conducted_by),
            ]);

            $rules = [
                'tr_comp_id' => 'required',
                'tr_area_id' => 'required',
                'tr_unit_id' => 'required',
                'tr_dept_id' => 'required',
            ];
            if ($appStatus !== 0) {
                $rules['tr_title'] = 'required|string';
                $rules['tr_venue_desc'] = 'required|string';
                $rules['tr_conducted_by'] = 'required|string';
            }

            $validator = Validator::make($merged, $rules);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $hasEmpUnits = $request->has('tr_emp_unit_id') || $request->has('empunit');
            $hasEmpDesigs = $request->has('tr_emp_desig_id') || $request->has('tr_emp_des');
            $hasEmpIds = $request->has('tr_emp_ids');

            $empUnitIds = $hasEmpUnits
                ? $this->resolveIdList($request->input('tr_emp_unit_id') ?? $request->input('empunit'))
                : $this->resolveIdList($training->tr_emp_unit_id);
            $empDesigIds = $hasEmpDesigs
                ? $this->resolveIdList($request->input('tr_emp_desig_id') ?? $request->input('tr_emp_des'))
                : $this->resolveIdList($training->tr_emp_desig_id);
            $empIds = $hasEmpIds
                ? $this->resolveIdList($request->input('tr_emp_ids'))
                : $this->resolveIdList($training->tr_emp_ids);

            $startDateInput = $request->input('tr_start_date') ?? $request->input('start_date');
            $endDateInput = $request->input('tr_end_date') ?? $request->input('end_date');

            $training->update([
                'tr_comp_id' => $merged['tr_comp_id'],
                'tr_area_id' => $merged['tr_area_id'],
                'tr_unit_id' => $merged['tr_unit_id'],
                'tr_dept_id' => $merged['tr_dept_id'],
                'tr_start_date' => $startDateInput !== null ? $this->parseDate($startDateInput) : $training->tr_start_date,
                'tr_end_date' => $endDateInput !== null ? $this->parseDate($endDateInput) : $training->tr_end_date,
                'tr_start_time' => $request->input('tr_start_time') ?? $request->input('start_time') ?? $training->tr_start_time,
                'tr_end_time' => $request->input('tr_end_time') ?? $request->input('end_time') ?? $training->tr_end_time,
                'tr_conducted_by' => $merged['tr_conducted_by'],
                'tr_title' => $merged['tr_title'],
                'tr_venue_desc' => $merged['tr_venue_desc'],
                'tr_emp_unit_id' => !empty($empUnitIds) ? implode(',', $empUnitIds) : null,
                'tr_emp_desig_id' => !empty($empDesigIds) ? implode(',', $empDesigIds) : null,
                'tr_emp_ids' => !empty($empIds) ? implode(',', $empIds) : null,
                'tr_app_status' => $appStatus,
                'updated_by' => $user->id,
            ]);

            $this->syncTrainingEmployees((int) $resolvedId, (int) $user->id, $empIds, $request, true);
            $fresh = $this->training->find($resolvedId);
            $this->sendTrainingNotifications($fresh, $empIds, true);

            return response()->json([
                'status' => true,
                'message' => __('common.updated_success_msg'),
                'data' => $fresh,
            ], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function delete(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $id = $this->resolveId($request->id);
            $validator = Validator::make(['id' => $id], ['id' => 'required|integer']);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $training = $this->training->where('tr_auto_id', $id)->where('trash', 'NO')->first();
            if (!$training) {
                return response()->json(['status' => false, 'message' => 'Certificate data not found'], 404);
            }

            $this->training->where('tr_auto_id', $id)->update([
                'trash' => 'YES',
                'tr_status' => '0',
                'updated_by' => $user->id,
            ]);
            $this->trng_employee->where('fk_tr_main_auto_id', $id)->update([
                'tr_ev_status' => '0',
                'trash' => 'YES',
                'updated_by' => $user->id,
            ]);

            return response()->json(['status' => true, 'message' => __('training.hse_training_deleted')], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    // ==================== HSE INDUCTION ====================

    public function inductionAdd()
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            return response()->json([
                'status' => true,
                'message' => 'HSE Induction form data fetched successfully',
                'data' => [
                    'user_id' => $user->id,
                    'username' => getUsername($user->id),
                    'Designation' => getUserdesignation($user->id),
                    'currentDateTime' => Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
                    'companyList' => $this->company->select('id', 'company_name')->where('status', '1')->where('trash', 'NO')->get(),
                    'locationList' => $this->location->select('id', 'location_name')->where('status', '1')->where('trash', 'NO')->get(),
                    'unitList' => $this->unit->select('id', 'unit_name')->where('status', '1')->where('trash', 'NO')->get(),
                    'departmentList' => $this->department->select('id', 'department_name')->where('status', '1')->where('trash', 'NO')->get(),
                    'designationList' => $this->emp_designation->select('id', 'designation')->where('designation_status', '1')->where('trash', 'NO')->get(),
                    'employeeList' => $this->induction_employee->select('id', 'employee_name', 'designation', 'unit')->where('employee_status', '1')->where('trash', 'NO')->get(),
                    'status_labels' => config('trng_status_label'),
                ]
            ], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function inductionList(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $cols = $this->trainingCols();
            $query = $this->baseJoinedQuery($this->hse_induction, TRNG_EMP_FLOW_SEE, $cols);
            $this->applyOrgAndDateFilters($query, TRNG_EMP_FLOW_SEE, $cols, $user, $request, false);

            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where(TRNG_EMP_FLOW_SEE . '.tr_uni_id', 'LIKE', "%{$search}%")
                        ->orWhere(TRNG_EMP_FLOW_SEE . '.tr_title', 'LIKE', "%{$search}%")
                        ->orWhere(COMP . '.company_name', 'LIKE', "%{$search}%")
                        ->orWhere(LOC . '.location_name', 'LIKE', "%{$search}%")
                        ->orWhere(UNT . '.unit_name', 'LIKE', "%{$search}%")
                        ->orWhere(DEPT . '.department_name', 'LIKE', "%{$search}%");
                });
            }

            $total = (clone $query)->count();
            $query->orderBy(TRNG_EMP_FLOW_SEE . '.tr_auto_id', 'DESC');
            if ($request->filled('length') && (int) $request->length > 0) {
                $query->offset((int) $request->input('start', 0))->limit((int) $request->length);
            }

            $list = $query->get()->map(function ($row) {
                $status = $this->computeStatus($row->tr_app_status, $row->tr_start_date, $row->tr_end_date, null, false);
                $row->status_code = $status['status_code'];
                $row->status_label = $status['status_label'];
                $row->status_text = $status['status_text'];
                $row->is_edit = $status['is_edit'];
                return $row;
            });

            return response()->json([
                'status' => true,
                'message' => 'HSE Induction list fetched successfully',
                'count' => $total,
                'data' => $list,
            ], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    private function syncHseEmployees(int $trainingId, int $userId, array $empIds, bool $isUpdate = false): void
    {
        if ($isUpdate) {
            $existing = $this->hse_employee->where('fk_training_id', $trainingId)
                ->pluck('fk_employee_id')
                ->map(fn($v) => (string) $v)
                ->toArray();

            foreach ($empIds as $empId) {
                $row = $this->hse_employee->where(['fk_training_id' => $trainingId, 'fk_employee_id' => $empId])->first();
                if ($row) {
                    $row->update(['status' => 1, 'trash' => 'NO', 'updated_by' => $userId]);
                } else {
                    $this->hse_employee->create([
                        'fk_training_id' => $trainingId,
                        'fk_employee_id' => $empId,
                        'status' => 1,
                        'main_status' => 2,
                        'created_by' => $userId,
                        'updated_by' => $userId,
                    ]);
                }
            }

            $removed = array_diff($existing, $empIds);
            if (!empty($removed)) {
                $this->hse_employee->where('fk_training_id', $trainingId)
                    ->whereIn('fk_employee_id', $removed)
                    ->update(['status' => 0, 'trash' => 'YES', 'updated_by' => $userId]);
            }
            return;
        }

        foreach ($empIds as $empId) {
            $this->hse_employee->create([
                'fk_training_id' => $trainingId,
                'fk_employee_id' => $empId,
                'status' => 1,
                'main_status' => 2,
                'created_by' => $userId,
                'updated_by' => $userId,
            ]);
        }
    }

    public function inductionStore(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $appStatus = (int) ($request->input('action_type') ?? $request->input('tr_app_status') ?? 1);
            $merged = array_merge($request->all(), [
                'tr_comp_id' => $this->resolveId($request->input('tr_comp_id') ?? $request->input('cont_company')),
                'tr_area_id' => $this->resolveId($request->input('tr_area_id') ?? $request->input('cont_location')),
                'tr_unit_id' => $this->resolveId($request->input('tr_unit_id') ?? $request->input('cont_unit')),
                'tr_dept_id' => $this->resolveId($request->input('tr_dept_id') ?? $request->input('cont_dept')),
            ]);

            $rules = [
                'tr_comp_id' => 'required',
                'tr_area_id' => 'required',
                'tr_unit_id' => 'required',
                'tr_dept_id' => 'required',
            ];
            if ($appStatus !== 0) {
                $rules['tr_title'] = 'required|string';
                $rules['tr_conducted_by'] = 'required|string';
                $rules['tr_venue_desc'] = 'required|string';
            }

            $validator = Validator::make($merged, $rules);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $empUnitIds = $this->resolveIdList($request->input('tr_emp_unit_id') ?? $request->input('empunit'));
            $empDesigIds = $this->resolveIdList($request->input('tr_emp_desig_id') ?? $request->input('tr_emp_des'));
            $empIds = $this->resolveIdList($request->input('tr_emp_ids'));

            $uniqueId = $this->generateUniqueCode($this->hse_induction, 'tr_auto_id', 'IND', $merged['tr_unit_id']);

            $record = $this->hse_induction->create([
                'tr_uni_id' => $uniqueId,
                'tr_reporter_id' => $user->id,
                'tr_reporter_type_id' => $user->role,
                'tr_reporter_desg_id' => $user->designation_id,
                'tr_report_datetime' => !empty($request->tr_report_datetime) ? Carbon::parse($request->tr_report_datetime)->format('Y-m-d H:i:s') : Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
                'tr_comp_id' => $merged['tr_comp_id'],
                'tr_area_id' => $merged['tr_area_id'],
                'tr_unit_id' => $merged['tr_unit_id'],
                'tr_dept_id' => $merged['tr_dept_id'],
                'tr_start_date' => $this->parseDate($request->input('tr_start_date') ?? $request->input('start_date')),
                'tr_end_date' => $this->parseDate($request->input('tr_end_date') ?? $request->input('end_date')),
                'tr_start_time' => $request->input('tr_start_time') ?? $request->input('start_time'),
                'tr_end_time' => $request->input('tr_end_time') ?? $request->input('end_time'),
                'tr_conducted_by' => $request->tr_conducted_by,
                'tr_title' => $request->tr_title,
                'tr_venue_desc' => $request->tr_venue_desc,
                'tr_emp_unit_id' => !empty($empUnitIds) ? implode(',', $empUnitIds) : null,
                'tr_emp_desig_id' => !empty($empDesigIds) ? implode(',', $empDesigIds) : null,
                'tr_emp_ids' => !empty($empIds) ? implode(',', $empIds) : null,
                'tr_app_status' => $appStatus,
                'created_by' => $user->id,
                'updated_by' => $user->id,
            ]);

            $this->syncHseEmployees((int) $record->tr_auto_id, (int) $user->id, $empIds, false);

            return response()->json([
                'status' => true,
                'message' => __('common.created_success_msg'),
                'data' => $record,
            ], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function inductionView($id)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $resolvedId = $this->resolveId($id);
            $record = $this->baseJoinedQuery($this->hse_induction, TRNG_EMP_FLOW_SEE, $this->trainingCols())
                ->where(TRNG_EMP_FLOW_SEE . '.tr_auto_id', $resolvedId)
                ->where(TRNG_EMP_FLOW_SEE . '.tr_status', '1')
                ->where(TRNG_EMP_FLOW_SEE . '.trash', 'NO')
                ->first();

            if (!$record) {
                return response()->json(['status' => false, 'message' => 'HSE Induction not found'], 404);
            }

            $status = $this->computeStatus($record->tr_app_status, $record->tr_start_date, $record->tr_end_date, null, false);
            $record->status_code = $status['status_code'];
            $record->status_label = $status['status_label'];
            $record->status_text = $status['status_text'];
            $record->is_edit = $status['is_edit'];

            $selectedEmpUnits = $record->tr_emp_unit_id ? explode(',', $record->tr_emp_unit_id) : [];
            $selectedEmpDesigs = $record->tr_emp_desig_id ? explode(',', $record->tr_emp_desig_id) : [];
            $selectedEmpIds = $record->tr_emp_ids ? explode(',', $record->tr_emp_ids) : [];

            $viewUnits = !empty($selectedEmpUnits) ? $this->unit->whereIn('id', $selectedEmpUnits)->pluck('unit_name')->toArray() : [];
            $viewDesignations = !empty($selectedEmpDesigs) ? $this->emp_designation->whereIn('id', $selectedEmpDesigs)->pluck('designation')->toArray() : [];
            $viewEmployees = !empty($selectedEmpIds) ? $this->induction_employee->whereIn('id', $selectedEmpIds)->pluck('employee_name')->toArray() : [];

            return response()->json([
                'status' => true,
                'message' => 'HSE Induction fetched successfully',
                'data' => [
                    'hseData' => $record,
                    'reporter_name' => getUsername($record->tr_reporter_id),
                    'reporter_designation' => getUserdesignation($record->tr_reporter_id),
                    'viewUnits' => $viewUnits,
                    'viewDesignations' => $viewDesignations,
                    'viewEmployees' => $viewEmployees,
                ]
            ], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function inductionEdit($id)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $resolvedId = $this->resolveId($id);
            $record = $this->hse_induction->where('tr_auto_id', $resolvedId)
                ->where('tr_status', '1')
                ->where('trash', 'NO')
                ->first();
            if (!$record) {
                return response()->json(['status' => false, 'message' => 'HSE Induction not found'], 404);
            }

            $status = $this->computeStatus($record->tr_app_status, $record->tr_start_date, $record->tr_end_date, null, false);

            return response()->json([
                'status' => true,
                'message' => 'HSE Induction edit data fetched successfully',
                'data' => [
                    'hseData' => $record,
                    'status_code' => $status['status_code'],
                    'status_text' => $status['status_text'],
                    'is_edit' => $status['is_edit'],
                    'selectedEmpUnits' => $record->tr_emp_unit_id ? explode(',', $record->tr_emp_unit_id) : [],
                    'selectedEmpDesigs' => $record->tr_emp_desig_id ? explode(',', $record->tr_emp_desig_id) : [],
                    'selectedEmpIds' => $record->tr_emp_ids ? explode(',', $record->tr_emp_ids) : [],
                    'companyList' => $this->company->select('id', 'company_name')->where('status', '1')->where('trash', 'NO')->get(),
                    'locationList' => $this->location->select('id', 'location_name')->where('status', '1')->where('trash', 'NO')->get(),
                    'unitList' => $this->unit->select('id', 'unit_name')->where('status', '1')->where('trash', 'NO')->get(),
                    'departmentList' => $this->department->select('id', 'department_name')->where('status', '1')->where('trash', 'NO')->get(),
                    'designationList' => $this->emp_designation->select('id', 'designation')->where('designation_status', '1')->where('trash', 'NO')->get(),
                    'employeeList' => $this->induction_employee->select('id', 'employee_name', 'designation', 'unit')->where('employee_status', '1')->where('trash', 'NO')->get(),
                ]
            ], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function inductionUpdate(Request $request, $id)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $resolvedId = $this->resolveId($id);
            $record = $this->hse_induction->where('tr_auto_id', $resolvedId)
                ->where('tr_status', '1')
                ->where('trash', 'NO')
                ->first();
            if (!$record) {
                return response()->json(['status' => false, 'message' => 'HSE Induction not found'], 404);
            }

            $currentStatus = $this->computeStatus($record->tr_app_status, $record->tr_start_date, $record->tr_end_date, null, false);
            if ($currentStatus['is_edit'] === 0) {
                return response()->json(['status' => false, 'message' => 'Completed HSE Induction cannot be edited'], 422);
            }

            $appStatus = (int) ($request->input('action_type') ?? $request->input('tr_app_status') ?? $record->tr_app_status ?? 1);
            $merged = array_merge($request->all(), [
                'tr_comp_id' => $this->resolveId($request->input('tr_comp_id') ?? $request->input('cont_company') ?? $record->tr_comp_id),
                'tr_area_id' => $this->resolveId($request->input('tr_area_id') ?? $request->input('cont_location') ?? $record->tr_area_id),
                'tr_unit_id' => $this->resolveId($request->input('tr_unit_id') ?? $request->input('cont_unit') ?? $record->tr_unit_id),
                'tr_dept_id' => $this->resolveId($request->input('tr_dept_id') ?? $request->input('cont_dept') ?? $record->tr_dept_id),
                'tr_title' => $request->input('tr_title', $record->tr_title),
                'tr_venue_desc' => $request->input('tr_venue_desc', $record->tr_venue_desc),
                'tr_conducted_by' => $request->input('tr_conducted_by', $record->tr_conducted_by),
            ]);

            $rules = [
                'tr_comp_id' => 'required',
                'tr_area_id' => 'required',
                'tr_unit_id' => 'required',
                'tr_dept_id' => 'required',
            ];
            if ($appStatus !== 0) {
                $rules['tr_title'] = 'required|string';
                $rules['tr_conducted_by'] = 'required|string';
                $rules['tr_venue_desc'] = 'required|string';
            }

            $validator = Validator::make($merged, $rules);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $hasEmpUnits = $request->has('tr_emp_unit_id') || $request->has('empunit');
            $hasEmpDesigs = $request->has('tr_emp_desig_id') || $request->has('tr_emp_des');
            $hasEmpIds = $request->has('tr_emp_ids');

            $empUnitIds = $hasEmpUnits
                ? $this->resolveIdList($request->input('tr_emp_unit_id') ?? $request->input('empunit'))
                : $this->resolveIdList($record->tr_emp_unit_id);
            $empDesigIds = $hasEmpDesigs
                ? $this->resolveIdList($request->input('tr_emp_desig_id') ?? $request->input('tr_emp_des'))
                : $this->resolveIdList($record->tr_emp_desig_id);
            $empIds = $hasEmpIds
                ? $this->resolveIdList($request->input('tr_emp_ids'))
                : $this->resolveIdList($record->tr_emp_ids);

            $startDateInput = $request->input('tr_start_date') ?? $request->input('start_date');
            $endDateInput = $request->input('tr_end_date') ?? $request->input('end_date');

            $record->update([
                'tr_comp_id' => $merged['tr_comp_id'],
                'tr_area_id' => $merged['tr_area_id'],
                'tr_unit_id' => $merged['tr_unit_id'],
                'tr_dept_id' => $merged['tr_dept_id'],
                'tr_start_date' => $startDateInput !== null ? $this->parseDate($startDateInput) : $record->tr_start_date,
                'tr_end_date' => $endDateInput !== null ? $this->parseDate($endDateInput) : $record->tr_end_date,
                'tr_start_time' => $request->input('tr_start_time') ?? $request->input('start_time') ?? $record->tr_start_time,
                'tr_end_time' => $request->input('tr_end_time') ?? $request->input('end_time') ?? $record->tr_end_time,
                'tr_conducted_by' => $merged['tr_conducted_by'],
                'tr_title' => $merged['tr_title'],
                'tr_venue_desc' => $merged['tr_venue_desc'],
                'tr_emp_unit_id' => !empty($empUnitIds) ? implode(',', $empUnitIds) : null,
                'tr_emp_desig_id' => !empty($empDesigIds) ? implode(',', $empDesigIds) : null,
                'tr_emp_ids' => !empty($empIds) ? implode(',', $empIds) : null,
                'tr_app_status' => $appStatus,
                'updated_by' => $user->id,
            ]);

            if ($hasEmpIds) {
                $this->syncHseEmployees((int) $resolvedId, (int) $user->id, $empIds, true);
            }

            return response()->json([
                'status' => true,
                'message' => __('common.updated_success_msg'),
                'data' => $this->hse_induction->find($resolvedId),
            ], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function inductionDelete(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $id = $this->resolveId($request->id);
            $validator = Validator::make(['id' => $id], ['id' => 'required|integer']);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $record = $this->hse_induction->where('tr_auto_id', $id)->where('trash', 'NO')->first();
            if (!$record) {
                return response()->json(['status' => false, 'message' => 'HSE Induction not found'], 404);
            }

            $this->hse_induction->where('tr_auto_id', $id)->update([
                'trash' => 'YES',
                'tr_status' => '0',
                'updated_by' => $user->id,
            ]);
            $this->hse_employee->where('fk_training_id', $id)->update([
                'status' => '0',
                'trash' => 'YES',
                'updated_by' => $user->id,
            ]);

            return response()->json(['status' => true, 'message' => __('training.swal_delete_success_text')], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    // ==================== TOOLBOX TALK ====================

    private function syncToolEmployees(int $toolId, int $userId, array $empIds, Request $request, bool $isUpdate = false): void
    {
        $signatures = $request->file('signatureUploaded', []);

        if ($isUpdate) {
            $existingInternalEmpIds = $this->tool_employee->where([
                'fk_tool_auto_id' => $toolId,
                'employee_type' => 1,
                'main_status' => 2,
                'status' => 1,
            ])->pluck('fk_employee_id')->map(fn($v) => (string) $v)->toArray();

            foreach ($empIds as $index => $empId) {
                $existing = $this->tool_employee->where([
                    'fk_tool_auto_id' => $toolId,
                    'employee_type' => 1,
                    'fk_employee_id' => $empId,
                ])->first();

                $empData = [
                    'fk_tool_auto_id' => $toolId,
                    'employee_type' => 1,
                    'fk_employee_id' => $empId,
                    'main_status' => 2,
                    'status' => 1,
                    'trash' => 'NO',
                    'updated_by' => $userId,
                ];
                if (isset($signatures[$index]) && $signatures[$index]->isValid()) {
                    $empData['signature_uploaded'] = $signatures[$index]->store('toolbox', 'public');
                }
                if ($existing) {
                    $existing->update($empData);
                } else {
                    $this->tool_employee->create($empData + ['created_by' => $userId]);
                }
            }

            $removedInternal = array_diff($existingInternalEmpIds, $empIds);
            if (!empty($removedInternal)) {
                $this->tool_employee->where([
                    'fk_tool_auto_id' => $toolId,
                    'employee_type' => 1,
                ])->whereIn('fk_employee_id', $removedInternal)->update([
                    'status' => 0,
                    'trash' => 'YES',
                    'updated_by' => $userId,
                ]);
            }

            if ($request->has('other_employees') || $request->has('vst_name')) {
                $existingOtherIds = $this->tool_employee->where([
                    'fk_tool_auto_id' => $toolId,
                    'employee_type' => 2,
                    'main_status' => 2,
                    'status' => 1,
                ])->pluck('id')->map(fn($v) => (string) $v)->toArray();

                $submittedOtherIds = [];
                $otherRows = $this->extractOtherRows($request, 'id', 'other_id');
                foreach ($otherRows as $row) {
                    $data = [
                        'fk_tool_auto_id' => $toolId,
                        'employee_type' => 2,
                        'other_employee_name' => $row['name'],
                        'other_phone_number' => $row['phone'],
                        'other_remarks' => $row['remarks'],
                        'main_status' => 2,
                        'status' => 1,
                        'trash' => 'NO',
                        'updated_by' => $userId,
                    ];
                    if (!empty($row['edit_id'])) {
                        $submittedOtherIds[] = (string) $row['edit_id'];
                        $this->tool_employee->where('id', $row['edit_id'])->update($data);
                    } else {
                        $created = $this->tool_employee->create($data + ['created_by' => $userId]);
                        $submittedOtherIds[] = (string) $created->id;
                    }
                }

                $removedOther = array_diff($existingOtherIds, $submittedOtherIds);
                if (!empty($removedOther)) {
                    $this->tool_employee->whereIn('id', $removedOther)->update([
                        'status' => 0,
                        'trash' => 'YES',
                        'updated_by' => $userId,
                    ]);
                }
            }
            return;
        }

        foreach ($empIds as $index => $empId) {
            $empData = [
                'fk_tool_auto_id' => $toolId,
                'employee_type' => 1,
                'fk_employee_id' => $empId,
                'main_status' => 2,
                'status' => 1,
                'created_by' => $userId,
                'updated_by' => $userId,
            ];
            if (isset($signatures[$index]) && $signatures[$index]->isValid()) {
                $empData['signature_uploaded'] = $signatures[$index]->store('toolbox', 'public');
            }
            $this->tool_employee->create($empData);
        }

        $otherRows = $this->extractOtherRows($request, 'id', 'other_id');
        foreach ($otherRows as $row) {
            $this->tool_employee->create([
                'fk_tool_auto_id' => $toolId,
                'employee_type' => 2,
                'other_employee_name' => $row['name'],
                'other_phone_number' => $row['phone'],
                'other_remarks' => $row['remarks'],
                'main_status' => 2,
                'status' => 1,
                'created_by' => $userId,
                'updated_by' => $userId,
            ]);
        }
    }

    private function extractOtherRows(Request $request, string $structIdKey = 'id', string $arrayIdKey = 'other_id'): array
    {
        $rows = [];
        if (is_array($request->other_employees)) {
            foreach ($request->other_employees as $row) {
                $name = trim((string) ($row['other_employee_name'] ?? $row['vst_name'] ?? $row['name'] ?? ''));
                if ($name === '') {
                    continue;
                }
                $rows[] = [
                    'edit_id' => $row[$structIdKey] ?? null,
                    'name' => $name,
                    'phone' => $row['other_phone_number'] ?? $row['phone_number'] ?? null,
                    'remarks' => $row['other_remarks'] ?? $row['remarks'] ?? null,
                ];
            }
        } else {
            $names = (array) $request->vst_name;
            $phones = (array) $request->phone_number;
            $remarks = (array) $request->remarks;
            $editIds = (array) $request->input($arrayIdKey, []);
            foreach ($names as $i => $name) {
                $clean = trim((string) $name);
                if ($clean === '') {
                    continue;
                }
                $rows[] = [
                    'edit_id' => $editIds[$i] ?? null,
                    'name' => $clean,
                    'phone' => $phones[$i] ?? null,
                    'remarks' => $remarks[$i] ?? null,
                ];
            }
        }
        return $rows;
    }

    private function sendToolboxNotifications($toolbox, array $assignedUsers, bool $isUpdate = false): void
    {
        if ((int) $toolbox->tr_app_status === 0 || empty($assignedUsers)) {
            return;
        }
        $details = [
            'tr_uni_id' => $toolbox->tr_uni_id,
            'tr_reporter_id' => $toolbox->tr_reporter_id,
            'tr_reporter_desg_id' => $toolbox->tr_reporter_desg_id,
            'tr_report_datetime' => $toolbox->tr_report_datetime,
            'tr_comp_id' => $toolbox->tr_comp_id,
            'tr_area_id' => $toolbox->tr_area_id,
            'tr_unit_id' => $toolbox->tr_unit_id,
            'tr_dept_id' => $toolbox->tr_dept_id,
            'created_at' => $toolbox->created_at,
            'web_link' => admin_url('trng/tool/view/' . encryptId($toolbox->tr_auto_id)),
        ];

        $title = $isUpdate ? __('training.toolbox_updated_notification') : __('training.toolbox_created_notification');
        $mobileData = [
            'title' => $title,
            'message' => getUsername($toolbox->tr_reporter_id) .
                __('training.msg_has_created_training') . $toolbox->tr_uni_id .
                __('training.msg_on') . displaydateformat($toolbox->created_at) .
                __('training.msg_and_reported_datetime') . Displaydatetimeformat($toolbox->tr_report_datetime),
            'module' => 10,
            'tr_auto_id' => $toolbox->tr_auto_id,
        ];

        $this->notifyMobileAndEmail($assignedUsers, $mobileData, new ToolEmail($details));
    }

    public function toolboxAdd()
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            return response()->json([
                'status' => true,
                'message' => 'Toolbox talk form data fetched successfully',
                'data' => [
                    'user_id' => $user->id,
                    'username' => getUsername($user->id),
                    'Designation' => getUserdesignation($user->id),
                    'currentDateTime' => Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
                    'companyList' => $this->company->select('id', 'company_name')->where('status', '1')->where('trash', 'NO')->get(),
                    'locationList' => $this->location->select('id', 'location_name')->where('status', '1')->where('trash', 'NO')->get(),
                    'unitList' => $this->unit->select('id', 'unit_name')->where('status', '1')->where('trash', 'NO')->get(),
                    'departmentList' => $this->department->select('id', 'department_name')->where('status', '1')->where('trash', 'NO')->get(),
                    'employeeList' => $this->employee->select('user_id', 'emp_name', 'designation', 'unit')->where('status', '1')->where('trash', 'NO')->get(),
                    'status_labels' => config('visitor_status'),
                ]
            ], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function toolboxList(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $cols = $this->trainingCols();
            $query = $this->baseJoinedQuery($this->toolbox, TRNG_TOOLBOX_FLOW_SEE, $cols);
            $this->applyOrgAndDateFilters($query, TRNG_TOOLBOX_FLOW_SEE, $cols, $user, $request, false);

            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where(TRNG_TOOLBOX_FLOW_SEE . '.tr_uni_id', 'LIKE', "%{$search}%")
                        ->orWhere(TRNG_TOOLBOX_FLOW_SEE . '.tr_title', 'LIKE', "%{$search}%")
                        ->orWhere(COMP . '.company_name', 'LIKE', "%{$search}%")
                        ->orWhere(LOC . '.location_name', 'LIKE', "%{$search}%")
                        ->orWhere(UNT . '.unit_name', 'LIKE', "%{$search}%")
                        ->orWhere(DEPT . '.department_name', 'LIKE', "%{$search}%");
                });
            }

            $total = (clone $query)->count();
            $query->orderBy(TRNG_TOOLBOX_FLOW_SEE . '.tr_auto_id', 'DESC');
            if ($request->filled('length') && (int) $request->length > 0) {
                $query->offset((int) $request->input('start', 0))->limit((int) $request->length);
            }

            $list = $query->get()->map(function ($row) {
                $status = $this->computeStatus($row->tr_app_status, $row->tr_start_date, $row->tr_end_date, null, false, 'visitor_status');
                $row->status_code = $status['status_code'];
                $row->status_label = $status['status_label'];
                $row->status_text = $status['status_text'];
                $row->is_edit = $status['is_edit'];
                return $row;
            });

            return response()->json([
                'status' => true,
                'message' => 'Toolbox talk list fetched successfully',
                'count' => $total,
                'data' => $list,
            ], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function toolboxStore(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $appStatus = (int) ($request->input('action_type') ?? $request->input('tr_app_status') ?? 1);
            $venue = $request->input('tr_venue') ?? $request->input('tr_venue_desc');
            $merged = array_merge($request->all(), [
                'tr_comp_id' => $this->resolveId($request->input('tr_comp_id') ?? $request->input('cont_company')),
                'tr_area_id' => $this->resolveId($request->input('tr_area_id') ?? $request->input('cont_location')),
                'tr_unit_id' => $this->resolveId($request->input('tr_unit_id') ?? $request->input('cont_unit')),
                'tr_dept_id' => $this->resolveId($request->input('tr_dept_id') ?? $request->input('cont_dept')),
                'tr_venue' => $venue,
            ]);

            $rules = [
                'tr_comp_id' => 'required',
                'tr_area_id' => 'required',
                'tr_unit_id' => 'required',
                'tr_dept_id' => 'required',
            ];
            if ($appStatus !== 0) {
                $rules['tr_title'] = 'required|string';
                $rules['tr_venue'] = 'required|string';
                $rules['tr_conducted_by'] = 'required|string';
            }

            $validator = Validator::make($merged, $rules);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $empIds = $this->resolveIdList($request->input('employee') ?? $request->input('tr_emp_ids'));
            $uniqueId = $this->generateUniqueCode($this->toolbox, 'tr_auto_id', 'TBT', $merged['tr_unit_id']);

            $record = $this->toolbox->create([
                'tr_uni_id' => $uniqueId,
                'tr_reporter_id' => $user->id,
                'tr_reporter_type_id' => $user->role,
                'tr_reporter_desg_id' => $user->designation_id,
                'tr_report_datetime' => !empty($request->tr_report_datetime) ? Carbon::parse($request->tr_report_datetime)->format('Y-m-d H:i:s') : Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
                'tr_comp_id' => $merged['tr_comp_id'],
                'tr_area_id' => $merged['tr_area_id'],
                'tr_unit_id' => $merged['tr_unit_id'],
                'tr_dept_id' => $merged['tr_dept_id'],
                'tr_venue' => $venue,
                'tr_title' => $request->tr_title,
                'tr_conducted_by' => $request->tr_conducted_by,
                'tr_start_date' => $this->parseDate($request->input('tr_start_date') ?? $request->input('start_date')),
                'tr_end_date' => $this->parseDate($request->input('tr_end_date') ?? $request->input('end_date')),
                'tr_start_time' => $request->input('tr_start_time') ?? $request->input('start_time'),
                'tr_end_time' => $request->input('tr_end_time') ?? $request->input('end_time'),
                'tr_app_status' => $appStatus,
                'created_by' => $user->id,
                'updated_by' => $user->id,
            ]);

            $this->syncToolEmployees((int) $record->tr_auto_id, (int) $user->id, $empIds, $request, false);
            $this->sendToolboxNotifications($record, $empIds, false);

            return response()->json([
                'status' => true,
                'message' => __('common.created_success_msg'),
                'data' => $record,
            ], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function toolboxView($id)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $resolvedId = $this->resolveId($id);
            $record = $this->baseJoinedQuery($this->toolbox, TRNG_TOOLBOX_FLOW_SEE, $this->trainingCols())
                ->where(TRNG_TOOLBOX_FLOW_SEE . '.tr_auto_id', $resolvedId)
                ->where(TRNG_TOOLBOX_FLOW_SEE . '.tr_status', '1')
                ->where(TRNG_TOOLBOX_FLOW_SEE . '.trash', 'NO')
                ->first();

            if (!$record) {
                return response()->json(['status' => false, 'message' => 'Toolbox talk not found'], 404);
            }

            $status = $this->computeStatus($record->tr_app_status, $record->tr_start_date, $record->tr_end_date, null, false, 'visitor_status');
            $record->status_code = $status['status_code'];
            $record->status_label = $status['status_label'];
            $record->status_text = $status['status_text'];
            $record->is_edit = $status['is_edit'];

            $internalEmployees = $this->tool_employee->where([
                'fk_tool_auto_id' => $resolvedId,
                'employee_type' => 1,
                'status' => 1,
                'trash' => 'NO',
            ])->get();
            $otherEmployees = $this->tool_employee->where([
                'fk_tool_auto_id' => $resolvedId,
                'employee_type' => 2,
                'status' => 1,
                'trash' => 'NO',
            ])->get();

            return response()->json([
                'status' => true,
                'message' => 'Toolbox talk fetched successfully',
                'data' => [
                    'hseData' => $record,
                    'reporter_name' => getUsername($record->tr_reporter_id),
                    'reporter_designation' => getUserdesignation($record->tr_reporter_id),
                    'internalEmployees' => $internalEmployees,
                    'otherEmployees' => $otherEmployees,
                ]
            ], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function toolboxEdit($id)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $resolvedId = $this->resolveId($id);
            $record = $this->toolbox->where('tr_auto_id', $resolvedId)
                ->where('tr_status', '1')
                ->where('trash', 'NO')
                ->first();
            if (!$record) {
                return response()->json(['status' => false, 'message' => 'Toolbox talk not found'], 404);
            }

            $internalEmployees = $this->tool_employee->where([
                'fk_tool_auto_id' => $resolvedId,
                'employee_type' => 1,
                'status' => 1,
                'trash' => 'NO',
            ])->get();
            $otherEmployees = $this->tool_employee->where([
                'fk_tool_auto_id' => $resolvedId,
                'employee_type' => 2,
                'status' => 1,
                'trash' => 'NO',
            ])->get();
            $status = $this->computeStatus($record->tr_app_status, $record->tr_start_date, $record->tr_end_date, null, false, 'visitor_status');

            return response()->json([
                'status' => true,
                'message' => 'Toolbox talk edit data fetched successfully',
                'data' => [
                    'hseData' => $record,
                    'status_code' => $status['status_code'],
                    'status_text' => $status['status_text'],
                    'is_edit' => $status['is_edit'],
                    'internalEmployees' => $internalEmployees,
                    'otherEmployees' => $otherEmployees,
                    'companyList' => $this->company->select('id', 'company_name')->where('status', '1')->where('trash', 'NO')->get(),
                    'locationList' => $this->location->select('id', 'location_name')->where('status', '1')->where('trash', 'NO')->get(),
                    'unitList' => $this->unit->select('id', 'unit_name')->where('status', '1')->where('trash', 'NO')->get(),
                    'departmentList' => $this->department->select('id', 'department_name')->where('status', '1')->where('trash', 'NO')->get(),
                    'employeeList' => $this->employee->select('user_id', 'emp_name', 'designation', 'unit')->where('status', '1')->where('trash', 'NO')->get(),
                ]
            ], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function toolboxUpdate(Request $request, $id)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $resolvedId = $this->resolveId($id);
            $record = $this->toolbox->where('tr_auto_id', $resolvedId)
                ->where('tr_status', '1')
                ->where('trash', 'NO')
                ->first();
            if (!$record) {
                return response()->json(['status' => false, 'message' => 'Toolbox talk not found'], 404);
            }

            $currentStatus = $this->computeStatus($record->tr_app_status, $record->tr_start_date, $record->tr_end_date, null, false, 'visitor_status');
            if ($currentStatus['is_edit'] === 0) {
                return response()->json(['status' => false, 'message' => 'Completed toolbox talk cannot be edited'], 422);
            }

            $appStatus = (int) ($request->input('action_type') ?? $request->input('tr_app_status') ?? $record->tr_app_status ?? 1);
            $venue = $request->input('tr_venue') ?? $request->input('tr_venue_desc') ?? $record->tr_venue;
            $merged = array_merge($request->all(), [
                'tr_comp_id' => $this->resolveId($request->input('tr_comp_id') ?? $request->input('cont_company') ?? $record->tr_comp_id),
                'tr_area_id' => $this->resolveId($request->input('tr_area_id') ?? $request->input('cont_location') ?? $record->tr_area_id),
                'tr_unit_id' => $this->resolveId($request->input('tr_unit_id') ?? $request->input('cont_unit') ?? $record->tr_unit_id),
                'tr_dept_id' => $this->resolveId($request->input('tr_dept_id') ?? $request->input('cont_dept') ?? $record->tr_dept_id),
                'tr_title' => $request->input('tr_title', $record->tr_title),
                'tr_venue' => $venue,
                'tr_conducted_by' => $request->input('tr_conducted_by', $record->tr_conducted_by),
            ]);

            $rules = [
                'tr_comp_id' => 'required',
                'tr_area_id' => 'required',
                'tr_unit_id' => 'required',
                'tr_dept_id' => 'required',
            ];
            if ($appStatus !== 0) {
                $rules['tr_title'] = 'required|string';
                $rules['tr_venue'] = 'required|string';
                $rules['tr_conducted_by'] = 'required|string';
            }

            $validator = Validator::make($merged, $rules);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $startDateInput = $request->input('tr_start_date') ?? $request->input('start_date');
            $endDateInput = $request->input('tr_end_date') ?? $request->input('end_date');

            $record->update([
                'tr_comp_id' => $merged['tr_comp_id'],
                'tr_area_id' => $merged['tr_area_id'],
                'tr_unit_id' => $merged['tr_unit_id'],
                'tr_dept_id' => $merged['tr_dept_id'],
                'tr_venue' => $venue,
                'tr_title' => $merged['tr_title'],
                'tr_conducted_by' => $merged['tr_conducted_by'],
                'tr_start_date' => $startDateInput !== null ? $this->parseDate($startDateInput) : $record->tr_start_date,
                'tr_end_date' => $endDateInput !== null ? $this->parseDate($endDateInput) : $record->tr_end_date,
                'tr_start_time' => $request->input('tr_start_time') ?? $request->input('start_time') ?? $record->tr_start_time,
                'tr_end_time' => $request->input('tr_end_time') ?? $request->input('end_time') ?? $record->tr_end_time,
                'tr_app_status' => $appStatus,
                'updated_by' => $user->id,
            ]);

            $hasEmployees = $request->has('employee') || $request->has('tr_emp_ids');
            $empIds = $hasEmployees
                ? $this->resolveIdList($request->input('employee') ?? $request->input('tr_emp_ids'))
                : $this->tool_employee->where([
                    'fk_tool_auto_id' => $resolvedId,
                    'employee_type' => 1,
                    'status' => 1,
                    'trash' => 'NO',
                ])->pluck('fk_employee_id')->map(fn($v) => (string) $v)->toArray();

            if ($hasEmployees || $request->has('other_employees') || $request->has('vst_name')) {
                $this->syncToolEmployees((int) $resolvedId, (int) $user->id, $empIds, $request, true);
            }

            $fresh = $this->toolbox->find($resolvedId);
            $this->sendToolboxNotifications($fresh, $empIds, true);

            return response()->json([
                'status' => true,
                'message' => __('common.updated_success_msg'),
                'data' => $fresh,
            ], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function toolboxDelete(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $id = $this->resolveId($request->id);
            $validator = Validator::make(['id' => $id], ['id' => 'required|integer']);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $record = $this->toolbox->where('tr_auto_id', $id)->where('trash', 'NO')->first();
            if (!$record) {
                return response()->json(['status' => false, 'message' => 'Toolbox talk not found'], 404);
            }

            $this->toolbox->where('tr_auto_id', $id)->update([
                'trash' => 'YES',
                'tr_status' => '0',
                'updated_by' => $user->id,
            ]);
            $this->tool_employee->where('fk_tool_auto_id', $id)->update([
                'status' => '0',
                'trash' => 'YES',
                'updated_by' => $user->id,
            ]);

            return response()->json(['status' => true, 'message' => __('training.toolbox_deleted_success')], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    // ==================== VISITOR INDUCTION ====================

    private function syncVisitorDetails(int $visitorId, int $userId, Request $request, bool $isUpdate = false): void
    {
        if ($isUpdate && $request->has('deletedId')) {
            $deletedIds = array_values(array_filter((array) $request->deletedId));
            if (!empty($deletedIds)) {
                $this->visitor_details->where('fk_visitor_id', $visitorId)
                    ->whereIn('id', $deletedIds)
                    ->update([
                        'status' => 0,
                        'trash' => 'YES',
                        'updated_by' => $userId,
                    ]);
            }
        }

        $signatures = $request->file('signatureUploaded', []);
        $rows = [];

        if (is_array($request->visitors)) {
            foreach ($request->visitors as $index => $v) {
                $name = trim((string) ($v['name'] ?? $v['vst_name'] ?? ''));
                if ($name === '') {
                    continue;
                }
                $ppeVal = $v['extra_ppe'] ?? $v['ppe'] ?? [];
                $ppeArr = is_array($ppeVal) ? $ppeVal : explode(',', (string) $ppeVal);
                $ppeArr = array_values(array_filter(array_map('trim', $ppeArr), fn($x) => $x !== ''));

                $isAllowed = $v['is_allowed'] ?? null;
                $rows[] = [
                    'index' => $index,
                    'detail_id' => $v['id'] ?? $v['visitor_detail_id'] ?? null,
                    'name' => $name,
                    'extra_ppe' => !empty($ppeArr) ? implode(',', $ppeArr) : null,
                    'is_allowed' => $isAllowed,
                    'remarks' => ((string) $isAllowed === '2') ? ($v['remarks'] ?? null) : ($v['remarks'] ?? null),
                ];
            }
        } else {
            $visitorNames = (array) $request->input('vst_name', []);
            $ppes = (array) $request->input('ppe', []);
            $isAllowed = (array) $request->input('is_allowed', []);
            $remarks = (array) $request->input('remarks', []);
            $detailIds = (array) $request->input('visitor_detail_id', []);

            foreach ($visitorNames as $index => $name) {
                $clean = trim((string) $name);
                if ($clean === '') {
                    continue;
                }
                $ppeItem = $ppes[$index] ?? [];
                $ppeArr = is_array($ppeItem) ? $ppeItem : explode(',', (string) $ppeItem);
                $ppeArr = array_values(array_filter(array_map('trim', $ppeArr), fn($x) => $x !== ''));

                $allowed = $isAllowed[$index] ?? null;
                $rows[] = [
                    'index' => $index,
                    'detail_id' => $detailIds[$index] ?? null,
                    'name' => $clean,
                    'extra_ppe' => !empty($ppeArr) ? implode(',', $ppeArr) : null,
                    'is_allowed' => $allowed,
                    'remarks' => ((string) $allowed === '2') ? ($remarks[$index] ?? null) : null,
                ];
            }
        }

        foreach ($rows as $row) {
            $data = [
                'fk_visitor_id' => $visitorId,
                'name' => $row['name'],
                'extra_ppe' => $row['extra_ppe'],
                'is_allowed' => $row['is_allowed'],
                'remarks' => $row['remarks'],
                'main_status' => 2,
                'status' => 1,
                'trash' => 'NO',
                'updated_by' => $userId,
            ];

            $idx = $row['index'];
            if (isset($signatures[$idx]) && $signatures[$idx]->isValid()) {
                $file = $signatures[$idx];
                $fileName = Str::uuid() . '.' . $file->getClientOriginalExtension();
                $data['signature_uploaded'] = $file->storeAs('visitor/signatures', $fileName, 'public');
            }

            if ($isUpdate && !empty($row['detail_id'])) {
                $existing = $this->visitor_details->where('fk_visitor_id', $visitorId)->find($row['detail_id']);
                if ($existing) {
                    if (isset($data['signature_uploaded']) && $existing->signature_uploaded && Storage::disk('public')->exists($existing->signature_uploaded)) {
                        Storage::disk('public')->delete($existing->signature_uploaded);
                    }
                    $existing->update($data);
                    continue;
                }
            }

            $data['created_by'] = $userId;
            $this->visitor_details->create($data);
        }
    }

    public function visitorAdd()
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            return response()->json([
                'status' => true,
                'message' => 'Visitor induction form data fetched successfully',
                'data' => [
                    'user_id' => $user->id,
                    'username' => getUsername($user->id),
                    'Designation' => getUserdesignation($user->id),
                    'currentDateTime' => Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
                    'companyList' => $this->company->select('id', 'company_name')->where('status', '1')->where('trash', 'NO')->get(),
                    'locationList' => $this->location->select('id', 'location_name')->where('status', '1')->where('trash', 'NO')->get(),
                    'unitList' => $this->unit->select('id', 'unit_name')->where('status', '1')->where('trash', 'NO')->get(),
                    'departmentList' => $this->department->select('id', 'department_name')->where('status', '1')->where('trash', 'NO')->get(),
                    'ppeList' => $this->ppe->select('id', 'ppe')->where('ppe_status', '1')->where('trash', 'NO')->get(),
                    'visitor_allowance' => config('visitor_allowance'),
                    'status_labels' => config('visitor_status'),
                ]
            ], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function visitorList(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $cols = $this->visitorCols();
            $query = $this->baseJoinedQuery($this->visitor, TRNG_VISITOR_FLOW_SEE, $cols);
            $this->applyOrgAndDateFilters($query, TRNG_VISITOR_FLOW_SEE, $cols, $user, $request, false);

            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where(TRNG_VISITOR_FLOW_SEE . '.vst_uni_id', 'LIKE', "%{$search}%")
                        ->orWhere(TRNG_VISITOR_FLOW_SEE . '.vst_induction_desc', 'LIKE', "%{$search}%")
                        ->orWhere(COMP . '.company_name', 'LIKE', "%{$search}%")
                        ->orWhere(LOC . '.location_name', 'LIKE', "%{$search}%")
                        ->orWhere(UNT . '.unit_name', 'LIKE', "%{$search}%")
                        ->orWhere(DEPT . '.department_name', 'LIKE', "%{$search}%");
                });
            }

            $total = (clone $query)->count();
            $query->orderBy(TRNG_VISITOR_FLOW_SEE . '.vst_auto_id', 'DESC');
            if ($request->filled('length') && (int) $request->length > 0) {
                $query->offset((int) $request->input('start', 0))->limit((int) $request->length);
            }

            $list = $query->get()->map(function ($row) {
                $status = $this->computeStatus($row->vst_app_status, $row->vst_start_date, $row->vst_end_date, null, false, 'visitor_status');
                $row->status_code = $status['status_code'];
                $row->status_label = $status['status_label'];
                $row->status_text = $status['status_text'];
                $row->is_edit = $status['is_edit'];
                return $row;
            });

            return response()->json([
                'status' => true,
                'message' => 'Visitor induction list fetched successfully',
                'count' => $total,
                'data' => $list,
            ], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function visitorStore(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $appStatus = (int) ($request->input('action_type') ?? $request->input('vst_app_status') ?? 1);
            $merged = array_merge($request->all(), [
                'vst_comp_id' => $this->resolveId($request->input('vst_comp_id') ?? $request->input('cont_company')),
                'vst_area_id' => $this->resolveId($request->input('vst_area_id') ?? $request->input('cont_location')),
                'vst_unit_id' => $this->resolveId($request->input('vst_unit_id') ?? $request->input('cont_unit')),
                'vst_dept_id' => $this->resolveId($request->input('vst_dept_id') ?? $request->input('cont_dept')),
            ]);

            $rules = [
                'vst_comp_id' => 'required',
                'vst_area_id' => 'required',
                'vst_unit_id' => 'required',
                'vst_dept_id' => 'required',
            ];
            if ($appStatus !== 0) {
                $rules['vst_conducted_by'] = 'required|string';
                $rules['vst_venue_desc'] = 'required|string';
                $rules['vst_induction_desc'] = 'required|string';
            }

            $validator = Validator::make($merged, $rules);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $uniqueId = $this->generateUniqueCode($this->visitor, 'vst_auto_id', 'HSE-VIF-', $merged['vst_unit_id'], true);

            $record = $this->visitor->create([
                'vst_uni_id' => $uniqueId,
                'vst_reporter_id' => $user->id,
                'vst_reporter_type_id' => $user->role,
                'vst_reporter_desg_id' => $user->designation_id,
                'vst_report_datetime' => !empty($request->vst_report_datetime) ? Carbon::parse($request->vst_report_datetime)->format('Y-m-d H:i:s') : Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
                'vst_comp_id' => $merged['vst_comp_id'],
                'vst_area_id' => $merged['vst_area_id'],
                'vst_unit_id' => $merged['vst_unit_id'],
                'vst_dept_id' => $merged['vst_dept_id'],
                'vst_venue_desc' => $request->vst_venue_desc,
                'vst_induction_desc' => $request->vst_induction_desc,
                'vst_conducted_by' => $request->vst_conducted_by,
                'induction_date' => $this->parseDate($request->induction_date),
                'vst_start_date' => $this->parseDate($request->input('vst_start_date') ?? $request->input('start_date')),
                'vst_end_date' => $this->parseDate($request->input('vst_end_date') ?? $request->input('end_date')),
                'vst_start_time' => $request->input('vst_start_time') ?? $request->input('start_time'),
                'vst_end_time' => $request->input('vst_end_time') ?? $request->input('end_time'),
                'vst_app_status' => $appStatus,
                'created_by' => $user->id,
                'updated_by' => $user->id,
            ]);

            $this->syncVisitorDetails((int) $record->vst_auto_id, (int) $user->id, $request, false);

            return response()->json([
                'status' => true,
                'message' => __('common.created_success_msg'),
                'data' => $record,
            ], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function visitorView($id)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $resolvedId = $this->resolveId($id);
            $record = $this->baseJoinedQuery($this->visitor, TRNG_VISITOR_FLOW_SEE, $this->visitorCols())
                ->where(TRNG_VISITOR_FLOW_SEE . '.vst_auto_id', $resolvedId)
                ->where(TRNG_VISITOR_FLOW_SEE . '.vst_status', '1')
                ->where(TRNG_VISITOR_FLOW_SEE . '.trash', 'NO')
                ->first();

            if (!$record) {
                return response()->json(['status' => false, 'message' => 'Visitor induction not found'], 404);
            }

            $status = $this->computeStatus($record->vst_app_status, $record->vst_start_date, $record->vst_end_date, null, false, 'visitor_status');
            $record->status_code = $status['status_code'];
            $record->status_label = $status['status_label'];
            $record->status_text = $status['status_text'];
            $record->is_edit = $status['is_edit'];

            $visitorDetails = $this->visitor_details->where('fk_visitor_id', $resolvedId)
                ->where('status', '1')
                ->where('trash', 'NO')
                ->get();

            return response()->json([
                'status' => true,
                'message' => 'Visitor induction fetched successfully',
                'data' => [
                    'visitorData' => $record,
                    'reporter_name' => getUsername($record->vst_reporter_id),
                    'reporter_designation' => getUserdesignation($record->vst_reporter_id),
                    'visitorDetails' => $visitorDetails,
                    'visitor_allowance' => config('visitor_allowance'),
                ]
            ], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function visitorEdit($id)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $resolvedId = $this->resolveId($id);
            $record = $this->visitor->where('vst_auto_id', $resolvedId)
                ->where('vst_status', '1')
                ->where('trash', 'NO')
                ->first();
            if (!$record) {
                return response()->json(['status' => false, 'message' => 'Visitor induction not found'], 404);
            }

            $visitorDetails = $this->visitor_details->where('fk_visitor_id', $resolvedId)
                ->where('status', '1')
                ->where('trash', 'NO')
                ->get();
            $status = $this->computeStatus($record->vst_app_status, $record->vst_start_date, $record->vst_end_date, null, false, 'visitor_status');

            return response()->json([
                'status' => true,
                'message' => 'Visitor induction edit data fetched successfully',
                'data' => [
                    'visitorData' => $record,
                    'status_code' => $status['status_code'],
                    'status_text' => $status['status_text'],
                    'is_edit' => $status['is_edit'],
                    'visitorDetails' => $visitorDetails,
                    'visitor_allowance' => config('visitor_allowance'),
                    'companyList' => $this->company->select('id', 'company_name')->where('status', '1')->where('trash', 'NO')->get(),
                    'locationList' => $this->location->select('id', 'location_name')->where('status', '1')->where('trash', 'NO')->get(),
                    'unitList' => $this->unit->select('id', 'unit_name')->where('status', '1')->where('trash', 'NO')->get(),
                    'departmentList' => $this->department->select('id', 'department_name')->where('status', '1')->where('trash', 'NO')->get(),
                    'ppeList' => $this->ppe->select('id', 'ppe')->where('ppe_status', '1')->where('trash', 'NO')->get(),
                ]
            ], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function visitorUpdate(Request $request, $id)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $resolvedId = $this->resolveId($id);
            $record = $this->visitor->where('vst_auto_id', $resolvedId)
                ->where('vst_status', '1')
                ->where('trash', 'NO')
                ->first();
            if (!$record) {
                return response()->json(['status' => false, 'message' => 'Visitor induction not found'], 404);
            }

            $currentStatus = $this->computeStatus($record->vst_app_status, $record->vst_start_date, $record->vst_end_date, null, false, 'visitor_status');
            if ($currentStatus['is_edit'] === 0) {
                return response()->json(['status' => false, 'message' => 'Completed visitor induction cannot be edited'], 422);
            }

            $appStatus = (int) ($request->input('action_type') ?? $request->input('vst_app_status') ?? $record->vst_app_status ?? 1);
            $merged = array_merge($request->all(), [
                'vst_comp_id' => $this->resolveId($request->input('vst_comp_id') ?? $request->input('cont_company') ?? $record->vst_comp_id),
                'vst_area_id' => $this->resolveId($request->input('vst_area_id') ?? $request->input('cont_location') ?? $record->vst_area_id),
                'vst_unit_id' => $this->resolveId($request->input('vst_unit_id') ?? $request->input('cont_unit') ?? $record->vst_unit_id),
                'vst_dept_id' => $this->resolveId($request->input('vst_dept_id') ?? $request->input('cont_dept') ?? $record->vst_dept_id),
                'vst_conducted_by' => $request->input('vst_conducted_by', $record->vst_conducted_by),
                'vst_venue_desc' => $request->input('vst_venue_desc', $record->vst_venue_desc),
                'vst_induction_desc' => $request->input('vst_induction_desc', $record->vst_induction_desc),
            ]);

            $rules = [
                'vst_comp_id' => 'required',
                'vst_area_id' => 'required',
                'vst_unit_id' => 'required',
                'vst_dept_id' => 'required',
            ];
            if ($appStatus !== 0) {
                $rules['vst_conducted_by'] = 'required|string';
                $rules['vst_venue_desc'] = 'required|string';
                $rules['vst_induction_desc'] = 'required|string';
            }

            $validator = Validator::make($merged, $rules);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $startDateInput = $request->input('vst_start_date') ?? $request->input('start_date');
            $endDateInput = $request->input('vst_end_date') ?? $request->input('end_date');

            $record->update([
                'vst_comp_id' => $merged['vst_comp_id'],
                'vst_area_id' => $merged['vst_area_id'],
                'vst_unit_id' => $merged['vst_unit_id'],
                'vst_dept_id' => $merged['vst_dept_id'],
                'vst_venue_desc' => $merged['vst_venue_desc'],
                'vst_induction_desc' => $merged['vst_induction_desc'],
                'vst_conducted_by' => $merged['vst_conducted_by'],
                'induction_date' => $request->has('induction_date') ? $this->parseDate($request->induction_date) : $record->induction_date,
                'vst_start_date' => $startDateInput !== null ? $this->parseDate($startDateInput) : $record->vst_start_date,
                'vst_end_date' => $endDateInput !== null ? $this->parseDate($endDateInput) : $record->vst_end_date,
                'vst_start_time' => $request->input('vst_start_time') ?? $request->input('start_time') ?? $record->vst_start_time,
                'vst_end_time' => $request->input('vst_end_time') ?? $request->input('end_time') ?? $record->vst_end_time,
                'vst_app_status' => $appStatus,
                'updated_by' => $user->id,
            ]);

            if ($request->has('visitors') || $request->has('vst_name') || $request->has('deletedId')) {
                $this->syncVisitorDetails((int) $resolvedId, (int) $user->id, $request, true);
            }

            return response()->json([
                'status' => true,
                'message' => __('common.updated_success_msg'),
                'data' => $this->visitor->find($resolvedId),
            ], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function visitorDelete(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $id = $this->resolveId($request->id);
            $validator = Validator::make(['id' => $id], ['id' => 'required|integer']);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $record = $this->visitor->where('vst_auto_id', $id)->where('trash', 'NO')->first();
            if (!$record) {
                return response()->json(['status' => false, 'message' => 'Visitor induction not found'], 404);
            }

            $this->visitor->where('vst_auto_id', $id)->update([
                'trash' => 'YES',
                'vst_status' => '0',
                'updated_by' => $user->id,
            ]);
            $this->visitor_details->deleterecord($id);

            return response()->json(['status' => true, 'message' => __('training.swal_delete_success_text')], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }
}
