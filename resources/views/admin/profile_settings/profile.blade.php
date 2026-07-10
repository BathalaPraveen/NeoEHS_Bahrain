@extends('admin.layouts.layout')
@section('title', __('administration.user_profile'))
@section('pageurl', url('profile'))
@push('style')
    <style>
        .profile-card {
            border-radius: 16px;
            background: #fff;
            padding: 1.5rem;
            transition: box-shadow 0.3s ease;
        }
        .profile-card:hover {
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.08);
        }
        .profile-header {
            font-size: 1.25rem;
            font-weight: 600;
            color: #0d6efd;
            border-bottom: 1px solid #eee;
            padding-bottom: 0.75rem;
            margin-bottom: 1.5rem;
        }
        .profile-section {
            display: flex;
            align-items: center;
            margin-bottom: 1rem;
        }
        .profile-icon {
            font-size: 1.2rem;
            color: #6c757d;
            margin-right: 0.5rem;
        }
        .profile-label {
            width: 150px;
            font-weight: 500;
            display: flex;
            align-items: center;
        }
        .profile-value {
            font-weight: 500;
            color: #212529;
            flex: 1;
        }
        @media (max-width: 576px) {
            .profile-section {
                flex-direction: column;
                align-items: flex-start;
            }
            .profile-label {
                width: 100%;
                margin-bottom: 0.25rem;
            }
        }
        .avatar {
            width: 160px;
            height: 160px;
            object-fit: cover;
            border: 4px solid #fff;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }
        .lightbox .lb-image {
            max-width: 600px !important;
            max-height: 80vh !important;
            width: auto !important;
            height: auto !important;
            border-radius: 8px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.5);
            object-fit: cover;
            margin: auto;
        }
        .lightbox .lb-close {
            display: none !important;
        }
        .lightbox .lb-caption {
            font-size: 1rem;
            color: #ffffffb9;
            text-align: center;
            padding-top: 10px;
            padding-left: 45%;
            font-weight: 500;
        }
    </style>
