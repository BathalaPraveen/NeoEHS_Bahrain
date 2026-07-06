@extends('admin.layouts.pdf-layout')
@section('title', __('audit.audit_plan_pdf'))
<style>
    @page {
        margin-bottom: 80px;
        /* Reserve space for footer */
    }
    .section-header {
        background-color: #203669;
        color: white;
        text-align: center;
        padding: 8px 0;
        font-weight: bold;
        margin-bottom: 15px;
    }
    .sub-header {
        background-color: orange;
        color: white;
        text-align: center;
        padding: 6px 0;
        font-weight: bold;
        margin-bottom: 10px;
    }
    .info-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px;
    }
    .info-table td {
        border: 1px solid black;
        padding: 8px;
        vertical-align: top;
        word-wrap: break-word;
        word-break: break-word;
        white-space: pre-wrap;
    }
    .label-cell {
        width: 25%;
        background-color: #f2f2f2;
        font-weight: bold;
        text-align: left;
    }
    .value-cell {
        width: 25%;
        text-align: left;
    }
    .full-value-cell {
        width: 75%;
        text-align: left;
    }
    .image-gallery {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 5px;
    }
    .image-container {
        width: 150px;
        height: 120px;
        border: 1px solid #ddd;
        overflow: hidden;
        display: flex;
        align-items: center !important;
        justify-content: center !important;
    }
    .status-badge {
        padding: 3px 8px;
        border-radius: 3px;
        font-size: 11px;
        font-weight: bold;
    }
    .status-approved {
        color: green;
        font-weight: bold;
    }
    .status-rejected {
        color: red;
        font-weight: bold;
    }
