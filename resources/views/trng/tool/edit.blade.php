@extends('admin.layouts.layout')
@section('title', __('training.edit_toolbox_meeting'))
@section('pageurl', admin_url('trng/tool/list'))
@section('content')
<style>
    .invalid-input {
        border: 1px solid red;
    }

    /* span#useeafterfix\[\]-error {
        padding: 86px;
    } */

    .btn-info {
        border-radius: 7px;
        color: white;
        background-color: rgb(10, 108, 255);
    }

    .btn-info:hover {
        color: white;
        background-color: rgb(10, 108, 255);
    }

    .btn-info:focus {
        color: white;
        background-color: rgb(10, 108, 255);
    }

    .fa {
        color: #fff !important;
        font-size: 13px;
    }
</style>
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
        <!--breadcrumb-->
        <div class="card page-breadcrumb d-none d-sm-flex p-2 mb-3">
            <div class="">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item">
                            <a href="{{ admin_url('home') }}"><i class="bx bx-home-alt"></i></a>
                        </li>
                        <li class="breadcrumb-item" aria-current="page">{{ __('training.training_management') }}</li>
                        <li class="breadcrumb-item" aria-current="page">{{ __('training.toolbox_talk_meeting') }}</li>
                        <li class="breadcrumb-item active" aria-current="page">{{ __('training.edit_toolbox_meeting') }}</li>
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
                                        <h5 class="card-title">{{ __('training.edit_toolbox_meeting') }}</h5>
                                    </div>
                                    <div class="ms-auto">
                                        <x-button-back href="{{ admin_url('trng/tool/list') }}"></x-button-back>
                                    </div>
                                </div>
                            </div>
                            <hr />
                            <form id="trainingadd" novalidate method="POST" action="{{ admin_url('trng/tool/edit/submit') }}" autocomplete="off" enctype="multipart/form-data" novalidate>

                                <input type="hidden" name="id" id="id" value="{{$hseData->tr_auto_id}}">
                                <div class="p-4 border rounded">
                                    @csrf
                                    <div class="row g-3">


                                        <div class="container-bg">
                                            <h5>{{ __('training.reporter_details') }}</h5>
                                        </div>



                                        <div class="col-md-4 form-input">
                                            <label class="form-label">{{ __('training.reporter') }}</label>
                                            <input type="text" readonly name="tr_reporter" id='tr_reporter'
                                                class="form-control" value="{{ $username }}">
                                        </div>


                                        <div class="col-md-4 form-input" style="display:none;">
                                            <label class="form-label">{{ __('training.reporter_id') }} </label>
                                            <input type="text" readonly name="tr_reporter_id" id='tr_reporter_id'
                                                class="form-control" value="{{ $user_id }}">
                                        </div>


                                        <div class="col-md-4 form-input" style="display:none;">
                                            <label class="form-label">{{ __('training.role_id') }} </label>
                                            <input type="text" readonly name="tr_reporter_role_id"
                                                id='obs_reporter_id' class="form-control" value="{{ $user->role }}">
                                        </div>


                                        <div class="col-md-4 form-input">
                                            <label class="form-label">{{ __('common.des_name') }}</label>
                                            <input type="text" readonly name="DES_NAME" id='DES_NAME'
                                                class="form-control" value="{{ $Designation }}">
                                        </div>
                                        <div class="col-md-4 form-input" style="display:none;">
                                            <label class="form-label">{{ __('training.position_id') }} </label>
                                            <input type="text" readonly name="user_desgination_id"
                                                id='user_desgination_id' class="form-control"
                                                value="{{ $user->designation_id }}">
                                        </div>


                                        <div class="col-md-4 form-input">
                                            <label class="form-label">{{ __('training.reported_date_time') }}</label>
                                            <input type="text" readonly name="tr_report_datetime" id='tr_report_datetime'
                                                class="form-control"
                                                value="{{ Displaydatetimeformat($currentDateTime) }}">
                                        </div>

                                    </div>

                                    <div class="row g-3" style="padding-top: 50px;">
                                        <div class="container-bg">
                                            <h5>{{ __('common.operating_management_details') }}</h5>
                                        </div>

                                        <div class="col-md-4 form-input">
                                            <label class="form-label require">{{ __('common.company_name') }}</label>
                                            <select name="cont_company" id="cont_company" class=" form-control select2"
                                                style="width: 100%">
                                                <option value="">{{ __('common.select_comp') }}
                                                </option>
                                                @foreach ($companyList as $company)
                                                <option value="{{ encryptId($company->id) }}"
                                                    {{ $hseData->tr_comp_id == $company->id ? 'selected' : '' }}>
                                                    {{ $company->company_name }}
                                                </option>
                                                @endforeach
                                            </select>
                                            <span class="text-danger cont_company_error"
                                                style="font-size: 12px;"></span>
                                        </div>


                                        <div class="col-md-4 form-input">
                                            <label class="form-label require">{{ __('common.loc_name') }}</label>
                                            <select name="cont_location" id="cont_location"
                                                class=" form-control select2" style="width: 100%">
                                                <option value="">{{ __('common.select_loc') }}
                                                </option>
                                            </select>
                                            <span class="text-danger cont_location_error"
                                                style="font-size: 12px;"></span>
                                        </div>


                                        <div class="col-md-4 form-input">
                                            <label class="form-label require">{{ __('common.unit_name') }}</label>
                                            <select name="cont_unit" id="cont_unit" class=" form-control select2"
                                                style="width: 100%">
                                                <option value="">{{ __('common.select_unit') }}
                                                </option>
                                            </select>
                                            <span class="text-danger cont_unit_error" style="font-size: 12px;"></span>
                                        </div>


                                        <div class="col-md-4 form-input">
                                            <label class="form-label require">{{ __('common.dept_name') }}</label>
                                            <select name="cont_dept" id="cont_dept" class=" form-control select2"
                                                style="width: 100%">
                                                <option value="">{{ __('common.select_dept') }}
                                                </option>
                                            </select>
                                            <span class="text-danger cont_dept_error" style="font-size: 12px;"></span>
                                        </div>
                                    </div>

                                    <div class="row g-3" style="padding-top: 50px;">
                                        <div class="container-bg">
                                            <h5>{{ __('training.meeting_details') }}</h5>
                                        </div>

                                        <div class="col-md-4 form-input">
                                            <label class="form-label require">{{ __('training.meeting_title') }}</label>
                                            <input
                                                type="text"
                                                name="tr_title"
                                                id="tr_title"
                                                class="form-control"
                                                placeholder="{{ __('training.enter_meeting_title') }}"
                                                value="{{ old('tr_title', $hseData->tr_title) }}">
                                        </div>
                                        <div class="col-md-4 form-input">
                                            <label class="form-label require">{{ __('training.faculty_name') }}</label>
                                            <input type="text"
                                                name="tr_conducted_by"
                                                id="tr_conducted_by"
                                                class="form-control"
                                                placeholder="{{ __('training.enter_faculty_name') }}"
                                                value="{{ old('tr_conducted_by', $hseData->tr_conducted_by) }}">

                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label require">{{ __('common.start_date') }}</label>
                                                <input type="date" name="start_date"
                                                    id="start_date"
                                                    class="form-control start_date"
                                                    value="{{ ($hseData->tr_start_date)}}">
                                            </div>
                                        </div>

                                        <div class="col-md-4 mt-2">
                                            <div class="form-group form-input">
                                                <label class="form-label require">{{ __('common.end_date') }}</label>
                                                <input type="date" name="end_date" id="end_date"
                                                    value="{{($hseData->tr_end_date)}}"
                                                    class="form-control end_date">
                                            </div>
                                        </div>
                                        <div class="col-md-4 mt-2">
                                            <div class="form-group form-input clockpicker"
                                                data-autoclose="true">
                                                <label class="form-label require">{{ __('training.start_time') }}</label>
                                                <input type="text" name="start_time" id="start_time"
                                                    value="{{ $hseData->tr_start_time }}"
                                                    class="form-control">
                                            </div>
                                        </div>
                                        <div class="col-md-4 mt-2">
                                            <div class="form-group form-input clockpicker"
                                                data-autoclose="true">
                                                <label class="form-label require">{{ __('training.end_time') }}</label>
                                                <input type="text" name="end_time" id="end_time"
                                                    value="{{ $hseData->tr_end_time }}"
                                                    class="form-control">
                                            </div>
                                        </div>
                                        <div class="col-md-4 form-input mt-2">
                                            <label class="form-label require">{{ __('training.venue') }}</label>
                                            <input type="text"
                                                name="tr_venue_desc"
                                                id="tr_venue_desc"
                                                class="form-control"
                                                value="{{ old('tr_venue', $hseData->tr_venue) }}">

                                        </div>
                                    </div>


                                    <div class="row g-3" style="padding-top: 50px;">
                                        <div class="container-bg p-2 mb-2 d-flex justify-content-between align-items-center">
                                            <h5 class="mb-0">{{ __('training.employee_details') }}</h5>
                                            <button type="button" class="btn btn-warning btn-sm addPersonInter1 text-black">
                                                {{ __('common.add') }}
                                            </button>
                                        </div>
                                        <div class="container mt-4">

                                            <table class="table table-bordered align-middle">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th style="width:20%">{{ __('training.employee_name') }}</th>
                                                        <th style="width:25%">{{ __('training.employee_id') }}</th>
                                                        <th style="width:20%">{{ __('training.designation') }}</th>
                                                        <th style="width:20%">{{ __('training.signature_upload') }}</th>
                                                        <th style="width:5%">{{ __('common.action') }}</th>
                                                    </tr>
                                                </thead>

                                                <tbody class="employee-wrapper">

                                                    @if(isset($internalEmployees) && count($internalEmployees) > 0)

                                                    @foreach($internalEmployees as $i => $emp)

                                                    <tr>

                                                        <input type="hidden"
                                                            name="internal_id[{{ $i }}]"
                                                            value="{{ $emp->id }}">

                                                        <input type="hidden"
                                                            name="existing_signature[{{ $i }}]"
                                                            value="{{ $emp->signature_uploaded }}">

                                                        <td>
                                                            <select name="employee[{{ $i }}]"
                                                                class="form-control select2 employee_name"
                                                                style="width:100%">
                                                                <option value="">{{ __('common.select_emp') }}</option>

                                                                @foreach ($empList as $employee)
                                                                <option value="{{ encryptId($employee->user_id) }}"
                                                                    {{ $employee->user_id == $emp->fk_employee_id ? 'selected' : '' }}>
                                                                    {{ $employee->emp_name }}
                                                                </option>
                                                                @endforeach
                                                            </select>
                                                        </td>

                                                        <td>
                                                            <input type="text"
                                                                name="employee_id[{{ $i }}]"
                                                                class="form-control employee_id"
                                                                readonly
                                                                value="{{ $emp->employee_id ?? '' }}">
                                                        </td>

                                                        <td>
                                                            <input type="text"
                                                                name="designation[{{ $i }}]"
                                                                class="form-control designation"
                                                                readonly
                                                                value="{{ $emp->designation_name ?? '' }}">
                                                        </td>

                                                        <td>
                                                            <div class="fileinput fileinput-new">
                                                                <div class="fileinput-preview img-thumbnail"
                                                                    style="width:200px;height:150px;">

                                                                    @if($emp->signature_uploaded)
                                                                    <img src="{{ asset('storage/'.$emp->signature_uploaded) }}">
                                                                    @else
                                                                    <img src="{{ asset('assets/images/photo.png') }}">
                                                                    @endif

                                                                </div>

                                                                <div class="mt-1">
                                                                    <span class="btn-file">
                                                                        <span class="btn btn-sm btn-primary fileinput-new">
                                                                            {{ __('training.upload_signature') }}
                                                                        </span>
                                                                        <span class="btn btn-sm btn-warning fileinput-exists">
                                                                            {{ __('training.change') }}
                                                                        </span>
                                                                        <input type="file"
                                                                            name="signatureUploaded[{{ $i }}]"
                                                                            accept="image/png,image/jpeg,image/jpg">
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </td>

                                                        <td class="text-center">
                                                            <button type="button" class="btn btn-danger btn-sm removeRow">
                                                                <i class="fa fa-trash"></i>
                                                            </button>
                                                        </td>

                                                    </tr>

                                                    @endforeach


                                                    @else
                                                    {{-- fallback empty row (your existing add row) --}}
                                                    @endif

                                                </tbody>

                                            </table>
                                        </div>
                                    </div>


                                    <div class="row g-3" style="padding-top: 50px;">
                                        <div class="container-bg p-2 mb-2 d-flex justify-content-between align-items-center">
                                            <h5 class="mb-0">{{ __('training.other_employee_details') }}</h5>
                                            <button type="button" class="btn btn-warning btn-sm addPersonInter text-black">
                                                {{ __('common.add') }}
                                            </button>
                                        </div>
                                        <div class="container mt-4">



                                            <!-- Table -->
                                            <table class="table table-bordered align-middle">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th style="width:20%"> {{ __('common.name') }}</th>
                                                        <th style="width:25%">{{ __('training.phone_number') }}</th>
                                                        <th style="width:20%">{{ __('common.remarks') }}</th>
                                                        <th style="width:5%">{{ __('common.action') }}</th>
                                                    </tr>
                                                </thead>

                                                <tbody class="visitor-wrapper">

                                                    @if(isset($otherEmployees) && count($otherEmployees) > 0)

                                                    @foreach($otherEmployees as $i => $other)

                                                    <tr class="visitor-row">
                                                        <td style="display:none;">
                                                            <input type="hidden" name="other_id[{{ $i }}]" value="{{ $other->id }}">
                                                        </td>
                                                        <td>
                                                            <input type="text"
                                                                name="vst_name[{{ $i }}]"
                                                                class="form-control vst_name"
                                                                value="{{ $other->other_employee_name }}">
                                                        </td>

                                                        <td>
                                                            <input type="number"
                                                                name="phone_number[{{ $i }}]"
                                                                class="form-control phone_number"
                                                                value="{{ $other->other_phone_number }}">
                                                        </td>

                                                        <td>
                                                            <input type="text"
                                                                name="remarks[{{ $i }}]"
                                                                class="form-control remarks"
                                                                value="{{ $other->other_remarks }}">
                                                        </td>

                                                        <td class="text-center">
                                                            <button type="button" class="btn btn-danger btn-sm removeRow">
                                                                <i class="fa fa-trash"></i>
                                                            </button>
                                                        </td>

                                                        <input type="hidden"
                                                            name="other_id[{{ $i }}]"
                                                            value="{{ $other->id }}">
                                                    </tr>
                                                    @endforeach

                                                    @else
                                                    <tr class="no_data">
                                                        <td colspan="4" class="text-center">
                                                            {{ __('training.click_add_to_enter') }}
                                                        </td>
                                                    </tr>
                                                    @endif
                                                    {{-- hidden template row (required for Add More) --}}
                                                    <tr class="visitor-row-template d-none">
                                                        <td>
                                                            <input type="text" name="vst_name[0]"
                                                                class="form-control vst_name"
                                                                placeholder="{{ __('common.enter_emp_name') }}">
                                                        </td>
                                                        <td>
                                                            <input type="number" name="phone_number[0]"
                                                                class="form-control phone_number"
                                                                placeholder="{{ __('training.enter_phone_number') }}">
                                                        </td>
                                                        <td>
                                                            <input type="text" name="remarks[0]"
                                                                class="form-control remarks"
                                                                placeholder="{{ __('training.enter_remarks') }}">
                                                        </td>
                                                        <td class="text-center">
                                                            <button type="button" class="btn btn-danger btn-sm removeRow">
                                                                <i class="fa fa-trash"></i>
                                                            </button>
                                                        </td>
                                                    </tr>


                                                </tbody>


                                            </table>
                                        </div>
                                    </div>


                                </div>

                        </div>
                        <div class="row card-bottom d-flex">
                            <div class="col-12 mt-2 mb-3 text-center">
                                <hr>
                                <input type="hidden" name="action_type" id="action_type" value="1">
                                <x-button-submit></x-button-submit>
                                @if(isset($hseData) && $hseData->tr_app_status == 0)
                                <button type="button" id="drafted" attr_drft="0" class="btn btn-info">
                                    {{ __('common.draft') }}
                                </button>
                                @endif
                            </div>
                        </div>

                        </form>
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


