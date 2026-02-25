<?php $__env->startSection('title', 'View ATAR - Inspection'); ?>
<?php $__env->startSection('pageurl', admin_url('monthly_inspection/atar')); ?>
<?php $__env->startPush('style'); ?>
    <style>
        .table td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: center;
        }

        #insp_assigner_target_date:disabled,
        #fk_insp_so_datetime:disabled {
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
                            <li class="breadcrumb-item">Inspection Management</li>
                            <li class="breadcrumb-item active">ATAR - Inspection</li>
                            <li class="breadcrumb-item active" aria-current="page">ATAR - Inspection View</li>
                        </ol>
                    </nav>
                </div>

            </div>
            <div class="row">
                <div class="col">
                    <?php
                        $Permission = PERMIS;
                        $url = '';
                        if (isset($insAtarData)) {
                            if ($insAtarData->insp_app_status == 1 || $insAtarData->insp_app_status == 8) {
                                $url = 'monthly_inspection/add/saveStatus';
                            } elseif ($insAtarData->insp_app_status == 4 || $insAtarData->insp_app_status == 7) {
                                $url = 'monthly_inspection/add/action';
                            } elseif ($insAtarData->insp_app_status == 3) {
                                $url = 'monthly_inspection/add/action';
                            } elseif ($insAtarData->insp_app_status == 5 || $insAtarData->insp_app_status == 10) {
                                $url = 'monthly_inspection/add/saveApproveDetails';
                            }
                        }
                    ?>
                  
                        <div class="card mainCard">
                            <div class="card border-top border-0 border-4 border-primary">

                                <div class="card-body">
                                    <div class="card-header">
                                        <div class="d-lg-flex align-items-center gap-3">

                                            <div class="position-relative">
                                                <h5 class="card-title">ATAR - Inspection View</h5>
                                            </div>
                                            <div class="ms-auto">
                                                <?php if (isset($component)) { $__componentOriginalac7f69088198ba705a69e62a8d0c30a0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalac7f69088198ba705a69e62a8d0c30a0 = $attributes; } ?>
