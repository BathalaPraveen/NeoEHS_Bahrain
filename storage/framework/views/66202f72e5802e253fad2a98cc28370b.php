<?php $__env->startSection('title', 'Hira Add'); ?>
<?php $__env->startSection('pageurl', admin_url('hira/list')); ?>
<?php $__env->startSection('content'); ?>
    <style>
        .invalid-input {
            border: 1px solid red;
        }

        /* span#useeafterfix\[\]-error {
                                                                                padding: 86px;
                                                                            } */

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

        .fa {
            color: #fff !important;
            font-size: 13px;
        }
               /* 🔑 Prevent whole page horizontal scroll */
html, body {
  max-width: 100%;
  overflow-x: hidden!important;
}

        .risk-table-wrapper {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }


        .table-nowrap th,
        .table-nowrap td {
            white-space: nowrap;
        }


        #risk_table {
            min-width: 1400px;
            /* adjust if needed */
        }

        #risk_table input,
        #risk_table select {
            min-width: 150px;
        }


    </style>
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
                        <li class="breadcrumb-item" aria-current="page">Hira</li>
                        <li class="breadcrumb-item" aria-current="page">Hira Form</li>
                        <li class="breadcrumb-item active" aria-current="page">Hira Form Add</li>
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
                                        <h5 class="card-title">Hira Form Add</h5>
                                    </div>
                                    <div class="ms-auto">
                                        <?php if (isset($component)) { $__componentOriginalac7f69088198ba705a69e62a8d0c30a0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalac7f69088198ba705a69e62a8d0c30a0 = $attributes; } ?>
