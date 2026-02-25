<?php

namespace App\Http\Controllers\API\Slider;

use App\Http\Controllers\Controller;
use App\Models\Admin\HomePageImages;
use Illuminate\Http\Request;
use Yajra\DataTables\Exceptions\Exception;
use App\Http\Controllers\API\BaseController;

class HomePageImageController extends BaseController
{

    private $homepage_img;

    public function __construct()
    {
        $this->homepage_img = new HomePageImages();
    }

    public function View(Request $request)
    {
        try {
            $home_slider_image = $this->homepage_img->getAllImg();

            if ($home_slider_image != false) {
                foreach ($home_slider_image as &$data) {
                    $data['file_path'] = admin_url('/' . $data['file_path']);
                }
            }

            $home_slider_images = [
                'list' => $home_slider_image,
            ];

            $success = [
                'home_slider_images' => $home_slider_images
            ];

            return $this->sendResponse($success, 'home slider image Details');

        } catch (Exception $ex) {
            report($ex);
        }
    }
}
