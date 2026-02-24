<?php

namespace App\Jobs\Admin\Standard;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Shuchkin\SimpleXLSX;
use App\Models\UploadLog;
use App\Models\UploadLogError;
use Illuminate\Support\Facades\Session;
use App\Models\Admin\Audit\Master\Standard;

class ImportStandardJob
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
                $sno = trim($row['0']);
                $standard_id = trim($row['1']);
                $standard_name = trim($row['2']);
                $description = trim($row['3']);

                if ($i == 1) {
                    if (count($row) <= 4) {
                        if (
                            $sno != 'S No' ||
                            $standard_id != 'Standard ID' ||
                            $standard_name != 'Standard Name' ||
                            $description != 'Description'
                        ) {
                            $error_data_1 = array(
                                'upload_id' => $this->details['log_id'],
                                'line_no' =>  $i,
                                'error' => 'Header Column Name Not Match',
                            );
                            Session::flash('error', 'Header Column Name Not Match!');
                            $cond_error_datas[] = $error_data_1;
                            $i++;
                            break;
                        }
                        $i++;
                        continue;
                    } else {
                        $error_data_1 = array(
                            'upload_id' => $this->details['log_id'],
                            'line_no' => $i,
                            'error' => 'Header Column Not Match',
                        );
                        Session::flash('error', 'Header Column Name Not Match!');
                        $cond_error_datas[] = $error_data_1;
                        $i++;
                        break;
                    }
                }

                if ($standard_id == '') {

                    $cond_error_data = array(
                        'upload_id' => $this->details['log_id'],
                        'line_no' => $i,
                        'error' => 'Standard Id is missing',
                    );
                    Session::flash('error', 'Standard Id is missing!');
                    $cond_error_datas[] = $cond_error_data;

                    $i++;
                    continue;
                }


                // if ($description == '') {

                //     $cond_error_data = array(
                //         'upload_id' => $this->details['log_id'],
                //         'line_no' => $i,
                //         'error' => 'Description is missing',
                //     );
                //     Session::flash('error', 'Description is missing!');
                //     $cond_error_datas[] = $cond_error_data;

                //     $i++;
                //     continue;
                // }


                if ($standard_name == '') {

                    $cond_error_data = array(
                        'upload_id' => $this->details['log_id'],
                        'line_no' => $i,
                        'error' => 'Business Unit Name is missing',
                    );
                    Session::flash('error', 'Standard Name is missing!');
                    $cond_error_datas[] = $cond_error_data;

                    $i++;
                    continue;
                } else {

                    $standard_name_exits = Standard::where('standard_name', $standard_name)->get();
                    try {

                        if (count($standard_name_exits) > 0) {
                            $cond_error_data = array(
                                'upload_id' => $this->details['log_id'],
                                'line_no' => $i,
                                'error' => 'Standard Name Already Exist',
                            );
                            Session::flash('error', 'Standard Name Already Exist!');
                            $cond_error_datas[] = $cond_error_data;
                            $i++;
                            continue;
                        }
                    } catch (\Exception $ex) {
                        $cond_error_data = array(
                            'upload_id' => $this->details['log_id'],
                            'line_no' => $i,
                            'error' => 'Invalid Data',
                        );
                        Session::flash('error', 'Invalid Data!');
                        $cond_error_datas[] = $cond_error_data;
                    }
                }

                $data = array(
                    'standard_id' => getsequence('standard'),
                    'standard_name' => $standard_name,
                    'description' => $description,
                    'created_by' => $this->details['user_id']
                );
                // dd($data);
                Standard::create($data);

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
