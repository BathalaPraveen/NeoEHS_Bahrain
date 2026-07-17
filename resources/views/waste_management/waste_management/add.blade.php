@extends('admin.layouts.layout')
@section('title', __('waste_management.waste_management_add_title'))
@section('pageurl', admin_url('waste_management/disposal'))
@section('content')
    <style>
      .require::after {
            content: ' *';
            color: red;
        }

        .mb-3 {
            margin-bottom: 1.5rem !important;
        }

        .fa {
            color: #fff !important;
            font-size: 10px;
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
                            <li class="breadcrumb-item" aria-current="page">{{ __('waste_management.waste_management_title') }}</li>
                            <li class="breadcrumb-item active" aria-current="page">{{ __('waste_management.waste_management_add_title') }}</li>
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
                                            <h5 class="card-title">{{ __('waste_management.add_waste_management_title') }}</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <x-button-back href="{{ admin_url('waste_management/disposal') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <hr />



                                <div class="basic-form">
                                    <form method="POST" id="observationadd"
                                        action="{{ admin_url('waste_management/add/submit') }}"
                                        enctype="multipart/form-data">
                                        @csrf
                                        <div class="row">
                                            <div>
                                                  <div class="row g-3 border rounded m-2 p-2 pb-4 ">
                                                    <label for="" class="fw-bold p-2 bg-primary"
                                                        style="color:white; font-size:18px;"
                                                        id="card-header-box">{{ __('waste_management.reporter_details') }}</label>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label class="form-label">{{ __('common.reporter_name') }}</label>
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
                                                                class="form-control" value="{{ $Designation }}">
                                                        </div>
                                                    </div>
                                                    <input type="hidden" name="atar_desg_id" id="atar_desg_id"
                                                        value={{ $Desig_id }}>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label class="form-label">{{ __('common.reported_date_time') }}</label>
                                                            <input type="text" readonly name="atar_report_datetime"
                                                                id='obs_reporter' class="form-control"
                                                                value="{{DisplayDatetimeformat ($currentDateTime) }}">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div>
                                                <div class="row g-3 border rounded m-2 p-2 pb-4 ">
                                                    <label for="" class="fw-bold p-2  bg-primary"
                                                        style="color:white; font-size:18px;"
                                                        id="card-header-box">{{ __('common.operating_management_details') }}</label>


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
                                                    <label for="" class="fw-bold p-2  bg-primary"
                                                        style=" color:white; font-size:18px;"
                                                        id="card-header-box">
                                                        {{ __('waste_management.disposal_details') }}
                                                    </label>

                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label class="form-label require">{{ __('waste_management.select_main_category') }}</label>
                                                            <select name="main_category_id" id="main_category_id"
                                                                class="form-control select2" style="width: 100%">
                                                                <option value="">{{ __('waste_management.select_main_category') }}</option>
                                                                @foreach ($mainCategories as $category)
                                                                    <option
                                                                        value="{{ encryptId($category->was_main_cat_id) }}">
                                                                        {{ $category->was_main_cat_name }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label class="form-label require">{{ __('waste_management.select_sub_category') }}</label>
                                                            <select name="sub_category_id" id="sub_category_id"
                                                                class="form-control select2" style="width: 100%">
                                                                <option value="">{{ __('waste_management.select_sub_category') }}</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label class="form-label require">{{ __('waste_management.select_waste_type_label') }}</label>
                                                            <select name="was_type_id" id="was_type_id"
                                                                class="form-control select2" style="width: 100%">
                                                                <option value="">{{ __('waste_management.select_waste_type_msg') }}</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label class="form-label require">{{ __('waste_management.quantity') }}</label>
                                                            <input type="number" class="form-control" id="quantity"
                                                                name="quantity" required min="1">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label class="form-label require">{{ __('waste_management.uom_label') }}</label>
                                                            <select name="UOM" id="UOM"
                                                                class="form-control select2" style="width: 100%">
                                                                <option value="">{{ __('waste_management.select_uom') }}</option>
                                                                @foreach ($uomList as $uom)
                                                                    <option value="{{ encryptId($uom->was_uom_id) }}">
                                                                        {{ $uom->was_uom_name }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <hr>
                                            <div class="submit-button" style="text-align: center;">
                                                <input type="hidden" name="action_type" id="action_type"
                                                    value="1">
                                                <x-button-submit class="submit" attr_sub="1"></x-button-submit>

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

            $('#main_category_id').change(function() {
                const mainCatId = $(this).val();
                const subCategoryDropdown = $('#sub_category_id');

                if (mainCatId) {
                    $.ajax({
                        url: "{{ admin_url('waste_was_type/waste_sub_dropdown') }}",
                        type: 'get',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            id: mainCatId,
                        },
                        dataType: 'json',
                        beforeSend: function() {
                            subCategoryDropdown.html('<option value="">{{ __('waste_management.loading') }}</option>');
                        },
                        success: function(response) {
                            if (response.length > 0) {
                                let options = '<option value="">{{ __('waste_management.select_sub_category') }}</option>';
                                $.each(response, function(key, value) {
                                    options += '<option value="' + value
                                        .was_sub_cat_id + '">' + value
                                        .was_sub_cat_name + '</option>';
                                });
                                subCategoryDropdown.html(options).prop('disabled',
                                false); // Uncommented this line
                            } else {
                                subCategoryDropdown.html(
                                        '<option value="">{{ __('waste_management.no_subcategories_found') }}</option>')
                                    .prop('disabled', false);
                            }
                        },
                        error: function() {
                            subCategoryDropdown.html(
                                    '<option value="">{{ __('waste_management.error_loading_subcategories') }}</option>')
                                .prop('disabled', false);
                        }
                    });
                } else {
                    subCategoryDropdown.html('<option value="">{{ __('waste_management.select_sub_category') }}</option>').prop(
                        'disabled', true);
                }
            });
            $('#sub_category_id').change(function() {
                const mainCatId = $("#main_category_id").val();
                const subcatid = $("#sub_category_id").val();
                const subCategoryDropdown = $('#was_type_id');
                if (mainCatId) {
                    $.ajax({
                        url: "{{ admin_url('waste_management/getwastetypes') }}",
                        type: 'get',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            main_category_id: mainCatId, // main category ID
                            sub_category_id: subcatid // subcategory ID
                        },
                        dataType: 'json',
                        beforeSend: function() {
                            subCategoryDropdown.html('<option value="">{{ __('waste_management.loading') }}</option>');
                        },
                        success: function(response) {
                            if (response.length > 0) {
                                let options = '<option value="">{{ __('waste_management.select_waste_type_msg') }}</option>';
                                $.each(response, function(key, value) {
                                    options += '<option value="' + value.id + '">' +
                                        value.name + '</option>';
                                });
                                subCategoryDropdown.html(options).prop('disabled',
                                false); // Uncommented this line
                            } else {
                                subCategoryDropdown.html(
                                    '<option value="">{{ __('waste_management.no_wastetypes_found') }}</option>').prop(
                                    'disabled', false);
                            }
                        },
                        error: function() {
                            subCategoryDropdown.html(
                                '<option value="">{{ __('waste_management.error_loading_wastetype') }}</option>').prop(
                                'disabled', false);
                        }
                    });
                } else {
                    subCategoryDropdown.html('<option value="">{{ __('waste_management.select_sub_wastetype') }}</option>').prop(
                        'disabled', true);
                }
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
                        $('#cont_location').empty().append('<option value="">{{ __('common.select_loc') }}</option>');
                        $.each(data, function(key, value) {
                            $('#cont_location').append('<option value="' + value.id + '">' +
                                value
                                .name + '</option>');
                        });
                        $('#cont_location').trigger('change.');
                    },
                    error: function(xhr) {
                        alert('{{ __('common.er_fet_loc') }}');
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
                        $('#cont_unit').empty().append('<option value="">{{ __('common.select_unit') }}</option>');
                        $.each(data, function(key, value) {
                            $('#cont_unit').append('<option value="' + value.id + '">' + value
                                .name + '</option>');
                        });
                        $('#cont_unit').trigger('change.');
                    },
                    error: function(xhr) {
                        alert('{{ __('common.er_fet_unit') }}');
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
                            $('#cont_dept').append('<option value="' + value.id + '">' +
                                value
                                .name + '</option>');
                        });
                        $('#cont_dept').trigger('change.');
                    },
                    error: function(xhr) {
                        alert('{{ __('common.er_fet_dep') }}');
                    }
                });
            } else {
                $('#cont_dept').empty().append('<option value="">{{ __('common.select_dept') }}</option>');
                $('#cont_dept').trigger('change.');
            }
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
                $('#observationadd').validate({
                    ignore: [],
                    rules: {
                        legal_comp_title: {
                            required: !isDraft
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
                        main_category_id: {
                            required: true
                        },
                        sub_category_id: {
                            required: true
                        },
                        was_type_id: {
                            required: true
                        },
                        UOM: {
                            required: true
                        },
                        atar_desc: {
                            required: function() {
                                if (isDraft) return false;
                                return CKEDITOR.instances['atar_desc'].getData().trim() === '';
                            },
                            minlength: isDraft ? 0 : 5,
                            maxlength: 600,
                        },

                        "useeafterfix[]": {
                            required: !isDraft
                        }
                    },
                    messages: {
                        legal_comp_title: {
                            required: "{{ __('waste_management.select_title_msg') }}"
                        },
                        cont_company: {
                            required: "{{ __('waste_management.company_name_required') }}"
                        },
                        cont_location: {
                            required: "{{ __('waste_management.location_name_required') }}"
                        },
                        cont_unit: {
                            required: "{{ __('waste_management.unit_name_required') }}"
                        },
                        cont_dept: {
                            required: "{{ __('waste_management.department_name_required') }}"
                        },
                        main_category_id: {
                            required: "{{ __('waste_management.select_main_category_msg') }}"
                        },
                        sub_category_id: {
                            required: "{{ __('waste_management.select_sub_category_msg') }}"
                        },
                        was_type_id: {
                            required: "{{ __('waste_management.select_waste_type_msg') }}"
                        },
                        UOM: {
                            required: "{{ __('waste_management.select_uom_msg') }}"
                        },
                        atar_desc: {
                            required: "{{ __('waste_management.compliance_desc_required') }}",
                            minlength: "{{ __('waste_management.compliance_desc_min') }}",
                            maxlength: "{{ __('waste_management.compliance_desc_max') }}",
                        },
                        // obs_risk_id: { required: "Select Risk Rating" },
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
                            validateFieldGroup('.useeafterfix', '{{ __('waste_management.image_required_msg') }}');
                        }
                    },
                    submitHandler: function(form) {
                        if (!isDraft) { // Only validate images for submit
                            let fileValid = validateFieldGroup('.useeafterfix', '{{ __('waste_management.image_required_msg') }}');
                            if (!fileValid) return false;
                        }

                        for (instance in CKEDITOR.instances) {
                            CKEDITOR.instances[instance].updateElement();
                        }
                        form.submit();
                    },
                });
                CKEDITOR.instances['atar_desc'].on('change', function() {
                    $('#atar_desc').valid();
                });
            }
            initializeValidation(false);
            $("#drafted, .submit").on("click", function(e) {
                e.preventDefault();
                let actionType = $(this).attr("id") === "drafted" ? 0 : 1;
                $("#action_type").val(actionType);

                $('#observationadd').validate().destroy();
                initializeValidation(actionType === 0);

                let isValid = $("#observationadd").valid();
                if (actionType === 1) {
                    isValid = isValid && validateFieldGroup('.useeafterfix', '{{ __('waste_management.image_required_msg') }}');
                }

                if (isValid) {
                    $("#observationadd").submit();
                }
            });

            $(document).on('change', '.useeafterfix', function() {
                if ($("#action_type").val() == 1) {
                    validateFieldGroup('.useeafterfix', '{{ __('waste_management.image_required_msg') }}');
                }
            });

            $(document).on('click', '.addMorcerti', function(e) {
                e.preventDefault();
                let newFields = `
                    <div class="col-sm-4 mt-3">
                        <span class="float-right removeCertinew"><i class="fa fa-trash"></i></span>
                        <div class="form-group form-input">
                            <div class="fileinput fileinput-new" data-provides="fileinput">
                                <div class="fileinput-preview img-thumbnail" data-trigger="fileinput" style="width: 200px; height: 150px;">
                                    <img src="{{ asset('assets/images/photo.png') }}" />
                                </div>
                                <div style="margin-right: 5px;">
                                    <span class="btn-file" style="display: inline-block;">
                                        <span class="btn btn-sm btn-primary fileinput-new">{{ __('common.upload_attachment') }}</span>
                                        <span class="btn btn-sm btn-warning fileinput-exists">{{ __('waste_management.change') }}</span>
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
