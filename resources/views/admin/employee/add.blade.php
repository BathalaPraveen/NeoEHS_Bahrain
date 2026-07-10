@extends('admin.layouts.layout')
@section('title', __('administration.employee_add'))
@section('pageurl', admin_url('employee/list'))
@section('content')
@push('style')
<style>
    .require::after {
        content: ' *';
        color: red;
    }
    .mb-3 {
        margin-bottom: 1.5rem !important;
    }
</style>
@endpush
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
                        <li class="breadcrumb-item" aria-current="page">{{ __('administration.administration') }}</li>
                        <li class="breadcrumb-item" aria-current="page">{{ __('administration.emp_manag') }}</li>
                        <li class="breadcrumb-item" aria-current="page"><a href="{{ admin_url('employee/list') }}">{{ __('administration.employee_list') }}</a> </li>
                        <li class="breadcrumb-item active" aria-current="page">{{ __('administration.employee_add') }}</li>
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
                                        <h5 class="card-title">{{ __('administration.employee_add') }}</h5>
                                    </div>
                                    <div class="ms-auto">
                                        <x-button-back href="{{ admin_url('employee/list') }}"></x-button-back>
                                    </div>
                                </div>
                            </div>
                            <hr />
                            <form id="employeeadd" novalidate method="POST"
                                action="{{ admin_url('employee/add/submit') }}">
                                @csrf
                                <div class="row">
                                    <div>
                                        <div class="row g-3 border rounded m-2 p-2 pb-4">
                                           <label for=""
                                                class="fw-bold p-2 btn-primary" style="font-size:18px;"
                                                id="card-header-box">{{__('common.personal_details')}}</label>
                                            <div class="col-md-4">
                                                <div class="form-group form-input">
                                                    <label class="form-label require">{{ __('common.emp_id')
                                                            }}</label>
                                                    <input type="text" name="emp_id" id="emp_id"
                                                        class="form-control" placeholder="{{ __('common.emp_id') }}">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group form-input">
                                                    <label class="form-label require">{{ __('common.emp_name')
                                                            }}</label>
                                                    <input type="text" name="emp_name" id='emp_name'
                                                        class="form-control" placeholder="{{ __('common.emp_name') }}">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group form-input">
                                                    <label class="form-label require">{{ __('administration.emp_type') }}</label>
                                                    <select name="employee_type" id="employee_type"
                                                        class=" form-control select2" style="width: 100%">
                                                        <option value="">{{ __('administration.select_emp_type') }}</option>
                                                        @foreach ($employeetype as $employee)
                                                        <option value="{{ encryptId($employee->id) }}">
                                                            {{ $employee->employee_type }}
                                                        </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4 mb-2">
                                                <div class="form-group form-input">
                                                    <label class="form-label require">{{ __('common.gender') }}</label>
                                                    <select name="gender" id="gender"
                                                        class="form-control select2" style="width: 100%;">
                                                        <option value="">{{ __('common.select_gender') }}</option>
                                                        <option value="Male">{{ __('common.male') }}</option>
                                                        <option value="Female">{{ __('common.female') }}</option>
                                                        <option value="Other">{{ __('common.other') }} </option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group form-input">
                                                    <label class="form-label require">{{__('common.email')}}</label>
                                                    <input type="text" id='email' name="email" class="form-control"
                                                        placeholder="{{__('common.email')}}">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group form-input">
                                                    <label class="form-label require">{{__('common.dob')}}</label>
                                                    <input type="date" id='dob' name="dob" class="form-control">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group form-input">
                                                    <label
                                                        class="form-label require">{{__('administration.joining_date')}}</label>
                                                    <input type="date" id='joining_date' name="joining_date"
                                                        class="form-control">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group form-input">
                                                    <label class="form-label require">{{ __('common.past_experience') }}</label>
                                                    <input type="text" id="experience" name="experience"
                                                        class="form-control" placeholder="{{ __('common.past_experience') }}">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group form-input">
                                                    <label
                                                        class="form-label require">{{__('common.ph_num')}}</label>
                                                    <input type="text" id='phone_number' name="phone_number"
                                                        class="form-control" placeholder="Enter Phone Number">
                                                </div>
                                            </div>
                                            <div class="col-md-4 mb-2">
                                                <div class="form-group form-input">
                                                    <label class="form-label require">{{ __('common.nationality') }}</label>
                                                    <select name="nationality" id="nationality"
                                                        class="form-control select2" style="width: 100%;">
                                                        <option value="">{{ __('common.select_nationality') }}</option>
                                                        <option value="Indian">{{ __('common.indian') }}</option>
                                                        <option value="Other">{{ __('common.other') }} </option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group form-input">
                                                    <label class="form-label require">{{ __('common.user_role')
                                                            }}</label>
                                                    <select name="role" id="role"
                                                        class=" form-control select2" style="width: 100%">
                                                        <option value="">{{ __('common.select_role') }}</option>
                                                        @foreach ($roleList as $role)
                                                        <option value="{{ encryptId($role->id) }}">
                                                            {{ $role->role_name }}
                                                        </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group form-input">
                                                    <label class="form-label require">{{ __('common.des_name')
                                                            }}</label>
                                                    <select name="designation" id="designation"
                                                        class=" form-control select2" style="width: 100%">
                                                        <option value="">{{ __('common.select_des') }}</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="row g-3 border rounded m-2 my-1 p-2 pb-4">
                                          <label for=""
                                                class="fw-bold p-2 btn-primary" style="font-size:18px;"
                                                id="card-header-box">{{__('common.loc_details')}}</label>
                                            <div class="col-md-4">
                                                <div class="form-group form-input">
                                                    <label class="form-label require">{{ __('common.company_name')
                                                            }}</label>
                                                    <select name="company_id" id="company_id"
                                                        class=" form-control select2" style="width: 100%">
                                                        <option value="">{{ __('common.select_comp') }}</option>
                                                        @foreach ($companyList as $company)
                                                        <option value="{{ encryptId($company->id) }}">
                                                            {{ $company->company_name }}
                                                        </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group form-input">
                                                    <label class="form-label require">{{ __('common.loc_name')
                                                            }}</label>
                                                    <select name="location_id" id="location_id"
                                                        class=" form-control select2" style="width: 100%">
                                                        <option value="">{{ __('common.select_loc') }}</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group form-input">
                                                    <label class="form-label require">{{ __('common.unit_name')
                                                            }}</label>
                                                    <select name="unit_id" id="unit_id"
                                                        class=" form-control select2" style="width: 100%">
                                                        <option value="">{{ __('common.select_unit') }}</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group form-input">
                                                    <label class="form-label require">{{ __('common.dept_name')
                                                            }}</label>
                                                    <select name="department_name" id="department_name"
                                                        class=" form-control select2" style="width: 100%">
                                                        <option value="">{{ __('common.select_dept') }}</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group form-input">
                                                    <label class="form-label require">{{ __('common.proj_name')
                                                            }}</label>
                                                    <select name="project_id" id="project_id"
                                                        class=" form-control select2" style="width: 100%">
                                                        <option value="">{{ __('common.select_proj') }}</option>
                                                        @foreach ($projectList as $project)
                                                        <option value="{{ encryptId($project->id) }}">
                                                            {{ $project->project_name }}
                                                        </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row card-bottom d-flex">
                                    <div class="col-12 mt-2 mb-3 text-center">
                                        <hr>
                                        <x-button-reset class=""></x-button-reset>
                                        <x-button-submit></x-button-submit>
                                    </div>
                                </div>
                        </div>
                    </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<!--end row-->
