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
                    AUDIT PLAN DETAILS - {{ $AuditPlanData->audit_id }}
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
                <td class="value-cell"> {{ getUsername($AuditPlanData->audit_reporter_id) }}</td>
                <td class="label-cell">Reporter's Designation</td>
                <td class="value-cell"> {{ getDesignationname($AuditPlanData->audit_reporter_desg_id) }}</td>
            </tr>
            <tr>
                <td class="label-cell">Reported Date and Time</td>
                <td class="value-cell"> {{ Displaydatetimeformat($AuditPlanData->audit_report_datetime) }}</td>
                <td class="label-cell">Reporter's Designation</td>
                <td class="full-value-cell" colspan="4"> {{ getDesignationname($AuditPlanData->audit_reporter_desg_id) }}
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
                    {{ getCompanyname(isset($AuditPlanData->audit_com_id) ? $AuditPlanData->audit_com_id : '-') }}</td>
                <td class="label-cell">{{ __('common.loc_name') }}</td>
                <td class="value-cell">
                    {{ getLocationname(isset($AuditPlanData->audit_spec_loc_id) ? $AuditPlanData->audit_spec_loc_id : '-') }}
                </td>
            </tr>
            <tr>
                <td class="label-cell">{{ __('common.unit_name') }}</td>
                <td class="full-value-cell" colspan="4">
                    {{ getUnitname(isset($AuditPlanData->audit_loc_id) ? $AuditPlanData->audit_loc_id : '-') }}</td>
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
                <td class="value-cell"> {{ $AuditPlanData->audit_id ? $AuditPlanData->audit_id : '-' }}</td>
                <td class="label-cell">Audit Type</td>
                <td class="value-cell">
                    {{ getAuditTypename(isset($AuditPlanData->audit_type) ? $AuditPlanData->audit_type : '-') }}</td>
            </tr>
            <tr>
                <td class="label-cell">Standards</td>
                <td class="full-value-cell" colspan="4">
                    {{ $AuditPlanData->standards ? $AuditPlanData->standards : '-' }}</td>
            </tr>
            <tr>
                <td class="label-cell">Scope</td>
                <td class="full-value-cell" colspan="4"> {!! $AuditPlanData->scope !!}</td>
            </tr>
            <tr>
                <td class="label-cell">Criteria</td>
                <td class="full-value-cell" colspan="4">{!! $AuditPlanData->criteria !!}</td>
            </tr>
            <tr>
                <td class="label-cell">Objective</td>
                <td class="full-value-cell" colspan="4"> {!! $AuditPlanData->objective !!}</td>
            </tr>
        </table>
        @if (!empty($AuditOpertionalData) && count($AuditOpertionalData) > 0)
            @foreach ($AuditOpertionalData as $operdata)
                <table class="info-table">
                    <tr>
                        <td colspan="4" class="section-header">
                            Audit Operational Details
                        </td>
                    </tr>
                    <tr>
                        <td class="label-cell">Department</td>
                        <td class="value-cell">{{ getDepartment($operdata->audit_dept_id) ?? '-' }}</td>
                        <td class="label-cell">Start Date</td>
                        <td class="value-cell">{{ Displaydateformat($operdata->start_date) ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="label-cell">End Date</td>
                        <td class="value-cell">{{ Displaydateformat($operdata->end_date) ?? '-' }}</td>
                        <td class="label-cell">Time</td>
                        <td class="value-cell">{{ Displaytimeformat($operdata->time) ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="label-cell">Auditor</td>
                        <td class="value-cell">
                            {{ implode(', ', array_map(fn($id) => getUsername($id), explode(',', $operdata->auditor))) }}
                        </td>
                        <td class="label-cell">Lead Auditor</td>
                        <td class="value-cell">
                            {{ $operdata->lead_auditor ? getUsername($operdata->lead_auditor) : '-' }}
                        </td>
                    </tr>
                    <tr>
                        <td class="label-cell">Auditee</td>
                        <td class="value-cell">
                            {{ implode(', ', array_map(fn($id) => getUsername($id), explode(',', $operdata->auditee))) }}
                        </td>
                        <td class="label-cell">Lead Auditee</td>
                        <td class="value-cell">
                            {{ $operdata->lead_auditee ? getUsername($operdata->lead_auditee) : '-' }}
                        </td>
                    </tr>
                    <tr>
                        <td class="label-cell">Comment</td>
                        <td class="full-value-cell" colspan="4">
                            {{ $operdata->comments ? $operdata->comments : '-' }}
                        </td>
                    </tr>
                </table>
            @endforeach
        @endif
    </div>
@endsection
