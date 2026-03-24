<?php

namespace App\Http\Controllers\Inspection;

use App\Http\Controllers\Controller;
use App\Models\Inspection\Inspection_SubCategory_Model;
use App\Models\Inspection\Inspection_Category_Model;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Spatie\SimpleExcel\SimpleExcelWriter;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\JsonResponse;
use Session;
use Exception;
use DataTables;
use Response;

class Inspection_SubCategory extends Controller
{
    private $inspection_subcategory;
    private $inspection_category;
    public function __construct()
    {
        $this->inspection_subcategory = new Inspection_SubCategory_Model();
        $this->inspection_category = new Inspection_Category_Model();
    }
    public function index(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data =  $this->inspection_subcategory->list();
                    // dd($data);
                    $datatables = Datatables::of($data['data'])
                        ->addIndexColumn()
                        ->addColumn('created_at', function ($row) {
                            return Displaydateformat($row->created_at);
                        })
                        ->addColumn('action', function ($row) {
                            $btn = '';
                            if (CheckUserPermission('edit')) {
                                $btn .= '<a href="' . admin_url('inspection_subcategory/edit/' . encryptId($row->id)) . '" class=" " title="Edit"><i class="fa-solid fa-pen-to-square text-info"></i> ';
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

                    return response()->json(['status' => 'error', 'msg' => 'Please try after some time'], 406);
                }
            }
        }
        $data = array(
            'delete_url' => admin_url('inspection_subcategory/delete'),
        );
        return view('inspection_subcategory.list',$data);
    }

    public function Add()
    {
        try {
            $categoryList  = $this->inspection_category->select('id', 'category')->where('category_status', '1')->get();
            $data = array(
                'categoryList' => $categoryList,
            );
            return view('inspection_subcategory.add', $data);
        } catch (Exception $ex) {
            report($ex);
        }
    }

    public function Store(Request $request)
    {
        try {
            $rules = [
                'category' => 'required',
            ];
            $messages = [
                'category.required' => 'Please Select Category',
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $subcategory = $this->inspection_subcategory->store();
                Session::flash('success', 'Your data has been created successfully!');
            } catch (Exception $ex) {
                dd($ex);
                report($ex);
                Session::flash('error', 'Something went wrong, Please try after sometimes!');
            }
            return redirect(admin_url('inspection_subcategory/list'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', 'Something went wrong, Please try after sometimes!');
            return redirect(admin_url('inspection_subcategory/list'));
        }
    }

    public function Delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->inspection_subcategory->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => 'Sub Category deleted successfully'], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => 'Please try after some time'], 406);
        }
    }

    public function Delete_subcategory(Request $request)
    {
        try {
            $id = $request->id;
            $this->inspection_subcategory->deletesinglerecord($id);
            return response()->json(['status' => 'success', 'msg' => 'Sub Category deleted successfully'], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => 'Please try after some time'], 406);
        }
    }

    public function Edit(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $subcategories = $this->inspection_subcategory->find($id);
            $categoryList  = $this->inspection_category->select('id', 'category')->where('category_status', '1')->get();
            $data = [
                'categoryList' => $categoryList,
                'subcategories' => $subcategories,
            ];
            return view('inspection_subcategory.edit', $data);
        } catch (Exception $error) {
            report($error->getMessage());
        }
    }

    public function Update(Request $request)
    {
        try {
            $rules = [
                'category' => 'required',
            ];
            $messages = [
                'category.required' => 'Please Select Category',
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $subcategory = $this->inspection_subcategory->updates();
                Session::flash('success', 'Your data has been updated successfully!');
            } catch (Exception $ex) {
                dd($ex);
                report($ex);
                Session::flash('error', 'Something went wrong, Please try after sometimes!');
            }
            return redirect(admin_url('inspection_subcategory/list'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', 'Something went wrong, Please try after sometimes!');
            return redirect(admin_url('inspection_subcategory/list'));
        }
    }

    public function exportPdf(Request $request)
    {
        try {
            $allData = $this->inspection_subcategory->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', 'No data found');
            }
            $header = [
                __("common.sno"),
                'Category',
                'Sub Category',
                __("common.created_date"),
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => " Sub Category Details",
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
            $mpdf->SetWatermarkText("NEOEHS", 0.2, 45);
            $view = view('inspection_subcategory.pdf', $data);
            $html = $view->render();
            $mpdf->WriteHTML($html);
            $filename = "Inspection_subcategory.pdf";
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
        }
    }

    public function ExportExcel(Request $request)
    {
        try {
            $allData = $this->inspection_subcategory->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', 'No data found');
            }
            $header = [
                __("common.sno"),
                'Category',
                'Sub Category',
                __("common.created_date"),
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
            $writer = SimpleExcelWriter::streamDownload('Inspection_subcategory.xlsx')
                ->addHeader($header)
                ->addRows(
                    $exportData
                );
        } catch (Exception $ex) {
            report($ex);
        }
    }


    public function getSubcategories($category_id): JsonResponse
    {
        try {
            $id = decryptId($category_id);
            $subcategoryList = $this->inspection_subcategory
                ->select('id', 'subcategory')
                ->where('subcategory_status', '1')
                ->where('fk_category_id', $id)
                ->get();
            return response()->json([
                'status' => true,
                'subcategoryList' => $subcategoryList
            ]);
        } catch (Exception $error) {
            report($error);
            return response()->json([
                'status' => false,
                'message' => 'Something went wrong while fetching subcategories.'
            ], 500);
        }
    }

    public function SubuniqueCheck(Request $request)
    {
        if ($request->ajax()) {

            if (!$request->category) {
                return response()->json(true);
            }

            $subcategory = trim($request->subcategory);
            $category = decryptId($request->category);

            $id = $request->id ?? null;

            $query = $this->inspection_subcategory
                ->whereRaw('LOWER(subcategory) = ?', [strtolower($subcategory)])
                ->where('fk_category_id', $category);

            if ($id) {
                $query->where('id', '!=', decryptId($id));
            }

            $exists = $query->exists();

            return response()->json(!$exists);
        }
    }

}
