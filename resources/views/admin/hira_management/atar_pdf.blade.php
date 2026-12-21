@extends('admin.layouts.pdf-layout')
@section('title', __('hira.hira_management_pdf'))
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
           {{ __('hira.hira_atar_details') }} - {{ $atarData->atar_id }}
        </td>
    </tr>
</table>
<table class="info-table">
    <tr><td colspan="4" class="section-header">{{ __('hira.basic_details') }}</td></tr>
    <tr>
        <td class="label-cell">{{ __('hira.label_atar_hira_id') }}</td>
        <td class="value-cell">{{ $atarData->atar_id }}</td>
        <td class="label-cell">{{ __('common.reporter_name') }}</td>
        <td class="value-cell">{{ getUsername($atarData->atar_reporter_id) }}</td>
    </tr>
    <tr>
        <td class="label-cell">{{ __('common.reporter_dis') }}</td>
        <td class="value-cell">{{ getDesignationname($atarData->atar_reporter_desig_id) }}</td>
        <td class="label-cell">{{ __('common.date_time') }}</td>
        <td class="value-cell">{{ Displaydatetimeformat($atarData->atar_report_datetime) }}</td>
    </tr>
    <tr>
        <td class="label-cell">{{ __('common.company_name') }}</td>
        <td class="value-cell">{{ getCompanyname($atarData->atar_company_id ?? '-') }}</td>
        <td class="label-cell">{{ __('common.loc_name') }}</td>
        <td class="value-cell">{{ getLocationname($atarData->atar_location_id ?? '-') }}</td>
    </tr>
    <tr>
        <td class="label-cell">{{ __('common.unit_name') }}</td>
        <td class="value-cell">{{ getUnitname(isset($atarData->atar_unit_id) ? $atarData->atar_unit_id : '-') }}</td>
        <td class="label-cell">{{ __('common.dept_name') }}</td>
        <td class="value-cell">{{ getDepartment($atarData->atar_department_id ?? '-') }}</td>
    </tr>
    <tr>
         <td class="label-cell">{{ __('common.date_time') }}</td>
        <td class="value-cell">{{ Displaydateformat($atarData->atar_report_datetime) }}</td>
        <td class="label-cell">{{ __('hira.label_recommendations') }}</td>
        <td class="full-value-cell" colspan="3">{{ strip_tags($atarData->atar_recommended) }}</td>
    </tr>
      <tr>
        <td class="label-cell">{{ __('common.status') }}</td>
        <td class="full-value-cell" colspan="3"> {{ strip_tags(Hira_atar_status[$atarData->atar_app_status] ?? __('hira.unknown')) }}</td>
    </tr>
</table>
@if ($atarData->atar_app_status > 2 && $atarData->atar_app_status != 9)
<table class="info-table">
    <tr><td colspan="4" class="section-header">{{ __('hira.assign_details') }}</td></tr>
    <tr>
        <td class="label-cell">{{ __('common.assign_by') }}</td>
        <td class="value-cell">{{ getUsername($atarData->atar_hsse_id) }}</td>
        <td class="label-cell">{{ __('hira.assigned_person_role') }}</td>
        <td class="value-cell">{{ getUserrole($atarData->atar_assign_hod_type_id) }}</td>
    </tr>
    <tr>
        <td class="label-cell">{{ __('common.assign_to') }}</td>
        <td class="value-cell">{{ getEmployeename($atarData->atar_assign_hod_id) }}</td>
        <td class="label-cell">{{ __('common.target_date') }}</td>
        <td class="value-cell">{{ $atarData->atar_hsse_date }}</td>
    </tr>
    <tr>
        <td class="label-cell">{{ __('hira.reason_for_assign') }}</td>
        <td class="full-value-cell" colspan="3">{{ strip_tags($atarData->atar_hsse_descr) }}</td>
    </tr>
