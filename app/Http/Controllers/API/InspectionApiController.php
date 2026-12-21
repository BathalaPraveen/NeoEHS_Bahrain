<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Mail\Inspection\InspectionEmail;
use App\Mail\Inspection\InspectionReviewerEmail;
use App\Models\Admin\EmployeeManagement\Employee;
use App\Models\Admin\EmployeeManagement\EmployeeType;
use App\Models\Admin\Master\Company;
use App\Models\Admin\Master\Department;
use App\Models\Admin\Master\Location;
use App\Models\Admin\Master\Project;
use App\Models\Admin\Master\Unit;
use App\Models\Inspection\Inspection_Category_Model;
use App\Models\Inspection\Inspection_Model;
use App\Models\Inspection\Inspection_SubCategoryData_Model;
use App\Models\Inspection\Monthly\Monthly_Main_Approval_Log;
use App\Models\Inspection\Monthly\Monthly_images;
use App\Models\Inspection\Monthly\Monthly_items_model;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class InspectionApiController extends Controller
{
    private $inspection;
    private $monthly_items;
    private $company;
    private $location;
    private $unit;
    private $department;
    private $EmployeeType;
    private $inspection_category;
    private $employee;
    private $Project;
    private $sub_category_data;
    private $Monthly_images;
    private $Monthly_Main_Approval_Log;

    public function __construct()
    {
        $this->inspection = new Inspection_Model();
        $this->sub_category_data = new Inspection_SubCategoryData_Model();
        $this->monthly_items = new Monthly_items_model();
        $this->Monthly_images = new Monthly_images();
        $this->Monthly_Main_Approval_Log = new Monthly_Main_Approval_Log();
        $this->company = new Company();
        $this->location = new Location();
        $this->unit = new Unit();
        $this->department = new Department();
        $this->EmployeeType = new EmployeeType();
        $this->inspection_category = new Inspection_Category_Model();
        $this->Project = new Project();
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
        $decoded = decryptId($str);
        return ($decoded !== false && $decoded !== null && $decoded !== '') ? (string) $decoded : $str;
    }

    private function mainStatusText($status): string
    {
        return trim(strip_tags((string) Inspection_Model::mainStatusLabel($status)));
    }

    private function atarOpenClosedText($insAppStatus, $isClosed): string
    {
        if ((int) $insAppStatus === INSP_STATUS['DRAFT']) {
            return __('common.draft');
        }
        $map = [
            '0' => __('safety_inspection_management.open'),
            '1' => __('safety_inspection_management.closed'),
            '2' => __('common.draft'),
        ];
        return $map[(string) $isClosed] ?? '';
    }

    private function dropdownMetadata(): array
    {
        return [
            'owner_list' => [
                '' => __('safety_inspection_management.select_owner'),
                '1' => __('safety_inspection_management.owner_sana_taibah'),
            ],
            'owner_engineer_list' => [
                '' => __('safety_inspection_management.select_owner_engineer_name'),
                '1' => __('safety_inspection_management.owner_engineer_oca_global'),
            ],
            'EPC_list' => [
                '' => __('safety_inspection_management.select_owner_engineer_name'),
                '1' => __('safety_inspection_management.epc_power_china'),
            ],
            'risk_rating' => [
                '1' => __('safety_inspection_management.risk_low'),
                '2' => __('safety_inspection_management.risk_medium'),
                '3' => __('safety_inspection_management.risk_high'),
            ],
        ];
    }

    /**
     * Send queued email + mobile push notifications only (no web notificationSave).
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

    private function notifyMainReviewers($inspection): void
    {
        if (!$inspection || (int) $inspection->ins_app_status !== INSP_STATUS['WAITING_REVIEWER']) {
            return;
        }
        $reviewerIds = getMulEmpIds((array) (PERMIS[INSP_STAGE_ROLE['reviewer']] ?? []));
        if (empty($reviewerIds)) {
            return;
        }
        $details = [
            'ins_auto_id'          => $inspection->ins_auto_id,
            'ins_id'               => $inspection->ins_id,
            'ins_reporter_id'      => $inspection->ins_reporter_id,
            'ins_reporter_desg_id' => $inspection->ins_reporter_desg_id,
            'ins_report_datetime'  => $inspection->ins_report_datetime,
            'ins_date'             => $inspection->ins_date,
            'ins_comp_id'          => $inspection->ins_comp_id,
            'ins_area_id'          => $inspection->ins_area_id,
            'ins_building_id'      => $inspection->ins_building_id,
            'ins_dept_id'          => $inspection->ins_dept_id,
            'ins_project_id'       => $inspection->ins_project_id,
            'created_at'           => $inspection->created_at,
        ];
        $title = __('safety_inspection_management.inspection_created_waiting_reviewer_approval');
        $body = str_replace(
            ['{name}', '{date}'],
            [getUsername($inspection->ins_reporter_id), displaydateformat($inspection->ins_date)],
            __('safety_inspection_management.inspection_created_waiting_reviewer_approval_body')
        );
        $mobileData = [
            'title'   => $title,
            'message' => $body,
            'icon'    => asset('assets/images/notifcation.png'),
            'module'  => 2,
            'style'   => 'font-size: 1rem;',
        ];

        $this->notifyMobileAndEmail($reviewerIds, $mobileData, new InspectionReviewerEmail($details));
    }

    private function notifyNewAtarItems(int $inspectionId, int $actionType): void
    {
        $itemsData = $this->monthly_items
            ->where('fk_insp_main_auto_id', $inspectionId)
            ->where('send_to_atar', 1)
            ->where('send_notify', 0)
            ->where('insp_app_status', 1)
            ->get();

        foreach ($itemsData as $item) {
            if ($actionType !== 0) {
                $inspectionCategory = $this->inspection_category->find($item->fk_item_cat_id);
                $details = [
                    'insp_atar_uni_id'     => $item->insp_atar_uni_id,
                    'insp_reporter_id'     => $item->insp_reporter_id,
                    'insp_reporter_desg_id'=> $item->insp_reporter_desg_id,
                    'insp_report_datetime' => $item->insp_report_datetime,
                    'insp_epc_id'          => $item->insp_epc_id,
                    'insp_comp_id'         => $item->insp_comp_id,
                    'insp_area_id'         => $item->insp_area_id,
                    'insp_building_id'     => $item->insp_building_id,
                    'insp_dept_id'         => $item->insp_dept_id,
                    'insp_project_id'      => $item->insp_project_id,
                    'fk_item_cat_id'       => $inspectionCategory->category ?? null,
                    'created_at'           => $item->created_at,
                ];
                $message = __('safety_inspection_management.notif_atar_created');
                $body = str_replace(
                    ['{name}', '{date}', '{datetime}'],
                    [
                        getUsername($item->insp_reporter_id),
                        displaydateformat($item->created_at),
                        Displaydatetimeformat($item->insp_report_datetime),
                    ],
                    __('safety_inspection_management.notif_atar_created_body')
                );
                $mobileData = [
                    'title'   => $message,
                    'message' => $body,
                    'icon'    => asset('assets/images/notifcation.png'),
                    'module'  => 2,
                    'style'   => 'font-size: 1rem;',
                ];
                $this->notifyMobileAndEmail([$item->insp_reporter_id], $mobileData, new InspectionEmail($details));
            }

            $this->monthly_items->where('insp_item_auto_id', $item->insp_item_auto_id)->update(['send_notify' => 1]);
        }
    }

    private function handleEvidenceImages(Request $request, int $inspectionId, array $subCatIds, bool $isUpdate): void
    {
        $files = $request->file('images');
        if (empty($files) || !is_array($files)) {
            return;
        }
        $destinationPath = storage_path('app/public/inspection/evidence');
        if (!File::exists($destinationPath)) {
            File::makeDirectory($destinationPath, 0777, true, true);
        }

        $existingImages = (array) $request->input('existing_image', []);
        $imageIds = (array) $request->input('image_id', []);
        $catIds = (array) $request->input('cat_id', []);
        $insCatId = $request->input('ins_cat_id');

        foreach ($files as $subcatdataId => $fileGroup) {
            $group = is_array($fileGroup) ? $fileGroup : [$fileGroup];
            foreach ($group as $key => $file) {
                if (!$file || !$file->isValid()) {
                    continue;
                }
                $imageId = $imageIds[$subcatdataId][$key] ?? null;
                $catId = $catIds[$subcatdataId][$key] ?? $insCatId;
                $subcatId = $subCatIds[$subcatdataId] ?? null;

                $fileExt = $file->getClientOriginalExtension();
                $fileName = Str::uuid()->toString() . '.' . $fileExt;
                $fileSize = $file->getSize();
                $fileType = $file->getMimeType();
                $file->move($destinationPath, $fileName);
                $filePath = 'storage/inspection/evidence/' . $fileName;

                if ($isUpdate && !empty($imageId) && !empty($existingImages[$subcatdataId][$key])) {
                    $oldFilePath = public_path($existingImages[$subcatdataId][$key]);
                    if (File::exists($oldFilePath)) {
                        File::delete($oldFilePath);
                    }
                    $this->Monthly_images->update_image($imageId, [
                        'inspection_id'    => $inspectionId,
                        'fk_img_item_id'   => $imageId,
                        'fk_img_cat_id'    => $catId,
                        'fk_img_subcat_id' => $subcatId,
                        'sub_cat_data_id'  => $subcatdataId,
                        'file_path'        => $filePath,
                        'file_name'        => $fileName,
                        'original_name'    => $file->getClientOriginalName(),
                        'file_type'        => $fileType,
                        'file_ext'         => $fileExt,
                        'file_size'        => $fileSize,
                    ]);
                } else {
                    $this->Monthly_images->create([
                        'insp_file_type'       => 1,
                        'fk_insp_main_id'      => $inspectionId,
                        'fk_img_item_id'       => null,
                        'fk_img_cat_id'        => $catId,
                        'fk_img_subcatdata_id' => $subcatdataId,
                        'fk_img_subcat_id'     => $subcatId,
                        'insp_filename'        => $fileName,
                        'insp_filetype'        => $fileType,
                        'insp_file_ext'        => $fileExt,
                        'insp_file_size'       => $fileSize,
                        'insp_file_path'       => $filePath,
                    ]);
                }
            }
        }
    }

    public function Add()
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json([
                    'status' => false,
                    'message' => 'Unauthenticated',
                ], 401);
        }

            $companyList = $this->company->select('id', 'company_name')->where('status', '1')->get();
            $locationList = $this->location->select('id', 'location_name', 'company_id')->where('status', '1')->get();
            $unitList = $this->unit->select('id', 'unit_name', 'company_id', 'location_id')->where('status', '1')->get();
            $departmentList = $this->department->select('id', 'department_name', 'company_id', 'location_id', 'unit_id')->where('status', '1')->get();
            $employeetype = $this->EmployeeType->select('id', 'employee_type')->where('status', '1')->get();
            $inspection_category = $this->inspection_category->select('id', 'category')->where('trash', 'NO')->get();
            $projectList = $this->Project->select('id', 'project_name')->where('status', '1')->get();

            $user_id = $user->id;
            $username = getUsername($user_id);
            $Designation = getUserdesignation($user->designation_id);
            $currentDateTime = Displaydatetimeformat(Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'));
            $meta = $this->dropdownMetadata();
            $editOwner_id = array_key_exists('', $meta['owner_list']) ? '1' : key($meta['owner_list']);

            return response()->json([
                'status' => true,
                'message' => 'Inspection Add Data',
                'data' => array_merge([
                    'companyList' => $companyList,
                    'locationList' => $locationList,
                    'unitList' => $unitList,
                    'departmentList' => $departmentList,
                    'employeetype' => $employeetype,
                    'username' => $username,
                    'user_id' => $user_id,
                    'user' => $user,
                    'editOwner_id' => $editOwner_id,
                    'currentDateTime' => $currentDateTime,
                    'Designation' => $Designation,
                    'projectList' => $projectList,
                    'inspection_category' => $inspection_category,
                    'getItemdatas' => '',
                    'isatar' => false,
                    'dropmonthlystatus' => MONTH_STATUS,
                ], $meta),
            ], 200);
        } catch (\Exception $ex) {
            return response()->json([
                'status' => false,
                'message' => $ex->getMessage(),
                'line' => $ex->getLine(),
                'file' => $ex->getFile(),
            ], 500);
        }
    }

    public function storeInspection(Request $request)
    {
        DB::beginTransaction();
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json([
                    'status' => false,
                    'message' => 'Unauthenticated',
                ], 401);
            }

            $action_type = (int) ($request->input('action_type') ?? 1);
            $rules = [
                'cont_company'  => 'required',
                'cont_location' => 'required',
                'cont_unit'     => 'required',
                'cont_dept'     => 'required',
            ];
            if ($action_type !== 0) {
                $rules['ins_project_id'] = 'required';
                $rules['ins_cat_id'] = 'required';
                $rules['ins_date'] = 'required|date';
            }
            $messages = [
                'cont_company.required'   => __('safety_inspection_management.select_company_msg'),
                'cont_location.required'  => __('safety_inspection_management.select_location_msg'),
                'cont_unit.required'      => __('safety_inspection_management.select_unit_msg'),
                'cont_dept.required'      => __('safety_inspection_management.select_department_msg'),
                'ins_project_id.required' => __('safety_inspection_management.select_project_msg'),
                'ins_cat_id.required'     => __('safety_inspection_management.select_category_msg'),
                'ins_date.required'       => __('safety_inspection_management.date_of_inspection_required'),
            ];

            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => $validator->errors()->first(),
                    'errors' => $validator->errors(),
                ], 422);
            }

            $companyId = $this->resolveId($request->cont_company);
            $locationId = $this->resolveId($request->cont_location);
            $unitId = $this->resolveId($request->cont_unit);
            $deptId = $this->resolveId($request->cont_dept);
            $projectId = $this->resolveId($request->ins_project_id);

            $areaShortTwoLetters = strtoupper(substr((string) getLocationname($locationId), 0, 2));
            $unitFirstLetter = strtoupper(substr((string) getUnitname($unitId), 0, 1));
            $lastId = $this->inspection->max('ins_auto_id');
            $uniqueInsId = 'INS-' . $areaShortTwoLetters . '-' . $unitFirstLetter . '-' . str_pad($lastId ? $lastId + 1 : 1, 4, '0', STR_PAD_LEFT);

            $reporterId = $request->ins_reporter_id ?: $user->id;
            $reporterRoleId = $request->ins_reporter_role_id ?: $user->role;
            $reporterDesigId = $request->user_desgination_id ?: ($request->ins_reporter_desg_id ?: $user->designation_id);
            $reportDateTime = !empty($request->ins_report_datetime) ? DBdatetimeformat($request->ins_report_datetime) : now();
            $mainAppStatus = ($action_type === INSP_STATUS['DRAFT']) ? INSP_STATUS['DRAFT'] : INSP_STATUS['WAITING_REVIEWER'];

            $inspection = $this->inspection->create([
                'ins_id'               => $uniqueInsId,
                'ins_reporter_id'      => $reporterId,
                'ins_reporter_type_id' => $reporterRoleId,
                'ins_reporter_desg_id' => $reporterDesigId,
                'ins_report_datetime'  => $reportDateTime,
                'ins_date'             => !empty($request->ins_date) ? DBdateformat($request->ins_date) : null,
                'ins_comp_id'          => $companyId,
                'ins_area_id'          => $locationId,
                'ins_building_id'      => $unitId,
                'ins_dept_id'          => $deptId,
                'ins_project_id'       => $projectId,
                'ins_cat_id'           => $request->ins_cat_id ?? null,
                'ins_app_status'       => $mainAppStatus,
            ]);

            $subCatDataIds = (array) $request->input('item.sub_cat_data_id', []);
            $subCatIds = (array) ($request->input('item.ins_sub_id') ?? []);
            $selections = (array) $request->input('item.selection', []);
            $notes = (array) $request->input('item.notes', []);
            $is_checked = (array) $request->input('item.is_checked', []);

            foreach ($subCatDataIds as $key => $subCatDataId) {
                $selection = $selections[$key] ?? null;
                $note = trim((string) ($notes[$key] ?? ''));
                $checked = (int) ($is_checked[$key] ?? 0);
                $subCatId = $subCatIds[$key] ?? null;

                if ($checked === 1 || $note !== '') {
                    $uniqueAtarId = null;
                    if ($checked === 1) {
                        $lastRow = DB::table(INS_MON_ITEMS)->where('send_to_atar', '1')->orderBy('insp_item_auto_id', 'desc')->first();
                        $maxId = ($lastRow ? $lastRow->insp_item_auto_id : 0) + 1;
                        $uniqueAtarId = 'INS-ATAR-' . $areaShortTwoLetters . $unitFirstLetter . '-' . str_pad($maxId, 4, '0', STR_PAD_LEFT);
                    }

                    $this->monthly_items->create([
                        'insp_atar_uni_id'     => $uniqueAtarId,
                        'insp_reporter_id'     => $reporterId,
                        'insp_reporter_type_id'=> $reporterRoleId,
                        'insp_reporter_desg_id'=> $reporterDesigId,
                        'insp_report_datetime' => $reportDateTime,
                        'insp_owner_id'        => $request->owner ?? null,
                        'insp_owner_eng'       => $request->ins_owner_eng ?? null,
                        'insp_epc_id'          => $request->ins_epc_id ?? null,
                        'insp_comp_id'         => $companyId,
                        'insp_area_id'         => $locationId,
                        'insp_building_id'     => $unitId,
                        'insp_dept_id'         => $deptId,
                        'insp_project_id'      => $projectId,
                        'fk_item_cat_id'       => $request->ins_cat_id ?? null,
                        'insp_date'            => !empty($request->ins_date) ? DBdateformat($request->ins_date) : null,
                        'insp_desc'            => $note,
                        'fk_insp_main_auto_id' => $inspection->ins_auto_id,
                        'fk_item_subcat_id'    => $subCatId,
                        'fk_item_subcatdata_id'=> $subCatDataId,
                        'insp_item_condition'  => $selection,
                        'send_to_atar'         => $checked,
                        'insp_app_status'      => ($action_type === INSP_STATUS['DRAFT']) ? INSP_STATUS['DRAFT'] : INSP_STATUS['WAITING_CA_ASSIGN'],
                    ]);
                }
            }

            $this->handleEvidenceImages($request, (int) $inspection->ins_auto_id, $subCatIds, false);
            $this->inspection->syncAtarStatus($inspection->ins_auto_id);

            $freshInspection = $this->inspection->find($inspection->ins_auto_id);
            $this->notifyMainReviewers($freshInspection);
            $this->notifyNewAtarItems((int) $inspection->ins_auto_id, $action_type);

            DB::commit();
            return response()->json([
                'status' => true,
                'message' => 'Inspection created successfully',
                'inspection_id' => $inspection->ins_auto_id,
                'data' => $freshInspection,
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
                'line' => $e->getLine(),
            ], 500);
        }
    }

    public function InspectionList(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json([
                    'status' => false,
                    'message' => 'Unauthenticated',
                ], 401);
            }

            $userid = $user->id;
            $userRoleIds = getUserRoleId($userid);
            $insPermission = PERMIS;
            $hasRole = fn($key) => !empty(array_intersect($userRoleIds, $insPermission[$key] ?? []));

            $logType = INSP_LOG_TYPE;
            $stageLogSub = function (array $approvalTypes, $alias, $userCol, $dateCol, $nameCol) {
                $types = implode(',', array_map('intval', $approvalTypes));
                $approvedType = (int) $approvalTypes[0];
                return DB::table(INS_MON_MAIN_APP_LOG . ' as ' . $alias)
                    ->join(
                        DB::raw('(SELECT fk_ins_auto_id, MAX(id) as max_id FROM ' . INS_MON_MAIN_APP_LOG . ' WHERE approval_type_id IN (' . $types . ') AND trash = "NO" GROUP BY fk_ins_auto_id) as ' . $alias . '_max'),
                        $alias . '.id',
                        '=',
                        $alias . '_max.max_id'
                    )
                    ->leftJoin(MAS_EMP . ' as ' . $alias . '_emp', $alias . '_emp.user_id', '=', $alias . '.approver_login_id')
                    ->select(
                        $alias . '.fk_ins_auto_id',
                        DB::raw('CASE WHEN CAST(' . $alias . '.approval_type_id AS UNSIGNED) = ' . $approvedType . ' THEN ' . $alias . '.approver_login_id ELSE NULL END as ' . $userCol),
                        DB::raw('CASE WHEN CAST(' . $alias . '.approval_type_id AS UNSIGNED) = ' . $approvedType . ' THEN ' . $alias . '.action_datetime ELSE NULL END as ' . $dateCol),
                        DB::raw('CASE WHEN CAST(' . $alias . '.approval_type_id AS UNSIGNED) = ' . $approvedType . ' THEN ' . $alias . '_emp.emp_name ELSE NULL END as ' . $nameCol)
                    );
            };

            $revSub = $stageLogSub([$logType['REVIEWER_APPROVED'], $logType['REVIEWER_REJECTED']], 'rl', 'rev_user_id', 'review_datetime', 'reviewed_by');
            $verSub = $stageLogSub([$logType['VERIFIER_APPROVED'], $logType['VERIFIER_REJECTED']], 'vl', 'ver_user_id', 'verifier_datetime', 'verified_by');
            $appSub = $stageLogSub([$logType['APPROVER_APPROVED'], $logType['APPROVER_REJECTED']], 'al', 'app_user_id', 'approve_datetime', 'approved_by');

            $query = Inspection_Model::query()
                ->select(
                    INS_MON_FLO . '.*',
                    DB::raw('CASE WHEN ' . COMP . ".status = '0' THEN NULL ELSE " . COMP . '.company_name END AS company_name'),
                    DB::raw('CASE WHEN ' . LOC . ".status = '0' THEN NULL ELSE " . LOC . '.location_name END AS location_name'),
                    DB::raw('CASE WHEN ' . UNT . ".status = '0' THEN NULL ELSE " . UNT . '.unit_name END AS unit_name'),
                    DB::raw('CASE WHEN ' . DEPT . ".status = '0' THEN NULL ELSE " . DEPT . '.department_name END AS department_name'),
                    DB::raw('CASE WHEN ' . INS_CAT . ".category_status = 'N' THEN NULL ELSE " . INS_CAT . '.category END AS category'),
                    DB::raw('CASE WHEN ' . PRO . ".status = '0' THEN NULL ELSE " . PRO . '.project_name END AS project_name'),
                    'rev_log.reviewed_by',
                    'rev_log.review_datetime',
                    'ver_log.verified_by',
                    'ver_log.verifier_datetime',
                    'app_log.approved_by',
                    'app_log.approve_datetime'
                )
                ->leftJoin(COMP, INS_MON_FLO . '.ins_comp_id', '=', COMP . '.id')
                ->leftJoin(LOC, INS_MON_FLO . '.ins_area_id', '=', LOC . '.id')
                ->leftJoin(DEPT, INS_MON_FLO . '.ins_dept_id', '=', DEPT . '.id')
                ->leftJoin(UNT, INS_MON_FLO . '.ins_building_id', '=', UNT . '.id')
                ->leftJoin(INS_CAT, INS_MON_FLO . '.ins_cat_id', '=', INS_CAT . '.id')
                ->leftJoin(PRO, INS_MON_FLO . '.ins_project_id', '=', PRO . '.id')
                ->leftJoinSub($revSub, 'rev_log', 'rev_log.fk_ins_auto_id', '=', INS_MON_FLO . '.ins_auto_id')
                ->leftJoinSub($verSub, 'ver_log', 'ver_log.fk_ins_auto_id', '=', INS_MON_FLO . '.ins_auto_id')
                ->leftJoinSub($appSub, 'app_log', 'app_log.fk_ins_auto_id', '=', INS_MON_FLO . '.ins_auto_id')
                ->where(INS_MON_FLO . '.ins_status', 'Y');

            if (
                !$hasRole('view_supadmin') &&
                !$hasRole(INSP_STAGE_ROLE['reviewer']) &&
                !$hasRole(INSP_STAGE_ROLE['verifier']) &&
                !$hasRole(INSP_STAGE_ROLE['approver'])
            ) {
                if ($hasRole('view_ad')) {
                    $query->where(INS_MON_FLO . '.ins_comp_id', $user->company_id);
                } else {
                    $query->where(INS_MON_FLO . '.ins_reporter_id', $userid);
                }
            }

            $searchVal = is_array($request->search) ? ($request->search['value'] ?? '') : ($request->search ?? '');
            if ($searchVal !== '') {
                $query->where(function ($q) use ($searchVal) {
                    $q->orWhere(INS_MON_FLO . '.ins_id', 'LIKE', '%' . $searchVal . '%')
                        ->orWhere(COMP . '.company_name', 'LIKE', '%' . $searchVal . '%')
                        ->orWhere(LOC . '.location_name', 'LIKE', '%' . $searchVal . '%')
                        ->orWhere(UNT . '.unit_name', 'LIKE', '%' . $searchVal . '%')
                        ->orWhere(DEPT . '.department_name', 'LIKE', '%' . $searchVal . '%')
                        ->orWhere(PRO . '.project_name', 'LIKE', '%' . $searchVal . '%')
                        ->orWhere(INS_CAT . '.category', 'LIKE', '%' . $searchVal . '%')
                        ->orWhere('rev_log.reviewed_by', 'LIKE', '%' . $searchVal . '%')
                        ->orWhere('ver_log.verified_by', 'LIKE', '%' . $searchVal . '%')
                        ->orWhere('app_log.approved_by', 'LIKE', '%' . $searchVal . '%');
                });
            }

            $compFilter = $request->cont_company ?: ($request->company_id ?: $request->dashboard_comp);
            if (!empty($compFilter)) {
                $query->where(INS_MON_FLO . '.ins_comp_id', $this->resolveId($compFilter));
            }
            $locFilter = $request->cont_location ?: ($request->location_id ?: $request->dashboard_loc);
            if (!empty($locFilter)) {
                $query->where(INS_MON_FLO . '.ins_area_id', $this->resolveId($locFilter));
            }
            $unitFilter = $request->cont_unit ?: ($request->unit_id ?: $request->dashboard_unit);
            if (!empty($unitFilter)) {
                $query->where(INS_MON_FLO . '.ins_building_id', $this->resolveId($unitFilter));
            }
            $deptFilter = $request->cont_dept ?: ($request->department_id ?: $request->dashboard_dept);
            if (!empty($deptFilter)) {
                $query->where(INS_MON_FLO . '.ins_dept_id', $this->resolveId($deptFilter));
            }
            if ($request->filled('insp_project_id')) {
                $query->where(INS_MON_FLO . '.ins_project_id', $this->resolveId($request->insp_project_id));
            }
            if ($request->filled('insp_cat_id')) {
                $query->where(INS_MON_FLO . '.ins_cat_id', $this->resolveId($request->insp_cat_id));
            }
            $appStatusFilter = ($request->has('insp_app_status') && $request->insp_app_status !== '' && $request->insp_app_status !== null)
                ? $this->resolveId($request->insp_app_status)
                : (($request->has('dashboard_inspstatus') && $request->dashboard_inspstatus !== '' && $request->dashboard_inspstatus !== null)
                    ? $this->resolveId($request->dashboard_inspstatus)
                    : null);
            if ($appStatusFilter !== null && $appStatusFilter !== '') {
                $query->where(INS_MON_FLO . '.ins_app_status', $appStatusFilter);
            }

            $closedFilter = ($request->has('main_status') && $request->main_status !== '' && $request->main_status !== null)
                ? $request->main_status
                : (($request->has('dashboard_status') && $request->dashboard_status !== '' && $request->dashboard_status !== null)
                    ? $request->dashboard_status
                    : $request->dashboard_is_closed);
            if ($closedFilter !== null && $closedFilter !== '') {
                $query->where(INS_MON_FLO . '.is_closed', $closedFilter);
            }

            if ($request->filled('reviewer_id')) {
                $query->where('rev_log.rev_user_id', $this->resolveId($request->reviewer_id));
            }
            if ($request->filled('verifier_id')) {
                $query->where('ver_log.ver_user_id', $this->resolveId($request->verifier_id));
            }
            if ($request->filled('approver_id')) {
                $query->where('app_log.app_user_id', $this->resolveId($request->approver_id));
            }

            $startDateVal = $request->start_date ?: $request->dashboard_start_date;
            if (!empty($startDateVal)) {
                try {
                    $startDate = (strpos($startDateVal, '-') !== false && strlen(explode('-', $startDateVal)[0]) === 2)
                        ? Carbon::createFromFormat('d-m-Y', $startDateVal)->startOfDay()->format('Y-m-d H:i:s')
                        : Carbon::parse($startDateVal)->startOfDay()->format('Y-m-d H:i:s');
                    $query->where(INS_MON_FLO . '.created_at', '>=', $startDate);
                } catch (\Exception $e) {
                }
            }
            $endDateVal = $request->end_date ?: $request->dashboard_end_date;
            if (!empty($endDateVal)) {
                try {
                    $endDate = (strpos($endDateVal, '-') !== false && strlen(explode('-', $endDateVal)[0]) === 2)
                        ? Carbon::createFromFormat('d-m-Y', $endDateVal)->endOfDay()->format('Y-m-d H:i:s')
                        : Carbon::parse($endDateVal)->endOfDay()->format('Y-m-d H:i:s');
                    $query->where(INS_MON_FLO . '.created_at', '<=', $endDate);
                } catch (\Exception $e) {
                }
            }
            if ($request->filled('dashboard_month')) {
                $query->whereMonth(INS_MON_FLO . '.created_at', (int) $request->dashboard_month);
            }

            $totalRecords = $query->count();
            $start = (int) ($request->start ?? 0);
            $length = (int) ($request->length ?? 1000);

            $query->orderBy(INS_MON_FLO . '.ins_auto_id', 'DESC');
            if ($length !== -1) {
                $query->offset($start)->limit($length);
            }

            $rows = $query->get()->map(function ($row) {
                $row->status_text = $this->mainStatusText($row->ins_app_status);
                $row->atar_status_text = $this->atarOpenClosedText($row->ins_app_status, $row->is_closed);
                $row->ins_report_datetime_formatted = !empty($row->ins_report_datetime) ? Displaydatetimeformat($row->ins_report_datetime) : null;
                $row->reviewed_by = !empty($row->reviewed_by) ? $row->reviewed_by : '-';
                $row->review_datetime = !empty($row->review_datetime) ? Displaydatetimeformat($row->review_datetime) : '-';
                $row->verified_by = !empty($row->verified_by) ? $row->verified_by : '-';
                $row->verifier_datetime = !empty($row->verifier_datetime) ? Displaydatetimeformat($row->verifier_datetime) : '-';
                $row->approved_by = !empty($row->approved_by) ? $row->approved_by : '-';
                $row->approve_datetime = !empty($row->approve_datetime) ? Displaydatetimeformat($row->approve_datetime) : '-';
                $row->can_edit = in_array((int) $row->ins_app_status, [INSP_STATUS['DRAFT'], INSP_STATUS['REVIEWER_REJECTED']], true);
                return $row;
            });

            return response()->json([
                'status' => true,
                'message' => 'Inspection List',
                'total_records' => $totalRecords,
                'filter_records' => $totalRecords,
                'count' => count($rows),
                'data' => $rows,
            ], 200);
        } catch (\Exception $ex) {
            return response()->json([
                'status' => false,
                'message' => $ex->getMessage(),
                'line' => $ex->getLine(),
                'file' => $ex->getFile(),
            ], 500);
        }
    }

    public function deleteInspection(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json([
                    'status' => false,
                    'message' => 'Unauthenticated',
                ], 401);
            }
            if (empty($request->id)) {
                return response()->json([
                    'status' => false,
                    'message' => 'Inspection ID is required',
                ], 400);
            }

            $id = $this->resolveId($request->id);
            $existing = $this->inspection->find($id);
            if (!$existing) {
                return response()->json([
                    'status' => false,
                    'message' => 'Inspection not found',
                ], 404);
            }

            $delete = $this->inspection->deleterecord($id);
            if ($delete) {
                return response()->json([
                    'status' => true,
                    'message' => 'Inspection deleted successfully',
                ], 200);
            }

            return response()->json([
                'status' => false,
                'message' => 'Delete failed',
            ], 500);
        } catch (\Exception $ex) {
            return response()->json([
                'status' => false,
                'message' => $ex->getMessage(),
                'line' => $ex->getLine(),
            ], 500);
        }
    }

    public function edit($ins_auto_id)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json([
                    'status' => false,
                    'message' => 'Unauthenticated',
                ], 401);
            }

            $id = $this->resolveId($ins_auto_id);
            $inspectionData = $this->inspection->find($id);
            if (!$inspectionData) {
                return response()->json([
                    'status' => false,
                    'message' => 'Inspection not found',
                ], 404);
            }

            $inspectionData->status_text = $this->mainStatusText($inspectionData->ins_app_status);
            $inspectionData->atar_status_text = $this->atarOpenClosedText($inspectionData->ins_app_status, $inspectionData->is_closed);

            $currentDateTime = Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');
            $getItemdatas = $this->monthly_items->where('fk_insp_main_auto_id', $id)->get()->toArray();
            $companyList = $this->company->select('id', 'company_name')->where('status', '1')->get();
            $locationList = $this->location->select('id', 'location_name', 'company_id')->where('status', '1')->get();
            $unitList = $this->unit->select('id', 'unit_name', 'company_id', 'location_id')->where('status', '1')->get();
            $departmentList = $this->department->select('id', 'department_name', 'company_id', 'location_id', 'unit_id')->where('status', '1')->get();
            $inspection_category = $this->inspection_category->select('id', 'category')->where('trash', 'NO')->get();
            $projectList = $this->Project->select('id', 'project_name')->where('status', '1')->get();
            $meta = $this->dropdownMetadata();
            $editOwner_id = array_key_exists('', $meta['owner_list']) ? '1' : key($meta['owner_list']);

            return response()->json([
                'status' => true,
                'message' => 'Inspection edit data fetched successfully',
                'data' => array_merge([
                    'inspectionData' => $inspectionData,
                    'companyList' => $companyList,
                    'locationList' => $locationList,
                    'unitList' => $unitList,
                    'departmentList' => $departmentList,
                    'editOwner_id' => $editOwner_id,
                    'projectList' => $projectList,
                    'inspection_category' => $inspection_category,
                    'dropmonthlystatus' => MONTH_STATUS,
                    'getItemdatas' => $getItemdatas,
                    'can_edit' => in_array((int) $inspectionData->ins_app_status, [INSP_STATUS['DRAFT'], INSP_STATUS['REVIEWER_REJECTED']], true),
                    'currentDateTime' => $currentDateTime,
                    'user_id' => $user->id,
                    'username' => getUsername($user->id),
                    'Designation' => getUserdesignation($user->designation_id),
                    'isatar' => true,
                ], $meta),
            ], 200);
        } catch (\Exception $error) {
            return response()->json([
                'status' => false,
                'message' => $error->getMessage(),
                'line' => $error->getLine(),
                'file' => $error->getFile(),
            ], 500);
        }
    }

    public function update(Request $request, $ins_auto_id)
    {
        DB::beginTransaction();
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json([
                    'status' => false,
                    'message' => 'Unauthenticated',
                ], 401);
            }

            $inspectionId = (int) $this->resolveId($ins_auto_id);
            $existing = $this->inspection->find($inspectionId);
            if (!$existing) {
                return response()->json([
                    'status' => false,
                    'message' => 'Inspection not found',
                ], 404);
            }

            if (!in_array((int) $existing->ins_app_status, [INSP_STATUS['DRAFT'], INSP_STATUS['REVIEWER_REJECTED']], true)) {
                return response()->json([
                    'status' => false,
                    'message' => 'Inspection cannot be edited in its current status.',
                ], 422);
            }

            if ($request->filled('ins_date')) {
                $validator = Validator::make($request->all(), ['ins_date' => 'date']);
                if ($validator->fails()) {
                    return response()->json([
                        'status' => false,
                        'message' => $validator->errors()->first(),
                        'errors' => $validator->errors(),
                    ], 422);
                }
            }

            $action_type = (int) ($request->input('action_type') ?? 1);
            $reporterId = $request->ins_reporter_id ?: ($existing->ins_reporter_id ?: $user->id);
            $reporterDesigId = $request->ins_reporter_desg_id ?: ($existing->ins_reporter_desg_id ?: $user->designation_id);
            $reportDateTime = !empty($request->ins_report_datetime) ? DBdatetimeformat($request->ins_report_datetime) : ($existing->ins_report_datetime ?: now());
            $insDate = !empty($request->ins_date) ? DBdateformat($request->ins_date) : $existing->ins_date;
            $companyId = $request->filled('cont_company') ? $this->resolveId($request->cont_company) : $existing->ins_comp_id;
            $locationId = $request->filled('cont_location') ? $this->resolveId($request->cont_location) : $existing->ins_area_id;
            $unitId = $request->filled('cont_unit') ? $this->resolveId($request->cont_unit) : $existing->ins_building_id;
            $deptId = $request->filled('cont_dept') ? $this->resolveId($request->cont_dept) : $existing->ins_dept_id;
            $projectId = $request->filled('ins_project_id') ? $this->resolveId($request->ins_project_id) : $existing->ins_project_id;
            $catId = $request->filled('ins_cat_id') ? $request->ins_cat_id : $existing->ins_cat_id;

            $mainAppStatus = ($action_type === INSP_STATUS['DRAFT']) ? INSP_STATUS['DRAFT'] : INSP_STATUS['WAITING_REVIEWER'];

            $this->inspection->where('ins_auto_id', $inspectionId)->update([
                'ins_reporter_id'      => $reporterId,
                'ins_reporter_desg_id' => $reporterDesigId,
                'ins_report_datetime'  => $reportDateTime,
                'ins_date'             => $insDate,
                'ins_comp_id'          => $companyId,
                'ins_area_id'          => $locationId,
                'ins_building_id'      => $unitId,
                'ins_dept_id'          => $deptId,
                'ins_project_id'       => $projectId,
                'ins_cat_id'           => $catId,
                'ins_app_status'       => $mainAppStatus,
            ]);

            $subCatDataIds = (array) $request->input('item.sub_cat_data_id', []);
            $subCatIds = (array) ($request->input('item.ins_sub_id') ?? []);
            $selections = (array) $request->input('item.selection', []);
            $notes = (array) $request->input('item.notes', []);
            $ins_item_id = (array) $request->input('item.ins_item_id', []);
            $is_checked = (array) $request->input('item.is_checked', []);

            $areaShortTwoLetters = strtoupper(substr((string) getLocationname($locationId), 0, 2));
            $unitFirstLetter = strtoupper(substr((string) getUnitname($unitId), 0, 1));

            foreach ($subCatDataIds as $key => $subCatDataId) {
                $selection = $selections[$key] ?? null;
                $note = trim((string) ($notes[$key] ?? ''));
                $checked = (int) ($is_checked[$key] ?? 0);
                $subCatId = $subCatIds[$key] ?? null;

                if (!empty($ins_item_id[$key])) {
                    $existingItem = $this->monthly_items->find($ins_item_id[$key]);
                    if ($existingItem && (int) $existingItem->send_to_atar === 1 && (int) $existingItem->insp_app_status !== 0) {
                        // Already submitted and active in ATAR workflow: preserve existing ATAR record
                        continue;
                    }
                    if ($existingItem) {
                        $itemUpdate = [
                            'insp_reporter_id'     => $reporterId,
                            'insp_reporter_desg_id'=> $reporterDesigId,
                            'insp_report_datetime' => $reportDateTime,
                            'insp_date'            => $insDate,
                            'insp_desc'            => $note,
                            'fk_insp_main_auto_id' => $inspectionId,
                            'fk_item_subcat_id'    => $subCatId,
                            'fk_item_subcatdata_id'=> $subCatDataId,
                            'insp_item_condition'  => $selection,
                            'send_to_atar'         => $checked,
                            'insp_app_status'      => ($checked === 1 && $action_type !== 0) ? INSP_STATUS['WAITING_CA_ASSIGN'] : $action_type,
                        ];
                        if ($checked === 1) {
                            $itemUpdate['is_closed'] = '0';
                            if (empty($existingItem->insp_atar_uni_id)) {
                                $lastRow = DB::table(INS_MON_ITEMS)->where('send_to_atar', '1')->whereNotNull('insp_atar_uni_id')->orderBy('insp_item_auto_id', 'desc')->first();
                                $maxId = ($lastRow ? $lastRow->insp_item_auto_id : 0) + 1;
                                $itemUpdate['insp_atar_uni_id'] = 'INS-ATAR-' . $areaShortTwoLetters . $unitFirstLetter . '-' . str_pad($maxId, 4, '0', STR_PAD_LEFT);
                            }
                            $itemUpdate['insp_area_id'] = $locationId;
                            $itemUpdate['insp_building_id'] = $unitId;
                        }
                        $existingItem->update($itemUpdate);
                    }
                } elseif ($checked === 1 || $note !== '') {
                    $uniqueAtarId = null;
                    if ($checked === 1) {
                        $lastRow = DB::table(INS_MON_ITEMS)->where('send_to_atar', '1')->orderBy('insp_item_auto_id', 'desc')->first();
                        $maxId = ($lastRow ? $lastRow->insp_item_auto_id : 0) + 1;
                        $uniqueAtarId = 'INS-ATAR-' . $areaShortTwoLetters . $unitFirstLetter . '-' . str_pad($maxId, 4, '0', STR_PAD_LEFT);
                    }
                    $this->monthly_items->create([
                        'insp_atar_uni_id'     => $uniqueAtarId,
                        'insp_reporter_id'     => $reporterId,
                        'insp_reporter_type_id'=> $user->role,
                        'insp_reporter_desg_id'=> $reporterDesigId,
                        'insp_report_datetime' => $reportDateTime,
                        'insp_comp_id'         => $companyId,
                        'insp_area_id'         => $locationId,
                        'insp_building_id'     => $unitId,
                        'insp_dept_id'         => $deptId,
                        'insp_project_id'      => $projectId,
                        'fk_item_cat_id'       => $catId,
                        'insp_date'            => $insDate,
                        'insp_desc'            => $note,
                        'fk_insp_main_auto_id' => $inspectionId,
                        'fk_item_subcat_id'    => $subCatId,
                        'fk_item_subcatdata_id'=> $subCatDataId,
                        'insp_item_condition'  => $selection,
                        'send_to_atar'         => $checked,
                        'insp_app_status'      => ($action_type === INSP_STATUS['DRAFT']) ? INSP_STATUS['DRAFT'] : INSP_STATUS['WAITING_CA_ASSIGN'],
                    ]);
                }
            }

            $this->handleEvidenceImages($request, $inspectionId, $subCatIds, true);
            $this->inspection->syncAtarStatus($inspectionId);

            $freshInspection = $this->inspection->find($inspectionId);
            $this->notifyMainReviewers($freshInspection);
            $this->notifyNewAtarItems($inspectionId, $action_type);

            DB::commit();
            return response()->json([
                'status' => true,
                'message' => 'Inspection updated successfully',
                'data' => $freshInspection,
            ], 200);
        } catch (\Exception $error) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'message' => $error->getMessage(),
                'line' => $error->getLine(),
                'file' => $error->getFile(),
            ], 500);
        }
    }

    public function inspectionView($id)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json([
                    'status' => false,
                    'message' => 'Unauthenticated',
                ], 401);
            }

            $ins_auto_id = (int) $this->resolveId($id);
            $inspectionData = Inspection_Model::query()
                ->select(
                    INS_MON_FLO . '.*',
                    COMP . '.company_name',
                    LOC . '.location_name',
                    UNT . '.unit_name',
                    DEPT . '.department_name',
                    PRO . '.project_name',
                    INS_CAT . '.category as category_name'
                )
                ->leftJoin(COMP, INS_MON_FLO . '.ins_comp_id', '=', COMP . '.id')
                ->leftJoin(LOC, INS_MON_FLO . '.ins_area_id', '=', LOC . '.id')
                ->leftJoin(UNT, INS_MON_FLO . '.ins_building_id', '=', UNT . '.id')
                ->leftJoin(DEPT, INS_MON_FLO . '.ins_dept_id', '=', DEPT . '.id')
                ->leftJoin(PRO, INS_MON_FLO . '.ins_project_id', '=', PRO . '.id')
                ->leftJoin(INS_CAT, INS_MON_FLO . '.ins_cat_id', '=', INS_CAT . '.id')
                ->where(INS_MON_FLO . '.ins_auto_id', $ins_auto_id)
                ->first();

            if (!$inspectionData) {
                return response()->json([
                    'status' => false,
                    'message' => 'Inspection not found',
                ], 404);
            }

            $inspectionData->status_text = $this->mainStatusText($inspectionData->ins_app_status);
            $inspectionData->atar_status_text = $this->atarOpenClosedText($inspectionData->ins_app_status, $inspectionData->is_closed);

            $itemsData = $this->monthly_items->getitems($ins_auto_id);
            $inspection_category = $this->inspection_category->find($inspectionData->ins_cat_id);
            $inspection_subcategorydata = $this->sub_category_data->getsubcatdata($inspectionData->ins_cat_id);
            $getEvidencedatas = $this->Monthly_images->view($ins_auto_id);
            $monthly_status = [
                '0' => __('common.yes'),
                '1' => __('common.no'),
            ];
            $employeeList = $this->employee->select('user_id', 'emp_name', 'user_role')->where('status', '2')->get();
            $mainApprovalLogs = $this->Monthly_Main_Approval_Log->actionviewdata($ins_auto_id);
            $logType = INSP_LOG_TYPE;
            $reviewerLogs = $mainApprovalLogs->filter(fn($l) => in_array((int) $l->approval_type_id, [$logType['REVIEWER_APPROVED'], $logType['REVIEWER_REJECTED']], true))->values();
            $verifierLogs = $mainApprovalLogs->filter(fn($l) => in_array((int) $l->approval_type_id, [$logType['VERIFIER_APPROVED'], $logType['VERIFIER_REJECTED']], true))->values();
            $approverLogs = $mainApprovalLogs->filter(fn($l) => in_array((int) $l->approval_type_id, [$logType['APPROVER_APPROVED'], $logType['APPROVER_REJECTED']], true))->values();

            return response()->json([
                'status' => true,
                'message' => 'Inspection View',
                'data' => [
                    'inspectionData' => $inspectionData,
                    'itemData' => $itemsData,
                    'subcategorydata' => $inspection_subcategorydata,
                    'inspcat' => $inspection_category->category ?? null,
                    'employeeList' => $employeeList,
                    'evidenceData' => $getEvidencedatas,
                    'monthly_status' => $monthly_status,
                    'mainApprovalLogs' => $mainApprovalLogs,
                    'reviewerLogs' => $reviewerLogs,
                    'verifierLogs' => $verifierLogs,
                    'approverLogs' => $approverLogs,
                    'Permission' => PERMIS,
                ],
            ], 200);
        } catch (\Exception $error) {
            return response()->json([
                'status' => false,
                'message' => $error->getMessage(),
                'line' => $error->getLine(),
            ], 500);
        }
    }
}
