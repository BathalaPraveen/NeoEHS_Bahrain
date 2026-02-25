<?php $__env->startSection('title', 'View Legal Compliance'); ?>
<?php $__env->startSection('pageurl', admin_url('legal_compliance/list')); ?>
<?php $__env->startPush('style'); ?>
    <style>
        .table td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: center;
        }
        #atar_assigner_target_date:disabled,
        #fk_atar_so_datetime:disabled {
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
                            <li class="breadcrumb-item">Legal Compliance Management</li>
                            <li class="breadcrumb-item"><a href="<?php echo e(admin_url('legal_compliance/list')); ?>"
                                    class="">Legal Compliance List</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Legal Compliance view</li>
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
                                            <h5 class="card-title">Legal Compliance View</h5>
                                        </div>
                                        <div class="ms-auto">
                                            <?php if (isset($component)) { $__componentOriginalac7f69088198ba705a69e62a8d0c30a0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalac7f69088198ba705a69e62a8d0c30a0 = $attributes; } ?>
<?php $component = App\View\Components\ButtonBack::resolve(['href' => ''.e(admin_url('legal_compliance/list')).''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
                                <div class="card">
                                    <div class="card-body ">
                                        <?php
                                            $Permission = PERMIS;
                                            $url = '';
                                            if (isset($LegalComplianceData)) {
                                                if (
                                                    $LegalComplianceData->atar_app_status == 1 ||
                                                    $LegalComplianceData->atar_app_status == 8
                                                ) {
                                                    $url = 'legal_compliance/add/saveStatus';
                                                } elseif (
                                                    $LegalComplianceData->atar_app_status == 4 ||
                                                    $LegalComplianceData->atar_app_status == 7
                                                ) {
                                                    $url = 'legal_compliance/add/action';
                                                } elseif (
                                                    $LegalComplianceData->atar_app_status == 5 ||
                                                    $LegalComplianceData->atar_app_status == 10
                                                ) {
                                                    $url = 'legal_compliance/add/saveFinalApproveDetails';
                                                }
                                            }
                                        ?>
                                        <form method="POST" id="legalView" action="<?php echo e(admin_url($url)); ?>"
                                            enctype="multipart/form-data">
                                            <?php echo csrf_field(); ?>
                                            <div class="row">
                                                <!-- Personal Details Card -->
                                                <div class="col-12">
                                                    <div class="card p-3">
                                                        <div class="container-bg p-9">
                                                            <b>Basic Details</b>
                                                        </div>
                                                        <div class="card-body p-0">
                                                            <div class="table-responsive table-bordered">
                                                                <table class="table"
                                                                    style="width: 100%; margin-bottom: 0;">
                                                                    <tbody>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>Legal
                                                                                    Compliance ID</b></td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                <?php echo e($LegalComplianceData->atar_id); ?>

                                                                            </td>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>Reporter
                                                                                    Name</b></td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                <?php echo e(getUsername($LegalComplianceData->atar_reporter_id)); ?>

                                                                                <input type="hidden"
                                                                                    id="supperviser_reporter_id"
                                                                                    name="supperviser_reporter_id"
                                                                                    value="<?php echo e($LegalComplianceData->atar_reporter_id); ?>">
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>Reporter's
                                                                                    Designation</b></td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                <?php echo e(getDesignationname($LegalComplianceData->atar_reporter_desg_id)); ?>

                                                                                <input type="hidden"
                                                                                    id="fk_atar_supervisor_des_id"
                                                                                    name="fk_atar_supervisor_des_id"
                                                                                    value="<?php echo e($LegalComplianceData->atar_reporter_desg_id); ?>">
                                                                            </td>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>Reported
                                                                                    Date and Time</b></td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                <?php echo e(Displaydatetimeformat($LegalComplianceData->atar_report_datetime)); ?>

                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b><?php echo e(__('common.company_name')); ?></b></td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                <?php echo e(getCompanyname(isset($LegalComplianceData->atar_comp_id) ? $LegalComplianceData->atar_comp_id : '-')); ?>

                                                                            </td>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b><?php echo e(__('common.loc_name')); ?></b></td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                <?php echo e(getLocationname(isset($LegalComplianceData->atar_loc_id) ? $LegalComplianceData->atar_loc_id : '-')); ?>

                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b><?php echo e(__('common.unit_name')); ?></b></td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                <?php echo e(getUnitname(isset($LegalComplianceData->atar_spec_loc_id) ? $LegalComplianceData->atar_spec_loc_id : '-')); ?>

                                                                            </td>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b><?php echo e(__('common.dept_name')); ?></b></td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                <?php echo e(getDepartment(isset($LegalComplianceData->atar_dept_id) ? $LegalComplianceData->atar_dept_id : '-')); ?>

                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>Date of
                                                                                    Legal Compliance</b></td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                <?php echo e(Displaydateformat($LegalComplianceData->atar_report_datetime)); ?>

                                                                            </td>
                                                                            <td style="width: 20%; text-align: left;">
                                                                                <b>Legal
                                                                                    Description</b></td>
                                                                            <td style="width: 5%; text-align: center;">:
                                                                            </td>
                                                                            <td style="width: 25%; text-align: left;">
                                                                                <?php echo e(strip_tags($LegalComplianceData->atar_imp_desc)); ?>

                                                                            </td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($image->isNotEmpty()): ?>
                                                                <label class="mt-2 mb-2 ml-2">&nbsp;&nbsp;&nbsp;Uploaded
                                                                    Images:</label>
                                                                <div class="row col-md-12 ms-2">
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $image; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $images): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                        <div class="col-md-3 mb-2">
                                                                            <div class="fileinput-preview img-thumbnail"
                                                                                style="width: 200px; height: 150px; text-align: center;">
                                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($images->atar_file_path)): ?>
                                                                                    <?php
                                                                                        $fileFullpath = asset(
                                                                                            '' .
                                                                                                $images->atar_file_path,
                                                                                        );
                                                                                        // Full image path
                                                                                    ?>
                                                                                    <a data-fancybox="gallery"
                                                                                        href="<?php echo e($fileFullpath); ?>">
                                                                                        <img src="<?php echo e($fileFullpath); ?>"
                                                                                            alt="Legal Compliance Image"
                                                                                            style="max-width: 100%; max-height: 100%; border-radius: 5px;" />
                                                                                    </a>
                                                                                <?php else: ?>
                                                                                    <img src="<?php echo e(asset('assets/images/photo.png')); ?>"
                                                                                        alt="No file selected"
                                                                                        style="max-width: 100%; max-height: 100%; border-radius: 5px;" />
                                                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                                            </div>
                                                                        </div>
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                                </div>
                                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                        </div>
                                                    </div>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(
                                                        $LegalComplianceData->atar_app_status > 2 &&
                                                            $LegalComplianceData->atar_app_status != 9 &&
                                                            $LegalComplianceData->atar_app_status != 2): ?>
                                                        <div class="card p-3">
                                                            <div class="container-bg p-9">
                                                                <b>Assign / Re-Assign Log Details</b>
                                                            </div>
                                                            <div class="card-header m-0 mt-2 "
                                                                style="background: #e45454 !important;padding:10px;color:#ffffff;">
                                                                <b>
                                                                    Assign Details</b></div>
                                                            <div class="card-body p-0">
                                                                <div class="table-responsive table-bordered">
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $atarlogstatus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lgesc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                        <table class="table mt-2"
                                                                            style="width: 100%; margin-bottom: 0;">
                                                                            <tbody>
                                                                                <tr>
                                                                                    <td
                                                                                        style="width: 20%; text-align: left;">
                                                                                        <b><?php echo e(__('common.assign_by')); ?></b>
                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 5%; text-align: center;">
                                                                                        :</td>
                                                                                    <td
                                                                                        style="width: 25%; text-align: left;">
                                                                                        <?php echo e(getUsername($lgesc->fk_atar_hsse_assigner_login_id)); ?>

                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 20%; text-align: left;">
                                                                                        <b>Assigned
                                                                                            Person's Role</b></td>
                                                                                    <td
                                                                                        style="width: 5%; text-align: center;">
                                                                                        :</td>
                                                                                    <td
                                                                                        style="width: 25%; text-align: left;">
                                                                                        <?php echo e(getUserrole($lgesc->fk_atar_hsse_assigner_role_id)); ?>

                                                                                    </td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td
                                                                                        style="width: 20%; text-align: left;">
                                                                                        <b>Assigned
                                                                                            Person's Designation</b></td>
                                                                                    <td
                                                                                        style="width: 5%; text-align: center;">
                                                                                        :</td>
                                                                                    <td
                                                                                        style="width: 25%; text-align: left;">
                                                                                        <?php echo e(getDesignationname($lgesc->fk_atar_hsse_assigner_des_id)); ?>

                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 20%; text-align: left;">
                                                                                        <b>Assigned
                                                                                            Date & Time</b></td>
                                                                                    <td
                                                                                        style="width: 5%; text-align: center;">
                                                                                        :</td>
                                                                                    <td
                                                                                        style="width: 25%; text-align: left;">
                                                                                        <?php echo e(Displaydatetimeformat($lgesc->fk_atar_man_new_target_datetime)); ?>

                                                                                    </td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td
                                                                                        style="width: 20%; text-align: left;">
                                                                                        <b><?php echo e(__('common.assign_to')); ?></b>
                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 5%; text-align: center;">
                                                                                        :</td>
                                                                                    <td
                                                                                        style="width: 25%; text-align: left;">
                                                                                        <?php echo e(getUsername($lgesc->fk_new_assign_hod_id)); ?>

                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 20%; text-align: left;">
                                                                                        <b>Target Date for CA</b></td>
                                                                                    <td
                                                                                        style="width: 5%; text-align: center;">
                                                                                        :</td>
                                                                                    <td
                                                                                        style="width: 25%; text-align: left;">
                                                                                        <?php echo e(Displaydateformat($lgesc->fk_atar_new_target_date)); ?>

                                                                                    </td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td
                                                                                        style="width: 20%; text-align: left;">
                                                                                        <b>Reason for
                                                                                            Assign</b></td>
                                                                                    <td
                                                                                        style="width: 5%; text-align: center;">
                                                                                        :</td>
                                                                                    <td style="width: 25%; text-align: left;"
                                                                                        colspan="4">
                                                                                        <?php echo e(strip_tags($lgesc->fk_atar_hsse_assigner_desc)); ?>

                                                                                    </td>
                                                                                </tr>
                                                                            </tbody>
                                                                        </table>
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(
                                                        ($LegalComplianceData->atar_app_status >= 5 || $LegalComplianceData->atar_app_status == 3) &&
                                                            $LegalComplianceData->atar_app_status != 9 &&
                                                            $LegalComplianceData->atar_app_status != 10 &&
                                                            $atarcastatus->count() > 0): ?>
                                                        <div class="card p-3 mb-3">
                                                            <div class="container-bg p-9">
                                                                <b>Action Taken Log Details</b>
                                                            </div>
                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $atarcastatus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                <div
                                                                    class="card-body p-0 <?php echo e($loop->first ? '' : 'mt-2'); ?>">
                                                                    <div class="table-responsive table-bordered">
                                                                        <table class="table "
                                                                            style="width: 100%; margin-bottom: 0;">
                                                                            <tbody>
                                                                                <tr>
                                                                                    <td
                                                                                        style="width: 20%; text-align: left;">
                                                                                        <b>Assignee
                                                                                            Name</b></td>
                                                                                    <td
                                                                                        style="width: 5%; text-align: center;">
                                                                                        :</td>
                                                                                    <td
                                                                                        style="width: 25%; text-align: left;">
                                                                                        <?php echo e(getUsername($status->fk_atar_assigner_login_id)); ?>

                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 20%; text-align: left;">
                                                                                        <b>Assignee
                                                                                            Role</b></td>
                                                                                    <td
                                                                                        style="width: 5%; text-align: center;">
                                                                                        :</td>
                                                                                    <td
                                                                                        style="width: 25%; text-align: left;">
                                                                                        <?php echo e(getUsername($status->fk_atar_assigner_role_id)); ?>

                                                                                    </td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td
                                                                                        style="width: 20%; text-align: left;">
                                                                                        <b>Assignee
                                                                                            Designation</b></td>
                                                                                    <td
                                                                                        style="width: 5%; text-align: center;">
                                                                                        :</td>
                                                                                    <td
                                                                                        style="width: 25%; text-align: left;">
                                                                                        <?php echo e(getDesignationname($status->fk_atar_assigner_des_id)); ?>

                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 20%; text-align: left;">
                                                                                        <b>Submitted
                                                                                            Date</b></td>
                                                                                    <td
                                                                                        style="width: 5%; text-align: center;">
                                                                                        :</td>
                                                                                    <td
                                                                                        style="width: 25%; text-align: left;">
                                                                                        <?php echo e(Displaydateformat($status->fk_atar_ca_datetime)); ?>

                                                                                    </td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td
                                                                                        style="width: 20%; text-align: left;">
                                                                                        <b>Description
                                                                                            entered by Assignee</b></td>
                                                                                    <td
                                                                                        style="width: 5%; text-align: center;">
                                                                                        :</td>
                                                                                    <td style="width: 75%; text-align: left;"
                                                                                        colspan="4">
                                                                                        <?php echo e($status->fk_atar_ca_desc); ?>

                                                                                    </td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td
                                                                                        style="width: 20%; text-align: left;">
                                                                                        <b>Uploaded
                                                                                            Images</b></td>
                                                                                    <td
                                                                                        style="width: 5%; text-align: center;">
                                                                                        :</td>
                                                                                    <td style="width: 75%; text-align: left;"
                                                                                        colspan="4">
                                                                                        <div
                                                                                            style="display: flex; flex-wrap: wrap; gap: 10px;">
                                                                                            <?php
                                                                                                $filteredImages = $actionimage->where(
                                                                                                    'fk_ca_log_id',
                                                                                                    $status->ca_log_id,
                                                                                                );
                                                                                            ?>
                                                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($filteredImages->isNotEmpty()): ?>
                                                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $filteredImages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $actimg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                                                    <?php
                                                                                                        $fileFullpath = !empty(
                                                                                                            $actimg->atar_file_path
                                                                                                        )
                                                                                                            ? asset(
                                                                                                                '' .
                                                                                                                    $actimg->atar_file_path,
                                                                                                            )
                                                                                                            : asset(
                                                                                                                'assets/images/photo.png',
                                                                                                            );
                                                                                                    ?>
                                                                                                    <div class="fileinput-preview img-thumbnail"
                                                                                                        style="width: 200px; height: 150px; text-align: center; overflow: hidden;">
                                                                                                        <a data-fancybox="gallery"
                                                                                                            href="<?php echo e($fileFullpath); ?>">
                                                                                                            <img src="<?php echo e($fileFullpath); ?>"
                                                                                                                alt="Legal Compliance Image"
                                                                                                                style="max-width: 100%; max-height: 100%; border-radius: 5px;" />
                                                                                                        </a>
                                                                                                    </div>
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
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($getLegalfinalApproval->isNotEmpty()): ?>
                                                        <div class="card p-3">
                                                            <div class="container-bg p-9">
                                                                <b>Approval Log Details</b>
                                                            </div>
                                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $getLegalfinalApproval; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $finalapproval): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                                                <div
                                                                    class="card-body p-0 <?php echo e($loop->first ? '' : 'mt-2'); ?>">
                                                                    <div class="table-responsive table-bordered">
                                                                        <table class="table"
                                                                            style="width: 100%; margin-bottom: 0;">
                                                                            <tbody>
                                                                                <tr>
                                                                                    <td
                                                                                        style="width: 20%; text-align: left;">
                                                                                        <b>Status</b>
                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 5%; text-align: center;">
                                                                                        :</td>
                                                                                    <td
                                                                                        style="width: 25%; text-align: left;">
                                                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($finalapproval->approval_type_id == 1): ?>
                                                                                            <span
                                                                                                class="badge bg-success">Approved</span>
                                                                                        <?php else: ?>
                                                                                            <span
                                                                                                class="badge bg-danger">Rejected</span>
                                                                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 20%; text-align: left;">
                                                                                        <b>Approved/Rejected Date & Time</b>
                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 5%; text-align: center;">
                                                                                        :</td>
                                                                                    <td
                                                                                        style="width: 25%; text-align: left;">
                                                                                        <?php echo e(Displaydatetimeformat($finalapproval->exec_report_dt)); ?>

                                                                                        <input type="hidden"
                                                                                            id="supperviser_reporter_id"
                                                                                            name="supperviser_reporter_id"
                                                                                            value="<?php echo e($LegalComplianceData->atar_reporter_id); ?>">
                                                                                    </td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td
                                                                                        style="width: 20%; text-align: left;">
                                                                                        <b>Approved/Rejected By</b>
                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 5%; text-align: center;">
                                                                                        :</td>
                                                                                    <td
                                                                                        style="width: 25%; text-align: left;">
                                                                                        <?php echo e(getUsername($finalapproval->exec_login_id)); ?>

                                                                                        <input type="hidden"
                                                                                            id="fk_atar_supervisor_des_id"
                                                                                            name="fk_atar_supervisor_des_id"
                                                                                            value="<?php echo e($LegalComplianceData->atar_reporter_desg_id); ?>">
                                                                                    </td>
                                                                                    <td
                                                                                        style="width: 20%; text-align: left;">
                                                                                        <b>CA
                                                                                            Completed By</b></td>
                                                                                    <td
                                                                                        style="width: 5%; text-align: center;">
                                                                                        :</td>
                                                                                    <td
                                                                                        style="width: 25%; text-align: left;">
                                                                                        <?php echo e(getUsername($finalapproval->fk_uh_login_id)); ?>

                                                                                    </td>
                                                                                </tr>
                                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($finalapproval->approval_type_id == 1): ?>
                                                                                    <tr>
                                                                                        <td
                                                                                            style="width: 20%; text-align: left;">
                                                                                            Approved
                                                                                            Reason<b></b></td>
                                                                                        <td
                                                                                            style="width: 5%; text-align: center;">
                                                                                            :</td>
                                                                                        <td style="width: 75%; text-align: left;"
                                                                                            colspan="5">
                                                                                            <?php echo e($finalapproval->fk_uh_app_desc); ?>

                                                                                        </td>
                                                                                    </tr>
                                                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($finalapproval->approval_type_id == 2): ?>
                                                                                    <tr>
                                                                                        <td
                                                                                            style="width: 20%; text-align: left;">
                                                                                            <b>Rejected
                                                                                                for Reason</b></td>
                                                                                        <td
                                                                                            style="width: 5%; text-align: center;">
                                                                                            :</td>
                                                                                        <td style="width: 75%; text-align: left;"
                                                                                            colspan="5">
                                                                                            <?php echo e($finalapproval->fk_uh_rej_desc); ?>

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
                                                    <?php
                                                        $user_id = Auth::id();
                                                        $userRoleId = getUserRoleId($user_id);
                                                    ?>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(
                                                        ($LegalComplianceData->atar_app_status == 1 || $LegalComplianceData->atar_app_status == 8) &&
                                                            ($user_id == 1 || array_intersect($userRoleId, $Permission['view_ad']))): ?>
                                                        <div class="card p-3">
                                                            <div class="container-bg p-9">
                                                                <b>Status Details</b>
                                                            </div>
                                                            <div class="card-body">
                                                                <div class="row">
                                                                    <input type="hidden" id="atar_auto_id"
                                                                        name="atar_auto_id"
                                                                        value="<?php echo e($LegalComplianceData->atar_auto_id); ?>">
                                                                    <input type="hidden" id="atar_reporter_id"
                                                                        name="atar_reporter_id"
                                                                        value="<?php echo e($LegalComplianceData->atar_reporter_id); ?>">
                                                                    <input type="hidden" id="reporter_role_id"
                                                                        name="reporter_role_id"
                                                                        value="<?php echo e($userrole); ?>">
                                                                    <?php
                                                                        $disabled = '';
                                                                        $atar_app_status_data = '';
                                                                        if (
                                                                            $LegalComplianceData->atar_app_status != 1
                                                                        ) {
                                                                            if (
                                                                                $LegalComplianceData->atar_app_status ==
                                                                                8
                                                                            ) {
                                                                                $atar_app_status_data = 4;
                                                                            }
                                                                            $disabled =
                                                                                $atar_app_status_data != 1
                                                                                    ? 'disabled'
                                                                                    : '';
                                                                        }
                                                                    ?>
                                                                    <div class="col-md-4">
                                                                        <label><?php echo e(__('common.status')); ?> <span
                                                                                class="error"> *
                                                                            </span></label>
                                                                        <select class="form-control select2"
                                                                            checkSelect="select2" name="atar_app_statusS"
                                                                            id="atar_app_statusS" <?php echo e($disabled); ?>

                                                                            style="width: 100%">
                                                                            <option value="">Select Status</option>
                                                                            <option value="4"
                                                                                <?php echo e($atar_app_status_data == '4' ? 'selected' : ''); ?>>
                                                                                Accept</option>
                                                                            <option value="9"
                                                                                <?php echo e($atar_app_status_data == '9' ? 'selected' : ''); ?>>
                                                                                Close</option>
                                                                            <option value="2"
                                                                                <?php echo e($atar_app_status_data == '2' ? 'selected' : ''); ?>>
                                                                                Irrelevant</option>
                                                                        </select>
                                                                    </div>
                                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($LegalComplianceData->atar_app_status == 8): ?>
                                                                        <input type="hidden" name="atar_app_statusS"
                                                                            value="<?php echo e($atar_app_status_data); ?>">
                                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                                    <div class="col-md-4  status_post">
                                                                        <div class="form-group form-input">
                                                                            <label>Department Head <span class="error"> *
                                                                                </span></label>
                                                                            <select class="form-control specificdh select2"
                                                                                checkSelect="select2"
                                                                                name="atar_assign_unit_id"
                                                                                id="atar_assign_unit_id"
                                                                                style="width: 100%">
                                                                                <option value="">Select Department
                                                                                    Head</option>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-4 status_post">
                                                                        <div class="form-group form-input">
                                                                            <label class="form-label">Target Date</label>
                                                                            <input type="text"
                                                                                name="atar_assigner_target_date"
                                                                                id="atar_assigner_target_date"
                                                                                class="form-control datepicker">
                                                                            <input type="hidden" name="atar_hsse_date"
                                                                                id="atar_assigner_target_date_hidden">
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-12 mt-2">
                                                                    <div class="form-group form-input">
                                                                        <label class="form-label require">Remarks</label>
                                                                        <textarea id="assigner_desc" class="form-control" name='assigner_desc' rows="4" cols="4"></textarea>
                                                                        <span
                                                                            class="text-danger other_cert_start_date_error"
                                                                            style="font-size: 12px;"></span>
                                                                    </div>
                                                                </div>
                                                            </div>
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
                                                        </div>
                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(
                                                        ($LegalComplianceData->atar_app_status == 4 || $LegalComplianceData->atar_app_status == 7) &&
                                                            (array_intersect($userRoleId, $Permission['view_supadmin']) ||
                                                                $user_id == $LegalComplianceData->atar_assign_hod_id)): ?>
                                                        <div class="card p-3">
                                                            <div class="container-bg p-9">
                                                                <b>Action Taken</b>
                                                            </div>
                                                            <div class="card-body">
                                                                <div class="row">
                                                                    <div class="col-md-12">
                                                                        <input type="hidden" id="atar_auto_id"
                                                                            name="atar_auto_id"
                                                                            value="<?php echo e($LegalComplianceData->atar_auto_id); ?>">
                                                                        <input type="hidden" id="atar_reporter_id"
                                                                            name="atar_reporter_id"
                                                                            value="<?php echo e($user_id); ?>">
                                                                        <input type="hidden" id="atar_reporter_role_id"
                                                                            name="atar_reporter_role_id"
                                                                            value="<?php echo e($user->role); ?>">
                                                                        <input type="hidden" id="atar_reporter_des_id"
                                                                            name="atar_reporter_des_id"
                                                                            value="<?php echo e($user->designation_id); ?>">
                                                                        <div class="form-group form-input">
                                                                            <label
                                                                                class="form-label require">Description</label>
                                                                            <textarea id="atar_assigner_desc" class="form-control" placeholder="Enter Description" name='atar_assigner_desc'
                                                                                rows="4" cols="4"></textarea>
                                                                            <span
                                                                                class="text-danger other_cert_start_date_error"
                                                                                style="font-size: 12px;"></span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-12 mt-2 float-end">
                                                                        <span
                                                                            class="btn btn-xs btn-success float-end addMorcerti"><i
                                                                                class="fa fa-plus-square"> Add
                                                                                More</i></span>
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
                                                                                                <input type="file"
                                                                                                    name="useeafterfix[]"
                                                                                                    class="form-control other_competency_certi"
                                                                                                    accept="image/*,application/pdf"><br>
                                                                                        </div>
                                                                                    </div>
                                                                                    <span
                                                                                        class="error fileuploaderror"></span>
                                                                                </div><br>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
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
                                                        </div>
                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(
                                                        ($LegalComplianceData->atar_app_status == 5 && array_intersect($userRoleId, $Permission['plant_head'])) ||
                                                            ($LegalComplianceData->atar_app_status == 5 && $user_id == 1)): ?>
                                                        <div class="card p-3">
                                                            <div class="container-bg p-9">
                                                                <b>Approve Details</b>
                                                            </div>
                                                            <div class="card-body">
                                                                <div class="row">
                                                                    <div class="col-md-4">
                                                                        <div class="form-group form-input">
                                                                            <label class="form-label">Name</label>
                                                                            <input type="text" readonly name="so_name"
                                                                                id='so_name' class="form-control"
                                                                                value="<?php echo e(getUsername($LegalComplianceData->atar_reporter_id)); ?>">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <div class="form-group form-input">
                                                                            <label class="form-label">Designation</label>
                                                                            <input type="text" readonly
                                                                                name="so_desg_name" id='atar_by_des'
                                                                                class="form-control"
                                                                                value="<?php echo e(getDesignationname($LegalComplianceData->user_desgination_id)); ?>">
                                                                        </div>
                                                                    </div>
                                                                    <input type="hidden" id="fk_atar_so_role_id"
                                                                        name="fk_atar_so_role_id"
                                                                        value="<?php echo e($LegalComplianceData->atar_reporter_type_id); ?>">
                                                                    <div class="col-md-4">
                                                                        <div class="form-group form-input">
                                                                            <label class="form-label">Date and Time</label>
                                                                            <input type="text" id="fk_atar_so_datetime"
                                                                                name="fk_atar_so_datetime"
                                                                                value="<?php echo e(Displaydatetimeformat(now())); ?>"
                                                                                disabled class="form-control datepicker">
                                                                        </div>
                                                                    </div>
                                                                    <input type="hidden" id="fk_atar_so_login_id"
                                                                        name="fk_atar_so_login_id"
                                                                        value="<?php echo e($LegalComplianceData->atar_reporter_id); ?>">
                                                                    <div class="col-md-12 mt-2">
                                                                        <div class="form-group form-input">
                                                                            <label
                                                                                class="form-label require">Reason</label>
                                                                            <textarea id="atar_assign_hsse_desc" class="form-control" name='atar_assign_hsse_desc' rows="4"
                                                                                cols="4"></textarea>
                                                                            <span
                                                                                class="text-danger other_cert_start_date_error"
                                                                                style="font-size: 12px;"></span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <input type="hidden" name="fk_obs_so_login_id"
                                                                    value="<?php echo e($user_id); ?>">
                                                                <input type="hidden" name="fk_obs_so_des_id"
                                                                    value="<?php echo e(getEmployeedesignationid($user_id)); ?>">
                                                                <input type="hidden" name="fk_obs_so_role_id"
                                                                    value="<?php echo e(getroleuserid($user_id)); ?>">
                                                                <input type="hidden" name="aisi_login_id"
                                                                    value="<?php echo e($LegalComplianceData->atar_assign_hod_id); ?>" />
                                                                <input type="hidden" name="aisi_role_id"
                                                                    value="<?php echo e($LegalComplianceData->atar_assign_hod_type_id); ?>" />
                                                                <input type="hidden" name="aisi_report_dt"
                                                                    value="<?php echo e(now()); ?>" />
                                                                <input type="hidden" name="aisi_desc"
                                                                    value="<?php echo e($LegalComplianceData->atar_assign_hod_desc); ?>" />
                                                                <input type="hidden" name="aisi_target_date"
                                                                    value="<?php echo e($LegalComplianceData->atar_final_tar_date_time); ?>" />
                                                                <input type="hidden" name="atar_auto_id"
                                                                    id="atar_auto_id"
                                                                    value="<?php echo e($LegalComplianceData->atar_auto_id); ?>">
                                                            </div>
                                                            <div class="form-group m-t-10" style="text-align: center;">
                                                                <div class="col-sm-offset-2 col-sm-12 submit-button">
                                                                    <input type="submit" class="btn btn-success "
                                                                        name="approve" value="Approve" />
                                                                    <input type="submit" class="btn btn-danger "
                                                                        name="reject" value="Reject" />
                                                                </div>
                                                            </div>
                                                        </div>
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
<?php $__env->stopSection(); ?>
<?php $__env->startPush('script'); ?>
    <script type="text/javascript">
        var eventDept = '<?php echo e($LegalComplianceData->atar_dept_id); ?>';
        if (eventDept != '') {
            getdhDetails(eventDept);
        }
        function getdhDetails(eventDept) {
            if (eventDept) {
                $.ajax({
                    url: "<?php echo e(admin_url('employee/getDeptHead')); ?>/" + eventDept,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#atar_assign_unit_id').empty().append(
                            '<option value="">Select Department Head</option>');
                        $.each(data, function(key, value) {
                            // console.log(JSON.stringify(value.id));
                            $('#atar_assign_unit_id').append('<option value="' + value.user_id + '">' + value
                                .emp_name + '</option>');
                        });
                        $('#atar_assign_unit_id').trigger('change.');
                    },
                    error: function(xhr) {
                        alert('Error fetching Department Head. Please try again.');
                    }
                });
            } else {
                $('#atar_assign_unit_id').empty().append('<option value="">Select Department Head</option>');
                $('#atar_assign_unit_id').trigger('change.');
            }
        }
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
            $(".status_post").hide();
            $('#atar_app_statusS').on('change', function() {
                //  alert(this.value);
                if (this.value == 4) {
                    $(".status_post").show();
                    dateData();
                } else {
                    $(".status_post").hide();
                }
            }).trigger("change");
        });
        $('#legalView').on('submit', function() {
            $('#atar_assigner_target_date_hidden').val($('#atar_assigner_target_date').val());
        });
        $(document).ready(function() {
            $('#legalView').validate({
                ignore: [],
                rules: {
                    atar_assigner_id: {
                        required: true
                    },
                    assigner_desc: {
                        required: true
                    },
                    atar_risk_id: {
                        required: true
                    },
                    atar_assigner_desc: {
                        required: true
                    },
                    atar_assign_unit_id: {
                        required: function() {
                            return $("#atar_app_statusS").val() != 9 && $("#atar_app_statusS").val() !=
                                2;
                        }
                    },
                    atar_assigner_target_date: {
                        required: function() {
                            return $("#atar_app_statusS").val() != 9 && $("#atar_app_statusS").val() !=
                                2;
                        }
                    },
                    atar_app_statusS: {
                        required: true
                    },
                    assigner_description: {
                        required: true
                    },
                    atar_assign_hsse_desc: {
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
                    atar_hsse_es_type_id: {
                        required: true
                    },
                },
                messages: {
                    atar_assigner_id: {
                        required: "<?php echo e(__('Select Assignee')); ?>"
                    },
                    assigner_desc: {
                        required: "<?php echo e(__('Select Remarks')); ?>"
                    },
                    atar_assign_unit_id: {
                        required: "<?php echo e(__('Select Department Head')); ?>"
                    },
                    atar_assigner_target_date: {
                        required: "<?php echo e(__('Select Target Date')); ?>"
                    },
                    atar_app_statusS: {
                        required: "<?php echo e(__('Select Select')); ?>"
                    },
                    atar_assigner_desc: {
                        required: "<?php echo e(__('Description required')); ?>"
                    },
                    assigner_description: {
                        required: "<?php echo e(__('Description required')); ?>"
                    },
                    atar_assign_hsse_desc: {
                        required: "<?php echo e(__('Reason required')); ?>"
                    },
                    'useeafterfix[]': {
                        required: "<?php echo e(__('Image upload is required')); ?>",
                        extension: "Please upload a valid image (jpg, jpeg, png, gif, bmp).",
                    },
                    atar_hsse_es_type_id: {
                        required: "<?php echo e(__('Reason required')); ?>"
                    },
                },
                errorElement: 'span',
                errorPlacement: function(error, element) {
                    error.addClass('invalid-feedback');
                    element.closest('.form-input').append(error);
                },
                highlight: function(element, errorClass, validClass) {
                    if (element.id !== "atar_date") {
                        $(element).addClass('is-invalid');
                    }
                },
                unhighlight: function(element, errorClass, validClass) {
                    if (element.id !== "atar_date") {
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

<?php echo $__env->make('admin.layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8.2\htdocs\NeoEHS_Laravel_Complete_Pack\resources\views/legal_compliance/view.blade.php ENDPATH**/ ?>