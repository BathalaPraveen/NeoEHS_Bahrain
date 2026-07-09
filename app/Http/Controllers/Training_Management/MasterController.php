<?php
namespace App\Http\Controllers\Training_Management;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Admin\Master\Designation;
use Illuminate\Support\Facades\Auth;
use App\Models\Training_Management\Master\Assessment;
use App\Models\Training_Management\Master\PPE;
use App\Models\Training_Management\Master\InductionDesignation;
use App\Models\Training_Management\Master\InductionEmployee;
use Illuminate\Support\Facades\Validator;
use Spatie\SimpleExcel\SimpleExcelWriter;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use App\Models\Admin\Master\Unit;
use App\Models\Training_Management\Master\Feedback;
use Exception;
use DataTables;
use Response;
class MasterController extends Controller
{
    private $assessment;
    private $ppe;
    private $designation;
    private $employee;
    private $unit;
    private $feedback;
    public function __construct()
    {
        $this->assessment = new Assessment();
        $this->ppe = new PPE();
        $this->designation = new InductionDesignation();
        $this->employee = new InductionEmployee();
        $this->unit = new Unit();
        $this->feedback = new Feedback();
    }
    public function index(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data =  $this->assessment->list();
                    $datatables = Datatables::of($data['data'])
                        ->addIndexColumn()
                        ->addColumn('type', function ($row) {
                            $type_person = [
                                '1' => __('training.visitor'),
                                '2' => __('common.employee'),
                            ];
                            return $type_person[$row->type] ?? '-';
                        })
                        ->addColumn('created_at', function ($row) {
                            return Displaydateformat($row->created_at);
                        })
                        ->addColumn('action', function ($row) {
                            $btn = '';
                            $btn .= '<a href="' . admin_url('trng/question/question_edit/' . encryptId($row->id)) . '" class=" " title="Edit"><i class="fa-solid fa-pen-to-square text-info"></i> ';
                            $btn .= '<a href="javascript:void(0);" class="recordDelete1" data-id="' . encryptId($row->id) . '" data-login_id="' . encryptId($row->login_id) . '" title="Delete">
                                        <i class="fa-solid fa-trash text-danger"></i>
                                     </a>';
                            return $btn;
                        })
                        ->rawColumns(['action'])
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
        $data = array(
            'delete_url' => admin_url('trng/question/delete'),
        );
        return view('trng.master.list', $data);
    }
    public function ExportExcel(Request $request)
    {
        try {
            $allData = $this->assessment->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __('training.type'),
                __('training.question_label'),
                __("common.created_date"),
            ];
            if (app()->getLocale() == 'ar') {
                $header = array_reverse($header);
            }
            $exportData = [];
            $i = 1;
            foreach ($allData as $data) {
                $export = [];
                $export[] = $i;
                $export[] = ($data->type == 1) ? 'Visitor' : 'Employee';
                $export[] = $data->question;
                $export[] = !empty($data->created_at)
                    ? Displaydateformat($data->created_at)
                    : '';
                if (app()->getLocale() == 'ar') {
                    $export = array_reverse($export);
                }
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload('Question.xlsx')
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
            $allData = $this->assessment->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __('training.type'),
                __('training.question_label'),
                __("common.created_date"),
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => __('training.question_details_title'),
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
            $view = view('trng.master.import_pdf', $data);
            $html = $view->render();
            $mpdf->autoScriptToLang = true;
            $mpdf->autoLangToFont = true;
            $mpdf->WriteHTML($html);
            $filename = "Question.pdf";
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
        }
    }
    public function Add(Request $request)
    {
        try {
            return view('trng.master.add');
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function add_image(Request $request)
    {
        try {
            return view('trng.master.add_img');
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function uploadImage(Request $request)
    {
        if (!$request->hasFile('image')) {
            return response()->json(['error' => __('training.no_file_selected')], 422);
        }
        $file = $request->file('image');
        // Folder
        $destinationPath = public_path('storage/questions');
        if (!File::exists($destinationPath)) {
            File::makeDirectory($destinationPath, 0777, true, true);
        }
        // File details
        $fileName = Str::uuid()->toString() . '.' . $file->getClientOriginalExtension();
        $fileExt  = $file->getClientOriginalExtension();
        $fileSize = $file->getSize();
        $fileType = $file->getMimeType();
        // Move file
        $file->move($destinationPath, $fileName);
        // Path to store in DB / hidden input
        $filePath = 'storage/questions/' . $fileName;
        return response()->json([
            'path' => $filePath,                     // DB + hidden field
            'url'  => asset($filePath),              // Preview
            'ext'  => $fileExt,
            'size' => $fileSize,
            'type' => $fileType
        ]);
    }
    public function imagedelete(Request $request)
    {
        $request->validate([
            'path' => 'required|string'
        ]);
        $fullPath = public_path($request->path);
        if (File::exists($fullPath)) {
            File::delete($fullPath);
        }
        return response()->json([
            'status' => true,
            'message' => __('training.image_deleted_success')
        ]);
    }
    public function store(Request $request)
    {
        try {
            $rules = [
                'question' => 'required',
                'options'  => 'required|array|min:1',
                'correct_answer'   => 'required',
            ];
            $messages = [
                'question.required' => __('training.val_enter_question'),
                'options.required'  => __('training.val_enter_options'),
                'correct_answer.required'   => __('training.val_select_correct_answer_msg'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput();
            }
            try {
                $this->assessment->store();
                Session::flash('success', __('training.question_created_success'));
            } catch (Exception $ex) {
                report($ex);
                Session::flash('error', __('training.something_went_wrong_lower'));
            }
            return redirect(admin_url('trng/question/list'));
        } catch (Exception $ex) {
            report($ex);
            Session::flash('error', __('training.something_went_wrong_short'));
            return redirect(admin_url('trng/question/list'));
        }
    }
    public function question_edit(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $AsssessmentData = $this->assessment->find($id);
            $unitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
            $desigList  = $this->designation->select('id', 'designation')->where('designation_status', '1')->get();
            $data = array(
                'desigList' => $desigList,
                'unitList' => $unitList,
                'AsssessmentData' => $AsssessmentData
            );
            return view('trng.master.edit', $data);
        } catch (Exception $error) {
            dd($error);
            report($error->getMessage());
        }
    }
    public function update(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $rules = [
                'question' => 'required',
                'correct_answer' => 'required',
            ];
            Validator::make($request->all(), $rules)->validate();
            $this->assessment->updates($id);
            Session::flash('success', __('training.question_updated_success'));
            return redirect(admin_url('trng/question/list'));
        } catch (\Exception $ex) {
            report($ex);
            dd($ex);
            Session::flash('error', __('training.something_went_wrong_short'));
            return back();
        }
    }
    public function Delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->assessment->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => __('training.question_deleted_success')], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => __('common.tryafter')], 406);
        }
    }
   public function ppe_ExportPdf(Request $request)
    {
        try {
            $allData = $this->ppe->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __('training.ppe_label'),
               __("common.created_date")
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => __('training.question_list'),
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
            $view = view('trng.master.ppe.import_pdf', $data);
            $html = $view->render();
            $mpdf->autoScriptToLang = true;
            $mpdf->autoLangToFont = true;
            $mpdf->WriteHTML($html);
            $filename = "PPE.pdf";
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function ppe_ExportExcel(Request $request)
    {
        try {
            $allData = $this->ppe->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __('training.ppe_label'),
                __("common.created_at")
            ];
            if (app()->getLocale() == 'ar') {
                $header = array_reverse($header);
            }
            $exportData = [];
            $i = 1;
            foreach ($allData as $data) {
                $export = [];
                $export[] = $i;
                $export[] = $data->ppe;
                $export[] = !empty($data->created_at)
                    ? Displaydateformat($data->created_at)
                    : '';
                if (app()->getLocale() == 'ar') {
                    $export = array_reverse($export);
                }
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload('PPE.xlsx')
                ->addHeader($header)
                ->addRows(
                    $exportData
                );
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function ppe_list(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data =  $this->ppe->list();
                    $datatables = Datatables::of($data['data'])
                        ->addIndexColumn()
                        ->addColumn('created_at', function ($row) {
                            return Displaydateformat($row->created_at);
                        })
                        ->addColumn('action', function ($row) {
                            $btn = '';
                            $btn .= '<a href="#" class="edit-btn" data-id="' . $row->id . '" data-bs-toggle="modal" data-bs-target="#editModal">
                                        <i class="fa-solid fa-pen-to-square text-info"></i>
                                    </a>';
                            $btn .= '<a href="javascript:void(0);" class="recordDelete1" data-id="' . encryptId($row->id) . '" data-login_id="' . encryptId($row->login_id) . '" title="Delete">
                                        <i class="fa-solid fa-trash text-danger"></i>
                                     </a>';
                            return $btn;
                        })
                        ->rawColumns(['action'])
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
        $data = array(
            'delete_url' => admin_url('trng/ppe/delete'),
        );
        return view('trng.master.ppe.list', $data);
    }
    public function ppe_store(Request $request)
    {
        try {
            $rules = [
                'ppe' => 'required',
            ];
            $messages = [
                'ppe.required' => __('training.val_enter_ppe_lower'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $ppedata = $this->ppe->store();
                Session::flash('success', __('common.created_success_msg'));
            } catch (Exception $ex) {
                dd($ex);
                report($ex);
                Session::flash('error', __('common.something_went_wrong'));
            }
            return redirect(admin_url('trng/ppe/list'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('trng/ppe/list'));
        }
    }
    public function edit($id)
    {
        $data = $this->ppe->where('id', '=', $id)->first();
        if ($data) {
            $encrypted_id = encryptId($data->id);
            return response()->json(['success' => true, 'data' => $data, 'encrypted_id' => $encrypted_id]);
        } else {
            return response()->json(['success' => false, 'message' => __('common.data_not_found')]);
        }
    }
    public function ppe_update(Request $request)
    {
        try {
            $id = decryptId($request->edit_id);
            $rules = [
                'ppe' => 'required',
            ];
            $messages = [
                'ppe.required' => __('training.val_enter_ppe_name'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            $this->ppe->updates($id);
            Session::flash('success', __('common.updated_success_msg'));
            return redirect(admin_url('trng/ppe/list'));
        } catch (Exception $ex) {
            report($ex);
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('incident/event_relate/list'));
        }
    }
    public function ppe_uniquecheck(Request $request)
    {
        if ($request->ajax()) {
            $ppe = trim($request->ppe);
            $editppe = trim($request->editppe);
            $editId = $request->edit_id;
            if (empty($editId)) {
                $exists = $this->ppe->where('ppe', $ppe)->exists();
            } else {
                $id = decryptId($editId);
                $exists = $this->ppe->where('ppe', $editppe)
                    ->where('id', '!=', $id)
                    ->exists();
            }
            return response()->json(!$exists);
        }
    }
    public function ppe_delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->ppe->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => __('training.ppe_deleted_success_msg')], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => __('common.tryafter')], 406);
        }
    }
    //  designation
    public function des_list(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data =  $this->designation->list();
                    $datatables = Datatables::of($data['data'])
                        ->addIndexColumn()
                        ->addColumn('created_at', function ($row) {
                            return Displaydateformat($row->created_at);
                        })
                        ->addColumn('action', function ($row) {
                            $btn = '';
                            $btn .= '<a href="#" class="edit-btn" data-id="' . $row->id . '" data-bs-toggle="modal" data-bs-target="#editModal">
                                        <i class="fa-solid fa-pen-to-square text-info"></i>
                                    </a>';
                            $btn .= '<a href="javascript:void(0);" class="recordDelete1" data-id="' . encryptId($row->id) . '" data-login_id="' . encryptId($row->login_id) . '" title="Delete">
                                        <i class="fa-solid fa-trash text-danger"></i>
                                     </a>';
                            return $btn;
                        })
                        ->rawColumns(['action'])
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
        $data = array(
            'delete_url' => admin_url('trng/des/delete'),
        );
        return view('trng.master.designation.list', $data);
    }
    public function des_store(Request $request)
    {
        try {
            $rules = [
                'des' => 'required',
            ];
            $messages = [
                'des.required' => __('training.val_enter_designation'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $ppedata = $this->designation->store();
                Session::flash('success', __('common.created_success_msg'));
            } catch (Exception $ex) {
                dd($ex);
                report($ex);
                Session::flash('error', __('common.something_went_wrong'));
            }
            return redirect(admin_url('trng/des/list'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('trng/des/list'));
        }
    }
    public function des_update(Request $request)
    {
        try {
            $id = decryptId($request->edit_id);
            $rules = [
                'des' => 'required',
            ];
            $messages = [
                'des.required' => __('training.val_enter_designation_name'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            $this->designation->updates($id);
            Session::flash('success', __('common.updated_success_msg'));
            return redirect(admin_url('trng/des/list'));
        } catch (Exception $ex) {
            report($ex);
            dd($ex);
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('trng/des/list'));
        }
    }
    public function des_delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->designation->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => __('training.designation_deleted_success')], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => __('common.tryafter')], 406);
        }
    }
    public function des_uniquecheck(Request $request)
    {
        if ($request->ajax()) {
            $des = trim($request->des);
            $editdes = trim($request->editdes);
            $editId = $request->edit_id;
            if (empty($editId)) {
                $exists = $this->designation->where('designation', $des)->exists();
            } else {
                $id = decryptId($editId);
                $exists = $this->designation->where('designation', $editdes)
                    ->where('id', '!=', $id)
                    ->exists();
            }
            return response()->json(!$exists);
        }
    }
    public function des_edit($id)
    {
        $data = $this->designation->where('id', '=', $id)->first();
        if ($data) {
            $encrypted_id = encryptId($data->id);
            return response()->json(['success' => true, 'data' => $data, 'encrypted_id' => $encrypted_id]);
        } else {
            return response()->json(['success' => false, 'message' => __('common.data_not_found')]);
        }
    }
     public function des_ExportPdf(Request $request)
    {
        try {
            $allData = $this->designation->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __('training.designation_label'),
                __('common.created_date')
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => __('training.designation_list_title'),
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
            $view = view('trng.master.designation.import_pdf', $data);
            $html = $view->render();
            $mpdf->autoScriptToLang = true;
            $mpdf->autoLangToFont = true;
            $mpdf->WriteHTML($html);
            $filename = "Designation.pdf";
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function des_ExportExcel(Request $request)
    {
        try {
            $allData = $this->designation->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __('training.designation_label'),
                __('common.created_date')
            ];
            if (app()->getLocale() == 'ar') {
                $header = array_reverse($header);
            }
            $exportData = [];
            $i = 1;
            foreach ($allData as $data) {
                $export = [];
                $export[] = $i;
                $export[] = $data->designation;
                $export[] = !empty($data->created_at)
                    ? Displaydateformat($data->created_at)
                    : '';
                if (app()->getLocale() == 'ar') {
                    $export = array_reverse($export);
                }
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload('Designation.xlsx')
                ->addHeader($header)
                ->addRows(
                    $exportData
                );
        } catch (Exception $ex) {
            report($ex);
        }
    }
    //  employee
    public function employee_list(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data =  $this->employee->list();
                    $datatables = Datatables::of($data['data'])
                        ->addIndexColumn()
                        ->addColumn('created_at', function ($row) {
                            return Displaydateformat($row->created_at);
                        })
                        ->addColumn('unit', function ($row) {
                            return getUnitname($row->unit);
                        })
                        ->addColumn('induction_designation', function ($row) {
                            return getinduction_designation($row->designation);
                        })
                        ->addColumn('action', function ($row) {
                            $btn = '';
                            if (CheckUserPermission('edit')) {
                                $btn .= '<a href="' . admin_url('trng/emp/edit/' . encryptId($row->id)) . '" class=" " title="Edit"><i class="fa-solid fa-pen-to-square text-info"></i> ';
                            }
                            if (CheckUserPermission('delete')) {
                                $btn .= '<a href="javascript:void(0);" class="recordDelete1" data-id="' . encryptId($row->id) . '" data-login_id="' . encryptId($row->login_id) . '" title="Delete">
                                        <i class="fa-solid fa-trash text-danger"></i>
                                     </a>';
                            }
                            return $btn;
                        })
                        ->rawColumns(['action', 'unit', 'induction_designation', 'created_at'])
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
        $data = array(
            'delete_url' => admin_url('trng/emp/delete'),
        );
        return view('trng.master.employee.list', $data);
    }
    public function employee_store(Request $request)
    {
        // dd("SDds");
        try {
            $rules = [
                'unit_id'        => 'required',
                'desid_id'       => 'required',
                'employee_name'  => 'required|min:3',
                'useeafterfix'   => 'required|image|mimes:jpg,jpeg,png|max:2048',
            ];
            $messages = [
                'unit_id.required'       => __('administration.val_select_unit'),
                'desid_id.required'      => __('training.val_select_designation'),
                'employee_name.required' => __('training.val_enter_employee_name_msg'),
                'useeafterfix.required'  => __('training.upload_signature'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput();
            }
            $id = $this->employee->store();
            Session::flash('success', __('common.created_success_msg'));
            return redirect(admin_url('trng/emp/list'));
        } catch (\Exception $ex) {
            dd($ex);
            report($ex);
            Session::flash('error', __('training.something_went_wrong_retry'));
            return redirect()->back();
        }
    }
    public function employee_add(Request $request)
    {
        try {
            $unitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
            $desigList  = $this->designation->select('id', 'designation')->where('designation_status', '1')->get();
            $data = array(
                'desigList' => $desigList,
                'unitList' => $unitList
            );
            return view('trng.master.employee.add', $data);
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function employee_update(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $rules = [
                'unit_id'        => 'required',
                'desid_id'       => 'required',
                'employee_name'  => 'required|min:3',
                'useeafterfix'   => 'required|image|mimes:jpg,jpeg,png|max:2048',
            ];
            $messages = [
                'unit_id.required'       => __('administration.val_select_unit'),
                'desid_id.required'      => __('training.val_select_designation'),
                'employee_name.required' => __('training.val_enter_employee_name_msg'),
                'useeafterfix.required'  => __('training.upload_signature'),
            ];
            $this->employee->updates($id);
            Session::flash('success', __('common.updated_success_msg'));
            return redirect(admin_url('trng/emp/list'));
        } catch (Exception $ex) {
            report($ex);
            dd($ex);
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('trng/emp/list'));
        }
    }
    public function employee_delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->employee->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => __('training.employee_deleted_success')], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => __('common.tryafter')], 406);
        }
    }
    public function employee_edit(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $empData = $this->employee->find($id);
            $unitList  = $this->unit->select('id', 'unit_name')->where('status', '1')->get();
            $desigList  = $this->designation->select('id', 'designation')->where('designation_status', '1')->get();
            $data = array(
                'desigList' => $desigList,
                'unitList' => $unitList,
                'empData' => $empData
            );
            return view('trng.master.employee.edit', $data);
        } catch (Exception $error) {
            dd($error);
            report($error->getMessage());
        }
    }
   public function employee_ExportPdf(Request $request)
    {
        try {
            $allData = $this->employee->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __('common.name'),
                __('training.unit'),
                __('common.des_name')
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => __('training.designation_list_title'),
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
            $view = view('trng.master.employee.import_pdf', $data);
            $html = $view->render();
            $mpdf->WriteHTML($html);
            $mpdf->autoScriptToLang = true;
            $mpdf->autoLangToFont = true;
            $filename = "Employee.pdf";
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function employee_ExportExcel(Request $request)
    {
        try {
            $allData = $this->employee->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __('common.name'),
                __('training.unit'),
                __('common.des_name')
            ];
            if (app()->getLocale() == 'ar') {
                $header = array_reverse($header);
            }
            $exportData = [];
            $i = 1;
            foreach ($allData as $data) {
                $export = [];
                $export[] = $i;
                $export[] = $data->employee_name;
                $export[] =  getUnitname($data->unit);
                $export[] = getinduction_designation($data->designation);
                if (app()->getLocale() == 'ar') {
                    $export = array_reverse($export);
                }
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload('Employee.xlsx')
                ->addHeader($header)
                ->addRows(
                    $exportData
                );
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function emp_uniquecheck(Request $request)
    {
        if ($request->ajax()) {
            $employee_name = $request->employee_name;
            $desid_id = decryptId($request->desid_id);
            $unit_id = decryptId($request->unit_id);
            $id = $request->id;
            if ($id == '') {
                $record = $this->employee->uniqueCheck($employee_name, $desid_id, $unit_id);
            } else {
                $id = decryptId($id);
                $record = $this->employee->ExistuniqueCheck($employee_name, $desid_id, $unit_id, $id);
            }
            if ($record->count()) {
                return Response::json(false);
            }
            return Response::json(true);
        }
    }
    //  feedback master
    public function fed_list(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data =  $this->feedback->list();
                    $datatables = Datatables::of($data['data'])
                        ->addIndexColumn()
                        ->addColumn('created_at', function ($row) {
                            return Displaydateformat($row->created_at);
                        })
                        ->addColumn('action', function ($row) {
                            $btn = '';
                            $btn .= '<a href="javascript:void(0);" class="edit-feedback" data-id="' . $row->id . '" data-bs-toggle="modal" data-bs-target="#editModal">
            <i class="fa-solid fa-pen-to-square text-info"></i>
        </a>';
                            $btn .= '<a href="javascript:void(0);" class="recordDelete1" data-id="' . encryptId($row->id) . '" data-login_id="' . encryptId($row->login_id) . '" title="Delete">
                <i class="fa-solid fa-trash text-danger"></i>
             </a>';
                            return $btn;
                        })
                        ->rawColumns(['action'])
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
        $data = array(
            'delete_url' => admin_url('trng/fed/delete'),
        );
        return view('trng.master.feedback.list', $data);
    }
    public function fed_store(Request $request)
    {
        try {
            $rules = [
                'fed' => 'required',
            ];
            $messages = [
                'fed.required' => __('training.val_enter_question_cap'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $feddata = $this->feedback->store();
                Session::flash('success', __('common.created_success_msg'));
            } catch (Exception $ex) {
                dd($ex);
                report($ex);
                Session::flash('error', __('common.something_went_wrong'));
            }
            return redirect(admin_url('trng/fed/list'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('trng/fed/list'));
        }
    }
    public function fed_update(Request $request)
    {
        try {
            $id = decryptId($request->edit_id);
            $rules = [
                'fed' => 'required',
            ];
            $messages = [
                'fed.required' => __('training.val_enter_question_cap'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            $this->feedback->updates($id);
            Session::flash('success', __('common.updated_success_msg'));
            return redirect(admin_url('trng/fed/list'));
        } catch (Exception $ex) {
            report($ex);
            dd($ex);
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('trng/fed/list'));
        }
    }
    public function fed_delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->feedback->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => __('training.question_deleted_success')], 200);
        } catch (Exception $ex) {
            dd($ex);
            return response()->json(['status' => 'error', 'msg' => __('common.tryafter')], 406);
        }
    }
    public function fed_edit($id)
    {
        $data = $this->feedback->where('id', '=', $id)->first();
        if ($data) {
            $encrypted_id = encryptId($data->id);
            return response()->json(['success' => true, 'data' => $data, 'encrypted_id' => $encrypted_id]);
        } else {
            return response()->json(['success' => false, 'message' => __('common.data_not_found')]);
        }
    }
  public function fed_ExportPdf(Request $request)
    {
        try {
            $allData = $this->feedback->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __('training.question_label'),
                __('common.created_date')
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => __('training.question_list'),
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
            $view = view('trng.master.feedback.import_pdf', $data);
            $html = $view->render();
            $mpdf->autoScriptToLang = true;
            $mpdf->autoLangToFont = true;
            $mpdf->WriteHTML($html);
            $filename = "Feedback Questions.pdf";
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function fed_ExportExcel(Request $request)
    {
        try {
            $allData = $this->feedback->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __('training.question_label'),
                __('common.created_date')
            ];
            if (app()->getLocale() == 'ar') {
                $header = array_reverse($header);
            }
            $exportData = [];
            $i = 1;
            foreach ($allData as $data) {
                $export = [];
                $export[] = $i;
                $export[] = $data->question;
                $export[] = !empty($data->created_at)
                    ? Displaydateformat($data->created_at)
                    : '';
                if (app()->getLocale() == 'ar') {
                    $export = array_reverse($export);
                }
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload('Questions.xlsx')
                ->addHeader($header)
                ->addRows(
                    $exportData
                );
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function fed_uniquecheck(Request $request)
    {
        if ($request->ajax()) {
            $fed = $request->fed;
            $id = $request->edit_id;
            if ($id == '') {
                $record = $this->feedback->uniqueCheck($fed);
            } else {
                $id = decryptId($id);
                $record = $this->feedback->ExistuniqueCheck($fed, $id);
            }
            if ($record->count()) {
                return Response::json(false);
            }
            return Response::json(true);
        }
    }
}
