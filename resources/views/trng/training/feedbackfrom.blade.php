@extends('admin.layouts.layout')
@section('title', __('training.feedback_details'))
@section('pageurl', admin_url('trng/training/list'))

@section('style')
<style>
    .text-danger {
        color: #dc3545 !important;
        font-size: 13px;
    }
</style>

@endsection

@section('content')

<div class="main-content app-content">
    <div class="container-fluid">
        <!--breadcrumb-->
        <div class="card page-breadcrumb d-none d-sm-flex p-2 mb-3">
            <div class="">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item">
                            <a href="{{ admin_url('home') }}"><i class="bx bx-home-alt"></i></a>
                        </li>
                        <li class="breadcrumb-item">{{ __('training.training_management') }}</li>
                        <li class="breadcrumb-item">{{ __('training.hse_training') }}</li>
                        <li class="breadcrumb-item active" aria-current="page">{{ __('training.feedback_details') }}</li>
                    </ol>
                </nav>
            </div>

        </div>
        <!--end breadcrumb-->
        <div class="row">
            <div class="col">
                <div class="card mainCard">

                    <div class="card border-top border-0 border-4 border-primary">


                        <div class="card-body">
                            <div class="card-header">

                                <div class="d-lg-flex align-items-center gap-3">

                                    <div class="position-relative">
                                        <h5 class="card-title">{{ __('training.feedback_details') }}</h5>
                                    </div>
                                    <div class="ms-auto">

                                        <x-button-back href="{{ admin_url('trng/training/list') }}"></x-button-back>

                                    </div>
                                </div>
                            </div>
                            <hr />
                            <form method="POST" id="attendenceView" action="{{ admin_url('trng/training/savefeedbackform') }}" enctype="multipart/form-data">

                                <div class="row">
                                    <div class="col-12">
                                        <div class="card p-3">
                                            <div class="card-header m-0"
                                                style="background:#203669;padding:10px;color:#fff;">
                                                <b>{{ __('training.basic_details_section') }}</b>
                                            </div>
                                            <input type="hidden" name="fk_tr_ev_id" value="{{$emptrngData->tr_ev_auto_id}}">
                                            <input type="hidden" name="employee_type" value="{{$emptrngData->employee_type}}">
                                            <input type="hidden" name="fk_tr_main_id" value="{{$emptrngData->fk_tr_main_auto_id}}">
                                            <input type="hidden" name="performed_by" value="{{$user_id}}">
                                            <div class="card-body p-0">
                                                <table class="table table-bordered mb-0">
                                                    <tbody>
                                                        <tr>
                                                            <td width="20%"><b>{{ __('training.reporter') }}</b></td>
                                                            <td width="5%">:</td>
                                                            <td width="25%">{{ $username }}</td>

                                                            <td width="20%"><b>{{ __('common.des_name') }}</b></td>
                                                            <td width="5%">:</td>
                                                            <td width="25%">{{ $Designation }}</td>
                                                        </tr>

                                                        <tr>
                                                            <td><b>{{ __('training.reported_date_time_short') }}</b></td>
                                                            <td>:</td>
                                                            <td>{{ Displaydatetimeformat($currentDateTime) }}</td>
                                                            <td width="20%"><b>{{ __('training.induction_conducted_by') }}</b></td>
                                                            <td width="5%">:</td>
                                                            <td colspan="4">
                                                                {{ $hseData->tr_conducted_by ?? '-' }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td width="20%"><b class="require">{{ __('common.company_name') }}</b></td>
                                                            <td width="5%">:</td>
                                                            <td width="25%">
                                                                {{ getCompanyname($hseData->tr_comp_id ?? '-') }}
                                                            </td>

                                                            <td width="20%"><b class="require">{{ __('common.loc_name') }}</b></td>
                                                            <td width="5%">:</td>
                                                            <td width="25%">
                                                                {{ getLocationname($hseData->tr_area_id ?? '-') }}
                                                            </td>
                                                        </tr>

                                                        <tr>
                                                            <td><b class="require">{{ __('common.unit_name') }}</b></td>
                                                            <td>:</td>
                                                            <td>
                                                                {{ getUnitname($hseData->tr_unit_id ?? '-') }}
                                                            </td>

                                                            <td><b class="require">{{ __('common.dept_name') }}</b></td>
                                                            <td>:</td>
                                                            <td>
                                                                {{ getDepartment($hseData->tr_dept_id ?? '-') }}
                                                            </td>
                                                        </tr>


                                                        <tr>
                                                            <td><b>{{ __('common.start_date') }}</b></td>
                                                            <td>:</td>
                                                            <td>
                                                                {{ $hseData->tr_start_date
                                                        ? Displaydateformat($hseData->tr_start_date)
                                                        : '-' }}
                                                            </td>

                                                            <td><b>{{ __('common.end_date') }}</b></td>
                                                            <td>:</td>
                                                            <td>
                                                                {{ $hseData->tr_end_date
                                                        ? Displaydateformat($hseData->tr_end_date)
                                                        : '-' }}
                                                            </td>

                                                        </tr>

                                                        <tr>
                                                            <td><b>{{ __('training.start_time') }}</b></td>
                                                            <td>:</td>
                                                            <td>
                                                                {{ $hseData->tr_start_time ?? '-' }}
                                                            </td>
                                                            <td><b>{{ __('training.end_time') }}</b></td>
                                                            <td>:</td>
                                                            <td colspan="4">
                                                                {{ $hseData->tr_end_time ?? '-' }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td><b>{{ __('training.faculty_name') }}</b></td>
                                                            <td>:</td>
                                                            <td colspan="4">
                                                                {{ $hseData->tr_venue_desc ?? '-' }}
                                                            </td>
                                                        </tr>

                                                    </tbody>
                                                </table>
                                            </div>


                                        </div>
                                    </div>

                                    @csrf
                                    <div class="col-12 mt-4">
                                        <div class="card p-3">
                                            <div class="card-header m-0 text-white"
                                                style="background:#000;padding:12px 15px;border-radius:4px;">
                                                <b>{{ __('training.feedback_details_caps') }}</b>
                                            </div>

                                            <div class="card-body pt-3">

                                                {{-- Feedback Questions --}}
                                                <div class="table-responsive">
                                                    <table class="table table-bordered">
                                                        <thead class="table-dark">
                                                            <tr>
                                                                <th>{{ __('training.sno') }}</th>
                                                                <th>{{ __('training.feedback_question') }}</th>
                                                                <th>{{ __('training.strongly_agree') }}</th>
                                                                <th>{{ __('training.agree') }}</th>
                                                                <th>{{ __('training.neutral') }}</th>
                                                                <th>{{ __('training.disagree') }}</th>
                                                                <th>{{ __('training.strongly_disagree') }}</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @forelse($feedbackquestions as $index => $question)
                                                            @php $row = $index + 1; @endphp
                                                            <tr>
                                                                <td>{{ $row }}</td>
                                                                <td>{{ $question->question }}</td>

                                                                @for($i = 1; $i <= 5; $i++)
                                                                    <td class="text-center">
                                                                    <input type="radio"
                                                                        name="feedback[{{ $row }}][rating]"
                                                                        value="{{ $i }}"
                                                                        {{ (isset($feedbackMap[$question->id]) && $feedbackMap[$question->id] == $i) ? 'checked' : '' }}
                                                                        required>

                                                                    </td>
                                                                    @endfor

                                                                    <input type="hidden"
                                                                        name="feedback[{{ $row }}][question_id]"
                                                                        value="{{ $question->id }}">
                                                            </tr>
                                                            @empty
                                                            <tr>
                                                                <td colspan="7" class="text-center">{{ __('training.no_feedback_questions') }}</td>
                                                            </tr>
                                                            @endforelse
                                                        </tbody>
                                                    </table>
                                                </div>

                                                {{-- Overall Rating --}}
                                                <div class="form-group mt-4">
                                                    <label class="require"><b>{{ __('training.overall_training_rating') }}</b></label><br>
                                                    @foreach([__('training.rating_excellent'), __('training.rating_good'), __('training.rating_average'), __('training.rating_poor'), __('training.rating_very_poor')] as $key => $label)
                                                    <label class="me-3">
                                                        <input type="radio"
                                                            name="tr_overall_rating"
                                                            value="{{ $key+1 }}"
                                                            {{ (isset($emptrngData->tr_overall_rating) && $emptrngData->tr_overall_rating == ($key+1)) ? 'checked' : '' }}
                                                            required>
                                                        {{ $label }}
                                                    </label>
                                                    @endforeach
                                                    <div class="overall_error_message"></div>
                                                </div>

                                                {{-- Learnings --}}
                                                <div class="form-group mt-3">
                                                    <label class="require"><b>{{ __('training.three_main_aspects') }}</b></label>
                                                    <textarea name="tr_learnings_desc"
                                                        class="form-control"
                                                        rows="3"
                                                        required>{{ old('tr_learnings_desc', $emptrngData->tr_learnings_desc ?? '') }}</textarea>

                                                </div>

                                                {{-- Other Comments --}}
                                                <div class="form-group mt-3">
                                                    <label class="require"><b>{{ __('training.other_comments') }}</b></label>
                                                    <textarea name="other_comments"
                                                        class="form-control"
                                                        rows="3"
                                                        required>{{ old('other_comments', $emptrngData->other_comments ?? '') }}</textarea>

                                                </div>

                                            </div>
                                        </div>

                                    </div>





                                    <div class="btn-submit-section d-flex justify-content-end mt-3 pe-3">
                                        <x-button-submit class="submit"></x-button-submit>
                                    </div>

                            </form>




                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!--end row-->
</div>
</div>

@stop

@push('script')
<script type="text/javascript">
    $(document).ready(function() {

        function toggleAttendanceMethod() {
            let method = $('input[name="attendance_method"]:checked').val();

            if (method == '1') {
                $('#by_system_section').show();
                $('#by_manual_section').hide();
            } else {
                $('#by_system_section').hide();
                $('#by_manual_section').show();
            }
        }


        $('input[name="attendance_method"]').on('change', toggleAttendanceMethod);

        toggleAttendanceMethod();
    $("#attendenceView").validate({
    ignore: [],
    errorClass: "text-danger",
    errorElement: "span",
    rules: {
        tr_overall_rating: {
            required: true
        },
        tr_learnings_desc: {
            required: true
        },
        other_comments: {
            required: true
        }
    },
    messages: {
        tr_overall_rating: {
            required: "{{ __('training.val_overall_rating_req') }}"
        },
        tr_learnings_desc: {
            required: "{{ __('training.val_three_aspects_req') }}"
        },
        other_comments: {
            required: "{{ __('training.val_other_comments_req') }}"
        }
    },
    errorPlacement: function(error, element) {
        if (element.attr('name') == 'tr_overall_rating') {
            error.appendTo('.overall_error_message');
        } else {
            error.insertAfter(element);
        }
    },
    submitHandler: function(form) {
        form.submit();
    }
});
    });
</script>


@endpush