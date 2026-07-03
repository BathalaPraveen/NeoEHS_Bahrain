@extends('admin.layouts.layout')
@section('title', __('training.view_attendance_bc'))
@section('pageurl', admin_url('trng/tool/attendenceview'))

@section('style')
<style>
    .require::after {
        content: ' *';
        color: red;
    }

    label.error {
        color: red;
        font-size: 13px;
        margin-top: 5px;
        display: block;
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
                        <li class="breadcrumb-item">{{ __('training.toolbox_talk_meeting') }}</li>
                        <li class="breadcrumb-item active" aria-current="page">{{ __('training.view_attendance_bc') }}</li>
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
                                        <h5 class="card-title">{{ __('training.toolbox_talk_meeting') }}</h5>
                                    </div>
                                    <div class="ms-auto">

                                        <x-button-back href="{{ admin_url('trng/tool/list') }}"></x-button-back>

                                    </div>
                                </div>
                            </div>
                            <hr />
                            <form method="POST" id="attendenceView" action="{{ admin_url('trng/tool/saveattendence') }}" enctype="multipart/form-data">

                                <div class="row">
                                    <div class="col-12">
                                        <div class="card p-3">
                                            <div class="card-header m-0"
                                                style="background:#203669;padding:10px;color:#fff;">
                                                <b>{{ __('training.basic_details') }}</b>
                                            </div>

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
                                                            <td width="20%"><b>{{ __('training.meeting_title') }}</b></td>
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
                                    <div class="col-12 mt-4">
                                        <div class="card p-3">
                                            <div class="card-header m-0"
                                                style="background:#203669;padding:10px;color:#fff;">
                                                <b>{{ __('training.attendance_method') }}</b>
                                            </div>
                                            <input type="hidden" name="main_id" value="{{$hseData->tr_auto_id}}">
                                            <div class="card-body p-0 mt-3 ms-2">
                                                <div class="form-group">
                                                    <label>
                                                        <input type="radio" name="attendance_method" value="1"
                                                            {{ $attendanceMethod == 1 ? 'checked' : '' }}>
                                                        {{ __('training.by_system') }}
                                                    </label>

                                                    <label class="ms-3">
                                                        <input type="radio" name="attendance_method" value="2"
                                                            {{ $attendanceMethod == 2 ? 'checked' : '' }}>
                                                        {{ __('training.by_manual') }}
                                                    </label>

                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                    @csrf
                                    <div class="col-12 mt-4">
                                        <div class="card p-3">

                                            <div class="card-header m-0 text-white"
                                                style="background:#000;padding:12px 15px;border-radius:4px;">
                                                <b>{{ __('training.attendance_details') }}</b>
                                            </div>

                                            <div class="card-body pt-3">

                                                <div id="by_system_section">
                                                    <div class="card mb-4" style="border:0;">
                                                        <div class="card-header text-white"
                                                            style="background:#000;padding:12px 15px;border-radius:4px;">
                                                            <b>{{ __('training.employee_details_caps') }}</b>
                                                        </div>

                                                        <div class="card-body">
                                                            <div style="border:1px solid #000;padding:15px;">
                                                                <table class="table table-bordered mb-0">
                                                                    <thead>
                                                                        <tr>
                                                                            <th><b>{{ __('training.sno') }}</b></th>
                                                                            <th><b>{{ __('training.employee_col') }}</b></th>
                                                                            <th><b>{{ __('training.designation') }}</b></th>
                                                                            <th><b>{{ __('training.attendance_present_absent') }}</b></th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        @forelse($empType1 as $key => $emp)
                                                                        @php $row = $key + 1; @endphp
                                                                        <tr>
                                                                            <td>
                                                                                {{ $row }}
                                                                                <input type="hidden" name="nom1[{{ $row }}][fk_employee_id]" value="{{ $emp->fk_employee_id }}">
                                                                                <input type="hidden" name="nom1[{{ $row }}][employee_type]" value="1">
                                                                            </td>
                                                                            <td>{{ $emp->emp_name ?? '-' }}</td>
                                                                            <td>{{ $emp->design_name ?? '-' }}</td>
                                                                            <td>
                                                                                <select name="nom1[{{ $row }}][attendance]" class="form-select select2" required>
                                                                                    <option value="1" {{ $emp->tr_attendence_status == 1 ? 'selected' : '' }}>{{ __('training.present') }}</option>
                                                                                    <option value="0" {{ $emp->tr_attendence_status == 0 ? 'selected' : '' }}>{{ __('training.absent') }}</option>
                                                                                </select>
                                                                                <span class="error"></span>
                                                                            </td>
                                                                        </tr>
                                                                        @empty
                                                                        <tr>
                                                                            <td colspan="4" class="text-center">{{ __('training.no_employees_found') }}</td>
                                                                        </tr>
                                                                        @endforelse
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>


                                                    <div class="card" style="border:0;">
                                                        <div class="card-header text-white"
                                                            style="background:#000;padding:12px 15px;border-radius:4px;">
                                                            <b>{{ __('training.other_employee_details_caps') }}</b>
                                                        </div>

                                                        <div class="card-body">
                                                            <div style="border:1px solid #000;padding:15px;">
                                                                <table class="table table-bordered mb-0">
                                                                    <thead>
                                                                        <tr>
                                                                            <th><b>{{ __('training.sno') }}</b></th>
                                                                            <th><b>{{ __('training.employee_name_col') }}</b></th>
                                                                            <th><b>{{ __('training.phone_number') }}</b></th>
                                                                            <th><b>{{ __('common.remarks') }}</b></th>
                                                                            <th><b>{{ __('training.attendance_present_absent') }}</b></th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        @forelse($empType2 as $key => $emp)
                                                                        @php $row = $key + 1; @endphp
                                                                        <tr>
                                                                            <td>
                                                                                {{ $row }}
                                                                                <input type="hidden" name="nom2[{{ $row }}][id]" value="{{ $emp->id ?? '' }}">
                                                                                <input type="hidden" name="nom2[{{ $row }}][employee_type]" value="2">
                                                                            </td>
                                                                            <td>{{ $emp->other_employee_name ?? '-' }}</td>
                                                                            <td>{{ $emp->other_phone_number ?? '-' }}</td>
                                                                            <td>{{ $emp->other_remarks ?? '-' }}</td>
                                                                            <td>
                                                                                <select name="nom2[{{ $row }}][attendance]" class="form-select select2" required>
                                                                                    <option value="1" {{ $emp->tr_attendence_status == 1 ? 'selected' : '' }}>{{ __('training.present') }}</option>
                                                                                    <option value="0" {{ $emp->tr_attendence_status == 0 ? 'selected' : '' }}>{{ __('training.absent') }}</option>
                                                                                </select>
                                                                                <span class="error"></span>
                                                                            </td>
                                                                        </tr>
                                                                        @empty
                                                                        <tr>
                                                                            <td colspan="5" class="text-center">{{ __('training.no_other_employees_found') }}</td>
                                                                        </tr>
                                                                        @endforelse
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div id="by_manual_section" style="display:none" class="mt-3 ms-2">
                                                    @if($hseData->tr_file_path)
                                                    <a href="{{ asset('storage/' . $hseData->tr_file_path) }}" target="_blank">
                                                        {{ __('training.view_attendance_report_link') }}
                                                    </a>
                                                    @endif
                                                    <div class="form-group">
                                                        <div class="fileinput fileinput-new" data-provides="fileinput">
                                                            <div class="fileinput-preview img-thumbnail"
                                                                style="width: 200px; height: 150px;">
                                                                <img src="{{ asset('assets/images/photo.png') }}">
                                                            </div>

                                                            <div class="mt-1">
                                                                <span class="btn-file">
                                                                    <span class="btn btn-sm btn-primary fileinput-new">
                                                                        {{ __('training.upload_attendance_report') }}
                                                                    </span>
                                                                    <span class="btn btn-sm btn-warning fileinput-exists">
                                                                        {{ __('training.change') }}
                                                                    </span>
                                                                    <input type="file"
                                                                        name="attendance_file"
                                                                        accept="image/png,image/jpeg,image/jpg">
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </div>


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
                attendance_file: {
                    required: function() {
                        return $('input[name="attendance_method"]:checked').val() == '2';
                    }
                }
            },
            messages: {
                attendance_file: {
                    required: "{{ __('training.val_attendance_file_req') }}"
                }
            },
            errorPlacement: function(error, element) {
                error.insertAfter(element.closest('.form-group'));
            },
            submitHandler: function(form) {
                form.submit();
            }
        });

    });
</script>


@endpush