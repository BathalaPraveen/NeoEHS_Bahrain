<?php $__env->startSection('title', 'Add Tool Box Talk Metting'); ?>
<?php $__env->startSection('pageurl', admin_url('trng/tool/list')); ?>
<?php $__env->startSection('content'); ?>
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
<?php $__env->startPush('style'); ?>
<style>
    .require::after {
        content: ' *';
        color: red;
    }
</style>
<?php $__env->stopPush(); ?>
<div class="main-content app-content">
    <div class="container-fluid">
        <!--breadcrumb-->
        <div class="card page-breadcrumb d-none d-sm-flex p-2 mb-3">
            <div class="">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item">
                            <a href="<?php echo e(admin_url('home')); ?>"><i class="bx bx-home-alt"></i></a>
                        </li>
                        <li class="breadcrumb-item" aria-current="page">Training Management</li>
                        <li class="breadcrumb-item" aria-current="page">Tool Box Talk Metting</li>
                        <li class="breadcrumb-item active" aria-current="page">Add Tool Box Talk Metting</li>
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
                                        <h5 class="card-title">Add Tool Box Talk Metting</h5>
                                    </div>
                                    <div class="ms-auto">
                                        <?php if (isset($component)) { $__componentOriginalac7f69088198ba705a69e62a8d0c30a0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalac7f69088198ba705a69e62a8d0c30a0 = $attributes; } ?>
