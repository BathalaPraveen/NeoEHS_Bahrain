<?php

namespace App\Http\Controllers\Admin;

use Exception;


use App\Models\User;
use App\Mail\toFactorAuth;
use App\Mail\TwoFactorAuth;
use Illuminate\Support\Str;
use Jenssegers\Agent\Agent;
use Illuminate\Http\Request;
use App\Mail\InvalidLoginMail;
use App\Mail\PasswordOTPEmail;
use Illuminate\Support\Carbon;
use App\Mail\PasswordResetEmail;
// use App\Models\Admin\Master\Line;
use PragmaRX\Google2FA\Google2FA;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use App\Models\Admin\Master\Location;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Session;
use App\Mail\Admin\LoginSuccessfullMail;
// use App\Models\Admin\Master\SubLocation;

use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Validator;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use App\Notifications\TwoFactorCodeNotification;
// use App\Models\Admin\Master\BusinessUnitManagement;

use App\Models\Admin\LearningManagement\VisitorsRegistration;
use App\Models\Training_Management\HSETest;
use App\Models\Training_Management\Master\InductionEmployee;
use App\Models\Training_Management\HSEInduction;

class LoginController extends Controller
{
    protected $partner;
    private $users;
    private $twoFactor;

     private $visitor_registration;
    // private $visitor_registration;
    private $location;
    private $hse_ind_emp;
    private $hse_induction;
    private $hse_test;

    public function __construct()
    {
        $this->users = new User();
        $this->twoFactor = new TwoFactorController();

        $this->users = new User();
        $this->location = new Location();
        $this->hse_ind_emp = new InductionEmployee();
        $this->hse_induction = new HSEInduction();
        $this->hse_test = new HSETest();
    }

    public function showLoginForm()
    {
        $constants = getConstants();
        $constants = $constants->pluck('value', 'name')->toArray();

        if (isset($constants['CAPTCHA'])) {
            if ($constants['CAPTCHA']) {
                $captchaInput = false;
                if ($constants['CAPTCHA_TYPE'] == TEXT_CAPTCHA) {
                    $captcha = "";
                    $captchaInput = true;
                } else {
                    $captcha = $this->getGoogleCaptcha();
                }
            }
        } else {
            $captcha = false;
            $captchaInput = false;
        }

        $data = [
            'constants' => $constants,
            'captcha' => $captcha,
            'captchaInput' => $captchaInput,
        ];
        if (Auth::check()) {
            return redirect('dashboard');
            session(['link' => url()->previous()]);
        }
        return view('auth.login', $data);
    }


    public function visitorRegistration()
    {

        $constants = getConstants();
        $constants = $constants->pluck('value', 'name')->toArray();

        if (isset($constants['CAPTCHA'])) {
            if ($constants['CAPTCHA']) {
                $captchaInput = false;
                if ($constants['CAPTCHA_TYPE'] == TEXT_CAPTCHA) {
                    $captcha = "";
                    $captchaInput = true;
                } else {
                    $captcha = $this->getGoogleCaptcha();
                }
            }
        } else {
            $captcha = false;
            $captchaInput = false;
        }

        $locations = $this->location->getAllLocations();
        $line = $this->line->getAllLine();

        $data = [
            'constants' => $constants,
            'location' => $locations,
            'lineData' => $line,
        ];
        if (Auth::check()) {
            return redirect('dashboard');
            session(['link' => url()->previous()]);
        }
        return view('auth.visitor', $data);
    }

