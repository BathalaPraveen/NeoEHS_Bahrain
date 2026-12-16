@extends('admin.layouts.layout')
@section('title', __('machinery.view_schedule_details'))
@section('pageurl', admin_url('machinary/schedule'))
@push('style')
    <style>
        .table td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: center;
        }

        #obs_assigner_target_date:disabled,
        #fk_obs_so_datetime:disabled {
            background-color: #e9ecef !important;
            color: #495057;
            opacity: 1;
        }

        span#useeafterfix\[\]-error {
            padding: 86px;
        }

        .btn-info,
        .btn-success,
        .btn-danger {
            border-radius: 7px;
            color: white;
        }

        .btn-success {
            background-color: rgb(40, 167, 69);
        }

        .btn-success:hover,
        .btn-success:focus {
            background-color: rgb(40, 167, 69);
        }

        .btn-danger {
            background-color: rgb(220, 53, 69);
        }

        .btn-danger:hover,
        .btn-danger:focus {
            background-color: rgb(220, 53, 69);
        }
    </style>
@endpush
@section('content')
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
                            <li class="breadcrumb-item">{{ __('machinery.machinery_management') }}</li>
                            <li class="breadcrumb-item"><a href="{{ admin_url('machinary/schedule') }}"
                                    class="">{{ __('machinery.schedule_text') }}</a></li>
                            <li class="breadcrumb-item active" aria-current="page">{{ __('machinery.schedule_view') }}</li>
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
                                            <h5 class="card-title">{{ __('machinery.view_schedule_details') }}</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <x-button-back href="{{ admin_url('machinary/schedule') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <hr />
                                <div class="card">
                                    <div class="card-body ">
                                        <div class="row">
                                            <div class="col-12">
                                                <div class="card p-3">
                                                    <div class="container-bg p-9">
                                                        <b>{{ __('machinery.schedule_details') }}</b>
                                                    </div>
                                                    {{-- @dd( $listScheduledata); --}}
                                                    <div class="card-body p-0">
                                                        <div class="table-responsive table-bordered">
                                                            <table class="table" style="width: 100%; margin-bottom: 0;">
                                                                <tbody>
                                                                    <tr>
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>{{ __('machinery.schedule_id') }}</b>
                                                                        </td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;">
                                                                            {{ $listScheduledata->schedule_un_id }}
                                                                        </td>
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>{{ __('machinery.machine_name') }}</b>
                                                                        </td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;">
                                                                            {{ getMachinename($listScheduledata->machine_name) ?: '-' }}
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>{{ __('machinery.maintenance_type') }}</b>
                                                                        </td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;">
                                                                            {{ getMachinetype($listScheduledata->maintenance_type) ?: '-' }}
                                                                        </td>
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>{{ __('machinery.maintenance_date') }}</b>
                                                                        </td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;">
                                                                            {{ Displaydateformat($listScheduledata->maintenance_date) ?: '-' }}
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>{{ __('machinery.engineer_name') }}</b>
                                                                        </td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;">
                                                                            {{ getUsername($listScheduledata->engineer_name) ?: '-' }}
                                                                        </td>
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>{{ __('machinery.alert_before') }}</b>
                                                                        </td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;">
                                                                            {{ $listScheduledata->alert_before ?: '-' }}
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>{{ __('machinery.alert_before_type') }}</b>
                                                                        </td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;">
                                                                            {{ $warrantyTypes[$listScheduledata->alert_before_type] ?? '-' }}
                                                                        </td>
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>{{ __('machinery.alert_interval') }}</b>
                                                                        </td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;">
                                                                            {{ $listScheduledata->alert_interval ?: '-' }}
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>{{ __('machinery.alert_interval_type') }}</b>
                                                                        </td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;">
                                                                           {{ $warrantyTypes[$listScheduledata->alert_interval_type] ?? '-' }}
                                                                        </td>
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>{{ __('machinery.alert_format') }}</b>
                                                                        </td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;">
                                                                            {{ $AlertFormate[$listScheduledata->alert_format] ?? '-' }}
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>{{ __('common.description') }}</b>
                                                                        </td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;"
                                                                            colspan="4">
                                                                           {{ trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($listScheduledata->schedule_desc)))) ?: '-' }}
                                                                        </td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>

                                                {{-- @dd($listScheduledata); --}}
                                                @php
                                                    $url = '';
                                                    $Permission = PERMIS;
                                                    $rLogs = $reviewerLogs ?? collect();
                                                    $vLogs = $verifierLogs ?? collect();
                                                    $aLogs = $approverLogs ?? collect();
                                                    $userRoleIds = getUserRoleId($user_id);
                                                    $isEngineerOrSuper = (int) $listScheduledata->engineer_name === (int) $user_id
                                                        || !empty(array_intersect($userRoleIds, $Permission['view_supadmin'] ?? []));
                                                    if (isset($listScheduledata)) {
                                                        if ((int) $listScheduledata->opertional_status === MACH_SCHE_STATUS['SCHEDULED']) {
                                                            $url = 'machinary/schedule/report/submit';
                                                        } elseif (in_array((int) $listScheduledata->opertional_status, [MACH_SCHE_STATUS['IN_PROGRESS'], MACH_SCHE_STATUS['REVIEWER_REJECTED']], true)) {
                                                            $url = 'machinary/schedule/reportupdate';
                                                        } elseif (!empty($stageAccess['reviewer'])) {
                                                            $url = 'machinary/schedule/reviewer_approve';
                                                        } elseif (!empty($stageAccess['verifier'])) {
                                                            $url = 'machinary/schedule/verifier_approve';
                                                        } elseif (!empty($stageAccess['approver'])) {
                                                            $url = 'machinary/schedule/approver_approve';
                                                        }
                                                    }
                                                @endphp

                                                @if (!empty($ScheduleReportdata) && (int) $listScheduledata->opertional_status >= MACH_SCHE_STATUS['WAITING_REVIEWER'])
                                                    <div class="card p-3">
                                                        <div class="container-bg p-9">
                                                            <b>{{ __('machinery.spare_parts_details') }}</b>
                                                        </div>
                                                        <div class="card-body p-0">
                                                            <div class="table-responsive table-bordered">
                                                                <table class="table" style="width: 100%; margin-bottom: 0;">
                                                                    <tbody>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>{{ __('machinery.spare_part') }}</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:</td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                {{ getSparePart($ScheduleReportdata->spare_part) }}
                                                                            </td>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>{{ __('common.status') }}</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:</td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                {{ strip_tags(getMachScheStatus($listScheduledata->opertional_status)) ?: '-' }}
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>{{ __('machinery.engineer_name') }}</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:</td>
                                                                            <td style="width: 25%; text-align: left;" colspan="4">
                                                                                {{ strip_tags(getUsername($ScheduleReportdata->reported_by)) ?: '-' }}
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>{{ __('common.description') }}</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:</td>
                                                                            <td style="width: 25%; text-align: left;" colspan="4">
                                                                                {{ strip_tags($ScheduleReportdata->description) ?: '-' }}
                                                                            </td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endif

                                                {{-- Level 1: Reviewer Approval Log --}}
                                                @if ($rLogs->isNotEmpty())
                                                    <div class="card p-3">
                                                        <label class="fw-bold p-2 btn-primary" style="font-size:18px;" id="card-header-box">{{ __('machinery.reviewer_log_details') }}</label>
                                                        <div class="card-body p-0">
                                                            @foreach ($rLogs as $rLog)
                                                                @php
                                                                    $isRevAppr = ((int) $rLog->approval_type_id === MACH_SCHE_LOG_TYPE['REVIEWER_APPROVED']);
                                                                    $reason = $rLog->fk_uh_app_desc ?: ($rLog->fk_uh_rej_desc ?? '');
                                                                @endphp
                                                                <div class="table-responsive table-bordered mt-2">
                                                                    <table class="table" style="width: 100%; margin-bottom: 0;">
                                                                        <tbody>
                                                                            <tr>
                                                                                <td style="width: 20%; text-align: left;"><b>{{ __('common.status') }}</b></td>
                                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                                <td style="width: 25%; text-align: left;">
                                                                                    @if ($isRevAppr)
                                                                                        <span class="badge bg-success">{{ __('machinery.reviewed') }}</span>
                                                                                    @else
                                                                                        <span class="badge bg-danger">{{ __('common.rejected') }}</span>
                                                                                    @endif
                                                                                </td>
                                                                                <td style="width: 20%; text-align: left;"><b>{{ __('machinery.rev_rej_DT') }}</b></td>
                                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                                <td style="width: 25%; text-align: left;">{{ Displaydatetimeformat($rLog->fk_uh_datetime ?? $rLog->created_at) }}</td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td style="width: 20%; text-align: left;"><b>{{ __('machinery.rev_rej_by') }}</b></td>
                                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                                <td style="width: 25%; text-align: left;">{{ getUsername($rLog->fk_uh_login_id) }} ({{ getUserRoleName($rLog->fk_uh_login_id) }})</td>
                                                                                <td style="width: 20%; text-align: left;"><b>{{ __('machinery.reviewer_designation') }}</b></td>
                                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                                <td style="width: 25%; text-align: left;">{{ getDesignationname($rLog->fk_uh_des_id) ?: '-' }}</td>
                                                                            </tr>
                                                                            @if (!$isRevAppr)
                                                                                <tr>
                                                                                    <td style="width: 20%; text-align: left;"><b>{{ __('common.rej_for_res') }}</b></td>
                                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                                    <td style="width: 75%; text-align: left;" colspan="4">{{ $reason }}</td>
                                                                                </tr>
                                                                            @elseif (!empty($reason))
                                                                                <tr>
                                                                                    <td style="width: 20%; text-align: left;"><b>{{ __('machinery.rev_res') }}</b></td>
                                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                                    <td style="width: 75%; text-align: left;" colspan="4">{{ $reason }}</td>
                                                                                </tr>
                                                                            @endif
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                @endif

                                                {{-- Level 2: Verifier Approval Log --}}
                                                @if ($vLogs->isNotEmpty())
                                                    <div class="card p-3">
                                                        <label class="fw-bold p-2 btn-primary" style="font-size:18px;" id="card-header-box">{{ __('machinery.verifier_log_details') }}</label>
                                                        <div class="card-body p-0">
                                                            @foreach ($vLogs as $vLog)
                                                                @php
                                                                    $isVerAppr = ((int) $vLog->approval_type_id === MACH_SCHE_LOG_TYPE['VERIFIER_APPROVED']);
                                                                    $revApprovedLog = $rLogs->where('approval_type_id', MACH_SCHE_LOG_TYPE['REVIEWER_APPROVED'])->last();
                                                                    $revByName = $revApprovedLog ? getUsername($revApprovedLog->fk_uh_login_id) : '-';
                                                                    $reason = $vLog->fk_uh_app_desc ?: ($vLog->fk_uh_rej_desc ?? '');
                                                                @endphp
                                                                <div class="table-responsive table-bordered mt-2">
                                                                    <table class="table" style="width: 100%; margin-bottom: 0;">
                                                                        <tbody>
                                                                            <tr>
                                                                                <td style="width: 20%; text-align: left;"><b>{{ __('common.status') }}</b></td>
                                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                                <td style="width: 25%; text-align: left;">
                                                                                    @if ($isVerAppr)
                                                                                        <span class="badge bg-success">{{ __('machinery.verified') }}</span>
                                                                                    @else
                                                                                        <span class="badge bg-danger">{{ __('common.rejected') }}</span>
                                                                                    @endif
                                                                                </td>
                                                                                <td style="width: 20%; text-align: left;"><b>{{ __('machinery.ver_rej_DT') }}</b></td>
                                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                                <td style="width: 25%; text-align: left;">{{ Displaydatetimeformat($vLog->fk_uh_datetime ?? $vLog->created_at) }}</td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td style="width: 20%; text-align: left;"><b>{{ __('machinery.ver_rej_by') }}</b></td>
                                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                                <td style="width: 25%; text-align: left;">{{ getUsername($vLog->fk_uh_login_id) }} ({{ getUserRoleName($vLog->fk_uh_login_id) }})</td>
                                                                                <td style="width: 20%; text-align: left;"><b>{{ __('machinery.reviewed_by') }}</b></td>
                                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                                <td style="width: 25%; text-align: left;">{{ $revByName }}</td>
                                                                            </tr>
                                                                            @if (!$isVerAppr)
                                                                                <tr>
                                                                                    <td style="width: 20%; text-align: left;"><b>{{ __('common.rej_for_res') }}</b></td>
                                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                                    <td style="width: 75%; text-align: left;" colspan="4">{{ $reason }}</td>
                                                                                </tr>
                                                                            @elseif (!empty($reason))
                                                                                <tr>
                                                                                    <td style="width: 20%; text-align: left;"><b>{{ __('machinery.ver_res') }}</b></td>
                                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                                    <td style="width: 75%; text-align: left;" colspan="4">{{ $reason }}</td>
                                                                                </tr>
                                                                            @endif
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                @endif

                                                {{-- Level 3: Approver Approval Log --}}
                                                @if ($aLogs->isNotEmpty())
                                                    <div class="card p-3">
                                                        <label class="fw-bold p-2 btn-primary" style="font-size:18px;" id="card-header-box">{{ __('machinery.approver_log_details') }}</label>
                                                        <div class="card-body p-0">
                                                            @foreach ($aLogs as $aLog)
                                                                @php
                                                                    $isApproverAppr = ((int) $aLog->approval_type_id === MACH_SCHE_LOG_TYPE['APPROVER_APPROVED']);
                                                                    $verApprovedLog = $vLogs->where('approval_type_id', MACH_SCHE_LOG_TYPE['VERIFIER_APPROVED'])->last();
                                                                    $verByName = $verApprovedLog ? getUsername($verApprovedLog->fk_uh_login_id) : '-';
                                                                    $reason = $aLog->fk_uh_app_desc ?: ($aLog->fk_uh_rej_desc ?? '');
                                                                @endphp
                                                                <div class="table-responsive table-bordered mt-2">
                                                                    <table class="table" style="width: 100%; margin-bottom: 0;">
                                                                        <tbody>
                                                                            <tr>
                                                                                <td style="width: 20%; text-align: left;"><b>{{ __('common.status') }}</b></td>
                                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                                <td style="width: 25%; text-align: left;">
                                                                                    @if ($isApproverAppr)
                                                                                        <span class="badge bg-success">{{ __('common.approved') }}</span>
                                                                                    @else
                                                                                        <span class="badge bg-danger">{{ __('common.rejected') }}</span>
                                                                                    @endif
                                                                                </td>
                                                                                <td style="width: 20%; text-align: left;"><b>{{ __('common.app_rej_DT') }}</b></td>
                                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                                <td style="width: 25%; text-align: left;">{{ Displaydatetimeformat($aLog->fk_uh_datetime ?? $aLog->created_at) }}</td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td style="width: 20%; text-align: left;"><b>{{ __('common.app_rej_by') }}</b></td>
                                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                                <td style="width: 25%; text-align: left;">{{ getUsername($aLog->fk_uh_login_id) }} ({{ getUserRoleName($aLog->fk_uh_login_id) }})</td>
                                                                                <td style="width: 20%; text-align: left;"><b>{{ __('machinery.verified_by') }}</b></td>
                                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                                <td style="width: 25%; text-align: left;">{{ $verByName }}</td>
                                                                            </tr>
                                                                            @if (!$isApproverAppr)
                                                                                <tr>
                                                                                    <td style="width: 20%; text-align: left;"><b>{{ __('common.rej_for_res') }}</b></td>
                                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                                    <td style="width: 75%; text-align: left;" colspan="4">{{ $reason }}</td>
                                                                                </tr>
                                                                            @elseif (!empty($reason))
                                                                                <tr>
                                                                                    <td style="width: 20%; text-align: left;"><b>{{ __('common.app_res') }}</b></td>
                                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                                    <td style="width: 75%; text-align: left;" colspan="4">{{ $reason }}</td>
                                                                                </tr>
                                                                            @endif
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                @endif

                                                <div class="basic-form">
                                                    <form method="POST" id="schedule_form"
                                                        action="{{ admin_url($url) }}" enctype="multipart/form-data">
                                                        @csrf
                                                        <input type="hidden" name="engineer" id="engineer"
                                                            value="{{ $listScheduledata->engineer_name }}">
                                                        <input type="hidden" name="reported_by" id="reported_by"
                                                            value="{{ $user_id }}">
                                                        <input type="hidden" name="scheduled_by" id="scheduled_by"
                                                            value="{{ $listScheduledata->reported_by }}">
                                                        <input type="hidden" name="sche_main_id" id="sche_main_id"
                                                            value="{{ $listScheduledata->id }}">
                                                        @if (
                                                            $isEngineerOrSuper &&
                                                                in_array((int) $listScheduledata->opertional_status, [
                                                                    MACH_SCHE_STATUS['SCHEDULED'],
                                                                    MACH_SCHE_STATUS['IN_PROGRESS'],
                                                                    MACH_SCHE_STATUS['REVIEWER_REJECTED'],
                                                                ], true))

                                                                <div class="card p-3">
                                                                    <div class="container-bg p-9">
                                                                        <b>{{ __('machinery.spare_parts_details') }}</b>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-md-4 mt-2">
                                                                            <div class="form-group form-input ">
                                                                                <label class="form-label require">{{ __('machinery.spare_part') }}</label>
                                                                                @php
                                                                                    $selectedSpares = [];
                                                                                    if (
                                                                                        !empty(
                                                                                            $ScheduleReportdata->spare_part
                                                                                        )
                                                                                    ) {
                                                                                        $selectedSpares = explode(
                                                                                            ',',
                                                                                            $ScheduleReportdata->spare_part,
                                                                                        );
                                                                                    }
                                                                                @endphp
                                                                                <select name="spare_part[]"
                                                                                    id="spare_part"
                                                                                    class="form-control select2" multiple
                                                                                    style="width:100%">
                                                                                    @foreach ($SparepartList as $spare)
                                                                                        <option
                                                                                            value="{{ encryptId($spare->id) }}"
                                                                                            {{ in_array($spare->id, $selectedSpares) ? 'selected' : '' }}>
                                                                                            {{ $spare->sparepart_name }}
                                                                                        </option>
                                                                                    @endforeach
                                                                                </select>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-4 mt-2">
                                                                            <div class="form-group form-input">
                                                                                <label
                                                                                    class="form-label require">{{ __('common.status') }}</label>
                                                                                <select name="status" id="status"
                                                                                    class="form-control select2">
                                                                                    <option value="">{{ __('common.select') }}</option>
                                                                                    <option value="{{ MACH_SCHE_STATUS['IN_PROGRESS'] }}"
                                                                                        {{ isset($listScheduledata) && (int) $listScheduledata->opertional_status === MACH_SCHE_STATUS['IN_PROGRESS'] ? 'selected' : '' }}>
                                                                                        {{ __('common.in_progress') }}
                                                                                    </option>
                                                                                    <option value="{{ MACH_SCHE_STATUS['WAITING_REVIEWER'] }}"
                                                                                        {{ isset($listScheduledata) && (int) $listScheduledata->opertional_status === MACH_SCHE_STATUS['WAITING_REVIEWER'] ? 'selected' : '' }}>
                                                                                        {{ __('common.completed') }}
                                                                                    </option>
                                                                                </select>
                                                                                <span
                                                                                    class="text-danger alert_before_error"
                                                                                    style="font-size: 12px;"></span>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-12 form-input mt-2">
                                                                            <label class="form-label">{{ __('common.description') }}</label>
                                                                            <textarea name="schedule_desc" id="schedule_desc" ckedit="ckeditor">{!! $ScheduleReportdata->description ?? '' !!}</textarea>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <hr>
                                                                <div class="submit-button" style="text-align: center;">
                                                                    <x-button-submit class="submit"></x-button-submit>
                                                                </div>
                                                        @endif

                                                        @foreach ([
                                                            'reviewer' => __('machinery.reviewer_approval_details'),
                                                            'verifier' => __('machinery.verifier_approval_details'),
                                                            'approver' => __('machinery.approver_approval_details'),
                                                        ] as $stageKey => $stageHeading)
                                                            @if (!empty($stageAccess[$stageKey]))
                                                                <div class="card p-3">
                                                                    <div class="container-bg p-9">
                                                                        <b>{{ $stageHeading }}</b>
                                                                    </div>
                                                                    <div class="card-body">
                                                                        <div class="row">
                                                                            <div class="col-md-4">
                                                                                <div class="form-group form-input">
                                                                                    <label class="form-label">{{ __('common.name') }}</label>
                                                                                    <input type="text" readonly class="form-control" value="{{ getUsername($user_id) }}">
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-4">
                                                                                <div class="form-group form-input">
                                                                                    <label class="form-label">{{ __('common.designation') }}</label>
                                                                                    <input type="text" readonly class="form-control" value="{{ getDesignationname($user->designation_id) }}">
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-4">
                                                                                <div class="form-group form-input">
                                                                                    <label class="form-label">{{ __('common.date_and_time') }}</label>
                                                                                    <input type="text" disabled class="form-control" value="{{ Displaydatetimeformat(now()) }}">
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-12 mt-2">
                                                                                <div class="form-group form-input">
                                                                                    <label class="form-label require">{{ __('common.reason') }}</label>
                                                                                    <textarea id="sche_{{ $stageKey }}_res" class="form-control" name="sche_{{ $stageKey }}_res" rows="4" cols="4"></textarea>
                                                                                    <span class="text-danger sche_{{ $stageKey }}_res" style="font-size: 12px;"></span>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="form-group m-t-10 text-center">
                                                                        <div class="d-flex justify-content-center gap-2 submit-button">
                                                                            <button type="submit" class="btn btn-success submit-buttons" name="approve" value="{{ MACH_SCHE_ACTION['APPROVE'] }}">
                                                                                {{ __('common.approve') }}
                                                                            </button>
                                                                            <button type="submit" class="btn btn-danger submit-buttons" name="approve" value="{{ MACH_SCHE_ACTION['REJECT'] }}">
                                                                                {{ __('common.reject') }}
                                                                            </button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            @endif
                                                        @endforeach

                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
