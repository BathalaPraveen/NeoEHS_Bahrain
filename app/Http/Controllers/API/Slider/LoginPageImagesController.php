<?php

namespace App\Http\Controllers\API\Slider;

use App\Http\Controllers\Controller;
use App\Models\Admin\LoginPageImages;
use Illuminate\Http\Request;
use Yajra\DataTables\Exceptions\Exception;
use App\Http\Controllers\API\BaseController;

class LoginPageImagesController extends BaseController
{
    private $login_img;

    public function __construct()
    {
        $this->login_img = new LoginPageImages();
    }

    public function View(Request $request)
    {
        try {
            $login_slider_image = $this->login_img->getAllImg();

            if ($login_slider_image != false) {
                foreach ($login_slider_image as &$data) {
                    $data['file_path'] = admin_url('/' . $data['file_path']);
                }
            }

            $login_slider_images = [
                'list' => $login_slider_image,
            ];

            $success = [
                'login_slider_images' => $login_slider_images
            ];

            return $this->sendResponse($success, 'login slider image Details');

        } catch (Exception $ex) {
            report($ex);
        }
    }
}
