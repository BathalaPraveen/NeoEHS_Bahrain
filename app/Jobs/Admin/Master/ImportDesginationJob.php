<?php

namespace App\Jobs\Admin\Master;

use App\Models\Admin\Master\Designation;
use App\Models\Admin\Master\Employee;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Shuchkin\SimpleXLSX;
use App\Models\UploadLog;
use App\Models\UploadLogError;
use Illuminate\Support\Facades\Session;

class ImportDesginationJob
{

    protected $details;

    public function __construct($details)
    {
        $this->details = $details;
    }

    public function handle()
    {
        $i = 1;
        $update_array = array(
            'upload_status' => 1,
        );
        UploadLog::where('id', $this->details['log_id'])
            ->update($update_array);

        $xlsx = SimpleXLSX::parse($this->details['path']);
        $cond_error_datas = [];

        if (!$xlsx || count($xlsx->rows()) <= 1) {
            UploadLog::where('id', $this->details['log_id'])->update([
                'upload_status' => 3,
            ]);

            $error_data_1 = array(
                'upload_id' => $this->details['log_id'],
                'line_no' =>  $i,
                'error' => 'Empty data',
            );
            Session::flash('error', 'Empty data');
            $cond_error_datas[] = $error_data_1;
        } else {

            foreach ($xlsx->rows() as $row) {
                if ($i == 1) {
                    if (count($row) === 3) {
                    } else {
                        $error_data = array(
                            'upload_id' => $this->details['log_id'],
                            'line_no' => $i,
                            'error' => 'Header Column not match',
                        );
                        Session::flash('error', 'Header Column not match.');
                        $cond_error_datas[] = $error_data;
                        $i++;
                        break;
                    }
                    if (
                        trim($row[0]) != 'S.No' ||
                        trim($row[1]) != 'Designation Name' ||
                        trim($row[2]) != 'User Role ID'

                    ) {
                        $error_data = array(
                            'upload_id' => $this->details['log_id'],
                            'line_no' => $i,
                            'error' => 'Header Column Name Not Match',
                        );
                        Session::flash('error', 'Header Column Name Not Match.');
                        $cond_error_datas[] = $error_data;
                        $i++;
                        continue;
                    }
                    $i++;
                    continue;
                }

                $sno = trim($row[0]);
                $designation_name = trim($row[1]);
                $user_role_id = trim($row[2]);
                // dd($user_role_id);


                if ($designation_name == '') {
                    $error_data = array(
                        'upload_id' => $this->details['log_id'],
                        'line_no' => $i,
                        'error' => 'Designation is missing',
                    );
                    Session::flash('error', 'Designation is missing.');
                    $cond_error_datas[] = $error_data;
                    $i++;
                    continue;
                }
                 $designationExist = Designation::where('designation_name', $designation_name)->get();
                if ($designationExist->isNotEmpty()) {
                    $error_data = array(
                        'upload_id' => $this->details['log_id'],
                        'line_no' => $i,
                        'error' => 'Designation Already Exist',
                    );
                    Session::flash('error', 'Designation Already Exist.');
                    $cond_error_datas[] = $error_data;
                    $i++;
                    continue;
                }

                if ($user_role_id == '') {
                    $error_data = array(
                        'upload_id' => $this->details['log_id'],
                        'line_no' => $i,
                        'error' => 'User Role missing',
                    );
                    Session::flash('error', 'User Role missing.');
                    $cond_error_datas[] = $error_data;
                    $i++;
                    continue;
                }

             
                $data = array(
                    'designation_id' => getsequence('designation'),
                    'designation_name' => $designation_name,
                    'role' => $user_role_id,
                    'created_by' => $this->details['user_id']
                );

                

                Designation::create($data);

                $i++;
            }
        }

        if (count($cond_error_datas) > 0) {
            UploadLogError::insert($cond_error_datas);
            $final_update_array = array(
                'upload_status' => 3,
            );
        } else {
            $final_update_array = array(
                'upload_status' => 2,
            );
            Session::flash('success', 'Upload completed successfully.');
        }

        UploadLog::where('id', $this->details['log_id'])->update($final_update_array);
    }
}
