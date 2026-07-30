<?php

namespace App\Models\safety_meeting;

use App\Models\Employee\Employee;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Log;

class Meeting_Employee_Model extends Model
{
    use  HasFactory;
    protected $table = MEET_EMP;
    protected $primaryKey = 'meeting_employee_id';
    protected $fillable = [
        'fk_meeting_id',
        'login_employee_id',
        'acknowledge_status',
        'attendance_status',
        'status',
        'trash',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at'
    ];

    protected $attributes = [
        'status' => '1',
        'trash' => 'NO',
    ];
    public function getAcknowldge_details($id)
    {
        $query = DB::table(MEET_EMP)
            ->leftJoin(SAFETY_MEET, MEET_EMP . '.fk_meeting_id', '=', SAFETY_MEET . '.meeting_id')
            ->leftJoin(MAS_EMP, MEET_EMP . '.login_employee_id', '=', MAS_EMP . '.user_id')
            ->where(MEET_EMP . '.status', '1')
            ->where(MEET_EMP . '.fk_meeting_id', $id)
            ->select(
                MEET_EMP . '.*',
                MAS_EMP . '.emp_id as emp_id',
                DB::raw("CASE WHEN " . MAS_EMP . ".status = '0' THEN NULL ELSE " . MAS_EMP . ".emp_name END AS emp_name")
            );
        $data = $query->get();
        return [
            'data' => $data
        ];
    }



    public function store()
    {
        $request = request();
        $action = ($request->actionType);
        $meetingId = ($request->meeting_id);
        $employeeId = ($request->employee_id);

        $status = ($action == 'approve') ? 'Y' : 'N';

        $insert_array = [
            'acknowledge_status' => $status
        ];

        $this->where('fk_meeting_id', $meetingId)
            ->where('login_employee_id', $employeeId)
            ->update($insert_array);
        return true;
    }
    public function att_store()
    {
        $request = request();


        $attendances = $request->input('attendances');
        $employeeIds = $request->input('employee_ids');
        $meetingId = $request->input('meeting_id');

        foreach ($employeeIds as $index => $empId) {
            $attendanceStatus = $attendances[$index];

            $data = [
                'attendance_status' => $attendanceStatus,
            ];

            $this->where([
                'login_employee_id' => $empId,
                'fk_meeting_id' => $meetingId,
            ])->update($data);
        }

        return back()->with('success', 'Attendance saved successfully!');
    }
    public function updates()
    {
        $request = request();
        $meeting_id =  ($request->meeting_id);
        $report_name = ($request->report_name);
        $atar_report_id = ($request->atar_report_id);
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
        $meetuniq = ($request->unique_id);

        $meeting_id = ($request->meeting_id);

        $employeeList = $request->employee;
        $employeeString = implode(',', $employeeList);
        $departmentList = $request->department;

        $decryptedIds = array_map('decryptId', $departmentList);
        $departmentString = implode(',', $decryptedIds);
        $departmentString = implode(',', $decryptedIds);



        if (!empty($sub_cat_id)) {
            // Update existing subcategory
            $data = [
                'meeting_unique_id' => $meetuniq,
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
                'created_by'          => Auth::id(),
            ];
            $this->where('meeting_id', $meeting_id)->update($data);
        } else {
            // Create new subcategory - call store logic
            $insert_array = [
                'meeting_unique_id' => $meetuniq,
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
                'updated_by'          => Auth::id(),
            ];
            $this->create($insert_array);
        }


        return response()->json(['status' => 'success']);
    }

    public function deleterecord($id)
    {
        // dd($id);
        $update_data = array(
            'subcategory_status' => '0',
            'trash' => 'YES',
        );
        return $this->where('fk_cat_id', $id)->update($update_data);
    }
    public function deletee($id)
    {
        // dd($id);
        $update_data = array(
            'subcategory_status' => '0',
            'trash' => 'YES',
        );
        return $this->where('id', $id)->update($update_data);
    }

    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(MEET_EMP));
    }
}
