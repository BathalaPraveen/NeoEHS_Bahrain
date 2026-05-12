<?php

namespace App\Http\Controllers\API;

use Carbon\Carbon;
use App\Models\User;
use Illuminate\Support\Str;
use Jenssegers\Agent\Agent;
use App\Models\Notification;
use Illuminate\Http\Request;
use App\Mail\InvalidLoginMail;
use App\Models\NotificationLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\API\BaseController as BaseController;
use App\Mail\PasswordOTPEmail;

class LoginController  extends BaseController
{
    /**
     * Login api
     *
     * @return \Illuminate\Http\Response
     */
    // public function login(Request $request): JsonResponse
    // {
    //     $rules = [
    //         'email' => 'required',
    //         'password' => 'required',
    //         'fcm_token' => 'required',
    //     ];

    //     $messages = [
    //         'email.required' => 'Please enter your Employee ID',
    //         'password.required' => 'Please enter your password!',
    //         'fcm_token.required' => 'FCM Token is required!',
    //     ];

    //     $validator = Validator::make($request->all(), $rules, $messages);

    //     if ($validator->fails()) {
    //         return $this->sendError('Validation Error', $validator->errors(), 422);
    //     }

    //     $agent = new Agent();
    //     $browser = $agent->browser();
    //     $platform = $agent->platform();
    //     $device = $agent->device();
    //     $ip = $request->ip();
    //     $locationData = $this->getLocationByIp($ip);

    //     // $credentials = $request->only('username', 'password');



    //     $username = $request->email;
    //     $password = $request->password;
    //     $cacheKey = 'failed_login_attempts_' . $ip;
    //     $blockedKey = 'blocked_' . $ip;

    //     if (Cache::has($blockedKey)) {
    //         return $this->sendError('Too many failed attempts. Try again later.', [], 429);
    //     }

    //     if (Auth::attempt(['username' => $username, 'password' => $password])) {
    //         $user = Auth::user();

    //         // Check user status
    //         if ($user->status == 0) {
    //             Auth::logout();
    //             return $this->sendError('Your account is inactive. Please contact the admin.', [], 403);
    //         }

    //         // Check password change interval
    //         if (Carbon::parse($user->last_password_change_date)->diffInDays(Carbon::now()) >= (int) getConstant(PASS_CHANGE_INTERVAL)) {
    //             Auth::logout();
    //             return $this->sendError('You need to change your password.', [], 403);
    //         }

    //         // Handle FCM token saving
    //         $token = $request->fcm_token;
    //         $deviceType = $request->device_type ?? 'android';
    //         $user->fcmTokens()->create([
    //             'token' => $token,
    //             'device_type' => $deviceType,
    //         ]);

    //         // Create API token
    //         $success['token'] = $user->createToken('mewah')->accessToken;
    //         $success['name'] = $user->name;
    //         $success['username'] = $user->username;

    //         // Store login details
    //         DB::table('users_login_details')->insert([
    //             'user_id'    => $user->id,
    //             'session_id' => session()->getId(),
    //             'ip_address' => $ip,
    //             'device'     => $device,
    //             'browser'    => $browser,
    //             'platform'   => $platform,
    //             'created_by' => $user->id,
    //         ]);

    //         // Reset failed login attempts
    //         Cache::forget($cacheKey);
    //         Cache::forget($blockedKey);

    //         return $this->sendResponse($success, 'User logged in successfully.');
    //     } else {
    //         // Log invalid attempt
    //         $user = User::where('username', $request->username)->first();
    //         if ($user) {
    //             $details = [
    //                 'title' => 'Invalid Login Attempt',
    //                 'message' => 'Invalid login credentials.',
    //                 'browser' => $browser,
    //                 'platform' => $platform,
    //                 'device' => $device,
    //                 'locationData' => $locationData,
    //                 'ip' => $ip,
    //                 'attempt_time' => Displaydatetimeformat(Carbon::now()),
    //                 'action_taken_by' => $user->id,
    //             ];
    //             Mail::to($user->email)->queue(new InvalidLoginMail($details));
    //         }

    //         // Count failed attempts
    //         $attempts = Cache::get($cacheKey, 0) + 1;
    //         Cache::put($cacheKey, $attempts, now()->addMinutes((int) getConstant(CONTINUES_PASS_INTERVAL)));

    //         if ($attempts >= getConstant(INCORRECT_PASS_COUNT)) {
    //             Cache::put($blockedKey, true, now()->addMinutes((int) getConstant(CONTINUES_PASS_INTERVAL)));
    //             return $this->sendError('Too many failed attempts. You are blocked.', [], 429);
    //         }

    //         return $this->sendError('Invalid credentials. Attempts left: ' . (getConstant(INCORRECT_PASS_COUNT) - $attempts), [], 401);
    //     }
    // }

