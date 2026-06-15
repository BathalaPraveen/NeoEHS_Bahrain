<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Exception;
use DataTables;
use App\Models\Admin\Master\Company;
use App\Models\Admin\Master\Unit;
use Illuminate\Support\Carbon;
use App\Models\Admin\Master\Designation;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin\Employee;
use App\Models\Training_Management\Training;
use App\Models\Training_Management\OtherEmployee;

class TrainingApiController extends Controller
{
    private $company;
    private $unit;
    private $Designation;
    private $training;
    private $trng_employee;
    private $employee;
    public function __construct()
    {
        $this->company = new Company();
        $this->unit = new Unit();
        $this->Designation = new Designation();
        $this->employee = new Employee();
        $this->training = new Training();
        $this->trng_employee = new OtherEmployee();
    }
    public function view($tr_auto_id)
    {
        try {
            $id = $tr_auto_id;
            $trData = $this->training->find($id);
            if (!$trData) {
                return response()->json([
                    'status' => false,
                    'message' => 'Training data not found'
                ], 404);
            }
            $companyList = $this->company->CompanyList();
            $empunitList = $this->unit
                ->select('id', 'unit_name')
                ->where('status', '1')
                ->get();
            $empdesList = $this->Designation
                ->select('id', 'designation_name')
                ->where('status', '1')
                ->get();
            $otherList = $this->trng_employee
                ->where([
                    'fk_tr_main_auto_id' => $id,
                    'employee_type' => 2,
                    'tr_ev_status' => 1
                ])
                ->get();
            $user_id = Auth::id();
            $user = Auth::user();
            $username = getUsername($user_id);
            $Designation = getUserdesignation($user_id);
            $currentDateTime = Carbon::now()
                ->setTimezone('Asia/Kolkata')
                ->format('Y-m-d H:i:s');
            $unitOptions = [];
            $desOptions = [];
            foreach ($empunitList as $row) {
                $unitOptions[$row->id] = $row->unit_name;
            }
            foreach ($empdesList as $row) {
                $desOptions[$row->id] = $row->designation_name;
            }
            $selectedEmpUnits = $trData->tr_emp_unit_id
                ? explode(',', $trData->tr_emp_unit_id)
                : [];
            $selectedEmpDesigs = $trData->tr_emp_desig_id
                ? explode(',', $trData->tr_emp_desig_id)
                : [];
            $selectedEmpIds = $trData->tr_emp_ids
                ? explode(',', $trData->tr_emp_ids)
                : [];
            $viewUnits = $this->unit
                ->whereIn('id', $selectedEmpUnits)
                ->pluck('unit_name')
                ->toArray();
            $viewDesignations = $this->Designation
                ->whereIn('id', $selectedEmpDesigs)
                ->pluck('designation_name')
                ->toArray();
            $viewEmployees = $this->employee
                ->whereIn('user_id', $selectedEmpIds)
                ->pluck('emp_name')
                ->toArray();
            return response()->json([
                'status' => true,
                'message' => 'Training view data fetched successfully',
                'data' => [
                    'companyList' => $companyList,
                    'username' => $username,
                    'user_id' => $user_id,
                    'user' => $user,
                    'unit' => $unitOptions,
                    'designation' => $desOptions,
                    'currentDateTime' => $currentDateTime,
                    'Designation' => $Designation,
                    'trData' => $trData,
                    'viewUnits' => $viewUnits,
                    'viewDesignations' => $viewDesignations,
                    'viewEmployees' => $viewEmployees,
                    'otherList' => $otherList,
                ]
            ], 200);
        } catch (Exception $error) {
            return response()->json([
                'status' => false,
                'message' => $error->getMessage(),
                'line' => $error->getLine(),
                'file' => $error->getFile()
            ], 500);
        }
    }
}
