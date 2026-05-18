@extends('admin.layouts.layout')
@section('title', 'Observation Master Add')
@section('pageurl', admin_url('observation/list'))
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
                        <li class="breadcrumb-item" aria-current="page">Observation</li>
                        <li class="breadcrumb-item" aria-current="page">Observation Form</li>
                        <li class="breadcrumb-item active" aria-current="page">Add Observation</li>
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
                                        <h5 class="card-title">Add Observation </h5>
                                    </div>
                                    <div class="ms-auto">
                                        <x-button-back href="{{ admin_url('observation/list') }}"></x-button-back>
                                    </div>
                                </div>
                            </div>
                            <hr />
                            <form id="observationadd" novalidate method="POST" action="{{ admin_url('observation/add/submit') }}" autocomplete="off" enctype="multipart/form-data" novalidate>

                                <div class="p-4 border rounded">
                                    @csrf
                                    <div class="row g-3">


                                        <div class="container-bg">
                                            <h5>HSE Observer Details</h5>
                                        </div>


                                        <div class="col-md-4 form-input">
                                            <label class="form-label">HSE Observer</label>
                                            <input type="text" readonly name="obs_reporter" id='obs_reporter'
                                                class="form-control" value="{{ $username }}">
                                        </div>


                                        <div class="col-md-4 form-input" style="display:none;">
                                            <label class="form-label">Reporter ID </label>
                                            <input type="text" readonly name="obs_reporter_id" id='obs_reporter_id'
                                                class="form-control" value="{{ $user_id }}">
                                        </div>


                                        <div class="col-md-4 form-input" style="display:none;">
                                            <label class="form-label">Role ID </label>
                                            <input type="text" readonly name="obs_reporter_role_id"
                                                id='obs_reporter_id' class="form-control" value="{{ $user->role }}">
                                        </div>


                                        <div class="col-md-4 form-input">
                                            <label class="form-label">{{ __('common.des_name') }}</label>
                                            <input type="text" readonly name="DES_NAME" id='DES_NAME'
                                                class="form-control" value="{{ $Designation }}">
                                        </div>
                                        <div class="col-md-4 form-input" style="display:none;">
                                            <label class="form-label">Position ID </label>
                                            <input type="text" readonly name="user_desgination_id"
                                                id='user_desgination_id' class="form-control"
                                                value="{{ $user->designation_id }}">
                                        </div>


                                        <div class="col-md-4 form-input">
                                            <label class="form-label">Reported Date and Time</label>
                                            <input type="text" readonly name="obs_report_datetime" id='obs_reporter'
                                                class="form-control"
                                                value="{{ Displaydatetimeformat($currentDateTime) }}">
                                        </div>

                                    </div>

                                    <div class="row g-3" style="padding-top: 50px;">
                                        <div class="container-bg">
                                            <h5>Operating Management Details</h5>
                                        </div>

                                        <div class="col-md-4 form-input">
                                            <label class="form-label require">{{ __('common.company_name') }}</label>
                                            <select name="cont_company" id="cont_company" class=" form-control select2"
                                                style="width: 100%">
                                                <option value="">{{ __('common.select_comp') }}
                                                </option>
                                                @foreach ($companyList as $company)
                                                <option value="{{ encryptId($company->id) }}">
                                                    {{ $company->company_name }}
                                                </option>
                                                @endforeach
                                            </select>
                                            <span class="text-danger cont_company_error"
                                                style="font-size: 12px;"></span>
                                        </div>


                                        <div class="col-md-4 form-input">
                                            <label class="form-label require">{{ __('common.loc_name') }}</label>
                                            <select name="cont_location" id="cont_location"
                                                class=" form-control select2" style="width: 100%">
                                                <option value="">{{ __('common.select_loc') }}
                                                </option>
                                            </select>
                                            <span class="text-danger cont_location_error"
                                                style="font-size: 12px;"></span>
                                        </div>


                                        <div class="col-md-4 form-input">
                                            <label class="form-label require">{{ __('common.unit_name') }}</label>
                                            <select name="cont_unit" id="cont_unit" class=" form-control select2"
                                                style="width: 100%">
                                                <option value="">{{ __('common.select_unit') }}
                                                </option>
                                            </select>
                                            <span class="text-danger cont_unit_error" style="font-size: 12px;"></span>
                                        </div>


                                        <div class="col-md-4 form-input">
                                            <label class="form-label require">{{ __('common.dept_name') }}</label>
                                            <select name="cont_dept" id="cont_dept" class=" form-control select2"
                                                style="width: 100%">
                                                <option value="">{{ __('common.select_dept') }}
                                                </option>
                                            </select>
                                            <span class="text-danger cont_dept_error" style="font-size: 12px;"></span>
                                        </div>


                                        <div class="col-md-4 form-input">
                                            <label class="form-label require">Project </label>
                                            <select name="obs_project_id" id="obs_project_id"
                                                class=" form-control select2" style="width: 100%">
                                                <option value="">Select Project </option>
                                                @foreach ($ProjectList as $project)
                                                <option value="{{ encryptId($project->id) }}">
                                                    {{ $project->project_name }}
                                                </option>
                                                @endforeach
                                            </select>
                                        </div>


                                    </div>

                                    <div class="row g-3" style="padding-top: 50px;">
                                        <div class="container-bg">
                                            <h5>Observation Details</h5>
                                        </div>


                                        <div class="col-md-4 form-input">
                                            <label class="form-label require">HSE Category</label>
                                            <select name="obs_cat_id" id="obs_cat_id" class=" form-control select2"
                                                style="width: 100%">
                                                <option value="">Select HSE Category</option>
                                                @foreach ($observation_category as $category)
                                                <option value="{{ encryptId($category->hse_id) }}">
                                                    {{ $category->hse_cat }}
                                                </option>
                                                @endforeach
                                            </select>
                                            <span class="text-danger cont_company_error"
                                                style="font-size: 12px;"></span>
                                        </div>


                                        <div class="col-md-4 form-input">
                                            <label class="form-label require">Date of Observation</label>
                                            <input type="text" name="obs_date" id="obs_date"
                                                class="form-control">
                                            <span class="text-danger other_cert_start_date_error"
                                                style="font-size: 12px;"></span>
                                        </div>


                                        <div class="col-md-4 form-input">
                                            <label class="form-label require">Observation Type</label>
                                            <select name="obs_type_id" id="obs_type_id" class="form-control select2"
                                                style="width: 100%">
                                                <option value="">Select Observation Type</option>
                                                @foreach ($observation_activities as $activities)
                                                <option value="{{ $activities->hse_id }}">
                                                    {{ $activities->hse_type }}
                                                </option>
                                                @endforeach
                                            </select>
                                            <span class="text-danger cont_company_error"
                                                style="font-size: 12px;"></span>
                                        </div>


                                        <div class="col-md-4 form-input risk_rating" style="display: none;">
                                            <label class="form-label require">Risk Rating</label>
                                            <select name="obs_risk_id" id="obs_risk_id" class="form-control select2"
                                                style="width: 100%">
                                                <option value="">Select Risk</option>
                                                @foreach ($risk_rating as $key => $value)
                                                <option value="{{ encryptId($key) }}">
                                                    {{ $value }}
                                                </option>
                                                @endforeach
                                            </select>
                                            <span class="text-danger cont_company_error"
                                                style="font-size: 12px;"></span>
                                        </div>


                                        <div class="col-md-12 form-input">
                                            <label class="form-label require">Observation
                                                Description</label>
                                            <textarea name="obs_desc" id="obs_desc" ckedit="ckeditor"></textarea>
                                        </div>


                                    </div>

                                    <div class="row g-3 job-owner" style="padding-top: 50px;">
                                        <div class="container-bg">
                                            <h5>PHOTO DETAILS</h5>
                                        </div>
                                        <label for="" class="fw-bold p-2"
                                            style="color:white; font-size:18px;"
                                            id="card-header-box">
                                            PHOTO DETAILS
                                            <span class="btn btn-xs btn-success float-end addMorcerti" id="">
                                                <i class="fa fa-plus-square"> Add More</i>
                                            </span>
                                        </label>
                                        <div class="competency-details">
                                            <div class="row">
                                                <div class="col-md-4 mt-2">
                                                    <label class="mb-2 require">Image Upload</label>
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
                                                                <span class="btn-file" style="display: inline-block;">
                                                                    <span
                                                                        class="btn btn-sm btn-primary fileinput-new">Upload
                                                                        attachment</span>
                                                                    <span
                                                                        class="btn btn-sm btn-warning fileinput-exists">Change</span>
                                                                    <input type="file" name="useeafterfix[]"
                                                                        class="form-control useeafterfix"
                                                                        accept="image/*"><br>
                                                                    <span class="text-danger useeafterfix_error"
                                                                        style="font-size: 12px;"></span>
                                                            </div>
                                                            <small class="text-muted">
                                                                Allowed files: JPG, JPEG, PNG
                                                            </small>
                                                        </div>
                                                        <span class="error fileuploaderror"></span>
                                                    </div><br>
                                                </div>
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
                                <button type="button" id="drafted" attr_drft="0" class="btn btn-info">{{__('common.draft')}}</button>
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
        var obsType = $('#obs_type_id').val();

        if (obsType) {
            $('.risk_rating').show();
        } else {
            $('.risk_rating').hide();
            $('#obs_risk_id').val('').trigger('change');
        }
    }

    $(document).ready(function() {
        toggleFields();
        $('#obs_type_id').on('change', function() {
            toggleFields();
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

    $(document).ready(function() {
        $("#obs_date").val('');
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
        $("#obs_date").on('focus', function() {
            $(this).val('');
        });
    });

    $.validator.setDefaults({
        ignore: []
    });

    $(document).ready(function() {
        // Function to validate all file inputs
        function validateAllFileInputs(errorMessage) {
            let isValid = true;
            $('.useeafterfix').each(function() {
                let field = $(this);
                let errorSpan = field.closest('.form-group').find('.useeafterfix_error');

                // Clear previous errors
                errorSpan.text('');
                field.removeClass('invalid-input is-invalid');

                // Check if file is selected
                if (!field.val()) {
                    errorSpan.text(errorMessage);
                    field.addClass('invalid-input is-invalid');
                    isValid = false;
                }
            });
            return isValid;
        }

        // Function to initialize file input change handlers
        function initializeFileInputHandlers() {
            $(".useeafterfix").off('change').on('change', function(event) {
                let file = event.target.files[0];
                let field = $(this);
                let errorSpan = field.closest('.form-group').find('.useeafterfix_error');

                // Clear error when file is selected
                errorSpan.text('');
                field.removeClass('invalid-input is-invalid');

                if (file) {
                    if (!['image/png', 'image/jpeg', 'image/jpg'].includes(file.type)) {
                        field.val('');
                        Swal.fire("Error", "Please upload PNG / JPG / JPEG image", "error");
                    } else {
                        // Update preview image
                        let reader = new FileReader();
                        reader.onload = function(e) {
                            field.closest('.fileinput').find('.fileinput-preview img').attr("src", e.target.result);
                        };
                        reader.readAsDataURL(file);
                    }
                }
            });
        }

        // Initialize file input handlers on page load
        initializeFileInputHandlers();

        function initializeValidation(isDraft) {
            if ($('#observationadd').data('validator')) {
                $('#observationadd').validate().destroy();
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
                obs_project_id: {
                    required: "Select Project"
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
                            return $('#obs_type_id').val() != 3;
                        },
                    },
                });

                Object.assign(messages, {
                    obs_cat_id: {
                        required: "Select HSE Category"
                    },
                    obs_date: {
                        required: "Date of Observation is Required"
                    },
                    obs_type_id: {
                        required: "Select Observation Type"
                    },
                    obs_desc: {
                        required: "Observation Description is Required",
                        minlength: "Minimum 5 characters required",
                        maxlength: "Maximum 600 characters allowed",
                    },
                    obs_risk_id: {
                        required: "Select Risk Rating"
                    },
                });
            }

            $('#observationadd').validate({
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
                        validateAllFileInputs('Image is required');
                    }
                },
                submitHandler: function(form) {

                    let actionType = $("#action_type").val();

                    if (actionType == 0) {
                        form.submit();
                        return;
                    }

                    Swal.fire({
                        title: "Are you sure?",
                        text: "Do you want to submit this form?",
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

            if (!isDraft) {
                CKEDITOR.instances['obs_desc'].on('change', function() {
                    $('#obs_desc').valid();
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
            if ($("#observationadd").valid()) {
                $("#action_type").val(0);

                Swal.fire({
                    title: "Save as Draft?",
                    text: "Do you want to save this form as draft?",
                    icon: "question",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Yes",
                    cancelButtonText: "No"
                }).then((result) => {
                    if (result.isConfirmed) {
                        $("#observationadd").submit();
                    }
                });
            }
        });

        // Handle submit button click
        $(".submit-buttons").on("click", function(e) {
            e.preventDefault();
            initializeValidation(false);

            if ($("#observationadd").valid() && validateAllFileInputs('Image is required')) {
                $("#action_type").val(1);
                $("#observationadd").submit(); // Submit will be handled by submitHandler
            }
        });

        // Handle dynamic file input addition
        $(document).on('click', '.addMorcerti', function(e) {
            e.preventDefault();

            let newFields = `
                <div class="col-sm-4 mt-3">
                    <span class="float-right removeCertinew"><i class="fa fa-trash text-danger" style="color:red!important;cursor:pointer;"></i></span>
                    <div class="form-group form-input">
                        <div class="fileinput fileinput-new" data-provides="fileinput">
                            <div class="fileinput-preview img-thumbnail" data-trigger="fileinput" style="width: 200px; height: 150px;">
                                <img src="{{ asset('assets/images/photo.png') }}" />
                            </div>
                            <div style="margin-right: 5px;">
                                <span class="btn-file" style="display: inline-block;">
                                    <span class="btn btn-sm btn-primary fileinput-new">Upload attachment</span>
                                    <span class="btn btn-sm btn-warning fileinput-exists">Change</span>
                                    <input type="file" name="useeafterfix[]" class="form-control useeafterfix" accept="image/*"><br>
                                    <span class="text-danger useeafterfix_error" style="font-size: 12px;"></span>
                                </span>
                            </div>
                        </div>
                        <span class="error fileuploaderror"></span>
                    </div>
                </div>
            `;

            $('.competency-details .row').append(newFields);

            // Re-initialize file input handlers for new elements
            initializeFileInputHandlers();

            // Trigger select2 for any new selects (if needed)
            if ($.fn.select2) {
                $('.select2').select2();
            }
        });

        // Handle removal of dynamic file inputs
        $(document).on('click', '.removeCertinew', function() {
            $(this).closest('.col-sm-4').remove();
        });
    });
</script>
@endpush