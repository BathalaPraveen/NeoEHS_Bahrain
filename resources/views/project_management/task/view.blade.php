@extends('admin.layouts.layout')
@section('title', __('project.task_view'))
@section('pageurl', admin_url('project_management/task/list'))
@push('style')
    <style>
        .table td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: center;
        }

        #atar_final_tar_date_time:disabled,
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

        .btn.btn-success.btn-add-small {
            padding: 2px 6px !important;
            font-size: 11px !important;
            line-height: 2 !important;
            height: auto !important;
            min-height: unset !important;
        }

        .btn.btn-success.btn-add-small i {
            font-size: 11px !important;
            line-height: 1 !important;
        }
    </style>
@endpush
@section('content')
    <div class="main-content app-content">
        <div class="container-fluid">
            <div class="card page-breadcrumb d-none d-sm-flex p-2 mb-3">
                <div class="">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 p-0">
                            <li class="breadcrumb-item">
                                <a href="{{ admin_url('home') }}"><i class="bx bx-home-alt"></i></a>
                            </li>
                            <li class="breadcrumb-item" aria-current="page">{{ __('project.project_management') }}</li>
                            <li class="breadcrumb-item active" aria-current="page"><a
                                    href="{{ admin_url('project_management/task/list') }}">{{ __('project.task_list') }}</a>
                            </li>
                            <li class="breadcrumb-item" aria-current="page">{{ __('project.task_view') }}</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <!-- row -->
            <div class="row">
                <div class="col">
                    <div class="card mainCard">
                        <div class="card border-top border-0 border-4 border-primary">
                            <div class="card-body ">
                                <div class="card-header">
                                    <div class="d-lg-flex align-items-center gap-3">
                                        <div class="position-relative">
                                            <h5 class="card-title">{{ __('project.task_view') }}</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <x-button-back
                                                href="{{ admin_url('project_management/task/list') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12">
                                        <div class="card p-3">
                                            <label for="" class="fw-bold p-2 btn-primary" style="font-size:18px;"
                                                id="card-header-box">{{ __('project.project_basic_det') }}</label>
                                            <div class="card-body p-0">
                                                <div class="table-responsive table-bordered">
                                                    <table class="table " style="width: 100%; margin-bottom: 0;">
                                                        <tbody>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>{{ __('project.project_id') }}</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ $Project_data->project_unique_id }}
                                                                </td>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>{{ __('common.reporter_name') }}</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ getUsername($Project_data->reporter_id) }}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>{{ __('common.des_name') }}</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ getDesignationname($Project_data->designation) }}
                                                                </td>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>{{ __('common.created_date_time') }}</b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ Displaydatetimeformat($Project_data->created_date_time) }}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>{{ __('common.company_name') }}</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ getCompanyname($Project_data->company_id) }}
                                                                </td>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>{{ __('common.loc_name') }}</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ getLocationname($Project_data->location_id) }}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>{{ __('common.unit_name') }}
                                                                    </b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ getUnitname($Project_data->plant_id) }}
                                                                </td>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>{{ __('common.dept_name') }}</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ getDepartment($Project_data->department) }}
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card p-3">
                                            <label for="" class="fw-bold p-2 btn-primary" style="font-size:18px;"
                                                id="card-header-box">{{ __('project.project_details') }}</label>
                                            <div class="card-body p-0">
                                                <div class="table-responsive table-bordered">
                                                    <table class="table" style="width: 100%; margin-bottom: 0;">
                                                        <tbody>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>{{ __('common.dept_name') }}</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ implode(', ', array_map(fn($id) => getDepartment($id), explode(',', $Project_data->department_groups))) }}
                                                                </td>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>{{ __('administration.employee_list') }}</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ implode(', ', array_map(fn($id) => getUsername($id), explode(',', $Project_data->team_members))) }}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>{{ __('common.start_date') }}</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ Displaydateformat($Project_data->sdate) }}
                                                                </td>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>{{ __('common.end_date') }}</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ Displaydateformat($Project_data->edate) }}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>{{ __('project.project_description') }}</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td colspan="4" style="width: 25%; text-align: left;">
                                                                    {!! $Project_data->project_description !!}
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card p-3">
                                            <label for="" class="fw-bold p-2 btn-primary" style="font-size:18px;"
                                                id="card-header-box">{{ __('project.task_det') }}</label>
                                            <div class="card-body p-0">
                                                <div class="table-responsive table-bordered">
                                                    <table class="table" style="width: 100%; margin-bottom: 0;">
                                                        <tbody>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>{{ __('common.assign_by') }}</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ getUsername($Task_data->task_reporter_id) }}
                                                                </td>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>{{ __('common.assign_to') }}</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ getUsername($Task_data->assigned_to) }}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>{{ __('project.targetdate') }}</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ Displaydateformat($Task_data->target_date) }}
                                                                </td>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>{{ __('project.title') }}</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ $Task_data->task_title }}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>{{ __('project.title_des') }}</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 75%; text-align: left;" colspan="4">
                                                                    {{ $Task_data->task_description }}
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                        @if ($Task_data->task_status > 1 && $log_data->count() > 0)
                                            <div class="card p-3">
                                                <label for="" class="fw-bold p-2 btn-primary"
                                                    style="font-size:18px;"
                                                    id="card-header-box">{{ __('common.act_log_det') }}</label>
                                                <div class="card-body p-0">
                                                    <div class="table-responsive table-bordered">
                                                        <table class="table">
                                                            <thead>
                                                                <tr>
                                                                    <th
                                                                        style="width: 20%; text-align: center;border: 1px solid #ccc;">
                                                                        {{ __('common.sno') }}</th>
                                                                    <th
                                                                        style="width: 20%; text-align: center;border: 1px solid #ccc;">
                                                                        {{ __('common.act_dec') }}</th>
                                                                    <th
                                                                        style="width: 20%; text-align: center;border: 1px solid #ccc;">
                                                                        {{ __('common.date_time') }}</th>
                                                                    <th
                                                                        style="width: 20%; text-align: center;border: 1px solid #ccc;">
                                                                        {{ __('common.attachments') }}</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @foreach ($log_data as $index => $log)
                                                                    @php
                                                                        $matchingFiles = $image->where(
                                                                            'fk_task_log_id',
                                                                            $log->task_log_id,
                                                                        );
                                                                        $rowSpan = max(1, $matchingFiles->count());
                                                                    @endphp
                                                                    <tr>
                                                                        <td rowspan="{{ $rowSpan }}">
                                                                            {{ $index + 1 }}
                                                                        </td>
                                                                        <td class="text-start"
                                                                            rowspan="{{ $rowSpan }}">
                                                                            {{ $log->task_ca_desc }}
                                                                        </td>
                                                                        <td rowspan="{{ $rowSpan }}">
                                                                            {{ Displaydateformat($log->task_ca_datetime) }}
                                                                        </td>
                                                                        @if ($matchingFiles->count() > 0)
                                                                            @php
                                                                                $firstFile = $matchingFiles->first();
                                                                                $ext = strtolower(
                                                                                    pathinfo(
                                                                                        $firstFile->task_file_path,
                                                                                        PATHINFO_EXTENSION,
                                                                                    ),
                                                                                );
                                                                            @endphp
                                                                            <td>
                                                                                @if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'bmp']))
                                                                                    <img src="{{ asset($firstFile->task_file_path) }}"
                                                                                        class="img-thumbnail"
                                                                                        style="max-width: 100px; max-height: 100px;">
                                                                                @else
                                                                                    <a href="{{ asset($firstFile->task_file_path) }}"
                                                                                        target="_blank">
                                                                                        {{ __('common.view_doc') }}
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
                                                                                    $file->task_file_path,
                                                                                    PATHINFO_EXTENSION,
                                                                                ),
                                                                            );
                                                                        @endphp
                                                                        <tr>
                                                                            <td>
                                                                                @if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'bmp']))
                                                                                    <img src="{{ asset($file->task_file_path) }}"
                                                                                        class="img-thumbnail"
                                                                                        style="max-width: 100px; max-height: 100px;">
                                                                                @else
                                                                                    <a href="{{ asset($file->task_file_path) }}"
                                                                                        target="_blank">
                                                                                        {{ __('common.view_doc') }}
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
                                        @if ($final_log->count() > 0)
                                            <div class="card p-3">
                                                <label for="" class="fw-bold p-2 btn-primary"
                                                    style="font-size:18px;"
                                                    id="card-header-box">{{ __('project.reviewer_approval') }}</label>
                                                <div class="card-body p-0 ">
                                                    @foreach ($final_log as $Plantdata)
                                                        <div class="table-responsive table-bordered">
                                                            <table class="table  mt-2"
                                                                style="width: 100%; margin-bottom: 0;">
                                                                <tbody>
                                                                    <tr>
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>{{ __('common.status') }}</b>
                                                                        </td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td colspan="4" style="text-align: left;">
                                                                            @if ($Plantdata->approval_type_id == 3)
                                                                                <span
                                                                                    class="badge bg-success">{{ __('common.approved') }}</span>
                                                                            @else
                                                                                <span
                                                                                    class="badge bg-danger">{{ __('common.rejected') }}</span>
                                                                            @endif
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>{{ __('common.app_rej_DT') }}</b>
                                                                        </td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;">
                                                                            {{ Displaydatetimeformat($Plantdata->task_ca_datetime) ?? '-' }}
                                                                        </td>
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>{{ __('common.app_rej_by') }}</b>
                                                                        </td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;">
                                                                            {{ getUsername($Plantdata->fk_task_assigner_login_id) ?? '-' }}
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>{{ __('common.ca_com_by') }}</b>
                                                                        </td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;">
                                                                            @php
                                                                                $caLogEntry = $log_data[$loop->index] ?? $log_data->last();
                                                                            @endphp
                                                                            {{ $caLogEntry ? getUsername($caLogEntry->fk_task_assigner_login_id) : (getUsername($Task_data->assigned_to) ?? '-') }}
                                                                        </td>
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>{{ $Plantdata->approval_type_id == 4 ? __('common.rej_for_res') : __('common.app_res') }}</b>
                                                                        </td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;">
                                                                            {{ $Plantdata->task_ca_desc }}
                                                                        </td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endif
                                        @if (isset($verifier_log) && $verifier_log->count() > 0)
                                            <div class="card p-3">
                                                <label for="" class="fw-bold p-2 btn-primary"
                                                    style="font-size:18px;"
                                                    id="card-header-box">{{ __('project.verifier_approval') }}</label>
                                                <div class="card-body p-0 ">
                                                    @foreach ($verifier_log as $VLog)
                                                        <div class="table-responsive table-bordered">
                                                            <table class="table mt-2" style="width: 100%; margin-bottom: 0;">
                                                                <tbody>
                                                                    <tr>
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>{{ __('common.status') }}</b>
                                                                        </td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td colspan="4" style="text-align: left;">
                                                                            @if ($VLog->approval_type_id == 6)
                                                                                <span class="badge bg-success">{{ __('common.approved') }}</span>
                                                                            @else
                                                                                <span class="badge bg-danger">{{ __('common.rejected') }}</span>
                                                                            @endif
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>{{ __('common.app_rej_DT') }}</b>
                                                                        </td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;">
                                                                            {{ Displaydatetimeformat($VLog->task_ca_datetime) ?? '-' }}
                                                                        </td>
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>{{ __('common.app_rej_by') }}</b>
                                                                        </td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;">
                                                                            {{ getUsername($VLog->fk_task_assigner_login_id) ?? '-' }}
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>{{ __('project.col_reviewed_by') }}</b>
                                                                        </td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;">
                                                                            @php
                                                                                $revLogEntry = isset($final_log) ? ($final_log->where('approval_type_id', 3)->last() ?? $final_log->last()) : null;
                                                                            @endphp
                                                                            {{ $revLogEntry ? getUsername($revLogEntry->fk_task_assigner_login_id) : '-' }}
                                                                        </td>
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>{{ $VLog->approval_type_id == 5 ? __('common.rej_for_res') : __('common.app_res') }}</b>
                                                                        </td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;">
                                                                            {{ $VLog->task_ca_desc }}
                                                                        </td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endif
                                        @if (isset($approver_log) && $approver_log->count() > 0)
                                            <div class="card p-3">
                                                <label for="" class="fw-bold p-2 btn-primary"
                                                    style="font-size:18px;"
                                                    id="card-header-box">{{ __('project.approver_approval') }}</label>
                                                <div class="card-body p-0 ">
                                                    @foreach ($approver_log as $ALog)
                                                        <div class="table-responsive table-bordered">
                                                            <table class="table mt-2" style="width: 100%; margin-bottom: 0;">
                                                                <tbody>
                                                                    <tr>
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>{{ __('common.status') }}</b>
                                                                        </td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td colspan="4" style="text-align: left;">
                                                                            @if ($ALog->approval_type_id == 8)
                                                                                <span class="badge bg-success">{{ __('common.approved') }}</span>
                                                                            @else
                                                                                <span class="badge bg-danger">{{ __('common.rejected') }}</span>
                                                                            @endif
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>{{ __('common.app_rej_DT') }}</b>
                                                                        </td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;">
                                                                            {{ Displaydatetimeformat($ALog->task_ca_datetime) ?? '-' }}
                                                                        </td>
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>{{ __('common.app_rej_by') }}</b>
                                                                        </td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;">
                                                                            {{ getUsername($ALog->fk_task_assigner_login_id) ?? '-' }}
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>{{ __('project.col_verifier_by') }}</b>
                                                                        </td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;">
                                                                            @php
                                                                                $verLogEntry = isset($verifier_log) ? ($verifier_log->where('approval_type_id', 6)->last() ?? $verifier_log->last()) : null;
                                                                            @endphp
                                                                            {{ $verLogEntry ? getUsername($verLogEntry->fk_task_assigner_login_id) : '-' }}
                                                                        </td>
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>{{ $ALog->approval_type_id == 7 ? __('common.rej_for_res') : __('common.app_res') }}</b>
                                                                        </td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;">
                                                                            {{ $ALog->task_ca_desc }}
                                                                        </td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endif
                                        @php
                                            $url = '';
                                            $userRoleIds = $userRoleId ?? getUserRoleId($user_id);
                                            $isSupAdmin = !empty(array_intersect($userRoleIds, $atarPermission['view_supadmin']));
                                            $canReviewer = in_array($Task_data->task_status, [5, 10]) && ($isSupAdmin || !empty(array_intersect($userRoleIds, $atarPermission['reviewer'])));
                                            $canVerifier = in_array($Task_data->task_status, [6, 12]) && ($isSupAdmin || !empty(array_intersect($userRoleIds, $atarPermission['verifier'])));
                                            $canApprover = $Task_data->task_status == 11 && ($isSupAdmin || !empty(array_intersect($userRoleIds, $atarPermission['approve'])));
                                            $approvalTitle = $canReviewer
                                                ? __('project.reviewer_approval')
                                                : ($canVerifier ? __('project.verifier_approval') : __('project.approver_approval'));

                                            if (
                                                isset($Task_data) &&
                                                ($Task_data->atar_assign_unit_id == $user_type ||
                                                    !empty($atarPermission['view_ad']))
                                            ) {
                                                if (in_array($Task_data->task_status, [4, 7])) {
                                                    $url = 'project_management/task/saveCADetails';
                                                } elseif (in_array($Task_data->task_status, [5, 10])) {
                                                    $url = 'project_management/task/saveReviewerApprove';
                                                } elseif (in_array($Task_data->task_status, [6, 12])) {
                                                    $url = 'project_management/task/saveVerifierApprove';
                                                } elseif ($Task_data->task_status == 11) {
                                                    $url = 'project_management/task/saveApproverApprove';
                                                } elseif ($Task_data->task_status == 8) {
                                                    $url = 'project_management/task/saveReassignDetails';
                                                }
                                            }
                                        @endphp
                                        <form method="POST" id="projectTaskView" action="{{ admin_url($url) }}"
                                            enctype="multipart/form-data">
                                            @csrf
                                            @if (
                                                in_array($Task_data->task_status, [4, 7]) &&
                                                    (in_array((int) $user_type, $atarPermission['view_supadmin']) ||
                                                        (isset($Task_data->assigned_to) && $Task_data->assigned_to == $user_id)))
                                                <div class="card p-3">
                                                    <label for="" class="fw-bold p-2 btn-primary"
                                                        style="font-size:18px;"
                                                        id="card-header-box">{{ __('common.action_taken') }}</label>
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <input type="hidden" id="task_id" name="task_id"
                                                                value="{{ $Task_data->task_id }}">
                                                            <input type="hidden" id="project_id" name="project_id"
                                                                value="{{ $Task_data->fk_project_id }}">
                                                            <input type="hidden" id="task_reporter_id"
                                                                name="task_reporter_id"
                                                                value="{{ $Task_data->task_reporter_id }}">
                                                            <input type="hidden" id="user_id" name="user_id"
                                                                value="{{ $user_id }}">
                                                            <input type="hidden" id="role_id" name="role_id"
                                                                value="{{ $user->role }}">
                                                            <input type="hidden" id="designation_id"
                                                                name="designation_id"
                                                                value="{{ $user->designation_id }}">
                                                            <input type="hidden" name="datetime"
                                                                value="{{ Displaydatetimeformat(date: now()) }}" />
                                                            <div class="col-md-12">
                                                                <div class="form-group form-input">
                                                                    <label
                                                                        class="form-label require">{{ __('common.description') }}</label>
                                                                    <textarea id="assigner_desc" class="form-control" placeholder="{{ __('common.enter_description') }}" name='assigner_desc'
                                                                        rows="4" cols="4"></textarea>
                                                                    <span class="text-danger assigner_desc_error"
                                                                        style="font-size: 12px;"></span>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-12 mt-2 float-end">
                                                                <span
                                                                    class="btn btn-success float-end addMorcerti btn-add-small"><i
                                                                        class="fa fa-plus-square">{{ __('common.addmore') }}</i></span>
                                                            </div>
                                                            <div class="col-md-12 competency-details">
                                                                <div class="row">
                                                                    <div class="col-md-4 mt-2">
                                                                        <label
                                                                            class="mb-2">{{ __('common.upload') }}</label>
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
                                                                                            accept="
        application/pdf,
        application/msword,
        application/vnd.openxmlformats-officedocument.wordprocessingml.document,
        application/vnd.ms-excel,
        application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,
        image/jpeg,
        image/jpg,
        image/png
    "><br>
                                                                                        <p class="mini-txt">
                                                                                            {{ __('common.doc_limit') }}
                                                                                        </p>
                                                                                </div>
                                                                            </div>
                                                                            <span class="error fileuploaderror"></span>
                                                                        </div><br>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="submit-button text-center" style="text-align: right;">
                                                    <x-button-submit class="submit"></x-button-submit>
                                                </div>
                                            @endif
                                            @if ($canReviewer || $canVerifier || $canApprover)
                                                <div class="card p-3">
                                                    <label for="" class="fw-bold p-2 btn-primary"
                                                        style="font-size:18px;"
                                                        id="card-header-box">{{ $approvalTitle }}</label>
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <div class="col-md-4">
                                                                <div class="form-group form-input">
                                                                    <label
                                                                        class="form-label">{{ __('common.name') }}</label>
                                                                    <input type="text" readonly name="so_name"
                                                                        id='so_name' class="form-control"
                                                                        value="{{ getUsername($user_id) }}">
                                                                </div>
                                                                <input type="hidden" id="user_id" name="user_id"
                                                                    value="{{ $user_id }}">
                                                                <input type="hidden" id="role_id" name="role_id"
                                                                    value="{{ $user->role }}">
                                                                <input type="hidden" id="task_id" name="task_id"
                                                                    value="{{ $Task_data->task_id }}">
                                                                <input type="hidden" id="project_id" name="project_id"
                                                                    value="{{ $Task_data->fk_project_id }}">
                                                                <input type="hidden" id="plan_id" name="plan_id"
                                                                    value="{{ $Task_data->task_loc_id }}">
                                                                <input type="hidden" id="designation_id"
                                                                    name="designation_id"
                                                                    value="{{ $user->designation_id }}">
                                                                <input type="hidden" name="datetime"
                                                                    value="{{ Displaydatetimeformat(now()) }}" />
                                                                <input type="hidden" id="fk_assiner_login_id"
                                                                    name="fk_assiner_login_id"
                                                                    value="{{ $Task_data->task_reporter_id }}">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group form-input">
                                                                    <label
                                                                        class="form-label">{{ __('common.des_name') }}</label>
                                                                    <input type="text" readonly name="desg_name"
                                                                        id='desg_name' class="form-control"
                                                                        value="{{ getDesignationname($user->designation_id) }}">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group form-input">
                                                                    <label
                                                                        class="form-label">{{ __('common.date_time') }}</label>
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
                                                                    <textarea id="task_plant_hd_approve_res" class="form-control" name='task_plant_hd_approve_res' rows="4"
                                                                        cols="4"></textarea>
                                                                    <span class="text-danger task_plant_hd_approve_res"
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
                                                (in_array((int) $user_type, $atarPermission['view_ad']) ||
                                                    in_array((int) $user_type, $atarPermission['view_supadmin'])) &&
                                                    $Task_data->task_status == 8)
                                                <div class="card p-3">
                                                    <label for="" class="fw-bold p-2 btn-primary"
                                                        style="font-size:18px;"
                                                        id="card-header-box">{{ __('project.task_det') }}</label>
                                                    <div>
                                                        <div class="row g-3 rounded m-2 my-1 p-2 pb-4" id="stock-section">
                                                            <div class="position-relative border p-3 mb-3 rounded addmoreform1 task-box"
                                                                data-id="{{ $Task_data->task_id }}">
                                                                <input type="hidden" name="task_id" id="task_id"
                                                                    value="{{ $Task_data->task_id }}">
                                                                <div class="row task-row">
                                                                    <div class="col-md-3">
                                                                        <div class="form-group form-input">
                                                                            <label
                                                                                class="form-label require">{{ __('project.title') }}</label>
                                                                            <input type="text" name="title"
                                                                                id="title" class="form-control"
                                                                                placeholder="{{ __('project.title') }}"
                                                                                value="{{ $Task_data->task_title }}">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-3 mt">
                                                                        <div class="form-group form-input">
                                                                            <label
                                                                                class="form-label require">{{ __('project.task_det') }}</label>
                                                                            <input type="text" name="task_details"
                                                                                id="task_details" class="form-control"
                                                                                placeholder="{{ __('project.enter_task_details') }}"
                                                                                value="{{ $Task_data->task_description }}">
                                                                        </div>
                                                                    </div>
                                                                    @php
                                                                        $teamMembers = explode(
                                                                            ',',
                                                                            $Project_data->team_members ?? '',
                                                                        );
                                                                    @endphp
                                                                    <div class="col-md-3">
                                                                        <div class="form-group form-input">
                                                                            <label
                                                                                class="form-label require">{{ __('common.assign_to') }}</label>
                                                                            <select name="assigned_to"
                                                                                class="form-control select2 assigned_to"
                                                                                style="width: 100%">
                                                                                <option value="">
                                                                                    {{ __('common.select_emp') }}
                                                                                </option>
                                                                                @foreach ($allemployee->whereIn('user_id', $teamMembers) as $value)
                                                                                    <option value="{{ $value->user_id }}"
                                                                                        selected>
                                                                                        {{ $value->emp_name }}
                                                                                    </option>
                                                                                @endforeach
                                                                            </select>
                                                                            <span class="text-danger cont_company_error"
                                                                                style="font-size: 12px;"></span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-3">
                                                                        <div class="form-group form-input">
                                                                            <label
                                                                                class="form-label require">{{ __('common.target_date') }}</label>
                                                                            <input type="date" name="target_date"
                                                                                class="form-control target-date"
                                                                                value="{{ $Task_data->target_date }}">
                                                                        </div>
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
               <span class="float-right removeCertinew "><i class="fa fa-trash text-danger" style="color:red!important;cursor:pointer;"></i></span>
                <div class="form-group form-input">
                    <div class="fileinput fileinput-new" data-provides="fileinput">
                        <div class="fileinput-preview img-thumbnail" data-trigger="fileinput" style="width: 200px; height: 150px;">
                            <img src="{{ asset('assets/images/photo.png') }}" />
                        </div>
                        <div style="margin-right: 5px;">
                            <span class="btn-file" style="display: inline-block;">
                                <span class="btn btn-sm btn-primary fileinput-new">{{ __('common.upload_attachment') }}</span>
                                <span class="btn btn-sm btn-warning fileinput-exists">{{ __('project.change') }}</span>
                                <input type="file" name="useeafterfix[]" class="form-control other_competency_certi" accept="
                                    application/pdf,
                                    application/msword,
                                    application/vnd.openxmlformats-officedocument.wordprocessingml.document,
                                    application/vnd.ms-excel,
                                    application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,
                                    image/jpeg,
                                    image/jpg,
                                    image/png
                                "><br>
                                <p class="mini-txt">{{ __('common.doc_limit') }}
                                </p>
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
            const today = new Date().toISOString().split('T')[0];
            $(".target-date").attr('min', today);
            $('#projectTaskView').validate({
                ignore: [],
                rules: {
                    title: {
                        required: true,
                    },
                    task_details: {
                        required: true,
                    },
                    assigned_to: {
                        required: true,
                    },
                    target_date: {
                        required: true,
                    },
                    assigner_desc: {
                        required: true,
                        minlength: 3,
                        maxlength: 255,
                        normalizer: function(value) {
                            return $.trim(value);
                        }
                    },
                    task_plant_hd_approve_res: {
                        required: true,
                        minlength: 3,
                        maxlength: 255,
                        normalizer: function(value) {
                            return $.trim(value);
                        }
                    },
                },
                messages: {
                    title: {
                        required: "{{ __('project.task_title_req') }}",
                    },
                    task_details: {
                        required: "{{ __('project.task_des_req') }}",
                    },
                    assigned_to: {
                        required: "{{ __('project.emp_req') }}",
                    },
                    target_date: {
                        required: "{{ __('project.target_req') }}",
                    },
                    assigner_desc: {
                        required: "{{ __('project.des_req') }}",
                        minlength: "{{ __('common.minchar') }}",
                        maxlength: "{{ __('common.maxchar') }}",
                    },
                    task_plant_hd_approve_res: {
                        required: "{{ __('common.res_req') }}",
                        minlength: "{{ __('common.minchar') }}",
                        maxlength: "{{ __('common.maxchar') }}",
                    },
                },
                errorElement: 'span',
                errorPlacement: function(error, element) {
                    error.addClass('invalid-feedback');
                    if (element.closest('.form-input').length) {
                        element.closest('.form-input').append(error);
                    } else {
                        element.after(error);
                    }
                },
                highlight: function(element, errorClass, validClass) {
                    $(element).addClass('is-invalid');
                },
                unhighlight: function(element, errorClass, validClass) {
                    $(element).removeClass('is-invalid');
                },
                submitHandler: function(form) {
                    form.submit();
                }
            });
            $('#atar_hsse_date').datepicker({
                autoclose: true,
                startDate: new Date(),
                format: 'dd-mm-yyyy'
            });
            $('.status_post').hide();

            function toggleStatusFields(statusVal) {
                if (statusVal === '4') {
                    $('.status_post').slideDown();
                    if ($.validator && $('#atar_assign_unit_id').length) {
                        $('#atar_assign_unit_id').rules('add', {
                            required: true,
                            messages: {
                                required: "{{ __('common.dep_head_req') }}"
                            }
                        });
                        $('#atar_hsse_date').rules('add', {
                            required: true,
                            messages: {
                                required: "{{ __('project.target_req') }}"
                            }
                        });
                    }
                } else {
                    $('.status_post').slideUp();
                    if ($.validator && $('#atar_assign_unit_id').length) {
                        $('#atar_assign_unit_id').rules('remove');
                        $('#atar_hsse_date').rules('remove');
                    }
                }
            }
            toggleStatusFields($('#atar_app_statusS').val());
            $('#atar_app_statusS').on('change', function() {
                toggleStatusFields($(this).val());
            });
        });
    </script>
@endpush
