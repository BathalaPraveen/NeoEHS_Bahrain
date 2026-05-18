@extends('admin.layouts.pdf-layout')
@section('title', 'Audit Report PDF')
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
                    AUDIT REPORT DETAILS -   {{ $AuditReportData->audit_plan_id }}
                </td>
            </tr>
        </table>
    </div>
    <table class="info-table">
        <tr>
            <td colspan="4" class="section-header">
                Reporter Details
            </td>
        </tr>
        <tr>
            <td class="label-cell">Reporter Name</td>
            <td class="value-cell">    {{ getUsername($AuditPlanData->audit_reporter_id) }}</td>
            <td class="label-cell">Reporter's Designation</td>
            <td class="value-cell"> {{ getDesignationname($AuditPlanData->audit_reporter_desg_id) }}</td>
        </tr>
        <tr>
            <td class="label-cell">Reported Date and Time</td>
            <td class="full-value-cell" colspan="4" >  {{ Displaydatetimeformat($AuditPlanData->audit_report_datetime) }}</td>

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
            <td class="value-cell">  {{ getCompanyname(isset($AuditPlanData->audit_com_id) ?
                                                                $AuditPlanData->audit_com_id : '-') }}</td>
            <td class="label-cell">{{ __('common.loc_name') }}</td>
            <td class="value-cell"> {{ getLocationname(isset($AuditPlanData->audit_spec_loc_id)
                                                                ? $AuditPlanData->audit_spec_loc_id : '-') }}</td>
        </tr>
        <tr>
            <td class="label-cell">{{ __('common.unit_name') }}</td>
            <td class="value-cell" colspan="4" > {{ getUnitname(isset($AuditPlanData->audit_loc_id)
                                                                ? $AuditPlanData->audit_loc_id : '-') }}</td>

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
            <td class="value-cell">{{ $AuditPlanData->audit_id ? $AuditPlanData->audit_id : '-' }}</td>
            <td class="label-cell">Audit Type</td>
            <td class="value-cell">{{ getAuditTypename(isset($AuditPlanData->audit_type) ? $AuditPlanData->audit_type : '-') }}</td>
        </tr>
        <tr>
            <td class="label-cell">Standards</td>
            <td class="value-full" colspan="4" >{{ $AuditPlanData->standards ? $AuditPlanData->standards : '-' }}</td>

        </tr>
        <tr>
            <td class="label-cell">Scope</td>
            <td class="value-full" colspan="4"> {!! $AuditPlanData->scope !!}</td>
        </tr>

         <tr>
            <td class="label-cell">Criteria</td>
            <td class="value-full" colspan="4"> {!!$AuditPlanData->criteria !!}</td>
        </tr>
          <tr>
            <td class="label-cell">Objective</td>
            <td class="value-full" colspan="4"> {!! $AuditPlanData->objective !!}</td>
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
            <td class="value-cell">{{ getDepartment($AuditReportData->audit_dept_id) ?? '-' }}</td>
            <td class="label-cell">Start Date</td>
            <td class="value-cell">{{ Displaydateformat($AuditReportData->start_date) ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label-cell">End Date</td>
            <td class="value-cell"> {{ Displaydateformat($AuditReportData->end_date) ?? '-' }}</td>
            <td class="label-cell">Time</td>
            <td class="value-full" colspan="4">  {{ Displaytimeformat($AuditReportData->time) ?? '-' }}</td>
        </tr>
         <tr>
            <td class="label-cell">Auditor</td>
            <td class="value-full" colspan="4">  {{ implode(', ', array_map(fn($id) => getUsername($id), explode(',', $AuditReportData->auditor))) }}</td>
        </tr>
        <tr>
            <td class="label-cell">Lead Auditor</td>
            <td class="value-full" colspan="4"> {{ $AuditReportData->lead_auditor ? getUsername($AuditReportData->lead_auditor) : '-' }}</td>
        </tr>
        <tr>
            <td class="label-cell">Auditee</td>
            <td class="value-full" colspan="4"> {{ implode(', ', array_map(fn($id) => getUsername($id), explode(',', $AuditReportData->auditee))) }}</td>
        </tr>
         <tr>
            <td class="label-cell">Lead Auditee</td>
            <td class="value-full" colspan="4">  {{ $AuditReportData->lead_auditee ? getUsername($AuditReportData->lead_auditee) : '-' }}</td>
        </tr>
        <tr>
            <td class="label-cell">Comment</td>
            <td class="value-full" colspan="4"> {{ $AuditReportData->comments ? $AuditReportData->comments : '-' }}</td>
        </tr>
    </table>




                                        @if ($AuditReportData->audit_plan_app_status >= 7)
                                            <div class="col-12">
                                                <div class="section-header ">
                                                    <b>Audit Report Form</b>
                                                </div>
                                                @if ($audit_ca->count() > 0 && $AuditReportData->req_ca == 1)
                                                    <div class="col-12">
                                                        <div class="card-header m-0"
                                                            style="background: #203669 !important; padding:10px; color:#ffffff; margin-top:10px;">
                                                            <b>Required Corrective Action</b>
                                                        </div>
                                                        <table
                                                            style="width: 100%; border-collapse: collapse; border: 1px solid #ddd; margin-top: 10px;">
                                                            <thead>
                                                                <tr>
                                                                    <th
                                                                        style="border: 1px solid #ddd; padding: 8px; text-align: center;">
                                                                        S.No</th>
                                                                    <th
                                                                        style="border: 1px solid #ddd; padding: 8px; text-align: center;">
                                                                        Non Conformity</th>
                                                                    <th
                                                                        style="border: 1px solid #ddd; padding: 8px; text-align: center;">
                                                                        Description</th>
                                                                    <th
                                                                        style="border: 1px solid #ddd; padding: 8px; text-align: center;">
                                                                        Image</th>
                                                                    <th
                                                                        style="border: 1px solid #ddd; padding: 8px; text-align: center;">
                                                                        Send Atar</th>
                                                                    <th
                                                                        style="border: 1px solid #ddd; padding: 8px; text-align: center;">
                                                                        Action By</th>
                                                                    <th
                                                                        style="border: 1px solid #ddd; padding: 8px; text-align: center;">
                                                                        Target Date</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @foreach ($audit_ca as $index => $capa)
                                                                    @php
                                                                        $row = $index + 1;
                                                                        $nc_types = ['Critical', 'Major', 'Minor'];
                                                                    @endphp
                                                                    <tr>
                                                                        <td
                                                                            style="border: 1px solid #ddd; padding: 8px; text-align: center;">
                                                                            {{ $row }}</td>
                                                                        <td
                                                                            style="border: 1px solid #ddd; padding: 8px; text-align: center;">
                                                                            {{ $nc_types[$capa->nc_type] ?? '-' }}</td>
                                                                        <td style="border: 1px solid #ddd; padding: 8px;">
                                                                            {{ $capa->nc_description ?? '-' }}</td>
                                                                        <td
                                                                            style="border: 1px solid #ddd; padding: 8px; text-align: center;">
                                                                            @if ($capa->nc_image)
                                                                                <img src="{{ asset('/' . $capa->nc_image) }}"
                                                                                    style="max-width: 100px; max-height: 100px;" />
                                                                            @else
                                                                                -
                                                                            @endif
                                                                        </td>
                                                                        <td
                                                                            style="border: 1px solid #ddd; padding: 8px; text-align: center;">
                                                                            {{ $capa->send_atar == 1 ? 'Yes' : 'No' }}
                                                                        </td>
                                                                        <td style="border: 1px solid #ddd; padding: 8px;">
                                                                            {{ getUsername($capa->action_by) ?? '-' }}</td>
                                                                        <td
                                                                            style="border: 1px solid #ddd; padding: 8px; text-align: center;">
                                                                            {{ Displaydateformat($capa->target_date) ?? '-' }}
                                                                        </td>
                                                                    </tr>
                                                                @endforeach
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                @endif
                                                @if ($audit_other_recom_rep->count() > 0)
                                                    <div class="col-12" style="margin-top: 10px;">
                                                        <div class="section-header">
                                                            <b>Recommendation For Continual Improvement</b>
                                                        </div>
                                                        <table
                                                            style="width: 100%; border-collapse: collapse; border: 1px solid #ddd; margin-top:10px;">
                                                            <thead>
                                                                <tr>
                                                                    <th
                                                                        style="width: 5%; border: 1px solid #ddd; padding: 8px; text-align: center;">
                                                                        S.No</th>
                                                                    <th
                                                                        style="width: 60%; border: 1px solid #ddd; padding: 8px; text-align: left;">
                                                                        Description</th>
                                                                    <th
                                                                        style="width: 20%; border: 1px solid #ddd; padding: 8px; text-align: left;">
                                                                        Action By</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @foreach ($audit_other_recom_rep as $index => $item)
                                                                    @php
                                                                        $row = $index + 1;
                                                                    @endphp
                                                                    <tr>
                                                                        <td
                                                                            style="border: 1px solid #ddd; padding: 8px; text-align: center;">
                                                                            {{ $row }}</td>
                                                                        <td
                                                                            style="border: 1px solid #ddd; padding: 8px; text-align: left;">
                                                                            {{ $item->nc_details_desc ?? '-' }}</td>
                                                                        <td
                                                                            style="border: 1px solid #ddd; padding: 8px; text-align: left;">
                                                                            {{ getUsername($item->action_by) ?? '-' }}</td>
                                                                    </tr>
                                                                @endforeach
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                @endif
                                                @if ($audit_other_folow_rep->count() > 0)
                                                    <div class="col-12" style="margin-top: 10px;">
                                                        <div class="section-header">
                                                            <b>Follow Up Action</b>
                                                        </div>
                                                        <table
                                                            style="width: 100%; border-collapse: collapse; border: 1px solid #ddd; margin-top: 10px;">
                                                            <thead>
                                                                <tr>
                                                                    <th
                                                                        style="width: 5%; border: 1px solid #ddd; padding: 8px; text-align: center;">
                                                                        S.No</th>
                                                                    <th
                                                                        style="width: 60%; border: 1px solid #ddd; padding: 8px; text-align: left;">
                                                                        Description</th>
                                                                    <th
                                                                        style="width: 20%; border: 1px solid #ddd; padding: 8px; text-align: left;">
                                                                        Action By</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @foreach ($audit_other_folow_rep as $index => $item)
                                                                    <tr>
                                                                        <td
                                                                            style="border: 1px solid #ddd; padding: 8px; text-align: center;">
                                                                            {{ $index + 1 }}</td>
                                                                        <td style="border: 1px solid #ddd; padding: 8px;">
                                                                            {{ $item->nc_details_desc ?? '-' }}</td>
                                                                        <td style="border: 1px solid #ddd; padding: 8px;">
                                                                            {{ getUsername($item->action_by) ?? '-' }}</td>
                                                                    </tr>
                                                                @endforeach
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                @endif
                                                @if (!empty($AuditReportData->nc_overall_cmd))
                                                    <div class="col-12" style="margin-top: 10px;">
                                                        <div class="section-header">
                                                            <b>Overall Remark</b>
                                                        </div>
                                                        <table
                                                            style="width: 100%; border-collapse: collapse; border: 1px solid #ddd; margin-top: 10px;">
                                                            <thead>
                                                                <tr>
                                                                    <th
                                                                        style="width: 10%; border: 1px solid #ddd; padding: 8px; text-align: center;">
                                                                        S.No</th>
                                                                    <th
                                                                        style="width: 60%; border: 1px solid #ddd; padding: 8px;">
                                                                        Description</th>
                                                                    <th
                                                                        style="width: 30%; border: 1px solid #ddd; padding: 8px;">
                                                                        Attachments</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td
                                                                        style="border: 1px solid #ddd; padding: 8px; text-align: center;">
                                                                        1</td>
                                                                    <td style="border: 1px solid #ddd; padding: 8px;">
                                                                        {{ $AuditReportData->nc_overall_cmd ?? '-' }}</td>
                                                                    <td style="border: 1px solid #ddd; padding: 8px;">
                                                                        @if (!empty($AuditReportData->nc_overall_image_upload))
                                                                            @php $imgpathex = explode(',', $AuditReportData->nc_overall_image_upload); @endphp
                                                                            @foreach ($imgpathex as $imgpath)
                                                                                @php $multiExt = pathinfo($imgpath, PATHINFO_EXTENSION); @endphp
                                                                                @if (in_array(strtolower($multiExt), ['jpg', 'jpeg', 'png']))
                                                                                    <div style="margin-bottom: 5px;">
                                                                                        <img src="{{ asset('/' . $imgpath) }}"
                                                                                            style="width: 100px; height: 80px; object-fit: cover; border: 1px solid #ccc;">
                                                                                    </div>
                                                                                @else
                                                                                    <div
                                                                                        style="margin-bottom: 5px; border: 1px solid #ccc; padding: 5px; font-size: 12px;">
                                                                                        <strong>{{ strtoupper($multiExt) }}
                                                                                            File</strong><br>
                                                                                        <a href="{{ asset('/' . $imgpath) }}"
                                                                                            target="_blank">Download</a>
                                                                                    </div>
                                                                                @endif
                                                                            @endforeach
                                                                        @else
                                                                            <span style="color: #777;">No attachments
                                                                                available</span>
                                                                        @endif
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                @endif
                                            </div>
                                        @endif
                                        @if (!empty($DeptapprovalDetails) && count($DeptapprovalDetails) > 0)
                                            <div class="col-12">
                                                <div class="section-header">
                                                    <b>Verifier Approval Details</b>
                                                </div>
                                                <div class="row" style="margin: 0;">
                                                    <div class="col-12 table-responsive" style="margin-top: 0;">
                                                        @foreach ($DeptapprovalDetails as $Deptdata)
                                                            <table class="table"
                                                                style="width: 100%; border-collapse: collapse; border: 1px solid #ddd; margin-top: 10px;">
                                                                <tbody>
                                                                    <tr>
                                                                        <td
                                                                            style="width: 20%; text-align: left; padding: 8px; border: 1px solid #ddd;">
                                                                            <b>Status</b>
                                                                        </td>
                                                                        <td
                                                                            style="width: 5%; text-align: center; padding: 8px; border: 1px solid #ddd;">
                                                                            :</td>
                                                                        <td
                                                                            style="width: 25%; text-align: left; padding: 8px; border: 1px solid #ddd;">
                                                                            @if ($Deptdata->approval_type_id == 1)
                                                                                <span class="badge bg-success"
                                                                                    style="color: green">Approved</span>
                                                                            @else
                                                                                <span class="badge bg-danger"
                                                                                    style="color: red">Rejected</span>
                                                                            @endif
                                                                        </td>
                                                                        <td
                                                                            style="width: 20%; text-align: left; padding: 8px; border: 1px solid #ddd;">
                                                                            <b>Approved/Rejected Date & Time</b>
                                                                        </td>
                                                                        <td
                                                                            style="width: 5%; text-align: center; padding: 8px; border: 1px solid #ddd;">
                                                                            :</td>
                                                                        <td
                                                                            style="width: 25%; text-align: left; padding: 8px; border: 1px solid #ddd;">
                                                                            {{ Displaydatetimeformat($Deptdata->approver_report_dt) ?? '-' }}
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td
                                                                            style="width: 20%; text-align: left; padding: 8px; border: 1px solid #ddd;">
                                                                            <b>Approved/Rejected By</b>
                                                                        </td>
                                                                        <td
                                                                            style="width: 5%; text-align: center; padding: 8px; border: 1px solid #ddd;">
                                                                            :</td>
                                                                        <td
                                                                            style="width: 25%; text-align: left; padding: 8px; border: 1px solid #ddd;">
                                                                            {{ getUsername($Deptdata->approver_login_id) ?? '-' }}
                                                                        </td>
                                                                        <td
                                                                            style="width: 20%; text-align: left; padding: 8px; border: 1px solid #ddd;">
                                                                            <b>Audit Report Completed By</b>
                                                                        </td>
                                                                        <td
                                                                            style="width: 5%; text-align: center; padding: 8px; border: 1px solid #ddd;">
                                                                            :</td>
                                                                        <td
                                                                            style="width: 25%; text-align: left; padding: 8px; border: 1px solid #ddd;">
                                                                            {{ getUsername($Deptdata->fk_assigner_login_id) ?? '-' }}
                                                                        </td>
                                                                    </tr>
                                                                    @if ($Deptdata->approval_type_id == 2)
                                                                        <tr>
                                                                            <td
                                                                                style="width: 20%; text-align: left; padding: 8px; border: 1px solid #ddd;">
                                                                                <b>Rejected for Reason</b>
                                                                            </td>
                                                                            <td
                                                                                style="width: 5%; text-align: center; padding: 8px; border: 1px solid #ddd;">
                                                                                :</td>
                                                                            <td style="width: 75%; text-align: left; padding: 8px; border: 1px solid #ddd;"
                                                                                colspan="4">
                                                                                {{ $Deptdata->fk_approver_rej_desc }}
                                                                            </td>
                                                                        </tr>
                                                                    @endif
                                                                    @if ($Deptdata->approval_type_id == 1)
                                                                        <tr>
                                                                            <td
                                                                                style="width: 20%; text-align: left; padding: 8px; border: 1px solid #ddd;">
                                                                                <b>Approved Reason</b>
                                                                            </td>
                                                                            <td
                                                                                style="width: 5%; text-align: center; padding: 8px; border: 1px solid #ddd;">
                                                                                :</td>
                                                                            <td style="width: 25%; text-align: left; padding: 8px; border: 1px solid #ddd;"
                                                                                colspan="4">
                                                                                {{ $Deptdata->fk_approver_app_desc }}
                                                                            </td>
                                                                        </tr>
                                                                    @endif

                                                                </tbody>
                                                            </table>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                        @if (!empty($PlantapprovalDetails) && count($PlantapprovalDetails) > 0)
                                            <div class="col-12">
                                                <div class="section-header">
                                                    <b>Approver Approval Details</b>
                                                </div>
                                                <div class="row" style="margin: 0;">
                                                    <div class="col-12 table-responsive" style="margin-top: 0;">
                                                        @foreach ($PlantapprovalDetails as $Plantdata)
                                                            <table class="table"
                                                                style="width: 100%; border-collapse: collapse; border: 1px solid #ddd; margin-top: 10px;">
                                                                <tbody>
                                                                    <tr>
                                                                        <td
                                                                            style="width: 20%; text-align: left; padding: 8px; border: 1px solid #ddd;">
                                                                            <b>Status</b>
                                                                        </td>
                                                                        <td
                                                                            style="width: 5%; text-align: center; padding: 8px; border: 1px solid #ddd;">
                                                                            :</td>
                                                                        <td
                                                                            style="width: 25%; text-align: left; padding: 8px; border: 1px solid #ddd;">
                                                                            @if ($Plantdata->approval_type_id == 3)
                                                                                <span class="badge bg-success"
                                                                                    style="color: green">Approved</span>
                                                                            @else
                                                                                <span class="badge bg-danger"
                                                                                    style="color: red">Rejected</span>
                                                                            @endif
                                                                        </td>
                                                                        <td
                                                                            style="width: 20%; text-align: left; padding: 8px; border: 1px solid #ddd;">
                                                                            <b>Approved/Rejected Date & Time</b>
                                                                        </td>
                                                                        <td
                                                                            style="width: 5%; text-align: center; padding: 8px; border: 1px solid #ddd;">
                                                                            :</td>
                                                                        <td
                                                                            style="width: 25%; text-align: left; padding: 8px; border: 1px solid #ddd;">
                                                                            {{ Displaydatetimeformat($Plantdata->approver_report_dt) ?? '-' }}
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td
                                                                            style="width: 20%; text-align: left; padding: 8px; border: 1px solid #ddd;">
                                                                            <b>Approved/Rejected By</b>
                                                                        </td>
                                                                        <td
                                                                            style="width: 5%; text-align: center; padding: 8px; border: 1px solid #ddd;">
                                                                            :</td>
                                                                        <td
                                                                            style="width: 25%; text-align: left; padding: 8px; border: 1px solid #ddd;">
                                                                            {{ getUsername($Plantdata->approver_login_id) ?? '-' }}
                                                                        </td>
                                                                        <td
                                                                            style="width: 20%; text-align: left; padding: 8px; border: 1px solid #ddd;">
                                                                            <b>Audit Report Completed By</b>
                                                                        </td>
                                                                        <td
                                                                            style="width: 5%; text-align: center; padding: 8px; border: 1px solid #ddd;">
                                                                            :</td>
                                                                        <td
                                                                            style="width: 25%; text-align: left; padding: 8px; border: 1px solid #ddd;">
                                                                            {{ getUsername($Plantdata->fk_assigner_login_id) ?? '-' }}
                                                                        </td>
                                                                    </tr>
                                                                    @if ($Plantdata->approval_type_id == 4)
                                                                        <tr>
                                                                            <td
                                                                                style="width: 20%; text-align: left; padding: 8px; border: 1px solid #ddd;">
                                                                                <b>Rejected for Reason</b>
                                                                            </td>
                                                                            <td
                                                                                style="width: 5%; text-align: center; padding: 8px; border: 1px solid #ddd;">
                                                                                :</td>
                                                                            <td style="width: 75%; text-align: left; padding: 8px; border: 1px solid #ddd;"
                                                                                colspan="4">
                                                                                {{ $Plantdata->fk_approver_rej_desc }}
                                                                            </td>
                                                                        </tr>
                                                                    @endif
                                                                    @if ($Plantdata->approval_type_id == 3)
                                                                        <tr>
                                                                            <td
                                                                                style="width: 20%; text-align: left; padding: 8px; border: 1px solid #ddd;">
                                                                                <b>Approved Reason</b>
                                                                            </td>
                                                                            <td
                                                                                style="width: 5%; text-align: center; padding: 8px; border: 1px solid #ddd;">
                                                                                :</td>
                                                                            <td style="width: 25%; text-align: left; padding: 8px; border: 1px solid #ddd;"
                                                                                colspan="4">
                                                                                {{ $Plantdata->fk_approver_app_desc }}
                                                                            </td>
                                                                        </tr>
                                                                    @endif
                                                                </tbody>
                                                            </table>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @stop
