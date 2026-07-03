@extends('admin.layouts.pdf-layout')
@section('title', __('training.pdf_hse_training'))
@section('pdf')
<div style="width:100%;">
    <table class="table" style="width:100%;border: 0.5px solid;">
        <thead>
            <tr style="background-color: #f2f2f2;">
                @foreach ($header as $key => $value)
                <td style='padding: 7px;border: 0.5px solid;font-weight:bold;text-align:center;'>
                    {{ $value }}
                </td>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @php
            $i = 1;
            @endphp
            @foreach ($content as $key => $value)
            <tr>
                @php
                $attendance = $value->img_attendance_submit_method;
                $trng_status_label = config('trng_status_label');

                $current_date = now()->toDateString();
                $start_date = $value->tr_start_date;
                $end_date = $value->tr_end_date;
                $stat = $value->tr_app_status;

                if ($stat == 0) {
                $status = $trng_status_label[0];
                } elseif ($start_date > $current_date) {
                $status = $trng_status_label[1];
                } elseif ($current_date >= $start_date && $current_date <= $end_date) {
                    $status=$trng_status_label[4];
                    } elseif ($current_date> $end_date && empty($attendance)) {
                    $status = $trng_status_label[8];
                    } elseif ($current_date > $end_date && !empty($attendance)) {
                    $status = $trng_status_label[3];
                    } else {
                    $status = $trng_status_label[2];
                    }
                    @endphp

                    <td style='padding: 7px;border: 0.5px solid;text-align:center'>
                        {{ $i }}
                    </td>
                    <td style='padding: 7px;border: 0.5px solid'>
                        {{ $value->tr_uni_id }}
                    </td>
                    <td style='padding: 7px;border: 0.5px solid'>
                        {{ getCompanyname($value->tr_comp_id) }}
                    </td>
                    <td style='padding: 7px;border: 0.5px solid'>
                        {{ getLocationname($value->tr_area_id)}}
                    </td>
                    <td style='padding: 7px;border: 0.5px solid'>
                        {{ getUnitname($value->tr_unit_id) }}
                    </td>
                    <td style='padding: 7px;border: 0.5px solid'>
                        {{getDepartment($value->tr_dept_id) }}
                    </td>
                    <td style='padding: 7px;border: 0.5px solid'>
                        {{ Displaydateformat($value->tr_start_date) }}
                    </td>
                    <td style='padding: 7px;border: 0.5px solid'>
                        {{ Displaydateformat($value->tr_end_date) }}
                    </td>
                    <td style='padding: 7px;border: 0.5px solid'>
                        {{ Displaydatetimeformat($value->tr_report_datetime) }}
                    </td>
                    <td style='padding: 7px;border: 0.5px solid'>
                        {{ strip_tags($status) }}
                    </td>

            </tr>
            @php
            $i++;
            @endphp
            @endforeach
        </tbody>
    </table>
    <br>
</div>
@stop