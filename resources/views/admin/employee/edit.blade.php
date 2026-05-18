@extends('admin.layouts.layout')
@section('title', ' Edit Employee')
@section('pageurl', url('employee/list'))
@section('content')
<!-- Start::app-content -->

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
                        <li class="breadcrumb-item" aria-current="page">Employee Management</li>
                        <li class="breadcrumb-item" aria-current="page">Employee </li>
                        <li class="breadcrumb-item active" aria-current="page">Employee Edit</li>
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
                                        <h5 class="card-title">Employee Edit</h5>
                                    </div>
                                    <div class="ms-auto">

                                        <x-button-back href="{{ admin_url('employee/list') }}"></x-button-back>

                                    </div>
                                </div>
                            </div>
                            <hr />
                            <form method="POST" id="employeeedit" action="{{ admin_url('employee/edit/submit') }}">
                                @csrf
                                <input type="hidden" name="id" id="id"
                                    value="{{ encryptId($employee->user_id) }}">

                                    <div>
                                        <div class="row g-3 border rounded m-3 p-2 pb-4">
                                            <label for="" class="fw-bold p-2" style="background-color:#262b66; color:white;" id="card-header-box">Personal
                                                Details</label>
                                            <div class="col-md-4 mb-2">
                                                <div class="form-group form-input">
                                                    <label class="form-label require">{{ __('common.emp_id') }}</label>
                                                    <input type="text" name="emp_id" class="form-control"
                                                        placeholder="Employee ID" value="{{ $employee->emp_id }}" readonly>
                                                </div>
                                            </div>
                                            <div class="col-md-4 mb-2">
                                                <div class="form-group form-input">
                                                    <label class="form-label require">{{ __('common.emp_name') }}</label>
                                                    <input type="text" name="emp_name" class="form-control"
                                                        placeholder="Employee Name" value="{{ $employee->emp_name }}">
                                                </div>
                                            </div>
                                            <div class="col-md-4 mb-2">
                                                <div class="form-group form-input">
                                                    <label class="form-label require">Gender</label>
                                                    <select name="gender" id="gender" class="form-control select2"
                                                        style="width: 100%;">
                                                        <option value="">Select Gender</option>
                                                        <option value="Male"
                                                            {{ $employee->gender === 'Male' ? 'selected' : '' }}>Male
                                                        </option>
                                                        <option value="Female"
                                                            {{ $employee->gender === 'Female' ? 'selected' : '' }}>Female
                                                        </option>
                                                        <option value="Other"
                                                            {{ $employee->gender === 'Other' ? 'selected' : '' }}>Other
                                                        </option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group form-input">
                                                    <label class="form-label require">Employee Type</label>
                                                    <select name="employee_type" id="employee_type"
                                                        class=" form-control select2" style="width: 100%">
                                                        <option value="">Employee Type</option>
                                                        @foreach ($employeetype as $emptype)
                                                        <option value="{{ encryptId($emptype->id) }}"
                                                            @if ($employee->employee_type == $emptype->id) selected @endif>
                                                            {{ $emptype->employee_type }}
                                                        </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4 mb-2">
                                                <div class="form-group form-input">
                                                    <label class="form-label require">{{__('common.email')}}</label>
                                                    <input type="email" name="email" id="email" class="form-control"
                                                        placeholder="{{__('common.email')}}" value="{{ $employee->email }}">
                                                </div>
                                            </div>
                                            <div class="col-md-4 mb-2">
                                                <div class="form-group form-input">
                                                    <label class="form-label require">{{__('common.dob')}}</label>
                                                    <input type="date" name="dob"
                                                        id="dob" class="form-control"
                                                        value="{{DBdateformat( $employee->dob) }}">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group form-input">
                                                    <label class="form-label require">{{__('administration.joining_date')}}</label>
                                                    <input type="date" id='joining_date' name="joining_date"
                                                        class="form-control" value="{{ DBdateformat($employee->joining_date) }}">
                                                </div>
                                            </div>
                                            <div class="col-md-4 mb-2">
                                                <div class="form-group form-input">
                                                    <label class="form-label require">Past Experience</label>
                                                    <input type="text" name="experience"
                                                        id="experience" class="form-control"
                                                        value="{{($employee->experience) }}">
                                                </div>
                                            </div>
                                            <div class="col-md-4 mb-2">
                                                <div class="form-group form-input">
                                                    <label class="form-label require">{{__('common.ph_num')}}</label>
                                                    <input type="text" name="phone_number"
                                                        id="phone_number" class="form-control"
                                                        value="{{($employee->mobile_no) }}">
                                                </div>
                                            </div>
                                            <div class="col-md-4 mb-2">
                                                <div class="form-group form-input">
                                                    <label class="form-label require">Nationality</label>
                                                    <select name="nationality" id="nationality" class="form-control select2"
                                                        style="width: 100%;">
                                                        <option value="">Select Nationality</option>
                                                        <option value="Indian"
                                                            {{ $employee->nationality === 'Indian' ? 'selected' : '' }}>Indian
                                                        </option>
                                                        <option value="Other"
                                                            {{ $employee->nationality === 'Other' ? 'selected' : '' }}>Other
                                                        </option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4 mb-2">
                                                <div class="form-group form-input">
                                                    <label class="form-label require">{{ __('common.user_role') }}</label>
                                                    <select name="role" id="role"
                                                        class="form-control select2" style="width: 100%">
                                                        <option value="">{{ __('common.select_role') }}</option>
                                                        @foreach ($userrole as $list)
                                                        <option value="{{ encryptId($list->id) }}"
                                                            @if ($employee->user_role == $list->id) selected @endif>
                                                            {{ $list->role_name }}
                                                        </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4 mb-2">
                                                <div class="form-group form-input">
                                                    <label class="form-label require">{{ __('common.des_name') }}</label>
                                                    <select name="designation" id="designation"
                                                        class=" form-control select2" style="width: 100%">
                                                        <option value="">{{ __('common.select_des') }}</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div>
                                            <div class="row g-3 border rounded mx-3 my-1 p-2 pb-4">
                                                <label for="" class="fw-bold p-2" style="background-color:#262b66; color:white;" id="card-header-box">Location
                                                    Details</label>
                                                <div class="col-md-4 mb-2">
                                                    <div class="form-group form-input">
                                                        <label class="form-label require">{{ __('common.company_name') }}</label>
                                                        <select name="company" id="company_id"
                                                            class="form-control select2" style="width: 100%">
                                                            <option value="">{{ __('common.select_comp') }}</option>
                                                            @foreach ($companyList as $list)
                                                            <option value="{{ encryptId($list->id) }}"
                                                                @if ($employee->company == $list->id) selected @endif>
                                                                {{ $list->company_name }}
                                                            </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 mb-2">
                                                    <div class="form-group form-input">
                                                        <label class="form-label require">{{ __('common.loc_name') }}</label>
                                                        <select name="location" id="location_id"
                                                            class=" form-control select2" style="width: 100%">
                                                            <option value="">{{ __('common.select_loc') }}</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 mb-2">
                                                    <div class="form-group form-input">
                                                        <label class="form-label require">{{ __('common.unit_name') }}</label>
                                                        <select name="unit" id="unit_id"
                                                            class=" form-control select2" style="width: 100%">
                                                            <option value="">{{ __('common.select_unit') }}</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 mb-2">
                                                    <div class="form-group form-input">
                                                        <label class="form-label require">{{ __('common.dept_name') }}</label>
                                                        <select name="department" id="department_id"
                                                            class=" form-control select2" style="width: 100%">
                                                            <option value="">{{ __('common.select_dept') }}</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 mb-2">
                                                    <div class="form-group form-input">
                                                        <label class="form-label require">{{ __('common.proj_name') }}</label>
                                                        <select name="project" id="project_id"
                                                            class="form-control select2" style="width: 100%">
                                                            <option value="">{{ __('common.select_proj') }}</option>
                                                            @foreach ($projectList as $list)
                                                            <option value="{{ encryptId($list->id) }}"
                                                                @if ($employee->project == $list->id) selected @endif>
                                                                {{ $list->project_name }}
                                                            </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row card-bottom d-flex">
                                                <div class="col-12 mt-2 mb-3 text-end">
                                                    <hr>
                                            
                                                    <x-button-submit></x-button-submit>
                                                    <x-button-reset class=""></x-button-reset>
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

