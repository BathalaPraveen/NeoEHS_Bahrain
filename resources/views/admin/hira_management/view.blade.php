@extends('admin.layouts.layout')
@section('title', __('hira.view_hira'))
@section('pageurl', admin_url('hira/list'))
@section('content')
@push('style')
<style>
    /* .container-bg {
        background-color: #c8dcf0;
        padding: 12px 15px;
        border-radius: 5px;
        margin-bottom: 20px;
        border-left: 4px solid #203669;
    }
    .container-bg h5 {
        margin: 0;
        color: #203669;
        font-weight: 600;
    } */
    .view-data-card {
        border: 1px solid #dee2e6;
        border-radius: 8px;
        margin-bottom: 20px;
        overflow: hidden;
    }
    .view-data-header {
        background: #203669;
        color: white;
        padding: 12px 20px;
        font-weight: 600;
    }
    .view-data-body {
        padding: 20px;
    }
    .form-input {
        margin-bottom: 15px;
    }
    .form-input label {
        font-weight: 500;
        color: #495057;
        margin-bottom: 5px;
        display: block;
    }
    .form-input .view-data {
        padding: 8px 12px;
        background-color: #f8f9fa;
        border-radius: 4px;
        border: 1px solid #e9ecef;
        min-height: 38px;
        display: flex;
        align-items: center;
    }
    .image-gallery {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
        margin-top: 10px;
    }
    .image-thumbnail {
        width: 200px;
        height: 150px;
        border: 1px solid #dee2e6;
        border-radius: 5px;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .image-thumbnail img {
        max-width: 100%;
        max-height: 100%;
        object-fit: cover;
    }
    .badge {
        padding: 5px 10px;
        border-radius: 4px;
        font-size: 12px;
        font-weight: 500;
    }
    .table-responsive {
        margin-top: 10px;
    }
    .table-bordered {
        border: 1px solid #dee2e6;
    }
    .table-bordered th,
    .table-bordered td {
        border: 1px solid #dee2e6;
        padding: 10px;
        vertical-align: middle;
    }
    .btn-submit-section {
        background: #f8f9fa;
        padding: 20px;
        border-top: 1px solid #dee2e6;
        text-align: right;
        margin-top: 20px;
    }
    .log-section {
        background-color: #f8f9fa;
        padding: 15px;
        border-radius: 5px;
        margin-bottom: 15px;
    }
    .log-section:not(:first-child) {
        margin-top: 20px;
    }
</style>
@endpush
<div class="main-content app-content">
    <div class="container-fluid">
        <!--breadcrumb-->
        <div class="card page-breadcrumb d-none d-sm-flex p-2 mb-3">
            <div class="">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item">
                            <a href="{{ admin_url('home') }}"><i class="bx bx-home-alt"></i></a>
                        </li>
                        <li class="breadcrumb-item" aria-current="page">{{ __('hira.hira_management') }}</li>
                        <li class="breadcrumb-item active" aria-current="page">{{ __('hira.hira_view') }}</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!--end breadcrumb-->
        <div class="row">
            <div class="col">
                <div class="card mainCard">
                    <div class="card border-top border-0 border-4 border-primary">
                        <div class="card-body">
                            <div class="card-header">
                                <div class="d-lg-flex align-items-center gap-3">
                                    <div class="position-relative">
                                        <h5 class="card-title">{{ __('hira.hira_view') }}</h5>
                                    </div>
                                    <div class="ms-auto">
                                        <x-button-back href="{{ admin_url('hira/list') }}"></x-button-back>
                                    </div>
                                </div>
                            </div>
                            <hr />
                            @php
                                $url = '';
                                $userRoleIds = $userRoleId ?? getUserRoleId($user_id);
                                $isSupAdmin = !empty(array_intersect($userRoleIds, (array)($hira_permission['view_supadmin'] ?? [])));
                                $canReviewer = in_array((int)$hiraData->hirarc_flow_status, [1, 2, 10], true) && ($isSupAdmin || !empty(array_intersect($userRoleIds, (array)($hira_permission['review'] ?? []))) || $hiraData->review_by == $user_id);
                                $canVerifier = in_array((int)$hiraData->hirarc_flow_status, [6, 12], true) && ($isSupAdmin || !empty(array_intersect($userRoleIds, (array)($hira_permission['verify'] ?? []))));
                                $canApprover = ((int)$hiraData->hirarc_flow_status === 11) && ($isSupAdmin || !empty(array_intersect($userRoleIds, (array)($hira_permission['approve'] ?? []))));

                                if ($canReviewer) {
                                    $url = 'hira/main/reviewer_approve';
                                } elseif ($canVerifier) {
                                    $url = 'hira/main/verifier_approve';
                                } elseif ($canApprover) {
                                    $url = 'hira/main/approver_approve';
                                }
                            @endphp
                            <form method="POST" id="HiraView" action="{{ admin_url($url) }}" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" id="main_auto_id" name="main_auto_id" value="{{ $hiraData->main_auto_id }}">
                                <input type="hidden" id="reporter_id" name="reporter_id" value="{{ $hiraData->reporter_id }}">
                                <!-- Basic Details Section -->
                                <div class="p-4 border rounded" style="margin-bottom:20px;">
                                    <div class="container-bg">
                                        <h5>{{ __('hira.basic_details') }}</h5>
                                    </div>
                                    <div class="row g-3">
                                        <div class="col-md-4 form-input">
                                            <label class="form-label">{{ __('hira.label_hira_id') }}</label>
                                            <div class="view-data">{{ $hiraData->hirarc_unique_id }}</div>
                                        </div>
                                        <div class="col-md-4 form-input">
                                            <label class="form-label">{{ __('common.reporter_name') }}</label>
                                            <div class="view-data">{{ getUsername($hiraData->reporter_id) }}</div>
                                        </div>
                                        <div class="col-md-4 form-input">
                                            <label class="form-label">{{ __('common.reporter_dis') }}</label>
                                            <div class="view-data">{{ getUserdesignation($hiraData->reporter_designation_id) }}</div>
                                        </div>
                                        <div class="col-md-4 form-input">
                                            <label class="form-label">{{ __('common.created_date_time') }}</label>
                                            <div class="view-data">{{ Displaydatetimeformat($hiraData->reported_datetime) }}</div>
                                        </div>
                                        <div class="col-md-4 form-input">
                                            <label class="form-label">{{ __('common.company_name') }}</label>
                                            <div class="view-data">{{ getCompanyname(isset($hiraData->fk_company_id) ? $hiraData->fk_company_id : '-') }}</div>
                                        </div>
                                        <div class="col-md-4 form-input">
                                            <label class="form-label">{{ __('common.loc') }}</label>
                                            <div class="view-data">{{ getLocationname(isset($hiraData->fk_location_id) ? $hiraData->fk_location_id : '-') }}</div>
                                        </div>
                                        <div class="col-md-4 form-input">
                                            <label class="form-label">{{ __('common.unit_name') }}</label>
                                            <div class="view-data">{{ getUnitname(isset($hiraData->fk_unit_id) ? $hiraData->fk_unit_id : '-') }}</div>
                                        </div>
                                        <div class="col-md-4 form-input">
                                            <label class="form-label">{{ __('common.dept_name') }}</label>
                                            <div class="view-data">{{ getDepartment(isset($hiraData->fk_department_id) ? $hiraData->fk_department_id : '-') }}</div>
                                        </div>
                                        <div class="col-md-4 form-input">
                                            <label class="form-label">{{ __('common.project_name') }}</label>
                                            <div class="view-data">{{ getProjectname(isset($hiraData->fk_project_id) ? $hiraData->fk_project_id : '-') }}</div>
                                        </div>
                                        <div class="col-md-4 form-input">
                                            <label class="form-label">{{ __('hira.label_doc_no') }}</label>
                                            <div class="view-data">{{ $hiraData->hira_no }}</div>
                                        </div>
                                        <div class="col-md-4 form-input">
                                            <label class="form-label">{{ __('hira.label_review_by') }}</label>
                                            <div class="view-data">{{ getUsername($hiraData->review_by) }}</div>
                                        </div>
                                        <div class="col-md-12 form-input">
                                            <label class="form-label">{{ __('hira.label_activity_details') }}</label>
                                            <div class="view-data" style="min-height: 100px;">{!! $hiraData->activity_details !!}</div>
                                        </div>
                                         <div class="col-md-4 form-input">
                                            <label class="form-label">{{ __('hira.label_issue_no') }}</label>
                                            <div class="view-data">{{  $hiraData->hira_issue_no  }}</div>
                                        </div>
                                         <div class="col-md-4 form-input">
                                            <label class="form-label">{{ __('hira.label_issue_date') }}</label>
                                             <div class="view-data">{{ $hiraData->hira_issue_date ? Displaydateformat($hiraData->hira_issue_date) : '' }}</div>
                                        </div>
                                          <div class="col-md-4 form-input">
                                            <label class="form-label">{{ __('hira.label_revision_no') }}</label>
                                            <div class="view-data">{{  $hiraData->hira_issue_no  }}</div>
                                        </div>
                                          <div class="col-md-4 form-input">
                                            <label class="form-label">{{ __('hira.label_revision_date') }}</label>
                                             <div class="view-data">{{ $hiraData->hira_revision_date ? Displaydateformat($hiraData->hira_revision_date) : '' }}</div>
                                        </div>
                                    </div>
                                </div>
                                {{-- resources/views/risk/view.blade.php --}}
                                <div class="p-2 border rounded" style="margin-bottom:20px;">
                                    <div class="table-responsive risk-table-wrapper mt-3">
                                        <table class="table table-bordered table-nowrap" id="risk_view_table">
                                            <thead class="table-light"  style="background-color: #c8dcf0;">
                                                <tr>
                                                    <th>{{ __('hira.label_hira_id') }}</th>
                                                    <th>{{ __('common.dept_name') }}</th>
                                                    <th>{{ __('hira.label_activity_details') }}</th>
                                                    <th>{{ __('hira.label_hazard') }}</th>
                                                    <th>{{ __('hira.abbr_severity') }}</th>
                                                    <th>{{ __('hira.abbr_likelihood') }}</th>
                                                    <th>{{ __('hira.abbr_risk_rate') }}</th>
                                                    <th>{{ __('hira.label_risk_level') }}</th>
                                                    <th>{{ __('hira.label_latest_action') }}</th>
                                                    <th>{{ __('hira.label_required_action') }}</th>
                                                    <th>{{ __('common.status') }}</th>
                                                    <th>{{ __('hira.label_recommendation_atar') }}</th>
                                                    <th>{{ __('hira.label_send_to_atar') }}</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse ($risks as $risk)
                                                    <tr>
                                                        <td>{{ $risk->hira_sub_num ?? '-' }}</td>
                                                        <td>
                                                            {{  getDepartment(isset($risk->fk_dept_id) ? $risk->fk_dept_id : '-')}}
                                                        </td>
                                                        <td>{{ $risk->aps_details ?? '-' }}</td>
                                                        <td>
                                                            @if(!empty($risk->hazards) && count($risk->hazards))
                                                                <ul class="mb-0 ps-3">
                                                                    @foreach ($risk->hazards as $hz)
                                                                        <li>{{ $hz->hazard_name }}</li>
                                                                    @endforeach
                                                                </ul>
                                                            @else
                                                                -
                                                            @endif
                                                        </td>
                                                        <td>{{ $risk->severity ?? '-' }}</td>
                                                        <td>{{ $risk->likelihood ?? '-' }}</td>
                                                        <td>{{ $risk->fk_risk_rate ?? '-' }}</td>
                                                        <td>
                                                            <div class="d-flex align-items-center gap-2">
                                                                <div style="width:35px;height:18px;border:1px solid #ddd;background:{{ $risk->fk_risk_level_col_code ?? '#fff' }}"></div>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            @if(!empty($risk->latestActions) && count($risk->latestActions))
                                                                <ul class="mb-0 ps-3">
                                                                    @foreach ($risk->latestActions as $la)
                                                                        <li>{{ $la->cause_name }}</li>
                                                                    @endforeach
                                                                </ul>
                                                            @else
                                                                -
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @if(!empty($risk->requiredActions) && count($risk->requiredActions))
                                                                <ul class="mb-0 ps-3">
                                                                    @foreach ($risk->requiredActions as $ra)
                                                                        <li>{{ $ra->control_name }}</li>
                                                                    @endforeach
                                                                </ul>
                                                            @else
                                                                -
                                                            @endif
                                                        </td>
                                                        <td>
                                                            {{-- Show label if you have mapping array $statusDatas --}}
                                                            {{ $statusDatas[$risk->fk_haz_type_id] ?? $risk->fk_haz_type_id ?? '-' }}
                                                        </td>
                                                        <td>
                                                            {{ $RecoCntrlDatas[$risk->recommened_control] ?? '-' }}
                                                            @if((int)($risk->recommened_control ?? 0) === 2 && !empty($risk->recommened_control_text))
                                                                <div class="mt-1">
                                                                    <strong>{{ $risk->recommened_control_text }}</strong>
                                                                </div>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            {{-- Show label if you have mapping array $statusDatas --}}
                                                            {{ $atarStatus[$risk->risk_pro_end_status] ?? $risk->risk_pro_end_status ?? '-' }}
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="12" class="text-center">{{ __('hira.no_risk_records_found') }}</td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                @if (isset($reviewerApprovalData) && $reviewerApprovalData->isNotEmpty())
                                <div class="p-4 border rounded" style="margin-bottom:20px;">
                                    <div class="container-bg">
                                        <h5>{{ __('hira.reviewer_approval_details') }}</h5>
                                    </div>
                                    <div class="log-section">
                                        <div class="container-bg" style="background-color: #ffc107; border-left-color: #ff9800;">
                                            <h5>{{ __('hira.approval_details') }}</h5>
                                        </div>
                                        @foreach ($reviewerApprovalData as $log)
                                        <div class="row g-3">
                                            <div class="col-md-4 form-input">
                                                <label class="form-label">{{ __('hira.label_approved_reject_by') }}</label>
                                                <div class="view-data">{{ getUsername($log->approver_login_id ?? $log->exec_login_id) }}</div>
                                            </div>
                                            <div class="col-md-4 form-input">
                                                <label class="form-label">{{ __('hira.label_approved_reject_role_by') }}</label>
                                                <div class="view-data">{{ getRoleName($log->approver_role_id ?? $log->exec_role_id) }}</div>
                                            </div>
                                            <div class="col-md-4 form-input">
                                                <label class="form-label">{{ __('hira.label_approved_reject_designation_by') }}</label>
                                                <div class="view-data">{{ getUserdesignation($log->approver_des_id ?? $log->exec_des_id) }}</div>
                                            </div>
                                            <div class="col-md-4 form-input">
                                                <label class="form-label">{{ __('hira.label_approved_rejected_date_time') }}</label>
                                                <div class="view-data">{{ Displaydatetimeformat($log->action_datetime ?? $log->exec_report_dt) }}</div>
                                            </div>
                                            <div class="col-md-4 form-input">
                                                <label class="form-label">{{ __('hira.label_approved_rejected_status') }}</label>
                                                <div class="view-data">
                                                    @if ($log->approval_type_id == 6)
                                                        <span class="badge bg-success">{{ __('common.approved') }}</span>
                                                    @else
                                                        <span class="badge bg-danger">{{ __('common.rejected') }}</span>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="col-md-12 form-input">
                                                <label class="form-label">{{ __('common.reason') }}</label>
                                                <div class="view-data">{!! $log->remarks ?? $log->reason !!}</div>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                                @endif
                                @if (isset($verifierApprovalData) && $verifierApprovalData->isNotEmpty())
                                <div class="p-4 border rounded" style="margin-bottom:20px;">
                                    <div class="container-bg">
                                        <h5>{{ __('hira.verifier_approval') }}</h5>
                                    </div>
                                    <div class="log-section">
                                        <div class="container-bg" style="background-color: #ffc107; border-left-color: #ff9800;">
                                            <h5>{{ __('hira.approval_details') }}</h5>
                                        </div>
                                        @php
                                            $lastReviewer = isset($reviewerApprovalData) ? ($reviewerApprovalData->where('approval_type_id', 6)->last() ?? $reviewerApprovalData->last()) : null;
                                        @endphp
                                        @foreach ($verifierApprovalData as $log)
                                        <div class="row g-3">
                                            <div class="col-md-4 form-input">
                                                <label class="form-label">{{ __('hira.col_reviewed_by') }}</label>
                                                <div class="view-data">{{ $lastReviewer ? getUsername($lastReviewer->approver_login_id ?? $lastReviewer->exec_login_id) : '-' }}</div>
                                            </div>
                                            <div class="col-md-4 form-input">
                                                <label class="form-label">{{ __('hira.label_approved_reject_by') }}</label>
                                                <div class="view-data">{{ getUsername($log->approver_login_id ?? $log->exec_login_id) }}</div>
                                            </div>
                                            <div class="col-md-4 form-input">
                                                <label class="form-label">{{ __('hira.label_approved_reject_role_by') }}</label>
                                                <div class="view-data">{{ getRoleName($log->approver_role_id ?? $log->exec_role_id) }}</div>
                                            </div>
                                            <div class="col-md-4 form-input">
                                                <label class="form-label">{{ __('hira.label_approved_reject_designation_by') }}</label>
                                                <div class="view-data">{{ getUserdesignation($log->approver_des_id ?? $log->exec_des_id) }}</div>
                                            </div>
                                            <div class="col-md-4 form-input">
                                                <label class="form-label">{{ __('hira.label_approved_rejected_date_time') }}</label>
                                                <div class="view-data">{{ Displaydatetimeformat($log->action_datetime ?? $log->exec_report_dt) }}</div>
                                            </div>
                                            <div class="col-md-4 form-input">
                                                <label class="form-label">{{ __('hira.label_approved_rejected_status') }}</label>
                                                <div class="view-data">
                                                    @if ($log->approval_type_id == 11)
                                                        <span class="badge bg-success">{{ __('common.approved') }}</span>
                                                    @else
                                                        <span class="badge bg-danger">{{ __('common.rejected') }}</span>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="col-md-12 form-input">
                                                <label class="form-label">{{ __('common.reason') }}</label>
                                                <div class="view-data">{!! $log->remarks ?? $log->reason !!}</div>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                                @endif
                                @if (isset($approverApprovalData) && $approverApprovalData->isNotEmpty())
                                <div class="p-4 border rounded" style="margin-bottom:20px;">
                                    <div class="container-bg">
                                        <h5>{{ __('hira.approver_approval') }}</h5>
                                    </div>
                                    <div class="log-section">
                                        <div class="container-bg" style="background-color: #ffc107; border-left-color: #ff9800;">
                                            <h5>{{ __('hira.approval_details') }}</h5>
                                        </div>
                                        @php
                                            $lastVerifier = isset($verifierApprovalData) ? ($verifierApprovalData->where('approval_type_id', 11)->last() ?? $verifierApprovalData->last()) : null;
                                        @endphp
                                        @foreach ($approverApprovalData as $log)
                                        <div class="row g-3">
                                            <div class="col-md-4 form-input">
                                                <label class="form-label">{{ __('hira.col_verifier_by') }}</label>
                                                <div class="view-data">{{ $lastVerifier ? getUsername($lastVerifier->approver_login_id ?? $lastVerifier->exec_login_id) : '-' }}</div>
                                            </div>
                                            <div class="col-md-4 form-input">
                                                <label class="form-label">{{ __('hira.label_approved_reject_by') }}</label>
                                                <div class="view-data">{{ getUsername($log->approver_login_id ?? $log->exec_login_id) }}</div>
                                            </div>
                                            <div class="col-md-4 form-input">
                                                <label class="form-label">{{ __('hira.label_approved_reject_role_by') }}</label>
                                                <div class="view-data">{{ getRoleName($log->approver_role_id ?? $log->exec_role_id) }}</div>
                                            </div>
                                            <div class="col-md-4 form-input">
                                                <label class="form-label">{{ __('hira.label_approved_reject_designation_by') }}</label>
                                                <div class="view-data">{{ getUserdesignation($log->approver_des_id ?? $log->exec_des_id) }}</div>
                                            </div>
                                            <div class="col-md-4 form-input">
                                                <label class="form-label">{{ __('hira.label_approved_rejected_date_time') }}</label>
                                                <div class="view-data">{{ Displaydatetimeformat($log->action_datetime ?? $log->exec_report_dt) }}</div>
                                            </div>
                                            <div class="col-md-4 form-input">
                                                <label class="form-label">{{ __('hira.label_approved_rejected_status') }}</label>
                                                <div class="view-data">
                                                    @if ($log->approval_type_id == 3)
                                                        <span class="badge bg-success">{{ __('common.approved') }}</span>
                                                    @else
                                                        <span class="badge bg-danger">{{ __('common.rejected') }}</span>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="col-md-12 form-input">
                                                <label class="form-label">{{ __('common.reason') }}</label>
                                                <div class="view-data">{!! $log->remarks ?? $log->reason !!}</div>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                                @endif
                                <!-- Approve 1: Reviewer -->
                                @if ($canReviewer)
                                <div class="p-4 border rounded" style="margin-bottom:20px;">
                                    <div class="container-bg">
                                        <h5>{{ __('hira.reviewer_approval') }}</h5>
                                    </div>
                                    <div class="row g-3">
                                        <div class="col-md-4 form-input">
                                            <label class="form-label">{{ __('common.name') }}</label>
                                            <input type="text" readonly name="so_name" id='so_name' class="form-control" value="{{ getUsername(Auth::user()->id) }}">
                                            <input type="hidden" id="fk_hira_so_login_id" name="fk_hira_so_login_id" value="{{ Auth::user()->id }}">
                                        </div>
                                        <div class="col-md-4 form-input">
                                            <label class="form-label">{{ __('common.des_name') }}</label>
                                            <input type="text" readonly name="so_desg_name" id='hira_by_des' class="form-control" value="{{ getUserdesignation(Auth::user()->designation_id) }}">
                                            <input type="hidden" id="fk_hira_des_id" name="fk_hira_des_id" value="{{ Auth::user()->designation_id }}">
                                        </div>
                                        <div class="col-md-4 form-input">
                                            <label class="form-label">{{ __('common.date_time') }}</label>
                                            <input type="text" id="fk_hira_so_datetime" name="fk_hira_so_datetime" value="{{ Displaydatetimeformat(now()) }}" disabled class="form-control datepicker">
                                            <input type="hidden" id="fk_hira_so_role_id" name="fk_hira_so_role_id" value="{{ Auth::user()->role }}">
                                        </div>
                                        <div class="col-md-12 form-input">
                                            <label class="form-label require">{{ __('common.reason') }}</label>
                                            <textarea id="main_reviewer_res" class="form-control" name='main_reviewer_res' rows="4" cols="4"></textarea>
                                            <span class="text-danger main_reviewer_res_error" style="font-size: 12px;"></span>
                                        </div>
                                    </div>
                                    <div class="btn-submit-section text-center">
                                        <input type="submit" class="btn btn-success submit-buttons" name="approve" value="Approve" />
                                        <input type="submit" class="btn btn-danger submit-buttons" name="reject" value="Reject" />
                                    </div>
                                </div>
                                @endif
                                <!-- Approve 2: Verifier -->
                                @if ($canVerifier)
                                <div class="p-4 border rounded" style="margin-bottom:20px;">
                                    <div class="container-bg">
                                        <h5>{{ __('hira.verifier_approval') }}</h5>
                                    </div>
                                    <div class="row g-3">
                                        <div class="col-md-4 form-input">
                                            <label class="form-label">{{ __('common.name') }}</label>
                                            <input type="text" readonly name="so_name" id='so_name' class="form-control" value="{{ getUsername(Auth::user()->id) }}">
                                            <input type="hidden" id="fk_hira_so_login_id" name="fk_hira_so_login_id" value="{{ Auth::user()->id }}">
                                        </div>
                                        <div class="col-md-4 form-input">
                                            <label class="form-label">{{ __('common.des_name') }}</label>
                                            <input type="text" readonly name="so_desg_name" id='hira_by_des' class="form-control" value="{{ getUserdesignation(Auth::user()->designation_id) }}">
                                            <input type="hidden" id="fk_hira_des_id" name="fk_hira_des_id" value="{{ Auth::user()->designation_id }}">
                                        </div>
                                        <div class="col-md-4 form-input">
                                            <label class="form-label">{{ __('common.date_time') }}</label>
                                            <input type="text" id="fk_hira_so_datetime" name="fk_hira_so_datetime" value="{{ Displaydatetimeformat(now()) }}" disabled class="form-control datepicker">
                                            <input type="hidden" id="fk_hira_so_role_id" name="fk_hira_so_role_id" value="{{ Auth::user()->role }}">
                                        </div>
                                        <div class="col-md-12 form-input">
                                            <label class="form-label require">{{ __('common.reason') }}</label>
                                            <textarea id="main_verifier_res" class="form-control" name='main_verifier_res' rows="4" cols="4"></textarea>
                                            <span class="text-danger main_verifier_res_error" style="font-size: 12px;"></span>
                                        </div>
                                    </div>
                                    <div class="btn-submit-section text-center">
                                        <input type="submit" class="btn btn-success submit-buttons" name="approve" value="Approve" />
                                        <input type="submit" class="btn btn-danger submit-buttons" name="reject" value="Reject" />
                                    </div>
                                </div>
                                @endif
                                <!-- Approve 3: Approver -->
                                @if ($canApprover)
                                <div class="p-4 border rounded" style="margin-bottom:20px;">
                                    <div class="container-bg">
                                        <h5>{{ __('hira.approver_approval') }}</h5>
                                    </div>
                                    <div class="row g-3">
                                        <div class="col-md-4 form-input">
                                            <label class="form-label">{{ __('common.name') }}</label>
                                            <input type="text" readonly name="so_name" id='so_name' class="form-control" value="{{ getUsername(Auth::user()->id) }}">
                                            <input type="hidden" id="fk_hira_so_login_id" name="fk_hira_so_login_id" value="{{ Auth::user()->id }}">
                                        </div>
                                        <div class="col-md-4 form-input">
                                            <label class="form-label">{{ __('common.des_name') }}</label>
                                            <input type="text" readonly name="so_desg_name" id='hira_by_des' class="form-control" value="{{ getUserdesignation(Auth::user()->designation_id) }}">
                                            <input type="hidden" id="fk_hira_des_id" name="fk_hira_des_id" value="{{ Auth::user()->designation_id }}">
                                        </div>
                                        <div class="col-md-4 form-input">
                                            <label class="form-label">{{ __('common.date_time') }}</label>
                                            <input type="text" id="fk_hira_so_datetime" name="fk_hira_so_datetime" value="{{ Displaydatetimeformat(now()) }}" disabled class="form-control datepicker">
                                            <input type="hidden" id="fk_hira_so_role_id" name="fk_hira_so_role_id" value="{{ Auth::user()->role }}">
                                        </div>
                                        <div class="col-md-12 form-input">
                                            <label class="form-label require">{{ __('common.reason') }}</label>
                                            <textarea id="main_approver_res" class="form-control" name='main_approver_res' rows="4" cols="4"></textarea>
                                            <span class="text-danger main_approver_res_error" style="font-size: 12px;"></span>
                                        </div>
                                    </div>
                                    <div class="btn-submit-section text-center">
                                        <input type="submit" class="btn btn-success submit-buttons" name="approve" value="Approve" />
                                        <input type="submit" class="btn btn-danger submit-buttons" name="reject" value="Reject" />
                                    </div>
                                </div>
                                @endif
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--end row-->
    </div>
</div>
@stop
@push('script')
    <script type="text/javascript">
        function dateData() {
            $(".datepicker").datepicker({
                autoclose: true,
                startDate: new Date(),
                format: 'dd-mm-yyyy'
            }).on('changeDate', function(selected) {
                var minDate = new Date(selected.date.valueOf());
            });
        }
        $(document).on('click', '.addMorcerti', function(e) {
            e.preventDefault();
            let newFields = `
            <div class="col-sm-4 mt-3">
                <span class="float-right removeCertinew"><i class="fa fa-trash" style="color:red!important;"></i></span>
                <div class="form-group form-input">
                    <div class="fileinput fileinput-new" data-provides="fileinput">
                        <div class="fileinput-preview img-thumbnail" data-trigger="fileinput" style="width: 200px; height: 150px;">
                            <img src="{{ asset('assets/images/photo.png') }}" />
                        </div>
                        <div style="margin-right: 5px;">
                            <span class="btn-file" style="display: inline-block;">
                                <span class="btn btn-sm btn-primary fileinput-new">{{ __('common.upload_attachment') }}</span>
                                <span class="btn btn-sm btn-warning fileinput-exists">{{ __('common.change_img') }}</span>
                                <input type="file" name="useeafterfix[]" class="form-control other_competency_certi" accept="image/*,application/pdf"><br>
                                <span class="text-danger other_competency_certi_error" style="font-size: 12px;"></span>
                            </span>
                        </div>
                    </div>
                    <span class="error fileuploaderror"></span>
                </div>
            </div>
        `;
            $('.competency-details .row').append(newFields);
        });
        $(document).on('click', '.removeCertinew', function() {
            $(this).closest('.col-sm-4').remove();
        });
        $(document).ready(function() {
            dateData();
            setTargetDate();
            function setTargetDate() {
                var riskRating = $('#obs_risk_id').val();
                console.log('Risk Rating:', riskRating);
                if (!riskRating) {
                    $('#obs_assigner_target_date').val('');
                    return;
                }
                var targetDate = new Date();
                if (riskRating == 1) {
                    targetDate.setDate(targetDate.getDate() + 10);
                } else if (riskRating == 2) {
                    targetDate.setDate(targetDate.getDate() + 5);
                } else if (riskRating == 3) {
                    targetDate.setHours(targetDate.getHours() + 48);
                } else {
                    $('#obs_assigner_target_date').val('');
                    return;
                }
                var formattedDate = ('0' + targetDate.getDate()).slice(-2) + '-' +
                    ('0' + (targetDate.getMonth() + 1)).slice(-2) + '-' +
                    targetDate.getFullYear();
                $('#obs_assigner_target_date').val(formattedDate);
                $('#obs_assigner_target_date').datepicker('update', formattedDate);
                $('#obs_assigner_target_date_hidden').val(formattedDate)
            }
            $('#obs_risk_id').on('change', function() {
                setTargetDate();
            });
        });
        $(document).ready(function() {
            $('#HiraView').validate({
                ignore: [],
                rules: {
                    main_reviewer_res: {
                        required: true,
                        minlength: 3,
                        maxlength: 255,
                        normalizer: function(value) {
                            return $.trim(value);
                        },
                    },
                    main_verifier_res: {
                        required: true,
                        minlength: 3,
                        maxlength: 255,
                        normalizer: function(value) {
                            return $.trim(value);
                        },
                    },
                    main_approver_res: {
                        required: true,
                        minlength: 3,
                        maxlength: 255,
                        normalizer: function(value) {
                            return $.trim(value);
                        },
                    },
                },
                messages: {
                    main_reviewer_res: {
                        required: "{{ __('common.res_req') }}",
                        minlength: "{{ __('common.minchar') }}",
                        maxlength: "{{ __('hira.val_max_255_chars') }}"
                    },
                    main_verifier_res: {
                        required: "{{ __('common.res_req') }}",
                        minlength: "{{ __('common.minchar') }}",
                        maxlength: "{{ __('hira.val_max_255_chars') }}"
                    },
                    main_approver_res: {
                        required: "{{ __('common.res_req') }}",
                        minlength: "{{ __('common.minchar') }}",
                        maxlength: "{{ __('hira.val_max_255_chars') }}"
                    },
                },
                errorElement: 'span',
                errorPlacement: function(error, element) {
                    error.addClass('invalid-feedback');
                    element.closest('.form-input').append(error);
                },
                submitHandler: function(form) {
                    for (instance in CKEDITOR.instances) {
                        CKEDITOR.instances[instance].updateElement();
                    }
                    form.submit();
                },
            });
        });
    </script>
@endpush
