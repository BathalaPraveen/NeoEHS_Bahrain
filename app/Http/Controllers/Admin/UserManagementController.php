<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Admin\Employee;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Pagination\LengthAwarePaginator;

class UserManagementController extends Controller
{
    private $user;
    private $employee;

    public function __construct()
    {
        $this->user = new User();
        $this->employee = new Employee();
    }

    public function Index(Request $request)
    {
        if (Auth::check()) {
            if ($request->ajax()) {
                try {
                    $data =  $this->employee->list();
                    $datatables = Datatables::of($data)
                        ->addIndexColumn()
                        ->addColumn('profile_status', function ($row) {
                            $text = "<span style='color:red'>In-Active<span>";
                            if ($row->status == 1) {
                                $text = "<span style='color:green;cursor:pointer' class= 'StatusChange' data-id='" . encryptId($row->id) . "' data-type = '1' >Active<span>";
                            } else if ($row->status == 0) {
                                $text = "<span style='color:red;cursor:pointer' class= 'StatusChange' data-id='" . encryptId($row->id) . "' data-type = '0' >In-Active<span>";
                            }
                            return $text;
                        })
                        ->addColumn('action', function ($row) {
                            $btn = '';
                            $btn = '<a href="' . admin_url('user_management/' . encryptId($row->id)) . '"   class="" title="View"><i class="fa  fa-eye" style="color:#0277bd;"></i></a> ';
                            $btn .= '<a href="' . admin_url('user_management/edit/' . encryptId($row->id)) . '" class=" " title="Edit"><i class="fa fa-edit" style="color:#43a047;"></i></a> ';
                            $btn .= '<a href="javascript:void(0);"  data-id="' . encryptId($row->id) . '"  class="UserDelete" title="Delete"><i class="fa fa-trash-alt" style="color:#d81821;"></i></a> ';
                            return $btn;
                        })
                        ->rawColumns(['action', 'created_date', 'created_by', 'profile_status'])
                        ->make(true);
                    return $datatables;
                } catch (Exception $ex) {

                    return response()->json(['status' => 'error', 'msg' => 'Please try after some time'], 406);
                }
            }
        }
        $user = $this->employee->list();

        $role = Auth::user()->role;

        $datas = array(
            array('ID' => 1, 'User Name' => 'John Kato', 'Usertype' => 1, 'Email' => 'john.kato@uganda.com', 'Gender' => 'Male', 'DOB' => '1985-02-12', 'Reg Date' => '2023-08-12', 'Mobile Number' => '+256701123456', 'Profile Picture' => 'john_kato.png'),
            array('ID' => 2, 'User Name' => 'Mary Nabukeera', 'Usertype' => 1, 'Email' => 'mary.nabukeera@uganda.com', 'Gender' => 'Female', 'DOB' => '1990-06-25', 'Reg Date' => '2023-07-05', 'Mobile Number' => '+256702234567', 'Profile Picture' => 'mary_nabukeera.png'),
            array('ID' => 3, 'User Name' => 'Isaac Mwesigwa', 'Usertype' => 3, 'Email' => 'isaac.mwesigwa@uganda.com', 'Gender' => 'Male', 'DOB' => '1992-03-15', 'Reg Date' => '2023-06-10', 'Mobile Number' => '+256703345678', 'Profile Picture' => 'isaac_mwesigwa.png'),
            array('ID' => 4, 'User Name' => 'Grace Kyomugisha', 'Usertype' => 4, 'Email' => 'grace.kyomugisha@uganda.com', 'Gender' => 'Female', 'DOB' => '1988-09-22', 'Reg Date' => '2023-05-18', 'Mobile Number' => '+256704456789', 'Profile Picture' => 'grace_kyomugisha.png'),
            array('ID' => 5, 'User Name' => 'Peter Mutebi', 'Usertype' => 2, 'Email' => 'peter.mutebi@uganda.com', 'Gender' => 'Male', 'DOB' => '1983-12-01', 'Reg Date' => '2023-04-25', 'Mobile Number' => '+256705567890', 'Profile Picture' => 'peter_mutebi.png'),
            array('ID' => 6, 'User Name' => 'Sarah Namutebi', 'Usertype' => 2, 'Email' => 'sarah.namutebi@uganda.com', 'Gender' => 'Female', 'DOB' => '1995-01-20', 'Reg Date' => '2023-03-14', 'Mobile Number' => '+256706678901', 'Profile Picture' => 'sarah_namutebi.png'),
            array('ID' => 7, 'User Name' => 'Joseph Lwanga', 'Usertype' => 5, 'Email' => 'joseph.lwanga@uganda.com', 'Gender' => 'Male', 'DOB' => '1987-11-11', 'Reg Date' => '2023-02-10', 'Mobile Number' => '+256707789012', 'Profile Picture' => 'joseph_lwanga.png'),
            array('ID' => 8, 'User Name' => 'Agnes Nakato', 'Usertype' => 5, 'Email' => 'agnes.nakato@uganda.com', 'Gender' => 'Female', 'DOB' => '1993-04-18', 'Reg Date' => '2023-01-19', 'Mobile Number' => '+256708890123', 'Profile Picture' => 'agnes_nakato.png'),
            array('ID' => 9, 'User Name' => 'Paul Ssekito', 'Usertype' => 5, 'Email' => 'paul.ssekito@uganda.com', 'Gender' => 'Male', 'DOB' => '1984-07-30', 'Reg Date' => '2023-01-05', 'Mobile Number' => '+256709901234', 'Profile Picture' => 'paul_ssekito.png'),
            array('ID' => 10, 'User Name' => 'Lydia Nakitto', 'Usertype' => 5, 'Email' => 'lydia.nakitto@uganda.com', 'Gender' => 'Female', 'DOB' => '1996-05-12', 'Reg Date' => '2022-12-23', 'Mobile Number' => '+256710012345', 'Profile Picture' => 'lydia_nakitto.png'),
            array('ID' => 11, 'User Name' => 'David Okello', 'Usertype' => 5, 'Email' => 'david.okello@uganda.com', 'Gender' => 'Male', 'DOB' => '1989-10-08', 'Reg Date' => '2022-11-19', 'Mobile Number' => '+256711123456', 'Profile Picture' => 'david_okello.png'),
            array('ID' => 12, 'User Name' => 'Monica Tumwine', 'Usertype' => 6, 'Email' => 'monica.tumwine@uganda.com', 'Gender' => 'Female', 'DOB' => '1991-03-05', 'Reg Date' => '2022-10-15', 'Mobile Number' => '+256712234567', 'Profile Picture' => 'monica_tumwine.png'),
            array('ID' => 13, 'User Name' => 'Charles Mugisha', 'Usertype' => 6, 'Email' => 'charles.mugisha@uganda.com', 'Gender' => 'Male', 'DOB' => '1986-06-22', 'Reg Date' => '2022-09-10', 'Mobile Number' => '+256713345678', 'Profile Picture' => 'charles_mugisha.png'),
            array('ID' => 14, 'User Name' => 'Annet Nakimuli', 'Usertype' => 6, 'Email' => 'annet.nakimuli@uganda.com', 'Gender' => 'Female', 'DOB' => '1994-08-14', 'Reg Date' => '2022-08-05', 'Mobile Number' => '+256714456789', 'Profile Picture' => 'annet_nakimuli.png'),
            array('ID' => 15, 'User Name' => 'Henry Kiggundu', 'Usertype' => 6, 'Email' => 'henry.kiggundu@uganda.com', 'Gender' => 'Male', 'DOB' => '1982-02-17', 'Reg Date' => '2022-07-01', 'Mobile Number' => '+256715567890', 'Profile Picture' => 'henry_kiggundu.png')
        );

        for ($i = 16; $i <= 100; $i++) {
            $datas[] = array(
                'ID' => $i,
                'User Name' => 'User ' . $i,
                'Usertype' => rand(1, 6),
                'Email' => 'user' . $i . '@uganda.com',
                'Gender' => rand(0, 1) ? 'Male' : 'Female',
                'DOB' => date('Y-m-d', strtotime('-' . rand(20, 40) . ' years')),
                'Reg Date' => date('Y-m-d', strtotime('-' . rand(1, 12) . ' months')),
                'Mobile Number' => '+2567' . rand(100000000, 999999999),
                'Profile Picture' => 'user_' . $i . '.png'
            );
        }

        if (!empty($role) && !CheckUserRole(ROLE_SUPERADMIN)) {

            $roleArray = is_array($role) ? $role : explode(',', $role);

            $datas = array_values(array_filter($datas, function ($hospital) use ($roleArray) {
                return in_array($hospital['Usertype'], $roleArray);
            }));
        }

        $page = $request->input('page', 1);
            $perPage = 10;
            $offset = ($page - 1) * $perPage;
        
            $datas = new LengthAwarePaginator(
                array_slice($datas, $offset, $perPage), 
                count($datas),
                $perPage, 
                $page,
                ['path' => url()->current()] 
            );

        $data = array(
            'user_details' => $user,
            'role' => $role,
            'datas' => $datas,
        );
        return view('admin.users.list', $data);
    }


    public function Add()
    {
        $zones = DB::table('master_zone')->get();
        $states = DB::table('master_state')->get();

        $data = [
            "zones" => $zones,
            "states" => $states,
        ];

        return view('admin.users.add', $data);
    }

    public function View()
    {
        try {
            return view('admin.users.view');
        } catch (Exception $ex) {
            Session::flash('error', 'Something went wrong !');
            return redirect(admin_url('user-management/list'));
        }
    }
}
