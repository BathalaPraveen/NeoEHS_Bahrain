<?php

namespace App\Http\Controllers\Admin;

use App;

use Auth;
use Exception;
use Mpdf\Mpdf;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class TestController extends Controller
{
    public function index(Request $request)
    {
        dd(Hash::make('asdF@1234567'));
    }

    public function TestPDF(Request $request)
    {
        try {
            $property = [
                'tempDir' => 'public/pdf/temp/',
                'mode' => 'c',
                'format' => 'A3',
                'margin_left' => 5,
                'margin_right' => 5,
                'margin_top' => 5,
            ];

            $mpdf = new \Mpdf\Mpdf($property);
            $mpdf->setAutoTopMargin = 'stretch';

            $view = view('incident');
            $html = $view->render();


            $mpdf->WriteHTML($html);

            $filename = "Incident Car.pdf";
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
            Session::flash('error', 'Something went wrong !');
            return redirect(admin_url('dashboard'));
        }
    }

    public function PreliminaryPDF(Request $request)
    {
        try {
            $property = [
                'tempDir' => 'public/pdf/temp/',
                'mode' => 'c',
                'margin_left' => 10,
                'margin_right' => 10,
                'margin_top' => 10,
            ];

            $mpdf = new Mpdf($property);
            $mpdf->setAutoTopMargin = 'stretch';

            $view = view('preliminary');
            $html = $view->render();


            $mpdf->WriteHTML($html);
            $filename = "Incident Car.pdf";
            $mpdf->Output($filename, 'I');
        } catch (Exception $ex) {
            report($ex);
            Session::flash('error', 'Something went wrong !');
            return redirect(admin_url('dashboard'));
        }
    }

    public function PreliminaryPartPDF(Request $request)
    {
        try {
            $property = [
                'tempDir' => 'public/pdf/temp/',
                'mode' => 'c',
                'format' => 'A4',
                'margin_left' => 10,
                'margin_right' => 10,
                'margin_top' => 10,
            ];

            $mpdf = new Mpdf($property);
            $mpdf->setAutoTopMargin = 'stretch';

            $html = view('preliminary_part')->render();
            $mpdf->WriteHTML($html);

            $pdfContent = $mpdf->Output('', 'S'); // Return content as a string
            return response($pdfContent, 200)
                ->header('Content-Type', 'application/pdf')
                ->header('Content-Disposition', 'inline; filename="Incident Car.pdf"');
        } catch (\Exception $ex) {
            report($ex);
            Session::flash('error', 'Something went wrong!');
            return redirect(admin_url('dashboard'));
        }
    }
}
