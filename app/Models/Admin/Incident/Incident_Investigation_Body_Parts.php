<?php
namespace App\Models\Admin\Incident;

use Illuminate\Database\Eloquent\Model;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class Incident_Investigation_Body_Parts extends Model
{
    use  HasFactory;
    protected $table = INS_INV_BDY_PRTS;
    protected $primaryKey = 'id';
    protected $fillable = [
        'inc_emp_id',
        'inc_type',
        'inc_cntr',
        'inc_id',
        'contractor_name',
        'injury_id',
        'imgMapdata',
        'body_parts',
        'body_parts_label',
        'body_part_image',
        'status',
        'trash',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',
    ];

public function getEmpdetails()
{
    $request = request();
    $partyname = $request->input('partyname');
    $acc_prim_id = $request->input('acc_prim_id');
    $is_contractor = $request->input('is_contractor', 0); // Default to 0 (employee) if not provided

    $query = $this->select(INS_INV_BDY_PRTS.'.*');

    if ($is_contractor) {
        // Handle contractor case
        $query->where([
            ['contractor_name', '=', $partyname],
            ['inc_id', '=', $acc_prim_id],
        ]);
    } else {
        // Handle employee case
        $query->where([
            ['inc_emp_id', '=', $partyname],
            ['inc_id', '=', $acc_prim_id],
        ]);
    }

    $get_data = $query->get();
    $response['empdata'] = $get_data;
    return response()->json($response);
}
   public function addInjury()
{
    $request = request();
    $specloctnDatas = $request->all();
    // Validate required fields
    if (empty($specloctnDatas['injuredPerson'])) {
        return response()->json(['status' => false, 'message' => 'Injured person is required']);
    }
    $acc_id = $request->input('acc_prim_id', 1);
    $isContractor = $request->input('emptype') == 1;
    // Process image upload
    $folderPath = 'uploads/incident/investigation/incident_body_parts/';
    $base64String = $request->input('bodypartimage');
    $image = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $base64String));
    $fileName = time() . uniqid() . '.png';
    $filePath = $folderPath . $fileName;
    Storage::disk('public')->put($filePath, $image);
    // Common data for both employee and contractor
    $commonData = [
        'imgMapdata' => $request->input('imgMapdata'),
        'body_parts' => $request->input('humanbodyinjury'),
        'body_parts_label' => $request->input('humanbodyinjurylabel'),
        'injury_id' => $request->filled('injury_id') ? (int)$request->input('injury_id') : null,
        'inc_id' => is_numeric($acc_id) ? (int)$acc_id : null,
        'body_part_image' => $filePath,
        'status' => $request->input('body_prim_id') != 0 ? 'Y' : 'T'
    ];
    if ($isContractor) {
        $locdatas = array_merge($commonData, [
            'contractor_name' => $request->input('injuredPerson'),
            'inc_type' => '1',
            'updated_by' => Auth::id()
        ]);
        if ($request->input('body_prim_id') != 0) {
            $updtBody = $this->where('contractor_name', $request->input('injuredPerson'))
                            ->where('inc_type', '1')
                            ->update($locdatas);
        } else {
            $locdatas['created_by'] = Auth::id();
            $updtBody = $this->create($locdatas);
        }
    } else {
        $locdatas = array_merge($commonData, [
            'inc_emp_id' => $request->input('injuredPerson'),
            'updated_by' => Auth::id()
        ]);

        if ($request->input('body_prim_id') != 0) {
            // Update existing employee injury
            $updtBody = $this->where('inc_emp_id', $request->input('injuredPerson'))
                            ->update($locdatas);
        } else {
            // Create new employee injury
            $locdatas['created_by'] = Auth::id();
            $updtBody = $this->create($locdatas);
        }
    }
    return response()->json([
        'status' => !empty($updtBody),
        'message' => !empty($updtBody) ? 'Injury data saved successfully' : 'Failed to save injury data',
        'is_contractor' => $isContractor
    ]);
}
}
