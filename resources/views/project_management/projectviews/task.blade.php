@extends('admin.layouts.layout')
@section('title', __('project.project_ass_task'))
@section('pageurl', admin_url('project_management/project/list'))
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
                            <li class="breadcrumb-item" aria-current="page">{{ __('project.project_management') }}</li>
                            <li class="breadcrumb-item" aria-current="page"><a
                                    href="{{ admin_url('project_management/project/list') }}">{{ __('project.project_list') }}</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">{{ __('project.project_ass_task') }}</li>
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
                                            <h5 class="card-title">{{ __('project.project_ass_task') }}</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <x-button-back
                                                href="{{ admin_url('project_management/project/list') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <hr />
                                <div class="col-12">
                                    <div class="card p-3">
                                        <label for="" class="fw-bold p-2 btn-primary" style="font-size:18px;"
                                            id="card-header-box">{{ __('project.project_basic_det') }}</label>
                                        <div class="card-body p-0">
                                            <div class="table-responsive table-bordered">
                                                <div class="table-responsive">
                                                    <table class="table " style="width: 100%; margin-bottom: 0;">
                                                        <tbody>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>{{ __('project.project_id') }}</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ $ProjectData->project_unique_id }}
                                                                </td>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>{{ __('common.reporter_name') }}</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ getUsername($ProjectData->reporter_id) }}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>{{ __('common.des_name') }}</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ getDesignationname($ProjectData->designation) }}
                                                                </td>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>{{ __('common.created_date_time') }}</b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ Displaydatetimeformat($ProjectData->created_date_time) }}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>{{ __('common.company_name') }}</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ getCompanyname(isset($ProjectData->company_id) ? $ProjectData->company_id : '-') }}
                                                                </td>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>{{ __('common.loc_name') }}</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ getLocationname(isset($ProjectData->location_id) ? $ProjectData->location_id : '-') }}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>{{ __('common.unit_name') }}</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ getUnitname(isset($ProjectData->plant_id) ? $ProjectData->plant_id : '-') }}
                                                                </td>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>{{ __('common.dept_name') }}</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ getDepartment(isset($ProjectData->department) ? $ProjectData->department : '-') }}
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                    <div class="card p-3">
                                        <label for="" class="fw-bold p-2 btn-primary" style="font-size:18px;"
                                            id="card-header-box">{{ __('project.project_details') }}</label>
                                        <div class="card-body p-0">
                                            <div class="table-responsive table-bordered">
                                                <div class="table-responsive">
                                                    <table class="table " style="width: 100%; margin-bottom: 0;">
                                                        <tbody>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>{{ __('common.dept_name') }}</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ implode(', ', array_map(fn($id) => getDepartment($id), explode(',', $ProjectData->department_groups))) }}
                                                                </td>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>{{ __('common.employee') }}</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ implode(', ', array_map(fn($id) => getUsername($id), explode(',', $ProjectData->team_members))) }}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>{{ __('common.start_date') }}</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ Displaydateformat($ProjectData->sdate) }}
                                                                </td>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>{{ __('common.end_date') }}</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    {{ Displaydateformat($ProjectData->edate) }}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>{{ __('project.project_description') }}</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td colspan="4" style="width: 25%; text-align: left;">
                                                                    {!! $ProjectData->project_description !!}
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>

                                        </div>

                                    </div>
                                    <form method="POST" id="event_data" enctype="multipart/form-data"
                                        action="{{ admin_url('project_management/assigntask/submit') }}">
                                        @csrf
                                        <input type="hidden" name="project_id" value="{{ $ProjectData->project_id }}">
                                        <input type="hidden" name="company" value="{{ $ProjectData->company_id }}">
                                        <input type="hidden" name="location" value="{{ $ProjectData->location_id }}">
                                        <input type="hidden" name="unit" value="{{ $ProjectData->plant_id }}">
                                        <input type="hidden" name="department" value="{{ $ProjectData->department }}">
                                        <input type="hidden" name="repoted_time"
                                            value="{{ $ProjectData->created_date_time }}">
                                        <div class="col-12">
                                            <div class="card p-3">
                                                <div
                                                    class="btn-primary p-9 d-flex justify-content-between align-items-center">
                                                    <label for="" class="fw-bold p-2 btn-primary"
                                                        style="font-size:18px;"
                                                        id="card-header-box">{{ __('project.task_det') }}</label>

                                                    <span class="btn btn-xs btn-success addMore m-2">
                                                        <i class="fa fa-plus-square"></i> {{ __('common.addmore') }}
                                                    </span>
                                                </div>
                                                <div class="row g-3 rounded p-2" id="stock-section">
                                                    @if (!empty($taskData) && count($taskData) > 0)
                                                        @foreach ($taskData as $index => $task)
                                                            <div class="position-relative border p-3  rounded addmoreform1 task-box"
                                                                data-id="{{ $task->task_id }}">
                                                                <input type="hidden" name="task_id[{{ $index + 1 }}]"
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
                                                                                class="form-label require">{{ __('project.title') }}</label>
                                                                            <input type="text"
                                                                                name="title[{{ $index + 1 }}]"
                                                                                id="title" class="form-control"
                                                                                placeholder="Enter Title"
                                                                                value="{{ $task->task_title }}">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-3 mt">
                                                                        <div class="form-group form-input">
                                                                            <label
                                                                                class="form-label require">{{ __('project.title_des') }}</label>
                                                                            <input type="text"
                                                                                name="task_details[{{ $index + 1 }}]"
                                                                                id="task_details" class="form-control"
                                                                                value="{{ $task->task_description }}">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-3">
                                                                        <div class="form-group form-input">
                                                                            <label
                                                                                class="form-label require">{{ __('project.assto') }}</label>
                                                                            <select
                                                                                name="assigned_to[{{ $index + 1 }}]"
                                                                                class="form-control select2 assigned_to"
                                                                                style="width: 100%">
                                                                                <option value="">
                                                                                    {{ __('common.select_emp') }}</option>
                                                                                @foreach ($allemployee as $key => $value)
                                                                                    <option value="{{ $value->user_id }}"
                                                                                        {{ $task->assigned_to == $value->user_id ? 'selected' : '' }}>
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
                                                                                class="form-label require">{{ __('project.targetdate') }}</label>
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
                                                            class="position-relative border p-3  rounded addmoreform1 task-box">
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
                                                                            class="form-label require">{{ __('project.title') }}</label>
                                                                        <input type="text" name="title[1]"
                                                                            id="title" class="form-control"
                                                                            placeholder="Enter Title">
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-3 mt">
                                                                    <div class="form-group form-input">
                                                                        <label
                                                                            class="form-label require">{{ __('project.title_des') }}</label>
                                                                        <input type="text" name="task_details[1]"
                                                                            id="task_details" class="form-control"
                                                                            placeholder="Enter Task Description">
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-3">
                                                                    <div class="form-group form-input">
                                                                        <label
                                                                            class="form-label require">{{ __('project.assto') }}</label>
                                                                        <select name="assigned_to[1]"
                                                                            class="form-control select2 assigned_to"
                                                                            style="width: 100%">
                                                                            <option value="">
                                                                                {{ __('common.select_emp') }}
                                                                            </option>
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
                                                                            class="form-label require">{{ __('project.targetdate') }}</label>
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
        }, );
        $(document).ready(function() {
            $(document).on('submit', '#event_data', function(e) {
                e.preventDefault();
            });
            $('#event_data').validate({
                ignore: [],
                rules: {
                    'title[1]': {
                        required: true,
                        normalizer: function(value) {
                            return $.trim(value);
                        },
                        minlength: 3,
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
                        normalizer: function(value) {
                            return $.trim(value);
                        },
                        minlength: 3,
                    },
                },
                messages: {
                    'title[1]': {
                        required: "{{ __('project.task_req') }}",
                        minlength: "{{ __('common.minchar') }}",
                    },
                    'target_date[1]': {
                        required: "{{ __('project.target_req') }}",
                        uniqueEmployeeDate: "{{ __('project.emp_uni_req') }}"
                    },
                    'task_details[1]': {
                        required: "{{ __('project.task_des_req') }}",
                        minlength: "{{ __('common.minchar') }}",
                    },
                    'assigned_to[1]': {
                        required: "{{ __('project.emp_req') }}",
                    },
                },
                errorElement: 'span',
                errorPlacement: function(error, element) {
                    error.addClass('invalid-feedback');
                    console.log(element);
                    if (element.closest('.form-input').length) {
                        element.closest('.form-input').append(error);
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
                    if (!$('#event_data').valid()) {
                        return false;
                    }

                    form.submit();

                    return false;
                }
            });

            var rowCount = $('.addmoreform1').length;
            $('.addMore').click(function() {
                rowCount++;
                let inputGroup = `
                            <div class="position-relative border p-3  rounded addmoreform1 task-box" data-id="">
                                        <input type="hidden" name="task_id[${rowCount}]" value="">
                                    <button type="button"
                                        class="btn btn-sm btn-danger position-absolute delete-task10"
                                        style="top: 10px; right: 10px;">
                                        <i class="fa fa-trash "></i>
                                    </button>
                                    <div class="row">

                                    <div class="col-md-3">
                                <div class="form-group form-input">
                                    <label class="form-label require">
                                       {{ __('project.title') }} </label>
                                    <input type="text" name="title[${rowCount}]" id='title'
                                        class="form-control" placeholder=" Enter Title">
                                </div>
                            </div>
                            <div class="col-md-3 mt">
                                <div class="form-group form-input">
                                    <label class="form-label require">{{ __('project.title_des') }}</label>
                                    <input type="text" name="task_details[${rowCount}]"
                                        id='task_details' class="form-control"
                                        placeholder=" Enter Task Description">
                                </div>

                            </div>
                            <div class="col-md-3">
                                <div class="form-group form-input">
                                    <label class="form-label require">{{ __('project.assto') }}</label>
                                    <select name="assigned_to[${rowCount}]"
                                        class="form-control select2 assigned_to"
                                        style="width: 100%">
                                        <option value="">Select Employee</option>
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
                                    <label class="form-label require">{{ __('project.targetdate') }}</label>
                                    <input type="date" name="target_date[${rowCount}]"
                                        class="form-control target-date">
                                </div>
                            </div>
                            </div>

                            </div>
                        `;
                $('#stock-section').append(inputGroup);
                const startDate = "{{ $ProjectData->sdate }}";
                const endDate = "{{ $ProjectData->edate }}";
                $(".target-date").attr("min", startDate);
                $(".target-date").attr("max", endDate);
                $(".target-date").on("change", function(e) {
                    const selectedDate = $(this).val();
                });
                $('.select2').select2();
                $(`[name="title[${rowCount}]"]`).rules("add", {
                    required: true,
                    normalizer: function(value) {
                        return $.trim(value);
                    },
                    minlength: 3,
                    messages: {
                        required: "{{ __('project.task_req') }}",
                        minlength: "{{ __('common.minchar') }}",
                    }
                });
                $(`[name="task_details[${rowCount}]"]`).rules("add", {
                    required: true,
                    normalizer: function(value) {
                        return $.trim(value);
                    },
                    minlength: 3,
                    messages: {
                        required: "{{ __('project.task_des_req') }}",
                        minlength: "{{ __('common.minchar') }}",
                    }
                });
                $(`[name="assigned_to[${rowCount}]"]`).rules("add", {
                    required: true,
                    messages: {
                        required: "{{ __('project.emp_req') }}"
                    }
                });
                $(`[name="target_date[${rowCount}]"]`).rules("add", {
                    required: true,
                    uniqueEmployeeDate: true,
                    messages: {
                        required: "{{ __('project.target_req') }}",
                        uniqueEmployeeDate: "{{ __('project.emp_uni_req') }}"
                    }
                });
            });
        });

        $(document).ready(function() {
            const startDate = "{{ $ProjectData->sdate }}";
            const endDate = "{{ $ProjectData->edate }}";
            $(".target-date").attr("min", startDate);
            $(".target-date").attr("max", endDate);
            $(".target-date").on("change", function(e) {
                const selectedDate = $(this).val();
            });
        });
        $(document).on('click', '.delete-task10', function() {
            let taskBoxes = $('.task-box:visible');
            if (taskBoxes.length > 1) {
                let box = $(this).closest('.task-box');
                let taskId = box.data('id');

                Swal.fire({
                    title: "{{ __('common.are_you_sure') }}",
                    text: "{{ __('project.task_delet_mess') }}",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: "{{ __('common.yes') }}"
                }).then((result) => {
                    if (result.isConfirmed) {
                        if (taskId) {
                            $.ajax({
                                url: "{{ admin_url('project_management/taskdata/delete') }}",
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
                                        Swal.fire('Error',
                                            '{{ __('project.swalerror') }}',
                                            'error');
                                    }
                                },
                                error: function() {
                                    Swal.fire('Error', '{{ __('project.netwerror') }}',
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
                    title: '{{ __('project.warning') }}',
                    text: '{{ __('project.atleast_one_task_required') }}',
                    confirmButtonColor: '#d33'
                });
            }
        });
    </script>
@endpush