</table>
@endif
@if (($atarData->atar_app_status >= 5 || $atarData->atar_app_status == 3)
    && $atarData->atar_app_status != 9
    && $atarData->atar_app_status != 10)
<table class="info-table">
    <tr><td colspan="4" class="section-header">{{ __('hira.action_taken_log_details') }}</td></tr>
    @foreach ($hiracastatus as $status)
        <tr>
            <td class="label-cell">{{ __('hira.assignee_name') }}</td>
            <td class="value-cell">{{ getUsername($status->fk_atar_assigner_login_id) }}</td>
            <td class="label-cell">{{ __('hira.assignee_role') }}</td>
            <td class="value-cell">{{ !empty($status->fk_atar_assigner_role_id) ? getUserrole($status->fk_atar_assigner_role_id) : (!empty($status->fk_atar_assigner_login_id) ? getUserRoleName($status->fk_atar_assigner_login_id) : '-') }}</td>
        </tr>
        <tr>
            <td class="label-cell">{{ __('hira.submitted_date') }}</td>
            <td class="value-cell">{{ Displaydateformat($status->fk_atar_ca_datetime) }}</td>
            <td class="label-cell">{{ __('common.unit_name') }}</td>
            <td class="value-cell">{{ getDepartment($atarData->atar_department_id ?? '-') }}</td>
        </tr>
        <tr>
            <td class="label-cell">{{ __('common.description') }}</td>
            <td class="full-value-cell" colspan="3">{{ $status->fk_atar_ca_desc }}</td>
        </tr>
        <tr>
        <td class="label-cell">{{ __('hira.uploaded_images') }}</td>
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
                <p>{{ __('hira.no_images_uploaded') }}</p>
            @endif
        </td>
    </tr>
    @endforeach
</table>
@endif
@if (isset($reviewerLog) && $reviewerLog->isNotEmpty())
<table class="info-table">
    <tr><td colspan="4" class="section-header">{{ __('hira.reviewer_log_details') }}</td></tr>
    @php
        $caCompletedUser = (isset($hiracastatus) && $hiracastatus->isNotEmpty() ? $hiracastatus->last()->exec_login_id : null) ?? ($atarData->atar_assign_hod_id ?? $atarData->atar_assign_unit_id);
    @endphp
    @foreach ($reviewerLog as $rlog)
    <tr>
        <td class="label-cell">{{ __('common.status') }}</td>
        <td class="value-cell">
            @if ($rlog->approval_type_id == 6)
                <span style="color:green;">{{ __('hira.reviewed') }}</span>
            @else
                <span style="color:red;">{{ __('common.rejected') }}</span>
            @endif
        </td>
        <td class="label-cell">{{ __('hira.rev_rej_DT') }}</td>
        <td class="value-cell">{{ Displaydatetimeformat($rlog->approver_report_dt ?? $rlog->fk_uh_datetime ?? $rlog->exec_report_dt) }}</td>
    </tr>
    <tr>
        <td class="label-cell">{{ __('hira.rev_rej_by') }}</td>
        <td class="value-cell">{{ getUsername($rlog->approver_login_id ?? $rlog->fk_uh_login_id) }}</td>
        <td class="label-cell">{{ __('common.ca_com_by') }}</td>
        <td class="value-cell">{{ getUsername($caCompletedUser) ?? '-' }}</td>
    </tr>
    <tr>
        <td class="label-cell">{{ $rlog->approval_type_id == 7 ? __('common.rej_for_res') : __('hira.rev_res') }}</td>
        <td class="full-value-cell" colspan="3">{{ $rlog->approval_type_id == 6 ? ($rlog->fk_approver_app_desc ?? $rlog->fk_uh_app_desc) : ($rlog->fk_approver_rej_desc ?? $rlog->fk_uh_rej_desc) }}</td>
    </tr>
    @endforeach
