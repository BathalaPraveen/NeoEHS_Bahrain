<?php $__env->startSection('title', 'Legal Register View'); ?>
<?php $__env->startSection('pageurl', admin_url('legal-register/legal-register-form/view')); ?>

<?php $__env->startSection('content'); ?>
    <?php $__env->startPush('style'); ?>
        <style>
            .::after {
                content: ' *';
                color: red;
            }
        </style>
    <?php $__env->stopPush(); ?>
    <div class="main-content app-content">
        <div class="container-fluid">
            <div class="card page-breadcrumb d-none d-sm-flex p-2 mb-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item">
                            <a href="<?php echo e(admin_url('home')); ?>"><i class="bx bx-home-alt"></i></a>
                        </li>
                        <li class="breadcrumb-item">Legal Register Form</li>
                        <li class="breadcrumb-item"><a
                                href="<?php echo e(admin_url('legal-register/legal-register-form/list')); ?>">Legal Register Form
                                List</a></li>
                        <li class="breadcrumb-item active">Legal Register Form View</li>
                    </ol>
                </nav>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card mainCard">
                        <div class="card-header d-lg-flex align-items-center gap-3">
                            <h5 class="card-title">Legal Register Form View</h5>
                            <div class="ms-auto">
                                <?php if (isset($component)) { $__componentOriginalac7f69088198ba705a69e62a8d0c30a0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalac7f69088198ba705a69e62a8d0c30a0 = $attributes; } ?>
