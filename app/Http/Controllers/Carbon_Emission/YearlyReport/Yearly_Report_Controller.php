<?php

namespace App\Http\Controllers\Carbon_Emission\YearlyReport;

use App\Models\Carbon_Emission\Masters\Carbon_Sub_Category_Data;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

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

class Yearly_Report_Controller extends Controller
{
    private $particular;
    private $carbon_country;
    private $carbon_location;

    public function __construct(

        Carbon_Particular_Model $particular,
        Carbon_Country_Model $carbon_country,
        Carbon_Location_Model $carbon_location,
    ) {
        $this->particular = $particular;
        $this->carbon_country = $carbon_country;
        $this->carbon_location = $carbon_location;
    }

    // scope1
    public function index(Request $request)
    {
        $countryList  = $this->carbon_country->select('id', 'country')->where('status', '1')->get();
        $data = array(
            'countryList' => $countryList,
        );
        return view('carbon_emission.yearly.scope1_list', $data);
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
            $scope1data = $this->particular->overallscope1data();

            $financialYearLabel = $request->start_date . '-' . ($request->start_date + 1);

            return view(
                'carbon_emission.yearly.scope1_report_data',
                compact('scope1data', 'financialYearLabel')
            )->render();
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
            $title = 'Scope 1 Yearly Report';
            $country_id = $request->country;
            $location = $request->location;
            $start_date = $request->start_date;

            $scope1data = $this->particular->overallscope1_generate_report();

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
                $filters['enddate'] = '31-03-' . $end_date;
                $filters['is_exist'] = true;
            }

            $uniqueYears = [];

            if (!empty($scope1data)) {
                foreach ($scope1data as $category => $subcategories) {
                    foreach ($subcategories as $subcategory => $subcategorydatas) {
                        foreach ($subcategorydatas as $subcategorydata => $particulars) {
                            foreach ($particulars as $particular => $yearsData) {
                                foreach ($yearsData as $year => $value) {
                                    if (!empty($year) && $year !== 'Unknown Financial Year' && !in_array($year, $uniqueYears)) {
                                        $uniqueYears[] = $year;
                                    }
                                }
                            }
                        }
                    }
                }
            }

            rsort($uniqueYears);

            if (empty($uniqueYears) && !empty($start_date)) {
                $uniqueYears[] = $start_date . '-' . ($start_date + 1);
            }

            $yearlyTotals = array_fill_keys($uniqueYears, 0);

            $excelData = [];

            $titleRow = ['<style bgcolor="#BDD7EE"><b>' . $title . '</b></style>'];
            for ($i = 0; $i < count($uniqueYears); $i++) {
                $titleRow[] = '<style bgcolor="#BDD7EE"></style>';
            }
            $excelData[] = $titleRow;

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

            $headerRow = ['<style bgcolor="#D9E1F2"><b>PARTICULARS (tCO₂e)</b></style>'];
            $displayYear = $start_date . '-' . ($start_date + 1);

            foreach ($uniqueYears as $year) {
                $headerRow[] = '<style bgcolor="#D9E1F2"><b>FY ' . $displayYear . '</b></style>';
            }
            $excelData[] = $headerRow;

