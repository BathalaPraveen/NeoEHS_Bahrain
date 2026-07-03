@extends('admin.layouts.layout')
@section('title', __('training.question_edit'))
@section('pageurl', admin_url('trng/question/list'))
@section('content')

<style>
    .input-group {
        display: flex;
        flex-wrap: nowrap;
        align-items: stretch;
        width: 100%;
    }

    .input-group .input-group-text {
        display: flex;
        align-items: center;
        padding: 0.375rem 0.75rem;
        font-size: 1rem;
        line-height: 1.5;
        white-space: nowrap;
    }

    .input-group .form-check-input {
        margin-top: 0 !important;
        margin-right: 0 !important;
    }
</style>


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

                        <li class="breadcrumb-item" aria-current="page">{{ __('training.training_management') }}</li>
                        <li class="breadcrumb-item" aria-current="page">{{ __('common.master') }}</li>
                        <li class="breadcrumb-item active" aria-current="page">{{ __('training.question_edit') }}</li>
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
                                        <h5 class="card-title">{{ __('training.question_edit') }}</h5>
                                    </div>
                                    <div class="ms-auto">
                                        <x-button-back href="{{ admin_url('trng/question/list') }}"></x-button-back>

                                    </div>
                                </div>
                            </div>
                            <hr />
                            <form id="questionadd" novalidate method="POST"
                                action="{{ admin_url('trng/question/edit/submit') }}" autocomplete="off">
                                <input type="hidden" name="id" id="id" value="{{$AsssessmentData->id}}">

                                <div class="p-4 border rounded">
                                    <div class="row g-3">

                                        @csrf

                                        <div class="row mt-3 ms-3">

                                            {{-- TYPE --}}
                                            <div class="col-md-4 mb-3">
                                                <div class="form-group form-input">
                                                    <label class="form-label require">{{ __('training.type') }}</label>
                                                    <select name="type" class="form-control select2">
                                                        <option value="">{{ __('training.select_type') }}</option>
                                                        <option value="1" @selected($AsssessmentData->type == 1)>{{ __('training.visitor') }}</option>
                                                        <option value="2" @selected($AsssessmentData->type == 2)>{{ __('common.employee') }}</option>
                                                    </select>

                                                    <span class="invalid-feedback" id="type_error"></span>
                                                </div>
                                            </div>

                                            {{-- QUESTIONS --}}
                                            <div class="col-md-12 mt-3">
                                                <h5>{{ __('training.questions_section') }}</h5>
                                            </div>

                                            <table class="table table-bordered">

                                                {{-- QUESTION --}}
                                                <tr>
                                                    <td colspan="4">
                                                        <div class="mb-3">

                                                            {{-- Heading row --}}
                                                            <div class="d-flex align-items-center justify-content-between mb-1">
                                                                <label class="form-label require mb-0">{{ __('training.exam_question') }}</label>

                                                                <a href="javascript:void(0)"
                                                                    class="badge bg-primary add-image"
                                                                    data-option="0"
                                                                    data-bs-toggle="modal"
                                                                    data-bs-target="#optimgajax">
                                                                    <i class="fa fa-plus-circle"></i> {{ __('training.add_image') }}
                                                                </a>
                                                            </div>

                                                            {{-- Question input --}}
                                                            <input type="text"
                                                                name="question"
                                                                class="form-control"
                                                                value="{{ $AsssessmentData->question }}">

                                                            <input type="hidden"
                                                                name="question_image"
                                                                id="question_image"
                                                                value="{{ $AsssessmentData->question_path }}">

                                                            <div id="question_image_preview" class="mt-2">
                                                                @if($AsssessmentData->question_path)
                                                                <div class="position-relative d-inline-block">
                                                                    <img src="{{ asset($AsssessmentData->question_path) }}"
                                                                        class="img-thumbnail" width="120">
                                                                     <span class="badge bg-danger del_img" style="display:none;" data-option="1" data-path="{{ $AsssessmentData->question_path }}">×</span>

                                                                </div>
                                                                @endif
                                                            </div>


                                                        </div>
                                                    </td>
                                                </tr>


                                                {{-- OPTION A --}}
                                                {{-- OPTION A --}}
                                                <tr>
                                                    <td>
                                                        <div class="mb-3">
                                                            {{-- Heading row --}}
                                                            <div class="d-flex align-items-center justify-content-between mb-1">
                                                                <label class="form-label require mb-0">{{ __('training.option_a') }}</label>
                                                                <a href="javascript:void(0)"
                                                                    class="badge bg-primary add-image"
                                                                    data-option="1"
                                                                    data-bs-toggle="modal"
                                                                    data-bs-target="#optimgajax">
                                                                    <i class="fa fa-plus-circle"></i> Add Image
                                                                </a>
                                                            </div>

                                                            {{-- PROPER INPUT GROUP STRUCTURE --}}
                                                            <div class="input-group">
                                                                <div class="input-group-text">
                                                                    <input type="radio"
                                                                        name="correct_answer"
                                                                        value="1"
                                                                        class="form-check-input"
                                                                        @checked($AsssessmentData->correct_ans == 1)>
                                                                </div>

                                                                <input type="text"
                                                                    name="options[1]"
                                                                    class="form-control"
                                                                    value="{{ $AsssessmentData->option_a }}">
                                                            </div>

                                                            <input type="hidden"
                                                                name="option_image[1]"
                                                                id="option_image_hidden_1"
                                                                value="{{ $AsssessmentData->option_a_path }}">

                                                            <div id="option_image_1" class="mt-2">
                                                                @if($AsssessmentData->option_a_path)
                                                                <div class="position-relative d-inline-block">
                                                                    <img src="{{ asset($AsssessmentData->option_a_path) }}"
                                                                        class="img-thumbnail" width="120">
                                                                    <span class="badge bg-danger del_img" style="display:none;" data-option="1" data-path="{{ $AsssessmentData->option_a_path }}">×</span>

                                                                </div>
                                                                @endif
                                                            </div>
                                                            <span class="invalid-feedback d-block" id="option_1_error"></span>
                                                        </div>
                                                    </td>
                                                </tr>



                                                {{-- OPTION B --}}
                                                <tr>
                                                    <td>
                                                        <div class="d-flex align-items-center justify-content-between mb-1">
                                                            <label class="form-label require mb-0">{{ __('training.option_b') }}</label>

                                                            <a href="javascript:void(0)"
                                                                class="badge bg-primary add-image"
                                                                data-option="2"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#optimgajax">
                                                                <i class="fa fa-plus-circle"></i> Add Image
                                                            </a>
                                                        </div>

                                                        <div class="input-group">
                                                            <div class="input-group-text">
                                                                <input type="radio"
                                                                    name="correct_answer"
                                                                    value="2"
                                                                    class="form-check-input"
                                                                    @checked($AsssessmentData->correct_ans == 2)>
                                                            </div>

                                                            <input type="text"
                                                                name="options[2]"
                                                                class="form-control"
                                                                value="{{ $AsssessmentData->option_b }}">
                                                        </div>

                                                        <input type="hidden"
                                                            name="option_image[2]"
                                                            id="option_image_hidden_2"
                                                            value="{{ $AsssessmentData->option_b_path }}">

                                                        <div id="option_image_2" class="mt-2">
                                                            @if($AsssessmentData->option_b_path)
                                                            <div class="position-relative d-inline-block">
                                                                <img src="{{ asset($AsssessmentData->option_b_path) }}"
                                                                    class="img-thumbnail" width="120">
                                                                   <span class="badge bg-danger del_img" style="display:none;" data-option="1" data-path="{{ $AsssessmentData->option_b_path }}">×</span>

                                                            </div>
                                                            @endif
                                                        </div>


                                                        <span class="invalid-feedback d-block" id="option_2_error"></span>
                                                    </td>
                                                </tr>



                                                {{-- OPTION C --}}
                                                <tr>
                                                    <td>
                                                        <div class="d-flex align-items-center justify-content-between mb-1">
                                                            <label class="form-label require mb-0">{{ __('training.option_c') }}</label>

                                                            <a href="javascript:void(0)"
                                                                class="badge bg-primary add-image"
                                                                data-option="3"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#optimgajax">
                                                                <i class="fa fa-plus-circle"></i> Add Image
                                                            </a>
                                                        </div>

                                                        <div class="input-group">
                                                            <div class="input-group-text">
                                                                <input type="radio"
                                                                    name="correct_answer"
                                                                    value="3"
                                                                    class="form-check-input"
                                                                    @checked($AsssessmentData->correct_ans == 3)>
                                                            </div>

                                                            <input type="text"
                                                                name="options[3]"
                                                                class="form-control"
                                                                value="{{ $AsssessmentData->option_c }}">
                                                        </div>

                                                        <input type="hidden"
                                                            name="option_image[3]"
                                                            id="option_image_hidden_3"
                                                            value="{{ $AsssessmentData->option_c_path }}">

                                                        <div id="option_image_3" class="mt-2">
                                                            @if($AsssessmentData->option_c_path)
                                                            <div class="position-relative d-inline-block">
                                                                <img src="{{ asset($AsssessmentData->option_c_path) }}"
                                                                    class="img-thumbnail" width="120">
                                                                   <span class="badge bg-danger del_img" style="display:none;" data-option="1" data-path="{{ $AsssessmentData->option_c_path }}">×</span>

                                                            </div>
                                                            @endif
                                                        </div>


                                                        <span class="invalid-feedback d-block" id="option_3_error"></span>
                                                    </td>
                                                </tr>

                                                {{-- OPTION D --}}
                                                <tr>
                                                    <td>
                                                        <div class="d-flex align-items-center justify-content-between mb-1">
                                                            <label class="form-label require mb-0">{{ __('training.option_d') }}</label>

                                                            <a href="javascript:void(0)"
                                                                class="badge bg-primary add-image"
                                                                data-option="4"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#optimgajax">
                                                                <i class="fa fa-plus-circle"></i> Add Image
                                                            </a>
                                                        </div>

                                                        <div class="input-group">
                                                            <div class="input-group-text">
                                                                <input type="radio"
                                                                    name="correct_answer"
                                                                    value="4"
                                                                    class="form-check-input"
                                                                    @checked($AsssessmentData->correct_ans == 4)>
                                                            </div>

                                                            <input type="text"
                                                                name="options[4]"
                                                                class="form-control"
                                                                value="{{ $AsssessmentData->option_d }}">
                                                        </div>

                                                        <input type="hidden"
                                                            name="option_image[4]"
                                                            id="option_image_hidden_4"
                                                            value="{{ $AsssessmentData->option_d_path }}">

                                                        <div id="option_image_4" class="mt-2">
                                                            @if($AsssessmentData->option_d_path)
                                                            <div class="position-relative d-inline-block">
                                                                <img src="{{ asset($AsssessmentData->option_d_path) }}"
                                                                    class="img-thumbnail" width="120">
                                                                    <span class="badge bg-danger del_img" style="display:none;" data-option="1" data-path="{{ $AsssessmentData->option_d_path }}">×</span>

                                                            </div>
                                                            @endif
                                                        </div>

                                                        <span class="invalid-feedback d-block" id="option_4_error"></span>
                                                    </td>
                                                </tr>


                                            </table>
                                        </div>

                                    </div>
                                    <div class="row card-bottom d-flex">
                                        <div class="col-12 mb-3 text-end">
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
    </div>
    <!--end row-->
