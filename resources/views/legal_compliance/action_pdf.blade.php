@extends('admin.layouts.pdf-layout')
@section('title', 'Legal Compliance PDF')
<style>
    @page { margin-bottom: 80px; }
    .section-header {
        background-color: #203669;
        color: white;
        text-align: center;
        padding: 8px 0;
        font-weight: bold;
        margin-bottom: 15px;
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
        white-space: pre-wrap;
    }
    .label-cell {
        width: 25%;
        background-color: #f2f2f2;
        font-weight: bold;
    }
    .value-cell { width: 25%; }
    .full-value-cell { width: 75%; }
</style>
@section('pdf')
<div style="width:100%;">
<table class="info-table">
    <tr>
        <td colspan="4" class="section-header">
            LEGAL COMPLIANCE DETAILS - {{ $LegalComplianceData->atar_id }}
        </td>
    </tr>
</table>
<table class="info-table">
    <tr><td colspan="4" class="section-header">Basic Details</td></tr>
    <tr>
        <td class="label-cell">Legal Compliance ID</td>
        <td class="value-cell">{{ $LegalComplianceData->atar_id }}</td>
        <td class="label-cell">Reporter Name</td>
        <td class="value-cell">{{ getUsername($LegalComplianceData->atar_reporter_id) }}</td>
    </tr>
    <tr>
        <td class="label-cell">Reporter's Designation</td>
        <td class="value-cell">{{ getDesignationname($LegalComplianceData->atar_reporter_desg_id) }}</td>
        <td class="label-cell">Reported Date & Time</td>
        <td class="value-cell">{{ Displaydatetimeformat($LegalComplianceData->atar_report_datetime) }}</td>
    </tr>
    <tr>
        <td class="label-cell">Company Name</td>
        <td class="value-cell">{{ getCompanyname($LegalComplianceData->atar_comp_id ?? '-') }}</td>
        <td class="label-cell">Location Name</td>
        <td class="value-cell">{{ getLocationname($LegalComplianceData->atar_spec_loc_id ?? '-') }}</td>
    </tr>
    <tr>
        <td class="label-cell">Unit Name</td>
        <td class="value-cell">{{ getUnitname(isset($LegalComplianceData->atar_loc_id) ? $LegalComplianceData->atar_loc_id : '-') }}</td>
        <td class="label-cell">Department Name</td>
        <td class="value-cell">{{ getDepartment($LegalComplianceData->atar_dept_id ?? '-') }}</td>
    </tr>
 <tr>
        <td class="label-cell">Date of Legal Compliance</td>
        <td class="value-cell" colspan="3">{{ Displaydateformat($LegalComplianceData->atar_report_datetime) }}
        </td>

    </tr>
    <tr>
        <td class="label-cell">Legal Compliance Description</td>
        <td class="full-value-cell" colspan="3">
            {{ trim(html_entity_decode(strip_tags($LegalComplianceData->atar_imp_desc))) }}</td>
    </tr>
    <tr>
        <td class="label-cell">Uploads</td>
        <td class="full-value-cell" colspan="3">
            @if ($image->isNotEmpty())
                @foreach ($image as $images)
                    @if (!empty($images->atar_file_path))
                        @php
                            $fileFullpath = asset('' . $images->atar_file_path);
                        @endphp
                        <img src="{{ $fileFullpath }}" style="width:20%;height:20%;" />
                    @else
                        <img src="{{ asset('assets/images/photo.png') }}" style="width:20%;height:20%;" />
                    @endif
                @endforeach
            @else
                <p>No images uploaded.</p>
            @endif
        </td>
    </tr>
</table>
@if ($LegalComplianceData->atar_app_status > 2 && $LegalComplianceData->atar_app_status != 9)
   @foreach ($atarlogstatus as $lgesc)