</div>
</div>
@stop
@push('script')
<script type="text/javascript" nonce="projectcab">
    $.validator.addMethod(
        "pattern",
        function(value, element, param) {
            if (this.optional(element)) {
                return true;
            }
            if (typeof param === 'string') {
                param = new RegExp(param);
            }
            return param.test(value);
        },
        "Invalid format"
    );
    $(document).ready(function() {
        $('#resetform').on('click', function(e) {
            e.preventDefault();
            location.reload();
        });
    });
    $(document).on('change', '#role', function() {
        var roleId = $(this).val();
        if (roleId) {
            $.ajax({
                url: "{{ admin_url('designation/ajax-list') }}/" + roleId + "/0",
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    $('#designation').empty().append('<option value="">{{ __('common.select_des') }}</option>');
                    $.each(data, function(key, value) {
                        $('#designation').append('<option value="' + value.id + '">' + value
                            .name + '</option>');
                    });
                    $('#designation').trigger('change.');
                },
                error: function(xhr) {
                    alert(__('common.er_fet_desig'));
                }
            });
        } else {
            $('#designation').empty().append('<option value="">{{ __('common.select_des') }}</option>');
            $('#designation').trigger('change.');
        }
    });
    $(document).on('change', '#company_id', function() {
        var companyId = $(this).val();
        if (companyId) {
            $.ajax({
                url: "{{ admin_url('location/ajax-list') }}/" + companyId + "/0",
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    $('#location_id').empty().append('<option value="">{{ __('common.select_loc') }}</option>');
                    $.each(data, function(key, value) {
                        $('#location_id').append('<option value="' + value.id + '">' + value
                            .name + '</option>');
                    });
                    $('#location_id').trigger('change.');
                },
                error: function(xhr) {
                    alert(__('common.er_fet_loc'));
                }
            });
        } else {
            $('#location_id').empty().append('<option value="">{{ __('common.select_loc') }}</option>');
            $('#location_id').trigger('change.');
        }
    });
    $(document).on('change', '#location_id', function() {
        var locationId = $(this).val();
        if (locationId) {
            $.ajax({
                url: "{{ admin_url('unit/ajax-list') }}/" + locationId + "/0",
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    $('#unit_id').empty().append('<option value="">{{ __('common.select_unit') }}</option>');
                    $.each(data, function(key, value) {
                        $('#unit_id').append('<option value="' + value.id + '">' + value
                            .name + '</option>');
                    });
                    $('#unit_id').trigger('change.');
                },
                error: function(xhr) {
                    alert(__('common.er_fet_unit'));
                }
            });
        } else {
            $('#unit_id').empty().append('<option value="">{{ __('common.select_unit') }}</option>');
            $('#unit_id').trigger('change.');
        }
    });
    $(document).on('change', '#unit_id', function() {
        var departmentId = $(this).val();
        if (departmentId) {
            $.ajax({
                url: "{{ admin_url('department/ajax-list') }}/" + departmentId + "/0",
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    $('#department_name').empty().append('<option value="">{{ __('common.select_dept') }}</option>');
                    $.each(data, function(key, value) {
                        $('#department_name').append('<option value="' + value.id + '">' + value
                            .name + '</option>');
                    });
                    $('#department_name').trigger('change.');
                },
                error: function(xhr) {
                    alert(__('common.er_fet_dep'));
                }
            });
        } else {
            $('#department_name').empty().append('<option value="">{{ __('common.select_dept') }}</option>');
            $('#department_name').trigger('change.');
        }
    });
    $('#email, #emp_id').on('keyup change', function() {
        $(this).removeData('previousValue');
    });
    $(function() {
        var today = new Date().toISOString().split('T')[0];
        $('#joining_date').attr('min');
        var today = new Date();
        var minAgeDate = new Date(today.setFullYear(today.getFullYear() - 18)).toISOString().split('T')[0];
        $('#dob').attr('max', minAgeDate);
        $('#employeeadd').validate({
            rules: {
                emp_id: {
                    required: true,
                    minlength: 3,
                    maxlength: 100,
                    pattern: /^[0-9][a-zA-Z0-9\s\-_'\"()]*$/,
                    remote: {
                        url: "{{ admin_url('employee/unique')}}",
                        type: 'post',
                        data: {
                            emp_id: function() {
                                return $('#emp_id').val();
                            },
                            _token: '{{ csrf_token() }}'
                        }
                    }
                },
                employee_type: {
                    required: true,
                },
                emp_name: {
                    required: true,
                    minlength: 3,
                    maxlength: 100,
                    normalizer: function(value) {
                        return $.trim(value);
                    },
                },
                email: {
                    required: true,
                    email: true,
                    remote: {
                        url: "{{admin_url('employee/unique')}}",
                        type: 'post',
                        data: {
                            email: function() {
                                return $('#email').val();
                            },
                            _token: '{{ csrf_token() }}'
                        }
                    }
                },
                dob: {
                    required: true,
                },
                joining_date: {
                    required: true,
                },
                experience: {
                    required: true,
                    pattern: /^[0-9][a-zA-Z0-9\s\-_'"()]*$/,
                },
                phone_number: {
                    required: true,
                    pattern: /^[0-9]{10}$/,
                },
                gender: {
                    required: true,
                },
                nationality: {
                    required: true,
                },
                role: {
                    required: true,
                },
                designation: {
                    required: true,
                },
                company_id: {
                    required: true,
                },
                project_id: {
                    required: true,
                },
                location_id: {
                    required: true,
                },
                unit_id: {
                    required: true,
                },
                department_name: {
                    required: true,
                },
            },
            messages: {
                emp_id: {
                    required: "{{ __('administration.emp_id_req') }}",
                    minlength: "{{ __('common.minchar') }}",
                    maxlength: "{{ __('common.maxchar') }}",
                    pattern: "{{ __('administration.not_alphanumeric_char') }}",
                    remote: "{{ __('administration.emp_id_uniq') }}"
                },
                employee_type: {
                    required: "{{ __('administration.select_emp_type') }}",
                },
                emp_name: {
                    required: "{{ __('common.emp_name_req') }}",
                    minlength:"{{ __('common.minchar') }}",
                    maxlength: "{{ __('common.maxchar') }}",
                },
                email: {
                    required: "{{ __('administration.email_req') }}",
                    email: "{{ __('administration.valid_email') }}",
                    minlength: "{{ __('common.minchar') }}",
                    remote: "{{ __('administration.email_uniq') }}"
                },
                gender: {
                    required: "{{ __('common.select_gender') }}",
                },
                dob: {
                    required: "{{ __('administration.dob_req') }}",
                },
                joining_date: {
                    required: "{{ __('administration.doj_req') }}",
                },
                experience: {
                    required: "{{ __('administration.experience_req') }}",
                    pattern: "{{ __('administration.experience_must_num') }}",
                },
                phone_number: {
                    required: "{{ __('common.ph_num_req') }}",
                    pattern: "{{ __('common.ph_num_digits') }}",
                },
                nationality: {
                    required: "{{ __('common.select_nationality') }}",
                },
                role: {
                    required: "{{ __('common.select_role') }}",
                },
                designation: {
                    required: "{{ __('common.select_des') }}",
                },
                company_id: {
                    required: "{{ __('common.select_comp') }}",
                },
                project_id: {
                    required: "{{ __('common.select_proj') }}",
                },
                location_id: {
                    required: "{{ __('common.select_loc') }}",
                },
                unit_id: {
                    required: "{{ __('common.select_unit') }}",
                },
                department_name: {
                    required: "{{ __('common.select_dept') }}",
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
                form.submit();
            },
            invalidHandler: function(event, validator) {
                var errors = validator.numberOfInvalids();
                validator.errorList.forEach(function(error) {});
            }
        });
    });
</script>
@endpush