<?php $component = App\View\Components\ButtonBack::resolve(['href' => ''.e(admin_url('trng/tool/list')).''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                            <form id="trainingadd" novalidate method="POST" action="<?php echo e(admin_url('trng/tool/add/submit')); ?>" autocomplete="off" enctype="multipart/form-data" novalidate>

                                <div class="p-4 border rounded">
                                    <?php echo csrf_field(); ?>
                                    <div class="row g-3">


                                        <div class="container-bg">
                                            <h5>Reporter Details</h5>
                                        </div>



                                        <div class="col-md-4 form-input">
                                            <label class="form-label">Reporter</label>
                                            <input type="text" readonly name="tr_reporter" id='tr_reporter'
                                                class="form-control" value="<?php echo e($username); ?>">
                                        </div>


                                        <div class="col-md-4 form-input" style="display:none;">
                                            <label class="form-label">Reporter ID </label>
                                            <input type="text" readonly name="tr_reporter_id" id='tr_reporter_id'
                                                class="form-control" value="<?php echo e($user_id); ?>">
                                        </div>


                                        <div class="col-md-4 form-input" style="display:none;">
                                            <label class="form-label">Role ID </label>
                                            <input type="text" readonly name="tr_reporter_role_id"
                                                id='obs_reporter_id' class="form-control" value="<?php echo e($user->role); ?>">
                                        </div>


                                        <div class="col-md-4 form-input">
                                            <label class="form-label"><?php echo e(__('common.des_name')); ?></label>
                                            <input type="text" readonly name="DES_NAME" id='DES_NAME'
                                                class="form-control" value="<?php echo e($Designation); ?>">
                                        </div>
                                        <div class="col-md-4 form-input" style="display:none;">
                                            <label class="form-label">Position ID </label>
                                            <input type="text" readonly name="user_desgination_id"
                                                id='user_desgination_id' class="form-control"
                                                value="<?php echo e($user->designation_id); ?>">
                                        </div>


                                        <div class="col-md-4 form-input">
                                            <label class="form-label">Reported Date and Time</label>
                                            <input type="text" readonly name="tr_report_datetime" id='tr_report_datetime'
                                                class="form-control"
                                                value="<?php echo e(Displaydatetimeformat($currentDateTime)); ?>">
                                        </div>

                                    </div>

                                    <div class="row g-3" style="padding-top: 50px;">
                                        <div class="container-bg">
                                            <h5>Operating Management Details</h5>
                                        </div>

                                        <div class="col-md-4 form-input">
                                            <label class="form-label require"><?php echo e(__('common.company_name')); ?></label>
                                            <select name="cont_company" id="cont_company" class=" form-control select2"
                                                style="width: 100%">
                                                <option value=""><?php echo e(__('common.select_comp')); ?>

                                                </option>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $companyList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $company): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                <option value="<?php echo e(encryptId($company->id)); ?>">
                                                    <?php echo e($company->company_name); ?>

                                                </option>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                            </select>
                                            <span class="text-danger cont_company_error"
                                                style="font-size: 12px;"></span>
                                        </div>


                                        <div class="col-md-4 form-input">
                                            <label class="form-label require"><?php echo e(__('common.loc_name')); ?></label>
                                            <select name="cont_location" id="cont_location"
                                                class=" form-control select2" style="width: 100%">
                                                <option value=""><?php echo e(__('common.select_loc')); ?>

                                                </option>
                                            </select>
                                            <span class="text-danger cont_location_error"
                                                style="font-size: 12px;"></span>
                                        </div>


                                        <div class="col-md-4 form-input">
                                            <label class="form-label require"><?php echo e(__('common.unit_name')); ?></label>
                                            <select name="cont_unit" id="cont_unit" class=" form-control select2"
                                                style="width: 100%">
                                                <option value=""><?php echo e(__('common.select_unit')); ?>

                                                </option>
                                            </select>
                                            <span class="text-danger cont_unit_error" style="font-size: 12px;"></span>
                                        </div>


                                        <div class="col-md-4 form-input">
                                            <label class="form-label require"><?php echo e(__('common.dept_name')); ?></label>
                                            <select name="cont_dept" id="cont_dept" class=" form-control select2"
                                                style="width: 100%">
                                                <option value=""><?php echo e(__('common.select_dept')); ?>

                                                </option>
                                            </select>
                                            <span class="text-danger cont_dept_error" style="font-size: 12px;"></span>
                                        </div>
                                    </div>

                                    <div class="row g-3" style="padding-top: 50px;">
                                        <div class="container-bg">
                                            <h5>Meeting Details</h5>
                                        </div>

                                        <div class="col-md-4 form-input">
                                            <label class="form-label require">Meeting Title</label>
                                            <input
                                                type="text"
                                                name="tr_title"
                                                id="tr_title"
                                                class="form-control"
                                                placeholder="Enter Training Title">
                                        </div>
                                        <div class="col-md-4 form-input">
                                            <label class="form-label require">Faculty Name</label>
                                            <input
                                                type="text"
                                                name="tr_conducted_by"
                                                id="tr_conducted_by"
                                                class="form-control"
                                                placeholder="Enter Faculty Name">
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label require">Start Date</label>
                                                <input type="text" name="start_date"
                                                    id="start_date"
                                                    class="form-control start_date">
                                            </div>
                                        </div>

                                        <div class="col-md-4 mt-2">
                                            <div class="form-group form-input">
                                                <label class="form-label require">End Date</label>
                                                <input type="text" name="end_date"
                                                    id="end_date"
                                                    class="form-control end_date">
                                            </div>
                                        </div>
                                        <div class="col-md-4 mt-2">
                                            <div class="form-group form-input clockpicker"
                                                data-autoclose="true">
                                                <label class="form-label require">Start Time</label>
                                                <input type="text" name="start_time"
                                                    id="starttime"
                                                    class="form-control">
                                            </div>
                                        </div>
                                        <div class="col-md-4 mt-2">
                                            <div class="form-group form-input clockpicker"
                                                data-autoclose="true">
                                                <label class="form-label require">End Time</label>
                                                <input type="text" name="end_time"
                                                    id="endtime"
                                                    class="form-control">
                                            </div>
                                        </div>
                                        <div class="col-md-4 form-input mt-2">
                                            <label class="form-label require">Venue</label>
                                            <input
                                                type="text"
                                                name="tr_venue_desc"
                                                id="tr_venue_desc"
                                                class="form-control"
                                                placeholder="Enter Venue">
                                        </div>
                                    </div>


                                    <div class="row g-3" style="padding-top: 50px;">
                                        <div class="container-bg p-2 mb-2 d-flex justify-content-between align-items-center">
                                            <h5 class="mb-0">Employee Details</h5>
                                            <button type="button" class="btn btn-warning btn-sm addPersonInter1 text-black">
                                                Add
                                            </button>
                                        </div>
                                        <div class="container mt-4">

                                            <table class="table table-bordered align-middle">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th style="width:20%">Employee Name</th>
                                                        <th style="width:25%">Employee ID</th>
                                                        <th style="width:20%">Designation</th>
                                                        <th style="width:20%">Signature Upload</th>
                                                        <th style="width:5%">Action</th>
                                                    </tr>
                                                </thead>

                                                <tbody class="employee-wrapper">

                                                    <tr>
                                                        <td>
                                                            <select name="employee[0]"
                                                                class="form-control select2 employee_name"
                                                                style="width:100%">
                                                                <option value=""><?php echo e(__('common.select_emp')); ?></option>
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $empList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                <option value="<?php echo e(encryptId($employee->user_id)); ?>">
                                                                    <?php echo e($employee->emp_name); ?>

                                                                </option>
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                            </select>
                                                        </td>
                                                        <td>
                                                            <input type="text"
                                                                name="employee_id[0]"
                                                                class="form-control employee_id"
                                                                readonly>
                                                        </td>
                                                        <td>
                                                            <input type="text"
                                                                name="designation[0]"
                                                                class="form-control designation"
                                                                readonly>
                                                        </td>

                                                        <td>
                                                            <div class="form-group">
                                                                <div class="fileinput fileinput-new" data-provides="fileinput">
                                                                    <div class="fileinput-preview img-thumbnail"
                                                                        style="width: 200px; height: 150px;">
                                                                        <img src="<?php echo e(asset('assets/images/photo.png')); ?>">
                                                                    </div>

                                                                    <div class="mt-1">
                                                                        <span class="btn-file">
                                                                            <span class="btn btn-sm btn-primary fileinput-new">
                                                                                Upload Signature
                                                                            </span>
                                                                            <span class="btn btn-sm btn-warning fileinput-exists">
                                                                                Change
                                                                            </span>
                                                                            <input type="file"
                                                                                name="signatureUploaded[0]"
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

                                                </tbody>
                                            </table>
                                        </div>
                                    </div>


                                    <div class="row g-3" style="padding-top: 50px;">
                                        <div class="container-bg p-2 mb-2 d-flex justify-content-between align-items-center">
                                            <h5 class="mb-0">Other Employee Details</h5>
                                            <button type="button" class="btn btn-warning btn-sm addPersonInter text-black">
                                                Add
                                            </button>
                                        </div>
                                        <div class="container mt-4">



                                            <!-- Table -->
                                            <table class="table table-bordered align-middle">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th style="width:20%"> Name</th>
                                                        <th style="width:25%">Phone Number</th>
                                                        <th style="width:20%">Remarks</th>
                                                        <th style="width:5%">Action</th>
                                                    </tr>
                                                </thead>

                                                <tbody class="visitor-wrapper">

                                                    <!-- message row shown by default -->
                                                    <tr class="no_data">
                                                        <td colspan="4" class="text-center">
                                                            Click "Add" to Enter Details.
                                                        </td>
                                                    </tr>

                                                    <!-- hidden template row (will be cloned on Add) -->
                                                    <tr class="visitor-row-template d-none">
                                                        <td>
                                                            <input type="text" name="vst_name[0]" class="form-control vst_name"
                                                                placeholder="Enter Employee Name">
                                                        </td>
                                                        <td>
                                                            <input type="number" name="phone_number[0]" class="form-control phone_number"
                                                                placeholder="Enter Phone Number">
                                                        </td>
                                                        <td>
                                                            <input type="text" name="remarks[0]" class="form-control remarks"
                                                                placeholder="Enter Remarks">
                                                        </td>
                                                        <td class="text-center">
                                                            <button type="button" class="btn btn-danger btn-sm removeRow">
                                                                <i class="fa fa-trash"></i>
                                                            </button>
                                                        </td>
                                                        <input type="hidden" name="deletedOtherId[]" id="deletedOtherId">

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
                                <?php if (isset($component)) { $__componentOriginalb2263bb965631cc0b581535af1f1cd26 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb2263bb965631cc0b581535af1f1cd26 = $attributes; } ?>
<?php $component = App\View\Components\ButtonSubmit::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                                <button type="button" id="drafted" attr_drft="0" class="btn btn-info"><?php echo e(__('common.draft')); ?></button>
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
<?php $__env->stopSection(); ?>
<?php $__env->startPush('script'); ?>


<script type="text/javascript" nonce="projectcab">
    $(document).ready(function() {
        $('#resetform').on('click', function(e) {
            e.preventDefault();
            location.reload();
        });
    });
    $(document).ready(function() {


        let updatingStart = false;
        let updatingEnd = false;

        $("#start_date").datepicker({
            todayBtn: 1,
            format: 'dd-mm-yyyy',
            autoclose: true,
        }).on('changeDate', function(selected) {

            var minDate = new Date(selected.date.valueOf());

            $('#end_date').prop('disabled', false);
            $('#end_date').datepicker('setStartDate', minDate);
            $('#end_date').datepicker('setDate', minDate);

            $('#starttime').val('');
            $('#endtime').val('');

            if ($('#start_date').val() && $('#end_date').val()) {
                $('#starttime, #endtime').prop('disabled', false);
            }
        });

        /* END DATE */
        $('#end_date').datepicker({
            autoclose: true,
            format: 'dd-mm-yyyy',
        }).on('show', function(e) {
            if (!$('#start_date').val()) {
                e.preventDefault();
            }
        }).on('changeDate', function(selected) {

            var maxDate = new Date(selected.date.valueOf());
            $("#start_date").datepicker('setEndDate', maxDate);

            $('#starttime').val('');
            $('#endtime').val('');

            if ($('#start_date').val() && $('#end_date').val()) {
                $('#starttime, #endtime').prop('disabled', false);
            }

            updatingStart = true;
            $('#starttime').timepicker('option', 'maxTime', '10:00pm');
            updatingStart = false;

            updatingStart = true;
            $('#endtime').timepicker('option', 'minTime', '8:00am');
            updatingStart = false;
        });

        /* DEFAULT DISABLED */
        $('#end_date').prop('disabled', true);
        $('#starttime').prop('disabled', true);
        $('#endtime').prop('disabled', true);

        /* START TIME */
        $('#starttime').timepicker({
            timeFormat: 'H:mm',
            interval: 30,
            maxTime: '10:00pm',
            minTime: '08:00am',
            dropdown: true,
            scrollbar: true,
            change: function(time) {

                if (updatingStart) return;

                if (time) {
                    const startDateVal = $('#start_date').val();
                    const endDateVal = $('#end_date').val();

                    if (startDateVal && endDateVal && startDateVal === endDateVal) {
                        const newMinTime = new Date(time.getTime() + 30 * 60000);
                        updatingEnd = true;
                        $('#endtime').timepicker('option', 'minTime', newMinTime);
                        updatingEnd = false;
                    }
                }
            }
        });

        /* END TIME */
        $('#endtime').timepicker({
            timeFormat: 'H:mm',
            interval: 30,
            maxTime: '10:00pm',
            minTime: '08:00am',
            dropdown: true,
            scrollbar: true,
            change: function(time) {

                if (updatingEnd) return;

                if (time) {
                    const startDateVal = $('#start_date').val();
                    const endDateVal = $('#end_date').val();

                    if (startDateVal && endDateVal && startDateVal === endDateVal) {
                        const newMaxTime = new Date(time.getTime() - 30 * 60000);
                        updatingStart = true;
                        $('#starttime').timepicker('option', 'maxTime', newMaxTime);
                        updatingStart = false;
                    }
                }
            }
        });

    });

    $(document).on('change', '.employee_name', function() {

        let employee = $(this).val();
        let $row = $(this).closest('tr');

        if (!employee) {
            $row.find('.employee_id').val('');
            $row.find('.designation').val('');
            return;
        }

        $.ajax({
            type: 'GET',
            url: "<?php echo e(admin_url('trng/tool/getempdetails')); ?>",
            data: {
                employee: employee
            },
            success: function(res) {

                let emp = Array.isArray(res) ? res[0] : res;

                $row.find('.employee_id').val(emp.emp_id);
                $row.find('.designation').val(emp.designation_name);
            }
        });
    });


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

        addVisitorRowRules($template);
    });
    $(document).on('click', '.addPersonInter1', function() {

        let index = $('.employee-wrapper tr').length;

        let html = `
    <tr class="employee-row">
        <td>
            <select name="employee[${index}]"
                class="form-control select2 employee_name"
                style="width:100%">
                <option value=""><?php echo e(__('common.select_emp')); ?></option>
                <?php $__currentLoopData = $empList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e(encryptId($employee->user_id)); ?>">
                        <?php echo e($employee->emp_name); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
                        <img src="<?php echo e(asset('assets/images/photo.png')); ?>">
                    </div>

                    <div class="mt-1">
                        <span class="btn-file">
                            <span class="btn btn-sm btn-primary fileinput-new">
                                Upload Signature
                            </span>
                            <span class="btn btn-sm btn-warning fileinput-exists">
                                Change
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
        addEmployeeRowValidation($newRow, index);
    });



    $(document).on('click', '.removeRow', function() {
        let $row = $(this).closest('tr');

        $row.find('input').each(function() {
            try {
                $(this).rules('remove');
            } catch (e) {}
            $(this).removeClass('is-invalid');
            $(this).closest('td').find('span.invalid-feedback').remove();
        });

        $row.remove();

        if ($('.visitor-wrapper tr.visitor-row').length === 0) {
            $('.visitor-wrapper .no_data').removeClass('d-none');
        }
    });


    $(document).on('change', '#cont_company', function() {
        var companyId = $(this).val();
        if (companyId) {
            $.ajax({
                url: "<?php echo e(admin_url('location/ajax-list')); ?>/" + companyId + "/0",
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    $('#cont_location').empty().append('<option value="">Select Location</option>');
                    $.each(data, function(key, value) {
                        $('#cont_location').append('<option value="' + value.id + '">' +
                            value
                            .name + '</option>');
                    });
                    $('#cont_location').trigger('change.');
                },
                error: function(xhr) {
                    alert('Error fetching locations. Please try again.');
                }
            });
        } else {
            $('#cont_location').empty().append('<option value="">Select Location</option>');
            $('#cont_location').trigger('change.');
        }
    });
    $(document).on('change', '#cont_location', function() {
        var locationId = $(this).val();
        if (locationId) {
            $.ajax({
                url: "<?php echo e(admin_url('unit/ajax-list')); ?>/" + locationId + "/0",
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    $('#cont_unit').empty().append('<option value="">Select Unit</option>');
                    $.each(data, function(key, value) {
                        $('#cont_unit').append('<option value="' + value.id + '">' + value
                            .name + '</option>');
                    });
                    $('#cont_unit').trigger('change.');
                },
                error: function(xhr) {
                    alert('Error fetching unit. Please try again.');
                }
            });
        } else {
            $('#cont_unit').empty().append('<option value="">Select Unit</option>');
            $('#cont_unit').trigger('change.');
        }
    });
    $(document).on('change', '#cont_unit', function() {
        var departmentId = $(this).val();
        if (departmentId) {
            $.ajax({
                url: "<?php echo e(admin_url('department/ajax-list')); ?>/" + departmentId + "/0",
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    $('#cont_dept').empty().append(
                        '<option value="">Select Department</option>');
                    $.each(data, function(key, value) {
                        $('#cont_dept').append('<option value="' + value.id + '">' +
                            value
                            .name + '</option>');
                    });
                    $('#cont_dept').trigger('change.');
                },
                error: function(xhr) {
                    alert('Error fetching Department. Please try again.');
                }
            });
        } else {
            $('#cont_dept').empty().append('<option value="">Select Department</option>');
            $('#cont_dept').trigger('change.');
        }
    });




$.validator.setDefaults({
    ignore: [],
    onkeyup: false,
    onclick: false,
    onfocusout: false
});

$(document).ready(function () {

    let validator;

 
    function initializeValidation(isDraft) {

        if ($('#trainingadd').data('validator')) {
            $('#trainingadd').validate().destroy();
        }

        validator = $('#trainingadd').validate({
            ignore: [],
            errorElement: 'span',
            errorClass: 'invalid-feedback',

            errorPlacement: function (error, element) {
                error.addClass('invalid-feedback d-block');

                if (element.hasClass('select2-hidden-accessible')) {
                    element.next('.select2-container').after(error);
                }
                else if (element.attr('type') === 'file') {
                    element.closest('.form-group').append(error);
                }
                else {
                    element.after(error);
                }
            },

            highlight: function (el) {
                $(el).addClass('is-invalid');
            },
            unhighlight: function (el) {
                $(el).removeClass('is-invalid');
            }
        });

        let rules = {
            cont_company: { required: true },
            cont_location: { required: true },
            cont_unit: { required: true },
            cont_dept: { required: true }
        };

        let messages = {
            cont_company: "Select Company",
            cont_location: "Select Location",
            cont_unit: "Select Unit",
            cont_dept: "Select Department"
        };

        if (!isDraft) {
            Object.assign(rules, {
                tr_title: { required: true, },
                tr_conducted_by: { required: true,  },
                start_date: { required: true },
                end_date: { required: true },
                start_time: { required: true },
                end_time: { required: true },
                tr_venue_desc: { required: true, minlength: 5 }
            });

            Object.assign(messages, {
                tr_title: "Enter Meeting Title",
                tr_conducted_by: "Enter Faculty Name",
                start_date: "Select Start Date",
                end_date: "Select End Date",
                start_time: "Select Start Time",
                end_time: "Select End Time",
                tr_venue_desc: "Enter Venue"
            });
        }

        validator.settings.rules = rules;
        validator.settings.messages = messages;
    }

    
    function addEmployeeValidation() {
        $('.employee-wrapper tr').each(function () {
            let $row = $(this);

            $row.find('.employee_name').rules('add', {
                required: true,
                messages: { required: "Select Employee" }
            });

            $row.find('.employee_id').rules('add', {
                required: true,
                messages: { required: "Employee ID required" }
            });

            $row.find('.designation').rules('add', {
                required: true,
                messages: { required: "Designation required" }
            });

            $row.find('input[type="file"]').rules('add', {
                required: true,
                messages: { required: "Upload Signature" }
            });
        });
    }

   
    function addVisitorValidation() {
        $('.visitor-wrapper tr.visitor-row').each(function () {
            $(this).find('input[name^="vst_name"]').rules('add', {
                required: true,
                minlength: 3,
                messages: {
                    required: "Enter Employee Name",
                    minlength: "Minimum 3 characters"
                }
            });
        });
    }

   
    $('.submit-buttons').on('click', function (e) {
        e.preventDefault();

        initializeValidation(false);
        addEmployeeValidation();
        addVisitorValidation();

        if ($('#trainingadd').valid()) {
            $('#action_type').val(1);
            $('#trainingadd').submit();
        }
    });

   
    $('#drafted').on('click', function (e) {
        e.preventDefault();

        initializeValidation(true);

        if ($('#trainingadd').valid()) {
            $('#action_type').val(0);
            $('#trainingadd').submit();
        }
    });

});

</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\trng\tool\add.blade.php ENDPATH**/ ?>