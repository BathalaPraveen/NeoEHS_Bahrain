<?php

namespace App\Http\Controllers\Carbon_Emission\Emission;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Carbon_Emission\Masters\Carbon_Country_Model;
use App\Models\Carbon_Emission\Carbon_Usage_Model;
use Shuchkin\SimpleXLSXGen;
use Illuminate\Support\Facades\DB;
use Exception;

class EmissionScope1and2and3 extends Controller
{
    private $carbon_country;
    private $carbon_usage;

    public function __construct()
    {
        $this->carbon_country = new Carbon_Country_Model;
        $this->carbon_usage = new Carbon_Usage_Model;
    }

    public function index(Request $request)
    {
        $countryList  = $this->carbon_country->select('id', 'country')->where('status', '1')->get();
        $data = array(
            'countryList' => $countryList,
        );
        return view('carbon_emission.emission.scope1and2and3_list', $data);
    }

    public function getScope1and2and3EmissionIntensityData(Request $request)
    {
        try {
            $reportData = $this->carbon_usage->getScope1and2and3EmissionReport($request);
            return view(
                'carbon_emission.emission.scope1and2and3_report_data',
                compact('reportData')
            )->render();
        } catch (\Exception $error) {
            report($error);
            return response()->json([
                'status' => false,
                'message' => 'Something went wrong while fetching data.'
            ], 500);
        }
    }

    public function getScope1and2and3EmissionIntensityPdf(Request $request)
    {
        try {
            $title = 'Scope 1 and Scope 2 and Scope 3 Emission Intensity Report';

            $reportData = $this->carbon_usage->getScope1and2and3EmissionReport($request);

            if (
                empty($reportData) ||
                (
                    $reportData['net_emission'] == 0 &&
                    $reportData['total_production'] == 0 &&
                    $reportData['intensity'] == 0
                )
            ) {
                return redirect()->back()->with('error', 'No data found ');
            }

            $year = $request->start_date;

            $filters = [
                'country'   => '',
                'location'  => '',
                'fromdate'  => '',
                'enddate'   => '',
                'is_exist'  => false,
            ];

            if (!empty($request->country)) {
                $country = DB::table(CAR_CONTR_MAS)->where('id', $request->country)->first();
                if ($country) {
                    $filters['country'] = $country->country;
                    $filters['is_exist'] = true;
                }
            }

            if ($request->location == '' || $request->location == 'all') {
                $filters['location'] = 'Overall Location';
                $filters['is_exist'] = true;
            } elseif (!empty($request->location)) {
                $loc = DB::table(CAR_LOC_MAS)->where('id', $request->location)->first();
                if ($loc) {
                    $filters['location'] = $loc->location;
                    $filters['is_exist'] = true;
                }
            }

            if (!empty($year) && $year != '1') {
                $filters['fromdate'] = '01-04-' . $year;
                $filters['enddate']  = '31-03-' . ($year + 1);
                $filters['is_exist'] = true;
            }

            $data = [
                'pagetitle'      => $title,
                'reportData' => $reportData,
                'filters'    => $filters,
                'year'       => $year,
            ];

            $property = [
                'tempDir' => public_path('pdf/temp/'),
                'mode' => 'utf-8',
                'format' => 'A4',
                'margin_left' => 5,
                'margin_right' => 5,
                'margin_top' => 5,
                'margin_bottom' => 5,
            ];

            $mpdf = new \Mpdf\Mpdf($property);

            $mpdf->setAutoTopMargin = 'stretch';
            $mpdf->SetWatermarkText("NEOEHS", 0.1);
            $mpdf->showWatermarkText = true;

            $view = view('carbon_emission.emission.scope1and2and3_pdf', $data);
            $html = $view->render();

            $mpdf->WriteHTML($html);

            $filename = "Scope 1 and Scope 2 and Scope 3 Emission Intensity Report.pdf";
            return response($mpdf->Output($filename, 'S'))
                ->header('Content-Type', 'application/pdf')
                ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
        } catch (\Exception $error) {
            report($error);
            return redirect()->back()->with('error', $error->getMessage());
        }
    }

    public function getScope1and2and3EmissionIntensityExcel(Request $request)
    {
        try {
            $title = 'Scope 1 and Scope 2 and Scope 3 Emission Intensity Report';

            $reportData = $this->carbon_usage->getScope1and2and3EmissionReport($request);

            if (
                empty($reportData) ||
                (
                    $reportData['net_emission'] == 0 &&
                    $reportData['total_production'] == 0 &&
                    $reportData['intensity'] == 0
                )
            ) {
                return redirect()->back()->with('error', 'No data found');
            }

            $year = $request->start_date;

            $filters = [
                'country'   => '',
                'location'  => '',
                'fromdate'  => '',
                'enddate'   => '',
                'is_exist'  => false,
            ];

            if (!empty($request->country)) {
                $country = DB::table(CAR_CONTR_MAS)->where('id', $request->country)->first();
                if ($country) {
                    $filters['country'] = $country->country;
                    $filters['is_exist'] = true;
                }
            }

            if ($request->location == '' || $request->location == 'all') {
                $filters['location'] = 'Overall Location';
                $filters['is_exist'] = true;
            } elseif (!empty($request->location)) {
                $loc = DB::table(CAR_LOC_MAS)->where('id', $request->location)->first();
                if ($loc) {
                    $filters['location'] = $loc->location;
                    $filters['is_exist'] = true;
                }
            }

            if (!empty($year) && $year != '1') {
                $filters['fromdate'] = '01-04-' . $year;
                $filters['enddate']  = '31-03-' . ($year + 1);
                $filters['is_exist'] = true;
            }

            $excelData = [];

            $excelData[] = ['<style bgcolor="#BDD7EE">' . $title . '</style>'];

            $excelData[] = [' '];

            if ($filters['is_exist']) {
                $excelData[] = ['Filter By:'];

                if ($filters['country']) {
                    $excelData[] = ['Country : ' . $filters['country']];
                }

                if ($filters['location']) {
                    $excelData[] = ['Location : ' . $filters['location']];
                }

                if ($filters['fromdate']) {
                    $excelData[] = ['Start Date : ' . $filters['fromdate']];
                }

                if ($filters['enddate']) {
                    $excelData[] = ['End Date : ' . $filters['enddate']];
                }
            }

            $excelData[] = [' '];

            $excelData[] = [
                '<style bgcolor="#BDD7EE">Data</style>',
                '<style bgcolor="#BDD7EE">FY ' . $year . ' - ' . ($year + 1) . '</style>'
            ];

            $excelData[] = [
                'Net Emission (t CO₂e)',
                round($reportData['net_emission'], 0)
            ];

            $excelData[] = [
                'Total Production (Units)',
                round($reportData['total_production'], 0)
            ];

            $excelData[] = [
                'Emission Intensity (t CO₂e / unit)',
                round($reportData['intensity'], 2)
            ];

            $filename = "Scope 1 and Scope 2 and Scope 3 Emission Intensity Report.xlsx";

            return SimpleXLSXGen::fromArray($excelData)->downloadAs($filename);
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
