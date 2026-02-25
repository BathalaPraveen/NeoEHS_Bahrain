<?php $__env->startSection('pdf'); ?>

<?php $__env->startSection('content'); ?>
    <div class="main-content app-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col">
                    <div class="card mainCard">
                        <div class="card border-top border-0 border-4 border-primary">
                            <div class="card-body">
                                <div class="card-header">
                                    <div class="d-lg-flex align-items-center gap-3">
                                        <div class="position-relative">
                                            <h5 class="card-title">Contractor Registration Company Pdf</h5>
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
                                                <label for="ssm_number" class="form-label require">SSM Number</label>
                                                <p><?php echo e($contractorRegistration->ssm_number); ?></p>
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="company_name" class="form-label require">Company Name</label>
                                                <p><?php echo e($contractorRegistration->company_name); ?></p>
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="pic_name" class="form-label require">PIC First Name</label>
                                                <p><?php echo e($contractorRegistration->pic_first_name); ?></p>
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="pic_name" class="form-label require">PIC Last Name</label>
                                                <p><?php echo e($contractorRegistration->pic_last_name); ?></p>
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="email_id" class="form-label require">Email ID</label>
                                                <p><?php echo e($contractorRegistration->email_id); ?></p>
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label for="phone_number" class="form-label require">Phone Number</label>
                                                <p><?php echo e($contractorRegistration->phone_number); ?></p>
                                            </div>

                                            <div class="col-md-12 form-input">
                                                <label for="pdf_document" class="form-label d-block">Attachment</label>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($contractorRegistrationDocumentUploads->file_path)): ?>
                                                    <p>
                                                        <a href="<?php echo e(asset('storage/' . $contractorRegistrationDocumentUploads->file_path)); ?>"
                                                            target="_blank" id="existing-file">
                                                            <?php echo e($contractorRegistrationDocumentUploads->file_original_name); ?>

                                                        </a>
                                                    </p>

                                                    <div class="mt-2">
                                                        <iframe
                                                            src="<?php echo e(asset('storage/' . $contractorRegistrationDocumentUploads->file_path)); ?>"
                                                            width="100%" height="600px"
                                                            style="border:1px solid #ccc;"></iframe>
                                                    </div>
                                                <?php else: ?>
                                                    <p>No document uploaded.</p>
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
            <!--end row-->
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.pdf-layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\admin\learning_management\learning_form\contractor_registration\contractor-pdf.blade.php ENDPATH**/ ?>