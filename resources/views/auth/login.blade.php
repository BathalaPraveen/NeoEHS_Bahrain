@extends('layouts.login')
@section('content')
    <!-- Auth wrapper starts -->
    {{-- @push('style') --}}
        <style>
            .btn-keycloak {
                background: linear-gradient(135deg, #4b6cb7 0%, #182848 100%);
                color: #ffffff !important;
                border: none;
                padding: 12px 18px;
                font-weight: 600;
                font-size: 15px;
                border-radius: 8px;
                display: flex;
                align-items: center;
                justify-content: center;
                transition: 0.3s ease-in-out;
                text-decoration: none !important;
            }

            .btn-keycloak:hover {
                background: linear-gradient(135deg, #5d7dd1 0%, #1c2d5a 100%);
                transform: translateY(-2px);
                box-shadow: 0 5px 14px rgba(0, 0, 0, 0.2);
            }

            .btn-keycloak img {
                filter: brightness(0) invert(1);
            }
        </style>
    {{-- @endpush --}}
    <div class="auth-wrapper">

        <!-- Form starts -->
        <form id="loginForm" action="{{ admin_url('logintry') }}" method="POST">
            @csrf

            <div class="auth-box">
                <h4 class="mb-4">Login</h4>

                <div class="mb-3">
                    <label class="form-label" for="username">Your username <span class="text-danger">*</span></label>
                    <input type="text" name="username" required="" class="form-control"
                        placeholder="Enter your username">
                </div>

                <div class="mb-2">
                    <label class="form-label" for="pwd">Your password <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <input type="password" id="password" name="password" required class="form-control"
                            placeholder="Enter password">
                        <span class="input-group-text bg-white border-left-0">
                            <i class="fa fa-eye-slash text-primary" id="togglePassword" style="cursor: pointer;"></i>
                        </span>
                    </div>
                </div>
                {{-- <div class="mb-3">
                    <div class="g-recaptcha" data-sitekey="{{ config('services.recaptcha.key') }}"></div>
                    <div class="recaptcha-error" style="color:red;"></div>

                </div> --}}
                <div class="d-flex justify-content-between mb-3">
                    <!-- <a href="{{ admin_url('visitor/registration') }}" class="text-decoration-underline">Visitor
                        Registration</a> -->
                    <a href="{{ admin_url('password/forgot') }}" class="text-decoration-underline">Forgot password?</a>
                </div>

                <div class="mb-3 d-grid gap-2">
                    <button type="submit" class="login-btn">Login</button>
                </div>
                <!-- <div class="mb-3 d-grid gap-2">
                    <a class="btn btn-keycloak" href="{{ admin_url('login/keycloak') }}">
                        Login with SSO
                    </a>
                </div> -->


            </div>

        </form>
    </div>
    <!-- Auth wrapper ends -->
@endsection

@push('script')
  <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <script>
        // document.getElementById("loginForm").addEventListener("submit", function(e) {

        //     let response = grecaptcha.getResponse();
        //     let errorDiv = document.querySelector(".recaptcha-error");

        //     if(response.length === 0) {
        //         e.preventDefault();
        //         errorDiv.innerHTML = "Please verify that you are not a robot.";
        //     } else {
        //         errorDiv.innerHTML = "";
        //     }

        // });
        document.getElementById("togglePassword").addEventListener("click", function() {
            let passwordField = document.getElementById("password");
            let icon = this;

            if (passwordField.type === "password") {
                passwordField.type = "text";
                icon.classList.remove("fa-eye-slash");
                icon.classList.add("fa-eye");
            } else {
                passwordField.type = "password";
                icon.classList.remove("fa-eye");
                icon.classList.add("fa-eye-slash");
            }
        });
    </script>
@endpush
