<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Spatie\SimpleExcel\SimpleExcelWriter;
use Str;
use PDF;
use Mail;
use Session;
use Exception;
use DataTables;
use Response;
use App\Models\User;
use App\Models\UserRole;

class UserRoleController extends Controller
{
    private $user_role;
    private $user;
    public function __construct()
    {
        $this->user_role = new UserRole();
        $this->user = new User();
    }
    public function index(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data =  $this->user_role->list();
                    // dd($data);
                    $datatables = Datatables::of($data['data'])
                        ->addIndexColumn()
                        ->addColumn('status', function ($row) {
                            $text = "<span style='color:red'>" . __('common.inactive') . "<span>";
                            if ($row->id != 1) {
                                if ($row->status == 1) {
                                    $text = "<span style='color:green;cursor:pointer' class= 'statusChange' data-id='" . encryptId($row->id) . "' data-type = '1' >" . __('common.active') . "<span>";
                                } else if ($row->status == 0) {
                                    $text = "<span style='color:red;cursor:pointer' class= 'statusChange' data-id='" . encryptId($row->id) . "' data-type = '0' >" . __('common.inactive') . "<span>";
                                }
                            } else {
                                $text = '-';
                            }
                            return $text;
                        })
                        ->addColumn('role_name', function ($row) {
                            return $row->role_name;
                        })
                        ->addColumn('created_at', function ($row) {
                            return Displaydatetimeformat($row->created_at);
                        })
                        ->addColumn('created_by', function ($row) {
                            return getUsername($row->created_by);
                        })
                        ->addColumn('action', function ($row) {
                            $btn = '';
                            if ($row->id != 1) {
                                $btn = '<a href="' . admin_url('administration/role/view/' . encryptId($row->id)) . '"   class="" title="' . __('common.view') . '"><i class="fa-solid fa-eye"></i></a> ';
                                $btn .= '<a href="' . admin_url('administration/role/edit/' . encryptId($row->id)) . '" class=" " title="' . __('common.edit') . '"><i class="fa-solid fa-pen-to-square"></i> ';
                                $btn .= '<a href="javascript:void(0);"  data-id="' . encryptId($row->id) . '"  class="recordDelete1" title="' . __('common.delete') . '"><i class="fa-solid fa-trash text-danger" ></i></i></a> ';
                            } else {
                                $btn .= '-';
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
                    return response()->json(['status' => 'error', 'msg' => __('common.tryafter')], 406);
                }
            }
        }
        $data = array(
            'delete_url' => admin_url('administration/role/delete')
        );
        return view('master.role.list', $data);
    }
    public function Add(Request $request)
    {
        try {
            $data = array();
            return view('master.role.add', $data);
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function Store(Request $request)
    {
        try {
            $rules = [
                'role_id' => 'required',
                'role_name' => 'required',
            ];
            $messages = [
                'role_id.required' => __('administration.role_id_required'),
                'role_name.required' => __('administration.role_name_required'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            try {
                $this->user_role->store();
                Session::flash('success', __('administration.role_added_success'));
            } catch (Exception $ex) {
                Session::flash('error', __('common.something_went_wrong'));
            }
            return redirect(admin_url('administration/role/list'));
        } catch (Exception $ex) {
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('administration/role/list'));
        }
    }
    public function View(Request $request)
    {
        try {
            $id = decryptId($request->id);
            if (Auth::check()) {
                $role = $this->user_role->selectOne($id);
                $data = array(
                    'role' => $role,
                );
            }
            return view('master.role.view', $data);
        } catch (Exception $ex) {
            report($ex);
        }
    }
    public function Edit(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $role = $this->user_role->selectOne($id);
            $data = array(
                'role' => $role,
            );
            return view('master.role.edit', $data);
        } catch (Exception $error) {
            report($error->getMessage());
        }
    }
    public function Update(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $rules = [
                'role_id' => 'required',
                'role_name' => 'required',
            ];
            $messages = [
                'role_id.required' => __('administration.role_id_required'),
                'role_name.required' => __('administration.role_name_required'),
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            $this->user_role->updates($id);
            Session::flash('success', __('administration.role_updated_success'));
            return redirect(admin_url('administration/role/list'));
        } catch (Exception $ex) {
            Session::flash('error', __('common.something_went_wrong'));
            return redirect(admin_url('administration/role/list'));
        }
    }
    public function Uniquecheck(Request $request)
    {
        if ($request->ajax()) {
            $role_name = $request->role_name;
            $id = $request->id;
            if ($id == '') {
                $record = $this->user_role->uniqueCheck($role_name);
            } else {
                $id = decryptId($id);
                $record = $this->user_role->ExistuniqueCheck($role_name, $id);
            }
            if ($record->count()) {
                return Response::json(false);
            }
            return Response::json(true);
        }
    }
    public function StatusChange(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->user_role->statuschange($id);
            return response()->json(['status' => 'success', 'msg' => __('administration.role_status_changed')], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'msg' => __('common.tryafter')], 406);
        }
    }
    public function Delete(Request $request)
    {
        try {
            $id = decryptId($request->id);
            $this->user_role->deleterecord($id);
            return response()->json(['status' => 'success', 'msg' => __('administration.role_deleted_success')], 200);
        } catch (Exception $ex) {
            dd($ex);
            return response()->json(['status' => 'error', 'msg' => __('common.tryafter')], 406);
        }
    }
    public function ExportExcel(Request $request)
    {
        try {
            $allData = $this->user_role->exportdata();
            $header = [
                __('common.sno'),
                __('common.user_role_id'),
                __('administration.role_name'),
                __('common.status'),
                __('common.created_date'),
            ];
            if (app()->getLocale() == 'ar') {
                $header = array_reverse($header);
            }
            $exportData = [];
            $i = 1;
            foreach ($allData as $data) {
                $export = [];
                $export[__('common.sno')] =  $i;
                $export[__('common.user_role_id')] =  $data->role_id;
                $export[__('administration.role_name')] =  $data->role_name;
                $export[__('common.status')] =  $data->status == 1 ? __('common.active') : __('common.inactive');
                // $export['Created User'] =  getusername($data->created_by);
                $export[__('common.created_date')] =  Displaydateformat($data->created_at);
                if (app()->getLocale() == 'ar') {
                    $export = array_reverse($export);
                }
                $exportData[] = $export;
                $i++;
            }
            $writer = SimpleExcelWriter::streamDownload(__('common.user_role') . '.xlsx')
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
            $allData = $this->user_role->exportdata();
            $header = [
                __('common.sno'),
                __('common.user_role_id'),
                __('administration.role_name'),
                __('common.status'),
                __('common.created_date'),
            ];
            $data = array(
                'header' => $header,
                'content' => $allData,
                'pagetitle' => __('administration.role_details_pdf'),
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
            $view = view('master.role.pdf', $data);
            $html = $view->render();
            $mpdf->autoScriptToLang = true;
            $mpdf->autoLangToFont = true;
            $mpdf->WriteHTML($html);
            $filename = __('common.user_role') . '.pdf';
            $mpdf->Output($filename, 'D');
        } catch (Exception $ex) {
            report($ex);
        }
    }
}
