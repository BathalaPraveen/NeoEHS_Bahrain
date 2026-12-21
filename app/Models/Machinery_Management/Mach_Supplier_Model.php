<?php

namespace App\Models\Machinery_Management;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Log;
use Exception;

class Mach_Supplier_Model extends Model
{
    use  HasFactory;
    protected $table = MACH_SUP_MAS;
    protected $primaryKey = 'id';
    protected $fillable = [
        'supplier_un_id',
        'company_name',
        'contact_person',
        'mobile_number',
        'phone_number',
        'email_id',
        'address_1',
        'address_2',
        'city',
        'state',
        'country',
        'zip_code',
        'supplier_status',
        'trash',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at'
    ];
    protected $attributes = [
        'supplier_status' => '1',
        'trash' => 'NO',
    ];
    public function list()
    {
        $request = request();

        $query = DB::table(MACH_SUP_MAS)
            ->where(MACH_SUP_MAS . '.supplier_status', '=', '1')
            ->select('*');
        $org_total = $query;
        $org_total_counts = $org_total->count();
        $data_count = $query;
        $total_records = $data_count->count();
        $query->orderBy(MACH_SUP_MAS . '.id', 'DESC');
        if ($request->filled('length') && $request->length != -1 && is_numeric($request->length)) {
            $query->offset((int)$request->start)->limit((int)$request->length);
        }
        $data = $query->get();
        $datas = array(
            'data' => $data,
            'total_records' => $org_total_counts,
            'filter_records' => $total_records,
        );
        return $datas;
    }
    public function store()
    {
        $request = request();
        $inspidUniq = getsequence('mach_supp');
        $insert_array = [
            'supplier_un_id'   => $inspidUniq,
            'company_name' => $request->company_name,
            'contact_person' =>$request->contact_person,
            'mobile_number' =>$request->mobile_number,
            'phone_number' =>  $request->phone_number,
            'email_id' => $request->email,
            'address_1' => $request->address1,
            'address_2' =>$request->address2,
            'city' => $request->city,
            'state' =>$request->state,
            'country' =>$request->country,
            'zip_code' =>$request->zip_code,
        ];
        $this->create($insert_array);
    }
  public function updates()
    {
        $request = request();
        $id = $request->id;
        $data = [
            'company_name' => $request->company_name,
            'contact_person' =>$request->contact_person,
            'mobile_number' =>$request->mobile_number,
            'phone_number' =>  $request->phone_number,
            'email_id' => $request->email,
            'address_1' => $request->address1,
            'address_2' => $request->address2,
            'city' => $request->city,
            'state' => $request->state,
            'country' =>$request->country,
            'zip_code' =>$request->zip_code,
        ];
        $this->where('id', $id)->update($data);
        return response()->json(['status' => 'success']);
    }
    public function deleterecord($id)
    {
        $update_data = array(
            'supplier_status' => '0',
            'trash' => 'YES',
        );
        return $this->where('id', $id)->update($update_data);
    }

  public function getsupplierdata($id)
    {
        $supdata = $this->where(column: [
            ['id', '=', $id],
        ])->first();
        return $supdata ;
    }

     public function getsupplier($id)
    {
        $supdata = $this->where(column: [
            ['id', '=', $id],
        ])->get();
        return $supdata ;
    }
  public function exportdata()
    {
        try {
            $request = request();
            $query = DB::table(MACH_SUP_MAS)
                ->where('supplier_status', '1')
                ->select('*');
            if (!empty($request->search)) {
                $search = '%' . $request->search . '%';
                $query->where(function ($query) use ($search) {
                    $query
                        ->orWhere(MACH_SUP_MAS . '.supplier_un_id', 'LIKE', $search)
                        ->orWhere(MACH_SUP_MAS . '.company_name', 'LIKE', $search)
                        ->orWhere(MACH_SUP_MAS . '.contact_person', 'LIKE', $search)
                        ->orWhere(MACH_SUP_MAS . '.email_id', 'LIKE', $search)
                        ->orWhere(DB::raw("DATE_FORMAT(created_at, '%Y-%m-%d')"), 'LIKE', $search);
                });
            }
            $query->orderBy('id', 'DESC');
            return $query->get();
        } catch (Exception $e) {
            Log::error('Error in exportdata method: ' . $e->getMessage());
            return collect([]);
        }
    }

 public function UniqueCheck($data)
    {
        return $this->where('company_name',  $data)->get();
    }

    public function ExistuniqueCheck($data, $id)
    {
        return $this->where('company_name',  $data)
            ->where('id', '!=', $id)
            ->get();
    }


    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(MACH_SUP_MAS));
    }
}
