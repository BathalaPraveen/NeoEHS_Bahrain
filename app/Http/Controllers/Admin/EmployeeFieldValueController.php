<?php

namespace App\Http\Controllers\Admin;

use App\Models\UploadLog;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use App\Models\Admin\EmployeeFieldname;
use Illuminate\Support\Facades\Session;
use App\Models\Admin\EmployeeFieldValue;
use Illuminate\Support\Facades\Response;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;
use Spatie\SimpleExcel\SimpleExcelWriter;
use Yajra\DataTables\Exceptions\Exception;
use App\Jobs\Admin\ImportEmployeeFieldValueJob;



class EmployeeFieldValueController extends Controller
{

    private $employeefieldvalue;
    private $uploadlog;
    private $EmployeeFieldname;


    public function __construct()
    {

        $this->employeefieldvalue = new EmployeeFieldValue();
        $this->uploadlog = new UploadLog();
        $this->EmployeeFieldname = new EmployeeFieldname();
    }


    public function index(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {

                try {

                    $data =  $this->employeefieldvalue->list();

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
                        ->editColumn('type', function ($row) {
                            return getUAUCtypeNameByid($row->type);
                        })
                        ->addColumn('action', function ($row) {
                            $btn = '';
                            $btn = '<a href="' . admin_url('employee-field-value/view/' . encryptId($row->id)) . '"   class="" title="View"><i class="fa-solid fa-eye"></i></a> ';
                            $btn .= '<a href="' . admin_url('employee-field-value/edit/' . encryptId($row->id)) . '" class=" " title="Edit"><i class="fa-solid fa-pen-to-square"></i> ';
                            return $btn;
                        })
                        ->rawColumns(['action', 'created_date', 'created_by', 'status', 'type'])
                        ->setFilteredRecords($data['filter_records'])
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

       $EmployeeFieldnameList  = $this->EmployeeFieldname->select('id', 'field_name')->where('status', '1')->get();

        $data = array(

        'EmployeeFieldnameList' => $EmployeeFieldnameList,
    );
        return view('admin.employee_field_value.list', $data);
    }

    public function Add(Request $request)
    {
        try {

           $getEmployeefieldnameList  = $this->EmployeeFieldname->getEmployeefieldnameList();

            $data = array(
                'EmployeefieldnameList' => $getEmployeefieldnameList,
            );
            return view('admin.employee_field_value.add', $data);
        } catch (Exception $ex) {
            report($ex);
        }
    }

    public function Store(Request $request)
    {
        try {

            $rules = [

               'field_name_id' => 'required',
               'field_value' => 'required',

            ];
            $messages = [
                'field_name_id.required' => 'Please enter Field Name',
                'field_value.required' => 'Please enter Field Value',
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            try {

                $employeefieldvalue = $this->employeefieldvalue->store();

                Session::flash('success', 'Your data has been created successfully!');
            } catch (Exception $ex) {
                report($ex);
                Session::flash('error', 'Something went wrong, Please try after sometimes!');
            }

            return redirect(admin_url('employee-field-value/list'));
        } catch (Exception $ex) {


            Session::flash('error', 'Something went wrong, Please try after sometimes!');
            return redirect(admin_url('employee-field-value/list'));
        }
    }

    public function View(Request $request)
    {
        try {
            $id = decryptId($request->id);
            if (Auth::check()) {
                $employeefieldvalue = $this->employeefieldvalue->selectOne($id);

                $data = array(
                    'employeefieldvalue' => $employeefieldvalue,
                );
            }
            return view('admin.employee_field_value.view', $data);
        } catch (Exception $ex) {
            report($ex);
        }
    }

    public function Edit(Request $request)
    {
        try {
            $id = decryptId($request->id);

            $employeefieldvalue = $this->employeefieldvalue->find($id);
            $getEmployeefieldnameList  = $this->EmployeeFieldname->getEmployeeFieldnameList();

            $data = array(
                'employeefieldvalue' => $employeefieldvalue,
                'getEmployeefieldnameList' => $getEmployeefieldnameList,
            );


            return view('admin.employee_field_value.edit', $data);
        } catch (Exception $error) {
            report($error->getMessage());
        }
    }

    public function Update(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $rules = [
                'field_name_id' => 'required',
                'field_value' => 'required',
            ];
            $messages = [
                'field_name_id.required' => 'Please enter Field Name',
                'field_value.required' => 'Please enter Field Value',
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            $this->employeefieldvalue->updates($id);

            Session::flash('success', 'Your data has been updated successfully!');
            return redirect(admin_url('employee-field-value/list'));
        } catch (Exception $ex) {
            report($ex);
            Session::flash('error', 'Something went wrong, Please try after sometimes!');
            return redirect(admin_url('employee-field-value/list'));
        }
    }

    public function Delete(Request $request)
    {
        try {
            $id = decryptId($request->id);

            $this->employeefieldvalue->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => 'Hazard/HSE Issue deleted successfully'], 200);
        } catch (Exception $ex) {

            return response()->json(['status' => 'error', 'msg' => 'Please try after some time'], 406);
        }
    }

    public function Uniquecheck(Request $request)
    {
        if ($request->ajax()) {

            $field_value = $request->field_value;
            $id = $request->id ? decryptId($request->id) : null;

            if (empty($id)) {
                $exists = $this->employeefieldvalue->uniqueCheck($field_value)->exists();
            } else {
                $exists = $this->employeefieldvalue->ExistuniqueCheck($field_value, $id)->exists();
            }

            return Response::json(!$exists);
        }
    }

    public function StatusChange(Request $request)
    {
        try {
            $id = decryptId($request->id);

            $this->employeefieldvalue->statuschange($id);
            return response()->json(['status' => 'success', 'msg' => 'Employee field value status changed'], 200);
        } catch (Exception $ex) {

            return response()->json(['status' => 'error', 'msg' => 'Please try after some time'], 406);
        }
    }


    public function Import(Request $request)
    {
        $data = array();
        return view('admin.employee_field_value.import', $data);
    }

    public function ImportSubmit(Request $request)
    {
        try {
            $file = $request->file('field_value_upload');

            $rules = [
                'field_value_upload' => 'required',
            ];
            $messages = [
                'field_value_upload.required' => 'Please upload a file',
            ];

            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }


            if ($file != null) {

                $uploadpath = 'uploads/Masters/employeemanagement/employeefieldvalue';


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
                    'upload_type' => 1,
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
                dispatch((new ImportEmployeeFieldValueJob($details)));
            }

            $insert_data['log_id'] = $insert_id;
            $insert_data['Uploded_by'] = Auth::user()->toArray();

            Session::flash('success', ('Employee Field Value Details uploaded sucessfully'));

            return redirect(admin_url('employee-field-value/list'));
        } catch (Exception $ex) {

            Session::flash('error', ('Employee Field Value Details upload failed'));

            return redirect(admin_url('employee-field-value/list'));
        }
    }
    public function ExportExcel(Request $request)
    {

        try {

            $allData = $this->employeefieldvalue->exportdata();
            if ($allData->isEmpty()) {
                Session::flash('error', 'No data found!');
                return redirect()->back();
            }

            $header = [
                __("common.sno"),
               'Employee Field Name',
               'Employee Field Value',
                __("common.status"),
                __("common.created_by"),
                __("common.created_date"),
            ];

            $i = 1;
            foreach ($allData as $data) {

                $export = [];
                $export[] =  $i;

                $export[] =  getFieldname($data->field_name_id);
                $export[] =  $data->field_value;
                $export[] =  $data->status == 1 ? 'Active' : 'In-Active';
                $export[] =  getusername($data->created_by);
                $export[] =  Displaydateformat($data->created_at);

                $exportData[] = $export;

                $i++;
            }

            $writer = SimpleExcelWriter::streamDownload('Employee Field Value .xlsx')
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

            $allData = $this->employeefieldvalue->exportdata();
            if ($allData->isEmpty()) {
                Session::flash('error', 'No data found!');
                return redirect()->back();
            }

            $header = [
                __("common.sno"),
                'Employee Field Name',
                'Employee Field Value',
                __("common.status"),
                __("common.created_by"),
                __("common.created_date"),
            ];

            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => "Employee Field Value Details",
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

            $view = view('admin.employee_field_value.pdf', $data);
            $html = $view->render();


            $mpdf->WriteHTML($html);

            $filename = "Employee Field Value.pdf";
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {

            report($ex);
        }
    }


    public function DownloadSample(Request $request)
    {
        if (Auth::check()) {
            $filedetails = exportsamplefile('employeefieldvalue');

            if (!$filedetails) {
                return response()->json(['error' => 'File details not found'], 404);
            }

            $filePath = $filedetails->sample_file;

            $tempUrl = getEmployeefieldvalueTempDownloadUrl($filePath);

            return redirect($tempUrl);
        }

        return response()->json(['error' => 'Unauthorized'], 403);
    }

    public function DownloadFile(Request $request, $filename)
    {
        $filePath = public_path('assets/admin/sample_upload/Employeefieldvalue/' . $filename);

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
