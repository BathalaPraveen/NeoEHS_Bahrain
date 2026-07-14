<?php
namespace App\Http\Controllers\Admin\Master;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Spatie\SimpleExcel\SimpleExcelWriter;
use Illuminate\Support\Facades\Auth;
use Session;
use Exception;
use DataTables;
use Response;
use App\Models\UploadLog;
use App\Models\Admin\Master\Project;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use App\Jobs\Admin\Master\ImportProjectJob;
class ProjectController extends Controller
{
    private $Project;
    private $uploadlog;
    public function __construct()
    {
        $this->Project = new Project();
        $this->uploadlog = new UploadLog();
    }
    public function index(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data =  $this->Project->list();
                    $datatables = Datatables::of($data['data'])
                        ->addIndexColumn()
                        ->addColumn('created_at', function ($row) {
                            return Displaydateformat($row->created_at);
                        })
                        ->addColumn('action', function ($row) {
                            $btn = '';
                            if (CheckUserPermission('edit')) {
                                $btn .= '<a href="' . admin_url('project/edit/' . encryptId($row->id)) . '" class=" " title="Edit"><i class="fa-solid fa-pen-to-square text-info"></i> ';
                            }
                            if (CheckUserPermission('delete')) {
                                $btn .= '<a href="javascript:void(0);"  data-id="' . encryptId($row->id) . '"  data-login_id="' . encryptId($row->login_id) . '" class="recordDelete1" title="Delete"><i class="fa-solid fa-trash text-danger" ></i></i></a> ';
                            }
                            return $btn;
                        })
                        ->rawColumns(['action', 'created_date',])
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
        // $userroleList  = $this->UserRole->where('status', '1')->get();
        $ProjectList  = $this->Project->where('status', '1')->get();
        $data = array(
            'ProjectList' => $ProjectList,
            'delete_url' => admin_url('project/delete')
        );
        return view('admin.master.project.list', $data);
    }
    public function Import(Request $request)
    {
        $data = array();
        return view('admin.master.project.import', $data);
    }
    public function ImportSubmit(Request $request)
    {
        try {
            $file = $request->file('project_upload');
            $rules = [
                'project_upload' => 'required',
            ];
            $messages = [
                'project_upload.required' => "{{ __('common.please_upload_file) }}",
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            if ($file != null) {
                $uploadpath = 'public/uploads/project';
                $folderPath = public_path('uploads/project');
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
                    'upload_type' => 6,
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
                dispatch(job: new ImportProjectJob($details));
            }
            $insert_data['log_id'] = $insert_id;
            $insert_data['Uploded_by'] = Auth::user()->toArray();
            Session::flash('success', __('administration.project_upl_succ'));
            return redirect(admin_url('project/list'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', __('administration.project_upl_fail'));
            return redirect(admin_url('project/list'));
        }
    }
    public function Add(Request $request)
    {
        try {
            return view('admin.master.project.add');
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function Store(Request $request)
    {
        try {
            $rules = [
                'project_id' => 'required',
                'project_name' => 'required',
            ];
            $messages = [
                'project_id.required' => __('administration.enter_projectid'),
                'project_name.required' => __('administration.enter_projectname')
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $project = $this->Project->store();
                Session::flash('success', __('common.created_success_msg'));
            } catch (Exception $ex) {
                //   dd($ex);
                report($ex);
                Session::flash('error', __('common.something_went_wrong'));
            }
            return redirect(admin_url('project/list'));
        } catch (Exception $ex) {
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('project/list'));
        }
    }
    public function Edit(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $project = $this->Project->find($id);
            $data = array(
                'project' => $project,
            );
            return view('admin.master.project.edit', $data);
        } catch (Exception $error) {
            report($error->getMessage());
        }
    }
    public function Update(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $rules = [
                'project_id' => 'required',
                'project_name' => 'required',
            ];
            $messages = [
                'project_id.required' => __('administration.enter_projectid'),
                'project_name.required' => __('administration.enter_projectname')
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            $this->Project->updates($id);
            Session::flash('success', __('common.updated_success_msg'));
            return redirect(admin_url('project/list'));
        } catch (Exception $ex) {
            report($ex);
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('project/list'));
        }
    }
    public function Uniquecheck(Request $request)
    {
        if ($request->ajax()) {
            $project_name = $request->project_name;
            $id = $request->id;
            if ($id == '') {
                $record = $this->Project->uniqueCheck($project_name);
            } else {
                $id = decryptId($id);
                $record = $this->Project->ExistuniqueCheck($project_name, $id);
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
            $this->Project->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => __('administration.project_delete_succ')], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => __('common.tryafter')], 406);
        }
    }
    public function ExportExcel(Request $request)
    {
        try {
            $allData = $this->Project->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __("common.project_id"),
                __("common.proj_name"),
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
                $export[] =  $data->project_id;
                $export[] =  $data->project_name;
                $export[] =  Displaydateformat($data->created_at);
                if (app()->getLocale() == 'ar') {
                    $export = array_reverse($export);
                }
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload(__('administration.project') . '.xlsx')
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
            $allData = $this->Project->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error',  __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __("common.project_id"),
                __("common.proj_name"),
                __("common.created_date"),
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => __('administration.project_details'),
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
            $view = view('admin.master.project.pdf', $data);
            $html = $view->render();
            $mpdf->autoScriptToLang = true;
            $mpdf->autoLangToFont = true;
            $mpdf->WriteHTML($html);
            $filename = __('administration.project') . ".pdf";
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function DownloadSample(Request $request)
    {
        $filedetails =  exportsamplefile('project');
        $filePath = $filedetails->sample_file;
        $customFileName = $filedetails->file_name;
        //return Response::download($filePath, $customFileName);
        return redirect(url($filePath));
    }
}
