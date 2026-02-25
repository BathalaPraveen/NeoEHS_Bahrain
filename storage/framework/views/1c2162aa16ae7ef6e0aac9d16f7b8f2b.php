<?php $__env->startSection('title', 'Edit Induction'); ?>
<?php $__env->startSection('pageurl', admin_url('trng/visitor/list')); ?>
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
                        <li class="breadcrumb-item" aria-current="page">Visitor Induction</li>
                        <li class="breadcrumb-item active" aria-current="page">Induction Edit</li>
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
                                        <h5 class="card-title">Induction Edit</h5>
                                    </div>
                                    <div class="ms-auto">
                                        <?php if (isset($component)) { $__componentOriginalac7f69088198ba705a69e62a8d0c30a0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalac7f69088198ba705a69e62a8d0c30a0 = $attributes; } ?>
<?php $component = App\View\Components\ButtonBack::resolve(['href' => ''.e(admin_url('trng/visitor/list')).''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                            <form id="visitoredit" novalidate method="POST" action="<?php echo e(admin_url('trng/visitor/edit/submit')); ?>" autocomplete="off" enctype="multipart/form-data" novalidate>
                                <input type="hidden" name="id" id="id" value="<?php echo e($visitorData->vst_auto_id); ?>">
                                <div class="p-4 border rounded">
                                    <?php echo csrf_field(); ?>
                                    <div class="row g-3">


                                        <div class="container-bg">
                                            <h5>Reporter Details</h5>
                                        </div>



                                        <div class="col-md-4 form-input">
                                            <label class="form-label">Reporter</label>
                                            <input type="text" readonly name="vst_reporter" id='vst_reporter'
                                                class="form-control" value="<?php echo e($username); ?>">
                                        </div>


                                        <div class="col-md-4 form-input" style="display:none;">
                                            <label class="form-label">Reporter ID </label>
                                            <input type="text" readonly name="vst_reporter_id" id='vst_reporter_id'
                                                class="form-control" value="<?php echo e($user_id); ?>">
                                        </div>


                                        <div class="col-md-4 form-input" style="display:none;">
                                            <label class="form-label">Role ID </label>
                                            <input type="text" readonly name="vst_reporter_role_id"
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
                                            <input type="text" readonly name="vst_report_datetime" id='vst_report_datetime'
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
                                            <select name="cont_company" id="cont_company" class="form-control select2">
                                                <option value="">Select Company</option>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $companyList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $company): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                <option value="<?php echo e(encryptId($company->id)); ?>"
                                                    <?php echo e($visitorData->vst_comp_id == $company->id ? 'selected' : ''); ?>>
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
                                            <h5>Induction Details</h5>
                                        </div>

                                        <div class="col-md-12">
                                            <div class="form-group form-input">
                                                <label class="form-label require">Venue Description</label>
                                                <textarea name="vst_venue_desc" id="vst_venue_desc"
                                                    class="form-control" rows="3"><?php echo e($visitorData->vst_venue_desc); ?></textarea>
                                            </div>
                                        </div>

                                        <div class="col-md-12">
                                            <div class="form-group form-input">
                                                <label class="form-label require">Induction Description</label>
                                                <textarea name="vst_induction_desc" id="vst_induction_desc"
                                                    class="form-control" rows="3"><?php echo e($visitorData->vst_induction_desc); ?></textarea>
                                            </div>
                                        </div>
                                        <div class="col-md-4 form-input">
                                            <label class="form-label require">Induction Conducted By</label>
                                            <input type="text" name="vst_conducted_by"
                                                value="<?php echo e($visitorData->vst_conducted_by); ?>"
                                                class="form-control">
                                        </div>

                                        <div class="col-md-4 mt-2">
                                            <div class="form-group form-input">
                                                <label class="form-label require">Start Date</label>
                                                <input type="date" name="start_date" value="<?php echo e($visitorData->vst_start_date ?? ''); ?>"

                                                    id="start_date"
                                                    class="form-control start_date">
                                            </div>
                                        </div>

                                        <div class="col-md-4 mt-2">
                                            <div class="form-group form-input">
                                                <label class="form-label require">End Date</label>
                                                <input type="date" name="end_date" id="end_date" value="<?php echo e($visitorData->vst_end_date ?? ''); ?>"
                                                    class="form-control end_date">
                                            </div>
                                        </div>
                                        <div class="col-md-4 mt-2">
                                            <div class="form-group form-input clockpicker"
                                                data-autoclose="true">
                                                <label class="form-label require">Start Time</label>
                                                <input type="text" name="start_time" id="start_time"
                                                    value="<?php echo e($visitorData->vst_start_time); ?>"
                                                    class="form-control">
                                            </div>
                                        </div>
                                        <div class="col-md-4 mt-2">
                                            <div class="form-group form-input clockpicker"
                                                data-autoclose="true">
                                                <label class="form-label require">End Time</label>
                                                <input type="text" name="end_time" id="end_time"
                                                    value="<?php echo e($visitorData->vst_end_time); ?>"
                                                    class="form-control">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row g-3" style="padding-top: 50px;">
                                        <div class="container-bg p-2 mb-2 d-flex justify-content-between align-items-center">
                                            <h5 class="mb-0">Visitor Details</h5>
                                            <button type="button" class="btn btn-warning btn-sm addPersonInter text-black">
                                                Add
                                            </button>
                                        </div>
                                        <div class="container mt-4">

                                            <!-- Header -->


                                            <!-- Table -->
                                            <table class="table table-bordered align-middle">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th style="width:20%">Visitor Name</th>
                                                        <th style="width:25%">Signature Upload</th>
                                                        <th style="width:20%">PPE</th>
                                                        <th style="width:20%">Allowed / Not Allowed</th>
                                                        <th style="width:5%">Action</th>
                                                    </tr>
                                                </thead>

                                                <tbody class="visitor-wrapper">

                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $visitorDetails; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $visitor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                    <?php
                                                    $ppeSelected = explode(',', $visitor->extra_ppe);
                                                    ?>

                                                    <tr>
                                                        <td>
                                                            <input type="hidden"
                                                                name="visitor_detail_id[<?php echo e($index); ?>]"
                                                                value="<?php echo e($visitor->id); ?>">

                                                            <input type="text"
                                                                name="vst_name[<?php echo e($index); ?>]"
                                                                class="form-control"
                                                                value="<?php echo e($visitor->name); ?>">
                                                        </td>

                                                        <td>
                                                            <div class="fileinput fileinput-new" data-provides="fileinput">
                                                                <div class="fileinput-preview img-thumbnail"
                                                                    style="width:200px;height:150px;">
                                                                    <img src="<?php echo e(asset('storage/'.$visitor->signature_uploaded)); ?>">
                                                                </div>

                                                                <div class="mt-1">
                                                                    <span class="btn-file">
                                                                        <span class="btn btn-sm btn-warning">Change</span>
                                                                        <input type="file"
                                                                            name="signatureUploaded[<?php echo e($index); ?>]"
                                                                            accept="image/png,image/jpeg,image/jpg">
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </td>

                                                        <td>
                                                            <select name="ppe[<?php echo e($index); ?>][]"
                                                                class="form-control select2" multiple>
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $ppe; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                <option value="<?php echo e($key); ?>"
                                                                    <?php echo e(in_array($key, $ppeSelected) ? 'selected' : ''); ?>>
                                                                    <?php echo e($value); ?>

                                                                </option>
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                            </select>
                                                        </td>

                                                        <td>
                                                            <select name="is_allowed[<?php echo e($index); ?>]"
                                                                class="form-control is_allowed">
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $visitor_allowance; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                <option value="<?php echo e($key); ?>"
                                                                    <?php echo e($visitor->is_allowed == $key ? 'selected' : ''); ?>>
                                                                    <?php echo e($value); ?>

                                                                </option>
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                            </select>

                                                            <div class="remarks mt-2 <?php echo e($visitor->is_allowed == 2 ? '' : 'd-none'); ?>">
                                                                <textarea name="remarks[<?php echo e($index); ?>]"
                                                                    class="form-control"><?php echo e($visitor->remarks); ?></textarea>
                                                            </div>
                                                        </td>

                                                        <td class="text-center">
                                                            <button type="button" class="btn btn-danger btn-sm removeRow">
                                                                <i class="fa fa-trash"></i>
                                                            </button>
                                                        </td>
                                                    </tr>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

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
        $('.is_allowed').trigger('change');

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
    $(document).on('change', '.is_allowed', function() {
        let val = $(this).val();
        let remarksDiv = $(this).closest('td').find('.remarks');

        if (val == 2) {
            remarksDiv.removeClass('d-none');
        } else {
            remarksDiv.addClass('d-none');
        }
    });



    $(document).ready(function() {
        var initialCompanyId = $('#cont_company').val();
        var preselectedLocationId = "<?php echo e(encryptId($visitorData->vst_area_id) ?? '0'); ?>";
        var preselectedUnitId = "<?php echo e(encryptId($visitorData->vst_unit_id) ?? '0'); ?>";
        var preselectedDepartmentId = "<?php echo e(encryptId($visitorData->vst_dept_id) ?? '0'); ?>";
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
                    url: "<?php echo e(admin_url('location/ajax-list/')); ?>" + cont_company + '/' + preselectedLocationId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        console.log("Fetched Locations:", data);
                        console.log("Preselected Location ID:", preselectedLocationId);

                        $('#cont_location').empty().append('<option value="">Select Location</option>');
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
                $('#cont_location').empty().append('<option value="">Select Location</option>');
            }
        }

        function fetchUnits(cont_location, preselectedUnitId, callback) {
            if (cont_location) {
                $.ajax({
                    url: "<?php echo e(admin_url('unit/ajax-list/')); ?>" + cont_location + '/' + preselectedUnitId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#cont_unit').empty().append('<option value="">Select Unit</option>');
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
                $('#cont_unit').empty().append('<option value="">Select Unit</option>');
            }
        }

        function fetchDepartments(cont_unit, preselectedDepartmentId, callback) {
            if (cont_unit) {
                $.ajax({
                    url: "<?php echo e(admin_url('department/ajax-list/')); ?>" + cont_unit + '/' +
                        preselectedDepartmentId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#cont_dept').empty().append(
                            '<option value="">Select Department</option>');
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
                $('#cont_dept').empty().append('<option value="">Select Department</option>');
            }
        }
    });

    $.validator.addMethod("imageExtension", function(value, element) {
        if (!element.files || element.files.length === 0) return true;
        return ["image/jpeg", "image/png", "image/jpg"].includes(element.files[0].type);
    }, "Only JPG, JPEG, and PNG files are allowed.");

    $.validator.setDefaults({
        ignore: []
    });
    $(document).ready(function() {

        function initializeValidation(isDraft) {

            if ($('#visitoredit').data('validator')) {
                $('#visitoredit').validate().destroy();
            }

            var validator = $('#visitoredit').validate({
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
                    vst_conducted_by: {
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
                        required: true,
                        greaterThanStartTime: true

                    },
                    vst_venue_desc: {
                        required: true,
                        minlength: 5
                    },
                    vst_induction_desc: {
                        required: true,
                        minlength: 5
                    }
                });

                Object.assign(messages, {
                    vst_conducted_by: {
                        required: "Enter Induction Conducted By",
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
                    vst_venue_desc: {
                        required: "Enter Venue Description",
                        minlength: "Minimum 5 characters"
                    },
                    vst_induction_desc: {
                        required: "Enter Induction Description",
                        minlength: "Minimum 5 characters"
                    }
                });
            }

            validator.settings.rules = rules;
            validator.settings.messages = messages;

            if (!isDraft) {

                $('input[name^="vst_name"]').each(function() {
                    $(this).rules("add", {
                        required: true,
                        minlength: 3,
                        messages: {
                            required: "Visitor Name is required",
                            minlength: "Visitor Name must be at least 3 characters"
                        }
                    });
                });

                $('input[name^="signatureUploaded"]').each(function() {
                    $(this).rules("remove");

                    let $img = $(this).closest('td').find('img');
                    let existingImg = $img.attr('src');
                    let isPlaceholder = existingImg && existingImg.includes('photo.png'); // default placeholder

                    $(this).rules("add", {
                        required: !isDraft && (!existingImg || isPlaceholder), // required if no real image
                        imageExtension: true,
                        messages: {
                            required: "Signature Upload is Required"
                        }
                    });
                });



                $('select[name^="ppe"]').each(function() {
                    $(this).rules("add", {
                        required: true,
                        messages: {
                            required: "Select PPE"
                        }
                    });
                });

                $('select[name^="is_allowed"]').each(function() {
                    $(this).rules("add", {
                        required: true
                    });
                });

                $('textarea[name^="remarks"]').each(function() {
                    let allowVal = $(this).closest('tr')
                        .find('select[name^="is_allowed"]').val();

                    $(this).rules("remove");

                    if (allowVal == 2) {
                        $(this).rules("add", {
                            required: true,
                            minlength: 3,
                            messages: {
                                required: "Enter Remarks"
                            }
                        });
                    }
                });
            }
        }

        $("#drafted").on("click", function(e) {
            e.preventDefault();
            initializeValidation(true);

            if ($("#visitoredit").valid()) {
                $("#action_type").val(0);
                $("#visitoredit").submit();
            }
        });

        $(".submit-buttons").on("click", function(e) {
            e.preventDefault();
            initializeValidation(false);

            if ($("#visitoredit").valid()) {
                $("#action_type").val(1);
                $("#visitoredit").submit();
            }
        });
        let rowCount = <?php echo e(count($visitorDetails)); ?>;
        $(document).on('click', '.addPersonInter', function() {
            rowCount++;

            let html = `
            <tr>
          
                <td>
                    <input type="text" name="vst_name[${rowCount}]"
                        class="form-control" placeholder="Enter Visitor Name">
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
                                        name="signatureUploaded[${rowCount}]"
                                        accept="image/png,image/jpeg,image/jpg">
                                </span>
                            </div>
                        </div>
                    </div>
                </td>

                <td>
                    <select name="ppe[${rowCount}][]" class="form-control select2" multiple>
                        <?php $__currentLoopData = $ppe; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($key); ?>"><?php echo e($value); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </td>

                <td>
                    <select name="is_allowed[${rowCount}]" class="form-control is_allowed">
                        <?php $__currentLoopData = $visitor_allowance; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($key); ?>"><?php echo e($value); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>

                    <div class="remarks d-none mt-2">
                        <textarea name="remarks[${rowCount}]"
                            class="form-control"
                            placeholder="Enter Remarks"></textarea>
                    </div>
                </td>

                <td class="text-center">
                    <button type="button" class="btn btn-danger btn-sm removeRow">
                        <i class="fa fa-trash"></i>
                    </button>
                </td>
            </tr>
            `;

            $('.visitor-wrapper').append(html);
            initializeValidation(false); // false because not draft


            $('.select2').select2();
        });

        $(document).on('click', '.removeRow', function() {

            let row = $(this).closest('tr');
            let rowCount = $('.visitor-wrapper tr').length;

            if (rowCount <= 1) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Warning',
                    text: 'At least one visitor is required.',
                });
                return;
            }

            Swal.fire({
                title: 'Are you sure?',
                text: "Do you want to delete this visitor?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {

                if (result.isConfirmed) {

                    let visitorId = row.find('input[name^="visitor_detail_id"]').val();

                    if (visitorId) {
                        $('<input>', {
                            type: 'hidden',
                            name: 'deletedId[]',
                            value: visitorId
                        }).appendTo('#visitoredit');
                    }

                    row.remove();

                    Swal.fire({
                        icon: 'success',
                        title: 'Deleted!',
                        text: 'Visitor removed successfully.',
                        timer: 1200,
                        showConfirmButton: false
                    });
                }
            });
        });





    });
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\trng\visitor\edit.blade.php ENDPATH**/ ?>