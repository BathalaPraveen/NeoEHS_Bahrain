<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\HasApiTokens;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\FcmToken;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */

    protected $table = USRS;
    protected $primaryKey = 'id';
    protected $fillable = [
        'bu_id',
        'line_id',
        'position_id',
        'name',
        'first_name',
        'last_name',
        'email',
        'role',
        'user_type',
        'emp_id',
        'company_id',
        'location_id',
        'unit_id',
        'department_id',
        'designation_id',
        'emp_type',
        'username',
        'email_verified_at',
        'password',
        'password_changed_at',
        'reporting_manager_id',
        'factory_id',
        'mobile',
        'otp',
        'otp_token',
        'picture',
        'permission_array',
        'permission',
        'profile_image',
        'language',
        'theme',
        'first_login',
        'is_twoFactor',
        'two_factor_type',
        'two_factor_code',
        'two_factor_expires_at',
        'is_captcha',
        'captcha_type',
        'status',
        'trash',
        'remember_token',
        'created_by',
        'updated_by',
    ];


    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function store()
    {
        $request = request();
        // dd($request);
        $uploadpath = '1736416275KPyBziuQg7.png';
        $data = array(
            'name' => $request->emp_name,
            'email' => $request->email,
            'emp_id' => $request->emp_id,
            'username' => $request->emp_id,
            'user_type' => 1,
            'role' => decryptId($request->role),
            'company_id' => decryptId($request->company_id),
            'location_id' => decryptId($request->location_id),
            'unit_id' => decryptId($request->unit_id),
            'department_id' => decryptId($request->department_name),
            'designation_id' => decryptId($request->designation),
            'mobile' => $request->phone_number,
            'profile_image' => $uploadpath,
            'created_by' => Auth::id(),
        );
        // \DB::enableQueryLog();
        $data = $this->create($data);
        // dd(\DB::getQueryLog());

        return $data;
    }


     public function contactorstore()
    {
        $request = request();
        $uploadpath = '1736416275KPyBziuQg7.png';
        $data = array(
            'name' => $request->cont_name,
            'email' => $request->cont_email_id,
            'emp_id' => $request->cont_id,
            'username' => $request->cont_id,
            'role' => ROLE_CONTRACTOR,
            'user_type' => 2,
            'company_id' => decryptId($request->cont_company),
            'location_id' => decryptId($request->cont_location),
            'unit_id' => decryptId($request->cont_unit),
            'department_id' => decryptId($request->cont_dept),
            'mobile' => $request->cont_phone_no,
            'profile_image' => $uploadpath,
            'created_by' => Auth::id(),
        );
        $data = $this->create($data);
        return $data;
    }

     public function contactorUpdate($user_id)
    {
        $request = request();
        $data = array(
            'name' => $request->cont_name,
            'email' => $request->cont_email_id,
            'username' => $request->cont_id,
            'user_type' => 2,
            'role' => ROLE_CONTRACTOR,
            'company_id' => decryptId($request->cont_company),
            'location_id' => decryptId($request->cont_location),
            'unit_id' => decryptId($request->cont_unit),
            'department_id' => decryptId($request->cont_dept),
            'mobile' => $request->cont_phone_no,
            'updated_by' => Auth::id()
        );
        return $this->where('id', $user_id)->update($data);
    }
    public function passwordstore($id)
    {
        $request = request();
        $data = array(
            'password_text' => $request->password,
            'password' => Hash::make($request->password),
        );
        return $this->where('username', $id)->update($data);
    }

    public function activatepassword($id)
    {
        $request = request();
        $data = array(
            'password_text' =>'User@' . $id,
            'password' => Hash::make('User@' . $id),
            'status' => 1,
        );
        return $this->where('username', $id)->update($data);
    }
     public function contractoractivatepassword($id)
    {
        $request = request();
        $contid=$request->id;
        $data = array(
            'password_text' =>'Contractor@' . $contid,
            'password' => Hash::make('Contractor@' . $contid),
            'status' => 1,
        );
        return $this->where('id', $id)->update($data);
    }
       public function contractorpasswordupdate($id)
    {
        $request = request();
        $data = array(
            'password_text' => $request->password,
            'password' => Hash::make($request->password),
        );
        return $this->where('id', $id)->update($data);
    }

    public function getFirstLoginUser($user_id)
    {
        try {
            return $this->where('first_login', 1)->where('id', $user_id)->first();
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function userUpdate($id)
    {
        $request = request();
        $data = array(
            'name' => $request->emp_name,
            'email' => $request->email,
            'username' => $request->emp_id,
            'user_type' => 1,
            'role' => decryptId($request->role),
            'company_id' => decryptId($request->company),
            'location_id' => decryptId($request->location),
            'unit_id' => decryptId($request->unit),
            'department_id' => decryptId($request->department),
            'designation_id' => decryptId($request->designation),
            'mobile' => $request->phone_number,
            'updated_by' => Auth::id()
        );
        return $this->where('id', $id)->update($data);
    }
    public function deleterecord($id)
    {
        $update_data = array(
            'status' => 0,
            'trash' => 'YES',
        );
        return $this->where('id', $id)->update($update_data);
    }

 public function userActivate($id)
    {
        $update_data = array(
            'status' => 0,
        );
        return $this->where('emp_id', $id)->update($update_data);
    }
    public function ContractorDeActivate($id)
    {
        $update_data = array(
            'status' => 0,
        );
        return $this->where('id', $id)->update($update_data);
    }
    public function selectOne($id)
    {
        $data = $this->select(USRS . '.*', COMP . '.company_name', DEPT . '.department_name', UNT . '.unit_name', USR_ROLE . '.role_name', LOC . '.location_name', DES . '.designation_name')
            ->leftJoin(COMP,  USRS . '.company_id', '=', COMP . '.id')
            ->leftJoin(DEPT,  USRS . '.department_id', '=', DEPT . '.id')
            ->leftJoin(UNT,  USRS . '.unit_id', '=', UNT . '.id')
            ->leftJoin(LOC,  USRS . '.location_id', '=', LOC . '.id')
            ->leftJoin(USR_ROLE,  USRS . '.role', '=', USR_ROLE . '.id')
            ->leftJoin(DES,  USRS . '.designation_id', '=', DES . '.id')
            ->where(USRS . '.id', $id)
            ->first();
        return $data;
    }
        public function regenerateTwoFactorCode()
{
    $this->two_factor_code = rand(100000, 999999);
    $this->two_factor_expires_at = now()->addMinutes(10);

    $this->save();

    return [
        'two_factor_code' => $this->two_factor_code
    ];
}
    public function fcmTokens()
    {
        return $this->hasMany(FcmToken::class);
    }
}
