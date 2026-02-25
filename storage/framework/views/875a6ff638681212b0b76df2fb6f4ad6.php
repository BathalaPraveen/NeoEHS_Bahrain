<?php $__env->startSection('title', 'Add Night Work Permit'); ?>
<?php $__env->startSection('pageurl', admin_url('ptw/night_work_permit_list')); ?>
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

        /* TABLE HEADER COLOR */
        .risk-table thead {
            background-color: #2C4F82;
            color: #fff;
        }

        /* UPLOAD ICON */
        .upload-icon {
            font-size: 18px;
            cursor: pointer;
        }

        /* MODAL HEADER */
        /* .modal-header {
            background-color: #2C4F82;
            color: #fff;
        } */

        /* CLOSE BUTTON */
        /* .btn-close-custom {
            background: none;
            border: none;
            font-size: 20px;
            color: #fff;
        } */

        .modal-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background-color: #2C4F82;
            padding: 12px 16px;
        }
       .btn-close-custom {
            border: 1px solid #ced4da;
            background: #fff;
            color: #333;
            width: 32px;
            height: 32px;
            border-radius: 6px;
            font-size: 18px;
            line-height: 28px;
            text-align: center;
            cursor: pointer;
            margin-left: 10px;
        /* gap from title */
        }
        .btn-close-custom:hover {
            background: #dc3545;
            color: #fff;
            border-color: #dc3545;
        }

        /* EVIDENCE CARD */
        .evidence-card {
            background: #f8f9fa;
            border-radius: 6px;
            padding: 10px;
        }

        .evidence-preview {
            height: 150px;
            background: #e9ecef;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .empty-preview {
            text-align: center;
            color: #999;
        }

        .empty-preview i {
            font-size: 40px;
        }

        .delete-btn {
            background: none;
            border: none;
            color: #dc3545;
            font-size: 16px;
            cursor: pointer;
        }

        /* ADD MORE BUTTON */
        .add-more {
            position: absolute;
            right: 15px;
            top: 12px;
        }

        .doc-preview {
            width: 100%;
            height: 150px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .doc-preview img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }

        .form-group .text-danger {
            display: block;
            font-size: 12px;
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
                            <li class="breadcrumb-item">PTW</li>
                            <li class="breadcrumb-item active">Night Permit List</li>
                            <li class="breadcrumb-item active" aria-current="page">Add Night Work Permit</li>
                        </ol>
                    </nav>
                </div>

            </div>
            <div class="row">
                <div class="col">
                    <div class="card mainCard">
                        <div class="card border-top border-0 border-4 border-primary">

                            <div class="card-body">
                                <div class="card-header">
                                    <div class="d-lg-flex align-items-center gap-3">

                                        <div class="position-relative">
                                            <h5 class="card-title">Add Night Work Permit</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <?php if (isset($component)) { $__componentOriginalac7f69088198ba705a69e62a8d0c30a0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalac7f69088198ba705a69e62a8d0c30a0 = $attributes; } ?>
<?php $component = App\View\Components\ButtonBack::resolve(['href' => ''.e(admin_url('ptw/night_work_permit_list')).''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                                <form id="Night_Add" novalidate method="POST"
                                    action="<?php echo e(admin_url('ptw/night/add/submit')); ?>" autocomplete="off"
                                    enctype="multipart/form-data" novalidate>
                                    <?php echo csrf_field(); ?>
                                    <div class="row g-3 border rounded m-2 p-2 pb-4">
                                        <div class="container-bg p-9">
                                            <h5>Basic Details</h5>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label">Reporter Name</label>
                                                <input type="text" readonly name="reporter_id" id='reporter_id'
                                                    class="form-control" value="<?php echo e($username); ?>">
                                            </div>
                                            <input type="hidden" id="user_id" name="user_id" value="<?php echo e($user_id); ?>">

                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label">Designation</label>
                                                <input type="text" readonly name="DES_NAME" id='DES_NAME'
                                                    class="form-control" value="<?php echo e($Designation); ?>">
                                                <input type="hidden" id="designation_id" name="designation_id"
                                                    value="<?php echo e($user->designation_id); ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label">Created Date and Time</label>
                                                <input type="text" readonly name="reported_date" id='reported_date'
                                                    class="form-control"
                                                    value="<?php echo e(Displaydatetimeformat($currentDateTime)); ?>">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row g-3 border rounded m-2 p-2 pb-4">
                                        <div class="container-bg p-9">
                                            <h5>Operating Management Details</h5>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label require"><?php echo e(__('common.company_name')); ?></label>
                                                <select name="cont_company" id="cont_company" class=" form-control select2"
                                                    style="width: 100%">
                                                    <option value=""><?php echo e(__('common.select_comp')); ?></option>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $companyList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $company): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                        <option value="<?php echo e(encryptId($company->id)); ?>">
                                                            <?php echo e($company->company_name); ?></option>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                </select>
                                                <span class="text-danger cont_company_error"
                                                    style="font-size: 12px;"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label require"><?php echo e(__('common.loc_name')); ?></label>
                                                <select name="cont_location" id="cont_location"
                                                    class=" form-control select2" style="width: 100%">
                                                    <option value=""><?php echo e(__('common.select_loc')); ?></option>
                                                </select>
                                                <span class="text-danger cont_location_error"
                                                    style="font-size: 12px;"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label require"><?php echo e(__('common.unit_name')); ?></label>
                                                <select name="cont_unit" id="cont_unit" class=" form-control select2"
                                                    style="width: 100%">
                                                    <option value=""><?php echo e(__('common.select_unit')); ?></option>
                                                </select>
                                                <span class="text-danger cont_unit_error" style="font-size: 12px;"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label require"><?php echo e(__('common.dept_name')); ?></label>
                                                <select name="cont_dept" id="cont_dept" class=" form-control select2"
                                                    style="width: 100%">
                                                    <option value=""><?php echo e(__('common.select_dept')); ?></option>
                                                </select>
                                                <span class="text-danger cont_dept_error" style="font-size: 12px;"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label require">Project</label>
                                                <select name="project_id" id="project_id" class=" form-control select2"
                                                    style="width: 100%">
                                                    <option value=""><?php echo e(__('common.select_comp')); ?></option>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $projectList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                        <option value="<?php echo e(encryptId($project->id)); ?>">
                                                            <?php echo e($project->project_name); ?></option>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                </select>
                                                <span class="text-danger cont_project_error"
                                                    style="font-size: 12px;"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label require">Specific Area</label>
                                                <input type="text" name="specific_area" id='specific_area'
                                                    class="form-control" placeholder="Enter Specific Area">
                                                <span class="text-danger specific_area_error"
                                                    style="font-size: 12px;"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label require">Approved By</label>
                                                <select name="approved_by[]" id="approved_by"
                                                    class="form-control select2" multiple style="width: 100%">
                                                    <option value=""><?php echo e(__('common.select_emp')); ?>

                                                    </option>
                                                </select>
                                                <span class="text-danger approved_by_error"
                                                    style="font-size: 12px;"></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row g-3 border rounded m-2 p-2 pb-4">
                                        <div class="container-bg p-9">
                                            <h5>Permit Details</h5>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label require">Date of Permit</label>
                                                <input type="text" name ="ptw_date" id="ptw_date"
                                                    class="form-control">
                                                <span class="text-danger ptw_date_error" style="font-size: 12px;"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label require">Valid Form</label>
                                                <input type="text" name ="fromtime" id="fromtime"
                                                    class="form-control">
                                                <span class="text-danger fromtime_error" style="font-size: 12px;"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label require">Valid To</label>
                                                <input type="text" name ="totime" id="totime"
                                                    class="form-control">
                                                <span class="text-danger totime_error" style="font-size: 12px;"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group form-input">
                                                <label class="form-label">Permit Work Description</label>
                                                <textarea name="permit_desc" id="permit_desc"></textarea>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label require">Name of Safety Supervisor</label>
                                                <select name="safety_sup_id" id="safety_sup_id" class=" form-control select2"
                                                    style="width: 100%">
                                                    <option value="">Select Safety Supervisor</option>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $employeelist; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                        <option value="<?php echo e(encryptId($employee->user_id)); ?>">
                                                            <?php echo e($employee->emp_name); ?></option>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                </select>
                                                <span class="text-danger safety_sup_id_error"
                                                    style="font-size: 12px;"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label require">Name of Electrician</label>
                                                <select name="electrician_id" id="electrician_id" class=" form-control select2"
                                                    style="width: 100%">
                                                    <option value="">Select Electrician</option>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $employeelist; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                        <option value="<?php echo e(encryptId($employee->user_id)); ?>">
                                                            <?php echo e($employee->emp_name); ?></option>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                </select>
                                                <span class="text-danger electrician_id_error"
                                                    style="font-size: 12px;"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label require">Name of Project Engineer</label>
                                                <select name="project_eng_id" id="project_eng_id" class=" form-control select2"
                                                    style="width: 100%">
                                                    <option value="">Select Project Engineer</option>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $employeelist; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                        <option value="<?php echo e(encryptId($employee->user_id)); ?>">
                                                            <?php echo e($employee->emp_name); ?></option>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                </select>
                                                <span class="text-danger project_eng_id_error"
                                                    style="font-size: 12px;"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-12 card">
                                            <div class="workerWrapper" id="workerWrapper">

                                                <div class="row mt-3 workerDetailsRow">

                                                    <div class="col-md-12 d-flex justify-content-end mb-2">
                                                        <span class="btn btn-sm btn-success addMoreWorker">
                                                            <i class="fa fa-plus-square"></i> Add More
                                                        </span>
                                                    </div>

                                                    <div class="col-md-4">
                                                        <label class="form-label require">Work or Activity planned for the Night</label>
                                                        <textarea name="work[0][work_activity]" class="form-control" placeholder="Enter Work/Activity"></textarea>
                                                    </div>

                                                    <div class="col-md-2">
                                                        <label class="form-label require">Skilled Workers</label>
                                                        <input type="number" name="work[0][skilled_workers]" class="form-control" min="0">
                                                    </div>

                                                    <div class="col-md-2">
                                                        <label class="form-label require">Unskilled Workers</label>
                                                        <input type="number" name="work[0][unskilled_workers]" class="form-control" min="0">
                                                    </div>

                                                    <div class="col-md-4">
                                                        <label class="form-label require">Foreman/Contractor Name</label>
                                                        <input type="text" name="work[0][foreman_name]" placeholder="Enter Name" class="form-control">
                                                    </div>

                                                </div>
                                                <hr>

                                            </div>
                                        </div>

                                        <div class="col-sm-4 m-t-10">
                                            <div class="form-group">
                                                <label class="form-label require">Sufficient lighting provided</label>
                                                <div class="radio-group">
                                                    <label class="radio-inline">
                                                        <input type="radio" style="margin-right: 3px;"
                                                            name="sufficient_lighting" value="1">
                                                        YES
                                                    </label>

                                                    <label class="radio-inline" style="margin-left: 10px;">
                                                        <input type="radio" style="margin-right: 3px;"
                                                            name="sufficient_lighting" value="2">
                                                        NO
                                                    </label>
                                                     <span class="text-danger sufficient_lighting_error" style="font-size: 12px;"></span>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Area to be cleaned after work -->
                                        <div class="col-sm-4 m-t-10">
                                            <div class="form-group">
                                                <label class="form-label require">Area to be cleaned after work</label>
                                                <div class="radio-group">
                                                    <label class="radio-inline">
                                                        <input type="radio" style="margin-right: 3px;"
                                                            name="area_cleaned" value="1">
                                                        YES
                                                    </label>

                                                    <label class="radio-inline" style="margin-left: 10px;">
                                                        <input type="radio" style="margin-right: 3px;"
                                                            name="area_cleaned" value="2">
                                                        NO
                                                    </label>
                                                     <span class="text-danger area_cleaned_error" style="font-size: 12px;"></span>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Emergency vehicle available -->
                                        <div class="col-sm-4 m-t-10">
                                            <div class="form-group">
                                                <label class="form-label require">Emergency vehicle available</label>
                                                <div class="radio-group">
                                                    <label class="radio-inline">
                                                        <input type="radio"
                                                            name="emergency_vehicle"
                                                            id="emergency_vehicle_yes"
                                                            value="1">
                                                        YES
                                                    </label>

                                                    <label class="radio-inline" style="margin-left: 10px;">
                                                        <input type="radio"
                                                            name="emergency_vehicle"
                                                            id="emergency_vehicle_no"
                                                            value="2">
                                                        NO
                                                    </label>
                                                     <span class="text-danger emergency_vehicle_error" style="font-size: 12px;"></span>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Vehicle Number -->
                                        <div class="col-sm-4 m-t-10" id="vehicle_number_field">
                                            <div class="form-group">
                                                <label class="form-label require">Vehicle No</label>
                                                <input type="text"
                                                    name="vehicle_number"
                                                    class="form-control"
                                                    placeholder="Enter vehicle number">
                                            </div>
                                             <span class="text-danger vehicle_number_error" style="font-size: 12px;"></span>
                                        </div>

                                        <!-- Driver Contact -->
                                        <div class="col-sm-4 m-t-10" id="driver_contact_field">
                                            <div class="form-group">
                                                <label class="form-label require">Emergency vehicle driver Contact number</label>
                                                <input type="text"
                                                    name="driver_contact"
                                                    class="form-control"
                                                    placeholder="Enter contact number">
                                            </div>
                                             <span class="text-danger driver_contact_error" style="font-size: 12px;"></span>
                                        </div>

                                    </div>
                                    <div class="row g-3 border rounded m-2 p-2 pb-4">
                                        <div class="container-bg p-9">
                                            <h5>Hira</h5>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group form-input">
                                                <label class="form-label require">HIRA Number</label>
                                                <select name="ptw_hira[]" id="ptw_hira" class="form-control select2"
                                                    multiple style="width: 100%">
                                                    <option value="">Select Hira Number</option>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $ptw_hira; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hira): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                        <option value="<?php echo e(encryptId($hira->id)); ?>">
                                                            <?php echo e($hira->hira); ?></option>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                </select>
                                                <span class="text-danger cont_project_error"
                                                    style="font-size: 12px;"></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row g-3 border rounded m-2 p-2 pb-4">
                                        <div class="container-bg p-9">
                                            <h5>Work Location Document Upload</h5>
                                        </div>
                                        <div class="form-group form-input">
                                            <div class="fileinput fileinput-new mb-0" data-provides="fileinput">
                                                <div class="fileinput-preview img-thumbnail" data-trigger="fileinput"
                                                    style="width: 200px; height: 150px;">
                                                    <img src="<?php echo e(asset('assets/images/photo.png')); ?>" />
                                                </div>
                                                <div style="margin-right: 5px;">
                                                    <span class="btn-file" style="display: inline-block;">
                                                        <span class="btn btn-sm btn-primary fileinput-new">Upload
                                                            attachment</span>
                                                        <span class="btn btn-sm btn-warning fileinput-exists">Change</span>
                                                        <input type="file" name="work_loc_doc[]" id="work_loc_doc"
                                                            class="form-control other_competency_certi required-file"
                                                            accept="image/*,application/pdf"><br><br>
                                                        <p class="mini-txt">Accepts only PDF, DOC,
                                                            DOCX, XLS, XLSX, JPG, JPEG, PNG files
                                                        </p>
                                                        <span class="error fileuploaderror" style="display: none;"></span>
                                                </div>
                                            </div>
                                            <div class="work-loc-error"></div>
                                        </div>
                                    </div>
                                    <div class="row g-3 border rounded m-2 p-2 pb-4">
                                        <div class="container-bg p-9 d-flex justify-content-between align-items-center">
                                            <h5>Other Document Upload</h5>

                                            <!-- ADD MORE BUTTON RIGHT SIDE -->
                                            <button type="button" class="btn btn-sm btn-success addMorcerti">
                                                <i class="fa fa-plus-square"></i> Add More
                                            </button>
                                        </div>

                                        <!-- 🔽 THIS ROW IS IMPORTANT -->
                                        <div class="row competency-details mt-2">

                                            <!-- DEFAULT CARD -->
                                            <div class="col-md-4 col-sm-6 col-12 doc-card position-relative">

                                                <div class="fileinput fileinput-new mb-0">

                                                    <div class="fileinput-preview img-thumbnail doc-preview"
                                                        data-trigger="fileinput">
                                                        <img src="<?php echo e(asset('assets/images/photo.png')); ?>" />
                                                    </div>

                                                    <div class="text-center mt-2">
                                                        <span class="btn-file">
                                                            <span class="btn btn-sm btn-primary fileinput-new">
                                                                Upload attachment
                                                            </span>
                                                            <span class="btn btn-sm btn-warning fileinput-exists">
                                                                Change
                                                            </span>

                                                            <input type="file" name="other_doc[]"
                                                                class="form-control other_competency_certi"
                                                                accept="image/*,application/pdf">
                                                        </span>

                                                        <p class="mini-txt mt-1">
                                                            Accepts PDF, DOC, XLS, JPG, PNG
                                                        </p>
                                                    </div>

                                                </div>
                                            </div>

                                        </div>
                                    </div>

                                    <div class="row card-bottom d-flex">
                                        <div class="col-12 mt-2 mb-3 text-center">
                                            <hr>
                                            <button type="button" id="submitBtn" class="btn btn-primary">
                                              Submit
                                            </button>

                                            <button type="button" id="draftBtn" class="btn btn-info">
                                                Draft
                                            </button>
                                            <input type="hidden" name="action_type" id="action_type" value="1">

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
<?php $__env->stopSection(); ?>
<?php $__env->startPush('script'); ?>
    <script type="text/javascript" nonce="projectcab">
        CKEDITOR.replace('permit_desc', {
            toolbar: [{
                    name: 'basicstyles',
                    items: ['Bold', 'Italic', 'Underline', 'Strike', 'RemoveFormat']
                },
                {
                    name: 'paragraph',
                    items: ['NumberedList', 'BulletedList']
                },
                {
                    name: 'colors',
                    items: ['TextColor']
                }
            ]
        });

        $(document).ready(function() {
            $('#resetform').on('click', function(e) {
                e.preventDefault();
                location.reload();
            });

            const today = new Date();
            $('#ptw_date').datepicker({
                autoclose: true,
                format: 'dd-mm-yyyy',
                endDate: today,
                todayHighlight: true
            });
            $('#fromtime ,#totime').clockpicker({
                autoclose: true,
                donetext: 'Done',
            });

            $(document).on('change', '.start_date', function() {
                var startDate = $(this).val();

                var endDateInput = $(this).closest('.row').find('.end_date');
                endDateInput.attr('min', startDate);
                endDateInput.val(startDate);
            });
            $('#Night_Add').validate({
                ignore: [
                    '.risk-table select',
                    '.risk-table textarea',
                    '.risk-table input',
                    '.evidence-input',
                    '.other_competency_certi:not(.required-file)'
                ],

                rules: {
                    cont_company: {
                        required: true
                    },
                    cont_unit: {
                        required: true
                    },
                    cont_location: {
                        required: true
                    },
                    cont_dept: {
                        required: true
                    },
                    project_id: {
                        required: true
                    },
                    specific_area: {
                        required: true
                    },
                    ptw_date: {
                        required: true
                    },
                    shift: {
                        required: true
                    },
                    fromtime: {
                        required: true
                    },
                    totime: {
                        required: true
                    },
                    safety_sup_id: {
                        required: true
                    },
                    electrician_id: {
                        required: true
                    },
                    project_eng_id: {
                        required: true
                    },
                    sufficient_lighting: {
                        required: true
                    },
                    area_cleaned: {
                        required: true
                    },
                    emergency_vehicle: {
                        required: true
                    },
                    vehicle_number: {
                        required: true
                    },
                    driver_contact: {
                        required: true
                    },
                    "approved_by[]": {
                        required: true
                    },
                    "ptw_hira[]": {
                        required: true
                    },

                    /* ✅ ONLY WORK LOCATION DOCUMENT */
                    "work_loc_doc[]": {
                        required: true,
                        extension: "pdf|doc|docx|xls|xlsx|jpg|jpeg|png"
                    }
                },

                messages: {
                    cont_company: "Company is required",
                    cont_unit: "Unit is required",
                    cont_location: "Location is required",
                    cont_dept: "Department is required",
                    specific_area: "Specific area is required",
                    project_id: "Project is required",
                    ptw_date: "Date of Permit is required",
                    shift: "Shift is required",
                    fromtime: "Valid From is required",
                    safety_sup_id: "Safety Supervisor is required",
                    electrician_id: "Electrician is required",
                    project_eng_id: "Project Engineer is required",
                    sufficient_lighting: "Sufficient lighting is required",
                    area_cleaned: "Area to be cleaned after work is required",
                    emergency_vehicle: "Emergency vehicle is required",
                    vehicle_number: "Vehicle No is required",
                    driver_contact: "Emergency vehicle driver Contact number is required",

                    "approved_by[]": "Approved By is required",
                    "ptw_hira[]": "Hira is required",

                    "work_loc_doc[]": {
                        required: "Work Location Document is required",
                        extension: "Allowed: PDF, DOC, DOCX, XLS, XLSX, JPG, JPEG, PNG"
                    }
                },

                errorElement: 'span',
                errorClass: 'text-danger',

                errorPlacement: function(error, element) {
                    error.addClass('text-danger mt-1');

                    // ✅ WORK LOCATION FILE (SPECIAL CASE)
                    if (element.attr('name') === 'work_loc_doc[]') {
                        error.appendTo(element.closest('.form-group'));
                    }

                    // ✅ SELECT2
                    else if (element.hasClass('select2')) {
                        error.appendTo(element.closest('.form-input'));
                    }

                    // ✅ OTHER FILE INPUTS
                    else if (element.attr('type') === 'file') {
                        error.appendTo(element.closest('.form-input'));
                    }

                    else if (element.closest('.workerDetailsRow').length) {
                        error.insertAfter(element);   // ✅ Show below input
                    }

                    // RADIO BUTTONS
                    else if (element.attr('type') === 'radio') {
                        error.appendTo(element.closest('.radio-group'));
                    }

                    else {
                        error.insertAfter(element);
                    }
                },

                highlight: function(element) {
                    $(element).addClass('is-invalid');
                },

                unhighlight: function(element) {
                    $(element).removeClass('is-invalid');
                },
                submitHandler: function(form) {
                    for (instance in CKEDITOR.instances) {
                        CKEDITOR.instances[instance].updateElement();
                    }
                    form.submit();
                }
            });

            /* ================= SUBMIT CLICK ================= */
            $('#submitBtn').on('click', function() {

                $('#action_type').val(1);

                let validator = $('#Night_Add').validate();

                // Validate everything
                validator.settings.ignore = [];

                addWorkerValidation();

                if ($('#Night_Add').valid()) {
                    $('#Night_Add')[0].submit();
                }
            });



            /* ================= DRAFT CLICK ================= */
            $('#draftBtn').on('click', function() {

                $('#action_type').val(0); // DRAFT

                let validator = $('#Night_Add').validate();

                // Remove previous errors
                validator.resetForm();
                $('.is-invalid').removeClass('is-invalid');

                // Ignore everything first
                validator.settings.ignore = ':input';

                // ✅ Allow ONLY Operating Management fields
                validator.settings.ignore =
                    ':input:not([name="cont_company"]):not([name="cont_location"]):not([name="cont_unit"]):not([name="cont_dept"]):not([name="project_id"]):not([name="approved_by[]"]):not([name="specific_area"])';

                // Validate only those fields
                if ($('#Night_Add').valid()) {
                    $('#Night_Add')[0].submit();
                }
            });


            if (CKEDITOR.instances['project_description']) {
                CKEDITOR.instances['project_description'].on('change', function() {
                    $('#project_description').valid();
                });
            }

            $(document).on('click', '.delete-equipment', function() {
                if ($('.equip_box').length <= 1) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'At least one equipment is required',
                        confirmButtonText: 'OK'
                    });
                } else {
                    $(this).closest('.equip_box').remove();
                }
            });

            $(document).on('change', '#cont_company', function() {
                var companyId = $(this).val();
                if (companyId) {
                    $.ajax({
                        url: "<?php echo e(admin_url('location/ajax-list')); ?>/" + companyId + "/0",
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            $('#cont_location').empty().append(
                                '<option value="">Select Location</option>');
                            $.each(data, function(key, value) {
                                $('#cont_location').append('<option value="' + value
                                    .id + '">' + value
                                    .name + '</option>');
                            });
                            $('#cont_location').trigger('change.');
                        },
                        error: function(xhr) {
                            alert('Error fetching locations. Please try again.');
                        }
                    });
                } else {
                    $('#cont_location').empty().append('<option value="">Select Location</option>');
                    $('#cont_location').trigger('change.');
                }
            });
            $(document).on('change', '#cont_location', function() {
                var locationId = $(this).val();
                if (locationId) {
                    $.ajax({
                        url: "<?php echo e(admin_url('unit/ajax-list')); ?>/" + locationId + "/0",
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            $('#cont_unit').empty().append(
                                '<option value="">Select Unit</option>');
                            $.each(data, function(key, value) {
                                $('#cont_unit').append('<option value="' + value.id +
                                    '">' + value
                                    .name + '</option>');
                            });
                            $('#cont_unit').trigger('change.');
                        },
                        error: function(xhr) {
                            alert('Error fetching unit. Please try again.');
                        }
                    });
                } else {
                    $('#cont_unit').empty().append('<option value="">Select Unit</option>');
                    $('#cont_unit').trigger('change.');
                }
            });
            $(document).on('change', '#cont_unit', function() {
                var departmentId = $(this).val();
                if (departmentId) {
                    $.ajax({
                        url: "<?php echo e(admin_url('department/ajax-list')); ?>/" + departmentId + "/0",
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            $('#cont_dept').empty().append(
                                '<option value="">Select Department</option>');
                            $.each(data, function(key, value) {
                                $('#cont_dept').append('<option value="' + value.id +
                                    '">' +
                                    value
                                    .name + '</option>');
                            });
                            $('#cont_dept').trigger('change.');
                        },
                        error: function(xhr) {
                            alert('Error fetching Department. Please try again.');
                        }
                    });
                } else {
                    $('#cont_dept').empty().append('<option value="">Select Department</option>');
                    $('#cont_dept').trigger('change.');
                }
            });
            $('#cont_dept').on('change', function() {
                var selected = $(this).val();
                selectedDeptIds = [selected];
                getEmployee(selectedDeptIds);
            });

            function getEmployee(deptIds) {
                var url = "<?php echo e(route('meeting.getmultemp')); ?>";
                $.ajax({
                    type: 'GET',
                    url: url,
                    data: {
                        empIds: deptIds,
                        _token: '<?php echo e(csrf_token()); ?>'
                    },
                    traditional: true,
                    success: function(response) {
                        var $employeeSelect = $('#approved_by');
                        $employeeSelect.empty();
                        $.each(response.result, function(index, employee) {
                            $employeeSelect.append($('<option>', {
                                value: employee.user_id,
                                text: employee.emp_name
                            }));
                        });
                    },
                    error: function() {
                        console.log("Error fetching employee list");
                    }
                });
            }

        });

        $(document).on('click', '.add-more', function() {

            let pid = $(this).data('id');
            let container = $('#img-container-' + pid);

            let html = `
                <div class="col-md-4 image-upload">
                    <div class="evidence-card">

                        <div class="evidence-preview">
                            <div class="empty-preview">
                                <i class="fas fa-image"></i>
                                <p>No Image</p>
                            </div>
                        </div>

                        <div class="evidence-footer d-flex justify-content-between mt-2">
                            <span class="btn btn-sm btn-outline-primary btn-file">
                                <span class="upload-text">Upload</span>
                                <input type="file" name="images[${pid}][]" class="evidence-input" ...>
                            </span>

                            <button type="button" class="delete-btn">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>

                    </div>
                </div>`;

            container.append(html);
        });


        $(document).on('click', '.addMorcerti', function(e) {
            e.preventDefault();

            let html = `
                <div class="col-md-4 col-sm-6 col-12 doc-card position-relative ">



                    <div class="fileinput fileinput-new mb-0">
                    <span class="float-right removeCertinew"><i class="fa-solid fa-trash"></i></span>

                        <div class="fileinput-preview img-thumbnail doc-preview"
                            data-trigger="fileinput">
                            <img src="<?php echo e(asset('assets/images/photo.png')); ?>" />
                        </div>

                        <div class="text-center mt-2">
                            <span class="btn-file">
                                <span class="btn btn-sm btn-primary fileinput-new">
                                    Upload attachment
                                </span>
                                <span class="btn btn-sm btn-warning fileinput-exists">
                                    Change
                                </span>

                                <input type="file"
                                    name="other_doc[]"
                                    class="form-control other_competency_certi"
                                    accept="image/*,application/pdf">
                            </span>

                            <p class="mini-txt mt-1">
                                Accepts PDF, DOC, XLS, JPG, PNG
                            </p>
                        </div>

                    </div>
                </div>
                `;

            $('.competency-details').append(html);
        });


       $(document).on('click', '.removeCertinew', function() {
            $(this).closest('.doc-card').remove();
        });

        /* DELETE IMAGE CARD */
        $(document).on('click', '.delete-btn', function() {

            let card = $(this).closest('.image-upload');
            let evidenceCard = card.find('.evidence-card');

            if (card.siblings('.image-upload').length === 0) {

                evidenceCard.find('.evidence-preview').html(`
                    <div class="empty-preview">
                        <i class="fas fa-image"></i>
                        <p>No Image</p>
                    </div>
                `);

                evidenceCard.find('.evidence-input').val('');
                evidenceCard.find('.upload-text').text('Upload');

            } else {
                card.remove();
            }
        });



        /* ===== IMAGE PREVIEW HANDLER ===== */
        $(document).on('change', '.evidence-input', function() {

            let file = this.files[0];
            if (!file) return;

            if (!file.type.startsWith('image/')) {
                alert('Please select a valid image file');
                $(this).val('');
                return;
            }

            let card = $(this).closest('.evidence-card');
            let previewBox = card.find('.evidence-preview');
            let btnText = card.find('.upload-text');

            let imgURL = URL.createObjectURL(file);

            previewBox.html(`
        <img src="${imgURL}"
             class="img-fluid rounded"
             style="width:100%; height:100%; object-fit:cover;">
    `);

            // Change Upload → Change
            btnText.text('Change');
        });

        /* ===== OTHER DOCUMENT IMAGE PREVIEW ===== */
        $(document).on('change', '.other_competency_certi', function() {

            let file = this.files[0];
            if (!file) return;

            // Allow only images for preview
            if (!file.type.startsWith('image/')) {
                // For PDF/DOC just show icon
                let previewBox = $(this)
                    .closest('.fileinput')
                    .find('.doc-preview');

                previewBox.html(`
                    <div class="empty-preview">
                        <i class="fas fa-file-alt"></i>
                        <p>${file.name}</p>
                    </div>
                `);
                return;
            }

            let previewBox = $(this)
                .closest('.fileinput')
                .find('.doc-preview');

            let imgURL = URL.createObjectURL(file);

            previewBox.html(`
                <img src="${imgURL}"
                    class="img-fluid"
                    style="max-width:100%; max-height:100%; object-fit:contain;">
            `);
        });

        $(document).ready(function () {

            let workerIndex = 1;

            /* ================= ADD MORE ================= */
            $(document).on('click', '.addMoreWorker', function () {

                let html = `
                <div class="row mt-3 workerDetailsRow">

                    <div class="col-md-12 d-flex justify-content-end mb-2 gap-2">
                        <span class="btn btn-sm btn-success addMoreWorker">
                            <i class="fa fa-plus-square"></i> Add More
                        </span>

                        <button type="button" class="btn btn-sm btn-danger removeWorker">
                            <i class="fa fa-trash"></i>
                        </button>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label require">Work or Activity planned for the Night</label>
                        <textarea name="work[${workerIndex}][work_activity]" placeholder="Enter Work/Activity"
                                class="form-control"></textarea>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label require">Skilled Workers</label>
                        <input type="number"
                            name="work[${workerIndex}][skilled_workers]"
                            class="form-control" min="0">
                    </div>

                    <div class="col-md-2">
                        <label class="form-label require">Unskilled Workers</label>
                        <input type="number"
                            name="work[${workerIndex}][unskilled_workers]"
                            class="form-control" min="0">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label require">Foreman/Contractor Name</label>
                        <input type="text"
                            name="work[${workerIndex}][foreman_name]" placeholder="Enter Name"
                            class="form-control">
                    </div>

                </div>
                <hr>
                `;

                $('#workerWrapper').append(html);
                workerIndex++;
            });


            /* ================= REMOVE ================= */
            $(document).on('click', '.removeWorker', function () {

                if ($('.workerDetailsRow').length <= 1) {
                    alert('At least one worker is required');
                    return;
                }

                $(this).closest('.workerDetailsRow').next('hr').remove();
                $(this).closest('.workerDetailsRow').remove();
            });
        });

        function addWorkerValidation() {

            $('.workerDetailsRow').each(function () {

                $(this).find('textarea[name*="[work_activity]"]').rules("add", {
                    required: true,
                    messages: {
                        required: "Work Activity is required"
                    }
                });

                $(this).find('input[name*="[skilled_workers]"]').rules("add", {
                    required: true,
                    number: true,
                    messages: {
                        required: "Skilled Workers is required",
                        number: "Enter valid number"
                    }
                });

                $(this).find('input[name*="[unskilled_workers]"]').rules("add", {
                    required: true,
                    number: true,
                    messages: {
                        required: "Unskilled Workers is required",
                        number: "Enter valid number"
                    }
                });

                $(this).find('input[name*="[foreman_name]"]').rules("add", {
                    required: true,
                    messages: {
                        required: "Foreman Name is required"
                    }
                });

            });
        }

    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\ptw\permit\night\add.blade.php ENDPATH**/ ?>