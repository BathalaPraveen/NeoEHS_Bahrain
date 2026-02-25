<?php

namespace App\Http\Controllers\Admin;

use App;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin\HomePageImages;
use App\Models\Admin\LoginPageImages;

class SettingsController extends Controller
{
    private $user;
    private $login_img;
    private $homepage_img;

    public function __construct()
    {
        $this->user = new User();
        $this->login_img = new LoginPageImages();
        $this->homepage_img = new HomePageImages();

    }

    public function index(){

        $home_slider_image = $this->homepage_img->getAllImg();
        $login_slider_image = $this->login_img->getAllImg();

        $data = [
            'home_slider_image' => $home_slider_image,
            'login_slider_image' => $login_slider_image

        ];

        return view('admin.settings.setting',$data);
    }

    public function theme_change(Request $request)
    {
        $theme =  $request->theme;

        $user = Auth::user();
        $user->theme = $theme;
        $user->update();

        $response = [
            'success' => 'success',
        ];

        return response()->json($response);
    }

    public function settings(Request $request)
    {
        $constants = getConstants();
        $constants = $constants->pluck('value', 'name')->toArray();
        $id = Auth::id();
        $user = $this->user->find($id);
        $data = [
            'constants' => $constants,
            'user' => $user,
        ];
        return view('admin.settings', $data);
    }


}
