<?php

namespace App\Models\Training_Management;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;




use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class HSETest extends Model
{
    use  HasFactory;
    protected $table = TRNG_TEST_EMP;
    protected $primaryKey = 'id';
    protected $fillable = [
        'fk_training_id',
        'fk_employee_id',
        'fk_ques_id',
        'correct_ans',
        'given_ans',
        'score',
        'answer_status',
        'trash',
        'created_by',
        'updated_by',
    ];


    protected $attributes = [
        'answer_status' => '1',
        'trash' => 'NO',
    ];

    public function deleterecord($id)
    {
        $update_data = array(
            'status' => '0',
            'trash' => 'YES',
        );
        return $this->where('fk_visitor_id', $id)->update($update_data);
    }




public function assessment_store()
{
    $request = request();
    $data = $request->input('main_mas');

    $fk_training_id = $data['fk_training_id'] ?? null;
    $fk_employee_id = $data['fk_employee_id'] ?? null;
    $main_status = $data['main_status'] ?? null;

    if (!$fk_training_id || !$fk_employee_id) {
        throw new \Exception('Invalid Training or Employee ID');
    }

    if (!in_array($main_status, [2, 4])) {
        return [
            'fk_training_id' => $fk_training_id,
            'fk_employee_id' => $fk_employee_id,
            'status'         => $main_status,
            'score'          => 0,
            'questions'      => 0,
            'percentage'     => 0
        ];
    }

    $correct_answers = $request->input('Canswer', []);
    $answers = $request->input('answer', []);

    $score = 0;
    $questions = count($correct_answers);

    foreach ($correct_answers as $ques_id => $crt_ans) {
        $given_ans = $answers[$ques_id] ?? null;

        $testData = [
            'fk_training_id' => $fk_training_id,
            'fk_employee_id' => $fk_employee_id,
            'fk_ques_id'     => $ques_id,
            'correct_ans'    => $crt_ans,
            'given_ans'      => $given_ans,
            'score'          => ($crt_ans == $given_ans) ? 1 : 0,
        ];

        $score += ($crt_ans == $given_ans) ? 1 : 0;

        \DB::table(TRNG_TEST_EMP)->updateOrInsert(
            [
                'fk_training_id' => $fk_training_id,
                'fk_employee_id' => $fk_employee_id,
                'fk_ques_id'     => $ques_id,
            ],
            $testData
        );
    }

    $percentage = ($questions > 0) ? ($score / $questions) * 100 : 0;
    $status = ($percentage >= 70) ? 3 : 5;

    \DB::table(TRNG_IND_EMP_DETAILS)->where([
        'fk_training_id' => $fk_training_id,
        'fk_employee_id' => $fk_employee_id
    ])->update([
        'main_status'                  => $status,
        'score'                        => $score,
        'questions'                    => $questions,
        'img_assessment_submit_method' => 1,
    ]);

    return [
        'fk_training_id' => $fk_training_id,
        'fk_employee_id' => $fk_employee_id,
        'status'         => $status,
        'score'          => $score,
        'questions'      => $questions,
        'percentage'     => $percentage
    ];
}




    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(TRNG_TEST_EMP));
    }
}
