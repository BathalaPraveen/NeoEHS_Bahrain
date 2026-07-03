@extends('admin.layouts.pdf-layout')
@section('title', __('training.pdf_visitor_title'))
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
                $visitor_status = config('visitor_status');

                $current_date = now()->toDateString();
                $start_date = $value->vst_start_date;
                $end_date = $value->vst_end_date;

                $stat = $value->vst_app_status;

                if ($stat == 0) {
                $status = $visitor_status[0]; // Drafted
                } elseif ($start_date && $start_date > $current_date) {
                $status = $visitor_status[1]; // Scheduled
                } elseif ($start_date && $end_date && $current_date >= $start_date && $current_date <= $end_date) {
                    $status=$visitor_status[4]; // In Progress
                    } elseif ($end_date && $current_date> $end_date) {
                    $status = $visitor_status[3]; // Completed
                    } else {
                    $status = $visitor_status[2]; // Irrelevant
                    }

                    @endphp
                    <td style='padding: 7px;border: 0.5px solid;text-align:center'>
                        {{ $i }}
                    </td>
                    <td style='padding: 7px;border: 0.5px solid'>
                        {{ $value->vst_uni_id }}
                    </td>
                    <td style='padding: 7px;border: 0.5px solid'>
                        {{ getCompanyname($value->vst_comp_id) }}
                    </td>
                    <td style='padding: 7px;border: 0.5px solid'>
                        {{ getLocationname($value->vst_area_id)}}
                    </td>
                    <td style='padding: 7px;border: 0.5px solid'>
                        {{ getUnitname($value->vst_unit_id) }}
                    </td>
                    <td style='padding: 7px;border: 0.5px solid'>
                        {{getDepartment($value->vst_dept_id) }}
                    </td>
                    <td style='padding: 7px;border: 0.5px solid'>
                        {{ Displaydateformat($value->vst_start_date) }}
                    </td>
                    <td style='padding: 7px;border: 0.5px solid'>
                        {{ Displaydateformat($value->vst_end_date) }}
                    </td>
                    <td style='padding: 7px;border: 0.5px solid'>
                        {{ Displaydatetimeformat($value->vst_report_datetime) }}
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