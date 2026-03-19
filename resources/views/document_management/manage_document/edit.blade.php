@extends('admin.layouts.layout')
@section('title', 'Manage Document Master Add')
@section('pageurl', admin_url('manage_document/list'))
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
                                            <h5 class="card-title">Edit Manage Document</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <x-button-back href="{{ admin_url('manage_document/list') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <hr />
                                <div class="card">
                                    <div class="card-body">
                                        <div class="basic-form">
                                            <form method="POST" id="managedocedit"
                                                action="{{ admin_url('manage_document/edit/submit') }}"
                                                enctype="multipart/form-data">
                                                @csrf
                                                <div class="row">
                                                    <input type="hidden" name="id" id="id"
                                                        value="{{ encryptId($documentData->document_auto_id) }}">
                                                    <div>
                                                        <div class="row g-3 border rounded m-2 p-2 pb-4 ">
                                                            <label for="" class="fw-bold p-2 bg-primary"
                                                                style="color:white; font-size:18px;"
                                                                id="card-header-box">Reporter Details</label>
                                                            <div class="col-md-4">
                                                                <div class="form-group form-input">
                                                                    <label class="form-label">Submitted By</label>
                                                                    <input type="text" readonly
                                                                        name="document_reporter_id"
                                                                        id='document_reporter_id' class="form-control"
                                                                        value="{{ getUsername($documentData->document_reporter_id) }}">
                                                                </div>
                                                                <input type="hidden" id="user_id" name="user_id"
                                                                    value="{{ $user_id }}">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group form-input">
                                                                    <label
                                                                        class="form-label">{{ __('common.des_name') }}</label>
                                                                    <input type="text" readonly
                                                                        name="document_reporter_desg_id"
                                                                        id='document_reporter_desg_id' class="form-control"
                                                                        value="{{ $Designation }}">
                                                                </div>
                                                                <input type="hidden"
                                                                    id="designation_id"name="designation_id"
                                                                    value="{{ $user->designation_id }}">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group form-input">
                                                                    <label class="form-label">Reported Date and Time</label>
                                                                    <input type="text" readonly name="reported_date"
                                                                        id='reported_date' class="form-control"
                                                                        value="{{ Displaydatetimeformat($documentData->document_report_datetime) }}">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div>
                                                        <div class="row g-3 border rounded m-2 p-2 pb-4 ">
                                                            <label for="" class="fw-bold p-2  bg-primary"
                                                                style="color:white; font-size:18px;"
                                                                id="card-header-box">Operating Management Details</label>
                                                            <div class="col-md-4">
                                                                <div class="form-group form-input">
                                                                    <label
                                                                        class="form-label require">{{ __('common.company_name') }}</label>
                                                                    <select name="cont_company" id="cont_company"
                                                                        class=" form-control select2" style="width: 100%">
                                                                        <option value="">
                                                                            {{ __('common.select_comp') }}
                                                                        </option>
                                                                        @foreach ($companyList as $list)
                                                                            <option value="{{ encryptId($list->id) }}"
                                                                                @if ($documentData->document_comp_id == $list->id) selected @endif>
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
                                                                        <option value="">
                                                                            {{ __('common.select_loc') }}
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
                                                                        <option value="">
                                                                            {{ __('common.select_unit') }}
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
                                                                        <option value="">
                                                                            {{ __('common.select_dept') }}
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
                                                            <label for="" class="fw-bold p-2  bg-primary"
                                                                style="color:white; font-size:18px;"
                                                                id="card-header-box">Document Details</label>
                                                            <div class="col-md-4">
                                                                <div class="form-group form-input">
                                                                    <label class="form-label require">Document Name
                                                                    </label>
                                                                    <input type="text" name="document_doc_name"
                                                                        id="document_doc_name" class="form-control"
                                                                        value="{{ $documentData->document_doc_name }}">
                                                                    <span class="text-danger other_cert_start_date_error"
                                                                        style="font-size: 12px;"></span>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group form-input">
                                                                    <label class="form-label require">Document Type</label>
                                                                    <select name="document_doc_type"
                                                                        id="document_doc_type"
                                                                        class=" form-control select2" style="width: 100%">
                                                                        <option value="">Select Document Type
                                                                        </option>
                                                                        @foreach ($document_type as $cat)
                                                                            <option
                                                                                value="{{ encryptId($cat->doc_document_id) }}"
                                                                                @if ($documentData->document_doc_type == $cat->doc_document_id) selected @endif>
                                                                                {{ $cat->doc_document_type }}
                                                                            </option>
                                                                        @endforeach
                                                                    </select>
                                                                    <span class="text-danger cont_company_error"
                                                                        style="font-size: 12px;"></span>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-12">
                                                                <div class="form-group form-input">
                                                                    <label class="form-label require">Document
                                                                        Description</label>
                                                                    <textarea name="document_desc" id="document_desc" ckedit="ckeditor">{{ $documentData->document_desc }}</textarea>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-12">
                                                                <div class="form-group form-input">
                                                                    <label class="form-label require">Create New
                                                                        Document</label>
                                                                    <textarea name="document_new_doc" id="document_new_doc" ckedit="ckeditor">{{ $documentData->document_new_doc }}</textarea>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="row g-3 border rounded m-2 p-2 pb-4 ">
                                                            <label class="fw-bold p-2  bg-primary"
                                                                style="color:white; font-size:18px;">
                                                                PHOTO DETAILS
                                                                <span class="btn btn-xs btn-success float-end addMorcerti">
                                                                    <i class="fa fa-plus-square"> Add More</i>
                                                                </span>
                                                            </label>
                                                            <div class="competency-details">
                                                                <div class="row">
                                                                    @if (!empty($Documentimage) && count($Documentimage) > 0)
                                                                        @foreach ($Documentimage as $index => $image)
                                                                            @php
                                                                                $filepath =
                                                                                    $image->document_file_path ?? '';
                                                                                $filename =
                                                                                    $image->document_filename ??
                                                                                    'View File';
                                                                                $fileext = strtolower(
                                                                                    pathinfo(
                                                                                        $filepath,
                                                                                        PATHINFO_EXTENSION,
                                                                                    ),
                                                                                );
                                                                                $fullpath = asset($filepath);
                                                                                $isImage = in_array($fileext, [
                                                                                    'jpg',
                                                                                    'jpeg',
                                                                                    'png',
                                                                                    'gif',
                                                                                    'bmp',
                                                                                ]);
                                                                            @endphp
                                                                            <input type="hidden" name="document_att_id[]"
                                                                                value="{{ encryptId($image->document_att_id) }}">
                                                                            <input type="hidden" name="doc_file_paths[]"
                                                                                value="{{ $filepath }}">
                                                                            <div class="col-md-4 mt-2">
                                                                                <label class="mb-2">Image Upload</label>
                                                                                <div class="form-group form-input">
                                                                                    <div class="fileinput fileinput-new"
                                                                                        data-provides="fileinput">
                                                                                        <div class="fileinput-preview img-thumbnail"
                                                                                            style="width: 200px; height: 150px; overflow: hidden;">
                                                                                            @if ($isImage)
                                                                                                <img src="{{ $fullpath }}"
                                                                                                    alt="{{ $filename }}"
                                                                                                    style="width: 100%; height: auto;" />
                                                                                                <div class="popupgal mt-1">
                                                                                                </div>
                                                                                            @elseif($fileext === 'pdf')
                                                                                                <a href="{{ $fullpath }}"
                                                                                                    target="_blank">
                                                                                                    📄 {{ $filename }}
                                                                                                </a>
                                                                                            @else
                                                                                                <a href="{{ $fullpath }}"
                                                                                                    target="_blank">
                                                                                                    📎 {{ $filename }}
                                                                                                </a>
                                                                                            @endif
                                                                                        </div>
                                                                                        <div style="margin-top: 10px;">
                                                                                            <span class="btn-file">
                                                                                                <span
                                                                                                    class="btn btn-sm btn-primary fileinput-new">Upload
                                                                                                    attachment</span>
                                                                                                <span
                                                                                                    class="btn btn-sm btn-warning fileinput-exists">Change</span>
                                                                                                <input type="file"
                                                                                                    name="useeafterfix[]"
                                                                                                    class="form-control"
                                                                                                    accept="image/*,application/pdf">
                                                                                            </span>
                                                                                            <span
                                                                                                class="text-danger useeafterfix_error"
                                                                                                style="font-size: 12px;"></span>
                                                                                        </div>
                                                                                        <span
                                                                                            class="error fileuploaderror"></span>
                                                                                    </div>
                                                                                    <span
                                                                                        class="error fileuploaderror"></span>
                                                                                </div>
                                                                            </div>
                                                                        @endforeach
                                                                    @else
                                                                        <div class="col-md-4 mt-2">
                                                                            <label class="mb-2">Image Upload</label>
                                                                            <div class="form-group form-input">
                                                                                <div class="fileinput fileinput-new"
                                                                                    data-provides="fileinput">
                                                                                    <div class="fileinput-preview img-thumbnail"
                                                                                        style="width: 200px; height: 150px;">
                                                                                        <img
                                                                                            src="{{ asset('assets/images/photo.png') }}" />
                                                                                    </div>
                                                                                    <div style="margin-top: 10px;">
                                                                                        <span class="btn-file">
                                                                                            <span
                                                                                                class="btn btn-sm btn-primary fileinput-new">Upload
                                                                                                attachment</span>
                                                                                            <span
                                                                                                class="btn btn-sm btn-warning fileinput-exists">Change</span>
                                                                                            <input type="file"
                                                                                                name="useeafterfix[]"
                                                                                                class="form-control"
                                                                                                accept="image/*,application/pdf">
                                                                                        </span>
                                                                                        <span
                                                                                            class="text-danger useeafterfix_error"
                                                                                            style="font-size: 12px;"></span>
                                                                                    </div>
                                                                                </div>
                                                                                <p class="mini-txt">Accepts only PDF, DOC,
                                                                                    DOCX, XLS, XLSX, JPG, JPEG, PNG files
                                                                                </p>
                                                                                <span class="error fileuploaderror"></span>
                                                                            </div>
                                                                        </div>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <hr>
                                                        <div class="submit-button" style="text-align: right;">
                                                            <input type="hidden" name="action_type" id="action_type"
                                                                value="1">
                                                            <x-button-submit class="submit"
                                                                attr_sub="1"></x-button-submit>
                                                            @if ($documentData->document_appr_status == 0)
                                                                <button type="button" id="drafted" attr_drft="0"
                                                                    class="btn btn-info">{{ __('common.draft') }}</button>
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
    </div>
