<?php

namespace App\Models\safety_meeting;

use App\Models\Employee\Employee;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;


use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Log;

class Meeting_Event_Model extends Model
{
    use  HasFactory;
    protected $table = MEET_EVENT;
    protected $primaryKey = 'event_id';
    protected $fillable = [
        'fk_meeting_id',
        'event_title',
        'filename',
        'filepath',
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

    public function store()
    {
        $request = request();
        $event = $request->event;
        $event_id = $request->event_id;
        $files = $request->file('useeafterfix');
        $existing_images = $request->existing_image;
        $meetingId = $request->meeting_id;
        $destinationPath = storage_path('app/public/task_image');
        foreach ($event as $index => $eve) {
            $file = $files[$index] ?? null;
            $eventid = $event_id[$index] ?? null;
            $fileName = null;
            $filePath = null;
            if ($file) {
                $fileName = Str::uuid()->toString() . '.' . $file->getClientOriginalExtension();
                $filePath = 'storage/task_image/' . $fileName;
                $file->move($destinationPath, $fileName);
            } elseif (!empty($existing_images[$index])) {
                $filePath = $existing_images[$index];
                $fileName = basename($filePath);
            }
            $insert_array = [
                'fk_meeting_id' => $meetingId,
                'event_title' => $eve,
                'filename' => $fileName,
                'filepath' => $filePath,
            ];
            if ($eventid) {
                $this->where('event_id', $eventid)->update($insert_array);
            } else {
                $this->insert($insert_array);
            }
        }
        return true;
    }



    public function updates()
    {
        $request = request();
        $meeting_id =  $request->meeting_id;
        $report_name = $request->report_name;
        $atar_report_id = $request->atar_report_id;
        $DES_NAME = $request->DES_NAME;
        $reported_date = $request->reported_date;
        $cont_unit = decryptId($request->cont_unit);
        $cont_location = decryptId($request->cont_location);
        $cont_dept = decryptId($request->cont_dept);
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $start_time = $request->start_time;
        $end_time = $request->end_time;
        $theorystartdttime = $start_date . $request->start_time;
        $theoryenddttime = $end_date . $request->end_time;
        $meettitle = $request->meeting_title;
        $meet_agenda = $request->meet_agenda;
        $meetuniq = $request->unique_id;
        $meeting_id = $request->meeting_id;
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
                'updated_by'          => Auth::id(),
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
                'theoryenddttime'     => date('Y-m-d h:i:s', strtotime($theoryenddttime)),
                'created_by'          => Auth::id(),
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
            'status' => '0',
            'trash' => 'YES',
        );
        return $this->where('event_id', $id)->update($update_data);
    }


    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(MEET_EVENT));
    }
}
