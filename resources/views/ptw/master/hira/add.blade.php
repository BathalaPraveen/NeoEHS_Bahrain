@extends('admin.layouts.layout')

@section('title', __('ptw.add_hira'))
@section('pageurl', admin_url('ptw/hira_list'))

@section('content')

    <div class="main-content app-content">
        <div class="container-fluid">
            <!-- Breadcrumb -->
            <div class="card page-breadcrumb d-none d-sm-flex p-2 mb-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item">
                            <a href="{{ admin_url('home') }}">
                                <i class="bx bx-home-alt"></i>
                            </a>
                        </li>
                        <li class="breadcrumb-item">{{ __('ptw.ptw') }}</li>
                        <li class="breadcrumb-item">{{ __('ptw.master') }}</li>
                        <li class="breadcrumb-item"><a href="{{ admin_url('ptw/hira_list') }}">{{ __('ptw.hira') }}</a></li>
                        <li class="breadcrumb-item active">{{ __('ptw.add_hira') }}</li>
                    </ol>
                </nav>
            </div>
            <!-- Main Card -->
            <div class="card mainCard border-top border-0 border-4 border-primary">
                <div class="card-body">

                    <!-- Header -->
                    <div class="card-header bg-white">
                        <div class="d-flex align-items-center">
                            <h5 class="card-title mb-0">{{ __('ptw.add_hira') }}</h5>
                            <div class="ms-auto">
                                <x-button-back href="{{ admin_url('ptw/hira_list') }}"></x-button-back>
                            </div>
                        </div>
                    </div>

                    <hr>

                    <!-- Form -->
                    <form method="POST" action="{{ admin_url('ptw/hira_submit') }}" id="HIRAAddForm"
                        enctype="multipart/form-data">
                        @csrf

                        <div class="row g-3 border rounded p-3">

                            <!-- Permit Type -->
                            <div class="col-md-6">
                                <label class="form-label fw-bold">
                                    {{ __('ptw.label_permit_type') }} <span class="text-danger">*</span>
                                </label>
                                <select name="permit" class="form-control select2">
                                    <option value="">{{ __('ptw.select_permit_type') }}</option>
                                    @foreach (ALL_PERMIT_DROP as $key => $value)
                                        <option value="{{ $key }}">{{ $value }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- HIRA Number -->
                            <div class="col-md-6">
                                <label class="form-label fw-bold">
                                    {{ __('ptw.label_hira_number') }} <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="hira" class="form-control"
                                    placeholder="{{ __('ptw.placeholder_hira_number') }}">
                            </div>

                            <!-- Description -->
                            <div class="col-md-12">
                                <label class="form-label fw-bold">
                                    {{ __('ptw.label_description') }} <span class="text-danger">*</span>
                                </label>
                                <textarea name="desc" id="desc" class="form-control" placeholder="{{ __('ptw.placeholder_description') }}"></textarea>
                            </div>

                            <!-- Image / Document Upload -->
                            <div class="col-md-6 mt-2">
                                <label class="form-label fw-bold">
                                    {{ __('ptw.label_image_document') }} <span class="text-danger">*</span>
                                </label>

                                <div class="form-group form-input">
                                    <div class="fileinput fileinput-new" data-provides="fileinput">

                                        <!-- Preview -->
                                        <div class="fileinput-preview img-thumbnail" data-trigger="fileinput"
                                            style="width: 200px; height: 150px;">
                                            <img src="{{ asset('assets/images/photo.png') }}" alt="preview"
                                                style="width:100%;height:100%;object-fit:contain;">
                                        </div>

                                        <!-- Buttons -->
                                        <div style="margin-top:5px;">
                                            <span class="btn-file">
                                                <span class="btn btn-sm btn-primary fileinput-new">
                                                    {{ __('common.upload_attachment') }}
                                                </span>
                                                <span class="btn btn-sm btn-warning fileinput-exists">
                                                    {{ __('common.change_img') }}
                                                </span>

                                                <input type="file" name="hira_image" id="hira_image"
                                                    class="form-control hira-image"
                                                    accept="image/png,image/jpeg,application/pdf,
                                            application/msword,
                                            application/vnd.openxmlformats-officedocument.wordprocessingml.document,
                                            application/vnd.openxmlformats-officedocument.spreadsheetml.sheet">
                                            </span>
                                        </div>

                                        <!-- Error -->
                                        <span class="text-danger hira-image-error" style="font-size:12px;"></span>

                                    </div>
                                    <span class="error fileuploaderror"></span>
                                </div>

                                <small class="text-muted">
                                    {{ __('common.doc_limit') }}
                                </small>
                            </div>


                        </div>

                        <!-- Submit -->
                        <div class="text-center mt-4">
                            <x-button-submit />
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>

@stop

@push('script')
    <script nonce="projectcab">
        /* =========================
       CKEDITOR
    ========================= */
        CKEDITOR.replace('desc', {
            toolbar: [{
                    name: 'basicstyles',
                    items: ['Bold', 'Italic', 'Underline', 'Strike', 'RemoveFormat']
                },
                {
                    name: 'paragraph',
                    items: ['NumberedList', 'BulletedList']
                }
            ],
            height: 180
        });

        $.validator.setDefaults({
            ignore: []
        });

        $(document).ready(function() {

            /* =========================
               FORM VALIDATION
            ========================= */
            $('#HIRAAddForm').validate({
                ignore: [],
                rules: {
                    permit: {
                        required: true
                    },
                    hira: {
                        required: true,
                        minlength: 2
                    },
                    desc: {
                        required: function() {
                            return CKEDITOR.instances['desc'].getData().trim() === '';
                        },
                        minlength: 5
                    },
                    hira_image: {
                        required: true
                    }
                },
                messages: {
                    permit: "{{ __('ptw.val_select_permit') }}",
                    hira: "{{ __('ptw.val_hira_required') }}",
                    desc: {
                        required: "{{ __('common.des_req') }}",
                        minlength: "{{ __('ptw.min_5_char') }}"
                    },
                    hira_image: "{{ __('ptw.val_upload_hira_doc') }}"
                },
                errorElement: 'span',
                errorPlacement: function(error, element) {
                    error.addClass('invalid-feedback');
                    element.closest('.col-md-6, .col-md-12').append(error);
                },
                highlight: function(element) {
                    $(element).addClass('is-invalid');
                },
                unhighlight: function(element) {
                    $(element).removeClass('is-invalid');
                },
                submitHandler: function(form) {
                    CKEDITOR.instances['desc'].updateElement();
                    form.submit();
                }
            });

            CKEDITOR.instances['desc'].on('change', function() {
                $('#desc').valid();
            });

        });
    </script>
@endpush
