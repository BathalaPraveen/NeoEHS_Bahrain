<?php $__env->startSection('title', 'Edit Training'); ?>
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
                        <li class="breadcrumb-item active" aria-current="page">Training Edit</li>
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
                                        <h5 class="card-title"> HSE Training Edit</h5>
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
                            <form id="trainingedit" novalidate method="POST" action="<?php echo e(admin_url('trng/training/edit/submit')); ?>" autocomplete="off" enctype="multipart/form-data" novalidate>
                                <input type="hidden" name="id" id="id" value="<?php echo e($hseData->tr_auto_id); ?>">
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
                                                <option value="<?php echo e(encryptId($company->id)); ?>"
                                                    <?php echo e($hseData->tr_comp_id == $company->id ? 'selected' : ''); ?>>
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

                                        <div class="col-md-4 form-input">
                                            <label class="form-label require">Training Title</label>
                                            <input
                                                type="text"
                                                name="tr_title"
                                                id="tr_title"
                                                class="form-control"
                                                placeholder="Enter Training Title"
                                                value="<?php echo e(old('tr_title', $hseData->tr_title)); ?>">
                                        </div>
                                        <div class="col-md-4 form-input">
                                            <label class="form-label require">Faculty Name</label>
                                            <input type="text"
                                                name="tr_conducted_by"
                                                id="tr_conducted_by"
                                                class="form-control"
                                                placeholder="Enter Faculty Name"

                                                value="<?php echo e(old('tr_conducted_by', $hseData->tr_conducted_by)); ?>">

                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label require">Start Date</label>
                                                <input type="date" name="start_date"
                                                    id="start_date"
                                                    class="form-control start_date"
                                                    value="<?php echo e(($hseData->tr_start_date)); ?>">
                                            </div>
                                        </div>

                                        <div class="col-md-4 mt-2">
                                            <div class="form-group form-input">
                                                <label class="form-label require">End Date</label>
                                                <input type="date" name="end_date" id="end_date"
                                                    value="<?php echo e(($hseData->tr_end_date)); ?>"
                                                    class="form-control end_date">
                                            </div>
                                        </div>
                                        <div class="col-md-4 mt-2">
                                            <div class="form-group form-input clockpicker"
                                                data-autoclose="true">
                                                <label class="form-label require">Start Time</label>
                                                <input type="text" name="start_time" id="start_time"
                                                    value="<?php echo e($hseData->tr_start_time); ?>"
                                                    class="form-control">
                                            </div>
                                        </div>
                                        <div class="col-md-4 mt-2">
                                            <div class="form-group form-input clockpicker"
                                                data-autoclose="true">
                                                <label class="form-label require">End Time</label>
                                                <input type="text" name="end_time" id="end_time"
                                                    value="<?php echo e($hseData->tr_end_time); ?>"
                                                    class="form-control">
                                            </div>
                                        </div>
                                        <div class="col-md-4 form-input mt-2">
                                            <label class="form-label require">Venue</label>
                                            <input type="text"
                                                name="tr_venue_desc"
                                                id="tr_venue_desc"
                                                class="form-control"
                                                value="<?php echo e(old('tr_venue_desc', $hseData->tr_venue_desc)); ?>">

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
                                                <option value="<?php echo e($key); ?>"
                                                    <?php echo e(in_array($key, $selectedEmpUnits) ? 'selected' : ''); ?>>
                                                    <?php echo e($value); ?>

                                                </option>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                            </select>

                                            <span class="text-danger emp_unit_error"
                                                style="font-size: 12px;"></span>
                                        </div>

                                        <div class="col-md-4 form-input">
                                            <label class="form-label require"><?php echo e(__('common.des_name')); ?></label>
                                            <select name="tr_emp_des[]" class="form-control select2" multiple id="tr_emp_design_id">
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $designation; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                <option value="<?php echo e($key); ?>"
                                                    <?php echo e(in_array($key, $selectedEmpDesigs) ? 'selected' : ''); ?>>
                                                    <?php echo e($value); ?>

                                                </option>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                            </select>

                                            <span class="text-danger emp_des_error"
                                                style="font-size: 12px;"></span>
                                        </div>



                                        <input type="hidden" id="existing_emp_ids"
                                            value="<?php echo e(implode(',', $selectedEmpIds)); ?>">

                                        <div class="col-md-4 form-input">
                                            <label class="form-label require">Employee Name</label>
                                            <select name="tr_emp_ids[]" id="tr_emp_ids" class="form-control select2" multiple>
                                            </select>

                                            <span class="text-danger emp_error" style="font-size: 12px;"></span>
                                        </div>
                                        <input type="hidden" name="deleted_other_emp_ids" id="deleted_other_emp_ids" value="">
                                        <div id="deleted_ids_container"></div>



                                    </div>

                                    <div class="row g-3" style="padding-top: 50px;">
                                        <div class="container-bg p-2 mb-2 d-flex justify-content-between align-items-center">
                                            <h5 class="mb-0">Other Employee Details</h5>
                                            <button type="button" class="btn btn-warning btn-sm addPersonInter text-black">
                                                Add
                                            </button>
                                        </div>

                                        <div class="container mt-4">

                                            <table class="table table-bordered align-middle">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th style="width:20%">Name</th>
                                                        <th style="width:25%">Phone Number</th>
                                                        <th style="width:20%">Remarks</th>
                                                        <th style="width:5%">Action</th>
                                                    </tr>
                                                </thead>

                                                <tbody class="visitor-wrapper">

                                                    
                                                    <tr class="no_data <?php echo e(($otherList->count() > 0) ? 'd-none' : ''); ?>">
                                                        <td colspan="4" class="text-center">
                                                            Click "Add" to Enter Details.
                                                        </td>
                                                    </tr>

                                                    
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($otherList) && $otherList->count() > 0): ?>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $otherList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                    <tr class="visitor-row">
                                                        
                                                        <input type="hidden" name="edit_other_emp_id[<?php echo e($i); ?>]" value="<?php echo e($row->tr_ev_auto_id); ?>">

                                                        <td>
                                                            <input type="text"
                                                                name="vst_name[<?php echo e($i); ?>]"
                                                                class="form-control vst_name"
                                                                value="<?php echo e($row->other_employee_name); ?>"
                                                                placeholder="Enter Employee Name">
                                                        </td>

                                                        <td>
                                                            <input type="number"
                                                                name="phone_number[<?php echo e($i); ?>]"
                                                                class="form-control phone_number"
                                                                value="<?php echo e($row->other_phone_number); ?>"
                                                                placeholder="Enter Phone Number">
                                                        </td>

                                                        <td>
                                                            <input type="text"
                                                                name="remarks[<?php echo e($i); ?>]"
                                                                class="form-control remarks"
                                                                value="<?php echo e($row->other_remarks); ?>"
                                                                placeholder="Enter Remarks">
                                                        </td>

                                                        <td class="text-center">
                                                            <button type="button"
                                                                class="btn btn-danger btn-sm removeRow"
                                                                data-id="<?php echo e($row->tr_ev_auto_id); ?>">
                                                                <i class="fa fa-trash"></i>
                                                            </button>
                                                        </td>
                                                    </tr>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                                    <tr class="visitor-row-template d-none">
                                                        <td>
                                                            <input type="text" name="vst_name[0]"
                                                                class="form-control vst_name"
                                                                placeholder="Enter Employee Name" disabled>
                                                        </td>
                                                        <td>
                                                            <input type="number" name="phone_number[0]"
                                                                class="form-control phone_number"
                                                                placeholder="Enter Phone Number" disabled>
                                                        </td>
                                                        <td>
                                                            <input type="text" name="remarks[0]"
                                                                class="form-control remarks"
                                                                placeholder="Enter Remarks" disabled>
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
            title: 'Are you sure?',
            text: "Do you want to delete this record?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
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
                    title: 'Deleted!',
                    text: 'Record removed successfully.',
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
            url: "<?php echo e(admin_url('trng/training/getempdetails')); ?>",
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
        var preselectedLocationId = "<?php echo e(encryptId($hseData->tr_area_id) ?? '0'); ?>";
        var preselectedUnitId = "<?php echo e(encryptId($hseData->tr_unit_id) ?? '0'); ?>";
        var preselectedDepartmentId = "<?php echo e(encryptId($hseData->tr_dept_id) ?? '0'); ?>";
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
                    tr_conducted_by: {
                        required: true,
                        minlength: 3
                    },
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
                        required: "Enter Faculty Name",
                        minlength: "Minimum 3 characters"
                    },
                    tr_title: {
                        required: "Enter Training Title",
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

            if ($("#trainingedit").valid()) {
                $("#action_type").val(0);
                $("#trainingedit").submit();
            }
        });

        $(".submit-buttons").on("click", function(e) {
            e.preventDefault();
            initializeValidation(false);

            if ($("#trainingedit").valid()) {
                $("#action_type").val(1);
                $("#trainingedit").submit();
            }
        });







    });
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\trng\training\edit.blade.php ENDPATH**/ ?>