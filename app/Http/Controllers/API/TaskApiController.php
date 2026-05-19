<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Project_Management\Project_Task_Model;
use App\Models\Admin\EmployeeManagement\Employee;
use App\Models\Admin\Master\Project;
use App\Models\Admin\Master\Company;
use App\Models\Admin\Master\Department;
use App\Models\Admin\Master\Unit;
use App\Models\Admin\Master\Location;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;
class TaskApiController extends Controller
{
    private $employee;
    private $task_project;
    private $Project_MAS;
    private $company;
     private $location;
    private $unit;
    private $department;

    public function __construct()
    {
        $this->task_project = new Project_Task_Model();
        $this->employee = new Employee();
        $this->Project_MAS = new Project();
        $this->company = new Company();
        $this->unit = new Unit();
        $this->department = new Department();
        $this->location = new Location();
    }

 public function assigntask()
{
    try {

        $user = Auth::user();

        $companyList = $this->company
            ->select('id', 'company_name')
            ->where('status', 1)
            ->get();

        $unitList = $this->unit
            ->select('id', 'unit_name')
            ->where('status', 1)
            ->get();

        $projectList = $this->Project_MAS
            ->select('id', 'project_name')
            ->where('status', 1)
            ->get();

        $allemployee = $this->employee
            ->select('user_id', 'emp_name')
            ->where('status', 2)
            ->get();

        return response()->json([
            'status' => true,
            'message' => 'Assign task data fetched successfully',
            'data' => [
                'ProjectList' => $projectList,
                'allemployee' => $allemployee,
                'companyList' => $companyList,
                'unitList' => $unitList,
                'user_id' => $user->id,
                'user_type' => $user->designation_id,
                'username' => getUserRoleName($user->id),
                'Designation' => getUserdesignation($user->id),
                'currentDateTime' => Carbon::now()
                    ->setTimezone('Asia/Kolkata')
                    ->format('Y-m-d H:i:s'),
            ]
        ], 200);

    } catch (Exception $ex) {

        return response()->json([
            'status' => false,
            'message' => $ex->getMessage(),
            'line' => $ex->getLine(),
            'file' => $ex->getFile()
        ], 500);
    }
}
}
