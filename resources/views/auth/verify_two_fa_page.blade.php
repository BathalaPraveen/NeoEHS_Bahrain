@extends('layouts.login')

@section('content')
    <form class="theme-form" action="{{ admin_url('twofactor/submit') }}" method="POST" autocomplete="off">
        @csrf
        <h2 class="text-center">{{ __('Verify Your Two-Factor Authentication Code') }}</h2>
        @php
            $user = Auth::user();
        @endphp
        <p class="text-center">
            @if ($user->two_factor_type == TOTP)
                {{ __('Enter the 2FA code from your authenticator app after scanning the QR code below.') }}
            @else
                {{ __('Enter the 2FA code sent to your email') }}
            @endif
        </p>

        @if ($user->two_factor_type == TOTP)
            <div class="form-group text-center">
                <p>{{ __('Scan the QR code with your authenticator app') }}</p>
                {!! $QR_Image !!}
            </div>
        @endif

        <div class="form-group">
            <label class="col-form-label">{{ __('Two-Factor Authentication Code') }}</label>
            <input class="form-control" type="text" name="two_factor_code" required=""
                placeholder="Enter your 2FA code">
        </div>

        <div class="form-group mb-0">
            <div class="text-end mt-3">
                <button class="btn btn-primary btn-block w-100" type="submit">{{ __('Verify Code') }}</button>
            </div>
        </div>

        <div class="form-group mt-3">
            <p>If you did not receive the code, please <a
                    href="{{ admin_url('twofactor/resend') }}">{{ __('click here to request a new code') }}</a>.</p>
        </div>
    </form>
@endsection
