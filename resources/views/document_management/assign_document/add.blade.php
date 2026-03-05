@extends('admin.layouts.layout')
@section('title', 'Assign Document Add')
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
                            <li class="breadcrumb-item" aria-current="page">Document Management</li>
                            <li class="breadcrumb-item" aria-current="page"><a
                                    href="{{ admin_url('assign_document/list') }}" class="">Assign Document</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Assign Document Add</li>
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
                                            <h5 class="card-title">Add Assign Document</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <x-button-back href="{{ admin_url('assign_document/list') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <hr />
                                <div class="basic-form">
                                    <form method="POST" id="assigndocadd"
                                        action="{{ admin_url('assign_document/add/submit') }}"
                                        enctype="multipart/form-data">
                                        @csrf
                                        <div class="row">
                                            <div>
                                                <div class="row g-3 border rounded m-2 p-2 pb-4 ">
                                                    <label for="" class="fw-bold p-2 bg-primary"
                                                        style=" color:white; font-size:18px;" id="card-header-box">Reporter
                                                        Details</label>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label class="form-label">Submitted By</label>
                                                            <input type="text" readonly name="doc_assign_reporter_id"
                                                                id='doc_assign_reporter_id' class="form-control"
                                                                value="{{ $username }}">
                                                        </div>
                                                        <input type="hidden" id="user_id" name="user_id"
                                                            value="{{ $user_id }}">
                                                    </div>
                                                    <div class="col-md-4" style="display:none;">
                                                        <div class="form-group form-input">
                                                            <label class="form-label">Reporter ID </label>
                                                            <input type="text" readonly name="doc_assign_reporter_id"
                                                                id='doc_assign_reporter_id' class="form-control"
                                                                value="{{ $user_id }}">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4" style="display:none;">
                                                        <div class="form-group form-input">
                                                            <label class="form-label">Role ID </label>
                                                            <input type="text" readonly name="document_reporter_role_id"
                                                                id='document_reporter_id' class="form-control"
                                                                value="{{ $user->role }}">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label class="form-label">{{ __('common.des_name') }}</label>
                                                            <input type="text" readonly name="document_reporter_desg_id"
                                                                id='document_reporter_desg_id' class="form-control"
                                                                value="{{ $Designation }}">
                                                        </div>
                                                        <input type="hidden" id="designation_id"name="designation_id"
                                                            value="{{ $user->designation_id }}">
                                                    </div>
                                                    <div class="col-md-4" style="display:none;">
                                                        <div class="form-group form-input">
                                                            <label class="form-label">Position ID </label>
                                                            <input type="text" readonly name="user_desgination_id"
                                                                id='user_desgination_id' class="form-control"
                                                                value="{{ $user->designation_id }}">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label class="form-label">Reported Date and Time</label>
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
                                            </div>
                                            <div>
                                                <div class="row g-3 border rounded m-2 my-1 p-2 pb-4">
                                                    <label for="" class="fw-bold p-2 bg-primary"
                                                        style="color:white; font-size:18px;" id="card-header-box">Document
                                                        Assign Details</label>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label class="form-label require">Document Type</label>
                                                            <select name="doc_assign_doctype_id"
                                                                id="doc_assign_doctype_id" class=" form-control select2"
                                                                style="width: 100%">
                                                                <option value="">Select Document Type</option>
                                                                @foreach ($document_type as $doc_type)
                                                                    <option
                                                                        value="{{ encryptId($doc_type->doc_document_id) }}">
                                                                        {{ $doc_type->doc_document_type }}</option>
                                                                @endforeach
                                                            </select>
                                                            <span class="text-danger cont_company_error"
                                                                style="font-size: 12px;"></span>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label class="form-label require">Document Name</label>
                                                            <select name="doc_assign_docname_id"
                                                                id="doc_assign_docname_id" class=" form-control select2"
                                                                style="width: 100%">
                                                                <option value="">Select Document Type</option>
                                                                @foreach ($manage_document as $doc_name)
                                                                    <option
                                                                        value="{{ encryptId($doc_name->document_auto_id) }}">
                                                                        {{ $doc_name->document_doc_name }}</option>
                                                                @endforeach
                                                            </select>
                                                            <span class="text-danger cont_company_error"
                                                                style="font-size: 12px;"></span>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label class="form-label require">Employee Name</label>
                                                            <select name="employee[]" id="employee"
                                                                class="form-control select2" multiple style="width: 100%">
                                                                <option value="">Select Employee Name</option>
                                                            </select>
                                                            <span class="text-danger cont_company_error"
                                                                style="font-size: 12px;"></span>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label class="form-label require">Document Effective start
                                                                Date</label>
                                                            <input type="text" name="doc_assign_start_date"
                                                                id="doc_assign_start_date" class="form-control">
                                                            <span class="text-danger other_cert_start_date_error"
                                                                style="font-size: 12px;"></span>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label class="form-label require">Document Effective End
                                                                Date</label>
                                                            <input type="text" name="doc_assign_end_date"
                                                                id="doc_assign_end_date" class="form-control">
                                                            <span class="text-danger other_cert_start_date_error"
                                                                style="font-size: 12px;"></span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <hr>
                                            <div class="submit-button" style="text-align: right;">
                                                <input type="hidden" name="action_type" id="action_type"
                                                    value="1">
                                                <x-button-submit class="submit" attr_sub="1"></x-button-submit>
                                                <button type="button" id="drafted" attr_drft="0"
                                                    class="btn btn-info">{{ __('common.draft') }}</button>
                                            </div>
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
@stop
@push('script')
    <script type="text/javascript" nonce="projectcab">
        $(document).ready(function() {
            $('#resetform').on('click', function(e) {
                e.preventDefault();
                location.reload();
            });
        });
        $(document).on('change', '#cont_company', function() {
            var companyId = $(this).val();
            if (companyId) {
                $.ajax({
                    url: "{{ admin_url('location/ajax-list') }}/" + companyId + "/0",
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#cont_location').empty().append('<option value="">Select Location</option>');
                        $.each(data, function(key, value) {
                            $('#cont_location').append('<option value="' + value.id + '">' +
                                value
                                .name + '</option>');
                        });
                        $('#cont_location').trigger('change.');
                    },
                    error: function(xhr) {
                        alert('Error fetching locations. Please try again.');
                    }
                });
            } else {
                $('#cont_location').empty().append('<option value="">Select Location</option>');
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
                        $('#cont_unit').empty().append('<option value="">Select Unit</option>');
                        $.each(data, function(key, value) {
                            $('#cont_unit').append('<option value="' + value.id + '">' + value
                                .name + '</option>');
                        });
                        $('#cont_unit').trigger('change.');
                    },
                    error: function(xhr) {
                        alert('Error fetching unit. Please try again.');
                    }
                });
            } else {
                $('#cont_unit').empty().append('<option value="">Select Unit</option>');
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
                            '<option value="">Select Department</option>');
                        $.each(data, function(key, value) {
                            $('#cont_dept').append('<option value="' + value.id + '">' +
                                value
                                .name + '</option>');
                        });
                        $('#cont_dept').trigger('change.');
                    },
                    error: function(xhr) {
                        alert('Error fetching Department. Please try again.');
                    }
                });
            } else {
                $('#cont_dept').empty().append('<option value="">Select Department</option>');
                $('#cont_dept').trigger('change.');
            }
            // getEmployee(departmentId)
        });
        $(document).on('change', '#cont_dept', function() {
            var empId = $(this).val();
            getEmployee(empId)
        });
        function getEmployee(empId) {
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
                    var employeeSelect = $('#employee');
                    employeeSelect.empty().append('<option value="">Select Employee Name</option>');
                    $.each(response, function(index, employee) {
                        employeeSelect.append(
                            $('<option>', {
                                value: employee.id,
                                text: employee.emp_name
                            })
                        );
                    });
                    var specificEmployee = '';
                    if (specificEmployee !== '') {
                        $employeeSelect.val(specificEmployee).prop('disabled', true);
                    }
                },
                error: function(xhr) {
                    console.log("Error fetching employee list", xhr);
                }
            });
        }
        //    $(document).on('change', '#cont_company', function() {
        //         var companyId = $(this).val();
        //         if (companyId) {
        //             $.ajax({
        //                 url: "{{ admin_url('location/ajax-list') }}/" + companyId + "/0",
        //                 type: 'GET',
        //                 dataType: 'json',
        //                 success: function(data) {
        //                     $('#cont_location').empty().append('<option value="">Select Location</option>');
        //                     $.each(data, function(key, value) {
        //                         $('#cont_location').append('<option value="' + value.id + '">' +
        //                             value
        //                             .name + '</option>');
        //                     });
        //                     $('#cont_location').trigger('change.');
        //                 },
        //                 error: function(xhr) {
        //                     alert('Error fetching locations. Please try again.');
        //                 }
        //             });
        //         } else {
        //             $('#cont_location').empty().append('<option value="">Select Location</option>');
        //             $('#cont_location').trigger('change.');
        //         }
        //     });
        //     $(document).on('change', '#cont_location', function() {
        //         var locationId = $(this).val();
        //         if (locationId) {
        //             $.ajax({
        //                 url: "{{ admin_url('unit/ajax-list') }}/" + locationId + "/0",
        //                 type: 'GET',
        //                 dataType: 'json',
        //                 success: function(data) {
        //                     $('#cont_unit').empty().append('<option value="">Select Unit</option>');
        //                     $.each(data, function(key, value) {
        //                         $('#cont_unit').append('<option value="' + value.id + '">' + value
        //                             .name + '</option>');
        //                     });
        //                     $('#cont_unit').trigger('change.');
        //                 },
        //                 error: function(xhr) {
        //                     alert('Error fetching unit. Please try again.');
        //                 }
        //             });
        //         } else {
        //             $('#cont_unit').empty().append('<option value="">Select Unit</option>');
        //             $('#cont_unit').trigger('change.');
        //         }
        //     });
        //     $(document).on('change', '#cont_unit', function() {
        //         var departmentId = $(this).val();
        //         if (departmentId) {
        //             $.ajax({
        //                 url: "{{ admin_url('department/ajax-list') }}/" + departmentId + "/0",
        //                 type: 'GET',
        //                 dataType: 'json',
        //                 success: function(data) {
        //                     $('#cont_dept').empty().append(
        //                         '<option value="">Select Department</option>');
        //                     $.each(data, function(key, value) {
        //                         $('#cont_dept').append('<option value="' + value.id + '">' +
        //                             value
        //                             .name + '</option>');
        //                     });
        //                     $('#cont_dept').trigger('change.');
        //                 },
        //                 error: function(xhr) {
        //                     alert('Error fetching Department. Please try again.');
        //                 }
        //             });
        //         } else {
        //             $('#cont_dept').empty().append('<option value="">Select Department</option>');
        //             $('#cont_dept').trigger('change.');
        //         }
        //     });
        // $("#doc_assign_start_date").datepicker({
        //     autoclose: true,
        //     format: 'dd-mm-yyyy',
        //     startDate: new Date()
        // }).on('changeDate', function (e) {
        //     var startDate = e.date;
        //     $('#doc_assign_end_date').val('');
        //     $('#doc_assign_end_date').datepicker('setStartDate', startDate);
        // });
        // $("#doc_assign_end_date").datepicker({
        //     autoclose: true,
        //     format: 'dd-mm-yyyy',
        //     startDate: new Date()
        // });
        // Add Form: Always start from today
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
            function validateFieldGroup(selector, errorMessage) {
                let isValid = true;
                $(selector).each(function() {
                    let field = $(this);
                    let errorSpan = field.closest('.form-group').find('.useeafterfix_error');
                    errorSpan.text('');
                    field.removeClass('invalid-input');
                    if (!field.val()) {
                        errorSpan.text(errorMessage);
                        field.addClass('invalid-input');
                        isValid = false;
                    }
                });
                return isValid;
            }
            function initializeValidation(isDraft) {
                if ($('#assigndocadd').data('validator')) {
                    $('#assigndocadd').validate().destroy();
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
                        required: "Select Company"
                    },
                    cont_location: {
                        required: "Select Location"
                    },
                    cont_unit: {
                        required: "Select Unit"
                    },
                    cont_dept: {
                        required: "Select Department"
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
                        "doc_assign_emp_id[]": {
                            required: true
                        },
                        doc_assign_start_date: {
                            required: true
                        },
                        doc_assign_end_date: {
                            required: true
                        },
                    });
                    Object.assign(messages, {
                        doc_assign_doctype_id: {
                            required: "Document Type is Required"
                        },
                        doc_assign_docname_id: {
                            required: "Document Name is Required"
                        },
                        "doc_assign_emp_id[]": {
                            required: "Employee is Required"
                        },
                        doc_assign_start_date: {
                            required: "Document Effective start Date is required"
                        },
                        doc_assign_end_date: {
                            required: "Document Effective End Date is required"
                        },
                    });
                }
                $('#assigndocadd').validate({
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
                    invalidHandler: function() {
                        if (!isDraft) {
                            validateFieldGroup('.useeafterfix', 'Image is required');
                        }
                    },
                    submitHandler: function(form, event) {
                        if (event) {
                            event.preventDefault();
                        }
                        if (!isDraft) {
                            const fileValid = validateFieldGroup('.useeafterfix', 'Image is required');
                            if (!fileValid) return false;
                        }
                        for (instance in CKEDITOR.instances) {
                            CKEDITOR.instances[instance].updateElement();
                        }
                        if ($("#action_type").val() == "0") {
                            form.submit(); 
                            return;
                        }
                        return false; 
                    },
                });
            }
            $("#drafted").on("click", function(e) {
                e.preventDefault();
                initializeValidation(true);
                if ($("#assigndocadd").valid()) {
                    $("#action_type").val(0);
                    $("#assigndocadd").submit();
                }
            });
            $(".submit-buttons").on("click", function(e) {
                e.preventDefault();
                initializeValidation(false);
                $("#action_type").val(1);
                $("#assigndocadd").submit();
            });
        });
    </script>
@endpush
