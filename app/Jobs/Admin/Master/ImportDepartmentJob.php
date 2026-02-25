<?php

namespace App\Jobs\Admin\Master;

use App\Models\Admin\Master\Department;
use App\Models\UploadLog;
use App\Models\UploadLogError;
use Illuminate\Foundation\Queue\Queueable;
use Shuchkin\SimpleXLSX;
use Illuminate\Support\Facades\Session;

class ImportDepartmentJob
{
    use Queueable;

    protected $details;

    public function __construct($details)
    {
        $this->details = $details;
    }

    public function handle(): void
    {
        $i = 1;
        $cond_error_datas = [];

        // Mark upload as processing
        UploadLog::where('id', $this->details['log_id'])->update([
            'upload_status' => 1
        ]);

        $xlsx = SimpleXLSX::parse($this->details['path']);

        /* ---------------- EMPTY FILE CHECK ---------------- */
        if (!$xlsx || count($xlsx->rows()) <= 1) {

            UploadLog::where('id', $this->details['log_id'])->update([
                'upload_status' => 3
            ]);

            UploadLogError::insert([
                'upload_id' => $this->details['log_id'],
                'line_no'   => 1,
                'error'     => 'Empty data',
            ]);

            return;
        }

        /* ---------------- ROW LOOP ---------------- */
        foreach ($xlsx->rows() as $row) {

            $sno              = trim((string) ($row[0] ?? ''));
            $company_id       = trim((string) ($row[1] ?? ''));
            $location_id      = trim((string) ($row[2] ?? ''));
            $unit_id          = trim((string) ($row[3] ?? ''));
            $department_name  = trim((string) ($row[4] ?? ''));

            /* ---------------- HEADER VALIDATION ---------------- */
            if ($i === 1) {

                if (count($row) !== 5) {
                    $cond_error_datas[] = [
                        'upload_id' => $this->details['log_id'],
                        'line_no'   => $i,
                        'error'     => 'Header Column Count Not Match',
                    ];
                    break;
                }

                if (
                    $sno !== 'SNo' ||
                    $company_id !== 'Company ID' ||
                    $location_id !== 'Location ID' ||
                    $unit_id !== 'Unit ID' ||
                    $department_name !== 'Department Name'
                ) {
                    $cond_error_datas[] = [
                        'upload_id' => $this->details['log_id'],
                        'line_no'   => $i,
                        'error'     => 'Header Column Name Not Match',
                    ];
                    break;
                }

                $i++;
                continue;
            }

            /* ---------------- FIELD VALIDATION ---------------- */
            if ($company_id === '') {
                $cond_error_datas[] = [
                    'upload_id' => $this->details['log_id'],
                    'line_no'   => $i,
                    'error'     => 'Company ID is missing',
                ];
                $i++;
                continue;
            }

            if ($location_id === '') {
                $cond_error_datas[] = [
                    'upload_id' => $this->details['log_id'],
                    'line_no'   => $i,
                    'error'     => 'Location ID is missing',
                ];
                $i++;
                continue;
            }

            if ($unit_id === '') {
                $cond_error_datas[] = [
                    'upload_id' => $this->details['log_id'],
                    'line_no'   => $i,
                    'error'     => 'Unit ID is missing',
                ];
                $i++;
                continue;
            }

            if ($department_name === '') {
                $cond_error_datas[] = [
                    'upload_id' => $this->details['log_id'],
                    'line_no'   => $i,
                    'error'     => 'Department name is missing',
                ];
                $i++;
                continue;
            }

            /* ---------------- DUPLICATE CHECK ---------------- */
            $departmentExist = Department::where('company_id', $company_id)
                ->where('location_id', $location_id)
                ->where('unit_id', $unit_id)
                ->where('department_name', $department_name)
                ->exists();

            if ($departmentExist) {
                $cond_error_datas[] = [
                    'upload_id' => $this->details['log_id'],
                    'line_no'   => $i,
                    'error'     => 'Department already exists for this company, location & unit',
                ];
                $i++;
                continue;
            }

            /* ---------------- INSERT ---------------- */
            Department::create([
                'company_id'      => $company_id,
                'location_id'     => $location_id,
                'unit_id'         => $unit_id,
                'department_id'   => getsequence('department'),
                'department_name' => $department_name,
                'created_by'      => $this->details['user_id'],
            ]);

            $i++;
        }

        /* ---------------- FINAL STATUS ---------------- */
        if (!empty($cond_error_datas)) {

            UploadLogError::insert($cond_error_datas);

            UploadLog::where('id', $this->details['log_id'])->update([
                'upload_status' => 3
            ]);

        } else {

            UploadLog::where('id', $this->details['log_id'])->update([
                'upload_status' => 2
            ]);

            Session::flash('success', 'Upload completed successfully.');
        }
    }
}