@stop
@push('script')
    <script type="text/javascript" nonce="projectcab">
        // Initialize CKEditor instances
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
                    items: ['TextColor']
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
                    items: ['TextColor']
                }
            ]
        });
        $(document).ready(function() {
            // Reset form handler
            $('#resetform').on('click', function(e) {
                e.preventDefault();
                location.reload();
            });
            // Location/Unit/Department cascading dropdowns
            var initialCompanyId = $('#cont_company').val();
            var preselectedLocationId = "{{ encryptId($documentData->document_spec_loc_id) ?? '0' }}";
            var preselectedUnitId = "{{ encryptId($documentData->document_plant_id) ?? '0' }}";
            var preselectedDepartmentId = "{{ encryptId($documentData->document_dept_id) ?? '0' }}";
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
            // AJAX functions for cascading dropdowns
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
                                var selected = (String(value.id).trim() === String(
                                    preselectedLocationId).trim()) ? 'selected' : '';
                                $('#cont_location').append('<option value="' + value.id + '" ' +
                                    selected + '>' + value.name + '</option>');
                            });
                            $('#cont_location').val(preselectedLocationId).trigger('change');
                            if (callback) callback();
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
                            $('#cont_unit').empty().append('<option value="">Select Unit</option>');
                            $.each(data, function(key, value) {
                                var selected = (value.id == preselectedUnitId) ? 'selected' :
                                '';
                                $('#cont_unit').append('<option value="' + value.id + '" ' +
                                    selected + '>' + value.name + '</option>');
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
                                var selected = (value.id == preselectedDepartmentId) ?
                                    'selected' : '';
                                $('#cont_dept').append('<option value="' + value.id + '" ' +
                                    selected + '>' + value.name + '</option>');
                            });
                            if (callback) callback();
                        }
                    });
                } else {
                    $('#cont_dept').empty().append('<option value="">Select Department</option>');
                }
            }
            // File validation function
            function validateImage(fileInput) {
                let file = fileInput.files[0];
                let errorSpan = $(fileInput).closest('.form-group').find('.useeafterfix_error');
                errorSpan.text('');
                if (file) {
                    let fileType = file.type;
                    let allowedTypes = ["image/jpeg", "image/png", "image/gif", "image/webp", "application/pdf"];
                    if (!allowedTypes.includes(fileType)) {
                        $(fileInput).val("");
                        errorSpan.text("Only images (JPG, PNG, GIF, WEBP) and PDFs are allowed.");
                        return false;
                    }
                }
                return true;
            }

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

            function initializeValidation(isDraft) {
                if ($('#managedocedit').data('validator')) {
                    $('#managedocedit').validate().destroy();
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
                        required: "Company Name is required"
                    },
                    cont_location: {
                        required: "Location Name is required"
                    },
                    cont_unit: {
                        required: "Unit Name is required"
                    },
                    cont_dept: {
                        required: "Department Name is required"
                    },
                };
                // if (!isDraft) {
                //     Object.assign(rules, {
                //         document_doc_name: { required: true },
                //         document_doc_type: { required: true },
                //         document_desc: {
                //             ckrequired: true,
                //             ckminlength: 5,
                //             ckmaxlength: 600
                //         },
                //         document_new_doc: {
                //             ckrequired: true,
                //             ckminlength: 5,
                //             ckmaxlength: 600
                //         },
                //     });
                //     Object.assign(messages, {
                //         document_doc_name: { required: "Document Name is Required" },
                //         document_doc_type: { required: "Select Document Type" },
                //         document_desc: {
                //             ckrequired: "Document Description is Required",
                //             ckminlength: "Minimum 5 characters Required",
                //             ckmaxlength: "Maximum 600 characters allowed",
                //         },
                //         document_new_doc: {
                //             ckrequired: "Create New Document Description is Required",
                //             ckminlength: "Minimum 5 characters Required",
                //             ckmaxlength: "Maximum 600 characters allowed",
                //         },
                //     });
                // }
                if (!isDraft) {
                    // 🔥 FINAL SUBMIT (strict validation)
                    Object.assign(rules, {
                        document_doc_name: { required: true },
                        document_doc_type: { required: true },
                        document_desc: {
                            ckrequired: true,
                            ckminlength: 5,
                            ckmaxlength: 600
                        },
                        document_new_doc: {
                            ckrequired: true,
                            ckminlength: 5,
                            ckmaxlength: 600
                        }
                    });

                    Object.assign(messages, {
                        document_doc_name: { required: "Document Name is Required" },
                        document_doc_type: { required: "Select Document Type" },
                        document_desc: {
                            ckrequired: "Document Description is Required",
                            ckminlength: "Minimum 5 characters Required",
                            ckmaxlength: "Maximum 600 characters allowed",
                        },
                        document_new_doc: {
                            ckrequired: "Create New Document Description is Required",
                            ckminlength: "Minimum 5 characters Required",
                            ckmaxlength: "Maximum 600 characters allowed",
                        }
                    });

                } else {
                    // 🔥 DRAFT MODE (only max limit, no required)
                    Object.assign(rules, {
                        document_desc: {
                            ckmaxlength: 600
                        },
                        document_new_doc: {
                            ckmaxlength: 600
                        }
                    });

                    Object.assign(messages, {
                        document_desc: {
                            ckmaxlength: "Maximum 600 characters allowed"
                        },
                        document_new_doc: {
                            ckmaxlength: "Maximum 600 characters allowed"
                        }
                    });
                }
                $('#managedocedit').validate({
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
                        // Update CKEditor instances before submission
                        if (typeof CKEDITOR !== 'undefined') {
                            for (var instance in CKEDITOR.instances) {
                                CKEDITOR.instances[instance].updateElement();
                            }
                        }

                        form.submit();
                    }
                });
                // CKEditor change handlers
                if (!isDraft && typeof CKEDITOR !== 'undefined') {
                    CKEDITOR.instances['document_desc'].on('change', function() {
                        $('#document_desc').valid();
                    });
                    CKEDITOR.instances['document_new_doc'].on('change', function() {
                        $('#document_new_doc').valid();
                    });
                }
            }
            // Initialize validation for regular submission
            initializeValidation(false);
            // Draft button handler
            $("#drafted").on("click", function(e) {
                e.preventDefault();
                $("#action_type").val(0);
                initializeValidation(true);
                $("#managedocedit").submit();
            });

            $(".submit").on("click", function(e) {
                e.preventDefault();
                if (typeof CKEDITOR !== 'undefined') {
                    for (var instance in CKEDITOR.instances) {
                        CKEDITOR.instances[instance].updateElement();
                    }
                }
                $("#action_type").val(1);
                if ($("#managedocedit").valid()) {
                    $("#managedocedit").submit();
                }
            });
            // Add more certificate fields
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
                                    <input type="file" name="useeafterfix[]" class="form-control useeafterfix"
                                        accept="image/*,application/pdf"><br>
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
                    required: false,
                    messages: {
                        required: "File is required"
                    }
                });
            });
            // Remove certificate field
            $(document).on('click', '.removeCertinew', function() {
                $(this).closest('.col-sm-4').remove();
            });
        });
    </script>
@endpush
