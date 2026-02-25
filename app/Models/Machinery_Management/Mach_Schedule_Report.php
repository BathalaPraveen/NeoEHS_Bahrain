<?php

namespace App\Models\Machinery_Management;

use App\Scopes\TrashScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
class Mach_Schedule_Report extends Model
{
    protected $table = MACH_SCHE_REP;
    protected $primaryKey = 'id';
    protected $fillable = [
        'fk_main_id',
        'spare_part',
        'description',
        'reported_by',
        'scheduled_by',
        'status',
        'trash',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',
    ];


    protected $attributes = [
        'status' => 1,
        'trash' => 'NO',
    ];


 public function store()
    {
        $request = request();
        $spareParts = array_map('decryptId', $request->spare_part ?? []);
        $insert_array = array(
            'fk_main_id' => $request->sche_main_id,
            'reported_by' => $request->reported_by,
            'spare_part' => implode(',', $spareParts),
            'description' => $request->schedule_desc,
            'scheduled_by' => $request->scheduled_by,
            'created_by' => Auth::id()
        );
        return $this->create($insert_array);
    }

 public function getschedulereportdata($id)
    {
        $supdata = $this->where(column: [
            ['fk_main_id', '=', $id],
        ])->first();
        return $supdata ;
    }

     public function reportupdate()
    {
        $request = request();
        $id = $request->sche_main_id;
        $spareParts = array_map('decryptId', $request->spare_part ?? []);
        $data = [
            'reported_by' => $request->reported_by,
            'spare_part' => implode(',', $spareParts),
            'description' => $request->schedule_desc,
            'scheduled_by' => $request->scheduled_by,
            'updated_by' => Auth::id()
        ];
        $this->where('fk_main_id', $id)->update($data);
        return response()->json(['status' => 'success']);
    }
    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(MACH_SCHE_REP));
    }
}
