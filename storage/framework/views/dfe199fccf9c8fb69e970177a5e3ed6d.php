<?php $__env->startSection('title', 'View Returned Chemical'); ?>
<?php $__env->startSection('pageurl', admin_url('chemical/return/list')); ?>
<?php $__env->startPush('style'); ?>
    <style>
        .table td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: center;
        }

        #obs_assigner_target_date:disabled,
        #fk_obs_so_datetime:disabled {
            background-color: #e9ecef !important;
            color: #495057;
            opacity: 1;
        }

        span#useeafterfix\[\]-error {
            padding: 86px;
        }

        .btn-info,
        .btn-success,
        .btn-danger {
            border-radius: 7px;
            color: white;
        }

        .btn-success {
            background-color: rgb(40, 167, 69);
        }

        .btn-success:hover,
        .btn-success:focus {
            background-color: rgb(40, 167, 69);
        }

        .btn-danger {
            background-color: rgb(220, 53, 69);
        }

        .btn-danger:hover,
        .btn-danger:focus {
            background-color: rgb(220, 53, 69);
        }
    </style>
<?php $__env->stopPush(); ?>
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
                            <li class="breadcrumb-item">Chemical Management</li>
                            <li class="breadcrumb-item"><a href="<?php echo e(admin_url('chemical/return/list')); ?>"
                                    class="">Chemical Return
                                    List</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Chemical Return View</li>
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
                                            <h5 class="card-title">View Return Chemical</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <?php if (isset($component)) { $__componentOriginalac7f69088198ba705a69e62a8d0c30a0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalac7f69088198ba705a69e62a8d0c30a0 = $attributes; } ?>
<?php $component = App\View\Components\ButtonBack::resolve(['href' => ''.e(admin_url('chemical/return/list')).''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                                    <div class="card-body ">
                                        <div class="row">
                                            <div class="col-12">
                                                <div class="card p-3">
                                                     <div class="container-bg p-9">
                                                        <b>Basic
                                                            Details</b></div>
                                                    <div class="card-body p-0">
                                                        <div class="table-responsive table-bordered">
                                                            <table class="table " style="width: 100%; margin-bottom: 0;">
                                                                <tbody>
                                                                    <tr>
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b><?php echo e(__('common.company_name')); ?></b>
                                                                        </td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;">
                                                                            <?php echo e(getCompanyname($listreturndata[0]->fk_company_id)); ?>

                                                                        </td>
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b><?php echo e(__('common.loc_name')); ?></b>
                                                                        </td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;">
                                                                            <?php echo e(getLocationname($listreturndata[0]->fk_location_id)); ?>

                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b><?php echo e(__('common.unit_name')); ?></b></td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;">
                                                                            <?php echo e(getUnitname($listreturndata[0]->fk_plant_id)); ?>

                                                                        </td>
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b><?php echo e(__('common.dept_name')); ?></b>
                                                                        </td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;">
                                                                            <?php echo e(getDepartment($listreturndata[0]->fk_department_id)); ?>

                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>Employee
                                                                                Name</b></td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td style="width: 25%; text-align: left;">
                                                                            <?php echo e(getUsername($listreturndata[0]->emp_id)); ?>

                                                                        </td>
                                                                        <td style="width: 20%; text-align: left;">
                                                                            <b>Category
                                                                                Name</b></td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td colspan="4"
                                                                            style="width: 25%; text-align: left;">
                                                                            <?php echo e(!empty($category_name->category) ? $category_name->category : '-'); ?>

                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="width: 20%; text-align: left;"><b>Sub
                                                                                Category
                                                                                Name</b></td>
                                                                        <td style="width: 5%; text-align: center;">:</td>
                                                                        <td colspan="4"
                                                                            style="width: 25%; text-align: left;">
                                                                            <?php echo e(!empty($subcategory_name->subcategory) ? $subcategory_name->subcategory : '-'); ?>

                                                                        </td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="card p-3">
                                                    <div class="container-bg p-9">
                                                        <b>Chemical Details</b>
                                                    </div>
                                                    <div class="card-body p-0">
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($viewchemdata) && count($viewchemdata) > 0): ?>
                                                            <div class="table-responsive table-bordered">
                                                                <table class="table  text-center"
                                                                    style="width: 100%; margin-bottom: 0;">
                                                                    <thead class="thead-light">
                                                                        <tr>
                                                                            <th
                                                                                style="width: 20%; text-align: center ;border:solid 1px #ccc;">
                                                                                Chemical
                                                                                Name</th>
                                                                            <th
                                                                                style="width: 20%; text-align: center;border:solid 1px #ccc;">
                                                                                Chemical
                                                                                Image</th>
                                                                            <th
                                                                                style="width: 20%; text-align: center;border:solid 1px #ccc;">
                                                                                Quantity
                                                                                Returned</th>
                                                                            <th
                                                                                style="width: 20%; text-align: center;border:solid 1px #ccc;">
                                                                                IS Usable
                                                                            </th>
                                                                            <th
                                                                                style="width: 20%; text-align: center;border:solid 1px #ccc;">
                                                                                Returned
                                                                                Date</th>
                                                                        </tr>

                                                                    </thead>
                                                                    <tbody>
                                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $viewchemdata; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                            <tr>
                                                                                <td>
                                                                                    <?php echo e(!empty($data->chemical) ? $data->chemical : '-'); ?>

                                                                                </td>
                                                                                <td>
                                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($data->chemical_filepath)): ?>
                                                                                        <img src="<?php echo e(asset('/' . $data->chemical_filepath)); ?>"
                                                                                            alt=""
                                                                                            width="50" />
                                                                                    <?php else: ?>
                                                                                        -
                                                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                                                </td>

                                                                                <td>
                                                                                    <?php
                                                                                        $returned_quantity =
                                                                                            $data->return_quantity;
                                                                                    ?>
                                                                                    <?php echo e($returned_quantity > 0 ? $returned_quantity : '-'); ?>

                                                                                </td>
                                                                                <td>
                                                                                    <?php
                                                                                        $usable = $data->isusable;
                                                                                    ?>

                                                                                    <?php echo e($usable ? 'YES' : 'NO'); ?>


                                                                                </td>
                                                                                <td>
                                                                                    <?php echo e(!empty($data->created_at) ? Displaydateformat($data->created_at) : '-'); ?>

                                                                                </td>
                                                                            </tr>
                                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        <?php else: ?>
                                                            <p class="text-center m-2">No data found</p>
                                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\chemical\return\view.blade.php ENDPATH**/ ?>