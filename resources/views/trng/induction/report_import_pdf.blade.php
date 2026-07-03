@extends('admin.layouts.pdf-layout')
@section('title', __('training.pdf_hse_report'))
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

                $trng_status_label = config('trng_status_label');

                $current_date = now()->toDateString();
                $start_date = $value->tr_start_date;
                $end_date = $value->tr_end_date;

                $stat = $value->tr_app_status;

                if ($stat == 0) {
                $status = $trng_status_label[0]; // Drafted
                } elseif ($start_date && $start_date > $current_date) {
                $status = $trng_status_label[1]; // Scheduled
                } elseif ($start_date && $end_date && $current_date >= $start_date && $current_date <= $end_date) {
                    $status=$trng_status_label[4]; // In Progress
                    } elseif ($end_date && $current_date> $end_date) {
                    $status = $trng_status_label[3]; // Completed
                    } else {
                    $status = $trng_status_label[2]; // Irrelevant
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
                        @php
                        $startDate = $value->tr_start_date ? Displaydateformat($value->tr_start_date) : '';
                        $startTime = $value->tr_start_time ?? '';
                        @endphp
                        {{ $startDate . ' & ' . $startTime }}
                    </td>

                    <td style='padding: 7px;border: 0.5px solid'>
                        @php
                        $endDate = $value->tr_end_date ? Displaydateformat($value->tr_end_date) : '';
                        $endTime = $value->tr_end_time ?? '';
                        @endphp
                        {{ $endDate . ' & ' . $endTime }}
                    </td>

                    <td style='padding: 7px;border: 0.5px solid'>
                        @php
                        try {
                        if (
                        empty($value->tr_start_date) || empty($value->tr_start_time) ||
                        empty($value->tr_end_date) || empty($value->tr_end_time)
                        ) {
                        echo '-';
                        } else {
                        $startRaw = $value->tr_start_date . ' ' . $value->tr_start_time;
                        $endRaw = $value->tr_end_date . ' ' . $value->tr_end_time;

                        $start = \Carbon\Carbon::parse($startRaw);
                        $end = \Carbon\Carbon::parse($endRaw);

                        if ($end->lt($start)) {
                        echo '-';
                        } else {
                        $minutes = $start->diffInMinutes($end);
                        $hours = intdiv($minutes, 60);
                        $mins = $minutes % 60;

                        echo $hours . ' ' . __('training.pdf_hour') . ' ' .
                        $mins . ' ' . __('training.pdf_minute'); }
                        }
                        } catch (\Exception $e) {
                        echo '-';
                        }
                        @endphp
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