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

use App\Models\Admin\Master\Designation;
use App\Models\UploadLog;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use App\Models\UserRole;
use App\Jobs\Admin\Master\ImportDesginationJob;

class DesignationController extends Controller
{
    private $company;
    private $unit;
    // private $location;
    private $department;
    private $user;
    private $uploadlog;
    private $UserRole;
    private $Designation;

    public function __construct()
    {

        // $this->company = new Company();
        // $this->unit = new Unit();
        // $this->location = new Location();
        // $this->department = new Department();
        // $this->user = new User();
        $this->uploadlog = new UploadLog();
        $this->UserRole = new UserRole();
        $this->Designation = new Designation();
    }

    public function index(Request $request)
    {

        if (Auth::check()) {
            if ($request->ajax()) {


                try {
                    $data =  $this->Designation->list();
                    //   dd($data);
                    $datatables = Datatables::of($data['data'])
                        ->addIndexColumn()
                        ->addColumn('created_at', function ($row) {
                            return Displaydateformat($row->created_at);
                        })
                        ->editColumn('role_name', function ($row) {
                            return $row->role_name;
                        })
                        ->addColumn('action', function ($row) {
                            $btn = '';
                            if (CheckUserPermission('edit')) {
                            $btn .= '<a href="' . admin_url('designation/edit/' . encryptId($row->id)) . '" class=" " title="Edit"><i class="fa-solid fa-pen-to-square text-info"></i> ';
                            }
                            if (CheckUserPermission('delete')) {
                            $btn .= '<a href="javascript:void(0);"  data-id="' . encryptId($row->id) . '"  data-login_id="' . encryptId($row->login_id) . '" class="recordDelete1" title="Delete"><i class="fa-solid fa-trash text-danger" ></i></i></a> ';
                            }
                            return $btn;
                        })
                        ->rawColumns(['action', 'created_date', 'role_name'])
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
        $userroleList  = $this->UserRole->where('status', '1')->get();
        $DesignationList  = $this->Designation->where('status', '1')->get();
        $data = array(
            'userroleList' => $userroleList,
            'DesignationList' => $DesignationList,
            'delete_url' => admin_url('designation/delete')
        );
        return view('admin.master.designation.list', $data);
    }

    public function Import(Request $request)
    {
        $data = array();
        return view('admin.master.designation.import', $data);
    }
    public function ImportSubmit(Request $request)
    {
        try {
            $file = $request->file('designation_upload');
            $rules = [
                'designation_upload' => 'required',
            ];
            $messages = [
                'designation_upload.required' => 'Please upload a file',
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            if ($file != null) {
                $uploadpath = 'public/uploads/designation';
                $folderPath = public_path('uploads/designation');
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
                    'upload_type' => 5,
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
                dispatch(job: new ImportDesginationJob($details));
            }
            $insert_data['log_id'] = $insert_id;
            $insert_data['Uploded_by'] = Auth::user()->toArray();
            Session::flash('success', __('Designation uploaded sucessfully'));
            return redirect(admin_url('designation/list'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', __('Designation upload failed'));
            return redirect(admin_url('designation/list'));
        }
    }

    public function Add(Request $request)
    {

        try {

            $userroleList  = $this->UserRole->select('id', 'role_name')->where('status', '1')->get();
            $data = array(
                'userroleList' => $userroleList
            );
            // dd("hii");
            return view('admin.master.designation.add', $data);
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function Store(Request $request)
    {
        try {
            $rules = [
                'designation_id' => 'required',
                'designation_name' => 'required',
                'user_role' => 'required',
            ];
            $messages = [
                'designation_id.required' => 'Please enter Designation ID',
                'designation_name.required' => 'Please enter Designation Name',
                'user_role.required' => 'Please Select User Role',
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $designation = $this->Designation->store();
                Session::flash('success', 'Your data has been created successfully!');
            } catch (Exception $ex) {
                report($ex);
                Session::flash('error', 'Something went wrong, Please try after sometimes!');
            }
            return redirect(admin_url('designation/list'));
        } catch (Exception $ex) {
            Session::flash('error', 'Something went wrong, Please try after sometimes!');
            return redirect(admin_url('designation/list'));
        }
    }

    public function Edit(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $designationList  = $this->UserRole->select('id', 'role_name')->where('status', '1')->get();
            $designation = $this->Designation->find($id);
            $data = array(
                'designationList' => $designationList,
                'designation' => $designation,
            );
            return view('admin.master.designation.edit', $data);
        } catch (Exception $error) {
            report($error->getMessage());
        }
    }
    public function Update(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $rules = [
                'designation_id' => 'required',
                'designation_name' => 'required',
                'user_role' => 'required',
            ];
            $messages = [
                'designation_id.required' => 'Please enter Designation ID',
                'designation_name.required' => 'Please enter Designation Name',
                'user_role.required' => 'Please enter User Role',
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            $this->Designation->updates($id);
            Session::flash('success', 'Your data has been updated successfully!');
            return redirect(admin_url('designation/list'));
        } catch (Exception $ex) {
            report($ex);
            Session::flash('error', 'Something went wrong, Please try after sometimes!');
            return redirect(admin_url('designation/list'));
        }
    }
    public function Uniquecheck(Request $request)
    {
        if ($request->ajax()) {
            $designation_name = $request->designation_name;
            $id = $request->id;
            if ($id == '') {
                $record = $this->Designation->uniqueCheck($designation_name);
            } else {
                $id = decryptId($id);
                $record = $this->Designation->ExistuniqueCheck($designation_name, $id);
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
            $this->Designation->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => 'Designation deleted successfully'], 200);
        } catch (Exception $ex) {

            return response()->json(['status' => 'error', 'msg' => 'Please try after some time'], 406);
        }
    }
    public function ExportExcel(Request $request)
    {
        try {
            // dd("dkjn");
            $allData = $this->Designation->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', 'No data found');
            }
            $header = [
                __("common.sno"),
                'Designation ID',
                'Designation Name',
                'User Role',
                __("common.created_date"),
            ];
            $i = 1;
            foreach ($allData as $data) {
                $export = [];
                $export[] =  $i;
                $export[] =  $data->designation_id;
                $export[] =  $data->designation_name;
                $export[] =  $data->role_name;
                $export[] =  Displaydateformat($data->created_at);
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload('Designation Master.xlsx')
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
            $allData = $this->Designation->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', 'No data found');
            }
            $header = [
                __("common.sno"),
                'Designation ID',
                'Designation Name',
                'User Role',
                __("common.created_date"),
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => "Designation Details",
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
            $view = view('admin.master.designation.pdf', $data);
            $html = $view->render();
            $mpdf->WriteHTML($html);
            $filename = "Designation Master.pdf";
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
        }
    }

    public function DownloadSample(Request $request)
    {
        $filedetails =  exportsamplefile('designation');
        $filePath = $filedetails->sample_file;
        $customFileName = $filedetails->file_name;
        //return Response::download($filePath, $customFileName);
        return redirect(url($filePath));
    }

    public function list(Request $request, $roleId)
    {
        $roleId = decryptId($roleId);

        $id = decryptId($request->id);
        $designation = $this->Designation->ajaxList($roleId, $id);
        // dd(   $locations);
        return response()->json($designation);
    }
}
