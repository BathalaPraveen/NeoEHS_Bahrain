@extends('admin.layouts.layout')
@section('title', __('training.hse_training_edit_bc'))
@section('pageurl', admin_url('trng/training/list'))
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
                        <li class="breadcrumb-item" aria-current="page">{{ __('training.hse_training') }}</li>
                        <li class="breadcrumb-item active" aria-current="page">{{ __('training.hse_training_edit_bc') }}</li>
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
                                        <h5 class="card-title"> {{ __('training.hse_training_edit_bc') }} </h5>
                                    </div>
                                    <div class="ms-auto">
                                        <x-button-back href="{{ admin_url('trng/training/list') }}"></x-button-back>
                                    </div>
                                </div>
                            </div>
                            <hr />
                            <form id="trainingedit" novalidate method="POST" action="{{ admin_url('trng/training/edit/submit') }}" autocomplete="off" enctype="multipart/form-data" novalidate>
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
                                            <h5>{{ __('training.operating_mgmt_details') }}</h5>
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
                                            <h5>{{ __('training.training_details') }}</h5>
                                        </div>

                                        <div class="col-md-4 form-input">
                                            <label class="form-label require">{{ __('training.training_title') }}</label>
                                            <input
                                                type="text"
                                                name="tr_title"
                                                id="tr_title"
                                                class="form-control"
                                                placeholder="{{ __('training.enter_training_title') }}"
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
                                                    value="{{ ($hseData->tr_end_date) }}"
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
                                                value="{{ old('tr_venue_desc', $hseData->tr_venue_desc) }}">

                                        </div>
                                    </div>


                                    <div class="row g-3" style="padding-top: 50px;">
                                        <div class="container-bg">
                                            <h5>{{ __('common.employee_details') }}</h5>
                                        </div>
                                        <div class="col-md-4 form-input">
                                            <label class="form-label require">{{ __('common.unit_name') }}</label>
                                            <select name="empunit[]" class="form-control select2" multiple>
                                                @foreach ($unit as $key => $value)
                                                <option value="{{ $key }}"
                                                    {{ in_array($key, $selectedEmpUnits) ? 'selected' : '' }}>
                                                    {{ $value }}
                                                </option>
                                                @endforeach
                                            </select>

                                            <span class="text-danger emp_unit_error"
                                                style="font-size: 12px;"></span>
                                        </div>

                                        <div class="col-md-4 form-input">
                                            <label class="form-label require">{{ __('common.des_name') }}</label>
                                            <select name="tr_emp_des[]" class="form-control select2" multiple id="tr_emp_design_id">
                                                @foreach ($designation as $key => $value)
                                                <option value="{{ $key }}"
                                                    {{ in_array($key, $selectedEmpDesigs) ? 'selected' : '' }}>
                                                    {{ $value }}
                                                </option>
                                                @endforeach
                                            </select>

                                            <span class="text-danger emp_des_error"
                                                style="font-size: 12px;"></span>
                                        </div>



                                        <input type="hidden" id="existing_emp_ids"
                                            value="{{ implode(',', $selectedEmpIds) }}">

                                        <div class="col-md-4 form-input">
                                            <label class="form-label require">{{ __('training.employee_name') }}</label>
                                            <select name="tr_emp_ids[]" id="tr_emp_ids" class="form-control select2" multiple>
                                            </select>

                                            <span class="text-danger emp_error" style="font-size: 12px;"></span>
                                        </div>
                                        <input type="hidden" name="deleted_other_emp_ids" id="deleted_other_emp_ids" value="">
                                        <div id="deleted_ids_container"></div>



                                    </div>

                                    <div class="row g-3" style="padding-top: 50px;">
                                        <div class="container-bg p-2 mb-2 d-flex justify-content-between align-items-center">
                                            <h5 class="mb-0">{{ __('training.other_employee_details') }}</h5>
                                            <button type="button" class="btn btn-warning btn-sm addPersonInter text-black">
                                                {{ __('common.add') }}
                                            </button>
                                        </div>

                                        <div class="container mt-4">

                                            <table class="table table-bordered align-middle">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th style="width:20%">{{ __('common.name') }}</th>
                                                        <th style="width:25%">{{ __('training.phone_number') }}</th>
                                                        <th style="width:20%">{{ __('common.remarks') }}</th>
                                                        <th style="width:5%">{{ __('common.action') }}</th>
                                                    </tr>
                                                </thead>

                                                <tbody class="visitor-wrapper">

                                                    {{-- If no data --}}
                                                    <tr class="no_data {{ ($otherList->count() > 0) ? 'd-none' : '' }}">
                                                        <td colspan="4" class="text-center">
                                                            {{ __('training.click_add_to_enter') }}
                                                        </td>
                                                    </tr>

                                                    {{-- EXISTING rows --}}
                                                    @if(isset($otherList) && $otherList->count() > 0)
                                                    @foreach($otherList as $i => $row)
                                                    <tr class="visitor-row">
                                                        {{-- hidden id for update --}}
                                                        <input type="hidden" name="edit_other_emp_id[{{ $i }}]" value="{{ $row->tr_ev_auto_id }}">

                                                        <td>
                                                            <input type="text"
                                                                name="vst_name[{{ $i }}]"
                                                                class="form-control vst_name"
                                                                value="{{ $row->other_employee_name }}"
                                                                placeholder="{{ __('training.val_enter_employee_name') }}">
                                                        </td>

                                                        <td>
                                                            <input type="number"
                                                                name="phone_number[{{ $i }}]"
                                                                class="form-control phone_number"
                                                                value="{{ $row->other_phone_number }}"
                                                                placeholder="{{ __('training.enter_phone_number') }}">
                                                        </td>

                                                        <td>
                                                            <input type="text"
                                                                name="remarks[{{ $i }}]"
                                                                class="form-control remarks"
                                                                value="{{ $row->other_remarks }}"
                                                                placeholder="{{ __('training.enter_remarks') }}">
                                                        </td>

                                                        <td class="text-center">
                                                            <button type="button"
                                                                class="btn btn-danger btn-sm removeRow"
                                                                data-id="{{ $row->tr_ev_auto_id }}">
                                                                <i class="fa fa-trash"></i>
                                                            </button>
                                                        </td>
                                                    </tr>
                                                    @endforeach
                                                    @endif

                                                    <tr class="visitor-row-template d-none">
                                                        <td>
                                                            <input type="text" name="vst_name[0]"
                                                                class="form-control vst_name"
                                                                placeholder="{{ __('training.val_enter_employee_name') }}" disabled>
                                                        </td>
                                                        <td>
                                                            <input type="number" name="phone_number[0]"
                                                                class="form-control phone_number"
                                                                placeholder="{{ __('training.enter_phone_number') }}" disabled>
                                                        </td>
                                                        <td>
                                                            <input type="text" name="remarks[0]"
                                                                class="form-control remarks"
                                                                placeholder="{{ __('training.enter_remarks') }}" disabled>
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
        
    });
    $(document).ready(function() {

        $('.clockpicker').clockpicker({
            autoclose: true,
            donetext: 'Done',
            afterDone: function() {
                $('#trainingedit').validate().element('#start_time');
                $('#trainingedit').validate().element('#end_time');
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
        }, "{{ __('training.val_end_time_greater_js') }}");



    });

    function addVisitorRowRules($row) {
        $row.find('input[name^="vst_name"]').rules("add", {
            required: true,
            minlength: 3,
                      normalizer: function(value) {
                            return $.trim(value);
                        },            messages: {
                required: "{{ __('training.val_enter_employee_name') }}",
                minlength: "{{ __('common.validate_min_length') }}"
            }
        });
    }
    window.rowCount = $('.visitor-wrapper tr.visitor-row').length ?
        $('.visitor-wrapper tr.visitor-row').length - 1 :
        0;

    $(document).on('click', '.addPersonInter', function() {

        window.rowCount++;

        $('.visitor-wrapper .no_data').addClass('d-none');

        let $template = $('.visitor-row-template').clone();
        $template.removeClass('visitor-row-template d-none').addClass('visitor-row');

        $template.find(':input').prop('disabled', false);

        $template.find('input.vst_name').attr('name', `vst_name[${window.rowCount}]`).val('');
        $template.find('input.phone_number').attr('name', `phone_number[${window.rowCount}]`).val('');
        $template.find('input.remarks').attr('name', `remarks[${window.rowCount}]`).val('');


        $('.visitor-wrapper').append($template);

        addVisitorRowRules($template);
    });

    $(document).on('click', '.removeRow', function() {

        let row = $(this).closest('tr');
        let delId = $(this).data('id');

        Swal.fire({
            title: "{{ __('common.are_you_sure') }}",
            text: "{{ __('training.swal_confirm_delete_text') }}",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: "{{ __('training.swal_yes_delete_it') }}"
        }).then((result) => {

            if (result.isConfirmed) {

                if (delId) {
                    $('#deleted_ids_container').append(
                        `<input type="hidden" name="deleted_other_emp_ids[]" value="${delId}">`
                    );
                }

                row.remove();

                Swal.fire({
                    icon: 'success',
                    title: "{{ __('training.swal_deleted_title') }}",
                    text: "{{ __('training.swal_record_removed') }}",
                    timer: 1200,
                    showConfirmButton: false
                });
            }

        });
    });




    $(document).ready(function() {

        $('#tr_emp_design_id').select2();

        let existingEmpIds = $('#existing_emp_ids').val();

        setTimeout(function() {
            let desigs = $('#tr_emp_design_id').val();

            if (desigs && desigs.length > 0) {
                getEmployeeDetails(desigs);
            }
        }, 300);
    });

    $(document).on('change', '#tr_emp_design_id', function() {

        let designation = $(this).val();

        if (designation && designation.length > 0) {
            getEmployeeDetails(designation);
        } else {
            $('#tr_emp_ids').empty().trigger('change');
        }
    });

    function getEmployeeDetails(designation) {
        $.ajax({
            type: 'POST',
            url: "{{ admin_url('trng/training/getempdetails') }}",
            data: {
                designation: designation,
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                let previouslySelected = $('#existing_emp_ids').val() ?
                    $('#existing_emp_ids').val().split(',') : [];
                $('#tr_emp_ids').empty();

                $.each(response, function(index, emp) {
                    $('#tr_emp_ids').append(
                        `<option value="${emp.user_id}">${emp.emp_name}</option>`
                    );
                });
                $('#tr_emp_ids').select2();

                let stillAvailable = [];
                $.each(previouslySelected, function(i, empId) {
                    empId = String(empId).trim();
                    if ($('#tr_emp_ids option[value="' + empId + '"]').length > 0) {
                        stillAvailable.push(empId);
                    }
                });

                $('#tr_emp_ids').val(stillAvailable).trigger('change');
            }

        });
    }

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

                        $('#cont_location').empty().append('<option value="">{{ __('common.select_loc') }}</option>');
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
                $('#cont_location').empty().append('<option value="">{{ __('common.select_loc') }}</option>');
            }
        }

        function fetchUnits(cont_location, preselectedUnitId, callback) {
            if (cont_location) {
                $.ajax({
                    url: "{{ admin_url('unit/ajax-list/') }}" + cont_location + '/' + preselectedUnitId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#cont_unit').empty().append('<option value="">{{ __('common.select_unit') }}</option>');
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
                $('#cont_unit').empty().append('<option value="">{{ __('common.select_unit') }}</option>');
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
                            '<option value="">{{ __('common.select_dept') }}</option>');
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
                $('#cont_dept').empty().append('<option value="">{{ __('common.select_dept') }}</option>');
            }
        }
    });



    $.validator.addMethod("imageExtension", function(value, element) {
        if (!element.files || element.files.length === 0) return true;
        return ["image/jpeg", "image/png", "image/jpg"].includes(element.files[0].type);
    }, "{{ __('training.val_image_extension') }}");

    $.validator.setDefaults({
        ignore: []
    });
    $(document).ready(function() {

        function initializeValidation(isDraft) {

            if ($('#trainingedit').data('validator')) {
                $('#trainingedit').validate().destroy();
            }

            var validator = $('#trainingedit').validate({
                ignore: [],
                errorElement: 'span',
                errorClass: 'invalid-feedback',
                errorPlacement: function(error, element) {
                    element.closest('.form-input, td').append(error);
                },
                highlight: function(element) {
                    $(element).addClass('is-invalid');
                },
                unhighlight: function(element) {
                    $(element).removeClass('is-invalid');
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
                cont_company: {
                    required: "{{ __('common.select_comp') }}"
                },
                cont_location: {
                    required: "{{ __('common.select_loc') }}"
                },
                cont_unit: {
                    required: "{{ __('common.select_unit') }}"
                },
                cont_dept: {
                    required: "{{ __('common.select_dept') }}"
                }
            };

            if (!isDraft) {
                Object.assign(rules, {
                    tr_conducted_by: {
                        required: true,
                        minlength: 3,
                      normalizer: function(value) {
                            return $.trim(value);
                        },
                    },
                    tr_title: {
                        required: true,
                        minlength: 3,
                      normalizer: function(value) {
                            return $.trim(value);
                        },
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
                        minlength: 3,
                      normalizer: function(value) {
                            return $.trim(value);
                        },
                    },

                    faculty_name: {
                        required: true,
                        minlength: 5
                    },
                    "empunit[]": {
                        required: true
                    },
                    "tr_emp_des[]": {
                        required: true
                    },
                    "tr_emp_ids[]": {
                        required: true
                    }
                });

                Object.assign(messages, {
                    tr_conducted_by: {
                        required: "{{ __('training.val_enter_conducted_by_js') }}",
                        minlength: "{{ __('common.validate_min_length') }}"

                    },
                    tr_title: {
                        required: "{{ __('training.val_enter_training_title_js') }}",
                        minlength: "{{ __('common.validate_min_length') }}"

                    },
                    start_date: {
                        required: "{{ __('training.val_select_start_date_js') }}"
                    },
                    end_date: {
                        required: "{{ __('training.val_select_end_date_js') }}"
                    },
                    start_time: {
                        required: "{{ __('training.val_select_start_time_js') }}"
                    },
                    end_time: {
                        required: "{{ __('training.val_select_end_time_js') }}"
                    },

                    tr_venue_desc: {
                        required: "{{ __('training.val_enter_venue_js') }}",
                        minlength: "{{ __('training.val_min_5_chars') }}"

                    },
                    "empunit[]": "{{ __('training.val_select_unit_one') }}",
                    "tr_emp_des[]": "{{ __('training.val_select_designation_one') }}",
                    "tr_emp_ids[]": "{{ __('training.val_select_employee_one') }}"

                });
            }

            validator.settings.rules = rules;
            validator.settings.messages = messages;

            if (!isDraft) {
                $('.visitor-wrapper tr.visitor-row input[name^="vst_name"]').each(function() {
                    $(this).rules("add", {
                        required: true,
                        minlength: 3,
                      normalizer: function(value) {
                            return $.trim(value);
                        },                        messages: {
                            required: "{{ __('training.val_enter_employee_name') }}",
                            minlength: "{{ __('common.validate_min_length') }}",
                        }
                    });
                });

            }
        }

        $("#drafted").on("click", function(e) {
            e.preventDefault();
            initializeValidation(true);

            if ($("#trainingedit").valid()) {
                $("#action_type").val(0);
                showSwal(this, document.getElementById('trainingedit'));
            }
        });

        $(".submit-buttons").on("click", function(e) {
            e.preventDefault();
            initializeValidation(false);

            if ($("#trainingedit").valid()) {
                $("#action_type").val(1);
                showSwal(this, document.getElementById('trainingedit'));
            }
        });







    });
</script>
@endpush