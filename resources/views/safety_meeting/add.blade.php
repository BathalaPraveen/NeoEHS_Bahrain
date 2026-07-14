@extends('admin.layouts.layout')
@section('title', __('safety_meeting.safety_meeting'))
@section('pageurl', admin_url('meeting/list'))
@section('content')
    <style>
        .invalid-input {
            border: 1px solid red;
        }

        span#useeafterfix\[\]-error {
            padding: 86px;
        }

        .btn-info {
            border-radius: 7px;
            color: white;
            background-color: rgb(10, 108, 255);
        }

        .btn-info:hover {
            color: white;
            background-color: rgb(10, 108, 255);
        }

        .btn-info:focus {
            color: white;
            background-color: rgb(10, 108, 255);
        }
    </style>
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
                            <li class="breadcrumb-item" aria-current="page"><a href="{{ admin_url('meeting/list') }}">{{ __('safety_meeting.safety_meeting_list') }}</a></li>
                            <li class="breadcrumb-item active" aria-current="page">{{ __('safety_meeting.add_meeting') }}</li>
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
                                            <h5 class="card-title">{{ __('safety_meeting.add_meeting') }}</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <x-button-back href="{{ admin_url('meeting/list') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <hr />
                                <form id="meetingAdd" novalidate method="POST"
                                    action="{{ admin_url('meeting/add/submit') }}" autocomplete="off"
                                    enctype="multipart/form-data" novalidate>
                                    @csrf
                                    <div class="row g-3 border rounded m-2 p-2 pb-4">
                                        <div class="container-bg p-9">
                                            <h5>{{ __('common.basic_detail') }}</h5>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label">{{ __('safety_meeting.reporter_name') }}</label>
                                                <input type="text" readonly name="report_name" id='report_name'
                                                    class="form-control" value="{{ $username }}">
                                            </div>
                                            <input type="hidden" id="user_id" name="user_id" value="{{ $user_id }}">

                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label">{{ __('common.des_name') }}</label>
                                                <input type="text" readonly name="DES_NAME" id='DES_NAME'
                                                    class="form-control" value="{{ $Designation }}">
                                                <input type="hidden" id="designation_id" name="designation_id"
                                                    value="{{ $user->designation_id }}">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label">{{ __('safety_meeting.created_date_time') }}</label>
                                                <input type="text" readonly name="reported_date" id='reported_date'
                                                    class="form-control"
                                                    value="{{ Displaydatetimeformat($currentDateTime) }}">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row g-3 border rounded m-2 p-2 pb-4">
                                        <div class="container-bg p-9">
                                            <h5>{{ __('safety_meeting.operating_management_details') }}</h5>
                                        </div>
                                        <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label
                                                                class="form-label require">{{ __('common.company_name') }}</label>
                                                            <select name="cont_company" id="cont_company"
                                                                class=" form-control select2" style="width: 100%">
                                                                <option value="">{{ __('common.select_comp') }}
                                                                </option>
                                                                @foreach ($companyList as $company)
                                                                    <option value="{{ encryptId($company->id) }}">
                                                                        {{ $company->company_name }}</option>
                                                                @endforeach
                                                            </select>
                                                            <span class="text-danger cont_company_error"
                                                                style="font-size: 12px;"></span>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label
                                                                class="form-label require">{{ __('common.loc_name') }}</label>
                                                            <select name="cont_location" id="cont_location"
                                                                class=" form-control select2" style="width: 100%">
                                                                <option value="">{{ __('common.select_loc') }}
                                                                </option>
                                                            </select>
                                                            <span class="text-danger cont_location_error"
                                                                style="font-size: 12px;"></span>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label
                                                                class="form-label require">{{ __('common.unit_name') }}</label>
                                                            <select name="cont_unit" id="cont_unit"
                                                                class=" form-control select2" style="width: 100%">
                                                                <option value="">{{ __('common.select_unit') }}
                                                                </option>
                                                            </select>
                                                            <span class="text-danger cont_unit_error"
                                                                style="font-size: 12px;"></span>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label
                                                                class="form-label require">{{ __('common.dept_name') }}</label>
                                                            <select name="cont_dept" id="cont_dept"
                                                                class=" form-control select2" style="width: 100%">
                                                                <option value="">{{ __('common.select_dept') }}
                                                                </option>
                                                            </select>
                                                            <span class="text-danger cont_dept_error"
                                                                style="font-size: 12px;"></span>
                                                        </div>
                                                    </div>
                                    </div>
                                    <div class="row g-3 border rounded m-2 p-2 pb-4">
                                        <div class="container-bg p-9">
                                            <h5>{{ __('safety_meeting.meeting_details') }}</h5>
                                        </div>
                                        <div class="col-md-4 mt-2">
                                                        <div class="form-group form-input">
                                                            <label class="form-label require">{{ __('safety_meeting.meeting_title') }}</label>
                                                            <input type="text" name="meeting_title" id='meeting_title'
                                                                class="form-control" placeholder="{{ __('safety_meeting.meeting_title_placeholder') }}">
                                                        </div>
                                                    </div>

                                                    <div class="col-md-4 mt-2">
                                                        <div class="form-group form-input">
                                                            <label class="form-label require">{{ __('common.start_date') }}</label>
                                                            <input type="date" name="start_date"
                                                                class="form-control start_date">
                                                        </div>
                                                    </div>

                                                    <div class="col-md-4 mt-2">
                                                        <div class="form-group form-input">
                                                            <label class="form-label require">{{ __('common.end_date') }}</label>
                                                            <input type="date" name="end_date"
                                                                class="form-control end_date">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4 mt-2">
                                                        <div class="form-group form-input clockpicker"
                                                            data-autoclose="true">
                                                            <label class="form-label require">{{ __('safety_meeting.start_time') }}</label>
                                                            <input type="text" name="start_time" id="start_time"
                                                                class="form-control">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4 mt-2">
                                                        <div class="form-group form-input clockpicker"
                                                            data-autoclose="true">
                                                            <label class="form-label require">{{ __('safety_meeting.end_time') }}</label>
                                                            <input type="text" name="end_time" id="end_time"
                                                                class="form-control ">
                                                        </div>
                                                    </div>

                                                    <div class="col-md-12">
                                                        <div class="form-group form-input">
                                                            <label class="form-label require">{{ __('safety_meeting.meeting_agenda') }}</label>
                                                            <textarea name="meet_agenda" id="meet_agenda"></textarea>
                                                        </div>
                                                    </div>
                                    </div>
                                    <div class="row g-3 border rounded m-2 p-2 pb-4">
                                        <div class="container-bg p-9">
                                            <h5>{{ __('safety_meeting.employee_details') }}</h5>
                                        </div>
                                        <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label
                                                                class="form-label require">{{ __('common.dept_name') }}</label>
                                                            <select name="department[]" id="department"
                                                                class="form-control select2" multiple
                                                                style="width: 100%">
                                                                <option value="">{{ __('common.select_dept') }}
                                                                </option>
                                                            </select>
                                                            <span class="text-danger department_error"
                                                                style="font-size: 12px;"></span>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label class="form-label require">{{ __('safety_meeting.employee') }}</label>
                                                            <select name="employee[]" id="employee"
                                                                class="form-control select2" multiple
                                                                style="width: 100%">
                                                                <option value="">{{ __('common.select_emp') }}
                                                                </option>
                                                            </select>
                                                            <span class="text-danger employee_error"
                                                                style="font-size: 12px;"></span>
                                                        </div>
                                                    </div>
                                    </div>
                                    <div class="row card-bottom d-flex">
                                        <div class="col-12 mt-2 mb-3 text-center">
                                            <hr>
                                            <input type="hidden" name="action_type" id="action_type" value="1">
                                            <x-button-submit></x-button-submit>
                                        </div>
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
    <script type="text/javascript" nonce="projectcab">
        CKEDITOR.replace('meet_agenda', {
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
        $('.clockpicker').clockpicker({
            autoclose: true,
            donetext: '{{ __('safety_meeting.done') }}',
            afterDone: function() {
                $('#meetingAdd').validate().element('#start_time');
                $('#meetingAdd').validate().element('#end_time');
            }
        });

        $(document).ready(function() {
            $('#resetform').on('click', function(e) {
                e.preventDefault();
                location.reload();
            });

            var today = new Date().toISOString().split('T')[0];

            $('.start_date, .end_date').attr('min', today);

            $(document).on('change', '.start_date', function() {
                var startDate = $(this).val();

                var endDateInput = $(this).closest('.row').find('.end_date');
                endDateInput.attr('min', startDate);
                endDateInput.val(startDate);
            });

            $.validator.addMethod("greaterThanStartTime", function(value, element) {
                var startDate = $('.start_date').val();
                var endDate = $('.end_date').val();
                var startTime = $('#start_time').val();
                var endTime = $('#end_time').val();

                if (!startDate || !endDate || !startTime || !endTime) {
                    return true;
                }

                function convertTo24Hour(timeStr) {
                    var match = timeStr.match(/(\d+):(\d+)\s*(AM|PM)/i);
                    if (!match) return timeStr;
                    var hours = parseInt(match[1], 10);
                    var minutes = parseInt(match[2], 10);
                    var meridian = match[3].toUpperCase();
                    if (meridian === "PM" && hours < 12) hours += 12;
                    if (meridian === "AM" && hours === 12) hours = 0;
                    return (hours < 10 ? "0" +
                        hours : hours) + ":" + (minutes < 10 ? "0" + minutes : minutes);
                }
                var startTime24 = convertTo24Hour(startTime);
                var
                    endTime24 = convertTo24Hour(endTime);
                var start = new Date(startDate + "T" + startTime24 + ":00");
                var end = new
                Date(endDate + "T" + endTime24 + ":00");
                return end.getTime() > start.getTime();
            }, "{{ __('safety_meeting.greater_end_time') }}");

            $.validator.addMethod("ckrequired", function(value, element) {
                let data = CKEDITOR.instances['meet_agenda'].getData();
                let text = $('<div>').html(data).text().trim();
                return text.length > 0;
            }, "{{ __('safety_meeting.meeting_agenda_required') }}");

            $.validator.addMethod("ckminlength", function(value, element, param) {
                let data = CKEDITOR.instances['meet_agenda'].getData();
                let text = $('<div>').html(data).text().trim();
                return text.length >= param;
            }, "{{ __('safety_meeting.meeting_agenda_min') }}");

            $.validator.addMethod("ckmaxlength", function(value, element, param) {
                let data = CKEDITOR.instances['meet_agenda'].getData();
                let text = $('<div>').html(data).text().trim();
                return text.length <= param;
            }, "{{ __('safety_meeting.meeting_agenda_max') }}");
            $('#meetingAdd').validate({
                ignore: [],
                rules: {
                    cont_company: {
                        required: true
                    },
                    cont_unit: {
                        required: true
                    },
                    cont_location: {
                        required: true
                    },
                    cont_dept: {
                        required: true
                    },
                    meeting_title: {
                        required: true,
                        normalizer: function(value) {
                            return $.trim(value);
                        },
                        minlength: 3,

                    },
                    start_date: {
                        required: true
                    },
                    end_date: {
                        required: true
                    },
                    start_time: {
                        required: true,
                        pattern: /^([01]\d|2[0-3]):([0-5]\d)$/,
                        normalizer: function(value) {
                            return $.trim(value);
                        }
                    },
                    end_time: {
                        required: true,
                        greaterThanStartTime: true,
                        pattern: /^([01]\d|2[0-3]):([0-5]\d)$/,
                        normalizer: function(value) {
                            return $.trim(value);
                        }
                    },
                    "employee[]": {
                        required: true
                    },
                    "department[]": {
                        required: true
                    },
                    meet_agenda: {
                        ckrequired: true,
                        ckminlength: 5,
                        ckmaxlength: 600
                    }
                },
                messages: {
                    cont_company: {
                        required: "{{ __('safety_meeting.company_required') }}"
                    },
                    cont_unit: {
                        required: "{{ __('safety_meeting.unit_required') }}"
                    },
                    cont_location: {
                        required: "{{ __('safety_meeting.location_required') }}"
                    },
                    cont_dept: {
                        required: "{{ __('safety_meeting.department_required') }}"
                    },
                    meeting_title: {
                        required: "{{ __('safety_meeting.meeting_title_required') }}",
                        minlength: "{{ __('safety_meeting.meeting_title_min') }}",
                    },
                    start_date: {
                        required: "{{ __('safety_meeting.start_date_required') }}"
                    },
                    end_date: {
                        required: "{{ __('safety_meeting.end_date_required') }}"
                    },
                    start_time: {
                        required: "{{ __('safety_meeting.start_time_required') }}",
                    },
                    end_time: {
                        required: "{{ __('safety_meeting.end_time_required') }}"
                    },
                    "employee[]": {
                        required: "{{ __('safety_meeting.employee_required') }}"
                    },
                    "department[]": {
                        required: "{{ __('safety_meeting.department_required') }}"
                    },
                    meet_agenda: {
                        ckrequired: "{{ __('safety_meeting.meeting_agenda_required') }}",
                        ckminlength: "{{ __('safety_meeting.meeting_agenda_min') }}",
                        ckmaxlength: "{{ __('safety_meeting.meeting_agenda_max') }}"
                    }
                },
                errorElement: 'span',
                errorPlacement: function(error, element) {
                    if (element.attr('name') === 'meet_agenda') {
                        error.insertAfter($('#meet_agenda').closest('.form-input').find('.cke'))
                            .addClass('text-danger');
                    } else {
                        error.addClass('invalid-feedback');
                        element.closest('.form-input').append(error);
                    }
                },

                highlight: function(element) {
                    $(element).addClass('is-invalid');
                },
                unhighlight: function(element) {
                    $(element).removeClass('is-invalid');
                },
                submitHandler: function(form) {
                    for (instance in CKEDITOR.instances) {
                        CKEDITOR.instances[instance].updateElement();
                    }
                    form.submit();
                    return false;
                }
            });

            CKEDITOR.instances['meet_agenda'].on('change', function() {
                $('#meet_agenda').val(
                    CKEDITOR.instances['meet_agenda'].getData()
                );
                $('#meet_agenda').valid();
            });

            $(document).on('change', '#cont_company', function() {
                var companyId = $(this).val();
                if (companyId) {
                    $.ajax({
                        url: "{{ admin_url('location/ajax-list') }}/" + companyId + "/0",
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            $('#cont_location').empty().append(
                                '<option value="">{{ __('common.select_loc') }}</option>');
                            $.each(data, function(key, value) {
                                $('#cont_location').append('<option value="' + value
                                    .id + '">' + value
                                    .name + '</option>');
                            });
                            $('#cont_location').trigger('change.');
                        },
                        error: function(xhr) {
                            alert('{{ __('safety_meeting.er_fet_loc') }}');
                        }
                    });
                } else {
                    $('#cont_location').empty().append('<option value="">{{ __('common.select_loc') }}</option>');
                    $('#cont_location').trigger('change.');
                }
            });
            $(document).on('change', '#cont_location', function() {
                var locationId = $(this).val();
                if (locationId) {
                    $.ajax({
                        url: "{{ admin_url('unit/ajax-list') }}/" + locationId + "/0",
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            $('#cont_unit').empty().append(
                                '<option value="">{{ __('common.select_unit') }}</option>');
                            $.each(data, function(key, value) {
                                $('#cont_unit').append('<option value="' + value.id +
                                    '">' + value
                                    .name + '</option>');
                            });
                            $('#cont_unit').trigger('change.');
                        },
                        error: function(xhr) {
                            alert('{{ __('safety_meeting.er_fet_unit') }}');
                        }
                    });
                } else {
                    $('#cont_unit').empty().append('<option value="">{{ __('common.select_unit') }}</option>');
                    $('#cont_unit').trigger('change.');
                }
            });
            $(document).on('change', '#cont_unit', function() {
                var departmentId = $(this).val();
                if (departmentId) {
                    $.ajax({
                        url: "{{ admin_url('department/ajax-list') }}/" + departmentId + "/0",
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            $('#cont_dept').empty().append(
                                '<option value="">{{ __('common.select_dept') }}</option>');
                            $.each(data, function(key, value) {
                                $('#cont_dept').append('<option value="' + value.id +
                                    '">' +
                                    value
                                    .name + '</option>');
                            });
                            $('#cont_dept').trigger('change.');
                        },
                        error: function(xhr) {
                            alert('{{ __('safety_meeting.er_fet_dep') }}');
                        }
                    });
                } else {
                    $('#cont_dept').empty().append('<option value="">{{ __('common.select_dept') }}</option>');
                    $('#cont_dept').trigger('change.');
                }
                getmultidept(departmentId);
                $('#employee').empty().append('<option value="">{{ __('common.select_emp') }}</option>');
            });
            $('#department').on('change', function() {
                var selected = $(this).val();
                selectedDeptIds = [selected];
                getEmployee(selectedDeptIds);
            });

            function getmultidept(departmentId) {
                if (departmentId) {
                    $.ajax({
                        url: "{{ admin_url('department/ajax-list') }}/" + departmentId + "/0",
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            let $department = $('#department');
                            $department.empty();

                            $.each(data, function(index, dept) {
                                $department.append('<option value="' + dept.id + '">' + dept
                                    .name + '</option>');
                            });
                            if (!selectedDeptIds.includes(departmentId)) {
                                selectedDeptIds.push(departmentId);
                            }

                        },
                        error: function() {
                            alert('Error fetching departments. Please try again.');
                        }
                    });
                } else {
                    $('#department').empty().append('<option value="">{{ __('common.select_dept') }}</option>');
                    selectedDeptIds = [];
                    getEmployee([]);
                }
            }

            function getEmployee(deptIds) {
                var url = "{{ route('meeting.getmultemp') }}";
                $.ajax({
                    type: 'GET',
                    url: url,
                    data: {
                        empIds: deptIds,
                        _token: '{{ csrf_token() }}'
                    },
                    traditional: true,
                    success: function(response) {
                        var $employeeSelect = $('#employee');
                        $employeeSelect.empty();
                        $.each(response.result, function(index, employee) {
                            $employeeSelect.append($('<option>', {
                                value: employee.user_id,
                                text: employee.emp_name
                            }));
                        });
                    },
                    error: function() {
                        console.log('{{ __('safety_meeting.er_fet_emp') }}');
                    }
                });
            }

        });
    </script>
@endpush