</table>
@endif
@if (isset($verifierLog) && $verifierLog->isNotEmpty())
<table class="info-table">
    <tr><td colspan="4" class="section-header">{{ __('hira.verifier_log_details') }}</td></tr>
    @php
        $lastReviewer = isset($reviewerLog) ? ($reviewerLog->where('approval_type_id', 6)->last() ?? $reviewerLog->last()) : null;
    @endphp
    @foreach ($verifierLog as $vlog)
    <tr>
        <td class="label-cell">{{ __('common.status') }}</td>
        <td class="value-cell">
            @if ($vlog->approval_type_id == 11)
                <span style="color:green;">{{ __('hira.verified') }}</span>
            @else
                <span style="color:red;">{{ __('common.rejected') }}</span>
            @endif
        </td>
        <td class="label-cell">{{ __('hira.ver_rej_DT') }}</td>
        <td class="value-cell">{{ Displaydatetimeformat($vlog->approver_report_dt ?? $vlog->fk_uh_datetime ?? $vlog->exec_report_dt) }}</td>
    </tr>
    <tr>
        <td class="label-cell">{{ __('hira.ver_rej_by') }}</td>
        <td class="value-cell">{{ getUsername($vlog->approver_login_id ?? $vlog->fk_uh_login_id) }}</td>
        <td class="label-cell">{{ __('hira.reviewed_by') }}</td>
        <td class="value-cell">{{ $lastReviewer ? getUsername($lastReviewer->approver_login_id ?? $lastReviewer->fk_uh_login_id) : '-' }}</td>
    </tr>
    <tr>
        <td class="label-cell">{{ $vlog->approval_type_id == 10 ? __('common.rej_for_res') : __('hira.ver_res') }}</td>
        <td class="full-value-cell" colspan="3">{{ $vlog->approval_type_id == 11 ? ($vlog->fk_approver_app_desc ?? $vlog->fk_uh_app_desc) : ($vlog->fk_approver_rej_desc ?? $vlog->fk_uh_rej_desc) }}</td>
    </tr>
    @endforeach
</table>
@endif
@if (isset($approverLog) && $approverLog->isNotEmpty())
<table class="info-table">
    <tr><td colspan="4" class="section-header">{{ __('hira.approver_log_details') }}</td></tr>
    @php
        $lastVerifier = isset($verifierLog) ? ($verifierLog->where('approval_type_id', 11)->last() ?? $verifierLog->last()) : null;
    @endphp
    @foreach ($approverLog as $alog)
    <tr>
        <td class="label-cell">{{ __('common.status') }}</td>
        <td class="value-cell">
            @if ($alog->approval_type_id == 3)
                <span style="color:green;">{{ __('common.approved') }}</span>
            @else
                <span style="color:red;">{{ __('common.rejected') }}</span>
            @endif
        </td>
        <td class="label-cell">{{ __('common.app_rej_DT') }}</td>
        <td class="value-cell">{{ Displaydatetimeformat($alog->approver_report_dt ?? $alog->fk_uh_datetime ?? $alog->exec_report_dt) }}</td>
    </tr>
    <tr>
        <td class="label-cell">{{ __('common.app_rej_by') }}</td>
        <td class="value-cell">{{ getUsername($alog->approver_login_id ?? $alog->fk_uh_login_id) }}</td>
        <td class="label-cell">{{ __('hira.verified_by') }}</td>
        <td class="value-cell">{{ $lastVerifier ? getUsername($lastVerifier->approver_login_id ?? $lastVerifier->fk_uh_login_id) : '-' }}</td>
    </tr>
    <tr>
        <td class="label-cell">{{ $alog->approval_type_id == 12 ? __('common.rej_for_res') : __('common.app_res') }}</td>
        <td class="full-value-cell" colspan="3">{{ $alog->approval_type_id == 3 ? ($alog->fk_approver_app_desc ?? $alog->fk_uh_app_desc) : ($alog->fk_approver_rej_desc ?? $alog->fk_uh_rej_desc) }}</td>
    </tr>
    @endforeach
</table>
@endif
</div>
@stop
