<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Admin\HomePageImages;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Exceptions\Exception;


class HomePageImageController extends Controller
{
    private $homepage_img;

    public function __construct()
    {
        $this->homepage_img = new HomePageImages();
    }

    public function index()
    {
        return view('admin.home_slider.home');
    }
    public function edit()
    {

        $home_slider_image = $this->homepage_img->getAllImg();

        $data = [
            'home_slider_image' => $home_slider_image
        ];

        return view('admin.home_slider.edit', $data);
    }

    public function store()
    {

        $this->homepage_img->store();
    }

    public function update(Request $request)
    {

        $id = $request->id;
        $this->homepage_img->updates($id);
        return redirect()->back();
    }

    public function Delete(Request $request)
    {
        try {
            $id = decryptId($request->id);

            $this->homepage_img->deleterecord($id);

            return response()->json(['status' => 'success', 'msg' => 'Home Slider Image was deleted successfully'], 200);
        } catch (Exception $ex) {

            return response()->json(['status' => 'error', 'msg' => 'Please try after some time'], 406);
        }
    }
}
