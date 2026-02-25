<?php $__env->startSection('title', 'Act Master View'); ?>
<?php $__env->startSection('pageurl', admin_url('legal-register/masters/act-master/view')); ?>

<?php $__env->startSection('style'); ?>
    <style>
        .require::after {
            content: ' *';
            color: red;
        }
    </style>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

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
                            <li class="breadcrumb-item" aria-current="page">Legal Register</li>
                            <li class="breadcrumb-item" aria-current="page">Act Master</li>
                            <li class="breadcrumb-item active" aria-current="page">Act Master View</li>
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
                                            <h5 class="card-title">Act Master View</h5>
                                        </div>
                                        <div class="ms-auto">
                                            
                                            <?php if (isset($component)) { $__componentOriginalac7f69088198ba705a69e62a8d0c30a0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalac7f69088198ba705a69e62a8d0c30a0 = $attributes; } ?>
<?php $component = App\View\Components\ButtonBack::resolve(['href' => ''.e(admin_url('legal-register/masters/act-master/list')).''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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


                                <div class="p-4 border rounded">
                                    <div class="container-bg">
                                        <h5>Act Master Detail</h5>
                                    </div>
                                    <div class="row g-3">
                                        <div class=" mb-3 col-md-4 form-input">
                                            <label for="" class="form-label font-weight-bold">Act ID</label>
                                            <div class="view_data">
                                                <p><?php echo e($actmaster->act_id); ?></p>
                                            </div>
                                        </div>

                                        <div class=" mb-3 col-md-4 form-input">
                                            <label for="" class="form-label font-weight-bold">Act Name</label>
                                            <div class="view_data">
                                                <p><?php echo e($actmaster->act_name); ?></p>
                                            </div>
                                        </div>
                                        <div class="mb-3 col-md-12 form-input">
                                            <label for="" class="form-label font-weight-bold">Description</label>
                                            <div class="view_data">
                                                <p><?php echo e($actmaster->description); ?></p>
                                            </div>
                                        </div>
                                        <div class="mb-3 col-md-4 form-input">
                                            <label class="form-label view_label"><?php echo e(__('common.created_by')); ?></label>
                                            <div class="view_data">
                                                <p> <?php echo e(getusername($actmaster->created_by)); ?></p>
                                            </div>
                                        </div>
                                        <div class="mb-3 col-md-4 form-input">
                                            <label class="form-label view_label"><?php echo e(__('common.created_date')); ?></label>
                                            <div class="view_data">
                                                <p><?php echo e(displayDateformat($actmaster->created_at)); ?></p>
                                            </div>
                                        </div>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($actmaster->updated_by != null && $actmaster->updated_by != ''): ?>
                                            <div class="mb-3 col-md-4 form-input">
                                                <label class="form-label view_label">Updated By</label>

                                                <div class="view_data">
                                                    <p><?php echo e(getusername($actmaster->updated_by)); ?></p>
                                                </div>
                                            </div>
                                            <div class="mb-3 col-md-4 form-input">
                                                <label class="form-label view_label">Updated At</label>
                                                <div class="view_data">
                                                    <p><?php echo e(displayDateformat($actmaster->updated_at)); ?></p>
                                                </div>
                                            </div>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        <div class="mb-3 col-md-4 form-input">
                                            <label class="form-label view_label"><?php echo e(__('common.status')); ?></label>
                                            <div class="view_data">
                                                <p><?php echo getActiveStatus($actmaster->status); ?></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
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
    <script type="text/javascript"></script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\admin\legal_register\act_master\view.blade.php ENDPATH**/ ?>