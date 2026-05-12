<?php

namespace App\Models\Audit\Audit_report;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Auth;

class Audit_Other_Details extends Model
{
    use  HasFactory;
    protected $table = AUD_OTH_DET;
    protected $primaryKey = 'nc_oth_details_id';
    protected $fillable = [
        'audit_plan_id',
        'audit_plan_loc_id',
        'nc_details_type',
        'nc_details_desc',
        'action_by',
        'nc_details_created_by',
        'nc_details_created_by_role',
        'nc_details_status',
        'created_at',
        'updated_at',
        'created_by',
        'updated_by',
        'status',
        'trash',
    ];
    protected $attributes = [
        'status' => '1',
        'trash' => 'NO',
    ];


    public function store($request)
    {
        $recom = $request->input("imp", []);
        $follow = $request->input("follow", []);

        $audit_plan_id = $request->input('auditfkid');
        $audit_plan_loc_id = $request->input('audit_plan_auto_id');

        $user_id = Auth::id();
        $user_role = Auth::user()->role_id;

        $report = [
            'recom' => $recom,
            'follow' => $follow
        ];

        foreach ($report as $type => $items) {
            foreach ($items as $item) {
                $description = $item['desc'] ?? '';

                // Handle encrypted action_by values
                $imp_action_by = isset($item['imp_action_by']) && !empty($item['imp_action_by'])
                    ? decryptId($item['imp_action_by'])
                    : null;

                $follow_action_by = isset($item['follow_action_by']) && !empty($item['follow_action_by'])
                    ? decryptId($item['follow_action_by'])
                    : null;

                // Only proceed if description is present
                if (!empty($description)) {
                    $data = [
                        'audit_plan_id' => $audit_plan_id,
                        'audit_plan_loc_id' => $audit_plan_loc_id,
                        'nc_details_type' => ($type === 'recom') ? 1 : 2,
                        'nc_details_desc' => $description,
                        'action_by' => ($type === 'recom') ? $imp_action_by : $follow_action_by,
                        'nc_details_created_by' => $user_id,
                        'nc_details_created_by_role' => $user_role,
                        'created_by' => $user_id,
                    ];

                    // Optional: Skip if action_by is still invalid (not required if column is nullable)
                    // if (is_null($data['action_by'])) continue;

                    $this->create($data);
                }
            }
        }
    }

    public function details_update($request)
    {
        $recom = $request->input("imp", []);
        $follow = $request->input("follow", []);

        $audit_plan_id = $request->input('auditfkid');
        $audit_plan_loc_id = $request->input('audit_plan_auto_id');

        $user_id = Auth::id();
        $user_role = Auth::user()->role_id;

        $report = [
            'recom' => $recom,
            'follow_action' => $follow
        ];
        // dd($recom );

        foreach ($report as $type => $items) {
            foreach ($items as $item) {

                $id = null;

                if ($type === 'recom' && !empty($item['nc_oth_details_id'])) {
                    $id = decryptId($item['nc_oth_details_id']);
                }

                if ($type === 'follow_action' && !empty($item['nc_folow_details_id'])) {
                    $id = decryptId($item['nc_folow_details_id']);
                }

                $description = $item['desc'] ?? '';
                $imp_action_by = isset($item['imp_action_by']) && !empty($item['imp_action_by'])
                    ? decryptId($item['imp_action_by'])
                    : null;

                $follow_action_by = isset($item['follow_action_by']) && !empty($item['follow_action_by'])
                    ? decryptId($item['follow_action_by'])
                    : null;
                $action_by = ($type === 'recom') ? $imp_action_by : $follow_action_by;

                if ($description !== '') {
                    $data = [
                        'audit_plan_id' => $audit_plan_id,
                        'audit_plan_loc_id' => $audit_plan_loc_id,
                        'nc_details_type' => ($type === 'recom') ? 1 : 2,
                        'nc_details_desc' => $description,
                        'action_by' => $action_by ? (int)$action_by : null,
                        'nc_details_created_by' => $user_id,
                        'nc_details_created_by_role' => $user_role,
                        'updated_by' => $user_id,
                    ];

                    if ($id) {
                        // Filter null values for update only
                        $filtered = array_filter($data, fn ($v) => !is_null($v));
                        $this->where('nc_oth_details_id', $id)->update($filtered);
                    } else {
                        $this->create($data);
                    }
                }
            }
        }
    }

    public function recom_rep_getdata($audit_plan_auto_id)
    {
        return $this->where([
                ['status', '=', '1'],
                ['audit_plan_loc_id', '=', $audit_plan_auto_id],
                ['nc_details_type', '=', '1'],
            ])
            ->orderBy('nc_oth_details_id', 'asc')
            ->get();
    }
    public function folow_rep_getdata($audit_plan_auto_id)
    {
        return $this->where([
                ['status', '=', '1'],
                ['audit_plan_loc_id', '=', $audit_plan_auto_id],
                ['nc_details_type', '=', '2'],
            ])
            ->orderBy('nc_oth_details_id', 'asc')
            ->get();
    }

    public function deleteonerecord($id)
    {
        $update_data = array(
            'trash' => 'YES',
            'status' => '0',
        );
       return $this->where('nc_oth_details_id', $id)->update($update_data);

    }


}
