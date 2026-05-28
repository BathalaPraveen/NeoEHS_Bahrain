<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

use DB;
use Str;
use Exception;
use Yajra\DataTables\Facades\DataTables;
use Spatie\SimpleExcel\SimpleExcelWriter;
use Illuminate\Support\Facades\Session;

use App\Models\User;
use App\Models\Notification;
use App\Models\NotificationLog;


class NotificationController extends Controller
{

    private $notification;
    private $notificationlog;

    public function __construct()
    {
        //$this->middleware('auth');
        $this->notification = new Notification();
        $this->notificationlog = new NotificationLog();
    }

    public function notificationList(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }
        if ($request->ajax()) {
            try {
                $data = $this->notification->list();
                $datatables = Datatables::of($data['data'])
                    ->addIndexColumn()
                    ->addColumn('action', function ($row) {
                        $btn = '<a href="' . admin_url('administration/notification/view/' . encryptId($row->id)) . '" title="View"><i class="fa-solid fa-eye"></i></a>';
                        return $btn;
                    })
                    ->addColumn('module_type', function ($row) {
                            if ($row->module_type == 1) {
                                $text = "<span style='color:black;padding:5px 10px;cursor:pointer' data-id='" . encryptId($row->id) . "' data-type='1'>Observation</span>";
                            } else if ($row->module_type == 2) {
                                $text = "<span style='color:black;padding:5px 10px;cursor:pointer' data-id='" . encryptId($row->id) . "' data-type = '0' >Contractor<span>";
                            }else if ($row->module_type == 3) {
                                $text = "<span style='color:black;padding:5px 10px;cursor:pointer' data-id='" . encryptId($row->id) . "' data-type = '0' >Legal Compliance<span>";
                            }else if ($row->module_type == 4) {
                                $text = "<span style='color:black;padding:5px 10px;cursor:pointer' data-id='" . encryptId($row->id) . "' data-type = '0' >Document Management<span>";
                            }else if ($row->module_type == 5) {
                                $text = "<span style='color:black;padding:5px 10px;cursor:pointer' data-id='" . encryptId($row->id) . "' data-type = '0' >Audit Management<span>";
                            }else if ($row->module_type == 6) {
                                $text = "<span style='color:black;padding:5px 10px;cursor:pointer' data-id='" . encryptId($row->id) . "' data-type = '0' >Audit Management ATAR<span>";
                            }else if ($row->module_type == 7) {
                                $text = "<span style='color:black;padding:5px 10px;cursor:pointer' data-id='" . encryptId($row->id) . "' data-type = '0' >Projects Management<span>";
                            }
                            else if ($row->module_type == 8) {
                                $text = "<span style='color:black;padding:5px 10px;cursor:pointer' data-id='" . encryptId($row->id) . "' data-type = '0' >Incident Management Task<span>";
                            }
                            else if ($row->module_type == 9) {
                                $text = "<span style='color:black;padding:5px 10px;cursor:pointer' data-id='" . encryptId($row->id) . "' data-type = '0' >Safety Meeting<span>";
                            }
                            else if ($row->module_type == 10) {
                                $text = "<span style='color:black;padding:5px 10px;cursor:pointer' data-id='" . encryptId($row->id) . "' data-type = '0' >Inspection Management<span>";
                            }
                            else if ($row->module_type == 13) {
                                $text = "<span style='color:black;padding:5px 10px;cursor:pointer' data-id='" . encryptId($row->id) . "' data-type = '0' >Training Management<span>";
                            }
                            else if ($row->module_type == 14) {
                                $text = "<span style='color:black;padding:5px 10px;cursor:pointer' data-id='" . encryptId($row->id) . "' data-type = '0' >Emergency Management<span>";
                            }
                            else  {
                                    $text = "<span style='color:black;padding:5px 10px;cursor:pointer' data-id='" . encryptId($row->id) . "' data-type = '0' >Un None<span>";
                            }
                            return $text;
                        })
                    ->editColumn('getModule', function ($row) {
                        return $row->getModule;
                    })
                    ->editColumn('datetime', function ($row) {
                        return timeago($row->created_at);
                    })
                    ->rawColumns(['action','getModule'])
                    ->setTotalRecords($data['total_records'])
                    ->setFilteredRecords($data['total_records'])
                    ->skipPaging()
                    ->make(true);
                return $datatables;
            } catch (Exception $ex) {
                return response()->json([
                    'status' => 'error',
                    'msg' => 'Please try again later',
                    'error' => $ex->getMessage(),
                ], 500);
            }
        }

        return view('admin.notification.list');
    }

    public function notificationAllRead(Request $request)
    {

        $userId = Auth::id();

        $notificationViewed =   $this->notificationlog->where('user_id', $userId)->pluck('notification_id');

        $unreadmsg = $this->notification;
        if (count($notificationViewed) > 0) {
            $unreadmsg =  $unreadmsg->whereNotIn('id', $notificationViewed);
        }

        $unreadmsg = $unreadmsg->whereRaw("FIND_IN_SET(?, assigned_user) > 0", [$userId])->get();

        if (count($unreadmsg) > 0) {
            foreach ($unreadmsg as $unread) {

                $notify_array = array(
                    'notification_id' => $unread->id,
                    'user_id' => $userId,
                );

                $notification_read_user = [];
                if ($unread->viewed_user == '' || $unread->viewed_user == null) {
                    $notification_read_user = [];
                } else {
                    $notification_read_user = string_to_array($unread->viewed_user);
                }

                $notification_read_user[] = $userId;

                $unread->viewed_user = array_to_string($notification_read_user);
                $unread->update();


                NotificationLog::create($notify_array);
            }
        }

        return redirect()->back();
    }

    public function notificationView(Request $request)
    {

        $id = decryptId($request->id);

        $userId = Auth::id();

        $notify_array = array(
            'notification_id' => $id,
            'user_id' => $userId,
        );
        $notification = $this->notification->find($id);
        $viewedList = $notification->viewed_user;
        $viewedListArray = string_to_array($viewedList);

        if (!in_array($userId, $viewedListArray)) {

            $notify_array = array(
                'notification_id' => $notification->id,
                'user_id' => $userId,
            );

            $notification_read_user = [];
            if ($notification->viewed_user == '' || $notification->viewed_user == null) {
                $notification_read_user = [];
            } else {
                $notification_read_user = string_to_array($notification->viewed_user);
            }
            $notification_read_user[] = $userId;
            $notification->viewed_user = array_to_string($notification_read_user);
            $notification->update();
            NotificationLog::create($notify_array);
        }

        $redirectUrl = ($notification->web_link);

        return redirect($redirectUrl);
    }
}