<!-- End::app-content -->
@endsection
@push('script')
<script type="text/javascript" nonce="projectcab">
    $('#user_role').select2({
        placeholder: "Select Role",
        allowClear: true,
        closeOnSelect: true,
    });
    $(document).ready(function() {
        $('#resetform').on('click', function(e) {
            e.preventDefault();
            location.reload();
        });
    });
    $(document).ready(function() {
        var initialRoleId = $('#role').val();
        var preselectedDesignationId = "{{ encryptId($employee->designation) ?? '0' }}";
        if (initialRoleId) {
            fetchdesignations(initialRoleId, preselectedDesignationId, function() {
            });
        }
        $('#role').on('change', function() {
            var role = $(this).val();
            fetchdesignations(role, preselectedDesignationId, function() {
                $('#designation').trigger('change');
            });
        });

        function fetchdesignations(role, preselectedDesignationId, callback) {
            if (role) {
                $.ajax({
                    url: "{{ admin_url('designation/ajax-list/') }}" + role + '/' +
                        preselectedDesignationId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#designation').empty().append(
                            '<option value="">Select Designation Name</option>');
                        $.each(data, function(key, value) {
                            var selected = (value.id == preselectedDesignationId) ?
                                'selected' : '';
                            $('#designation').append('<option value="' + value.id + '" ' +
                                selected + '>' + value.name + '</option>');
                        });
                        if (callback) callback();
                    }
                });
            } else {
                $('#designation').empty().append('<option value="">Select Designation Name</option>');
            }
        }
    });
    $(document).ready(function() {
        var initialCompanyId = $('#company_id').val();
        var preselectedLocationId = "{{ encryptId($employee->location) ?? '0' }}";
        var preselectedUnitId = "{{ encryptId($employee->unit) ?? '0' }}";
        var preselectedDepartmentId = "{{ encryptId($employee->department) ?? '0' }}";
        if (initialCompanyId) {
            fetchLocations(initialCompanyId, preselectedLocationId, function() {
                var location_id = preselectedLocationId;
                fetchUnits(location_id, preselectedUnitId, function() {
                    var unit_id = preselectedUnitId;
                    fetchDepartments(unit_id, preselectedDepartmentId);
                });
            });
        }
        $('#company_id').on('change', function() {
            var company_id = $(this).val();
            fetchLocations(company_id, preselectedLocationId, function() {
                $('#location_id').trigger('change');
            });
        });
        $('#location_id').on('change', function() {
            var location_id = $(this).val();
            fetchUnits(location_id, preselectedUnitId, function() {
                $('#unit_id').trigger('change');
            });
        });
        $('#unit_id').on('change', function() {
            var unit_id = $(this).val();
            fetchDepartments(unit_id, preselectedDepartmentId, function() {
                $('#department_id').trigger('change');
            });
        });

        function fetchLocations(company_id, preselectedLocationId, callback) {
            if (company_id) {
                $.ajax({
                    url: "{{ admin_url('location/ajax-list/') }}" + company_id + '/' +
                        preselectedLocationId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#location_id').empty().append(
                            '<option value="">Select Location</option>');
                        $.each(data, function(key, value) {
                            var selected = (value.id == preselectedLocationId) ?
                                'selected' : '';
                            $('#location_id').append('<option value="' + value.id + '" ' +
                                selected + '>' + value.name + '</option>');
                        });
                        if (callback) callback();
                    }
                });
            } else {
                $('#location_id').empty().append('<option value="">Select Location</option>');
            }
        }

        function fetchUnits(location_id, preselectedUnitId, callback) {
            if (location_id) {
                $.ajax({
                    url: "{{ admin_url('unit/ajax-list/') }}" + location_id + '/' + preselectedUnitId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#unit_id').empty().append('<option value="">Select Unit</option>');
                        $.each(data, function(key, value) {
                            var selected = (value.id == preselectedUnitId) ? 'selected' :
                                '';
                            $('#unit_id').append('<option value="' + value.id + '" ' +
                                selected + '>' + value.name + '</option>');
                        });
                        if (callback) callback();
                    }
                });
            } else {
                $('#unit_id').empty().append('<option value="">Select Unit</option>');
            }
        }

        function fetchDepartments(unit_id, preselectedDepartmentId, callback) {
            if (unit_id) {
                $.ajax({
                    url: "{{ admin_url('department/ajax-list/') }}" + unit_id + '/' +
                        preselectedDepartmentId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#department_id').empty().append(
                            '<option value="">Select Department</option>');
                        $.each(data, function(key, value) {
                            var selected = (value.id == preselectedDepartmentId) ?
                                'selected' : '';
                            $('#department_id').append('<option value="' + value.id + '" ' +
                                selected + '>' + value.name + '</option>');
                        });
                        if (callback) callback();
                    }
                });
            } else {
                $('#department_id').empty().append('<option value="">Select Department</option>');
            }
        }
    });
    $.validator.addMethod(
        "pattern",
        function(value, element, regex) {
            if (this.optional(element)) {
                return true;
            }
            return regex.test(value);
        },
        "Invalid format"
    );

    jQuery.validator.addMethod("strictEmail", function(value, element) {
        return this.optional(element) || /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/.test(value);
    }, "Please enter a valid email address");
    $(function() {
        var today = new Date().toISOString().split('T')[0];
        $('#joining_date').attr('min');
        var today = new Date();
        var minAgeDate = new Date(today.setFullYear(today.getFullYear() - 18)).toISOString().split('T')[0];
        $('#dob').attr('max', minAgeDate);
        $('#employeeedit').validate({
            rules: {
                emp_name: {
                    required: true,
                    minlength: 3,
                    maxlength: 100,
                    pattern: /^[a-zA-Z0-9]{3}[a-zA-Z0-9\s\-_'"()]*$/,
                },
                email: {
                    required: true,
                    strictEmail: true,
                    remote: {
                        url: "{{ admin_url('employee/unique')}}",
                        type: 'post',
                        data: {
                            email: function() {
                                return $('#email').val();
                            },
                            id: function() {
                                return $('#id').val();
                            },

                            _token: "{{ csrf_token() }}"

                        }
                    }
                },
                gender: {
                    required: true,
                },
                employee_type: {
                    required: true,
                },
                joining_date: {
                    required: true,
                },
                dob: {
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
                nationality: {
                    required: true,
                },
                role: {
                    required: true,
                },
                designation: {
                    required: true,
                },
                company: {
                    required: true,
                },
                location: {
                    required: true,
                },
                unit: {
                    required: true,
                },
                department: {
                    required: true,
                },
                project: {
                    required: true,
                },

            },
            messages: {
                emp_name: {
                    required: "{{ __('Employee Name is Required') }}",
                    minlength: "{{ __('common.validate_min_length') }}",
                    maxlength: "Maximum Characters should not exceed 100",
                    pattern: "The first three characters must be alphanumeric.",
                },
                email: {
                    required: "{{ __('Employee Email is Required') }}",
                    strictEmail: "Please enter a valid email address",
                    remote: "{{ __('Email should be unique') }}"
                },
                employee_type: {
                    required: "{{ __('Employee Type is Required') }}",
                },
                gender: {
                    required: "{{ __('Gender is Required') }}",
                },
                joining_date: {
                    required: "{{ __('Joining Date is Required') }}",

                },
                dob: {
                    required: "{{ __('Date Of Birth is Required') }}",
                },
                experience: {
                    required: "{{ __('Experience is Required') }}",
                    pattern: "Experience must a number",

                },
                phone_number: {
                    required: "{{ __('Phone Number is Required') }}",
                    pattern: "{{ __('Phone Number must be exactly 10 digits') }}",
                },
                nationality: {
                    required: "{{ __('Select Nationality') }}",
                },
                role: {
                    required: "{{ __('Select Role') }}",
                },
                designation: {
                    required: "{{ __('Select Designation') }}",
                },
                company: {
                    required: "{{ __('Select Company') }}",
                },
                location: {
                    required: "{{ __('Select Location') }}",
                },
                unit: {
                    required: "{{ __('Select Unit') }}",
                },
                department: {
                    required: "{{ __('Select Department') }}",
                },
                project: {
                    required: "{{ __('Select Project') }}",
                },
            },
            errorElement: 'span',
            errorPlacement: function(error, element) {
                error.addClass('invalid-feedback');
                element.closest('.form-input').append(error);
            },
            highlight: function(element) {
                if ($(element).hasClass('select2-hidden-accessible')) {
                    $(element)
                        .next('.select2-container')
                        .find('.select2-selection')
                        .addClass('is-invalid');
                } else {
                    $(element).addClass('is-invalid');
                }
            },

            unhighlight: function(element) {
                if ($(element).hasClass('select2-hidden-accessible')) {
                    $(element)
                        .next('.select2-container')
                        .find('.select2-selection')
                        .removeClass('is-invalid');
                } else {
                    $(element).removeClass('is-invalid');
                }
            },

            submitHandler: function(form) {
                console.log('test');
                form.submit();

            },
            invalidHandler: function(event, validator) {
                var errors = validator.numberOfInvalids();
                console.log(errors + " field(s) are invalid");
                validator.errorList.forEach(function(error) {
                    console.log("Field: " + error.element.name + ", Error: " + error
                        .message);
                });
            }
        });
    });
</script>
@endpush
