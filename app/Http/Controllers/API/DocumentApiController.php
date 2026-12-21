<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Carbon;
use Exception;
use App\Models\Document_management\Document_Type_Model;
use App\Models\Document_management\Document_Manage_Model;
use App\Models\Document_management\Document_Assign_Model;
use App\Models\Admin\Master\Company;
use App\Models\Admin\Master\Location;
use App\Models\Admin\Master\Unit;
use App\Models\Admin\Master\Department;
use App\Models\Admin\EmployeeManagement\Employee;

class DocumentApiController extends Controller
{
    private $docType;
    private $docManage;
    private $docAssign;
    private $company;
    private $location;
    private $unit;
    private $department;
    private $employee;

    public function __construct()
    {
        $this->docType = new Document_Type_Model();
        $this->docManage = new Document_Manage_Model();
        $this->docAssign = new Document_Assign_Model();
        $this->company = new Company();
        $this->location = new Location();
        $this->unit = new Unit();
        $this->department = new Department();
        $this->employee = new Employee();
    }

    // ==================== DOCUMENT TYPES ====================

    public function typeList()
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $list = $this->docType->where('trash', 'NO')->orderBy('doc_document_id', 'DESC')->get();

            return response()->json(['status' => true, 'message' => 'Document type list fetched successfully', 'count' => $list->count(), 'data' => $list], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function typeStore(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $validator = Validator::make($request->all(), ['doc_document_type' => 'required|string']);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $record = $this->docType->create([
                'doc_un_id' => $request->doc_un_id,
                'doc_document_type' => $request->doc_document_type,
                'created_by' => $user->id,
            ]);

            return response()->json(['status' => true, 'message' => 'Document type created successfully', 'data' => $record], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function typeDelete(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            $validator = Validator::make($request->all(), ['id' => 'required|integer']);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $this->docType->where('doc_document_id', $request->id)->update(['trash' => 'YES', 'doc_document_status' => '0', 'updated_by' => $user->id]);

            return response()->json(['status' => true, 'message' => 'Document type deleted successfully'], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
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
                'data' => [
                    'companyList' => $this->company->select('id', 'company_name')->where('status', '1')->get(),
                    'locationList' => $this->location->select('id', 'location_name')->where('status', '1')->get(),
                    'unitList' => $this->unit->select('id', 'unit_name')->where('status', '1')->get(),
                    'departmentList' => $this->department->select('id', 'department_name')->where('status', '1')->get(),
                    'documentTypes' => $this->docType->where('trash', 'NO')->where('doc_document_status', '1')->get(),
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

            $query = $this->docManage->where('trash', 'NO')->orderBy('document_auto_id', 'DESC');
            if ($request->filled('document_comp_id')) {
                $query->where('document_comp_id', $request->document_comp_id);
            }
            if ($request->filled('document_doc_type')) {
                $query->where('document_doc_type', $request->document_doc_type);
            }
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('document_id', 'LIKE', "%{$search}%")
                        ->orWhere('document_doc_name', 'LIKE', "%{$search}%");
                });
            }
            $list = $query->get();

            return response()->json(['status' => true, 'message' => 'Document list fetched successfully', 'count' => $list->count(), 'data' => $list], 200);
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

            $validator = Validator::make($request->all(), [
                'document_comp_id' => 'required',
                'document_doc_name' => 'required|string',
                'document_doc_type' => 'required',
            ]);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $record = $this->docManage->create(array_merge(
                $request->only([
                    'document_id', 'document_comp_id', 'document_plant_id', 'document_spec_loc_id',
                    'document_dept_id', 'document_doc_name', 'document_doc_type',
                    'document_date_of_doc', 'document_desc', 'document_new_doc', 'document_appr_status'
                ]),
                [
                    'document_reporter_id' => $user->id,
                    'document_reporter_type_id' => $user->role,
                    'document_reporter_desg_id' => $user->designation_id,
                    'document_report_datetime' => Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
                    'created_by' => $user->id,
                ]
            ));

            return response()->json(['status' => true, 'message' => 'Document created successfully', 'data' => $record], 200);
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

            $record = $this->docManage->where('document_auto_id', $id)->where('trash', 'NO')->first();
            if (!$record) {
                return response()->json(['status' => false, 'message' => 'Document not found'], 404);
            }

            return response()->json(['status' => true, 'message' => 'Document details fetched successfully', 'data' => $record], 200);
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

            $record = $this->docManage->where('document_auto_id', $id)->where('trash', 'NO')->first();
            if (!$record) {
                return response()->json(['status' => false, 'message' => 'Document not found'], 404);
            }

            $this->docManage->where('document_auto_id', $id)->update(array_merge(
                $request->only([
                    'document_comp_id', 'document_plant_id', 'document_spec_loc_id',
                    'document_dept_id', 'document_doc_name', 'document_doc_type',
                    'document_date_of_doc', 'document_desc', 'document_new_doc',
                    'doc_appr_desc', 'document_appr_status', 'document_status'
                ]),
                ['updated_by' => $user->id]
            ));

            return response()->json(['status' => true, 'message' => 'Document updated successfully', 'data' => $this->docManage->find($id)], 200);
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

            $validator = Validator::make($request->all(), ['id' => 'required|integer']);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $this->docManage->where('document_auto_id', $request->id)->update(['trash' => 'YES', 'document_status' => '0', 'updated_by' => $user->id]);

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
                'data' => [
                    'companyList' => $this->company->select('id', 'company_name')->where('status', '1')->get(),
                    'locationList' => $this->location->select('id', 'location_name')->where('status', '1')->get(),
                    'unitList' => $this->unit->select('id', 'unit_name')->where('status', '1')->get(),
                    'departmentList' => $this->department->select('id', 'department_name')->where('status', '1')->get(),
                    'documentTypes' => $this->docType->where('trash', 'NO')->where('doc_document_status', '1')->get(),
                    'documents' => $this->docManage->where('trash', 'NO')->where('document_status', '1')->get(),
                    'employees' => $this->employee->select('user_id', 'emp_name')->where('status', '2')->get(),
                ]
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

            $query = $this->docAssign->where('trash', 'NO')->orderBy('doc_assign_auto_id', 'DESC');
            if ($request->filled('doc_assign_comp_id')) {
                $query->where('doc_assign_comp_id', $request->doc_assign_comp_id);
            }
            $list = $query->get();

            return response()->json(['status' => true, 'message' => 'Assigned document list fetched successfully', 'count' => $list->count(), 'data' => $list], 200);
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

            $validator = Validator::make($request->all(), [
                'doc_assign_comp_id' => 'required',
                'doc_assign_docname_id' => 'required',
                'doc_assign_emp_id' => 'required',
            ]);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $record = $this->docAssign->create(array_merge(
                $request->only([
                    'doc_assign_id', 'doc_assign_start_date', 'doc_assign_end_date',
                    'doc_assign_comp_id', 'doc_assign_plant_id', 'doc_assign_spec_loc_id',
                    'doc_assign_dept_id', 'doc_assign_doctype_id', 'doc_assign_docname_id',
                    'doc_assign_emp_id', 'doc_assign_compliance_status', 'doc_reporter_email_id'
                ]),
                [
                    'doc_assign_reporter_id' => $user->id,
                    'doc_assign_reporter_type_id' => $user->role,
                    'doc_assign_reporter_desg_id' => $user->designation_id,
                    'doc_assign_report_datetime' => Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
                    'created_by' => $user->id,
                ]
            ));

            return response()->json(['status' => true, 'message' => 'Document assigned successfully', 'data' => $record], 200);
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

            $record = $this->docAssign->where('doc_assign_auto_id', $id)->where('trash', 'NO')->first();
            if (!$record) {
                return response()->json(['status' => false, 'message' => 'Assigned document not found'], 404);
            }

            return response()->json(['status' => true, 'message' => 'Assigned document details fetched successfully', 'data' => $record], 200);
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

            $validator = Validator::make($request->all(), ['id' => 'required|integer']);
            if ($validator->fails()) {
                return response()->json(['status' => false, 'message' => 'Validation error', 'errors' => $validator->errors()], 422);
            }

            $this->docAssign->where('doc_assign_auto_id', $request->id)->update(['trash' => 'YES', 'doc_assign_status' => '0', 'updated_by' => $user->id]);

            return response()->json(['status' => true, 'message' => 'Assigned document deleted successfully'], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => false, 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }
}
