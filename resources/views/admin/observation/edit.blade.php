@extends('admin.layouts.layout')
@section('title', __('observation.edit_bbs'))
@section('pageurl', admin_url('observation/list'))
@section('content')


@push('style')
<style>
    .require::after {
        content: ' *';
        color: red;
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
                        <li class="breadcrumb-item" aria-current="page">{{ __('observation.bbs') }}</li>
                        <li class="breadcrumb-item active" aria-current="page">{{ __('observation.edit_bbs') }}</li>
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
                                        <h5 class="card-title">{{ __('observation.edit_bbs') }}</h5>
                                    </div>
                                    <div class="ms-auto">
                                        <x-button-back href="{{ admin_url('observation/list') }}"></x-button-back>
                                    </div>
                                </div>
                            </div>
                            <hr />
                            <form id="observationedit" novalidate method="POST"
                                action="{{ admin_url('observation/edit/submit') }}" autocomplete="off"
                                enctype="multipart/form-data" novalidate>

                                <div class="p-4 border rounded">
                                    @csrf
                                    <div class="row g-3">

                                        <input type="hidden" name="created_by"
                                            value="{{ $observationData->created_by }}">


                                        <label for=""
                                            class="fw-bold p-2 btn-primary" style="font-size:18px;"
                                            id="card-header-box">{{ __('observation.bbs_basic_details') }}</label>
                                        <input type="hidden" name="id" id="id"
                                            value="{{ encryptId($observationData->obs_auto_id) }}">

                                        <div class="col-md-4 form-input">
                                            <label class="form-label">{{ __('observation.hse_bbs') }}</label> <input type="text" readonly name="obs_reporter" id='obs_reporter'
                                                class="form-control" value="{{ getUsername($observationData->obs_reporter_id) }}">
                                        </div>


                                        <div class="col-md-4 form-input" style="display:none;">
                                            {{ __('observation.reporter_id') }}
                                            <input type="text" readonly name="obs_reporter_id" id='obs_reporter_id'
                                                class="form-control"
                                                value="{{ getUsername($observationData->obs_reporter_id) }}">
                                        </div>

                                        <div class="col-md-4 form-input">
                                            <label class="form-label">{{ __('common.des_name') }}</label>
                                            <input type="text" readonly name="DES_NAME" id='DES_NAME'
                                                class="form-control"
                                                value="{{ $Designation }}">
                                        </div>

                                        <div class="col-md-4 form-input">
                                            <label class="form-label">{{ __('observation.reported_datetime') }}</label> <input type="text" readonly name="obs_report_datetime" id='obs_reporter'
                                                class="form-control"
                                                value="{{ Displaydatetimeformat($observationData->obs_report_datetime) }}">
                                        </div>

                                    </div>

                                    <div class="row g-3" style="padding-top: 50px;">
                                        <label for=""
                                            class="fw-bold p-2 btn-primary" style="font-size:18px;"
                                            id="card-header-box">{{ __('common.operating_management_details') }}</label>
                                        <div class="col-md-4 form-input">
                                            <label class="form-label require">{{ __('common.company_name') }}</label>
                                            <select name="cont_company" id="cont_company" class=" form-control select2"
                                                disabled style="width: 100%">
                                                <option value="">{{ __('common.select_comp') }}</option>
                                                @foreach ($companyList as $list)
                                                <option value="{{ encryptId($list->id) }}"
                                                    @if ($observationData->obs_comp_id == $list->id) selected @endif>
                                                    {{ $list->company_name }}
                                                </option>
                                                @endforeach
                                            </select>
                                            <span class="text-danger cont_company_error"
                                                style="font-size: 12px;"></span>
                                        </div>


                                        <div class="col-md-4 form-input">
                                            <label class="form-label require">{{ __('common.loc_name') }}</label>
                                            <select name="cont_location" id="cont_location"
                                                class=" form-control select2" disabled style="width: 100%">
                                                <option value="">{{ __('common.select_loc') }}</option>
                                            </select>
                                            <span class="text-danger cont_location_error"
                                                style="font-size: 12px;"></span>
                                        </div>


                                        <div class="col-md-4 form-input">
                                            <label class="form-label require">{{ __('common.unit_name') }}</label>
                                            <select name="cont_unit" id="cont_unit" class=" form-control select2"
                                                disabled style="width: 100%">
                                                <option value="">{{ __('common.select_unit') }}</option>
                                            </select>
                                            <span class="text-danger cont_unit_error" style="font-size: 12px;"></span>
                                        </div>


                                        <div class="col-md-4 form-input">
                                            <label class="form-label require">{{ __('common.dept_name') }}</label>
                                            <select name="cont_dept" id="cont_dept" class=" form-control select2"
                                                style="width: 100%">
                                                <option value="">{{ __('common.select_dept') }}</option>
                                            </select>
                                            <span class="text-danger cont_dept_error" style="font-size: 12px;"></span>
                                        </div>


                                        <div class="col-md-4 form-input">
                                            <label class="form-label require">{{ __('common.project_name') }}</label>
                                            <select name="obs_project_id" id="obs_project_id" disabled
                                                class="form-control select2" style="width: 100%">
                                                <option value="">{{ __('common.select_proj') }}</option>
                                                @foreach ($ProjectList as $list)
                                                <option value="{{ encryptId($list->id) }}" @if ($observationData->obs_project_id == $list->id) selected @endif>
                                                    {{ $list->project_name }}
                                                </option>
                                                @endforeach
                                            </select>
                                        </div>



                                    </div>

                                    <div class="row g-3" style="padding-top: 50px;">

                                        <label for=""
                                            class="fw-bold p-2 btn-primary" style="font-size:18px;"
                                            id="card-header-box">{{ __('observation.bbs_details_section') }}</label>
                                        <div class="col-md-4 form-input">
                                            <label class="form-label require"><label class="form-label require">{{ __('observation.hse_cat') }}</label>
                                            </label>
                                            <select name="obs_cat_id" id="obs_cat_id" class=" form-control select2"
                                                style="width: 100%">
                                                <option value="">{{ __('observation.select_hse_category') }}</option>
                                                @foreach ($observationcat as $cat)
                                                <option value="{{ encryptId($cat->hse_id) }}"
                                                    @if ($observationData->obs_cat_id == $cat->hse_id) selected @endif>
                                                    {{ $cat->hse_cat }}
                                                </option>
                                                @endforeach
                                            </select>
                                            <span class="text-danger cont_company_error"
                                                style="font-size: 12px;"></span>
                                        </div>


                                        <div class="col-md-4 form-input">
                                            <label class="form-label require">{{ __('observation.date_of_bbs') }}</label>
                                            <input type="text" name="obs_date" id="obs_date"
                                                class="form-control"
                                                value="{{ $observationData->obs_date ? Displaydateformat($observationData->obs_date) : '' }}">
                                            <span class="text-danger other_cert_start_date_error"
                                                style="font-size: 12px;"></span>
                                        </div>


                                        <div class="col-md-4 form-input">
                                            <label class="form-label require">{{ __('observation.bbs_typ') }}</label>
                                            <select name="obs_type_id" id="obs_type_id" class="form-control select2"
                                                style="width: 100%">
                                                <option value="">{{ __('observation.select_bbs_type') }}</option>
                                                @foreach ($observationtype as $list)
                                                <option value="{{ encryptId($list->hse_id) }}"
                                                    data-id="{{ $list->hse_id }}"
                                                    @if ($observationData->obs_type_id == $list->hse_id) selected @endif>
                                                    {{ $list->hse_type }}
                                                </option>
                                                @endforeach
                                            </select>
                                            <span class="text-danger cont_company_error"
                                                style="font-size: 12px;"></span>
                                        </div>


                                        <div class="col-md-4 form-input risk_rating" style="display: none !important;">
                                            <label class="form-label require">{{ __('observation.risk_rating') }}</label>
                                            <select name="obs_risk_id" id="obs_risk_id" class="form-control select2"
                                                style="width: 100%">
                                                <option value="">{{ __('observation.select_risk_rating') }}</option>
                                                @foreach ($risk_rating as $id => $risk_level)
                                                <option value="{{ encryptId($id) }}"
                                                    @if ($observationData->obs_risk_id == $id) selected @endif>
                                                    {{ $risk_level }}
                                                </option>
                                                @endforeach
                                            </select>
                                            <span class="text-danger cont_company_error"
                                                style="font-size: 12px;"></span>
                                        </div>


                                        <div class="col-md-12 form-input">
                                            <label class="form-label require">{{ __('observation.bbs_description') }}</label>
                                            <textarea name="obs_desc" id="obs_desc" ckedit="ckeditor">{{ $observationData->obs_desc }}</textarea>
                                        </div>


                                    </div>

                                    <div class="row g-3 job-owner" style="padding-top: 50px;">
                                        <label for=""
                                            class="fw-bold p-2 btn-primary" style="font-size:18px;"
                                            id="card-header-box">{{ __('observation.photo_details') }}</label>

                                        <label for="" class="fw-bold p-2"
                                            style="color:rgb(84, 59, 59); font-size:18px;"
                                            id="card-header-box">
                                            <span class="btn btn-xs btn-success float-end addMorcerti" id="">
                                                <i class="fa fa-plus-square"></i> {{ __('common.add_more') }}
                                            </span>
                                        </label>
                                        <div class="competency-details">
                                            <div class="row">
                                                @if (!empty($observationimage[0]))
                                                @foreach ($observationimage as $image)
                                                <input type="hidden" name="obs_att_id[]" id="id"
                                                    value="{{ encryptId($image->obs_att_id) }}">
                                                <input type="hidden" name="obs_file_paths[]"
                                                    value="{{ $image->obs_file_path }}">

                                                @php
                                                $fileUrl = asset('/' . ($image->obs_file_path ?? ''));
                                                $extension = strtolower(pathinfo($image->obs_file_path, PATHINFO_EXTENSION));
                                                $isImage = in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp']);
                                                $isPDF = ($extension === 'pdf');
                                                @endphp

                                                <div class="col-md-4 mt-2">
                                                    <label class="mb-2 require">{{ __('observation.image_upload') }}</label>
                                                    <div class="form-group form-input">
                                                        <div class="fileinput fileinput-new"
                                                            data-provides="fileinput">
                                                            <div class="fileinput-preview img-thumbnail"
                                                                data-trigger="fileinput"
                                                                style="width: 200px; height: 150px;">
                                                                @php
                                                                $imageUrl = asset(
                                                                '/' . ($image->obs_file_path ?? ''),
                                                                );
                                                                @endphp

                                                                {{-- IMAGE PREVIEW --}}
                                                                @if ($isImage)
                                                                <img src="{{ $fileUrl }}" style="max-width:100%; max-height:100%;">
                                                                @endif

                                                                {{-- PDF PREVIEW --}}
                                                                @if ($isPDF)
                                                                <p>{{ __('observation.pdf_file') }}</p>
                                                                <a href="{{ $fileUrl }}" target="_blank" class="btn btn-sm btn-info">
                                                                    {{$image->obs_file_path}}
                                                                </a>
                                                                @endif
                                                            </div>
                                                            <div style="margin-right: 5px;">
                                                                <span class="btn-file"
                                                                    style="display: inline-block;">
                                                                    <span
                                                                        class="btn btn-sm btn-primary fileinput-new">{{ __('observation.upload_attachment') }}</span>
                                                                    <span
                                                                        class="btn btn-sm btn-warning fileinput-exists">{{ __('common.change') }}</span>
                                                                    <input type="file"
                                                                        name="useeafterfix[]"
                                                                        class="form-control other_competency_certi"
                                                                        accept="image/*,application/pdf"><br>
                                                            </div>
                                                        </div>
                                                        <span class="error fileuploaderror"></span>
                                                    </div><br>
                                                </div>
                                                @endforeach
                                                @else
                                                <div class="col-md-4 mt-2">
                                                    <label class="mb-2 require">{{ __('observation.image_upload') }}</label>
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
                                                                        class="btn btn-sm btn-primary fileinput-new"> {{ __('observation.upload_attachment') }}
                                                                    </span>
                                                                    <span
                                                                        class="btn btn-sm btn-warning fileinput-exists"> {{ __('common.change') }}
                                                                    </span>
                                                                    <input type="file" name="useeafterfix[]"
                                                                        class="form-control useeafterfix"
                                                                        accept="image/*"><br>
                                                                    <span class="text-danger useeafterfix_error"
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
                                </div>

                        </div>
                        <div class="row card-bottom d-flex">
                            <div class="col-12 mt-2 mb-3 text-center">
                                <hr>

                                <input type="hidden" name="action_type" id="action_type" value="1">

                                <x-button-submit></x-button-submit>
                                @if(isset($observationData) && $observationData->obs_app_status == 0)
                                <button type="button" id="drafted" attr_drft="0" class="btn btn-info">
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
    <!--end row-->
</div>
</div>
@stop
@push('script')
<script type="text/javascript" nonce="projectcab">
    CKEDITOR.replace('obs_desc', {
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
        console.log("BBS Type:", obsType);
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
    // $(document).ready(function () {
    //     toggleFields();
    //     $('#obs_type_id, #obs_risk_id').on('change', function () {
    //         toggleFields();
    //     });
    // });
    $(document).ready(function() {
        var initialCompanyId = $('#cont_company').val();
        var preselectedLocationId = "{{ encryptId($observationData->obs_area_id) ?? '0' }}";
        var preselectedUnitId = "{{ encryptId($observationData->obs_building_id) ?? '0' }}";
        var preselectedDepartmentId = "{{ encryptId($observationData->obs_dept_id) ?? '0' }}";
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
                    url: "{{ admin_url('location/ajax-list/') }}" + cont_company + '/' + preselectedLocationId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        

                        $('#cont_location').empty().append('<option value="">{{ __("common.select_loc") }}</option>');
                        $.each(data, function(key, value) {
                            console.log("Comparing:", value.id, "with", preselectedLocationId);
                            var selected = (String(value.id).trim() === String(preselectedLocationId).trim()) ? 'selected' : '';
                            console.log("Result:", selected);
                            $('#cont_location').append('<option value="' + value.id + '" ' + selected + '>' + value.name + '</option>');
                        });
                        $('#cont_location').val(preselectedLocationId).trigger('change');
                        if (callback) callback();
                    }
                });
            } else {
                $('#cont_location').empty().append('<option value="">{{ __("common.select_loc") }}</option>');
            }
        }

        function fetchUnits(cont_location, preselectedUnitId, callback) {
            if (cont_location) {
                $.ajax({
                    url: "{{ admin_url('unit/ajax-list/') }}" + cont_location + '/' + preselectedUnitId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#cont_unit').empty().append('<option value="">{{ __("common.select_unit") }}</option>');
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
                $('#cont_unit').empty().append('<option value="">{{ __("common.select_unit") }}</option>');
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
                            '<option value="">{{ __("common.select_dept") }}</option>');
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
                $('#cont_dept').empty().append('<option value="">{{ __("common.select_dept") }}</option>');
            }
        }
    });

    $(document).ready(function() {
        toggleFields();
        $('#obs_type_id').on('change', function() {
            toggleFields();
        });
    });
    $(document).ready(function() {
        let today = new Date();
        let pastTwoDays = new Date();
        pastTwoDays.setDate(today.getDate() - 2);

        $("#obs_date").datepicker({
            autoclose: true,
            format: 'dd-mm-yyyy',
            todayHighlight: true,
            startDate: pastTwoDays,
            endDate: today
        });
        let obsDate = "{{ $observationData->obs_date ? Displaydateformat($observationData->obs_date) : '' }}";
        if (obsDate) {
            $("#obs_date").val(obsDate);
        }
        $("#obs_date").on('focus', function() {
            $(this).val('');
        });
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
        const encType3 = "{{ encryptId(3) }}";

        function initializeValidation(isDraft) {
            if ($('#observationedit').data('validator')) {
                $('#observationedit').validate().destroy();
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
                obs_project_id: {
                    required: true
                },
            };
            const messages = {
                cont_company: {
                    required: "{{ __('administration.company_req') }}"
                },
                cont_location: {
                    required: "{{ __('administration.location_req') }}"
                },
                cont_unit: {
                    required: "{{ __('administration.unit_req') }}"
                },
                cont_dept: {
                    required: "{{ __('administration.department_req') }}"
                },
                obs_project_id: {
                    required: "{{ __('administration.project_req') }}"
                },
            };
            if (!isDraft) {
                Object.assign(rules, {
                    obs_cat_id: {
                        required: true
                    },
                    obs_date: {
                        required: true
                    },
                    obs_type_id: {
                        required: true
                    },
                    obs_desc: {
                        required: function() {
                            const data = CKEDITOR.instances['obs_desc'].getData();
                            const plainText = $('<div>').html(data).text().trim();
                            return plainText.length === 0;
                        },
                        minlength: 5,
                        maxlength: 600,
                        normalizer: function(value) {
                            const data = CKEDITOR.instances['obs_desc'].getData();
                            return $('<div>').html(data).text().trim();
                        }
                    },
                    obs_risk_id: {
                        required: function() {
                            return $('#obs_type_id').val() != encType3;
                        },
                    },
                });
                Object.assign(messages, {
                    obs_cat_id: {
                        required: "{{ __('observation.obs_cat_req') }}"
                    },
                    obs_date: {
                        required: "{{ __('observation.obs_date_req') }}"
                    },
                    obs_type_id: {
                        required: "{{ __('observation.obs_type_req') }}"
                    },
                    obs_desc: {
                        required: "{{ __('observation.obs_desc_req') }}",
                        minlength: "{{ __('observation.obs_desc_min') }}",
                        maxlength: "{{ __('observation.obs_desc_max') }}"
                    },
                    obs_risk_id: {
                        required: "{{ __('observation.obs_risk_req') }}"
                    },
                });
            }
            $('#observationedit').validate({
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
                        validateFieldGroup('.useeafterfix', "{{ __('observation.obs_image_req') }}");
                    }
                },
                submitHandler: function(form) {

                    if (typeof CKEDITOR !== 'undefined' && CKEDITOR.instances['obs_desc']) {
                        CKEDITOR.instances['obs_desc'].updateElement();
                    }

                    let actionType = $("#action_type").val();

                    if (actionType == 0) {
                        form.submit();
                        return;
                    }

                    if (!isDraft) {
                        const fileValid = validateFieldGroup('.useeafterfix', '{{ __(\'observation.obs_image_req\') }}');
                        if (!fileValid) return false;
                    }

                    Swal.fire({
                        title: "{{ __('common.are_you_sure') }}",
                        text: "{{ __('observation.submit_confirm_msg') }}",
                        icon: "question",
                        showCancelButton: true,
                        confirmButtonText: "Yes",
                        cancelButtonText: "No"
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                }
            });
            if (typeof CKEDITOR !== 'undefined' && CKEDITOR.instances['obs_desc']) {
                $('#obs_desc').val(CKEDITOR.instances['obs_desc'].getData()).trigger('change');
                CKEDITOR.instances['obs_desc'].on('change', function() {
                    $('#obs_desc').val(this.getData()).trigger('change');
                });
            }
        }
        $("#drafted").on("click", function(e) {
            e.preventDefault();

            $('.useeafterfix').each(function() {
                const field = $(this);
                const errorSpan = field.closest('.form-group').find('.useeafterfix_error');
                errorSpan.text('');
                field.removeClass('invalid-input is-invalid');
            });

            initializeValidation(true);

            if ($("#observationedit").valid()) {

                $("#action_type").val(0);

                Swal.fire({
                    title: "{{ __('common.are_you_sure') }}",
                    text: "{{ __('observation.draft_confirm_msg') }}",
                    icon: "question",
                    showCancelButton: true,
                    confirmButtonText: "{{ __('common.yes') }}",
                    confirmButtonText: "{{ __('common.yes') }}"
                }).then((result) => {
                    if (result.isConfirmed) {
                        $("#observationedit").submit();
                    }
                });
            }
        });
        $(".submit-buttons").on("click", function(e) {
            e.preventDefault();
            initializeValidation(false);
            if (typeof CKEDITOR !== 'undefined' && CKEDITOR.instances['obs_desc']) {
                CKEDITOR.instances['obs_desc'].updateElement();
            }
            if ($("#observationedit").valid() && validateFieldGroup('.useeafterfix', '{{ __(\'observation.obs_image_req\') }}')) {
                $("#action_type").val(1);
                $("#observationedit").submit();
            } else {
                $("#observationedit").validate().invalid;
                $.each($("#observationedit").validate().errorList, function(key, value) {
                    console.log("Invalid field:", value.element.name, "- Error:", value.message);
                });
            }
        });
        $(document).on('change', '.useeafterfix', function() {
            validateFieldGroup('.useeafterfix', '{{ __(\'observation.obs_image_req\') }}');
        });
        $(document).on('click', '.addMorcerti', function(e) {
            e.preventDefault();
            let newFields = `
                    <div class="col-sm-4 mt-3">
                        <span class="float-right removeCertinew"><i class="fa fa-trash text-danger"></i></span>
                        <div class="form-group form-input">
                            <div class="fileinput fileinput-new" data-provides="fileinput">
                                <div class="fileinput-preview img-thumbnail" data-trigger="fileinput" style="width: 200px; height: 150px;">
                                    <img src="{{ asset('/assets/images/photo.png') }}" />
                                </div>
                                <div style="margin-right: 5px;">
                                    <span class="btn-file" style="display: inline-block;">
                                        <span class="btn btn-sm btn-primary fileinput-new">Upload attachment</span>
                                        <span class="btn btn-sm btn-warning fileinput-exists">{{ __('common.change') }}</span>
                                        <input type="file" name="useeafterfix[]" class="form-control useeafterfix" accept="image/*,application/pdf"><br>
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