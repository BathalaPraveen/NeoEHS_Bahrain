<?php
namespace App\Http\Controllers\Admin\Master;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Spatie\SimpleExcel\SimpleExcelWriter;
use Illuminate\Support\Facades\File;
use Str;
use Illuminate\Support\Facades\Auth;
use Session;
use Exception;
use DataTables;
use Response;
use App\Jobs\Admin\Master\ImportdepartmentJob;
use App\Models\Admin\Master\Company;
use App\Models\Admin\Master\Unit;
use App\Models\Admin\Master\Location;
use App\Models\Admin\Master\Department;
use App\Models\User;
use App\Models\UploadLog;
class DepartmentController extends Controller
{
    private $company;
    private $user;
    private $department;
    private $location;
    private $unit;
    private $uploadlog;
    public function __construct()
    {
        $this->company = new Company();
        $this->user = new User();
        $this->unit = new Unit();
        $this->location = new Location();
        $this->department = new Department();
        $this->uploadlog = new UploadLog();
    }
    public function index(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data =  $this->department->list();
                    $datatables = Datatables::of($data['data'])
                        ->addIndexColumn()
                        ->addColumn('created_at', function ($row) {
                            return Displaydateformat($row->created_at);
                        })
                        ->addColumn('action', function ($row) {
                            $btn = '';
                            if (CheckUserPermission('edit')) {
                                $btn .= '<a href="' . admin_url('department/edit/' . encryptId($row->id)) . '" class=" " title="Edit"><i class="fa-solid fa-pen-to-square text-info"></i> ';
                            }
                            if (CheckUserPermission('delete')) {
                                $btn .= '<a href="javascript:void(0);"  data-id="' . encryptId($row->id) . '"  data-login_id="' . encryptId($row->login_id) . '" class="recordDelete1" title="Delete"><i class="fa-solid fa-trash text-danger" ></i></i></a> ';
                            }
                            return $btn;
                        })
                        ->rawColumns(['action', 'created_date',])
                        ->setFilteredRecords($data['filter_records'])
                        ->setTotalRecords($data['total_records'])
                        ->skipPaging()
                        ->make(true);
                    return $datatables;
                } catch (Exception $ex) {
                    return response()->json(['status' => 'error', 'msg' => __('common.tryafter')], 406);
                }
            }
        }
        $departmentList  = $this->department->where('status', '1')->get();
        $companyList  = $this->company->where('status', '1')->get();
        $data = array(
            'companyList' => $companyList,
            'departmentList' => $departmentList,
            'company' => $request->get('company'),
            'location' => $request->get('location'),
            'unit' => $request->get('unit'),
            'department' => $request->get('department'),
            'start_date' => $request->get('start_date'),
            'end_date' => $request->get('end_date'),
            'delete_url' => admin_url('department/delete')
        );
        return view('admin.master.department.list', $data);
    }
    public function Add(Request $request)
    {
        try {
            $companyList  = $this->company->select('id', 'company_name')->where('status', '1')->get();
            $locationList  = $this->location->select('id', 'location_name')->where('status', '1')->get();
            $unitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
            $data = array(
                'companyList' => $companyList,
                'locationList' => $locationList,
                'unitList' => $unitList,
            );
            return view('admin.master.department.add', $data);
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function Store(Request $request)
    {
        try {
            $rules = [
                'department_id' => 'required',
                'company_id' => 'required',
                'location_id' => 'required',
                'unit_id' => 'required',
                'department_name' => 'required',
            ];
            $messages = [
                'department_id.required' => __('administration.deptid_req'),
                'company_id.required' => __('administration.compname_req'),
                'location_id.required' => __('administration.location_name_req'),
                'unit_id.required' => __('administration.unitname_req'),
                'department_name.required' => __('administration.deptname_req')
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $this->department->store();
                Session::flash('success', __('common.created_success_msg'));
            } catch (Exception $ex) {
                report($ex);
                Session::flash('error', __('common.something_went_wrong'));
            }
            return redirect(admin_url('department/list'));
        } catch (Exception $ex) {
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('department/list'));
        }
    }
    public function Edit(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $department = $this->department->find($id);
            $companyList  = $this->company->select('id', 'company_name')->where('status', '1')->get();
            $locationList  = $this->location->select('id', 'location_name')->where('status', '1')->get();
            $unitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
            $data = array(
                'companyList' => $companyList,
                'locationList' => $locationList,
                'unitList' => $unitList,
                'department' => $department,
            );
            return view('admin.master.department.edit', $data);
        } catch (Exception $error) {
            report($error->getMessage());
        }
    }
    public function Update(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $rules = [
                'department_id' => 'required',
                'company_id' => 'required',
                'location_id' => 'required',
                'unit_id' => 'required',
                'department_name' => 'required',
            ];
            $messages = [
                'department_id.required' => __('administration.deptid_req'),
                'company_id.required' => __('administration.compname_req'),
                'location_id.required' => __('administration.location_name_req'),
                'unit_id.required' => __('administration.unitname_req'),
                'department_name.required' => __('administration.deptname_req')
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            $this->department->updates($id);
            Session::flash('success', __('common.updated_success_msg'));
            return redirect(admin_url('department/list'));
        } catch (Exception $ex) {
            report($ex);
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('department/list'));
        }
    }
    public function Delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->department->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => __('administration.deptdelete_msg')], 200);
        } catch (Exception $ex) {
            dd($ex);
            return response()->json(['status' => 'error', 'msg' => __('common.tryafter')], 406);
        }
    }
    public function ExportExcel(Request $request)
    {
        try {
            $allData = $this->department->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __("common.dept_id"),
                __("common.company_name"),
                __("common.loc_name"),
                __("common.unit_name"),
                __("common.dept_name"),
                __("common.created_date"),
            ];
            if (app()->getLocale() == 'ar') {
                $header = array_reverse($header);
            }
            $exportData = [];
            $i = 1;
            foreach ($allData as $data) {
                $export = [];
                $export[] =  $i;
                $export[] =  $data->department_id;
                $export[] =  $data->company_name;
                $export[] =  $data->location_name;
                $export[] =  $data->unit_name;
                $export[] =  $data->department_name;
                $export[] =  Displaydateformat($data->created_at);
                if (app()->getLocale() == 'ar') {
                    $export = array_reverse($export);
                }
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload(__('common.dept') . '.xlsx')
                ->addHeader($header)
                ->addRows(
                    $exportData
                );
        } catch (Exception $ex) {
            report($ex);
        }
    }
     public function ExportPdf(Request $request)
    {
        try {
            $allData = $this->department->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __("common.dept_id"),
                __("common.company_name"),
                __("common.loc_name"),
                __("common.unit_name"),
                __("common.dept_name"),
                __("common.created_date"),
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => __('administration.dept_details'),
            );
            $property = [
                'tempDir' => public_path('pdf/temp/'),
                'mode' => 'utf-8',
                'margin_left' => 10,
                'margin_right' => 10,
                'margin_top' => 10,
                'default_font' => 'dejavusans',
                'directionality' => app()->getLocale() == 'ar' ? 'rtl' : 'ltr'
            ];
            $mpdf = new \Mpdf\Mpdf($property);
            $mpdf->setAutoTopMargin = 'stretch';
            $mpdf->SetWatermarkText("NEOEHS", 0.2, 45);
            $mpdf->showWatermarkText = true;
            $view = view('admin.master.department.pdf', $data);
            $html = $view->render();
            $mpdf->autoScriptToLang = true;
            $mpdf->autoLangToFont = true;
            $mpdf->WriteHTML($html);
            $filename = __('common.dept') . ".pdf";
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function Import(Request $request)
    {
        $data = array();
        return view('admin.master.department.import', $data);
    }
    public function ImportSubmit(Request $request)
    {
        try {
            $file = $request->file('department_upload');
            $rules = [
                'department_upload' => 'required',
            ];
            $messages = [
                'department_upload.required' => "{{ __('common.please_upload_file) }}",
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            if ($file != null) {
                $uploadpath = 'public/uploads/department';
                $folderPath = public_path('uploads/department');
                if (!File::exists($folderPath)) {
                    File::makeDirectory($folderPath, 0755, true);
                }
                $filenewname = time() . Str::random('10') . '.' . $file->getClientOriginalExtension();
                $fileName = $file->getClientOriginalName();
                $fileSize = $file->getSize();
                $fileExt = $file->getClientOriginalExtension();
                $file->move($uploadpath, $filenewname);
                $path = $uploadpath . "/" . $filenewname;
                $user_id = Auth::id();
                $insert_data = array(
                    'upload_type' => 4,
                    'upload_status' => 0,
                    'file_name' => $filenewname,
                    'file_orgname' => $fileName,
                    'file_path' => $path,
                    'file_size' => $fileSize,
                    'file_extension' => $fileExt,
                    'created_by' => $user_id,
                );
                $insert_id =  $this->uploadlog->create($insert_data)->id;
                $details = [
                    "user_id" => $user_id,
                    "log_id" => $insert_id,
                    "path" => $path,
                ];
                dispatch(new ImportdepartmentJob($details));
                // dispatch((new ImportdepartmentJob($details))->onQueue('department'));
            }
            $insert_data['log_id'] = $insert_id;
            $insert_data['Uploded_by'] = Auth::user()->toArray();
            Session::flash('success', __('administration.dept_upld_succ'));
            return redirect(admin_url('department/list'));
        } catch (Exception $ex) {
            // dd($ex);
            Session::flash('error', __('administration.dept_upld_fail'));
            return redirect(admin_url('department/list'));
        }
    }
    public function DownloadSample(Request $request)
    {
        $filedetails =  exportsamplefile('department');
        $filePath = $filedetails->sample_file;
        $customFileName = $filedetails->file_name;
        // return Response::download($filePath, $customFileName);
        return redirect(url($filePath));
    }
    public function list(Request $request, $unit_id)
    {
        $unit_id = decryptId($unit_id);
        $id = decryptId($request->id);
        $departments = $this->department->ajaxList($unit_id, $id);
        return response()->json($departments);
    }
    public function Uniquecheck(Request $request)
    {
        if ($request->ajax()) {
            $unit_id = decryptId($request->unit_id);
            $company_id = decryptId($request->company_id);
            $location_id = decryptId($request->location_id);
            $department_name = $request->department_name;
            $id = $request->id;
            if ($id == '') {
                $record = $this->department->uniqueCheck($company_id, $location_id, $unit_id, $department_name);
            } else {
                $id = decryptId($id);
                $record = $this->department->ExistuniqueCheck($company_id, $location_id, $unit_id, $department_name, $id);
            }
            if ($record->count()) {
                return Response::json(false);
            }
            return Response::json(true);
        }
    }
}
