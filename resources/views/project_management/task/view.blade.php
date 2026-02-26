@extends('admin.layouts.layout')
@section('title', 'View Task')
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
                            <li class="breadcrumb-item" aria-current="page">Project Management</li>
                            <li class="breadcrumb-item active" aria-current="page">Task List</li>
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
                                            <x-button-back
                                                href="{{ admin_url('project_management/task/list') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12">
                                        <div class="card p-3">
                                            <div class="container-bg p-9">
                                                <h5>Project - Basic Details</h5>
                                            </div>
                                            <div class="card-body p-0">
                                                <div class="table-responsive table-bordered">
                                                    <table class="table " style="width: 100%; margin-bottom: 0;">
                                                        <tbody>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;"><b>Project ID</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ $Project_data->project_unique_id }}
                                                                </td>
                                                                <td style="width: 20%; text-align: left;"><b>Reporter
                                                                        Name</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ getUsername($Project_data->reporter_id) }}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;"><b>Reporter's
                                                                        Designation</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ getDesignationname($Project_data->designation) }}
                                                                </td>
                                                                <td style="width: 20%; text-align: left;"><b>Created Date
                                                                        and Time</b></td>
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
                                            <div class="container-bg p-9">
                                                <h5>Project Details</h5>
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
                                                                    {{ implode(', ', array_map(fn($id) => getDepartment($id), explode(',', $Project_data->department_groups))) }}
                                                                </td>
                                                                <td style="width: 20%; text-align: left;"><b>Employee
                                                                        List</b>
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
                                                                <td style="width: 20%; text-align: left;"><b>End Date</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ Displaydateformat($Project_data->edate) }}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;"><b>Project
                                                                        Description</b>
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
                                            <div class="container-bg p-9">
                                                <h5>Task - Basic Details</h5>
                                            </div>
                                            <div class="card-body p-0">
                                                <div class="table-responsive table-bordered">
                                                    <table class="table" style="width: 100%; margin-bottom: 0;">
                                                        <tbody>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;"><b>Assigned By</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ getUsername($Task_data->task_reporter_id) }}
                                                                </td>
                                                                <td style="width: 20%; text-align: left;"><b>Assign To</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ getUsername($Task_data->assigned_to) }}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;"><b>Target Date</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ Displaydateformat($Task_data->target_date) }}
                                                                </td>
                                                                <td style="width: 20%; text-align: left;"><b>Title</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ $Task_data->task_title }}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;"><b>Task
                                                                        Description</b>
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
                                                <div class="container-bg p-9">
                                                    <h5>Action Log Details</h5>
                                                </div>
                                                <div class="card-body p-0">
                                                    <div class="table-responsive table-bordered">
                                                        <table class="table">
                                                            <thead>
                                                                <tr>
                                                                    <th
                                                                        style="width: 20%; text-align: center;border: 1px solid #ccc;">
                                                                        S.No</th>
                                                                    <th
                                                                        style="width: 20%; text-align: center;border: 1px solid #ccc;">
                                                                        Action Description</th>
                                                                    <th
                                                                        style="width: 20%; text-align: center;border: 1px solid #ccc;">
                                                                        Date/Time</th>
                                                                    <th
                                                                        style="width: 20%; text-align: center;border: 1px solid #ccc;">
                                                                        Attachments</th>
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
                                                                            {{ $log->task_ca_desc }}</td>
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
                                                                                    <img src="{{ asset( $firstFile->task_file_path) }}"
                                                                                        class="img-thumbnail"
                                                                                        style="max-width: 100px; max-height: 100px;">
                                                                                @else
                                                                                    <a href="{{ asset($firstFile->task_file_path) }}"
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
                                                                                    <img src="{{ asset( $file->task_file_path) }}"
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
                                        @if ($final_log->count() > 0)
                                            <div class="card p-3">
                                                <div class="container-bg p-9">
                                                    <h5>Approval Log Details</h5>
                                                </div>
                                                <div class="card-body p-0 ">
                                                    @foreach ($final_log as $Plantdata)
                                                        <div class="table-responsive table-bordered">
                                                            <table class="table  mt-2"
                                                                style="width: 100%; margin-bottom: 0;">
                                                                <tbody>
                                                                    <tr>
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>Status</b>
                                                                        </td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;">
                                                                            @if ($Plantdata->approval_type_id == 3)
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
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;">
                                                                            {{ Displaydatetimeformat($Plantdata->task_ca_datetime) ?? '-' }}
                                                                        </td>
                                                                    </tr>

                                                                    <tr>
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>Approved/Rejected By</b>
                                                                        </td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;">
                                                                            {{ getUsername($Plantdata->fk_task_assigner_login_id) ?? '-' }}
                                                                        </td>
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>CA Completed By</b>
                                                                        </td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;">
                                                                            {{ getUsername($Task_data->assigned_to) ?? '-' }}
                                                                        </td>
                                                                    </tr>
                                                                    @if ($Plantdata->approval_type_id == 4)
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>Rejected for Reason</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 75%; text-align: left;"
                                                                                colspan="5">
                                                                                {{ $Plantdata->task_ca_desc }}
                                                                            </td>
                                                                        </tr>
                                                                    @endif

                                                                    @if ($Plantdata->approval_type_id == 3)
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>Approved Reason</b>
                                                                            </td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 75%; text-align: left;"
                                                                                colspan="5">
                                                                                {{ $Plantdata->task_ca_desc }}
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
                                        @php
                                            $url = '';
                                            if (
                                                isset($Task_data) &&
                                                ($Task_data->atar_assign_unit_id == $user_type ||
                                                    !empty($atarPermission['view_ad']))
                                            ) {
                                                if ($Task_data->task_status == 4 || $Task_data->task_status == 7) {
                                                    $url = 'project_management/task/saveCADetails';
                                                } elseif ($Task_data->task_status == 5) {
                                                    $url = 'project_management/task/savePlantHeadApprove';
                                                } elseif ($Task_data->task_status == 8) {
                                                    $url = 'project_management/task/saveReassignDetails';
                                                }
                                            }
                                        @endphp
                                        <form method="POST" id="projectTaskView" action="{{ admin_url($url) }}"
                                            enctype="multipart/form-data">
                                            @csrf
                                            @if (
                                                ($Task_data->task_status == 4 || $Task_data->task_status == 7) &&
                                                    ( in_array((int) $user_type,$atarPermission['view_supadmin']) || (isset($Task_data->assigned_to) && $Task_data->assigned_to == $user_id)))
                                                <div class="card p-3">
                                                    <div class="container-bg p-9">
                                                        <h5>Action Taken</h5>
                                                    </div>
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
                                                                        class="fa fa-plus-square"> Add
                                                                        More</i></span>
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
                                                                                            accept="image/*,application/pdf"><br>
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
                                                <div class="submit-button" style="text-align: right;">
                                                    <x-button-submit class="submit"></x-button-submit>
                                                </div>
                                            @endif
                                            @if (
                                                (in_array((int) $user_type, $atarPermission['plant_head']) ||
                                                    in_array((int) $user_type, $atarPermission['view_supadmin'])) &&
                                                    $Task_data->task_status == 5)
                                                <div class="card p-3">
                                                    <div class="container-bg p-9">
                                                        <h5>Approve Details</h5>
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <div class="col-md-4">
                                                                <div class="form-group form-input">
                                                                    <label class="form-label">Name</label>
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
                                                                    <label class="form-label">Designation</label>
                                                                    <input type="text" readonly name="desg_name"
                                                                        id='desg_name' class="form-control"
                                                                        value="{{ getDesignationname($user->designation_id) }}">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group form-input">
                                                                    <label class="form-label">Date and Time</label>
                                                                    <input type="text" id="planthd_so_datetime"
                                                                        name="planthd_so_datetime"
                                                                        value="{{ Displaydatetimeformat(now()) }}"
                                                                        disabled class="form-control datepicker">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-12 mt-2">
                                                                <div class="form-group form-input">
                                                                    <label class="form-label require">Reason</label>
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
                                                            <input type="submit" class="btn btn-success " name="approve"
                                                                value="Approve" />
                                                            <input type="submit" class="btn btn-danger " name="reject"
                                                                value="Reject" />
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                            @if (
                                                (in_array((int) $user_type, $atarPermission['view_ad']) ||
                                                    in_array((int) $user_type, $atarPermission['view_supadmin'])) &&
                                                    $Task_data->task_status == 8)
                                                <div class="card p-3">
                                                    <div class="container-bg p-9">
                                                        <h5>Task Details</h5>
                                                    </div>
                                                    <div>
                                                        <div class="row g-3 rounded m-2 my-1 p-2 pb-4" id="stock-section">
                                                            <div class="position-relative border p-3 mb-3 rounded addmoreform1 task-box"
                                                                data-id="{{ $Task_data->task_id }}">
                                                                <input type="hidden" name="task_id" id="task_id"
                                                                    value="{{ $Task_data->task_id }}">
                                                                <div class="row task-row">
                                                                    <div class="col-md-3">
                                                                        <div class="form-group form-input">
                                                                            <label class="form-label require">Title</label>
                                                                            <input type="text" name="title"
                                                                                id="title" class="form-control"
                                                                                placeholder="Enter Title"
                                                                                value="{{ $Task_data->task_title }}">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-3 mt">
                                                                        <div class="form-group form-input">
                                                                            <label class="form-label require">Task
                                                                                Details</label>
                                                                            <input type="text" name="task_details"
                                                                                id="task_details" class="form-control"
                                                                                placeholder="Enter Task Details"
                                                                                value="{{ $Task_data->task_description }}">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-3">
                                                                        <div class="form-group form-input">
                                                                            <label class="form-label require">Assigned
                                                                                To</label>
                                                                            <select name="assigned_to"
                                                                                class="form-control select2 assigned_to"
                                                                                style="width: 100%">
                                                                                <option value="">Select Employee
                                                                                </option>
                                                                                @foreach ($allemployee as $key => $value)
                                                                                    <option value="{{ $value->id }}"
                                                                                        {{ $Task_data->assigned_to == $value->id ? 'selected' : '' }}>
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
                                                                            <label class="form-label require">Target
                                                                                Date</label>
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
                                                <div class="submit-button" style="text-align: right;">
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
                <span class="float-right removeCertinew"><i class="fa fa-trash"></i></span>
                <div class="form-group form-input">
                    <div class="fileinput fileinput-new" data-provides="fileinput">
                        <div class="fileinput-preview img-thumbnail" data-trigger="fileinput" style="width: 200px; height: 150px;">
                            <img src="{{ asset('assets/images/photo.png') }}" />
                        </div>
                        <div style="margin-right: 5px;">
                            <span class="btn-file" style="display: inline-block;">
                                <span class="btn btn-sm btn-primary fileinput-new">Upload attachment</span>
                                <span class="btn btn-sm btn-warning fileinput-exists">Change</span>
                                <input type="file" name="useeafterfix[]" class="form-control other_competency_certi" accept="image/*,application/pdf"><br>
                                <p class="mini-txt">Accepts only PDF, DOC,
                                    DOCX, XLS, XLSX, JPG, JPEG, PNG files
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
                            pattern: /^[a-zA-Z0-9]{3}[a-zA-Z0-9\s\-_'"()]*$/,
                        },
                        task_plant_hd_approve_res: {
                            required: true,
                            pattern: /^[a-zA-Z0-9]{3}[a-zA-Z0-9\s\-_'"()]*$/,
                        },

                    },
                    messages: {
                        title: {
                            required: "Task title is required",
                        },
                        task_details: {
                            required: "Task description is required",
                        },
                        assigned_to: {
                            required: "Please select an employee",
                        },
                        target_date: {
                            required: "Target date is required",
                        },

                        assigner_desc: {
                            required: "Description is required",
                            pattern: "The first three characters must be alphanumeric.",
                        },
                        task_plant_hd_approve_res: {
                            required: "Reason is required",
                            pattern: "The first three characters must be alphanumeric.",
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
                                    required: "Department Head is required"
                                }
                            });
                            $('#atar_hsse_date').rules('add', {
                                required: true,
                                messages: {
                                    required: "Target Date is required"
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