    public function authenticate(Request $request)
    {
        $rules = [
            'username' => 'required',
            'password' => 'required',
            // 'g-recaptcha-response' => 'required'
        ];
        $messages = [
            'username.required' => 'Please enter your username!',
            'password.required' => 'Please enter your password',
            // 'g-recaptcha-response.required' => 'Please verify you are not a robot.',
        ];
        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $agent = new Agent();

        $browser = $agent->browser();

        $platform = $agent->platform();

        $device = $agent->device();

        $ip = $request->ip();
        $locationData = $this->getLocationByIp($ip);

        $cacheKey = 'failed_login_attempts_' . $ip;
        $blockedKey = 'blocked_' . $ip;

        if (Cache::has($blockedKey)) {
            Session::flash('error', 'Too many failed attempts. Try again later.');
            return redirect(url('login'));
        }

        $credentials = $request->only('username', 'password');
        $remember = $request->has('remember');
        $requested_url = session('requested_url');



        if (Auth::attempt($credentials, $remember)) {
            if ($requested_url != null) {
                return redirect($requested_url);
            }
            $request->session()->regenerate();
            $tfa = getTwofactorAuthentication();
            $user = Auth::user();
            // dd($user);

            $userId = Auth::user()->id;

            $firstTimeLogin = $this->users->getFirstLoginUser($userId);

            if ($firstTimeLogin && $firstTimeLogin->first_login) {
                Session::put('first_time_login', true);
                return redirect(admin_url('password/finalreset/form'))->with('remember_token', $firstTimeLogin->remember_token);
            }


            if ($tfa) {
                if ($tfa == 1) {
                    if ($user->is_twoFactor == 1) {
                        try {
                            $user = Auth::user();
                            // dd(   $user);

                            $Twofactorcode = $user->regenerateTwoFactorCode();
// dd( $Twofactorcode);
                            $details = [
                                'two_factor_code' => $Twofactorcode['two_factor_code'],
                                'action_taken_by' => Auth::id(),
                                'users' => $user,
                            ];
                            if ($user->two_factor_type == WHATSAPP) {
                                try {
                                    $this->twoFactor->sentWhatsAppMessage($details);
                                    return redirect(admin_url('verify_two_fa_page'));
                                } catch (Exception $ex) {
                                    return redirect(admin_url('login'));
                                }
                            } else if ($user->two_factor_type == EMAIL) {
                                Mail::to($request->user()->email)->queue(new TwoFactorAuth($details));
                                return redirect(admin_url('verify_two_fa_page'));
                            } else if ($user->two_factor_type == PHONE) {
                                $this->twoFactor->sentSMS($details);
                                return redirect(admin_url('verify_two_fa_page'));
                            }
                            // } else if ($user->two_factor_type = TOTP) {
                            //     // $this->twoFactor->sentTOTP($details);
                            //     $google2fa = new Google2FA();
                            //     $user = $details['users'];
                            //     $secret = $google2fa->generateSecretKey();
                            //     $user->two_factor_code = $secret;
                            //     $user->save();
                            //     $QR_Image = QrCode::size(200)->generate($google2fa->getQRCodeUrl(env('APP_NAME'), $user->email, $secret));
                            //     return view('auth.verify_two_fa_page', compact('QR_Image'));
                            // }
                        } catch (Exception $ex) {
                            report($ex);
                        }
                    }
                }
            }




            if (Carbon::parse($user->last_password_change_date)->diffInDays(Carbon::now()) >= (int) getConstant(PASS_CHANGE_INTERVAL)) {
                Auth::logout();
                Session::flash('error', 'You need to change your Password.');
                return redirect(url('password/forgot'));
            }


            if ($user->status == 0) {
                Auth::logout();
                Session::flash('error', 'Your account is inactive. Please contact the admin.');
                return redirect()->back()->withInput();
            }

            // Reset failed attempts after successful login
            Cache::forget($cacheKey);
            Cache::forget($blockedKey);

            session()->put('locale', $user->language ?: env('APP_LOCALE'));

            $message = 'Login Successfull';
            $mail_content = getUsername(Auth::id()) . 'Login Successfull';
            $login_id = Auth::id();
            $emails = getUseremail($login_id);

            $details = ([
                'title' => 'Login Successfull',
                'message' => $message,
                'browser' => $browser,
                'platform' => $platform,
                'device' => $device,
                'locationData' => $locationData,
                'ip' => $ip,
                'mail_content' => $mail_content,
                'action_taken_by' => Auth::id(),
            ]);

            DB::table('users_login_details')->insert([
                'user_id'    => $user->id,
                'session_id' => session()->getId(),
                'ip_address' => $request->ip(),
                'device'     => $agent->device(),
                'browser'    => $agent->browser(),
                'platform'   => $agent->platform(),
                'created_by' => Auth::id(),
            ]);


            // $emails = array_filter($emails);
            if (!empty($emails)) {
                Mail::to($emails)->queue(new LoginSuccessfullMail($details));
            }

            Session::flash('success', 'Login successfully');
            return redirect()->intended(admin_url('home'));
        }

        $user = User::where('email', $request->email)->first();
        if ($user) {
            $message = 'Invalid Login Attempt';
            $mail_content = getUsername(Auth::id()) . 'Invalid Login';
            $login_id = Auth::id();
            $emails = getUseremail($login_id);

            $details = ([
                'title' => 'Invalid Login Attempt',
                'message' => $message,
                'browser' => $browser,
                'platform' => $platform,
                'device' => $device,
                'locationData' => $locationData,
                'ip' => $ip,
                'mail_content' => $mail_content,
                'action_taken_by' => Auth::id(),
                'attempt_time' => Displaydatetimeformat(Carbon::now()),
            ]);

            $emails = array_filter($emails);
            if (!empty($emails)) {
                Mail::to($emails)->queue(new InvalidLoginMail($details));
            }
        }

        // **Fix: Fetch, increment, and store attempts correctly**
        $attempts = Cache::get($cacheKey, 0) + 1;
        Cache::put($cacheKey, $attempts, now()->addMinutes((int) getConstant(CONTINUES_PASS_INTERVAL)));

        // Debugging
        Log::info("Login failed for IP: {$ip}, Attempts: {$attempts}");

        if ($attempts >= getConstant(INCORRECT_PASS_COUNT)) {

            Cache::put($blockedKey, true, now()->addMinutes((int) getConstant(CONTINUES_PASS_INTERVAL)));
            Session::flash('erroe', 'Too many failed attempts. You are blocked for ' . getConstant(IP_BLOCKING_TIME) . ' minutes.');
            return redirect(url('login'));
        }

        Session::flash('error', 'Invalid credentials. Attempts left: ' . (getConstant(INCORRECT_PASS_COUNT) - $attempts));

        return back()->withErrors([
            'email' => 'Email or Password is incorrect',
        ]);
    }


