<?php

namespace App\Http\Controllers\Admin;

use DB;

use Exception;
use Carbon\Carbon;
use App\Models\User;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\Admin\Dashboard;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\Admin\ChangepasswordMail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class AdminController extends Controller
{




    private $dashboard;

    // public function __construct()
    // {
    //     $this->dashboard = new Dashboard();
    // }


    public function index()
    {
        if (Auth::check()) {
            $user = Auth::user();
            $data = [];
            if ((in_array(ROLE_SUPERADMIN, getUserRoleId(Auth::id())) || in_array(ROLE_ADMIN, getUserRoleId(Auth::id())))) {
                // $masterLink = [
                //     [
                //         'link' => 'company/list',
                //         'name' => 'Company',
                //         'count' => gettotalCount('company'),
                //         'icon' => 'bx bx-message-square-detail',
                //         'icon_color' => 'text-primary',
                //     ],
                //     [
                //         'link' => 'location/list',
                //         'name' => 'Location',
                //         'count' => gettotalCount('location'),
                //         'icon' => 'bx bx-message-square-detail',
                //         'icon_color' => 'text-primary',
                //     ],
                //     [
                //         'link' => 'unit/list',
                //         'name' => 'Unit',
                //         'count' => gettotalCount('unit'),
                //         'icon' => 'bx bx-message-square-detail',
                //         'icon_color' => 'text-primary',
                //     ],

                //     [
                //         'link' => 'department/list',
                //         'name' => 'Department',
                //         'count' => gettotalCount('department'),
                //         'icon' => 'bx bx-message-square-detail',
                //         'icon_color' => 'text-primary',
                //     ],


                //     [
                //         'link' => 'employee/list',
                //         'name' => 'Employees',
                //         'count' => gettotalCount('employee'),
                //         'icon' => 'bx bx-message-square-detail',
                //         'icon_color' => 'text-primary',
                //     ],

                //     [
                //         'link' => 'work/list',
                //         'name' => 'Workers',
                //         'count' => gettotalCount('work'),
                //         'icon' => 'bx bx-message-square-detail',
                //         'icon_color' => 'text-primary',
                //     ],

                // ];

                // $data = [
                //     'masterLink' => $masterLink,
                // ];
            }
            return view('admin.dashboard', $data);
        }
    }


    public function profileView()
    {
        $id = Auth::user()->id;
        $page_data['user_detail'] = Auth::user();
        $page_data['country_detail'] = Auth::user();
        return view('admin.user_profile', $page_data);
    }

    public function profileUpdate(Request $request)
    {
        try {
            $id = Auth::id();

            $file = $request->file('profile_image');
            if ($file != null) {
                $uploadpath = 'uploads/profile';
                $filenewname = time() . Str::random('10') . '.' . $file->getClientOriginalExtension();
                $fileName = $file->getClientOriginalName();
                $fileSize = $file->getSize();
                $fileMimetype = $file->getMimeType();
                $fileExt = $file->getClientOriginalExtension();
                $file->move($uploadpath, $filenewname);
                $update_data['profile_image'] = $filenewname;

                User::where('id', $id)->update($update_data);
            }



            Session::flash('success', 'User profile is updated successfully!');
            return redirect(admin_url('profile'));
        } catch (Exception $ex) {

            return "Error";
        }
    }
    public function Update(Request $request)
    {
        try {
            $id = Auth::id();
            $request->validate([
                'name' => 'required',
                'email' => 'required|email',
                'phone' => 'required',
            ]);
            $update_data = array(
                'name' => $request->name,
                'first_name' => $request->name,
                'last_name' => $request->last_name,
                'email' => $request->email,
                'mobile' => $request->phone,
                'updated_by' => Auth::id()
            );

            User::where('id', $id)->update($update_data);
            Session::flash('success', 'User profile is updated successfully!');
            return redirect(admin_url('profile'));
        } catch (Exception $ex) {
            return "Error";
        }
    }
    public function changeProfilePassword(Request $request)
    {
        try {

            $user = Auth::user();

            if (Auth::attempt(array('email' => Auth::user()->email, 'password' => $request->current_password))) {

                if ($request->new_password != null && $request->new_password_confirmation != null) {
                    if ($request->new_password == $request->new_password_confirmation) {
                        $new_password = $request->new_password;
                        $user->password = Hash::make($new_password);
                        $user->save();

                        $users_mail_id = Auth::user()->email;
                        $new_password = $request->new_password;

                        $details = [
                            'title' => 'This is our New Password ',
                            'user_name' => $users_mail_id,
                            'password' => $new_password,
                            'reset_at' => Carbon::now(),
                            'web_link' => 'login/'

                        ];
                        Mail::to($users_mail_id)->queue(new ChangepasswordMail($details));

                        Session::flash('success', 'Password updated successfully!');
                    } else {
                        Session::flash('error', 'Password missmatch!');
                    }
                }
            } else {
                Session::flash('error', 'Invalid old password');
            }

            return redirect(admin_url('profile'));
        } catch (Exception $ex) {
                Session::flash('error', 'Please try after sometimes!');
            return redirect()->back();
        }
    }
}
