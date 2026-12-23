<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Mail\Document_Management\AssignDocUpdateEmail;
use App\Mail\Document_Management\AssignDocumentEmail;
use App\Mail\Document_Management\ManageDocumentReviewerEmail;
use App\Models\Admin\EmployeeManagement\Employee;
use App\Models\Admin\Master\Company;
use App\Models\Admin\Master\Department;
use App\Models\Admin\Master\Location;
use App\Models\Admin\Master\Unit;
use App\Models\Document_management\AssignStatus;
use App\Models\Document_management\Doc_images;
use App\Models\Document_management\Document_Assign_Model;
use App\Models\Document_management\Document_Manage_App_Model;
use App\Models\Document_management\Document_Manage_Model;
use App\Models\Document_management\Document_Type_Model;
use App\Models\Document_management\StatusMain;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class DocumentApiController extends Controller
{
    private $docType;
    private $docManage;
    private $docManageApp;
    private $docAssign;
    private $docImages;
    private $statusMain;
    private $assignStatus;
    private $company;
    private $location;
    private $unit;
    private $department;
    private $employee;

    public function __construct()
    {
        $this->docType = new Document_Type_Model();
        $this->docManage = new Document_Manage_Model();
        $this->docManageApp = new Document_Manage_App_Model();
        $this->docAssign = new Document_Assign_Model();
        $this->docImages = new Doc_images();
        $this->statusMain = new StatusMain();
        $this->assignStatus = new AssignStatus();
        $this->company = new Company();
        $this->location = new Location();
        $this->unit = new Unit();
        $this->department = new Department();
        $this->employee = new Employee();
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
        if (function_exists('decryptId')) {
            $decoded = decryptId($str);
            if ($decoded !== false && $decoded !== null && $decoded !== '') {
                return (string) $decoded;
            }
        }
        return $str;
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

    private function parseDateTime($value, string $format = 'Y-m-d H:i:s'): string
    {
        if ($value === null || trim((string) $value) === '') {
            return Carbon::now()->setTimezone('Asia/Kolkata')->format($format);
        }
        try {
            return Carbon::parse(trim((string) $value))->format($format);
        } catch (Exception $e) {
            return Carbon::now()->setTimezone('Asia/Kolkata')->format($format);
        }
    }

    private function parseDateBoundary(?string $value, bool $endOfDay = false): ?string
    {
        if ($value === null || trim($value) === '') {
            return null;
        }
        try {
            $dt = Carbon::parse(trim($value));
            return ($endOfDay ? $dt->endOfDay() : $dt->startOfDay())->format('Y-m-d H:i:s');
        } catch (Exception $e) {
            return null;
        }
    }

    /**
     * Send queued email + mobile push notification only (no web notificationSave).
     */
    private function notifyMobileAndEmail($userIds, array $mobileData, $mailable = null): void
    {
        $cleanIds = array_values(array_unique(array_filter(array_map('strval', (array) $userIds), fn($v) => trim($v) !== '')));
        if (empty($cleanIds)) {
            return;
        }

        if ($mailable !== null) {
            $emails = array_values(array_unique(array_filter((array) getMultiUseremail($cleanIds))));
            if (!empty($emails)) {
                Mail::to($emails)->queue($mailable);
            }
        }

        foreach ($cleanIds as $uid) {
            mobilePushNotification($uid, $mobileData);
        }
    }

    private function stageRecipients(string $stage): array
    {
        if (!defined('DOCPERM') || !defined('DOC_STAGE') || !isset(DOC_STAGE[$stage])) {
            return [];
        }
        return (array) getMulEmpIds((array) (DOCPERM[DOC_STAGE[$stage]['role']] ?? []));
    }

    private function stageLogSub(array $approvalTypes, string $alias, string $userCol, string $dateCol, string $nameCol)
    {
        $types = implode(',', array_map('intval', $approvalTypes));
        $approvedType = (int) $approvalTypes[0];

        return DB::table(DOC_APPR_LOG . ' as ' . $alias)
            ->join(
                DB::raw('(SELECT doc_app_fk_id, MAX(doc_app_id) as max_id FROM ' . DOC_APPR_LOG . ' WHERE approval_type_id IN (' . $types . ') AND (trash = "NO" OR trash IS NULL) GROUP BY doc_app_fk_id) as ' . $alias . '_max'),
                $alias . '.doc_app_id',
                '=',
                $alias . '_max.max_id'
            )
            ->leftJoin(MAS_EMP . ' as ' . $alias . '_emp', $alias . '_emp.user_id', '=', $alias . '.approver_log_id')
            ->select(
                $alias . '.doc_app_fk_id',
                DB::raw('CASE WHEN CAST(' . $alias . '.approval_type_id AS UNSIGNED) = ' . $approvedType . ' THEN ' . $alias . '.approver_log_id ELSE NULL END as ' . $userCol),
                DB::raw('CASE WHEN CAST(' . $alias . '.approval_type_id AS UNSIGNED) = ' . $approvedType . ' THEN ' . $alias . '.created_at ELSE NULL END as ' . $dateCol),
                DB::raw('CASE WHEN CAST(' . $alias . '.approval_type_id AS UNSIGNED) = ' . $approvedType . ' THEN ' . $alias . '_emp.emp_name ELSE NULL END as ' . $nameCol)
            );
    }

    private function applyDocumentScope($query, $user): void
    {
        $roleIds = function_exists('getUserRoleId') ? (array) getUserRoleId($user->id) : [(int) ($user->role ?? 0)];
        $permission = defined('DOCPERM') ? DOCPERM : [];
        $hasRole = fn(string $key) => !empty(array_intersect($roleIds, (array) ($permission[$key] ?? [])));

        if (
            (int) ($user->role ?? 0) === 1
            || $hasRole('view_supadmin')
            || $hasRole('view_ad')
            || $hasRole('reviewer')
            || $hasRole('verifier')
            || $hasRole('approve')
        ) {
            return;
        }

        $today = date('Y-m-d');
        $query->where(function ($q) use ($user, $today) {
            $q->where(DOCMT_MAIN_FLOW . '.document_reporter_id', $user->id)
                ->orWhereExists(function ($sub) use ($user, $today) {
                    $sub->select(DB::raw(1))
                        ->from(DOC_MAIN_FLOW . ' as assign')
                        ->whereColumn('assign.doc_assign_docname_id', DOCMT_MAIN_FLOW . '.document_auto_id')
                        ->where('assign.trash', 'NO')
                        ->whereRaw('FIND_IN_SET(?, assign.doc_assign_emp_id)', [$user->id])
                        ->whereDate('assign.doc_assign_end_date', '>=', $today);
                });
        });
    }

    private function applyAssignScope($query, $user): void
    {
        $roleIds = function_exists('getUserRoleId') ? (array) getUserRoleId($user->id) : [(int) ($user->role ?? 0)];
        $permission = defined('PERMIS') ? PERMIS : [];
        $hasRole = fn(string $key) => !empty(array_intersect($roleIds, (array) ($permission[$key] ?? [])));

        if (
            (int) ($user->role ?? 0) === 1
            || $hasRole('view_supadmin')
            || $hasRole('view_ad')
            || $hasRole('view_assigner')
        ) {
            return;
        }

        $today = date('Y-m-d');
        $query->whereRaw('FIND_IN_SET(?, ' . DOC_MAIN_FLOW . '.doc_assign_emp_id)', [$user->id])
            ->whereDate(DOC_MAIN_FLOW . '.doc_assign_end_date', '>=', $today);
    }

    private function formLookups(bool $approvedDocsOnly = false): array
    {
        $statuses = $this->statusMain->select('status_id', 'status_text')->where('status', '1')->orderBy('status_id')->get()
            ->map(function ($item) {
                $item->status_text = trim(strip_tags((string) $item->status_text));
                return $item;
            });

        $assignStatuses = $this->assignStatus->select('status_id', 'status_text')->where('status', '1')->get()
            ->map(function ($item) {
                $item->status_text = trim(strip_tags((string) $item->status_text));
                return $item;
            });

        $data = [
            'companyList' => $this->company->where('trash', 'NO')->where('status', '1')->get(['id', 'company_name']),
            'locationList' => $this->location->where('trash', 'NO')->where('status', '1')->get(['id', 'company_id', 'location_name']),
            'unitList' => $this->unit->where('trash', 'NO')->where('status', '1')->get(['id', 'company_id', 'location_id', 'unit_name']),
            'departmentList' => $this->department->where('trash', 'NO')->where('status', '1')->get(['id', 'company_id', 'location_id', 'unit_id', 'department_name']),
            'documentTypes' => $this->docType->where('trash', 'NO')->where('doc_document_status', '1')->get(['doc_document_id', 'doc_un_id', 'doc_document_type']),
            'documentStatuses' => $statuses,
        ];

        if ($approvedDocsOnly) {
            $data['documents'] = $this->docManage
                ->where('trash', 'NO')
                ->where('document_status', '1')
                ->where('document_appr_status', (string) DOC_STATUS['APPROVED'])
                ->get(['document_auto_id', 'document_id', 'document_doc_name', 'document_doc_type']);
            $data['employees'] = $this->employee->select('user_id', 'emp_name', 'department')->where('trash', 'NO')->where('status', '2')->get();
            $data['assignStatuses'] = $assignStatuses;
        }

        return $data;
    }

    private function baseDocumentQuery()
    {
        $logType = DOC_LOG_TYPE;
        $revSub = $this->stageLogSub([$logType['REVIEWER_APPROVED'], $logType['REVIEWER_REJECTED']], 'rl', 'rev_user_id', 'review_datetime', 'reviewed_by');
        $verSub = $this->stageLogSub([$logType['VERIFIER_APPROVED'], $logType['VERIFIER_REJECTED']], 'vl', 'ver_user_id', 'verifier_datetime', 'verified_by');
        $appSub = $this->stageLogSub([$logType['APPROVER_APPROVED'], $logType['APPROVER_REJECTED']], 'al', 'app_user_id', 'approve_datetime', 'approved_by');

        return DB::table(DOCMT_MAIN_FLOW)
            ->select(
                DOCMT_MAIN_FLOW . '.*',
                DB::raw("CASE WHEN " . COMP . ".status = 0 THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
                DB::raw("CASE WHEN " . LOC . ".status = 0 THEN NULL ELSE " . LOC . ".location_name END AS location_name"),
                DB::raw("CASE WHEN " . UNT . ".status = 0 THEN NULL ELSE " . UNT . ".unit_name END AS unit_name"),
                DB::raw("CASE WHEN " . DEPT . ".status = 0 THEN NULL ELSE " . DEPT . ".department_name END AS department_name"),
                DB::raw("CASE WHEN " . DOC_TYP_MAS . ".doc_document_status = '0' THEN NULL ELSE " . DOC_TYP_MAS . ".doc_document_type END AS doc_document_type"),
                DB::raw("CASE WHEN " . MAS_EMP . ".status = '0' THEN NULL ELSE " . MAS_EMP . ".emp_name END AS emp_name"),
                'rev_log.rev_user_id',
                'rev_log.reviewed_by',
                'rev_log.review_datetime',
                'ver_log.ver_user_id',
                'ver_log.verified_by',
                'ver_log.verifier_datetime',
                'app_log.app_user_id',
                'app_log.approved_by',
                'app_log.approve_datetime'
            )
            ->leftJoin(MAS_EMP, DOCMT_MAIN_FLOW . '.document_reporter_id', '=', MAS_EMP . '.user_id')
            ->leftJoin(COMP, DOCMT_MAIN_FLOW . '.document_comp_id', '=', COMP . '.id')
            ->leftJoin(LOC, DOCMT_MAIN_FLOW . '.document_spec_loc_id', '=', LOC . '.id')
            ->leftJoin(DEPT, DOCMT_MAIN_FLOW . '.document_dept_id', '=', DEPT . '.id')
            ->leftJoin(UNT, DOCMT_MAIN_FLOW . '.document_plant_id', '=', UNT . '.id')
            ->leftJoin(DOC_TYP_MAS, DOCMT_MAIN_FLOW . '.document_doc_type', '=', DOC_TYP_MAS . '.doc_document_id')
            ->leftJoinSub($revSub, 'rev_log', 'rev_log.doc_app_fk_id', '=', DOCMT_MAIN_FLOW . '.document_auto_id')
            ->leftJoinSub($verSub, 'ver_log', 'ver_log.doc_app_fk_id', '=', DOCMT_MAIN_FLOW . '.document_auto_id')
            ->leftJoinSub($appSub, 'app_log', 'app_log.doc_app_fk_id', '=', DOCMT_MAIN_FLOW . '.document_auto_id')
            ->where(DOCMT_MAIN_FLOW . '.trash', 'NO')
            ->where(DOCMT_MAIN_FLOW . '.document_status', '1');
    }

    private function formatDocumentRow(object $row): object
    {
        $row->status_text = function_exists('getDocStatus')
            ? trim(strip_tags((string) getDocStatus($row->document_appr_status)))
            : (string) $row->document_appr_status;
        $row->reviewed_by = !empty($row->reviewed_by) ? $row->reviewed_by : '-';
        $row->verified_by = !empty($row->verified_by) ? $row->verified_by : '-';
        $row->approved_by = !empty($row->approved_by) ? $row->approved_by : '-';
        return $row;
    }

    private function baseAssignQuery()
    {
        return DB::table(DOC_MAIN_FLOW)
            ->select(
                DOC_MAIN_FLOW . '.*',
                DB::raw("CASE WHEN " . COMP . ".status = 0 THEN NULL ELSE " . COMP . ".company_name END AS company_name"),
                DB::raw("CASE WHEN " . LOC . ".status = 0 THEN NULL ELSE " . LOC . ".location_name END AS location_name"),
                DB::raw("CASE WHEN " . UNT . ".status = 0 THEN NULL ELSE " . UNT . ".unit_name END AS unit_name"),
                DB::raw("CASE WHEN " . DEPT . ".status = 0 THEN NULL ELSE " . DEPT . ".department_name END AS department_name"),
                DB::raw("CASE WHEN " . DOC_TYP_MAS . ".doc_document_status = '0' THEN NULL ELSE " . DOC_TYP_MAS . ".doc_document_type END AS doc_document_type"),
                DB::raw("CASE WHEN " . MAS_EMP . ".status = '0' THEN NULL ELSE " . MAS_EMP . ".emp_name END AS emp_name"),
                DB::raw("CASE WHEN " . DOCMT_MAIN_FLOW . ".document_status = '0' THEN NULL ELSE " . DOCMT_MAIN_FLOW . ".document_doc_name END AS doc_name")
            )
            ->leftJoin(MAS_EMP, DOC_MAIN_FLOW . '.doc_assign_reporter_id', '=', MAS_EMP . '.user_id')
            ->leftJoin(COMP, DOC_MAIN_FLOW . '.doc_assign_comp_id', '=', COMP . '.id')
            ->leftJoin(LOC, DOC_MAIN_FLOW . '.doc_assign_spec_loc_id', '=', LOC . '.id')
            ->leftJoin(DEPT, DOC_MAIN_FLOW . '.doc_assign_dept_id', '=', DEPT . '.id')
            ->leftJoin(UNT, DOC_MAIN_FLOW . '.doc_assign_plant_id', '=', UNT . '.id')
            ->leftJoin(DOC_TYP_MAS, DOC_MAIN_FLOW . '.doc_assign_doctype_id', '=', DOC_TYP_MAS . '.doc_document_id')
            ->leftJoin(DOCMT_MAIN_FLOW, DOC_MAIN_FLOW . '.doc_assign_docname_id', '=', DOCMT_MAIN_FLOW . '.document_auto_id')
            ->where(DOC_MAIN_FLOW . '.trash', 'NO')
            ->where(DOC_MAIN_FLOW . '.doc_assign_status', '1');
    }

    private function formatAssignRow(object $row): object
    {
        $today = date('Y-m-d');
        $isExpired = !empty($row->doc_assign_end_date)
            && strtotime((string) $row->doc_assign_end_date) < strtotime($today)
            && (string) $row->doc_assign_app_status === '1';

        if ($isExpired) {
            $row->status_text = trim(strip_tags((string) __('document.expired')));
        } else {
            $row->status_text = function_exists('getAssStatus')
                ? trim(strip_tags((string) getAssStatus($row->doc_assign_app_status)))
                : (string) $row->doc_assign_app_status;
        }
        $row->is_expired = $isExpired;

        $empIds = array_values(array_filter(array_map('trim', explode(',', (string) ($row->doc_assign_emp_id ?? '')))));
        $row->assigned_employees = empty($empIds)
            ? []
            : $this->employee->select('user_id', 'emp_name')->whereIn('user_id', $empIds)->get();

        return $row;
    }

    private function generateCode(string $prefix, ?string $locId, ?string $unitId, string $table, string $pk): string
    {
        $locName = ($locId && function_exists('getLocationname')) ? (string) getLocationname($locId) : 'NA';
        $unitName = ($unitId && function_exists('getUnitname')) ? (string) getUnitname($unitId) : 'N';
        $areaLetters = strtoupper(substr(preg_replace('/\s+/', '', $locName) ?: 'NA', 0, 2));
        $unitLetter = strtoupper(substr(preg_replace('/\s+/', '', $unitName) ?: 'N', 0, 1));
        $lastId = (int) DB::table($table)->max($pk);
        $formattedId = str_pad((string) ($lastId + 1), 4, '0', STR_PAD_LEFT);
        return $prefix . $areaLetters . $unitLetter . $formattedId;
    }

    private function saveDocumentFiles(Request $request, int $documentId, bool $allowUpdate = false): void
    {
        $files = $request->file('useeafterfix');
        if (empty($files)) {
            return;
        }
        if (!is_array($files)) {
            $files = [$files];
        }

        $destinationPath = storage_path('app/public/manage_document/');
        if (!File::exists($destinationPath)) {
            File::makeDirectory($destinationPath, 0777, true, true);
        }

        $docFilePaths = $request->input('doc_file_paths', []);
        foreach ($files as $index => $file) {
            if (!$file || !$file->isValid()) {
                continue;
            }
            $fileExt = $file->getClientOriginalExtension();
            $fileName = Str::uuid()->toString() . ($fileExt ? '.' . $fileExt : '');
            $fileSize = $file->getSize();
            $fileType = $file->getMimeType();
            $file->move($destinationPath, $fileName);
            $filePath = 'storage/manage_document/' . $fileName;

            if ($allowUpdate && !empty($docFilePaths[$index])) {
                $this->docImages->updates($documentId, $docFilePaths[$index], $fileName, $fileExt, $fileSize, $filePath, $fileType);
            } else {
                $this->docImages->store_image($documentId, $fileName, $fileExt, $fileSize, $filePath, $fileType);
            }
        }
    }

    private function buildManageDocMailDetails(object $docdata, ?object $documentType = null): array
    {
        $documentType = $documentType ?: $this->docType->find($docdata->document_doc_type);
        return [
            'document_id' => $docdata->document_id ?? '',
            'document_name' => $docdata->document_doc_name ?? '-',
            'document_reporter_id' => $docdata->document_reporter_id ?? null,
            'document_reporter_desg_id' => $docdata->document_reporter_desg_id ?? null,
            'document_report_datetime' => $docdata->document_report_datetime ?? null,
            'document_comp_id' => $docdata->document_comp_id ?? null,
            'document_plant_id' => $docdata->document_plant_id ?? null,
            'document_spec_loc_id' => $docdata->document_spec_loc_id ?? null,
            'document_dept_id' => $docdata->document_dept_id ?? null,
            'document_doc_type' => $documentType->doc_document_type ?? '-',
            'document_type_name' => $documentType->doc_document_type ?? '-',
            'document_appr_status' => $docdata->document_appr_status ?? DOC_STATUS['WAITING_REVIEWER'],
            'status_label' => function_exists('getDocStatus') ? strip_tags((string) getDocStatus($docdata->document_appr_status ?? null)) : '',
            'stage_label' => __('common.reviewer'),
            'action_by' => Auth::id(),
            'approver_log_id' => Auth::id(),
            'action_datetime' => now(),
            'remarks' => '',
            'doc_appr_desc' => '',
            'created_at' => $documentType->created_at ?? ($docdata->created_at ?? now()),
            'updated_at' => $docdata->updated_at ?? now(),
        ];
    }

    // ==================== MANAGE DOCUMENTS ====================

    public function add()
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            return response()->json([
                'status' => true,
                'message' => 'Document form data fetched successfully',
                'data' => array_merge([
                    'reporter_id' => $user->id,
                    'reporter_name' => function_exists('getUsername') ? getUsername($user->id) : trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? '')),
                    'reporter_designation' => function_exists('getUserdesignation') ? getUserdesignation($user->designation_id) : null,
                    'currentDateTime' => Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
                ], $this->formLookups(false)),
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

            $query = $this->baseDocumentQuery();
            $this->applyDocumentScope($query, $user);

            $compId = $this->resolveId($request->input('document_comp_id') ?? $request->input('cont_company') ?? $request->input('company_id'));
            $locId = $this->resolveId($request->input('document_spec_loc_id') ?? $request->input('cont_location') ?? $request->input('location_id'));
            $unitId = $this->resolveId($request->input('document_plant_id') ?? $request->input('cont_unit') ?? $request->input('unit_id'));
            $deptId = $this->resolveId($request->input('document_dept_id') ?? $request->input('cont_dept') ?? $request->input('department_id'));
            $typeId = $this->resolveId($request->input('document_doc_type'));
            $status = $request->input('document_appr_status');
            $reviewerId = $this->resolveId($request->input('reviewer_id'));
            $verifierId = $this->resolveId($request->input('verifier_id'));
            $approverId = $this->resolveId($request->input('approver_id'));

            if ($compId !== null && $compId !== '') {
                $query->where(DOCMT_MAIN_FLOW . '.document_comp_id', $compId);
            }
            if ($locId !== null && $locId !== '') {
                $query->where(DOCMT_MAIN_FLOW . '.document_spec_loc_id', $locId);
            }
            if ($unitId !== null && $unitId !== '') {
                $query->where(DOCMT_MAIN_FLOW . '.document_plant_id', $unitId);
            }
            if ($deptId !== null && $deptId !== '') {
                $query->where(DOCMT_MAIN_FLOW . '.document_dept_id', $deptId);
            }
            if ($typeId !== null && $typeId !== '') {
                $query->where(DOCMT_MAIN_FLOW . '.document_doc_type', $typeId);
            }
            if ($status !== null && $status !== '') {
                $query->where(DOCMT_MAIN_FLOW . '.document_appr_status', $this->resolveId($status));
            }
            if ($reviewerId !== null && $reviewerId !== '') {
                $query->where('rev_log.rev_user_id', $reviewerId);
            }
            if ($verifierId !== null && $verifierId !== '') {
                $query->where('ver_log.ver_user_id', $verifierId);
            }
            if ($approverId !== null && $approverId !== '') {
                $query->where('app_log.app_user_id', $approverId);
            }

            $fromDate = $this->parseDateBoundary($request->input('from_date') ?? $request->input('start_date'), false);
            $toDate = $this->parseDateBoundary($request->input('to_date') ?? $request->input('end_date'), true);
            if ($fromDate !== null && $toDate !== null) {
                $query->whereBetween(DOCMT_MAIN_FLOW . '.created_at', [$fromDate, $toDate]);
            } elseif ($fromDate !== null) {
                $query->where(DOCMT_MAIN_FLOW . '.created_at', '>=', $fromDate);
            } elseif ($toDate !== null) {
                $query->where(DOCMT_MAIN_FLOW . '.created_at', '<=', $toDate);
            }

            if ($request->filled('search')) {
                $search = trim((string) $request->input('search'));
                $query->where(function ($q) use ($search) {
                    $q->where(DOCMT_MAIN_FLOW . '.document_id', 'LIKE', "%{$search}%")
                        ->orWhere(DOCMT_MAIN_FLOW . '.document_doc_name', 'LIKE', "%{$search}%")
                        ->orWhere(COMP . '.company_name', 'LIKE', "%{$search}%")
                        ->orWhere(DOC_TYP_MAS . '.doc_document_type', 'LIKE', "%{$search}%")
                        ->orWhere(MAS_EMP . '.emp_name', 'LIKE', "%{$search}%");
                });
            }

            $list = $query->orderBy(DOCMT_MAIN_FLOW . '.document_auto_id', 'DESC')
                ->get()
                ->map(fn($row) => $this->formatDocumentRow($row));

            return response()->json([
                'status' => true,
                'message' => 'Document list fetched successfully',
                'count' => $list->count(),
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

            $compId = $this->resolveId($request->input('document_comp_id') ?? $request->input('cont_company') ?? $request->input('company_id'));
            $locId = $this->resolveId($request->input('document_spec_loc_id') ?? $request->input('cont_location') ?? $request->input('location_id'));
            $unitId = $this->resolveId($request->input('document_plant_id') ?? $request->input('cont_unit') ?? $request->input('unit_id'));
            $deptId = $this->resolveId($request->input('document_dept_id') ?? $request->input('cont_dept') ?? $request->input('department_id'));
            $typeId = $this->resolveId($request->input('document_doc_type'));
            $docName = $request->input('document_doc_name');

            $validator = Validator::make([
                'document_comp_id' => $compId,
                'document_spec_loc_id' => $locId,
                'document_plant_id' => $unitId,
                'document_dept_id' => $deptId,
                'document_doc_type' => $typeId,
                'document_doc_name' => $docName,
            ], [
                'document_comp_id' => 'required',
                'document_spec_loc_id' => 'required',
                'document_plant_id' => 'required',
                'document_dept_id' => 'required',
                'document_doc_type' => 'required',
                'document_doc_name' => 'required|string',
            ]);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $apprStatus = $request->input('document_appr_status') ?? $request->input('action_type') ?? DOC_STATUS['WAITING_REVIEWER'];
            $docCode = $request->input('document_id') ?: $this->generateCode('DOC-MAN', $locId, $unitId, DOCMT_MAIN_FLOW, 'document_auto_id');

            $record = $this->docManage->create([
                'document_id' => $docCode,
                'document_reporter_id' => $user->id,
                'document_reporter_type_id' => $user->role,
                'document_reporter_desg_id' => $user->designation_id,
                'document_report_datetime' => $this->parseDateTime($request->input('document_report_datetime') ?? $request->input('reported_date')),
                'document_comp_id' => $compId,
                'document_plant_id' => $unitId,
                'document_spec_loc_id' => $locId,
                'document_dept_id' => $deptId,
                'document_doc_type' => $typeId,
                'document_doc_name' => $docName,
                'document_date_of_doc' => $this->parseDate($request->input('document_date_of_doc')),
                'document_desc' => $request->input('document_desc'),
                'document_new_doc' => $request->input('document_new_doc'),
                'document_appr_status' => (int) $apprStatus,
                'document_status' => '1',
                'trash' => 'NO',
                'created_by' => $user->id,
            ]);

            $this->saveDocumentFiles($request, (int) $record->document_auto_id, false);

            if ((int) $apprStatus !== DOC_STATUS['DRAFT']) {
                $docType = $this->docType->find($record->document_doc_type);
                $details = $this->buildManageDocMailDetails($record, $docType);
                $body = (function_exists('getUsername') ? getUsername($record->document_reporter_id) : 'User')
                    . __('document.has_created_new_document')
                    . (function_exists('displaydateformat') ? displaydateformat($docType->created_at ?? $record->created_at ?? now()) : '')
                    . __('document.and_reported_date_time')
                    . (function_exists('Displaydatetimeformat') ? Displaydatetimeformat($record->document_report_datetime) : $record->document_report_datetime);

                $this->notifyMobileAndEmail(
                    $this->stageRecipients('reviewer'),
                    [
                        'title' => __('document.notif_waiting_reviewer_approval'),
                        'message' => $body,
                        'module' => 1,
                        'document_auto_id' => $record->document_auto_id,
                    ],
                    new ManageDocumentReviewerEmail($details)
                );
            }

            $created = $this->baseDocumentQuery()
                ->where(DOCMT_MAIN_FLOW . '.document_auto_id', $record->document_auto_id)
                ->first();

            return response()->json([
                'status' => true,
                'message' => 'Document created successfully',
                'data' => $created ? $this->formatDocumentRow($created) : $record,
                'images' => $this->docImages->view($record->document_auto_id),
            ], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function view($id)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $resolvedId = $this->resolveId($id);
            $query = $this->baseDocumentQuery()
                ->where(DOCMT_MAIN_FLOW . '.document_auto_id', $resolvedId);
            $this->applyDocumentScope($query, $user);
            $record = $query->first();

            if (!$record) {
                return response()->json(['status' => false, 'message' => 'Document not found'], 404);
            }

            $approvals = $this->docManageApp->Documentapproval_data((int) $resolvedId);
            $type = DOC_LOG_TYPE;

            return response()->json([
                'status' => true,
                'message' => 'Document details fetched successfully',
                'data' => [
                    'record' => $this->formatDocumentRow($record),
                    'images' => $this->docImages->view($resolvedId),
                    'action_images' => $this->docImages->actionimg($resolvedId),
                    'approvals' => $approvals,
                    'reviewer_logs' => $approvals->filter(fn($l) => in_array((int) $l->approval_type_id, [$type['REVIEWER_APPROVED'], $type['REVIEWER_REJECTED']], true))->values(),
                    'verifier_logs' => $approvals->filter(fn($l) => in_array((int) $l->approval_type_id, [$type['VERIFIER_APPROVED'], $type['VERIFIER_REJECTED']], true))->values(),
                    'approver_logs' => $approvals->filter(fn($l) => in_array((int) $l->approval_type_id, [$type['APPROVER_APPROVED'], $type['APPROVER_REJECTED']], true))->values(),
                ],
            ], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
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
            $query = $this->baseDocumentQuery()
                ->where(DOCMT_MAIN_FLOW . '.document_auto_id', $resolvedId);
            $this->applyDocumentScope($query, $user);
            $record = $query->first();

            if (!$record) {
                return response()->json(['status' => false, 'message' => 'Document not found'], 404);
            }

            return response()->json([
                'status' => true,
                'message' => 'Document edit data fetched successfully',
                'data' => array_merge([
                    'record' => $this->formatDocumentRow($record),
                    'images' => $this->docImages->where('fk_document_main_id', $resolvedId)->get(['document_att_id', 'document_file_path']),
                ], $this->formLookups(false)),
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
            $record = $this->docManage
                ->where('document_auto_id', $resolvedId)
                ->where('trash', 'NO')
                ->where('document_status', '1')
                ->first();
            if (!$record) {
                return response()->json(['status' => false, 'message' => 'Document not found'], 404);
            }

            $updateData = ['updated_by' => $user->id];
            $idFields = [
                'document_comp_id' => $request->input('document_comp_id') ?? $request->input('cont_company') ?? $request->input('company_id'),
                'document_plant_id' => $request->input('document_plant_id') ?? $request->input('cont_unit') ?? $request->input('unit_id'),
                'document_spec_loc_id' => $request->input('document_spec_loc_id') ?? $request->input('cont_location') ?? $request->input('location_id'),
                'document_dept_id' => $request->input('document_dept_id') ?? $request->input('cont_dept') ?? $request->input('department_id'),
                'document_doc_type' => $request->input('document_doc_type'),
            ];
            foreach ($idFields as $col => $val) {
                if ($val !== null && $val !== '') {
                    $updateData[$col] = $this->resolveId($val);
                }
            }

            foreach (['document_doc_name', 'document_desc', 'document_new_doc', 'doc_appr_desc', 'document_status'] as $field) {
                if ($request->has($field)) {
                    $updateData[$field] = $request->input($field);
                }
            }
            if ($request->filled('document_date_of_doc')) {
                $updateData['document_date_of_doc'] = $this->parseDate($request->input('document_date_of_doc'));
            }

            $apprStatusInput = $request->input('document_appr_status') ?? $request->input('action_type');
            if ($apprStatusInput !== null && $apprStatusInput !== '') {
                $updateData['document_appr_status'] = (int) $apprStatusInput;
            }

            $this->docManage->where('document_auto_id', $resolvedId)->update($updateData);
            $this->saveDocumentFiles($request, (int) $resolvedId, true);

            $updatedModel = $this->docManage->find($resolvedId);
            if ($apprStatusInput !== null && (int) $apprStatusInput !== DOC_STATUS['DRAFT'] && $updatedModel) {
                $docType = $this->docType->find($updatedModel->document_doc_type);
                $details = $this->buildManageDocMailDetails($updatedModel, $docType);
                $body = (function_exists('getUsername') ? getUsername($updatedModel->document_reporter_id) : 'User')
                    . __('document.has_created_new_document')
                    . (function_exists('displaydateformat') ? displaydateformat($updatedModel->updated_at ?? now()) : '')
                    . __('document.and_reported_date_time')
                    . (function_exists('Displaydatetimeformat') ? Displaydatetimeformat($updatedModel->document_report_datetime) : $updatedModel->document_report_datetime);

                $this->notifyMobileAndEmail(
                    $this->stageRecipients('reviewer'),
                    [
                        'title' => __('document.notif_waiting_reviewer_approval'),
                        'message' => $body,
                        'module' => 1,
                        'document_auto_id' => $updatedModel->document_auto_id,
                    ],
                    new ManageDocumentReviewerEmail($details)
                );
            }

            $updated = $this->baseDocumentQuery()
                ->where(DOCMT_MAIN_FLOW . '.document_auto_id', $resolvedId)
                ->first();

            return response()->json([
                'status' => true,
                'message' => 'Document updated successfully',
                'data' => $updated ? $this->formatDocumentRow($updated) : $updatedModel,
                'images' => $this->docImages->view($resolvedId),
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

            $resolvedId = $this->resolveId($request->input('id'));
            $validator = Validator::make(['id' => $resolvedId], ['id' => 'required|integer']);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $record = $this->docManage->where('document_auto_id', $resolvedId)->where('trash', 'NO')->first();
            if (!$record) {
                return response()->json(['status' => false, 'message' => 'Document not found'], 404);
            }

            $this->docManage->where('document_auto_id', $resolvedId)->update([
                'trash' => 'YES',
                'document_status' => '0',
                'updated_by' => $user->id,
            ]);

            return response()->json(['status' => true, 'message' => 'Document deleted successfully'], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    // ==================== ASSIGN DOCUMENTS ====================

    public function assignAdd()
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            return response()->json([
                'status' => true,
                'message' => 'Assign document form data fetched successfully',
                'data' => array_merge([
                    'reporter_id' => $user->id,
                    'reporter_name' => function_exists('getUsername') ? getUsername($user->id) : trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? '')),
                    'reporter_designation' => function_exists('getUserdesignation') ? getUserdesignation($user->designation_id) : null,
                    'currentDateTime' => Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
                ], $this->formLookups(true)),
            ], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function assignList(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $query = $this->baseAssignQuery();
            $this->applyAssignScope($query, $user);

            $compId = $this->resolveId($request->input('doc_assign_comp_id') ?? $request->input('cont_company') ?? $request->input('company_id'));
            $locId = $this->resolveId($request->input('doc_assign_spec_loc_id') ?? $request->input('cont_location') ?? $request->input('location_id'));
            $unitId = $this->resolveId($request->input('doc_assign_plant_id') ?? $request->input('cont_unit') ?? $request->input('unit_id'));
            $deptId = $this->resolveId($request->input('doc_assign_dept_id') ?? $request->input('cont_dept') ?? $request->input('department_id'));
            $typeId = $this->resolveId($request->input('doc_assign_doctype_id') ?? $request->input('document_doc_type'));

            if ($compId !== null && $compId !== '') {
                $query->where(DOC_MAIN_FLOW . '.doc_assign_comp_id', $compId);
            }
            if ($locId !== null && $locId !== '') {
                $query->where(DOC_MAIN_FLOW . '.doc_assign_spec_loc_id', $locId);
            }
            if ($unitId !== null && $unitId !== '') {
                $query->where(DOC_MAIN_FLOW . '.doc_assign_plant_id', $unitId);
            }
            if ($deptId !== null && $deptId !== '') {
                $query->where(DOC_MAIN_FLOW . '.doc_assign_dept_id', $deptId);
            }
            if ($typeId !== null && $typeId !== '') {
                $query->where(DOC_MAIN_FLOW . '.doc_assign_doctype_id', $typeId);
            }

            $today = date('Y-m-d');
            if ($request->filled('doc_assign_app_status') || $request->input('doc_assign_app_status') === '0') {
                $st = (string) $request->input('doc_assign_app_status');
                if ($st === '0') {
                    $query->where(DOC_MAIN_FLOW . '.doc_assign_app_status', '0');
                } elseif ($st === '1') {
                    $query->where(DOC_MAIN_FLOW . '.doc_assign_app_status', '1')
                        ->whereDate(DOC_MAIN_FLOW . '.doc_assign_end_date', '>=', $today);
                } elseif ($st === '2') {
                    $query->where(DOC_MAIN_FLOW . '.doc_assign_app_status', '1')
                        ->whereDate(DOC_MAIN_FLOW . '.doc_assign_end_date', '<', $today);
                }
            }

            $fromDate = $this->parseDateBoundary($request->input('from_date') ?? $request->input('start_date'), false);
            $toDate = $this->parseDateBoundary($request->input('to_date') ?? $request->input('end_date'), true);
            if ($fromDate !== null && $toDate !== null) {
                $query->whereBetween(DOC_MAIN_FLOW . '.created_at', [$fromDate, $toDate]);
            } elseif ($fromDate !== null) {
                $query->where(DOC_MAIN_FLOW . '.created_at', '>=', $fromDate);
            } elseif ($toDate !== null) {
                $query->where(DOC_MAIN_FLOW . '.created_at', '<=', $toDate);
            }

            if ($request->filled('search')) {
                $search = trim((string) $request->input('search'));
                $query->where(function ($q) use ($search) {
                    $q->where(DOC_MAIN_FLOW . '.doc_assign_id', 'LIKE', "%{$search}%")
                        ->orWhere(COMP . '.company_name', 'LIKE', "%{$search}%")
                        ->orWhere(DOCMT_MAIN_FLOW . '.document_doc_name', 'LIKE', "%{$search}%")
                        ->orWhere(MAS_EMP . '.emp_name', 'LIKE', "%{$search}%");
                });
            }

            $list = $query->orderBy(DOC_MAIN_FLOW . '.doc_assign_auto_id', 'DESC')
                ->get()
                ->map(fn($row) => $this->formatAssignRow($row));

            return response()->json([
                'status' => true,
                'message' => 'Assigned document list fetched successfully',
                'count' => $list->count(),
                'data' => $list,
            ], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function assignStore(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $compId = $this->resolveId($request->input('doc_assign_comp_id') ?? $request->input('cont_company') ?? $request->input('company_id'));
            $locId = $this->resolveId($request->input('doc_assign_spec_loc_id') ?? $request->input('cont_location') ?? $request->input('location_id'));
            $unitId = $this->resolveId($request->input('doc_assign_plant_id') ?? $request->input('cont_unit') ?? $request->input('unit_id'));
            $deptId = $this->resolveId($request->input('doc_assign_dept_id') ?? $request->input('cont_dept') ?? $request->input('department_id'));
            $typeId = $this->resolveId($request->input('doc_assign_doctype_id'));
            $docId = $this->resolveId($request->input('doc_assign_docname_id'));

            $empInput = $request->input('employee') ?? $request->input('doc_assign_emp_id');
            if (is_array($empInput)) {
                $empIds = array_values(array_filter(array_map(fn($e) => $this->resolveId($e), $empInput)));
                $empCsv = implode(',', $empIds);
            } else {
                $empIds = array_values(array_filter(array_map(fn($e) => $this->resolveId($e), explode(',', (string) $empInput))));
                $empCsv = implode(',', $empIds);
            }

            $validator = Validator::make([
                'doc_assign_comp_id' => $compId,
                'doc_assign_spec_loc_id' => $locId,
                'doc_assign_plant_id' => $unitId,
                'doc_assign_dept_id' => $deptId,
                'doc_assign_docname_id' => $docId,
                'doc_assign_emp_id' => $empCsv,
            ], [
                'doc_assign_comp_id' => 'required',
                'doc_assign_spec_loc_id' => 'required',
                'doc_assign_plant_id' => 'required',
                'doc_assign_dept_id' => 'required',
                'doc_assign_docname_id' => 'required',
                'doc_assign_emp_id' => 'required',
            ]);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $appStatus = $request->input('doc_assign_app_status') ?? $request->input('action_type') ?? '1';
            $assignCode = $request->input('doc_assign_id') ?: $this->generateCode('DOC-ASS', $locId, $unitId, DOC_MAIN_FLOW, 'doc_assign_auto_id');

            $record = $this->docAssign->create([
                'doc_assign_id' => $assignCode,
                'doc_assign_reporter_type_id' => $user->role,
                'doc_assign_reporter_id' => $user->id,
                'doc_assign_reporter_desg_id' => $user->designation_id,
                'doc_assign_report_datetime' => $this->parseDateTime($request->input('doc_assign_report_datetime') ?? $request->input('reported_date')),
                'doc_assign_start_date' => $this->parseDate($request->input('doc_assign_start_date')),
                'doc_assign_end_date' => $this->parseDate($request->input('doc_assign_end_date')),
                'doc_assign_comp_id' => $compId,
                'doc_assign_plant_id' => $unitId,
                'doc_assign_spec_loc_id' => $locId,
                'doc_assign_dept_id' => $deptId,
                'doc_assign_doctype_id' => $typeId,
                'doc_assign_docname_id' => $docId,
                'doc_assign_emp_id' => $empCsv,
                'doc_assign_compliance_status' => $request->input('doc_assign_compliance_status'),
                'doc_reporter_email_id' => $request->input('doc_reporter_email_id'),
                'doc_assign_app_status' => (string) $appStatus,
                'doc_assign_status' => '1',
                'trash' => 'NO',
                'created_by' => $user->id,
            ]);

            if ((string) $appStatus !== '0') {
                $details = [
                    'doc_assign_id' => $record->doc_assign_id,
                    'doc_assign_comp_id' => $record->doc_assign_comp_id,
                    'doc_assign_plant_id' => $record->doc_assign_plant_id,
                    'doc_assign_spec_loc_id' => $record->doc_assign_spec_loc_id,
                    'doc_assign_dept_id' => $record->doc_assign_dept_id,
                    'doc_assign_reporter_desg_id' => $record->doc_assign_reporter_desg_id,
                    'doc_assign_start_date' => $record->doc_assign_start_date,
                    'doc_assign_end_date' => $record->doc_assign_end_date,
                    'doc_assign_emp_id' => $record->doc_assign_emp_id,
                    'doc_assign_reporter_id' => $record->doc_assign_reporter_id,
                    'doc_assign_app_status' => $record->doc_assign_app_status,
                ];

                $emailUsers = array_values(array_unique(array_merge([$record->doc_assign_reporter_id], $empIds)));
                $emails = array_values(array_unique(array_filter((array) getMultiUseremail($emailUsers))));
                if (!empty($emails)) {
                    Mail::to($emails)->queue(new AssignDocumentEmail($details));
                }

                $body = (function_exists('getUsername') ? getUsername($record->doc_assign_reporter_id) : 'User')
                    . __('document.has_been_assigned_document_to')
                    . (function_exists('getUsername') ? getUsername($record->doc_assign_emp_id) : $record->doc_assign_emp_id)
                    . __('document.start_date')
                    . (function_exists('Displaydateformat') && $record->doc_assign_start_date ? Displaydateformat($record->doc_assign_start_date) : ($record->doc_assign_start_date ?? '-'))
                    . __('document.to_end_date')
                    . (function_exists('Displaydateformat') && $record->doc_assign_end_date ? Displaydateformat($record->doc_assign_end_date) : ($record->doc_assign_end_date ?? '-'));

                $this->notifyMobileAndEmail(
                    $empIds,
                    [
                        'title' => __('document.document_has_been_assigned'),
                        'message' => $body,
                        'module' => 1,
                        'doc_assign_auto_id' => $record->doc_assign_auto_id,
                    ],
                    null
                );
            }

            $created = $this->baseAssignQuery()
                ->where(DOC_MAIN_FLOW . '.doc_assign_auto_id', $record->doc_assign_auto_id)
                ->first();

            return response()->json([
                'status' => true,
                'message' => 'Document assigned successfully',
                'data' => $created ? $this->formatAssignRow($created) : $record,
            ], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function assignView($id)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $resolvedId = $this->resolveId($id);
            $query = $this->baseAssignQuery()
                ->where(DOC_MAIN_FLOW . '.doc_assign_auto_id', $resolvedId);
            $this->applyAssignScope($query, $user);
            $record = $query->first();

            if (!$record) {
                return response()->json(['status' => false, 'message' => 'Assigned document not found'], 404);
            }

            return response()->json([
                'status' => true,
                'message' => 'Assigned document details fetched successfully',
                'data' => $this->formatAssignRow($record),
            ], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function assignEdit($id)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $resolvedId = $this->resolveId($id);
            $query = $this->baseAssignQuery()
                ->where(DOC_MAIN_FLOW . '.doc_assign_auto_id', $resolvedId);
            $this->applyAssignScope($query, $user);
            $record = $query->first();

            if (!$record) {
                return response()->json(['status' => false, 'message' => 'Assigned document not found'], 404);
            }

            return response()->json([
                'status' => true,
                'message' => 'Assigned document edit data fetched successfully',
                'data' => array_merge([
                    'record' => $this->formatAssignRow($record),
                ], $this->formLookups(true)),
            ], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function assignUpdate(Request $request, $id)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $resolvedId = $this->resolveId($id);
            $record = $this->docAssign
                ->where('doc_assign_auto_id', $resolvedId)
                ->where('trash', 'NO')
                ->where('doc_assign_status', '1')
                ->first();
            if (!$record) {
                return response()->json(['status' => false, 'message' => 'Assigned document not found'], 404);
            }

            $updateData = ['updated_by' => $user->id];
            $idFields = [
                'doc_assign_comp_id' => $request->input('doc_assign_comp_id') ?? $request->input('cont_company') ?? $request->input('company_id'),
                'doc_assign_plant_id' => $request->input('doc_assign_plant_id') ?? $request->input('cont_unit') ?? $request->input('unit_id'),
                'doc_assign_spec_loc_id' => $request->input('doc_assign_spec_loc_id') ?? $request->input('cont_location') ?? $request->input('location_id'),
                'doc_assign_dept_id' => $request->input('doc_assign_dept_id') ?? $request->input('cont_dept') ?? $request->input('department_id'),
                'doc_assign_doctype_id' => $request->input('doc_assign_doctype_id'),
                'doc_assign_docname_id' => $request->input('doc_assign_docname_id'),
            ];
            foreach ($idFields as $col => $val) {
                if ($val !== null && $val !== '') {
                    $updateData[$col] = $this->resolveId($val);
                }
            }

            if ($request->filled('doc_assign_start_date')) {
                $updateData['doc_assign_start_date'] = $this->parseDate($request->input('doc_assign_start_date'));
            }
            if ($request->filled('doc_assign_end_date')) {
                $updateData['doc_assign_end_date'] = $this->parseDate($request->input('doc_assign_end_date'));
            }
            if ($request->has('doc_assign_compliance_status')) {
                $updateData['doc_assign_compliance_status'] = $request->input('doc_assign_compliance_status');
            }
            if ($request->has('doc_reporter_email_id')) {
                $updateData['doc_reporter_email_id'] = $request->input('doc_reporter_email_id');
            }

            $empIds = [];
            $empInput = $request->input('employee') ?? $request->input('doc_assign_emp_id');
            if ($empInput !== null) {
                if (is_array($empInput)) {
                    $empIds = array_values(array_filter(array_map(fn($e) => $this->resolveId($e), $empInput)));
                } else {
                    $empIds = array_values(array_filter(array_map(fn($e) => $this->resolveId($e), explode(',', (string) $empInput))));
                }
                $updateData['doc_assign_emp_id'] = implode(',', $empIds);
            } else {
                $empIds = array_values(array_filter(array_map('trim', explode(',', (string) ($record->doc_assign_emp_id ?? '')))));
            }

            $appStatusInput = $request->input('doc_assign_app_status') ?? $request->input('action_type');
            if ($appStatusInput !== null && $appStatusInput !== '') {
                $updateData['doc_assign_app_status'] = (string) $appStatusInput;
            }

            $this->docAssign->where('doc_assign_auto_id', $resolvedId)->update($updateData);

            $updatedModel = $this->docAssign->find($resolvedId);
            if ((string) ($appStatusInput ?? $updatedModel->doc_assign_app_status) === '1' && !empty($empIds) && $updatedModel) {
                $docType = $this->docType->find($updatedModel->doc_assign_doctype_id);
                $docManage = $this->docManage->find($updatedModel->doc_assign_docname_id);
                $details = [
                    'doc_assign_id' => $updatedModel->doc_assign_id,
                    'doc_assign_reporter_id' => $updatedModel->doc_assign_reporter_id,
                    'doc_assign_reporter_desg_id' => $updatedModel->doc_assign_reporter_desg_id,
                    'doc_assign_report_datetime' => $updatedModel->doc_assign_report_datetime,
                    'doc_assign_plant_id' => $updatedModel->doc_assign_plant_id,
                    'doc_assign_spec_loc_id' => $updatedModel->doc_assign_spec_loc_id,
                    'doc_assign_dept_id' => $updatedModel->doc_assign_dept_id,
                    'doc_assign_doctype_id' => $docType->doc_document_type ?? '',
                    'doc_assign_docname_id' => $docManage->document_doc_name ?? '',
                    'updated_at' => $docType->updated_at ?? ($updatedModel->updated_at ?? now()),
                ];

                $body = (function_exists('getUsername') ? getUsername($user->id) : 'User')
                    . __('document.has_updated_document_on')
                    . (function_exists('displaydateformat') ? displaydateformat($details['updated_at']) : '')
                    . __('document.reported_date_time')
                    . (function_exists('Displaydatetimeformat') ? Displaydatetimeformat($details['doc_assign_report_datetime']) : $details['doc_assign_report_datetime']);

                $this->notifyMobileAndEmail(
                    $empIds,
                    [
                        'title' => __('document.assign_document_updated'),
                        'message' => $body,
                        'module' => 1,
                        'doc_assign_auto_id' => $updatedModel->doc_assign_auto_id,
                    ],
                    new AssignDocUpdateEmail($details)
                );
            }

            $updated = $this->baseAssignQuery()
                ->where(DOC_MAIN_FLOW . '.doc_assign_auto_id', $resolvedId)
                ->first();

            return response()->json([
                'status' => true,
                'message' => 'Assigned document updated successfully',
                'data' => $updated ? $this->formatAssignRow($updated) : $updatedModel,
            ], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function assignDelete(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $resolvedId = $this->resolveId($request->input('id'));
            $validator = Validator::make(['id' => $resolvedId], ['id' => 'required|integer']);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $record = $this->docAssign->where('doc_assign_auto_id', $resolvedId)->where('trash', 'NO')->first();
            if (!$record) {
                return response()->json(['status' => false, 'message' => 'Assigned document not found'], 404);
            }

            $this->docAssign->where('doc_assign_auto_id', $resolvedId)->update([
                'trash' => 'YES',
                'doc_assign_status' => '0',
                'updated_by' => $user->id,
            ]);

            return response()->json(['status' => true, 'message' => 'Assigned document deleted successfully'], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }
}
