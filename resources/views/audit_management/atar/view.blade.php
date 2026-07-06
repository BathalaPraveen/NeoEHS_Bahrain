@extends('admin.layouts.layout')
@section('title', __('audit.audit_atar_approvals'))
@section('pageurl', admin_url('audit/atar/list'))
@push('style')
    <style>
        .table td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: center;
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
                            <li class="breadcrumb-item">{{ __('audit.audit_management') }}</li>
                            <li class="breadcrumb-item"><a href="{{ admin_url('manage_document/list') }}"
                                    class="">{{ __('audit.audit_atar') }}</a></li>
                            <li class="breadcrumb-item active" aria-current="page">{{ __('audit.audit_atar_view') }}</li>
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
                                            <h5 class="card-title">{{ __('audit.view_atar_report') }}</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <x-button-back href="{{ admin_url('audit/atar/list') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <hr />
                                @php
                                    $url = '';
                                    if (isset($AatarCaData)) {
                                        if (
                                            $AatarCaData->audit_app_status == 1 ||
                                            $AatarCaData->audit_app_status == 4
                                        ) {
                                            $url = 'audit/add/saveCaAProveDetails';
                                        } elseif ($AatarCaData->audit_app_status == 2) {
                                            $url = 'audit/add/Final_Approve';
                                        } elseif ($AatarCaData->audit_app_status == 5) {
                                            $url = 'audit/add/overdue_update';
                                        }
                                    }
                                    $AuditPermission = AUDITPERM;
                                @endphp
                                <form method="POST" id="atarview" action="{{ admin_url($url) }}"
                                    enctype="multipart/form-data">
                                    @csrf
                                    <div class="card">
                                        <div class="card-body ">
                                            <div class="row">
                                                <!-- Personal Details Card -->
                                                <div class="col-12">
                                                    <div class="card p-3">
                                                        <div class="container-bg p-9">
                                                            <b>{{ __('audit.reporter_details') }}</b>
                                                        </div>
                                                        <div class="card-body p-0">
                                                            <div class="table-responsive table-bordered">
                                                                <table class="table"
                                                                    style="width: 100%; margin-bottom: 0;">
                                                                    <tbody>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>{{ __('common.reporter_name') }}</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                {{ getUsername($AuditMainData->audit_reporter_id) }}
                                                                            </td>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>{{ __('audit.reporter_designation') }}</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                {{ getDesignationname($AuditMainData->audit_reporter_desg_id) }}
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>{{ __('audit.reported_date_time') }}</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;"
                                                                                colspan="4">
                                                                                {{ Displaydatetimeformat($AuditMainData->audit_report_datetime) }}
                                                                            </td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="card p-3">
                                                        <div class="container-bg p-9">
                                                            <b>{{ __('common.operating_management_details') }}</b>
                                                        </div>
                                                        <div class="card-body p-0">
                                                            <div class="table-responsive table-bordered">
                                                                <table class="table"
                                                                    style="width: 100%; margin-bottom: 0;">
                                                                    <tbody>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>{{ __('common.company_name') }}</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                {{ getCompanyname(isset($AuditMainData->audit_com_id) ? $AuditMainData->audit_com_id : '-') }}
                                                                            </td>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>{{ __('common.loc_name') }}</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                {{ getLocationname(isset($AuditMainData->audit_spec_loc_id) ? $AuditMainData->audit_spec_loc_id : '-') }}
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>{{ __('common.unit_name') }}</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;"
                                                                                colspan="4">
                                                                                {{ getUnitname(isset($AuditMainData->audit_loc_id) ? $AuditMainData->audit_loc_id : '-') }}
                                                                            </td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="card p-3">
                                                        <div class="container-bg p-9">
                                                            <b>{{ __('audit.audit_details') }}</b>
                                                        </div>
                                                        <div class="card-body p-0">
                                                            <div class="table-responsive table-bordered">
                                                                <table class="table"
                                                                    style="width: 100%; margin-bottom: 0;">
                                                                    <tbody>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>{{ __('audit.audit_id') }}</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                {{ $AuditMainData->audit_id ? $AuditMainData->audit_id : '-' }}
                                                                            </td>
                                                                            <td style="width: 20%; text-align: left;">
                                                                               <b>{{ __('audit.audit_type') }}</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                {{ getAuditTypename(isset($AuditMainData->audit_type) ? $AuditMainData->audit_type : '-') }}
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>{{ __('audit.standards') }}</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;"
                                                                                colspan="4">
                                                                                {!! $AuditMainData->standards !!}
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                               <b>{{ __('audit.scope') }}</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;"
                                                                                colspan="4">
                                                                                {!! $AuditMainData->scope !!}
                                                                            </td>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                               <b>{{ __('audit.criteria') }}</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;"
                                                                                colspan="4">
                                                                                {!! $AuditMainData->criteria !!}
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>{{ __('audit.objective') }}</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;"
                                                                                colspan="4">
                                                                                {!! $AuditMainData->objective !!}
                                                                            </td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="card p-3">
                                                        <div class="container-bg p-9">
                                                            <b>{{ __('audit.audit_operational_details') }}</b>
                                                        </div>
                                                        <div class="card-body p-0 ">
                                                            <div class="table-responsive table-bordered">
                                                                <table class="table mt-2"
                                                                    style="width: 100%; margin-bottom: 0;">
                                                                    <tbody>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>{{ __('audit.department') }}</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                {{ getDepartment($AuditReportData->audit_dept_id) ?? '-' }}
                                                                            </td>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>{{ __('common.start_date') }}</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                {{ Displaydateformat($AuditReportData->start_date) ?? '-' }}
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>{{ __('common.end_date') }}</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                {{ Displaydateformat($AuditReportData->end_date) ?? '-' }}
                                                                            </td>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>{{ __('audit.time') }}</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                {{ Displaytimeformat($AuditReportData->time) ?? '-' }}
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>{{ __('audit.auditor') }}</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                {{ implode(', ', array_map(fn($id) => getUsername($id), explode(',', $AuditReportData->auditor))) }}
                                                                            </td>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>{{ __('audit.lead_auditor') }}</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                {{ $AuditReportData->lead_auditor ? getUsername($AuditReportData->lead_auditor) : '-' }}
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>{{ __('audit.auditee') }}</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                {{ implode(', ', array_map(fn($id) => getUsername($id), explode(',', $AuditReportData->auditee))) }}
                                                                            </td>
                                                                            <td style="width: 20%; text-align: left;">
                                                                               <b>{{ __('audit.lead_auditee') }}</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                {{ $AuditReportData->lead_auditee ? getUsername($AuditReportData->lead_auditee) : '-' }}
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>{{ __('audit.comment') }}</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;"
                                                                                colspan="4">
                                                                                {{ $AuditReportData->comments ? $AuditReportData->comments : '-' }}
                                                                            </td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    @if ($AatarCaData->audit_app_status > 1 && $log_data->count() > 0)
                                                        <div class="card p-3">
                                                            <div class="container-bg p-9">
                                                                <b>{{ __('common.action_details') }}</b>
                                                            </div>
                                                            <div class="card-body p-0">
                                                                <div class="table-responsive ">
                                                                    <table class="table">
                                                                        <thead>
                                                                            <tr>
                                                                                <th
                                                                                    style="text-align: center;border:solid 1px #ccc">
                                                                                    {{ __('common.sno') }}</th>
                                                                                <th
                                                                                    style="text-align: center;border:solid 1px #ccc">
                                                                                    {{ __('common.act_dec') }}
                                                                                </th>
                                                                                <th
                                                                                    style="text-align: center;border:solid 1px #ccc">
                                                                                    {{ __('common.date_time') }}</th>
                                                                                <th
                                                                                    style="text-align: center;border:solid 1px #ccc">
                                                                                    {{ __('common.attachments') }}</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            @foreach ($log_data as $index => $log)
                                                                                @php
                                                                                     $matchingFiles = $image->where(
                                                                                        'audit_ca_log_id',
                                                                                        $log->ca_log_id
                                                                                    );
                                                                                    $rowSpan = max(
                                                                                        1,
                                                                                        $matchingFiles->count(),
                                                                                    );
                                                                                @endphp
                                                                                <tr>
                                                                                    <td rowspan="{{ $rowSpan }}">
                                                                                        {{ $index + 1 }}
                                                                                    </td>
                                                                                    <td class="text-start"
                                                                                        rowspan="{{ $rowSpan }}">
                                                                                        {{ $log->fk_audit_ca_desc }}</td>
                                                                                    <td rowspan="{{ $rowSpan }}">
                                                                                        {{ Displaydateformat($log->fk_audit_ca_datetime) }}
                                                                                    </td>
                                                                                    @if ($matchingFiles->count() > 0)
                                                                                        @php
                                                                                            $firstFile = $matchingFiles->first();
                                                                                            $ext = strtolower(
                                                                                                pathinfo(
                                                                                                    $firstFile->audit_file_path,
                                                                                                    PATHINFO_EXTENSION,
                                                                                                ),
                                                                                            );
                                                                                        @endphp
                                                                                        <td>
                                                                                            @if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'bmp']))
                                                                                                <img src="{{ asset($firstFile->audit_file_path) }}"
                                                                                                    class="img-thumbnail"
                                                                                                    style="max-width: 100px; max-height: 100px;">
                                                                                            @else
                                                                                                <a href="{{ asset($firstFile->audit_file_path) }}"
                                                                                                    target="_blank">
                                                                                                    📄 {{ __('common.view_doc') }}
                                                                                                </a>
                                                                                            @endif
                                                                                        </td>
                                                                                    @else
                                                                                        <td>{{ __('common.no_att') }}</td>
                                                                                    @endif
                                                                                </tr>
                                                                                @foreach ($matchingFiles->slice(1) as $file)
                                                                                    @php
                                                                                        $ext = strtolower(
                                                                                            pathinfo(
                                                                                                $file->audit_file_path,
                                                                                                PATHINFO_EXTENSION,
                                                                                            ),
                                                                                        );
                                                                                    @endphp
                                                                                    <tr>
                                                                                        <td>
                                                                                            @if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'bmp']))
                                                                                                <img src="{{ asset($file->audit_file_path) }}"
                                                                                                    class="img-thumbnail"
                                                                                                    style="max-width: 100px; max-height: 100px;">
                                                                                            @else
                                                                                                <a href="{{ asset($file->audit_file_path) }}"
                                                                                                    target="_blank">
                                                                                                    📄 {{ __('common.view_doc') }}
                                                                                                </a>
                                                                                            @endif
                                                                                        </td>
                                                                                    </tr>
                                                                                @endforeach
                                                                            @endforeach
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endif
                                                    @if ($PlantApprovalDetails->count() > 0)
                                                        <div class="card p-3">
                                                            <div class="container-bg p-9">
                                                                <b>{{ __('audit.approver_approval_details') }}</b>
                                                            </div>
                                                            <div class="card-body p-0 ">
                                                                @foreach ($PlantApprovalDetails as $Plantdata)
                                                                    <div class="table-responsive table-bordered">
                                                                        <table class="table mt-2"
                                                                            style="width: 100%; margin-bottom: 0;">
                                                                            <tbody>
                                                                                <tr>
                                                                                    <td
                                                                                        style="width: 20%; text-align: left;">
                                                                                        <b>{{ __('common.status') }}</b>
                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 5%; text-align: center;">
                                                                                        :</td>
                                                                                    <td
                                                                                        style="width: 25%; text-align: left;">
                                                                                        @if ($Plantdata->approval_type_id == 3)
                                                                                            <span
                                                                                                class="badge bg-success">{{ __('common.approved') }}</span>
                                                                                        @else
                                                                                            <span
                                                                                                class="badge bg-danger">{{ __('common.rejected') }}</span>
                                                                                        @endif
                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 20%; text-align: left;">
                                                                                        <b>{{ __('common.app_rej_DT') }}</b>
                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 5%; text-align: center;">
                                                                                        :</td>
                                                                                    <td
                                                                                        style="width: 25%; text-align: left;">
                                                                                        {{ Displaydatetimeformat($Plantdata->fk_uh_datetime) ?? '-' }}
                                                                                    </td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td
                                                                                        style="width: 20%; text-align: left;">
                                                                                        <b>{{ __('common.app_rej_by') }}</b>
                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 5%; text-align: center;">
                                                                                        :</td>
                                                                                    <td
                                                                                        style="width: 25%; text-align: left;">
                                                                                        {{ getUsername($Plantdata->fk_uh_login_id) ?? '-' }}
                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 20%; text-align: left;">
                                                                                        <b>{{ __('common.ca_assigned_to') }}</b>
                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 5%; text-align: center;">
                                                                                        :</td>
                                                                                    <td
                                                                                        style="width: 25%; text-align: left;">
                                                                                        {{ getUsername($Plantdata->fk_assigner_role_id) ?? '-' }}
                                                                                    </td>
                                                                                </tr>
                                                                                @if ($Plantdata->approval_type_id == 4)
                                                                                    <tr>
                                                                                        <td
                                                                                            style="width: 20%; text-align: left;">
                                                                                            <b>{{ __('common.rej_for_res') }}</b>
                                                                                        </td>
                                                                                        <td
                                                                                            style="width: 5%; text-align: center;">
                                                                                            :
                                                                                        </td>
                                                                                        <td style="width: 75%; text-align: left;"
                                                                                            colspan="5">
                                                                                            {{ $Plantdata->fk_uh_app_desc }}
                                                                                        </td>
                                                                                    </tr>
                                                                                @endif
                                                                                @if ($Plantdata->approval_type_id == 3)
                                                                                    <tr>
                                                                                        <td
                                                                                            style="width: 20%; text-align: left;">
                                                                                            <b>{{ __('common.app_res') }}</b>
                                                                                        </td>
                                                                                        <td
                                                                                            style="width: 5%; text-align: center;">
                                                                                            :
                                                                                        </td>
                                                                                        <td style="width: 75%; text-align: left;"
                                                                                            colspan="5">
                                                                                            {{ $Plantdata->fk_uh_app_desc }}
                                                                                        </td>
                                                                                    </tr>
                                                                                @endif
                                                                                </td>
                                                                            </tbody>
                                                                        </table>
                                                                    </div>
                                                                @endforeach
                                                            </div>
                                                        </div>
                                                    @endif
                                                    @if (
                                                        ((in_array((int) $user_type, $AuditPermission['view_ad']) ||
                                                            in_array((int) $user_type, $AuditPermission['view_supadmin']) ||
                                                            $AatarCaData->action_by == $user_id) &&
                                                            $AatarCaData->audit_app_status == 1) ||
                                                            $AatarCaData->audit_app_status == 4)
                                                        <div class="card p-3">
                                                            <div class="container-bg p-9">
                                                                <b>{{ __('common.action_taken') }}</b>
                                                            </div>
                                                            <div class="card-body">
                                                                <div class="row">
                                                                    <input type="hidden" id="user_id" name="user_id"
                                                                        value="{{ $user_id }}">
                                                                    <input type="hidden" id="role_id" name="role_id"
                                                                        value="{{ $user->role }}">
                                                                    <input type="hidden" id="ca_id" name="ca_id"
                                                                        value="{{ $AatarCaData->nc_id }}">
                                                                    <input type="hidden" id="main_id" name="main_id"
                                                                        value="{{ $AuditReportData->audit_fk_id }}">
                                                                    <input type="hidden" id="plan_id" name="plan_id"
                                                                        value="{{ $AuditReportData->audit_plan_auto_id }}">
                                                                    <input type="hidden" id="designation_id"
                                                                        name="designation_id"
                                                                        value="{{ $user->designation_id }}">
                                                                    <input type="hidden" name="datetime"
                                                                        value="{{ Displaydatetimeformat(now()) }}" />
                                                                    <div class="col-md-12">
                                                                        <div class="form-group form-input">
                                                                            <label
                                                                                class="form-label require">{{ __('common.description') }}</label>
                                                                            <textarea id="assigner_desc" class="form-control" placeholder="{{ __('common.enter_description') }}" name='assigner_desc'
                                                                                rows="4" cols="4"></textarea>
                                                                            <span
                                                                                class="text-danger other_cert_start_date_error"
                                                                                style="font-size: 12px;"></span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-12 mt-2 float-end">
                                                                        <span
                                                                            class="btn btn-xs btn-success float-end addMorcerti"><i
                                                                                class="fa fa-plus-square"></i> {{ __('common.add_more') }}</span>
                                                                    </div>
                                                                    <div class="col-md-12 competency-details">
                                                                        <div class="row">
                                                                            <div class="col-md-4 mt-2">
                                                                                <label class="mb-2">{{ __('common.image_upload') }}</label>
                                                                                <div class="form-group form-input">
                                                                                    <div class="fileinput fileinput-new"
                                                                                        data-provides="fileinput">
                                                                                        <div class="fileinput-preview img-thumbnail"
                                                                                            data-trigger="fileinput"
                                                                                            style="width: 200px; height: 150px;">
                                                                                            <img
                                                                                                src="{{ asset('assets/images/photo.png') }}" />
                                                                                        </div>
                                                                                        <div style="margin-right: 5px;">
                                                                                            <span class="btn-file"
                                                                                                style="display: inline-block;">
                                                                                                <span
                                                                                                    class="btn btn-sm btn-primary fileinput-new">{{ __('common.upload_attachment') }}</span>
                                                                                                <span
                                                                                                    class="btn btn-sm btn-warning fileinput-exists">{{ __('common.change_img') }}</span>
                                                                                                <input type="file"
                                                                                                    name="useeafterfix[]"
                                                                                                    class="form-control other_competency_certi"
                                                                                                    accept="image/*,application/pdf"><br>
                                                                                        </div>
                                                                                    </div>
                                                                                    <span
                                                                                        class="error fileuploaderror"></span>
                                                                                </div><br>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="submit-button" style="text-align: center;">
                                                            <x-button-submit class="submit"></x-button-submit>
                                                        </div>
                                                    @endif
                                                    @if (
                                                        (in_array((int) $user_id, $approver_ids) ||
                                                            in_array((int) $user_type, $AuditPermission['view_supadmin'])) &&
                                                            $AatarCaData->audit_app_status == 2)
                                                        <div class="card p-3">
                                                            <div class="container-bg p-9">
                                                                <b>{{ __('audit.approver_approval_details') }}</b>
                                                            </div>
                                                            <div class="card-body">
                                                                <div class="row">
                                                                    <div class="col-md-4">
                                                                        <div class="form-group form-input">
                                                                            <label class="form-label">{{ __('common.name') }}</label>
                                                                            <input type="text" readonly name="so_name"
                                                                                id='so_name' class="form-control"
                                                                                value="{{ getUsername($user_id) }}">
                                                                        </div>
                                                                        <input type="hidden" id="user_id"
                                                                            name="user_id" value="{{ $user_id }}">
                                                                        <input type="hidden" id="role_id"
                                                                            name="role_id" value="{{ $user->role }}">
                                                                        <input type="hidden" id="ca_id"
                                                                            name="ca_id"
                                                                            value="{{ $AatarCaData->nc_id }}">
                                                                        <input type="hidden" id="main_id"
                                                                            name="main_id"
                                                                            value="{{ $AuditReportData->audit_fk_id }}">
                                                                        <input type="hidden" id="plan_id"
                                                                            name="plan_id"
                                                                            value="{{ $AuditReportData->audit_plan_auto_id }}">
                                                                        <input type="hidden" id="designation_id"
                                                                            name="designation_id"
                                                                            value="{{ $user->designation_id }}">
                                                                        <input type="hidden" name="datetime"
                                                                            value="{{ Displaydatetimeformat(now()) }}" />
                                                                        <input type="hidden" id="fk_assiner_login_id"
                                                                            name="fk_assiner_login_id"
                                                                            value="{{ $AatarCaData->action_by }}">
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <div class="form-group form-input">
                                                                            <label class="form-label">{{ __('common.designation') }}</label>
                                                                            <input type="text" readonly
                                                                                name="desg_name" id='desg_name'
                                                                                class="form-control"
                                                                                value="{{ getDesignationname($user->designation_id) }}">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <div class="form-group form-input">
                                                                            <label class="form-label">{{ __('common.date_and_time') }}</label>
                                                                            <input type="text" id="planthd_so_datetime"
                                                                                name="planthd_so_datetime"
                                                                                value="{{ Displaydatetimeformat(now()) }}"
                                                                                disabled class="form-control datepicker">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-12 mt-2">
                                                                        <div class="form-group form-input">
                                                                            <label
                                                                                class="form-label require">{{ __('common.reason') }}</label>
                                                                            <textarea id="atar_plant_hd_approve_res" class="form-control" name='atar_plant_hd_approve_res' rows="4"
                                                                                cols="4"></textarea>
                                                                            <span
                                                                                class="text-danger atar_plant_hd_approve_res"
                                                                                style="font-size: 12px;"></span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="form-group m-t-10" style="text-align: center;">
                                                                <div class="col-sm-offset-2 col-sm-12 submit-button">
                                                                    <input type="submit" class="btn btn-success submit-buttons"
                                                                        name="approve" value="Approve" />
                                                                    <input type="submit" class="btn btn-danger submit-buttons"
                                                                        name="reject" value="Reject" />
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endif
                                                    @if (
                                                        (in_array((int) $user_type, $AuditPermission['view_ad']) ||
                                                            in_array((int) $user_type, $AuditPermission['view_supadmin'])) &&
                                                            $AatarCaData->audit_app_status == 5)
                                                        <div class="card p-3">
                                                            <div class="container-bg p-9">
                                                                <b>{{ __('common.action_details') }}</b>
                                                            </div>
                                                            <input type="hidden" id="user_id" name="user_id"
                                                                value="{{ $user_id }}">
                                                            <input type="hidden" id="role_id" name="role_id"
                                                                value="{{ $user->role }}">
                                                            <div class="corract">
                                                                <div class="table-responsive">
                                                                    <table class="table table-bordered table-hover"
                                                                        id="capatab">
                                                                        <thead class="thead-light">
                                                                            <tr>
                                                                                <th style="width:10%;">{{ __('audit.non_conformity') }}</th>
                                                                                <th style="width:20%;">{{ __('common.description') }}</th>
                                                                                <th style="width:15%;">{{ __('common.action_by') }}</th>
                                                                                <th style="width:10%;">{{ __('common.target_date') }}</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody class="capa" id="capabody">
                                                                            <tr data-attr="" id="capa">
                                                                                <td>
                                                                                    <div class="form-group">
                                                                                        <div
                                                                                            class="custom-control custom-radio">
                                                                                            <input type="radio"
                                                                                                class="form-check-input"
                                                                                                id="critical"
                                                                                                name="non_con"
                                                                                                value="0"
                                                                                                {{ $AatarCaData->nc_type == 0 ? 'checked' : '' }}>
                                                                                            <label
                                                                                                class="custom-control-label"
                                                                                                for="critical">{{ __('audit.critical') }}</label>
                                                                                        </div>
                                                                                        <div
                                                                                            class="custom-control custom-radio">
                                                                                            <input type="radio"
                                                                                                class="form-check-input"
                                                                                                id="major"
                                                                                                name="non_con"
                                                                                                value="1"
                                                                                                {{ $AatarCaData->nc_type == 1 ? 'checked' : '' }}>
                                                                                            <label
                                                                                                class="custom-control-label"
                                                                                                for="major">{{ __('audit.major') }}</label>
                                                                                        </div>
                                                                                        <div
                                                                                            class="custom-control custom-radio">
                                                                                            <input type="radio"
                                                                                                class="form-check-input"
                                                                                                id="minor"
                                                                                                name="non_con"
                                                                                                value="2"
                                                                                                {{ $AatarCaData->nc_type == 2 ? 'checked' : '' }}>
                                                                                            <label
                                                                                                class="custom-control-label"
                                                                                                for="mino">{{ __('audit.minor') }}</label>
                                                                                        </div>
                                                                                    </div>
                                                                                </td>
                                                                                <td>
                                                                                    <textarea name="desc" class="form-control descsr" rows="3">{{ $AatarCaData->nc_description }}</textarea>
                                                                                </td>
                                                                                <input type='hidden' name='nc_id'
                                                                                    value="<?php echo $AatarCaData->nc_id; ?>">
                                                                                <td>
                                                                                    <select
                                                                                        class="form-control select2 action_by"
                                                                                        id="action_by" name="action_by">
                                                                                        <option value="">{{ __('common.select') }}
                                                                                        </option>
                                                                                        @foreach ($employee as $emp_name)
                                                                                            <option
                                                                                                value="{{ encryptId($emp_name->user_id) }}"
                                                                                                data-name="{{ $emp_name->emp_name }}"
                                                                                                {{ $emp_name->user_id == $AatarCaData->action_by ? 'selected' : '' }}>
                                                                                                {{ $emp_name->emp_name }}
                                                                                            </option>
                                                                                        @endforeach
                                                                                    </select>
                                                                                </td>
                                                                                <td>
                                                                                    <input type="text"
                                                                                        class="form-control datepicker target_date"
                                                                                        autocomplete="off"
                                                                                        name="target_date"
                                                                                        value="{{ Displaydateformat($AatarCaData->target_date) }}">
                                                                                </td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="submit-button" style="text-align: center;">
                                                            <x-button-submit class="submit"></x-button-submit>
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
            </div>
        </div>
    </div>
