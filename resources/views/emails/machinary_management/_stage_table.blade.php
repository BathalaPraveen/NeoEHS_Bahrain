@php
    $cell = 'font-family: sans-serif; font-size: 14px; vertical-align: top;';
    $rows = [
        __('machinery.schedule_id') => $details['schedule_un_id'] ?? 'N/A',
        __('machinery.machine_name') => !empty($details['machine_id']) ? getMachinename($details['machine_id']) : '-',
        __('machinery.maintenance_type') => !empty($details['maintenance_id']) ? getMachinetype($details['maintenance_id']) : '-',
        __('machinery.maintenance_date') => !empty($details['maintenance_date']) ? Displaydateformat($details['maintenance_date']) : '-',
        __('machinery.engineer_name') => !empty($details['engineer_id']) ? getUsername($details['engineer_id']) : '-',
        __('machinery.scheduled_by') => !empty($details['scheduled_by']) ? getUsername($details['scheduled_by']) : '-',
        __('machinery.spare_part') => !empty($details['spare_part']) ? getSparePart($details['spare_part']) : '-',
        __('common.status') => $details['status_label'] ?? '',
    ];
    if (!empty($details['stage_label'])) {
        $rows[__('machinery.approval_stage')] = $details['stage_label'];
    }
    if (!empty($details['action_by'])) {
        $rows[__('common.app_rej_by')] = getUsername($details['action_by']);
    }
    if (!empty($details['action_datetime'])) {
        $rows[__('machinery.action_date_time')] = Displaydatetimeformat($details['action_datetime']);
    }
    if (!empty($details['remarks'])) {
        $rows[__('common.remarks')] = $details['remarks'];
    }
@endphp
<table role="presentation" border="0" cellpadding="0" cellspacing="0"
    style="border-collapse: separate; mso-table-lspace: 0pt; mso-table-rspace: 0pt; width: 100%;" width="100%">
    <tr>
        <td style="{{ $cell }}" valign="top">
            <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">
                {{ $introText ?? '' }}
            </p>
            <table role="presentation" border="1" cellpadding="0" cellspacing="0"
                style="border-collapse: separate; mso-table-lspace: 0pt; mso-table-rspace: 0pt; width: 100%;"
                width="100%">
                <tbody style="font-family:Nakheel Headline">
                    <tr>
                        <td colspan="4" align="center" style="{{ $cell }}" valign="top">
                            <b>{{ $headingText ?? __('machinery.schedule_approval_details') }}</b>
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
