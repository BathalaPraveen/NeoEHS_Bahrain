<?php $__env->startSection('title', 'View Observation'); ?>
<?php $__env->startSection('pageurl', admin_url('observation/view')); ?>

<?php $__env->startSection('content'); ?>

<?php $__env->startPush('style'); ?>
<style>
    .container-bg {
        background-color: #c8dcf0;
        padding: 12px 15px;
        border-radius: 5px;
        margin-bottom: 20px;
        border-left: 4px solid #203669;
    }

    .container-bg h5 {
        margin: 0;
        color: #203669;
        font-weight: 600;
    }

    .view-data-card {
        border: 1px solid #dee2e6;
        border-radius: 8px;
        margin-bottom: 20px;
        overflow: hidden;
    }

    .view-data-header {
        background: #203669;
        color: white;
        padding: 12px 20px;
        font-weight: 600;
    }

    .view-data-body {
        padding: 20px;
    }

    .form-input {
        margin-bottom: 15px;
    }

    .form-input label {
        font-weight: 500;
        color: #495057;
        margin-bottom: 5px;
        display: block;
    }

    .form-input .view-data {
        padding: 8px 12px;
        background-color: #f8f9fa;
        border-radius: 4px;
        border: 1px solid #e9ecef;
        min-height: 38px;
        display: flex;
        align-items: center;
    }

    .image-gallery {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
        margin-top: 10px;
    }

    .image-thumbnail {
        width: 200px;
        height: 150px;
        border: 1px solid #dee2e6;
        border-radius: 5px;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .image-thumbnail img {
        max-width: 100%;
        max-height: 100%;
        object-fit: cover;
    }

    .badge {
        padding: 5px 10px;
        border-radius: 4px;
        font-size: 12px;
        font-weight: 500;
    }

    .table-responsive {
        margin-top: 10px;
    }

    .table-bordered {
        border: 1px solid #dee2e6;
    }

    .table-bordered th,
    .table-bordered td {
        border: 1px solid #dee2e6;
        padding: 10px;
        vertical-align: middle;
    }

    .btn-submit-section {
        background: #f8f9fa;
        padding: 20px;
        border-top: 1px solid #dee2e6;
        text-align: right;
        margin-top: 20px;
    }

    .log-section {
        background-color: #f8f9fa;
        padding: 15px;
        border-radius: 5px;
        margin-bottom: 15px;
    }

    .log-section:not(:first-child) {
        margin-top: 20px;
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
                        <li class="breadcrumb-item" aria-current="page">Observation Management</li>
                        <li class="breadcrumb-item active" aria-current="page">Observation View</li>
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
                                        <h5 class="card-title">Observation View</h5>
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

                            <?php
                            $obsPermission=PERMIS;
                            $url = '';
                            if (isset($observationData)) {
                            if ($observationData->obs_app_status == 1 ||
                            $observationData->obs_app_status == 8 ) {
                            $url = 'observation/add/saveStatus';
                            } elseif (
                            $observationData->obs_app_status == 4 ||
                            $observationData->obs_app_status == 7
                            ) {
                            $url = 'observation/add/action';
                            } elseif ($observationData->obs_app_status == 3) {
                            $url = 'observation/add/action';
                            } elseif (
                            $observationData->obs_app_status == 5 ||
                            $observationData->obs_app_status == 10
                            ) {
                            $url = 'observation/add/saveApproveDetails';
                            } elseif ($observationData->obs_app_status == 9) {
                            $url = 'observation/add/saveFinalApproveDetails';
                            }
                            }
                            ?>
                            <form method="POST" id="observationView" action="<?php echo e(admin_url($url)); ?>" enctype="multipart/form-data">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" id="obs_auto_id" name="obs_auto_id" value="<?php echo e($observationData->obs_auto_id); ?>">
                                <input type="hidden" id="obs_reporter_id" name="obs_reporter_id" value="<?php echo e($observationData->obs_reporter_id); ?>">

                                <!-- Basic Details Section -->
                                <div class="p-4 border rounded" style="margin-bottom:20px;">
                                    <div class="container-bg" style="background:#203669;padding:10px;">
                                        <h5 style="color:#fff;">Basic Details</h5>
                                    </div>
                                    <div class="row g-3">
                                        <div class="col-md-4 form-input">
                                            <label class="form-label">Observation ID</label>
                                            <div class="view-data"><?php echo e($observationData->obs_id); ?></div>
                                        </div>
                                        <div class="col-md-4 form-input">
                                            <label class="form-label">Reporter Name</label>
                                            <div class="view-data"><?php echo e(getUsername($observationData->obs_reporter_id)); ?></div>
                                            <input type="hidden" id="supperviser_reporter_id" name="supperviser_reporter_id" value="<?php echo e(Auth::user()->id); ?>">
                                            <input type="hidden" id="supperviser_role_id" name="supperviser_role_id" value="<?php echo e(Auth::user()->role); ?>">
                                            <input type="hidden" id="supperviser_desig_id" name="supperviser_desig_id" value="<?php echo e(Auth::user()->designation_id); ?>">
                                        </div>
                                        <div class="col-md-4 form-input">
                                            <label class="form-label">Reporter's Designation</label>
                                            <div class="view-data"><?php echo e(getUserdesignation($observationData->obs_reporter_desg_id)); ?></div>
                                        </div>
                                        <div class="col-md-4 form-input">
                                            <label class="form-label">Reported Date and Time</label>
                                            <div class="view-data"><?php echo e(Displaydatetimeformat($observationData->obs_report_datetime)); ?></div>
                                        </div>
                                        <div class="col-md-4 form-input">
                                            <label class="form-label">Company Name</label>
                                            <div class="view-data"><?php echo e(getCompanyname(isset($observationData->obs_comp_id) ? $observationData->obs_comp_id : '-')); ?></div>
                                        </div>
                                        <div class="col-md-4 form-input">
                                            <label class="form-label">Location</label>
                                            <div class="view-data"><?php echo e(getLocationname(isset($observationData->obs_area_id) ? $observationData->obs_area_id : '-')); ?></div>
                                        </div>
                                        <div class="col-md-4 form-input">
                                            <label class="form-label">Unit Name</label>
                                            <div class="view-data"><?php echo e(getUnitname(isset($observationData->obs_building_id) ? $observationData->obs_building_id : '-')); ?></div>
                                        </div>
                                        <div class="col-md-4 form-input">
                                            <label class="form-label">Department</label>
                                            <div class="view-data"><?php echo e(getDepartment(isset($observationData->obs_dept_id) ? $observationData->obs_dept_id : '-')); ?></div>
                                        </div>
                                        <div class="col-md-4 form-input">
                                            <label class="form-label">Project</label>
                                            <div class="view-data"><?php echo e(getProjectname(isset($observationData->obs_project_id) ? $observationData->obs_project_id : '-')); ?></div>
                                        </div>
                                        <div class="col-md-4 form-input">
                                            <label class="form-label">Observation Type</label>
                                            <div class="view-data"><?php echo e($observationtype); ?></div>
                                        </div>
                                        <div class="col-md-4 form-input">
                                            <label class="form-label">Date of Observation</label>
                                            <div class="view-data"><?php echo e($observationData->obs_date ? Displaydateformat($observationData->obs_date) : ''); ?></div>
                                        </div>
                                        <div class="col-md-4 form-input">
                                            <label class="form-label">Risk Rating</label>
                                            <div class="view-data"><?php echo e($risk_rating); ?></div>
                                        </div>
                                        <div class="col-md-12 form-input">
                                            <label class="form-label">Observation Description</label>
                                            <div class="view-data" style="min-height: 100px;"><?php echo $observationData->obs_desc; ?></div>
                                        </div>
                                    </div>

                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($image->isNotEmpty()): ?>
                                    <div class="mt-4">
                                        <label class="form-label">Uploaded Images</label>
                                        <div class="image-gallery">
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $image; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $images): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                            <div class="image-thumbnail">
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($images->obs_file_path)): ?>
                                                <?php
                                                $fileFullpath = asset('/' . $images->obs_file_path);
                                                $extension = strtolower($images->obs_file_ext);
                                                ?>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(in_array($extension, ['jpg','jpeg','png','gif','webp'])): ?>
                                                <a data-fancybox="gallery" href="<?php echo e($fileFullpath); ?>">
                                                    <img src="<?php echo e($fileFullpath); ?>" alt="Observation Image" />
                                                </a>
                                                
                                                <?php elseif($extension === 'pdf'): ?>
                                                <a href="<?php echo e($fileFullpath); ?>" target="_blank">
                                                    <img src="<?php echo e(asset('assets/images/pdf-icon.png')); ?>"
                                                        width="80">
                                                    <p class="mt-2 mb-0">View PDF</p>
                                                </a>

                                                
                                                <?php elseif(in_array($extension, ['doc','docx','xls','xlsx','csv'])): ?>
                                                <a href="<?php echo e($fileFullpath); ?>" target="_blank">
                                                    <img src="<?php echo e(asset('assets/images/doc-icon.png')); ?>"
                                                        width="80">
                                                    <p class="mt-2 mb-0">Download File</p>
                                                </a>

                                                
                                                <?php else: ?>
                                                <img src="<?php echo e(asset('assets/images/file-icon.png')); ?>"
                                                    width="80">
                                                <p class="mt-2 mb-0">Unknown File</p>
                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                <?php else: ?>
                                                <img src="<?php echo e(asset('assets/images/photo.png')); ?>" alt="No file selected" />
                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            </div>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                        </div>
                                    </div>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                                <!-- Assign/Re-Assign Log Details Section -->
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($observationData->obs_app_status >= 2): ?>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($obslogstatus->isNotEmpty()): ?>

                                <div class="p-4 border rounded" style="margin-bottom:20px;">
                                <div class="container-bg" style="background:#203669;padding:10px;">
                                        <h5 style="color:#fff;">Assign / Re-Assign Log Details</h5>
                                    </div>
                                    <div class="log-section">
                                        <div class="container-bg" style="background-color: #ffc107; border-left-color: #ff9800;">
                                            <h5>Assign Details</h5>
                                        </div>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $obslogstatus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $obslog): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>

                                        <div class="row g-3">
                                            <div class="col-md-4 form-input">
                                                <label class="form-label">Assigned By</label>
                                                <div class="view-data"><?php echo e(getUsername($obslog->fk_obs_supervisor_login_id)); ?></div>
                                            </div>
                                            <div class="col-md-4 form-input">
                                                <label class="form-label">Assigned Person's Role</label>
                                                <div class="view-data"><?php echo e(getRoleName($obslog->fk_obs_supervisor_role_id)); ?></div>
                                            </div>
                                            <div class="col-md-4 form-input">
                                                <label class="form-label">Assigned Person's Designation</label>
                                                <div class="view-data"><?php echo e(getUserdesignation($obslog->fk_obs_supervisor_des_id)); ?></div>
                                            </div>
                                            <div class="col-md-4 form-input">
                                                <label class="form-label">Assigned Date & Time</label>
                                                <div class="view-data"><?php echo e(Displaydatetimeformat($obslog->created_at)); ?></div>
                                            </div>
                                            <div class="col-md-4 form-input">
                                                <label class="form-label">Assign To</label>
                                                <div class="view-data"><?php echo e(getEmployeename($obslog->fk_new_assigner_id)); ?></div>
                                            </div>
                                            <div class="col-md-4 form-input">
                                                <label class="form-label">Target Date for CA</label>
                                                <div class="view-data"><?php echo e(Displaydateformat($obslog->fk_obs_new_target_date)); ?></div>
                                            </div>
                                            <div class="col-md-12 form-input">
                                                <label class="form-label">Reason for Assign</label>
                                                <div class="view-data"><?php echo $obslog->fk_obs_supervisor_desc; ?></div>
                                            </div>
                                        </div>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                    </div>
                                </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                <!-- Action Taken Log Details Section -->
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($obscastatus->isNotEmpty() && ($observationData->obs_app_status >= 5 || $observationData->obs_app_status == 3 || $observationData->obs_app_status == 8)): ?>
                                <div class="p-4 border rounded" style="margin-bottom:20px;">
                                    <div class="container-bg" style="background:#203669;padding:10px;">
                                        <h5 style="color:#fff;">Action Taken Log Details</h5>
                                    </div>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $obscastatus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                    <div class="log-section">
                                        <div class="row g-3">
                                            <div class="col-md-4 form-input">
                                                <label class="form-label">Assignee Name</label>
                                                <div class="view-data"><?php echo e(getUsername($status->fk_obs_assigner_login_id)); ?></div>
                                            </div>
                                            <div class="col-md-4 form-input">
                                                <label class="form-label">Assignee Role</label>
                                                <div class="view-data"><?php echo e(getRoleName($status->fk_obs_assigner_role_id)); ?></div>
                                            </div>
                                            <div class="col-md-4 form-input">
                                                <label class="form-label">Assignee Designation</label>
                                                <div class="view-data"><?php echo e(getUserdesignation($status->fk_obs_assigner_des_id)); ?></div>
                                            </div>
                                            <div class="col-md-4 form-input">
                                                <label class="form-label">Submitted Date</label>
                                                <div class="view-data"><?php echo e(Displaydateformat($status->fk_obs_ca_datetime)); ?></div>
                                            </div>
                                            <div class="col-md-12 form-input">
                                                <label class="form-label">Description entered by Assignee</label>
                                                <div class="view-data"><?php echo e($status->fk_obs_ca_desc); ?></div>
                                            </div>
                                            <div class="col-md-12 form-input">
                                                <label class="form-label">Uploaded Images</label>
                                                <?php
                                                $filteredImages = $actionimage->where('fk_ca_log_id', $status->ca_log_id);
                                                ?>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($filteredImages->isNotEmpty()): ?>
                                                <div class="image-gallery">
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $filteredImages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $actimg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                    <?php
                                                    $fileFullpath = !empty($actimg->obs_file_path)
                                                    ? asset($actimg->obs_file_path)
                                                    : asset('assets/images/photo.png');
                                                    $extension = strtolower($actimg->obs_file_ext);
                                                    ?>
                                                    <div class="image-thumbnail">
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(in_array($extension, ['jpg','jpeg','png','gif','webp'])): ?>
                                                        <a data-fancybox="gallery" href="<?php echo e($fileFullpath); ?>">
                                                            <img src="<?php echo e($fileFullpath); ?>" alt="Action Image" />
                                                        </a>
                                                        
                                                        <?php elseif($extension === 'pdf'): ?>
                                                        <a href="<?php echo e($fileFullpath); ?>" target="_blank">
                                                            <img src="<?php echo e(asset('assets/images/pdf-icon.png')); ?>"
                                                                width="80">
                                                            <p class="mt-2 mb-0">View PDF</p>
                                                        </a>

                                                        
                                                        <?php elseif(in_array($extension, ['doc','docx','xls','xlsx','csv'])): ?>
                                                        <a href="<?php echo e($fileFullpath); ?>" target="_blank">
                                                            <img src="<?php echo e(asset('assets/images/doc-icon.png')); ?>"
                                                                width="80">
                                                            <p class="mt-2 mb-0">Download File</p>
                                                        </a>

                                                        
                                                        <?php else: ?>
                                                        <img src="<?php echo e(asset('assets/images/file-icon.png')); ?>"
                                                            width="80">
                                                        <p class="mt-2 mb-0">Unknown File</p>
                                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                    </div>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                </div>
                                                <?php else: ?>
                                                <div class="view-data">No images uploaded.</div>
                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                <!-- Status Details Section (For Assigners/Super Admins) -->
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(
                                (in_array((int) $user_type, $obsPermission['view_assigner']) ||
                                in_array((int) $user_type, $obsPermission['view_supadmin'])) &&
                                ($observationData->obs_app_status == 1 || $observationData->obs_app_status == 8)): ?>
                                <div class="p-4 border rounded" style="margin-bottom:20px;">
                                    <div class="container-bg" style="background:#203669;padding:10px;">
                                        <h5 style="color:#fff;">Status Details
                                        </h5>
                                    </div>
                                    <div class="row g-3">
                                        <!-- Hidden status field -->
                                        <div class="col-md-4" style="display:none;">
                                            <label class="form-label">Status <span class="error">*</span></label>
                                            <?php
                                            $disabled = '';
                                            $obs_app_status_data = '';
                                            if ($observationData->obs_app_status != 1) {
                                            if ($observationData->obs_app_status == 8) {
                                            $obs_app_status_data = 4;
                                            } else {
                                            $obs_app_status_data = $obs_app_status_data;
                                            }
                                            $disabled = $obs_app_status_data != 1 ? 'disabled' : '';
                                            }
                                            if ($observationData->obs_type_id == 3) {
                                            $obs_app_status_data = 3;
                                            } else {
                                            $obs_app_status_data = 4;
                                            }
                                            ?>
                                            <select name="obs_app_statusS" id="obs_app_statusS" class="form-control" <?php echo e($disabled); ?>>
                                                <option value="">Select Status</option>
                                                <option value="4" <?php echo e($obs_app_status_data=='4' ? 'selected' : ''); ?>>Accept</option>
                                                <option value="3" <?php echo e($obs_app_status_data=='3' ? 'selected' : ''); ?>>Close</option>
                                                <option value="2" <?php echo e($obs_app_status_data=='2' ? 'selected' : ''); ?>>Irrelevant</option>
                                            </select>
                                            <input type="hidden" name="obs_app_status" value="<?php echo e($observationData->obs_app_status); ?>">
                                            <input type="hidden" id="obs_app_statusS" name="obs_app_statusS" value="<?php echo e($obs_app_status_data); ?>">
                                        </div>

                                        <div class="col-md-4 form-input">
                                            <label class="form-label require">Risk Rating</label>
                                            <select name="obs_risk_id" id="obs_risk_id" class="form-control select2" style="width: 100%">
                                                <option value="">Select Risk</option>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $risk_ratingdropdown; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $id => $risk_level): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                <option value="<?php echo e($id); ?>" <?php if($observationData->obs_risk_id == $id): ?> selected <?php endif; ?>><?php echo e($risk_level); ?></option>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                            </select>
                                            <span class="text-danger cont_company_error" style="font-size: 12px;"></span>
                                        </div>
                                        <div class="col-md-4 form-input">
                                            <label class="form-label require">Assignee</label>
                                            <select name="obs_assigner_id" id="obs_assigner_id" class="form-control select2" style="width: 100%">
                                                <option value="">Select Assignee</option>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $employeeList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                <option value="<?php echo e(encryptId($employee->user_id)); ?>" <?php if($observationData->obs_assigner_id == $employee->user_id): ?> selected <?php endif; ?>><?php echo e($employee->emp_name); ?></option>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                            </select>
                                            <input type="hidden" id="assigner_type_id" name="assigner_type_id" value="<?php echo e($employee->user_role); ?>">
                                            <span class="text-danger cont_company_error" style="font-size: 12px;"></span>
                                        </div>
                                        <div class="col-md-4 form-input">
                                            <label class="form-label">Target Date</label>
                                            <input type="text" id="obs_assigner_target_date" name="obs_assigner_target_date" disabled class="form-control datepicker">
                                            <input type="hidden" name="obs_assigner_target_date" id="obs_assigner_target_date_hidden">
                                        </div>
                                        <div class="col-md-12 form-input">
                                            <label class="form-label require">Remarks</label>
                                            <textarea id="assigner_desc" class="form-control" name='assigner_desc' rows="4" cols="4"></textarea>
                                            <span class="text-danger other_cert_start_date_error" style="font-size: 12px;"></span>
                                        </div>
                                    </div>
                                </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <!-- EPC E&S Manager Approval Log Details -->
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($getObsApproval->isNotEmpty()): ?>
                                <div class="p-4 border rounded" style="margin-bottom:20px;">
                                 <div class="container-bg" style="background:#203669;padding:10px;">
                                        <h5 style="color:#fff;">EPC E&S Manager Approval Log Details</h5>
                                    </div>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $getObsApproval; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $approval): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                    <div class="log-section">
                                        <div class="row g-3">
                                            <div class="col-md-4 form-input">
                                                <label class="form-label">Status</label>
                                                <div class="view-data">
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($approval->approval_type_id == 1): ?>
                                                    <span class="badge bg-success">Approved</span>
                                                    <?php else: ?>
                                                    <span class="badge bg-danger">Rejected</span>
                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                </div>
                                            </div>
                                            <div class="col-md-4 form-input">
                                                <label class="form-label">Approved/Rejected Date & Time</label>
                                                <div class="view-data"><?php echo e(Displaydatetimeformat($approval->approver_report_dt)); ?></div>
                                            </div>
                                            <div class="col-md-4 form-input">
                                                <label class="form-label">Approved/Rejected By</label>
                                                <div class="view-data"><?php echo e(getUsername($approval->approver_login_id)); ?></div>
                                            </div>
                                            <div class="col-md-4 form-input">
                                                <label class="form-label">CA Completed By</label>
                                                <div class="view-data"><?php echo e(getUsername($approval->fk_assigner_login_id)); ?></div>
                                            </div>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($approval->approval_type_id == 2): ?>
                                            <div class="col-md-12 form-input">
                                                <label class="form-label">Rejected for Reason</label>
                                                <div class="view-data"><?php echo e($approval->fk_approver_rej_desc); ?></div>
                                            </div>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($approval->approval_type_id == 1): ?>
                                            <div class="col-md-12 form-input">
                                                <label class="form-label">Approved Reason</label>
                                                <div class="view-data"><?php echo e($approval->fk_approver_app_desc); ?></div>
                                            </div>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        </div>
                                    </div>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                <!-- Action Taken Section (For Assignees) -->
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(
                                (in_array((int) $user_type, $obsPermission['view_ad']) ||
                                in_array((int) $user_type, $obsPermission['view_supadmin']) || ($observationData->obs_assigner_id == $user_id)) &&
                                ($observationData->obs_app_status == 4 || $observationData->obs_app_status == 7)): ?>
                                <div class="p-4 border rounded" style="margin-bottom:20px;">
                                   <div class="container-bg" style="background:#203669;padding:10px;">
                                        <h5 style="color:#fff;">Action Taken</h5>
                                    </div>
                                    <div class="row g-3">
                                        <div class="col-md-12 form-input">
                                            <label class="form-label require">Description</label>
                                            <textarea id="obs_assigner_desc" class="form-control" placeholder="Enter Description" name='obs_assigner_desc' rows="4" cols="4"></textarea>
                                            <span class="text-danger other_cert_start_date_error" style="font-size: 12px;"></span>
                                        </div>
                                        <div class="col-md-12 mt-2">
                                            <span class="btn btn-xs btn-success float-end addMorcerti"><i class="fa fa-plus-square"></i> Add More Images</span>
                                        </div>
                                        <div class="col-md-12 competency-details">
                                            <div class="row">
                                                <div class="col-md-4 mt-2">
                                                    <label class="mb-2">Image Upload</label>
                                                    <div class="form-group form-input">
                                                        <div class="fileinput fileinput-new" data-provides="fileinput">
                                                            <div class="fileinput-preview img-thumbnail" data-trigger="fileinput" style="width: 200px; height: 150px;">
                                                                <img src="<?php echo e(asset('assets/images/photo.png')); ?>" />
                                                            </div>
                                                            <div style="margin-right: 5px;">
                                                                <span class="btn-file" style="display: inline-block;">
                                                                    <span class="btn btn-sm btn-primary fileinput-new">Upload attachment</span>
                                                                    <span class="btn btn-sm btn-warning fileinput-exists">Change</span>
                                                                    <input type="file" name="useeafterfix[]" class="form-control other_competency_certi" accept="image/*,application/pdf">
                                                                </span>
                                                            </div>
                                                        </div>
                                                        <span class="error fileuploaderror"></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                <!-- PC/OE - HSSE Manager Approval Log Details -->
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($observationData->obs_app_status == 3 || $observationData->obs_app_status == 10): ?>
                                <div class="p-4 border rounded" style="margin-bottom:20px;">
                                   <div class="container-bg" style="background:#203669;padding:10px;">
                                        <h5 style="color:#fff;">PC/OE - HSSE Manager Approval Log Details</h5>
                                    </div>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $getObsfinalApproval; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $finalapproval): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                    <div class="log-section">
                                        <div class="row g-3">
                                            <div class="col-md-4 form-input">
                                                <label class="form-label">Status</label>
                                                <div class="view-data">
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($finalapproval->approval_type_id == 3): ?>
                                                    <span class="badge bg-success">Approved</span>
                                                    <?php else: ?>
                                                    <span class="badge bg-danger">Rejected</span>
                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                </div>
                                            </div>
                                            <div class="col-md-4 form-input">
                                                <label class="form-label">Approved/Rejected Date & Time</label>
                                                <div class="view-data"><?php echo e(Displaydatetimeformat($finalapproval->approver_report_dt)); ?></div>
                                            </div>
                                            <div class="col-md-4 form-input">
                                                <label class="form-label">Approved/Rejected By</label>
                                                <div class="view-data"><?php echo e(getUsername($finalapproval->approver_login_id)); ?></div>
                                            </div>
                                            <div class="col-md-4 form-input">
                                                <label class="form-label">CA Completed By</label>
                                                <div class="view-data"><?php echo e(getUsername($finalapproval->fk_assigner_login_id)); ?></div>
                                            </div>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($finalapproval->approval_type_id == 4): ?>
                                            <div class="col-md-12 form-input">
                                                <label class="form-label">Rejected for Reason</label>
                                                <div class="view-data"><?php echo e($finalapproval->fk_approver_rej_desc); ?></div>
                                            </div>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($finalapproval->approval_type_id == 3): ?>
                                            <div class="col-md-12 form-input">
                                                <label class="form-label">Approved Reason</label>
                                                <div class="view-data"><?php echo e($finalapproval->fk_approver_app_desc); ?></div>
                                            </div>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        </div>
                                    </div>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                <!-- PC/OE - HSSE Manager Approve Details -->
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if( (in_array((int) $user_type, $obsPermission['view_supadmin']) || in_array((int) $user_type, $obsPermission['approve_final'])) && ($observationData->obs_app_status == 9)): ?>
                                <div class="p-4 border rounded" style="margin-bottom:20px;">
                                 <div class="container-bg" style="background:#203669;padding:10px;">
                                        <h5 style="color:#fff;">PC/OE - HSSE Manager Approve Details</h5>
                                    </div>

                                    <div class="row g-3">
                                        <div class="col-md-4 form-input">
                                            <label class="form-label">Name</label>
                                            <input type="text" readonly name="so_name" id='so_name' class="form-control" value="<?php echo e(getUsername(Auth::user()->id)); ?>">
                                            <input type="hidden" id="fk_obs_so_login_id" name="fk_obs_so_login_id" value="<?php echo e(Auth::user()->id); ?>">
                                        </div>
                                        <div class="col-md-4 form-input">
                                            <label class="form-label">Designation</label>
                                            <input type="text" readonly name="so_desg_name" id='obs_by_des' class="form-control" value="<?php echo e(getUserdesignation(Auth::user()->desgination_id)); ?>">
                                        </div>
                                        <div class="col-md-4 form-input">
                                            <label class="form-label">Date and Time</label>
                                            <input type="text" id="fk_obs_so_datetime" name="fk_obs_so_datetime" value="<?php echo e(Displaydatetimeformat(now())); ?>" disabled class="form-control datepicker">
                                            <input type="hidden" name="fk_obs_so_datetime" value="<?php echo e(Displaydatetimeformat(now())); ?>" />
                                            <input type="hidden" id="fk_obs_so_role_id" name="fk_obs_so_role_id" value="<?php echo e(Auth::user()->role); ?>">
                                        </div>
                                        <div class="col-md-12 form-input">
                                            <label class="form-label require">Reason</label>
                                            <textarea id="obs_hsse_type_id" class="form-control" name='obs_hsse_type_id' rows="4" cols="4"></textarea>
                                            <span class="text-danger other_cert_start_date_error" style="font-size: 12px;"></span>
                                        </div>
                                    </div>

                                    <input type="hidden" name="aisi_login_id" value="<?php echo e($observationData->obs_assigner_id); ?>">
                                    <input type="hidden" name="aisi_role_id" value="<?php echo e($observationData->obs_assigner_type_id); ?>">
                                    <input type="hidden" name="aisi_report_dt" value="<?php echo e(now()); ?>">
                                    <input type="hidden" name="aisi_desc" value="<?php echo e($observationData->obs_assigner_desc); ?>">
                                    <input type="hidden" name="aisi_target_date" value="<?php echo e(\Carbon\Carbon::parse($observationData->obs_final_tar_date_time)->format('Y-m-d')); ?>">

                                    <div class="btn-submit-section">
                                        <input type="hidden" name="editobtype" value="<?php echo e($observationData->obs_type_id); ?>" />
                                        <input type="submit" class="btn btn-success" name="approve" value="Approve" />
                                        <input type="submit" class="btn btn-danger" name="reject" value="Reject" />
                                    </div>
                                </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                <!-- EPC E&S Manager Approve Details -->
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(
                                (in_array((int) $user_type, $obsPermission['approve']) || in_array((int) $user_type, $obsPermission['plant_head']) ||
                                in_array((int) $user_type, $obsPermission['view_supadmin'])) &&
                                ($observationData->obs_app_status == 5 || $observationData->obs_app_status == 10)): ?>
                                <div class="p-4 border rounded" style="margin-bottom:20px;">
                                  <div class="container-bg" style="background:#203669;padding:10px;">
                                        <h5 style="color:#fff;">EPC E&S Manager Approve Details</h5>
                                    </div>
                                    <div class="row g-3">
                                        <div class="col-md-4 form-input">
                                            <label class="form-label">Name</label>
                                            <input type="text" readonly name="so_name" id='so_name' class="form-control" value="<?php echo e(getUsername(Auth::user()->id)); ?>">
                                            <input type="hidden" id="fk_obs_so_login_id" name="fk_obs_so_login_id" value="<?php echo e(Auth::user()->id); ?>">
                                        </div>
                                        <div class="col-md-4 form-input">
                                            <label class="form-label">Designation</label>
                                            <input type="text" readonly name="so_desg_name" id='obs_by_des' class="form-control" value="<?php echo e(getUserdesignation(Auth::user()->desgination_id)); ?>">
                                        </div>
                                        <div class="col-md-4 form-input">
                                            <label class="form-label">Date and Time</label>
                                            <input type="text" id="fk_obs_so_datetime" name="fk_obs_so_datetime" value="<?php echo e(Displaydatetimeformat(now())); ?>" disabled class="form-control datepicker">
                                            <input type="hidden" name="fk_obs_so_datetime" value="<?php echo e(Displaydatetimeformat(now())); ?>" />
                                            <input type="hidden" id="fk_obs_so_role_id" name="fk_obs_so_role_id" value="<?php echo e(Auth::user()->role); ?>">
                                        </div>
                                        <div class="col-md-12 form-input">
                                            <label class="form-label require">Reason</label>
                                            <textarea id="obs_hsse_es_type_id" class="form-control" name='obs_hsse_es_type_id' rows="4" cols="4"></textarea>
                                            <span class="text-danger other_cert_start_date_error" style="font-size: 12px;"></span>
                                        </div>
                                    </div>

                                    <input type="hidden" name="aisi_login_id" value="<?php echo e($observationData->obs_assigner_id); ?>">
                                    <input type="hidden" name="aisi_role_id" value="<?php echo e($observationData->obs_assigner_type_id); ?>">
                                    <input type="hidden" name="aisi_report_dt" value="<?php echo e(now()); ?>">
                                    <input type="hidden" name="aisi_desc" value="<?php echo e($observationData->obs_assigner_desc); ?>">
                                    <input type="hidden" name="aisi_target_date" value="<?php echo e(\Carbon\Carbon::parse($observationData->obs_final_tar_date_time)->format('Y-m-d')); ?>">

                                    <div class="btn-submit-section">
                                        <input type="hidden" name="editobtype" value="<?php echo e($observationData->obs_type_id); ?>" />
                                        <input type="submit" class="btn btn-success" name="approve" value="Approve" />
                                        <input type="submit" class="btn btn-danger" name="reject" value="Reject" />
                                    </div>
                                </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                <!-- Submit Button Section -->
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if((in_array((int) $user_type, $obsPermission['view_assigner']) ||
                                in_array((int) $user_type, $obsPermission['view_supadmin']) || $observationData->obs_assigner_id == Auth::user()->id) &&
                                ($observationData->obs_app_status == 1 ||
                                $observationData->obs_app_status == 7 ||
                                $observationData->obs_app_status == 4 ||
                                $observationData->obs_app_status == 8)): ?>
                                <div class="btn-submit-section">
                                    <?php if (isset($component)) { $__componentOriginalb2263bb965631cc0b581535af1f1cd26 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb2263bb965631cc0b581535af1f1cd26 = $attributes; } ?>
<?php $component = App\View\Components\ButtonSubmit::resolve(['class' => 'submit'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                                </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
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
<script type="text/javascript">
    function dateData() {
        $(".datepicker").datepicker({
            autoclose: true,
            startDate: new Date(),
            format: 'dd-mm-yyyy'
        }).on('changeDate', function(selected) {
            var minDate = new Date(selected.date.valueOf());
        });
    }
    $(document).on('click', '.addMorcerti', function(e) {
        e.preventDefault();
        let newFields = `
            <div class="col-sm-4 mt-3">
                <span class="float-right removeCertinew"><i class="fa fa-trash" style="color:red!important;"></i></span>
                <div class="form-group form-input">
                    <div class="fileinput fileinput-new" data-provides="fileinput">
                        <div class="fileinput-preview img-thumbnail" data-trigger="fileinput" style="width: 200px; height: 150px;">
                            <img src="<?php echo e(asset('assets/images/photo.png')); ?>" />
                        </div>
                        <div style="margin-right: 5px;">
                            <span class="btn-file" style="display: inline-block;">
                                <span class="btn btn-sm btn-primary fileinput-new">Upload attachment</span>
                                <span class="btn btn-sm btn-warning fileinput-exists">Change</span>
                                <input type="file" name="useeafterfix[]" class="form-control other_competency_certi" accept="image/*,application/pdf"><br>
                                <span class="text-danger other_competency_certi_error" style="font-size: 12px;"></span>
                            </span>
                        </div>
                    </div>
                    <span class="error fileuploaderror"></span>
                </div>
            </div>
        `;
        $('.competency-details .row').append(newFields);
    });
    $(document).on('click', '.removeCertinew', function() {
        $(this).closest('.col-sm-4').remove();
    });
    $(document).ready(function() {
        dateData();
        setTargetDate();

        function setTargetDate() {
            var riskRating = $('#obs_risk_id').val();
            console.log('Risk Rating:', riskRating);
            if (!riskRating) {
                $('#obs_assigner_target_date').val('');
                return;
            }
            var targetDate = new Date();
            if (riskRating == 1) {
                targetDate.setDate(targetDate.getDate() + 10);
            } else if (riskRating == 2) {
                targetDate.setDate(targetDate.getDate() + 5);
            } else if (riskRating == 3) {
                targetDate.setHours(targetDate.getHours() + 48);
            } else {
                $('#obs_assigner_target_date').val('');
                return;
            }
            var formattedDate = ('0' + targetDate.getDate()).slice(-2) + '-' +
                ('0' + (targetDate.getMonth() + 1)).slice(-2) + '-' +
                targetDate.getFullYear();

            $('#obs_assigner_target_date').val(formattedDate);
            $('#obs_assigner_target_date').datepicker('update', formattedDate);
            $('#obs_assigner_target_date_hidden').val(formattedDate)
        }
        $('#obs_risk_id').on('change', function() {
            setTargetDate();
        });
    });


    $(document).ready(function() {
        $('#observationView').validate({
            ignore: [],
            rules: {
                obs_assigner_id: {
                    required: true
                },
                assigner_desc: {
                    required: true
                },
                obs_risk_id: {
                    required: true
                },
                obs_assigner_desc: {
                    required: true
                },
                assigner_description: {
                    required: true
                },
                obs_hsse_type_id: {
                    required: true
                },
                'useeafterfix[]': {
                    required: function() {
                        return $('input[name="useeafterfix[]"]').filter(function() {
                            return this.value !== "";
                        }).length === 0;
                    },
                    extension: "jpg|jpeg|png|gif|bmp",
                },
                obs_hsse_es_type_id: {
                    required: true
                },
            },
            messages: {
                obs_assigner_id: {
                    required: "<?php echo e(__('Select Assignee')); ?>"
                },
                assigner_desc: {
                    required: "<?php echo e(__('Remarks required')); ?>"
                },
                obs_risk_id: {
                    required: "<?php echo e(__('Select Risk Rating')); ?>"
                },
                obs_assigner_desc: {
                    required: "<?php echo e(__('Description required')); ?>"
                },
                assigner_description: {
                    required: "<?php echo e(__('Description required')); ?>"
                },
                obs_hsse_type_id: {
                    required: "<?php echo e(__('Reason required')); ?>"
                },
                'useeafterfix[]': {
                    required: "<?php echo e(__('Image upload is required')); ?>",
                    extension: "Please upload a valid image (jpg, jpeg, png, gif, bmp).",
                },
                obs_hsse_es_type_id: {
                    required: "<?php echo e(__('Reason required')); ?>"
                },
            },
            errorElement: 'span',
            errorPlacement: function(error, element) {
                error.addClass('invalid-feedback');
                element.closest('.form-input').append(error);
            },
            highlight: function(element, errorClass, validClass) {
                if (element.id !== "obs_date") {
                    $(element).addClass('is-invalid');
                }
            },
            unhighlight: function(element, errorClass, validClass) {
                if (element.id !== "obs_date") {
                    $(element).removeClass('is-invalid');
                }
            },
            submitHandler: function(form) {
                for (instance in CKEDITOR.instances) {
                    CKEDITOR.instances[instance].updateElement();
                }
                form.submit();
            },
        });
    });
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\admin\observation\view.blade.php ENDPATH**/ ?>