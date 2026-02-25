<?php $__env->startSection('title', 'Incident Investigation'); ?>
<?php $__env->startSection('pageurl', admin_url('incident/investigation/list')); ?>
<?php $__env->startSection('content'); ?>
<style>
    .invalid-input {
        border: 1px solid red;
    }

    span#useeafterfix\[\]-error {
        padding: 86px;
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

    .addbodyparts {
        display: none;
    }

    canvas {
        pointer-events: none;
        position: absolute;
    }

    audio,
    canvas,
    progress,
    video {
        display: inline-block;
        vertical-align: baseline;
    }

    .imgmap_css_container {
        height: 250px !important;
        width: 250px !important;
    }

    .col-lg-4,
    .col-md-4,
    .col-sm-4 {
        float: left;
        position: relative;
        min-height: 1px;
        padding-right: 15px;
        padding-left: 15px;
    }

    .fa-trash-o {
        margin-top: 5px !important;
    }

    .fa-trash-o:before {
        color: red !important;
        content: "\f014" !important;
    }
</style>
<style>
    .newhr {
        margin-top: 15px;
        margin-bottom: 15px;
        border-color: white;
    }

    /*.card-header{
                                                            color: #fff;
                                                            background-color: ##203669;
                                                        }*/
    .card-header {
        background-color: #203669 !important;
    }

    .card-link {
        color: #fff;
    }

    .card-header a:hover {
        color: #fff;
    }

    .red {
        color: red;
    }

    .rootUps {
        width: 220%;
        height: 100%;
    }

    .sizeChnRq {
        font-size: 15.5px;
    }

    .sizeChnRqq {
        font-size: 15px;
    }

    .select2-container {
        width: 100% !important;
    }
    /*Toy button disable if not edit mode*/
    .readonly-action {
    pointer-events: none !important;
    opacity: 0.5 !important;
    cursor: not-allowed !important;
    }
</style>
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
                        <li class="breadcrumb-item" aria-current="page">Incident</li>
                        <li class="breadcrumb-item" aria-current="page">Investigation</li>
                        <li class="breadcrumb-item active" aria-current="page">Edit Incident Investigation</li>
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
                                        <h5 class="card-title">Edit Incident Investigation</h5>
                                    </div>
                                    <div class="ms-auto">
                                        <?php if (isset($component)) { $__componentOriginalac7f69088198ba705a69e62a8d0c30a0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalac7f69088198ba705a69e62a8d0c30a0 = $attributes; } ?>
