<?php
namespace App\Http\Controllers\Admin\Master;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Spatie\SimpleExcel\SimpleExcelWriter;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Auth;
use Session;
use Exception;
use DataTables;
use Response;
use Str;
use App\Jobs\Admin\Master\ImportUnitJob;
use App\Models\Admin\Master\Company;
use App\Models\Admin\Master\Unit;
use App\Models\Admin\Master\Location;
use App\Models\Admin\Master\Department;
use App\Models\User;
use App\Models\UploadLog;
class UnitController extends Controller
{
    private $company;
    private $user;
    private $location;
    private $Department;
    private $unit;
    private $uploadlog;
    public function __construct()
    {
        $this->company = new Company();
        $this->user = new User();
        $this->Department = new Department();
        $this->unit = new Unit();
        $this->location = new Location();
        $this->uploadlog = new UploadLog();
    }
    public function index(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data =  $this->unit->list();
                    $datatables = Datatables::of($data['data'])
                        ->addIndexColumn()
                        ->addColumn('created_at', function ($row) {
                            return Displaydateformat($row->created_at);
                        })
                        ->addColumn('action', function ($row) {
                            $btn = '';
                            if (CheckUserPermission('edit')) {
                                $btn .= '<a href="' . admin_url('unit/edit/' . encryptId($row->id)) . '" class=" " title="Edit"><i class="fa-solid fa-pen-to-square text-info"></i> ';
                            }
                            if (CheckUserPermission('delete')) {
                                $btn .= '<a href="javascript:void(0);"  data-id="' . encryptId($row->id) . '"  data-login_id="' . encryptId($row->login_id) . '" class="recordDelete1" title="Delete"><i class="fa-solid fa-trash text-danger" ></i></i></a> ';
                            }
                            return $btn;
                        })
                        ->rawColumns(['action', 'created_date'])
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
        $unitList  = $this->unit->where('status', '1')->get();
        $companyList  = $this->company->where('status', '1')->get();
        $data = array(
            'companyList' => $companyList,
            'unitList' => $unitList,
            'company' => $request->get('company'),
            'location' => $request->get('location'),
            'unit' => $request->get('unit'),
            'start_date' => $request->get('start_date'),
            'end_date' => $request->get('end_date'),
            'delete_url' => admin_url('unit/delete')
        );
        return view('admin.master.unit.list', $data);
    }
    public function Add(Request $request)
    {
        try {
            $companyList  = $this->company->select('id', 'company_name')->where('status', '1')->get();
            $locList  = $this->location->select('id', 'location_name')->where('status', '1')->get();
            $data = array(
                'companyList' => $companyList,
                'locationList' => $locList,
            );
            return view('admin.master.unit.add', $data);
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function Store(Request $request)
    {
        try {
            $rules = [
                'unit_id' => 'required',
                'location_id' => 'required',
                'company_id' => 'required',
                'unit_name' => 'required',
            ];
            $messages = [
                'unit_id.required' => __('administration.unitid_req'),
                'location_id.required' => __('administration.location_name_req'),
                'company_id.required' => __('administration.compname_req'),
                'unit_name.required' => __('administration.unitname_req')
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $this->unit->store();
                Session::flash('success', __('common.created_success_msg'));
            } catch (Exception $ex) {
                report($ex);
                Session::flash('error',  __('common.something_went_wrong'));
            }
            return redirect(admin_url('unit/list'));
        } catch (Exception $ex) {
            Session::flash('error',  __('common.something_went_wrong'));
            return redirect(admin_url('unit/list'));
        }
    }
    public function Edit(Request $request)
    {
        // dd('hi');
        try {
            $id = decryptId($request->id);
            $unit = $this->unit->find($id);
            $companyList  = $this->company->select('id', 'company_name')->where('status', '1')->get();
            $locationList  = $this->location->select('id', 'location_name')->where('status', '1')->get();
            $data = array(
                'companyList' => $companyList,
                'locationList' => $locationList,
                'unit' => $unit,
            );
            return view('admin.master.unit.edit', $data);
        } catch (Exception $error) {
            // dd($error);
            report($error->getMessage());
        }
    }
    public function Update(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $rules = [
                'unit_id' => 'required',
                'location_id' => 'required',
                'company_id' => 'required',
                'unit_name' => 'required',
            ];
            $messages = [
                'unit_id.required' =>  __('administration.unitid_req'),
                'location_id.required' => __('administration.location_name_req'),
                'company_id.required' => __('administration.compname_req'),
                'unit_name.required' => __('administration.unitname_req')
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            $this->unit->updates($id);
            Session::flash('success', __('common.updated_success_msg'));
            return redirect(admin_url('unit/list'));
        } catch (Exception $ex) {
            report($ex);
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('unit/list'));
        }
    }
    public function Delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->unit->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => __('administration.unit_deletemsg')], 200);
        } catch (Exception $ex) {
            report($ex);
            return response()->json(['status' => 'error', 'msg' => __('common.tryafter')], 406);
        }
    }
    public function ExportExcel(Request $request)
    {
        try {
            $allData = $this->unit->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __("common.unit_id"),
                __("common.company_name"),
                __("common.loc_name"),
                __("common.unit_name"),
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
                $export[] =  $data->unit_id;
                $export[] =  $data->location_name;
                $export[] =  $data->company_name;
                $export[] =  $data->unit_name;
                $export[] =  Displaydateformat($data->created_at);
                if (app()->getLocale() == 'ar') {
                    $export = array_reverse($export);
                }
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload(__('common.unit') . '.xlsx')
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
            $allData = $this->unit->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __("common.unit_id"),
                __("common.company_name"),
                __("common.loc_name"),
                __("common.unit_name"),
                __("common.created_date"),
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => __("administration.unit_details"),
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
            $view = view('admin.master.unit.pdf', $data);
            $html = $view->render();
            $mpdf->autoScriptToLang = true;
            $mpdf->autoLangToFont = true;
            $mpdf->WriteHTML($html);
            $filename = __('common.unit') . ".pdf";
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function Import(Request $request)
    {
        $data = array();
        return view('admin.master.unit.import', $data);
    }
    public function ImportSubmit(Request $request)
    {
        try {
            $file = $request->file('unit_upload');
            $rules = [
                'unit_upload' => 'required',
            ];
            $messages = [
                'unit_upload.required' =>  "{{ __('common.please_upload_file) }}",
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            if ($file != null) {
                $uploadpath = 'public/uploads/unit';
                $folderPath = public_path('uploads/unit');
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
                    'upload_type' => 7,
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
                dispatch(new ImportUnitJob($details));
                //    dispatch((new ImportUnitJob($details))->onQueue('unit'));
            }
            $insert_data['log_id'] = $insert_id;
            $insert_data['Uploded_by'] = Auth::user()->toArray();
            Session::flash('success', __('administration.unit_upld_succ'));
            return redirect(admin_url('unit/list'));
        } catch (Exception $ex) {
            Session::flash('error', __('administration.unit_upld_fail'));
            return redirect(admin_url('unit/list'));
        }
    }
    public function list(Request $request, $locationId)
    {
        $locationId = decryptId($locationId);
        $id = decryptId($request->id);
        $unit = $this->unit->ajaxList($locationId, $id);
        return response()->json($unit);
    }
    public function DownloadSample(Request $request)
    {
        $filedetails =  exportsamplefile('unit');
        $filePath = $filedetails->sample_file;
        $customFileName = $filedetails->file_name;
        //return Response::download($filePath, $customFileName);
        return redirect(url($filePath));
    }
    public function Uniquecheck(Request $request)
    {
        if ($request->ajax()) {
            $company_id = decryptId($request->company_id);
            $location_id = decryptId($request->location_id);
            $unit_name = $request->unit_name;
            $id = $request->id;
            if ($id == '') {
                $record = $this->unit->uniqueCheck($unit_name, $location_id, $company_id);
            } else {
                $id = decryptId($id);
                $record = $this->unit->ExistuniqueCheck($unit_name, $location_id, $company_id, $id);
            }
            if ($record->count()) {
                return Response::json(false);
            }
            return Response::json(true);
        }
    }
}
