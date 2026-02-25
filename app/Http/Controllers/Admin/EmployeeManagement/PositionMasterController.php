<?php

namespace App\Http\Controllers\Admin\EmployeeManagement;

use App\Models\UploadLog;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Jobs\Admin\Master\ImportPositionJob;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Response;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;
use Spatie\SimpleExcel\SimpleExcelWriter;
use Yajra\DataTables\Exceptions\Exception;
use App\Jobs\Admin\UAUC\ImportHazardIssueJob;
use App\Models\Admin\EmployeeManagement\PositionModel;

class PositionMasterController extends Controller
{
    private $positionModel;
    private $uploadlog;

    public function __construct()
    {
        $this->positionModel = new PositionModel();
        $this->uploadlog = new UploadLog();
    }

    public function index(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {

                try {

                    $data =  $this->positionModel->list();

                    $datatables = Datatables::of($data['data'])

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
                        ->editColumn('position_auto_id', function ($row) {
                            return $row->position_auto_id;
                        })
                        ->addColumn('action', function ($row) {
                            $btn = '';
                            $btn = '<a href="' . admin_url('employee-management/position/view/' . encryptId($row->id)) . '"   class="" title="View"><i class="fa-solid fa-eye"></i></a> ';
                            $btn .= '<a href="' . admin_url('employee-management/position/edit/' . encryptId($row->id)) . '" class=" " title="Edit"><i class="fa-solid fa-pen-to-square"></i> ';
                            // $btn .= '<a href="javascript:void(0);" data-id="' . encryptId($row->id) . '" class="recordDelete" title="Delete"><i class="fa-solid fa-trash"></i></a> ';


                            return $btn;
                        })
                        ->rawColumns(['action', 'created_date', 'created_by', 'status', 'type'])
                        ->setFilteredRecords($data['filter_records'])
                        ->setTotalRecords($data['total_records'])
                        ->skipPaging()
                        ->make(true);
                    return $datatables;
                } catch (Exception $ex) {

                    return response()->json(['status' => 'error', 'msg' => 'Please try after some time'], 406);
                }
            }
        }
        $listPositionIds = $this->positionModel->selectPositionIds();
        $data = array(
            'listPositionIds' => $listPositionIds
        );