   public function login(Request $request)
{
    try {

        $credentials = [

            'username' => $request->username,

            'password' => $request->password
        ];

        if (!Auth::attempt($credentials)) {

            return response()->json([

                'status' => false,

                'message' => 'Invalid Username or Password'

            ], 401);
        }

        $user = Auth::user();

        /*
        |--------------------------------------------------------------------------
        | CREATE TOKEN
        |--------------------------------------------------------------------------
        */


        $token = $user->createToken('NeoEHS')->accessToken;
        return response()->json([

            'status' => true,

            'message' => 'Login Successfully',

            'token' => $token,

            'user' => [

                'id' => $user->id,

                'username' => $user->username,

                'role' => $user->role,

                'designation_id' => $user->designation_id
            ]

        ]);

    } catch (\Exception $ex) {

        return response()->json([

            'status' => false,

            'message' => $ex->getMessage(),

            'line' => $ex->getLine()

        ], 500);
    }
}
    private function getLocationByIp($ip)
    {

        $response = Http::get("http://ip-api.com/json/{$ip}");

        if ($response->successful()) {
            return $response->json();
        }

        return null;
    }


    public function forgotPassword(Request $request): JsonResponse
    {

        $rules = [
            'email' => 'required',
        ];

        $messages = [
            'email.required' => 'Email ID is required.',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return $this->sendError('Validation Error', $validator->errors(), 422);
        }

        $email = $request->email;
        $userCheck = User::where('email', $email)->first();

        if ($userCheck != null && $userCheck != '') {

            if ($userCheck->email == null || $userCheck->email == '') {
                return $this->sendError('Email id not found, please contact Admin', ['error' => 'Unauthorised'], 406);
            }

            $otp = mt_rand(100000, 999999);
            $email = $userCheck->email;

            $expire_mins = env('OTP_EXPIRE', 10);

            Cache::put('otp_' . $email, $otp, now()->addMinutes($expire_mins));

            $userCheck->otp = $otp;
            $userCheck->update();

            $empDetails = [
                'name'     => $userCheck->name,
                'username' => $userCheck->username,
                'expire'   => $expire_mins,
                'otp'      => $otp
            ];

            Mail::to($userCheck->email)->queue(new PasswordOTPEmail($empDetails));

            // $success = [
            //     'expire' => $expire_mins,
            //     'otp' => $otp
            // ];

            return $this->sendResponse($empDetails, 'OTP Sent to registered email');
        } else {
            return $this->sendError('Invalid email', ['error' => 'Unauthorised'], 406);
        }
    }

    public function passwordOtp(Request $request): JsonResponse
    {

        $rules = [
            'email' => 'required',
            'otp' => 'required',
        ];

        $messages = [
            'email.required' => 'Email ID is required.',
            'otp.required' => 'OTP is required.',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return $this->sendError('Validation Error', $validator->errors(), 422);
        }


        $email = $request->email;
        $otp = $request->otp;
        $userCheck = User::where('email', $email)->where('otp', $otp)->first();

        if ($userCheck != null && $userCheck != '') {

            $cacheKey = 'otp_' . $email;

            if (!Cache::has($cacheKey)) {

                return $this->sendError('OTP Expired', ['error' => 'Unauthorised'], 406);
            }

            $token = Str::random(16);

            $userCheck->otp_token = $token;
            $userCheck->update();

            $success = [
                'token' => $token
            ];

            return $this->sendResponse($success, 'OTP Verified');
        } else {
            return $this->sendError('Invalid OTP', ['error' => 'Unauthorised'], 406);
        }
    }

    public function passwordChange(Request $request): JsonResponse
    {


        $rules = [
            'email' => 'required',
            'token' => 'required',
            'password' => 'required',
        ];

        $messages = [
            'email.required' => 'email is required.',
            'token.required' => 'Token is required.',
            'password.required' => 'Password is required.',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return $this->sendError('Validation Error', $validator->errors(), 422);
        }



        $email = $request->email;
        $token = $request->token;
        $password = $request->password;

        $userCheck = User::where('email', $email)->where('otp_token', $token)->first();

        if ($userCheck != null && $userCheck != '') {

            $userCheck->password = Hash::make($password);
            $userCheck->otp = null;
            $userCheck->otp_token = null;
            $userCheck->update();

            $success = [];

            return $this->sendResponse($success, 'Successfully password changed');
        } else {
            return $this->sendError('Invalid Token', ['error' => 'Unauthorised']);
        }
    }

    public function logout(Request $request): JsonResponse
    {

        $rules = [
            'fcm_token' => 'required',

        ];

        $messages = [
            'fcm_token.required' => 'FCM Token is required.',

        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return $this->sendError('Validation Error', $validator->errors(), 422);
        }

        if (Auth::user()) {

            $user = Auth::user();
            $token = $request->input('fcm_token');

            $user->fcmTokens()->where('token', $token)->delete();

            $request->user()->token()->delete();
            $success = [];

            return $this->sendResponse($success, 'User logout successfully.');
        } else {
            return $this->sendError('Unauthorised.', ['error' => 'Unauthorised'], 401);
        }
    }

