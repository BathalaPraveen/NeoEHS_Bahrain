@extends('admin.layouts.layout')
@section('title', 'Edit Schedule')
@section('pageurl', admin_url('machinary/schedule'))
@section('content')

    <div class="main-content app-content">
        <div class="container-fluid main-content">

            <!-- Breadcrumb -->
            <div class="card page-breadcrumb d-none d-sm-flex p-2 mb-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item">
                            <a href="{{ admin_url('home') }}"><i class="bx bx-home-alt"></i></a>
                        </li>
                        <li class="breadcrumb-item">Machinery Management</li>
                        <li class="breadcrumb-item">
                            <a href="{{ admin_url('machinary/schedule') }}">Schedule List</a>
                        </li>
                        <li class="breadcrumb-item active">Edit Schedule</li>
                    </ol>
                </nav>
            </div>

            <div class="row">
                <div class="col">
                    <div class="card mainCard">
                        <div class="card border-top border-0 border-4 border-primary">
                            <div class="card-body">

                                <div class="card-header d-flex">
                                    <h5 class="card-title">Edit Schedule</h5>
                                    <div class="ms-auto">
                                        <x-button-back href="{{ admin_url('machinary/schedule') }}" />
                                    </div>
                                </div>
                                <hr>

                                <form method="POST" id="schedule_form"action="{{ admin_url('machinary/schedule/update') }}"enctype="multipart/form-data">
                                    @csrf

                                    <div class="row g-3 border rounded m-2 p-3">

                                        <!-- Schedule ID -->
                                        <div class="col-md-4">
                                            <label class="form-label">Schedule ID</label>
                                            <input type="text" readonly class="form-control"
                                                value="{{ $scheduledata->schedule_un_id }}">
                                        </div>

                                        <input type="hidden" name="reported_by" value="{{ $user_id }}">
                                        <input type="hidden" name="main_id" value="{{ $scheduledata->id }}">
                                        <input type="hidden" name="schedule_un_id" value="{{ $scheduledata->schedule_un_id }}">

                                        <!-- Machine -->
                                        <div class="col-md-4">
                                            <label class="form-label require">Machine Name</label>
                                            <select name="machine_name" class="form-control select2">
                                                <option value="">Select</option>
                                                @foreach ($MachineList as $m)
                                                    <option value="{{ encryptId($m->id) }}"
                                                        {{ $scheduledata->machine_name == $m->id ? 'selected' : '' }}>
                                                        {{ $m->machine_name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <!-- Maintenance Type -->
                                        <div class="col-md-4">
                                            <label class="form-label">Maintenance Type</label>
                                            <select name="maintenance_type" class="form-control select2">
                                                <option value="">Select</option>
                                                @foreach ($MantenacetypeList as $t)
                                                    <option value="{{ encryptId($t->id) }}"
                                                        {{ $scheduledata->maintenance_type == $t->id ? 'selected' : '' }}>
                                                        {{ $t->maintenance_type }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <!-- Maintenance Date -->
                                        <div class="col-md-4">
                                            <label class="form-label">Maintenance Date</label>
                                            <input type="text" name="maintenance_date" id="maintenance_date"
                                                class="form-control">
                                        </div>

                                        <!-- Engineer -->
                                        <div class="col-md-4">
                                            <label class="form-label require">Engineer Name</label>
                                            <select name="engineer_name" class="form-control select2">
                                                <option value="">Select</option>
                                                @foreach ($EmployeeList as $e)
                                                    <option value="{{ $e->user_id}}"
                                                        {{ $scheduledata->engineer_name == $e->user_id ? 'selected' : '' }}>
                                                        {{ $e->emp_name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <!-- Alert Before -->
                                        <div class="col-md-4">
                                            <label class="form-label">Alert Before</label>
                                            <select id="alert_before" name="alert_before"
                                                class="form-control select2"></select>
                                        </div>

                                        <!-- Alert Before Type -->
                                        <div class="col-md-4">
                                            <label class="form-label">Alert Before Type</label>
                                            <select id="alert_before_type" name="alert_before_type"
                                                class="form-control select2">
                                                <option value="">Select</option>
                                                <option value="1">Days</option>
                                                <option value="2">Week</option>
                                                <option value="3">Month</option>
                                                <option value="4">Year</option>
                                            </select>
                                        </div>

                                        <!-- Alert Interval -->
                                        <div class="col-md-4">
                                            <label class="form-label">Alert Interval</label>
                                            <select id="alert_interval" name="alert_interval" class="form-control select2">
                                                <option value="">Select</option>
                                                @for ($i = 1; $i <= 10; $i++)
                                                    <option value="{{ $i }}">{{ $i }}</option>
                                                @endfor
                                            </select>
                                        </div>

                                        <!-- Alert Interval Type -->
                                        <div class="col-md-4">
                                            <label class="form-label">Alert Interval Type</label>
                                            <select id="alert_interval_type" name="alert_interval_type"
                                                class="form-control select2">
                                                <option value="">Select</option>
                                                <option value="1">Days</option>
                                                <option value="2">Week</option>
                                                <option value="3">Month</option>
                                                <option value="4">Year</option>
                                            </select>
                                        </div>

                                        <!-- Alert Format -->
                                        <div class="col-md-4">
                                            <label class="form-label require">Alert Format</label>
                                            <select id="alert_format" name="alert_format" class="form-control select2">
                                                <option value="">Select</option>
                                                <option value="1"
                                                    {{ $scheduledata->alert_format == 1 ? 'selected' : '' }}>Email</option>
                                                <option value="2"
                                                    {{ $scheduledata->alert_format == 2 ? 'selected' : '' }}>SMS</option>
                                            </select>
                                        </div>

                                        <!-- Description -->
                                        <div class="col-md-12">
                                            <label>Description</label>
                                            <textarea name="schedule_desc" id="schedule_desc">
                                                {!! $scheduledata->schedule_desc !!}
                                            </textarea>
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
@stop
@push('script')
    <script>
        const EDIT_DATA = @json($scheduledata);
    </script>

  <script type="text/javascript" nonce="projectcab">

/* ================= CKEDITOR ================= */
CKEDITOR.replace('schedule_desc', {
    toolbar: [
        { name:'basicstyles', items:['Bold','Italic','Underline'] },
        { name:'paragraph', items:['NumberedList','BulletedList'] },
        { name:'colors', items:['TextColor'] }
    ]
});

/* ================= GLOBAL ================= */
let GLOBAL_DIFF_DAYS = 0;

/* ================= HELPERS ================= */
function getDateDiffInDays(fromDate, toDate){
    return Math.floor((new Date(toDate) - new Date(fromDate)) / 86400000);
}
function getDaysForType(t){
    return {1:1,2:7,3:30,4:365}[t] || 0;
}
function reinitSelect2(id){
    if($(id).hasClass('select2-hidden-accessible')){
        $(id).select2('destroy');
    }
    $(id).select2({ width:'100%' });
}

/* ================= RESET ================= */
function hardResetAlerts(){
    $('#alert_before').html('<option value="">Select</option>').prop('disabled',true);
    $('#alert_before_type,#alert_interval,#alert_interval_type')
        .val('').prop('disabled',true);

    reinitSelect2('#alert_before');
    reinitSelect2('#alert_before_type');
    reinitSelect2('#alert_interval');
    reinitSelect2('#alert_interval_type');
}

/* ================= BUILD ALERT BEFORE ================= */
function buildAlertBefore(maxDays){
    let html = '<option value="">Select</option>';
    for(let i=1;i<=10;i++){
        if(i <= maxDays) html += `<option value="${i}">${i}</option>`;
    }
    $('#alert_before').html(html).prop('disabled',false);
    reinitSelect2('#alert_before');
}

/* ================= BUILD ALERT INTERVAL ================= */
function buildAlertInterval(){

    let before     = parseInt($('#alert_before').val());
    let beforeType = $('#alert_before_type').val();
    if(!before || !beforeType) return;

    let totalDays = before * getDaysForType(beforeType);

    $('#alert_interval option').each(function(){
        let v = parseInt($(this).val());
        if(!v) return;

        // ✅ interval in DAYS must be LESS than totalDays
        $(this).prop('disabled', v >= totalDays);
    });

    $('#alert_interval').prop('disabled', false);
    reinitSelect2('#alert_interval');

    // 🔒 Interval Type → DAYS ONLY
    $('#alert_interval_type option').each(function(){
        let v = $(this).val();
        if(!v) return;
        $(this).prop('disabled', v !== '1');
    });

    $('#alert_interval_type').prop('disabled', false);
    reinitSelect2('#alert_interval_type');
}

/* ================= ON LOAD ================= */
$(document).ready(function(){

    $('.select2').select2({ width:'100%' });
    hardResetAlerts();

    $('#maintenance_date').datepicker({
        autoclose:true,
        format:'dd-mm-yyyy',
        todayHighlight:true
    });

    /* ===== EDIT PREFILL ===== */
    if(typeof EDIT_DATA !== 'undefined'){

        let d = EDIT_DATA.maintenance_date.split('-');
        let formatted = `${d[2]}-${d[1]}-${d[0]}`;
        $('#maintenance_date').val(formatted);

        let today = new Date().toISOString().split('T')[0];
        GLOBAL_DIFF_DAYS = getDateDiffInDays(today, EDIT_DATA.maintenance_date);

        buildAlertBefore(GLOBAL_DIFF_DAYS);

        setTimeout(() => {

            $('#alert_before').val(String(EDIT_DATA.alert_before)).trigger('change');

            $('#alert_before_type')
                .prop('disabled',false)
                .val(String(EDIT_DATA.alert_before_type))
                .trigger('change');

            $('#alert_interval')
                .val(String(EDIT_DATA.alert_interval))
                .prop('disabled',false)
                .trigger('change');

            $('#alert_interval_type')
                .val('1') // ALWAYS DAYS
                .prop('disabled',false)
                .trigger('change');

        }, 200);
    }
});

/* ================= DATE CHANGE ================= */
$('#maintenance_date').on('change',function(){

    hardResetAlerts();

    let val = $(this).val();
    if(!val) return;

    let p = val.split('-');
    let date = `${p[2]}-${p[1]}-${p[0]}`;
    let today = new Date().toISOString().split('T')[0];

    GLOBAL_DIFF_DAYS = getDateDiffInDays(today,date);
    if(GLOBAL_DIFF_DAYS < 1){
        $(this).val('');
        return;
    }

    buildAlertBefore(GLOBAL_DIFF_DAYS);
});

/* ================= ALERT BEFORE ================= */
$('#alert_before').on('change',function(){

    $('#alert_before_type,#alert_interval,#alert_interval_type')
        .val('').prop('disabled',true);

    let before = parseInt($(this).val());
    if(!before) return;

    $('#alert_before_type').prop('disabled',false);

    $('#alert_before_type option').each(function(){
        let t = $(this).val();
        if(!t) return;
        $(this).prop('disabled', (before * getDaysForType(t)) > GLOBAL_DIFF_DAYS);
    });

    reinitSelect2('#alert_before_type');
});

/* ================= ALERT BEFORE TYPE ================= */
$('#alert_before_type').on('change',function(){

    $('#alert_interval,#alert_interval_type')
        .val('').prop('disabled',true);

    let before = parseInt($('#alert_before').val());
    let type   = $(this).val();
    if(!before || !type) return;

    buildAlertInterval();
});

/* ================= FORM VALIDATION ================= */
$('#schedule_form').validate({
    rules:{
        machine_name:{ required:true },
        engineer_name:{ required:true },
        maintenance_date:{ required:true },
        alert_format:{ required:true }
    },
    messages:{
        machine_name:"Machine Name is required",
        engineer_name:"Engineer Name is required",
        maintenance_date:"Maintenance Date is required",
        alert_format:"Alert Format is required"
    },
    errorElement:'span',
    errorPlacement:function(error,element){
        error.addClass('invalid-feedback');
        element.closest('.form-input').append(error);
    },
    highlight:function(element){ $(element).addClass('is-invalid'); },
    unhighlight:function(element){ $(element).removeClass('is-invalid'); }
});

</script>

@endpush