@stop
@push('script')
    <script type="text/javascript">
        $(".select2").select2();
        $(".datepicker").datepicker({
            autoclose: true,
            startDate: new Date(),
            format: 'dd-mm-yyyy',
            todayHighlight: true
        }).on('changeDate', function(selected) {
            var minDate = new Date(selected.date.valueOf());
        });
        $(document).on('click', '.addMorcerti', function(e) {
            e.preventDefault();
            let newFields = `
            <div class="col-sm-4 mt-3">
                <span class="float-right removeCertinew "><i class="fa fa-trash text-danger" style="color:red!important;cursor:pointer;"></i></span>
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
        $(function() {
            $.validator.addMethod("dateNotPast", function(value, element) {
                if (value === '') return true;
                var parts = value.split('-');
                if (parts.length !== 3) return false;
                var inputDate = new Date(parts[2], parts[1] - 1, parts[0]);
                var today = new Date();
                today.setHours(0, 0, 0, 0);
                inputDate.setHours(0, 0, 0, 0);
                return inputDate >= today;
            }, "{{ __('common.target_date_past') }}");
            $('#atarview').validate({
                rules: {
                    assigner_desc: {
                        required: true,
                        minlength: 3,
                        maxlength: 255,
                        normalizer: function(value) {
                            return $.trim(value);
                        }
                    },
                    atar_plant_hd_approve_res: {
                        required: true,
                        minlength: 3,
                        maxlength: 255,
                        normalizer: function(value) {
                            return $.trim(value);
                        }
                    },
                    non_con: {
                        required: true
                    },
                    desc: {
                        required: true
                    },
                    action_by: {
                        required: true
                    },
                    target_date: {
                        required: true,
                        dateNotPast: true
                    }
                },
                messages: {
                    assigner_desc: {
                        required: "{{ __('common.des_req') }}",
                        minlength: "{{ __('audit.reason_min_3_characters') }}",
                        maxlength: "{{ __('audit.max_255_characters') }}"
                    },
                    atar_plant_hd_approve_res: {
                        required: "{{ __('common.res_req') }}",
                        minlength: "{{ __('audit.reason_min_3_characters') }}",
                        maxlength: "{{ __('audit.max_255_characters') }}"
                    },
                    non_con: {
                        required: "{{ __('common.select_nc_type') }}"
                    },
                    desc: {
                        required: "{{ __('common.des_req') }}"
                    },
                    action_by: {
                        required: "{{ __('audit.action_by_required') }}"
                    },
                    target_date: {
                        required: "{{ __('common.target_date_required') }}",
                        dateNotPast: "{{ __('common.target_date_past') }}"
                    }
                },
                errorElement: 'span',
                errorPlacement: function(error, element) {
                    error.addClass('invalid-feedback');
                    if (element.is(':radio')) {
                        element.closest('.form-group').append(error);
                    } else if (element.closest('.form-group').length) {
                        element.closest('.form-group').append(error);
                    } else if (element.closest('td').length) {
                        element.closest('td').append(error);
                    } else {
                        element.parent().append(error);
                    }
                },
                highlight: function(element) {
                    $(element).addClass('is-invalid');
                },
                unhighlight: function(element) {
                    $(element).removeClass('is-invalid');
                },
                submitHandler: function(form) {
                    form.submit();
                }
            });
        });
    </script>
@endpush