    public function userProfile(Request $request): JsonResponse
    {

        if (Auth::user()) {
            $user = Auth::user();

            $company_id = $user->company;

            $company_id = string_to_array($company_id);
            $role_id = string_to_array($user->role);

            foreach ($company_id as $company) {
                $company_name[] = ($company);
            }

            $company_name = array_to_string($company_name);

            $user_array = array(
                'id' => $user->id,
                'username' => $user->username,
                'name' => $user->name,
                'emp_id' => $user->emp_id,
                'email' => $user->email,
                'mobile' => $user->mobile,
                'role_id' => $user->role,
                'role_id_list' => $role_id,
                'role_name' => getUserRoleName($user->id),
                'designation_id' => $user->designation,
                'designation_name' => $user->user_designation_name,
                'company_id' => $user->company,
                'company_name' => $company_name,
                'business_unit_id' => $user->bu_id,
                'business_unit' => getBusinessUnit($user->bu_id),
                'position_id' => $user->position_id,
                'position' => getPosition($user->position_id),
                'division_id' => $user->division,
                'division_name' => $user->divisionInfo?->division_name,
                'department_id' => $user->department,
                'department_name' => getDepartmentname($user->department),
                'profile_image' => url(profileImage(Auth::id()))
            );

            $success = [
                'user_details' => $user_array
            ];

            return $this->sendResponse($success, 'User Details');
        } else {
            return $this->sendError('Unauthorised.', ['error' => 'Unauthorised'], 401);
        }
    }

    public function notification(Request $request): JsonResponse
    {

        try {

            if (Auth::user()) {


                $notification_list_array = Notification::select('*')
                    ->whereRaw("FIND_IN_SET(?, assigned_user) > 0", [Auth::id()]);

                $notification_list_array = $notification_list_array->orderBy('id', 'DESC')->paginate($request->input('per_page', 10));
                $notification_list = $notification_list_array->toArray();

                $userReadCount = NotificationLog::where('user_id', Auth::id())->count();

                $data_array = [];
                foreach ($notification_list_array as $listdata) {
                    $data = [];


                    $message =   json_decode($listdata->mobile_notification);
                    $viewed_user =   string_to_array($listdata->viewed_user);

                    $viewed_status = 0;
                    if (in_array(Auth::id(), $viewed_user)) {
                        $viewed_status = 1;
                    } else {
                        $viewed_status = 0;
                    }


                    $data['id'] = $listdata->id;
                    $data['title'] =  $message->title;
                    $data['message'] = $message->message;
                    $data['icon'] = url($message->icon);
                    $data['time'] = timeago($listdata->created_at);
                    $data['created_at'] = Displaydatetimeformat($listdata->created_at);
                    $data['read_status'] = $viewed_status;
                    $data['module_type'] = isset($listdata->module_type) ? $listdata->module_type : null;
                    $data['module_id'] = isset($message->module_id) ? $message->module_id : null;
                    $data['notification_type'] = isset($listdata->notification_type) ? $listdata->notification_type : null;

                    $data_array[] = $data;
                }

                $notification_details = [
                    'per_page' => $notification_list['per_page'],
                    'current_page' => $notification_list['current_page'],
                    'from' => $notification_list['from'],
                    'to' => $notification_list['to'],
                    'total' => $notification_list['total'],
                    'total_read' => $userReadCount,
                    'total_unread' => $notification_list['total'] - $userReadCount,
                    'total_page' => $notification_list['last_page'],
                    'list' => $data_array,
                ];

                $success = [
                    'notification_details' => $notification_details
                ];

                return $this->sendResponse($success, 'User Notification Details');
            } else {
                return $this->sendError('Unauthorised.', ['error' => 'Unauthorised'], 401);
            }
        } catch (Exception $ex) {

            return $this->sendError('Unauthorised.', ['error' => 'Unauthorised', 'error' =>  $ex]);
        }
    }

    public function notificationUpdate(Request $request): JsonResponse
    {

        $notificationId = $request->notification_id;
        $user_id = Auth::id();


        $notificationCheck = Notification::select('*')
            ->whereRaw("FIND_IN_SET(?, assigned_user) > 0", [$user_id])
            ->where('id', $notificationId)
            ->count();


        $notify_array = array(
            'notification_id' => $notificationId,
            'user_id' => $user_id,
        );

        $viewdCount = NotificationLog::where($notify_array)->count();
        $success = [];


        if ($viewdCount > 0) {

            return $this->sendResponse($success, 'User Notification already viewed');
        }


        if ($notificationCheck == 1) {

            $notification = Notification::select('*')
                ->whereRaw("FIND_IN_SET(?, assigned_user) > 0", [$user_id])
                ->where('id', $notificationId)
                ->first();

            $notification_read_user = [];
            if ($notification->viewed_user == '' || $notification->viewed_user == null) {
                $notification_read_user = [];
            } else {
                $notification_read_user = string_to_array($notification->viewed_user);
            }

            $notification_read_user[] = $user_id;

            $notification->viewed_user = array_to_string($notification_read_user);
            $notification->update();


            NotificationLog::create($notify_array);



            return $this->sendResponse($success, 'User Notification details updated');
        } else {
            return $this->sendError('Unauthorised.', ['error' => 'Unauthorised']);
        }
    }
}
