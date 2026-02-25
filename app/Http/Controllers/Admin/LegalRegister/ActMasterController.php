<?php

namespace App\Http\Controllers\Admin\LegalRegister;

use App\Http\Controllers\Controller;

use Str;
use Exception;
use Yajra\DataTables\Facades\DataTables;
use Spatie\SimpleExcel\SimpleExcelWriter;

use App\Models\UploadLog;
use App\Models\Admin\LegalRegister\ActMaster;
use App\Jobs\Admin\LegalRegsiter\importactmaster;
use App\Models\Admin\LegalRegister\LegalRegisterAct;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Validator;



class ActMasterController extends Controller
{
    private $ActMaster;
    private $uploadLog;
    private $legalregisteract;

    public function __construct()
    {
        $this->ActMaster = new ActMaster();
        $this->uploadLog = new UploadLog();
        $this->legalregisteract = new LegalRegisterAct();
    }

    public function index(Request $request)
    {

        if (Auth::check()) {

            if ($request->ajax()) {

                try {

                    $data =  $this->ActMaster->list();

                    $datatables = DataTables::of($data['data'])
                        ->addIndexColumn()
                        ->addColumn('status', function ($row) {
                            $text = "<span style='color:red'>In-Active<span>";
                            if ($row->status == 1) {
                                $text = "<span style='color:green;cursor:pointer' class= 'statusChange' data-id='" . encryptId($row->id) . "' data-type = '1' >Active<span>";
                            } else if ($row->status == 0) {
                                $text = "<span style='color:red;cursor:pointer' class= 'statusChange' data-id='" . encryptId($row->id) . "' data-type = '0' >In-Active<span>";
                            }
                            return $text;
                        })
                        ->addColumn('created_at', function ($row) {
                            return Displaydatetimeformat($row->created_at);
                        })
                        ->addColumn('created_by', function ($row) {
                            return getUsername($row->created_by);
                        })
                        ->addColumn('action', function ($row) {
                            $btn = '';

                            $btn = '<a href="' . admin_url('legal-register/masters/act-master/view/' . encryptId($row->id)) . '"   class="" title="View"><i class="fa-solid fa-eye"></i></a> ';


                            $btn .= '<a href="' . admin_url('legal-register/masters/act-master/edit/' . encryptId($row->id)) . '" class=" " title="Edit"><i class="fa-solid fa-pen-to-square"></i> ';

                            if (CheckUserRole(ROLE_SUPERADMIN)) {
                                $btn .= '<a href="javascript:void(0);"  data-id="' . encryptId($row->id) . '"  class="recordDelete" title="' . __('common.delete') . '"><i class="fa-solid fa-trash text-danger" ></i></a> ';
                            }
                            return $btn;
                        })
                        ->rawColumns(['action', 'created_date', 'created_by', 'status'])
                        ->setFilteredRecords($data['total_records'])
                        ->setTotalRecords($data['total_records'])
                        ->skipPaging()
                        ->make(true);
                    return $datatables;
                } catch (Exception $ex) {
                    report($ex);
                    return response()->json(['status' => 'error', 'msg' => 'Please try after some time'], 406);
                }
            }
        }

        $data = array();
        return view('admin.legal_register.act_master.list', $data);
    }

    public function Add(Request $request)
    {
        try {

            $data = array();
            return view('admin.legal_register.act_master.add', $data);
        } catch (Exception $ex) {
            report($ex);
        }
    }

