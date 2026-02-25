@extends('admin.layouts.layout')
@section('title', 'Login Images')
@section('pageurl', admin_url('admin/login_imgs/edit'))

@section('content')
    @push('style')
        <style>
            .bg {
                background-color: #0053a1;
            }

            .require-label::after {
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
                            <li class="breadcrumb-item"><a href="{{ admin_url('home') }}"><i class="bx bx-home-alt"></i></a>
                            </li>
                            <li class="breadcrumb-item">
                                <a href="{{ admin_url('admin/settings') }}">Settings</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">Login Slider Images</li>
                        </ol>
                    </nav>
                </div>

            </div>
            <!--end breadcrumb-->
            <div class="row">
                <div class="col">

                    <div class="card border-top border-0 border-4 border-primary">

                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="card-title mb-0">Login Slider Images</h5>
                                <a href="{{ admin_url('home') }}" data-bs-toggle="tooltip" title="Back"
                                    class="btn btn-primary">Back</a>
                            </div>

                            <form action="{{ admin_url('admin/login_slider/edit/submit') }}" method="post"
                                enctype="multipart/form-data">
                                @csrf

                                <input type="hidden" name="id" id="id" value="1">
                                <div class="mb-3">
                                    <label for="uploads" class="form-label">Uploads</label>
                                    <button type="button" class="btn btn-sm btn-primary addImage">Add More</button>
                                </div>

                                <div class="row g-3 fileuploadrow">
                                    @foreach ($login_slider_image as $upload)
                                        <div class="col-md-3">
                                            <input type="hidden" name="upload_id[]" value="{{ $upload->id }}">
                                            <div class="fileinput fileinput-new" data-provides="fileinput">
                                                <div class="fileinput-preview img-thumbnail d-flex justify-content-center align-items-center"
                                                    style="width: 200px; height: 150px;">
                                                    @if (in_array(strtolower($upload->file_extension), ['jpg', 'jpeg', 'png', 'gif']))
                                                        <img src="{{ admin_url('/' . $upload->file_path) }}"
                                                            alt="Uploaded Image"
                                                            style="max-width: 100%; max-height: 100%; object-fit: contain;">
                                                    @else
                                                        <a href="{{ admin_url('/' . $upload->file_path) }}" target="_blank"
                                                            class="file-link">
                                                            {{ $upload->file_original_name }}
                                                        </a>
                                                    @endif
                                                </div>

                                                <div class="d-flex mt-2">
                                                    @if ($upload->file_path)
                                                        <button type="button"
                                                            class="btn btn-sm btn-danger me-2 deleteFilecheck">Remove</button>
                                                    @endif
                                                    <div class="btn-file">
                                                        @if ($upload->file_path)
                                                            <button type="button"
                                                                class="btn btn-sm btn-warning">Change</button>
                                                        @else
                                                            <button type="button"
                                                                class="btn btn-sm btn-primary fileinput-new">Upload
                                                                Image</button>
                                                        @endif
                                                        <input type="file" name="photos[]" class="initialfilerequire"
                                                            accept="image/*"
                                                            data-msg-accept="Accepts only JPG, JPEG, PNG files"
                                                            data-msg-required="Please upload a file">
                                                    </div>
                                                </div>
                                            </div>
                                            <p class="small text-muted">Accepts only JPG, JPEG,
                                                PNG files</p>
                                        </div>
                                    @endforeach

                                    @error('photos[]')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mt-4">
                                    <hr>
                                    <div class="d-flex justify-content-end gap-2">
                                        <button type="reset" id="resetform" class="btn btn-danger"
                                            data-bs-toggle="tooltip" title="Reset">Reset</button>
                                        <button type="submit" class="btn btn-primary" data-bs-toggle="tooltip"
                                            title="Submit">Submit</button>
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
    <script>
        var html =
            '<div class="col-md-3"><div class="fileinput fileinput-new" data-provides="fileinput"><div class="fileinput-preview img-thumbnail" data-trigger="fileinput" style="width: 200px; height: 150px;"></div><div>\n\n\<div style="display: inline-block;float:left;margin-right:5px;"><span class="btn-file" style="display: inline-block;"><span class="btn-file"><span class=" btn btn-sm btn-primary fileinput-new me-2">Select image</span><span class="btn btn-sm btn-warning fileinput-exists">Change</span><input type="file" name="photos[]"  accept="image/*,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet" data-msg-accept="Accepts only PDF, DOC, DOCX, XLS, XLSX, JPG, JPEG, PNG files"  class=""> </span></span><span class="btn btn-sm btn-danger ps-2 deleteFile">Delete</span></div></div></div><p class="upload-mini-txt">Accepts only PDF, DOC, DOCX, XLS, XLSX, JPG, JPEG, PNG files</p></div>';
        $('.addImage').click(function() {

            var count = $('.fileuploadrow .col-md-3').length;
            if (count >= 5) {
                Swal.fire({
                    icon: 'error',
                    title: 'Limit Reached',
                    text: 'You can upload a maximum of 5 images.',
                });
                return false;
            }
            if (count < 5) {
                $('.fileuploadrow').append(html);
            }
        });
        $(document).on('click', '.deleteFile', function() {
            $(this).closest('.col-md-3').remove();
        });

        $(document).on('click', '.deleteFilecheck', function(e) {

            if ($('.fileuploadrow .col-md-3').length > 1) {
                Swal.fire({
                    title: 'Are you sure?',
                    text: "Do you really want to delete this row?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, delete it!',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $(this).closest('.col-md-3').remove();
                        Swal.fire(
                            'Deleted!',
                            'The row has been deleted.',
                            'success'
                        );
                    }
                });
            } else {
                alert("Minimum one row is required");
            }
        });

        $(document).on('change', 'input[type="file"]', function(event) {
            var input = event.target;
            var reader = new FileReader();
            var previewContainer = $(input).closest('.fileinput').find('.fileinput-preview');

            if (input.files && input.files[0]) {
                reader.onload = function(e) {
                    previewContainer.html('<img src="' + e.target.result +
                        '" style="max-width: 100%; max-height: 100%; object-fit: contain;">');
                };
                reader.readAsDataURL(input.files[0]);
            }
        });


    </script>
@endpush