<?php $component = App\View\Components\ButtonBack::resolve(['href' => ''.e(admin_url('incident/investigation/list')).''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                            <form method="POST" id="incident_report_edit"
                                action="<?php echo e(admin_url('incident/investigation/investUpdate')); ?>"
                                enctype="multipart/form-data">
                                <?php echo csrf_field(); ?>
                                <div class="row">
                                    <div>
                                        <div class="row g-3 border rounded m-2 p-2 pb-4">
                                             <div class="container-bg p-9">
                                                    <h5>1.Basic Facts</h5>
                                                </div>
                                            <div class="col-md-3">
                                                <div class="form-group form-input">
                                                    <label class="form-label require">Event Date</label>
                                                    <input type="date" id="eventDate" name="eventDate"
                                                        <?php if(true): echo 'disabled'; endif; ?> class="form-control"
                                                        value="<?php echo e($inc_nodif_data->event_date); ?>">
                                                    <span class="text-danger cert_start_date_error"
                                                        style="font-size: 12px;"></span>
                                                </div>
                                            </div>
                                            <input type="hidden" name="acc_prim_id" id="acc_prim_id"
                                                value="<?php echo e($incident_id); ?> ">
                                            <input type="hidden" name="incident_id" value="<?php echo $incident_id; ?>">
                                            <input type="hidden" name="incident_investigation_id"
                                                value="<?php echo $incident_investigation_id; ?>">
                                            <input type="hidden" name="eventTime" value="<?php echo $inc_nodif_data->event_time; ?>">
                                            <input type="hidden" name="eventDate" value="<?php echo $inc_nodif_data->event_date; ?>">
                                            <div class="col-md-3">
                                                <div class="form-group clockpicker" data-autoclose="true">
                                                    <label class="form-label require">Event Time</label>
                                                    <input type="text" class="form-control" name="eventTime"
                                                        <?php if(true): echo 'disabled'; endif; ?>
                                                        value="<?php echo e($inc_nodif_data->event_time); ?>">
                                                    <span class="text-danger cert_end_date_error"
                                                        style="font-size: 12px;"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group form-input">
                                                    <label
                                                        class="form-label require"><?php echo e(__('common.company_name')); ?></label>
                                                    <select name="cont_company" id="cont_company"
                                                        <?php if(true): echo 'disabled'; endif; ?>
                                                        class=" form-control select2" style="width: 100%">
                                                        <option value=""><?php echo e(__('common.select_comp')); ?>

                                                        </option>
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $companyList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $list): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                        <option value="<?php echo e(encryptId($list->id)); ?>"
                                                            <?php if($inc_nodif_data->company_id == $list->id): ?> selected <?php endif; ?>>
                                                            <?php echo e($list->company_name); ?>

                                                        </option>
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                    </select>
                                                    <span class="text-danger cont_company_error"
                                                        style="font-size: 12px;"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group form-input">
                                                    <label
                                                        class="form-label require"><?php echo e(__('common.loc_name')); ?></label>
                                                    <select name="cont_location" id="cont_location"
                                                        <?php if(true): echo 'disabled'; endif; ?>
                                                        class=" form-control select2" style="width: 100%">
                                                        <option value=""><?php echo e(__('common.select_loc')); ?>

                                                        </option>
                                                    </select>
                                                    <span class="text-danger cont_location_error"
                                                        style="font-size: 12px;"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group form-input">
                                                    <label
                                                        class="form-label require"><?php echo e(__('common.unit_name')); ?></label>
                                                    <select name="cont_unit" id="cont_unit"
                                                        <?php if(true): echo 'disabled'; endif; ?>
                                                        class=" form-control select2" style="width: 100%">
                                                        <option value=""><?php echo e(__('common.select_unit')); ?>

                                                        </option>
                                                    </select>
                                                    <span class="text-danger cont_unit_error"
                                                        style="font-size: 12px;"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group form-input">
                                                    <label
                                                        class="form-label require"><?php echo e(__('common.dept_name')); ?></label>
                                                    <select name="cont_dept" id="cont_dept"
                                                        <?php if(true): echo 'disabled'; endif; ?>
                                                        class=" form-control select2" style="width: 100%">
                                                        <option value=""><?php echo e(__('common.select_dept')); ?>

                                                        </option>
                                                    </select>
                                                    <span class="text-danger cont_dept_error"
                                                        style="font-size: 12px;"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group form-input">
                                                    <label class="form-label">Exact Location</label>
                                                    <input type="text" name="exactlocation" id='exactlocation'
                                                        <?php if(true): echo 'disabled'; endif; ?> class="form-control" readonly
                                                        placeholder="Enter Exact Location"
                                                        value="<?php echo e($inc_nodif_data->exact_location); ?>">
                                                    <span class="text-danger exactlocation_error"
                                                        style="font-size: 12px;"></span>
                                                </div>
                                            </div>
                                            <div class="row mt-2">
                                                <div class="col-md-3">
                                                    <label>Work related </label>
                                                    <div>
                                                        <div class="form-check-inline">
                                                            <input class="form-check-input" type="radio"
                                                                id="idworkrelatedY" name="workrelated"
                                                                value="Y"
                                                                <?php echo e($details['IncidentInvestigationData']['incident_work_related'] == 'Y' ? 'checked' : ''); ?>>

                                                            <label class="form-check-label" for="idworkrelatedY">
                                                                Yes
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <input class="form-check-input" type="radio"
                                                                id="idworkrelatedN" name="workrelated"
                                                                value="N"
                                                                <?php echo e($details['IncidentInvestigationData']['incident_work_related'] == 'N' ? 'checked' : ''); ?>>
                                                            <label class="form-check-label" for="idworkrelatedN">
                                                                No
                                                            </label>
                                                            
                                                        </div>
                                                        <span class="error idtype1error"></span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-12 m-b-5 mt-2">
                                                <label class="form-label require">Activity</label>
                                                <textarea cols="5" rows="3" class="form-control activity" name="activity" id="activity"><?php echo e($details['IncidentInvestigationData']['activity'] ?? ''); ?></textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="row g-3 border rounded m-2 p-2 pb-4">
                                             <div class="container-bg p-9">
                                                    <h5>2.Incident Classification</h5>
                                                </div>
                                            <div id="section_2" class="collapse multi-collapse show"
                                                data-parent="#accordion">
                                                <div class="card-body p-0">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <table>
                                                                <thead>
                                                                    <tr>
                                                                        <th colspan="3">
                                                                            Select All&nbsp;&nbsp;&nbsp;&nbsp;
                                                                            <input type="checkbox"
                                                                                class="checkAllClass">
                                                                        </th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <?php $i = 1; ?>
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $inc_class; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ic): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($i == 1 || $i % 3 == 1): ?>
                                                                    <tr>
                                                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                                                        <td>
                                                                            <input type="checkbox"
                                                                                name="CLASSFICATION_MST_ID[<?php echo e($ic['classfication_mst_id']); ?>]"
                                                                                id="nostyle_chk<?php echo e($i); ?>"
                                                                                class="incidentClass"
                                                                                value="<?php echo e($ic['classfication_mst_id']); ?>"
                                                                                <?php echo e(!empty($checkClassify) && in_array($ic['classfication_mst_id'], $checkClassify) ? 'checked' : ''); ?>>
                                                                            &nbsp;&nbsp;&nbsp;&nbsp;<?php echo e($ic['classfication_name']); ?>

                                                                        </td>

                                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($i % 3 == 0): ?>
                                                                    </tr>
                                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                                                    <?php $i++; ?>
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

                                                                    
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(($i - 1) % 3 != 0): ?>
                                                                    </tr>
                                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="row g-3 border rounded m-2 p-2 pb-4">
                                           <div class="container-bg p-9 d-flex justify-content-between align-items-center p-2 mb-2">
                                                    <h5>3. Supervisor/Superior details</h5>
                                                    <button type="button"
                                                        class="btn btn-warning btn-sm addPersonInter">
                                                        Add
                                                    </button>
                                                </div>
                                            <div class="row personInfo table-responsive">
                                                <table class="table table-bordered personInterTable1">
                                                    <thead>
                                                        <tr>
                                                            <th>Employee Name</th>
                                                            <th>Employee ID</th>
                                                            <th>Phone</th>
                                                            <th>Present</th>
                                                            <th>Actions</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                        $n = isset($details['superiorAllDetails'])
                                                        ? count($details['superiorAllDetails'])
                                                        : 0;
                                                        ?>
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php for($i = 0; $i < $n; $i++): ?>
                                                            <tr id="RowInterView<?php echo e($i); ?>">
                                                            <td>
                                                                <div>
                                                                    <select
                                                                        class="form-control select2 invesPersonName"
                                                                        name="superiorDatas[<?php echo e($i); ?>][supEmployeeName]"
                                                                        id="empSelect<?php echo e($i); ?>"
                                                                        data-index="<?php echo e($i); ?>">
                                                                        <option value="">Select - Emp
                                                                        </option>
                                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $employee; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $em): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                        <option
                                                                            value="<?php echo e($em->user_id); ?>"
                                                                            data-empid="<?php echo e($em->emp_id); ?>"
                                                                            data-role="<?php echo e($em->designation_name); ?>"
                                                                            data-roleid="<?php echo e($em->designation_id); ?>"
                                                                            data-phone="<?php echo e($em->mobile_no); ?>"
                                                                            <?php if(isset($details['superiorAllDetails'][$i]['name']) && $details['superiorAllDetails'][$i]['name']==$em->user_id): ?> selected <?php endif; ?>>
                                                                            <?php echo e($em->emp_name); ?>

                                                                        </option>
                                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                                    </select>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <input type="text"
                                                                    name="superiorDatas[<?php echo e($i); ?>][supEmployeeId]"
                                                                    class="form-control personEmpIds"
                                                                    id="suppersonEmpIds<?php echo e($i); ?>"
                                                                    value="<?php echo e(isset($details['superiorAllDetails'][$i]['emp_id']) ? $details['superiorAllDetails'][$i]['emp_id'] : ''); ?>"
                                                                    readonly>
                                                            </td>
                                                            <td>
                                                                <input type="text"
                                                                    name="superiorDatas[<?php echo e($i); ?>][mobile]"
                                                                    class="form-control perMobile"
                                                                    id="supperMobile<?php echo e($i); ?>"
                                                                    value="<?php echo e(isset($details['superiorAllDetails'][$i]['phone']) ? $details['superiorAllDetails'][$i]['phone'] : ''); ?>"
                                                                    readonly>
                                                            </td>
                                                            <td>
                                                                <div>
                                                                    <div class="form-check-inline">
                                                                        <input class="form-check-input"
                                                                            type="radio"
                                                                            id="idsuperiorPresentY<?php echo e($i); ?>"
                                                                            name="superiorDatas[<?php echo e($i); ?>][present]"
                                                                            value="Y"
                                                                            <?php if(isset($details['superiorAllDetails'][$i]['present']) && $details['superiorAllDetails'][$i]['present']=='Y' ): ?> checked <?php endif; ?>>
                                                                        <label class="form-check-label"
                                                                            for="idsuperiorPresentY<?php echo e($i); ?>">
                                                                            Yes
                                                                        </label>
                                                                    </div>
                                                                    <div class="form-check-inline">
                                                                        <input class="form-check-input"
                                                                            type="radio"
                                                                            id="idsuperiorPresentN<?php echo e($i); ?>"
                                                                            name="superiorDatas[<?php echo e($i); ?>][present]"
                                                                            value="N"
                                                                            <?php if(isset($details['superiorAllDetails'][$i]['present']) && $details['superiorAllDetails'][$i]['present']=='N' ): ?> checked <?php endif; ?>>
                                                                        <label class="form-check-label"
                                                                            for="idsuperiorPresentN<?php echo e($i); ?>">
                                                                            No
                                                                        </label>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($i == 0): ?>
                                                                <?php echo e(' - '); ?>

                                                                <?php else: ?>
                                                                <a href="javascript:void(0);"
                                                                    data-id="<?php echo e($details['superiorAllDetails'][$i]['incident_sup_id']); ?>"
                                                                    data-row="<?php echo e($i); ?>"
                                                                    class="recordDelete btn btn-danger btn-sm"
                                                                    style="border-radius: 2px; padding: 5px 10px; cursor: pointer;">
                                                                    <i class="fa fa-trash"></i>
                                                                </a>
                                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                            </td>
                                                            <input type="hidden"
                                                                class="form-control incident_sup_id"
                                                                value="<?php echo e(isset($details['superiorAllDetails'][$i]['incident_sup_id']) ? $details['superiorAllDetails'][$i]['incident_sup_id'] : ''); ?>"
                                                                name="superiorDatas[<?php echo e($i); ?>][incident_sup_id]"
                                                                id="incident_sup_id<?php echo e($i); ?>">
                                                            </tr>
                                                            <?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="row g-3 border rounded m-2 p-2 pb-4">
                                           <div class="container-bg p-9 d-flex justify-content-between align-items-center p-2 mb-2">
                                                    <h5>3a. Investigation Team
                                                    </h5>
                                                    <button type="button" class="btn btn-warning btn-sm addInvPer">
                                                        Add
                                                    </button>
                                                </div>
                                            <div class="row personInfo table-responsive">
                                                <table class="table table-bordered InvpersonInterTable2">
                                                    <thead>
                                                        <tr>
                                                            <th>Employee Name</th>
                                                            <th>Employee ID</th>
                                                            <th>Designation</th>
                                                            <th>Phone Number</th>
                                                            <th>Actions</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php $i = 0; ?>
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $investigation_emp; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $emp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                        
                                                        <tr id="RowInterView<?php echo e($i); ?>">
                                                            <td>
                                                                <select
                                                                    class="form-control InvPersonName select2"
                                                                    name="invesEmployeeInform[<?php echo e($i); ?>][employeeInvesName]"
                                                                    id="empSelecto<?php echo e($i); ?>"
                                                                    data-index="<?php echo e($i); ?>">
                                                                    <option value="">Select - Emp
                                                                    </option>
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $employee; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $em): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                    <option value="<?php echo e($em->user_id); ?>"
                                                                        data-empid="<?php echo e($em->emp_id); ?>"
                                                                        data-role="<?php echo e($em->designation_name); ?>"
                                                                        data-roleid="<?php echo e($em->designation_id); ?>"
                                                                        data-phone="<?php echo e($em->mobile_no); ?>"
                                                                        <?php echo e($em->user_id == $emp->emp_name ? 'selected' : ''); ?>>
                                                                        <?php echo e($em->emp_name); ?>

                                                                    </option>
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                                </select>
                                                            </td>
                                                            <td>
                                                                <input type="hidden"
                                                                    name="invesEmployeeInform[<?php echo e($i); ?>][incident_notify_person_id]"
                                                                    value="<?php echo $emp->incident_notify_person_id; ?>">
                                                                <input type="text"
                                                                    name="invesEmployeeInform[<?php echo e($i); ?>][invesEmployeeid]"
                                                                    class="form-control personEmpIds"
                                                                    id="InvpersonEmpIds<?php echo e($i); ?>"
                                                                    value="<?php echo e($emp->emp_id); ?>" readonly>
                                                            </td>
                                                            <td>
                                                                <input type="text"
                                                                    name="invesEmployeeInform[<?php echo e($i); ?>][invesDesignation]"
                                                                    class="form-control invesDesignation"
                                                                    id="InvperJobTitle<?php echo e($i); ?>"
                                                                    value="<?php echo e(getUserdesignation($emp->designation_id)); ?>"
                                                                    readonly>
                                                                <input type="hidden"
                                                                    name="invesEmployeeInform[<?php echo e($i); ?>][InvpersonJobTitleId]"
                                                                    id="InvpersonJobTitleId<?php echo e($i); ?>"
                                                                    value="<?php echo e($emp->designation_id); ?>">
                                                            </td>
                                                            <td>
                                                                <input type="text"
                                                                    name="invesEmployeeInform[<?php echo e($i); ?>][empMobile]"
                                                                    class="form-control empMobile"
                                                                    id="InvperMobile<?php echo e($i); ?>"
                                                                    value="<?php echo e($emp->phone_no); ?>" readonly>
                                                            </td>
                                                            <td>
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($i == 0): ?>
                                                                <?php echo e(' - '); ?>

                                                                <?php else: ?>
                                                                <a href="javascript:void(0);"
                                                                    data-id="<?php echo e($emp['inc_investigation_team_id']); ?>"
                                                                    data-row="<?php echo e($i); ?>"
                                                                    class="recordDelete_inv btn btn-danger btn-sm"
                                                                    style="border-radius: 2px; padding: 5px 10px; cursor: pointer;">
                                                                    <i class="fa fa-trash"></i>
                                                                </a>
                                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                                <input
                                                                    class="form-control inc_investigation_team_id"
                                                                    type="hidden" autocomplete="off"
                                                                    value="<?php echo e($emp['inc_investigation_team_id'] ?? ''); ?>"
                                                                    alt="<?php echo e($i); ?>"
                                                                    name="invesEmployeeInform[<?php echo e($i); ?>][inc_investigation_team_id]"
                                                                    id="inc_investigation_team_id<?php echo e($i); ?>">
                                                            </td>
                                                        </tr>
                                                        <?php $i++; ?>
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group form-input">
                                                    <label class="form-label">Investigation summary</label>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($details['incidentTeamSummary']->isNotEmpty()): ?>
                                                    <?php
                                                    $summary = $details['incidentTeamSummary']->first();
                                                    ?>

                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($summary->investigation_team_summary): ?>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($summary->file_name && $summary->file_path): ?>
                                                    <textarea class="form-control innvesticationSum" name="innvesticationSum" id="innvesticationSum">
                                                                            <img style="width: 200px; height: 150px;" id="docfileuploadincidentTeam" class="docfileupload"
                                                                                src="<?php echo e(asset($summary->file_path . '/' . $summary->file_name)); ?>">
                                                                        </textarea>
                                                    <?php else: ?>
                                                    <textarea class="form-control innvesticationSum" name="innvesticationSum" id="innvesticationSum" ckedit="ckeditor">
                                                                            <?php echo $summary->investigation_team_summary; ?>

                                                                        </textarea>
                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                    <?php else: ?>
                                                    <textarea class="form-control innvesticationSum" name="innvesticationSum" id="innvesticationSum" ckedit="ckeditor"></textarea>
                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="row g-3 border rounded m-2 p-2 pb-4">
                                             <div class="container-bg p-9">
                                                    <h5>4.Who informed about the incident</h5>
                                                </div>
                                            <div class="col-md-3">
                                                <div class="form-group form-input">
                                                    <label class="form-label">Employee ID</label>
                                                    <input type="text" name="employeeId" id='employeeId'
                                                        <?php if(true): echo 'disabled'; endif; ?> class="form-control"
                                                        value="<?php echo e($inc_nodif_data->ic_passport_no); ?>">
                                                    <span class="text-danger exactlocation_error"
                                                        style="font-size: 12px;"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group form-input">
                                                    <label class="form-label">Name</label>
                                                    <input type="text" name="empName" id='empName'
                                                        <?php if(true): echo 'disabled'; endif; ?> class="form-control"
                                                        value="<?php echo e($inc_nodif_data->event_report_name); ?>">
                                                    <span class="text-danger exactlocation_error"
                                                        style="font-size: 12px;"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group form-input">
                                                    <label class="form-label">Designation</label>
                                                    <input type="text" name="designation" id='designation'
                                                        <?php if(true): echo 'disabled'; endif; ?> class="form-control"
                                                        value="<?php echo e(getUserdesignation($inc_nodif_data->event_report_designation)); ?>">
                                                    <span class="text-danger exactlocation_error"
                                                        style="font-size: 12px;"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group form-input">
                                                    <label class="form-label">Phone no</label>
                                                    <input type="text" name="empPhnNo" id='empPhnNo'
                                                        <?php if(true): echo 'disabled'; endif; ?> class="form-control"
                                                        value="<?php echo e($inc_nodif_data->phone_no); ?>">
                                                    <span class="text-danger exactlocation_error"
                                                        style="font-size: 12px;"></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="row g-3 border rounded m-2 p-2 pb-4">
                                            <div class="container-bg p-9">
                                                    <h5>5. Was an authority Involved</h5>
                                                </div>
                                            <div id="section_5" class="collapse multi-collapse show"
                                                data-parent="#accordion">
                                                <div class="col-md-3">
                                                    <label></label>
                                                    <div>
                                                        <div class="form-check-inline">
                                                            <input class="form-check-input" type="radio"
                                                                id="idauthorityzY" value="Y"
                                                                <?php echo e(isset($details['IncidentInvestigationData']['inc_authority_involved']) &&
                                                                        $details['IncidentInvestigationData']['inc_authority_involved'] == 'Y'
                                                                            ? 'checked'
                                                                            : ''); ?>

                                                                name="authorityInvol">
                                                            <label class="form-check-label" for="idauthorityzY">
                                                                Yes
                                                            </label>
                                                        </div>
                                                        <div class="form-check-inline">
                                                            <input class="form-check-input" type="radio"
                                                                id="idauthorityzN" value="N"
                                                                <?php echo e(isset($details['IncidentInvestigationData']['inc_authority_involved']) &&
                                                                        $details['IncidentInvestigationData']['inc_authority_involved'] == 'N'
                                                                            ? 'checked'
                                                                            : ''); ?>

                                                                name="authorityInvol">
                                                            <label class="form-check-label" for="idauthorityzN">
                                                                No
                                                            </label>
                                                        </div>
                                                        <span class="error idtype1error"></span>
                                                    </div>
                                                </div>
                                                <div class="col-md-3 authorityInvolvedHide d-none">
                                                    <label></label>
                                                    <div>
                                                        <input class="form-control authorityInvolved"
                                                            type="text"
                                                            value="<?php echo e(isset($details['IncidentInvestigationData']['authority_involved_detail']) ? $details['IncidentInvestigationData']['authority_involved_detail'] : ''); ?>"
                                                            name="authorityInvolved" id="authorityInvolved">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    

                                    
                                    <div>
                                        <div class="row g-3 border rounded m-2 p-2 pb-4">
                                             <div class="container-bg p-9">
                                                    <h5>6(a). Are there any person(s) injured?</h5>
                                                </div>

                                            <div class="col-md-12">
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input injuredPersonRadio"
                                                        type="radio" name="hasInjuredPersons" id="injuredYes"
                                                        value="Y"
                                                        <?php echo e(isset($details['IncidentInvestigationData']['injured_person']) &&
                                                                $details['IncidentInvestigationData']['injured_person'] == 'Y'
                                                                    ? 'checked'
                                                                    : ''); ?>>

                                                    <label class="form-check-label" for="injuredYes">Yes</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input injuredPersonRadio"
                                                        type="radio" name="hasInjuredPersons" id="injuredNo"
                                                        value="N"
                                                        <?php echo e(isset($details['IncidentInvestigationData']['injured_person']) &&
                                                                $details['IncidentInvestigationData']['injured_person'] == 'N'
                                                                    ? 'checked'
                                                                    : ''); ?>>
                                                    <label class="form-check-label" for="injuredNo">No</label>
                                                </div>
                                            </div>

                                            <div class="InjuredpersonContainer" style="display: none;">

                                                 <div class="container-bg p-9 d-flex justify-content-between align-items-center p-2 mb-2 mt-3">
                                                    <h5>Injured Person (IP) Details (provide the
                                                        details of all IPs involved) -
                                                        Employee</h5>
                                                        <button type="button"
                                                        class="btn btn-warning btn-sm addPersonInjured">Add</button>
                                                </div>


                                                <table class="table table-bordered border">
                                                    <tbody>
                                                        <tr>
                                                            <td colspan="4">
                                                                <div class="row personInterRow" data-index="0">
                                                                    <div class="col-md-3">
                                                                        <label>Employee Name</label>
                                                                        <select
                                                                            class="form-control select2 injPersonName"
                                                                            alt="0"
                                                                            name="injDatas[0][perEmployeeName]"
                                                                            id="perEmployeeName0">
                                                                            <option value="">Select -
                                                                                Employee</option>
                                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $Empdetailswithdept; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $em): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                            <option
                                                                                value="<?php echo e($em->user_id); ?>"
                                                                                data-emp_id="<?php echo e($em->emp_id); ?>"
                                                                                data-dept_id="<?php echo e($em->department_id); ?>"
                                                                                data-dept_name="<?php echo e($em->department_name); ?>"
                                                                                data-desig_id="<?php echo e($em->designation_id); ?>"
                                                                                data-desig_name="<?php echo e($em->designation_name); ?>">
                                                                                <?php echo e($em->emp_name); ?>

                                                                            </option>
                                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                                        </select>
                                                                        <input type="hidden"
                                                                            name="injDatas[0][id]"
                                                                            id="injPersonId0" value="">
                                                                        <input type="hidden"
                                                                            name="injDatas[0][inc_id]"
                                                                            id="injPersonIncId0" value="">
                                                                        <input type="hidden"
                                                                            name="injDatas[0][inc_inv_id]"
                                                                            id="injPersonIncInvId0"
                                                                            value="">
                                                                    </div>
                                                                    <div class="col-md-3">
                                                                        <label>Employee ID</label>
                                                                        <input type="text"
                                                                            name="injDatas[0][perEmployeeId]"
                                                                            class="form-control injEmpIds"
                                                                            id="injEmpIds0" value=""
                                                                            readonly>
                                                                    </div>
                                                                    <div class="col-md-3">
                                                                        <label>Designation</label>
                                                                        <input type="text"
                                                                            name="injDatas[0][personJobTitle]"
                                                                            class="form-control injJobTitle"
                                                                            id="injJobTitle0" value=""
                                                                            readonly>
                                                                        <input type="hidden"
                                                                            name="injDatas[0][perEmployeedesigid]"
                                                                            id="injdesid0" value="">
                                                                        <input type="hidden" alt="0"
                                                                            name="injDatas[0][personJobTitleId]"
                                                                            class="form-control"
                                                                            id="injJobTitleId0" value="0"
                                                                            readonly>
                                                                    </div>
                                                                    <div class="col-md-3 d-flex align-items-end">
                                                                        <span
                                                                            class="input-group-addon injury-btn btn btn-info "
                                                                            data-id="0" data-injid=""
                                                                            data-injuryid="0" attr_emp=""
                                                                            alt="0"><i class="fa fa-male"
                                                                                aria-hidden="true"></i></span>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="4">
                                                                <div class="row">
                                                                    <div class="col-md-3 mt-2">
                                                                        <label>Department</label>
                                                                        <input type="hidden"
                                                                            name="injDatas[0][perEmployeeDeptid]"
                                                                            id="injdeptid0" value="">
                                                                        <input type="text" readonly
                                                                            name="injDatas[0][perEmployeeDeptname]"
                                                                            id="injdeptname0" value=""
                                                                            class="form-control">
                                                                    </div>
                                                                    <div class="col-md-3 mt-2">
                                                                        <label>Department Head</label>
                                                                        <input type="hidden"
                                                                            name="injDatas[0][perEmployeeDepthodid]"
                                                                            id="injhodid0" value="">
                                                                        <input type="text" readonly
                                                                            name="injDatas[0][perEmployeeDepthodname]"
                                                                            id="injhodname0" value=""
                                                                            class="form-control">
                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>


                                    

                                    <div>
                                        <?php $j = 0; ?>
                                        <div class="row g-3 border rounded m-2 p-2 pb-4">
                                              <div class="container-bg p-9">
                                                    <h5>6(b). Are there any Contractor/Visitor person(s) injured?</h5>
                                                </div>

                                            <div class="col-md-12">
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input injuredContractorRadio"
                                                        type="radio" name="hasInjuredContractors"
                                                        id="injuredContractorYes" value="Y"
                                                        <?php echo e(isset($details['IncidentInvestigationData']['injured_person_cont']) &&
                                                                $details['IncidentInvestigationData']['injured_person_cont'] == 'Y'
                                                                    ? 'checked'
                                                                    : ''); ?>>
                                                    <label class="form-check-label"
                                                        for="injuredContractorYes">Yes</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input injuredContractorRadio"
                                                        type="radio" name="hasInjuredContractors"
                                                        id="injuredContractorNo" value="N"
                                                        <?php echo e(isset($details['IncidentInvestigationData']['injured_person_cont']) &&
                                                                $details['IncidentInvestigationData']['injured_person_cont'] == 'N'
                                                                    ? 'checked'
                                                                    : ''); ?>>
                                                    <label class="form-check-label"
                                                        for="injuredContractorNo">No</label>
                                                </div>
                                            </div>

                                            <div class="ContractorpersonContainer" style="display: none;">

                                                  <div class="container-bg p-9 d-flex justify-content-between align-items-center p-2 mb-2 mt-3">
                                                    <h5>Injured Person (IP) Details (provide the
                                                        details of all IPs involved) -
                                                        Contractor/Visitor</h5>
                                                          <button type="button"
                                                        class="btn btn-warning btn-sm addContractorInter">Add</button>
                                                </div>
                                                <table class="table table-bordered border mb-0">
                                                    <input type="hidden"
                                                        name="contractorDatas[<?php echo e($j); ?>][id]"
                                                        id="contractorId<?php echo e($j); ?>" value="">
                                                    <input type="hidden"
                                                        name="contractorDatas[<?php echo e($j); ?>][inc_id]"
                                                        id="contractorIncId<?php echo e($j); ?>" value="">
                                                    <input type="hidden"
                                                        name="contractorDatas[<?php echo e($j); ?>][inc_inv_id]"
                                                        id="contractorIncInvId<?php echo e($j); ?>"
                                                        value="">
                                                    <thead>
                                                        <tr>
                                                            <th width="30%">Contractor/Visitor Name</th>
                                                            <th width="25%">Phone</th>
                                                            <th width="25%">Designation</th>
                                                            <th width="20%">Actions</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <!-- First Contractor Row -->
                                                        <tr>
                                                            <td>
                                                                <input type="text"
                                                                    name="contractorDatas[<?php echo e($j); ?>][contractorName]"
                                                                    class="form-control form-control-sm contractorName"
                                                                    id="contractorName<?php echo e($j); ?>">
                                                            </td>
                                                            <td>
                                                                <input type="text"
                                                                    name="contractorDatas[<?php echo e($j); ?>][contractorPhone]"
                                                                    class="form-control form-control-sm contractorPhone"
                                                                    id="contractorPhone<?php echo e($j); ?>">
                                                            </td>
                                                            <td>
                                                                <input type="text"
                                                                    name="contractorDatas[<?php echo e($j); ?>][contractorDesignation]"
                                                                    class="form-control form-control-sm contractorDesignation"
                                                                    id="contractorDesignation<?php echo e($j); ?>">
                                                            </td>
                                                            <td class="text-center">
                                                                <div class="btn-group btn-group-sm">
                                                                    <button type="button"
                                                                        class="btn btn-info contractor-injury-btn"
                                                                        data-id="<?php echo e($j); ?>"
                                                                        data-injid="" data-injuryid="0"
                                                                        attr_emp="" alt="<?php echo e($j); ?>"
                                                                        title="Toe Image">
                                                                        <i class="fa fa-male"></i>
                                                                    </button>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <!-- Remarks Row -->
                                                        <tr>
                                                            <td colspan="4" class="p-2">
                                                                <div class="form-group mb-0">
                                                                    <label class="mb-1">Remarks</label>
                                                                    <input type="text"
                                                                        name="contractorDatas[<?php echo e($j); ?>][contractorRemark]"
                                                                        class="form-control form-control-sm contractorRemark"
                                                                        id="contractorRemark<?php echo e($j); ?>">
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="row g-3 border rounded m-2 p-2 pb-4">
                                           <div class="container-bg p-9">
                                                    <h5>7. Competency Records</h5>
                                                </div>
                                            <div class="col-md-12 m-b-5">
                                                <textarea cols="5" rows="2" class="form-control comment" name="description" id="description"><?php echo e($details['IncidentInvestigationData']['competency_records'] ?? ''); ?></textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="row g-3 border rounded m-2 p-2 pb-4">
                                            <div class="container-bg p-9 d-flex justify-content-between align-items-center p-2 mb-2">
                                                    <h5>8. Asset Details (Provide the details of all
                                                        assets involved)</h5>
                                                    <button type="button" class="btn btn-warning btn-sm addAssetDet">
                                                        Add
                                                    </button>
                                                </div>
                                            <div class="row">
                                                <div>
                                                    <div class="form-check-inline">
                                                        <input class="form-check-input" type="radio"
                                                            id="idassetDetailsY" name="assetDetails"
                                                            value="Y"
                                                            <?php echo e(isset($details['IncidentInvestigationData']['asset_details']) &&
                                                                    $details['IncidentInvestigationData']['asset_details'] == 'Y'
                                                                        ? 'checked'
                                                                        : ''); ?>>
                                                        <label class="form-check-label" for="idassetDetailsY">
                                                            Yes
                                                        </label>
                                                    </div>
                                                    <div class="form-check-inline">
                                                        <input class="form-check-input" type="radio"
                                                            id="idassetDetailsN" name="assetDetails"
                                                            value="N"
                                                            <?php echo e(isset($details['IncidentInvestigationData']['asset_details']) &&
                                                                    $details['IncidentInvestigationData']['asset_details'] == 'N'
                                                                        ? 'checked'
                                                                        : ''); ?>>
                                                        <label class="form-check-label" for="idassetDetailsN">
                                                            No
                                                        </label>
                                                    </div>
                                                    <span class="error idtype1error"></span>
                                                </div>
                                                <span class="error" id="assetDetail_error"></span>

                                                <?php
                                                $assetCount = isset($details['AssetAllDetails'])
                                                ? count($details['AssetAllDetails'])
                                                : 1;
                                                ?>

                                                <div
                                                    class="col-md-13 AssetDetailsHide mt-2 <?php echo e(isset($details['IncidentInvestigationData']['asset_details']) && $details['IncidentInvestigationData']['asset_details'] == 'Y' ? '' : 'd-none'); ?>">
                                                    <div class="row AssetInfo">
                                                        <table class="table table-bordered AssetTable">
                                                            
                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php for($i = 0; $i < $assetCount; $i++): ?>
                                                                <tbody id="uniqAsstId<?php echo e($i); ?>">
                                                                <tr id="RowAsset<?php echo e($i); ?>">
                                                                    <td>
                                                                        <label>Estimated Cost of Damage <span
                                                                                class="text-danger">*</span></label>
                                                                        <input type="text"
                                                                            name="assetDatas[<?php echo e($i); ?>][assetEstimate]"
                                                                            class="form-control assetEstimate"
                                                                            id="assetEstimate<?php echo e($i); ?>"
                                                                            maxlength="50"
                                                                            value="<?php echo e($details['AssetAllDetails'][$i]['est_cost_of_damage'] ?? ''); ?>">
                                                                    </td>
                                                                    <td>
                                                                        <label>Name of Operator/Driver/Vessel
                                                                            Master <span
                                                                                class="text-danger">*</span></label><br>
                                                                        <input type="text"
                                                                            name="assetDatas[<?php echo e($i); ?>][assetNameOfOperator]"
                                                                            class="form-control assetNameOfOperator"
                                                                            id="assetNameOfOperator<?php echo e($i); ?>"
                                                                            value="<?php echo e($details['AssetAllDetails'][$i]['name_of_operator_driver_master'] ?? ''); ?>">
                                                                    </td>
                                                                    <td>
                                                                        <label>Phone No <span
                                                                                class="text-danger">*</span></label><br>
                                                                        <input type="text"
                                                                            name="assetDatas[<?php echo e($i); ?>][assetPhone]"
                                                                            class="form-control assetPhone"
                                                                            id="assetPhone<?php echo e($i); ?>"
                                                                            maxlength="16" minlength="10"
                                                                            value="<?php echo e($details['AssetAllDetails'][$i]['phone_no'] ?? ''); ?>">
                                                                    </td>
                                                                    <td>
                                                                        <label class="OwnerClass">Owner/Company
                                                                            Name <span
                                                                                class="text-danger">*</span></label><br><br>
                                                                        <input type="text"
                                                                            name="assetDatas[<?php echo e($i); ?>][assetOwner]"
                                                                            class="form-control assetOwner"
                                                                            id="assetOwner<?php echo e($i); ?>"
                                                                            maxlength="100"
                                                                            value="<?php echo e($details['AssetAllDetails'][$i]['owner_comp_name'] ?? ''); ?>">
                                                                    </td>
                                                                    <td>
                                                                        <label>Plate No <span
                                                                                class="text-danger">*</span></label><br>
                                                                        <input type="text"
                                                                            name="assetDatas[<?php echo e($i); ?>][assetPlate]"
                                                                            class="form-control assetPlate"
                                                                            id="assetPlate<?php echo e($i); ?>"
                                                                            maxlength="20"
                                                                            value="<?php echo e($details['AssetAllDetails'][$i]['plate_no'] ?? ''); ?>">
                                                                    </td>
                                                                </tr>
                                                                <tr id="RowAsset<?php echo e($i); ?>">
                                                                    <td colspan="4">
                                                                        <label>Description <span
                                                                                class="text-danger">*</span></label>
                                                                        <textarea class="form-control assetDescription" name="assetDatas[<?php echo e($i); ?>][assetDescription]"
                                                                            id="assetDescription<?php echo e($i); ?>"><?php echo e($details['AssetAllDetails'][$i]['description'] ?? ''); ?></textarea>
                                                                    </td>
                                                                    <td>
                                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($i == 0): ?>
                                                                        <?php echo e(' - '); ?>

                                                                        <?php else: ?>
                                                                        <a href="javascript:void(0);"
                                                                            data-id="<?php echo e($details['AssetAllDetails'][$i]['inc_asset_detail_id']); ?>"
                                                                            data-row="<?php echo e($i); ?>"
                                                                            class="recordDelete_ass btn btn-danger btn-sm"
                                                                            style="border-radius: 2px; padding: 5px 10px; cursor: pointer;">
                                                                            <i class="fa fa-trash"></i>
                                                                        </a>
                                                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                                    </td>
                                                                    <input type="hidden"
                                                                        class="form-control inc_asset_detail_id"
                                                                        value="<?php echo e($details['AssetAllDetails'][$i]['inc_asset_detail_id'] ?? ''); ?>"
                                                                        name="assetDatas[<?php echo e($i); ?>][inc_asset_detail_id]"
                                                                        id="inc_asset_detail_id<?php echo e($i); ?>">
                                                                </tr>
                                                                </tbody>
                                                                <?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="row g-3 border rounded m-2 p-2 pb-4">
                                           <div class="container-bg p-9 d-flex justify-content-between align-items-center p-2 mb-2">
                                                    <h5> 9a. Persons Interviewed - Employee</h5>
                                                    <button type="button"
                                                        class="btn btn-warning btn-sm addPersonInterview">
                                                        Add
                                                    </button>
                                                </div>
                                            <div class="row personInfo table-responsive">
                                                <table class="table table-bordered personInterTable3">
                                                    <thead>
                                                        <tr>
                                                            <th>Employee Name</th>
                                                            <th>Employee ID</th>
                                                            <th>Designation</th>
                                                            <th>Phone Number</th>
                                                            <th>Actions</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <!-- Added tbody element -->
                                                        <?php $i = 0; ?>
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $details['personInterviewd']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $emp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                        <tr id="RowInterView<?php echo e($i); ?>">
                                                            <td>
                                                                <div>
                                                                    <select
                                                                        class="form-control InterPersonName select2"
                                                                        name="personDatas[<?php echo e($i); ?>][perEmployeeName]"
                                                                        id="empSelect2<?php echo e($i); ?>"
                                                                        data-index="<?php echo e($i); ?>">
                                                                        <option value="">Select - Emp
                                                                        </option>
                                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $employee; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $em): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                        <option
                                                                            value="<?php echo e($em->user_id); ?>"
                                                                            data-empid="<?php echo e($em->emp_id); ?>"
                                                                            data-role="<?php echo e($em->designation_name); ?>"
                                                                            data-roleid="<?php echo e($em->designation_id); ?>"
                                                                            data-phone="<?php echo e($em->mobile_no); ?>"
                                                                            <?php echo e($em->user_id == $emp->emp_name ? 'selected' : ''); ?>>
                                                                            <?php echo e($em->emp_name); ?>

                                                                        </option>
                                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                                    </select>

                                                                </div>
                                                            </td>
                                                            <td>
                                                                <input type="hidden"
                                                                    name="personDatas[<?php echo e($i); ?>][incident_notify_person_id]"
                                                                    value="<?php echo $emp->incident_notify_person_id; ?>">
                                                                <input type="text"
                                                                    name="personDatas[<?php echo e($i); ?>][perEmployeeId]"
                                                                    class="form-control personEmpIds"
                                                                    id="personEmpIds<?php echo e($i); ?>"
                                                                    value="<?php echo e($emp->emp_id); ?>" readonly>
                                                            </td>
                                                            <td>
                                                                <input type="text"
                                                                    name="personDatas[<?php echo e($i); ?>][personJobTitle]"
                                                                    class="form-control perJobTitle"
                                                                    id="perJobTitle<?php echo e($i); ?>"
                                                                    value="<?php echo e(getUserdesignation($emp->job_title)); ?>"
                                                                    readonly>
                                                                <input type="hidden"
                                                                    name="personDatas[<?php echo e($i); ?>][personJobTitleId]"
                                                                    id="personJobTitleId<?php echo e($i); ?>"
                                                                    value="<?php echo e($emp->job_title); ?>">
                                                            </td>
                                                            <td>
                                                                <input type="text"
                                                                    name="personDatas[<?php echo e($i); ?>][personMobile]"
                                                                    class="form-control personMobile"
                                                                    id="personMobile<?php echo e($i); ?>"
                                                                    value="<?php echo e($emp->phone); ?>" readonly>
                                                            </td>
                                                            <td>
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($i == 0): ?>
                                                                <?php echo e(' - '); ?>

                                                                <?php else: ?>
                                                                <a href="javascript:void(0);"
                                                                    data-id="<?php echo e($emp['invest_interviewed_detail_id']); ?>"
                                                                    data-row="<?php echo e($i); ?>"
                                                                    class="recordDelete_per_emp btn btn-danger btn-sm"
                                                                    style="border-radius: 2px; padding: 5px 10px; cursor: pointer;">
                                                                    <i class="fa fa-trash"></i>
                                                                </a>
                                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                                <input
                                                                    class="form-control invest_interviewed_detail_id"
                                                                    type="hidden" autocomplete="off"
                                                                    value="<?php echo e($emp['invest_interviewed_detail_id'] ?? ''); ?>"
                                                                    alt="<?php echo e($i); ?>"
                                                                    name="personDatas[<?php echo e($i); ?>][invest_interviewed_detail_id]"
                                                                    id="invest_interviewed_detail_id<?php echo e($i); ?>">
                                                            </td>
                                                        </tr>
                                                        <?php $i++; ?>
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="row g-3 border rounded m-2 p-2 pb-4">
                                              <div class="container-bg p-9 d-flex justify-content-between align-items-center p-2 mb-2">
                                                    <h5>9b. Persons Interviewed - Contractor</h5>
                                                    <button type="button"
                                                        class="btn btn-warning btn-sm addPersonconInter">
                                                        Add
                                                    </button>
                                                </div>
                                            <div class="row personInfo">
                                                <div class="col-md-12">
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered personconInterTable"
                                                            id="contractorTable">
                                                            <thead>
                                                                <tr>
                                                                    <th>Contractor Name</th>
                                                                    <th>Designation</th>
                                                                    <th>Phone Number</th>
                                                                    <th>Remarks</th>
                                                                    <th>Actions</th>
                                                                </tr>
                                                            </thead>
                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($details['personconInterviewd'])): ?>
                                                            <tbody>
                                                                <?php $i = 0; ?>
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $details['personconInterviewd']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $contractor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                <tr id="RowInterView<?php echo e($i); ?>">
                                                                    <td>
                                                                        <input type="hidden"
                                                                            name="personconDatas[<?php echo e($i); ?>][invest_interviewed_detail_id]"
                                                                            value="<?php echo $contractor->invest_interviewed_detail_id; ?>">
                                                                        <input type="text"
                                                                            name="personconDatas[<?php echo e($i); ?>][con_name]"
                                                                            class="form-control con_name"
                                                                            id="con_name<?php echo e($i); ?>"
                                                                            data-index="<?php echo e($i); ?>"
                                                                            value="<?php echo e($contractor->con_name); ?>">
                                                                    </td>
                                                                    <td>
                                                                        <input type="text"
                                                                            name="personconDatas[<?php echo e($i); ?>][DESIGNATION_NAME]"
                                                                            class="form-control DESIGNATION_NAME"
                                                                            id="DESIGNATION_NAME<?php echo e($i); ?>"
                                                                            value="<?php echo e($contractor->job_title); ?>">
                                                                    </td>
                                                                    <td>
                                                                        <div class="input-group">
                                                                            <input type="text"
                                                                                maxlength="16"
                                                                                minlength="10"
                                                                                name="personconDatas[<?php echo e($i); ?>][personMobile]"
                                                                                class="form-control perMobile"
                                                                                id="perMobile<?php echo e($i); ?>"
                                                                                value="<?php echo e($contractor->phone); ?>">
                                                                        </div>
                                                                    </td>
                                                                    <td>
                                                                        <input type="text"
                                                                            name="personconDatas[<?php echo e($i); ?>][remarks]"
                                                                            class="form-control remarks"
                                                                            id="remarks<?php echo e($i); ?>"
                                                                            data-index="<?php echo e($i); ?>"
                                                                            value="<?php echo e($contractor->remark); ?>">
                                                                    </td>
                                                                    <td>
                                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($i == 0): ?>
                                                                        <?php echo e(' - '); ?>

                                                                        <?php else: ?>
                                                                        <a href="javascript:void(0);"
                                                                            data-id="<?php echo e($contractor->invest_interviewed_detail_id); ?>"
                                                                            data-row="<?php echo e($i); ?>"
                                                                            class="recordDelete_per_con btn btn-danger btn-sm"
                                                                            style="border-radius: 2px; padding: 5px 10px; cursor: pointer;">
                                                                            <i class="fa fa-trash"></i>
                                                                        </a>
                                                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                                    </td>
                                                                </tr>
                                                                <?php $i++; ?>
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                            </tbody>
                                                            <?php else: ?>
                                                            <tbody>
                                                                <tr id="RowInterView0">
                                                                    <td>
                                                                        <input type="text"
                                                                            name="personconDatas[0][con_name]"
                                                                            class="form-control con_name"
                                                                            id="con_name0" data-index="0">
                                                                    </td>
                                                                    <td>
                                                                        <input type="text"
                                                                            name="personconDatas[0][DESIGNATION_NAME]"
                                                                            class="form-control DESIGNATION_NAME"
                                                                            id="DESIGNATION_NAME0">
                                                                    </td>
                                                                    <td>
                                                                        <input type="text" maxlength="16"
                                                                            minlength="10"
                                                                            name="personconDatas[0][personMobile]"
                                                                            class="form-control perMobile"
                                                                            id="perMobile0">
                                                                    </td>
                                                                    <td>
                                                                        <input type="text"
                                                                            name="personconDatas[0][remarks]"
                                                                            class="form-control remarks"
                                                                            id="remarks0" data-index="0">
                                                                    </td>
                                                                    <td></td>
                                                                </tr>
                                                            </tbody>
                                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="row g-3 border rounded m-2 p-2 pb-4">
                                           <div class="container-bg p-9 d-flex justify-content-between align-items-center p-2 mb-2">
                                                    <h5>10. Circumstances</h5>
                                                    <button type="button"
                                                        class="btn btn-warning btn-sm addCircumstance">
                                                        Add
                                                    </button>
                                                </div>
                                            <div id="section_9" class="collapse multi-collapse show"
                                                data-parent="#accordion">
                                                <div class="card-body">
                                                    <div class="row circumstanceInfo table-responsive">
                                                        <table class="table table-bordered circumstanceTable">
                                                            <?php
                                                            $n = isset($details['circumstanceDetails'])
                                                            ? count($details['circumstanceDetails'])
                                                            : 1;
                                                            // dd($details['circumstanceDetails']);
                                                            ?>
                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php for($i = 0; $i < $n; $i++): ?>
                                                                 <tr
                                                                id="RowCircumstance<?php echo e($i); ?>">
                                                                <td style="width: 17%;">
                                                                    <textarea cols="5" rows="2" class="form-control circumDescrOne"
                                                                        name="circumstanceDatas[<?php echo e($i); ?>][circumDescrOne]" id="circumDescrOne<?php echo e($i); ?>"><?php echo e($details['circumstanceDetails'][$i]['circumstance_desc'] ?? ''); ?></textarea>
                                                                </td>
                                                                <td style="width: 4%; text-align: center;">
                                                                    <i class="fas fa-arrow-right"
                                                                        style="font-size: 2em;"></i>
                                                                </td>
                                                                <td style="width: 17%;">
                                                                    <textarea cols="5" rows="2" class="form-control circumDescrTwo"
                                                                        name="circumstanceDatas[<?php echo e($i); ?>][circumDescrTwo]" id="circumDescrTwo<?php echo e($i); ?>"><?php echo e($details['circumstanceDetails'][$i]['circumstance_desc_two'] ?? ''); ?></textarea>
                                                                </td>
                                                                <td style="width: 4%; text-align: center;">
                                                                    <i class="fas fa-arrow-right"
                                                                        style="font-size: 2em;"></i>
                                                                </td>
                                                                <td style="width: 17%;">
                                                                    <textarea cols="5" rows="2" class="form-control circumDescrThree"
                                                                        name="circumstanceDatas[<?php echo e($i); ?>][circumDescrThree]" id="circumDescrThree<?php echo e($i); ?>"><?php echo e($details['circumstanceDetails'][$i]['circumstance_desc_three'] ?? ''); ?></textarea>
                                                                </td>
                                                                <td style="width: 4%; text-align: center;">
                                                                    <i class="fas fa-arrow-right"
                                                                        style="font-size: 2em;"></i>
                                                                </td>
                                                                <td style="width: 17%;">
                                                                    <textarea cols="5" rows="2" class="form-control circumDescrFour"
                                                                        name="circumstanceDatas[<?php echo e($i); ?>][circumDescrFour]" id="circumDescrFour<?php echo e($i); ?>"><?php echo e($details['circumstanceDetails'][$i]['circumstance_desc_four'] ?? ''); ?></textarea>
                                                                </td>
                                                                <td style="width: 4%; text-align: center;">
                                                                    <i class="fas fa-arrow-right"
                                                                        style="font-size: 2em;"></i>
                                                                </td>
                                                                <td style="width: 17%;">
                                                                    <textarea cols="5" rows="2" class="form-control circumDescrFive"
                                                                        name="circumstanceDatas[<?php echo e($i); ?>][circumDescrFive]" id="circumDescrFive<?php echo e($i); ?>"><?php echo e($details['circumstanceDetails'][$i]['circumstance_desc_five'] ?? ''); ?></textarea>
                                                                </td>
                                                                <td style="width: 3%; text-align: center;">
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($i == 0): ?>
                                                                    <?php echo e(' - '); ?>

                                                                    <?php else: ?>
                                                                    <a href="javascript:void(0);"
                                                                        data-id="<?php echo e($details['circumstanceDetails'][$i]['inc_circumstance_info']); ?>"
                                                                        data-row="<?php echo e($i); ?>"
                                                                        class="recordDelete_cir btn btn-danger btn-sm"
                                                                        style="border-radius: 2px; padding: 5px 10px; cursor: pointer;">
                                                                        <i class="fa fa-trash"></i>
                                                                    </a>
                                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                                </td>
                                                                <input type="hidden"
                                                                    class="form-control count_column"
                                                                    value="<?php echo e($i); ?>"
                                                                    name="circumstanceDatas[<?php echo e($i); ?>][count_column]"
                                                                    id="count_column<?php echo e($i); ?>">
                                                                <input type="hidden"
                                                                    class="form-control inc_circumstance_info"
                                                                    value="<?php echo e($details['circumstanceDetails'][$i]['inc_circumstance_info'] ?? ''); ?>"
                                                                    name="circumstanceDatas[<?php echo e($i); ?>][inc_circumstance_info]"
                                                                    id="inc_circumstance_info<?php echo e($i); ?>">
                                                                </tr>
                                                                <?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="row g-3 border rounded m-2 p-2 pb-4">
                                          <div class="container-bg p-9">
                                                    <h5>11. Immediate Causes</h5>
                                                </div>
                                            <div class="col-md-12">
                                                <textarea name="immuediateCause" id="immuediateCause" ckedit="ckeditor"><?php echo e($details['IncidentInvestigationData']['immediate_causes'] ?? ''); ?></textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="row g-3 border rounded m-2 p-2 pb-4">
                                              <div class="container-bg p-9">
                                                    <h5>12. Possible Root Causess</h5>
                                                </div>
                                            <div class="col-md-12">
                                                <textarea name="possibleCause" id="possibleCause" ckedit="ckeditor"><?php echo e($details['IncidentInvestigationData']['possible_root_causes'] ?? ''); ?></textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="row g-3 border rounded m-2 p-2 pb-4">
                                             <div class="container-bg p-9">
                                                    <h5>13. Contributing Causal Factors</h5>
                                                </div>
                                            <div class="col-md-12">
                                                <textarea name="contributingCause" id="contributingCause" ckedit="ckeditor"><?php echo e($details['IncidentInvestigationData']['contribute_causal_factor'] ?? ''); ?></textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="row g-3 border rounded m-2 p-2 pb-4">
                                           <div class="container-bg p-9">
                                                    <h5>14. Root cause analysis</h5>
                                                </div>
                                            <div class="col-md-12">
                                                <textarea name="userfile" id="userfile" ckedit="ckeditor"><?php echo e($details['rootUpload']->description ?? ''); ?></textarea>
                                                <input type="hidden" name="invest_attachment_id"
                                                    value="<?php echo e($details['rootUpload']->invest_attachment_id ?? ''); ?>">
                                            </div>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="row g-3 border rounded m-2 p-2 pb-4">
                                             <div class="container-bg p-9">
                                                    <h5>15. Was the Hazard/Risk Identified ?</h5>
                                                </div>
                                            <div>
                                                <div class="form-check-inline">
                                                    <input class="form-check-input" type="radio" value="Y"
                                                        id="idhazardIdentyY" name="hazardRisk"
                                                        <?php echo e(isset($details['IncidentInvestigationData']['hazard_risk_identify']) &&
                                                                $details['IncidentInvestigationData']['hazard_risk_identify'] == 'Y'
                                                                    ? 'checked'
                                                                    : ''); ?>>
                                                    <label class="form-check-label" for="idhazardIdentyY">
                                                        Yes
                                                    </label>
                                                </div>
                                                <div class="form-check-inline">
                                                    <input class="form-check-input" type="radio" value="N"
                                                        id="idhazardIdentyN" name="hazardRisk"
                                                        <?php echo e(isset($details['IncidentInvestigationData']['hazard_risk_identify']) &&
                                                                $details['IncidentInvestigationData']['hazard_risk_identify'] == 'N'
                                                                    ? 'checked'
                                                                    : ''); ?>>
                                                    <label class="form-check-label" for="idhazardIdentyN">
                                                        No
                                                    </label>
                                                </div>
                                                <span class="error idtype1error"></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="row g-3 border rounded m-2 p-2 pb-4">
                                            <div class="container-bg p-9 d-flex justify-content-between align-items-center p-2 mb-2">
                                                    <h5>16. Action Plan (All action to be transferred
                                                        to "Incident/Accident Tracking and Recording Register")</h5>
                                                    <button type="button"
                                                        class="btn btn-warning btn-sm addActionPlanDet">
                                                        Add
                                                    </button>
                                                </div>

                                            <div class="table-responsive">
                                                <table class="table table-bordered ActivePlanTable">
                                                    <tbody>
                                                        <?php
                                                        $n = isset($details['activePlanAllDetails'])
                                                        ? count($details['activePlanAllDetails'])
                                                        : 1;
                                                        ?>

                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php for($i = 0; $i < $n; $i++): ?>
                                                            <tr id="RowActionPlan<?php echo e($i); ?>">
                                                            <td>
                                                                <label>Corrective / Preventive <span
                                                                        class="text-danger">*</span></label>
                                                                <textarea cols="5" rows="2" class="form-control activePreventive"
                                                                    name="activePlanDatas[<?php echo e($i); ?>][activePreventive]" id="activePreventive<?php echo e($i); ?>"><?php echo e($details['activePlanAllDetails'][$i]['ca_pa_desc'] ?? ''); ?>

                                                                </textarea>
                                                            </td>

                                                            <td>
                                                                <label>Responsibility (by whom?) <span
                                                                        class="text-danger">*</span></label>
                                                                <select
                                                                    class="form-control activeResponName select2"
                                                                    name="activePlanDatas[<?php echo e($i); ?>][activeResponName]">
                                                                    <option value="">Select - Emp
                                                                    </option>
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $employee; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $emp_name): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                    <option
                                                                        value="<?php echo e(encryptId($emp_name->user_id)); ?>"
                                                                        data-name="<?php echo e($emp_name->emp_name); ?>"
                                                                        <?php if(isset($details['activePlanAllDetails'][$i]['resposibility_id']) &&
                                                                        $details['activePlanAllDetails'][$i]['resposibility_id']==$emp_name->user_id): ?> selected <?php endif; ?>>
                                                                        <?php echo e($emp_name->emp_name); ?>

                                                                    </option>
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                                </select>
                                                            </td>

                                                            <td>
                                                                <label>Date by when <span
                                                                        class="text-danger">*</span></label>
                                                                <input type="text"
                                                                    name="activePlanDatas[<?php echo e($i); ?>][activeDate]"
                                                                    class="form-control datepick"
                                                                    autocomplete="off"
                                                                    value="<?php echo e(isset($details['activePlanAllDetails'][$i]['date_by_when'])
                                                                                    ? date('d-m-Y', strtotime($details['activePlanAllDetails'][$i]['date_by_when']))
                                                                                    : ''); ?>" />
                                                            </td>

                                                            <td>
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($i == 0): ?>
                                                                <?php echo e(' - '); ?>

                                                                <?php else: ?>
                                                                <a href="javascript:void(0);"
                                                                    data-id="<?php echo e($details['activePlanAllDetails'][$i]['action_plan_id']); ?>"
                                                                    data-row="<?php echo e($i); ?>"
                                                                    class="recordDelete_act btn btn-danger btn-sm"
                                                                    style="border-radius: 2px; padding: 5px 10px; cursor: pointer;">
                                                                    <i class="fa fa-trash"></i>
                                                                </a>
                                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                                            </td>

                                                            <td>
                                                                <div class="btn btn-warning btn-sm AtarPageInsert"
                                                                    id="AtarPageInsert<?php echo e($i); ?>"
                                                                    attr_oldcapa="<?php echo e($details['activePlanAllDetails'][$i]['ca_pa_desc'] ?? ''); ?>"
                                                                    attr_r="<?php echo e($details['activePlanAllDetails'][$i]['action_plan_id'] ?? ''); ?>"
                                                                    alt="<?php echo e($i); ?>"
                                                                    style="pointer-events: none;"
                                                                    title="Please enter corrective/preventive action">
                                                                    Report to ATAR
                                                                </div>
                                                                <input type="hidden"
                                                                    name="AtarPageInsertId<?php echo e($i); ?>"
                                                                    value="<?php echo e($i); ?>">
                                                            </td>
                                                            <input type="hidden"
                                                                name="activePlanDatas[<?php echo e($i); ?>][action_plan_id]"
                                                                value="<?php echo e($details['activePlanAllDetails'][$i]['action_plan_id'] ?? ''); ?>">
                                                            </tr>
                                                            <?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                    </tbody>
                                                </table>
                                                <div class="alert-msg"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="row g-3 border rounded m-2 p-2 pb-4">
                                              <div class="container-bg p-9 d-flex justify-content-between align-items-center p-2 mb-2">
                                                    <h5>17. Attachments (Witness statement, training
                                                        record, photo/sketch, division report etc)</h5>
                                                    <button type="button"
                                                        class="btn btn-warning btn-sm addAttachDetails">
                                                        <i class="fas fa-plus"></i> Add
                                                    </button>
                                                </div>
                                            <div class="row AttachInfo table-responsive">
                                                <table class="table table-bordered AttachTable">
                                                    <tbody>
                                                        <?php
                                                        $n = isset($details['attachAllDetail'])
                                                        ? count($details['attachAllDetail'])
                                                        : 1;
                                                        ?>
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php for($i = 0; $i < $n; $i++): ?>
                                                            <tr id="RowAttach<?php echo e($i); ?>">
                                                            <td width="40%">
                                                                <label>File <span
                                                                        class="text-danger">*</span></label>
                                                                <div class="form-group form-input">
                                                                    <div class="fileinput fileinput-new mb-0"
                                                                        data-provides="fileinput">
                                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($details['attachAllDetail'][$i]['file_name']) && $details['attachAllDetail'][$i]['file_name']): ?>
                                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(in_array(strtolower($details['attachAllDetail'][$i]['file_ext']), ['jpg', 'jpeg', 'png', 'gif'])): ?>
                                                                        <div class="fileinput-preview img-thumbnail"
                                                                            data-trigger="fileinput"
                                                                            style="width: 200px; height: 150px;">
                                                                          <img src="<?php echo e(asset($details['attachAllDetail'][$i]['file_path'] . '/' . $details['attachAllDetail'][$i]['file_name'])); ?>"
                                                                            class="img-fluid" />

                                                                        </div>
                                                                        <?php else: ?>
                                                                        <div class="fileinput-preview img-thumbnail"
                                                                            data-trigger="fileinput"
                                                                            style="width: 200px; height: 150px;">
                                                                            <img src="<?php echo e(asset('assets/images/photo.png')); ?>"
                                                                                class="img-fluid" />

                                                                        </div>
                                                                          <div class="mt-2">
                                                                                <a target="_blank"
                                                                                    href="<?php echo e(asset($details['attachAllDetail'][$i]['file_path'] . '/' . $details['attachAllDetail'][$i]['file_name'])); ?>"
                                                                                    class="btn btn-sm btn-info">

                                                                                    View PDF File
                                                                                </a>
                                                                            </div>
                                                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                                        <?php else: ?>
                                                                        <div class="fileinput-preview img-thumbnail"
                                                                            data-trigger="fileinput"
                                                                            style="width: 200px; height: 150px;">
                                                                            <img src="<?php echo e(asset('assets/images/photo.png')); ?>"
                                                                                class="img-fluid" />
                                                                        </div>
                                                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                                        <div class="mt-2">
                                                                            <span class="btn-file"
                                                                                style="display: inline-block;">
                                                                                <span
                                                                                    class="btn btn-sm btn-primary fileinput-new">
                                                                                    <i
                                                                                        class="fas fa-upload"></i>
                                                                                    Select File
                                                                                </span>
                                                                                <span
                                                                                    class="btn btn-sm btn-warning fileinput-exists">
                                                                                    <i
                                                                                        class="fas fa-sync-alt"></i>
                                                                                    Change
                                                                                </span>
                                                                                <input type="file"
                                                                                    accept="image/*,application/pdf"
                                                                                    name="attachments[<?php echo e($i); ?>][file]"
                                                                                    class="form-control other_competency_certi">
                                                                            </span>
                                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($details['attachAllDetail'][$i]['file_name']) && $details['attachAllDetail'][$i]['file_name']): ?>
                                                                            <a href="#"
                                                                                class="btn btn-sm btn-danger fileinput-exists"
                                                                                data-dismiss="fileinput">
                                                                                Remove
                                                                            </a>
                                                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                                        </div>
                                                                        <small
                                                                            class="form-text text-muted">Allowed
                                                                            types: JPG, PNG, PDF (Max
                                                                            2MB)</small>
                                                                        <span
                                                                            class="error fileuploaderror text-danger"></span>
                                                                    </div>

                                                                    <input type="hidden"
                                                                        name="attachments[<?php echo e($i); ?>][file_name]"
                                                                        value="<?php echo e($details['attachAllDetail'][$i]['file_name'] ?? ''); ?>">
                                                                    <input type="hidden"
                                                                        name="attachments[<?php echo e($i); ?>][file_path]"
                                                                        value="<?php echo e($details['attachAllDetail'][$i]['file_path'] ?? ''); ?>">
                                                                    <input type="hidden"
                                                                        name="attachments[<?php echo e($i); ?>][file_size]"
                                                                        value="<?php echo e($details['attachAllDetail'][$i]['file_size'] ?? ''); ?>">
                                                                    <input type="hidden"
                                                                        name="attachments[<?php echo e($i); ?>][file_ext]"
                                                                        value="<?php echo e($details['attachAllDetail'][$i]['file_ext'] ?? ''); ?>">
                                                                    <input type="hidden"
                                                                        name="attachments[<?php echo e($i); ?>][invest_attachment_id]"
                                                                        value="<?php echo e($details['attachAllDetail'][$i]['invest_attachment_id'] ?? ''); ?>">
                                                                </div>
                                                            </td>

                                                            <td width="50%">
                                                                <label>Description <span
                                                                        class="text-danger">*</span></label>
                                                                <textarea class="form-control" name="attachments[<?php echo e($i); ?>][description]" rows="4"
                                                                    placeholder="Enter file description..."><?php echo e($details['attachAllDetail'][$i]['description'] ?? ''); ?></textarea>
                                                                
                                                            </td>

                                                            <td width="10%" class="align-middle">
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($i == 0): ?>
                                                                <?php echo e(' - '); ?>

                                                                <?php else: ?>
                                                                <a href="javascript:void(0);"
                                                                    data-id="<?php echo e($details['attachAllDetail'][$i]['invest_attachment_id']); ?>"
                                                                    data-row="<?php echo e($i); ?>"
                                                                    class="recordDelete_attach btn btn-danger btn-sm"
                                                                    style="border-radius: 2px; padding: 5px 10px; cursor: pointer;">
                                                                    <i class="fa fa-trash"></i>
                                                                </a>
                                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                            </td>
                                                            </tr>
                                                            <?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="row g-3 border rounded m-2 p-2 pb-4">
                                               <div class="container-bg p-9">
                                                    <h5>18. This accident is avoidable ?</h5>
                                                </div>
                                            <div class="col-md-3">
                                                <label>Was the accident avoidable?</label>
                                                <div>
                                                    <div class="form-check-inline">
                                                        <input class="form-check-input accidentAvoid"
                                                            type="radio" id="idaccidentAvoidY"
                                                            value="Y" name="accidentAvoidab"
                                                            <?php echo e(isset($details['IncidentInvestigationData']['accitent_avoidable']) &&
                                                                    $details['IncidentInvestigationData']['accitent_avoidable'] == 'Y'
                                                                        ? 'checked'
                                                                        : ''); ?>>
                                                        <label class="form-check-label" for="idaccidentAvoidY">
                                                            Yes
                                                        </label>
                                                    </div>
                                                    <div class="form-check-inline">
                                                        <input class="form-check-input accidentAvoid"
                                                            type="radio" id="idaccidentAvoidN"
                                                            value="N" name="accidentAvoidab"
                                                            <?php echo e(isset($details['IncidentInvestigationData']['accitent_avoidable']) &&
                                                                    $details['IncidentInvestigationData']['accitent_avoidable'] == 'N'
                                                                        ? 'checked'
                                                                        : ''); ?>>
                                                        <label class="form-check-label" for="idaccidentAvoidN">
                                                            No
                                                        </label>
                                                    </div>
                                                    <span class="error idtype1error"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-9">
                                                <textarea class="form-control" name="accidentAvoidabdes" id="accidentAvoidabdes"
                                                    placeholder="Describe if avoidable..."><?php echo e(isset($details['IncidentInvestigationData']['accitent_avoidable']) ? $details['IncidentInvestigationData']['accitent_avoidable_des'] : ''); ?></textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="row g-3 border rounded m-2 p-2 pb-4">
                                              <div class="container-bg p-9">
                                                    <h5>19. Proposed Action/Recommendation</h5>
                                                </div>
                                            <div class="col-md-12">
                                                <textarea name="recommendation" id="recommendation" ckedit="ckeditor"><?php echo e(isset($details['IncidentInvestigationData']['invest_proposed_action']) ? $details['IncidentInvestigationData']['invest_proposed_action'] : ''); ?></textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($inc_nodif_data->ins_app_status == 7 || $inc_nodif_data->ins_app_status == 5): ?>
                                    <hr>
                                    <div class="submit-button" style="text-align: right;">
                                        <input type="hidden" name="SUMBIT_PROCESS" id="SUMBIT_PROCESS"
                                            value="1">
                                        <input class="form-control STATUS_PROCESS" type="hidden"
                                            value="" name="STATUS_PROCESS" id="STATUS_PROCESS" />
                                        <?php if (isset($component)) { $__componentOriginalb2263bb965631cc0b581535af1f1cd26 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb2263bb965631cc0b581535af1f1cd26 = $attributes; } ?>
