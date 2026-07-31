@extends('admin.layouts.admin')
@section('title', __('project.mark_att'))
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
    <div class="clearfix"></div>
    <div class="content-body  default-height">
        <div class="container-fluid main-content">
            <!-- row -->
            <div class="row">
                <div class="col-12">
                    <div class="col-12">
                        <div class="card mb-2 p-2">
                            <div class="d-flex justify-content-between align-items-center">
                                <h4>{{ __('project.mark_att') }}</h4>
                                <x-button-back href="{{ admin_url('meeting/list') }}"></x-button-back>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-body ">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="card p-3">
                                            <div class="card-header m-0 "
                                                style="background: #203669 !important;padding:10px;color:#ffffff;">
                                                <b>{{ __('common.basic_detail') }}</b></div>
                                            <div class="card-body p-0">
                                                <div class="table-responsive">
                                                    <table class="table table-bordered"
                                                        style="width: 100%; margin-bottom: 0;">
                                                        <tbody>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;"><b>Meeting ID</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ $MeetingData->meeting_unique_id }}
                                                                </td>
                                                                <td style="width: 20%; text-align: left;"><b>Reporter
                                                                        Name</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ $MeetingData->reporter_name }}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;"><b>Reporter's
                                                                        Designation</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ $MeetingData->designation }}
                                                                </td>
                                                                <td style="width: 20%; text-align: left;"><b>Created Date
                                                                        and Time
                                                                        Name</b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ $MeetingData->created_date_time }}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;"><b>Plant
                                                                        Name</b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ $unitList->unit_name }}
                                                                </td>
                                                                <td style="width: 20%; text-align: left;"><b>Location
                                                                        Name</b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ $locationList->location_name }}
                                                                </td>

                                                            </tr>
                                                            <td style="width: 20%; text-align: left;"><b>Department</b></td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                {{ $Departmentlist->department_name }}
                                                            </td>
                                                            @php
                                                                $selectedEmployee = explode(',', $MeetingData->emplist);
                                                            @endphp

                                                            <td style="width: 20%; text-align: left;"><b>Employee List</b>
                                                            </td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                {{ $employeelist->pluck('emp_name')->implode(', ') }}
                                                            </td>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;"><b>Start Date</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ Displaydateformat($MeetingData->sdate) }}
                                                                </td>
                                                                <td style="width: 20%; text-align: left;"><b>End Date</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ Displaydateformat($MeetingData->edate) }}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;"><b>Start Time</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ $MeetingData->meetingstarttime }}
                                                                </td>
                                                                <td style="width: 20%; text-align: left;"><b>End Time</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ $MeetingData->meetingendtime }}
                                                                </td>

                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;"><b>Start Time</b>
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
                                    </div>
                                    <form class="attendence" action="{{ admin_url('meeting/attendence/submit') }}"
                                        method="POST">
                                        @csrf
                                        <div class="col-12">
                                            <div class="card p-3">
                                                <div class="card-header m-0"
                                                    style="background: #203669 !important; padding: 10px; color: #ffffff;">
                                                    <b>Attendance Details</b>
                                                </div>
                                                <div class="card-body">
                                                    <div class="row viewpage">
                                                        <div class="col-12 table-responsive">
                                                            <table class="table table-bordered"
                                                                style="width: 100%; margin-bottom: 0;">
                                                                <thead>
                                                                    <tr>
                                                                        <th>S.No</th>
                                                                        <th>Employee Id</th>
                                                                        <th>Employee Name</th>
                                                                        <th>Attendance (Present / Absent)</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    @if (!empty($attendanceData['data']) && count($attendanceData['data']) > 0)
                                                                        @foreach ($attendanceData['data'] as $index => $data)
                                                                            <tr>
                                                                                <td>{{ intval($index) + 1 }}</td>
                                                                                <td>{{ $data->login_employee_id }}</td>
                                                                                <td>{{ $data->emp_name }}</td>

                                                                                <td style="width:25%">
                                                                                    <div class="d-flex flex-column">
                                                                                        <select name="attendances[]"
                                                                                            id="attendance_{{ $index }}"
                                                                                            class="form-control single-select"
                                                                                            required>
                                                                                            @foreach (ATTENDANCE_OPTIONS as $value => $label)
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
                                                                            <td colspan="5" class="text-center">No
                                                                                records
                                                                                found.</td>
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

                                            <button type="button" id="drafted" attr_drft="0" class="btn btn-info">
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
    @stop
    @push('script')
        <script type="text/javascript">
            $(document).ready(function() {

                $("#drafted").on("click", function(e) {
                    e.preventDefault();
                    $("#action_type").val(0);
                    $(".attendence").submit();
                });

                $(".submit-buttons").on("click", function(e) {
                    e.preventDefault();

                    let isValid = true;
                    $("span.error").text('');

                    $("span.error").text('');

                    $("select[name='attendances[]']").each(function(index) {
                        let selectedValue = $(this).val();
                        if (selectedValue == 'P') {
                            isValid = false;
                            $("#attendance_error_" + index).text("Attendance is required");
                        }
                    });

                    if (isValid) {
                        $("#action_type").val(1);
                        $(".attendence").submit();
                    }
                });

            });
        </script>
    @endpush