@endpush
@section('content')
    <div class="main-content app-content">
        <div class="container-fluid">
            <!-- Breadcrumb -->
            <div class="card page-breadcrumb d-none d-sm-flex p-2 mb-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item"><a href="{{ admin_url('home') }}"><i class="bx bx-home-alt"></i></a></li>
                        <li class="breadcrumb-item">{{ __('administration.user_profile') }}</li>
                        <li class="breadcrumb-item active" aria-current="page">{{ __('administration.profile_sett') }}</li>
                    </ol>
                </nav>
            </div>
            <div class="row">
                <!-- Left Column: Profile Card -->
                <div class="col-xl-4">
                    <div class="card custom-card profile-card shadow-sm">
                        <div class="card-body text-center">
                            <div class="avatar avatar-rounded mb-3 profile-avatar">
                                <a href="{{ profileImage(Auth::user()->id) }}" data-lightbox="profile"
                                    data-title="{{ getUsername(Auth::user()->id) }}">
                                    <img src="{{ profileImage(Auth::user()->id) }}" alt="Profile Image"
                                        style="height: 150px">
                                </a>
                            </div>
                            <h5 class="mb-2 text-dark fw-bold">{{ getUsername(Auth::user()->id) }}</h5>
                            <p>{{ getUserRoleName(Auth::user()->id) }}</p>
                        </div>
                        <div class="text-center mb-3">
                            <button type="button" class="btn btn-secondary" data-bs-toggle="modal"
                                data-bs-target="#changeImageModal">
                                {{ __('common.change_img') }}
                            </button>
                            <button type="button" class="btn btn-danger ms-2" data-bs-toggle="modal"
                                data-bs-target="#changePasswordModal">
                                {{ __('common.change_passw') }}
                            </button>
                            <button type="button" class="btn btn-primary ms-2 mt-2" data-bs-toggle="modal"
                                data-bs-target="#twoFactorModal">
                                {{ __('administration.two_fact') }}
                            </button>
                        </div>
                    </div>
                </div>
                <!-- Right Column: Profile Info -->
                <div class="col-xl-8">
                    <div class="card custom-card profile-card shadow-sm">
                        <div class="card-body">
                            <p class="profile-header">👤{{ __('administration.user_profile') }}</p>
                            <div class="profile-section">
                                <p class="profile-label">
                                    <i class="bx bx-user profile-icon"></i>{{ __('administration.user_name') }}
                                </p>
                                <p>{{ getUsername(Auth::user()->id) }}</p>
                            </div>
                            <div class="profile-section">
                                <p class="profile-label">
                                    <i class="bx bx-id-card profile-icon"></i>{{ __('common.emp_id') }}
                                </p>
                                <p>{{ Auth::user()->emp_id }}</p>
                            </div>
                            <div class="profile-section">
                                <p class="profile-label">
                                    <i class="bx bx-envelope profile-icon"></i>{{ __('common.email') }}
                                </p>
                                <p>{{ getUseremail(Auth::user()->id) }}</p>
                            </div>
                            <div class="profile-section">
                                <p class="profile-label">
                                    <i class="bx bx-phone profile-icon"></i>{{ __('common.ph_num') }}
                                </p>
                                <p>{{ Auth::user()->mobile }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Change Password -->
    <div class="modal fade" id="changePasswordModal" tabindex="-1" role="dialog"
        aria-labelledby="changePasswordModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form action="{{ admin_url('profile/password/update') }}" method="POST">
                    @csrf
                    <div class="modal-header bg-primary">
                        <h5 class="modal-title" id="changePasswordModalLabel">{{ __('administration.change_password') }}
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        @if (session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        <div class="mb-3 position-relative">
                            <label for="current_password"
                                class="form-label">{{ __('administration.current_password') }}</label>
                            <input type="password" class="form-control" name="current_password" id="current_password"
                                required>
                            <i class="bx bx-show toggle-password" toggle="#current_password"
                                style="position: absolute; top: 38px; right: 15px; cursor: pointer;"></i>
                        </div>
                        <div class="mb-3 position-relative">
                            <label for="new_password" class="form-label">{{ __('administration.new_password') }}</label>
                            <input type="password" class="form-control" name="new_password" id="new_password" required>
                            <i class="bx bx-show toggle-password" toggle="#new_password"
                                style="position: absolute; top: 38px; right: 15px; cursor: pointer;"></i>
                        </div>
                        <div class="mb-3 position-relative">
                            <label for="new_password_confirmation"
                                class="form-label">{{ __('administration.confirm_new_password') }}</label>
                            <input type="password" class="form-control" name="new_password_confirmation"
                                id="new_password_confirmation" required>
                            <i class="bx bx-show toggle-password" toggle="#new_password_confirmation"
                                style="position: absolute; top: 38px; right: 15px; cursor: pointer;"></i>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary"
                                data-bs-dismiss="modal">{{ __('common.cancel') }}</button>
                            <button type="submit"
                                class="btn btn-primary">{{ __('administration.update_password') }}</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Change Image  -->
    <div class="modal fade" id="changeImageModal" tabindex="-1" aria-labelledby="changeImageModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <form action="{{ admin_url('profile/image/update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-content">
                    <div class="modal-header bg-primary">
                        <h5 class="modal-title" id="changeImageModalLabel">{{ __('administration.change_pro_img') }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3 text-center">
                            <div class="fileinput fileinput-new" data-provides="fileinput">
                                <div class="fileinput-preview img-thumbnail" id="preview-container"
                                    style="width: 200px; height: 150px; margin: 0 auto;"></div>
                                <div class="mt-2 d-flex justify-content-center">
                                    <span class="btn btn-sm btn-primary btn-file me-2">
                                        <span class="fileinput-new">{{ __('administration.select_img') }}</span>
                                        <span class="fileinput-exists">{{ __('administration.change') }}</span>
                                        <input type="file" name="profile_image" id="profile_image"
                                            accept="image/jpeg,image/png" required>
                                    </span>
                                    <a href="#" class="btn btn-sm btn-danger fileinput-exists"
                                        data-dismiss="fileinput">{{ __('common.remove') }}</a>
                                </div>
                                <p class="upload-mini-txt mt-2 small text-muted">{{ __('administration.acceptimgs') }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary"
                            data-bs-dismiss="modal">{{ __('common.cancel') }}</button>
                        <button type="submit" class="btn btn-primary">{{ __('administration.update_img') }}</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <div class="modal fade" id="twoFactorModal" tabindex="-1">
        <div class="modal-dialog">
            <form action="{{ admin_url('profile/update-twofa') }}" method="POST">
                @csrf
                <div class="modal-content">
                    <div class="modal-header bg-primary">
                        <h5 class="modal-title">
                            <i class="bx bx-shield-quarter"></i>
                            {{ __('administration.two_factor_auth') }}
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <label class="form-label mb-3">
                            {{ __('administration.enable_two_factor_auth') }}
                        </label>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="radio" name="is_twoFactor" value="1"
                                {{ Auth::user()->is_twoFactor == 1 ? 'checked' : '' }}>
                            <label class="form-check-label text-success fw-bold">
                                {{ __('administration.enable') }}
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="is_twoFactor" value="0"
                                {{ Auth::user()->is_twoFactor == 0 ? 'checked' : '' }}>
                            <label class="form-check-label text-danger fw-bold">
                                {{ __('administration.disable') }}
                            </label>
                        </div>
                        <small class="text-muted mt-3 d-block">
                            {{ __('administration.enable_otp_msg') }}
                        </small>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            {{ __('common.cancel') }}
                        </button>
                        <div class="submit-button" style="text-align: right;">
                            <x-button-submit class="submit"></x-button-submit>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
@stop
@push('scripts')
    <script>
        document.querySelectorAll('.toggle-password').forEach(function(el) {
            el.addEventListener('click', function() {
                const input = document.querySelector(this.getAttribute('toggle'));
                const isPassword = input.getAttribute('type') === 'password';
                input.setAttribute('type', isPassword ? 'text' : 'password');
                this.classList.toggle('bx-show');
                this.classList.toggle('bx-hide');
            });
        });
        document.getElementById('profile_image')?.addEventListener('change', function(event) {
            var input = event.target;
            var previewContainer = document.getElementById('preview-container');
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    previewContainer.innerHTML = '<img src="' + e.target.result +
                        '" style="max-width: 100%; max-height: 100%; object-fit: contain;">';
                };
                reader.readAsDataURL(input.files[0]);
            }
        });
    </script>
@endpush
