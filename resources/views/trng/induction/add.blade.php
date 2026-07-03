@extends('admin.layouts.layout')
@section('title', __('training.hse_induction_add'))
@section('pageurl', admin_url('trng/hse/list'))
@section('content')
<style>
    .invalid-input {
        border: 1px solid red;
    }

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
                        <li class="breadcrumb-item" aria-current="page">{{ __('training.hse_induction') }}</li>
                        <li class="breadcrumb-item active" aria-current="page">{{ __('training.induction_add') }}</li>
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
                                        <h5 class="card-title">{{ __('training.hse_induction_add') }}</h5>
                                    </div>
                                    <div class="ms-auto">
                                        <x-button-back href="{{ admin_url('trng/hse/list') }}"></x-button-back>
                                    </div>
                                </div>
                            </div>
                            <hr />
                            <form id="hseadd" novalidate method="POST" action="{{ admin_url('trng/hse/add/submit') }}" autocomplete="off" enctype="multipart/form-data">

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
                                            <label class="form-label">{{ __('training.reporter_id') }}</label>
                                            <input type="text" readonly name="tr_reporter_id" id='tr_reporter_id'
                                                class="form-control" value="{{ $user_id }}">
                                        </div>

                                        <div class="col-md-4 form-input" style="display:none;">
                                            <label class="form-label">{{ __('training.role_id') }}</label>
                                            <input type="text" readonly name="tr_reporter_role_id"
                                                id='obs_reporter_id' class="form-control" value="{{ $user->role }}">
                                        </div>

                                        <div class="col-md-4 form-input">
                                            <label class="form-label">{{ __('common.des_name') }}</label>
                                            <input type="text" readonly name="DES_NAME" id='DES_NAME'
                                                class="form-control" value="{{ $Designation }}">
                                        </div>

                                        <div class="col-md-4 form-input" style="display:none;">
                                            <label class="form-label">{{ __('training.position_id') }}</label>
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
                                            <select name="cont_company" id="cont_company" class="form-control select2" style="width: 100%">
                                                <option value="">{{ __('common.select_comp') }}</option>
                                                @foreach ($companyList as $company)
                                                <option value="{{ encryptId($company->id) }}">
                                                    {{ $company->company_name }}
                                                </option>
                                                @endforeach
                                            </select>
                                            <span class="text-danger cont_company_error" style="font-size: 12px;"></span>
                                        </div>

                                        <div class="col-md-4 form-input">
                                            <label class="form-label require">{{ __('common.loc_name') }}</label>
                                            <select name="cont_location" id="cont_location" class="form-control select2" style="width: 100%">
                                                <option value="">{{ __('common.select_loc') }}</option>
                                            </select>
                                            <span class="text-danger cont_location_error" style="font-size: 12px;"></span>
                                        </div>

                                        <div class="col-md-4 form-input">
                                            <label class="form-label require">{{ __('common.unit_name') }}</label>
                                            <select name="cont_unit" id="cont_unit" class="form-control select2" style="width: 100%">
                                                <option value="">{{ __('common.select_unit') }}</option>
                                            </select>
                                            <span class="text-danger cont_unit_error" style="font-size: 12px;"></span>
                                        </div>

                                        <div class="col-md-4 form-input">
                                            <label class="form-label require">{{ __('common.dept_name') }}</label>
                                            <select name="cont_dept" id="cont_dept" class="form-control select2" style="width: 100%">
                                                <option value="">{{ __('common.select_dept') }}</option>
                                            </select>
                                            <span class="text-danger cont_dept_error" style="font-size: 12px;"></span>
                                        </div>
                                    </div>

                                    <div class="row g-3" style="padding-top: 50px;">
                                        <div class="container-bg">
                                            <h5>{{ __('training.induction_details') }}</h5>
                                        </div>

                                        <div class="col-md-4 form-input">
                                            <label class="form-label require">{{ __('training.induction_title') }}</label>
                                            <input type="text" name="tr_title" id="tr_title" class="form-control"
                                                placeholder="{{ __('training.enter_induction_title') }}">
                                        </div>

                                        <div class="col-md-4 form-input">
                                            <label class="form-label require">{{ __('training.faculty_name') }}</label>
                                            <input type="text" name="tr_conducted_by" id="tr_conducted_by" class="form-control"
                                                placeholder="{{ __('training.enter_faculty_name') }}">
                                        </div>

                                        <div class="col-md-4 mt-2">
                                            <div class="form-group form-input">
                                                <label class="form-label require">{{ __('training.start_date') }}</label>
                                                <input type="date" name="start_date" class="form-control start_date">
                                            </div>
                                        </div>

                                        <div class="col-md-4 mt-2">
                                            <div class="form-group form-input">
                                                <label class="form-label require">{{ __('training.end_date') }}</label>
                                                <input type="date" name="end_date" class="form-control end_date">
                                            </div>
                                        </div>

                                        <div class="col-md-4 mt-2">
                                            <div class="form-group form-input clockpicker" data-autoclose="true">
                                                <label class="form-label require">{{ __('training.start_time') }}</label>
                                                <input type="text" name="start_time" id="start_time" class="form-control">
                                            </div>
                                        </div>

                                        <div class="col-md-4 mt-2">
                                            <div class="form-group form-input clockpicker" data-autoclose="true">
                                                <label class="form-label require">{{ __('training.end_time') }}</label>
                                                <input type="text" name="end_time" id="end_time" class="form-control">
                                            </div>
                                        </div>

                                        <div class="col-md-4 form-input mt-2">
                                            <label class="form-label require">{{ __('training.venue') }}</label>
                                            <input type="text" name="tr_venue_desc" id="tr_venue_desc" class="form-control"
                                                placeholder="{{ __('training.enter_venue') }}">
                                        </div>
                                    </div>

                                    <div class="row g-3" style="padding-top: 50px;">
                                        <div class="container-bg">
                                            <h5>{{ __('training.employee_details') }}</h5>
                                        </div>

                                        <div class="col-md-4 form-input">
                                            <label class="form-label require">{{ __('common.unit_name') }}</label>
                                            <select name="empunit[]" class="form-control select2" multiple>
                                                @foreach ($unit as $key => $value)
                                                <option value="{{ $key }}">{{ $value }}</option>
                                                @endforeach
                                            </select>
                                            <span class="text-danger emp_unit_error" style="font-size: 12px;"></span>
                                        </div>

                                        <div class="col-md-4 form-input">
                                            <label class="form-label require">{{ __('common.des_name') }}</label>
                                            <select name="tr_emp_des[]" class="form-control select2" multiple id="tr_emp_design_id">
                                                @foreach ($designation as $key => $value)
                                                <option value="{{ $key }}">{{ $value }}</option>
                                                @endforeach
                                            </select>
                                            <span class="text-danger emp_des_error" style="font-size: 12px;"></span>
                                        </div>

                                        <div class="col-md-4 form-input">
                                            <label class="form-label require">{{ __('training.employee_name') }}</label>
                                            <select name="tr_emp_ids[]" id="tr_emp_ids" class="form-control select2" multiple>
                                            </select>
                                            <span class="text-danger emp_error" style="font-size: 12px;"></span>
                                        </div>
                                    </div>

                                </div>

                        </div>
                        <div class="row card-bottom d-flex">
                            <div class="col-12 mt-2 mb-3 text-center">
                                <hr>
                                <input type="hidden" name="action_type" id="action_type" value="1">
                                <x-button-submit></x-button-submit>
                                <button type="button" id="drafted" attr_drft="0" class="btn btn-info">{{ __('common.draft') }}</button>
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
                $('#meetingAdd').validate().element('#start_time');
                $('#meetingAdd').validate().element('#end_time');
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

            if (!startDate || !endDate || !startTime || !endTime) return true;

            function convertTo24Hour(timeStr) {
                var match = timeStr.match(/(\d+):(\d+)\s*(AM|PM)/i);
                if (!match) return timeStr;
                var hours = parseInt(match[1], 10);
                var minutes = parseInt(match[2], 10);
                var meridian = match[3].toUpperCase();
                if (meridian === "PM" && hours < 12) hours += 12;
                if (meridian === "AM" && hours === 12) hours = 0;
                return (hours < 10 ? "0" + hours : hours) + ":" + (minutes < 10 ? "0" + minutes : minutes);
            }

            var startTime24 = convertTo24Hour(startTime);
            var endTime24 = convertTo24Hour(endTime);
            var start = new Date(startDate + "T" + startTime24 + ":00");
            var end = new Date(endDate + "T" + endTime24 + ":00");
            return end.getTime() > start.getTime();
        }, "{{ __('training.val_end_time_greater') }}");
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
            url: "{{ admin_url('trng/hse/getempdetails') }}",
            data: {
                designation: designation,
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                let previouslySelected = $('#tr_emp_ids').val() || [];
                $('#tr_emp_ids').empty();
                $.each(response, function(index, emp) {
                    $('#tr_emp_ids').append(`<option value="${emp.id}">${emp.employee_name}</option>`);
                });
                $('#tr_emp_ids').select2();
                let stillAvailable = [];
                $.each(previouslySelected, function(i, empId) {
                    if ($('#tr_emp_ids option[value="' + empId + '"]').length > 0) {
                        stillAvailable.push(empId);
                    }
                });
                if (stillAvailable.length > 0) {
                    $('#tr_emp_ids').val(stillAvailable).trigger('change');
                }
            },
            error: function() {
                alert("{{ __('common.er_fet_emp') }}");
            }
        });
    }

    $(document).on('change', '#cont_company', function() {
        var companyId = $(this).val();
        if (companyId) {
            $.ajax({
                url: "{{ admin_url('location/ajax-list') }}/" + companyId + "/0",
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    $('#cont_location').empty().append('<option value="">{{ __('common.select_loc') }}</option>');
                    $.each(data, function(key, value) {
                        $('#cont_location').append('<option value="' + value.id + '">' + value.name + '</option>');
                    });
                    $('#cont_location').trigger('change.');
                },
                error: function() {
                    alert("{{ __('common.er_fet_loc') }}");
                }
            });
        } else {
            $('#cont_location').empty().append('<option value="">{{ __('common.select_loc') }}</option>');
            $('#cont_location').trigger('change.');
        }
    });

    $(document).on('change', '#cont_location', function() {
        var locationId = $(this).val();
        if (locationId) {
            $.ajax({
                url: "{{ admin_url('unit/ajax-list') }}/" + locationId + "/0",
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    $('#cont_unit').empty().append('<option value="">{{ __('common.select_unit') }}</option>');
                    $.each(data, function(key, value) {
                        $('#cont_unit').append('<option value="' + value.id + '">' + value.name + '</option>');
                    });
                    $('#cont_unit').trigger('change.');
                },
                error: function() {
                    alert("{{ __('common.er_fet_unit') }}");
                }
            });
        } else {
            $('#cont_unit').empty().append('<option value="">{{ __('common.select_unit') }}</option>');
            $('#cont_unit').trigger('change.');
        }
    });

    $(document).on('change', '#cont_unit', function() {
        var departmentId = $(this).val();
        if (departmentId) {
            $.ajax({
                url: "{{ admin_url('department/ajax-list') }}/" + departmentId + "/0",
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    $('#cont_dept').empty().append('<option value="">{{ __('common.select_dept') }}</option>');
                    $.each(data, function(key, value) {
                        $('#cont_dept').append('<option value="' + value.id + '">' + value.name + '</option>');
                    });
                    $('#cont_dept').trigger('change.');
                },
                error: function() {
                    alert("{{ __('common.er_fet_dep') }}");
                }
            });
        } else {
            $('#cont_dept').empty().append('<option value="">{{ __('common.select_dept') }}</option>');
            $('#cont_dept').trigger('change.');
        }
    });

    $.validator.addMethod("imageExtension", function(value, element) {
        if (!element.files || element.files.length === 0) return true;
        return ["image/jpeg", "image/png", "image/jpg"].includes(element.files[0].type);
    }, "{{ __('training.val_image_extension') }}");

    $.validator.setDefaults({ ignore: [] });

    $(document).ready(function() {

        function initializeValidation(isDraft) {
            if ($('#hseadd').data('validator')) {
                $('#hseadd').validate().destroy();
            }

            var validator = $('#hseadd').validate({
                ignore: [],
                errorElement: 'span',
                errorClass: 'invalid-feedback',
                errorPlacement: function(error, element) {
                    element.closest('.form-input, td').append(error);
                },
                highlight: function(element) { $(element).addClass('is-invalid'); },
                unhighlight: function(element) { $(element).removeClass('is-invalid'); }
            });

            let rules = {
                cont_company: { required: true },
                cont_location: { required: true },
                cont_unit: { required: true },
                cont_dept: { required: true }
            };

            let messages = {
                cont_company: { required: "{{ __('training.val_select_company') }}" },
                cont_location: { required: "{{ __('training.val_select_location') }}" },
                cont_unit: { required: "{{ __('training.val_select_unit') }}" },
                cont_dept: { required: "{{ __('training.val_select_dept') }}" }
            };

            if (!isDraft) {
                Object.assign(rules, {
                    tr_conducted_by: { required: true, minlength: 3, normalizer: function(v) { return $.trim(v); } },
                    tr_title: { required: true, minlength: 3, normalizer: function(v) { return $.trim(v); } },
                    start_date: { required: true },
                    end_date: { required: true },
                    start_time: { required: true },
                    end_time: { required: true, greaterThanStartTime: true },
                    tr_venue_desc: { required: true, minlength: 3, normalizer: function(v) { return $.trim(v); } },
                    "empunit[]": { required: true },
                    "tr_emp_des[]": { required: true },
                    "tr_emp_ids[]": { required: true }
                });

                Object.assign(messages, {
                    tr_conducted_by: {
                        required: "{{ __('training.val_enter_faculty_name') }}",
                        minlength: "{{ __('training.val_min_3_chars') }}"
                    },
                    tr_title: {
                        required: "{{ __('training.val_enter_induction_title') }}",
                        minlength: "{{ __('training.val_min_3_chars') }}"
                    },
                    start_date: { required: "{{ __('training.val_select_start_date') }}" },
                    end_date: { required: "{{ __('training.val_select_end_date') }}" },
                    start_time: { required: "{{ __('training.val_select_start_time') }}" },
                    end_time: {
                        required: "{{ __('training.val_select_end_time') }}",
                        greaterThanStartTime: "{{ __('training.val_end_time_greater') }}"
                    },
                    tr_venue_desc: {
                        required: "{{ __('training.val_enter_venue') }}",
                        minlength: "{{ __('training.val_min_3_chars') }}"
                    },
                    "empunit[]": "{{ __('training.val_select_unit_one') }}",
                    "tr_emp_des[]": "{{ __('training.val_select_designation_one') }}",
                    "tr_emp_ids[]": "{{ __('training.val_select_employee_one') }}"
                });
            }

            validator.settings.rules = rules;
            validator.settings.messages = messages;

            if (!isDraft) {
                $('input[name^="tr_name"]').each(function() {
                    $(this).rules("add", { required: true, minlength: 3 });
                });
                $('input[name^="signatureUploaded"]').each(function() {
                    $(this).rules("remove");
                    $(this).rules("add", {
                        required: !isDraft,
                        imageExtension: true,
                        messages: { required: "{{ __('training.val_signature_required') }}" }
                    });
                });
            }
        }

        $("#drafted").on("click", function(e) {
            e.preventDefault();
            initializeValidation(true);
            if ($("#hseadd").valid()) {
                $("#action_type").val(0);
                showSwal(this, document.getElementById('hseadd'));
            }
        });

        $(".submit-buttons").on("click", function(e) {
            e.preventDefault();
            initializeValidation(false);
            if ($("#hseadd").valid()) {
                $("#action_type").val(1);
                showSwal(this, document.getElementById('hseadd'));
            }
        });
    });
</script>
@endpush