<?php $__env->startSection('title', 'Edit Policy'); ?>
<?php $__env->startSection('pageurl', admin_url('policy/policylist')); ?>
<style>
    .version-row .btn {
        height: 38px;
    }
    .version-row .form-label {
        min-height: 18px;
        margin-bottom: 6px;
    }
    .file-box {
        border: 1px dashed #cfd4da;
        border-radius: 6px;
        padding: 10px 12px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: #fafafa;
    }
    .file-name {
        font-size: 13px;
        color: #495057;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        max-width: 220px;
    }
    .file-actions button {
        margin-left: 4px;
    }
</style>
<?php $__env->startSection('content'); ?>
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
                            <li class="breadcrumb-item" aria-current="page">Policy Management</li>
                            <li class="breadcrumb-item" aria-current="page"><a href="<?php echo e(admin_url('policy/policylist')); ?>"
                                    class="">Policy List</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Policy Edit</li>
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
                                            <h5 class="card-title">Edit Policy</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <?php if (isset($component)) { $__componentOriginalac7f69088198ba705a69e62a8d0c30a0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalac7f69088198ba705a69e62a8d0c30a0 = $attributes; } ?>
<?php $component = App\View\Components\ButtonBack::resolve(['href' => ''.e(admin_url('policy/policylist')).''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                                            <form method="POST" id="policy_form"
                                                action="<?php echo e(admin_url('policy/policylist/update')); ?>"enctype="multipart/form-data">
                                                <?php echo csrf_field(); ?>
                                                <div>
                                                    <div class="row g-3 border rounded m-2 p-2 pb-4">
                                                        <label for="" class="fw-bold p-2 bg-primary"
                                                            style="color:white; font-size:18px;" id="card-header-box">Basic
                                                            Details</label>
                                                        <div class="col-md-4">
                                                            <div class="form-group form-input">
                                                                <label class="form-label">Policy ID</label>
                                                                <input type="text" readonly name="stock_id"
                                                                    id='stock_id' class="form-control"
                                                                    value="<?php echo e($PolicyData->unique_id); ?>">
                                                            </div>
                                                            <input type="hidden" name="reported_by" id="reported_by"
                                                                value="<?php echo e($user_id); ?>">
                                                            <input type="hidden" name="unique_id" id="unique_id"
                                                                value="<?php echo e($PolicyData->unique_id); ?>">
                                                                 <input type="hidden" name="policymainid" id="policymainid"
                                                                value="<?php echo e($PolicyData->id); ?>">
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group form-input">
                                                                <label class="form-label">Reported By</label>
                                                                <input type="text" readonly name="DES_NAME"
                                                                    id='DES_NAME' class="form-control"
                                                                    value="<?php echo e($username); ?>">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group form-input">
                                                                <label class="form-label">Reported Date & Time</label>
                                                                <input type="text" readonly name="reported_date"
                                                                    id='reported_date' class="form-control"
                                                                    value="<?php echo e(Displaydatetimeformat($currentDateTime)); ?>">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div>
                                                    <div class="row g-3 border rounded m-2 my-1 p-2 pb-4">
                                                        <label for="" class="fw-bold p-2 bg-primary"
                                                            style="color:white; font-size:18px;"
                                                            id="card-header-box">Operating Management Details</label>
                                                        <div class="col-md-3">
                                                            <div class="form-group form-input">
                                                                <label
                                                                    class="form-label require"><?php echo e(__('common.company_name')); ?></label>
                                                                <select name="cont_company" id="cont_company"
                                                                    class=" form-control select2" style="width: 100%">
                                                                    <option value="">
                                                                        <?php echo e(__('common.select_comp')); ?></option>
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $companyList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $list): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                        <option value="<?php echo e(encryptId($list->id)); ?>"
                                                                            <?php if($PolicyData->company_id == $list->id): ?> selected <?php endif; ?>>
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
                                                                    class=" form-control select2" style="width: 100%">
                                                                    <option value="">
                                                                        <?php echo e(__('common.select_loc')); ?></option>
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
                                                                    class=" form-control select2" style="width: 100%">
                                                                    <option value="">
                                                                        <?php echo e(__('common.select_unit')); ?></option>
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
                                                                    class=" form-control select2" style="width: 100%">
                                                                    <option value="">
                                                                        <?php echo e(__('common.select_dept')); ?></option>
                                                                </select>
                                                                <span class="text-danger cont_dept_error"
                                                                    style="font-size: 12px;"></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div>
                                                    <div class="row g-3 border rounded m-2 my-2 p-2 pb-4">
                                                        <label for="" class="fw-bold p-2 bg-primary"
                                                            style="color:white; font-size:18px;"
                                                            id="card-header-box">Policy List Detail</label>
                                                        <div class="col-md-4">
                                                            <div class="form-group form-input ">
                                                                <label class="form-label require">Policy Name</label>
                                                                <input type="text" name="policy_name" id='policy_name'
                                                                    class="form-control" placeholder="Enter Machine Name"
                                                                    value="<?php echo e($PolicyData->policy_name); ?>">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group form-input">
                                                                <label class="form-label require">Policy Category</label>
                                                                <select name="category" id="category"
                                                                    class=" form-control select2" style="width: 100%">
                                                                    <option value="">
                                                                        Select Category</option>
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $PolicyCat; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                        <option value="<?php echo e(encryptId($cat->id)); ?>"
                                                                            <?php if($PolicyData->category == $cat->id): ?> selected <?php endif; ?>>
                                                                            <?php echo e($cat->category); ?>

                                                                        </option>
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                                </select>
                                                                <span class="text-danger category_error"
                                                                    style="font-size: 12px;"></span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group form-input">
                                                                <label class="form-label require">Policy Type</label>
                                                                <select name="policy_type" id="policy_type"
                                                                    class=" form-control select2" style="width: 100%">
                                                                    <option value="">
                                                                        Select Policy Type</option>
                                                                </select>
                                                                <span class="text-danger policy_type_error"
                                                                    style="font-size: 12px;"></span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4 form-input">
                                                            <label class="form-label require">Date of Policy
                                                                Creation</label>
                                                            <input type="text" name="policy_date" id="policy_date"
                                                                class="form-control"
                                                                value="<?php echo e(Displaydateformat($PolicyData->policy_date)); ?>">
                                                            <span class="text-danger other_cert_start_date_error"
                                                                style="font-size: 12px;"></span>
                                                        </div>
                                                        <div class="col-md-12 form-input">
                                                            <label class="form-label">Policy Description</label>
                                                            <textarea name="policy_des" id="policy_des" ckedit="ckeditor">  <?php echo $PolicyData->policy_des; ?></textarea>
                                                        </div>
                                                        <div class="col-md-12 form-input">
                                                            <label class="form-label">Create New Policy</label>
                                                            <textarea name="newpolicy" id="newpolicy" ckedit="ckeditor">  <?php echo $PolicyData->newpolicy; ?></textarea>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div>
                                                    <div class="row g-3 border rounded m-2 my-1 p-2 pb-4">
                                                        <label class="fw-bold p-2 bg-primary"
                                                            style="color:white; font-size:18px;">
                                                            Upload Preview Version
                                                            <span class="btn btn-xs btn-success float-end addMoreVersion">
                                                                <i class="fa fa-plus-square"></i> Add More
                                                            </span>
                                                        </label>
                                                        <div class="version-details">
                                                            
                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($VersionData) && count($VersionData)): ?>
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $VersionData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                    <div class="row version-row mt-3 align-items-start">
                                                                        <input type="hidden" name="version_ref_id[]"
                                                                            value="<?php echo e(encryptId($v->policy_versi_att_id)); ?>">
                                                                        <input type="hidden"
                                                                            name="policy_versi_file_paths[]"
                                                                            value="<?php echo e($v->policy_versi_file_path); ?>">
                                                                        <div class="col-md-4">
                                                                            <label class="form-label">Uploaded File</label>
                                                                            <div class="file-box">
                                                                                <div class="file-name">
                                                                                    <i
                                                                                        class="fa fa-file-text-o me-1 text-secondary"></i>
                                                                                    <?php echo e($v->policy_versi_filename); ?>

                                                                                </div>
                                                                                <div class="file-actions">
                                                                                    <a href="<?php echo e(asset('storage/policy/version/' . $v->policy_versi_filename)); ?>"
                                                                                        target="_blank"
                                                                                        class="btn btn-xs btn-primary">
                                                                                        <i class="fa fa-eye"></i>
                                                                                    </a>
                                                                                    <label
                                                                                        class="btn btn-xs btn-secondary mb-0">
                                                                                        <i class="fa fa-upload"></i>
                                                                                        <input type="file"
                                                                                            name="version_file[]" hidden>
                                                                                    </label>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-3">
                                                                            <label class="form-label">Version</label>
                                                                            <select name="version_id[]"
                                                                                class="form-control select2">
                                                                                <option value="">Select Version
                                                                                </option>
                                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $Version; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ver): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                                    <option value="<?php echo e($ver->id); ?>"
                                                                                        <?php echo e((int) $v->version === (int) $ver->id ? 'selected' : ''); ?>>
                                                                                        <?php echo e($ver->version); ?>

                                                                                    </option>
                                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-4">
                                                                            <label class="form-label">Description</label>
                                                                            <textarea name="version_desc[]" class="form-control" rows="2">
