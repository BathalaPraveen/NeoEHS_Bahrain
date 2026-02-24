@extends('admin.layouts.layout')
@section('title', 'Safety Briefing Material Add')
@section('pageurl', admin_url('learning-management/safety-briefing-material/add'))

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
                            <li class="breadcrumb-item" aria-current="page">Master</li>
                            <li class="breadcrumb-item" aria-current="page">Safety Briefing Material </li>
                            <li class="breadcrumb-item active" aria-current="page">Safety Briefing Material Add</li>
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
                                            <h5 class="card-title">Safety
                                                Briefing Material Add</h5>
                                        </div>
                                        <div class="ms-auto">

                                            <x-button-back
                                                href="{{ admin_url('learning-management/safety-briefing-material/list') }}"></x-button-back>

                                        </div>
                                    </div>
                                </div>
                                <hr />
                                <form id="safety_brief_material_add" novalidate method="POST"
                                    action="{{ admin_url('learning-management/safety-briefing-material/add/submit') }}"
                                    enctype="multipart/form-data" autocomplete="off">

                                    <div class="p-4 border rounded">
                                        <div class="row g-3">
                                            @csrf

                                            <div class="col-md-4 form-input">
                                                <label for="safety_brief_id" class="form-label require">Safety
                                                    Briefing Material ID</label>
                                                <input type="text" name="safety_brief_id" class="form-control"
                                                    id="safety_brief_id" value="{{ getsequence('safetymaterial') }}"
                                                    readonly required>
                                            </div>


                                            <div class="col-md-4 mb-3 form-input">
                                                <label for="safety_brief_business_unit_id" class="form-label ">Business
                                                    Unit</label>
                                                <select name="safety_brief_business_unit_id"
                                                    id="safety_brief_business_unit_id" class=" form-control select2"
                                                    style="width: 100%">
                                                    <option value="">Select Business Unit</option>
                                                    @foreach ($business_units as $business_unit)
                                                        <option value="{{ encryptId($business_unit->id) }}">
                                                            {{ $business_unit->businees_unit_name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="col-md-4 form-input d-none" id="lineContainer">
                                                <label for="safety_brief_line_id" class="form-label require">Line</label>
                                                <select name="safety_brief_line_id" class="form-control select2"
                                                    id="safety_brief_line_id" required>
                                                    <option value="" selected>Select Line</option>
                                                    @foreach ($lines as $line)
                                                        <option value="{{ encryptId($line->id) }}">{{ $line->line_name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="col-md-4 form-input d-none" id="typeContainer">
                                                <label for="type_id" class="form-label require">Type Name</label>
                                                <select name="type_id" id="type_id" class="form-control select2">
                                                    <option value="">Select Type Name</option>
                                                </select>
                                            </div>

                                            <div class="col-md-4 form-input d-none" id="subLocationContainer">
                                                <label class="form-label require">Sub Location Name</label>
                                                <select name="sub_location_name" id="sub_location_name"
                                                    class="form-control select2">
                                                    <option value="">Select Sub Location Name</option>
                                                </select>
                                            </div>

                                            <div class="col-md-4 mb-3 form-input">
                                                <label for="safety_brief_type_id" class="form-label ">Safety Briefing
                                                    Material Type</label>
                                                <select name="safety_brief_type_id" id="safety_brief_type_id"
                                                    class=" form-control select2" style="width: 100%">
                                                    <option value="">Select Type</option>
                                                    <option value="{{ encryptId(1) }}">Visitor</option>
                                                    <option value="{{ encryptId(2) }}">Contractor</option>
                                                </select>
                                            </div>

                                            <div class="col-md-4 mb-3 form-input" id="locationContainer">
                                                <label for="safety_brief_location_id" class="form-label ">Location</label>
                                                <select name="safety_brief_location_id" id="safety_brief_location_id"
                                                    class=" form-control select2" style="width: 100%">
                                                    <option value="">Select Location</option>
                                                    @foreach ($locations as $location)
                                                        <option value="{{ encryptId($location->id) }}">
                                                            {{ $location->location_name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="safety_briefing_name" class="form-label require">Safety Briefing
                                                    Material Name</label>
                                                <input type="text" name="safety_briefing_name" class="form-control"
                                                    id="safety_briefing_name" value="">
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="safety_briefing_quiz_question_name"
                                                    class="form-label require">Quiz Question Name</label>
                                                <input type="text" name="safety_briefing_quiz_question_name"
                                                    class="form-control" id="safety_briefing_quiz_question_name"
                                                    value="">
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="video" class="form-label">Upload Video (Max: 20MB, MP4
                                                    only)</label>
                                                <input type="file" name="video" class="form-control" id="video"
                                                    accept="video/mp4,video/quicktime">
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="upload_questions" class="form-label">Upload Question</label>
                                                <input type="file" name="upload_questions" class="form-control"
                                                    id="upload_questions" accept=".xlsx">
                                            </div>

                                            <div class="col-md-4 mb-3 form-input">
                                                <label for="safety_brief_passing_score" class="form-label ">Passing
                                                    Score</label>
                                                <select name="safety_brief_passing_score" id="safety_brief_passing_score"
                                                    class=" form-control select2" style="width: 100%">
                                                    <option value="">Select Type</option>
                                                    <option value="5">5</option>
                                                    <option value="6">6</option>
                                                    <option value="7">7</option>
                                                    <option value="8">8</option>
                                                    <option value="9">9</option>
                                                    <option value="10">10</option>
                                                </select>
                                            </div>


                                        </div>
                                    </div>
                                    <div class="row card-bottom d-flex">
                                        <div class="col-12 mt-2 mb-3 text-end">
                                            <hr>
                                            <x-button-reset class=""></x-button-reset>
                                            <x-button-submit></x-button-submit>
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
        $(document).ready(function() {
            $('#resetform').on('click', function(e) {
                e.preventDefault();
                location.reload();
            });


            $("#safety_brief_business_unit_id").on("change", function() {
                let selectedValue = $(this).val();
                if (selectedValue === "{{ encryptId(1) }}") {
                    $("#locationContainer").addClass("d-none");
                    $("#location_id").removeAttr("required")
                    $("#lineContainer, #typeContainer, #subLocationContainer")
                        .removeClass("d-none");
                } else {
                    $("#locationContainer").removeClass("d-none");
                    $("#lineContainer, #typeContainer, #subLocationContainer")
                        .addClass("d-none");
                }
            }).trigger("change");

        });

        $(document).on('change', '#safety_brief_line_id', function() {
            var lineId = $(this).val();
            if (lineId) {
                $.ajax({
                    url: '{{ admin_url('learning-management/safety-briefing-material/type-list') }}/' +
                        lineId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#type_id').empty().append(
                            '<option value="">Select Type Name</option>');
                        $.each(data, function(key, value) {
                            $('#type_id').append('<option value="' + value.id +
                                '">' + value
                                .name + '</option>');
                        });
                        $('#type_id').trigger('change.');
                    },
                });
            } else {
                $('#type_id').empty().append('<option value="">Select Type Name</option>');
                $('#type_id').trigger('change.');
            }
        });



        $(document).on('change', '#type_id', function() {
            var type_id = $(this).val();
            if (type_id) {
                $.ajax({
                    url: '{{ admin_url('learning-management/safety-briefing-material/sub-location') }}/' +
                        type_id,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#sub_location_name').empty().append(
                            '<option value="">Select Sub Location Name</option>');
                        $.each(data, function(key, value) {
                            $('#sub_location_name').append('<option value="' + value
                                .id + '">' +
                                value.sub_location_name + '</option>');
                        });
                    }
                });
            } else {
                $('#sub_location_name').empty().append(
                    '<option value="">Select Sub Location Name</option>');
            }
        });

        $.validator.addMethod("customRegex", function(value, element, regex) {
            return this.optional(element) || regex.test(value);
        }, "Only alphanumeric characters and - _ ‘ “ ( ) are allowed");


        $(function() {
            $('#safety_brief_material_add').validate({
                rules: {
                    safety_brief_business_unit_id: {
                        required: true
                    },
                    safety_brief_type_id: {
                        required: true
                    },
                    safety_brief_location_id: {
                        required: true
                    },
                    safety_briefing_quiz_question_name: {
                        required: true
                    },
                    upload_questions: {
                        required: true
                    },
                    video: {
                        required: true,
                        extension: "mp4",
                        filesize: 1536 * 1024 * 1024 // 1.5GB in bytes
                    },
                    safety_briefing_name: {
                        required: true,
                        minlength: 3,
                        maxlength: 100,
                        customRegex: /^[a-zA-Z0-9\-_'“”() ]+$/,
                        remote: {
                            url: '{{ admin_url('learning-management/safety-briefing-material/unique') }}',
                            type: 'POST',
                            headers: {
                                'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
                            },
                            data: {
                                category_name: function() {
                                    return $('#safety_briefing_name').val();
                                },
                            }
                        }
                    },
                    safety_brief_passing_score: {
                        required: true
                    }
                },
                messages: {
                    safety_brief_business_unit_id: {
                        required: "Business Unit is Required"
                    },
                    safety_brief_type_id: {
                        required: "Type Name is Required"
                    },
                    safety_brief_location_id: {
                        required: "Location Name is Required"
                    },
                    safety_briefing_quiz_question_name: {
                        required: "Quiz Question Name is Required"
                    },
                    safety_briefing_name: {
                        required: "Safety Briefing Name is Required",
                        minlength: "Safety Briefing Name must be at least 3 characters long",
                        maxlength: "Safety Briefing Name must not exceed 100 characters",
                        remote: "Safety Briefing Name already exists"
                    },
                    upload_questions: {
                        remote: "Question Upload is required"
                    },
                    video: {
                        required: "Safety Briefing Video is Required",
                        extension: "Only MP4 format is allowed.",
                        filesize: "File size must be less than 1.5GB."
                    },
                    safety_brief_passing_score: {
                        required: "Passing Score is Required"
                    }
                },
                errorElement: 'span',
                errorPlacement: function(error, element) {
                    error.addClass('invalid-feedback');
                    element.closest('.form-input').append(error);
                },
                highlight: function(element, errorClass, validClass) {
                    $(element).addClass('is-invalid');
                },
                unhighlight: function(element, errorClass, validClass) {
                    $(element).removeClass('is-invalid');
                },
                submitHandler: function(form) {
                    console.log('Form is valid, submitting...');
                    form.submit();
                },
                invalidHandler: function(event, validator) {
                    console.log("Validation failed", validator.errorList);
                }
            });

            $.validator.addMethod("filesize", function(value, element, param) {
                return this.optional(element) || (element.files[0] && element.files[0].size <= param);
            }, "File size must be less than 1.5GB.");
        });
    </script>
@endpush