    private function getLocationByIp($ip)
    {

        $response = Http::get("http://ip-api.com/json/{$ip}");

        if ($response->successful()) {
            return $response->json();
        }

        return null;
    }

    // private function getLocationByIp($ip)
    // {
    //     // Convert IPv6 localhost to IPv4
    //     if ($ip === '::1') {
    //         $ip = '127.0.0.1';
    //     }

    //     // Skip local IPs for geolocation
    //     if ($ip === '127.0.0.1') {
    //         return [
    //             'status' => 'fail',
    //             'message' => 'Localhost IP - Geolocation not available',
    //         ];
    //     }

    //     try {
    //         $response = Http::get("http://ip-api.com/json/{$ip}");

    //         if ($response->successful()) {
    //             return $response->json();
    //         }
    //     } catch (\Exception $e) {
    //         // Log the exception if needed
    //         Log::error("IP geolocation error: " . $e->getMessage());
    //     }

    //     return null;
    // }


    public function logout(Request $request)
    {

        DB::table('users_login_details')->where('session_id', session()->getId())->delete();

        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect(admin_url(''));
    }

    public function forgotPassword()
    {

        return view('auth.passwords.email');
    }

    public function sendOTP(Request $request)
    {

        try {

            $rules = [
                'email' => 'required',
            ];
            $messages = [
                'email.required' => 'Please enter the email',
            ];

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {

                return redirect()->back()->withErrors($validator)->withInput();
            }

            $user = User::where('email', '=', $request->email)->first();
            if ($user == null) {

                Session::flash('error', 'Invalid Email');
                return redirect()->back();
            }

            if ($user->email == null || $user->email == '') {

                Session::flash('error', 'Please contact to the admin');
                return redirect()->back();
            }

            $username    = $user->username;
            $otp         = mt_rand(100000, 999999);
            $email       = $user->email;
            $expire_mins = (int)env('OTP_EXPIRE', 10);

            Cache::put('otp_' . $user->username, $otp, Carbon::now()->addMinutes($expire_mins));


            $user->otp = $otp;
            $user->update();

            $empDetails = [
                'name'     => $user->name,
                'username' => $username,
                'expire'   => $expire_mins,
                'otp'      => $otp
            ];




            DB::table('password_resets')->where('email', $user->email)
                ->delete();

            DB::table('password_resets')->insert([
                'email'      => $user->email,
                'token'      => Str::random(60),
                'created_at' => Carbon::now()
            ]);

            Mail::to($user->email)->queue(new PasswordOTPEmail($empDetails));


            $tokenData = DB::table('password_resets')
                ->where('email', $user->email)
                ->orderBy('created_at', 'Desc')
                ->first();

            $token = $tokenData->token;

            Session::flash('success', 'OTP sent to registered email Address');
            return redirect(admin_url('password/otp'))->with(['token' => $token, 'email' => $user->email]);
        } catch (Exception $ex) {

            Session::flash('error', 'Please try after sometime!');
            return redirect()->back();
        }
    }