<?php $component = App\View\Components\ButtonBack::resolve(['href' => ''.e(admin_url('hira/list')).''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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

                            <form id="hiraadd" novalidate method="POST" action="<?php echo e(admin_url('hira/add/submit')); ?>" autocomplete="off" enctype="multipart/form-data">
                                <?php echo csrf_field(); ?>

                                <div class="p-4 border rounded">
                                    <div class="row g-3">
                                        <div class="container-bg">
                                            <h5>HSE Observer Details</h5>
                                        </div>

                                        <div class="col-md-4 form-input">
                                            <label class="form-label">HSE Observer</label>
                                            <input type="text" readonly name="reporter" id='reporter' class="form-control" value="<?php echo e($username); ?>">
                                        </div>

                                        <div class="col-md-4 form-input" style="display:none;">
                                            <label class="form-label">Reporter ID </label>
                                            <input type="text" readonly name="reporter_id" id='reporter_id' class="form-control" value="<?php echo e($user_id); ?>">
                                        </div>

                                        <div class="col-md-4 form-input" style="display:none;">
                                            <label class="form-label">Role ID </label>
                                            <input type="text" readonly name="reporter_role_id" id='obs_reporter_id' class="form-control" value="<?php echo e($user->role); ?>">
                                        </div>

                                        <div class="col-md-4 form-input">
                                            <label class="form-label"><?php echo e(__('common.des_name')); ?></label>
                                            <input type="text" readonly name="DES_NAME" id='DES_NAME' class="form-control" value="<?php echo e($Designation); ?>">
                                        </div>

                                        <div class="col-md-4 form-input" style="display:none;">
                                            <label class="form-label">Position ID </label>
                                            <input type="text" readonly name="user_desgination_id" id='user_desgination_id' class="form-control" value="<?php echo e($user->designation_id); ?>">
                                        </div>

                                        <div class="col-md-4 form-input">
                                            <label class="form-label">Reported Date and Time</label>
                                            <input type="text" readonly name="report_datetime" id='report_datetime' class="form-control" value="<?php echo e(Displaydatetimeformat($currentDateTime)); ?>">
                                        </div>
                                    </div>

                                    <div class="row g-3" style="padding-top: 50px;">
                                        <div class="container-bg">
                                            <h5>Operating Management Details</h5>
                                        </div>

                                        <div class="col-md-4 form-input">
                                            <label class="form-label require"><?php echo e(__('common.company_name')); ?></label>
                                            <select name="cont_company" id="cont_company" class="form-control select2" style="width: 100%">
                                                <option value=""><?php echo e(__('common.select_comp')); ?></option>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $companyList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $company): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                    <option value="<?php echo e(encryptId($company->id)); ?>"><?php echo e($company->company_name); ?></option>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                            </select>
                                            <span class="text-danger cont_company_error" style="font-size: 12px;"></span>
                                        </div>

                                        <div class="col-md-4 form-input">
                                            <label class="form-label require"><?php echo e(__('common.loc_name')); ?></label>
                                            <select name="cont_location" id="cont_location" class="form-control select2" style="width: 100%">
                                                <option value=""><?php echo e(__('common.select_loc')); ?></option>
                                            </select>
                                            <span class="text-danger cont_location_error" style="font-size: 12px;"></span>
                                        </div>

                                        <div class="col-md-4 form-input">
                                            <label class="form-label require"><?php echo e(__('common.unit_name')); ?></label>
                                            <select name="cont_unit" id="cont_unit" class="form-control select2" style="width: 100%">
                                                <option value=""><?php echo e(__('common.select_unit')); ?></option>
                                            </select>
                                            <span class="text-danger cont_unit_error" style="font-size: 12px;"></span>
                                        </div>

                                        <div class="col-md-4 form-input">
                                            <label class="form-label require"><?php echo e(__('common.dept_name')); ?></label>
                                            <select name="cont_dept" id="cont_dept" class="form-control select2" style="width: 100%">
                                                <option value=""><?php echo e(__('common.select_dept')); ?></option>
                                            </select>
                                            <span class="text-danger cont_dept_error" style="font-size: 12px;"></span>
                                        </div>

                                        <div class="col-md-4 form-input">
                                            <label class="form-label require">Project</label>
                                            <select name="fk_project_id" id="fk_project_id" class="form-control select2" style="width: 100%">
                                                <option value="">Select Project</option>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $ProjectList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                    <option value="<?php echo e(encryptId($project->id)); ?>"><?php echo e($project->project_name); ?></option>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="row g-3 pt-4">
                                        <!-- Section Header -->
                                        <div class="col-12">
                                            <div class="container-bg mb-2">
                                                <h5 class="mb-0">Hira</h5>
                                            </div>
                                        </div>

                                        <!-- Doc No -->
                                        <div class="col-md-4 form-input">
                                            <label class="form-label require">Doc No</label>
                                            <input type="text" name="doc_no" id="doc_no" class="form-control">
                                            <span class="text-danger small"></span>
                                        </div>

                                        <!-- Review By -->
                                        <div class="col-md-4 form-input">
                                            <label class="form-label require">Review By</label>
                                            <select name="review_by" id="review_by" class="form-control select2" style="width:100%">
                                                <option value="">Select Employee</option>
                                            </select>
                                            <span class="text-danger review_by_error small"></span>
                                        </div>

                                        <!-- Empty column for alignment -->
                                        <div class="col-md-4"></div>

                                        <!-- Activity Details (Full Width) -->
                                        <div class="col-md-12 form-input">
                                            <label class="form-label require">Activity Details</label>
                                            <textarea name="activity_details" id="activity_details" class="form-control" rows="3"></textarea>
                                            <span class="text-danger small"></span>
                                        </div>

                                        <!-- Issue No -->
                                        <div class="col-md-3 form-input">
                                            <label class="form-label require">Issue No</label>
                                            <input type="text" name="issue_no" id="issue_no" class="form-control">
                                            <span class="text-danger small"></span>
                                        </div>

                                        <!-- Issue Date -->
                                        <div class="col-md-3 form-input">
                                            <label class="form-label require">Issue Date</label>
                                            <input type="text" name="issue_date" id="issue_date" class="form-control">
                                            <span class="text-danger small"></span>
                                        </div>

                                        <!-- Revision No -->
                                        <div class="col-md-3 form-input">
                                            <label class="form-label require">Revision No</label>
                                            <input type="text" name="revision_no" id="revision_no" class="form-control">
                                            <span class="text-danger small"></span>
                                        </div>

                                        <!-- Revision Date -->
                                        <div class="col-md-3 form-input">
                                            <label class="form-label require">Revision Date</label>
                                            <input type="text" name="revision_date" id="revision_date" class="form-control">
                                            <span class="text-danger small"></span>
                                        </div>

                                        <div class="table-responsive risk-table-wrapper">
                                            <table class="table table-bordered table-nowrap" id="risk_table">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>HIRA No</th>
                                                        <th>Department</th>
                                                        <th>Activity / Product / Services</th>
                                                        <th>Hazard</th>
                                                        <th>(S)</th>
                                                        <th>(L)</th>
                                                        <th>(RR)</th>
                                                        <th>Risk Level</th>
                                                        <th>Latest Action Details</th>
                                                        <th>Required Action</th>
                                                        <th>Status</th>
                                                        <th>Recommendation (ATAR)</th>
                                                        <th>Send to ATAR</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="risk_body">
                                                    <!-- FIRST ROW -->
                                                    <tr id="row_0">
                                                        <td>
                                                            <input type="text" name="risk[0][hira_no]" class="form-control">
                                                        </td>

                                                        <td style="width:170px">
                                                            <input type="hidden" name="risk[0][department_old]" id="dept_old_0" value="">
                                                            <select name="risk[0][department]" id="dept_0" class="form-control select2 specificDepartment_Risk">
                                                                <option value="">Select Department</option>
                                                            </select>
                                                        </td>

                                                        <td style="width:300px">
                                                            <input type="text" name="risk[0][activity]" class="form-control">
                                                        </td>

                                                        <td style="width:300px">
                                                            <div id="hazard_block_0">
                                                                <div class="d-flex">
                                                                    <input type="text" name="risk[0][hazard][]" class="form-control me-1">
                                                                    <button type="button" class="btn btn-success btn-sm" onclick="add_hazard(0)">+</button>
                                                                </div>
                                                            </div>
                                                        </td>

                                                        <td style="width:90px">
                                                            <select name="risk[0][severity]" id="seve_0" class="form-control" onchange="getriskmatrix(0)">
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $severity; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                    <option value="<?php echo e($k); ?>"><?php echo e($v); ?></option>
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                            </select>
                                                        </td>

                                                        <td style="width:90px">
                                                            <select name="risk[0][likelihood]" id="likel_0" class="form-control" onchange="getriskmatrix(0)">
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $likelihood; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                    <option value="<?php echo e($k); ?>"><?php echo e($v); ?></option>
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                            </select>
                                                        </td>

                                                        <td style="width:60px">
                                                            <input type="hidden" name="risk[0][risk_rate]" id="risk_val_0">
                                                            <div id="risk_val_show_0"></div>
                                                        </td>

                                                        <td style="width:60px">
                                                            <input type="hidden" name="risk[0][color_code]" id="color_0">
                                                            <div id="risk_clr_0" style="height:20px;"></div>
                                                        </td>

                                                        <td style="width:300px">
                                                            <div id="latest_action_block_0">
                                                                <div class="d-flex mb-1">
                                                                    <input type="text" name="risk[0][latest_action][]" class="form-control me-1">
                                                                    <button type="button" class="btn btn-success btn-sm" onclick="add_latest_action(0)">+</button>
                                                                </div>
                                                            </div>
                                                        </td>

                                                        <td style="width:300px">
                                                            <div id="required_action_block_0">
                                                                <div class="d-flex mb-1">
                                                                    <input type="text" name="risk[0][required_action][]" class="form-control me-1">
                                                                    <button type="button" class="btn btn-success btn-sm" onclick="add_required_action(0)">+</button>
                                                                </div>
                                                            </div>
                                                        </td>

                                                        <td style="width:100px">
                                                            <select name="risk[0][hazard_status]" class="form-control select2">
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $statusDatas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                    <option value="<?php echo e($k); ?>"><?php echo e($v); ?></option>
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                            </select>
                                                        </td>

                                                        <td style="width:220px">
                                                            <select name="risk[0][recommendation]" class="form-control select2 recommendation" data-index="0">
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $RecoCntrlDatas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $vr): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                    <option value="<?php echo e($k); ?>"><?php echo e($vr); ?></option>
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                            </select>
                                                            <input type="text" name="risk[0][rec_yes_text]" class="form-control mt-1 rec-yes-text" id="rec_yes_0" placeholder="Enter Recommendation" style="display:none;">
                                                        </td>

                                                       <td style="width:100px">
                                                            <select name="risk[0][status]" class="form-control select2">
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $atarStatus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                    <option value="<?php echo e($k); ?>"><?php echo e($v); ?></option>
                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                            </select>
                                                        </td>

                                                        <td>
                                                            
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>

                                        <div class="text-end mt-3">
                                            <button type="button" class="btn btn-secondary" onclick="add_more()">+ Add Row</button>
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

        $(document).on('change', '#cont_company', function() {
            var companyId = $(this).val();
            if (companyId) {
                $.ajax({
                    url: "<?php echo e(admin_url('location/ajax-list')); ?>/" + companyId + "/0",
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#cont_location').empty().append('<option value="">Select Location</option>');
                        $.each(data, function(key, value) {
                            $('#cont_location').append('<option value="' + value.id + '">' +
                                value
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
                        $('#cont_unit').empty().append('<option value="">Select Unit</option>');
                        $.each(data, function(key, value) {
                            $('#cont_unit').append('<option value="' + value.id + '">' + value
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
                            $('#cont_dept').append('<option value="' + value.id + '">' +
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


        $(document).on('change', '#cont_company', function() {
            var cmpId = $(this).val();
            if (cmpId) {
                $.ajax({
                    url: "<?php echo e(admin_url('employee/getReviewer')); ?>/" + cmpId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#review_by').empty().append(
                            '<option value="">Select Reviewer</option>');
                        $.each(data, function(key, value) {
                            $('#review_by').append('<option value="' + value.user_id + '">' +
                                value.emp_name + '</option>');
                        });
                        $('#review_by').trigger('change.');
                    },
                    error: function(xhr) {
                        alert('Error fetching Department. Please try again.');
                    }
                });
            } else {
                $('#review_by').empty().append('<option value="">Select Reviewer</option>');
                $('#review_by').trigger('change.');
            }
        });
        $(document).ready(function() {
            $("#issue_date, #revision_date").datepicker({
                dateFormat: "dd-mm-yy",
                changeMonth: true,
                changeYear: true,
                maxDate: 0 // optional → disable future dates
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

            function initializeValidation(isDraft) {
                if ($('#hiraadd').data('validator')) {
                    $('#hiraadd').validate().destroy();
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
                    fk_project_id: {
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
                    fk_project_id: {
                        required: "Select Project"
                    },
                };
                if (!isDraft) {
                    Object.assign(rules, {
                        doc_no: {
                            required: true
                        },
                        review_by: {
                            required: true
                        },
                        activity_details: {
                            required: true
                        },
                        issue_no: {
                            required: true
                        },
                        issue_date: {
                            required: true
                        },
                        revision_no: {
                            required: true
                        },
                        revision_date: {
                            required: true
                        }

                    });
                    Object.assign(messages, {
                        doc_no: {
                            required: "Doc No is Required"
                        },
                        review_by: {
                            required: "Review By is Required"
                        },
                        activity_details: {
                            required: "Activity Details is Required"
                        },
                        issue_no: {
                            required: "Issue No Description is Required",
                        },
                        issue_date: {
                            required: "Issue Date required"
                        },
                        revision_no: {
                            required: "Revision No is Reqiured"
                        },
                        revision_date: {
                            required: "Revision Date is Required"
                        }
                    });
                }
                $('#hiraadd').validate({
                    ignore: [],
                    rules: rules,
                    messages: messages,
                    errorElement: 'span',
                    errorPlacement: function(error, element) {
                        error.addClass('invalid-feedback');
                        error.css('display', 'block'); // force show

                        // Select2 handling
                        if (element.hasClass('select2-hidden-accessible')) {
                            element.next('.select2-container').after(error);
                            return;
                        }

                        // If element inside risk table, place message under the element in same <td>
                        if (element.closest('#risk_table').length) {
                            element.after(error);
                            return;
                        }

                        // normal fields (outside table)
                        let holder = element.closest('.form-input');
                        if (holder.length) {
                            holder.append(error);
                        } else {
                            element.after(error);
                        }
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
                        if (!isDraft) {
                            const fileValid = validateFieldGroup('.useeafterfix', 'Image is required');
                            if (!fileValid) return false;
                        }

                        for (instance in CKEDITOR.instances) {
                            CKEDITOR.instances[instance].updateElement();
                        }
                        form.submit();
                    },
                });


                if (!isDraft) {
                    addRiskRulesForAllRows();
                }

            }
            $("#drafted").on("click", function(e) {
                e.preventDefault();
                initializeValidation(true);
                if ($("#hiraadd").valid()) {
                    $("#action_type").val(0);
                    $("#hiraadd").submit();
                }
            });
            $(".submit-buttons").on("click", function(e) {
                e.preventDefault();
                initializeValidation(false);
                if ($("#hiraadd").valid()) {
                    $("#action_type").val(1);
                    $("#hiraadd").submit();
                }
            });

        });


        function addRiskRowRules(i) {

            // helpers
            const reqMsg = (msg) => ({
                required: true,
                messages: {
                    required: msg
                }
            });

            // inputs
            $(`[name="risk[${i}][hira_no]"]`).rules("add", reqMsg("HIRA No required"));
            $(`[name="risk[${i}][activity]"]`).rules("add", reqMsg("Activity required"));

            // hazard[] first input required
            $(`[name="risk[${i}][hazard][]"]:first`).rules("add", reqMsg("Hazard required"));

            // selects
            $(`[name="risk[${i}][department]"]`).rules("add", reqMsg("Select Department"));
            $(`[name="risk[${i}][severity]"]`).rules("add", reqMsg("Select Severity"));
            $(`[name="risk[${i}][likelihood]"]`).rules("add", reqMsg("Select Likelihood"));
            $(`[name="risk[${i}][status]"]`).rules("add", reqMsg("Select Status"));
            $(`[name="risk[${i}][recommendation]"]`).rules("add", reqMsg("Select Recommendation"));
            $(`[name="risk[${i}][send_to_atar]"]`).rules("add", reqMsg("Select Send to ATAR"));

            // at least one latest_action and required_action
            $(`[name="risk[${i}][latest_action][]"]:first`).rules("add", reqMsg("Latest Action required"));
            $(`[name="risk[${i}][required_action][]"]:first`).rules("add", reqMsg("Required Action required"));
        }


        function addRiskRulesForAllRows() {

            $('#risk_body tr[id^="row_"]').each(function() {
                const id = $(this).attr('id'); // row_0
                const i = parseInt(id.split('_')[1], 10);
                addRiskRowRules(i);
            });
        }





        /* CSRF SETUP */
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });


      $(document).on('change', '#cont_unit', function () {

    let departmentId = $(this).val();

    if (!departmentId) {
        deptOptionsHtml = '<option value="">Select Department</option>';

        $('.specificDepartment_Risk').each(function () {
            let select = $(this);

            if (select.hasClass("select2-hidden-accessible")) {
                select.select2('destroy');
            }

            select.html(deptOptionsHtml);
            select.select2({ width: '100%' });
        });

        return;
    }

    $.ajax({
        url: "<?php echo e(admin_url('department/ajax-list')); ?>/" + departmentId + "/0",
        type: 'GET',
        dataType: 'json',

        success: function (data) {

            deptOptionsHtml = '<option value="">Select Department</option>';
            $.each(data, function (i, v) {
                deptOptionsHtml += `<option value="${v.id}">${v.name}</option>`;
            });

            // UPDATE ALL ROWS
            $('.specificDepartment_Risk').each(function () {

                let select = $(this);
                let id = select.attr('id');        // dept_0
                let index = id.split('_')[1];      // 0
                let oldVal = $('#dept_old_' + index).val(); // old value (plain id recommended)

                // destroy select2 before changing options
                if (select.hasClass("select2-hidden-accessible")) {
                    select.select2('destroy');
                }

                select.html(deptOptionsHtml);

                // re-init select2
                select.select2({ width: '100%' });

                // re-set old value
                if (oldVal) {
                    select.val(oldVal).trigger('change');
                }
            });
        },

        error: function () {
            alert('Error fetching Department');
        }
    });
});
        let rowCount = 1;

        function add_more() {

            let i = rowCount;

            let row = `
            <tr id="row_${i}">
            <td><input type="text" name="risk[${i}][hira_no]" class="form-control"></td>

            <td>
                <select name="risk[${i}][department]" id="dept_${i}"
                class="form-control select2 specificDepartment_Risk">
                <option value="">Select Department</option>
                </select>
                <input type="hidden" name="risk[${i}][department_old]" id="dept_old_${i}">
            </td>
            <td><input type="text" name="risk[${i}][activity]" class="form-control"></td>
            <td>
                <div id="hazard_block_${i}">
                <div class="d-flex">
                    <input type="text" name="risk[${i}][hazard][]" class="form-control me-1">
                    <button type="button" class="btn btn-success btn-sm" onclick="add_hazard(${i})">+</button>
                </div>
                </div>
            </td>
            <td>
                <select name="risk[${i}][severity]" id="seve_${i}" class="form-control" onchange="getriskmatrix(${i})">
                <?php $__currentLoopData = $severity; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($k); ?>"><?php echo e($v); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </td>
            <td>
                <select name="risk[${i}][likelihood]" id="likel_${i}" class="form-control" onchange="getriskmatrix(${i})">
                <?php $__currentLoopData = $likelihood; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($k); ?>"><?php echo e($v); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </td>
            <td>
                <input type="hidden" name="risk[${i}][risk_rate]" id="risk_val_${i}">
                <div id="risk_val_show_${i}"></div>
            </td>
            <td>
                <input type="hidden" name="risk[${i}][color_code]" id="color_${i}">
                <div id="risk_clr_${i}" style="height:20px;"></div>
            </td>
            <td>
                <div id="latest_action_block_${i}">
                <div class="d-flex mb-1">
                    <input type="text" name="risk[${i}][latest_action][]" class="form-control me-1">
                    <button type="button" class="btn btn-success btn-sm" onclick="add_latest_action(${i})">+</button>
                </div>
                </div>
            </td>
            <td>
                <div id="required_action_block_${i}">
                <div class="d-flex mb-1">
                    <input type="text" name="risk[${i}][required_action][]" class="form-control me-1">
                    <button type="button" class="btn btn-success btn-sm" onclick="add_required_action(${i})">+</button>
                </div>
                </div>
            </td>
            <td>
                <select name="risk[${i}][hazard_status]" class="form-control select2">
                <?php $__currentLoopData = $statusDatas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($k); ?>"><?php echo e($v); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </td>
            <td>
                <select name="risk[${i}][recommendation]" class="form-control select2 recommendation" data-index="${i}">
                <?php $__currentLoopData = $RecoCntrlDatas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $vr): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($k); ?>"><?php echo e($vr); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <input type="text" name="risk[${i}][rec_yes_text]" class="form-control mt-1 rec-yes-text"
                id="rec_yes_${i}" placeholder="Enter Recommendation" style="display:none;">
            </td>
            <td style="width:100px">
                <select name="risk[${i}][status]" class="form-control select2">
                    <?php $__currentLoopData = $atarStatus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($k); ?>"><?php echo e($v); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </td>
            <td>
                <button type="button" class="btn btn-danger btn-sm" onclick="remove_row(${i})">X</button>
            </td>
            </tr>
        `;

            $('#risk_body').append(row);


            $(`#row_${i} .select2`).select2({
                width: '100%'
            });


            if (typeof fillDeptForNewRow === "function") {
                fillDeptForNewRow(i);
            }

            if ($('#hiraadd').data('validator')) {
                addRiskRowRules(i);
            }

            rowCount++;
        }


        /* REMOVE ROW */
        function remove_row(i) {
            $('#row_' + i).remove();
        }


        function fillDeptForNewRow(i) {

            let select = $('#dept_' + i);

            if (select.hasClass("select2-hidden-accessible")) {
                select.select2('destroy');
            }

            select.html(deptOptionsHtml);

            select.select2({ width: '100%' });
        }
        function add_hazard(i) {
            const html = `
                <div class="d-flex mt-1">
                <input type="text" name="risk[${i}][hazard][]" class="form-control me-1">
                <button type="button" class="btn btn-danger btn-sm" onclick="$(this).parent().remove()">-</button>
                </div>
            `;
            $('#hazard_block_' + i).append(html);


            $(`#hazard_block_${i} input[name="risk[${i}][hazard][]"]:last`).rules("add", {
                required: true,
                messages: {
                    required: "Hazard required"
                }
            });
        }

        function add_latest_action(i) {
            const html = `
                <div class="d-flex mb-1">
                <input type="text" name="risk[${i}][latest_action][]" class="form-control me-1">
                <button type="button" class="btn btn-danger btn-sm" onclick="$(this).parent().remove()">-</button>
                </div>
            `;
            $('#latest_action_block_' + i).append(html);

            $(`#latest_action_block_${i} input[name="risk[${i}][latest_action][]"]:last`).rules("add", {
                required: true,
                messages: {
                    required: "Latest Action required"
                }
            });
        }

        function add_required_action(i) {
            const html = `
                <div class="d-flex mb-1">
                <input type="text" name="risk[${i}][required_action][]" class="form-control me-1">
                <button type="button" class="btn btn-danger btn-sm" onclick="$(this).parent().remove()">-</button>
                </div>
            `;
            $('#required_action_block_' + i).append(html);

            $(`#required_action_block_${i} input[name="risk[${i}][required_action][]"]:last`).rules("add", {
                required: true,
                messages: {
                    required: "Required Action required"
                }
            });
        }

        /* RISK MATRIX AJAX */
        function getriskmatrix(i) {

            let sev = $('#seve_' + i).val();
            let lik = $('#likel_' + i).val();

            if (sev && lik) {
                $.post("<?php echo e(admin_url('hira/getRiskMatrixColor')); ?>", {
                    seve_val: sev,
                    likel_val: lik
                }, function(res) {
                    if (res.status) {
                        $('#risk_val_' + i).val(res.risk_rate);
                        $('#color_' + i).val(res.clr_code);
                        $('#risk_val_show_' + i).html(res.risk_rate);
                        $('#risk_clr_' + i).css('background-color', res.clr_code);
                    }
                }, 'json');
            }
        }

        $(document).on('change', '.recommendation', function() {

            let index = $(this).data('index');
            let value = $(this).val();


            if (value == '2') {
                $('#rec_yes_' + index).show().attr('required', true);
            } else {
                $('#rec_yes_' + index)
                    .hide()
                    .val('')
                    .removeAttr('required');
            }
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\admin\hira_management\add.blade.php ENDPATH**/ ?>