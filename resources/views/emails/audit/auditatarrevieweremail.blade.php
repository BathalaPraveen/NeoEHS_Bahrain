@extends('emails.layouts.email')
@section('content')
@php
    $cell = 'font-family: sans-serif; font-size: 14px; vertical-align: top;';
    $rows = [
        __('audit.ca_reference_no') => $details['ref_no'] ?? 'N/A',
        __('audit.audit_id') => $details['audit_id'] ?? '',
        __('common.company_name') => getCompanyname($details['comp_id'] ?? null),
        __('common.loc_name') => getLocationname($details['loc_id'] ?? null),
        __('common.unit_name') => getUnitname($details['unit_id'] ?? null),
        __('common.dept_name') => getDepartment($details['dept_id'] ?? null),
        __('audit.description') => $details['nc_description'] ?? '',
        __('audit.action_by') => getUsername($details['action_by_id'] ?? null),
        __('audit.target_date') => Displaydateformat($details['target_date'] ?? null),
        __('common.status') => $details['status_label'] ?? '',
    ];
    if (!empty($details['action_by'])) {
        $rows += [
        __('audit.approval_stage') => $details['stage_label'] ?? '',
        __('common.app_rej_by') => getUsername($details['action_by'] ?? null),
        __('audit.action_date_time') => Displaydatetimeformat($details['action_datetime'] ?? null),
        __('audit.remarks') => $details['remarks'] ?? '',
        ];
    }
@endphp
<table role="presentation" border="0" cellpadding="0" cellspacing="0"
    style="border-collapse: separate; mso-table-lspace: 0pt; mso-table-rspace: 0pt; width: 100%;" width="100%">
    <tr>
        <td style="{{ $cell }}" valign="top">
            <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">
                {{ __('audit.stage_waiting_mail_msg', ['record' => __('audit.record_atar'), 'stage' => __('common.reviewer')]) }}
            </p>
            <table role="presentation" border="1" cellpadding="0" cellspacing="0"
                style="border-collapse: separate; mso-table-lspace: 0pt; mso-table-rspace: 0pt; width: 100%;"
                width="100%">
                <tbody style="font-family:Nakheel Headline">
                    <tr>
                        <td colspan="4" align="center" style="{{ $cell }}" valign="top">
                            <b>{{ __('audit.atar_details') }}</b>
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
