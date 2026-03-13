<?php

namespace App\Http\Controllers\Ptw\Masters;

use App\Http\Controllers\Controller;
use App\Models\Ptw\Masters\Ptw_Category_Model;
use App\Models\Ptw\Masters\Ptw_Check_Points_Model;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Spatie\SimpleExcel\SimpleExcelWriter;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Exception;
use DataTables;
use Response;

class Ptw_Check_Points extends Controller
{
    private $ptw_Category;
    private $ptw_check_points_model;

    public function __construct()
    {
        $this->ptw_Category = new Ptw_Category_Model();
        $this->ptw_check_points_model = new Ptw_Check_Points_Model();
    }
    public function index(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data =  $this->ptw_check_points_model->list();
                    $datatables = Datatables::of($data['data'])
                        ->addIndexColumn()
                        ->addColumn('created_at', function ($row) {
                            return Displaydateformat($row->created_at);
                        })
                        ->addColumn('action', function ($row) {
                            $btn = '';
                            if (CheckUserPermission('edit')) {
                                $btn .= '<a href="' . admin_url('ptw/check_point/edit/' . encryptId($row->id)) . '" class=" " title="Edit"><i class="fa-solid fa-pen-to-square text-info"></i> ';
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
        $categoryList  = $this->ptw_Category->select('id', 'category')->where('category_status', '1')->get();
        $data = array(
        'categoryList' => $categoryList,
        'delete_url' => admin_url('ptw/check_point/delete'),
        );
        return view('ptw.master.check_points.list', $data);
    }

    public function Add()
    {
        try {
            $required_fields = [
                '' => 'Select Mandatory',
                '1' => 'Yes',
                '2' => 'No',
            ];
            $categoryList  = $this->ptw_Category->select('id', 'category')->where('category_status', '1')->get();
            $data = array(
                'categoryList' => $categoryList,
                'required_fields' => $required_fields,
            );
            return view('ptw.master.check_points.add', $data);
        } catch (Exception $ex) {
            report($ex);
        }
    }

    public function Store(Request $request)
    {
        try {
            $rules = [
                'category' => 'required',
                'subcategorydata' => 'required',
            ];
            $messages = [
                'category.required' => 'Please Select Category',
                'subcategorydata.required' => 'Please Enter Check Points',
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $subcategorydata = $this->ptw_check_points_model->store();
                Session::flash('success', 'Your data has been created successfully!');
            } catch (Exception $ex) {
                dd($ex);
                report($ex);
                Session::flash('error', 'Something went wrong, Please try after sometimes!');
            }
            return redirect(admin_url('ptw/exc_checkpoints_list'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', 'Something went wrong, Please try after sometimes!');
            return redirect(admin_url('ptw/exc_checkpoints_list'));
        }
    }

    public function Delete_check_point_data(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->ptw_check_points_model->where('id', $id)->update([
                'subcategorydata_status' => '0',
                'trash'      => 'YES',
                'updated_by' => Auth::id(),
            ]);
            return response()->json(['status' => 'success', 'msg' => 'Check Point deleted successfully'], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => 'Please try after some time'], 406);
        }
    }
    public function Delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->ptw_check_points_model->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => 'Sub Category Data deleted successfully'], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => 'Please try after some time'], 406);
        }
    }

    public function Edit(Request $request)
    {
        try {
            $required_fields = [
                '1' => 'Yes',
                '2' => 'No',
            ];

            // This ID comes from list → fk_cat_id
            $category_id = decryptId($request->id);

            // Fetch all checkpoints under this category
            $subcategorydatas = $this->ptw_check_points_model
                ->where('fk_cat_id', $category_id)
                ->where('subcategorydata_status', '1')
                ->orderBy('id', 'ASC')
                ->get();

            // Category list
            $categoryList = $this->ptw_Category
                ->select('id', 'category')
                ->where('category_status', '1')
                ->get();
            $data = [
                'categoryList'      => $categoryList,
                'subcategorydatas'  => $subcategorydatas,
                'required_fields'   => $required_fields,
                'category_id'       => $category_id, // for selected category
            ];
            return view('ptw.master.check_points.edit', $data);
        } catch (Exception $error) {
            dd($error);
            report($error->getMessage());
        }
    }

    public function Update(Request $request)
    {
        try {
            $rules = [
                'category' => 'required',
                'subcategorydata' => 'required',
            ];
            $messages = [
                'category.required' => 'Please Select Category',
                'subcategorydata.required' => 'Please Enter Check Points',
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $subcategorydata = $this->ptw_check_points_model->updates();
                Session::flash('success', 'Your data has been updated successfully!');
            } catch (Exception $ex) {
                dd($ex);
                report($ex);
                Session::flash('error', 'Something went wrong, Please try after sometimes!');
            }
            return redirect(admin_url('ptw/exc_checkpoints_list'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', 'Something went wrong, Please try after sometimes!');
            return redirect(admin_url('ptw/exc_checkpoints_list'));
        }
    }

    public function exportPdf(Request $request)
    {
        try {
            $allData = $this->ptw_check_points_model->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', 'No data found');
            }
            $header = [
                __("common.sno"),
                'Category',
                'Check points',
                __("common.created_date"),
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => " Check Points Details",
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
            $view = view('ptw.master.check_points.pdf', $data);
            $html = $view->render();
            $mpdf->WriteHTML($html);
            $filename = "PTW Check Points.pdf";
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
        }
    }

    public function ExportExcel(Request $request)
    {
        try {
            $allData = $this->ptw_check_points_model->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', 'No data found');
            }
            $header = [
                __("common.sno"),
                'Category',
                'Check points',
                __("common.created_date"),
            ];
            $i = 1;
            foreach ($allData as $data) {
                $export = [];
                $export[] =  $i;
                $export[] =  $data->category;
                $export[] =  $data->check_points;
                $export[] =  Displaydateformat($data->created_at);
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload('PTW Check Points.xlsx')
                ->addHeader($header)
                ->addRows(
                    $exportData
                );
        } catch (Exception $ex) {
            report($ex);
        }
    }

    public function uniqueCheckpoint(Request $request)
    {
        if ($request->ajax()) {

            $checkpoint = trim($request->checkpoint);
            $categoryId = decryptId($request->category);
            $id = $request->id ? decryptId($request->id) : null;

            $query = $this->ptw_check_points_model->where('subcategorydata', $checkpoint)->where('fk_cat_id', $categoryId);

            if ($id) {
                $query->where('id', '!=', $id);
            }

            return response()->json(!$query->exists());
        }
    }
}
