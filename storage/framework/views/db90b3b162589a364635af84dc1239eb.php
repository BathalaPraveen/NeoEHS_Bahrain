<?php $__env->startSection('title', 'View Lifting Permit'); ?>
<?php $__env->startSection('pageurl', admin_url('ptw/night_work_permit_list')); ?>
<?php $__env->startPush('style'); ?>
    <style>
        .table td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: center;
        }

        #atar_final_tar_date_time:disabled,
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

        .btn.btn-success.btn-add-small {
            padding: 2px 6px !important;
            font-size: 11px !important;
            line-height: 2 !important;
            height: auto !important;
            min-height: unset !important;
        }

        .btn.btn-success.btn-add-small i {
            font-size: 11px !important;
            line-height: 1 !important;
        }
    </style>
<?php $__env->stopPush(); ?>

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
                            <li class="breadcrumb-item">PTW</li>
                            <li class="breadcrumb-item">Lifting Permit List</li>
                            <li class="breadcrumb-item" aria-current="page">View Lifting Permit</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <!-- row -->
            <div class="row">
                <div class="col">
                    <div class="card mainCard">
                        <div class="card border-top border-0 border-4 border-primary">
                            <div class="card-body ">
                                <div class="card-header">
                                    <div class="d-lg-flex align-items-center gap-3">

                                        <div class="position-relative">
                                            <h5 class="card-title">View Lifting Permit</h5>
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
                                <div class="row">
                                    <div class="col-12">
                                        <div class="card p-3">
                                            <div class="container-bg p-9">
                                                <h5>Basic Details</h5>
                                            </div>
                                            <div class="card-body p-0">
                                                <div class="table-responsive table-bordered">
                                                    <table class="table " style="width: 100%; margin-bottom: 0;">
                                                        <tbody>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;"><b>PTW ID</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    <?php echo e($ptw_night_main->ptw_unique_id); ?>

                                                                </td>
                                                                <td style="width: 20%; text-align: left;"><b>Reporter
                                                                        Name</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    <?php echo e(getUsername($ptw_night_main->ptw_reporter_id)); ?>

                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;"><b>Reporter's
                                                                        Designation</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    <?php echo e(getDesignationname($ptw_night_main->ptw_reporter_id)); ?>

                                                                </td>
                                                                <td style="width: 20%; text-align: left;"><b>Reported Date
                                                                        and Time</b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    <?php echo e(Displaydatetimeformat($ptw_night_main->ptw_report_datetime)); ?>

                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card p-3">
                                            <div class="container-bg p-9">
                                                <h5>Operating Management Details</h5>
                                            </div>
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
                                                                    <?php echo e(getCompanyname($ptw_night_main->ptw_comp_id)); ?>

                                                                </td>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b><?php echo e(__('common.loc_name')); ?></b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    <?php echo e(getLocationname($ptw_night_main->ptw_loc_id)); ?>

                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b><?php echo e(__('common.unit_name')); ?>

                                                                    </b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    <?php echo e(getUnitname($ptw_night_main->ptw_unit_id)); ?>

                                                                </td>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b><?php echo e(__('common.dept_name')); ?></b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    <?php echo e(getDepartment($ptw_night_main->ptw_dept_id)); ?>

                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>Project
                                                                    </b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    <?php echo e(getProjectname($ptw_night_main->ptw_project_id)); ?>

                                                                </td>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>Specific Area</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    <?php echo e($ptw_night_main->ptw_exact_location); ?>

                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>Approver
                                                                    </b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    <?php echo e(implode(', ', array_map(fn($id) => getUsername($id), explode(',', $ptw_night_main->ptw_approved_by)))); ?>

                                                                </td>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>Date of Permit</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    <?php echo e(Displaydateformat($ptw_night_main->ptw_date)); ?>

                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>Valid From
                                                                    </b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    <?php echo e(Displaytimeformat($ptw_night_main->ptw_valid_from)); ?>

                                                                </td>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>Valid To</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    <?php echo e(Displaytimeformat($ptw_night_main->ptw_valid_to)); ?>

                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;"><b>Reason for conducting these activities at night</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td colspan="4" style="width: 25%; text-align: left;">
                                                                    <?php echo $ptw_night_main->ptw_desc; ?>

                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>Name of Safety Supervisor
                                                                    </b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    <?php echo e(getUsername( $ptw_night_main->ptw_safety_sup_id)); ?>

                                                                </td>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>Name of Electrician</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    <?php echo e(getUsername( $ptw_night_main->ptw_electrician_id)); ?>

                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>Name of Project Engineer
                                                                    </b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    <?php echo e(getUsername( $ptw_night_main->ptw_project_eng_id)); ?>

                                                                </td>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>Sufficient lighting provided</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    <?php echo e($ptw_night_main->ptw_sufficient_lighting ? 'YES' : 'NO'); ?>

                                                                </td>

                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>Area to be cleaned after work</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    <?php echo e($ptw_night_main->ptw_area_cleaned ? 'YES' : 'NO'); ?>

                                                                </td>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>Emergency vehicle available</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    <?php echo e($ptw_night_main->ptw_emergency_vehicle ? 'YES' : 'NO'); ?>

                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>Vehicle No</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    <?php echo e($ptw_night_main->ptw_vehicle_number); ?>

                                                                </td>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>Emergency vehicle driver Contact number</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    <?php echo e($ptw_night_main->ptw_driver_contact); ?>

                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card p-3">
                                            <table class="table table-striped table-bordered">
                                                <thead class="container-bg"
                                                    style="font-weight:bold;color:#fff;text-align:center;">
                                                    <tr>
                                                        <th style="width:5%">S.NO.</th>
                                                        <th style="width:35%">Work / Activity</th>
                                                        <th style="width:15%">Skilled Workers</th>
                                                        <th style="width:15%">Unskilled Workers</th>
                                                        <th style="width:30%">Foreman / Contractor Name</th>
                                                    </tr>
                                                </thead>

                                                <tbody style="border:1px solid lightgray;">

                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($items->count()): ?>
                                                        <?php $slno = 1; ?>

                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                            <tr style="border:1px solid lightgray;">

                                                                
                                                                <td class="text-center align-middle">
                                                                    <?php echo e($slno++); ?>

                                                                </td>

                                                                
                                                                <td class="align-middle">
                                                                    <?php echo e($item->ptw_work_activity ?? '-'); ?>

                                                                </td>

                                                                
                                                                <td class="text-center align-middle">
                                                                    <?php echo e($item->ptw_skilled_workers ?? 0); ?>

                                                                </td>

                                                                
                                                                <td class="text-center align-middle">
                                                                    <?php echo e($item->ptw_unskilled_workers ?? 0); ?>

                                                                </td>

                                                                
                                                                <td class="align-middle">
                                                                    <?php echo e($item->ptw_foreman_name ?? '-'); ?>

                                                                </td>

                                                            </tr>
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

                                                    <?php else: ?>
                                                        <tr>
                                                            <td colspan="5" class="text-center">
                                                                No data available
                                                            </td>
                                                        </tr>
                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                                </tbody>
                                            </table>
                                        </div>

                                        <div class="card p-3">
                                            <div class="container-bg p-9">
                                                <h5>HIRA</h5>
                                            </div>
                                            <table class="table table-striped table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th style="width:20%">HIRA Number</th>
                                                        <th style="width:50%">Description</th>
                                                        <th style="width:30%">Image / Document</th>
                                                    </tr>
                                                </thead>

                                                <tbody>

                                                    <?php
                                                        $hasData = false;
                                                    ?>

                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $ptw_hira; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hira): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>

                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($selectedHiraIds->contains($hira->id)): ?>
                                                            <?php
                                                                $hasData = true;
                                                                $filePath = $hira->hira_image ?? null; // adjust column name
                                                                $ext = $filePath
                                                                    ? strtolower(
                                                                        pathinfo($filePath, PATHINFO_EXTENSION),
                                                                    )
                                                                    : null;
                                                            ?>

                                                            <tr>
                                                                
                                                                <td>
                                                                    <?php echo e($hira->hira); ?>

                                                                </td>

                                                                
                                                                <td>
                                                                    <?php echo e($hira->desc ?? '-'); ?>

                                                                </td>

                                                                
                                                                <td>
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($filePath): ?>
                                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(in_array($ext, ['jpg', 'jpeg', 'png', 'gif'])): ?>
                                                                            <img src="<?php echo e(asset($filePath)); ?>"
                                                                                style="max-width:100px;max-height:100px;border:1px solid #ccc;">
                                                                        <?php else: ?>
                                                                            <a href="<?php echo e(asset($filePath)); ?>"
                                                                                target="_blank">
                                                                                <?php echo e(basename($filePath)); ?>

                                                                            </a>
                                                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                                    <?php else: ?>
                                                                        <span>-</span>
                                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                                </td>
                                                            </tr>
                                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$hasData): ?>
                                                        <tr>
                                                            <td colspan="3" class="text-center">
                                                                No HIRA data available
                                                            </td>
                                                        </tr>
                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                                </tbody>
                                            </table>

                                        </div>
                                        <div class="card p-3">
                                            <div class="container-bg p-9">
                                                <h5>Work Location Document</h5>
                                            </div>
                                            <table class="table table-striped table-bordered">

                                                <tbody>
                                                    <tr>
                                                        <td colspan="6">

                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($ptw_night_img_work)): ?>

                                                                <?php
                                                                    $docPath =
                                                                        $ptw_night_img_work->ptw_pre_file_path ?? '';
                                                                    $docName =
                                                                        $ptw_night_img_work->ptw_pre_filename ??
                                                                        ($ptw_night_img_work->ptw_pre_file_name ?? '');
                                                                    $docExt = strtolower(
                                                                        pathinfo($docName, PATHINFO_EXTENSION),
                                                                    );
                                                                    $fullPath = $docPath ? asset($docPath) : '';
                                                                ?>

                                                                <div class="row">

                                                                    <div class="col-md-3">
                                                                        <div class="fileinput fileinput-new">
                                                                            <div class="fileinput-preview img-thumbnail"
                                                                                style="width:200px;height:150px;display:flex;align-items:center;justify-content:center;">

                                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($fullPath): ?>

                                                                                    
                                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(in_array($docExt, ['jpg', 'jpeg', 'png', 'gif'])): ?>
                                                                                        <img src="<?php echo e($fullPath); ?>"
                                                                                            alt="<?php echo e($docName); ?>"
                                                                                            style="width:200px;height:150px;object-fit:contain;">

                                                                                        
                                                                                    <?php elseif($docExt === 'pdf'): ?>
                                                                                        <a href="<?php echo e($fullPath); ?>"
                                                                                            target="_blank">
                                                                                            <?php echo e($docName); ?>

                                                                                        </a>

                                                                                        
                                                                                    <?php else: ?>
                                                                                        <a href="<?php echo e($fullPath); ?>"
                                                                                            target="_blank">
                                                                                            <?php echo e($docName); ?>

                                                                                        </a>
                                                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                                                <?php else: ?>
                                                                                    <span>N/A</span>
                                                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                </div>
                                                            <?php else: ?>
                                                                <div class="text-center">N/A</div>
                                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                                        </td>
                                                    </tr>
                                                </tbody>

                                            </table>

                                        </div>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($ptw_night_img_oth && $ptw_night_img_oth->count()): ?>
                                            <div class="card p-3">
                                                <div class="container-bg p-9">
                                                    <h5>Other Document Upload</h5>
                                                </div>
                                                <table class="table table-striped table-bordered">
                                                    <tbody>
                                                        <tr>
                                                            <td colspan="6">

                                                                <div class="row mt-1">

                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $ptw_night_img_oth; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $doc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                        <?php
                                                                            $filePath = $doc->ptw_pre_file_path ?? '';
                                                                            $fileName = $doc->ptw_pre_filename ?? '';
                                                                            $ext = strtolower(
                                                                                pathinfo($fileName, PATHINFO_EXTENSION),
                                                                            );
                                                                            $fullPath = $filePath
                                                                                ? asset($filePath)
                                                                                : '';
                                                                        ?>

                                                                        <div class="col-md-3 imagepopcombine"
                                                                            id="imagepopcombine_<?php echo e($key); ?>">
                                                                            <div class="fileinput fileinput-new">
                                                                                <div class="fileinput-preview img-thumbnail"
                                                                                    style="width:200px;height:150px;display:flex;align-items:center;justify-content:center;">

                                                                                    
                                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(in_array($ext, ['jpg', 'jpeg', 'png', 'gif'])): ?>
                                                                                        <img src="<?php echo e($fullPath); ?>"
                                                                                            alt="<?php echo e($fileName); ?>"
                                                                                            class="img-thumbnail"
                                                                                            style="width:200px;height:150px;object-fit:contain;">

                                                                                        
                                                                                    <?php elseif($ext === 'pdf'): ?>
                                                                                        <a href="<?php echo e($fullPath); ?>"
                                                                                            target="_blank">
                                                                                            <?php echo e($fileName); ?>

                                                                                        </a>

                                                                                        
                                                                                    <?php else: ?>
                                                                                        <a href="<?php echo e($fullPath); ?>"
                                                                                            target="_blank">
                                                                                            <?php echo e($fileName); ?>

                                                                                        </a>
                                                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

                                                                </div>

                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        <?php else: ?>
                                            <div class="card p-3">
                                                <div class="container-bg p-9">
                                                    <h5>Other Document Upload</h5>
                                                </div>
                                                <div class="text-center mt-2">No documents available</div>
                                            </div>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($reviewer_log) && $reviewer_log->count()): ?>


                                            <div class="card p-3">
                                                <div class="container-bg p-9">
                                                    <h5>Permit Reviewer Approval Log Details</h5>
                                                </div>
                                                <div class="card-body p-0">

                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $reviewer_log; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $approval): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                        <div class="table-responsive mb-3">
                                                            <table class="table table-bordered approval-log-table">

                                                                <tbody>
                                                                    
                                                                    <tr>
                                                                        <td style="width:20%; text-align: left;">
                                                                            <b>Status</b></td>
                                                                        <td style="width:5%" class="text-center">:</td>
                                                                        <td style="width:25%; text-align: left;">
                                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($approval->approval_type_id == 1): ?>
                                                                                <span
                                                                                    class="badge bg-success">Approved</span>
                                                                            <?php elseif($approval->approval_type_id == 2): ?>
                                                                                <span
                                                                                    class="badge bg-danger">Rejected</span>
                                                                            <?php elseif($approval->approval_type_id == 7): ?>
                                                                                <span
                                                                                    class="badge bg-warning">Reopened</span>
                                                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                                        </td>

                                                                        <td style="width:20%; text-align: left;"><b>Date &
                                                                                Time</b></td>
                                                                        <td style="width:5%" class="text-center">:</td>
                                                                        <td style="width:25%; text-align: left;">
                                                                            <?php echo e($approval->approver_report_dt ? Displaydatetimeformat($approval->approver_report_dt) : '-'); ?>

                                                                        </td>
                                                                    </tr>

                                                                    
                                                                    <tr>
                                                                        <td style="width:20%; text-align: left;"><b>Action
                                                                                By</b></td>
                                                                        <td class="text-center">:</td>
                                                                        <td style="width:5%; text-align: left;">
                                                                            <?php echo e(getUsername($approval->approver_login_id) ?? '-'); ?>

                                                                        </td>
                                                                        <td style="width:20%; text-align: left;">
                                                                            <b>
                                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($approval->approval_type_id == 2): ?>
                                                                                    Rejected Reason
                                                                                <?php elseif($approval->approval_type_id == 1): ?>
                                                                                    Approved Reason
                                                                                <?php elseif($approval->approval_type_id == 7): ?>
                                                                                    Reopen Reason
                                                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                                            </b>
                                                                        </td>
                                                                        <td class="text-center">:</td>
                                                                        <td style="width:5%; text-align: left;">
                                                                            <?php echo e($approval->fk_approver_app_desc); ?>

                                                                        </td>
                                                                    </tr>

                                                                    
                                                                    <?php
                                                                        $images = $getreviewImage->where(
                                                                            'fk_ca_log_id',
                                                                            $approval->ptw_app_auto_id,
                                                                        );
                                                                    ?>

                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($images->count()): ?>
                                                                        <tr>
                                                                            <td style="width:5%; text-align: left;">
                                                                                <b>Uploaded Images</b></td>
                                                                            <td class="text-center">:</td>
                                                                            <td colspan="4">
                                                                                <div class="row">
                                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $img): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                                        <?php
                                                                                            $filePath = asset(
                                                                                                $img->ptw_pre_file_path,
                                                                                            );
                                                                                            $ext = strtolower(
                                                                                                pathinfo(
                                                                                                    $img->ptw_pre_filename,
                                                                                                    PATHINFO_EXTENSION,
                                                                                                ),
                                                                                            );
                                                                                        ?>

                                                                                        <div class="col-md-3 mb-2">
                                                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'])): ?>
                                                                                                <img src="<?php echo e($filePath); ?>"
                                                                                                    class="img-thumbnail"
                                                                                                    style="width:100%;max-width:200px;">
                                                                                            <?php else: ?>
                                                                                                <a href="<?php echo e($filePath); ?>"
                                                                                                    target="_blank">
                                                                                                    <?php echo e($img->ptw_pre_filename); ?>

                                                                                                </a>
                                                                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                                                        </div>
                                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                                                </div>
                                                                            </td>
                                                                        </tr>
                                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

                                                </div>


                                            </div>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($approver_log) && $approver_log->count()): ?>
                                            <div class="card p-3">
                                                <div class="container-bg p-9">
                                                    <h5>Permit Approver Approval Log Details</h5>
                                                </div>
                                                <div class="card-body p-0">
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $approver_log; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $approval): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                        <div class="table-responsive mb-3">
                                                            <table class="table table-bordered approval-log-table">
                                                                <tbody>
                                                                    
                                                                    <tr>
                                                                        <td style="width:20%; text-align: left;">
                                                                            <b>Status</b></td>
                                                                        <td style="width:5%" class="text-center">:</td>
                                                                        <td style="width:25%; text-align: left;">
                                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($approval->approval_type_id == 3): ?>
                                                                                <span
                                                                                    class="badge bg-success">Approved</span>
                                                                            <?php elseif($approval->approval_type_id == 4): ?>
                                                                                <span
                                                                                    class="badge bg-danger">Rejected</span>
                                                                            <?php elseif($approval->approval_type_id == 7): ?>
                                                                                <span
                                                                                    class="badge bg-warning">Reopened</span>
                                                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                                        </td>

                                                                        <td style="width:20%; text-align: left;"><b>Date &
                                                                                Time</b></td>
                                                                        <td style="width:5%" class="text-center">:</td>
                                                                        <td style="width:25%; text-align: left;">
                                                                            <?php echo e($approval->approver_report_dt ? Displaydatetimeformat($approval->approver_report_dt) : '-'); ?>

                                                                        </td>
                                                                    </tr>

                                                                    
                                                                    <tr>
                                                                        <td style="width:20%; text-align: left;"><b>Action
                                                                                By</b></td>
                                                                        <td class="text-center">:</td>
                                                                        <td style="width:5%; text-align: left;">
                                                                            <?php echo e(getUsername($approval->approver_login_id) ?? '-'); ?>

                                                                        </td>
                                                                        <td style="width:20%; text-align: left;">
                                                                            <b>
                                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($approval->approval_type_id == 3): ?>
                                                                                    Rejected Reason
                                                                                <?php elseif($approval->approval_type_id == 4): ?>
                                                                                    Approved Reason
                                                                                <?php elseif($approval->approval_type_id == 7): ?>
                                                                                    Reopen Reason
                                                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                                            </b>
                                                                        </td>
                                                                        <td class="text-center">:</td>
                                                                        <td style="width:5%; text-align: left;">
                                                                            <?php echo e($approval->fk_approver_app_desc); ?>

                                                                        </td>
                                                                    </tr>

                                                                    
                                                                    <?php
                                                                        $images = $getapproverImage->where(
                                                                            'fk_ca_log_id',
                                                                            $approval->ptw_app_auto_id,
                                                                        );
                                                                    ?>

                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($images->count()): ?>
                                                                        <tr>
                                                                            <td style="width:5%; text-align: left;">
                                                                                <b>Uploaded Images</b></td>
                                                                            <td class="text-center">:</td>
                                                                            <td colspan="4">
                                                                                <div class="row">
                                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $img): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                                        <?php
                                                                                            $filePath = asset(
                                                                                                $img->ptw_pre_file_path,
                                                                                            );
                                                                                            $ext = strtolower(
                                                                                                pathinfo(
                                                                                                    $img->ptw_pre_filename,
                                                                                                    PATHINFO_EXTENSION,
                                                                                                ),
                                                                                            );
                                                                                        ?>

                                                                                        <div class="col-md-3 mb-2">
                                                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'])): ?>
                                                                                                <img src="<?php echo e($filePath); ?>"
                                                                                                    class="img-thumbnail"
                                                                                                    style="width:100%;max-width:200px;">
                                                                                            <?php else: ?>
                                                                                                <a href="<?php echo e($filePath); ?>"
                                                                                                    target="_blank">
                                                                                                    <?php echo e($img->ptw_pre_filename); ?>

                                                                                                </a>
                                                                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                                                        </div>
                                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                                                </div>
                                                                            </td>
                                                                        </tr>
                                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

                                                </div>


                                            </div>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($final_log) && $final_log->count()): ?>
                                            <div class="card p-3">
                                                <div class="container-bg p-9">
                                                    <h5>Permit Closure Log Details</h5>
                                                </div>
                                                <div class="card-body p-0">
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $final_log; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $approval): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                        <div class="table-responsive mb-3">
                                                            <table class="table table-bordered approval-log-table">
                                                                <tbody>
                                                                    
                                                                    <tr>
                                                                        <td style="width:20%; text-align: left;">
                                                                            <b>Status</b></td>
                                                                        <td style="width:5%" class="text-center">:</td>
                                                                        <td style="width:25%; text-align: left;">
                                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($approval->approval_type_id == 5): ?>
                                                                                <span
                                                                                    class="badge bg-success">Close Permit</span>
                                                                            <?php elseif($approval->approval_type_id == 6): ?>
                                                                                <span
                                                                                    class="badge bg-danger">Stop Permit</span>
                                                                            <?php elseif($approval->approval_type_id == 7): ?>
                                                                                <span
                                                                                    class="badge bg-warning">Reopened</span>
                                                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                                        </td>

                                                                        <td style="width:20%; text-align: left;"><b>Date &
                                                                                Time</b></td>
                                                                        <td style="width:5%" class="text-center">:</td>
                                                                        <td style="width:25%; text-align: left;">
                                                                            <?php echo e($approval->approver_report_dt ? Displaydatetimeformat($approval->approver_report_dt) : '-'); ?>

                                                                        </td>
                                                                    </tr>

                                                                    
                                                                    <tr>
                                                                        <td style="width:20%; text-align: left;"><b>Action
                                                                                By</b></td>
                                                                        <td class="text-center">:</td>
                                                                        <td style="width:5%; text-align: left;">
                                                                            <?php echo e(getUsername($approval->approver_login_id) ?? '-'); ?>

                                                                        </td>
                                                                        <td style="width:20%; text-align: left;">
                                                                            <b>
                                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($approval->approval_type_id == 5): ?>
                                                                                    Rejected Reason
                                                                                <?php elseif($approval->approval_type_id == 6): ?>
                                                                                    Approved Reason
                                                                                <?php elseif($approval->approval_type_id == 7): ?>
                                                                                    Reopen Reason
                                                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                                            </b>
                                                                        </td>
                                                                        <td class="text-center">:</td>
                                                                        <td style="width:5%; text-align: left;">
                                                                            <?php echo e($approval->fk_approver_app_desc); ?>

                                                                        </td>
                                                                    </tr>

                                                                    
                                                                    <?php
                                                                        $images = $getfinalImage->where(
                                                                            'fk_ca_log_id',
                                                                            $approval->ptw_app_auto_id,
                                                                        );
                                                                    ?>

                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($images->count()): ?>
                                                                        <tr>
                                                                            <td style="width:5%; text-align: left;">
                                                                                <b>Uploaded Images</b></td>
                                                                            <td class="text-center">:</td>
                                                                            <td colspan="4">
                                                                                <div class="row">
                                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $img): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                                        <?php
                                                                                            $filePath = asset(
                                                                                                $img->ptw_pre_file_path,
                                                                                            );
                                                                                            $ext = strtolower(
                                                                                                pathinfo(
                                                                                                    $img->ptw_pre_filename,
                                                                                                    PATHINFO_EXTENSION,
                                                                                                ),
                                                                                            );
                                                                                        ?>

                                                                                        <div class="col-md-3 mb-2">
                                                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'])): ?>
                                                                                                <img src="<?php echo e($filePath); ?>"
                                                                                                    class="img-thumbnail"
                                                                                                    style="width:100%;max-width:200px;">
                                                                                            <?php else: ?>
                                                                                                <a href="<?php echo e($filePath); ?>"
                                                                                                    target="_blank">
                                                                                                    <?php echo e($img->ptw_pre_filename); ?>

                                                                                                </a>
                                                                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                                                        </div>
                                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                                                </div>
                                                                            </td>
                                                                        </tr>
                                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

                                                </div>


                                            </div>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                        <?php
                                            if ($ptw_night_main->ptw_app_status == 1) {
                                                $url = 'ptw/night/permit_review_approval';
                                            } elseif ($ptw_night_main->ptw_app_status == 4) {
                                                $url = 'ptw/night/permit_approver_approval';
                                            } else {
                                                $url = 'ptw/night/permit_final_approval';
                                            }
                                            $user_id = Auth::id();
                                            $user_type = $user->designation_id;
                                        ?>
                                        <form method="POST" id="actiom_form" action="<?php echo e(admin_url($url)); ?>"
                                            enctype="multipart/form-data">
                                            <?php echo csrf_field(); ?>
                                            <input type="hidden" name="ptw_id" id="ptw_id"
                                                value="<?php echo e($ptw_night_main->id); ?>">
                                            <?php
                                                $user_id = Auth::id();
                                                $approvedBy = explode(',', $ptw_night_main->ptw_approved_by);
                                                // dd($approvedBy);
                                                $userRoleId = getUserRoleId($user_id);
                                            ?>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(array_intersect($userRoleId, $Permit_Permission['reviewer']) ||
                                                    (array_intersect($userRoleId, $Permit_Permission['view_supadmin']) && $ptw_night_main->ptw_app_status == 1)): ?>
                                                <div class="row g-3 border rounded m-2 p-2 pb-4">
                                                    <div class="container-bg p-9">
                                                        <h5>Permit Reviewer Approval</h5>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label class="form-label">Reporter Name</label>
                                                            <input type="text" readonly name="reporter_id"
                                                                id='reporter_id' class="form-control"
                                                                value="<?php echo e($username); ?>">
                                                        </div>
                                                        <input type="hidden" id="user_id" name="user_id"
                                                            value="<?php echo e($user_id); ?>">

                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label class="form-label">Designation</label>
                                                            <input type="text" readonly name="DES_NAME" id='DES_NAME'
                                                                class="form-control" value="<?php echo e($Designation); ?>">
                                                            <input type="hidden" id="designation_id"
                                                                name="designation_id"
                                                                value="<?php echo e($user->designation_id); ?>">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label class="form-label">Created Date and Time</label>
                                                            <input type="text" readonly name="reported_date"
                                                                id='reported_date' class="form-control"
                                                                value="<?php echo e(Displaydatetimeformat($currentDateTime)); ?>">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <div class="form-group form-input">
                                                            <label class="form-label require">Reason</label>
                                                            <textarea id="reviewer_reason" class="form-control" placeholder="Enter Reason" name='reviewer_reason'
                                                                rows="4" cols="4"></textarea>
                                                            <span class="text-danger assigner_desc_error"
                                                                style="font-size: 12px;"></span>
                                                        </div>
                                                    </div>
                                                    <div class="form-group form-input">
                                                        <div class="fileinput fileinput-new mb-0"
                                                            data-provides="fileinput">
                                                            <div class="fileinput-preview img-thumbnail"
                                                                data-trigger="fileinput"
                                                                style="width: 200px; height: 150px;">
                                                                <img src="<?php echo e(asset('assets/images/photo.png')); ?>" />
                                                            </div>
                                                            <div style="margin-right: 5px;">
                                                                <span class="btn-file" style="display: inline-block;">
                                                                    <span
                                                                        class="btn btn-sm btn-primary fileinput-new">Upload
                                                                        attachment</span>
                                                                    <span
                                                                        class="btn btn-sm btn-warning fileinput-exists">Change</span>
                                                                    <input type="file" name="perm_reviewer_doc[]"
                                                                        id="perm_reviewer_doc"
                                                                        class="form-control other_competency_certi required-file"
                                                                        accept="image/*,application/pdf"><br><br>
                                                                    <p class="mini-txt">Accepts only PDF, DOC,
                                                                        DOCX, XLS, XLSX, JPG, JPEG, PNG files
                                                                    </p>
                                                                    <span class="error fileuploaderror"
                                                                        style="display: none;"></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="form-group m-t-10" style="text-align: center;">
                                                        <div class="col-sm-offset-2 col-sm-12 submit-button">
                                                            <input type="submit" class="btn btn-success " name="approve"
                                                                value="Approve" />
                                                            <input type="submit" class="btn btn-danger " name="reject"
                                                                value="Reject" />
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(
                                                (array_intersect($userRoleId, $Permit_Permission['view_supadmin']) || in_array($user_id, $approvedBy)) &&
                                                    $ptw_night_main->ptw_app_status == 4): ?>
                                                <div class="row g-3 border rounded m-2 p-2 pb-4">
                                                    <div class="container-bg p-9">
                                                        <h5>Permit Approver Approval</h5>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label class="form-label">Reporter Name</label>
                                                            <input type="text" readonly name="reporter_id"
                                                                id='reporter_id' class="form-control"
                                                                value="<?php echo e($username); ?>">
                                                        </div>
                                                        <input type="hidden" id="user_id" name="user_id"
                                                            value="<?php echo e($user_id); ?>">

                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label class="form-label">Designation</label>
                                                            <input type="text" readonly name="DES_NAME" id='DES_NAME'
                                                                class="form-control" value="<?php echo e($Designation); ?>">
                                                            <input type="hidden" id="designation_id"
                                                                name="designation_id"
                                                                value="<?php echo e($user->designation_id); ?>">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label class="form-label">Created Date and Time</label>
                                                            <input type="text" readonly name="reported_date"
                                                                id='reported_date' class="form-control"
                                                                value="<?php echo e(Displaydatetimeformat($currentDateTime)); ?>">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <div class="form-group form-input">
                                                            <label class="form-label require">Reason</label>
                                                            <textarea id="approver_reason" class="form-control" placeholder="Enter Reason" name='approver_reason'
                                                                rows="4" cols="4"></textarea>
                                                            <span class="text-danger assigner_desc_error"
                                                                style="font-size: 12px;"></span>
                                                        </div>
                                                    </div>
                                                    <div class="form-group form-input">
                                                        <div class="fileinput fileinput-new mb-0"
                                                            data-provides="fileinput">
                                                            <div class="fileinput-preview img-thumbnail"
                                                                data-trigger="fileinput"
                                                                style="width: 200px; height: 150px;">
                                                                <img src="<?php echo e(asset('assets/images/photo.png')); ?>" />
                                                            </div>
                                                            <div style="margin-right: 5px;">
                                                                <span class="btn-file" style="display: inline-block;">
                                                                    <span
                                                                        class="btn btn-sm btn-primary fileinput-new">Upload
                                                                        attachment</span>
                                                                    <span
                                                                        class="btn btn-sm btn-warning fileinput-exists">Change</span>
                                                                    <input type="file" name="perm_approver_doc[]"
                                                                        id="perm_approver_doc"
                                                                        class="form-control other_competency_certi required-file"
                                                                        accept="image/*,application/pdf"><br><br>
                                                                    <p class="mini-txt">Accepts only PDF, DOC,
                                                                        DOCX, XLS, XLSX, JPG, JPEG, PNG files
                                                                    </p>
                                                                    <span class="error fileuploaderror"
                                                                        style="display: none;"></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="form-group m-t-10" style="text-align: center;">
                                                        <div class="col-sm-offset-2 col-sm-12 submit-button">
                                                            <input type="submit" class="btn btn-success " name="approve"
                                                                value="Approve" />
                                                            <input type="submit" class="btn btn-danger " name="reject"
                                                                value="Reject" />
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(
                                                (array_intersect($userRoleId, $Permit_Permission['view_supadmin']) ||
                                                    in_array($user_id, $approvedBy) ||
                                                    $user_id == $ptw_night_main->ptw_reporter_id) &&
                                                    $ptw_night_main->ptw_app_status == 6): ?>
                                                <div class="row g-3 border rounded m-2 p-2 pb-4">
                                                    <div class="container-bg p-9">
                                                        <h5>Permit Closure</h5>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label class="form-label">Reporter Name</label>
                                                            <input type="text" readonly name="reporter_id"
                                                                id='reporter_id' class="form-control"
                                                                value="<?php echo e($username); ?>">
                                                        </div>
                                                        <input type="hidden" id="user_id" name="user_id"
                                                            value="<?php echo e($user_id); ?>">

                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label class="form-label">Designation</label>
                                                            <input type="text" readonly name="DES_NAME" id='DES_NAME'
                                                                class="form-control" value="<?php echo e($Designation); ?>">
                                                            <input type="hidden" id="designation_id"
                                                                name="designation_id"
                                                                value="<?php echo e($user->designation_id); ?>">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-input">
                                                            <label class="form-label">Created Date and Time</label>
                                                            <input type="text" readonly name="reported_date"
                                                                id='reported_date' class="form-control"
                                                                value="<?php echo e(Displaydatetimeformat($currentDateTime)); ?>">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <div class="form-group form-input">
                                                            <label class="form-label require">Reason</label>
                                                            <textarea id="closer_reason" class="form-control" placeholder="Enter Reason" name='closer_reason' rows="4"
                                                                cols="4"></textarea>
                                                            <span class="text-danger assigner_desc_error"
                                                                style="font-size: 12px;"></span>
                                                        </div>
                                                    </div>
                                                    <div class="form-group form-input">
                                                        <div class="fileinput fileinput-new mb-0"
                                                            data-provides="fileinput">
                                                            <div class="fileinput-preview img-thumbnail"
                                                                data-trigger="fileinput"
                                                                style="width: 200px; height: 150px;">
                                                                <img src="<?php echo e(asset('assets/images/photo.png')); ?>" />
                                                            </div>
                                                            <div style="margin-right: 5px;">
                                                                <span class="btn-file" style="display: inline-block;">
                                                                    <span
                                                                        class="btn btn-sm btn-primary fileinput-new">Upload
                                                                        attachment</span>
                                                                    <span
                                                                        class="btn btn-sm btn-warning fileinput-exists">Change</span>
                                                                    <input type="file" name="perm_closer_doc[]"
                                                                        id="perm_closer_doc"
                                                                        class="form-control other_competency_certi required-file"
                                                                        accept="image/*,application/pdf"><br><br>
                                                                    <p class="mini-txt">Accepts only PDF, DOC,
                                                                        DOCX, XLS, XLSX, JPG, JPEG, PNG files
                                                                    </p>
                                                                    <span class="error fileuploaderror"
                                                                        style="display: none;"></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="form-group m-t-10" style="text-align: center;">
                                                        <div class="col-sm-offset-2 col-sm-12 submit-button">
                                                            <input type="submit" class="btn btn-success " name="approve"
                                                                value="Close Permit" />
                                                            <input type="submit" class="btn btn-danger " name="reject"
                                                                value="Stop Permit" />
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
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
<?php $__env->stopSection(); ?>

<?php $__env->startPush('script'); ?>
    <script>
$(document).ready(function () {

    $("#actiom_form").validate({
        ignore: ":hidden:not(:file)", // IMPORTANT: validate only visible fields

        rules: {
            reviewer_reason: {
                required: function () {
                    return $("#reviewer_reason").is(":visible");
                }
            },
            approver_reason: {
                required: function () {
                    return $("#approver_reason").is(":visible");
                }
            },
            closer_reason: {
                required: function () {
                    return $("#closer_reason").is(":visible");
                }
            },
        },

        messages: {
            reviewer_reason: "Reason is required",
            approver_reason: "Reason is required",
            closer_reason: "Reason is required",
        },

        errorElement: "span",
        errorClass: "text-danger",

        errorPlacement: function (error, element) {
            if (element.attr("type") === "file") {
                error.insertAfter(element.closest(".form-input"));
            } else {
                error.insertAfter(element);
            }
        },

        highlight: function (element) {
            $(element).addClass("is-invalid");
        },

        unhighlight: function (element) {
            $(element).removeClass("is-invalid");
        }
    });

});
</script>

<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\ptw\permit\night\view.blade.php ENDPATH**/ ?>