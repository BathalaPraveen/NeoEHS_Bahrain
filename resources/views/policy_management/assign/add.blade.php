@extends('admin.layouts.layout')
@section('title', __('policy.add_assign_policy'))
@section('pageurl', admin_url('policy/assignpolicy'))
<style>
    .version-row .btn {
        height: 38px;
    }
    .version-row .form-label {
        min-height: 18px;
        margin-bottom: 6px;
    }
</style>
@section('content')
    <div class="main-content app-content">
        <div class="container-fluid main-content">
            <!--breadcrumb-->
            <div class="card page-breadcrumb d-none d-sm-flex p-2 mb-3">
                <div class="">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 p-0">
                            <li class="breadcrumb-item">
                                <a href="{{ admin_url('home') }}"><i class="bx bx-home-alt"></i></a>
                            </li>
                            <li class="breadcrumb-item" aria-current="page">{{ __('policy.policy_management') }}</li>
                            <li class="breadcrumb-item" aria-current="page"><a href="{{ admin_url('policy/assignpolicy') }}"
                                    class="">{{ __('policy.assign_policy_list') }}</a></li>
                            <li class="breadcrumb-item active" aria-current="page">{{ __('policy.assign_policy_add') }}</li>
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
                                            <h5 class="card-title">{{ __('policy.add_assign_policy') }}</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <x-button-back href="{{ admin_url('policy/assignpolicy') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <hr />
                                <div class="card">
                                    <div class="card-body">
                                        <div class="basic-form">
                                            <form method="POST" id="policyassignform"
                                                action="{{ admin_url('policy/assignpolicy/add/submit') }}"enctype="multipart/form-data">
                                                @csrf
                                                <div>
                                                    <div class="row g-3 border rounded m-2 p-2 pb-4">
                                                        <label for="" class="fw-bold p-2 bg-primary"
                                                            style="color:white; font-size:18px;" id="card-header-box">Basic
                                                            Details</label>
                                                        <input type="hidden" name="reported_by" id="reported_by"
                                                            value="{{ $user_id }}">
                                                        <div class="col-md-4">
                                                            <div class="form-group form-input">
                                                                <label class="form-label">{{ __('policy.reported_by') }}</label>
                                                                <input type="text" readonly name="DES_NAME"
                                                                    id='DES_NAME' class="form-control"
                                                                    value="{{ $username }}">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group form-input">
                                                                <label class="form-label">{{ __('common.reported_date_time') }}</label>
                                                                <input type="text" readonly name="reported_date"
                                                                    id='reported_date' class="form-control"
                                                                    value="{{ Displaydatetimeformat($currentDateTime) }}">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div>
                                                    <div class="row g-3 border rounded m-2 my-1 p-2 pb-4">
                                                        <label for="" class="fw-bold p-2 bg-primary"
                                                            style="color:white; font-size:18px;"
                                                            id="card-header-box">{{ __('common.operating_management_details') }}</label>
                                                        <div class="col-md-3">
                                                            <div class="form-group form-input">
                                                                <label
                                                                    class="form-label require">{{ __('common.company_name') }}</label>
                                                                <select name="cont_company" id="cont_company"
                                                                    class=" form-control select2" style="width: 100%">
                                                                    <option value="">
                                                                        {{ __('common.select_comp') }}</option>
                                                                    @foreach ($companyList as $company)
                                                                        <option value="{{ encryptId($company->id) }}">
                                                                            {{ $company->company_name }}</option>
                                                                    @endforeach
                                                                </select>
                                                                <span class="text-danger cont_company_error"
                                                                    style="font-size: 12px;"></span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="form-group form-input">
                                                                <label
                                                                    class="form-label require">{{ __('common.loc_name') }}</label>
                                                                <select name="cont_location" id="cont_location"
                                                                    class=" form-control select2" style="width: 100%">
                                                                    <option value="">
                                                                        {{ __('common.select_loc') }}</option>
                                                                </select>
                                                                <span class="text-danger cont_location_error"
                                                                    style="font-size: 12px;"></span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="form-group form-input">
                                                                <label
                                                                    class="form-label require">{{ __('common.unit_name') }}</label>
                                                                <select name="cont_unit" id="cont_unit"
                                                                    class=" form-control select2" style="width: 100%">
                                                                    <option value="">
                                                                        {{ __('common.select_unit') }}</option>
                                                                </select>
                                                                <span class="text-danger cont_unit_error"
                                                                    style="font-size: 12px;"></span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="form-group form-input">
                                                                <label
                                                                    class="form-label require">{{ __('common.dept_name') }}</label>
                                                                <select name="cont_dept" id="cont_dept"
                                                                    class=" form-control select2" style="width: 100%">
                                                                    <option value="">
                                                                        {{ __('common.select_dept') }}</option>
                                                                </select>
                                                                <span class="text-danger cont_dept_error"
                                                                    style="font-size: 12px;"></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div>
                                                    <div class="row g-3 border rounded m-2 my-2 p-2 pb-4">
                                                        <label for="" class="fw-bold p-2 bg-primary"
                                                            style="color:white; font-size:18px;"
                                                            id="card-header-box">{{ __('policy.policy_list_detail') }}</label>
                                                        <div class="col-md-4">
                                                            <div class="form-group form-input">
                                                                <label class="form-label require">{{ __('policy.policy_category') }}</label>
                                                                <select name="category" id="category"
                                                                    class=" form-control select2" style="width: 100%">
                                                                    <option value="">
                                                                       {{ __('policy.select_category') }}</option>
                                                                    @foreach ($PolicyCat as $cat)
                                                                        <option value="{{ encryptId($cat->id) }}">
                                                                            {{ $cat->category }}</option>
                                                                    @endforeach
                                                                </select>
                                                                <span class="text-danger category_error"
                                                                    style="font-size: 12px;"></span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group form-input">
                                                                <label class="form-label require">{{ __('policy.policy_type') }}</label>
                                                                <select name="policy_type" id="policy_type"
                                                                    class=" form-control select2" style="width: 100%">
                                                                    <option value="">
                                                                        {{ __('policy.select_policy_type') }}</option>
                                                                </select>
                                                                <span class="text-danger policy_type_error"
                                                                    style="font-size: 12px;"></span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group form-input">
                                                                <label class="form-label require">{{ __('policy.policy_name') }}</label>
                                                                <select name="policyname" id="policyname"
                                                                    class=" form-control select2" style="width: 100%">
                                                                    <option value="">
                                                                        {{ __('policy.select_policy_name') }}</option>
                                                                    @foreach ($PolicyName as $polname)
                                                                        <option value="{{ encryptId($polname->id) }}">
                                                                            {{ $polname->policy_name }}</option>
                                                                    @endforeach
                                                                </select>
                                                                <span class="text-danger category_error"
                                                                    style="font-size: 12px;"></span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4 form-input">
                                                            <label class="form-label require">{{ __('common.start_date') }}</label>
                                                            <input type="text" name="start_date" id="start_date"
                                                                class="form-control">
                                                            <span class="text-danger other_cert_start_date_error"
                                                                style="font-size: 12px;"></span>
                                                        </div>
                                                        <div class="col-md-4 form-input">
                                                            <label class="form-label require">{{ __('common.end_date') }}</label>
                                                            <input type="text" name="end_date" id="end_date"
                                                                class="form-control">
                                                            <span class="text-danger other_cert_end_date_error"
                                                                style="font-size: 12px;"></span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row g-3 border rounded m-2 my-2 p-2 pb-4">
                                                    <label for="" class="fw-bold p-2 bg-primary"
                                                        style="color:white; font-size:18px;" id="card-header-box">{{ __('common.employee_details') }}</label>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label
                                                                class="form-label require">{{ __('common.dept_name') }}</label>
                                                            <select name="department[]" id="department"
                                                                class="form-control select2" multiple style="width: 100%">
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
                                                            <select name="employee[]" id="employee"
                                                                class="form-control select2" multiple style="width: 100%">
                                                                <option value="">{{ __('common.select_emp') }}
                                                                </option>
                                                            </select>
                                                            <span class="text-danger employee_error"
                                                                style="font-size: 12px;"></span>
                                                        </div>
                                                    </div>
                                                </div>
                                        </div>
                                        <hr>
                                        <div class="submit-buttons" style="text-align: center;">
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
    </div>
    </div>
    </div>
