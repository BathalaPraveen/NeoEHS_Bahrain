@extends('admin.layouts.layout')
@section('title', __('policy.edit_assign_policy'))
@section('pageurl', admin_url('policy/assignpolicy'))
<style>
    .version-row .btn {
        height: 38px;
    }
    .version-row .form-label {
        min-height: 18px;
        margin-bottom: 6px;
    }
    .file-box {
        border: 1px dashed #cfd4da;
        border-radius: 6px;
        padding: 10px 12px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: #fafafa;
    }
    .file-name {
        font-size: 13px;
        color: #495057;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        max-width: 220px;
    }
    .file-actions button {
        margin-left: 4px;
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
                            <li class="breadcrumb-item" aria-current="page">Policy Management</li>
                            <li class="breadcrumb-item" aria-current="page"><a href="{{ admin_url('policy/assignpolicy') }}"
                                    class="">Assign Policy List</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Assign Policy Edit</li>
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
                                            <h5 class="card-title">Edit Assign Policy</h5>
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
                                            <form method="POST" id="policy_form"
                                                action="{{ admin_url('policy/assignpolicy/update') }}"enctype="multipart/form-data">
                                                @csrf
                                                <div>
                                                    <div class="row g-3 border rounded m-2 p-2 pb-4">
                                                        <label for="" class="fw-bold p-2 bg-primary"
                                                            style="color:white; font-size:18px;" id="card-header-box">Basic
                                                            Details</label>
                                                        <input type="hidden" name="reported_by" id="reported_by"
                                                            value="{{ $user_id }}">
                                                        <input type="hidden" name="assignmainid" id="assignmainid"
                                                            value="{{ $AssignPolicyData->assign_auto_id }}">
                                                        <div class="col-md-4">
                                                            <div class="form-group form-input">
                                                                <label class="form-label">Reported By</label>
                                                                <input type="text" readonly name="DES_NAME"
                                                                    id='DES_NAME' class="form-control"
                                                                    value="{{ $username }}">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group form-input">
                                                                <label class="form-label">Reported Date & Time</label>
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
                                                            id="card-header-box">Operating Management Details</label>
                                                        <div class="col-md-3">
                                                            <div class="form-group form-input">
                                                                <label
                                                                    class="form-label require">{{ __('common.company_name') }}</label>
                                                                <select name="cont_company" id="cont_company"
                                                                    class=" form-control select2" style="width: 100%">
                                                                    <option value="">
                                                                        {{ __('common.select_comp') }}</option>
                                                                    @foreach ($companyList as $list)
                                                                        <option value="{{ encryptId($list->id) }}"
                                                                            @if ($AssignPolicyData->company_id == $list->id) selected @endif>
                                                                            {{ $list->company_name }}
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
                                                            id="card-header-box">Policy List Detail</label>
                                                        {{-- @dd($AssignPolicyData); --}}
                                                        <div class="col-md-4">
                                                            <div class="form-group form-input">
                                                                <label class="form-label require">Policy Category</label>
                                                                <select name="category" id="category"
                                                                    class=" form-control select2" style="width: 100%">
                                                                    <option value="">
                                                                        Select Category</option>
                                                                    @foreach ($PolicyCat as $cat)
                                                                        <option value="{{ encryptId($cat->id) }}"
                                                                            @if ($AssignPolicyData->policy_cat == $cat->id) selected @endif>
                                                                            {{ $cat->category }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                                <span class="text-danger category_error"
                                                                    style="font-size: 12px;"></span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group form-input">
                                                                <label class="form-label require">Policy Type</label>
                                                                <select name="policy_type" id="policy_type"
                                                                    class=" form-control select2" style="width: 100%">
                                                                    <option value="">
                                                                        Select Policy Type</option>
                                                                </select>
                                                                <span class="text-danger policy_type_error"
                                                                    style="font-size: 12px;"></span>
                                                            </div>
                                                        </div>
                                                        {{-- @dd($AssignPolicyData); --}}
                                                        <div class="col-md-4">
                                                            <div class="form-group form-input">
                                                                <label class="form-label require">Policy Name</label>
                                                                <select name="policyname" id="policyname"
                                                                    class=" form-control select2" style="width: 100%">
                                                                    <option value="">
                                                                        Select Policy Name</option>
                                                                    @foreach ($PolicyData as $list)
                                                                        <option value="{{ encryptId($list->id) }}"
                                                                            @if ($AssignPolicyData->policy_name == $list->id) selected @endif>
                                                                            {{ $list->policy_name }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                                <span class="text-danger category_error"
                                                                    style="font-size: 12px;"></span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4 form-input">
                                                            <label class="form-label require">Start Date</label>
                                                            <input type="text" name="start_date" id="start_date"
                                                                class="form-control"
                                                                value="{{ Displaydateformat($AssignPolicyData->start_date) }}">
                                                            <span class="text-danger other_cert_start_date_error"
                                                                style="font-size: 12px;"></span>
                                                        </div>
                                                        <div class="col-md-4 form-input">
                                                            <label class="form-label require">End Date</label>
                                                            <input type="text" name="end_date" id="end_date"
                                                                class="form-control"
                                                                value="{{ Displaydateformat($AssignPolicyData->end_date) }}">
                                                            <span class="text-danger other_cert_start_date_error"
                                                                style="font-size: 12px;"></span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row g-3 border rounded m-2 my-2 p-2 pb-4">
                                                    <label for="" class="fw-bold p-2 bg-primary"
                                                        style="color:white; font-size:18px;" id="card-header-box">Employee
                                                        Details</label>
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
                                                            <label class="form-label require">Employee</label>
                                                            <select name="employee[]" id="employee"
                                                                class="form-control select2" multiple style="width: 100%">
                                                                <option value="">{{ __('common.select_dept') }}
                                                                </option>
                                                            </select>
                                                            <span class="text-danger employee_error"
                                                                style="font-size: 12px;"></span>
                                                        </div>
                                                    </div>
                                                </div>
                                        </div>
                                        <hr>
                                        <div class="submit-button" style="text-align: right;">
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
        $(document).ready(function() {
            $("#start_date").datepicker({
                autoclose: true,
                format: 'dd-mm-yyyy',
                todayHighlight: true
            });
            $("#end_date").datepicker({
                autoclose: true,
                format: 'dd-mm-yyyy',
                todayHighlight: true
            });
        });
        $(document).ready(function() {
            var initialCompanyId = $('#cont_company').val();
            var preselectedLocationId = "{{ encryptId($AssignPolicyData->location_id) ?? '0' }}";
            var preselectedUnitId = "{{ encryptId($AssignPolicyData->unit_id) ?? '0' }}";
            var preselectedDepartmentId = "{{ encryptId($AssignPolicyData->department_id) ?? '0' }}";
            var decryptedDepartments = @json($decryptedDepartments);
            if (initialCompanyId) {
                fetchLocations(initialCompanyId, preselectedLocationId, function() {
                    var cont_location = preselectedLocationId;
                    fetchUnits(cont_location, preselectedUnitId, function() {
                        var cont_unit = preselectedUnitId;
                        fetchDepartments(cont_unit, preselectedDepartmentId);
                        getmultidept(cont_unit);
                    });
                });
            }
            $('#cont_company').on('change', function() {
                var cont_company = $(this).val();
                $('#cont_unit').empty().append('<option value="">Select Unit</option>');
                $('#cont_dept').empty().append('<option value="">Select Department</option>');
                $('#department').empty().append('<option value="">Select Department</option>');
                $('#employee').empty().append('<option value="">Select Employee</option>');
                if (cont_company) {
                    fetchLocations(cont_company, preselectedLocationId, function() {
                        $('#cont_location').trigger('change');
                    });
                }
            });
            $('#cont_location').on('change', function() {
                var cont_location = $(this).val();
                $('#cont_unit').empty().append('<option value="">Select Unit</option>');
                $('#cont_dept').empty().append('<option value="">Select Department</option>');
                $('#department').empty().append('<option value="">Select Department</option>');
                $('#employee').empty().append('<option value="">Select Employee</option>');
                if (cont_location) {
                    fetchUnits(cont_location, preselectedUnitId, function() {
                        $('#cont_unit').trigger('change');
                    });
                }
            });
            $('#cont_unit').on('change', function() {
                var cont_unit = $(this).val();
                $('#cont_dept').empty().append('<option value="">Select Department</option>');
                $('#department').empty().append('<option value="">Select Department</option>');
                $('#employee').empty().append('<option value="">Select Employee</option>');
                if (cont_unit) {
                    fetchDepartments(cont_unit, preselectedDepartmentId);
                    getmultidept(cont_unit);
                }
            });
            $('#department').on('change', function() {
                var selectedDeptIds = $(this).val();
                getEmployee(selectedDeptIds);
            });
            function getEmployee(deptIds) {
                $.ajax({
                    type: 'GET',
                    url: "{{ route('project_management.getmultemp') }}",
                    data: {
                        'empIds[]': deptIds,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        var selectedEmployees = @json($selectedEmployee);
                        var $employeeSelect = $('#employee');
                        $employeeSelect.empty();
                        $.each(response.result, function(index, employee) {
                            var isSelected = selectedEmployees.includes(employee.user_id
                                .toString());
                            $employeeSelect.append($('<option>', {
                                value: employee.user_id,
                                text: employee.emp_name,
                                selected: isSelected
                            }));
                        });
                        $employeeSelect.trigger('change');
                    },
                    error: function() {
                        console.log("Error fetching employee list");
                    }
                });
            }
            function getmultidept(cont_unit) {
                if (cont_unit) {
                    $.ajax({
                        url: "{{ admin_url('department/ajax-list') }}/" + cont_unit + "/0",
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            var selectedDepartments = @json($decryptedDepartments);
                            console.log('Preselected Departments:', selectedDepartments);
                            var $department = $('#department').empty();
                            $.each(data, function(index, dept) {
                                var isSelected = selectedDepartments.includes(dept
                                    .id.toString());
                                $department.append($('<option>', {
                                    value: dept.id,
                                    text: dept.name,
                                    selected: isSelected
                                }));
                            });
                            $department.trigger('change');
                        },
                        error: function() {
                            alert('Error fetching departments. Please try again.');
                        }
                    });
                } else {
                    $('#department').empty().append('<option value="">Select Department</option>')
                        .trigger('change');
                }
            }
            function fetchLocations(cont_company, preselectedLocationId, callback) {
                if (cont_company) {
                    $.ajax({
                        url: "{{ admin_url('location/ajax-list/') }}" + cont_company + '/' +
                            preselectedLocationId,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            $('#cont_location').empty().append(
                                '<option value="">Select Location</option>');
                            $.each(data, function(key, value) {
                                var selected = (value.id == preselectedLocationId) ?
                                    'selected' : '';
                                $('#cont_location').append('<option value="' + value
                                    .id + '" ' + selected + '>' + value.name +
                                    '</option>');
                            });
                            $('#cont_location').val(preselectedLocationId).trigger(
                                'change');
                            if (callback) callback();
                            $('#cont_location').append(
                                '<option value="">Select Location</option>');
                        }
                    });
                } else {
                    $('#cont_location').empty().append('<option value="">Select Location</option>');
                }
            }
            function fetchUnits(cont_location, preselectedUnitId, callback) {
                if (cont_location) {
                    $.ajax({
                        url: "{{ admin_url('unit/ajax-list/') }}" + cont_location + '/' +
                            preselectedUnitId,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            $('#cont_unit').empty().append(
                                '<option value="">Select Unit</option>');
                            $.each(data, function(key, value) {
                                var selected = (value.id == preselectedUnitId) ?
                                    'selected' : '';
                                $('#cont_unit').append('<option value="' + value
                                    .id + '" ' + selected + '>' + value.name +
                                    '</option>');
                            });
                            if (callback) callback();
                        }
                    });
                } else {
                    $('#cont_unit').empty().append('<option value="">Select Unit</option>');
                }
            }
            function fetchDepartments(cont_unit, preselectedDepartmentId, callback) {
                if (cont_unit) {
                    $.ajax({
                        url: "{{ admin_url('department/ajax-list/') }}" + cont_unit + '/' +
                            preselectedDepartmentId,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            $('#cont_dept').empty().append(
                                '<option value="">Select Department</option>');
                            $.each(data, function(key, value) {
                                var selected = (value.id ==
                                    preselectedDepartmentId) ? 'selected' : '';
                                $('#cont_dept').append('<option value="' + value
                                    .id + '" ' + selected + '>' + value.name +
                                    '</option>');
                            });
                            if (callback) callback();
                        }
                    });
                } else {
                    $('#cont_dept').empty().append('<option value="">Select Department</option>');
                }
            }
        });
        $(document).on('change', '#category', function() {
            var categoryId = $(this).val();
            if (categoryId) {
                $.ajax({
                    url: "{{ admin_url('policy/policylist/ajax-list') }}/" + categoryId + "/0",
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#policy_type').empty().append(
                            '<option value="">Select Policy Type</option>');
                        $.each(data, function(key, value) {
                            $('#policy_type').append('<option value="' + value.id + '">' +
                                value
                                .name + '</option>');
                        });
                        $('#policy_type').trigger('change.');
                    },
                    error: function(xhr) {
                        alert('Error fetching Policy Type. Please try again.');
                    }
                });
            } else {
                $('#policy_type').empty().append('<option value="">Select Policy Type</option>');
                $('#policy_type').trigger('change.');
            }
        });
        $(document).ready(function() {
            var initialCategoryId = $('#category').val();
            var preselectedCategoryId = "{{ encryptId($AssignPolicyData->policy_type) }}";
            if (initialCategoryId) {
                fetchPolicyType(initialCategoryId, preselectedCategoryId, function() {
                    var cont_location = preselectedCategoryId;
                });
            }
            $('#category').on('change', function() {
                var category = $(this).val();
                fetchPolicyType(category, preselectedCategoryId, function() {
                    $('#policy_type').trigger('change');
                });
            });
            function fetchPolicyType(category, preselectedCategoryId, callback) {
                if (category) {
                    $.ajax({
                        url: "{{ admin_url('policy/policylist/ajax-list/') }}" + category + '/' +
                            preselectedCategoryId,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            $('#policy_type').empty().append(
                                '<option value="">Select Policy Type</option>');
                            $.each(data, function(key, value) {
                                var selected = (value.id == preselectedCategoryId) ?
                                    'selected' : '';
                                $('#policy_type').append('<option value="' + value.id + '" ' +
                                    selected + '>' + value.name + '</option>');
                            });
                            if (callback) callback();
                        }
                    });
                } else {
                    $('#policy_type').empty().append('<option value="">Select Policy Type</option>');
                }
            }
        });
        $(document).ready(function() {
            // $(document).on('submit', '#policy_form', function(e) {
            //     e.preventDefault();
            // });
            $('#policy_form').validate({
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
                        required: "Company Name is required",
                    },
                    cont_location: {
                        required: "Location Name is required",
                    },
                    cont_unit: {
                        required: "Unit Name is required",
                    },
                    cont_dept: {
                        required: "Location Name is required",
                    },
                    category: {
                        required: "Policy Category is required",
                    },
                    policy_type: {
                        required: "Policy Type is required",
                    },
                    start_date: {
                        required: "Start Date is required",
                    },
                    end_date: {
                        required: "End Date is required",
                    },
                    policyname: {
                        required: "Policy Name is required",
                    },
                    "employee[]": {
                        required: "Employee is required"
                    },
                    "department[]": {
                        required: "Department is required"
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
        $(document).on('submit', '#policy_form', function(e) {

            e.preventDefault();

            const form = this;

            if (!$(form).valid()) {
                return;
            }

            Swal.fire({
                title: 'Are you sure?',
                text: "Do you want to update?",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#0cac1a',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes',
                cancelButtonText: 'No'
            }).then((result) => {

                if (result.isConfirmed) {
                    form.submit();
                }

            });

        });
    </script>
@endpush
