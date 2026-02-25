<?php

namespace App\Jobs\Admin\Master;

use App\Models\Admin\Master\Company;
use App\Models\Admin\Master\Location;
use App\Models\Admin\Master\Unit;
use App\Models\UploadLog;
use App\Models\UploadLogError;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Shuchkin\SimpleXLSX;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;


// class ImportPositionJob implements ShouldQueue
class ImportUnitJob
{

    use Queueable;

    /**
     * Create a new job instance.
     */
    protected $details;

    public function __construct($details)
    {
        $this->details = $details;
    }

    public function handle(): void
    {
        $i = 1;

        $update_array = array(
            'upload_status' => 1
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
                $sno           = trim((string) $row[0]);
                $company_name  = trim((string) $row[1]);
                $location_name = trim((string) $row[2]);
                $unit_name = trim((string) $row[3]);

                if ($i == 1) {
                    if (count($row)<=4) {
                        if (
                            $sno != 'SNo' ||
                            $company_name != 'Company ID'||
                            $location_name != 'Location ID'||
                            $unit_name != 'Unit Name'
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
                        Session::flash('error', 'Header Column Not Match!');
                        $cond_error_datas[] = $error_data_1;
                        $i++;
                        break;
                    }
                }
                if ($company_name == '') {
                    $error_data = array(
                        'upload_id' => $this->details['log_id'],
                        'line_no' => $i,
                        'error' => 'Company name is missing',
                    );
                    Session::flash('error', 'Company name is missing!');
                    $cond_error_datas[] = $error_data;
                    $i++;
                    continue;
                }



                if ($location_name == '') {

                    $error_data = array(

                        'upload_id' => $this->details['log_id'],
                        'line_no' => $i,
                        'error' => 'Location name is missing',
                    );
                    Session::flash('error', 'Location name is missing!');
                    $cond_error_datas[] = $error_data;
                    $i++;
                    continue;
                }
                if ($unit_name == '') {

                    $error_data = array(

                        'upload_id' => $this->details['log_id'],
                        'line_no' => $i,
                        'error' => 'Unit name is missing',
                    );
                    Session::flash('error', 'Unit name is missing!');
                    $cond_error_datas[] = $error_data;
                    $i++;
                    continue;
                }


                $UnitExist = Unit::where('company_id', $company_name)
                    ->where('location_id', $location_name)
                    ->where('unit_name', $unit_name)
                    ->exists();

                if ($UnitExist) {
                    $cond_error_datas[] = [
                        'upload_id' => $this->details['log_id'],
                        'line_no' => $i,
                        'error' => 'Unit name already exists for this company',
                    ];
                    $i++;
                    continue;
                }


                $data = [
                    'company_id' => $company_name,
                    'unit_id' => getsequence('unit'),
                    'location_id' => $location_name,
                    'unit_name' => $unit_name,
                    'created_by' => $this->details['user_id'],
                ];
                Log::info('Location insert data', $data);

                Unit::create($data);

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
