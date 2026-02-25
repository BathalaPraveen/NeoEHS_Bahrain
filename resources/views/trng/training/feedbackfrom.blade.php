@extends('admin.layouts.layout')
@section('title', 'FeedBack Form')
@section('pageurl', admin_url('trng/training/list'))

@section('style')
<style>

    label.error {
    color: #dc3545 !important;
}

form label.error {
    color: #dc3545 !important;
}

#attendenceView label.error {
    color: #dc3545 !important;
}
    .require::after {
        content: ' *';
        color: red;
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
                        <li class="breadcrumb-item">Training Management</li>
                        <li class="breadcrumb-item">HSE Training</li>
                        <li class="breadcrumb-item active" aria-current="page">Feedback Details</li>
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
                                        <h5 class="card-title">Feedback Details</h5>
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
                                                <b>Basic Details</b>
                                            </div>
                                            <input type="hidden" name="fk_tr_ev_id" value="{{$emptrngData->tr_ev_auto_id}}">
                                            <input type="hidden" name="employee_type" value="{{$emptrngData->employee_type}}">
                                            <input type="hidden" name="fk_tr_main_id" value="{{$emptrngData->fk_tr_main_auto_id}}">
                                            <input type="hidden" name="performed_by" value="{{$user_id}}">
                                            <div class="card-body p-0">
                                                <table class="table table-bordered mb-0">
                                                    <tbody>
                                                        <tr>
                                                            <td width="20%"><b>Reporter</b></td>
                                                            <td width="5%">:</td>
                                                            <td width="25%">{{ $username }}</td>

                                                            <td width="20%"><b>{{ __('common.des_name') }}</b></td>
                                                            <td width="5%">:</td>
                                                            <td width="25%">{{ $Designation }}</td>
                                                        </tr>

                                                        <tr>
                                                            <td><b>Reported Date & Time</b></td>
                                                            <td>:</td>
                                                            <td>{{ Displaydatetimeformat($currentDateTime) }}</td>
                                                            <td width="20%"><b>Induction Conducted By</b></td>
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
                                                            <td><b>Start Date</b></td>
                                                            <td>:</td>
                                                            <td>
                                                                {{ $hseData->tr_start_date
                                                        ? Displaydateformat($hseData->tr_start_date)
                                                        : '-' }}
                                                            </td>

                                                            <td><b>End Date</b></td>
                                                            <td>:</td>
                                                            <td>
                                                                {{ $hseData->tr_end_date
                                                        ? Displaydateformat($hseData->tr_end_date)
                                                        : '-' }}
                                                            </td>

                                                        </tr>

                                                        <tr>
                                                            <td><b>Start Time</b></td>
                                                            <td>:</td>
                                                            <td>
                                                                {{ $hseData->tr_start_time ?? '-' }}
                                                            </td>
                                                            <td><b>End Time</b></td>
                                                            <td>:</td>
                                                            <td colspan="4">
                                                                {{ $hseData->tr_end_time ?? '-' }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td><b>Faculty Name</b></td>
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
                                                <b>FEEDBACK DETAILS</b>
                                            </div>

                                            <div class="card-body pt-3">

                                                {{-- Feedback Questions --}}
                                                <div class="table-responsive">
                                                    <table class="table table-bordered">
                                                        <thead class="table-dark">
                                                            <tr>
                                                                <th>S.No</th>
                                                                <th>Feedback Question</th>
                                                                <th>Strongly Agree</th>
                                                                <th>Agree</th>
                                                                <th>Neutral</th>
                                                                <th>Disagree</th>
                                                                <th>Strongly Disagree</th>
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
                                                                <td colspan="7" class="text-center">No Feedback Questions Available</td>
                                                            </tr>
                                                            @endforelse
                                                        </tbody>
                                                    </table>
                                                </div>

                                                {{-- Overall Rating --}}
                                                <div class="form-group mt-4">
                                                    <label class="require"><b>Overall Training Rating</b></label><br>
                                                    @foreach(['Excellent','Good','Average','Poor','Very Poor'] as $key => $label)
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
                                                    <label class="require"><b>Three main aspects you learned</b></label>
                                                    <textarea name="tr_learnings_desc"
                                                        class="form-control"
                                                        rows="3"
                                                        required>{{ old('tr_learnings_desc', $emptrngData->tr_learnings_desc ?? '') }}</textarea>

                                                </div>

                                                {{-- Other Comments --}}
                                                <div class="form-group mt-3">
                                                    <label class="require"><b>Other Comments</b></label>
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
            rules: {
                "tr_overall_rating": {
                    required: true
                },
                "tr_learnings_desc": {
                    required: true
                },
                "other_comments": {
                    required: true
                },
            },
            messages: {
                "tr_overall_rating": {
                    required: "Overall Rating is Required"
                },
                "tr_learnings_desc": {
                    required: "Three main aspects is Required"
                },
                "other_comments": {
                    required: "Other Comments is Required"
                },
            },
            errorPlacement: function(error, element) {

                if (element.hasClass('select2')) {
                    error.insertAfter(element.next('span'));
                } else if (element.attr('name') == 'nom[1][attendance]') {
                    error.appendTo('span#assetDetail_error');
                } else if (element.attr('name') == 'tr_overall_rating') {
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