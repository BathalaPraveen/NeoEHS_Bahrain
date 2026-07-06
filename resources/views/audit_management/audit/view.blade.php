@extends('admin.layouts.layout')
@section('title', __('audit.audit_plan_view'))
@section('pageurl', admin_url('audit/audit_plan/list'))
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
                            <li class="breadcrumb-item"><a href="{{ admin_url('audit/audit_plan/list') }}"
                                    class="">{{ __('audit.audit_plan') }}</a></li>
                            <li class="breadcrumb-item active" aria-current="page">{{ __('audit.audit_plan_view') }}</li>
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
                                            <h5 class="card-title">{{ __('audit.audit_plan_view') }}</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <x-button-back href="{{ admin_url('audit/audit_plan/list') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <hr />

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
                                                            <table class="table " style="width: 100%; margin-bottom: 0;">
                                                                <tbody>
                                                                    <tr>

                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>{{ __('common.reporter_name') }}</b></td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;">
                                                                            {{ getUsername($AuditPlanData->audit_reporter_id) }}
                                                                        </td>
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>{{ __('audit.reporter_designation') }}</b></td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;">
                                                                            {{ getDesignationname($AuditPlanData->audit_reporter_desg_id) }}
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>{{ __('audit.reported_date_time') }}</b></td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;"
                                                                            colspan="4">
                                                                            {{ Displaydatetimeformat($AuditPlanData->audit_report_datetime) }}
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
                                                            <table class="table " style="width: 100%; margin-bottom: 0;">
                                                                <tbody>
                                                                    <tr>
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>{{ __('common.company_name') }}</b>
                                                                        </td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;">
                                                                            {{ getCompanyname(isset($AuditPlanData->audit_com_id) ? $AuditPlanData->audit_com_id : '-') }}
                                                                        </td>
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>{{ __('common.loc_name') }}</b>
                                                                        </td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;">
                                                                            {{ getLocationname(isset($AuditPlanData->audit_spec_loc_id) ? $AuditPlanData->audit_spec_loc_id : '-') }}
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>{{ __('common.unit_name') }}</b>
                                                                        </td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;"
                                                                            colspan="4">
                                                                            {{ getUnitname(isset($AuditPlanData->audit_spec_loc_id) ? $AuditPlanData->audit_spec_loc_id : '-') }}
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
                                                            <table class="table" style="width: 100%; margin-bottom: 0;">
                                                                <tbody>
                                                                    <tr>
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>{{ __('audit.audit_id') }}</b>
                                                                        </td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;">
                                                                            {{ $AuditPlanData->audit_id ? $AuditPlanData->audit_id : '-' }}
                                                                        </td>
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>{{ __('audit.audit_type') }}</b>
                                                                        </td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;">
                                                                            {{ getAuditTypename(isset($AuditPlanData->audit_type) ? $AuditPlanData->audit_type : '-') }}
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>{{ __('audit.standards') }}</b>
                                                                        </td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;"
                                                                            colspan="4">
                                                                            {{ $AuditPlanData->standards ? $AuditPlanData->standards : '-' }}
                                                                        </td>

                                                                    </tr>
                                                                    <tr>
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>{{ __('audit.scope') }}</b>
                                                                        </td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;"
                                                                            colspan="4">
                                                                            {!! $AuditPlanData->scope !!}
                                                                        </td>
                                                                    <tr>
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>{{ __('audit.criteria') }}</b>
                                                                        </td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;"
                                                                            colspan="4">
                                                                            {!! $AuditPlanData->criteria !!}
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>{{ __('audit.objective') }}</b>
                                                                        </td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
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
                                                @if (!empty($AuditOpertionalData) && count($AuditOpertionalData) > 0)
                                                    <div class="card p-3">
                                                        <div class="container-bg p-9">
                                                            <b>{{ __('audit.audit_operational_details') }}</b>
                                                        </div>
                                                        <div class="card-body p-0 ">
                                                            @foreach ($AuditOpertionalData as $operdata)
                                                                <div class="table-responsive table-bordered">
                                                                    <table class="table  mt-2 " style="width: 100%; ">
                                                                        <tbody>
                                                                            <tr>
                                                                                <td style="width: 20%; text-align: left;">
                                                                                    <b>{{ __('common.dept_name') }}</b>
                                                                                </td>
                                                                                <td style="width: 5%; text-align: center;">:
                                                                                </td>
                                                                                <td style="width: 25%; text-align: left;">
                                                                                    {{ getDepartment($operdata->audit_dept_id) ?? '-' }}
                                                                                </td>
                                                                                <td style="width: 20%; text-align: left;">
                                                                                    <b>{{ __('common.start_date') }}</b>
                                                                                </td>
                                                                                <td style="width: 5%; text-align: center;">
                                                                                    :</td>
                                                                                <td style="width: 25%; text-align: left;">
                                                                                    {{ Displaydateformat($operdata->start_date) ?? '-' }}
                                                                                </td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td style="width: 20%; text-align: left;">
                                                                                    <b>{{ __('common.end_date') }}</b>
                                                                                </td>
                                                                                <td style="width: 5%; text-align: center;">
                                                                                    :</td>
                                                                                <td style="width: 25%; text-align: left;">
                                                                                    {{ Displaydateformat($operdata->end_date) ?? '-' }}
                                                                                </td>
                                                                                <td style="width: 20%; text-align: left;">
                                                                                    <b>{{ __('audit.time') }}</b>
                                                                                </td>
                                                                                <td style="width: 5%; text-align: center;">
                                                                                    :</td>
                                                                                <td style="width: 25%; text-align: left;">
                                                                                    {{ Displaytimeformat($operdata->time) ?? '-' }}
                                                                                </td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td style="width: 20%; text-align: left;">
                                                                                    <b>{{ __('audit.auditor') }}</b></td>
                                                                                <td style="width: 5%; text-align: center;">
                                                                                    :</td>
                                                                                <td style="width: 25%; text-align: left;">
                                                                                    {{ implode(', ', array_map(fn($id) => getUsername($id), explode(',', $operdata->auditor))) }}
                                                                                </td>
                                                                                <td style="width: 20%; text-align: left;">
                                                                                    <b>{{ __('audit.lead_auditor') }}</b></td>
                                                                                <td style="width: 5%; text-align: center;">
                                                                                    :</td>
                                                                                <td style="width: 25%; text-align: left;">
                                                                                    {{ $operdata->lead_auditor ? getUsername($operdata->lead_auditor) : '-' }}
                                                                                </td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td style="width: 20%; text-align: left;">
                                                                                    <b>{{ __('audit.auditee') }}</b>
                                                                                </td>
                                                                                <td style="width: 5%; text-align: center;">
                                                                                    :</td>
                                                                                <td style="width: 25%; text-align: left;">
                                                                                    {{ implode(', ', array_map(fn($id) => getUsername($id), explode(',', $operdata->auditee))) }}
                                                                                </td>
                                                                                <td style="width: 20%; text-align: left;">
                                                                                    <b>{{ __('audit.lead_auditee') }}</b>
                                                                                </td>
                                                                                <td style="width: 5%; text-align: center;">
                                                                                    :</td>
                                                                                <td style="width: 25%; text-align: left;">
                                                                                    {{ $operdata->lead_auditee ? getUsername($operdata->lead_auditee) : '-' }}
                                                                                </td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td style="width: 20%; text-align: left;">
                                                                                    <b>{{ __('audit.comment') }}</b>
                                                                                </td>
                                                                                <td style="width: 5%; text-align: center;">
                                                                                    :</td>
                                                                                <td style="width: 25%; text-align: left;"
                                                                                    colspan="4">
                                                                                    {{ $operdata->comments ? $operdata->comments : '-' }}
                                                                                </td>
                                                                            </tr>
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
        </div>
    </div>
    </div>
    </div>
    </div>
    </div>
@stop
