@extends('admin.layouts.layout')
@section('title', 'Manage Document Add')
@section('pageurl', admin_url('document_management/manage_document/list'))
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
                                    href="{{ admin_url('manage_document/list') }}" class="">Manage Document</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Management Document Add</li>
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
                                            <h5 class="card-title">Add Manage Document</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <x-button-back href="{{ admin_url('manage_document/list') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <hr />
                                <div class="basic-form">
                                    <form method="POST" id="managedocadd"
                                        action="{{ admin_url('manage_document/add/submit') }}"
                                        enctype="multipart/form-data">
                                        @csrf
                                        <div class="row">
                                            <div>
                                                <div class="row g-3 border rounded m-2 p-2 pb-4 ">
                                                    <label for="" class="fw-bold p-2 bg-primary"
                                                        style="color:white; font-size:18px;" id="card-header-box">Reporter
                                                        Details</label>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label class="form-label">Submitted By</label>
                                                            <input type="text" readonly name="document_reporter_id"
                                                                id='document_reporter_id' class="form-control"
                                                                value="{{ $username }}">
                                                        </div>
                                                        <input type="hidden" id="user_id" name="user_id"
                                                            value="{{ $user_id }}">
                                                    </div>
                                                    <div class="col-md-4" style="display:none;">
                                                        <div class="form-group form-input">
                                                            <label class="form-label">Reporter ID </label>
                                                            <input type="text" readonly name="document_reporter_id"
                                                                id='document_reporter_id' class="form-control"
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
                                                                {{-- value="{{ $currentDateTime }}"> --}}
                                                                value="{{ Displaydatetimeformat($currentDateTime) }}">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div>
                                                <div class="row g-3 border rounded m-2 p-2 pb-4 ">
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
                                                <div class="row g-3 border rounded m-2 p-2 pb-4 ">
                                                    <label for="" class="fw-bold p-2 bg-primary"
                                                        style="color:white; font-size:18px;" id="card-header-box">Document
                                                        Details</label>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label class="form-label require">Document Name</label>
                                                            <input type="text" name="document_doc_name"
                                                                id="document_doc_name" class="form-control"
                                                                placeholder="Enter Document Name">
                                                            <span class="text-danger doc_name_error"
                                                                style="font-size: 12px;"></span>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label class="form-label require">Document Type</label>
                                                            <select name="document_doc_type" id="document_doc_type"
                                                                class=" form-control select2" style="width: 100%">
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
                                                    <div class="col-md-12">
                                                        <div class="form-group form-input">
                                                            <label class="form-label require">Document Description</label>
                                                            <textarea name="document_desc" id="document_desc" ckedit="ckeditor"></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <div class="form-group form-input">
                                                            <label class="form-label require">Create New Document</label>
                                                            <textarea name="document_new_doc" id="document_new_doc" ckedit="ckeditor"></textarea>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row g-3 border rounded m-2 p-2 pb-4 ">
                                                    <label for="" class="fw-bold p-2 bg-primary"
                                                        style=" color:white; font-size:18px;" id="card-header-box">
                                                        UPLOAD DETAILS
                                                        <span class="btn btn-xs btn-success float-end addMorcerti"
                                                            id="">
                                                            <i class="fa fa-plus-square"> Add More</i>
                                                        </span>
                                                    </label>
                                                    <div class="competency-details">
                                                        <div class="row">
                                                            <div class="col-md-4 mt-2">
                                                                <label class="mb-2 ">Upload</label>
                                                                <div class="form-group form-input">
                                                                    <div class="fileinput fileinput-new"
                                                                        data-provides="fileinput">
                                                                        <div class="fileinput-preview img-thumbnail"
                                                                            data-trigger="fileinput"
                                                                            style="width: 200px; height: 150px;">
                                                                            <img
                                                                                src="{{ asset('assets/images/photo.png') }}" />
                                                                        </div>
                                                                        <div style="margin-right: 5px;">
                                                                            <span class="btn-file"
                                                                                style="display: inline-block;">
                                                                                <span
                                                                                    class="btn btn-sm btn-primary fileinput-new">Upload
                                                                                    attachment</span>
                                                                                <span
                                                                                    class="btn btn-sm btn-warning fileinput-exists">Change</span>
                                                                                <input type="file"
                                                                                    name="useeafterfix[]"
                                                                                    class="form-control useeafterfix"
                                                                                    accept="application/pdf,
                                                                                        application/msword,
                                                                                        application/vnd.openxmlformats-officedocument.wordprocessingml.document,
                                                                                        application/vnd.ms-excel,
                                                                                        application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,
                                                                                        image/jpeg,
                                                                                        image/jpg,
                                                                                        image/png"><br>
                                                                                <span
                                                                                    class="text-danger useeafterfix_error"
                                                                                    style="font-size: 12px;"></span>
                                                                        </div>
                                                                    </div>
                                                                     <p class="mini-txt">Accepts only PDF, DOC,
                                                                                    DOCX, XLS, XLSX, JPG, JPEG, PNG files
                                                                                </p>
                                                                    <span class="error fileuploaderror"></span>
                                                                </div><br>
                                                            </div>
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
        CKEDITOR.replace('document_desc', {
            toolbar: [{
                    name: 'basicstyles',
                    items: ['Bold', 'Italic', 'Underline', 'Strike', 'RemoveFormat', 'Subscript', 'Superscript']
                },
                {
                    name: 'paragraph',
                    items: ['NumberedList', 'BulletedList']
                },
                {
                    name: 'colors',
                    items: ['TextColor', ]
                }
            ]
        });
        CKEDITOR.replace('document_new_doc', {
            toolbar: [{
                    name: 'basicstyles',
                    items: ['Bold', 'Italic', 'Underline', 'Strike', 'RemoveFormat', 'Subscript', 'Superscript']
                },
                {
                    name: 'paragraph',
                    items: ['NumberedList', 'BulletedList']
                },
                {
                    name: 'colors',
                    items: ['TextColor', ]
                }
            ]
        });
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
        });

        $.validator.addMethod("ckrequired", function(value, element) {
    var editor = CKEDITOR.instances[element.id];
    if (editor) {
        var text = editor.getData()
            .replace(/<[^>]*>/g, '')
            .replace(/&nbsp;/gi, '')
            .trim();

        return text.length > 0;
    }
    return false;
});

