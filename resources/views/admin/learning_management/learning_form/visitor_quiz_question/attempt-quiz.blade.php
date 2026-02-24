@extends('admin.layouts.layout')
@section('title', 'Quiz')
@section('pageurl', admin_url('learning-management/learning-form/quiz/attempt-quiz'))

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
                            <li class="breadcrumb-item" aria-current="page">Learning Management</li>
                            <li class="breadcrumb-item" aria-current="page">Learning Form </li>
                            <li class="breadcrumb-item active" aria-current="page">Visitor Quiz Questions
                            </li>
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
                                            <h5 class="card-title">Quiz</h5>
                                        </div>
                                        <div class="ms-auto">

                                            <x-button-back
                                                href="{{ admin_url('learning-management/learning-form/quiz/list') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <hr />
                                <form id="quiz_emp_details" novalidate method="POST"
                                    action="{{ admin_url('learning-management/learning-form/visitors-quiz/attempt-quiz/submit') }}"
                                    enctype="multipart/form-data" autocomplete="off">

                                    <div class="p-4 border rounded">
                                        <div class="row g-3">
                                            @csrf

                                            <input type="hidden" name="id" value="{{ encryptId($id) }}">

                                            <div class="col-12"
                                                style="background-color:rgb(82, 101, 211); padding: 12px; color:white; margin:5px;">
                                                <h5 class="mb-0">Questions </h5>
                                            </div>

                                            <div class="col-md-12">
                                                @if (count($questions) > 0)
                                                    @foreach ($questions as $index => $question)
                                                        <div class="shadow p-3 mb-5 bg-white rounded">
                                                            <div class="card-body bg-info-subtle">
                                                                <p class="fw-bold mb-1">
                                                                    {{ $index + 1 }}.
                                                                    {{ $question->quiz_question_name_malay }}
                                                                </p>
                                                                <p><em>{{ $question->quiz_question_name_eng }}</em></p>

                                                                @php
                                                                    $options = [
                                                                        'a' => [
                                                                            'eng' => $question->options_eng_1,
                                                                            'malay' => $question->options_malay_1,
                                                                        ],
                                                                        'b' => [
                                                                            'eng' => $question->options_eng_2,
                                                                            'malay' => $question->options_malay_2,
                                                                        ],
                                                                        'c' => [
                                                                            'eng' => $question->options_eng_3,
                                                                            'malay' => $question->options_malay_3,
                                                                        ],
                                                                        'd' => [
                                                                            'eng' => $question->options_eng_4,
                                                                            'malay' => $question->options_malay_4,
                                                                        ],
                                                                    ];
                                                                @endphp

                                                                @foreach ($options as $key => $option)
                                                                    @if (!empty($option['eng']) || !empty($option['malay']))
                                                                        <div class="form-check mb-2">
                                                                            <input class="form-check-input" type="radio"
                                                                                name="answer[{{ $question->id }}]"
                                                                                value="{{ strtoupper($key) }}"
                                                                                id="q{{ $question->id }}_{{ $key }}">
                                                                            <label class="form-check-label"
                                                                                for="q{{ $question->id }}_{{ $key }}">
                                                                                {{ $key }})
                                                                                {{ $option['eng'] }}<br>
                                                                                <em>{{ $key }})
                                                                                    {{ $option['malay'] }}</em>
                                                                            </label>
                                                                        </div>
                                                                    @endif
                                                                @endforeach
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                @else
                                                    <div class="alert alert-warning">No questions found.</div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row card-bottom d-flex">
                                        <div class="col-12 mt-2 mb-3 text-end">
                                            <hr>
                                            <x-button-submit>Next</x-button-submit>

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


            $.validator.addMethod("customAlphaNum", function(value, element) {
                return this.optional(element) || /^[a-zA-Z0-9\-_'"() ]{3,100}$/.test(value);
            }, "Must be alphanumeric and accept ( -, _, ‘, “, () ). Min 3, Max 100 characters.");

            $.validator.addMethod("validateFileSize", function(value, element, param) {
                return element.files[0] ? element.files[0].size <= param : true;
            }, "File size must be less than 5MB.");

            $('#quiz_emp_details').validate({
                rules: {
                    emp_name: {
                        required: true,
                        minlength: 3,
                        maxlength: 100,
                        customAlphaNum: true
                    },
                    id_type: {
                        required: true
                    },
                    ic_number: {
                        required: function() {
                            return $("input[name='id_type']:checked").val() === "{{ encryptId(1) }}";
                        },
                        pattern: /^[0-9]{6}-[0-9]{2}-[0-9]{4}$/
                    },
                    passport_number: {
                        required: function() {
                            return $("input[name='id_type']:checked").val() === "{{ encryptId(2) }}";
                        },
                        pattern: /^[A-Za-z0-9]{6,20}$/
                    }
                },
                messages: {
                    emp_name: {
                        required: "Employee Name is required.",
                        minlength: "Employee Name must be at least 3 characters.",
                        maxlength: "Employee Name cannot exceed 100 characters."
                    },
                    id_type: {
                        required: "Please select ID type"
                    },
                    ic_number: {
                        required: "Please enter IC number",
                        pattern: "Enter valid Malaysian IC (e.g., 900101-01-1234)"
                    },
                    passport_number: {
                        required: "Please enter Passport number",
                        pattern: "Enter valid passport number (6-20 alphanumeric characters)"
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
                submitHandler: function(form) {
                    console.log('Form is valid, submitting...');
                    form.submit();
                },
                invalidHandler: function(event, validator) {
                    console.log("Validation failed", validator.errorList);
                }
            });
        });


        $(document).ready(function() {
            $("#bu_id").on("change", function() {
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

        $(document).ready(function() {
            var video = $('#videoPreview')[0];
            var lastTime = 0;

            $(video).on('timeupdate', function() {
                if (video.currentTime > lastTime + 0.5) {
                    video.currentTime = lastTime;
                } else {
                    lastTime = video.currentTime;
                }
            });

            $(video).on('play', function() {
                lastTime = video.currentTime;
            });
        });
    </script>
@endpush
