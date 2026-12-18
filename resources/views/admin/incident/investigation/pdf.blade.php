@extends('admin.layouts.pdf-layout')
@section('title', 'Investigation PDF')
@section('pdf')
<div style="width:100%;" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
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
                    {{ $value->unit_name}}
                </td>
                <td style='padding: 7px;border: 0.5px solid'>
                    {{ $value->location_name}}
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
                @php
                    $invData = $value->IncidentInvestigationData ?? $value;
                    $revName = !empty($value->log_reviewed_by) ? $value->log_reviewed_by : (($invData->reviewed_status ?? '') === 'A' && !empty($invData->reviewed_by) ? getUsername($invData->reviewed_by) : '-');
                    $revDate = !empty($value->log_review_datetime) ? Displaydatetimeformat($value->log_review_datetime) : (($invData->reviewed_status ?? '') === 'A' && !empty($invData->reviewed_date) ? Displaydatetimeformat($invData->reviewed_date) : '-');
                    $verName = !empty($value->log_verified_by) ? $value->log_verified_by : (($invData->verified_status ?? '') === 'A' && !empty($invData->verified_by) ? getUsername($invData->verified_by) : '-');
                    $verDate = !empty($value->log_verifier_datetime) ? Displaydatetimeformat($value->log_verifier_datetime) : (($invData->verified_status ?? '') === 'A' && !empty($invData->verified_date) ? Displaydatetimeformat($invData->verified_date) : '-');
                    $appName = !empty($value->log_approved_by) ? $value->log_approved_by : (($invData->approved_status ?? '') === 'A' && !empty($invData->approved_by) ? getUsername($invData->approved_by) : '-');
                    $appDate = !empty($value->log_approve_datetime) ? Displaydatetimeformat($value->log_approve_datetime) : (($invData->approved_status ?? '') === 'A' && !empty($invData->approved_date) ? Displaydatetimeformat($invData->approved_date) : '-');
                @endphp
                <td style='padding: 7px;border: 0.5px solid'>
                    {{ $revName }}
                </td>
                <td style='padding: 7px;border: 0.5px solid'>
                    {{ $revDate }}
                </td>
                <td style='padding: 7px;border: 0.5px solid'>
                    {{ $verName }}
                </td>
                <td style='padding: 7px;border: 0.5px solid'>
                    {{ $verDate }}
                </td>
                <td style='padding: 7px;border: 0.5px solid'>
                    {{ $appName }}
                </td>
                <td style='padding: 7px;border: 0.5px solid'>
                    {{ $appDate }}
                </td>
                <td style='padding: 7px;border: 0.5px solid'>
                    {{strip_tags( $value->inc_form_status_name) }}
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

