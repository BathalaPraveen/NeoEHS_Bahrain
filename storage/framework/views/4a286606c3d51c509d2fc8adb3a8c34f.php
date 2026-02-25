<?php $__env->startSection('title', 'Observation Edit Form'); ?>
<?php $__env->startSection('pageurl', admin_url('observation/list')); ?>
<?php $__env->startSection('content'); ?>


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
                        <li class="breadcrumb-item" aria-current="page">Observation</li>
                        <li class="breadcrumb-item" aria-current="page">Observation Form</li>
                        <li class="breadcrumb-item active" aria-current="page">Observation Edit Form</li>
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
                                        <h5 class="card-title">Observation Edit Form</h5>
                                    </div>
                                    <div class="ms-auto">
                                        <?php if (isset($component)) { $__componentOriginalac7f69088198ba705a69e62a8d0c30a0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalac7f69088198ba705a69e62a8d0c30a0 = $attributes; } ?>
<?php $component = App\View\Components\ButtonBack::resolve(['href' => ''.e(admin_url('observation/list')).''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                            <form id="observationedit" novalidate method="POST"
                                action="<?php echo e(admin_url('observation/edit/submit')); ?>" autocomplete="off"
                                enctype="multipart/form-data" novalidate>

                                <div class="p-4 border rounded">
                                    <?php echo csrf_field(); ?>
                                    <div class="row g-3">

                                        <input type="hidden" name="created_by"
                                            value="<?php echo e($observationData->created_by); ?>">

                                        <div class="container-bg">
                                            <h5>HSE Observer Details</h5>
                                        </div>
                                        <input type="hidden" name="id" id="id"
                                            value="<?php echo e(encryptId($observationData->obs_auto_id)); ?>">

                                        <div class="col-md-4 form-input">
                                            <label class="form-label">HSE Observer</label>
                                            <input type="text" readonly name="obs_reporter" id='obs_reporter'
                                                class="form-control" value="<?php echo e(getUsername($observationData->obs_reporter_id)); ?>">
                                        </div>


                                        <div class="col-md-4 form-input" style="display:none;">
                                            <label class="form-label">Reporter ID </label>
                                            <input type="text" readonly name="obs_reporter_id" id='obs_reporter_id'
                                                class="form-control"
                                                value="<?php echo e(getUsername($observationData->obs_reporter_id)); ?>">
                                        </div>

                                        <div class="col-md-4 form-input">
                                            <label class="form-label"><?php echo e(__('common.des_name')); ?></label>
                                            <input type="text" readonly name="DES_NAME" id='DES_NAME'
                                                class="form-control"
                                                value="<?php echo e(getUserdesignation($observationData->user_desgination_id)); ?>">
                                        </div>

                                        <div class="col-md-4 form-input">
                                            <label class="form-label">Reported Date and Time</label>
                                            <input type="text" readonly name="obs_report_datetime" id='obs_reporter'
                                                class="form-control"
                                                value="<?php echo e(Displaydatetimeformat($observationData->obs_report_datetime)); ?>">
                                        </div>

                                    </div>

                                    <div class="row g-3" style="padding-top: 50px;">
                                        <div class="container-bg">
                                            <h5>Operating Management Details</h5>
                                        </div>


                                        <div class="col-md-4 form-input">
                                            <label class="form-label require"><?php echo e(__('common.company_name')); ?></label>
                                            <select name="cont_company" id="cont_company" class=" form-control select2"
                                                disabled style="width: 100%">
                                                <option value=""><?php echo e(__('common.select_comp')); ?></option>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $companyList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $list): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                <option value="<?php echo e(encryptId($list->id)); ?>"
                                                    <?php if($observationData->obs_comp_id == $list->id): ?> selected <?php endif; ?>>
                                                    <?php echo e($list->company_name); ?>

                                                </option>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                            </select>
                                            <span class="text-danger cont_company_error"
                                                style="font-size: 12px;"></span>
                                        </div>


                                        <div class="col-md-4 form-input">
                                            <label class="form-label require"><?php echo e(__('common.loc_name')); ?></label>
                                            <select name="cont_location" id="cont_location"
                                                class=" form-control select2" disabled style="width: 100%">
                                                <option value=""><?php echo e(__('common.select_loc')); ?></option>
                                            </select>
                                            <span class="text-danger cont_location_error"
                                                style="font-size: 12px;"></span>
                                        </div>


                                        <div class="col-md-4 form-input">
                                            <label class="form-label require"><?php echo e(__('common.unit_name')); ?></label>
                                            <select name="cont_unit" id="cont_unit" class=" form-control select2"
                                                disabled style="width: 100%">
                                                <option value=""><?php echo e(__('common.select_unit')); ?></option>
                                            </select>
                                            <span class="text-danger cont_unit_error" style="font-size: 12px;"></span>
                                        </div>


                                        <div class="col-md-4 form-input">
                                            <label class="form-label require"><?php echo e(__('common.dept_name')); ?></label>
                                            <select name="cont_dept" id="cont_dept" class=" form-control select2"
                                                style="width: 100%">
                                                <option value=""><?php echo e(__('common.select_dept')); ?></option>
                                            </select>
                                            <span class="text-danger cont_dept_error" style="font-size: 12px;"></span>
                                        </div>


                                        <div class="col-md-4 form-input">
                                            <label class="form-label require">Project </label>
                                            <select name="obs_project_id" id="obs_project_id" disabled
                                                class="form-control select2" style="width: 100%">
                                                <option value="">Select Project</option>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $ProjectList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $list): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                <option value="<?php echo e(encryptId($list->id)); ?>" <?php if($observationData->obs_project_id == $list->id): ?> selected <?php endif; ?>>
                                                    <?php echo e($list->project_name); ?>

                                                </option>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                            </select>
                                        </div>



                                    </div>

                                    <div class="row g-3" style="padding-top: 50px;">
                                        <div class="container-bg">
                                            <h5>Observation Details</h5>
                                        </div>



                                        <div class="col-md-4 form-input">
                                            <label class="form-label require">HSE Category</label>
                                            <select name="obs_cat_id" id="obs_cat_id" class=" form-control select2"
                                                style="width: 100%">
                                                <option value="">Select HSE Category</option>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $observationcat; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                <option value="<?php echo e(encryptId($cat->hse_id)); ?>"
                                                    <?php if($observationData->obs_cat_id == $cat->hse_id): ?> selected <?php endif; ?>>
                                                    <?php echo e($cat->hse_cat); ?>

                                                </option>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                            </select>
                                            <span class="text-danger cont_company_error"
                                                style="font-size: 12px;"></span>
                                        </div>


                                        <div class="col-md-4 form-input">
                                            <label class="form-label require">Date of Observation</label>
                                            <input type="text" name="obs_date" id="obs_date"
                                                class="form-control"
                                                value="<?php echo e($observationData->obs_date ? Displaydateformat($observationData->obs_date) : ''); ?>">
                                            <span class="text-danger other_cert_start_date_error"
                                                style="font-size: 12px;"></span>
                                        </div>


                                        <div class="col-md-4 form-input">
                                            <label class="form-label require">Observation Type</label>
                                            <select name="obs_type_id" id="obs_type_id" class="form-control select2"
                                                style="width: 100%">
                                                <option value="">Select Observation Type</option>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $observationtype; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $list): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                <option value="<?php echo e(encryptId($list->hse_id)); ?>"
                                                    data-id="<?php echo e($list->hse_id); ?>"
                                                    <?php if($observationData->obs_type_id == $list->hse_id): ?> selected <?php endif; ?>>
                                                    <?php echo e($list->hse_type); ?>

                                                </option>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                            </select>
                                            <span class="text-danger cont_company_error"
                                                style="font-size: 12px;"></span>
                                        </div>


                                        <div class="col-md-4 form-input risk_rating" style="display: none !important;">
                                            <label class="form-label require">Risk Rating</label>
                                            <select name="obs_risk_id" id="obs_risk_id" class="form-control select2"
                                                style="width: 100%">
                                                <option value="">Select Risk</option>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $risk_rating; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $id => $risk_level): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                <option value="<?php echo e(encryptId($id)); ?>"
                                                    <?php if($observationData->obs_risk_id == $id): ?> selected <?php endif; ?>>
                                                    <?php echo e($risk_level); ?>

                                                </option>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                            </select>
                                            <span class="text-danger cont_company_error"
                                                style="font-size: 12px;"></span>
                                        </div>


                                        <div class="col-md-12 form-input">
                                            <label class="form-label require">Observation
                                                Description</label>
                                            <textarea name="obs_desc" id="obs_desc" ckedit="ckeditor"><?php echo e($observationData->obs_desc); ?></textarea>
                                        </div>


                                    </div>

                                    <div class="row g-3 job-owner" style="padding-top: 50px;">
                                        <div class="container-bg">
                                            <h5>PHOTO DETAILS</h5>
                                        </div>
                                        <label for="" class="fw-bold p-2"
                                            style="color:rgb(84, 59, 59); font-size:18px;"
                                            id="card-header-box">
                                            <span class="btn btn-xs btn-success float-end addMorcerti" id="">
                                                <i class="fa fa-plus-square"> Add More</i>
                                            </span>
                                        </label>
                                        <div class="competency-details">
                                            <div class="row">
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($observationimage[0])): ?>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $observationimage; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                <input type="hidden" name="obs_att_id[]" id="id"
                                                    value="<?php echo e(encryptId($image->obs_att_id)); ?>">
                                                <input type="hidden" name="obs_file_paths[]"
                                                    value="<?php echo e($image->obs_file_path); ?>">

                                                <?php
                                                $fileUrl = asset('/' . ($image->obs_file_path ?? ''));
                                                $extension = strtolower(pathinfo($image->obs_file_path, PATHINFO_EXTENSION));
                                                $isImage = in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp']);
                                                $isPDF = ($extension === 'pdf');
                                                ?>

                                                <div class="col-md-4 mt-2">
                                                    <label class="mb-2">Image Upload</label>
                                                    <div class="form-group form-input">
                                                        <div class="fileinput fileinput-new"
                                                            data-provides="fileinput">
                                                            <div class="fileinput-preview img-thumbnail"
                                                                data-trigger="fileinput"
                                                                style="width: 200px; height: 150px;">
                                                                <?php
                                                                $imageUrl = asset(
                                                                '/' . ($image->obs_file_path ?? ''),
                                                                );
                                                                ?>

                                                                
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isImage): ?>
                                                                <img src="<?php echo e($fileUrl); ?>" style="max-width:100%; max-height:100%;">
                                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                                                
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isPDF): ?>
                                                                <p>PDF File</p>
                                                                <a href="<?php echo e($fileUrl); ?>" target="_blank" class="btn btn-sm btn-info">
                                                                    <?php echo e($image->obs_file_path); ?>

                                                                </a>
                                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                            </div>
                                                            <div style="margin-right: 5px;">
                                                                <span class="btn-file"
                                                                    style="display: inline-block;">
                                                                    <span
                                                                        class="btn btn-sm btn-primary fileinput-new">Upload
                                                                        attachment</span>
                                                                    <span
                                                                        class="btn btn-sm btn-warning fileinput-exists">Change</span>
                                                                    <input type="file"
                                                                        name="useeafterfix[]"
                                                                        class="form-control other_competency_certi"
                                                                        accept="image/*,application/pdf"><br>
                                                            </div>
                                                        </div>
                                                        <span class="error fileuploaderror"></span>
                                                    </div><br>
                                                </div>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                <?php else: ?>
                                                <div class="col-md-4 mt-2">
                                                    <label class="mb-2">Image Upload</label>
                                                    <div class="form-group form-input">
                                                        <div class="fileinput fileinput-new"
                                                            data-provides="fileinput">
                                                            <div class="fileinput-preview img-thumbnail"
                                                                data-trigger="fileinput"
                                                                style="width: 200px; height: 150px;">
                                                                <img src="<?php echo e(('assets/images/photo.png')); ?>">
                                                            </div>
                                                            <div style="margin-right: 5px;">
                                                                <span class="btn-file"
                                                                    style="display: inline-block;">
                                                                    <span
                                                                        class="btn btn-sm btn-primary fileinput-new">Upload
                                                                        attachment</span>
                                                                    <span
                                                                        class="btn btn-sm btn-warning fileinput-exists">Change</span>
                                                                    <input type="file" name="useeafterfix[]"
                                                                        class="form-control useeafterfix"
                                                                        accept="image/*"><br>
                                                                    <span class="text-danger useeafterfix_error"
                                                                        style="font-size: 12px;"></span>
                                                            </div>
                                                        </div>
                                                        <span class="error fileuploaderror"></span>
                                                    </div><br>
                                                </div>
                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            </div>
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
    CKEDITOR.replace('obs_desc', {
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
        $('#resetform').on('click', function(e) {
            e.preventDefault();
            location.reload();
        });
    });

    function toggleFields() {
        var obsType = $('#obs_type_id option:selected').data('id');
        var obsRiskId = $('#obs_risk_id').val();
        console.log("Observation Type:", obsType);
        console.log("Risk Rating:", obsRiskId);
        console.log("Current Risk Rating Display:", $('.risk_rating').css('display'));
        if (obsType == 1 || obsType == 2) {
            $('.risk_rating')
                .removeClass('force-hide')
                .removeAttr('style')
                .css({
                    'display': 'block',
                    'visibility': 'visible',
                    'opacity': '1'
                });
        } else {
            $('.risk_rating')
                .addClass('force-hide')
                .removeAttr('style')
                .css({
                    'display': 'none',
                    'visibility': 'hidden',
                    'opacity': '0',
                    'height': '0px'
                });
            $('#obs_risk_id').val('').trigger('change');
        }
    }
    // $(document).ready(function () {
    //     toggleFields();
    //     $('#obs_type_id, #obs_risk_id').on('change', function () {
    //         toggleFields();
    //     });
    // });
    $(document).ready(function() {
        var initialCompanyId = $('#cont_company').val();
        var preselectedLocationId = "<?php echo e(encryptId($observationData->obs_area_id) ?? '0'); ?>";
        var preselectedUnitId = "<?php echo e(encryptId($observationData->obs_building_id) ?? '0'); ?>";
        var preselectedDepartmentId = "<?php echo e(encryptId($observationData->obs_dept_id) ?? '0'); ?>";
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

    $(document).ready(function() {
        toggleFields();
        $('#obs_type_id').on('change', function() {
            toggleFields();
        });
    });
    $(document).ready(function() {
        let today = new Date();
        let pastTwoDays = new Date();
        pastTwoDays.setDate(today.getDate() - 2);

        $("#obs_date").datepicker({
            autoclose: true,
            format: 'dd-mm-yyyy',
            todayHighlight: true,
            startDate: pastTwoDays,
            endDate: today
        });
        let obsDate = "<?php echo e($observationData->obs_date ? Displaydateformat($observationData->obs_date) : ''); ?>";
        if (obsDate) {
            $("#obs_date").val(obsDate);
        }
        $("#obs_date").on('focus', function() {
            $(this).val('');
        });
    });

    $.validator.setDefaults({
        ignore: []
    });
    $(document).ready(function() {
        function validateFieldGroup(selector, errorMessage) {
            let isValid = true;
            $(selector).each(function() {
                let field = $(this);
                let errorSpan = field.closest('.form-group').find('.useeafterfix_error');
                errorSpan.text('');
                field.removeClass('invalid-input');

                if (!field.val()) {
                    errorSpan.text(errorMessage);
                    field.addClass('invalid-input');
                    isValid = false;
                }
            });
            return isValid;
        }
        const encType3 = "<?php echo e(encryptId(3)); ?>";

        function initializeValidation(isDraft) {
            if ($('#observationedit').data('validator')) {
                $('#observationedit').validate().destroy();
            }
            const rules = {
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
                },
                obs_project_id: {
                    required: true
                },
            };
            const messages = {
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
                },
                obs_project_id: {
                    required: "Select Project"
                },
            };
            if (!isDraft) {
                Object.assign(rules, {
                    obs_cat_id: {
                        required: true
                    },
                    obs_date: {
                        required: true
                    },
                    obs_type_id: {
                        required: true
                    },
                    obs_desc: {
                        required: function() {
                            return CKEDITOR.instances['obs_desc'].getData().trim() === '';
                        },
                        minlength: 5,
                        maxlength: 600,
                    },
                    obs_risk_id: {
                        required: function() {
                            return $('#obs_type_id').val() != encType3;
                        },
                    },
                });
                Object.assign(messages, {
                    obs_cat_id: {
                        required: "Select HSE Category"
                    },
                    obs_date: {
                        required: "Date of Observation is Required"
                    },
                    obs_type_id: {
                        required: "Select Observation Type"
                    },
                    obs_desc: {
                        required: "Observation Description is Required",
                        minlength: "Minimum 5 characters required",
                        maxlength: "Maximum 600 characters allowed",
                    },
                    obs_risk_id: {
                        required: "Select Risk Rating"
                    },
                });
            }
            $('#observationedit').validate({
                ignore: [],
                rules: rules,
                messages: messages,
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
                invalidHandler: function() {
                    if (!isDraft) {
                        validateFieldGroup('.useeafterfix', 'Image is required');
                    }
                },
                submitHandler: function(form) {
                    if (typeof CKEDITOR !== 'undefined' && CKEDITOR.instances['obs_desc']) {
                        CKEDITOR.instances['obs_desc'].updateElement();
                    }
                    if (!isDraft) {
                        const fileValid = validateFieldGroup('.useeafterfix', 'Image is required');
                        if (!fileValid) return false;
                    }
                    form.submit();
                },
            });
            if (typeof CKEDITOR !== 'undefined' && CKEDITOR.instances['obs_desc']) {
                $('#obs_desc').val(CKEDITOR.instances['obs_desc'].getData()).trigger('change');
                CKEDITOR.instances['obs_desc'].on('change', function() {
                    $('#obs_desc').val(this.getData()).trigger('change');
                });
            }
        }
        $("#drafted").on("click", function(e) {
            $('.useeafterfix').each(function() {
                const field = $(this);
                const errorSpan = field.closest('.form-group').find('.useeafterfix_error');
                errorSpan.text('');
                field.removeClass('invalid-input is-invalid');
            });
            e.preventDefault();
            initializeValidation(true);
            if ($("#observationedit").valid()) {
                $("#action_type").val(0);
                $("#observationedit").submit();
            }
        });
        $(".submit-buttons").on("click", function(e) {
            e.preventDefault();
            initializeValidation(false);
            if (typeof CKEDITOR !== 'undefined' && CKEDITOR.instances['obs_desc']) {
                CKEDITOR.instances['obs_desc'].updateElement();
            }
            if ($("#observationedit").valid() && validateFieldGroup('.useeafterfix', 'Image is required')) {
                console.log('All validations passed, submitting form');
                $("#action_type").val(1);
                $("#observationedit").submit();
            } else {
                $("#observationedit").validate().invalid;
                $.each($("#observationedit").validate().errorList, function(key, value) {
                    console.log("Invalid field:", value.element.name, "- Error:", value.message);
                });
            }
        });
        $(document).on('change', '.useeafterfix', function() {
            validateFieldGroup('.useeafterfix', 'Image is required');
        });
        $(document).on('click', '.addMorcerti', function(e) {
            e.preventDefault();
            let newFields = `
                    <div class="col-sm-4 mt-3">
                        <span class="float-right removeCertinew"><i class="fa fa-trash text-danger"></i></span>
                        <div class="form-group form-input">
                            <div class="fileinput fileinput-new" data-provides="fileinput">
                                <div class="fileinput-preview img-thumbnail" data-trigger="fileinput" style="width: 200px; height: 150px;">
                                    <img src="<?php echo e(asset('/assets/images/photo.png')); ?>" />
                                </div>
                                <div style="margin-right: 5px;">
                                    <span class="btn-file" style="display: inline-block;">
                                        <span class="btn btn-sm btn-primary fileinput-new">Upload attachment</span>
                                        <span class="btn btn-sm btn-warning fileinput-exists">Change</span>
                                        <input type="file" name="useeafterfix[]" class="form-control useeafterfix" accept="image/*,application/pdf"><br>
                                        <span class="text-danger useeafterfix_error" style="font-size: 12px;"></span>
                                    </span>
                                </div>
                            </div>
                            <span class="error fileuploaderror"></span>
                        </div>
                    </div>
                `;
            $('.competency-details .row').append(newFields);
            $(".useeafterfix").last().rules("add", {
                required: true,
                messages: {
                    required: ""
                }
            });
        });
        $(document).on('click', '.removeCertinew', function() {
            $(this).closest('.col-sm-4').remove();
        });
    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\admin\observation\edit.blade.php ENDPATH**/ ?>