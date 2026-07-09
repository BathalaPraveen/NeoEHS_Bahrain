<?php

namespace App\Http\Controllers\Ptw\Masters;

use App\Http\Controllers\Controller;
use App\Models\Ptw\Masters\Ptw_Category_Model;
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

class Ptw_Exc_Category extends Controller
{
    private $ptw_Category;
    public function __construct()
    {
        $this->ptw_Category = new Ptw_Category_Model();
    }
    public function index(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data =  $this->ptw_Category->list();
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
                                $btn .= '<a href="javascript:void(0);" class="recordDelete1" data-id="' . encryptId($row->id) . '" title="' . __('ptw.btn_delete') . '">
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
                    return response()->json(['status' => 'error', 'msg' => __('ptw.please_try_later')], 406);
                }
            }
        }
        $data = array(
            'delete_url' => admin_url('ptw/category/delete'),
        );
        return view('ptw.master.category.list', $data);
    }

    public function Store(Request $request)
    {
        try {
            $rules = [
                'ptw_cat' => 'required',
            ];
            $messages = [
                'ptw_cat.required' => __('ptw.val_enter_category'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $uniqcomidwhr = [];
                $inspidUniq = uniqueIntRefId('CAT', PTW_CAT, 'id', 'id', $uniqcomidwhr);
                $data = [];
                $data = [
                    'category_un_id' => $inspidUniq,
                    'category' => $request->ptw_cat,
                    'created_by' => Auth::id(),
                ];
                $category = $this->ptw_Category->store($data);
                Session::flash('success', __('ptw.permit_created'));
            } catch (Exception $ex) {
                dd($ex);
                report($ex);
                Session::flash('error', __('ptw.something_went_wrong'));
            }
            return redirect(admin_url('ptw/exc_category_list'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', __('ptw.something_went_wrong'));
            return redirect(admin_url('ptw/exc_category_list'));
        }
    }

    public function checkUnique(Request $request)
    {
        $exists = $this->ptw_Category->checkUnique($request->ptw_cat, decryptId($request->category_id));

        if ($exists) {
            return response()->json(false);
        } else {
            return response()->json(true);
        }
    }

    public function edit($id)
    {
        $ptw_cat_id = $id;
        $data = $this->ptw_Category->where('id', '=', $ptw_cat_id)->first();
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
                'ptw_cat' => 'required',
            ];
            $messages = [
                'ptw_cat.required' => __('ptw.val_enter_category'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            $data = [];

            $data = [
                'category' => $request->ptw_cat,
                'updated_by' => Auth::id(),
            ];
            $this->ptw_Category->updates($id, $data);
            Session::flash('success', __('ptw.permit_updated'));
            return redirect(admin_url('ptw/exc_category_list'));
        } catch (Exception $ex) {
            report($ex);
            Session::flash('error', __('ptw.something_went_wrong'));
            return redirect(admin_url('ptw/exc_category_list'));
        }
    }

    public function Delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->ptw_Category->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => __('ptw.category_deleted')], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => __('ptw.please_try_later')], 406);
        }
    }
    public function exportPdf(Request $request)
    {
        try {
            $allData = $this->ptw_Category->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __('ptw.label_category'),
                __("common.created_date"),
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => __('ptw.category_details'),
            );
            $property = [
                'tempDir' => public_path('pdf/temp/'),
                'mode' => 'utf-8',
                'format' => 'A4',
                'default_font' => 'dejavusans'
            ];
            $mpdf = new \Mpdf\Mpdf($property);
            $mpdf->setAutoTopMargin = 'stretch';
            $mpdf->SetWatermarkText("KBL", 0.2, 45);
            $mpdf->showWatermarkText = true;
            $view = view('ptw.master.category.pdf', $data);
            $html = $view->render();
            $mpdf->autoScriptToLang = true;
            $mpdf->autoLangToFont = true;
            $mpdf->WriteHTML($html);
            $filename = __('ptw.ptw_category_pdf') . '.pdf';
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
        }
    }

    public function ExportExcel(Request $request)
    {
        try {
            $allData = $this->ptw_Category->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __('ptw.label_category'),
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
                $export[] =  $data->category;
                $export[] =  Displaydateformat($data->created_at);
                if (app()->getLocale() == 'ar') {
                    $export = array_reverse($export);
                }
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload(__('ptw.ptw_category_pdf') . '.xlsx')
                ->addHeader($header)
                ->addRows(
                    $exportData
                );
        } catch (Exception $ex) {
            report($ex);
        }
    }
}
