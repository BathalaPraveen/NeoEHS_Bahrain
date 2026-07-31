@extends('admin.layouts.layout')
@section('title', __('safety_meeting.mark_attendance'))
@section('pageurl', admin_url('meeting/list'))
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
                            <li class="breadcrumb-item" aria-current="page">{{ __('safety_meeting.safety_meeting') }}</li>
                            <li class="breadcrumb-item" aria-current="page"><a
                                    href="{{ admin_url('meeting/list') }}">{{ __('safety_meeting.safety_meeting_list') }}</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">
                                {{ __('safety_meeting.mark_attendance') }}</li>
                        </ol>
                    </nav>
                </div>

            </div>
            <div class="row">
                <div class="col">
                    <div class="card mainCard">
                        <div class="card border-top border-0 border-4 border-primary">

                            <div class="card-body">
                                <div class="card-header">
                                    <div class="d-lg-flex align-items-center gap-3">

                                        <div class="position-relative">
                                            <h5 class="card-title">{{ __('safety_meeting.mark_attendance') }}</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <x-button-back href="{{ admin_url('meeting/list') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <hr />
                                <div class="col-12">
                                    <div class="card p-3">
                                        <div class="container-bg p-9">
                                            <h5>{{ __('common.basic_detail') }}</h5>
                                        </div>
                                        <div class="card-body p-0">
                                            <div class="table-responsive table-bordered">
                                                <table class="table" style="width: 100%; margin-bottom: 0;">
                                                    <tbody>
                                                        <tr>
                                                            <td style="width: 20%; text-align: left;">
                                                                <b>{{ __('safety_meeting.meeting_id') }}</b>
                                                            </td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                {{ $MeetingData->meeting_unique_id }}
                                                            </td>
                                                            <td style="width: 20%; text-align: left;">
                                                                <b>{{ __('safety_meeting.reporter_name') }}</b>
                                                            </td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                {{ getUsername($MeetingData->reporter_id) }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td style="width: 20%; text-align: left;">
                                                                <b>{{ __('safety_meeting.reporter_designation') }}</b>
                                                            </td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                {{ getDesignationname($MeetingData->designation) }}
                                                            </td>
                                                            <td style="width: 20%; text-align: left;">
                                                                <b>{{ __('safety_meeting.created_date_time') }}</b></td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                {{ Displaydatetimeformat($MeetingData->created_date_time) }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td style="width: 20%; text-align: left;">
                                                                <b>{{ __('common.company_name') }}</b>
                                                            </td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                {{ getCompanyname($MeetingData->company_id) }}
                                                            </td>
                                                            <td style="width: 20%; text-align: left;">
                                                                <b>{{ __('common.loc_name') }}</b>
                                                            </td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                {{ getLocationname($MeetingData->location_id) }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td style="width: 20%; text-align: left;">
                                                                <b>{{ __('common.unit_name') }}
                                                                </b>
                                                            </td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                {{ getUnitname($MeetingData->plant_id) }}
                                                            </td>
                                                            <td style="width: 20%; text-align: left;">
                                                                <b>{{ __('common.dept_name') }}</b>
                                                            </td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                {{ getDepartment($MeetingData->department) }}
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card p-3">
                                        <div class="container-bg p-9">
                                            <h5>{{ __('safety_meeting.meeting_details') }}</h5>
                                        </div>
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
                                                                {{ implode(', ', array_map(fn($id) => getDepartment($id), explode(',', $MeetingData->department_group))) }}
                                                            </td>
                                                            <td style="width: 20%; text-align: left;">
                                                                <b>{{ __('safety_meeting.employee_list') }}</b>
                                                            </td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                {{ implode(', ', array_map(fn($id) => getUsername($id), explode(',', $MeetingData->emplist))) }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td style="width: 20%; text-align: left;">
                                                                <b>{{ __('common.start_date') }}</b>
                                                            </td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                {{ Displaydateformat($MeetingData->sdate) }}
                                                            </td>
                                                            <td style="width: 20%; text-align: left;">
                                                                <b>{{ __('common.end_date') }}</b>
                                                            </td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                {{ Displaydateformat($MeetingData->edate) }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td style="width: 20%; text-align: left;">
                                                                <b>{{ __('safety_meeting.start_time') }}</b>
                                                            </td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                {{ Displaytimeformat($MeetingData->meetingstarttime) }}
                                                            </td>
                                                            <td style="width: 20%; text-align: left;">
                                                                <b>{{ __('safety_meeting.end_time') }}</b>
                                                            </td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                {{ Displaytimeformat($MeetingData->meetingendtime) }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td style="width: 20%; text-align: left;">
                                                                <b>{{ __('safety_meeting.meeting_agenda') }}</b>
                                                            </td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td colspan="4" style="width: 25%; text-align: left;">
                                                                {!! $MeetingData->meeting_agenda !!}
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <form class="attendence" action="{{ admin_url('meeting/attendence/submit') }}"
                                        method="POST">
                                        @csrf
                                        <div class="col-12">
                                            <div class="card p-3">
                                                <div class="container-bg p-9">
                                                    <h5>{{ __('safety_meeting.attendance_details') }}</h5>
                                                </div>
                                                <div class="card-body">
                                                    <div class="row viewpage">
                                                        <div class="col-12 table-responsive">
                                                            <table
                                                                class="table table-bordered text-center align-middle mb-0">
                                                                <thead class="table-light">
                                                                    <tr>
                                                                        <th class="text-center">{{ __('common.sno') }}</th>
                                                                        <th class="text-center">{{ __('common.emp_id') }}
                                                                        </th>
                                                                        <th class="text-center">{{ __('common.emp_name') }}
                                                                        </th>
                                                                        <th class="text-center">
                                                                            {{ __('safety_meeting.attendance_present_absent') }}
                                                                        </th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    @if (!empty($attendanceData['data']) && count($attendanceData['data']) > 0)
                                                                        @foreach ($attendanceData['data'] as $index => $data)
                                                                            <tr>
                                                                                <td>{{ intval($index) + 1 }}</td>
                                                                                <td>{{ $data->emp_id }}</td>
                                                                                <td>{{ $data->emp_name }}</td>

                                                                                <td style="width:25%">
                                                                                    <div class="d-flex flex-column">
                                                                                        <select name="attendances[]"
                                                                                            id="attendance_{{ $index }}"
                                                                                            class="form-control select2"
                                                                                            required>
                                                                                            @foreach ($ATTENDANCE_OPTIONS as $value => $label)
                                                                                                <option
                                                                                                    value="{{ $value }}"
                                                                                                    {{ $data->attendance_status == $value ? 'selected' : '' }}>
                                                                                                    {{ $label }}
                                                                                                </option>
                                                                                            @endforeach
                                                                                        </select>
                                                                                        <input type="hidden"
                                                                                            name="employee_ids[]"
                                                                                            value="{{ $data->login_employee_id }}">
                                                                                        <input type="hidden"
                                                                                            name="employee_names[]"
                                                                                            value="{{ $data->emp_name }}">
                                                                                        <input type="hidden"
                                                                                            name="meeting_id[]"
                                                                                            value="{{ $data->fk_meeting_id }}">

                                                                                        <span class="error text-danger"
                                                                                            id="attendance_error_{{ $index }}"></span>
                                                                                    </div>
                                                                                </td>
                                                                            </tr>
                                                                        @endforeach
                                                                    @else
                                                                        <tr>
                                                                            <td colspan="5" class="text-center">
                                                                                {{ __('safety_meeting.no_records_found') }}
                                                                            </td>
                                                                        </tr>
                                                                    @endif
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="submit-button" style="text-align:center;">
                                            <input type="hidden" name="action_type" id="action_type" value="1">
                                            <x-button-submit class="submit-buttons" attr_sub="1"></x-button-submit>
                                            <button type="button" id="drafted" attr_drft="0"
                                                class="btn btn-info submit-buttons">
                                                {{ __('common.draft') }}
                                            </button>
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
@stop
@push('script')
    <script type="text/javascript">
        $(document).ready(function() {

            // $("#drafted").on("click", function(e) {
            //     e.preventDefault();
            //     $("#action_type").val(0);
            //     $(".attendence").submit();
            // });

            $(document).on("click", "#drafted", function(e) {
                $("#action_type").val(0);
                initializeValidation(true);
                if (!$(".attendence").valid()) {
                    e.preventDefault();
                    e.stopImmediatePropagation();
                    return false;
                }
                $("#action_type").val(0);
                // DO NOTHING → global Swal handles
            });

            $(document).on("click", ".submit-buttons", function(e) {

                let form = $(this).closest("form");
                let isValid = true;

                $("span.error").text('');

                $("select[name='attendances[]']").each(function(index) {

                    let selectedValue = $(this).val();

                    // Adjust based on your values
                    if (!selectedValue || selectedValue === '' || selectedValue === 'P') {
                        isValid = false;
                        $("#attendance_error_" + index).text(
                            "{{ __('safety_meeting.attendance_required') }}");
                    }

                });

                if (!isValid) {
                    e.preventDefault();
                    e.stopImmediatePropagation();
                    return false;
                }

            });

        });
    </script>
@endpush
