@extends('admin.layouts.layout')
@section('title', __('document.manage_document_master_edit'))
@section('pageurl', admin_url('assign_document/list'))
@section('content')
    <style>
        .invalid-input {
            border: 1px solid red;
        }

        /* span#useeafterfix\[\]-error {
            padding: 86px;
        } */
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

        .fa {
            color: #fff !important;
            font-size: 13px;
        }
    </style>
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
                            <li class="breadcrumb-item" aria-current="page">{{ __('document.document_management') }}</li>
                            <li class="breadcrumb-item" aria-current="page"><a
                                    href="{{ admin_url('assign_document/list') }}" class="">{{ __('document.assign_document') }}</a></li>
                            <li class="breadcrumb-item active" aria-current="page">{{ __('document.assign_document_add') }}</li>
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
                                            <h5 class="card-title">{{ __('document.edit_assign_document') }}</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <x-button-back href="{{ admin_url('assign_document/list') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <hr />
                                <div class="basic-form">
                                    <form method="POST" id="assigndocedit"
                                        action="{{ admin_url('assign_document/edit/submit') }}"
                                        enctype="multipart/form-data">
                                        @csrf
                                        <div class="row">
                                            <input type="hidden" name="id" id="id"
                                                value="{{ encryptId($docassignData->doc_assign_auto_id) }}">
                                            <div>
                                                <div class="row g-3 border rounded m-2 p-2 pb-4">
                                                    <label for="" class="fw-bold p-2 bg-primary "
                                                        style=" color:white; font-size:18px;" id="card-header-box">{{ __('document.reporter_details') }}</label>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label class="form-label">{{ __('document.submitted_by') }}</label>
                                                            <input type="text" readonly name="doc_assign_reporter_id"
                                                                id='doc_assign_reporter_id' class="form-control"
                                                                value="{{ getUsername($docassignData->doc_assign_reporter_id) }}">
                                                        </div>
                                                        <input type="hidden" id="user_id" name="user_id"
                                                            value="{{ $user_id }}">
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label class="form-label">{{ __('common.des_name') }}</label>
                                                            <input type="text" readonly
                                                                name="doc_assign_reporter_desg_id"
                                                                id='doc_assign_reporter_desg_id' class="form-control"
                                                                value="{{ getDesignationname($docassignData->doc_assign_reporter_desg_id) }}">
                                                        </div>
                                                        <input type="hidden" id="designation_id"name="designation_id"
                                                            value="{{ $user->designation_id }}">
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label class="form-label">{{ __('common.reported_date_time') }}</label>
                                                            <input type="text" readonly name="reported_date"
                                                                id='reported_date' class="form-control"
                                                                value="{{ Displaydatetimeformat($docassignData->doc_assign_report_datetime) }}">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div>
                                                <div class="row g-3 border rounded m-2 my-1 p-2 pb-4">
                                                    <label for="" class="fw-bold p-2 bg-primary"
                                                        style="color:white; font-size:18px;" id="card-header-box">{{ __('common.operating_management_details') }}</label>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label
                                                                class="form-label require">{{ __('common.company_name') }}</label>
                                                            <select name="cont_company" id="cont_company"
                                                                class=" form-control select2" style="width: 100%">
                                                                <option value="">{{ __('common.select_comp') }}
                                                                </option>
                                                                @foreach ($companyList as $list)
                                                                    <option value="{{ encryptId($list->id) }}"
                                                                        @if ($docassignData->doc_assign_comp_id == $list->id) selected @endif>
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
                                            </div>
                                            <div>
                                                {{-- @dd($manage_document); --}}
                                                  {{-- <input type="hidden" name="docautoid" id="docautoid"
                                                value="{{ encryptId($manage_document->document_auto_id) }}"> --}}
                                                <div class="row g-3 border rounded m-2 my-1 p-2 pb-4">
                                                    <label for="" class="fw-bold p-2 bg-primary"
                                                        style="color:white; font-size:18px;" id="card-header-box">{{ __('document.assign_document_details') }}</label>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label class="form-label require">{{ __('document.document_type') }}</label>
                                                            <select name="doc_assign_doctype_id"
                                                                id="doc_assign_doctype_id" class=" form-control select2"
                                                                style="width: 100%">
                                                                <option value="">{{ __('document.select_document_type') }}</option>
                                                                @foreach ($document_type as $cat)
                                                                    <option value="{{ encryptId($cat->doc_document_id) }}"
                                                                        @if ($docassignData->doc_assign_doctype_id == $cat->doc_document_id) selected @endif>
                                                                        {{ $cat->doc_document_type }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                            <span class="text-danger cont_company_error"
                                                                style="font-size: 12px;"></span>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label class="form-label require">{{ __('document.document_name') }}</label>
                                                            <select name="doc_assign_docname_id"
                                                                id="doc_assign_docname_id" class=" form-control select2"
                                                                style="width: 100%">
                                                                <option value="">{{ __('document.select_document_name') }}</option>
                                                                @foreach ($manage_document as $doc_name)
                                                                    <option
                                                                        value="{{ encryptId($doc_name->document_auto_id) }}"
                                                                        @if ($docassignData->doc_assign_docname_id == $doc_name->document_auto_id) selected @endif>
                                                                        {{ $doc_name->document_doc_name }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                            <span class="text-danger cont_company_error"
                                                                style="font-size: 12px;"></span>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label class="form-label require">{{ __('common.employee') }}</label>
                                                            <select name="employee[]" id="employee"
                                                                class="form-control select2" multiple style="width: 100%">
                                                                <option value="">{{ __('common.select_dept') }}
                                                                </option>
                                                            </select>
                                                            <span class="text-danger employee_error"
                                                                style="font-size: 12px;"></span>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label class="form-label require">{{ __('document.document_effective_start_date') }}</label>
                                                            <input type="text" name="doc_assign_start_date"
                                                                id="doc_assign_start_date" class="form-control"
                                                                value="{{ Displaydateformat($docassignData->doc_assign_start_date) }}">
                                                            <span class="text-danger other_cert_start_date_error"
                                                                style="font-size: 12px;"></span>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label class="form-label require">{{ __('document.document_effective_end_date') }}</label>
                                                            <input type="text" name="doc_assign_end_date"
                                                                id="doc_assign_end_date" class="form-control"
                                                                value="{{ Displaydateformat($docassignData->doc_assign_end_date) }}">
                                                            <span class="text-danger other_cert_start_date_error"
                                                                style="font-size: 12px;"></span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <hr>
                                                <div class="submit-button" style="text-align: center;">
                                                    <input type="hidden" name="action_type" id="action_type"
                                                        value="1">
                                                    <x-button-submit class="submit" attr_sub="1"></x-button-submit>
                                                    @if ($docassignData->doc_assign_app_status == 0)
                                                        <button type="button" id="drafted" attr_drft="0"
                                                            class="btn btn-info submit-buttons">{{ __('common.draft') }}</button>
                                                    @endif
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
    </div>
    </div>
    </div>
@stop
@push('script')
    <script type="text/javascript" nonce="projectcab">
        $(document).ready(function() {
            $('#resetform').on('click', function(e) {
                e.preventDefault();
                location.reload();
            });
        });
        // Location/Unit/Department cascading dropdowns
        var initialCompanyId = $('#cont_company').val();
        var preselectedLocationId = "{{ encryptId($docassignData->doc_assign_spec_loc_id) ?? '0' }}";
        var preselectedUnitId = "{{ encryptId($docassignData->doc_assign_plant_id) ?? '0' }}";
        var preselectedDepartmentId = "{{ encryptId($docassignData->doc_assign_dept_id) ?? '0' }}";
        if (initialCompanyId) {
            fetchLocations(initialCompanyId, preselectedLocationId, function() {
                var cont_location = preselectedLocationId;
                fetchUnits(cont_location, preselectedUnitId, function() {
                    var cont_unit = preselectedUnitId;
                    fetchDepartments(cont_unit, preselectedDepartmentId);
                });
            });
        }
        $('#cont_company').on('change', function() {
            var cont_company = $(this).val();
            fetchLocations(cont_company, preselectedLocationId, function() {
                $('#cont_location').trigger('change');
            });
            fetchUnits(cont_company, preselectedUnitId, function() {
                $('#cont_unit').trigger('change');
            });
            fetchDepartments(cont_company, preselectedDepartmentId, function() {
                $('#cont_dept').trigger('change');
            });
        });
        $('#cont_location').on('change', function() {
            var cont_location = $(this).val();
            fetchUnits(cont_location, preselectedUnitId, function() {
                $('#cont_unit').trigger('change');
            });
        });
        $('#cont_unit').on('change', function() {
            var cont_unit = $(this).val();
            fetchDepartments(cont_unit, preselectedDepartmentId, function() {
                $('#cont_dept').trigger('change');
            });
        });
        $('#cont_dept').on('change', function() {
            var empId = $(this).val();
            getEmployee(empId)
        });
        // AJAX functions for cascading dropdowns
        function fetchLocations(cont_company, preselectedLocationId, callback) {
            if (cont_company) {
                $.ajax({
                    url: "{{ admin_url('location/ajax-list/') }}" + cont_company + '/' + preselectedLocationId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#cont_location').empty().append('<option value="">{{ __('document.select_location') }}</option>');
                        $.each(data, function(key, value) {
                            var selected = (String(value.id).trim() === String(preselectedLocationId)
                                .trim()) ? 'selected' : '';
                            $('#cont_location').append('<option value="' + value.id + '" ' + selected +
                                '>' + value.name + '</option>');
                        });
                        $('#cont_location').val(preselectedLocationId).trigger('change');
                        if (callback) callback();
                    }
                });
            } else {
                $('#cont_location').empty().append('<option value="">{{ __('document.select_location') }}</option>');
            }
        }

        function fetchUnits(cont_location, preselectedUnitId, callback) {
            if (cont_location) {
                $.ajax({
                    url: "{{ admin_url('unit/ajax-list/') }}" + cont_location + '/' + preselectedUnitId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#cont_unit').empty().append('<option value="">{{ __('document.select_unit') }}</option>');
                        $.each(data, function(key, value) {
                            var selected = (value.id == preselectedUnitId) ? 'selected' : '';
                            $('#cont_unit').append('<option value="' + value.id + '" ' + selected +
                                '>' + value.name + '</option>');
                        });
                        if (callback) callback();
                    }
                });
            } else {
                $('#cont_unit').empty().append('<option value="">{{ __('document.select_unit') }}</option>');
            }
        }

        function fetchDepartments(cont_unit, preselectedDepartmentId, callback) {
            if (cont_unit) {
                $.ajax({
                    url: "{{ admin_url('department/ajax-list/') }}" + cont_unit + '/' + preselectedDepartmentId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#cont_dept').empty().append('<option value="">{{ __('document.select_department') }}</option>');
                        $.each(data, function(key, value) {
                            var selected = (value.id == preselectedDepartmentId) ? 'selected' : '';
                            $('#cont_dept').append('<option value="' + value.id + '" ' + selected +
                                '>' + value.name + '</option>');
                        });
                        if (callback) callback();
                    }
                });
            } else {
                $('#cont_dept').empty().append('<option value="">{{ __('document.select_department') }}</option>');
            }
        }

        function getEmployee(empId) {
            var employeeSelect = $('#employee');

            // ✅ If no department selected
            if (!empId) {
                employeeSelect.empty().append(
                    '<option value="" disabled selected>{{ __('document.please_select_department_first') }}</option>'
                );
                employeeSelect.prop('disabled', true);
                return;
            }

            var url = "{{ admin_url('assign_document/getEmployee') }}";
            var data = {
                empId: empId,
                _token: '{{ csrf_token() }}'
            };

            $.ajax({
                type: 'GET',
                url: url,
                data: data,
                cache: false,
                success: function(response) {

                    employeeSelect.empty();

                    // ✅ No employees found
                    if (!response || response.length === 0) {
                        employeeSelect.append(
                            '<option value="" disabled selected>{{ __('document.no_employees_found') }}</option>'
                        );
                        employeeSelect.prop('disabled', true);
                        return;
                    }

                    // ✅ Populate employees
                    $.each(response, function(index, employee) {
                        employeeSelect.append(
                            $('<option>', {
                                value: employee.user_id,
                                text: employee.emp_name
                            })
                        );
                    });

                    employeeSelect.prop('disabled', false);
                    var specificEmployee = @json($selectedEmployee);

                    if (specificEmployee && specificEmployee.length > 0) {
                        employeeSelect.val(specificEmployee).trigger('change');
                    }
                },
                error: function(xhr) {
                    console.log("Error fetching employee list", xhr);
                }
            });
        }

        $.validator.addMethod("notPastDate", function(value, element) {
            if (!value) return true;
            var parts = value.split("-");
            var inputDate = new Date(parts[2], parts[1] - 1, parts[0]);
            var today = new Date();
            today.setHours(0, 0, 0, 0);
            return inputDate >= today;
        }, "{{ __('document.document_end_date_future') }}");
        $("#doc_assign_start_date").datepicker({
            autoclose: true,
            format: 'dd-mm-yyyy',
            startDate: new Date()
        }).on('changeDate', function(e) {
            var startDate = e.date;
            $('#doc_assign_end_date').val('');
            $('#doc_assign_end_date').datepicker('setStartDate', startDate);
        });
        $("#doc_assign_end_date").datepicker({
            autoclose: true,
            format: 'dd-mm-yyyy',
            startDate: new Date()
        });
        $.validator.setDefaults({
            ignore: []
        });
        $(document).ready(function() {
            function initializeValidation(isDraft) {
                if ($('#assigndocedit').data('validator')) {
                    $('#assigndocedit').validate().destroy();
                }
                const rules = {
                    cont_company: {
                        required: true
                    },
                    cont_location: {
                        required: true
                    },
                    cont_unit: {
                        required: true
                    },
                    cont_dept: {
                        required: true
                    },
                };
                const messages = {
                    cont_company: {
                        required: "{{ __('administration.compname_req') }}"
                    },
                    cont_location: {
                        required: "{{ __('administration.location_name_req') }}"
                    },
                    cont_unit: {
                        required: "{{ __('administration.unitname_req') }}"
                    },
                    cont_dept: {
                        required: "{{ __('administration.department_name_req') }}"
                    },
                };
                if (!isDraft) {
                    Object.assign(rules, {
                        doc_assign_doctype_id: {
                            required: true
                        },
                        doc_assign_docname_id: {
                            required: true
                        },
                        "employee[]": {
                            required: true
                        },
                        doc_assign_start_date: {
                            required: true
                        },
                        doc_assign_end_date: {
                            required: true,
                            notPastDate: true
                        }
                    });
                    Object.assign(messages, {
                        doc_assign_doctype_id: {
                            required: "{{ __('document.select_document_type') }}"
                        },
                        doc_assign_docname_id: {
                            required: "{{ __('document.document_name_is_required') }}"
                        },
                        "employee[]": {
                            required: "{{ __('common.emp_name_req') }}"
                        },
                        doc_assign_start_date: {
                            required: "{{ __('document.document_effective_start_date_required') }}"
                        },
                        doc_assign_end_date: {
                            required: "{{ __('document.document_effective_end_date_required') }}",
                            notPastDate: "{{ __('document.document_end_date_future') }}"
                        }
                    });
                }
                $('#assigndocedit').validate({
                    ignore: [],
                    rules: rules,
                    messages: messages,
                    errorElement: 'span',
                    errorPlacement: function(error, element) {
                        error.addClass('invalid-feedback');
                        element.closest('.form-input').append(error);
                    },
                    highlight: function(element) {
                        $(element).addClass('is-invalid');
                    },
                    unhighlight: function(element) {
                        $(element).removeClass('is-invalid');
                    },
                    submitHandler: function(form) {
                        form.submit();
                    },
                });
            }
            $(document).on("click", "#drafted", function(e) {

                initializeValidation(true);

                if (!$("#assigndocedit").valid()) {
                    e.preventDefault();
                    return false;
                }

                $("#action_type").val(0);

                // ✅ DO NOTHING → allow global Swal to run
            });
            $(document).on("click", ".submit-buttons", function(e) {

                // ✅ skip draft button
                if ($(this).attr('id') === 'drafted') return;

                initializeValidation(false);

                if (!$("#assigndocedit").valid()) {
                    e.preventDefault();
                    return false;
                }

                $("#action_type").val(1);
            });
        });
    </script>
@endpush