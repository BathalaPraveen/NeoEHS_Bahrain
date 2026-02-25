<?php $__env->startSection('title', 'Hira Edit Form'); ?>
<?php $__env->startSection('pageurl', admin_url('hira/list')); ?>
<?php $__env->startSection('content'); ?>


    <?php $__env->startPush('style'); ?>
        <style>
            .require::after {
                content: ' *';
                color: red;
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
                min-width: 120px;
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
                            <li class="breadcrumb-item" aria-current="page">HIRA</li>
                            <li class="breadcrumb-item" aria-current="page">HIRA Form</li>
                            <li class="breadcrumb-item active" aria-current="page">HIRA Edit Form</li>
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
                                            <h5 class="card-title">HIRA Edit Form</h5>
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
                                <form id="hiraedit" novalidate method="POST" action="<?php echo e(admin_url('hira/edit/submit')); ?>"
                                    autocomplete="off" enctype="multipart/form-data" novalidate>

                                    <div class="p-4 border rounded">
                                        <?php echo csrf_field(); ?>
                                        <div class="row g-3">

                                            <div class="container-bg">
                                                <h5>HSE Observer Details</h5>
                                            </div>
                                            <input type="hidden" name="id" id="id"
                                                value="<?php echo e(encryptId($hiraData->main_auto_id)); ?>">

                                            <div class="col-md-4 form-input">
                                                <label class="form-label">HSE Observer</label>
                                                <input type="text" readonly name="reporter" id='reporter'
                                                    class="form-control" value="<?php echo e(getUsername($hiraData->reporter_id)); ?>">
                                            </div>


                                            <div class="col-md-4 form-input" style="display:none;">
                                                <label class="form-label">Reporter ID </label>
                                                <input type="text" readonly name="reporter_id" id='reporter_id'
                                                    class="form-control" value="<?php echo e($hiraData->reporter_id); ?>">
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label class="form-label"><?php echo e(__('common.des_name')); ?></label>
                                                <input type="text" readonly name="DES_NAME" id='DES_NAME'
                                                    class="form-control"
                                                    value="<?php echo e(getUserdesignation($hiraData->reporter_designation_id)); ?>">
                                            </div>

                                            <div class="col-md-4 form-input">
                                                <label class="form-label">Reported Date and Time</label>
                                                <input type="text" readonly name="report_datetime" id='report_datetime'
                                                    class="form-control"
                                                    value="<?php echo e(Displaydatetimeformat($hiraData->reported_datetime)); ?>">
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
                                                            <?php if($hiraData->fk_company_id == $list->id): ?> selected <?php endif; ?>>
                                                            <?php echo e($list->company_name); ?>

                                                        </option>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                </select>
                                                <span class="text-danger cont_company_error"
                                                    style="font-size: 12px;"></span>
                                                    <input type="hidden" id="cont_company" name="cont_company" value="<?php echo e($hiraData->main_auto_id); ?>">
                                            </div>


                                            <div class="col-md-4 form-input">
                                                <label class="form-label require"><?php echo e(__('common.loc_name')); ?></label>
                                                <select name="cont_location" id="cont_location"
                                                    class=" form-control select2" disabled style="width: 100%">
                                                    <option value=""><?php echo e(__('common.select_loc')); ?></option>
                                                </select>
                                                <span class="text-danger cont_location_error"
                                                    style="font-size: 12px;"></span>
                                                <input type="hidden" id="cont_location" name="cont_location" value="<?php echo e($hiraData->fk_company_id); ?>">
                                            </div>


                                            <div class="col-md-4 form-input">
                                                <label class="form-label require"><?php echo e(__('common.unit_name')); ?></label>
                                                <select name="cont_unit" id="cont_unit" class=" form-control select2"
                                                    disabled style="width: 100%">
                                                    <option value=""><?php echo e(__('common.select_unit')); ?></option>
                                                </select>
                                                <span class="text-danger cont_unit_error" style="font-size: 12px;"></span>
                                                <input type="hidden" id="cont_unit" name="cont_unit" value="<?php echo e($hiraData->fk_unit_id); ?>">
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
                                                <select name="fk_project_id" id="fk_project_id" disabled
                                                    class="form-control select2" style="width: 100%">
                                                    <option value="">Select Project</option>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $ProjectList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $list): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                        <option value="<?php echo e(encryptId($list->id)); ?>"
                                                            <?php if($hiraData->fk_project_id == $list->id): ?> selected <?php endif; ?>>
                                                            <?php echo e($list->project_name); ?>

                                                        </option>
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
                                                <input type="text" name="doc_no" id="doc_no" class="form-control"
                                                    value="<?php echo e($hiraData->hira_no); ?>">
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
                                                <textarea name="activity_details" id="activity_details" class="form-control" rows="3"><?php echo e($hiraData->activity_details); ?></textarea>
                                                <span class="text-danger small"></span>
                                            </div>

                                            <!-- Issue No -->
                                            <div class="col-md-3 form-input">
                                                <label class="form-label require">Issue No</label>
                                                <input type="text" name="issue_no" id="issue_no"
                                                    class="form-control" value="<?php echo e($hiraData->hira_no); ?>">
                                                <span class="text-danger small"></span>
                                            </div>

                                            <!-- Issue Date -->
                                            <div class="col-md-3 form-input">
                                                <label class="form-label require">Issue Date</label>
                                                <input type="text" name="issue_date" id="issue_date"
                                                    class="form-control"
                                                    value="<?php echo e($hiraData->hira_issue_date ? Displaydateformat($hiraData->hira_issue_date) : ''); ?>">
                                                <span class="text-danger small"></span>
                                            </div>

                                            <!-- Revision No -->
                                            <div class="col-md-3 form-input">
                                                <label class="form-label require">Revision No</label>
                                                <input type="text" name="revision_no" id="revision_no"
                                                    class="form-control" value="<?php echo e($hiraData->hira_revision_no); ?>">
                                                <span class="text-danger small"></span>
                                            </div>

                                            <!-- Revision Date -->
                                            <div class="col-md-3 form-input">
                                                <label class="form-label require">Revision Date</label>
                                                <input type="text" name="revision_date" id="revision_date"
                                                    class="form-control"
                                                    value="<?php echo e($hiraData->hira_revision_date ? Displaydateformat($hiraData->hira_revision_date) : ''); ?>">
                                                <span class="text-danger small"></span>
                                            </div>

                                        </div>


                                        <div class="table-responsive risk-table-wrapper mt-5">
                                            <table class="table table-bordered table-nowrap" id="risk_table">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>HIRA No</th>
                                                        <th>Department</th>
                                                        <th>Activity</th>
                                                        <th>Hazard</th>
                                                        <th>S</th>
                                                        <th>L</th>
                                                        <th>RR</th>
                                                        <th>Risk Level</th>
                                                        <th>Latest Action</th>
                                                        <th>Required Action</th>
                                                        <th>Status</th>
                                                        <th>Recommendation (ATAR)</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>

                                                <tbody id="risk_body">
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $risks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $risk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                        <tr id="row_<?php echo e($i); ?>">

                                                            <input type="hidden"
                                                                name="risk[<?php echo e($i); ?>][risk_id]"
                                                                value="<?php echo e($risk->rp_auto_id); ?>">

                                                            <td>
                                                                <input type="text"
                                                                    name="risk[<?php echo e($i); ?>][hira_no]"
                                                                    class="form-control"
                                                                    value="<?php echo e($risk->hira_sub_num); ?>">
                                                            </td>

                                                            <td>
                                                                <input type="hidden"
                                                                    name="risk[<?php echo e($i); ?>][department_old]"
                                                                    id="dept_old_<?php echo e($i); ?>"
                                                                    value="<?php echo e(encryptId($risk->fk_dept_id)); ?>">

                                                                <select name="risk[<?php echo e($i); ?>][department]"
                                                                    id="dept_<?php echo e($i); ?>"
                                                                    class="form-control select2 specificDepartment_Risk">

                                                                </select>
                                                            </td>


                                                            <td>
                                                                <input type="text"
                                                                    name="risk[<?php echo e($i); ?>][activity]"
                                                                    class="form-control"
                                                                    value="<?php echo e($risk->aps_details); ?>">
                                                            </td>
                                                            <td>
                                                                <div id="hazard_block_<?php echo e($i); ?>">
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $risk->hazards; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hz): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                        <div class="d-flex mb-1 hazard-row"
                                                                            data-id="<?php echo e($hz->haz_id); ?>">
                                                                            <input type="text"
                                                                                name="risk[<?php echo e($i); ?>][hazard_name][]"
                                                                                class="form-control me-1"
                                                                                value="<?php echo e($hz->hazard_name); ?>">
                                                                            <input type="hidden"
                                                                                name="risk[<?php echo e($i); ?>][haz_hidden_id][]"
                                                                                value="<?php echo e($hz->haz_id); ?>">
                                                                            <button type="button"
                                                                                class="btn btn-danger btn-sm remove-existing-hazard">-</button>
                                                                        </div>
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

                                                                    <button type="button" class="btn btn-success btn-sm"
                                                                        onclick="add_hazard(<?php echo e($i); ?>)">+</button>
                                                                </div>
                                                            </td>

                                                            <td>
                                                                <select name="risk[<?php echo e($i); ?>][severity]"
                                                                    id="seve_<?php echo e($i); ?>" class="form-control"
                                                                    onchange="getriskmatrix(<?php echo e($i); ?>)">
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $severity; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                        <option value="<?php echo e($k); ?>"
                                                                            <?php echo e($risk->severity == $k ? 'selected' : ''); ?>>
                                                                            <?php echo e($v); ?></option>
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                                </select>
                                                            </td>

                                                            <td>
                                                                <select name="risk[<?php echo e($i); ?>][likelihood]"
                                                                    id="likel_<?php echo e($i); ?>" class="form-control"
                                                                    onchange="getriskmatrix(<?php echo e($i); ?>)">
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $likelihood; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                        <option value="<?php echo e($k); ?>"
                                                                            <?php echo e($risk->likelihood == $k ? 'selected' : ''); ?>>
                                                                            <?php echo e($v); ?></option>
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                                </select>
                                                            </td>
                                                            <td>
                                                                <input type="hidden"
                                                                    name="risk[<?php echo e($i); ?>][risk_rate]"
                                                                    id="risk_val_<?php echo e($i); ?>"
                                                                    value="<?php echo e($risk->fk_risk_rate); ?>">
                                                                <div id="risk_val_show_<?php echo e($i); ?>">
                                                                    <?php echo e($risk->fk_risk_rate); ?></div>
                                                            </td>

                                                            <td>
                                                                <input type="hidden"
                                                                    name="risk[<?php echo e($i); ?>][color_code]"
                                                                    id="color_<?php echo e($i); ?>"
                                                                    value="<?php echo e($risk->fk_risk_level_col_code); ?>">
                                                                <div id="risk_clr_<?php echo e($i); ?>"
                                                                    style="height:20px;background:<?php echo e($risk->fk_risk_level_col_code); ?>">
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div id="latest_action_block_<?php echo e($i); ?>">
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $risk->latestActions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $la): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                        <div class="d-flex mb-1 latest-action-row"
                                                                            data-id="<?php echo e($la->cause_auto_id); ?>">
                                                                            <input type="text"
                                                                                name="risk[<?php echo e($i); ?>][latest_action][]"
                                                                                value="<?php echo e($la->cause_name); ?>">
                                                                            <input type="hidden"
                                                                                name="risk[<?php echo e($i); ?>][latest_action_id][]"
                                                                                value="<?php echo e($la->cause_auto_id); ?>">
                                                                            <button type="button"
                                                                                class="btn btn-danger btn-sm remove-existing-latest-action">-</button>
                                                                        </div>
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                                    <button type="button" class="btn btn-success btn-sm"
                                                                        onclick="add_latest_action(<?php echo e($i); ?>)">+</button>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div id="required_action_block_<?php echo e($i); ?>">
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $risk->requiredActions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ra): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                        <div class="d-flex mb-1 required-row"
                                                                            data-id="<?php echo e($ra->control_auto_id); ?>">
                                                                            <input type="text"
                                                                                name="risk[<?php echo e($i); ?>][required_action][]"
                                                                                value="<?php echo e($ra->control_name); ?>">
                                                                            <input type="hidden"
                                                                                name="risk[<?php echo e($i); ?>][required_action_id][]"
                                                                                value="<?php echo e($ra->control_auto_id); ?>">
                                                                            <button type="button"
                                                                                class="btn btn-danger btn-sm remove-existing-required-action">-</button>
                                                                        </div>
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                                    <button type="button" class="btn btn-success btn-sm"
                                                                        onclick="add_required_action(<?php echo e($i); ?>)">+</button>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <select name="risk[<?php echo e($i); ?>][hazard_status]"
                                                                    class="form-control">
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $statusDatas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                        <option value="<?php echo e($k); ?>"
                                                                            <?php echo e($risk->fk_haz_type_id == $k ? 'selected' : ''); ?>>
                                                                            <?php echo e($v); ?>

                                                                        </option>
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                                </select>
                                                            </td>

                                                            <td>
                                                                <select name="risk[<?php echo e($i); ?>][recommendation]"
                                                                    class="form-control recommendation"
                                                                    data-index="<?php echo e($i); ?>">
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $RecoCntrlDatas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                        <option value="<?php echo e($k); ?>"
                                                                            <?php echo e($risk->recommened_control == $k ? 'selected' : ''); ?>>
                                                                            <?php echo e($v); ?>

                                                                        </option>
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                                </select>

                                                                <input type="text"
                                                                    name="risk[<?php echo e($i); ?>][rec_yes_text]"
                                                                    id="rec_yes_<?php echo e($i); ?>"
                                                                    class="form-control mt-1 rec-yes-text"
                                                                    value="<?php echo e($risk->recommened_control_text); ?>"
                                                                    style="<?php echo e($risk->recommened_control == 2 ? '' : 'display:none'); ?>">
                                                            </td>

                                                              <td>
                                                                <select name="risk[<?php echo e($i); ?>][status]"
                                                                    class="form-control">
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $atarStatus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                        <option value="<?php echo e($k); ?>"
                                                                            <?php echo e($risk->risk_pro_end_status == $k ? 'selected' : ''); ?>>
                                                                            <?php echo e($v); ?>

                                                                        </option>
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                                </select>
                                                            </td>
                                                            <td>
                                                                <button type="button"
                                                                    class="btn btn-danger btn-sm remove-risk-row"
                                                                    data-risk-id="<?php echo e($risk->rp_auto_id); ?>"
                                                                    data-row="#row_<?php echo e($i); ?>">
                                                                    X
                                                                </button>
                                                            </td>


                                                        </tr>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                </tbody>
                                            </table>
                                        </div>

                                        <div class="text-end mt-3">
                                            <button type="button" class="btn btn-secondary" onclick="add_more()">
                                                + Add Row
                                            </button>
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
                                    <button type="button" id="drafted" attr_drft="0"
                                        class="btn btn-info"><?php echo e(__('common.draft')); ?></button>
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
        $(document).ready(function() {
            $('#resetform').on('click', function(e) {
                e.preventDefault();
                location.reload();
            });
        });

        $(document).ready(function() {
            $("#issue_date, #revision_date").datepicker({
                dateFormat: "yy-mm-dd",
                changeMonth: true,
                changeYear: true,
                maxDate: 0 // optional → disable future dates
            });
        });
        $(document).ready(function() {
            var initialCompanyId = $('#cont_company').val();
            var preselectedLocationId = "<?php echo e(encryptId($hiraData->fk_location_id) ?? '0'); ?>";
            var preselectedUnitId = "<?php echo e(encryptId($hiraData->fk_unit_id) ?? '0'); ?>";
            var preselectedDepartmentId = "<?php echo e(encryptId($hiraData->fk_department_id) ?? '0'); ?>";
            var preselectedreview_by = "<?php echo e($hiraData->review_by ?? '0'); ?>";
            if (initialCompanyId) {
                fetchLocations(initialCompanyId, preselectedLocationId, function() {
                    var cont_location = preselectedLocationId;
                    fetchUnits(cont_location, preselectedUnitId, function() {
                        var cont_unit = preselectedUnitId;
                        fetchDepartments(cont_unit, preselectedDepartmentId);
                    });
                });
                 fetchReviewer(initialCompanyId, preselectedreview_by);   // <<< ADD THIS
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
                            console.log("Fetched Locations:", data);
                            console.log("Preselected Location ID:", preselectedLocationId);

                            $('#cont_location').empty().append(
                                '<option value="">Select Location</option>');
                            $.each(data, function(key, value) {
                                console.log("Comparing:", value.id, "with",
                                    preselectedLocationId);
                                var selected = (String(value.id).trim() === String(
                                    preselectedLocationId).trim()) ? 'selected' : '';
                                console.log("Result:", selected);
                                $('#cont_location').append('<option value="' + value.id + '" ' +
                                    selected + '>' + value.name + '</option>');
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

          function fetchReviewer(initialCompanyId, preselectedreview_by, callback) {
                if (initialCompanyId) {
                    $.ajax({
                        url: "<?php echo e(admin_url('employee/getReviewer/')); ?>" + initialCompanyId,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            $('#review_by').empty().append(
                                '<option value="">Select Reviwer</option>');
                            $.each(data, function(key, value) {

                                var selected = (value.user_id == preselectedreview_by) ?
                                    'selected' : '';
                                $('#review_by').append('<option value="' + value.user_id + '" ' +
                                    selected + '>' + value.emp_name + '</option>');
                            });
                            if (callback) callback();
                        }
                    });
                } else {
                    $('#review_by').empty().append('<option value="">Select Reviwer</option>');
                }
            }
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

            function addRiskRowRules(i) {
                const req = (msg) => ({
                    required: true,
                    messages: {
                        required: msg
                    }
                });

                $(`[name="risk[${i}][hira_no]"]`).rules("add", req("HIRA No required"));
                $(`[name="risk[${i}][department]"]`).rules("add", req("Select Department"));
                $(`[name="risk[${i}][activity]"]`).rules("add", req("Activity required"));

                // first hazard input required (your first row uses hazard[] but add_hazard uses hazard_name[])
                let hz1 = $(`[name="risk[${i}][hazard][]"]`).first();
                let hz2 = $(`[name="risk[${i}][hazard_name][]"]`).first();
                if (hz1.length) hz1.rules("add", req("Hazard required"));
                if (hz2.length) hz2.rules("add", req("Hazard required"));

                $(`[name="risk[${i}][severity]"]`).rules("add", req("Select Severity"));
                $(`[name="risk[${i}][likelihood]"]`).rules("add", req("Select Likelihood"));
                $(`[name="risk[${i}][status]"]`).rules("add", req("Select Status"));
                $(`[name="risk[${i}][recommendation]"]`).rules("add", req("Select Recommendation"));

                // latest/required action - first input required
                $(`[name="risk[${i}][latest_action][]"]`).first().rules("add", req("Latest Action required"));
                $(`[name="risk[${i}][required_action][]"]`).first().rules("add", req("Required Action required"));
            }

            function addRiskRulesForAllRows() {
                $('#risk_body tr[id^="row_"]').each(function() {
                    const id = $(this).attr('id'); // row_0
                    const i = parseInt(id.split('_')[1], 10);
                    addRiskRowRules(i);
                });
            }

            function initializeValidation(isDraft) {

                if ($('#hiraedit').data('validator')) {
                    $('#hiraedit').validate().destroy();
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
                        },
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
                            required: "Issue No Description is Required"
                        },
                        issue_date: {
                            required: "Issue Date required"
                        },
                        revision_no: {
                            required: "Revision No is Required"
                        },
                        revision_date: {
                            required: "Revision Date is Required"
                        },
                    });
                }
                $('#hiraedit').validate({
                    ignore: ":hidden:not(.select2-hidden-accessible)",
                    rules: rules,
                    messages: messages,
                    errorElement: 'span',

                    errorPlacement: function(error, element) {
                        error.addClass('invalid-feedback');
                        error.css('display', 'block');

                        // select2
                        if (element.hasClass('select2-hidden-accessible')) {
                            element.next('.select2-container').after(error);
                            return;
                        }

                        // risk table field
                        if (element.closest('#risk_table').length) {
                            element.after(error);
                            return;
                        }

                        // normal form fields
                        const holder = element.closest('.form-input');
                        if (holder.length) holder.append(error);
                        else element.after(error);
                    },

                    highlight: function(element) {
                        $(element).addClass('is-invalid');
                        if ($(element).hasClass('select2-hidden-accessible')) {
                            $(element).next('.select2-container')
                                .find('.select2-selection')
                                .addClass('is-invalid');
                        }
                    },

                    unhighlight: function(element) {
                        $(element).removeClass('is-invalid');
                        if ($(element).hasClass('select2-hidden-accessible')) {
                            $(element).next('.select2-container')
                                .find('.select2-selection')
                                .removeClass('is-invalid');
                        }
                    },

                    submitHandler: function(form) {
                        form.submit();
                    },
                });

                // add risk rules for existing rows (edit page already has rows)
                if (!isDraft) {
                    addRiskRulesForAllRows();
                }
            }

            $("#drafted").on("click", function(e) {
                e.preventDefault();
                initializeValidation(true);
                if ($("#hiraedit").valid()) {
                    $("#action_type").val(0);
                    $("#hiraedit").submit();
                }
            });
            $(".submit-buttons").on("click", function(e) {
                e.preventDefault();
                initializeValidation(false);
                if ($("#hiraedit").valid()) {
                    console.log('All validations passed, submitting form');
                    $("#action_type").val(1);
                    $("#hiraedit").submit();
                } else {
                    $("#hiraedit").validate().invalid;
                    $.each($("#hiraedit").validate().errorList, function(key, value) {
                        console.log("Invalid field:", value.element.name, "- Error:", value
                            .message);
                    });
                }
            });
        });


        let deptOptionsHtml = '<option value="">Select Department</option>';

        function loadDepartmentsByUnit(unitId) {

            if (!unitId) {
                deptOptionsHtml = '<option value="">Select Department</option>';
                $('.specificDepartment_Risk').html(deptOptionsHtml).trigger('change.select2');
                return;
            }

            $.ajax({
                url: "<?php echo e(admin_url('department/ajax-list')); ?>/" + unitId + "/0",
                type: "GET",
                dataType: "json",
                success: function(data) {

                    deptOptionsHtml = '<option value="">Select Department</option>';
                    $.each(data, function(i, v) {
                        deptOptionsHtml += `<option value="${v.id}">${v.name}</option>`;
                    });

                    // update all current department dropdowns
                    $('.specificDepartment_Risk').each(function() {
                        let $sel = $(this);
                        let idx = $sel.attr('id').split('_')[1];
                        let old = $('#dept_old_' + idx).val(); // only if you have hidden old

                        $sel.html(deptOptionsHtml);

                        if (old) $sel.val(old);

                        $sel.trigger('change.select2');
                    });
                }
            });
        }

        $(document).on('change', '#cont_unit', function() {
            loadDepartmentsByUnit($(this).val());
        });

        // on edit page load
        $(document).ready(function() {
            loadDepartmentsByUnit($('#cont_unit').val());
        });


        let rowCount = <?php echo e(count($risks)); ?>;

        function add_more() {

            let i = rowCount;

            let row = `
      <tr id="row_${i}">
        <td>
            <input type="text" name="risk[${i}][hira_no]" class="form-control">
        </td>
        <td>
            <select name="risk[${i}][department]"
                    id="dept_${i}"
                    class="form-control select2 specificDepartment_Risk">
                <option value="">Select Department</option>
            </select>
        </td>
        <td>
            <input type="text" name="risk[${i}][activity]" class="form-control">
        </td>
        <td>
            <div id="hazard_block_${i}">
                <div class="d-flex mb-1">
                    <input type="text"
                           name="risk[${i}][hazard][]"
                           class="form-control me-1">
                    <button type="button"
                            class="btn btn-success btn-sm"
                            onclick="add_hazard(${i})">+</button>
                </div>
            </div>
        </td>
        <td>
            <select name="risk[${i}][severity]"
                    id="seve_${i}"
                    class="form-control"
                    onchange="getriskmatrix(${i})">
                <?php $__currentLoopData = $severity; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($k); ?>"><?php echo e($v); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </td>
        <td>
            <select name="risk[${i}][likelihood]"
                    id="likel_${i}"
                    class="form-control"
                    onchange="getriskmatrix(${i})">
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
                    <input type="text"
                           name="risk[${i}][latest_action][]"
                           class="form-control me-1">
                    <button type="button"
                            class="btn btn-success btn-sm"
                            onclick="add_latest_action(${i})">+</button>
                </div>
            </div>
        </td>
        <td>
            <div id="required_action_block_${i}">
                <div class="d-flex mb-1">
                    <input type="text"
                           name="risk[${i}][required_action][]"
                           class="form-control me-1">
                    <button type="button"
                            class="btn btn-success btn-sm"
                            onclick="add_required_action(${i})">+</button>
                </div>
            </div>
        </td>
        <td>
            <select name="risk[${i}][hazard_status]" class="form-control">
                <?php $__currentLoopData = $statusDatas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($k); ?>"><?php echo e($v); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </td>
        <td>
            <select name="risk[${i}][recommendation]"
                    class="form-control recommendation"
                    data-index="${i}">
                <?php $__currentLoopData = $RecoCntrlDatas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($k); ?>"><?php echo e($v); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <input type="text"
                   name="risk[${i}][rec_yes_text]"
                   id="rec_yes_${i}"
                   class="form-control mt-1 rec-yes-text"
                   style="display:none;"
                   placeholder="Enter Recommendation">
        </td>
          <td>
            <select name="risk[${i}][status]" class="form-control select2">
                <?php $__currentLoopData = $atarStatus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($k); ?>"><?php echo e($v); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </td>
        <td>
            <button type="button"
                    class="btn btn-danger btn-sm"
                    onclick="remove_row(${i})">X</button>
        </td>
    </tr>
    `;

            $('#risk_body').append(row);
            $('#dept_' + i).html(deptOptionsHtml).trigger('change.select2');
            $('#dept_' + i).select2();

            // init select2 only inside new row
            $(`#row_${i} .select2`).select2({
                width: '100%'
            });

            // add rules for new row (only if validator exists)
            if ($('#hiraedit').data('validator')) {
                addRiskRowRules(i);
            }


            rowCount++;
        }

        /* =========================
         ADD HAZARD
        ========================== */
        function add_hazard(i) {
            $('#hazard_block_' + i).append(`
      <div class="d-flex mb-1 hazard-row">
          <input type="text" name="risk[${i}][hazard_name][]" class="form-control me-1">
          <input type="hidden" name="risk[${i}][haz_hidden_id][]" value="">
          <button type="button" class="btn btn-danger btn-sm"
                  onclick="$(this).closest('.hazard-row').remove()">-</button>
      </div>
    `);

            // add required rule for newly added hazard input
            $(`#hazard_block_${i} input[name="risk[${i}][hazard][]"]:last`).rules("add", {
                required: true,
                messages: {
                    required: "Hazard required"
                }
            });
        }


        function add_latest_action(i) {
            $('#latest_action_block_' + i).append(`
      <div class="d-flex mb-1">
        <input type="text" name="risk[${i}][latest_action][]" class="form-control me-1">
        <input type="hidden" name="risk[${i}][latest_action_id][]" value="">
        <button type="button" class="btn btn-danger btn-sm"
                onclick="$(this).parent().remove()">-</button>
      </div>
    `);

            $(`#latest_action_block_${i} input[name="risk[${i}][latest_action][]"]:last`).rules("add", {
                required: true,
                messages: {
                    required: "Latest Action required"
                }
            });
        }

        function add_required_action(i) {
            $('#required_action_block_' + i).append(`
      <div class="d-flex mb-1">
        <input type="text" name="risk[${i}][required_action][]" class="form-control me-1">
        <input type="hidden" name="risk[${i}][required_action_id][]" value="">
        <button type="button" class="btn btn-danger btn-sm"
                onclick="$(this).parent().remove()">-</button>
      </div>
    `);

            $(`#required_action_block_${i} input[name="risk[${i}][required_action][]"]:last`).rules("add", {
                required: true,
                messages: {
                    required: "Required Action required"
                }
            });
        }


        function getriskmatrix(i) {

            let sev = $('#seve_' + i).val();
            let lik = $('#likel_' + i).val();

            if (sev && lik) {
                $.post("<?php echo e(admin_url('hira/getRiskMatrixColor')); ?>", {
                    seve_val: sev,
                    likel_val: lik,
                    _token: "<?php echo e(csrf_token()); ?>"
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

            if (value == '2') { // YES
                $('#rec_yes_' + index)
                    .show()
                    .attr('required', true);
            } else {
                $('#rec_yes_' + index)
                    .hide()
                    .val('')
                    .removeAttr('required');
            }
        });

        $(document).ready(function() {

            // Auto-show recommendation YES fields (EDIT MODE)
            $('.recommendation').each(function() {
                let index = $(this).data('index');
                let value = $(this).val();

                if (value == '2') {
                    $('#rec_yes_' + index)
                        .show()
                        .attr('required', true);
                }
            });

        });

        function minOneRow(blockSelector, rowSelector, removeBtnSelector) {

            $(blockSelector).each(function() {

                let $block = $(this);

                // only visible rows
                let $rows = $block.find(rowSelector).filter(':visible');

                // FIRST show all remove buttons
                $rows.find(removeBtnSelector).show();

                // if only one row visible, hide that row’s remove button
                if ($rows.length <= 1) {
                    $rows.first().find(removeBtnSelector).hide();
                }
            });
        }


        $(document).ready(function() {
            minOneRow('[id^="hazard_block_"]', '.hazard-row', '.remove-existing-hazard');
            minOneRow('[id^="latest_action_block_"]', '.latest-action-row', '.remove-existing-latest-action');
            minOneRow('[id^="required_action_block_"]', '.required-row', '.remove-existing-required-action');
        });

        function refreshMinOneButtons() {
            minOneRow('[id^="hazard_block_"]', '.hazard-row', '.remove-existing-hazard');
            minOneRow('[id^="latest_action_block_"]', '.latest-action-row', '.remove-existing-latest-action');
            minOneRow('[id^="required_action_block_"]', '.required-row', '.remove-existing-required-action');
        }

        $(document).ready(function() {
            refreshMinOneButtons();
        });



        //     $(document).on('click', '.remove-existing-hazard', function() {

        //         let row = $(this).closest('.hazard-row');
        //         let hazardId = row.data('id');

        //         row.hide();

        //         // create hidden input to send deleted ID
        //         row.append(`
    //     <input type="hidden"
    //            name="deleted_hazards[]"
    //            value="${hazardId}">
    // `);
        //     });

        //     $(document).on('click', '.remove-existing-latest-action', function() {

        //         let row = $(this).closest('.latest-action-row');
        //         let id = row.data('id');

        //         row.hide();

        //         row.append(`
    //     <input type="hidden"
    //            name="deleted_latest_actions[]"
    //            value="${id}">
    // `);
        //     });

        //     $(document).on('click', '.remove-existing-required-action', function() {

        //         let row = $(this).closest('.required-row');
        //         let id = row.data('id');

        //         row.hide();

        //         row.append(`
    //     <input type="hidden"
    //            name="deleted_requied_actions[]"
    //            value="${id}">
    // `);
        //     });

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $(document).on('click', '.remove-existing-hazard', function() {
            let row = $(this).closest('.hazard-row');
            let hazardId = row.data('id');

            Swal.fire({
                title: 'Are you sure?',
                text: 'This will be removed.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete',
                cancelButtonText: 'Cancel'
            }).then((result) => {

                if (!result.isConfirmed) return;

                $.ajax({
                    url: "<?php echo e(admin_url('hira/hazard_delete')); ?>",
                    type: "POST",
                    dataType: "json",
                    data: {
                        id: hazardId
                    },
                    success: function(res) {
                        if (res.status) {
                            Swal.fire('Deleted!', res.message, 'success');
                            row.remove(); // or row.hide();
                            refreshMinOneButtons();
                        } else {
                            Swal.fire('Error!', 'Delete failed.', 'error');
                        }
                    },
                    error: function() {
                        Swal.fire('Error!', 'Server error. Try again.', 'error');
                    }
                });

            });
        });
        $(document).on('click', '.remove-existing-latest-action', function() {
            let row2 = $(this).closest('.latest-action-row');
            let laId = row2.data('id');

            Swal.fire({
                title: 'Are you sure?',
                text: 'This will be removed.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete',
                cancelButtonText: 'Cancel'
            }).then((result) => {

                if (!result.isConfirmed) return;

                $.ajax({
                    url: "<?php echo e(admin_url('hira/latest_action_delete')); ?>",
                    type: "POST",
                    dataType: "json",
                    data: {
                        id: laId
                    },
                    success: function(res) {
                        if (res.status) {
                            Swal.fire('Deleted!', res.message, 'success');
                            row2.remove(); // or row.hide();
                            refreshMinOneButtons();
                        } else {
                            Swal.fire('Error!', 'Delete failed.', 'error');
                        }
                    },
                    error: function() {
                        Swal.fire('Error!', 'Server error. Try again.', 'error');
                    }
                });

            });
        });
        $(document).on('click', '.remove-existing-required-action', function() {
            let row3 = $(this).closest('.required-row');
            let reqId = row3.data('id');

            Swal.fire({
                title: 'Are you sure?',
                text: 'This will be removed.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete',
                cancelButtonText: 'Cancel'
            }).then((result) => {

                if (!result.isConfirmed) return;

                $.ajax({
                    url: "<?php echo e(admin_url('hira/req_action_delete')); ?>",
                    type: "POST",
                    dataType: "json",
                    data: {
                        id: reqId
                    },
                    success: function(res) {
                        if (res.status) {
                            Swal.fire('Deleted!', res.message, 'success');
                            row3.remove(); // or row.hide();
                            refreshMinOneButtons();
                        } else {
                            Swal.fire('Error!', 'Delete failed.', 'error');
                        }
                    },
                    error: function() {
                        Swal.fire('Error!', 'Server error. Try again.', 'error');
                    }
                });

            });
        });


        function ensureMinOneRiskRow() {
            let count = $('#risk_body').find('tr:visible').length;

            if (count <= 1) {
                // hide delete button if only 1 row
                $('#risk_body').find('.remove-risk-row').hide();
            } else {
                $('#risk_body').find('.remove-risk-row').show();
            }
        }

        $(document).ready(function() {
            ensureMinOneRiskRow();
        });


        $(document).on('click', '.remove-risk-row', function() {

            // stop deleting last remaining row
            if ($('#risk_body').find('tr:visible').length <= 1) {
                Swal.fire("Warning!", "Minimum 1 row is required.", "warning");
                return;
            }

            let riskId = $(this).data('risk-id');
            let rowSel = $(this).data('row');
            let $tr = $(rowSel);

            Swal.fire({
                title: "Are you sure?",
                text: "This Risk row will be deleted.",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes, delete",
                cancelButtonText: "Cancel"
            }).then((result) => {

                if (!result.isConfirmed) return;

                Swal.fire({
                    title: "Please wait..",
                    text: "Deleting...",
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    didOpen: () => Swal.showLoading()
                });

                $.ajax({
                    url: "<?php echo e(admin_url('hira/risk_delete')); ?>",
                    type: "POST",
                    dataType: "json",
                    data: {
                        risk_id: riskId
                    },
                    success: function(res) {
                        if (res.status) {
                            $tr.remove();
                            Swal.fire("Deleted!", res.msg || "Deleted successfully", "success");
                            ensureMinOneRiskRow(); // ✅ update button visibility
                        } else {
                            Swal.fire("Error!", res.msg || "Delete failed", "error");
                        }
                    },
                    error: function() {
                        Swal.fire("Error!", "Server error. Please try again.", "error");
                    }
                });
            });
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\admin\hira_management\edit.blade.php ENDPATH**/ ?>