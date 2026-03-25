@extends('admin.layouts.layout')
@section('title', 'Legal Compliance Edit')
@section('pageurl', admin_url('legal_compliance/list'))
@section('content')
    <style>
        .invalid-input {
            border: 1px solid red;
        }
        .force-hide {
            display: none !important;
            visibility: hidden !important;
            opacity: 0 !important;
            height: 0px !important;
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
        input[type="file"]+br+.invalid-feedback {
            display: block !important;
            color: red;
            font-size: 13px;
            margin-top: 5px;
            margin-left: 5px;
            position: relative;
        }
        .fileuploaderror,
        .invalid-feedback {
            color: red;
            font-size: 13px;
            display: block;
            margin-top: 5px;
        }
        span#useeafterfix\[\]-error {
            padding: 0px !important;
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
                            <li class="breadcrumb-item" aria-current="page">Legal Compliance Management</li>
                            <li class="breadcrumb-item" aria-current="page"><a
                                    href="{{ admin_url('legal_compliance/list') }}" class="">Legal Compliance List</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">Legal Compliance Add</li>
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
                                            <h5 class="card-title">Edit Legal Compliance</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <x-button-back href="{{ admin_url('legal_compliance/list') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <hr />
                                <div class="basic-form">
                                    <form method="POST" id="legaledit"
                                        action="{{ admin_url('legal_compliance/edit/submit') }}"
                                        enctype="multipart/form-data">
                                        @csrf
                                        <div class="row">
                                            <input type="hidden" name="id" id="id"
                                                value="{{ encryptId($complianceData->atar_auto_id) }}">
                                            <div>
                                                <div class="row g-3 border rounded m-2 p-2 pb-4">
                                                    <label for="" class="fw-bold p-2"
                                                        style="background-color:#262b66; color:white; font-size:18px;"
                                                        id="card-header-box">Reporter Details</label>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label class="form-label">Reporter Name</label>
                                                            <input type="text" readonly name="obs_reporter"
                                                                id='obs_reporter' class="form-control"
                                                                value="{{ $username }}">
                                                        </div>
                                                        <input type="hidden" name="atar_report_id" id="atar_report_id"
                                                            value={{ $user_id }}>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label class="form-label">{{ __('common.des_name') }}</label>
                                                            <input type="text" readonly name="DES_NAME" id='DES_NAME'
                                                                class="form-control"
                                                                value="{{ $Designation }}">
                                                        </div>
                                                           <input type="hidden" name="user_desgination_id" id="user_desgination_id"
                                                            value={{ $user->designation_id }}>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label class="form-label">Reported Date and Time</label>
                                                            <input type="text" readonly name="atar_report_datetime"
                                                                id='obs_reporter' class="form-control"
                                                                value="{{ $currentDateTime }}">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div>
                                                <div class="row g-3 border rounded m-2 my-1 p-2 pb-4">
                                                    <label for="" class="fw-bold p-2"
                                                        style="background-color:#262b66; color:white; font-size:18px;"
                                                        id="card-header-box">Operating Management Details</label>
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
                                                                        @if ($complianceData->atar_comp_id == $list->id) selected @endif>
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
                                                <div class="row g-3 border rounded m-2 my-1 p-2 pb-4">
                                                    <label for="" class="fw-bold p-2"
                                                        style="background-color:#262b66; color:white; font-size:18px;"
                                                        id="card-header-box">Legal Compliance Details
                                                    </label>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label class="form-label require">Legal Compliance
                                                                Title</label>
                                                            <input type="text" name="legal_comp_title"
                                                                id="legal_comp_title" class="form-control"
                                                                value="{{ $complianceData->atar_proj_name ?? '' }}">
                                                            <span class="text-danger other_cert_start_date_error"
                                                                style="font-size: 12px;"></span>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label class="form-label require">Type of Legal
                                                                Compliance</label>
                                                            <select name="legal_comp_type" id="legal_comp_type"
                                                                class="form-control select2" style="width: 100%">
                                                                <option value="">Select Type of Legal Compliance
                                                                </option>
                                                                @foreach ($type_legal_compliance as $key => $value)
                                                                    <option value="{{ $value->haz_type_auto_id }}"
                                                                        @if (!empty($complianceData) && encryptId($value->haz_type_auto_id) == encryptId($complianceData->atar_imp_id)) selected @endif>
                                                                        {{ $value->haz_type_name }}</option>
                                                                @endforeach
                                                            </select>
                                                            <span class="text-danger cont_company_error"
                                                                style="font-size: 12px;"></span>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label class="form-label require">Frequency</label>
                                                            <select name="legal_comp_freq" id="legal_comp_freq"
                                                                class="form-control select2" style="width: 100%">
                                                                <option value="">Select Frequency</option>
                                                                @foreach ($frequency as $key => $value)
                                                                    <option value="{{ $key }}"
                                                                        @if (!empty($complianceData) && encryptId($key) == encryptId($complianceData->atar_pro_dh_id)) selected @endif>
                                                                        {{ $value }}</option>
                                                                @endforeach
                                                            </select>
                                                            <span class="text-danger cont_company_error"
                                                                style="font-size: 12px;"></span>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <div class="form-group form-input">
                                                            <label class="form-label require">Compliance
                                                                Description</label>
                                                            <textarea name="atar_desc" id="atar_desc" ckedit="ckeditor">{{ $complianceData->atar_imp_desc ?? '' }}</textarea>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row g-3 border rounded m-2 my-1 p-2 pb-4">
                                                    <label for="" class="fw-bold p-2"
                                                        style="background-color:#262b66; color:white; font-size:18px;"
                                                        id="card-header-box">
                                                        UPLOAD DETAILS
                                                        <span class="btn btn-xs btn-success float-end addMorcerti"
                                                            id="">
                                                            <i class="fa fa-plus-square"></i> Add More
                                                        </span>
                                                    </label>
                                                    <div class="competency-details">
                                                        <div class="row">
                                                            @if ($Legal_compliance_images->isNotEmpty())
                                                                @foreach ($Legal_compliance_images as $image)
                                                                    <input type="hidden" name="atar_att_id[]"
                                                                        id="id"
                                                                        value="{{ encryptId($image->atar_att_id) }}">
                                                                    <input type="hidden" name="atar_file_paths[]"
                                                                        value="{{ $image->atar_file_path }}">
                                                                    <div class="col-md-4 mt-2">
                                                                        <label class="mb-2 require">Image Upload</label>
                                                                        <div class="form-group form-input">
                                                                            <div class="fileinput fileinput-new"
                                                                                data-provides="fileinput">
                                                                                <div class="fileinput-preview img-thumbnail"
                                                                                    data-trigger="fileinput"
                                                                                    style="width: 200px; height: 150px;">
                                                                                     @php
                                                                                        $filePath = $image->atar_file_path ?? '';
                                                                                        $fileUrl  = asset($filePath);
                                                                                        $extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
                                                                                        $imageExtensions = ['jpg','jpeg','png'];
                                                                                    @endphp

                                                                                    @if(in_array($extension, $imageExtensions))
                                                                                        <img src="{{ $fileUrl }}" style="max-width:100%; max-height:100%;" />
                                                                                    @else
                                                                                        <div class="text-center mt-4">
                                                                                            <a href="{{ $fileUrl }}" target="_blank" class="btn btn-sm btn-info">
                                                                                                View Document
                                                                                            </a>
                                                                                        </div>
                                                                                    @endif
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
                                                                                            class="form-control other_competency_certi"
                                                                                            accept="application/pdf,
                                                                                        application/msword,
                                                                                        application/vnd.openxmlformats-officedocument.wordprocessingml.document,
                                                                                        application/vnd.ms-excel,
                                                                                        application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,
                                                                                        image/jpeg,
                                                                                        image/jpg,
                                                                                        image/png"><br>
                                                                                </div>
                                                                            </div>
                                                                            <span class="error fileuploaderror"></span>
                                                                             <p class="mini-txt">Accepts only PDF, DOC,
                                                                                    DOCX, XLS, XLSX, JPG, JPEG, PNG files
                                                                                </p>
                                                                        </div><br>
                                                                    </div>
                                                                @endforeach
                                                            @else
                                                                <div class="col-md-4 mt-2">
                                                                    <label class="mb-2">Upload</label>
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
                                                                        <span class="error fileuploaderror"></span>
                                                                    </div><br>
                                                                </div>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                                <hr>
                                                <div class="submit-button" style="text-align: center;">
                                                    <input type="hidden" name="action_type" id="action_type"
                                                        value="1">
                                                    <x-button-submit class="submit" attr_sub="1"></x-button-submit>
                                                    @if($complianceData->atar_app_status != 0 && $complianceData->atar_app_status != 1)
                                                        <button type="button" id="drafted" attr_drft="0"
                                                            class="btn btn-info">
                                                            {{ __('common.draft') }}
                                                        </button>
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
@stop
@push('script')
    <script type="text/javascript" nonce="projectcab">
        $(document).on('click', '.submit-buttons', function(e) {
           e.stopImmediatePropagation();
       });
        CKEDITOR.replace('atar_desc', {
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
        function toggleFields() {
            var obsType = $('#obs_type_id option:selected').data('id');
            var obsRiskId = $('#obs_risk_id').val();
            console.log("Observation Type:", obsType);
            console.log("Risk Rating:", obsRiskId);
            console.log("Current Risk Rating Display:", $('.risk_rating').css('display'));
            if (obsType == 1 || obsType == 2) {
                $('.risk_rating')
                    .removeClass('force-hide')
                    .removeAttr('style')
                    .css({
                        'display': 'block',
                        'visibility': 'visible',
                        'opacity': '1'
                    });
            } else {
                $('.risk_rating')
                    .addClass('force-hide')
                    .removeAttr('style')
                    .css({
                        'display': 'none',
                        'visibility': 'hidden',
                        'opacity': '0',
                        'height': '0px'
                    });
                $('#obs_risk_id').val('').trigger('change');
            }
        }
        $(document).ready(function() {
            toggleFields();
            $('#obs_type_id, #obs_risk_id').on('change', function() {
                toggleFields();
            });
        });
        $(document).ready(function() {
            var initialCompanyId = $('#cont_company').val();
            var preselectedLocationId = "{{ encryptId($complianceData->atar_spec_loc_id) ?? '0' }}";
            var preselectedUnitId = "{{ encryptId($complianceData->atar_loc_id) ?? '0' }}";
            var preselectedDepartmentId = "{{ encryptId($complianceData->atar_dept_id) ?? '0' }}";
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
            function fetchLocations(cont_company, preselectedLocationId, callback) {
                if (cont_company) {
                    $.ajax({
                        url: "{{ admin_url('location/ajax-list/') }}" + cont_company + '/' +
                            preselectedLocationId,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            console.log("Fetched Locations:", data);
                            console.log("Preselected Location ID:", preselectedLocationId);
                            $('#cont_location').empty().append(
                                '<option value="">Select Location</option>');
                            $.each(data, function(key, value) {
                                console.log("Comparing:", value.id, "with",
                                    preselectedLocationId);
                                var selected = (String(value.id).trim() === String(
                                    preselectedLocationId).trim()) ? 'selected' : '';
                                console.log("Result:", selected);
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
            function validateFileTypes(selector) {
                let allowedExtensions = [
                    'pdf','doc','docx','xls','xlsx','jpg','jpeg','png'
                ];
                let isValid = true;
                $(selector).each(function () {
                    if (this.files.length > 0) {
                        let fileName = this.files[0].name;
                        let extension = fileName.split('.').pop().toLowerCase();
                        if (!allowedExtensions.includes(extension)) {
                            // alert("Invalid file type. Allowed: PDF, DOC, DOCX, XLS, XLSX, JPG, JPEG, PNG");
                            $(this).val('');
                            isValid = false;
                        }
                    }
                });
                return isValid;
            }
            CKEDITOR.instances['atar_desc'].on('change', function() {
                CKEDITOR.instances['atar_desc'].updateElement();
                $('#atar_desc').valid();
            });
            function initializeValidation(isDraft) {
                $('#legaledit').validate({
                    ignore: [],
                    rules: {
                        legal_comp_title: {
                            required: !isDraft,
                            minlength: isDraft ? 0 : 3,
                            maxlength: 25,
                            normalizer: function(value) {
                                return $.trim(value); // 🔥 removes spaces
                            }
                        },
                        legal_comp_freq: {
                            required: !isDraft
                        },
                        legal_comp_type: {
                            required: !isDraft
                        },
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
                        atar_desc: {
                            required: !isDraft,
                            minlength: isDraft ? 0 : 5,
                            maxlength: 255,
                            normalizer: function(value) {
                                return value
                                    .replace(/<[^>]*>/g, '')
                                    .replace(/&nbsp;/gi, '')
                                    .trim();
                            }
                        },
                        "useeafterfix[]": {
                            required: function() {
                                let hasExisting =
                                    {{ $Legal_compliance_images->isNotEmpty() ? 'true' : 'false' }};
                                return !hasExisting && !isDraft;
                            }
                        }
                    },
                    messages: {
                        legal_comp_title: {
                            required: "Legal Compliance Title is required",
                            minlength: "Minimum 3 characters required",
                            maxlength: "Maximum 25 characters allowed"
                        },
                        legal_comp_freq: {
                            required: "Frequency is required"
                        },
                        legal_comp_type: {
                            required: "Type of Legal Compliance is required"
                        },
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
                        atar_desc: {
                            required: "Compliance Description is Required",
                            minlength: "Minimum 5 characters required",
                            maxlength: "Maximum 255 characters allowed",
                        },
                        "useeafterfix[]": {
                            required: ""
                        }
                    },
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
                            validateFieldGroup('.useeafterfix', 'Upload is required');
                        }
                    },
                    submitHandler: function(form) {
                        for (var instance in CKEDITOR.instances) {
                            CKEDITOR.instances[instance].updateElement();
                        }
                        if (!isDraft) {

                          let fileRequiredValid = validateFieldGroup('.useeafterfix', 'Upload is required');
                          if (!fileRequiredValid) return false;

                        let fileTypeValid = validateFileTypes('input[name="useeafterfix[]"]');
                        if (!fileTypeValid) return false;
                        }
                        Swal.fire({
                            title: 'Are you sure?',
                            text: "Do you want to submit?",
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
                        return false;
                    },
                });
                CKEDITOR.instances['atar_desc'].on('change', function() {
                    $('#atar_desc').valid();
                });
            }
            initializeValidation(false);
            $("#drafted, .submit-buttons").on("click", function(e) {
                e.preventDefault();
                let actionType = $(this).attr("id") === "drafted" ? 0 : 1;
                $("#action_type").val(actionType);
                 for (var instance in CKEDITOR.instances) {
                    CKEDITOR.instances[instance].updateElement();
                }
                let validator = $("#legaledit").data('validator');
                if (validator) {
                    validator.destroy();
                }
                initializeValidation(actionType === 0);
                let isValid = $("#legaledit").valid();
                if (actionType === 1) {
                    isValid = isValid && validateFieldGroup('.useeafterfix', 'Upload is required');
                } else {
                    $(".useeafterfix").each(function() {
                        let field = $(this);
                        let errorSpan = field.closest('.form-group').find('.useeafterfix_error');
                        errorSpan.text('');
                        field.removeClass('invalid-input');
                    });
                }
                if (isValid) {
                    $("#legaledit").submit();
                }
            });
            $(document).on('change', '.useeafterfix', function() {
                if ($("#action_type").val() == 1) {
                    validateFieldGroup('.useeafterfix', 'Upload is required');
                }
            });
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
            });
            $(document).on('change', '.useeafterfix', function() {
                $(this).removeClass('is-invalid');
                $(this).closest('.form-input').find('span.error').remove();
            });
            $(document).on('click', '.addMorcerti', function() {
                initializeValidation($('#action_type').val() == 0);
            });
        });
        $(document).on('click', '.removeCertinew', function() {
            $(this).closest('.col-sm-4').remove();
        });
    </script>
@endpush
