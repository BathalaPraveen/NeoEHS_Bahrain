<?php $__env->startSection('title', 'Employee List'); ?>
<?php $__env->startSection('pageurl', admin_url('employee/list')); ?>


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
                        <li class="breadcrumb-item" aria-current="page">Employee Management</li>
                        <li class="breadcrumb-item active" aria-current="page">Employee</li>
                    </ol>
                </nav>
            </div>
        </div>
        <input type="hidden" class="" name="dashboard_comp" id="dashboard_comp" value="<?php echo e($company); ?>">
            <input type="hidden" class="" name="dashboard_unit" id="dashboard_unit" value="<?php echo e($unit); ?>">
            <input type="hidden" class="" name="dashboard_loc" id="dashboard_loc" value="<?php echo e($location); ?>">
            <input type="hidden" class="" name="dashboard_department" id="dashboard_department"
                value="<?php echo e($department); ?>">

            <input type="hidden" class="" name="dashboard_start_date" id="dashboard_start_date"
                value="<?php echo e($start_date); ?>">
            <input type="hidden" class="" name="dashboard_end_date" id="dashboard_end_date"
                value="<?php echo e($end_date); ?>">
        <!--end breadcrumb-->

        <div class="row">
            <div class="col-12">

                <div class="card mainCard">
                    <div class="card-body">
                        <div class="card-header">

                            <div class="d-lg-flex align-items-center gap-3">

                                <div class="position-relative">
                                    <h5 class="card-title">Employee List</h5>
                                </div>
                                <div class="ms-auto">


                                     <?php if (isset($component)) { $__componentOriginal2381953300fb070ce42418916ede54ba = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2381953300fb070ce42418916ede54ba = $attributes; } ?>
