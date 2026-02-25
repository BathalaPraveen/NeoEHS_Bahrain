<?php $__env->startSection('title', 'Observation List'); ?>
<?php $__env->startSection('pageurl', admin_url('observation/list')); ?>
<?php $__env->startSection('content'); ?>

<div class="main-content app-content">
    <div class="container-fluid">

        <div class="card page-breadcrumb d-none d-sm-flex p-2 mb-3">
            <div class="">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item">
                            <a href="<?php echo e(admin_url('home')); ?>"><i class="bx bx-home-alt"></i></a>
                        </li>
                        <li class="breadcrumb-item" aria-current="page">Observation</li>
                        <li class="breadcrumb-item active" aria-current="page">Observation List</li>
                    </ol>
                </nav>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card mainCard">
                    <div class="card-header">
                        <div class="d-lg-flex align-items-center gap-3">
                            <div class="position-relative">
                                <h5 class="card-title">Observation List</h5>
                            </div>
                            <div class="ms-auto">
                                <?php if (isset($component)) { $__componentOriginal2381953300fb070ce42418916ede54ba = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2381953300fb070ce42418916ede54ba = $attributes; } ?>
<?php $component = App\View\Components\ButtonAdd::resolve(['href' => ''.e(admin_url('observation/add')).'','dataId' => '','class' => ''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button-add'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\ButtonAdd::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal2381953300fb070ce42418916ede54ba)): ?>
<?php $attributes = $__attributesOriginal2381953300fb070ce42418916ede54ba; ?>
<?php unset($__attributesOriginal2381953300fb070ce42418916ede54ba); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal2381953300fb070ce42418916ede54ba)): ?>
<?php $component = $__componentOriginal2381953300fb070ce42418916ede54ba; ?>
<?php unset($__componentOriginal2381953300fb070ce42418916ede54ba); ?>
<?php endif; ?>
                                <?php if (isset($component)) { $__componentOriginal5a54bbd74bc33de364555fd11507ba2d = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5a54bbd74bc33de364555fd11507ba2d = $attributes; } ?>
