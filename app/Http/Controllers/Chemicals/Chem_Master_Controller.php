<?php
namespace App\Http\Controllers\Chemicals;
use App\Models\Chemical_Model\Chem_Master_Model;
use App\Models\Chemical_Model\Chem_Subcat_Model;
use App\Models\Chemical_Model\Chem_Chemical_Model;
use App\Models\Chemical_Model\Chem_Supplier_Model;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Spatie\SimpleExcel\SimpleExcelWriter;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Session;
use Exception;
use DataTables;
use Response;
class Chem_Master_Controller extends Controller
{
    private $category;
    private $subcat;
    private $chemical;
    private $supplier;
    public function __construct()
    {
        $this->category = new Chem_Master_Model;
        $this->subcat = new Chem_Subcat_Model;
        $this->chemical = new Chem_Chemical_Model;
        $this->supplier = new Chem_Supplier_Model;
    }
    public function index(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data = $this->category->list();
                    $datatables = Datatables::of($data['data'])
                        ->addIndexColumn()
                        ->addColumn('created_date', function ($row) {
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
            'delete_url' => admin_url('chemical/cat/delete'),
        );
        return view('chemical.category.list_category', $data);
    }
    public function Store(Request $request)
    {
        try {
            $rules = [
                'category' => 'required',
            ];
            $messages = [
                'category' => __('chemical.please_enter_cat'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $categorydata = $this->category->store();
                Session::flash('success', __('common.created_success_msg'));
            } catch (Exception $ex) {
                dd($ex);
                report($ex);
                Session::flash('error', __('common.something_went_wrong'));
            }
            return redirect(admin_url('chemical/cat'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('chemical/cat'));
        }
    }
    public function edit($id)
    {
        $cat_id = $id;
        $data = $this->category->where('id', '=', $cat_id)->first();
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
            $id = decryptId($request->edit_id);
            $rules = [
                'edit_category' => 'required',
            ];
            $messages = [
                'edit_category.required' => __('chemical.please_enter_cat'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            $this->category->updates($id);
            Session::flash('success', __('common.created_success_msg'));
            return redirect(admin_url('chemical/cat'));
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('chemical/cat'));
        }
    }
    public function Delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->category->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => __('chemical.cat_delete_msg')], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => __('common.tryafter')], 406);
        }
    }
    public function exportPdf(Request $request)
    {
        try {
            $allData = $this->category->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __("chemical.cat"),
                __("common.created_date"),
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => __('chemical.cat_details'),
            );
            $mpdf = \App\Services\Pdf\PdfService::make([
                'directionality' => app()->getLocale() == 'ar' ? 'rtl' : 'ltr',
            ]);
            $mpdf->setAutoTopMargin = 'stretch';
            $mpdf->SetWatermarkText("NEOEHS", 0.2, 45);
            $mpdf->showWatermarkText = true;
            $view = view('chemical.category.export_pdf', $data);
            $html = $view->render();
            $mpdf->WriteHTML($html);
            $filename = __('chemical.cat') . ".pdf";
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function ExportExcel(Request $request)
    {
        try {
            $allData = $this->category->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __("chemical.cat"),
                __("common.created_date")
            ];
            $i = 1;
            foreach ($allData as $data) {
                $export = [];
                $export[] =  $i;
                $export[] =  $data->category;
                $export[] =  Displaydateformat($data->created_at);
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload(__('chemical.cat') . '.xlsx')
                ->addHeader($header)
                ->addRows(
                    $exportData
                );
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function CatUniquecheck(Request $request)
    {
        if ($request->ajax()) {
            $category = $request->category;
            $id = $request->id;
            if ($id == '') {
                $record = $this->category->uniqueCheck($category);
            } else {
                $id = decryptId($id);
                $record = $this->category->ExistuniqueCheck($category, $id);
            }
            if ($record->count()) {
                return Response::json(false);
            }
            return Response::json(true);
        }
    }
    // subcat start here
    public function subcat_list(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $subdata = $this->subcat->list();
                    $datatables = Datatables::of($subdata['data'])
                        ->addIndexColumn()
                        ->addColumn('created_date', function ($row) {
                            return Displaydateformat($row->created_at);
                        })
                        ->addColumn('action', function ($row) {
                            $btn = '';
                            if (CheckUserPermission('edit')) {
                                $btn .= '<a href="' . admin_url('chemical/subcat/edit/' . encryptId($row->id)) . '" class=" " title="Edit"><i class="fa-solid fa-pen-to-square text-info"></i> ';
                            }
                            if (CheckUserPermission('delete')) {
                                $btn .= '<a href="javascript:void(0);"  data-id="' . encryptId($row->id) .  '" class="recordDelete1" title="Delete"><i class="fa-solid fa-trash text-danger" ></i></i></a> ';
                            }
                            return $btn;
                        })
                        ->rawColumns(['action', 'created_date'])
                        ->setFilteredRecords($subdata['total_records'])
                        ->setTotalRecords($subdata['total_records'])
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
            'delete_url' => admin_url('chemical/subcat/delete'),
        );
        return view('chemical.subcategory.list', $data);
    }
    public function Sub_Add()
    {
        try {
            $category  = $this->category->select('id', 'category')->where('category_status', '1')->get();
            $data = array(
                'category' => $category,
            );
            return view('chemical.subcategory.add', $data);
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function SubuniqueCheck(Request $request)
    {
        if ($request->ajax()) {
            if (!$request->cat_id) {
                return response()->json(true);
            }
            $sub_cat = trim($request->sub_cat);
            $category = decryptId($request->cat_id);
            $id = $request->id ?? null;
            $query = $this->subcat
                ->whereRaw('LOWER(subcategory) = ?', [strtolower($sub_cat)])
                ->where('fk_cat_id', $category);
            if ($id) {
                $query->where('id', '!=', decryptId($id));
            }
            $exists = $query->exists();
            return response()->json(!$exists);
        }
    }
    public function sub_store(Request $request)
    {
        try {
            $rules = [
                'cat_id'    => 'required',
                'sub_cat'   => 'required|array|min:1',
                'sub_cat.*' => 'required|string|max:255',
            ];
            $messages = [
                'cat_id' => __('chemical.please_enter_cat'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $this->subcat->store();
                Session::flash('success', __('common.created_success_msg'));
            } catch (Exception $ex) {
                dd($ex);
                report($ex);
                Session::flash('error', __('common.something_went_wrong'));
            }
            return redirect(admin_url('chemical/subcat'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('chemical/subcat'));
        }
    }
    public function sub_delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->subcat->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => __('chemical.subcat_delete_msg')], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => __('common.tryafter')], 406);
        }
    }
    public function subcat_delete(Request $request)
    {
        try {
            $id = $request->id;
            $this->subcat->deletee($id);
            return response()->json(['status' => 'success', 'msg' => __('chemical.subcat_delete_msg')], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => __('common.tryafter')], 406);
        }
    }
    public function sub_edit(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $category  = $this->category->select('id', 'category')->where('category_status', '1')->get();
            $subcategory  = $this->subcat->select('id', 'subcategory')->where('subcategory_status', '1')
                ->where('fk_cat_id', $id)
                ->get();
            $data = array(
                'category' => $category,
                'subcategory' => $subcategory,
                'selected_cat_id' => $id,
            );
            return view('chemical.subcategory.edit', $data);
        } catch (Exception $error) {
            report($error->getMessage());
        }
    }
    public function sub_update(Request $request)
    {
        try {
            $rules = [
                'cat_id'    => 'required',
                'sub_cat'   => 'required|array|min:1',
                'sub_cat.*' => 'required|string|max:255',
            ];
            $messages = [
                'cat_id.required' => __('chemical.please_enter_cat'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            $this->subcat->updates();
            Session::flash('success', __('common.updated_success_msg'));
            return redirect(admin_url('chemical/subcat'));
        } catch (Exception $ex) {
            report($ex);
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('chemical/subcat'));
        }
    }
    public function sub_exportPdf(Request $request)
    {
        try {
            $allData = $this->subcat->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __("chemical.cat"),
                __("chemical.subcat"),
                __("common.created_date"),
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => __('chemical.subcat_details'),
            );
            $mpdf = \App\Services\Pdf\PdfService::make([
                'directionality' => app()->getLocale() == 'ar' ? 'rtl' : 'ltr',
            ]);
            $mpdf->setAutoTopMargin = 'stretch';
            $mpdf->SetWatermarkText("NEOEHS", 0.2, 45);
            $mpdf->showWatermarkText = true;
            $view = view('chemical.subcategory.export_pdf', $data);
            $html = $view->render();
            $mpdf->WriteHTML($html);
            $filename = __('chemical.subcat') . ".pdf";
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function sub_ExportExcel(Request $request)
    {
        try {
            $allData = $this->subcat->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __("chemical.cat"),
                __("chemical.subcat"),
                __("common.created_date")
            ];
            $i = 1;
            foreach ($allData as $data) {
                $export = [];
                $export[] =  $i;
                $export[] =  $data->category;
                $export[] =  $data->subcategories;
                $export[] =  Displaydateformat($data->created_at);
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload(__('chemical.subcat') . '.xlsx')
                ->addHeader($header)
                ->addRows(
                    $exportData
                );
        } catch (Exception $ex) {
            report($ex);
        }
    }
    // equipments start here
    public function chemical_list(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $chemical = $this->chemical->list();
                    $datatables = Datatables::of($chemical['data'])
                        ->addIndexColumn()
                        ->addColumn('created_date', function ($row) {
                            return Displaydateformat($row->created_at);
                        })
                        ->addColumn('action', function ($row) {
                            $btn = '';
                            if (CheckUserPermission('edit')) {
                                $btn .= '<a href="' . admin_url('chemical/chemical/edit/' . encryptId($row->subcat_id)) . '" class=" " title="Edit"><i class="fa-solid fa-pen-to-square text-info"></i> ';
                            }
                            if (CheckUserPermission('delete')) {
                                $btn .= '<a href="javascript:void(0);"  data-id="' . encryptId($row->subcat_id) .  '" class="recordDelete1" title="Delete"><i class="fa-solid fa-trash text-danger" ></i></i></a> ';
                            }
                            return $btn;
                        })
                        ->rawColumns(['action', 'created_date'])
                        ->setFilteredRecords($chemical['total_records'])
                        ->setTotalRecords($chemical['total_records'])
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
            'delete_url' => admin_url('chemical/chem/delete'),
        );
        return view('chemical.chemical.list', $data);
    }
    public function chemical_delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->chemical->deletechem($id);
            return response()->json(['status' => 'success', 'msg' => __('chemical.chem_delete_msg')], 200);
        } catch (Exception $ex) {
            dd($ex);
            return response()->json(['status' => 'error', 'msg' => __('common.tryafter')], 406);
        }
    }
    public function chemical_exportPdf(Request $request)
    {
        try {
            $allData = $this->chemical->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __("chemical.cat"),
                __('chemical.subcat'),
                __('chemical.chemical'),
                __("common.created_date"),
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => __('chemical.chem_details'),
            );
            $mpdf = \App\Services\Pdf\PdfService::make([
                'directionality' => app()->getLocale() == 'ar' ? 'rtl' : 'ltr',
            ]);
            $mpdf->setAutoTopMargin = 'stretch';
            $mpdf->SetWatermarkText("NEOEHS", 0.2, 45);
            $mpdf->showWatermarkText = true;
            $view = view('chemical.chemical.export_pdf', $data);
            $html = $view->render();
            $mpdf->WriteHTML($html);
            $filename = __('chemical.chemical') . ".pdf";
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function chemical_ExportExcel(Request $request)
    {
        try {
            $allData = $this->chemical->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __("chemical.cat"),
                __("chemical.subcat"),
                __("chemical.chemical"),
                __("common.created_date")
            ];
            $i = 1;
            foreach ($allData as $data) {
                $export = [];
                $export[] =  $i;
                $export[] =  $data->category;
                $export[] =  $data->subcategory;
                $export[] =  $data->chemicals;
                $export[] =  Displaydateformat($data->created_at);
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload(__('chemical.chemicals') . '.xlsx')
                ->addHeader($header)
                ->addRows(
                    $exportData
                );
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function chemical_Add()
    {
        try {
            $category  = $this->category->select('id', 'category')->where('category_status', '1')->get();
            $data = array(
                'category' => $category,
            );
            return view('chemical.chemical.add', $data);
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function getsubcatdata(Request $request)
    {
        $id = decryptId($request->catId);
        $subcategory = $this->subcat
            ->select('id', 'subcategory')
            ->where('subcategory_status', '1')
            ->where('fk_cat_id', $id)
            ->get();
        return response()->json($subcategory);
    }
    public function chemical_store(Request $request)
    {
        try {
            $rules = [
                'cat_id'     => 'required',
                'subcat_id'  => 'required',
                'chemical'   => 'required|array|min:1',
                'chemical.*' => 'required|string|max:255',
            ];
            $messages = [
                'cat_id.required'    => __('chemical.please_enter_cat'),
                'subcat_id.required' => __('chemical.subcatreq'),
                'chemical.*.required' => __('chemical.chem_req'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            $files = $request->file('useeafterfix');
            $cat_id = decryptId($request->cat_id);
            $subcat_id = $request->subcat_id;
            $chemicalInputs = $request->chemical;
            $destinationPath = storage_path('app/public/chemical_master');
            if (!File::exists($destinationPath)) {
                File::makeDirectory($destinationPath, 0777, true, true);
            }
            foreach ($chemicalInputs as $index => $chemName) {
                $file = $files[$index] ?? null;
                $fileName = null;
                $filePath = null;
                $fileType = null;
                if ($file) {
                    $fileName = Str::uuid()->toString() . '.' . $file->getClientOriginalExtension();
                    $filePath = 'storage/chemical_master/' . $fileName;
                    $fileType = $file->getMimeType();
                    $file->move($destinationPath, $fileName);
                }
                $this->chemical->store(
                    $cat_id,
                    $subcat_id,
                    $chemName,
                    $fileName,
                    $filePath,
                    $fileType
                );
            }
            Session::flash('success', __('common.created_success_msg'));
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
            Session::flash('error', __('common.something_went_wrong'));
        }
        return redirect(admin_url('chemical/chemical'));
    }
    public function chemical_edit(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $category  = $this->category->select('id', 'category')->where('category_status', '1')->get();
            $subcategory  = $this->subcat->select('id', 'subcategory')->where('subcategory_status', '1')
                ->where('fk_cat_id', $id)
                ->get();
            $chemical  = $this->chemical->select('*')->where('chemical_status', '1')
                ->where('fk_subcat_id', $id)
                ->get();
            $selecetedcat = $chemical[0]->fk_cat_id;
            $selecetedsubcat = $chemical[0]->fk_subcat_id;
            $data = array(
                'category' => $category,
                'subcategory' => $subcategory,
                'selecetedcat' => $selecetedcat,
                'selecetedsubcat' => $selecetedsubcat,
                'chemicals' => $chemical
            );
            return view('chemical.chemical.edit', $data);
        } catch (Exception $error) {
            report($error->getMessage());
        }
    }
    public function chemicalUnique(Request $request)
    {
        if ($request->ajax()) {
            $chemical = trim($request->chemical);
            $cat = decryptId($request->cat_id);
            $subcat = $request->subcat_id;
            $chemId = $request->chem_id;
            $query = $this->chemical
                ->whereRaw('LOWER(chemical) = ?', [strtolower($chemical)])
                ->where('fk_cat_id', $cat)
                ->where('fk_subcat_id', $subcat);
            if (!empty($chemId)) {
                $query->where('id', '!=', $chemId);
            }
            $exists = $query->exists();
            return response()->json(!$exists);
        }
    }
    public function chemical_update(Request $request)
    {
        try {
            $cat_id = decryptId($request->cat_id);
            $subcat_id = $request->subcat_id;
            $chemicalInputs = $request->input('chemical');
            $chemIds = $request->input('chem_id');
            $files = $request->file('useeafterfix');
            $rules = [
                'cat_id' => 'required',
                'subcat_id' => 'required',
            ];
            $messages = [
                'cat_id.required' => __('chemical.please_enter_cat'),
                'subcat_id.required' => __('chemical.enter_subcat'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            $destinationPath = storage_path('app/public/chemical_master');
            if (!File::exists($destinationPath)) {
                File::makeDirectory($destinationPath, 0777, true, true);
            }
            foreach ($chemicalInputs as $index => $chemName) {
                $file = $files[$index] ?? null;
                $chemId = $chemIds[$index] ?? null;
                $fileName = null;
                $filePath = null;
                $fileType = null;
                if ($file) {
                    $fileName = Str::uuid()->toString() . '.' . $file->getClientOriginalExtension();
                    $filePath = 'storage/chemical_master/' . $fileName;
                    $fileType = $file->getMimeType();
                    $file->move($destinationPath, $fileName);
                }
                $this->chemical->updates(
                    $chemId,
                    $cat_id,
                    $subcat_id,
                    $chemName,
                    $fileName,
                    $filePath,
                    $fileType
                );
            }
            Session::flash('success', __('common.updated_success_msg'));
            return redirect(admin_url('chemical/chemical'));
        } catch (Exception $ex) {
            report($ex);
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('chemical/chemical'));
        }
    }
    public function update_delete(Request $request)
    {
        try {
            $id = $request->id;
            $this->chemical->deletee($id);
            return response()->json(['status' => 'success', 'msg' => __('chemical.chem_delete_msg')], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => __('common.tryafter')], 406);
        }
    }
    // supplier
    public function supplier_list(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data = $this->supplier->list();
                    $datatables = Datatables::of($data['data'])
                        ->addIndexColumn()
                        ->addColumn('created_date', function ($row) {
                            return Displaydateformat($row->created_at);
                        })
                        ->addColumn('contact_person', function ($row) {
                            return ($row->contact_person ?: '-');
                        })
                        ->addColumn('email_id', function ($row) {
                            return ($row->email_id ?: '-');
                        })
                        ->addColumn('action', function ($row) {
                            $btn = '';
                            if (CheckUserPermission('edit')) {
                                $btn .= '<a href="' . admin_url('chemical/supplier/edit/' . encryptId($row->id)) . '" class=" " title="Edit"><i class="fa-solid fa-pen-to-square text-info"></i> ';
                            }
                            if (CheckUserPermission('delete')) {
                                $btn .= '<a href="javascript:void(0);"  data-id="' . encryptId($row->id) .  '" class="recordDelete1" title="Delete"><i class="fa-solid fa-trash text-danger" ></i></i></a> ';
                            }
                            if (CheckUserPermission('view')) {
                                $btn .= '<a href="' . admin_url('chemical/supplier/view/' . encryptId($row->id)) . '" class=" " title="View"><i class="fa-solid fa-eye text-info"></i> ';
                            }
                            return $btn;
                        })
                        ->rawColumns(['action', 'created_date', 'contact_person', 'email_id'])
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
            'delete_url' => admin_url('chemical/supplier/delete'),
        );
        return view('chemical.supplier.list', $data);
    }
    public function supplier_Add()
    {
        try {
            return view('chemical.supplier.add');
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function supplier_store(Request $request)
    {
        try {
            $rules = [
                'company_name' => 'required',
            ];
            $messages = [
                'company_name' => __('chemical.enter_supp_comp_name'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $supplier = $this->supplier->store();
                Session::flash('success', __('common.created_success_msg'));
            } catch (Exception $ex) {
                dd($ex);
                report($ex);
                Session::flash('error', __('common.something_went_wrong'));
            }
            return redirect(admin_url('chemical/supplier'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('chemical/supplier'));
        }
    }
    public function supplier_edit(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $supplier  = $this->supplier->select('*')->where('supplier_status', '1')
                ->where('id', $id)
                ->first();
            $data = array(
                'supplier' => $supplier,
            );
            return view('chemical.supplier.edit', $data);
        } catch (Exception $error) {
            dd($error);
            report($error->getMessage());
        }
    }
    public function supplier_update(Request $request)
    {
        try {
            $rules = [
                'company_name' => 'required',
            ];
            $messages = [
                'company_name.required' => __('chemical.enter_supp_comp_name'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            $this->supplier->updates();
            Session::flash('success', __('common.updated_success_msg'));
            return redirect(admin_url('chemical/supplier'));
        } catch (Exception $ex) {
            report($ex);
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('chemical/supplier'));
        }
    }
    public function supplier_delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->supplier->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => __('chemical.supplier_delete_msg')], 200);
        } catch (Exception $ex) {
            dd($ex);
            return response()->json(['status' => 'error', 'msg' => __('common.tryafter')], 406);
        }
    }
    public function supplier_view(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $listSupplierdata = $this->supplier->getsupplierdata($id);
            $data = array(
                'listSupplierdata' => $listSupplierdata,
            );
            return view('chemical.supplier.view', $data);
        } catch (Exception $error) {
            dd($error);
            report($error->getMessage());
        }
    }
    public function supplier_exportPdf(Request $request)
    {
        try {
            $allData = $this->supplier->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __("chemical.supplier_id"),
                __("chemical.supplier_comp_name"),
                __("chemical.cont_person"),
                __("chemical.email_id"),
                __("common.created_date")
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => __('chemical.supplier_details'),
            );
            $mpdf = \App\Services\Pdf\PdfService::make([
                'directionality' => app()->getLocale() == 'ar' ? 'rtl' : 'ltr',
            ]);
            $mpdf->setAutoTopMargin = 'stretch';
            $mpdf->SetWatermarkText("NEOEHS", 0.2, 45);
            $mpdf->showWatermarkText = true;
            $view = view('chemical.supplier.export_pdf', $data);
            $html = $view->render();
            $mpdf->WriteHTML($html);
            $filename = __('chemical.supplier') . ".pdf";
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function  supplier_ExportExcel(Request $request)
    {
        try {
            $allData = $this->supplier->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', __('common.nodata'));
            }
            $header = [
                __("common.sno"),
                __("chemical.supplier_id"),
                __("chemical.supplier_comp_name"),
                __("chemical.cont_person"),
                __("chemical.email_id"),
                __("common.created_date")
            ];
            $i = 1;
            foreach ($allData as $data) {
                $export = [];
                $export[] =  $i;
                $export[] = $data->supplier_un_id ?? '-';
                $export[] = $data->company_name ?? '-';
                $export[] = $data->contact_person ?? '-';
                $export[] = $data->email_id ?? '-';
                $export[] = $data->created_at ? Displaydateformat($data->created_at) : '-';
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload(__('chemical.supplier') . '.xlsx')
                ->addHeader($header)
                ->addRows(
                    $exportData
                );
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function Uniquecheck(Request $request)
    {
        if ($request->ajax()) {
            $company_name = $request->company_name;
            $id = $request->id;
            if (empty($id)) {
                $exists = $this->supplier
                    ->where('company_name', $company_name)
                    ->exists();
            } else {
                $exists = $this->supplier
                    ->where('company_name', $company_name)
                    ->where('id', '!=', $id)
                    ->exists();
            }
            return response()->json(!$exists);
        }
    }
}