</style>
@section('pdf')
    <div style="width:100%;">
        {{-- Main Header --}}
        <table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
            <tr>
                <td class="section-header">
                    {{ __('audit.audit_atar_details') }} - {{ $AuditMainData->audit_id }}
                </td>
            </tr>
        </table>
        <table class="info-table">
            <tr>
                <td colspan="4" class="section-header">
                    {{ __('audit.reporter_details') }}
                </td>
            </tr>
            <tr>
                <td class="label-cell">{{ __('common.reporter_name') }}</td>
                <td class="value-cell"> {{ getUsername($AuditMainData->audit_reporter_id) }}</td>
                <td class="label-cell">{{ __('audit.reporter_designation') }}</td>
                <td class="value-cell"> {{ getDesignationname($AuditMainData->audit_reporter_desg_id) }}</td>
            </tr>
            <tr>
                <td class="label-cell">{{ __('audit.reported_date_time') }}</td>
                <td class="full-value-cell" colspan="4">
                    {{ Displaydatetimeformat($AuditMainData->audit_report_datetime) }}
                </td>
            </tr>
        </table>
        <table class="info-table">
            <tr>
                <td colspan="4" class="section-header">
                    {{ __('common.operating_management_details') }}
                </td>
            </tr>
            <tr>
                <td class="label-cell">{{ __('common.company_name') }}</td>
                <td class="value-cell">
                    {{ getCompanyname(isset($AuditMainData->audit_com_id) ? $AuditMainData->audit_com_id : '-') }}</td>
                <td class="label-cell">{{ __('common.loc_name') }}</td>
                <td class="value-cell">
                    {{ getLocationname(isset($AuditMainData->audit_spec_loc_id) ? $AuditMainData->audit_spec_loc_id : '-') }}
                </td>
            </tr>
            <tr>
                <td class="label-cell">{{ __('common.unit_name') }}</td>
                <td class="full-value-cell" colspan="4">
                    {{ getUnitname(isset($AuditMainData->audit_loc_id) ? $AuditMainData->audit_loc_id : '-') }}</td>
            </tr>
        </table>

         <table class="info-table">
            <tr>
                <td colspan="4" class="section-header">
                   {{ __('audit.audit_operational_details') }}
                </td>
            </tr>
            <tr>
                <td class="label-cell">{{ __('audit.department') }}</td>
                <td class="value-cell">  {{ getDepartment($AuditReportData->audit_dept_id) ?? '-' }}</td>
                <td class="label-cell">{{ __('common.start_date') }}</td>
                <td class="value-cell">
                   {{ Displaydateformat($AuditReportData->start_date) ?? '-' }}
                </td>
            </tr>
            <tr>
                <td class="label-cell">{{ __('common.end_date') }}</td>
                <td class="value-cell"> {{ Displaydateformat($AuditReportData->end_date) ?? '-' }}</td>
                <td class="label-cell">{{ __('audit.time') }}</td>
                <td class="value-cell">
                   {{ Displaytimeformat($AuditReportData->time) ?? '-' }}
                </td>
            </tr>
            <tr>
                <td class="label-cell">{{ __('audit.auditor') }}</td>
                <td class="full-value-cell" colspan="4">  {{ implode(', ', array_map(fn($id) => getUsername($id), explode(',', $AuditReportData->auditor))) }}</td>
            </tr>
            <tr>
                <td class="label-cell">{{ __('audit.lead_auditor') }}</td>
                <td class="full-value-cell" colspan="4"> {{ $AuditReportData->lead_auditor ? getUsername($AuditReportData->lead_auditor) : '-' }}</td>
            </tr>
             <tr>
                <td class="label-cell">{{ __('audit.auditee') }}</td>
                <td class="full-value-cell" colspan="4"> {{ implode(', ', array_map(fn($id) => getUsername($id), explode(',', $AuditReportData->auditee))) }}</td>
            </tr>
             <tr>
                <td class="label-cell">{{ __('audit.lead_auditee') }}</td>
                <td class="full-value-cell" colspan="4"> {{ $AuditReportData->lead_auditee ? getUsername($AuditReportData->lead_auditee) : '-' }}</td>
            </tr>
             <tr>
                <td class="label-cell">{{ __('audit.comment') }}</td>
                <td class="full-value-cell" colspan="4">   {{ $AuditReportData->comments ? $AuditReportData->comments : '-' }}</td>
            </tr>
        </table>

        <table class="info-table">
            <tr>
                <td colspan="4" class="section-header">
                {{ __('audit.audit_details') }}
                </td>
            </tr>
            <tr>
                <td class="label-cell">{{ __('audit.audit_id') }}</td>
                <td class="value-cell"> {{ $AuditMainData->audit_id ? $AuditMainData->audit_id : '-' }}</td>
                <td class="label-cell">{{ __('audit.audit_type') }}</td>
                <td class="value-cell">
                    {{ getAuditTypename(isset($AuditMainData->audit_type) ? $AuditMainData->audit_type : '-') }}</td>
            </tr>
            <tr>
                <td class="label-cell">{{ __('audit.standards') }}</td>
                <td class="full-value-cell" colspan="4">{!! $AuditMainData->standards !!}</td>
            </tr>
            <tr>
                <td class="label-cell">{{ __('audit.scope') }}</td>
                <td class="full-value-cell" colspan="4"> {!! $AuditMainData->scope !!}</td>
            </tr>
            <tr>
                <td class="label-cell">{{ __('audit.criteria') }}</td>
                <td class="full-value-cell" colspan="4"> {!! $AuditMainData->criteria !!}</td>
            </tr>
            <tr>
                <td class="label-cell">{{ __('audit.objective') }}</td>
                <td class="full-value-cell" colspan="4"> {!! $AuditMainData->objective !!}</td>
            </tr>
        </table>
        @if ($AatarCaData->audit_app_status > 1)

            <table class="info-table">
                <tr>
                    <td colspan="4" class="section-header">
                        {{ __('common.action_details') }}
                    </td>
                </tr>
                <thead>
                    <tr>
                        <th class="label-cell">{{ __('common.sno') }}</th>
                        <th class="label-cell">{{ __('common.act_dec') }}</th>
                        <th class="label-cell">{{ __('common.date_time') }}</th>
                        <th class="label-cell">{{ __('common.attachments') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($log_data as $index => $log)
                        @php
                            $matchingFiles = $image->where('audit_ca_log_id', $log->ca_log_id);
                            $rowSpan = max(1, $matchingFiles->count());
                        @endphp
                        <tr>
                            <td rowspan="{{ $rowSpan }}"
                               class="value-cell">
                                {{ $index + 1 }}
                            </td>
                            <td class="value-cell" rowspan="{{ $rowSpan }}">
                                {{ $log->fk_audit_ca_desc }}
                            </td>
                            <td rowspan="{{ $rowSpan }}"
                               class="value-cell">
                                {{ Displaydateformat($log->fk_audit_ca_datetime) }}
                            </td>
                            @if ($matchingFiles->count() > 0)
                                @php
                                    $firstFile = $matchingFiles->first();
                                    $ext = strtolower(pathinfo($firstFile->audit_file_path, PATHINFO_EXTENSION));
                                @endphp
                                <td class="value-cell">
                                    @if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'bmp']))
                                        <img src="{{ asset( $firstFile->audit_file_path) }}" class="img-thumbnail"
                                            style="max-width: 100px; max-height: 100px;">
                                    @else
                                        <a href="{{ asset( $firstFile->audit_file_path) }}" target="_blank">
                                            {{ __('common.view_doc') }}
                                        </a>
                                    @endif
                                </td>
                            @else
                                <td class="label-cell">
                                    {{ __('common.no_att') }}
                                </td>
                            @endif
                        </tr>
                        @foreach ($matchingFiles->slice(1) as $file)
                            @php
                                $ext = strtolower(pathinfo($file->audit_file_path, PATHINFO_EXTENSION));
                            @endphp
                            <tr>
                                <td class="label-cell">
                                    @if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'bmp']))
                                        <img src="{{ asset( $file->audit_file_path) }}" class="img-thumbnail"
                                            style="max-width: 100px; max-height: 100px;">
                                    @else
                                        <a href="{{ asset( $file->audit_file_path) }}" target="_blank">
                                            {{ __('common.view_doc') }}
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    @endforeach
                </tbody>
            </table>
        @endif
        @if ($AatarCaData->audit_app_status == 3 || $AatarCaData->audit_app_status == 4)
            <table class="info-table">
                <tr>
                    <td colspan="4" class="section-header">
                        {{ __('audit.approver_approval_details') }}
                    </td>
                </tr>
                @foreach ($PlantApprovalDetails as $Plantdata)
                    <tr>
                        <td class="label-cell">{{ __('common.status') }}</td>
                        <td class="value-cell">
                            @if ($Plantdata->approval_type_id == 3)
                                <span class="badge bg-success" style="color: green;">{{ __('common.approved') }}</span>
                            @else
                                <span class="badge bg-danger" style="color: red;">{{ __('common.rejected') }}</span>
                            @endif
                        </td>
                        <td class="label-cell">{{ __('common.app_rej_DT') }}</td>
                        <td class="value-cell">
                            {{ Displaydatetimeformat($Plantdata->fk_uh_datetime) ?? '-' }}
                        </td>
                    </tr>
                    <tr>
                        <td class="label-cell">{{ __('common.app_rej_by') }}</td>
                        <td class="value-cell">{{ getUsername($Plantdata->fk_uh_login_id) ?? '-' }}</td>
                        <td class="label-cell">{{ __('common.ca_assigned_to') }}</td>
                        <td class="value-cell"> {{ getUsername($Plantdata->fk_assigner_role_id) ?? '-' }}</td>
                    </tr>
                    @if ($Plantdata->approval_type_id == 4)
                        <tr>
                            <td class="label-cell">{{ __('common.rej_for_res') }}</td>
                            <td class="full-value-cell" colspan="4"> {{ $Plantdata->fk_uh_app_desc }}</td>
                        </tr>
                    @endif
                    @if ($Plantdata->approval_type_id == 3)
                        <tr>
                            <td class="label-cell">{{ __('common.app_res') }}</td>
                            <td class="full-value-cell" colspan="4"> {{ $Plantdata->fk_uh_app_desc }}</td>
                        </tr>
                    @endif
                @endforeach
            </table>
        @endif
    </div>
@endsection
