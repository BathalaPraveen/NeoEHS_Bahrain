<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>{{ __('training.employee_assessment') }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox.css" />
    <style>
        body { background: #f4f6f9; font-family: 'Segoe UI', sans-serif; }

        .assessment-wrapper {
            min-height: auto;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .assessment-card {
            width: 100%;
            max-width: 1100px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .1);
            overflow: hidden;
        }

        .assessment-header {
            background: #221F20;
            color: #fff;
            padding: 20px;
            text-align: center;
        }

        .assessment-header h3 { margin: 0; font-weight: 600; letter-spacing: 1px; }
        .assessment-body { padding: 25px; }

        .question-box {
            padding: 15px;
            border-radius: 8px;
            background: #f9fafb;
            margin-bottom: 20px;
        }

        .question-box strong { font-size: 18px; }

        .question-box .row {
            display: flex;
            flex-wrap: wrap;
            column-gap: 20px;
            row-gap: 12px;
        }

        .question-box .col-md-6 { flex: 0 0 calc(50% - 10px); }

        .option-box {
            border: none !important;
            background: transparent !important;
            padding: 6px 0;
            box-shadow: none;
            cursor: pointer;
        }

        .option-box:hover { background: transparent; border: none; }
        .option-box input { margin-right: 8px; }
        .option-box input[type="radio"] { margin-top: 0; }
        .option-box img { max-height: 40px; border-radius: 6px; margin-top: 5px; border: 1px solid #ddd; }
        .question-box img { border-radius: 6px; margin-top: 5px; border: 1px solid #ddd; }

        .submit-btn {
            display: block;
            margin: 0 auto;
            padding: 12px 40px;
            font-size: 16px;
            border-radius: 30px;
        }

        .submit-divider { margin-left: auto; margin-right: auto; }

        .score-box {
            background: #f1f8ff;
            padding: 25px;
            border-radius: 10px;
            text-align: center;
        }

        .score-box h4 { margin-bottom: 10px; }
    </style>
</head>

<body>
    <div class="assessment-wrapper">
        <div class="assessment-card">

            <div class="assessment-header">
                <h3>{{ __('training.employee_assessment') }}</h3>
            </div>

            <div class="assessment-body">

                {{-- Flash Messages --}}
                @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
                @elseif(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <form method="POST" action="{{ admin_url('trng/hse/savetraining') }}">
                    @csrf

                    <input type="hidden" name="main_mas[fk_training_id]" value="{{ $editData->fk_training_id }}">
                    <input type="hidden" name="main_mas[fk_employee_id]" value="{{ $editData->fk_employee_id }}">
                    <input type="hidden" name="main_mas[main_status]" value="{{ $editData->main_status }}">

                    {{-- QUESTIONS --}}
                    @if(in_array($editData->main_status, [2,4]) && $questions->count())
                    <div style="max-height:420px; overflow-y:auto;">
                        @foreach($questions as $index => $question)
                        <div class="question-box">

                            <input type="hidden" name="Canswer[{{ $question->id }}]" value="{{ $question->correct_ans }}">

                            <strong>{{ $index + 1 }}. {{ $question->question }}</strong>

                            @if($question->question_img)
                            <div class="mt-2">
                                <a data-fancybox="question" href="{{ asset('storage/questions/'.$question->question_img) }}">
                                    <img src="{{ asset('storage/questions/'.$question->question_img) }}" width="120">
                                </a>
                            </div>
                            @endif

                            <div class="row mt-3">
                                @foreach(['a'=>1,'b'=>2,'c'=>3,'d'=>4] as $opt => $val)
                                @php
                                $optText = 'option_'.$opt;
                                $optImg = 'option_'.$opt.'_img';
                                @endphp
                                <div class="col-md-6 mb-2">
                                    <label class="option-box w-100">
                                        <input type="radio" name="answer[{{ $question->id }}]" value="{{ $val }}">
                                        <strong>{{ strtoupper($opt) }}.</strong>
                                        {{ $question->$optText }}
                                        @if($question->$optImg)
                                        <div class="mt-1">
                                            <a data-fancybox="opt{{ $question->id }}" href="{{ asset('storage/questions/'.$question->$optImg) }}">
                                                <img src="{{ asset('storage/questions/'.$question->$optImg) }}" width="100">
                                            </a>
                                        </div>
                                        @endif
                                    </label>
                                </div>
                                @endforeach
                            </div>

                        </div>
                        @endforeach
                    </div>
                    <hr class="submit-divider">
                    <div class="text-center mt-4">
                        <button type="submit" class="btn btn-success submit-btn">
                            {{ __('training.submit_assessment') }}
                        </button>
                    </div>
                    @endif

                    @if(in_array($editData->main_status, [3,5]))
                    <div class="score-box">
                        <h4>{{ __('training.assessment_completed') }}</h4>
                        <p>{{ __('training.your_score') }}: <strong>{{ $score }}</strong></p>

                        @if($percentage >= 70)
                        <a href="{{ admin_url('trng/certificate/download/' . encryptId($editData->fk_employee_id) . '/' . encryptId($editData->fk_training_id)) }}"
                            class="btn btn-danger mt-2">
                            {{ __('training.download_certificate') }}
                        </a>
                        @else
                        <a href="{{ admin_url('trng/assessment/retest/' . encryptId($editData->fk_employee_id) . '/' . encryptId($editData->fk_training_id)) }}"
                            class="btn btn-warning mt-2">
                            {{ __('training.retake_assessment') }}
                        </a>
                        <p class="mt-2 text-danger">{{ __('training.score_below_70') }}</p>
                        @endif
                    </div>
                    @endif

                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox.umd.js"></script>
</body>

</html>