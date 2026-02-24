@extends('admin.layouts.layout')

@section('title', 'Edit HIRA')
@section('pageurl', admin_url('ptw/hira_list'))

@section('content')

<div class="main-content app-content">
    <div class="container-fluid">

        <!-- Breadcrumb -->
        <div class="card page-breadcrumb d-none d-sm-flex p-2 mb-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item">
                        <a href="{{ admin_url('home') }}"><i class="bx bx-home-alt"></i></a>
                    </li>
                    <li class="breadcrumb-item">PTW</li>
                    <li class="breadcrumb-item active">Edit HIRA</li>
                </ol>
            </nav>
        </div>

        <!-- Main Card -->
        <div class="card mainCard border-top border-0 border-4 border-primary">
            <div class="card-body">

                <!-- Header -->
                <div class="card-header bg-white">
                    <div class="d-flex align-items-center">
                        <h5 class="card-title mb-0">EDIT HIRA</h5>
                        <div class="ms-auto">
                            <x-button-back href="{{ admin_url('ptw/hira_list') }}"></x-button-back>
                        </div>
                    </div>
                </div>

                <hr>

                <!-- Form -->
                <form method="POST"
                    action="{{ admin_url('ptw/edit/hira_submit') }}"
                    id="HIRAEditForm"
                    enctype="multipart/form-data">
                    @csrf

                    <input type="hidden" name="hira_id" value="{{ encryptId($data->id) }}">

                    <div class="row g-3 border rounded p-3">

                        <!-- Permit Type -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold">
                                Permit Type <span class="text-danger">*</span>
                            </label>
                            <select name="permit" class="form-control select2">
                                <option value="">Select Permit Type</option>
                                @foreach (ALL_PERMIT_DROP as $key => $value)
                                <option value="{{ $key }}"
                                    {{ old('permit', $data->permit) == $key ? 'selected' : '' }}>
                                    {{ $value }}
                                </option>
                                @endforeach
                            </select>
                            @error('permit')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- HIRA Number -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold">
                                HIRA Number <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                name="hira"
                                class="form-control"
                                value="{{ old('hira', $data->hira) }}">
                            @error('hira')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Description -->
                        <div class="col-md-12">
                            <label class="form-label fw-bold">
                                Description <span class="text-danger">*</span>
                            </label>
                            <textarea name="desc"
                                id="desc"
                                class="form-control">{{ old('desc', $data->desc) }}</textarea>
                            @error('desc')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>




                        <div class="col-md-6 mt-2">
                            <label class="form-label fw-bold">
                                Replace Image / Document
                            </label>

                            <div class="form-group form-input">
                                <div class="fileinput fileinput-new" data-provides="fileinput">

                                    {{-- Preview --}}
                                    <div class="fileinput-preview img-thumbnail"
                                        data-trigger="fileinput"
                                        style="width:200px;height:150px;">

                                        @php
                                        $file = $data->hira_image;
                                        $ext = pathinfo($file, PATHINFO_EXTENSION);
                                        $isImage = in_array(strtolower($ext), ['png','jpg','jpeg']);
                                        @endphp

                                        @if($file && $isImage)
                                        <img src="{{ asset($file) }}"
                                            style="width:100%;height:100%;object-fit:contain;">
                                        @else
                                        <div class="d-flex align-items-center justify-content-center h-100">
                                            <a href="{{ asset($file) }}" target="_blank">
                                                {{ basename($file) }}
                                            </a>
                                        </div>
                                        @endif

                                    </div>

                                    {{-- Buttons --}}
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
                                                class="form-control hira-image"
                                                accept="image/*,application/pdf,.xlsx,.doc">
                                        </span>
                                    </div>

                                </div>

                                @error('hira_image')
                                <span class="text-danger" style="font-size:12px;">
                                    {{ $message }}
                                </span>
                                @enderror
                            </div>

                            <small class="text-muted">
                                Upload only if you want to replace existing file
                            </small>
                        </div>


                    </div>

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
    CKEDITOR.replace('desc', {
        toolbar: [{
                name: 'basicstyles',
                items: ['Bold', 'Italic', 'Underline']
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

        $('#HIRAEditForm').validate({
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
                    }
                },
                hira_image: {
                    extension: "png|jpg|jpeg|pdf|xlsx|doc"
                }
            },
            messages: {
                permit: "Select Permit Type",
                hira: "Enter HIRA Number",
                desc: "Description is required",
                hira_image: "Invalid file type"
            },
            errorElement: 'span',
            errorPlacement: function(error, element) {
                error.addClass('invalid-feedback');

                if (element.hasClass('hira-image')) {
                    element.closest('.form-group').append(error);
                } else {
                    element.closest('.col-md-6, .col-md-12').append(error);
                }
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