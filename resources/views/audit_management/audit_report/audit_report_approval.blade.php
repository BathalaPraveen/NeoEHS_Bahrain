@extends('admin.layouts.layout')
@section('title', __('audit.audit_report_approvals'))
@section('pageurl', admin_url('audit/audit_report/list'))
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
        <div class="container-fluid main-content">
            <!--breadcrumb-->
            <div class="card page-breadcrumb d-none d-sm-flex p-2 mb-3">
                <div class="">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 p-0">
                            <li class="breadcrumb-item">
                                <a href="{{ admin_url('home') }}"><i class="bx bx-home-alt"></i></a>
                            </li>
                            <li class="breadcrumb-item" aria-current="page">{{ __('audit.audit_management') }}</li>
                            <li class="breadcrumb-item" aria-current="page"><a
                                    href="{{ admin_url('audit/audit_report/list') }}" class="">{{ __('audit.audit_report') }}</a></li>
                            <li class="breadcrumb-item active" aria-current="page">{{ __('audit.audit_report_view') }}</li>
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
                                            <h5 class="card-title">{{ __('audit.view_audit_report') }}</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <x-button-back
                                                href="{{ admin_url('audit/audit_report/list') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <hr />


                                @php
                                    $url = '';
                                    if (isset($AuditReportData)) {
                                        if ($AuditReportData->audit_plan_app_status == 1) {
                                            $url = 'audit/add/saveStatus';
                                        } elseif ($AuditReportData->audit_plan_app_status == 3) {
                                            $url = 'audit/add/approve_rechedule';
                                        } elseif ($AuditReportData->audit_plan_app_status == 4) {
                                            $url = 'audit/recheduling_reject';
                                        } elseif (
                                            $AuditReportData->audit_plan_app_status == 8 ||
                                            $AuditReportData->audit_plan_app_status == 12 ||
                                            $AuditReportData->audit_plan_app_status == 10
                                        ) {
                                            $url = 'audit/add/saveDeptHeadDetails';
                                        } elseif ($AuditReportData->audit_plan_app_status == 9) {
                                            $url = 'audit/add/saveFinalApproveDetails';
                                        }
                                    }
                                    $AuditPermission = AUDITPERM;
                                @endphp
                                <form method="POST" id="audit_report" action="{{ admin_url($url) }}"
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
                                                                                <b>{{ __('common.reporter_name') }}</b></td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                {{ getUsername($AuditPlanData->audit_reporter_id ?? '') }}
                                                                            </td>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>{{ __('common.reporter_dis') }}</b></td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                {{ getDesignationname($AuditPlanData->audit_reporter_desg_id ?? '') }}
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>{{ __('common.reported_date_time') }}</b></td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;"
                                                                                colspan="4">
                                                                                {{ Displaydatetimeformat($AuditPlanData->audit_report_datetime ?? '') }}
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
                                                                                {{ getCompanyname(isset($AuditPlanData->audit_com_id) ? $AuditPlanData->audit_com_id : '-') }}
                                                                            </td>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>{{ __('common.loc_name') }}</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                {{ getLocationname(isset($AuditPlanData->audit_spec_loc_id) ? $AuditPlanData->audit_spec_loc_id : '-') }}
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
                                                                                {{ getUnitname(isset($AuditPlanData->audit_loc_id) ? $AuditPlanData->audit_loc_id : '-') }}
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
                                                                                {{ $AuditPlanData->audit_id ? $AuditPlanData->audit_id : '-' }}
                                                                            </td>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>{{ __('audit.audit_type') }}</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                {{ getAuditTypename(isset($AuditPlanData->audit_type) ? $AuditPlanData->audit_type : '-') }}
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
                                                                                {{ $AuditPlanData->standards ? $AuditPlanData->standards : '-' }}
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

                                                                                {!! $AuditPlanData->scope !!}
                                                                            </td>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>{{ __('audit.criteria') }}</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;"
                                                                                colspan="4">

                                                                                {!! $AuditPlanData->criteria !!}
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
                                                                                {!! $AuditPlanData->objective !!}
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
                                                                                <b>{{ __('common.dept_name') }}</b>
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
                                                                                <b>{{ __('common.date_time') }}</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                {{ Displaytimeformat($AuditReportData->time) ?? '-' }}
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>{{ __('audit.auditor') }}</b></td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                {{ implode(', ', array_map(fn($id) => getUsername($id), explode(',', $AuditReportData->auditor))) }}
                                                                            </td>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>{{ __('audit.lead_auditor_label') }}</b></td>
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
                                                                                <b>{{ __('common.remarks') }}</b>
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
                                                    @if ($AuditReportData->audit_plan_app_status >= 7)
                                                        <div class="card p-2">
                                                            <div class="container-bg p-9">
                                                                <b>{{ __('audit.audit_report_form') }}</b>
                                                            </div>
                                                            @if ($audit_ca->count() > 0 && $AuditReportData->req_ca == 1)
                                                                <div class="card p-2">
                                                                    <div class="card-header m-0 "
                                                                        style="background: #203669 !important;padding:10px;color:#ffffff;">
                                                                        <b>{{ __('audit.required_corrective_action') }}</b>
                                                                    </div>
                                                                    <div class="table-responsive table-bordered">
                                                                        <table class="table mt-2" style="width: 100%;">
                                                                            <thead>
                                                                                <tr>
                                                                                    <th
                                                                                        style="text-align: center;border:solid 1px #ccc">
                                                                                        {{ __('common.sno') }}</th>
                                                                                    <th
                                                                                        style="text-align: center;border:solid 1px #ccc">
                                                                                        {{ __('audit.non_conformity') }}</th>
                                                                                    <th
                                                                                        style="text-align: center;border:solid 1px #ccc">
                                                                                        {{ __('common.description') }}</th>
                                                                                    <th
                                                                                        style="text-align: center;border:solid 1px #ccc">
                                                                                        {{ __('audit.image') }}</th>
                                                                                    <th
                                                                                        style="text-align: center;border:solid 1px #ccc">
                                                                                        {{ __('audit.send_atar') }}</th>
                                                                                    <th
                                                                                        style="text-align: center;border:solid 1px #ccc">
                                                                                        {{ __('common.action_by') }}</th>
                                                                                    <th
                                                                                        style="text-align: center;border:solid 1px #ccc">
                                                                                        {{ __('common.target_date') }}</th>
                                                                                </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                                @foreach ($audit_ca as $index => $capa)
                                                                                    @php
                                                                                        $row = $index + 1;
                                                                                        $nc_types = [
                                                                                            'Critical',
                                                                                            'Major',
                                                                                            'Minor',
                                                                                        ];
                                                                                    @endphp
                                                                                    <tr>
                                                                                        <td class="text-center">
                                                                                            {{ $row }}</td>
                                                                                        <td>{{ $nc_types[$capa->nc_type] ?? '-' }}
                                                                                        </td>
                                                                                        <td>{{ $capa->nc_description ?? '-' }}
                                                                                        </td>
                                                                                        <td class="text-center">
                                                                                            @if ($capa->nc_image)
                                                                                                <img src="{{ asset($capa->nc_image) }}"
                                                                                                    alt="{{ __('audit.image') }}"
                                                                                                    class="img-thumbnail"
                                                                                                    style="max-width: 100px;">
                                                                                            @else
                                                                                                -
                                                                                            @endif
                                                                                        </td>
                                                                                        <td class="text-center">
                                                                                            {{ $capa->send_atar == 1 ? __('common.yes') : __('common.no') }}
                                                                                        </td>
                                                                                        <td>
                                                                                            {{ getUsername($capa->action_by) ?? '-' }}
                                                                                        </td>
                                                                                        <td>{{ Displaydateformat($capa->target_date) ?? '-' }}
                                                                                        </td>
                                                                                    </tr>
                                                                                @endforeach
                                                                            </tbody>
                                                                        </table>
                                                                    </div>
                                                                </div>
                                                            @endif
                                                            @if ($audit_other_recom_rep->count() > 0)
                                                                <div class="card p-2">
                                                                    <div class="container-bg p-9">
                                                                        <b>{{ __('audit.recommendation_for_continual_improvement') }}</b>
                                                                    </div>
                                                                    <div class="table-responsive table-bordered">
                                                                        <table class="table mt-2" style="width: 100%;">
                                                                            <thead class="thead-light">
                                                                                <tr>
                                                                                    <th style="text-align: center;border:solid 1px #ccc"
                                                                                        style="width:5%;">{{ __('common.sno') }}</th>
                                                                                    <th style="text-align: center;border:solid 1px #ccc"
                                                                                        style="width:60%;">{{ __('common.description') }}</th>
                                                                                    <th style="text-align: center;border:solid 1px #ccc"
                                                                                        style="width:20%;">{{ __('common.action_by') }}</th>
                                                                                </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                                @foreach ($audit_other_recom_rep as $index => $item)
                                                                                    @php
                                                                                        $row = $index + 1;
                                                                                    @endphp
                                                                                    <tr>
                                                                                        <td class="text-center">
                                                                                            {{ $row }}</td>
                                                                                        <td class="text-start">
                                                                                            {{ $item->nc_details_desc ?? '-' }}
                                                                                        </td>
                                                                                        <td>
                                                                                            {{ getUsername($item->action_by) ?? '-' }}
                                                                                        </td>
                                                                                    </tr>
                                                                                @endforeach
                                                                            </tbody>
                                                                        </table>
                                                                    </div>
                                                                </div>
                                                            @endif
                                                            @if ($audit_other_folow_rep->count() > 0)
                                                                <div class="card p-2">
                                                                    <div class="container-bg p-9">
                                                                        <b>{{ __('audit.follow_up_action') }}</b>
                                                                    </div>
                                                                    <div class="table-responsive table-bordered">
                                                                        <table class="table mt-2" style="width: 100%;">
                                                                            <thead class="thead-light">
                                                                                <tr>
                                                                                    <th style="text-align: center;border:solid 1px #ccc"
                                                                                        style="width:5%;">{{ __('common.sno') }}</th>
                                                                                    <th style="text-align: center;border:solid 1px #ccc"
                                                                                        style="width:60%;">{{ __('common.description') }}</th>
                                                                                    <th style="text-align: center;border:solid 1px #ccc"
                                                                                        style="width:20%;">{{ __('common.action_by') }}</th>
                                                                                </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                                @foreach ($audit_other_folow_rep as $index => $item)
                                                                                    @php
                                                                                        $row = $index + 1;
                                                                                    @endphp
                                                                                    <tr>
                                                                                        <td class="text-center">
                                                                                            {{ $row }}</td>
                                                                                        <td class="text-start">
                                                                                            {{ $item->nc_details_desc ?? '-' }}
                                                                                        </td>
                                                                                        <td>
                                                                                            {{ getUsername($item->action_by) ?? '-' }}
                                                                                        </td>
                                                                                    </tr>
                                                                                @endforeach
                                                                            </tbody>
                                                                        </table>
                                                                    </div>
                                                                </div>
                                                            @endif
                                                            @if (!empty($AuditReportData->nc_overall_cmd))
                                                                <div class="card p-2">
                                                                    <div class="container-bg p-9">
                                                                        <b>{{ __('audit.overall_remark') }}</b>
                                                                    </div>
                                                                    <div class="table-responsive table-bordered">
                                                                        <table class="table mt-2" style="width: 100%;">
                                                                            <thead class="thead-light">
                                                                                <tr>
                                                                                    <th style="text-align: center;border:solid 1px #ccc"
                                                                                        style="width:10%">{{ __('common.sno') }}</th>
                                                                                    <th style="text-align: center;border:solid 1px #ccc"
                                                                                        style="width:60%">{{ __('common.description') }}</th>
                                                                                    <th style="text-align: center;border:solid 1px #ccc"
                                                                                        style="width:30%">{{ __('common.attachments') }}</th>
                                                                                </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                                <tr>
                                                                                    <td
                                                                                        style="text-align: center;border:solid 1px #ccc">
                                                                                        1</td>
                                                                                    <td class="text-start align-middle">
                                                                                        {{ $AuditReportData->nc_overall_cmd ?? '-' }}
                                                                                    </td>
                                                                                    <td>
                                                                                        <div class="row mt-2">
                                                                                            @if (!empty($AuditReportData->nc_overall_image_upload))
                                                                                                @php
                                                                                                    $imgpathex = explode(
                                                                                                        ',',
                                                                                                        $AuditReportData->nc_overall_image_upload,
                                                                                                    );
                                                                                                @endphp
                                                                                                @foreach ($imgpathex as $imgpath)
                                                                                                    @php
                                                                                                        $multiExt = pathinfo(
                                                                                                            $imgpath,
                                                                                                            PATHINFO_EXTENSION,
                                                                                                        );
                                                                                                    @endphp
                                                                                                    <div
                                                                                                        class="col-md-6 mb-2">
                                                                                                        @if (in_array(strtolower($multiExt), ['jpg', 'jpeg', 'png']))
                                                                                                            <img src="{{ asset($imgpath) }}"
                                                                                                                class="img-thumbnail"
                                                                                                                style="width: 100%; height: 100px; object-fit: cover;">
                                                                                                        @else
                                                                                                            <div
                                                                                                                class="border p-2 text-center">
                                                                                                                <i
                                                                                                                    class="fa fa-file fa-2x text-muted"></i>
                                                                                                                <div>
                                                                                                                   {{ strtoupper($multiExt) }} {{ __('common.file') }}
                                                                                                                </div>
                                                                                                                <a href="{{ asset($imgpath) }}"
                                                                                                                    target="_blank"
                                                                                                                    class="d-block mt-1 small">{{ __('common.download') }}</a>
                                                                                                            </div>
                                                                                                        @endif
                                                                                                    </div>
                                                                                                @endforeach
                                                                                            @else
                                                                                                <div
                                                                                                    class="col-12 text-muted">
                                                                                                    {{ __('common.no_att') }}
                                                                                                </div>
                                                                                            @endif
                                                                                        </div>
                                                                                    </td>
                                                                                </tr>
                                                                            </tbody>
                                                                        </table>
                                                                    </div>
                                                                </div>
                                                            @endif
                                                        </div>
                                                    @endif

                                                    {{-- @dd($DeptapprovalDetails); --}}
                                                    @if (!empty($DeptapprovalDetails) && count($DeptapprovalDetails) > 0)
                                                        <div class="card p-3">
                                                            <div class="container-bg p-9">
                                                                <b>{{ __('audit.verifier_approve_details') }}</b>
                                                            </div>
                                                            <div class="card-body p-0 ">
                                                                @foreach ($DeptapprovalDetails as $Deptdata)
                                                                    <div class="table-responsive table-bordered">
                                                                        <table class="table  mt-2"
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
                                                                                        @if ($Deptdata->approval_type_id == 1)
                                                                                            <span
                                                                                                class="badge bg-success">{{ __('common.approved') }}</span>
                                                                                        @else
                                                                                            <span
                                                                                                class="badge bg-danger">{{ __('common.rejected') }}</span>
                                                                                        @endif
                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 20%; text-align: left;">
                                                                                        <b>{{ __('audit.app_rej_dat_tim') }}</b>
                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 5%; text-align: center;">
                                                                                        :</td>
                                                                                    <td
                                                                                        style="width: 25%; text-align: left;">
                                                                                        {{ Displaydatetimeformat($Deptdata->approver_report_dt) ?? '-' }}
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
                                                                                        {{ getUsername($Deptdata->approver_login_id) ?? '-' }}
                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 20%; text-align: left;">
                                                                                        <b>{{ __('audit.audit_report_completed_by') }}</b>
                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 5%; text-align: center;">
                                                                                        :</td>
                                                                                    <td
                                                                                        style="width: 25%; text-align: left;">
                                                                                        {{ getUsername($Deptdata->fk_assigner_login_id) ?? '-' }}
                                                                                    </td>
                                                                                </tr>
                                                                                @if ($Deptdata->approval_type_id == 2)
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
                                                                                            {{ $Deptdata->fk_approver_rej_desc }}
                                                                                        </td>
                                                                                    </tr>
                                                                                @endif

                                                                                @if ($Deptdata->approval_type_id == 1)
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
                                                                                            {{ $Deptdata->fk_approver_app_desc }}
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

                                                    @if (!empty($PlantapprovalDetails) && count($PlantapprovalDetails) > 0)

                                                        <div class="card p-3">
                                                            <div class="container-bg p-9">
                                                                <b>{{ __('audit.approver_approval_details') }}</b>
                                                            </div>
                                                            <div class="card-body p-0 ">
                                                                @foreach ($PlantapprovalDetails as $Plantdata)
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
                                                                                                class="badge bg-success">{{ __('common.approve') }}d</span>
                                                                                        @else
                                                                                            <span
                                                                                                class="badge bg-danger">{{ __('common.rejected') }}</span>
                                                                                        @endif
                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 20%; text-align: left;">
                                                                                        <b>{{ __('audit.app_rej_dat_tim') }}</b>
                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 5%; text-align: center;">
                                                                                        :</td>
                                                                                    <td
                                                                                        style="width: 25%; text-align: left;">
                                                                                        {{ Displaydatetimeformat($Plantdata->approver_report_dt) ?? '-' }}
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
                                                                                        {{ getUsername($Plantdata->approver_login_id) ?? '-' }}
                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 20%; text-align: left;">
                                                                                        <b>{{ __('audit.audit_report_completed_by') }}</b>
                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 5%; text-align: center;">
                                                                                        :</td>
                                                                                    <td
                                                                                        style="width: 25%; text-align: left;">
                                                                                        {{ getUsername($Plantdata->fk_assigner_login_id) ?? '-' }}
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
                                                                                            {{ $Plantdata->fk_approver_rej_desc }}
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
                                                                                            {{ $Plantdata->fk_approver_app_desc }}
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
                                                        (in_array((int) $user_id, $Department_head_ids) ||
                                                            in_array((int) $user_type, $AuditPermission['view_supadmin'])) &&
                                                            $AuditReportData->audit_plan_app_status == 1)
                                                        <div class="card p-3">
                                                            <div class="container-bg p-9">
                                                                <b>{{ __('audit.audit_plan_approve_details') }}</b>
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
                                                                        <input type="hidden" id="audit_plan_auto_id"
                                                                            name="audit_plan_auto_id"
                                                                            value="{{ $AuditReportData->audit_plan_auto_id }}">
                                                                        <input type="hidden" id="audit_fk_id"
                                                                            name="audit_fk_id"value="{{ $AuditReportData->audit_fk_id }}">
                                                                        <input type="hidden" id="role_id"
                                                                            name="role_id"value="{{ $user->role }}">
                                                                        <input type="hidden" id="reporter_id"
                                                                            name="reporter_id"value="{{ $AuditPlanData->audit_reporter_id }}">
                                                                        <input type="hidden" id="audit_reporter_type_id"
                                                                            name="audit_reporter_type_id"
                                                                            value="{{ isset($AuditPlanData) ? $AuditPlanData->audit_reporter_type_id : '' }}">

                                                                        <input type="hidden" id="audit_com_id"
                                                                            name="audit_com_id"value="{{ $AuditPlanData->audit_com_id }}">
                                                                        <input type="hidden" id="audit_spec_loc_id"
                                                                            name="audit_spec_loc_id"value="{{ $AuditPlanData->audit_spec_loc_id }}">
                                                                        <input type="hidden" id="audit_loc_id"
                                                                            name="audit_loc_id"value="{{ $AuditPlanData->audit_loc_id }}">
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <div class="form-group form-input">
                                                                            <label class="form-label">{{ __('common.des_name') }}</label>
                                                                            <input type="text" readonly
                                                                                name="desg_name" id='desg_name'
                                                                                class="form-control"
                                                                                value="{{ getDesignationname($user->designation_id) }}">
                                                                        </div>
                                                                    </div>
                                                                    <input type="hidden" id="designation_id"
                                                                        name="designation_id"
                                                                        value="{{ $user->designation_id }}">
                                                                    <div class="col-md-4">
                                                                        <div class="form-group form-input">
                                                                            <label class="form-label">{{ __('common.date_and_time') }}</label>
                                                                            <input type="text" id="fk_obs_so_datetime"
                                                                                name="fk_obs_so_datetime"
                                                                                value="{{ Displaydatetimeformat(now()) }}"
                                                                                disabled class="form-control datepicker">
                                                                            <input type="hidden" name="datetime"
                                                                                value="{{ Displaydatetimeformat(now()) }}" />
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-12 mt-2">
                                                                        <div class="form-group form-input">
                                                                            <label
                                                                                class="form-label require">{{ __('common.reason') }}</label>
                                                                            <textarea id="audit_plan_approve_res" class="form-control" name='audit_plan_approve_res' rows="4"
                                                                                cols="4"></textarea>
                                                                            <span
                                                                                class="text-danger audit_plan_approve_res"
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
                                                    @if (!empty($AuditorApprovalDetails) && count($AuditorApprovalDetails) > 0)
                                                        <div class="card p-3">
                                                            <div class="container-bg p-9">
                                                                <b>{{ __('audit.auditor_approved_details') }}</b>
                                                            </div>
                                                            <div class="card-body p-0">
                                                                @foreach ($AuditorApprovalDetails as $approvdata)
                                                                    <div class="table-responsive table-bordered">
                                                                        <table class="table table-bordered"
                                                                            style="width: 100%; margin-bottom: 0;">
                                                                            <tbody>
                                                                                <tr>
                                                                                    <td
                                                                                        style="width: 20%; text-align: left;">
                                                                                        <b>{{ __('common.approved_by') }}</b></td>
                                                                                    <td
                                                                                        style="width: 5%; text-align: center;">
                                                                                        :</td>
                                                                                    <td
                                                                                        style="width: 25%; text-align: left;">
                                                                                        {{ getUsername($approvdata->fk_uh_login_id) }}
                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 20%; text-align: left;">
                                                                                        <b>{{ __('audit.approved_date') }}</b></td>
                                                                                    <td
                                                                                        style="width: 5%; text-align: center;">
                                                                                        :</td>
                                                                                    <td
                                                                                        style="width: 25%; text-align: left;">
                                                                                        {{ Displaydatetimeformat($approvdata->fk_uh_datetime) }}
                                                                                    </td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td
                                                                                        style="width: 20%; text-align: left;">
                                                                                        <b>{{ __('audit.reason_for_approval') }}</b></td>
                                                                                    <td
                                                                                        style="width: 5%; text-align: center;">
                                                                                        :</td>
                                                                                    <td style="width: 25%; text-align: left;"
                                                                                        colspan="4">
                                                                                        {{ $approvdata->fk_uh_app_desc }}
                                                                                    </td>
                                                                                </tr>
                                                                            </tbody>
                                                                        </table>
                                                                    </div>
                                                                @endforeach
                                                            </div>
                                                        </div>
                                                    @endif
                                                    @if ( ($user_id == $lead_auditee || $user_id == $lead_auditor || in_array((int) $user_type, $AuditPermission['view_supadmin'])) && $AuditReportData->audit_plan_app_status == 3)
                                                        <div class="card p-3">
                                                            <div class="container-bg p-9">
                                                                <b>{{ __('audit.auditor_approval_reschedule_request') }}</b>
                                                            </div>
                                                            <div class="card-body">
                                                                <div class="row">
                                                                    <div class="col-md-4">
                                                                        <div class="form-group form-input">
                                                                            <label class="form-label">{{ __('common.name') }}</label>
                                                                            <input type="text" readonly
                                                                                name="user_name" id='user_name'
                                                                                class="form-control"
                                                                                value="{{ getUsername($user_id) }}">
                                                                        </div>
                                                                        <input type="hidden" id="user_id"
                                                                            name="user_id" value="{{ $user_id }}">
                                                                        <input type="hidden" id="audit_plan_auto_id"
                                                                            name="audit_plan_auto_id"
                                                                            value="{{ $AuditReportData->audit_plan_auto_id }}">
                                                                        <input type="hidden" id="audit_fk_id"
                                                                            name="audit_fk_id"
                                                                            value="{{ $AuditReportData->audit_fk_id }}">
                                                                        <input type="hidden" id="role_id"
                                                                            name="role_id" value="{{ $user->role }}">
                                                                        <input type="hidden" id="audit_plan_id"
                                                                            name="audit_plan_id"
                                                                            value="{{ $AuditReportData->audit_plan_id }}">
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <div class="form-group form-input">
                                                                            <label class="form-label">{{ __('common.des_name') }}</label>
                                                                            <input type="text" readonly
                                                                                name="sche_desg_name" id='sche_desg_name'
                                                                                class="form-control"
                                                                                value="{{ getDesignationname($user->designation_id) }}">
                                                                        </div>
                                                                    </div>
                                                                    <input type="hidden" id="designation_id"
                                                                        name="designation_id"
                                                                        value="{{ $user->designation_id }}">
                                                                    <div class="col-md-4">
                                                                        <div class="form-group form-input">
                                                                            <label class="form-label">{{ __('common.date_and_time') }}</label>
                                                                            <input type="text" id="fk_sche_datetime"
                                                                                name="fk_sche_datetime"
                                                                                value="{{ Displaydatetimeformat(now()) }}"
                                                                                disabled class="form-control datepicker">
                                                                            <input type="hidden" name="datetime"
                                                                                value="{{ Displaydatetimeformat(now()) }}" />
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-12 mt-2">
                                                                        <div class="form-group form-input">
                                                                            <label
                                                                                class="form-label require">{{ __('common.reason') }}</label>
                                                                            <textarea id="audit_sched_approve_res" class="form-control" name='audit_sched_approve_res' rows="4"
                                                                                cols="4"></textarea>
                                                                            <span
                                                                                class="text-danger audit_sched_approve_res"
                                                                                style="font-size: 12px;"></span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="form-group m-t-10" style="text-align: center;">
                                                                <div class="col-sm-offset-2 col-sm-12 submit-button">
                                                                    <input type="submit" class="btn btn-success submit-buttons"
                                                                        name="audit[approve]" value="Approve" />
                                                                    <input type="submit" class="btn btn-primary submit-buttons"
                                                                        name="audit[reschedule]"
                                                                        value="Request Reschedule" />
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endif

                                                    @if ((in_array((string) $user_type, $AuditPermission['view_supadmin']) || in_array((string) $user_type, $AuditPermission['view_ad']) || $user_id == $AuditReportData->created_by) && $AuditReportData->audit_plan_app_status == 4)
                                                        {{-- @if ($AuditReportData->audit_plan_app_status == 4) --}}
                                                        <div class="card p-3">
                                                            <div class="container-bg p-9">
                                                                <b>{{ __('audit.audit_plan_rescheduling') }}</b>
                                                            </div>
                                                            <div class="card-body">
                                                                <div class="row">
                                                                    <div class="col-md-4">
                                                                        <div class="form-group form-input">
                                                                            <label class="form-label">{{ __('common.name') }}</label>
                                                                            <input type="text" readonly
                                                                                name="user_name" id='user_name'
                                                                                class="form-control"
                                                                                value="{{ getUsername($user_id) }}">
                                                                        </div>
                                                                        <input type="hidden" id="user_id"
                                                                            name="user_id" value="{{ $user_id }}">
                                                                        <input type="hidden" id="audit_plan_auto_id"
                                                                            name="audit_plan_auto_id"
                                                                            value="{{ $AuditReportData->audit_plan_auto_id }}">
                                                                        <input type="hidden" id="audit_fk_id"
                                                                            name="audit_fk_id"
                                                                            value="{{ $AuditReportData->audit_fk_id }}">
                                                                        <input type="hidden" id="role_id"
                                                                            name="role_id" value="{{ $user->role }}">
                                                                        <input type="hidden" id="audit_plan_id"
                                                                            name="audit_plan_id"
                                                                            value="{{ $AuditReportData->audit_plan_id }}">
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <div class="form-group form-input">
                                                                            <label class="form-label">{{ __('common.des_name') }}</label>
                                                                            <input type="text" readonly
                                                                                name="sche_desg_name" id='sche_desg_name'
                                                                                class="form-control"
                                                                                value="{{ getDesignationname($user->designation_id) }}">
                                                                        </div>
                                                                    </div>
                                                                    <input type="hidden" id="designation_id"
                                                                        name="designation_id"
                                                                        value="{{ $user->designation_id }}">
                                                                    <div class="col-md-4">
                                                                        <div class="form-group form-input">
                                                                            <label class="form-label">{{ __('common.date_and_time') }}</label>
                                                                            <input type="text" id="sche_datetime"
                                                                                name="sche_datetime"
                                                                                value="{{ Displaydatetimeformat(now()) }}"
                                                                                disabled class="form-control datepicker">
                                                                            <input type="hidden" name="datetime"
                                                                                value="{{ Displaydatetimeformat(now()) }}" />
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <div class="form-group form-input">
                                                                            <label
                                                                                class="form-label require">{{ __('common.start_date') }}</label>
                                                                            <input type="date" name="start_date"
                                                                                class="form-control"
                                                                                value="{{ $AuditReportData->start_date }}">
                                                                        </div>
                                                                        <input type="hidden" id="pre_start_date"
                                                                            name="pre_start_date"
                                                                            value="{{ $AuditReportData->start_date }}">
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <div class="form-group form-input">
                                                                            <label
                                                                                class="form-label require">{{ __('common.end_date') }}</label>
                                                                            <input type="date" name="end_date"
                                                                                class="form-control end_date"
                                                                                value="{{ $AuditReportData->end_date }}">
                                                                            <span class="text-danger cert_end_date_error"
                                                                                style="font-size: 12px;"></span>
                                                                        </div>
                                                                        <input type="hidden" id="pre_end_date"
                                                                            name="pre_end_date"
                                                                            value="{{ $AuditReportData->start_date }}">
                                                                    </div>
                                                                    <div class="col-md-12 mt-2">
                                                                        <div class="form-group form-input">
                                                                            <label
                                                                                class="form-label require">{{ __('common.reason') }}</label>
                                                                            <textarea id="sched_approve_res" class="form-control" name='sched_approve_res' rows="4" cols="4"></textarea>
                                                                            <span class="text-danger sched_approve_res"
                                                                                style="font-size: 12px;"></span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="form-group m-t-10" style="text-align: center;">
                                                                <div class="col-sm-offset-2 col-sm-12 submit-button ">
                                                                    <input type="submit" class="btn btn-success submit-buttons"
                                                                        name="audit[reschedule]" value="Reschedule" />
                                                                    <input type="submit" class="btn btn-danger submit-buttons"
                                                                        name="audit[reject]" value="Reject" />
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endif
                                                   @if (
                                                            (
                                                                in_array((int) $user_id, $verifier_ids) ||
                                                                in_array((int) $user_type, $AuditPermission['view_supadmin'])
                                                            ) &&
                                                            in_array($AuditReportData->audit_plan_app_status, [8, 12])
                                                        )
                                                        <div class="card p-3">
                                                            <div class="container-bg p-9">
                                                                <b>{{ __('audit.verifier_approve_details') }}</b>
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
                                                                        <input type="hidden" id="audit_plan_auto_id"
                                                                            name="audit_plan_auto_id"
                                                                            value="{{ $AuditReportData->audit_plan_auto_id }}">
                                                                        <input type="hidden" id="audit_fk_id"
                                                                            name="audit_fk_id"
                                                                            value="{{ $AuditReportData->audit_fk_id }}">
                                                                        <input type="hidden" id="role_id"
                                                                            name="role_id" value="{{ $user->role }}">

                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <div class="form-group form-input">
                                                                            <label class="form-label">{{ __('common.des_name') }}</label>
                                                                            <input type="text" readonly
                                                                                name="desg_name" id='desg_name'
                                                                                class="form-control"
                                                                                value="{{ getDesignationname($user->designation_id) }}">
                                                                        </div>
                                                                    </div>
                                                                    <input type="hidden" id="designation_id"
                                                                        name="designation_id"
                                                                        value="{{ $user->designation_id }}">
                                                                    <div class="col-md-4">
                                                                        <div class="form-group form-input">
                                                                            <label class="form-label">{{ __('common.date_and_time') }}</label>
                                                                            <input type="text" id="hod_so_datetime"
                                                                                name="hod_so_datetime"
                                                                                value="{{ Displaydatetimeformat(now()) }}"
                                                                                disabled class="form-control datepicker">
                                                                            <input type="hidden" name="datetime"
                                                                                value="{{ Displaydatetimeformat(now()) }}" />
                                                                        </div>
                                                                    </div>
                                                                    @php
                                                                        $firstCa = optional($CaDetails?->first());
                                                                    @endphp

                                                                    @if ($firstCa->target_date)
                                                                        <input type="hidden" id="assi_target_date"
                                                                            name="assi_target_date"
                                                                            value="{{ Displaydatetimeformat($firstCa->target_date) }}">
                                                                        <input type="hidden" id="assi_role_id"
                                                                            name="assi_role_id"
                                                                            value="{{ $firstCa->nc_created_role_by }}">
                                                                        <input type="hidden" id="assi_login_id"
                                                                            name="assi_login_id"
                                                                            value="{{ $firstCa->created_by }}">
                                                                    @endif
                                                                    <div class="col-md-12 mt-2">
                                                                        <div class="form-group form-input">
                                                                            <label
                                                                                class="form-label require">{{ __('common.reason') }}</label>
                                                                            <textarea id="audit_hod_approve_res" class="form-control" name='audit_hod_approve_res' rows="4"
                                                                                cols="4"></textarea>
                                                                            <span class="text-danger audit_hod_approve_res"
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
                                                    @if ((in_array((int) $user_id, $approver_ids) || in_array((int) $user_type, $AuditPermission['view_ad']) || in_array((int) $user_type, $AuditPermission['view_supadmin'])) && $AuditReportData->audit_plan_app_status == 9)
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
                                                                        <input type="hidden" id="audit_plan_auto_id"
                                                                            name="audit_plan_auto_id"
                                                                            value="{{ $AuditReportData->audit_plan_auto_id }}">
                                                                        <input type="hidden" id="audit_fk_id"
                                                                            name="audit_fk_id"
                                                                            value="{{ $AuditReportData->audit_fk_id }}">
                                                                        <input type="hidden" id="role_id"
                                                                            name="role_id" value="{{ $user->role }}">

                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <div class="form-group form-input">
                                                                            <label class="form-label">{{ __('common.des_name') }}</label>
                                                                            <input type="text" readonly
                                                                                name="desg_name" id='desg_name'
                                                                                class="form-control"
                                                                                value="{{ getDesignationname($user->designation_id) }}">
                                                                        </div>
                                                                    </div>
                                                                    <input type="hidden" id="designation_id"
                                                                        name="designation_id"
                                                                        value="{{ $user->designation_id }}">
                                                                    <div class="col-md-4">
                                                                        <div class="form-group form-input">
                                                                            <label class="form-label">{{ __('common.date_and_time') }}</label>
                                                                            <input type="text" id="hod_so_datetime"
                                                                                name="hod_so_datetime"
                                                                                value="{{ Displaydatetimeformat(now()) }}"
                                                                                disabled class="form-control datepicker">
                                                                            <input type="hidden" name="datetime"
                                                                                value="{{ Displaydatetimeformat(now()) }}" />
                                                                        </div>
                                                                    </div>

                                                                    @php
                                                                        $firstCa = optional($CaDetails?->first());
                                                                    @endphp
                                                                    @if ($firstCa->target_date)
                                                                        <input type="hidden" id="assi_target_date"
                                                                            name="assi_target_date"
                                                                            value="{{ Displaydatetimeformat($firstCa->first()->target_date) }}">
                                                                        <input type="hidden" id="assi_role_id"
                                                                            name="assi_role_id"
                                                                            value="{{ $firstCa->first()->nc_created_role_by }}">
                                                                        <input type="hidden" id="assi_login_id"
                                                                            name="assi_login_id"
                                                                            value="{{ $firstCa->first()->created_by }}">
                                                                    @endif
                                                                    <div class="col-md-12 mt-2">
                                                                        <div class="form-group form-input">
                                                                            <label
                                                                                class="form-label require">{{ __('common.reason') }}</label>
                                                                            <textarea id="audit_plant_hd_approve_res" class="form-control" name='audit_plant_hd_approve_res' rows="4"
                                                                                cols="4"></textarea>
                                                                            <span
                                                                                class="text-danger audit_plant_hd_approve_res"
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
        $(function() {
            $('#audit_report').validate({
                rules: {
                    audit_hod_approve_res: {
                        required: true,
                        minlength: 3,
                        maxlength: 255,
                        normalizer: function(value) {
                            return $.trim(value);
                        }
                    },
                    audit_plant_hd_approve_res: {
                        required: true,
                        minlength: 3,
                        maxlength: 255,
                        normalizer: function(value) {
                            return $.trim(value);
                        }
                    },
                    audit_plan_approve_res: {
                        required: true,
                        minlength: 3,
                        maxlength: 255,
                        normalizer: function(value) {
                            return $.trim(value);
                        }
                    },
                    audit_sched_approve_res: {
                        required: true,
                        minlength: 3,
                        maxlength: 255,
                        normalizer: function(value) {
                            return $.trim(value);
                        }
                    },
                    sched_approve_res: {
                        required: true,
                        minlength: 3,
                        maxlength: 255,
                        normalizer: function(value) {
                            return $.trim(value);
                        }
                    },
                },
                messages: {
                    audit_hod_approve_res: {
                        required: "{{ __('common.reason_required') }}",
                        minlength: "{{ __('common.reason_min_3_characters') }}",
                        maxlength: "{{ __('audit.max_255_characters') }}"
                    },
                    audit_plant_hd_approve_res: {
                        required: "{{ __('common.reason_required') }}",
                        minlength: "{{ __('common.reason_min_3_characters') }}",
                        maxlength: "{{ __('audit.max_255_characters') }}"
                    },
                    audit_plan_approve_res: {
                        required: "{{ __('common.reason_required') }}",
                         minlength: "{{ __('common.reason_min_3_characters') }}",
                        maxlength: "{{ __('audit.max_255_characters') }}"
                    },
                    audit_sched_approve_res: {
                        required: "{{ __('common.reason_required') }}",
                        minlength: "{{ __('common.reason_min_3_characters') }}",
                        maxlength: "{{ __('audit.max_255_characters') }}"
                    },
                    sched_approve_res: {
                        required: "{{ __('common.reason_required') }}",
                        minlength: "{{ __('common.reason_min_3_characters') }}",
                        maxlength: "{{ __('audit.max_255_characters') }}"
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
                    form.submit();
                },
                invalidHandler: function(event, validator) {}
            });
        });
    </script>
@endpush