<?php $component = App\View\Components\ButtonSubmit::resolve(['class' => 'submit'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button-submit'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\ButtonSubmit::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['attr_sub' => '1']); ?>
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

                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($inc_nodif_data->ins_app_status == 0 || $inc_nodif_data->ins_app_status == null): ?>
                                        <button type="button" id="drafted" attr_drft="0"
                                            class="btn btn-info"><?php echo e(__('common.draft')); ?></button>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </div>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                            </form>

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(
                            ($inc_nodif_data->ins_app_status != 7 &&
                            $inc_nodif_data->ins_app_status != 5 &&
                            $inc_nodif_data->ins_app_status != 12 &&
                            in_array((int) $user_type, $IncidentPermission['reviewer'])) ||
                            in_array((int) $user_type, $IncidentPermission['approve']) ||
                            in_array((int) $user_type, $IncidentPermission['approve_final']) ||
                            in_array((int) $user_type, $IncidentPermission['view_supadmin'])): ?>
                            <form method="POST" id="atarview"
                                action="<?php echo e(admin_url('incident/investigation/investSaveReview')); ?>"
                                enctype="multipart/form-data">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="incident_id" id="incident_id"
                                    class="form-control" value="<?php echo e($incident_id); ?>">
                                <input type="hidden" name="incident_investigation_id"
                                    id="incident_investigation_id" class="form-control"
                                    value="<?php echo e($incident_investigation_id); ?>">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(in_array((int) $user_type, $IncidentPermission['reviewer']) ||
                                in_array((int) $user_type, $IncidentPermission['view_supadmin'])): ?>
                                <div>
                                    <div class="card reviewed row g-3 border rounded m-2 p-2 pb-4 d-none">
                                           <div class="container-bg p-9">
                                                    <h5>Reviewed By</h5>
                                                </div>
                                        <div id="section_20" class="collapse multi-collapse show"
                                            data-parent="#accordion">
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-md-3">
                                                        <label>Name</label>
                                                        <input type="text" readonly name="so_name"
                                                            id='so_name' class="form-control"
                                                            value="<?php echo e(getUsername($user_id)); ?>">
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label>Employee ID</label>
                                                        <input type="text" name="Revuserid"
                                                            id="Revuserid" class="form-control"
                                                            value="<?php echo e($user->employee_id); ?>" readonly>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label>Designation</label>
                                                        <input type="text" name="RevuserDes"
                                                            id="RevuserDes" class="form-control"
                                                            value="<?php echo e(getDesignationname($user->designation_id)); ?>"
                                                            readonly>
                                                        <input type="hidden" name="RevuserDes_id"
                                                            id="RevuserDes_id" class="form-control"
                                                            value="<?php echo e($user->designation_id); ?>"
                                                            readonly>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label>Date and Time</label>
                                                        <input type="text" name="RevCurrentDate"
                                                            id="RevCurrentDate" class="form-control"
                                                            value="<?php echo e(Displaydatetimeformat(now())); ?>"
                                                            readonly>
                                                    </div>
                                                </div>

                                                <div class="row mt-3">
                                                    <div class="col-md-12">
                                                        <label>Remark <span
                                                                class="text-danger">*</span></label>
                                                        <textarea name="reviewdBy" id="reviewdBy" class="form-control" rows="3"></textarea>
                                                    </div>

                                                    <div class="col-md-9 mt-3">
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input ReviewAccept"
                                                                type="radio" id="idReviewAcceptA"
                                                                value="A" name="ReviewAcpRej">
                                                            <label class="form-check-label"
                                                                for="idReviewAcceptA">Review
                                                                Accept</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input ReviewReject"
                                                                type="radio" id="idReviewRejectR"
                                                                value="R" name="ReviewAcpRej">
                                                            <label class="form-check-label"
                                                                for="idReviewRejectR">Review
                                                                Reject</label>
                                                        </div>
                                                        <span
                                                            class="error eventReviewAcceptError text-danger"></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(in_array((int) $user_type, $IncidentPermission['approve']) ||
                                in_array((int) $user_type, $IncidentPermission['view_supadmin'])): ?>
                                <div>
                                    <div class="card verified row g-3 border rounded m-2 p-2 pb-4 d-none">
                                             <div class="container-bg p-9">
                                                    <h5>Verified By</h5>
                                                </div>
                                        <div id="section_21" class="collapse multi-collapse show"
                                            data-parent="#accordion">
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-md-3">
                                                        <label>Name</label>
                                                        <input type="text" readonly name="so_name"
                                                            id='so_name' class="form-control"
                                                            value="<?php echo e(getUsername($user_id)); ?>">
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label>Employee ID</label>
                                                        <input type="text" name="Revuserid"
                                                            id="Revuserid" class="form-control"
                                                            value="<?php echo e($user->employee_id); ?>" readonly>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label>Designation</label>
                                                        <input type="text" name="RevuserDes"
                                                            id="RevuserDes" class="form-control"
                                                            value="<?php echo e(getDesignationname($user->designation_id)); ?>"
                                                            readonly>
                                                        <input type="hidden" name="RevuserDes_id"
                                                            id="RevuserDes_id" class="form-control"
                                                            value="<?php echo e($user->designation_id); ?>"
                                                            readonly>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label>Date and Time</label>
                                                        <input type="text" name="RevCurrentDate"
                                                            id="RevCurrentDate" class="form-control"
                                                            value="<?php echo e(Displaydatetimeformat(now())); ?>"
                                                            readonly>
                                                    </div>
                                                </div>

                                                <div class="row mt-3">
                                                    <div class="col-md-12">
                                                        <label for="verifiedBy">Remark <span
                                                                class="text-danger">*</span></label>
                                                        <textarea name="verifiedBy" id="verifiedBy" class="form-control" rows="3" cols="40"></textarea>
                                                    </div>
                                                </div>

                                                <div class="row mt-3">
                                                    <div class="col-md-9">
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input VerifiedAccept"
                                                                type="radio" id="idVerifiedAcceptA"
                                                                value="A" name="VerifiedAcpRej">
                                                            <label class="form-check-label"
                                                                for="idVerifiedAcceptA">Verify
                                                                Accept</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input VerifiedReject"
                                                                type="radio" id="idVerifiedRejectR"
                                                                value="R" name="VerifiedAcpRej">
                                                            <label class="form-check-label"
                                                                for="idVerifiedRejectR">Revert</label>
                                                        </div>
                                                        <span
                                                            class="error eventVerifiedAcceptError"></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(in_array((int) $user_type, $IncidentPermission['approve_final']) ||
                                in_array((int) $user_type, $IncidentPermission['view_supadmin'])): ?>
                                <div>
                                    <div class="card approved row g-3 border rounded m-2 p-2 pb-4 d-none">
                                          <div class="container-bg p-9">
                                                    <h5> Approved By</h5>
                                                </div>
                                        <div id="section_22" class="collapse multi-collapse show"
                                            data-parent="#accordion">
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-md-3">
                                                        <label>Name</label>
                                                        <input type="text" readonly name="so_name"
                                                            id='so_name' class="form-control"
                                                            value="<?php echo e(getUsername($user_id)); ?>">
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label>Employee ID</label>
                                                        <input type="text" name="Revuserid"
                                                            id="Revuserid" class="form-control"
                                                            value="<?php echo e($user->employee_id); ?>" readonly>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label>Designation</label>
                                                        <input type="text" name="RevuserDes"
                                                            id="RevuserDes" class="form-control"
                                                            value="<?php echo e(getDesignationname($user->designation_id)); ?>"
                                                            readonly>
                                                        <input type="hidden" name="RevuserDes_id"
                                                            id="RevuserDes_id" class="form-control"
                                                            value="<?php echo e($user->designation_id); ?>"
                                                            readonly>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label>Date and Time</label>
                                                        <input type="text" name="RevCurrentDate"
                                                            id="RevCurrentDate" class="form-control"
                                                            value="<?php echo e(Displaydatetimeformat(now())); ?>"
                                                            readonly>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-12 mt-3">
                                                        <label>Remark <span
                                                                class="text-danger">*</span></label>
                                                        <textarea name="approvedBy" id="approvedBy" class="form-control" rows="3" cols="40"></textarea>
                                                    </div>

                                                    <div class="col-md-9 mt-2">
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input ApprovedAccept"
                                                                type="radio" id="idApprovedAcceptA"
                                                                value="A" name="ApprovedAcpRej">
                                                            <label class="form-check-label"
                                                                for="idApprovedAcceptA">Approve</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input ApprovedReject"
                                                                type="radio" id="idApprovedRejectR"
                                                                value="R" name="ApprovedAcpRej">
                                                            <label class="form-check-label"
                                                                for="idApprovedRejectR">Revert</label>
                                                        </div>
                                                        <span
                                                            class="error evenApprovedAcceptError text-danger"></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($inc_nodif_data->ins_app_status != 5 && $inc_nodif_data->ins_app_status != 7 && $inc_nodif_data->ins_app_status != 12): ?>
                                <div class="form-group m-t-10 mb-2" style="text-align: center; d-none">
                                    <div class=" Approvesubmit">
                                        <button type="submit" id="review_save" attr_sub="1"
                                            class="btn btn-primary">Submit</button>
                                    </div>
                                </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </form>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <!--end row-->
        </div>

        <!-- Injury Details Modal -->


        <div id="injury_model" class="modal  fade" role="dialog" data-keyboard="false" data-backdrop="static">
            <div class="modal-dialog modal-lg">

                <!-- Modal content-->
                <div class="modal-content">
                    <div class="modal-header panel-box-header" style="display: flex;justify-content: end">

                        <h4 class="modal-title panel-box-title" style="color:#000000 !important;"></h4>
                        <button type="button" class="close" style="opacity: 1;"
                            data-bs-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body modal-pic ">
                        <!-- model content here -->
                        <!-- invetigation form start-->
                        <?php
                        $is_ready_only = '';
                        ?>
                        <form id="injuryform" autocomplete="off" enctype="multipart/form-data">


                            <input type="hidden" name="humanbodyinjury" id="humanbodyinjury1">
                            <input type="hidden" name="humanbodyinjurylabel" id="humanbodyinjurylabel1">
                            <input type="hidden" name="body_prim_id" id="body_prim_id" value="">
                            <input type="hidden" name="injury_id" id="injury_id" value="">
                            <input type="hidden" name="bodypartimage" id="bodypartimage">
                            <div class="container-fluid1">

                                <div class="box-body1 box-group">
                                    <div class="box">

                                        <!-- /.box-header -->
                                        <div class="box-body">

                                            <div class="bodyparts">
                                                <div class="row"
                                                    style="<?php echo e($is_ready_only == 1 ? 'pointer-events: none;' : ''); ?>">
                                                    <div class="col-lg-12 col-md-12 col-sm-12">
                                                        <input type="hidden" name="imgMapdata" id="imgMapdata1">
                                                        <div class="img-content col-lg-4 col-md-4 col-sm-4"
                                                            data-type='img-full'>
                                                            <div class="img-map">
                                                            </div>
                                                            <!--Male total parts-->
                                                            <script type="text/template" id="tmp-male">
                                                                <div class="img-wrap male">
                                                  <div class="canvas">
                                                  <canvas id='image1_canvas'></canvas>
                                                  <canvas id='image1_canvas_marked'></canvas>
                                                  </div>
                                                  <img src="<?php echo e(asset('/assets/images/human_body_parts/male/full.png')); ?>"  usemap='#imgmap_1' class='imgmap_1' title='imgmap1' alt='imgmap1' id='img-imgmap1' />
                                                  <map id='imgmap1' name='imgmap_1' data-type='total' data-map="total">
                                                  <area alt="" data-parentid = "0" data-isparent="1"  onclick="changeImage('.male-face')"  title="Head" data-map="one"  shape="poly" coords="63,45,72,43,80,43,85,47,88,51,88,57,88,61,90,63,90,67,87,70,85,71,85,74,85,77,82,79,80,81,76,81,64,81,62,80,61,74,60,72,58,70,57,67,57,62,57,58,57,54,59,50,59,48" />
                                                  <area alt="" data-parentid = "0" data-isparent="0"  onclick="changeImage()"  title="Neck" data-map="Two" shape="poly" coords="62,82,82,81,81,91,63,90" />
                                                  <area alt="" data-parentid = "0" data-isparent="0"  onclick="changeImage()" title="Left Shoulder Front" data-map="three"  shape="poly" coords="62,88,73,91,72,107,28,108,34,99,42,96,49,96,57,94,59,93" />
                                                  <area alt="" data-parentid = "0" data-isparent="0"  onclick="changeImage()" title="Right shoulder Front" data-map="four"   shape="poly" coords="72,90,82,90,85,93,91,96,95,96,100,96,107,99,112,101,115,104,116,108,72,108" />
                                                  <area alt="" data-parentid = "0" data-isparent="0"  onclick="changeImage()" title="Left Arm Front" data-map="five"  shape="poly" coords="28,108,48,107,46,110,43,118,43,129,41,150,26,146,27,129" />
                                                  <area alt="" data-parentid = "0" data-isparent="0"  onclick="changeImage()" title="Right Arm Front" data-map="six"  shape="poly" coords="100,107,116,108,119,114,119,120,120,125,120,131,121,138,122,146,105,150,103,125,102,117,102,113" />
                                                  <area alt="" data-parentid = "0" data-isparent="0"  onclick="changeImage()" title="Left Elbow Front" data-map="seven"  shape="poly" coords="26,145,40,150,40,157,39,164,22,156,24,151" />
                                                  <area alt="" data-parentid = "0" data-isparent="0"  onclick="changeImage()" title="Right Elbow Front " data-map="eight"  shape="poly" coords="104,149,122,146,122,150,125,156,125,159,106,161" />
                                                  <area alt="" data-parentid = "0" data-isparent="0"  onclick="changeImage()" title="Left Forearm Front" data-map="nine"  shape="poly" coords="21,155,39,163,36,172,33,179,28,192,25,195,17,190,18,181,19,174,19,167" />
                                                  <area alt="" data-parentid = "0" data-isparent="0"  onclick="changeImage()" title="Right Forearm Front" data-map="ten"  shape="poly" coords="107,161,124,158,126,164,126,169,126,174,127,184,128,191,121,195,111,178" />
                                                  <area alt="" data-parentid = "0" data-isparent="1"  onclick="changeImage('.male-hand-right')" title="Right Hand " data-map="eleven"  shape="poly" coords="16,193,25,196,27,205,24,212,24,220,20,223,18,224,15,226,12,225,9,222,10,212,9,207,6,207,5,203,11,196" />
                                                  <area alt="" data-parentid = "0" data-isparent="1"  onclick="changeImage('.male-hand-left')" title="Left Hand" data-map="twelve"  shape="poly" coords="119,194,129,190,132,193,136,196,140,201,141,204,140,206,136,204,136,209,136,215,135,221,132,224,126,224,122,219,120,210" />
                                                  <area alt="" data-parentid = "0" data-isparent="0"  onclick="changeImage()" title="Left Chest" data-map="thirteen"  shape="poly" coords="46,108,44,115,43,125,43,135,72,135,71,108" />
                                                  <area alt="" data-parentid = "0" data-isparent="0"  onclick="changeImage()" title="Right Chest" data-map="fourteen"  shape="poly" coords="72,107,102,109,101,135,72,137" />
                                                  <area alt="" data-parentid = "0" data-isparent="0"  onclick="changeImage()" title="Stomach" data-map="fifteen"  shape="poly" coords="43,135,102,135,101,143,99,145,98,150,98,155,97,160,97,166,73,166,49,166,48,150" />
                                                  <area alt="" data-parentid = "0" data-isparent="0"  onclick="changeImage()" title="Left Hip" data-map="sixteen"  shape="poly" coords="48,166,72,166,72,189,45,189,48,173" />
                                                  <area alt="" data-parentid = "0" data-isparent="0"  onclick="changeImage()" title="Right Hip" data-map="seventeen"  shape="poly" coords="72,166,97,166,97,173,101,180,101,189,72,190" />
                                                  <area alt="" data-parentid = "0" data-isparent="0"  onclick="changeImage()" title="Pubis" data-map="eighteen"  shape="poly" coords="43,189,101,189,103,210,75,213,70,214,42,210,43,198" />
                                                  <area alt="" data-parentid = "0" data-isparent="0"  onclick="changeImage()" title="Left Thigh" data-map="nineteen"  shape="poly" coords="74,214,103,210,103,226,103,237,102,243,100,248,96,257,78,259,75,239" />
                                                  <area alt="" data-parentid = "0" data-isparent="0"  onclick="changeImage()" title="Right Thigh" data-map="twenty"  shape="poly" coords="49,259,66,259,69,253,69,247,69,239,69,230,71,215,42,211,42,235" />
                                                  <area alt="" data-parentid = "0" data-isparent="0"  onclick="changeImage()" title="Left Knee" data-map="twentyone"  shape="poly" coords="79,258,97,258,94,268,92,274,86,276,81,276" />
                                                  <area alt="" data-parentid = "0" data-isparent="0"  onclick="changeImage()" title="Right Knee" data-map="twentytwo"  shape="poly" coords="49,259,67,259,66,265,64,269,62,273,60,275,57,277,52,265" />
                                                  <area alt="" data-parentid = "0" data-isparent="0"  onclick="changeImage()" title="Left Leg "  data-map="twentythree"  shape="poly" coords="81,267,87,277,91,277,93,271,96,277,99,284,99,292,96,302,93,314,90,326,81,326,77,302,77,292" />
                                                  <area alt="" data-parentid = "0" data-isparent="0"  onclick="changeImage()" title="Right Leg " data-map="twentyfour"  shape="poly" coords="59,276,67,264,68,277,68,284,69,291,69,297,69,305,69,314,68,321,67,326,57,326,53,314,50,300,48,286,49,278,52,274,51,266,51,262" />
                                                  <area alt="" data-parentid = "0" data-isparent="0"  onclick="changeImage()" title="Left Ankle" data-map="twentyfive"  shape="poly" coords="56,326,67,326,67,343,55,341,58,334" />
                                                  <area alt="" data-parentid = "0" data-isparent="0"  onclick="changeImage()" title="Right Ankle" data-map="twentysix"  shape="poly" coords="80,327,89,327,92,345,80,343,78,345" />
                                                  <area alt="" data-parentid = "0" data-isparent="1"  onclick="changeImage('.male-foot-left')" title="Left foot" data-map="twentyseven"  shape="poly" coords="79,342,91,342,98,350,100,354,99,357,85,357,78,357,78,353,76,350" />
                                                  <area alt="" data-parentid = "0" data-isparent="1"  onclick="changeImage('.male-foot-right')" title="Right Foot" data-map="twentyeight"  shape="poly" coords="54,342,66,342,69,353,69,356,58,356,47,356" />
                                                  <area alt="" data-parentid = "0" data-isparent="0"  onclick="changeImage()" title="Back Skull" data-map="twentynine"  shape="poly" coords="199,77,196,77,196,73,196,70,198,67,197,63,199,57,201,54,205,51,209,50,214,50,219,51,224,54,227,59,227,64,227,67,229,71,228,75,225,79,223,84,218,86,210,86,202,86" />
                                                  <area alt="" data-parentid = "0" data-isparent="0"  onclick="changeImage()" title="Back Neck" data-map="thirty"  shape="poly" coords="201,85,209,87,219,87,221,97,202,97" />
                                                  <area alt="" data-parentid = "0" data-isparent="0"  onclick="changeImage()" title="Left Shoulder Back" data-map="thirtyone"  shape="poly" coords="201,96,212,96,212,121,167,122,166,118,170,110,176,106,183,102,193,102" />
                                                  <area alt="" data-parentid = "0" data-isparent="0"  onclick="changeImage()" title="Right Shoulder Back" data-map="thirtytwo"  shape="poly" coords="211,96,222,96,226,100,234,102,240,103,246,105,253,109,256,115,256,121,212,121" />
                                                  <area alt="" data-parentid = "0" data-isparent="0"  onclick="changeImage()" title="Left Arm Back" data-map="thirtythree"  shape="poly" coords="167,120,184,121,182,128,184,143,179,163,163,156,168,136" />
                                                  <area alt="" data-parentid = "0" data-isparent="0"  onclick="changeImage()" title="Right Arm back" data-map="thirtyfour"  shape="poly" coords="241,121,257,122,261,156,245,163,239,145" />
                                                  <area alt="" data-parentid = "0" data-isparent="0"  onclick="changeImage()" title="Left Elbow back" data-map="thirtyfive"  shape="poly" coords="164,156,181,162,177,174,161,166" />
                                                  <area alt="" data-parentid = "0" data-isparent="0"  onclick="changeImage()" title="Right Elbow back" data-map="thirtysix"  shape="poly" coords="244,161,261,155,264,162,264,166,248,171,245,168" />
                                                  <area alt="" data-parentid = "0" data-isparent="0"  onclick="changeImage()" title="Left Arm Back " data-map="thirtyseven"  shape="poly" coords="161,164,177,174,167,198,157,194,160,185,159,174" />
                                                  <area alt="" data-parentid = "0" data-isparent="0"  onclick="changeImage()" title="Right Arm Back" data-map="thirtyeight"  shape="poly" coords="247,170,263,164,265,185,267,192,267,195,257,198,251,182,247,174" />
                                                  <area alt="" data-parentid = "0" data-isparent="0"  onclick="changeImage()" title="Upper Back " data-map="thirtynine"  shape="poly" coords="183,122,242,121,242,128,241,136,241,143,239,147,238,153,237,155,187,156,184,148,181,129" />
                                                  <area alt="" data-parentid = "0" data-isparent="0"  onclick="changeImage()" title="Lower Back"   data-map="forty"  shape="poly" coords="187,154,237,154,237,175,240,188,186,187,187,176" />
                                                  <area alt="" data-parentid = "0" data-isparent="0"  onclick="changeImage()" title="Left Buttock"  data-map="fortyone"  shape="poly" coords="185,188,211,188,213,212,209,215,208,218,181,217,183,202,184,199,184,195" />
                                                  <area alt="" data-parentid = "0" data-isparent="0"  onclick="changeImage()" title="Right Buttock"  data-map="fortytwo" shape="poly" coords="211,213,211,188,239,188,241,194,241,198,242,202,243,208,241,215,242,218,216,219" />
                                                  <area alt="" data-parentid = "0" data-isparent="0"  onclick="changeImage()" title="Left Arm String"  data-map="fortythree" shape="poly" coords="182,217,208,217,209,254,208,258,189,257,184,247,183,234,182,228" />
                                                  <area alt="" data-parentid = "0" data-isparent="0"  onclick="changeImage()" title="Right Arm String"  data-map="fortyfour" shape="poly" coords="213,218,242,218,241,230,241,243,236,256,217,256" />
                                                  <area alt="" data-parentid = "0" data-isparent="0"  onclick="changeImage()" title="Left Knee Back"  data-map="forty-five" shape="poly" coords="189,257,207,257,206,268,206,276,208,282,189,282,191,274,192,265" />
                                                  <area alt="" data-parentid = "0" data-isparent="0"  onclick="changeImage()" title="Right Knee Back"  data-map="fortysix" shape="poly" coords="215,257,237,257,233,263,232,270,232,277,234,282,218,281,218,275,219,264" />
                                                  <area alt="" data-parentid = "0" data-isparent="0"  onclick="changeImage()" title="Left Calf"  shape="poly" data-map="fortyseven" coords="189,282,207,282,208,288,209,295,209,304,207,312,206,325,195,326,193,316,189,301,188,293,187,286" />
                                                  <area alt="" data-parentid = "0" data-isparent="0"  onclick="changeImage()" title="Right Calf"  shape="poly"  data-map="fortyeight" coords="217,282,235,282,237,291,235,301,232,313,228,326,218,325,215,304,215,295" />
                                                  <area alt="" data-parentid = "0" data-isparent="0"  onclick="changeImage()" title="Left Ankle"  shape="poly"  data-map="fortynine" coords="195,324,206,323,207,336,198,336,196,335" />
                                                  <area alt="" data-parentid = "0" data-isparent="0"  onclick="changeImage()" title="Right Ankle"  shape="poly" data-map="fifty" coords="195,324,206,323,207,336,198,336,196,335" />
                                                  </map>
                                                  </div></script>
                                                            <!--male total parts -->

                                                            <!--female total parts -->
                                                            <script type="text/template" id="tmp-female">
                                                                <div class="img-wrap female" >
                                                  <div class="canvas">
                                                  <canvas id='image1_canvas'></canvas>
                                                  <canvas id='image1_canvas_marked'></canvas>
                                                  </div>
                                                  <img src="<?php echo e(asset('assets/images/human_body_parts/female/full.png')); ?>"  usemap='#imgmap_1' class='imgmap_1' title='imgmap1' alt='imgmap1' id='img-imgmap1' />
                                                  <map id='imgmap1' name='imgmap_1' data-type='total' data-map="total">
                                                  <area alt="" onclick="changeImage('.female-face')" title="Head"  data-map="one" shape="poly" coords="56,43,55,32,59,25,61,23,66,21,74,21,80,23,86,30,87,34,88,41,87,45,88,47,86,53,85,55,82,60,78,64,74,68,69,69,68,70,61,65,59,57,56,54,54,50,53,46" />
                                                  <area alt="" onclick="changeImage()" title="Neck"  data-map="two" shape="poly" coords="48,81,87,82,82,72,82,58,71,69,72,70,59,62,57,57,58,67,59,74,56,77" />
                                                  <area alt="" onclick="changeImage()" title="Left Shoulder Front" data-map="three"  shape="poly" coords="69,83,87,81,103,86,110,92,113,103,83,104,69,102,70,102" />
                                                  <area alt="" onclick="changeImage()" title="Right Shoulder Front" data-map="four"  shape="poly" coords="70,103,23,104,25,94,30,87,36,85,47,82,59,82,69,83" />
                                                  <area alt="" onclick="changeImage()" title="Left Arm Front"  data-map="five" shape="poly" coords="99,103,113,104,114,113,119,140,103,149,100,130" />
                                                  <area alt="" onclick="changeImage()" title="Right Arm Front"  data-map="six" shape="poly" coords="25,104,25,124,23,142,39,147,42,129,41,107,40,103" />
                                                  <area alt="" onclick="changeImage()" title="Left Elbow Front"  data-map="seven" shape="poly" coords="106,163,123,157,120,142,102,150" />
                                                  <area alt="" onclick="changeImage()" title="Right Elbow Front"  data-map="eight" shape="poly" coords="39,148,37,162,21,155,23,142" />
                                                  <area alt="" onclick="changeImage()" title="Left Forearm Front"  data-map="nine" shape="poly" coords="107,164,123,157,125,170,125,182,125,189,127,195,127,195,118,199" />
                                                  <area alt="" onclick="changeImage()" title="Right Forearm Front"  data-map="ten" shape="poly" coords="20,156,36,161,26,197,18,196,20,181" />
                                                  <area alt="" onclick="changeImage('.female-hand-right')" title="Right Hand"  shape="poly" data-map="eleven" coords="18,195,25,196,26,197,27,212,26,220,23,220,25,215,23,223,22,223,21,225,22,215,21,218,18,226,17,224,17,216,15,220,13,222,13,221,16,207,15,207,13,205,12,206,9,207,7,207,7,206,7,206,6,206" />
                                                  <area alt="" onclick="changeImage('.female-hand-left')" title="Left Hand"  shape="poly" data-map="twelve" coords="126,193,118,199,118,205,118,213,118,221,122,222,122,215,121,215,124,225,125,218,128,226,130,224,130,215,129,214,134,224,131,209,133,206,137,209,140,209,140,209,140,208" />
                                                  <area alt="" onclick="changeImage()" title="Left Brest"  shape="poly" data-map="thirteen" coords="69,104,88,103,99,104,100,118,98,132,72,133,69,132" />
                                                  <area alt="" onclick="changeImage()" title="Right Brest"  shape="poly" data-map="fourteen" coords="41,103,62,103,69,104,70,127,70,131,44,133" />
                                                  <area alt="" onclick="changeImage()" title="Stomach"  shape="poly" data-map="fifteen" coords="41,134,70,133,98,133,97,145,97,155,97,158,71,159,48,158" />
                                                  <area alt="" onclick="changeImage()" title="Left Hip"  shape="poly" data-map="sixteen" coords="73,176,107,175,103,164,99,158,77,158,73,158" />
                                                  <area alt="" onclick="changeImage()" title="Right Hip"  shape="poly" data-map="seventeen" coords="47,159,72,159,71,175,50,175,38,175,41,165" />
                                                  <area alt="" onclick="changeImage()" title="Pubis"  shape="poly" data-map="eighteen" coords="38,175,62,176,86,176,105,176,106,176,108,192,108,213,107,222,77,222,46,222,37,221,34,202" />
                                                  <area alt="" onclick="changeImage()" title="Left Thigh"  shape="poly" data-map="ninteen" coords="70,224,106,223,96,270,72,266,76,242" />
                                                  <area alt="" onclick="changeImage()" title="Right Thigh"  shape="poly" data-map="twenty" coords="38,224,71,223,69,266,46,269" />
                                                  <area alt="" onclick="changeImage()" title="Left Knee"  shape="poly" data-map="twentyone" coords="72,267,97,272,94,287,74,284" />
                                                  <area alt="" onclick="changeImage()" title="Right Knee"  shape="poly" data-map="twentytwo"coords="46,269,70,267,69,285,47,289" />
                                                  <area alt="" onclick="changeImage()" title="Left Leg"  shape="poly" data-map="twentythree" coords="72,284,93,286,98,304,94,321,84,348,73,352" />
                                                  <area alt="" onclick="changeImage()" title="Right Leg"  shape="poly" data-map="twentyfour" coords="69,284,70,309,68,329,67,339,70,354,58,351,53,328,48,308,46,294,46,288" />
                                                  <area alt="" onclick="changeImage()" title="Left Ankle"  shape="poly" data-map="twentyfive" coords="74,352,84,350,84,361,72,362" />
                                                  <area alt="" onclick="changeImage()" title="Right Ankle"  shape="poly" data-map="twentysix" coords="59,353,69,356,71,366,57,364" />
                                                  <area alt="" onclick="changeImage('.female-foot-left')" title="Left Foot"  shape="poly" data-map="twentyseven" coords="72,363,79,361,84,360,89,365,94,373,93,373,91,372,91,374,92,376,89,375,87,377,83,372,84,376,82,378" />
                                                  <area alt="" onclick="changeImage('.female-foot-right')" title="Right Foot"  shape="poly" data-map="twentyeight" coords="53,371,57,363,64,364,68,366,70,367,71,372,69,377,65,379,64,375,63,377,61,376,61,376,60,377,60,375,58,377,57,375,55,376,55,374" />
                                                  <area alt="" onclick="changeImage()" title="Back Skull"  shape="poly" data-map="twentynine" coords="210,62,225,57,228,50,228,44,226,44,226,34,223,27,219,23,214,21,207,21,200,23,196,29,194,40,194,44,194,46,195,52,199,56,199,61,201,58" />
                                                  <area alt="" onclick="changeImage()" title="Neck Back"  shape="poly" data-map="thirty" coords="198,57,209,62,222,59,222,65,222,72,223,75,218,75,212,75,205,75,198,75,200,68" />
                                                  <area alt="" onclick="changeImage()" title="Left Shoulder Back"  shape="poly" data-map="thirtyone" coords="169,99,188,99,207,99,209,100,210,89,210,76,198,75,186,82,177,85,171,91" />
                                                  <area alt="" onclick="changeImage()" title="Right Shoulder Back"  shape="poly" data-map="thirtytwo" coords="211,76,222,76,226,77,232,80,240,82,246,83,254,88,256,96,254,98,242,98,229,98,217,98,210,98" />
                                                  <area alt="" onclick="changeImage()" title="Left Arm Back"  shape="poly" data-map="thirtythree" coords="180,111,175,98,169,98,167,110,167,124,166,135,172,139,179,143,181,144,183,126" />
                                                  <area alt="" onclick="changeImage()" title="Right Arm Back"  shape="poly" data-map="thirtyfour" coords="242,98,247,98,255,98,256,108,257,125,258,142,250,146,244,146,241,121,244,108" />
                                                  <area alt="" onclick="changeImage()" title="Left Elbow Back"  shape="poly" data-map="thirtyfive" coords="168,136,180,143,180,152,177,163,175,166,171,164,166,160,163,158" />
                                                  <area alt="" onclick="changeImage()" title="Right Elbow Back"  shape="poly" data-map="thirtysix" coords="243,148,252,147,257,145,260,153,261,161,256,165,248,168" />
                                                  <area alt="" onclick="changeImage()" title="Left Forearm Back"  shape="poly" data-map="thirtyseven" coords="164,157,175,167,168,199,161,194,161,174,161,162,161,158" />
                                                  <area alt="" onclick="changeImage()" title="Right Forearm Back"  shape="poly" data-map="thirtyeight" coords="248,169,261,161,265,174,263,186,263,197,253,202" />
                                                  <area alt="" onclick="changeImage()" title="Upper Back"  shape="poly" data-map="thirtynine" coords="177,99,179,108,183,121,184,127,187,145,200,145,210,145,222,144,230,145,237,145,240,131,241,122,241,113,242,101,241,99" />
                                                  <area alt="" onclick="changeImage()" title="Lower Back"  shape="poly" data-map="fourty" coords="186,144,238,144,237,150,235,156,237,159,239,163,242,167,244,171,246,177,237,177,178,177,188,154" />
                                                  <area alt="" onclick="changeImage()" title="Left Buttock "  shape="poly" data-map="fourtyone" coords="176,179,209,179,209,216,173,217,172,199" />
                                                  <area alt="" onclick="changeImage()" title="Right Buttock "  shape="poly" data-map="fourtytwo" coords="209,178,246,178,248,189,249,199,249,205,248,216,235,217,220,217,209,216" />
                                                  <area alt="" onclick="changeImage()" title="Left Hamstring"  shape="poly" data-map="fourtythree" coords="207,215,174,216,175,228,177,236,179,242,182,251,184,255,184,261,199,262,208,261,209,243,207,259,209,237" />
                                                  <area alt="" onclick="changeImage()" title="Right Hamstring"  shape="poly" data-map="fourtyfour" coords="209,216,209,243,212,252,211,262,230,262,239,263,242,253,246,242,247,229,248,216" />
                                                  <area alt="" onclick="changeImage()" title="Left Knee Back"  shape="poly" data-map="fourtyfive" coords="184,262,206,262,208,269,208,279,208,284,207,288,207,290,197,290,184,290" />
                                                  <area alt="" onclick="changeImage()" title="Right Knee Back"  shape="poly" data-map="fourtysix" coords="212,264,212,262,239,262,236,272,235,277,235,282,235,287,237,290,228,290,221,290,216,289,213,289,211,282,212,274" />
                                                  <area alt="" onclick="changeImage()" title="Left Calf"  shape="poly" data-map="fourtyseven" coords="185,291,206,291,208,301,210,307,210,321,209,333,207,340,193,340,186,323,183,304" />
                                                  <area alt="" onclick="changeImage()" title="Right Calf"  shape="poly" data-map="fourtyeight" coords="214,291,232,291,234,292,236,300,237,305,236,311,234,321,232,332,229,339,221,339,214,339,210,320" />
                                                  <area alt="" onclick="changeImage()" title="Left Ankle"  shape="poly" data-map="fourtynine" coords="193,340,208,338,208,348,208,354,209,360,210,365,208,368,198,356" />
                                                  <area alt="" onclick="changeImage()" title="Right Ankle"  shape="poly" data-map="fifty" coords="213,367,226,359,227,352,229,345,231,340,223,339,219,339,215,341,215,339" />
                                                  <area alt="" onclick="changeImage()" title="Left Toe"  shape="poly" data-map="fiftyone" coords="192,365,194,365,197,363,198,360,199,358,203,363,208,367,210,373,208,377,204,380,196,369" />
                                                  <area alt="" onclick="changeImage()" title="Right Toe"  shape="poly" data-map="fiftytwo" coords="214,366,223,359,226,363,230,364,231,366,231,369,226,373,222,376,218,377,214,376,212,371" />
                                                  </map>
                                                  </div>
                                              </script>
                                                            <!--female total parts -->

                                                        </div>
                                                        <div class="img-sgl-content col-lg-4 col-md-4 col-sm-4"
                                                            data-type='img-full'>

                                                            <div class="image-container">
                                                                <div class="img-map-parts">
                                                                    <!--male otheer parts -->
                                                                    <div class="parts male-foot-right">
                                                                        <h4>Foot Right</h4>
                                                                        <img src="<?php echo e(asset('assets/images/human_body_parts/male/front/Right-Foot.png')); ?>"
                                                                            usemap='#imgmap_css_container_imgmap201293016112'
                                                                            class='imgmap_css_container'
                                                                            title='imgmap201293016112'
                                                                            alt='imgmap201293016112'
                                                                            id='img-imgmap201293016112' />
                                                                        <map id='imgmap201293016112' data-map="foot-right"
                                                                            name='imgmap_css_container_imgmap201293016112'>
                                                                            <area alt="" title="Right Finger 1"
                                                                                data-map='foot-right-finger1' shape="poly"
                                                                                coords="599,779,604,796,591,823,586,844,592,868,605,883,616,890,631,897,648,898,667,895,678,886,692,878,701,861,701,845,700,814,701,789,702,764,705,747,703,737" />
                                                                            <area alt="" title="Right Finger 2"
                                                                                data-map='foot-right-finger2' shape="poly"
                                                                                coords="506,779,503,808,496,835,487,868,486,885,493,898,505,904,525,902,549,892,565,860,568,845,573,818,590,784,593,779" />
                                                                            <area alt="" title="Right Finger 3"
                                                                                data-map='foot-right-finger3' shape="poly"
                                                                                coords="444,757,430,793,415,832,410,859,417,874,444,877,466,867,478,829,491,796,502,779" />
                                                                            <area alt="" title="Right Finger 4"
                                                                                data-map='foot-right-finger4' shape="poly"
                                                                                coords="403,731,416,740,440,756,434,776,426,794,416,812,407,835,390,846,374,843,362,833,359,816,367,792" />
                                                                            <area alt="" title="Right Finger 5"
                                                                                data-map='foot-right-finger5' shape="poly"
                                                                                coords="373,687,404,730,378,765,361,780,344,777,333,756,339,732" />
                                                                        </map>
                                                                    </div>

                                                                    <div class="parts male-foot-left">
                                                                        <h4>Foot Left</h4>
                                                                        <img src="<?php echo e(asset('assets/images/human_body_parts/male/front/left-foot-01.png')); ?>"
                                                                            usemap='#imgmap_css_container_imgmap201293016112'
                                                                            class='imgmap_css_container'
                                                                            title='imgmap201293016112'
                                                                            alt='imgmap201293016112'
                                                                            id='img-imgmap201293016112' />
                                                                        <map id='imgmap201293016112' data-map="foot-left"
                                                                            name='imgmap_css_container_imgmap201293016112'>
                                                                            <area alt="" title="Left Finger 1"
                                                                                data-map='foot-left-finger1' shape="poly"
                                                                                coords="336,737,442,777,438,787,441,796,447,810,456,835,447,868,432,887,396,897,369,892,358,881,347,866,343,850" />
                                                                            <area alt="" title="Left Finger 2"
                                                                                data-map='foot-left-finger2' shape="poly"
                                                                                coords="443,780,459,788,466,813,471,834,478,861,488,887,501,896,526,903,540,903,549,894,558,877,554,857,545,831,541,811,537,799,537,777" />
                                                                            <area alt="" title="Left Finger 3"
                                                                                data-map='foot-left-finger3' shape="poly"
                                                                                coords="540,779,598,756,618,798,627,835,637,861,622,874,596,876,582,872,574,868,553,801" />
                                                                            <area alt="" title="Left Finger 4"
                                                                                data-map='foot-left-finger4' shape="poly"
                                                                                coords="598,760,636,730,660,766,674,788,684,808,683,821,680,836,666,844,645,847,632,830" />
                                                                            <area alt="" title="Left Finger 5"
                                                                                data-map='foot-left-finger5' shape="poly"
                                                                                coords="642,730,667,686,689,718,704,739,708,759,703,776,688,779,674,779,657,756" />
                                                                        </map>
                                                                    </div>

                                                                    <div class="parts male-face">
                                                                        <h4>Head</h4>
                                                                        <img src="<?php echo e(asset('assets/images/human_body_parts/male/front/male-face.png')); ?>"
                                                                            usemap='#imgmap_css_container_imgmap201293016112'
                                                                            class='imgmap_css_container'
                                                                            title='imgmap201293016112'
                                                                            alt='imgmap201293016112'
                                                                            id='img-imgmap201293016112' />
                                                                        <map id='imgmap201293016112' data-map="head"
                                                                            name='imgmap_css_container_imgmap201293016112'>
                                                                            <area alt="" title="Right skull"
                                                                                shape="poly" data-map="A"
                                                                                coords="408,120,306,121,279,119,258,120,249,121,250,78,249,25,282,26,302,32,323,37,352,49,375,66,394,84,403,106" />
                                                                            <area alt="" title="Left Skull"
                                                                                shape="poly" data-map="B"
                                                                                coords="250,29,251,118,88,121,95,106,105,89,113,76,127,63,137,54,154,46,171,38,194,32,215,27,243,26" />
                                                                            <area alt="" title="Right Forehead"
                                                                                shape="poly" data-map="C"
                                                                                coords="250,121,406,122,417,151,417,172,415,198,409,206,310,206,250,208" />
                                                                            <area alt="" title="Left Forehead"
                                                                                shape="poly" data-map="D"
                                                                                coords="250,121,250,208,89,207,82,176,82,156,88,130,89,121" />
                                                                            <area alt="" title="Bridge of Nose"
                                                                                shape="poly" data-map="E"
                                                                                coords="250,239,210,309,287,310" />
                                                                            <area alt="" title="Left Eyebrow"
                                                                                shape="poly" data-map="F"
                                                                                coords="102,243,248,242,250,206,127,207,89,207,90,214,97,217,103,225" />
                                                                            <area alt="" title="Right Eyebrow"
                                                                                shape="poly" data-map="G"
                                                                                coords="386,243,250,242,250,206,410,206,406,218,398,233,390,243" />
                                                                            <area alt="" id="test"
                                                                                title="Left Eye" shape="poly"
                                                                                data-map="H"
                                                                                coords="216,297,102,297,104,244,246,244" />
                                                                            <area alt="" title="Right Eye"
                                                                                shape="poly" data-map="I"
                                                                                coords="250,245,278,296,385,295,384,245" />
                                                                            <area alt="" title="Nose"
                                                                                shape="poly" data-map="J"
                                                                                coords="210,312,286,311,322,381,173,382" />
                                                                            <area alt="" title="Mouth"
                                                                                shape="poly" data-map="K"
                                                                                coords="173,382,322,381,338,411,158,413" />
                                                                            <area alt="" title="Left Cheeks"
                                                                                shape="poly" data-map="L"
                                                                                coords="145,435,217,296,104,296,102,330,108,352,113,365,115,380,115,398,118,412,134,429" />
                                                                            <area alt="" title="Right Cheeks"
                                                                                shape="poly" data-map="M"
                                                                                coords="349,429,311,362,280,297,385,297,386,335,381,354,381,366,373,387,368,400,362,412" />
                                                                            <area alt="" title="Left Ear"
                                                                                shape="poly" data-map="N"
                                                                                coords="103,225,104,333,96,331,86,327,77,314,70,289,67,269,66,246,70,230,80,216,86,211,101,222" />
                                                                            <area alt="" title="Right Ear"
                                                                                shape="poly" data-map="O"
                                                                                coords="385,245,385,334,404,326,414,314,419,298,428,282,433,266,434,255,431,234,422,221,407,212,399,230,393,238,388,244" />
                                                                            <area alt="" title="Left Jaw"
                                                                                shape="poly" data-map="P"
                                                                                coords="154,443,249,442,250,410,159,411,151,421,144,434,151,440" />
                                                                            <area alt="" title="Right Jaw"
                                                                                shape="poly" data-map="Q"
                                                                                coords="330,444,248,444,250,411,338,411,352,427,341,437,334,442" />
                                                                            <area alt="" title="Chin"
                                                                                shape="poly" data-map="R"
                                                                                coords="159,443,249,442,333,442,318,454,302,466,287,471,258,474,237,474,205,474,196,472,177,462,164,451,158,446" />
                                                                        </map>
                                                                    </div>

                                                                    <div class="parts male-hand-right">
                                                                        <h4>Right Hand</h4>
                                                                        <img src="<?php echo e(asset('assets/images/human_body_parts/male/front/male-right-hand.png')); ?>"
                                                                            usemap='#imgmap_css_container_imgmap201293016112'
                                                                            class='imgmap_css_container'
                                                                            title='imgmap201293016112'
                                                                            alt='imgmap201293016112'
                                                                            id='img-imgmap201293016112' />
                                                                        <map id='imgmap201293016112' data-map="hand-right"
                                                                            name='imgmap_css_container_imgmap201293016112'>
                                                                            <area alt="" title="Right Palm"
                                                                                data-map='hand-right-palm' shape="poly"
                                                                                coords="383,283,384,269,384,256,384,250,382,235,382,221,379,209,376,197,374,187,371,178,368,170,365,164,364,160,243,135,231,140,225,144,218,149,212,155,205,160,198,169,196,171,191,230,201,236,206,243,212,255,212,268,210,278,207,289,207,298,196,312,194,314,240,322,253,325,275,325,293,324,332,312,347,307,336,308,347,306" />
                                                                            <area alt="" title="Right Thumb Finger"
                                                                                data-map='hand-right-thumb' shape="poly"
                                                                                coords="136,203,145,199,153,195,161,193,169,189,171,189,175,185,179,180,184,179,186,176,191,173,197,171,191,233,183,236,173,239,164,242,157,245,151,249,138,252,129,252,117,253,105,255,97,254,91,250,87,244,83,238,83,230,90,222,102,216,112,211,120,208,124,206" />
                                                                            <area alt="" title="Right Index Finger"
                                                                                data-map='hand-right-index' shape="poly"
                                                                                coords="197,426,195,434,192,439,188,442,183,444,178,445,168,443,162,437,159,430,159,426,159,421,161,412,162,404,165,396,167,389,170,379,172,373,176,358,182,347,183,343,187,331,189,325,194,316,194,315,241,323,218,375,207,397,205,405,203,405" />
                                                                            <area alt="" title="Right Middle Finger"
                                                                                data-map='hand-right-middle' shape="poly"
                                                                                coords="249,324,293,325,289,333,287,342,288,351,289,361,285,379,281,389,279,394,280,403,278,416,278,426,278,437,278,452,278,464,276,473,271,479,264,480,258,480,251,480,243,473,240,465,237,447,237,423,237,408,236,390,240,376,241,357" />
                                                                            <area alt="" title="Right Ring Finger"
                                                                                data-map='hand-right-ring' shape="poly"
                                                                                coords="295,324,331,313,334,327,334,339,334,351,335,359,334,366,333,371,333,381,333,391,331,400,331,407,331,413,330,423,329,429,327,436,325,444,322,450,315,451,305,453,296,447,291,439,291,410,294,404,294,393,293,377,291,362,291,352,291,347" />
                                                                            <area alt="" title="Right Little Finger"
                                                                                data-map='hand-right-little' shape="poly"
                                                                                coords="347,306,382,284,394,306,399,321,406,340,411,352,412,359,415,370,416,384,415,392,408,397,397,397,385,393,377,368,369,354,366,339,359,334" />

                                                                        </map>
                                                                    </div>

                                                                    <div class="parts male-hand-left">
                                                                        <h4>Left Hand</h4>
                                                                        <img src=" <?php echo e(asset('assets/images/human_body_parts/male/front/malelefthand-01.png')); ?>"
                                                                            usemap='#imgmap_css_container_imgmap201293016112'
                                                                            class='imgmap_css_container'
                                                                            title='imgmap201293016112'
                                                                            alt='imgmap201293016112'
                                                                            id='img-imgmap201293016112' />
                                                                        <map id='imgmap201293016112' data-map="hand-left"
                                                                            name='imgmap_css_container_imgmap201293016112'>
                                                                            <area alt="" title="Left Palm"
                                                                                data-map='hand-left-palm' shape="poly"
                                                                                coords="130,158,258,132,269,135,277,141,284,146,291,152,297,158,304,166,305,168,312,232,301,234,297,240,291,252,290,257,293,280,296,298,309,317,260,326,251,326,205,327,165,314,150,308,112,285,110,260,112,231,115,209" />
                                                                            <area alt="" title="Left Thumb Finger"
                                                                                data-map='hand-left-thumb' shape="poly"
                                                                                coords="311,233,304,168,318,174,327,181,331,186,346,191,361,197,367,201,380,205,392,210,405,216,413,219,419,224,422,228,423,235,421,241,415,249,411,253,397,255,371,253,345,243" />
                                                                            <area alt="" title="Left Index Finger"
                                                                                data-map='hand-left-index' shape="poly"
                                                                                coords="261,325,309,318,317,333,319,343,321,348,324,353,328,364,337,393,339,404,343,416,345,430,343,440,340,446,333,450,319,452,309,444,307,434,299,413,293,399,279,368,274,362,261,330" />
                                                                            <area alt="" title="Left Middle Finger"
                                                                                data-map='hand-left-middle' shape="poly"
                                                                                coords="252,325,256,342,257,351,259,361,261,372,261,381,264,391,264,400,264,408,264,418,264,426,264,438,262,454,262,465,257,480,249,488,235,490,225,483,221,474,220,454,220,432,219,416,219,401,220,397,216,390,213,382,211,368,211,358,211,349,211,342,210,334,208,328" />
                                                                            <area alt="" title="Left Ring Finger"
                                                                                data-map='hand-left-ring' shape="poly"
                                                                                coords="203,327,205,336,207,343,208,354,208,364,206,372,206,385,206,394,205,403,205,411,206,422,207,434,207,444,206,452,203,455,199,458,193,460,187,461,181,461,174,457,171,450,169,438,169,431,166,425,166,416,166,408,163,396,164,387,165,379,163,371,164,367,163,364,162,356,162,349,163,339,163,331,164,320,167,315" />
                                                                            <area alt="" title="Left Little Finger"
                                                                                data-map='hand-left-little' shape="poly"
                                                                                coords="113,284,151,309,143,322,137,336,132,342,129,345,129,351,126,360,120,369,118,378,114,386,109,396,105,401,98,404,91,404,82,402,78,395,76,385,82,358,95,323" />

                                                                        </map>
                                                                    </div>
                                                                    <!--male other parts -->


                                                                    <!--Female parts-->

                                                                    <div class="parts female-foot-right">
                                                                        <h4>Foot Right</h4>
                                                                        <img src="<?php echo e(asset('assets/images/human_body_parts/female/front/rightfoot-01.png')); ?>"
                                                                            usemap='#imgmap_css_container_imgmap201293016112'
                                                                            class='imgmap_css_container'
                                                                            title='imgmap201293016112'
                                                                            alt='imgmap201293016112'
                                                                            id='img-imgmap201293016112' />
                                                                        <map id='imgmap201293016112' data-map="foot-right"
                                                                            name='imgmap_css_container_imgmap201293016112'>
                                                                            <area alt="" title="Right Finger 1"
                                                                                data-map='foot-right-finger1' shape="poly"
                                                                                coords="573,764,629,760,626,781,625,796,627,802,629,836,629,857,621,885,603,903,590,906,566,896,552,884,547,855,552,826" />
                                                                            <area alt="" title="Right Finger 2"
                                                                                data-map='foot-right-finger2' shape="poly"
                                                                                coords="514,778,569,763,555,817,546,844,536,874,523,885,508,886,497,879,496,852" />
                                                                            <area alt="" title="Right Finger 3"
                                                                                data-map='foot-right-finger3' shape="poly"
                                                                                coords="507,796,508,775,494,767,475,758,469,788,461,814,458,843,462,857,475,860,487,856,498,843" />
                                                                            <area alt="" title="Right Finger 4"
                                                                                data-map='foot-right-finger4' shape="poly"
                                                                                coords="439,703,458,732,472,754,469,775,462,810,453,829,436,829,427,816,422,797" />
                                                                            <area alt="" title="Right Finger 5"
                                                                                data-map='foot-right-finger5' shape="poly"
                                                                                coords="430,697,431,744,424,773,420,781,406,781,400,763,399,708,397,674,399,674" />
                                                                        </map>
                                                                    </div>
                                                                    <div class="parts female-foot-left">
                                                                        <h4>Foot Left</h4>
                                                                        <img src="<?php echo e(asset('assets/images/human_body_parts/female/front/left-foot-01.png')); ?>"
                                                                            usemap='#imgmap_css_container_imgmap201293016112'
                                                                            class='imgmap_css_container'
                                                                            title='imgmap201293016112'
                                                                            alt='imgmap201293016112'
                                                                            id='img-imgmap201293016112' />
                                                                        <map id='imgmap201293016112' data-map="foot-left"
                                                                            name='imgmap_css_container_imgmap201293016112'>
                                                                            <area alt="" title="Left Finger 1"
                                                                                data-map='foot-left-finger1' shape="poly"
                                                                                coords="413,761,468,764,483,801,495,833,499,863,489,883,481,897,462,904,444,907,431,898,422,883,411,850,415,790" />
                                                                            <area alt="" title="Left Finger 2"
                                                                                data-map='foot-left-finger2' shape="poly"
                                                                                coords="469,765,523,777,527,795,533,808,540,830,543,845,545,851,546,858,546,870,543,885,529,887,517,885,503,869,488,820" />
                                                                            <area alt="" title="Left Finger 3"
                                                                                data-map='foot-left-finger3' shape="poly"
                                                                                coords="532,777,534,799,538,825,546,853,561,862,571,858,582,849,582,823,580,797,567,756" />
                                                                            <area alt="" title="Left Finger 4"
                                                                                data-map='foot-left-finger4' shape="poly"
                                                                                coords="569,754,599,706,613,770,617,802,610,823,600,829,583,828" />
                                                                            <area alt="" title="Left Finger 5"
                                                                                data-map='foot-left-finger5' shape="poly"
                                                                                coords="611,701,612,744,619,780,637,777,643,763,644,720,645,669" />
                                                                        </map>
                                                                    </div>
                                                                    <div class="parts female-hand-right">
                                                                        <h4>Right Hand</h4>
                                                                        <img src="<?php echo e(asset('assets/images/human_body_parts/female/front/female-right-hand-01.png')); ?>"
                                                                            usemap='#imgmap_css_container_imgmap201293016112'
                                                                            class='imgmap_css_container'
                                                                            title='imgmap201293016112'
                                                                            alt='imgmap201293016112'
                                                                            id='img-imgmap201293016112' />
                                                                        <map id='imgmap201293016112' data-map="hand-right"
                                                                            name='imgmap_css_container_imgmap201293016112'>
                                                                            <area alt="" title="Right Palm"
                                                                                data-map='hand-right-palm' shape="poly"
                                                                                coords="348,136,348,92,349,29,347,21,291,14,231,18,235,52,232,91,225,116,210,141,189,160,175,175,196,232,203,239,214,250,222,275,226,299,224,317,249,319,285,325,308,326,351,305,374,292,370,228,362,174" />
                                                                            <area alt="" title="Right Thumb Finger"
                                                                                data-map='hand-right-thumb' shape="poly"
                                                                                coords="177,175,193,231,181,243,170,254,155,273,127,287,111,285,107,277,124,260" />
                                                                            <area alt="" title="Right Index Finger"
                                                                                data-map='hand-right-index' shape="poly"
                                                                                coords="246,456,251,419,257,379,256,348,260,324,224,318,220,380,221,425,221,439,219,453,233,461" />
                                                                            <area alt="" title="Right Middle Finger"
                                                                                data-map='hand-right-middle' shape="poly"
                                                                                coords="264,322,272,412,271,433,272,456,272,473,277,482,284,485,295,482,300,471,303,439,303,363,303,331,305,325" />
                                                                            <area alt="" title="Right Ring Finger"
                                                                                data-map='hand-right-ring' shape="poly"
                                                                                coords="308,324,344,310,347,345,348,395,348,433,346,453,342,461,330,463,320,449,321,410" />
                                                                            <area alt="" title="Right Little Finger"
                                                                                data-map='hand-right-little' shape="poly"
                                                                                coords="364,365,370,395,381,404,389,406,392,395,394,377,392,363,388,341,384,315,376,289,347,308" />

                                                                        </map>
                                                                    </div>
                                                                    <div class="parts female-hand-left">
                                                                        <h4>Left Hand</h4>
                                                                        <img src="<?php echo e(asset('assets/images/human_body_parts/female/front/female-left-hand-01.png')); ?>"
                                                                            usemap='#imgmap_css_container_imgmap201293016112'
                                                                            class='imgmap_css_container'
                                                                            title='imgmap201293016112'
                                                                            alt='imgmap201293016112'
                                                                            id='img-imgmap201293016112' />
                                                                        <map id='imgmap201293016112' data-map="hand-left"
                                                                            name='imgmap_css_container_imgmap201293016112'>
                                                                            <area alt="" title="Left Palm"
                                                                                data-map='hand-left-palm' shape="poly"
                                                                                coords="152,20,177,14,209,13,230,13,250,16,268,18,267,36,266,54,267,68,267,79,269,94,274,106,278,120,284,133,294,144,305,152,314,162,322,173,316,198,309,221,304,235,291,243,283,258,280,272,277,286,276,295,277,315,267,318,239,326,221,326,201,326,194,325,173,317,159,310,148,302,124,289,126,262,128,242,132,210,138,187,142,158,146,151,150,134,153,106" />
                                                                            <area alt="" title="Left Thumb Finger"
                                                                                data-map='hand-left-thumb' shape="poly"
                                                                                coords="364,237,372,253,378,261,388,269,394,275,391,283,384,287,366,283,350,275,335,263,319,243,312,236,304,234,311,211,320,185,325,174" />
                                                                            <area alt="" title="Left Index Finger"
                                                                                data-map='hand-left-index' shape="poly"
                                                                                coords="269,461,277,455,280,450,282,421,279,364,275,316,262,320,249,323,240,324,243,360,245,398,251,440,258,459" />
                                                                            <area alt="" title="Left Middle Finger"
                                                                                data-map='hand-left-middle' shape="poly"
                                                                                coords="193,325,214,326,236,324,235,327,234,340,233,361,232,388,231,409,228,422,228,448,226,478,218,488,204,484,197,461,198,335" />
                                                                            <area alt="" title="Left Ring Finger"
                                                                                data-map='hand-left-ring' shape="poly"
                                                                                coords="155,308,172,317,189,324,190,339,186,371,181,400,180,423,176,451,171,462,164,463,153,456,151,422,151,374" />
                                                                            <area alt="" title="Left Little Finger"
                                                                                data-map='hand-left-little' shape="poly"
                                                                                coords="105,389,106,398,111,407,120,406,123,401,130,392,133,379,138,356,143,339,146,324,149,317,151,307,144,302,137,295,125,289,117,312" />

                                                                        </map>
                                                                    </div>
                                                                    <div class="parts female-face">
                                                                        <h4>Head</h4>
                                                                        <img src="<?php echo e(asset('assets/images/human_body_parts/female/front/female-face.png')); ?>"
                                                                            usemap='#imgmap_css_container_imgmap201293016112'
                                                                            class='imgmap_css_container'
                                                                            title='imgmap201293016112'
                                                                            alt='imgmap201293016112'
                                                                            id='img-imgmap201293016112' />
                                                                        <map id='imgmap201293016112' data-map="head"
                                                                            name='imgmap_css_container_imgmap201293016112'>
                                                                            <area alt="" title="Right skull"
                                                                                data-map='A' shape="poly"
                                                                                coords="250,16,250,82,124,82,130,67,137,60,149,49,159,41,171,36,177,29,193,24,216,18" />

                                                                            <area alt="" title="Left Skull"
                                                                                data-map='B' shape="poly"
                                                                                coords="379,82,249,83,249,16,264,16,284,20,301,24,313,29,325,33,342,40,354,51,365,61,376,73" />

                                                                            <area alt="" title="Right Forehead"
                                                                                data-map='C' shape="poly"
                                                                                coords="107,134,249,132,250,83,121,82,115,97,109,112,105,124" />

                                                                            <area alt="" title="Left Forehead"
                                                                                data-map='D' shape="poly"
                                                                                coords="397,133,250,133,251,82,380,81,387,91,393,111,395,123" />

                                                                            <area alt="" title="Bridge of Nose"
                                                                                data-map='E' shape="poly"
                                                                                coords="250,191,198,306,306,305" />

                                                                            <area alt="" title="Left Eyebrow"
                                                                                data-map='F' shape="poly"
                                                                                coords="250,194,395,193,396,181,398,162,398,146,397,133,250,133" />

                                                                            <area alt="" title="Right Eyebrow"
                                                                                data-map='G' shape="poly"
                                                                                coords="105,193,249,194,250,134,106,135,104,152,105,163,106,174,106,187" />

                                                                            <area alt="" id="test"
                                                                                title="Left Eye" data-map='H'
                                                                                shape="poly"
                                                                                coords="250,193,295,283,398,283,401,274,402,252,400,231,399,213,396,192" />

                                                                            <area alt="" title="Right Eye"
                                                                                data-map='I' shape="poly"
                                                                                coords="102,285,209,282,251,195,250,192,104,192,104,203,102,218,101,229,99,240,99,254,102,276" />

                                                                            <area alt="" title="Nose"
                                                                                data-map='J' shape="poly"
                                                                                coords="199,305,304,306,326,351,175,351" />

                                                                            <area alt="" title="Mouth"
                                                                                data-map='K' shape="poly"
                                                                                coords="174,353,174,429,327,427,327,354" />

                                                                            <area alt="" title="Left Cheeks"
                                                                                data-map='L' shape="poly"
                                                                                coords="397,286,294,285,326,353,327,382,326,430,347,431,358,416,372,396,380,377,383,359,387,341" />

                                                                            <area alt="" title="Right Cheeks"
                                                                                data-map='M' shape="poly"
                                                                                coords="102,285,210,283,175,352,174,429,156,429,146,419,137,407,126,390,122,372,118,356,118,338,112,320" />

                                                                            <area alt="" title="Left Ear"
                                                                                data-map='N' shape="poly"
                                                                                coords="398,208,400,223,402,237,402,255,400,274,395,295,393,310,393,313,398,317,405,320,414,321,418,313,419,306,420,297,421,287,420,276,420,265,424,253,424,243,426,235,428,220,426,207,422,201,418,196,413,195,405,199,399,205" />

                                                                            <area alt="" title="Right Ear"
                                                                                data-map='O' shape="poly"
                                                                                coords="106,206,100,235,99,250,101,263,102,277,103,288,107,298,109,308,112,314,104,316,95,322,87,320,83,314,78,305,79,293,81,282,80,273,79,266,79,258,78,251,76,245,73,235,72,225,74,214,75,206,78,198,86,194,94,198" />

                                                                            <area alt="" title="Left Jaw"
                                                                                data-map='P' shape="poly"
                                                                                coords="320,452,252,450,254,427,347,430,334,441,327,450" />

                                                                            <area alt="" title="Right Jaw"
                                                                                data-map='Q' shape="poly"
                                                                                coords="182,452,254,453,254,430,158,429,161,439,174,447,181,452" />

                                                                            <area alt="" title="Chin"
                                                                                data-map='R' shape="poly"
                                                                                coords="181,451,320,452,302,465,290,475,277,483,252,480,240,483,222,479,200,469" />

                                                                        </map>
                                                                    </div>

                                                                    <!--/Female other parts-->
                                                                </div>
                                                            </div>
                                                            <canvas id='image2_canvas'></canvas><!-- green-->
                                                            <canvas id='image2_canvas_marked'></canvas><!-- red-->
                                                        </div>
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($is_ready_only != 1): ?>
                                                        <div class="img-desc_new">
                                                            <b><?php echo e('Description'); ?>:
                                                                <span class="float-right">
                                                                    <div class="btn btn-warning btn-sm addbodyparts">
                                                                        <?php echo e('Add'); ?>

                                                                    </div>
                                                                </span>
                                                            </b> <label id='des_injury1_label'></label>
                                                        </div>
                                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                        <div class="img-desc col-lg-4 col-md-4 col-sm-4"
                                                            style="float: right;">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- /.box-body -->
                                    </div>
                                    <input type="hidden" name="injuredPerson" id="injuredPerson" value="">

                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($is_ready_only != 1): ?>
                                    <div class="savesubmit text-center">
                                        <div class="">
                                            <button name="save_inj"
                                                style="background-color: #086ca6 !important;border-color: #086ca6 !important;"
                                                type="submit" id="button" value="Save & Submit"
                                                class="btn btn-secondary save_inj"><?php echo e('Save'); ?></button>

                                            <button type="button"
                                                style="background-color: #fd3550;border-color: #fd3550;"
                                                class="btn btn-secondary btn-warnings injcancel center"
                                                data-bs-dismiss="modal"><?php echo e('Cancel'); ?></button>
                                            <!--
                                                    <button type="button" style="background-color: #ffc107;border-color: #ffc107;" class="btn btn-secondary btn-warnings clearbodyparts" data-bs-dismiss="modal">Clear</button> -->

                                        </div>
                                    </div>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>

                                <!-- /.box-body -->
                            </div>
                            <!-- invetigation form end-->
                        </form>
                    </div>
                    <!--<div class="modal-footer">
                                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>                                                                                           </div>-->
                </div>
            </div>
        </div>
        <?php $__env->stopSection(); ?>
<?php $__env->startPush('script'); ?>
    <script type="text/javascript" nonce="projectcab">
         CKEDITOR.config.versionCheck = false;

        CKEDITOR.replace('innvesticationSum', {
            toolbar: [{
                    name: 'basicstyles',
                    items: ['Bold', 'Italic', 'Underline', 'Strike', 'RemoveFormat', 'Subscript', 'Superscript']
                },
                {
                    name: 'paragraph',
                    items: ['NumberedList', 'BulletedList']
                },
                {
                    name: 'colors',
                    items: ['TextColor', ]
                }
            ]
        });
        CKEDITOR.replace('immuediateCause', {
            toolbar: [{
                    name: 'basicstyles',
                    items: ['Bold', 'Italic', 'Underline', 'Strike', 'RemoveFormat', 'Subscript', 'Superscript']
                },
                {
                    name: 'paragraph',
                    items: ['NumberedList', 'BulletedList']
                },
                {
                    name: 'colors',
                    items: ['TextColor', ]
                }
            ]
        })
        CKEDITOR.replace('possibleCause', {
            toolbar: [{
                    name: 'basicstyles',
                    items: ['Bold', 'Italic', 'Underline', 'Strike', 'RemoveFormat', 'Subscript', 'Superscript']
                },
                {
                    name: 'paragraph',
                    items: ['NumberedList', 'BulletedList']
                },
                {
                    name: 'colors',
                    items: ['TextColor', ]
                }
            ]
        })
        CKEDITOR.replace('contributingCause', {
            toolbar: [{
                    name: 'basicstyles',
                    items: ['Bold', 'Italic', 'Underline', 'Strike', 'RemoveFormat', 'Subscript', 'Superscript']
                },
                {
                    name: 'paragraph',
                    items: ['NumberedList', 'BulletedList']
                },
                {
                    name: 'colors',
                    items: ['TextColor', ]
                }
            ]
        })
        CKEDITOR.replace('userfile', {
            toolbar: [{
                    name: 'basicstyles',
                    items: ['Bold', 'Italic', 'Underline', 'Strike', 'RemoveFormat', 'Subscript', 'Superscript']
                },
                {
                    name: 'paragraph',
                    items: ['NumberedList', 'BulletedList']
                },
                {
                    name: 'colors',
                    items: ['TextColor', ]
                }
            ]
        })
        CKEDITOR.replace('recommendation', {
            toolbar: [{
                    name: 'basicstyles',
                    items: ['Bold', 'Italic', 'Underline', 'Strike', 'RemoveFormat', 'Subscript', 'Superscript']
                },
                {
                    name: 'paragraph',
                    items: ['NumberedList', 'BulletedList']
                },
                {
                    name: 'colors',
                    items: ['TextColor', ]
                }
            ]
        })
        $('.clockpicker').clockpicker({
            autoclose: true
        });
        // $(".select3").select2();
        // $(".select4").select2();
        // $(".select5").select2();
        // $(".select6").select2();
        // $(".select7").select2();

        $(document).ready(function() {
            var initialCompanyId = $('#cont_company').val();
            var preselectedLocationId = "<?php echo e(encryptId($inc_nodif_data->specific_location_id) ?? '0'); ?>";
            var preselectedUnitId = "<?php echo e(encryptId($inc_nodif_data->location_id) ?? '0'); ?>";
            var preselectedDepartmentId = "<?php echo e(encryptId($inc_nodif_data->dept_id) ?? '0'); ?>";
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
                        url: "<?php echo e(admin_url('location/ajax-list/')); ?>" + cont_company + '/' +
                            preselectedLocationId,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            console.log("Fetched Locations:", data);
                            console.log("Preselected Location ID:", preselectedLocationId);

                            $('#cont_location').empty().append(
                                '<option value="">Select Location</option>');
                            $.each(data, function(key, value) {
                                console.log("Comparing:", value.id, "with",
                                    preselectedLocationId);
                                var selected = (String(value.id).trim() === String(
                                    preselectedLocationId).trim()) ? 'selected' : '';
                                console.log("Result:", selected);
                                $('#cont_location').append('<option value="' + value.id + '" ' +
                                    selected + '>' + value.name + '</option>');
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
                        url: "<?php echo e(admin_url('unit/ajax-list/')); ?>" + cont_location + '/' +
                            preselectedUnitId,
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
        $('#accidentAvoidabdes').hide();
        $('input[name="accidentAvoidab"]').change(function() {
            if ($(this).val() === 'Y') {
                $('#accidentAvoidabdes').show();
            } else {
                $('#accidentAvoidabdes').hide();
            }
        });
        $(document).on('change', '.invesPersonName', function() {
            let index = $(this).data('index');
            let selected = $(this).find('option:selected');

            let empId = selected.data('empid') || '';
            let role = selected.data('role') || '';
            let roleId = selected.data('roleid') || '';
            let phone = selected.data('phone') || '';

            $('#suppersonEmpIds' + index).val(empId);
            $('#supperJobTitle' + index).val(role);
            $('#suppersonJobTitleId' + index).val(role);
            $('#supperMobile' + index).val(phone);
        });
        $(document).on('change', '.InvPersonName', function() {
            let index = $(this).data('index');
            let selected = $(this).find('option:selected');

            let empId = selected.data('empid') || '';
            let role = selected.data('role') || '';
            let roleId = selected.data('roleid') || '';
            let phone = selected.data('phone') || '';

            $('#InvpersonEmpIds' + index).val(empId);
            $('#InvperJobTitle' + index).val(role);
            $('#InvpersonJobTitleId' + index).val(role);
            $('#InvperMobile' + index).val(phone);
        });
        $(document).on('change', '.InterPersonName', function() {
            let index = $(this).data('index');
            let selected = $(this).find('option:selected');

            let empId = selected.data('empid') || '';
            let role = selected.data('role') || '';
            let roleId = selected.data('roleid') || '';
            let phone = selected.data('phone') || '';

            $('#personEmpIds' + index).val(empId);
            $('#perJobTitle' + index).val(role);
            $('#personJobTitleId' + index).val(role);
            $('#perMobile' + index).val(phone);
        });
        // Check All checkbox
        $('.checkAllClass').click(function() {
            var alt = $(this).attr('alt');
            $('.incidentClass').prop('checked', this.checked);
        });
        var AuthorityValues = '<?php echo e($details['IncidentInvestigationData']['inc_authority_involved'] ?? ''); ?>';
        if (AuthorityValues === 'Y') {
            $('.authorityInvolvedHide').removeClass('d-none');
        } else {
            $('.authorityInvolvedHide').addClass('d-none');
        }
        var AccidentValues = '<?php echo e($details['IncidentInvestigationData']['accitent_avoidable'] ?? ''); ?>';
        if (AccidentValues === 'Y') {
            $('#accidentAvoidabdes').show();
        } else {
            $('#accidentAvoidabdes').hide();
        }
        $(document).on('click', '.delete', function() {
            let rowId = $(this).data('row');
            $('#RowInterView' + rowId).remove();
        });
        $(function() {
            var scntDiv = $('.personInterTable1 tbody'); // Target tbody specifically
            <?php $totalRows = count($details['superiorAllDetails']); ?>
            var i = <?php echo e($totalRows); ?>;
            // Function to add new row
            $(document).on('click', '.addPersonInter', function() {
                if (i < 10) {
                    let html = `
                <tr id="RowInterView${i}">
                    <td>
                        <label>Employee Name <span class="text-danger">*</span></label>
                        <div>
                            <select class="form-control invesPersonName select2" name="superiorDatas[${i}][supEmployeeName]" id="empSelect${i}" data-index="${i}">
                                <option value="">Select - Emp</option>
                                <?php $__currentLoopData = $employee; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $em): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($em->user_id); ?>"
                                        data-empid="<?php echo e($em->emp_id); ?>"
                                        data-role="<?php echo e($em->designation_name); ?>"
                                        data-roleid="<?php echo e($em->designation_id); ?>"
                                        data-phone="<?php echo e($em->mobile_no); ?>">
                                        <?php echo e($em->emp_name); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                    </td>
                    <td>
                        <label>Employee ID</label>
                        <input type="text" name="superiorDatas[${i}][supEmployeeId]" class="form-control personEmpIds" id="suppersonEmpIds${i}" readonly>
                    </td>
                    <td>
                        <label>Phone Number</label>
                        <input type="text" name="superiorDatas[${i}][mobile]" class="form-control perMobile" id="supperMobile${i}" readonly>
                    </td>
                    <td>
                        <div>
                            <div class="form-check-inline">
                                <input class="form-check-input" type="radio" id="idsuperiorPresentY" name="superiorDatas[${i}][present]" value="Y">
                                <label class="form-check-label" for="idsuperiorPresentY">
                                    Yes
                                </label>
                            </div>
                            <div class="form-check-inline">
                                <input class="form-check-input" type="radio" id="idsuperiorPresentN" name="superiorDatas[${i}][present]" value="N">
                                <label class="form-check-label" for="idsuperiorPresentN">
                                    No
                                </label>
                            </div>
                        </div>
                    </td>
                    <td>
                        <button type="button" class="btn btn-danger btn-sm delete" data-row="${i}" title="Remove Row">
                            <i class="fa fa-trash"></i>
                        </button>
                        <input type="hidden" name="superiorDatas[${i}][INCIDENT_NOTIFY_ID]" id="INCIDENT_NOTIFY_ID${i}" value="">
                    </td>
                </tr>`;

                    scntDiv.append(html);

                    // Initialize select2 for the new dropdown
                    $('#empSelect' + i).select2();

                    i++;
                } else {
                    alert('Maximum 10 rows allowed');
                }
            });

            // Delete row functionality


            // Auto-fill data on employee select
            $(document).on('change', '.invesPersonName', function() {
                let index = $(this).data('index');
                let selected = $(this).find('option:selected');

                $('#suppersonEmpIds' + index).val(selected.data('empid') || '');
                $('#supperJobTitle' + index).val(selected.data('role') || '');
                $('#suppersonJobTitleId' + index).val(selected.data('roleid') || '');
                $('#supperMobile' + index).val(selected.data('phone') || '');
            });
        });
        $(function() {
            var scntDiv = $('.InvpersonInterTable2 tbody');
            var i = <?php echo e(count($investigation_emp)); ?>; // Start counter from existing rows count

            // Add row
            $(document).on('click', '.addInvPer', function() {
                if (i < 10) {
                    let html = `
                    <tr id="RowInvView${i}">
                        <td>
                            <div>
                                <select class="form-control InvPersonName select2" name="invesEmployeeInform[${i}][employeeInvesName]" id="empSelecto${i}" data-index="${i}">
                                    <option value="">Select - Emp</option>
                                    <?php $__currentLoopData = $employee; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $em): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($em->user_id); ?>"
                                            data-empid="<?php echo e($em->emp_id); ?>"
                                            data-role="<?php echo e($em->designation_name); ?>"
                                            data-roleid="<?php echo e($em->designation_id); ?>"
                                            data-phone="<?php echo e($em->mobile_no); ?>">
                                            <?php echo e($em->emp_name); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                        </td>
                        <td>
                            <input type="text" name="invesEmployeeInform[${i}][invesEmployeeid]" class="form-control personEmpIds" id="InvpersonEmpIds${i}" readonly>
                        </td>
                        <td>
                            <input type="text" name="invesEmployeeInform[${i}][invesDesignation]" class="form-control perJobTitle" id="InvperJobTitle${i}" readonly>
                            <input type="hidden" name="invesEmployeeInform[${i}][InvpersonJobTitleId]" id="InvpersonJobTitleId${i}">
                        </td>
                        <td>
                            <input type="text" name="invesEmployeeInform[${i}][empMobile]" class="form-control perMobile" id="InvperMobile${i}" readonly>
                        </td>
                        <td>
                            <button type="button" class="btn btn-danger btn-sm delete" data-row="${i}" title="Remove Row">
                                <i class="fa fa-trash"></i>
                            </button>
                            <input type="hidden" name="invesEmployeeInform[${i}][inc_investigation_team_id]" id="inc_investigation_team_id${i}" value="">
                        </td>
                    </tr>`;

                    scntDiv.append(html);
                    $('#empSelecto' + i).select2(); // init Select2
                    i++;
                } else {
                    alert('Maximum 10 rows allowed');
                }
            });

            // Delete row
            $(document).on('click', '.delete', function() {
                let rowId = $(this).data('row');
                $('#RowInvView' + rowId).remove();
            });

            // Auto-fill details
            $(document).on('change', '.InvPersonName', function() {
                let index = $(this).data('index');
                let selected = $(this).find('option:selected');
                $('#InvpersonEmpIds' + index).val(selected.data('empid') || '');
                $('#InvperJobTitle' + index).val(selected.data('role') || '');
                $('#InvpersonJobTitleId' + index).val(selected.data('roleid') || '');
                $('#InvperMobile' + index).val(selected.data('phone') || '');
            });
        });
        $(function() {
            var scntDiv = $('.personInterTable3 tbody'); // Target tbody specifically
            <?php $totalRows = count($details['personInterviewd']); ?>
            var i = <?php echo e($totalRows); ?>;

            // Function to add new row
            $(document).on('click', '.addPersonInterview', function() {
                if (i < 10) {
                    let html = `
                <tr id="RowInterView${i}">
                    <td>
                        <label>Employee Name <span class="text-danger">*</span></label>
                        <div>
                            <select class="form-control InterPersonName select2" name="personDatas[${i}][perEmployeeName]" id="empSelectp${i}" data-index="${i}">
                                <option value="">Select - Emp</option>
                                <?php $__currentLoopData = $employee; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $em): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($em->user_id); ?>"
                                        data-empid="<?php echo e($em->emp_id); ?>"
                                        data-role="<?php echo e($em->designation_name); ?>"
                                        data-roleid="<?php echo e($em->designation_id); ?>"
                                        data-phone="<?php echo e($em->mobile_no); ?>">
                                        <?php echo e($em->emp_name); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                    </td>
                    <td>
                        <label>Employee ID</label>
                        <input type="text" name="personDatas[${i}][perEmployeeId]" class="form-control personEmpIds" id="personEmpIds${i}" readonly>
                    </td>
                    <td>
                        <label>Designation</label>
                        <input type="text" name="personDatas[${i}][personJobTitle]" class="form-control perJobTitle" id="perJobTitle${i}" readonly>
                        <input type="hidden" name="personDatas[${i}][personJobTitleId]" id="personJobTitleId${i}">
                    </td>
                    <td>
                        <label>Phone Number</label>
                        <input type="text" name="personDatas[${i}][personMobile]" class="form-control perMobile" id="perMobile${i}" readonly>
                    </td>
                    <td>
                        <button type="button" class="btn btn-danger btn-sm delete" data-row="${i}" title="Remove Row">
                            <i class="fa fa-trash"></i>
                        </button>
                        <input type="hidden" name="personDatas[${i}][INCIDENT_NOTIFY_ID]" id="INCIDENT_NOTIFY_ID${i}" value="">
                    </td>
                </tr>`;

                    scntDiv.append(html);

                    // Initialize select2 for the new dropdown
                    $('#empSelectp' + i).select2();

                    i++;
                } else {
                    alert('Maximum 10 rows allowed');
                }
            });

            // Delete row functionality
            $(document).on('click', '.delete', function() {
                let rowId = $(this).data('row');
                $('#RowInterView' + rowId).remove();
            });

            // Auto-fill data on employee select
            $(document).on('change', '.InterPersonName', function() {
                let index = $(this).data('index');
                let selected = $(this).find('option:selected');

                $('#personEmpIds' + index).val(selected.data('empid') || '');
                $('#perJobTitle' + index).val(selected.data('role') || '');
                $('#personJobTitleId' + index).val(selected.data('roleid') || '');
                $('#perMobile' + index).val(selected.data('phone') || '');
            });
        });
        $(document).ready(function() {
            <?php $totalRows = count($details['personconInterviewd']); ?>
            let i = <?php echo e($totalRows); ?>;
            const maxRows = 10;
            const tbody = $('#contractorTable tbody');

            $('.addPersonconInter').on('click', function() {
                if (i < maxRows) {
                    const newRow = `
            <tr id="RowInterView${i}">
                <td>
                    <input type="text" name="personconDatas[${i}][con_name]"
                           class="form-control con_name"
                           id="con_name${i}" data-index="${i}">
                </td>
                <td>
                    <input type="text" name="personconDatas[${i}][DESIGNATION_NAME]"
                           class="form-control DESIGNATION_NAME"
                           id="DESIGNATION_NAME${i}">
                </td>
                <td>
                    <div class="input-group">
                        <input type="text" maxlength="16" minlength="10"
                               name="personconDatas[${i}][personMobile]"
                               class="form-control perMobile"
                               id="perMobile${i}">
                    </div>
                </td>
                <td>
                    <input type="text" name="personconDatas[${i}][remarks]"
                           class="form-control remarks"
                           id="remarks${i}" data-index="${i}">
                </td>
                <td>
                    <button type="button" class="btn btn-danger btn-sm deleteContractor"
                            data-index="${i}" title="Remove Row">
                        <i class="fa fa-trash"></i>
                    </button>
                </td>
            </tr>`;

                    tbody.append(newRow);
                    i++;
                } else {
                    alert(`Maximum ${maxRows} contractors allowed`);
                }
            });

            // Delete row
            $(document).on('click', '.deleteContractor', function() {
                const rowIndex = $(this).data('index');
                $(`#RowInterView${rowIndex}`).remove();

                // Re-index remaining rows if needed
                // (Optional: implement if you need sequential numbering after deletion)
            });
        });


        $('[name="authorityInvol"]').change(function() {
            var authorityValue = $(this).val();
            if (authorityValue == 'Y') {
                $('.authorityInvolvedHide').removeClass('d-none');
            } else {
                $('.authorityInvolvedHide').addClass('d-none');
            }
        });
        $(document).ready(function() {
            // Show/hide the asset details block based on Yes/No radio button
            $('input[name="assetDetails"]').change(function() {
                if ($(this).val() === 'Y') {
                    $('.AssetDetailsHide').removeClass('d-none');
                } else {
                    $('.AssetDetailsHide').addClass('d-none');
                }
            });

            // Dynamic Add Asset Rows
            let assetIndex = <?php echo e(isset($details['AssetAllDetails']) ? count($details['AssetAllDetails']) : 1); ?>;
            const maxAssetRows = 10;

            $(document).on('click', '.addAssetDet', function() {
                if (assetIndex >= maxAssetRows) return;

                const row = `
                    <tbody id="uniqAsstId${assetIndex}">
                        <tr id="RowAsset${assetIndex}">
                            <td>
                                <label>Estimated Cost of Damage</label>
                                <input type="text" name="assetDatas[${assetIndex}][assetEstimate]" class="form-control" maxlength="50">
                            </td>
                            <td>
                                <label>Name of Operator/Driver/Vessel Master</label>
                                <input type="text" name="assetDatas[${assetIndex}][assetNameOfOperator]" class="form-control">
                            </td>
                            <td>
                                <label>Phone No</label>
                                <input type="text" name="assetDatas[${assetIndex}][assetPhone]" class="form-control" maxlength="16" minlength="10">
                            </td>
                            <td>
                                <label>Owner/Company Name</label>
                                <input type="text" name="assetDatas[${assetIndex}][assetOwner]" class="form-control" maxlength="100">
                            </td>
                            <td>
                                <label>Plate No</label>
                                <input type="text" name="assetDatas[${assetIndex}][assetPlate]" class="form-control" maxlength="20">
                            </td>
                        </tr>
                        <tr id="RowAsset${assetIndex}">
                            <td colspan="4">
                                <label>Description</label>
                                <textarea name="assetDatas[${assetIndex}][assetDescription]" class="form-control"></textarea>
                            </td>
                            <td>
                                <button type="button" class="btn btn-danger removeAssetRow" data-id="${assetIndex}">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    </tbody>
                `;

                $('.AssetTable').append(row);
                assetIndex++;
            });

            // Delete asset row
            $(document).on('click', '.removeAssetRow', function() {
                const id = $(this).data('id');
                $(`#uniqAsstId${id}`).remove();
            });
        });
        <?php if(in_array($inc_nodif_data->ins_app_status, [13, 9])): ?>
            $('.reviewed').removeClass('d-none');
        <?php endif; ?>
        <?php if(in_array($inc_nodif_data->ins_app_status, [6, 11])): ?>
            $('.verified').removeClass('d-none');
        <?php endif; ?>
        <?php if(in_array($inc_nodif_data->ins_app_status, [8])): ?>
            $('.approved').removeClass('d-none');
        <?php endif; ?>
        $(function() {
            var scntDiv = $('.circumstanceTable');
            var i = $('.circumstanceTable tr').length;
            $(document).on('click', '.addCircumstance', function() {
                if (i < 20) { // Limit to 20 rows if needed
                    $('<tr id="RowCircumstance' + i + '">' +
                        '<td style="width: 17%;">' +
                        '<textarea cols="5" rows="2" class="form-control circumDescrOne"' +
                        'name="circumstanceDatas[' + i + '][circumDescrOne]"' +
                        'id="circumDescrOne' + i + '"></textarea>' +
                        '</td>' +
                        '<td style="width: 4%; text-align: center;">' +
                        '<i class="fas fa-arrow-right" style="font-size: 2em;"></i>' +
                        '</td>' +
                        '<td style="width: 17%;">' +
                        '<textarea cols="5" rows="2" class="form-control circumDescrTwo"' +
                        'name="circumstanceDatas[' + i + '][circumDescrTwo]"' +
                        'id="circumDescrTwo' + i + '"></textarea>' +
                        '</td>' +
                        '<td style="width: 4%; text-align: center;">' +
                        '<i class="fas fa-arrow-right" style="font-size: 2em;"></i>' +
                        '</td>' +
                        '<td style="width: 17%;">' +
                        '<textarea cols="5" rows="2" class="form-control circumDescrThree"' +
                        'name="circumstanceDatas[' + i + '][circumDescrThree]"' +
                        'id="circumDescrThree' + i + '"></textarea>' +
                        '</td>' +
                        '<td style="width: 4%; text-align: center;">' +
                        '<i class="fas fa-arrow-right" style="font-size: 2em;"></i>' +
                        '</td>' +
                        '<td style="width: 17%;">' +
                        '<textarea cols="5" rows="2" class="form-control circumDescrFour"' +
                        'name="circumstanceDatas[' + i + '][circumDescrFour]"' +
                        'id="circumDescrFour' + i + '"></textarea>' +
                        '</td>' +
                        '<td style="width: 4%; text-align: center;">' +
                        '<i class="fas fa-arrow-right" style="font-size: 2em;"></i>' +
                        '</td>' +
                        '<td style="width: 17%;">' +
                        '<textarea cols="5" rows="2" class="form-control circumDescrFive"' +
                        'name="circumstanceDatas[' + i + '][circumDescrFive]"' +
                        'id="circumDescrFive' + i + '"></textarea>' +
                        '</td>' +
                        '<td style="width: 3%; text-align: center;">' +
                        '<button type="button" alt="' + i +
                        '" class="btn btn-danger btn-sm deleteCircumstance" id="delete" title="Delete row">' +
                        '<i class="fas fa-trash"></i>' +
                        '</button>' +
                        '</td>' +
                        '</tr>').appendTo(scntDiv);
                    i++;
                }
            });

            // Delete row functionality
            $(document).on('click', '.deleteCircumstance', function() {
                var rowId = $(this).attr('alt');
                $('#RowCircumstance' + rowId).remove();
                // You may want to reindex the remaining rows here if needed
            });
        });

        $(document).ready(function() {
            let rowCount = $(".ActivePlanTable tbody tr").length;
            // Initialize datepicker and select2 for the first row
            $('.datepick').datepicker({
                format: 'dd-mm-yyyy',
                autoclose: true
            });
            // $('.select2').select2();

            // Add new row
            $(document).on('click', '.addActionPlanDet', function() {
                if (rowCount < 10) { // Limit to 10 rows
                    const newRow = `
                    <tr id="RowActionPlan${rowCount}">
                        <td>
                            <label>Corrective / Preventive</label>
                            <textarea cols="5" rows="2" class="form-control activePreventive"
                                name="activePlanDatas[${rowCount}][activePreventive]"
                                id="activePreventive${rowCount}"></textarea>
                        </td>
                        <td>
                            <label>Responsibility (by whom?)</label>
                            <select class="form-control activeResponName select2"
                                name="activePlanDatas[${rowCount}][activeResponName]">
                                <option value="">Select - Emp</option>
                                <?php $__currentLoopData = $employee; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $emp_name): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e(encryptId($emp_name->user_id)); ?>" data-name="<?php echo e($emp_name->emp_name); ?>">
                                        <?php echo e($emp_name->emp_name); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </td>
                        <td>
                            <label>Date by when</label>
                            <input type="text" name="activePlanDatas[${rowCount}][activeDate]"
                                class="form-control datepick" autocomplete="off"/>
                        </td>
                        <td>
                            <button type="button" class="btn btn-danger btn-sm delete-row"
                                title="Delete row">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                        <td>
                            <div class="btn btn-warning btn-sm AtarPageInsert"
                                id="AtarPageInsert${rowCount}"
                                style="pointer-events: none;"
                                title="Please enter corrective/preventive action">
                                Report to ATAR
                            </div>
                            <input type="hidden" name="AtarPageInsertId${rowCount}" value="0">
                        </td>
                        <input type="hidden" name="activePlanDatas[${rowCount}][ACTION_PLAN_ID]" value="">
                    </tr>
                    `;

                    // Append to tbody instead of directly to table
                    $('.ActivePlanTable tbody').append(newRow);

                    // Initialize plugins for new row
                    $('#RowActionPlan' + rowCount + ' .datepick').datepicker({
                        format: 'dd-mm-yyyy',
                        autoclose: true
                    });
                    $('#RowActionPlan' + rowCount + ' .select2');

                    rowCount++;
                } else {
                    alert('Maximum 10 action plans allowed');
                }
            });

            // Delete row
            $(document).on('click', '.delete-row', function() {
                if ($('.ActivePlanTable tbody tr').length > 1) {
                    $(this).closest('tr').remove();
                } else {
                    // If it's the last row, just clear the values
                    $('#RowActionPlan0 textarea, #RowActionPlan0 input[type="text"]').val('');
                    $('#RowActionPlan0 select').val('').trigger('change');
                }
            });
        });
        $(document).on('click', '.AtarPageInsert', function() {
            $('.test').removeClass('d-none');

            // Get the row ID from the closest tr element
            var rowId = $(this).closest('tr').attr('id').replace('RowActionPlan', '');

            // Get the necessary values
            var investId = '<?php echo e($incident_id); ?>';
            var activePreventive = $('#activePreventive' + rowId).val();
            var attr_r = ''; // Set this if you need it
            var attr_oldcapa = ''; // Set this if you need it

            // Set the hidden input value
            $("#AtarPageInsertId" + rowId).val(1);

            // Prepare the URL and data
            var url = "<?php echo e(admin_url('incident/investigation/SendToATARDetails')); ?>";
            var data = {
                investId: investId,
                activePreventive: activePreventive,
                attr_r: attr_r,
                attr_oldcapa: attr_oldcapa,
                _token: '<?php echo e(csrf_token()); ?>'
            };

            // Disable the button and add tooltip
            $(this).attr('style', 'pointer-events: none;');
            $(this).tooltip({
                content: "<strong>Processing...</strong>",
                track: true
            });

            // Make the AJAX request
            $.ajax({
                type: 'POST',
                url: url,
                data: data,
                cache: false,
                success: function(response) {
                    $('.alert-msg').html(
                        '<div class="alert alert-success">ATAR Sent Successfully!</div>');
                    $(".alert-msg").show().delay(2500).fadeOut();

                    setTimeout(function() {
                        $('#draggable3').modal('hide');
                        $(".modal-backdrop").remove();
                    }, 1000);
                },
                error: function(xhr) {
                    $('.alert-msg').html('<div class="alert alert-danger">Error sending to ATAR</div>');
                    $(".alert-msg").show().delay(2500).fadeOut();
                }
            });
        });

        $(document).on('keyup', '.activePreventive', function() {
            var rowId = $(this).closest('tr').attr('id').replace('RowActionPlan', '');
            var valOfcaPa = $(this).val().trim();
            var AtarPageInsertId = $('#AtarPageInsertId' + rowId).val();
            var $atarButton = $("#AtarPageInsert" + rowId);
            if (AtarPageInsertId == '1') {
                $atarButton.attr('style', 'pointer-events: none;')
                    .attr('title', 'Already submitted to ATAR');
            } else {
                if (valOfcaPa !== '') {
                    $atarButton.attr('style', 'pointer-events: auto;')
                        .attr('title', 'Click to submit to ATAR');
                } else {
                    $atarButton.attr('style', 'pointer-events: none;')
                        .attr('title', 'Please enter corrective/preventive action');
                }
            }
            if (!$atarButton.data('bs.tooltip')) {
                $atarButton.tooltip({
                    trigger: 'hover',
                    placement: 'top'
                });
            }
        });

        $(document).ready(function() {
            let attachmentCount = $('.AttachTable tr[id^="RowAttach"]').length;

            // Add new attachment row
            $(document).on('click', '.addAttachDetails', function() {
                if (attachmentCount < 10) { // Limit to 10 attachments
                    const newRow = `
                    <tr id="RowAttach${attachmentCount}">
                        <td width="40%">
                            <label>File <span class="text-danger">*</span></label>
                            <div class="form-group form-input">
                                <div class="fileinput fileinput-new mb-0" data-provides="fileinput">
                                    <div class="fileinput-preview img-thumbnail" data-trigger="fileinput"
                                        style="width: 200px; height: 150px;">
                                        <img src="<?php echo e(asset('assets/images/photo.png')); ?>" class="img-fluid"/>
                                    </div>
                                    <div class="mt-2">
                                        <span class="btn-file"
                                                    style="display: inline-block;">
                                        <span class="btn btn-sm btn-primary fileinput-new">
                                            <i class="fas fa-upload"></i> Select File
                                        </span>
                                        <span class="btn btn-sm btn-warning fileinput-exists">
                                            <i class="fas fa-sync-alt"></i> Change
                                        </span>
                                        <input type="file" accept="image/*,application/pdf"
                                            name="attachments[${attachmentCount}][file]" class="form-control other_competency_certi" required></span>
                                    </div>
                                    <small class="form-text text-muted">Allowed types: JPG, PNG, PDF (Max 2MB)</small>
                                    <span class="error fileuploaderror text-danger"></span>
                                </div>
                            </div>
                        </td>
                        <td width="50%">
                            <label>Description <span class="text-danger">*</span></label>
                            <textarea class="form-control" name="attachments[${attachmentCount}][description]" rows="4"
                                    placeholder="Enter file description..." required></textarea>
                        </td>
                        <td width="10%" class="align-middle">
                            <button type="button" class="btn btn-danger btn-sm remove-attachment" title="Remove attachment">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                    `;

                    $('.AttachTable tbody').append(newRow);
                    attachmentCount++;

                    // Initialize file input for the new row
                    $('.fileinput').fileinput({
                        showUpload: false,
                        showCaption: false,
                        browseClass: "btn btn-primary",
                        removeClass: "btn btn-danger",
                        previewFileType: "image",
                        allowedFileExtensions: ["jpg", "jpeg", "png", "gif", "pdf"],
                        maxFileSize: 2048 // 2MB
                    });
                } else {
                    alert('Maximum 10 attachments allowed');
                }
            });

            // Remove attachment row
            $(document).on('click', '.remove-attachment', function() {
                $(this).closest('tr').remove();
                // Don't decrement attachmentCount to maintain unique indexes
            });

            // Initialize file input for the first row
            $('.fileinput').fileinput({
                showUpload: false,
                showCaption: false,
                browseClass: "btn btn-primary",
                removeClass: "btn btn-danger",
                previewFileType: "image",
                allowedFileExtensions: ["jpg", "jpeg", "png", "gif", "pdf"],
                maxFileSize: 2048 // 2MB
            });
        });



        //         let rowId = $(this).data('row');
        // $('#RowInterView' + rowId).remove();

        $(document).on('click', '.recordDelete', function() {
            var deleteBtn = $(this);
            var id = deleteBtn.data('id');
            var rowId = deleteBtn.data('row'); // Use the correct reference
            // alert(id); // For debugging if needed

            Swal.fire({
                title: "Are you sure?",
                text: "You want to delete this entry?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes, delete it!",
                cancelButtonText: "No, cancel!",
                confirmButtonColor: "#28a745",
                cancelButtonColor: "#dc3545"
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "<?php echo e(admin_url('incident/investigation/sup_deleteone')); ?>", // adjust route as needed
                        method: "POST",
                        headers: {
                            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content")
                        },
                        data: {
                            id: id
                        },
                        success: function(response) {
                            Swal.fire({
                                title: "Deleted!",
                                text: "Record has been deleted successfully.",
                                icon: "success",
                                confirmButtonColor: "#007bff"
                            }).then(() => {
                                $('#RowInterView' + rowId).remove();
                            });
                        },
                        error: function(xhr) {
                            Swal.fire({
                                title: "Error!",
                                text: "Something went wrong. Please try again.",
                                icon: "error"
                            });
                        }
                    });
                }
            });
        });
        $(document).on('click', '.recordDelete_inv', function() {
            var deleteBtn = $(this);
            var id = deleteBtn.data('id');
            var rowId = deleteBtn.data('row'); // Use the correct reference
            // alert(id); // For debugging if needed

            Swal.fire({
                title: "Are you sure?",
                text: "You want to delete this entry?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes, delete it!",
                cancelButtonText: "No, cancel!",
                confirmButtonColor: "#28a745",
                cancelButtonColor: "#dc3545"
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "<?php echo e(admin_url('incident/investigation/inv_deleteone')); ?>", // adjust route as needed
                        method: "POST",
                        headers: {
                            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content")
                        },
                        data: {
                            id: id
                        },
                        success: function(response) {
                            Swal.fire({
                                title: "Deleted!",
                                text: "Record has been deleted successfully.",
                                icon: "success",
                                confirmButtonColor: "#007bff"
                            }).then(() => {
                                $('#RowInterView' + rowId).remove();
                            });
                        },
                        error: function(xhr) {
                            Swal.fire({
                                title: "Error!",
                                text: "Something went wrong. Please try again.",
                                icon: "error"
                            });
                        }
                    });
                }
            });
        });
        $(document).on('click', '.recordDelete_ass', function() {
            var deleteBtn = $(this);
            var id = deleteBtn.data('id');
            var rowId = deleteBtn.data('row'); // Use the correct reference
            // alert(id); // For debugging if needed

            Swal.fire({
                title: "Are you sure?",
                text: "You want to delete this entry?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes, delete it!",
                cancelButtonText: "No, cancel!",
                confirmButtonColor: "#28a745",
                cancelButtonColor: "#dc3545"
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "<?php echo e(admin_url('incident/investigation/ass_deleteone')); ?>", // adjust route as needed
                        method: "POST",
                        headers: {
                            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content")
                        },
                        data: {
                            id: id
                        },
                        success: function(response) {
                            Swal.fire({
                                title: "Deleted!",
                                text: "Record has been deleted successfully.",
                                icon: "success",
                                confirmButtonColor: "#007bff"
                            }).then(() => {
                                $('#RowAsset' + rowId).remove();
                            });
                        },
                        error: function(xhr) {
                            Swal.fire({
                                title: "Error!",
                                text: "Something went wrong. Please try again.",
                                icon: "error"
                            });
                        }
                    });
                }
            });
        });
        $(document).on('click', '.recordDelete_per_emp', function() {
            var deleteBtn = $(this);
            var id = deleteBtn.data('id');
            var rowId = deleteBtn.data('row'); // Use the correct reference
            // alert(id); // For debugging if needed

            Swal.fire({
                title: "Are you sure?",
                text: "You want to delete this entry?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes, delete it!",
                cancelButtonText: "No, cancel!",
                confirmButtonColor: "#28a745",
                cancelButtonColor: "#dc3545"
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "<?php echo e(admin_url('incident/investigation/per_emp_deleteone')); ?>", // adjust route as needed
                        method: "POST",
                        headers: {
                            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content")
                        },
                        data: {
                            id: id
                        },
                        success: function(response) {
                            Swal.fire({
                                title: "Deleted!",
                                text: "Record has been deleted successfully.",
                                icon: "success",
                                confirmButtonColor: "#007bff"
                            }).then(() => {
                                $('#RowInterView' + rowId).remove();
                            });
                        },
                        error: function(xhr) {
                            Swal.fire({
                                title: "Error!",
                                text: "Something went wrong. Please try again.",
                                icon: "error"
                            });
                        }
                    });
                }
            });
        });
        $(document).on('click', '.recordDelete_per_con', function() {
            var deleteBtn = $(this);
            var id = deleteBtn.data('id');
            var rowId = deleteBtn.data('row'); // Use the correct reference
            // alert(id); // For debugging if needed

            Swal.fire({
                title: "Are you sure?",
                text: "You want to delete this entry?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes, delete it!",
                cancelButtonText: "No, cancel!",
                confirmButtonColor: "#28a745",
                cancelButtonColor: "#dc3545"
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "<?php echo e(admin_url('incident/investigation/per_con_deleteone')); ?>", // adjust route as needed
                        method: "POST",
                        headers: {
                            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content")
                        },
                        data: {
                            id: id
                        },
                        success: function(response) {
                            Swal.fire({
                                title: "Deleted!",
                                text: "Record has been deleted successfully.",
                                icon: "success",
                                confirmButtonColor: "#007bff"
                            }).then(() => {
                                $('#RowInterView' + rowId).remove();
                            });
                        },
                        error: function(xhr) {
                            Swal.fire({
                                title: "Error!",
                                text: "Something went wrong. Please try again.",
                                icon: "error"
                            });
                        }
                    });
                }
            });
        });
        $(document).on('click', '.recordDelete_cir', function() {
            var deleteBtn = $(this);
            var id = deleteBtn.data('id');
            var rowId = deleteBtn.data('row'); // Use the correct reference
            // alert(id); // For debugging if needed

            Swal.fire({
                title: "Are you sure?",
                text: "You want to delete this entry?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes, delete it!",
                cancelButtonText: "No, cancel!",
                confirmButtonColor: "#28a745",
                cancelButtonColor: "#dc3545"
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "<?php echo e(admin_url('incident/investigation/cir_deleteone')); ?>", // adjust route as needed
                        method: "POST",
                        headers: {
                            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content")
                        },
                        data: {
                            id: id
                        },
                        success: function(response) {
                            Swal.fire({
                                title: "Deleted!",
                                text: "Record has been deleted successfully.",
                                icon: "success",
                                confirmButtonColor: "#007bff"
                            }).then(() => {
                                $('#RowCircumstance' + rowId).remove();
                            });
                        },
                        error: function(xhr) {
                            Swal.fire({
                                title: "Error!",
                                text: "Something went wrong. Please try again.",
                                icon: "error"
                            });
                        }
                    });
                }
            });
        });
        $(document).on('click', '.recordDelete_act', function() {
            var deleteBtn = $(this);
            var id = deleteBtn.data('id');
            var rowId = deleteBtn.data('row'); // Use the correct reference
            // alert(id); // For debugging if needed

            Swal.fire({
                title: "Are you sure?",
                text: "You want to delete this entry?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes, delete it!",
                cancelButtonText: "No, cancel!",
                confirmButtonColor: "#28a745",
                cancelButtonColor: "#dc3545"
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "<?php echo e(admin_url('incident/investigation/act_deleteone')); ?>", // adjust route as needed
                        method: "POST",
                        headers: {
                            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content")
                        },
                        data: {
                            id: id
                        },
                        success: function(response) {
                            Swal.fire({
                                title: "Deleted!",
                                text: "Record has been deleted successfully.",
                                icon: "success",
                                confirmButtonColor: "#007bff"
                            }).then(() => {
                                $('#RowActionPlan' + rowId).remove();
                            });
                        },
                        error: function(xhr) {
                            Swal.fire({
                                title: "Error!",
                                text: "Something went wrong. Please try again.",
                                icon: "error"
                            });
                        }
                    });
                }
            });
        });
        $(document).on('click', '.recordDelete_attach', function() {
            var deleteBtn = $(this);
            var id = deleteBtn.data('id');
            var rowId = deleteBtn.data('row'); // Use the correct reference
            // alert(id); // For debugging if needed

            Swal.fire({
                title: "Are you sure?",
                text: "You want to delete this entry?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes, delete it!",
                cancelButtonText: "No, cancel!",
                confirmButtonColor: "#28a745",
                cancelButtonColor: "#dc3545"
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "<?php echo e(admin_url('incident/investigation/attach_deleteone')); ?>", // adjust route as needed
                        method: "POST",
                        headers: {
                            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content")
                        },
                        data: {
                            id: id
                        },
                        success: function(response) {
                            Swal.fire({
                                title: "Deleted!",
                                text: "Record has been deleted successfully.",
                                icon: "success",
                                confirmButtonColor: "#007bff"
                            }).then(() => {
                                $('#RowAttach' + rowId).remove();
                            });
                        },
                        error: function(xhr) {
                            Swal.fire({
                                title: "Error!",
                                text: "Something went wrong. Please try again.",
                                icon: "error"
                            });
                        }
                    });
                }
            });
        });



        $(document).ready(function() {
            $.validator.addMethod("noLeadingSpaces", function(value, element) {
                return this.optional(element) || !/^\s{1,3}/.test(value);
            }, "");

            $("#atarview").validate({
                ignore: [],
                rules: {
                    reviewdBy: {
                        required: function() {
                            return $(".reviewed").is(":visible");
                        },
                        noLeadingSpaces: true
                    },
                    ReviewAcpRej: {
                        required: function() {
                            return $(".reviewed").is(":visible");
                        }
                    },
                    verifiedBy: {
                        required: function() {
                            return $(".verified").is(":visible");
                        },
                        noLeadingSpaces: true
                    },
                    VerifiedAcpRej: {
                        required: function() {
                            return $(".verified").is(":visible");
                        }
                    },
                    approvedBy: {
                        required: function() {
                            return $(".approved").is(":visible");
                        },
                        noLeadingSpaces: true
                    },
                    ApprovedAcpRej: {
                        required: function() {
                            return $(".approved").is(":visible");
                        }
                    }
                },
                messages: {
                    reviewdBy: {
                        required: "Review remark is required",
                        noLeadingSpaces: "Review remark cannot start with spaces"
                    },
                    ReviewAcpRej: "Please select Accept or Reject",
                    verifiedBy: {
                        required: "Verification remark is required",
                        noLeadingSpaces: "Verification remark cannot start with spaces"
                    },
                    VerifiedAcpRej: "Please select Verify or Revert",
                    approvedBy: {
                        required: "Approval remark is required",
                        noLeadingSpaces: "Approval remark cannot start with spaces"
                    },
                    ApprovedAcpRej: "Please select Approve or Revert"
                },
                errorPlacement: function(error, element) {
                    if (element.attr("name") == "ReviewAcpRej") {
                        $(".eventReviewAcceptError").html("");
                        error.appendTo(".eventReviewAcceptError");
                    } else if (element.attr("name") == "VerifiedAcpRej") {
                        $(".eventVerifiedAcceptError").html("");
                        error.appendTo(".eventVerifiedAcceptError");
                    } else if (element.attr("name") == "ApprovedAcpRej") {
                        $(".evenApprovedAcceptError").html("");
                        error.appendTo(".evenApprovedAcceptError");
                    } else {
                        error.insertAfter(element);
                    }
                },
                errorClass: "text-danger",
                highlight: function(element) {
                    if ($(element).attr("type") !== "radio") {
                        $(element).addClass("is-invalid");
                    }
                },
                unhighlight: function(element) {
                    if ($(element).attr("type") !== "radio") {
                        $(element).removeClass("is-invalid");
                    }
                }
            });

            $("#review_save").on("click", function(e) {
                if (!$("#atarview").valid()) {
                    e.preventDefault();
                }
            });
        });

        $("#drafted").on("click", function(e) {
            e.preventDefault();
            $("#SUMBIT_PROCESS").val(0);
            $('#STATUS_PROCESS').val('5');
            var validator = $("#incident_report_edit").validate();
            validator.destroy();
            $("#incident_report_edit").submit();
        });

        $(".submit-buttons").on("click", function(e) {
            e.preventDefault();
            $("#SUMBIT_PROCESS").val(1);
            $('#STATUS_PROCESS').val('13');
            var form = $("#incident_report_edit");
            if (form.valid()) {
                form.submit();
            }
        });
        $(function() {
            $('#incident_report_edit').validate({
                rules: {
                    activity: {
                        required: true
                    },
                    'superiorDatas[0][supEmployeeName]': {
                        required: true
                    },
                    'invesEmployeeInform[0][employeeInvesName]': {
                        required: true
                    },
                    'superiorDatas[0][present]': {
                        required: true
                    },
                    'personDatas[0][perEmployeeName]': {
                        required: true
                    },
                    immuediateCause: {
                        required: function() {
                            return validateCKEditor('immuediateCause');
                        }
                    },
                    possibleCause: {
                        required: function() {
                            return validateCKEditor('possibleCause');
                        }
                    },
                    contributingCause: {
                        required: function() {
                            return validateCKEditor('contributingCause');
                        }
                    },
                    userfile: {
                        required: function() {
                            return validateCKEditor('userfile');
                        }
                    },
                    recommendation: {
                        required: function() {
                            return validateCKEditor('recommendation');
                        }
                    },
                    'activePlanDatas[0][activePreventive]': {
                        required: true
                    },
                    'activePlanDatas[0][activeResponName]': {
                        required: true
                    },
                    'activePlanDatas[0][activeDate]': {
                        required: true
                    },
                    'attachments[0][description]': {
                        required: true
                    },
                    assetDetails: {
                        required: true
                    },
                    "assetDatas[0][assetEstimate]": {
                        required: function() {
                            return $("#idassetDetailsY").is(":checked");
                        }
                    },
                    "assetDatas[0][assetNameOfOperator]": {
                        required: function() {
                            return $("#idassetDetailsY").is(":checked");
                        }
                    },
                    "assetDatas[0][assetPhone]": {
                        required: function() {
                            return $("#idassetDetailsY").is(":checked");
                        },
                        minlength: 10,
                        maxlength: 16
                    },
                    "assetDatas[0][assetOwner]": {
                        required: function() {
                            return $("#idassetDetailsY").is(":checked");
                        }
                    },
                    "assetDatas[0][assetPlate]": {
                        required: function() {
                            return $("#idassetDetailsY").is(":checked");
                        }
                    },
                    "assetDatas[0][assetDescription]": {
                        required: function() {
                            return $("#idassetDetailsY").is(":checked");
                        }
                    }
                },
                messages: {
                    activity: {
                        required: "Activity description is required"
                    },
                    'superiorDatas[0][supEmployeeName]': {
                        required: "Supervisor name is required"
                    },
                    'invesEmployeeInform[0][employeeInvesName]': {
                        required: "Investigation name is required"
                    },
                    'superiorDatas[0][present]': {
                        required: "Please specify if supervisor was present"
                    },
                    'personDatas[0][perEmployeeName]': {
                        required: "Interviewed employee name is required"
                    },
                    immuediateCause: {
                        required: "Immediate causes are required"
                    },
                    possibleCause: {
                        required: "Possible root causes are required"
                    },
                    contributingCause: {
                        required: "Contributing causal factors are required"
                    },
                    userfile: {
                        required: "Root cause analysis is required"
                    },
                    recommendation: {
                        required: "Recommendations are required"
                    },
                    'activePlanDatas[0][activePreventive]': {
                        required: "Corrective/preventive action is required"
                    },
                    'activePlanDatas[0][activeResponName]': {
                        required: "Responsible person is required"
                    },
                    'activePlanDatas[0][activeDate]': {
                        required: "Completion date is required"
                    },
                    'attachments[0][description]': {
                        required: "File description is required"
                    },
                    "assetDatas[0][assetEstimate]": {
                        required: "Estimated cost is required when assets are involved"
                    },
                    "assetDatas[0][assetNameOfOperator]": {
                        required: "Operator name is required when assets are involved"
                    },
                    "assetDatas[0][assetPhone]": {
                        required: "Phone number is required when assets are involved",
                        minlength: "Phone number must be at least 10 characters",
                        maxlength: "Phone number cannot exceed 16 characters"
                    },
                    "assetDatas[0][assetOwner]": {
                        required: "Owner name is required when assets are involved"
                    },
                    "assetDatas[0][assetPlate]": {
                        required: "Plate number is required when assets are involved"
                    },
                    "assetDatas[0][assetDescription]": {
                        required: "Description is required when assets are involved"
                    }
                },
                groups: {
                    supervisorPresent: "superiorDatas[0][present]"
                },
                errorElement: 'span',
                errorPlacement: function(error, element) {
                    error.addClass('invalid-feedback text-danger');

                    if (element.attr('name') === 'superiorDatas[0][present]') {
                        error.insertAfter(element.closest('div'));
                        return;
                    }

                    if (element.attr('name') === 'attachments[0][file]') {
                        error.appendTo(element.closest('.fileinput'));
                        return;
                    }

                    if (element.attr('name') === 'immuediateCause' ||
                        element.attr('name') === 'possibleCause' ||
                        element.attr('name') === 'contributingCause' ||
                        element.attr('name') === 'userfile' ||
                        element.attr('name') === 'recommendation') {
                        error.insertAfter(element.closest('.col-md-12'));
                        return;
                    }

                    if (element.closest('.form-input').length) {
                        element.closest('.form-input').append(error);
                    } else {
                        error.insertAfter(element);
                    }
                },
                highlight: function(element, errorClass, validClass) {
                    $(element).addClass('is-invalid');
                },
                unhighlight: function(element, errorClass, validClass) {
                    $(element).removeClass('is-invalid');
                },
                ignore: [],
                onfocusout: function(element) {
                    if ($(element).hasClass('ckeditor')) {
                        this.element(element);
                    }
                },
                submitHandler: function(form) {
                    let isValid = true;
                    const ckEditorFields = [
                        'immuediateCause', 'possibleCause',
                        'contributingCause', 'userfile', 'recommendation'
                    ];

                    ckEditorFields.forEach(function(field) {
                        if (typeof CKEDITOR !== 'undefined' && CKEDITOR.instances[field]) {
                            const content = CKEDITOR.instances[field].getData().replace(
                                /<[^>]*>/g, '').trim();
                            if (content === '') {
                                $(`#${field}`).after(
                                    `<span class="invalid-feedback text-danger" style="display:block">${$(`#${field}`).attr('data-msg') || 'This field is required'}</span>`
                                );
                                isValid = false;
                            }
                        }
                    });

                    if (isValid) {
                        form.submit();
                    }
                }
            });

            function validateCKEditor(editorId) {
                if (typeof CKEDITOR !== 'undefined' && CKEDITOR.instances[editorId]) {
                    const data = CKEDITOR.instances[editorId].getData();
                    const plainText = data.replace(/<[^>]*>/g, '').trim();
                    return plainText.length === 0;
                }
                return true;
            }

            const ckEditorFields = ['immuediateCause', 'possibleCause', 'contributingCause', 'userfile',
                'recommendation'
            ];
            ckEditorFields.forEach(function(field) {
                if (typeof CKEDITOR !== 'undefined' && CKEDITOR.instances[field]) {
                    CKEDITOR.instances[field].on('change', function() {
                        $('#' + field).val(this.getData());
                        $('#incident_report_edit').validate().element('#' + field);
                    });
                }
            });

            $("input[name='assetDetails']").change(function() {
                if ($("#idassetDetailsY").is(":checked")) {
                    $(".AssetDetailsHide").removeClass("d-none");
                    $('#incident_report_edit').validate().form();
                } else {
                    $(".AssetDetailsHide").addClass("d-none");
                    $(".assetEstimate, .assetNameOfOperator, .assetPhone, .assetOwner, .assetPlate, .assetDescription")
                        .val("")
                        .removeClass("is-invalid");
                    $(".error").text("");
                }
            });

            $(".assetEstimate, .assetNameOfOperator, .assetPhone, .assetOwner, .assetPlate, .assetDescription").on(
                "input change",
                function() {
                    if ($("#idassetDetailsY").is(":checked")) {
                        $(this).valid();
                    }
                });

            $.validator.addMethod('filesize', function(value, element, param) {
                if (element.files && element.files[0]) {
                    return element.files[0].size <= param;
                }
                return true;
            }, 'File size must be less than {0} bytes');

            $.validator.addMethod('extension', function(value, element, param) {
                param = typeof param === 'string' ? param.replace(/,/g, '|') : 'png|jpe?g|pdf';
                if (element.files && element.files[0]) {
                    return this.optional(element) || value.match(new RegExp('\\.(' + param + ')$', 'i'));
                }
                return true;
            });

            $('input, select, textarea').on('change blur', function() {
                $('#incident_report_edit').validate().element(this);
            });

            $('[name="attachments[0][file]"]').on('change', function() {
                $('#incident_report_edit').validate().element(this);
            });

            $('[name="superiorDatas[0][present]"]').on('change', function() {
                $('#incident_report_edit').validate().element('[name="superiorDatas[0][present]"]');
            });

            $("#drafted").on("click", function(e) {
                e.preventDefault();
                $("#SUMBIT_PROCESS").val(0);
                $('#STATUS_PROCESS').val('5');
                $("#incident_report_edit").validate().cancelSubmit = true;
                $("#incident_report_edit").submit();
            });
        });

        $(document).ready(function() {
            <?php if($inc_nodif_data->ins_app_status != 7 && $inc_nodif_data->ins_app_status != 5): ?>
                $('#incident_report_edit :input:not([type=hidden])').each(function() {
                    $(this).prop('disabled', true);

                    if ($(this).is('input[type="text"], textarea')) {
                        $(this).prop('readonly', true);
                    }

                    if ($(this).hasClass('ckeditor')) {
                        var editorId = $(this).attr('id');
                        if (typeof CKEDITOR !== 'undefined' && CKEDITOR.instances[editorId]) {
                            CKEDITOR.instances[editorId].setReadOnly(true);
                        }
                    }
                });

                $('.btn-file, .recordDelete_attach').hide();
                $('textarea[name^="attachments"]').prop('readonly', true).prop('disabled', true);

                // $('.btn-warning, .btn-primary, .btn-info').prop('disabled', true);

                $('.addPersonInjured, .addInvPer, .addPersonInterview, .addPersonconInter, .addCircumstance, .addActionPlanDet, .addAttachDetails')
                    .hide();

                $('input[type="file"]').prop('disabled', true);


                // EMPLOYEE toe (span)
                $('.injury-btn').addClass('readonly-action');

                // CONTRACTOR toe + remove buttons
                $('.contractor-injury-btn, .removeContractorInter, .removePersonInter')
                    .prop('disabled', true)
                    .addClass('readonly-action');

                /* ===============================
                HARD BLOCK (even if JS bound elsewhere)
                =============================== */
                $(document).on(
                    'click',
                    '.injury-btn, .contractor-injury-btn, .removeContractorInter, .removePersonInter, .recordDelete, .recordDelete_inv, .recordDelete_act',
                    function (e) {
                        e.preventDefault();
                        e.stopImmediatePropagation();
                        return false;
                    }
                );

                /* ===============================
                HANDLE DYNAMICALLY ADDED ROWS
                =============================== */
                const observer = new MutationObserver(function () {
                    $('.injury-btn').addClass('readonly-action');
                    $('.contractor-injury-btn, .removeContractorInter, .removePersonInter, .recordDelete, .recordDelete_inv, .recordDelete_act')
                        .prop('disabled', true)
                        .addClass('readonly-action');
                });

                observer.observe(document.body, { childList: true, subtree: true });

            <?php endif; ?>
        });


        $(document).ready(function() {
            var EmpDeptHeads = <?php echo json_encode($Empdepthead, 15, 512) ?>;
            let selectedEmployees = [];
            let nextAvailableIndex = 1;

            $('.injuredPersonRadio').change(function() {
                if ($(this).val() === 'Y' && $(this).is(':checked')) {
                    $('.InjuredpersonContainer').show();
                } else {
                    $('.InjuredpersonContainer').hide();
                }
            });

            if ($('#injuredYes').is(':checked')) {
                $('.InjuredpersonContainer').show();
            }

            $('.addPersonInjured').click(function() {
                addPersonRow();
            });

            function addPersonRow(index = null) {
                const i = index !== null ? index : nextAvailableIndex++;
                const isStaticRow = i === 0;
                if (!isStaticRow) {
                    const newRow = `
        <div class="person-entry mt-2" data-index="${i}">
            <table class="table table-bordered border">
                <tbody>
                    <tr>
                        <td colspan="4">
                            <div class="row personInterRow" data-index="${i}">
                                <div class="col-md-3">
                                    <label>Employee Name</label>
                                    <select class="form-control select2 injPersonName" alt="${i}"
                                        name="injDatas[${i}][perEmployeeName]" id="perEmployeeName${i}">
                                        <option value="">Select - Employee</option>
                                        <?php $__currentLoopData = $Empdetailswithdept; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $em): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($em->user_id); ?>" data-emp_id="<?php echo e($em->emp_id); ?>"
                                            data-dept_id="<?php echo e($em->department_id); ?>" data-dept_name="<?php echo e($em->department_name); ?>"
                                            data-desig_id="<?php echo e($em->designation_id); ?>"
                                            data-desig_name="<?php echo e($em->designation_name); ?>">
                                            <?php echo e($em->emp_name); ?>

                                        </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                    <input type="hidden" name="injDatas[${i}][id]" id="injPersonId${i}" value="">
                                    <input type="hidden" name="injDatas[${i}][inc_id]" id="injPersonIncId${i}" value="">
                                    <input type="hidden" name="injDatas[${i}][inc_inv_id]" id="injPersonIncInvId${i}" value="">
                                </div>
                                <div class="col-md-3">
                                    <label>Employee ID</label>
                                    <input type="text" name="injDatas[${i}][perEmployeeId]" class="form-control injEmpIds"
                                        id="injEmpIds${i}" value="" readonly>
                                </div>
                                <div class="col-md-3">
                                    <label>Designation</label>
                                    <input type="text" name="injDatas[${i}][personJobTitle]" class="form-control injJobTitle"
                                        id="injJobTitle${i}" value="" readonly>
                                    <input type="hidden" name="injDatas[${i}][perEmployeedesigid]" id="injdesid${i}" value="">
                                    <input type="hidden" alt="${i}" name="injDatas[${i}][personJobTitleId]" class="form-control"
                                        id="injJobTitleId${i}" value="0" readonly>
                                </div>
                                <div class="col-md-3 d-flex align-items-end">
                                    <span class="input-group-addon injury-btn btn btn-info mr-2" data-id="${i}" data-injid=""
                                        data-injuryid="0" attr_emp="" alt="${i}"><i class="fa fa-male"
                                            aria-hidden="true"></i></span>
                                    <button type="button" class="btn btn-danger btn-sm removePersonInter mx-2"
                                        data-index="${i}">
                                        <i class="fa fa-trash" aria-hidden="true"></i>
                                    </button>
                                </div>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="4">
                            <div class="row">
                                <div class="col-md-3 mt-2">
                                    <label>Department</label>
                                    <input type="hidden" name="injDatas[${i}][perEmployeeDeptid]" id="injdeptid${i}" value="">
                                    <input type="text" readonly name="injDatas[${i}][perEmployeeDeptname]" id="injdeptname${i}"
                                        value="" class="form-control">
                                </div>
                                <div class="col-md-3 mt-2">
                                    <label>Department Head</label>
                                    <input type="hidden" name="injDatas[${i}][perEmployeeDepthodid]" id="injhodid${i}" value="">
                                    <input type="text" readonly name="injDatas[${i}][perEmployeeDepthodname]"
                                        id="injhodname${i}" value="" class="form-control">
                                </div>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>`;

                    $('.InjuredpersonContainer').append(newRow);
                    $('#perEmployeeName' + i).select2();
                }
            }

            $(document).on('click', '.removePersonInter', function(e) {
                e.stopPropagation();
                const index = $(this).data('index');
                if (index === 0) return;

                const selectElement = $(`#perEmployeeName${index}`);
                const selectedValue = selectElement.val();
                selectedEmployees = selectedEmployees.filter(id => id != selectedValue);
                $(`.person-entry[data-index="${index}"]`).remove();
            });

            $(document).on('change', '.injPersonName', function() {
                var selected = $(this).find(':selected');
                var index = $(this).attr('alt');
                var empId = selected.val();

                // Check if employee is already selected
                if (empId && selectedEmployees.includes(empId)) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Employee Already Selected',
                        text: 'This employee has already been selected. Please choose another one.',
                    });
                    $(this).val('').trigger('change');
                    return;
                }

                if (empId) {
                    const previousValue = $(this).data('prev-value');
                    if (previousValue) {
                        selectedEmployees = selectedEmployees.filter(id => id != previousValue);
                    }

                    selectedEmployees.push(empId);
                    $(this).data('prev-value', empId);
                }

                var empIdNum = selected.data('emp_id');
                var deptId = selected.data('dept_id');
                var deptName = selected.data('dept_name');
                var desigId = selected.data('desig_id');
                var desigName = selected.data('desig_name');

                $('#injEmpIds' + index).val(empIdNum);
                $('#injdeptid' + index).val(deptId);
                $('#injdeptname' + index).val(deptName);
                $('#injdesid' + index).val(desigId);
                $('#injJobTitleId' + index).val(desigId);
                $('#injJobTitle' + index).val(desigName);

                var deptHead = EmpDeptHeads.find(d => d.department_id == deptId);
                if (deptHead) {
                    $('#injhodid' + index).val(deptHead.id);
                    $('#injhodname' + index).val(deptHead.emp_name);
                } else {
                    $('#injhodid' + index).val('');
                    $('#injhodname' + index).val('');
                }
            });

            // Initialize existing injured persons data for edit
            <?php if(isset($details['injempDetails']) && count($details['injempDetails']) > 0): ?>
                <?php
                    $firstInjured = $details['injempDetails'][0];
                    $empId = $firstInjured->emp_name;
                    $empDetails = $Empdetailswithdept->where('id', $empId)->first();
                ?>
                $('#perEmployeeName0').val('<?php echo e($empId); ?>').trigger('change');
                $('#injEmpIds0').val('<?php echo e($firstInjured->emp_id); ?>');
                $('#injdeptid0').val('<?php echo e($firstInjured->department); ?>');
                $('#injdeptname0').val('<?php echo e(optional($empDetails)->department_name); ?>');
                $('#injdesid0').val('<?php echo e($firstInjured->designation); ?>');
                $('#injJobTitleId0').val('<?php echo e($firstInjured->designation); ?>');
                $('#injJobTitle0').val('<?php echo e(optional($empDetails)->designation_name); ?>');
                $('#injhodid0').val('<?php echo e($firstInjured->dept_head); ?>');
                $('#injhodname0').val(
                    '<?php echo e(optional($Empdepthead->where('id', $firstInjured->dept_head)->first())->emp_name); ?>');

                $('#injPersonId0').val('<?php echo e($firstInjured->id); ?>');
                $('#injPersonIncId0').val('<?php echo e($firstInjured->inc_id); ?>');
                $('#injPersonIncInvId0').val('<?php echo e($firstInjured->inc_inv_id); ?>');

                selectedEmployees.push('<?php echo e($empId); ?>');

                nextAvailableIndex = <?php echo e(count($details['injempDetails'])); ?>;

                <?php $__currentLoopData = $details['injempDetails']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $loopIndex => $injured): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if($loopIndex > 0): ?>
                        <?php
                            $empId = $injured->emp_name;
                            $empDetails = $Empdetailswithdept->where('id', $empId)->first();
                        ?>

                        addPersonRow(<?php echo e($loopIndex); ?>);
                        let currentIndex_<?php echo e($loopIndex); ?> = <?php echo e($loopIndex); ?>;

                        // Set the values for the newly added row
                        $('#perEmployeeName' + currentIndex_<?php echo e($loopIndex); ?>).val('<?php echo e($empId); ?>')
                            .trigger('change');
                        $('#injEmpIds' + currentIndex_<?php echo e($loopIndex); ?>).val('<?php echo e($injured->emp_id); ?>');
                        $('#injdeptid' + currentIndex_<?php echo e($loopIndex); ?>).val('<?php echo e($injured->department); ?>');
                        $('#injdeptname' + currentIndex_<?php echo e($loopIndex); ?>).val(
                            '<?php echo e(optional($empDetails)->department_name); ?>');
                        $('#injdesid' + currentIndex_<?php echo e($loopIndex); ?>).val('<?php echo e($injured->designation); ?>');
                        $('#injJobTitleId' + currentIndex_<?php echo e($loopIndex); ?>).val(
                            '<?php echo e($injured->designation); ?>');
                        $('#injJobTitle' + currentIndex_<?php echo e($loopIndex); ?>).val(
                            '<?php echo e(optional($empDetails)->designation_name); ?>');
                        $('#injhodid' + currentIndex_<?php echo e($loopIndex); ?>).val('<?php echo e($injured->dept_head); ?>');
                        $('#injhodname' + currentIndex_<?php echo e($loopIndex); ?>).val(
                            '<?php echo e(optional($Empdepthead->where('id', $injured->dept_head)->first())->emp_name); ?>'
                        );
                        $('#injPersonId' + currentIndex_<?php echo e($loopIndex); ?>).val('<?php echo e($injured->id); ?>');
                        $('#injPersonIncId' + currentIndex_<?php echo e($loopIndex); ?>).val('<?php echo e($injured->inc_id); ?>');
                        $('#injPersonIncInvId' + currentIndex_<?php echo e($loopIndex); ?>).val(
                            '<?php echo e($injured->inc_inv_id); ?>');
                        $('.removePersonInter ').remove();

                        selectedEmployees.push('<?php echo e($empId); ?>');
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endif; ?>
        });



        $(document).ready(function() {
            let contractorCounter = 1;
            let selectedContractors = [];
            const contractorContainer = $('.ContractorpersonContainer');

            $('.injuredContractorRadio').change(function() {
                if ($(this).val() === 'Y' && $(this).is(':checked')) {
                    contractorContainer.show();
                } else {
                    contractorContainer.hide();
                }
            });
            if ($('#injuredContractorYes').is(':checked')) {
                contractorContainer.show();
            }
            $('.addContractorInter').click(function() {
                addContractorRow();
            });

            function addContractorRow(index = null) {
                const i = index !== null ? index : contractorCounter++;
                const isStaticRow = i === 0;
                if (!isStaticRow) {
                    const newRow = `
        <div class="contractor-entry mt-2" data-index="${i}">
            <table class="table table-bordered border mb-0">
                <thead>
                    <tr>
                        <th><label>Contractor/Visitor Name</label></th>
                        <th><label>Phone</label></th>
                        <th><label>Designation</label></th>
                        <th class="text-center"><label>Actions</label></th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <input type="text" name="contractorDatas[${i}][contractorName]"
                                class="form-control form-control-sm contractorName" id="contractorName${i}">
                            <!-- Hidden fields for dynamic rows -->
                            <input type="hidden" name="contractorDatas[${i}][id]" id="contractorId${i}" value="">
                            <input type="hidden" name="contractorDatas[${i}][inc_id]" id="contractorIncId${i}" value="">
                            <input type="hidden" name="contractorDatas[${i}][inc_inv_id]" id="contractorIncInvId${i}" value="">
                        </td>
                        <td>
                            <input type="text" name="contractorDatas[${i}][contractorPhone]"
                                class="form-control form-control-sm contractorPhone" id="contractorPhone${i}">
                        </td>
                        <td>
                            <input type="text" name="contractorDatas[${i}][contractorDesignation]"
                                class="form-control form-control-sm contractorDesignation" id="contractorDesignation${i}">
                        </td>
                        <td class="text-center">
                            <div class="btn-group btn-group-sm">
                                <button type="button" class="btn btn-info contractor-injury-btn" data-id="${i}" data-injid=""
                                    data-injuryid="0" attr_emp="" alt="${i}" title="Toe Image">
                                    <i class="fa fa-male"></i>
                                </button>
                                <button type="button" class="btn btn-danger removeContractorInter mx-2" data-index="${i}"
                                    title="Remove">
                                    <i class="fa fa-trash"></i>
                                </button>

                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="4" class="p-2">
                            <div class="form-group mb-0 text-left">
                                <label class="mb-1">Remarks</label>
                                <input type="text" name="contractorDatas[${i}][contractorRemark]"
                                    class="form-control form-control-sm contractorRemark" id="contractorRemark${i}">
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>`;

                    contractorContainer.append(newRow);
                }
            }
            $(document).on('click', '.removeContractorInter', function(e) {
                e.stopPropagation();
                const index = $(this).data('index');
                if (index === 0) return;

                const nameInput = $(`#contractorName${index}`);
                const contractorName = nameInput.val();
                selectedContractors = selectedContractors.filter(name => name !== contractorName);
                $(`.contractor-entry[data-index="${index}"]`).remove();
            });

            // Contractor name change handler
            $(document).on('blur', '.contractorName', function() {
                const input = $(this);
                const contractorName = input.val().trim();
                const index = input.attr('id').replace('contractorName', '');

                if (!contractorName) return;

                if (selectedContractors.includes(contractorName)) {
                    Swal.fire({
                        title: 'Contractor Already Selected',
                        text: 'This contractor has already been selected. Please choose another one.',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });

                    // Clear the input
                    input.val('');
                    const previousName = input.data('prev-name');
                    if (previousName) {
                        selectedContractors = selectedContractors.filter(name => name !== previousName);
                        input.removeData('prev-name');
                    }
                } else {
                    const previousName = input.data('prev-name');
                    if (previousName) {
                        selectedContractors = selectedContractors.filter(name => name !== previousName);
                    }
                    selectedContractors.push(contractorName);
                    input.data('prev-name', contractorName);
                }
            });

            // Initialize existing contractor data for edit
            <?php if(isset($details['injcontDetails']) && count($details['injcontDetails']) > 0): ?>
                <?php
                    $firstContractor = $details['injcontDetails'][0];
                ?>
                $('#contractorName0').val('<?php echo e($firstContractor->con_name); ?>');
                $('#contractorPhone0').val('<?php echo e($firstContractor->phone_number); ?>');
                $('#contractorDesignation0').val('<?php echo e($firstContractor->contract_designation); ?>');
                $('#contractorRemark0').val('<?php echo e($firstContractor->remarks); ?>');

                $('#contractorId0').val('<?php echo e($firstContractor->id); ?>');
                $('#contractorIncId0').val('<?php echo e($firstContractor->inc_id); ?>');
                $('#contractorIncInvId0').val('<?php echo e($firstContractor->inc_inv_id); ?>');

                selectedContractors.push('<?php echo e($firstContractor->con_name); ?>');
                contractorCounter = <?php echo e(count($details['injcontDetails'])); ?>;
                <?php $__currentLoopData = $details['injcontDetails']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $loopIndex => $contractor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if($loopIndex > 0): ?>
                        addContractorRow(<?php echo e($loopIndex); ?>);
                        let currentIndex_<?php echo e($loopIndex); ?> = <?php echo e($loopIndex); ?>;
                        $('#contractorName' + currentIndex_<?php echo e($loopIndex); ?>).val(
                            '<?php echo e($contractor->con_name); ?>');
                        $('#contractorPhone' + currentIndex_<?php echo e($loopIndex); ?>).val(
                            '<?php echo e($contractor->phone_number); ?>');
                        $('#contractorDesignation' + currentIndex_<?php echo e($loopIndex); ?>).val(
                            '<?php echo e($contractor->contract_designation); ?>');
                        $('#contractorRemark' + currentIndex_<?php echo e($loopIndex); ?>).val(
                            '<?php echo e($contractor->remarks); ?>');

                        $('#contractorId' + currentIndex_<?php echo e($loopIndex); ?>).val('<?php echo e($contractor->id); ?>');
                        $('#contractorIncId' + currentIndex_<?php echo e($loopIndex); ?>).val(
                            '<?php echo e($contractor->inc_id); ?>');
                        $('#contractorIncInvId' + currentIndex_<?php echo e($loopIndex); ?>).val(
                            '<?php echo e($contractor->inc_inv_id); ?>');

                        selectedContractors.push('<?php echo e($contractor->con_name); ?>');
                        $('.removeContractorInter').remove();
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endif; ?>


            // Injury button click handler for contractors
            $(document).on('click', '.contractor-injury-btn', function() {
                const index = $(this).data('id');
                const contractorName = $('#contractorName' + index).val().trim();

                if (!contractorName) {
                    Swal.fire('Error', 'Please enter Contractor Name first', 'error');
                    return false;
                }

                if (selectedContractors.filter(name => name === contractorName).length > 1) {
                    $(`#duplicateError${index}`).show();
                    $(`#contractorName${index}`).addClass('is-invalid');
                    Swal.fire('Error', 'This contractor is already added', 'error');
                    return false;
                }

                // Proceed with toe image functionality
                $('#injuredPerson').val(contractorName);
                $('#injuryform').data('is-contractor', true);

                if ($('#contractorEmptypeField').length === 0) {
                    $('#injuryform').append(
                        '<input type="hidden" name="emptype" value="1" id="contractorEmptypeField">'
                    );
                }

                // Get employee details for contractor
                var acc_prim_id = $('#acc_prim_id').val();
                var acc_prim_add = $('#acc_prim_add').val();
                var emp_details = get_emp_details_by_id(contractorName, acc_prim_id,
                    acc_prim_add, true);

                $("#injury_model [name='injperson']").val(contractorName);
                $("#injury_model").modal("show");
            });
        });

        //injury script

        $("#injury_model").on("shown.bs.modal", function() {
            $('.injury-box').removeClass('hide');
        });
        $(document).on('click', '.injury-btn', function() {
            var getid = $(this).data('id');
            var injuredPerson_emp = $('#perEmployeeName' + getid).val();

            var errorcount = '0';
            var injuredPerson = '0';
            if (injuredPerson_emp == '') {
                Swal.fire('Error', 'Please Select Victim Name', 'error');
                errorcount = '1';
            } else {
                errorcount = '0';
                if (injuredPerson_emp != '') {
                    injuredPerson = injuredPerson_emp;
                }
            }
            if (errorcount == '1') {

                return false;
            } else {

                $('#injuredPerson').val(injuredPerson);
                var acc_prim_id = $('#acc_prim_id').val();
                var acc_prim_add = $('#acc_prim_add').val();
                var emp_details = get_emp_details_by_id(injuredPerson, acc_prim_id, acc_prim_add, );
                $("#injury_model [name='injperson']").val(injuredPerson);
                $("#injury_model").modal("show");
            }

        });

        function get_emp_details_by_id(injuredPerson, acc_prim_id, acc_prim_add, isContractor = false) {
            var url = "<?php echo e(admin_url('incident/investigation/getEmpdetails')); ?>";
            var data = {
                partyname: injuredPerson,
                acc_prim_id: acc_prim_id,
                acc_prim_add: acc_prim_add,
                is_contractor: isContractor ? 1 : 0 // Add flag to identify contractor
            };

            var csrf_token = $('meta[name="csrf-token"]').attr('content');
            $.ajax({
                type: 'POST',
                url: url,
                data: data,
                headers: {
                    'X-CSRF-TOKEN': csrf_token
                },
                success: function(data) {
                    if (data['empdata'] && data['empdata'].length > 0) {
                        $.each(data['empdata'], function(i, emp) {
                            $("#imgMapdata1").val(emp['imgMapdata']);
                            $("#body_prim_id").val(emp['inc_id']);
                        });
                    } else {
                        $("#body_prim_id").val(0);
                    }
                },
                error: function(xhr, status, error) {
                    console.error("Error:", error);
                }
            });
        }

        function clearInjuryBasicDetails() {
            var modalsrc = $("#injury_model");
            $(modalsrc).find("[name='imgMapdata1']").val('');
            $(modalsrc).find(':input[name="save_inj"]').prop('disabled', false);
            $('.others').addClass('hide');
        }
        $("#injury_model").on("shown.bs.modal", function() {
            $(window).resize();
        });
        $("document").ready(function(e) {
            $(document).on('click', '.addbodyparts', function() {
                var allFilled = true;
                $(".img-desc .des_injury1_img").each(function(i, ele) {
                    if ($(ele).val() == '') {
                        allFilled = false;
                        return false;
                    }
                });
                if (!allFilled) {
                    Swal.fire('Alert', 'Please Enter The Body Parts Descriptions', 'Alert');
                } else {
                    Swal.fire('Alert', 'Please Select Body Parts', 'Alert');
                }

            });
            $('img[usemap]').rwdImageMaps();
            window.mapEdit = false;
            window.canvas_obj = {};
            $("#injury_model").on("shown.bs.modal", function() {
                setTimeout(function() {
                    $(".img-map").css("opacity", "0");
                    $(".img-map").html($("#tmp-male").html())
                    editInjuryDetails();
                    setTimeout(function() {
                        $('div.img-content div.img-map img[usemap]')
                            .rwdImageMaps();
                        myInit1($("div.img-content div.img-map img"), 1);

                        triggerMapClick1();
                    }, 200);
                    setTimeout(function() {
                        $(".img-map").css("opacity", "1");
                    }, 290);
                }, 300);
                $.each(window.canvas_obj, function(canvas, canvasObj) {
                    canvasClear($("#" + canvas)[0]);
                });
                $("div.image-container .parts").hide();
            }).on("hidden.bs.modal", function() {
                $("area[desc]").each(function(i, ele) {
                    $(ele).removeAttr("desc");
                });
                $(".img-desc").html('');
                $("div.image-container .parts").hide();
                for (i = 0; i <
                    10; i++) {
                    window.clearTimeout(i);
                }
                $('#imgMapdata1').val('');
                $(".img-map").css("opacity", "0");
            });
            $('.gender').change(function() {});

            function editInjuryDetails() {
                var json = $('#imgMapdata1').val();
                if (json !=
                    undefined && json != '') {
                    json = JSON.parse(json);
                    $.each(json, function(name, value) {
                        switch (name) {
                            case 'map':
                                mapTrigger(value);
                                break;
                            default:
                                break;
                        }
                    });
                }
            }
            $("div.image-container .parts").hide();
        }); //assign iage map

        $('#injuryform').submit(function(e) {
            var data = getAllValues(); // fetch form data
            data['map'] = getMapValues(); // add map data
            var data1 = JSON.stringify(data);
            $('#imgMapdata1').val(data1); // assign to hidden input
        });

        function getAllValues() {
            var data = {};
            return data;
        }


        function getMapValues() {
            var data1 = {},
                cmap, pmap;
            $('body .des_injury1_img').each(function(i, ele) {
                pmap = $(ele).attr('data-point1');
                cmap = $(ele).attr('data-point2');
                if (!(pmap in data1)) {
                    data1[pmap] = {};
                }
                if (!(cmap in data1[pmap])) {
                    data1[pmap][cmap] = {};
                }
                data1[pmap][cmap] = $(ele).val();
            });
            return data1;
        }

        function triggerMapClick1() {
            $("div.image-container .img-map-parts map area, div.img-content div.img-map map area").off('click').on('click',
                function() {
                    // Get the correct canvas based on area type
                    var canvas;
                    if ($(this).parent().attr("data-type") === 'total') {
                        canvas = document.getElementById('image1_canvas');
                    } else {
                        canvas = document.getElementById('image2_canvas');
                    }

                    if (!canvas) {
                        console.error("Canvas element not found");
                        return;
                    }

                    // Get coordinates and draw
                    var coordStr = $(this).attr('coords');
                    var areaType = $(this).attr('shape');

                    // Clear previous drawings
                    var ctx = window.canvas_obj?.[canvas.id];
                    if (ctx) {
                        ctx.clearRect(0, 0, canvas.width, canvas.height);
                    }

                    // Draw based on shape type
                    switch (areaType) {
                        case 'polygon':
                        case 'poly':
                            drawPoly1(coordStr, canvas);
                            break;
                        case 'rect':
                            drawRect1(coordStr, canvas);
                            break;
                    }

                    // Handle description box
                    descBox(this, 1);
                    initDescriptionJs();
                });
        }

        function descBox1(point1, point2, desc) {
            var is_ready_only = '<?php echo e($is_ready_only); ?>';
            var div, label, point1, point2;
            var j = 0;
            div = $("<div/>");
            label = $("<label/>").text("" + $('[data-map~="' + point1 + '"] [data-map~="' + point2 + '"]').attr(
                    "title"))
                .addClass("desc-label").attr('id', "desc-label" + j);
            var tit = $(label).text();

            if (is_ready_only != 1) {
                txtarea = $("<textarea/>", {
                    'data-point1': point1,
                    'data-point2': point2,
                    "class": 'form-control des_injury1_img',
                    "id": 'des_img' + j,
                    "alt": j,

                });
            } else {
                txtarea = $("<textarea/>", {
                    'data-point1': point1,
                    'data-point2': point2,
                    "class": 'form-control des_injury1_img',
                    "id": 'des_img' + j,
                    "alt": j,
                    "style": 'pointer-events: none;',
                });
            }

            if (is_ready_only != 1) {
                buttons = $(
                    '<div><button type="button" class="fa fa-trash-o deletes" style="color:red;" alt="' +
                    j +
                    '" id="deletes' + j + '" title="' + tit + '"></button></div>');
            } else {
                buttons = '';
            }

            addtxt = true;
            if (j == 0) {
                j = 1;
            }
            $(".img-desc .des_injury1_img").each(function(i, ele) {
                if ($(ele).val() == '') {
                    addtxt = false;
                    $(ele).attr("data-point1", point1).attr("data-point2", point2);
                }

                label = $("<label/>").text("" + $('[data-map~="' + point1 + '"] [data-map~="' + point2 +
                        '"]').attr(
                        "title"))
                    .addClass("desc-label" + j).attr('id', "desc-label" + j);

                if (is_ready_only != 1) {
                    txtarea = $("<textarea/>", {
                        'data-point1': point1,
                        'data-point2': point2,
                        "class": 'form-control des_injury1_img',
                        "id": 'des_img' + j,
                        "alt": j,

                    });
                } else {
                    txtarea = $("<textarea/>", {
                        'data-point1': point1,
                        'data-point2': point2,
                        "class": 'form-control des_injury1_img',
                        "id": 'des_img' + j,
                        "alt": j,
                        "style": 'pointer-events: none;',
                    });
                }


                if (is_ready_only != 1) {
                    buttons = $(
                        '<div><button type="button" class="fa fa-trash-o deletes" style="color:red;" alt="' +
                        j + '" id="deletes' + j + '" title="' + tit + '"></button></div>');
                    j++;
                } else {
                    buttons = '';
                }

            });

            if (addtxt) {
                $(div).append(label).append(buttons)
                $(div).append(label).append(txtarea)
                $(".img-desc").append(div);
            } else {
                $(".img-desc div:last-child .desc-label")
                    .text("" + $(area).attr("title"));
            }
            if (desc != undefined) {
                $(txtarea).text(desc).val(desc);
            }

        }

        function descBox(area, k, desc) {
            var div, label, point1, point2, buttons, txtarea;
            var j = 0;
            var tit = $(area).attr("title");
            div = $("<div/>");
            label = $("<label />").text("" + $(area).attr("title"))
                .addClass("desc-label").attr('id', "desc-label" + j);

            point2 = $(area).attr("data-map");
            point1 = $(area).parent().attr("data-map");
            txtarea = $(
                "<textarea />", {
                    'data-point1': point1,
                    'data-point2': point2,
                    "class": 'form-control des_injury1_img',
                    "id": 'des_img' + j,
                    "alt": j,

                });
            buttons = $('<div><button type="button" class="fa fa-trash-o deletes" style="color:red;" alt="' +
                j +
                '" id="deletes' + j + '" title="' + tit + '"></button></div>');
            addtxt = true;
            if (j == 0) {
                j = 1;
            }
            $(".img-desc .des_injury1_img").each(function(i, ele) {
                if ($(ele).val() == '') {
                    addtxt = false;
                    $(ele).attr("data-point1", point1).attr("data-point2", point2);

                }

                label = $("<label />").text("" + $(area).attr("title"))
                    .addClass("desc-label").attr('id', "desc-label" + j);
                txtarea = $("<textarea />", {
                    'data-point1': point1,
                    'data-point2': point2,
                    "class": 'form-control des_injury1_img',
                    "id": 'des_img' + j,
                    "alt": j,

                });
                buttons = $(
                    '<div><button type="button" class="fa fa-trash-o deletes" style="color:red;" alt="' +
                    j + '" id="deletes' + j + '" title="' + tit + '"></button></div>');
                j++;
            });
            if ($(area).attr("ref") == undefined) {
                if (addtxt) {

                    $(div).append(label).append(txtarea)
                    $(".img-desc").append(div);
                    $(div).append(txtarea).append(buttons)

                } else {
                    $(".img-desc div:last-child .desc-label").text("" + $(area).attr("title"));
                }
            }
            if (desc != undefined) {
                $(txtarea).text(desc).val(desc);
            }

            // alert(j);
        }

        $(document).on('click', '.deletes', function() {
            var photoimgDivss = $('.deletes');
            if (photoimgDivss.length > 1) {
                var alt = $(this).attr('alt');
                $('#des_img' + alt).val('');

                if ($('#des_img' + alt).attr("data-point1") != undefined) {
                    //map
                    var point1 = $("[data-map='" + $('#des_img' + alt).attr("data-point1") + "']");
                    if (point1.length == 0) {

                        return;
                    }

                    //area
                    var point2 = $(point1).find("[data-map='" + $('#des_img' + alt).attr(
                        "data-point2") + "']");
                    if (point2.length == 0) {
                        return;
                    }

                    var canvas = $(point2).closest("div").find("canvas")[1];
                    canvas = $("#image2_canvas_marked")[0];
                    if ($(point1).attr("data-map") == "total") {
                        canvas = $("#image1_canvas_marked")[0];
                    }

                    if ($(point1).attr("data-map") == "head") {
                        canvas = $("#image1_canvas_marked")[0];
                        $("[data-map~='total'] [data-map~='one']").attr("desc", "abc");
                        myLeave(canvas);
                        canvasMark($("map[data-map='total']"));
                    } else if ($(point1).attr("data-map") == "hand-right") {
                        canvas = $("#image1_canvas_marked")[0];
                        $("[data-map~='total'] [data-map~='eleven']").attr("desc", "abc");
                        myLeave(canvas);
                        canvasMark($("map[data-map='total']"));
                    } else if ($(point1).attr("data-map") == "hand-left") {
                        canvas = $("#image1_canvas_marked")[0];
                        $("[data-map~='total'] [data-map~='twelve']").attr("desc", "abc");
                        myLeave(canvas);
                        canvasMark($("map[data-map='total']"));
                    } else if ($(point1).attr("data-map") == "foot-left") {
                        canvas = $("#image1_canvas_marked")[0];
                        $("[data-map~='total'] [data-map~='twentyseven']").attr("desc", "abc");
                        myLeave(canvas);
                        canvasMark($("map[data-map='total']"));
                    } else if ($(point1).attr("data-map") == "foot-right") {
                        canvas = $("#image1_canvas_marked")[0];
                        $("[data-map~='total'] [data-map~='twentyeight']").attr("desc", "abc");
                        myLeave(canvas);
                        canvasMark($("map[data-map='total']"));
                    }

                    $(point2).attr("desc", $('#des_img' + alt).val());
                    if ($('#des_img' + alt).val() == '') {
                        $(point2).removeAttr("desc");
                    }

                    var parentClass = $(point2).parent().parent().attr('class').split(' ');
                    //changeImage('.' + parentClass[1]);
                    if (parentClass[0] == 'parts') {
                        $('#des_img' + alt).blur(function() {
                            changeImage('.' + parentClass[1]);
                        });
                    } else {
                        mapRebuilt(canvas, point1);
                    }
                }

                $('#desc-label' + alt).remove();
                $('#desc-label' + alt).hide();

                $('#des_img' + alt).remove();
                $('#des_img' + alt).hide();

                $('#deletes' + alt).remove();
                $('#deletes' + alt).hide();
            } else {
                Swal.fire('Sorry', 'Image cannot be empty', 'warning');
            }
        })

        function initDescriptionJs() {
            $(".des_injury1_img").change(function() {
                if ($(this).attr("data-point1") != undefined) {
                    //map
                    var point1 = $("[data-map='" + $(this).attr("data-point1") + "']");
                    if (point1.length == 0) {
                        return;
                    }
                    //area
                    var point2 = $(point1).find("[data-map='" + $(this).attr("data-point2") + "']");
                    if (point2.length == 0) {
                        return;
                    }
                    var canvas = $(point2).closest("div").find("canvas")[1];
                    // canvas = $("#image2_canvas_marked")[0];
                    if ($(point1).attr("data-map") == "total") {
                        canvas = $("#image1_canvas_marked")[0];
                    }
                    if ($(point1).attr("data-map") == "head") {
                        canvas = $("#image1_canvas_marked")[0];
                        $("[data-map~='total'] [data-map~='one']").attr("desc", "abc");
                        myLeave(canvas);
                        canvasMark($("map[data-map='total']"));
                    } else if ($(point1).attr("data-map") == "hand-right") {
                        canvas = $("#image1_canvas_marked")[0];
                        $("[data-map~='total'] [data-map~='eleven']").attr("desc", "abc");
                        myLeave(canvas);
                        canvasMark($("map[data-map='total']"));
                    } else if ($(point1).attr("data-map") == "hand-left") {
                        canvas = $("#image1_canvas_marked")[0];
                        $("[data-map~='total'] [data-map~='twelve']").attr("desc", "abc");
                        myLeave(canvas);
                        canvasMark($("map[data-map='total']"));
                    } else if ($(point1).attr("data-map") == "foot-left") {
                        canvas = $("#image1_canvas_marked")[0];
                        $("[data-map~='total'] [data-map~='twentyseven']").attr("desc", "abc");
                        myLeave(canvas);
                        canvasMark($("map[data-map='total']"));
                    } else if ($(point1).attr("data-map") == "foot-right") {
                        canvas = $("#image1_canvas_marked")[0];
                        $("[data-map~='total'] [data-map~='twentyeight']").attr("desc", "abc");
                        myLeave(canvas);
                        canvasMark($("map[data-map='total']"));
                    }
                    $(point2).attr("desc", $(this).val());
                    if ($(this).val() == '') {
                        $(point2).removeAttr("desc");
                    }
                    var parentClass = $(point2).parent().parent().attr('class').split(' ');
                    //changeImage('.' + parentClass[1]);
                    if (parentClass[0] == 'parts') {
                        $(this).blur(function() {
                            changeImage('.' + parentClass[1]);
                        });
                    } else {
                        mapRebuilt(canvas, point1);
                    }
                }
            });
        }

        function mapTrigger(json, isString = false) {
            if (isString) {
                json = JSON.parse(json);
            }
            myInit1($("div.img-content div.img-map img"), 1);
            var map, flag = 0;
            $.each(json, function(key, area) {
                map = $('[data-map~=' + key + ']');
                switch (key) {
                    case 'head':
                        $("[data-map~='total'] [data-map~='one']").attr("desc", "abc");
                        break;
                    case 'hand-right':
                        $("[data-map~='total'] [data-map~='eleven']").attr("desc", "abc");
                        break;
                    case 'hand-left':
                        $("[data-map~='total'] [data-map~='twelve']").attr("desc", "abc");
                        break;
                    case 'foot-right':
                        $("[data-map~='total'] [data-map~='twentyeight']").attr("desc", "abc");
                        break;
                    case 'foot-left':
                        $("[data-map~='total'] [data-map~='twentyseven']").attr("desc", "abc");
                        break;
                }
                $.each(area, function(akey, desc) {

                    $(map).find('[data-map~=' + akey + ']').attr("desc", desc);
                    descBox1(key, akey, desc);
                });
                $(map).find('area[desc]').each(function(i, area) {
                    // descBox(area, $(area).attr('desc'));
                });
            });
            setTimeout(function() {
                $(".des_injury1_img").change();
            }, 300);
            initDescriptionJs();

            window.mapEdit = true;
            canvasMark($("map[data-map='total']"));
        }

        function changeImage(part) {
            $("div.image-container .img-map-parts .parts").hide();
            if (part != undefined) {
                $("div.image-container .img-map-parts .parts" + part).show();
                $('div.image-container .img-map-parts').prepend($("div.image-container .img-map-parts .parts" +
                    part));
            }
            var img = $("div.image-container .img-map-parts .parts:visible img");
            $('.image-container .img-map-parts .parts' + part + ':visible img[usemap]').rwdImageMaps();
            if (img.length != 0) {
                myInit1(img);
                setTimeout(function() {
                    triggerMapClick1();
                }, 500);

            }
            if ('image2_canvas' in window.canvas_obj) {
                canvasClear($("#image2_canvas")[0]);
                canvasClear($("#image2_canvas_marked")[0]);
            }
            var map = $(img).closest("div").find("map");
            if (part != '') {
                if ('image2_canvas' in window.canvas_obj) {
                    setTimeout(function() {
                        mapRebuilt($("#image2_canvas")[0], map);
                    }, 1);
                }
                return;
            }

        }

        function myInit1(image, type = 2, callback) {
            var img = $(image)[0];
            var x = img.offsetLeft;
            var y = img.offsetTop;
            var w = img.clientWidth;
            var h = img.clientHeight;

            var color, canvas_name, canvas_count;
            canvas_count = 2;

            for (var i = 0; i < canvas_count; i++) {
                color = 'rgba(255, 165, 0, 0.69)';
                canvas_name = "#image" + type + "_canvas";

                // Uncomment below if you need to use "marked" canvas
                if (i == 1) {
                    color = 'rgba(255, 0, 0, 0.65)';
                    canvas_name = "#image" + type + "_canvas_marked";
                }

                var can = $(canvas_name)[0];
                can.style.zIndex = 1;

                can.style.left = x + 'px';
                can.style.top = y + 'px';
                can.setAttribute('width', w + 'px');
                can.setAttribute('height', h + 'px');
                window.canvas_obj[$(can).attr("id")] = can.getContext('2d');
                window.canvas_obj[$(can).attr("id")].fillStyle = color;
                window.canvas_obj[$(can).attr("id")].strokeStyle = color;
                window.canvas_obj[$(can).attr("id")].lineWidth = 2;

                // Optional callback
                if (callback !== undefined) {
                    eval(callback);
                }
            }
        }


        function canvasClear(canvas) {
            return
            window.canvas_obj[$(canvas).attr("id")].clearRect(0, 0, canvas.width, canvas.height);
        }

        function mapRebuilt(canvas,
            map) {
            window.canvas_obj[$(canvas).attr("id")].clearRect(0, 0, canvas.width, canvas.height);
            canvasMark(map)
        }

        function canvasMark(map) {
            var type = 2;
            if ($(map).attr("data-map") == "total") {
                type = 1;
            }
            $(map).find("area[desc]").each(function(i, area) {
                var coordStr = $(area).attr('coords');
                var canvas = $("#image" + type +
                    "_canvas_marked")[0];
                drawPoly1(coordStr, canvas);
            });
        }


        function myLeave(src, type = 0) {
            var canvas_name = (type == 1) ? "image2_canvas" : "image1_canvas";
            var canvas = document.getElementById(canvas_name);
            if (!canvas) {
                console.error("Canvas element not found:", canvas_name);
                return;
            }
            if (!window.canvas_obj || !window.canvas_obj[canvas_name]) {
                console.error("Canvas context not registered:", canvas_name);
                console.log("Available contexts:", Object.keys(window.canvas_obj || {}));
                return;
            }
            const ctx = window.canvas_obj[canvas_name];
            ctx.clearRect(0, 0, canvas.width, canvas.height);
        }

        function drawPoly1(coOrdStr, canvas) {
            if (typeof coOrdStr !== 'string' || !canvas) {
                console.error('Invalid parameters:', {
                    coOrdStr,
                    canvas
                });
                return false; // Return early
            }
            const $canvas = $(canvas);
            const canvasId = $canvas.attr('id');
            if (!canvasId) {
                console.error('Canvas has no ID:', canvas);
                return false;
            }
            if (!window.canvas_obj?.[canvasId]) {
                console.error('No context found for canvas:', canvasId);
                return false;
            }
            const ctx = window.canvas_obj[canvasId];
            const mCoords = coOrdStr.split(',');
            if (mCoords.length < 6 || mCoords.length % 2 !== 0) {
                console.error('Invalid coordinates:', coOrdStr);
                return false;
            }
            ctx.beginPath();
            ctx.moveTo(mCoords[0], mCoords[1]);
            for (let i = 2; i < mCoords.length; i += 2) {
                ctx.lineTo(mCoords[i], mCoords[i + 1]);
            }
            ctx.closePath();
            ctx.fill();
            return true; // Indicate success
        }

        function drawRect1(coOrdStr, canvas) {
            var mCoords = coOrdStr.split(',');
            var top, left, bot, right;
            left = mCoords[0];
            top = mCoords[1];
            right = mCoords[2];
            bot = mCoords[3];
            window.canvas_obj[$(canvas).attr("id")].strokeRect(left, top,
                right - left, bot - top);
        }

        //store
        $(document).ready(function() {
            // Add custom validation method
            $.validator.addMethod('alpha_dash_space', function(value) {
                return /^[A-Z%()a-z/,.]*$/.test(value);
            }, "Please Enter valid Alphabetic characters with allowed special characters are /,.%()");

            // Initialize form validation
            $("#injuryform").validate({
                submitHandler: function(form) {
                    // Prepare injury data
                    var data = getAllValues();
                    data['map'] = getMapValues();
                    var data1 = JSON.stringify(data);

                    // Store injury data in hidden fields
                    $('#injury_body_parts_' + $('#injurydetails').val()).val(data1);

                    // Collect description labels and values
                    var descLabels = $(".desc-label");
                    var labelTextArray = [];
                    var labelTextArray1 = [];
                    var aler = '';

                    descLabels.each(function() {
                        aler = $(this).parent().find('textarea').val();
                        labelTextArray.push($(this).text() + ': ' + aler);
                        labelTextArray1.push($(this).text());
                    });

                    // Store collected data
                    $('#imgMapdata1').val(data1);
                    $('#humanbodyinjury1').val(labelTextArray.join(","));
                    $('#humanbodyinjurylabel1').val(labelTextArray1.join(","));

                    // Validate body parts selection
                    var imgdata = $('#injuryform').serializeArray();
                    if (imgdata.find(item => item.name === "imgMapdata" && item.value ===
                            '{"map":{}}')) {
                        Swal.fire('Error', 'Please Select Body Parts', 'error');
                        return false;
                    }

                    // Validate descriptions
                    var allFilleddesc = true;
                    $(".img-desc .des_injury1_img").each(function() {
                        if ($(this).val() === '') {
                            allFilleddesc = false;
                            return false; // Exit loop early
                        }
                    });

                    if (!allFilleddesc) {
                        Swal.fire('Error', 'Please Enter The Body Parts Descriptions', 'error');
                        return false;
                    }

                    // Prepare image data
                    const image = document.getElementById('img-imgmap1');
                    const canvas = document.getElementById('image1_canvas_marked');
                    const tempCanvas = document.createElement('canvas');
                    const tempCtx = tempCanvas.getContext('2d');

                    tempCanvas.width = canvas.width;
                    tempCanvas.height = canvas.height;
                    tempCtx.drawImage(image, 0, 0);
                    tempCtx.drawImage(canvas, 0, 0);

                    const combinedImageUrl = tempCanvas.toDataURL('image/png');
                    $("#bodypartimage").val(combinedImageUrl);

                    // Prepare form data
                    var formData = new URLSearchParams($('#injuryform').serialize());
                    var acc_prim_id = $("#acc_prim_id").val();
                    formData.append('acc_prim_id', acc_prim_id);

                    // Determine if this is a contractor injury
                    var isContractor = $('#injuryform').data('is-contractor') || false;

                    // Force emptype=1 for contractors, don't send for employees
                    if (isContractor) {
                        formData.set('emptype', '1'); // Use set() to override any existing value
                    } else {
                        formData.delete('emptype'); // Remove emptype for employees
                    }

                    // Set emptype parameter (1 for contractors, 0 for employees)
                    formData.append('emptype', isContractor ? '1' : '0');

                    var csrf_token = $('meta[name="csrf-token"]').attr('content');

                    // Submit data via AJAX
                    $.ajax({
                        type: 'POST',
                        dataType: 'json',
                        url: "<?php echo e(admin_url('incident/investigation/addInjury')); ?>",
                        data: formData.toString(),
                        headers: {
                            'X-CSRF-TOKEN': csrf_token
                        },
                        success: function(data) {
                            $('.alert-msg').html(
                                '<span style="color:green;">Body Part Saved Successfully!</span>'
                            );
                            $(".alert-msg").show().delay(3000).fadeOut();
                            setTimeout(function() {
                                $("#injury_model").modal('hide');
                                setTimeout(function() {}, 500);
                            }, 1000);

                            var myModal = $('#injury_model').on('shown', function() {
                                clearTimeout(myModal.data('hideInteval'))
                                var id = setTimeout(function() {
                                    myModal.modal('hide');
                                });
                            })
                        },
                        error: function(xhr) {
                            Swal.fire('Error', xhr.responseText || 'Error submitting form',
                                'error');
                        }
                    });


                }
            });

        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\admin\incident\investigation\investigate_approve.blade.php ENDPATH**/ ?>