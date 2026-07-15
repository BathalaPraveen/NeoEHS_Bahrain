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
                                $btn .= '<a href="javascript:void(0);" class="recordDelete1" data-id="' . encryptId($row->id) . '" title="' . __('common.delete') . '">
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
                    return response()->json(['status' => 'error', 'msg' => __('common.something_went_wrong')], 406);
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
                'maintenance_type' => __('machinery.maintenance_type_required'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $categorydata = $this->maintenance_type->store();
                Session::flash('success', __('common.created_success_msg'));
            } catch (Exception $ex) {
                dd($ex);
                report($ex);
                Session::flash('error', __('common.message_error'));
            }
            return redirect(admin_url('machinary/maintenance_type'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', __('common.message_error'));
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
            return response()->json(['success' => false, 'message' => __('common.data_not_found')]);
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
                'edit_maintenance_type.required' => __('machinery.maintenance_type_required'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            $this->maintenance_type->updates($id);
            Session::flash('success', __('common.updated_success_msg'));
            return redirect(admin_url('machinary/maintenance_type'));
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
            Session::flash('error', __('common.message_error'));
            return redirect(admin_url('machinary/maintenance_type'));
        }
    }
    public function Delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->maintenance_type->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => __('machinery.maintenance_type_deleted_success')], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => __('common.something_went_wrong')], 406);
        }
    }
    public function exportPdf(Request $request)
    {
        try {
            $allData = $this->maintenance_type->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.no_data_found'));
            }
            $header = [
                __("common.sno"),
                __('machinery.maintenance_type'),
                __("common.created_date"),
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => __('machinery.maintenance_type_details'),
            );
            $property = [
                'tempDir' => public_path('pdf/temp/'),
                'mode' => 'utf-8',
                'format' => 'A4',
                'default_font' => 'dejavusans',
                'directionality' => app()->getLocale() == 'ar' ? 'rtl' : 'ltr'
            ];
            $mpdf = new \Mpdf\Mpdf($property);
            $mpdf->setAutoTopMargin = 'stretch';
            $mpdf->SetWatermarkText("NEOEHS", 0.2, 45);
            $mpdf->showWatermarkText = true;
            $view = view('machinery_management.master.maintenance_type.export_pdf', $data);
            $html = $view->render();
            if (app()->getLocale() != 'ar') {
                $mpdf->autoScriptToLang = true;
                $mpdf->autoLangToFont = true;
            }
            $mpdf->WriteHTML($html);
            $filename = __('machinery.maintenance_type') . ".pdf";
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
                return redirect()->back()->with('error', __('common.no_data_found'));
            }
            $header = [
                __("common.sno"),
                __('machinery.maintenance_type'),
                __("common.created_date")
            ];
            $i = 1;
            foreach ($allData as $data) {
                $export = [];
                $export[] =  $i;
                $export[] =  $data->maintenance_type;
                $export[] =  Displaydateformat($data->created_at);
                 if (app()->getLocale() == 'ar') {
                    $export = array_reverse($export);
                }
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload(__('machinery.maintenance_type') . '.xlsx')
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
                                $btn .= '<a href="javascript:void(0);" class="recordDelete1" data-id="' . encryptId($row->id) . '" title="' . __('common.delete') . '">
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
                    return response()->json(['status' => 'error', 'msg' => __('common.something_went_wrong')], 406);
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
                'sparepart_name' => __('machinery.spare_part_name_required'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $spareparts = $this->sparepart->store();
                Session::flash('success', __('common.created_success_msg'));
            } catch (Exception $ex) {
                dd($ex);
                report($ex);
                Session::flash('error', __('common.message_error'));
            }
            return redirect(admin_url('machinary/spare_parts'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', __('common.message_error'));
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
            return response()->json(['success' => false, 'message' => __('common.data_not_found')]);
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
                'edit_sparepart_name.required' => __('machinery.spare_part_name_required'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            $this->sparepart->updates($id);
            Session::flash('success', __('common.updated_success_msg'));
            return redirect(admin_url('machinary/spare_parts'));
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
            Session::flash('error', __('common.message_error'));
            return redirect(admin_url('machinary/spare_parts'));
        }
    }
    public function Spare_Parts_Delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->sparepart->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => __('machinery.spare_part_deleted_success')], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => __('common.something_went_wrong')], 406);
        }
    }
    public function Spare_Parts_exportPdf(Request $request)
    {
        try {
            $allData = $this->sparepart->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.no_data_found'));
            }
            $header = [
                __("common.sno"),
                __('machinery.spare_part_name'),
                __("common.created_date"),
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => __('machinery.spare_part_details'),
            );
           $property = [
                'tempDir' => public_path('pdf/temp/'),
                'mode' => 'utf-8',
                'format' => 'A4',
                'default_font' => 'dejavusans',
                'directionality' => app()->getLocale() == 'ar' ? 'rtl' : 'ltr'
            ];
            $mpdf = new \Mpdf\Mpdf($property);
            $mpdf->setAutoTopMargin = 'stretch';
            $mpdf->SetWatermarkText("NEOEHS", 0.2, 45);
            $mpdf->showWatermarkText = true;
            $view = view('machinery_management.master.spare_parts.export_pdf', $data);
            $html = $view->render();
             if (app()->getLocale() != 'ar') {
                $mpdf->autoScriptToLang = true;
                $mpdf->autoLangToFont = true;
            }
            $mpdf->WriteHTML($html);
            $filename = __('machinery.spare_part') . ".pdf";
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
                return redirect()->back()->with('error', __('common.no_data_found'));
            }
            $header = [
                __("common.sno"),
                __('machinery.spare_part_name'),
                __("common.created_date")
            ];
            $i = 1;
            foreach ($allData as $data) {
                $export = [];
                $export[] =  $i;
                $export[] =  $data->sparepart_name;
                $export[] =  Displaydateformat($data->created_at);
                 if (app()->getLocale() == 'ar') {
                    $export = array_reverse($export);
                }
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload(__('machinery.spare_part') . '.xlsx')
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
                                $btn .= '<a href="' . admin_url('machinary/supplier/edit/' . encryptId($row->id)) . '" class=" " title="' . __('common.edit') . '"><i class="fa-solid fa-pen-to-square text-info"></i> ';
                            }
                            if (CheckUserPermission('view')) {
                                $btn .= '<a href="' . admin_url('machinary/supplier/view/' . encryptId($row->id)) . '" class=" " title="' . __('common.view') . '"><i class="fa-solid fa-eye text-info"></i> ';
                            }
                            if (CheckUserPermission('delete')) {
                                $btn .= '<a href="javascript:void(0);"  data-id="' . encryptId($row->id) .  '" class="recordDelete1" title="' . __('common.delete') . '"><i class="fa-solid fa-trash text-danger" ></i></i></a> ';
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
                    return response()->json(['status' => 'error', 'msg' => __('common.something_went_wrong')], 406);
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
                'company_name' => __('machinery.supplier_company_name_required'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $supplier = $this->supplier->store();
                Session::flash('success', __('common.created_success_msg'));
            } catch (Exception $ex) {
                dd($ex);
                report($ex);
                Session::flash('error', __('common.message_error'));
            }
            return redirect(admin_url('machinary/supplier'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', __('common.message_error'));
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
                'company_name.required' => __('machinery.supplier_company_name_required'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            $this->supplier->updates();
            Session::flash('success', __('common.updated_success_msg'));
            return redirect(admin_url('machinary/supplier'));
        } catch (Exception $ex) {
            report($ex);
            Session::flash('error', __('common.message_error'));
            return redirect(admin_url('machinary/supplier'));
        }
    }
    public function supplier_delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->supplier->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => __('machinery.supplier_deleted_success')], 200);
        } catch (Exception $ex) {
            dd($ex);
            return response()->json(['status' => 'error', 'msg' => __('common.something_went_wrong')], 406);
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
                return redirect()->back()->with('error', __('common.no_data_found'));
            }
            $header = [
                __("common.sno"),
                __('machinery.supplier_id'),
                __('machinery.supplier_company_name'),
                __('machinery.contact_person'),
                __('machinery.email_id'),
                __('common.created_date')
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => __('machinery.supplier_details'),
            );
            $property = [
                'tempDir' => public_path('pdf/temp/'),
                'mode' => 'utf-8',
                'format' => 'A4',
                'default_font' => 'dejavusans',
                'directionality' => app()->getLocale() == 'ar' ? 'rtl' : 'ltr'
            ];
            $mpdf = new \Mpdf\Mpdf($property);
            $mpdf->setAutoTopMargin = 'stretch';
            $mpdf->SetWatermarkText("NEOEHS", 0.2, 45);
            $mpdf->showWatermarkText = true;
            $view = view('machinery_management.master.supplier.export_pdf', $data);
            $html = $view->render();
            if (app()->getLocale() != 'ar') {
                $mpdf->autoScriptToLang = true;
                $mpdf->autoLangToFont = true;
            }
            $mpdf->WriteHTML($html);
            $filename = __('machinery.supplier') . ".pdf";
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
                return redirect()->back()->with('error', __('common.no_data_found'));
            }
            $header = [
                __("common.sno"),
                __('machinery.supplier_id'),
                __('machinery.supplier_company_name'),
                __('machinery.contact_person'),
                __('machinery.email_id'),
                __('common.created_date')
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
                 if (app()->getLocale() == 'ar') {
                    $export = array_reverse($export);
                }
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload(__('machinery.supplier') . '.xlsx')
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
                                $btn .= '<a href="' . admin_url('machinary/machine/edit/' . encryptId($row->id)) . '" class=" " title="' . __('common.edit') . '"><i class="fa-solid fa-pen-to-square text-info"></i> ';
                            }
                            if (CheckUserPermission('view')) {
                                $btn .= '<a href="' . admin_url('machinary/machine/view/' . encryptId($row->id)) . '" class=" " title="' . __('common.view') . '"><i class="fa-solid fa-eye text-info"></i> ';
                            }
                            if (CheckUserPermission('delete')) {
                                $btn .= '<a href="javascript:void(0);"  data-id="' . encryptId($row->id) .  '" class="recordDelete1" title="' . __('common.delete') . '"><i class="fa-solid fa-trash text-danger" ></i></i></a> ';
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
                    return response()->json(['status' => 'error', 'msg' => __('common.something_went_wrong')], 406);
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
                    'cont_company.required' => __('machinery.company_name_required'),
                    'cont_location.required' => __('machinery.location_name_required'),
                    'cont_unit.required' => __('machinery.unit_name_required'),
                    'cont_dept.required' => __('machinery.department_name_required'),
                    'supplier.required' => __('machinery.supplier_name_required'),
                    'machine_name.required' => __('machinery.machine_name_required'),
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
                Session::flash('success', __('common.created_success_msg'));
            } catch (Exception $ex) {
                dd($ex);
                Session::flash('error', __('common.message_error'));
            }
            return redirect(admin_url('machinary/machine'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', __('common.message_error'));
            return redirect(admin_url('machinary/machine'));
        }
    }
 public function machine_exportPdf(Request $request)
    {
        try {
            $allData = $this->machine->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.no_data_found'));
            }
            $header = [
                __("common.sno"),
                __('machinery.machine_id'),
                __('machinery.machine_name'),
                __('machinery.supplier_name'),
                __('common.company_name'),
                __('common.loc_name'),
                __('common.unit_name'),
                __('common.dept_name'),
                __('common.created_date')
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => __('machinery.machine_details'),
            );
            $property = [
                'tempDir' => public_path('pdf/temp/'),
                'mode' => 'utf-8',
                'format' => 'A4',
                'default_font' => 'dejavusans',
                'directionality' => app()->getLocale() == 'ar' ? 'rtl' : 'ltr'
            ];
            $mpdf = new \Mpdf\Mpdf($property);
            $mpdf->setAutoTopMargin = 'stretch';
            $mpdf->SetWatermarkText("NEOEHS", 0.2, 45);
            $mpdf->showWatermarkText = true;
            $view = view('machinery_management.master.machine.export_pdf', $data);
            $html = $view->render();
             if (app()->getLocale() != 'ar') {
                $mpdf->autoScriptToLang = true;
                $mpdf->autoLangToFont = true;
            }
            $mpdf->WriteHTML($html);
            $filename = __('machinery.machine') . ".pdf";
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
                return redirect()->back()->with('error', __('common.no_data_found'));
            }
            $header = [
                __("common.sno"),
                __('machinery.machine_id'),
                __('machinery.machine_name'),
                __('machinery.supplier_name'),
                __('common.company_name'),
                __('common.loc_name'),
                __('common.unit_name'),
                __('common.dept_name'),
                __('common.created_date')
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
                 if (app()->getLocale() == 'ar') {
                    $export = array_reverse($export);
                }
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload(__('machinery.machine') . '.xlsx')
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
            return response()->json(['status' => 'success', 'msg' => __('machinery.machine_deleted_success')], 200);
        } catch (Exception $ex) {
            dd($ex);
            return response()->json(['status' => 'error', 'msg' => __('common.something_went_wrong')], 406);
        }
    }
     public function machine_view(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $listMachinedata = $this->machine->getmachinedata($id);
            $image = $this->machimgs->view($id);
            $warrantyTypes = [
                1 => __('machinery.days'),
                2 => __('machinery.week'),
                3 => __('machinery.month'),
                4 => __('machinery.year'),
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
                    'cont_company.required' => __('machinery.company_name_required'),
                    'cont_location.required' => __('machinery.location_name_required'),
                    'cont_unit.required' => __('machinery.unit_name_required'),
                    'cont_dept.required' => __('machinery.department_name_required'),
                    'supplier.required' => __('machinery.supplier_name_required'),
                    'machine_name.required' => __('machinery.machine_name_required'),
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
            Session::flash('success', __('common.updated_success_msg'));
            return redirect(admin_url('machinary/machine'));
        } catch (Exception $ex) {
            report($ex);
            Session::flash('error', __('common.message_error'));
            return redirect(admin_url('machinary/machine'));
        }
    }
}