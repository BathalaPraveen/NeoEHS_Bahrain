<?php

namespace App\Models\Project_Management;
use Illuminate\Database\Eloquent\Model;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Project_Employee_model extends Model
{
    use  HasFactory;
    protected $table = PRO_EMP;
    protected $primaryKey = 'project_employee_id';
    protected $fillable = [
        'fk_project_id',
        'employee_id',
        'acknowledge_status',
        'attendance_status',
        'status',
        'trash',
        'created_by',
        'updated_by',
    ];


    protected $attributes = [
        'status' => '1',
        'trash' => 'NO',
    ];
    public function getAcknowldge_details($id)
    {
        $query = DB::table(PRO_EMP . ' as me')
            ->leftJoin(PROJECTS, 'me.fk_project_id', '=', PROJECTS . '.project_id')
            ->leftJoin(MAS_EMP, 'me.employee_id', '=', MAS_EMP . '.id')
            ->where('me.status', 'Y')
            ->where('me.fk_project_id', $id);
        $query->select(
            'me.*',
           MAS_EMP .'.emp_id as emp_id',
            DB::raw("CASE WHEN " . MAS_EMP . ".status = '0' THEN NULL ELSE " . MAS_EMP . ".emp_name END AS emp_name")
        );
        $data = $query->get();
        $datas = [
            'data' => $data,

        ];
        return $datas;
    }


    public function store()
    {
        $request = request();
        $action = ($request->actionType);
        $projectId = ($request->project_id);
        $employeeId = ($request->employee_id);
        $status = ($action == 'approve') ? 'Y' : 'N';
        $insert_array = [
            'acknowledge_status' => $status
        ];
        $this->where('fk_project_id', $projectId)
            ->where('employee_id', $employeeId)
            ->update($insert_array);
        return true;
    }

    public function att_store()
    {
        $request = request();
        $attendances = $request->input('attendances');
        $employeeIds = $request->input('employee_ids');
        $projectId = $request->input('project_id');
        foreach ($employeeIds as $index => $empId) {
            $attendanceStatus = $attendances[$index];
            $data = [
                'attendance_status' => $attendanceStatus,
            ];
            $this->where([
                'employee_id' => $empId,
                'fk_project_id' => $projectId,
            ])->update($data);
        }

        return back()->with('success', 'Attendance saved successfully!');
    }

    public function updates()
    {
        $request = request();
        $project_id =  ($request->project_id);
        $report_name = ($request->report_name);
        $DES_NAME = ($request->DES_NAME);
        $reported_date = ($request->reported_date);
        $cont_unit = decryptId($request->cont_unit);
        $cont_location = decryptId($request->cont_location);
        $cont_dept = decryptId($request->cont_dept);
        $start_date = ($request->start_date);
        $end_date = ($request->end_date);
        $start_time = ($request->start_time);
        $end_time = ($request->end_time);
        $theorystartdttime = ($start_date . $request->start_time);
        $theoryenddttime = ($end_date . $request->end_time);
        $meettitle = ($request->meeting_title);
        $meet_agenda = ($request->meet_agenda);
        $projectuniq = ($request->unique_id);
        $project_id = ($request->project_id);
        $employeeList = $request->employee;
        $employeeString = implode(',', $employeeList);
        $departmentList = $request->department;
        $decryptedIds = array_map('decryptId', $departmentList);
        $departmentString = implode(',', $decryptedIds);
        $departmentString = implode(',', $decryptedIds);

        if (!empty($sub_cat_id)) {
            $data = [
                'meeting_unique_id' => $projectuniq,
                'reporter_name'       => $report_name,
                'designation'         => $DES_NAME,
                'created_date_time'   => date('Y-m-d h:i:s', strtotime($reported_date)),
                'plant_id'            => $cont_unit,
                'location_id'         => $cont_location,
                'department'          => $cont_dept,
                'meeting_title'       => $meettitle,
                'meeting_agenda'      => $meet_agenda,
                'sdate'               => date('Y-m-d', strtotime($start_date)),
                'edate'               => date('Y-m-d', strtotime($end_date)),
                'meetingstarttime'    => date('H:i:s', strtotime($start_time)),
                'meetingendtime'      => date('H:i:s', strtotime($end_time)),
                'department_group'    => $departmentString,
                'emplist'             => $employeeString,
                'theorystartdttime'   => date('Y-m-d h:i:s', strtotime($theorystartdttime)),
                'theoryenddttime'     =>  date('Y-m-d h:i:s', strtotime($theoryenddttime)),
            ];
            $this->where('project_id', $project_id)->update($data);
        } else {
            $insert_array = [
                'meeting_unique_id' => $projectuniq,
                'reporter_name'       => $report_name,
                'designation'         => $DES_NAME,
                'created_date_time'   => date('Y-m-d h:i:s', strtotime($reported_date)),
                'plant_id'            => $cont_unit,
                'location_id'         => $cont_location,
                'department'          => $cont_dept,
                'meeting_title'       => $meettitle,
                'meeting_agenda'      => $meet_agenda,
                'sdate'               => date('Y-m-d', strtotime($start_date)),
                'edate'               => date('Y-m-d', strtotime($end_date)),
                'meetingstarttime'    => date('H:i:s', strtotime($start_time)),
                'meetingendtime'      => date('H:i:s', strtotime($end_time)),
                'department_group'    => $departmentString,
                'emplist'             => $employeeString,
                'theorystartdttime'   => date('Y-m-d h:i:s', strtotime($theorystartdttime)),
                'theoryenddttime'     =>  date('Y-m-d h:i:s', strtotime($theoryenddttime)),
            ];
            $this->create($insert_array);
        }
        return response()->json(['status' => 'success']);
    }

    public function deleterecord($id)
    {
        $update_data = array(
            'subcategory_status' => '0',
            'trash' => 'YES',
        );
        return $this->where('fk_cat_id', $id)->update($update_data);
    }
    public function deletee($id)
    {
        $update_data = array(
            'subcategory_status' => '0',
            'trash' => 'YES',
        );
        return $this->where('id', $id)->update($update_data);
    }

    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(PRO_EMP));
    }
}