    public function Store(Request $request)
    {
        try {

            $rules = [
                'act_id' => 'required',
                'act_name' => 'required',
            ];
            $messages = [
                'act_id.required' => 'Please enter Act ID',
                'act_name.required' => 'Please enter Act Name',
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            try {

                $actmaster = $this->ActMaster->store();
                $legalregisteract = $this->legalregisteract->store($actmaster->id);

                Session::flash('success', 'Your data has been created successfully!');
            } catch (Exception $ex) {
                report($ex);
                Session::flash('error', 'Something went wrong, Please try after sometimes!');
            }

            return redirect(admin_url('legal-register/masters/act-master/list'));
        } catch (Exception $ex) {
            report($ex);
            Session::flash('error', 'Something went wrong, Please try after sometimes!');
            return redirect(admin_url('legal-register/masters/act-master/list'));
        }
    }

    public function View(Request $request)
    {
        try {
            $id = decryptId($request->id);
            if (Auth::check()) {
                $actmaster = $this->ActMaster->selectOne($id);

                $data = array(
                    'actmaster' => $actmaster,
                );
            }
            return view('admin.legal_register.act_master.view', $data);
        } catch (Exception $ex) {
            report($ex);
        }
    }

    public function Edit(Request $request)
    {
        try {
            $id = decryptId($request->id);

            $actmaster = $this->ActMaster->find($id);
            $data = array(
                'actmaster' => $actmaster,
            );

            return view('admin.legal_register.act_master.edit', $data);
        } catch (Exception $error) {
            report($error->getMessage());
        }
    }

    public function Update(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $rules = [
                'act_name' => 'required',
            ];
            $messages = [
                'act_name.required' => 'Please enter Act Name',
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            $this->ActMaster->updates($id);

            Session::flash('success', 'Your data has been updated successfully!');
            return redirect(admin_url('legal-register/masters/act-master/list'));
        } catch (Exception $ex) {
            report($ex);
            Session::flash('error', 'Something went wrong, Please try after sometimes!');
            return redirect(admin_url('legal-register/masters/act-master/list'));
        }
    }

    public function StatusChange(Request $request)
    {

        try {
            $id = decryptId($request->id);

            $this->ActMaster->statuschange($id);
            return response()->json(['status' => 'success', 'msg' => 'Act Master Details status changed'], 200);
        } catch (Exception $ex) {

            return response()->json(['status' => 'error', 'msg' => 'Please try after some time'], 406);
        }
    }

    public function ExportExcel(Request $request)
    {

        try {

            $allData = $this->ActMaster->exportdata();
            if ($allData->isEmpty()) {
                Session::flash('error', 'No data found!');
                return redirect()->back();
            }

            $header = [
                __("common.sno"),
                'Act Id',
                'Act Name',
                __("common.status"),
                __("common.created_by"),
                __("common.created_date"),
            ];

            $i = 1;
            foreach ($allData as $data) {

                $export = [];
                $export[] =  $i;
                $export[] =  $data->act_id;
                $export[] =  $data->act_name;
                $export[] =  $data->status == 1 ? 'Active' : 'In-Active';
                $export[] =  getusername($data->created_by);
                $export[] =  Displaydateformat($data->created_at);

                $exportData[] = $export;

                $i++;
            }

            $writer = SimpleExcelWriter::streamDownload('Act Master.xlsx')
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

            $allData = $this->ActMaster->exportdata();
            if ($allData->isEmpty()) {
                Session::flash('error', 'No data found!');
                return redirect()->back();
            }

            $header = [
                __("common.sno"),
                'Act Id',
                'Act Name',
                __("common.status"),
                __("common.created_by"),
                __("common.created_date"),
            ];

            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => "Act Master Details",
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

            $view = view('admin.legal_register.act_master.pdf', $data);
            $html = $view->render();


            $mpdf->WriteHTML($html);

            $filename = "Act Master.pdf";
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {

            report($ex);
        }
    }

    public function DownloadSample(Request $request)
    {
        if (Auth::check()) {
            $filedetails = exportsamplefile('Act_master');

            if (!$filedetails) {
                return response()->json(['error' => 'File details not found'], 404);
            }

            $filePath = $filedetails->sample_file;

            $tempUrl = getActmasterTempDownloadUrl($filePath);

            return redirect($tempUrl);
        }

        return response()->json(['error' => 'Unauthorized'], 403);
    }

    public function DownloadFile(Request $request, $filename)
    {
        $filePath = public_path('assets/admin/sample_upload/Act_master/' . $filename);

        if (!File::exists($filePath)) {
            return response()->json([
                'error' => 'File not found',
                'path_checked' => $filePath,
                'file_exists' => File::exists($filePath) ? 'Yes' : 'No'
            ], 404);
        }

        return response()->download($filePath);
    }


    public function Import(Request $request)
    {
        $data = array();
        return view('admin.legal_register.act_master.import', $data);
    }

    public function ImportSubmit(Request $request)
    {
        try {
            $file = $request->file('act_master_upload');

            $rules = [
                'act_master_upload' => 'required',
            ];
            $messages = [
                'act_master_upload.required' => 'Please upload a file',
            ];

            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            if ($file != null) {

                $uploadpath = 'uploads/act_master';

                if (!File::exists($uploadpath)) {

                    File::makeDirectory($uploadpath, 0755, true);
                }

                $filenewname = time() . Str::random('10') . '.' . $file->getClientOriginalExtension();

                $fileName = $file->getClientOriginalName();
                $fileSize = $file->getSize();

                $fileExt = $file->getClientOriginalExtension();

                $file->move($uploadpath, $filenewname);

                $path = $uploadpath . "/" . $filenewname;
                $user_id = Auth::id();

                $insert_data = array(
                    'upload_type' => 2,
                    'upload_status' => 0,
                    'file_name' => $filenewname,
                    'file_orgname' => $fileName,
                    'file_path' => $path,
                    'file_size' => $fileSize,
                    'file_extension' => $fileExt,
                    'created_by' => $user_id,
                );

                $insert_id =  $this->uploadLog->create($insert_data)->id;


                $details = [
                    "user_id" => $user_id,
                    "log_id" => $insert_id,
                    "path" => $path,
                ];
                dispatch(new importactmaster($details));
            }

            $insert_data['log_id'] = $insert_id;
            $insert_data['Uploded_by'] = Auth::user()->toArray();
            Session::flash('success', __('Act Master uploaded sucessfully'));
            return redirect(admin_url('legal-register/masters/act-master/list'));
        } catch (Exception $ex) {
            report($ex);
            Session::flash('error', __('Act Master upload failed'));
            return redirect(admin_url('legal-register/masters/act-master/list'));
        }
    }

    public function Uniquecheck(Request $request)
    {
        if ($request->ajax()) {
            $act_name = $request->act_name;
            $id = $request->id;
            if ($id == '') {
                $record = $this->ActMaster->uniqueCheck($act_name);
            } else {
                $id = decryptId($id);
                $record = $this->ActMaster->ExistuniqueCheck($act_name, $id);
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

            $this->ActMaster->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => 'Legal Register List deleted successfully'], 200);
        } catch (Exception $ex) {

            return response()->json(['status' => 'error', 'msg' => 'Please try after some time'], 406);
        }
    }
}
