@extends('admin.layouts.layout')
@section('title', 'Emergency Alert List')
@section('pageurl', admin_url('emergency/alert'))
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

        #equipment_usage_data ul,
        #procedure_data ul {
            margin-bottom: 0;
            padding-left: 30px;
        }

        #equipment_usage_data ul li,
        #procedure_data ul li {
            list-style-type: disc;
            margin-bottom: 6px;
            color: #4a4a4a;
        }

        #contact_data td,
        #contact_data th {
            vertical-align: middle;
        }

        .table-bordered thead th {
            background-color: #f1f1f1 !important;
            color: #000 !important;
            font-weight: 600;
        }

        #equipment_usage_data ul li,
        #procedure_data ul li {
            margin-left: 12px;
            padding-left: 6px;
        }

        #equipment_usage_data ul,
        #procedure_data ul {
            padding-left: 28px;
            margin-top: 10px;
        }

        #equipment_usage_data h4 {
            margin-bottom: 8px !important;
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
                            <li class="breadcrumb-item" aria-current="page">Emergency Management</li>
                            <li class="breadcrumb-item" aria-current="page"><a
                                    href="{{ admin_url('emergency/alert') }}">Emergency Alert List</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Edit Emergency Alert</li>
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
                                            <h5 class="card-title">Edit Emergency Alert</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <x-button-back href="{{ admin_url('emergency/alert') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <hr />
                                <form id="emergencyEdit" novalidate method="POST"
                                    action="{{ admin_url('emergency/alert/update') }}" autocomplete="off"
                                    enctype="multipart/form-data" novalidate>
                                    @csrf
                                    <div class="row g-3 border rounded m-2 p-2 pb-4">
                                        <div class="container-bg p-9">
                                            <h5>Basic Details</h5>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label">Reporter Name</label>
                                                <input type="text" readonly name="reporter_id" id='reporter_id'
                                                    class="form-control" value="{{ $username }}">
                                            </div>
                                            <input type="hidden" id="user_id" name="user_id" value="{{ $user_id }}">

                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label">Designation</label>
                                                <input type="text" readonly name="DES_NAME" id='DES_NAME'
                                                    class="form-control" value="{{ $Designation }}">
                                                <input type="hidden" id="designation_id" name="designation_id"
                                                    value="{{ $user->designation_id }}">
                                            </div>
                                        </div>
                                        <input type="hidden" name="emgcy_alert_id" id="emgcy_alert_id"
                                            value="{{ $EmergencyData->emgcy_alert_id }}">

                                        <input type="hidden" name="unique_id"
                                            value="{{ $EmergencyData->alert_unique_id }}">

                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label">Created Date and Time</label>
                                                <input type="text" readonly name="reported_date" id='reported_date'
                                                    class="form-control"
                                                    value="{{ Displaydatetimeformat($currentDateTime) }}">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row g-3 border rounded m-2 p-2 pb-4">
                                        <div class="container-bg p-9">
                                            <h5>Operating Management Details</h5>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label require">{{ __('common.company_name') }}</label>
                                                <select name="cont_company" id="cont_company" class=" form-control select2"
                                                    style="width: 100%">
                                                    <option value="">{{ __('common.select_comp') }}</option>
                                                    @foreach ($companyList as $list)
                                                        <option value="{{ encryptId($list->id) }}"
                                                            @if ($EmergencyData->company_id == $list->id) selected @endif>
                                                            {{ $list->company_name }}
                                                        </option>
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
                                        <div class="container-bg p-9">
                                            <h5>Alert Details</h5>
                                        </div>
                                        <div class="col-md-4 mt-2">
                                            <div class="form-group form-input">
                                                <label class="form-label require">Disaster Type</label>
                                                <select name="disaster" id="disaster" class=" form-control select2"
                                                    style="width: 100%">
                                                    <option value="">Select Disaste</option>
                                                    @foreach ($typ_disaster as $disaster)
                                                        <option value="{{ encryptId($disaster->id) }}"
                                                            @if ($EmergencyData->disaster_type_id == $disaster->id) selected @endif>
                                                            {{ $disaster->typeof_disasters }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <span class="text-danger disaster_error" style="font-size: 12px;"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group form-input">
                                                <label class="form-label require">Decription</label>
                                                <textarea name="description" id="description" class="form-control">{{ $EmergencyData->description }}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <div id="emergency_details_section" style="display:none;">
                                        <!-- Equipment and Usage -->
                                        <div class="row g-3 border rounded m-2 p-2 pb-4">
                                            <div class="container-bg p-9">
                                                <h5>Equipment and its usage</h5>
                                            </div>

                                            <div class="col-md-12">
                                                <div id="equipment_usage_data"></div>
                                            </div>
                                        </div>
                                        <!-- Procedures -->
                                        <div class="row g-3 border rounded m-2 p-2 pb-4">
                                            <div class="container-bg p-9">
                                                <h5>Procedures To Follow</h5>
                                            </div>

                                            <div class="col-md-12">
                                                <div id="procedure_data"></div>
                                            </div>
                                        </div>
                                        <!-- Emergency Contact -->
                                        <div class="row g-3 border rounded m-2 p-2 pb-4">
                                            <div class="container-bg p-9">
                                                <h5>Emergency Contact Details</h5>
                                            </div>
                                            <div class="col-md-12">
                                                <table class="table table-bordered mb-0">
                                                    <thead class="table-light">
                                                        <tr>
                                                            <th width="40%">Name</th>
                                                            <th width="60%">Contact</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="contact_data"></tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row g-3 border rounded m-2 p-2 pb-4">
                                        <div class="container-bg p-9">
                                            <h5>Employee Details</h5>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label require">{{ __('common.dept_name') }}</label>
                                                <select name="department[]" id="department" class="form-control select2"
                                                    multiple style="width: 100%">
                                                </select>
                                                <span class="text-danger department_error"
                                                    style="font-size: 12px;"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label require">Employee</label>
                                                <select name="employee[]" id="employee" class="form-control select2"
                                                    multiple style="width: 100%">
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
        CKEDITOR.replace('description', {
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

        $(document).ready(function() {
            $('#resetform').on('click', function(e) {
                e.preventDefault();
                location.reload();
            });

            var today = new Date().toISOString().split('T')[0];
            $('.start_date, .end_date').attr('min', today);
            $(document).on('change', '.start_date', function() {
                var startDate = $(this).val();
                $('.end_date').attr('min', startDate);
            });

            $.validator.addMethod("ckrequired", function(value, element) {

                let data = CKEDITOR.instances['description'].getData();
                let text = $('<div>').html(data).text().trim();

                return text.length > 0;

            }, "Project Description is required");


            $.validator.addMethod("ckminlength", function(value, element, param) {

                let data = CKEDITOR.instances['description'].getData();
                let text = $('<div>').html(data).text().trim();

                return text.length >= param;

            }, "Minimum 5 characters required");
            $.validator.addMethod("ckmaxlength", function(value, element, param) {
                let data = CKEDITOR.instances['description'].getData();
                let text = $('<div>').html(data).text().trim();
                return text.length <= param;
            }, "Maximum 600 characters allowed");

            $('#emergencyEdit').validate({
                ignore: ":hidden:not(#description)",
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
                    disaster: {
                        required: true,
                    },
                    "employee[]": {
                        required: true
                    },
                    "department[]": {
                        required: true
                    },
                    description: {
                        ckrequired: true,
                        ckminlength: 5,
                        ckmaxlength: 600
                    }
                },
                messages: {
                    cont_company: {
                        required: "Company Name is required"
                    },
                    cont_unit: {
                        required: "Unit Name is required"
                    },
                    cont_location: {
                        required: "Location Name is required"
                    },
                    cont_dept: {
                        required: "Department Name is required"
                    },
                    disaster: {
                        required: "Disaster is required"
                    },
                    start_date: {
                        required: "Start date is required"
                    },
                    end_date: {
                        required: "End date is required"
                    },
                    start_time: {
                        required: "Start time is required"
                    },
                    end_time: {
                        required: "End time is required"
                    },
                    "employee[]": {
                        required: "Employee is required"
                    },
                    "department[]": {
                        required: "Department is required"
                    },
                    description: {
                        ckrequired: "Description is required",
                        ckminlength: "Minimum 5 characters required",
                        ckmaxlength: "Maximum 600 characters allowed"
                    }
                },
                errorElement: 'span',
                errorPlacement: function(error, element) {

                    if (element.attr('name') === 'description') {
                        error.insertAfter($('#description').closest('.form-input').find('.cke'))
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
                    for (let instance in CKEDITOR.instances) {
                        CKEDITOR.instances[instance].updateElement();
                    }
                    form.submit();
                }
            });
            CKEDITOR.instances['description'].on('change', function() {
                $('#description').val(
                    CKEDITOR.instances['description'].getData()
                );
                $('#description').valid();
            });
            $(document).on('click', '.delete-equipment', function() {
                if ($('.equip_box').length <= 1) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'At least one equipment is required',
                        confirmButtonText: 'OK'
                    });
                } else {
                    $(this).closest('.equip_box').remove();
                }
            });
            $(document).ready(function() {
                var initialCompanyId = $('#cont_company').val();
                var preselectedLocationId = "{{ encryptId($EmergencyData->location_id) ?? '0' }}";
                var preselectedUnitId = "{{ encryptId($EmergencyData->unit_id) ?? '0' }}";
                var preselectedDepartmentId = "{{ encryptId($EmergencyData->department_id) ?? '0' }}";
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
                    $('#department').empty();
                    $('#employee').empty();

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
                    $('#department').empty();
                    $('#employee').empty();
                    if (cont_location) {
                        fetchUnits(cont_location, preselectedUnitId, function() {
                            $('#cont_unit').trigger('change');
                        });
                    }
                });
                $('#cont_unit').on('change', function() {
                    var cont_unit = $(this).val();
                    $('#cont_dept').empty().append('<option value="">Select Department</option>');
                    $('#department').empty();
                    $('#employee').empty();
                    if (cont_unit) {
                        fetchDepartments(cont_unit, preselectedDepartmentId);
                        getmultidept(cont_unit);
                    }
                });
                $('#department').on('change', function() {
                    let selected = $(this).val() || [];

                    if (selected.includes('all')) {
                        let allDeptIds = $(this).find('option:not([value="all"])').map(function() {
                            return $(this).val();
                        }).get();

                        $(this).val(allDeptIds).trigger('change.select2');
                        getEmployee(allDeptIds);
                    } else {
                        getEmployee(selected);
                    }
                });
                $(document).on('change', '#employee', function() {
                    let selected = $(this).val() || [];

                    if (selected.includes('all')) {
                        let allEmpIds = $(this).find('option:not([value="all"])').map(function() {
                            return $(this).val();
                        }).get();

                        $(this).val(allEmpIds).trigger('change.select2');
                    }
                });
                function getEmployee(deptIds) {
                    if (!deptIds || deptIds.length === 0) {
                        $('#employee').empty();
                        return;
                    }
                    deptIds = deptIds.filter(id => id !== 'all');
                    $.ajax({
                        type: 'GET',
                        url: "{{ route('emergency.alert.getmultemp') }}",
                        data: {
                            'empIds[]': deptIds, 
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            var selectedEmployees = @json($selectedEmployee);
                            var $employeeSelect = $('#employee');
                            $employeeSelect.empty();

                            $.each(response.result, function(index, employee) {
                                var isSelected = selectedEmployees.includes(employee.user_id.toString());
                                $employeeSelect.append($('<option>', {
                                    value: employee.user_id,
                                    text: employee.emp_name,
                                    selected: isSelected
                                }));
                            });
                            if (response.result.length > 0) {
                                $employeeSelect.append('<option value="all">-- Select All Employees --</option>');
                            }

                            $employeeSelect.trigger('change.select2');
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

                                var $department = $('#department').empty();
                                $.each(data, function(index, dept) {
                                    var isSelected = selectedDepartments.includes(dept.id.toString());
                                    $department.append($('<option>', {
                                        value: dept.id,
                                        text: dept.name,
                                        selected: isSelected
                                    }));
                                });

                                if (data.length > 0) {
                                    $department.append('<option value="all">-- Select All Departments --</option>');
                                }

                                $department.trigger('change');
                            },
                            error: function() {
                                alert('Error fetching departments. Please try again.');
                            }
                        });
                    } else {
                        $('#department').empty().trigger('change');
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
                $(document).on('change', '#disaster', function() {
                    let disasterId = $(this).val();
                    if (disasterId != '') {
                        $.ajax({
                            url: "{{ route('emergency.alert.disaster.details') }}",
                            type: "GET",
                            data: {
                                disaster_id: disasterId
                            },
                            success: function(response) {
                                $('#emergency_details_section').show();

                                let equipmentHtml = '';
                                if (Object.keys(response.equipmentUsage).length > 0) {
                                    $.each(response.equipmentUsage, function(
                                        equipmentId,
                                        equipmentGroup) {
                                        let equipmentName = equipmentGroup[0]
                                            .equipment_type;
                                        equipmentHtml += `
                                            <div class="mb-2">

                                                <h4 class="fw-bold text-dark mb-2" style="font-size:32px;">
                                                    ${equipmentName}
                                                </h4>

                                                <ul style="padding-left:20px;">
                                        `;
                                        $.each(equipmentGroup, function(index,
                                            item) {
                                            let steps = item
                                                .equipment_steps.split(
                                                    ',');
                                            $.each(steps, function(i,
                                                step) {
                                                equipmentHtml += `
                                                <li class="mb-1">
                                                    ${step.trim()}
                                                </li>
                                            `;
                                            });
                                        });
                                        equipmentHtml += `
                                            </ul>
                                        </div>
                                    `;
                                    });
                                } else {

                                    equipmentHtml = `
                                    <p>No equipment or usage steps found for this disaster type.</p>
                                `;
                                }
                                $('#equipment_usage_data').html(equipmentHtml);

                                let procedureHtml = '';
                                if (response.procedures.length > 0) {
                                    procedureHtml += '<ul class="mb-0">';
                                    $.each(response.procedures, function(key, value) {
                                        procedureHtml += `
                                        <li>${value.procedures}</li>
                                    `;
                                    });

                                    procedureHtml += '</ul>';
                                } else {
                                    procedureHtml = `
                                    <p class="mb-0">
                                        No procedure steps found for this disaster type.
                                    </p>
                                `;
                                }
                                $('#procedure_data').html(procedureHtml);

                                let contactHtml = '';
                                if (response.contacts.length > 0) {
                                    $.each(response.contacts, function(key, value) {
                                        contactHtml += `
                                        <tr>
                                            <td>${value.emp_name}</td>
                                            <td>${value.contact_no}</td>
                                        </tr>
                                    `;
                                    });
                                } else {
                                    contactHtml = `
                                    <tr>
                                        <td colspan="2" class="text-center">
                                            No emergency contact details found for this disaster type.
                                        </td>
                                    </tr>
                                `;
                                }
                                $('#contact_data').html(contactHtml);

                            }
                        });
                    } else {
                        $('#emergency_details_section').hide();
                    }
                });
                if ($('#disaster').val() != '') {
                    $('#disaster').trigger('change');
                }
            });
        });
    </script>
@endpush