<?php $component = App\View\Components\ButtonAdd::resolve(['href' => ''.e(admin_url('employee/add')).'','dataId' => '','class' => ''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                                    <!-- <?php if (isset($component)) { $__componentOriginalbbe965853743d607d7360554434d9003 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalbbe965853743d607d7360554434d9003 = $attributes; } ?>
<?php $component = App\View\Components\ButtonImport::resolve(['href' => ''.e(admin_url('employee/import')).''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button-import'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\ButtonImport::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalbbe965853743d607d7360554434d9003)): ?>
<?php $attributes = $__attributesOriginalbbe965853743d607d7360554434d9003; ?>
<?php unset($__attributesOriginalbbe965853743d607d7360554434d9003); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalbbe965853743d607d7360554434d9003)): ?>
<?php $component = $__componentOriginalbbe965853743d607d7360554434d9003; ?>
<?php unset($__componentOriginalbbe965853743d607d7360554434d9003); ?>
<?php endif; ?> -->

                                </div>
                            </div>
                        </div>

                          <div id="search" class="collapse">
                    <form action="" id="formsearch">
                        <div class="card-body">
                            <div class="col-md-12">
                                <div class="row">
                                    
                                    <div class="col-md-3 mb-3 form-input">
                                        <label for="company_id" class="form-label "><?php echo e(__('common.company_name')); ?></label>
                                        <select name="company_id" id="company_id" class=" form-control select2"
                                            style="width: 100%">
                                            <option value=""><?php echo e(__('common.select_comp')); ?></option>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $companyList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $companydata): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                            <option value="<?php echo e(encryptId($companydata->id)); ?>">
                                                <?php echo e($companydata->company_name); ?></option>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-3 mb-3 form-input">
                                        <label for="location_id" class="form-label "><?php echo e(__('common.loc_name')); ?></label>
                                        <select name="location_id" id="location_id" class=" form-control select2"
                                            style="width: 100%">
                                            <option value=""><?php echo e(__('common.select_loc')); ?></option>
                                        </select>
                                    </div>
                                    <div class="col-md-3 mb-3 form-input">
                                        <label for="unit_id" class="form-label "><?php echo e(__('common.unit_name')); ?></label>
                                        <select name="unit_id" id="unit_id" class=" form-control select2"
                                            style="width: 100%">
                                            <option value=""><?php echo e(__('common.select_unit')); ?></option>
                                        </select>
                                    </div>
                                    <div class="col-md-3 mb-3 form-input">
                                        <label for="department_id" class="form-label "><?php echo e(__('common.dept_name')); ?></label>
                                        <select name="department_id" id="department_id"
                                            class=" form-control select2" style="width: 100%">
                                            <option value=""><?php echo e(__('common.select_dept')); ?></option>
                                        </select>
                                    </div>
                                    <div class="col-md-3 mb-3 form-input">
                                                <label for="project_id" class="form-label "><?php echo e(__('common.project_name')); ?></label>
                                                <select name="project_id" id="project_id" class=" form-control select2"
                                                    style="width: 100%">
                                                    <option value=""><?php echo e(__('common.select_proj')); ?></option>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $projectList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                    <option value="<?php echo e(encryptId($project->id)); ?>">
                                                        <?php echo e($project->project_name); ?>

                                                    </option>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                </select>
                                            </div>
                                    <div class="col-md-3 mb-3 form-input">
                                            <label class="form-label"><?php echo e(__('common.user_role')); ?></label>
                                            <select name="role" id="role"
                                                class=" form-control select2" style="width: 100%">
                                                <option value=""><?php echo e(__('common.select_role')); ?></option>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $roleList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                <option value="<?php echo e(encryptId($role->id)); ?>">
                                                    <?php echo e($role->role_name); ?></option>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                            </select>
                                    </div>
                                    <div class="col-md-3 mb-3 form-input">
                                            <label class="form-label"><?php echo e(__('common.des_name')); ?> </label>
                                            <select name="designation" id="designation"
                                                class=" form-control select2" style="width: 100%">
                                                <option value=""><?php echo e(__('common.select_des')); ?></option>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $designationList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $Designation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                <option value="<?php echo e(encryptId($Designation->id)); ?>">
                                                    <?php echo e($Designation->designation_name); ?></option>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                            </select>
                                    </div>
                                    <div class="col-md-3 mb-3 form-input">
                                        <div class="form-group form-input">
                                            <label class="form-label">Start Date</label>
                                            <input type="date" name="start_date" id="start_date"  class="form-control start_date dates">
                                        </div>
                                    </div>
                                    <div class="col-md-3 mb-3 form-input">
                                        <div class="form-group form-input">
                                            <label class="form-label">End Date</label>
                                            <input type="date" name="end_date" id="end_date" class="form-control end_date dates">
                                        </div>
                                    </div>
                                    
                                    
                                    <div class="col-md-3 mb-3 form-input">
                                        <label for="status" class="form-label "><?php echo e(__('common.status')); ?></label>
                                        <select name="status" id="status" style="width: 100%"
                                            class="form-control select2">
                                            <option value="">Select Status</option>
                                            <option value="<?php echo e(encryptId(1)); ?>">Pending</option>
                                            <option value="<?php echo e(encryptId(2)); ?>">Active</option>
                                            <option value="<?php echo e(encryptId(3)); ?>">De-Active</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3 mt-3">
                                           <?php if (isset($component)) { $__componentOriginal1b2f996b78493ff47c09ad9b5b813180 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1b2f996b78493ff47c09ad9b5b813180 = $attributes; } ?>
<?php $component = App\View\Components\ButtonSearch::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
<?php $component = App\View\Components\ButtonReset::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                        <hr />



                        <div class="table-responsive">
                            <table id="datatable-list"
                                class="table primary-table-bordered table-bordered table-striped display responsive nowrap w-100 mt-2 datatable-list">
                                <thead class="thead-primary">
                                    <tr>
                                        <th><?php echo e(__('common.sno')); ?></th>
                                        <th><?php echo e(__('common.emp_id')); ?></th>
                                        <th><?php echo e(__('common.emp_name')); ?></th>
                                        <th><?php echo e(__('common.company_name')); ?></th>
                                        <th><?php echo e(__('common.loc_name')); ?></th>
                                        <th><?php echo e(__('common.unit_name')); ?></th>
                                        <th><?php echo e(__('common.dept_name')); ?></th>
                                        <th><?php echo e(__('common.proj_name')); ?></th>
                                        <th><?php echo e(__('common.user_role')); ?></th>
                                        <th><?php echo e(__('common.des_name')); ?></th>
                                        <th><?php echo e(__('common.status')); ?></th>
                                        <th><?php echo e(__('common.created_date')); ?></th>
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
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content bg-light modal-lg-custom">
                <div class="modal-header btn-primary">
                    <h5 class="modal-title" id="exampleModalLabel">Activate/Deactivate Employee</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="regForm" action="<?php echo e(admin_url('employee/password')); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="id" id="model_emp_id_hidden" value="">
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <div class="form-group">
                                    <label class="form-label" for="emp_id">Employee ID</label>
                                    <input type="text" name="emp_id" id="model_emp_id" class="form-control" value=""
                                        readonly>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="form-group">
                                    <label class="form-label" for="emp_name">Employee Name</label>
                                    <input type="text" name="emp_name" id="model_emp_name" class="form-control"
                                        readonly>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="form-group">
                                    <label class="form-label" for="emp_type">Employee Type</label>
                                    <input type="text" name="emp_type" id="model_emp_type" class="form-control"
                                        readonly>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="form-group">
                                    <label class="form-label" for="designation">Designation</label>
                                    <input type="text" name="designation" id="model_designation" class="form-control"
                                        readonly>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="form-group">
                                    <label class="form-label" for="status">Status</label>
                                    <button type="button" id="model_status_button" class="btn form-control"
                                        style=" border-radius: 7px;"> Status</button>
                                </div>
                            </div>
                        </div>
                        <div id="passwordFields" class="row d-none">
                            <div class="col-md-6 mb-3">
                                <div class="form-group">
                                    <label for="password">New Password</label>
                                    <input type="password" name="password" id="password" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="form-group">
                                    <label for="confirm_password">Confirm Password</label>
                                    <input type="password" name="confirm_password" id="confirm_password"
                                        class="form-control" required>
                                </div>
                            </div>
                            <div class="col-md-4 d-flex justify-content-left">
                                <button type="submit"
                                    style="border-radius: 7px;" name="action"
                                    value="change_password" class="btn btn-primary">Submit</button>
                            </div>
                        </div>
                        <div class="d-flex justify-content-left col-md-4 gap-2 mx-auto">
                            <button type="submit" style="border-radius: 7px; font-size: 14px;" name="action" value="activate"
                                id="activate" class="btn btn-success custom-button">
                                Activate Employee
                            </button>
                            <button type="submit" style="border-radius: 7px; padding: 3px 6px; font-size: 14px;" name="action" value="deactivate"
                                id="deactivate" class="btn btn-danger custom-button">
                                De-Activate Employee
                            </button>
                            <button type="submit" style="border-radius: 7px; padding: 3px 6px; font-size: 14px;" name="action" value="password"
                                id="changePasswordButton" class="btn btn-warning custom-button">
                                Change Password
                            </button>
                        </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->any()): ?>
                        <div class="alert alert-danger mt-3">
                            <ul>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                <li><?php echo e($error); ?></li>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </ul>
                        </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </form>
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

       $(document).on('change', '#company_id', function() {
            var companyId = $(this).val();
            if (companyId) {
                $.ajax({
                    url: "<?php echo e(admin_url('location/ajax-list')); ?>/" + companyId + "/0",
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#location_id').empty().append('<option value="">Select Location</option>');
                        $.each(data, function(key, value) {
                            $('#location_id').append('<option value="' + value.id + '">' + value
                                .name + '</option>');
                        });
                        $('#location_id').trigger('change.');
                    },
                    error: function(xhr) {
                        alert('Error fetching locations. Please try again.');
                    }
                });
            } else {
                $('#location_id').empty().append('<option value="">Select Location</option>');
                $('#location_id').trigger('change.');
            }
        });
        $(document).on('change', '#location_id', function() {
            var locationId = $(this).val();
            if (locationId) {
                $.ajax({
                    url: "<?php echo e(admin_url('unit/ajax-list')); ?>/" + locationId + "/0",
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#unit_id').empty().append('<option value="">Select Unit</option>');
                        $.each(data, function(key, value) {
                            $('#unit_id').append('<option value="' + value.id + '">' + value
                                .name + '</option>');
                        });
                        $('#unit_id').trigger('change.');
                    },
                    error: function(xhr) {
                        alert('Error fetching unit. Please try again.');
                    }
                });
            } else {
                $('#unit_id').empty().append('<option value="">Select Unit</option>');
                $('#unit_id').trigger('change.');
            }
        });
        $(document).on('change', '#unit_id', function () {
            var unitId = $(this).val();
            if (unitId) {
                $.ajax({
                    url: "<?php echo e(admin_url('department/ajax-list')); ?>/" + unitId + "/0",
                    type: 'GET',
                    dataType: 'json',
                    success: function (data) {
                        $('#department_id').empty().append('<option value="">Select Department</option>');
                        $.each(data, function (index, department) {
                            $('#department_id').append(
                                '<option value="' + department.id + '">' + department.name + '</option>'
                            );
                        });
                        $('#department_id').trigger('change');
                    },
                    error: function (xhr, status, error) {
                        console.error("Error fetching departments:", status, error);
                        alert('Error fetching Department. Please try again.');
                    },
                });
            } else {
                $('#department_id').empty().append('<option value="">Select Department</option>');
                $('#department_id').trigger('change');
            }
        });

    function initializeDataTable(stateSave) {
        var tableID = '#datatable-list';
        if ($.fn.DataTable.isDataTable(tableID)) {
            $(tableID).DataTable().destroy();
        }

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
                    url: "<?php echo e(admin_url('employee/list')); ?>",
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]')
                            .attr('content')
                    },
                    data: function(d) {
                        // d.emp_id = $('#emp_id').val();
                        // d.emp_name = $('#emp_name').val();
                        d.company = $('#company_id').val();
                        d.project = $('#project_id').val();
                        d.location = $('#location_id').val();
                        d.unit = $('#unit_id').val();
                        d.department= $('#department_id').val();
                        d.status = $('#status').val();
                        d.role = $('#role').val();
                        d.designation = $('#designation').val();
                        d.start_date = $('#start_date').val();
                        d.end_date = $('#end_date').val();
                         d.dashboard_comp = $('#dashboard_comp').val();
                        d.dashboard_unit = $('#dashboard_unit').val();
                        d.dashboard_loc = $('#dashboard_loc').val();
                        d.dashboard_department = $('#dashboard_department').val();
                        d.dashboard_start_date = $('#dashboard_start_date').val();
                        d.dashboard_end_date = $('#dashboard_end_date').val();
                    }
                },
                columns: [{
                        data: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'emp_id',
                        name: 'emp_id'
                    },
                    {
                        data: 'emp_name',
                        name: 'emp_name'
                    },
                    {
                        data: 'company_name',
                        name: 'company_name'
                    },
                    {
                        data: 'location_name',
                        name: 'location_name'
                    },
                    {
                        data: 'unit_name',
                        name: 'unit_name'
                    },
                    {
                        data: 'department_name',
                        name: 'department_name'
                    },
                    {
                        data: 'project_name',
                        name: 'project_name'
                    },
                    {
                        data: 'role_name',
                        name: 'role_name'
                    },
                    {
                        data: 'designation_name',
                        name: 'designation_name'
                    },
                    {
                        data: 'status',
                        name: 'status'
                    },
                    {
                        data: 'created_at',
                        name: 'created_at'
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
                        last: '<i title="<?php echo e(__('common.last')); ?>" title="Next" class="fa fa-angle-double-right" aria-hidden="true"></i>',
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
                        text: '<?php echo e(__('common.export')); ?>',
                        buttons: [{
                                extend: 'pdf',
                                text: '<?php echo e(__('common.pdf')); ?>',
                                action: function(e, dt, button, config) {
                                    var searchValue = $('#datatable-list_filter input').val();
                                    // emp_id = $('#emp_id').val();
                                    // emp_name = $('#emp_name').val();
                                    company_id = $('#company_id').val();
                                    project_id = $('#project_id').val();
                                    location_id = $('#location_id').val();
                                    unit_id = $('#unit_id').val();
                                    department = $('#department_id').val();
                                    status = $('#status').val();
                                    role = $('#role').val();
                                    designation = $('#designation').val();
                                    start_date = $('#start_date').val();
                                    end_date = $('#end_date').val();
                                     dashboard_comp = $('#dashboard_comp').val();
                                    dashboard_unit = $('#dashboard_unit').val();
                                    dashboard_loc = $('#dashboard_loc').val();
                                    dashboard_department = $('#dashboard_department').val();
                                    dashboard_start_date = $('#dashboard_start_date').val();
                                    dashboard_end_date = $('#dashboard_end_date').val();
                                    $(".dt-button").removeClass('processing');
                                    $('body').click();
                                    window.location.href =
                                        "<?php echo e(admin_url('employee/export/pdf')); ?>" +
                                        '?search=' + searchValue +
                                        // '&emp_id=' + emp_id +
                                        // '&emp_name=' + emp_name +
                                        '&company=' + company_id +
                                        '&project=' + project_id +
                                        '&location=' + location_id +
                                        '&unit=' + unit_id +
                                        '&department=' + department+
                                        '&role=' + role+
                                        '&designation=' + designation+
                                        '&start_date=' + start_date +
                                        '&end_date=' + end_date +
                                        '&status=' + status+
                                        '&dashboard_comp=' + dashboard_comp +
                                        '&dashboard_unit=' + dashboard_unit +
                                        '&dashboard_loc=' + dashboard_loc +
                                        '&dashboard_department=' + dashboard_department +
                                        '&dashboard_start_date=' + dashboard_start_date +
                                        '&dashboard_end_date=' + dashboard_end_date;
                                }

                            },
                            {
                                extend: 'excel',
                                text: '<?php echo e(__('common.excel')); ?>',
                                action: function(e, dt, button, config) {
                                    var searchValue = $('#datatable-list_filter input').val();
                                    // emp_id = $('#emp_id').val();
                                    // emp_name = $('#emp_name').val();
                                    company_id = $('#company_id').val();
                                    project_id = $('#project_id').val();
                                    location_id = $('#location_id').val();
                                    unit_id = $('#unit_id').val();
                                    department = $('#department_id').val();
                                    status = $('#status').val();
                                    role = $('#role').val();
                                    designation = $('#designation').val();
                                    start_date = $('#start_date').val();
                                    end_date = $('#end_date').val();
                                     dashboard_comp = $('#dashboard_comp').val();
                                    dashboard_unit = $('#dashboard_unit').val();
                                    dashboard_loc = $('#dashboard_loc').val();
                                    dashboard_department = $('#dashboard_department').val();
                                    dashboard_start_date = $('#dashboard_start_date').val();
                                    dashboard_end_date = $('#dashboard_end_date').val();
                                    $(".dt-button").removeClass('processing');
                                    $('body').click();
                                    window.location.href =
                                        "<?php echo e(admin_url('employee/export/excel')); ?>" +
                                        '?search=' + searchValue +
                                        // '&emp_id=' + emp_id +
                                        // '&emp_name=' + emp_name +
                                        '&company=' + company_id +
                                        '&project=' + project_id +
                                        '&location=' + location_id +
                                        '&unit=' + unit_id +
                                        '&department=' + department+
                                        '&role=' + role+
                                        '&designation=' + designation+
                                        '&start_date=' + start_date +
                                        '&end_date=' + end_date +
                                        '&status=' + status+
                                        '&dashboard_comp=' + dashboard_comp +
                                        '&dashboard_unit=' + dashboard_unit +
                                        '&dashboard_loc=' + dashboard_loc +
                                        '&dashboard_department=' + dashboard_department +
                                        '&dashboard_start_date=' + dashboard_start_date +
                                        '&dashboard_end_date=' + dashboard_end_date;
                                }
                            }
                        ]
                    },
                    {
                        "extend": 'pageLength',
                        "text": '<?php echo e(__('common.show')); ?> 10 <?php echo e(__('common.records')); ?>'
                    }
                ]
            });
            table.on('length.dt', function(e, settings, len) {
                var text = '<?php echo e(__('common.show')); ?> ' + len + ' <?php echo e(__('common.records')); ?>';
                $('.buttons-page-length').find('span').text(text);
            });
            $(document).on('click', '#searchform', function() {
                console.log('test');
                table.draw();
            });
         $(document).on('click', '#resetform', function() {
            $('#formsearch .select2').val('');
            $('#formsearch .select2').trigger('change');
            $('#formsearch .dates').val('');
            $('#formsearch .dates').trigger('change');

            setTimeout(function() {
                table.draw();
            }, 150);
        });

        $(document).on('click', '.emplStatus', function(e) {
            e.preventDefault();
            var url = $(this).attr('href');
            var employeeId = url.split('/').pop();

            $.ajax({
                url: '<?php echo e(admin_url('employee/getEmployee')); ?>',
                method: 'post',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    id: employeeId,
                },
                success: function(response) {
                    $('#model_emp_id').val(response.emp_id);
                    $('#model_emp_name').val(response.emp_name);
                    $('#model_emp_type').val(response.employee_type);
                    $('#model_designation').val(response.designation);
                    $('#model_emp_id_hidden').val(response.emp_id);
                    var statusButton = $('#model_status_button');
                    if (response.status == 1) {
                        statusButton.text('Pending').removeClass('btn-success btn-danger').addClass('btn-warning');
                        $('#regForm button[name="action"][value="activate"]').removeClass('d-none');
                        $('#regForm button[name="action"][value="deactivate"]').addClass('d-none');
                        $('#changePasswordButton').addClass('d-none');
                    } else if (response.status == 2) {
                        statusButton.text('Activated').removeClass('btn-warning btn-danger').addClass('btn-success');
                        $('#regForm button[name="action"][value="activate"]').addClass('d-none');
                        $('#regForm button[name="action"][value="deactivate"]').removeClass('d-none');
                        $('#changePasswordButton').removeClass('d-none');
                    } else if (response.status == 3) {
                        statusButton.text('Deactivated').removeClass('btn-warning btn-success').addClass('btn-danger');
                        $('#regForm button[name="action"][value="activate"]').removeClass('d-none');
                        $('#regForm button[name="action"][value="deactivate"]').addClass('d-none');
                        $('#changePasswordButton').addClass('d-none');
                    }
                    $('#exampleModal').modal('show');
                },
                error: function() {
                    alert('Error loading data.');
                }
            });
        });

         $(function() {
                $('#changePasswordButton').on('click', function(event) {
                    event.preventDefault();
                    $('#passwordFields').toggleClass('d-none');
                    if ($('#passwordFields').hasClass('d-none')) {
                        $(this).text('Change Password');
                    } else {
                        $(this).text('Hide Password Fields');
                    }
                });
                $('#regForm').validate({
                    rules: {
                        password: {
                            required: function() {
                                return $('#passwordFields').is(':visible');
                            },
                            minlength: 6,
                        },
                        confirm_password: {
                            required: function() {
                                return $('#passwordFields').is(':visible');
                            },
                            equalTo: "#password"
                        }
                    },
                    messages: {
                        password: {
                            required: "Password is required",
                            minlength: "Password must be at least 6 characters long"
                        },
                        confirm_password: {
                            required: "Confirm Password is required",
                            equalTo: "Passwords do not match!"
                        }
                    },
                    errorElement: 'span',
                    errorPlacement: function(error, element) {
                        error.addClass('invalid-feedback');
                        element.closest('.form-group').append(error);
                    },
                    highlight: function(element, errorClass) {
                        $(element).addClass('is-invalid');
                    },
                    unhighlight: function(element, errorClass) {
                        $(element).removeClass('is-invalid');
                    },
                    onkeyup: false,
                    onfocusout: function(element) {
                        $(element).valid();
                    },
                    submitHandler: function(form, event) {
                        let action = $(document.activeElement).attr('value');
                        if (action === 'change_password') {
                            if (!$('#passwordFields').is(':visible')) {
                                event.preventDefault();
                                return;
                            }
                        }
                        form.submit();
                    }
                });
            });
        $(document).on('click', '#activate', function(e) {
            e.preventDefault();
            var title = '<?php echo e(__('Do You want to Activate Employee')); ?>';
            var text = '<?php echo e(__('YES')); ?>';
            var btncolor = '#dc3545';
            Swal.fire({
                title: title,
                icon: 'warning',
                showDenyButton: false,
                showCancelButton: true,
                confirmButtonText: text,
                confirmButtonColor: btncolor,
                denyButtonColor: '#28a745',
                customClass: {
                    confirmButton: 'btn-skew',
                    cancelButton: 'btn-skew'
                },
            }).then((result) => {
                if (result.value) {
                    var id = $('#model_emp_id').val();
                    var login_id = $('#model_emp_name').val();
                    $.ajax({
                        url: "<?php echo e(url('employee/activate')); ?>",
                        type: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            id: id,
                            login_id: login_id
                        },
                        success: function(response) {
                            console.log(response);
                            const Toast = Swal.mixin({
                                toast: true,
                                position: 'top-right',
                                showConfirmButton: false,
                                timer: 3000,
                                timerProgressBar: true,
                                didOpen: (toast) => {
                                    toast.addEventListener('mouseenter', Swal.stopTimer);
                                    toast.addEventListener('mouseleave', Swal.resumeTimer);
                                }
                            });
                            Toast.fire({
                                icon: 'success',
                                title: response.msg
                            });
                            location.reload();
                            table.draw();
                        },
                        error: function(data) {
                            let msg = "Something went wrong";

                            if (data.responseJSON && data.responseJSON.msg) {
                                msg = data.responseJSON.msg;
                            }
                            Swal.fire({
                                    icon: "error",
                                    title: "Error",
                                    text: msg
                                });
                        }

                    });
                } else if (result.isDenied) {
                    Swal.fire('Something went wrong', '', 'info');
                }
            });
        });
        $(document).on('click', '#deactivate', function(e) {
            e.preventDefault();
            var title = '<?php echo e(__(' Do You want to De - Activate Employee ')); ?>';
            var text = '<?php echo e(__('YES ')); ?>';
            var btncolor = '#dc3545';
            Swal.fire({
                title: title,
                icon: 'warning',
                showDenyButton: false,
                showCancelButton: true,
                confirmButtonText: text,
                confirmButtonColor: btncolor,
                denyButtonColor: '#28a745',
                customClass: {
                    confirmButton: 'btn-skew',
                    cancelButton: 'btn-skew'
                },
            }).then((result) => {
                if (result.value) {
                    var id = $('#model_emp_id').val();
                    var login_id = $('#model_emp_name').val();
                    $.ajax({
                        url: "<?php echo e(url('employee/Deactivate')); ?>",
                        type: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            id: id,
                            login_id: login_id
                        },
                        success: function(response) {
                            const Toast = Swal.mixin({
                                toast: true,
                                position: 'top-right',
                                showConfirmButton: false,
                                timer: 3000,
                                timerProgressBar: true,
                                didOpen: (toast) => {
                                    toast.addEventListener('mouseenter', Swal.stopTimer);
                                    toast.addEventListener('mouseleave', Swal.resumeTimer);
                                }
                            });
                            Toast.fire({
                                icon: 'success',
                                title: response.msg
                            });
                            location.reload();
                            table.draw();
                        },
                        error: function(data) {
                            if (data.status === 406 && data.responseJSON.msg === 'module_exits') {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: 'Employee Activation Failed.',
                                });
                            } else {
                                $.notify(data.responseJSON.msg, "error");
                            }
                        }
                    });
                } else if (result.isDenied) {
                    Swal.fire('Something went wrong', '', 'info');
                }
            });
        });
      
    }

    $(document).ready(function() {
        var savedState = localStorage.getItem('saveStateCheckbox') === 'true';
        $('#saveStateCheckbox').prop('checked', savedState);
        initializeDataTable(savedState);
        $('#saveStateCheckbox').on('change', function() {
            var isChecked = $(this).is(':checked');
            localStorage.setItem('saveStateCheckbox', isChecked);
            if (!isChecked) {
                localStorage.removeItem('DataTables_');
            }
            initializeDataTable(isChecked);
        });



    });
</script>


<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\admin\employee\list.blade.php ENDPATH**/ ?>