<?php echo e($v->version_desc); ?>

</textarea>
                                                                        </div>
                                                                        <div class="col-md-1 mt-4">
                                                                            <button type="button"
                                                                                class="btn btn-sm btn-danger removeVersion">
                                                                                <i class="fa fa-trash"></i>
                                                                            </button>
                                                                        </div>
                                                                    </div>
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div>
                                                    <div class="row g-3 border rounded m-2 my-1 p-2 pb-4">
                                                        <label for="" class="fw-bold p-2 bg-primary"
                                                            style="color:white; font-size:18px;" id="card-header-box">
                                                            REFERENCE
                                                            <span class="btn btn-xs btn-success float-end addMorcerti"
                                                                id="">
                                                                <i class="fa fa-plus-square"> Add More</i>
                                                            </span>
                                                        </label>
                                                        <div class="competency-details">
                                                            <div class="row">
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($referenceimage[0])): ?>
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $referenceimage; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                        <input type="hidden" name="policy_ref_att_id[]"
                                                                            value="<?php echo e(encryptId($image->policy_ref_att_id)); ?>">
                                                                        <input type="hidden"
                                                                            name="policy_ref_file_paths[]"
                                                                            value="<?php echo e($image->policy_ref_file_path); ?>">
                                                                        <?php
                                                                            $refFileName = basename(
                                                                                $image->policy_ref_file_path,
                                                                            );
                                                                            $fileUrl = asset(
                                                                                'storage/policy/reference/' .
                                                                                    $refFileName,
                                                                            );
                                                                            $extension = strtolower(
                                                                                pathinfo(
                                                                                    $refFileName,
                                                                                    PATHINFO_EXTENSION,
                                                                                ),
                                                                            );
                                                                            $isImage = in_array($extension, [
                                                                                'jpg',
                                                                                'jpeg',
                                                                                'png',
                                                                                'gif',
                                                                                'bmp',
                                                                                'webp',
                                                                                'jfif',
                                                                            ]);
                                                                            $isPDF = $extension === 'pdf';
                                                                        ?>
                                                                        <div class="col-md-4 mt-2">
                                                                            <label class="mb-2">Image Upload</label>
                                                                            <div class="form-group form-input">
                                                                                <div class="fileinput fileinput-new"
                                                                                    data-provides="fileinput">
                                                                                    <div class="fileinput-preview img-thumbnail"
                                                                                        data-trigger="fileinput"
                                                                                        style="width: 200px; height: 150px;">
                                                                                        
                                                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isImage): ?>
                                                                                            <img src="<?php echo e($fileUrl); ?>"
                                                                                                style="max-width:100%; max-height:100%;">
                                                                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                                                        
                                                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isPDF): ?>
                                                                                            <p>PDF File</p>
                                                                                            <a href="<?php echo e($fileUrl); ?>"
                                                                                                target="_blank"
                                                                                                class="btn btn-sm btn-info">
                                                                                                View PDF
                                                                                            </a>
                                                                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                                                    </div>
                                                                                    <div style="margin-right: 5px;">
                                                                                        <span class="btn-file"
                                                                                            style="display:inline-block;">
                                                                                            <span
                                                                                                class="btn btn-sm btn-primary fileinput-new">
                                                                                                Upload attachment
                                                                                            </span>
                                                                                            <span
                                                                                                class="btn btn-sm btn-warning fileinput-exists">
                                                                                                Change
                                                                                            </span>
                                                                                            <input type="file"
                                                                                                name="useeafterfix[]"
                                                                                                class="form-control other_competency_certi"
                                                                                                accept="image/*,application/pdf"><br>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <span class="error fileuploaderror"></span>
                                                                            </div>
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
                                                                                    <img
                                                                                        src="<?php echo e(asset('assets/images/photo.png')); ?>">
                                                                                </div>
                                                                                <div style="margin-right: 5px;">
                                                                                    <span class="btn-file"
                                                                                        style="display:inline-block;">
                                                                                        <span
                                                                                            class="btn btn-sm btn-primary fileinput-new">
                                                                                            Upload attachment
                                                                                        </span>
                                                                                        <span
                                                                                            class="btn btn-sm btn-warning fileinput-exists">
                                                                                            Change
                                                                                        </span>
                                                                                        <input type="file"
                                                                                            name="useeafterfix[]"
                                                                                            class="form-control useeafterfix"
                                                                                            accept="image/*"><br>
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <hr>
                                                <div class="submit-button" style="text-align: right;">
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
        CKEDITOR.replace('policy_des', {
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
        CKEDITOR.replace('newpolicy', {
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
        $(document).on('click', '.addMorcerti', function(e) {
            e.preventDefault();
            let newFields = `
                    <div class="col-sm-4 mt-3">
                        <span class="float-right removeCertinew "><i class="fa fa-trash text-danger" style="color:red!important;cursor:pointer;"></i></span>
                        <div class="form-group form-input">
                            <div class="fileinput fileinput-new" data-provides="fileinput">
                                <div class="fileinput-preview img-thumbnail" data-trigger="fileinput" style="width: 200px; height: 150px;">
                                    <img src="<?php echo e(asset('assets/images/photo.png')); ?>" />
                                </div>
                                <div style="margin-right: 5px;">
                                    <span class="btn-file" style="display: inline-block;">
                                        <span class="btn btn-sm btn-primary fileinput-new">Upload attachment</span>
                                        <span class="btn btn-sm btn-warning fileinput-exists">Change</span>
                                        <input type="file" name="useeafterfix[]" class="form-control useeafterfix" accept="image/*"><br>
                                        <span class="text-danger useeafterfix_error" style="font-size: 12px;"></span>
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
        $(document).on('click', '.addMoreVersion', function(e) {
            e.preventDefault();
            let versionOptions = `<?php $__currentLoopData = $Version; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ver): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <option value="<?php echo e($ver['id']); ?>"><?php echo e($ver['version']); ?></option>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>`;
            let newRow = `
        <div class="row version-row mt-3 align-items-start">
            <div class="col-md-4">
                <input type="file" name="version_file[]" class="form-control">
            </div>
            <div class="col-md-3">
                <select name="version_id[]" class="form-control select2">
                    <option value="">Select Version</option>
                    ${versionOptions}
                </select>
            </div>
            <div class="col-md-4">
                <textarea name="version_desc[]" class="form-control" rows="2"
                    placeholder="Enter description"></textarea>
            </div>
            <div class="col-md-1 d-flex gap-1">
                <button type="button" class="btn btn-sm btn-primary addMoreVersion">
                    <i class="fa fa-plus"></i>
                </button>
                <button type="button" class="btn btn-sm btn-danger removeVersion">
                    <i class="fa fa-minus"></i>
                </button>
            </div>
        </div>
    `;
            $('.version-details').append(newRow);
            $('.select2').select2();
        });
        $(document).on('click', '.removeVersion', function() {
            if ($('.version-row').length > 1) {
                $(this).closest('.version-row').remove();
            }
        });
        $(document).ready(function() {
            $("#policy_date").datepicker({
                autoclose: true,
                format: 'dd-mm-yyyy',
                todayHighlight: true
            });
        });
        $(document).ready(function() {
            var initialCompanyId = $('#cont_company').val();
            var preselectedLocationId = "<?php echo e(encryptId($PolicyData->location_id)); ?>";
            var preselectedUnitId = "<?php echo e(encryptId($PolicyData->unit_id)); ?>";
            var preselectedDepartmentId = "<?php echo e(encryptId($PolicyData->department_id)); ?>";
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
                            $('#cont_location').empty().append(
                                '<option value="">Select Location</option>');
                            $.each(data, function(key, value) {
                                var selected = (value.id == preselectedLocationId) ?
                                    'selected' : '';
                                $('#cont_location').append('<option value="' + value.id + '" ' +
                                    selected + '>' + value.name + '</option>');
                            });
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
        $(document).on('change', '#category', function() {
            var categoryId = $(this).val();
            if (categoryId) {
                $.ajax({
                    url: "<?php echo e(admin_url('policy/policylist/ajax-list')); ?>/" + categoryId + "/0",
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#policy_type').empty().append(
                            '<option value="">Select Policy Type</option>');
                        $.each(data, function(key, value) {
                            $('#policy_type').append('<option value="' + value.id + '">' +
                                value
                                .name + '</option>');
                        });
                        $('#policy_type').trigger('change.');
                    },
                    error: function(xhr) {
                        alert('Error fetching Policy Type. Please try again.');
                    }
                });
            } else {
                $('#policy_type').empty().append('<option value="">Select Policy Type</option>');
                $('#policy_type').trigger('change.');
            }
        });
        $(document).ready(function() {
            var initialCategoryId = $('#category').val();
            var preselectedCategoryId = "<?php echo e(encryptId($PolicyData->policy_type)); ?>";
            if (initialCategoryId) {
                fetchPolicyType(initialCategoryId, preselectedCategoryId, function() {
                    var cont_location = preselectedCategoryId;
                });
            }
            $('#category').on('change', function() {
                var category = $(this).val();
                fetchPolicyType(category, preselectedCategoryId, function() {
                    $('#policy_type').trigger('change');
                });
            });
            function fetchPolicyType(category, preselectedCategoryId, callback) {
                if (category) {
                    $.ajax({
                        url: "<?php echo e(admin_url('policy/policylist/ajax-list/')); ?>" + category + '/' +
                            preselectedCategoryId,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            $('#policy_type').empty().append(
                                '<option value="">Select Policy Type</option>');
                            $.each(data, function(key, value) {
                                var selected = (value.id == preselectedCategoryId) ?
                                    'selected' : '';
                                $('#policy_type').append('<option value="' + value.id + '" ' +
                                    selected + '>' + value.name + '</option>');
                            });
                            if (callback) callback();
                        }
                    });
                } else {
                    $('#policy_type').empty().append('<option value="">Select Policy Type</option>');
                }
            }
        });
        $(document).ready(function() {
            $(document).on('submit', '#policy_form', function(e) {
                e.preventDefault();
            });
            $('#policy_form').validate({
                rules: {
                    cont_company: {
                        required: true,
                    },
                    cont_location: {
                        required: true,
                    },
                    cont_unit: {
                        required: true,
                    },
                    cont_dept: {
                        required: true,
                    },
                    category: {
                        required: true,
                    },
                    policy_type: {
                        required: true,
                    },
                    policy_date: {
                        required: true,
                    },
                    policy_name: {
                        required: true,
                        minlength: 3,
                        normalizer: function(value) {
                            return $.trim(value);
                        },
                    }
                },
                messages: {
                    cont_company: {
                        required: "Company Name is required",
                    },
                    cont_location: {
                        required: "Location Name is required",
                    },
                    cont_unit: {
                        required: "Unit Name is required",
                    },
                    cont_dept: {
                        required: "Location Name is required",
                    },
                    category: {
                        required: "Policy Category is required",
                    },
                    policy_type: {
                        required: "Policy Type is required",
                    },
                    policy_date: {
                        required: "Policy Date is required",
                    },
                    policy_name: {
                        required: "Policy Name is required",
                        minlength: "Minimum 3 characters required"
                    }
                },
                errorElement: 'span',
                errorPlacement: function(error, element) {
                    error.addClass('invalid-feedback');
                    element.closest('.form-input').append(error);
                },
                highlight: function(element, errorClass, validClass) {
                    $(element).addClass('is-invalid');
                },
                unhighlight: function(element, errorClass, validClass) {
                    $(element).removeClass('is-invalid');
                },
                submitHandler: function(form) {
                    if ($(form).valid()) {
                        form
                            .submit();
                    }
                    return false;
                }
            });
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\policy_management\policy\edit.blade.php ENDPATH**/ ?>