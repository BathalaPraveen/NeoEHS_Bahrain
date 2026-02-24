<?php

namespace App\Http\Controllers\Admin;

use Exception;
use Twilio\Rest\Client;
use Illuminate\Http\Request;
use PragmaRX\Google2FA\Google2FA;
use App\Http\Controllers\Controller;

class TwoFactorController extends Controller
{
    public function sentWhatsAppMessage($details)
    {
        try {
            $sid = env('TWILIO_SID');
            $token = env('TWILIO_AUTH_TOKEN');
            $whatsAppNumber = env('TWILIO_WHATSAPP_NUMBER');
            $formattedFromNumer = 'whatsapp:' . $whatsAppNumber;
            $user_phonenumber = $details['users']->mobile;

            $formattedPhoneNumber = 'whatsapp:' . $user_phonenumber;

            $twilio = new Client($sid, $token);

            $messageBody = "Your two-factor authentication code is: " . $details['two_factor_code'];

            $twilio->messages->create(
                $formattedPhoneNumber,
                [
                    'from' => $formattedFromNumer,
                    'body' => $messageBody,
                ]
            );
        } catch (Exception $e) {
            report($e);
            return back()->with('error', 'Something went wrong!');
        }
    }

    public function sentSMS($details)
    {
        try {
            $sid = env('TWILIO_SID');
            $token = env('TWILIO_AUTH_TOKEN');
            $smsNumber = env('TWILIO_SMS_NUMBER');
            $formattedFromNumber = $smsNumber;
            $userPhoneNumber = $details['users']->mobile;

            $twilio = new Client($sid, $token);

            $messageBody = "Your two-factor authentication code is: " . $details['two_factor_code'];

            $twilio->messages->create(
                $userPhoneNumber,
                [
                    'from' => $formattedFromNumber,
                    'body' => $messageBody,
                ]
            );
        } catch (Exception $e) {
            report($e);
            return back()->with('error', 'Something went wrong!');
        }
    }
    public function sentSMSVerify($details)
    {
        try {
            $request = Request();
            $sid = env('TWILIO_SID');
            $token = env('TWILIO_AUTH_TOKEN');
            $smsNumber = env('TWILIO_SMS_NUMBER');
            $formattedFromNumber = $smsNumber;
            $userPhoneNumber = $request->phone;

            $twilio = new Client($sid, $token);

            $messageBody = "Your two-factor authentication code is: " . $details['otp'];

            $twilio->messages->create(
                $userPhoneNumber,
                [
                    'from' => $formattedFromNumber,
                    'body' => $messageBody,
                ]
            );
        } catch (Exception $e) {
            report($e);
            return back()->with('error', 'Something went wrong!');
        }
    }

    public function sentTOTP($details)
    {
        try {
            $google2fa = new Google2FA();
            $user = $details['users'];
            $secret = $google2fa->generateSecretKey();
            $user->two_factor_code = $secret;
            $user->save();
            $QR_Image = $google2fa->getQRCodeUrl(
                env('APP_NAME'),
                $user->email,
                $secret
            );
            session()->put('google2fa_secret', $secret);
            return view('auth.verify_two_fa_page', compact('QR_Image'));
        } catch (Exception $ex) {
            report($ex);
        }
    }
}