    public function resendOTP(Request $request)
    {
        $token = $request->token;
        $tokenData = DB::table('password_resets')->where('token', $token)->first();
        if (!$tokenData) {
            Session::flash('error', 'Access Denied!');
            return redirect()->back();
        }

        $user = User::where('email', $tokenData->email)->first();
        if (!$user) {
            Session::flash('error', 'Invalid Email');
            return redirect()->back();
        }

        $otp = mt_rand(100000, 999999);
        $expire_mins = (int)env('OTP_EXPIRE', 10);

        Cache::put('otp_' . $user->username, $otp, Carbon::now()->addMinutes($expire_mins));
        $user->otp = $otp;
        $user->save();

        $empDetails = [
            'name'     => $user->name,
            'username' => $user->username,
            'expire'   => $expire_mins,
            'otp'      => $otp,
        ];

        Mail::to($user->email)->queue(new PasswordOTPEmail($empDetails));

        Session::flash('success', 'OTP resent to registered email address');
        return redirect(admin_url('password/otp'))->with(['token' => $token, 'email' => $user->email]);
    }





    public function passwordOTP(Request $request)
    {
        $token = Session::get('token');
        $email = Session::get('email');

        if (!$token) {
            Session::flash('error', 'Access Denied!');
            return redirect()->back();
        }

        $expire_mins = (int) env('OTP_EXPIRE', 10);
        $newTime = date("Y-m-d H:i:s", strtotime(date("Y-m-d H:i:s") . " -" . $expire_mins . " minutes"));

        $tokenData = DB::table('password_resets')
            ->where('token', $token)
            ->where('created_at', '>=', $newTime)
            ->first();

        if (!$tokenData) {
            Session::flash('error', 'Page Expired, Please try again');
            return redirect()->back();
        }

        $createdAt = Carbon::parse($tokenData->created_at);
        $remainingMinutes = now()->diffInMinutes($createdAt->addMinutes($expire_mins));
        $data = [
            'email'  => $email,
            'token'  => $token,
            'expire' => $remainingMinutes,
        ];

        // Ensure to pass the $data correctly to the view
        return view('auth.passwords.otp', compact('data'));
    }

