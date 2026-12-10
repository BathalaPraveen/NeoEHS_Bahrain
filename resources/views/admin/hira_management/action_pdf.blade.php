@extends('admin.layouts.pdf-layout')
@section('title', __('hira.hira_details'))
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
    .risk-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 19px;
        table-layout: fixed;
    }
    .risk-table th,
    .risk-table td {
        border: 1px solid #000;
        padding: 6px 5px;
        vertical-align: top;
        word-wrap: break-word;
    }
    .section-header {
        /* background: #f4dc95; */
        font-weight: bold;
        text-align: left;
        padding: 8px;
    }
    .risk-head th {
        /* background: #f4dc95; */
        font-weight: bold;
        text-align: center;
        font-size: 15px;
    }
    .risk-small {
        text-align: center;
        width: 35px;
    }
    .risk-level-box {
        width: 25px;
        height: 14px;
        border: 1px solid #000;
        display: inline-block;
        margin-right: 5px;
    }
    .list-tight {
        margin: 0;
        padding-left: 14px;
    }
    .list-tight li {
        margin: 0;
        padding: 0;
    }
</style>
@section('pdf')
    <div style="width:100%;">
        {{-- Main Header --}}
        <table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
            <tr>
                <td class="section-header">
                    {{ __('hira.hira_details') }} - {{ $hiraData->hirarc_unique_id }}
                </td>
            </tr>
        </table>
        {{-- Basic Details Section --}}
        <table class="info-table" style="font-size:18px;">
            <tr>
                <td colspan="4" class="section-header">
                    {{ __('hira.basic_details') }}
                </td>
            </tr>
            <tr>
                <td class="label-cell">{{ __('hira.label_hira_id') }}</td>
                <td class="value-cell">{{ $hiraData->hirarc_unique_id }}</td>
                <td class="label-cell">{{ __('common.reporter_name') }}</td>
                <td class="value-cell">{{ getUsername($hiraData->reporter_id) }}</td>
            </tr>
            <tr>
                <td class="label-cell">{{ __('common.reporter_dis') }}</td>
                <td class="value-cell">{{ getUserdesignation($hiraData->reporter_designation) }}</td>
                <td class="label-cell">{{ __('common.date_time') }}</td>
                <td class="value-cell">{{ Displaydatetimeformat($hiraData->reported_datetime) }}</td>
            </tr>
            <tr>
                <td class="label-cell">{{ __('common.company_name') }}</td>
                <td class="value-cell">
                    {{ getCompanyname(isset($hiraData->fk_company_id) ? $hiraData->fk_company_id : '-') }}</td>
                <td class="label-cell">{{ __('common.loc_name') }}</td>
                <td class="value-cell">
                    {{ getLocationname(isset($hiraData->fk_location_id) ? $hiraData->fk_location_id : '-') }}</td>
            </tr>
            <tr>
                <td class="label-cell">{{ __('common.unit_name') }}</td>
                <td class="value-cell">{{ getUnitname(isset($hiraData->fk_unit_id) ? $hiraData->fk_unit_id : '-') }}</td>
                <td class="label-cell">{{ __('common.dept_name') }}</td>
                <td class="value-cell">
                    {{ getDepartment(isset($hiraData->fk_department_id) ? $hiraData->fk_department_id : '-') }}</td>
            </tr>
            <tr>
                <td class="label-cell">{{ __('common.project_name') }}</td>
                <td class="value-cell">
                    {{ getProjectname(isset($hiraData->fk_project_id) ? $hiraData->fk_project_id : '-') }}</td>
                <td class="label-cell">{{ __('hira.label_doc_no') }}</td>
                <td class="value-cell">{{ $hiraData->hira_no }}</td>
            </tr>
            <tr>
                <td class="label-cell">{{ __('hira.label_review_by') }}</td>
                <td class="value-cell">{{ getUsername($hiraData->review_by) }}</td>
                <td class="label-cell">{{ __('hira.label_activity_details') }}</td>
                <td class="full-value-cell" colspan="3">{!! $hiraData->activity_details !!}</td>
            </tr>
            <tr>
                <td class="label-cell">{{ __('hira.label_issue_no') }}</td>
                <td class="value-cell">{{ $hiraData->hira_issue_no }}</td>
                <td class="label-cell">{{ __('hira.label_issue_date') }}</td>
                <td class="full-value-cell">
                    {{ $hiraData->hira_issue_date ? Displaydateformat($hiraData->hira_issue_date) : '' }}</td>
            </tr>
            <tr>
                <td class="label-cell">{{ __('hira.label_revision_no') }}</td>
                <td class="value-cell">{{ $hiraData->hira_issue_no }}</td>
                <td class="label-cell">{{ __('hira.label_revision_date') }}</td>
                <td class="full-value-cell">
                    {{ $hiraData->hira_revision_date ? Displaydateformat($hiraData->hira_revision_date) : '' }}</td>
            </tr>
        </table>
        <table class="risk-table" style="margin-top:15px;">
            <tr>
                <td colspan="13" class="section-header">{{ __('hira.risk_details') }}</td>
            </tr>
            <thead class="risk-head">
                <tr>
                    <th style="width:60px;">{{ __('hira.label_hira_id') }}</th>
                    <th style="width:85px;">{{ __('common.dept_name') }}</th>
                    <th style="width:120px;">{{ __('hira.val_activity_required') }}</th>
                    <th style="width:120px;">{{ __('hira.label_hazard') }}</th>
                    <th class="risk-small">{{ __('hira.abbr_severity') }}</th>
                    <th class="risk-small">{{ __('hira.abbr_likelihood') }}</th>
                    <th class="risk-small">{{ __('hira.abbr_risk_rate') }}</th>
                    <th style="width:95px;">{{ __('hira.label_risk_level') }}</th>
                    <th style="width:120px;">{{ __('hira.label_latest_action') }}</th>
                    <th style="width:120px;">{{ __('hira.label_required_action') }}</th>
                    <th style="width:70px;">{{ __('common.status') }}</th>
                    <th style="width:110px;">{{ __('hira.label_recommendation_atar') }}</th>
                    <th style="width:75px;">{{ __('hira.label_send_to_atar') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($risks as $risk)
                    <tr>
                        <td>{{ $risk->hira_sub_num ?? '-' }}</td>
                        <td>{{ getDepartment(isset($risk->fk_dept_id) ? $risk->fk_dept_id : '-') }}</td>
                        <td>{{ $risk->aps_details ?? '-' }}</td>
                        <td>
                            @if (!empty($risk->hazards) && count($risk->hazards))
                                <ul class="list-tight">
                                    @foreach ($risk->hazards as $hz)
                                        <li>{{ $hz->hazard_name }}</li>
                                    @endforeach
                                </ul>
                            @else
                                -
                            @endif
                        </td>
                        <td class="risk-small">{{ $risk->severity ?? '-' }}</td>
                        <td class="risk-small">{{ $risk->likelihood ?? '-' }}</td>
                        <td class="risk-small">{{ $risk->fk_risk_rate ?? '-' }}</td>
                        <td style="text-align:center; vertical-align:middle;">
                            <table cellpadding="0" cellspacing="0" style="margin:auto; border-collapse:collapse;">
                                <tr>
                                    <td style="
                                        width:28px;
                                        height:16px;
                                        background-color: {{ $risk->fk_risk_level_col_code ?? '#ffffff' }};
                                        border:1px solid #000;
                                    ">
                                    </td>
                                </tr>
                            </table>
                        </td>
                        <td>
                            @if (!empty($risk->latestActions) && count($risk->latestActions))
                                <ul class="list-tight">
                                    @foreach ($risk->latestActions as $la)
                                        <li>{{ $la->cause_name }}</li>
                                    @endforeach
                                </ul>
                            @else
                                -
                            @endif
                        </td>
                        <td>
                            @if (!empty($risk->requiredActions) && count($risk->requiredActions))
                                <ul class="list-tight">
                                    @foreach ($risk->requiredActions as $ra)
                                        <li>{{ $ra->control_name }}</li>
                                    @endforeach
                                </ul>
                            @else
                                -
                            @endif
                        </td>
                        <td>
                            {{ $statusDatas[$risk->fk_haz_type_id] ?? ($risk->fk_haz_type_id ?? '-') }}
                        </td>
                        <td>
                            {{ $RecoCntrlDatas[$risk->recommened_control] ?? '-' }}
                            @if ((int) ($risk->recommened_control ?? 0) === 2 && !empty($risk->recommened_control_text))
                                <div style="margin-top:4px;font-weight:bold;">
                                    {{ $risk->recommened_control_text }}
                                </div>
                            @endif
                        </td>
                        <td>
                            {{ $atarStatus[$risk->risk_pro_end_status] ?? ($risk->risk_pro_end_status ?? '-') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="13" style="text-align:center;">{{ __('hira.no_risk_records_found') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        {{-- Approval Log Details --}}
        @if (isset($reviewerApprovalData) && $reviewerApprovalData->isNotEmpty())
            <table class="info-table" style="margin-top:15px;">
                <tr>
                    <td colspan="4" class="section-header">
                        {{ __('hira.reviewer_approval_details') }}
                    </td>
                </tr>
                @foreach ($reviewerApprovalData as $approval)
                    @if (!$loop->first)
                        <tr>
                            <td colspan="4" style="border: none; height: 15px;"></td>
                        </tr>
                    @endif
                    <tr>
                        <td class="label-cell">{{ __('hira.label_approved_rejected_by') }}</td>
                        <td class="value-cell">{{ getUsername($approval->approver_login_id ?? $approval->exec_login_id) }}</td>
                        <td class="label-cell">{{ __('hira.label_approved_reject_role_by') }}</td>
                        <td class="value-cell">{{ getRoleName($approval->approver_role_id ?? $approval->exec_role_id) }}</td>
                    </tr>
                    <tr>
                        <td class="label-cell">{{ __('hira.label_approved_reject_designation_by') }}</td>
                        <td class="value-cell">{{ getUserdesignation($approval->approver_des_id ?? $approval->exec_des_id) }}</td>
                        <td class="label-cell">{{ __('hira.label_approved_rejected_date_time') }}</td>
                        <td class="value-cell">{{ Displaydatetimeformat($approval->action_datetime ?? $approval->exec_report_dt) }}</td>
                    </tr>
                    <tr>
                        <td class="label-cell">{{ __('common.status') }}</td>
                        <td class="value-cell" colspan="3">
                            @if ($approval->approval_type_id == 6)
                                <span class="status-approved">{{ __('common.approved') }}</span>
                            @else
                                <span class="status-rejected">{{ __('common.rejected') }}</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td class="label-cell">{{ $approval->approval_type_id == 7 ? __('common.rej_for_res') : __('common.app_res') }}</td>
                        <td class="full-value-cell" colspan="3">{{ $approval->remarks ?? $approval->reason }}</td>
                    </tr>
                @endforeach
            </table>
        @endif
        @if (isset($verifierApprovalData) && $verifierApprovalData->isNotEmpty())
            <table class="info-table" style="margin-top:15px;">
                <tr>
                    <td colspan="4" class="section-header">
                        {{ __('hira.verifier_approval') }}
                    </td>
                </tr>
                @php
                    $lastReviewer = isset($reviewerApprovalData) ? ($reviewerApprovalData->where('approval_type_id', 6)->last() ?? $reviewerApprovalData->last()) : null;
                @endphp
                @foreach ($verifierApprovalData as $approval)
                    @if (!$loop->first)
                        <tr>
                            <td colspan="4" style="border: none; height: 15px;"></td>
                        </tr>
                    @endif
                    <tr>
                        <td class="label-cell">{{ __('hira.col_reviewed_by') }}</td>
                        <td class="value-cell">{{ $lastReviewer ? getUsername($lastReviewer->approver_login_id ?? $lastReviewer->exec_login_id) : '-' }}</td>
                        <td class="label-cell">{{ __('hira.label_approved_rejected_by') }}</td>
                        <td class="value-cell">{{ getUsername($approval->approver_login_id ?? $approval->exec_login_id) }}</td>
                    </tr>
                    <tr>
                        <td class="label-cell">{{ __('hira.label_approved_reject_role_by') }}</td>
                        <td class="value-cell">{{ getRoleName($approval->approver_role_id ?? $approval->exec_role_id) }}</td>
                        <td class="label-cell">{{ __('hira.label_approved_reject_designation_by') }}</td>
                        <td class="value-cell">{{ getUserdesignation($approval->approver_des_id ?? $approval->exec_des_id) }}</td>
                    </tr>
                    <tr>
                        <td class="label-cell">{{ __('hira.label_approved_rejected_date_time') }}</td>
                        <td class="value-cell">{{ Displaydatetimeformat($approval->action_datetime ?? $approval->exec_report_dt) }}</td>
                        <td class="label-cell">{{ __('common.status') }}</td>
                        <td class="value-cell">
                            @if ($approval->approval_type_id == 11)
                                <span class="status-approved">{{ __('common.approved') }}</span>
                            @else
                                <span class="status-rejected">{{ __('common.rejected') }}</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td class="label-cell">{{ $approval->approval_type_id == 10 ? __('common.rej_for_res') : __('common.app_res') }}</td>
                        <td class="full-value-cell" colspan="3">{{ $approval->remarks ?? $approval->reason }}</td>
                    </tr>
                @endforeach
            </table>
        @endif
        @if (isset($approverApprovalData) && $approverApprovalData->isNotEmpty())
            <table class="info-table" style="margin-top:15px;">
                <tr>
                    <td colspan="4" class="section-header">
                        {{ __('hira.approver_approval') }}
                    </td>
                </tr>
                @php
                    $lastVerifier = isset($verifierApprovalData) ? ($verifierApprovalData->where('approval_type_id', 11)->last() ?? $verifierApprovalData->last()) : null;
                @endphp
                @foreach ($approverApprovalData as $approval)
                    @if (!$loop->first)
                        <tr>
                            <td colspan="4" style="border: none; height: 15px;"></td>
                        </tr>
                    @endif
                    <tr>
                        <td class="label-cell">{{ __('hira.col_verifier_by') }}</td>
                        <td class="value-cell">{{ $lastVerifier ? getUsername($lastVerifier->approver_login_id ?? $lastVerifier->exec_login_id) : '-' }}</td>
                        <td class="label-cell">{{ __('hira.label_approved_rejected_by') }}</td>
                        <td class="value-cell">{{ getUsername($approval->approver_login_id ?? $approval->exec_login_id) }}</td>
                    </tr>
                    <tr>
                        <td class="label-cell">{{ __('hira.label_approved_reject_role_by') }}</td>
                        <td class="value-cell">{{ getRoleName($approval->approver_role_id ?? $approval->exec_role_id) }}</td>
                        <td class="label-cell">{{ __('hira.label_approved_reject_designation_by') }}</td>
                        <td class="value-cell">{{ getUserdesignation($approval->approver_des_id ?? $approval->exec_des_id) }}</td>
                    </tr>
                    <tr>
                        <td class="label-cell">{{ __('hira.label_approved_rejected_date_time') }}</td>
                        <td class="value-cell">{{ Displaydatetimeformat($approval->action_datetime ?? $approval->exec_report_dt) }}</td>
                        <td class="label-cell">{{ __('common.status') }}</td>
                        <td class="value-cell">
                            @if ($approval->approval_type_id == 3)
                                <span class="status-approved">{{ __('common.approved') }}</span>
                            @else
                                <span class="status-rejected">{{ __('common.rejected') }}</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td class="label-cell">{{ $approval->approval_type_id == 12 ? __('common.rej_for_res') : __('common.app_res') }}</td>
                        <td class="full-value-cell" colspan="3">{{ $approval->remarks ?? $approval->reason }}</td>
                    </tr>
                @endforeach
            </table>
        @endif
    </div>
@endsection
