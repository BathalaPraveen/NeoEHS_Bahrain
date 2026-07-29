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
                'message' => __('common.something_went_wrong')
            ], 500);
        }
    }
    public function getScope1and2and3EmissionIntensityPdf(Request $request)
    {
        try {
            $title = __('carbon.scope1and2and3_emission_intensity_report');
            $reportData = $this->carbon_usage->getScope1and2and3EmissionReport($request);
            if (
                empty($reportData) ||
                (
                    $reportData['net_emission'] == 0 &&
                    $reportData['total_production'] == 0 &&
                    $reportData['intensity'] == 0
                )
            ) {
                return redirect()->back()->with('error', __('common.no_data_found'));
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
                $filters['location'] = __('carbon.overall_location');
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
            $mpdf = \App\Services\Pdf\PdfService::make([
                'directionality' => app()->getLocale() == 'ar' ? 'rtl' : 'ltr',
            ]);
            $mpdf->setAutoTopMargin = 'stretch';
            $mpdf->SetWatermarkText("NEOEHS", 0.1);
            $mpdf->showWatermarkText = true;
            $view = view('carbon_emission.emission.scope1and2and3_pdf', $data);
            $html = $view->render();
            $mpdf->WriteHTML($html);
            $filename = __('carbon.scope1and2and3_emission_intensity_report') . ".pdf";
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
            $title = __('carbon.scope1and2and3_emission_intensity_report');
            $reportData = $this->carbon_usage->getScope1and2and3EmissionReport($request);
            if (
                empty($reportData) ||
                (
                    $reportData['net_emission'] == 0 &&
                    $reportData['total_production'] == 0 &&
                    $reportData['intensity'] == 0
                )
            ) {
                return redirect()->back()->with('error', __('common.no_data_found'));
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
                $filters['location'] = __('carbon.overall_location');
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
                $excelData[] = [__('common.filter_by') . ':'];
                if ($filters['country']) {
                    $excelData[] = [__('carbon.country') . ' : ' . $filters['country']];
                }
                if ($filters['location']) {
                    $excelData[] = [__('carbon.location') . ' : ' . $filters['location']];
                }
                if ($filters['fromdate']) {
                    $excelData[] = [__('common.start_date') . ' : ' . $filters['fromdate']];
                }
                if ($filters['enddate']) {
                    $excelData[] = [__('common.end_date') . ' : ' . $filters['enddate']];
                }
            }
            $excelData[] = [' '];
            $excelData[] = [
                '<style bgcolor="#BDD7EE">' . __('common.data') . '</style>',
                '<style bgcolor="#BDD7EE">' . __('carbon.fy') . ' ' . $year . ' - ' . ($year + 1) . '</style>'
            ];
            $excelData[] = [
                __('carbon.net_emission') . ' (t CO₂e)',
                round($reportData['net_emission'], 0)
            ];
            $excelData[] = [
                __('carbon.total_production_units'),
                round($reportData['total_production'], 0)
            ];
            $excelData[] = [
                __('carbon.emission_intensity') . ' (t CO₂e / unit)',
                round($reportData['intensity'], 2)
            ];
            $filename = __('carbon.scope1and2and3_emission_intensity_report') . ".xlsx";
            return SimpleXLSXGen::fromArray($excelData)->downloadAs($filename);
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
