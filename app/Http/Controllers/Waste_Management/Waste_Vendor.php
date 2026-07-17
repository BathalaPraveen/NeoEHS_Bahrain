<?php
namespace App\Http\Controllers\Waste_Management;
use App\Models\Waste_Management\Vendor_Master_Model;
use App\Models\Waste_Management\Main_Category_Master_Model;
use App\Http\Controllers\Controller;
use App\Models\Admin\Master\Unit;
use Illuminate\Http\Request;
use App\Models\Admin\Master\Company;
use Illuminate\Support\Carbon;
use App\Models\Admin\Master\Location;
use Illuminate\Support\Facades\Validator;
use Spatie\SimpleExcel\SimpleExcelWriter;
use Illuminate\Support\Facades\Auth;
use Session;
use Exception;
use DataTables;
use Response;
class Waste_Vendor extends Controller
{
    private $waste_vendor;
    private $company;
    private $location;
    private $unit;
    private $waste_category;
    public function __construct()
    {
        $this->waste_vendor = new Vendor_Master_Model();
        $this->company = new Company();
        $this->unit = new Unit();
        $this->location = new Location();
        $this->waste_category = new Main_Category_Master_Model();
    }
    public function index(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data =  $this->waste_vendor->list();
                    $datatables = Datatables::of($data['data'])
                        ->addIndexColumn()
                        ->addColumn('created_at', function ($row) {
                            return Displaydateformat($row->created_at);
                        })
                        ->addColumn('action', function ($row) {
                            $btn = '';
                            // if (CheckUserPermission('edit')) {
                                $btn .= '<a href="' . admin_url('waste_vendor/edit/' . encryptId($row->vendor_auto_id)) . '" class=" " title="' . __('common.edit') . '"><i class="fa-solid fa-pen-to-square text-info"></i> ';
                            // }
                            // if (CheckUserPermission('delete')) {
                                $btn .= '<a href="javascript:void(0);" class="recordDelete1" data-id="' . encryptId($row->vendor_auto_id) . '" data-login_id="' . encryptId($row->login_id) . '" title="' . __('common.delete') . '">
                                        <i class="fa-solid fa-trash text-danger"></i>
                                     </a>';
                            // }
                            return $btn;
                        })
                        ->rawColumns(['action', 'created_date'])
                        ->setFilteredRecords($data['total_records'])
                        ->setTotalRecords($data['total_records'])
                        ->skipPaging()
                        ->make(true);
                    return $datatables;
                } catch (Exception $ex) {
                    dd($ex);
                    return response()->json(['status' => 'error', 'msg' => __('common.tryafter')], 406);
                }
            }
        }
        $companyList  = $this->company->select('id', 'company_name')->where('status', '1')->get();
        $locationList  = $this->location->select('id', 'location_name')->where('status', '1')->get();
        $unitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
          $data = array(
            'companyList' => $companyList,
            'locationList' => $locationList,
            'unitList' => $unitList,
            'location' => $request->get('location'),
            'unit' => $request->get('unit'),
            'department' => $request->get('department'),
            'delete_url' => admin_url('waste_vendor/delete'),
        );
        return view('waste_management.waste_vendor.list',$data);
    }
     public function Add()
    {
        try {
            $companyList  = $this->company->select('id', 'company_name')->where('status', '1')->get();
            $locationList  = $this->location->select('id', 'location_name')->where('status', '1')->get();
            $unitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
            $categoryList  = $this->waste_category->select('was_main_cat_id', 'was_main_cat_name')->where('was_main_cat_status', '1')->get();
            $user_id = Auth::id();
            $user = Auth::user();
            $username = getUserRoleName($user_id);
            $Designation = getUserdesignation($user_id);
            $Desig_id=getdesignationid($user_id);
            $currentDateTime = Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');
            $data = array(
                 'mainCategories'=> $categoryList,
                'companyList' => $companyList,
                'locationList' => $locationList,
                'unitList' => $unitList,
                'username' => $username,
                'user_id' => $user_id,
                'user' => $user,
                'currentDateTime' => $currentDateTime,
                'Designation' => $Designation,
                'Desig_id'=>$Desig_id,
            );
            return view('waste_management.waste_vendor.add', $data);
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function Store(Request $request)
    {
        try {
            $rules = [
                'vendor_name' => 'required',
            ];
            $messages = [
                'vendor_name.required' => __('waste_management.please_enter_vendor_name'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                 $this->waste_vendor->store();
                Session::flash('success', __('common.created_success_msg'));
            } catch (Exception $ex) {
                dd($ex);
                report($ex);
                Session::flash('error', __('common.message_error'));
            }
            return redirect(admin_url('waste_vendor/list'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', __('common.message_error'));
            return redirect(admin_url('waste_vendor/list'));
        }
    }
    public function edit($id)
    {
     try {
            $id = decryptId($id);
            $vendorData = $this->waste_vendor->find($id);
            $companyList  = $this->company->select('id', 'company_name')->where('status', '1')->get();
            $locationList  = $this->location->select('id', 'location_name')->where('status', '1')->get();
            $unitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
            $categoryList  = $this->waste_category->select('was_main_cat_id', 'was_main_cat_name')->where('was_main_cat_status', '1')->get();
            $user_id = Auth::id();
            $user = Auth::user();
            $username = getUserRoleName($user_id);
            $Designation = getUserdesignation($user_id);
            $Desig_id=getdesignationid($user_id);
            $currentDateTime = Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');
            $data = array(
                'vendorData'=>$vendorData,
                'mainCategories'=> $categoryList,
                'companyList' => $companyList,
                'locationList' => $locationList,
                'unitList' => $unitList,
                'username' => $username,
                'user_id' => $user_id,
                'user' => $user,
                'currentDateTime' => $currentDateTime,
                'Designation' => $Designation,
                'Desig_id'=>$Desig_id,
            );
            return view('waste_management.waste_vendor.edit', $data);
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function update(Request $request)
    {
        try {
            $id = decryptId($request->vendor_auto_id);
            $rules = [
                'vendor_name' => 'required',
            ];
            $messages = [
                'vendor_name.required' => __('waste_management.please_enter_vendor_name'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            $this->waste_vendor->updates($id);
            Session::flash('success', __('common.updated_success_msg'));
            return redirect(admin_url('waste_vendor/list'));
        } catch (Exception $ex) {
            report($ex);
            Session::flash('error', __('common.message_error'));
            return redirect(admin_url('waste_vendor/list'));
        }
    }
    public function Delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->waste_vendor->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => __('waste_management.vendor_deleted_success')], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => __('common.tryafter')], 406);
        }
    }
    public function exportPdf(Request $request)
    {
        try {
            $allData = $this->waste_vendor->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __('waste_management.vendor_id_col'),
                 __('common.company_name'),
                 __('common.loc_name'),
                __('common.unit_name'),
                __('common.dept_name'),
                __('waste_management.vendor_name_label'),
                __('waste_management.category_col'),
                __('waste_management.contact_person_col'),
                __('common.contact_no'),
                __("common.created_date"),
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => __('waste_management.waste_vendor_pdf_details_title'),
            );
            $property = [
                'tempDir' => 'public/pdf/temp/',
                'mode' => 'c',
                'margin_left' => 10,
                'margin_right' => 10,
                'margin_top' => 10,
            ];
            $mpdf = new \Mpdf\Mpdf($property);
            $mpdf->setAutoTopMargin = 'stretch';
            $mpdf->SetWatermarkText("NEOEHS", 0.2, 45);
            $mpdf->showWatermarkText = true;
            $view = view('waste_management.waste_vendor.pdf', $data);
            $html = $view->render();
            $mpdf->WriteHTML($html);
            $filename = __('waste_management.waste_vendor_pdf_filename');
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function ExportExcel(Request $request)
    {
        try {
            $allData = $this->waste_vendor->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
           $header = [
                __("common.sno"),
                __('waste_management.vendor_id_col'),
                 __('common.company_name'),
                 __('common.loc_name'),
                __('common.unit_name'),
                __('common.dept_name'),
                __('waste_management.vendor_name_label'),
                __('waste_management.category_col'),
                __('waste_management.contact_person_col'),
                __('common.contact_no'),
                __("common.created_date"),
            ];
            $i = 1;
            foreach ($allData as $data) {
                $export = [];
                $export[] =  $i;
                $export[] =  $data->vendor_un_id;
                $export[] =  $data->company_name;
                $export[] =  $data->location_name;
                $export[] =  $data->unit_name;
                $export[] =  $data->department_name;
                $export[] =  $data->vendor_name;
                $export[] = $data->category_name;
                $export[] =  $data->vendor_contact_person;
                $export[] =  $data->vendor_tel_num;
                $export[] =  Displaydateformat($data->created_at);
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload(__('waste_management.waste_vendor_excel_filename'))
                ->addHeader($header)
                ->addRows(
                    $exportData
                );
        } catch (Exception $ex) {
            report($ex);
        }
    }
}
