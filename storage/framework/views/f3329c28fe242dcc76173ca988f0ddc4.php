<?php $__env->startSection('title', 'Add Schedule'); ?>
<?php $__env->startSection('pageurl', admin_url('machinary/schedule')); ?>
<?php $__env->startSection('content'); ?>
    <div class="main-content app-content">
        <div class="container-fluid main-content">
            <!--breadcrumb-->
            <div class="card page-breadcrumb d-none d-sm-flex p-2 mb-3">
                <div class="">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 p-0">
                            <li class="breadcrumb-item">
                                <a href="<?php echo e(admin_url('home')); ?>"><i class="bx bx-home-alt"></i></a>
                            </li>
                            <li class="breadcrumb-item" aria-current="page">Machinery Management</li>
                            <li class="breadcrumb-item" aria-current="page"><a href="<?php echo e(admin_url('machinary/schedule')); ?>"
                                    class="">Schedule List</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Schedule Add</li>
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
                                            <h5 class="card-title">Add Schedule</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <?php if (isset($component)) { $__componentOriginalac7f69088198ba705a69e62a8d0c30a0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalac7f69088198ba705a69e62a8d0c30a0 = $attributes; } ?>
<?php $component = App\View\Components\ButtonBack::resolve(['href' => ''.e(admin_url('machinary/schedule')).''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button-back'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\ButtonBack::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalac7f69088198ba705a69e62a8d0c30a0)): ?>
<?php $attributes = $__attributesOriginalac7f69088198ba705a69e62a8d0c30a0; ?>
<?php unset($__attributesOriginalac7f69088198ba705a69e62a8d0c30a0); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalac7f69088198ba705a69e62a8d0c30a0)): ?>
<?php $component = $__componentOriginalac7f69088198ba705a69e62a8d0c30a0; ?>
<?php unset($__componentOriginalac7f69088198ba705a69e62a8d0c30a0); ?>
<?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                                <hr />

                                <div class="card">
                                    <div class="card-body">
                                        <div class="basic-form">
                                            <form method="POST" id="schedule_form"
                                                action="<?php echo e(admin_url('machinary/schedule/add/submit')); ?>"enctype="multipart/form-data">
                                                <?php echo csrf_field(); ?>

                                                <div>
                                                    <div class="row g-3 border rounded m-2 my-2 p-2 pb-4">
                                                        <label for="" class="fw-bold p-2 bg-primary"
                                                            style="color:white; font-size:18px;"
                                                            id="card-header-box">Schedule List Detail</label>
                                                             <div class="col-md-4">
                                                            <div class="form-group form-input">
                                                                <label class="form-label">Schedule ID</label>
                                                                <input type="text" readonly name="schedule_id"
                                                                    id='schedule_id' class="form-control"
                                                                    value="<?php echo e($scheduleuniq); ?>">
                                                            </div>
                                                            <input type="hidden" name="reported_by" id="reported_by"
                                                                value="<?php echo e($user_id); ?>">
                                                            <input type="hidden" name="unique_id" id="unique_id"
                                                            value="<?php echo e($scheduleuniq); ?>">
                                                        </div>

                                                        <div class="col-md-4">
                                                            <div class="form-group form-input ">
                                                                <label class="form-label require">Machine Name</label>
                                                                 <select name="machine_name" id="machine_name"
                                                                    class=" form-control select2" style="width: 100%">
                                                                    <option value="">
                                                                        Select Machine Name</option>
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $MachineList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $machine): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                        <option value="<?php echo e(encryptId($machine->id)); ?>">
                                                                            <?php echo e($machine->machine_name); ?></option>
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                                </select>
                                                            </div>
                                                        </div>
                                                         <div class="col-md-4">
                                                            <div class="form-group form-input ">
                                                                <label class="form-label">Maintenance Type</label>
                                                                 <select name="maintenance_type" id="maintenance_type"
                                                                    class=" form-control select2" style="width: 100%">
                                                                    <option value="">
                                                                        Select Maintenance Type</option>
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $MantenacetypeList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                        <option value="<?php echo e(encryptId($type->id)); ?>">
                                                                            <?php echo e($type->maintenance_type); ?></option>
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                                </select>
                                                            </div>
                                                        </div>
                                                         <div class="col-md-4 form-input">
                                                            <label class="form-label">Maintenance Date</label>
                                                            <input type="text" name="maintenance_date" id="maintenance_date"
                                                                class="form-control">
                                                            <span class="text-danger other_cert_start_date_error"
                                                                style="font-size: 12px;"></span>
                                                        </div>
                                                         <div class="col-md-4">
                                                            <div class="form-group form-input ">
                                                                <label class="form-label require">Engineer Name </label>
                                                                 <select name="engineer_name" id="engineer_name"
                                                                    class=" form-control select2" style="width: 100%">
                                                                    <option value="">
                                                                        Select Maintenance Type</option>
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $EmployeeList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $emp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                        <option value="<?php echo e(encryptId($emp->user_id)); ?>">
                                                                            <?php echo e($emp->emp_name); ?></option>
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                                </select>
                                                            </div>
                                                        </div>
                                                         <div class="col-md-4">
                                                            <div class="form-group form-input">
                                                                <label class="form-label ">Alert Before</label>
                                                                <select name="alert_before" id="alert_before"
                                                                    class=" form-control select2" style="width: 100%">
                                                                    <option value=""> Select</option>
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
                                                                <label class="form-label ">Alert Before Type</label>
                                                                <select name="alert_before_type" id="alert_before_type"
                                                                    class=" form-control select2" style="width: 100%">
                                                                    <option value=""> Select Type</option>
                                                                    <option value="1">Days</option>
                                                                    <option value="2">Week</option>
                                                                    <option value="3">Month</option>
                                                                    <option value="4">Year</option>

                                                                </select>
                                                                <span class="text-danger alert_before_type_error"
                                                                    style="font-size: 12px;"></span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group form-input">
                                                                <label class="form-label ">Alert Interval</label>
                                                                <select name="alert_interval" id="alert_interval"
                                                                    class=" form-control select2" style="width: 100%">
                                                                    <option value=""> Select</option>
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
                                                                <label class="form-label ">Alert Interval Type</label>
                                                                <select name="alert_interval_type" id="alert_interval_type"
                                                                    class=" form-control select2" style="width: 100%">
                                                                    <option value=""> Select Type</option>
                                                                    <option value="1">Days</option>
                                                                    <option value="2">Week</option>
                                                                    <option value="3">Month</option>
                                                                    <option value="4">Year</option>
                                                                </select>
                                                                <span class="text-danger alert_interval_type_error"
                                                                    style="font-size: 12px;"></span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group form-input">
                                                                <label class="form-label require ">Alert Format</label>
                                                                <select name="alert_format" id="alert_format"
                                                                    class=" form-control select2" style="width: 100%">
                                                                    <option value=""> Select Type</option>
                                                                    <option value="1">Email</option>
                                                                    <option value="2">SMS</option>
                                                                </select>
                                                                <span class="text-danger alert_format_error"
                                                                    style="font-size: 12px;"></span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-12 form-input">
                                                            <label class="form-label">Description</label>
                                                            <textarea name="schedule_desc" id="schedule_desc" ckedit="ckeditor"></textarea>
                                                        </div>
                                                    </div>
                                                </div>
                                                <hr>
                                                <div class="submit-button" style="text-align: right;">
                                                    <?php if (isset($component)) { $__componentOriginalb2263bb965631cc0b581535af1f1cd26 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb2263bb965631cc0b581535af1f1cd26 = $attributes; } ?>
<?php $component = App\View\Components\ButtonSubmit::resolve(['class' => 'submit'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button-submit'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\ButtonSubmit::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalb2263bb965631cc0b581535af1f1cd26)): ?>
<?php $attributes = $__attributesOriginalb2263bb965631cc0b581535af1f1cd26; ?>
<?php unset($__attributesOriginalb2263bb965631cc0b581535af1f1cd26); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalb2263bb965631cc0b581535af1f1cd26)): ?>
<?php $component = $__componentOriginalb2263bb965631cc0b581535af1f1cd26; ?>
<?php unset($__componentOriginalb2263bb965631cc0b581535af1f1cd26); ?>
<?php endif; ?>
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
<?php $__env->stopSection(); ?>
<?php $__env->startPush('script'); ?>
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

    $('#alert_before').html('<option value="">Select</option>').prop('disabled', true);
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
    let html = '<option value="">Select</option>';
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
        machine_name: "Machine Name is required",
        engineer_name: "Engineer Name is required",
        maintenance_date: "Maintenance Date is required",
        alert_format: "Alert Format is required"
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




<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\machinery_management\schedule\add.blade.php ENDPATH**/ ?>