<?php $component = App\View\Components\ButtonFilter::resolve(['dataId' => '','class' => 'search me-1','href' => ''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button-filter'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\ButtonFilter::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5a54bbd74bc33de364555fd11507ba2d)): ?>
<?php $attributes = $__attributesOriginal5a54bbd74bc33de364555fd11507ba2d; ?>
<?php unset($__attributesOriginal5a54bbd74bc33de364555fd11507ba2d); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5a54bbd74bc33de364555fd11507ba2d)): ?>
<?php $component = $__componentOriginal5a54bbd74bc33de364555fd11507ba2d; ?>
<?php unset($__componentOriginal5a54bbd74bc33de364555fd11507ba2d); ?>
<?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <input type="hidden" class="" name="dashboard_unit" id="dashboard_unit" value="<?php echo e($unit); ?>">
                    <input type="hidden" class="" name="dashboard_loc" id="dashboard_loc" value="<?php echo e($location); ?>">
                    <input type="hidden" class="" name="dashboard_comp" id="dashboard_comp" value="<?php echo e($company); ?>">
                    <input type="hidden" class="" name="dashboard_dept" id="dashboard_dept" value="<?php echo e($department); ?>">
                    <input type="hidden" class="" name="dashboard_start_date" id="dashboard_start_date" value="<?php echo e($start_date); ?>">
                    <input type="hidden" class="" name="dashboard_end_date" id="dashboard_end_date" value="<?php echo e($end_date); ?>">
                    <input type="hidden" class="" name="dashboard_category" id="dashboard_category" value="<?php echo e($dashboard_category); ?>">
                    <input type="hidden" class="" name="dashboard_month" id="dashboard_month" value="<?php echo e($month); ?>">
                    <input type="hidden" class="" name="dashboard_app_status" id="dashboard_app_status" value="<?php echo e($app_status); ?>">
                    <div class="card-body">
                        <div id="search" class="collapse">
                            <form action="" id="formsearch">
                                <div class="card-body">
                                    <div class="col-md-12">
                                        <div class="row">

                                            <div class="col-md-3 form-input">
                                                <label class="form-label">Select Company</label>
                                                <select name="cont_company" id="cont_company" class=" form-control select2"
                                                    style="width: 100%">
                                                    <option value=""><?php echo e(__('common.select_comp')); ?></option>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $companyList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $company): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                    <option value="<?php echo e(encryptId($company->id)); ?>">
                                                        <?php echo e($company->company_name); ?>

                                                    </option>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                </select>
                                            </div>


                                            <div class="col-md-3 form-input">
                                                <label class="form-label"><?php echo e(__('common.loc_name')); ?></label>
                                                <select name="cont_location" id="cont_location" class=" form-control select2"
                                                    style="width: 100%">
                                                    <option value=""><?php echo e(__('common.select_loc')); ?></option>

                                                </select>
                                            </div>



                                            <div class="col-md-3 form-input">
                                                <label class="form-label"><?php echo e(__('common.unit_name')); ?></label>
                                                <select name="cont_unit" id="cont_unit" class=" form-control select2"
                                                    style="width: 100%">
                                                    <option value=""><?php echo e(__('common.select_unit')); ?></option>

                                                </select>
                                            </div>



                                            <div class="col-md-3 form-input">
                                                <label class="form-label"><?php echo e(__('common.dept_name')); ?></label>
                                                <select name="cont_dept" id="cont_dept" class=" form-control select2"
                                                    style="width: 100%">
                                                    <option value=""><?php echo e(__('common.select_dept')); ?></option>

                                                </select>
                                            </div>


                                            <div class="col-md-3 form-input">
                                                <label class="form-label require">Project </label>
                                                <select name="obs_project_id" id="obs_project_id"
                                                    class=" form-control select2" style="width: 100%">
                                                    <option value="">Select Project </option>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $ProjectList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                    <option value="<?php echo e(encryptId($project->id)); ?>">
                                                        <?php echo e($project->project_name); ?>

                                                    </option>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                </select>
                                            </div>




                                            <div class="col-md-3 form-input">
                                                <label class="form-label ">Responsible Person</label>
                                                <select name="obs_assigner_id" id="obs_assigner_id"
                                                    class="form-control select2" style="width: 100%">
                                                    <option value="">Select Responsible Person</option>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $employeeList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                    <option value="<?php echo e(encryptId($employee->id)); ?>"
                                                        <?php if($employee->emp_name == $employee->id): ?> selected <?php endif; ?>>
                                                        <?php echo e($employee->emp_name); ?>

                                                    </option>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                </select>
                                            </div>

                                            <div class="col-md-3 form-input">
                                                <label class="form-label ">HSE Category</label>
                                                <select name="obs_cat_id" id="obs_cat_id" class=" form-control select2"
                                                    style="width: 100%">
                                                    <option value="">Select HSE Category</option>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $observation_category; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                    <option value="<?php echo e(encryptId($category->hse_id)); ?>">
                                                        <?php echo e($category->hse_cat); ?>

                                                    </option>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                </select>
                                            </div>
                                            <div class="col-md-3 form-input">
                                                <label class="form-label ">Observation Type</label>
                                                <select name="obs_type_id" id="obs_type_id"
                                                    class=" form-control select2" style="width: 100%">
                                                    <option value="">Select Observation Type</option>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $observation_activities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $activities): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                    <option value="<?php echo e(encryptId($activities->hse_id)); ?>">
                                                        <?php echo e($activities->hse_type); ?>

                                                    </option>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                </select>
                                            </div>
                                            <div class="col-md-3 form-input">
                                                <label class="form-label">Risk Rating</label>
                                                <select name="obs_risk_id" id="obs_risk_id"
                                                    class="form-control select2" style="width: 100%">
                                                    <option value="">Select Risk</option>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $risk_rating; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                    <option value="<?php echo e(encryptId($key)); ?>">
                                                        <?php echo e($value); ?>

                                                    </option>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                </select>
                                            </div>

                                            <div class="col-md-3 form-input">
                                                <label class="form-label"><?php echo e(__('common.start_date')); ?></label>
                                                <input type="text" name="start_date" id="start_date"
                                                    class="form-control start_date">
                                            </div>


                                            <div class="col-md-3 form-input">
                                                <label class="form-label"><?php echo e(__('common.end_date')); ?></label>
                                                <input type="text" name="end_date" id="end_date"
                                                    class="form-control end_date">
                                            </div>

                                            <div class="col-md-3 form-input">
                                                <label class="form-label"><?php echo e(__('common.status')); ?></label>
                                                <select name="obs_app_status" id="obs_app_status"
                                                    class="form-control select2" style="width: 100%">
                                                    <option value="">Select Status</option>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $obs_status; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stus): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                    <option value="<?php echo e(encryptId($stus->status_id)); ?>">
                                                        <?php echo e($stus->status_text); ?>

                                                    </option>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                </select>
                                            </div>


                                            <div class="col-md-3 form-input">
                                                <label class="form-label">Main Status</label>
                                                <select name="main_status" id="main_status"
                                                    class="form-control select2" style="width: 100%">
                                                    <option value="">Select Status</option>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $main_status; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                    <option value="<?php echo e(encryptId($key)); ?>">
                                                        <?php echo e($value); ?>

                                                    </option>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

                                                </select>
                                            </div>


                                            <div class="col-md-3 mt-3 mb-3 d-flex align-items-end gap-2">
                                                <?php if (isset($component)) { $__componentOriginal1b2f996b78493ff47c09ad9b5b813180 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1b2f996b78493ff47c09ad9b5b813180 = $attributes; } ?>
