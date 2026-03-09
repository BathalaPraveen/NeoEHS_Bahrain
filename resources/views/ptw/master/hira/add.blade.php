@extends('admin.layouts.layout')

@section('title', 'Add HIRA')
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
                    <li class="breadcrumb-item">PTW</li>
                    <li class="breadcrumb-item">Master</li>
                    <li class="breadcrumb-item"><a href="{{ admin_url('ptw/hira_list') }}">Hira</a></li>
                    <li class="breadcrumb-item active">Add Hira</li>
                </ol>
            </nav>
        </div>
        <!-- Main Card -->
        <div class="card mainCard border-top border-0 border-4 border-primary">
            <div class="card-body">

                <!-- Header -->
                <div class="card-header bg-white">
                    <div class="d-flex align-items-center">
                        <h5 class="card-title mb-0">ADD HIRA</h5>
                        <div class="ms-auto">
                            <x-button-back href="{{ admin_url('ptw/hira_list') }}"></x-button-back>
                        </div>
                    </div>
                </div>

                <hr>

                <!-- Form -->
                <form method="POST"
                    action="{{ admin_url('ptw/hira_submit') }}"
                    id="HIRAAddForm"
                    enctype="multipart/form-data">
                    @csrf

                    <div class="row g-3 border rounded p-3">

                        <!-- Permit Type -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold">
                                Permit Type <span class="text-danger">*</span>
                            </label>
                            <select name="permit" class="form-control select2">
                                <option value="">Select Permit Type</option>
                                @foreach (ALL_PERMIT_DROP as $key => $value)
                                <option value="{{ $key }}">{{ $value }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- HIRA Number -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold">
                                HIRA Number <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                name="hira"
                                class="form-control"
                                placeholder="Enter HIRA Number">
                        </div>

                        <!-- Description -->
                        <div class="col-md-12">
                            <label class="form-label fw-bold">
                                Description <span class="text-danger">*</span>
                            </label>
                            <textarea name="desc"
                                id="desc"
                                class="form-control"
                                placeholder="Enter Description"></textarea>
                        </div>

                        <!-- Image / Document Upload -->
                        <div class="col-md-6 mt-2">
                            <label class="form-label fw-bold">
                                Image / Document Upload <span class="text-danger">*</span>
                            </label>

                            <div class="form-group form-input">
                                <div class="fileinput fileinput-new" data-provides="fileinput">

                                    <!-- Preview -->
                                    <div class="fileinput-preview img-thumbnail"
                                        data-trigger="fileinput"
                                        style="width: 200px; height: 150px;">
                                        <img src="{{ asset('assets/images/photo.png') }}"
                                            alt="preview"
                                            style="width:100%;height:100%;object-fit:contain;">
                                    </div>

                                    <!-- Buttons -->
                                    <div style="margin-top:5px;">
                                        <span class="btn-file">
                                            <span class="btn btn-sm btn-primary fileinput-new">
                                                Upload attachment
                                            </span>
                                            <span class="btn btn-sm btn-warning fileinput-exists">
                                                Change
                                            </span>

                                           <input type="file"
                                            name="hira_image"
                                            id="hira_image"
                                            class="form-control hira-image"
                                            accept="image/png,image/jpeg,application/pdf,
                                            application/msword,
                                            application/vnd.openxmlformats-officedocument.wordprocessingml.document,
                                            application/vnd.openxmlformats-officedocument.spreadsheetml.sheet">
                                        </span>
                                    </div>

                                    <!-- Error -->
                                    <span class="text-danger hira-image-error"
                                        style="font-size:12px;"></span>

                                </div>
                                <span class="error fileuploaderror"></span>
                            </div>

                            <small class="text-muted">
                                Allowed: png, jpg, jpeg, pdf, xlsx, doc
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
                permit: "Select Permit Type",
                hira: "Enter HIRA Number",
                desc: {
                    required: "Description is required",
                    minlength: "Minimum 5 characters required"
                },
                hira_image: "Upload Image / Document"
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