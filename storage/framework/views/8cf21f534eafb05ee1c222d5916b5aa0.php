<?php $__env->startSection('title', 'Safety Briefing Material View'); ?>
<?php $__env->startSection('pageurl', admin_url('learning-management/learning-form/contractor-registration-company/view')); ?>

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
                            <li class="breadcrumb-item" aria-current="page">Learning Management</li>
                            <li class="breadcrumb-item" aria-current="page">Learning Form </li>
                            <li class="breadcrumb-item active" aria-current="page">Contractor Registration Company View</li>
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
                                            <h5 class="card-title">Contractor Registration Company View</h5>
                                        </div>
                                        <div class="ms-auto">


                                            <?php if (isset($component)) { $__componentOriginalac7f69088198ba705a69e62a8d0c30a0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalac7f69088198ba705a69e62a8d0c30a0 = $attributes; } ?>
<?php $component = App\View\Components\ButtonBack::resolve(['href' => ''.e(admin_url('learning-management/learning-form/contractor-registration-company/list')).''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                                <form id="safety_brief_material_edit" novalidate method="POST"
                                    action="<?php echo e(admin_url('learning-management/learning-form/contractor-registration-company/edit/submit')); ?>"
                                    enctype="multipart/form-data">
                                    <?php echo csrf_field(); ?>
                                    <input type="hidden" name="id"
                                        value="<?php echo e(encryptId($contractorRegistration->id)); ?>">
                                    <div class="p-4 border rounded">
                                        <div class="row g-3">

                                            <div class="col-md-4 form-input">
                                                <label for="ssm_number" class="form-label ">SSM Number</label>
                                                <p><?php echo e($contractorRegistration->ssm_number); ?></p>
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="company_name" class="form-label ">Company Name</label>
                                                <p><?php echo e($contractorRegistration->company_name); ?></p>
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="pic_name" class="form-label ">PIC First Name</label>
                                                <p><?php echo e($contractorRegistration->pic_first_name); ?></p>
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="pic_name" class="form-label ">PIC Last Name</label>
                                                <p><?php echo e($contractorRegistration->pic_last_name); ?></p>
                                            </div>


                                            <div class="col-md-4 form-input">
                                                <label for="email_id" class="form-label ">Email ID</label>
                                                <p><?php echo e($contractorRegistration->email_id); ?></p>
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="phone_number" class="form-label ">Phone Number</label>
                                                <p><?php echo e($contractorRegistration->phone_number); ?></p>
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="pdf_document" class="form-label d-block">Attachment</label>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($contractorRegistrationDocumentUploads->file_path)): ?>
                                                    <a href="<?php echo e(asset('storage/' . $contractorRegistrationDocumentUploads->file_path)); ?>"
                                                        target="_blank" id="existing-file">
                                                        <?php echo e($contractorRegistrationDocumentUploads->file_original_name); ?>

                                                    </a>
                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            </div>

                                            <div class="mb-3 col-md-4 form-input">
                                                <label class="form-label view_label"><?php echo e(__('common.created_by')); ?></label>
                                                <div class="view_data">
                                                    <p> <?php echo e(getusername($contractorRegistration->created_by)); ?></p>
                                                </div>
                                            </div>
                                            <div class=" mb-3 col-md-4 form-input">
                                                <label
                                                    class="form-label view_label"><?php echo e(__('common.created_date')); ?></label>
                                                <div class="view_data">
                                                    <p><?php echo e(displayDateformat($contractorRegistration->created_at)); ?></p>
                                                </div>
                                            </div>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($contractorRegistration->updated_by != null && $contractorRegistration->updated_by != ''): ?>
                                                <div class="mb-3 col-md-4 form-input">
                                                    <label class="form-label view_label">Updated By</label>
                                                    <div class="view_data">

                                                        <p><?php echo e(getusername($contractorRegistration->updated_by)); ?></p>
                                                    </div>

                                                </div>
                                                <div class="mb-3 col-md-4 form-input">
                                                    <label class="form-label view_label">Updated At</label>
                                                    <div class="view_data">

                                                        <p><?php echo e(displayDateformat($contractorRegistration->updated_at)); ?></p>
                                                    </div>

                                                </div>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            <div class=" mb-3 col-md-4 form-input">
                                                <label class="form-label view_label"><?php echo e(__('common.status')); ?></label>
                                                <div class="view_data">
                                                    <p><?php echo getActiveStatus($contractorRegistration->status); ?></p>
                                                </div>
                                            </div>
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

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\admin\learning_management\learning_form\contractor_registration\view.blade.php ENDPATH**/ ?>