<?php $component = App\View\Components\ButtonSearch::resolve(['class' => 'me-2'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button-search'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\ButtonSearch::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal1b2f996b78493ff47c09ad9b5b813180)): ?>
<?php $attributes = $__attributesOriginal1b2f996b78493ff47c09ad9b5b813180; ?>
<?php unset($__attributesOriginal1b2f996b78493ff47c09ad9b5b813180); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal1b2f996b78493ff47c09ad9b5b813180)): ?>
<?php $component = $__componentOriginal1b2f996b78493ff47c09ad9b5b813180; ?>
<?php unset($__componentOriginal1b2f996b78493ff47c09ad9b5b813180); ?>
<?php endif; ?>
                                                <?php if (isset($component)) { $__componentOriginalb720666b224a65d75384b6acce3e14b7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb720666b224a65d75384b6acce3e14b7 = $attributes; } ?>
<?php $component = App\View\Components\ButtonReset::resolve(['class' => ''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button-reset'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\ButtonReset::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalb720666b224a65d75384b6acce3e14b7)): ?>
<?php $attributes = $__attributesOriginalb720666b224a65d75384b6acce3e14b7; ?>
<?php unset($__attributesOriginalb720666b224a65d75384b6acce3e14b7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalb720666b224a65d75384b6acce3e14b7)): ?>
<?php $component = $__componentOriginalb720666b224a65d75384b6acce3e14b7; ?>
<?php unset($__componentOriginalb720666b224a65d75384b6acce3e14b7); ?>
<?php endif; ?>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </form>
                            <hr>
                        </div>

                        <div class="table-responsive">
                            <table id="datatable-list"
                                class="table primary-table-bordered table-bordered table-striped display responsive nowrap w-100 mt-2 datatable-list">
                                <thead class="thead-primary">
                                    <tr>
                                        <th><?php echo e(__('common.sno')); ?></th>
                                        <th>Observation ID</th>
                                        <th><?php echo e(__('common.company_name')); ?></th>
                                        <th><?php echo e(__('common.loc_name')); ?></th>
                                        <th><?php echo e(__('common.unit_name')); ?></th>
                                        <th><?php echo e(__('common.dept_name')); ?></th>
                                        <th>Project</th>
                                        <th>HSE Category</th>
                                        <th>Observation Type</th>
                                        <th>Risk Rating</th>
                                        <th>Target Date</th>
                                        <th>Reported Date & Time </th>
                                        <th><?php echo e(__('common.status')); ?></th>
                                        <th><?php echo e(__('common.action')); ?></th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<?php $__env->stopSection(); ?>
<?php $__env->startPush('script'); ?>
<script type="text/javascript">
    $(document).ready(function() {
        var firstTh = $('.datatable-list thead th:first');
        firstTh.removeClass('sorting_asc');
    });
    $('#start_date').datepicker({
        autoclose: true,
        format: 'dd-mm-yyyy',
        todayHighlight: true
    });

    $('#end_date').datepicker({
        autoclose: true,
        format: 'dd-mm-yyyy',
        todayHighlight: true
    });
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
    $(function() {
        /* Datatable */
        var table = $('.datatable-list').DataTable({
            autoWidth: false,
            responsive: true,
            processing: false,
            serverSide: true,
            searching: true,
            ordering: true,
            stateSave: true,
            dom: 'Bfrtip',
            layout: {
                top2Start: 'buttons',
                top2End: {
                    search: {
                        placeholder: ''
                    }
                },
                topStart: '',
                topEnd: '',
                bottomStart: '',
                bottomEnd: '',
                bottom2Start: 'info',
                bottom2End: 'paging'
            },
            ajax: {
                url: "<?php echo e(admin_url('observation/list')); ?>",
                type: 'POST',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]')
                        .attr('content')
                },
                data: function(d) {
                    d.cont_company = $('#cont_company').val();
                    d.cont_location = $('#cont_location').val();
                    d.cont_unit = $('#cont_unit').val();
                    d.cont_dept = $('#cont_dept').val();
                    d.obs_project_id = $('#obs_project_id').val();
                    d.obs_assigner_id = $('#obs_assigner_id').val();
                    d.obs_cat_id = $('#obs_cat_id').val();
                    d.obs_type_id = $('#obs_type_id').val();
                    d.obs_risk_id = $('#obs_risk_id').val();
                    d.start_date = $('#start_date').val();
                    d.end_date = $('#end_date').val();
                    d.obs_app_status = $('#obs_app_status').val();
                    d.main_status = $('#main_status').val();
                    d.dashboard_comp = $('#dashboard_comp').val();
                    d.dashboard_unit = $('#dashboard_unit').val();
                    d.dashboard_loc = $('#dashboard_loc').val();
                    d.dashboard_dept = $('#dashboard_dept').val();
                    d.dashboard_start_date = $('#dashboard_start_date').val();
                    d.dashboard_end_date = $('#dashboard_end_date').val();
                    d.dashboard_month = $('#dashboard_month').val();
                    d.dashboard_app_status = $('#dashboard_app_status').val();
                    d.dashboard_category = $('#dashboard_category').val();

                }
            },
            columns: [{
                    data: 'DT_RowIndex',
                    orderable: false,
                    searchable: true,
                },
                {
                    data: 'obs_id',
                    name: 'obs_id',
                },
                {
                    data: 'company_name',
                    name: 'company_name',
                },
                {
                    data: 'location_name',
                    name: 'location_name',
                },
                {
                    data: 'unit_name',
                    name: 'unit_name',
                },
                {
                    data: 'department_name',
                    name: 'department_name',
                },
                {
                    data: 'project_name',
                    name: 'project_name',
                }, {
                    data: 'hse_cat',
                    name: 'hse_cat',
                }, {
                    data: 'hse_type',
                    name: 'hse_type',
                },
                {
                    data: 'obs_risk_id',
                    name: 'obs_risk_id',
                },
                {
                    data: 'obs_assigner_target_date',
                    name: 'obs_assigner_target_date',
                },
                {
                    data: 'obs_report_datetime',
                    name: 'obs_report_datetime',
                },
                {
                    data: 'status_text',
                    name: 'status_text',
                },
                {
                    data: 'action',
                    name: 'action',
                    orderable: false,
                },
            ],
            language: {
                paginate: {
                    first: '<i title="<?php echo e(__('common.first')); ?>" class="fa fa-angle-double-left" aria-hidden="true"></i>',
                    last: '<i title="<?php echo e(__('common.last')); ?>" class="fa fa-angle-double-right" aria-hidden="true"></i>',
                    next: '<i title="<?php echo e(__('common.next')); ?>" class="fa fa-angle-right" aria-hidden="true"></i>',
                    previous: '<i title="<?php echo e(__('common.previous')); ?>" class="fa fa-angle-left" aria-hidden="true"></i>',
                },

                "info": "<?php echo e(__('common.dt_info')); ?>",
                "infoEmpty": "<?php echo e(__('common.dt_infoEmpty')); ?>",
                "infoFiltered": "<?php echo e(__('common.dt_infoFiltered')); ?>",
            },
            aLengthMenu: [
                [10, 25, 50, 100],
                [10, 25, 50, 100]
            ],
            buttons: [{
                    extend: 'collection',
                    text: "<?php echo e(__('common.export')); ?>",
                    buttons: [{
                            extend: 'pdf',
                            text: "<?php echo e(__('common.pdf')); ?>",
                            action: function(e, dt, button, config) {
                                var searchValue = $('#datatable-list_filter input').val();
                                cont_company = $('#cont_company').val();
                                cont_location = $('#cont_location').val();
                                cont_unit = $('#cont_unit').val();
                                cont_dept = $('#cont_dept').val();
                                obs_project_id = $('#obs_project_id').val();
                                obs_assigner_id = $('#obs_assigner_id').val();
                                obs_cat_id = $('#obs_cat_id').val();
                                obs_type_id = $('#obs_type_id').val();
                                obs_risk_id = $('#obs_risk_id').val();
                                start_date = $('#start_date').val();
                                end_date = $('#end_date').val();
                                obs_app_status = $('#obs_app_status').val();
                                main_status = $('#main_status').val();
                                dashboard_comp = $('#dashboard_comp').val();
                                dashboard_unit = $('#dashboard_unit').val();
                                dashboard_dept = $('#dashboard_dept').val();
                                dashboard_loc = $('#dashboard_loc').val();
                                dashboard_month = $('#dashboard_month').val();
                                dashboard_start_date = $('#dashboard_start_date').val();
                                dashboard_end_date = $('#dashboard_end_date').val();
                                dashboard_app_status = $('#dashboard_app_status').val();
                                dashboard_category = $('#dashboard_category').val();

                                $(".dt-button").removeClass('processing');
                                $('body').click();
                                window.location.href =
                                    "<?php echo e(admin_url('observation/export/pdf')); ?>" +
                                    '?search=' + searchValue +
                                    '&cont_company=' + cont_company +
                                    '&cont_location=' + cont_location +
                                    '&cont_unit=' + cont_unit +
                                    '&cont_dept=' + cont_dept +
                                    '&obs_project_id=' + obs_project_id +
                                    '&obs_assigner_id=' + obs_assigner_id +
                                    '&obs_cat_id=' + obs_cat_id +
                                    '&obs_type_id=' + obs_type_id +
                                    '&obs_risk_id=' + obs_risk_id +
                                    '&start_date=' + start_date +
                                    '&end_date=' + end_date +
                                    '&obs_app_status=' + obs_app_status +
                                    '&main_status=' + main_status +
                                    '&dashboard_comp=' + encodeURIComponent(dashboard_comp) +
                                    '&dashboard_unit=' + encodeURIComponent(dashboard_unit) +
                                    '&dashboard_dept=' + encodeURIComponent(dashboard_dept) +
                                    '&dashboard_loc=' + encodeURIComponent(dashboard_loc) +
                                    '&dashboard_month=' + encodeURIComponent(dashboard_month) +
                                    '&dashboard_start_date=' + encodeURIComponent(dashboard_start_date) +
                                    '&dashboard_end_date=' + encodeURIComponent(dashboard_end_date) +
                                    '&dashboard_app_status=' + encodeURIComponent(dashboard_app_status) +
                                    '&dashboard_category=' + encodeURIComponent(dashboard_category);

                            }
                        },
                        {
                            extend: 'excel',
                            text: "<?php echo e(__('common.excel')); ?>",
                            action: function(e, dt, button, config) {
                                var searchValue = $('#datatable-list_filter input').val();
                                cont_company = $('#cont_company').val();
                                cont_location = $('#cont_location').val();
                                cont_unit = $('#cont_unit').val();
                                cont_dept = $('#cont_dept').val();
                                obs_project_id = $('#obs_project_id').val();
                                obs_assigner_id = $('#obs_assigner_id').val();
                                obs_cat_id = $('#obs_cat_id').val();
                                obs_type_id = $('#obs_type_id').val();
                                obs_risk_id = $('#obs_risk_id').val();
                                start_date = $('#start_date').val();
                                end_date = $('#end_date').val();
                                obs_app_status = $('#obs_app_status').val();
                                main_status = $('#main_status').val();
                                dashboard_comp = $('#dashboard_comp').val();
                                dashboard_unit = $('#dashboard_unit').val();
                                dashboard_dept = $('#dashboard_dept').val();
                                dashboard_loc = $('#dashboard_loc').val();
                                dashboard_month = $('#dashboard_month').val();
                                dashboard_start_date = $('#dashboard_start_date').val();
                                dashboard_end_date = $('#dashboard_end_date').val();
                                dashboard_app_status = $('#dashboard_app_status').val();
                                dashboard_category = $('#dashboard_category').val();

                                $(".dt-button").removeClass('processing');
                                $('body').click();
                                window.location.href =
                                    "<?php echo e(admin_url('observation/export/excel')); ?>" +
                                    '?search=' + searchValue +
                                    '&cont_company=' + cont_company +
                                    '&cont_location=' + cont_location +
                                    '&cont_unit=' + cont_unit +
                                    '&cont_dept=' + cont_dept +
                                    '&obs_project_id=' + obs_project_id +
                                    '&obs_assigner_id=' + obs_assigner_id +
                                    '&obs_cat_id=' + obs_cat_id +
                                    '&obs_type_id=' + obs_type_id +
                                    '&obs_risk_id=' + obs_risk_id +
                                    '&start_date=' + start_date +
                                    '&end_date=' + end_date +
                                    '&obs_app_status=' + obs_app_status +
                                    '&main_status=' + main_status +
                                    '&dashboard_comp=' + encodeURIComponent(dashboard_comp) +
                                    '&dashboard_unit=' + encodeURIComponent(dashboard_unit) +
                                    '&dashboard_dept=' + encodeURIComponent(dashboard_dept) +
                                    '&dashboard_loc=' + encodeURIComponent(dashboard_loc) +
                                    '&dashboard_month=' + encodeURIComponent(dashboard_month) +
                                    '&dashboard_start_date=' + encodeURIComponent(dashboard_start_date) +
                                    '&dashboard_end_date=' + encodeURIComponent(dashboard_end_date) +
                                    '&dashboard_app_status=' + encodeURIComponent(dashboard_app_status) +
                                    '&dashboard_category=' + encodeURIComponent(dashboard_category);
                            }
                        },
                    ]
                },
                {
                    "extend": 'pageLength',
                    "text": "<?php echo e(__('common.show')); ?> 10 <?php echo e(__('common.records')); ?>"
                }
            ],

        });

        table.on('length.dt', function(e, settings, len) {
            var text = "<?php echo e(__('common.show')); ?> " + len + " <?php echo e(__('common.records')); ?>";
            $('.buttons-page-length').find('span').text(text);
        });
        $(document).on('click', '#searchform', function() {
            table.draw();
        });
        $(document).on('click', '#resetform', function() {
            $('#formsearch .select2').val('');
            $('#formsearch .select2').trigger('change');
            setTimeout(function() {
                table.draw();
            }, 150);
        });

    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\admin\observation\list.blade.php ENDPATH**/ ?>