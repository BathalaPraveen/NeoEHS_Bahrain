<?php

namespace App\Http\Controllers\Admin;

use Str;
use Exception;
use App\Models\User;
use App\Jobs\ImportUserJob;
use App\Jobs\SetpasswordJob;
// use DataTables;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

use App\Models\Admin\UserLoginDetails;
use Illuminate\Support\Facades\Session;
use Yajra\DataTables\Facades\DataTables;


class UserLoginDetailsController extends Controller
{

    private $user_log_details;


    public function __construct()
    {

        $this->user_log_details = new UserLoginDetails();
    }


    public function index(Request $request)
    {
        try {
            if (Auth::check()) {
                if ($request->ajax()) {
                    $data = $this->user_log_details->list();

                    $datatables = Datatables::eloquent($data)
                        ->addIndexColumn()
                        ->editColumn('created_at', function ($row) {
                            return Displaydatetimeformat($row->created_at);
                        })
                        ->addColumn('action', function ($row) {
                            return '<a href="javascript:void(0);" data-session_id="' . $row->session_id . '" class="recordDelete" title="Logout">
                                        <i class="fa fa-sign-out-alt text-danger" style="color:#d81821;"></i>
                                    </a>';
                        })

                        ->rawColumns(['action'])
                        ->make(true);

                    return $datatables;
                }
            }

            return view('admin.users_login_details.list');
        } catch (Exception $ex) {
            Log::error("Error in User Login Details: " . $ex->getMessage());
            return response()->json(['status' => 'error', 'msg' => 'An error occurred. Please try again later.'], 500);
        }
    }


    public function logoutDevice(Request $request)
    {
        try {
            $session_id = $request->session_id;

            if (!$session_id) {
                return response()->json(['status' => 'error', 'msg' => 'Invalid session ID.'], 400);
            }

            DB::table('users_login_details')->where('session_id', $session_id)->delete();

            DB::table('sessions')->where('id', $session_id)->delete();

            return response()->json(['status' => 'success', 'msg' => 'Device logged out successfully.']);
        } catch (\Exception $e) {
            Log::error("Logout Error: " . $e->getMessage());
            return response()->json(['status' => 'error', 'msg' => 'An error occurred while logging out the device.'], 500);
        }
    }

    public function logoutFromAllDevices(Request $request)
    {
        try {
            if (!$request->has('user_id')) {
                return response()->json(['status' => 'error', 'msg' => 'User ID is required.'], 400);
            }

            $user_id = decryptId($request->user_id);

            if (!$user_id) {
                return response()->json(['status' => 'error', 'msg' => 'Invalid User ID.'], 400);
            }

            $isCurrentUser = Auth::id() == $user_id;

            DB::table('users_login_details')->where('user_id', $user_id)->delete();
            DB::table('sessions')->where('user_id', $user_id)->delete();

            if ($isCurrentUser) {
                Auth::logout();
                session()->invalidate();
                session()->regenerateToken();
            }

            return response()->json([
                'status' => 'success',
                'msg' => 'Device logged out successfully.',
                'redirect' => $isCurrentUser, 
            ]);

        } catch (\Exception $e) {
            Log::error("Logout from all devices error: " . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'msg' => 'An error occurred while logging out from all devices.'
            ], 500);
        }
    }



    public function AdminlogoutFromAllDevices(Request $request)
    {
        try {
            if (!Auth::check()) {
                return response()->json(['status' => 'error', 'msg' => 'Unauthorized.'], 401);
            }

            $user_id = decryptId($request->login_id);
            
            $isCurrentUser = Auth::id() == $user_id;

            DB::table('users_login_details')->where('user_id', $user_id)->delete();
            DB::table('sessions')->where('user_id', $user_id)->delete();


            if ($isCurrentUser) {
                Auth::logout();
                session()->invalidate();
                session()->regenerateToken();
            }

            return response()->json([
                'status' => 'success',
                'msg' => 'Device logged out successfully.',
                'redirect' => $isCurrentUser, 
            ]);

        } catch (\Exception $e) {
            Log::error("Logout from all devices error: " . $e->getMessage());
            return response()->json(['status' => 'error', 'msg' => 'An error occurred while logging out from all devices.'], 500);
        }
    }
}
