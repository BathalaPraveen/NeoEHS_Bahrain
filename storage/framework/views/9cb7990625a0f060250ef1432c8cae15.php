<?php $__env->startSection('title', 'Add Training'); ?>
<?php $__env->startSection('pageurl', admin_url('trng/training/list')); ?>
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
                        <li class="breadcrumb-item" aria-current="page">HSE Training</li>
                        <li class="breadcrumb-item active" aria-current="page">Add Training</li>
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
                                        <h5 class="card-title"> HSE Training Add</h5>
                                    </div>
                                    <div class="ms-auto">
                                        <?php if (isset($component)) { $__componentOriginalac7f69088198ba705a69e62a8d0c30a0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalac7f69088198ba705a69e62a8d0c30a0 = $attributes; } ?>
<?php $component = App\View\Components\ButtonBack::resolve(['href' => ''.e(admin_url('trng/training/list')).''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                            <form id="trainingadd" novalidate method="POST" action="<?php echo e(admin_url('trng/training/add/submit')); ?>" autocomplete="off" enctype="multipart/form-data" novalidate>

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
                                            <h5>Training Details</h5>
                                        </div>

                                        <div class="col-md-4 form-input">
                                            <label class="form-label require">Training Title</label>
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
                                        <div class="container-bg">
                                            <h5>Employee Details</h5>
                                        </div>

                                        <div class="col-md-4 form-input">
                                            <label class="form-label require"><?php echo e(__('common.unit_name')); ?></label>
                                            <select name="empunit[]" class="form-control select2" multiple>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $unit; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                <option value="<?php echo e($key); ?>"><?php echo e($value); ?></option>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                            </select>
                                            <span class="text-danger emp_unit_error"
                                                style="font-size: 12px;"></span>
                                        </div>

                                        <div class="col-md-4 form-input">
                                            <label class="form-label require"><?php echo e(__('common.des_name')); ?></label>
                                            <select name="tr_emp_des[]" class="form-control select2" multiple id="tr_emp_design_id">
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $designation; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                <option value="<?php echo e($key); ?>"><?php echo e($value); ?></option>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                            </select>
                                            <span class="text-danger emp_des_error"
                                                style="font-size: 12px;"></span>
                                        </div>




                                        <div class="col-md-4 form-input">
                                            <label class="form-label require">Employee Name</label>
                                            <select name="tr_emp_ids[]" id="tr_emp_ids" class="form-control select2" multiple>
                                            </select>

                                            <span class="text-danger emp_error" style="font-size: 12px;"></span>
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
            url: "<?php echo e(admin_url('trng/training/getempdetails')); ?>",
            data: {
                designation: designation,
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                console.log(response);

                let previouslySelected = $('#tr_emp_ids').val() || [];

                $('#tr_emp_ids').empty();

                $.each(response, function(index, emp) {
                    $('#tr_emp_ids').append(
                        `<option value="${emp.user_id}">${emp.emp_name}</option>`
                    );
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
            }
        });
    }

    function addVisitorRowRules($row) {
        $row.find('input[name^="vst_name"]').rules("add", {
            required: true,
            minlength: 3,
            messages: {
                required: "Enter Employee Name",
                minlength: "Minimum 3 characters"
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

        addVisitorRowRules($template);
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
        ignore: []
    });
    $(document).ready(function() {

        function initializeValidation(isDraft) {

            if ($('#trainingadd').data('validator')) {
                $('#trainingadd').validate().destroy();
            }

            var validator = $('#trainingadd').validate({
                ignore: [],
                errorElement: 'span',
                errorClass: 'invalid-feedback',
                errorPlacement: function(error, element) {

                    error.addClass('invalid-feedback d-block');

                    if (element.hasClass('select2-hidden-accessible')) {
                        error.insertAfter(element.next('.select2'));
                    } else {
                        error.insertAfter(element);
                    }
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
                    required: "Select Company"
                },
                cont_location: {
                    required: "Select Location"
                },
                cont_unit: {
                    required: "Select Unit"
                },
                cont_dept: {
                    required: "Select Department"
                }
            };

            if (!isDraft) {
                Object.assign(rules, {
                    tr_title: {
                        required: true,
                        minlength: 3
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
                        required: true
                    },
                    tr_venue_desc: {
                        required: true,
                        minlength: 5
                    },

                    tr_conducted_by: {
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
                    tr_title: {
                        required: "Enter Training Tiltle",
                        minlength: "Minimum 3 characters"
                    },
                    start_date: {
                        required: "Select Start Date"
                    },
                    end_date: {
                        required: "Select End Date"
                    },
                    start_time: {
                        required: "Select Start Time"
                    },
                    end_time: {
                        required: "Select End Time"
                    },
                    tr_conducted_by: {
                        required: "Enter Faculty Name",
                        minlength: "Minimum 5 characters"
                    },
                    tr_venue_desc: {
                        required: "Enter Venue",
                        minlength: "Minimum 5 characters"
                    },
                    "empunit[]": "Select at least one Unit",
                    "tr_emp_des[]": "Select at least one Designation",
                    "tr_emp_ids[]": "Select at least one Employee"

                });
            }

            validator.settings.rules = rules;
            validator.settings.messages = messages;

            if (!isDraft) {

                $('.visitor-wrapper tr.visitor-row input[name^="vst_name"]').each(function() {
                    $(this).rules("add", {
                        required: true,
                        minlength: 3
                    });
                });

            }
        }


        $("#drafted").on("click", function(e) {
            e.preventDefault();
            initializeValidation(true);

            if ($("#trainingadd").valid()) {
                $("#action_type").val(0);
                $("#trainingadd").submit();
            }
        });

        $(".submit-buttons").on("click", function(e) {
            e.preventDefault();
            initializeValidation(false);


            if ($("#trainingadd").valid()) {
                $("#action_type").val(1);
                $("#trainingadd").submit();
            }
        });







    });
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\trng\training\add.blade.php ENDPATH**/ ?>