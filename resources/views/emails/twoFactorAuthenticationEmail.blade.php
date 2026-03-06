@extends('emails.layouts.email')

@section('content')
<table role="presentation" border="0" cellpadding="0" cellspacing="0"
    style="border-collapse: separate; width: 100%;" width="100%">

    <tr>
        <td style="font-family: sans-serif; font-size: 14px;">

            <p style="margin-bottom:15px;">
                Dear <strong>{{ getusername($details['action_taken_by']) }}</strong>,
            </p>

            <p style="margin-bottom:15px;">
                You are attempting to log in to your account. Please use the following
                <strong>Two-Factor Authentication (2FA) code</strong> to verify your identity.
            </p>

            <table role="presentation" border="1" cellpadding="10" cellspacing="0"
                style="width:100%; text-align:center; border-collapse: collapse;">

                <tr>
                    <td style="font-size:16px;">
                        <b>Your Verification Code</b>
                    </td>
                </tr>

                <tr>
                    <td style="font-size:28px; font-weight:bold; letter-spacing:3px;">
                        {{ $details['two_factor_code'] }}
                    </td>
                </tr>

                <tr>
                    <td style="font-size:14px;">
                        This code is valid for <strong>10 minutes</strong>.
                    </td>
                </tr>

            </table>

            <br>

            <div style="text-align:center; margin-top:20px;">
                <a href="{{ admin_url('verify_two_fa_page') }}"
                   style="background:#28a745;
                          color:#ffffff;
                          padding:10px 20px;
                          text-decoration:none;
                          border-radius:5px;
                          font-weight:bold;">
                    Verify Now
                </a>
            </div>

            <br>

            <p style="margin-top:20px;">
                If you did not request this login attempt, please ignore this email or contact the administrator.
            </p>

            <p>
                Stay secure,<br>
                <strong>{{ config('app.name') }}</strong>
            </p>

        </td>
    </tr>

</table>
@stop
