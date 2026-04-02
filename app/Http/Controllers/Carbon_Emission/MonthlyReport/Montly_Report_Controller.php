<?php

namespace App\Http\Controllers\Carbon_Emission\MonthlyReport;

use App\Models\Carbon_Emission\Masters\Carbon_Sub_Category_Data;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Spatie\SimpleExcel\SimpleExcelWriter;
use Illuminate\Support\Facades\Auth;
use App\Models\Carbon_Emission\Masters\Carbon_Category_Master;
use App\Models\Carbon_Emission\Masters\Carbon_Subcat_Model;
use App\Models\Carbon_Emission\Masters\Carbon_Particular_Model;
use App\Models\Carbon_Emission\Masters\Carbon_Country_Model;
use App\Models\Carbon_Emission\Masters\Carbon_Location_Model;
use App\Models\Carbon_Emission\Masters\Carbon_Uom_Model;
use Illuminate\Http\JsonResponse;
use Shuchkin\SimpleXLSXGen;
use Illuminate\Support\Facades\DB;




use Illuminate\Support\Facades\Session;
use Exception;
use DataTables;

class Montly_Report_Controller extends Controller
{
    private $carbon_subcatdata;
    private $carbon_cat;
    private $Carbon_Subcat;
    private $particular;
    private $carbon_country;
    private $carbon_location;
    private $carbon_uom;


    public function __construct(
        Carbon_Sub_Category_Data $carbon_subcatdata,
        Carbon_Category_Master $carbon_cat,
        Carbon_Subcat_Model $Carbon_Subcat,
        Carbon_Particular_Model $particular,
        Carbon_Country_Model $carbon_country,
        Carbon_Location_Model $carbon_location,
        Carbon_Uom_Model $carbon_uom
    ) {
        $this->carbon_subcatdata = $carbon_subcatdata;
        $this->carbon_cat = $carbon_cat;
        $this->Carbon_Subcat = $Carbon_Subcat;
        $this->particular = $particular;
        $this->carbon_country = $carbon_country;
        $this->carbon_location = $carbon_location;
        $this->carbon_uom = $carbon_uom;
    }
    public function index(Request $request)
    {
        $countryList  = $this->carbon_country->select('id', 'country')->where('status', '1')->get();
        $data = array(
            'countryList' => $countryList,
        );
        return view('carbon_emission.monthly.list', $data);
    }


    public function getstatelocation($country): JsonResponse
    {
        try {
            $id = $country;
            $countryList = $this->carbon_location
                ->select('id', 'location')
                ->where('status', '1')
                ->where('fk_country_id', $id)
                ->get();
            return response()->json([
                'status' => true,
                'countryList' => $countryList
            ]);
        } catch (Exception $error) {
            dd($error);
            report($error);
            return response()->json([
                'status' => false,
                'message' => 'Something went wrong while fetching Location.'
            ], 500);
        }
    }
    public function getscope1data(Request $request)
    {
        try {
            $scope1data = $this->particular->getscope1data();
            return view('carbon_emission.monthly.scope1_report_data', compact('scope1data'))->render();
        } catch (\Exception $error) {
            report($error);
            return response()->json([
                'status' => false,
                'message' => 'Something went wrong while fetching data.'
            ], 500);
        }
    }