<script type="text/javascript" nonce="projectcab">
    $(document).ready(function() {
        $('#resetform').on('click', function(e) {
            e.preventDefault();
            location.reload();
        });

        $('.employee_name').each(function() {
            let employee = $(this).val();
            let $row = $(this).closest('tr');

            if (employee) {
                loadEmployeeDetails($row, employee);
            }
        });
    });
    $(document).ready(function() {

        $('.clockpicker').clockpicker({
            autoclose: true,
            donetext: 'Done',
            afterDone: function() {
                $('#trainingadd').validate().element('#start_time');
                $('#trainingadd').validate().element('#end_time');
            }
        });

        var today = new Date().toISOString().split('T')[0];

        $('.start_date, .end_date').attr('min', today);

        $(document).on('change', '.start_date', function() {
            var startDate = $(this).val();

            var endDateInput = $(this).closest('.row').find('.end_date');
            endDateInput.attr('min', startDate);
            endDateInput.val(startDate);
        });

        $.validator.addMethod("greaterThanStartTime", function(value, element) {
            var startDate = $('.start_date').val();
            var endDate = $('.end_date').val();
            var startTime = $('#start_time').val();
            var endTime = $('#end_time').val();

            if (!startDate || !endDate || !startTime || !endTime) {
                return true;
            }

            function convertTo24Hour(timeStr) {
                var match = timeStr.match(/(\d+):(\d+)\s*(AM|PM)/i);
                if (!match) return timeStr;
                var hours = parseInt(match[1], 10);
                var minutes = parseInt(match[2], 10);
                var meridian = match[3].toUpperCase();
                if (meridian === "PM" && hours < 12) hours += 12;
                if (meridian === "AM" && hours === 12) hours = 0;
                return (hours < 10 ? "0" +
                    hours : hours) + ":" + (minutes < 10 ? "0" + minutes : minutes);
            }
            var startTime24 = convertTo24Hour(startTime);
            var
                endTime24 = convertTo24Hour(endTime);
            var start = new Date(startDate + "T" + startTime24 + ":00");
            var end = new
            Date(endDate + "T" + endTime24 + ":00");
            return end.getTime() > start.getTime();
        }, "End Date/Time must be greater than Start Date/Time");

    });



    $(document).on('change', '.employee_name', function() {
        let $row = $(this).closest('tr');
        let employee = $(this).val();

        if (!employee) {
            $row.find('.employee_id').val('');
            $row.find('.designation').val('');
            return;
        }

        loadEmployeeDetails($row, employee);
    });



    function loadEmployeeDetails($row, employeeId) {

        if (!employeeId) return;

        $.ajax({
            type: 'GET',
            url: "{{ admin_url('trng/tool/getempdetails') }}",
            data: {
                employee: employeeId
            },
            success: function(res) {

                let emp = Array.isArray(res) ? res[0] : res;

                $row.find('.employee_id').val(emp.emp_id);
                $row.find('.designation').val(emp.designation_name);
            }
        });
    }




    $(document).on('click', '.addPersonInter', function() {

        window.rowCount = window.rowCount ?? 0;
        window.rowCount++;

        $('.visitor-wrapper .no_data').addClass('d-none');

        let $template = $('.visitor-row-template').clone();
        $template.removeClass('visitor-row-template d-none').addClass('visitor-row');

        $template.find(':input').prop('disabled', false);

        $template.find('input.vst_name').attr('name', `vst_name[${window.rowCount}]`).val('');
        $template.find('input.phone_number').attr('name', `phone_number[${window.rowCount}]`).val('');
        $template.find('input.remarks').attr('name', `remarks[${window.rowCount}]`).val('');

        $('.visitor-wrapper').append($template);

    });

    $(document).on('click', '.visitor-wrapper .removeRow', function() {

        let $row = $(this).closest('tr');

        Swal.fire({
            title: "{{ __('common.are_you_sure') }}",
            text: "{{ __('training.swal_row_remove_text') }}",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: "{{ __('training.swal_yes_remove') }}",
            cancelButtonText: "{{ __('common.cancel') }}"
        }).then((result) => {

            if (result.isConfirmed) {

                $row.find(':input').each(function() {
                    try {
                        $(this).rules('remove');
                    } catch (e) {}
                });

                $row.remove();

                if ($('.visitor-wrapper tr.visitor-row').length === 0) {
                    $('.visitor-wrapper .no_data').removeClass('d-none');
                }

                Swal.fire(
                    "{{ __('training.swal_deleted_title') }}",
                    "{{ __('training.swal_row_removed') }}",
                    'success'
                );
            }

        });

    });

    $(document).on('click', '.addPersonInter1', function() {

        let index = $('.employee-wrapper tr').length;

        let html = `
    <tr class="employee-row">
        <td>
            <select name="employee[${index}]"
                class="form-control select2 employee_name"
                style="width:100%">
                <option value="">{{ __('common.select_emp') }}</option>
                @foreach ($empList as $employee)
                    <option value="{{ encryptId($employee->user_id) }}">
                        {{ $employee->emp_name }}
                    </option>
                @endforeach
            </select>
        </td>

        <td>
            <input type="text"
                name="employee_id[${index}]"
                class="form-control employee_id"
                readonly>
        </td>

        <td>
            <input type="text"
                name="designation[${index}]"
                class="form-control designation"
                readonly>
        </td>

        <td>
            <div class="form-group">
                <div class="fileinput fileinput-new" data-provides="fileinput">
                    <div class="fileinput-preview img-thumbnail"
                        style="width:200px;height:150px;">
                        <img src="{{ asset('assets/images/photo.png') }}">
                    </div>

                    <div class="mt-1">
                        <span class="btn-file">
                            <span class="btn btn-sm btn-primary fileinput-new">
                                {{ __('training.upload_signature') }}
                            </span>
                            <span class="btn btn-sm btn-warning fileinput-exists">
                                {{ __('training.change') }}
                            </span>
                            <input type="file"
                                name="signatureUploaded[${index}]"
                                accept="image/png,image/jpeg,image/jpg">
                        </span>
                    </div>
                </div>
            </div>
        </td>

        <td class="text-center">
            <button type="button" class="btn btn-danger btn-sm removeRow">
                <i class="fa fa-trash"></i>
            </button>
        </td>
    </tr>
    `;

        $('.employee-wrapper').append(html);

        let $newRow = $('.employee-wrapper tr:last');
        $newRow.find('.select2').select2();
    });



    $(document).on('click', '.employee-wrapper .removeRow', function() {

        let totalRows = $('.employee-wrapper tr').length;

        if (totalRows <= 1) {
            Swal.fire({
                icon: 'warning',
                title: "{{ __('training.swal_employee_required_title') }}",
                text: "{{ __('training.swal_employee_required_text') }}",
                confirmButtonText: "{{ __('common.ok') }}"
            });
            return;
        }

        let $row = $(this).closest('tr');

        Swal.fire({
            title: "{{ __('common.are_you_sure') }}",
            text: "{{ __('training.swal_employee_row_remove_text') }}",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: "{{ __('training.swal_yes_remove') }}",
            cancelButtonText: "{{ __('common.cancel') }}"
        }).then((result) => {

            if (result.isConfirmed) {

                $row.find(':input').each(function() {
                    try {
                        $(this).rules('remove');
                    } catch (e) {}
                });

                $row.remove();

                Swal.fire(
                    "{{ __('training.swal_deleted_title') }}",
                    "{{ __('training.swal_employee_row_removed') }}",
                    'success'
                );
            }

        });

    });



    $(document).ready(function() {
        var initialCompanyId = $('#cont_company').val();
        var preselectedLocationId = "{{ encryptId($hseData->tr_area_id) ?? '0' }}";
        var preselectedUnitId = "{{ encryptId($hseData->tr_unit_id) ?? '0' }}";
        var preselectedDepartmentId = "{{ encryptId($hseData->tr_dept_id) ?? '0' }}";
        if (initialCompanyId) {
            fetchLocations(initialCompanyId, preselectedLocationId, function() {
                var cont_location = preselectedLocationId;
                fetchUnits(cont_location, preselectedUnitId, function() {
                    var cont_unit = preselectedUnitId;
                    fetchDepartments(cont_unit, preselectedDepartmentId);
                });
            });
        }
        $('#cont_company').on('change', function() {
            var cont_company = $(this).val();
            fetchLocations(cont_company, preselectedLocationId, function() {
                $('#cont_location').trigger('change');
            });
        });
        $('#cont_location').on('change', function() {
            var cont_location = $(this).val();
            fetchUnits(cont_location, preselectedUnitId, function() {
                $('#cont_unit').trigger('change');
            });
        });
        $('#cont_unit').on('change', function() {
            var cont_unit = $(this).val();
            fetchDepartments(cont_unit, preselectedDepartmentId, function() {
                $('#cont_dept').trigger('change');
            });
        });

        function fetchLocations(cont_company, preselectedLocationId, callback) {
            if (cont_company) {
                $.ajax({
                    url: "{{ admin_url('location/ajax-list/') }}" + cont_company + '/' + preselectedLocationId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        console.log("Fetched Locations:", data);
                        console.log("Preselected Location ID:", preselectedLocationId);

                        $('#cont_location').empty().append('<option value="">{{ __('training.val_select_location') }}</option>');
                        $.each(data, function(key, value) {
                            console.log("Comparing:", value.id, "with", preselectedLocationId);
                            var selected = (String(value.id).trim() === String(preselectedLocationId).trim()) ? 'selected' : '';
                            console.log("Result:", selected);
                            $('#cont_location').append('<option value="' + value.id + '" ' + selected + '>' + value.name + '</option>');
                        });
                        $('#cont_location').val(preselectedLocationId).trigger('change');
                        if (callback) callback();
                    }
                });
            } else {
                $('#cont_location').empty().append('<option value="">{{ __('training.val_select_location') }}</option>');
            }
        }

        function fetchUnits(cont_location, preselectedUnitId, callback) {
            if (cont_location) {
                $.ajax({
                    url: "{{ admin_url('unit/ajax-list/') }}" + cont_location + '/' + preselectedUnitId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#cont_unit').empty().append('<option value="">{{ __('training.val_select_unit') }}</option>');
                        $.each(data, function(key, value) {
                            var selected = (value.id == preselectedUnitId) ? 'selected' :
                                '';
                            $('#cont_unit').append('<option value="' + value.id + '" ' +
                                selected + '>' + value.name + '</option>');
                        });
                        if (callback) callback();
                    }
                });
            } else {
                $('#cont_unit').empty().append('<option value="">{{ __('training.val_select_unit') }}</option>');
            }
        }

        function fetchDepartments(cont_unit, preselectedDepartmentId, callback) {
            if (cont_unit) {
                $.ajax({
                    url: "{{ admin_url('department/ajax-list/') }}" + cont_unit + '/' +
                        preselectedDepartmentId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#cont_dept').empty().append(
                            '<option value="">{{ __('training.val_select_dept') }}</option>');
                        $.each(data, function(key, value) {
                            var selected = (value.id == preselectedDepartmentId) ?
                                'selected' : '';
                            $('#cont_dept').append('<option value="' + value.id + '" ' +
                                selected + '>' + value.name + '</option>');
                        });
                        if (callback) callback();
                    }
                });
            } else {
                $('#cont_dept').empty().append('<option value="">{{ __('training.val_select_dept') }}</option>');
            }
        }
    });




    $.validator.setDefaults({
        ignore: [],
        onkeyup: false,
        onclick: false,
        onfocusout: false
    });

    $(document).ready(function() {

        let validator;


        function initializeValidation(isDraft) {

            if ($('#trainingadd').data('validator')) {
                $('#trainingadd').validate().destroy();
            }

            validator = $('#trainingadd').validate({
                ignore: [],
                errorElement: 'span',
                errorClass: 'invalid-feedback',

                errorPlacement: function(error, element) {
                    error.addClass('invalid-feedback d-block');

                    if (element.hasClass('select2-hidden-accessible')) {
                        element.next('.select2-container').after(error);
                    } else if (element.attr('type') === 'file') {
                        element.closest('td').append(error);
                    } else {
                        element.after(error);
                    }
                },

                highlight: function(el) {
                    $(el).addClass('is-invalid');
                },
                unhighlight: function(el) {
                    $(el).removeClass('is-invalid');
                }
            });

            let rules = {
                cont_company: {
                    required: true
                },
                cont_location: {
                    required: true
                },
                cont_unit: {
                    required: true
                },
                cont_dept: {
                    required: true
                }
            };

            let messages = {
                cont_company: "{{ __('training.val_select_company') }}",
                cont_location: "{{ __('training.val_select_location') }}",
                cont_unit: "{{ __('training.val_select_unit') }}",
                cont_dept: "{{ __('training.val_select_dept') }}"
            };

            if (!isDraft) {
                Object.assign(rules, {
                    tr_conducted_by: {
                        required: true,
                    },
                    tr_title: {
                        required: true,
                    },
                    start_date: {
                        required: true
                    },
                    end_date: {
                        required: true
                    },
                    start_time: {
                        required: true
                    },
                    end_time: {
                        required: true,
                        greaterThanStartTime: true

                    },
                    tr_venue_desc: {
                        required: true,
                        minlength: 5
                    }
                });

                Object.assign(messages, {
                    tr_title: "{{ __('training.enter_meeting_title') }}",
                    tr_conducted_by: "{{ __('training.val_enter_conducted_by_js') }}",
                    start_date: "{{ __('training.val_select_start_date_js') }}",
                    end_date: "{{ __('training.val_select_end_date_js') }}",
                    start_time: "{{ __('training.val_select_start_time_js') }}",
                    end_time: {
                        required: "{{ __('training.val_select_end_time_js') }}",
                        greaterThanStartTime: "{{ __('training.val_end_time_greater_js') }}"
                    },
                    tr_venue_desc: "{{ __('training.val_enter_venue_js') }}"
                });
            }

            validator.settings.rules = rules;
            validator.settings.messages = messages;
        }


        function addEmployeeValidation() {
            $('.employee-wrapper tr').each(function() {

                let $row = $(this);

                $row.find('.employee_name').rules('add', {
                    required: true,
                    messages: {
                        required: "{{ __('common.select_emp') }}"
                    }
                });

                $row.find('.employee_id').rules('add', {
                    required: true,
                    messages: {
                        required: "{{ __('training.val_employee_id_required') }}"
                    }
                });

                $row.find('.designation').rules('add', {
                    required: true,
                    messages: {
                        required: "{{ __('training.val_designation_required') }}"
                    }
                });

                let fileInput = $row.find('input[type="file"]');
                let existingSignature = $row.find('input[name^="existing_signature"]').val();

                fileInput.rules('add', {
                    required: function() {

                        if (fileInput.val()) return false;

                        if (existingSignature && existingSignature.length > 0) return false;

                        return true;
                    },
                    messages: {
                        required: "{{ __('training.upload_signature') }}"
                    }
                });

            });
        }



        function addVisitorValidation() {
            $('.visitor-wrapper tr.visitor-row').each(function() {
                $(this).find('input[name^="vst_name"]').rules('add', {
                    required: true,
                    minlength: 3,
                    messages: {
                        required: "{{ __('common.enter_emp_name') }}",
                        minlength: "{{ __('training.val_min_3_chars') }}"
                    }
                });
            });
        }


        $('.submit-buttons').on('click', function(e) {
            e.preventDefault();

            initializeValidation(false);
            addEmployeeValidation();
            addVisitorValidation();

            if ($('#trainingadd').valid()) {
                $('#action_type').val(1);
                $('#trainingadd').submit();
            }
        });


        $('#drafted').on('click', function(e) {
            e.preventDefault();

            initializeValidation(true);

            if ($('#trainingadd').valid()) {
                $('#action_type').val(0);
                $('#trainingadd').submit();
            }
        });

    });
</script>
@endpush