<?php $component = App\View\Components\ButtonBack::resolve(['href' => ''.e(admin_url('legal-register/legal-register-form/list/' . encryptId($legalregister->legal_register_act_id))).''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                        <div class="card-body">
                            <div class="p-4 border rounded">
                                <div class="row g-3">

                                    <div class="col-md-4">
                                        <div class="form-group form-input">
                                            <label for="act_form_auto_id" class="form-label">Legal Act Auto Id</label>
                                            <p><?php echo e($legalregister->act_form_auto_id); ?></p>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group form-input">
                                            <label for="part" class="form-label">Part</label>
                                            <p><?php echo e($legalregister->part); ?></p>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group form-input">
                                            <label for="section" class="form-label">Section</label>
                                            <p><?php echo e($legalregister->section); ?></p>
                                        </div>
                                    </div>


                                    <div class="col-md-12">
                                        <div class="form-group form-input">
                                            <label for="summery_item" class="form-label">Summary Item</label>
                                            <p><?php echo e($legalregister->summery_item); ?></p>
                                        </div>
                                    </div>

                                    <div class="col-md-4 mb-3 form-input">
                                        <label for="department" class="form-label">Business Unit</label>
                                        <p><?php echo e(getBusinessname($legalregister->main_bu_id)); ?></p>
                                    </div>

                                    <?php
                                        $buName = getBusinessname($legalregister->main_bu_id);
                                    ?>

                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($buName === 'Rapid Rail'): ?>
                                        <div class="col-md-4 mb-3 form-input">
                                            <label for="department" class="form-label">Line</label>
                                            <p><?php echo e(getLineNamebyId($legalregister->main_line_id)); ?></p>
                                        </div>
                                    <?php elseif($buName !== 'PMB'): ?>
                                        <div class="col-md-4 mb-3 form-input">
                                            <label for="department" class="form-label">Location</label>
                                            <p><?php echo e(getLocationName($legalregister->main_location_id)); ?></p>
                                        </div>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                    <div class="col-md-4 mb-3 form-input">
                                        <label for="department" class="form-label">Application</label>
                                        <p><?php echo e(getApplicationName($legalregister->department)); ?></p>
                                    </div>


                                    <div class="col-md-4">
                                        <div class="form-group form-input">
                                            <label class="form-label">Compliance</label>
                                            <p><?php echo e(DisplayCompliance($legalregister->compliances)); ?></p>
                                        </div>
                                    </div>

                                    <div class="mb-3 col-md-4 form-input">
                                        <label class="form-label view_label"><?php echo e(__('common.created_by')); ?></label>
                                        <div class="view_data">
                                            <p> <?php echo e(getusername($legalregister->created_by)); ?></p>
                                        </div>
                                    </div>

                                    <div class="mb-3 col-md-4 form-input">
                                        <label class="form-label view_label"><?php echo e(__('common.created_date')); ?></label>
                                        <div class="view_data">
                                            <p><?php echo e(displayDateformat($legalregister->created_at)); ?></p>
                                        </div>
                                    </div>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($legalregister->updated_by != null && $legalregister->updated_by != ''): ?>
                                        <div class="mb-3 col-md-4 form-input">
                                            <label class="form-label view_label">Updated By</label>
                                            <div class="view_data">
                                                <p><?php echo e(getusername($legalregister->updated_by)); ?></p>
                                            </div>
                                        </div>

                                        <div class="mb-3 col-md-4 form-input">
                                            <label class="form-label view_label">Updated At</label>
                                            <div class="view_data">
                                                <p><?php echo e(displayDateformat($legalregister->updated_at)); ?></p>
                                            </div>
                                        </div>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($legalregister->compliances == 2): ?>

                                        <div class="p-4 border rounded" style="margin-bottom:15px;">
                                            <div class="row g-3">
                                                <div class="container-bg">

                                                    <h5>Compliance Details</h5>
                                                </div>

                                                <div class="">
                                                    <div class="row">

                                                        <div class="col-md-4 mb-3 form-input">
                                                            <label for="bu" class="form-label">Business
                                                                Unit</label>
                                                            <p><?php echo e(getBusinessname($legalregister->bu)); ?></p>
                                                        </div>

                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($legalregister->bu == 1 || $legalregister->bu == 'Rapid Rail'): ?>
                                                            <div class="col-md-4 mb-3 form-input">
                                                                <label for="line" class="form-label">Line</label>
                                                                <p><?php echo e(getLineNamebyId($legalregister->line_id)); ?></p>
                                                            </div>

                                                            <div class="col-md-4 mb-3 form-input">
                                                                <label for="type" class="form-label">Type</label>
                                                                <p><?php echo e(getTypeNamebyId($legalregister->type_id)); ?></p>
                                                            </div>

                                                            <div class="col-md-4 mb-3 form-input">
                                                                <label for="sub_location" class="form-label">Sub
                                                                    Location</label>
                                                                <p><?php echo e(getSubLocationName($legalregister->sub_location_id)); ?>

                                                                </p>
                                                            </div>
                                                        <?php else: ?>
                                                            <div class="col-md-4 mb-3 form-input">
                                                                <label for="location" class="form-label">Location</label>
                                                                <p><?php echo e(getLocationName($legalregister->location_id)); ?>

                                                                </p>
                                                            </div>
                                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>


                                                        <div class="col-md-4 mb-3 form-input">
                                                            <label for="send_to_department"
                                                                class="form-label">Department</label>
                                                            <p><?php echo e(getDepartmentName($legalregister->send_to_department)); ?>

                                                            </p>
                                                        </div>

                                                        <div class="col-md-4">
                                                            <div class="form-group form-input">
                                                                <label class="form-label">Non Conformance</label>
                                                                <p><?php echo e(getNonConformanceName($legalregister->non_conformance)); ?>

                                                                </p>
                                                            </div>
                                                        </div>

                                                        <div class="col-md-4">
                                                            <div class="form-group form-input">
                                                                <label class="form-label">Remark</label>
                                                                <p><?php echo e($legalregister->remark); ?></p>
                                                            </div>
                                                        </div>

                                                        <div class="col-md-4 form-input">
                                                            <label for="issued_by_id" class="form-label">Issued
                                                                By</label>
                                                            <p><?php echo e(getusername($legalregister->issued_by_id)); ?></p>
                                                        </div>

                                                        <div class="col-md-4 form-input">
                                                            <label for="issue_date" class="form-label">Issue
                                                                Date</label>
                                                            <p><?php echo e(displaydateformat($legalregister->issue_date)); ?></p>
                                                        </div>

                                                        <div class="col-md-4 form-input">
                                                            <label for="targeted_date" class="form-label">Targeted
                                                                Date</label>
                                                            <p><?php echo e(displaydateformat($legalregister->targeted_date)); ?>

                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                    <div class="p-4 border rounded" style="margin-bottom:15px;">
                                        <div class="row g-3">
                                            <div class="container-bg">
                                                <h5>Evidence Upload</h5>
                                            </div>
                                            <strong>Evidence Upload</strong>
                                            <div class="row">
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $legalregisterUploads; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $upload): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                    <div class="col-md-3 mb-3 mt-2 d-flex flex-column">

                                                        <a href="<?php echo e(asset('storage/uploads/legal_register/' . $upload->file_name)); ?>"
                                                            target="_blank"
                                                            class="file-link btn btn-primary"><?php echo e($upload->file_original_name); ?></a>

                                                    </div>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                            </div>

                                            <div class="col-md-12">
                                                <div class="form-group form-input">
                                                    <label for="remarks" class="form-label">Remarks</label>
                                                    <p><?php echo e($legalregister->remarks); ?></p>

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
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\admin\legal_register\legal_form\view.blade.php ENDPATH**/ ?>