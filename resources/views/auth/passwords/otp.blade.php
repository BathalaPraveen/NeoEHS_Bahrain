@extends('layouts.login')

@section('content')
    <form class="theme-form" action="{{ admin_url('password/otp/submit') }}" method="POST">
        @csrf
        <input type="hidden" name="token" value="{{ $data['token'] }}">
        <h2 class="text-center">{{ __('OTP Verification') }}</h2>

        <!-- Email Field (Readonly) -->
        <div class="row mb-3">
            <label for="email" class=" fw-bold col-form-label ">{{ __('Email Address') }}</label>

            <div class="col-md-12">
                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror"
                    name="email" value="{{ $data['email'] }}" required autocomplete="email" readonly>

                @error('email')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
        </div>

        <!-- OTP Code Input -->
        <div class="row mb-3">
            <label for="otp" class=" fw-bold col-form-label ">{{ __('Enter OTP') }}</label>

            <div class="col-md-12">
                <input id="otp" name="otp" type="text" class="form-control @error('otp') is-invalid @enderror"
                    required autocomplete="off" maxlength="6" oninput="moveFocus(this, 1)">

                <small id="otp-timer"></small><br>

                @error('otp')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
        </div>


        <!-- Remaining Time for OTP -->



        {{-- <div class="row mb-3">
            <label for="resend otp" class="mr-2">Don't Receive the code</label>
            <a href="{{route('password.resend.otp')}}" class="blue-link">Resend OTP</a>
        </div> --}}

        <!-- Submit Button -->
        <div class="text-end mt-3">
            <button class="btn btn-primary btn-block w-100 mb-2" type="submit">{{ __('Submit') }}</button>
        </div>
    </form>
@endsection

@push('script')
    <script>
        let expireTime = {{ $data['expire'] }} * 60; // seconds
        let timerElement = document.getElementById('otp-timer');

        function updateTimer() {
            if (expireTime > 0) {
                let minutes = Math.floor(expireTime / 60);
                let seconds = Math.floor(expireTime % 60); // FIX: force integer

                timerElement.innerText =
                    "This OTP will expire in " + minutes + ":" + (seconds < 10 ? "0" + seconds : seconds);

                expireTime--;
            } else {
                Swal.fire({
                    icon: 'warning',
                    title: 'OTP Expired',
                    text: 'The OTP has expired. Please try again.',
                    confirmButtonText: 'OK'
                }).then(() => {
                    window.location.href = "{{ route('login') }}";
                });
            }
        }

        updateTimer();
        setInterval(updateTimer, 1000);
    </script>
@endpush