    public function generate_report(Request $request)
    {

        try {
            $title = 'Scope 1 Monthly Report';
            $country_id = $request->country;
            $location = $request->location;
            $start_date = $request->start_date;
            $scope1data = $this->particular->generate_report();
            $filters = [
                'country'   => '',
                'location'  => '',
                'fromdate'  => '',
                'enddate'   => '',
                'year'      => $start_date,
                'is_exist'  => false,
            ];

            $country = null;

            if (!empty($country_id)) {
                $country = DB::table(CAR_CONTR_MAS)->where('id', $country_id)->first();
                if ($country) {
                    $filters['country'] = $country->country;
                    $filters['is_exist'] = true;
                }
            }

            if ($location == '' || $location == 'all') {

                $filters['location'] = 'Overall Location';
                $filters['is_exist'] = true;
            } elseif (!empty($location) && $location !== 'none') {
                $loc = DB::table(CAR_LOC_MAS)->where('id', $location)->first();
                if ($loc) {
                    $filters['location'] = $loc->location;
                    $filters['is_exist'] = true;
                }
            }

            if (!empty($start_date) && $start_date != '1') {
                $end_date = $start_date + 1;
                $filters['fromdate'] = '01-04-' . $start_date;
                $filters['enddate'] = '31-03-' . $end_date;
                $filters['is_exist'] = true;
            }

            $excelData = [];

            $excelData[] = [
                '<style bgcolor="#BDD7EE">' . $title . '</style>',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                ''
            ];

            if ($filters['is_exist']) {
                $excelData[] = ['Filter By:'];

                if (!empty($filters['country'])) {
                    $excelData[] = ['Country : ' . $filters['country']];
                }

                if (!empty($filters['location'])) {
                    $excelData[] = ['Location : ' . $filters['location']];
                }

                if (!empty($filters['fromdate'])) {
                    $excelData[] = ['Start Date : ' . $filters['fromdate']];
                }

                if (!empty($filters['enddate'])) {
                    $excelData[] = ['End Date : ' . $filters['enddate']];
                }
            }

            $excelData[] = [' '];

            if (!empty($filters['year']) && ($filters['year'] < 2024)) {
                $excelData[] = ['Note * : Annual Report'];
                $excelData[] = [' '];
            }

            $monthlyTotals = array_fill(1, 12, 0);

            $excelData[] = [
                'PARTICULARS (tCO₂e)',
                'APR',
                'MAY',
                'JUN',
                'JUL',
                'AUG',
                'SEP',
                'OCT',
                'NOV',
                'DEC',
                'JAN',
                'FEB',
                'MAR'
            ];

            if (!empty($scope1data)) {
                foreach ($scope1data as $category => $subcategoryGroup) {

                    $excelData[] = [
                        '<style bgcolor="#BDD7EE">' . $category . '</style>',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        ''
                    ];

                    foreach ($subcategoryGroup as $subcategory => $subcategoryDataGroup) {

                        $excelData[] = [
                            '<style bgcolor="#ED7D31">' . $subcategory . '</style>',
                            '',
                            '',
                            '',
                            '',
                            '',
                            '',
                            '',
                            '',
                            '',
                            '',
                            '',
                            ''
                        ];

                        foreach ($subcategoryDataGroup as $subcategorydata => $particulars) {

                            $excelData[] = [
                                '<style bgcolor="#FCE4D6">' . $subcategorydata . '</style>',
                                '',
                                '',
                                '',
                                '',
                                '',
                                '',
                                '',
                                '',
                                '',
                                '',
                                '',
                                ''
                            ];

                            foreach ($particulars as $particular => $monthsData) {
                                $row = [$particular];

                                for ($month = 4; $month <= 12; $month++) {
                                    $value = $monthsData[$month] ?? 0;
                                    $row[] = round($value, 2);
                                    $monthlyTotals[$month] += $value;
                                }

                                for ($month = 1; $month <= 3; $month++) {
                                    $value = $monthsData[$month] ?? 0;
                                    $row[] = round($value, 2);
                                    $monthlyTotals[$month] += $value;
                                }

                                $excelData[] = $row;
                            }
                        }
                    }
                }

                $totalRow = ['<style bgcolor="#BDD7EE">Total</style>'];

                for ($month = 4; $month <= 12; $month++) {
                    $totalRow[] = '<style bgcolor="#BDD7EE">' . round($monthlyTotals[$month], 2) . '</style>';
                }

                for ($month = 1; $month <= 3; $month++) {
                    $totalRow[] = '<style bgcolor="#BDD7EE">' . round($monthlyTotals[$month], 2) . '</style>';
                }

                $excelData[] = $totalRow;
            } else {
                $excelData[] = ['No Data Found', '-', '-', '-', '-', '-', '-', '-', '-', '-', '-', '-', '-'];
            }

            $currentDateTime = now()->format('Y-m-d_H-i-s');
            $filename = "scope1_report_{$currentDateTime}.xlsx";

            return SimpleXLSXGen::fromArray($excelData)->downloadAs($filename);
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function scope1MonthlyPdf(Request $request)
    {
        try {
            $title = 'Scope 1 Monthly Report';

            $country_id = $request->country;
            $location   = $request->location;
            $start_date = $request->start_date;

            $scope1data = $this->particular->generate_report();

            if (empty($scope1data)) {
                return redirect()->back()->with('error', 'No data found');
            }

            $filters = [
                'country'   => '',
                'location'  => '',
                'fromdate'  => '',
                'enddate'   => '',
                'year'      => $start_date,
                'is_exist'  => false,
            ];

            if (!empty($country_id)) {
                $country = DB::table(CAR_CONTR_MAS)->where('id', $country_id)->first();
                if ($country) {
                    $filters['country'] = $country->country;
                    $filters['is_exist'] = true;
                }
            }

            if ($location == '' || $location == 'all') {
                $filters['location'] = 'Overall Location';
                $filters['is_exist'] = true;
            } elseif (!empty($location) && $location !== 'none') {
                $loc = DB::table(CAR_LOC_MAS)->where('id', $location)->first();
                if ($loc) {
                    $filters['location'] = $loc->location;
                    $filters['is_exist'] = true;
                }
            }

            if (!empty($start_date) && $start_date != '1') {
                $end_date = $start_date + 1;
                $filters['fromdate'] = '01-04-' . $start_date;
                $filters['enddate']  = '31-03-' . $end_date;
                $filters['is_exist'] = true;
            }

            $monthlyTotals = array_fill(1, 12, 0);

            if (!empty($scope1data)) {
                foreach ($scope1data as $category => $subcategoryGroup) {
                    foreach ($subcategoryGroup as $subcategory => $subcategoryDataGroup) {
                        foreach ($subcategoryDataGroup as $subcategorydata => $particulars) {
                            foreach ($particulars as $particular => $monthsData) {
                                for ($month = 1; $month <= 12; $month++) {
                                    $monthlyTotals[$month] += $monthsData[$month] ?? 0;
                                }
                            }
                        }
                    }
                }
            }

            $data = [
                'title'         => $title,
                'scope1data'    => $scope1data,
                'filters'       => $filters,
                'monthlyTotals' => $monthlyTotals,
            ];

            $property = [
                'tempDir' => public_path('pdf/temp/'),
                'mode' => 'utf-8',
                'format' => 'A4-L',
                'margin_left' => 10,
                'margin_right' => 10,
                'margin_top' => 10,
                'margin_bottom' => 10,
            ];

            $mpdf = new \Mpdf\Mpdf($property);
            $mpdf->setAutoTopMargin = 'stretch';
            $mpdf->SetWatermarkText("NEOEHS", 0.2);
            $mpdf->showWatermarkText = true;

            $view = view('carbon_emission.monthly.scope1_monthly_pdf', $data);
            $html = $view->render();

            $mpdf->WriteHTML($html);

            $filename = "Scope1_Monthly_Report_" . now()->format('Ymd_His') . ".pdf";
            return response($mpdf->Output($filename, 'S'))
                ->header('Content-Type', 'application/pdf')
                ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
        } catch (\Exception $ex) {
            report($ex);
            return redirect()->back()->with('error', $ex->getMessage());
        }
    }

    // scope2

    public function scope2list(Request $request)
    {
        $countryList  = $this->carbon_country->select('id', 'country')->where('status', '1')->get();

        $data = array(
            'countryList' => $countryList,
        );
        return view('carbon_emission.monthly.scope2_list', $data);
    }

    public function getscope2data(Request $request)
    {
        try {
            $scope2data = $this->particular->getscope2data();
            return view('carbon_emission.monthly.scope2_report_data', compact('scope2data'))->render();
        } catch (\Exception $error) {
            report($error);
            dd($error);
            return response()->json([
                'status' => false,
                'message' => 'Something went wrong while fetching data.'
            ], 500);
        }
    }

    public function scope2_generate_report(Request $request)
    {

        try {
            $title = 'Scope 2 Monthly Report';
            $country_id = $request->country;
            $location = $request->location;
            $start_date = $request->start_date;
            $scope1data = $this->particular->scope2_generate_report();
            $filters = [
                'country'   => '',
                'location'  => '',
                'fromdate'  => '',
                'enddate'   => '',
                'year'      => $start_date,
                'is_exist'  => false,
            ];

            $country = null;

            if (!empty($country_id)) {
                $country = DB::table(CAR_CONTR_MAS)->where('id', $country_id)->first();
                if ($country) {
                    $filters['country'] = $country->country;
                    $filters['is_exist'] = true;
                }
            }

            if ($location == '' || $location == 'all') {

                $filters['location'] = 'Overall Location';
                $filters['is_exist'] = true;
            } elseif (!empty($location) && $location !== 'none') {
                $loc = DB::table(CAR_LOC_MAS)->where('id', $location)->first();
                if ($loc) {
                    $filters['location'] = $loc->location;
                    $filters['is_exist'] = true;
                }
            }

            if (!empty($start_date) && $start_date != '1') {
                $end_date = $start_date + 1;
                $filters['fromdate'] = '01-04-' . $start_date;
                $filters['enddate'] = '31-03-' . $end_date;
                $filters['is_exist'] = true;
            }

            $excelData = [];

            $excelData[] = [
                '<style bgcolor="#BDD7EE">' . $title . '</style>',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                ''
            ];

            if ($filters['is_exist']) {
                $excelData[] = ['Filter By:'];

                if (!empty($filters['country'])) {
                    $excelData[] = ['Country : ' . $filters['country']];
                }

                if (!empty($filters['location'])) {
                    $excelData[] = ['Location : ' . $filters['location']];
                }

                if (!empty($filters['fromdate'])) {
                    $excelData[] = ['Start Date : ' . $filters['fromdate']];
                }

                if (!empty($filters['enddate'])) {
                    $excelData[] = ['End Date : ' . $filters['enddate']];
                }
            }

            $excelData[] = [' '];

            if (!empty($filters['year']) && ($filters['year'] < 2024)) {
                $excelData[] = ['Note * : Annual Report'];
                $excelData[] = [' '];
            }

            $monthlyTotals = array_fill(1, 12, 0);

            $excelData[] = [
                'PARTICULARS (tCO₂e)',
                'APR',
                'MAY',
                'JUN',
                'JUL',
                'AUG',
                'SEP',
                'OCT',
                'NOV',
                'DEC',
                'JAN',
                'FEB',
                'MAR'
            ];

            if (!empty($scope1data)) {
                foreach ($scope1data as $category => $subcategoryGroup) {

                    $excelData[] = [
                        '<style bgcolor="#BDD7EE">' . $category . '</style>',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        ''
                    ];

                    foreach ($subcategoryGroup as $subcategory => $subcategoryDataGroup) {

                        $excelData[] = [
                            '<style bgcolor="#ED7D31">' . $subcategory . '</style>',
                            '',
                            '',
                            '',
                            '',
                            '',
                            '',
                            '',
                            '',
                            '',
                            '',
                            '',
                            ''
                        ];

                        foreach ($subcategoryDataGroup as $subcategorydata => $particulars) {

                            $excelData[] = [
                                '<style bgcolor="#FCE4D6">' . $subcategorydata . '</style>',
                                '',
                                '',
                                '',
                                '',
                                '',
                                '',
                                '',
                                '',
                                '',
                                '',
                                '',
                                ''
                            ];

                            foreach ($particulars as $particular => $monthsData) {
                                $row = [$particular];

                                for ($month = 4; $month <= 12; $month++) {
                                    $value = $monthsData[$month] ?? 0;
                                    $row[] = round($value, 2);
                                    $monthlyTotals[$month] += $value;
                                }

                                for ($month = 1; $month <= 3; $month++) {
                                    $value = $monthsData[$month] ?? 0;
                                    $row[] = round($value, 2);
                                    $monthlyTotals[$month] += $value;
                                }

                                $excelData[] = $row;
                            }
                        }
                    }
                }

                $totalRow = ['<style bgcolor="#BDD7EE">Total</style>'];

                for ($month = 4; $month <= 12; $month++) {
                    $totalRow[] = '<style bgcolor="#BDD7EE">' . round($monthlyTotals[$month], 2) . '</style>';
                }

                for ($month = 1; $month <= 3; $month++) {
                    $totalRow[] = '<style bgcolor="#BDD7EE">' . round($monthlyTotals[$month], 2) . '</style>';
                }

                $excelData[] = $totalRow;
            } else {
                $excelData[] = ['No Data Found', '-', '-', '-', '-', '-', '-', '-', '-', '-', '-', '-', '-'];
            }

            $currentDateTime = now()->format('Y-m-d_H-i-s');
            $filename = "scope2_report_{$currentDateTime}.xlsx";

            return SimpleXLSXGen::fromArray($excelData)->downloadAs($filename);
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function scope2MonthlyPdf(Request $request)
    {
        try {
            $title = 'Scope 2 Monthly Report';

            $country_id = $request->country;
            $location   = $request->location;
            $start_date = $request->start_date;

            $scope1data = $this->particular->scope2_generate_report();

            if (empty($scope1data)) {
                return redirect()->back()->with('error', 'No data found');
            }

            $filters = [
                'country'   => '',
                'location'  => '',
                'fromdate'  => '',
                'enddate'   => '',
                'year'      => $start_date,
                'is_exist'  => false,
            ];

            if (!empty($country_id)) {
                $country = DB::table(CAR_CONTR_MAS)->where('id', $country_id)->first();
                if ($country) {
                    $filters['country'] = $country->country;
                    $filters['is_exist'] = true;
                }
            }

            if ($location == '' || $location == 'all') {
                $filters['location'] = 'Overall Location';
                $filters['is_exist'] = true;
            } elseif (!empty($location) && $location !== 'none') {
                $loc = DB::table(CAR_LOC_MAS)->where('id', $location)->first();
                if ($loc) {
                    $filters['location'] = $loc->location;
                    $filters['is_exist'] = true;
                }
            }

            if (!empty($start_date) && $start_date != '1') {
                $end_date = $start_date + 1;
                $filters['fromdate'] = '01-04-' . $start_date;
                $filters['enddate']  = '31-03-' . $end_date;
                $filters['is_exist'] = true;
            }

            $monthlyTotals = array_fill(1, 12, 0);

            if (!empty($scope1data)) {
                foreach ($scope1data as $category => $subcategoryGroup) {
                    foreach ($subcategoryGroup as $subcategory => $subcategoryDataGroup) {
                        foreach ($subcategoryDataGroup as $subcategorydata => $particulars) {
                            foreach ($particulars as $particular => $monthsData) {
                                for ($month = 1; $month <= 12; $month++) {
                                    $monthlyTotals[$month] += $monthsData[$month] ?? 0;
                                }
                            }
                        }
                    }
                }
            }

            $data = [
                'title'         => $title,
                'scope1data'    => $scope1data,
                'filters'       => $filters,
                'monthlyTotals' => $monthlyTotals,
            ];

            $property = [
                'tempDir' => public_path('pdf/temp/'),
                'mode' => 'utf-8',
                'format' => 'A4-L',
                'margin_left' => 10,
                'margin_right' => 10,
                'margin_top' => 10,
                'margin_bottom' => 10,
            ];

            $mpdf = new \Mpdf\Mpdf($property);
            $mpdf->setAutoTopMargin = 'stretch';
            $mpdf->SetWatermarkText("NEOEHS", 0.2);
            $mpdf->showWatermarkText = true;

            $view = view('carbon_emission.monthly.scope2_monthly_pdf', $data);
            $html = $view->render();

            $mpdf->WriteHTML($html);

            $filename = "Scope2_Monthly_Report_" . now()->format('Ymd_His') . ".pdf";
            return response($mpdf->Output($filename, 'S'))
                ->header('Content-Type', 'application/pdf')
                ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
        } catch (\Exception $ex) {
            report($ex);
            return redirect()->back()->with('error', $ex->getMessage());
        }
    }


    // scope3

    public function scope3list(Request $request)
    {
        $countryList  = $this->carbon_country->select('id', 'country')->where('status', '1')->get();

        $data = array(
            'countryList' => $countryList,
        );
        return view('carbon_emission.monthly.scope3_list', $data);
    }

    public function getscope3data(Request $request)
    {
        try {
            $scope3data = $this->particular->getscope3data();
            return view('carbon_emission.monthly.scope3_report_data', compact('scope3data'))->render();
        } catch (\Exception $error) {
            report($error);
            dd($error);
            return response()->json([
                'status' => false,
                'message' => 'Something went wrong while fetching data.'
            ], 500);
        }
    }

    public function scope3_generate_report(Request $request)
    {

        try {
            $title = 'Scope 3 Monthly Report';
            $country_id = $request->country;
            $location = $request->location;
            $start_date = $request->start_date;
            $scope1data = $this->particular->scope3_generate_report();
            $filters = [
                'country'   => '',
                'location'  => '',
                'fromdate'  => '',
                'enddate'   => '',
                'year'      => $start_date,
                'is_exist'  => false,
            ];

            $country = null;

            if (!empty($country_id)) {
                $country = DB::table(CAR_CONTR_MAS)->where('id', $country_id)->first();
                if ($country) {
                    $filters['country'] = $country->country;
                    $filters['is_exist'] = true;
                }
            }

            if ($location == '' || $location == 'all') {

                $filters['location'] = 'Overall Location';
                $filters['is_exist'] = true;
            } elseif (!empty($location) && $location !== 'none') {
                $loc = DB::table(CAR_LOC_MAS)->where('id', $location)->first();
                if ($loc) {
                    $filters['location'] = $loc->location;
                    $filters['is_exist'] = true;
                }
            }

            if (!empty($start_date) && $start_date != '1') {
                $end_date = $start_date + 1;
                $filters['fromdate'] = '01-04-' . $start_date;
                $filters['enddate'] = '31-03-' . $end_date;
                $filters['is_exist'] = true;
            }

            $excelData = [];

            $excelData[] = [
                '<style bgcolor="#BDD7EE">' . $title . '</style>',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                ''
            ];

            if ($filters['is_exist']) {
                $excelData[] = ['Filter By:'];

                if (!empty($filters['country'])) {
                    $excelData[] = ['Country : ' . $filters['country']];
                }

                if (!empty($filters['location'])) {
                    $excelData[] = ['Location : ' . $filters['location']];
                }

                if (!empty($filters['fromdate'])) {
                    $excelData[] = ['Start Date : ' . $filters['fromdate']];
                }

                if (!empty($filters['enddate'])) {
                    $excelData[] = ['End Date : ' . $filters['enddate']];
                }
            }

            $excelData[] = [' '];

            if (!empty($filters['year']) && ($filters['year'] < 2024)) {
                $excelData[] = ['Note * : Annual Report'];
                $excelData[] = [' '];
            }

            $monthlyTotals = array_fill(1, 12, 0);

            $excelData[] = [
                'PARTICULARS (tCO₂e)',
                'APR',
                'MAY',
                'JUN',
                'JUL',
                'AUG',
                'SEP',
                'OCT',
                'NOV',
                'DEC',
                'JAN',
                'FEB',
                'MAR'
            ];

            if (!empty($scope1data)) {
                foreach ($scope1data as $category => $subcategoryGroup) {

                    $excelData[] = [
                        '<style bgcolor="#BDD7EE">' . $category . '</style>',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        ''
                    ];

                    foreach ($subcategoryGroup as $subcategory => $subcategoryDataGroup) {

                        $excelData[] = [
                            '<style bgcolor="#ED7D31">' . $subcategory . '</style>',
                            '',
                            '',
                            '',
                            '',
                            '',
                            '',
                            '',
                            '',
                            '',
                            '',
                            '',
                            ''
                        ];

                        foreach ($subcategoryDataGroup as $subcategorydata => $particulars) {

                            $excelData[] = [
                                '<style bgcolor="#FCE4D6">' . $subcategorydata . '</style>',
                                '',
                                '',
                                '',
                                '',
                                '',
                                '',
                                '',
                                '',
                                '',
                                '',
                                '',
                                ''
                            ];

                            foreach ($particulars as $particular => $monthsData) {
                                $row = [$particular];

                                for ($month = 4; $month <= 12; $month++) {
                                    $value = $monthsData[$month] ?? 0;
                                    $row[] = round($value, 2);
                                    $monthlyTotals[$month] += $value;
                                }

                                for ($month = 1; $month <= 3; $month++) {
                                    $value = $monthsData[$month] ?? 0;
                                    $row[] = round($value, 2);
                                    $monthlyTotals[$month] += $value;
                                }

                                $excelData[] = $row;
                            }
                        }
                    }
                }

                $totalRow = ['<style bgcolor="#BDD7EE">Total</style>'];

                for ($month = 4; $month <= 12; $month++) {
                    $totalRow[] = '<style bgcolor="#BDD7EE">' . round($monthlyTotals[$month], 2) . '</style>';
                }

                for ($month = 1; $month <= 3; $month++) {
                    $totalRow[] = '<style bgcolor="#BDD7EE">' . round($monthlyTotals[$month], 2) . '</style>';
                }

                $excelData[] = $totalRow;
            } else {
                $excelData[] = ['No Data Found', '-', '-', '-', '-', '-', '-', '-', '-', '-', '-', '-', '-'];
            }

            $currentDateTime = now()->format('Y-m-d_H-i-s');
            $filename = "scope3_report_{$currentDateTime}.xlsx";

            return SimpleXLSXGen::fromArray($excelData)->downloadAs($filename);
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage()
            ], 500);
        }
    }


    public function scope3MonthlyPdf(Request $request)
    {
        try {
            $title = 'Scope 3 Monthly Report';

            $country_id = $request->country;
            $location   = $request->location;
            $start_date = $request->start_date;

            $scope1data = $this->particular->scope3_generate_report();

            if (empty($scope1data)) {
                return redirect()->back()->with('error', 'No data found');
            }

            $filters = [
                'country'   => '',
                'location'  => '',
                'fromdate'  => '',
                'enddate'   => '',
                'year'      => $start_date,
                'is_exist'  => false,
            ];

            if (!empty($country_id)) {
                $country = DB::table(CAR_CONTR_MAS)->where('id', $country_id)->first();
                if ($country) {
                    $filters['country'] = $country->country;
                    $filters['is_exist'] = true;
                }
            }

            if ($location == '' || $location == 'all') {
                $filters['location'] = 'Overall Location';
                $filters['is_exist'] = true;
            } elseif (!empty($location) && $location !== 'none') {
                $loc = DB::table(CAR_LOC_MAS)->where('id', $location)->first();
                if ($loc) {
                    $filters['location'] = $loc->location;
                    $filters['is_exist'] = true;
                }
            }

            if (!empty($start_date) && $start_date != '1') {
                $end_date = $start_date + 1;
                $filters['fromdate'] = '01-04-' . $start_date;
                $filters['enddate']  = '31-03-' . $end_date;
                $filters['is_exist'] = true;
            }

            $monthlyTotals = array_fill(1, 12, 0);

            if (!empty($scope1data)) {
                foreach ($scope1data as $category => $subcategoryGroup) {
                    foreach ($subcategoryGroup as $subcategory => $subcategoryDataGroup) {
                        foreach ($subcategoryDataGroup as $subcategorydata => $particulars) {
                            foreach ($particulars as $particular => $monthsData) {
                                for ($month = 1; $month <= 12; $month++) {
                                    $monthlyTotals[$month] += $monthsData[$month] ?? 0;
                                }
                            }
                        }
                    }
                }
            }

            $data = [
                'title'         => $title,
                'scope1data'    => $scope1data,
                'filters'       => $filters,
                'monthlyTotals' => $monthlyTotals,
            ];

            $property = [
                'tempDir' => public_path('pdf/temp/'),
                'mode' => 'utf-8',
                'format' => 'A4-L',
                'margin_left' => 10,
                'margin_right' => 10,
                'margin_top' => 10,
                'margin_bottom' => 10,
            ];

            $mpdf = new \Mpdf\Mpdf($property);
            $mpdf->setAutoTopMargin = 'stretch';
            $mpdf->SetWatermarkText("NEOEHS", 0.2);
            $mpdf->showWatermarkText = true;

            $view = view('carbon_emission.monthly.scope3_monthly_pdf', $data);
            $html = $view->render();

            $mpdf->WriteHTML($html);

            $filename = "Scope3_Monthly_Report_" . now()->format('Ymd_His') . ".pdf";
            return response($mpdf->Output($filename, 'S'))
                ->header('Content-Type', 'application/pdf')
                ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
        } catch (\Exception $ex) {
            report($ex);
            return redirect()->back()->with('error', $ex->getMessage());
        }
    }
}
