<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Admin\Employee;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use App\Models\Admin\EmployeeFieldname;
use Illuminate\Support\Facades\Session;
use App\Models\Admin\EmployeeFieldValue;

class AuthController extends Controller
{

    protected function getDepartmentId($name)
    {
        if (empty($name)) return null;

        $record = DB::table('master_department_management')
            ->where('department_name', $name)->first();

        return $record ? $record->id : DB::table('master_department_management')
            ->insertGetId([
                'department_auto_id' => getsequence('department'),
                'department_name' => $name,
                'created_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
    }

    protected function getDivisionId($name)
    {
        if (empty($name)) return null;

        $record = DB::table('master_division_management')
            ->where('division_name', $name)->first();

        return $record ? $record->id : DB::table('master_division_management')
            ->insertGetId([
                'division_auto_id' => getsequence('division'),
                'division_name' => $name,
                'created_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
    }

    protected function getPositionId($name)
    {
        if (empty($name)) return null;

        $record = DB::table('master_position')
            ->where('position_name', $name)->first();

        return $record ? $record->id : DB::table('master_position')
            ->insertGetId([
                'position_auto_id' => getsequence('PositionAutoGenId'),
                'position_name' => $name,
                'created_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
    }

    protected function getFieldValueId($fieldKey, $value)
    {
        if (empty($value)) return null;

        // Map field keys to actual field names in your database
        $fieldNameMap = [
            'employee_group'       => 'Employee Group',
            'employee_sub_group'   => 'Employee Sub Group',
            'personal_area'        => 'Personal Area',
            'personal_sub_area'    => 'Personal Sub Area',
            'organizational_unit'  => 'Organizational Unit',
            'group'                => 'Group',
            'unit'                 => 'Unit',
            'sub_unit'             => 'Sub Unit',
            'designation'          => 'Designation',
            'section'              => 'Section',
        ];

        if (!isset($fieldNameMap[$fieldKey])) {
            return null; // Unknown field key
        }

        // Get field name ID
        $fieldNameRecord = EmployeeFieldname::where('field_name', $fieldNameMap[$fieldKey])
            ->where('status', 1)
            ->first();

        if (!$fieldNameRecord) return null;

        // Get field value ID
        $fieldValue = EmployeeFieldValue::where('field_name_id', $fieldNameRecord->id)
            ->where('field_value', $value)
            ->where('status', 1)
            ->first();

        return $fieldValue->id ?? null;
    }

    protected function determineBuId(?int $personalAreaId): int
    {
        return match ($personalAreaId) {
            13 => RAPID_RAIL,
            14 => RAPID_BUS,
            default => PMB
        };
    }

    // STEP 1 — Redirect to PESSO (Keycloak)
    public function redirectToKeycloak()
    {
        $baseUrl = rtrim(env('KEYCLOAK_BASE_URL'), '/');
        $realm = env('KEYCLOAK_REALM');
        $clientId = env('KEYCLOAK_CLIENT_ID');
        $redirectUri = urlencode(env('KEYCLOAK_REDIRECT_URI'));

        $authUrl = "{$baseUrl}/realms/{$realm}/protocol/openid-connect/auth"
            . "?client_id={$clientId}"
            . "&redirect_uri={$redirectUri}"
            . "&response_type=code"
            . "&scope=openid email profile";

        return redirect()->away($authUrl);
    }

    // STEP 2 — Handle the callback from PESSO
    public function handleKeycloakCallback(Request $request)
    {
        try {
            $code = $request->get('code');

            if (!$code) {
                throw new \Exception('Authorization code missing from callback.');
            }

            // Exchange code for JWT token (BACKEND CALL)
            $tokenUrl = rtrim(env('KEYCLOAK_BASE_URL'), '/') .
                '/realms/' . env('KEYCLOAK_REALM') .
                '/protocol/openid-connect/token';

            $response = Http::asForm()->post($tokenUrl, [
                'client_id' => env('KEYCLOAK_CLIENT_ID'),
                'client_secret' => env('KEYCLOAK_CLIENT_SECRET'),
                'grant_type' => 'authorization_code',
                'redirect_uri' => env('KEYCLOAK_REDIRECT_URI'),
                'code' => $code,
            ]);

            if ($response->failed()) {
                Log::error('Keycloak token exchange failed: ' . $response->body());
                throw new \Exception('Token exchange failed.');
            }

            $tokens = $response->json();

            // STEP 3 — Extract user info (JWT decoding)
            $jwtParts = explode('.', $tokens['access_token']);
            $payload = json_decode(base64_decode($jwtParts[1]), true);

            $email = $payload['email'][1] ?? null;
            $preferred_username = $payload['preferred_username'] ?? null;

            if (!$email) {
                throw new \Exception('Email not found in JWT payload.');
            }

            // STEP 4 — Backend Validation (your DB)
            $user = User::where('emp_id', $preferred_username)->first();
            $user_email = User::where('email', $email)->first();

            // dd($email, $preferred_username,$user,$payload);

            if (!$user) {
                // Session::flash('error', 'User not found in local DB');
                // return redirect()->route('login');

                //user table add

                $personalAreaId = $this->getFieldValueId('personal_area', $payload['personal_area'] ?? null);

                $userData = [
                    'emp_id'     => $preferred_username,
                    'name'       => $payload['name'] ?? null,
                    'first_name' => $payload['name'] ?? null,
                    'username'   => $preferred_username,
                    'email'      => $email,
                    'mobile'     => $payload['mobile_no'] ?? null,
                    'user_type'  => 1,
                    'bu_id'      => $this->determineBuId($personalAreaId),
                    'position_id' => $this->getPositionId($payload['position'] ?? null),
                    'department' => $this->getDepartmentId($payload['department'] ?? null),
                    'designation' => $this->getFieldValueId('designation', $payload['job_designation'] ?? null),
                    'status'     => 1,
                    'trash'      => 'NO',
                    'created_at' => now(),
                    'updated_at' => now(),
                    'created_by' => 1,
                    'role'       => '3,4',
                    'password'   => Hash::make($preferred_username . "@12345"),
                ];

                $userstore = User::create($userData);


                //employee table add

                $employeeData = [
                    'emp_id'              => $preferred_username,
                    'login_id'            => $userstore->id,
                    'name'                => $payload['name'] ?? null,
                    'phone_number'        => $payload['mobile_no'] ?? null,
                    'email'               => $email,
                    'entry_date'          => $payload['entry_date'] ?? null,
                    'leaving_date'        => null,
                    'seniority_date'      => $payload['seniority_date'] ?? null,
                    'job_grade'           => $payload['job_grade'] ?? null,

                    'organizational_id'   => $payload['organizational_unit_id'] ?? null,
                    'department_id'       => $this->getDepartmentId($payload['department'] ?? null),
                    'division_id'         => $this->getDivisionId($payload['division'] ?? null),
                    'position_id'         => $this->getPositionId($payload['position'] ?? null),

                    // Dynamic lookup fields
                    'employee_group'      => $this->getFieldValueId('employee_group', $payload['employee_group'] ?? null),
                    'employee_sub_group'  => $this->getFieldValueId('employee_sub_group', $payload['employee_subgroup'] ?? null),
                    'personal_area'       => $this->getFieldValueId('personal_area', $payload['personal_area'] ?? null),
                    'personal_sub_area'   => $this->getFieldValueId('personal_sub_area', $payload['personal_subarea'] ?? null),
                    'organizational_unit' => $this->getFieldValueId('organizational_unit', $payload['organizational_unit'] ?? null),
                    'group'               => $this->getFieldValueId('group', $payload['group'] ?? null),
                    'unit'                => $this->getFieldValueId('unit', $payload['unit'] ?? null),
                    'sub_unit'            => $this->getFieldValueId('sub_unit', $payload['sub_unit'] ?? null),
                    'designation'         => $this->getFieldValueId('designation', $payload['job_designation'] ?? null),
                    'section'             => $this->getFieldValueId('section', $payload['section'] ?? null),

                    'status'              => 1,
                    'user_role'           => '3,4',
                    'created_at'          => now(),
                    'created_by'          => 1,
                ];

                Employee::create($employeeData);

                Session::flash('success', 'User created successfully!');
                return redirect()->intended(admin_url('home'));
            }

            // STEP 5 — Login the user into Laravel
            Auth::login($user);

            // Optionally store token in session
            session([
                'keycloak_access_token' => $tokens['access_token'],
                'keycloak_refresh_token' => $tokens['refresh_token'],
                'keycloak_expires_in' => $tokens['expires_in'],
            ]);

            // STEP 6 — Redirect to home page
            // return redirect()->intended('/home');
            return redirect()->intended(admin_url('home'));
        } catch (\Exception $e) {
            report($e);
            Log::error('Keycloak Callback Error: ' . $e->getMessage());
            Session::flash('error', 'SSO Authentication failed: ' . $e->getMessage());
            return redirect()->route('login');
        }
    }

    // STEP 7 — Logout
    public function logout()
    {
        $logoutUrl = rtrim(env('KEYCLOAK_BASE_URL'), '/') .
            '/realms/' . env('KEYCLOAK_REALM') .
            '/protocol/openid-connect/logout?' . http_build_query([
                'post_logout_redirect_uri' => url('/login'),
                'client_id' => env('KEYCLOAK_CLIENT_ID'),
            ]);

        Auth::logout();
        Session::flush();

        return redirect()->away($logoutUrl);
    }
}
