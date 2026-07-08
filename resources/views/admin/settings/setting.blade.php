@extends('admin.layouts.layout')
@section('title', __('administration.settings'))
@section('pageurl', url('settings'))

@push('style')
    <style>
        .require::after {
            content: ' *';
            color: red;
        }

        .custom-add-btn {
            background-color: #4b65fb;
            color: #ffffff;
        }

        .custom-add-btn:hover {
            background-color: #9ea3ea !important;
            color: #ffffff;
        }
    </style>
@endpush

@section('content')
    <div class="main-content app-content">
        <div class="container-fluid">
            <!-- Breadcrumb -->
            <div class="card page-breadcrumb p-2 mb-3">
                <div class="d-flex align-items-center justify-content-between">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item">
                                <a href="{{ admin_url('home') }}">
                                    <i class="bx bx-home-alt"></i>
                                </a>
                            </li>
                            <li class="breadcrumb-item">{{ __('administration.settings') }}</li>
                            <li class="breadcrumb-item active" aria-current="page">
                               {{__('administration.admin_settings')}}
                            </li>
                        </ol>
                    </nav>
                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#add">
                        <i class="bx bx-shield-quarter me-1"></i> {{ __('administration.2fa_settings') }}
                    </button>
                </div>
            </div>
            <div class="modal fade" id="add" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content shadow-lg border-0">
                        <div class="modal-header bg-primary text-white">
                            <h5 class="modal-title">
                                <i class="bx bx-shield-quarter me-2"></i>
                                {{__('administration.2fa_authsetting')}}
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <form action="{{ admin_url('admin/settings/update-twofa') }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label fw-bold mb-3">
                                       {{__('administration.enable_two_factor_auth')}}
                                    </label>
                                    <div class="d-flex gap-4">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="two_factor" id="enable2fa"
                                                value="1" {{ $tfa == 1 ? 'checked' : '' }}>
                                            <label class="form-check-label text-success fw-bold" for="enable2fa">
                                               {{__('administration.enable')}}
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="two_factor" id="disable2fa"
                                                value="0" {{ $tfa == 0 ? 'checked' : '' }}>

                                            <label class="form-check-label text-danger fw-bold" for="disable2fa">
                                                {{ __('administration.disable') }}
                                            </label>
                                        </div>

                                    </div>

                                    <small class="text-muted mt-2 d-block">
                                      {{__('administration.enable_otp_msg')}}
                                    </small>
                                </div>

                                <div class="submit-button" style="text-align: right;">
                                    <x-button-submit class="submit"></x-button-submit>
                                </div>

                            </form>

                        </div>
                    </div>
                </div>
            </div>
            <!-- Main Card -->
            <div class="row">
                <div class="col-xl-12 mx-auto">
                    <div class="card custom-card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0">{{ __('administration.slider_img_set') }}</h5>
                            <a href="{{ admin_url('home') }}" class="btn btn-primary" data-bs-toggle="tooltip"
                                title="Back">{{ __('common.back') }}</a>
                        </div>

                        <div class="card-body">
                            <ul class="nav nav-pills nav-fill mb-3" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" data-bs-toggle="tab" href="#homepage-image"
                                        role="tab">{{ __('administration.homepage_img') }}</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-bs-toggle="tab" href="#loginpage-image"
                                        role="tab">{{ __('administration.loginpage_img') }}</a>
                                </li>

                            </ul>

                            <div class="tab-content">
                                <!-- HomePage Images -->
                                <div class="tab-pane fade show active" id="homepage-image" role="tabpanel">
                                    <form action="{{ admin_url('admin/home_slider/edit/submit') }}" method="post"
                                        enctype="multipart/form-data">
                                        @csrf
                                        <input type="hidden" name="id" value="1">

                                        <div class="d-flex justify-content-between mb-3">
                                            <label class="form-label">{{ __('administration.homepage_img') }}</label>
                                            <button type="button" class="btn btn-sm btn-primary addImage">{{__('common.add_more')}}</button>
                                        </div>

                                        <div class="row g-3 fileuploadrow">
                                            @foreach ($home_slider_image as $upload)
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
                                                                <a href="{{ admin_url('/' . $upload->file_path) }}"
                                                                    target="_blank">{{ $upload->file_original_name }}</a>
                                                            @endif
                                                        </div>
                                                        <div class="d-flex mt-2">
                                                            @if ($upload->file_path)
                                                                <button type="button"
                                                                    class="btn btn-sm btn-danger me-2 deleteFilecheck">{{ __('common.remove') }}</button>
                                                            @endif
                                                            <div class="btn-file">
                                                                <button type="button"
                                                                    class="btn btn-sm btn-warning">{{ __('administration.change') }}</button>
                                                                <input type="file" name="photos[]"
                                                                    class="initialfilerequire" accept="image/*">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <p class="small text-muted">{{ __('administration.acceptimgs') }}</p>
                                                </div>
                                            @endforeach
                                        </div>

                                        <div class="mt-4">
                                            <hr>
                                            <div class="d-flex justify-content-end gap-2">
                                                <button type="reset" class="btn btn-danger">{{ __('common.reset') }}</button>
                                                <button type="submit" class="btn btn-primary">{{ __('common.submit') }}</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>

                                <!-- LoginPage Images -->
                                <div class="tab-pane fade" id="loginpage-image" role="tabpanel">
                                    <form action="{{ admin_url('admin/login_slider/edit/submit') }}" method="post"
                                        enctype="multipart/form-data">
                                        @csrf
                                        <input type="hidden" name="id" value="1">

                                        <div class="d-flex justify-content-between mb-3">
                                            <label class="form-label">{{ __('administration.loginpage_img') }}</label>
                                            <button type="button" class="btn btn-sm btn-primary addImage">{{__('common.add_more')}}</button>
                                        </div>

                                        <div class="row g-3 fileuploadrow">
                                            @foreach ($login_slider_image as $upload)
                                                <div class="col-md-3">
                                                    <input type="hidden" name="upload_id[]"
                                                        value="{{ $upload->id }}">
                                                    <div class="fileinput fileinput-new" data-provides="fileinput">
                                                        <div class="fileinput-preview img-thumbnail d-flex justify-content-center align-items-center"
                                                            style="width: 200px; height: 150px;">
                                                            @if (in_array(strtolower($upload->file_extension), ['jpg', 'jpeg', 'png', 'gif']))
                                                                <img src="{{ admin_url('/' . $upload->file_path) }}"
                                                                    alt="Uploaded Image"
                                                                    style="max-width: 100%; max-height: 100%; object-fit: contain;">
                                                            @else
                                                                <a href="{{ admin_url('/' . $upload->file_path) }}"
                                                                    target="_blank">{{ $upload->file_original_name }}</a>
                                                            @endif
                                                        </div>
                                                        <div class="d-flex mt-2">
                                                            @if ($upload->file_path)
                                                                <button type="button"
                                                                    class="btn btn-sm btn-danger me-2 deleteFilecheck">{{__('common.remove')}}</button>
                                                            @endif
                                                            <div class="btn-file">
                                                                <button type="button"
                                                                    class="btn btn-sm btn-warning">{{ __('administration.change') }}</button>
                                                                <input type="file" name="photos[]"
                                                                    class="initialfilerequire" accept="image/*">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <p class="small text-muted">{{ __('administration.acceptimgs') }}</p>
                                                </div>
                                            @endforeach
                                        </div>

                                        <div class="mt-4">
                                            <hr>
                                            <div class="d-flex justify-content-end gap-2">
                                                <button type="reset" class="btn btn-danger">{{ __('common.reset') }}</button>
                                                <button type="submit" class="btn btn-primary">{{ __('common.submit') }}</button>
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
@endsection