<?php $component = App\View\Components\ButtonBack::resolve(['href' => ''.e(admin_url('monthly_inspection/atar')).''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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

                                      <form method="POST" id="observationView" action="<?php echo e(admin_url($url)); ?>" enctype="multipart/form-data">
                        <?php echo csrf_field(); ?>
                                    <div class="col-12">
                                        <div class="card p-3">
                                            <div class="container-bg p-9">
                                                <h5>Basic
                                                    Details</h5>
                                            </div>
                                            <div class="card-body p-0">
                                                <div class="table-responsive table-bordered">
                                                <table class="table" style="width: 100%; margin-bottom: 0;">
                                                    <tbody>
                                                        <tr>
                                                            <td style="width: 20%; text-align: left;"><b>Atar ID</b></td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                <?php echo e($insAtarData->insp_atar_uni_id); ?>

                                                            </td>
                                                            <td style="width: 20%; text-align: left;"><b>Reporter Name</b>
                                                            </td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                <?php echo e(getUsername($insAtarData->insp_reporter_id)); ?>

                                                                <input type="hidden" id="supperviser_reporter_id"
                                                                    name="supperviser_reporter_id"
                                                                    value="<?php echo e($insAtarData->insp_reporter_id); ?>">
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td style="width: 20%; text-align: left;"><b>Reporter's
                                                                    Designation</b></td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                <?php echo e(getDesignationname($insAtarData->insp_reporter_desg_id)); ?>

                                                                <input type="hidden" id="fk_insp_supervisor_des_id"
                                                                    name="fk_insp_supervisor_des_id"
                                                                    value="<?php echo e($insAtarData->insp_reporter_desg_id); ?>">
                                                            </td>
                                                            <td style="width: 20%; text-align: left;"><b>Reported Date and
                                                                    Time</b></td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                <?php echo e(Displaydatetimeformat($insAtarData->insp_report_datetime)); ?>

                                                            </td>
                                                        </tr>

                                                        <tr>
                                                            <td style="width: 20%; text-align: left;">
                                                                <b><?php echo e(__('common.company_name')); ?></b>
                                                            </td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                <?php echo e(getCompanyname(isset($insAtarData->insp_comp_id) ? $insAtarData->insp_comp_id : '-')); ?>

                                                            </td>
                                                            <td style="width: 20%; text-align: left;">
                                                                <b><?php echo e(__('common.loc_name')); ?></b>
                                                            </td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                <?php echo e(getLocationname(isset($insAtarData->insp_area_id) ? $insAtarData->insp_area_id : '-')); ?>

                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td style="width: 20%; text-align: left;">
                                                                <b><?php echo e(__('common.unit_name')); ?></b>
                                                            </td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                <?php echo e(getUnitname(isset($insAtarData->insp_building_id) ? $insAtarData->insp_building_id : '-')); ?>

                                                            </td>
                                                            <td style="width: 20%; text-align: left;">
                                                                <b><?php echo e(__('common.dept_name')); ?></b>
                                                            </td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                <?php echo e(getDepartment(isset($insAtarData->insp_dept_id) ? $insAtarData->insp_dept_id : '-')); ?>

                                                            </td>
                                                        </tr>
                                                        <tr>

                                                            <td style="width: 20%; text-align: left;"><b>Project</b></td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                <?php echo e($insAtarData->insp_project_id); ?>

                                                            </td>
                                                            <td style="width: 20%; text-align: left;"><b>Category</b></td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                <?php echo e($inspectioncat); ?>

                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td style="width: 20%; text-align: left;"><b>Date of
                                                                    Inspection</b>
                                                            </td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                <?php echo e(Displaydateformat($insAtarData->insp_date)); ?>

                                                            </td>
                                                            <td style="width: 20%; text-align: left;"><b>Risk Rating</b>
                                                            </td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td style="width: 25%; text-align: left;">
                                                                <?php echo e($risk_rating); ?>

                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card p-3">
                                    <div class="container-bg p-9">
                                        <h5>Inspection Details</h5>
                                    </div>
                                    <div class="card-body p-0">
                                        <div class="table-responsive table-bordered">
                                            <table class="table" style="width: 100%; margin-bottom: 0;">
                                                <tbody>
                                                    <tr>
                                                        <td style="width: 20%; text-align: left;"><b>Items to be checked</b>
                                                        </td>
                                                        <td style="width: 5%; text-align: center;">:</td>
                                                        <td style="width: 25%; text-align: left;">
                                                            <?php echo e($sub_category_data_name); ?>

                                                        </td>
                                                        <td style="width: 20%; text-align: left;"><b>Outcome</b></td>
                                                        <td style="width: 5%; text-align: center;">:</td>
                                                        <td style="width: 25%; text-align: left;">
                                                            <?php echo e($insAtarData->insp_item_condition != '' ? $item_condition[$insAtarData->insp_item_condition] ?? '-' : '-'); ?>

                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td style="width: 20%; text-align: left;"><b>Description</b></td>
                                                        <td style="width: 5%; text-align: center;">:</td>
                                                        <td style="width: 25%; text-align: left;" colspan="4">
                                                            <?php echo e($insAtarData->insp_desc ?? '-'); ?>

                                                        </td>

                                                    </tr>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($evidenceimg)): ?>
                                                        <tr>
                                                            <td style="width: 20%; text-align: left;"><b>Evidence Images</b>
                                                            </td>
                                                            <td style="width: 5%; text-align: center;">:</td>
                                                            <td colspan="4">
                                                                <div class="row">
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $evidenceimg; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $attachmnt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                        <?php
                                                                            $filepath =
                                                                                $attachmnt->insp_file_path ?? '';
                                                                            $filename = $attachmnt->insp_filename ?? '';
                                                                            $fileFullpath = url($filepath);
                                                                        ?>
                                                                        <div class="col-md-3" style="margin-bottom: 15px;">
                                                                            <img src="<?php echo e($fileFullpath); ?>"
                                                                                alt="Uploaded Image"
                                                                                style="width: 100%; max-width: 100%; height: 200px; object-fit: cover; border: 1px solid #ccc;">
                                                                        </div>
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($insAtarData->insp_app_status >= 2): ?>
                                    <div class="card p-3">
                                        <div class="container-bg p-9">
                                            <h5>Assign / Re-Assign Log Details</h5>

                                        </div>
                                        <div class="card-header m-0 mt-2 "
                                                style="background: orange !important;padding:10px;color:#ffffff;"><b>
                                                    Assign
                                                    Details</b></div>
                                        <div class="card-body p-0">
                                            <div class="table-responsive table-bordered">
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $obslogstatus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $esclog): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                    <table class="table mt-2" style="width: 100%; margin-bottom: 0;">
                                                        <tbody>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>Assign By</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    <?php echo e(getUsername($esclog->fk_insp_supervisor_login_id)); ?>

                                                                </td>
                                                                <td style="width: 20%; text-align: left;"><b>Assigned
                                                                        Person's
                                                                        Role</b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    <?php echo e(getUsername($esclog->fk_insp_supervisor_login_id)); ?>

                                                                    <input type="hidden" id="supperviser_reporter_id"
                                                                        name="supperviser_reporter_id"
                                                                        value="<?php echo e($insAtarData->insp_reporter_id); ?>">
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;"><b>Assigned
                                                                        Person's
                                                                        Designation</b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    <?php echo e(getDesignationname($esclog->fk_insp_supervisor_des_id)); ?>

                                                                    <input type="hidden" id="fk_insp_supervisor_des_id"
                                                                        name="fk_insp_supervisor_des_id"
                                                                        value="<?php echo e($insAtarData->insp_reporter_desg_id); ?>">
                                                                </td>
                                                                <td style="width: 20%; text-align: left;"><b>Assigned Date
                                                                        &
                                                                        Time</b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    <?php echo e(Displaydatetimeformat($esclog->created_at)); ?>

                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>Assign To</b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    
                                                                    <?php echo e(getEmployeename($esclog->fk_new_assigner_id)); ?>

                                                                </td>
                                                                <td style="width: 20%; text-align: left;"><b>Target Date for CA</b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    <?php echo e(Displaydateformat($esclog->fk_insp_new_target_date)); ?>

                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;"><b>Reason for
                                                                        Assign</b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;" colspan="4">
                                                                    <?php echo e(strip_tags($esclog->fk_insp_supervisor_desc)); ?>

                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($insAtarData->insp_app_status == 1 || $insAtarData->insp_app_status == 8): ?>
                                    <div class="card p-3">
                                        <div class="container-bg p-9">
                                            <h5>Status Details</h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <input type="hidden" id="insp_item_auto_id" name="insp_item_auto_id"
                                                    value="<?php echo e($insAtarData->insp_item_auto_id); ?>">
                                                <input type="hidden" id="insp_reporter_id" name="insp_reporter_id"
                                                    value="<?php echo e($insAtarData->insp_reporter_id); ?>">
                                                <!-- Risk Rating -->
                                                <div class="col-md-4">
                                                    <div class="form-group form-input">
                                                        <label class="form-label require">Risk Rating</label>
                                                        <select name="insp_risk_id" id="insp_risk_id"
                                                            class="form-control select2" style="width: 100%">
                                                            <option value="">Select Risk</option>
                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $risk_ratingdropdown; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $id => $risk_level): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                <option value="<?php echo e($id); ?>"
                                                                    <?php if($insAtarData->insp_risk_id == $id): ?> selected <?php endif; ?>>
                                                                    <?php echo e($risk_level); ?>

                                                                </option>
                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                        </select>
                                                        <span class="text-danger cont_company_error"
                                                            style="font-size: 12px;"></span>
                                                    </div>
                                                </div>
                                                <!-- Assignee -->
                                                <div class="col-md-4">
                                                    <div class="form-group form-input">
                                                        <label class="form-label require">Assignee</label>
                                                        <select name="insp_assigner_id" id="insp_assigner_id"
                                                            class="form-control select2" style="width: 100%">
                                                            <option value="">Select Assignee</option>
                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $employeeList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                <option value="<?php echo e(encryptId($employee->user_id)); ?>"
                                                                    <?php if($employee->emp_name == $employee->user_id): ?> selected <?php endif; ?>>
                                                                    <?php echo e($employee->emp_name); ?>

                                                                </option>
                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                        </select>
                                                        <span class="text-danger cont_company_error"
                                                            style="font-size: 12px;"></span>
                                                    </div>
                                                    <input type="hidden" id="assigner_type_id" name="assigner_type_id"
                                                        value="<?php echo e($employee->user_role); ?>">
                                                </div>
                                                <input type="hidden" id="assigner_type_id" name="assigner_type_id"
                                                    value="<?php echo e($employee->user_role); ?>">
                                                <!-- Target Date -->
                                                <div class="col-md-4">
                                                    <div class="form-group form-input">
                                                        <label class="form-label">Target Date</label>
                                                        <input type="text" id="insp_assigner_target_date"
                                                            name="insp_assigner_target_date" disabled
                                                            class="form-control datepicker">
                                                        <input type="hidden" name="insp_assigner_target_date"
                                                            id="insp_assigner_target_date_hidden">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-12 mt-2">
                                                <div class="form-group form-input">
                                                    <label class="form-label require">Remarks</label>
                                                    <textarea id="assigner_desc" class="form-control" name='assigner_desc' rows="4" cols="4"></textarea>
                                                    <span class="text-danger other_cert_start_date_error"
                                                        style="font-size: 12px;"></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="submit-button" style="text-align:center;">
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
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($insAtarData->insp_app_status >= 5 || $insAtarData->insp_app_status == 3): ?>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($obscastatus->isNotEmpty()): ?>
                                        <div class="card p-3">
                                            <div class="container-bg p-9">
                                                <h5>Action Taken Log Details</h5>
                                            </div>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $obscastatus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                <div class="card-body p-0 <?php echo e($loop->first ? '' : 'mt-2'); ?>">
                                                    <div class="table-responsive table-bordered">
                                                        <table class="table" style="width: 100%; margin-bottom: 0;">
                                                            <tbody>
                                                                <tr>
                                                                    <td style="width: 20%; text-align: left;"><b>Assignee
                                                                            Name</b></td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td style="width: 25%; text-align: left;">
                                                                        <?php echo e(getUsername($status->fk_insp_assigner_login_id)); ?>

                                                                    </td>
                                                                    <td style="width: 20%; text-align: left;"><b>Assignee
                                                                            Role</b></td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td style="width: 25%; text-align: left;">
                                                                        <?php echo e(getUserRoleName($status->fk_insp_assigner_login_id)); ?>

                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="width: 20%; text-align: left;"><b>Assignee
                                                                            Designation</b></td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td style="width: 25%; text-align: left;">
                                                                        <?php echo e(getDesignationname($status->fk_insp_assigner_des_id)); ?>

                                                                    </td>
                                                                    <td style="width: 20%; text-align: left;"><b>Submitted
                                                                            Date</b></td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td style="width: 25%; text-align: left;">
                                                                        <?php echo e(Displaydateformat($status->fk_insp_ca_datetime)); ?>

                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="width: 20%; text-align: left;">
                                                                        <b>Description
                                                                            entered by Assignee</b></td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td style="width: 75%; text-align: left;"
                                                                        colspan="4">
                                                                        <?php echo e($status->fk_insp_ca_desc); ?>

                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="width: 20%; text-align: left;">
                                                                        <b>Uploaded Images</b>
                                                                    </td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td style="width: 75%; text-align: left;" colspan="4">
                                                                        <div style="display: flex; flex-wrap: wrap; gap: 10px;">

                                                                            <?php
                                                                                $filteredImages = $actionimage->where(
                                                                                    'fk_ca_log_id',
                                                                                    $status->ca_log_id
                                                                                );
                                                                            ?>

                                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($filteredImages->isNotEmpty()): ?>
                                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $filteredImages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $actimg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>

                                                                                    <?php
                                                                                        $filePath = $actimg->insp_file_path
                                                                                            ? asset('storage/' . $actimg->insp_file_path)
                                                                                            : asset('assets/images/photo.png');

                                                                                        $extension = strtolower(
                                                                                            pathinfo($actimg->insp_file_path, PATHINFO_EXTENSION)
                                                                                        );

                                                                                        $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'];
                                                                                    ?>

                                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(in_array($extension, $imageExtensions)): ?>
                                                                                        
                                                                                        <div class="fileinput-preview img-thumbnail"
                                                                                            style="width: 200px; height: 150px; text-align: center; overflow: hidden;">
                                                                                            <a data-fancybox="gallery" href="<?php echo e($filePath); ?>">
                                                                                                <img src="<?php echo e($filePath); ?>"
                                                                                                    alt="Uploaded Image"
                                                                                                    style="max-width: 100%; max-height: 100%; border-radius: 5px;">
                                                                                            </a>
                                                                                        </div>
                                                                                    <?php else: ?>
                                                                                        
                                                                                        <div class="img-thumbnail"
                                                                                            style="width: 200px; height: 150px; display: flex; align-items: center; justify-content: center;">
                                                                                            <a href="<?php echo e($filePath); ?>" target="_blank">
                                                                                                📄 View Document
                                                                                            </a>
                                                                                        </div>
                                                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                                            <?php else: ?>
                                                                                <p>No images uploaded.</p>
                                                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                                                        </div>
                                                                    </td>
                                                                </tr>

                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                        </div>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($getObsApproval->isNotEmpty()): ?>
                                    <div class="card p-3">
                                        <div class="container-bg p-9">
                                            <h5>EPC E&S Manager Approval Log Details</h5>
                                        </div>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $getObsApproval; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $approval): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                            <div class="card-body p-0 <?php echo e($loop->first ? '' : 'mt-2'); ?>">
                                                <div class="table-responsive table-bordered">
                                                    <table class="table" style="width: 100%; margin-bottom: 0;">
                                                        <tbody>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b><?php echo e(__('common.status')); ?></b>
                                                                </td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($approval->approval_type_id == 1): ?>
                                                                        <span class="badge bg-success">Approved</span>
                                                                    <?php else: ?>
                                                                        <span class="badge bg-danger">Rejected</span>
                                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                                </td>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>Approved/Rejected
                                                                        Date & Time</b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    <?php echo e(Displaydatetimeformat($approval->approver_report_dt)); ?>

                                                                    <input type="hidden" id="supperviser_reporter_id"
                                                                        name="supperviser_reporter_id"
                                                                        value="<?php echo e($insAtarData->insp_reporter_id); ?>">
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 20%; text-align: left;">
                                                                    <b>Approved/Rejected
                                                                        By</b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    <?php echo e(getUsername($approval->approver_login_id)); ?>

                                                                    <input type="hidden" id="fk_insp_supervisor_des_id"
                                                                        name="fk_insp_supervisor_des_id"
                                                                        value="<?php echo e($insAtarData->insp_reporter_desg_id); ?>">
                                                                </td>
                                                                <td style="width: 20%; text-align: left;"><b>CA Completed
                                                                        By</b></td>
                                                                <td style="width: 5%; text-align: center;">:</td>
                                                                <td style="width: 25%; text-align: left;">
                                                                    <?php echo e(getUsername($approval->fk_assigner_login_id)); ?>


                                                                </td>
                                                            </tr>
                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($approval->approval_type_id == 2): ?>
                                                                <tr>
                                                                    <td style="width: 20%; text-align: left;"><b>Rejected
                                                                            for
                                                                            Reason</b></td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td style="width: 75%; text-align: left;"
                                                                        colspan="5">
                                                                        <?php echo e($approval->fk_approver_rej_desc); ?>

                                                                    </td>
                                                                </tr>
                                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($approval->approval_type_id == 1): ?>
                                                                <tr>
                                                                    <td style="width: 20%; text-align: left;"><b>Approved
                                                                            Reason</b></td>
                                                                    <td style="width: 5%; text-align: center;">:</td>
                                                                    <td style="width: 75%; text-align: left;"
                                                                        colspan="5">
                                                                        <?php echo e($approval->fk_approver_app_desc); ?>

                                                                    </td>
                                                                </tr>
                                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(
                                    ($insAtarData->insp_app_status == 4 || $insAtarData->insp_app_status == 7) &&
                                        (in_array((int) $user_type, $Permission['view_ad']) ||
                                            in_array((int) $user_type, $Permission['view_supadmin']) ||
                                            $obslogstatus[0]['fk_new_assigner_id'] == $user_id)): ?>
                                    <div class="card p-3">
                                        <div class="container-bg p-9">
                                            <h5>Action Taken</h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <input type="hidden" id="insp_item_auto_id" name="insp_item_auto_id"
                                                        value="<?php echo e($insAtarData->insp_item_auto_id); ?>">
                                                    <input type="hidden" id="insp_reporter_id" name="insp_reporter_id"
                                                        value="<?php echo e($insAtarData->insp_reporter_id); ?>">
                                                    <input type="hidden" id="user_id" name="user_id"
                                                        value="<?php echo e($user_id); ?>">
                                                    <input type="hidden" id="user_type" name="user_type"
                                                        value="<?php echo e($user_type); ?>">
                                                    <input type="hidden" id="user_des" name="user_des"
                                                        value="<?php echo e($user_des); ?>">
                                                    <div class="form-group form-input">
                                                        <label class="form-label require">Description</label>
                                                        <textarea id="insp_assigner_desc" class="form-control" placeholder="Enter Description" name='insp_assigner_desc'
                                                            rows="4" cols="4"></textarea>
                                                        <span class="text-danger other_cert_start_date_error"
                                                            style="font-size: 12px;"></span>
                                                    </div>
                                                </div>
                                                <div class="col-md-12 mt-2 float-end">
                                                    <span class="btn btn-xs btn-success float-end addMorcerti"><i
                                                            class="fa fa-plus-square"></i> Add More</span>
                                                </div>
                                                <div class="col-md-12 competency-details">
                                                    <div class="row">
                                                        <div class="col-md-4 mt-2">
                                                            <label class="mb-2">Image Upload</label>
                                                            <div class="form-group form-input">
                                                                <div class="fileinput fileinput-new"
                                                                    data-provides="fileinput">
                                                                    <div class="fileinput-preview img-thumbnail"
                                                                        data-trigger="fileinput"
                                                                        style="width: 200px; height: 150px;">
                                                                        <img
                                                                            src="<?php echo e(asset('assets/images/photo.png')); ?>" />
                                                                    </div>
                                                                    <div style="margin-right: 5px;">
                                                                        <span class="btn-file"
                                                                            style="display: inline-block;">
                                                                            <span
                                                                                class="btn btn-sm btn-primary fileinput-new">Upload
                                                                                attachment</span>
                                                                            <span
                                                                                class="btn btn-sm btn-warning fileinput-exists">Change</span>
                                                                            <input type="file" name="useeafterfix[]"
                                                                                class="form-control other_competency_certi"
                                                                                accept="image/*,application/pdf"><br>
                                                                    </div>
                                                                </div>
                                                                <span class="error fileuploaderror"></span>
                                                            </div><br>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="submit-button" style="text-align:center;">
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
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(
                                    ($insAtarData->insp_app_status == 5 || $insAtarData->insp_app_status == 10) &&
                                        (in_array((int) $user_type, $Permission['view_ad']) ||
                                            in_array((int) $user_type, $Permission['view_supadmin']) ||
                                            $insAtarData->insp_reporter_id == $user_id)): ?>
                                    <div class="card p-3">
                                        <div class="container-bg p-9">
                                            <h5>EPC E&S Manager Approve Details</h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="form-group form-input">
                                                        <label class="form-label">Name</label>
                                                        <input type="text" readonly name="so_name" id='so_name'
                                                            class="form-control"
                                                            value="<?php echo e(getUsername($insAtarData->insp_reporter_id)); ?>">
                                                    </div>
                                                    <input type="hidden" id="fk_insp_so_login_id"
                                                        name="fk_insp_so_login_id"
                                                        value="<?php echo e($insAtarData->insp_reporter_id); ?>">
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group form-input">
                                                        <label class="form-label">Designation</label>
                                                        <input type="text" readonly name="so_desg_name"
                                                            id='insp_by_des' class="form-control"
                                                            value="<?php echo e(getDesignationname($insAtarData->user_desgination_id)); ?>">
                                                    </div>
                                                </div>
                                                <input type="hidden" id="fk_insp_so_role_id" name="fk_insp_so_role_id"
                                                    value="<?php echo e($insAtarData->insp_reporter_type_id); ?>">
                                                <div class="col-md-4">
                                                    <div class="form-group form-input">
                                                        <label class="form-label">Date and Time</label>
                                                        <input type="text" id="fk_insp_so_datetime"
                                                            name="fk_insp_so_datetime"
                                                            value="<?php echo e(Displaydatetimeformat(now())); ?>" disabled
                                                            class="form-control datepicker">
                                                        <input type="hidden" name="fk_insp_so_datetime"
                                                            value="<?php echo e(Displaydatetimeformat(now())); ?>" />
                                                    </div>
                                                </div>
                                                <input type="hidden" id="fk_insp_so_login_id" name="fk_insp_so_login_id"
                                                    value="<?php echo e($insAtarData->insp_reporter_id); ?>">
                                                <div class="col-md-12 mt-2">
                                                    <div class="form-group form-input">
                                                        <label class="form-label require">Reason</label>
                                                        <textarea id="insp_hsse_es_type_id" class="form-control" name='insp_hsse_es_type_id' rows="4" cols="4"></textarea>
                                                        <span class="text-danger other_cert_start_date_error"
                                                            style="font-size: 12px;"></span>
                                                    </div>
                                                </div>
                                            </div>
                                            <input type="hidden" id="insp_item_auto_id" name="insp_item_auto_id"
                                                value="<?php echo e($insAtarData->insp_item_auto_id); ?>">
                                            <input type="hidden" name="aisi_login_id"
                                                value="<?php echo e($insAtarData->insp_assigner_id); ?>" />
                                            <input type="hidden" name="aisi_role_id"
                                                value="<?php echo e($insAtarData->insp_assigner_type_id); ?>" />
                                            <input type="hidden" name="aisi_report_dt" value="<?php echo e(now()); ?>" />
                                            <input type="hidden" name="aisi_desc"
                                                value="<?php echo e($insAtarData->insp_assigner_desc); ?>" />
                                            <input type="hidden" name="fk_insp_main_auto_id"
                                                value="<?php echo e($insAtarData->fk_insp_main_auto_id); ?>" /> <input type="hidden"
                                                name="aisi_target_date"
                                                value="<?php echo e($insAtarData->insp_final_tar_date_time); ?>" />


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
                        </div>
                </div>
                </form>
            </div>
        </div>
    </div>
    </div>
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
                <span class="float-right removeCertinew"><i class="fa fa-trash"></i></span>
                <div class="form-group form-input">
                    <div class="fileinput fileinput-new" data-provides="fileinput">
                        <div class="fileinput-preview img-thumbnail" data-trigger="fileinput" style="width: 200px; height: 150px;">
                            <img src="<?php echo e(asset('assets/images/photo.png')); ?>" />
                        </div>
                        <div style="margin-right: 5px;">
                            <span class="btn-file" style="display: inline-block;">
                                <span class="btn btn-sm btn-primary fileinput-new">Upload attachment</span>
                                <span class="btn btn-sm btn-warning fileinput-exists">Change</span>
                                <input type="file" name="useeafterfix[]" class="form-control other_competency_certi" accept="image/*,appl"><br>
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

        $(document).ready(function() {
            dateData();
            setTargetDate();

            function setTargetDate() {
                var riskRating = $('#insp_risk_id').val();
                console.log('Risk Rating:', riskRating);
                if (!riskRating) {
                    $('#insp_assigner_target_date').val('');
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
                    $('#insp_assigner_target_date').val('');
                    return;
                }
                var formattedDate = ('0' + targetDate.getDate()).slice(-2) + '-' +
                    ('0' + (targetDate.getMonth() + 1)).slice(-2) + '-' +
                    targetDate.getFullYear();

                $('#insp_assigner_target_date').val(formattedDate);
                $('#insp_assigner_target_date').datepicker('update', formattedDate);
                $('#insp_assigner_target_date_hidden').val(formattedDate)
            }
            $('#insp_risk_id').on('change', function() {
                setTargetDate();
            });
        });


        $(document).ready(function() {
            $('#observationView').validate({
                ignore: [],
                rules: {
                    insp_assigner_id: {
                        required: true
                    },
                    assigner_desc: {
                        required: true
                    },
                    insp_risk_id: {
                        required: true
                    },
                    insp_assigner_desc: {
                        required: true
                    },
                    assigner_description: {
                        required: true
                    },
                    insp_hsse_type_id: {
                        required: true
                    },
                    // 'useeafterfix[]': {
                    //     required: function() {
                    //         return $('input[name="useeafterfix[]"]').filter(function() {
                    //             return this.value !== "";
                    //         }).length === 0;
                    //     },
                    //     extension: "jpg|jpeg|png|gif|bmp",
                    // },
                    insp_hsse_es_type_id: {
                        required: true
                    },
                },
                messages: {
                    insp_assigner_id: {
                        required: "<?php echo e(__('Select Assignee')); ?>"
                    },
                    assigner_desc: {
                        required: "<?php echo e(__('Select Remarks')); ?>"
                    },
                    insp_risk_id: {
                        required: "<?php echo e(__('Select Risk Rating')); ?>"
                    },
                    insp_assigner_desc: {
                        required: "<?php echo e(__('Description required')); ?>"
                    },
                    assigner_description: {
                        required: "<?php echo e(__('Description required')); ?>"
                    },
                    insp_hsse_type_id: {
                        required: "<?php echo e(__('Reason required')); ?>"
                    },
                    // 'useeafterfix[]': {
                    //     required: "<?php echo e(__('Image upload is required')); ?>",
                    //     extension: "Please upload a valid image (jpg, jpeg, png, gif, bmp).",
                    // },
                    insp_hsse_es_type_id: {
                        required: "<?php echo e(__('Reason required')); ?>"
                    },
                },
                errorElement: 'span',
                errorPlacement: function(error, element) {
                    error.addClass('invalid-feedback');
                    element.closest('.form-input').append(error);
                },
                highlight: function(element, errorClass, validClass) {
                    if (element.id !== "insp_date") {
                        $(element).addClass('is-invalid');
                    }
                },
                unhighlight: function(element, errorClass, validClass) {
                    if (element.id !== "insp_date") {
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

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views\inspection\monthly_inspection\atarview.blade.php ENDPATH**/ ?>