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
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>{{ __('machinery.engineer_name') }}</b>
                                                                        </td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;">
                                                                            {{ getUsername($listScheduledata->engineer_name) ?: '-' }}
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>{{ __('machinery.alert_before') }}</b>
                                                                        </td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;">
                                                                            {{ $listScheduledata->alert_before ?: '-' }}
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>{{ __('machinery.alert_before_type') }}</b>
                                                                        </td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;">
                                                                            {{ $warrantyTypes[$listScheduledata->alert_before_type] ?? '-' }}
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>{{ __('machinery.alert_interval') }}</b>
                                                                        </td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;">
                                                                            {{ $listScheduledata->alert_interval ?: '-' }}
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>{{ __('machinery.alert_interval_type') }}</b>
                                                                        </td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;">
                                                                           {{ $warrantyTypes[$listScheduledata->alert_interval_type] ?? '-' }}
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
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>

                                                {{-- @dd($listScheduledata); --}}
                                                @php
                                                    $url = '';
                                                    if (isset($listScheduledata)) {
                                                        if ($listScheduledata->opertional_status == 1) {
                                                            $url = 'machinary/schedule/report/submit';
                                                        } elseif (
                                                            $listScheduledata->opertional_status == 2 ||
                                                            $listScheduledata->opertional_status == 6
                                                        ) {
                                                            $url = 'machinary/schedule/reportupdate';
                                                        } elseif ($listScheduledata->opertional_status == 3) {
                                                            $url = 'machinary/schedule/approve';
                                                        }
                                                    }
                                                    $Permission = PERMIS;
                                                @endphp


                                                @if ($ApprovalLogData->count() > 0)
                                                    <div class="card p-3">
                                                        <div class="container-bg p-9">
                                                            <b>{{ __('common.app_doc') }}</b>
                                                        </div>
                                                        <div class="card-body p-0 ">
                                                            @foreach ($ApprovalLogData as $approvdata)
                                                                <div class="table-responsive table-bordered">
                                                                    <table class="table mt-2"
                                                                        style="width: 100%; margin-bottom: 0;">
                                                                        <tbody>
                                                                            <tr>
                                                                                <td style="width: 20%; text-align: left;">
                                                                                    <b>{{ __('common.status') }}</b>
                                                                                </td>
                                                                                <td style="width: 5%; text-align: center;">
                                                                                    :</td>
                                                                                <td style="width: 25%; text-align: left;">
                                                                                    @if ($approvdata->approval_type_id == 1)
                                                                                        <span
                                                                                            class="badge bg-success">{{ __('common.approved') }}</span>
                                                                                    @else
                                                                                        <span
                                                                                            class="badge bg-danger">{{ __('common.rejected') }}</span>
                                                                                    @endif
                                                                                </td>
                                                                                <td style="width: 20%; text-align: left;">
                                                                                    <b>{{ __('common.app_rej_DT') }}</b>
                                                                                </td>
                                                                                <td style="width: 5%; text-align: center;">
                                                                                    :</td>
                                                                                <td style="width: 25%; text-align: left;">
                                                                                    {{ Displaydatetimeformat($approvdata->fk_uh_datetime) ?? '-' }}
                                                                                </td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td style="width: 20%; text-align: left;">
                                                                                    <b>{{ __('common.app_rej_by') }}</b>
                                                                                </td>
                                                                                <td style="width: 5%; text-align: center;">
                                                                                    :</td>
                                                                                <td style="width: 25%; text-align: left;">
                                                                                    {{ getUsername($approvdata->fk_uh_login_id) ?? '-' }}
                                                                                </td>
                                                                                <td style="width: 20%; text-align: left;">
                                                                                    <b>{{ __('machinery.approver_designation') }}</b>
                                                                                </td>
                                                                                <td style="width: 5%; text-align: center;">
                                                                                    :</td>
                                                                                <td style="width: 25%; text-align: left;">
                                                                                    {{ getDesignationname($approvdata->fk_uh_des_id) ?? '-' }}
                                                                                </td>
                                                                            </tr>
                                                                            @if ($approvdata->approval_type_id == 2)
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
                                                                                        {{ $approvdata->fk_uh_rej_desc }}
                                                                                    </td>
                                                                                </tr>
                                                                            @endif
                                                                            @if ($approvdata->approval_type_id == 1)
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
                                                                                        {{ $approvdata->fk_uh_app_desc }}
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
                                                <div class="basic-form">
                                                    <form method="POST" id="schedule_form"
                                                        action="{{ admin_url($url) }}"enctype="multipart/form-data">
                                                        @csrf
                                                         <input type="hidden" name="engineer" id="engineer"
                                                            value="{{ $listScheduledata->engineer_name}}">
                                                        <input type="hidden" name="reported_by" id="reported_by"
                                                            value="{{ $user_id }}">
                                                        <input type="hidden" name="scheduled_by" id="scheduled_by"
                                                            value="{{ $listScheduledata->reported_by }}">
                                                        <input type="hidden" name="sche_main_id" id="sche_main_id"
                                                            value="{{ $listScheduledata->id }}">
                                                        @if (!empty($ScheduleReportdata) && in_array($listScheduledata->opertional_status, [3, 4, 5, 6]))
                                                            <div class="card p-3">
                                                                <div class="container-bg p-9">
                                                                    <b>{{ __('machinery.spare_parts_details') }}</b>
                                                                </div>
                                                                <div class="card-body p-0">
                                                                    <div class="table-responsive table-bordered">
                                                                        <table class="table"
                                                                            style="width: 100%; margin-bottom: 0;">
                                                                            <tbody>
                                                                                <tr>
                                                                                    <td
                                                                                        style="width: 20%; text-align: left;">
                                                                                        <b>{{ __('machinery.spare_part') }}</b>
                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 5%; text-align: center;">
                                                                                        :</td>
                                                                                    <td
                                                                                        style="width: 25%; text-align: left;">
                                                                                        {{ getSparePart($ScheduleReportdata->spare_part) }}
                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 20%; text-align: left;">
                                                                                        <b>{{ __('common.status') }}</b>
                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 5%; text-align: center;">
                                                                                        :</td>
                                                                                    <td
                                                                                        style="width: 25%; text-align: left;">
                                                                                        {{ strip_tags(getMachScheStatus($listScheduledata->opertional_status)) ?: '-' }}
                                                                                    </td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td
                                                                                        style="width: 20%; text-align: left;">
                                                                                        <b>{{ __('machinery.engineer_name') }}</b>
                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 5%; text-align: center;">
                                                                                        :</td>
                                                                                    <td style="width: 25%; text-align: left;"
                                                                                        colspan="4">
                                                                                        {{ strip_tags(getUsername($ScheduleReportdata->reported_by)) ?: '-' }}
                                                                                </tr>
                                                                                <tr>
                                                                                    <td
                                                                                        style="width: 20%; text-align: left;">
                                                                                        <b>{{ __('common.description') }}</b>
                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 5%; text-align: center;">
                                                                                        :</td>
                                                                                    <td style="width: 25%; text-align: left;"
                                                                                        colspan="4">
                                                                                        {{ strip_tags($ScheduleReportdata->description) ?: '-' }}
                                                                                </tr>
                                                                            </tbody>
                                                                        </table>
                                                                    </div>
                                                                </div>
                                                                </div>
                                                        @endif
                                                        @if (
                                                            ($listScheduledata->engineer_name == $user_id || $user_id == ROLE_SUPERADMIN) &&
                                                                in_array($listScheduledata->opertional_status, [1, 2, 6]))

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
                                                                                    <option value="2"
                                                                                        {{ isset($listScheduledata) && $listScheduledata->opertional_status == 2 ? 'selected' : '' }}>
                                                                                        {{ __('common.in_progress') }}
                                                                                    </option>
                                                                                    <option value="3"
                                                                                        {{ isset($listScheduledata) && $listScheduledata->opertional_status == 3 ? 'selected' : '' }}>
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

                                                @if (
                                                    (in_array((int) $user_type, $Permission['approve']) || in_array((int) $user_type, $Permission['view_supadmin'])) &&
                                                        $listScheduledata->opertional_status == 3)
                                                    <div class="card p-3">
                                                        <div class="container-bg p-9">
                                                            <b> {{ __('common.app_doc') }}</b>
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
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="form-group form-input">
                                                                        <label class="form-label">{{ __('common.designation') }}</label>
                                                                        <input type="text" readonly name="desg_name"
                                                                            id='desg_name' class="form-control"
                                                                            value="{{ getDesignationname($user->designation_id) }}">
                                                                    </div>
                                                                    <input type="hidden" name="desg_id" id="desg_id"
                                                                        value="{{ $user->designation_id }}">
                                                                    <input type="hidden" name="role" id="role"
                                                                        value="{{ $user_type }}">
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="form-group form-input">
                                                                        <label class="form-label">{{ __('common.date_and_time') }}</label>
                                                                        <input type="text" id="planthd_so_datetime"
                                                                            name="planthd_so_datetime"
                                                                            value="{{ Displaydatetimeformat(now()) }}"
                                                                            disabled class="form-control datepicker">
                                                                        <input type="hidden" name="datetime"
                                                                            id="datetime"
                                                                            value="{{ Displaydatetimeformat(now()) }}">
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-12 mt-2">
                                                                    <div class="form-group form-input">
                                                                        <label class="form-label require">{{ __('common.reason') }}</label>
                                                                        <textarea id="approve_des" class="form-control" name='approve_des' rows="4" cols="4"></textarea>
                                                                        <span class="text-danger approve_des"
                                                                            style="font-size: 12px;"></span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                       <div class="form-group m-t-10" style="text-align: center;">
                                                        <div class="col-sm-offset-2 col-sm-12 submit-button">
                                                            <button type="submit" class="btn btn-success submit-buttons" name="approve" value="Approve">
                                                                {{ __('common.approve') }}
                                                            </button>
                                                            <button type="submit" class="btn btn-danger submit-buttons" name="reject" value="Reject">
                                                                {{ __('common.reject') }}
                                                            </button>
                                                        </div>
                                                    </div>
                                                    </div>
                                                @endif
                                                {{-- @dd($ApprovalLogData); --}}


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
    </div>
    </div>
    </div>
@stop
@push('script')
    <script type="text/javascript" nonce="projectcab">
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
                    items: ['TextColor', ]
                }
            ]
        });
        $(document).ready(function() {
            $(document).on('submit', '#schedule_form', function(e) {
                e.preventDefault();
            });
            $('#schedule_form').validate({
                rules: {
                     "spare_part[]": {
                        required: true,
                        minlength: 1
                    },
                    status: {
                        required: true,
                    },
                    approve_des: {
                        required: true,
                        minlength:3,
                        maxlength:255,
                        normalizer: function(value) {
                            return value.replace(/<[^>]*>/g, '').trim();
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
                    approve_des: {
                        required: "{{ __('common.res_req') }}",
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
                    if ($(form).valid()) {
                        form
                            .submit();
                    }
                    return false;
                }
            });
        });
    </script>
@endpush