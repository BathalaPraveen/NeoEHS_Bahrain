<?php

namespace App\Models\Training_Management\Master;

use Illuminate\Database\Eloquent\Model;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;





class InductionEmployee extends Model
{
    use  HasFactory;
    protected $table = TRNG_IND_EMP_MAS;
    protected $primaryKey = 'id';
    protected $fillable = [
        'passport_number',
        'passport_expiry_date',
        'employee_name',
        'unit',
        'designation',
        'upload_file',
        'employee_status',
        'trash',
        'created_by',
        'updated_by',
    ];

    protected $attributes = [
        'employee_status' => '1',
        'trash' => 'NO',
    ];
    public function list()
    {
        $request = request();
        $query = $this->select('*');
        $org_total =  $query;
        $org_total_counts = $org_total->count();
        $data_count = $query;
        $total_records = $data_count->count();
        $query->orderBy('id', 'DESC');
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
        $filePath = null;
        if ($request->hasFile('useeafterfix')) {
            $file = $request->file('useeafterfix');
            $destinationPath = storage_path('app/public/induction');

            if (!File::exists($destinationPath)) {
                File::makeDirectory($destinationPath, 0777, true);
            }

            $fileName = Str::uuid() . '.' . $file->getClientOriginalExtension();

            $file->move($destinationPath, $fileName);

            $filePath = 'induction/' . $fileName;
        }
        $insert_array = array(
            'employee_name' => $request->employee_name,
            'unit' => decryptId($request->unit_id),
            'passport_number' => decryptId($request->passport_number),
            'passport_expiry_date' => decryptId($request->passport_expiry_date),
            'designation' => decryptId($request->desid_id),
            'upload_file'     => $filePath,
            'updated_by' => Auth::id()
        );
        return $this->create($insert_array);
    }


    public function updates($id)
    {
        $request = request();

        $employee = $this->findOrFail($id);

        $filePath = $request->other_img;

        if ($request->hasFile('useeafterfix')) {
            $file = $request->file('useeafterfix');
            $destinationPath = storage_path('app/public/induction');

            if (!File::exists($destinationPath)) {
                File::makeDirectory($destinationPath, 0777, true);
            }

            $fileName = Str::uuid() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationPath, $fileName);

            $filePath = 'induction/' . $fileName;

            // Delete old file if exists
            if ($request->other_img && File::exists(storage_path('app/public/' . $request->other_img))) {
                File::delete(storage_path('app/public/' . $request->other_img));
            }
        }

        $update_array = [
            'employee_name' => $request->employee_name,
            'unit'          => decryptId($request->unit_id),
            'passport_number' => decryptId($request->passport_number),
            'passport_expiry_date' => decryptId($request->passport_expiry_date),
            'designation'   => decryptId($request->desid_id),
            'upload_file'   => $filePath,
            'updated_by'    => Auth::id(),
        ];

        return $this->where('id', $id)->update($update_array);
    }

    public function deleterecord($id)
    {
        $update_data = array(
            'employee_status' => '0',
            'trash' => 'YES',
        );

        return $this->where('id', $id)->update($update_data);
    }

    public function uniqueCheck($employee_name, $desid_id, $unit_id)
    {
        return $this->where('employee_name', $employee_name)
            ->where('designation', $desid_id)
            ->where('unit', $unit_id)
            ->get();
    }

    public function ExistuniqueCheck($employee_name, $desid_id, $unit_id, $id)
    {

        $data = $this->where('employee_name', $employee_name)
            ->where('designation', $desid_id)
            ->where('unit', $unit_id)
            ->where('id', '!=', $id)
            ->get();

        return $data;
    }

    public function exportdata()
    {
        try {
            $request = request();
            $search = '';
            $query = $this->select('*');
            if (!empty($request->search)) {
                $search = $request->search;
                $query->where(function ($query) use ($search) {
                    $query
                        ->orWhere('employee_name', 'LIKE', '%' . $search . '%')
                        ->orWhere('created_at', 'LIKE', '%' . $search . '%');
                });
            }
            $query->orderBy('id', 'DESC');
            return $query->get();
        } catch (\Exception $e) {
            Log::error('Error in exportdata method: ' . $e->getMessage());
            return collect([]);
        }
    }


    public function AssessmentPdf($employee_id, $training_id)
    {

        $testData = DB::table(TRNG_IND_EMP_MAS)
            ->leftJoin(
                TRNG_TEST_EMP,
                TRNG_TEST_EMP . '.fk_employee_id',
                '=',
                TRNG_IND_EMP_MAS . '.id'
            )
            ->leftJoin(
                TRNG_ASS_MAS,
                TRNG_ASS_MAS . '.id',
                '=',
                TRNG_TEST_EMP . '.fk_ques_id'
            )
            ->where(TRNG_IND_EMP_MAS . '.id', $employee_id)
            ->where(TRNG_TEST_EMP . '.fk_training_id', $training_id)
            ->where(TRNG_IND_EMP_MAS . '.employee_status', '!=', '0')
            ->where(TRNG_TEST_EMP . '.answer_status', '!=', '0')
            ->select([
                TRNG_IND_EMP_MAS . '.employee_name',
                TRNG_TEST_EMP . '.correct_ans',
                TRNG_TEST_EMP . '.given_ans',
                TRNG_ASS_MAS . '.*'
            ])
            ->get();

        $getdata = DB::table(TRNG_IND_EMP_DETAILS)
            ->leftJoin(
                TRNG_EMP_FLOW_SEE,
                TRNG_EMP_FLOW_SEE . '.tr_auto_id',
                '=',
                TRNG_IND_EMP_DETAILS . '.fk_training_id'
            )
            ->where(TRNG_IND_EMP_DETAILS . '.fk_training_id', $training_id)
            ->where(TRNG_IND_EMP_DETAILS . '.fk_employee_id', $employee_id)
            ->where(TRNG_IND_EMP_DETAILS . '.status', '!=', '0')
            ->select([
                TRNG_IND_EMP_DETAILS . '.*',
                TRNG_EMP_FLOW_SEE . '.tr_uni_id'
            ])
            ->first();


        $total_questions = $getdata->questions ?? 0;
        $total_correct   = $getdata->score ?? 0;

        $percentage = ($total_questions > 0)
            ? round(($total_correct / $total_questions) * 100, 2)
            : 0;

        return [
            'testData'        => $testData,
            'getdata'      => $getdata,
            'total_questions' => $total_questions,
            'total_correct'   => $total_correct,
            'percentage'      => $percentage,
            'score'           => $percentage . '% (' . $total_correct . ' Out of ' . $total_questions . ')',
        ];
    }


    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(TRNG_IND_EMP_MAS));
    }
}