@stop
@push('script')
    <script type="text/javascript" nonce="projectcab">
        $("#start_date").datepicker({
            autoclose: true,
            format: 'dd-mm-yyyy',
            startDate: new Date()
        }).on('changeDate', function(e) {
            var startDate = e.date;
            $('#end_date').val('');
            $('#end_date').datepicker('setStartDate', startDate);
        });
        $("#end_date").datepicker({
            autoclose: true,
            format: 'dd-mm-yyyy',
            startDate: new Date()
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
                        alert('{{ __('policy.error_fetch_locations') }}');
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
                        alert('{{ __('policy.error_fetch_unit') }}');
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
                        alert('{{ __('policy.error_fetch_department') }}');
                    }
                });
            } else {
                $('#cont_dept').empty().append('<option value="">{{ __('common.select_dept') }}</option>');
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
                        alert('{{ __('policy.error_fetch_departments') }}');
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
                    console.log("Error fetching employee list");
                }
            });
        }
        $(document).on('change', '#category', function() {
            var categoryId = $(this).val();
            if (categoryId) {
                $.ajax({
                    url: "{{ admin_url('policy/policylist/ajax-list') }}/" + categoryId + "/0",
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#policy_type').empty().append(
                            '<option value="">{{ __('policy.select_policy_type') }}</option>');
                        $.each(data, function(key, value) {
                            $('#policy_type').append('<option value="' + value.id + '">' +
                                value
                                .name + '</option>');
                        });
                        $('#policy_type').trigger('change.');
                    },
                    error: function(xhr) {
                        alert('{{ __('policy.error_fetch_policy_type') }}');
                    }
                });
            } else {
                $('#policy_type').empty().append('<option value="">{{ __('policy.select_policy_type') }}</option>');
                $('#policy_type').trigger('change.');
            }
        });
        $(document).ready(function() {
            // $(document).on('submit', '#policyassignform', function(e) {
            //     e.preventDefault();
            // });
            $('#policyassignform').validate({
                rules: {
                    cont_company: {
                        required: true,
                    },
                    cont_location: {
                        required: true,
                    },
                    cont_unit: {
                        required: true,
                    },
                    cont_dept: {
                        required: true,
                    },
                    category: {
                        required: true,
                    },
                    policy_type: {
                        required: true,
                    },
                    start_date: {
                        required: true,
                    },
                    end_date: {
                        required: true,
                    },
                    policyname: {
                        required: true,
                    },
                    "employee[]": {
                        required: true
                    },
                    "department[]": {
                        required: true
                    },
                },
               messages: {
                    cont_company: {
                        required: "{{ __('common.company_name_required') }}",
                    },
                    cont_location: {
                        required: "{{ __('common.location_name_required') }}",
                    },
                    cont_unit: {
                        required: "{{ __('common.unit_name_required') }}",
                    },
                    cont_dept: {
                        required: "{{ __('common.department_name_required') }}",
                    },
                    category: {
                        required: "{{ __('policy.policy_category_required') }}",
                    },
                    policy_type: {
                        required: "{{ __('policy.policy_type_required') }}",
                    },
                    start_date: {
                        required: "{{ __('common.start_date_required') }}",
                    },
                    end_date: {
                        required: "{{ __('common.end_date_required') }}",
                    },
                    policyname: {
                        required: "{{ __('policy.policy_name_required') }}",
                    },
                    "employee[]": {
                        required: "{{ __('common.employee_required') }}"
                    },
                    "department[]": {
                        required: "{{ __('common.department_required') }}"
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
                // submitHandler: function(form) {
                //     if ($(form).valid()) {
                //         form
                //             .submit();
                //     }
                //     return false;
                // }
            });
        });
        $(document).on('submit', '#policyassignform', function(e) {

    e.preventDefault(); // stop normal submit

    const form = this;

    // run validation manually
    if (!$(form).valid()) {
        return;
    }

    Swal.fire({
        title: '{{ __('common.are_you_sure') }}',
        text: '{{ __('policy.submit_confirm_message') }}',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#0cac1a',
        cancelButtonColor: '#d33',
        confirmButtonText: '{{ __('common.yes') }}',
        cancelButtonText: '{{ __('common.no') }}'
    }).then((result) => {

        if (result.isConfirmed) {
            form.submit(); // final submit
        }

    });

});
    </script>
@endpush
