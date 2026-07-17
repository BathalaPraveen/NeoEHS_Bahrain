@extends('admin.layouts.pdf-layout')
@section('title', 'Incident Reporting PDF')
@section('pdf')
<div style="width:100%;"  dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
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
            @php
                $eventDateTime = isset($value->event_date) && isset($value->event_time)
                ? $value->event_date . ' ' . $value->event_time
                : null;
            @endphp
            <tr>
                <td style='padding: 7px;border: 0.5px solid;text-align:center'>
                    {{ $i }}
                </td>
                <td style='padding: 7px;border: 0.5px solid'>
                    {{ $value->incident_notify_id }}
                </td>
                <td style='padding: 7px;border: 0.5px solid'>
                    {{ $value->company_name }}
                </td>
                <td style='padding: 7px;border: 0.5px solid'>
                    {{ $value->location_name }}
                </td>
                <td style='padding: 7px;border: 0.5px solid'>
                    {{ $value->unit_name }}
                </td>
                <td style='padding: 7px;border: 0.5px solid'>
                    {{ $value->department_name }}
                </td>
                <td style='padding: 7px;border: 0.5px solid'>
                    {{ $value->event_type_names }}
                </td>
                <td style='padding: 7px;border: 0.5px solid'>
                    {{ Displaydatetimeformat($eventDateTime) }}
                </td>
                <td style='padding: 7px;border: 0.5px solid'>
                    {{ $value->event_report_name }}
                </td>
                <td style='padding: 7px;border: 0.5px solid'>
                    {{strip_tags(getIncRepStatus($value->ins_app_status)) }}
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