    public function passwordOTPSubmit(Request $request)
    {
        $rules = [
            'otp' => 'required',
        ];
        $messages = [
            'otp.required' => 'Please enter the OTP',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {

            return redirect()->back()->withErrors($validator)->withInput();
        }

        $token = $request->token;

        $tokenData = DB::table('password_resets')
            ->where('token', $token)
            ->first();


        if ($tokenData == null) {
            Session::flash('error', 'Page Expired,Please try again');
            return redirect()->back();
        }

        $otp = $request->otp;
        $userCheck = User::where('email', $tokenData->email)->first();


        if ($otp != $userCheck->otp) {

            Session::flash('error', 'Invalid OTP');
            return redirect()->back()->with(['token' => $token, 'email' => $userCheck->email]);
        }

        $username = $userCheck->username;

        if ($userCheck != null && $userCheck != '') {

            $cacheKey = 'otp_' . $username;

            if (!Cache::has($cacheKey)) {
                Session::flash('error', 'OTP expired');

                return redirect(admin_url('password/forgot'));
            }

            $token = encryptId($userCheck->id) . "_" . Str::random(16);

            $userCheck->otp_token = $token;
            $userCheck->update();

            DB::table('password_resets')
                ->where('email', $userCheck->email)
                ->delete();


            return redirect(admin_url('password/finalreset/form'))->with(['otp_token' =>  $token]);
        } else {

            Session::flash('error', 'OTP expired');

            return redirect(admin_url('password/forgot'));
        }
    }


    public function passwordReset(Request $request)
    {
        try {

            if (Session::get('first_time_login')) {
                $token = Str::random(60);
                $user = Auth::user();
                $userId = Auth::id();
                $user->otp_token = $token;
                $this->users->updateOtpToken($userId, $token);
                Session::forget('first_time_login');
                return view('auth.passwords.reset', ['token' => $token]);
            }

            $token = Session::get('otp_token');

            if (empty($token)) {
                Session::flash('error', 'Access Denied!');
                return redirect(admin_url('password/forgot'));
            }

            $expire_mins = 10;
            $userCheck   = User::where('otp_token', $token)->first();

            if (!$userCheck) {
                Session::flash('error', 'Page Expired, Please try again');
                return redirect(admin_url('password/forgot'));
            }

            return view('auth.passwords.reset', ['token' => $token]);
        } catch (Exception $ex) {
            report($ex);
            Session::flash('error', 'Please try after sometimes!');
            return redirect(admin_url('password/forgot'));
        }
    }


    public function passwordResetSubmit(Request $request)
    {

        try {


            $rules = [
                'password'        => 'required|min:8|max:20',
                'password_confirmation' => 'required|same:password',
            ];

            $messages = [
                'password.required'        => 'Password is required.',
                'password.min'             => 'Password must be at least 8 characters.',
                'password.max'             => 'Password must not exceed 20 characters.',
                'password_confirmation.required' => 'Confirm Password is required.',
                'password_confirmation.same'     => 'Confirm Password must match the Password.',
            ];
            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return redirect()->back()->with(['otp_token' => $request->token]);
            }

            $token    = $request->token;
            $password = $request->password;

            $userCheck = User::where('otp_token', $token)->first();

            try {

                if ($userCheck) {

                    $userCheck->password  = Hash::make($password);
                    $userCheck->otp       = null;
                    $userCheck->otp_token = null;
                    $userCheck->password_changed_at = now();

                    $userId = $request->user_id;
                    $firstTimeLogin = $this->users->getFirstLoginUser($userId);

                    if ($firstTimeLogin != null || $firstTimeLogin != '') {
                        $userCheck->first_login = 0;
                    }

                    $userCheck->update();
                    Session::flash('success', 'Successfully password reset');
                    return redirect(admin_url('login'));
                } else {
                    Session::flash('error', 'Please try after sometimes');
                    return redirect(admin_url('login'));
                }
            } catch (Exception $ex) {
                report($ex);
            }
        } catch (Exception $ex) {
            report($ex);
            Session::flash('error', 'Please try after sometimes!');
            return redirect()->back();
        }
    }

    public function showResetForm()
    {
        return view('auth.passwords.reset');
    }

    public function resetPassword(Request $request)
    {
        $rules = [
            'password'        => 'required|min:8|max:20',
            'confirmpassword' => 'required|same:password',
        ];

        $messages = [
            'password.required'        => 'Password is required.',
            'password.min'             => 'Password must be at least 8 characters.',
            'password.max'             => 'Password must not exceed 20 characters.',
            'confirmpassword.required' => 'Confirm Password is required.',
            'confirmpassword.same'     => 'Confirm Password must match the Password.',
        ];
        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {

            return redirect()->back()->with(['otp_token' => $request->token]);
        }
        $user = Auth::user();

        if ($user) {
            $user->password = Hash::make($request->password);
            $user->password_changed_at = now();
            $user->save();
            Session::flash('success', 'Successfully password reset');
            return redirect(admin_url('dashboard'));
        }
        Session::flash('error', 'User not found');
        return redirect()->back()->withErrors(['email' => 'User not found']);
    }

    public function privacypolicy()
    {
        return view('auth.policy');
    }

    // public function verifyTwoFactorCode(Request $request)
    // {
    //     $request->validate([
    //         'two_factor_code' => 'required|numeric',
    //     ]);

    //     if ($request->user()->two_factor_expires_at < Carbon::now()) {
    //         return back()->with('error', 'Time Expired');
    //     }
    //     if ($request->user()->two_factor_code == $request->input('two_factor_code')) {
    //         session()->put('2fa_verified', true);
    //         return redirect()->intended(admin_url('dashboard'));
    //     }


    //     return back()->with('error', 'Invaild Code');
    // }


public function verifyTwoFactorCode(Request $request)
{
    $request->validate([
        'two_factor_code' => 'required|numeric',
    ]);

    $user = $request->user();

    $attempts = session('otp_attempts', 0);

    if ($attempts >= 3) {
        Auth::logout();
        return redirect(admin_url('login'))
            ->with('error', 'Too many invalid attempts. Login again.');
    }

    if ($user->two_factor_expires_at < now()) {
        return back()->with('error', 'OTP expired.');
    }

    if ($user->two_factor_code == $request->two_factor_code) {

        session()->put('2fa_verified', true);

        // clear otp after success
        $user->update([
            'two_factor_code' => null,
            'two_factor_expires_at' => null
        ]);

        session()->forget('otp_attempts');

        return redirect()->intended(admin_url('dashboard'));
    }

    session(['otp_attempts' => $attempts + 1]);

    return back()->with('error', 'Invalid code.');
}
    public function verifyTwoFactorPage(Request $request)
    {
        return view('auth.verify_two_fa_page');
    }

