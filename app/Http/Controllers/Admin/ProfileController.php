<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
class ProfileController extends Controller
{
    public function index(){

        return view('admin.profile_settings.profile');
    }

public function updateTwoFactor(Request $request)
{
    $user = Auth::user();

    $user->is_twoFactor = $request->is_twoFactor;

    $user->save();

    return back()->with('success','Two Factor Authentication updated');
}
}
