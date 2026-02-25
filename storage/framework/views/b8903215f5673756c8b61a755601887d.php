<?php $__env->startSection('title', ' Audit Plan Edit'); ?>
<?php $__env->startSection('pageurl', admin_url('audit/audit_plan/list')); ?>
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
    </style>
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
                            <li class="breadcrumb-item" aria-current="page">Audit Management</li>
                            <li class="breadcrumb-item" aria-current="page"><a
                                    href="<?php echo e(admin_url('audit/audit_plan/list')); ?>" class="">Audit Plant</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Audit Plant Edit</li>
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
                                            <h5 class="card-title">Edit Audit Plan</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <?php if (isset($component)) { $__componentOriginalac7f69088198ba705a69e62a8d0c30a0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalac7f69088198ba705a69e62a8d0c30a0 = $attributes; } ?>
<?php $component = App\View\Components\ButtonBack::resolve(['href' => ''.e(admin_url('audit/audit_plan/list')).''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                                            <form method="POST" id="auditadd"
                                                action="<?php echo e(admin_url('audit/edit/submit')); ?>" enctype="multipart/form-data">
                                                <?php echo csrf_field(); ?>
                                                <div class="row">
                                                    <div>
                                                        <div class="row g-3 border rounded m-2 p-2 pb-4">
                                                            <input type="hidden" name="audit_auto_id"
                                                                value="<?php echo e($audit_plan_data->audit_auto_id); ?>">
                                                            <label for="" class="fw-bold p-2 bg-primary"
                                                                style="color:white; font-size:18px;"
                                                                id="card-header-box">Reporter Details</label>
                                                            <div class="col-md-4">
                                                                <div class="form-group form-input">
                                                                    <label class="form-label">Reporter Name</label>
                                                                    <input type="text" readonly name="obs_reporter"
                                                                        id='obs_reporter' class="form-control"
                                                                        value="<?php echo e($username); ?>">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4" style="display:none;">
                                                                <div class="form-group form-input">
                                                                    <label class="form-label">Reporter ID </label>
                                                                    <input type="text" readonly name="obs_reporter_id"
                                                                        id='obs_reporter_id' class="form-control"
                                                                        value="<?php echo e($user_id); ?>">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4" style="display:none;">
                                                                <div class="form-group form-input">
                                                                    <label class="form-label">Role ID </label>
                                                                    <input type="text" readonly
                                                                        name="obs_reporter_role_id" id='obs_reporter_id'
                                                                        class="form-control" value="<?php echo e($user->role); ?>">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group form-input">
                                                                    <label
                                                                        class="form-label"><?php echo e(__('common.des_name')); ?></label>
                                                                    <input type="text" readonly name="DES_NAME"
                                                                        id='DES_NAME' class="form-control"
                                                                        value="<?php echo e($Designation); ?>">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4" style="display:none;">
                                                                <div class="form-group form-input">
                                                                    <label class="form-label">Position ID </label>
                                                                    <input type="text" readonly
                                                                        name="user_desgination_id" id='user_desgination_id'
                                                                        class="form-control"
                                                                        value="<?php echo e($user->designation_id); ?>">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group form-input">
                                                                    <label class="form-label">Reported Date and Time</label>
                                                                    <input type="text" readonly
                                                                        name="obs_report_datetime" id='obs_reporter'
                                                                        class="form-control"
                                                                        value="<?php echo e($currentDateTime); ?>">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div>
                                                        <div class="row g-3 border rounded m-2 my-1 p-2 pb-4">
                                                            <label for="" class="fw-bold p-2 bg-primary"
                                                                style="color:white; font-size:18px;"
                                                                id="card-header-box">Operating Management Details</label>
                                                            <div class="col-md-4">
                                                                <div class="form-group form-input">
                                                                    <label
                                                                        class="form-label require"><?php echo e(__('common.company_name')); ?></label>
                                                                    <select name="cont_company" id="cont_company"
                                                                        class=" form-control select2" style="width: 100%">
                                                                        <option value="">
                                                                            <?php echo e(__('common.select_comp')); ?>

                                                                        </option>
                                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $companyList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $list): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                            <option value="<?php echo e(encryptId($list->id)); ?>"
                                                                                <?php if($audit_plan_data->audit_com_id == $list->id): ?> selected <?php endif; ?>>
                                                                                <?php echo e($list->company_name); ?>

                                                                            </option>
                                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                                    </select>
                                                                    <span class="text-danger cont_company_error"
                                                                        style="font-size: 12px;"></span>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group form-input">
                                                                    <label
                                                                        class="form-label require"><?php echo e(__('common.loc_name')); ?></label>
                                                                    <select name="cont_location" id="cont_location"
                                                                        class=" form-control select2" style="width: 100%">
                                                                        <option value="">
                                                                            <?php echo e(__('common.select_loc')); ?>

                                                                        </option>
                                                                    </select>
                                                                    <span class="text-danger cont_location_error"
                                                                        style="font-size: 12px;"></span>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group form-input">
                                                                    <label
                                                                        class="form-label require"><?php echo e(__('common.unit_name')); ?></label>
                                                                    <select name="cont_unit" id="cont_unit"
                                                                        class=" form-control select2" style="width: 100%">
                                                                        <option value="">
                                                                            <?php echo e(__('common.select_unit')); ?>

                                                                        </option>
                                                                    </select>
                                                                    <span class="text-danger cont_unit_error"
                                                                        style="font-size: 12px;"></span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div>
                                                        <div class="row g-3 border rounded m-2 my-1 p-2 pb-4">
                                                            <label for="" class="fw-bold p-2 bg-primary"
                                                                style="color:white; font-size:18px;"
                                                                id="card-header-box">Audit Details</label>
                                                            <div class="col-md-4">
                                                                <div class="form-group form-input">
                                                                    <label class="form-label require">Audit Type</label>
                                                                    <select name="audit_type" id="audit_type"
                                                                        class=" form-control select2" style="width: 100%">
                                                                        <option value="">Select Audit Type</option>
                                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $audit_types; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                            <option
                                                                                value="<?php echo e(encryptId($type->audit_id)); ?>"
                                                                                <?php if($audit_plan_data->audit_type == $type->audit_id): ?> selected <?php endif; ?>>
                                                                                <?php echo e($type->audit_type); ?></option>
                                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                                    </select>
                                                                    <span class="text-danger audit_type_error"
                                                                        style="font-size: 12px;"></span>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group form-input">
                                                                    <label class="form-label">Standards</label>
                                                                    <input type="text" name="standards" id='standards'
                                                                        class="form-control" placeholder="Enter Standards"
                                                                        value=<?php echo e($audit_plan_data->standards); ?>>
                                                                    <span class="text-danger standards_error"
                                                                        style="font-size: 12px;"></span>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-12">
                                                                <div class="form-group form-input">
                                                                    <label class="form-label require">Scope</label>
                                                                    <textarea name="scope" id="scope" ckedit="ckeditor"><?php echo e($audit_plan_data->scope); ?></textarea>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-12">
                                                                <div class="form-group form-input">
                                                                    <label class="form-label">Objective</label>
                                                                    <textarea name="objective" id="objective" ckedit="ckeditor"><?php echo e($audit_plan_data->criteria); ?></textarea>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-12">
                                                                <div class="form-group form-input">
                                                                    <label class="form-label">Criteria</label>
                                                                    <textarea name="criteria" id="criteria" ckedit="ckeditor"><?php echo e($audit_plan_data->criteria); ?></textarea>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="row g-3 border rounded m-2 my-1 p-2 pb-4"
                                                            id="audit-operation-container">
                                                            <label for="" class="fw-bold p-2 bg-primary"
                                                                style="color:white; font-size:18px;" id="card-header-box">
                                                                Audit Operation Details
                                                                <span class="btn btn-xs btn-success float-end addMorcerti"
                                                                    id="">
                                                                    <i class="fa fa-plus-square"> Add More</i>
                                                                </span>
                                                            </label>
                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $audit_report_data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $report): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                <div class="row audit-row" data-index=<?php echo e($index); ?>>
                                                                    <input type="hidden"
                                                                        name="auditplans[<?php echo e($index); ?>][audit_plan_auto_id]"
                                                                        value="<?php echo e($report->audit_plan_auto_id); ?>">
                                                                    <div>
                                                                        <a href="javascript:void(0);"
                                                                            data-id="<?php echo e($report->audit_plan_auto_id); ?>"
                                                                            class="recordDelete btn-outline-danger float-end mr-2 shadow-sm d-flex align-items-center justify-content-center"
                                                                            style="border-radius: 2px; padding: 5px 10px; cursor: pointer;">
                                                                            <i class="fa fa-minus"></i>
                                                                        </a>
                                                                        <span
                                                                            class="btn-outline-primary float-end mr-2 addMorcerti shadow-sm d-flex align-items-center justify-content-center"
                                                                            style="border-radius: 2px; padding: 5px 10px; cursor: pointer;"
                                                                            data-count="${count}">
                                                                            <i class="fa fa-plus"></i>
                                                                        </span>
                                                                    </div>
                                                                    
                                                                    <div class="col-md-4 add-more-count">
                                                                        <div class="form-group form-input">
                                                                            <label
                                                                                class="form-label require"><?php echo e(__('common.dept_name')); ?></label>
                                                                            <select
                                                                                name="auditplans[<?php echo e($index); ?>][department]"
                                                                                id="cont_dept_<?php echo e($index); ?>"
                                                                                class="form-control select2 department-select"
                                                                                style="width: 100%"
                                                                                data-selected="<?php echo e($report->audit_dept_id); ?>">
                                                                                <option value="">
                                                                                    <?php echo e(__('common.select_dept')); ?></option>
                                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dept): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                                    <option value="<?php echo e($dept->id); ?>"
                                                                                        <?php echo e($report->audit_dept_id == $dept->id ? 'selected' : ''); ?>>
                                                                                        <?php echo e($dept->name); ?>

                                                                                    </option>
                                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                                            </select>
                                                                            <span class="text-danger cont_dept_error"
                                                                                style="font-size: 12px;"></span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-4 audit-row"
                                                                        data-index="<?php echo e($index); ?>">
                                                                        <div class="form-group form-input">
                                                                            <label
                                                                                class="form-label require"><?php echo e(__('common.start_date')); ?></label>
                                                                            <input type="date"
                                                                                name="auditplans[<?php echo e($index); ?>][start_date]"
                                                                                class="form-control cert_start_date"
                                                                                value="<?php echo e($report->start_date); ?>">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <div class="form-group form-input">
                                                                            <label
                                                                                class="form-label require"><?php echo e(__('common.end_date')); ?></label>
                                                                            <input type="date"
                                                                                name="auditplans[<?php echo e($index); ?>][end_date]"
                                                                                class="form-control cert_end_date"
                                                                                value="<?php echo e($report->end_date); ?>">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <div class="form-group clockpicker"
                                                                            data-autoclose="true">
                                                                            <label class="form-label">Time</label>
                                                                            <input type="text" class="form-control"
                                                                                name="auditplans[<?php echo e($index); ?>][time]"
                                                                                value="<?php echo e($report->time); ?>">
                                                                        </div>
                                                                    </div>
                                                                    
                                                                    <div class="col-md-4">
                                                                        <div class="form-group form-input">
                                                                            <label
                                                                                class="form-label require">Auditor</label>
                                                                            <select
                                                                                name="auditplans[<?php echo e($index); ?>][auditor][]"
                                                                                id="auditor_<?php echo e($index); ?>"
                                                                                class="form-control select2 auditor-select"
                                                                                multiple style="width: 100%"
                                                                                data-selected="<?php echo e($report->auditor); ?>">
                                                                                <option value="">Select Auditor
                                                                                </option>
                                                                            </select>
                                                                            <span class="text-danger auditor_error"
                                                                                style="font-size: 12px;"></span>
                                                                        </div>
                                                                    </div>
                                                                    
                                                                    <div class="col-md-4">
                                                                        <div class="form-group form-input">
                                                                            <label class="form-label require">Lead
                                                                                Auditor</label>
                                                                            <select
                                                                                name="auditplans[<?php echo e($index); ?>][lead_auditor]"
                                                                                id="lead_auditor_<?php echo e($index); ?>"
                                                                                class="form-control select2"
                                                                                style="width: 100%"
                                                                                data-selected="<?php echo e($report->lead_auditor); ?>">
                                                                            </select>
                                                                            <span class="text-danger lead_auditor_error"
                                                                                style="font-size: 12px;"></span>
                                                                        </div>
                                                                    </div>
                                                                    
                                                                    <div class="col-md-4">
                                                                        <div class="form-group form-input">
                                                                            <label
                                                                                class="form-label require">Auditee</label>
                                                                            <select
                                                                                name="auditplans[<?php echo e($index); ?>][auditee][]"
                                                                                id="auditee_<?php echo e($index); ?>"
                                                                                class="form-control select2 auditee-select"
                                                                                multiple style="width: 100%"
                                                                                data-selected="<?php echo e($report->auditee); ?>">
                                                                                <option value="">Select Auditee
                                                                                </option>
                                                                            </select>
                                                                            <span class="text-danger auditee_error"
                                                                                style="font-size: 12px;"></span>
                                                                        </div>
                                                                    </div>
                                                                    
                                                                    <div class="col-md-4">
                                                                        <div class="form-group form-input">
                                                                            <label class="form-label require">Lead
                                                                                Auditee</label>
                                                                            <select
                                                                                name="auditplans[<?php echo e($index); ?>][lead_auditee]"
                                                                                id="lead_auditee_<?php echo e($index); ?>"
                                                                                class="form-control select2"
                                                                                style="width: 100%"
                                                                                data-selected="<?php echo e($report->lead_auditee); ?>">
                                                                            </select>
                                                                            <span class="text-danger lead_auditee_error"
                                                                                style="font-size: 12px;"></span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-12 m-b-5">
                                                                        <label>Comment</label>
                                                                        <textarea cols="5" rows="2" class="form-control comment"
                                                                            name="auditplans[<?php echo e($index); ?>][comment]"><?php echo e($report->comments); ?></textarea>
                                                                    </div>
                                                                    <hr class="mt-2">
                                                                </div>
                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                        </div>
                                                        <hr>
                                                        <div class="submit-button" style="text-align: right;">
                                                            <input type="hidden" name="action_type" id="action_type"
                                                                value="1">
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
                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($audit_plan_data->audit_app_status == 0): ?>
                                                                <button type="button" id="drafted" attr_drft="0"
                                                                    class="btn btn-info"><?php echo e(__('common.draft')); ?></button>
                                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                        </div>
                                                    </div>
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
        CKEDITOR.replace('scope', {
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
        CKEDITOR.replace('objective', {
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
        CKEDITOR.replace('criteria', {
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
        $(document).ready(function() {
            var initialCompanyId = $('#cont_company').val();
            var preselectedLocationId = "<?php echo e(encryptId($audit_plan_data->audit_spec_loc_id) ?? '0'); ?>";
            var preselectedUnitId = "<?php echo e(encryptId($audit_plan_data->audit_loc_id) ?? '0'); ?>";
            if (initialCompanyId) {
                fetchLocations(initialCompanyId, preselectedLocationId, function() {
                    $('#cont_location').val(preselectedLocationId).trigger('change');
                    fetchUnits(cont_location, preselectedUnitId, function() {
                        <?php $__currentLoopData = $audit_report_data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $report): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            fetchDepartments(
                                '<?php echo e(encryptId($audit_plan_data->audit_loc_id)); ?>',
                                '<?php echo e(encryptId($report->audit_dept_id)); ?>',
                                <?php echo e($index); ?>

                            );
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    });
                });
            }
            $('#cont_unit').on('change', function() {
                var unitId = $(this).val();
                <?php $__currentLoopData = $audit_report_data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $report): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    fetchDepartments(
                        unitId,
                        '<?php echo e(encryptId($report->audit_dept_id)); ?>',
                        <?php echo e($index); ?>

                    );
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            });
            $('#cont_company').on('change', function() {
                var cont_company = $(this).val();
                fetchLocations(cont_company, preselectedLocationId, function() {
                    $('#cont_location').trigger('change');
                });
                <?php $__currentLoopData = $audit_report_data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $report): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    fetchDepartments(
                        '',
                        '<?php echo e(encryptId($report->audit_dept_id)); ?>',
                        <?php echo e($index); ?>

                    );
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            });
            $('#cont_location').on('change', function() {
                var cont_location = $(this).val();
                fetchUnits(cont_location, preselectedUnitId, function() {
                    $('#cont_unit').trigger('change');
                });
                <?php $__currentLoopData = $audit_report_data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $report): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    fetchDepartments(
                        '',
                        '<?php echo e(encryptId($report->audit_dept_id)); ?>',
                        <?php echo e($index); ?>

                    );
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            });

            function fetchDepartments(locationId, preselectedDepartmentId, index) {
                if (locationId) {
                    $.ajax({
                        url: "<?php echo e(admin_url('department/ajax-list/')); ?>" + locationId + '/' +
                            preselectedDepartmentId,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            var deptSelect = $('#cont_dept_' + index);
                            deptSelect.empty().append('<option value="">Select Department</option>');
                            $.each(data, function(key, value) {
                                var selected = (String(value.id) === String(
                                    preselectedDepartmentId)) ? 'selected' : '';
                                deptSelect.append('<option value="' + value.id + '" ' +
                                    selected + '>' + value.name + '</option>');
                            });
                            deptSelect.val(preselectedDepartmentId).trigger('change');
                        },
                        error: function(xhr) {
                            console.error("Error fetching departments:", xhr.responseText);
                        }
                    });
                } else {
                    $('#cont_dept_' + index).empty().append('<option value="">Select Department</option>');
                }
            }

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
        });

        function getEmployee(deptId, index) {
            var url = "<?php echo e(route('project_management.getmultemp')); ?>";
            $.ajax({
                type: 'GET',
                url: url,
                data: {
                    empIds: deptId,
                    _token: '<?php echo e(csrf_token()); ?>'
                },
                success: function(response) {
                    // Auditor
                    var $auditor = $('#auditor_' + index);
                    var auditorSelected = ($auditor.data('selected') || '').toString().split(',');
                    $auditor.empty().append('<option value="">Select Auditor</option>');
                    $.each(response.result, function(i, emp) {
                        var selected = auditorSelected.includes(emp.user_id.toString()) ? 'selected' : '';
                        $auditor.append(
                            `<option value="${emp.user_id}" data-name="${emp.emp_name}" ${selected}>${emp.emp_name}</option>`
                        );
                    });
                    // Lead Auditor
                    var $leadAuditor = $('#lead_auditor_' + index);
                    var leadAuditorSelected = $leadAuditor.data('selected');
                    $leadAuditor.empty().append('<option value="">Select Lead Auditor</option>');
                    $auditor.find('option:selected').each(function() {
                        let val = $(this).val();
                        let text = $(this).text();
                        if (val) {
                            let selected = (val == leadAuditorSelected) ? 'selected' : '';
                            $leadAuditor.append(`<option value="${val}" ${selected}>${text}</option>`);
                        }
                    });
                    // Auditee
                    var $auditee = $('#auditee_' + index);
                    var auditeeSelected = ($auditee.data('selected') || '').toString().split(',');
                    $auditee.empty().append('<option value="">Select Auditee</option>');
                    $.each(response.result, function(i, emp) {
                        var selected = auditeeSelected.includes(emp.user_id.toString()) ? 'selected' : '';
                        $auditee.append(
                            `<option value="${emp.user_id}" data-name="${emp.emp_name}" ${selected}>${emp.emp_name}</option>`
                        );
                    });
                    // Lead Auditee
                    var $leadAuditee = $('#lead_auditee_' + index);
                    var leadAuditeeSelected = $leadAuditee.data('selected');
                    $leadAuditee.empty().append('<option value="">Select Lead Auditee</option>');
                    $auditee.find('option:selected').each(function() {
                        let val = $(this).val();
                        let text = $(this).text();
                        if (val) {
                            let selected = (val == leadAuditeeSelected) ? 'selected' : '';
                            $leadAuditee.append(`<option value="${val}" ${selected}>${text}</option>`);
                        }
                    });
                    // Trigger select2 if used
                    $auditor.trigger('change.select2');
                    $leadAuditor.trigger('change.select2');
                    $auditee.trigger('change.select2');
                    $leadAuditee.trigger('change.select2');
                },
                error: function() {
                    console.log('Error fetching employees');
                }
            });
        }
        $(document).ready(function() {
            // Initialize all rows
            $('.department-select').each(function() {
                var index = $(this).closest('.audit-row').data('index');
                var deptId = $(this).val();
                if (deptId) getEmployee(deptId, index);
            });
            // Department change
            $(document).on('change', '.department-select', function() {
                var index = $(this).closest('.audit-row').data('index');
                var deptId = $(this).val();
                getEmployee(deptId, index);
            });
            // Auditor -> Lead Auditor
            $(document).on('change', '.auditor-select', function() {
                let index = $(this).closest('.audit-row').data('index');
                let $leadAuditor = $('#lead_auditor_' + index);
                $leadAuditor.empty().append('<option value="">Select Lead Auditor</option>');
                $(this).find('option:selected').each(function() {
                    let val = $(this).val();
                    let text = $(this).text();
                    if (val) {
                        $leadAuditor.append(`<option value="${val}">${text}</option>`);
                    }
                });
            });
            // Auditee -> Lead Auditee
            $(document).on('change', '.auditee-select', function() {
                let index = $(this).closest('.audit-row').data('index');
                let $leadAuditee = $('#lead_auditee_' + index);
                $leadAuditee.empty().append('<option value="">Select Lead Auditee</option>');
                $(this).find('option:selected').each(function() {
                    let val = $(this).val();
                    let text = $(this).text();
                    if (val) {
                        $leadAuditee.append(`<option value="${val}">${text}</option>`);
                    }
                });
            });
        });
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('[name^="auditplans["][name$="[start_date]"]').forEach(function(
                startDateInput) {
                startDateInput.addEventListener('change', function() {
                    const nameMatch = this.name.match(/\d+/);
                    if (!nameMatch) return;
                    const index = nameMatch[0];
                    const endDateInput = document.querySelector(
                        `[name="auditplans[${index}][end_date]"]`);
                    if (!endDateInput) return;
                    const startDate = new Date(this.value);
                    if (!isNaN(startDate)) {
                        startDate.setDate(startDate.getDate() + 1);
                        const minEndDate = startDate.toISOString().split('T')[0];
                        endDateInput.setAttribute('min', minEndDate);
                        if (new Date(endDateInput.value) < new Date(minEndDate)) {
                            endDateInput.value = '';
                        }
                    }
                });
            });
        });
        $('.clockpicker').clockpicker({
            autoclose: true
        });
        $(document).ready(function() {
            $.validator.addMethod("greaterThanStart", function(value, element, param) {
                let startDate = $(param).val();
                if (!value || !startDate) return true;
                return new Date(value) > new Date(startDate);
            }, "End date must be after start date");
            const baseConfig = {
                ignore: [],
                errorElement: 'span',
                errorPlacement: function(error, element) {
                    error.addClass('invalid-feedback');
                    element.closest('.form-input').append(error);
                },
                highlight: function(element) {
                    $(element).addClass('is-invalid');
                },
                unhighlight: function(element) {
                    $(element).removeClass('is-invalid');
                },
                submitHandler: function(form) {
                    form.submit();
                }
            };

            function initializeValidation(isDraft) {
                if ($('#auditadd').data('validator')) {
                    $('#auditadd').validate().destroy();
                    $('#auditadd').off('.validate');
                }
                const rules = {
                    cont_company: {
                        required: true
                    },
                    cont_unit: {
                        required: true
                    },
                    cont_location: {
                        required: true
                    }
                };
                const messages = {
                    cont_company: "Select Company",
                    cont_unit: "Select Unit",
                    cont_location: "Select Location"
                };
                if (!isDraft) {
                    rules["audit_type"] = {
                        required: true
                    };
                    rules["standards"] = {
                        required: true
                    };
                    messages["audit_type"] = "Please select an audit type";
                    messages["standards"] = "Please enter standards";
                    $('[name^="auditplans"]').each(function() {
                        const name = $(this).attr('name');
                        if (name.includes('[department]')) {
                            rules[name] = {
                                required: true
                            };
                            messages[name] = "Please select a department";
                        } else if (name.includes('[start_date]')) {
                            rules[name] = {
                                required: true
                            };
                            messages[name] = "Please enter a start date";
                        } else if (name.includes('[end_date]')) {
                            rules[name] = {
                                required: true
                            };
                            messages[name] = "Please enter an end date";
                        } else if (name.includes('[auditor]')) {
                            rules[name] = {
                                required: true
                            };
                            messages[name] = "Please select an auditor";
                        } else if (name.includes('[lead_auditor]')) {
                            rules[name] = {
                                required: true
                            };
                            messages[name] = "Please select a lead auditor";
                        } else if (name.includes('[auditee]')) {
                            rules[name] = {
                                required: true
                            };
                            messages[name] = "Please select an auditee";
                        } else if (name.includes('[lead_auditee]')) {
                            rules[name] = {
                                required: true
                            };
                            messages[name] = "Please select a lead auditee";
                        }
                    });
                }
                $('#auditadd').validate({
                    ...baseConfig,
                    ignore: [],
                    rules: rules,
                    messages: messages,
                    errorElement: 'div',
                    errorClass: 'invalid-feedback',
                    highlight: function(element) {
                        $(element).addClass('is-invalid');
                    },
                    unhighlight: function(element) {
                        $(element).removeClass('is-invalid');
                    },
                    errorPlacement: function(error, element) {
                        if (element.hasClass('select2-hidden-accessible')) {
                            error.insertAfter(element.next('span.select2'));
                        } else {
                            error.insertAfter(element);
                        }
                    }
                });
            }
            initializeValidation(false);
            $("#drafted").on("click", function(e) {
                e.preventDefault();
                clearValidationErrors();
                initializeValidation(true);
                if ($("#auditadd").valid()) {
                    $("#action_type").val(0);
                    $("#auditadd").submit();
                }
            });
            $(".submit-buttons").on("click", function(e) {
                e.preventDefault();
                clearValidationErrors();
                initializeValidation(false);
                if ($("#auditadd").valid()) {
                    $("#action_type").val(1);
                    $("#auditadd").submit();
                }
            });

            function clearValidationErrors() {
                $('.invalid-feedback').remove();
                $('.is-invalid').removeClass('is-invalid');
            }
        });
        $('.clockpicker').clockpicker({
            autoclose: true
        });
        $('.select2').select2();
        $(document).ready(function() {
            $('.clockpicker').clockpicker({
                autoclose: true
            });
            $('.select2').select2();
            let rowIndex = <?php echo e(count($audit_report_data)); ?>;
            $(document).on('click', '.addMorcerti', function(e) {
                e.preventDefault();
                let locationId = $('#cont_location').val();
                if (!locationId) {
                    alert('Please select a location first');
                    return;
                }
                let uniqueId = Date.now();
                let deptOptions = $('.department-select:first').html();
                let newRow = `
            <div class="audit-operation-group">
                <div class="row mt-2 competency-row" data-index="${rowIndex}">
                    <hr>
                    <div>
                        <a href="javascript:void(0);"
                           class="remove-btn btn-outline-danger float-end mr-2 shadow-sm d-flex align-items-center justify-content-center"
                           style="border-radius: 2px; padding: 5px 10px; cursor: pointer;">
                           <i class="fa fa-minus"></i>
                        </a>
                        <span class="btn-outline-primary float-end mr-2 addMorcerti shadow-sm d-flex align-items-center justify-content-center"
                           style="border-radius: 2px; padding: 5px 10px; cursor: pointer;">
                           <i class="fa fa-plus"></i>
                        </span>
                    </div>
                    <!-- Department -->
                    <div class="col-md-4 mb-2 add-more-count">
                        <div class="form-group form-input">
                            <label class="form-label"><?php echo e(__('common.dept_name')); ?></label>
                            <select name="auditplans[${rowIndex}][department]"
                                    class="form-control select2 cont-dept" style="width: 100%">
                                <option value="" selected disabled>Select Department</option>
                                ${deptOptions}
                            </select>
                            <span class="text-danger cont_dept_error" style="font-size: 12px;"></span>
                        </div>
                    </div>
                    <!-- Start Date -->
                    <div class="col-md-4 mb-2">
                        <div class="form-group form-input">
                            <label class="form-label"><?php echo e(__('common.start_date')); ?></label>
                            <input type="date" class="form-control cert_start_date"
                                name="auditplans[${rowIndex}][start_date]">
                        </div>
                    </div>
                    <!-- End Date -->
                    <div class="col-md-4 mb-2">
                        <div class="form-group form-input">
                            <label class="form-label"><?php echo e(__('common.end_date')); ?></label>
                            <input type="date" class="form-control cert_end_date"
                                name="auditplans[${rowIndex}][end_date]">
                        </div>
                    </div>
                    <!-- Time -->
                    <div class="col-md-4 mb-2">
                        <div class="form-group clockpicker" data-autoclose="true">
                            <label class="form-label">Time</label>
                            <input type="text" class="form-control" name="auditplans[${rowIndex}][time]">
                        </div>
                    </div>
                    <!-- Auditor -->
                    <div class="col-md-4 mb-2">
                        <div class="form-group form-input">
                            <label class="form-label">Auditor</label>
                            <select name="auditplans[${rowIndex}][auditor][]"
                                    class="form-control select2 auditor-select"
                                    multiple style="width: 100%">
                                <option value="">Select Auditor</option>
                            </select>
                        </div>
                    </div>
                    <!-- Lead Auditor -->
                    <div class="col-md-4 mb-2">
                        <div class="form-group form-input">
                            <label class="form-label">Lead Auditor</label>
                            <select name="auditplans[${rowIndex}][lead_auditor]"
                                    class="form-control select2 lead-auditor-select" style="width: 100%">
                                <option value="">Select Lead Auditor</option>
                            </select>
                        </div>
                    </div>
                    <!-- Auditee -->
                    <div class="col-md-4 mb-2">
                        <div class="form-group form-input">
                            <label class="form-label">Auditee</label>
                            <select name="auditplans[${rowIndex}][auditee][]"
                                    class="form-control select2 auditee-select"
                                    multiple style="width: 100%">
                                <option value="">Select Auditee</option>
                            </select>
                        </div>
                    </div>
                    <!-- Lead Auditee -->
                    <div class="col-md-4 mb-2">
                        <div class="form-group form-input">
                            <label class="form-label">Lead Auditee</label>
                            <select name="auditplans[${rowIndex}][lead_auditee]"
                                    class="form-control select2 lead-auditee-select" style="width: 100%">
                                <option value="">Select Lead Auditee</option>
                            </select>
                        </div>
                    </div>
                    <!-- Comment -->
                    <div class="col-md-12 m-b-5">
                        <label>Comment</label>
                        <textarea cols="5" rows="2" class="form-control comment"
                                  name="auditplans[${rowIndex}][comment]"></textarea>
                    </div>
                </div>
            </div>`;
                $('#audit-operation-container').append(newRow);
                $('.select2').select2();
                $('.clockpicker').clockpicker({
                    autoclose: true
                });
                rowIndex++;
            });
            $(document).on('change', '.cont-dept', function() {
                var deptId = $(this).val();
                var $group = $(this).closest('.audit-operation-group');
                var $auditor = $group.find('.auditor-select');
                var $auditee = $group.find('.auditee-select');
                var $leadAuditor = $group.find('.lead-auditor-select');
                var $leadAuditee = $group.find('.lead-auditee-select');
                $auditor.empty().append('<option value="">Select Auditor</option>').trigger('change');
                $auditee.empty().append('<option value="">Select Auditee</option>').trigger('change');
                $leadAuditor.empty().append('<option value="">Select Lead Auditor</option>');
                $leadAuditee.empty().append('<option value="">Select Lead Auditee</option>');
                if (!deptId) return;
                $.ajax({
                    type: 'GET',
                    url: "<?php echo e(route('project_management.getmultemp')); ?>",
                    data: {
                        empIds: deptId,
                        _token: '<?php echo e(csrf_token()); ?>'
                    },
                    success: function(response) {
                        $.each(response.result, function(i, emp) {
                            $auditor.append(
                                `<option value="${emp.id}">${emp.emp_name}</option>`
                            );
                            $auditee.append(
                                `<option value="${emp.id}">${emp.emp_name}</option>`
                            );
                        });
                    }
                });
            });
            $(document).on('change', '.auditor-select', function() {
                var $group = $(this).closest('.audit-operation-group');
                var $leadAuditor = $group.find('.lead-auditor-select');
                $leadAuditor.empty().append('<option value="">Select Lead Auditor</option>');
                $(this).find('option:selected').each(function() {
                    $leadAuditor.append(
                        `<option value="${$(this).val()}">${$(this).text()}</option>`);
                });
            });
            $(document).on('change', '.auditee-select', function() {
                var $group = $(this).closest('.audit-operation-group');
                var $leadAuditee = $group.find('.lead-auditee-select');
                $leadAuditee.empty().append('<option value="">Select Lead Auditee</option>');
                $(this).find('option:selected').each(function() {
                    $leadAuditee.append(
                        `<option value="${$(this).val()}">${$(this).text()}</option>`);
                });
            });
            $(document).on('click', '.remove-btn', function(e) {
                e.preventDefault();
                $(this).closest('.audit-operation-group').remove();
            });
        });
        $(document).on('click', '.recordDelete', function() {
            var deleteBtn = $(this);
            var id = deleteBtn.data('id');
            var isEmptyRowPresent = false;
            $(".audit-row").each(function() {
                var skillInput = $(this).find(".skill-input");
                if (skillInput.length && skillInput.val().trim() === "") {
                    isEmptyRowPresent = true;
                    return false;
                }
            });
            if (isEmptyRowPresent) {
                Swal.fire({
                    icon: "warning",
                    title: "Warning",
                    text: "Please fill out all added rows before deleting an existing one!",
                    confirmButtonText: "OK",
                    confirmButtonColor: "#007bff"
                });
                return;
            }
            if ($('.audit-row').length <= 1) {
                Swal.fire({
                    icon: "warning",
                    title: "Warning",
                    text: "At least one record must be present!",
                    confirmButtonText: "OK",
                    confirmButtonColor: "#007bff"
                });
                return;
            }
            Swal.fire({
                title: "Are you sure?",
                text: "You want to delete",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes",
                cancelButtonText: "No",
                confirmButtonColor: "#28a745",
                cancelButtonColor: "#dc3545"
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "<?php echo e(admin_url('audit/deleteone')); ?>",
                        type: "POST",
                        headers: {
                            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content")
                        },
                        data: {
                            id: id
                        },
                        success: function(response) {
                            Swal.fire({
                                title: "Success",
                                text: "Audit has been deleted successfully",
                                icon: "success",
                                confirmButtonText: "OK",
                                confirmButtonColor: "#007bff"
                            }).then(() => {
                                deleteBtn.closest('.audit-row').remove();
                            });
                        },
                        error: function(data) {
                            Swal.fire({
                                icon: "error",
                                title: "Error",
                                text: "Something went wrong!",
                                confirmButtonText: "OK"
                            });
                        }
                    });
                }
            });
        });

        function applyDateMin($row) {
            let $startDateInput = $row.find('.cert_start_date');
            let $endDateInput = $row.find('.cert_end_date');
            let startDate = new Date($startDateInput.val());
            if (!isNaN(startDate)) {
                startDate.setDate(startDate.getDate() + 1);
                let nextDay = startDate.toISOString().split('T')[0];
                $endDateInput.attr('min', nextDay);
                if ($endDateInput.val() && $endDateInput.val() < nextDay) {
                    $endDateInput.val('');
                }
            }
        }
        $(document).ready(function() {
            $('.audit-row').each(function() {
                applyDateMin($(this));
            });
            $(document).on('change', '.cert_start_date', function() {
                applyDateMin($(this).closest('.audit-row'));
            });
        });

        function bindDateValidationForRow($row) {
            let $startDateInput = $row.find('.cert_start_date');
            let $endDateInput = $row.find('.cert_end_date');
            $startDateInput.on('change', function() {
                let startDate = new Date($startDateInput.val());
                if (!isNaN(startDate)) {
                    startDate.setDate(startDate.getDate() + 1);
                    let nextDay = startDate.toISOString().split('T')[0];
                    $endDateInput.attr('min', nextDay);
                    if ($endDateInput.val() && $endDateInput.val() < nextDay) {
                        $endDateInput.val('');
                    }
                }
            });
        }
        $(document).ready(function() {
            $(document).on('click', '.addMorcerti', function() {
                setTimeout(function() {
                    let $newRow = $('.audit-operation-group').last();
                    bindDateValidationForRow($newRow);
                }, 200);
            });
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\audit_management\audit\edit.blade.php ENDPATH**/ ?>