<table class="info-table">
    <tr><td colspan="4" class="section-header">Assign Details</td></tr>
    <tr>
        <td class="label-cell">Assigned By</td>
        <td class="value-cell"> {{ getUsername($lgesc->fk_atar_hsse_assigner_login_id) }}</td>
        <td class="label-cell">Assigned Person's Role</td>
        <td class="value-cell">  {{ getUserrole($lgesc->fk_atar_hsse_assigner_role_id) }}</td>
    </tr>
       <tr>
        <td class="label-cell">Assigned Person's Designation</td>
        <td class="value-cell"> {{ getDesignationname($lgesc->fk_atar_hsse_assigner_des_id) }}</td>
        <td class="label-cell">Assigned Date & Time</td>
        <td class="value-cell"> {{ Displaydatetimeformat($lgesc->created_at) }}</td>
    </tr>
    <tr>
        <td class="label-cell">Assigned To</td>
        <td class="value-cell"> {{ getUsername($lgesc->fk_new_assign_hod_id) }}</td>
        <td class="label-cell">Target Date & Time</td>
        <td class="value-cell"> {{ Displaydateformat($lgesc->fk_atar_new_target_date) }}</td>
    </tr>
    <tr>
        <td class="label-cell">Reason for Assign</td>
        <td class="full-value-cell" colspan="3"> {{ strip_tags($lgesc->fk_atar_hsse_assigner_desc) }}</td>
    </tr>
</table>
 @endforeach
@endif
@if (($LegalComplianceData->atar_app_status >= 5 || $LegalComplianceData->atar_app_status == 3)
    && $LegalComplianceData->atar_app_status != 9
    && $LegalComplianceData->atar_app_status != 10)
<table class="info-table">
    <tr><td colspan="4" class="section-header">Action Taken Log Details</td></tr>
    @foreach ($atarcastatus as $status)
        <tr>
            <td class="label-cell">Assignee Name</td>
            <td class="value-cell">{{ getUsername($status->fk_atar_assigner_login_id) }}</td>
            <td class="label-cell">Assignee Role</td>
            <td class="value-cell">{{ getUsername($status->fk_atar_assigner_role_id) }}</td>
        </tr>
        <tr>
            <td class="label-cell">Submitted Date</td>
            <td class="value-cell">{{ Displaydateformat($status->fk_atar_ca_datetime) }}</td>
            <td class="label-cell">Unit Name</td>
            <td class="value-cell">{{ getDepartment($LegalComplianceData->atar_dept_id ?? '-') }}</td>
        </tr>
        <tr>
            <td class="label-cell">Description</td>
            <td class="full-value-cell" colspan="3">{{ $status->fk_atar_ca_desc }}</td>
        </tr>
    @endforeach
</table>
@endif
@if ($LegalComplianceData->atar_app_status == 3 || $LegalComplianceData->atar_app_status == 7)
<table class="info-table">
    <tr><td colspan="4" class="section-header">Approval Log Details</td></tr>
   @foreach ($getLegalfinalApproval as $approval)
    <tr>
        <td class="label-cell">Status</td>
        <td class="value-cell">
            @if ($approval->approval_type_id == 1)
                <span style="color:green;">Approved</span>
            @else
                <span style="color:red;">Rejected</span>
            @endif
        </td>
        <td class="label-cell">Approved / Rejected Date</td>
        <td class="value-cell">{{ Displaydatetimeformat($approval->exec_report_dt) }}</td>
    </tr>
    <tr>
        <td class="label-cell">Approved / Rejected By</td>
        <td class="value-cell">{{ getUsername($approval->exec_login_id) }}</td>
        <td class="label-cell">CA Completed By</td>
        <td class="value-cell">{{ getUsername($approval->fk_uh_login_id) }}</td>
    </tr>
    @if ($approval->approval_type_id == 2)
    <tr>
        <td class="label-cell">Rejected Reason</td>
        <td class="full-value-cell" colspan="3">{{ $approval->fk_uh_rej_desc }}</td>
    </tr>
    @endif
    @if ($approval->approval_type_id == 1)
    <tr>
        <td class="label-cell">Approved Reason</td>
        <td class="full-value-cell" colspan="3">{{ $approval->fk_uh_app_desc }}</td>
    </tr>
    @endif
    @endforeach
</table>
@endif
</div>
@stop