    // public function TwoFactorCodeResend(Request $request)
    // {

    //     $user = $request->user();
    //     $request->user()->regenerateTwoFactorCode();
    //     $details = [
    //         'two_factor_code' => $request->user()->two_factor_code,
    //         'action_taken_by' => Auth::id(),
    //     ];

    //     if ($user->two_factor_type == WHATSAPP) {
    //         try {
    //             $this->twoFactor->sentWhatsAppMessage($details);
    //         } catch (Exception $ex) {
    //             return redirect(admin_url('login'));
    //         }
    //     } else if ($user->two_factor_type == EMAIL) {
    //         Mail::to($request->user()->email)->queue(new TwoFactorAuth($details));
    //     } else if ($user->two_factor_type == PHONE) {
    //         $this->twoFactor->sentSMS($details);
    //     }
    //     return back()->with('success', 'Code Sent Successfully');
    // }
public function TwoFactorCodeResend(Request $request)
{
    if (session()->has('last_otp_time')) {

        $seconds = now()->diffInSeconds(session('last_otp_time'));

        if ($seconds < 30) {
            return back()->with('error', 'Please wait before requesting another OTP.');
        }
    }

    session(['last_otp_time' => now()]);

    $user = $request->user();

    $user->regenerateTwoFactorCode();

    $details = [
        'two_factor_code' => $user->two_factor_code,
        'action_taken_by' => Auth::id(),
    ];

    if ($user->two_factor_type == WHATSAPP) {

        $this->twoFactor->sentWhatsAppMessage($details);

    } elseif ($user->two_factor_type == EMAIL) {

        Mail::to($user->email)->queue(new TwoFactorAuth($details));

    } elseif ($user->two_factor_type == PHONE) {

        $this->twoFactor->sentSMS($details);
    }

    return back()->with('success', 'Code sent successfully.');
}
    public function getGoogleCaptcha()
    {
        $sitekey = DB::table('template_admin_credentials')->where('name', 'RECAPTCHA_SITE_KEY')->first();

        if ($sitekey) {
            $sitekeyValue = decrypt($sitekey->value);
            return '<div class="g-recaptcha" data-sitekey="' . $sitekeyValue . '"></div>';
        } else {
            return '<div class="g-recaptcha" data-sitekey=""></div>';
        }
    }

    public function redirectToKeycloak()
    {
        return Socialite::driver('keycloak')->scopes(['openid'])->redirect();
    }

    public function handleKeycloakCallback()
    {
        try {
            $oidcUser = Socialite::driver('keycloak')->user();
            $email = $oidcUser->getEmail();
            $user = User::where('email', $email)->first();
            if (!$user) {
                Session::flash('error', 'Invalid User');
                return redirect()->route('login')->withErrors(['email' => 'Invalid User.',]);
            }
            Auth::login($user);
            return redirect()->intended(admin_url('home'));
        } catch (Exception $e) {
            Log::error('Keycloak login failed: ' . $e->getMessage());
            Session::flash('error', 'Something went wrong, Please try after sometimes!');
            return redirect()->route('login')->withErrors(['email' => 'Authentication failed. Please try again.',]);
        }
    }

     public function training($fk_employee_id = null, $main_id = null)
    {
        $getEmployeeData = null;

        $ev_id = decryptId($fk_employee_id);
        $id    = decryptId($main_id);

        if (!empty($ev_id) && !empty($id)) {
            $getEmployeeData = DB::table(TRNG_IND_EMP_DETAILS)
                ->where('fk_employee_id', $ev_id)
                ->where('fk_training_id', $id)
                ->where('status', '!=', '0')
                ->first();
        }

        $questions = DB::table(TRNG_ASS_MAS)
            ->where('question_status', '!=', '0')
            ->where('type', 2)
            ->get();

        $total_questions = $getEmployeeData->questions ?? 0;
        $total_correct   = $getEmployeeData->score ?? 0;

        $percentage = $total_questions > 0
            ? round(($total_correct / $total_questions) * 100, 2)
            : 0;

        return view('trng.induction.training', [
            'editData'   => $getEmployeeData,
            'questions'  => $questions,
            'percentage' => $percentage,
            'score'      => $percentage . '% (' . $total_correct . ' Out of ' . $total_questions . ')',
        ]);
    }

