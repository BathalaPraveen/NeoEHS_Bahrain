@php
    $cell = 'font-family: sans-serif; font-size: 14px; vertical-align: top;';
    $rows = [
        __('document.document_manage_id') => $details['document_id'] ?? 'N/A',
        __('document.document_name') => $details['document_name'] ?? '-',
        __('document.document_type') => !empty($details['document_type_name'])
            ? $details['document_type_name']
            : ($details['document_doc_type'] ?? '-'),
        __('common.reporter_name') => !empty($details['document_reporter_id']) ? getUsername($details['document_reporter_id']) : '-',
        __('document.reporter_designation') => !empty($details['document_reporter_desg_id']) ? getUserdesignation($details['document_reporter_desg_id']) : '-',
        __('common.reported_date_time') => !empty($details['document_report_datetime']) ? Displaydatetimeformat($details['document_report_datetime']) : '-',
        __('administration.comp') => !empty($details['document_comp_id']) ? getCompanyname($details['document_comp_id']) : '-',
        __('common.loc') => !empty($details['document_spec_loc_id']) ? getLocationname($details['document_spec_loc_id']) : '-',
        __('common.unit') => !empty($details['document_plant_id']) ? getUnitname($details['document_plant_id']) : '-',
        __('common.dept') => !empty($details['document_dept_id']) ? getDepartment($details['document_dept_id']) : '-',
        __('common.status') => $details['status_label'] ?? '',
    ];
    if (!empty($details['stage_label'])) {
        $rows[__('document.approval_stage')] = $details['stage_label'];
    }
    if (!empty($details['action_by'])) {
        $rows[__('common.app_rej_by')] = getUsername($details['action_by']);
    }
    if (!empty($details['action_datetime'])) {
        $rows[__('document.action_date_time')] = Displaydatetimeformat($details['action_datetime']);
    }
    $remark = $details['remarks'] ?? ($details['doc_appr_desc'] ?? '');
    if ($remark !== '') {
        $rows[__('common.remarks')] = $remark;
    }
@endphp
<table role="presentation" border="0" cellpadding="0" cellspacing="0"
    style="border-collapse: separate; mso-table-lspace: 0pt; mso-table-rspace: 0pt; width: 100%;" width="100%">
    <tr>
        <td style="{{ $cell }}" valign="top">
            @if(!empty($introText))
                <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">
                    {{ $introText }}
                </p>
            @endif
            <table role="presentation" border="1" cellpadding="0" cellspacing="0"
                style="border-collapse: separate; mso-table-lspace: 0pt; mso-table-rspace: 0pt; width: 100%;"
                width="100%">
                <tbody style="font-family:Nakheel Headline">
                    <tr>
                        <td colspan="4" align="center" style="{{ $cell }}" valign="top">
                            <b>{{ $headingText ?? __('document.document_approval_details') }}</b>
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
