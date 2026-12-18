<?php

namespace App\Models\Training_Management\Master;

use Illuminate\Database\Eloquent\Model;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Log;


class Assessment extends Model
{
    use  HasFactory;
    protected $table = TRNG_ASS_MAS;
    protected $primaryKey = 'id';
    protected $fillable = [
        'type',
        'question',
        'question_img',
        'question_path',

        'option_a',
        'option_a_img',
        'option_a_path',

        'option_b',
        'option_b_img',
        'option_b_path',

        'option_c',
        'option_c_img',
        'option_c_path',

        'option_d',
        'option_d_img',
        'option_d_path',

        'correct_ans',
        'question_status',

        'created_by',
        'updated_by',
        'created_at',
        'updated_at'

    ];

    protected $attributes = [
        'question_status' => '1',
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

        return $this->create([

            'type'            => $request->type,
            'question'        => $request->question,
            'correct_ans'     => $request->correct_answer,
            'question_status' => 1,
            'created_by'      => Auth::id(),

            'question_path'   => $request->question_image,
            'question_img'    => $request->question_image
                ? basename($request->question_image)
                : null,

            'option_a'        => $request->options[1] ?? null,
            'option_a_path'   => $request->option_image[1] ?? null,
            'option_a_img'    => !empty($request->option_image[1])
                ? basename($request->option_image[1])
                : null,

            'option_b'        => $request->options[2] ?? null,
            'option_b_path'   => $request->option_image[2] ?? null,
            'option_b_img'    => !empty($request->option_image[2])
                ? basename($request->option_image[2])
                : null,

            'option_c'        => $request->options[3] ?? null,
            'option_c_path'   => $request->option_image[3] ?? null,
            'option_c_img'    => !empty($request->option_image[3])
                ? basename($request->option_image[3])
                : null,

            'option_d'        => $request->options[4] ?? null,
            'option_d_path'   => $request->option_image[4] ?? null,
            'option_d_img'    => !empty($request->option_image[4])
                ? basename($request->option_image[4])
                : null,
        ]);
    }

    public function updates($id)
    {
        $request = request();
        $old = $this->findOrFail($id);

        return $this->where('id', $id)->update([

            'type'        => $request->type,
            'question'    => $request->question,
            'correct_ans' => $request->correct_answer,
            'updated_by'  => Auth::id(),

            // QUESTION IMAGE
            'question_path' =>
            !empty($request->question_image)
                ? $request->question_image
                : ($old->question_path ?? null),

            'question_img' =>
            !empty($request->question_image)
                ? basename($request->question_image)
                : ($old->question_img ?? null),

            // OPTION A
            'option_a' => $request->options[1] ?? $old->option_a,
            'option_a_path' =>
            !empty($request->option_image[1])
                ? $request->option_image[1]
                : ($old->option_a_path ?? null),
            'option_a_img' =>
            !empty($request->option_image[1])
                ? basename($request->option_image[1])
                : ($old->option_a_img ?? null),

            // OPTION B
            'option_b' => $request->options[2] ?? $old->option_b,
            'option_b_path' =>
            !empty($request->option_image[2])
                ? $request->option_image[2]
                : ($old->option_b_path ?? null),
            'option_b_img' =>
            !empty($request->option_image[2])
                ? basename($request->option_image[2])
                : ($old->option_b_img ?? null),

            // OPTION C
            'option_c' => $request->options[3] ?? $old->option_c,
            'option_c_path' =>
            !empty($request->option_image[3])
                ? $request->option_image[3]
                : ($old->option_c_path ?? null),
            'option_c_img' =>
            !empty($request->option_image[3])
                ? basename($request->option_image[3])
                : ($old->option_c_img ?? null),

            // OPTION D
            'option_d' => $request->options[4] ?? $old->option_d,
            'option_d_path' =>
            !empty($request->option_image[4])
                ? $request->option_image[4]
                : ($old->option_d_path ?? null),
            'option_d_img' =>
            !empty($request->option_image[4])
                ? basename($request->option_image[4])
                : ($old->option_d_img ?? null),
        ]);
    }


    public function deleterecord($id)
    {
        $update_data = array(
            'question_status' => '0',
            'trash' => 'YES',
        );
        return $this->where('id', $id)->update($update_data);
    }
    public function exportdata()
    {
        try {
            $request = request();
            $search = '';
            $query = $this->select('*');
            if (!empty($request->search)) {

                $search = $request->search;
                $dbDate = DBdateformat($search);
                $query->where(function ($query) use ($search, $dbDate) {

                    $query->orWhere('type', 'LIKE', '%' . $search . '%')
                        ->orWhere('question', 'LIKE', '%' . $search . '%');

                    if (!empty($dbDate)) {
                        $query->orWhereDate('created_at', $dbDate);
                    }
                });
            }

            $query->orderBy('id', 'DESC');
            return $query->get();
        } catch (\Exception $e) {
            Log::error('Error in exportdata method: ' . $e->getMessage());
            return collect([]);
        }
    }
    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(TRNG_ASS_MAS));
    }
}
