@extends('admin.layouts.layout')
@section('title', 'Safety Briefing Material View')
@section('pageurl', admin_url('learning-management/safety-briefing-material/view'))

@section('content')
    @push('style')
        <style>
            .require::after {
                content: ' *';
                color: red;
            }
        </style>
    @endpush
    <div class="main-content app-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col">
                    <div class="card mainCard">
                        <div class="card-body">
                            <div class="card-header">
                                <div class="d-lg-flex align-items-center gap-3">
                                    <div class="position-relative">
                                        <h5 class="card-title">Safety
                                            Briefing Material View</h5>
                                    </div>
                                    <div class="ms-auto">
                                    
                                       <x-button-back href="{{ admin_url('learning-management/safety-briefing-material/list') }}"></x-button-back>

                                    </div>
                                </div>
                            </div>
                            <hr />
                            <form id="safety_brief_material_edit" novalidate method="POST" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="id" value="{{ encryptId($safetyBriefing->id) }}">
                                <div class="p-4 border rounded">
                                    <div class="row g-3">
                                        <div class="col-md-4 form-input">
                                            <label for="safety_brief_id" class="form-label ">Safety
                                                Briefing Material ID</label>
                                            <p>{{ $safetyBriefing->safety_brefing_material_auto_id }}</p>
                                        </div>

                                        <div class="col-md-4 mb-3 form-input">
                                            <label for="safety_brief_business_unit_name" class="form-label ">Business
                                                Unit</label>
                                            <p>{{ getBusinessUnit($safetyBriefing->bu_id) }}</p>
                                        </div>

                                        <div class="col-md-4 mb-3 form-input">
                                            <label for="safety_brief_type_name" class="form-label ">Safety Briefing Material
                                                Type</label>
                                            <p>{{ getLearningManagementType($safetyBriefing->safety_brief_type_id) }}</p>
                                        </div>

                                        @if ($safetyBriefing->bu_id != 1)
                                            <div class="col-md-4 mb-3 form-input">
                                                <label for="safety_brief_location_name" class="form-label">Location</label>
                                                <p>{{ getLocationName($safetyBriefing->location_id) }}</p>
                                            </div>
                                        @endif

                                        <div class="col-md-4 form-input">
                                            <label for="safety_briefing_name" class="form-label ">Safety Briefing
                                                Material Name</label>
                                            <p>{{ $safetyBriefing->safety_brefing_material }}</p>
                                        </div>

                                        @if ($safetyBriefing->line_id && $safetyBriefing->type_id && $safetyBriefing->sub_location_id)
                                            <div class="col-md-4 form-input" id="lineContainer">
                                                <label for="safety_brief_line_id" class="form-label ">Line</label>
                                                <p>{{ getLineNamebyId($safetyBriefing->line_id) }}</p>
                                            </div>

                                            <div class="col-md-4 form-input" id="lineContainer">
                                                <label for="safety_brief_line_id" class="form-label ">Type</label>
                                                <p>{{ getTypeNamebyId($safetyBriefing->type_id) }}</p>
                                            </div>

                                            <div class="col-md-4 form-input" id="lineContainer">
                                                <label for="safety_brief_line_id" class="form-label ">Sub
                                                    Location</label>
                                                <p>{{ getSubLocationName($safetyBriefing->sub_location_id) }}</p>
                                            </div>
                                        @endif

                                        <div class="col-md-4 form-input">
                                            <label for="no_of_workers" class="form-label ">Passing Score</label>
                                            <p>{{ $safetyBriefing->passing_score }}</p>
                                        </div>

                                        <div class="col-md-4 form-input">
                                            <label for="safety_briefing_name" class="form-label ">Quiz Question
                                                Name</label>
                                            <p>{{ $safetyBriefing->quiz_question_name }}</p>
                                        </div>


                                        <div class="col-md-4">
                                            <label for="video" class="form-label">Upload Video</label>
                                            <div class="col-md-3 mb-3 d-flex flex-column">
                                                <video id="videoPreview" width="150" height="100" controls>
                                                    @if (!empty($safety_briefing_video))
                                                        <source
                                                            src="{{ asset('storage/' . $safety_briefing_video->file_path) }}"
                                                            type="video/mp4">
                                                    @endif
                                                </video>
                                            </div>
                                        </div>

                                        @foreach ($safetyBriefingQuestions as $index => $question)
                                            <input type="hidden" name="question_id[]" value="{{ $question->id }}">
                                            <div class="col-md-12">
                                                <div class="card shadow-sm p-3 mb-4 bg-white rounded">
                                                    <div class="card-body">
                                                        <h5 class="card-title text-primary">Question {{ $index + 1 }}
                                                        </h5>

                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <label class="form-label fw-bold">Question (English)</label>
                                                                <input type="text"
                                                                    name="safety_briefing_quiz_questions_english[]"
                                                                    class="form-control"
                                                                    value="{{ $question->quiz_question_name_eng }}"
                                                                    readonly>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <label class="form-label fw-bold">Question (Malay)</label>
                                                                <input type="text"
                                                                    name="safety_briefing_quiz_questions_malay[]"
                                                                    class="form-control"
                                                                    value="{{ $question->quiz_question_name_malay }}"
                                                                    readonly>
                                                            </div>
                                                        </div>

                                                        <div class="row mt-3">
                                                            @for ($i = 1; $i <= 4; $i++)
                                                                <div class="col-md-3">
                                                                    <label class="form-label">Option {{ $i }}
                                                                        (English)</label>
                                                                    <input type="text"
                                                                        name="safety_briefing_quiz_que_eng_{{ $i }}[]"
                                                                        class="form-control"
                                                                        value="{{ $question['options_eng_' . $i] }}"
                                                                        readonly>
                                                                </div>
                                                                <div class="col-md-3">
                                                                    <label class="form-label">Option {{ $i }}
                                                                        (Malay)</label>
                                                                    <input type="text"
                                                                        name="safety_briefing_quiz_que_malay_{{ $i }}[]"
                                                                        class="form-control"
                                                                        value="{{ $question['options_malay_' . $i] }}"
                                                                        readonly>
                                                                </div>
                                                            @endfor
                                                        </div>

                                                        <div class="row mt-3">
                                                            <div class="col-md-6">
                                                                <label class="form-label fw-bold">Correct Answer (English)
                                                                </label>
                                                                <input type="text"
                                                                    name="safety_briefing_correct_ans_eng[]"
                                                                    class="form-control"
                                                                    value="{{ $question->correct_ans_eng }}" readonly>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <label class="form-label fw-bold">Correct Answer (Malay)
                                                                </label>
                                                                <input type="text"
                                                                    name="safety_briefing_correct_ans_malay[]"
                                                                    class="form-control"
                                                                    value="{{ $question->correct_ans_malay }}" readonly>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach



                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop
