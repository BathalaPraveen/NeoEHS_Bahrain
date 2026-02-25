<?php $__env->startSection('title', 'Contractor view'); ?>
<?php $__env->startSection('pageurl', admin_url('contractor/list')); ?>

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
                        <li class="breadcrumb-item">Contractor Management</li>
                        <li class="breadcrumb-item"><a href="<?php echo e(admin_url('contractor/list')); ?>"
                                class="">Contractor</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Contractor view</li>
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
                                        <h5 class="card-title">Contractor view</h5>
                                    </div>
                                    <div class="ms-auto">

                                        <?php if (isset($component)) { $__componentOriginalac7f69088198ba705a69e62a8d0c30a0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalac7f69088198ba705a69e62a8d0c30a0 = $attributes; } ?>
<?php $component = App\View\Components\ButtonBack::resolve(['href' => ''.e(admin_url('contractor/list')).''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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

                            <div class="row">
                                <div class="col-12">
                                    <div class="card p-3">
                                        <div class="card-header m-0 "
                                            style="background: #203669 !important;padding:10px;color:#ffffff;"><b>Basic
                                                Details</b></div>
                                        <div class="card-body p-0">
                                            <table class="table table-bordered" style="width: 100%; margin-bottom: 0;">
                                                <tbody>
                                                    <tr>
                                                        <td style="width: 20%;"><b>Contractor ID</b></td>
                                                        <td style="width: 5%; text-align: center;">:</td>
                                                        <td style="width: 25%;"><?php echo e($contractor->cont_id ?? '-'); ?></td>
                                                        <td style="width: 20%;"><b>Contractor Name</b></td>
                                                        <td style="width: 5%; text-align: center;">:</td>
                                                        <td style="width: 25%;"><?php echo e($contractor->cont_name ?? '-'); ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Gender</b></td>
                                                        <td style="text-align: center;">:</td>
                                                        <td><?php echo e($contractor->cont_gender ?? '-'); ?></td>
                                                        <td><b><?php echo e(__('common.dob')); ?></b></td>
                                                        <td style="text-align: center;">:</td>
                                                        <td><?php echo e(Displaydateformat($contractor->cont_dob) ?? '-'); ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Email ID</b></td>
                                                        <td style="text-align: center;">:</td>
                                                        <td><?php echo e($contractor->cont_email_id ?? '-'); ?></td>
                                                        <td><b>Phone Number</b></td>
                                                        <td style="text-align: center;">:</td>
                                                        <td><?php echo e($contractor->cont_phone_no ?? '-'); ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Company Specialization</b></td>
                                                        <td style="text-align: center;">:</td>
                                                        <td><?php echo e($contractor->cont_special ?? '-'); ?></td>
                                                        <td><b>Designation</b></td>
                                                        <td style="text-align: center;">:</td>
                                                        <td><?php echo e($contractor->cont_designation ?? '-'); ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Contractor ID Type</b></td>
                                                        <td style="text-align: center;">:</td>
                                                        <td><?php echo e($contractor->cont_id_type ?? '-'); ?></td>
                                                        <td><b>NRIC/Passport No</b></td>
                                                        <td style="text-align: center;">:</td>
                                                        <td><?php echo e($contractor->cont_id_number ?? '-'); ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Address</b></td>
                                                        <td style="text-align: center;">:</td>
                                                        <td><?php echo e($contractor->cont_address ?? '-'); ?></td>
                                                        <td><b>City</b></td>
                                                        <td style="text-align: center;">:</td>
                                                        <td><?php echo e($contractor->cont_city ?? '-'); ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Country</b></td>
                                                        <td style="text-align: center;">:</td>
                                                        <td><?php echo e($contractor->cont_country ?? '-'); ?></td>
                                                        <td><b>Postal Code</b></td>
                                                        <td style="text-align: center;">:</td>
                                                        <td><?php echo e($contractor->cont_postal_code ?? '-'); ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td style="width: 20%; text-align: left;"><b>Nationality</b></td>
                                                        <td style="width: 5%; text-align: center;">:</td>
                                                        <td style="width: 25%; text-align: left;" colspan="4">
                                                            <?php echo e($contractor->cont_nationality ?? '-'); ?>

                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="card p-3">
                                            <div class="card-header m-0 "
                                                style="background: #203669 !important;padding:10px;color:#ffffff;">
                                                <b>Location Details</b>
                                            </div>
                                            <div class="card-body p-0">
                                                <table class="table table-bordered"
                                                    style="width: 100%; margin-bottom: 0;">
                                                    <tbody>
                                                        <tr>
                                                            <td style="width: 20%;"><b><?php echo e(__('common.company_name')); ?></b></td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td style="width: 25%;"><?php echo e($contractor->company_name ?? '-'); ?></td>
                                                            <td style="width: 20%;"><b><?php echo e(__('common.loc_name')); ?></b></td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td style="width: 25%;"><?php echo e($contractor->location_name ?? '-'); ?></td>
                                                        </tr>
                                                        <tr>
                                                            <td><b><?php echo e(__('common.unit_name')); ?></b></td>
                                                            <td style="text-align: center;">:</td>
                                                            <td><?php echo e($contractor->unit_name ?? '-'); ?></td>
                                                            <td><b><?php echo e(__('common.dept_name')); ?></b></td>
                                                            <td style="text-align: center;">:</td>
                                                            <td><?php echo e($contractor->department_name ?? '-'); ?></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="card p-3">
                                                <div class="card-header m-0 "
                                                    style="background: #203669 !important;padding:10px;color:#ffffff;">
                                                    <b>Competency Details</b>
                                                </div>
                                                <div class="card-body p-0">
                                                    <table class="table table-bordered"
                                                        style="width: 100%; margin-bottom: 0;">
                                                        <tbody>
                                                            <tr>
                                                                <td style="width: 20%;"><b>Competency Certificate
                                                                        Name</b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%;"><?php echo e($competencyCertificates->first()->cert_name ?? '-'); ?></td>
                                                                <td style="width: 20%;"><b>Start Date</b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%;"><?php echo e(Displaydateformat($competencyCertificates->first()->cert_start_date)
                                                                    ?? '-'); ?></td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;"><b>End Date</b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td><?php echo e(Displaydateformat($competencyCertificates->first()->cert_end_date)
                                                                    ?? '-'); ?></td>
                                                                <td style="width: 20%; text-align: left;"><b>Competency Certificate</b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td><?php echo e(isset($competencyCertificates) ?
                                                                    ($competencyCertificates->first()->cert_status ==
                                                                    'Y' ? 'Competent' : 'Not Competent') : '-'); ?></td>
                                                            </tr>
                                                            <tr class="last-row">
                                                                <td style="width: 20%; text-align: left;"><b>Competency
                                                                        Certificate</b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;" colspan="4">
                                                                    <div class="fileinput-preview img-thumbnail"
                                                                        style="width: 200px; height: 150px; text-align: center;">
                                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($competencyCertificates) &&
                                                                        $competencyCertificates->first()->cert_path): ?>
                                                                        <img src="<?php echo e(asset($competencyCertificates->first()->cert_path)); ?>"
                                                                            alt="Competency Certificate"
                                                                            style="max-width:100%; max-height:100%; border-radius:5px;" />


                                                                        <?php else: ?>
                                                                        <img src="<?php echo e(asset('public/assets/images/photo.png')); ?>"
                                                                            alt="No file selected"
                                                                            style="max-width: 100%; max-height: 100%; border-radius: 5px;" />
                                                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="card p-3">
                                                    <div class="card-header m-0 "
                                                        style="background: #203669 !important;padding:10px;color:#ffffff;">
                                                        <b>Other Competency Details</b>
                                                    </div>
                                                    <div class="card-body p-0">
                                                        <table class="table table-bordered"
                                                            style="width: 100%; margin-bottom: 0;">
                                                            <thead style="background: #f1f1f1;">
                                                                <tr>
                                                                    <th style="width: 25%;">Competency Certificate Name
                                                                    </th>
                                                                    <th style="width: 15%;">Start Date</th>
                                                                    <th style="width: 15%;">End Date</th>
                                                                    <th style="width: 35%;">Competency Certificate</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $otherCertificates; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $certificate): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                <tr>
                                                                    <td><?php echo e($certificate->cert_name ?? '-'); ?></td>
                                                                    <td><?php echo e(Displaydateformat($certificate->cert_start_date)
                                                                        ?? '-'); ?></td>
                                                                    <td><?php echo e(Displaydateformat($certificate->cert_end_date)
                                                                        ?? '-'); ?></td>
                                                                    <td>
                                                                        <div class="fileinput-preview img-thumbnail"
                                                                            style="width: 200px; height: 150px; text-align: center;">
                                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($certificate) &&
                                                                            $certificate->cert_path): ?>
                                                                            <img src="<?php echo e(asset($certificate->cert_path)); ?>"
                                                                                alt="Competency Certificate"
                                                                                style="max-width: 100%; max-height: 100%; border-radius: 5px;" />
                                                                            <?php else: ?>
                                                                            <img src="<?php echo e(asset('public/assets/images/photo.png')); ?>"
                                                                                alt="No file selected"
                                                                                style="max-width: 100%; max-height: 100%; border-radius: 5px;" />
                                                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                            </tbody>
                                                        </table>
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
    </div>
    <!--end row-->
</div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('script'); ?>
<script type="text/javascript"></script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\contractor\view.blade.php ENDPATH**/ ?>