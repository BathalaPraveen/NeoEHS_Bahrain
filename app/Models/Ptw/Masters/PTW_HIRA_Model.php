<?php

namespace App\Models\Ptw\Masters;



use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use App\Scopes\TrashScope;

class PTW_HIRA_Model extends Model
{
    use HasFactory;

    protected $table = PTW_HIRA;

    protected $fillable = [
        'id',
        'permit',
        'hira',
        'ptw_reporter_id',
        'ptw_reporter_type_id',
        'ptw_reporter_desg_id',
        'ptw_reporter_proj_id',
        'ptw_report_datetime',
        'desc',
        'hira_image',
        'approver_id',
        'approver_role_id',
        'approver_des_id',
        'approve_desc',
        'approve_date',
        'approve_status',
        'trash',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at'
    ];

    protected $attributes = [
        'trash' => 'NO'
    ];


    public function list()
    {
        $request = request();
        $user = Auth::user();
        // dd($user);

        $user_type = $user->role;
        $userid = $user->id;
        $Permission = PTWMASTPERMIS;

    

        $query = $this->select('*');

        if (
            in_array($user_type, $Permission['view_supadmin']) ||
            in_array($user_type, $Permission['view_ad'])
        ) {
            $query->where(function ($q) use ($userid) {
                $q->where('hira_status', '=', 1)
                    ->orWhere('ptw_reporter_id', $userid);
            });
        } elseif (in_array($user_type, $Permission['approve'])) {
            $query->where('approve_status', 0);
        } else {
            $query->where('ptw_reporter_id', $userid);
        }


        if (!empty($request->search['value'])) {
            $search = $request->search['value'];

            $query->where(function ($q) use ($search) {
                $q->where('permit', 'LIKE', "%$search%")
                    ->orWhere('hira', 'LIKE', "%$search%")
                    ->orWhere('approve_status', 'LIKE', "%$search%")
                    ->orWhere('created_at', 'LIKE', "%$search%");
                    if (strtolower($search) == 'hira approved') {
                        $q->orWhere('approve_status', 1);
                    } elseif (strtolower($search) == 'hira rejected') {
                        $q->orWhere('approve_status', 2);
                    } elseif(strtolower($search) == 'approval pending') {
                        $q->orWhere('approve_status',0);
                    }

            });
            foreach (ALL_PERMIT_DROP as $key => $value) {
                if (stripos($value, $search) !== false) {
                    $query->orWhere('permit', $key);
                }
            }
        }

        $total_records = $query->count();

        $query->orderBy('id', 'DESC');

        if ($request->length != -1) {
            $query->offset($request->start)
                ->limit($request->length);
        }

        return [
            'data' => $query->get(),
            'total_records' => $total_records,
            'filter_records' => $total_records,
        ];
    }


    public function store()
    {
        $user = Auth::user();

        $userid = $user->id;
        $project_id = getEmployeeprojectid($userid);
        $user_type = $user->role;
        $designation_id = $user->designation_id;

        $request = request();

        $data = [
            'permit' => $request->permit,
            'hira' => $request->hira,
            'desc' => $request->desc,
            'approve_status' => 0,
            'ptw_reporter_id' => $userid,
            'ptw_reporter_type_id' => $user_type,
            'ptw_reporter_desg_id' => $designation_id,
            'ptw_reporter_proj_id' => $project_id,
            'ptw_report_datetime' => now(),
            'created_by' => $userid,
            'updated_by' => $userid,
            'trash' => 'NO',
        ];

        return $this->create($data);
    }


    public function updates($id, $data)
    {
        $data['updated_at'] = now();
        return $this->where('id', $id)->update($data);
    }

    public function hiraFinalApprove($id)
    {
        $request = request();

        // APPROVE
        if ($request->approve === 'Approve') {

            $useeApprove = [
                'approve_status' => 1,
                'approver_id' => $request->approver_login_id,
                'approver_role_id' => $request->approver_role_id,
                'approve_desc' => $request->approver_des_id,
                'approve_date' => date(
                    'Y-m-d H:i:s',
                    strtotime($request->aisi_report_dt)
                ),
                'updated_by' => Auth::id(),
                'updated_at' => now(),
            ];
        }

        // REJECT
        elseif ($request->reject === 'Reject') {

            $useeApprove = [
                'approve_status' => 2,
                'approver_id' => $request->approver_login_id,
                'approver_role_id' => $request->approver_role_id,
                'approve_desc' => $request->approver_des_id,
                'approve_date' => date(
                    'Y-m-d H:i:s',
                    strtotime($request->aisi_report_dt)
                ),
                'updated_by' => Auth::id(),
                'updated_at' => now(),
            ];
        } else {
            return false;
        }

        return $this->where('id', $id)->update($useeApprove);
    }


    public function exportdata()
    {
        try {
            $request = request();
            $user = Auth::user();
            // dd($user);

            $user_type = $user->role;
            $userid = $user->id;
            $Permission = PTWMASTPERMIS;

            $query = $this->select('*');
            if (
                in_array($user_type, $Permission['view_supadmin']) ||
                in_array($user_type, $Permission['view_ad'])
            ) {
                $query->where(function ($q) use ($userid) {
                    $q->where('hira_status', '=', 1)
                        ->orWhere('ptw_reporter_id', $userid);
                });
            } elseif (in_array($user_type, $Permission['approve'])) {
                $query->where('approve_status', 0);
            } else {
                $query->where('ptw_reporter_id', $userid);
            }

        
            if (!empty($request->search)) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('permit', 'LIKE', "%$search%")
                        ->orWhere('hira', 'LIKE', "%$search%")
                        ->orWhereRaw("DATE_FORMAT(created_at, '%d-%m-%Y') LIKE ?", ["%{$search}%"]);
                    foreach (ALL_PERMIT_DROP as $key => $value) {
                        if (stripos($value, $search) !== false) {
                                $q->orWhere('permit', $key);
                            }
                    }
                    if (strtolower($search) == 'hira approved') {
                        $q->orWhere('approve_status', 1);
                    } elseif (strtolower($search) == 'hira rejected') {
                        $q->orWhere('approve_status', 2);
                    } elseif(strtolower($search) == 'approval pending') {
                        $q->orWhere('approve_status',0);
                    }

                });
            }

            return $query->orderBy('id', 'DESC')->get();
        } catch (\Exception $e) {
            \Log::error($e->getMessage());
            return collect([]);
        }
    }


    public function deleterecord($id)
    {
        return $this->where('id', $id)->update([
            'hira_status' => 0,
            'trash' => 'YES',
            'updated_at' => now()
        ]);
    }

    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(PTW_HIRA));
    }
}
