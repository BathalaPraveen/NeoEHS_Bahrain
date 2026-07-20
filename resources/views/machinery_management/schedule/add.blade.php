@extends('admin.layouts.layout')
@section('title', __('machinery.add_schedule'))
@section('pageurl', admin_url('machinary/schedule'))
@section('content')
    <div class="main-content app-content">
        <div class="container-fluid main-content">
            <!--breadcrumb-->
            <div class="card page-breadcrumb d-none d-sm-flex p-2 mb-3">
                <div class="">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 p-0">
                            <li class="breadcrumb-item">
                                <a href="{{ admin_url('home') }}"><i class="bx bx-home-alt"></i></a>
                            </li>
                            <li class="breadcrumb-item" aria-current="page">{{ __('machinery.machinery_management') }}</li>
                            <li class="breadcrumb-item" aria-current="page"><a href="{{ admin_url('machinary/schedule') }}"
                                    class="">{{ __('machinery.schedule_list') }}</a></li>
                            <li class="breadcrumb-item active" aria-current="page">{{ __('machinery.schedule_add') }}</li>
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
                                            <h5 class="card-title">{{ __('machinery.add_schedule') }}</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <x-button-back href="{{ admin_url('machinary/schedule') }}"></x-button-back>
                                        </div>
                                    </div>
                                </div>
                                <hr />

                                <div class="card">
                                    <div class="card-body">
                                        <div class="basic-form">
                                            <form method="POST" id="schedule_form"
                                                action="{{ admin_url('machinary/schedule/add/submit') }}"enctype="multipart/form-data">
                                                @csrf

                                                <div>
                                                    <div class="row g-3 border rounded m-2 my-2 p-2 pb-4">
                                                        <label for="" class="fw-bold p-2 bg-primary"
                                                            style="color:white; font-size:18px;"
                                                            id="card-header-box">{{ __('machinery.schedule_list_detail') }}</label>
                                                             <div class="col-md-4">
                                                            <div class="form-group form-input">
                                                                <label class="form-label">{{ __('machinery.schedule_id') }}</label>
                                                                <input type="text" readonly name="schedule_id"
                                                                    id='schedule_id' class="form-control"
                                                                    value="{{ $scheduleuniq }}">
                                                            </div>
                                                            <input type="hidden" name="reported_by" id="reported_by"
                                                                value="{{ $user_id }}">
                                                            <input type="hidden" name="unique_id" id="unique_id"
                                                            value="{{ $scheduleuniq }}">
                                                        </div>

                                                        <div class="col-md-4">
                                                            <div class="form-group form-input ">
                                                                <label class="form-label require">{{ __('machinery.machine_name') }}</label>
                                                                 <select name="machine_name" id="machine_name"
                                                                    class=" form-control select2" style="width: 100%">
                                                                    <option value="">
                                                                        {{ __('machinery.select_machine_name') }}</option>
                                                                    @foreach ($MachineList as $machine)
                                                                        <option value="{{ encryptId($machine->id) }}">
                                                                            {{ $machine->machine_name }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>
                                                         <div class="col-md-4">
                                                            <div class="form-group form-input ">
                                                                <label class="form-label">{{ __('machinery.maintenance_type') }}</label>
                                                                 <select name="maintenance_type" id="maintenance_type"
                                                                    class=" form-control select2" style="width: 100%">
                                                                    <option value="">
                                                                        {{ __('machinery.select_maintenance_type') }}</option>
                                                                    @foreach ($MantenacetypeList as $type)
                                                                        <option value="{{ encryptId($type->id) }}">
                                                                            {{ $type->maintenance_type }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>
                                                         <div class="col-md-4 form-input">
                                                            <label class="form-label">{{ __('machinery.maintenance_date') }}</label>
                                                            <input type="text" name="maintenance_date" id="maintenance_date"
                                                                class="form-control">
                                                            <span class="text-danger other_cert_start_date_error"
                                                                style="font-size: 12px;"></span>
                                                        </div>
                                                         <div class="col-md-4">
                                                            <div class="form-group form-input ">
                                                                <label class="form-label require">{{ __('machinery.engineer_name') }} </label>
                                                                 <select name="engineer_name" id="engineer_name"
                                                                    class=" form-control select2" style="width: 100%">
                                                                    <option value="">
                                                                        {{ __('machinery.select_maintenance_type') }}</option>
                                                                    @foreach ($EmployeeList as $emp)
                                                                        <option value="{{ encryptId($emp->user_id) }}">
                                                                            {{ $emp->emp_name }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>
                                                         <div class="col-md-4">
                                                            <div class="form-group form-input">
                                                                <label class="form-label ">{{ __('machinery.alert_before') }}</label>
                                                                <select name="alert_before" id="alert_before"
                                                                    class=" form-control select2" style="width: 100%">
                                                                    <option value=""> {{ __('common.select') }}</option>
                                                                    <option value="1">1</option>
                                                                    <option value="2">2</option>
                                                                    <option value="3">3</option>
                                                                    <option value="4">4</option>
                                                                    <option value="5">5</option>
                                                                    <option value="6">6</option>
                                                                    <option value="7">7</option>
                                                                    <option value="8">8</option>
                                                                    <option value="9">9</option>
                                                                    <option value="10">10</option>

                                                                </select>
                                                                <span class="text-danger alert_before_error"
                                                                    style="font-size: 12px;"></span>
                                                            </div>
                                                        </div>


                                                        <div class="col-md-4">
                                                            <div class="form-group form-input">
                                                                <label class="form-label ">{{ __('machinery.alert_before_type') }}</label>
                                                                <select name="alert_before_type" id="alert_before_type"
                                                                    class=" form-control select2" style="width: 100%">
                                                                    <option value=""> {{ __('machinery.select_type') }}</option>
                                                                    <option value="1">{{ __('machinery.days') }}</option>
                                                                    <option value="2">{{ __('machinery.week') }}</option>
                                                                    <option value="3">{{ __('machinery.month') }}</option>
                                                                    <option value="4">{{ __('machinery.year') }}</option>

                                                                </select>
                                                                <span class="text-danger alert_before_type_error"
                                                                    style="font-size: 12px;"></span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group form-input">
                                                                <label class="form-label ">{{ __('machinery.alert_interval') }}</label>
                                                                <select name="alert_interval" id="alert_interval"
                                                                    class=" form-control select2" style="width: 100%">
                                                                    <option value=""> {{ __('common.select') }}</option>
                                                                    <option value="1">1</option>
                                                                    <option value="2">2</option>
                                                                    <option value="3">3</option>
                                                                    <option value="4">4</option>
                                                                    <option value="5">5</option>
                                                                    <option value="6">6</option>
                                                                    <option value="7">7</option>
                                                                    <option value="8">8</option>
                                                                    <option value="9">9</option>
                                                                    <option value="10">10</option>
                                                                </select>
                                                                <span class="text-danger alert_interval_error"
                                                                    style="font-size: 12px;"></span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group form-input">
                                                                <label class="form-label ">{{ __('machinery.alert_interval_type') }}</label>
                                                                <select name="alert_interval_type" id="alert_interval_type"
                                                                    class=" form-control select2" style="width: 100%">
                                                                    <option value=""> {{ __('machinery.select_type') }}</option>
                                                                    <option value="1">{{ __('machinery.days') }}</option>
                                                                    <option value="2">{{ __('machinery.week') }}</option>
                                                                    <option value="3">{{ __('machinery.month') }}</option>
                                                                    <option value="4">{{ __('machinery.year') }}</option>
                                                                </select>
                                                                <span class="text-danger alert_interval_type_error"
                                                                    style="font-size: 12px;"></span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group form-input">
                                                                <label class="form-label require ">{{ __('machinery.alert_format') }}</label>
                                                                <select name="alert_format" id="alert_format"
                                                                    class=" form-control select2" style="width: 100%">
                                                                    <option value=""> {{ __('machinery.select_type') }}</option>
                                                                    <option value="1">{{ __('common.email') }}</option>
                                                                    <option value="2">{{ __('machinery.sms') }}</option>
                                                                </select>
                                                                <span class="text-danger alert_format_error"
                                                                    style="font-size: 12px;"></span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-12 form-input">
                                                            <label class="form-label">{{ __('common.description') }}</label>
                                                            <textarea name="schedule_desc" id="schedule_desc" ckedit="ckeditor"></textarea>
                                                        </div>
                                                    </div>
                                                </div>
                                                <hr>
                                                <div class="submit-button" style="text-align: center;">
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
            </div>
        </div>
    </div>
    </div>
@stop
@push('script')
<script type="text/javascript" nonce="projectcab">

/* ================= CKEDITOR ================= */
CKEDITOR.replace('schedule_desc', {
    toolbar: [
        { name: 'basicstyles', items: ['Bold','Italic','Underline'] },
        { name: 'paragraph', items: ['NumberedList','BulletedList'] },
        { name: 'colors', items: ['TextColor'] }
    ]
});

/* ================= GLOBAL ================= */
let GLOBAL_DIFF_DAYS = 0;

/* ================= HELPERS ================= */
function getDateDiffInDays(fromDate, toDate) {
    return Math.floor((new Date(toDate) - new Date(fromDate)) / 86400000);
}

function getDaysForType(type) {
    return { '1':1, '2':7, '3':30, '4':365 }[type] || 0;
}

function reinitSelect2(id) {
    if ($(id).hasClass('select2-hidden-accessible')) {
        $(id).select2('destroy');
    }
    $(id).select2({ width:'100%' });
}

/* ================= RESET ================= */
function resetAlerts() {

    $('#alert_before').html('<option value="">{{ __("common.select") }}</option>').prop('disabled', true);
    $('#alert_before_type').val('').prop('disabled', true);
    $('#alert_interval').val('').prop('disabled', true);
    $('#alert_interval_type').val('').prop('disabled', true);

    reinitSelect2('#alert_before');
    reinitSelect2('#alert_before_type');
    reinitSelect2('#alert_interval');
    reinitSelect2('#alert_interval_type');
}

/* ================= BUILD ALERT BEFORE ================= */
function buildAlertBefore(maxDays) {
let html = '<option value="">{{ __("common.select") }}</option>';
    for (let i = 1; i <= 10; i++) {
        if (i <= maxDays) html += `<option value="${i}">${i}</option>`;
    }
    $('#alert_before').html(html).prop('disabled', false);
    reinitSelect2('#alert_before');
}

/* ================= BUILD ALERT INTERVAL ================= */
function buildAlertInterval() {

    let before = parseInt($('#alert_before').val());
    let beforeType = $('#alert_before_type').val();
    if (!before || !beforeType) return;

    let totalDays = before * getDaysForType(beforeType);

    $('#alert_interval option').each(function () {
        let v = parseInt($(this).val());
        if (!v) return;

        let intervalDays = v * 1; // interval is always DAYS
        $(this).prop('disabled', intervalDays >= totalDays);
    });

    $('#alert_interval').prop('disabled', false);
    reinitSelect2('#alert_interval');
}

/* ================= ON LOAD ================= */
$(document).ready(function () {

    $('.select2').select2({ width:'100%' });
    resetAlerts();

    $('#maintenance_date').datepicker({
        autoclose: true,
        format: 'dd-mm-yyyy',
        todayHighlight: true
    });
});

/* ================= DATE CHANGE ================= */
$('#maintenance_date').on('change', function () {

    resetAlerts();

    let val = $(this).val();
    if (!val) return;

    let p = val.split('-');
    let maintenanceDate = `${p[2]}-${p[1]}-${p[0]}`;
    let today = new Date().toISOString().split('T')[0];

    GLOBAL_DIFF_DAYS = getDateDiffInDays(today, maintenanceDate);

    if (GLOBAL_DIFF_DAYS < 1) {
        $(this).val('');
        return;
    }

    buildAlertBefore(GLOBAL_DIFF_DAYS);
});

/* ================= ALERT BEFORE ================= */
$('#alert_before').on('change', function () {

    $('#alert_before_type,#alert_interval,#alert_interval_type')
        .val('').prop('disabled', true);

    let before = parseInt($(this).val());
    if (!before) return;

    $('#alert_before_type').prop('disabled', false);

    $('#alert_before_type option').each(function () {
        let t = $(this).val();
        if (!t) return;
        let days = before * getDaysForType(t);
        $(this).prop('disabled', days > GLOBAL_DIFF_DAYS);
    });

    reinitSelect2('#alert_before_type');
});

/* ================= ALERT BEFORE TYPE ================= */
$('#alert_before_type').on('change', function () {

    $('#alert_interval,#alert_interval_type')
        .val('').prop('disabled', true);

    let before = parseInt($('#alert_before').val());
    let type = $(this).val();
    if (!before || !type) return;

    buildAlertInterval();

    // 🔒 Interval type → ONLY DAYS
    $('#alert_interval_type option').each(function () {
        let v = $(this).val();
        if (!v) return;
        $(this).prop('disabled', v !== '1');
    });

    $('#alert_interval_type').prop('disabled', false);
    reinitSelect2('#alert_interval_type');
});

/* ================= ALERT INTERVAL ================= */
$('#alert_interval').on('change', function () {

    let interval = parseInt($(this).val());
    if (!interval) return;

    $('#alert_interval_type').prop('disabled', false);

    $('#alert_interval_type option').each(function () {
        let v = $(this).val();
        if (!v) return;
        $(this).prop('disabled', v !== '1');
    });

    reinitSelect2('#alert_interval_type');
});

/* ================= FORM VALIDATION ================= */
$('#schedule_form').validate({
    rules: {
        machine_name: { required:true },
        engineer_name: { required:true },
        maintenance_date: { required:true },
        alert_format: { required:true }
    },
   messages: {
    machine_name: "{{ __('machinery.machine_name_required_js') }}",
    engineer_name: "{{ __('machinery.engineer_name_required_js') }}",
    maintenance_date: "{{ __('machinery.maintenance_date_required_js') }}",
    alert_format: "{{ __('machinery.alert_format_required_js') }}"
},
    errorElement: 'span',
    errorPlacement: function (error, element) {
        error.addClass('invalid-feedback');
        element.closest('.form-input').append(error);
    },
    highlight: function (element) {
        $(element).addClass('is-invalid');
    },
    unhighlight: function (element) {
        $(element).removeClass('is-invalid');
    }
});

</script>
@endpush