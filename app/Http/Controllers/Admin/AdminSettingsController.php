<?php

namespace App\Http\Controllers\Admin;

use Exception;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\User as ModelsUser;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx\FunctionPrefix;

class AdminSettingsController extends Controller
{
    private $user;
    public function __construct()
    {
        $this->user = new ModelsUser();
    }
    public function updateSecurity(Request $request)
    {
        $settings = [
            TWO_FACTOR_AUTHENTICATION => $request->tfa,
            PASS_CHANGE_INTERVAL => $request->pass_change_intervel,
            INCORRECT_PASS_COUNT => $request->incorrect_pass_count,
            CONTINUES_PASS_INTERVAL => $request->continues_pass_intervel,
            IP_BLOCKING_TIME => $request->ip_blocking_time,
            CAPTCHA => $request->captcha,
            CAPTCHA_TYPE => $request->captcha_type,
        ];

        $credential_settings = [
            'RECAPTCHA_SITE_KEY' => $request->RECAPTCHA_SITE_KEY,
            'RECAPTCHA_SECRET_KEY' => $request->RECAPTCHA_SECRET_KEY
        ];

        foreach ($credential_settings as $key => $value) {
            $existingRecord = DB::table('template_admin_credentials')
                ->where('name', $key)
                ->first();
            $data = [
                'name' => $key,
                'value' => encrypt($value),
                'updated_at' => Carbon::now(),
            ];

            if ($existingRecord) {
                DB::table('template_admin_credentials')
                    ->where('name', $key)
                    ->update($data);
            } else {
                DB::table('template_admin_credentials')->insert($data);
            }
        }

        $id = Auth::id();
        $this->user->updateTwoFactor($id);

        try {
            foreach ($settings as $key => $value) {
                $existingRecord = DB::table('template_constants')
                    ->where('name', $key)
                    ->first();

                $data = [
                    'name' => $key,
                    'value' => $value,
                    'updated_at' => Carbon::now(),
                ];

                if ($existingRecord) {
                    DB::table('template_constants')
                        ->where('name', $key)
                        ->update($data);
                } else {
                    DB::table('template_constants')->insert($data);
                }
            }
            Session::flash('success', 'Admin Settings updated Successfully!');
            return redirect(admin_url('settings'));
        } catch (Exception $ex) {
            report($ex);
            Session::flash('error', 'Something went wrong!');
            return redirect(admin_url('settings'));
        }
    }
    public function updateAdminSettings(Request $request)
    {
        try{
            $settings = [
                RESEND_OTP_TIME => $request->resend_otp,
            ];

            foreach ($settings as $key => $value) {
                $existingRecord = DB::table('template_constants')
                    ->where('name', $key)
                    ->first();

                $data = [
                    'name' => $key,
                    'value' => $value,
                    'updated_at' => Carbon::now(),
                ];

                if ($existingRecord) {
                    DB::table('template_constants')
                        ->where('name', $key)
                        ->update($data);
                } else {
                    DB::table('template_constants')->insert($data);
                }
            }
            Session::flash('success', 'Admin Settings updated Successfully!');
            return redirect(admin_url('settings'));
        }catch(Exception $ex){
            report($ex);
        }
    }
}
