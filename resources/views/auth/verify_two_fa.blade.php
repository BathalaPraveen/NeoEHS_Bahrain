@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Verify Your Two-Factor Authentication Code') }}</div>

                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('verify_two_fa') }}">
                        @csrf

                        <div class="form-group row">
                            <label for="two_factor_code" class="col-md-4 col-form-label text-md-right">{{ __('Enter the 2FA Code') }}</label>

                            <div class="col-md-6">
                                <input id="two_factor_code" type="text" class="form-control @error('two_factor_code') is-invalid @enderror" name="two_factor_code" required autofocus>

                                @error('two_factor_code')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row mb-0">
                            <div class="col-md-8 offset-md-4">
                                <button type="submit" class="btn btn-primary">
                                    {{ __('Verify Code') }}
                                </button>
                            </div>
                        </div>
                    </form>

                    <div class="mt-3">
                        <p>If you didn’t receive the code, please check your email again or <a href="{{ route('verification.resend') }}">click here to request a new code</a>.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
