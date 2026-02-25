<?php
namespace App\Http\Controllers\Policy_Management;
use Illuminate\Support\Carbon;
use App\Models\Policy_Management\Masters\Policy_Category_Master;
use App\Models\Policy_Management\Masters\Policy_Type_Master;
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
class Policy_Type_Controller extends Controller
{
    private $poli_cat;
    private $poli_type;
    public function __construct()
    {
        $this->poli_cat = new Policy_Category_Master;
        $this->poli_type = new Policy_Type_Master;
    }
     public function index(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data =  $this->poli_type->list();
                    $datatables = Datatables::of($data['data'])
                        ->addIndexColumn()
                        ->addColumn('created_at', function ($row) {
                            return Displaydateformat($row->created_at);
                        })
                        ->addColumn('action', function ($row) {
                            $btn = '';
                            if (CheckUserPermission('edit')) {
                                $btn .= '<a href="' . admin_url('policy/policy_type/edit/' . encryptId($row->id)) . '" class=" " title="Edit"><i class="fa-solid fa-pen-to-square text-info"></i> ';
                            }
                            if (CheckUserPermission('delete')) {
                                $btn .= '<a href="javascript:void(0);"  data-id="' . encryptId($row->id) . '"  data-login_id="' . encryptId($row->login_id) . '" class="recordDelete1" title="Delete"><i class="fa-solid fa-trash text-danger" ></i></i></a> ';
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
        $CategoryList  = $this->poli_cat->where('status', '1')->get();
        $data = array(
            'CategoryList' => $CategoryList,
            'delete_url' => admin_url('policy/policy_type/delete')
        );
        return view('policy_management.master.policy_type.list', $data);
    }
       public function Add(Request $request)
    {
        try {
            $CategoryList  = $this->poli_cat->select('id', 'category')->where('status', '1')->get();
            $data = array(
                'CategoryList' => $CategoryList
            );
            return view('policy_management.master.policy_type.add', $data);
        } catch (Exception $ex) {
            report($ex);
        }
    }
      public function Uniquecheck(Request $request)
    {
        if ($request->ajax()) {
            $policy_type = $request->policy_type;
            $category = decryptId($request->category);
            $id = $request->id;
            if ($id == '') {
                $record = $this->poli_type->uniqueCheck($policy_type, $category);
            } else {
                $id = decryptId($id);
                $record = $this->poli_type->ExistuniqueCheck($policy_type, $category, $id);
            }
            if ($record->count()) {
                return Response::json(false);
            }
            return Response::json(true);
        }
    }
    public function Store(Request $request)
    {
        try {
            $rules = [
                'category' => 'required',
                'policy_type' => 'required',
            ];
            $messages = [
                'category' => 'Please enter the Category',
                'policy_type' => 'Please enter the Policy Type',
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $policytypedata = $this->poli_type->store();
                Session::flash('success', 'Your data has been created successfully!');
            } catch (Exception $ex) {
                dd($ex);
                report($ex);
                Session::flash('error', 'Something went wrong, Please try after sometimes!');
            }
            return redirect(admin_url('policy/policy_type'));
        } catch (Exception $ex) {
            dd($ex);
            Session::flash('error', 'Something went wrong, Please try after sometimes!');
            return redirect(admin_url('policy/policy_type'));
        }
    }
       public function Edit(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $CategoryList  = $this->poli_cat->select('id', 'category')->where('status', '1')->get();
            $poli_type = $this->poli_type->find($id);
            $data = array(
                'CategoryList' => $CategoryList,
                'poli_type' => $poli_type,
            );
            return view('policy_management.master.policy_type.edit', $data);
        } catch (Exception $error) {
            report($error->getMessage());
        }
    }
    public function update(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $rules = [
                'edit_category' => 'required',
                'edit_policy_type' => 'required',
            ];
            $messages = [
                'edit_category.required' => 'Please enter Category',
                'edit_policy_type.required' => 'Please enter Policy Type',
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            $this->poli_type->updates($id);
            Session::flash('success', 'Your data has been updated successfully!');
            return redirect(admin_url('policy/policy_type'));
        } catch (Exception $ex) {
            dd($ex);
            report($ex);
            Session::flash('error', 'Something went wrong, Please try after sometimes!');
            return redirect(admin_url('policy/policy_type'));
        }
    }
    public function Delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->poli_type->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => 'Policy Type deleted successfully'], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => 'Please try after some time'], 406);
        }
    }
    public function exportPdf(Request $request)
    {
        try {
            $allData = $this->poli_type->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', 'No data found');
            }
            $header = [
                __("common.sno"),
                 'Category',
                 'Policy Type',
                __("common.created_date"),
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => "Policy Type Details",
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
            $mpdf->showWatermarkText = true;
            $view = view('policy_management.master.policy_type.export_pdf', $data);
            $html = $view->render();
            $mpdf->WriteHTML($html);
            $filename = "Policy Type.pdf";
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function ExportExcel(Request $request)
    {
        try {
            $allData = $this->poli_type->exportdata();
            if ($allData->isEmpty()) {
                return redirect()->back()->with('error', 'No data found');
            }
            $header = [
                __("common.sno"),
                'Category',
                 'Policy Type',
                __("common.created_date")
            ];
            $i = 1;
            foreach ($allData as $data) {
                $export = [];
                $export[] =  $i;
                $export[] =  $data->category;
                $export[] =  $data->policy_type;
                $export[] =  Displaydateformat($data->created_at);
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload('Policy Type.xlsx')
                ->addHeader($header)
                ->addRows(
                    $exportData
                );
        } catch (Exception $ex) {
            report($ex);
        }
    }
  public function list(Request $request, $categoryId)
    {
        $categoryId = decryptId($categoryId);
        $id = decryptId($request->id);
        $policytype = $this->poli_type->ajaxList($categoryId, $id);
        return response()->json($policytype);
    }
}
