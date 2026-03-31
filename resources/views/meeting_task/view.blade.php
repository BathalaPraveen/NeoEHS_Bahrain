@extends('admin.layouts.layout')
@section('title', 'View Task')
@section('pageurl', admin_url('meeting/task_list'))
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
            <div class="card page-breadcrumb d-none d-sm-flex p-2 mb-3">
                <div class="">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 p-0">
                            <li class="breadcrumb-item">
                                <a href="{{ admin_url('home') }}"><i class="bx bx-home-alt"></i></a>
                            </li>
                            <li class="breadcrumb-item" aria-current="page">Safety Meeting</li>
                            <li class="breadcrumb-item active" aria-current="page"><a href="{{ admin_url('meeting/task_list') }}">Task List</a></li>
                            <li class="breadcrumb-item" aria-current="page">View Task</li>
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
                                            <h5 class="card-title">View Task</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <x-button-back href="{{ admin_url('meeting/task_list') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    @php
                                        if ($taskData->task_status == 4 || $taskData->task_status == 7) {
                                            $url = 'meeting/actionTaken/submit';
                                        } elseif ($taskData->task_status == 3) {
                                            $url = 'meeting/actionTaken/submit';
                                        } elseif ($taskData->task_status == 8) {
                                            $url = 'meeting/saveReassignDetails';
                                        } else {
                                            $url = 'meeting/task/saveApproveDetails';
                                        }
                                        $user_id = Auth::id();
                                        $user_type = $user->role;
                                    @endphp
                                    <form method="POST" id="actiom_form" action="{{ admin_url($url) }}"
                                        enctype="multipart/form-data">
                                        <div class="col-12">
                                            <div class="card p-3">
                                                <div class="container-bg p-9">
                                                    <h5>Safety Meeting - Basic Details</h5>
                                                </div>
                                                <div class="card-body p-0">
                                                    <div class="table-responsive table-bordered">
                                                        <table class="table " style="width: 100%; margin-bottom: 0;">
                                                            <tbody>
                                                                <tr>
                                                                    <td style="width: 20%; text-align: left;"><b>Meeting
                                                                            ID</b>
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
                                                                        {{ getUsername($MeetingData->reporter_id) }}
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="width: 20%; text-align: left;"><b>Reporter's
                                                                            Designation</b>
                                                                    </td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td style="width: 25%; text-align: left;">
                                                                        {{ getDesignationname($MeetingData->designation) }}
                                                                    </td>
                                                                    <td style="width: 20%; text-align: left;"><b>Created
                                                                            Date and Time</b></td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td style="width: 25%; text-align: left;">
                                                                        {{ Displaydatetimeformat($MeetingData->created_date_time) }}
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="width: 20%; text-align: left;">
                                                                        <b>{{ __('common.company_name') }}</b></td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td style="width: 25%; text-align: left;">
                                                                        {{ getCompanyname($MeetingData->company_id) }}
                                                                    </td>
                                                                    <td style="width: 20%; text-align: left;">
                                                                        <b>{{ __('common.loc_name') }}</b></td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td style="width: 25%; text-align: left;">
                                                                        {{ getLocationname($MeetingData->location_id) }}
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="width: 20%; text-align: left;">
                                                                        <b>{{ __('common.unit_name') }}
                                                                        </b></td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td style="width: 25%; text-align: left;">
                                                                        {{ getUnitname($MeetingData->plant_id) }}
                                                                    </td>
                                                                    <td style="width: 20%; text-align: left;">
                                                                        <b>{{ __('common.dept_name') }}</b></td>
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
                                                    <h5>Meeting Details</h5>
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
                                                                    <td style="width: 20%; text-align: left;"><b>Employee
                                                                            List</b>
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
                                                                    <td style="width: 20%; text-align: left;"><b>End
                                                                            Date</b>
                                                                    </td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td style="width: 25%; text-align: left;">
                                                                        {{ Displaydateformat($MeetingData->edate) }}
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="width: 20%; text-align: left;">
                                                                        <b>Start time</b>
                                                                    </td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td style="width: 25%; text-align: left;">
                                                                        {{ Displaytimeformat($MeetingData->meetingstarttime) }}
                                                                    </td>
                                                                    <td style="width: 20%; text-align: left;">
                                                                        <b>End time</b>
                                                                    </td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td style="width: 25%; text-align: left;">
                                                                        {{ Displaytimeformat($MeetingData->meetingendtime) }}
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="width: 20%; text-align: left;"><b>Meeting
                                                                            Agenda</b>
                                                                    </td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td colspan="4"
                                                                        style="width: 25%; text-align: left;">
                                                                        {!! $MeetingData->meeting_agenda !!}
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card p-3">
                                                <div class="container-bg p-9">
                                                    <h5>Task - Basic Details</h5>
                                                </div>
                                                <div class="card-body p-0">
                                                    <div class="table-responsive table-bordered">
                                                        <table class="table" style="width: 100%; margin-bottom: 0;">
                                                            <tbody>
                                                                <tr>
                                                                    <td style="width: 20%; text-align: left;"><b>Assigned
                                                                            By</b>
                                                                    </td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td style="width: 25%; text-align: left;">
                                                                        {{ getUsername($taskData->task_reporter_id) }}
                                                                    </td>
                                                                    <td style="width: 20%; text-align: left;"><b>Assign
                                                                            To</b>
                                                                    </td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td style="width: 25%; text-align: left;">
                                                                        {{ getUsername($taskData->assigned_to) }}
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="width: 20%; text-align: left;"><b>Target
                                                                            Date</b>
                                                                    </td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td style="width: 25%; text-align: left;">
                                                                        {{ Displaydateformat($taskData->target_date) }}
                                                                    </td>
                                                                    <td style="width: 20%; text-align: left;"><b> Title</b>
                                                                    </td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td style="width: 25%; text-align: left;">
                                                                        {{ $taskData->task_title }}
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="width: 20%; text-align: left;"><b>Task
                                                                            Description</b>
                                                                    </td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td style="width: 75%; text-align: left;"
                                                                        colspan="4">
                                                                        {{ $taskData->task_description }}
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                            @if ($actiontaken_log_data->count() > 0)
                                                <div class="card p-3">
                                                    <div class="container-bg p-9">
                                                        <h5>Action Log Details</h5>
                                                    </div>
                                                    <div class="card-body p-0">
                                                        <div class="table-responsive table-bordered">
                                                            <table class="table ">
                                                                <thead>
                                                                    <tr>
                                                                        <th class="align-middle text-center"
                                                                            style="border:1px solid #ccc">S.No</th>
                                                                        <th class="align-middle text-center"
                                                                            style="border:1px solid #ccc">Action
                                                                            Description
                                                                        </th>
                                                                        <th class="align-middle text-center"
                                                                            style="border:1px solid #ccc">Date</th>
                                                                        <th class="align-middle text-center"
                                                                            style="border:1px solid #ccc">Attachments
                                                                        </th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    @foreach ($actiontaken_log_data as $index => $log)
                                                                        @php
                                                                            $matchingFiles = $image->where(
                                                                                'fk_task_main_id',
                                                                                $log->ca_log_id,
                                                                            );
                                                                            $rowSpan = max(1, $matchingFiles->count());
                                                                        @endphp
                                                                        <tr>
                                                                            <td rowspan="{{ $rowSpan }}">
                                                                                {{ $index + 1 }}
                                                                            </td>
                                                                            <td class="text-start"
                                                                                rowspan="{{ $rowSpan }}">
                                                                                {{ $log->fk_task_ca_desc }}</td>
                                                                            <td rowspan="{{ $rowSpan }}">
                                                                                {{ Displaydateformat($log->fk_task_ca_datetime) }}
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
                                                                                        <img src="{{ asset('/' . $firstFile->task_file_path) }}"
                                                                                            class="img-thumbnail"
                                                                                            style="max-width: 100px; max-height: 100px;">
                                                                                    @else
                                                                                        <a href="{{ asset('/' . $firstFile->task_file_path) }}"
                                                                                            target="_blank">
                                                                                            📄 View Document
                                                                                        </a>
                                                                                    @endif
                                                                                </td>
                                                                            @else
                                                                                <td>No attachments</td>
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
                                                                                            📄 View Document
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
                                            @if ($approval_log_data->isNotEmpty())
                                                <div class="card p-3">
                                                    <div class="container-bg p-9">
                                                        <h5>Approval Log Details</h5>
                                                    </div>
                                                    @foreach ($approval_log_data as $approval)
                                                        <div class="card-body p-0 {{ $loop->first ? '' : 'mt-2' }}">
                                                            <div class="table-responsive table-bordered">
                                                                <table class="table "
                                                                    style="width: 100%; margin-bottom: 0;">
                                                                    <tbody>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>{{ __('common.status') }}</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                @if ($approval->approval_type_id == 1)
                                                                                    <span
                                                                                        class="badge bg-success">Approved</span>
                                                                                @else
                                                                                    <span
                                                                                        class="badge bg-danger">Rejected</span>
                                                                                @endif
                                                                            </td>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>Approved/Rejected Date & Time</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                {{ Displaydatetimeformat($approval->fk_uh_datetime) }}
                                                                                <input type="hidden"
                                                                                    id="supperviser_reporter_id"
                                                                                    name="supperviser_reporter_id"
                                                                                    value="{{ $taskData->task_reporter_id }}">
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>Approved/Rejected By</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                {{ getUsername($approval->fk_uh_login_id) }}
                                                                                <input type="hidden"
                                                                                    id="fk_insp_supervisor_des_id"
                                                                                    name="fk_insp_supervisor_des_id"
                                                                                    value="{{ $taskData->task_reporter_desg_id }}">
                                                                            </td>
                                                                            <td style="width: 20%; text-align: left;"><b>CA
                                                                                    Completed
                                                                                    By</b></td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                {{ getUsername($approval->fk_uh_login_id) }}

                                                                            </td>
                                                                        </tr>
                                                                        @if ($approval->approval_type_id == 2)
                                                                            <tr>
                                                                                <td style="width: 20%; text-align: left;">
                                                                                    <b>Rejected
                                                                                        for Reason</b>
                                                                                </td>
                                                                                <td style="width: 5%; text-align: center;">
                                                                                    :
                                                                                </td>
                                                                                <td style="width: 75%; text-align: left;"
                                                                                    colspan="5">
                                                                                    {{ $approval->fk_uh_app_desc }}
                                                                                </td>
                                                                            </tr>
                                                                        @endif

                                                                        @if ($approval->approval_type_id == 1)
                                                                            <tr>
                                                                                <td style="width: 20%; text-align: left;">
                                                                                    <b>Approved
                                                                                        Reason</b>
                                                                                </td>
                                                                                <td style="width: 5%; text-align: center;">
                                                                                    :
                                                                                </td>
                                                                                <td style="width: 75%; text-align: left;"
                                                                                    colspan="5">
                                                                                    {{ $approval->fk_uh_app_desc }}
                                                                                </td>
                                                                            </tr>
                                                                        @endif
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            @endif
                                            @csrf
                                            @if (
                                                ($taskData->task_status == 4 || $taskData->task_status == 7) &&
                                                    (in_array((int) $user_type, $atarPermission['approve']) || $taskData->assigned_to == $employeeId))
                                                <div class="card p-3">
                                                    <div class="container-bg p-9">
                                                        <h5>Action Taken</h5>
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <input type="hidden" id="task_id" name="task_id"
                                                                value="{{ $taskData->task_id }}">
                                                            <input type="hidden" id="task_reporter_id"
                                                                name="task_reporter_id"
                                                                value="{{ $taskData->task_reporter_id }}">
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
                                                                    <label class="form-label require">Description</label>
                                                                    <textarea id="assigner_desc" class="form-control" placeholder="Enter Description" name='assigner_desc'
                                                                        rows="4" cols="4"></textarea>
                                                                    <span class="text-danger assigner_desc_error"
                                                                        style="font-size: 12px;"></span>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-12 mt-2 float-end">
                                                                <span
                                                                    class="btn btn-success float-end addMorcerti btn-add-small"><i
                                                                        class="fa fa-plus-square"></i> Add
                                                                    More</span>
                                                            </div>
                                                            <div class="col-md-12 competency-details">
                                                                <div class="row">
                                                                    <div class="col-md-4 mt-2">
                                                                        <label class="mb-2">Upload</label>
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
                                                                                            class="btn btn-sm btn-primary fileinput-new">Upload
                                                                                            attachment</span>
                                                                                        <span
                                                                                            class="btn btn-sm btn-warning fileinput-exists">Change</span>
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
                                                                                    <p class="mini-txt">Accepts only PDF, DOC,
                                                                                        DOCX, XLS, XLSX, JPG, JPEG, PNG files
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
                                            @php
                                                $user_id = Auth::id();
                                                $userRoleId = getUserRoleId($user_id);
                                            @endphp
                                            @if ((array_intersect($userRoleId, $atarPermission['approve']) ||
                                                    array_intersect($userRoleId, $atarPermission['view_supadmin'])) && $taskData->task_status == 5)
                                                <div class="card p-3">
                                                    <div class="container-bg p-9">
                                                        <h5>Approve Details</h5>
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="row mb-2">
                                                            <input type="hidden" id="user_id" name="user_id"
                                                                value="{{ $user_id }}">
                                                            <input type="hidden" id="fk_uh_role_id" name="fk_uh_role_id"
                                                                value="{{ $user->role }}">
                                                            <input type="hidden" id="task_id" name="task_id"
                                                                value="{{ $taskData->task_id }}">
                                                            <input type="hidden" id="designation_id"
                                                                name="designation_id"
                                                                value="{{ $user->designation_id }}">
                                                            <input type="hidden" name="datetime"
                                                                value="{{ $currentDateTime }}">
                                                            <input type="hidden" id="fk_uh_login_id"
                                                                name="fk_uh_login_id"
                                                                value="{{ $taskData->created_by }}">
                                                            <div class="col-md-4">
                                                                <div class="form-group form-input">
                                                                    <label class="form-label">Name</label>
                                                                    <input type="text" readonly name="so_name"
                                                                        id='so_name' class="form-control"
                                                                        value="{{ getUsername($user_id) }}">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group form-input">
                                                                    <label class="form-label">Designation</label>
                                                                    <input type="text" readonly name="designation"
                                                                        id='designation' class="form-control"
                                                                        value="{{ getDesignationname($user->designation_id) }}">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group form-input">
                                                                    <label class="form-label">Date and Time</label>
                                                                    <input type="text" id="datetime" name="datetime"
                                                                        value="{{ Displaydatetimeformat($currentDateTime) }}"
                                                                        disabled class="form-control datepicker">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-12 mt-2">
                                                                <label class="form-label require">Reason</label>
                                                                <textarea name="reason" id="reason" class="form-control" rows="5" placeholder="Enter Reason"
                                                                    style="resize: none;"></textarea>
                                                            </div>
                                                        </div>

                                                        <div class="form-group mt-10" style="text-align: center;">
                                                            <div class="col-sm-offset-2 col-sm-12">
                                                                <input type="submit" class="btn btn-success submit-buttons"
                                                                    name="approve" value="Approve" />
                                                                <input type="submit" class="btn btn-danger submit-buttons"
                                                                    name="reject" value="Reject" />
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                            @if (in_array((int) $user_type, $atarPermission['view_supadmin']) && $taskData->task_status == 8)
                                                <div class="card p-3">
                                                    <div class="container-bg p-9">
                                                        <h5>Task Details</h5>
                                                    </div>
                                                    <div>
                                                        <div class="row g-3 rounded m-2 my-1 p-2 pb-4" id="stock-section">
                                                            @if (!empty($taskEditData) && count($taskEditData) > 0)
                                                                @foreach ($taskEditData as $index => $task)
                                                                    <div class="position-relative border p-3 mb-3 rounded addmoreform1 task-box"
                                                                        data-id="{{ $task->task_id }}">
                                                                        <input type="hidden"
                                                                            name="task_id[{{ $index + 1 }}]"
                                                                            id="task_id" value="{{ $task->task_id }}">
                                                                        <div class="row task-row">
                                                                            <div class="col-md-3">
                                                                                <div class="form-group form-input">
                                                                                    <label
                                                                                        class="form-label require">Title</label>
                                                                                    <input type="text"
                                                                                        name="title[{{ $index + 1 }}]"
                                                                                        id="title"
                                                                                        class="form-control"
                                                                                        placeholder="Enter Title"
                                                                                        value="{{ $task->task_title }}">
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-3 mt">
                                                                                <div class="form-group form-input">
                                                                                    <label class="form-label require">Task
                                                                                        Details</label>
                                                                                    <input type="text"
                                                                                        name="task_details[{{ $index + 1 }}]"
                                                                                        id="task_details"
                                                                                        class="form-control"
                                                                                        placeholder="Enter Task Details"
                                                                                        value="{{ $task->task_description }}">
                                                                                </div>
                                                                            </div>
                                                                             @php
                                                                                $teamMembers = explode(',', $MeetingData->emplist ?? '');
                                                                            @endphp
                                                                            <div class="col-md-3">
                                                                                <div class="form-group form-input">
                                                                                    <label
                                                                                        class="form-label require">Assigned
                                                                                        To</label>
                                                                                    <select
                                                                                        name="assigned_to[{{ $index + 1 }}]"
                                                                                        class="form-control select2 assigned_to"
                                                                                        style="width: 100%">
                                                                                        <option value="">Select
                                                                                            Employee</option>
                                                                                        @foreach ($allemployee->whereIn('user_id', $teamMembers) as $value)
                                                                                            <option value="{{ $value->user_id }}" selected>
                                                                                                {{ $value->emp_name }}
                                                                                            </option>
                                                                                        @endforeach
                                                                                    </select>
                                                                                    <span
                                                                                        class="text-danger cont_company_error"
                                                                                        style="font-size: 12px;"></span>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-3">
                                                                                <div class="form-group form-input">
                                                                                    <label
                                                                                        class="form-label require">Target
                                                                                        Date</label>
                                                                                    <input type="date"
                                                                                        name="target_date[{{ $index + 1 }}]"
                                                                                        class="form-control target-date"
                                                                                        value="{{ $task->target_date }}">
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                @endforeach
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                                @if (!($taskData->task_status == 5) && !($taskData->task_status == 3))
                                                    <div class="submit-button mt-3" style="text-align:center;">
                                                        <x-button-submit class="submit"></x-button-submit>
                                                    </div>
                                                @endif
                                            @endif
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
    <script type="text/javascript" nonce="projectcab">
    $(document).ready(function() {
            $(document).on('submit', '#actiom_form', function(e) {
                e.preventDefault();
            });
            $('#actiom_form').validate({
                rules: {
                    assigner_desc: {
                        required: true,
                        minlength: 3,
                        maxlength: 255,
                        normalizer: function(value) {
                            return $.trim(value);
                        },
                    },
                    reason: {
                        required: true,
                        minlength: 3,
                        maxlength: 255,
                        normalizer: function(value) {
                            return $.trim(value);
                        },
                    },

                },
                messages: {
                    assigner_desc: {
                        required: "Description is required",
                        minlength: "Minimum 3 characters required",
                        maxlength: "Maximum 255 characters allowed"
                    },
                    reason: {
                        required: "Reason is required",
                        minlength: "Minimum 3 characters required",
                        maxlength: "Maximum 255 characters allowed"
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
                highlight: function(element) {
                    $(element).addClass('is-invalid');
                },
                unhighlight: function(element) {
                    $(element).removeClass('is-invalid');
                },
                submitHandler: function(form) {
                    let isValid = true;

                    if (isValid) {
                        form.submit();
                    }

                    return false;
                }

            });
            $(document).on('click', '.addMorcerti', function(e) {
                e.preventDefault();
                let newFields = `
                <div class="col-sm-4 mt-3">
                    <span class="float-right removeCertinew"><i class="fa fa-trash"></i></span>
                    <div class="form-group form-input">
                        <div class="fileinput fileinput-new" data-provides="fileinput">
                            <div class="fileinput-preview img-thumbnail" data-trigger="fileinput" style="width: 200px; height: 150px;">
                                <img src="{{ asset('public/assets/images/photo.png') }}" />
                            </div>
                            <div style="margin-right: 5px;">
                                <span class="btn-file"
                                    style="display: inline-block;">
                                    <span
                                        class="btn btn-sm btn-primary fileinput-new">Upload
                                        attachment</span>
                                    <span
                                        class="btn btn-sm btn-warning fileinput-exists">Change</span>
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
                                <p class="mini-txt">Accepts only PDF, DOC,
                                    DOCX, XLS, XLSX, JPG, JPEG, PNG files
                                </p>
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
        });


        $(document).ready(function() {
            $(document).on('submit', '#actiom_form', function(e) {
                e.preventDefault();
            });

            $('#actiom_form').validate({
                ignore: [],
                rules: {
                },
                messages: {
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
                    return false;
                }
            });

            $('input[name^="title"]').each(function() {
                $(this).rules('add', {
                    required: true,
                    messages: {
                        required: "Task title is required",
                    }
                });
            });

            $('input[name^="task_details"]').each(function() {
                $(this).rules('add', {
                    required: true,
                    messages: {
                        required: "Task description is required",
                    }
                });
            });

            $('select[name^="assigned_to"]').each(function() {
                $(this).rules('add', {
                    required: true,
                    messages: {
                        required: "Please select an employee",
                    }
                });
            });

            $('input[name^="target_date"]').each(function() {
                $(this).rules('add', {
                    required: true,
                    messages: {
                        required: "Target date is required",
                    }
                });
            });

            const today = new Date().toISOString().split('T')[0];
            $(".target-date").attr('min', today);
        });

</script>
@endpush
