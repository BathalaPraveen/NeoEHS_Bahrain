<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Admin\LoginPageImages;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Exceptions\Exception;

class LoginPageImagesController extends Controller
{

    private $login_img;

    public function __construct()
    {
        $this->login_img = new LoginPageImages();
    }


    public function edit(){

        $login_slider_image = $this->login_img->getAllImg();

        $data = [
            'login_slider_image' => $login_slider_image
        ];

        return view('admin.login_slider.edit',$data);
    }

    public function store(){

        $this->login_img->store();
    }

    public function update(Request $request){

        $id = $request->id;
        $this->login_img->updates($id);
        return redirect()->back();
    }

    public function Delete(Request $request)
    {
        try {
            $id = decryptId($request->id);

            $this->login_img->deleterecord($id);

            return response()->json(['status' => 'success', 'msg' => 'Login Slider Image was deleted successfully'], 200);
        } catch (Exception $ex) {

            return response()->json(['status' => 'error', 'msg' => 'Please try after some time'], 406);
        }
    }
}
