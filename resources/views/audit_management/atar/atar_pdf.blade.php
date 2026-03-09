@extends('admin.layouts.pdf-layout')
@section('title', 'Audit Plan PDF')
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
                    AUDIT ATAR DETAILS - {{ $AuditMainData->audit_id }}
                </td>
            </tr>
        </table>
        <table class="info-table">
            <tr>
                <td colspan="4" class="section-header">
                    Reporter Details
                </td>
            </tr>
            <tr>
                <td class="label-cell">Reporter Name</td>
                <td class="value-cell"> {{ getUsername($AuditMainData->audit_reporter_id) }}</td>
                <td class="label-cell">Reporter's Designation</td>
                <td class="value-cell"> {{ getDesignationname($AuditMainData->audit_reporter_desg_id) }}</td>
            </tr>
            <tr>
                <td class="label-cell">Reported Date and Time</td>
                <td class="full-value-cell" colspan="4">
                    {{ Displaydatetimeformat($AuditMainData->audit_report_datetime) }}
                </td>
            </tr>
        </table>
        <table class="info-table">
            <tr>
                <td colspan="4" class="section-header">
                    Operating Management Details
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
                   Audit Operational Details
                </td>
            </tr>
            <tr>
                <td class="label-cell">Department</td>
                <td class="value-cell">  {{ getDepartment($AuditReportData->audit_dept_id) ?? '-' }}</td>
                <td class="label-cell">Start Date</td>
                <td class="value-cell">
                   {{ Displaydateformat($AuditReportData->start_date) ?? '-' }}
                </td>
            </tr>
            <tr>
                <td class="label-cell">End Date</td>
                <td class="value-cell"> {{ Displaydateformat($AuditReportData->end_date) ?? '-' }}</td>
                <td class="label-cell">Time</td>
                <td class="value-cell">
                   {{ Displaytimeformat($AuditReportData->time) ?? '-' }}
                </td>
            </tr>
            <tr>
                <td class="label-cell">Auditor</td>
                <td class="full-value-cell" colspan="4">  {{ implode(', ', array_map(fn($id) => getUsername($id), explode(',', $AuditReportData->auditor))) }}</td>
            </tr>
            <tr>
                <td class="label-cell">Lead Auditor</td>
                <td class="full-value-cell" colspan="4"> {{ $AuditReportData->lead_auditor ? getUsername($AuditReportData->lead_auditor) : '-' }}</td>
            </tr>
             <tr>
                <td class="label-cell">Auditee</td>
                <td class="full-value-cell" colspan="4"> {{ implode(', ', array_map(fn($id) => getUsername($id), explode(',', $AuditReportData->auditee))) }}</td>
            </tr>
             <tr>
                <td class="label-cell">Lead Auditee</td>
                <td class="full-value-cell" colspan="4"> {{ $AuditReportData->lead_auditee ? getUsername($AuditReportData->lead_auditee) : '-' }}</td>
            </tr>
             <tr>
                <td class="label-cell">Comment</td>
                <td class="full-value-cell" colspan="4">   {{ $AuditReportData->comments ? $AuditReportData->comments : '-' }}</td>
            </tr>
        </table>

        <table class="info-table">
            <tr>
                <td colspan="4" class="section-header">
                 Audit Details
                </td>
            </tr>
            <tr>
                <td class="label-cell">Audit ID</td>
                <td class="value-cell"> {{ $AuditMainData->audit_id ? $AuditMainData->audit_id : '-' }}</td>
                <td class="label-cell">Audit Type</td>
                <td class="value-cell">
                    {{ getAuditTypename(isset($AuditMainData->audit_type) ? $AuditMainData->audit_type : '-') }}</td>
            </tr>
            <tr>
                <td class="label-cell">Standards</td>
                <td class="full-value-cell" colspan="4">{!! $AuditMainData->standards !!}</td>
            </tr>
            <tr>
                <td class="label-cell">Scope</td>
                <td class="full-value-cell" colspan="4"> {!! $AuditMainData->scope !!}</td>
            </tr>
            <tr>
                <td class="label-cell">Criteria</td>
                <td class="full-value-cell" colspan="4"> {!! $AuditMainData->criteria !!}</td>
            </tr>
            <tr>
                <td class="label-cell">Objective</td>
                <td class="full-value-cell" colspan="4"> {!! $AuditMainData->objective !!}</td>
            </tr>
        </table>
        @if ($AatarCaData->audit_app_status > 1)

            <table class="info-table">
                <tr>
                    <td colspan="4" class="section-header">
                        Action Details
                    </td>
                </tr>
                <thead>
                    <tr>
                        <th class="label-cell">S.No</th>
                        <th class="label-cell">Action Description</th>
                        <th class="label-cell">Date/Time</th>
                        <th class="label-cell">Attachments</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($log_data as $index => $log)
                        @php
                            $matchingFiles = $image->where('fk_audit_main_id', $log->ca_log_id);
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
                                            View Document
                                        </a>
                                    @endif
                                </td>
                            @else
                                <td class="label-cell">
                                    No attachments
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
                                            View Document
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
                        Plant Head Approve Details
                    </td>
                </tr>
                @foreach ($PlantApprovalDetails as $Plantdata)
                    <tr>
                        <td class="label-cell">Status</td>
                        <td class="value-cell">
                            @if ($Plantdata->approval_type_id == 3)
                                <span class="badge bg-success" style="color: green;">Approved</span>
                            @else
                                <span class="badge bg-danger" style="color: red;">Rejected</span>
                            @endif
                        </td>
                        <td class="label-cell">Approved/Rejected Date & Time</td>
                        <td class="value-cell">
                            {{ Displaydatetimeformat($Plantdata->fk_uh_datetime) ?? '-' }}
                        </td>
                    </tr>
                    <tr>
                        <td class="label-cell">Approved/Rejected By</td>
                        <td class="value-cell">{{ getUsername($Plantdata->fk_uh_login_id) ?? '-' }}</td>
                        <td class="label-cell">CA Assigned To</td>
                        <td class="value-cell"> {{ getUsername($Plantdata->fk_assigner_role_id) ?? '-' }}</td>
                    </tr>
                    @if ($Plantdata->approval_type_id == 4)
                        <tr>
                            <td class="label-cell">Rejected for Reason</td>
                            <td class="full-value-cell" colspan="4"> {{ $Plantdata->fk_uh_app_desc }}</td>
                        </tr>
                    @endif
                    @if ($Plantdata->approval_type_id == 3)
                        <tr>
                            <td class="label-cell">Approved Reason</td>
                            <td class="full-value-cell" colspan="4"> {{ $Plantdata->fk_uh_app_desc }}</td>
                        </tr>
                    @endif
                @endforeach
            </table>
        @endif
    </div>
@endsection
