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
                        <li class="breadcrumb-item active" aria-current="page">Observation Form Add</li>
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
                                        <h5 class="card-title">Observation Form Add</h5>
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
<script type="text/javascript">
    function dateData() {
        $(".datepicker").datepicker({
            autoclose: true,
            startDate: new Date(),
            format: 'dd-mm-yyyy'
        }).on('changeDate', function(selected) {
            var minDate = new Date(selected.date.valueOf());
        });
    }

    // Function to validate file inputs
    function validateFileInputs() {
        let isValid = true;
        $('input[name="useeafterfix[]"]').each(function() {
            let field = $(this);
            let fileInputGroup = field.closest('.fileinput');
            let errorSpan = field.closest('.form-input').find('.fileuploaderror');
            
            // Clear previous errors
            errorSpan.text('');
            field.removeClass('is-invalid');
            
            // Check if file is selected
            if (!field.val()) {
                errorSpan.text('Image upload is required').addClass('text-danger');
                field.addClass('is-invalid');
                isValid = false;
            }
        });
        return isValid;
    }

    // Initialize file input change handlers
    function initializeFileInputHandlers() {
        $(document).on('change', 'input[name="useeafterfix[]"]', function(event) {
            let file = event.target.files[0];
            let field = $(this);
            let fileInputGroup = field.closest('.fileinput');
            let errorSpan = field.closest('.form-input').find('.fileuploaderror');
            let previewImg = fileInputGroup.find('.fileinput-preview img');
            
            // Clear error when file is selected
            errorSpan.text('');
            field.removeClass('is-invalid');

            if (file) {
                // Check if it's an image file
                if (['image/png', 'image/jpeg', 'image/jpg', 'image/gif', 'image/bmp'].includes(file.type)) {
                    let reader = new FileReader();
                    reader.onload = function(e) {
                        previewImg.attr("src", e.target.result);
                    };
                    reader.readAsDataURL(file);
                } else if (file.type === 'application/pdf') {
                    // For PDF files, show PDF icon
                    previewImg.attr("src", "{{ asset('assets/images/pdf-icon.jpg') }}");
                } else {
                    // Invalid file type
                    $(this).val('');
                    previewImg.attr("src", "{{ asset('assets/images/photo.png') }}");
                    Swal.fire("Error", "Please upload PNG / JPG / JPEG image or PDF file", "error");
                }
            }
        });
    }

    $(document).on('click', '.addMorcerti', function(e) {
        e.preventDefault();
        let newFields = `
            <div class="col-sm-4 mt-3">
                <span class="float-right removeCertinew" style="cursor: pointer;">
                    <i class="fa fa-trash" style="color:red!important;"></i>
                </span>
                <div class="form-group form-input">
                    <div class="fileinput fileinput-new" data-provides="fileinput">
                        <div class="fileinput-preview img-thumbnail" data-trigger="fileinput" style="width: 200px; height: 150px;">
                            <img src="{{ asset('assets/images/photo.png') }}" />
                        </div>
                        <div style="margin-right: 5px;">
                            <span class="btn-file" style="display: inline-block;">
                                <span class="btn btn-sm btn-primary fileinput-new">Upload attachment</span>
                                <span class="btn btn-sm btn-warning fileinput-exists">Change</span>
                                <input type="file" name="useeafterfix[]" class="form-control" accept="image/*,application/pdf">
                            </span>
                        </div>
                        <small class="text-muted">
                            Allowed files: JPG, JPEG, PNG, PDF
                        </small>
                    </div>
                    <span class="error fileuploaderror text-danger" style="font-size: 12px;"></span>
                </div>
            </div>
        `;
        $('.competency-details .row').append(newFields);
        
        // Re-initialize any additional plugins if needed
        if ($.fn.select2) {
            $('.select2').select2();
        }
    });

    // Remove the dynamically added field
    $(document).on('click', '.removeCertinew', function() {
        $(this).closest('.col-sm-4').remove();
    });

    $(document).ready(function() {
        // Initialize file input handlers
        initializeFileInputHandlers();
        
        dateData();
        setTargetDate();

        function setTargetDate() {
            var riskRating = $('#obs_risk_id').val();
            console.log('Risk Rating:', riskRating);
            if (!riskRating) {
                $('#obs_assigner_target_date').val('');
                return;
            }
            var targetDate = new Date();
            if (riskRating == 1) {
                targetDate.setDate(targetDate.getDate() + 10);
            } else if (riskRating == 2) {
                targetDate.setDate(targetDate.getDate() + 5);
            } else if (riskRating == 3) {
                targetDate.setHours(targetDate.getHours() + 48);
            } else {
                $('#obs_assigner_target_date').val('');
                return;
            }
            var formattedDate = ('0' + targetDate.getDate()).slice(-2) + '-' +
                ('0' + (targetDate.getMonth() + 1)).slice(-2) + '-' +
                targetDate.getFullYear();

            $('#obs_assigner_target_date').val(formattedDate);
            $('#obs_assigner_target_date').datepicker('update', formattedDate);
            $('#obs_assigner_target_date_hidden').val(formattedDate)
        }
        
        $('#obs_risk_id').on('change', function() {
            setTargetDate();
        });

        $('#observationView').validate({
            ignore: [],
            rules: {
                obs_assigner_id: {
                    required: true
                },
                assigner_desc: {
                    required: true
                },
                obs_risk_id: {
                    required: true
                },
                obs_assigner_desc: {
                    required: true
                },
                assigner_description: {
                    required: true
                },
                obs_hsse_type_id: {
                    required: true
                },
                'useeafterfix[]': {
                    required: function() {
                        // Check if we're in a section that requires images
                        let requiresImage = $('.competency-details').is(':visible');
                        if (!requiresImage) return true;
                        
                        // Check if at least one file is uploaded
                        return $('input[name="useeafterfix[]"]').filter(function() {
                            return this.value !== "";
                        }).length > 0;
                    },
                    extension: "jpg|jpeg|png|gif|bmp|pdf",
                },
                obs_hsse_es_type_id: {
                    required: true
                },
            },
            messages: {
                obs_assigner_id: {
                    required: "{{ __('Select Assignee') }}"
                },
                assigner_desc: {
                    required: "{{ __('Remarks required') }}"
                },
                obs_risk_id: {
                    required: "{{ __('Select Risk Rating') }}"
                },
                obs_assigner_desc: {
                    required: "{{ __('Description required') }}"
                },
                assigner_description: {
                    required: "{{ __('Description required') }}"
                },
                obs_hsse_type_id: {
                    required: "{{ __('Reason required') }}"
                },
                'useeafterfix[]': {
                    required: "{{ __('Image upload is required') }}",
                    extension: "Please upload a valid file (jpg, jpeg, png, gif, bmp, pdf).",
                },
                obs_hsse_es_type_id: {
                    required: "{{ __('Reason required') }}"
                },
            },
            errorElement: 'span',
            errorPlacement: function(error, element) {
                error.addClass('invalid-feedback');
                if (element.attr('name') === 'useeafterfix[]') {
                    // For file inputs, place error in the fileuploaderror span
                    element.closest('.form-input').find('.fileuploaderror').html(error);
                } else {
                    element.closest('.form-input').append(error);
                }
            },
            highlight: function(element, errorClass, validClass) {
                if (element.name !== "useeafterfix[]") {
                    $(element).addClass('is-invalid');
                }
            },
            unhighlight: function(element, errorClass, validClass) {
                if (element.name !== "useeafterfix[]") {
                    $(element).removeClass('is-invalid');
                }
            },
            submitHandler: function(form) {
                // Validate file inputs manually
                if (!validateFileInputs()) {
                    Swal.fire("Error", "Please upload all required images", "error");
                    return false;
                }
                
                // Show SweetAlert before submission
                Swal.fire({
                    title: "Are you sure?",
                    text: "Do you want to submit this form?",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Yes, submit it!"
                }).then((result) => {
                    if (result.isConfirmed) {
                        for (let instance in CKEDITOR.instances) {
                            CKEDITOR.instances[instance].updateElement();
                        }
                        form.submit();
                    }
                });
            },
        });
    });
</script>
@endpush