@stop
@push('script')
    <script type="text/javascript" nonce="projectcab">
        $(document).ready(function() {
            var submitAction = '';
            $('.submit-buttons').on('click', function() {
                submitAction = $(this).val();
            });

            if ($('#schedule_desc').length > 0) {
                CKEDITOR.replace('schedule_desc', {
                    toolbar: [{
                            name: 'basicstyles',
                            items: ['Bold', 'Italic', 'Underline', 'Strike', 'RemoveFormat', 'Subscript', 'Superscript']
                        },
                        {
                            name: 'paragraph',
                            items: ['NumberedList', 'BulletedList']
                        },
                        {
                            name: 'colors',
                            items: ['TextColor']
                        }
                    ]
                });
            }

            $(document).on('submit', '#schedule_form', function(e) {
                e.preventDefault();
            });
            $('#schedule_form').validate({
                ignore: ':hidden:not(.select2-hidden-accessible), [disabled]',
                rules: {
                     "spare_part[]": {
                        required: function() {
                            return $('#spare_part').length > 0;
                        },
                        minlength: 1
                    },
                    status: {
                        required: function() {
                            return $('#status').length > 0;
                        }
                    },
                    sche_reviewer_res: {
                        required: function() {
                            return $('#sche_reviewer_res').length > 0;
                        },
                        minlength: 3,
                        maxlength: 255,
                        normalizer: function(value) {
                            return $.trim(value);
                        }
                    },
                    sche_verifier_res: {
                        required: function() {
                            return $('#sche_verifier_res').length > 0;
                        },
                        minlength: 3,
                        maxlength: 255,
                        normalizer: function(value) {
                            return $.trim(value);
                        }
                    },
                    sche_approver_res: {
                        required: function() {
                            return $('#sche_approver_res').length > 0;
                        },
                        minlength: 3,
                        maxlength: 255,
                        normalizer: function(value) {
                            return $.trim(value);
                        }
                    },
                },
                messages: {
                   "spare_part[]": {
                        required: "{{ __('machinery.spare_part_required_js') }}",
                        minlength: "{{ __('machinery.select_at_least_one_spare_part_js') }}"
                    },
                    status: {
                        required: "{{ __('machinery.status_required_js') }}",
                    },
                    sche_reviewer_res: {
                        required: "{{ __('common.reason_req') }}",
                        minlength: "{{ __('machinery.reason_min_length_js') }}",
                        maxlength: "{{ __('machinery.reason_max_length_js') }}"
                    },
                    sche_verifier_res: {
                        required: "{{ __('common.reason_req') }}",
                        minlength: "{{ __('machinery.reason_min_length_js') }}",
                        maxlength: "{{ __('machinery.reason_max_length_js') }}"
                    },
                    sche_approver_res: {
                        required: "{{ __('common.reason_req') }}",
                        minlength: "{{ __('machinery.reason_min_length_js') }}",
                        maxlength: "{{ __('machinery.reason_max_length_js') }}"
                    },
                },
                errorElement: 'span',
                errorPlacement: function(error, element) {
                    error.addClass('invalid-feedback');
                    element.closest('.form-input').append(error);
                },
                highlight: function(element, errorClass, validClass) {
                    $(element).addClass('is-invalid');
                },
                unhighlight: function(element, errorClass, validClass) {
                    $(element).removeClass('is-invalid');
                },
                submitHandler: function(form) {
                    if (submitAction && !$(form).find('input[type="hidden"][name="approve"]').length) {
                        $('<input>').attr({
                            type: 'hidden',
                            name: 'approve',
                            value: submitAction
                        }).appendTo(form);
                    }
                    if (typeof CKEDITOR !== 'undefined') {
                        for (var instance in CKEDITOR.instances) {
                            CKEDITOR.instances[instance].updateElement();
                        }
                    }
                    form.submit();
                }
            });
        });
    </script>
@endpush