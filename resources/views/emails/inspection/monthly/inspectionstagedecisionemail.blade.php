@extends('emails.layouts.email')
@section('content')
@php
    $cell = 'font-family: sans-serif; font-size: 14px; vertical-align: top;';
    $rows = [
        ($details['id_label'] ?? __('safety_inspection_management.inspection_id')) => $details['ref_no'] ?? 'N/A',
        __('safety_inspection_management.reporter_name') => getUsername($details['reporter_id'] ?? null),
        __('safety_inspection_management.reporters_designation') => getUserdesignation($details['reporter_desg_id'] ?? null),
        __('safety_inspection_management.reported_date_time_col') => Displaydatetimeformat($details['report_datetime'] ?? null),
        __('common.company_name') => getCompanyname($details['comp_id'] ?? null),
        __('common.loc_name') => getLocationname($details['area_id'] ?? null),
        __('common.unit_name') => getUnitname($details['building_id'] ?? null),
        __('common.dept_name') => getDepartment($details['dept_id'] ?? null),
        __('safety_inspection_management.approval_stage') => $details['stage_label'] ?? '',
        __('common.status') => $details['status_label'] ?? '',
        __('safety_inspection_management.action_by') => getUsername($details['action_by'] ?? null),
        __('safety_inspection_management.action_date_time') => Displaydatetimeformat($details['action_datetime'] ?? null),
        __('safety_inspection_management.remarks') => $details['remarks'] ?? '',
    ];
@endphp
<table role="presentation" border="0" cellpadding="0" cellspacing="0"
    style="border-collapse: separate; mso-table-lspace: 0pt; mso-table-rspace: 0pt; width: 100%;" width="100%">
    <tr>
        <td style="{{ $cell }}" valign="top">
            <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">
                {{ $details['subject'] ?? '' }}
            </p>
            <table role="presentation" border="1" cellpadding="0" cellspacing="0"
                style="border-collapse: separate; mso-table-lspace: 0pt; mso-table-rspace: 0pt; width: 100%;"
                width="100%">
                <tbody style="font-family:Nakheel Headline">
                    <tr>
                        <td colspan="4" align="center" style="{{ $cell }}" valign="top">
                            <b>{{ $details['title'] ?? __('safety_inspection_management.inspection_details') }}</b>
                        </td>
                    </tr>
                    @foreach ($rows as $label => $value)
                        <tr>
                            <td style="{{ $cell }}" valign="top"><b>{{ $label }}</b></td>
                            <td colspan="3" style="{{ $cell }}" valign="top">{{ $value }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </td>
    </tr>
</table>
@stop