$.validator.addMethod("ckminlength", function(value, element, param) {
    var editor = CKEDITOR.instances[element.id];
    if (editor) {
        var text = editor.getData()
            .replace(/<[^>]*>/g, '')
            .replace(/&nbsp;/gi, '')
            .trim();

        return text.length >= param;
    }
    return false;
});

$.validator.addMethod("ckmaxlength", function(value, element, param) {
    var editor = CKEDITOR.instances[element.id];
    if (editor) {
        var text = editor.getData()
            .replace(/<[^>]*>/g, '')
            .replace(/&nbsp;/gi, '')
            .trim();

        return text.length <= param;
    }
    return false;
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
                if ($('#managedocadd').data('validator')) {
                    $('#managedocadd').validate().destroy();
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
                        required: "Company Name is require"
                    },
                    cont_location: {
                        required: "Location Name is require"
                    },
                    cont_unit: {
                        required: "Unit Name is require"
                    },
                    cont_dept: {
                        required: "Department Name is require"
                    },
                };
                if (!isDraft) {
                    Object.assign(rules, {
                        document_doc_name: {
                            required: true
                        },
                        document_doc_type: {
                            required: true
                        },
                       document_desc: {
                            ckrequired: true,
                            ckminlength: 5,
                            ckmaxlength: 600
                        },
                        document_new_doc: {
                            ckrequired: true,
                            ckminlength: 5,
                            ckmaxlength: 600
                        },
                    });
                    Object.assign(messages, {
                        document_doc_name: {
                            required: "Document Name is require"
                        },
                        document_doc_type: {
                            required: "Document Type is require"
                        },
                       document_desc: {
                            ckrequired: "Document Description is Required",
                            ckminlength: "Minimum 5 characters required",
                            ckmaxlength: "Maximum 600 characters allowed",
                        },
                        document_new_doc: {
                            ckrequired: "Create New Document Description is Required",
                            ckminlength: "Minimum 5 characters required",
                            ckmaxlength: "Maximum 600 characters allowed",
                        },
                    });
                }
                else {
                    Object.assign(rules, {
                        document_desc: {
                            ckmaxlength: 600
                        },
                        document_new_doc: {
                            ckmaxlength: 600
                        }
                    });
                }
                $('#managedocadd').validate({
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
                    submitHandler: function(form, event) {
                        if (event) {
                            event.preventDefault();
                        }
                        for (var instance in CKEDITOR.instances) {
                            CKEDITOR.instances[instance].updateElement();
                        }
                        if ($("#action_type").val() == "0") {
                            form.submit();
                            return;
                        }
                        return false;
                    },
                });
                if (!isDraft) {
                    CKEDITOR.instances['document_desc'].on('change', function() {
                        $('#document_desc').valid();
                    });
                }
                if (!isDraft) {
                    CKEDITOR.instances['document_new_doc'].on('change', function() {
                        $('#document_new_doc').valid();
                    });
                }
            }
            $("#drafted").on("click", function(e) {
                $('.useeafterfix').each(function() {
                    const field = $(this);
                    const errorSpan = field.closest('.form-group').find('.useeafterfix_error');
                    errorSpan.text('');
                    field.removeClass('invalid-input is-invalid');
                });
                e.preventDefault();
                initializeValidation(true);
                if ($("#managedocadd").valid()) {
                    $("#action_type").val(0);
                    $("#managedocadd").submit();
                }
            });
            $(".submit-buttons").on("click", function(e) {
                e.preventDefault();
                initializeValidation(false);
                // if ($("#managedocadd").valid() && validateFieldGroup('.useeafterfix',
                //         'Upload is required')) {
                //     $("#action_type").val(1);
                //     $("#managedocadd").submit();
                // }
            });
            // $(document).on('change', '.useeafterfix', function() {
            //     validateFieldGroup('.useeafterfix', 'Upload is required');
            // });
            $(document).on('click', '.addMorcerti', function(e) {
                e.preventDefault();
                let newFields = `
                    <div class="col-sm-4 mt-3">
                        <span class="float-right removeCertinew "><i class="fa fa-trash text-danger" style="color:red!important;cursor:pointer;"></i></span>
                        <div class="form-group form-input">
                            <div class="fileinput fileinput-new" data-provides="fileinput">
                                <div class="fileinput-preview img-thumbnail" data-trigger="fileinput" style="width: 200px; height: 150px;">
                                    <img src="{{ asset('assets/images/photo.png') }}" />
                                </div>
                                <div style="margin-right: 5px;">
                                    <span class="btn-file" style="display: inline-block;">
                                        <span class="btn btn-sm btn-primary fileinput-new">Upload attachment</span>
                                        <span class="btn btn-sm btn-warning fileinput-exists">Change</span>
                                        <input type="file" name="useeafterfix[]" class="form-control useeafterfix" accept="application/pdf,
                                                                                        application/msword,
                                                                                        application/vnd.openxmlformats-officedocument.wordprocessingml.document,
                                                                                        application/vnd.ms-excel,
                                                                                        application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,
                                                                                        image/jpeg,
                                                                                        image/jpg,
                                                                                        image/png"><br>
                                        <span class="text-danger useeafterfix_error" style="font-size: 12px;"></span>
                                    </span>
                                </div>
                            </div>
                            <span class="error fileuploaderror"></span>
                        </div>
                    </div>
                `;
                $('.competency-details .row').append(newFields);
                $(".useeafterfix").last().rules("add", {
                    required: true,
                    messages: {
                        required: ""
                    }
                });
            });
            $(document).on('click', '.removeCertinew', function() {
                $(this).closest('.col-sm-4').remove();
            });
        });
    </script>
@endpush