            if (!empty($scope1data)) {
                foreach ($scope1data as $category => $subcategories) {

                    $row = ['<style bgcolor="#BDD7EE"><b>' . $category . '</b></style>'];
                    for ($i = 0; $i < count($uniqueYears); $i++) {
                        $row[] = '<style bgcolor="#BDD7EE"></style>';
                    }
                    $excelData[] = $row;

                    foreach ($subcategories as $subcategory => $subcategorydatas) {

                        $row = ['<style bgcolor="#ED7D31"><b>' . $subcategory . '</b></style>'];
                        for ($i = 0; $i < count($uniqueYears); $i++) {
                            $row[] = '<style bgcolor="#ED7D31"></style>';
                        }
                        $excelData[] = $row;

                        foreach ($subcategorydatas as $subcategorydata => $particulars) {

                            $row = ['<style bgcolor="#d2d8cf"><b>' . $subcategorydata . '</b></style>'];
                            for ($i = 0; $i < count($uniqueYears); $i++) {
                                $row[] = '<style bgcolor="#d2d8cf"></style>';
                            }
                            $excelData[] = $row;

                            foreach ($particulars as $particular => $yearsData) {
                                $row = [$particular];

                                foreach ($uniqueYears as $year) {
                                    $value = round($yearsData[$year] ?? 0, 2);
                                    $row[] = $value;
                                    $yearlyTotals[$year] += $value;
                                }

                                $excelData[] = $row;
                            }
                        }
                    }
                }

                $totalRow = ['<style bgcolor="#BDD7EE"><b>Total</b></style>'];
                foreach ($uniqueYears as $year) {
                    $totalRow[] = '<style bgcolor="#BDD7EE"><b>' . round($yearlyTotals[$year], 2) . '</b></style>';
                }
                $excelData[] = $totalRow;
            } else {
                $noDataRow = ['<style bgcolor="#FCE4D6"><b>No Data Found</b></style>'];
                foreach ($uniqueYears as $year) {
                    $noDataRow[] = '<style bgcolor="#FCE4D6"><b>0.00</b></style>';
                }
                $excelData[] = $noDataRow;

                $totalRow = ['<style bgcolor="#BDD7EE"><b>Total</b></style>'];
                foreach ($uniqueYears as $year) {
                    $totalRow[] = '<style bgcolor="#BDD7EE"><b>0.00</b></style>';
                }
                $excelData[] = $totalRow;
            }

            $currentDateTime = now()->format('Y-m-d_H-i-s');
            $filename = "scope1_yearly_report_{$currentDateTime}.xlsx";

