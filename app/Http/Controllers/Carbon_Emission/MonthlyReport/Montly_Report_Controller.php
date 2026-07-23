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
    public function index(Request $request)
    {
        $countryList  = $this->carbon_country->select('id', 'country')->where('status', '1')->get();
        $data = array(
            'countryList' => $countryList,
        );
        return view('carbon_emission.monthly.list', $data);
    }
    public function getscope1data(Request $request)
    {
        try {
            $scope1data = $this->particular->getscope1data();
            // dd($scope1data);
            return view('carbon_emission.monthly.scope1_report_data', compact('scope1data'))->render();
        } catch (\Exception $error) {
            report($error);
            // dd($error)
            return response()->json([
                'status' => false,
                'message' => __('carbon.something_went_wrong_fetching_data')
            ], 500);
        }
    }
    public function generate_report(Request $request)
    {
        try {
            $title = __('carbon.scope1_monthly_report_title');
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
                $filters['location'] = __('carbon.overall_location');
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
                $excelData[] = [__('carbon.filter_by')];
                if (!empty($filters['country'])) {
                    $excelData[] = [__('carbon.country_label') . $filters['country']];
                }
                if (!empty($filters['location'])) {
                    $excelData[] = [__('carbon.location_label') . $filters['location']];
                }
                if (!empty($filters['fromdate'])) {
                    $excelData[] = [__('carbon.start_date_label') . $filters['fromdate']];
                }
                if (!empty($filters['enddate'])) {
                    $excelData[] = [__('carbon.end_date_label') . $filters['enddate']];
                }
            }
            $excelData[] = [' '];
            if (!empty($filters['year']) && ($filters['year'] < 2024)) {
                $excelData[] = [__('carbon.note_annual_report')];
                $excelData[] = [' '];
            }
            $monthlyTotals = array_fill(1, 12, 0);
            $excelData[] = [
                __('carbon.particulars_tco2e'),
                __('carbon.mon_apr'),
                __('carbon.mon_may'),
                __('carbon.mon_jun'),
                __('carbon.mon_jul'),
                __('carbon.mon_aug'),
                __('carbon.mon_sep'),
                __('carbon.mon_oct'),
                __('carbon.mon_nov'),
                __('carbon.mon_dec'),
                __('carbon.mon_jan'),
                __('carbon.mon_feb'),
                __('carbon.mon_mar')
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
                $totalRow = ['<style bgcolor="#BDD7EE">' . __('carbon.total') . '</style>'];
                for ($month = 4; $month <= 12; $month++) {
                    $totalRow[] = '<style bgcolor="#BDD7EE">' . round($monthlyTotals[$month], 2) . '</style>';
                }
                for ($month = 1; $month <= 3; $month++) {
                    $totalRow[] = '<style bgcolor="#BDD7EE">' . round($monthlyTotals[$month], 2) . '</style>';
                }
                $excelData[] = $totalRow;
            } else {
                $excelData[] = [__('common.no_data_found'), '-', '-', '-', '-', '-', '-', '-', '-', '-', '-', '-', '-'];
            }
            $currentDateTime = now()->format('Y-m-d_H-i-s');
            $filename = __('carbon.monthly_scope1_excel_prefix') . "{$currentDateTime}.xlsx";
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
            $title = __('carbon.scope1_monthly_report_title');
            $country_id = $request->country;
            $location   = $request->location;
            $start_date = $request->start_date;
            $scope1data = $this->particular->generate_report();
            if (empty($scope1data)) {
                return redirect()->back()->with('error', __('common.nodata'));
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
                $filters['location'] = __('carbon.overall_location');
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
                'pagetitle' => __('carbon.monthly_report_pagetitle'),
            ];
            $mpdf = \App\Services\Pdf\PdfService::make([
                'directionality' => app()->getLocale() == 'ar' ? 'rtl' : 'ltr',
            ]);
            $mpdf->setAutoTopMargin = 'stretch';
            $mpdf->SetWatermarkText("NEOEHS", 0.2);
            $mpdf->showWatermarkText = true;
            $view = view('carbon_emission.monthly.scope1_monthly_pdf', $data);
            $html = $view->render();
            $mpdf->WriteHTML($html);
            $filename = __('carbon.monthly_scope1_pdf_prefix') . now()->format('Ymd_His') . ".pdf";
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
                'message' => __('carbon.something_went_wrong_fetching_data')
            ], 500);
        }
    }
    public function scope2_generate_report(Request $request)
    {
        try {
            $title = __('carbon.scope2_monthly_report_title');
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
                $filters['location'] = __('carbon.overall_location');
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
                $excelData[] = [__('carbon.filter_by')];
                if (!empty($filters['country'])) {
                    $excelData[] = [__('carbon.country_label') . $filters['country']];
                }
                if (!empty($filters['location'])) {
                    $excelData[] = [__('carbon.location_label') . $filters['location']];
                }
                if (!empty($filters['fromdate'])) {
                    $excelData[] = [__('carbon.start_date_label') . $filters['fromdate']];
                }
                if (!empty($filters['enddate'])) {
                    $excelData[] = [__('carbon.end_date_label') . $filters['enddate']];
                }
            }
            $excelData[] = [' '];
            if (!empty($filters['year']) && ($filters['year'] < 2024)) {
                $excelData[] = [__('carbon.note_annual_report')];
                $excelData[] = [' '];
            }
            $monthlyTotals = array_fill(1, 12, 0);
            $excelData[] = [
                __('carbon.particulars_tco2e'),
                __('carbon.mon_apr'),
                __('carbon.mon_may'),
                __('carbon.mon_jun'),
                __('carbon.mon_jul'),
                __('carbon.mon_aug'),
                __('carbon.mon_sep'),
                __('carbon.mon_oct'),
                __('carbon.mon_nov'),
                __('carbon.mon_dec'),
                __('carbon.mon_jan'),
                __('carbon.mon_feb'),
                __('carbon.mon_mar')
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
                $totalRow = ['<style bgcolor="#BDD7EE">' . __('carbon.total') . '</style>'];
                for ($month = 4; $month <= 12; $month++) {
                    $totalRow[] = '<style bgcolor="#BDD7EE">' . round($monthlyTotals[$month], 2) . '</style>';
                }
                for ($month = 1; $month <= 3; $month++) {
                    $totalRow[] = '<style bgcolor="#BDD7EE">' . round($monthlyTotals[$month], 2) . '</style>';
                }
                $excelData[] = $totalRow;
            } else {
                $excelData[] = [__('common.no_data_found'), '-', '-', '-', '-', '-', '-', '-', '-', '-', '-', '-', '-'];
            }
            $currentDateTime = now()->format('Y-m-d_H-i-s');
            $filename = __('carbon.monthly_scope2_excel_prefix') . "{$currentDateTime}.xlsx";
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
            $title = __('carbon.scope2_monthly_report_title');
            $country_id = $request->country;
            $location   = $request->location;
            $start_date = $request->start_date;
            $scope1data = $this->particular->scope2_generate_report();
            if (empty($scope1data)) {
                return redirect()->back()->with('error', __('common.nodata'));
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
                $filters['location'] = __('carbon.overall_location');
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
            $mpdf = \App\Services\Pdf\PdfService::make([
                'directionality' => app()->getLocale() == 'ar' ? 'rtl' : 'ltr',
            ]);
            $mpdf->setAutoTopMargin = 'stretch';
            $mpdf->SetWatermarkText("NEOEHS", 0.2);
            $mpdf->showWatermarkText = true;
            $view = view('carbon_emission.monthly.scope2_monthly_pdf', $data);
            $html = $view->render();
            $mpdf->WriteHTML($html);
            $filename = __('carbon.monthly_scope2_pdf_prefix') . now()->format('Ymd_His') . ".pdf";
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
                'message' => __('carbon.something_went_wrong_fetching_data')
            ], 500);
        }
    }
    public function scope3_generate_report(Request $request)
    {
        try {
            $title = __('carbon.scope3_monthly_report_title');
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
                $filters['location'] = __('carbon.overall_location');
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
                $excelData[] = [__('carbon.filter_by')];
                if (!empty($filters['country'])) {
                    $excelData[] = [__('carbon.country_label') . $filters['country']];
                }
                if (!empty($filters['location'])) {
                    $excelData[] = [__('carbon.location_label') . $filters['location']];
                }
                if (!empty($filters['fromdate'])) {
                    $excelData[] = [__('carbon.start_date_label') . $filters['fromdate']];
                }
                if (!empty($filters['enddate'])) {
                    $excelData[] = [__('carbon.end_date_label') . $filters['enddate']];
                }
            }
            $excelData[] = [' '];
            if (!empty($filters['year']) && ($filters['year'] < 2024)) {
                $excelData[] = [__('carbon.note_annual_report')];
                $excelData[] = [' '];
            }
            $monthlyTotals = array_fill(1, 12, 0);
            $excelData[] = [
                __('carbon.particulars_tco2e'),
                __('carbon.mon_apr'),
                __('carbon.mon_may'),
                __('carbon.mon_jun'),
                __('carbon.mon_jul'),
                __('carbon.mon_aug'),
                __('carbon.mon_sep'),
                __('carbon.mon_oct'),
                __('carbon.mon_nov'),
                __('carbon.mon_dec'),
                __('carbon.mon_jan'),
                __('carbon.mon_feb'),
                __('carbon.mon_mar')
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
                $totalRow = ['<style bgcolor="#BDD7EE">' . __('carbon.total') . '</style>'];
                for ($month = 4; $month <= 12; $month++) {
                    $totalRow[] = '<style bgcolor="#BDD7EE">' . round($monthlyTotals[$month], 2) . '</style>';
                }
                for ($month = 1; $month <= 3; $month++) {
                    $totalRow[] = '<style bgcolor="#BDD7EE">' . round($monthlyTotals[$month], 2) . '</style>';
                }
                $excelData[] = $totalRow;
            } else {
                $excelData[] = [__('common.no_data_found'), '-', '-', '-', '-', '-', '-', '-', '-', '-', '-', '-', '-'];
            }
            $currentDateTime = now()->format('Y-m-d_H-i-s');
            $filename = __('carbon.monthly_scope3_excel_prefix') . "{$currentDateTime}.xlsx";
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
            $title = __('carbon.scope3_monthly_report_title');
            $country_id = $request->country;
            $location   = $request->location;
            $start_date = $request->start_date;
            $scope1data = $this->particular->scope3_generate_report();
            if (empty($scope1data)) {
                return redirect()->back()->with('error', __('common.nodata'));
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
                $filters['location'] = __('carbon.overall_location');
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
            $mpdf = \App\Services\Pdf\PdfService::make([
                'directionality' => app()->getLocale() == 'ar' ? 'rtl' : 'ltr',
            ]);
            $mpdf->setAutoTopMargin = 'stretch';
            $mpdf->SetWatermarkText("NEOEHS", 0.2);
            $mpdf->showWatermarkText = true;
            $view = view('carbon_emission.monthly.scope3_monthly_pdf', $data);
            $html = $view->render();
            $mpdf->WriteHTML($html);
            $filename = __('carbon.monthly_scope3_pdf_prefix') . now()->format('Ymd_His') . ".pdf";
            return response($mpdf->Output($filename, 'S'))
                ->header('Content-Type', 'application/pdf')
                ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
        } catch (\Exception $ex) {
            report($ex);
            return redirect()->back()->with('error', $ex->getMessage());
        }
    }
}
