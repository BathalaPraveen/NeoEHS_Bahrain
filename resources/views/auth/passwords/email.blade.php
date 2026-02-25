@extends('layouts.login')

@section('content')
    <form class="theme-form" action="{{ admin_url('password/forgot/submit') }}" method="POST">
        @csrf
        <h2 class="text-center">{{ __('Reset Password') }}</h2>
        <p class="text-center">{{ __('Enter your email id to reset the password') }}</p>
        <div class="form-group">
            <label class="col-form-label">{{ __('Email Address') }}</label>
            <input class="form-control" name="email" id="email" type="email" placeholder="{{ __('Test@gmail.com') }}">
        </div>

        <div class="form-group mb-0 checkbox-checked">
            <div class="form-check checkbox-solid-info">

            <div class="text-end mt-3">
                <div>
                <button class="btn btn-primary btn-block  mb-2" type="submit">{{ __('Submit') }}</button>

                </div>
                <a href="{{ admin_url('') }}" class=" text-primary btn-block w-100">Remember your password? Sign in</a>
            </div>

        </div>

    </form>

@endsection

@push('script')
<script>
    $(document).ready(function() {

        $('.theme-form').validate({
            rules: {
                email: {
                    required: true,
                    email: true
                }
            },
            messages: {
                email: {
                    required: "Please enter your email address",
                    email: "Please enter a valid email address"
                }
            },
            submitHandler: function(form) {
                form.submit();
            }
        });
    });
    </script>

@endpush

