<?php

namespace App\Http\Controllers\Inspection;

use App\Http\Controllers\Controller;
use App\Models\Inspection\Inspection_Category_Model;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Spatie\SimpleExcel\SimpleExcelWriter;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

use Illuminate\Support\Facades\Session;
use Exception;
use DataTables;
use Response;

class Inspection_Category extends Controller
{
    private $inspection_category;
    public function __construct()
    {
        $this->inspection_category = new Inspection_Category_Model();
    }
    public function index(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data =  $this->inspection_category->list();
                    $datatables = Datatables::of($data['data'])
                        ->addIndexColumn()
                        ->addColumn('created_at', function ($row) {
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
                                $btn .= '<a href="javascript:void(0);" class="recordDelete1" data-id="' . encryptId($row->id) . '" title="Delete">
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
                    return response()->json(['status' => 'error', 'msg' => __('common.tryafter')], 406);
                }
            }
        }
        $data = array(
            'delete_url' => admin_url('inspection_category/delete'),
        );
        return view('inspection_category.list',$data);
    }

    public function Store(Request $request)
    {
        try {
            $rules = [
                'insp_cat' => 'required',
            ];
            $messages = [
                'insp_cat.required' => __('safety_inspection_management.category_required'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $file = $request->file('category_image');
                $destinationPath = public_path('uploads/inspection/category/');
                if (!File::exists($destinationPath)) {
                    File::makeDirectory($destinationPath, 0777, true);
                }
                $data = [];
                $fileName = '';
                $fileExt = '';
                $filePath = '';
                if ($file) {
                    $fileName = Str::uuid()->toString() . '.' . $file->getClientOriginalExtension();
                    $fileExt = $file->getClientOriginalExtension();
                    $file->move($destinationPath, $fileName);
                    $filePath = 'uploads/inspection/category/' . $fileName;
                }
                $data = [
                    'category' => $request->insp_cat,
                    'file_name' => $fileName,
                    'file_ext' => $fileExt,
                    'file_path' => $filePath,
                    'created_by' => Auth::id(),
                ];
                $category = $this->inspection_category->store($data);
                Session::flash('success', __('common.created_success_msg'));
            } catch (Exception $ex) {
                dd($ex);
                report($ex);
                Session::flash('error', __('common.something_went_wrong'));
            }
            return redirect(admin_url('inspection_category/list'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('inspection_category/list'));
        }
    }
    public function Delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->inspection_category->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => __('safety_inspection_management.category_deleted')], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => __('common.tryafter')], 406);
        }
    }

    public function edit($id)
    {
        $insp_id = $id;
        $data = $this->inspection_category->where('id', '=', $insp_id)->first();
        if ($data) {
            $encrypted_id = encryptId($data->id);
            return response()->json(['success' => true, 'data' => $data, 'encrypted_id' => $encrypted_id]);
        } else {
            return response()->json(['success' => false, 'message' => __('common.nodata')]);
        }
    }

    public function update(Request $request)
    {
        try {
            $id = decryptId($request->category_id);
            $rules = [
                'insp_cat' => 'required',
            ];
            $messages = [
                'insp_cat.required' => __('safety_inspection_management.category_required'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            $file = $request->file('category_image');
            $destinationPath = public_path('uploads/inspection/category/');
            if (!File::exists($destinationPath)) {
                File::makeDirectory($destinationPath, 0777, true);
            }
            $data = [];
            $fileName = '';
            $fileExt = '';
            $filePath = '';
            if ($file) {
                $fileName = Str::uuid()->toString() . '.' . $file->getClientOriginalExtension();
                $fileExt = $file->getClientOriginalExtension();
                $file->move($destinationPath, $fileName);
                $filePath = 'uploads/inspection/category/' . $fileName;
                $data = [
                    'category' => $request->insp_cat,
                    'file_name' => $fileName,
                    'file_ext' => $fileExt,
                    'file_path' => $filePath,
                    'updated_by' => Auth::id(),
                ];
            } else {
                $data = [
                    'category' => $request->insp_cat,
                    'updated_by' => Auth::id(),
                ];
            }
            $this->inspection_category->updates($id, $data);
            Session::flash('success', __('common.updated_success_msg'));
            return redirect(admin_url('inspection_category/list'));
        } catch (Exception $ex) {
            report($ex);
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('inspection_category/list'));
        }
    }

    public function exportPdf(Request $request)
    {
        try {
            $allData = $this->inspection_category->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __('safety_inspection_management.category'),
                __("common.created_date"),
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => __('safety_inspection_management.pagetitle_category'),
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
            $mpdf->SetWatermarkText("KBL", 0.2, 45);
            $mpdf->showWatermarkText = true;
            $view = view('inspection_category.pdf', $data);
            $html = $view->render();
            $mpdf->autoScriptToLang = true;
            $mpdf->autoLangToFont = true;
            $mpdf->WriteHTML($html);
            $filename = __("safety_inspection_management.filename_category_pdf");
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
        }
    }

    public function ExportExcel(Request $request)
    {
        try {
            $allData = $this->inspection_category->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                    __('safety_inspection_management.category'),
                __("common.created_date"),
            ];
            if (app()->getLocale() == 'ar') {
                $header = array_reverse($header);
            }
            $i = 1;
            foreach ($allData as $data) {
                $export = [];
                $export[] =  $i;
                $export[] =  $data->category;
                $export[] =  Displaydateformat($data->created_at);
                if (app()->getLocale() == 'ar') {
                    $export = array_reverse($export);
                }
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload(__('safety_inspection_management.filename_category_xlsx'))
                ->addHeader($header)
                ->addRows(
                    $exportData
                );
        } catch (Exception $ex) {
            report($ex);
        }
    }

    public function checkUnique(Request $request)
    {
        $exists = $this->inspection_category->checkUnique($request->insp_cat, decryptId($request->category_id));

        if ($exists) {
            return response()->json(false);
        } else {
            return response()->json(true);
        }
    }
}