    public function saveTraining(Request $request)
    {
        try {
            $data = $this->hse_test->assessment_store();

            $fk_employee_id = $data['fk_employee_id'];
            $tr_id = $data['fk_training_id'];

            Session::flash('success', 'Assessment completed successfully!');

            return redirect(admin_url('trng/login/training/' . (encryptId($fk_employee_id)) . '/' . encryptId($tr_id)));
        } catch (\Exception $ex) {
            dd($ex);
            \Log::error('Assessment Save Error: ' . $ex->getMessage());

            Session::flash('error', 'Something went wrong, Please try again!');

            $fk_employee_id = $data['fk_employee_id'] ?? 0;
            $tr_id = $data['fk_training_id'] ?? 0;

            return redirect(admin_url('trng/login/training/' . (encryptId($fk_employee_id)) . '/' . encryptId($tr_id)));
        }
    }

    public function retest($fk_employee_id = "", $fk_training_id = "")
    {
        try {
            $emp_id = decryptId($fk_employee_id);
            $tr_id  = decryptId($fk_training_id);

            if (!$emp_id || !$tr_id) {
                Session::flash('error', 'Invalid Employee or Training ID!');
                return redirect(admin_url('trng/login/training/' . (encryptId($fk_employee_id)) . '/' . encryptId($tr_id)));
            }

            \DB::table(TRNG_IND_EMP_DETAILS)
                ->where([
                    'fk_training_id' => $tr_id,
                    'fk_employee_id' => $emp_id
                ])
                ->update([
                    'main_status' => 4,
                ]);

            \DB::table(TRNG_TEST_EMP)
                ->where([
                    'fk_training_id' => $tr_id,
                    'fk_employee_id' => $emp_id
                ])
                ->update([
                    'answer_status' => 'N',
                ]);

            Session::flash('success', 'Assessment has been reset. You can retake it now.');
            return redirect(admin_url('trng/login/training/' . (encryptId($emp_id)) . '/' . encryptId($tr_id)));
        } catch (\Exception $ex) {
            \Log::error('Retest Error: ' . $ex->getMessage());
            Session::flash('error', 'Something went wrong. Please try again!');
            return redirect(admin_url('trng/login/training/' . (encryptId($emp_id)) . '/' . encryptId($tr_id)));
        }
    }


    public function download($fk_employee_id = "", $fk_training_id = "")
    {
        $emp_id = decryptId($fk_employee_id);
        $tr_id  = decryptId($fk_training_id);

        $editData = HSEInduction::select('tr_start_date', 'tr_end_date', 'tr_start_time', 'tr_end_time', 'tr_unit_id')
            ->where('tr_auto_id', $tr_id)
            ->where('tr_status', '1')
            ->first();

        if (!$editData) {
            abort(404, "Training not found");
        }

        $terminallogo = public_path('assets/login/logo.png'); // absolute path for PDF

        $empName = InductionEmployee::select('employee_name')
            ->where('id', $emp_id)
            ->where('employee_status', '1')
            ->first();

        if (!$empName) {
            abort(404, "Employee not found");
        }

        $data = [
            'editData' => $editData,
            'empName' => $empName,
            'terminallogo' => $terminallogo,
        ];

        // Compile Blade template into HTML
        $html = view('trng.induction.training_certificate', $data)->render();

        // Initialize mPDF only ONCE
        $mpdf = new \Mpdf\Mpdf();
        $mpdf->setAutoTopMargin = 'stretch';
        $mpdf->SetWatermarkText("NEOEHS", 0.2, 45);
        $mpdf->showWatermarkText = true;
        $mpdf->WriteHTML($html);

        // Create filename
        $currenttime = date('d-m-Y-H-i-s');
        $filename = 'HSE_Induction_Certificate_' . $currenttime . '.pdf';

        // Output PDF as download
        return response()->streamDownload(function () use ($mpdf) {
            $mpdf->Output();
        }, $filename);
    }
}
