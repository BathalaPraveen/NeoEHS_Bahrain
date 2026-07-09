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
use App\Models\Admin\Master\Company;
use App\Models\Admin\Master\Unit;
use App\Models\Admin\Master\Location;
use App\Models\Admin\Master\Department;
use App\Models\User;
use App\Models\UploadLog;
use App\Jobs\Admin\Master\ImportCompanyJob;
class CompanyController extends Controller
{
    private $company;
    private $unit;
    private $location;
    private $department;
    private $user;
    private $uploadlog;
    public function __construct()
    {
        $this->company = new Company();
        $this->unit = new Unit();
        $this->location = new Location();
        $this->department = new Department();
        $this->user = new User();
        $this->uploadlog = new UploadLog();
    }
    public function index(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data =  $this->company->list();
                    $datatables = Datatables::of($data['data'])
                        ->addIndexColumn()
                        ->addColumn('created_at', function ($row) {
                            return Displaydateformat($row->created_at);
                        })
                        ->addColumn('action', function ($row) {
                            $btn = '';
                            if (CheckUserPermission('edit')) {
                                $btn .= '<a href="' . admin_url('company/edit/' . encryptId($row->id)) . '" class=" " title="Edit"><i class="fa-solid fa-pen-to-square text-info"></i> ';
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
        $companyList  = $this->company->where('status', '1')->get();
        $data = array(
            'companyList' => $companyList,
            'company' => $request->get('company'),
            'start_date' => $request->get('start_date'),
            'end_date' => $request->get('end_date'),
            'delete_url' => admin_url('company/delete')
        );
        return view('admin.master.company.list', $data);
    }
    public function Add(Request $request)
    {
        try {
            $data = array();
            return view('admin.master.company.add', $data);
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function Store(Request $request)
    {
        try {
            $rules = [
                'company_name' => 'required',
                'short_name' => 'required',
            ];
            $messages = [
                'company_name.required' => __('administration.ent_compname'),
                'short_name.required' => __('administration.ent_shortname'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $company = $this->company->store();
                Session::flash('success', __('common.created_success_msg'));
            } catch (Exception $ex) {
                report($ex);
                Session::flash('error', __('common.something_went_wrong'));
            }
            return redirect(admin_url('company/list'));
        } catch (Exception $ex) {
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('company/list'));
        }
    }
    public function Edit(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $company = $this->company->find($id);
            $data = array(
                'company' => $company,
            );
            return view('admin.master.company.edit', $data);
        } catch (Exception $error) {
            report($error->getMessage());
        }
    }
    public function Update(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $rules = [
                'company_name' => 'required',
                'short_name' => 'required',
            ];
            $messages = [
                'company_name.required' => __('administration.ent_compname'),
                'short_name.required' => __('administration.ent_shortname'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            $this->company->updates($id);
            Session::flash('success', __('common.updated_success_msg'));
            return redirect(admin_url('company/list'));
        } catch (Exception $ex) {
            report($ex);
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('company/list'));
        }
    }
    public function Uniquecheck(Request $request)
    {
        // dd($request);
        if ($request->ajax()) {
            $company_name = $request->company_name;
            $id = $request->id;
            if ($id == '') {
                $record = $this->company->uniqueCheck($company_name);
            } else {
                $id = decryptId($id);
                $record = $this->company->ExistuniqueCheck($company_name, $id);
            }
            if ($record->count()) {
                return Response::json(false);
            }
            return Response::json(true);
        }
    }
    public function Delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->company->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => __('administration.compdeleted_success')], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => __('common.tryafter')], 406);
        }
    }
    public function Import(Request $request)
    {
        $data = array();
        return view('admin.master.company.import', $data);
    }
    public function ImportSubmit(Request $request)
    {
        try {
            $file = $request->file('company_upload');
            $rules = [
                'company_upload' => 'required',
            ];
            $messages = [
                'company_upload.required' => "{{ __('common.please_upload_file) }}",
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            if ($file != null) {
                $uploadpath = 'public/uploads/company';
                $folderPath = public_path('uploads/company');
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
                    'upload_type' => 8,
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
                dispatch(job: new ImportCompanyJob($details));
                //    dispatch((new ImportCompanyJob($details))->onQueue('company'));
            }
            $insert_data['log_id'] = $insert_id;
            $insert_data['Uploded_by'] = Auth::user()->toArray();
            Session::flash('success', __('administration.comp_upld_succ'));
            return redirect(admin_url('company/list'));
        } catch (Exception $ex) {
            // dd($ex);
            Session::flash('error', __('administration.comp_upld_fail'));
            return redirect(admin_url('company/list'));
        }
    }
    public function ExportExcel(Request $request)
    {
        try {
            $allData = $this->company->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __("common.company_id"),
                __("common.company_name"),
                __("common.short_name"),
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
                $export[] =  $data->company_id;
                $export[] =  $data->company_name;
                $export[] =  $data->short_name;
                $export[] =  Displaydateformat($data->created_at);
                if (app()->getLocale() == 'ar') {
                    $export = array_reverse($export);
                }
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload(__('administration.comp') . '.xlsx')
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
            $allData = $this->company->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error',  __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __("common.company_id"),
                __("common.company_name"),
                __("common.short_name"),
                __("common.created_date"),
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => __("administration.compdetails"),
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
            $view = view('admin.master.company.pdf', $data);
            $html = $view->render();
            $mpdf->autoScriptToLang = true;
            $mpdf->autoLangToFont = true;
            $mpdf->WriteHTML($html);
            $filename = __('administration.comp') . ".pdf";
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function DownloadSample(Request $request)
    {
        $filedetails =  exportsamplefile('company');
        $filePath = $filedetails->sample_file;
        $customFileName = $filedetails->file_name;
        //return Response::download($filePath, $customFileName);
        return redirect(url($filePath));
    }
}