        return view('admin.employee_management.position_master.list', $data);
    }


    public function Add(Request $request)
    {

        try {
            $data = array();
            return view('admin.employee_management.position_master.add', $data);
        } catch (Exception $ex) {
            report($ex);
        }
    }

    public function Store(Request $request)
    {
        try {

            $rules = [
                'position_auto_id' => 'required',
                'position_name' => 'required',

            ];
            $messages = [
                'position_auto_id.required' => 'Position Id is required',
                'position_name.required' => 'Please enter Position Name',


            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            try {

                $positionModel = $this->positionModel->store();

                Session::flash('success', 'Your data has been created successfully!');
            } catch (Exception $ex) {
                report($ex);
                Session::flash('error', 'Something went wrong, Please try after sometimes!');
            }

            return redirect(admin_url('employee-management/position/list'));
        } catch (Exception $ex) {


            Session::flash('error', 'Something went wrong, Please try after sometimes!');
            return redirect(admin_url('employee-management/position/list'));
        }
    }

    public function View(Request $request)
    {
        try {
            $id = decryptId($request->id);
            if (Auth::check()) {
                $positionModel = $this->positionModel->selectOne($id);

                $data = array(
                    'positionModel' => $positionModel,
                );
            }
            return view('admin.employee_management.position_master.view', $data);
        } catch (Exception $ex) {
            report($ex);
        }
    }

    public function Edit(Request $request)
    {
        try {
            $id = decryptId($request->id);


            $positionModel = $this->positionModel->find($id);
            $data = array(
                'positionModel' => $positionModel,
            );


            return view('admin.employee_management.position_master.edit', $data);
        } catch (Exception $error) {
            report($error->getMessage());
        }
    }

    public function Update(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $rules = [
                'position_auto_id' => 'required',
                'position_name' => 'required',

            ];
            $messages = [
                'position_auto_id.required' => 'Position Id is required',
                'position_name.required' => 'Please enter Position Name',

            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            $this->positionModel->updates($id);

            Session::flash('success', 'Your data has been updated successfully!');
            return redirect(admin_url('employee-management/position/list'));
        } catch (Exception $ex) {
            report($ex);
            Session::flash('error', 'Something went wrong, Please try after sometimes!');
            return redirect(admin_url('employee-management/position/list'));
        }
    }

    public function Uniquecheck(Request $request)
    {
        if ($request->ajax()) {

            $position_name = $request->position_name;
            $id = $request->id ? decryptId($request->id) : null;

            if (empty($id)) {
                $exists = $this->positionModel->uniqueCheck($position_name)->exists();
            } else {
                $exists = $this->positionModel->ExistuniqueCheck($position_name, $id)->exists();
            }
            return Response::json(!$exists);
        }
    }

    public function StatusChange(Request $request)
    {

        try {
            $id = decryptId($request->id);

            $this->positionModel->statuschange($id);
            return response()->json(['status' => 'success', 'msg' => 'Position Master status changed'], 200);
        } catch (Exception $ex) {

            return response()->json(['status' => 'error', 'msg' => 'Please try after some time'], 406);
        }
    }
    public function Delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->positionModel->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => 'Position Master deleted successfully'], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => 'Please try after some time'], 406);
        }
    }

    public function Import(Request $request)
    {
        $data = array();
        return view('admin.employee_management.position_master.import', $data);
    }

    public function ImportSubmit(Request $request)
    {
        try {
            $file = $request->file('position_master_upload');

            $rules = [
                'position_master_upload' => 'required',
            ];
            $messages = [
                'position_master_upload.required' => 'Please upload a file',
            ];

            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }


            if ($file != null) {

                $uploadpath = 'public/uploads/positionModel';

                $folderPath = public_path('uploads/positionModel');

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
                    'upload_type' => 2,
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

                dispatch((new ImportPositionJob($details)));

            }

            $insert_data['log_id'] = $insert_id;
            $insert_data['Uploded_by'] = Auth::user()->toArray();

            Session::flash('success', __('Position Master uploaded sucessfully'));
            return redirect(admin_url('employee-management/position/list'));
        } catch (Exception $ex) {
            Session::flash('error', __('Position Master upload failed'));
            return redirect(admin_url('employee-management/position/list'));
        }
    }

    public function ExportExcel(Request $request)
    {

        try {

            $allData = $this->positionModel->exportdata();
            if ($allData->isEmpty()) {
                Session::flash('error', 'No data found!');
                return redirect()->back();
            }

            $header = [
                __("common.sno"),
                'Position ID',
                'Position Name',
                'Description',
                __("common.status"),
                __("common.created_by"),
                __("common.created_date"),
            ];

            $i = 1;
            foreach ($allData as $data) {

                $export = [];
                $export[] =  $i;
                $export[] =  $data->position_auto_id;
                $export[] =  $data->position_name;
                $export[] =  $data->description;
                $export[] =  $data->status == 1 ? 'Active' : 'In-Active';
                $export[] =  getusername($data->created_by);
                $export[] =  Displaydateformat($data->created_at);

                $exportData[] = $export;

                $i++;
            }

            $writer = SimpleExcelWriter::streamDownload('PositionMaster.xlsx')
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

            $allData = $this->positionModel->exportdata();
            if ($allData->isEmpty()) {
                Session::flash('error', 'No data found!');
                return redirect()->back();
            }

            $header = [
                __("common.sno"),
                'Position ID',
                'Position Name',
                'Description',
                __("common.status"),
                __("common.created_by"),
                __("common.created_date"),
            ];

            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => "Position Master Details",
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

            $view = view('admin.employee_management.position_master.pdf', $data);
            $html = $view->render();


            $mpdf->WriteHTML($html);

            $filename = "PositionMaster.pdf";
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {

            report($ex);
        }
    }

    public function DownloadSample(Request $request)
    {
        if (Auth::check()) {
            $filedetails = exportsamplefile('positionModel');

            if (!$filedetails) {
                return response()->json(['error' => 'File details not found'], 404);
            }

            $filePath = $filedetails->sample_file;
            $tempUrl = getPositionTempDownloadUrl($filePath);
            return redirect($tempUrl);
        }

        return response()->json(['error' => 'Unauthorized'], 403);
    }

    public function DownloadFile(Request $request, $filename)
    {
        $filePath = public_path('assets/admin/sample_upload/position_master/' . $filename);
        if (!File::exists($filePath)) {
            return response()->json([
                'error' => 'File not found',
                'path_checked' => $filePath,
                'file_exists' => File::exists($filePath) ? 'Yes' : 'No'
            ], 404);
        }

        return response()->download($filePath);
    }
}
