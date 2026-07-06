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

    <style>
        .file-upload-card {
            position: relative;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            padding: 15px;
            background: #f8f9fa;
            transition: all 0.3s ease;
        }

        .file-upload-card:hover {
            border-color: #4e73df;
            box-shadow: 0 2px 8px rgba(78, 115, 223, 0.2);
        }

        .file-input-wrapper {
            margin-bottom: 10px;
        }

        .file-upload-label {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 20px;
            border: 2px dashed #d1d3e2;
            border-radius: 6px;
            background: white;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .file-upload-label:hover {
            border-color: #4e73df;
            background: #f8faff;
        }

        .upload-icon {
            font-size: 28px;
            color: #4e73df;
            margin-bottom: 8px;
        }

        .upload-text {
            font-size: 14px;
            color: #5a5c69;
            margin-bottom: 4px;
        }

        .file-requirements {
            font-size: 12px;
            color: #858796;
        }

        .image-preview {
            min-height: 50px;
        }

        .image-preview img {
            max-width: 100%;
            max-height: 120px;
            border-radius: 4px;
            border: 1px solid #e0e0e0;
        }

        .removenewimageset {
            position: absolute;
            top: 10px;
            right: 10px;
            width: 25px;
            height: 25px;
            padding: 0;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1;
        }
    </style>

    <style>
        .table-file-upload {
            min-width: 150px;
        }

        .table-upload-input {
            width: 0.1px;
            height: 0.1px;
            opacity: 0;
            overflow: hidden;
            position: absolute;
            z-index: -1;
        }

        .table-upload-label {
            display: flex;
            align-items: center;
            margin-bottom: 0;
            cursor: pointer;
        }

        .table-upload-btn {
            white-space: nowrap;
            transition: all 0.2s;
        }

        .table-upload-btn:hover {
            background-color: #007bff;
            color: white;
        }

        .table-file-name {
            display: inline-block;
            max-width: 120px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            vertical-align: middle;
        }

        .table-image-preview img {
            max-height: 50px;
            max-width: 100%;
            border-radius: 4px;
            border: 1px solid #dee2e6;
        }
    </style>

    <style>
        .imgAppend {
            width: 60%;
            height: 50%;
        }

        .imgDiv {
            border: 1px solid black;
            padding: 20px;
        }

        .cmntSpan {
            display: block;
            margin-top: 10px;
        }

        .word-wrap {
            /* Adjust as needed */
            word-wrap: break-word;
            word-break: break-word;
            white-space: normal;
        }

        #desc {
            resize: none;
        }

        .bootimgheights {
            width: 200px;
            height: 120px;
        }

        .img_stl {
            left: 77% !important;
            top: 32% !important;
        }

        .img_stl_obs {
            left: 70% !important;
            top: 32% !important;
        }

        th {
            text-align: center;
            background: #ebebeb !important;
            color: black;
        }

        .table-responsive {
            overflow-x: auto;
            white-space: nowrap;
        }

        #capatab {
            width: 120%;
            table-layout: auto;
        }

        .headn {
            margin-top: 1%;
        }

        .view_img {
            height: 77px;
            width: 100px;
        }

        #table1.table-striped>tbody>tr:nth-of-type(odd) {
            background-color: #fff !important;
        }

        #table1.table-striped>tbody>tr:nth-of-type(even) {
            background-color: #f4f4f4 !important;
        }

        .card-header {
            /* background-color: #203669 !important; */
            border-bottom: none;
        }

        .reports {
            margin-top: 1%;
        }

        .file-pop-img {
            position: relative !important;
            margin-top: -63% !important;
            margin-bottom: 83px !important;
        }

        .file-pop {
            left: 0px !important;
        }

        .head_styl {
            background-color: #5BB0F9 !important;
            color: white;
        }

        .caps {
            text-transform: uppercase;
            text-align: left !important;
        }

        .btn-primary {
            padding: 4px;

        }

        #add_capa {
            width: 95px;
        }

        #add_observation {
            width: 147px;
        }

        #add_recmnd {
            width: 179px;
        }

        #add_posobs {
            width: 198px;
        }

        #add_follow {
            width: 172px;
        }

        .picedit_action_btns {
            margin-left: 100px !important;
        }

        .red.fa-trash {
            margin-top: 30px;
        }

        .panel-primary>.panel-heading {
            color: #fff;
            background-color: #C3D5F6;
            border-color: #C3D5F6;
            color: #262b66;
            padding-bottom: 20px;
            padding-top: 10px;
        }

        .panel-primary {
            border-color: #C3D5F6;
        }

        /* .card-title {
                color: rgb(254, 254, 254) !important;
            } */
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



                                <div class="card">
                                    <div class="card-body ">
                                        <div class="row">
                                            <!-- Personal Details Card -->
                                            <div class="col-12">
                                                <div class="card p-3">
                                                    <div class="card-header m-0 "
                                                        style="background: #203669 !important;padding:10px;color:#ffffff;">
                                                        <b>{{ __('audit.reporter_details') }}</b>
                                                    </div>
                                                    <div class="card-body p-0">
                                                        <table class="table table-bordered"
                                                            style="width: 100%; margin-bottom: 0;">
                                                            <tbody>
                                                                <tr>

                                                                    <td style="width: 20%; text-align: left;"><b>{{ __('common.reporter_name') }}</b></td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td style="width: 25%; text-align: left;">
                                                                        {{ getUsername($AuditPlanData->audit_reporter_id) }}
                                                                    </td>
                                                                    <td style="width: 20%; text-align: left;"><b>{{ __('audit.reporter_designation') }}</b></td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td style="width: 25%; text-align: left;">
                                                                        {{ getDesignationname($AuditPlanData->audit_reporter_desg_id) }}
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="width: 20%; text-align: left;"><b>{{ __('common.reported_date_time') }}</b></td>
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
                                                <div class="card p-3">
                                                    <div class="card-header m-0 "
                                                        style="background: #203669 !important;padding:10px;color:#ffffff;">
                                                        <b>{{ __('audit.operating_management_details') }}</b>
                                                    </div>
                                                    <div class="card-body p-0">
                                                        <table class="table table-bordered"
                                                            style="width: 100%; margin-bottom: 0;">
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
                                                                    <td style="width: 25%; text-align: left;">
                                                                        {{ getUnitname(isset($AuditPlanData->audit_loc_id) ? $AuditPlanData->audit_loc_id : '-') }}
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                                <div class="card p-3">
                                                    <div class="card-header m-0 "
                                                        style="background: #203669 !important;padding:10px;color:#ffffff;">
                                                        <b>{{ __('audit.audit_details') }}</b>
                                                    </div>
                                                    <div class="card-body p-0">
                                                        <table class="table table-bordered"
                                                            style="width: 100%; margin-bottom: 0;">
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

                                                                        {{ $AuditPlanData->scope ? strip_tags($AuditPlanData->scope) : '-' }}
                                                                    </td>
                                                                <tr>
                                                                    <td style="width: 20%; text-align: left;">
                                                                        <b>{{ __('audit.criteria') }}</b>
                                                                    </td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td style="width: 25%; text-align: left;"
                                                                        colspan="4">

                                                                        {{ $AuditPlanData->criteria ? strip_tags($AuditPlanData->criteria) : '-' }}
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="width: 20%; text-align: left;">
                                                                        <b>{{ __('audit.objective') }}</b>
                                                                    </td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td style="width: 25%; text-align: left;"
                                                                        colspan="4">
                                                                        {{ $AuditPlanData->objective ? strip_tags($AuditPlanData->objective) : '-' }}
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                                {{-- @dd( $AuditReportData); --}}
                                                <div class="card p-2">
                                                    <div class="card-header m-0 "
                                                        style="background: #17a2b8 !important;padding:10px;color:#ffffff;">
                                                        <b>{{ __('audit.audit_report_form') }}</b>
                                                    </div>
                                                    <form method="POST" id="observationadd"
                                                        action="{{ admin_url('audit/getAuditreport_edit') }}"
                                                        enctype="multipart/form-data">
                                                        @csrf
                                                        <input type='hidden' name='auditfkid' value="<?php echo $auditfkid; ?>">
                                                        <input type='hidden' name='audit_plan_auto_id'
                                                            value="<?php echo $audit_plan_auto_id; ?>">
                                                            <input type="hidden" name="audit_dept_id" value="{{ $AuditReportData->audit_dept_id }}">
                                                        <div class="card p-2">
                                                            <div class="card-header"
                                                                style="background: #203669 !important;">
                                                                <h5 class="mb-0" style="color: #ffff;">{{ __('audit.required_corrective_action') }}</h5>
                                                            </div>
                                                            {{-- @foreach ($audit_ca as $index => $capa)
                                                                                                    @dd(asset('/'.$capa->nc_image)); @endforeach --}}
                                                            <div class="card-body">
                                                                <div class="form-group mb-4">
                                                                    <label class="font-weight-bold">{{ __('common.confirm_corrective_action') }}</label>
                                                                    <div class="d-flex align-items-center mt-2">
                                                                        <div class="form-check form-check-inline">
                                                                            <input class="form-check-input" type="radio"
                                                                                name="checkaccOptin" id="accIncOpt"
                                                                                value="1"
                                                                                {{ isset($AuditReportData->req_ca) && $AuditReportData->req_ca == 1 ? 'checked' : '' }}>
                                                                            <label class="form-check-label"
                                                                                for="accIncOpt">{{ __('common.yes') }}</label>
                                                                        </div>
                                                                        <div class="form-check form-check-inline">
                                                                            <input class="form-check-input" type="radio"
                                                                                name="checkaccOptin" id="accIncOptout"
                                                                                value="2"
                                                                                {{ isset($AuditReportData->req_ca) && $AuditReportData->req_ca == 2 ? 'checked' : '' }}>
                                                                            <label class="form-check-label"
                                                                                for="accIncOptout">{{ __('common.no') }}</label>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="corract" style="display: none;">
                                                                    <div class="table-responsive">
                                                                        <table class="table table-bordered table-hover"
                                                                            id="capatab">
                                                                            <thead class="thead-light">
                                                                                <tr>
                                                                                    <th style="width:5%;">{{ __('common.sno') }}</th>
                                                                                    <th style="width:10%;">{{ __('audit.non_conformity') }}
                                                                                    </th>
                                                                                    <th style="width:20%;">{{ __('common.description') }}</th>
                                                                                    <th style="width:15%;">{{ __('audit.image') }}</th>
                                                                                    <th style="width:5%;">{{ __('audit.send_atar') }}</th>
                                                                                    <th style="width:15%;">{{ __('common.action_by') }}</th>
                                                                                    <th style="width:10%;">{{ __('common.target_date') }}</th>
                                                                                    <th style="width:5%;">{{ __('common.action') }}</th>
                                                                                </tr>
                                                                            </thead>
                                                                            <tbody class="capa" id="capabody">
                                                                                @if ($audit_ca->count() > 0)
                                                                                    @foreach ($audit_ca as $index => $capa)
                                                                                        @php
                                                                                            $row = $index + 1;
                                                                                        @endphp
                                                                                        <tr data-attr="{{ $row }}"
                                                                                            id="capa_{{ $row }}">
                                                                                            <td class="text-center">
                                                                                                {{ $row }}</td>

                                                                                            <td>
                                                                                                <div class="form-group">
                                                                                                    <div
                                                                                                        class="custom-control custom-radio">
                                                                                                        <input
                                                                                                            type="radio"
                                                                                                            class="form-check-input"
                                                                                                            id="critical_{{ $row }}"
                                                                                                            name="corrective_preventive[{{ $row }}][non_con]"
                                                                                                            value="0"
                                                                                                            {{ $capa->nc_type == 0 ? 'checked' : '' }}>
                                                                                                        <label
                                                                                                            class="custom-control-label"
                                                                                                            for="critical_{{ $row }}">{{ __('audit.critical') }}</label>
                                                                                                    </div>
                                                                                                    <div
                                                                                                        class="custom-control custom-radio">
                                                                                                        <input
                                                                                                            type="radio"
                                                                                                            class="form-check-input"
                                                                                                            id="major_{{ $row }}"
                                                                                                            name="corrective_preventive[{{ $row }}][non_con]"
                                                                                                            value="1"
                                                                                                            {{ $capa->nc_type == 1 ? 'checked' : '' }}>
                                                                                                        <label
                                                                                                            class="custom-control-label"
                                                                                                            for="major_{{ $row }}">{{ __('audit.major') }}</label>
                                                                                                    </div>
                                                                                                    <div
                                                                                                        class="custom-control custom-radio">
                                                                                                        <input
                                                                                                            type="radio"
                                                                                                            class="form-check-input"
                                                                                                            id="minor_{{ $row }}"
                                                                                                            name="corrective_preventive[{{ $row }}][non_con]"
                                                                                                            value="2"
                                                                                                            {{ $capa->nc_type == 2 ? 'checked' : '' }}>
                                                                                                        <label
                                                                                                            class="custom-control-label"
                                                                                                            for="minor_{{ $row }}">{{ __('audit.minor') }}</label>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </td>

                                                                                            <td>
                                                                                                <textarea name="corrective_preventive[{{ $row }}][desc]" class="form-control descsr" rows="3">{{ $capa->nc_description }}</textarea>
                                                                                            </td>

                                                                                            <td>
                                                                                                <div
                                                                                                    class="table-file-upload">
                                                                                                    <label
                                                                                                        class="table-upload-label">
                                                                                                        <input
                                                                                                            type="file"
                                                                                                            class="table-upload-input valCls"
                                                                                                            accept="image/png, image/jpeg, image/jpg"
                                                                                                            name="corrective_preventive[{{ $row }}][image]">
                                                                                                        <span
                                                                                                            class="table-upload-btn btn btn-sm btn-primary">
                                                                                                            <i
                                                                                                                class="fas fa-camera"></i>
                                                                                                            {{ __('common.upload') }}
                                                                                                        </span>
                                                                                                        <span
                                                                                                            class="table-file-name small text-muted ml-2"></span>
                                                                                                    </label>
                                                                                                    <div
                                                                                                        class="table-image-preview mt-1">
                                                                                                        @if ($capa->nc_image)
                                                                                                            <img src="{{ asset($capa->nc_image) }}"
                                                                                                                alt="{{ __('common.preview') }}"
                                                                                                                class="img-thumbnail"
                                                                                                                style="max-width: 100px;">
                                                                                                            <input
                                                                                                                type="hidden"
                                                                                                                name="corrective_preventive[{{ $row }}][images]"
                                                                                                                value="{{ $capa->nc_image }}">
                                                                                                        @endif
                                                                                                    </div>
                                                                                                </div>
                                                                                            </td>

                                                                                            <td class="align-middle">
                                                                                                <div class="form-check">
                                                                                                    <input
                                                                                                        class="form-check-input send-atar-checkbox"
                                                                                                        type="checkbox"
                                                                                                        name="corrective_preventive[{{ $row }}][send_atar]"
                                                                                                        id="send_atar_{{ $row }}"
                                                                                                        value="1"
                                                                                                        {{ $capa->send_atar == 1 ? 'checked' : '' }}>
                                                                                                    <label
                                                                                                        class="form-check-label"
                                                                                                        for="send_atar_{{ $row }}"></label>
                                                                                                </div>
                                                                                            </td>
                                                                                            <input type='hidden'
                                                                                                name='corrective_preventive[{{ $row }}][nc_id]'
                                                                                                value="<?php echo $capa->nc_id; ?>">
                                                                                            <td>
                                                                                                <select
                                                                                                    class="form-control select2 action_by"
                                                                                                    id="action_by_{{ $row }}"
                                                                                                    name="corrective_preventive[{{ $row }}][action_by]"
                                                                                                    disabled>
                                                                                                    <option value="">
                                                                                                        {{ __('common.select') }}
                                                                                                    </option>
                                                                                                    @foreach ($employee as $emp_name)
                                                                                                        <option
                                                                                                            value="{{ encryptId($emp_name->user_id) }}"
                                                                                                            data-name="{{ $emp_name->emp_name }}"
                                                                                                            {{ $emp_name->user_id == $capa->action_by ? 'selected' : '' }}>
                                                                                                            {{ $emp_name->emp_name }}
                                                                                                        </option>
                                                                                                    @endforeach
                                                                                                </select>
                                                                                            </td>

                                                                                            <td>
                                                                                                <input type="text"
                                                                                                    class="form-control datepicker target_date"
                                                                                                    autocomplete="off"
                                                                                                    name="corrective_preventive[{{ $row }}][target_date]"
                                                                                                    value="{{ Displaydateformat($capa->target_date) }}"
                                                                                                    disabled>
                                                                                            </td>

                                                                                            <td class="text-center">
                                                                                                <button type="button"
                                                                                                    class="btn btn-sm btn-danger trashIcon"
                                                                                                    data-id="{{ $capa->nc_id }}">
                                                                                                    <i
                                                                                                        class="fa fa-trash"></i>
                                                                                                </button>
                                                                                                <button type="button"
                                                                                                    class="btn btn-sm btn-primary add-more-row"
                                                                                                    data-row="{{ $row }}">
                                                                                                    <i
                                                                                                        class="fa fa-plus"></i>
                                                                                                </button>
                                                                                            </td>
                                                                                        </tr>
                                                                                    @endforeach
                                                                                @else
                                                                                    <tr data-attr="1" id="capa_1">
                                                                                        <td class="text-center">1</td>
                                                                                        <td>
                                                                                            <div class="form-group">
                                                                                                <div
                                                                                                    class="custom-control custom-radio">
                                                                                                    <input type="radio"
                                                                                                        class="form-check-input"
                                                                                                        id="critical_1"
                                                                                                        name="corrective_preventive[1][non_con]"
                                                                                                        value="0">
                                                                                                    <label
                                                                                                        class="custom-control-label"
                                                                                                        for="critical_1">{{ __('audit.critical') }}</label>
                                                                                                </div>
                                                                                                <div
                                                                                                    class="custom-control custom-radio">
                                                                                                    <input type="radio"
                                                                                                        class="form-check-input"
                                                                                                        id="major_1"
                                                                                                        name="corrective_preventive[1][non_con]"
                                                                                                        value="1">
                                                                                                    <label
                                                                                                        class="custom-control-label"
                                                                                                        for="major_1">{{ __('audit.major') }}</label>
                                                                                                </div>
                                                                                                <div
                                                                                                    class="custom-control custom-radio">
                                                                                                    <input type="radio"
                                                                                                        class="form-check-input"
                                                                                                        id="minor_1"
                                                                                                        name="corrective_preventive[1][non_con]"
                                                                                                        value="2"
                                                                                                        checked>
                                                                                                    <label
                                                                                                        class="custom-control-label"
                                                                                                        for="minor_1">{{ __('audit.minor') }}</label>
                                                                                                </div>
                                                                                            </div>
                                                                                        </td>
                                                                                        <td>
                                                                                            <textarea name="corrective_preventive[1][desc]" class="form-control descsr" rows="3"></textarea>
                                                                                        </td>
                                                                                        <td>
                                                                                            <div class="table-file-upload">
                                                                                                <label
                                                                                                    class="table-upload-label">
                                                                                                    <input type="file"
                                                                                                        class="table-upload-input valCls"
                                                                                                        accept="image/png, image/jpeg, image/jpg"
                                                                                                        name="corrective_preventive[1][image]">
                                                                                                    <span
                                                                                                        class="table-upload-btn btn btn-sm btn-primary">
                                                                                                        <i
                                                                                                            class="fas fa-camera"></i>
                                                                                                        {{ __('common.upload') }}
                                                                                                    </span>
                                                                                                    <span
                                                                                                        class="table-file-name small text-muted ml-2"></span>
                                                                                                </label>
                                                                                                <div
                                                                                                    class="table-image-preview mt-1">
                                                                                                </div>
                                                                                            </div>
                                                                                        </td>
                                                                                        <td class="align-middle">
                                                                                            <div class="form-check">
                                                                                                <input
                                                                                                    class="form-check-input send-atar-checkbox"
                                                                                                    type="checkbox"
                                                                                                    name="corrective_preventive[1][send_atar]"
                                                                                                    id="send_atar_1"
                                                                                                    value="1">
                                                                                                <label
                                                                                                    class="form-check-label"
                                                                                                    for="send_atar_1"></label>
                                                                                            </div>
                                                                                        </td>
                                                                                        <td>
                                                                                            <select
                                                                                                class="form-control select2 action_by"
                                                                                                id="action_by_1"
                                                                                                name="corrective_preventive[1][action_by]"
                                                                                                disabled>
                                                                                                <option value="">
                                                                                                    {{ __('common.select') }}</option>
                                                                                                @foreach ($employee as $emp_name)
                                                                                                    <option
                                                                                                        value="{{ encryptId($emp_name->user_id) }}"
                                                                                                        data-name="{{ $emp_name->emp_name }}">
                                                                                                        {{ $emp_name->emp_name }}
                                                                                                    </option>
                                                                                                @endforeach
                                                                                            </select>
                                                                                        </td>
                                                                                        <td>
                                                                                            <input type="text"
                                                                                                class="form-control datepicker target_date"
                                                                                                autocomplete="off"
                                                                                                name="corrective_preventive[1][target_date]"
                                                                                                disabled>
                                                                                        </td>
                                                                                        <td class="text-center">
                                                                                            <button type="button"
                                                                                                class="btn btn-sm btn-danger trashIcon">
                                                                                                <i class="fa fa-trash"></i>
                                                                                            </button>
                                                                                            <button type="button"
                                                                                                class="btn btn-sm btn-primary add-more-row"
                                                                                                data-row="1">
                                                                                                <i class="fa fa-plus"></i>
                                                                                            </button>
                                                                                        </td>
                                                                                    </tr>
                                                                                @endif
                                                                            </tbody>
                                                                        </table>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="card mt-2">
                                                            <div class="card-header"
                                                                style="background: #203669 !important;">
                                                                <h5 class="mb-0" style="color: #ffff;">{{ __('audit.recommendation_for_continual_improvement') }}</h5>
                                                            </div>
                                                            <div class="card-body">
                                                                <div class="table-responsive">
                                                                    <table class="table table-bordered table-hover"
                                                                        id="conimp_tab">
                                                                        <thead class="thead-light">
                                                                            <tr>
                                                                                <th style="width:5%;">{{ __('common.sno') }}</th>
                                                                                <th style="width:60%;">{{ __('common.description') }}</th>
                                                                                <th style="width:20%;">{{ __('common.action_by') }}</th>
                                                                                <th style="width:15%;">{{ __('common.action') }}</th>
                                                                                <!-- <th style="width:15%;"></th> -->
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody class="con_improve" id="con_imp">
                                                                            @if (!empty($audit_other_recom_rep) && count($audit_other_recom_rep) > 0)
                                                                                @foreach ($audit_other_recom_rep as $index => $item)
                                                                                    @php
                                                                                        $row = $index + 1;
                                                                                    @endphp
                                                                                    <tr data-attr="{{ $row }}"
                                                                                        id="imp_{{ $row }}">
                                                                                        <input type="hidden"
                                                                                            name="imp[{{ $row }}][nc_oth_details_id]"
                                                                                            value="<?php echo $item->nc_oth_details_id; ?>">
                                                                                        <td class="text-center">
                                                                                            {{ $row }}
                                                                                        </td>

                                                                                        <td>
                                                                                            <textarea name="imp[{{ $row }}][desc]" class="form-control" rows="3">{{ $item->nc_details_desc }}</textarea>
                                                                                        </td>

                                                                                        <td>
                                                                                            <select
                                                                                                name="imp[{{ $row }}][imp_action_by]"
                                                                                                class="form-control select2"
                                                                                                style="width: 100%">
                                                                                                <option value="">
                                                                                                    {{ __('common.select') }}</option>
                                                                                                @foreach ($employee as $emp_name)
                                                                                                    <option
                                                                                                        value="{{ encryptId($emp_name->user_id) }}"
                                                                                                        data-name="{{ $emp_name->emp_name }}"
                                                                                                        {{ $emp_name->user_id == $item->action_by ? 'selected' : '' }}>
                                                                                                        {{ $emp_name->emp_name }}
                                                                                                    </option>
                                                                                                @endforeach
                                                                                            </select>
                                                                                        </td>

                                                                                        <td class="text-center">
                                                                                            <button type="button"
                                                                                                class="btn btn-sm btn-danger recmdTrash"
                                                                                                data-id="{{ $item->nc_oth_details_id }}">
                                                                                                <i class="fa fa-trash"></i>
                                                                                            </button>
                                                                                            <button type="button"
                                                                                                class="btn btn-sm btn-primary add_recmnd add-recmd-row"
                                                                                                data-row="{{ $row }}">
                                                                                                <i class="fa fa-plus"></i>
                                                                                            </button>
                                                                                        </td>
                                                                                    </tr>
                                                                                @endforeach
                                                                            @else
                                                                                <tr data-attr="1" id="imp_1">
                                                                                    <td class="text-center">1</td>
                                                                                    <td>
                                                                                        <textarea name="imp[1][desc]" class="form-control" rows="3"></textarea>
                                                                                    </td>
                                                                                    <td>
                                                                                        <select
                                                                                            name="imp[1][imp_action_by]"
                                                                                            class="form-control select2"
                                                                                            style="width: 100%">
                                                                                            <option value="">{{ __('common.select') }}
                                                                                            </option>
                                                                                            @foreach ($employee as $emp_name)
                                                                                                <option
                                                                                                    value="{{ encryptId($emp_name->user_id) }}"
                                                                                                    data-name="{{ $emp_name->emp_name }}">
                                                                                                    {{ $emp_name->emp_name }}
                                                                                                </option>
                                                                                            @endforeach
                                                                                        </select>
                                                                                    </td>
                                                                                    <td class="text-center">
                                                                                        <button type="button"
                                                                                            class="btn btn-sm btn-danger recmdTrash">
                                                                                            <i class="fa fa-trash"></i>
                                                                                        </button>
                                                                                        <button type="button"
                                                                                            class="btn btn-sm btn-primary add_recmnd add-recmd-row"
                                                                                            data-row="1">
                                                                                            <i class="fa fa-plus"></i>
                                                                                        </button>
                                                                                    </td>
                                                                                </tr>
                                                                            @endif
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="card mt-2">
                                                            <div class="card-header"
                                                                style="background: #203669 !important;">
                                                                <h5 class="mb-0" style="color: #ffff;">{{ __('audit.follow_up_action') }}
                                                                </h5>
                                                            </div>
                                                            <div class="card-body">
                                                                <div class="table-responsive">
                                                                    <table class="table table-bordered table-hover"
                                                                        id="folow_tab">
                                                                        <thead class="thead-light">
                                                                            <tr>
                                                                                <th style="width:5%;">{{ __('common.sno') }}</th>
                                                                                <th style="width:60%;">{{ __('common.description') }}</th>
                                                                                <th style="width:20%;">{{ __('common.action_by') }}</th>
                                                                                <th style="width:15%;">{{ __('common.action') }}</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody class="con_improve" id="fol_act">
                                                                            @if (!empty($audit_other_folow_rep) && count($audit_other_folow_rep) > 0)
                                                                                @foreach ($audit_other_folow_rep as $index => $item)
                                                                                    @php
                                                                                        $row = $index + 1;
                                                                                    @endphp
                                                                                    <tr data-attr="{{ $row }}"
                                                                                        id="imp_{{ $row }}">
                                                                                        <input type="hidden"
                                                                                            name="follow[{{ $row }}][nc_folow_details_id]"
                                                                                            value="<?php echo $item->nc_oth_details_id; ?>">
                                                                                        <td class="text-center">
                                                                                            {{ $row }}
                                                                                        </td>

                                                                                        <td>
                                                                                            <textarea name="follow[{{ $row }}][desc]" class="form-control" rows="3">{{ $item->nc_details_desc }}</textarea>
                                                                                        </td>

                                                                                        <td>
                                                                                            <select
                                                                                                name="follow[{{ $row }}][follow_action_by]"
                                                                                                class="form-control select2"
                                                                                                style="width: 100%">
                                                                                                <option value="">
                                                                                                    {{ __('common.select') }}</option>
                                                                                                @foreach ($employee as $emp_name)
                                                                                                    <option
                                                                                                        value="{{ encryptId($emp_name->user_id) }}"
                                                                                                        data-name="{{ $emp_name->emp_name }}"
                                                                                                        {{ $emp_name->user_id == $item->action_by ? 'selected' : '' }}>
                                                                                                        {{ $emp_name->emp_name }}
                                                                                                    </option>
                                                                                                @endforeach
                                                                                            </select>
                                                                                        </td>

                                                                                        <td class="text-center">
                                                                                            <button type="button"
                                                                                                class="btn btn-sm btn-danger folowTrash"
                                                                                                data-id="{{ $item->nc_oth_details_id }}">
                                                                                                <i class="fa fa-trash"></i>
                                                                                            </button>
                                                                                            <button type="button"
                                                                                                class="btn btn-sm add_follow btn-primary add-follow-row"
                                                                                                data-row="1">
                                                                                                <i class="fa fa-plus"></i>
                                                                                            </button>
                                                                                        </td>
                                                                                    </tr>
                                                                                @endforeach
                                                                            @else
                                                                                <tr data-attr="1" id="folact_1">
                                                                                    <td class="text-center">1</td>
                                                                                    <td>
                                                                                        <textarea name="follow[1][desc]" class="form-control" rows="3"></textarea>
                                                                                    </td>
                                                                                    <td>
                                                                                        <select
                                                                                            class="form-control select2"
                                                                                            name="follow[1][follow_action_by]"
                                                                                            style="width: 100%">
                                                                                            <option value="">{{ __('common.select') }}
                                                                                            </option>
                                                                                            @foreach ($employee as $emp_name)
                                                                                                <option
                                                                                                    value="{{ encryptId($emp_name->user_id) }}"
                                                                                                    data-name="{{ $emp_name->emp_name }}">
                                                                                                    {{ $emp_name->emp_name }}
                                                                                                </option>
                                                                                            @endforeach
                                                                                        </select>
                                                                                    </td>
                                                                                    <td class="text-center">
                                                                                        <div
                                                                                            class="d-flex justify-content-center">
                                                                                            <button type="button"
                                                                                                class="btn btn-sm btn-danger folactTrash mr-2">
                                                                                                <i class="fa fa-trash"></i>
                                                                                            </button>
                                                                                            <button type="button"
                                                                                                class="btn btn-sm add_follow btn-primary add-follow-row"
                                                                                                data-row="1">
                                                                                                <i class="fa fa-plus"></i>
                                                                                            </button>
                                                                                        </div>
                                                                                    </td>
                                                                                </tr>
                                                                            @endif
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="card mt-4">
                                                            <div class="card-header"
                                                                style="background: #203669 !important;">
                                                                <h5 class="mb-0" style="color: #ffff;">{{ __('audit.overall_remark') }}
                                                                </h5>
                                                            </div>
                                                            <div class="card-body">
                                                                <div class="table-responsive">
                                                                    <table class="table table-bordered table-hover"
                                                                        id="overall">
                                                                        <thead class="thead-light">
                                                                            <tr>
                                                                                <th style="width:10%">{{ __('common.sno') }}</th>
                                                                                <th style="width:60%">{{ __('common.description') }}</th>
                                                                                <th style="width:30%">{{ __('common.attachments') }}</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody class="overall_rem" id="overall_rem">
                                                                            <tr>
                                                                                <td class="align-middle text-center">1</td>
                                                                                <td>
                                                                                    <textarea name="overall[desc]" class="form-control" rows="4">{{ isset($AuditReportData->nc_overall_cmd) ? $AuditReportData->nc_overall_cmd : '' }}</textarea>
                                                                                </td>
                                                                                <td>
                                                                                    <button type="button"
                                                                                        class="btn btn-sm btn-primary mb-2"
                                                                                        id="addinitimg">
                                                                                        <i class="fa fa-plus-circle"></i>
                                                                                        {{ __('common.add_attachment') }}
                                                                                    </button>
                                                                                    <div class="file-upload-area">
                                                                                        <input type="file"
                                                                                            class="form-control-file imgUpload d-none"
                                                                                            accept="image/png, image/jpeg"
                                                                                            name="imgUpload_inj[]"
                                                                                            multiple>
                                                                                    </div>
                                                                                    <div class="row uploadinj mt-2">
                                                                                        @if (!empty($AuditReportData->nc_overall_image_upload))
                                                                                            @php
                                                                                                $imgpathex = explode(
                                                                                                    ',',
                                                                                                    $AuditReportData->nc_overall_image_upload,
                                                                                                );
                                                                                            @endphp
                                                                                            @foreach ($imgpathex as $key => $imgpath)
                                                                                                @php
                                                                                                    $multiExt = pathinfo(
                                                                                                        $imgpath,
                                                                                                        PATHINFO_EXTENSION,
                                                                                                    );
                                                                                                @endphp
                                                                                                <div
                                                                                                    class="col-md-11 mb-2 position-relative">
                                                                                                    <input type="hidden"
                                                                                                        name="imgup_inj[]"
                                                                                                        value="{{ $imgpath }}">
                                                                                                    @if (in_array(strtolower($multiExt), ['jpg', 'jpeg', 'png']))
                                                                                                        <img src="{{ asset($imgpath) }}"
                                                                                                            class="img-thumbnail"
                                                                                                            style="width:100%; height:100px; object-fit:cover;">
                                                                                                    @else
                                                                                                        <div
                                                                                                            class="border p-2 text-center">
                                                                                                            <i
                                                                                                                class="fa fa-file fa-3x text-muted"></i>
                                                                                                            <div>
                                                                                                                {{ strtoupper($multiExt) }} {{ __('common.file') }}</div>
                                                                                                        </div>
                                                                                                    @endif
                                                                                                    <button type="button"
                                                                                                        class="btn btn-sm removenewimageset"
                                                                                                        style="position:absolute; top:5px; right:5px;">
                                                                                                        <i
                                                                                                            class="fa fa-times"></i>
                                                                                                    </button>
                                                                                                </div>
                                                                                            @endforeach
                                                                                        @endif
                                                                                    </div>
                                                                                </td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="submit-button text-center">
                                                            <input type="hidden" name="action_type" id="action_type" value="1">
                                                            <x-button-submit class="submit submit-buttons" value="2"></x-button-submit>
                                                            <button type="button" id="drafted" value="1" class="btn btn-info submit-buttons">{{ __('common.draft') }}</button>
                                                        </div>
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
        $(".select2").select2();

        if ($('#accIncOpt').is(':checked')) {
            $('.corract').css('display', 'block');
        } else {
            $('.corract').css('display', 'none');
        }
        $(document).ready(function() {
            $('.send-atar-checkbox').each(function() {
                var row = $(this).closest('tr');
                var isChecked = $(this).is(':checked');

                row.find('.action_by').prop('disabled', !isChecked);
                row.find('.target_date').prop('disabled', !isChecked);

                if (isChecked) {
                    row.find('.action_by').select2();
                    row.find('.target_date').datepicker({
                        format: 'dd-mm-yyyy',
                        startDate: new Date(),
                        autoclose: true,
                        todayHighlight: true
                    });
                }
            });
        });
        $(document).on('click', '#accIncOpt', function() {

            $('#accIncOpt').prop('checked', this.checked);
            if (this.checked) {
                $('.corract').css('display', 'block');
            } else {
                $('.corract').css('display', 'none');
            }
        });
        $(document).on('click', '#accIncOptout', function() {
            $('#accIncOptout').prop('checked', this.checked);
            if (this.checked) {
                $('.corract').css('display', 'none');
            } else {
                $('.corract').css('display', 'block');
            }
        });
        $(document).on('change', '.send-atar-checkbox', function() {
            var row = $(this).closest('tr');
            var isChecked = $(this).is(':checked');

            row.find('.action_by').prop('disabled', !isChecked);
            row.find('.target_date').prop('disabled', !isChecked);

            // If enabling, initialize select2 and datepicker if needed
            if (isChecked) {
                row.find('.select2').select2();
                row.find('.datepicker').datepicker();
            }
        });


        const employeeData = @json(
            $employee->map(function ($emp) {
                return [
                    'user_id' => encryptId($emp->user_id),
                    'emp_name' => $emp->emp_name,
                ];
            }));
        $(document).on('click', '.add-more-row', function() {
            var length = $('#capatab tbody').find('tr').length;
            var count = parseInt(length) + 1;

            function getEmployeeOptions() {
                let options = '<option value="">{{ __('common.select') }}</option>';
                $.each(employeeData, function(index, emp) {
                    if (emp.emp_name) {
                        options +=
                            `<option value="${emp.user_id}" data-name="${emp.emp_name}">${emp.emp_name}</option>`;
                    }
                });
                return options;
            }

            let html = `
            <tr data-attr="${count}" id="capa_${count}">
                <td class="align-middle text-center">${count}</td>
                <td>
                    <div class="form-group mb-0">
                        <div class="custom-control custom-radio">
                            <input type="radio" class="form-check-input" id="critical_${count}" name="corrective_preventive[${count}][non_con]" value="0">
                            <label class="custom-control-label" for="critical_${count}">{{ __('audit.critical') }}</label>
                        </div>
                        <div class="custom-control custom-radio">
                            <input type="radio" class="form-check-input" id="major_${count}" name="corrective_preventive[${count}][non_con]" value="1">
                            <label class="custom-control-label" for="major_${count}">{{ __('audit.major') }}</label>
                        </div>
                        <div class="custom-control custom-radio">
                            <input type="radio" class="form-check-input" id="minor_${count}" name="corrective_preventive[${count}][non_con]" value="2" checked>
                            <label class="custom-control-label" for="minor_${count}">{{ __('audit.minor') }}</label>
                        </div>
                    </div>
                </td>
                <td>
                    <textarea name="corrective_preventive[${count}][desc]" class="form-control descsr" rows="3"></textarea>
                </td>
                <td>
                    <div class="table-file-upload">
                        <label class="table-upload-label">
                            <input type="file" class="table-upload-input valCls" accept="image/png, image/jpeg, image/jpg" name="corrective_preventive[${count}][image]" style="display:none;">
                            <span class="table-upload-btn btn btn-sm btn-primary">
                                <i class="fas fa-camera"></i> {{ __('common.upload') }}
                            </span>
                            <span class="table-file-name small text-muted ml-2"></span>
                        </label>
                        <input type="hidden" name="corrective_preventive[${count}][images]" value="">
                        <div class="table-image-preview mt-1"></div>
                    </div>
                </td>
                <td class="align-middle text-center">
                    <div class="form-check">
                        <input class="form-check-input send-atar-checkbox" type="checkbox" name="corrective_preventive[${count}][send_atar]" id="send_atar_${count}" value="1">
                    </div>
                </td>
                <td>
                    <select class="form-control select2 action_by" id="action_by_${count}" name="corrective_preventive[${count}][action_by]" disabled>
                        ${getEmployeeOptions()}
                    </select>
                </td>
                <td>
                    <input type="text" class="form-control datepicker target_date" autocomplete="off" name="corrective_preventive[${count}][target_date]" disabled>
                </td>
                <td class="text-center">
                    <button type="button" class="btn btn-sm btn-danger trashIcon">
                        <i class="fa fa-trash"></i>
                    </button>
                    <button type="button" class="btn btn-sm btn-primary add-more-row" data-row="${count}">
                        <i class="fa fa-plus"></i>
                    </button>
                </td>
            </tr>`;

            $("#capabody").append(html);

            $('.select2').select2();
            $('.datepicker').datepicker({
                autoclose: true,
                format: 'dd-mm-yyyy',
                startDate: 'today'
            });
        });
        $(document).on('click', '.trashIcon', function() {
            var rowLen = $("#capabody").find('tr').length;
            var row = $(this).closest('tr');
            var ncId = $(this).data('id');

            if (rowLen === 1) {
                Swal.fire({
                    icon: "warning",
                    title: "{{ __('common.warning') }}",
                    text: "{{ __('audit.delete_row_warning') }}",
                    confirmButtonText: "{{ __('common.ok') }}",
                    confirmButtonColor: "#007bff"
                });
                return;
            }

            if (!ncId) {
                row.remove();
                return;
            }

            Swal.fire({
                title: "{{ __('common.are_you_sure') }}",
                text: "{{ __('common.delete_warning') }}",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: "{{ __('common.yes_delete') }}",
                showLoaderOnConfirm: true,
                preConfirm: () => {
                    return $.ajax({
                        url: "{{ admin_url('audit/ca_deleteone') }}",
                        method: 'POST',
                        data: {
                            nc_id: ncId,
                            _token: '{{ csrf_token() }}'
                        }
                    }).then(response => {
                        if (response.status === 'success') {
                            row.remove();
                        } else {
                            Swal.fire(
                                "{{ __('common.error') }}",
                                "{{ __('common.delete_failed') }}",
                                "error"
                            );
                        }
                    }).catch(error => {
                        Swal.fire(
                            "{{ __('common.error') }}",
                            "{{ __('common.request_failed') }}",
                            "error"
                        );
                    });
                },
                allowOutsideClick: () => !Swal.isLoading()
            });
        });
        $(document).on('click', '.add_recmnd', function() {
            var length = $('#conimp_tab tbody').find('tr').length;
            var count = parseInt(length) + 1;

            function getEmployeeOptions() {
                let options = '<option value="">{{ __('common.select') }}</option>';
                $.each(employeeData, function(index, emp) {
                    if (emp.emp_name) {
                        options +=
                            `<option value="${emp.user_id}" data-name="${emp.emp_name}">${emp.emp_name}</option>`;
                    }
                });
                return options;
            }

            var html = `
                <tr data-attr="${count}" id="imp_${count}">
                    <td class="text-center">${count}</td>
                    <td>
                        <textarea name="imp[${count}][desc]" class="form-control" rows="3" ></textarea>
                    </td>
                    <td>
                        <select class="form-control select2" name="imp[${count}][imp_action_by]" style="width: 100%;">
                            ${getEmployeeOptions()}
                        </select>
                    </td>
                    <td class="text-center">
                        <button type="button" class="btn btn-sm btn-danger recmdTrash">
                            <i class="fa fa-trash"></i>
                        </button>
                        <button type="button" class="btn btn-sm btn-primary add_recmnd add-recmd-row" data-row="1">
                            <i class="fa fa-plus"></i>
                        </button>
                    </td>
                </tr>
            `;

            $("#con_imp").append(html);
            $(".select2").select2();
        });
        $(document).on('click', '.recmdTrash', function() {
            var rowLen = $("#con_imp").find('tr').length;
            var row = $(this).closest('tr');
            var nc_oth_details_id = $(this).data('id'); // Optional: Use if ID is present

            if (rowLen === 1) {
                Swal.fire({
                    icon: "warning",
                    title: "{{ __('common.warning') }}",
                    text: "{{ __('audit.delete_last_row_warning') }}",
                    confirmButtonText: "{{ __('common.ok') }}",
                    confirmButtonColor: "#007bff"
                });
                return;
            }

            if (!nc_oth_details_id) {
                row.remove();
                return;
            }

            Swal.fire({
                title: "{{ __('common.are_you_sure') }}",
                text: "{{ __('common.delete_warning') }}",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: "{{ __('common.yes_delete') }}",
                showLoaderOnConfirm: true,
                preConfirm: () => {
                    return $.ajax({
                        url: "{{ admin_url('audit/recmd_deleteone') }}", // Update route as needed
                        method: 'POST',
                        data: {
                            nc_oth_details_id: nc_oth_details_id,
                            _token: '{{ csrf_token() }}'
                        }
                    }).then(response => {
                        if (response.status === 'success') {
                            row.remove();
                        } else {
                            Swal.fire(
                        "{{ __('common.error') }}",
                        "{{ __('common.delete_failed') }}",
                        "error"
                    );
                        }
                    }).catch(error => {
                        Swal.fire(
                            "{{ __('common.error') }}",
                            "{{ __('common.request_failed') }}",
                            "error"
                        );
                    });
                },
                allowOutsideClick: () => !Swal.isLoading()
            });
        });

        $(document).on('click', '.add_follow', function() {
            var length = $('#folow_tab tbody').find('tr').length;
            var count = parseInt(length) + 1;

            function getEmployeeOptions() {
                let options = '<option value="">{{ __('common.select') }}</option>';
                $.each(employeeData, function(index, emp) {
                    if (emp.emp_name) {
                        options +=
                            `<option value="${emp.user_id}" data-name="${emp.emp_name}">${emp.emp_name}</option>`;
                    }
                });
                return options;
            }

            var html = `
                                    <tr data-attr="${count}" id="follow_${count}">
                                        <td class="text-center">${count}</td>
                                        <td>
                                            <textarea name="follow[${count}][desc]" class="form-control" rows="3"></textarea>
                                        </td>
                                        <td>
                                            <select class="form-control select2" name="follow[${count}][follow_action_by]" style="width: 100%">
                                                ${getEmployeeOptions()}
                                            </select>
                                        </td>
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center">
                                                <button type="button" class="btn btn-sm btn-danger folowTrash mr-2">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-primary add_follow add-follow-row" data-row="${count}">
                                                    <i class="fa fa-plus"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    `;

            $("#folow_tab tbody").append(html);

            $(".select2").select2();
        });
        $(document).on('click', '.folowTrash', function() {
            var rowLen = $("#folow_tab").find('tr').length;
            var row = $(this).closest('tr');
            var nc_oth_details_id = $(this).data('id');

            if (rowLen === 1) {
                Swal.fire({
                    icon: "warning",
                    title: "{{ __('common.warning') }}",
                    text: "{{ __('audit.delete_last_row_warning') }}",
                    confirmButtonText: "{{ __('common.ok') }}",
                    confirmButtonColor: "#007bff"
                });
                return;
            }

            if (!nc_oth_details_id) {
                row.remove();
                return;
            }

            Swal.fire({
                title: "{{ __('common.are_you_sure') }}",
                text: "{{ __('common.delete_warning') }}",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: "{{ __('common.yes_delete') }}",
                showLoaderOnConfirm: true,
                preConfirm: () => {
                    return $.ajax({
                        url: "{{ admin_url('audit/recmd_deleteone') }}", // Update route as needed
                        method: 'POST',
                        data: {
                            nc_oth_details_id: nc_oth_details_id,
                            _token: '{{ csrf_token() }}'
                        }
                    }).then(response => {
                        if (response.status === 'success') {
                            row.remove();
                        } else {
                            Swal.fire(
                                "{{ __('common.error') }}",
                                "{{ __('common.delete_failed') }}",
                                "error"
                            );
                        }
                    }).catch(error => {
                        Swal.fire(
                            "{{ __('common.error') }}",
                            "{{ __('common.request_failed') }}",
                            "error"
                        );
                    });
                },
                allowOutsideClick: () => !Swal.isLoading()
            });
        });


        $(document).on('click', '#addinitimg', function() {
            const uniqueId = Math.floor(Math.random() * 100000);
            const fileName = 'imgUpload_inj[]';

            const html = `
                    <div class="col-md-11 imgnum${uniqueId} mb-3">
                        <div class="file-upload-card position-relative">
                            <!-- File Input -->
                            <div class="file-input-wrapper">
                                <input type="file" class="imgUpload d-none"
                                    accept="image/png, image/jpeg"
                                    name="${fileName}"
                                    id="imgUpload_${uniqueId}">
                                <label for="imgUpload_${uniqueId}" class="file-upload-label">
                                    <i class="fas fa-cloud-upload-alt upload-icon"></i>
                                    <span class="upload-text">{{ __('audit.click_upload_image') }}</span>
                                    <small class="file-requirements">{{ __('audit.png_jpg_max') }}</small>
                                </label>
                            </div>

                            <!-- Remove Button -->
                            <button type="button" class="removenewimageset btn btn-sm btn-danger position-absolute top-0 end-0 m-1"
                                data-delid="${uniqueId}" title="{{ __('common.remove_section') }}">
                                <i class="fas fa-times"></i>
                            </button>

                            <!-- Preview Container -->
                            <div class="image-preview mt-2"></div>
                        </div>
                    </div>
                `;

            $('.uploadinj').append(html);
        });

        $(document).on('click', '.removenewimageset', function() {
            $(this).closest('.col-md-11').remove();
        });

        $(document).on('change', '.imgUpload', function() {
            var input = this;
            var previewContainer = $(this).closest('.file-upload-card').find('.image-preview');

            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    previewContainer.html('');
                    if (input.files[0].type.match('image.*')) {
                        previewContainer.html(
                            `<img src="${e.target.result}" class="img-thumbnail" style="width: 100%; height: 100px; object-fit: cover;">`
                        );
                    } else {
                        previewContainer.html('<p class="text-danger">{{ __("audit.selected_file_not_image") }}</p>');
                    }
                };
                reader.readAsDataURL(input.files[0]);
            }
        });

        document.addEventListener('change', function(e) {
            if (e.target.classList.contains('table-upload-input')) {
                const fileName = e.target.files[0] ? e.target.files[0].name : "{{ __('audit.no_file_chosen') }}";
                const container = e.target.closest('.table-file-upload');
                if (container) {
                    container.querySelector('.table-file-name').textContent = fileName;
                    if (e.target.files && e.target.files[0]) {
                        const reader = new FileReader();
                        const previewContainer = container.querySelector('.table-image-preview');
                        reader.onload = function(event) {
                            previewContainer.innerHTML =
                                `<img src="${event.target.result}" class="img-thumbnail">`;
                        };
                        reader.readAsDataURL(e.target.files[0]);
                    }
                }
            }
        });

        $(document).ready(function() {

            function clearErrors() {
                $(".error-msg").remove();
                $(".is-invalid").removeClass("is-invalid");
            }

            function showError(input, message) {
                let $input = $(input);

                $input.addClass("is-invalid");

                if ($input.hasClass("select2")) {
                    let select2Container = $input.next('.select2-container');
                    select2Container.after(`<span class="text-danger error-msg d-block">${message}</span>`);
                }
                else if ($input.closest(".form-group").length > 0) {
                    $input.closest(".form-group").append(
                        `<span class="text-danger error-msg d-block">${message}</span>`
                    );
                }
                else {
                    $input.after(`<span class="text-danger error-msg d-block">${message}</span>`);
                }
            }

            function scrollToFirstError() {
                let firstError = $(".is-invalid").first();
                if (firstError.length > 0) {
                    $("html, body").animate({
                            scrollTop: firstError.offset().top - 100
                        },
                        500
                    );
                    firstError.focus();
                }
            }

            function validateForm(isDraft = false) {
                clearErrors();
                let isValid = true;
                let correctiveAction = $("input[name='checkaccOptin']:checked").val();
                if (!correctiveAction) {
                    showError(
                        $("input[name='checkaccOptin']").last().parent(),
                        "{{ __('audit.select_yes_no') }}"
                    );
                    scrollToFirstError();
                    return false;
                }

                if (isDraft) return true;
                if (correctiveAction == "1") {
                    $("#capabody tr").each(function() {
                        let desc = $(this).find("textarea[name*='[desc]']");
                        if (desc.length && !desc.val().trim()) {
                            showError(desc, "{{ __('common.des_req') }}");
                            isValid = false;
                        }

                        let sendAtar = $(this).find(".send-atar-checkbox").is(":checked");
                        if (sendAtar) {
                            let actionBy = $(this).find(".action_by");
                            let targetDate = $(this).find(".target_date");

                            if (actionBy.length && !actionBy.val()) {
                                showError(actionBy, "{{ __('audit.action_by_required') }}");
                                isValid = false;
                            }
                            if (targetDate.length && !targetDate.val().trim()) {
                                showError(targetDate, "{{ __('common.target_date_required') }}");
                                isValid = false;
                            }
                        }
                    });
                }
                $("#con_imp tr").each(function() {
                    let desc = $(this).find("textarea[name*='[desc]']");
                    let actionBy = $(this).find("select[name*='[imp_action_by]']");
                    if (desc.length && !desc.val().trim()) {
                        showError(desc, "{{ __('common.des_req') }}");
                        isValid = false;
                    }
                    if (actionBy.length && !actionBy.val()) {
                        showError(actionBy, "{{ __('audit.action_by_required') }}");
                        isValid = false;
                    }
                });
                $("#fol_act tr").each(function() {
                    let desc = $(this).find("textarea[name*='[desc]']");
                    let actionBy = $(this).find("select[name*='[follow_action_by]']");
                    if (desc.length && !desc.val().trim()) {
                        showError(desc, "{{ __('common.des_req') }}");
                        isValid = false;
                    }
                    if (actionBy.length && !actionBy.val()) {
                        showError(actionBy, "{{ __('audit.action_by_required') }}");
                        isValid = false;
                    }
                });
                let overallDesc = $("textarea[name='overall[desc]']");
                if (overallDesc.length && !overallDesc.val().trim()) {
                    showError(overallDesc, "{{ __('audit.overall_remark_required') }}");
                    isValid = false;
                }

                if (!isValid) scrollToFirstError();
                return isValid;
            }

            $(document).off("click", ".submit-buttons");

            $(document).on("click", ".submit-buttons", function(e) {

                e.preventDefault();

                let btn = $(this);

                clearErrors();

                let isDraft = btn.val() == "1";

                let isValid;

                if (isDraft) {
                    isValid = validateForm(true);
                    $("#action_type").val(1);
                } else {
                    isValid = validateForm(false);
                    $("#action_type").val(2);
                }

                if (!isValid) {
                    e.stopImmediatePropagation();
                    return;
                }

                Swal.fire({
                    title: "{{ __('common.are_you_sure') }}",
                    text: isDraft ? "{{ __('audit.save_as_draft') }}" : "{{ __('audit.submit_confirm') }}",
                    icon: "question",
                    showCancelButton: true,
                    confirmButtonColor: '#0cac1a',
                    cancelButtonColor: '#d33',
                    confirmButtonText: "{{ __('common.yes') }}",
                    cancelButtonText: "{{ __('common.no') }}"
                }).then((result) => {

                    if (result.isConfirmed) {

                        $("#observationadd")[0].submit();
                    }
                });
            });

        });
    </script>
@endpush
