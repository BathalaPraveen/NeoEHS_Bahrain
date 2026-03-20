<?php

namespace App\Http\Controllers\Machinery_Management;
use Illuminate\Support\Carbon;
use App\Models\Machinery_Management\Maintenance_Type_Model;
use App\Models\Machinery_Management\Spare_Parts_Model;
use App\Models\Machinery_Management\Mach_Supplier_Model;
use App\Models\Machinery_Management\Mach_Machinery_Model;
use App\Models\Machinery_Management\Mach_Images;
use App\Models\Admin\Master\Unit;
use App\Models\Admin\Master\Location;
use App\Models\Admin\Master\Company;
use App\Models\Admin\Master\Department;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Spatie\SimpleExcel\SimpleExcelWriter;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Session;
use Exception;
use DataTables;
use Response;
class Machinery_Master_Controller extends Controller
{
    private $maintenance_type;
    private $sparepart;
    private $supplier;
    private $company;
    private $location;
    private $unit;
    private $department;
    private $machine;
    private $machimgs;
    public function __construct()
    {
        $this->maintenance_type = new Maintenance_Type_Model;
        $this->sparepart = new Spare_Parts_Model;
        $this->supplier = new Mach_Supplier_Model;
        $this->company = new Company();
        $this->location = new Location();
        $this->unit = new Unit();
        $this->department = new Department();
        $this->machine = new Mach_Machinery_Model();
        $this->machimgs = new Mach_Images();

    }
      public function index(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data = $this->maintenance_type->list();
                    $datatables = Datatables::of($data['data'])
                        ->addIndexColumn()
                        ->addColumn('created_date', function ($row) {
                            return Displaydateformat($row->created_at);
                        })
                        ->addColumn('action', function ($row) {
                            $btn = '';

                            if (CheckUserPermission('edit')) {
                                $btn .= '<a href="#" class="edit-btn" data-id="' . $row->id . '" data-bs-toggle="modal" data-bs-target="#editModal">
                                        <i class="fa-solid fa-pen-to-square text-info"></i>
                                    </a>';
                            }

                            if (CheckUserPermission('delete')) {
                                $btn .= '<a href="javascript:void(0);" class="recordDelete1" data-id="' . encryptId($row->id) . '" title="Delete">
                                        <i class="fa-solid fa-trash text-danger"></i>
                                     </a>';
                            }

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
                    return response()->json(['status' => 'error', 'msg' => 'Please try after some time'], 406);
                }
            }
        }
        $data = array(
            'delete_url' => admin_url('machinary/maintenance_type/delete'),
        );
        return view('machinery_management.master.maintenance_type.list',$data);
    }
    public function Store(Request $request)
    {
        try {
            $rules = [
                'maintenance_type' => 'required',
            ];
            $messages = [
                'maintenance_type' => 'Please enter the Maintenance Type ',
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $categorydata = $this->maintenance_type->store();
                Session::flash('success', 'Your data has been created successfully!');
            } catch (Exception $ex) {
                dd($ex);
                report($ex);
                Session::flash('error', 'Something went wrong, Please try after sometimes!');
            }
            return redirect(admin_url('machinary/maintenance_type'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', 'Something went wrong, Please try after sometimes!');
            return redirect(admin_url('machinary/maintenance_type'));
        }
    }
    public function edit($id)
    {
        $type_id = $id;
        $data = $this->maintenance_type->where('id', '=', $type_id)->first();
        if ($data) {
            $encrypted_id = encryptId($data->id);
            return response()->json(['success' => true, 'data' => $data, 'encrypted_id' => $encrypted_id]);
        } else {
            return response()->json(['success' => false, 'message' => 'Data not found']);
        }
    }
    public function update(Request $request)
    {
        try {
            $id = decryptId($request->edit_id);
            $rules = [
                'edit_maintenance_type' => 'required',
            ];
            $messages = [
                'edit_maintenance_type.required' => 'Please enter Maintenance Type',
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            $this->maintenance_type->updates($id);
            Session::flash('success', 'Your data has been updated successfully!');
            return redirect(admin_url('machinary/maintenance_type'));
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
            Session::flash('error', 'Something went wrong, Please try after sometimes!');
            return redirect(admin_url('machinary/maintenance_type'));
        }
    }
    public function Delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->maintenance_type->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => 'Maintenance Type deleted successfully'], 200);
        } catch (Exception $ex) {

            return response()->json(['status' => 'error', 'msg' => 'Please try after some time'], 406);
        }
    }
    public function exportPdf(Request $request)
    {
        try {
            $allData = $this->maintenance_type->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', 'No data found');
            }
            $header = [
                __("common.sno"),
                 'Maintenance Type',
                __("common.created_date"),
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => "Maintenance Type Details",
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
            $view = view('machinery_management.master.maintenance_type.export_pdf', $data);
            $html = $view->render();
            $mpdf->WriteHTML($html);
            $filename = "Maintenance Type.pdf";
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function ExportExcel(Request $request)
    {
        try {
            $allData = $this->maintenance_type->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', 'No data found');
            }
            $header = [
                __("common.sno"),
                'Maintenance Type',
                __("common.created_date")
            ];
            $i = 1;
            foreach ($allData as $data) {
                $export = [];
                $export[] =  $i;
                $export[] =  $data->maintenance_type;
                $export[] =  Displaydateformat($data->created_at);
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload('Maintenance Type.xlsx')
                ->addHeader($header)
                ->addRows(
                    $exportData
                );
        } catch (Exception $ex) {
            report($ex);
        }
    }

   public function MachineryUniquecheck(Request $request)
    {
        if ($request->ajax()) {
            $maintenance_type = $request->maintenance_type;
            $id = $request->id;
            if ($id == '') {
                $record = $this->maintenance_type->uniqueCheck($maintenance_type);
            } else {
                $id = decryptId($id);
                $record = $this->maintenance_type->ExistuniqueCheck($maintenance_type, $id);
            }
            if ($record->count()) {
                return Response::json(false);
            }
            return Response::json(true);
        }
    }
    // Spare Parts Master start here

    public function spare_parts_list(Request $request)
    {
        if (Auth::check()) {

            if ($request->ajax()) {
                try {
                    $subdata = $this->sparepart->list();
                    $datatables = Datatables::of($subdata['data'])
                        ->addIndexColumn()
                        ->addColumn('created_date', function ($row) {
                            return Displaydateformat($row->created_at);
                        })
                        ->addColumn('action', function ($row) {
                            $btn = '';

                            if (CheckUserPermission('edit')) {
                                $btn .= '<a href="#" class="edit-btn" data-id="' . $row->id . '" data-bs-toggle="modal" data-bs-target="#editModal">
                                        <i class="fa-solid fa-pen-to-square text-info"></i>
                                    </a>';
                            }

                            if (CheckUserPermission('delete')) {
                                $btn .= '<a href="javascript:void(0);" class="recordDelete1" data-id="' . encryptId($row->id) . '" title="Delete">
                                        <i class="fa-solid fa-trash text-danger"></i>
                                     </a>';
                            }

                            return $btn;
                        })
                        ->rawColumns(['action', 'created_date'])
                        ->setFilteredRecords($subdata['total_records'])
                        ->setTotalRecords($subdata['total_records'])
                        ->skipPaging()
                        ->make(true);
                    return $datatables;
                } catch (Exception $ex) {
                    dd($ex);

                    return response()->json(['status' => 'error', 'msg' => 'Please try after some time'], 406);
                }
            }
        }
          $data = array(
            'delete_url' => admin_url('machinary/spare_parts/delete'),
        );
        return view('machinery_management.master.spare_parts.list',$data);
    }

     public function Spare_Parts_Store(Request $request)
    {
        try {
            $rules = [
                'sparepart_name' => 'required',
            ];
            $messages = [
                'sparepart_name' => 'Please enter the Spare Part Name',
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $spareparts = $this->sparepart->store();
                Session::flash('success', 'Your data has been created successfully!');
            } catch (Exception $ex) {
                dd($ex);
                report($ex);
                Session::flash('error', 'Something went wrong, Please try after sometimes!');
            }
            return redirect(admin_url('machinary/spare_parts'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', 'Something went wrong, Please try after sometimes!');
            return redirect(admin_url('machinary/spare_parts'));
        }
    }
    public function Spare_Parts_edit($id)
    {
        $type_id = $id;
        $data = $this->sparepart->where('id', '=', $type_id)->first();
        if ($data) {
            $encrypted_id = encryptId($data->id);
            return response()->json(['success' => true, 'data' => $data, 'encrypted_id' => $encrypted_id]);
        } else {
            return response()->json(['success' => false, 'message' => 'Data not found']);
        }
    }
    public function Spare_Parts_update(Request $request)
    {
        try {
            $id = decryptId($request->edit_id);
            $rules = [
                'edit_sparepart_name' => 'required',
            ];
            $messages = [
                'edit_sparepart_name.required' => 'Please enter Spare Part Name',
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            $this->sparepart->updates($id);
            Session::flash('success', 'Your data has been updated successfully!');
            return redirect(admin_url('machinary/spare_parts'));
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
            Session::flash('error', 'Something went wrong, Please try after sometimes!');
            return redirect(admin_url('machinary/spare_parts'));
        }
    }
    public function Spare_Parts_Delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->sparepart->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => 'Spare Part deleted successfully'], 200);
        } catch (Exception $ex) {

            return response()->json(['status' => 'error', 'msg' => 'Please try after some time'], 406);
        }
    }
    public function Spare_Parts_exportPdf(Request $request)
    {
        try {
            $allData = $this->sparepart->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', 'No data found');
            }
            $header = [
                __("common.sno"),
                 'Spare Part Name',
                __("common.created_date"),
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => "Spare Parts Details",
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
            $view = view('machinery_management.master.spare_parts.export_pdf', $data);
            $html = $view->render();
            $mpdf->WriteHTML($html);
            $filename = "Spare Part.pdf";
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function Spare_Parts_ExportExcel(Request $request)
    {
        try {
            $allData = $this->sparepart->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', 'No data found');
            }
            $header = [
                __("common.sno"),
                  'Spare Part Name',
                __("common.created_date")
            ];
            $i = 1;
            foreach ($allData as $data) {
                $export = [];
                $export[] =  $i;
                $export[] =  $data->sparepart_name;
                $export[] =  Displaydateformat($data->created_at);
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload('Spare Parts.xlsx')
                ->addHeader($header)
                ->addRows(
                    $exportData
                );
        } catch (Exception $ex) {
            report($ex);
        }
    }

    public function Spare_PartsUniquecheck(Request $request)
    {
        if ($request->ajax()) {
            $sparepart_name = $request->sparepart_name;
            $id = $request->id;
            if ($id == '') {
                $record = $this->sparepart->uniqueCheck($sparepart_name);
            } else {
                $id = decryptId($id);
                $record = $this->sparepart->ExistuniqueCheck($sparepart_name, $id);
            }
            if ($record->count()) {
                return Response::json(false);
            }
            return Response::json(true);
        }
    }

    // supplier
    public function supplier_list(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data = $this->supplier->list();
                    $datatables = Datatables::of($data['data'])
                        ->addIndexColumn()
                        ->addColumn('created_date', function ($row) {
                            return Displaydateformat($row->created_at);
                        })
                        ->addColumn('contact_person', function ($row) {
                            return ($row->contact_person ?: '-');
                        })
                        ->addColumn('email_id', function ($row) {
                            return ($row->email_id ?: '-');
                        })
                        ->addColumn('action', function ($row) {
                            $btn = '';
                            if (CheckUserPermission('edit')) {
                                $btn .= '<a href="' . admin_url('machinary/supplier/edit/' . encryptId($row->id)) . '" class=" " title="Edit"><i class="fa-solid fa-pen-to-square text-info"></i> ';
                            }
                            if (CheckUserPermission('view')) {
                                $btn .= '<a href="' . admin_url('machinary/supplier/view/' . encryptId($row->id)) . '" class=" " title="View"><i class="fa-solid fa-eye text-info"></i> ';
                            }
                            if (CheckUserPermission('delete')) {
                                $btn .= '<a href="javascript:void(0);"  data-id="' . encryptId($row->id) .  '" class="recordDelete1" title="Delete"><i class="fa-solid fa-trash text-danger" ></i></i></a> ';
                            }
                            return $btn;
                        })
                        ->rawColumns(['action', 'created_date','contact_person','email_id'])
                        ->setFilteredRecords($data['total_records'])
                        ->setTotalRecords($data['total_records'])
                        ->skipPaging()
                        ->make(true);
                    return $datatables;
                } catch (Exception $ex) {
                    dd($ex);
                    return response()->json(['status' => 'error', 'msg' => 'Please try after some time'], 406);
                }
            }
        }
        $data = array(
            'delete_url' => admin_url('machinary/supplier/delete'),
        );
        return view('machinery_management.master.supplier.list',$data);
    }
    public function supplier_Add()
    {
        try {
            return view('machinery_management.master.supplier.add');
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function supplier_store(Request $request)
    {
        try {
            $rules = [
                'company_name' => 'required',
            ];
            $messages = [
                'company_name' => 'Please enter the Supplier Company Name',
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $supplier = $this->supplier->store();
                Session::flash('success', 'Your data has been created successfully!');
            } catch (Exception $ex) {
                dd($ex);
                report($ex);
                Session::flash('error', 'Something went wrong, Please try after sometimes!');
            }
            return redirect(admin_url('machinary/supplier'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', 'Something went wrong, Please try after sometimes!');
            return redirect(admin_url('machinary/supplier'));
        }
    }
 public function supplier_edit(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $supplier  = $this->supplier->select('*')->where('supplier_status', '1')
                ->where('id', $id)
                ->first();
            $data = array(
                'supplier' => $supplier,
            );
            return view('machinery_management.master.supplier.edit', $data);
        } catch (Exception $error) {
            dd($error);
            report($error->getMessage());
        }
    }

    public function supplier_update(Request $request)
    {
        try {
            $rules = [
                'company_name' => 'required',
            ];
            $messages = [
                'company_name.required' => 'Enter Supllier Company Name',
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            $this->supplier->updates();
            Session::flash('success', 'Your data has been updated successfully!');
            return redirect(admin_url('machinary/supplier'));
        } catch (Exception $ex) {
            report($ex);
            Session::flash('error', 'Something went wrong, Please try after sometimes!');
            return redirect(admin_url('machinary/supplier'));
        }
    }
    public function supplier_delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->supplier->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => 'Supplier Details deleted successfully'], 200);
        } catch (Exception $ex) {
            dd($ex);
            return response()->json(['status' => 'error', 'msg' => 'Please try after some time'], 406);
        }
    }
   public function supplier_view(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $listSupplierdata = $this->supplier->getsupplierdata($id);
            $data = array(
                'listSupplierdata' => $listSupplierdata,
            );
            return view('machinery_management.master.supplier.view', $data);
        } catch (Exception $error) {
            dd($error);
            report($error->getMessage());
        }
    }
    public function supplier_exportPdf(Request $request)
    {
        try {
            $allData = $this->supplier->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', 'No data found');
            }
            $header = [
                __("common.sno"),
                'Supplier ID',
                'Supplier Company Name',
                'Contact Person',
                'Email ID',
                'Created Date'
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => "Supplier Details",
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
            $view = view('machinery_management.master.supplier.export_pdf', $data);
            $html = $view->render();
            $mpdf->WriteHTML($html);
            $filename = "Supplier.pdf";
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function  supplier_ExportExcel(Request $request)
    {
        try {
            $allData = $this->supplier->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', 'No data found');
            }
            $header = [
                __("common.sno"),
                'Supplier ID',
                'Supplier Company Name',
                'Contact Person',
                'Email ID',
                'Created Date'
            ];
            $i = 1;
            foreach ($allData as $data) {
                $export = [];
                $export[] =  $i;
                $export[] = $data->supplier_un_id ?? '-';
                $export[] = $data->company_name ?? '-';
                $export[] = $data->contact_person ?? '-';
                $export[] = $data->email_id ?? '-';
                $export[] = $data->created_at ? Displaydateformat($data->created_at) : '-';
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload('Supplier.xlsx')
                ->addHeader($header)
                ->addRows(
                    $exportData
                );
        } catch (Exception $ex) {
            report($ex);
        }
    }
 public function SupplierUniquecheck(Request $request)
    {
        if ($request->ajax()) {
            $company_name = $request->company_name;
            $id = $request->id;
            if ($id == '') {
                $record = $this->supplier->uniqueCheck($company_name);
            } else {
                $id = decryptId($id);
                $record = $this->supplier->ExistuniqueCheck($company_name, $id);
            }
            if ($record->count()) {
                return Response::json(false);
            }
            return Response::json(true);
        }
    }


//Machine Master
 public function machine_list(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data = $this->machine->list();
                    //  dd( $data );
                    $datatables = Datatables::of($data['data'])
                        ->addIndexColumn()
                        ->addColumn('created_date', function ($row) {
                            return Displaydateformat($row->created_at);
                        })
                        ->addColumn('contact_person', function ($row) {
                            return ($row->contact_person ?: '-');
                        })
                        ->addColumn('email_id', function ($row) {
                            return ($row->email_id ?: '-');
                        })
                        ->addColumn('action', function ($row) {
                            $btn = '';
                            if (CheckUserPermission('edit')) {
                                $btn .= '<a href="' . admin_url('machinary/machine/edit/' . encryptId($row->id)) . '" class=" " title="Edit"><i class="fa-solid fa-pen-to-square text-info"></i> ';
                            }
                            if (CheckUserPermission('view')) {
                                $btn .= '<a href="' . admin_url('machinary/machine/view/' . encryptId($row->id)) . '" class=" " title="View"><i class="fa-solid fa-eye text-info"></i> ';
                            }
                            if (CheckUserPermission('delete')) {
                                $btn .= '<a href="javascript:void(0);"  data-id="' . encryptId($row->id) .  '" class="recordDelete1" title="Delete"><i class="fa-solid fa-trash text-danger" ></i></i></a> ';
                            }
                            return $btn;
                        })
                        ->rawColumns(['action', 'created_date','contact_person','email_id'])
                        ->setFilteredRecords($data['total_records'])
                        ->setTotalRecords($data['total_records'])
                        ->skipPaging()
                        ->make(true);
                    return $datatables;
                } catch (Exception $ex) {
                    dd($ex);
                    return response()->json(['status' => 'error', 'msg' => 'Please try after some time'], 406);
                }
            }
        }
         $companyList  = $this->company->CompanyList();
          $data = array(
            'companyList' => $companyList,
            'company' => $request->get('company'),
            'location' => $request->get('location'),
            'unit' => $request->get('unit'),
            'department' => $request->get('department'),
            'start_date' => $request->get('start_date'),
            'end_date' => $request->get('end_date'),
            'month' => $request->get('month'),
            'delete_url' => admin_url('machinary/machine/delete'),
          );
        return view('machinery_management.master.machine.list',$data);
    }
 public function machine_Add()
    {
        try {
            $companyList  = $this->company->select('id', 'company_name')->where('status', '1')->get();
            $supplierList  = $this->supplier->select('id', 'company_name')->where('supplier_status', '1')->get();
            $machineuniq = getsequence('machine');
            $user_id = Auth::id();
            $currentDateTime = Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');
            $username = getUserRoleName($user_id);
            $data = array(
                'companyList' => $companyList,
                'machineuniq' => $machineuniq,
                'user_id' => $user_id,
                'currentDateTime' => $currentDateTime,
                'username' => $username,
                'supplierList' => $supplierList,

            );
            return view('machinery_management.master.machine.add', $data );
        } catch (Exception $ex) {
            report($ex);
        }
    }
     public function Machine_Store(Request $request)
    {

        try {

                $rules = [
                    'cont_company' => 'required|string|max:255',
                    'cont_location' => 'required|string|max:255',
                    'cont_unit' => 'required|string|max:255',
                    'cont_dept' => 'required|string|max:255',
                    'supplier' => 'required|string|max:255',
                    'machine_name' => 'required|string|max:255',
                ];
                $messages = [
                    'cont_company.required' => 'Company Name is required.',
                    'cont_location.required' => 'Location Name is required.',
                    'cont_unit.required' => 'Unit Name is required.',
                    'cont_dept.required' => 'Department Name is required.',
                    'supplier.required' => 'Supplier Name is required.',
                    'machine_name.required' => 'Machine Name is required.',
                ];

            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $id = $this->machine->store();
                $files = $request->file('useeafterfix');
                // dd( $files);
                if (!empty($files)) {
                    $destinationPath = public_path('storage/machinery/machine');
                    if (!File::exists($destinationPath)) {
                        File::makeDirectory($destinationPath, 0777, true, true);
                    }
                    if ($files && is_array($files)) {
                        foreach ($files as $file) {
                            $fileName = Str::uuid()->toString() . '.' . $file->getClientOriginalExtension();
                            $fileExt = $file->getClientOriginalExtension();
                            $fileSize = $file->getSize();
                            $fileType = $file->getMimeType();
                            $file->move($destinationPath, $fileName);
                            $filePath = 'storage/machinery/machine/' . $fileName;
                            $this->machimgs->store_image((int) $id->id, $fileName, $fileExt, $fileSize, $filePath, $fileType);
                        }
                    }
                    if (!$files) {
                        throw new Exception("No images uploaded.");
                    }
                }
                Session::flash('success', 'Your data has been created successfully!');
            } catch (Exception $ex) {
                dd($ex);
                Session::flash('error', 'Something went wrong, Please try after sometimes!');
            }
            return redirect(admin_url('machinary/machine'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', 'Something went wrong, Please try after sometimes!');
            return redirect(admin_url('machinary/machine'));
        }
    }
 public function machine_exportPdf(Request $request)
    {
        try {
            $allData = $this->machine->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', 'No data found');
            }
            $header = [
                __("common.sno"),
                'Machine ID',
                'Machine Name',
                'Supplier Name',
                __('common.company_name'),
                __('common.loc_name'),
                __('common.unit_name'),
                __('common.dept_name'),
                'Created Date'
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => "Machine Details",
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
            $view = view('machinery_management.master.machine.export_pdf', $data);
            $html = $view->render();
            $mpdf->WriteHTML($html);
            $filename = "Machine.pdf";
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function  machine_ExportExcel(Request $request)
    {
        try {
            $allData = $this->machine->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', 'No data found');
            }
            $header = [
                __("common.sno"),
                'Machine ID',
                'Machine Name',
                'Supplier Name',
                __('common.company_name'),
                __('common.loc_name'),
                __('common.unit_name'),
                __('common.dept_name'),
                'Created Date'
            ];
            $i = 1;
            foreach ($allData as $data) {
                $export = [];
                $export[] =  $i;
                $export[] = $data->mach_unique_id ?? '-';
                $export[] = $data->model_name ?? '-';
                $export[] = $data->supplier_name ?? '-';
                $export[] = $data->company_name ?? '-';
                $export[] = $data->location_name ?? '-';
                $export[] = $data->unit_name ?? '-';
                $export[] = $data->department_name ?? '-';
                $export[] = $data->created_at ? Displaydateformat($data->created_at) : '-';
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload('Machine.xlsx')
                ->addHeader($header)
                ->addRows(
                    $exportData
                );
        } catch (Exception $ex) {
            report($ex);
        }
    }
     public function machine_delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->machine->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => 'Machine  Details deleted successfully'], 200);
        } catch (Exception $ex) {
            dd($ex);
            return response()->json(['status' => 'error', 'msg' => 'Please try after some time'], 406);
        }
    }

     public function machine_view(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $listMachinedata = $this->machine->getmachinedata($id);
            $image = $this->machimgs->view($id);
            $warrantyTypes = [
                1 => 'Days',
                2 => 'Week',
                3 => 'Month',
                4 => 'Year',
            ];
            $data = array(
                'listMachinedata' => $listMachinedata,
                'warrantyTypes' => $warrantyTypes,
                'image' => $image,
            );
            return view('machinery_management.master.machine.view', $data);
        } catch (Exception $error) {
            dd($error);
            report($error->getMessage());
        }
    }
     public function machine_edit(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $machine  = $this->machine->select('*')->where('status', '1')
                ->where('id', $id)
                ->first();
            $machineimage = $this->machimgs->view($id);
            $companyList  = $this->company->select('id', 'company_name')->where('status', '1')->get();
            $supplierList  = $this->supplier->getsupplier( $machine ['supplier']);
            $user_id = Auth::id();
            $currentDateTime = Carbon::now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s');
            $username = getUserRoleName($user_id);
                $data = array(
                'machine' => $machine,
                'machineimage' => $machineimage,
                'companyList' => $companyList,
                'supplierList' => $supplierList,
                'user_id' => $user_id,
                'currentDateTime' => $currentDateTime,
                'username' => $username,
            );
            return view('machinery_management.master.machine.edit', $data);
        } catch (Exception $error) {
            dd($error);
            report($error->getMessage());
        }
    }

     public function machine_update(Request $request)
    {
        try {
            $id = decryptId($request->id);
             $rules = [
                    'cont_company' => 'required|string|max:255',
                    'cont_location' => 'required|string|max:255',
                    'cont_unit' => 'required|string|max:255',
                    'cont_dept' => 'required|string|max:255',
                    'supplier' => 'required|string|max:255',
                    'machine_name' => 'required|string|max:255',
                ];
                $messages = [
                    'cont_company.required' => 'Company Name is required.',
                    'cont_location.required' => 'Location Name is required.',
                    'cont_unit.required' => 'Unit Name is required.',
                    'cont_dept.required' => 'Department Name is required.',
                    'supplier.required' => 'Supplier Name is required.',
                    'machine_name.required' => 'Machine Name is required.',
                ];

            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            $this->machine->updates();
            $files = $request->file('useeafterfix') ?? [];
            $destinationPath = public_path('storage/macervations');
            $mac_att_ids = $request->mac_att_id ? array_map('decryptId', $request->mac_att_id) : [];
            $mac_file_paths = $request->mac_file_paths ?? [];
            foreach ($files as $index => $file) {
                if ($file) {
                    $fileName = Str::uuid() . '.' . $file->getClientOriginalExtension();
                    $fileExt = $file->getClientOriginalExtension();
                    $fileSize = $file->getSize();
                    $fileType = $file->getMimeType();
                    $file->move($destinationPath, $fileName);
                    $filePath = 'storage/macervations/' . $fileName;
                    if (!empty($mac_file_paths[$index])) {
                        $mac_att_ids = $mac_file_paths[$index];
                        $this->machimgs->updates($id, $mac_att_ids,   $fileName, $fileExt, $fileSize, $filePath, $fileType);
                    } else {
                        $this->machimgs->store_image($id, $fileName, $fileExt, $fileSize, $filePath, $fileType);
                    }
                }
            }

            Session::flash('success', 'Your data has been updated successfully!');
            return redirect(admin_url('machinary/machine'));
        } catch (Exception $ex) {
            report($ex);
            Session::flash('error', 'Something went wrong, Please try after sometimes!');
            return redirect(admin_url('machinary/machine'));
        }
    }
}