</div>
</div>


<!-- model -->
<!-- ADD IMAGE MODAL -->
<div class="modal fade" id="optimgajax" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content">

            {{-- MODAL HEADER --}}
            <div class="modal-header bg-primary">
                <h5 class="modal-title text-white">{{ __('training.add_image') }}</h5>
                <button type="button"
                    class="btn-close btn-close-white"
                    data-bs-dismiss="modal"></button>
            </div>

            {{-- MODAL BODY --}}
            <div class="modal-body">

                <form id="imageUploadForm" enctype="multipart/form-data">
                    @csrf

                    <div class="row justify-content-center">

                        <div class="col-md-12 text-center">

                            <label class="mb-2 require">{{ __('training.image_upload') }}</label>

                            <div class="form-group form-input">
                                <div class="fileinput fileinput-new"
                                    data-provides="fileinput">

                                    <div class="fileinput-preview img-thumbnail mx-auto"
                                        data-trigger="fileinput"
                                        style="width:200px;height:150px;">
                                        <img src="{{ asset('assets/images/photo.png') }}" />
                                    </div>

                                    <div class="mt-3">
                                        <span class="btn-file">
                                            <span class="btn btn-sm btn-primary fileinput-new">
                                                {{ __('training.upload_image_btn') }}
                                            </span>
                                            <span class="btn btn-sm btn-warning fileinput-exists">
                                                {{ __('training.change') }}
                                            </span>

                                            <input type="file"
                                                name="image"
                                                id="opt_img"
                                                class="form-control"
                                                accept="image/png,image/jpeg,image/jpg">
                                        </span>
                                    </div>

                                    <span class="text-danger image_error"
                                        style="font-size:12px;"></span>

                                </div>
                            </div>

                        </div>
                    </div>

                    {{-- HIDDEN (question / option id) --}}
                    <input type="hidden" name="option_id" id="option_id">

                    {{-- ACTION --}}
                    <div class="text-center mt-4">
                        <button type="button"
                            id="upload_img"
                            class="btn btn-primary">
                            <i class="fa fa-upload"></i> {{ __('common.upload') }}
                        </button>
                    </div>

                </form>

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

        $("input[type='file']").on('change', function(event) {
            var file = event.target.files[0];
            if (file) {
                if (file.type === 'image/png' || file.type === 'image/jpeg' || file.type === 'image/jpg') {
                    var reader = new FileReader();
                    reader.onload = function(e) {
                        $(".fileinput-preview img").attr("src", e.target.result).show();
                        $(".fileinput-preview").show();
                    };
                    reader.readAsDataURL(file);
                } else {
                    $(this).val('');
                    Swal.fire({
                        title: "{{ __('common.error') }}",
                        text: "{{ __('training.val_image_valid_file') }}",
                        icon: "error",

                    });
                }
            }
        });
    });
    $(function() {
        $.validator.addMethod(
            "pattern",
            function(value, element, regex) {
                if (this.optional(element)) {
                    return true;
                }
                return regex.test(value);
            },
            "{{ __('training.val_invalid_format') }}"
        );
           $.validator.addMethod("noLeadingSpaces3", function(value, element) {
            return !/^\s{1,3}/.test(value);
        }, "{{ __('training.val_no_leading_space_chars') }}");
        $(document).on('click', '#resetform', function() {
            $('#questionadd .select2').val('');
            $('#questionadd .select2').trigger('change');
            setTimeout(function() {
                table.draw();
            }, 150);
        });
        $('#questionadd').validate({
            rules: {
                "type": {
                    required: true
                },
                "question": {
                    required: true,
                    noLeadingSpaces3: true
                },
                "options[1]": {
                    required: true,
                    noLeadingSpaces3: true
                },
                "options[2]": {
                    required: true,
                    noLeadingSpaces3: true
                },
                "options[3]": {
                    required: true,
                    noLeadingSpaces3: true
                },
                "options[4]": {
                    required: true,
                    noLeadingSpaces3: true
                },
            },
            messages: {
                "type": {
                    required: "{{ __('training.val_type_required') }}"
                },
               "question": {
                    required: "{{ __('training.val_exam_question_required') }}",
                    noLeadingSpaces3: "{{ __('training.val_no_leading_space_chars') }}"
                },
                "options[1]": {
                    required: "{{ __('training.val_option_a_required') }}",
                    noLeadingSpaces3: "{{ __('training.val_no_leading_space_chars') }}"

                },
                "options[2]": {
                    required: "{{ __('training.val_option_b_required') }}",
                    noLeadingSpaces3: "{{ __('training.val_no_leading_space_chars') }}"

                },
                "options[3]": {
                    required: "{{ __('training.val_option_c_required') }}",
                    noLeadingSpaces3: "{{ __('training.val_no_leading_space_chars') }}"

                },
                "options[4]": {
                    required: "{{ __('training.val_option_d_required') }}",
                    noLeadingSpaces3: "{{ __('training.val_no_leading_space_chars') }}"

                },
            },

            highlight: function(element, errorClass, validClass) {
                $(element).addClass('is-invalid')

                if ($(element).attr('name') === 'correct_answer') {
                    $('input[name="correct_answer"]').closest('.input-group').addClass('is-invalid');
                }
            },

            unhighlight: function(element, errorClass, validClass) {
                $(element).removeClass('is-invalid')

                if ($(element).attr('name') === 'correct_answer') {
                    $('input[name="correct_answer"]').closest('.input-group').removeClass('is-invalid');
                }
            },

            errorPlacement: function(error, element) {
                if (element.hasClass('select2')) {
                    error.insertAfter(element.next('.select2-container'));
                    error.addClass('invalid-feedback');
                } else if (element.attr('name') && element.attr('name').startsWith('options[')) {
                    error.insertAfter(element.closest('.input-group'));
                    error.addClass('invalid-feedback d-block');
                } else if (element.attr('name') === 'correct_answer') {
                    error.insertAfter(element.closest('td').find('.input-group').last());
                    error.addClass('invalid-feedback d-block');
                } else {
                    error.insertAfter(element);
                    error.addClass('invalid-feedback');
                }
            },

            errorElement: 'div',
            errorClass: 'invalid-feedback',

            submitHandler: function(form) {
                swal({
                    title: "{{ __('training.swal_please_wait') }}",
                    imageUrl: loadingImg,
                    showConfirmButton: false,
                    allowOutsideClick: false
                });
                form.submit();
            }
        });

    });

    $(document).on('click', '.add-image', function() {
        let optionId = $(this).data('option');
        $('#option_id').val(optionId);
    });

    $('#upload_img').on('click', function() {

        let formData = new FormData($('#imageUploadForm')[0]);
        let optionId = $('#option_id').val();

        $.ajax({
            url: "{{ admin_url('trng/question/upload') }}",
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,

            success: function(res) {

                let imgHtml = `
                <div class="position-relative d-inline-block">
                    <img src="${res.url}" class="img-thumbnail" width="120">
                    <span class="badge bg-danger del_img"
                          style=" display:none;cursor:pointer;position:absolute;top:0;right:0;"
                          data-option="${optionId}" data-path="${res.path}">
                        ×
                    </span>
                </div>
            `;

                // QUESTION IMAGE
                if (optionId == 0) {
                    $('#question_image').val(res.path); // ✅ STORE PATH
                    $('#question_image_preview').html(imgHtml); // preview
                }
                // OPTION IMAGE
                else {
                    $(`#option_image_hidden_${optionId}`).val(res.path); // ✅ STORE PATH
                    $(`#option_image_${optionId}`).html(imgHtml);
                }

                $('#optimgajax').modal('hide');
                $('#imageUploadForm')[0].reset();
            }
        });
    });

    $(document).on('click', '.del_img', function() {

        let optionId = $(this).data('option');
        let path = $(this).data('path');

        if (!path) {
            Swal.fire("{{ __('common.error') }}", "{{ __('training.swal_img_path_not_found') }}", 'error');
            return;
        }

        Swal.fire({
            title: "{{ __('common.are_you_sure') }}",
            text: "{{ __('training.swal_img_delete_text') }}",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: "{{ __('training.swal_yes_delete') }}",
            cancelButtonText: "{{ __('common.cancel') }}",
            reverseButtons: true
        }).then((result) => {

            if (!result.isConfirmed) return;

            $.ajax({
                url: "{{ admin_url('trng/question/image/delete') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    path: path
                },
                success: function(res) {

                    if (res.status) {

                        if (optionId == 0) {
                            $('#question_image').val('');
                            $('#question_image_preview').html('');
                        } else {
                            $(`#option_image_hidden_${optionId}`).val('');
                            $(`#option_image_${optionId}`).html('');
                        }

                        Swal.fire(
                            "{{ __('training.swal_deleted_title') }}",
                            "{{ __('training.swal_img_removed') }}",
                            'success'
                        );
                    } else {
                        Swal.fire("{{ __('common.error') }}", "{{ __('training.swal_img_delete_error') }}", 'error');
                    }
                },
                error: function() {
                    Swal.fire("{{ __('common.error') }}", "{{ __('training.swal_server_error') }}", 'error');
                }
            });

        });
    });
</script>
@endpush