@push('script')
    <script>
        const maxImages = 5;
        const uploadHtml = `
        <div class="col-md-3">
            <div class="fileinput fileinput-new" data-provides="fileinput">
                <div class="fileinput-preview img-thumbnail" style="width: 200px; height: 150px;"></div>
                <div class="d-flex mt-2">
                    <div class="btn-file me-2">
                        <button type="button" class="btn btn-sm btn-primary fileinput-new">Select Image</button>
                        <input type="file" name="photos[]" accept="image/*">
                    </div>
                    <button type="button" class="btn btn-sm btn-danger deleteFile">{{ __('common.delete') }}</button>
                </div>
                <p class="upload-mini-txt small text-muted">{{ __('administration.acceptimgs') }}</p>
            </div>
        </div>`;

        $(document).on('click', '.addImage', function() {
            const count = $(this).closest('.tab-pane').find('.fileuploadrow .col-md-3').length;
            if (count >= maxImages) {
                Swal.fire({
                    icon: 'error',
                    title: "{{ __('administration.limit_reached') }}",
                    text: "{{ __('administration.max_img') }}"
                });
            } else {
                $(this).closest('.tab-pane').find('.fileuploadrow').append(uploadHtml);
            }
        });

        $(document).on('click', '.deleteFile', function() {
            $(this).closest('.col-md-3').remove();
        });

        $(document).on('click', '.deleteFilecheck', function() {
            const row = $(this).closest('.col-md-3');
            const parent = row.closest('.fileuploadrow');
            if (parent.find('.col-md-3').length > 1) {
                Swal.fire({
                    title: "{{ __('common.are_you_sure') }}",
                    text: "{{ __('administration.doyou_delete_img') }}",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: "{{ __('common.yes') }}",
                }).then((result) => {
                    if (result.isConfirmed) {
                        row.remove();
                        Swal.fire('Deleted!', "{{ __('administration.img_removed') }}", 'success');
                    }
                });
            } else {
                Swal.fire('Error', "{{ __('administration.atleastone_img') }}", 'info');
            }
        });

        $(document).on('change', 'input[type="file"]', function(event) {
            const input = event.target;
            const reader = new FileReader();
            const preview = $(input).closest('.fileinput').find('.fileinput-preview');

            if (input.files && input.files[0]) {
                reader.onload = function(e) {
                    preview.html(
                        `<img src="${e.target.result}" style="max-width: 100%; max-height: 100%; object-fit: contain;">`
                    );
                };
                reader.readAsDataURL(input.files[0]);
            }
        });
    </script>
@endpush