            return SimpleXLSXGen::fromArray($excelData)->downloadAs($filename);
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage()
            ], 500);
        }
    }
    public function scope1YearlyPdf(Request $request)
    {
        try {
            $title = 'Scope 1 Yearly Report';

            $country_id = $request->country;
            $location   = $request->location;
            $start_date = $request->start_date;

            $scope1data = $this->particular->overallscope1_generate_report();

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


            $uniqueYears = [];

            if (!empty($scope1data)) {
                foreach ($scope1data as $category => $subcategories) {
                    foreach ($subcategories as $subcategory => $subcategorydatas) {
                        foreach ($subcategorydatas as $subcategorydata => $particulars) {
                            foreach ($particulars as $particular => $yearsData) {
                                foreach ($yearsData as $year => $value) {
                                    if (!empty($year) && $year !== 'Unknown Financial Year' && !in_array($year, $uniqueYears)) {
                                        $uniqueYears[] = $year;
                                    }
                                }
                            }
                        }
                    }
                }
            }

            rsort($uniqueYears);


            $yearlyTotals = array_fill_keys($uniqueYears, 0);

            foreach ($scope1data as $category => $subcategories) {
                foreach ($subcategories as $subcategory => $subcategorydatas) {
                    foreach ($subcategorydatas as $subcategorydata => $particulars) {
                        foreach ($particulars as $particular => $yearsData) {
                            foreach ($uniqueYears as $year) {
                                $yearlyTotals[$year] += $yearsData[$year] ?? 0;
                            }
                        }
                    }
                }
            }

            $data = [
                'pagetitle' => "Scope 1 Yearly Report",
                'scope1data'   => $scope1data,
                'filters'      => $filters,
                'uniqueYears'  => $uniqueYears,
                'yearlyTotals' => $yearlyTotals,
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

            $view = view('carbon_emission.yearly.scope1_yearly_pdf', $data);
            $html = $view->render();

            $mpdf->WriteHTML($html);

            $filename = "Scope1_Yearly_Report_" . now()->format('Ymd_His') . ".pdf";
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
        return view('carbon_emission.yearly.scope2_list', $data);
    }

    public function getscope2data(Request $request)
    {
        try {
            $financialYearLabel = $request->start_date . '-' . ($request->start_date + 1);
            $scope2data = $this->particular->overallscope2data();
            return view('carbon_emission.yearly.scope2_report_data', compact('scope2data', 'financialYearLabel'))->render();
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
            $title = 'Scope 2 Yearly Report';
            $country_id = $request->country;
            $location = $request->location;
            $start_date = $request->start_date;

            $scope2data = $this->particular->overallscope2_generate_report();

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
                $filters['enddate'] = '31-03-' . $end_date;
                $filters['is_exist'] = true;
            }

            $uniqueYears = [];

            if (!empty($scope2data)) {
                foreach ($scope2data as $category => $subcategories) {
                    foreach ($subcategories as $subcategory => $subcategorydatas) {
                        foreach ($subcategorydatas as $subcategorydata => $particulars) {
                            foreach ($particulars as $particular => $yearsData) {
                                foreach ($yearsData as $year => $value) {
                                    if (!empty($year) && $year !== 'Unknown Financial Year' && !in_array($year, $uniqueYears)) {
                                        $uniqueYears[] = $year;
                                    }
                                }
                            }
                        }
                    }
                }
            }

            rsort($uniqueYears);

            if (empty($uniqueYears) && !empty($start_date)) {
                $uniqueYears[] = $start_date . '-' . ($start_date + 1);
            }

            $yearlyTotals = array_fill_keys($uniqueYears, 0);

            $excelData = [];

            $titleRow = ['<style bgcolor="#BDD7EE"><b>' . $title . '</b></style>'];
            for ($i = 0; $i < count($uniqueYears); $i++) {
                $titleRow[] = '<style bgcolor="#BDD7EE"></style>';
            }
            $excelData[] = $titleRow;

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

            $headerRow = ['<style bgcolor="#D9E1F2"><b>PARTICULARS (tCO₂e)</b></style>'];
            $displayYear = $start_date . '-' . ($start_date + 1);

            foreach ($uniqueYears as $year) {
                $headerRow[] = '<style bgcolor="#D9E1F2"><b>FY ' . $displayYear . '</b></style>';
            }

            $excelData[] = $headerRow;

            if (!empty($scope2data)) {
                foreach ($scope2data as $category => $subcategories) {

                    $row = ['<style bgcolor="#BDD7EE"><b>' . $category . '</b></style>'];
                    for ($i = 0; $i < count($uniqueYears); $i++) {
                        $row[] = '<style bgcolor="#BDD7EE"></style>';
                    }
                    $excelData[] = $row;

                    foreach ($subcategories as $subcategory => $subcategorydatas) {

                        $row = ['<style bgcolor="#ED7D31"><b>' . $subcategory . '</b></style>'];
                        for ($i = 0; $i < count($uniqueYears); $i++) {
                            $row[] = '<style bgcolor="#ED7D31"></style>';
                        }
                        $excelData[] = $row;

                        foreach ($subcategorydatas as $subcategorydata => $particulars) {

                            $row = ['<style bgcolor="#d2d8cf"><b>' . $subcategorydata . '</b></style>'];
                            for ($i = 0; $i < count($uniqueYears); $i++) {
                                $row[] = '<style bgcolor="#d2d8cf"></style>';
                            }
                            $excelData[] = $row;

                            foreach ($particulars as $particular => $yearsData) {
                                $row = [$particular];

                                foreach ($uniqueYears as $year) {
                                    $value = round($yearsData[$year] ?? 0, 2);
                                    $row[] = $value;
                                    $yearlyTotals[$year] += $value;
                                }

                                $excelData[] = $row;
                            }
                        }
                    }
                }

                $totalRow = ['<style bgcolor="#BDD7EE"><b>Total</b></style>'];

                foreach ($uniqueYears as $year) {
                    $totalRow[] = '<style bgcolor="#BDD7EE"><b>' . round($yearlyTotals[$year], 2) . '</b></style>';
                }
                $excelData[] = $totalRow;
            } else {
                $noDataRow = ['<style bgcolor="#FCE4D6"><b>No Data Found</b></style>'];
                foreach ($uniqueYears as $year) {
                    $noDataRow[] = '<style bgcolor="#FCE4D6"><b>0.00</b></style>';
                }
                $excelData[] = $noDataRow;

                $totalRow = ['<style bgcolor="#BDD7EE"><b>Total</b></style>'];
                foreach ($uniqueYears as $year) {
                    $totalRow[] = '<style bgcolor="#BDD7EE"><b>0.00</b></style>';
                }
                $excelData[] = $totalRow;
            }

            $currentDateTime = now()->format('Y-m-d_H-i-s');
            $filename = "scope2_yearly_report_{$currentDateTime}.xlsx";

            return SimpleXLSXGen::fromArray($excelData)->downloadAs($filename);
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function scope2YearlyPdf(Request $request)
    {
        try {
            $title = 'Scope 2 Yearly Report';

            $country_id = $request->country;
            $location   = $request->location;
            $start_date = $request->start_date;

            $scope2data = $this->particular->overallscope2_generate_report();

            if (empty($scope2data)) {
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


            $uniqueYears = [];

            if (!empty($scope2data)) {
                foreach ($scope2data as $category => $subcategories) {
                    foreach ($subcategories as $subcategory => $subcategorydatas) {
                        foreach ($subcategorydatas as $subcategorydata => $particulars) {
                            foreach ($particulars as $particular => $yearsData) {
                                foreach ($yearsData as $year => $value) {
                                    if (!empty($year) && $year !== 'Unknown Financial Year' && !in_array($year, $uniqueYears)) {
                                        $uniqueYears[] = $year;
                                    }
                                }
                            }
                        }
                    }
                }
            }

            rsort($uniqueYears);


            $yearlyTotals = array_fill_keys($uniqueYears, 0);

            foreach ($scope2data as $category => $subcategories) {
                foreach ($subcategories as $subcategory => $subcategorydatas) {
                    foreach ($subcategorydatas as $subcategorydata => $particulars) {
                        foreach ($particulars as $particular => $yearsData) {
                            foreach ($uniqueYears as $year) {
                                $yearlyTotals[$year] += $yearsData[$year] ?? 0;
                            }
                        }
                    }
                }
            }

            $data = [
                'pagetitle' => "Scope 2 Yearly Report",
                'scope2data'   => $scope2data,
                'filters'      => $filters,
                'uniqueYears'  => $uniqueYears,
                'yearlyTotals' => $yearlyTotals,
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

            $view = view('carbon_emission.yearly.scope2_yearly_pdf', $data);
            $html = $view->render();

            $mpdf->WriteHTML($html);

            $filename = "Scope2_Yearly_Report_" . now()->format('Ymd_His') . ".pdf";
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
        return view('carbon_emission.yearly.scope3_list', $data);
    }

    public function getscope3data(Request $request)
    {
        try {
            $scope3data = $this->particular->overallscope3data();
            $financialYearLabel = $request->start_date . '-' . ($request->start_date + 1);

            return view('carbon_emission.yearly.scope3_report_data', compact('scope3data','financialYearLabel'))->render();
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
            $title = 'Scope 3 Yearly Report';
            $country_id = $request->country;
            $location = $request->location;
            $start_date = $request->start_date;

            $scope3data = $this->particular->overallscope3_generate_report();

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
                $filters['enddate'] = '31-03-' . $end_date;
                $filters['is_exist'] = true;
            }

            $uniqueYears = [];

            if (!empty($scope3data)) {
                foreach ($scope3data as $category => $subcategories) {
                    foreach ($subcategories as $subcategory => $subcategorydatas) {
                        foreach ($subcategorydatas as $subcategorydata => $particulars) {
                            foreach ($particulars as $particular => $yearsData) {
                                foreach ($yearsData as $year => $value) {
                                    if (!empty($year) && $year !== 'Unknown Financial Year' && !in_array($year, $uniqueYears)) {
                                        $uniqueYears[] = $year;
                                    }
                                }
                            }
                        }
                    }
                }
            }

            rsort($uniqueYears);

            if (empty($uniqueYears) && !empty($start_date)) {
                $uniqueYears[] = $start_date . '-' . ($start_date + 1);
            }

            $yearlyTotals = array_fill_keys($uniqueYears, 0);

            $excelData = [];

            $titleRow = ['<style bgcolor="#BDD7EE"><b>' . $title . '</b></style>'];
            for ($i = 0; $i < count($uniqueYears); $i++) {
                $titleRow[] = '<style bgcolor="#BDD7EE"></style>';
            }
            $excelData[] = $titleRow;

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

            $headerRow = ['<style bgcolor="#D9E1F2"><b>PARTICULARS (tCO₂e)</b></style>'];
            $displayYear = $start_date . '-' . ($start_date + 1);

            foreach ($uniqueYears as $year) {
                $headerRow[] = '<style bgcolor="#D9E1F2"><b>FY ' . $displayYear . '</b></style>';
            }

            $excelData[] = $headerRow;

            if (!empty($scope3data)) {
                foreach ($scope3data as $category => $subcategories) {

                    $row = ['<style bgcolor="#BDD7EE"><b>' . $category . '</b></style>'];
                    for ($i = 0; $i < count($uniqueYears); $i++) {
                        $row[] = '<style bgcolor="#BDD7EE"></style>';
                    }
                    $excelData[] = $row;

                    foreach ($subcategories as $subcategory => $subcategorydatas) {

                        $row = ['<style bgcolor="#ED7D31"><b>' . $subcategory . '</b></style>'];
                        for ($i = 0; $i < count($uniqueYears); $i++) {
                            $row[] = '<style bgcolor="#ED7D31"></style>';
                        }
                        $excelData[] = $row;

                        foreach ($subcategorydatas as $subcategorydata => $particulars) {

                            $row = ['<style bgcolor="#d2d8cf"><b>' . $subcategorydata . '</b></style>'];
                            for ($i = 0; $i < count($uniqueYears); $i++) {
                                $row[] = '<style bgcolor="#d2d8cf"></style>';
                            }
                            $excelData[] = $row;

                            foreach ($particulars as $particular => $yearsData) {
                                $row = [$particular];

                                foreach ($uniqueYears as $year) {
                                    $value = round($yearsData[$year] ?? 0, 2);
                                    $row[] = $value;
                                    $yearlyTotals[$year] += $value;
                                }

                                $excelData[] = $row;
                            }
                        }
                    }
                }

                $totalRow = ['<style bgcolor="#BDD7EE"><b>Total</b></style>'];
                foreach ($uniqueYears as $year) {
                    $totalRow[] = '<style bgcolor="#BDD7EE"><b>' . round($yearlyTotals[$year], 2) . '</b></style>';
                }
                $excelData[] = $totalRow;
            } else {
                $noDataRow = ['<style bgcolor="#FCE4D6"><b>No Data Found</b></style>'];
                foreach ($uniqueYears as $year) {
                    $noDataRow[] = '<style bgcolor="#FCE4D6"><b>0.00</b></style>';
                }
                $excelData[] = $noDataRow;

                $totalRow = ['<style bgcolor="#BDD7EE"><b>Total</b></style>'];
                foreach ($uniqueYears as $year) {
                    $totalRow[] = '<style bgcolor="#BDD7EE"><b>0.00</b></style>';
                }
                $excelData[] = $totalRow;
            }

            $currentDateTime = now()->format('Y-m-d_H-i-s');
            $filename = "scope3_yearly_report_{$currentDateTime}.xlsx";

            return SimpleXLSXGen::fromArray($excelData)->downloadAs($filename);
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function scope3YearlyPdf(Request $request)
    {
        try {
            $title = 'Scope 3 Yearly Report';

            $country_id = $request->country;
            $location   = $request->location;
            $start_date = $request->start_date;

            $scope3data = $this->particular->scope3_generate_report();

            if (empty($scope3data)) {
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

            if (!empty($scope3data)) {
                foreach ($scope3data as $category => $subcategoryGroup) {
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
                'pagetitle' => "Scope 3 Yearly Report",
                'scope3data'    => $scope3data,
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

            $view = view('carbon_emission.yearly.scope3_pdf', $data);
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
