@extends('admin.layouts.layout')
@section('title', __('safety_meeting.assign_task'))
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
                            <li class="breadcrumb-item active" aria-current="page">{{ __('safety_meeting.assign_task') }}
                            </li>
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
                                            <h5 class="card-title">{{ __('safety_meeting.assign_task') }}</h5>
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
                                    <form method="POST" id="event_data" enctype="multipart/form-data"
                                        action="{{ admin_url('meeting/assigntask/submit') }}">
                                        <input type="hidden" name="meeting_id" value="{{ $MeetingData->meeting_id }}">
                                        <input type="hidden" name="company" value="{{ $MeetingData->company_id }}">
                                        <input type="hidden" name="location" value="{{ $MeetingData->location_id }}">
                                        <input type="hidden" name="unit" value="{{ $MeetingData->plant_id }}">
                                        <input type="hidden" name="department" value="{{ $MeetingData->department }}">
                                        <input type="hidden" name="repoted_time"
                                            value="{{ $MeetingData->created_date_time }}">
                                        <div class="col-12">
                                            <div class="card p-3">
                                                <div
                                                    class="container-bg p-9 d-flex justify-content-between align-items-center">
                                                    <h5 class="mb-0">{{ __('safety_meeting.event_details') }}</h5>
                                                    <span class="btn btn-xs btn-success float-end addMorcerti"
                                                        id="">
                                                        <i class="fa fa-plus-square"></i>
                                                        {{ __('safety_meeting.add_more') }}
                                                    </span>
                                                </div>
                                                <div class="card-body">
                                                    @csrf
                                                    <div class="row viewpage">
                                                        <div class="container border rounded p-3" id="event_section">
                                                            <div class="row fw-bold text-dark border-bottom pb-2"
                                                                style="background-color: #f8f9fa;">
                                                                <div class="col-md-7">
                                                                    {{ __('safety_meeting.event_title') }} <span
                                                                        class="text-danger">*</span>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    {{ __('safety_meeting.image') }} <span
                                                                        class="text-danger">*</span>
                                                                </div>
                                                                <div class="col-md-1">
                                                                    {{ __('safety_meeting.action') }}
                                                                </div>
                                                            </div>
                                                            @if (!empty($eventData) && count($eventData) > 0)
                                                                @foreach ($eventData as $key => $event)
                                                                    <div class="row align-items-start border-bottom py-3 event-box"
                                                                        data-id="{{ $event->event_id }}">
                                                                        <input type="hidden"
                                                                            value="{{ $event->event_id }}"
                                                                            name="event_id[{{ $key + 1 }}]">
                                                                        <div class="col-md-7">
                                                                            <input type="text"
                                                                                name="event[{{ $key + 1 }}]"
                                                                                class="form-control"
                                                                                placeholder="{{ __('safety_meeting.enter_event_title') }}"
                                                                                value="{{ $event->event_title }}">
                                                                        </div>
                                                                        <div class="col-md-4">
                                                                            <div class="form-group form-input">
                                                                                <div class="fileinput fileinput-new"
                                                                                    data-provides="fileinput">
                                                                                    <div class="fileinput-preview img-thumbnail mb-2"
                                                                                        style="width: 100%; height: 150px; max-width: 200px;">
                                                                                        <img src="{{ asset($event->filepath) }}"
                                                                                            style="max-height: 100%; max-width: 100%;">
                                                                                    </div>
                                                                                    <span class="btn-file d-block">
                                                                                        <span
                                                                                            class="btn btn-sm btn-primary fileinput-new">{{ __('safety_meeting.upload_attachment') }}</span>
                                                                                        <span
                                                                                            class="btn btn-sm btn-warning fileinput-exists">{{ __('safety_meeting.change') }}</span>
                                                                                        <input type="file"
                                                                                            name="useeafterfix[{{ $key + 1 }}]"
                                                                                            class="form-control"
                                                                                            accept="image/png, image/jpeg, image/jpg">
                                                                                    </span>
                                                                                </div>
                                                                                <span class="fileuploaderror d-block mt-1"
                                                                                    style="display: none;"></span>
                                                                            </div>
                                                                        </div>
                                                                        @if (!empty($event->filepath))
                                                                            <input type="hidden"
                                                                                name="existing_image[{{ $key + 1 }}]"
                                                                                value="{{ $event->filepath }}">
                                                                        @endif

                                                                        <div class="col-md-1 d-flex align-items-center">
                                                                            <button type="button"
                                                                                class="btn btn-danger delete-event">
                                                                                <i class="fa fa-trash"></i>
                                                                            </button>
                                                                        </div>
                                                                    </div>
                                                                @endforeach
                                                            @else
                                                                {{-- Default Static Div --}}
                                                                <div
                                                                    class="row align-items-start border-bottom py-3 event-box">
                                                                    <div class="col-md-7">
                                                                        <input type="text" name="event[1]"
                                                                            class="form-control"
                                                                            placeholder="{{ __('safety_meeting.enter_event_title') }}">
                                                                    </div>

                                                                    <div class="col-md-4">
                                                                        <div class="form-group form-input">
                                                                            <div class="fileinput fileinput-new"
                                                                                data-provides="fileinput">
                                                                                <div class="fileinput-preview img-thumbnail mb-2"
                                                                                    style="width: 100%; height: 150px; max-width: 200px;">
                                                                                    <img src="{{ asset('assets/images/photo.png') }}"
                                                                                        style="max-height: 100%; max-width: 100%;">
                                                                                </div>
                                                                                <span class="btn-file d-block">
                                                                                    <span
                                                                                        class="btn btn-sm btn-primary fileinput-new">{{ __('safety_meeting.upload_attachment') }}</span>
                                                                                    <span
                                                                                        class="btn btn-sm btn-warning fileinput-exists">{{ __('safety_meeting.change') }}</span>
                                                                                    <input type="file"
                                                                                        name="useeafterfix[1]"
                                                                                        class="form-control"
                                                                                        accept="image/png, image/jpeg, image/jpg">
                                                                                </span>
                                                                            </div>
                                                                            <span class="fileuploaderror d-block mt-1"
                                                                                style="display: none;"></span>
                                                                        </div>
                                                                    </div>

                                                                    <div class="col-md-1 d-flex align-items-center">
                                                                        <button type="button"
                                                                            class="btn btn-danger delete-event">
                                                                            <i class="fa fa-trash"></i>
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card p-3">
                                                <div
                                                    class="container-bg p-9 d-flex justify-content-between align-items-center">
                                                    <h5 class="mb-0">{{ __('safety_meeting.mom_section') }}</h5>

                                                </div>
                                                <div class="card-body">
                                                    <div class="col-md-12">
                                                        <div class="form-group form-input">
                                                            <label
                                                                class="form-label require">{{ __('safety_meeting.create_new_mom') }}</label>
                                                            <textarea name="mintue_of_meet" id="mintue_of_meet">{{ old('mintue_of_meet', $mom ?? '') }}</textarea>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card p-3">
                                                <div
                                                    class="container-bg p-9 d-flex justify-content-between align-items-center">
                                                    <h5 class="mb-0">{{ __('safety_meeting.task_details_section') }}
                                                    </h5>
                                                    <span class="btn btn-xs btn-success float-end addMore" id="">
                                                        <i class="fa fa-plus-square"></i>
                                                        {{ __('safety_meeting.add_more') }}
                                                    </span>
                                                </div>
                                                <div>
                                                    <div class="row g-3 rounded m-2 my-1 p-2 pb-4" id="stock-section">
                                                        @if (!empty($taskData) && count($taskData) > 0)
                                                            @foreach ($taskData as $index => $task)
                                                                <div class="position-relative border p-3 mb-3 rounded addmoreform1 task-box"
                                                                    data-id="{{ $task->task_id }}">
                                                                    <input type="hidden"
                                                                        name="task_id[{{ $index + 1 }}]"
                                                                        id="task_id" value="{{ $task->task_id }}">
                                                                    <button type="button"
                                                                        class="btn btn-sm btn-danger position-absolute delete-task10"
                                                                        style="top: 10px; right: 10px;">
                                                                        <i class="fa fa-trash "></i>
                                                                    </button>
                                                                    <div class="row task-row">
                                                                        <div class="col-md-3">
                                                                            <div class="form-group form-input">
                                                                                <label
                                                                                    class="form-label require">{{ __('safety_meeting.title') }}</label>
                                                                                <input type="text"
                                                                                    name="title[{{ $index + 1 }}]"
                                                                                    id="title" class="form-control"
                                                                                    placeholder="{{ __('safety_meeting.enter_title') }}"
                                                                                    value="{{ $task->task_title }}">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-3 mt">
                                                                            <div class="form-group form-input">
                                                                                <label
                                                                                    class="form-label require">{{ __('safety_meeting.task_details_label') }}</label>
                                                                                <input type="text"
                                                                                    name="task_details[{{ $index + 1 }}]"
                                                                                    id="task_details" class="form-control"
                                                                                    placeholder="{{ __('safety_meeting.enter_task_details') }}"
                                                                                    value="{{ $task->task_description }}">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-3">
                                                                            <div class="form-group form-input">
                                                                                <label
                                                                                    class="form-label require">{{ __('safety_meeting.assigned_to') }}</label>
                                                                                <select
                                                                                    name="assigned_to[{{ $index + 1 }}]"
                                                                                    class="form-control select2 assigned_to"
                                                                                    style="width: 100%">
                                                                                    <option value="">
                                                                                        {{ __('common.select_emp') }}
                                                                                    </option>
                                                                                    @foreach ($allemployee as $key => $value)
                                                                                        <option
                                                                                            value="{{ $value->user_id }}"
                                                                                            {{ $task->assigned_to == $value->user_id ? 'selected' : '' }}>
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
                                                                                    class="form-label require">{{ __('safety_meeting.target_date') }}</label>
                                                                                <input type="date"
                                                                                    name="target_date[{{ $index + 1 }}]"
                                                                                    class="form-control target-date"
                                                                                    value="{{ $task->target_date }}">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            @endforeach
                                                        @else
                                                            <div
                                                                class="position-relative border p-3 mb-3 rounded addmoreform1 task-box">
                                                                <input type="hidden" name="task_id[1]" id="task_id"
                                                                    value="">
                                                                <button type="button"
                                                                    class="btn btn-sm btn-danger position-absolute delete-task10"
                                                                    style="top: 10px; right: 10px;">
                                                                    <i class="fa fa-trash "></i>
                                                                </button>
                                                                <div class="row task-row">
                                                                    <div class="col-md-3">
                                                                        <div class="form-group form-input">
                                                                            <label
                                                                                class="form-label require">{{ __('safety_meeting.title') }}</label>
                                                                            <input type="text" name="title[1]"
                                                                                id="title" class="form-control"
                                                                                placeholder="{{ __('safety_meeting.enter_title') }}">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-3 mt">
                                                                        <div class="form-group form-input">
                                                                            <label
                                                                                class="form-label require">{{ __('safety_meeting.task_details_label') }}</label>
                                                                            <input type="text" name="task_details[1]"
                                                                                id="task_details" class="form-control"
                                                                                placeholder="{{ __('safety_meeting.enter_task_details') }}">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-3">
                                                                        <div class="form-group form-input">
                                                                            <label
                                                                                class="form-label require">{{ __('safety_meeting.assigned_to') }}</label>
                                                                            <select name="assigned_to[1]"
                                                                                class="form-control select2 assigned_to"
                                                                                style="width: 100%">
                                                                                <option value="">
                                                                                    {{ __('common.select_emp') }}</option>
                                                                                @foreach ($allemployee as $key => $value)
                                                                                    <option value="{{ $value->user_id }}">
                                                                                        {{ $value->emp_name }}</option>
                                                                                @endforeach
                                                                            </select>
                                                                            <span class="text-danger cont_company_error"
                                                                                style="font-size: 12px;"></span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-3">
                                                                        <div class="form-group form-input">
                                                                            <label
                                                                                class="form-label require">{{ __('safety_meeting.target_date') }}</label>
                                                                            <input type="date" name="target_date[1]"
                                                                                class="form-control target-date">
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                            <hr>
                                        </div>
                                        <div class="submit-button" style="text-align:center;">
                                            <x-button-submit class="submit"></x-button-submit>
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
        $(".select2").select2();
        CKEDITOR.replace('mintue_of_meet', {
            toolbar: [{
                    name: 'basicstyles',
                    items: ['Bold', 'Italic', 'Underline', 'Strike', 'RemoveFormat']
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
        CKEDITOR.instances['mintue_of_meet'].on('change', function() {
            $('#mintue_of_meet').val(this.getData()); // 🔥 sync
            $('#mintue_of_meet').valid();
        });

        console.log('CKEditor instance:', CKEDITOR.instances['mintue_of_meet']);
        $.validator.addMethod("uniqueEmployeeDate", function(value, element) {
            let isValid = true;
            let currentRow = $(element).closest(".task-box");
            let selectedEmp = currentRow.find(".assigned_to").val();
            let selectedDate = value;
            $(".task-box").not(currentRow).each(function() {
                let emp = $(this).find(".assigned_to").val();
                let date = $(this).find(".target-date").val();
                if (emp && date && emp === selectedEmp && date === selectedDate) {
                    isValid = false;
                    return false;
                }
            });

            return isValid;
        }, "{{ __('safety_meeting.duplicate_employee_date') }}");
        $.validator.addMethod("ckEditorLength", function(value, element, params) {

            let editorData = CKEDITOR.instances[element.id].getData();

            // remove HTML tags
            let plainText = $('<div>').html(editorData).text().trim();

            return plainText.length >= params[0] && plainText.length <= params[1];

        }, "{{ __('common.message_error') }}");
        $(document).ready(function() {
            $(document).on('submit', '#event_data', function(e) {
                e.preventDefault();
            });
            $('#event_data').validate({
                ignore: [],
                rules: {
                    'title[1]': {
                        required: true,
                        minlength: 3,
                        maxlength: 25,
                        normalizer: function(value) {
                            return $.trim(value);
                        },
                    },
                    'target_date[1]': {
                        required: true,
                        uniqueEmployeeDate: true
                    },
                    'assigned_to[1]': {
                        required: true,
                    },
                    'task_details[1]': {
                        required: true,
                        minlength: 3,
                        maxlength: 25,
                        normalizer: function(value) {
                            return $.trim(value);
                        },
                    },
                    'useeafterfix[1]': {
                        required: function(element) {
                            return $('input[name="existing_image[1]"]').length === 0;
                        }
                    },
                    'event[1]': {
                        required: true,
                        minlength: 3,
                        normalizer: function(value) {
                            return $.trim(value);
                        },
                        maxlength: 20,
                    },
                    mintue_of_meet: {
                        required: function() {
                            let data = CKEDITOR.instances['mintue_of_meet'].getData();
                            let text = $('<div>').html(data).text().trim();
                            return text.length === 0;
                        },
                        ckEditorLength: [5, 600]
                    }
                },
                messages: {
                    'title[1]': {
                        required: "{{ __('safety_meeting.task_title_required') }}",
                        minlength: "{{ __('safety_meeting.meeting_title_min') }}",
                        maxlength: "{{ __('common.validate_max_length') }}"
                    },
                    'target_date[1]': {
                        required: "{{ __('safety_meeting.target_date_required') }}",
                        uniqueEmployeeDate: "{{ __('safety_meeting.duplicate_employee_date_short') }}"
                    },
                    'task_details[1]': {
                        required: "{{ __('safety_meeting.task_desc_required') }}",
                        minlength: "{{ __('safety_meeting.meeting_title_min') }}",
                        maxlength: "{{ __('common.validate_max_length') }}"
                    },
                    'assigned_to[1]': {
                        required: "{{ __('safety_meeting.select_employee_required') }}",
                    },
                    'useeafterfix[1]': {
                        required: "{{ __('safety_meeting.image_required') }}",
                    },
                    'event[1]': {
                        required: "{{ __('safety_meeting.event_title_required') }}",
                        minlength: "{{ __('safety_meeting.meeting_title_min') }}",
                        maxlength: "{{ __('safety_meeting.meeting_agenda_max') }}"
                    },
                    mintue_of_meet: {
                        required: "{{ __('safety_meeting.mom_required') }}",
                        ckEditorLength: "{{ __('safety_meeting.mom_length') }}"
                    }
                },
                errorElement: 'span',
                errorPlacement: function(error, element) {

                    error.addClass('invalid-feedback');
                    console.log(element);
                    if (element.closest('.form-input').length) {
                        element.closest('.form-input').append(error);
                    } else if (element.attr('name') === 'mintue_of_meet') {
                        const editorDiv = $('#mintue_of_meet').nextAll('.cke').first();
                        error.addClass('text-danger');
                        error.insertAfter(editorDiv);
                    } else if (element.parent('.flex-grow-1').length) {
                        element.parent('.flex-grow-1').append(error);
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
                    for (let instance in CKEDITOR.instances) {
                        CKEDITOR.instances[instance].updateElement(); // Sync textarea content
                    }

                    if (!$('#event_data').valid()) {
                        return false;
                    }
                    form.submit();
                    return false;
                }
            });

            $('.addMorcerti').click(function() {
                let maxIndex = 0;
                $('input[name^="event["]').each(function() {
                    const name = $(this).attr('name');
                    const match = name.match(/event\[(\d+)\]/);
                    if (match) {
                        const index = parseInt(match[1]);
                        if (index > maxIndex) {
                            maxIndex = index;
                        }
                    }
                });
                let count = maxIndex + 1;
                let inputGroup = `
                        <div class="row align-items-start border-bottom py-3 event-box" data-id="">
                            <!-- {{ __('safety_meeting.event_title') }} -->
                            <div class="col-md-7">
                                <input type="text" name="event[${count}]" class="form-control" placeholder="{{ __('safety_meeting.enter_event_title') }}">
                            </div>
                            <!-- Event Image -->
                            <div class="col-md-4">
                                <div class="form-group form-input">
                                    <div class="fileinput fileinput-new" data-provides="fileinput">
                                        <div class="fileinput-preview img-thumbnail mb-2" style="width: 100%; height: 150px; max-width: 200px;">
                                            <img src="{{ asset('assets/images/photo.png') }}" />
                                        </div>
                                        <span class="btn-file d-block">
                                            <span class="btn btn-sm btn-primary fileinput-new">{{ __('safety_meeting.upload_attachment') }}</span>
                                            <span class="btn btn-sm btn-warning fileinput-exists">{{ __('safety_meeting.change') }}</span>
                                            <input type="file" name="useeafterfix[${count}]" class="form-control" accept="image/png, image/jpeg, image/jpg">
                                        </span>
                                    </div>
                                    <span class="fileuploaderror d-block mt-1" style="display: none;"></span>
                                </div>
                            </div>
                            <!-- Delete Button -->
                            <div class="col-md-1 d-flex align-items-center">
                                <button type="button" class="btn btn-danger delete-event">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    `;
                $('#event_section').append(inputGroup);

                $(`input[name="event[${count}]"]`).rules("add", {
                    required: true,
                    minlength: 3,
                    maxlength: 20,
                    normalizer: function(value) {
                        return $.trim(value);
                    },
                    messages: {
                        required: "{{ __('safety_meeting.event_title_required') }}",
                        minlength: "{{ __('safety_meeting.meeting_title_min') }}",
                        maxlength: "{{ __('safety_meeting.meeting_agenda_max') }}"
                    }
                });

                $(`input[name="useeafterfix[${count}]"]`).rules("add", {
                    required: function() {
                        return $(`input[name="existing_image[${count}]"]`).length === 0;
                    },
                    messages: {
                        required: "{{ __('safety_meeting.image_required') }}",
                    }
                });


            });

            var rowCount = $('.addmoreform1').length;
            $('.addMore').click(function() {
                rowCount++;
                let inputGroup = `
            <div class="position-relative border p-3 mb-3 rounded addmoreform1 task-box" data-id="">
                <input type="hidden" name="task_id[${rowCount}]" value="">
                <button type="button" class="btn btn-sm btn-danger position-absolute delete-task10" style="top: 10px; right: 10px;">
                    <i class="fa fa-trash "></i>
                </button>
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group form-input">
                            <label class="form-label require">{{ __('safety_meeting.title') }}</label>
                            <input type="text" name="title[${rowCount}]" class="form-control" placeholder="{{ __('safety_meeting.enter_title') }}">
                        </div>
                    </div>
                    <div class="col-md-3 mt">
                        <div class="form-group form-input">
                            <label class="form-label require">{{ __('safety_meeting.task_details_label') }}</label>
                            <input type="text" name="task_details[${rowCount}]" class="form-control"
                                placeholder="{{ __('safety_meeting.enter_task_details') }}">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group form-input">
                            <label class="form-label require">{{ __('safety_meeting.assigned_to') }}</label>
                            <select name="assigned_to[${rowCount}]" class="form-control select3 assigned_to"
                                style="width: 100%">
                                <option value="">{{ __('common.select_emp') }}</option>
                                @foreach ($allemployee as $key => $value)
                                <option value="{{ $value->user_id }}">{{ $value->emp_name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group form-input">
                            <label class="form-label require">{{ __('safety_meeting.target_date') }}</label>
                            <input type="date" name="target_date[${rowCount}]" class="form-control target-date">
                        </div>
                    </div>
                </div>
            </div>
            `;


                $('#stock-section').append(inputGroup);
                $(".select3").select2();
                const startDate = "{{ $MeetingData->sdate }}";
                const endDate = "{{ $MeetingData->edate }}";
                $(".target-date").attr("min", startDate);
                $(".target-date").attr("max", endDate);
                $(".target-date").on("change", function(e) {
                    const selectedDate = $(this).val();
                });

                // Validation rules
                $(`[name="title[${rowCount}]"]`).rules("add", {
                    required: true,
                    minlength: 3,
                    maxlength: 255,
                    normalizer: function(value) {
                        return $.trim(value);
                    },
                    messages: {
                        required: "{{ __('safety_meeting.task_title_required') }}",
                        minlength: "{{ __('safety_meeting.meeting_title_min') }}",
                        maxlength: "{{ __('common.validate_max_length') }}"
                    }
                });

                $(`[name="task_details[${rowCount}]"]`).rules("add", {
                    required: true,
                    minlength: 3,
                    maxlength: 255,
                    normalizer: function(value) {
                        return $.trim(value);
                    },
                    messages: {
                        required: "{{ __('safety_meeting.task_desc_required') }}",
                        minlength: "{{ __('safety_meeting.meeting_title_min') }}",
                        maxlength: "{{ __('common.validate_max_length') }}"
                    }
                });

                $(`[name="assigned_to[${rowCount}]"]`).rules("add", {
                    required: true,
                    uniqueEmployeeDate: true,
                    messages: {
                        required: "{{ __('safety_meeting.select_employee_required') }}",
                        uniqueEmployeeDate: "{{ __('safety_meeting.duplicate_employee_date_short') }}"
                    }
                });

                $(`[name="target_date[${rowCount}]"]`).rules("add", {
                    required: true,
                    uniqueEmployeeDate: true,
                    messages: {
                        required: "{{ __('safety_meeting.target_date_required') }}",
                        uniqueEmployeeDate: "{{ __('safety_meeting.duplicate_employee_date_short') }}"
                    }
                });
            });
        });


        $(document).ready(function() {
            const startDate = "{{ $MeetingData->sdate }}";
            const endDate = "{{ $MeetingData->edate }}";
            $(".target-date").attr("min", startDate);
            $(".target-date").attr("max", endDate);
            $(".target-date").on("change", function(e) {
                const selectedDate = $(this).val();
            });
        });


        $(document).on('click', '.delete-event', function() {
            let equipBoxes = $('.event-box:visible');
            if (equipBoxes.length > 1) {
                let box = $(this).closest('.event-box');
                let equipId = box.data('id');

                Swal.fire({
                    title: '{{ __('safety_meeting.confirm_delete_title') }}',
                    text: "{{ __('safety_meeting.confirm_delete_event') }}",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: '{{ __('safety_meeting.yes_delete') }}'
                }).then((result) => {
                    if (result.isConfirmed) {
                        if (equipId) {
                            $.ajax({
                                url: "{{ admin_url('meeting/task_event/delete') }}",
                                type: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                                        'content')
                                },
                                data: {
                                    id: equipId
                                },
                                success: function(response) {
                                    if (response.status === 'success') {
                                        box.remove();
                                    } else {
                                        Swal.fire('{{ __('safety_meeting.error') }}',
                                            '{{ __('safety_meeting.unable_delete_event') }}',
                                            'error');
                                    }
                                },
                                error: function() {
                                    Swal.fire('{{ __('safety_meeting.error') }}',
                                        '{{ __('safety_meeting.server_error') }}',
                                        'error');
                                }
                            });
                        } else {
                            box.remove();
                        }
                    }
                });
            } else {
                Swal.fire({
                    icon: 'warning',
                    title: '{{ __('safety_meeting.warning') }}',
                    text: '{{ __('safety_meeting.at_least_one_event') }}',
                    confirmButtonColor: '#d33'
                });
            }
        });

        $(document).on('click', '.delete-task10', function() {
            let taskBoxes = $('.task-box:visible');
            if (taskBoxes.length > 1) {
                let box = $(this).closest('.task-box');
                let taskId = box.data('id');
                Swal.fire({
                    title: '{{ __('safety_meeting.confirm_delete_title') }}',
                    text: "{{ __('safety_meeting.confirm_delete_task') }}",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: '{{ __('safety_meeting.yes_delete') }}'
                }).then((result) => {
                    if (result.isConfirmed) {
                        if (taskId) {
                            $.ajax({
                                url: "{{ admin_url('meeting/taskdata/delete') }}",
                                type: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                                        'content')
                                },
                                data: {
                                    id: taskId
                                },
                                success: function(response) {
                                    if (response.status === 'success') {
                                        box.remove();
                                    } else {
                                        Swal.fire('{{ __('safety_meeting.error') }}',
                                            '{{ __('safety_meeting.unable_delete_task') }}',
                                            'error');
                                    }
                                },
                                error: function() {
                                    Swal.fire('{{ __('safety_meeting.error') }}',
                                        '{{ __('safety_meeting.server_error') }}',
                                        'error');
                                }
                            });
                        } else {
                            box.remove();
                        }
                    }
                });
            } else {
                Swal.fire({
                    icon: 'warning',
                    title: '{{ __('safety_meeting.warning') }}',
                    text: '{{ __('safety_meeting.at_least_one_task') }}',
                    confirmButtonColor: '#d33'
                });
            }
        });

        $(document).ready(function() {
            $(document).on('change', '#cat_id', function() {
                var catId = ($(this).val());
                $.ajax({
                    type: 'GET',
                    url: "{{ admin_url('safety/ppe/event/getsub') }}",
                    data: {
                        catId: catId
                    },
                    success: function(data) {
                        $('#subcat_id').empty();
                        $('#subcat_id').append(
                            '<option value="">{{ __('safety_meeting.select_subcategory') }}</option>'
                            );
                        $.each(data, function(index, item) {
                            $('#subcat_id').append($('<option>', {
                                value: item.id,
                                text: item.subcategory
                            }));
                        });
                    }
                });
            });
        });
    </script>
@endpush
