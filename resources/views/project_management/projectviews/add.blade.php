@extends('admin.layouts.layout')
@section('title', __('project.project_add'))
@section('pageurl', admin_url('project_management/project/list'))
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
                            <li class="breadcrumb-item" aria-current="page">{{ __('project.project_management') }}</li>
                            <li class="breadcrumb-item" aria-current="page"><a
                                    href="{{ admin_url('project_management/project/list') }}">{{ __('project.project_list') }}</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">{{ __('project.project_add') }}</li>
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
                                            <h5 class="card-title">{{ __('project.project_add') }}</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <x-button-back
                                                href="{{ admin_url('project_management/project/list') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <hr />
                                <form id="projectAdd" novalidate method="POST"
                                    action="{{ admin_url('project_management/add/submit') }}" autocomplete="off"
                                    enctype="multipart/form-data" novalidate>
                                    @csrf
                                    <div class="row g-3 border rounded m-2 p-2 pb-4">
                                        <label for="" class="fw-bold p-2 btn-primary" style="font-size:18px;"
                                            id="card-header-box">{{ __('common.basic_detail') }}</label>
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label">{{ __('common.reporter_name') }}</label>
                                                <input type="text" readonly name="reporter_id" id='reporter_id'
                                                    class="form-control" value="{{ $username }}">
                                            </div>
                                            <input type="hidden" id="user_id" name="user_id"
                                                value="{{ $user_id }}">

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
                                                <label class="form-label">{{ __('common.created_date_time') }}</label>
                                                <input type="text" readonly name="reported_date" id='reported_date'
                                                    class="form-control"
                                                    value="{{ Displaydatetimeformat($currentDateTime) }}">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row g-3 border rounded m-2 p-2 pb-4">
                                        <label for="" class="fw-bold p-2 btn-primary" style="font-size:18px;"
                                            id="card-header-box">{{ __('common.operating_management_details') }}</label>
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label require">{{ __('common.company_name') }}</label>
                                                <select name="cont_company" id="cont_company" class=" form-control select2"
                                                    style="width: 100%">
                                                    <option value="">{{ __('common.select_comp') }}</option>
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
                                                <label class="form-label require">{{ __('common.loc_name') }}</label>
                                                <select name="cont_location" id="cont_location"
                                                    class=" form-control select2" style="width: 100%">
                                                    <option value="">{{ __('common.select_loc') }}</option>
                                                </select>
                                                <span class="text-danger cont_location_error"
                                                    style="font-size: 12px;"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label require">{{ __('common.unit_name') }}</label>
                                                <select name="cont_unit" id="cont_unit" class=" form-control select2"
                                                    style="width: 100%">
                                                    <option value="">{{ __('common.select_unit') }}</option>
                                                </select>
                                                <span class="text-danger cont_unit_error" style="font-size: 12px;"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label require">{{ __('common.dept_name') }}</label>
                                                <select name="cont_dept" id="cont_dept" class=" form-control select2"
                                                    style="width: 100%">
                                                    <option value="">{{ __('common.select_dept') }}</option>
                                                </select>
                                                <span class="text-danger cont_dept_error" style="font-size: 12px;"></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row g-3 border rounded m-2 p-2 pb-4">
                                        <label for="" class="fw-bold p-2 btn-primary" style="font-size:18px;"
                                            id="card-header-box">{{ __('project.project_details') }}</label>
                                        <div class="col-md-4 mt-2">
                                            <div class="form-group form-input">
                                                <label class="form-label require">{{ __('project.project') }}</label>
                                                <select name="project_title" id="project_title"
                                                    class=" form-control select2" style="width: 100%">
                                                    <option value="">{{ __('project.select_project') }}</option>
                                                    @foreach ($projectList as $project)
                                                        <option value="{{ encryptId($project->id) }}">
                                                            {{ $project->project_name }}</option>
                                                    @endforeach
                                                </select>
                                                <span class="text-danger cont_project_error"
                                                    style="font-size: 12px;"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-4 mt-2">
                                            <div class="form-group form-input">
                                                <label class="form-label require">{{ __('common.start_date') }}</label>
                                                <input type="date" name="start_date" class="form-control start_date">
                                            </div>
                                        </div>
                                        <div class="col-md-4 mt-2">
                                            <div class="form-group form-input">
                                                <label class="form-label require">{{ __('common.end_date') }}</label>
                                                <input type="date" name="end_date" class="form-control end_date">
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group form-input">
                                                <label
                                                    class="form-label require">{{ __('project.project_description') }}</label>
                                                <textarea name="project_description" id="project_description"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row g-3 border rounded m-2 p-2 pb-4">
                                        <label for="" class="fw-bold p-2 btn-primary" style="font-size:18px;"
                                            id="card-header-box">{{ __('common.employee_details') }}</label>

                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label require">{{ __('common.dept_name') }}</label>
                                                <select name="department[]" id="department" class="form-control select2"
                                                    multiple style="width: 100%">
                                                    <option value="">{{ __('common.select_dept') }}
                                                    </option>
                                                </select>
                                                <span class="text-danger department_error"
                                                    style="font-size: 12px;"></span>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label require">{{ __('common.employee') }}</label>
                                                <select name="employee[]" id="employee" class="form-control select2"
                                                    multiple style="width: 100%">
                                                    <option value="">{{ __('common.select_emp') }}
                                                    </option>
                                                </select>
                                                <span class="text-danger employee_error" style="font-size: 12px;"></span>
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
        CKEDITOR.replace('project_description', {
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

        $.validator.addMethod("ckrequired", function(value, element) {
            let data = CKEDITOR.instances['project_description'].getData();
            let text = $('<div>').html(data).text().trim();
            return text.length > 0;
        });

        $.validator.addMethod("ckminlength", function(value, element, param) {
            let data = CKEDITOR.instances['project_description'].getData();
            let text = $('<div>').html(data).text().trim();
            return text.length >= param;
        });

        $.validator.addMethod("ckmaxlength", function(value, element, param) {
            let data = CKEDITOR.instances['project_description'].getData();
            let text = $('<div>').html(data).text().trim();
            return text.length <= param;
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
            $('#projectAdd').validate({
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
                    project_title: {
                        required: true,
                    },
                    start_date: {
                        required: true
                    },
                    end_date: {
                        required: true
                    },
                    start_time: {
                        required: true
                    },
                    end_time: {
                        required: true
                    },
                    "employee[]": {
                        required: true
                    },
                    "department[]": {
                        required: true
                    },
                    project_description: {
                        ckrequired: true,
                        ckminlength: 5,
                        ckmaxlength: 600
                    }
                },
                messages: {
                    cont_company: {
                        required: "{{ __('administration.compname_req') }}"
                    },
                    cont_unit: {
                        required: "{{ __('administration.unitname_req') }}"
                    },
                    cont_location: {
                        required: "{{ __('administration.location_name_req') }}"
                    },
                    cont_dept: {
                        required: "{{ __('administration.department_name_req') }}"
                    },
                    project_title: {
                        required: "{{ __('project.pro_title_req') }}"
                    },
                    start_date: {
                        required: "{{ __('administration.startdate_req') }}"
                    },
                    end_date: {
                        required: "{{ __('administration.enddate_req') }}"
                    },
                    start_time: {
                        required: "{{ __('administration.starttime_req') }}"
                    },
                    end_time: {
                        required: "{{ __('administration.endtime_req') }}"
                    },
                    "employee[]": {
                        required: "{{ __('administration.employee_req') }}"
                    },
                    "department[]": {
                        required: "{{ __('administration.department_req') }}"
                    },
                    project_description: {
                        ckrequired: "{{ __('project.pro_disc_req') }}",
                        ckminlength: "{{ __('administration.ckdes_min') }}",
                        ckmaxlength: "{{ __('administration.ckdes_max') }}"
                    }
                },
                errorElement: 'span',
                errorPlacement: function(error, element) {
                    if (element.attr('name') === 'project_description') {
                        error.insertAfter($('#project_description').closest('.form-input').find('.cke'))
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

            CKEDITOR.instances['project_description'].on('change', function() {
                $('#project_description').val(
                    CKEDITOR.instances['project_description'].getData()
                );
                $('#project_description').valid();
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
                            alert(__('common.er_fet_loc'));
                        }
                    });
                } else {
                    $('#cont_location').empty().append(
                        '<option value="">{{ __('common.select_loc') }}</option>');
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
                            alert(__('common.er_fet_unit'));
                        }
                    });
                } else {
                    $('#cont_unit').empty().append(
                        '<option value="">{{ __('common.select_unit') }}</option>');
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
                            alert(__('common.er_fet_dep'));
                        }
                    });
                } else {
                    $('#cont_dept').empty().append(
                        '<option value="">{{ __('common.select_dept') }}</option>');
                    $('#cont_dept').trigger('change.');
                }
                getmultidept(departmentId)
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
                            alert(__('common.er_fet_dep'));
                        }
                    });
                } else {
                    $('#department').empty().append('<option value="">{{ __('common.select_dept') }}</option>');
                    selectedDeptIds = [];
                    getEmployee([]);
                }
            }

            function getEmployee(deptIds) {
                var url = "{{ route('project_management.getmultemp') }}";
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
                        console.log(__('common.er_fet_emp'));
                    }
                });
            }

        });
    </script>
@endpush
